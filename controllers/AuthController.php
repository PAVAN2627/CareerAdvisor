<?php
session_start();
require_once '../models/User.php';

class AuthController {
    private $user;

    public function __construct() {
        $this->user = new User();
    }

    public function register() {
        if ($_POST) {
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $role = $_POST['role'] ?? 'student';

            if ($this->user->register($name, $email, $password, $role)) {
                header('Location: ../views/login.php?success=1');
            } else {
                header('Location: ../views/register.php?error=1');
            }
        }
    }

    public function login() {
        if ($_POST) {
            $email = $_POST['email'];
            $password = $_POST['password'];

            $user = $this->user->login($email, $password);
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_role'] = $user['role'];
                header('Location: ../views/dashboard.php');
            } else {
                header('Location: ../views/login.php?error=1');
            }
        }
    }

    public function logout() {
        session_destroy();
        header('Location: ../views/login.php');
    }
}

// Handle requests
if (isset($_GET['action'])) {
    $controller = new AuthController();
    switch ($_GET['action']) {
        case 'register':
            $controller->register();
            break;
        case 'login':
            $controller->login();
            break;
        case 'logout':
            $controller->logout();
            break;
    }
}
?>