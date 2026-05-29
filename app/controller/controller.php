<?php

/**
 * Fonction core - Génère une page web complète avec layout
 *
 * Cette fonction est le cœur du système de rendu de l'application.
 * Elle assemble une vue (contenu spécifique page) + layout commun (header/footer)
 * pour produire le HTML complet d'une page web.
 *
 * Utilisation :
 * Appelée par TOUS les contrôleurs pour afficher une page.
 * Chaque contrôleur prépare array $data contenant :
 * - view : chemin template spécifique (ex: 'app/view/avis.view.php')
 * - layout : chemin layout commun (ex: 'app/view/common/layout.php')
 * - Autres clés : css, page_title, data métier, etc.
 *
 * Architecture MVC :
 * 1. Contrôleur : prépare données + appelle generatePage()
 * 2. generatePage() : assemble view + layout
 * 3. Layout : enveloppe HTML (header/footer commun à toutes pages)
 * 4. Vue : contenu spécifique page
 * 5. Sortie : HTML complet envoyé au navigateur
 *
 * Flux d'exécution détaillé :
 * 1. Reçoit array $data
 * 2. extract() : convertit clés array en variables ($data['css'] → $css)
 * 3. Récupère message flash (notification temporaire) depuis session
 * 4. Démarre output buffering (ob_start()) : capture HTML générés
 * 5. Inclut template vue (require_once $view) : génère contenu page
 * 6. Capture contenu en variable $content (ob_get_clean())
 * 7. Inclut layout : enveloppe le contenu
 * 8. Layout accède à $content + $css + toutes variables extraites
 * 9. HTML sortie directement au navigateur
 *
 * Output Buffering (ob_*) :
 * - ob_start() : Démarre capture output
 * - require_once $view : Génère HTML (capturé pas envoyé)
 * - ob_get_clean() : Récupère output + arrête capture
 * - $content : Variables HTML capturée prête pour layout
 * Avantage : Vue génère output → stocké dans variable → injecté dans layout
 *
 * Extract() et sécurité :
 * ATTENTION : extract() crée variables depuis clés array
 * Risque : Si $_GET/$_POST non filtrés, crée variables dangereuses
 * Ici : $data est préparé par contrôleurs (approuvé)
 * Bonne pratique : Ne jamais utiliser extract() sur input utilisateur direct
 * Approche sécurisée : Utiliser tableau associatif (ex: $data['cs']) plutôt que $css
 *
 * Messages flash :
 * Flash = notification temporaire (ex: "Produit ajouté!" après form)
 * Session basée : Stockée dans $_SESSION['flash']
 * Une seule fois : Supprimée après récupération (unset)
 * Usage : Affichage succès/erreur après redirections
 *
 * Données disponibles en vue + layout :
 * - Toutes clés de $data (css, page_title, view, layout, etc.)
 * - $content : HTML généré par la vue
 * - $flash : Message flash (null si aucun)
 * - Variables session : $_SESSION['user'], etc.
 * - Variables globals : $_GET, $_POST, etc.
 *
 * @param array $data Tableau contenant :
 *                    - 'view' (REQUIS) : Chemin template vue
 *                    - 'layout' (REQUIS) : Chemin template layout
 *                    - 'css' : Fichier CSS spécifique (ex: 'avis.css')
 *                    - 'js' : Fichier JavaScript spécifique (optionnel)
 *                    - 'page_title' : Titre SEO page (ex: 'Shizen - Avis')
 *                    - Autres clés : données métier (produits, articles, etc.)
 *
 * @return void Aucun retour (output HTML directement au navigateur)
 *
 * Exemple d'utilisation :
 * Dans contrôleur avis.controller.php :
 * ```
 * $data = [
 *     'css' => 'avis.css',
 *     'page_title' => 'Shizen - Avis',
 *     'view' => 'app/view/avis.view.php',
 *     'layout' => 'app/view/common/layout.php',
 *     'avis' => $avisArray,
 *     'totalAvis' => 25
 * ];
 * generatePage($data);
 * ```
 *
 * Flux résultant :
 * 1. extract($data) crée :
 *    $css = 'avis.css'
 *    $page_title = 'Shizen - Avis'
 *    $view = 'app/view/avis.view.php'
 *    $layout = 'app/view/common/layout.php'
 *    $avis = [...array...]
 *    $totalAvis = 25
 * 2. $flash = getFlashMessage() récupère message notification
 * 3. ob_start() démarre capture
 * 4. require_once 'app/view/avis.view.php' génère HTML (capture)
 * 5. $content capturée (ex: '<div>Avis...</div>')
 * 6. require_once 'app/view/common/layout.php' :
 *    - Génère <html><head>...
 *    - Accède à $css, $page_title, $content, $flash
 *    - Genère <body> + $content + </body>
 *    - Génère </html>
 * 7. HTML complet sortie au navigateur
 *
 * Architecture améliorable :
 * - Utiliser template engine (Twig, Blade) au lieu extract()
 * - Système namespace/classe au lieu functions
 * - Séparation view escaping (htmlspecialchars)
 * - Middleware (avant/après page generation)
 */
