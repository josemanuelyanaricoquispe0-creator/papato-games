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

$filtro = $_GET["filtro"] ?? "todos";
$orden = $_GET["orden"] ?? "reciente";

$where = "WHERE pa.id_usuario = $idUsuario";

if ($filtro === "vigentes") {
    $where .= " AND pr.estado = 'activa' AND NOW() BETWEEN pr.fecha_inicio AND pr.fecha_fin";
} elseif ($filtro === "vencidos") {
    $where .= " AND NOW() > pr.fecha_fin";
} elseif ($filtro === "especiales") {
    $where .= " AND pr.tipo_destino = 'cliente'";
} elseif ($filtro === "publicas") {
    $where .= " AND pr.tipo_destino = 'todos'";
}

$orderBy = "ORDER BY pa.fecha_aceptacion DESC";

if ($orden === "antiguo") {
    $orderBy = "ORDER BY pa.fecha_aceptacion ASC";
} elseif ($orden === "mayor") {
    $orderBy = "ORDER BY pr.precio_promocional DESC";
} elseif ($orden === "menor") {
    $orderBy = "ORDER BY pr.precio_promocional ASC";
}

$sqlRegalos = "
    SELECT
        pa.id_aceptacion,
        pa.fecha_aceptacion,
        pr.id_promocion,
        pr.nombre,
        pr.descripcion,
        pr.tipo_destino,
        pr.precio_promocional,
        pr.fecha_inicio,
        pr.fecha_fin,
        pr.estado,
        COUNT(pd.id_promocion_detalle) AS cantidad_juegos,
        COALESCE(SUM(pd.precio_original), 0) AS precio_normal
    FROM promocion_aceptaciones pa
    INNER JOIN promociones pr ON pa.id_promocion = pr.id_promocion
    INNER JOIN promocion_detalle pd ON pr.id_promocion = pd.id_promocion
    $where
    GROUP BY
        pa.id_aceptacion,
        pa.fecha_aceptacion,
        pr.id_promocion,
        pr.nombre,
        pr.descripcion,
        pr.tipo_destino,
        pr.precio_promocional,
        pr.fecha_inicio,
        pr.fecha_fin,
        pr.estado
    $orderBy
";

$regalos = mysqli_query($conn, $sqlRegalos);

$sqlResumen = "
    SELECT
        COUNT(*) AS total_aceptadas,
        SUM(CASE WHEN pr.tipo_destino = 'cliente' THEN 1 ELSE 0 END) AS especiales,
        SUM(CASE WHEN pr.tipo_destino = 'todos' THEN 1 ELSE 0 END) AS publicas,
        SUM(CASE WHEN pr.estado = 'activa' AND NOW() BETWEEN pr.fecha_inicio AND pr.fecha_fin THEN 1 ELSE 0 END) AS vigentes
    FROM promocion_aceptaciones pa
    INNER JOIN promociones pr ON pa.id_promocion = pr.id_promocion
    WHERE pa.id_usuario = $idUsuario
";

$resumenQuery = mysqli_query($conn, $sqlResumen);
$resumen = mysqli_fetch_assoc($resumenQuery);

