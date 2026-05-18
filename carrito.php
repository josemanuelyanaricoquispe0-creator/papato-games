<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title> PAPATO GAMES | Carrito</title>

  <!-- BOOTSTRAP CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />

  <!-- BOOTSTRAP ICONS -->
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
  />

  <!-- ESTILOS CARRITO -->
  <link rel="stylesheet" href="css/carrito.css" />
</head>
<body>

  <!-- ===== NAVBAR ===== -->
<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg navbar-dark navbar-gz fixed-top">
  <div class="container">

    <a class="navbar-brand d-flex align-items-center" href="index.php">
      <img
        src="logo img/PAPATO GAMES.png"
        alt="PAPATO GAMES"
        class="logo-navbar me-2"
      />
      <span class="fw-bold">PAPATO GAMES Store</span>
    </a>

    <button
      class="navbar-toggler"
      type="button"
      data-bs-toggle="collapse"
      data-bs-target="#navbarGZ"
    >
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navbarGZ">

      <!-- MENÚ NORMAL -->
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
        <li class="nav-item">
          <a class="nav-link" href="index.php">Inicio</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="productos.php">Tienda</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="historia.php">Historia</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="faq.php">Preguntas frecuentes</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="contacto.php">Contactos</a>
        </li>

        <li class="nav-item">
          <a class="nav-link active" href="carrito.php">
            <i class="bi bi-cart3"></i> Carrito
          </a>
        </li>
      </ul>

      <!-- ZONA ESPECIAL DEL CLIENTE SOLO EN CARRITO -->
      <div class="cliente-actions-navbar">

        <a href="historial_compras.php" class="btn-history-cliente">
          <span class="btn-icon">
            <i class="bi bi-clock-history"></i>
          </span>
          <span class="btn-text">
            <small>Mis compras</small>
            Historial
          </span>
        </a>
        <a href="historial_regalos.php" class="btn-regalos-cliente">
    <span class="btn-icon">
        <i class="bi bi-gift"></i>
    </span>
    <span class="btn-text">
        <small>Promos</small>
        Regalos
    </span>
</a>

        <a href="login/cerrar_sesion.php" class="btn-logout-cliente">
          <span class="btn-icon">
            <i class="bi bi-box-arrow-right"></i>
          </span>
          <span class="btn-text">
            <small>Cuenta</small>
            Salir
          </span>
        </a>

        <a
          href="https://wa.me/59162623078?text=Hola%20Papato%20Games%2C%20quiero%20consultar%20sobre%20mi%20carrito."
          target="_blank"
          class="btn btn-whatsapp btn-whatsapp-cart"
        >
          <i class="bi bi-whatsapp"></i> WhatsApp
        </a>

      </div>

    </div>
  </div>
