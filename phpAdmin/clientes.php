<?php
include("../config/seguridad_admin.php");
include("../config/conexion.php");

function formatoFechaHora($fecha) {
    if (!$fecha) return "Sin fecha";
    return date("d/m/Y - H:i", strtotime($fecha));
}

$nombreAdmin = $_SESSION["nombre"] ?? "Administrador";
$correoAdmin = $_SESSION["correo"] ?? "";

$sqlClientes = "
    SELECT 
        u.id_usuario,
        u.nombre,
        u.correo,
        u.estado,
        u.verificado,
        u.fecha_registro,
        COUNT(v.id_venta) AS total_pedidos,
        SUM(CASE WHEN v.estado = 'realizada' THEN 1 ELSE 0 END) AS compras_completadas,
        SUM(CASE WHEN v.estado = 'pendiente' THEN 1 ELSE 0 END) AS compras_pendientes,
        SUM(CASE WHEN v.estado = 'cancelada' THEN 1 ELSE 0 END) AS compras_canceladas,
        COALESCE(SUM(CASE WHEN v.estado = 'realizada' THEN v.total ELSE 0 END), 0) AS total_gastado
    FROM usuarios u
    INNER JOIN roles r ON u.id_rol = r.id_rol
    LEFT JOIN ventas v ON u.id_usuario = v.id_usuario
    WHERE r.nombre_rol = 'cliente'
    GROUP BY 
        u.id_usuario,
        u.nombre,
        u.correo,
        u.estado,
        u.verificado,
        u.fecha_registro
    ORDER BY total_gastado DESC, compras_completadas DESC, u.fecha_registro DESC
";

$clientes = mysqli_query($conn, $sqlClientes);