$totalAceptadas = $resumen["total_aceptadas"] ?? 0;
$totalEspeciales = $resumen["especiales"] ?? 0;
$totalPublicas = $resumen["publicas"] ?? 0;
$totalVigentes = $resumen["vigentes"] ?? 0;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>PAPATO GAMES | Historial de regalos</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap / Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background:
                radial-gradient(circle at top left, rgba(255,178,26,0.12), transparent 30%),
                radial-gradient(circle at top right, rgba(90,92,255,0.16), transparent 34%),
                linear-gradient(180deg, #08091f, #050617);
            color: white;
            font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }

        .navbar-gz {
            background: rgba(3, 5, 18, 0.96);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(255,255,255,0.08);
            padding: 13px 0;
        }

        .logo-navbar {
            width: 62px;
            height: 45px;
            object-fit: contain;
        }

        .navbar-brand span {
            color: #fff;
            font-weight: 950;
        }

        .navbar-nav .nav-link {
            color: #dbe0ff !important;
            font-weight: 850;
            margin: 0 4px;
        }

        .navbar-nav .nav-link:hover,
        .navbar-nav .nav-link.active {
            color: #ffb21a !important;
        }

        .cliente-actions-navbar {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-left: 18px;
        }

        .btn-history-cliente,
        .btn-regalos-cliente,
        .btn-logout-cliente {
            min-height: 48px;
            padding: 8px 14px 8px 9px;
            border-radius: 16px;
            font-weight: 950;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: 0.25s ease;
            white-space: nowrap;
        }

        .btn-history-cliente {
            color: #dbeafe !important;
            background: linear-gradient(135deg, rgba(37,99,235,0.18), rgba(90,92,255,0.16));
            border: 1px solid rgba(96,165,250,0.38);
        }

        .btn-regalos-cliente {
            color: #fff7d6 !important;
            background: linear-gradient(135deg, rgba(255,178,26,0.20), rgba(90,92,255,0.18));
            border: 1px solid rgba(255,178,26,0.45);
            box-shadow: 0 14px 32px rgba(255,178,26,0.12);
        }

        .btn-logout-cliente {
            color: #ffe4e6 !important;
            background: linear-gradient(135deg, rgba(239,68,68,0.18), rgba(153,27,27,0.15));
            border: 1px solid rgba(248,113,113,0.38);
        }

        .btn-icon {
            width: 33px;
            height: 33px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: rgba(255,255,255,0.12);
        }

        .btn-text {
            line-height: 1.05;
        }

        .btn-text small {
            display: block;
            font-size: 0.64rem;
            letter-spacing: 0.8px;
            text-transform: uppercase;
            opacity: 0.82;
            margin-bottom: 2px;
        }

        .btn-whatsapp-cart {
            min-height: 48px;
            border-radius: 16px !important;
            padding: 10px 16px !important;
            font-weight: 950 !important;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: #22c55e !important;
            border: none !important;
        }

        .gift-page {
            padding: 130px 0 70px;
        }

        .gift-hero,
        .gift-summary,
        .gift-filters,
        .gift-list {
            width: min(1180px, calc(100% - 32px));
            margin-left: auto;
            margin-right: auto;
        }

        .gift-hero {
            display: grid;
            grid-template-columns: 1fr 360px;
            gap: 24px;
            margin-bottom: 26px;
        }

        .gift-hero-main,
        .gift-help-card {
            border-radius: 30px;
            border: 1px solid rgba(255,255,255,0.12);
            background:
                radial-gradient(circle at top left, rgba(255,178,26,0.16), transparent 35%),
                rgba(255,255,255,0.045);
            box-shadow: 0 28px 80px rgba(0,0,0,0.38);
        }

        .gift-hero-main {
            padding: 36px;
        }

        .gift-kicker {
            color: #ffb21a;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 950;
            font-size: 0.8rem;
            margin-bottom: 8px;
        }

        .gift-hero h1 {
            font-weight: 950;
            font-size: clamp(2rem, 5vw, 3.5rem);
            margin-bottom: 15px;
        }

        .gift-hero-main > p {
            color: #c9cffc;
            font-size: 1.05rem;
            line-height: 1.7;
            max-width: 760px;
        }

        .gift-client-box {
            display: inline-flex;
            align-items: center;
            gap: 13px;
            margin-top: 20px;
            padding: 13px 16px;
            border-radius: 20px;
            background: rgba(5,7,24,0.55);
            border: 1px solid rgba(255,255,255,0.10);
        }

        .gift-avatar {
            width: 48px;
            height: 48px;
            border-radius: 17px;
            background: linear-gradient(135deg, #ffb21a, #5a5cff);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            font-weight: 950;
        }

        .gift-client-box strong,
        .gift-client-box span {
            display: block;
        }

        .gift-client-box strong {
            font-weight: 950;
        }

        .gift-client-box span {
            color: #aeb6ec;
            font-weight: 700;
            font-size: 0.88rem;
        }

        .gift-help-card {
            padding: 28px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .gift-help-card i {
            width: 62px;
            height: 62px;
            border-radius: 21px;
            color: #ffb21a;
            background: rgba(255,178,26,0.13);
            border: 1px solid rgba(255,178,26,0.28);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 16px;
        }

        .gift-help-card h2 {
            font-weight: 950;
            margin-bottom: 8px;
        }

        .gift-help-card p {
            color: #c9cffc;
            line-height: 1.55;
        }

        .gift-help-card a {
            margin-top: 10px;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 16px;
            color: white;
            font-weight: 950;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            display: inline-flex;
            justify-content: center;
            align-items: center;
            gap: 7px;
        }

        .gift-summary {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-bottom: 24px;
        }

        .gift-summary-card {
            padding: 20px;
            border-radius: 23px;
            background: rgba(255,255,255,0.045);
            border: 1px solid rgba(255,255,255,0.12);
            box-shadow: 0 20px 55px rgba(0,0,0,0.30);
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .gift-summary-card i {
            width: 54px;
            height: 54px;
            border-radius: 18px;
            background: rgba(255,178,26,0.14);
            color: #ffb21a;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
        }

        .gift-summary-card p {
            color: #aeb6ec;
            font-weight: 850;
            margin-bottom: 2px;
        }

        .gift-summary-card h2 {
            font-weight: 950;
            margin-bottom: 0;
        }

        .gift-filters {
            padding: 24px;
            border-radius: 28px;
            margin-bottom: 26px;
            background: rgba(255,255,255,0.045);
            border: 1px solid rgba(255,255,255,0.12);
            box-shadow: 0 24px 70px rgba(0,0,0,0.34);
        }

        .gift-filter-title {
            display: flex;
            justify-content: space-between;
            gap: 16px;
            align-items: center;
            margin-bottom: 20px;
        }

        .gift-filter-title p {
            color: #ffb21a;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-weight: 950;
            font-size: 0.8rem;
            margin-bottom: 5px;
        }

        .gift-filter-title h2 {
            font-weight: 950;
            margin-bottom: 0;
        }

        .gift-filter-title a {
            color: #dbe0ff;
            text-decoration: none;
            padding: 10px 14px;
            border-radius: 14px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.12);
            font-weight: 900;
        }

        .gift-filter-form {
            display: grid;
            grid-template-columns: 1fr 1fr auto;
            gap: 14px;
            align-items: end;
        }

        .gift-filter-form label {
            color: #dbe0ff;
            font-weight: 850;
            margin-bottom: 7px;
        }

        .gift-filter-form select {
            width: 100%;
            min-height: 48px;
            border-radius: 16px;
            border: 1px solid rgba(255,255,255,0.13);
            background: rgba(5,7,24,0.70);
            color: white;
            padding: 0 13px;
            font-weight: 750;
            outline: none;
        }

        .gift-filter-form button {
            min-height: 48px;
            border: none;
            border-radius: 16px;
            padding: 0 18px;
            background: linear-gradient(135deg, #ffb21a, #5a5cff);
            color: white;
            font-weight: 950;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .gift-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
        }

        .gift-card {
            padding: 24px;
            border-radius: 30px;
            background:
                radial-gradient(circle at top left, rgba(255,178,26,0.10), transparent 35%),
                rgba(255,255,255,0.045);
            border: 1px solid rgba(255,255,255,0.12);
            box-shadow: 0 28px 80px rgba(0,0,0,0.36);
            transition: 0.25s ease;
        }

        .gift-card:hover {
            transform: translateY(-5px);
            border-color: rgba(255,178,26,0.32);
        }

        .gift-card-special {
            border-color: rgba(255,178,26,0.36);
            box-shadow: 0 28px 80px rgba(255,178,26,0.08);
        }

        .gift-card-top {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            align-items: flex-start;
            margin-bottom: 16px;
        }

        .gift-type {
            padding: 9px 13px;
            border-radius: 999px;
            color: #ffd27a;
            background: rgba(255,178,26,0.14);
            border: 1px solid rgba(255,178,26,0.30);
            font-weight: 950;
            font-size: 0.8rem;
        }

        .gift-status {
            padding: 9px 13px;
            border-radius: 999px;
            font-weight: 950;
            font-size: 0.8rem;
        }

        .gift-status-active {
            color: #8cffaa;
            background: rgba(34,197,94,0.14);
            border: 1px solid rgba(34,197,94,0.30);
        }

        .gift-status-expired {
            color: #ffb4b4;
            background: rgba(239,68,68,0.14);
            border: 1px solid rgba(239,68,68,0.30);
        }

        .gift-card h3 {
            font-weight: 950;
            margin-bottom: 9px;
        }

        .gift-desc {
            color: #c9cffc;
            line-height: 1.6;
            font-weight: 650;
            margin-bottom: 16px;
        }

        .gift-price-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 16px;
        }

        .gift-price-grid div {
            padding: 14px;
            border-radius: 18px;
            background: rgba(5,7,24,0.55);
            border: 1px solid rgba(255,255,255,0.10);
        }

        .gift-price-grid span {
            color: #aeb6ec;
            font-size: 0.76rem;
            font-weight: 850;
            display: block;
        }

        .gift-price-grid strong {
            color: white;
            font-weight: 950;
        }

        .gift-price-grid .promo strong {
            color: #ffb21a;
        }

        .gift-dates {
            display: grid;
            gap: 7px;
            margin-bottom: 16px;
        }

        .gift-dates p {
            color: #c9cffc;
            margin-bottom: 0;
            font-weight: 750;
            font-size: 0.88rem;
        }

        .gift-dates i {
            color: #ffb21a;
            margin-right: 6px;
        }

        .gift-games {
            display: grid;
            gap: 12px;
        }

        .gift-games-title {
            font-weight: 950;
            margin-bottom: 2px;
        }

        .gift-game {
            display: grid;
            grid-template-columns: 84px 1fr auto;
            gap: 13px;
            align-items: center;
            padding: 12px;
            border-radius: 18px;
            background: rgba(5,7,24,0.55);
            border: 1px solid rgba(255,255,255,0.09);
        }

        .gift-game img,
        .gift-game-no-img {
            width: 84px;
            height: 64px;
            border-radius: 15px;
            object-fit: cover;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.10);
        }

        .gift-game-no-img {
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffb21a;
            font-size: 1.5rem;
        }

        .gift-game strong {
            display: block;
            font-weight: 950;
            margin-bottom: 4px;
        }

        .gift-game span {
            display: block;
            color: #aeb6ec;
            font-size: 0.8rem;
            font-weight: 750;
        }

        .gift-game b {
            color: #ffb21a;
            font-weight: 950;
            white-space: nowrap;
        }

        .gift-actions {
            margin-top: 18px;
        }

        .gift-actions a {
            text-decoration: none;
            width: 100%;
            padding: 13px 15px;
            border-radius: 16px;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            color: white;
            font-weight: 950;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
        }

        .empty-gifts {
            grid-column: 1 / -1;
            text-align: center;
            padding: 60px 20px;
            border-radius: 30px;
            background: rgba(255,255,255,0.045);
            border: 1px solid rgba(255,255,255,0.12);
        }

        .empty-gifts i {
            font-size: 3.8rem;
            color: #ffb21a;
            margin-bottom: 15px;
        }

        .empty-gifts h2 {
            font-weight: 950;
        }

        .empty-gifts p {
            color: #aeb6ec;
        }

        .empty-gifts a {
            margin-top: 12px;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 13px 17px;
            border-radius: 16px;
            color: white;
            text-decoration: none;
            font-weight: 950;
            background: linear-gradient(135deg, #ffb21a, #5a5cff);
        }

        @media (max-width: 1200px) {
            .gift-hero,
            .gift-list {
                grid-template-columns: 1fr;
            }

            .gift-summary {
                grid-template-columns: repeat(2, 1fr);
            }

            .gift-filter-form {
                grid-template-columns: 1fr;
            }

            .gift-filter-form button {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 991px) {
            .cliente-actions-navbar {
                margin-left: 0;
                margin-top: 18px;
                padding-top: 18px;
                border-top: 1px solid rgba(255,255,255,0.12);
                display: grid;
                grid-template-columns: 1fr;
                width: 100%;
            }

            .btn-history-cliente,
            .btn-regalos-cliente,
            .btn-logout-cliente,
            .btn-whatsapp-cart {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 768px) {
            .gift-page {
                padding-top: 105px;
            }

            .gift-summary,
            .gift-price-grid {
                grid-template-columns: 1fr;
            }

            .gift-game {
                grid-template-columns: 1fr;
            }

            .gift-game img,
            .gift-game-no-img {
                width: 100%;
                height: 180px;
            }

            .gift-game b {
                white-space: normal;
            }

            .gift-hero-main {
                padding: 24px;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-gz fixed-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="index.php">
            <img src="logo img/PAPATO GAMES.png" alt="PAPATO GAMES" class="logo-navbar me-2">
            <span>PAPATO GAMES Store</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarGZ">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarGZ">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 align-items-lg-center">
                <li class="nav-item"><a class="nav-link" href="index.php">Inicio</a></li>
                <li class="nav-item"><a class="nav-link" href="productos.php">Tienda</a></li>
                <li class="nav-item"><a class="nav-link" href="historia.php">Historia</a></li>
                <li class="nav-item"><a class="nav-link" href="faq.php">Preguntas frecuentes</a></li>
                <li class="nav-item"><a class="nav-link" href="contacto.php">Contactos</a></li>
                <li class="nav-item">
                    <a class="nav-link" href="carrito.php">
                        <i class="bi bi-cart3"></i> Carrito
                    </a>
                </li>
            </ul>

            <div class="cliente-actions-navbar">
                <a href="historial_compras.php" class="btn-history-cliente">
                    <span class="btn-icon"><i class="bi bi-clock-history"></i></span>
                    <span class="btn-text">
                        <small>Mis compras</small>
                        Historial
                    </span>
                </a>

                <a href="historial_regalos.php" class="btn-regalos-cliente">
                    <span class="btn-icon"><i class="bi bi-gift"></i></span>
                    <span class="btn-text">
                        <small>Promos</small>
                        Regalos
                    </span>
                </a>

                <a href="login/cerrar_sesion.php" class="btn-logout-cliente">
                    <span class="btn-icon"><i class="bi bi-box-arrow-right"></i></span>
                    <span class="btn-text">
                        <small>Cuenta</small>
                        Salir
                    </span>
                </a>

                <a href="https://wa.me/59162623078?text=Hola%20Papato%20Games%2C%20quiero%20consultar%20sobre%20mis%20promociones."
                   target="_blank"
                   class="btn btn-whatsapp btn-whatsapp-cart">
                    <i class="bi bi-whatsapp"></i> WhatsApp
                </a>
            </div>
        </div>
    </div>
</nav>

<main class="gift-page">

    <section class="gift-hero">
        <div class="gift-hero-main">
            <p class="gift-kicker">Promociones aceptadas</p>
            <h1>Historial de regalos y promos</h1>
            <p>
                Aquí puedes ver todas las promociones que aceptaste: regalos, combos especiales,
                ofertas públicas y promociones exclusivas para tu cuenta.
            </p>

            <div class="gift-client-box">
                <div class="gift-avatar">
                    <?= strtoupper(substr($nombreCliente, 0, 1)); ?>
                </div>

                <div>
                    <strong><?= htmlspecialchars($nombreCliente); ?></strong>
                    <span><?= htmlspecialchars($correoCliente); ?></span>
                </div>
            </div>
        </div>

        <div class="gift-help-card">
            <i class="bi bi-gift-fill"></i>
            <h2>¿Quieres usar una promo?</h2>
            <p>
                Si aceptaste una promoción y deseas coordinar la compra, puedes escribirnos por WhatsApp.
            </p>

            <a href="https://wa.me/59162623078?text=Hola%20Papato%20Games%2C%20quiero%20consultar%20una%20promoci%C3%B3n%20que%20acept%C3%A9."
               target="_blank">
                <i class="bi bi-whatsapp"></i>
                Consultar promoción
            </a>
        </div>
    </section>

    <section class="gift-summary">
        <article class="gift-summary-card">
            <i class="bi bi-gift"></i>
            <div>
                <p>Total aceptadas</p>
                <h2><?= $totalAceptadas; ?></h2>
            </div>
        </article>

        <article class="gift-summary-card">
            <i class="bi bi-person-heart"></i>
            <div>
                <p>Especiales</p>
                <h2><?= $totalEspeciales; ?></h2>
            </div>
        </article>

        <article class="gift-summary-card">
            <i class="bi bi-stars"></i>
            <div>
                <p>Públicas</p>
                <h2><?= $totalPublicas; ?></h2>
            </div>
        </article>

        <article class="gift-summary-card">
            <i class="bi bi-lightning-charge"></i>
            <div>
                <p>Vigentes</p>
                <h2><?= $totalVigentes; ?></h2>
            </div>
        </article>
    </section>

    <section class="gift-filters">
        <div class="gift-filter-title">
            <div>
                <p>Filtros</p>
                <h2>Buscar promociones aceptadas</h2>
            </div>

            <a href="historial_regalos.php">
                <i class="bi bi-arrow-clockwise"></i>
                Limpiar
            </a>
        </div>

        <form method="GET" class="gift-filter-form">
            <div>
                <label>Tipo de promoción</label>
                <select name="filtro">
                    <option value="todos" <?= $filtro === "todos" ? "selected" : ""; ?>>Todas</option>
                    <option value="vigentes" <?= $filtro === "vigentes" ? "selected" : ""; ?>>Vigentes</option>
                    <option value="vencidos" <?= $filtro === "vencidos" ? "selected" : ""; ?>>Vencidas</option>
                    <option value="especiales" <?= $filtro === "especiales" ? "selected" : ""; ?>>Especiales para mí</option>
                    <option value="publicas" <?= $filtro === "publicas" ? "selected" : ""; ?>>Para todos</option>
                </select>
            </div>

            <div>
                <label>Ordenar</label>
                <select name="orden">
                    <option value="reciente" <?= $orden === "reciente" ? "selected" : ""; ?>>Más reciente</option>
                    <option value="antiguo" <?= $orden === "antiguo" ? "selected" : ""; ?>>Más antiguo</option>
                    <option value="mayor" <?= $orden === "mayor" ? "selected" : ""; ?>>Mayor precio promo</option>
                    <option value="menor" <?= $orden === "menor" ? "selected" : ""; ?>>Menor precio promo</option>
                </select>
            </div>

            <div>
                <button type="submit">
                    <i class="bi bi-search"></i>
                    Filtrar
                </button>
            </div>
        </form>
    </section>

    <section class="gift-list">

        <?php if ($regalos && mysqli_num_rows($regalos) > 0) { ?>
            <?php while ($regalo = mysqli_fetch_assoc($regalos)) { ?>
                <?php
                    $idPromocion = (int)$regalo["id_promocion"];
                    $precioNormal = (float)$regalo["precio_normal"];
                    $precioPromo = (float)$regalo["precio_promocional"];
                    $ahorro = max(0, $precioNormal - $precioPromo);
                    $porcentaje = $precioNormal > 0 ? round(($ahorro / $precioNormal) * 100) : 0;

                    $esEspecial = $regalo["tipo_destino"] === "cliente";
                    $estaVigente = ($regalo["estado"] === "activa" && date("Y-m-d H:i:s") >= $regalo["fecha_inicio"] && date("Y-m-d H:i:s") <= $regalo["fecha_fin"]);

                    $juegosPromo = mysqli_query($conn, "
                        SELECT
                            j.nombre,
                            j.imagen_principal,
                            j.descripcion,
                            j.detalle,
                            c.nombre_categoria,
                            pd.precio_original,
                            COALESCE(
                                (
                                    SELECT GROUP_CONCAT(p.nombre_plataforma SEPARATOR ' / ')
                                    FROM juegos_plataformas jp
                                    INNER JOIN plataformas p ON jp.id_plataforma = p.id_plataforma
                                    WHERE jp.id_juego = j.id_juego
                                ),
                                'Sin plataforma'
                            ) AS plataformas
                        FROM promocion_detalle pd
                        INNER JOIN juegos j ON pd.id_juego = j.id_juego
                        INNER JOIN categorias c ON j.id_categoria = c.id_categoria
                        WHERE pd.id_promocion = $idPromocion
                    ");
                ?>

                <article class="gift-card <?= $esEspecial ? 'gift-card-special' : ''; ?>">
                    <div class="gift-card-top">
                        <span class="gift-type">
                            <i class="bi <?= $esEspecial ? 'bi-person-heart' : 'bi-stars'; ?>"></i>
                            <?= $esEspecial ? "Especial para ti" : "Promoción pública"; ?>
                        </span>

                        <span class="gift-status <?= $estaVigente ? 'gift-status-active' : 'gift-status-expired'; ?>">
                            <i class="bi <?= $estaVigente ? 'bi-lightning-charge' : 'bi-clock-history'; ?>"></i>
                            <?= $estaVigente ? "Vigente" : "Vencida"; ?>
                        </span>
                    </div>

                    <h3><?= htmlspecialchars($regalo["nombre"]); ?></h3>

                    <p class="gift-desc">
                        <?= htmlspecialchars($regalo["descripcion"]); ?>
                    </p>

                    <div class="gift-price-grid">
                        <div>
                            <span>Precio normal</span>
                            <strong>Bs. <?= number_format($precioNormal, 2); ?></strong>
                        </div>

                        <div class="promo">
                            <span>Precio promo</span>
                            <strong>Bs. <?= number_format($precioPromo, 2); ?></strong>
                        </div>

                        <div>
                            <span>Ahorro</span>
                            <strong><?= $porcentaje; ?>%</strong>
                        </div>
                    </div>

                    <div class="gift-dates">
                        <p>
                            <i class="bi bi-check2-circle"></i>
                            Aceptaste: <?= formatoFechaHora($regalo["fecha_aceptacion"]); ?>
                        </p>

                        <p>
                            <i class="bi bi-calendar-event"></i>
                            Inicio: <?= formatoFechaHora($regalo["fecha_inicio"]); ?>
                        </p>

                        <p>
                            <i class="bi bi-calendar-check"></i>
                            Fin: <?= formatoFechaHora($regalo["fecha_fin"]); ?>
                        </p>

                        <p>
                            <i class="bi bi-controller"></i>
                            Juegos incluidos: <?= (int)$regalo["cantidad_juegos"]; ?>
                        </p>
                    </div>

                    <h4 class="gift-games-title">
                        <i class="bi bi-controller"></i>
                        Juegos de la promoción
                    </h4>

                    <div class="gift-games">
                        <?php if ($juegosPromo && mysqli_num_rows($juegosPromo) > 0) { ?>
                            <?php while ($juego = mysqli_fetch_assoc($juegosPromo)) { ?>
                                <div class="gift-game">
                                    <?php if (!empty($juego["imagen_principal"])) { ?>
                                        <img src="<?= htmlspecialchars($juego["imagen_principal"]); ?>" alt="<?= htmlspecialchars($juego["nombre"]); ?>">
                                    <?php } else { ?>
                                        <div class="gift-game-no-img">
                                            <i class="bi bi-controller"></i>
                                        </div>
                                    <?php } ?>

                                    <div>
                                        <strong><?= htmlspecialchars($juego["nombre"]); ?></strong>
                                        <span>
                                            <i class="bi bi-tag"></i>
                                            <?= htmlspecialchars($juego["nombre_categoria"]); ?>
                                        </span>
                                        <span>
                                            <i class="bi bi-display"></i>
                                            <?= htmlspecialchars($juego["plataformas"]); ?>
                                        </span>
                                        <span>
                                            <?= htmlspecialchars($juego["detalle"] ?: ($juego["descripcion"] ?? "Sin detalle registrado.")); ?>
                                        </span>
                                    </div>

                                    <b>Bs. <?= number_format($juego["precio_original"], 2); ?></b>
                                </div>
                            <?php } ?>
                        <?php } ?>
                    </div>

                    <?php if ($estaVigente) { ?>
                        <div class="gift-actions">
                            <a href="https://wa.me/59162623078?text=Hola%20Papato%20Games%2C%20quiero%20usar%20la%20promoci%C3%B3n%3A%20<?= urlencode($regalo["nombre"]); ?>"
                               target="_blank">
                                <i class="bi bi-whatsapp"></i>
                                Usar promoción por WhatsApp
                            </a>
                        </div>
                    <?php } ?>
                </article>

            <?php } ?>
        <?php } else { ?>
            <div class="empty-gifts">
                <i class="bi bi-gift"></i>
                <h2>No tienes promociones aceptadas</h2>
                <p>
                    Cuando aceptes una promoción o regalo, aparecerá aquí con todos sus detalles.
                </p>

                <a href="productos.php">
                    <i class="bi bi-controller"></i>
                    Ir a la tienda
                </a>
            </div>
        <?php } ?>

    </section>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const cards = document.querySelectorAll(".gift-card");

        cards.forEach((card, index) => {
            card.style.opacity = "0";
            card.style.transform = "translateY(18px)";

            setTimeout(() => {
                card.style.transition = "0.45s ease";
                card.style.opacity = "1";
                card.style.transform = "translateY(0)";
            }, index * 90);
        });
    });
</script>

</body>
</html>