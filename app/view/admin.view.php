<div class="admin-container">
    <div class="admin-header">
        <h1>Panneau Administrateur</h1>
        <a href="?route=logout" class="btn-logout">Se déconnecter</a>
    </div>

    <!-- Messages flash -->
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="success-message">
            <?= htmlspecialchars($_SESSION['success_message']) ?>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="error-message">
            <?= htmlspecialchars($_SESSION['error_message']) ?>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <div class="admin-content">
        <!-- ASIDE NAVIGATION -->
        <aside class="admin-sidebar">
            <nav class="admin-nav">
                <button class="nav-btn active" data-section="avis-attente">Avis en attente</button>
                <button class="nav-btn" data-section="avis-valides">Tous les avis</button>
                <button class="nav-btn" data-section="creer-avis">Créer un avis</button>
                <button class="nav-btn" data-section="temples">Temples</button>
                <button class="nav-btn" data-section="actualites">Actualités</button>
            </nav>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="admin-main">
            
            <!-- ============ AVIS EN ATTENTE ============ -->
            <section id="avis-attente" class="admin-section active">
                <h2>Avis en attente de validation</h2>
                
                <?php if (empty($avisEnAttente)): ?>
                    <p class="no-data">Aucun avis en attente de validation.</p>
                <?php else: ?>
                    <div class="avis-attente-list">
                        <?php foreach ($avisEnAttente as $avis): ?>
                            <div class="avis-attente-item">
                                <div class="avis-header">
                                    <h3><?= htmlspecialchars($avis['titre']) ?></h3>
                                    <div class="avis-note">
                                        <span class="note-stars"><?= str_repeat('★', $avis['note']) ?><?= str_repeat('☆', 5 - $avis['note']) ?></span>
                                        <span class="note-value"><?= $avis['note'] ?>/5</span>
                                    </div>
                                </div>
                                <p class="avis-content"><?= htmlspecialchars(substr($avis['contenu'], 0, 200)) ?>...</p>
                                <div class="avis-actions">
                                    <form method="POST" action="?route=admin" style="display:inline;">
                                        <input type="hidden" name="action" value="validate_avis">
                                        <input type="hidden" name="id_avis" value="<?= $avis['idAvis'] ?>">
                                        <button type="submit" class="btn-validate">Valider</button>
                                    </form>
                                    <form method="POST" action="?route=admin" style="display:inline;">
                                        <input type="hidden" name="action" value="delete_avis_admin">
                                        <input type="hidden" name="id_avis" value="<?= $avis['idAvis'] ?>">
                                        <button type="submit" class="btn-delete" onclick="return confirm('Supprimer cet avis ?')">Supprimer</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- PAGINATION AVIS EN ATTENTE -->
                    <?php if ($totalPagesAttente > 1): ?>
                        <div class="pagination">
                            <?php if ($currentPageAttente > 1): ?>
                                <a href="?route=admin&page=<?= $currentPageAttente - 1 ?>" class="page-link">‹ Précédent</a>
                            <?php endif; ?>

                            <?php for ($i = 1; $i <= $totalPagesAttente; $i++): ?>
                                <?php if ($i === $currentPageAttente): ?>
                                    <span class="page-current"><?= $i ?></span>
                                <?php else: ?>
                                    <a href="?route=admin&page=<?= $i ?>" class="page-link"><?= $i ?></a>
                                <?php endif; ?>
                            <?php endfor; ?>

                            <?php if ($currentPageAttente < $totalPagesAttente): ?>
                                <a href="?route=admin&page=<?= $currentPageAttente + 1 ?>" class="page-link">Suivant ›</a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </section>

            <!-- ============ TOUS LES AVIS ============ -->
            <section id="avis-valides" class="admin-section">
                <h2>Tous les avis validés</h2>
                
                <?php if (empty($avisValides)): ?>
                    <p class="no-data">Aucun avis validé.</p>
                <?php else: ?>
                    <div class="avis-grid">
                        <?php foreach ($avisValides as $avis): ?>
                            <div class="avis-card" 
                                 data-id="<?= $avis['idAvis'] ?>"
                                 data-titre="<?= htmlspecialchars($avis['titre']) ?>"
                                 data-note="<?= $avis['note'] ?>"
                                 data-contenu="<?= htmlspecialchars($avis['contenu']) ?>">
                                <div class="avis-card-note">
                                    <span class="note-stars"><?= str_repeat('★', $avis['note']) ?><?= str_repeat('☆', 5 - $avis['note']) ?></span>
                                </div>
                                <h3><?= htmlspecialchars($avis['titre']) ?></h3>
                                <p><?= htmlspecialchars(substr($avis['contenu'], 0, 100)) ?>...</p>
                                <button class="btn-detail" data-id="<?= $avis['idAvis'] ?>">Détails</button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </section>

            <!-- ============ CREER UN AVIS ============ -->
            <section id="creer-avis" class="admin-section">
                <h2>Créer un avis</h2>
                <div class="avis-section">
                    <form method="POST" action="?route=admin" class="form-new-avis">
                        <input type="hidden" name="action" value="create_avis_admin">
                        <h3>Rédiger un nouvel avis</h3>
                        <p class="obligatoire">Les champs sont obligatoires sauf avis contraire !</p>

                        <div class="form-group">
                            <label for="titre">Titre de l'avis</label>
                            <input 
                                type="text" 
                                id="titre" 
                                name="titre" 
                                placeholder="Entrez le titre de votre avis" 
                                required
                            />
                        </div>

                        <div class="form-group">
                            <label>Note</label>
                            <div class="rating-input">
                                <div class="rating-item">
                                    <input type="radio" id="note1" name="note" value="1" required />
                                    <label for="note1">1 - Très insatisfait</label>
                                </div>
                                <div class="rating-item">
                                    <input type="radio" id="note2" name="note" value="2" />
                                    <label for="note2">2 - Insatisfait</label>
                                </div>
                                <div class="rating-item">
                                    <input type="radio" id="note3" name="note" value="3" />
                                    <label for="note3">3 - Neutre</label>
                                </div>
                                <div class="rating-item">
                                    <input type="radio" id="note4" name="note" value="4" />
                                    <label for="note4">4 - Satisfait</label>
                                </div>
                                <div class="rating-item">
                                    <input type="radio" id="note5" name="note" value="5" />
                                    <label for="note5">5 - Très satisfait</label>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="contenu">Contenu de l'avis</label>
                            <textarea 
                                id="contenu" 
                                name="contenu" 
                                placeholder="Entrez le contenu de votre avis" 
                                rows="6" 
                                required
                            ></textarea>
                        </div>

                        <div class="form-buttons">
                            <button type="submit" class="btn-submit">Publier</button>
                        </div>
                    </form>
                </div>
            </section>

            <!-- ============ TEMPLES ============ -->
            <section id="temples" class="admin-section">
                <h2>Gestion des temples</h2>

                <div class="admin-section-split">
                    <!-- Formulaire d'ajout -->
                    <div class="form-part">
                        <h3>Ajouter un temple</h3>
                        <p class="obligatoire">Les champs sont obligatoires sauf avis contraire !</p>
                        <form method="POST" action="?route=admin" class="admin-form">
                            <input type="hidden" name="action" value="create_temple">

                            <div class="form-group">
                                <label for="nom_temple">Nom</label>
                                <input type="text" id="nom_temple" name="nom_temple" required>
                            </div>

                            <div class="form-group">
                                <label for="ville">Ville</label>
                                <input type="text" id="ville" name="ville" required>
                            </div>

                            <div class="form-group">
                                <label for="province">Province *</label>
                                <input type="text" id="province" name="province">
                            </div>

                            <div class="form-group">
                                <label for="dateCreation">Année de construction</label>
                                <input type="text" id="dateCreation" name="dateCreation" required>
                            </div>

                            <div class="form-group">
                                <label for="miniDescription">Mini Description</label>
                                <input type="text" id="miniDescription" name="miniDescription" required>
                            </div>

                            <div class="form-group">
                                <label for="description">Description</label>
                                <textarea id="description" name="description" rows="3" required></textarea>
                            </div>

                            <div class="form-group">
                                <label for="paragraphe1">Paragraphe 1</label>
                                <textarea id="paragraphe1" name="paragraphe1" rows="3" required></textarea>
                            </div>

                            <div class="form-group">
                                <label for="paragraphe2">Paragraphe 2 *</label>
                                <textarea id="paragraphe2" name="paragraphe2" rows="3"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="paragraphe3">Paragraphe 3 *</label>
                                <textarea id="paragraphe3" name="paragraphe3" rows="3"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="paragraphe4">Paragraphe 4 *</label>
                                <textarea id="paragraphe4" name="paragraphe4" rows="3"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="photo">Photo (chemin) *</label>
                                <input type="text" id="photo" name="photo" placeholder="temple.jpg">
                            </div>

                            <div class="form-group checkbox">
                                <input type="checkbox" id="afficher_temple" name="afficher_temple">
                                <label for="afficher_temple">Afficher</label>
                            </div>

                            <button type="submit" class="btn-submit">Ajouter</button>
                        </form>
                    </div>

                    <!-- Liste des temples -->
                    <div class="list-part">
                        <h3>Temples existants</h3>
                        <?php if (empty($temples)): ?>
                            <p class="no-data">Aucun temple.</p>
                        <?php else: ?>
                            <ul class="admin-list">
                                <?php foreach ($temples as $temple): ?>
                                    <li class="admin-list-item <?= $temple['afficher'] == 1 ? 'afficher-1' : 'afficher-0' ?>"
                                        data-id="<?= $temple['idTemple'] ?>"
                                        data-nom="<?= htmlspecialchars($temple['nom']) ?>"
                                        data-ville="<?= htmlspecialchars($temple['ville']) ?>"
                                        data-province="<?= htmlspecialchars($temple['province']) ?>"
                                        data-dateCreation="<?= htmlspecialchars($temple['dateCreation']) ?>"
                                        data-miniDescription="<?= htmlspecialchars($temple['miniDescription']) ?>"
                                        data-description="<?= htmlspecialchars($temple['description']) ?>"
                                        data-paragraphe1="<?= htmlspecialchars($temple['paragraphe1']) ?>"
                                        data-paragraphe2="<?= htmlspecialchars($temple['paragraphe2']) ?>"
                                        data-paragraphe3="<?= htmlspecialchars($temple['paragraphe3']) ?>"
                                        data-paragraphe4="<?= htmlspecialchars($temple['paragraphe4']) ?>"
                                        data-photo="<?= htmlspecialchars($temple['photo']) ?>"
                                        data-afficher="<?= $temple['afficher'] ?>">
                                        <span><?= htmlspecialchars($temple['nom']) ?> - <?= htmlspecialchars($temple['ville']) ?></span>
                                        <div class="list-actions">
                                            <button class="btn-detail-temple" data-id="<?= $temple['idTemple'] ?>">Détails</button>
                                            <form method="POST" action="?route=admin" style="display:inline;">
                                                <input type="hidden" name="action" value="delete_temple">
                                                <input type="hidden" name="id_temple" value="<?= $temple['idTemple'] ?>">
                                                <button type="submit" class="btn-small-delete" onclick="return confirm('Supprimer ?')">✕</button>
                                            </form>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <!-- ============ ACTUALITES ============ -->
            <section id="actualites" class="admin-section">
                <h2>Gestion des actualités</h2>

                <div class="admin-section-split">
                    <!-- Formulaire d'ajout -->
                    <div class="form-part">
                        <h3>Ajouter une actualité</h3>
                        <p class="obligatoire">Les champs sont obligatoires sauf avis contraire !</p>
                        <form method="POST" action="?route=admin" class="admin-form">
                            <input type="hidden" name="action" value="create_actualite">

                            <div class="form-group">
                                <label for="nom_actualite">Nom</label>
                                <input type="text" id="nom_actualite" name="nom_actualite" required>
                            </div>

                            <div class="form-group">
                                <label for="photo_actualite">Photo (chemin) *</label>
                                <input type="text" id="photo_actualite" name="photo_actualite" placeholder="actu.jpg">
                            </div>

                            <div class="form-group">
                                <label for="miniDescription_actualite">Mini Description</label>
                                <input type="text" id="miniDescription_actualite" name="miniDescription_actualite" required>
                            </div>

                            <div class="form-group">
                                <label for="description_actualite">Description</label>
                                <textarea id="description_actualite" name="description_actualite" rows="3" required></textarea>
                            </div>

                            <div class="form-group">
                                <label for="paragraphe1_actualite">Paragraphe 1</label>
                                <textarea id="paragraphe1_actualite" name="paragraphe1_actualite" rows="3" required></textarea>
                            </div>

                            <div class="form-group">
                                <label for="paragraphe2_actualite">Paragraphe 2 *</label>
                                <textarea id="paragraphe2_actualite" name="paragraphe2_actualite" rows="3"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="paragraphe3_actualite">Paragraphe 3 *</label>
                                <textarea id="paragraphe3_actualite" name="paragraphe3_actualite" rows="3"></textarea>
                            </div>

                            <div class="form-group">
                                <label for="lien_actualite">Lien *</label>
                                <input type="url" id="lien_actualite" name="lien_actualite" placeholder="https://">
                            </div>

                            <div class="form-group checkbox">
                                <input type="checkbox" id="afficher_actualite" name="afficher_actualite">
                                <label for="afficher_actualite">Afficher</label>
                            </div>

                            <button type="submit" class="btn-submit">Ajouter</button>
                        </form>
                    </div>

                    <!-- Liste des actualités -->
                    <div class="list-part">
                        <h3>Actualités existantes</h3>
                        <?php if (empty($actualites)): ?>
                            <p class="no-data">Aucune actualité.</p>
                        <?php else: ?>
                            <ul class="admin-list">
                                <?php foreach ($actualites as $actualite): ?>
                                    <li class="admin-list-item <?= $actualite['afficher'] == 1 ? 'afficher-1' : 'afficher-0' ?>"
                                        data-id="<?= $actualite['idActu'] ?>"
                                        data-nom="<?= htmlspecialchars($actualite['nom']) ?>"
                                        data-dateParution="<?= htmlspecialchars($actualite['dateParution']) ?>"
                                        data-miniDescription="<?= htmlspecialchars($actualite['miniDescription']) ?>"
                                        data-description="<?= htmlspecialchars($actualite['description']) ?>"
                                        data-paragraphe1="<?= htmlspecialchars($actualite['paragraphe1']) ?>"
                                        data-paragraphe2="<?= htmlspecialchars($actualite['paragraphe2']) ?>"
                                        data-paragraphe3="<?= htmlspecialchars($actualite['paragraphe3']) ?>"
                                        data-lien="<?= htmlspecialchars($actualite['lien']) ?>"
                                        data-photo="<?= htmlspecialchars($actualite['photo']) ?>"
                                        data-afficher="<?= $actualite['afficher'] ?>">
                                        <span><?= htmlspecialchars($actualite['nom']) ?></span>
                                        <div class="list-actions">
                                            <button class="btn-detail-actualite" data-id="<?= $actualite['idActu'] ?>">Détails</button>
                                            <form method="POST" action="?route=admin" style="display:inline;">
                                                <input type="hidden" name="action" value="delete_actualite">
                                                <input type="hidden" name="id_actualite" value="<?= $actualite['idActu'] ?>">
                                                <button type="submit" class="btn-small-delete" onclick="return confirm('Supprimer ?')">✕</button>
                                            </form>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>
            </section>
        </main>
    </div>
