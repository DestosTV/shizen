<?php

require_once 'app/model/register.model.php';

/**
 * Fonction de génération - Page d'inscription (formulaire)
 *
 * Affiche le formulaire d'inscription utilisateur.
 * Page accessible uniquement aux utilisateurs non authentifiés.
 * Permet création nouveau compte avec email et mot de passe.
 *
 * Rôle de cette page :
 * - Présenter formulaire d'inscription
 * - Champs : prénom, nom, login (username), email, password, confirm_password
 * - Affichage messages d'erreur si needed
 * - Lien vers page connexion (login)
 * - Conditions d'utilisation + politique confidentialité (liens)
 *
 * Flux utilisateur normal :
 * 1. User clique "Créer un compte" (depuis login ou accueil)
 * 2. Accès ?route=register
 * 3. generateRegisterPage() affiche formulaire vide
 * 4. User remplit : prénom, nom, login, email, password, confirm_password
 * 5. User clique "S'inscrire" (submit POST)
 * 6. validateRegister() exécutée
 * 7. Si erreurs : redirection ?route=register&error=XXX
 * 8. Si succès : redirection ?route=login&success=1
 * 9. Login affiche : "Inscription réussie ! Connectez-vous maintenant"
 *
 * Données transmises à la vue :
 * - css : 'register.css'
 *   Styling formulaire inscription
 * - page_title : "Shizen - Inscription"
 *   Titre SEO
 * - view : 'app/view/register.view.php'
 *   Template formulaire inscription
 * - layout : 'app/view/common/layout.php'
 *   Layout commun (header/footer)
 *
 * Responsabilité Vue (register.view.php) :
 * - Afficher formulaire <form method="POST" action="?route=register">
 * - Champs : prénom, nom, login, email, password, confirm_password
 * - Bouton submit : "S'inscrire"
 * - Lien connexion : "Vous avez déjà un compte ?"
 * - Messages d'erreur : selon $_GET['error']
 *   - empty : "Tous les champs sont obligatoires"
 *   - invalid_email : "Email invalide"
 *   - password_mismatch : "Les mots de passe ne correspondent pas"
 *   - password_short : "Mot de passe trop court (min 6 chars)"
 *   - username_exists : "Ce login existe déjà"
 *   - email_exists : "Cet email est déjà utilisé"
 *   - insert_failed : "Erreur lors de l'inscription"
 * - Affichage conditions : checkbox confirmation
 * - Liens : Conditions + Politique Confidentialité
 *
 * @return void Aucun retour (output HTML généré par generatePage)
 *
 * Exemple d'appel (routing) :
 * // index.php (routeur GET)
 * if ($route === 'register' && $_SERVER['REQUEST_METHOD'] === 'GET') {
 *     require_once 'app/controller/register.controller.php';
 *     generateRegisterPage();
 * }
 */
function generateRegisterPage()
{
    $data = [
        'css' => 'register.css',
        'page_title' => "Shizen - Inscription",
        'view' => 'app/view/register.view.php',
        'layout' => 'app/view/common/layout.php',
    ];
    generatePage($data);
}

