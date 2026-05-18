<?php
include("config/seguridad_cliente.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PAPATO GAMES  | Preguntas frecuentes</title>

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

  <!-- ESTILOS FAQ -->
  <link rel="stylesheet" href="css/faq.css" />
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
        <span class="fw-bold">GameZone Store</span>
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
            <a class="nav-link active" href="faq.php">Preguntas frecuentes</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="contacto.php">Contactos</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="carrito.php">
              <i class="bi bi-cart3"></i> Carrito
            </a>
          </li>
        </ul>

        <a
          href="https://wa.me/59162623078?text=Hola%20GameZone%20Store%2C%20tengo%20una%20pregunta."
          target="_blank"
          class="btn btn-whatsapp ms-lg-3"
        >
          <i class="bi bi-whatsapp"></i> WhatsApp
        </a>
      </div>
    </div>
  </nav>

  <!-- ===== HERO FAQ ===== -->
  <header class="faq-hero">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <p class="hero-pretitle mb-1">Centro de ayuda</p>
          <h1 class="display-6 fw-bold mb-3">
            Preguntas frecuentes de
            <span class="text-primary-gz">PAPATO GAMES</span>
          </h1>
          <p class="lead text-light-emphasis mb-3">
            Antes de escribirnos, revisa estas respuestas. Aquí explicamos cómo
            funcionan las compras digitales, los pagos, la entrega de juegos
            y el soporte por WhatsApp.
          </p>
          <p class="text-light-emphasis mb-0">
            Si después de leer sigues con dudas, no pasa nada:
            estamos a un mensaje de distancia.
          </p>
        </div>
        <div class="col-lg-5">
          <div class="faq-hero-card">
            <div class="d-flex align-items-center mb-3">
              <div class="icon-circle me-3">
                <i class="bi bi-question-lg"></i>
              </div>
              <div>
                <p class="mb-0 small text-uppercase text-warning fw-semibold">
                  ¿Tienes alguna duda?
                </p>
                <p class="mb-0 small text-light-emphasis">
                  Escríbenos por WhatsApp y te ayudamos paso a paso.
                </p>
              </div>
            </div>
            <a
              href="https://wa.me/59162623078?text=Hola%20GameZone%20Store%2C%20tengo%20una%20consulta%20sobre%20los%20juegos."
              target="_blank"
              class="btn btn-primary-gz w-100 mb-2"
            >
              <i class="bi bi-whatsapp me-1"></i> Preguntar por WhatsApp
            </a>
            <p class="small mb-0 text-light-emphasis text-center">
              Horario de atención:
              <span class="fw-semibold">Lunes a Domingo de 9:30 a 21:30</span>
            </p>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- ===== SECCIÓN GENERAL ===== -->
  <section class="section-dark py-5">
    <div class="container">
      <div class="mb-4 text-center">
        <span class="badge bg-warning text-dark fw-semibold mb-2">
          Preguntas generales
        </span>
        <h2 class="fw-bold mb-1">Sobre PAPATO GAMES</h2>
        <p class="text-light-emphasis mb-0">
          Lo básico que necesitas saber antes de hacer tu primera compra.
        </p>
      </div>

      <div class="accordion accordion-gz" id="faqGeneral">

        <!-- P1 -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="gen-1-heading">
            <button
              class="accordion-button"
              type="button"
              data-bs-toggle="collapse"
              data-bs-target="#gen-1"
              aria-expanded="true"
              aria-controls="gen-1"
            >
              <span><i class="bi bi-controller me-2"></i> ¿Qué es PAPATO GAMES Store?</span>
            </button>
          </h2>
          <div
            id="gen-1"
            class="accordion-collapse collapse show"
            aria-labelledby="gen-1-heading"
            data-bs-parent="#faqGeneral"
          >
            <div class="accordion-body">
              <p class="mb-0">
                <span class="fw-semibold">PAPATO GAMES</span> es una tienda
                virtual boliviana de <span class="fw-semibold">juegos 100% digitales</span>.
                No vendemos discos físicos: todos nuestros productos son códigos,
                cuentas o licencias que se activan en plataformas oficiales
                (como Steam, Epic Games, etc.) según el juego.
              </p>
            </div>
          </div>
        </div>

        <!-- P2 -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="gen-2-heading">
            <button
              class="accordion-button collapsed"
              type="button"
              data-bs-toggle="collapse"
              data-bs-target="#gen-2"
              aria-expanded="false"
              aria-controls="gen-2"
            >
              <span><i class="bi bi-geo-alt me-2"></i> ¿En qué ciudad se encuentra PAPATO GAMES?</span>
            </button>
          </h2>
          <div
            id="gen-2"
            class="accordion-collapse collapse"
            aria-labelledby="gen-2-heading"
            data-bs-parent="#faqGeneral"
          >
            <div class="accordion-body">
              <p class="mb-0">
                Somos un proyecto creado en
                <span class="fw-semibold">Cochabamba – Bolivia</span>,
                por estudiantes de Ingeniería de Sistemas Informáticos de la
                Universidad del Valle. Sin embargo, al ser una tienda digital,
                atendemos a clientes de todo el país a través de internet.
              </p>
            </div>
          </div>
        </div>

        <!-- P3 -->
        <div class="accordion-item">
          <h2 class="accordion-header" id="gen-3-heading">
            <button
              class="accordion-button collapsed"
              type="button"
              data-bs-toggle="collapse"
              data-bs-target="#gen-3"
              aria-expanded="false"
              aria-controls="gen-3"
            >
              <span><i class="bi bi-people me-2"></i> ¿Quiénes son los creadores de la tienda?</span>
            </button>
          </h2>
          <div
            id="gen-3"
            class="accordion-collapse collapse"
            aria-labelledby="gen-3-heading"
            data-bs-parent="#faqGeneral"
          >
            <div class="accordion-body">
              <p class="mb-0">
                La tienda fue creada por
                <span class="fw-semibold">Jose Manuel Yanarico Quispe</span>,
                <span class="fw-semibold">Jhon Quiroz</span> y
                <span class="fw-semibold">Santiago Borqhues</span>,
                gamers de corazón y estudiantes de programación. El proyecto
                nació como trabajo final de la materia
                <span class="fw-semibold">Programación Web I</span>, pero la idea
                es que siga creciendo más allá de la universidad.
              </p>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- ===== SECCIÓN COMPRAS Y PAGOS ===== -->
  <section class="section-light py-5">
    <div class="container">
      <div class="mb-4 text-center">
        <span class="badge bg-primary text-light fw-semibold mb-2">
          Compras y pagos
        </span>
        <h2 class="fw-bold mb-1">¿Cómo compro un juego?</h2>
        <p class="text-secondary mb-0">
          Pasos sencillos para elegir tu juego, pagar y recibirlo sin complicaciones.
        </p>
      </div>

      <div class="row g-4">
        <div class="col-lg-7">
          <div class="accordion accordion-gz" id="faqPagos">

            <!-- P1 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="pay-1-heading">
                <button
                  class="accordion-button"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#pay-1"
                  aria-expanded="true"
                  aria-controls="pay-1"
                >
                  <span><i class="bi bi-bag-check me-2"></i> ¿Cuál es el proceso para comprar?</span>
                </button>
              </h2>
              <div
                id="pay-1"
                class="accordion-collapse collapse show"
                aria-labelledby="pay-1-heading"
                data-bs-parent="#faqPagos"
              >
                <div class="accordion-body">
                  <ol class="mb-0 ps-3">
                    <li>Entra a la sección <span class="fw-semibold">Tienda</span> y revisa el catálogo.</li>
                    <li>Haz clic en <span class="fw-semibold">“Agregar al carrito”</span> en los juegos que te interesen.</li>
                    <li>Ve a la página <span class="fw-semibold">Carrito</span> y revisa tu lista final.</li>
                    <li>Contáctanos por WhatsApp para coordinar el pago y la entrega digital.</li>
                  </ol>
                </div>
              </div>
            </div>

            <!-- P2 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="pay-2-heading">
                <button
                  class="accordion-button collapsed"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#pay-2"
                  aria-expanded="false"
                  aria-controls="pay-2"
                >
                  <span><i class="bi bi-credit-card-2-front me-2"></i> ¿Qué métodos de pago aceptan?</span>
                </button>
              </h2>
              <div
                id="pay-2"
                class="accordion-collapse collapse"
                aria-labelledby="pay-2-heading"
                data-bs-parent="#faqPagos"
              >
                <div class="accordion-body">
                  <p class="mb-2">
                    Trabajamos con métodos de pago conocidos en Bolivia:
                  </p>
                  <ul class="mb-0 ps-3">
                    <li>Bancos: BISA, BNB, Fassil, Mercantil Santa Cruz.</li>
                    <li>Billeteras digitales: Tigo Money, Yape, Yolo Pago.</li>
                    <li>Pagos internacionales seleccionados por <span class="fw-semibold">PayPal</span>.</li>
                  </ul>
                </div>
              </div>
            </div>

            <!-- P3 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="pay-3-heading">
                <button
                  class="accordion-button collapsed"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#pay-3"
                  aria-expanded="false"
                  aria-controls="pay-3"
                >
                  <span><i class="bi bi-cash-coin me-2"></i> ¿Los precios están en bolivianos?</span>
                </button>
              </h2>
              <div
                id="pay-3"
                class="accordion-collapse collapse"
                aria-labelledby="pay-3-heading"
                data-bs-parent="#faqPagos"
              >
                <div class="accordion-body">
                  <p class="mb-0">
                    Sí. Todos los precios de la tienda están expresados en
                    <span class="fw-semibold">bolivianos (Bs.)</span> para que
                    puedas saber exactamente cuánto vas a pagar sin hacer
                    conversiones complicadas.
                  </p>
                </div>
              </div>
            </div>

            <!-- P4 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="pay-4-heading">
                <button
                  class="accordion-button collapsed"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#pay-4"
                  aria-expanded="false"
                  aria-controls="pay-4"
                >
                  <span><i class="bi bi-shield-check me-2"></i> ¿Es seguro pagarles?</span>
                </button>
              </h2>
              <div
                id="pay-4"
                class="accordion-collapse collapse"
                aria-labelledby="pay-4-heading"
                data-bs-parent="#faqPagos"
              >
                <div class="accordion-body">
                  <p class="mb-0">
                    Sí. Utilizamos cuentas oficiales en bancos y billeteras
                    digitales, y siempre te enviamos comprobante. Además,
                    durante todo el proceso estamos en contacto por WhatsApp
                    para que puedas ver cada paso con transparencia.
                  </p>
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- Tarjeta lateral -->
        <div class="col-lg-5">
          <div class="pay-card">
            <h3 class="h6 fw-bold mb-3">
              <i class="bi bi-bank2 me-1"></i> Métodos de pago disponibles
            </h3>
            <p class="small text-secondary mb-2">
              Estos son algunos de los íconos que verás en el pie de página
              como recordatorio de los métodos que aceptamos:
            </p>
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
              <span class="pay-badge">BISA</span>
              <span class="pay-badge">BNB</span>
              <span class="pay-badge">Fassil</span>
              <span class="pay-badge">MSC</span>
              <span class="pay-badge">Tigo Money</span>
              <span class="pay-badge">Yape</span>
              <span class="pay-badge">Yolo Pago</span>
              <span class="pay-badge">PayPal</span>
            </div>
            <p class="small text-secondary mb-0">
              Si tienes un método distinto, puedes consultarnos por WhatsApp
              para ver si es posible coordinar el pago de otra manera.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== ENTREGA Y SOPORTE ===== -->
  <section class="section-dark py-5">
    <div class="container">
      <div class="mb-4 text-center">
        <span class="badge bg-info text-dark fw-semibold mb-2">
          Entrega digital y soporte
        </span>
        <h2 class="fw-bold mb-1">Después de pagar, ¿qué pasa?</h2>
        <p class="text-light-emphasis mb-0">
          Aquí respondemos lo que todos quieren saber: ¿cuándo recibo mi juego?,
          ¿cómo se activa?, ¿qué pasa si tengo un problema?
        </p>
      </div>

      <div class="row g-4">
        <div class="col-lg-6">
          <div class="accordion accordion-gz" id="faqEntrega">

            <!-- P1 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="del-1-heading">
                <button
                  class="accordion-button"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#del-1"
                  aria-expanded="true"
                  aria-controls="del-1"
                >
                  <span><i class="bi bi-send-check me-2"></i> ¿En cuánto tiempo me entregan el juego?</span>
                </button>
              </h2>
              <div
                id="del-1"
                class="accordion-collapse collapse show"
                aria-labelledby="del-1-heading"
                data-bs-parent="#faqEntrega"
              >
                <div class="accordion-body">
                  <p class="mb-0">
                    Normalmente la entrega se realiza
                    <span class="fw-semibold">entre 5 y 30 minutos</span>
                    después de confirmado el pago, dependiendo del juego y la
                    plataforma. En horarios pico o muy noche, el tiempo puede
                    variar, pero siempre te avisamos por WhatsApp.
                  </p>
                </div>
              </div>
            </div>

            <!-- P2 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="del-2-heading">
                <button
                  class="accordion-button collapsed"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#del-2"
                  aria-expanded="false"
                  aria-controls="del-2"
                >
                  <span><i class="bi bi-key me-2"></i> ¿Cómo recibo exactamente mi juego?</span>
                </button>
              </h2>
              <div
                id="del-2"
                class="accordion-collapse collapse"
                aria-labelledby="del-2-heading"
                data-bs-parent="#faqEntrega"
              >
                <div class="accordion-body">
                  <p class="mb-0">
                    Te enviamos por WhatsApp el
                    <span class="fw-semibold">código de activación, cuenta o
                    instrucciones</span> según el tipo de producto.  
                    Siempre se envía con una guía breve para que puedas activar
                    el juego sin perderte.
                  </p>
                </div>
              </div>
            </div>

            <!-- P3 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="del-3-heading">
                <button
                  class="accordion-button collapsed"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#del-3"
                  aria-expanded="false"
                  aria-controls="del-3"
                >
                  <span><i class="bi bi-bug me-2"></i> ¿Qué pasa si tengo problemas al activar el juego?</span>
                </button>
              </h2>
              <div
                id="del-3"
                class="accordion-collapse collapse"
                aria-labelledby="del-3-heading"
                data-bs-parent="#faqEntrega"
              >
                <div class="accordion-body">
                  <p class="mb-0">
                    No te preocupes, no te dejamos solo.  
                    Te ayudamos por WhatsApp paso a paso hasta que el juego quede
                    funcionando. En caso de que el problema sea del código o
                    la cuenta, revisamos la situación y buscamos una solución
                    justa según cada caso.
                  </p>
                </div>
              </div>
            </div>

            <!-- P4 -->
            <div class="accordion-item">
              <h2 class="accordion-header" id="del-4-heading">
                <button
                  class="accordion-button collapsed"
                  type="button"
                  data-bs-toggle="collapse"
                  data-bs-target="#del-4"
                  aria-expanded="false"
                  aria-controls="del-4"
                >
                  <span><i class="bi bi-arrow-counterclockwise me-2"></i> ¿Puedo pedir reembolso?</span>
                </button>
              </h2>
              <div
                id="del-4"
                class="accordion-collapse collapse"
                aria-labelledby="del-4-heading"
                data-bs-parent="#faqEntrega"
              >
                <div class="accordion-body">
                  <p class="mb-0">
                    Al ser productos digitales,
                    <span class="fw-semibold">no se manejan reembolsos
                    automáticos</span> una vez entregado el código o cuenta.  
                    Sin embargo, si hay un problema real con el producto,
                    revisamos el caso contigo para encontrar la mejor solución
                    posible.
                  </p>
                </div>
              </div>
            </div>

          </div>
        </div>

        <!-- tarjeta lateral -->
        <div class="col-lg-6">
          <div class="support-card">
            <h3 class="h6 fw-bold mb-2">
              <i class="bi bi-headset me-1"></i> Soporte gamer a tu medida
            </h3>
            <p class="small text-light-emphasis mb-3">
              No somos un bot automático: detrás de PAPATO GAMES hay personas
              que también juegan, también se frustran cuando algo no funciona
              y entienden lo que es querer jugar YA.
            </p>
            <ul class="small text-light-emphasis mb-0 ps-3">
              <li>Te ayudamos a crear cuentas nuevas si hace falta.</li>
              <li>Te orientamos si no sabes si tu PC puede correr el juego.</li>
              <li>Te damos recomendaciones honestas según lo que te gusta.</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== CTA FINAL ===== -->
  <section class="section-light py-5">
    <div class="container">
      <div class="cta-card text-center">
        <h2 class="fw-bold mb-2">¿No encontraste tu respuesta?</h2>
        <p class="text-secondary mb-3">
          Si todavía tienes dudas sobre algún juego, método de pago o proceso
          de compra, escríbenos y te respondemos lo antes posible.
        </p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
          <a
            href="https://wa.me/59162623078?text=Hola%20GameZone%20Store%2C%20tengo%20una%20pregunta%20extra%20de%20la%20p%C3%A1gina%20FAQ."
            target="_blank"
            class="btn btn-primary-gz"
          >
            <i class="bi bi-whatsapp me-1"></i> Preguntar por WhatsApp
          </a>
          <a href="contacto.php" class="btn btn-outline-dark">
            <i class="bi bi-envelope-open me-1"></i> Ir al formulario de contacto
          </a>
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
            PAPATO GAMES, tu tienda virtual favorita en Bolivia.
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
      <small>PAPATO GAMES  &copy; 2025 - Todos los derechos reservados.</small>
    </div>
  </footer>

  <!-- BOTÓN FLOTANTE WHATSAPP -->
  <a
    href="https://wa.me/59162623078?text=Hola%20GameZone%20Store%2C%20le%C3%AD%20sus%20preguntas%20frecuentes%20pero%20tengo%20otra%20duda."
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
