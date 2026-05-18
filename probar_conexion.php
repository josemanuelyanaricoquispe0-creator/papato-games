<?php
include("config/conexion.php");

echo "<h1>Conexión exitosa a Papato Games</h1>";

$sql = "SELECT COUNT(*) AS total FROM juegos";
$resultado = mysqli_query($conn, $sql);

if ($resultado) {
    $fila = mysqli_fetch_assoc($resultado);
    echo "<p>Total de juegos registrados: " . $fila["total"] . "</p>";
} else {
    echo "<p>Error en la consulta: " . mysqli_error($conn) . "</p>";
}
?>