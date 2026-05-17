<div class="container py-5" style="margin-top: 80px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fa-solid fa-lock text-info me-2"></i>Panel de Administración</h2>
    </div>

    <?php if(isset($_GET['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show bg-glass text-success border-success" role="alert">
        <strong>¡Éxito!</strong> La operación se realizó correctamente.
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Formulario -->
        <div class="col-lg-4">
            <div class="card bg-glass border-0 shadow rounded-4 p-4 sticky-top" style="top: 100px;">
                <h4 class="mb-4 text-white fw-bold">Agregar Producto</h4>
                <form action="<?= APP_URL ?>/admin/product/store" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label text-white-50">Nombre</label>
                        <input type="text" name="name" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-white-50">Categoría</label>
                        <select name="category_id" class="form-select bg-dark text-white border-secondary" required>
                            <?php foreach($categories as $c): ?>
                                <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label text-white-50">Precio (MXN)</label>
                            <input type="number" step="0.01" name="price" class="form-control bg-dark text-white border-secondary" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label text-white-50">Stock</label>
                            <input type="number" name="stock" class="form-control bg-dark text-white border-secondary" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-white-50">Imagen</label>
                        <input type="file" name="image" class="form-control bg-dark text-white border-secondary" accept="image/*" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-white-50">Descripción</label>
                        <textarea name="description" class="form-control bg-dark text-white border-secondary" rows="2"></textarea>
                    </div>
                    <div class="mb-4 form-check form-switch fs-6">
                        <input class="form-check-input" type="checkbox" role="switch" id="featuredSwitch" name="featured_as_new" value="1" checked>
                        <label class="form-check-label text-white ms-2" for="featuredSwitch">Marcar como "Nuevo"</label>
                    </div>
                    <button type="submit" class="btn btn-info w-100 rounded-pill fw-bold"><i class="fa-solid fa-save me-2"></i>Guardar</button>
                </form>
            </div>
        </div>

        <!-- Tabla -->
        <div class="col-lg-8">
            <div class="card bg-glass border-0 shadow rounded-4 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                    <h4 class="m-0 text-white fw-bold">Inventario Actual</h4>
                    <div style="min-width: 200px; flex: 1; max-width: 300px;">
                        <input type="text" id="inventorySearch" class="form-control bg-dark text-white border-secondary rounded-pill" placeholder="Buscar por producto o categoría...">
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-dark table-hover align-middle border-secondary text-white-50" id="inventoryTable">
                        <thead>
                            <tr class="text-white">
                                <th>Imagen</th>
                                <th>Producto</th>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Stock</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($products ?? [] as $p): ?>
                            <tr>
                                <td>
                                    <?php if($p['image_url']): ?>
                                        <img src="<?= htmlspecialchars($p['image_url']) ?>" alt="img" width="50" height="50" class="rounded object-fit-cover">
                                    <?php else: ?>
                                        <div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="width:50px; height:50px;"><i class="fa-solid fa-image text-white-50"></i></div>
                                    <?php endif; ?>
                                </td>
                                <td class="text-white fw-medium">
                                    <?= htmlspecialchars($p['name']) ?>
                                    <?php if($p['featured_as_new']): ?><span class="badge bg-danger ms-1">Nuevo</span><?php endif; ?>
                                </td>
                                <td><?= htmlspecialchars($p['category_name']) ?></td>
                                <td>$<?= number_format($p['price'], 2) ?></td>
                                <td>
                                    <?php if($p['stock'] <= 0): ?>
                                        <span class="badge bg-danger">Agotado</span>
                                    <?php elseif($p['stock'] <= 5): ?>
                                        <span class="badge bg-warning text-dark"><?= $p['stock'] ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-success"><?= $p['stock'] ?></span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="<?= APP_URL ?>/admin/product/edit?id=<?= $p['id'] ?>" class="btn btn-sm btn-outline-info rounded-pill"><i class="fa-solid fa-pen"></i> Editar</a>
                                        <button type="button" class="btn btn-sm btn-outline-danger rounded-pill btn-delete" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?= $p['id'] ?>">
                                            <i class="fa-solid fa-trash"></i> Eliminar
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if(empty($products)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-4">No hay productos registrados.</td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('inventorySearch');
    if(searchInput) {
        searchInput.addEventListener('keyup', function() {
            const filter = this.value.toLowerCase();
            const rows = document.querySelectorAll('#inventoryTable tbody tr');
            
            rows.forEach(row => {
                // Ignore the "no products" row if it exists
                if(row.cells.length === 1) return;
                
                const productName = row.cells[1] ? row.cells[1].textContent.toLowerCase() : '';
                const categoryName = row.cells[2] ? row.cells[2].textContent.toLowerCase() : '';
                
                if(productName.includes(filter) || categoryName.includes(filter)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
    }
});

    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            document.getElementById('confirmDeleteBtn').href = '<?= APP_URL ?>/admin/product/delete?id=' + id;
        });
    });
});
</script>

<!-- Modal Eliminar Producto -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content bg-dark border-danger shadow-lg">
            <div class="modal-header border-secondary">
                <h5 class="modal-title text-white"><i class="fa-solid fa-triangle-exclamation text-danger me-2"></i>Eliminar Producto</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-white-50">
                <p>¿Estás seguro de eliminar este producto?</p>
                <p class="mb-0 small text-danger">Esta acción ocultará el producto del catálogo y no se podrá deshacer.</p>
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-outline-light rounded-pill" data-bs-dismiss="modal">Cancelar</button>
                <a href="#" id="confirmDeleteBtn" class="btn btn-danger rounded-pill fw-bold"><i class="fa-solid fa-trash me-2"></i>Sí, Eliminar</a>
            </div>
        </div>
    </div>
</div>
