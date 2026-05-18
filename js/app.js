// app.js
// PAPATO GAMES
// Cliente: buscador, filtros, detalle, carrito y control de stock

const CART_KEY = "papato_games_cart";
const OLD_CART_KEY = "gamezone_cart";
const WHATSAPP_NUMBER = "59162623078";

/* =========================================================
   MIGRAR CARRITO ANTIGUO
========================================================= */
(function migrateOldCart() {
  const newCart = localStorage.getItem(CART_KEY);
  const oldCart = localStorage.getItem(OLD_CART_KEY);

  if (!newCart && oldCart) {
    localStorage.setItem(CART_KEY, oldCart);
  }
})();

/* =========================================================
   UTILIDADES
========================================================= */
function normalizarTexto(texto) {
  return (texto || "")
    .toString()
    .toLowerCase()
    .normalize("NFD")
    .replace(/[\u0300-\u036f]/g, "")
    .trim();
}

function obtenerNumero(texto) {
  texto = (texto || "").toString();

  texto = texto.replace(/Bs\.?/gi, "");
  texto = texto.replace(/[^\d,.]/g, "").trim();

  if (texto.startsWith(".")) {
    texto = texto.substring(1);
  }

  if (texto.startsWith(",")) {
    texto = texto.substring(1);
  }

  texto = texto.replace(",", ".");

  return Number(texto) || 0;
}

function limpiarHTML(texto) {
  const div = document.createElement("div");
  div.textContent = texto || "";
  return div.innerHTML;
}

function formatearPrecio(precio) {
  return Number(precio || 0).toFixed(2);
}

/* =========================================================
   CARRITO LOCALSTORAGE
========================================================= */
function getCart() {
  try {
    const data = localStorage.getItem(CART_KEY);
    return data ? JSON.parse(data) : [];
  } catch (e) {
    console.error("Error leyendo el carrito:", e);
    return [];
  }
}

function saveCart(cart) {
  try {
    localStorage.setItem(CART_KEY, JSON.stringify(cart));
  } catch (e) {
    console.error("Error guardando el carrito:", e);
  }
}

function getCartCount(cart) {
  return cart.reduce((total, item) => total + (Number(item.cantidad) || 1), 0);
}

function updateCartUI() {
  const cart = getCart();
  const count = getCartCount(cart);

  document.querySelectorAll("#cart-count").forEach((el) => {
    el.textContent = count > 0 ? count : "";
  });
}

/* =========================================================
   AGREGAR AL CARRITO CON CONTROL DE STOCK
========================================================= */
function addToCart(
  nombre,
  precio,
  imagen = "",
  genero = "",
  plataforma = "",
  idJuego = "",
  stock = 999
) {
  const cart = getCart();
  const stockDisponible = Number(stock) || 0;

  if (stockDisponible <= 0) {
    alert("Este juego está agotado.");
    return false;
  }

  const index = cart.findIndex((item) => {
    return (
      String(item.id_juego || "") === String(idJuego || "") ||
      normalizarTexto(item.nombre) === normalizarTexto(nombre)
    );
  });

  if (index >= 0) {
    const cantidadActual = Number(cart[index].cantidad) || 1;

    if (cantidadActual + 1 > stockDisponible) {
      alert(`No puedes agregar más unidades. Stock disponible: ${stockDisponible}`);
      return false;
    }

    cart[index].cantidad = cantidadActual + 1;
    cart[index].stock = stockDisponible;
  } else {
    cart.push({
      id_juego: idJuego,
      nombre: nombre,
      precio: Number(precio) || 0,
      imagen: imagen,
      genero: genero,
      plataforma: plataforma,
      stock: stockDisponible,
      cantidad: 1
    });
  }

  saveCart(cart);
  updateCartUI();
  return true;
}

/* =========================================================
   OBTENER DATOS DE CADA CARD
========================================================= */
function obtenerCardsJuegos() {
  return Array.from(document.querySelectorAll(".juego-card"));
}

