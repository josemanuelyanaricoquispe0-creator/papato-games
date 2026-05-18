// =========================================================
// DASHBOARD ADMIN - PAPATO GAMES
// =========================================================

document.addEventListener("DOMContentLoaded", () => {
    const statCards = document.querySelectorAll(".dash-stat-card");

    statCards.forEach((card, index) => {
        card.style.opacity = "0";
        card.style.transform = "translateY(14px)";

        setTimeout(() => {
            card.style.transition = "0.45s ease";
            card.style.opacity = "1";
            card.style.transform = "translateY(0)";
        }, 80 * index);
    });

    const stockAlerts = document.querySelectorAll(".stock-alert-item");

    stockAlerts.forEach((item, index) => {
        item.style.opacity = "0";
        item.style.transform = "translateX(-12px)";

        setTimeout(() => {
            item.style.transition = "0.35s ease";
            item.style.opacity = "1";
            item.style.transform = "translateX(0)";
        }, 100 * index);
    });
});