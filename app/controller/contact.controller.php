<?php

/**
 * Contrôleur - Affiche la page de formulaire de contact
 *
 * Ce contrôleur gère l'affichage du formulaire de contact permettant aux visiteurs
 * de joindre l'équipe Shizen pour poser des questions, signaler des problèmes,
 * ou demander des informations supplémentaires.
 *
 * Sécurité & Authentification :
 * - Pas d'authentification requise (page publique)
 * - Pas de traitement POST (affichage formulaire uniquement)
 * - Pas de paramètres dynamiques
 * - JavaScript côté client pour validation basique
 *
 * Flux d'exécution :
 * 1. Aucune récupération/validation données requises
 * 2. Prépare objet données avec CSS, titre, chemins templates
 * 3. Charge JavaScript pour validation/soumission formulaire
 * 4. Appelle generatePage() pour rendu avec layout
 * 5. Affiche formulaire avec layout
 *
 * Contenu du formulaire (géré par view) :
 * - Champs typiques : nom, email, sujet, message
 * - Validation côté client (contact.js) : champs requis, email valide
 * - Validation côté serveur : généralement dans un autre contrôleur POST
 * - Envoi email ou sauvegarde BD : logique métier dans modèle/contrôleur POST
 *
 * Données passées à la vue :
 * - css : Fichier CSS spécifique (contact.css)
 * - js : Fichier JavaScript pour validation (contact.js)
 * - page_title : Titre SEO "Shizen - Nous contacter"
 * - view : Template contenant formulaire contact
 * - layout : Wrapper commun header/footer
 *
 * Flux complet du contact (multi-étapes) :
 * 1. Utilisateur : Visite ?route=contact
 * 2. Contrôleur (GET) : Affiche formulaire via cette fonction
 * 3. Utilisateur : Remplit et submit le formulaire
 * 4. Navigateur : POST vers /contact ou page action
 * 5. Contrôleur (POST) : Valide données + envoie email/sauvegarde BD
 * 6. Réponse : Message succès/erreur
 *
 * @return void Affiche page HTML directement (aucun retour)
 *
 * @see generatePage() - Fonction core rendant vue + layout
 *
 * Note sur architecture :
 * Ce contrôleur gère uniquement le GET (affichage).
 * Le POST (soumission) peut être :
 * - Traité dans le même contrôleur (if POST check)
 * - Envoyé vers action.php ou contrôleur distinct
 * - Traité via AJAX (fetch/XMLHttpRequest)
 *
 * Améliorations possibles :
 * - Ajouter CSRF token pour sécurité
 * - Validation côté serveur complète
 * - Spam protection (reCAPTCHA)
 * - Rate limiting (éviter spam)
 * - Confirmation email
 * - Template email
 *
 * Considérations légales :
 * - Page de contact requise légalement (CNIL)
 * - Lien dans footer obligatoire
 * - Réponse rapide attendue
 * - Respect confidentialité données collectées
 */
function generateContactPage()
{
    // Prépare données pour la vue
    // Contenu statique + formulaire
    $meta_description = 'Contactez Shizen pour vos questions sur les voyages au Japon, les temples et notre boutique. Réponse rapide garantie.';
    $meta_keywords = 'contact shizen, support client, questions japon, contact voyages japon, assistance boutique, nous contacter';
    
    $data = [
        'css' => 'contact.css',                             // CSS spécifique page contact
        'js' => 'contact.js',                               // JS pour validation formulaire
        'page_title' => "Shizen - Nous contacter",          // Titre SEO/meta
        'meta_description' => $meta_description,            // Description SEO
        'meta_keywords' => $meta_keywords,                  // Mots-clés SEO
        'view' => 'app/view/contact.view.php',              // Template contenant formulaire
        'layout' => 'app/view/common/layout.php',           // Layout commun header/footer
    ];

    // Rend page avec layout
    // generatePage() sort HTML directement
    generatePage($data);
}
