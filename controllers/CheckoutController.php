<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Address.php';
require_once __DIR__ . '/../models/Order.php';

class CheckoutController extends Controller {
    public function __construct() {
        if (!isset($_SESSION['user'])) {
            header('Location: ' . APP_URL . '/login');
            exit;
        }
    }

    public function index() {
        $addressModel = new Address();
        $addresses = $addressModel->getByUserId($_SESSION['user']['id']);
        $this->view('checkout/index', ['addresses' => $addresses]);
    }

    public function addAddress() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $alias = trim($_POST['alias']);
            $line = trim($_POST['address_line']);
            $ref = trim($_POST['reference']);

            if ($alias && $line) {
                $addressModel = new Address();
                $addressModel->create($_SESSION['user']['id'], $alias, $line, $ref);
            }
            header('Location: ' . APP_URL . '/checkout');
            exit;
        }
    }

    public function process() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);
            $address_id = $input['address_id'] ?? null;
            $cart = $input['cart'] ?? [];

            if ($address_id === 'pickup') {
                $address_id = null;
            } else if (!$address_id || empty($cart)) {
                echo json_encode(['success' => false, 'message' => 'Datos incompletos.']);
                exit;
            }

            $orderModel = new Order();
            $order_id = $orderModel->create($_SESSION['user']['id'], $address_id, $cart);

            if ($order_id) {
                // Here we would trigger real Email/WhatsApp API. 
                // We simulate by writing to a log file.
                $this->simulateNotifications($order_id);

                echo json_encode(['success' => true, 'order_id' => $order_id]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Error al procesar el pedido.']);
            }
            exit;
        }
    }

    public function success() {
        $id = $_GET['order_id'] ?? null;
        if (!$id) {
            header('Location: ' . APP_URL . '/');
            exit;
        }

        $orderModel = new Order();
        $order = $orderModel->getById($id);

        if (!$order || $order['user_id'] != $_SESSION['user']['id']) {
            header('Location: ' . APP_URL . '/');
            exit;
        }

        $this->view('checkout/success', ['order' => $order]);
    }

    private function simulateNotifications($order_id) {
        $logDir = __DIR__ . '/../logs';
        if (!is_dir($logDir)) mkdir($logDir, 0777, true);
        
        $msg = "[" . date('Y-m-d H:i:s') . "] Notificaciones enviadas para el pedido #$order_id a WhatsApp y Correo.\n";
        file_put_contents($logDir . '/notifications.log', $msg, FILE_APPEND);
    }
}
