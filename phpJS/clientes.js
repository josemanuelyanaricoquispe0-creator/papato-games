// =========================================================
// CLIENTES ADMIN - PAPATO GAMES
// =========================================================

document.addEventListener("DOMContentLoaded", () => {
    const inputBuscar = document.querySelector("#buscarCliente");
    const filtroCliente = document.querySelector("#filtroCliente");
    const cards = Array.from(document.querySelectorAll(".cliente-card"));
    const empty = document.querySelector("#emptyClientes");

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
        const filtro = filtroCliente?.value || "todos";

        let visibles = 0;

        cards.forEach((card) => {
            const texto = normalizarTexto(`${card.dataset.nombre} ${card.dataset.correo}`);
            const tipo = card.dataset.tipo || "";

            const pasaBusqueda = busqueda === "" || texto.includes(busqueda);
            const pasaFiltro = filtro === "todos" || tipo.includes(filtro);

            if (pasaBusqueda && pasaFiltro) {
                card.style.display = "";
                visibles++;
            } else {
                card.style.display = "none";
            }
        });

        if (empty) {
            empty.classList.toggle("d-none", visibles !== 0 || cards.length === 0);
        }
    }

    inputBuscar?.addEventListener("input", aplicarFiltros);
    filtroCliente?.addEventListener("change", aplicarFiltros);

    cards.forEach((card, index) => {
        card.style.opacity = "0";
        card.style.transform = "translateY(16px)";

        setTimeout(() => {
            card.style.transition = "0.42s ease";
            card.style.opacity = "1";
            card.style.transform = "translateY(0)";
        }, index * 90);
    });

    const overlay = document.querySelector("#clienteModalOverlay");
    const cerrar = document.querySelector("#cerrarClienteModal");
    const modalNombre = document.querySelector("#modalClienteNombre");
    const modalBody = document.querySelector("#modalClienteBody");

    document.querySelectorAll(".btn-ver-cliente").forEach((btn) => {
        btn.addEventListener("click", () => {
            const idCliente = btn.dataset.cliente;
            const nombre = btn.dataset.nombre || "Cliente";
            const detalle = document.querySelector(`#detalleCliente${idCliente}`);

            modalNombre.textContent = nombre;
            modalBody.innerHTML = detalle ? detalle.innerHTML : "<p>Sin detalle disponible.</p>";

            overlay.classList.add("active");
        });
    });

    function cerrarModal() {
        overlay.classList.remove("active");
    }

    cerrar?.addEventListener("click", cerrarModal);

    overlay?.addEventListener("click", (e) => {
        if (e.target === overlay) {
            cerrarModal();
        }
    });

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && overlay?.classList.contains("active")) {
            cerrarModal();
        }
    });
});