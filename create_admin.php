<?php
require_once __DIR__ . '/core/Database.php';

try {
    $conn = Database::getConnection();
    
    $firstName = 'Admin';
    $lastName = 'Naturalitos';
    $email = 'admin@naturalitos.com';
    $password = 'admin'; 
    
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    if ($stmt->fetch()) {
        echo "El usuario ya existe.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (oauth_provider, first_name, last_name, email, password, role) VALUES ('local', :fname, :lname, :email, :pass, 'admin')";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            'fname' => $firstName,
            'lname' => $lastName,
            'email' => $email,
            'pass' => $hash
        ]);
        echo "Usuario creado exitosamente.";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage();
}
