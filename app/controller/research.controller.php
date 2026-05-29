<?php

require_once 'app/model/model.php';
require_once 'app/model/research.model.php';

/**
 * Fonction de génération - Page de recherche multi-catégories
 *
 * Affiche résultats recherche sur site complet (temples, actualités, boutique).
 * Page dynamic basée paramètres URL GET.
 * Supporte recherche globale ou filtrée par catégorie.
 *
 * Rôle de cette page :
 * - Permettre utilisateurs chercher contenu spécifique
 * - Recherche sur 3 catégories : temples, actualités, produits
 * - Filtrage optionnel par catégorie
 * - Affichage résultats unifiés avec source
 * - SEO : Mots-clés long-tail (recherche utilisateur)
 *
 * Flux d'accès :
 * 1. User tape dans barre recherche (header/navbar)
 * 2. Formulaire POST/GET vers ?route=research&nom=XXX
 * 3. Optionnel : filtrer par catégorie ?filter=temples|actualites|boutique|all
 * 4. generateResearchPage() exécutée
 * 5. Récupère + valide paramètres URL
 * 6. Appelle model search functions (temples, actualites, boutique)
 * 7. Assemble résultats + compte totaux
 * 8. Passe données à vue
 * 9. Vue affiche résultats formatés (par catégorie si needed)
 *
 * Paramètres URL :
 * - ?route=research (obligatoire)
 * - &nom=XXX (terme recherche - optionnel mais recommandé)
 * - &filter=all|temples|actualites|boutique (optionnel, défault 'all')
 *
 * Exemples d'URLs :
 * - ?route=research&nom=Kyoto → Cherche "Kyoto" dans toutes catégories
 * - ?route=research&nom=Buddha&filter=temples → Cherche "Buddha" temples seulement
 * - ?route=research&nom=tea&filter=boutique → Cherche "tea" dans produits
 * - ?route=research → Aucun terme (affiche page vide)
 *
 * Récupération + validation paramètres :
 * Terme recherche :
 * ```
 * $searchTerm = isset($_GET['nom']) ? htmlspecialchars(...) : '';
 * ```
 * - isset() : Vérifie présence clé 'nom'
 * - htmlspecialchars() : Échappe HTML (<>&"')
 * - ENT_QUOTES : Échappe guillemets simples et doubles
 * - UTF-8 : Encoding caractères spéciaux
 * - Défault '' : String vide si pas fourni
 * Sécurité : Prévient XSS (injection HTML/JavaScript)
 *
 * Filtre catégorie :
 * ```
 * $filter = isset($_GET['filter']) ? htmlspecialchars(...) : 'all';
 * ```
 * - isset() : Vérifie présence clé 'filter'
 * - htmlspecialchars() : Échappe HTML
 * - Défault 'all' : Cherche toutes catégories
 * - Valeurs possibles : 'all', 'temples', 'actualites', 'boutique'
 * - ATTENTION : Pas de validation valeurs
 *   Bug : ?filter=xyz passe sans erreur
 *   Solution : Ajouter validation whitelist
 *   if (!in_array($filter, ['all', 'temples', 'actualites', 'boutique']))
 *
 * Initialisation résultats :
 * ```
 * $temples = [];
 * $actualites = [];
 * $boutique = [];
 * ```
 * - Arrays vides par défaut
 * - Remplis seulement si searchTerm non vide
 * - Pas de requête BD si terme vide
 * - Performance : Évite requête inutile
 *
 * Logique recherche conditionnelle :
 * Condition principale :
 * ```
 * if (!empty($searchTerm)) {
 *     // Seulement si terme fourni
 * }
 * ```
 * - !empty() : Vérifie string non vide après trim
 * - Rejette '0', '', null, false
 * - Évite recherche vide
 *
 * Filtrage temples :
 * ```
 * if ($filter === 'all' || $filter === 'temples') {
 *     $temples = searchTemples($searchTerm);
 * }
 * ```
 * - Cherche temples SI : filter='all' OU filter='temples'
 * - Appelle model function searchTemples($searchTerm)
 * - Retour array résultats temples
 * - Peut être vide (aucun match)
 *
 * Filtrage actualites :
 * ```
 * if ($filter === 'all' || $filter === 'actualites') {
 *     $actualites = searchActualites($searchTerm);
 * }
 * ```
 * - Cherche actualites SI : filter='all' OU filter='actualites'
 * - Appelle model function searchActualites($searchTerm)
 * - Retour array résultats
 *
 * Filtrage boutique :
 * ```
 * if ($filter === 'all' || $filter === 'boutique') {
 *     $boutique = searchBoutique($searchTerm);
 * }
 * ```
 * - Cherche boutique SI : filter='all' OU filter='boutique'
 * - Appelle model function searchBoutique($searchTerm)
 * - Retour array résultats produits
 *
 * Comptage résultats :
 * ```
 * $totalResults = count($temples) + count($actualites) + count($boutique);
 * ```
 * - count() : Nombre d'éléments array
 * - Somme totale de tous résultats
 * - Affichage vue : "15 résultats trouvés"
 * - UX : Feedback utilisateur si aucun résultat
 *
 * Données transmises à la vue :
 * - css : 'research.css'
 *   Styling résultats recherche (liste, cards, filtre)
 * - page_title : "Shizen - Recherche"
 *   Titre SEO statique (pas dynamique avec terme)
 *   Amélioration : "Shizen - Résultats: XXX"
 * - view : 'app/view/research.view.php'
 *   Template affichage résultats
 * - layout : 'app/view/common/layout.php'
 *   Layout commun (header/footer)
 * - searchTerm : Terme recherche (affiché + formulaire)
 * - filter : Filtre sélectionné (pour highlight)
 * - temples : Array résultats temples
 * - actualites : Array résultats actualites
 * - boutique : Array résultats produits
 * - totalResults : Nombre total résultats
 *
 * Responsabilité Vue (research.view.php) :
 * - Afficher barre recherche (avec term, filter)
 * - Afficher résultats par catégorie (tabs, sections)
 * - Chaque résultat : image, titre, description, lien
 * - Message "Aucun résultat" si totalResults = 0
 * - Pagination si >10 résultats (optionnel)
 * - Faceted search : Affiner par catégorie
 *
 * Responsabilité Model (research.model.php) :
 * - searchTemples($term) : Cherche temples par nom/description
 * - searchActualites($term) : Cherche actualites par titre/contenu
 * - searchBoutique($term) : Cherche produits par nom/description
 * - Implémenter : LIKE "%term%" (case-insensitive)
 * - Sécurité : Prepared statements (parameterized queries)
 * - Performance : Indexes sur colonnes recherchées
 *
 * Sécurité - Points critiques :
 * 1. XSS prevention : htmlspecialchars() sur $_GET['nom']
 *    Prévient : <script>alert(1)</script> injecté
 * 2. Filter bypass : Valider $filter whitelist
 *    Bug potentiel : ?filter='; DROP TABLE;-- passe
 *    Solution : if (!in_array($filter, allowed_values))
 * 3. SQL injection : Model doit utiliser prepared statements
 *    NOT : SELECT * FROM temples WHERE nom LIKE '%' . $term . '%'
 *    OUI : SELECT * FROM temples WHERE nom LIKE ? (bind param)
 * 4. Blind search : Chercher sur colonnes indexées
 *    Performance : CREATE INDEX idx_temples_nom ON temples(nom)
 *
 * Performance & optimisations :
 * - Indexes BD : Colonnes nom/titre/description
 * - Limit résultats : Max 50 par catégorie
 * - Cache : Résultats populaires (Redis)
 * - Pagination : 10 résultats par page
 * - Typo tolerance : Fuzzy matching (Levenshtein)
 * - Suggestions : "Voulez-vous dire... ?"
 *
 * SEO considérations :
 * - Titre dynamique : "Résultats pour 'XXX'"
 * - Meta description : "50 résultats trouvés"
 * - URL: ?route=research&nom=kyoto (searchable)
 * - Schema.org : SearchResultsPage markup
 * - Robots : Index page recherche (peut être bloquée)
 * - Canonical : ?route=research&nom=kyoto&filter=all
 *
 * @return void Aucun retour (output HTML généré par generatePage)
 *
 * Exemple d'appel (routing) :
 * // index.php (routeur principal)
 * if ($route === 'research') {
 *     require_once 'app/controller/research.controller.php';
 *     generateResearchPage();
 * }
 */
function generateResearchPage()
{
    $searchTerm = isset($_GET['nom']) ? htmlspecialchars($_GET['nom'], ENT_QUOTES, 'UTF-8') : '';
    $filter = isset($_GET['filter']) ? htmlspecialchars($_GET['filter'], ENT_QUOTES, 'UTF-8') : 'all';

    $temples = [];
    $actualites = [];
    $boutique = [];

    if (!empty($searchTerm)) {
        if ($filter === 'all' || $filter === 'temples') {
            $temples = searchTemples($searchTerm);
        }
        if ($filter === 'all' || $filter === 'actualites') {
            $actualites = searchActualites($searchTerm);
        }
        if ($filter === 'all' || $filter === 'boutique') {
            $boutique = searchBoutique($searchTerm);
        }
    }

    $totalResults = count($temples) + count($actualites) + count($boutique);

    $data = [
        'css' => 'research.css',
        'page_title' => "Shizen - Recherche",
        'view' => 'app/view/research.view.php',
        'layout' => 'app/view/common/layout.php',
        'searchTerm' => $searchTerm,
        'filter' => $filter,
        'temples' => $temples,
        'actualites' => $actualites,
        'boutique' => $boutique,
        'totalResults' => $totalResults,
    ];

    generatePage($data);
}
