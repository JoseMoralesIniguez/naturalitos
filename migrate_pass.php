<?php
require_once __DIR__ . '/core/Database.php';

try {
    $conn = Database::getConnection();
    
    // Add password column to users if it doesn't exist
    try {
        $conn->exec("ALTER TABLE users ADD COLUMN password VARCHAR(255) NULL AFTER email");
        echo "Added password column. ";
    } catch(PDOException $e) {
        // Column might already exist
        echo "Password column exists. ";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
