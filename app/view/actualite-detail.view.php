<!-- 
    ===================================================================
    PAGE DÉTAIL ACTUALITÉ - VUE COMPLÈTE D'UNE ACTUALITÉ
    ===================================================================
    Affiche la page détail d'une actualité avec :
    - Titre, date de publication, image principale
    - Description complète (paragraphes 1-3)
    - Lien externe optionnel
    - Bouton retour à la liste des actualités
    =================================================================== 
-->

<!-- CONTENEUR PRINCIPAL -->
<div class="fiche-container">
  <!-- HEADER DÉTAIL - Bouton retour + titre + date publication -->
  <div class="fiche-header">
    <a href="?route=actualites" class="btn-back">← Retour aux actualités</a>
    <!-- Titre et date de publication de l'actualité -->
    <div class="fiche-title-section">
      <h1><?= htmlspecialchars($actualite['nom']) ?></h1>
      <p class="actualite-date-detail">
        Publié le <?= date('d/m/Y', strtotime($actualite['dateParution'])) ?>
      </p>
    </div>
  </div>

  <!-- CONTENU DÉTAIL - Image + paragraphes + lien optionnel -->
  <div class="fiche-content">
    <!-- IMAGE PRINCIPALE -->
    <div class="actualite-image-main">
      <img src="public/img/actus/<?= htmlspecialchars($actualite['photo']) ?>" alt="Photo de l'actualité <?= htmlspecialchars($actualite['nom']) ?>" />
    </div>

    <!-- SECTION TEXTES - Description complète en paragraphes -->
    <div class="actualite-description-section">
      <?php if (!empty($actualite['description'])): ?>
        <!-- DESCRIPTION COURTE -->
        <div class="description-block">
          <p><?= nl2br(htmlspecialchars($actualite['description'])) ?></p>
        </div>
      <?php endif; ?>

      <?php if (!empty($actualite['paragraphe1'])): ?>
        <!-- PARAGRAPHE 1 -->
        <div class="description-block">
          <p><?= nl2br(htmlspecialchars($actualite['paragraphe1'])) ?></p>
        </div>
      <?php endif; ?>

      <?php if (!empty($actualite['paragraphe2'])): ?>
        <!-- PARAGRAPHE 2 (Optionnel) -->
        <div class="description-block">
          <p><?= nl2br(htmlspecialchars($actualite['paragraphe2'])) ?></p>
        </div>
      <?php endif; ?>

      <?php if (!empty($actualite['paragraphe3'])): ?>
        <!-- PARAGRAPHE 3 (Optionnel) -->
        <div class="description-block">
          <p><?= nl2br(htmlspecialchars($actualite['paragraphe3'])) ?></p>
        </div>
      <?php endif; ?>

      <?php if (!empty($actualite['lien'])): ?>
        <!-- LIEN EXTERNE - CTA vers source/article complet (optionnel) -->
        <div class="actualite-lien">
          <a href="<?= htmlspecialchars($actualite['lien']) ?>" target="_blank" rel="noopener noreferrer" class="btn-externe">
            En savoir plus →
          </a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>