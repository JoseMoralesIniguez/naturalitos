<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/User.php';

class ApiController extends Controller {
    public function authGoogle() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);
            
            // Note: In production, verify Google ID token properly using Google API Client.
            $provider_uid = $input['sub'] ?? '';
            $userData = [
                'first_name' => $input['given_name'] ?? '',
                'last_name' => $input['family_name'] ?? '',
                'email' => $input['email'] ?? '',
                'picture' => $input['picture'] ?? ''
            ];

            if ($provider_uid && $userData['email']) {
                $userModel = new User();
                $user = $userModel->findOrCreate('google', $provider_uid, $userData);
                $_SESSION['user'] = $user;
                $this->jsonResponse(['success' => true, 'message' => 'Login successful', 'user' => $user]);
            } else {
                $this->jsonResponse(['success' => false, 'message' => 'Invalid data provided. sub or email missing.', 'debug' => $input], 400);
            }
        }
    }

    public function authFacebook() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true);
            
            // Note: In production, verify Facebook access token.
            $provider_uid = $input['id'] ?? '';
            $nameParts = explode(' ', $input['name'] ?? '');
            $firstName = $nameParts[0] ?? '';
            $lastName = isset($nameParts[1]) ? implode(' ', array_slice($nameParts, 1)) : '';
            
            $userData = [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $input['email'] ?? '',
                'picture' => $input['picture']['data']['url'] ?? ''
            ];

            if ($provider_uid && $userData['email']) {
                $userModel = new User();
                $user = $userModel->findOrCreate('facebook', $provider_uid, $userData);
                $_SESSION['user'] = $user;
                $this->jsonResponse(['success' => true, 'message' => 'Login successful', 'user' => $user]);
            } else {
                $this->jsonResponse(['success' => false, 'message' => 'Invalid data provided.'], 400);
            }
        }
    }

    public function getUser() {
        if (isset($_SESSION['user'])) {
            $this->jsonResponse(['success' => true, 'user' => $_SESSION['user']]);
        } else {
            $this->jsonResponse(['success' => false, 'message' => 'Not authenticated'], 401);
        }
    }
}
