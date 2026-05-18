<?php
include("../config/seguridad_admin.php");
include("../config/conexion.php");

$mensaje = "";
$tipoMensaje = "";

function limpiarTexto($texto) {
    return trim(htmlspecialchars($texto, ENT_QUOTES, "UTF-8"));
}

function formatoFechaHora($fecha) {
    if (!$fecha) return "Sin fecha";
    return date("d/m/Y - H:i", strtotime($fecha));
}

$nombreAdmin = $_SESSION["nombre"] ?? "Administrador";
$correoAdmin = $_SESSION["correo"] ?? "";

/* =========================================================
   ACTIVAR / DESACTIVAR PROMOCIÓN
========================================================= */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["accion_estado_promocion"])) {
    $idPromocion = intval($_POST["id_promocion"] ?? 0);
    $nuevoEstado = $_POST["nuevo_estado"] ?? "";

    if ($idPromocion > 0 && in_array($nuevoEstado, ["activa", "inactiva"])) {
        $sqlEstado = "UPDATE promociones SET estado = ? WHERE id_promocion = ?";
        $stmtEstado = mysqli_prepare($conn, $sqlEstado);
        mysqli_stmt_bind_param($stmtEstado, "si", $nuevoEstado, $idPromocion);

        if (mysqli_stmt_execute($stmtEstado)) {
            $mensaje = $nuevoEstado === "activa"
                ? "Promoción activada correctamente."
                : "Promoción desactivada correctamente.";
            $tipoMensaje = "ok";
        } else {
            $mensaje = "No se pudo cambiar el estado de la promoción.";
            $tipoMensaje = "error";
        }
    }
}

