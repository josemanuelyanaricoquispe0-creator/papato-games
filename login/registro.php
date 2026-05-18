<?php
session_start();
include("../config/conexion.php");

$mensaje = "";
$tipoMensaje = "";

function validarPasswordSegura($password) {
    return preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/', $password);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre = trim($_POST["nombre"] ?? "");
    $correo = trim($_POST["correo"] ?? "");
    $telefono = trim($_POST["telefono"] ?? "");
    $password = trim($_POST["password"] ?? "");
    $confirmar = trim($_POST["confirmar"] ?? "");

    if ($nombre === "" || $correo === "" || $password === "" || $confirmar === "") {
        $mensaje = "Completa todos los campos obligatorios.";
        $tipoMensaje = "error";
    } elseif (!preg_match("/^[A-Za-zÁÉÍÓÚáéíóúÑñ\s]{3,80}$/u", $nombre)) {
        $mensaje = "El nombre solo debe contener letras y espacios, mínimo 3 caracteres.";
        $tipoMensaje = "error";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "El correo no tiene un formato válido.";
        $tipoMensaje = "error";
    } elseif ($telefono !== "" && !preg_match("/^[0-9]{8}$/", $telefono)) {
        $mensaje = "El celular en Bolivia debe tener exactamente 8 dígitos.";
        $tipoMensaje = "error";
    } elseif (!validarPasswordSegura($password)) {
        $mensaje = "La contraseña debe tener mínimo 8 caracteres, una mayúscula, una minúscula, un número y un signo especial.";
        $tipoMensaje = "error";
    } elseif ($password !== $confirmar) {
        $mensaje = "Las contraseñas no coinciden.";
        $tipoMensaje = "error";
    } else {
        $sqlExiste = "SELECT id_usuario FROM usuarios WHERE correo = ?";
        $stmtExiste = mysqli_prepare($conn, $sqlExiste);
        mysqli_stmt_bind_param($stmtExiste, "s", $correo);
        mysqli_stmt_execute($stmtExiste);
        $resultadoExiste = mysqli_stmt_get_result($stmtExiste);

        if (mysqli_num_rows($resultadoExiste) > 0) {
            $mensaje = "Este correo ya está registrado.";
            $tipoMensaje = "error";
        } else {
            $idRolCliente = 2;
            $passwordHash = password_hash($password, PASSWORD_DEFAULT);

            $sqlUsuario = "
                INSERT INTO usuarios 
                (id_rol, nombre, correo, password, estado, verificado) 
                VALUES (?, ?, ?, ?, 'activo', 1)
            ";

            $stmtUsuario = mysqli_prepare($conn, $sqlUsuario);
            mysqli_stmt_bind_param($stmtUsuario, "isss", $idRolCliente, $nombre, $correo, $passwordHash);

            if (mysqli_stmt_execute($stmtUsuario)) {
                $idUsuario = mysqli_insert_id($conn);

                $sqlPerfil = "
                    INSERT INTO perfiles_usuario 
                    (id_usuario, telefono, direccion, ciudad) 
                    VALUES (?, ?, 'Cliente registrado', 'Cochabamba')
                ";

                $stmtPerfil = mysqli_prepare($conn, $sqlPerfil);
                mysqli_stmt_bind_param($stmtPerfil, "is", $idUsuario, $telefono);
                mysqli_stmt_execute($stmtPerfil);

                $mensaje = "Cuenta creada correctamente. Ahora puedes iniciar sesión.";
                $tipoMensaje = "ok";
            } else {
                $mensaje = "Error al crear la cuenta: " . mysqli_error($conn);
                $tipoMensaje = "error";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Papato Games | Crear cuenta</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="login.css">
</head>
<body>

<main class="auth-page">
    <section class="auth-shell">

        <div class="auth-brand-panel register-panel">
            <div class="logo-glow">
                <img src="../logo img/PAPATO GAMES.png" alt="Papato Games">
            </div>

            <p class="mini-title">Únete a la comunidad</p>
            <h1>Crea tu cuenta gamer</h1>
            <p>
                Regístrate como cliente para comprar juegos digitales,
                revisar tu carrito y consultar tu historial de compras.
            </p>

            <div class="security-box">
                <div>
                    <i class="bi bi-person-check"></i>
                    <span>Registro solo para clientes</span>
                </div>
                <div>
                    <i class="bi bi-cart-check"></i>
                    <span>Compras rápidas</span>
                </div>
                <div>
                    <i class="bi bi-clock-history"></i>
                    <span>Historial de compras</span>
                </div>
            </div>
        </div>

        <div class="auth-card">
            <div class="auth-card-header">
                <p class="mini-title">Nuevo cliente</p>
                <h2>Crear cuenta</h2>
                <p>Completa tus datos para registrarte en Papato Games.</p>
            </div>

            <?php if ($mensaje !== "") { ?>
                <div class="alert <?= $tipoMensaje === 'ok' ? 'alert-success' : 'alert-danger'; ?>">
                    <i class="bi <?= $tipoMensaje === 'ok' ? 'bi-check-circle' : 'bi-exclamation-triangle'; ?>"></i>
                    <?= htmlspecialchars($mensaje); ?>
                </div>
            <?php } ?>

            <form method="POST" id="formRegistro" novalidate>
                <div class="mb-3">
                    <label class="form-label">Nombre completo</label>
                    <div class="input-group custom-input">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" name="nombre" id="nombre" class="form-control" placeholder="Ej: Juan Perez">
                    </div>
                    <small class="error-text" id="errorNombre"></small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Correo electrónico</label>
                    <div class="input-group custom-input">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" name="correo" id="correo" class="form-control" placeholder="cliente@gmail.com">
                    </div>
                    <small class="error-text" id="errorCorreo"></small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Celular Bolivia</label>
                    <div class="input-group custom-input">
                        <span class="input-group-text"><i class="bi bi-whatsapp"></i></span>
                        <input type="text" name="telefono" id="telefono" class="form-control" placeholder="Ej: 70000000" maxlength="8">
                    </div>
                    <small class="error-text" id="errorTelefono"></small>
                </div>

                <div class="mb-3">
                    <label class="form-label">Contraseña</label>
                    <div class="input-group custom-input">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Ej: Cliente_123">
                        <button class="btn btn-eye" type="button" data-target="password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <small class="error-text" id="errorPassword"></small>

                    <div class="password-rules mt-2">
                        <p id="ruleLength"><i class="bi bi-circle"></i> Mínimo 8 caracteres</p>
                        <p id="ruleUpper"><i class="bi bi-circle"></i> Una letra mayúscula</p>
                        <p id="ruleLower"><i class="bi bi-circle"></i> Una letra minúscula</p>
                        <p id="ruleNumber"><i class="bi bi-circle"></i> Un número</p>
                        <p id="ruleSymbol"><i class="bi bi-circle"></i> Un signo especial</p>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label">Confirmar contraseña</label>
                    <div class="input-group custom-input">
                        <span class="input-group-text"><i class="bi bi-shield-check"></i></span>
                        <input type="password" name="confirmar" id="confirmar" class="form-control" placeholder="Repite la contraseña">
                        <button class="btn btn-eye" type="button" data-target="confirmar">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    <small class="error-text" id="errorConfirmar"></small>
                </div>

                <button type="submit" class="btn btn-auth w-100">
                    <i class="bi bi-person-plus"></i>
                    Crear cuenta cliente
                </button>
            </form>

            <div class="auth-links">
                <p>¿Ya tienes cuenta?</p>
                <a href="login.php">Iniciar sesión</a>
            </div>
        </div>

    </section>
</main>

<script src="login.js"></script>
</body>
</html>