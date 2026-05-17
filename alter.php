<?php
require_once __DIR__ . '/core/Database.php';
try {
    $conn = Database::getConnection();
    $conn->exec("ALTER TABLE products ADD COLUMN is_active TINYINT(1) DEFAULT 1");
    echo "Success";
} catch (Exception $e) {
    echo $e->getMessage();
}
