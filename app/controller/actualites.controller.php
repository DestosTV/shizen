<?php

/**
 * Contrôleur - Affiche la page de liste des actualités
 *
 * Ce contrôleur récupère toutes les actualités depuis la base de données et les affiche
 * en tant que liste filtrée. Il gère le filtrage de visibilité pour afficher uniquement
 * les actualités publiées (afficher = 1) aux utilisateurs finaux.
 *
 * Sécurité & Filtrage :
 * - Récupère toutes les actualités via la fonction modèle getAllActualites()
 * - Applique un filtrage côté client pour montrer uniquement les actualités publiées (afficher = 1)
 * - Le filtrage s'assure que les actualités non publiées/brouillons restent cachées
 * - Les données passées à la vue sont pré-filtrées pour cohérence
 *
 * Rôle du champ 'afficher' :
 * La colonne 'afficher' dans tblActualites agit comme un bouton visibilité :
 * - afficher = 1 : Publiée (visible au public)
 * - afficher = 0 : Brouillon ou cachée (admin uniquement)
 * Ceci permet aux admins de contrôler quelles actualités s'affichent sans les supprimer.
 *
 * Flux de données :
 * 1. Interroge la base via getAllActualites() pour récupérer toutes les actualités
 * 2. Filtre avec array_filter() pour garder uniquement les actualités afficher = 1
 * 3. Passe la liste filtrée à la vue pour rendu
 * 4. Vue rend les actualités en liste/grille (voir actualites.view.php)
 * 5. Chaque actualité lie vers page détail via ?route=actualite-detail&id=X
 *
 * @return void Sort la page HTML directement (pas de retour)
 *
 * @see getAllActualites() - Fonction modèle BD retournant toutes les actualités avec tous champs
 * @see array_filter() - PHP built-in pour filtrer un tableau par condition
 * @see generatePage() - Fonction contrôleur core rendant vue et layout
 *
 * Exemple :
 * La base de données contient :
 * - ID 1 : "Festival de Kyoto" (afficher = 1) ✓ S'affichera
 * - ID 2 : "Offre spéciale" (afficher = 0) ✗ Cachée du public
 * - ID 3 : "Visite guidée" (afficher = 1) ✓ S'affichera
 *
 * Résultat passé à la vue :
 * $actualites = [
 *     ['id' => 1, 'nom' => 'Festival de Kyoto', 'afficher' => 1, ...],
 *     ['id' => 3, 'nom' => 'Visite guidée', 'afficher' => 1, ...]
 * ]
 *
 * Considérations de performance :
 * - array_filter() s'applique en PHP (post-requête)
 * - Pour grandes bases de données (1000+ actualités), envisager filtrage en SQL
 * - Approche actuelle charge toutes les actualités en mémoire avant filtrage
 *
 * Structure de sortie :
 * - CSS : actualites.css (styling liste/grille)
 * - Titre : "Shizen - Actualités" (titre meta SEO)
 * - Vue : actualites.view.php (rend les actualités filtrées)
 * - Layout : layout.php (wrapper commun header/footer)
 */
function generateActualitesPage()
{
    // Récupère toutes les actualités depuis la base de données
    // Retourne un tableau associatif avec tous les champs pour chaque actualité
    $actualites = getAllActualites();

    // Filtre pour afficher uniquement les actualités publiées
    // Garde uniquement les actualités où la colonne afficher = 1
    // Ceci sépare les brouillons/contenu caché de la vue publique
    // Note : Modifie le tableau en place (préserve les clés numériques)
    $actualites = array_filter($actualites, function ($actualite) {
        return isset($actualite['afficher']) && $actualite['afficher'] == 1;
    });

    // Prépare l'objet données pour le rendu de la vue
    // Contient CSS, titre page, chemins templates, et liste actualités filtrée
    $meta_description = 'Suivez les dernières actualités sur la culture japonaise, les festivals, voyages et événements avec Shizen.';
    $meta_keywords = 'actualités japon, festivals japonais, nouvelles culture japon, événements temple, guide voyage japon, actualités culture';
    
    $data = [
        'css' => 'actualites.css',                                  // Styling liste/grille
        'page_title' => "Shizen - Actualités",                      // Titre meta SEO
        'meta_description' => $meta_description,                    // Description SEO
        'meta_keywords' => $meta_keywords,                          // Mots-clés SEO
        'view' => 'app/view/actualites.view.php',                   // Template vue liste
        'layout' => 'app/view/common/layout.php',                   // Wrapper header/footer
        'actualites' => $actualites,                                // Tableau actualités filtrée
    ];

    // Rend la page avec layout et vue
    // generatePage() sort le HTML directement
    generatePage($data);
}
