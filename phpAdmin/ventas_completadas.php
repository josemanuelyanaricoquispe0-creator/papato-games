<?php
include("../config/seguridad_admin.php");
include("../config/conexion.php");

function formatoFechaHora($fecha) {
    if (!$fecha) return "Sin fecha";
    return date("d/m/Y - H:i", strtotime($fecha));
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
    WHERE v.estado = 'realizada'
    ORDER BY v.fecha_finalizada DESC, v.fecha_venta DESC
";

$ventas = mysqli_query($conn, $sqlVentas);

$sqlResumen = mysqli_query($conn, "
    SELECT 
        COUNT(*) AS total_ventas,
        COALESCE(SUM(total), 0) AS total_ganado
    FROM ventas
    WHERE estado = 'realizada'
");

$resumen = mysqli_fetch_assoc($sqlResumen);
$totalVentas = $resumen["total_ventas"] ?? 0;
$totalGanado = $resumen["total_ganado"] ?? 0;

$nombreAdmin = $_SESSION["nombre"] ?? "Administrador";
$correoAdmin = $_SESSION["correo"] ?? "";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Papato Games | Ventas Completadas</title>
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
            <a href="ventas_completadas.php" class="active"><i class="bi bi-check-circle"></i> Ventas completadas</a>
            <a href="ventas_canceladas.php"><i class="bi bi-x-circle"></i> Ventas canceladas</a>
            <a href="historial_ventas.php"><i class="bi bi-clock-history"></i> Historial de ventas</a>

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
                <p class="mini-title">Ventas cerradas</p>
                <h1>Ventas completadas</h1>
                <p class="admin-email">
                    Admin: <?= htmlspecialchars($nombreAdmin); ?> | <?= htmlspecialchars($correoAdmin); ?>
                </p>
            </div>

            <div class="admin-profile">
                <div class="profile-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <strong>Completadas</strong>
                    <span>Ventas confirmadas</span>
                </div>
            </div>
        </header>

        <section class="ventas-hero completed-hero">
            <div class="ventas-hero-icon">
                <i class="bi bi-patch-check-fill"></i>
            </div>

            <div>
                <h2>Ventas finalizadas correctamente</h2>
                <p>
                    Aquí aparecen las compras que el admin confirmó después del pago.
                    Estas ventas ya descontaron stock y aumentaron vendidos.
                </p>
            </div>
        </section>

        <section class="ventas-summary">
            <article class="venta-summary-card success-card">
                <i class="bi bi-check-circle"></i>
                <div>
                    <p>Ventas completadas</p>
                    <h2><?= $totalVentas; ?></h2>
                </div>
            </article>

            <article class="venta-summary-card money-card">
                <i class="bi bi-cash-coin"></i>
                <div>
                    <p>Total ganado</p>
                    <h2>Bs. <?= number_format($totalGanado, 2); ?></h2>
                </div>
            </article>
        </section>

        <section class="ventas-grid">

            <?php if ($ventas && mysqli_num_rows($ventas) > 0) { ?>
                <?php while ($venta = mysqli_fetch_assoc($ventas)) { ?>
                    <?php
                    $idVenta = (int)$venta["id_venta"];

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
                    ?>

                    <article class="venta-card completed-card">
                        <div class="venta-card-header">
                            <div>
                                <p class="mini-title">Venta #<?= $idVenta; ?></p>
                                <h2><?= htmlspecialchars($venta["cliente"]); ?></h2>
                            </div>

                            <span class="venta-status status-success">
                                <i class="bi bi-check-circle"></i>
                                Completada
                            </span>
                        </div>

                        <div class="venta-client-info">
                            <p><i class="bi bi-person-circle"></i> Cliente: <?= htmlspecialchars($venta["cliente"]); ?></p>
                            <p><i class="bi bi-envelope"></i> Correo de la cuenta: <?= htmlspecialchars($venta["correo"]); ?></p>
                            <p><i class="bi bi-calendar3"></i> Pedido: <?= formatoFechaHora($venta["fecha_venta"]); ?></p>
                            <p><i class="bi bi-check2-circle"></i> Finalizada: <?= formatoFechaHora($venta["fecha_finalizada"]); ?></p>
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

                                                <span>
                                                    <i class="bi bi-tag"></i>
                                                    <?= htmlspecialchars($detalle["nombre_categoria"] ?? "Sin categoría"); ?>
                                                </span>

                                                <span>
                                                    <i class="bi bi-display"></i>
                                                    <?= htmlspecialchars($detalle["plataformas"] ?? "Sin plataforma"); ?>
                                                </span>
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

                        <div class="venta-total">
                            <span>Total pagado</span>
                            <strong>Bs. <?= number_format($venta["total"], 2); ?></strong>
                        </div>
                    </article>

                <?php } ?>
            <?php } else { ?>
                <div class="empty-ventas">
                    <i class="bi bi-check-circle"></i>
                    <h2>No hay ventas completadas</h2>
                    <p>Cuando concluyas ventas pendientes, aparecerán aquí.</p>
                </div>
            <?php } ?>

        </section>

    </main>
</div>

<script src="../phpJS/admin_global.js"></script>
<script src="../phpJS/ventas.js"></script>
</body>
</html>