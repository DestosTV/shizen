<?php

require_once 'app/model/model.php';
require_once 'app/model/login.model.php';
require_once 'app/model/admin.model.php';
require_once 'app/model/user.model.php';

/**
 * Contrôleur - Affiche le dashboard administrateur principal
 *
 * Ce contrôleur gère la page d'accueil du panneau d'administration où les admins peuvent :
 * - Modérer les avis utilisateurs (valider/rejeter/supprimer)
 * - Gérer les temples (créer, modifier, supprimer, publier/dépublier)
 * - Gérer les actualités (créer, modifier, supprimer, publier/dépublier)
 *
 * Sécurité & Authentification :
 * - Requiert session utilisateur active ($_SESSION['user'])
 * - Vérifie que le rôle est 'ADMIN' (pas USER)
 * - Redirige vers login si non authentifié
 * - Redirige vers page utilisateur si rôle insuffisant
 * - Récupère idAdmin depuis session pour traçabilité des actions
 *
 * Flux d'exécution :
 * 1. Vérifie authentification et permissions admin
 * 2. Traite les requêtes POST (créer/modifier/supprimer actions)
 * 3. Route les actions vers fonctions handler spécifiques
 * 4. Récupère et prépare données (avis, temples, actualités)
 * 5. Applique pagination sur avis en attente (10 par page)
 * 6. Nettoie les données (remplace NULL par chaîne vide)
 * 7. Rend le dashboard avec layout
 *
 * Actions POST gérées :
 * - create_avis_admin : Admin crée directement un avis (publié)
 * - validate_avis : Valide avis en attente (idAdmin enregistré)
 * - delete_avis_admin : Supprime avis (via user.model.php)
 * - create_temple : Crée nouveau temple
 * - update_temple : Modifie temple existant
 * - delete_temple : Supprime temple
 * - create_actualite : Crée nouvelle actualité
 * - update_actualite : Modifie actualité existante
 * - delete_actualite : Supprime actualité
 *
 * Pagination :
 * - Avis en attente : 10 par page (querystring ?page=X)
 * - Page invalide : Ramenée à 1
 * - Calcul : totalPages = ceil(count / 10)
 *
 * Nettoyage des données :
 * - Temples : Vérifie 13 champs (id, nom, ville, province, date, description, etc.)
 * - Actualités : Vérifie 11 champs (id, nom, date, photo, description, etc.)
 * - Remplace champs manquants ou NULL par chaîne vide pour éviter erreurs template
 *
 * @return void Affiche le dashboard HTML (aucun retour)
 *
 * @see generatePage() - Fonction core rendant vue + layout
 * @see getAvisEnAttente() - Récupère avis non validés
 * @see getAllAvis() - Récupère tous les avis validés
 * @see getAllTemple() - Récupère tous les temples
 * @see getAllActualites() - Récupère toutes les actualités
 *
 * Exemple flux :
 * 1. User (admin) navigue à ?route=admin
 * 2. Vérifie session['user']['role'] == 'ADMIN'
 * 3. Récupère avis attente (ex: 25 avis, page 1 = avis 1-10)
 * 4. Récupère tous temples, actualités validés
 * 5. Passe à vue pour rendu dashboard
 * 6. Vue affiche : onglets modération, gestion temples, gestion actualités
 *
 * Exemple action POST :
 * Admin remplit formulaire "Créer temple" et submit
 * - POST action=create_temple envoyé
 * - Extrait données du formulaire
 * - Valide année (doit être numérique)
 * - Appelle createTemple() du model
 * - Redirige avec message succès/erreur
 */
