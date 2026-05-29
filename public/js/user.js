/*
    ============================================================
    USER.JS - Gestion profil utilisateur et avis
    ============================================================
    Fonctionnalités :
    - Formulaire création nouvel avis avec show/hide
    - Suppression avis avec confirmation
    - Soumission formulaire caché (POST)
    - Scroll smooth vers formulaire au clic
*/

document.addEventListener("DOMContentLoaded", function () {
    /* ========== GESTION FORMULAIRE AVIS ========== */
    const btnRedigerAvis = document.getElementById("btnRedigerAvis");
    const formNewAvis = document.getElementById("formNewAvis");
    const btnAnnuler = document.getElementById("btnAnnuler");
    const buttonsDelete = document.querySelectorAll(".btn-delete-avis");

    // Afficher le formulaire de création d'avis
    if (btnRedigerAvis) {
        btnRedigerAvis.addEventListener("click", function () {
            formNewAvis.classList.remove("hidden");
            btnRedigerAvis.style.display = "none";
            formNewAvis.scrollIntoView({ behavior: "smooth", block: "start" });
        });
    }

    // Masquer le formulaire
    if (btnAnnuler) {
        btnAnnuler.addEventListener("click", function () {
            formNewAvis.classList.add("hidden");
            btnRedigerAvis.style.display = "block";
            formNewAvis.reset();
        });
    }

    /* ========== SUPPRESSION AVIS ========== */
    // Supprimer un avis
    buttonsDelete.forEach((button) => {
        button.addEventListener("click", function (e) {
            e.preventDefault();
            const idAvis = this.getAttribute("data-id");

            if (!confirm("Êtes-vous sûr de vouloir supprimer cet avis ?")) {
                return;
            }

            // Créer un formulaire caché pour soumettre
            const form = document.createElement("form");
            form.method = "POST";
            form.action = "?route=user";
            form.style.display = "none";

            const actionInput = document.createElement("input");
            actionInput.type = "hidden";
            actionInput.name = "action";
            actionInput.value = "delete_avis";
            form.appendChild(actionInput);

            const idInput = document.createElement("input");
            idInput.type = "hidden";
            idInput.name = "id_avis";
            idInput.value = idAvis;
            form.appendChild(idInput);

            document.body.appendChild(form);
            form.submit();
        });
    });
});
