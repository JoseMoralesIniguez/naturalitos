<?php
require_once __DIR__ . '/../core/Database.php';

class Product {
    private $conn;

    public function __construct() {
        $this->conn = Database::getConnection();
    }

    public function create($data) {
        $sql = "INSERT INTO products (category_id, name, description, price, stock, image_url, featured_as_new) 
                VALUES (:cat, :name, :desc, :price, :stock, :img, :featured)";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            'cat' => $data['category_id'],
            'name' => $data['name'],
            'desc' => $data['description'],
            'price' => $data['price'],
            'stock' => $data['stock'],
            'img' => $data['image_url'],
            'featured' => $data['featured_as_new'] ? 1 : 0
        ]);
    }

    private function processImageUrl(&$product) {
        if (!empty($product['image_url'])) {
            if (strpos($product['image_url'], 'http://localhost/baseLoiginGoogle') === 0) {
                $product['image_url'] = str_replace('http://localhost/baseLoiginGoogle', APP_URL, $product['image_url']);
            } elseif (strpos($product['image_url'], '/assets') === 0) {
                $product['image_url'] = APP_URL . $product['image_url'];
            }
        }
    }

    private function processImageUrls(&$products) {
        foreach ($products as &$p) {
            $this->processImageUrl($p);
        }
        return $products;
    }

    public function getNewArrivals() {
        $sql = "SELECT p.*, c.name as category_name FROM products p
                JOIN categories c ON p.category_id = c.id
                WHERE p.featured_as_new = 1 
                AND p.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) 
                AND p.is_active = 1 
                ORDER BY p.created_at DESC LIMIT 8";
        $products = $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        return $this->processImageUrls($products);
    }

    public function getByCategory($slug) {
        $sql = "SELECT p.*, c.name as category_name FROM products p
                JOIN categories c ON p.category_id = c.id
                WHERE c.slug = :slug AND p.is_active = 1
                ORDER BY p.id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute(['slug' => $slug]);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $this->processImageUrls($products);
    }

    public function getAllCategories() {
        return $this->conn->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllProducts() {
        $sql = "SELECT p.*, c.name as category_name FROM products p
                JOIN categories c ON p.category_id = c.id
                WHERE p.is_active = 1
                ORDER BY p.id DESC";
        $products = $this->conn->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        return $this->processImageUrls($products);
    }

    public function getById($id) {
        $stmt = $this->conn->prepare("SELECT * FROM products WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($product) {
            $this->processImageUrl($product);
        }
        return $product;
    }

    public function update($id, $data) {
        if (!empty($data['image_url'])) {
            $sql = "UPDATE products SET category_id = :cat, name = :name, description = :desc, price = :price, stock = :stock, image_url = :img, featured_as_new = :featured WHERE id = :id";
            $params = [
                'cat' => $data['category_id'], 'name' => $data['name'], 'desc' => $data['description'], 
                'price' => $data['price'], 'stock' => $data['stock'], 'img' => $data['image_url'], 
                'featured' => $data['featured_as_new'] ? 1 : 0, 'id' => $id
            ];
        } else {
            $sql = "UPDATE products SET category_id = :cat, name = :name, description = :desc, price = :price, stock = :stock, featured_as_new = :featured WHERE id = :id";
            $params = [
                'cat' => $data['category_id'], 'name' => $data['name'], 'desc' => $data['description'], 
                'price' => $data['price'], 'stock' => $data['stock'], 
                'featured' => $data['featured_as_new'] ? 1 : 0, 'id' => $id
            ];
        }
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute($params);
    }

    public function delete($id) {
        $stmt = $this->conn->prepare("UPDATE products SET is_active = 0 WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