function generateAdminPage()
{
    if (!isset($_SESSION['user'])) {
        header('Location: ?route=login');
        exit;
    }

    $role = $_SESSION['user']['role'] ?? 'USER';
    if ($role !== 'ADMIN') {
        header('Location: ?route=user');
        exit;
    }

    $idAdmin = $_SESSION['user']['idUser'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $action = $_POST['action'] ?? '';

        if ($action === 'create_avis_admin') {
            handleCreateAvisAdmin($idAdmin);
            return;
        } elseif ($action === 'validate_avis') {
            handleValidateAvis($idAdmin);
            return;
        } elseif ($action === 'delete_avis_admin') {
            handleDeleteAvisAdmin();
            return;
        } elseif ($action === 'create_temple') {
            handleCreateTemple();
            return;
        } elseif ($action === 'update_temple') {
            handleUpdateTemple();
            return;
        } elseif ($action === 'delete_temple') {
            handleDeleteTemple();
            return;
        } elseif ($action === 'create_actualite') {
            handleCreateActualite();
            return;
        } elseif ($action === 'update_actualite') {
            handleUpdateActualite();
            return;
        } elseif ($action === 'delete_actualite') {
            handleDeleteActualite();
            return;
        }
    }

    $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
    $avisEnAttente = getAvisEnAttente();

    $totalAvisAttente = count($avisEnAttente);
    $avisParPage = 10;
    $totalPagesAttente = ceil($totalAvisAttente / $avisParPage);
    $offsetAttente = ($page - 1) * $avisParPage;
    $avisEnAttentePagines = array_slice($avisEnAttente, $offsetAttente, $avisParPage);

    $avisValides = getAllAvis();
    $temples = getAllTemple();
    $actualites = getAllActualites();

    $templeKeys = ['idTemple', 'nom', 'ville', 'province', 'dateCreation', 'miniDescription', 'description', 'paragraphe1', 'paragraphe2', 'paragraphe3', 'paragraphe4', 'photo', 'afficher'];
    $temples = array_map(function ($temple) use ($templeKeys) {
        foreach ($templeKeys as $key) {
            if (!isset($temple[$key])) {
                $temple[$key] = '';
            } elseif ($temple[$key] === null) {
                $temple[$key] = '';
            }
        }
        return $temple;
    }, $temples);

    $actualiteKeys = ['idActu', 'nom', 'dateParution', 'photo', 'miniDescription', 'description', 'paragraphe1', 'paragraphe2', 'paragraphe3', 'lien', 'afficher'];
    $actualites = array_map(function ($actualite) use ($actualiteKeys) {
        foreach ($actualiteKeys as $key) {
            if (!isset($actualite[$key])) {
                $actualite[$key] = '';
            } elseif ($actualite[$key] === null) {
                $actualite[$key] = '';
            }
        }
        return $actualite;
    }, $actualites);

    $data = [
        'css' => 'admin.css',
        'js' => 'admin.js',
        'page_title' => "Shizen - Admin",
        'view' => 'app/view/admin.view.php',
        'layout' => 'app/view/common/layout.php',
        'avisEnAttente' => $avisEnAttentePagines,
        'currentPageAttente' => $page,
        'totalPagesAttente' => $totalPagesAttente,
        'avisValides' => $avisValides,
        'temples' => $temples,
        'actualites' => $actualites,
    ];

    generatePage($data);
}

function handleCreateAvisAdmin(int $idAdmin): void
{
    $titre = $_POST['titre'] ?? '';
    $note = $_POST['note'] ?? '';
    $contenu = $_POST['contenu'] ?? '';

    if (empty(trim($titre)) || empty(trim($contenu)) || empty($note)) {
        $_SESSION['error_message'] = 'Veuillez remplir tous les champs';
        header('Location: ?route=admin');
        exit;
    }

    $note = (int)$note;
    if ($note < 1 || $note > 5) {
        $_SESSION['error_message'] = 'Note invalide';
        header('Location: ?route=admin');
        exit;
    }
    if (createAvisAdmin($idAdmin, $note, $titre, $contenu)) {
        $_SESSION['success_message'] = 'Votre avis a été publié avec succès !';
        header('Location: ?route=admin');
        exit;
    } else {
        $_SESSION['error_message'] = 'Erreur lors de la publication de l\'avis';
        header('Location: ?route=admin');
        exit;
    }
}

