<?php

require_once 'app/model/login.model.php';
require_once 'app/model/user.model.php';

/**
 * Fonction 1/3 - Génération page mon compte utilisateur
 *
 * Affiche tableau de bord utilisateur connecté (role=USER).
 * Permet consultation + création + suppression avis utilisateur.
 * Dashboard personnel des contributions utilisateur (avis restaurants).
 *
 * Rôle de cette page :
 * - Dashboard utilisateur personnel (mon compte)
 * - Affichage tous avis utilisateur
 * - Création nouvel avis (temple, restaurant, lieu)
 * - Suppression avis utilisateur
 * - Gestion profil utilisateur
 * - Authentification requise (role=USER)
 * - Redirection si non connecté → login
 * - Redirection si ADMIN → admin
 *
 * Flux d'accès :
 * 1. User connecté clique "Mon compte" (menu navigation)
 * 2. Accès ?route=user
 * 3. generateUserPage() exécutée
 * 4. Vérification session : $_SESSION['user'] exists
 *    Si non → Redirection login
 * 5. Vérification role : $_SESSION['user']['role'] === 'USER'
 *    Si ADMIN → Redirection admin
 *    Si role absent → Défaut 'USER'
 * 6. Récupération idUser : $_SESSION['user']['idUser']
 * 7. Traitement actions POST (si présentes)
 *    - action='create_avis' → handleCreateAvis($idUser)
 *    - action='delete_avis' → handleDeleteAvis($idUser)
 * 8. Récupération avis utilisateur : getUserAvis($idUser)
 * 9. Préparation data array
 * 10. Appel generatePage($data) → rendu page
 *
 * Vérification authentification :
 * ```
 * if (!isset($_SESSION['user'])) {
 *     header('Location: ?route=login');
 *     exit;
 * }
 * ```
 * - $_SESSION['user'] : Créée par login.controller.php (validateLogin)
 * - Si pas définie : User non authentifié
 * - Redirection login (exit immédiat)
 * - Prévient accès non autorisé page utilisateur
 *
 * Vérification rôle :
 * ```
 * $role = $_SESSION['user']['role'] ?? 'USER';
 * if ($role !== 'USER') {
 *     header('Location: ?route=admin');
 *     exit;
 * }
 * ```
 * - Récupère role session, défaut 'USER'
 * - Si role !== 'USER' (ex: 'ADMIN') → redirection admin
 * - Prévient ADMIN d'accéder page USER
 * - Prévient user role invalide
 * - Séparation interfaces admin/user
 *
 * Récupération idUser :
 * ```
 * $idUser = $_SESSION['user']['idUser'];
 * ```
 * - Récupère ID utilisateur connecté
 * - Utilisé pour requêtes BD (getUserAvis, createAvis, deleteAvis)
 * - Garantit user accède ses propres données
 *
 * Traitement actions POST :
 * ```
 * if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 *     $action = $_POST['action'] ?? '';
 *     if ($action === 'create_avis') {
 *         handleCreateAvis($idUser);
 *         return;  // Important : exit function après POST
 *     } elseif ($action === 'delete_avis') {
 *         handleDeleteAvis($idUser);
 *         return;
 *     }
 * }
 * ```
 * - Détecte requête POST
 * - Récupère action depuis formulaire
 * - Dispatch vers handler approprié
 * - handleCreateAvis : Crée avis (validation, BD)
 * - handleDeleteAvis : Supprime avis (vérification propriété)
 * - return : Stoppe generateUserPage (handlers font redirect)
 *
 * Récupération avis utilisateur :
 * ```
 * $avis = getUserAvis($idUser);
 * ```
 * - Appelle model function : getUserAvis($idUser)
 * - Retourne : Array de tous avis utilisateur
 * Exemple structure retour :
 * ```
 * [
 *     [
 *         'id' => 1,
 *         'titre' => 'Excellent accueil',
 *         'note' => 5,
 *         'contenu' => 'Temple magnifique...',
 *         'date_creation' => '2025-12-16'
 *     ],
 *     [
 *         'id' => 2,
 *         'titre' => 'Très bien',
 *         'note' => 4,
 *         'contenu' => '...',
 *         'date_creation' => '2025-12-15'
 *     ]
 * ]
 * ```
 *
 * Données transmises à la vue :
 * - css : 'user.css'
 *   Styling dashboard utilisateur
 * - js : 'user.js'
 *   Interactivité (confirmation suppression, formulaires)
 * - page_title : 'Shizen - Mon compte'
 *   Titre SEO
 * - view : 'app/view/user.view.php'
 *   Template affichage dashboard + avis
 * - layout : 'app/view/common/layout.php'
 *   Layout commun (header/footer)
 * - avis : Array avis utilisateur
 *   Passé à vue pour affichage liste avis
 *
 * Responsabilité Vue (user.view.php) :
 * - Afficher informations profil utilisateur (email, date inscription)
 * - Afficher liste avis utilisateur
 * - Chaque avis : titre, note, contenu, date, bouton supprimer
 * - Formulaire création nouvel avis
 * - Champs : titre, note (1-5), contenu
 * - Validation côté client (optionnel)
 * - Messages flash success/error (from session)
 *
 * Sécurité :
 * - Authentification : Session required
 * - Autorisation : Role USER required
 * - Isolation données : Utilisateur voit seulement ses avis
 * - Post-Redirect-Get : Handlers font redirect (prévient resubmit)
 * - CSRF : Token (vue responsable, form hidden input)
 * - XSS : htmlspecialchars() (vue responsable)
 *
 * @return void Aucun retour (output HTML généré par generatePage)
 */
