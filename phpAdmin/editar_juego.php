<?php
include("../config/seguridad_admin.php");
include("../config/conexion.php");

$mensaje = "";
$tipoMensaje = "";

function limpiarTexto($texto) {
    return trim(htmlspecialchars($texto, ENT_QUOTES, "UTF-8"));
}

function nombreArchivoSeguro($nombreOriginal) {
    $extension = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));
    $nombre = pathinfo($nombreOriginal, PATHINFO_FILENAME);

    $nombre = strtolower($nombre);
    $nombre = preg_replace('/[^a-z0-9]+/', '-', $nombre);
    $nombre = trim($nombre, '-');

    return $nombre . "-" . time() . "." . $extension;
}

$idJuego = intval($_GET["id"] ?? 0);

if ($idJuego <= 0) {
    header("Location: juegos.php");
    exit();
}

/* =========================================================
   OBTENER JUEGO
========================================================= */
$sqlJuego = "
    SELECT 
        j.id_juego,
        j.id_categoria,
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
    FROM juegos j
    INNER JOIN categorias c ON j.id_categoria = c.id_categoria
    WHERE j.id_juego = ?
    LIMIT 1
";

$stmtJuego = mysqli_prepare($conn, $sqlJuego);
mysqli_stmt_bind_param($stmtJuego, "i", $idJuego);
mysqli_stmt_execute($stmtJuego);
$resultadoJuego = mysqli_stmt_get_result($stmtJuego);

if (mysqli_num_rows($resultadoJuego) === 0) {
    header("Location: juegos.php");
    exit();
}

$juegoActual = mysqli_fetch_assoc($resultadoJuego);

/* =========================================================
   CATEGORÍAS Y PLATAFORMAS
========================================================= */
$categorias = mysqli_query($conn, "SELECT id_categoria, nombre_categoria FROM categorias ORDER BY nombre_categoria ASC");
$plataformas = mysqli_query($conn, "SELECT id_plataforma, nombre_plataforma FROM plataformas ORDER BY nombre_plataforma ASC");

$plataformasActuales = [];
$sqlPlatActuales = mysqli_query($conn, "SELECT id_plataforma FROM juegos_plataformas WHERE id_juego = $idJuego");

if ($sqlPlatActuales) {
    while ($filaPlat = mysqli_fetch_assoc($sqlPlatActuales)) {
        $plataformasActuales[] = $filaPlat["id_plataforma"];
    }
}