function handleValidateAvis(int $idAdmin): void
{
    $idAvis = $_POST['id_avis'] ?? '';

    if (empty($idAvis)) {
        $_SESSION['error_message'] = 'ID avis manquant';
        header('Location: ?route=admin');
        exit;
    }

    if (validateAvis((int)$idAvis, $idAdmin)) {
        $_SESSION['success_message'] = 'Avis validé avec succès';
        header('Location: ?route=admin');
        exit;
    } else {
        $_SESSION['error_message'] = 'Erreur lors de la validation';
        header('Location: ?route=admin');
        exit;
    }
}

function handleDeleteAvisAdmin(): void
{
    $idAvis = $_POST['id_avis'] ?? '';

    if (empty($idAvis)) {
        $_SESSION['error_message'] = 'ID avis manquant';
        header('Location: ?route=admin');
        exit;
    }

    if (deleteAvisAdmin((int)$idAvis)) {
        $_SESSION['success_message'] = 'Avis supprimé avec succès';
        header('Location: ?route=admin');
        exit;
    } else {
        $_SESSION['error_message'] = 'Erreur lors de la suppression';
        header('Location: ?route=admin');
        exit;
    }
}

function handleCreateTemple(): void
{
    $data = [
        'nom' => $_POST['nom_temple'] ?? '',
        'ville' => $_POST['ville'] ?? '',
        'province' => $_POST['province'] ?? '',
        'dateCreation' => $_POST['dateCreation'] ?? '',
        'miniDescription' => $_POST['miniDescription'] ?? '',
        'description' => $_POST['description'] ?? '',
        'paragraphe1' => $_POST['paragraphe1'] ?? '',
        'paragraphe2' => $_POST['paragraphe2'] ?? '',
        'paragraphe3' => $_POST['paragraphe3'] ?? '',
        'paragraphe4' => $_POST['paragraphe4'] ?? '',
        'photo' => $_POST['photo'] ?? '',
        'afficher' => isset($_POST['afficher_temple']) ? 1 : 0
    ];

    if (!empty($data['dateCreation']) && !is_numeric($data['dateCreation'])) {
        $_SESSION['error_message'] = 'L\'année de construction doit être un nombre.';
        header('Location: ?route=admin');
        exit;
    }

    error_log("DEBUG createTemple - data reçu: " . json_encode($data));

    if (createTemple($data)) {
        $_SESSION['success_message'] = 'Temple ajouté avec succès';
        header('Location: ?route=admin');
        exit;
    } else {
        $_SESSION['error_message'] = 'Erreur lors de l\'ajout du temple';
        header('Location: ?route=admin');
        exit;
    }
}

function handleUpdateTemple(): void
{
    $idTemple = $_POST['id_temple'] ?? '';

    if (empty($idTemple)) {
        $_SESSION['error_message'] = 'ID temple manquant';
        header('Location: ?route=admin');
        exit;
    }

    $data = [
        'nom' => $_POST['nom_temple'] ?? '',
        'ville' => $_POST['ville'] ?? '',
        'province' => $_POST['province'] ?? '',
        'dateCreation' => $_POST['dateCreation'] ?? '',
        'miniDescription' => $_POST['miniDescription'] ?? '',
        'description' => $_POST['description'] ?? '',
        'paragraphe1' => $_POST['paragraphe1'] ?? '',
        'paragraphe2' => $_POST['paragraphe2'] ?? '',
        'paragraphe3' => $_POST['paragraphe3'] ?? '',
        'paragraphe4' => $_POST['paragraphe4'] ?? '',
        'photo' => $_POST['photo'] ?? '',
        'afficher' => isset($_POST['afficher_temple']) ? 1 : 0
    ];

    if (!empty($data['dateCreation']) && !is_numeric($data['dateCreation'])) {
        $_SESSION['error_message'] = 'L\'année de construction doit être un nombre.';
        header('Location: ?route=admin');
        exit;
    }

    if (updateTemple((int)$idTemple, $data)) {
        $_SESSION['success_message'] = 'Temple modifié avec succès';
        header('Location: ?route=admin');
        exit;
    } else {
        $_SESSION['error_message'] = 'Erreur lors de la modification du temple';
        header('Location: ?route=admin');
        exit;
    }
}

