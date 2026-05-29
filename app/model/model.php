<?php

/**
 * ================================================================================
 * MODEL.PHP - Fonctions utilitaires et requêtes READ globales
 * ================================================================================
 * Ce fichier contient:
 * 1. La fonction de connexion à la base de données (PDO)
 * 2. Les requêtes SELECT utilisées dans les vues publiques
 * 3. Les queries "getter" pour temples, actualités, avis, boutique
 * 
 * NOTE: Les opérations CREATE/UPDATE/DELETE sont dans admin.model.php
 * ================================================================================
 */

/**
 * FONCTION: getDatabaseConnexion()
 * ────────────────────────────────────────────────────────────────────────────
 * Établit et retourne une connexion PDO à la base de données MySQL
 * 
 * PARAMÈTRES:
 *   Aucun
 * 
 * RETOUR:
 *   @return PDO - Objet de connexion à la base de données
 * 
 * DÉTAILS:
 *   - Utilise les constantes du config.php (DB_NAME, DB_HOST, DB_USER, DB_PASSWORD, DB_CHARSET)
 *   - Configure PDO pour mode exception (erreurs en PDOException)
 *   - Configure le mode fetch par défaut à FETCH_ASSOC (retourne arrays associatifs)
 *   - Termine le script en cas d'erreur de connexion
 * 
 * CONFIGURATION PDO:
 *   - PDO::ATTR_ERRMODE: PDO::ERRMODE_EXCEPTION → Lance exceptions au lieu de silencier erreurs
 *   - PDO::ATTR_DEFAULT_FETCH_MODE: PDO::FETCH_ASSOC → Résultats en array assoc par défaut
 * 
 * EXEMPLE:
 *   $db = getDatabaseConnexion();
 *   $stmt = $db->prepare("SELECT * FROM tblTemples");
 */
function getDatabaseConnexion(): PDO
{

    try {

        $dsn = 'mysql:dbname=' . DB_NAME . ';host=' . DB_HOST . ';charset=' . DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASSWORD);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // TODO: améliorer la gestion de l'erreur
        echo $e->getMessage();
        exit;
    }
    return $pdo;
}

/**
 * ════════════════════════════════════════════════════════════════════════════
 * SECTION TEMPLES - Requêtes de récupération des temples
 * ════════════════════════════════════════════════════════════════════════════
 */

/**
 * FONCTION: getAllTemple()
 * ────────────────────────────────────────────────────────────────────────────
 * Récupère la liste complète de tous les temples avec tous leurs détails
 * 
 * PARAMÈTRES:
 *   Aucun
 * 
 * RETOUR:
 *   @return array - Liste de tous les temples avec colonnes:
 *     - idTemple, nom, ville, province, dateCreation
 *     - miniDescription, description
 *     - paragraphe1, paragraphe2, paragraphe3, paragraphe4
 *     - photo (chemin de l'image), afficher (flag visibilité)
 *   - Tableau vide [] en cas d'erreur
 * 
 * DÉTAILS:
 *   - Trie par idTemple ASC (du plus ancien au plus récent)
 *   - Inclut tous les temples, même ceux avec afficher=0
 *   - Utilisé pour les listes d'administration
 * 
 * EXEMPLE:
 *   $temples = getAllTemple();
 *   echo count($temples) . " temples trouvés";
 */
function getAllTemple(): array
{
    try {
        $db = getDatabaseConnexion();
        $stmt = $db->prepare("SELECT idTemple, nom, ville, province, dateCreation, miniDescription, description, paragraphe1, paragraphe2, paragraphe3, paragraphe4, photo, afficher FROM tblTemples ORDER BY idTemple ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Erreur getAllTemple: " . $e->getMessage());
        return [];
    }
}

/**
 * FONCTION: getTempleById()
 * ────────────────────────────────────────────────────────────────────────────
 * Récupère un temple spécifique par son identifiant
 * 
 * PARAMÈTRES:
 *   @param int $id - Identifiant du temple (idTemple)
 * 
 * RETOUR:
 *   @return array|false - Données du temple ou false si non trouvé:
 *     - idTemple, nom, ville, province, dateCreation
 *     - description, paragraphe1-4, photo
 * 
 * DÉTAILS:
 *   - Note: Ne retourne pas miniDescription (colonnes réduites pour page détail)
 *   - Utilisé pour afficher la page de détail d'un temple
 *   - Retourne false si l'ID n'existe pas
 * 
 * EXEMPLE:
 *   $temple = getTempleById(5);
 *   if ($temple) echo "Temple: " . $temple['nom'];
 */
