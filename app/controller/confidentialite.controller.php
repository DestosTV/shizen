<?php

/**
 * Contrôleur - Affiche la page politique de confidentialité
 *
 * Ce contrôleur gère l'affichage d'une page statique : la politique de confidentialité
 * (également appelée politique de protection des données ou RGPD).
 *
 * Sécurité & Authentification :
 * - Pas d'authentification requise (page publique)
 * - Pas de traitement POST
 * - Pas de paramètres dynamiques
 * - Contenu statique dans BD ou fichier template
 *
 * Flux d'exécution :
 * 1. Aucune validation / récupération de données
 * 2. Prépare objet données avec CSS, titre, chemins templates
 * 3. Appelle generatePage() pour rendu avec layout
 * 4. Affiche page statique
 *
 * Utilité du contrôleur :
 * - Centralise la logique même pour pages statiques
 * - Permet modifications futures (ex: traductions, contenu dynamique)
 * - Maintient cohérence architecturale MVC
 * - Assure CSS/titre SEO consistent
 *
 * Données passées à la vue :
 * - css : Fichier CSS spécifique (confidentialite.css)
 * - page_title : Titre SEO "Shizen - Politique de Confidentialité"
 * - view : Template contenant contenu politique (HTML/texte)
 * - layout : Wrapper commun header/footer
 *
 * Note sur "Politique de Confidentialité" :
 * Terme légal obligatoire pour sites web (RGPD, CNIL, etc.)
 * Décrit comment données utilisateurs sont collectées/traitées/stockées.
 * Doit mentionner : cookies, analytics, stockage données, droits utilisateurs.
 *
 * @return void Affiche page HTML directement (aucun retour)
 *
 * @see generatePage() - Fonction core rendant vue + layout
 *
 * Exemple :
 * URL : ?route=confidentialite
 * - Pas de params dynamiques
 * - Affiche confidentialite.view.php avec layout
 * - Page titre : "Shizen - Politique de Confidentialité"
 * - CSS : confidentialite.css pour styling spécifique
 *
 * Considérations légales :
 * - Page requise légalement (RGPD article 13)
 * - Doit être facile à trouver (lien footer)
 * - Doit être claire et accessible
 * - Mise à jour si changements traitement données
 * - Envisager traductions pour sites multilingues
 */
function generateConfidentialitePage()
{
    // Prépare données pour la vue
    // Contenu statique sans récupération BD
    $data = [
        'css' => 'confidentialite.css',                              // CSS spécifique page
        'page_title' => "Shizen - Politique de Confidentialité",     // Titre SEO/meta
        'view' => 'app/view/confidentialite.view.php',               // Template contenu politique
        'layout' => 'app/view/common/layout.php',                    // Layout commun header/footer
    ];

    // Rend page avec layout
    // generatePage() sort HTML directement
    generatePage($data);
}
