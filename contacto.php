<?php
include("config/seguridad_cliente.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GameZone Store | Contacto</title>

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

  <!-- ESTILOS CONTACTO -->
  <link rel="stylesheet" href="css/contacto.css" />
</head>
<body>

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
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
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
            <a class="nav-link active" href="contacto.php">Contactos</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="carrito.php">
              <i class="bi bi-cart3"></i> Carrito
            </a>
          </li>
        </ul>

        <a
          href="https://wa.me/59162623078?text=Hola%20GameZone%20Store%2C%20quiero%20m%C3%A1s%20informaci%C3%B3n."
          target="_blank"
          class="btn btn-whatsapp ms-lg-3"
        >
          <i class="bi bi-whatsapp"></i> WhatsApp
        </a>
      </div>
    </div>
  </nav>

  <!-- ===== HERO CONTACTO ===== -->
  <header class="contacto-hero">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <p class="hero-pretitle mb-1">Hablemos gamer a gamer</p>
          <h1 class="display-6 fw-bold mb-3">
            Contacta con <span class="text-primary-gz">PAPATO GAMES Store</span>
          </h1>
          <p class="lead text-light-emphasis mb-3">
            ¿Quieres cotizar un juego, tienes dudas sobre un pago o simplemente
            quieres una recomendación gamer? Escríbenos. Detrás de esta web
            hay tres personas reales listas para ayudarte.
          </p>
          <p class="text-light-emphasis mb-0">
            Atendemos por <span class="fw-semibold">WhatsApp, redes sociales</span>
            y también desde este formulario. Elige el medio que más cómodo te quede.
          </p>
        </div>
        <div class="col-lg-5">
          <div class="contacto-hero-card">
            <p class="small text-uppercase text-warning fw-semibold mb-2">
              Horario de atención
            </p>
            <p class="mb-1">
              <i class="bi bi-clock-history me-1"></i>
              <span class="fw-semibold">Lunes a Domingo</span> de 9:30 a 21:30
            </p>
            <p class="mb-0 small text-light-emphasis">
              Fuera de ese horario también puedes escribirnos, y responderemos
              en cuanto volvamos a estar disponibles.
            </p>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- ===== SECCIÓN CONTACTO RÁPIDO ===== -->
  <section class="section-dark py-5">
    <div class="container">
      <div class="mb-4 text-center">
        <span class="badge bg-warning text-dark fw-semibold mb-2">
          Contacto rápido
        </span>
        <h2 class="fw-bold mb-1">Canales principales</h2>
        <p class="text-light-emphasis mb-0">
          Estos son los medios más directos para hablar con nosotros.
        </p>
      </div>

      <div class="row g-4">
        <!-- GameZone WhatsApp general -->
        <div class="col-md-6 col-xl-3">
          <div class="contact-card h-100">
            <div class="icon-circle">
              <i class="bi bi-whatsapp"></i>
            </div>
            <h3 class="h6 fw-bold mt-3 mb-2">WhatsApp PAPATO GAMES Store</h3>
            <p class="small text-light-emphasis mb-2">
              Para compras, dudas generales, métodos de pago y estado de tu pedido.
            </p>
            <p class="mb-2">
              <span class="small text-uppercase text-secondary">Número</span><br />
              <span class="fw-semibold">+591 62623078</span>
            </p>
            <a
              href="https://wa.me/59162623078?text=Hola%20GameZone%20Store%2C%20quiero%20hacer%20una%20consulta."
              target="_blank"
              class="btn btn-primary-gz w-100"
            >
              <i class="bi bi-whatsapp me-1"></i> Escribir por WhatsApp
            </a>
          </div>
        </div>

        <!-- Jose -->
        <div class="col-md-6 col-xl-3">
          <div class="contact-card h-100">
            <div class="icon-circle">
              <i class="bi bi-person"></i>
            </div>
            <h3 class="h6 fw-bold mt-3 mb-2">Jose Manuel Yanarico Quispe</h3>
            <p class="small text-light-emphasis mb-2">
              Fundador principal, dirección del proyecto, catálogo y atención al cliente.
            </p>
            <p class="mb-2">
              <span class="small text-uppercase text-secondary">WhatsApp</span><br />
              <span class="fw-semibold">+591 62623078</span>
            </p>
            <p class="mb-3">
              <span class="small text-uppercase text-secondary">Instagram</span><br />
              <a href="https://www.instagram.com/josse_bfs" target="_blank" class="contact-link">
                @josse_bfs
              </a>
            </p>
            <a
              href="https://wa.me/59162623078?text=Hola%20Jose%2C%20vengo%20desde%20GameZone%20Store."
              target="_blank"
              class="btn btn-outline-light w-100"
            >
              <i class="bi bi-chat-dots me-1"></i> Hablar con Jose
            </a>
          </div>
        </div>

        <!-- Jhon -->
        <div class="col-md-6 col-xl-3">
          <div class="contact-card h-100">
            <div class="icon-circle">
              <i class="bi bi-person"></i>
            </div>
            <h3 class="h6 fw-bold mt-3 mb-2">Jhon Quiroz</h3>
            <p class="small text-light-emphasis mb-2">
              Fundador, apoyo en funcionalidades, pruebas y organización del sistema.
            </p>
            <p class="mb-2">
              <span class="small text-uppercase text-secondary">Área</span><br />
              <span class="fw-semibold">Desarrollo y pruebas</span>
            </p>
            <p class="mb-3">
              <span class="small text-uppercase text-secondary">Rol</span><br />
              <span class="fw-semibold">Equipo PAPATO GAMES</span>
            </p>
            <a
              href="https://wa.me/59162623078?text=Hola%20GameZone%20Store%2C%20quiero%20hablar%20con%20Jhon."
              target="_blank"
              class="btn btn-outline-light w-100"
            >
              <i class="bi bi-chat-dots me-1"></i> Contactar a Jhon
            </a>
          </div>
        </div>

        <!-- Santiago -->
        <div class="col-md-6 col-xl-3">
          <div class="contact-card h-100">
            <div class="icon-circle">
              <i class="bi bi-person"></i>
            </div>
            <h3 class="h6 fw-bold mt-3 mb-2">Santiago Borqhues</h3>
            <p class="small text-light-emphasis mb-2">
              Fundador, apoyo en diseño visual, contenido y mejoras de experiencia de usuario.
            </p>
            <p class="mb-2">
              <span class="small text-uppercase text-secondary">Área</span><br />
              <span class="fw-semibold">Diseño y contenido</span>
            </p>
            <p class="mb-3">
              <span class="small text-uppercase text-secondary">Rol</span><br />
              <span class="fw-semibold">Equipo PAPATO GAMES</span>
            </p>
            <a
              href="https://wa.me/59162623078?text=Hola%20GameZone%20Store%2C%20quiero%20hablar%20con%20Santiago."
              target="_blank"
              class="btn btn-outline-light w-100"
            >
              <i class="bi bi-chat-dots me-1"></i> Contactar a Santiago
            </a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== FORMULARIO DE CONTACTO ===== -->
  <section class="section-light py-5">
    <div class="container">
      <div class="mb-4 text-center">
        <span class="badge bg-primary text-light fw-semibold mb-2">
          Formulario
        </span>
        <h2 class="fw-bold mb-1">Envíanos un mensaje</h2>
        <p class="text-secondary mb-0">
          Si prefieres escribirnos desde aquí, completa el formulario y describe
          tu consulta lo mejor posible.
        </p>
      </div>

      <div class="row g-4">
        <div class="col-lg-7">
          <div class="form-card">
            <form action="#" method="post" class="contact-form">
              <div class="row g-3">
                <div class="col-md-6">
                  <label for="nombre" class="form-label">Nombre completo</label>
                  <input
                    type="text"
                    class="form-control"
                    id="nombre"
                    name="nombre"
                    placeholder="Escribe tu nombre"
                    required
                  />
                </div>
                <div class="col-md-6">
                  <label for="correo" class="form-label">Correo electrónico</label>
                  <input
                    type="email"
                    class="form-control"
                    id="correo"
                    name="correo"
                    placeholder="tunombre@gmail.com"
                    required
                  />
                </div>
                <div class="col-md-6">
                  <label for="motivo" class="form-label">Motivo de contacto</label>
                  <select
                    id="motivo"
                    name="motivo"
                    class="form-select"
                    required
                  >
                    <option value="" selected disabled>Selecciona una opción</option>
                    <option>Quiero comprar un juego</option>
                    <option>Tengo dudas sobre un método de pago</option>
                    <option>Problema con un juego entregado</option>
                    <option>Otra consulta</option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label for="telefono" class="form-label">Número de WhatsApp</label>
                  <input
                    type="tel"
                    class="form-control"
                    id="telefono"
                    name="telefono"
                    placeholder="+591 ..."
                  />
                </div>

                <!-- Canal de contacto -->
                <div class="col-md-6">
                  <label for="canal_contacto" class="form-label">¿Cómo prefieres que te respondamos?</label>
                  <select
                    id="canal_contacto"
                    name="canal_contacto"
                    class="form-select"
                    required
                  >
                    <option value="" selected disabled>Selecciona una opción</option>
                    <option value="whatsapp">Por WhatsApp de la empresa</option>
                    <option value="email">Por correo electrónico</option>
                  </select>
                </div>

                <div class="col-12">
                  <label for="mensaje" class="form-label">Mensaje</label>
                  <textarea
                    id="mensaje"
                    name="mensaje"
                    rows="4"
                    class="form-control"
                    placeholder="Cuéntanos qué juego te interesa o cuál es tu consulta..."
                    required
                  ></textarea>
                </div>
                <div class="col-12 text-end">
                  <button type="submit" class="btn btn-primary-gz">
                    <i class="bi bi-send me-1"></i> Enviar mensaje
                  </button>
                </div>
              </div>
            </form>
            <p class="form-note small text-secondary mt-2 mb-0">
              Nota: Este formulario es parte del proyecto web. Para respuestas
              más rápidas, te recomendamos escribir directamente a nuestro WhatsApp.
            </p>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="info-card">
            <h3 class="h6 fw-bold mb-3">
              <i class="bi bi-geo-alt me-1"></i> Atención en Bolivia
            </h3>
            <p class="small text-secondary mb-2">
              PAPATO GAMES Store fue creado en
              <span class="fw-semibold">Cochabamba – Bolivia</span>,
              pero al ser una tienda digital atendemos a todo el país.
            </p>
            <p class="small text-secondary mb-3">
              No contamos con tienda física abierta al público.  
              Toda la atención, pagos y entregas se coordinan por internet.
            </p>

            <h4 class="h6 fw-bold mb-2">
              <i class="bi bi-controller me-1"></i> Redes de la tienda
            </h4>
            <ul class="list-unstyled small mb-3">
              <li class="mb-1">
                <i class="bi bi-instagram me-1"></i>
                Instagram tienda:
                <a
                  href="https://www.instagram.com/gam.ezonestore"
                  target="_blank"
                  class="contact-link"
                >
                  @gam.ezonestore
                </a>
              </li>
              <li class="mb-1">
                <i class="bi bi-tiktok me-1"></i>
                TikTok:
                <a
                  href="https://www.tiktok.com/@game.zone.store02"
                  target="_blank"
                  class="contact-link"
                >
                  @game.zone.store02
                </a>
              </li>
              <li class="mb-1">
                <i class="bi bi-youtube me-1"></i>
                YouTube:
                <a
                  href="https://www.youtube.com/@GameZoneStore-w4n"
                  target="_blank"
                  class="contact-link"
                >
                  PAPATO GAMES Store
                </a>
              </li>
              <li class="mb-1">
                <i class="bi bi-facebook me-1"></i>
                Facebook:
                <span class="contact-link">PAPATO GAMES Store</span>
              </li>
            </ul>

            <p class="small text-secondary mb-0">
              Si llegaste hasta aquí, gracias por confiar en nuestro proyecto.
              Esperamos poder ayudarte a conseguir tu próximo juego favorito.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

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
    href="https://wa.me/59162623078?text=Hola%20GameZone%20Store%2C%20vengo%20desde%20la%20p%C3%A1gina%20de%20contacto."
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
