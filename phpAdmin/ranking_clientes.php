<?php
include("../config/seguridad_admin.php");
include("../config/conexion.php");

function formatoFechaHora($fecha) {
    if (!$fecha) return "Sin fecha";
    return date("d/m/Y - H:i", strtotime($fecha));
}

$nombreAdmin = $_SESSION["nombre"] ?? "Administrador";
$correoAdmin = $_SESSION["correo"] ?? "";

$sqlRanking = "
    SELECT 
        u.id_usuario,
        u.nombre,
        u.correo,
        u.fecha_registro,
        COUNT(v.id_venta) AS compras_completadas,
        COALESCE(SUM(v.total), 0) AS total_gastado,
        MAX(v.fecha_finalizada) AS ultima_compra
    FROM usuarios u
    INNER JOIN roles r ON u.id_rol = r.id_rol
    LEFT JOIN ventas v ON u.id_usuario = v.id_usuario AND v.estado = 'realizada'
    WHERE r.nombre_rol = 'cliente'
    GROUP BY 
        u.id_usuario,
        u.nombre,
        u.correo,
        u.fecha_registro
    ORDER BY total_gastado DESC, compras_completadas DESC
";

$ranking = mysqli_query($conn, $sqlRanking);

$sqlTop = mysqli_query($conn, "
    SELECT 
        u.nombre,
        u.correo,
        COALESCE(SUM(v.total), 0) AS total_gastado
    FROM usuarios u
    INNER JOIN roles r ON u.id_rol = r.id_rol
    LEFT JOIN ventas v ON u.id_usuario = v.id_usuario AND v.estado = 'realizada'
    WHERE r.nombre_rol = 'cliente'
    GROUP BY u.id_usuario, u.nombre, u.correo
    ORDER BY total_gastado DESC
    LIMIT 1
");

$topCliente = mysqli_fetch_assoc($sqlTop);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Papato Games | Ranking Clientes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="../phpStyles/admin_global.css">
    <link rel="stylesheet" href="../phpStyles/ranking_clientes.css">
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
            <a href="clientes.php"><i class="bi bi-people"></i> Clientes</a>
            <a href="ranking_clientes.php" class="active"><i class="bi bi-trophy"></i> Ranking clientes</a>

            <a href="../login/cerrar_sesion.php" class="logout"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</a>
        </nav>
    </aside>

    <main class="admin-main">

        <header class="admin-header">
            <div>
                <p class="mini-title">Clientes top</p>
                <h1>Ranking de clientes</h1>
                <p class="admin-email">
                    Admin: <?= htmlspecialchars($nombreAdmin); ?> | <?= htmlspecialchars($correoAdmin); ?>
                </p>
            </div>

            <div class="admin-profile">
                <div class="profile-icon">
                    <i class="bi bi-trophy"></i>
                </div>
                <div>
                    <strong>Ranking</strong>
                    <span>Mejores compradores</span>
                </div>
            </div>
        </header>

        <section class="ranking-hero">
            <div class="ranking-hero-icon">
                <i class="bi bi-trophy-fill"></i>
            </div>

            <div>
                <h2>Detecta al mejor cliente de PAPATO GAMES</h2>
                <p>
                    Aquí ves quién compra más, cuánto gastó, cuántas compras completó y cuándo fue su última compra.
                    Ideal para crear una promoción exclusiva.
                </p>
            </div>
        </section>

        <?php if ($topCliente && (float)$topCliente["total_gastado"] > 0) { ?>
            <section class="top-client-card">
                <div class="top-crown">
                    <i class="bi bi-award-fill"></i>
                </div>

                <div>
                    <p class="mini-title">Cliente número 1</p>
                    <h2><?= htmlspecialchars($topCliente["nombre"]); ?></h2>
                    <span><?= htmlspecialchars($topCliente["correo"]); ?></span>
                </div>

                <div class="top-money">
                    <span>Total gastado</span>
                    <strong>Bs. <?= number_format($topCliente["total_gastado"], 2); ?></strong>
                </div>

                <a href="promociones.php" class="btn-admin-primary">
                    <i class="bi bi-gift"></i>
                    Crear promoción especial
                </a>
            </section>
        <?php } ?>

        <section class="ranking-list">

            <?php if ($ranking && mysqli_num_rows($ranking) > 0) { ?>
                <?php $posicion = 1; ?>
                <?php while ($cliente = mysqli_fetch_assoc($ranking)) { ?>
                    <?php
                        $idCliente = (int)$cliente["id_usuario"];
                        $totalGastado = (float)$cliente["total_gastado"];
                        $compras = (int)$cliente["compras_completadas"];

                        $nivel = "Nuevo";
                        $nivelClase = "nivel-nuevo";

                        if ($totalGastado >= 500) {
                            $nivel = "Oro";
                            $nivelClase = "nivel-oro";
                        } elseif ($totalGastado >= 200) {
                            $nivel = "Plata";
                            $nivelClase = "nivel-plata";
                        } elseif ($totalGastado > 0) {
                            $nivel = "Bronce";
                            $nivelClase = "nivel-bronce";
                        }

                        $sqlJuegosFavoritos = "
                            SELECT 
                                vd.nombre_juego,
                                SUM(vd.cantidad) AS total_comprado,
                                j.imagen_principal
                            FROM ventas v
                            INNER JOIN venta_detalle vd ON v.id_venta = vd.id_venta
                            LEFT JOIN juegos j ON vd.id_juego = j.id_juego
                            WHERE v.id_usuario = $idCliente AND v.estado = 'realizada'
                            GROUP BY vd.nombre_juego, j.imagen_principal
                            ORDER BY total_comprado DESC
                            LIMIT 3
                        ";

                        $juegosFavoritos = mysqli_query($conn, $sqlJuegosFavoritos);
                    ?>

                    <article class="ranking-card ranking-pos-<?= $posicion; ?>">
                        <div class="ranking-position">
                            <?php if ($posicion <= 3) { ?>
                                <i class="bi bi-trophy-fill"></i>
                            <?php } ?>
                            <strong>#<?= $posicion; ?></strong>
                        </div>

                        <div class="ranking-client-info">
                            <div class="ranking-avatar">
                                <?= strtoupper(substr($cliente["nombre"], 0, 1)); ?>
                            </div>

                            <div>
                                <h2><?= htmlspecialchars($cliente["nombre"]); ?></h2>
                                <p><i class="bi bi-envelope"></i> <?= htmlspecialchars($cliente["correo"]); ?></p>
                                <span class="<?= $nivelClase; ?>">
                                    <i class="bi bi-gem"></i>
                                    Cliente <?= $nivel; ?>
                                </span>
                            </div>
                        </div>

                        <div class="ranking-stats">
                            <div>
                                <strong><?= $compras; ?></strong>
                                <span>Compras</span>
                            </div>

                            <div>
                                <strong>Bs. <?= number_format($totalGastado, 2); ?></strong>
                                <span>Total gastado</span>
                            </div>

                            <div>
                                <strong><?= formatoFechaHora($cliente["ultima_compra"]); ?></strong>
                                <span>Última compra</span>
                            </div>
                        </div>

                        <div class="ranking-games">
                            <h3>
                                <i class="bi bi-controller"></i>
                                Juegos más comprados
                            </h3>

                            <?php if ($juegosFavoritos && mysqli_num_rows($juegosFavoritos) > 0) { ?>
                                <?php while ($juego = mysqli_fetch_assoc($juegosFavoritos)) { ?>
                                    <div class="ranking-game-item">
                                        <?php if (!empty($juego["imagen_principal"])) { ?>
                                            <img src="../<?= htmlspecialchars($juego["imagen_principal"]); ?>" alt="<?= htmlspecialchars($juego["nombre_juego"]); ?>">
                                        <?php } else { ?>
                                            <div class="ranking-no-img"><i class="bi bi-controller"></i></div>
                                        <?php } ?>

                                        <div>
                                            <strong><?= htmlspecialchars($juego["nombre_juego"]); ?></strong>
                                            <span>Comprado <?= (int)$juego["total_comprado"]; ?> vez/veces</span>
                                        </div>
                                    </div>
                                <?php } ?>
                            <?php } else { ?>
                                <p class="sin-ranking">Sin compras completadas todavía.</p>
                            <?php } ?>
                        </div>

                        <a href="promociones.php" class="btn-ranking-promo">
                            <i class="bi bi-gift"></i>
                            Crear promo para este cliente
                        </a>
                    </article>

                    <?php $posicion++; ?>
                <?php } ?>
            <?php } else { ?>
                <div class="empty-ranking">
                    <i class="bi bi-trophy"></i>
                    <h2>No hay clientes para ranking</h2>
                    <p>Cuando existan clientes registrados aparecerán aquí.</p>
                </div>
            <?php } ?>

        </section>

    </main>
</div>

<script src="../phpJS/admin_global.js"></script>
<script src="../phpJS/ranking_clientes.js"></script>
</body>
</html>