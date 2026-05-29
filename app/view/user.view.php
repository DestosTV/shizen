<!--
    ============================================================
    SECTION EN-TÊTE COMPTE - Profil utilisateur
    ============================================================
    Affiche le titre de la page et le bouton de déconnexion.
    Récupère les informations de l'utilisateur actuellement 
    connecté depuis la session PHP.
-->
<div class="user-container">
    <div class="user-header">
        <h1>Mon compte</h1>
        <!-- Lien de déconnexion vers la route logout -->
        <a href="?route=logout" class="btn-logout">Se déconnecter</a>
    </div>

    <!--
        SECTION MESSAGES FLASH - Retours utilisateur
        Affiche les messages de succès ou erreur stockés en session.
        Messages auto-effacés après affichage avec unset().
    -->
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="success-message">
            <!-- Message de succès (ex: avis publié, profil mis à jour) -->
            <?= htmlspecialchars($_SESSION['success_message']) ?>
        </div>
        <?php unset($_SESSION['success_message']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['error_message'])): ?>
        <div class="error-message">
            <!-- Message d'erreur avec échappement XSS -->
            <?= htmlspecialchars($_SESSION['error_message']) ?>
        </div>
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>

    <!--
        SECTION INFORMATIONS PROFIL - Données utilisateur
        Affiche les données de l'utilisateur actuellement connecté :
        prénom, nom, email, nom d'utilisateur.
        Récupérées de la session PHP $_SESSION['user'].
    -->
    <div class="user-content">
        <div class="user-info">
            <!-- Salutation personnalisée avec prénom et nom -->
            <h2>Bienvenue <?= htmlspecialchars($_SESSION['user']['prenomUser']) ?> <?= htmlspecialchars($_SESSION['user']['nomUser']) ?> !</h2>
            <!-- Email utilisateur -->
            <p>Email: <strong><?= htmlspecialchars($_SESSION['user']['emailUser']) ?></strong></p>
            <!-- Nom d'utilisateur pour connexion -->
            <p>Nom d'utilisateur: <strong><?= htmlspecialchars($_SESSION['user']['usernameUser']) ?></strong></p>
        </div>
    </div>

    <!--
        SECTION RÉDACTION AVIS - Création de nouvel avis
        Permet à l'utilisateur de rédiger un nouvel avis.
        Contient un bouton pour afficher/masquer le formulaire de création.
    -->
    <!-- Bouton pour déclencher l'affichage du formulaire -->
    <section class="avis-section">
        <h2>Rédiger un avis</h2>
        <button class="btn-rediger-avis" id="btnRedigerAvis">Créer un nouvel avis</button>

        <!--
            FORMULAIRE DE CRÉATION AVIS
            Formulaire caché par défaut (classe hidden).
            Envoie à ?route=user avec action create_avis.
            Contient 3 champs obligatoires: titre, note (1-5), contenu.
        -->
        <form id="formNewAvis" class="form-new-avis hidden" method="POST" action="?route=user">
            <h3>Créer un nouvel avis</h3>

            <!-- Identifiant de l'action pour le contrôleur -->
            <input type="hidden" name="action" value="create_avis">

            <!-- Champ titre -->
            <div class="form-group">
                <label for="titre">Titre de l'avis</label>
                <input
                    type="text"
                    id="titre"
                    name="titre"
                    placeholder="Ex: Excellent service, très satisfait!"
                    required />
            </div>

            <!--
                SYSTÈME DE NOTATION - 5 étoiles (1-5)
                Radio buttons pour sélectionner la note
                Options: 1=Très insatisfait, 2=Insatisfait, 3=Neutre, 4=Satisfait, 5=Très satisfait
            -->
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

            <!-- Champ texte pour le contenu détaillé de l'avis -->
            <div class="form-group">
                <label for="contenu">Contenu de l'avis</label>
                <textarea
                    id="contenu"
                    name="contenu"
                    placeholder="Décrivez votre expérience en détail..."
                    rows="6"
                    required></textarea>
            </div>

            <!-- Boutons action: Publier ou Annuler -->
            <div class="form-buttons">
                <button type="submit" class="btn-submit">Publier l'avis</button>
                <button type="button" class="btn-cancel" id="btnAnnuler">Annuler</button>
            </div>
        </form>
    </section>

    <!--
        SECTION MES AVIS - Liste des avis de l'utilisateur
        Affiche tous les avis rédigés par l'utilisateur.
        Affiche une note et les détails de chaque avis.
        Permet la suppression d'avis avec bouton en bas de chaque item.
        Message vide si l'utilisateur n'a pas rédigé d'avis.
    -->
    <!-- Liste des avis de l'utilisateur -->
    <section class="mes-avis-section">
        <h2>Mes avis</h2>

        <!-- Cas : pas d'avis rédigé -->
        <?php if (empty($avis)): ?>
            <p class="no-avis">Vous n'avez pas encore rédigé d'avis.</p>
        <!-- Cas : affichage de la liste des avis -->
        <?php else: ?>
            <div class="avis-list">
                <!-- Boucle sur chaque avis de l'utilisateur -->
                <?php foreach ($avis as $item): ?>
                    <article class="avis-item">
                        <!-- En-tête : titre + note en étoiles -->
                        <div class="avis-header">
                            <h3><?= htmlspecialchars($item['titre']) ?></h3>
                            <!-- Affichage de la note en étoiles pleines (★) et vides (☆) -->
                            <div class="avis-note">
                                <span class="note-stars"><?= str_repeat('★', $item['note']) ?><?= str_repeat('☆', 5 - $item['note']) ?></span>
                                <!-- Affichage numérique de la note -->
                                <span class="note-value"><?= htmlspecialchars($item['note']) ?>/5</span>
                            </div>
                        </div>
                        <!-- Contenu texte de l'avis -->
                        <p class="avis-content"><?= htmlspecialchars($item['contenu']) ?></p>
                        <!-- Pied de page : bouton de suppression -->
                        <div class="avis-footer">
                            <!-- Bouton de suppression avec ID de l'avis -->
                            <button class="btn-delete-avis" data-id="<?= $item['idAvis'] ?>">Supprimer</button>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>