/**
 * Fonction de validation - Traite submission formulaire inscription
 *
 * Traitée quand utilisateur soumet formulaire register (POST).
 * Valide données (formats, longueurs, unicité).
 * Crée nouveau compte si validation réussie.
 *
 * Flux complet d'inscription POST :
 * 1. User remplit formulaire et clique "S'inscrire"
 * 2. Formulaire POST vers ?route=register
 * 3. validateRegister() exécutée
 * 4. Validation requête METHOD === POST (rejette GET, PUT, etc.)
 * 5. Récupération + trim() des données POST
 * 6. Validation données (vérification format, unicité)
 * 7. Si invalide : redirection vers register?error=XXX
 * 8. Si valide : insertUser() crée compte
 * 9. Redirection login?success=1 (affiche succès)
 *
 * Vérification requête POST :
 * ```
 * if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
 *     header('Location: ?route=register');
 *     exit();
 * }
 * ```
 * - Rejette GET (user accède directement via URL)
 * - Rejette PUT, DELETE, PATCH (autres méthodes)
 * - Accepte uniquement POST (formulaire submission)
 * - exit() : Arrête exécution avant validation
 *
 * Récupération données POST :
 * - Récupère : prenom, nom, login (username), email, password, confirm_password
 * - trim() : Supprime espaces avant/après
 * - Null coalescing (??) : Default '' si clé absente
 * - password : PAS de trim() (préserve espaces intentionnels)
 * Note : Formulaire utilise 'login' mais on l'appelle username en interne
 *
 * Étape 1 - Validation champs vides :
 * ```
 * if (empty($prenom) || empty($nom) || ...) {
 *     header('Location: ?route=register&error=empty');
 *     exit();
 * }
 * ```
 * - empty() : Vérifie string vide, null, 0, false, "0"
 * - Après trim() : Rejette espaces seuls
 * - Redirection avec query param error=empty
 * - Vue affiche : "Tous les champs sont obligatoires"
 *
 * Étape 2 - Validation format email :
 * ```
 * if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
 *     header('Location: ?route=register&error=invalid_email');
 *     exit();
 * }
 * ```
 * - filter_var() : Fonction PHP de validation
 * - FILTER_VALIDATE_EMAIL : RFC 5322 compliant
 * - Retour false si format invalid
 * - Exemples invalides : "john", "john@", "@domain.com"
 * - Exemples valides : "john@example.com", "j.doe+tag@sub.domain.co.uk"
 * Security : Prévient injection email bombing
 *
 * Étape 3 - Validation concordance passwords :
 * ```
 * if ($password !== $confirm_password) {
 *     header('Location: ?route=register&error=password_mismatch');
 *     exit();
 * }
 * ```
 * - Comparaison string exacte (===)
 * - Case sensitive (ABC !== abc)
 * - Espace compté (password !== password )
 * - User-friendly error : "Les mots de passe ne correspondent pas"
 *
 * Étape 4 - Validation longueur password :
 * ```
 * if (strlen($password) < 6) {
 *     header('Location: ?route=register&error=password_short');
 *     exit();
 * }
 * ```
 * - strlen() : Nombre de caractères
 * - Minimum 6 caractères (standard faible, recommandé 12)
 * - ATTENTION : Ne valide pas complexité (maj, min, chiffre, spécial)
 * Améliorable : Implémenter regex validation
 *   if (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d).{8,}$/', $password))
 *
 * Étape 5 - Vérification username unique :
 * ```
 * if (getUserByUsername($username)) {
 *     header('Location: ?route=register&error=username_exists');
 *     exit();
 * }
 * ```
 * - Appelle model : getUserByUsername($username)
 * - Retour array si exist, null/false sinon
 * - Condition if ($result) = if result truthy (array non-vide)
 * - Sécurité : Vérification requête BD (prevent duplicates)
 * - ATTENTION : Pas de tri sur login/username (case sensitive)
 *   Potentiel bug : "John" vs "john" créeraient 2 comptes
 *   Solution : UNIQUE INDEX + COLLATE utf8mb4_general_ci
 *
 * Étape 6 - Vérification email unique :
 * ```
 * if (getUserByEmail($email)) {
 *     header('Location: ?route=register&error=email_exists');
 *     exit();
 * }
 * ```
 * - Appelle model : getUserByEmail($email)
 * - Retour array si exist, null/false sinon
 * - Sécurité : Empêche 2 comptes même email
 * - ATTENTION : Même problème case-sensitivity
 *   "John@EXAMPLE.COM" vs "john@example.com" = 2 comptes possibles
 *   Solution : UNIQUE INDEX + COLLATE utf8mb4_unicode_ci
 *
 * Étape 7 - Création compte :
 * ```
 * if (insertUser($prenom, $nom, $username, $email, $password)) {
 *     header('Location: ?route=login&success=1');
 *     exit();
 * } else {
 *     header('Location: ?route=register&error=insert_failed');
 *     exit();
 * }
 * ```
 * - Appelle model : insertUser($prenom, $nom, $username, $email, $password)
 * - Model responsable : password hashing (BCRYPT/Argon2)
 * - Retour true si succès, false si erreur (duplicate, constraint, etc.)
 * - Succès : Redirection login?success=1
 *   Login affiche : "Inscription réussie ! Connectez-vous"
 * - Erreur : Redirection register?error=insert_failed
 *   Vue affiche : "Erreur lors de l'inscription, réessayez"
 *
 * Sécurité - Points critiques :
 * 1. Password hashing : JAMAIS stocker en clair
 *    Utiliser : password_hash($password, PASSWORD_BCRYPT)
 *    Vérification : password_verify($password, $hash)
 * 2. Password strength : Minimum 8+ chars (actuellement 6)
 *    Recommandé : Maj + min + chiffre + spécial
 * 3. Email verification : Envoyer token confirmation
 *    Prévient : spam, bots, erreurs email
 * 4. Rate limiting : Max 5 inscriptions/IP/hour
 *    Prévient : Spam, brute force, abuse
 * 5. SQL injection : Model doit utiliser prepared statements
 *    Params binding : $stmt->bind_param(...)
 * 6. CSRF token : Validation token formulaire
 *    Prévient : Cross-site form submission
 * 7. XSS prevention : htmlspecialchars() sur outputs
 * 8. Password confirmation : Vérifier concordance côté serveur
 *    JAMAIS faire confiance au client seul
 *
 * Erreurs potentielles :
 * - $_POST clés manquantes → PHP warning (géré avec ??)
 * - getUserByUsername() exception → Fatal error
 * - insertUser() exception → Fatal error
 * - Email invalid format → filter_var() retour false
 * - Database constraint violation → insert_failed error
 *
 * Amélioration future suggérée :
 * 1. Email verification : Token confirmation email
 * 2. Password strength : Validation regex (maj, min, chiffre, spécial)
 * 3. CSRF token : Vérification token caché formulaire
 * 4. Rate limiting : Max 5 inscriptions/IP/hour
 * 5. CAPTCHA : Protection anti-bot (reCAPTCHA)
 * 6. Password reset : Oublié mot de passe workflow
 * 7. 2FA : Authentification double facteur (SMS/TOTP)
 * 8. Email normalization : lowercase storage + case-insensitive search
 * 9. Username normalization : Alphanumeric + underscore validation
 * 10. OAuth : Inscription via Google/GitHub/Facebook
 *
 * @return void Aucun retour (redirection effectuée)
 *
 * Exemple d'appel (routing) :
 * // index.php (routeur POST)
 * if ($route === 'register' && $_SERVER['REQUEST_METHOD'] === 'POST') {
 *     require_once 'app/controller/register.controller.php';
 *     validateRegister();
 * }
 */
