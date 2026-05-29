<?php

require_once 'model.php';

/**
 * ================================================================================
 * REGISTER MODEL - Enregistrement et validation d'utilisateurs
 * ================================================================================
 * Ce fichier contient les fonctions pour :
 * - Vérifier la disponibilité d'un username
 * - Vérifier la disponibilité d'un email
 * - Enregistrer un nouvel utilisateur dans deux tables
 * 
 * NOTES:
 * - Les mots de passe sont hashés avec BCRYPT (PASSWORD_BCRYPT)
 * - Les inscriptions créent automatiquement des comptes avec rôle USER
 * - Les données utilisateur sont dans 2 tables: tblCompte et tblInfosCompte
 * ================================================================================
 */

/**
 * FONCTION: getUserByUsername()
 * ────────────────────────────────────────────────────────────────────────────
 * Recherche un utilisateur par son nom d'utilisateur (pour vérifier disponibilité)
 * 
 * PARAMÈTRES:
 *   @param string $username - Nom d'utilisateur à rechercher
 * 
 * RETOUR:
 *   @return array|null - Données utilisateur si trouvé:
 *     - idUser: Identifiant
 *     - usernameUser: Nom d'utilisateur
 *     - emailUser: Email associé
 *     - mdpUser: Mot de passe hashé (ATTENTION: sensible!)
 *   - null si utilisateur non trouvé
 * 
 * DÉTAILS:
 *   - Recherche exacte avec comparaison sensible à la casse
 *   - LIMIT 1 pour optimisation (usernames sont uniques)
 *   - Retourne null au lieu d'array vide pour cohérence
 * 
 * UTILISÉ POUR:
 *   - Vérifier la disponibilité d'un username lors de l'inscription
 *   - Contrôler les doublons avant CREATE
 * 
 * EXEMPLE:
 *   $existing = getUserByUsername("john_doe");
 *   if ($existing) {
 *     echo "Ce nom d'utilisateur est déjà pris";
 *   }
 */
