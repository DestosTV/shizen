<?php

/**
 * Contrôleur - Affiche la page de liste des produits boutique
 *
 * Ce contrôleur gère l'affichage de tous les produits de la boutique avec
 * possibilité de filtrer par catégorie. Affiche les catégories disponibles
 * pour permettre au client de filtrer facilement.
 *
 * Sécurité & Validation :
 * - Récupère paramètre catégorie depuis querystring ($_GET['categorie'])
 * - Valide avec htmlspecialchars() pour prévenir XSS
 * - Pas d'authentification requise (page publique)
 * - ID catégorie est string (pas d'injection SQL si préparé en BD)
 *
 * Flux d'exécution :
 * 1. Charge modèle (model.php)
 * 2. Récupère toutes les catégories via getAllCategories()
 * 3. Vérifie si paramètre catégorie présent en URL
 * 4. Si catégorie sélectionnée : filtre produits par catégorie
 * 5. Si pas de catégorie : affiche tous les produits
 * 6. Prépare données pour vue
 * 7. Rend page avec layout commun
 *
 * Filtrage par catégorie :
 * - URL sans filtre : ?route=boutique → affiche tous produits
 * - URL avec filtre : ?route=boutique&categorie=Thé → affiche produits Thé
 * - Catégorie invalide : retourne array vide (vue affiche "aucun produit")
 * - htmlspecialchars() : Échappe HTML pour sécurité
 *
 * Données passées à la vue :
 * - boutiques : Tableau produits (tous ou filtrés par catégorie)
 * - categories : Liste toutes les catégories (pour dropdown/menu filtre)
 * - categorie_selectionnee : Catégorie active (utilisée pour highlight/sélection)
 * - css : Fichier CSS spécifique (boutique.css)
 * - page_title : Titre SEO "Shizen - Boutique"
 *
 * @return void Affiche page HTML directement (aucun retour)
 *
 * @see getAllCategories() - Fonction modèle retournant toutes catégories
 * @see getAllBoutique() - Fonction modèle retournant tous produits
 * @see getBoutiqueByCategorie() - Fonction modèle filtrant produits par catégorie
 * @see generatePage() - Fonction core rendant vue + layout
 *
 * Exemple sans filtre :
 * URL : ?route=boutique
 * - categorie_selectionnee = '' (vide)
 * - Récupère tous produits (ex: 25 produits)
 * - Affiche dropdown catégories + tous les produits
 *
 * Exemple avec filtre :
 * URL : ?route=boutique&categorie=Thé
 * - categorie_selectionnee = 'Thé'
 * - Récupère produits WHERE categorie = 'Thé' (ex: 8 produits)
 * - Affiche dropdown avec "Thé" sélectionné + 8 produits
 *
 * Performance :
 * - Récupère toutes catégories (généralement < 20)
 * - Récupère tous produits ou filtrés (peut être gros si > 1000 produits)
 * - Considérer pagination si catalogue volumineux
 *
 * Amélioration future :
 * - Ajouter pagination si nombreux produits
 * - Ajouter tri (prix, date, popularité)
 * - Ajouter recherche par mot-clé
 * - Ajouter filtres prix (min/max)
 */
function generateBoutiquePage()
{
    require_once 'app/model/model.php';

    // Récupère toutes les catégories disponibles
    // Utilisé pour afficher menu/dropdown de filtre
    $categories = getAllCategories();

    // Vérifie si un filtre de catégorie est appliqué
    $categorie_selectionnee = '';
    if (!empty($_GET['categorie'])) {
        // Récupère catégorie du querystring et échappe pour XSS protection
        $categorie_selectionnee = htmlspecialchars($_GET['categorie']);
        // Récupère produits filtrés par catégorie
        $boutiques = getBoutiqueByCategorie($categorie_selectionnee);
    } else {
        // Récupère tous les produits (pas de filtre)
        $boutiques = getAllBoutique();
    }

    // Prépare données pour la vue
    $meta_description = 'Découvrez notre boutique d\'articles authentiques japonais : thé, décoration, artisanat et produits culturels';
    $meta_keywords = 'boutique japonaise, articles japon, thé japonais, décoration japonaise, produits authentiques, artisanat japon, shizen shop';
    
    $data = [
        'css' => 'boutique.css',                                 // CSS spécifique page boutique
        'page_title' => "Shizen - Boutique",                    // Titre SEO/meta
        'meta_description' => $meta_description,                // Description SEO
        'meta_keywords' => $meta_keywords,                      // Mots-clés SEO
        'view' => 'app/view/boutique.view.php',                 // Template vue boutique
        'layout' => 'app/view/common/layout.php',               // Layout commun header/footer
        'boutiques' => $boutiques,                              // Produits (tous ou filtrés)
        'categories' => $categories,                            // Toutes catégories (pour menu)
        'categorie_selectionnee' => $categorie_selectionnee,    // Catégorie active (pour highlight)
    ];

    // Rend page avec layout
    // generatePage() sort HTML directement
    generatePage($data);
}
