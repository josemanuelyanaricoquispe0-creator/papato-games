<?php
include("../config/seguridad_admin.php");
include("../config/conexion.php");

$mensaje = "";
$tipoMensaje = "";

/* =========================================================
   ACTIVAR / DESACTIVAR JUEGO
========================================================= */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion_estado"])) {
    $idJuego = intval($_POST["id_juego"] ?? 0);
    $nuevoEstado = $_POST["nuevo_estado"] ?? "";

    if ($idJuego > 0 && in_array($nuevoEstado, ["activo", "inactivo"])) {
        $sqlEstado = "UPDATE juegos SET estado = ? WHERE id_juego = ?";
        $stmtEstado = mysqli_prepare($conn, $sqlEstado);
        mysqli_stmt_bind_param($stmtEstado, "si", $nuevoEstado, $idJuego);

        if (mysqli_stmt_execute($stmtEstado)) {
            $mensaje = $nuevoEstado === "activo"
                ? "Juego activado correctamente."
                : "Juego desactivado correctamente.";
            $tipoMensaje = "ok";
        } else {
            $mensaje = "Error al cambiar el estado del juego.";
            $tipoMensaje = "error";
        }
    }
}

/* =========================================================
   CONSULTA DE JUEGOS
========================================================= */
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
        j.estado,
        j.fecha_registro,
        c.nombre_categoria,
        COALESCE(GROUP_CONCAT(p.nombre_plataforma SEPARATOR ' / '), 'Sin plataforma') AS plataformas
    FROM juegos j
    INNER JOIN categorias c ON j.id_categoria = c.id_categoria
    LEFT JOIN juegos_plataformas jp ON j.id_juego = jp.id_juego
    LEFT JOIN plataformas p ON jp.id_plataforma = p.id_plataforma
    GROUP BY 
        j.id_juego,
        j.nombre,
        j.precio,
        j.descripcion,
        j.detalle,
        j.imagen_principal,
        j.stock,
        j.vendidos,
        j.estado,
        j.fecha_registro,
        c.nombre_categoria
    ORDER BY j.id_juego DESC
";

$juegos = mysqli_query($conn, $sqlJuegos);

$totalJuegos = 0;
$totalActivos = 0;
$totalInactivos = 0;
$totalAgotados = 0;
$totalStockBajo = 0;