</nav>

  <!-- ===== HERO CARRITO ===== -->
  <header class="cart-hero">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-8">
          <p class="hero-pretitle mb-1">Resumen de tu compra</p>
          <h1 class="h2 fw-bold mb-3">
            Tu carrito en <span class="text-primary-gz">PAPATO GAMES Store</span>
          </h1>
          <p class="text-light-emphasis mb-0">
            Aquí puedes revisar los juegos que agregaste, ajustar cantidades,
            eliminar títulos que ya no quieras y ver el total final en bolivianos.
            Cuando estés listo, puedes enviar tu pedido por WhatsApp para
            coordinar el pago y la entrega digital.
          </p>
        </div>
        <div class="col-lg-4">
          <div class="cart-hero-card">
            <p class="small text-uppercase text-warning fw-semibold mb-1">
              Ayuda rápida
            </p>
            <p class="small text-light-emphasis mb-2">
              Si algo no se ve bien en tu carrito, puedes escribirnos y
              te ayudamos a revisar tu pedido.
            </p>
            <a
              href="https://wa.me/59162623078?text=Hola%20GameZone%20Store%2C%20necesito%20ayuda%20con%20mi%20carrito."
              target="_blank"
              class="btn btn-primary-gz w-100"
            >
              <i class="bi bi-whatsapp me-1"></i> Ayuda por WhatsApp
            </a>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- ===== CONTENIDO CARRITO ===== -->
  <main class="cart-page section-dark py-5">
    <div class="container">
      <div class="row g-4 align-items-start">
        <div class="col-lg-8">
          <div class="cart-table-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h2 class="h5 fw-bold mb-0">
                <i class="bi bi-bag-check me-1"></i> Juegos en tu carrito
              </h2>
            </div>

            <!-- Estado vacío -->
            <div id="cart-empty" class="cart-empty text-center py-4 d-none">
              <div class="cart-empty-icon mb-2">
                <i class="bi bi-emoji-frown"></i>
              </div>
              <p class="fw-semibold mb-1">Tu carrito está vacío</p>
              <p class="small text-light-emphasis mb-3">
                Aún no agregaste ningún juego.  
                Ve a la tienda y elige tus títulos favoritos.
              </p>
              <a href="productos.php" class="btn btn-outline-light btn-sm">
                <i class="bi bi-controller me-1"></i> Ir a la tienda
              </a>
            </div>

            <!-- Tabla de carrito -->
            <div class="table-responsive" id="cart-table-wrapper">
              <table class="table align-middle cart-table mb-0">
                <thead>
                  <tr>
                    <th>Juego</th>
                    <th class="text-center">Precio (Bs.)</th>
                    <th class="text-center">Cantidad</th>
                    <th class="text-end">Subtotal (Bs.)</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody id="cart-body">
                  <!-- Filas generadas por JS -->
                </tbody>
              </table>
            </div>
          </div>
        </div>

        <!-- RESUMEN -->
        <div class="col-lg-4">
          <div class="cart-summary-card">
            <h3 class="h6 fw-bold mb-3">
              <i class="bi bi-receipt me-1"></i> Resumen de pago
            </h3>
            <div class="d-flex justify-content-between mb-1 small text-light-emphasis">
              <span>Subtotal</span>
              <span id="cart-subtotal-label">Bs. <span id="cart-subtotal">0.00</span></span>
            </div>
            <div class="d-flex justify-content-between mb-3 small text-light-emphasis">
              <span>Comisión / Envío digital</span>
              <span>Bs. 0.00</span>
            </div>
            <div class="d-flex justify-content-between align-items-center mb-3">
              <span class="fw-semibold">Total a pagar</span>
              <span class="fw-bold fs-5">
                Bs. <span id="cart-total">0.00</span>
              </span>
            </div>

            <p class="small text-light-emphasis mb-3">
              El pago se coordina directamente por WhatsApp con los métodos
              habilitados (bancos y billeteras digitales).
            </p>

            <div id="cart-actions" class="d-grid gap-2">
              <button
                type="button"
                class="btn btn-outline-light btn-sm"
                id="btn-clear-cart"
              >
                <i class="bi bi-trash3 me-1"></i> Vaciar carrito
              </button>
              <button
                type="button"
                class="btn btn-primary-gz"
                id="btn-whatsapp-order"
              >
                <i class="bi bi-whatsapp me-1"></i> Finalizar compra por WhatsApp
              </button>
            </div>

            <p class="small text-light-emphasis mt-3 mb-0">
              Al hacer clic en "Finalizar compra por WhatsApp", se abrirá una
              conversación con nuestro número para confirmar tu pedido y
              compartirte los datos de pago.
            </p>
          </div>
        </div>
      </div>
    </div>
  </main>

  <!-- ===== FOOTER ===== -->
  <footer class="footer-main">
    <div class="container py-5">
      <div class="row text-center text-md-start align-items-center gy-4">
        <div class="col-md-4">
          <div class="footer-icon mb-2">
            <i class="bi bi-clock-history"></i>
          </div>
          <p class="mb-0 fw-semibold">
            Horarios de atención: De Lunes a Domingo de 9:30 a 21:30
          </p>
        </div>
        <div class="col-md-4">
          <div class="footer-icon mb-2">
            <i class="bi bi-whatsapp"></i>
          </div>
          <p class="mb-0">
            ¿Tienes dudas? Escríbenos al
            <a
              href="https://wa.me/59162623078?text=Hola%20GameZone%20Store%2C%20tengo%20una%20consulta."
              target="_blank"
              class="footer-link"
            >
              62623078
            </a>
          </p>
        </div>
        <div class="col-md-4 text-md-center">
          <img
            src="logo img/PAPATO GAMES.png"
            alt="PAPATO GAMES"
            class="logo-footer mb-2"
          />
          <p class="mb-0">
            PAPATO GAMES Store, tu tienda virtual favorita en Bolivia.
          </p>
        </div>
      </div>

      <hr class="footer-divider my-4" />

      <div class="row gy-4">
        <div class="col-md-6">
          <h5 class="fw-bold mb-3">Nuestras Redes</h5>
          <div class="d-flex gap-3 mb-3">
            <a
              href="https://www.facebook.com/search/top?q=GameZone%20Store"
              target="_blank"
              class="footer-social"
            >
              <i class="bi bi-facebook"></i>
            </a>
            <a
              href="https://www.instagram.com/gam.ezonestore"
              target="_blank"
              class="footer-social"
            >
              <i class="bi bi-instagram"></i>
            </a>
            <a
              href="https://www.youtube.com/@GameZoneStore-w4n"
              target="_blank"
              class="footer-social"
            >
              <i class="bi bi-youtube"></i>
            </a>
            <a
              href="https://www.tiktok.com/@game.zone.store02"
              target="_blank"
              class="footer-social"
            >
              <i class="bi bi-tiktok"></i>
            </a>
          </div>
        </div>
        <div class="col-md-6">
          <h5 class="fw-bold mb-3">Métodos de pago</h5>
          <div class="d-flex flex-wrap align-items-center gap-3">
            <img src="pagos img/bancobisa.png" alt="Banco BISA" class="payment-logo" />
            <img src="pagos img/bancoBNB.png" alt="BNB" class="payment-logo" />
            <img src="pagos img/bancofassil.png" alt="Banco Fassil" class="payment-logo" />
            <img src="pagos img/bancomercantilSantaCurz.png" alt="Mercantil Santa Cruz" class="payment-logo" />
            <img src="pagos img/paypal.png" alt="PayPal" class="payment-logo" />
            <img src="pagos img/tigomoney.png" alt="Tigo Money" class="payment-logo" />
            <img src="pagos img/yape.png" alt="Yape" class="payment-logo" />
            <img src="pagos img/yolopago.png" alt="Yolo Pago" class="payment-logo" />
          </div>
        </div>
      </div>
    </div>

    <div class="footer-bottom text-center py-3">
      <small>PAPATO GAMES Store &copy; 2025 - Todos los derechos reservados.</small>
    </div>
  </footer>

  <!-- BOTÓN FLOTANTE WHATSAPP -->
  <a
    href="https://wa.me/59162623078?text=Hola%20GameZone%20Store%2C%20quiero%20consultar%20mi%20carrito."
    target="_blank"
    class="whatsapp-float"
  >
    <i class="bi bi-whatsapp"></i>
  </a>

  <!-- BOOTSTRAP JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- JS GENERAL -->
  <script src="js/app.js"></script>
</body>
</html>
