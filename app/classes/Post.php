<?php
class Post {
    private $conn;
    private $table = "posts";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function create($user_id, $image, $description) {
        $query = "INSERT INTO " . $this->table . " (user_id, image, description) 
                  VALUES (:user_id, :image, :description)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":image", $image);
        $stmt->bindParam(":description", $description);
        return $stmt->execute();
    }

    public function getUserPosts($user_id) {
        $query = "SELECT * FROM " . $this->table . " WHERE user_id = :user_id ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function delete($id, $user_id) {
    // fetch image name before delete
    $stmt = $this->conn->prepare("SELECT image FROM " . $this->table . " WHERE id = :id AND user_id = :user_id");
    $stmt->bindParam(":id", $id);
    $stmt->bindParam(":user_id", $user_id);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    // if image exists, delete from folder
    if ($row && $row['image']) {
        $filePath = __DIR__ . "/../../public/assets/uploads/" . $row['image'];
        if (file_exists($filePath)) {
            unlink($filePath); // delete image file
        }
    }
    
    // delete DB record
    $query = "DELETE FROM " . $this->table . " WHERE id = :id AND user_id = :user_id";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(":id", $id);
    $stmt->bindParam(":user_id", $user_id);
    return $stmt->execute();
}
    


    public function updateLikes($id, $field) {
        if (!in_array($field, ['likes', 'dislikes'])) return false;
        $query = "UPDATE " . $this->table . " SET $field = $field + 1 WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }
    public function getReactions($postId) {
    $query = "SELECT 
                SUM(reaction='like') as likes,
                SUM(reaction='dislike') as dislikes 
              FROM post_reactions 
              WHERE post_id = :post_id";
    $stmt = $this->conn->prepare($query);
    $stmt->execute([':post_id' => $postId]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

}
