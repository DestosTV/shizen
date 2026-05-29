<?php

require_once 'app/model/avis.model.php';

/**
 * Contrôleur - Affiche la page de liste des avis paginée
 *
 * Ce contrôleur gère l'affichage des avis avec pagination côté client.
 * Les avis sont récupérés depuis la BD et affichés 8 par page.
 *
 * Sécurité & Validation :
 * - Récupère numéro page depuis querystring ($_GET['page'])
 * - Valide page : convertit en int, minimum 1
 * - Pas d'authentification requise (page publique)
 *
 * Flux d'exécution :
 * 1. Extrait et valide numéro page depuis URL
 * 2. Calcule décalage pour requête base de données (offset)
 * 3. Appelle getAvisPaginated(page, itemsPerPage)
 * 4. Récupère total avis via getTotalAvisCount()
 * 5. Calcule nombre pages : ceil(total / 8)
 * 6. Prépare données pour vue
 * 7. Rend page avec layout commun
 *
 * Paramètres pagination :
 * - Éléments par page : 8 avis (constant)
 * - Source page : URL querystring ?page=X
 * - Page invalide (0, négatif) : Ramenée à 1
 * - Page > maxPages : Affichée normalement (vue gère l'affichage)
 *
 * Données passées à la vue :
 * - avis : Tableau des 8 avis pour page actuelle
 * - currentPage : Numéro page actuelle (pour liens navigation)
 * - totalPages : Nombre pages total (pour liens navigation)
 * - totalAvis : Nombre total avis en BD (stats/info)
 * - css : Fichier CSS spécifique (avis.css)
 * - page_title : Titre SEO "Shizen - Avis"
 *
 * @return void Affiche page HTML directement (aucun retour)
 *
 * @see getAvisPaginated() - Fonction modèle retournant avis pour page donnée
 * @see getTotalAvisCount() - Fonction modèle retournant count total avis
 * @see generatePage() - Fonction core rendant vue + layout
 *
 * Exemple :
 * URL : ?route=avis&page=2
 * - Extrait page=2
 * - Calcule offset = (2-1)*8 = 8
 * - Récupère avis 8-15 depuis BD
 * - totalAvis = 33, totalPages = 5 (ceil(33/8))
 * - Affiche page 2 avec liens vers page 1, 3, etc.
 *
 * Cas limites :
 * - page=0 ou page=-5 : Ramenée à 1
 * - page manquante : Traité comme page=1
 * - page=100 (> maxPages) : Vue affiche "aucun avis"
 *
 * Performance :
 * - Récupère exactement 8 avis (LIMIT 8, OFFSET X)
 * - Deux requêtes BD : 1 pagination + 1 count
 * - Cache potentiel : Nombre pages change rarement
 */
function generateAvisPage()
{
    // Extrait et valide numéro page depuis querystring
    // max(1, ...) s'assure page >= 1
    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    
    // Nombre d'avis à afficher par page
    $perPage = 8;

    // Récupère avis pour page actuelle depuis BD
    // Tableau associatif contenant 8 avis max
    $avis = getAvisPaginated($page, $perPage);
    
    // Récupère nombre total avis dans BD
    $totalAvis = getTotalAvisCount();
    
    // Calcule nombre de pages
    // ceil = arrondi supérieur (ex: 33/8 = 4.125 → 5 pages)
    $totalPages = ceil($totalAvis / $perPage);

    // Prépare données pour la vue
    $meta_description = 'Lisez les avis des voyageurs et clients de Shizen sur nos voyages au Japon, nos services et notre boutique.';
    $meta_keywords = 'avis shizen, témoignages clients, avis voyages japon, avis boutique, expériences clients, évaluations';
    
    $data = [
        'css' => 'avis.css',                            // CSS spécifique page avis
        'page_title' => "Shizen - Avis",                // Titre SEO/meta
        'meta_description' => $meta_description,        // Description SEO
        'meta_keywords' => $meta_keywords,              // Mots-clés SEO
        'view' => 'app/view/avis.view.php',             // Template vue avis
        'layout' => 'app/view/common/layout.php',       // Layout commun header/footer
        'avis' => $avis,                                // Avis pour page actuelle
        'currentPage' => $page,                         // Page actuellement affichée
        'totalPages' => $totalPages,                    // Nombre pages total
        'totalAvis' => $totalAvis,                      // Nombre avis total (stats)
    ];

    // Rend page avec layout
    // generatePage() sort HTML directement
    generatePage($data);
}
