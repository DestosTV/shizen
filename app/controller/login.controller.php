<?php

require_once 'app/model/login.model.php';
require_once 'app/controller/controller.php';

/**
 * Fonction de génération - Page de connexion (formulaire)
 *
 * Affiche le formulaire de connexion utilisateur/admin.
 * Page accessible uniquement aux utilisateurs non authentifiés.
 * Utilisateurs déjà logués sont redirigés vers tableau de bord (admin ou user).
 *
 * Rôle de cette page :
 * - Présenter formulaire de connexion
 * - Champs : login (email/username), password
 * - Affichage messages d'erreur si needed
 * - Lien vers page inscription (register)
 * - Lien "Mot de passe oublié?" (si feature implemented)
 *
 * Contrôle d'accès :
 * Sécurité essentielle : prévenir utilisateurs logués d'accéder formulaire
 * Flux normal :
 * - User non logué → formulaire affiché
 * - User logué → redirection vers admin/user (exit précoce)
 * Code :
 * if (isset($_SESSION['user'])) {
 *     header('Location: ?route=admin');
 *     exit;  // CRUCIAL : arrêter exécution
 * }
 * Vérification : $_SESSION['user'] set = utilisateur connecté
 * Redirection : Vers admin (par défaut, supposé accessible pour tous)
 * ATTENTION : Devrait vérifier rôle et rediriger selon role (admin vs user)
 * Amélioration : redirect vers user/profile si USER, admin si ADMIN
 *
 * Sécurité - Protections gestion session :
 * - Vérification typeof $_SESSION['user'] (array vs string)
 * - Validation données session (user id, role, etc.)
 * - Timeout session (30 min inactivité recommandé)
 * - Secure flag sur cookie : secure=true, httponly=true
 * - Regenerate session ID après login (prévient fixation)
 *
 * Données transmises à la vue :
 * - css : 'login.css'
 *   Styling formulaire, inputs, boutons, messages d'erreur
 * - page_title : "Shizen - Connexion"
 *   Titre SEO
 * - view : 'app/view/login.view.php'
 *   Template formulaire connexion
 * - layout : 'app/view/common/layout.php'
 *   Layout commun (header/footer)
 *
 * Responsabilité Vue (login.view.php) :
 * - Afficher formulaire <form method="POST" action="?route=login">
 * - Champs : <input name="login">, <input name="password">
 * - Bouton submit : "Se connecter"
 * - Lien inscription : "Créer un compte"
 * - Message erreur : (si $_GET['error'] === 'invalid')
 *   Affiche : "Identifiants invalides"
 *   ATTENTION : Ne pas afficher si user/pass incorrect (security)
 *   Message générique meilleur : "Erreur connexion"
 *
 * @return void Aucun retour (output HTML généré par generatePage)
 *
 * Exemple d'appel (routing) :
 * // index.php (routeur principal)
 * if ($route === 'login') {
 *     if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 *         require_once 'app/controller/login.controller.php';
 *         validateLogin();
 *     } else {
 *         require_once 'app/controller/login.controller.php';
 *         generateLoginPage();
 *     }
 * }\n */
function generateLoginPage()
{
    // Si l'utilisateur est déjà connecté, le rediriger vers l'admin
    if (isset($_SESSION['user'])) {
        header('Location: ?route=admin');
        exit;
    }

    $data = [
        'css' => 'login.css',
        'page_title' => "Shizen - Connexion",
        'view' => 'app/view/login.view.php',
        'layout' => 'app/view/common/layout.php',
    ];

    generatePage($data);
}

