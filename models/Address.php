<?php
require_once __DIR__ . '/../core/Database.php';

class Address {
    private $conn;

    public function __construct() {
        $this->conn = Database::getConnection();
    }

    public function getByUserId($user_id) {
        $stmt = $this->conn->prepare("SELECT * FROM addresses WHERE user_id = :uid ORDER BY is_default DESC, id DESC");
        $stmt->execute(['uid' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($user_id, $alias, $address_line, $reference) {
        // If it's the first one, make it default
        $existing = $this->getByUserId($user_id);
        $is_default = count($existing) === 0 ? 1 : 0;

        $stmt = $this->conn->prepare("INSERT INTO addresses (user_id, alias, address_line, reference, is_default) VALUES (:uid, :alias, :line, :ref, :def)");
        return $stmt->execute([
            'uid' => $user_id,
            'alias' => $alias,
            'line' => $address_line,
            'ref' => $reference,
            'def' => $is_default
        ]);
    }
}
