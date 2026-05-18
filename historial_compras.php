<?php
include("config/seguridad_cliente.php");
include("config/conexion.php");

function formatoFechaHora($fecha) {
    if (!$fecha) return "Sin fecha";
    return date("d/m/Y - H:i", strtotime($fecha));
}

$idUsuario = (int)$_SESSION["id_usuario"];
$nombreCliente = $_SESSION["nombre"] ?? "Cliente";
$correoCliente = $_SESSION["correo"] ?? "";

$filtroFecha = $_GET["fecha"] ?? "todos";
$estadoFiltro = $_GET["estado"] ?? "todos";
$ordenFiltro = $_GET["orden"] ?? "reciente";
$fechaInicio = $_GET["fecha_inicio"] ?? "";
$fechaFin = $_GET["fecha_fin"] ?? "";

$where = "WHERE v.id_usuario = $idUsuario";

if ($estadoFiltro !== "todos" && in_array($estadoFiltro, ["pendiente", "realizada", "cancelada"])) {
    $estadoSeguro = mysqli_real_escape_string($conn, $estadoFiltro);
    $where .= " AND v.estado = '$estadoSeguro'";
}

$hoy = date("Y-m-d");

if ($filtroFecha === "hoy") {
    $where .= " AND DATE(v.fecha_venta) = CURDATE()";
} elseif ($filtroFecha === "ayer") {
    $where .= " AND DATE(v.fecha_venta) = DATE_SUB(CURDATE(), INTERVAL 1 DAY)";
} elseif ($filtroFecha === "semana") {
    $where .= " AND v.fecha_venta >= DATE_SUB(NOW(), INTERVAL 7 DAY)";
} elseif ($filtroFecha === "mes") {
    $where .= " AND v.fecha_venta >= DATE_SUB(NOW(), INTERVAL 1 MONTH)";
} elseif ($filtroFecha === "anio") {
    $where .= " AND v.fecha_venta >= DATE_SUB(NOW(), INTERVAL 1 YEAR)";
} elseif ($filtroFecha === "personalizado") {
    if ($fechaInicio !== "") {
        $fechaInicioSeguro = mysqli_real_escape_string($conn, $fechaInicio);
        $where .= " AND DATE(v.fecha_venta) >= '$fechaInicioSeguro'";
    }

    if ($fechaFin !== "") {
        $fechaFinSeguro = mysqli_real_escape_string($conn, $fechaFin);
        $where .= " AND DATE(v.fecha_venta) <= '$fechaFinSeguro'";
    }
}

$orderBy = "ORDER BY v.fecha_venta DESC";

if ($ordenFiltro === "antiguo") {
    $orderBy = "ORDER BY v.fecha_venta ASC";
} elseif ($ordenFiltro === "mayor") {
    $orderBy = "ORDER BY v.total DESC";
} elseif ($ordenFiltro === "menor") {
    $orderBy = "ORDER BY v.total ASC";
}

$sqlVentas = "
    SELECT 
        v.id_venta,
        v.total,
        v.metodo_pago,
        v.estado,
        v.observacion,
        v.fecha_venta,
        v.fecha_finalizada
    FROM ventas v
    $where
    $orderBy
";

$ventas = mysqli_query($conn, $sqlVentas);

$sqlResumen = "
    SELECT 
        COUNT(*) AS total_pedidos,
        SUM(CASE WHEN estado = 'pendiente' THEN 1 ELSE 0 END) AS pendientes,
        SUM(CASE WHEN estado = 'realizada' THEN 1 ELSE 0 END) AS realizadas,
        SUM(CASE WHEN estado = 'cancelada' THEN 1 ELSE 0 END) AS canceladas,
        COALESCE(SUM(CASE WHEN estado = 'realizada' THEN total ELSE 0 END), 0) AS total_pagado,
        COALESCE(SUM(CASE WHEN estado = 'pendiente' THEN total ELSE 0 END), 0) AS total_pendiente
    FROM ventas
    WHERE id_usuario = $idUsuario
";

$resumenQuery = mysqli_query($conn, $sqlResumen);
$resumen = mysqli_fetch_assoc($resumenQuery);

