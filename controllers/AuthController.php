<?php
require_once __DIR__ . '/../core/Controller.php';

class AuthController extends Controller {
    public function login() {
        if (isset($_SESSION['user'])) {
            header('Location: ' . APP_URL . '/');
            exit;
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($email && $password) {
                require_once __DIR__ . '/../models/User.php';
                $userModel = new User();
                $user = $userModel->loginLocal($email, $password);
                if ($user) {
                    $_SESSION['user'] = $user;
                    header('Location: ' . APP_URL . '/');
                    exit;
                } else {
                    $error = 'Correo o contraseña incorrectos.';
                }
            } else {
                $error = 'Por favor, completa todos los campos.';
            }
        }

        $this->view('auth/login', ['error' => $error]);
    }

    public function register() {
        if (isset($_SESSION['user'])) {
            header('Location: ' . APP_URL . '/');
            exit;
        }

        $error = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $firstName = trim($_POST['first_name'] ?? '');
            $lastName = trim($_POST['last_name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($firstName && $email && $password) {
                require_once __DIR__ . '/../models/User.php';
                $userModel = new User();
                $result = $userModel->registerLocal($firstName, $lastName, $email, $password);
                
                if ($result['success']) {
                    $_SESSION['user'] = $result['user'];
                    header('Location: ' . APP_URL . '/');
                    exit;
                } else {
                    $error = $result['message'];
                }
            } else {
                $error = 'Por favor, completa los campos obligatorios.';
            }
        }

        $this->view('auth/register', ['error' => $error]);
    }

    public function logout() {
        session_destroy();
        header('Location: ' . APP_URL . '/login');
        exit;
    }
}
