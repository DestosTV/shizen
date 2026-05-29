<!DOCTYPE html>
<html lang="fr">

<!--
    ============================================================
    EN-TÊTE DU DOCUMENT - Métadonnées et ressources
    ============================================================
    Contient tous les metas pour SEO, accessibilité, et réseaux sociaux.
    Charge les CSS et favicon. Définit la langue et le charset.
-->
<head>
    <meta charset="UTF-8" />
    
    <!--
        SECTION SEO - Référencement moteurs de recherche
        Description, mots-clés, robots, canonical URL
    -->
    <meta name="description" content="<?= $meta_description ?? 'Découvrez les temples du Japon, nos actualités et notre boutique Shizen.' ?>">
    <meta name="keywords" content="<?= $meta_keywords ?? 'temples japon, voyage japon, culture japonaise, hanami, actualités japon, boutique japonaise, guide temple, shizen voyage' ?>">
    <meta name="author" content="Shizen Voyage">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://morganduchamp.techniquesmedia.com/shizen/">

    <!--
        ACCESSIBILITÉ ET LOCALISATION - Langue et critères WCAG
    -->
    <meta name="language" content="fr-CA">
    <meta name="revisit-after" content="7 days">
    
    <!--
        SECTION OPEN GRAPH - Réseaux sociaux (Facebook, LinkedIn, etc.)
        Partage enrichi avec image, description, titre personnalisé
    -->
    <meta name="absoluteURL" content="https://morganduchamp.techniquesmedia.com/shizen/">
    <meta name="siteName" content="Shizen">
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="theme-color" content="#db9898">
    <meta property="og:url" content="https://morganduchamp.techniquesmedia.com/shizen/">
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= $page_title ?>">
    <meta property="og:description" content="Explorez les temples historiques du Japon, découvrez nos actualités et notre boutique d'articles japonais avec Shizen.">
    <meta property="og:image" content="public/img/ogImage.png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="628">
    <meta property="og:locale" content="fr_CA">

    <!--
        FEUILLES DE STYLE CSS
        Commune pour tous les pages + CSS spécifique à chaque page
    -->
    <link rel="stylesheet" href="public/css/common.css">
    <?php if (isset($css)): ?>
        <link rel="stylesheet" href="public/css/<?= $css ?>" />
    <?php endif ?>
    <title><?= $page_title ?></title>

    <!--
        FAVICONS - Icônes pour tous les navigateurs et appareils
        Multiples tailles pour onglet, appareils Apple, Windows, etc.
    -->
    <link rel="shortcut icon" href="public/img/favicon/favicon.ico" type="image/x-icon" />
    <link rel="apple-touch-icon-precomposed" sizes="57x57" href="public/img/favicon/apple-touch-icon-57x57.png" />
    <link rel="apple-touch-icon-precomposed" sizes="114x114" href="public/img/favicon/apple-touch-icon-114x114.png" />
    <link rel="apple-touch-icon-precomposed" sizes="72x72" href="public/img/favicon/apple-touch-icon-72x72.png" />
    <link rel="apple-touch-icon-precomposed" sizes="144x144" href="public/img/favicon/apple-touch-icon-144x144.png" />
    <link rel="apple-touch-icon-precomposed" sizes="60x60" href="public/img/favicon/apple-touch-icon-60x60.png" />
    <link rel="apple-touch-icon-precomposed" sizes="120x120" href="public/img/favicon/apple-touch-icon-120x120.png" />
    <link rel="apple-touch-icon-precomposed" sizes="76x76" href="public/img/favicon/apple-touch-icon-76x76.png" />
    <link rel="apple-touch-icon-precomposed" sizes="152x152" href="public/img/favicon/apple-touch-icon-152x152.png" />
    <link rel="icon" type="image/png" href="public/img/favicon/favicon-196x196.png" sizes="196x196" />
    <link rel="icon" type="image/png" href="public/img/favicon/favicon-96x96.png" sizes="96x96" />
    <link rel="icon" type="image/png" href="public/img/favicon/favicon-32x32.png" sizes="32x32" />
    <link rel="icon" type="image/png" href="public/img/favicon/favicon-16x16.png" sizes="16x16" />
    <link rel="icon" type="image/png" href="public/img/favicon/favicon-128.png" sizes="128x128" />
    <meta name="application-name" content="&nbsp;" />
    <meta name="msapplication-TileColor" content="#FFFFFF" />
    <meta name="msapplication-TileImage" content="public/img/favicon/mstile-144x144.png" />
    <meta name="msapplication-square70x70logo" content="public/img/favicon/mstile-70x70.png" />
    <meta name="msapplication-square150x150logo" content="public/img/favicon/mstile-150x150.png" />
    <meta name="msapplication-wide310x150logo" content="public/img/favicon/mstile-310x150.png" />
    <meta name="msapplication-square310x310logo" content="public/img/favicon/mstile-310x310.png" />
