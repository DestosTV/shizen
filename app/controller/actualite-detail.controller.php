<?php

/**
 * Contrôleur - Affiche la page détail d'une actualité
 *
 * Ce contrôleur gère l'affichage d'une seule actualité basée sur son ID.
 * Il récupère l'actualité depuis la base de données et la rend via la vue détail.
 *
 * Sécurité & Validation :
 * - L'ID est casté en entier pour prévenir les injections SQL et les données invalides
 * - Vérifie que l'ID est valide (doit être > 0)
 * - Confirme que l'actualité existe en base avant affichage
 * - Utilise htmlspecialchars() sur le titre de page pour prévenir les attaques XSS
 * - Effectue des redirections gracieuses si l'ID est invalide ou l'actualité inexistante
 *
 * Flux d'exécution :
 * 1. Récupère le paramètre 'id' depuis la chaîne de requête ($_GET)
 * 2. Valide que l'ID est un entier positif
 * 3. Interroge la base de données via getActualiteById()
 * 4. Revient à la liste si non trouvée
 * 5. Prépare l'objet données avec CSS, titre, chemins vue et contenu
 * 6. Rend la page via generatePage() avec layout
 *
 * @return void Sort la page HTML directement (pas de retour)
 *
 * @see getActualiteById() - Fonction modèle récupérant une seule actualité
 * @see generatePage() - Fonction contrôleur core rendant vue et layout
 * @see htmlspecialchars() - Prévient XSS dans le titre de page
 *
 * Exemple :
 * Quand l'utilisateur visite : http://shizen.local/?route=actualite-detail&id=5
 * - Extrait id=5 du paramètre GET
 * - Requête : SELECT * FROM tblActualites WHERE id = 5
 * - Rend : actualite-detail.view.php avec les données complètes
 * - Titre de page devient : "Shizen - [Nom Actualité]"
 *
 * Gestion d'erreurs :
 * - ID invalide (0, négatif, non-numérique) : Redirection vers ?route=actualites
 * - Actualité non trouvée en base : Redirection vers ?route=actualites
 * - Paramètre ID manquant : Traité comme 0, déclenche redirection
 */
function generateActualiteDetailPage()
{
    // Récupère et valide l'ID de l'actualité depuis la chaîne de requête
    // Casté en int pour prévenir les attaques injection et garantir une valeur numérique
    $actuId = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    // Vérification sécurité : l'ID doit être un entier positif
    // Les IDs invalides sont redirigés vers la liste principale des actualités
    if ($actuId <= 0) {
        header('Location: ?route=actualites');
        exit;
    }

    // Requête base de données pour récupérer l'actualité par ID
    // Retourne un tableau associatif avec tous les champs ou false si non trouvée
    $actualite = getActualiteById($actuId);

    // Actualité non trouvée : redirection vers la liste des actualités
    // Prévient l'affichage d'erreur 404, maintient une expérience utilisateur fluide
    if (!$actualite) {
        header('Location: ?route=actualites');
        exit;
    }

    // Prépare l'objet données pour le rendu de la vue
    // Contient CSS, titre SEO, chemins templates, et données actualité
    $meta_description = 'Lire l\'article : ' . htmlspecialchars($actualite['nom']) . '. Découvrez les dernières informations sur la culture et les événements japonais.';
    $meta_keywords = htmlspecialchars($actualite['nom']) . ', actualité japon, culture japonaise, nouvelles japon, événements, festivals';
    
    $data = [
        'css' => 'actualite-detail.css',              // CSS spécifique pour styling page détail
        'page_title' => "Shizen - " . htmlspecialchars($actualite['nom']),  // Protection XSS sur titre
        'meta_description' => $meta_description,      // Description SEO dynamique
        'meta_keywords' => $meta_keywords,            // Mots-clés SEO dynamiques
        'view' => 'app/view/actualite-detail.view.php',        // Template vue détail
        'layout' => 'app/view/common/layout.php',    // Wrapper layout commun
        'actualite' => $actualite,                     // Données complètes actualité de BD
    ];

    // Rend la page avec layout et vue
    // generatePage() sort le HTML directement
    generatePage($data);
}
