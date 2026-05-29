<?php

/**
 * Contrôleur - Affiche la page FAQ (Questions Fréquemment Posées)
 *
 * Ce contrôleur gère l'affichage d'une page statique contenant les questions
 * les plus fréquemment posées par les visiteurs/clients de Shizen.
 * La FAQ réduit le volume de demandes support en répondant aux questions courantes.
 *
 * Sécurité & Authentification :
 * - Pas d'authentification requise (page publique)
 * - Pas de traitement POST
 * - Pas de paramètres dynamiques
 * - Contenu statique (HTML ou texte dans template)
 *
 * Flux d'exécution :
 * 1. Aucune récupération/validation données requises
 * 2. Prépare objet données avec CSS, titre, chemins templates
 * 3. Charge JavaScript optionnel (accordéon collapsible Q&R)
 * 4. Appelle generatePage() pour rendu avec layout
 * 5. Affiche page FAQ avec layout
 *
 * Utilité de la FAQ :
 * - Améliore UX : Réponses immédiates sans contact support
 * - Réduit charge support : 30-50% des demandes évitées
 * - SEO : Contenu riche avec questions/réponses longue-traîne
 * - Réduit frustration : Solutions rapides = satisfaction client
 * - Statistiques : Permet identifier questions manquantes
 *
 * Données passées à la vue :
 * - css : Fichier CSS spécifique (faq.css)
 * - js : Fichier JavaScript pour accordéons/animations (faq.js)
 * - page_title : Titre SEO "Shizen - FAQ"
 * - view : Template contenant Q&R FAQ
 * - layout : Wrapper commun header/footer
 *
 * Structure FAQ (gérée par template) :
 * Typiquement :
 * - Catégories : Commandes, Livraison, Produits, Paiement, Compte, etc.
 * - Questions/Réponses : 5-15 par catégorie
 * - Format : Accordéon collapsible (expanded/collapsed avec JS)
 * - Moteur recherche : Optionnel (filter Q&R par mot-clé)
 *
 * @return void Affiche page HTML directement (aucun retour)
 *
 * @see generatePage() - Fonction core rendant vue + layout
 *
 * Note sur contenu :
 * FAQ généralement maintenue manuellement par équipe support/produit.
 * Peut être gérée dans BD pour flexibilité (non implémenté ici).
 * Template contient texte HTML hard-coded ou stocké en variable.
 *
 * Considérations de conception :
 * - Accès facile depuis footer + menu navigation
 * - Moteur recherche intégré (faq.js)
 * - Mobile-responsive : Accordéons collapser sur petit écran
 * - Structuration SEO : Utiliser H2/H3 pour titres Q&R
 * - Catégorisation : Grouper par sujet pour navigation
 *
 * Améliorations possibles :
 * - Charger FAQ depuis BD (gestion admin)
 * - Ajouter vote "Utile/Non utile" pour chaque réponse
 * - Statistiques : Quelles réponses regardées/utilisées
 * - Multi-langue : Traductions FAQ
 * - Lien vers contact si question non trouvée
 * - Suggestions intelligentes : Basées sur termes recherche
 *
 * Performance :
 * - Une seule page statique chargée
 * - Pas de requête BD (contenu statique)
 * - CSS/JS minifiés recommandé
 * - Accélération : Cache navigateur + CDN
 *
 * SEO Avantages :
 * - Questions = long-tail keywords naturels
 * - Schéma JSON (FAQSchema) : Rich snippets Google
 * - Internal linking : Questions liées
 * - Temps on-page : Utilisateurs lisent plusieurs Q&R
 */
function generateFAQPage()
{
    // Prépare données pour la vue
    // Contenu statique (pas de récupération données)
    $data = [
        'css' => 'faq.css',                         // CSS spécifique page FAQ
        'js' => 'faq.js',                           // JS pour accordéons/animations/recherche
        'page_title' => "Shizen - FAQ",             // Titre SEO/meta
        'view' => 'app/view/faq.view.php',          // Template contenant questions/réponses
        'layout' => 'app/view/common/layout.php',   // Layout commun header/footer
    ];

    // Rend page avec layout
    // generatePage() sort HTML directement
    generatePage($data);
}
