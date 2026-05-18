<?php
session_start();
include("../config/conexion.php");

$mensaje = "";
$tipoMensaje = "";

if (!isset($_SESSION["login_pendiente_id"])) {
    header("Location: login.php");
    exit();
}

$idUsuarioPendiente = $_SESSION["login_pendiente_id"];
$correoPendiente = $_SESSION["login_pendiente_correo"] ?? "tu correo";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $codigo = trim($_POST["codigo"] ?? "");

    if ($codigo === "") {
        $mensaje = "Ingresa el código de verificación.";
        $tipoMensaje = "error";
    } elseif (!preg_match("/^[0-9]{6}$/", $codigo)) {
        $mensaje = "El código debe tener exactamente 6 números.";
        $tipoMensaje = "error";
    } else {
        $sql = "
            SELECT id_codigo
            FROM codigos_verificacion
            WHERE id_usuario = ?
              AND codigo = ?
              AND tipo = 'login'
              AND usado = 0
              AND fecha_expiracion >= NOW()
            ORDER BY id_codigo DESC
            LIMIT 1
        ";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "is", $idUsuarioPendiente, $codigo);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($resultado) === 0) {
            $mensaje = "Código incorrecto o expirado.";
            $tipoMensaje = "error";
        } else {
            $codigoBD = mysqli_fetch_assoc($resultado);

            $sqlUsar = "UPDATE codigos_verificacion SET usado = 1 WHERE id_codigo = ?";
            $stmtUsar = mysqli_prepare($conn, $sqlUsar);
            mysqli_stmt_bind_param($stmtUsar, "i", $codigoBD["id_codigo"]);
            mysqli_stmt_execute($stmtUsar);

            $sqlUsuario = "
                SELECT 
                    u.id_usuario,
                    u.nombre,
                    u.correo,
                    r.nombre_rol
                FROM usuarios u
                INNER JOIN roles r ON u.id_rol = r.id_rol
                WHERE u.id_usuario = ?
                LIMIT 1
            ";

            $stmtUsuario = mysqli_prepare($conn, $sqlUsuario);
            mysqli_stmt_bind_param($stmtUsuario, "i", $idUsuarioPendiente);
            mysqli_stmt_execute($stmtUsuario);
            $resultadoUsuario = mysqli_stmt_get_result($stmtUsuario);
            $usuario = mysqli_fetch_assoc($resultadoUsuario);

            $_SESSION["id_usuario"] = $usuario["id_usuario"];
            $_SESSION["nombre"] = $usuario["nombre"];
            $_SESSION["correo"] = $usuario["correo"];
            $_SESSION["rol"] = $usuario["nombre_rol"];

            unset($_SESSION["login_pendiente_id"]);
            unset($_SESSION["login_pendiente_correo"]);

            if ($usuario["nombre_rol"] === "admin") {
                header("Location: ../phpAdmin/dashboard.php");
                exit();
            } else {
                header("Location: ../productos.php");
                exit();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Papato Games | Verificar código</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="login.css">
</head>
<body>

<main class="auth-page">
    <section class="auth-shell single-mode">

        <div class="auth-card verify-card">
            <div class="verify-icon">
                <img src="../logo img/PAPATO GAMES.png" alt="Papato Games">
            </div>

            <div class="auth-card-header text-center">
                <p class="mini-title">Código enviado</p>
                <h2>Verifica tu acceso</h2>
                <p>Ingresa el código de 6 dígitos enviado a:</p>
                <strong class="correo-destino"><?= htmlspecialchars($correoPendiente); ?></strong>
            </div>

            <?php if ($mensaje !== "") { ?>
                <div class="alert <?= $tipoMensaje === 'ok' ? 'alert-success' : 'alert-danger'; ?>">
                    <i class="bi <?= $tipoMensaje === 'ok' ? 'bi-check-circle' : 'bi-exclamation-triangle'; ?>"></i>
                    <?= htmlspecialchars($mensaje); ?>
                </div>
            <?php } ?>

            <form method="POST" id="formCodigo" novalidate>
                <div class="mb-4">
                    <label class="form-label">Código de verificación</label>
                    <div class="input-group custom-input">
                        <span class="input-group-text"><i class="bi bi-key"></i></span>
                        <input 
                            type="text" 
                            name="codigo" 
                            id="codigo" 
                            class="form-control code-input" 
                            maxlength="6"
                            placeholder="000000"
                        >
                    </div>
                    <small class="error-text" id="errorCodigo"></small>
                </div>

                <button type="submit" class="btn btn-auth w-100">
                    <i class="bi bi-check-circle"></i>
                    Verificar y entrar
                </button>
            </form>

            <div class="auth-links">
                <a href="cerrar_sesion.php">Cancelar inicio de sesión</a>
            </div>
        </div>

    </section>
</main>

<script src="login.js"></script>
</body>
</html>