function handleDeleteTemple(): void
{
    $idTemple = $_POST['id_temple'] ?? '';

    if (empty($idTemple)) {
        $_SESSION['error_message'] = 'ID temple manquant';
        header('Location: ?route=admin');
        exit;
    }

    if (deleteTemple((int)$idTemple)) {
        $_SESSION['success_message'] = 'Temple supprimé avec succès';
        header('Location: ?route=admin');
        exit;
    } else {
        $_SESSION['error_message'] = 'Erreur lors de la suppression';
        header('Location: ?route=admin');
        exit;
    }
}

function handleCreateActualite(): void
{
    $data = [
        'nom' => $_POST['nom_actualite'] ?? '',
        'photo' => $_POST['photo_actualite'] ?? '',
        'miniDescription' => $_POST['miniDescription_actualite'] ?? '',
        'description' => $_POST['description_actualite'] ?? '',
        'paragraphe1' => $_POST['paragraphe1_actualite'] ?? '',
        'paragraphe2' => $_POST['paragraphe2_actualite'] ?? '',
        'paragraphe3' => $_POST['paragraphe3_actualite'] ?? '',
        'lien' => $_POST['lien_actualite'] ?? '',
        'afficher' => isset($_POST['afficher_actualite']) ? 1 : 0
    ];

    if (createActualite($data)) {
        $_SESSION['success_message'] = 'Actualité ajoutée avec succès';
        header('Location: ?route=admin');
        exit;
    } else {
        $_SESSION['error_message'] = 'Erreur lors de l\'ajout de l\'actualité';
        header('Location: ?route=admin');
        exit;
    }
}

function handleUpdateActualite(): void
{
    $idActualite = $_POST['id_actualite'] ?? '';

    if (empty($idActualite)) {
        $_SESSION['error_message'] = 'ID actualité manquant';
        header('Location: ?route=admin');
        exit;
    }

    $data = [
        'nom' => $_POST['nom_actualite'] ?? '',
        'photo' => $_POST['photo_actualite'] ?? '',
        'miniDescription' => $_POST['miniDescription_actualite'] ?? '',
        'description' => $_POST['description_actualite'] ?? '',
        'paragraphe1' => $_POST['paragraphe1_actualite'] ?? '',
        'paragraphe2' => $_POST['paragraphe2_actualite'] ?? '',
        'paragraphe3' => $_POST['paragraphe3_actualite'] ?? '',
        'lien' => $_POST['lien_actualite'] ?? '',
        'afficher' => isset($_POST['afficher_actualite']) ? 1 : 0
    ];

    if (updateActualite((int)$idActualite, $data)) {
        $_SESSION['success_message'] = 'Actualité modifiée avec succès';
        header('Location: ?route=admin');
        exit;
    } else {
        $_SESSION['error_message'] = 'Erreur lors de la modification de l\'actualité';
        header('Location: ?route=admin');
        exit;
    }
}

function handleDeleteActualite(): void
{
    $idActualite = $_POST['id_actualite'] ?? '';

    if (empty($idActualite)) {
        $_SESSION['error_message'] = 'ID actualité manquant';
        header('Location: ?route=admin');
        exit;
    }

    if (deleteActualite((int)$idActualite)) {
        $_SESSION['success_message'] = 'Actualité supprimée avec succès';
        header('Location: ?route=admin');
        exit;
    } else {
        $_SESSION['error_message'] = 'Erreur lors de la suppression';
        header('Location: ?route=admin');
        exit;
    }
}
