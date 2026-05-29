<?php

/**
 * Fonction de génération - Page d'accueil / Accueil principal
 *
 * Génère la page d'accueil du site Shizen.
 * Page statique qui affiche les contenus principaux du site :
 * - Présentation générale de Shizen
 * - Meilleurs temples
 * - Actualité récente
 * - Boutons CTA (Call To Action)
 * - Actualité de la saison
 *
 * Rôle de cette page :
 * - Premier point d'entrée utilisateurs
 * - Présentation de la marque/mission Shizen
 * - Navigation vers sections majeures (temples, actualités, boutique)
 * - Engouement utilisateurs (testimonials, avis)
 * - SEO : Page index (primordiale pour référencement)
 * - Conversion : CTA vers boutique/newsletter
 *
 * Architecture générale :
 * Cette page n'effectue AUCUNE action spéciale :
 * - Pas de requête base données complexe
 * - Pas de paramètres URL (pas de filtrage)
 * - Pas de traitement de formulaire (GET/POST)
 * - Contenu essentiellement statique (layout + vue)
 * - Les données dynamiques (avis, temples, actualités) sont chargées
 *   directement dans la vue (require_once app/view/index.view.php)
 *
 * Flux d'exécution simplifié :
 * 1. Utilisateur accès URL racine (https://morganduchamp.techniquesmedia.com/shizen/ ou ?route=index)
 * 2. Routeur charge index.controller.php
 * 3. generateIndexPage() exécutée
 * 4. Assemble données minimales ($data array)
 * 5. Appelle generatePage() (core function)
 * 6. generatePage() :
 *    - extract() variables
 *    - require_once la vue
 *    - Capture output (ob_start/ob_get_clean)
 *    - require_once layout
 * 7. HTML complet envoyer navigateur
 * 8. Navigateur affiche page d'accueil
 *
 * Données transmises à la vue :
 * - css : fichier CSS spécifique 'styles.css'
 *   Contient styling de la page d'accueil (sections, hero, etc.)
 * - page_title : 'Shizen'
 *   Utilisé en <title> et pour meta OpenGraph
 *   Simplifié : pas de sous-titre (contrairement à autres pages)
 * - view : Chemin complet vue index
 * - layout : Chemin common layout (header/footer partagé)
 * - temple : AUCUNE donnée métier (tout en vue)
 *
 * Responsabilité Vue (index.view.php) :
 * La vue est responsable de :
 * - Charger les données dynamiques (avis, temples, actualités)
 * - Afficher contenu HTML
 * - Gérer logique d'affichage conditionnel
 * Exemple dans vue :
 * <?php
 *     $avisRecents = getAvisRecents(5); // Requête BD
 *     $templesFeatured = getTemplesFeatured(3);
 *     $actualitesRecentes = getActualitesRecentes(5, 1); // 1=affichées
 * ?>
 * <section>Avis:</section>
 * <?php foreach ($avisRecents as $avis): ?>
 *     <div><?php echo htmlspecialchars($avis['contenu']); ?></div>
 * <?php endforeach; ?>
 *
 * Considérations de sécurité :
 * - Page publique : Aucune authentification requise
 * - Pas d'input utilisateur : Aucune validation nécessaire
 * - Output : Vue responsable htmlspecialchars() sur données BD
 * - Cache : Candidate pour cache HTTP (contenu semi-statique)
 *
 * Performance & optimisations :
 * - Aucun query parameter : Caching HTTP facile
 * - Cache Browser : 1 jour (contenu rarement change)
 * - Cache Server : 1-6 heures (données réactualisées régulièrement)
 * - CSS combiné : styles.css chargé une seule fois
 * - Lazy loading images possibles (hero, thumbnails)
 * - API endpoint alternatif pour data (AJAX) si needed
 *
 * SEO considérations :
 * - Titre simple 'Shizen' (éviter répétition)
 * - Meta description en layout (manquant actuellement)
 * - H1 unique doit être en vue
 * - Structure sémantique HTML (sections, articles)
 * - Schema.org markup (Organization, LocalBusiness) recommandé
 * - Open Graph tags (réseaux sociaux) en layout
 * - Robots.txt : Indexer cette page
 *
 * Amélioration future suggérée :
 * 1. Ajouter meta description dynamique en contrôleur
 * 2. Implémenter cache HTTP headers
 * 3. SEO : Ajouter schema.org markup JSON-LD
 * 4. A/B Testing : Variantes des CTA buttons
 * 5. Analytics : Tracking d'événements (clics CTA)
 * 6. Personnalisation : Contenu basé session utilisateur
 * 7. Progressive : Contenu + footer lazy-loaded en AJAX
 * 8. Monitoring : Temps chargement page (Web Vitals)
 *
 * @return void Aucun retour (output HTML généré par generatePage)
 *
 * Exemple d'appel (routing) :
 * // index.php (routeur principal)
 * if ($route === 'index' || $route === '') {
 *     require_once 'app/controller/index.controller.php';
 *     generateIndexPage();
 * }
 */
function generateIndexPage()
{
    $meta_description = 'Découvrez les temples du Japon, voyages culturels et expériences uniques avec Shizen. Explorez notre boutique d\'articles authentiques japonais.';
    $meta_keywords = 'voyage japon, temples, culture japonaise, hanami, expérience japon, boutique japanese, guide temple, shizen voyage';
    
    $data = [
        'css' => 'styles.css',
        'page_title' => "Shizen",
        'meta_description' => $meta_description,
        'meta_keywords' => $meta_keywords,
        'view' => 'app/view/index.view.php',
        'layout' => 'app/view/common/layout.php',
    ];

    generatePage($data);
}
