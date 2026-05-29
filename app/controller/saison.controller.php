<?php

/**
 * Fonction de génération - Page Saison (contenu éducatif)
 *
 * Affiche informations détaillées sur les saisons japonaises.
 * Page éducative présentant caractéristiques, traditions, fleurs, temples par saison.
 * Supporte 4 saisons : printemps (haru), été (natsu), automne (aki), hiver (fuyu).
 *
 * Rôle de cette page :
 * - Contenu éducatif sur culture japonaise
 * - Présentation chaque saison (climat, traditions, fleurs)
 * - Galerie photos/vidéos saison
 * - Temples recommandés par saison
 * - Activités spécifiques saison
 * - SEO : Mots-clés "saison Japon", "automne Japon", etc.
 *
 * Flux d'accès :
 * 1. User clique lien "Saisons" (menu principal)
 * 2. Accès ?route=saison (défault automne)
 * 3. Ou accès ?route=saison&nom=printemps pour changer saison
 * 4. generateSaisonPage() exécutée
 * 5. Récupère + valide paramètre saison
 * 6. Assemble données (défault automne)
 * 7. Passe à vue
 * 8. Vue affiche infos saison + galerie + temples
 *
 * Paramètres URL :
 * - ?route=saison (obligatoire)
 * - &nom=XXX (saison spécifique - optionnel)
 *   Valeurs possibles : automne, printemps, été, hiver
 *   (ou en japonais : aki, haru, natsu, fuyu)
 *
 * Exemples d'URLs :
 * - ?route=saison → Affiche automne (défault)
 * - ?route=saison&nom=printemps → Affiche printemps
 * - ?route=saison&nom=haru → Affiche printemps (si supporté)
 *
 * Récupération + validation paramètre :
 * ```
 * $saison = isset($_GET['nom']) ? htmlspecialchars($_GET['nom']) : 'automne';
 * ```
 * - isset() : Vérifie présence clé 'nom'
 * - htmlspecialchars() : Échappe HTML (<>&"')
 * - Défault 'automne' : Saison par défaut
 * - ATTENTION : Pas de validation valeurs
 *   Bug : ?nom=xyz passe sans erreur
 *   Solution : Ajouter validation whitelist
 *   $allowed = ['printemps', 'été', 'automne', 'hiver'];
 *   if (!in_array($saison, $allowed)) $saison = 'automne';
 *
 * Sécurité :
 * - htmlspecialchars() : Prévient XSS (injection HTML)
 * - Pas de paramètre en base (statique)
 * - Page publique : Aucune authentification
 *
 * Données transmises à la vue :
 * - css : 'saison.css'
 *   Styling page saison (galerie, sections, cartes)
 * - page_title : "Shizen - L'Automne" (statique hardcodé)
 *   ATTENTION : Titre ne change pas avec param saison
 *   Bug : ?nom=printemps → titre reste "L'Automne"
 *   Solution : Générer titre dynamique
 *   $titles = ['printemps' => 'Shizen - Le Printemps', ...];
 *   'page_title' => $titles[$saison] ?? 'Shizen - Saisons'
 * - view : 'app/view/saison.view.php'
 *   Template affichage saison
 * - layout : 'app/view/common/layout.php'
 *   Layout commun (header/footer)
 * - saison : Saison sélectionnée (automne, printemps, etc.)
 *
 * Responsabilité Vue (saison.view.php) :
 * - Afficher tabs/menu 4 saisons (pour navigation)
 * - Afficher description saison (climat, traditions)
 * - Afficher dates saison (mois approximatifs)
 * - Galerie photos/vidéos saison
 * - Liste fleurs associées (ex: cerisiers printemps)
 * - Temples recommandés par saison
 * - Activités spécifiques (ex: hanami au printemps)
 * - Événements culturels (matsuri, festivals)
 *
 * Performance :
 * - Aucune requête BD : Contenu semi-statique
 * - Caching facile : Cache HTTP 1 mois
 * - Chargement instantané
 * - Images : Lazy loading recommandé (galerie)
 *
 * SEO considérations :
 * - Titre statique : "Shizen - L'Automne" (pas ideal)
 * - Meta description : "Découvrez l'automne au Japon..."
 * - H1 : Doit correspondre titre page
 * - Keywords : "automne", "saison Japon", "aki"
 * - Schema.org : Article ou CreativeWork markup
 * - Robots : Index page (utile pour SEO)
 * - URL structure : ?route=saison&nom=XXX (pas ideal)
 *   Meilleur : /saisons/automne/
 *
 * @return void Aucun retour (output HTML généré par generatePage)
 *
 * Exemple d'appel (routing) :
 * // index.php (routeur principal)
 * if ($route === 'saison') {
 *     require_once 'app/controller/saison.controller.php';
 *     generateSaisonPage();
 * }
 */
function generateSaisonPage()
{
    $saison = isset($_GET['nom']) ? htmlspecialchars($_GET['nom']) : 'automne';

    $data = [
        'css' => 'saison.css',
        'page_title' => "Shizen - L'Automne",
        'view' => 'app/view/saison.view.php',
        'layout' => 'app/view/common/layout.php',
        'saison' => $saison,
    ];

    generatePage($data);
}
