<div class="container py-5" style="margin-top: 80px;">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card bg-glass border-0 shadow rounded-4 p-5 text-center mb-4">
                <i class="fa-solid fa-circle-check fa-5x text-success mb-4"></i>
                <h2 class="fw-bold text-white mb-2">¡Pedido Confirmado!</h2>
                <p class="text-white-50 fs-5 mb-4">Tu número de pedido es: <strong class="text-info">#<?= str_pad($order['id'], 5, '0', STR_PAD_LEFT) ?></strong></p>
                
                <div class="alert bg-dark border-info text-start p-4 rounded-4 mb-4">
                    <h5 class="text-info fw-bold mb-3"><i class="fa-solid fa-building-columns me-2"></i>Instrucciones de Pago</h5>
                    <p class="text-light mb-2">Para que tu pedido sea enviado, por favor realiza una transferencia bancaria a la siguiente cuenta por la cantidad de <strong class="fs-5">$<?= number_format($order['total'], 2) ?> MXN</strong>.</p>
                    <div class="bg-darker p-3 rounded mt-3">
                        <p class="mb-1"><span class="text-white-50">Banco:</span> BBVA Bancomer</p>
                        <p class="mb-1"><span class="text-white-50">Titular:</span> Naturalitos Acuario</p>
                        <p class="mb-1"><span class="text-white-50">CLABE:</span> <strong class="text-white fs-5 tracking-wider">0123 4567 8901 2345 67</strong></p>
                    </div>
                </div>

                <?php 
                // Create WhatsApp Message Link
                $waPhone = "529931501716";
                $waText = "Hola Naturalitos! Acabo de hacer el pedido #" . $order['id'] . " por $" . number_format($order['total'], 2) . " MXN. Aquí está mi comprobante de transferencia.";
                $waUrl = "https://wa.me/" . $waPhone . "?text=" . urlencode($waText);
                ?>

                <h5 class="text-white mb-3">Siguientes Pasos:</h5>
                <p class="text-white-50 mb-4">Te hemos enviado un correo con los detalles (Simulación). Una vez hecha la transferencia, envíanos el comprobante por WhatsApp.</p>
                
                <a href="<?= $waUrl ?>" target="_blank" class="btn btn-lg rounded-pill fw-bold text-white shadow" style="background-color: #25D366; border:none;">
                    <i class="fa-brands fa-whatsapp fs-4 me-2 align-middle"></i> Enviar Comprobante
                </a>
                <a href="<?= APP_URL ?>/" class="btn btn-outline-light btn-lg rounded-pill fw-bold mt-3 mt-md-0 ms-md-2">
                    Volver a la Tienda
                </a>
            </div>

            <!-- Resumen Oculto (Opcional) -->
            <div class="card bg-glass border-0 shadow rounded-4 p-4 text-start">
                <h5 class="text-info mb-3">Resumen del Pedido</h5>
                <ul class="list-group list-group-flush bg-transparent">
                    <?php foreach($order['items'] as $item): ?>
                        <li class="list-group-item bg-transparent text-white border-secondary px-0 d-flex justify-content-between">
                            <span><?= htmlspecialchars($item['product_name']) ?> <span class="badge bg-secondary ms-1">x<?= $item['quantity'] ?></span></span>
                            <span>$<?= number_format($item['price'] * $item['quantity'], 2) ?> MXN</span>
                        </li>
                    <?php endforeach; ?>
                    <li class="list-group-item bg-transparent text-white border-secondary px-0 d-flex justify-content-between fw-bold fs-5 pt-3">
                        <span>Total</span>
                        <span class="text-info">$<?= number_format($order['total'], 2) ?> MXN</span>
                    </li>
                </ul>
                <div class="mt-4 border-top border-secondary pt-3">
                    <h6 class="text-white-50 mb-1">Método de Entrega:</h6>
                    <?php if($order['address_line']): ?>
                        <p class="text-light mb-0"><?= htmlspecialchars($order['address_line']) ?></p>
                    <?php else: ?>
                        <p class="text-info fw-bold mb-0"><i class="fa-solid fa-store me-2"></i>Recoger en Tienda <br><small class="text-white-50 fw-normal">C. Matilde Pérez Frías 309, Jose Maria Pino Suarez</small></p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