/**
 * Fonction de validation - Traite submission formulaire connexion
 *
 * Traitée quand utilisateur soumet formulaire login (POST).
 * Valide credentials (login + password).
 * Crée session si valide, ou affiche erreur si non.
 *
 * Flux complet d'authentification POST :
 * 1. Utilisateur remplit formulaire : login (email/username), password
 * 2. Clique "Se connecter" (submit form POST)
 * 3. Routeur charge cette fonction validateLogin()
 * 4. validateLogin() exécute :
 *    a. Récupère login/password depuis $_POST
 *    b. Appelle authentification() depuis model
 *    c. Model vérifie BD (compare password hash)
 *    d. Si invalide : Retour null, redirection erreur
 *    e. Si valide : Retour user array, continue
 *    f. Récupère infos complètes via getUserInfo()
 *    g. Stocke user en session : $_SESSION['user']
 *    h. Redirection vers admin/user selon rôle
 * 5. Session persisté (cookie PHPSESSID)
 * 6. Page suivante : Utilisateur identifié via $_SESSION['user']
 *
 * Paramètres attendus :
 * $_POST['login'] : Identifiant utilisateur (email ou username)
 * $_POST['password'] : Mot de passe en clair
 *
 * Validation des inputs :
 * ATTENTION : Pas de validation en contrôleur !
 * Supposé : Model (authentification) effectue validation BD
 * Meilleure pratique : Validation en contrôleur
 * ```
 * // Validation manquante :
 * if (empty($_POST['login']) || empty($_POST['password'])) {
 *     $_SESSION['flash'] = 'Champs obligatoires';
 *     header('Location: ?route=login');
 *     exit;
 * }
 * ```
 *
 * Traitement model - authentification() :\n * Supposé retourner :\n * - null si credentials invalides\n * - user array si valid : ['idUser' => 1, 'login' => 'john@email.com', ...]\n * Sécurité :\n * - Hashing password : password_hash()/password_verify()\n * - JAMAIS stocker password en clair\n * - Temps constant comparison (prévient timing attacks)\n * - Rate limiting : Max 5 tentatives/IP (devrait être en model)\n *\n * Étape 1 - Vérification credentials :
 * ```
 * if (!$user = authentification($_POST['login'], $_POST['password'])) {
 *     header('Location: ?route=login&error=invalid');
 *     exit;
 * }
 * ```\n * - authentification() return array ou null\n * - Assignment : $user = authentification(...)\n * - Condition : if (!$user) → false if null, true if array\n * - Redirection erreur avec query parameter ?error=invalid\n * - Vue affichera message d'erreur si présent\n * - ATTENTION : Message générique meilleur (\"Identifiants invalides\")\n *   au lieu afficher \"User n'existe pas\" ou \"Password incorrect\"\n *\n * Étape 2 - Récupération infos complètes :
 * ```
 * $userInfo = getUserInfo($user['idUser']);
 * $user = array(1) {
 *     ['idUser'] => 1
 *     ['login'] => 'john@example.com'
 * }
 * $userInfo = array(5) {
 *     ['idUser'] => 1
 *     ['login'] => 'john@example.com'
 *     ['role'] => 'ADMIN'
 *     ['nom'] => 'Dupont'
 *     ['prenom'] => 'Jean'
 * }
 * ```\n * - getUserInfo() effectue requête BD complète\n * - Récupère infos user (role, nom, prenom, etc.)\n * - Peut être null si user supprimé entre vérification\n *\n * Étape 3 - Création session :
 * ```
 * $_SESSION['user'] = $userInfo ?: $user;
 * ```\n * - Operateur ternaire : ternaire court (?:)\n * - Si $userInfo truthy (array non-vide) : utiliser $userInfo\n * - Si $userInfo falsy (null, false) : utiliser $user\n * - Résultat : $_SESSION['user'] = array complet (avec role)\n * - Persiste jusqu'à logout ou timeout session\n * - Accessible toutes pages via if (isset($_SESSION['user']))\n *\n * Étape 4 - Redirection selon rôle :
 * ```
 * $role = $userInfo['role'] ?? 'USER';
 * if ($role === 'ADMIN') {
 *     header('Location: ?route=admin&success=1');
 * } else {
 *     header('Location: ?route=user&success=1');
 * }
 * ```\n * - Récupère role depuis session data\n * - Null coalescing (??) : default 'USER' si role absent\n * - Admin → redirection admin dashboard\n * - User → redirection user profile/dashboard\n * - Query parameter &success=1 : affiche message \"Connecté!\"\n * - exit : Arrête exécution avant redirection\n *\n * Sécurité - Points critiques :\n * 1. Timing attacks : Utiliser password_verify() (constant time)\n * 2. Session fixation : Regenerer session ID post-login\n *    php: session_regenerate_id(true);\n * 3. Session hijacking : Flags secure/httponly\n *    php session.cookie_secure = On\n *    php session.cookie_httponly = On\n * 4. Brute force : Rate limiting (max 5 tentatives)\n * 5. CSRF : Token validation (manquant actuellement)\n * 6. Password strength : Vérifier min 8 chars, complexité\n * 7. Logging : Tracer tentatives connexion (audit trail)\n *\n * Erreurs potentielles :\n * - $_POST['login'] ou $_POST['password'] vide → PHP warning\n * - authentification() exception → Fatal error\n * - getUserInfo() return false → Type error (role ???)\n * - Session data corrupt → Unexpected errors\n *\n * Amélioration future suggérée :\n * 1. Validation inputs : Empty check, XSS prevention\n * 2. CSRF token : Verification formulaire token\n * 3. Rate limiting : Max 5 tentatives/IP/hour\n * 4. Password requirements : Min length, complexity\n * 5. 2FA : SMS/TOTP second factor\n * 6. Session security : Regenerate ID, timeout\n * 7. Logging : Track login attempts (audit)\n * 8. Remember-me : Persistent login (14 days)\n * 9. Password reset : Forgot password workflow\n * 10. OAuth : Social login (Google, GitHub)\n *\n * @return void Aucun retour (redirection effectuée)\n *\n * Exemple d'appel (routing) :\n * // index.php (routeur POST)\n * if ($route === 'login' && $_SERVER['REQUEST_METHOD'] === 'POST') {\n *     require_once 'app/controller/login.controller.php';\n *     validateLogin();\n * }\n */
