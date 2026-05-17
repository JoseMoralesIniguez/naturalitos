<?php
session_start();
require_once __DIR__ . '/config/config.php';

// Simple Router
$request = $_SERVER['REQUEST_URI'];
$basePath = parse_url(APP_URL, PHP_URL_PATH);

if ($basePath !== '/' && strpos($request, $basePath) === 0) {
    $request = substr($request, strlen($basePath));
}

$request = strtok($request, '?');
if ($request == '' || $request == '/') {
    $request = '/home';
}

$routes = [
    '/home' => ['HomeController', 'index'],
    '/login' => ['AuthController', 'login'],
    '/register' => ['AuthController', 'register'],
    '/logout' => ['AuthController', 'logout'],
    '/api/auth/google' => ['ApiController', 'authGoogle'],
    '/api/auth/facebook' => ['ApiController', 'authFacebook'],
    '/api/user' => ['ApiController', 'getUser'],
    '/admin' => ['AdminController', 'dashboard'],
    '/admin/product/store' => ['AdminController', 'storeProduct'],
    '/admin/product/edit' => ['AdminController', 'editProduct'],
    '/admin/product/update' => ['AdminController', 'updateProduct'],
    '/admin/product/delete' => ['AdminController', 'deleteProduct'],
    '/admin/orders' => ['AdminController', 'orders'],
    '/admin/orders/status' => ['AdminController', 'updateOrderStatus'],
    '/admin/api/notifications' => ['AdminController', 'checkNotifications'],
    '/checkout' => ['CheckoutController', 'index'],
    '/checkout/address' => ['CheckoutController', 'addAddress'],
    '/checkout/process' => ['CheckoutController', 'process'],
    '/checkout/success' => ['CheckoutController', 'success']
];

if (array_key_exists($request, $routes)) {
    $controllerName = $routes[$request][0];
    $methodName = $routes[$request][1];
    
    require_once __DIR__ . '/controllers/' . $controllerName . '.php';
    $controller = new $controllerName();
    $controller->$methodName();
} else {
    http_response_code(404);
    echo "404 Not Found";
}
