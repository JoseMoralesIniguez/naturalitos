<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Product.php';

class HomeController extends Controller {
    public function index() {
        // En Naturalitos, el inicio es público para ver productos
        $user = isset($_SESSION['user']) ? $_SESSION['user'] : null;
        
        $productModel = new Product();
        $data = [
            'user' => $user,
            'nuevos' => $productModel->getNewArrivals(),
            'peces' => $productModel->getByCategory('peces'),
            'plantas' => $productModel->getByCategory('plantas'),
            'accesorios' => $productModel->getByCategory('accesorios'),
            'peceras' => $productModel->getByCategory('peceras')
        ];
        
        $this->view('home/index', $data);
    }
}