</head>

<body>

    <!--
        HEADER - Barre de navigation principale
        Contient : logo, menu de navigation, barre de recherche, lien compte
        Mode responsive avec menu hamburger mobile
    -->
    <header>
        <nav class="navigation" role="navigation" aria-label="Navigation principale">
            <div class="container-nav">
                <!--
                    MENU GAUCHE - Logo + navigation temples/actualités/boutique/avis
                -->
                <div class="left-header">
                    <a href="?route=index">
                        <h6 class="logo">Shizen</h6>
                    </a>
                    <ul class="navi navi-left">
                        <li><a href="?route=temples" <?= ($_GET['route'] ?? 'index') === 'temples' ? 'class="nav-active"' : '' ?>>Temples</a></li>
                        <li><a href="?route=actualites" <?= ($_GET['route'] ?? 'index') === 'actualites' ? 'class="nav-active"' : '' ?>>Actualités</a></li>
                        <li><a href="?route=boutique" <?= ($_GET['route'] ?? 'index') === 'boutique' ? 'class="nav-active"' : '' ?>>Boutique</a></li>
                        <li><a href="?route=avis" <?= ($_GET['route'] ?? 'index') === 'avis' ? 'class="nav-active"' : '' ?>>Avis</a></li>
                    </ul>
                </div>
                
                <!--
                    MENU DROITE - Barre recherche + contact/langue/compte
                -->
                <div class="right-header">
                    <!-- Barre de recherche avec form GET -->
                    <form action="?" method="GET" class="research">
                        <input type="hidden" name="route" value="research" />
                        <input type="text" placeholder="Une question ?" name="nom" id="question" required />
                        <button type="submit" id="research-button" aria-label="Rechercher">
                            <img src="public/img/picto/loupe.png" alt="Rechercher" style="width: 24px; height: 24px;" />
                        </button>
                    </form>
                    
                    <!-- Navigation droite : contact, langue, compte -->
                    <ul class="navi navi-right">
                        <li><a href="?route=contact" <?= ($_GET['route'] ?? 'index') === 'contact' ? 'class="nav-active"' : '' ?>>Contact</a></li>
                        <li><a href="#">Langue</a></li>
                        <li>
                            <!-- Lien compte dynamique selon session -->
                            <?php if (isset($_SESSION['user'])): ?>
                                <a href="?route=<?= $_SESSION['user']['role'] === 'ADMIN' ? 'admin' : 'user' ?>">
                                    <?= htmlspecialchars($_SESSION['user']['prenomUser'] ?? '') ?> <?= htmlspecialchars($_SESSION['user']['nomUser'] ?? '') ?>
                                </a>
                            <?php else: ?>
                                <a href="?route=login" <?= ($_GET['route'] ?? 'index') === 'login' ? 'class="nav-active"' : '' ?>>Compte</a>
                            <?php endif; ?>
                        </li>
                    </ul>
                </div>
                
                <!--
                    BOUTON HAMBURGER MOBILE
                    Visible seulement en mobile pour déclencher le menu latéral
                -->
                <!-- Bouton Hamburger -->
                <button class="hamburger-menu" id="hamburgerBtn" aria-label="Menu" aria-expanded="false">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </nav>

        <!--
            MENU MOBILE LATÉRAL
            Menu caché par défaut, affiché au clic sur hamburger
            Contient : logo, navigation, infos de contact, réseaux sociaux
        -->
        <!-- Menu Mobile -->
        <div class="mobile-menu-overlay" id="mobileMenuOverlay"></div>
        <div class="mobile-menu" id="mobileMenu">
            <!-- Bouton fermeture X -->
            <button class="close-menu" id="closeMenuBtn" aria-label="Fermer le menu">
                <span></span>
                <span></span>
            </button>
            
            <!-- Logo dans menu mobile -->
            <div class="mobile-menu-logo">
                <a href="?route=index">
                    <h1 class="mobile-logo">Shizen</h1>
                </a>
            </div>
            
            <!-- Navigation mobile - mêmes liens que bureau -->
            <ul class="mobile-navi">
                <li><a href="?route=temples" <?= ($_GET['route'] ?? 'index') === 'temples' ? 'class="nav-active"' : '' ?>>Temples</a></li>
                <li><a href="?route=actualites" <?= ($_GET['route'] ?? 'index') === 'actualites' ? 'class="nav-active"' : '' ?>>Actualités</a></li>
                <li><a href="?route=boutique" <?= ($_GET['route'] ?? 'index') === 'boutique' ? 'class="nav-active"' : '' ?>>Boutique</a></li>
                <li><a href="?route=avis" <?= ($_GET['route'] ?? 'index') === 'avis' ? 'class="nav-active"' : '' ?>>Avis</a></li>
                <li><a href="?route=contact" <?= ($_GET['route'] ?? 'index') === 'contact' ? 'class="nav-active"' : '' ?>>Contact</a></li>
                <li><a href="?route=langue" <?= ($_GET['route'] ?? 'index') === 'langue' ? 'class="nav-active"' : '' ?>>Langue</a></li>
                <li>
                    <?php if (isset($_SESSION['user'])): ?>
                        <a href="?route=<?= $_SESSION['user']['role'] === 'ADMIN' ? 'admin' : 'user' ?>">
                            <?= htmlspecialchars($_SESSION['user']['prenomUser'] ?? '') ?> <?= htmlspecialchars($_SESSION['user']['nomUser'] ?? '') ?>
                        </a>
                    <?php else: ?>
                        <a href="?route=login" <?= ($_GET['route'] ?? 'index') === 'login' ? 'class="nav-active"' : '' ?>>Compte</a>
                    <?php endif; ?>
                </li>
            </ul>
            
            <!-- Pied du menu mobile : infos + réseaux -->
            <div class="mobile-menu-footer">
                <!-- Coordonnées -->
                <div class="mobile-menu-info">
                    <h3>Coordonnées</h3>
                    <p>Shizen Voyage</p>
                    <p><a href="#" class="address-link" data-address="2505+Rue+Saint-Hubert,+Jonqui%C3%A8re,+QC+G7X+5M5" data-lat="48.4331" data-lon="-71.2493">2505 Rue Saint-Hubert<br>QC G7X 5M5 Jonquière</a></p>
                    <p class="mobile-contact-info">Tél : <a href="tel:+14183852845">(418) 385-2845</a></p>
                    <p class="mobile-contact-info">Mail : <a href="mailto:contact@shizen.ca">contact@shizen.ca</a></p>
                </div>
                
                <!-- Réseaux sociaux -->
                <div class="mobile-menu-reseaux">
                    <h3>Réseaux</h3>
                    <ul>
                        <li><a href="https://www.facebook.com" aria-label="Facebook"><img src="public/img/picto/facebook.png" alt="Facebook"></a></li>
                        <li><a href="https://www.instagram.com" aria-label="Instagram"><img src="public/img/picto/instagram.png" alt="Instagram"></a></li>
                        <li><a href="https://www.tiktok.com" aria-label="TikTok"><img src="public/img/picto/tiktok.png" alt="TikTok"></a></li>
                        <li><a href="https://www.messenger.com" aria-label="Messenger"><img src="public/img/picto/messenger.png" alt="Messenger"></a></li>
                    </ul>
                </div>
            </div>
        </div>
    </header>
    <main>