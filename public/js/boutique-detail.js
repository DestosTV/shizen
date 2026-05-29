/*
    ============================================================
    BOUTIQUE-DETAIL.JS - Gestion quantité produit
    ============================================================
    Fonctionnalités :
    - Augmenter/diminuer quantité avec boutons +/-
    - Validation quantité (minimum 1)
    - Gestion en temps réel des modifications
*/

document.addEventListener("DOMContentLoaded", function () {
  /* ========== GESTION QUANTITÉ PRODUIT ========== */
  const quantityInput = document.getElementById("quantity");
  const btnMoins = document.getElementById("btn-moins");
  const btnPlus = document.getElementById("btn-plus");

  // Fonction pour valider et corriger la quantité
  function validateQuantity() {
    let value = parseInt(quantityInput.value);
    if (isNaN(value) || value < 1) {
      quantityInput.value = 1;
    } else {
      quantityInput.value = value;
    }
  }

  if (btnMoins) {
    btnMoins.addEventListener("click", function (e) {
      e.preventDefault();
      let currentQty = parseInt(quantityInput.value);
      if (currentQty > 1) {
        quantityInput.value = currentQty - 1;
      }
    });
  }

  if (btnPlus) {
    btnPlus.addEventListener("click", function (e) {
      e.preventDefault();
      let currentQty = parseInt(quantityInput.value);
      quantityInput.value = currentQty + 1;
    });
  }

  // Valider le champ à chaque modification
  if (quantityInput) {
    quantityInput.addEventListener("change", validateQuantity);
    quantityInput.addEventListener("blur", validateQuantity);
    quantityInput.addEventListener("input", function () {
      // Accepter les changements en temps réel
      if (this.value && parseInt(this.value) < 1) {
        this.value = 1;
      }
    });
  }
});
