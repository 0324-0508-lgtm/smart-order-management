<?php
session_start();
require_once __DIR__ . '/../classes/User.php';

class AuthController {
    private User $user;

    public function __construct() {
        $this->user = new User();
    }

    public function handleLogin(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                $_SESSION['error'] = 'Please fill in all fields.';
                header('Location: ../index.php');
                exit;
            }

            $user = $this->user->login($email, $password);
            if ($user) {
                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                header('Location: ../views/dashboard.php');
            } else {
                $_SESSION['error'] = 'Invalid email or password.';
                header('Location: ../index.php');
            }
            exit;
        }
    }

    public function handleRegister(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name     = trim($_POST['name'] ?? '');
            $email    = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            if ($this->user->createUser($name, $email, $password)) {
                $_SESSION['success'] = 'Account created. You may now log in.';
            } else {
                $_SESSION['error'] = 'Registration failed. Email may already be in use.';
            }
            header('Location: ../index.php');
            exit;
        }
    }
}

$controller = new AuthController();
if (isset($_POST['action'])) {
    if ($_POST['action'] === 'login')    $controller->handleLogin();
    if ($_POST['action'] === 'register') $controller->handleRegister();
}
