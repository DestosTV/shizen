<!-- 
    ===================================================================
    PAGE ACTUALITÉS - LISTE DES ACTUALITÉS
    ===================================================================
    Affiche la liste de toutes les actualités publiées sous forme de grille
    Chaque carte affiche : photo, date, titre, description courte, lien détail
    =================================================================== 
-->

<!-- SECTION INTRODUCTION - Titre et description de la page -->
<div class="intro">
  <div class="titre">
    <h1>Actualités du Japon</h1>
  </div>
  <div class="p-intro">
    <p>
      Restez informé des dernières nouvelles culturelles, événements et découvertes sur le Japon.
      Explorez nos articles pour enrichir votre connaissance de la culture japonaise.
    </p>
  </div>
</div>

<!-- CONTENU PRINCIPAL - Grille des actualités -->
<div class="main-content">
  <section class="actualites-section">
    <div class="actualites-grid">
      <?php if (!empty($actualites)): ?>
        <!-- BOUCLE ACTUALITÉS - Chaque actualité en carte avec lien détail -->
        <?php foreach ($actualites as $actualite): ?>
          <!-- 
            Carte actualité : image + date + titre + description + CTA
            Lien vers page détail avec l'ID de l'actualité
          -->
          <article class="actualite-card">
            <div class="actualite-content">
              <img
                src="<?= htmlspecialchars('public/img/actus/' . ($actualite['photo'] ?? 'default.jpg')) ?>"
                alt="Photo de l'actualité <?= htmlspecialchars($actualite['nom']) ?>"
                class="actualite-img" />
              <div class="actualite-info">
                <p class="actualite-date">
                  <?= date('d/m/Y', strtotime($actualite['dateParution'])) ?>
                </p>
                <h3><?= htmlspecialchars($actualite['nom']) ?></h3>
                <p class="actualite-description">
                  <?= htmlspecialchars($actualite['miniDescription']) ?>
                </p>
                <a href="?route=actualites&id=<?= $actualite['idActu'] ?>" class="btn-lire">Lire la suite</a>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      <?php else: ?>
        <!-- MESSAGE VIDE - Si aucune actualité disponible -->
        <p class="no-actualites">Aucune actualité disponible pour le moment.</p>
      <?php endif; ?>
    </div>
  </section>
</div>