<div class="row justify-content-center py-5 mt-5">
    <div class="col-md-5">
        <div class="card shadow border-0 rounded-4 p-4 login-card">
            <div class="card-body text-center">
                <div class="mb-4">
                    <i class="fa-solid fa-circle-user fa-4x text-info"></i>
                </div>
                <h3 class="fw-bold mb-4">Iniciar Sesión</h3>

                <div class="d-grid gap-3 mb-4">
                    <!-- Google Login Button -->
                    <button class="btn btn-light btn-lg d-flex align-items-center justify-content-center position-relative fw-bold text-dark" id="googleLoginBtn">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" alt="Google" width="20" class="position-absolute start-0 ms-3">
                        Continuar con Google
                    </button>
                    <!-- Facebook Login Button (Oculto) -->
                    <button class="btn btn-primary btn-lg d-none align-items-center justify-content-center position-relative text-white" id="facebookLoginBtn" style="background-color: #1877F2; border-color: #1877F2;">
                        <i class="fa-brands fa-facebook-f position-absolute start-0 ms-3"></i>
                        Continuar con Facebook
                    </button>
                </div>

                <div class="d-flex align-items-center mb-4">
                    <hr class="flex-grow-1 border-secondary">
                    <span class="mx-3 text-white-50">o ingresa con tu correo</span>
                    <hr class="flex-grow-1 border-secondary">
                </div>

                <form action="<?= APP_URL ?>/login" method="POST" class="text-start">
                    <?php if(!empty($error)): ?>
                        <div class="alert alert-danger p-2 text-center small"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label class="form-label text-white-50 small">Correo Electrónico</label>
                        <input type="email" name="email" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label text-white-50 small">Contraseña</label>
                        <input type="password" name="password" class="form-control bg-dark text-white border-secondary" required>
                    </div>
                    <button type="submit" class="btn btn-info w-100 rounded-pill fw-bold">Ingresar</button>
                    
                    <div class="text-center mt-4">
                        <small class="text-white-50">¿No tienes cuenta? <a href="<?= APP_URL ?>/register" class="text-info text-decoration-none fw-bold">Regístrate</a></small>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>
