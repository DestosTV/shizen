<?php

/**
 * ================================================================================
 * AVIS MODEL - Gestion des avis et commentaires utilisateurs
 * ================================================================================
 * Ce fichier contient toutes les fonctions pour récupérer les avis validés.
 * Les avis sont affichés de manière paginée sur les pages de reviews.
 * ================================================================================
 */

/**
 * FONCTION: getAvisPaginated()
 * ────────────────────────────────────────────────────────────────────────────
 * Récupère une page d'avis validés avec le détail de l'utilisateur
 * 
 * PARAMÈTRES:
 *   @param int $page      - Numéro de page (défaut: 1)
 *   @param int $perPage   - Nombre d'avis par page (défaut: 8)
 * 
 * RETOUR:
 *   @return array - Liste d'avis avec colonnes:
 *     - idAvis: Identifiant unique de l'avis
 *     - idUser: Référence à l'utilisateur
 *     - note: Note/évaluation (1-5 stars généralement)
 *     - titre: Titre de l'avis
 *     - contenu: Texte complet de l'avis
 *     - prenomUser: Prénom de l'auteur
 *     - nomUser: Nom de famille de l'auteur
 *   - Tableau vide [] en cas d'erreur
 * 
 * DÉTAILS:
 *   - Joint les tables tblAvis et tblInfosCompte
 *   - Affiche les avis dans l'ordre aléatoire (RAND())
 *   - Gère la pagination avec LIMIT et OFFSET
 *   - Récupère les données utilisateur sans exposer les données sensibles
 * 
 * EXEMPLE:
 *   $avis = getAvisPaginated(1, 8); // Page 1, 8 avis
 *   foreach ($avis as $a) {
 *     echo "De " . $a['prenomUser'] . " : " . $a['titre'];
 *   }
 */
function getAvisPaginated(int $page = 1, int $perPage = 8): array
{
    try {
        $db = getDatabaseConnexion();
        $offset = ($page - 1) * $perPage;

        // Requête: Sélectionne les avis avec infos utilisateur, en ordre aléatoire pour plus de variété
        $stmt = $db->prepare("SELECT a.idAvis, a.idUser, a.note, a.titre, a.contenu, u.prenomUser, u.nomUser FROM tblAvis a LEFT JOIN tblInfosCompte u ON a.idUser = u.idUser ORDER BY RAND() LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Erreur getAvisPaginated: " . $e->getMessage());
        return [];
    }
}

/**
 * FONCTION: getTotalAvisCount()
 * ────────────────────────────────────────────────────────────────────────────
 * Compte le nombre total d'avis dans la base de données
 * 
 * PARAMÈTRES:
 *   Aucun
 * 
 * RETOUR:
 *   @return int - Nombre total d'avis (0 en cas d'erreur)
 * 
 * DÉTAILS:
 *   - Utilise COUNT(*) pour obtenir le nombre exact d'enregistrements
 *   - Utilisé pour calculer le nombre total de pages de pagination
 *   - Retourne 0 en cas d'erreur base de données
 * 
 * EXEMPLE:
 *   $total = getTotalAvisCount();
 *   $pages = ceil($total / 8); // Nombre de pages avec 8 avis/page
 */
function getTotalAvisCount(): int
{
    try {
        $db = getDatabaseConnexion();
        // Requête: Compte tous les avis dans la table
        $stmt = $db->prepare("SELECT COUNT(*) as total FROM tblAvis");
        $stmt->execute();
        $result = $stmt->fetch();
        return (int)$result['total'];
    } catch (PDOException $e) {
        error_log("Erreur getTotalAvisCount: " . $e->getMessage());
        return 0;
    }
}