function validateRegister()
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header('Location: ?route=register');
        exit();
    }

    $prenom = trim($_POST['prenom'] ?? '');
    $nom = trim($_POST['nom'] ?? '');
    $username = trim($_POST['login'] ?? '');  // Le formulaire utilise 'login' mais on l'appelle 'username'
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validation des champs vides
    if (empty($prenom) || empty($nom) || empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        header('Location: ?route=register&error=empty');
        exit();
    }

    // Validation de l'email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header('Location: ?route=register&error=invalid_email');
        exit();
    }

    // Vérifier que les mots de passe correspondent
    if ($password !== $confirm_password) {
        header('Location: ?route=register&error=password_mismatch');
        exit();
    }

    // Vérifier que le mot de passe est assez long
    if (strlen($password) < 6) {
        header('Location: ?route=register&error=password_short');
        exit();
    }

    // Vérifier si le username existe déjà
    if (getUserByUsername($username)) {
        header('Location: ?route=register&error=username_exists');
        exit();
    }

    // Vérifier si l'email existe déjà
    if (getUserByEmail($email)) {
        header('Location: ?route=register&error=email_exists');
        exit();
    }

    // Insérer l'utilisateur dans les 2 tables (le password est crypté avec BCRYPT dans le modèle)
    if (insertUser($prenom, $nom, $username, $email, $password)) {
        header('Location: ?route=login&success=1');
        exit();
    } else {
        header('Location: ?route=register&error=insert_failed');
        exit();
    }
}
