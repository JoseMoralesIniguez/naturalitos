<?php
require_once __DIR__ . '/core/Database.php';

try {
    $conn = Database::getConnection();
    
    // The old local URL that was saved in the DB
    $oldUrl = 'http://localhost/baseLoiginGoogle';
    
    // We will replace it with the new APP_URL defined in config.php
    require_once __DIR__ . '/config/config.php';
    $newUrl = APP_URL; 

    // Update query
    $sql = "UPDATE products SET image_url = REPLACE(image_url, :old_url, :new_url)";
    $stmt = $conn->prepare($sql);
    $stmt->execute(['old_url' => $oldUrl, 'new_url' => $newUrl]);
    
    echo "<h1>¡Éxito!</h1>";
    echo "<p>Las rutas de las imágenes han sido actualizadas de <b>$oldUrl</b> a <b>$newUrl</b>.</p>";
    echo "<p>Por favor, elimina este archivo (fix_images.php) por seguridad.</p>";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
