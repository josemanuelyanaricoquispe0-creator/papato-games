// =========================================================
// RANKING CLIENTES - PAPATO GAMES
// =========================================================

document.addEventListener("DOMContentLoaded", () => {
    const cards = document.querySelectorAll(".ranking-card");

    cards.forEach((card, index) => {
        card.style.opacity = "0";
        card.style.transform = "translateY(18px)";

        setTimeout(() => {
            card.style.transition = "0.45s ease";
            card.style.opacity = "1";
            card.style.transform = "translateY(0)";
        }, index * 100);
    });
});