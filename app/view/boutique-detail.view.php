<!-- 
    ===================================================================
    PAGE DÉTAIL PRODUIT - FICHE COMPLÈTE D'UN ARTICLE
    ===================================================================
    Affiche la page détail d'un produit avec :
    - Titre, catégorie, prix
    - Description complète
    - Sélecteur de quantité
    - Bouton "Ajouter au panier"
    =================================================================== 
-->

<!-- CONTENEUR DÉTAIL ARTICLE -->
<div class="article-detail">
  <!-- HEADER - Bouton retour à la liste -->
  <div class="article-header">
    <a href="?route=boutique" class="btn-back">← Retour à la boutique</a>
  </div>

  <!-- INFO ET ACTIONS ARTICLE -->
  <div class="article-container">
    <!-- INFORMATIONS PRODUIT -->
    <div class="article-info">
      <!-- Titre, catégorie, prix du produit -->
      <h1><?= htmlspecialchars($article['nom']) ?></h1>
      <p class="categorie"><?= htmlspecialchars($article['categorie']) ?></p>
      <p class="prix"><?= htmlspecialchars($article['prix']) ?> $ CAN</p>

      <!-- DESCRIPTION COMPLÈTE -->
      <div class="article-description">
        <h3>Description</h3>
        <p><?= htmlspecialchars($article['description']) ?></p>
      </div>

      <!-- ACTIONS PANIER - Sélection quantité + bouton ajout -->
      <div class="article-actions">
        <!-- Sélecteur de quantité : boutons - et + avec input numérique -->
        <div class="quantity-selector">
          <button class="btn-qty" id="btn-moins" aria-label="Diminuer la quantité">−</button>
          <input type="number" id="quantity" value="1" min="1">
          <button class="btn-qty" id="btn-plus" aria-label="Augmenter la quantité">+</button>
        </div>
        <!-- Bouton ajouter au panier (gestion JS) -->
        <button class="btn-panier" id="btn-add-panier">Ajouter au panier</button>
      </div>
    </div>
  </div>
</div>