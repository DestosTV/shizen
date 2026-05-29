<?php

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();

require_once 'config.php';
require_once 'app/controller/controller.php';
require_once 'app/controller/index.controller.php';
require_once 'app/model/model.php';
require_once 'app/model/register.model.php';

$route = 'index';
if (!empty($_GET['route'])) {
    $route = $_GET['route'];
}

switch ($route) {
    default:
    case 'index':
        require_once 'app/controller/index.controller.php';
        generateIndexPage();
        break;
    case 'temples':
        require_once 'app/controller/temples.controller.php';
        generateTemplesPage();
        break;
    case 'fiche':
        require_once 'app/controller/fiche-carte.controller.php';
        generateFicheCartePage();
        break;
    case 'actualites':
        if (!empty($_GET['id'])) {
            require_once 'app/controller/actualite-detail.controller.php';
            generateActualiteDetailPage();
        } else {
            require_once 'app/controller/actualites.controller.php';
            generateActualitesPage();
        }
        break;
    case 'boutique':
        require_once 'app/controller/boutique.controller.php';
        if (!empty($_GET['id'])) {
            require_once 'app/controller/boutique-detail.controller.php';
            generateBoutiqueDetailPage();
        } else {
            generateBoutiquePage();
        }
        break;
    case 'avis':
        require_once 'app/controller/avis.controller.php';
        generateAvisPage();
        break;
    case 'contact':
        require_once 'app/controller/contact.controller.php';
        generateContactPage();
        break;
    case 'vallogin':
        require_once 'app/controller/login.controller.php';
        validateLogin();
        break;
    case 'login':
        require_once 'app/controller/login.controller.php';
        generateLoginPage();
        break;
    case 'register':
        require_once 'app/controller/register.controller.php';
        generateRegisterPage();
        break;
    case 'valregister':
        require_once 'app/controller/register.controller.php';
        validateRegister();
        break;
    case 'admin':
        require_once 'app/controller/admin.controller.php';
        generateAdminPage();
        break;
    case 'user':
        require_once 'app/controller/user.controller.php';
        generateUserPage();
        break;
    case 'logout':
        require_once 'app/controller/login.controller.php';
        logout();
        break;
    case 'mentions':
        require_once 'app/controller/mentions.controller.php';
        generateMentionsPage();
        break;
    case 'confidentialite':
        require_once 'app/controller/confidentialite.controller.php';
        generateConfidentialitePage();
        break;
    case 'faq':
        require_once 'app/controller/faq.controller.php';
        generateFaqPage();
        break;
    case 'research':
        require_once 'app/controller/research.controller.php';
        generateResearchPage();
        break;
    case 'saison':
        require_once 'app/controller/saison.controller.php';
        generateSaisonPage();
        break;
}