$sqlResumen = mysqli_query($conn, "
    SELECT 
        COUNT(*) AS total,
        SUM(CASE WHEN estado = 'activo' THEN 1 ELSE 0 END) AS activos,
        SUM(CASE WHEN estado = 'inactivo' THEN 1 ELSE 0 END) AS inactivos,
        SUM(CASE WHEN stock = 0 THEN 1 ELSE 0 END) AS agotados,
        SUM(CASE WHEN stock BETWEEN 1 AND 5 THEN 1 ELSE 0 END) AS stock_bajo
    FROM juegos
");

if ($sqlResumen) {
    $resumen = mysqli_fetch_assoc($sqlResumen);
    $totalJuegos = $resumen["total"] ?? 0;
    $totalActivos = $resumen["activos"] ?? 0;
    $totalInactivos = $resumen["inactivos"] ?? 0;
    $totalAgotados = $resumen["agotados"] ?? 0;
    $totalStockBajo = $resumen["stock_bajo"] ?? 0;
}

$nombreAdmin = $_SESSION["nombre"] ?? "Administrador";
$correoAdmin = $_SESSION["correo"] ?? "";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Papato Games | Juegos Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="../phpStyles/admin_global.css">
    <link rel="stylesheet" href="../phpStyles/juegos.css">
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

            <a href="dashboard.php">
                <i class="bi bi-speedometer2"></i>
                Dashboard
            </a>

            <p class="menu-title">Juegos</p>

            <a href="juegos.php" class="active">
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
        <header class="admin-header">
            <div>
                <p class="mini-title">Gestión de catálogo</p>
                <h1>Lista de juegos</h1>
                <p class="admin-email">
                    Admin: <?= htmlspecialchars($nombreAdmin); ?> | <?= htmlspecialchars($correoAdmin); ?>
                </p>
            </div>

            <div class="admin-profile">
                <div class="profile-icon">
                    <i class="bi bi-controller"></i>
                </div>
                <div>
                    <strong>Catálogo</strong>
                    <span>Juegos digitales</span>
                </div>
            </div>
        </header>

        <?php if ($mensaje !== "") { ?>
            <div class="admin-alert <?= $tipoMensaje === 'ok' ? 'admin-alert-ok' : 'admin-alert-error'; ?>">
                <i class="bi <?= $tipoMensaje === 'ok' ? 'bi-check-circle' : 'bi-exclamation-triangle'; ?>"></i>
                <?= htmlspecialchars($mensaje); ?>
            </div>
        <?php } ?>

        <!-- RESUMEN -->
        <section class="games-summary">
            <article class="game-summary-card">
                <i class="bi bi-collection-play"></i>
                <div>
                    <p>Total juegos</p>
                    <h2><?= $totalJuegos; ?></h2>
                </div>
            </article>

            <article class="game-summary-card active-card">
                <i class="bi bi-check-circle"></i>
                <div>
                    <p>Activos</p>
                    <h2><?= $totalActivos; ?></h2>
                </div>
            </article>

            <article class="game-summary-card inactive-card">
                <i class="bi bi-pause-circle"></i>
                <div>
                    <p>Inactivos</p>
                    <h2><?= $totalInactivos; ?></h2>
                </div>
            </article>

            <article class="game-summary-card warning-card">
                <i class="bi bi-exclamation-triangle"></i>
                <div>
                    <p>Stock bajo</p>
                    <h2><?= $totalStockBajo; ?></h2>
                </div>
            </article>

            <article class="game-summary-card danger-card">
                <i class="bi bi-x-octagon"></i>
                <div>
                    <p>Agotados</p>
                    <h2><?= $totalAgotados; ?></h2>
                </div>
            </article>
        </section>

        <!-- FILTROS -->
        <section class="admin-card games-filter-card">
            <div class="games-filter-header">
                <div>
                    <p class="mini-title">Buscar y filtrar</p>
                    <h2>Control del catálogo</h2>
                </div>

                <a href="agregar_juego.php" class="btn-admin-primary">
                    <i class="bi bi-plus-circle"></i>
                    Agregar nuevo juego
                </a>
            </div>

            <div class="games-filters">
                <div class="filter-input">
                    <i class="bi bi-search"></i>
                    <input type="text" id="buscarJuegoAdmin" placeholder="Buscar por nombre, categoría o plataforma...">
                </div>

                <select id="filtroEstadoAdmin">
                    <option value="todos">Todos los estados</option>
                    <option value="activo">Activos</option>
                    <option value="inactivo">Inactivos</option>
                </select>

                <select id="filtroStockAdmin">
                    <option value="todos">Todo el stock</option>
                    <option value="bueno">Stock bueno</option>
                    <option value="bajo">Stock bajo</option>
                    <option value="agotado">Agotados</option>
                </select>
            </div>
        </section>

        <!-- GRID JUEGOS -->
        <section class="games-grid" id="gamesGridAdmin">

            <?php if ($juegos && mysqli_num_rows($juegos) > 0) { ?>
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
                        $estado = $juego["estado"];
                        $categoria = $juego["nombre_categoria"];
                        $plataformas = $juego["plataformas"];
                        $fecha = $juego["fecha_registro"];

                        $stockEstado = "bueno";
                        $stockTexto = "Stock bueno";

                        if ($stock === 0) {
                            $stockEstado = "agotado";
                            $stockTexto = "Agotado";
                        } elseif ($stock <= 5) {
                            $stockEstado = "bajo";
                            $stockTexto = "Stock bajo";
                        }

                        $nuevoEstado = $estado === "activo" ? "inactivo" : "activo";
                        $textoBotonEstado = $estado === "activo" ? "Desactivar" : "Activar";
                        $iconoBotonEstado = $estado === "activo" ? "bi-pause-circle" : "bi-check-circle";
                    ?>

                    <article 
                        class="admin-game-card <?= $estado === 'inactivo' ? 'game-inactive' : ''; ?>"
                        data-nombre="<?= htmlspecialchars($nombre); ?>"
                        data-categoria="<?= htmlspecialchars($categoria); ?>"
                        data-plataforma="<?= htmlspecialchars($plataformas); ?>"
                        data-estado="<?= htmlspecialchars($estado); ?>"
                        data-stockestado="<?= htmlspecialchars($stockEstado); ?>"
                    >
                        <div class="game-img-box">
                            <img src="../<?= htmlspecialchars($imagen); ?>" alt="<?= htmlspecialchars($nombre); ?>">

                            <span class="game-status <?= $estado === 'activo' ? 'status-active' : 'status-inactive'; ?>">
                                <?= htmlspecialchars($estado); ?>
                            </span>
                        </div>

                        <div class="game-card-body">
                            <h3><?= htmlspecialchars($nombre); ?></h3>

                            <p class="game-category">
                                <i class="bi bi-tag"></i>
                                <?= htmlspecialchars($categoria); ?>
                            </p>

                            <p class="game-platform">
                                <i class="bi bi-display"></i>
                                <?= htmlspecialchars($plataformas); ?>
                            </p>

                            <div class="game-price-row">
                                <span class="game-price">Bs. <?= number_format($precio, 2); ?></span>

                                <span class="game-stock <?= $stockEstado; ?>">
                                    <?= $stockTexto; ?>: <?= $stock; ?>
                                </span>
                            </div>

                            <p class="game-description">
                                <?= htmlspecialchars($descripcion); ?>
                            </p>

                            <div class="game-mini-data">
                                <span>
                                    <i class="bi bi-cart-check"></i>
                                    Vendidos: <?= $vendidos; ?>
                                </span>

                                <span>
                                    <i class="bi bi-calendar3"></i>
                                    <?= date("d/m/Y", strtotime($fecha)); ?>
                                </span>
                            </div>

                            <div class="game-actions">
                                <button
                                    type="button"
                                    class="btn-game-detail"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalDetalleJuego"
                                    data-nombre="<?= htmlspecialchars($nombre); ?>"
                                    data-precio="Bs. <?= number_format($precio, 2); ?>"
                                    data-categoria="<?= htmlspecialchars($categoria); ?>"
                                    data-plataforma="<?= htmlspecialchars($plataformas); ?>"
                                    data-stock="<?= $stock; ?>"
                                    data-vendidos="<?= $vendidos; ?>"
                                    data-estado="<?= htmlspecialchars($estado); ?>"
                                    data-descripcion="<?= htmlspecialchars($descripcion); ?>"
                                    data-detalle="<?= htmlspecialchars($detalle); ?>"
                                    data-imagen="../<?= htmlspecialchars($imagen); ?>"
                                    data-fecha="<?= date("d/m/Y - H:i", strtotime($fecha)); ?>"
                                >
                                    <i class="bi bi-eye"></i>
                                    Ver detalle
                                </button>

                                <a href="editar_juego.php?id=<?= $idJuego; ?>" class="btn-game-edit">
                                    <i class="bi bi-pencil-square"></i>
                                    Editar
                                </a>

                                <form method="POST" class="form-estado-juego">
                                    <input type="hidden" name="id_juego" value="<?= $idJuego; ?>">
                                    <input type="hidden" name="nuevo_estado" value="<?= $nuevoEstado; ?>">
                                    <input type="hidden" name="accion_estado" value="1">

                                    <button type="submit" class="btn-game-state">
                                        <i class="bi <?= $iconoBotonEstado; ?>"></i>
                                        <?= $textoBotonEstado; ?>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </article>

                <?php } ?>
            <?php } else { ?>
                <div class="empty-games">
                    <i class="bi bi-controller"></i>
                    <h2>No hay juegos registrados</h2>
                    <p>Agrega tu primer juego para iniciar el catálogo.</p>
                    <a href="agregar_juego.php" class="btn-admin-primary">
                        <i class="bi bi-plus-circle"></i>
                        Agregar juego
                    </a>
                </div>
            <?php } ?>

        </section>

        <div class="empty-filter d-none" id="emptyFilterGames">
            <i class="bi bi-search"></i>
            <h2>No se encontraron juegos</h2>
            <p>Prueba con otro nombre, categoría, plataforma o filtro.</p>
        </div>

    </main>
