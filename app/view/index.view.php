<!-- 
    ===================================================================
    PAGE ACCUEIL (INDEX) - PAGE D'ACCUEIL PRINCIPALE
    ===================================================================
    Page d'accueil complète avec :
    - Section intro : titre + description générale
    - Top 3 temples avec images et descriptions
    - Section festival du moment (Hanami Matsuri)
    - CTA boutique (guides)
    - Section saison actuelle (automne)
    =================================================================== 
-->

<!-- SECTION INTRODUCTION - Titre + description générale -->
<div class="intro">
  <div class="titre-image">
    <!-- Titre principal de la page d'accueil -->
    <div class="titre">
      <h1>Le Japon, entre sanctuaires et saisons.</h1>
    </div>
  </div>
  <!-- Description générale de Shizen -->
  <div class="p-intro">
    <p>
      Sur Shizen, explorez les temples et paysages du japon au fil des
      saisons. Découvrez comment la nature
      transforme les sanctuaires, du
      blanc hivernal aux fleurs de cerisier, des érables d'automne au soleil
      d'été.
      Un regard simple et authentique sur le Japon, entre culture,
      spiritualité et beauté naturelle.
    </p>
  </div>
</div>

<!-- CONTENU PRINCIPAL - 3 sections majeures -->
<div class="main-content">
  <!-- PREMIÈRE PARTIE - Top 3 temples + Festival -->
  <div class="first-part">
    <!-- SECTION TOP 3 TEMPLES -->
    <section class="classement1">
      <div class="classement2">
        <h2>Classement des meilleurs temples</h2>
        <!-- GRILLE 3 TEMPLES - Cards avec images et descriptions -->
        <div class="container-article-temple">
          <!-- TEMPLE 1 - Eikandō avec description complète -->
          <article class="article-temple art1">
            <a href="?route=fiche&nom=Eikandō" class="temple-link">
              <div class="art-containt">
                <h3>1 - Eikandō</h3>
                <img src="public/img/index/temple1.jpg" alt="Photo de Eikandō" class="art-img1" />
                <p class="description description-temple">
                  Niché dans les collines de Kyoto, Eikandō est célèbre pour ses
                  érables rouges flamboyants et son atmosphère paisible. Son jardin,
                  son étang et la statue d'Amida au regard tourné font de ce lieu un
                  incontournable de l'automne japonais.
                </p>
              </div>
            </a>
          </article>
          <!-- TEMPLE 2 - Kiyomizu-dera avec image uniquement -->
          <article class="article-temple art2">
            <a href="?route=fiche&nom=Kiyomizu-dera" class="temple-link">
              <div class="art-containt">
                <h3>2 - Kiyomizu-dera</h3>
                <img src="public/img/index/temple2.jpg" alt="Photo de Kiyomizu-dera" class="art-img2" />
              </div>
            </a>
          </article>
          <!-- TEMPLE 3 - Tenryū-ji avec image uniquement -->
          <article class="article-temple art3">
            <a href="?route=fiche&nom=Tenryū-ji" class="temple-link">
              <div class="art-containt">
                <h3>3 - Tenryū-ji</h3>
                <img src="public/img/index/temple3.jpeg" alt="Photo de Tenryū-ji" class="art-img3" />
              </div>
            </a>
          </article>
        </div>
      </div>
    </section>
    
    <!-- SECTION FESTIVAL DU MOMENT -->
    <section class="festival">
      <h2>Festival du moment</h2>
      <!-- LAYOUT : Image gauche + infos droite -->
      <div class="festival-grid">
        <!-- Partie gauche : image 1 + infos festival -->
        <div class="festival-left">
          <!-- Image principale du festival -->
          <img src="public/img/index/festival1.jpg" alt="Photo Hanami Matsuri 1" id="fest-img1" />
          <!-- Titre festival dynamique (modifié par JS) -->
          <h3 id="titre-festival">Festival de Hanami Matsuri</h3>
          <!-- Lieu du festival -->
          <h4 id="fest-lieu">Lieu : Parc de Maruyama, Kyoto</h4>
          <!-- Description du festival -->
          <p class="description">
            Chaque printemps, le Hanami Matsuri célèbre la floraison des
            cerisiers, symbole éphémère de la beauté et du renouveau. Les
            visiteurs se rassemblent sous les sakura pour pique-niquer, admirer
            les fleurs et profiter des illuminations nocturnes du parc. À Kyoto,
            le Mayurama Kōen devient alors un lieu magique, mêlant tradition,
            convivialité et contemplation.
          </p>
          <!-- Date du festival -->
          <h4 id="fest-date">Date : Fin mars à Début avril</h4>
        </div>
        <!-- Partie droite : image 2 (galerie) -->
        <div class="festival-right">
          <!-- Deuxième image du festival -->
          <img src="public/img/index/festival2.jpg" alt="Photo Hanami Matsuri 2" id="fest-img2" />
        </div>
      </div>
    </section>
  </div>
  
  <!-- DEUXIÈME PARTIE - CTA Boutique -->
  <div class="second-part">
    <!-- Bouton CTA - Lien vers boutique guides -->
    <a href="?route=boutique&categorie=guide">
      <button>Achetez nos guides des meilleurs temples à visiter !</button>
    </a>
  </div>
  
  <!-- TROISIÈME PARTIE - Saison actuelle (automne) -->
  <div class="third-part">
    <!-- Lien + section vers page saison -->
    <a href="?route=saison&nom=automne" class="saison-link">
      <h2>Découvrez la saison actuelle</h2>
      <!-- Article saison avec figure et description -->
      <article class="article-saison">
        <figure>
          <!-- Photo de la saison -->
          <div class="photo-saison">
            <!-- Titre saison actuelle (modifié par JS selon saison) -->
            <h2 id="saison-actuelle">L'automne</h2>
          </div>
          <!-- Légende image -->
          <figcaption>Photographie du Parc Pagodes à Kyoto, Japon</figcaption>
        </figure>
        <!-- Description saison -->
        <p>
          L'automne au Japon est une saison de lumière et de transformation.
          Les collines se parent de rouge, d'or et d'orange, offrant un
          spectacle aussi éphémère que saisissant. Les temples se fondent dans
          la nature flamboyante, invitant à la contemplation et à la sénérité.
          C'est le moment idéal pour ressentir la beauté calme du temps qui
          passe.
        </p>
      </article>
    </a>
  </div>
</div>