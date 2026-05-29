/*
    ============================================================
    CONTACT.JS - Gestion formulaire contact
    ============================================================
    Fonctionnalités :
    - Validation formulaire (conditions, email, téléphone)
    - Historique suggestions (localStorage)
    - Datalist autocomplete (nom, email, téléphone)
    - Animation focus/blur sur champs
    - Animation bouton submit
*/

document.addEventListener("DOMContentLoaded", function () {
  /* ========== INITIALISATION ET CONFIGURATION ========== */
  const storageKey = "shizen_contact_history";
  const contactForm = document.getElementById("contactForm");

  // Initialiser les suggestions au chargement
  loadSuggestions();

  // Validation du formulaire et enregistrement des données
  if (contactForm) {
    contactForm.addEventListener("submit", function (e) {
      // Vérifier les conditions
      const conditions = document.getElementById("conditions");
      if (!conditions.checked) {
        e.preventDefault();
        alert(
          "Vous devez accepter les conditions d'utilisation pour continuer."
        );
        return false;
      }

      // Vérifier l'email
      const email = document.getElementById("email");
      const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailRegex.test(email.value)) {
        e.preventDefault();
        alert("Veuillez entrer une adresse email valide.");
        return false;
      }

      // Vérifier le téléphone si rempli
      const telephone = document.getElementById("telephone");
      if (telephone.value.trim() !== "") {
        const phoneRegex = /^[\d\s+()-]+$/;
        if (!phoneRegex.test(telephone.value)) {
          e.preventDefault();
          alert("Veuillez entrer un numéro de téléphone valide.");
          return false;
        }
      }

      // Animation du bouton
      const submitButton = contactForm.querySelector(".submit-button");
      submitButton.textContent = "Envoi en cours...";
      submitButton.disabled = true;

      // Sauvegarder les données de contact
      saveContactData();
    });
  }

  // Animation des champs au focus
  const formInputs = document.querySelectorAll(
    ".form-group input, .form-group textarea, .form-group select"
  );
  formInputs.forEach((input) => {
    input.addEventListener("focus", function () {
      this.parentElement.classList.add("focused");
    });

    input.addEventListener("blur", function () {
      this.parentElement.classList.remove("focused");
    });
  });

  /* ========== GESTION HISTORIQUE SUGGESTIONS ========== */
  /**
   * Charger et afficher les suggestions depuis localStorage
   */
  function loadSuggestions() {
    const history = getContactHistory();

    // Remplir les datalist avec les suggestions
    populateDatalist("nomSuggestions", history.noms);
    populateDatalist("emailSuggestions", history.emails);
    populateDatalist("telephoneSuggestions", history.telephones);
  }

  /**
   * Peupler une datalist avec des suggestions
   */
  function populateDatalist(datalistId, suggestions) {
    const datalist = document.getElementById(datalistId);
    if (!datalist) return;

    // Vider la datalist
    datalist.innerHTML = "";

    // Ajouter les suggestions uniques
    const uniqueSuggestions = [...new Set(suggestions)].filter((s) => s);
    uniqueSuggestions.forEach((suggestion) => {
      const option = document.createElement("option");
      option.value = suggestion;
      datalist.appendChild(option);
    });
  }

  /**
   * Récupérer l'historique de contact depuis localStorage
   */
  function getContactHistory() {
    const stored = localStorage.getItem(storageKey);
    if (!stored) {
      return {
        noms: [],
        emails: [],
        telephones: [],
      };
    }

    try {
      return JSON.parse(stored);
    } catch (e) {
      console.error("Erreur lors de la lecture de l'historique:", e);
      return {
        noms: [],
        emails: [],
        telephones: [],
      };
    }
  }

  /**
   * Sauvegarder les données de contact dans localStorage
   */
  function saveContactData() {
    const nom = document.getElementById("nom")?.value?.trim();
    const email = document.getElementById("email")?.value?.trim();
    const telephone = document.getElementById("telephone")?.value?.trim();

    if (!nom || !email) return; // Seuls nom et email sont obligatoires

    const history = getContactHistory();

    // Ajouter les nouvelles données (max 10 derniers)
    if (nom && !history.noms.includes(nom)) {
      history.noms.unshift(nom);
      history.noms = history.noms.slice(0, 10);
    }

    if (email && !history.emails.includes(email)) {
      history.emails.unshift(email);
      history.emails = history.emails.slice(0, 10);
    }

    if (telephone && !history.telephones.includes(telephone)) {
      history.telephones.unshift(telephone);
      history.telephones = history.telephones.slice(0, 10);
    }

    // Sauvegarder dans localStorage
    try {
      localStorage.setItem(storageKey, JSON.stringify(history));
    } catch (e) {
      console.error("Erreur lors de la sauvegarde de l'historique:", e);
    }
  }
});
