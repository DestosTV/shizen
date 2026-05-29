document.addEventListener('DOMContentLoaded', function() {
  const hamburgerBtn = document.getElementById('hamburgerBtn');
  const mobileMenu = document.getElementById('mobileMenu');
  const mobileMenuOverlay = document.getElementById('mobileMenuOverlay');
  const closeMenuBtn = document.getElementById('closeMenuBtn');
  const mobileNavLinks = document.querySelectorAll('.mobile-navi a');

  // Ouvrir le menu
  hamburgerBtn.addEventListener('click', function() {
    hamburgerBtn.classList.add('active');
    mobileMenu.classList.add('active');
    mobileMenuOverlay.classList.add('active');
    document.body.style.overflow = 'hidden';
  });

  // Fermer le menu au clic sur le bouton fermer
  closeMenuBtn.addEventListener('click', function() {
    closeMenu();
  });

  // Fermer le menu au clic sur l'overlay
  mobileMenuOverlay.addEventListener('click', function() {
    closeMenu();
  });

  // Fermer le menu au clic sur un lien de navigation
  mobileNavLinks.forEach(link => {
    link.addEventListener('click', function() {
      closeMenu();
    });
  });

  // Fonction pour fermer le menu
  function closeMenu() {
    hamburgerBtn.classList.remove('active');
    mobileMenu.classList.remove('active');
    mobileMenuOverlay.classList.remove('active');
    document.body.style.overflow = 'auto';
  }

  // Gérer la touche Escape pour fermer le menu
  document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape' && mobileMenu.classList.contains('active')) {
      closeMenu();
    }
  });

  // Gérer les liens d'adresse avec détection mobile/desktop/OS
  const addressLinks = document.querySelectorAll('.address-link');
  
  function detectPlatform() {
    const ua = navigator.userAgent.toLowerCase();
    
    if (/iphone|ipad|ipod|macintosh/.test(ua)) {
      return 'ios';
    } else if (/android/.test(ua)) {
      return 'android';
    } else {
      return 'desktop';
    }
  }

  addressLinks.forEach(link => {
    link.addEventListener('click', function(e) {
      e.preventDefault();
      
      const lat = this.getAttribute('data-lat');
      const lon = this.getAttribute('data-lon');
      const address = this.getAttribute('data-address').replace(/\+/g, ' ');
      const platform = detectPlatform();
      
      switch(platform) {
        case 'ios':
          // Sur iOS : utiliser Apple Maps
          window.location.href = `maps://maps.apple.com/?address=${encodeURIComponent(address)}&ll=${lat},${lon}&z=15`;
          break;
        case 'android':
          // Sur Android : utiliser Google Maps via geo:
          window.location.href = `geo:${lat},${lon}?z=15&q=${encodeURIComponent(address)}`;
          break;
        default:
          // Sur desktop : ouvrir Google Maps dans un nouvel onglet
          window.open(`https://www.google.com/maps/search/${encodeURIComponent(address)}`, '_blank');
      }
    });
  });

  // Bouton "Retour en haut"
  const scrollTopBtn = document.getElementById('scrollTopBtn');
  
  if (scrollTopBtn) {
    // Afficher/masquer le bouton selon le défilement
    window.addEventListener('scroll', function() {
      if (window.scrollY > 300) {
        scrollTopBtn.style.display = 'block';
        // Délai minuscule pour permettre à CSS de voir le changement de display
        setTimeout(() => {
          scrollTopBtn.style.opacity = '1';
        }, 10);
      } else {
        scrollTopBtn.style.opacity = '0';
        // Masquer après la transition
        setTimeout(() => {
          if (window.scrollY <= 300) {
            scrollTopBtn.style.display = 'none';
          }
        }, 300);
      }
    });

    // Défiler vers le haut au clic
    scrollTopBtn.addEventListener('click', function() {
      window.scrollTo({
        top: 0,
        behavior: 'smooth'
      });
    });
  }
});
