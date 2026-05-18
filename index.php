<?php
include("config/seguridad_cliente.php");
?>
<?php
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PAPATOGAMES | Inicio</title>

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

  <!-- ESTILOS DEL INDEX -->
  <link rel="stylesheet" href="css/index.css" />
</head>
<body>

  <!-- ===== NAVBAR ===== -->
  <nav class="navbar navbar-expand-lg navbar-dark navbar-gz fixed-top">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center" href="index.php">
        <img
          src="logo img/PAPATO GAMES.png"
          alt="PAPATOGAMES"
          class="logo-navbar me-2"
        />
        <span class="fw-bold">PAPATOGAMES</span>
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
            <a class="nav-link active" href="index.php">Inicio</a>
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
            <a class="nav-link" href="carrito.php">
              <i class="bi bi-cart3"></i> Carrito
            </a>
          </li>
        </ul>

        <a
          href="https://wa.me/59162623078?text=Hola%20PAPATOGAMES%2C%20quiero%20m%C3%A1s%20informaci%C3%B3n%20sobre%20los%20juegos."
          target="_blank"
          class="btn btn-whatsapp ms-lg-3"
        >
          <i class="bi bi-whatsapp"></i> WhatsApp
        </a>
      </div>
    </div>
  </nav>

  <!-- ===== HERO + CARRUSEL ===== -->
  <header class="hero-section">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-6">
          <h1 class="display-4 fw-bold mb-3">
            Bienvenido a <span class="text-primary-gz">PAPATOGAMES</span>
          </h1>
          <p class="lead text-light-emphasis mb-4">
            Tu tienda virtual de videojuegos en Bolivia. Compra tus juegos
            digitales favoritos con métodos de pago locales y contáctanos
            directamente por WhatsApp
          </p>
          <div class="d-flex flex-wrap gap-3">
            <a href="productos.php" class="btn btn-primary-gz btn-lg">
              Ver catálogo <i class="bi bi-arrow-right-circle ms-1"></i>
            </a>
            <a href="#redes" class="btn btn-outline-light btn-lg">
              Ver nuestras redes
            </a>
          </div>
        </div>

        <div class="col-lg-6">
          <div
            id="carouselJuegos"
            class="carousel slide carousel-fade hero-carousel shadow-lg"
            data-bs-ride="carousel"
          >
            <div class="carousel-indicators">
              <button
                type="button"
                data-bs-target="#carouselJuegos"
                data-bs-slide-to="0"
                class="active"
                aria-current="true"
              ></button>
              <button
                type="button"
                data-bs-target="#carouselJuegos"
                data-bs-slide-to="1"
              ></button>
              <button
                type="button"
                data-bs-target="#carouselJuegos"
                data-bs-slide-to="2"
              ></button>
            </div>

            <div class="carousel-inner rounded-4">
              <div class="carousel-item active">
                <img
                  src="juegos img/RedDeadRedemptionII.jpg"
                  class="d-block w-100"
                  alt="Red Dead Redemption II"
                />
                <div class="carousel-caption">
                  <h5>Red Dead Redemption II</h5>
                  <p>Una aventura épica en el viejo oeste.</p>
                </div>
              </div>

              <div class="carousel-item">
                <img
                  src="juegos img/GTA5.jpg"
                  class="d-block w-100"
                  alt="GTA V"
                />
                <div class="carousel-caption">
                  <h5>Grand Theft Auto V</h5>
                  <p>Mundo abierto, acción y caos en Los Santos.</p>
                </div>
              </div>

              <div class="carousel-item">
                <img
                  src="juegos img/TheLegendofZeldaBreathofthewild.jpg"
                  class="d-block w-100"
                  alt="The Legend of Zelda"
                />
                <div class="carousel-caption">
                  <h5>The Legend of Zelda</h5>
                  <p>Exploración, aventura y libertad total.</p>
                </div>
              </div>
            </div>

            <button
              class="carousel-control-prev"
              type="button"
              data-bs-target="#carouselJuegos"
              data-bs-slide="prev"
            >
              <span class="carousel-control-prev-icon"></span>
            </button>

            <button
              class="carousel-control-next"
              type="button"
              data-bs-target="#carouselJuegos"
              data-bs-slide="next"
            >
              <span class="carousel-control-next-icon"></span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- ===== BANNER ===== -->
  <section class="banner-section py-5">
    <div class="container">
      <img
        src="banners/banner1.png"
        alt="Banner gamer"
        class="img-fluid rounded-4 shadow-lg"
      />
    </div>
  </section>

  <!-- ===== REDES ===== -->
  <section id="redes" class="section-light py-5">
    <div class="container text-center">
      <h2 class="fw-bold mb-3">Únete a nuestra comunidad Gamer</h2>
      <p class="text-secondary">
        Síguenos en nuestras redes sociales para enterarte de ofertas,
        nuevos lanzamientos y sorteos exclusivos.
      </p>

      <div class="row justify-content-center mt-4 g-4">
        <div class="col-6 col-md-3">
          <a
            href="https://www.facebook.com/search/top?q=GameZone%20Store"
            target="_blank"
            class="social-circle facebook"
          >
            <i class="bi bi-facebook"></i>
          </a>
          <p class="small mt-2 text-secondary">PAPATOGAMES</p>
        </div>

        <div class="col-6 col-md-3">
          <a
            href="https://www.instagram.com/gam.ezonestore/"
            target="_blank"
            class="social-circle instagram"
          >
            <i class="bi bi-instagram"></i>
          </a>
          <p class="small mt-2 text-secondary">@papatogames</p>
        </div>

        <div class="col-6 col-md-3">
          <a
            href="https://www.youtube.com/@GameZoneStore-w4n"
            target="_blank"
            class="social-circle youtube"
          >
            <i class="bi bi-youtube"></i>
          </a>
          <p class="small mt-2 text-secondary">PAPATOGAMES</p>
        </div>

        <div class="col-6 col-md-3">
          <a
            href="https://www.tiktok.com/@game.zone.store02"
            target="_blank"
            class="social-circle tiktok"
          >
            <i class="bi bi-tiktok"></i>
          </a>
          <p class="small mt-2 text-secondary">@papatogames.bo</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== BENEFICIOS ===== -->
  <section class="benefits-section py-5">
    <div class="container">
      <div class="text-center mb-4">
        <h2 class="fw-bold">¿Por qué elegir PAPATOGAMES?</h2>
        <p class="text-light-emphasis">
          Somos una tienda gamer pensada para Bolivia: pagos locales,
          atención rápida y catálogo seleccionado.
        </p>
      </div>

      <div class="row g-4 justify-content-center">
        <div class="col-md-4">
          <div class="benefit-card h-100">
            <i class="bi bi-controller"></i>
            <h3>Juegos digitales</h3>
            <p>
              Catálogo selecto de juegos para diferentes plataformas,
              con entrega rápida y soporte por WhatsApp.
            </p>
          </div>
        </div>

        <div class="col-md-4">
          <div class="benefit-card h-100">
            <i class="bi bi-shield-check"></i>
            <h3>Pagos seguros</h3>
            <p>
              Trabajamos con bancos y billeteras digitales conocidas
              en Bolivia para que compres con confianza.
            </p>
          </div>
        </div>

        <div class="col-md-4">
          <div class="benefit-card h-100">
            <i class="bi bi-whatsapp"></i>
            <h3>Atención rápida</h3>
            <p>
              Te atendemos por WhatsApp para resolver dudas,
              asesorarte y acompañarte en tu compra gamer.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== MÉTODOS DE PAGO ===== -->
  <section class="section-light section-pagos py-5">
    <div class="container text-center">
      <h2 class="fw-bold mb-3">Nuestros métodos de pago</h2>
      <p class="text-secondary mb-4">
        Aceptamos bancos y billeteras digitales para que puedas pagar
        desde cualquier parte de Bolivia.
      </p>

      <div
        id="carouselPagos"
        class="carousel slide mx-auto payment-carousel"
        data-bs-ride="carousel"
      >
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img
              src="pagos img/bancobisa.png"
              class="d-block w-100 payment-slide"
              alt="Banco BISA"
            />
          </div>
          <div class="carousel-item">
            <img
              src="pagos img/bancoBNB.png"
              class="d-block w-100 payment-slide"
              alt="Banco BNB"
            />
          </div>
          <div class="carousel-item">
            <img
              src="pagos img/bancofassil.png"
              class="d-block w-100 payment-slide"
              alt="Banco Fassil"
            />
          </div>
          <div class="carousel-item">
            <img
              src="pagos img/bancomercantilSantaCruz.png"
              class="d-block w-100 payment-slide"
              alt="Banco Mercantil Santa Cruz"
            />
          </div>
          <div class="carousel-item">
            <img
              src="pagos img/paypal.png"
              class="d-block w-100 payment-slide"
              alt="PayPal"
            />
          </div>
          <div class="carousel-item">
            <img
              src="pagos img/tigomoney.png"
              class="d-block w-100 payment-slide"
              alt="Tigo Money"
            />
          </div>
          <div class="carousel-item">
            <img
              src="pagos img/yape.png"
              class="d-block w-100 payment-slide"
              alt="Yape"
            />
          </div>
          <div class="carousel-item">
            <img
              src="pagos img/yolopago.png"
              class="d-block w-100 payment-slide"
              alt="Yolo Pago"
            />
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== FOOTER ===== -->
  <footer class="footer-main pt-5">
    <div class="container">
      <div class="row gy-4 align-items-center">
        <div class="col-md-4">
          <div class="footer-icon mb-2">
            <i class="bi bi-clock-history"></i>
          </div>
          <p class="mb-0">
            <strong>Horarios de atención:</strong> De Lunes a Domingo de
            9:30 a 21:30
          </p>
        </div>

        <div class="col-md-4">
          <div class="footer-icon mb-2">
            <i class="bi bi-whatsapp"></i>
          </div>
          <p class="mb-0">
            ¿Tienes dudas? Escríbenos al
            <a
              href="https://wa.me/59162623078?text=Hola%20PAPATOGAMES%2C%20tengo%20una%20consulta."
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
            alt="PAPATOGAMES"
            class="logo-footer mb-2"
          />
          <p class="mb-0">
            PAPATOGAMES, tu tienda virtual favorita en Bolivia.
          </p>
        </div>
      </div>

      <hr class="footer-divider my-4" />

      <div class="row gy-4 align-items-center">
        <div class="col-md-6">
          <h5 class="fw-bold mb-3">Nuestras Redes</h5>
          <div class="d-flex gap-3">
            <a
              href="https://www.facebook.com/search/top?q=GameZone%20Store"
              target="_blank"
              class="footer-social"
            >
              <i class="bi bi-facebook"></i>
            </a>
            <a
              href="https://www.instagram.com/gam.ezonestore/"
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
            <img src="pagos img/bancomercantilSantaCruz.png" alt="Mercantil Santa Cruz" class="payment-logo" />
            <img src="pagos img/paypal.png" alt="PayPal" class="payment-logo" />
            <img src="pagos img/tigomoney.png" alt="Tigo Money" class="payment-logo" />
            <img src="pagos img/yape.png" alt="Yape" class="payment-logo" />
            <img src="pagos img/yolopago.png" alt="Yolo Pago" class="payment-logo" />
          </div>
        </div>
      </div>
    </div>

    <div class="footer-bottom text-center py-3">
      <small>PAPATOGAMES &copy; 2025 - Todos los derechos reservados.</small>
    </div>
  </footer>

  <!-- ===== BOTÓN FLOTANTE WHATSAPP ===== -->
  <a
    href="https://wa.me/59162623078?text=Hola%20PAPATOGAMES%2C%20quiero%20hacer%20una%20consulta."
    target="_blank"
    class="whatsapp-float"
  >
    <i class="bi bi-whatsapp"></i>
  </a>

  <!-- BOOTSTRAP JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- TU JS -->
  <script src="js/app.js"></script>
</body>
</html>