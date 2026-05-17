<div class="row justify-content-center py-5 mt-5">
    <div class="col-md-5">
        <div class="card shadow border-0 rounded-4 p-4 login-card">
            <div class="card-body text-center">
                <div class="mb-4">
                    <i class="fa-solid fa-user-plus fa-4x text-info"></i>
                </div>
                <h3 class="fw-bold mb-4">Crea tu Cuenta</h3>

                <form action="<?= APP_URL ?>/register" method="POST" class="text-start">
                    <?php if(!empty($error)): ?>
                        <div class="alert alert-danger p-2 text-center small"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    
                    <div class="row g-2 mb-3">
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Nombre *</label>
                            <input type="text" name="first_name" class="form-control bg-dark text-white border-secondary" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-white-50 small">Apellidos</label>
                            <input type="text" name="last_name" class="form-control bg-dark text-white border-secondary">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Correo Electrónico *</label>
                        <input type="email" name="email" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-white-50 small">Contraseña *</label>
                        <input type="password" name="password" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <button type="submit" class="btn btn-info w-100 rounded-pill fw-bold">Registrarse</button>
                    
                    <div class="text-center mt-4">
                        <small class="text-white-50">¿Ya tienes cuenta? <a href="<?= APP_URL ?>/login" class="text-info text-decoration-none fw-bold">Inicia Sesión</a></small>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
