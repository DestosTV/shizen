<!-- 
    ===================================================================
    PAGE LOGIN - CONNEXION À UN COMPTE
    ===================================================================
    Formulaire de connexion avec :
    - Champs : nom d'utilisateur/email + mot de passe
    - Gestion des messages flash (succès/erreur)
    - Lien mot de passe oublié et créer compte
    =================================================================== 
-->

<!-- CONTENEUR CONNEXION -->
<div class="connexion">
    <div class="contour">
        <h3>Accédez à votre compte</h3>
        
        <!-- MESSAGE SUCCÈS - Affichage après création de compte réussie -->
        <?php if (isset($_GET['success']) && $_GET['success'] == '1'): ?>
            <div class="flash-message" style="padding: 12px 16px; margin-bottom: 16px; background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; border-radius: 4px; text-align: center;">
                Compte créé avec succès ! Vous pouvez maintenant vous connecter.
            </div>
        <?php endif; ?>
        
        <!-- MESSAGE ERREUR - Affichage des erreurs de connexion -->
        <?php
        $errorMessage = '';
        if (isset($_GET['error']) && $_GET['error'] === 'invalid') {
            $errorMessage = "Votre nom d'utilisateur ou votre mot de passe est incorrect.";
        }
        ?>
        <?php if (!empty($errorMessage)): ?>
            <div class="flash-message" style="padding: 12px 16px; margin-bottom: 16px; background-color: #f8d7da; color: #721c24; border: 1px solid #f5c6cb; border-radius: 4px; text-align: center;">
                <?= htmlspecialchars($errorMessage) ?>
            </div>
        <?php endif; ?>
        
        <!-- FORMULAIRE CONNEXION - POST vers vallogin -->
        <form action="?route=vallogin" method="post" class="formulaire" role="form">
            <p class="obligatoire">Les champs sont obligatoires sauf avis contraire !</p>
            <div>
                <!-- Champ login (utilisateur ou email) -->
                <div class="entry">
                    <label for="login">Nom d'utilisateur ou email :</label>
                    <input class="txt" type="text" id="login" name="login" placeholder="Entrez votre nom d'utilisateur ou email" required aria-required="true" aria-label="Nom d'utilisateur ou email" autocomplete="username" />
                </div>
                <!-- Champ mot de passe -->
                <div class="entry">
                    <label for="password">Mot de passe :</label>
                    <input class="txt" type="password" id="password" name="password" placeholder="Entrez votre mot de passe" required aria-required="true" aria-label="Mot de passe" autocomplete="current-password" />
                </div>
            </div>
            <!-- Bouton submit -->
            <input class="validation" type="submit" value="Se connecter" aria-label="Se connecter à mon compte">
        </form>

        <!-- LIENS SUPPLÉMENTAIRES - Mot de passe oublié et création compte -->
        <div class="liens">
            <a class="lienmdp" href="#">Mot de passe oublié</a>
            <a class="lienpascompte" href="?route=register">Je n'ai pas de compte</a>
        </div>
    </div>
</div>