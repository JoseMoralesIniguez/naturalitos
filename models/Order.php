<?php
require_once __DIR__ . '/../core/Database.php';

class Order {
    private $conn;

    public function __construct() {
        $this->conn = Database::getConnection();
    }

    public function create($user_id, $address_id, $cart_items) {
        try {
            $this->conn->beginTransaction();

            $total = 0;
            foreach ($cart_items as $item) {
                $total += $item['price'] * $item['quantity'];
            }

            // Create Order
            $stmt = $this->conn->prepare("INSERT INTO orders (user_id, address_id, total, status) VALUES (:uid, :aid, :total, 'pending')");
            $stmt->execute([
                'uid' => $user_id,
                'aid' => $address_id,
                'total' => $total
            ]);
            $order_id = $this->conn->lastInsertId();

            // Insert Items & Deduct Stock
            $stmtItem = $this->conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (:oid, :pid, :qty, :price)");
            $stmtStock = $this->conn->prepare("UPDATE products SET stock = stock - :qty WHERE id = :pid");

            foreach ($cart_items as $item) {
                $stmtItem->execute([
                    'oid' => $order_id,
                    'pid' => $item['id'],
                    'qty' => $item['quantity'],
                    'price' => $item['price']
                ]);
                $stmtStock->execute([
                    'qty' => $item['quantity'],
                    'pid' => $item['id']
                ]);
            }

            // Create Admin Notification
            $msg = "Nuevo pedido #$order_id recibido. Total: $" . number_format($total, 2) . " MXN.";
            $stmtNotif = $this->conn->prepare("INSERT INTO admin_notifications (order_id, message) VALUES (:oid, :msg)");
            $stmtNotif->execute(['oid' => $order_id, 'msg' => $msg]);

            $this->conn->commit();
            return $order_id;

        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("
            SELECT o.*, a.address_line, a.reference, u.first_name, u.email 
            FROM orders o
            LEFT JOIN addresses a ON o.address_id = a.id
            JOIN users u ON o.user_id = u.id
            WHERE o.id = :id
        ");
        $stmt->execute(['id' => $id]);
        $order = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($order) {
            $stmtItems = $this->conn->prepare("
                SELECT oi.*, p.name as product_name 
                FROM order_items oi
                JOIN products p ON oi.product_id = p.id
                WHERE oi.order_id = :oid
            ");
            $stmtItems->execute(['oid' => $id]);
            $order['items'] = $stmtItems->fetchAll(PDO::FETCH_ASSOC);
        }

        return $order;
    }

    public function getOrdersByDateRange($start, $end) {
        $stmt = $this->conn->prepare("
            SELECT o.*, u.first_name, u.email 
            FROM orders o
            JOIN users u ON o.user_id = u.id
            WHERE DATE(o.created_at) >= :start AND DATE(o.created_at) <= :end
            ORDER BY o.created_at DESC
        ");
        $stmt->execute(['start' => $start, 'end' => $end]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $status) {
        $stmt = $this->conn->prepare("UPDATE orders SET status = :status WHERE id = :id");
        return $stmt->execute(['status' => $status, 'id' => $id]);
    }
}
