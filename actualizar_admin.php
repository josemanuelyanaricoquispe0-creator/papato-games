<?php
include("config/conexion.php");

$correo = "admindemo911@gmail.com";
$nuevaPassword = "Admindemo_912";

$passwordHash = password_hash($nuevaPassword, PASSWORD_DEFAULT);

$sql = "UPDATE usuarios SET password = ? WHERE correo = ? AND id_rol = 1";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ss", $passwordHash, $correo);

if (mysqli_stmt_execute($stmt)) {
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        echo "<h2>Contraseña del admin actualizada correctamente.</h2>";
        echo "<p>Correo: $correo</p>";
        echo "<p>Nueva contraseña: $nuevaPassword</p>";
    } else {
        echo "<h2>No se actualizó nada.</h2>";
        echo "<p>Revisa si el correo existe o si el usuario tiene rol admin.</p>";
    }
} else {
    echo "Error: " . mysqli_error($conn);
}
?>