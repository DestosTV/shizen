<?php

require_once 'app/model/login.model.php';

/**
 * ================================================================================
 * USER MODEL - Gestion des avis utilisateur
 * ================================================================================
 * Ce fichier contient les fonctions pour :
 * - Récupérer les avis créés par un utilisateur
 * - Créer un nouvel avis
 * - Supprimer un avis (avec vérification d'autorisation)
 * 
 * NOTE: Ces avis créés par les utilisateurs restent en attente (idAdmin IS NULL)
 * jusqu'à validation par un administrateur
 * ================================================================================
 */

/**
 * FONCTION: getUserAvis()
 * ────────────────────────────────────────────────────────────────────────────
 * Récupère tous les avis créés par un utilisateur spécifique
 * 
 * PARAMÈTRES:
 *   @param int $idUser - Identifiant unique de l'utilisateur
 * 
 * RETOUR:
 *   @return array - Liste de tous les avis avec colonnes:
 *     - idAvis: Identifiant de l'avis
 *     - idUser: Référence utilisateur (vérification)
 *     - note: Évaluation (1-5)
 *     - titre: Titre de l'avis
 *     - contenu: Texte complet
 *   - Tableau vide [] en cas d'erreur ou aucun avis
 * 
 * DÉTAILS:
 *   - Trie par idAvis DESC (plus récents en premier)
 *   - Inclut les avis en attente de validation (idAdmin IS NULL)
 *   - Inclut les avis validés (idAdmin IS NOT NULL)
 * 
 * UTILISÉ POUR:
 *   - Afficher "Mes avis" dans le profil utilisateur
 *   - Permettre à l'utilisateur de voir ses contributions
 * 
 * EXEMPLE:
 *   $mesAvis = getUserAvis(5);
 *   foreach ($mesAvis as $avis) {
 *     echo $avis['titre'] . " - " . $avis['note'] . "/5";
 *   }
 */
function getUserAvis(int $idUser): array
{
    try {
        $pdo = getDatabaseConnexion();

        $sql = "SELECT idAvis, idUser, note, titre, contenu 
                FROM tblAvis 
                WHERE idUser = :idUser 
                ORDER BY idAvis DESC";

        $stmt = $pdo->prepare($sql);

        if (!$stmt->execute([':idUser' => $idUser])) {
            error_log("Erreur SQL dans getUserAvis: " . json_encode($stmt->errorInfo()));
            return [];
        }

        return $stmt->fetchAll() ?: [];
    } catch (PDOException $e) {
        error_log("Erreur PDO dans getUserAvis: " . $e->getMessage());
        return [];
    }
}

/**
 * FONCTION: createAvis()
 * ────────────────────────────────────────────────────────────────────────────
 * Crée un nouvel avis (reste EN ATTENTE jusqu'à approbation admin)
 * 
 * PARAMÈTRES:
 *   @param int $idUser     - Identifiant de l'utilisateur
 *   @param int $note       - Évaluation de 1 à 5 étoiles
 *   @param string $titre   - Titre de l'avis
 *   @param string $contenu - Texte complet de l'avis
 * 
 * RETOUR:
 *   @return bool - true si création réussie, false sinon
 * 
 * DÉTAILS:
 *   - Valide que la note est entre 1 et 5
 *   - Valide que titre et contenu ne sont pas vides
 *   - Trim() les espaces avant et après
 *   - L'avis est créé sans idAdmin (reste en attente)
 *   - Il sera validé par un admin dans le panneau d'administration
 * 
 * VALIDATIONS:
 *   - Note: doit être 1-5 (retourne false si invalide)
 *   - Titre: ne peut pas être vide (trim vérifié)
 *   - Contenu: ne peut pas être vide (trim vérifié)
 * 
 * FLUX PROCESSUS:
 *   1. Utilisateur crée avis (idAdmin = NULL)
 *   2. Avis visible dans admin.view.php "Avis en attente"
 *   3. Admin valide ou supprime
 *   4. Si validé, idAdmin est défini → avis public
 * 
 * EXEMPLE:
 *   $success = createAvis(5, 4, "Excellent service", "Très satisfait de l'expérience...");
 *   if ($success) {
 *     echo "Avis créé en attente de validation";
 *   }
 */
