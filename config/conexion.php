<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "papato_games";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("Error de conexión a la base de datos: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");
?>