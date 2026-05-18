<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["id_usuario"])) {
    header("Location: login/login.php");
    exit();
}

if ($_SESSION["rol"] !== "cliente") {
    header("Location: phpAdmin/dashboard.php");
    exit();
}
?>