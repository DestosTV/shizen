<!-- 
    ===================================================================
    PAGE AVIS - LISTE DES AVIS DES VOYAGEURS
    ===================================================================
    Affiche les avis validés des utilisateurs sur leurs expériences au Japon
    Fonctionnalités :
    - Layout alternant gauche/droite pour chaque avis
    - Avatar avec initiales de l'utilisateur
    - Notation avec étoiles (1-5)
    - Pagination si > 10 avis par page
    =================================================================== 
-->

<!-- SECTION INTRODUCTION - Titre et description -->
<div class="intro">
  <div class="titre">
    <h1>Avis des voyageurs</h1>
  </div>
  <div class="p-intro">
    <p>
      Découvrez les expériences et impressions de nos voyageurs qui ont exploré le Japon.
      Leurs témoignages authentiques vous aideront à préparer votre propre aventure.
    </p>
  </div>
</div>

<!-- CONTENU PRINCIPAL - Liste des avis -->
<div class="main-content">
  <section class="avis-section">
    <?php if (!empty($avis)): ?>
      <!-- LISTE AVIS - Affichage des avis -->
      <div class="avis-list">
        <?php foreach ($avis as $index => $unAvis): ?>
          <!-- 
            Avis item : alternance left/right selon index pair/impair
            Contient : avatar, nom, étoiles, titre, contenu
          -->
          <article class="avis-item <?= $index % 2 === 0 ? 'avis-left' : 'avis-right' ?>">
            <!-- HEADER AVIS - Avatar + infos utilisateur + rating -->
            <div class="avis-header">
              <div class="avis-user-info">
                <!-- Avatar avec initiales du voyageur -->
                <div class="avis-avatar">
                  <span><?= substr(htmlspecialchars($unAvis['prenomUser'] ?? 'U'), 0, 1) . substr(htmlspecialchars($unAvis['nomUser'] ?? ''), 0, 1) ?></span>
                </div>
                <!-- Nom + notation étoiles -->
                <div class="avis-meta">
                  <p class="avis-user"><?= htmlspecialchars($unAvis['prenomUser'] ?? 'Anonyme') ?> <?= htmlspecialchars($unAvis['nomUser'] ?? '') ?></p>
                  <!-- Affichage étoiles (★ remplie si note >= i) -->
                  <div class="avis-rating">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                      <span class="star <?= $i <= $unAvis['note'] ? 'filled' : '' ?>">★</span>
                    <?php endfor; ?>
                    <span class="note-text">(<?= htmlspecialchars($unAvis['note']) ?>/5)</span>
                  </div>
                </div>
              </div>
            </div>
            <!-- CONTENU AVIS - Titre + texte -->
            <div class="avis-content">
              <h3><?= htmlspecialchars($unAvis['titre']) ?></h3>
              <p class="avis-text"><?= nl2br(htmlspecialchars($unAvis['contenu'])) ?></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <!-- PAGINATION - Navigation entre pages (si plus de 10 avis) -->
      <?php if ($totalPages > 1): ?>
        <div class="pagination">
          <!-- Bouton précédent -->
          <?php if ($currentPage > 1): ?>
            <a href="?route=avis&page=<?= $currentPage - 1 ?>" class="pagination-btn">← Précédent</a>
          <?php endif; ?>

          <!-- Numéros de pages avec points de suspension -->
          <div class="pagination-numbers">
            <!-- Première page + points de suspension si nécessaire -->
            <?php
            $start = max(1, $currentPage - 2);
            $end = min($totalPages, $currentPage + 2);

            if ($start > 1): ?>
              <a href="?route=avis&page=1" class="pagination-number">1</a>
              <?php if ($start > 2): ?>
                <span class="pagination-dots">...</span>
              <?php endif; ?>
            <?php endif; ?>

            <!-- Pages intermédiaires (fenêtre de 5 pages centrée sur page courante) -->
            <?php for ($i = $start; $i <= $end; $i++): ?>
              <a href="?route=avis&page=<?= $i ?>" class="pagination-number <?= $i === $currentPage ? 'active' : '' ?>">
                <?= $i ?>
              </a>
            <?php endfor; ?>

            <!-- Dernière page + points de suspension si nécessaire -->
            <?php if ($end < $totalPages): ?>
              <?php if ($end < $totalPages - 1): ?>
                <span class="pagination-dots">...</span>
              <?php endif; ?>
              <a href="?route=avis&page=<?= $totalPages ?>" class="pagination-number"><?= $totalPages ?></a>
            <?php endif; ?>
          </div>

          <!-- Bouton suivant -->
          <?php if ($currentPage < $totalPages): ?>
            <a href="?route=avis&page=<?= $currentPage + 1 ?>" class="pagination-btn">Suivant →</a>
          <?php endif; ?>
        </div>
      <?php endif; ?>

    <?php else: ?>
      <!-- MESSAGE VIDE - Si aucun avis disponible -->
      <p class="no-avis">Aucun avis disponible pour le moment.</p>
    <?php endif; ?>
  </section>
</div>