<?php
require_once '../config/database.php';
require_once '../app/Models/Article.php';

class ArticleController {
    private $articleModel;

    public function __construct() {
        $db = (new Database())->getConnection();
        $this->articleModel = new Article($db);
    }

    public function index() {
        $articles = $this->articleModel->readAll();
        require_once '../app/Views/articles/index.php';
    }

    public function create() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->articleModel->create($_SESSION['user_id'], $_POST['title'], $_POST['content']);
            header("Location: index.php?action=home");
            exit;
        }
        require_once '../app/Views/articles/create.php';
    }

    public function delete() {
        // Verify that it is a POST request with the correct ID
        if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['article_id'])) {
            $this->articleModel->delete($_POST['article_id'], $_SESSION['user_id']);
        }
        header("Location: index.php?action=home");
        exit;
    }

    public function edit() {
        // If there is no ID in the URL, return to the home page
        if (!isset($_GET['id'])) {
            header("Location: index.php?action=home");
            exit;
        }

        $article_id = $_GET['id'];
        $article = $this->articleModel->readOne($article_id);

        // Check that the article exists AND that the user is the author
        if (!$article || $article['user_id'] != $_SESSION['user_id']) {
            header("Location: index.php?action=home");
            exit;
        }

        // If the "Edit" button was clicked (POST)
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $this->articleModel->update($article_id, $_SESSION['user_id'], $_POST['title'], $_POST['content']);
            header("Location: index.php?action=home");
            exit;
        }

        // Otherwise, display the form
        require_once '../app/Views/articles/edit.php';
    }
}
?>