/* =========================================================
   CREAR PROMOCIÓN
========================================================= */
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["crear_promocion"])) {
    $nombre = limpiarTexto($_POST["nombre"] ?? "");
    $descripcion = limpiarTexto($_POST["descripcion"] ?? "");
    $tipoDestino = $_POST["tipo_destino"] ?? "todos";
    $correoClienteEspecial = limpiarTexto($_POST["correo_cliente"] ?? "");
    $idCliente = null;
    $precioPromocional = floatval($_POST["precio_promocional"] ?? 0);
    $fechaInicio = $_POST["fecha_inicio"] ?? "";
    $fechaFin = $_POST["fecha_fin"] ?? "";
    $estado = $_POST["estado"] ?? "activa";
    $juegosSeleccionados = $_POST["juegos"] ?? [];

    if ($nombre === "") {
        $mensaje = "El nombre de la promoción es obligatorio.";
        $tipoMensaje = "error";
    } elseif (strlen($nombre) < 4 || strlen($nombre) > 120) {
        $mensaje = "El nombre debe tener entre 4 y 120 caracteres.";
        $tipoMensaje = "error";
    } elseif ($descripcion === "" || strlen($descripcion) < 10) {
        $mensaje = "La descripción debe tener mínimo 10 caracteres.";
        $tipoMensaje = "error";
    } elseif (!in_array($tipoDestino, ["todos", "cliente"])) {
        $mensaje = "El destino de la promoción no es válido.";
        $tipoMensaje = "error";
    } elseif ($tipoDestino === "cliente" && $correoClienteEspecial === "") {
        $mensaje = "Escribe el correo del cliente especial.";
        $tipoMensaje = "error";
    } elseif ($tipoDestino === "cliente" && !filter_var($correoClienteEspecial, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "El correo del cliente especial no es válido.";
        $tipoMensaje = "error";
    } elseif ($precioPromocional < 0) {
        $mensaje = "El precio promocional no puede ser negativo.";
        $tipoMensaje = "error";
    } elseif ($fechaInicio === "" || $fechaFin === "") {
        $mensaje = "Debes seleccionar fecha y hora de inicio y fin.";
        $tipoMensaje = "error";
    } elseif (strtotime($fechaFin) <= strtotime($fechaInicio)) {
        $mensaje = "La fecha final debe ser mayor a la fecha de inicio.";
        $tipoMensaje = "error";
    } elseif (!in_array($estado, ["activa", "inactiva"])) {
        $mensaje = "El estado seleccionado no es válido.";
        $tipoMensaje = "error";
    } elseif (empty($juegosSeleccionados)) {
        $mensaje = "Selecciona al menos un juego para la promoción.";
        $tipoMensaje = "error";
    } else {
        mysqli_begin_transaction($conn);

        try {
            $idClienteBD = null;

            if ($tipoDestino === "cliente") {
                $sqlBuscarCliente = "
                    SELECT u.id_usuario
                    FROM usuarios u
                    INNER JOIN roles r ON u.id_rol = r.id_rol
                    WHERE u.correo = ? AND r.nombre_rol = 'cliente'
                    LIMIT 1
                ";

                $stmtBuscarCliente = mysqli_prepare($conn, $sqlBuscarCliente);
                mysqli_stmt_bind_param($stmtBuscarCliente, "s", $correoClienteEspecial);
                mysqli_stmt_execute($stmtBuscarCliente);
                $resCliente = mysqli_stmt_get_result($stmtBuscarCliente);

                if (mysqli_num_rows($resCliente) === 0) {
                    throw new Exception("No existe un cliente registrado con ese correo.");
                }

                $clienteEncontrado = mysqli_fetch_assoc($resCliente);
                $idClienteBD = (int)$clienteEncontrado["id_usuario"];
            }

            $fechaInicioBD = str_replace("T", " ", $fechaInicio);
            $fechaFinBD = str_replace("T", " ", $fechaFin);

            $sqlPromo = "
                INSERT INTO promociones
                (nombre, descripcion, tipo_destino, id_cliente, precio_promocional, fecha_inicio, fecha_fin, estado, fecha_creacion)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
            ";

            $stmtPromo = mysqli_prepare($conn, $sqlPromo);
            mysqli_stmt_bind_param(
                $stmtPromo,
                "sssidsss",
                $nombre,
                $descripcion,
                $tipoDestino,
                $idClienteBD,
                $precioPromocional,
                $fechaInicioBD,
                $fechaFinBD,
                $estado
            );

            if (!mysqli_stmt_execute($stmtPromo)) {
                throw new Exception("No se pudo crear la promoción.");
            }

            $idPromocion = mysqli_insert_id($conn);

            $sqlJuego = "SELECT precio FROM juegos WHERE id_juego = ? LIMIT 1";
            $stmtJuego = mysqli_prepare($conn, $sqlJuego);

            $sqlDetalle = "
                INSERT INTO promocion_detalle
                (id_promocion, id_juego, precio_original)
                VALUES (?, ?, ?)
            ";

            $stmtDetalle = mysqli_prepare($conn, $sqlDetalle);

            foreach ($juegosSeleccionados as $idJuego) {
                $idJuego = intval($idJuego);

                if ($idJuego <= 0) {
                    continue;
                }

                mysqli_stmt_bind_param($stmtJuego, "i", $idJuego);
                mysqli_stmt_execute($stmtJuego);
                $resJuego = mysqli_stmt_get_result($stmtJuego);

                if (mysqli_num_rows($resJuego) === 0) {
                    throw new Exception("Uno de los juegos seleccionados no existe.");
                }

                $juego = mysqli_fetch_assoc($resJuego);
                $precioOriginal = (float)$juego["precio"];

                mysqli_stmt_bind_param($stmtDetalle, "iid", $idPromocion, $idJuego, $precioOriginal);

                if (!mysqli_stmt_execute($stmtDetalle)) {
                    throw new Exception("No se pudieron guardar los juegos de la promoción.");
                }
            }

            mysqli_commit($conn);

            $mensaje = "Promoción creada correctamente.";
            $tipoMensaje = "ok";
            $_POST = [];

        } catch (Exception $e) {
            mysqli_rollback($conn);
            $mensaje = "Error: " . $e->getMessage();
            $tipoMensaje = "error";
        }
    }
}

/* =========================================================
   DATOS PARA FORMULARIO
========================================================= */
$juegos = mysqli_query($conn, "
    SELECT 
        j.id_juego,
        j.nombre,
        j.precio,
        j.stock,
        j.estado,
        j.descripcion,
        j.detalle,
        j.imagen_principal,
        c.nombre_categoria,
        COALESCE(
            (
                SELECT GROUP_CONCAT(p.nombre_plataforma SEPARATOR ' / ')
                FROM juegos_plataformas jp
                INNER JOIN plataformas p ON jp.id_plataforma = p.id_plataforma
                WHERE jp.id_juego = j.id_juego
            ),
            'Sin plataforma'
        ) AS plataformas
    FROM juegos j
    INNER JOIN categorias c ON j.id_categoria = c.id_categoria
    ORDER BY j.nombre ASC
");

$clientes = mysqli_query($conn, "
    SELECT 
        u.id_usuario,
        u.nombre,
        u.correo
    FROM usuarios u
    INNER JOIN roles r ON u.id_rol = r.id_rol
    WHERE r.nombre_rol = 'cliente'
    ORDER BY u.nombre ASC
");

$clientesLista = [];
if ($clientes) {
    while ($clienteItem = mysqli_fetch_assoc($clientes)) {
        $clientesLista[] = $clienteItem;
    }
}

/* =========================================================
   LISTA DE PROMOCIONES
========================================================= */
$promociones = mysqli_query($conn, "
    SELECT 
        pr.id_promocion,
        pr.nombre,
        pr.descripcion,
        pr.tipo_destino,
        pr.id_cliente,
        pr.precio_promocional,
        pr.fecha_inicio,
        pr.fecha_fin,
        pr.estado,
        pr.fecha_creacion,
        u.nombre AS cliente_nombre,
        u.correo AS cliente_correo,
        COUNT(pd.id_promocion_detalle) AS cantidad_juegos,
        COALESCE(SUM(pd.precio_original), 0) AS precio_normal
    FROM promociones pr
    LEFT JOIN usuarios u ON pr.id_cliente = u.id_usuario
    LEFT JOIN promocion_detalle pd ON pr.id_promocion = pd.id_promocion
    GROUP BY 
        pr.id_promocion,
        pr.nombre,
        pr.descripcion,
        pr.tipo_destino,
        pr.id_cliente,
        pr.precio_promocional,
        pr.fecha_inicio,
        pr.fecha_fin,
        pr.estado,
        pr.fecha_creacion,
        u.nombre,
        u.correo
    ORDER BY pr.fecha_creacion DESC
");

$totalPromos = 0;
$totalActivas = 0;
$totalInactivas = 0;
$totalCliente = 0;

$sqlResumen = mysqli_query($conn, "
    SELECT
        COUNT(*) AS total,
        SUM(CASE WHEN estado = 'activa' THEN 1 ELSE 0 END) AS activas,
        SUM(CASE WHEN estado = 'inactiva' THEN 1 ELSE 0 END) AS inactivas,
        SUM(CASE WHEN tipo_destino = 'cliente' THEN 1 ELSE 0 END) AS para_cliente
    FROM promociones
");

if ($sqlResumen) {
    $resumen = mysqli_fetch_assoc($sqlResumen);
    $totalPromos = $resumen["total"] ?? 0;
    $totalActivas = $resumen["activas"] ?? 0;
    $totalInactivas = $resumen["inactivas"] ?? 0;
    $totalCliente = $resumen["para_cliente"] ?? 0;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Papato Games | Promociones</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <link rel="stylesheet" href="../phpStyles/admin_global.css">
    <link rel="stylesheet" href="../phpStyles/promociones.css">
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
            <a href="promociones.php" class="active"><i class="bi bi-stars"></i> Promociones</a>

            <p class="menu-title">Clientes</p>
            <a href="clientes.php"><i class="bi bi-people"></i> Clientes</a>
            <a href="ranking_clientes.php"><i class="bi bi-trophy"></i> Ranking clientes</a>

            <a href="../login/cerrar_sesion.php" class="logout"><i class="bi bi-box-arrow-right"></i> Cerrar sesión</a>
        </nav>
    </aside>

    <main class="admin-main">

        <header class="admin-header">
            <div>
                <p class="mini-title">Marketing gamer</p>
                <h1>Promociones</h1>
                <p class="admin-email">
                    Admin: <?= htmlspecialchars($nombreAdmin); ?> | <?= htmlspecialchars($correoAdmin); ?>
                </p>
            </div>

            <div class="admin-profile">
                <div class="profile-icon">
                    <i class="bi bi-stars"></i>
                </div>
                <div>
                    <strong>Ofertas</strong>
                    <span>Para todos o cliente especial</span>
                </div>
            </div>
        </header>

        <?php if ($mensaje !== "") { ?>
            <div class="promo-alert <?= $tipoMensaje === 'ok' ? 'promo-alert-ok' : 'promo-alert-error'; ?>">
                <i class="bi <?= $tipoMensaje === 'ok' ? 'bi-check-circle' : 'bi-exclamation-triangle'; ?>"></i>
                <?= htmlspecialchars($mensaje); ?>
            </div>
        <?php } ?>

        <section class="promo-hero">
            <div class="promo-hero-icon">
                <i class="bi bi-gift-fill"></i>
            </div>

            <div>
                <h2>Promociones inteligentes para vender más</h2>
                <p>
                    Crea combos, ofertas especiales y regalos. Puedes lanzar promociones para todos los clientes
                    o solo para un cliente top escribiendo su correo.
                </p>
            </div>
        </section>

        <section class="promo-summary">
            <article class="promo-summary-card">
                <i class="bi bi-stars"></i>
                <div>
                    <p>Total promociones</p>
                    <h2><?= $totalPromos; ?></h2>
                </div>
            </article>

            <article class="promo-summary-card active-promo-card">
                <i class="bi bi-lightning-charge"></i>
                <div>
                    <p>Activas</p>
                    <h2><?= $totalActivas; ?></h2>
                </div>
            </article>

            <article class="promo-summary-card inactive-promo-card">
                <i class="bi bi-pause-circle"></i>
                <div>
                    <p>Inactivas</p>
                    <h2><?= $totalInactivas; ?></h2>
                </div>
            </article>

            <article class="promo-summary-card client-promo-card">
                <i class="bi bi-person-heart"></i>
                <div>
                    <p>Para clientes especiales</p>
                    <h2><?= $totalCliente; ?></h2>
                </div>
            </article>
        </section>

        <section class="promo-layout">

            <article class="admin-card promo-form-card">
                <div class="admin-card-title">
                    <div>
                        <p class="mini-title">Nueva promoción</p>
                        <h2>Crear oferta</h2>
                    </div>

                    <span class="badge-warning-admin">
                        <i class="bi bi-magic"></i>
                        Promo gamer
                    </span>
                </div>

                <form method="POST" id="formPromocion" novalidate>
                    <input type="hidden" name="crear_promocion" value="1">

                    <div class="promo-form-grid">

                        <div class="promo-full">
                            <label class="form-label">Nombre de la promoción</label>
                            <input
                                type="text"
                                name="nombre"
                                id="nombre"
                                class="form-control"
                                placeholder="Ej: Combo Terror Pack"
                                value="<?= htmlspecialchars($_POST["nombre"] ?? ""); ?>"
                            >
                            <small class="error-text" id="errorNombre"></small>
                        </div>

                        <div class="promo-full">
                            <label class="form-label">Descripción</label>
                            <textarea
                                name="descripcion"
                                id="descripcion"
                                class="form-control"
                                rows="3"
                                placeholder="Describe la promoción de forma atractiva..."
                            ><?= htmlspecialchars($_POST["descripcion"] ?? ""); ?></textarea>
                            <small class="error-text" id="errorDescripcion"></small>
                        </div>

                        <div>
                            <label class="form-label">Destino</label>
                            <select name="tipo_destino" id="tipo_destino" class="form-select">
                                <option value="todos" <?= (($_POST["tipo_destino"] ?? "todos") === "todos") ? "selected" : ""; ?>>Para todos</option>
                                <option value="cliente" <?= (($_POST["tipo_destino"] ?? "") === "cliente") ? "selected" : ""; ?>>Cliente especial</option>
                            </select>
                            <small class="error-text" id="errorDestino"></small>
                        </div>

                        <div id="clienteBox">
                            <label class="form-label">Correo del cliente especial</label>

                            <div class="client-email-box">
                                <i class="bi bi-envelope-at"></i>
                                <input
                                    type="email"
                                    name="correo_cliente"
                                    id="correo_cliente"
                                    class="form-control"
                                    placeholder="Ej: clientedemo91@gmail.com"
                                    list="listaClientesCorreo"
                                    value="<?= htmlspecialchars($_POST["correo_cliente"] ?? ""); ?>"
                                >
                            </div>

                            <datalist id="listaClientesCorreo">
                                <?php foreach ($clientesLista as $clienteItem) { ?>
                                    <option value="<?= htmlspecialchars($clienteItem["correo"]); ?>">
                                        <?= htmlspecialchars($clienteItem["nombre"]); ?>
                                    </option>
                                <?php } ?>
                            </datalist>

                            <small class="input-help">
                                Escribe el correo exacto del cliente registrado.
                            </small>

                            <small class="error-text" id="errorCliente"></small>
                        </div>

                        <div>
                            <label class="form-label">Precio promocional</label>
                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                name="precio_promocional"
                                id="precio_promocional"
                                class="form-control"
                                placeholder="Ej: 60 o 0 si es regalo"
                                value="<?= htmlspecialchars($_POST["precio_promocional"] ?? ""); ?>"
                            >
                            <small class="error-text" id="errorPrecio"></small>
                        </div>

                        <div>
                            <label class="form-label">Estado</label>
                            <select name="estado" id="estado" class="form-select">
                                <option value="activa" <?= (($_POST["estado"] ?? "activa") === "activa") ? "selected" : ""; ?>>Activa</option>
                                <option value="inactiva" <?= (($_POST["estado"] ?? "") === "inactiva") ? "selected" : ""; ?>>Inactiva</option>
                            </select>
                        </div>

                        <div>
                            <label class="form-label">Inicio</label>
                            <input
                                type="datetime-local"
                                name="fecha_inicio"
                                id="fecha_inicio"
                                class="form-control"
                                value="<?= htmlspecialchars($_POST["fecha_inicio"] ?? ""); ?>"
                            >
                            <small class="error-text" id="errorInicio"></small>
                        </div>

                        <div>
                            <label class="form-label">Fin</label>
                            <input
                                type="datetime-local"
                                name="fecha_fin"
                                id="fecha_fin"
                                class="form-control"
                                value="<?= htmlspecialchars($_POST["fecha_fin"] ?? ""); ?>"
                            >
                            <small class="error-text" id="errorFin"></small>
                        </div>

                        <div class="promo-full">
                            <label class="form-label">Juegos incluidos</label>

                            <div class="promo-games-box">
                                <?php
                                if ($juegos) {
                                    while ($juego = mysqli_fetch_assoc($juegos)) {
                                        $checked = (isset($_POST["juegos"]) && in_array($juego["id_juego"], $_POST["juegos"])) ? "checked" : "";
                                        $disabledClass = $juego["estado"] !== "activo" ? "game-disabled" : "";
                                ?>
                                    <div class="promo-game-card-select <?= $disabledClass; ?>">
                                        <label class="promo-game-check">
                                            <input
                                                type="checkbox"
                                                name="juegos[]"
                                                value="<?= $juego["id_juego"]; ?>"
                                                data-nombre="<?= htmlspecialchars($juego["nombre"]); ?>"
                                                data-precio="<?= htmlspecialchars($juego["precio"]); ?>"
                                                <?= $checked; ?>
                                                <?= $juego["estado"] !== "activo" ? "disabled" : ""; ?>
                                            >

                                            <span>
                                                <img src="../<?= htmlspecialchars($juego["imagen_principal"]); ?>" alt="<?= htmlspecialchars($juego["nombre"]); ?>">

                                                <div>
                                                    <strong><?= htmlspecialchars($juego["nombre"]); ?></strong>
                                                    <small>
                                                        <?= htmlspecialchars($juego["nombre_categoria"]); ?> |
                                                        <?= htmlspecialchars($juego["plataformas"]); ?>
                                                    </small>
                                                    <small>
                                                        Bs. <?= number_format($juego["precio"], 2); ?> |
                                                        Stock: <?= (int)$juego["stock"]; ?>
                                                    </small>
                                                </div>
                                            </span>
                                        </label>

                                        <button
                                            type="button"
                                            class="btn-ver-detalle-promo"
                                            data-nombre="<?= htmlspecialchars($juego["nombre"]); ?>"
                                            data-imagen="../<?= htmlspecialchars($juego["imagen_principal"]); ?>"
                                            data-categoria="<?= htmlspecialchars($juego["nombre_categoria"]); ?>"
                                            data-plataformas="<?= htmlspecialchars($juego["plataformas"]); ?>"
                                            data-precio="Bs. <?= number_format($juego["precio"], 2); ?>"
                                            data-stock="<?= (int)$juego["stock"]; ?>"
                                            data-descripcion="<?= htmlspecialchars($juego["descripcion"]); ?>"
                                            data-detalle="<?= htmlspecialchars($juego["detalle"]); ?>"
                                        >
                                            <i class="bi bi-eye"></i>
                                            Ver detalle
                                        </button>
                                    </div>
                                <?php } } ?>
                            </div>

                            <small class="error-text" id="errorJuegos"></small>
                        </div>

                    </div>

                    <div class="promo-preview-mini">
                        <div>
                            <span>Precio normal</span>
                            <strong id="previewPrecioNormal">Bs. 0.00</strong>
                        </div>

                        <div>
                            <span>Precio promo</span>
                            <strong id="previewPrecioPromo">Bs. 0.00</strong>
                        </div>

                        <div>
                            <span>Ahorro</span>
                            <strong id="previewAhorro">Bs. 0.00</strong>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="reset" class="btn-admin-outline" id="btnLimpiarPromo">
                            <i class="bi bi-eraser"></i>
                            Limpiar
                        </button>

                        <button type="submit" class="btn-admin-primary">
                            <i class="bi bi-save"></i>
                            Guardar promoción
                        </button>
                    </div>
                </form>
            </article>

            <aside class="promo-live-card">
                <p class="mini-title">Vista previa</p>
                <h2 id="liveNombre">Nueva promoción</h2>

                <div class="live-badge" id="liveDestino">
                    <i class="bi bi-people"></i>
                    Para todos
                </div>

                <p id="liveDescripcion">
                    Aquí se mostrará la descripción de la promoción.
                </p>

                <div class="live-price">
                    <span>Precio promo</span>
                    <strong id="livePrecio">Bs. 0.00</strong>
                </div>

                <div class="live-games">
                    <h3>Juegos seleccionados</h3>
                    <ul id="liveJuegos">
                        <li>Selecciona juegos para verlos aquí.</li>
                    </ul>
                </div>
            </aside>

        </section>

        <section class="promo-list-section">
            <div class="admin-card-title">
                <div>
                    <p class="mini-title">Promociones creadas</p>
                    <h2>Lista de ofertas</h2>
                </div>
            </div>

            <div class="promo-grid">

                <?php if ($promociones && mysqli_num_rows($promociones) > 0) { ?>
                    <?php while ($promo = mysqli_fetch_assoc($promociones)) { ?>
                        <?php
                            $idPromocion = (int)$promo["id_promocion"];
                            $precioNormal = (float)$promo["precio_normal"];
                            $precioPromo = (float)$promo["precio_promocional"];
                            $ahorro = max(0, $precioNormal - $precioPromo);
                            $porcentaje = $precioNormal > 0 ? round(($ahorro / $precioNormal) * 100) : 0;
                            $esEspecial = $promo["tipo_destino"] === "cliente";
                            $estadoPromo = $promo["estado"];
                            $nuevoEstado = $estadoPromo === "activa" ? "inactiva" : "activa";
                            $textoEstado = $estadoPromo === "activa" ? "Desactivar" : "Activar";
                        ?>

                        <article class="promo-card <?= $estadoPromo === 'inactiva' ? 'promo-inactive' : ''; ?>">
                            <div class="promo-card-top">
                                <div class="promo-icon">
                                    <i class="bi <?= $esEspecial ? 'bi-person-heart' : 'bi-stars'; ?>"></i>
                                </div>

                                <span class="promo-status <?= $estadoPromo === 'activa' ? 'promo-status-active' : 'promo-status-inactive'; ?>">
                                    <?= htmlspecialchars($estadoPromo); ?>
                                </span>
                            </div>

                            <h3><?= htmlspecialchars($promo["nombre"]); ?></h3>

                            <p class="promo-desc">
                                <?= htmlspecialchars($promo["descripcion"]); ?>
                            </p>

                            <div class="promo-target">
                                <?php if ($esEspecial) { ?>
                                    <i class="bi bi-person-heart"></i>
                                    <div>
                                        <strong>Cliente especial</strong>
                                        <span><?= htmlspecialchars($promo["cliente_nombre"] ?? "Cliente eliminado"); ?></span>
                                        <small><?= htmlspecialchars($promo["cliente_correo"] ?? "Sin correo"); ?></small>
                                    </div>
                                <?php } else { ?>
                                    <i class="bi bi-people"></i>
                                    <div>
                                        <strong>Para todos los clientes</strong>
                                        <span>Promoción pública en la tienda</span>
                                    </div>
                                <?php } ?>
                            </div>

                            <div class="promo-prices">
                                <div>
                                    <span>Normal</span>
                                    <strong>Bs. <?= number_format($precioNormal, 2); ?></strong>
                                </div>

                                <div class="promo-price-main">
                                    <span>Promo</span>
                                    <strong>Bs. <?= number_format($precioPromo, 2); ?></strong>
                                </div>

                                <div>
                                    <span>Ahorro</span>
                                    <strong><?= $porcentaje; ?>%</strong>
                                </div>
                            </div>

                            <div class="promo-dates">
                                <p><i class="bi bi-calendar-event"></i> Inicio: <?= formatoFechaHora($promo["fecha_inicio"]); ?></p>
                                <p><i class="bi bi-calendar-check"></i> Fin: <?= formatoFechaHora($promo["fecha_fin"]); ?></p>
                                <p><i class="bi bi-controller"></i> Juegos incluidos: <?= (int)$promo["cantidad_juegos"]; ?></p>
                            </div>

                            <?php
                                $detallesPromo = mysqli_query($conn, "
                                    SELECT 
                                        j.nombre,
                                        j.imagen_principal,
                                        pd.precio_original
                                    FROM promocion_detalle pd
                                    INNER JOIN juegos j ON pd.id_juego = j.id_juego
                                    WHERE pd.id_promocion = $idPromocion
                                ");
                            ?>

                            <div class="promo-games-list">
                                <?php if ($detallesPromo && mysqli_num_rows($detallesPromo) > 0) { ?>
                                    <?php while ($juegoPromo = mysqli_fetch_assoc($detallesPromo)) { ?>
                                        <div class="promo-game-item">
                                            <img src="../<?= htmlspecialchars($juegoPromo["imagen_principal"]); ?>" alt="<?= htmlspecialchars($juegoPromo["nombre"]); ?>">
                                            <div>
                                                <strong><?= htmlspecialchars($juegoPromo["nombre"]); ?></strong>
                                                <span>Precio base: Bs. <?= number_format($juegoPromo["precio_original"], 2); ?></span>
                                            </div>
                                        </div>
                                    <?php } ?>
                                <?php } ?>
                            </div>

                            <form method="POST" class="promo-state-form">
                                <input type="hidden" name="id_promocion" value="<?= $idPromocion; ?>">
                                <input type="hidden" name="nuevo_estado" value="<?= $nuevoEstado; ?>">
                                <input type="hidden" name="accion_estado_promocion" value="1">

                                <button type="submit" class="<?= $estadoPromo === 'activa' ? 'btn-promo-off' : 'btn-promo-on'; ?>">
                                    <i class="bi <?= $estadoPromo === 'activa' ? 'bi-pause-circle' : 'bi-lightning-charge'; ?>"></i>
                                    <?= $textoEstado; ?>
                                </button>
                            </form>
                        </article>

                    <?php } ?>
                <?php } else { ?>
                    <div class="empty-promos">
                        <i class="bi bi-stars"></i>
                        <h2>No hay promociones creadas</h2>
                        <p>Crea tu primera promoción para todos o para un cliente especial.</p>
                    </div>
                <?php } ?>

            </div>
        </section>

    </main>
</div>

<!-- MODAL DETALLE JUEGO PARA PROMOCIÓN -->
<div class="promo-modal-overlay" id="promoModalOverlay">
    <div class="promo-modal">
        <button type="button" class="promo-modal-close" id="cerrarPromoModal">
            <i class="bi bi-x-lg"></i>
        </button>

        <div class="promo-modal-img">
            <img id="modalPromoImagen" src="" alt="Juego">
        </div>

        <div class="promo-modal-info">
            <p class="mini-title">Detalle del juego</p>
            <h2 id="modalPromoNombre">Nombre del juego</h2>

            <div class="promo-modal-badges">
                <span id="modalPromoCategoria"></span>
                <span id="modalPromoPlataformas"></span>
                <span id="modalPromoStock"></span>
            </div>

            <h3 id="modalPromoPrecio">Bs. 0.00</h3>

            <div class="promo-modal-box">
                <h4>
                    <i class="bi bi-card-text"></i>
                    Descripción
                </h4>
                <p id="modalPromoDescripcion"></p>
            </div>

            <div class="promo-modal-box">
                <h4>
                    <i class="bi bi-info-circle"></i>
                    Detalles importantes
                </h4>
                <p id="modalPromoDetalle"></p>
            </div>
        </div>
    </div>
</div>

<script src="../phpJS/admin_global.js"></script>
<script src="../phpJS/promociones.js"></script>
</body>
</html>