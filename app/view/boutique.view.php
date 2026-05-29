<!-- 
    ===================================================================
    PAGE BOUTIQUE - LISTE DES PRODUITS
    ===================================================================
    Affiche la liste des articles/produits de la boutique
    Fonctionnalités :
    - Filtrage par catégorie
    - Grille d'articles avec nom, catégorie, prix
    - Lien vers détail de chaque produit
    =================================================================== 
-->

<!-- SECTION INTRODUCTION - Titre et description de la boutique -->
<div class="intro">
  <div class="titre">
    <h1>Notre Boutique</h1>
  </div>
  <div class="p-intro">
    <p>
      Découvrez notre sélection de guides, livres et articles exclusifs sur les temples du Japon.
      Des ressources authentiques pour approfondir votre connaissance et votre appréciation de la culture japonaise.
    </p>
  </div>
</div>

<!-- CONTENU PRINCIPAL - Filtres et grille de produits -->
<div class="main-content">
  <section class="boutique-section">
    <h2>Tous nos articles</h2>

    <!-- SYSTÈME DE FILTRES - Filtrage par catégorie -->
    <div class="filters">
      <!-- Bouton "Tous les articles" (réinitialise le filtre) -->
      <a href="?route=boutique" class="filter-btn <?= $categorie_selectionnee === '' ? 'active' : '' ?>">Tous les articles</a>
      <!-- Boucle des catégories - Chaque catégorie est un filtre cliquable -->
      <?php foreach ($categories as $cat): ?>
        <a href="?route=boutique&categorie=<?= urlencode($cat['categorie']) ?>"
          class="filter-btn <?= strtolower($categorie_selectionnee) === strtolower($cat['categorie']) ? 'active' : '' ?>">
          <?= htmlspecialchars($cat['categorie']) ?>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- GRILLE PRODUITS - Affichage des articles -->
    <div class="boutique-grid">
      <?php if (!empty($boutiques)): ?>
        <!-- BOUCLE ARTICLES - Chaque article en card avec lien détail -->
        <?php foreach ($boutiques as $article): ?>
          <!-- Lien vers page détail du produit avec son ID -->
          <a href="?route=boutique&id=<?= $article['idProduit'] ?>" class="article-link">
            <!-- Carte article : titre, catégorie, prix -->
            <article class="article-card">
              <div class="card-content">
                <h3><?= htmlspecialchars($article['nom']) ?></h3>
                <p class="categorie"><?= htmlspecialchars($article['categorie']) ?></p>
                <p class="prix"><?= htmlspecialchars($article['prix']) ?> $ CAN</p>
              </div>
            </article>
          </a>
        <?php endforeach; ?>
      <?php else: ?>
        <!-- MESSAGE VIDE - Si aucun article pour la catégorie sélectionnée -->
        <p class="no-articles">Aucun article disponible pour le moment.</p>
      <?php endif; ?>
    </div>
  </section>
</div>