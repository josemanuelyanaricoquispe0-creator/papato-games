<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION["id_usuario"])) {
    return;
}

$idUsuarioPromo = (int)$_SESSION["id_usuario"];

$sqlPromosCliente = "
    SELECT 
        pr.id_promocion,
        pr.nombre,
        pr.descripcion,
        pr.tipo_destino,
        pr.id_cliente,
        pr.precio_promocional,
        pr.fecha_inicio,
        pr.fecha_fin,
        pr.estado,
        COUNT(pd.id_promocion_detalle) AS cantidad_juegos,
        COALESCE(SUM(pd.precio_original), 0) AS precio_normal
    FROM promociones pr
    INNER JOIN promocion_detalle pd ON pr.id_promocion = pd.id_promocion
    LEFT JOIN promocion_aceptaciones pa 
        ON pr.id_promocion = pa.id_promocion 
        AND pa.id_usuario = $idUsuarioPromo
    WHERE 
        pr.estado = 'activa'
        AND NOW() BETWEEN pr.fecha_inicio AND pr.fecha_fin
        AND pa.id_aceptacion IS NULL
        AND (
            pr.tipo_destino = 'todos'
            OR (pr.tipo_destino = 'cliente' AND pr.id_cliente = $idUsuarioPromo)
        )
    GROUP BY 
        pr.id_promocion,
        pr.nombre,
        pr.descripcion,
        pr.tipo_destino,
        pr.id_cliente,
        pr.precio_promocional,
        pr.fecha_inicio,
        pr.fecha_fin,
        pr.estado
    ORDER BY pr.tipo_destino DESC, pr.fecha_creacion DESC
    LIMIT 3
";

$promosCliente = mysqli_query($conn, $sqlPromosCliente);

if (!$promosCliente || mysqli_num_rows($promosCliente) === 0) {
    return;
}
?>

<section class="cliente-promos-zone" id="clientePromosZone">
    <div class="cliente-promos-header">
        <div>
            <p>Promociones disponibles</p>
            <h2>🎁 Tienes ofertas para ti</h2>
        </div>

        <button type="button" id="cerrarPromosCliente">
            <i class="bi bi-x-lg"></i>
        </button>
    </div>

    <div class="cliente-promos-grid">
        <?php while ($promo = mysqli_fetch_assoc($promosCliente)) { ?>
            <?php
                $idPromo = (int)$promo["id_promocion"];
                $precioNormal = (float)$promo["precio_normal"];
                $precioPromo = (float)$promo["precio_promocional"];
                $ahorro = max(0, $precioNormal - $precioPromo);
                $porcentaje = $precioNormal > 0 ? round(($ahorro / $precioNormal) * 100) : 0;

                $juegosPromo = mysqli_query($conn, "
                    SELECT 
                        j.nombre,
                        j.imagen_principal,
                        c.nombre_categoria
                    FROM promocion_detalle pd
                    INNER JOIN juegos j ON pd.id_juego = j.id_juego
                    INNER JOIN categorias c ON j.id_categoria = c.id_categoria
                    WHERE pd.id_promocion = $idPromo
                    LIMIT 3
                ");
            ?>

            <article class="cliente-promo-card <?= $promo["tipo_destino"] === "cliente" ? "promo-especial-cliente" : ""; ?>">
                <div class="cliente-promo-top">
                    <span>
                        <i class="bi <?= $promo["tipo_destino"] === "cliente" ? "bi-person-heart" : "bi-stars"; ?>"></i>
                        <?= $promo["tipo_destino"] === "cliente" ? "Especial para ti" : "Para todos"; ?>
                    </span>

                    <b><?= $porcentaje; ?>% ahorro</b>
                </div>

                <h3><?= htmlspecialchars($promo["nombre"]); ?></h3>

                <p class="cliente-promo-desc">
                    <?= htmlspecialchars($promo["descripcion"]); ?>
                </p>

                <div class="cliente-promo-games">
                    <?php if ($juegosPromo && mysqli_num_rows($juegosPromo) > 0) { ?>
                        <?php while ($juego = mysqli_fetch_assoc($juegosPromo)) { ?>
                            <div class="cliente-promo-game">
                                <img src="<?= htmlspecialchars($juego["imagen_principal"]); ?>" alt="<?= htmlspecialchars($juego["nombre"]); ?>">
                                <div>
                                    <strong><?= htmlspecialchars($juego["nombre"]); ?></strong>
                                    <small><?= htmlspecialchars($juego["nombre_categoria"]); ?></small>
                                </div>
                            </div>
                        <?php } ?>
                    <?php } ?>
                </div>

                <div class="cliente-promo-price">
                    <div>
                        <span>Precio normal</span>
                        <del>Bs. <?= number_format($precioNormal, 2); ?></del>
                    </div>

                    <div>
                        <span>Ahora</span>
                        <strong>Bs. <?= number_format($precioPromo, 2); ?></strong>
                    </div>
                </div>

                <div class="cliente-promo-footer">
                    <small>
                        <i class="bi bi-calendar-check"></i>
                        Válido hasta <?= date("d/m/Y H:i", strtotime($promo["fecha_fin"])); ?>
                    </small>

                    <button 
                        type="button" 
                        class="btn-aceptar-promocion"
                        data-id="<?= $idPromo; ?>"
                    >
                        <i class="bi bi-gift"></i>
                        Aceptar promoción
                    </button>
                </div>
            </article>
        <?php } ?>
    </div>
</section>