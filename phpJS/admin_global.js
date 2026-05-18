// =========================================================
// PAPATO GAMES ADMIN - JS GLOBAL
// Este archivo se usa en todas las páginas del panel admin
// =========================================================

document.addEventListener("DOMContentLoaded", () => {
    console.log("Panel administrativo Papato Games cargado.");

    const currentPath = window.location.pathname.split("/").pop();

    document.querySelectorAll(".admin-menu a").forEach((link) => {
        const href = link.getAttribute("href");

        if (!href || href === "#") return;

        if (href === currentPath) {
            link.classList.add("active");
        }
    });
});