$totalPedidos = $resumen["total_pedidos"] ?? 0;
$totalPendientes = $resumen["pendientes"] ?? 0;
$totalRealizadas = $resumen["realizadas"] ?? 0;
$totalCanceladas = $resumen["canceladas"] ?? 0;
$totalPagado = $resumen["total_pagado"] ?? 0;
$totalPendienteMonto = $resumen["total_pendiente"] ?? 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>PAPATO GAMES | Historial de compras</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap / Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Tus estilos -->
    <link rel="stylesheet" href="css/carrito.css">
    <link rel="stylesheet" href="css/historial_compras.css">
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
          <a class="nav-link" href="carrito.php">
            <i class="bi bi-cart3"></i> Carrito
          </a>
        </li>
      </ul>

      <div class="cliente-actions-navbar">

        <a href="historial_compras.php" class="btn-history-cliente active-history-btn">
          <span class="btn-icon">
            <i class="bi bi-clock-history"></i>
          </span>
          <span class="btn-text">
            <small>Mis compras</small>
            Historial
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
          href="https://wa.me/59162623078?text=Hola%20Papato%20Games%2C%20quiero%20consultar%20sobre%20mis%20compras."
          target="_blank"
          class="btn btn-whatsapp btn-whatsapp-cart"
        >
          <i class="bi bi-whatsapp"></i> WhatsApp
        </a>

      </div>

    </div>
  </div>
</nav>