function obtenerInfoCard(card) {
  const titulo =
    card.dataset.nombre ||
    card.querySelector(".card-title")?.textContent?.trim() ||
    "Juego sin nombre";

  const genero =
    card.dataset.genero ||
    card.querySelector(".card-text.text-muted")?.textContent?.trim() ||
    "";

  const precioTexto =
    card.dataset.precio ||
    card.querySelector(".precio")?.textContent?.trim() ||
    "0";

  const precio = obtenerNumero(precioTexto);

  const descripcion =
    card.dataset.descripcion ||
    card.querySelector(".card-text.small")?.textContent?.trim() ||
    "Sin descripción disponible.";

  const imagen =
    card.dataset.imagen ||
    card.querySelector("img")?.getAttribute("src") ||
    "";

  const idJuego = card.dataset.id || "";
  const stock = Number(card.dataset.stock) || 0;
  const vendidos = Number(card.dataset.vendidos) || 0;
  const plataforma = card.dataset.plataforma || "PC";
  const detalle = card.dataset.detalle || "Juego digital disponible en Papato Games.";

  return {
    idJuego,
    titulo,
    genero,
    precio,
    descripcion,
    imagen,
    plataforma,
    vendidos,
    detalle,
    stock
  };
}

/* =========================================================
   PREPARAR CARDS
========================================================= */
function prepararCards() {
  const cards = obtenerCardsJuegos();

  cards.forEach((card) => {
    const info = obtenerInfoCard(card);

    card.dataset.id = info.idJuego;
    card.dataset.nombre = info.titulo;
    card.dataset.genero = info.genero;
    card.dataset.precio = info.precio;
    card.dataset.descripcion = info.descripcion;
    card.dataset.plataforma = info.plataforma;
    card.dataset.vendidos = info.vendidos;
    card.dataset.detalle = info.detalle;
    card.dataset.imagen = info.imagen;
    card.dataset.stock = info.stock;

    const btnCart = card.querySelector(".btn-add-cart");

    if (btnCart) {
      btnCart.dataset.id = info.idJuego;
      btnCart.dataset.nombre = info.titulo;
      btnCart.dataset.precio = info.precio;
      btnCart.dataset.imagen = info.imagen;
      btnCart.dataset.genero = info.genero;
      btnCart.dataset.plataforma = info.plataforma;
      btnCart.dataset.stock = info.stock;

      if (info.stock <= 0) {
        btnCart.disabled = true;
        btnCart.innerHTML = '<i class="bi bi-x-circle me-1"></i> Sin stock';
      }
    }

    const body = card.querySelector(".card-body");
    const yaTieneInfo = card.querySelector(".btn-game-info");

    if (body && btnCart && !yaTieneInfo) {
      const btnInfo = document.createElement("button");
      btnInfo.type = "button";
      btnInfo.className = "btn btn-outline-light w-100 mt-2 btn-game-info";
      btnInfo.innerHTML = '<i class="bi bi-info-circle me-1"></i> Ver información';

      body.insertBefore(btnInfo, btnCart);
    }
  });
}

/* =========================================================
   BOTONES AGREGAR AL CARRITO
========================================================= */
function initProductButtons() {
  const buttons = document.querySelectorAll(".btn-add-cart");

  if (!buttons.length) return;

  buttons.forEach((btn) => {
    btn.addEventListener("click", () => {
      const card = btn.closest(".juego-card");
      const info = card ? obtenerInfoCard(card) : null;

      const nombre = btn.dataset.nombre || info?.titulo || "Juego sin nombre";
      const precio = btn.dataset.precio || info?.precio || "0";
      const imagen = btn.dataset.imagen || info?.imagen || "";
      const genero = btn.dataset.genero || info?.genero || "";
      const plataforma = btn.dataset.plataforma || info?.plataforma || "";
      const idJuego = btn.dataset.id || info?.idJuego || "";
      const stock = btn.dataset.stock || info?.stock || "0";

      const agregado = addToCart(
        nombre,
        precio,
        imagen,
        genero,
        plataforma,
        idJuego,
        stock
      );

      if (agregado) {
        alert(`Se agregó "${nombre}" al carrito.`);
      }
    });
  });
}

