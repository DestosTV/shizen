<!-- 
    ===================================================================
    PAGE SAISON - DÉTAIL D'UNE SAISON (AUTOMNE)
    ===================================================================
    Affiche la page détail d'une saison avec :
    - Titre, description générale, bouton retour
    - Image héroïque de la saison
    - Contenu textes détaillés (paragraphes + liste caractéristiques)
    - Vidéo immersive (formats multiples : mp4, webm, ogg)
    =================================================================== 
-->

<!-- SECTION INTRODUCTION - Titre + description saison -->
<div class="intro">
    <!-- Bouton retour à l'accueil -->
    <a href="?route=index" class="btn-retour-saison">← Retour à l'accueil</a>
    <!-- Titre de la saison -->
    <div class="titre">
        <h1>L'Automne au Japon</h1>
    </div>
    <!-- Description générale de la saison -->
    <div class="p-intro">
        <p>
            L'automne au Japon est une saison de lumière et de transformation.
            Découvrez comment cette période magique transforme les temples et le paysage.
        </p>
    </div>
</div>

<!-- CONTENU PRINCIPAL - Image, textes et vidéo -->
<div class="main-content">
    <section class="saison-section">
        <div class="saison-container">
            <!-- IMAGE HÉROÏQUE - Photo principale de la saison -->
            <div class="saison-image">
                <img src="public/img/index/festival1.jpg" alt="Automne au Japon" class="saison-hero-img" />
            </div>

            <!-- ARTICLE CONTENU - Textes détaillés de la saison -->
            <article class="saison-content">
                <h2>L'Automne : Saison de Transformation</h2>

                <!-- TEXTES DESCRIPTIFS - Paragraphes et infos saison -->
                <div class="saison-text">
                    <!-- Intro générale -->
                    <p>
                        L'automne au Japon est bien plus qu'une simple changement de saison. C'est une célébration de la beauté éphémère,
                        un moment où la nature se pare de ses plus magnifiques couleurs avant de se reposer pour l'hiver.
                    </p>

                    <!-- Description détaillée -->
                    <p>
                        Les collines se transforment en tableaux vivants, peintes en rouge, en or et en orange. Les érables japonais (momiji)
                        flamboyent sur les pentes des montagnes, tandis que les temples de pierre et de bois se fondent harmonieusement dans
                        cette nature flamboyante. Cette fusion entre architecture spirituelle et transformation naturelle crée une atmosphère
                        propice à la contemplation et à la méditation.
                    </p>

                    <!-- LISTE CARACTÉRISTIQUES - Points clés de la saison -->
                    <h3>Caractéristiques de l'automne</h3>
                    <ul class="saison-characteristics">
                        <li><strong>Les couleurs :</strong> Rouge, or et orange des feuilles d'érable</li>
                        <li><strong>La température :</strong> Douce et agréable, parfaite pour les randonnées</li>
                        <li><strong>L'atmosphère :</strong> Calme, sereine et propice à la réflexion</li>
                        <li><strong>Les temples :</strong> Spectaculaires avec les feuilles changeantes en arrière-plan</li>
                        <li><strong>Événements :</strong> Festivals des chrysanthèmes et célébrations de l'automne</li>
                    </ul>

                    <!-- Aspect bouddhiste -->
                    <p>
                        Pour les bouddhistes, l'automne représente l'impermanence (mujo en japonais), l'un des trois concepts fondamentaux
                        du bouddhisme. La fugacité des couleurs d'automne nous rappelle la nature transitoire de toute existence, invitant
                        à une plus grande appréciation du moment présent.
                    </p>

                    <!-- Conclusion / appel à visite -->
                    <p>
                        Visiter les temples du Japon en automne est une expérience inoubliable. Que vous flâniez dans les jardins de Kyoto,
                        que vous vous promeniez autour des lacs de montagne ou que vous assistiez aux festivals locaux, vous sentirez l'essence
                        véritable de la beauté japonaise.
                    </p>
                </div>
            </article>

            <!-- SECTION VIDÉO - Contenu vidéo immersif -->
            <div class="saison-video">
                <h2>Plongez dans l'atmosphère de l'automne</h2>
                <!-- Description vidéo (pour accessibilité) -->
                <p class="video-description" id="video-desc">
                    Découvrez une vidéo immersive montrant les paysages magnifiques de l'automne japonais,
                    les érables flamboyants et l'atmosphère sereine des temples en cette saison de transformation.
                </p>
                <!-- LECTEUR VIDÉO - Formats multiples (mp4, webm, ogg) pour compatibilité navigateurs -->
                <section class="video-section" aria-label="Lecteur vidéo de l'automne au Japon">
                    <video
                        controls
                        aria-describedby="video-desc"
                        title="Vidéo : Découvrez l'automne au Japon"
                        preload="metadata">
                        <!-- Format MP4 (support large) -->
                        <source src="public/video/automne.mp4" type="video/mp4">
                        <!-- Format WebM (moderne et open-source) -->
                        <source src="public/video/automne.webm" type="video/webm">
                        <!-- Format Ogg (fallback) -->
                        <source src="public/video/automne.ogg" type="video/ogg">
                        Votre navigateur ne supporte pas la lecture de vidéos. Veuillez utiliser un navigateur plus récent.
                    </video>
                </section>
            </div>
        </div>
    </section>
</div>