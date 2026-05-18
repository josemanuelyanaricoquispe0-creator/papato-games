// =========================================================
// HISTORIAL DE COMPRAS CLIENTE - PAPATO GAMES
// =========================================================

document.addEventListener("DOMContentLoaded", () => {
    const fechaFiltro = document.querySelector("#fechaFiltro");
    const customDates = document.querySelectorAll(".custom-date-box");
    const cards = document.querySelectorAll(".purchase-card");

    function controlarFechasPersonalizadas() {
        const mostrar = fechaFiltro?.value === "personalizado";

        customDates.forEach((box) => {
            box.style.display = mostrar ? "block" : "none";
        });
    }

    fechaFiltro?.addEventListener("change", controlarFechasPersonalizadas);
    controlarFechasPersonalizadas();

    cards.forEach((card, index) => {
        card.style.opacity = "0";
        card.style.transform = "translateY(18px)";

        setTimeout(() => {
            card.style.transition = "0.45s ease";
            card.style.opacity = "1";
            card.style.transform = "translateY(0)";
        }, index * 90);
    });
});