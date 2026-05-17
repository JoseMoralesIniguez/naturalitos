<?php
if (!function_exists('renderProductCard')) {
    function renderProductCard($p) {
        $isAdmin = isset($_SESSION['user']) && $_SESSION['user']['role'] === 'admin';
        if ($p['stock'] <= 0 && !$isAdmin) return;

        $img = !empty($p['image_url']) ? htmlspecialchars($p['image_url']) : 'https://images.unsplash.com/photo-1522069169874-c58ec4b76be5?auto=format&fit=crop&w=800&q=80';
        ?>
        <div class="col-md-4 col-sm-6 mb-4">
            <div class="card product-card bg-glass border-0 h-100 rounded-4 overflow-hidden">
                <div class="position-relative overflow-hidden img-container">
                    <img src="<?= $img ?>" class="card-img-top product-img" alt="<?= htmlspecialchars($p['name']) ?>">
                    
                    <?php if($p['stock'] <= 0 && $isAdmin): ?>
                    <div class="position-absolute top-0 start-0 p-3 z-2">
                        <span class="badge bg-dark border border-danger text-danger rounded-pill px-3 py-2 shadow"><i class="fa-solid fa-triangle-exclamation me-1"></i> Sin Inventario</span>
                    </div>
                    <?php endif; ?>

                    <?php if($p['featured_as_new'] && (strtotime($p['created_at']) >= strtotime('-7 days'))): ?>
                    <div class="position-absolute top-0 end-0 p-3 z-2">
                        <span class="badge bg-danger rounded-pill px-3 py-2 shadow">Nuevo</span>
                    </div>
                    <?php endif; ?>
                </div>
                <div class="card-body p-4 text-center d-flex flex-column">
                    <h5 class="card-title fw-bold mb-1 text-white"><?= htmlspecialchars($p['name']) ?></h5>
                    <p class="text-white-50 small mb-2"><?= htmlspecialchars(ucfirst($p['category_name'] ?? '')) ?></p>
                    <p class="small text-light mb-3" style="font-size: 0.85rem;"><?= htmlspecialchars($p['description'] ?? '') ?></p>
                    <h4 class="text-info fw-bold mb-4 mt-auto">$<?= number_format($p['price'], 2) ?> MXN</h4>
                    <?php if(!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin'): ?>
                    <button class="btn btn-outline-info w-100 rounded-pill fw-bold add-to-cart" data-id="<?= $p['id'] ?>" data-name="<?= htmlspecialchars($p['name']) ?>" data-price="<?= $p['price'] ?>">
                        <i class="fa-solid fa-cart-plus me-2"></i>Añadir al Carrito
                    </button>
                    <?php else: ?>
                    <a href="<?= APP_URL ?>/admin/product/edit?id=<?= $p['id'] ?>" class="btn btn-outline-warning w-100 rounded-pill fw-bold">
                        <i class="fa-solid fa-pen me-2"></i>Editar Producto
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php
    }
}
?>

<!-- Hero Section -->
<section class="hero-section position-relative d-flex align-items-center" style="min-height: 100vh; background: url('<?= APP_URL ?>/assets/img/hero.png') no-repeat center center/cover;">
    <div class="position-absolute top-0 start-0 w-100 h-100 hero-overlay"></div>
    <div class="container position-relative z-1 pt-5 mt-5">
        <div class="row">
            <div class="col-lg-7 text-center text-lg-start">
                <span class="badge bg-info text-dark px-3 py-2 rounded-pill mb-3 fw-bold text-uppercase tracking-wider">Acuario Premium</span>
                <h1 class="display-3 fw-bolder text-white mb-4 hero-title">Tu paraíso <span class="text-info">subacuático</span> comienza aquí</h1>
                <p class="lead text-light mb-5 fs-4 fw-light">Descubre la colección más exclusiva de peces de agua dulce, plantas vibrantes y equipos profesionales para darle vida a tu ecosistema en casa.</p>
                <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                    <a href="#nuevos" class="btn btn-info btn-lg rounded-pill px-5 fw-bold shadow-info btn-hover-scale">Explorar Tienda</a>
                    <?php if (!$user): ?>
                        <a href="<?= APP_URL ?>/login" class="btn btn-outline-light btn-lg rounded-pill px-4 btn-hover-scale">
                            Iniciar Sesión <i class="fa-solid fa-arrow-right ms-2"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categorias y Productos -->
<section class="py-5 bg-dark">
    <div class="container py-4">
        
        <!-- Nuevas Llegadas -->
        <?php if(!empty($nuevos)): ?>
        <div class="d-flex justify-content-between align-items-end mb-4 border-bottom border-secondary pb-3" id="nuevos">
            <div>
                <h2 class="fw-bold fs-1 m-0">Nuevas Llegadas <span class="badge bg-danger fs-6 ms-2 align-middle">Hot</span></h2>
                <p class="text-info m-0 fs-5">Lo más reciente de la semana</p>
            </div>
        </div>
        <div class="row g-4 mb-5">
            <?php foreach($nuevos as $p) renderProductCard($p); ?>
        </div>
        <?php endif; ?>

        <!-- Peces -->
        <?php if(!empty($peces)): ?>
        <div class="d-flex justify-content-between align-items-end mb-4 border-bottom border-secondary pb-3" id="peces">
            <div>
                <h2 class="fw-bold fs-2 m-0"><i class="fa-solid fa-fish text-info me-2"></i>Peces de Agua Dulce</h2>
            </div>
        </div>
        <div class="row g-4 mb-5">
            <?php foreach($peces as $p) renderProductCard($p); ?>
        </div>
        <?php endif; ?>

        <!-- Plantas -->
        <?php if(!empty($plantas)): ?>
        <div class="d-flex justify-content-between align-items-end mb-4 border-bottom border-secondary pb-3" id="plantas">
            <div>
                <h2 class="fw-bold fs-2 m-0"><i class="fa-solid fa-leaf text-info me-2"></i>Plantas Acuáticas</h2>
            </div>
        </div>
        <div class="row g-4 mb-5">
            <?php foreach($plantas as $p) renderProductCard($p); ?>
        </div>
        <?php endif; ?>

        <!-- Peceras -->
        <?php if(!empty($peceras)): ?>
        <div class="d-flex justify-content-between align-items-end mb-4 border-bottom border-secondary pb-3" id="peceras">
            <div>
                <h2 class="fw-bold fs-2 m-0"><i class="fa-solid fa-cube text-info me-2"></i>Peceras</h2>
            </div>
        </div>
        <div class="row g-4 mb-5">
            <?php foreach($peceras as $p) renderProductCard($p); ?>
        </div>
        <?php endif; ?>

        <!-- Accesorios -->
        <?php if(!empty($accesorios)): ?>
        <div class="d-flex justify-content-between align-items-end mb-4 border-bottom border-secondary pb-3" id="accesorios">
            <div>
                <h2 class="fw-bold fs-2 m-0"><i class="fa-solid fa-filter text-info me-2"></i>Accesorios</h2>
            </div>
        </div>
        <div class="row g-4 mb-5">
            <?php foreach($accesorios as $p) renderProductCard($p); ?>
        </div>
        <?php endif; ?>

        <?php if(empty($nuevos) && empty($peces) && empty($plantas) && empty($peceras) && empty($accesorios)): ?>
            <div class="text-center py-5">
                <i class="fa-solid fa-box-open fa-4x text-secondary mb-3"></i>
                <h4 class="text-white-50">Aún no hay productos en la tienda.</h4>
            </div>
        <?php endif; ?>

    </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-darker border-top border-secondary">
    <div class="container py-4">
        <div class="row text-center g-4">
            <div class="col-md-4">
                <div class="p-3">
                    <i class="fa-solid fa-truck-fast fs-1 text-info mb-3"></i>
                    <h5 class="fw-bold">Envío Seguro</h5>
                    <p class="text-white-50">Empaquetado profesional para que tus peces lleguen sanos y salvos.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3">
                    <i class="fa-solid fa-leaf fs-1 text-info mb-3"></i>
                    <h5 class="fw-bold">Calidad Premium</h5>
                    <p class="text-white-50">Plantas cultivadas en laboratorios para evitar plagas y algas.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="p-3">
                    <i class="fa-solid fa-headset fs-1 text-info mb-3"></i>
                    <h5 class="fw-bold">Asesoría Experta</h5>
                    <p class="text-white-50">Te guiamos en el ciclado y mantenimiento de tu acuario.</p>
                </div>
            </div>
        </div>
    </div>
</section>

    </div>
</section>
