<?php
include("../config/seguridad_admin.php");
include("../config/conexion.php");

function obtenerTotal($conn, $sql) {
    $resultado = mysqli_query($conn, $sql);
    if ($resultado) {
        $fila = mysqli_fetch_assoc($resultado);
        return $fila["total"] ?? 0;
    }
    return 0;
}

function formatoFechaHora($fecha) {
    if (!$fecha) return "Sin fecha";
    return date("d/m/Y - H:i", strtotime($fecha));
}

$idAdmin = $_SESSION["id_usuario"] ?? 0;
$nombreAdmin = $_SESSION["nombre"] ?? "Administrador";
$correoAdmin = $_SESSION["correo"] ?? "";
$rolAdmin = $_SESSION["rol"] ?? "admin";

$totalJuegos = obtenerTotal($conn, "SELECT COUNT(*) AS total FROM juegos");
$totalClientes = obtenerTotal($conn, "
    SELECT COUNT(*) AS total 
    FROM usuarios u
    INNER JOIN roles r ON u.id_rol = r.id_rol
    WHERE r.nombre_rol = 'cliente'
");
$totalVentasPendientes = obtenerTotal($conn, "SELECT COUNT(*) AS total FROM ventas WHERE estado = 'pendiente'");
$totalVentasCompletadas = obtenerTotal($conn, "SELECT COUNT(*) AS total FROM ventas WHERE estado = 'realizada'");
$totalVentasCanceladas = obtenerTotal($conn, "SELECT COUNT(*) AS total FROM ventas WHERE estado = 'cancelada'");
$totalStockBajo = obtenerTotal($conn, "SELECT COUNT(*) AS total FROM juegos WHERE stock BETWEEN 1 AND 5 AND estado = 'activo'");
$totalAgotados = obtenerTotal($conn, "SELECT COUNT(*) AS total FROM juegos WHERE stock = 0 AND estado = 'activo'");

$sqlGanancia = mysqli_query($conn, "
    SELECT COALESCE(SUM(total), 0) AS total 
    FROM ventas 
    WHERE estado = 'realizada'
");

$gananciaTotal = 0;
if ($sqlGanancia) {
    $gananciaTotal = mysqli_fetch_assoc($sqlGanancia)["total"];
}

$sqlStockAlertas = mysqli_query($conn, "
    SELECT nombre, stock, precio, imagen_principal
    FROM juegos
    WHERE estado = 'activo' AND stock <= 5
    ORDER BY stock ASC, nombre ASC
    LIMIT 6
");

$sqlVentasRecientes = mysqli_query($conn, "
    SELECT 
        v.id_venta,
        v.total,
        v.estado,
        v.fecha_venta,
        u.nombre AS cliente,
        u.correo
    FROM ventas v
    INNER JOIN usuarios u ON v.id_usuario = u.id_usuario
    ORDER BY v.fecha_venta DESC
    LIMIT 5
");

$sqlClienteTop = mysqli_query($conn, "
    SELECT 
        u.id_usuario,
        u.nombre,
        u.correo,
        COUNT(v.id_venta) AS compras,
        COALESCE(SUM(v.total), 0) AS total_gastado
    FROM usuarios u
    INNER JOIN roles r ON u.id_rol = r.id_rol
    LEFT JOIN ventas v 
        ON u.id_usuario = v.id_usuario 
        AND v.estado = 'realizada'
    WHERE r.nombre_rol = 'cliente'
    GROUP BY u.id_usuario, u.nombre, u.correo
    ORDER BY total_gastado DESC, compras DESC
    LIMIT 1
");

$clienteTop = null;
if ($sqlClienteTop && mysqli_num_rows($sqlClienteTop) > 0) {
    $clienteTop = mysqli_fetch_assoc($sqlClienteTop);
}

$sqlAdminPerfil = mysqli_query($conn, "
    SELECT 
        u.nombre,
        u.correo,
        p.telefono,
        p.ciudad
    FROM usuarios u
    LEFT JOIN perfiles_usuario p ON u.id_usuario = p.id_usuario
    WHERE u.id_usuario = $idAdmin
    LIMIT 1
");

$telefonoAdmin = "Sin celular";
$ciudadAdmin = "Cochabamba";

if ($sqlAdminPerfil && mysqli_num_rows($sqlAdminPerfil) > 0) {
    $perfil = mysqli_fetch_assoc($sqlAdminPerfil);
    $telefonoAdmin = $perfil["telefono"] ?: "Sin celular";
    $ciudadAdmin = $perfil["ciudad"] ?: "Cochabamba";
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Papato Games | Dashboard Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="../phpStyles/admin_global.css">
    <link rel="stylesheet" href="../phpStyles/dashboard.css">
</head>
<body>

<div class="admin-wrapper">

    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <div class="brand-admin">
            <img src="../logo img/PAPATO GAMES.png" alt="Papato Games">
            <h2>PAPATO GAMES</h2>
            <p>Panel administrativo</p>
        </div>

        <nav class="admin-menu">
            <p class="menu-title">Principal</p>

            <a href="dashboard.php" class="active">
                <i class="bi bi-speedometer2"></i>
                Dashboard
            </a>

            <p class="menu-title">Juegos</p>

            <a href="juegos.php">
                <i class="bi bi-controller"></i>
                Lista de juegos
            </a>

            <a href="agregar_juego.php">
                <i class="bi bi-plus-circle"></i>
                Agregar juego
            </a>

            <a href="stock.php">
                <i class="bi bi-box-seam"></i>
                Stock
            </a>

            <p class="menu-title">Ventas</p>

            <a href="ventas_pendientes.php">
                <i class="bi bi-hourglass-split"></i>
                Ventas pendientes
            </a>

            <a href="ventas_completadas.php">
                <i class="bi bi-check-circle"></i>
                Ventas completadas
            </a>

            <a href="ventas_canceladas.php">
                <i class="bi bi-x-circle"></i>
                Ventas canceladas
            </a>

            <a href="historial_ventas.php">
                <i class="bi bi-clock-history"></i>
                Historial de ventas
            </a>

            <p class="menu-title">Marketing</p>

            <a href="promociones.php">
                <i class="bi bi-stars"></i>
                Promociones
            </a>

            <p class="menu-title">Clientes</p>

            <a href="clientes.php">
                <i class="bi bi-people"></i>
                Clientes
            </a>

            <a href="ranking_clientes.php">
                <i class="bi bi-trophy"></i>
                Ranking clientes
            </a>

            <a href="../login/cerrar_sesion.php" class="logout">
                <i class="bi bi-box-arrow-right"></i>
                Cerrar sesión
            </a>
        </nav>
    </aside>

    <!-- MAIN -->
    <main class="admin-main">

        <!-- HEADER -->
        <header class="admin-header dashboard-header">
            <div>
                <p class="mini-title">Bienvenido al panel</p>
                <h1>Hola, <?= htmlspecialchars($nombreAdmin); ?></h1>
                <p class="admin-email"><?= htmlspecialchars($correoAdmin); ?></p>
            </div>

            <div class="admin-profile">
                <div class="profile-icon">
                    <i class="bi bi-person-gear"></i>
                </div>
                <div>
                    <strong>Administrador</strong>
                    <span>Sesión activa</span>
                </div>
            </div>
        </header>

        <!-- PERFIL ADMIN -->
        <section class="admin-hero-card">
            <div class="admin-hero-left">
                <div class="admin-avatar">
                    <i class="bi bi-person-badge"></i>
                </div>

                <div>
                    <p class="mini-title">Mi cuenta</p>
                    <h2><?= htmlspecialchars($nombreAdmin); ?></h2>
                    <p>
                        <i class="bi bi-envelope"></i>
                        <?= htmlspecialchars($correoAdmin); ?>
                    </p>
                    <p>
                        <i class="bi bi-whatsapp"></i>
                        <?= htmlspecialchars($telefonoAdmin); ?>
                    </p>
                    <p>
                        <i class="bi bi-geo-alt"></i>
                        <?= htmlspecialchars($ciudadAdmin); ?>
                    </p>
                </div>
            </div>

            <div class="admin-hero-actions">
                <a href="perfil_admin.php" class="btn-admin-primary">
                    <i class="bi bi-pencil-square"></i>
                    Editar perfil
                </a>

                <span class="status-badge">
                    <i class="bi bi-shield-check"></i>
                    Rol: <?= htmlspecialchars($rolAdmin); ?>
                </span>
            </div>
        </section>

        <!-- STATS -->
        <section class="dashboard-stats">
            <article class="dash-stat-card">
                <div class="dash-icon icon-yellow">
                    <i class="bi bi-controller"></i>
                </div>
                <div>
                    <p>Juegos registrados</p>
                    <h2><?= $totalJuegos; ?></h2>
                </div>
            </article>

            <article class="dash-stat-card">
                <div class="dash-icon icon-blue">
                    <i class="bi bi-people"></i>
                </div>
                <div>
                    <p>Clientes</p>
                    <h2><?= $totalClientes; ?></h2>
                </div>
            </article>

            <article class="dash-stat-card">
                <div class="dash-icon icon-orange">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <div>
                    <p>Ventas pendientes</p>
                    <h2><?= $totalVentasPendientes; ?></h2>
                </div>
            </article>

            <article class="dash-stat-card">
                <div class="dash-icon icon-green">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <p>Ventas completadas</p>
                    <h2><?= $totalVentasCompletadas; ?></h2>
                </div>
            </article>

            <article class="dash-stat-card warning-card">
                <div class="dash-icon icon-warning">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div>
                    <p>Stock bajo</p>
                    <h2><?= $totalStockBajo; ?></h2>
                </div>
            </article>

            <article class="dash-stat-card danger-card">
                <div class="dash-icon icon-red">
                    <i class="bi bi-x-octagon"></i>
                </div>
                <div>
                    <p>Agotados</p>
                    <h2><?= $totalAgotados; ?></h2>
                </div>
            </article>

            <article class="dash-stat-card">
                <div class="dash-icon icon-cyan">
                    <i class="bi bi-cash-coin"></i>
                </div>
                <div>
                    <p>Ganancia estimada</p>
                    <h2>Bs. <?= number_format($gananciaTotal, 2); ?></h2>
                </div>
            </article>

            <article class="dash-stat-card">
                <div class="dash-icon icon-red">
                    <i class="bi bi-x-circle"></i>
                </div>
                <div>
                    <p>Ventas canceladas</p>
                    <h2><?= $totalVentasCanceladas; ?></h2>
                </div>
            </article>
        </section>

        <!-- ALERTAS + CLIENTE TOP -->
        <section class="dashboard-grid-2">

            <!-- ALERTAS STOCK -->
            <article class="admin-card">
                <div class="admin-card-title">
                    <div>
                        <p class="mini-title">Alertas de inventario</p>
                        <h2>Stock que necesita atención</h2>
                    </div>

                    <?php if ($totalStockBajo > 0 || $totalAgotados > 0) { ?>
                        <span class="badge-warning-admin">
                            <i class="bi bi-bell"></i>
                            Revisar stock
                        </span>
                    <?php } else { ?>
                        <span class="status-badge">
                            <i class="bi bi-check-circle"></i>
                            Todo bien
                        </span>
                    <?php } ?>
                </div>

                <div class="stock-alert-list">
                    <?php if ($sqlStockAlertas && mysqli_num_rows($sqlStockAlertas) > 0) { ?>
                        <?php while ($juego = mysqli_fetch_assoc($sqlStockAlertas)) { ?>
                            <?php
                                $stock = (int)$juego["stock"];
                                $clase = $stock === 0 ? "stock-danger" : "stock-warning";
                                $texto = $stock === 0 ? "Agotado" : "Stock bajo";
                            ?>

                            <div class="stock-alert-item <?= $clase; ?>">
                                <img src="../<?= htmlspecialchars($juego["imagen_principal"]); ?>" alt="<?= htmlspecialchars($juego["nombre"]); ?>">

                                <div class="stock-alert-info">
                                    <h3><?= htmlspecialchars($juego["nombre"]); ?></h3>
                                    <p>Precio: Bs. <?= number_format($juego["precio"], 2); ?></p>
                                </div>

                                <div class="stock-alert-badge">
                                    <strong><?= $stock; ?></strong>
                                    <span><?= $texto; ?></span>
                                </div>
                            </div>
                        <?php } ?>
                    <?php } else { ?>
                        <div class="empty-panel">
                            <i class="bi bi-check-circle"></i>
                            <h3>Inventario saludable</h3>
                            <p>No hay juegos con stock bajo ni agotados.</p>
                        </div>
                    <?php } ?>
                </div>

                <div class="mt-3">
                    <a href="stock.php" class="btn-admin-outline">
                        <i class="bi bi-box-seam"></i>
                        Ir a control de stock
                    </a>
                </div>
            </article>

            <!-- CLIENTE TOP -->
            <article class="admin-card client-top-card">
                <div class="admin-card-title">
                    <div>
                        <p class="mini-title">Cliente destacado</p>
                        <h2>Top cliente</h2>
                    </div>
                    <span class="badge-warning-admin">
                        <i class="bi bi-trophy"></i>
                        Ranking
                    </span>
                </div>

                <?php if ($clienteTop && (float)$clienteTop["total_gastado"] > 0) { ?>
                    <div class="client-top-box">
                        <div class="client-medal">
                            <i class="bi bi-trophy-fill"></i>
                        </div>

                        <h3><?= htmlspecialchars($clienteTop["nombre"]); ?></h3>
                        <p><?= htmlspecialchars($clienteTop["correo"]); ?></p>

                        <div class="client-top-data">
                            <div>
                                <strong><?= (int)$clienteTop["compras"]; ?></strong>
                                <span>Compras</span>
                            </div>
                            <div>
                                <strong>Bs. <?= number_format($clienteTop["total_gastado"], 2); ?></strong>
                                <span>Total gastado</span>
                            </div>
                        </div>

                        <a href="promociones.php" class="btn-admin-primary mt-3">
                            <i class="bi bi-gift"></i>
                            Crear promoción especial
                        </a>
                    </div>
                <?php } else { ?>
                    <div class="empty-panel">
                        <i class="bi bi-person-heart"></i>
                        <h3>Aún no hay cliente top</h3>
                        <p>Cuando existan ventas completadas, aquí aparecerá el mejor cliente.</p>
                    </div>
                <?php } ?>
            </article>

        </section>

        <!-- VENTAS RECIENTES -->
        <section class="admin-card mt-4">
            <div class="admin-card-title">
                <div>
                    <p class="mini-title">Movimientos recientes</p>
                    <h2>Últimas ventas registradas</h2>
                </div>

                <a href="historial_ventas.php" class="btn-admin-outline">
                    <i class="bi bi-clock-history"></i>
                    Ver historial
                </a>
            </div>

            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th># Venta</th>
                            <th>Cliente</th>
                            <th>Correo</th>
                            <th>Total</th>
                            <th>Estado</th>
                            <th>Fecha y hora</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($sqlVentasRecientes && mysqli_num_rows($sqlVentasRecientes) > 0) { ?>
                            <?php while ($venta = mysqli_fetch_assoc($sqlVentasRecientes)) { ?>
                                <?php
                                    $estado = $venta["estado"];
                                    $badge = "status-neutral";

                                    if ($estado === "pendiente") $badge = "status-pending";
                                    if ($estado === "realizada") $badge = "status-success";
                                    if ($estado === "cancelada") $badge = "status-cancel";
                                ?>

                                <tr>
                                    <td>#<?= (int)$venta["id_venta"]; ?></td>
                                    <td><?= htmlspecialchars($venta["cliente"]); ?></td>
                                    <td><?= htmlspecialchars($venta["correo"]); ?></td>
                                    <td>Bs. <?= number_format($venta["total"], 2); ?></td>
                                    <td>
                                        <span class="sale-status <?= $badge; ?>">
                                            <?= htmlspecialchars($estado); ?>
                                        </span>
                                    </td>
                                    <td><?= formatoFechaHora($venta["fecha_venta"]); ?></td>
                                </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted-admin py-4">
                                    Todavía no hay ventas registradas.
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </section>

    </main>
</div>

<script src="../phpJS/admin_global.js"></script>
<script src="../phpJS/dashboard.js"></script>
</body>
</html>