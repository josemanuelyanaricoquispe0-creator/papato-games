<?php
include("config/seguridad_cliente.php");
include("config/conexion.php");

header("Content-Type: application/json; charset=utf-8");

$idUsuario = $_SESSION["id_usuario"] ?? 0;
$idPromocion = intval($_POST["id_promocion"] ?? 0);

if ($idUsuario <= 0 || $idPromocion <= 0) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "Datos inválidos."
    ]);
    exit();
}

$sqlPromo = "
    SELECT 
        id_promocion,
        nombre,
        descripcion,
        precio_promocional,
        tipo_destino,
        id_cliente,
        estado,
        fecha_inicio,
        fecha_fin
    FROM promociones
    WHERE id_promocion = ?
    LIMIT 1
";

$stmtPromo = mysqli_prepare($conn, $sqlPromo);
mysqli_stmt_bind_param($stmtPromo, "i", $idPromocion);
mysqli_stmt_execute($stmtPromo);
$resPromo = mysqli_stmt_get_result($stmtPromo);

if (mysqli_num_rows($resPromo) === 0) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "La promoción no existe."
    ]);
    exit();
}

$promo = mysqli_fetch_assoc($resPromo);

$ahora = date("Y-m-d H:i:s");

if ($promo["estado"] !== "activa") {
    echo json_encode([
        "ok" => false,
        "mensaje" => "La promoción ya no está activa."
    ]);
    exit();
}

if ($ahora < $promo["fecha_inicio"] || $ahora > $promo["fecha_fin"]) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "La promoción no está dentro de la fecha válida."
    ]);
    exit();
}

if ($promo["tipo_destino"] === "cliente" && (int)$promo["id_cliente"] !== (int)$idUsuario) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "Esta promoción pertenece a otro cliente."
    ]);
    exit();
}

$sqlInsert = "
    INSERT IGNORE INTO promocion_aceptaciones
    (id_promocion, id_usuario, estado, fecha_aceptacion)
    VALUES (?, ?, 'aceptada', NOW())
";

$stmtInsert = mysqli_prepare($conn, $sqlInsert);
mysqli_stmt_bind_param($stmtInsert, "ii", $idPromocion, $idUsuario);

if (!mysqli_stmt_execute($stmtInsert)) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "No se pudo aceptar la promoción."
    ]);
    exit();
}

$sqlJuegos = "
    SELECT 
        j.nombre,
        pd.precio_original
    FROM promocion_detalle pd
    INNER JOIN juegos j ON pd.id_juego = j.id_juego
    WHERE pd.id_promocion = ?
";

$stmtJuegos = mysqli_prepare($conn, $sqlJuegos);
mysqli_stmt_bind_param($stmtJuegos, "i", $idPromocion);
mysqli_stmt_execute($stmtJuegos);
$resJuegos = mysqli_stmt_get_result($stmtJuegos);

$texto = "Hola Papato Games, quiero aceptar esta promoción.\n\n";
$texto .= "Promoción: " . $promo["nombre"] . "\n";
$texto .= "Descripción: " . $promo["descripcion"] . "\n";
$texto .= "Precio promocional: Bs. " . number_format($promo["precio_promocional"], 2) . "\n\n";
$texto .= "Cliente: " . ($_SESSION["nombre"] ?? "Cliente") . "\n";
$texto .= "Correo: " . ($_SESSION["correo"] ?? "") . "\n\n";
$texto .= "Juegos incluidos:\n";

while ($juego = mysqli_fetch_assoc($resJuegos)) {
    $texto .= "- " . $juego["nombre"] . " | Precio normal: Bs. " . number_format($juego["precio_original"], 2) . "\n";
}

$numeroWhatsApp = "59162623078";
$urlWhatsApp = "https://wa.me/" . $numeroWhatsApp . "?text=" . urlencode($texto);

echo json_encode([
    "ok" => true,
    "mensaje" => "Promoción aceptada correctamente.",
    "whatsapp" => $urlWhatsApp
]);
exit();
?>