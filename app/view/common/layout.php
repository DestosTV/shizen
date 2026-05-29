<?php 
/*
    Layout composé d'un header, d'une partie centrale (contenu) et d'un footer
*/

// Affichage du header
include 'app/view/common/header.php';

//Affichage de la vue
echo $content;

// Bouton "Retour en haut"
?>
<style>
  @keyframes slideInUp {
    from {
      transform: translateY(50px);
      opacity: 0;
    }
    to {
      transform: translateY(0);
      opacity: 1;
    }
  }

  #scrollTopBtn {
    animation: slideInUp 0.3s ease-out;
  }

  #scrollTopBtn:hover {
    transform: scale(1.1);
  }
</style>
<button id="scrollTopBtn" style="display: none; position: fixed; bottom: 30px; right: 30px; padding: 15px 24px; background-color: #ff9500; color: white; border: none; border-radius: 25px; font-size: 16px; font-weight: 600; cursor: pointer; z-index: 999; opacity: 0; transition: opacity 0.3s ease-in-out, transform 0.2s ease-out; font-family: 'Raleway', sans-serif;">Haut de page</button>

<?php
//Affichage du footer
include 'app/view/common/footer.php';
?>