function generateUserPage()
{
    // Vérifier que l'utilisateur est connecté
    if (!isset($_SESSION['user'])) {
        header('Location: ?route=login');
        exit;
    }

    // Vérifier que c'est un USER (pas ADMIN)
    $role = $_SESSION['user']['role'] ?? 'USER';
    if ($role !== 'USER') {
        header('Location: ?route=admin');
        exit;
    }

    $idUser = $_SESSION['user']['idUser'];

    // Traiter les actions POST
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        if ($action === 'create_avis') {
            handleCreateAvis($idUser);
            return;
        } elseif ($action === 'delete_avis') {
            handleDeleteAvis($idUser);
            return;
        }
    }

    // Récupérer les avis de l'utilisateur
    $avis = getUserAvis($idUser);

    $data = [
        'css' => 'user.css',
        'js' => 'user.js',
        'page_title' => "Shizen - Mon compte",
        'view' => 'app/view/user.view.php',
        'layout' => 'app/view/common/layout.php',
        'avis' => $avis,
    ];

    generatePage($data);
}

/**
 * Fonction 2/3 - Gestion création nouvel avis utilisateur
 *
 * Valide données formulaire création avis (titre, note, contenu).
 * Crée avis BD avec idUser, redirection après selon succès/erreur.
 * Handlers intégré pour POST action='create_avis'.
 *
 * Rôle de cette fonction :
 * - Valider formulaire création avis (présence, format)
 * - Validation note (1-5)
 * - Appeler model createAvis() BD
 * - Créer flash message succès/erreur
 * - Rediriger utilisateur (Post-Redirect-Get pattern)
 * - Prévenir resubmission (via redirect)
 *
 * Flux d'appel :
 * 1. User remplit formulaire création avis
 * 2. Soumet POST ?route=user avec action='create_avis'
 * 3. generateUserPage() détecte POST, appelle handleCreateAvis($idUser)
 * 4. handleCreateAvis() exécutée
 * 5. Récupération données POST
 * 6. Validations multiples
 * 7. Si validation échoue → Erreur flash + redirect user
 * 8. Si validation OK → createAvis($idUser, $note, $titre, $contenu)
 * 9. BD retourne success/false
 * 10. Si succès → Message succès + redirect user
 * 11. Si erreur BD → Message erreur + redirect user
 *
 * Récupération données POST :
 * ```
 * $titre = $_POST['titre'] ?? '';
 * $note = $_POST['note'] ?? '';
 * $contenu = $_POST['contenu'] ?? '';
 * ```
 * - Récupère 3 champs du formulaire
 * - ?? '' : Défaut string vide si champ absent
 * - String par défaut (convertissage later)
 *
 * Validation 1 - Présence champs :
 * ```
 * if (empty(trim($titre)) || empty(trim($contenu)) || empty($note)) {
 *     $_SESSION['error_message'] = 'Veuillez remplir tous les champs';
 *     header('Location: ?route=user');
 *     exit;
 * }
 * ```
 * - empty(trim()) : Élimine espaces blancs
 * - Vérifie : titre non vide ET contenu non vide ET note non vide
 * - Si erreur : Flash message error
 * - Redirection user (page recharge avec message)
 *
 * Validation 2 - Cast note et vérification intervalle :
 * ```
 * $note = (int)$note;
 * if ($note < 1 || $note > 5) {
 *     $_SESSION['error_message'] = 'Note invalide';
 *     header('Location: ?route=user');
 *     exit;
 * }
 * ```
 * - Cast note en entier (string '5' → int 5)
 * - Valide intervalle 1-5 (note système)
 * - Si hors intervalle : Erreur + redirect
 * - Prévient injection valeurs invalides
 *
 * Création avis BD :
 * ```
 * if (createAvis($idUser, $note, $titre, $contenu)) {
 *     $_SESSION['success_message'] = 'Votre avis a été publié avec succès !';
 *     header('Location: ?route=user');
 *     exit;
 * } else {
 *     $_SESSION['error_message'] = 'Erreur lors de la publication de l\'avis';
 *     header('Location: ?route=user');
 *     exit;
 * }
 * ```
 * - Appelle model createAvis($idUser, $note, $titre, $contenu)
 * - Insère nouvel avis BD
 * - Retourne bool : true si succès, false si erreur
 * - Si succès :
 *   - Flash message 'Votre avis a été publié avec succès !'
 *   - Redirect user → page recharge
 *   - Vue affiche liste avis MAJ + message succès
 * - Si erreur :
 *   - Flash message 'Erreur lors de la publication de l\'avis'
 *   - Redirect user
 *   - Vue affiche formulaire + message erreur
 * - exit : Arrête exécution (important POST)
 *
 * Données reçues :
 * - $idUser : ID utilisateur connecté (from generateUserPage)
 *   Utilisé pour lier avis à user
 *
 * Données traitées :
 * - $_POST['titre'] : Titre avis (ex: 'Excellent temple')
 * - $_POST['note'] : Note 1-5 (ex: '5')
 * - $_POST['contenu'] : Texte avis (ex: 'Temple magnifique...')
 *
 * Sécurité :
 * - Validation input : Présence + format note
 * - Cast entier : Prévient SQL injection
 * - Session check : Fait handleCreateAvis après auth check
 * - XSS : htmlspecialchars() (vue responsable)
 * - CSRF : Token (vue responsable)
 * - Propriété avis : BD (model responsable)
 *
 * @param int $idUser ID utilisateur connecté
 * @return void Aucun retour (redirect ou exit)
 */
