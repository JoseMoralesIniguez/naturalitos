<div class="container py-5" style="margin-top: 80px;">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold"><i class="fa-solid fa-pen-to-square text-info me-2"></i>Editar Producto</h2>
        <a href="<?= APP_URL ?>/admin" class="btn btn-outline-light rounded-pill"><i class="fa-solid fa-arrow-left me-2"></i>Volver al Panel</a>
    </div>

    <div class="card bg-glass border-0 shadow rounded-4 p-4 mx-auto" style="max-width: 800px;">
        <form action="<?= APP_URL ?>/admin/product/update" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $product['id'] ?>">
            
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label text-white-50">Nombre del Producto</label>
                    <input type="text" name="name" class="form-control bg-dark text-white border-secondary" value="<?= htmlspecialchars($product['name']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-white-50">Categoría</label>
                    <select name="category_id" class="form-select bg-dark text-white border-secondary" required>
                        <?php foreach($categories as $c): ?>
                            <option value="<?= $c['id'] ?>" <?= $c['id'] == $product['category_id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-white-50">Precio (MXN)</label>
                    <input type="number" step="0.01" name="price" class="form-control bg-dark text-white border-secondary" value="<?= $product['price'] ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-white-50">Existencia (Stock)</label>
                    <input type="number" name="stock" class="form-control bg-dark text-white border-secondary" value="<?= $product['stock'] ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-white-50">Cambiar Imagen (Opcional)</label>
                    <input type="file" name="image" class="form-control bg-dark text-white border-secondary" accept="image/*">
                </div>
                <div class="col-12">
                    <label class="form-label text-white-50">Descripción Corta</label>
                    <textarea name="description" class="form-control bg-dark text-white border-secondary" rows="3"><?= htmlspecialchars($product['description']) ?></textarea>
                </div>
                
                <?php if($product['image_url']): ?>
                <div class="col-12 mt-3">
                    <label class="form-label text-white-50">Imagen Actual:</label><br>
                    <img src="<?= htmlspecialchars($product['image_url']) ?>" alt="Current" width="150" class="rounded border border-secondary">
                </div>
                <?php endif; ?>

                <div class="col-12 mt-4">
                    <div class="form-check form-switch fs-5 p-3 rounded bg-darker border border-secondary">
                        <input class="form-check-input ms-0 me-3" type="checkbox" role="switch" id="featuredSwitch" name="featured_as_new" value="1" <?= $product['featured_as_new'] ? 'checked' : '' ?>>
                        <label class="form-check-label text-white" for="featuredSwitch">
                            Marcar como "Nueva Llegada" 
                            <small class="d-block text-info fs-6 mt-1">Aparecerá en la sección de nuevos por 7 días a partir de la fecha de creación.</small>
                        </label>
                    </div>
                </div>
                <div class="col-12 mt-4 text-end">
                    <button type="submit" class="btn btn-info px-5 rounded-pill fw-bold"><i class="fa-solid fa-save me-2"></i>Actualizar Producto</button>
                </div>
            </div>
        </form>
    </div>
</div>
