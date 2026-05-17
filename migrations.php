<?php
require_once __DIR__ . '/core/Database.php';

try {
    $conn = Database::getConnection();
    
    // Add role to users if it doesn't exist
    try {
        $conn->exec("ALTER TABLE users ADD COLUMN role ENUM('user', 'admin') DEFAULT 'user'");
    } catch(PDOException $e) {
        // Column might already exist
    }

    // Set first user to admin if exists (for convenience of the prompt)
    $conn->exec("UPDATE users SET role = 'admin' ORDER BY id ASC LIMIT 1");

    // Create categories
    $conn->exec("CREATE TABLE IF NOT EXISTS categories (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        slug VARCHAR(100) NOT NULL UNIQUE
    )");

    // Insert default categories
    $conn->exec("INSERT IGNORE INTO categories (id, name, slug) VALUES 
        (1, 'Peces', 'peces'), 
        (2, 'Plantas', 'plantas'), 
        (3, 'Accesorios', 'accesorios'), 
        (4, 'Peceras', 'peceras')");

    // Create products
    $conn->exec("CREATE TABLE IF NOT EXISTS products (
        id INT AUTO_INCREMENT PRIMARY KEY,
        category_id INT NOT NULL,
        name VARCHAR(255) NOT NULL,
        description TEXT,
        price DECIMAL(10,2) NOT NULL,
        stock INT NOT NULL DEFAULT 0,
        image_url VARCHAR(255),
        featured_as_new TINYINT(1) DEFAULT 0,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (category_id) REFERENCES categories(id)
    )");

    echo "Migration OK";
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
