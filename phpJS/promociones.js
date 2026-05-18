// =========================================================
// PROMOCIONES ADMIN - PAPATO GAMES
// =========================================================

document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("#formPromocion");

    const nombre = document.querySelector("#nombre");
    const descripcion = document.querySelector("#descripcion");
    const tipoDestino = document.querySelector("#tipo_destino");
    const clienteBox = document.querySelector("#clienteBox");
    const cliente = document.querySelector("#correo_cliente");
    const precioPromocional = document.querySelector("#precio_promocional");
    const fechaInicio = document.querySelector("#fecha_inicio");
    const fechaFin = document.querySelector("#fecha_fin");

    const previewPrecioNormal = document.querySelector("#previewPrecioNormal");
    const previewPrecioPromo = document.querySelector("#previewPrecioPromo");
    const previewAhorro = document.querySelector("#previewAhorro");

    const liveNombre = document.querySelector("#liveNombre");
    const liveDestino = document.querySelector("#liveDestino");
    const liveDescripcion = document.querySelector("#liveDescripcion");
    const livePrecio = document.querySelector("#livePrecio");
    const liveJuegos = document.querySelector("#liveJuegos");

    function mostrarError(id, mensaje) {
        const el = document.querySelector(id);
        if (el) el.textContent = mensaje;
    }

    function limpiarErrores() {
        mostrarError("#errorNombre", "");
        mostrarError("#errorDescripcion", "");
        mostrarError("#errorDestino", "");
        mostrarError("#errorCliente", "");
        mostrarError("#errorPrecio", "");
        mostrarError("#errorInicio", "");
        mostrarError("#errorFin", "");
        mostrarError("#errorJuegos", "");
    }

    function obtenerJuegosSeleccionados() {
        return Array.from(document.querySelectorAll("input[name='juegos[]']:checked"));
    }

    function calcularPrecioNormal() {
        const juegos = obtenerJuegosSeleccionados();

        return juegos.reduce((total, juego) => {
            return total + parseFloat(juego.dataset.precio || 0);
        }, 0);
    }

    function actualizarClienteBox() {
        if (!tipoDestino || !clienteBox) return;

        if (tipoDestino.value === "cliente") {
            clienteBox.style.display = "block";
        } else {
            clienteBox.style.display = "none";
            if (cliente) cliente.value = "";
        }
    }

    function actualizarPreview() {
        const precioNormal = calcularPrecioNormal();
        const precioPromo = parseFloat(precioPromocional?.value || 0);
        const ahorro = Math.max(0, precioNormal - precioPromo);

        if (previewPrecioNormal) previewPrecioNormal.textContent = `Bs. ${precioNormal.toFixed(2)}`;
        if (previewPrecioPromo) previewPrecioPromo.textContent = `Bs. ${precioPromo.toFixed(2)}`;
        if (previewAhorro) previewAhorro.textContent = `Bs. ${ahorro.toFixed(2)}`;

        if (liveNombre) liveNombre.textContent = nombre?.value.trim() || "Nueva promoción";
        if (liveDescripcion) liveDescripcion.textContent = descripcion?.value.trim() || "Aquí se mostrará la descripción de la promoción.";
        if (livePrecio) livePrecio.textContent = `Bs. ${precioPromo.toFixed(2)}`;

        if (liveDestino) {
            if (tipoDestino?.value === "cliente") {
                liveDestino.innerHTML = `<i class="bi bi-person-heart"></i> Cliente especial`;
            } else {
                liveDestino.innerHTML = `<i class="bi bi-people"></i> Para todos`;
            }
        }

        const juegos = obtenerJuegosSeleccionados();

        if (liveJuegos) {
            if (juegos.length === 0) {
                liveJuegos.innerHTML = "<li>Selecciona juegos para verlos aquí.</li>";
            } else {
                liveJuegos.innerHTML = juegos.map((juego) => {
                    const nombreJuego = juego.dataset.nombre || "Juego";
                    const precioJuego = parseFloat(juego.dataset.precio || 0);

                    return `<li>${nombreJuego} — Bs. ${precioJuego.toFixed(2)}</li>`;
                }).join("");
            }
        }
    }

    [nombre, descripcion, tipoDestino, cliente, precioPromocional, fechaInicio, fechaFin].forEach((campo) => {
        if (campo) {
            campo.addEventListener("input", actualizarPreview);
            campo.addEventListener("change", () => {
                actualizarClienteBox();
                actualizarPreview();
            });
        }
    });

    document.querySelectorAll("input[name='juegos[]']").forEach((check) => {
        check.addEventListener("change", actualizarPreview);
    });

    if (precioPromocional) {
        precioPromocional.addEventListener("input", () => {
            if (parseFloat(precioPromocional.value) < 0) {
                precioPromocional.value = 0;
            }
        });
    }

    if (form) {
        form.addEventListener("submit", (e) => {
            limpiarErrores();

            let valido = true;

            const nombreValor = nombre.value.trim();
            const descripcionValor = descripcion.value.trim();
            const precioValor = parseFloat(precioPromocional.value);
            const inicioValor = fechaInicio.value;
            const finValor = fechaFin.value;
            const juegos = obtenerJuegosSeleccionados();

            if (nombreValor === "") {
                mostrarError("#errorNombre", "El nombre de la promoción es obligatorio.");
                valido = false;
            } else if (nombreValor.length < 4 || nombreValor.length > 120) {
                mostrarError("#errorNombre", "El nombre debe tener entre 4 y 120 caracteres.");
                valido = false;
            }

            if (descripcionValor === "") {
                mostrarError("#errorDescripcion", "La descripción es obligatoria.");
                valido = false;
            } else if (descripcionValor.length < 10) {
                mostrarError("#errorDescripcion", "La descripción debe tener mínimo 10 caracteres.");
                valido = false;
            }

            if (tipoDestino.value === "cliente") {
                const correoCliente = cliente.value.trim();
                const regexCorreo = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                if (correoCliente === "") {
                    mostrarError("#errorCliente", "Escribe el correo del cliente especial.");
                    valido = false;
                } else if (!regexCorreo.test(correoCliente)) {
                    mostrarError("#errorCliente", "El correo del cliente no es válido.");
                    valido = false;
                }
            }

            if (isNaN(precioValor) || precioValor < 0) {
                mostrarError("#errorPrecio", "El precio promocional debe ser 0 o mayor.");
                valido = false;
            }

            if (!inicioValor) {
                mostrarError("#errorInicio", "Selecciona fecha y hora de inicio.");
                valido = false;
            }

            if (!finValor) {
                mostrarError("#errorFin", "Selecciona fecha y hora de fin.");
                valido = false;
            }

            if (inicioValor && finValor && new Date(finValor) <= new Date(inicioValor)) {
                mostrarError("#errorFin", "La fecha final debe ser mayor a la fecha de inicio.");
                valido = false;
            }

            if (juegos.length === 0) {
                mostrarError("#errorJuegos", "Selecciona al menos un juego.");
                valido = false;
            }

            if (!valido) {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: "smooth"
                });
            }
        });
    }

    document.querySelectorAll(".promo-state-form").forEach((formEstado) => {
        formEstado.addEventListener("submit", (e) => {
            const btn = formEstado.querySelector("button");
            const accion = btn ? btn.textContent.trim() : "cambiar estado";

            if (!confirm(`¿Seguro que deseas ${accion.toLowerCase()} esta promoción?`)) {
                e.preventDefault();
            }
        });
    });

    document.querySelectorAll(".promo-card").forEach((card, index) => {
        card.style.opacity = "0";
        card.style.transform = "translateY(16px)";

        setTimeout(() => {
            card.style.transition = "0.42s ease";
            card.style.opacity = "1";
            card.style.transform = "translateY(0)";
        }, index * 90);
    });

    // =====================================================
    // MODAL DE DETALLE DEL JUEGO
    // =====================================================
    const overlay = document.querySelector("#promoModalOverlay");
    const cerrarModal = document.querySelector("#cerrarPromoModal");

    document.querySelectorAll(".btn-ver-detalle-promo").forEach((btn) => {
        btn.addEventListener("click", () => {
            document.querySelector("#modalPromoImagen").src = btn.dataset.imagen || "";
            document.querySelector("#modalPromoNombre").textContent = btn.dataset.nombre || "Juego";
            document.querySelector("#modalPromoCategoria").textContent = btn.dataset.categoria || "Sin categoría";
            document.querySelector("#modalPromoPlataformas").textContent = btn.dataset.plataformas || "Sin plataforma";
            document.querySelector("#modalPromoStock").textContent = `Stock: ${btn.dataset.stock || 0}`;
            document.querySelector("#modalPromoPrecio").textContent = btn.dataset.precio || "Bs. 0.00";
            document.querySelector("#modalPromoDescripcion").textContent = btn.dataset.descripcion || "Sin descripción.";
            document.querySelector("#modalPromoDetalle").textContent = btn.dataset.detalle || "Sin detalle registrado.";

            overlay.classList.add("active");
        });
    });

    function cerrarDetallePromo() {
        overlay.classList.remove("active");
    }

    cerrarModal?.addEventListener("click", cerrarDetallePromo);

    overlay?.addEventListener("click", (e) => {
        if (e.target === overlay) {
            cerrarDetallePromo();
        }
    });

    document.addEventListener("keydown", (e) => {
        if (e.key === "Escape" && overlay?.classList.contains("active")) {
            cerrarDetallePromo();
        }
    });

    actualizarClienteBox();
    actualizarPreview();
});