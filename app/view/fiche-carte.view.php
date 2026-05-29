<!-- 
    ===================================================================
    PAGE FICHE TEMPLE - VUE DÉTAIL D'UN TEMPLE
    ===================================================================
    Affiche la page détail complète d'un temple avec :
    - Titre, localisation, année de création
    - Image principale du temple
    - Description complète (1 présentation + 4 paragraphes optionnels)
    - Bouton retour à la liste
    =================================================================== 
-->

<!-- CONTENEUR PRINCIPAL -->
<div class="fiche-container">
  <!-- HEADER DÉTAIL - Bouton retour + titre + infos temple -->
  <div class="fiche-header">
    <!-- Bouton retour à la liste des temples -->
    <a href="?route=temples" class="btn-back">← Retour aux temples</a>
    <!-- Titre du temple -->
    <h1><?= htmlspecialchars($temple['nom']) ?></h1>
    <!-- Infos temple : localisation et année de création -->
    <div class="temple-meta">
      <!-- Localisation avec icône -->
      <p class="temple-location">
        <img src="public/img/picto/location.svg" alt="Localisation" class="picto-location" />
        <?= htmlspecialchars($temple['ville']) ?><?= !empty($temple['province']) ? ', ' . htmlspecialchars($temple['province']) : '' ?>
      </p>
      <!-- Année de création/construction -->
      <p class="temple-date">
        <strong>Année de création :</strong> <?= htmlspecialchars($temple['dateCreation']) ?>
      </p>
    </div>
  </div>

  <!-- CONTENU DÉTAIL - Image + paragraphes textes -->
  <div class="fiche-content">
    <!-- IMAGE PRINCIPALE -->
    <div class="temple-image-main">
      <img src="<?= htmlspecialchars('public/img/temples/' . ($temple['photo'] ?? 'default.jpg')) ?>" alt="Photo du temple de <?= htmlspecialchars($temple['nom']) ?> à <?= htmlspecialchars($temple['ville'] ?? '') ?>" />
    </div>

    <!-- SECTION TEXTES - Description complète du temple -->
    <div class="temple-description-section">
      <!-- DESCRIPTION (présentation générale du temple) -->
      <?php if (!empty($temple['description'])): ?>
        <div class="description-block">
          <h2>Présentation</h2>
          <p><?= nl2br(htmlspecialchars($temple['description'])) ?></p>
        </div>
      <?php endif; ?>

      <!-- PARAGRAPHE 1 -->
      <?php if (!empty($temple['paragraphe1'])): ?>
        <div class="description-block">
          <p><?= nl2br(htmlspecialchars($temple['paragraphe1'])) ?></p>
        </div>
      <?php endif; ?>

      <!-- PARAGRAPHE 2 (Optionnel) -->
      <?php if (!empty($temple['paragraphe2'])): ?>
        <div class="description-block">
          <p><?= nl2br(htmlspecialchars($temple['paragraphe2'])) ?></p>
        </div>
      <?php endif; ?>

      <!-- PARAGRAPHE 3 (Optionnel) -->
      <?php if (!empty($temple['paragraphe3'])): ?>
        <div class="description-block">
          <p><?= nl2br(htmlspecialchars($temple['paragraphe3'])) ?></p>
        </div>
      <?php endif; ?>

      <!-- PARAGRAPHE 4 (Optionnel) -->
      <?php if (!empty($temple['paragraphe4'])): ?>
        <div class="description-block">
          <p><?= nl2br(htmlspecialchars($temple['paragraphe4'])) ?></p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>