function generatePage(array $data)
{
    // Convertit clés array en variables
    // extract(['css' => 'avis.css']) → $css = 'avis.css'
    // ATTENTION : A utiliser uniquement avec données approuvées
    extract($data);

    // Récupère message flash depuis session (notification temporaire)
    // Message affiché une seule fois puis supprimé
    $flash = getFlashMessage();

    // Démarre output buffering pour capturer output de la vue
    // Tout output généré dans la vue sera stocké au lieu d'être envoyé
    ob_start();
    
    // Inclut template vue spécifique (ex: avis.view.php)
    // Vue génère HTML spécifique page (liste avis, formulaire, etc.)
    // Output est capturé (pas envoyé au navigateur)
    require_once $view;
    
    // Récupère le HTML généré par la vue et arrête la capture
    // $content contient maintenant le HTML de la page
    $content = ob_get_clean();

    // Inclut layout commun (header/footer)
    // Layout a accès à :
    // - $content : HTML généré par la vue
    // - $css : Fichier CSS spécifique
    // - $page_title : Titre SEO page
    // - $flash : Message flash (notification)
    // - Toutes autres variables extraites
    require_once $layout;
}

/**
 * Fonction utilitaire - Récupère et efface un message flash
 *
 * Les messages flash sont des notifications temporaires stockées en session.
 * Typiquement utilisés pour afficher succès/erreur après action utilisateur.
 * Exemple : "Votre avis a été publié!" après submit formulaire avis.
 *
 * Cycle de vie message flash :
 * 1. Controller A exécute action (ex: création produit)
 * 2. Succès/erreur : Stocke message en $_SESSION['flash']
 * 3. Redirection vers page avec redirige header('Location: ...')
 * 4. Page B chargée (après redirection)
 * 5. generatePage() appelle getFlashMessage()
 * 6. Message récupéré depuis session + SUPPRIMÉ (unset)
 * 7. Message affiché en HTML (once only)
 * 8. Rechargement page : message disparu (déjà unset)
 *
 * Avantage "une seule fois" :
 * - Notification apparaît après action + redirection
 * - Rechargement page : notification disparu
 * - Prévient affichage répété du même message
 *
 * Utilisation dans contrôleur :
 * ```
 * if (createAvis(...)) {
 *     $_SESSION['flash'] = 'Avis créé avec succès!';
 *     header('Location: ?route=avis');
 *     exit;
 * }
 * ```
 *
 * Utilisation en template (layout/vue) :
 * ```
 * <?php if ($flash): ?>
 *     <div class="alert alert-success"><?php echo htmlspecialchars($flash); ?></div>
 * <?php endif; ?>
 * ```
 *
 * @return string|null Message flash si présent en session, null sinon
 *
 * @see generatePage() - Appelle cette fonction avant inclusion layout
 *
 * Exemple complet :
 * 1. User submit formulaire avis
 * 2. Controller : if (success) $_SESSION['flash'] = 'Succès!'
 * 3. Header redirection
 * 4. Nouvelle page chargée → generatePage()
 * 5. $flash = getFlashMessage() → retourne 'Succès!' + efface session
 * 6. Layout affiche message
 * 7. Rechargement : $flash = null (message disparu)
 *
 * Améliorations possibles :
 * - Types de flash : success, error, warning, info
 * - Multiple messages : Tableau au lieu string
 * - Persistance : Garder message si redirection échoue
 * - Styling : CSS dynamique basé sur type
 */
function getFlashMessage(): ?string
{
    // Vérifie si message flash existe en session
    if (isset($_SESSION['flash'])) {
        // Récupère le message
        $flash = $_SESSION['flash'];
        
        // Supprime le message de la session (important : une seule affichage)
        unset($_SESSION['flash']);
        
        // Retourne le message pour affichage
        return $flash;
    }

    // Aucun message flash : retourne null
    return null;
}
