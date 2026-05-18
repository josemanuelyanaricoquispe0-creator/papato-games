<?php
session_start();

include("../config/conexion.php");

if (isset($_SESSION["id_usuario"]) && isset($_SESSION["rol"])) {
    if ($_SESSION["rol"] === "admin") {
        header("Location: ../phpAdmin/dashboard.php");
        exit();
    } else {
        header("Location: ../productos.php");
        exit();
    }
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require "../vendor/autoload.php";
$mensaje = "";
$tipoMensaje = "";

/*
    CORREO OFICIAL QUE ENVÍA LOS CÓDIGOS
    IMPORTANTE:
    En passwordAplicacion debes poner la contraseña de aplicación de Gmail,
    NO la contraseña normal del correo.
*/
$correoSistema = "storegamezone320@gmail.com";
$passwordAplicacion = "dqmk pkcx akco pxag";

function enviarCodigoCorreo($destino, $nombre, $codigo, $correoSistema, $passwordAplicacion) {
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = "smtp.gmail.com";
        $mail->SMTPAuth = true;
        $mail->Username = $correoSistema;
        $mail->Password = $passwordAplicacion;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;
        $mail->CharSet = "UTF-8";

        $mail->setFrom($correoSistema, "Papato Games");
        $mail->addAddress($destino, $nombre);

        $mail->isHTML(true);
        $mail->Subject = "Código de verificación - Papato Games";

        $mail->Body = "
            <div style='margin:0;padding:0;background:#050718;font-family:Arial,Helvetica,sans-serif;'>
                <div style='max-width:560px;margin:auto;background:#080b2a;color:white;border-radius:22px;overflow:hidden;border:1px solid #252b61;'>
                    <div style='background:linear-gradient(135deg,#ffb21a,#5a5cff);padding:22px;text-align:center;'>
                        <h1 style='margin:0;color:white;font-size:30px;'>Papato Games</h1>
                        <p style='margin:8px 0 0;color:white;font-weight:bold;'>Acceso seguro</p>
                    </div>

                    <div style='padding:30px;text-align:center;'>
                        <h2 style='color:#ffb21a;margin-top:0;'>Hola, {$nombre}</h2>
                        <p style='font-size:16px;line-height:1.6;color:#d7dcff;'>
                            Recibimos una solicitud para iniciar sesión en tu cuenta.
                            Usa este código para continuar:
                        </p>

                        <div style='background:#111638;border:1px solid #38408a;border-radius:16px;padding:18px;margin:24px 0;'>
                            <div style='font-size:38px;font-weight:900;letter-spacing:9px;color:#ffb21a;'>
                                {$codigo}
                            </div>
                        </div>

                        <p style='color:#d7dcff;font-size:15px;'>
                            Este código vence en <strong>10 minutos</strong>.
                        </p>

                        <p style='color:#9aa3db;font-size:13px;'>
                            Si tú no intentaste iniciar sesión, puedes ignorar este mensaje.
                        </p>
                    </div>
                </div>
            </div>
        ";

        $mail->AltBody = "Tu código de verificación de Papato Games es: " . $codigo;

        return $mail->send();
    } catch (Exception $e) {
        return false;
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $correo = trim($_POST["correo"] ?? "");
    $password = trim($_POST["password"] ?? "");

    if ($correo === "" || $password === "") {
        $mensaje = "Completa tu correo y contraseña.";
        $tipoMensaje = "error";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "Ingresa un correo electrónico válido.";
        $tipoMensaje = "error";
    } else {
        $sql = "
            SELECT 
                u.id_usuario,
                u.nombre,
                u.correo,
                u.password,
                u.estado,
                r.nombre_rol
            FROM usuarios u
            INNER JOIN roles r ON u.id_rol = r.id_rol
            WHERE u.correo = ?
            LIMIT 1
        ";

        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $correo);
        mysqli_stmt_execute($stmt);
        $resultado = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($resultado) === 0) {
            $mensaje = "Correo o contraseña incorrectos.";
            $tipoMensaje = "error";
        } else {
            $usuario = mysqli_fetch_assoc($resultado);

            if ($usuario["estado"] !== "activo") {
                $mensaje = "Tu cuenta está bloqueada. Comunícate con administración.";
                $tipoMensaje = "error";
            } elseif (!password_verify($password, $usuario["password"])) {
                $mensaje = "Correo o contraseña incorrectos.";
                $tipoMensaje = "error";
            } else {
                $codigo = random_int(100000, 999999);
                $fechaExpiracion = date("Y-m-d H:i:s", strtotime("+10 minutes"));

                $sqlAnteriores = "
                    UPDATE codigos_verificacion
                    SET usado = 1
                    WHERE id_usuario = ? 
                    AND tipo = 'login' 
                    AND usado = 0
                ";
                $stmtAnteriores = mysqli_prepare($conn, $sqlAnteriores);
                mysqli_stmt_bind_param($stmtAnteriores, "i", $usuario["id_usuario"]);
                mysqli_stmt_execute($stmtAnteriores);

                $sqlCodigo = "
                    INSERT INTO codigos_verificacion
                    (id_usuario, codigo, tipo, usado, fecha_expiracion)
                    VALUES (?, ?, 'login', 0, ?)
                ";

                $stmtCodigo = mysqli_prepare($conn, $sqlCodigo);
                mysqli_stmt_bind_param($stmtCodigo, "iss", $usuario["id_usuario"], $codigo, $fechaExpiracion);

                if (mysqli_stmt_execute($stmtCodigo)) {
                    $enviado = enviarCodigoCorreo(
                        $usuario["correo"],
                        $usuario["nombre"],
                        $codigo,
                        $correoSistema,
                        $passwordAplicacion
                    );

                    if ($enviado) {
                        $_SESSION["login_pendiente_id"] = $usuario["id_usuario"];
                        $_SESSION["login_pendiente_correo"] = $usuario["correo"];

                        header("Location: verificar_codigo.php");
                        exit();
                    } else {
                        $mensaje = "No se pudo enviar el código. Revisa el correo del sistema y la contraseña de aplicación.";
                        $tipoMensaje = "error";
                    }
                } else {
                    $mensaje = "Error al generar el código de verificación.";
                    $tipoMensaje = "error";
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Papato Games | Iniciar sesión</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="login.css">
</head>
<body>

<main class="auth-page">
    <section class="auth-shell">

        <div class="auth-brand-panel">
            <div class="logo-glow">
                <img src="../logo img/PAPATO GAMES.png" alt="Papato Games">
            </div>

            <p class="mini-title">Papato Games Store</p>
            <h1>Acceso seguro para gamers</h1>
            <p>
                Inicia sesión con tu cuenta y recibe un código de verificación
                directamente en tu correo electrónico.
            </p>

            <div class="security-box">
                <div>
                    <i class="bi bi-shield-check"></i>
                    <span>Verificación por correo</span>
                </div>
                <div>
                    <i class="bi bi-controller"></i>
                    <span>Cliente y administrador</span>
                </div>
                <div>
                    <i class="bi bi-lock"></i>
                    <span>Contraseñas protegidas</span>
                </div>
            </div>
        </div>

        <div class="auth-card">
            <div class="auth-card-header">
                <p class="mini-title">Bienvenido</p>
                <h2>Iniciar sesión</h2>
                <p>Ingresa tus datos para recibir tu código de acceso.</p>
            </div>

            <?php if ($mensaje !== "") { ?>
                <div class="alert <?= $tipoMensaje === 'ok' ? 'alert-success' : 'alert-danger'; ?>">
                    <i class="bi <?= $tipoMensaje === 'ok' ? 'bi-check-circle' : 'bi-exclamation-triangle'; ?>"></i>
                    <?= htmlspecialchars($mensaje); ?>
                </div>
            <?php } ?>

            <form method="POST" id="formLogin" novalidate>
                <div class="mb-3">
                    <label class="form-label">Correo electrónico</label>
                    <div class="input-group custom-input">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="correo" id="correo" class="form-control" placeholder="ejemplo@gmail.com">
                    </div>
                    <small class="error-text" id="errorCorreo"></small>
                </div>

                <div class="mb-4">
                    <label class="form-label">Contraseña</label>
                    <div class="input-group custom-input">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Tu contraseña">
                        <button class="btn btn-eye" type="button" data-target="password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <small class="error-text" id="errorPassword"></small>
                </div>

                <button type="submit" class="btn btn-auth w-100">
                    <i class="bi bi-envelope-check"></i>
                    Enviar código al correo
                </button>
            </form>

            <div class="auth-links">
                <p>¿No tienes cuenta?</p>
                <a href="registro.php">Crear cuenta de cliente</a>
            </div>
        </div>

    </section>
</main>

<script src="login.js"></script>
</body>
</html>