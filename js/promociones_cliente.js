// =========================================================
// PROMOCIONES CLIENTE - PAPATO GAMES
// =========================================================

document.addEventListener("DOMContentLoaded", () => {
    const zonaPromos = document.querySelector("#clientePromosZone");
    const cerrarPromos = document.querySelector("#cerrarPromosCliente");

    cerrarPromos?.addEventListener("click", () => {
        zonaPromos.style.display = "none";
    });

    document.querySelectorAll(".btn-aceptar-promocion").forEach((btn) => {
        btn.addEventListener("click", async () => {
            const idPromocion = btn.dataset.id;

            if (!idPromocion) {
                alert("Promoción inválida.");
                return;
            }

            try {
                btn.disabled = true;
                btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Aceptando...';

                const formData = new FormData();
                formData.append("id_promocion", idPromocion);

                const response = await fetch("aceptar_promocion.php", {
                    method: "POST",
                    body: formData
                });

                const data = await response.json();

                if (!data.ok) {
                    alert(data.mensaje || "No se pudo aceptar la promoción.");
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-gift"></i> Aceptar promoción';
                    return;
                }

                btn.innerHTML = '<i class="bi bi-check-circle"></i> Promoción aceptada';

                alert("Promoción aceptada. Se abrirá WhatsApp para coordinar la compra.");

                if (data.whatsapp) {
                    window.open(data.whatsapp, "_blank");
                }

                setTimeout(() => {
                    const card = btn.closest(".cliente-promo-card");
                    if (card) {
                        card.style.opacity = "0";
                        card.style.transform = "translateY(-10px)";
                        setTimeout(() => {
                            card.remove();

                            const quedan = document.querySelectorAll(".cliente-promo-card").length;
                            if (quedan === 0 && zonaPromos) {
                                zonaPromos.remove();
                            }
                        }, 280);
                    }
                }, 600);

            } catch (error) {
                console.error(error);
                alert("Ocurrió un error al aceptar la promoción.");

                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-gift"></i> Aceptar promoción';
            }
        });
    });
});