/* =========================================================
   ACTUALIZAR JUEGO
========================================================= */
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = limpiarTexto($_POST["nombre"] ?? "");
    $idCategoria = intval($_POST["id_categoria"] ?? 0);
    $precio = floatval($_POST["precio"] ?? 0);
    $stock = intval($_POST["stock"] ?? 0);
    $estado = limpiarTexto($_POST["estado"] ?? "activo");
    $descripcion = limpiarTexto($_POST["descripcion"] ?? "");
    $detalle = limpiarTexto($_POST["detalle"] ?? "");
    $plataformasSeleccionadas = $_POST["plataformas"] ?? [];

    if ($nombre === "") {
        $mensaje = "El nombre del juego es obligatorio.";
        $tipoMensaje = "error";
    } elseif (strlen($nombre) < 2 || strlen($nombre) > 120) {
        $mensaje = "El nombre debe tener entre 2 y 120 caracteres.";
        $tipoMensaje = "error";
    } elseif ($idCategoria <= 0) {
        $mensaje = "Selecciona una categoría.";
        $tipoMensaje = "error";
    } elseif ($precio <= 0) {
        $mensaje = "El precio debe ser mayor a 0.";
        $tipoMensaje = "error";
    } elseif ($stock < 0) {
        $mensaje = "El stock no puede ser negativo.";
        $tipoMensaje = "error";
    } elseif (!in_array($estado, ["activo", "inactivo"])) {
        $mensaje = "El estado seleccionado no es válido.";
        $tipoMensaje = "error";
    } elseif ($descripcion === "" || strlen($descripcion) < 10) {
        $mensaje = "La descripción debe tener mínimo 10 caracteres.";
        $tipoMensaje = "error";
    } elseif ($detalle === "" || strlen($detalle) < 10) {
        $mensaje = "El detalle debe tener mínimo 10 caracteres.";
        $tipoMensaje = "error";
    } elseif (empty($plataformasSeleccionadas)) {
        $mensaje = "Selecciona al menos una plataforma.";
        $tipoMensaje = "error";
    } else {
        $sqlExiste = "SELECT id_juego FROM juegos WHERE LOWER(nombre) = LOWER(?) AND id_juego != ? LIMIT 1";
        $stmtExiste = mysqli_prepare($conn, $sqlExiste);
        mysqli_stmt_bind_param($stmtExiste, "si", $nombre, $idJuego);
        mysqli_stmt_execute($stmtExiste);
        $resultadoExiste = mysqli_stmt_get_result($stmtExiste);

        if (mysqli_num_rows($resultadoExiste) > 0) {
            $mensaje = "Ya existe otro juego con ese nombre.";
            $tipoMensaje = "error";
        } else {
            $rutaBD = $juegoActual["imagen_principal"];
            $rutaFisicaNueva = "";
            $subioNuevaImagen = false;

            if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] === UPLOAD_ERR_OK) {
                $imagen = $_FILES["imagen"];
                $extension = strtolower(pathinfo($imagen["name"], PATHINFO_EXTENSION));
                $extensionesPermitidas = ["jpg", "jpeg", "png", "webp"];

                if (!in_array($extension, $extensionesPermitidas)) {
                    $mensaje = "La imagen debe ser JPG, JPEG, PNG o WEBP.";
                    $tipoMensaje = "error";
                } elseif ($imagen["size"] > 5 * 1024 * 1024) {
                    $mensaje = "La imagen no debe superar los 5 MB.";
                    $tipoMensaje = "error";
                } else {
                    $carpetaDestino = "../juegos img/";

                    if (!is_dir($carpetaDestino)) {
                        mkdir($carpetaDestino, 0777, true);
                    }

                    $nombreImagen = nombreArchivoSeguro($imagen["name"]);
                    $rutaFisicaNueva = $carpetaDestino . $nombreImagen;
                    $rutaBD = "juegos img/" . $nombreImagen;

                    if (move_uploaded_file($imagen["tmp_name"], $rutaFisicaNueva)) {
                        $subioNuevaImagen = true;
                    } else {
                        $mensaje = "No se pudo subir la nueva imagen.";
                        $tipoMensaje = "error";
                    }
                }
            }

            if ($tipoMensaje !== "error") {
                mysqli_begin_transaction($conn);

                try {
                    $sqlActualizar = "
                        UPDATE juegos
                        SET 
                            id_categoria = ?,
                            nombre = ?,
                            precio = ?,
                            descripcion = ?,
                            detalle = ?,
                            imagen_principal = ?,
                            stock = ?,
                            estado = ?
                        WHERE id_juego = ?
                    ";

                    $stmtActualizar = mysqli_prepare($conn, $sqlActualizar);
                    mysqli_stmt_bind_param(
                        $stmtActualizar,
                        "isdsssisi",
                        $idCategoria,
                        $nombre,
                        $precio,
                        $descripcion,
                        $detalle,
                        $rutaBD,
                        $stock,
                        $estado,
                        $idJuego
                    );

                    if (!mysqli_stmt_execute($stmtActualizar)) {
                        throw new Exception("No se pudo actualizar el juego.");
                    }

                    $sqlEliminarPlataformas = "DELETE FROM juegos_plataformas WHERE id_juego = ?";
                    $stmtEliminarPlat = mysqli_prepare($conn, $sqlEliminarPlataformas);
                    mysqli_stmt_bind_param($stmtEliminarPlat, "i", $idJuego);

                    if (!mysqli_stmt_execute($stmtEliminarPlat)) {
                        throw new Exception("No se pudieron limpiar las plataformas anteriores.");
                    }

                    $sqlInsertarPlat = "INSERT INTO juegos_plataformas (id_juego, id_plataforma) VALUES (?, ?)";
                    $stmtInsertarPlat = mysqli_prepare($conn, $sqlInsertarPlat);

                    foreach ($plataformasSeleccionadas as $idPlataforma) {
                        $idPlataforma = intval($idPlataforma);

                        if ($idPlataforma > 0) {
                            mysqli_stmt_bind_param($stmtInsertarPlat, "ii", $idJuego, $idPlataforma);

                            if (!mysqli_stmt_execute($stmtInsertarPlat)) {
                                throw new Exception("No se pudieron guardar las plataformas.");
                            }
                        }
                    }

                    mysqli_commit($conn);

                    if ($subioNuevaImagen) {
                        $rutaAnteriorFisica = "../" . $juegoActual["imagen_principal"];

                        if (
                            file_exists($rutaAnteriorFisica) &&
                            $juegoActual["imagen_principal"] !== $rutaBD &&
                            str_starts_with($juegoActual["imagen_principal"], "juegos img/")
                        ) {
                            @unlink($rutaAnteriorFisica);
                        }
                    }

                    $mensaje = "Juego actualizado correctamente.";
                    $tipoMensaje = "ok";

                    $stmtJuego = mysqli_prepare($conn, $sqlJuego);
                    mysqli_stmt_bind_param($stmtJuego, "i", $idJuego);
                    mysqli_stmt_execute($stmtJuego);
                    $resultadoJuego = mysqli_stmt_get_result($stmtJuego);
                    $juegoActual = mysqli_fetch_assoc($resultadoJuego);

                    $plataformasActuales = [];
                    $sqlPlatActuales = mysqli_query($conn, "SELECT id_plataforma FROM juegos_plataformas WHERE id_juego = $idJuego");
                    while ($filaPlat = mysqli_fetch_assoc($sqlPlatActuales)) {
                        $plataformasActuales[] = $filaPlat["id_plataforma"];
                    }

                } catch (Exception $e) {
                    mysqli_rollback($conn);

                    if ($subioNuevaImagen && file_exists($rutaFisicaNueva)) {
                        unlink($rutaFisicaNueva);
                    }

                    $mensaje = "Error al actualizar: " . $e->getMessage();
                    $tipoMensaje = "error";
                }
            }
        }
    }
}