$sqlResumen = mysqli_query($conn, "
    SELECT
        COUNT(*) AS total_clientes,
        SUM(CASE WHEN u.estado = 'activo' THEN 1 ELSE 0 END) AS activos,
        SUM(CASE WHEN u.verificado = 1 THEN 1 ELSE 0 END) AS verificados
    FROM usuarios u
    INNER JOIN roles r ON u.id_rol = r.id_rol
    WHERE r.nombre_rol = 'cliente'
");

$resumen = mysqli_fetch_assoc($sqlResumen);
$totalClientes = $resumen["total_clientes"] ?? 0;
$totalActivos = $resumen["activos"] ?? 0;
$totalVerificados = $resumen["verificados"] ?? 0;

$sqlVentasClientes = mysqli_query($conn, "
    SELECT 
        COUNT(*) AS total_ventas,
        COALESCE(SUM(total), 0) AS total_ganado
    FROM ventas
    WHERE estado = 'realizada'
");

$resumenVentas = mysqli_fetch_assoc($sqlVentasClientes);
$totalVentasRealizadas = $resumenVentas["total_ventas"] ?? 0;
$totalGanadoClientes = $resumenVentas["total_ganado"] ?? 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Papato Games | Clientes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="../phpStyles/admin_global.css">
    <link rel="stylesheet" href="../phpStyles/clientes.css">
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
            <a href="historial_ventas.php"><i class="bi bi-clock-history"></i> Historial de ventas</a>

            <p class="menu-title">Marketing</p>
            <a href="promociones.php"><i class="bi bi-stars"></i> Promociones</a>

            <p class="menu-title">Clientes</p>
            <a href="clientes.php" class="active"><i class="bi bi-people"></i> Clientes</a>
            <a href="ranking_clientes.php"><i class="bi bi-trophy"></i> Ranking clientes</a>

            <a href="../login/cerrar_sesion.php" class="logout"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</a>
        </nav>
    </aside>

    <main class="admin-main">

        <header class="admin-header">
            <div>
                <p class="mini-title">Clientes registrados</p>
                <h1>Gestión de clientes</h1>
                <p class="admin-email">
                    Admin: <?= htmlspecialchars($nombreAdmin); ?> | <?= htmlspecialchars($correoAdmin); ?>
                </p>
            </div>

            <div class="admin-profile">
                <div class="profile-icon">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <strong>Clientes</strong>
                    <span>Compras y detalles</span>
                </div>
            </div>
        </header>

        <section class="clientes-hero">
            <div class="clientes-hero-icon">
                <i class="bi bi-person-hearts"></i>
            </div>

            <div>
                <h2>Clientes con historial completo</h2>
                <p>
                    Revisa cada cliente, sus compras, juegos comprados, fechas, estados y monto gastado.
                    Ideal para detectar clientes fieles y enviar promociones especiales.
                </p>
            </div>
        </section>

        <section class="clientes-summary">
            <article class="cliente-summary-card">
                <i class="bi bi-people"></i>
                <div>
                    <p>Total clientes</p>
                    <h2><?= $totalClientes; ?></h2>
                </div>
            </article>

            <article class="cliente-summary-card active-client-card">
                <i class="bi bi-person-check"></i>
                <div>
                    <p>Activos</p>
                    <h2><?= $totalActivos; ?></h2>
                </div>
            </article>

            <article class="cliente-summary-card verified-client-card">
                <i class="bi bi-patch-check"></i>
                <div>
                    <p>Verificados</p>
                    <h2><?= $totalVerificados; ?></h2>
                </div>
            </article>

            <article class="cliente-summary-card money-client-card">
                <i class="bi bi-cash-coin"></i>
                <div>
                    <p>Ventas realizadas</p>
                    <h2><?= $totalVentasRealizadas; ?></h2>
                </div>
            </article>
        </section>

        <section class="admin-card clientes-filter-card">
            <div class="admin-card-title">
                <div>
                    <p class="mini-title">Buscar cliente</p>
                    <h2>Filtro rápido</h2>
                </div>
            </div>

            <div class="clientes-filters">
                <div class="filter-input">
                    <i class="bi bi-search"></i>
                    <input type="text" id="buscarCliente" placeholder="Buscar por nombre o correo...">
                </div>

                <select id="filtroCliente">
                    <option value="todos">Todos</option>
                    <option value="concompras">Con compras</option>
                    <option value="sincompras">Sin compras</option>
                    <option value="pendiente">Con pendientes</option>
                    <option value="verificado">Verificados</option>
                </select>
            </div>
        </section>

        <section class="clientes-grid" id="clientesGrid">

            <?php if ($clientes && mysqli_num_rows($clientes) > 0) { ?>
                <?php while ($cliente = mysqli_fetch_assoc($clientes)) { ?>
                    <?php
                        $idCliente = (int)$cliente["id_usuario"];
                        $totalPedidos = (int)$cliente["total_pedidos"];
                        $completadas = (int)$cliente["compras_completadas"];
                        $pendientes = (int)$cliente["compras_pendientes"];
                        $canceladas = (int)$cliente["compras_canceladas"];
                        $totalGastado = (float)$cliente["total_gastado"];
                        $verificado = (int)$cliente["verificado"] === 1;

                        $tipoCliente = "sincompras";
                        if ($completadas > 0) $tipoCliente = "concompras";
                        if ($pendientes > 0) $tipoCliente .= " pendiente";
                        if ($verificado) $tipoCliente .= " verificado";

                        $sqlUltimasCompras = "
                            SELECT 
                                v.id_venta,
                                v.total,
                                v.estado,
                                v.fecha_venta,
                                v.fecha_finalizada
                            FROM ventas v
                            WHERE v.id_usuario = $idCliente
                            ORDER BY v.fecha_venta DESC
                            LIMIT 3
                        ";

                        $ultimasCompras = mysqli_query($conn, $sqlUltimasCompras);
                    ?>

                    <article 
                        class="cliente-card"
                        data-nombre="<?= htmlspecialchars($cliente["nombre"]); ?>"
                        data-correo="<?= htmlspecialchars($cliente["correo"]); ?>"
                        data-tipo="<?= htmlspecialchars($tipoCliente); ?>"
                    >
                        <div class="cliente-card-top">
                            <div class="cliente-avatar">
                                <?= strtoupper(substr($cliente["nombre"], 0, 1)); ?>
                            </div>

                            <div>
                                <h2><?= htmlspecialchars($cliente["nombre"]); ?></h2>
                                <p>
                                    <i class="bi bi-envelope"></i>
                                    <?= htmlspecialchars($cliente["correo"]); ?>
                                </p>
                            </div>

                            <span class="cliente-status <?= $cliente["estado"] === "activo" ? "cliente-activo" : "cliente-inactivo"; ?>">
                                <?= htmlspecialchars($cliente["estado"]); ?>
                            </span>
                        </div>

                        <div class="cliente-badges">
                            <span class="<?= $verificado ? 'badge-ok' : 'badge-warn'; ?>">
                                <i class="bi <?= $verificado ? 'bi-patch-check' : 'bi-exclamation-circle'; ?>"></i>
                                <?= $verificado ? "Verificado" : "No verificado"; ?>
                            </span>

                            <span>
                                <i class="bi bi-calendar3"></i>
                                Registro: <?= formatoFechaHora($cliente["fecha_registro"]); ?>
                            </span>
                        </div>

                        <div class="cliente-stats">
                            <div>
                                <strong><?= $completadas; ?></strong>
                                <span>Completadas</span>
                            </div>

                            <div>
                                <strong><?= $pendientes; ?></strong>
                                <span>Pendientes</span>
                            </div>

                            <div>
                                <strong><?= $canceladas; ?></strong>
                                <span>Canceladas</span>
                            </div>
                        </div>

                        <div class="cliente-total">
                            <span>Total gastado</span>
                            <strong>Bs. <?= number_format($totalGastado, 2); ?></strong>
                        </div>

                        <div class="cliente-compras-box">
                            <h3>
                                <i class="bi bi-bag-check"></i>
                                Últimas compras
                            </h3>

                            <?php if ($ultimasCompras && mysqli_num_rows($ultimasCompras) > 0) { ?>
                                <?php while ($venta = mysqli_fetch_assoc($ultimasCompras)) { ?>
                                    <?php
                                        $estado = $venta["estado"];
                                        $estadoClass = "estado-pendiente";
                                        if ($estado === "realizada") $estadoClass = "estado-realizada";
                                        if ($estado === "cancelada") $estadoClass = "estado-cancelada";
                                    ?>

                                    <div class="cliente-compra-item">
                                        <div>
                                            <strong>Venta #<?= (int)$venta["id_venta"]; ?></strong>
                                            <span><?= formatoFechaHora($venta["fecha_venta"]); ?></span>
                                        </div>

                                        <div>
                                            <b>Bs. <?= number_format($venta["total"], 2); ?></b>
                                            <em class="<?= $estadoClass; ?>"><?= htmlspecialchars($estado); ?></em>
                                        </div>
                                    </div>
                                <?php } ?>
                            <?php } else { ?>
                                <p class="sin-compras">Este cliente todavía no tiene compras.</p>
                            <?php } ?>
                        </div>

                        <button
                            type="button"
                            class="btn-ver-cliente"
                            data-cliente="<?= $idCliente; ?>"
                            data-nombre="<?= htmlspecialchars($cliente["nombre"]); ?>"
                        >
                            <i class="bi bi-eye"></i>
                            Ver detalle completo
                        </button>

                        <div class="cliente-detalle-completo d-none" id="detalleCliente<?= $idCliente; ?>">
                            <?php
                                $sqlVentasDetalle = "
                                    SELECT 
                                        v.id_venta,
                                        v.total,
                                        v.estado,
                                        v.metodo_pago,
                                        v.fecha_venta,
                                        v.fecha_finalizada
                                    FROM ventas v
                                    WHERE v.id_usuario = $idCliente
                                    ORDER BY v.fecha_venta DESC
                                ";

                                $ventasDetalle = mysqli_query($conn, $sqlVentasDetalle);
                            ?>

                            <?php if ($ventasDetalle && mysqli_num_rows($ventasDetalle) > 0) { ?>
                                <?php while ($ventaDetalle = mysqli_fetch_assoc($ventasDetalle)) { ?>
                                    <?php
                                        $idVenta = (int)$ventaDetalle["id_venta"];

                                        $sqlJuegosVenta = "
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

                                        $juegosVenta = mysqli_query($conn, $sqlJuegosVenta);
                                    ?>

                                    <div class="cliente-venta-detalle">
                                        <div class="cliente-venta-header">
                                            <div>
                                                <strong>Venta #<?= $idVenta; ?></strong>
                                                <span>Pedido: <?= formatoFechaHora($ventaDetalle["fecha_venta"]); ?></span>
                                                <span>Finalización: <?= formatoFechaHora($ventaDetalle["fecha_finalizada"]); ?></span>
                                            </div>

                                            <div>
                                                <b>Bs. <?= number_format($ventaDetalle["total"], 2); ?></b>
                                                <em class="estado-<?= htmlspecialchars($ventaDetalle["estado"]); ?>">
                                                    <?= htmlspecialchars($ventaDetalle["estado"]); ?>
                                                </em>
                                            </div>
                                        </div>

                                        <div class="cliente-juegos-list">
                                            <?php if ($juegosVenta && mysqli_num_rows($juegosVenta) > 0) { ?>
                                                <?php while ($juegoVenta = mysqli_fetch_assoc($juegosVenta)) { ?>
                                                    <div class="cliente-juego-item">
                                                        <?php if (!empty($juegoVenta["imagen_principal"])) { ?>
                                                            <img src="../<?= htmlspecialchars($juegoVenta["imagen_principal"]); ?>" alt="<?= htmlspecialchars($juegoVenta["nombre_juego"]); ?>">
                                                        <?php } else { ?>
                                                            <div class="no-img-game"><i class="bi bi-controller"></i></div>
                                                        <?php } ?>

                                                        <div>
                                                            <strong><?= htmlspecialchars($juegoVenta["nombre_juego"]); ?></strong>
                                                            <span><i class="bi bi-tag"></i> <?= htmlspecialchars($juegoVenta["nombre_categoria"] ?? "Sin categoría"); ?></span>
                                                            <span><i class="bi bi-display"></i> <?= htmlspecialchars($juegoVenta["plataformas"] ?? "Sin plataforma"); ?></span>
                                                            <span><i class="bi bi-cart-check"></i> Cantidad: <?= (int)$juegoVenta["cantidad"]; ?> | Unitario: Bs. <?= number_format($juegoVenta["precio_unitario"], 2); ?></span>
                                                            <p><?= htmlspecialchars($juegoVenta["detalle"] ?: ($juegoVenta["descripcion"] ?? "Sin detalle registrado.")); ?></p>
                                                        </div>

                                                        <b>Bs. <?= number_format($juegoVenta["subtotal"], 2); ?></b>
                                                    </div>
                                                <?php } ?>
                                            <?php } ?>
                                        </div>
                                    </div>

                                <?php } ?>
                            <?php } else { ?>
                                <div class="cliente-venta-detalle">
                                    <p class="sin-compras mb-0">Sin historial de compras todavía.</p>
                                </div>
                            <?php } ?>
                        </div>
                    </article>

                <?php } ?>
            <?php } else { ?>
                <div class="empty-clientes">
                    <i class="bi bi-people"></i>
                    <h2>No hay clientes registrados</h2>
                    <p>Cuando se creen cuentas de cliente, aparecerán aquí.</p>
                </div>
            <?php } ?>

        </section>

        <div class="empty-clientes d-none" id="emptyClientes">
            <i class="bi bi-search"></i>
            <h2>No se encontraron clientes</h2>
            <p>Prueba con otro nombre, correo o filtro.</p>
        </div>

    </main>
</div>

<div class="cliente-modal-overlay" id="clienteModalOverlay">
    <div class="cliente-modal">
        <button type="button" class="cliente-modal-close" id="cerrarClienteModal">
            <i class="bi bi-x-lg"></i>
        </button>

        <div class="cliente-modal-header">
            <p class="mini-title">Detalle completo del cliente</p>
            <h2 id="modalClienteNombre">Cliente</h2>
        </div>

        <div class="cliente-modal-body" id="modalClienteBody"></div>
    </div>
</div>

<script src="../phpJS/admin_global.js"></script>
<script src="../phpJS/clientes.js"></script>
</body>
</html>