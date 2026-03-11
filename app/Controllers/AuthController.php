<?php
require_once '../config/database.php';
require_once '../app/Models/User.php';

class AuthController {
    private $userModel;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->userModel = new User($db);
    }

    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $success = $this->userModel->register($_POST['username'], $_POST['password']);
            
            if ($success) {
                // Registration successful, we are going to the login page
                header("Location: index.php?action=login");
                exit;
            } else {
                // Registration failed, we create an error message
                $error = "This username is already taken. Please choose another one.";
            }
        }
        require_once '../app/Views/auth/register.php';
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user = $this->userModel->login($_POST['username'], $_POST['password']);
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                header("Location: index.php?action=home");
                exit;
            } else {
                $error = "Incorrect credentials";
            }
        }
        require_once '../app/Views/auth/login.php';
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?action=login");
        exit;
    }
}
?>