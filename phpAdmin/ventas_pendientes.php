<?php
include("../config/seguridad_admin.php");
include("../config/conexion.php");

$mensaje = "";
$tipoMensaje = "";

function formatoFechaHora($fecha) {
    if (!$fecha) return "Sin fecha";
    return date("d/m/Y - H:i", strtotime($fecha));
}

/* =========================================================
   CONCLUIR O CANCELAR VENTA
========================================================= */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion_venta"])) {
    $idVenta = intval($_POST["id_venta"] ?? 0);
    $accion = $_POST["accion_venta"] ?? "";
    $idAdmin = $_SESSION["id_usuario"];

    if ($idVenta <= 0) {
        $mensaje = "Venta no válida.";
        $tipoMensaje = "error";
    } else {
        mysqli_begin_transaction($conn);

        try {
            $sqlVenta = "SELECT id_venta, estado FROM ventas WHERE id_venta = ? LIMIT 1";
            $stmtVenta = mysqli_prepare($conn, $sqlVenta);
            mysqli_stmt_bind_param($stmtVenta, "i", $idVenta);
            mysqli_stmt_execute($stmtVenta);
            $resultadoVenta = mysqli_stmt_get_result($stmtVenta);

            if (mysqli_num_rows($resultadoVenta) === 0) {
                throw new Exception("La venta no existe.");
            }

            $venta = mysqli_fetch_assoc($resultadoVenta);

            if ($venta["estado"] !== "pendiente") {
                throw new Exception("Esta venta ya no está pendiente.");
            }

            if ($accion === "concluir") {
                $sqlDetalles = "
                    SELECT 
                        vd.id_juego,
                        vd.nombre_juego,
                        vd.cantidad,
                        j.stock
                    FROM venta_detalle vd
                    LEFT JOIN juegos j ON vd.id_juego = j.id_juego
                    WHERE vd.id_venta = ?
                ";

                $stmtDetalles = mysqli_prepare($conn, $sqlDetalles);
                mysqli_stmt_bind_param($stmtDetalles, "i", $idVenta);
                mysqli_stmt_execute($stmtDetalles);
                $detalles = mysqli_stmt_get_result($stmtDetalles);

                while ($detalle = mysqli_fetch_assoc($detalles)) {
                    if ($detalle["id_juego"] !== null) {
                        if ((int)$detalle["stock"] < (int)$detalle["cantidad"]) {
                            throw new Exception("Stock insuficiente para " . $detalle["nombre_juego"]);
                        }
                    }
                }

                mysqli_data_seek($detalles, 0);

                while ($detalle = mysqli_fetch_assoc($detalles)) {
                    if ($detalle["id_juego"] !== null) {
                        $sqlStock = "
                            UPDATE juegos
                            SET stock = stock - ?, vendidos = vendidos + ?
                            WHERE id_juego = ?
                        ";

                        $stmtStock = mysqli_prepare($conn, $sqlStock);
                        mysqli_stmt_bind_param(
                            $stmtStock,
                            "iii",
                            $detalle["cantidad"],
                            $detalle["cantidad"],
                            $detalle["id_juego"]
                        );

                        if (!mysqli_stmt_execute($stmtStock)) {
                            throw new Exception("No se pudo actualizar el stock.");
                        }
                    }
                }

                $sqlUpdateVenta = "
                    UPDATE ventas
                    SET estado = 'realizada', fecha_finalizada = NOW()
                    WHERE id_venta = ?
                ";

                $stmtUpdateVenta = mysqli_prepare($conn, $sqlUpdateVenta);
                mysqli_stmt_bind_param($stmtUpdateVenta, "i", $idVenta);

                if (!mysqli_stmt_execute($stmtUpdateVenta)) {
                    throw new Exception("No se pudo concluir la venta.");
                }

                $comentario = "Venta concluida por el administrador. Stock descontado correctamente.";
                $estadoNuevo = "realizada";

                $mensaje = "Venta concluida correctamente.";
                $tipoMensaje = "ok";

            } elseif ($accion === "cancelar") {
                $sqlUpdateVenta = "
                    UPDATE ventas
                    SET estado = 'cancelada', fecha_finalizada = NOW()
                    WHERE id_venta = ?
                ";

                $stmtUpdateVenta = mysqli_prepare($conn, $sqlUpdateVenta);
                mysqli_stmt_bind_param($stmtUpdateVenta, "i", $idVenta);

                if (!mysqli_stmt_execute($stmtUpdateVenta)) {
                    throw new Exception("No se pudo cancelar la venta.");
                }

                $comentario = "Venta cancelada por el administrador.";
                $estadoNuevo = "cancelada";

                $mensaje = "Venta cancelada correctamente.";
                $tipoMensaje = "ok";

            } else {
                throw new Exception("Acción no válida.");
            }

            $sqlHistorial = "
                INSERT INTO historial_ventas
                (id_venta, id_admin, estado_anterior, estado_nuevo, comentario, fecha_cambio)
                VALUES (?, ?, 'pendiente', ?, ?, NOW())
            ";

            $stmtHistorial = mysqli_prepare($conn, $sqlHistorial);
            mysqli_stmt_bind_param($stmtHistorial, "iiss", $idVenta, $idAdmin, $estadoNuevo, $comentario);
            mysqli_stmt_execute($stmtHistorial);

            mysqli_commit($conn);

        } catch (Exception $e) {
            mysqli_rollback($conn);

            $mensaje = $e->getMessage();
            $tipoMensaje = "error";
        }
    }
}

