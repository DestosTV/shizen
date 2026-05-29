<?php

/**
 * Fonction de génération - Page détail temple (Fiche/Carte)
 *
 * Affiche la page de détail d'un temple japonais spécifique.
 * Cette page combine :
 * - Informations détaillées du temple (description, histoire, etc.)
 * - Carte géographique (localisation GPS)
 * - Heures d'ouverture, tarifs, services
 * - Images/galerie du temple
 * - Informations pratiques (transport, stationnement)
 * - Liens relations (temples proches, chemins de visite)
 *
 * Rôle pédagogique :
 * - Deep dive sur chaque temple
 * - Inciter visite en vrai
 * - Contenu éducatif (histoire bouddhiste, architecture)
 * - Guide pratique (accès, services)
 * - Galerie photographique (inspiration)
 *
 * Flux d'exécution - Récupération temple :
 * Deux méthodes de lookup temple (priorité order) :
 * 1. Par ID (identifiant unique) : ?route=fiche-carte&id=5
 *    - Plus rapide (search direct par PK)
 *    - Approche préférée (URLs courtes)
 *    - Résultat : Temple ID 5
 * 2. Par NOM (fallback) : ?route=fiche-carte&nom=Kinkaku-ji
 *    - Userland-friendly URLs (readable)
 *    - Fallback si ID manquant
 *    - Moins performant (search par colonne, slug needed)
 *    - Résultat : Temple avec nom='Kinkaku-ji'
 * 3. Aucun des deux : Redirection temples.php
 *    - Prévient 404 errors (graceful)
 *    - Recentre utilisateur (page temples)
 *
 * Validation & sécurité détaillée :
 * Étape 1 - Validation ID (si présent) :
 * if (!empty($_GET['id'])) {
 *     $templeId = (int)$_GET['id'];       // Caster en INT (injection SQL prevention)
 *     if ($templeId > 0) {               // Vérifier > 0 (IDs positifs)
 *         $temple = getTempleById(...);  // Charger BD
 *     }
 * }
 * - !empty() : Vérifie string n'est pas vide (0, '0', '', null échouent)
 * - (int) cast : Convertit '5abc' → 5, 'abc' → 0
 * - > 0 check : Rejette 0 et négatifs
 * Résultat : Impossible injection SQL (paramètre devient INT)
 * Exemple protégé :
 * - INPUT: ?id=5 OR 1=1 → (int) → 0 → Rejeté
 * - INPUT: ?id=5;DROP TABLE → (int) → 5 → Sûr (executerait pas DROP)
 *
 * Étape 2 - Validation NOM (if ID failed) :
 * if (!$temple && !empty($_GET['nom'])) {
 *     $nom = htmlspecialchars(...);      // Escaper HTML
 *     $temple = getTempleByNom($nom);
 * }
 * - htmlspecialchars() : Convertit <>\"\\'& → HTML entities
 * - Prévient XSS si affichage direct en HTML
 * - NOT parameterized query protection (doit utiliser prepare/bind)
 * - Supposé : getTempleByNom() utilise prepared statement
 * Exemple :
 * - INPUT: ?nom=<script>alert(1)</script>
 * - htmlspecialchars() → &lt;script&gt;alert(1)&lt;/script&gt;
 * - Affichage sûr en <title> ou <meta> tags
 *
 * Étape 3 - Redirection temple absent :
 * if (!$temple) {
 *     header('Location: ?route=temples');
 *     exit;                              // CRUCIAL : arrêter exécution
 * }
 * - Graceful error handling (pas d'erreur 404 brute)
 * - Redirection vers liste temples (userland-friendly)
 * - exit : Arrête exécution AVANT generatePage()
 * - Sans exit : Code continuerait, $temple undefined error
 *
 * Données transmises à la vue :
 * - css : 'fiche-carte.css'
 *   CSS spécifique carte/galerie temple
 * - page_title : "Shizen - {Nom Temple}"
 *   Titre SEO dynamique (ex: "Shizen - Kinkaku-ji")
 *   htmlspecialchars() sur nom (prévient XSS en <title>)
 * - view : 'app/view/fiche-carte.view.php'
 * - layout : 'app/view/common/layout.php'
 * - temple : Array complet temple
 *   Contient : id, nom, description, adresse, lat/lng, images, horaires, etc.
 *
 * Données temple - Structuration recommandée :
 * $temple = [
 *     'id' => 1,
 *     'nom' => 'Kinkaku-ji',
 *     'description_short' => '...',
 *     'description_full' => '...',
 *     'adresse' => '1 Kinkakuji-cho, Kita Ward, Kyoto',
 *     'ville' => 'Kyoto',
 *     'coordonnees_lat' => 35.0396,
 *     'coordonnees_lng' => 135.7291,
 *     'telephone' => '+81-75-461-0013',
 *     'site_web' => 'http://...',\n *     'heures_ouverture' => '09:00-17:00',
 *     'jours_fermeture' => 'Aucun',
 *     'tarif_entree' => 400,
 *     'image_principale' => '/img/kinkaku-ji.jpg',
 *     'galerie_images' => [...array...],
 *     'created_at' => '2024-01-15',
 *     'updated_at' => '2024-12-16'
 * ]
 *
 * Responsabilité Vue (fiche-carte.view.php) :
 * - Afficher toutes données temple
 * - Carte interactive (Google Maps/Leaflet)
 * - Galerie images (lightbox)
 * - Informations pratiques (tarifs, horaires, transport)
 * - Liens relations (temples proches, recommandés)
 * - Avis/commentaires utilisateurs (si feature implemented)
 *
 * Performance & optimisations :
 * - Requête BD unique : getTempleById() ou getTempleByNom()
 * - Caching template : Page peut être cached (contenu semi-statique)
 * - Images : Lazy loading recommandé (galerie)
 * - Carte : Lazy load Google Maps (lib JS lourd)
 * - CDN : Images servis via CDN
 * - Compression : GZIP sur réponse HTML
 *
 * SEO considérations :
 * - Titre dynamique : "Shizen - {Nom Temple}" (très bon)
 * - Meta description : Devrait inclure description_short
 * - H1 : Nom temple unique
 * - Schema.org : LocalBusiness + Place markup JSON-LD
 * - Structured data : Adresse, coordonnées, horaires, tarif
 * - Backlinks : Liens vers temples recommandés
 * - Images : Alt text sur galerie (accessibility + SEO)
 * - URL structure : ?route=fiche-carte&id=5 (pas idéale pour SEO)
 *   Meilleur : /temples/5-kinkaku-ji/ (mod_rewrite/router)
 *
 * Amélioration future suggérée :
 * 1. URL friendly : Routes /temples/5-kinkaku-ji/ au lieu ?route=fiche-carte&id=5
 * 2. Avis utilisateurs : Section commentaires/reviews
 * 3. Carte interactive : Intégration Google Maps/Leaflet
 * 4. Galerie avancée : Lightbox, zoom, EXIF data
 * 5. Relation temples : "Temples proches", "Itinéraires recommandés"
 * 6. Export : PDF guide, partage réseaux sociaux
 * 7. Multi-langue : Support EN/FR/JA pour descriptions
 * 8. Real-time : Statut "Ouvert maintenant" basé horaires
 * 9. Booking : Intégration réservation guide/visite
 * 10. Analytics : Tracking (carte clicks, galerie views)
 *
 * @return void Aucun retour (output HTML généré par generatePage)
 *
 * Exemple d'appel (routing) :
 * // index.php (routeur principal)
 * if ($route === 'fiche-carte') {
 *     require_once 'app/controller/fiche-carte.controller.php';
 *     require_once 'app/model/temples.model.php';
 *     generateFicheCartePage();
 * }
 */
