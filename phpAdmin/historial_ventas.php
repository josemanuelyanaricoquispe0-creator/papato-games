<?php
include("../config/seguridad_admin.php");
include("../config/conexion.php");

function formatoFechaHora($fecha) {
    if (!$fecha) return "Sin fecha";
    return date("d/m/Y - H:i", strtotime($fecha));
}

$estadoFiltro = $_GET["estado"] ?? "todos";
$clienteFiltro = trim($_GET["cliente"] ?? "");
$fechaInicio = $_GET["fecha_inicio"] ?? "";
$fechaFin = $_GET["fecha_fin"] ?? "";

$where = "WHERE 1=1";

if ($estadoFiltro !== "todos" && in_array($estadoFiltro, ["pendiente", "realizada", "cancelada"])) {
    $where .= " AND v.estado = '" . mysqli_real_escape_string($conn, $estadoFiltro) . "'";
}

if ($clienteFiltro !== "") {
    $clienteSeguro = mysqli_real_escape_string($conn, $clienteFiltro);
    $where .= " AND (u.nombre LIKE '%$clienteSeguro%' OR u.correo LIKE '%$clienteSeguro%')";
}

if ($fechaInicio !== "") {
    $fechaInicioSeguro = mysqli_real_escape_string($conn, $fechaInicio);
    $where .= " AND DATE(v.fecha_venta) >= '$fechaInicioSeguro'";
}

if ($fechaFin !== "") {
    $fechaFinSeguro = mysqli_real_escape_string($conn, $fechaFin);
    $where .= " AND DATE(v.fecha_venta) <= '$fechaFinSeguro'";
}

$sqlVentas = "
    SELECT 
        v.id_venta,
        v.total,
        v.metodo_pago,
        v.estado,
        v.observacion,
        v.fecha_venta,
        v.fecha_finalizada,
        u.nombre AS cliente,
        u.correo
    FROM ventas v
    INNER JOIN usuarios u ON v.id_usuario = u.id_usuario
    $where
    ORDER BY v.fecha_venta DESC
";

$ventas = mysqli_query($conn, $sqlVentas);

$sqlResumen = "
    SELECT 
        COUNT(*) AS total_ventas,
        COALESCE(SUM(CASE WHEN v.estado = 'realizada' THEN v.total ELSE 0 END), 0) AS total_realizado,
        COALESCE(SUM(CASE WHEN v.estado = 'pendiente' THEN v.total ELSE 0 END), 0) AS total_pendiente,
        COALESCE(SUM(CASE WHEN v.estado = 'cancelada' THEN v.total ELSE 0 END), 0) AS total_cancelado,
        SUM(CASE WHEN v.estado = 'pendiente' THEN 1 ELSE 0 END) AS pendientes,
        SUM(CASE WHEN v.estado = 'realizada' THEN 1 ELSE 0 END) AS realizadas,
        SUM(CASE WHEN v.estado = 'cancelada' THEN 1 ELSE 0 END) AS canceladas
    FROM ventas v
    INNER JOIN usuarios u ON v.id_usuario = u.id_usuario
    $where
";

$resumenQuery = mysqli_query($conn, $sqlResumen);
$resumen = mysqli_fetch_assoc($resumenQuery);

$totalVentas = $resumen["total_ventas"] ?? 0;
$totalRealizado = $resumen["total_realizado"] ?? 0;
$totalPendiente = $resumen["total_pendiente"] ?? 0;
$totalCancelado = $resumen["total_cancelado"] ?? 0;
$pendientes = $resumen["pendientes"] ?? 0;
$realizadas = $resumen["realizadas"] ?? 0;
$canceladas = $resumen["canceladas"] ?? 0;

$nombreAdmin = $_SESSION["nombre"] ?? "Administrador";
$correoAdmin = $_SESSION["correo"] ?? "";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Papato Games | Historial de Ventas</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="../phpStyles/admin_global.css">
    <link rel="stylesheet" href="../phpStyles/ventas.css">
</head>
<body>