$nombreAdmin = $_SESSION["nombre"] ?? "Administrador";
$correoAdmin = $_SESSION["correo"] ?? "";
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Papato Games | Editar Juego</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- CSS -->
    <link rel="stylesheet" href="../phpStyles/admin_global.css">
    <link rel="stylesheet" href="../phpStyles/editar_juego.css">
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

        <header class="admin-header">
            <div>
                <p class="mini-title">Gestión de catálogo</p>
                <h1>Editar juego</h1>
                <p class="admin-email">
                    Admin: <?= htmlspecialchars($nombreAdmin); ?> | <?= htmlspecialchars($correoAdmin); ?>
                </p>
            </div>

            <div class="admin-profile">
                <div class="profile-icon">
                    <i class="bi bi-pencil-square"></i>
                </div>
                <div>
                    <strong>Editar</strong>
                    <span><?= htmlspecialchars($juegoActual["nombre"]); ?></span>
                </div>
            </div>
        </header>

        <?php if ($mensaje !== "") { ?>
            <div class="admin-alert <?= $tipoMensaje === 'ok' ? 'admin-alert-ok' : 'admin-alert-error'; ?>">
                <i class="bi <?= $tipoMensaje === 'ok' ? 'bi-check-circle' : 'bi-exclamation-triangle'; ?>"></i>
                <?= htmlspecialchars($mensaje); ?>
            </div>
        <?php } ?>

        <section class="edit-game-layout">

            <!-- FORMULARIO -->
            <article class="admin-card edit-game-card">
                <div class="admin-card-title">
                    <div>
                        <p class="mini-title">Actualizar información</p>
                        <h2><?= htmlspecialchars($juegoActual["nombre"]); ?></h2>
                    </div>

                    <span class="<?= $juegoActual["estado"] === "activo" ? "status-badge" : "badge-danger-admin"; ?>">
                        <i class="bi <?= $juegoActual["estado"] === "activo" ? "bi-check-circle" : "bi-pause-circle"; ?>"></i>
                        <?= htmlspecialchars($juegoActual["estado"]); ?>
                    </span>
                </div>

                <form method="POST" enctype="multipart/form-data" id="formEditarJuego" novalidate>

                    <div class="form-grid">
                        <div class="form-group-full">
                            <label class="form-label">Nombre del juego</label>
                            <input 
                                type="text" 
                                name="nombre" 
                                id="nombre"
                                class="form-control" 
                                value="<?= htmlspecialchars($juegoActual["nombre"]); ?>"
                            >
                            <small class="error-text" id="errorNombre"></small>
                        </div>

                        <div>
                            <label class="form-label">Categoría</label>
                            <select name="id_categoria" id="id_categoria" class="form-select">
                                <option value="">Seleccionar categoría</option>
                                <?php 
                                mysqli_data_seek($categorias, 0);
                                while ($cat = mysqli_fetch_assoc($categorias)) { 
                                    $selected = ($juegoActual["id_categoria"] == $cat["id_categoria"]) ? "selected" : "";
                                ?>
                                    <option value="<?= $cat["id_categoria"]; ?>" <?= $selected; ?>>
                                        <?= htmlspecialchars($cat["nombre_categoria"]); ?>
                                    </option>
                                <?php } ?>
                            </select>
                            <small class="error-text" id="errorCategoria"></small>
                        </div>

                        <div>
                            <label class="form-label">Estado</label>
                            <select name="estado" id="estado" class="form-select">
                                <option value="activo" <?= $juegoActual["estado"] === "activo" ? "selected" : ""; ?>>Activo</option>
                                <option value="inactivo" <?= $juegoActual["estado"] === "inactivo" ? "selected" : ""; ?>>Inactivo</option>
                            </select>
                            <small class="error-text" id="errorEstado"></small>
                        </div>

                        <div>
                            <label class="form-label">Precio en bolivianos</label>
                            <input 
                                type="number" 
                                step="0.01" 
                                min="0" 
                                name="precio" 
                                id="precio"
                                class="form-control" 
                                value="<?= htmlspecialchars($juegoActual["precio"]); ?>"
                            >
                            <small class="error-text" id="errorPrecio"></small>
                        </div>

                        <div>
                            <label class="form-label">Stock actual</label>
                            <input 
                                type="number" 
                                min="0" 
                                name="stock" 
                                id="stock"
                                class="form-control" 
                                value="<?= htmlspecialchars($juegoActual["stock"]); ?>"
                            >
                            <small class="error-text" id="errorStock"></small>
                        </div>

                        <div class="form-group-full">
                            <label class="form-label">Plataformas disponibles</label>

                            <div class="platforms-box">
                                <?php 
                                mysqli_data_seek($plataformas, 0);
                                while ($plat = mysqli_fetch_assoc($plataformas)) { 
                                    $checked = in_array($plat["id_plataforma"], $plataformasActuales) ? "checked" : "";
                                ?>
                                    <label class="platform-check">
                                        <input 
                                            type="checkbox" 
                                            name="plataformas[]" 
                                            value="<?= $plat["id_plataforma"]; ?>"
                                            <?= $checked; ?>
                                        >
                                        <span>
                                            <i class="bi bi-display"></i>
                                            <?= htmlspecialchars($plat["nombre_plataforma"]); ?>
                                        </span>
                                    </label>
                                <?php } ?>
                            </div>

                            <small class="error-text" id="errorPlataformas"></small>
                        </div>

                        <div class="form-group-full">
                            <label class="form-label">Descripción corta</label>
                            <textarea 
                                name="descripcion" 
                                id="descripcion"
                                class="form-control" 
                                rows="3"
                            ><?= htmlspecialchars($juegoActual["descripcion"]); ?></textarea>
                            <small class="error-text" id="errorDescripcion"></small>
                        </div>

                        <div class="form-group-full">
                            <label class="form-label">Detalles importantes</label>
                            <textarea 
                                name="detalle" 
                                id="detalle"
                                class="form-control" 
                                rows="4"
                            ><?= htmlspecialchars($juegoActual["detalle"]); ?></textarea>
                            <small class="error-text" id="errorDetalle"></small>
                        </div>

                        <div class="form-group-full">
                            <label class="form-label">Cambiar imagen principal</label>

                            <label class="upload-box" for="imagen">
                                <input type="file" name="imagen" id="imagen" accept="image/png,image/jpeg,image/jpg,image/webp">
                                <div>
                                    <i class="bi bi-cloud-arrow-up"></i>
                                    <h3>Subir nueva portada</h3>
                                    <p>Déjalo vacío si no quieres cambiar la imagen actual.</p>
                                    <span id="nombreArchivo">Imagen actual conservada</span>
                                </div>
                            </label>

                            <small class="error-text" id="errorImagen"></small>
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="juegos.php" class="btn-admin-outline">
                            <i class="bi bi-arrow-left"></i>
                            Volver
                        </a>

                        <button type="submit" class="btn-admin-primary">
                            <i class="bi bi-save"></i>
                            Actualizar juego
                        </button>
                    </div>

                </form>
            </article>

            <!-- VISTA PREVIA -->
            <aside class="preview-card">
                <div class="preview-header">
                    <p class="mini-title">Vista previa</p>
                    <h2>Resultado final</h2>
                </div>

                <div class="game-preview">
                    <div class="preview-img-box">
                        <img id="previewImagen" src="../<?= htmlspecialchars($juegoActual["imagen_principal"]); ?>" alt="Vista previa">
                        <span id="previewEstado"><?= htmlspecialchars($juegoActual["estado"]); ?></span>
                    </div>

                    <div class="preview-body">
                        <h3 id="previewNombre"><?= htmlspecialchars($juegoActual["nombre"]); ?></h3>

                        <p id="previewCategoria">
                            <i class="bi bi-tag"></i>
                            <?= htmlspecialchars($juegoActual["nombre_categoria"]); ?>
                        </p>

                        <p id="previewPlataformas">
                            <i class="bi bi-display"></i>
                            Plataformas
                        </p>

                        <div class="preview-price-row">
                            <strong id="previewPrecio">Bs. <?= number_format($juegoActual["precio"], 2); ?></strong>
                            <span id="previewStock">Stock: <?= (int)$juegoActual["stock"]; ?></span>
                        </div>

                        <p id="previewDescripcion">
                            <?= htmlspecialchars($juegoActual["descripcion"]); ?>
                        </p>
                    </div>
                </div>

                <div class="danger-zone">
                    <h3>
                        <i class="bi bi-exclamation-triangle"></i>
                        Zona de control
                    </h3>
                    <p>
                        Para borrar un juego de forma segura, cambia su estado a 
                        <strong>inactivo</strong>. Así no aparece en la tienda y no rompe ventas antiguas.
                    </p>
                </div>
            </aside>

        </section>

    </main>
</div>

<script src="../phpJS/admin_global.js"></script>
<script src="../phpJS/editar_juego.js"></script>
</body>
</html>