function generateFicheCartePage()
{
    $temple = null;

    // Essayer de récupérer par ID d'abord
    if (!empty($_GET['id'])) {
        $templeId = (int)$_GET['id'];
        if ($templeId > 0) {
            $temple = getTempleById($templeId);
        }
    }

    // Si pas trouvé, essayer par nom
    if (!$temple && !empty($_GET['nom'])) {
        $nom = htmlspecialchars($_GET['nom'], ENT_QUOTES, 'UTF-8');
        $temple = getTempleByNom($nom);
    }

    // Si toujours pas trouvé, rediriger
    if (!$temple) {
        header('Location: ?route=temples');
        exit;
    }

    $meta_description = 'Découvrez ' . htmlspecialchars($temple['nom']) . ' à ' . htmlspecialchars($temple['ville']) . '. Informations pratiques, histoire et visite guidée du temple.';
    $meta_keywords = htmlspecialchars($temple['nom']) . ', temple japon, ' . htmlspecialchars($temple['ville']) . ', architecture temple, sanctuaire shinto, visite temple';
    
    $data = [
        'css' => 'fiche-carte.css',
        'page_title' => "Shizen - " . htmlspecialchars($temple['nom']),
        'meta_description' => $meta_description,
        'meta_keywords' => $meta_keywords,
        'view' => 'app/view/fiche-carte.view.php',
        'layout' => 'app/view/common/layout.php',
        'temple' => $temple,
    ];

    generatePage($data);
}
