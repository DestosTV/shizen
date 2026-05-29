<?php

/**
 * Fonction de génération - Page Mentions Légales
 *
 * Affiche la page de mentions légales du site Shizen.
 * Page légalement obligatoire en France (CNIL, RGPD).
 * Contient informations légales sur l'éditeur, propriétaire, responsabilité.
 *
 * Mention Légales - Contenu obligatoire (France) :
 * 1. Éditeur du site
 *    - Nom entreprise/association
 *    - Statut juridique (SARL, EIRL, etc.)
 *    - Adresse siège social
 *    - Téléphone
 *    - Email de contact
 * 2. Responsable publication
 *    - Nom, prénom
 *    - Fonction
 * 3. Hébergeur du site
 *    - Nom entreprise hébergement
 *    - Adresse complète
 *    - Coordonnées téléphone
 * 4. Propriété intellectuelle
 *    - Copyright année
 *    - Crédits photos/contenus
 *    - Licences utilisées (si open source)
 * 5. Données personnelles
 *    - Mention collecte données (référence RGPD)
 *    - Lien vers Politique Confidentialité
 *    - Droit accès/rectification (CNIL)
 * 6. Limitation responsabilité
 *    - Site "tel quel" sans garantie
 *    - Non responsable liens externes
 *    - Non responsable interruptions service
 * 7. Conditions d'utilisation
 *    - Prohibitions (hacking, spam, etc.)
 *    - Conséquences violations
 * 8. Cookies & trackers
 *    - Notification utilisation cookies
 *    - Mention consentement (RGPD)
 *    - Lien gestion préférences
 *
 * Cadre légal France :
 * - LOI LCEN (Loi pour la Confiance en l'Économie Numérique)
 *   Article 6 : Obligation mentions légales
 * - RGPD (Règlement Général sur la Protection Données)
 *   Affichage droits utilisateurs
 *   Mention DPO (Data Protection Officer) si applicable
 * - CNIL (Commission Nationale Informatique & Libertés)
 *   Responsable traitement données
 * - Loi Cookies : Bandeau consentement obligatoire
 *   Google Analytics, Facebook Pixel, etc.
 *
 * Rôle de cette page :
 * - Conformité légale (éviter amende CNIL : jusqu'à 20M€)
 * - Transparence envers utilisateurs
 * - Protection entreprise (limite responsabilité)
 * - SEO : Confiance moteurs recherche (page légale = site fiable)
 * - Support client : Infos contact éditeur
 *
 * Architecture générale :
 * Page statique complète :
 * - Aucune requête base données
 * - Aucun paramètre URL
 * - Aucun traitement formulaire
 * - Contenu HTML statique
 * - Layout + vue (comme index, confidentialité)\n *\n * Flux d'exécution :
 * 1. Utilisateur clique lien "Mentions Légales" (footer)
 * 2. URL : ?route=mentions
 * 3. Routeur charge mentions.controller.php
 * 4. generateMentionsPage() exécutée
 * 5. Assemble données minimales (layout, view, css)
 * 6. Appelle generatePage()
 * 7. generatePage() :
 *    - extract() variables
 *    - require_once la vue
 *    - Capture output (ob_start/ob_get_clean)
 *    - require_once layout
 * 8. HTML complet envoyé navigateur
 * 9. Navigateur affiche mentions légales
 *
 * Données transmises à la vue :
 * - css : 'mentions.css'
 *   Styling page mentions (sections, listes, etc.)
 * - page_title : "Shizen - Mentions Légales"
 *   Titre SEO (bon pour référencement juridique)
 * - view : 'app/view/mentions.view.php'
 *   Template contenu mentions légales
 * - layout : 'app/view/common/layout.php'
 *   Layout commun (header/footer partagé)
 * - AUCUNE donnée métier (tout statique)
 *
 * Responsabilité Vue (mentions.view.php) :
 * - Afficher mentions légales complet
 * - Structures sémantiques HTML (sections, headings)
 * - Contact clickable (lien mailto:, tel:)
 * - Liens internes (vers confidentialité, conditions)
 * - Formatage lisible (paragraphes, listes)
 *
 * Exemple structure HTML recommandée :
 * ```
 * <div class="mentions-container">
 *     <h1>Mentions Légales</h1>
 *
 *     <h2>1. Éditeur du site</h2>
 *     <p>Shizen<br>
 *        SARL au capital de 50 000€<br>
 *        Adresse : ...<br>
 *        Email : <a href="mailto:contact@shizen.fr">contact@shizen.fr</a>
 *     </p>
 *
 *     <h2>2. Responsable publication</h2>
 *     <p>Jean Dupont, Gérant</p>
 *
 *     <h2>3. Hébergeur</h2>
 *     <p>XAMPP localhost (dev)<br>
 *        Production : OVH / AWS / autre</p>
 *
 *     <h2>4. Propriété intellectuelle</h2>
 *     <p>&copy; 2024 Shizen. Tous droits réservés.</p>
 *
 *     <h2>5. Données personnelles</h2>
 *     <p>Cf. <a href="?route=confidentialite">Politique Confidentialité</a></p>
 *
 *     <h2>6. Limitation responsabilité</h2>
 *     <p>Site fourni "tel quel"...</p>
 *
 *     <h2>7. Cookies</h2>
 *     <p>Usage Google Analytics, Facebook Pixel...</p>
 * </div>
 * ```
 *
 * SEO considérations :
 * - Titre unique : "Shizen - Mentions Légales"
 * - Meta description : "Mentions légales Shizen..." (160 chars)
 * - H1 unique : "Mentions Légales"
 * - Mots clés : "mentions légales", "responsable", "hébergeur"
 * - Liens internes : Vers confidentialité, conditions
 * - Robots.txt : Indexer cette page (utile pour SEO)
 * - Schema.org : ProfessionalService ou Organization
 *
 * Performance :
 * - Caching facile : Contenu statique 100%
 * - Cache HTTP : 1 mois (rarement change)
 * - Pas de requête BD : Performance optimale
 * - Chargement instantané
 *
 * Améliorations suggérées :
 * 1. Version PDf téléchargeable
 * 2. Mentions légales multi-langue (EN, JA)
 * 3. Historique versions (audit trail légal)
 * 4. Datation explicite ("Dernière mise à jour: 16 déc 2024")
 * 5. Acceptation explicite checkbox (consentement)
 * 6. Mise à jour régulière (minimum annuellement)
 * 7. Intégration email éditeur (clickable)
 * 8. Lien vers CNIL/RGPD resources
 *
 * Considérations légales :
 * - Obligation légale en France
 * - Manquement = Risque amende CNIL
 * - Mise à jour régulière recommandée
 * - Conservation version antérieures (historique)
 * - Accessibilité WCAG (AA minimum)
 * - Mention date création + dernière modification
 *
 * @return void Aucun retour (output HTML généré par generatePage)
 *
 * Exemple d'appel (routing) :
 * // index.php (routeur principal)
 * if ($route === 'mentions') {
 *     require_once 'app/controller/mentions.controller.php';
 *     generateMentionsPage();
 * }
 */
function generateMentionsPage()
{
    $data = [
        'css' => 'mentions.css',
        'page_title' => "Shizen - Mentions Légales",
        'view' => 'app/view/mentions.view.php',
        'layout' => 'app/view/common/layout.php',
    ];

    generatePage($data);
}