/* =========================================================
   FILTROS Y BUSCADOR
========================================================= */
function initProductFilters() {
  const filtros = document.querySelector(".tienda-filtros");
  const cards = obtenerCardsJuegos();

  if (!filtros || !cards.length) return;

  const inputBuscar = filtros.querySelector('input[type="search"], input[type="text"]');
  const selects = filtros.querySelectorAll("select");

  const selectGenero = selects[0] || null;
  const selectPlataforma = selects[1] || null;
  const selectOrden = selects[2] || null;

  if (inputBuscar && !inputBuscar.id) inputBuscar.id = "buscarJuego";
  if (selectGenero && !selectGenero.id) selectGenero.id = "filtroGenero";
  if (selectPlataforma && !selectPlataforma.id) selectPlataforma.id = "filtroPlataforma";
  if (selectOrden && !selectOrden.id) selectOrden.id = "ordenarJuegos";

  const grid = cards[0].closest(".row");

  if (!grid) return;

  let mensajeVacio = document.querySelector("#mensaje-sin-resultados");

  if (!mensajeVacio) {
    mensajeVacio = document.createElement("div");
    mensajeVacio.id = "mensaje-sin-resultados";
    mensajeVacio.className = "col-12 d-none";
    mensajeVacio.innerHTML = `
      <div class="text-center p-5 rounded-4 border border-warning bg-dark bg-opacity-50">
        <i class="bi bi-search fs-1 text-warning"></i>
        <h4 class="text-white mt-3">No se encontraron juegos</h4>
        <p class="text-light-emphasis mb-0">
          Prueba con otro nombre, género o plataforma.
        </p>
      </div>
    `;
    grid.appendChild(mensajeVacio);
  }

  function coincideGenero(generoCard, generoSeleccionado) {
    const card = normalizarTexto(generoCard);
    const sel = normalizarTexto(generoSeleccionado);

    if (!sel || sel.includes("todos")) return true;

    if (sel.includes("accion")) {
      return card.includes("accion") || card.includes("aventura") || card.includes("hack");
    }

    if (sel.includes("mundo abierto")) {
      return card.includes("mundo abierto") || card.includes("western");
    }

    if (sel.includes("terror")) {
      return card.includes("terror") || card.includes("survival") || card.includes("pesadillas");
    }

    if (sel.includes("plataformas") || sel.includes("indie")) {
      return card.includes("plataformas") || card.includes("indie") || card.includes("metroidvania");
    }

    if (sel.includes("shooter")) {
      return card.includes("shooter") || card.includes("fps");
    }

    return card.includes(sel);
  }

  function coincidePlataforma(plataformaCard, plataformaSeleccionada) {
    const card = normalizarTexto(plataformaCard);
    const sel = normalizarTexto(plataformaSeleccionada);

    if (!sel || sel.includes("todos")) return true;

    return card.includes(sel);
  }

  function aplicarFiltros() {
    const busqueda = normalizarTexto(inputBuscar?.value || "");
    const generoSeleccionado = selectGenero?.value || "";
    const plataformaSeleccionada = selectPlataforma?.value || "";
    const ordenSeleccionado = normalizarTexto(selectOrden?.value || "");

    let cardsFiltradas = cards.filter((card) => {
      const info = obtenerInfoCard(card);

      const textoCompleto = normalizarTexto(`
        ${info.titulo}
        ${info.genero}
        ${info.descripcion}
        ${info.plataforma}
        ${info.detalle}
      `);

      const pasaBusqueda = !busqueda || textoCompleto.includes(busqueda);
      const pasaGenero = coincideGenero(info.genero, generoSeleccionado);
      const pasaPlataforma = coincidePlataforma(info.plataforma, plataformaSeleccionada);

      return pasaBusqueda && pasaGenero && pasaPlataforma;
    });

    if (ordenSeleccionado.includes("menor")) {
      cardsFiltradas.sort((a, b) => obtenerInfoCard(a).precio - obtenerInfoCard(b).precio);
    } else if (ordenSeleccionado.includes("mayor")) {
      cardsFiltradas.sort((a, b) => obtenerInfoCard(b).precio - obtenerInfoCard(a).precio);
    } else if (ordenSeleccionado.includes("vendidos")) {
      cardsFiltradas.sort((a, b) => obtenerInfoCard(b).vendidos - obtenerInfoCard(a).vendidos);
    }

    cards.forEach((card) => {
      const col = card.closest('[class*="col-"]');
      if (col) col.style.display = "none";
    });

    cardsFiltradas.forEach((card) => {
      const col = card.closest('[class*="col-"]');
      if (col) {
        col.style.display = "";
        grid.appendChild(col);
      }
    });

    if (cardsFiltradas.length === 0) {
      mensajeVacio.classList.remove("d-none");
      grid.appendChild(mensajeVacio);
    } else {
      mensajeVacio.classList.add("d-none");
    }
  }

  inputBuscar?.addEventListener("input", aplicarFiltros);
  selectGenero?.addEventListener("change", aplicarFiltros);
  selectPlataforma?.addEventListener("change", aplicarFiltros);
  selectOrden?.addEventListener("change", aplicarFiltros);

  aplicarFiltros();
}

