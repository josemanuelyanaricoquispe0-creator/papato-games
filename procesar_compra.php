<?php
include("config/seguridad_cliente.php");
include("config/conexion.php");

header("Content-Type: application/json; charset=utf-8");

$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data["carrito"]) || !is_array($data["carrito"])) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "No se recibió el carrito correctamente."
    ]);
    exit();
}

$idUsuario = $_SESSION["id_usuario"];
$carrito = $data["carrito"];

if (count($carrito) === 0) {
    echo json_encode([
        "ok" => false,
        "mensaje" => "El carrito está vacío."
    ]);
    exit();
}

mysqli_begin_transaction($conn);

try {
    $total = 0;
    $itemsValidados = [];

    foreach ($carrito as $item) {
        $idJuego = intval($item["id_juego"] ?? 0);
        $cantidad = intval($item["cantidad"] ?? 0);

        if ($idJuego <= 0 || $cantidad <= 0) {
            throw new Exception("Hay un producto inválido en el carrito.");
        }

        $sqlJuego = "
            SELECT id_juego, nombre, precio, stock, estado
            FROM juegos
            WHERE id_juego = ?
            LIMIT 1
        ";

        $stmtJuego = mysqli_prepare($conn, $sqlJuego);
        mysqli_stmt_bind_param($stmtJuego, "i", $idJuego);
        mysqli_stmt_execute($stmtJuego);
        $resultadoJuego = mysqli_stmt_get_result($stmtJuego);

        if (mysqli_num_rows($resultadoJuego) === 0) {
            throw new Exception("Uno de los juegos ya no existe.");
        }

        $juego = mysqli_fetch_assoc($resultadoJuego);

        if ($juego["estado"] !== "activo") {
            throw new Exception("El juego {$juego["nombre"]} ya no está disponible.");
        }

        if ((int)$juego["stock"] < $cantidad) {
            throw new Exception("Stock insuficiente para {$juego["nombre"]}. Disponible: {$juego["stock"]}");
        }

        $precioUnitario = (float)$juego["precio"];
        $subtotal = $precioUnitario * $cantidad;
        $total += $subtotal;

        $itemsValidados[] = [
            "id_juego" => $idJuego,
            "nombre_juego" => $juego["nombre"],
            "precio_unitario" => $precioUnitario,
            "cantidad" => $cantidad,
            "subtotal" => $subtotal
        ];
    }

    $sqlVenta = "
        INSERT INTO ventas 
        (id_usuario, total, metodo_pago, estado, observacion, fecha_venta)
        VALUES (?, ?, 'WhatsApp', 'pendiente', 'Pedido enviado por WhatsApp', NOW())
    ";

    $stmtVenta = mysqli_prepare($conn, $sqlVenta);
    mysqli_stmt_bind_param($stmtVenta, "id", $idUsuario, $total);

    if (!mysqli_stmt_execute($stmtVenta)) {
        throw new Exception("No se pudo registrar la venta.");
    }

    $idVenta = mysqli_insert_id($conn);

    $sqlDetalle = "
        INSERT INTO venta_detalle
        (id_venta, id_juego, nombre_juego, precio_unitario, cantidad, subtotal)
        VALUES (?, ?, ?, ?, ?, ?)
    ";

    $stmtDetalle = mysqli_prepare($conn, $sqlDetalle);

    foreach ($itemsValidados as $item) {
        mysqli_stmt_bind_param(
            $stmtDetalle,
            "iisdis",
            $idVenta,
            $item["id_juego"],
            $item["nombre_juego"],
            $item["precio_unitario"],
            $item["cantidad"],
            $item["subtotal"]
        );

        if (!mysqli_stmt_execute($stmtDetalle)) {
            throw new Exception("No se pudo guardar el detalle de la venta.");
        }
    }

    $sqlHistorial = "
        INSERT INTO historial_ventas
        (id_venta, id_admin, estado_anterior, estado_nuevo, comentario, fecha_cambio)
        VALUES (?, NULL, NULL, 'pendiente', 'Compra creada por el cliente desde el carrito', NOW())
    ";

    $stmtHistorial = mysqli_prepare($conn, $sqlHistorial);
    mysqli_stmt_bind_param($stmtHistorial, "i", $idVenta);
    mysqli_stmt_execute($stmtHistorial);

    mysqli_commit($conn);

    $textoWhatsApp = "Hola Papato Games, quiero finalizar mi compra.\n\n";
    $textoWhatsApp .= "Venta pendiente #" . $idVenta . "\n";
    $textoWhatsApp .= "Cliente: " . $_SESSION["nombre"] . "\n";
    $textoWhatsApp .= "Correo: " . $_SESSION["correo"] . "\n\n";

    foreach ($itemsValidados as $item) {
        $textoWhatsApp .= "- {$item["nombre_juego"]} | Cantidad: {$item["cantidad"]} | Subtotal: Bs. " . number_format($item["subtotal"], 2) . "\n";
    }

    $textoWhatsApp .= "\nTotal: Bs. " . number_format($total, 2);
    $textoWhatsApp .= "\n\nPor favor ayúdenme a completar el pago.";

    $numeroWhatsApp = "59162623078";
    $urlWhatsApp = "https://wa.me/" . $numeroWhatsApp . "?text=" . urlencode($textoWhatsApp);

    echo json_encode([
        "ok" => true,
        "mensaje" => "Compra registrada como pendiente.",
        "id_venta" => $idVenta,
        "whatsapp" => $urlWhatsApp
    ]);
    exit();

} catch (Exception $e) {
    mysqli_rollback($conn);

    echo json_encode([
        "ok" => false,
        "mensaje" => $e->getMessage()
    ]);
    exit();
}
?>