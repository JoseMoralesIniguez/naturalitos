<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Product.php';

class AdminController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: ' . APP_URL . '/');
            exit;
        }
    }

    public function dashboard() {
        $productModel = new Product();
        $categories = $productModel->getAllCategories();
        $products = $productModel->getAllProducts();
        $this->view('admin/dashboard', ['categories' => $categories, 'products' => $products]);
    }

    public function storeProduct() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $productModel = new Product();
            
            $imageUrl = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../assets/img/uploads/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName)) {
                    $imageUrl = '/assets/img/uploads/' . $fileName;
                }
            }

            $data = [
                'category_id' => $_POST['category_id'],
                'name' => $_POST['name'],
                'description' => $_POST['description'],
                'price' => $_POST['price'],
                'stock' => $_POST['stock'],
                'image_url' => $imageUrl,
                'featured_as_new' => isset($_POST['featured_as_new']) ? 1 : 0
            ];

            $productModel->create($data);
            header('Location: ' . APP_URL . '/admin?success=1');
        }
    }

    public function editProduct() {
        $id = $_GET['id'] ?? null;
        if (!$id) {
            header('Location: ' . APP_URL . '/admin');
            exit;
        }
        $productModel = new Product();
        $product = $productModel->getById($id);
        $categories = $productModel->getAllCategories();
        $this->view('admin/edit_product', ['product' => $product, 'categories' => $categories]);
    }

    public function updateProduct() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'];
            $productModel = new Product();
            
            $imageUrl = '';
            if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                $uploadDir = __DIR__ . '/../assets/img/uploads/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
                
                $fileName = time() . '_' . basename($_FILES['image']['name']);
                if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $fileName)) {
                    $imageUrl = APP_URL . '/assets/img/uploads/' . $fileName;
                }
            }

            $data = [
                'category_id' => $_POST['category_id'],
                'name' => $_POST['name'],
                'description' => $_POST['description'],
                'price' => $_POST['price'],
                'stock' => $_POST['stock'],
                'image_url' => $imageUrl,
                'featured_as_new' => isset($_POST['featured_as_new']) ? 1 : 0
            ];

            $productModel->update($id, $data);
            header('Location: ' . APP_URL . '/admin?success=2');
        }
    }

    public function orders() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: ' . APP_URL . '/');
            exit;
        }

        require_once __DIR__ . '/../models/Order.php';
        require_once __DIR__ . '/../core/Database.php';
        
        $conn = Database::getConnection();
        // Marcar notificaciones como leídas al entrar a pedidos
        $conn->query("UPDATE admin_notifications SET is_read = 1 WHERE is_read = 0");

        $orderModel = new Order();

        $start_date = $_GET['start'] ?? date('Y-m-d');
        $end_date = $_GET['end'] ?? date('Y-m-d');

        $orders = $orderModel->getOrdersByDateRange($start_date, $end_date);
        
        $total_sales = 0;
        $total_pending_amount = 0;
        $total_completed_amount = 0;
        $count_pending = 0;
        $count_completed = 0;
        
        foreach ($orders as $o) {
            $total_sales += $o['total'];
            if ($o['status'] === 'pending') {
                $total_pending_amount += $o['total'];
                $count_pending++;
            } else {
                $total_completed_amount += $o['total'];
                $count_completed++;
            }
        }

        $this->view('admin/orders', [
            'orders' => $orders,
            'start_date' => $start_date,
            'end_date' => $end_date,
            'total_sales' => $total_sales,
            'total_pending_amount' => $total_pending_amount,
            'total_completed_amount' => $total_completed_amount,
            'count_pending' => $count_pending,
            'count_completed' => $count_completed
        ]);
    }

    public function checkNotifications() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            echo json_encode(['success' => false]);
            exit;
        }

        require_once __DIR__ . '/../core/Database.php';
        $conn = Database::getConnection();
        
        $stmt = $conn->query("SELECT * FROM admin_notifications WHERE is_read = 0");
        $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);

        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'notifications' => $notifications]);
        exit;
    }

    public function deleteProduct() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: ' . APP_URL . '/');
            exit;
        }

        if (isset($_GET['id'])) {
            require_once __DIR__ . '/../models/Product.php';
            $productModel = new Product();
            $productModel->delete($_GET['id']);
        }
        
        header('Location: ' . APP_URL . '/admin?success=1');
        exit;
    }

    public function updateOrderStatus() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {
            header('Location: ' . APP_URL . '/');
            exit;
        }

        if (isset($_POST['id']) && isset($_POST['status'])) {
            require_once __DIR__ . '/../models/Order.php';
            $orderModel = new Order();
            $orderModel->updateStatus($_POST['id'], $_POST['status']);
        }
        
        header('Location: ' . APP_URL . '/admin/orders');
        exit;
    }
}
