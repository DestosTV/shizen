<!-- 
    ===================================================================
    PAGE REGISTER - CRÉATION DE COMPTE
    ===================================================================
    Formulaire d'inscription avec :
    - Champs : prénom, nom, username, email, mot de passe (x2)
    - Validation et gestion des erreurs (8 cas d'erreur possibles)
    - Autocomplete HTML5 pour meilleure UX
    - Conservation des valeurs en cas d'erreur
    =================================================================== 
-->

<!-- CONTENEUR INSCRIPTION -->
<div class="connexion">
    <div class="contour">
        <h3>Créer un compte</h3>
        
        <!-- GESTION DES ERREURS - 8 cas d'erreur possible -->
        <?php
        $errorMessage = '';
        if (isset($_GET['error'])) {
            switch ($_GET['error']) {
                case 'empty':
                    $errorMessage = "Veuillez remplir tous les champs.";
                    break;
                case 'invalid_email':
                    $errorMessage = "L'adresse email n'est pas valide.";
                    break;
                case 'password_mismatch':
                    $errorMessage = "Les mots de passe ne correspondent pas.";
                    break;
                case 'password_short':
                    $errorMessage = "Le mot de passe doit contenir au moins 6 caractères.";
                    break;
                case 'username_exists':
                    $errorMessage = "Ce nom d'utilisateur existe déjà.";
                    break;
                case 'email_exists':
                    $errorMessage = "Cette adresse email est déjà utilisée.";
                    break;
                case 'insert_failed':
                    $errorMessage = "Erreur lors de la création du compte. Veuillez réessayer.";
                    break;
            }
        }
        ?>
        
        <!-- MESSAGE ERREUR - Affichage centré avec styling -->
        <?php if (!empty($errorMessage)): ?>
            <div class="flash-message" style="padding: 12px 16px; margin-bottom: 16px; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 4px; text-align: center;">
                <?= htmlspecialchars($errorMessage) ?>
            </div>
        <?php endif; ?>
        
        <!-- FORMULAIRE INSCRIPTION - POST vers valregister -->
        <form action="?route=valregister" method="post" class="formulaire" autocomplete="on" role="form" novalidate>
            <p class="obligatoire">Les champs sont obligatoires sauf avis contraire !</p>
            <div>
                <!-- Champ prénom -->
                <div class="entry">
                    <label for="prenom">Prénom :</label>
                    <input class="txt" type="text" id="prenom" name="prenom" placeholder="Ex: Jean" autocomplete="given-name" required aria-required="true" aria-label="Prénom" value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>">
                </div>
                <!-- Champ nom -->
                <div class="entry">
                    <label for="nom">Nom :</label>
                    <input class="txt" type="text" id="nom" name="nom" placeholder="Ex: Dupont" autocomplete="family-name" required aria-required="true" aria-label="Nom" value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
                </div>
                <!-- Champ username (login) -->
                <div class="entry">
                    <label for="login">Nom d'utilisateur :</label>
                    <input class="txt" type="text" id="login" name="login" placeholder="Ex: jean_dupont" autocomplete="username" required aria-required="true" aria-label="Nom d'utilisateur" value="<?= htmlspecialchars($_POST['login'] ?? '') ?>">
                </div>
                <!-- Champ email -->
                <div class="entry">
                    <label for="email">Adresse e-mail :</label>
                    <input class="txt" type="email" id="email" name="email" placeholder="Ex: jean.dupont@email.com" autocomplete="email" required aria-required="true" aria-label="Adresse email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>
                <!-- Champ mot de passe -->
                <div class="entry">
                    <label for="password">Mot de passe :</label>
                    <input class="txt" type="password" id="password" name="password" placeholder="Entrez un mot de passe sécurisé" autocomplete="new-password" required aria-required="true" aria-label="Mot de passe (minimum 6 caractères)" minlength="6">
                </div>
                <!-- Champ confirmation mot de passe -->
                <div class="entry">
                    <label for="confirm_password">Confirmer le mot de passe :</label>
                    <input class="txt" type="password" id="confirm_password" name="confirm_password" placeholder="Confirmez votre mot de passe" autocomplete="new-password" required aria-required="true" aria-label="Confirmation mot de passe" minlength="6">
                </div>
            </div>
            <!-- Bouton submit -->
            <input class="validation" type="submit" value="Créer un compte" aria-label="Créer un nouveau compte">
        </form>
        
        <!-- LIEN RETOUR - Pour les utilisateurs ayant déjà un compte -->
        <div class="link">
            <span>Déjà un compte ?</span> <a class="link-login" href="?route=login">Se connecter</a>
        </div>
    </div>
</div>