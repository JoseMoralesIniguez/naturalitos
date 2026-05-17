<?php
require_once __DIR__ . '/../core/Database.php';

class User {
    private $conn;
    private $table = 'users';

    public function __construct() {
        $this->conn = Database::getConnection();
    }

    public function findOrCreate($provider, $provider_uid, $userData) {
        $query = "SELECT * FROM {$this->table} WHERE oauth_provider = :provider AND oauth_uid = :uid";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['provider' => $provider, 'uid' => $provider_uid]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Update user data
            $updateQuery = "UPDATE {$this->table} SET first_name = :first_name, last_name = :last_name, email = :email, picture = :picture WHERE id = :id";
            $updateStmt = $this->conn->prepare($updateQuery);
            $updateStmt->execute([
                'first_name' => $userData['first_name'],
                'last_name' => $userData['last_name'] ?? '',
                'email' => $userData['email'],
                'picture' => $userData['picture'] ?? '',
                'id' => $user['id']
            ]);
            return $this->getById($user['id']);
        } else {
            // Insert new user
            $insertQuery = "INSERT INTO {$this->table} (oauth_provider, oauth_uid, first_name, last_name, email, picture) VALUES (:provider, :uid, :first_name, :last_name, :email, :picture)";
            $insertStmt = $this->conn->prepare($insertQuery);
            $insertStmt->execute([
                'provider' => $provider,
                'uid' => $provider_uid,
                'first_name' => $userData['first_name'],
                'last_name' => $userData['last_name'] ?? '',
                'email' => $userData['email'],
                'picture' => $userData['picture'] ?? ''
            ]);
            $newId = $this->conn->lastInsertId();
            return $this->getById($newId);
        }
    }

    public function registerLocal($firstName, $lastName, $email, $password) {
        // Check if email exists
        $stmt = $this->conn->prepare("SELECT id FROM {$this->table} WHERE email = :email");
        $stmt->execute(['email' => $email]);
        if ($stmt->fetch()) {
            return ['success' => false, 'message' => 'El correo ya está registrado en nuestro sistema.'];
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $sql = "INSERT INTO {$this->table} (oauth_provider, first_name, last_name, email, password) VALUES ('local', :fname, :lname, :email, :pass)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            'fname' => $firstName,
            'lname' => $lastName,
            'email' => $email,
            'pass' => $hash
        ]);
        
        return ['success' => true, 'user' => $this->getById($this->conn->lastInsertId())];
    }

    public function loginLocal($email, $password) {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE email = :email AND oauth_provider = 'local'");
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && !empty($user['password']) && password_verify($password, $user['password'])) {
            return $user;
        }
        return false;
    }

    public function getById($id) {
        $query = "SELECT * FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
