<div class="container py-5" style="margin-top: 80px;">
    <h2 class="fw-bold mb-4"><i class="fa-solid fa-bag-shopping text-info me-2"></i>Finalizar Compra</h2>

    <div class="row g-4">
        <!-- Lista de Productos en el Carrito (Manejado por JS) -->
        <div class="col-lg-7">
            <div class="card bg-glass border-0 shadow rounded-4 p-4 mb-4">
                <h4 class="mb-4 text-white fw-bold">Tus Productos</h4>
                <div id="checkoutCartItems">
                    <!-- JS will populate this -->
                </div>
                <div class="d-flex justify-content-between align-items-center mt-4 border-top border-secondary pt-3">
                    <h5 class="m-0 text-white-50">Total a Pagar:</h5>
                    <h3 class="m-0 text-info fw-bold" id="checkoutTotal">$0.00 MXN</h3>
                </div>
            </div>
        </div>

        <!-- Direcciones y Pago -->
        <div class="col-lg-5">
            <div class="card bg-glass border-0 shadow rounded-4 p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="m-0 text-white fw-bold">Método de Entrega</h4>
                    <button class="btn btn-sm btn-outline-info rounded-pill" data-bs-toggle="modal" data-bs-target="#addressModal"><i class="fa-solid fa-plus"></i> Nueva Dir.</button>
                </div>

                <div class="list-group list-group-flush bg-transparent mb-3">
                    <label class="list-group-item bg-dark border-info px-3 py-3 d-flex gap-3 align-items-start rounded-3 mb-2" style="cursor:pointer;">
                        <input class="form-check-input mt-1 address-radio" type="radio" name="address_id" value="pickup" checked>
                        <div>
                            <h6 class="fw-bold text-info mb-1"><i class="fa-solid fa-store me-2"></i>Recoger en Tienda</h6>
                            <p class="mb-1 small text-light">C. Matilde Pérez Frías 309, Jose Maria Pino Suarez, Villahermosa, Tab.</p>
                            <small class="text-success fw-bold">¡Gratis y más rápido!</small>
                        </div>
                    </label>
                </div>
                
                <?php if (!empty($addresses)): ?>
                    <h6 class="text-white-50 mt-3 mb-2">Tus Direcciones de Envío</h6>
                    <div class="list-group list-group-flush bg-transparent">
                        <?php foreach($addresses as $addr): ?>
                        <label class="list-group-item bg-transparent text-white border-secondary px-0 py-3 d-flex gap-3 align-items-start" style="cursor:pointer;">
                            <input class="form-check-input mt-1 address-radio" type="radio" name="address_id" value="<?= $addr['id'] ?>">
                            <div>
                                <h6 class="fw-bold text-light mb-1"><?= htmlspecialchars($addr['alias']) ?></h6>
                                <p class="mb-1 small text-light"><?= htmlspecialchars($addr['address_line']) ?></p>
                                <small class="text-white-50">Ref: <?= htmlspecialchars($addr['reference']) ?></small>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <button id="btnConfirmOrder" class="btn btn-info w-100 rounded-pill fw-bold btn-lg shadow-info">
                Confirmar y Ver Pago <i class="fa-solid fa-arrow-right ms-2"></i>
            </button>
        </div>
    </div>
</div>

<!-- Modal Nueva Dirección -->
<div class="modal fade" id="addressModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-secondary rounded-4">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-white">Agregar Dirección</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= APP_URL ?>/checkout/address" method="POST">
                <div class="modal-body text-start">
                    <div class="mb-3">
                        <label class="form-label text-white-50">Alias (Ej. Casa, Trabajo)</label>
                        <input type="text" name="alias" class="form-control bg-darker text-white border-secondary" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-white-50">Dirección Completa (Calle, Número, Colonia, C.P., Ciudad)</label>
                        <textarea name="address_line" class="form-control bg-darker text-white border-secondary" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-white-50">Referencias (Opcional)</label>
                        <input type="text" name="reference" class="form-control bg-darker text-white border-secondary">
                    </div>
                </div>
                <div class="modal-footer border-secondary">
                    <button type="button" class="btn btn-outline-light rounded-pill" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-info rounded-pill fw-bold">Guardar Dirección</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Load Cart from LocalStorage
    let savedCart = localStorage.getItem('naturalitos_cart');
    let cart = savedCart ? JSON.parse(savedCart) : [];
    const container = document.getElementById('checkoutCartItems');
    const totalEl = document.getElementById('checkoutTotal');
    const btnConfirm = document.getElementById('btnConfirmOrder');

    if (cart.length === 0) {
        container.innerHTML = '<p class="text-white-50">Tu carrito está vacío.</p>';
        if(btnConfirm) btnConfirm.disabled = true;
        return;
    }

    let html = '';
    let total = 0;
    
    // Group duplicates (if any) or just sum them
    let groupedCart = {};
    cart.forEach(item => {
        if(groupedCart[item.id]) {
            groupedCart[item.id].quantity++;
        } else {
            groupedCart[item.id] = { ...item, quantity: 1 };
        }
    });

    let finalCartArray = [];
    for(let id in groupedCart) {
        let item = groupedCart[id];
        let subtotal = item.price * item.quantity;
        total += subtotal;
        finalCartArray.push(item);

        html += `
            <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom border-secondary">
                <div>
                    <h6 class="mb-0 text-white fw-medium">${item.name} <span class="badge bg-secondary ms-2">x${item.quantity}</span></h6>
                    <small class="text-white-50">$${parseFloat(item.price).toFixed(2)} c/u</small>
                </div>
                <div class="text-info fw-bold">
                    $${subtotal.toFixed(2)} MXN
                </div>
            </div>
        `;
    }
    container.innerHTML = html;
    totalEl.innerText = '$' + total.toFixed(2) + ' MXN';

    if(btnConfirm) {
        btnConfirm.addEventListener('click', function() {
            let selectedAddr = document.querySelector('.address-radio:checked');
            if(!selectedAddr) {
                showCustomAlert("Por favor selecciona una dirección de envío.", "warning");
                return;
            }

            btnConfirm.disabled = true;
            btnConfirm.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Procesando...';

            fetch(APP_URL + '/checkout/process', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({
                    address_id: selectedAddr.value,
                    cart: finalCartArray
                })
            })
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    localStorage.removeItem('naturalitos_cart'); // Clear frontend cart
                    window.location.href = APP_URL + '/checkout/success?order_id=' + data.order_id;
                } else {
                    showCustomAlert(data.message || 'Error al procesar el pedido.', 'error');
                    btnConfirm.disabled = false;
                    btnConfirm.innerHTML = 'Confirmar y Ver Pago <i class="fa-solid fa-arrow-right ms-2"></i>';
                }
            })
            .catch(err => {
                console.error(err);
                showCustomAlert("Hubo un error de conexión.", "error");
                btnConfirm.disabled = false;
                btnConfirm.innerHTML = 'Confirmar y Ver Pago <i class="fa-solid fa-arrow-right ms-2"></i>';
            });
        });
    }
});
</script>