function validateLogin()
{
    // Cas erreur
    if (!$user = authentification($_POST['login'], $_POST['password'])) {
        header('Location: ?route=login&error=invalid');
        exit;
    }

    // Récupérer les infos complètes de l'utilisateur
    $userInfo = getUserInfo($user['idUser']);

    // Cas valide
    $_SESSION['user'] = $userInfo ?: $user;

    // Rediriger selon le rôle
    $role = $userInfo['role'] ?? 'USER';
    if ($role === 'ADMIN') {
        header('Location: ?route=admin&success=1');
    } else {
        header('Location: ?route=user&success=1');
    }
    exit;
}

/**
 * Fonction de déconnexion - Détruit session utilisateur
 *
 * Appelée quand utilisateur clique \"Déconnexion\".
 * Supprime session utilisateur et redirige vers accueil.
 *
 * Flux déconnexion :
 * 1. Utilisateur clique bouton "Déconnexion"
 * 2. Routeur charge logout() via ?route=logout
 * 3. logout() exécutée :
 *    a. unset($_SESSION['user']) : Supprime user session
 *    b. $_SESSION['flash'] : Message "Vous avez été déconnecté."
 *    c. header('Location: ?route=index') : Redirection accueil
 *    d. exit : Arrête exécution
 * 4. Utilisateur redirigé vers accueil
 * 5. getFlashMessage() affiche message (une seule fois)
 *
 * Sécurité - Session destruction :
 * Approche actuelle :
 * - unset($_SESSION['user']) : Supprime user array
 * - Session cookie reste (PHPSESSID)
 * - Autres données session conservées
 *
 * Meilleure approche (complète) :
 * ```
 * // Destruction complète session
 * session_start();
 * $_SESSION = array(); // Vide toutes données
 * if (ini_get('session.use_cookies')) {
 *     $params = session_get_cookie_params();
 *     setcookie(
 *         session_name(), '',
 *         time() - 42000,
 *         $params['path'], $params['domain'],
 *         $params['secure'], $params['httponly']
 *     );
 * }
 * session_destroy();
 * ```
 *
 * Message flash :\n * - Stocké en $_SESSION['flash']\n * - Récupéré et affiché UNE SEULE FOIS par generatePage()\n * - getFlashMessage() unset après récupération\n * - Affichage : Layout affiche si $flash non-null
 * Exemple template :
 * <?php if ($flash): ?>
 *     <div class="alert alert-info"><?php echo htmlspecialchars($flash); ?></div>
 * <?php endif; ?>\n * Amélioration future suggérée :\n * 1. Complete session destruction\n * 2. Logging : Track logout events (audit)\n * 3. Timeout warning : Notifier avant expiration session\n * 4. Cookie deletion : Explicite cookie clearing\n * 5. Remember-me revocation : Clear persistent tokens\n * 6. CSRF token invalidation : Renouveler token\n *\n * @return void Aucun retour (redirection effectuée)\n *\n * Exemple d'appel (routing) :\n * // index.php (routeur)\n * if ($route === 'logout') {\n *     require_once 'app/controller/login.controller.php';\n *     logout();\n * }\n */
function logout()
{
    unset($_SESSION['user']);
    $_SESSION['flash'] = "Vous avez été déconnecté.";
    header('Location: ?route=index');
    exit;
}