/* =========================================================
   CONSULTAR VENTAS PENDIENTES
========================================================= */
$sqlVentas = "
    SELECT 
        v.id_venta,
        v.total,
        v.metodo_pago,
        v.estado,
        v.observacion,
        v.fecha_venta,
        u.nombre AS cliente,
        u.correo
    FROM ventas v
    INNER JOIN usuarios u ON v.id_usuario = u.id_usuario
    WHERE v.estado = 'pendiente'
    ORDER BY v.fecha_venta DESC
";

$ventas = mysqli_query($conn, $sqlVentas);

$totalPendientes = 0;
$totalMontoPendiente = 0;

$sqlResumen = mysqli_query($conn, "
    SELECT COUNT(*) AS total, COALESCE(SUM(total), 0) AS monto
    FROM ventas
    WHERE estado = 'pendiente'
");

if ($sqlResumen) {
    $resumen = mysqli_fetch_assoc($sqlResumen);
    $totalPendientes = $resumen["total"];
    $totalMontoPendiente = $resumen["monto"];
}

$nombreAdmin = $_SESSION["nombre"] ?? "Administrador";
$correoAdmin = $_SESSION["correo"] ?? "";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Papato Games | Ventas Pendientes</title>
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
            <a href="ventas_pendientes.php" class="active"><i class="bi bi-hourglass-split"></i> Ventas pendientes</a>
            <a href="ventas_completadas.php"><i class="bi bi-check-circle"></i> Ventas completadas</a>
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
                <p class="mini-title">Ventas</p>
                <h1>Ventas pendientes</h1>
                <p class="admin-email">
                    Admin: <?= htmlspecialchars($nombreAdmin); ?> | <?= htmlspecialchars($correoAdmin); ?>
                </p>
            </div>

            <div class="admin-profile">
                <div class="profile-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <strong>Pendientes</strong>
                    <span>Compras por confirmar</span>
                </div>
            </div>
        </header>

        <?php if ($mensaje !== "") { ?>
            <div class="admin-alert <?= $tipoMensaje === 'ok' ? 'admin-alert-ok' : 'admin-alert-error'; ?>">
                <i class="bi <?= $tipoMensaje === 'ok' ? 'bi-check-circle' : 'bi-exclamation-triangle'; ?>"></i>
                <?= htmlspecialchars($mensaje); ?>
            </div>
        <?php } ?>

        <section class="ventas-hero pending-hero">
            <div class="ventas-hero-icon">
                <i class="bi bi-cart-check"></i>
            </div>

            <div>
                <h2>Compras esperando confirmación</h2>
                <p>
                    Aquí aparecen los pedidos que los clientes enviaron por WhatsApp.
                    Cuando confirmes el pago, concluye la venta para descontar stock.
                </p>
            </div>
        </section>

        <section class="ventas-summary">
            <article class="venta-summary-card">
                <i class="bi bi-hourglass-split"></i>
                <div>
                    <p>Ventas pendientes</p>
                    <h2><?= $totalPendientes; ?></h2>
                </div>
            </article>

            <article class="venta-summary-card money-card">
                <i class="bi bi-cash-coin"></i>
                <div>
                    <p>Monto pendiente</p>
                    <h2>Bs. <?= number_format($totalMontoPendiente, 2); ?></h2>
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

                    <article class="venta-card pending-card">
                        <div class="venta-card-header">
                            <div>
                                <p class="mini-title">Venta #<?= $idVenta; ?></p>
                                <h2><?= htmlspecialchars($venta["cliente"]); ?></h2>
                            </div>

                            <span class="venta-status status-pending">
                                <i class="bi bi-hourglass-split"></i>
                                Pendiente
                            </span>
                        </div>

                        <div class="venta-client-info">
    <p>
        <i class="bi bi-person-circle"></i>
        Cliente: <?= htmlspecialchars($venta["cliente"]); ?>
    </p>

    <p>
        <i class="bi bi-envelope"></i>
        Correo de la cuenta: <?= htmlspecialchars($venta["correo"]); ?>
    </p>

    <p>
        <i class="bi bi-calendar3"></i>
        Pedido realizado: <?= formatoFechaHora($venta["fecha_venta"]); ?>
    </p>

    <p>
        <i class="bi bi-credit-card"></i>
        Método de coordinación: <?= htmlspecialchars($venta["metodo_pago"]); ?>
    </p>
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
                            <span>Total</span>
                            <strong>Bs. <?= number_format($venta["total"], 2); ?></strong>
                        </div>

                        <div class="venta-actions">
                            <form method="POST" class="form-venta-accion">
                                <input type="hidden" name="id_venta" value="<?= $idVenta; ?>">
                                <input type="hidden" name="accion_venta" value="concluir">

                                <button type="submit" class="btn-concluir-venta">
                                    <i class="bi bi-check-circle"></i>
                                    Concluir venta
                                </button>
                            </form>

                            <form method="POST" class="form-venta-accion">
                                <input type="hidden" name="id_venta" value="<?= $idVenta; ?>">
                                <input type="hidden" name="accion_venta" value="cancelar">

                                <button type="submit" class="btn-cancelar-venta">
                                    <i class="bi bi-x-circle"></i>
                                    Cancelar
                                </button>
                            </form>
                        </div>
                    </article>

                <?php } ?>
            <?php } else { ?>
                <div class="empty-ventas">
                    <i class="bi bi-cart-check"></i>
                    <h2>No hay ventas pendientes</h2>
                    <p>Cuando un cliente finalice una compra, aparecerá aquí.</p>
                </div>
            <?php } ?>

        </section>

    </main>
</div>

<script src="../phpJS/admin_global.js"></script>
<script src="../phpJS/ventas.js"></script>
</body>
</html>