/* =========================================================
   MODAL VER INFORMACIÓN
========================================================= */
function crearModalJuego() {
  if (document.querySelector("#gameInfoModal")) return;

  const modalHTML = `
    <div class="modal fade" id="gameInfoModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 rounded-4 overflow-hidden" style="background:#080b2a;color:#fff;">
          <div class="modal-header border-0" style="background:#050718;">
            <h5 class="modal-title fw-bold">
              <i class="bi bi-controller text-warning me-2"></i>
              <span id="modalGameTitle">Información del juego</span>
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>

          <div class="modal-body p-4">
            <div class="row g-4 align-items-center">
              <div class="col-md-5">
                <img
                  id="modalGameImg"
                  src=""
                  alt="Juego"
                  class="img-fluid rounded-4 shadow"
                  style="width:100%;height:280px;object-fit:cover;"
                >
              </div>

              <div class="col-md-7">
                <div class="mb-3">
                  <span class="badge bg-warning text-dark me-2" id="modalGameGenero">Género</span>
                  <span class="badge bg-light text-dark" id="modalGamePlataforma">Plataforma</span>
                </div>

                <h4 class="fw-bold text-warning mb-3" id="modalGamePrecio">Bs. 0.00</h4>

                <p class="text-light mb-3" id="modalGameDescripcion"></p>

                <div class="mb-3">
                  <span class="badge rounded-pill bg-success" id="modalGameStock">
                    Stock disponible
                  </span>
                </div>

                <div class="p-3 rounded-4 border border-secondary mb-3" style="background:rgba(255,255,255,0.05);">
                  <h6 class="fw-bold mb-2">
                    <i class="bi bi-info-circle text-warning me-1"></i>
                    Detalles importantes
                  </h6>
                  <p class="mb-0 small text-light-emphasis" id="modalGameDetalle"></p>
                </div>

                <div class="d-grid gap-2 d-md-flex">
                  <button type="button" class="btn btn-primary-gz flex-fill" id="modalAddCart">
                    <i class="bi bi-cart-plus me-1"></i> Agregar al carrito
                  </button>

                  <a href="#" target="_blank" class="btn btn-success flex-fill" id="modalWhatsApp">
                    <i class="bi bi-whatsapp me-1"></i> Consultar
                  </a>
                </div>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>
  `;

  document.body.insertAdjacentHTML("beforeend", modalHTML);
}

function initGameInfoButtons() {
  crearModalJuego();

  document.querySelectorAll(".btn-game-info").forEach((btn) => {
    btn.addEventListener("click", () => {
      const card = btn.closest(".juego-card");
      if (!card) return;

      const info = obtenerInfoCard(card);

      document.querySelector("#modalGameTitle").textContent = info.titulo;
      document.querySelector("#modalGameImg").src = info.imagen;
      document.querySelector("#modalGameImg").alt = info.titulo;
      document.querySelector("#modalGameGenero").textContent = info.genero;
      document.querySelector("#modalGamePlataforma").textContent = info.plataforma;
      document.querySelector("#modalGamePrecio").textContent = `Bs. ${formatearPrecio(info.precio)}`;
      document.querySelector("#modalGameDescripcion").textContent = info.descripcion;
      document.querySelector("#modalGameDetalle").textContent = info.detalle;

      const modalStock = document.querySelector("#modalGameStock");
      const modalAddCart = document.querySelector("#modalAddCart");
      const modalWhatsApp = document.querySelector("#modalWhatsApp");

      if (info.stock <= 0) {
        modalStock.className = "badge rounded-pill bg-danger";
        modalStock.textContent = "Agotado";

        modalAddCart.disabled = true;
        modalAddCart.innerHTML = '<i class="bi bi-x-circle me-1"></i> Sin stock';
      } else {
        modalStock.className = "badge rounded-pill bg-success";
        modalStock.textContent = `Stock disponible: ${info.stock}`;

        modalAddCart.disabled = false;
        modalAddCart.innerHTML = '<i class="bi bi-cart-plus me-1"></i> Agregar al carrito';
      }

      modalAddCart.onclick = () => {
        const agregado = addToCart(
          info.titulo,
          info.precio,
          info.imagen,
          info.genero,
          info.plataforma,
          info.idJuego,
          info.stock
        );

        if (agregado) {
          alert(`Se agregó "${info.titulo}" al carrito.`);
        }
      };

      modalWhatsApp.href = `https://wa.me/${WHATSAPP_NUMBER}?text=${encodeURIComponent(
        `Hola Papato Games, quiero información sobre el juego: ${info.titulo}`
      )}`;

      const modal = new bootstrap.Modal(document.querySelector("#gameInfoModal"));
      modal.show();
    });
  });
}

