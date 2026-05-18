<?php
include("../config/seguridad_admin.php");
include("../config/conexion.php");

$mensaje = "";
$tipoMensaje = "";

function obtenerTotal($conn, $sql) {
    $resultado = mysqli_query($conn, $sql);
    if ($resultado) {
        $fila = mysqli_fetch_assoc($resultado);
        return $fila["total"] ?? 0;
    }
    return 0;
}

/* =========================================================
   ACTUALIZAR STOCK
========================================================= */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion_stock"])) {
    $idJuego = intval($_POST["id_juego"] ?? 0);
    $accion = $_POST["accion_stock"] ?? "";
    $stockManual = isset($_POST["stock_manual"]) ? intval($_POST["stock_manual"]) : 0;

    if ($idJuego <= 0) {
        $mensaje = "Juego no válido.";
        $tipoMensaje = "error";
    } else {
        $sqlActual = "SELECT nombre, stock FROM juegos WHERE id_juego = ? LIMIT 1";
        $stmtActual = mysqli_prepare($conn, $sqlActual);
        mysqli_stmt_bind_param($stmtActual, "i", $idJuego);
        mysqli_stmt_execute($stmtActual);
        $resultadoActual = mysqli_stmt_get_result($stmtActual);

        if (mysqli_num_rows($resultadoActual) === 0) {
            $mensaje = "El juego no existe.";
            $tipoMensaje = "error";
        } else {
            $juegoActual = mysqli_fetch_assoc($resultadoActual);
            $stockActual = (int)$juegoActual["stock"];
            $nuevoStock = $stockActual;

            if ($accion === "sumar") {
                $nuevoStock = $stockActual + 1;
            } elseif ($accion === "restar") {
                $nuevoStock = max(0, $stockActual - 1);
            } elseif ($accion === "manual") {
                if ($stockManual < 0) {
                    $mensaje = "El stock no puede ser negativo.";
                    $tipoMensaje = "error";
                } else {
                    $nuevoStock = $stockManual;
                }
            } else {
                $mensaje = "Acción no válida.";
                $tipoMensaje = "error";
            }

            if ($tipoMensaje !== "error") {
                $sqlUpdate = "UPDATE juegos SET stock = ? WHERE id_juego = ?";
                $stmtUpdate = mysqli_prepare($conn, $sqlUpdate);
                mysqli_stmt_bind_param($stmtUpdate, "ii", $nuevoStock, $idJuego);

                if (mysqli_stmt_execute($stmtUpdate)) {
                    $mensaje = "Stock actualizado correctamente para: " . $juegoActual["nombre"];
                    $tipoMensaje = "ok";
                } else {
                    $mensaje = "Error al actualizar el stock.";
                    $tipoMensaje = "error";
                }
            }
        }
    }
}

/* =========================================================
   RESUMEN
========================================================= */
$totalJuegos = obtenerTotal($conn, "SELECT COUNT(*) AS total FROM juegos");
$totalStockBueno = obtenerTotal($conn, "SELECT COUNT(*) AS total FROM juegos WHERE stock > 5 AND estado = 'activo'");
$totalStockBajo = obtenerTotal($conn, "SELECT COUNT(*) AS total FROM juegos WHERE stock BETWEEN 1 AND 5 AND estado = 'activo'");
$totalAgotados = obtenerTotal($conn, "SELECT COUNT(*) AS total FROM juegos WHERE stock = 0 AND estado = 'activo'");
$totalInactivos = obtenerTotal($conn, "SELECT COUNT(*) AS total FROM juegos WHERE estado = 'inactivo'");

/* =========================================================
   CONSULTA JUEGOS
========================================================= */
$sqlJuegos = "
    SELECT 
        j.id_juego,
        j.nombre,
        j.precio,
        j.imagen_principal,
        j.stock,
        j.vendidos,
        j.estado,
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
        j.imagen_principal,
        j.stock,
        j.vendidos,
        j.estado,
        c.nombre_categoria
    ORDER BY 
        CASE 
            WHEN j.stock = 0 THEN 1
            WHEN j.stock BETWEEN 1 AND 5 THEN 2
            ELSE 3
        END,
        j.nombre ASC
";

$juegos = mysqli_query($conn, $sqlJuegos);