<main class="history-page">

    <!-- HERO -->
    <section class="history-hero">
        <div class="history-hero-content">
            <p class="history-kicker">Panel del cliente</p>
            <h1>Historial de compras</h1>
            <p>
                Revisa tus pedidos, juegos comprados, estados, fechas y montos.
                Puedes filtrar por día, semana, mes, año o elegir tus propias fechas.
            </p>

            <div class="history-client-box">
                <div class="history-client-avatar">
                    <?= strtoupper(substr($nombreCliente, 0, 1)); ?>
                </div>

                <div>
                    <strong><?= htmlspecialchars($nombreCliente); ?></strong>
                    <span><?= htmlspecialchars($correoCliente); ?></span>
                </div>
            </div>
        </div>

        <div class="history-help-card">
            <i class="bi bi-headset"></i>
            <h2>¿Tienes dudas?</h2>
            <p>Si una compra aparece pendiente, escríbenos para completar el pago.</p>
            <a href="https://wa.me/59162623078?text=Hola%20Papato%20Games%2C%20quiero%20consultar%20mi%20historial%20de%20compras." target="_blank">
                <i class="bi bi-whatsapp"></i>
                Consultar por WhatsApp
            </a>
        </div>
    </section>

    <!-- RESUMEN -->
    <section class="history-summary">
        <article class="history-summary-card">
            <i class="bi bi-receipt"></i>
            <div>
                <p>Total pedidos</p>
                <h2><?= $totalPedidos; ?></h2>
            </div>
        </article>

        <article class="history-summary-card success-card">
            <i class="bi bi-check-circle"></i>
            <div>
                <p>Completadas</p>
                <h2><?= $totalRealizadas; ?></h2>
            </div>
        </article>

        <article class="history-summary-card pending-card">
            <i class="bi bi-hourglass-split"></i>
            <div>
                <p>Pendientes</p>
                <h2><?= $totalPendientes; ?></h2>
            </div>
        </article>

        <article class="history-summary-card cancel-card">
            <i class="bi bi-x-circle"></i>
            <div>
                <p>Canceladas</p>
                <h2><?= $totalCanceladas; ?></h2>
            </div>
        </article>
    </section>

    <section class="history-money-row">
        <article>
            <span>Total pagado</span>
            <strong>Bs. <?= number_format($totalPagado, 2); ?></strong>
        </article>

        <article>
            <span>Total pendiente</span>
            <strong>Bs. <?= number_format($totalPendienteMonto, 2); ?></strong>
        </article>
    </section>

    <!-- FILTROS -->
    <section class="history-filter-card">
        <div class="history-filter-title">
            <div>
                <p>Filtros</p>
                <h2>Buscar mis compras</h2>
            </div>

            <a href="historial_compras.php">
                <i class="bi bi-arrow-clockwise"></i>
                Limpiar
            </a>
        </div>

        <form method="GET" class="history-filter-form" id="formHistorialCompras">
            <div>
                <label>Rango rápido</label>
                <select name="fecha" id="fechaFiltro">
                    <option value="todos" <?= $filtroFecha === "todos" ? "selected" : ""; ?>>Todas las compras</option>
                    <option value="hoy" <?= $filtroFecha === "hoy" ? "selected" : ""; ?>>Hoy</option>
                    <option value="ayer" <?= $filtroFecha === "ayer" ? "selected" : ""; ?>>Ayer</option>
                    <option value="semana" <?= $filtroFecha === "semana" ? "selected" : ""; ?>>Última semana</option>
                    <option value="mes" <?= $filtroFecha === "mes" ? "selected" : ""; ?>>Último mes</option>
                    <option value="anio" <?= $filtroFecha === "anio" ? "selected" : ""; ?>>Último año</option>
                    <option value="personalizado" <?= $filtroFecha === "personalizado" ? "selected" : ""; ?>>Elegir fechas</option>
                </select>
            </div>

            <div>
                <label>Estado</label>
                <select name="estado">
                    <option value="todos" <?= $estadoFiltro === "todos" ? "selected" : ""; ?>>Todos</option>
                    <option value="pendiente" <?= $estadoFiltro === "pendiente" ? "selected" : ""; ?>>Pendientes</option>
                    <option value="realizada" <?= $estadoFiltro === "realizada" ? "selected" : ""; ?>>Completadas</option>
                    <option value="cancelada" <?= $estadoFiltro === "cancelada" ? "selected" : ""; ?>>Canceladas</option>
                </select>
            </div>

            <div>
                <label>Ordenar</label>
                <select name="orden">
                    <option value="reciente" <?= $ordenFiltro === "reciente" ? "selected" : ""; ?>>Más reciente</option>
                    <option value="antiguo" <?= $ordenFiltro === "antiguo" ? "selected" : ""; ?>>Más antiguo</option>
                    <option value="mayor" <?= $ordenFiltro === "mayor" ? "selected" : ""; ?>>Mayor total</option>
                    <option value="menor" <?= $ordenFiltro === "menor" ? "selected" : ""; ?>>Menor total</option>
                </select>
            </div>

            <div class="custom-date-box">
                <label>Desde</label>
                <input type="date" name="fecha_inicio" value="<?= htmlspecialchars($fechaInicio); ?>">
            </div>

            <div class="custom-date-box">
                <label>Hasta</label>
                <input type="date" name="fecha_fin" value="<?= htmlspecialchars($fechaFin); ?>">
            </div>

            <div class="history-filter-btn">
                <button type="submit">
                    <i class="bi bi-search"></i>
                    Filtrar
                </button>
            </div>
        </form>
    </section>

    <!-- LISTA DE COMPRAS -->
    <section class="history-purchases">

        <?php if ($ventas && mysqli_num_rows($ventas) > 0) { ?>
            <?php while ($venta = mysqli_fetch_assoc($ventas)) { ?>
                <?php
                    $idVenta = (int)$venta["id_venta"];
                    $estado = $venta["estado"];

                    $estadoTexto = "Pendiente";
                    $estadoClase = "status-pending";
                    $cardClase = "purchase-pending";
                    $estadoIcono = "bi-hourglass-split";

                    if ($estado === "realizada") {
                        $estadoTexto = "Completada";
                        $estadoClase = "status-success";
                        $cardClase = "purchase-success";
                        $estadoIcono = "bi-check-circle";
                    }

                    if ($estado === "cancelada") {
                        $estadoTexto = "Cancelada";
                        $estadoClase = "status-cancel";
                        $cardClase = "purchase-cancel";
                        $estadoIcono = "bi-x-circle";
                    }

                    $sqlDetalles = "
                        SELECT 
                            vd.nombre_juego,
                            vd.precio_unitario,
                            vd.cantidad,
                            vd.subtotal,
                            j.imagen_principal,
                            j.descripcion,
                            j.detalle,
                            c.nombre_categoria,
                            COALESCE(
                                (
                                    SELECT GROUP_CONCAT(p.nombre_plataforma SEPARATOR ' / ')
                                    FROM juegos_plataformas jp
                                    INNER JOIN plataformas p ON jp.id_plataforma = p.id_plataforma
                                    WHERE jp.id_juego = vd.id_juego
                                ),
                                'Sin plataforma'
                            ) AS plataformas
                        FROM venta_detalle vd
                        LEFT JOIN juegos j ON vd.id_juego = j.id_juego
                        LEFT JOIN categorias c ON j.id_categoria = c.id_categoria
                        WHERE vd.id_venta = $idVenta
                    ";

                    $detalles = mysqli_query($conn, $sqlDetalles);
                ?>

                <article class="purchase-card <?= $cardClase; ?>">
                    <div class="purchase-header">
                        <div>
                            <p>Pedido #<?= $idVenta; ?></p>
                            <h2>Compra realizada el <?= formatoFechaHora($venta["fecha_venta"]); ?></h2>
                        </div>

                        <span class="purchase-status <?= $estadoClase; ?>">
                            <i class="bi <?= $estadoIcono; ?>"></i>
                            <?= $estadoTexto; ?>
                        </span>
                    </div>

                    <div class="purchase-info-grid">
                        <div>
                            <i class="bi bi-calendar3"></i>
                            <span>Fecha pedido</span>
                            <strong><?= formatoFechaHora($venta["fecha_venta"]); ?></strong>
                        </div>

                        <div>
                            <i class="bi bi-check2-circle"></i>
                            <span>Finalización</span>
                            <strong><?= formatoFechaHora($venta["fecha_finalizada"]); ?></strong>
                        </div>

                        <div>
                            <i class="bi bi-credit-card"></i>
                            <span>Método</span>
                            <strong><?= htmlspecialchars($venta["metodo_pago"]); ?></strong>
                        </div>

                        <div>
                            <i class="bi bi-cash-coin"></i>
                            <span>Total</span>
                            <strong>Bs. <?= number_format($venta["total"], 2); ?></strong>
                        </div>
                    </div>

                    <div class="purchase-games">
                        <h3>
                            <i class="bi bi-controller"></i>
                            Juegos de este pedido
                        </h3>

                        <?php if ($detalles && mysqli_num_rows($detalles) > 0) { ?>
                            <?php while ($detalle = mysqli_fetch_assoc($detalles)) { ?>
                                <div class="purchase-game-item">
                                    <?php if (!empty($detalle["imagen_principal"])) { ?>
                                        <img src="<?= htmlspecialchars($detalle["imagen_principal"]); ?>" alt="<?= htmlspecialchars($detalle["nombre_juego"]); ?>">
                                    <?php } else { ?>
                                        <div class="purchase-no-img">
                                            <i class="bi bi-controller"></i>
                                        </div>
                                    <?php } ?>

                                    <div class="purchase-game-info">
                                        <strong><?= htmlspecialchars($detalle["nombre_juego"]); ?></strong>

                                        <span>
                                            <i class="bi bi-tag"></i>
                                            <?= htmlspecialchars($detalle["nombre_categoria"] ?? "Sin categoría"); ?>
                                        </span>

                                        <span>
                                            <i class="bi bi-display"></i>
                                            <?= htmlspecialchars($detalle["plataformas"] ?? "Sin plataforma"); ?>
                                        </span>

                                        <span>
                                            <i class="bi bi-cart-check"></i>
                                            Cantidad: <?= (int)$detalle["cantidad"]; ?> |
                                            Precio unitario: Bs. <?= number_format($detalle["precio_unitario"], 2); ?>
                                        </span>

                                        <p>
                                            <?= htmlspecialchars($detalle["detalle"] ?: ($detalle["descripcion"] ?? "Sin detalle registrado.")); ?>
                                        </p>
                                    </div>

                                    <div class="purchase-game-price">
                                        <span>Subtotal</span>
                                        <strong>Bs. <?= number_format($detalle["subtotal"], 2); ?></strong>
                                    </div>
                                </div>
                            <?php } ?>
                        <?php } ?>
                    </div>

                    <?php if ($estado === "pendiente") { ?>
                        <div class="purchase-actions">
                            <a 
                                href="https://wa.me/59162623078?text=Hola%20Papato%20Games%2C%20quiero%20consultar%20mi%20pedido%20%23<?= $idVenta; ?>."
                                target="_blank"
                            >
                                <i class="bi bi-whatsapp"></i>
                                Consultar pedido pendiente
                            </a>
                        </div>
                    <?php } ?>
                </article>

            <?php } ?>
        <?php } else { ?>
            <div class="empty-history">
                <i class="bi bi-bag-x"></i>
                <h2>No hay compras con esos filtros</h2>
                <p>Prueba cambiando el rango de fecha, estado u orden.</p>
                <a href="productos.php">
                    <i class="bi bi-controller"></i>
                    Ir a la tienda
                </a>
            </div>
        <?php } ?>

    </section>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/historial_compras.js"></script>
</body>
</html>