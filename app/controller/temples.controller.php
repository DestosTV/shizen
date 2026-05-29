<?php

/**
 * Fonction de génération - Page Liste des Temples
 *
 * Affiche liste complète des temples disponibles sur le site.
 * Page publique avec tous les temples marqués comme "affichables".
 * Chaque temple linkable vers sa fiche détail (fiche-carte.controller.php).
 *
 * Rôle de cette page :
 * - Afficher catalogue complet temples Japon
 * - Navigation principale vers fiches détail
 * - Galerie/liste temples avec images miniatures
 * - Filtrage optionnel (par région, type, etc.)
 * - SEO : Page index temples (structure site)
 * - Exploration : Découverte temples par utilisateurs
 *
 * Flux d'accès :
 * 1. User clique "Temples" (menu navigation)
 * 2. Accès ?route=temples
 * 3. generateTemplesPage() exécutée
 * 4. Récupère tous temples : getAllTemple()
 * 5. Filtre temples affichables : afficher=1
 * 6. Passe array temples à vue
 * 7. Vue affiche liste/galerie temples
 * 8. User clique temple → lien vers ?route=fiche-carte&id=X
 *
 * Récupération temples :
 * ```
 * $temples = getAllTemple();
 * ```
 * - Appelle model function : getAllTemple()
 * - Retour : Array de tous temples BD
 * Exemple structure retour :
 * ```
 * [
 *     [
 *         'id' => 1,
 *         'nom' => 'Kinkaku-ji',
 *         'description' => '...',
 *         'afficher' => 1,
 *         'image' => '/img/kinkaku-ji.jpg',
 *         'region' => 'Kyoto'
 *     ],
 *     [
 *         'id' => 2,
 *         'nom' => 'Fushimi Inari',
 *         'description' => '...',
 *         'afficher' => 0,  // Masqué (sera retiré)
 *         'image' => '/img/fushimi.jpg',
 *         'region' => 'Kyoto'
 *     ],
 *     ...
 * ]
 * ```
 *
 * Filtrage temples affichables :
 * ```
 * $temples = array_filter($temples, function ($temple) {\n *     return isset($temple['afficher']) && $temple['afficher'] == 1;\n * });\n * ```
 * - array_filter() : Conserve éléments correspondant condition
 * - Callback anonyme : Chaque temple passe dans fonction
 * - isset($temple['afficher']) : Clé 'afficher' existe
 * - $temple['afficher'] == 1 : Valeur = 1 (affiché)
 * - Résultat : Array seulement temples afficher=1
 *
 * Logique filtrage détaillée :
 * - Temples avec afficher=0 : Retirés (draft, suppression logique)
 * - Temples avec afficher=null : Retirés (isset retour false)
 * - Temples avec afficher=1 : Conservés (public)
 * - Temples avec afficher='1' : Conservés (string '1' == 1)
 * - Temples avec afficher=true : Conservés (true == 1)
 * Sécurité : Empêche d'afficher temples non-publiés
 *
 * Données transmises à la vue :
 * - css : 'temples.css'
 *   Styling liste/galerie temples
 * - page_title : "Shizen - Temples"
 *   Titre SEO
 * - view : 'app/view/temples.view.php'
 *   Template affichage liste temples
 * - layout : 'app/view/common/layout.php'
 *   Layout commun (header/footer)
 * - temples : Array temples filtrés (afficher=1)
 *
 * Responsabilité Vue (temples.view.php) :
 * - Afficher liste/galerie temples
 * - Chaque temple : image miniature + titre + description courte
 * - Bouton "Voir fiche" → lien ?route=fiche-carte&id=X
 * - Pagination (si >20 temples)
 * - Optionnel : Filtres (région, type, popularité)
 * - Optionnel : Sorting (A-Z, popularité)
 *
 * Structure recommandée Vue :
 * ```
 * <div class="temples-grid">
 *     <?php foreach ($temples as $temple): ?>
 *         <div class="temple-card">
 *             <img src="<?php echo htmlspecialchars($temple['image']); ?>" alt="">
 *             <h3><?php echo htmlspecialchars($temple['nom']); ?></h3>
 *             <p><?php echo htmlspecialchars(substr($temple['description'], 0, 100)) . '...'; ?></p>
 *             <a href="?route=fiche-carte&id=<?php echo $temple['id']; ?>">Voir fiche</a>
 *         </div>
 *     <?php endforeach; ?>
 * </div>
 * ```
 *
 * Performance :
 * - Requête BD unique : getAllTemple()
 * - array_filter() : Opération mémoire (pas BD)
 * - Caching : Cache résultats getAllTemple()
 *   Stratégie : Cache 1 jour (temples rarement change)
 * - Pagination : Recommandé si >50 temples
 *
 * SEO considérations :
 * - Titre : "Shizen - Temples" (bon)
 * - Meta description : "Découvrez XXX temples..."
 * - H1 : "Temples" ou "Les Temples du Japon"
 * - Schema.org : ItemList + LocalBusiness per item
 * - Robots : Index page (important pour SEO)
 * - Breadcrumbs : Home > Temples
 * - Internal linking : Vers fiches détail temples
 *
 * Sécurité :
 * - Filtrage afficher=1 : Empêche accès temples draft/supprimés
 * - htmlspecialchars() : Vue responsable (échapper output)
 * - Pas d'authentification : Page publique
 * - Pas d'input utilisateur : Aucune validation nécessaire
 *
 * @return void Aucun retour (output HTML généré par generatePage)
 *
 * Exemple d'appel (routing) :
 * // index.php (routeur principal)
 * if ($route === 'temples') {
 *     require_once 'app/controller/temples.controller.php';
 *     generateTemplesPage();
 * }
 */
function generateTemplesPage()
{
    $temples = getAllTemple();

    // Filtrer uniquement les temples avec afficher = 1
    $temples = array_filter($temples, function ($temple) {
        return isset($temple['afficher']) && $temple['afficher'] == 1;
    });

    $meta_description = 'Explorez notre sélection des plus beaux temples du Japon avec descriptions détaillées, localisation et informations pratiques.';
    $meta_keywords = 'temples japon, sanctuaires shinto, temples bouddhistes, visite temple japon, architecture temple, kintaku-ji, fushimi inari';
    
    $data = [
        'css' => 'temples.css',
        'page_title' => "Shizen - Temples",
        'meta_description' => $meta_description,
        'meta_keywords' => $meta_keywords,
        'view' => 'app/view/temples.view.php',
        'layout' => 'app/view/common/layout.php',
        'temples' => $temples,
    ];

    generatePage($data);
}
