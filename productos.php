<?php
include("config/seguridad_cliente.php");
?>
<?php
include("config/conexion.php");

$sqlJuegos = "
    SELECT 
        j.id_juego,
        j.nombre,
        j.precio,
        j.descripcion,
        j.detalle,
        j.imagen_principal,
        j.stock,
        j.vendidos,
        c.nombre_categoria,
        COALESCE(GROUP_CONCAT(p.nombre_plataforma SEPARATOR ' / '), 'PC') AS plataformas
    FROM juegos j
    INNER JOIN categorias c ON j.id_categoria = c.id_categoria
    LEFT JOIN juegos_plataformas jp ON j.id_juego = jp.id_juego
    LEFT JOIN plataformas p ON jp.id_plataforma = p.id_plataforma
    WHERE j.estado = 'activo'
    GROUP BY 
        j.id_juego,
        j.nombre,
        j.precio,
        j.descripcion,
        j.detalle,
        j.imagen_principal,
        j.stock,
        j.vendidos,
        c.nombre_categoria
    ORDER BY j.id_juego ASC
";

$juegos = mysqli_query($conn, $sqlJuegos);

if (!$juegos) {
    die("Error al cargar juegos: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>PAPATOGAMES | Tienda</title>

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

  <!-- ESTILOS DE LA TIENDA -->
  <link rel="stylesheet" href="css/productos.css" />
  <link rel="stylesheet" href="css/promociones_cliente.css" />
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
            <a class="nav-link" href="index.php">Inicio</a>
          </li>
          <li class="nav-item">
            <a class="nav-link active" href="productos.php">Tienda</a>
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
          href="https://wa.me/59162623078?text=Hola%20GameZone%20Store%2C%20quiero%20informaci%C3%B3n%20sobre%20un%20juego."
          target="_blank"
          class="btn btn-whatsapp ms-lg-3"
        >
          <i class="bi bi-whatsapp"></i> WhatsApp
        </a>
      </div>
    </div>
  </nav>
  <?php include("componentes/promociones_cliente.php"); ?>

  <!-- ===== HERO TIENDA ===== -->
  <header class="tienda-hero">
    <div class="container">
      <div class="row align-items-center g-3">
        <div class="col-lg-8">
          <h1 class="fw-bold mb-2">
            Catálogo de <span class="text-primary-gz">Juegos Digitales</span>
          </h1>
          <p class="mb-0 text-light-emphasis">
            Elige tu próximo juego, revisa la portada, el género y el precio.
            Cuando tengas tu selección, agrégala al carrito y contáctanos por WhatsApp
            para completar la compra.
          </p>
        </div>
        <div class="col-lg-4 text-lg-end">
          <span class="badge bg-warning text-dark fw-semibold me-2">
            Bs.
          </span>
          <span class="badge bg-light text-dark fw-semibold">
            Juegos 100% digitales
          </span>
        </div>
      </div>
    </div>
  </header>

  <!-- ===== BARRA DE FILTRO / BUSCADOR (estética, sin JS aún) ===== -->
  <section class="tienda-filtros">
    <div class="container">
      <div class="row g-3 align-items-center">
        <div class="col-md-4">
          <div class="input-group">
            <span class="input-group-text bg-dark border-0 text-light">
              <i class="bi bi-search"></i>
            </span>
            <input
              type="search"
              class="form-control form-control-dark"
              placeholder="Buscar juego..."
              aria-label="Buscar juego"
            >
          </div>
        </div>
        <div class="col-md-4">
          <select class="form-select form-select-dark">
            <option selected>Todos los géneros</option>
            <option>Acción / Aventura</option>
            <option>Mundo abierto</option>
            <option>Terror / Survival</option>
            <option>Plataformas / Indie</option>
            <option>Shooter</option>
          </select>
        </div>
        <div class="col-md-4 text-md-end">
          <select class="form-select form-select-dark d-inline-block w-auto me-2">
            <option selected>Todos</option>
            <option>PC</option>
            <option>PlayStation</option>
            <option>Xbox</option>
            <option>Nintendo</option>
          </select>
          <select class="form-select form-select-dark d-inline-block w-auto">
            <option selected>Ordenar por</option>
            <option>Precio: menor a mayor</option>
            <option>Precio: mayor a menor</option>
            <option>Más vendidos</option>
          </select>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== GRID DE PRODUCTOS DESDE MYSQL ===== -->
  <main class="tienda-main">
    <div class="container">
      <div class="row g-4">

        <?php while ($juego = mysqli_fetch_assoc($juegos)) { ?>
          <?php
            $idJuego = (int)$juego["id_juego"];
            $nombre = $juego["nombre"];
            $precio = (float)$juego["precio"];
            $descripcion = $juego["descripcion"];
            $detalle = $juego["detalle"];
            $imagen = $juego["imagen_principal"];
            $stock = (int)$juego["stock"];
            $vendidos = (int)$juego["vendidos"];
            $categoria = $juego["nombre_categoria"];
            $plataformas = $juego["plataformas"];
            $agotado = $stock <= 0;
          ?>

          <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
            <article
              class="card juego-card h-100 <?= $agotado ? 'juego-agotado' : ''; ?>"
              data-id="<?= $idJuego; ?>"
              data-nombre="<?= htmlspecialchars($nombre); ?>"
              data-genero="<?= htmlspecialchars($categoria); ?>"
              data-plataforma="<?= htmlspecialchars($plataformas); ?>"
              data-precio="<?= $precio; ?>"
              data-descripcion="<?= htmlspecialchars($descripcion); ?>"
              data-detalle="<?= htmlspecialchars($detalle); ?>"
              data-imagen="<?= htmlspecialchars($imagen); ?>"
              data-stock="<?= $stock; ?>"
              data-vendidos="<?= $vendidos; ?>"
            >
              <img
                src="<?= htmlspecialchars($imagen); ?>"
                class="card-img-top"
                alt="<?= htmlspecialchars($nombre); ?>"
              >

              <div class="card-body d-flex flex-column">
                <h5 class="card-title">
                  <?= htmlspecialchars($nombre); ?>
                </h5>

                <p class="card-text text-muted mb-1">
                  <?= htmlspecialchars($categoria); ?>
                </p>

                <p class="card-text precio">
                  Bs. <?= number_format($precio, 0); ?>
                </p>

                <p class="card-text small text-secondary flex-grow-1">
                  <?= htmlspecialchars($descripcion); ?>
                </p>

                <?php if ($agotado) { ?>
                  <div class="stock-badge stock-agotado mb-2">
                    <i class="bi bi-x-circle"></i>
                    Agotado
                  </div>
                <?php } else { ?>
                  <div class="stock-badge stock-disponible mb-2">
                    <i class="bi bi-box-seam"></i>
                    Stock: <?= $stock; ?>
                  </div>
                <?php } ?>

                <button
                  type="button"
                  class="btn btn-outline-light w-100 mt-2 btn-game-info"
                >
                  <i class="bi bi-info-circle me-1"></i> Ver información
                </button>

                <button
                  type="button"
                  class="btn btn-primary-gz w-100 mt-2 btn-add-cart"
                  data-id="<?= $idJuego; ?>"
                  data-nombre="<?= htmlspecialchars($nombre); ?>"
                  data-precio="<?= $precio; ?>"
                  data-imagen="<?= htmlspecialchars($imagen); ?>"
                  data-genero="<?= htmlspecialchars($categoria); ?>"
                  data-plataforma="<?= htmlspecialchars($plataformas); ?>"
                  data-stock="<?= $stock; ?>"
                  <?= $agotado ? 'disabled' : ''; ?>
                >
                  <?php if ($agotado) { ?>
                    <i class="bi bi-x-circle me-1"></i> Sin stock
                  <?php } else { ?>
                    <i class="bi bi-cart-plus me-1"></i> Agregar al carrito
                  <?php } ?>
                </button>
              </div>
            </article>
          </div>
        <?php } ?>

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
            alt="PAPATOGAMES"
            class="logo-footer mb-2"
          />
          <p class="mb-0">
              PAPATOGAMES, tu tienda virtual favorita en Bolivia.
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
            <img src="pagos img/tigomoney.png" alt="Tigo Money" class="payment-logo" />
            <img src="pagos img/bancomercantilSantaCurz.png" alt="Mercantil Santa Cruz" class="payment-logo" />
            <img src="pagos img/yape.png" alt="Yape" class="payment-logo" />
            <img src="pagos img/yolopago.png" alt="Yolo Pago" class="payment-logo" />
          </div>
        </div>
      </div>
    </div>

    <div class="footer-bottom text-center py-3">
      <small> PAPATOGAMES &copy; 2025 - Todos los derechos reservados.</small>
    </div>
  </footer>

  <!-- BOTÓN FLOTANTE WHATSAPP -->
  <a
    href="https://wa.me/59162623078?text=Hola%20GameZone%20Store%2C%20quiero%20hacer%20una%20consulta."
    target="_blank"
    class="whatsapp-float"
  >
    <i class="bi bi-whatsapp"></i>
  </a>

  <!-- BOOTSTRAP JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <!-- TU JS (luego aquí conectamos el carrito) -->
  <script src="js/app.js"></script>
  <script src="js/promociones_cliente.js"></script>
</body>
</html>
