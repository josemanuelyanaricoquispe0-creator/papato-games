// =========================================================
// VENTAS ADMIN - PAPATO GAMES
// =========================================================

document.addEventListener("DOMContentLoaded", () => {
    const cards = document.querySelectorAll(".venta-card");

    cards.forEach((card, index) => {
        card.style.opacity = "0";
        card.style.transform = "translateY(16px)";

        setTimeout(() => {
            card.style.transition = "0.42s ease";
            card.style.opacity = "1";
            card.style.transform = "translateY(0)";
        }, index * 90);
    });

    document.querySelectorAll(".form-venta-accion").forEach((form) => {
        form.addEventListener("submit", (e) => {
            const accion = form.querySelector("input[name='accion_venta']")?.value;

            let mensaje = "¿Seguro que deseas realizar esta acción?";

            if (accion === "concluir") {
                mensaje = "¿Confirmas que el cliente ya pagó? Se concluirá la venta y se descontará el stock.";
            }

            if (accion === "cancelar") {
                mensaje = "¿Seguro que deseas cancelar esta venta pendiente?";
            }

            if (!confirm(mensaje)) {
                e.preventDefault();
            }
        });
    });
});