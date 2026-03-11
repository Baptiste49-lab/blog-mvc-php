<?php
class Article {
    private $conn;
    public function __construct($db) { $this->conn = $db; }

    // Join to display the name of the article's author
    public function readAll() {
        $query = "SELECT articles.*, users.username FROM articles JOIN users ON articles.user_id = users.id ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function create($user_id, $title, $content) {
        $query = "INSERT INTO articles (user_id, title, content) VALUES (:user_id, :title, :content)";
        $stmt = $this->conn->prepare($query);
        
        // Protection XSS
        $title = htmlspecialchars(strip_tags($title));
        $content = htmlspecialchars(strip_tags($content));

        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":title", $title);
        $stmt->bindParam(":content", $content);
        return $stmt->execute();
    }
    
    public function delete($article_id, $user_id) {
        // Delete the item only if it belongs to the logged-in user
        $query = "DELETE FROM articles WHERE id = :id AND user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $article_id);
        $stmt->bindParam(":user_id", $user_id);
        return $stmt->execute();
    }

    // Retrieve a single item by its ID
    public function readOne($id) {
        $query = "SELECT * FROM articles WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Update the article (only if you are the author)
    public function update($id, $user_id, $title, $content) {
        $query = "UPDATE articles SET title = :title, content = :content WHERE id = :id AND user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        
        $title = htmlspecialchars(strip_tags($title));
        $content = htmlspecialchars(strip_tags($content));

        $stmt->bindParam(":title", $title);
        $stmt->bindParam(":content", $content);
        $stmt->bindParam(":id", $id);
        $stmt->bindParam(":user_id", $user_id);
        
        return $stmt->execute();
    }
}
?>