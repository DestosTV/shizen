<!--
    ============================================================
    FOOTER - Pied de page avec navigation et contenu partagé
    ============================================================
    Contient : infolettre, menus de navigation, coordonnées,
    réseaux sociaux, copyright, et bouton retour en haut.
-->
</main>
<footer>
  <!--
    LOGO FOOTER - Lien vers accueil depuis le pied de page
  -->
  <div class="logo-footer">
    <a href="?route=index">
      <h6 class="logo">Shizen</h6>
    </a>
  </div>
  
  <!--
    SECTION PRINCIPALE FOOTER - Ensemble du contenu du pied de page
  -->
  <section class="footer-section">
    <!--
        INFOLETTRE - Formulaire d'abonnement pour recevoir actualités
        Email stocké ou utilisé pour newsletter/communications
    -->
    <div class="infolettre-principale">
      <h3>Restez informé de nos nouveautés !</h3>
      <p>Inscrivez-vous à notre infolettre pour recevoir nos dernières actualités et offres exclusives.</p>
      <form action="#" class="form-infolettre-principale">
        <input type="email" placeholder="Votre adresse email" id="mail-principal" required>
        <button type="submit" aria-label="Je m'abonne à l'infolettre">S'abonner</button>
      </form>
    </div>
    
    <!--
        NAVIGATION FOOTER - 3 colonnes : Menus, Légal, Coordonnées
    -->
    <div class="nav-footer">
      <!-- Colonne 1 : Menus principaux -->
      <div class="menus">
        <h3>Menus</h3>
        <ul>
          <li><a href="?route=temples" <?= ($_GET['route'] ?? 'index') === 'temples' ? 'class="nav-active"' : '' ?>>Temples</a></li>
          <li><a href="?route=actualites" <?= ($_GET['route'] ?? 'index') === 'actualites' ? 'class="nav-active"' : '' ?>>Actualités</a></li>
          <li><a href="?route=boutique" <?= ($_GET['route'] ?? 'index') === 'boutique' ? 'class="nav-active"' : '' ?>>Boutique</a></li>
          <li><a href="?route=avis" <?= ($_GET['route'] ?? 'index') === 'avis' ? 'class="nav-active"' : '' ?>>Avis</a></li>
        </ul>
      </div>
      
      <!-- Colonne 2 : Pages légales -->
      <div class="Légal">
        <h3>Légal</h3>
        <ul>
          <li><a href="?route=mentions" <?= ($_GET['route'] ?? 'index') === 'mentions' ? 'class="nav-active"' : '' ?>>Mentions légales</a></li>
          <li><a href="?route=confidentialite" <?= ($_GET['route'] ?? 'index') === 'confidentialite' ? 'class="nav-active"' : '' ?>>Politique de<br>confidentialité</a></li>
          <li><a href="?route=faq" <?= ($_GET['route'] ?? 'index') === 'faq' ? 'class="nav-active"' : '' ?>>FAQ</a></li>
        </ul>
      </div>
      
      <!-- Colonne 3 : Coordonnées entreprise -->
      <div class="coordonnees">
        <h3>Coordonnées</h3>
        <ul>
          <li>Shizen Voyage</li>
          <!-- Lien adresse avec géolocalisation détection OS -->
          <li><a href="#" class="address-link" data-address="2505+Rue+Saint-Hubert,+Jonqui%C3%A8re,+QC+G7X+5M5" data-lat="48.4331" data-lon="-71.2493">2505 Rue Saint-Hubert<br>QC G7X 5M5 Jonquière</a></li>
          <li>Tél : <a href="tel:+14183852845">(418) 385-2845</a></li>
          <li>Mail : <a href="mailto:contact@shizen.ca">contact@shizen.ca</a></li>
        </ul>
      </div>
    </div>
    
    <!--
        RÉSEAUX SOCIAUX - Icônes vers les pages sociales de Shizen
        Facebook, Instagram, TikTok, Messenger
    -->
    <div class="reseaux">
      <ul>
        <li><a href="https://www.facebook.com"><img src="public/img/picto/facebook.png" alt="Facebook"></a></li>
        <li><a href="https://www.instagram.com"><img src="public/img/picto/instagram.png" alt="Instagram"></a></li>
        <li><a href="https://www.tiktok.com"><img src="public/img/picto/tiktok.png" alt="TikTok"></a></li>
        <li><a href="https://www.messenger.com"><img src="public/img/picto/messenger.png" alt="Messenger"></a></li>
      </ul>
    </div>
    
    <!--
        COPYRIGHT - Notice droits d'auteur
    -->
    <div class="copyright">
      <p>© 2025 Shizen. Tous droits réservés.</p>
    </div>
  </section>
  
  <!-- Espaceur vide pour layout -->
  <div class="vide">
  </div>
</footer>

<!--
    SCRIPTS EXTERNES - Fichiers JavaScript globaux et spécifiques
-->
<script src="public/js/common.js"></script>

<?php if (isset($js)): ?>
  <script src="public/js/<?= $js ?>"></script>
<?php endif ?>

</body>

</html>