function getUserByUsername(string $username)
{
    try {
        $db = getDatabaseConnexion();
        // Recherche par username exact, retourne les données de compte
        $stmt = $db->prepare("SELECT idUser, usernameUser, emailUser, mdpUser FROM tblCompte WHERE usernameUser = :username LIMIT 1");
        $stmt->bindParam(':username', $username, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    } catch (PDOException $e) {
        error_log("Erreur getUserByUsername: " . $e->getMessage());
        return null;
    }
}

/**
 * FONCTION: getUserByEmail()
 * ────────────────────────────────────────────────────────────────────────────
 * Recherche un utilisateur par son adresse email (pour vérifier disponibilité)
 * 
 * PARAMÈTRES:
 *   @param string $email - Adresse email à rechercher
 * 
 * RETOUR:
 *   @return array|null - Données utilisateur si trouvé:
 *     - idUser: Identifiant
 *     - usernameUser: Nom d'utilisateur associé
 *     - emailUser: Adresse email
 *   - Note: mdpUser N'EST PAS retourné ici (colonnes limitées)
 *   - null si email non trouvé
 * 
 * DÉTAILS:
 *   - Recherche exacte sur email
 *   - Colonnes limitées pour sécurité (pas de mdp)
 *   - LIMIT 1 pour optimisation (emails sont uniques)
 *   - Retourne null au lieu d'array vide
 * 
 * UTILISÉ POUR:
 *   - Vérifier la disponibilité d'un email lors de l'inscription
 *   - Contrôler les doublons avant INSERT
 *   - Recherche d'utilisateur par email
 * 
 * EXEMPLE:
 *   $existing = getUserByEmail("user@example.com");
 *   if ($existing) {
 *     echo "Un compte avec cet email existe déjà";
 *   }
 */
function getUserByEmail(string $email)
{
    try {
        $db = getDatabaseConnexion();
        // Recherche par email exact, retourne données de compte sans password
        $stmt = $db->prepare("SELECT idUser, usernameUser, emailUser FROM tblCompte WHERE emailUser = :email LIMIT 1");
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    } catch (PDOException $e) {
        error_log("Erreur getUserByEmail: " . $e->getMessage());
        return null;
    }
}

/**
 * FONCTION: insertUser()
 * ────────────────────────────────────────────────────────────────────────────
 * Enregistre un nouvel utilisateur dans la base de données
 * 
 * PARAMÈTRES:
 *   @param string $prenom     - Prénom de l'utilisateur
 *   @param string $nom        - Nom de famille
 *   @param string $username   - Nom d'utilisateur (unique)
 *   @param string $email      - Adresse email (unique)
 *   @param string $password   - Mot de passe EN CLAIR (sera crypté)
 * 
 * RETOUR:
 *   @return bool - true si inscription réussie, false sinon
 * 
 * DÉTAILS:
 *   - Utilise TRANSACTIONS pour garantir l'intégrité des données
 *   - Mot de passe hashé avec PASSWORD_BCRYPT
 *   - Crée 2 enregistrements:
 *     1. tblCompte: email, username, password
 *     2. tblInfosCompte: idUser, prénom, nom, rôle=USER
 *   - Le rôle est toujours 'USER' pour les nouvelles inscriptions
 * 
 * FLUX:
 *   1. Hacher le mot de passe avec password_hash()
 *   2. Commencer une transaction (BEGIN)
 *   3. INSERT dans tblCompte → récupérer idUser auto-généré
 *   4. INSERT dans tblInfosCompte avec cet idUser
 *   5. COMMIT ou ROLLBACK si erreur
 * 
 * SÉCURITÉ:
 *   - BCRYPT: hachage résistant aux attaques brute-force
 *   - Transactions: soit tout passe soit tout échoue
 *   - Prepared statements: prévient SQL injection
 * 
 * GESTION D'ERREURS:
 *   - ROLLBACK automatique en cas d'erreur
 *   - Logs des erreurs SQL et PDO
 * 
 * EXEMPLE:
 *   $success = insertUser("John", "Doe", "johndoe", "john@example.com", "Password123");
 *   if ($success) {
 *     echo "Inscription réussie!";
 *     // Rediriger vers login
 *   } else {
 *     echo "Erreur lors de l'inscription";
 *   }
 */
function insertUser(string $prenom, string $nom, string $username, string $email, string $password): bool
{
    try {
        $db = getDatabaseConnexion();

        // Hacher le mot de passe avec BCRYPT
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        // Démarrer une transaction
        $db->beginTransaction();

        // STEP 1: Insérer dans tblCompte (données de connexion)
        $stmtCompte = $db->prepare(
            "INSERT INTO tblCompte (emailUser, usernameUser, mdpUser) VALUES (:email, :username, :password)"
        );
        $stmtCompte->bindParam(':email', $email, PDO::PARAM_STR);
        $stmtCompte->bindParam(':username', $username, PDO::PARAM_STR);
        $stmtCompte->bindParam(':password', $hashedPassword, PDO::PARAM_STR);

        if (!$stmtCompte->execute()) {
            $db->rollBack();
            return false;
        }

        // Récupérer l'idUser généré automatiquement
        $idUser = $db->lastInsertId();

        // STEP 2: Insérer dans tblInfosCompte (profil utilisateur)
        $stmtInfos = $db->prepare(
            "INSERT INTO tblInfosCompte (idUser, nomUser, prenomUser, role) VALUES (:idUser, :nom, :prenom, :role)"
        );
        $stmtInfos->bindParam(':idUser', $idUser, PDO::PARAM_INT);
        $stmtInfos->bindParam(':nom', $nom, PDO::PARAM_STR);
        $stmtInfos->bindParam(':prenom', $prenom, PDO::PARAM_STR);
        $role = 'USER';  // Les nouvelles inscriptions ont toujours le rôle USER
        $stmtInfos->bindParam(':role', $role, PDO::PARAM_STR);

        if (!$stmtInfos->execute()) {
            $db->rollBack();
            return false;
        }

        // Valider la transaction (COMMIT)
        $db->commit();
        return true;
    } catch (PDOException $e) {
        error_log("Erreur insertUser: " . $e->getMessage());
        if (isset($db)) {
            $db->rollBack();
        }
        return false;
    }
}
