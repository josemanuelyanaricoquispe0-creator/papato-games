// =========================================================
// ADMIN JUEGOS - PAPATO GAMES
// =========================================================

document.addEventListener("DOMContentLoaded", () => {
    const inputBuscar = document.querySelector("#buscarJuegoAdmin");
    const filtroEstado = document.querySelector("#filtroEstadoAdmin");
    const filtroStock = document.querySelector("#filtroStockAdmin");
    const cards = Array.from(document.querySelectorAll(".admin-game-card"));
    const emptyFilter = document.querySelector("#emptyFilterGames");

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
        const estado = filtroEstado?.value || "todos";
        const stock = filtroStock?.value || "todos";

        let visibles = 0;

        cards.forEach((card) => {
            const texto = normalizarTexto(`
                ${card.dataset.nombre}
                ${card.dataset.categoria}
                ${card.dataset.plataforma}
            `);

            const estadoCard = card.dataset.estado || "";
            const stockCard = card.dataset.stockestado || "";

            const pasaBusqueda = busqueda === "" || texto.includes(busqueda);
            const pasaEstado = estado === "todos" || estadoCard === estado;
            const pasaStock = stock === "todos" || stockCard === stock;

            if (pasaBusqueda && pasaEstado && pasaStock) {
                card.style.display = "";
                visibles++;
            } else {
                card.style.display = "none";
            }
        });

        if (emptyFilter) {
            if (visibles === 0 && cards.length > 0) {
                emptyFilter.classList.remove("d-none");
            } else {
                emptyFilter.classList.add("d-none");
            }
        }
    }

    inputBuscar?.addEventListener("input", aplicarFiltros);
    filtroEstado?.addEventListener("change", aplicarFiltros);
    filtroStock?.addEventListener("change", aplicarFiltros);

    // Animación de entrada
    cards.forEach((card, index) => {
        card.style.opacity = "0";
        card.style.transform = "translateY(18px)";

        setTimeout(() => {
            card.style.transition = "0.42s ease";
            card.style.opacity = "1";
            card.style.transform = "translateY(0)";
        }, 60 * index);
    });

    // Confirmación activar/desactivar
    document.querySelectorAll(".form-estado-juego").forEach((form) => {
        form.addEventListener("submit", (e) => {
            const btn = form.querySelector("button");
            const accion = btn ? btn.textContent.trim() : "cambiar estado";

            const confirmar = confirm(`¿Seguro que deseas ${accion.toLowerCase()} este juego?`);

            if (!confirmar) {
                e.preventDefault();
            }
        });
    });

    // Modal detalle
    const modalDetalle = document.querySelector("#modalDetalleJuego");

    if (modalDetalle) {
        modalDetalle.addEventListener("show.bs.modal", (event) => {
            const button = event.relatedTarget;
            if (!button) return;

            const nombre = button.dataset.nombre || "Juego";
            const precio = button.dataset.precio || "Bs. 0.00";
            const categoria = button.dataset.categoria || "Sin categoría";
            const plataforma = button.dataset.plataforma || "Sin plataforma";
            const stock = button.dataset.stock || "0";
            const vendidos = button.dataset.vendidos || "0";
            const estado = button.dataset.estado || "sin estado";
            const descripcion = button.dataset.descripcion || "Sin descripción.";
            const detalle = button.dataset.detalle || "Sin detalles importantes.";
            const imagen = button.dataset.imagen || "";
            const fecha = button.dataset.fecha || "Sin fecha";

            document.querySelector("#modalNombreJuego").textContent = nombre;
            document.querySelector("#modalPrecioJuego").textContent = precio;
            document.querySelector("#modalCategoriaJuego").textContent = categoria;
            document.querySelector("#modalPlataformaJuego").textContent = plataforma;
            document.querySelector("#modalEstadoJuego").textContent = estado;
            document.querySelector("#modalStockJuego").textContent = stock;
            document.querySelector("#modalVendidosJuego").textContent = vendidos;
            document.querySelector("#modalFechaJuego").textContent = fecha;
            document.querySelector("#modalDescripcionJuego").textContent = descripcion;
            document.querySelector("#modalDetalleTextoJuego").textContent = detalle;

            const img = document.querySelector("#modalImagenJuego");
            img.src = imagen;
            img.alt = nombre;
        });
    }
});