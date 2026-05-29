/*
    ============================================================
    FAQ.JS - Gestion accordéon FAQ
    ============================================================
    Fonctionnalités :
    - Accordéon simple (une question ouverte à la fois)
    - Toggle état question/réponse au clic
    - Fermeture automatique des autres éléments
    - Classes active pour animation CSS
*/

document.addEventListener("DOMContentLoaded", function () {
  /* ========== ACCORDÉON FAQ ========== */
  const faqItems = document.querySelectorAll(".faq-item");

  faqItems.forEach((item) => {
    const question = item.querySelector(".faq-question");
    const answer = item.querySelector(".faq-answer");

    question.addEventListener("click", function () {
      // Close all other items
      faqItems.forEach((otherItem) => {
        if (otherItem !== item) {
          const otherQuestion = otherItem.querySelector(".faq-question");
          const otherAnswer = otherItem.querySelector(".faq-answer");
          otherQuestion.classList.remove("active");
          otherAnswer.classList.remove("active");
        }
      });

      // Toggle current item
      question.classList.toggle("active");
      answer.classList.toggle("active");
    });
  });
});
