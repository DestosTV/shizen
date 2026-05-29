<?php

/**
 * ================================================================================
 * RESEARCH MODEL - Fonctions de recherche multi-catégories
 * ================================================================================
 * Ce fichier contient les requêtes de recherche pour :
 * - Temples (par nom, ville, province)
 * - Actualités (par nom, miniDescription)
 * - Boutique (par nom, description, catégorie)
 * 
 * Tous utilisent LIKE avec wildcards (%) pour recherche flexible
 * ================================================================================
 */

/**
 * FONCTION: searchTemples()
 * ────────────────────────────────────────────────────────────────────────────
 * Recherche les temples par critères multiples (nom, ville, province)
 * 
 * PARAMÈTRES:
 *   @param string $search - Terme de recherche (peut être partiel)
 * 
 * RETOUR:
 *   @return array - Liste des temples correspondants avec colonnes:
 *     - idTemple: Identifiant
 *     - nom: Nom du temple
 *     - ville: Ville où se trouve le temple
 *     - province: Province/région
 *     - photo: Chemin de l'image
 *     - miniDescription: Courte description d'aperçu
 *   - Tableau vide [] en cas d'erreur ou aucun résultat
 * 
 * DÉTAILS:
 *   - Recherche LIKE sur: nom OR ville OR province
 *   - Trie par nom ASC (alphabétique)
 *   - Utilise wildcards (%) pour recherche partielle
 *   - Insensible à la casse (LIKE en MySQL)
 * 
 * EXEMPLE:
 *   $temples = searchTemples("Kyoto");
 *   // Retourne: temples avec "Kyoto" dans nom, ville ou province
 *   
 *   $temples = searchTemples("kin");
 *   // Retourne: "Kinkaku-ji" et autres temples avec "kin"
 */
function searchTemples(string $search): array
{
    try {
        $db = getDatabaseConnexion();
        // Ajoute les wildcards pour LIKE (recherche partielle)
        $searchTerm = '%' . $search . '%';
        $stmt = $db->prepare("SELECT idTemple, nom, ville, province, photo, miniDescription FROM tblTemples WHERE nom LIKE :search OR ville LIKE :search OR province LIKE :search ORDER BY nom ASC");
        $stmt->bindParam(':search', $searchTerm, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Erreur searchTemples: " . $e->getMessage());
        return [];
    }
}

/**
 * FONCTION: searchActualites()
 * ────────────────────────────────────────────────────────────────────────────
 * Recherche les actualités par nom ou miniDescription
 * 
 * PARAMÈTRES:
 *   @param string $search - Terme de recherche (peut être partiel)
 * 
 * RETOUR:
 *   @return array - Liste des actualités correspondantes avec colonnes:
 *     - idActu: Identifiant de l'actualité
 *     - nom: Titre de l'actualité
 *     - dateParution: Date de publication
 *     - photo: Image de l'actualité
 *     - miniDescription: Courte description affichée en aperçu
 *   - Tableau vide [] en cas d'erreur ou aucun résultat
 * 
 * DÉTAILS:
 *   - Recherche LIKE sur: nom OR miniDescription
 *   - Trie par dateParution DESC (plus récentes en premier)
 *   - Utilise wildcards (%) pour recherche partielle
 *   - Insensible à la casse
 * 
 * EXEMPLE:
 *   $actualites = searchActualites("festival");
 *   // Retourne: actualités avec "festival" dans titre ou description
 *   
 *   $actualites = searchActualites("2024");
 *   // Retourne: actualités mentionnant 2024
 */
function searchActualites(string $search): array
{
    try {
        $db = getDatabaseConnexion();
        // Ajoute les wildcards pour LIKE
        $searchTerm = '%' . $search . '%';
        $stmt = $db->prepare("SELECT idActu, nom, dateParution, photo, miniDescription FROM tblActualites WHERE nom LIKE :search OR miniDescription LIKE :search ORDER BY dateParution DESC");
        $stmt->bindParam(':search', $searchTerm, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Erreur searchActualites: " . $e->getMessage());
        return [];
    }
}

/**
 * FONCTION: searchBoutique()
 * ────────────────────────────────────────────────────────────────────────────
 * Recherche les produits de la boutique par nom, description ou catégorie
 * 
 * PARAMÈTRES:
 *   @param string $search - Terme de recherche (peut être partiel)
 * 
 * RETOUR:
 *   @return array - Liste des produits correspondants avec colonnes:
 *     - idProduit: Identifiant du produit
 *     - nom: Nom du produit
 *     - categorie: Catégorie (ex: Estampes, Tissus, etc.)
 *     - prix: Prix du produit
 *     - description: Description complète du produit
 *   - Tableau vide [] en cas d'erreur ou aucun résultat
 * 
 * DÉTAILS:
 *   - Recherche LIKE sur: nom OR description OR categorie
 *   - Trie par nom ASC (alphabétique)
 *   - Utilise wildcards (%) pour recherche partielle
 *   - Insensible à la casse
 * 
 * EXEMPLE:
 *   $produits = searchBoutique("estampe");
 *   // Retourne: produits avec "estampe" dans nom, description ou catégorie
 *   
 *   $produits = searchBoutique("100");
 *   // Retourne: produits mentionnant "100" (ex: prix, dimensions, etc.)
 */
function searchBoutique(string $search): array
{
    try {
        $db = getDatabaseConnexion();
        // Ajoute les wildcards pour LIKE
        $searchTerm = '%' . $search . '%';
        $stmt = $db->prepare("SELECT idProduit, nom, categorie, prix, description FROM tblBoutique WHERE nom LIKE :search OR description LIKE :search OR categorie LIKE :search ORDER BY nom ASC");
        $stmt->bindParam(':search', $searchTerm, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log("Erreur searchBoutique: " . $e->getMessage());
        return [];
    }
}


