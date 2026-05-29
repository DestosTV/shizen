<!-- 
    ===================================================================
    PAGE TEMPLES - LISTE DES TEMPLES
    ===================================================================
    Affiche la liste de tous les temples du Japon sous forme de grille
    Chaque carte affiche :
    - Numéro de rang (1, 2, 3...)
    - Photo du temple
    - Nom, localisation (ville/province)
    - Description courte
    - Lien vers fiche détail
    =================================================================== 
-->

<!-- SECTION INTRODUCTION - Titre et description page -->
<div class="intro">
  <div class="titre">
    <h1>Les temples du Japon</h1>
  </div>
  <div class="p-intro">
    <p>
      Découvrez les temples les plus emblématiques du Japon, véritables joyaux d'architecture et de spiritualité.
      Chaque temple raconte une histoire unique et offre une expérience immersive entre tradition et nature.
    </p>
  </div>
</div>

<!-- CONTENU PRINCIPAL - Grille des temples -->
<div class="main-content">
  <section class="temples-section">
    <h2>Classement des meilleurs temples</h2>
    <!-- GRILLE TEMPLES - Affichage en cards -->
    <div class="temples-grid">
      <?php if (!empty($temples)): ?>
        <!-- BOUCLE TEMPLES - Chaque temple en card avec index numéro -->
        <?php foreach ($temples as $index => $temple): ?>
          <!-- 
            Carte temple :
            - Rang ($index + 1)
            - Photo + nom + lieu + description
            - Lien vers fiche détail avec nom du temple
          -->
          <article class="temple-card">
            <div class="temple-content">
              <!-- Numéro de rang du temple -->
              <div class="temple-rank"><?= $index + 1 ?></div>
              <!-- Photo du temple -->
              <img
                src="<?= htmlspecialchars('public/img/temples/' . ($temple['photo'] ?? 'default.jpg')) ?>"
                alt="Photo du temple de <?= htmlspecialchars($temple['nom']) ?> à <?= htmlspecialchars($temple['ville'] ?? '') ?>"
                class="temple-img" />
              <!-- Infos temple : nom, lieu, description, CTA -->
              <div class="temple-info">
                <h3><?= htmlspecialchars($temple['nom']) ?></h3>
                <!-- Localisation avec icône -->
                <p class="temple-location">
                  <img src="public/img/picto/location.svg" alt="Localisation" class="picto-location" />
                  <?= htmlspecialchars($temple['ville']) ?><?= !empty($temple['province']) ? ', ' . htmlspecialchars($temple['province']) : '' ?>
                </p>
                <!-- Description courte (mini-description) -->
                <p class="temple-description">
                  <?= htmlspecialchars($temple['miniDescription']) ?>
                </p>
                <!-- Lien vers page détail -->
                <a href="?route=fiche&nom=<?= htmlspecialchars($temple['nom']) ?>" class="btn-details">Voir les détails</a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      <?php else: ?>
        <!-- MESSAGE VIDE - Si aucun temple disponible -->
        <p class="no-temples">Aucun temple disponible pour le moment.</p>
      <?php endif; ?>
    </div>
  </section>
</div>