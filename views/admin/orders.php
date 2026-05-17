<div class="container py-5" style="margin-top: 80px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fa-solid fa-chart-line text-info me-2"></i>Ventas y Pedidos</h2>
        <div>
            <a href="<?= APP_URL ?>/admin" class="btn btn-outline-light rounded-pill"><i class="fa-solid fa-boxes-stacked me-2"></i>Ir a Inventario</a>
        </div>
    </div>

    <!-- Filtro de Fechas -->
    <div class="card bg-glass border-0 shadow rounded-4 p-4 mb-4">
        <form action="<?= APP_URL ?>/admin/orders" method="GET" class="row align-items-end g-3">
            <div class="col-md-4">
                <label class="form-label text-white-50">Fecha de Inicio</label>
                <input type="date" name="start" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($start_date) ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label text-white-50">Fecha de Fin</label>
                <input type="date" name="end" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($end_date) ?>" required>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-info w-100 fw-bold rounded-pill"><i class="fa-solid fa-filter me-2"></i>Filtrar Historial</button>
            </div>
        </form>
    </div>

    <!-- Resumen -->
    <div class="row mb-4 g-3">
        <div class="col-md-3 col-6">
            <div class="card bg-darker border-success rounded-4 p-3 text-center h-100 shadow">
                <h6 class="text-success mb-2"><i class="fa-solid fa-check-double me-1"></i>Ingreso Pagado</h6>
                <h4 class="text-success fw-bold m-0">$<?= number_format($total_completed_amount, 2) ?></h4>
                <small class="text-white-50"><?= $count_completed ?> Pedidos Completados</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card bg-darker border-warning rounded-4 p-3 text-center h-100 shadow">
                <h6 class="text-warning mb-2"><i class="fa-solid fa-clock me-1"></i>Por Cobrar</h6>
                <h4 class="text-warning fw-bold m-0">$<?= number_format($total_pending_amount, 2) ?></h4>
                <small class="text-white-50"><?= $count_pending ?> Pedidos Pendientes</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card bg-darker border-info rounded-4 p-3 text-center h-100 shadow">
                <h6 class="text-info mb-2"><i class="fa-solid fa-sack-dollar me-1"></i>Ingreso Total</h6>
                <h4 class="text-info fw-bold m-0">$<?= number_format($total_sales, 2) ?></h4>
                <small class="text-white-50">Suma total del periodo</small>
            </div>
        </div>
        <div class="col-md-3 col-6">
            <div class="card bg-darker border-secondary rounded-4 p-3 text-center h-100 shadow">
                <h6 class="text-white-50 mb-2"><i class="fa-solid fa-boxes-stacked me-1"></i>Total Pedidos</h6>
                <h4 class="text-white fw-bold m-0"><?= count($orders) ?></h4>
                <small class="text-white-50">Registrados</small>
            </div>
        </div>
    </div>

    <!-- Tabla de Pedidos -->
    <div class="card bg-glass border-0 shadow rounded-4 p-4">
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle border-secondary text-white-50">
                <thead>
                    <tr class="text-white">
                        <th>Pedido #</th>
                        <th>Fecha</th>
                        <th>Cliente</th>
                        <th>Estado</th>
                        <th>Total (MXN)</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($orders as $o): ?>
                    <tr>
                        <td class="fw-bold text-info">#<?= str_pad($o['id'], 5, '0', STR_PAD_LEFT) ?></td>
                        <td><?= date('d M Y, h:i A', strtotime($o['created_at'])) ?></td>
                        <td>
                            <div class="text-white fw-medium"><?= htmlspecialchars($o['first_name']) ?></div>
                            <small><?= htmlspecialchars($o['email']) ?></small>
                        </td>
                        <td>
                            <?php if($o['status'] === 'pending'): ?>
                                <span class="badge bg-warning text-dark">Pendiente Pago</span>
                            <?php else: ?>
                                <span class="badge bg-success">Completado</span>
                            <?php endif; ?>
                        </td>
                        <td class="fw-bold text-white">$<?= number_format($o['total'], 2) ?></td>
                        <td>
                            <?php if($o['status'] === 'pending'): ?>
                            <button type="button" class="btn btn-sm btn-outline-success rounded-pill btn-pay" data-bs-toggle="modal" data-bs-target="#payModal" data-id="<?= $o['id'] ?>">
                                <i class="fa-solid fa-check me-1"></i> Marcar Pagado
                            </button>
                            <?php else: ?>
                                <span class="text-white-50 small"><i class="fa-solid fa-check-double text-success"></i> Pago Recibido</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if(empty($orders)): ?>
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="fa-solid fa-receipt fa-3x text-secondary mb-3 d-block"></i>
                            No hay pedidos en el rango de fechas seleccionado.
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Marcar Pagado -->
<div class="modal fade" id="payModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-info shadow-lg">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-white"><i class="fa-solid fa-money-bill-wave text-success me-2"></i>Confirmar Pago</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-white-50">
                <p>¿Confirmas que el cliente ya realizó el pago y que enviarás su pedido?</p>
                <p class="mb-0 small text-warning"><i class="fa-solid fa-triangle-exclamation me-1"></i> Esta acción actualizará el estado del pedido a Completado.</p>
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-outline-light rounded-pill" data-bs-dismiss="modal">Cancelar</button>
                <form action="<?= APP_URL ?>/admin/orders/status" method="POST" id="payForm">
                    <input type="hidden" name="id" id="payOrderId" value="">
                    <input type="hidden" name="status" value="completed">
                    <button type="submit" class="btn btn-success rounded-pill fw-bold"><i class="fa-solid fa-check me-2"></i>Sí, Marcar Pagado</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const payButtons = document.querySelectorAll('.btn-pay');
    payButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            document.getElementById('payOrderId').value = this.getAttribute('data-id');
        });
    });
});
</script>