function handleCreateAvis(int $idUser): void
{
    $titre = $_POST['titre'] ?? '';
    $note = $_POST['note'] ?? '';
    $contenu = $_POST['contenu'] ?? '';

    // Validations
    if (empty(trim($titre)) || empty(trim($contenu)) || empty($note)) {
        $_SESSION['error_message'] = 'Veuillez remplir tous les champs';
        header('Location: ?route=user');
        exit;
    }

    $note = (int)$note;
    if ($note < 1 || $note > 5) {
        $_SESSION['error_message'] = 'Note invalide';
        header('Location: ?route=user');
        exit;
    }

    // Créer l'avis
    if (createAvis($idUser, $note, $titre, $contenu)) {
        $_SESSION['success_message'] = 'Votre avis a été publié avec succès !';
        header('Location: ?route=user');
        exit;
    } else {
        $_SESSION['error_message'] = 'Erreur lors de la publication de l\'avis';
        header('Location: ?route=user');
        exit;
    }
}

/**
 * Fonction 3/3 - Gestion suppression avis utilisateur
 *
 * Valide ID avis, vérifie propriété (idUser match), supprime BD.
 * Handlers intégré pour POST action='delete_avis'.
 * Prévient suppression avis d'autres users.
 *
 * Rôle de cette fonction :
 * - Valider présence ID avis
 * - Récupérer ID avis depuis POST
 * - Vérifier propriété avis (user propriétaire)
 * - Appeler model deleteAvis() BD
 * - Créer flash message succès/erreur
 * - Rediriger utilisateur
 * - Prévenir resubmission (via redirect)
 *
 * Flux d'appel :
 * 1. User clique bouton supprimer avis
 * 2. JS affiche confirmation (optionnel)
 * 3. Soumet POST ?route=user avec action='delete_avis'
 * 4. POST payload inclut id_avis (ID avis à supprimer)
 * 5. generateUserPage() détecte POST, appelle handleDeleteAvis($idUser)
 * 6. handleDeleteAvis() exécutée
 * 7. Récupération ID avis depuis POST
 * 8. Validation présence ID
 * 9. Cast ID en entier (sécurité)
 * 10. Appel deleteAvis($idAvis, $idUser) → vérification + suppression
 * 11. Model vérifie : Avis appartient idUser
 * 12. Si OK → Supprime BD
 * 13. Retourne bool success/false
 * 14. Flash message + redirect
 *
 * Récupération ID avis :
 * ```
 * $idAvis = $_POST['id_avis'] ?? '';
 * ```
 * - Récupère ID avis depuis formulaire
 * - ?? '' : Défaut string vide si absent
 * - Nommage : 'id_avis' (convention snake_case BD)
 *
 * Validation 1 - Présence ID :
 * ```
 * if (empty($idAvis)) {
 *     $_SESSION['error_message'] = 'ID avis manquant';
 *     header('Location: ?route=user');
 *     exit;
 * }
 * ```
 * - Vérifie $idAvis définie et non vide
 * - Si absent : Erreur + redirect
 * - Prévient requête supprimer sans ID
 *
 * Validation 2 - Cast entier :
 * ```
 * $idAvis = (int)$idAvis;
 * ```
 * - Cast ID en entier (string '5' → int 5)
 * - Prévient injection SQL (ex: id_avis='1 OR 1=1')
 * - Cast automatique 0 si string non-numeric
 *
 * Suppression BD avec vérification propriété :
 * ```
 * if (deleteAvis($idAvis, $idUser)) {
 *     $_SESSION['success_message'] = 'Avis supprimé avec succès';
 *     header('Location: ?route=user');
 *     exit;
 * } else {
 *     $_SESSION['error_message'] = 'Impossible de supprimer cet avis';
 *     header('Location: ?route=user');
 *     exit;
 * }
 * ```
 * - Appelle model deleteAvis($idAvis, $idUser)
 * - Model effectue :
 *   1. Recherche avis par ID
 *   2. Vérifie propriété : avis.idUser === $idUser
 *   3. Si propriété OK → Supprime BD
 *   4. Retourne bool : true si suppression OK, false sinon
 * - Si succès :
 *   - Flash message 'Avis supprimé avec succès'
 *   - Redirect user
 *   - Vue recharge, avis disparaît de liste
 * - Si erreur (pas trouvé, pas propriétaire, erreur BD) :
 *   - Flash message 'Impossible de supprimer cet avis'
 *   - Redirect user
 *   - Vue recharge, message erreur affiché
 * - exit : Arrête exécution
 *
 * Données reçues :
 * - $idUser : ID utilisateur connecté
 *   Utilisé pour vérifier propriété avis
 *
 * Données traitées :
 * - $_POST['id_avis'] : ID avis à supprimer (ex: '5')
 *
 * Propriété et sécurité :
 * - Vérification propriété : Model deleteAvis() responsable
 * - User ne peut supprimer que ses propres avis
 * - Autre user essaye supprimer avis tiers :
 *   → Model détecte propriété failed
 *   → Retourne false
 *   → Message erreur 'Impossible de supprimer cet avis'
 * - Protection : Empêche suppression arbitraire
 *
 * Sécurité :
 * - Validation input : Présence + cast entier
 * - Cast entier : Prévient SQL injection
 * - Session check : Après auth check (generateUserPage)
 * - Vérification propriété : Model responsable
 * - XSS : htmlspecialchars() (vue responsable)
 * - CSRF : Token (vue responsable)
 *
 * @param int $idUser ID utilisateur connecté
 * @return void Aucun retour (redirect ou exit)
 */
function handleDeleteAvis(int $idUser): void
{
    $idAvis = $_POST['id_avis'] ?? '';

    if (empty($idAvis)) {
        $_SESSION['error_message'] = 'ID avis manquant';
        header('Location: ?route=user');
        exit;
    }

    $idAvis = (int)$idAvis;

    if (deleteAvis($idAvis, $idUser)) {
        $_SESSION['success_message'] = 'Avis supprimé avec succès';
        header('Location: ?route=user');
        exit;
    } else {
        $_SESSION['error_message'] = 'Impossible de supprimer cet avis';
        header('Location: ?route=user');
        exit;
    }
}