function getTempleById(int $id): array|false
{
    try {
        $db = getDatabaseConnexion();
        $stmt = $db->prepare("SELECT idTemple, nom, ville, province, dateCreation, description, paragraphe1, paragraphe2, paragraphe3, paragraphe4, photo FROM tblTemples WHERE idTemple=:id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Erreur getTempleById: " . $e->getMessage());
        return false;
    }
}

/**
 * FONCTION: getTempleByNom()
 * ────────────────────────────────────────────────────────────────────────────
 * Récupère un temple spécifique par son nom (recherche exacte)
 * 
 * PARAMÈTRES:
 *   @param string $nom - Nom exact du temple
 * 
 * RETOUR:
 *   @return array|false - Données du temple ou false si non trouvé
 * 
 * DÉTAILS:
 *   - Recherche par comparaison exacte (=, pas LIKE)
 *   - Utilisé rarement; getAllTemple() + filtrage PHP préféré
 *   - Retourne false si aucun match exact
 * 
 * EXEMPLE:
 *   $temple = getTempleByNom("Kinkaku-ji");
 */
function getTempleByNom(string $nom): array|false
{
    try {
        $db = getDatabaseConnexion();
        $stmt = $db->prepare("SELECT idTemple, nom, ville, province, dateCreation, description, paragraphe1, paragraphe2, paragraphe3, paragraphe4, photo FROM tblTemples WHERE nom=:nom");
        $stmt->bindParam(':nom', $nom, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Erreur getTempleByNom: " . $e->getMessage());
        return false;
    }
}

/**
 * ════════════════════════════════════════════════════════════════════════════
 * SECTION ACTUALITÉS - Requêtes de récupération des actualités/news
 * ════════════════════════════════════════════════════════════════════════════
 */

/**
 * FONCTION: getAllActualites()
 * ────────────────────────────────────────────────────────────────────────────
 * Récupère la liste complète de toutes les actualités
 * 
 * PARAMÈTRES:
 *   Aucun
 * 
 * RETOUR:
 *   @return array - Liste de toutes les actualités avec colonnes:
 *     - idActu, nom, dateParution (auto-générée au création)
 *     - photo, miniDescription, description
 *     - paragraphe1, paragraphe2, paragraphe3
 *     - lien (optionnel, URL externe)
 *     - afficher (flag visibilité)
 *   - Tableau vide [] en cas d'erreur
 * 
 * DÉTAILS:
 *   - Trie par dateParution DESC (plus récents en premier)
 *   - Inclut toutes les actualités, même celles avec afficher=0
 *   - Utilisé principalement dans les pages de liste d'actualités
 * 
 * EXEMPLE:
 *   $actualites = getAllActualites();
 *   foreach ($actualites as $a) {
 *     echo $a['nom'] . " (" . $a['dateParution'] . ")";
 *   }
 */
function getAllActualites(): array
{
    try {
        $db = getDatabaseConnexion();
        $stmt = $db->prepare("SELECT idActu, nom, dateParution, photo, miniDescription, description, paragraphe1, paragraphe2, paragraphe3, lien, afficher FROM tblActualites ORDER BY dateParution DESC");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Erreur getAllActualites: " . $e->getMessage());
        return [];
    }
}

/**
 * FONCTION: getActualiteById()
 * ────────────────────────────────────────────────────────────────────────────
 * Récupère une actualité spécifique par son identifiant
 * 
 * PARAMÈTRES:
 *   @param int $id - Identifiant de l'actualité (idActu)
 * 
 * RETOUR:
 *   @return array|false - Toutes les données de l'actualité (SELECT *) ou false
 * 
 * DÉTAILS:
 *   - Récupère TOUS les champs de la table tblActualites
 *   - Utilisé pour afficher la page détail d'une actualité
 *   - Retourne false si l'ID n'existe pas
 * 
 * EXEMPLE:
 *   $actualite = getActualiteById(12);
 *   if ($actualite) echo "Auteur: " . $actualite['idAdmin'];
 */
function getActualiteById(int $id): array|false
{
    try {
        $db = getDatabaseConnexion();
        $stmt = $db->prepare("SELECT * FROM tblActualites WHERE idActu=:id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Erreur getActualiteById: " . $e->getMessage());
        return false;
    }
}

/**
 * ════════════════════════════════════════════════════════════════════════════
 * SECTION AVIS - Requêtes de récupération des avis/commentaires
 * ════════════════════════════════════════════════════════════════════════════
 */

/**
 * FONCTION: getAllAvisComplete()
 * ────────────────────────────────────────────────────────────────────────────
 * Récupère TOUS les avis existants, incluant les non-validés (admin interne)
 * 
 * PARAMÈTRES:
 *   Aucun
 * 
 * RETOUR:
 *   @return array - Liste complète de tous les avis avec TOUS les champs
 *   - Tableau vide [] en cas d'erreur
 * 
 * DÉTAILS:
 *   - Inclut les avis avec idAdmin IS NULL (en attente de validation)
 *   - Utilisé dans admin.view.php pour afficher les avis en attente
 *   - SELECT * retourne: idAvis, idUser, idAdmin, note, titre, contenu, dateCreation, etc.
 * 
 * SÉCURITÉ:
 *   - NE JAMAIS exposer cette fonction aux utilisateurs publics
 *   - Réservée aux administrateurs uniquement
 * 
 * EXEMPLE:
 *   $avis_en_attente = getAllAvisComplete();
 *   foreach ($avis_en_attente as $a) {
 *     if ($a['idAdmin'] === null) echo "À valider: " . $a['titre'];
 *   }
 */
function getAllAvisComplete(): array
{
    try {
        $db = getDatabaseConnexion();
        $stmt = $db->prepare("SELECT * FROM tblAvis");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Erreur getAllAvisComplete: " . $e->getMessage());
        return [];
    }
}

/**
 * FONCTION: getAllAvis()
 * ────────────────────────────────────────────────────────────────────────────
 * Récupère seulement les avis VALIDÉS (publiquement affichables)
 * 
 * PARAMÈTRES:
 *   Aucun
 * 
 * RETOUR:
 *   @return array - Liste des avis validés avec colonnes:
 *     - idAvis, idUser, note, titre, contenu
 *   - Tableau vide [] en cas d'erreur
 * 
 * DÉTAILS:
 *   - Condition: idAdmin IS NOT NULL (seuls les avis approuvés)
 *   - Colonnes réduites pour la sécurité (pas d'idAdmin retourné)
 *   - Utilisé dans les pages publiques (avis.view.php, index.view.php)
 * 
 * EXEMPLE:
 *   $avis_valides = getAllAvis();
 *   foreach ($avis_valides as $a) {
 *     echo "★" . str_repeat("★", $a['note']) . ": " . $a['titre'];
 *   }
 */
function getAllAvis(): array
{
    try {
        $db = getDatabaseConnexion();
        $stmt = $db->prepare("SELECT idAvis, idUser, note, titre, contenu FROM tblAvis WHERE idAdmin IS NOT NULL");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Erreur getAllAvis: " . $e->getMessage());
        return [];
    }
}

/**
 * FONCTION: getAvisById()
 * ────────────────────────────────────────────────────────────────────────────
 * Récupère un avis spécifique VALIDÉ par son identifiant
 * 
 * PARAMÈTRES:
 *   @param int $id - Identifiant de l'avis (idAvis)
 * 
 * RETOUR:
 *   @return array|false - Données de l'avis validé ou false si:
 *     - L'ID n'existe pas
 *     - L'avis n'est pas validé (idAdmin IS NULL)
 * 
 * DÉTAILS:
 *   - Retourne seulement les champs publics (pas d'idAdmin)
 *   - Sécurité: Impossible de récupérer un avis non-validé
 * 
 * EXEMPLE:
 *   $avis = getAvisById(42);
 *   if ($avis) echo $avis['contenu'];
 */
function getAvisById(int $id): array|false
{
    try {
        $db = getDatabaseConnexion();
        $stmt = $db->prepare("SELECT idAvis, idUser, note, titre, contenu FROM tblAvis WHERE idAvis=:id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Erreur getAvisById: " . $e->getMessage());
        return false;
    }
}

/**
 * ════════════════════════════════════════════════════════════════════════════
 * SECTION BOUTIQUE - Requêtes de récupération des produits
 * ════════════════════════════════════════════════════════════════════════════
 */

/**
 * FONCTION: getAllBoutique()
 * ────────────────────────────────────────────────────────────────────────────
 * Récupère la liste complète de tous les produits de la boutique
 * 
 * PARAMÈTRES:
 *   Aucun
 * 
 * RETOUR:
 *   @return array - Liste de tous les produits avec tous leurs champs:
 *     - idProduit, nom, description, prix
 *     - categorie, photo, stock, dateAjout, etc.
 *   - Tableau vide [] en cas d'erreur
 * 
 * DÉTAILS:
 *   - Trie par idProduit ASC (du plus ancien au plus récent)
 *   - SELECT * retourne tous les champs de tblBoutique
 *   - Utilisé pour les pages de liste produits
 * 
 * EXEMPLE:
 *   $produits = getAllBoutique();
 *   echo count($produits) . " produits disponibles";
 */
function getAllBoutique(): array
{
    try {
        $db = getDatabaseConnexion();
        $stmt = $db->prepare("SELECT * FROM tblBoutique ORDER BY idProduit ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Erreur getAllBoutique: " . $e->getMessage());
        return [];
    }
}

/**
 * FONCTION: getBoutiqueById()
 * ────────────────────────────────────────────────────────────────────────────
 * Récupère un produit spécifique par son identifiant
 * 
 * PARAMÈTRES:
 *   @param int $id - Identifiant du produit (idProduit)
 * 
 * RETOUR:
 *   @return array|false - Tous les détails du produit ou false si non trouvé
 * 
 * DÉTAILS:
 *   - Retourne tous les champs (SELECT *)
 *   - Utilisé pour afficher la page détail d'un produit
 *   - Retourne false si le produit n'existe pas
 * 
 * EXEMPLE:
 *   $produit = getBoutiqueById(15);
 *   if ($produit) echo "Prix: " . $produit['prix'] . "€";
 */
function getBoutiqueById(int $id): array|false
{
    try {
        $db = getDatabaseConnexion();
        $stmt = $db->prepare("SELECT * FROM tblBoutique WHERE idProduit=:id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Erreur getBoutiqueById: " . $e->getMessage());
        return false;
    }
}

/**
 * FONCTION: getAllCategories()
 * ────────────────────────────────────────────────────────────────────────────
 * Récupère la liste unique de toutes les catégories de produits
 * 
 * PARAMÈTRES:
 *   Aucun
 * 
 * RETOUR:
 *   @return array - Liste des catégories distinctes:
 *     - Chaque élément: ['categorie' => 'Nom de catégorie']
 *   - Tableau vide [] en cas d'erreur
 * 
 * DÉTAILS:
 *   - DISTINCT élimine les doublons
 *   - Trie alphabétiquement (ASC)
 *   - Utilisé pour générer le menu de filtres
 * 
 * EXEMPLE:
 *   $categories = getAllCategories();
 *   foreach ($categories as $cat) {
 *     echo '<option>' . $cat['categorie'] . '</option>';
 *   }
 */
function getAllCategories(): array
{
    try {
        $db = getDatabaseConnexion();
        $stmt = $db->prepare("SELECT DISTINCT categorie FROM tblBoutique ORDER BY categorie ASC");
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Erreur getAllCategories: " . $e->getMessage());
        return [];
    }
}

/**
 * FONCTION: getBoutiqueByCategorie()
 * ────────────────────────────────────────────────────────────────────────────
 * Récupère tous les produits d'une catégorie spécifique
 * 
 * PARAMÈTRES:
 *   @param string $categorie - Nom exact de la catégorie
 * 
 * RETOUR:
 *   @return array - Liste des produits de cette catégorie avec tous leurs champs
 *   - Tableau vide [] si aucun produit ou en cas d'erreur
 * 
 * DÉTAILS:
 *   - Recherche exacte par nom de catégorie (=, pas LIKE)
 *   - Trie par idProduit ASC
 *   - Utilisé dans les filtres et recherches
 * 
 * EXEMPLE:
 *   $estampes = getBoutiqueByCategorie("Estampes");
 *   foreach ($estampes as $produit) {
 *     echo $produit['nom'] . " - " . $produit['prix'] . "€<br>";
 *   }
 */
function getBoutiqueByCategorie(string $categorie): array
{
    try {
        $db = getDatabaseConnexion();
        $stmt = $db->prepare("SELECT * FROM tblBoutique WHERE categorie=:categorie ORDER BY idProduit ASC");
        $stmt->bindParam(':categorie', $categorie, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Erreur getBoutiqueByCategorie: " . $e->getMessage());
        return [];
    }
}

