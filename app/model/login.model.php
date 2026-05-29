<?php

/**
 * ================================================================================
 * LOGIN MODEL - Authentification et récupération de données utilisateur
 * ================================================================================
 * Ce fichier contient les fonctions d'authentification et de recherche d'utilisateur.
 * Responsable de :
 * - Vérification des identifiants (email ou username + password)
 * - Hachage et vérification sécurisée des mots de passe (BCRYPT)
 * - Récupération des données utilisateur complètes avec jointures
 * ================================================================================
 */

/**
 * FONCTION: authentification()
 * ────────────────────────────────────────────────────────────────────────────
 * Authentifie un utilisateur en vérifiant ses identifiants et mot de passe
 * 
 * PARAMÈTRES:
 *   @param string $login    - Email OU username (accepte les deux formats)
 *   @param string $mdp      - Mot de passe en clair à vérifier
 * 
 * RETOUR:
 *   @return array|null - Données utilisateur authentifié (sans le password) ou null:
 *     - idUser: Identifiant unique
 *     - emailUser: Adresse email
 *     - usernameUser: Nom d'utilisateur
 *     - mdpUser: SUPPRIMÉ pour sécurité (unset avant retour)
 *   - null si authentification échoue
 * 
 * DÉTAILS:
 *   - Accepte indifféremment un email ou un username
 *   - Utilise password_verify() avec BCRYPT pour sécurité
 *   - Protection timing attack: exécute password_verify() même si utilisateur inexistant
 *   - N'expose JAMAIS le mot de passe hashé (unset avant retour)
 * 
 * SÉCURITÉ:
 *   - Timing Attack: utilise dummyHash pour équilibrer temps d'exécution
 *   - PDO Prepared: prévient SQL injection
 *   - BCRYPT Verify: comparaison sécurisée des mots de passe
 * 
 * EXEMPLE:
 *   $user = authentification("john@example.com", "password123");
 *   if ($user) {
 *     $_SESSION['user'] = $user;
 *   } else {
 *     echo "Identifiants invalides";
 *   }
 */
function authentification(string $login, string $mdp): ?array
{
    try {
        $pdo = getDatabaseConnexion();

        // Permet de se connecter avec soit l'email soit le username
        $sql = "SELECT idUser, emailUser, usernameUser, mdpUser FROM tblCompte WHERE emailUser = :login OR usernameUser = :login";
        $stmt = $pdo->prepare($sql);

        if (!$stmt->execute([':login' => $login])) {
            error_log("Erreur SQL dans authentification: " . json_encode($stmt->errorInfo()));
            return null;
        }

        $user = $stmt->fetch();

        // Protection contre les timing attacks
        $valid = false;
        $dummyHash = '$2y$10unfauxmotdepasseVCD8wY.qiQFOxv4O.tq33sKXT2Dyj5t6G4bte6';

        if ($user) {
            // Utilisateur trouvé: vérifier le mot de passe hashé
            $valid = password_verify($mdp, $user['mdpUser']);
        } else {
            // Utilisateur non trouvé: vérifier contre un dummy hash pour équilibrer le temps
            password_verify($mdp, $dummyHash); // inutile mais permet d'équilibrer le temps d'éxecution
        }

        if ($valid) {
            // Supprime le mot de passe hashé avant de retourner (sécurité)
            unset($user['mdpUser']);
            return $user;
        }

        return null;
    } catch (PDOException $e) {
        error_log("Erreur PDO dans authentification: " . $e->getMessage());
        return null;
    }
}

/**
 * FONCTION: getUserInfo()
 * ────────────────────────────────────────────────────────────────────────────
 * Récupère les informations COMPLÈTES d'un utilisateur par son ID
 * 
 * PARAMÈTRES:
 *   @param int $idUser - Identifiant unique de l'utilisateur
 * 
 * RETOUR:
 *   @return array|null - Données complètes de l'utilisateur ou null:
 *     - idUser: Identifiant
 *     - emailUser: Email (de tblCompte)
 *     - usernameUser: Nom d'utilisateur (de tblCompte)
 *     - prenomUser: Prénom (de tblInfosCompte)
 *     - nomUser: Nom de famille (de tblInfosCompte)
 *     - role: Rôle (ADMIN ou USER) - de tblInfosCompte
 *   - null si utilisateur non trouvé ou erreur
 * 
 * DÉTAILS:
 *   - Joint tblCompte et tblInfosCompte via LEFT JOIN
 *   - Récupère les données de session sécurisées
 *   - Utilisé pour rafraîchir les infos utilisateur en session
 *   - LIMIT 1 pour optimisation (un seul utilisateur par ID)
 * 
 * UTILISÉ POUR:
 *   - Charger les données complètes après authentification
 *   - Mettre à jour les infos de session
 *   - Vérifier le rôle utilisateur (ADMIN vs USER)
 *   - Afficher le profil utilisateur
 * 
 * EXEMPLE:
 *   $userInfo = getUserInfo(5);
 *   if ($userInfo['role'] === 'ADMIN') {
 *     // Accès administrateur
 *   }
 */
function getUserInfo(int $idUser): ?array
{
    try {
        $pdo = getDatabaseConnexion();

        // Joint les deux tables pour récupérer infos complètes
        $sql = "SELECT c.idUser, c.emailUser, c.usernameUser, i.prenomUser, i.nomUser, i.role 
                FROM tblCompte c 
                LEFT JOIN tblInfosCompte i ON c.idUser = i.idUser 
                WHERE c.idUser = :idUser LIMIT 1";
        $stmt = $pdo->prepare($sql);

        if (!$stmt->execute([':idUser' => $idUser])) {
            error_log("Erreur SQL dans getUserInfo: " . json_encode($stmt->errorInfo()));
            return null;
        }

        return $stmt->fetch() ?: null;
    } catch (PDOException $e) {
        error_log("Erreur PDO dans getUserInfo: " . $e->getMessage());
        return null;
    }
}