/* =========================================================
   FORMULARIO CONTACTO
========================================================= */
function initContactForm() {
  const form = document.querySelector(".contact-form");
  if (!form) return;

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    const nombre = form.nombre.value.trim();
    const correo = form.correo.value.trim();
    const motivo = form.motivo.value || "";
    const telefono = form.telefono.value.trim();
    const mensaje = form.mensaje.value.trim();
    const canal = form.canal_contacto ? form.canal_contacto.value : "whatsapp";

    if (!nombre || !correo || !mensaje) {
      alert("Por favor, completa todos los campos requeridos.");
      return;
    }

    let resumen = `Nombre: ${nombre}\nCorreo: ${correo}\n`;

    if (telefono) {
      resumen += `WhatsApp del cliente: ${telefono}\n`;
    }

    resumen += `Motivo: ${motivo}\nMensaje:\n${mensaje}\n`;

    if (canal === "whatsapp") {
      const baseUrl = `https://wa.me/${WHATSAPP_NUMBER}`;
      const text = encodeURIComponent(
        "Hola Papato Games, te escribo desde el formulario de contacto.\n\n" +
        resumen
      );
      window.open(`${baseUrl}?text=${text}`, "_blank");
    } else if (canal === "email") {
      const to = "storegamezone320@gmail.com";
      const subject = encodeURIComponent("Mensaje desde el formulario de Papato Games");
      const body = encodeURIComponent(resumen);
      window.location.href = `mailto:${to}?subject=${subject}&body=${body}`;
    }

    form.reset();
    alert("Tu mensaje ha sido preparado. Revisa la ventana de WhatsApp o tu correo para enviarlo.");
  });
}

