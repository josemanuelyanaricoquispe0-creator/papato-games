<?php
include("config/seguridad_cliente.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>GameZone Store | Nuestra Historia</title>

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

  <!-- ESTILOS HISTORIA -->
  <link rel="stylesheet" href="css/historia.css" />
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
        <span class="fw-bold">PAPATO GAMES</span>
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
            <a class="nav-link active" href="historia.php">Historia</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="faq.php">Preguntas frecuentes</a>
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
          href="https://wa.me/59162623078?text=Hola%20GameZone%20Store%2C%20quiero%20saber%20m%C3%A1s%20sobre%20su%20historia."
          target="_blank"
          class="btn btn-whatsapp ms-lg-3"
        >
          <i class="bi bi-whatsapp"></i> WhatsApp
        </a>
      </div>
    </div>
  </nav>

  <!-- ===== HERO HISTORIA ===== -->
  <header class="historia-hero">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-7">
          <p class="hero-pretitle mb-1">Nuestra historia</p>
          <h1 class="display-5 fw-bold mb-3">
            La misión gamer de <span class="text-primary-gz">PAPATO GAMES</span>
          </h1>
          <p class="lead text-light-emphasis mb-3">
            PAPATO GAMES nació de una idea que empezó con
            <span class="fw-semibold">Jose Manuel Yanarico Quispe</span> y creció con la fuerza de
            <span class="fw-semibold">Jhon Quiroz</span> y
            <span class="fw-semibold">Santiago Borqhues</span>:
            crear una tienda digital gamer boliviana, segura, moderna y pensada para jugadores reales.
          </p>
          <p class="text-light-emphasis mb-0">
            Lo que antes era una pasión por pasar campañas, competir con amigos y descubrir mundos virtuales,
            se convirtió en un proyecto web con identidad propia, catálogo, carrito, pagos locales y una comunidad gamer en crecimiento.
          </p>
        </div>
        <div class="col-lg-5">
          <div class="hero-card text-center">
            <img
              src="logo img/PAPATO GAMES.png"
              alt="PAPATO GAMES"
              class="hero-logo mb-3"
            />
            <h2 class="h5 fw-bold mb-2">Fundadores</h2>
            <p class="small mb-1"><i class="bi bi-person-badge"></i> Jose Manuel Yanarico Quispe</p>
            <p class="small mb-1"><i class="bi bi-person-badge"></i> Jhon Quiroz</p>
            <p class="small mb-3"><i class="bi bi-person-badge"></i> Santiago Borqhues</p>
            <p class="small mb-0 text-light-emphasis">
              Equipo de estudiantes y gamers de Cochabamba – Bolivia, enfocados en convertir una idea universitaria en una experiencia digital profesional.
            </p>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- ===== SECCIÓN: LOS INICIOS ===== -->
  <section class="section-dark py-5">
    <div class="container">
      <div class="row g-4 align-items-center">
        <div class="col-lg-6">
          <h2 class="fw-bold mb-3">Todo comenzó con una pregunta simple...</h2>
          <p class="text-light-emphasis">
            Después de tantas partidas, recomendaciones entre amigos y búsquedas de juegos digitales, apareció una duda que cambió todo:
            <span class="fw-semibold">“¿por qué no crear una tienda gamer hecha por nosotros, para gente como nosotros?”</span>.
          </p>
          <p class="text-light-emphasis">
            Jose tomó la iniciativa de darle forma a la idea. Luego, Jhon y Santiago se sumaron para fortalecer el proyecto con nuevas funciones,
            mejor organización, pruebas, diseño y una visión más grande: no hacer una página más, sino una tienda con personalidad, confianza y estilo gamer.
          </p>
          <p class="text-light-emphasis mb-0">
            Así nació PAPATO GAMES: una mezcla de pasión por los videojuegos, ganas de aprender programación web y el objetivo de demostrar que en Bolivia también se pueden construir sistemas modernos.
          </p>
        </div>
        <div class="col-lg-6">
          <div class="story-highlight">
            <p class="small text-uppercase text-warning mb-2">Cochabamba, Bolivia</p>
            <h3 class="h5 fw-bold mb-2">De jugadores a desarrolladores</h3>
            <p class="mb-0 text-light-emphasis">
              La idea fue creciendo entre clases, tareas, reuniones y pruebas de código. Cada sección del sitio fue pensada como una parte real de una tienda:
              catálogo, carrito, contacto, preguntas frecuentes, métodos de pago y una historia que representa al equipo.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== LÍNEA DE TIEMPO ===== -->
  <section class="section-light py-5">
    <div class="container">
      <div class="text-center mb-4">
        <h2 class="fw-bold mb-2">Línea de tiempo de PAPATO GAMES</h2>
        <p class="text-secondary mb-0">
          Momentos clave que transformaron una idea gamer en una tienda virtual con estilo propio.
        </p>
      </div>

      <div class="timeline">
        <div class="timeline-item">
          <div class="timeline-badge"><span>Inicio</span></div>
          <div class="timeline-card">
            <h3 class="h5 fw-bold">La chispa gamer</h3>
            <p class="mb-0">
              Todo empezó con la pasión por los videojuegos: historias épicas, mundos abiertos, terror, aventura y clásicos que marcaron generaciones.
              De ahí nació la idea de crear un espacio donde comprar juegos digitales fuera más fácil, rápido y confiable.
            </p>
          </div>
        </div>

        <div class="timeline-item">
          <div class="timeline-badge"><span>Idea</span></div>
          <div class="timeline-card">
            <h3 class="h5 fw-bold">Jose convierte la idea en proyecto</h3>
            <p class="mb-0">
              Jose Manuel Yanarico Quispe empezó a organizar la base del sitio: identidad, páginas principales, catálogo gamer y una experiencia visual oscura,
              moderna y llamativa. La meta era que PAPATO GAMES no pareciera una tarea simple, sino una tienda con marca propia.
            </p>
          </div>
        </div>

        <div class="timeline-item">
          <div class="timeline-badge"><span>Equipo</span></div>
          <div class="timeline-card">
            <h3 class="h5 fw-bold">Jhon y Santiago se unen a la misión</h3>
            <p class="mb-0">
              Con Jhon Quiroz y Santiago Borqhues, el proyecto ganó más fuerza. El equipo comenzó a revisar detalles, mejorar secciones, ordenar contenido,
              pensar en funcionalidades y preparar el camino para convertir el frontend en un sistema PHP con base de datos.
            </p>
          </div>
        </div>

        <div class="timeline-item">
          <div class="timeline-badge"><span>Web</span></div>
          <div class="timeline-card">
            <h3 class="h5 fw-bold">Nace la primera versión visual</h3>
            <p class="mb-0">
              Se construyeron páginas como Inicio, Tienda, Historia, Preguntas frecuentes, Contacto y Carrito. También se integraron imágenes, pagos locales,
              botones de WhatsApp y un diseño responsive pensado para computadoras y celulares.
            </p>
          </div>
        </div>

        <div class="timeline-item">
          <div class="timeline-badge"><span>Futuro</span></div>
          <div class="timeline-card">
            <h3 class="h5 fw-bold">De página estática a sistema completo</h3>
            <p class="mb-0">
              El siguiente paso es grande: pasar de HTML a PHP, usar MySQL, crear login con 2FA, favoritos, ventas, carrito real y panel administrativo.
              PAPATO GAMES apunta a ser un proyecto completo, defendible y con nivel profesional.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== VISIÓN Y VALORES ===== -->
  <section class="section-dark py-5">
    <div class="container">
      <div class="text-center mb-4">
        <h2 class="fw-bold mb-2">Nuestra visión como equipo</h2>
        <p class="text-light-emphasis mb-0">
          PAPATO GAMES Store no solo busca vender juegos digitales. Busca demostrar creatividad, trabajo en equipo, seguridad y una experiencia gamer bien diseñada.
        </p>
      </div>

      <div class="row g-4">
        <div class="col-md-4">
          <div class="valor-card h-100">
            <i class="bi bi-controller"></i>
            <h3>Pasión gamer</h3>
            <p>
              Elegimos este tema porque entendemos lo que busca un jugador: rapidez, confianza, buenos precios, variedad y una tienda que se sienta parte de la comunidad.
            </p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="valor-card h-100">
            <i class="bi bi-shield-lock"></i>
            <h3>Compra segura</h3>
            <p>
              La tienda está pensada para crecer con autenticación, roles, ventas registradas, favoritos, carrito y métodos de pago conocidos para usuarios bolivianos.
            </p>
          </div>
        </div>
        <div class="col-md-4">
          <div class="valor-card h-100">
            <i class="bi bi-code-slash"></i>
            <h3>Mejora constante</h3>
            <p>
              Cada avance del proyecto representa una mejora: mejor diseño, mejor código, mejor estructura y más funcionalidades para defenderlo con seguridad.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== EL FUTURO ===== -->
  <section class="section-light py-5">
    <div class="container">
      <div class="row g-4 align-items-center">
        <div class="col-lg-7">
          <h2 class="fw-bold mb-3">¿Qué sigue para PAPATO GAMES?</h2>
          <p class="text-secondary">
            El objetivo es evolucionar este diseño hacia un sistema web completo con PHP y MySQL: usuarios, administrador, productos, categorías, ventas,
            favoritos, carrito y autenticación segura con 2FA.
          </p>
          <p class="text-secondary">
            Jose, Jhon y Santiago quieren que esta tienda no sea solamente bonita, sino también funcional, ordenada y preparada para una defensa técnica.
            La idea es que cada integrante pueda explicar una parte del proyecto y demostrar trabajo colaborativo real.
          </p>
          <p class="text-secondary mb-0">
            PAPATO GAMES representa algo claro:
            <span class="fw-semibold">cuando la pasión gamer se une con programación, diseño y trabajo en equipo, una tarea puede convertirse en una marca.</span>
          </p>
        </div>
        <div class="col-lg-5">
          <div class="future-card">
            <h3 class="h5 fw-bold mb-3">“De gamers para gamers”</h3>
            <p class="mb-3 text-secondary">
              Esa frase resume la esencia del proyecto. No se trata solo de vender juegos, sino de crear confianza, comunidad y una experiencia digital que se sienta auténtica.
            </p>
            <p class="mb-0 small text-secondary">
              Esta es solo la primera versión. Lo siguiente será convertir PAPATO GAMES en un sistema dinámico con base de datos y funciones reales.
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
              href="https://wa.me/59162623078?text=Hola%20GameZone%20Store%2C%20quiero%20saber%20m%C3%A1s%20sobre%20sus%20juegos."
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
            PAPATO GAMES , tu tienda virtual favorita en Bolivia.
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
      <small> PAPATO GAMES  &copy; 2025 - Todos los derechos reservados.</small>
    </div>
  </footer>

  <!-- BOTÓN FLOTANTE WHATSAPP -->
  <a
    href="https://wa.me/59162623078?text=Hola%20GameZone%20Store%2C%20acabo%20de%20leer%20su%20historia%20%F0%9F%98%8E"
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