</div>

<!-- Modal pour détail avis -->
<div id="avisModal" class="modal">
    <div class="modal-content">
        <button class="modal-close">&times;</button>
        <div id="avisDetail"></div>
        <form method="POST" action="?route=admin" style="margin-top: 20px;">
            <input type="hidden" name="action" value="delete_avis_admin">
            <input type="hidden" name="id_avis" id="modalAvisId" value="">
            <button type="submit" class="btn-delete" onclick="return confirm('Supprimer cet avis ?')">Supprimer</button>
        </form>
    </div>
</div>

<!-- Modal pour détail temple -->
<div id="templeModal" class="modal">
    <div class="modal-content">
        <button class="modal-close">&times;</button>
        <div id="templeDetail"></div>
        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <button type="button" class="btn-detail" id="templeModifyBtn" style="display: none; flex: 1;" onclick="switchToTempleEdit()">Modifier</button>
            <button type="button" class="btn-delete" id="templeDeleteBtn" style="flex: 1;" onclick="if(confirm('Supprimer ce temple ?')) { document.getElementById('templeDeleteForm').submit(); }">Supprimer</button>
            <form method="POST" action="?route=admin" id="templeDeleteForm" style="display: none;">
                <input type="hidden" name="action" value="delete_temple">
                <input type="hidden" name="id_temple" id="modalTempleId" value="">
            </form>
        </div>
    </div>
</div>

<!-- Modal pour détail actualité -->
<div id="actualiteModal" class="modal">
    <div class="modal-content">
        <button class="modal-close">&times;</button>
        <div id="actualiteDetail"></div>
        <div style="display: flex; gap: 10px; margin-top: 20px;">
            <button type="button" class="btn-detail" id="actualiteModifyBtn" style="display: none; flex: 1;" onclick="switchToActualiteEdit()">Modifier</button>
            <button type="button" class="btn-delete" id="actualiteDeleteBtn" style="flex: 1;" onclick="if(confirm('Supprimer cette actualité ?')) { document.getElementById('actualiteDeleteForm').submit(); }">Supprimer</button>
            <form method="POST" action="?route=admin" id="actualiteDeleteForm" style="display: none;">
                <input type="hidden" name="action" value="delete_actualite">
                <input type="hidden" name="id_actualite" id="modalActualiteId" value="">
            </form>
        </div>
    </div>
</div>