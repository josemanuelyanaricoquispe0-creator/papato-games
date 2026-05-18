// =========================================================
// STOCK ADMIN - PAPATO GAMES
// =========================================================

document.addEventListener("DOMContentLoaded", () => {
    const inputBuscar = document.querySelector("#buscarStock");
    const filtroStock = document.querySelector("#filtroStock");
    const items = Array.from(document.querySelectorAll(".stock-item"));
    const emptyFilter = document.querySelector("#emptyStockFilter");

    function normalizarTexto(texto) {
        return (texto || "")
            .toString()
            .toLowerCase()
            .normalize("NFD")
            .replace(/[\u0300-\u036f]/g, "")
            .trim();
    }

    function aplicarFiltros() {
        const busqueda = normalizarTexto(inputBuscar?.value || "");
        const stockFiltro = filtroStock?.value || "todos";

        let visibles = 0;

        items.forEach((item) => {
            const texto = normalizarTexto(`
                ${item.dataset.nombre}
                ${item.dataset.categoria}
                ${item.dataset.plataforma}
            `);

            const estadoStock = item.dataset.stockestado || "";

            const pasaBusqueda = busqueda === "" || texto.includes(busqueda);
            const pasaStock = stockFiltro === "todos" || estadoStock === stockFiltro;

            if (pasaBusqueda && pasaStock) {
                item.style.display = "";
                visibles++;
            } else {
                item.style.display = "none";
            }
        });

        if (emptyFilter) {
            if (visibles === 0 && items.length > 0) {
                emptyFilter.classList.remove("d-none");
            } else {
                emptyFilter.classList.add("d-none");
            }
        }
    }

    inputBuscar?.addEventListener("input", aplicarFiltros);
    filtroStock?.addEventListener("change", aplicarFiltros);

    // Animación de entrada
    items.forEach((item, index) => {
        item.style.opacity = "0";
        item.style.transform = "translateY(12px)";

        setTimeout(() => {
            item.style.transition = "0.35s ease";
            item.style.opacity = "1";
            item.style.transform = "translateY(0)";
        }, 60 * index);
    });

    // Validación stock manual
    document.querySelectorAll(".stock-manual-form").forEach((form) => {
        form.addEventListener("submit", (e) => {
            const input = form.querySelector(".input-stock-manual");
            const valor = parseInt(input.value);

            if (isNaN(valor) || valor < 0) {
                e.preventDefault();
                alert("El stock debe ser un número válido y no puede ser negativo.");
                input.focus();
                return;
            }

            const confirmar = confirm(`¿Actualizar stock a ${valor}?`);

            if (!confirmar) {
                e.preventDefault();
            }
        });
    });

    // Confirmación botones + y -
    document.querySelectorAll(".stock-mini-form").forEach((form) => {
        form.addEventListener("submit", (e) => {
            const accion = form.querySelector("input[name='accion_stock']")?.value;

            let texto = "actualizar el stock";

            if (accion === "sumar") texto = "aumentar el stock en 1";
            if (accion === "restar") texto = "reducir el stock en 1";

            const confirmar = confirm(`¿Seguro que deseas ${texto}?`);

            if (!confirmar) {
                e.preventDefault();
            }
        });
    });

    // Evitar negativos en inputs
    document.querySelectorAll(".input-stock-manual").forEach((input) => {
        input.addEventListener("input", () => {
            if (parseInt(input.value) < 0) {
                input.value = 0;
            }
        });
    });
});