/* =========================================================
   PÁGINA CARRITO
========================================================= */
function initCartPage() {
  const cartPage = document.querySelector(".cart-page");
  if (!cartPage) return;

  const tbody = document.querySelector("#cart-body");
  const emptyState = document.querySelector("#cart-empty");
  const actions = document.querySelector("#cart-actions");
  const subtotalSpan = document.querySelector("#cart-subtotal");
  const totalSpan = document.querySelector("#cart-total");
  const btnClear = document.querySelector("#btn-clear-cart");
  const btnWhatsApp = document.querySelector("#btn-whatsapp-order");

  if (!tbody || !emptyState || !actions || !subtotalSpan || !totalSpan) return;

  function renderCart() {
    const cart = getCart();
    tbody.innerHTML = "";

    if (!cart.length) {
      emptyState.classList.remove("d-none");
      actions.classList.add("d-none");
      subtotalSpan.textContent = "0.00";
      totalSpan.textContent = "0.00";
      return;
    }

    emptyState.classList.add("d-none");
    actions.classList.remove("d-none");

    let subtotal = 0;

    cart.forEach((item, index) => {
      const cantidad = Number(item.cantidad) || 1;
      const precio = Number(item.precio) || 0;
      const sub = precio * cantidad;
      subtotal += sub;

      const tr = document.createElement("tr");
      tr.innerHTML = `
        <td>
          <div class="d-flex align-items-center gap-2">
            ${
              item.imagen
                ? `<img src="${limpiarHTML(item.imagen)}" alt="${limpiarHTML(item.nombre)}" style="width:52px;height:52px;object-fit:cover;border-radius:10px;">`
                : ""
            }
            <div>
              <strong>${limpiarHTML(item.nombre)}</strong>
              <div class="small text-secondary">${limpiarHTML(item.plataforma || "")}</div>
              <div class="small text-success">Stock: ${Number(item.stock) || 0}</div>
            </div>
          </div>
        </td>

        <td class="text-center">Bs. ${formatearPrecio(precio)}</td>

        <td class="text-center">
          <div class="qty-control">
            <button
              type="button"
              class="btn-qty btn-qty-minus"
              data-action="minus"
              data-index="${index}"
            >-</button>

            <span class="qty-number">${cantidad}</span>

            <button
              type="button"
              class="btn-qty btn-qty-plus"
              data-action="plus"
              data-index="${index}"
            >+</button>
          </div>
        </td>

        <td class="text-end">Bs. ${formatearPrecio(sub)}</td>

        <td class="text-end">
          <button
            type="button"
            class="btn btn-sm btn-link text-danger p-0"
            data-action="remove"
            data-index="${index}"
            title="Eliminar"
          >
            <i class="bi bi-trash3"></i>
          </button>
        </td>
      `;

      tbody.appendChild(tr);
    });

    subtotalSpan.textContent = formatearPrecio(subtotal);
    totalSpan.textContent = formatearPrecio(subtotal);
  }

  tbody.addEventListener("click", (e) => {
    const btn = e.target.closest("button[data-action]");
    if (!btn) return;

    const action = btn.dataset.action;
    const index = Number(btn.dataset.index);
    const cart = getCart();

    if (isNaN(index) || index < 0 || index >= cart.length) return;

    if (action === "plus") {
      const cantidadActual = Number(cart[index].cantidad) || 1;
      const stockDisponible = Number(cart[index].stock) || 0;

      if (cantidadActual + 1 > stockDisponible) {
        alert(`No puedes agregar más unidades. Stock disponible: ${stockDisponible}`);
        return;
      }

      cart[index].cantidad = cantidadActual + 1;
    } else if (action === "minus") {
      const nuevaCantidad = (Number(cart[index].cantidad) || 1) - 1;

      if (nuevaCantidad <= 0) {
        cart.splice(index, 1);
      } else {
        cart[index].cantidad = nuevaCantidad;
      }
    } else if (action === "remove") {
      cart.splice(index, 1);
    }

    saveCart(cart);
    updateCartUI();
    renderCart();
  });

  if (btnClear) {
    btnClear.addEventListener("click", () => {
      if (!confirm("¿Seguro que quieres vaciar todo el carrito?")) return;

      saveCart([]);
      updateCartUI();
      renderCart();
    });
  }

  if (btnWhatsApp) {
  btnWhatsApp.addEventListener("click", async () => {
    const cart = getCart();

    if (!cart.length) {
      alert("Tu carrito está vacío.");
      return;
    }

    try {
      btnWhatsApp.disabled = true;
      btnWhatsApp.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Registrando compra...';

      const response = await fetch("procesar_compra.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/json"
        },
        body: JSON.stringify({
          carrito: cart
        })
      });

      const data = await response.json();

      if (!data.ok) {
        alert(data.mensaje || "No se pudo registrar la compra.");
        btnWhatsApp.disabled = false;
        btnWhatsApp.innerHTML = '<i class="bi bi-whatsapp me-1"></i> Finalizar compra por WhatsApp';
        return;
      }

      saveCart([]);
      updateCartUI();
      renderCart();

      alert("Tu compra fue registrada como pendiente. Ahora se abrirá WhatsApp para coordinar el pago.");

      window.open(data.whatsapp, "_blank");

    } catch (error) {
      console.error(error);
      alert("Ocurrió un error al registrar la compra.");

      btnWhatsApp.disabled = false;
      btnWhatsApp.innerHTML = '<i class="bi bi-whatsapp me-1"></i> Finalizar compra por WhatsApp';
    }
  });
}

  renderCart();
}

/* =========================================================
    INICIO
========================================================= */
document.addEventListener("DOMContentLoaded", () => {
  updateCartUI();

  prepararCards();

  initProductButtons();
  initProductFilters();
  initGameInfoButtons();

  initContactForm();
  initCartPage();
});