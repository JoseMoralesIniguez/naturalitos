$(document).ready(function() {

    // Navbar Scroll Effect
    $(window).scroll(function() {
        if ($(this).scrollTop() > 50) {
            $('#mainNav').addClass('navbar-scrolled');
        } else {
            $('#mainNav').removeClass('navbar-scrolled');
        }
    });

    // Custom Alert Function
    window.showCustomAlert = function(msg, type = 'info') {
        const toastEl = document.getElementById('globalToast');
        if (!toastEl) return;
        
        let icon = '<i class="fa-solid fa-circle-info text-info"></i>';
        let borderClass = 'border-info';
        
        if (type === 'error') {
            icon = '<i class="fa-solid fa-circle-exclamation text-danger"></i>';
            borderClass = 'border-danger';
        } else if (type === 'success') {
            icon = '<i class="fa-solid fa-circle-check text-success"></i>';
            borderClass = 'border-success';
        } else if (type === 'warning') {
            icon = '<i class="fa-solid fa-triangle-exclamation text-warning"></i>';
            borderClass = 'border-warning';
        }

        toastEl.className = `toast bg-glass ${borderClass} shadow-lg text-white`;
        document.getElementById('toastIcon').innerHTML = icon;
        document.getElementById('toastMsg').innerHTML = msg;
        
        const toast = new bootstrap.Toast(toastEl);
        toast.show();
    };

    // ----------- CARRITO DE COMPRAS -----------
    let savedCart = localStorage.getItem('naturalitos_cart');
    let cart = savedCart ? JSON.parse(savedCart) : [];
    let cartCount = cart.length;

    if ($('#cartCount').length) {
        $('#cartCount').text(cartCount);
    }

    $('.add-to-cart').click(function(e) {
        e.preventDefault();
        
        if (!IS_LOGGED_IN) {
            showCustomAlert('Debes iniciar sesión para añadir productos al carrito.', 'warning');
            window.location.href = APP_URL + '/login';
            return;
        }

        const id = $(this).data('id');
        const name = $(this).data('name');
        const price = $(this).data('price');

        // Logic
        cart.push({ id, name, price });
        cartCount = cart.length;
        localStorage.setItem('naturalitos_cart', JSON.stringify(cart));
        
        // Update UI
        $('#cartCount').text(cartCount);
        
        // Show Toast
        showCustomAlert(`Has añadido <strong>${name}</strong> a tu carrito por $${price} MXN`, 'success');
    });


    // ----------- FACEBOOK LOGIN -----------
    window.fbAsyncInit = function() {
        FB.init({
            appId      : FACEBOOK_APP_ID,
            cookie     : true,
            xfbml      : true,
            version    : 'v18.0'
        });
    };

    $('#facebookLoginBtn').click(function(e) {
        e.preventDefault();
        FB.login(function(response) {
            if (response.authResponse) {
                FB.api('/me', {fields: 'id,name,email,picture.type(large)'}, function(userInfo) {
                    if (userInfo.email) {
                        sendAuthData(APP_URL + '/api/auth/facebook', userInfo);
                    } else {
                        showCustomAlert("Por favor, permite el acceso al correo electrónico para poder registrarte.", "error");
                    }
                });
            } else {
                console.log('User cancelled login or did not fully authorize.');
            }
        }, {scope: 'public_profile,email'});
    });

    // ----------- GOOGLE LOGIN -----------
    window.onload = function () {
        if(typeof google !== 'undefined') {
            google.accounts.id.initialize({
                client_id: GOOGLE_CLIENT_ID,
                callback: handleGoogleCredentialResponse
            });

            $('#googleLoginBtn').click(function(e) {
                e.preventDefault();
                google.accounts.id.prompt((notification) => {
                    if (notification.isNotDisplayed() || notification.isSkippedMoment()) {
                        console.log("One tap not displayed. Consider rendering the standard button.");
                    }
                });
            });

            renderInvisibleGoogleBtn();
        }
    };

    function renderInvisibleGoogleBtn() {
        const btnContainer = document.getElementById('googleLoginBtn');
        if(!btnContainer) return;

        const wrapper = document.createElement('div');
        wrapper.style.position = 'absolute';
        wrapper.style.top = '0';
        wrapper.style.left = '0';
        wrapper.style.width = '100%';
        wrapper.style.height = '100%';
        wrapper.style.opacity = '0';
        wrapper.style.overflow = 'hidden';
        btnContainer.appendChild(wrapper);

        google.accounts.id.renderButton(
            wrapper,
            { theme: "outline", size: "large", type: "standard", width: btnContainer.offsetWidth }
        );
    }

    function handleGoogleCredentialResponse(response) {
        const responsePayload = decodeJwtResponse(response.credential);
        sendAuthData(APP_URL + '/api/auth/google', responsePayload);
    }

    function decodeJwtResponse(token) {
        let base64Url = token.split('.')[1];
        let base64 = base64Url.replace(/-/g, '+').replace(/_/g, '/');
        let jsonPayload = decodeURIComponent(atob(base64).split('').map(function(c) {
            return '%' + ('00' + c.charCodeAt(0).toString(16)).slice(-2);
        }).join(''));

        return JSON.parse(jsonPayload);
    }

    // ----------- API CALL -----------
    function sendAuthData(endpoint, data) {
        $('.btn').prop('disabled', true);
        
        $.ajax({
            url: endpoint,
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(data),
            success: function(response) {
                if (response.success) {
                    window.location.href = APP_URL + '/'; // Redirigir al inicio en lugar de /home
                } else {
                    showCustomAlert('Error en el inicio de sesión: ' + response.message, 'error');
                    $('.btn').prop('disabled', false);
                }
            },
            error: function(xhr, status, error) {
                console.error("Error:", error);
                showCustomAlert("Ocurrió un error en el servidor. Intenta nuevamente.", "error");
                $('.btn').prop('disabled', false);
            }
        });
    }

});