$nombreAdmin = $_SESSION["nombre"] ?? "Administrador";
$correoAdmin = $_SESSION["correo"] ?? "";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Papato Games | Control de Stock</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="../phpStyles/admin_global.css">
    <link rel="stylesheet" href="../phpStyles/stock.css">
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

            <a href="juegos.php">
                <i class="bi bi-controller"></i>
                Lista de juegos
            </a>

            <a href="agregar_juego.php">
                <i class="bi bi-plus-circle"></i>
                Agregar juego
            </a>

            <a href="stock.php" class="active">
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

        <header class="admin-header">
            <div>
                <p class="mini-title">Inventario</p>
                <h1>Control de stock</h1>
                <p class="admin-email">
                    Admin: <?= htmlspecialchars($nombreAdmin); ?> | <?= htmlspecialchars($correoAdmin); ?>
                </p>
            </div>

            <div class="admin-profile">
                <div class="profile-icon">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <strong>Inventario</strong>
                    <span>Alertas y control</span>
                </div>
            </div>
        </header>

        <?php if ($mensaje !== "") { ?>
            <div class="admin-alert <?= $tipoMensaje === 'ok' ? 'admin-alert-ok' : 'admin-alert-error'; ?>">
                <i class="bi <?= $tipoMensaje === 'ok' ? 'bi-check-circle' : 'bi-exclamation-triangle'; ?>"></i>
                <?= htmlspecialchars($mensaje); ?>
            </div>
        <?php } ?>

        <!-- ALERTA GENERAL -->
        <?php if ($totalAgotados > 0 || $totalStockBajo > 0) { ?>
            <section class="stock-main-alert">
                <div class="alert-icon">
                    <i class="bi bi-bell-fill"></i>
                </div>
                <div>
                    <h2>Atención al inventario</h2>
                    <p>
                        Tienes <strong><?= $totalAgotados; ?></strong> juegos agotados y 
                        <strong><?= $totalStockBajo; ?></strong> juegos con stock bajo.
                        Revisa estos productos para no perder ventas.
                    </p>
                </div>
                <a href="#tablaStock" class="btn-admin-primary">
                    <i class="bi bi-arrow-down-circle"></i>
                    Revisar ahora
                </a>
            </section>
        <?php } else { ?>
            <section class="stock-ok-alert">
                <div class="alert-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div>
                    <h2>Inventario saludable</h2>
                    <p>Todos los juegos activos tienen stock suficiente por ahora.</p>
                </div>
            </section>
        <?php } ?>

        <!-- RESUMEN -->
        <section class="stock-summary">
            <article class="stock-summary-card">
                <i class="bi bi-collection-play"></i>
                <div>
                    <p>Total juegos</p>
                    <h2><?= $totalJuegos; ?></h2>
                </div>
            </article>

            <article class="stock-summary-card stock-good">
                <i class="bi bi-check-circle"></i>
                <div>
                    <p>Stock bueno</p>
                    <h2><?= $totalStockBueno; ?></h2>
                </div>
            </article>

            <article class="stock-summary-card stock-low">
                <i class="bi bi-exclamation-triangle"></i>
                <div>
                    <p>Stock bajo</p>
                    <h2><?= $totalStockBajo; ?></h2>
                </div>
            </article>

            <article class="stock-summary-card stock-empty">
                <i class="bi bi-x-octagon"></i>
                <div>
                    <p>Agotados</p>
                    <h2><?= $totalAgotados; ?></h2>
                </div>
            </article>

            <article class="stock-summary-card stock-inactive">
                <i class="bi bi-pause-circle"></i>
                <div>
                    <p>Inactivos</p>
                    <h2><?= $totalInactivos; ?></h2>
                </div>
            </article>
        </section>

        <!-- FILTROS -->
        <section class="admin-card stock-filter-card">
            <div class="stock-filter-header">
                <div>
                    <p class="mini-title">Buscar y filtrar</p>
                    <h2>Inventario de juegos</h2>
                </div>

                <span class="badge-warning-admin">
                    <i class="bi bi-clock"></i>
                    Control en tiempo real
                </span>
            </div>

            <div class="stock-filters">
                <div class="filter-input">
                    <i class="bi bi-search"></i>
                    <input type="text" id="buscarStock" placeholder="Buscar juego, categoría o plataforma...">
                </div>

                <select id="filtroStock">
                    <option value="todos">Todos</option>
                    <option value="bueno">Stock bueno</option>
                    <option value="bajo">Stock bajo</option>
                    <option value="agotado">Agotados</option>
                    <option value="inactivo">Inactivos</option>
                </select>
            </div>
        </section>

        <!-- TABLA STOCK -->
        <section class="admin-card" id="tablaStock">
            <div class="admin-card-title">
                <div>
                    <p class="mini-title">Lista de inventario</p>
                    <h2>Actualizar stock</h2>
                </div>

                <a href="juegos.php" class="btn-admin-outline">
                    <i class="bi bi-controller"></i>
                    Ver juegos
                </a>
            </div>

            <div class="stock-list">

                <?php if ($juegos && mysqli_num_rows($juegos) > 0) { ?>
                    <?php while ($juego = mysqli_fetch_assoc($juegos)) { ?>
                        <?php
                            $stock = (int)$juego["stock"];
                            $estado = $juego["estado"];

                            $stockEstado = "bueno";
                            $stockTexto = "Stock bueno";
                            $stockIcono = "bi-check-circle";

                            if ($estado === "inactivo") {
                                $stockEstado = "inactivo";
                                $stockTexto = "Inactivo";
                                $stockIcono = "bi-pause-circle";
                            } elseif ($stock === 0) {
                                $stockEstado = "agotado";
                                $stockTexto = "Agotado";
                                $stockIcono = "bi-x-octagon";
                            } elseif ($stock <= 5) {
                                $stockEstado = "bajo";
                                $stockTexto = "Stock bajo";
                                $stockIcono = "bi-exclamation-triangle";
                            }
                        ?>

                        <article 
                            class="stock-item"
                            data-nombre="<?= htmlspecialchars($juego["nombre"]); ?>"
                            data-categoria="<?= htmlspecialchars($juego["nombre_categoria"]); ?>"
                            data-plataforma="<?= htmlspecialchars($juego["plataformas"]); ?>"
                            data-stockestado="<?= htmlspecialchars($stockEstado); ?>"
                        >
                            <div class="stock-game-info">
                                <img src="../<?= htmlspecialchars($juego["imagen_principal"]); ?>" alt="<?= htmlspecialchars($juego["nombre"]); ?>">

                                <div>
                                    <h3><?= htmlspecialchars($juego["nombre"]); ?></h3>
                                    <p>
                                        <i class="bi bi-tag"></i>
                                        <?= htmlspecialchars($juego["nombre_categoria"]); ?>
                                    </p>
                                    <p>
                                        <i class="bi bi-display"></i>
                                        <?= htmlspecialchars($juego["plataformas"]); ?>
                                    </p>
                                </div>
                            </div>

                            <div class="stock-status-box <?= $stockEstado; ?>">
                                <i class="bi <?= $stockIcono; ?>"></i>
                                <strong><?= $stock; ?></strong>
                                <span><?= $stockTexto; ?></span>
                            </div>

                            <div class="stock-extra-data">
                                <div>
                                    <strong>Bs. <?= number_format($juego["precio"], 2); ?></strong>
                                    <span>Precio</span>
                                </div>
                                <div>
                                    <strong><?= (int)$juego["vendidos"]; ?></strong>
                                    <span>Vendidos</span>
                                </div>
                            </div>

                            <div class="stock-actions">

                                <form method="POST" class="stock-mini-form">
                                    <input type="hidden" name="id_juego" value="<?= (int)$juego["id_juego"]; ?>">
                                    <input type="hidden" name="accion_stock" value="restar">
                                    <button type="submit" class="btn-stock-minus" <?= $stock <= 0 ? "disabled" : ""; ?>>
                                        <i class="bi bi-dash-lg"></i>
                                    </button>
                                </form>

                                <form method="POST" class="stock-manual-form">
                                    <input type="hidden" name="id_juego" value="<?= (int)$juego["id_juego"]; ?>">
                                    <input type="hidden" name="accion_stock" value="manual">
                                    <input 
                                        type="number" 
                                        name="stock_manual" 
                                        min="0" 
                                        value="<?= $stock; ?>"
                                        class="input-stock-manual"
                                    >
                                    <button type="submit" class="btn-stock-update">
                                        <i class="bi bi-arrow-repeat"></i>
                                        Actualizar
                                    </button>
                                </form>

                                <form method="POST" class="stock-mini-form">
                                    <input type="hidden" name="id_juego" value="<?= (int)$juego["id_juego"]; ?>">
                                    <input type="hidden" name="accion_stock" value="sumar">
                                    <button type="submit" class="btn-stock-plus">
                                        <i class="bi bi-plus-lg"></i>
                                    </button>
                                </form>

                            </div>
                        </article>

                    <?php } ?>
                <?php } else { ?>
                    <div class="empty-stock">
                        <i class="bi bi-box-seam"></i>
                        <h2>No hay juegos registrados</h2>
                        <p>Agrega juegos para empezar a controlar el stock.</p>
                    </div>
                <?php } ?>

            </div>

            <div class="empty-filter d-none" id="emptyStockFilter">
                <i class="bi bi-search"></i>
                <h2>No se encontraron juegos</h2>
                <p>Prueba con otro nombre o filtro de stock.</p>
            </div>
        </section>

    </main>
</div>

<script src="../phpJS/admin_global.js"></script>
<script src="../phpJS/stock.js"></script>
</body>
</html>