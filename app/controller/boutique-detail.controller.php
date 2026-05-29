<?php

/**
 * Contrôleur - Affiche la page détail d'un produit boutique
 *
 * Ce contrôleur gère l'affichage d'un seul produit de la boutique basé sur son ID.
 * Il récupère le produit depuis la base de données et le rend via la vue détail.
 *
 * Sécurité & Validation :
 * - ID est casté en entier pour prévenir les injections SQL et les données invalides
 * - Vérifie que ID est présent ET numérique (validation double)
 * - Vérifie que produit existe en base avant affichage
 * - Utilise htmlspecialchars() sur le nom produit pour prévenir XSS
 * - Effectue redirections gracieuses si ID invalide ou produit inexistant
 *
 * Flux d'exécution :
 * 1. Charge modèle (model.php)
 * 2. Récupère et valide ID depuis querystring ($_GET['id'])
 * 3. Vérifie ID présent ET numérique (is_numeric)
 * 4. Interroge base de données via getBoutiqueById(idProduit)
 * 5. Vérifie produit existe (retourne false si inexistant)
 * 6. Prépare données avec CSS, titre, chemins vue et produit
 * 7. Rend page avec layout commun
 *
 * Validation ID :
 * - ID manquant : Redirection vers ?route=boutique
 * - ID non-numérique (ex: "abc", "1a2") : Redirection vers boutique
 * - ID = 0 ou négatif : Casté en int = ok, mais produit inexistant en BD
 * - ID très grand : Pas de produit en BD → redirection
 *
 * @return void Affiche page HTML directement (aucun retour)
 *
 * @see getBoutiqueById() - Fonction modèle récupérant un seul produit par ID
 * @see generatePage() - Fonction core rendant vue + layout
 * @see htmlspecialchars() - Prévient XSS dans le titre de page
 *
 * Exemple :
 * URL : ?route=boutique-detail&id=5
 * - Récupère id=5
 * - Vérifie présent ✓ et numérique ✓
 * - Caste en int : 5
 * - Requête : SELECT * FROM tblBoutique WHERE id = 5
 * - Produit trouvé : Affiche détail page
 * - Page titre : "Shizen - [Nom Produit]"
 *
 * Cas d'erreurs :
 * - ?route=boutique-detail (id manquant) : Redirection vers boutique
 * - ?route=boutique-detail&id=abc (non-numérique) : Redirection
 * - ?route=boutique-detail&id=999 (inexistant) : Redirection
 *
 * Données passées à la vue :
 * - article : Tableau complet données produit (id, nom, categorie, prix, etc.)
 * - css : Fichier CSS spécifique (boutique-detail.css)
 * - js : Fichier JavaScript spécifique (boutique-detail.js)
 * - page_title : Titre SEO avec nom produit
 *
 * Note sur "article" vs "produit" :
 * Terminologie métier : produits de boutique appelés "articles"
 * Table BD : tblBoutique, colonne clé : id
 *
 * Performance :
 * - Une seule requête BD (SELECT un produit)
 * - Pas de pagination (une seule page par article)
 */
function generateBoutiqueDetailPage()
{
    require_once 'app/model/model.php';

    // Vérifier que l'ID est présent ET est numérique
    // Validation double : présence + format
    if (empty($_GET['id']) || !is_numeric($_GET['id'])) {
        header('Location: ?route=boutique');
        exit;
    }

    // Récupère produit par ID depuis BD
    // Caste en int pour sécurité (prévient injection)
    $article = getBoutiqueById((int)$_GET['id']);

    // Si le produit n'existe pas en BD, redirection vers boutique
    // getBoutiqueById() retourne false si produit inexistant
    if (!$article) {
        header('Location: ?route=boutique');
        exit;
    }

    // Prépare données pour la vue
    $meta_description = 'Acheter ' . htmlspecialchars($article['nom']) . ' - ' . htmlspecialchars($article['description']) . ' Livraison rapide et sécurisée.';
    $meta_keywords = htmlspecialchars($article['nom']) . ', article japonais, boutique japon, ' . htmlspecialchars($article['categorie']) . ', produits authentiques';
    
    $data = [
        'css' => 'boutique-detail.css',                                      // CSS spécifique pour détail
        'js' => 'boutique-detail.js',                                         // JS spécifique (ex: galerie photos)
        'page_title' => "Shizen - " . htmlspecialchars($article['nom']),     // XSS protection sur titre
        'meta_description' => $meta_description,                             // Description SEO dynamique
        'meta_keywords' => $meta_keywords,                                   // Mots-clés SEO dynamiques
        'view' => 'app/view/boutique-detail.view.php',                       // Template vue détail
        'layout' => 'app/view/common/layout.php',                            // Layout commun header/footer
        'article' => $article,                                               // Données complètes produit
    ];

    // Rend page avec layout
    // generatePage() sort HTML directement
    generatePage($data);
}
