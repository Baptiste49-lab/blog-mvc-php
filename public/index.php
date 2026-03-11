<?php
session_start();

// Middleware CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Error CSRF : Request blocked.");
    }
}

require_once '../app/Controllers/ArticleController.php';
require_once '../app/Controllers/AuthController.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'home';

$articleCtrl = new ArticleController();
$authCtrl = new AuthController();

switch ($action) {
    case 'home':
        $articleCtrl->index();
        break;
    case 'login':
        $authCtrl->login();
        break;
    case 'register':
        $authCtrl->register();
        break;
    case 'logout':
        $authCtrl->logout();
        break;
    case 'create':
        if (!isset($_SESSION['user_id'])) { header("Location: index.php?action=login"); exit; }
        $articleCtrl->create();
        break;
    case 'delete':
        if (!isset($_SESSION['user_id'])) { header("Location: index.php?action=login"); exit; }
        $articleCtrl->delete();
        break;
    case 'edit':
        if (!isset($_SESSION['user_id'])) { header("Location: index.php?action=login"); exit; }
        $articleCtrl->edit();
        break;
        
    default:
        echo "404 - Page not found";
        break;
}
?>