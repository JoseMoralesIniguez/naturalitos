<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Naturalitos - Acuario Premium</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="<?= APP_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="bg-dark text-light">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-glass fixed-top shadow-sm py-3 transition-all" id="mainNav">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4 d-flex align-items-center" href="<?= APP_URL ?>">
                <i class="fa-solid fa-fish-fins text-info me-2 fs-3"></i>
                <span class="tracking-wide">NATURALITOS</span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link fw-medium" href="<?= APP_URL ?>#inicio">Inicio</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium" href="<?= APP_URL ?>#nuevos">Nuevas Llegadas</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium" href="<?= APP_URL ?>#peces">Peces</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium" href="<?= APP_URL ?>#plantas">Plantas</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium" href="<?= APP_URL ?>#accesorios">Accesorios</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium" href="<?= APP_URL ?>#peceras">Peceras</a></li>
                </ul>
                <div class="d-flex align-items-center mt-3 mt-lg-0">
                    <?php if (isset($_SESSION['user'])): ?>
                        <?php if($_SESSION['user']['role'] === 'admin'): ?>
                        <a href="<?= APP_URL ?>/admin/orders" class="position-relative me-4 text-light text-decoration-none" title="Notificaciones">
                            <i class="fa-solid fa-bell fs-5"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger fw-bold d-none" id="notifCount" style="font-size: 0.70rem;">0</span>
                        </a>
                        <?php else: ?>
                        <a href="<?= APP_URL ?>/checkout" class="position-relative me-4 text-light text-decoration-none cart-icon">
                            <i class="fa-solid fa-cart-shopping fs-5"></i>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-info text-dark fw-bold" id="cartCount">
                                0
                            </span>
                        </a>
                        <?php endif; ?>
                        <div class="dropdown">
                            <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                                <?php if (!empty($_SESSION['user']['picture'])): ?>
                                    <img src="<?= htmlspecialchars($_SESSION['user']['picture']) ?>" alt="Profile" class="rounded-circle me-2 border border-info" width="35" height="35" style="object-fit:cover;">
                                <?php else: ?>
                                    <i class="fa-solid fa-circle-user fs-3 me-2 text-info"></i>
                                <?php endif; ?>
                                <span class="d-none d-md-inline fw-medium"><?= htmlspecialchars($_SESSION['user']['first_name']) ?></span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end shadow border-secondary">
                                <?php if(isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin'): ?>
                                <li><h6 class="dropdown-header text-info">Administración</h6></li>
                                <li><a class="dropdown-item fw-bold" href="<?= APP_URL ?>/admin"><i class="fa-solid fa-boxes-stacked me-2"></i>Inventario</a></li>
                                <li><a class="dropdown-item fw-bold" href="<?= APP_URL ?>/admin/orders"><i class="fa-solid fa-chart-line me-2"></i>Ventas y Pedidos</a></li>
                                <li><hr class="dropdown-divider border-secondary"></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item" href="<?= APP_URL ?>/logout"><i class="fa-solid fa-right-from-bracket me-2 text-danger"></i>Cerrar Sesión</a></li>
                            </ul>
                        </div>
                    <?php else: ?>
                        <a href="<?= APP_URL ?>/login" class="btn btn-outline-info rounded-pill px-4 fw-bold">Iniciar Sesión</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <main class="flex-grow-1" id="inicio">
        <?= $content ?? '' ?>
    </main>

    <!-- Footer -->
    <footer class="footer mt-auto py-5 bg-darker text-white-50 border-top border-secondary">
        <div class="container">
            <div class="row text-center text-md-start">
                <div class="col-md-6 mb-4 mb-md-0">
                    <h4 class="text-white mb-3 fw-bold"><i class="fa-solid fa-fish-fins text-info me-2"></i>Naturalitos</h4>
                    <p class="mb-4">Especialistas en peces de agua dulce y acuariofilia profesional.</p>
                    <div class="d-flex justify-content-center justify-content-md-start gap-3">
                        <a href="#" class="text-white-50 text-decoration-none fs-4 hover-info"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#" class="text-white-50 text-decoration-none fs-4 hover-info"><i class="fa-brands fa-facebook"></i></a>
                        <a href="#" class="text-white-50 text-decoration-none fs-4 hover-info"><i class="fa-brands fa-tiktok"></i></a>
                    </div>
                </div>
                <div class="col-md-6">
                    <h5 class="text-white fw-bold mb-3">Contacto y Ubicación</h5>
                    <p class="mb-2"><i class="fa-solid fa-location-dot text-info me-2"></i> C. Matilde Pérez Frías 309, Jose Maria Pino Suarez, 86029 Villahermosa, Tab.</p>
                    <p class="mb-0"><i class="fa-solid fa-phone text-info me-2"></i> 993 150 1716</p>
                </div>
            </div>
            <div class="text-center mt-5 pt-4 border-top border-secondary">
                <small>&copy; <?= date('Y') ?> Naturalitos. Todos los derechos reservados.</small>
            </div>
        </div>
    </footer>

    <!-- Global Custom Alert (Toast) -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3 z-3" style="z-index: 9999 !important;">
        <div id="globalToast" class="toast bg-glass border-info shadow-lg" role="alert" aria-live="assertive" aria-atomic="true" data-bs-delay="4000">
            <div class="toast-header bg-transparent text-light border-bottom border-secondary">
                <span id="toastIcon" class="me-2 fs-5"></span>
                <strong class="me-auto" id="toastTitle">Aviso</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
            <div class="toast-body text-white fs-6">
                <span id="toastMsg"></span>
            </div>
        </div>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Google Sign-In SDK -->
    <script src="https://accounts.google.com/gsi/client" async defer></script>
    <!-- Facebook SDK -->
    <script async defer crossorigin="anonymous" src="https://connect.facebook.net/es_ES/sdk.js"></script>
    
    <!-- App Config JS -->
    <script>
        const APP_URL = '<?= APP_URL ?>';
        const GOOGLE_CLIENT_ID = '<?= GOOGLE_CLIENT_ID ?>';
        const FACEBOOK_APP_ID = '<?= FACEBOOK_APP_ID ?>';
        const IS_LOGGED_IN = <?= isset($_SESSION['user']) ? 'true' : 'false' ?>;
    </script>
    <!-- Custom JS -->
    <script src="<?= APP_URL ?>/assets/js/main.js"></script>

    <?php if(isset($_SESSION['user']['role']) && $_SESSION['user']['role'] === 'admin'): ?>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        let notifiedIds = [];

        // Request Notification Permission
        if (("Notification" in window) && Notification.permission !== "granted" && Notification.permission !== "denied") {
            Notification.requestPermission();
        }

        // Poll for new orders every 10 seconds
        setInterval(function() {
            fetch(APP_URL + '/admin/api/notifications')
            .then(res => res.json())
            .then(data => {
                if(data.success) {
                    const countEl = document.getElementById('notifCount');
                    if (data.notifications.length > 0) {
                        countEl.innerText = data.notifications.length;
                        countEl.classList.remove('d-none');
                        
                        data.notifications.forEach(n => {
                            if (!notifiedIds.includes(n.id)) {
                                notifiedIds.push(n.id);
                                if (Notification.permission === "granted") {
                                    new Notification("🛍️ Nuevo Pedido en Naturalitos", {
                                        body: n.message,
                                        icon: APP_URL + '/assets/img/fish.png' // Ensure this exists or fallback to default
                                    });
                                } else {
                                    showCustomAlert("Nuevo Pedido: " + n.message, "success");
                                }
                            }
                        });
                    } else {
                        countEl.classList.add('d-none');
                    }
                }
            })
            .catch(err => console.error("Error polling notifications:", err));
        }, 10000);
    });
    </script>
    <?php endif; ?>
</body>
</html>