<div class="admin-wrapper">

    <aside class="admin-sidebar">
        <div class="brand-admin">
            <img src="../logo img/PAPATO GAMES.png" alt="Papato Games">
            <h2>PAPATO GAMES</h2>
            <p>Panel administrativo</p>
        </div>

        <nav class="admin-menu">
            <p class="menu-title">Principal</p>
            <a href="dashboard.php"><i class="bi bi-speedometer2"></i> Dashboard</a>

            <p class="menu-title">Juegos</p>
            <a href="juegos.php"><i class="bi bi-controller"></i> Lista de juegos</a>
            <a href="agregar_juego.php"><i class="bi bi-plus-circle"></i> Agregar juego</a>
            <a href="stock.php"><i class="bi bi-box-seam"></i> Stock</a>

            <p class="menu-title">Ventas</p>
            <a href="ventas_pendientes.php"><i class="bi bi-hourglass-split"></i> Ventas pendientes</a>
            <a href="ventas_completadas.php"><i class="bi bi-check-circle"></i> Ventas completadas</a>
            <a href="ventas_canceladas.php"><i class="bi bi-x-circle"></i> Ventas canceladas</a>
            <a href="historial_ventas.php" class="active"><i class="bi bi-clock-history"></i> Historial de ventas</a>

            <p class="menu-title">Marketing</p>
            <a href="promociones.php"><i class="bi bi-stars"></i> Promociones</a>

            <p class="menu-title">Clientes</p>
            <a href="clientes.php"><i class="bi bi-people"></i> Clientes</a>
            <a href="ranking_clientes.php"><i class="bi bi-trophy"></i> Ranking clientes</a>

            <a href="../login/cerrar_sesion.php" class="logout"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</a>
        </nav>
    </aside>

    <main class="admin-main">

        <header class="admin-header">
            <div>
                <p class="mini-title">Control general</p>
                <h1>Historial de ventas</h1>
                <p class="admin-email">
                    Admin: <?= htmlspecialchars($nombreAdmin); ?> | <?= htmlspecialchars($correoAdmin); ?>
                </p>
            </div>

            <div class="admin-profile">
                <div class="profile-icon">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div>
                    <strong>Historial</strong>
                    <span>Ventas por fecha y estado</span>
                </div>
            </div>
        </header>

        <section class="ventas-hero history-hero">
            <div class="ventas-hero-icon">
                <i class="bi bi-journal-text"></i>
            </div>

            <div>
                <h2>Registro completo de movimientos</h2>
                <p>
                    Aquí puedes revisar todas las ventas del sistema: pendientes, completadas y canceladas.
                    También puedes filtrar por cliente, estado o rango de fechas.
                </p>
            </div>
        </section>

        <section class="ventas-summary history-summary">
            <article class="venta-summary-card">
                <i class="bi bi-receipt"></i>
                <div>
                    <p>Total ventas filtradas</p>
                    <h2><?= $totalVentas; ?></h2>
                </div>
            </article>

            <article class="venta-summary-card success-card">
                <i class="bi bi-check-circle"></i>
                <div>
                    <p>Completadas</p>
                    <h2><?= $realizadas; ?></h2>
                </div>
            </article>

            <article class="venta-summary-card">
                <i class="bi bi-hourglass-split"></i>
                <div>
                    <p>Pendientes</p>
                    <h2><?= $pendientes; ?></h2>
                </div>
            </article>

            <article class="venta-summary-card cancel-card">
                <i class="bi bi-x-circle"></i>
                <div>
                    <p>Canceladas</p>
                    <h2><?= $canceladas; ?></h2>
                </div>
            </article>
        </section>

        <section class="admin-card ventas-filter-card">
            <div class="admin-card-title">
                <div>
                    <p class="mini-title">Filtros inteligentes</p>
                    <h2>Buscar ventas</h2>
                </div>

                <a href="historial_ventas.php" class="btn-admin-outline">
                    <i class="bi bi-arrow-clockwise"></i>
                    Limpiar filtros
                </a>
            </div>

            <form method="GET" class="ventas-filter-form">
                <div>
                    <label class="form-label">Cliente o correo</label>
                    <input 
                        type="text" 
                        name="cliente" 
                        class="form-control"
                        placeholder="Ej: cliente@gmail.com"
                        value="<?= htmlspecialchars($clienteFiltro); ?>"
                    >
                </div>

                <div>
                    <label class="form-label">Estado</label>
                    <select name="estado" class="form-select">
                        <option value="todos" <?= $estadoFiltro === "todos" ? "selected" : ""; ?>>Todos</option>
                        <option value="pendiente" <?= $estadoFiltro === "pendiente" ? "selected" : ""; ?>>Pendiente</option>
                        <option value="realizada" <?= $estadoFiltro === "realizada" ? "selected" : ""; ?>>Completada</option>
                        <option value="cancelada" <?= $estadoFiltro === "cancelada" ? "selected" : ""; ?>>Cancelada</option>
                    </select>
                </div>

                <div>
                    <label class="form-label">Desde</label>
                    <input 
                        type="date" 
                        name="fecha_inicio" 
                        class="form-control"
                        value="<?= htmlspecialchars($fechaInicio); ?>"
                    >
                </div>

                <div>
                    <label class="form-label">Hasta</label>
                    <input 
                        type="date" 
                        name="fecha_fin" 
                        class="form-control"
                        value="<?= htmlspecialchars($fechaFin); ?>"
                    >
                </div>

                <div class="filter-button-box">
                    <button type="submit" class="btn-admin-primary">
                        <i class="bi bi-search"></i>
                        Filtrar
                    </button>
                </div>
            </form>
        </section>

        <section class="history-money-grid">
            <article class="history-money-card success-money">
                <p>Total completado</p>
                <h2>Bs. <?= number_format($totalRealizado, 2); ?></h2>
            </article>

            <article class="history-money-card pending-money">
                <p>Total pendiente</p>
                <h2>Bs. <?= number_format($totalPendiente, 2); ?></h2>
            </article>

            <article class="history-money-card cancel-money">
                <p>Total cancelado</p>
                <h2>Bs. <?= number_format($totalCancelado, 2); ?></h2>
            </article>
        </section>

        <section class="ventas-grid">

            <?php if ($ventas && mysqli_num_rows($ventas) > 0) { ?>
                <?php while ($venta = mysqli_fetch_assoc($ventas)) { ?>
                    <?php
                    $idVenta = (int)$venta["id_venta"];

                    $estado = $venta["estado"];
                    $estadoTexto = "Pendiente";
                    $estadoClase = "status-pending";
                    $cardClase = "pending-card";
                    $iconoEstado = "bi-hourglass-split";

                    if ($estado === "realizada") {
                        $estadoTexto = "Completada";
                        $estadoClase = "status-success";
                        $cardClase = "completed-card";
                        $iconoEstado = "bi-check-circle";
                    }

                    if ($estado === "cancelada") {
                        $estadoTexto = "Cancelada";
                        $estadoClase = "status-cancel";
                        $cardClase = "canceled-card";
                        $iconoEstado = "bi-x-circle";
                    }

                    $sqlDetalle = "
                        SELECT 
                            vd.id_juego,
                            vd.nombre_juego,
                            vd.precio_unitario,
                            vd.cantidad,
                            vd.subtotal,
                            j.descripcion,
                            j.detalle,
                            j.imagen_principal,
                            c.nombre_categoria,
                            COALESCE(
                                (
                                    SELECT GROUP_CONCAT(p2.nombre_plataforma SEPARATOR ' / ')
                                    FROM juegos_plataformas jp2
                                    INNER JOIN plataformas p2 ON jp2.id_plataforma = p2.id_plataforma
                                    WHERE jp2.id_juego = vd.id_juego
                                ),
                                'Sin plataforma'
                            ) AS plataformas
                        FROM venta_detalle vd
                        LEFT JOIN juegos j ON vd.id_juego = j.id_juego
                        LEFT JOIN categorias c ON j.id_categoria = c.id_categoria
                        WHERE vd.id_venta = $idVenta
                    ";

                    $detalles = mysqli_query($conn, $sqlDetalle);

                    $sqlHistorial = "
                        SELECT 
                            hv.estado_anterior,
                            hv.estado_nuevo,
                            hv.comentario,
                            hv.fecha_cambio,
                            u.nombre AS admin_nombre
                        FROM historial_ventas hv
                        LEFT JOIN usuarios u ON hv.id_admin = u.id_usuario
                        WHERE hv.id_venta = $idVenta
                        ORDER BY hv.fecha_cambio ASC
                    ";

                    $historialEstados = mysqli_query($conn, $sqlHistorial);
                    ?>

                    <article class="venta-card <?= $cardClase; ?>">
                        <div class="venta-card-header">
                            <div>
                                <p class="mini-title">Venta #<?= $idVenta; ?></p>
                                <h2><?= htmlspecialchars($venta["cliente"]); ?></h2>
                            </div>

                            <span class="venta-status <?= $estadoClase; ?>">
                                <i class="bi <?= $iconoEstado; ?>"></i>
                                <?= $estadoTexto; ?>
                            </span>
                        </div>

                        <div class="venta-client-info">
                            <p><i class="bi bi-person-circle"></i> Cliente: <?= htmlspecialchars($venta["cliente"]); ?></p>
                            <p><i class="bi bi-envelope"></i> Correo: <?= htmlspecialchars($venta["correo"]); ?></p>
                            <p><i class="bi bi-calendar3"></i> Pedido: <?= formatoFechaHora($venta["fecha_venta"]); ?></p>
                            <p><i class="bi bi-clock"></i> Finalización: <?= formatoFechaHora($venta["fecha_finalizada"]); ?></p>
                            <p><i class="bi bi-credit-card"></i> Método: <?= htmlspecialchars($venta["metodo_pago"]); ?></p>
                        </div>

                        <div class="venta-detail-list">
                            <?php if ($detalles && mysqli_num_rows($detalles) > 0) { ?>
                                <?php while ($detalle = mysqli_fetch_assoc($detalles)) { ?>
                                    <div class="venta-detail-item venta-detail-item-full">
                                        <div class="venta-game-top">
                                            <div class="venta-game-img">
                                                <?php if (!empty($detalle["imagen_principal"])) { ?>
                                                    <img src="../<?= htmlspecialchars($detalle["imagen_principal"]); ?>" alt="<?= htmlspecialchars($detalle["nombre_juego"]); ?>">
                                                <?php } else { ?>
                                                    <div class="venta-game-no-img">
                                                        <i class="bi bi-controller"></i>
                                                    </div>
                                                <?php } ?>
                                            </div>

                                            <div class="venta-game-info">
                                                <strong><?= htmlspecialchars($detalle["nombre_juego"]); ?></strong>
                                                <span><i class="bi bi-tag"></i> <?= htmlspecialchars($detalle["nombre_categoria"] ?? "Sin categoría"); ?></span>
                                                <span><i class="bi bi-display"></i> <?= htmlspecialchars($detalle["plataformas"] ?? "Sin plataforma"); ?></span>
                                            </div>

                                            <b>Bs. <?= number_format($detalle["subtotal"], 2); ?></b>
                                        </div>

                                        <div class="venta-game-extra">
                                            <p>
                                                <i class="bi bi-cart-check"></i>
                                                Cantidad: <?= (int)$detalle["cantidad"]; ?> |
                                                Precio unitario: Bs. <?= number_format($detalle["precio_unitario"], 2); ?>
                                            </p>

                                            <p>
                                                <i class="bi bi-info-circle"></i>
                                                <?= htmlspecialchars($detalle["detalle"] ?: ($detalle["descripcion"] ?? "Sin detalle registrado.")); ?>
                                            </p>
                                        </div>
                                    </div>
                                <?php } ?>
                            <?php } ?>
                        </div>

                        <div class="venta-total <?= $estado === 'cancelada' ? 'venta-total-cancel' : ''; ?>">
                            <span>Total</span>
                            <strong>Bs. <?= number_format($venta["total"], 2); ?></strong>
                        </div>

                        <div class="history-timeline">
                            <h3>
                                <i class="bi bi-clock-history"></i>
                                Movimiento de la venta
                            </h3>

                            <?php if ($historialEstados && mysqli_num_rows($historialEstados) > 0) { ?>
                                <?php while ($mov = mysqli_fetch_assoc($historialEstados)) { ?>
                                    <div class="timeline-item">
                                        <span></span>
                                        <div>
                                            <strong>
                                                <?= htmlspecialchars($mov["estado_anterior"] ?? "inicio"); ?>
                                                →
                                                <?= htmlspecialchars($mov["estado_nuevo"]); ?>
                                            </strong>
                                            <p><?= htmlspecialchars($mov["comentario"]); ?></p>
                                            <small>
                                                <?= formatoFechaHora($mov["fecha_cambio"]); ?>
                                                <?php if (!empty($mov["admin_nombre"])) { ?>
                                                    | Admin: <?= htmlspecialchars($mov["admin_nombre"]); ?>
                                                <?php } else { ?>
                                                    | Creado por cliente
                                                <?php } ?>
                                            </small>
                                        </div>
                                    </div>
                                <?php } ?>
                            <?php } else { ?>
                                <p class="text-muted-admin mb-0">Sin movimientos registrados.</p>
                            <?php } ?>
                        </div>
                    </article>

                <?php } ?>
            <?php } else { ?>
                <div class="empty-ventas">
                    <i class="bi bi-search"></i>
                    <h2>No se encontraron ventas</h2>
                    <p>Prueba cambiando el cliente, estado o fechas.</p>
                </div>
            <?php } ?>

        </section>

    </main>
</div>

<script src="../phpJS/admin_global.js"></script>
<script src="../phpJS/ventas.js"></script>
</body>
</html>