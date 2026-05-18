// =========================================================
// AGREGAR JUEGO - PAPATO GAMES ADMIN
// =========================================================

document.addEventListener("DOMContentLoaded", () => {
    const form = document.querySelector("#formAgregarJuego");

    const nombre = document.querySelector("#nombre");
    const categoria = document.querySelector("#id_categoria");
    const estado = document.querySelector("#estado");
    const precio = document.querySelector("#precio");
    const stock = document.querySelector("#stock");
    const descripcion = document.querySelector("#descripcion");
    const detalle = document.querySelector("#detalle");
    const imagen = document.querySelector("#imagen");
    const nombreArchivo = document.querySelector("#nombreArchivo");

    const previewImagen = document.querySelector("#previewImagen");
    const previewEstado = document.querySelector("#previewEstado");
    const previewNombre = document.querySelector("#previewNombre");
    const previewCategoria = document.querySelector("#previewCategoria");
    const previewPlataformas = document.querySelector("#previewPlataformas");
    const previewPrecio = document.querySelector("#previewPrecio");
    const previewStock = document.querySelector("#previewStock");
    const previewDescripcion = document.querySelector("#previewDescripcion");

    function mostrarError(id, mensaje) {
        const elemento = document.querySelector(id);
        if (elemento) elemento.textContent = mensaje;
    }

    function limpiarErrores() {
        mostrarError("#errorNombre", "");
        mostrarError("#errorCategoria", "");
        mostrarError("#errorEstado", "");
        mostrarError("#errorPrecio", "");
        mostrarError("#errorStock", "");
        mostrarError("#errorPlataformas", "");
        mostrarError("#errorDescripcion", "");
        mostrarError("#errorDetalle", "");
        mostrarError("#errorImagen", "");
    }

    function obtenerPlataformasSeleccionadas() {
        const checks = document.querySelectorAll("input[name='plataformas[]']:checked");
        return Array.from(checks).map((check) => {
            return check.closest(".platform-check")?.innerText.trim() || "";
        });
    }

    function actualizarPreview() {
        const nombreValor = nombre?.value.trim() || "Nombre del juego";
        const categoriaTexto = categoria?.selectedOptions[0]?.textContent.trim() || "Categoría";
        const estadoTexto = estado?.value || "activo";
        const precioValor = parseFloat(precio?.value || 0);
        const stockValor = parseInt(stock?.value || 0);
        const descripcionValor = descripcion?.value.trim() || "Aquí aparecerá la descripción corta del juego.";
        const plataformas = obtenerPlataformasSeleccionadas();

        previewNombre.textContent = nombreValor;
        previewCategoria.innerHTML = `<i class="bi bi-tag"></i> ${categoriaTexto}`;
        previewEstado.textContent = estadoTexto.charAt(0).toUpperCase() + estadoTexto.slice(1);
        previewPrecio.textContent = `Bs. ${precioValor.toFixed(2)}`;
        previewStock.textContent = `Stock: ${stockValor}`;
        previewDescripcion.textContent = descripcionValor;

        if (plataformas.length > 0) {
            previewPlataformas.innerHTML = `<i class="bi bi-display"></i> ${plataformas.join(" / ")}`;
        } else {
            previewPlataformas.innerHTML = `<i class="bi bi-display"></i> Plataformas`;
        }

        if (estadoTexto === "activo") {
            previewEstado.style.background = "rgba(34,197,94,0.18)";
            previewEstado.style.borderColor = "rgba(34,197,94,0.38)";
            previewEstado.style.color = "#8cffaa";
        } else {
            previewEstado.style.background = "rgba(255,255,255,0.12)";
            previewEstado.style.borderColor = "rgba(255,255,255,0.18)";
            previewEstado.style.color = "#dbe0ff";
        }

        if (stockValor === 0) {
            previewStock.style.color = "#ffb4b4";
            previewStock.style.background = "rgba(239,68,68,0.14)";
            previewStock.style.borderColor = "rgba(239,68,68,0.28)";
        } else if (stockValor <= 5) {
            previewStock.style.color = "#ffd27a";
            previewStock.style.background = "rgba(255,178,26,0.14)";
            previewStock.style.borderColor = "rgba(255,178,26,0.28)";
        } else {
            previewStock.style.color = "#8cffaa";
            previewStock.style.background = "rgba(34,197,94,0.14)";
            previewStock.style.borderColor = "rgba(34,197,94,0.28)";
        }
    }

    [nombre, categoria, estado, precio, stock, descripcion, detalle].forEach((campo) => {
        if (campo) {
            campo.addEventListener("input", actualizarPreview);
            campo.addEventListener("change", actualizarPreview);
        }
    });

    document.querySelectorAll("input[name='plataformas[]']").forEach((check) => {
        check.addEventListener("change", actualizarPreview);
    });

    if (imagen) {
        imagen.addEventListener("change", () => {
            const archivo = imagen.files[0];

            if (!archivo) {
                nombreArchivo.textContent = "Ningún archivo seleccionado";
                return;
            }

            nombreArchivo.textContent = archivo.name;

            const extensionesPermitidas = ["image/jpeg", "image/jpg", "image/png", "image/webp"];

            if (!extensionesPermitidas.includes(archivo.type)) {
                mostrarError("#errorImagen", "La imagen debe ser JPG, JPEG, PNG o WEBP.");
                return;
            }

            if (archivo.size > 5 * 1024 * 1024) {
                mostrarError("#errorImagen", "La imagen no debe superar los 5 MB.");
                return;
            }

            mostrarError("#errorImagen", "");

            const reader = new FileReader();

            reader.onload = (e) => {
                previewImagen.src = e.target.result;
            };

            reader.readAsDataURL(archivo);
        });
    }

    if (stock) {
        stock.addEventListener("input", () => {
            if (parseInt(stock.value) < 0) {
                stock.value = 0;
            }
        });
    }

    if (precio) {
        precio.addEventListener("input", () => {
            if (parseFloat(precio.value) < 0) {
                precio.value = 0;
            }
        });
    }

    if (form) {
        form.addEventListener("submit", (e) => {
            limpiarErrores();

            let valido = true;

            const nombreValor = nombre.value.trim();
            const categoriaValor = categoria.value;
            const precioValor = parseFloat(precio.value);
            const stockValor = parseInt(stock.value);
            const descripcionValor = descripcion.value.trim();
            const detalleValor = detalle.value.trim();
            const plataformas = obtenerPlataformasSeleccionadas();
            const archivo = imagen.files[0];

            if (nombreValor === "") {
                mostrarError("#errorNombre", "El nombre del juego es obligatorio.");
                valido = false;
            } else if (nombreValor.length < 2 || nombreValor.length > 120) {
                mostrarError("#errorNombre", "El nombre debe tener entre 2 y 120 caracteres.");
                valido = false;
            }

            if (!categoriaValor) {
                mostrarError("#errorCategoria", "Selecciona una categoría.");
                valido = false;
            }

            if (isNaN(precioValor) || precioValor <= 0) {
                mostrarError("#errorPrecio", "El precio debe ser mayor a 0.");
                valido = false;
            }

            if (isNaN(stockValor) || stockValor < 0) {
                mostrarError("#errorStock", "El stock no puede ser negativo.");
                valido = false;
            }

            if (plataformas.length === 0) {
                mostrarError("#errorPlataformas", "Selecciona al menos una plataforma.");
                valido = false;
            }

            if (descripcionValor === "") {
                mostrarError("#errorDescripcion", "La descripción es obligatoria.");
                valido = false;
            } else if (descripcionValor.length < 10) {
                mostrarError("#errorDescripcion", "La descripción debe tener mínimo 10 caracteres.");
                valido = false;
            }

            if (detalleValor === "") {
                mostrarError("#errorDetalle", "El detalle importante es obligatorio.");
                valido = false;
            } else if (detalleValor.length < 10) {
                mostrarError("#errorDetalle", "El detalle debe tener mínimo 10 caracteres.");
                valido = false;
            }

            if (!archivo) {
                mostrarError("#errorImagen", "Debes seleccionar una imagen principal.");
                valido = false;
            } else {
                const extensionesPermitidas = ["image/jpeg", "image/jpg", "image/png", "image/webp"];

                if (!extensionesPermitidas.includes(archivo.type)) {
                    mostrarError("#errorImagen", "La imagen debe ser JPG, JPEG, PNG o WEBP.");
                    valido = false;
                }

                if (archivo.size > 5 * 1024 * 1024) {
                    mostrarError("#errorImagen", "La imagen no debe superar los 5 MB.");
                    valido = false;
                }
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

    actualizarPreview();
});