function createAvis(int $idUser, int $note, string $titre, string $contenu): bool
{
    try {
        // Validations avant insertion
        if ($note < 1 || $note > 5) {
            error_log("Note invalide: $note");
            return false;
        }

        if (empty(trim($titre)) || empty(trim($contenu))) {
            error_log("Titre ou contenu vide");
            return false;
        }

        $pdo = getDatabaseConnexion();

        // Insérer l'avis SANS idAdmin (reste en attente de validation)
        $sql = "INSERT INTO tblAvis (idUser, note, titre, contenu) 
                VALUES (:idUser, :note, :titre, :contenu)";

        $stmt = $pdo->prepare($sql);

        $result = $stmt->execute([
            ':idUser' => $idUser,
            ':note' => $note,
            ':titre' => trim($titre),
            ':contenu' => trim($contenu)
        ]);

        if (!$result) {
            error_log("Erreur SQL dans createAvis: " . json_encode($stmt->errorInfo()));
            error_log("SQL: " . $sql);
            return false;
        }

        error_log("Avis créé avec succès pour l'utilisateur $idUser");
        return true;
    } catch (PDOException $e) {
        error_log("Erreur PDO dans createAvis: " . $e->getMessage());
        return false;
    }
}

/**
 * FONCTION: deleteAvis()
 * ────────────────────────────────────────────────────────────────────────────
 * Supprime un avis (l'utilisateur ne peut supprimer que ses PROPRES avis)
 * 
 * PARAMÈTRES:
 *   @param int $idAvis  - Identifiant de l'avis à supprimer
 *   @param int $idUser  - Identifiant de l'utilisateur connecté (vérification)
 * 
 * RETOUR:
 *   @return bool - true si suppression réussie, false sinon
 * 
 * DÉTAILS:
 *   - Vérification de propriété: l'utilisateur peut UNIQUEMENT supprimer ses avis
 *   - 2 étapes: vérifier l'autorisation PUIS supprimer
 *   - Retourne false si l'avis n'existe pas ou appartient à un autre utilisateur
 * 
 * SÉCURITÉ:
 *   - Vérifie que idUser dans la BDD = idUser du paramètre
 *   - Empêche un utilisateur de supprimer les avis d'autrui
 *   - Log des tentatives non autorisées (IMPORTANT pour sécurité)
 * 
 * FLUX:
 *   1. Récupérer l'idUser de l'avis dans la BDD
 *   2. Comparer avec idUser du paramètre (utilisateur connecté)
 *   3. Si mismatch → log et retour false (tentative suspecte)
 *   4. Si OK → DELETE l'avis
 * 
 * EXEMPLE:
 *   $success = deleteAvis(42, 5); // Supprimer avis #42 pour user #5
 *   if ($success) {
 *     echo "Avis supprimé";
 *   } else {
 *     echo "Avis non trouvé ou non autorisé";
 *   }
 */
function deleteAvis(int $idAvis, int $idUser): bool
{
    try {
        $pdo = getDatabaseConnexion();

        // ÉTAPE 1: Vérifier que l'avis appartient à l'utilisateur
        $sql = "SELECT idUser FROM tblAvis WHERE idAvis = :idAvis";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':idAvis' => $idAvis]);
        $avis = $stmt->fetch();

        if (!$avis || $avis['idUser'] != $idUser) {
            error_log("Tentative de suppression non autorisée d'avis");
            return false;
        }

        // ÉTAPE 2: Supprimer l'avis (maintenant autorisé)
        $sql = "DELETE FROM tblAvis WHERE idAvis = :idAvis";
        $stmt = $pdo->prepare($sql);

        if (!$stmt->execute([':idAvis' => $idAvis])) {
            error_log("Erreur SQL dans deleteAvis: " . json_encode($stmt->errorInfo()));
            return false;
        }

        return true;
    } catch (PDOException $e) {
        error_log("Erreur PDO dans deleteAvis: " . $e->getMessage());
        return false;
    }
}