</div>

<!-- MODAL DETALLE JUEGO -->
<div class="modal fade" id="modalDetalleJuego" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content modal-game-content">
            <div class="modal-header modal-game-header">
                <div>
                    <p class="mini-title mb-1">Detalle del juego</p>
                    <h2 id="modalNombreJuego">Nombre del juego</h2>
                </div>

                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body modal-game-body">
                <div class="modal-game-grid">
                    <div class="modal-game-img">
                        <img id="modalImagenJuego" src="" alt="Juego">
                    </div>

                    <div class="modal-game-info">
                        <div class="modal-badges">
                            <span id="modalCategoriaJuego"></span>
                            <span id="modalPlataformaJuego"></span>
                            <span id="modalEstadoJuego"></span>
                        </div>

                        <h3 id="modalPrecioJuego">Bs. 0.00</h3>

                        <div class="modal-data-grid">
                            <div>
                                <strong id="modalStockJuego">0</strong>
                                <span>Stock actual</span>
                            </div>

                            <div>
                                <strong id="modalVendidosJuego">0</strong>
                                <span>Vendidos</span>
                            </div>

                            <div>
                                <strong id="modalFechaJuego">--</strong>
                                <span>Fecha registro</span>
                            </div>
                        </div>

                        <div class="modal-description-box">
                            <h4>
                                <i class="bi bi-card-text"></i>
                                Descripción
                            </h4>
                            <p id="modalDescripcionJuego"></p>
                        </div>

                        <div class="modal-description-box">
                            <h4>
                                <i class="bi bi-info-circle"></i>
                                Detalles importantes
                            </h4>
                            <p id="modalDetalleTextoJuego"></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer modal-game-footer">
                <button type="button" class="btn-admin-outline" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle"></i>
                    Cerrar
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="../phpJS/admin_global.js"></script>
<script src="../phpJS/juegos.js"></script>
</body>
</html>