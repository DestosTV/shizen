<!-- 
    ===================================================================
    PAGE RECHERCHE - RÉSULTATS DE RECHERCHE MULTI-CATÉGORIES
    ===================================================================
    Affiche les résultats de recherche avec :
    - Terme cherché et nombre total de résultats
    - Système de filtres par catégorie (temples, actualités, boutique)
    - Affichage dynamique des résultats selon filtre
    - Message "aucun résultat" si vide
    =================================================================== 
-->

<!-- CONTENEUR RECHERCHE -->
<div class="research-container">
    <!-- HEADER RECHERCHE - Terme et nombre de résultats -->
    <div class="research-header">
        <h1>Résultats de recherche</h1>
        <!-- Affichage du terme recherché -->
        <p class="search-query">Recherche pour : <strong><?= htmlspecialchars($searchTerm) ?></strong></p>
        <!-- Nombre total de résultats trouvés -->
        <p class="result-count"><?= $totalResults ?> résultat<?= $totalResults !== 1 ? 's' : '' ?> trouvé<?= $totalResults !== 1 ? 's' : '' ?></p>
    </div>

    <!-- SYSTÈME DE FILTRES - Boutons pour filtrer par catégorie -->
    <div class="filter-buttons">
        <!-- Filtre "Tous" -->
        <a href="?route=research&nom=<?= urlencode($searchTerm) ?>&filter=all" class="filter-btn <?= $filter === 'all' ? 'active' : '' ?>">
            Tous
        </a>
        <!-- Filtre "Temples" avec compteur -->
        <a href="?route=research&nom=<?= urlencode($searchTerm) ?>&filter=temples" class="filter-btn <?= $filter === 'temples' ? 'active' : '' ?>">
            Temples (<?= count($temples) ?>)
        </a>
        <!-- Filtre "Actualités" avec compteur -->
        <a href="?route=research&nom=<?= urlencode($searchTerm) ?>&filter=actualites" class="filter-btn <?= $filter === 'actualites' ? 'active' : '' ?>">
            Actualités (<?= count($actualites) ?>)
        </a>
        <!-- Filtre "Boutique" avec compteur -->
        <a href="?route=research&nom=<?= urlencode($searchTerm) ?>&filter=boutique" class="filter-btn <?= $filter === 'boutique' ? 'active' : '' ?>">
            Boutique (<?= count($boutique) ?>)
        </a>
    </div>

    <!-- AFFICHAGE DES RÉSULTATS OU MESSAGE VIDE -->
    <?php if ($totalResults === 0): ?>
        <!-- MESSAGE AUCUN RÉSULTAT -->
        <div class="no-results">
            <p>Aucun résultat trouvé pour "<strong><?= htmlspecialchars($searchTerm) ?></strong>"</p>
            <p>Essayez une autre recherche ou <a href="?route=index">retournez à l'accueil</a></p>
        </div>
    <?php else: ?>
        <!-- SECTION RÉSULTATS - Affichage par catégorie -->
        <div class="results-section">
            <!-- CATÉGORIE TEMPLES -->
            <?php if (!empty($temples) && ($filter === 'all' || $filter === 'temples')): ?>
                <section class="result-category">
                    <h2>Temples</h2>
                    <!-- LISTE TEMPLES - Chaque résultat en card cliquable -->
                    <div class="result-items temples-results">
                        <?php foreach ($temples as $temple): ?>
                            <!-- Card temple : image + infos -->
                            <a href="?route=temples&id=<?= $temple['idTemple'] ?>" class="result-item temple-item">
                                <img src="<?= htmlspecialchars('public/img/temples/' . ($temple['photo'] ?? 'default.jpg')) ?>" alt="Photo du temple de <?= htmlspecialchars($temple['nom']) ?> à <?= htmlspecialchars($temple['ville'] ?? '') ?>" class="result-image" />
                                <div class="result-content">
                                    <h3><?= htmlspecialchars($temple['nom']) ?></h3>
                                    <p class="location"><?= htmlspecialchars($temple['ville']) ?>, <?= htmlspecialchars($temple['province']) ?></p>
                                    <p class="description"><?= htmlspecialchars($temple['miniDescription']) ?></p>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <!-- CATÉGORIE ACTUALITÉS -->
            <?php if (!empty($actualites) && ($filter === 'all' || $filter === 'actualites')): ?>
                <section class="result-category">
                    <h2>Actualités</h2>
                    <!-- LISTE ACTUALITÉS - Chaque résultat en card cliquable -->
                    <div class="result-items actualites-results">
                        <?php foreach ($actualites as $actu): ?>
                            <!-- Card actualité : image + infos + date -->
                            <a href="?route=actualites&id=<?= $actu['idActu'] ?>" class="result-item actualite-item">
                                <img src="<?= htmlspecialchars('public/img/actus/' . ($actu['photo'] ?? 'default.jpg')) ?>" alt="<?= htmlspecialchars($actu['nom']) ?>" class="result-image" />
                                <div class="result-content">
                                    <h3><?= htmlspecialchars($actu['nom']) ?></h3>
                                    <p class="date"><?= date('d/m/Y', strtotime($actu['dateParution'])) ?></p>
                                    <p class="description"><?= htmlspecialchars($actu['miniDescription']) ?></p>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>

            <!-- CATÉGORIE BOUTIQUE -->
            <?php if (!empty($boutique) && ($filter === 'all' || $filter === 'boutique')): ?>
                <section class="result-category">
                    <h2>Boutique</h2>
                    <!-- LISTE PRODUITS - Chaque résultat en card cliquable -->
                    <div class="result-items boutique-results">
                        <?php foreach ($boutique as $product): ?>
                            <!-- Card produit : infos + prix -->
                            <a href="?route=boutique&id=<?= $product['idProduit'] ?>" class="result-item boutique-item">
                                <div class="result-content">
                                    <h3><?= htmlspecialchars($product['nom']) ?></h3>
                                    <p class="category"><?= htmlspecialchars($product['categorie']) ?></p>
                                    <p class="price"><?= number_format($product['prix'], 2) ?>€</p>
                                    <p class="description"><?= htmlspecialchars(substr($product['description'], 0, 100)) ?>...</p>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </section>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>