<?php
class User {
    private $conn;
    private $table = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function findByEmail($email) {
        $query = "SELECT * FROM " . $this->table . " WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":email", $email);
        $stmt->execute();
        return $stmt->fetch();
    }

    public function create($fullname, $email, $password, $age, $profilePic) {
        $query = "INSERT INTO " . $this->table . " (fullname, email, password, age, profile_pic) 
                  VALUES (:fullname, :email, :password, :age, :profile_pic)";
        $stmt = $this->conn->prepare($query);

        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $stmt->bindParam(":fullname", $fullname);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":password", $hashedPassword);
        $stmt->bindParam(":age", $age);
        $stmt->bindParam(":profile_pic", $profilePic);

        return $stmt->execute();
    }
    public function findById($id) {
    $query = "SELECT * FROM " . $this->table . " WHERE id = :id";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(":id", $id);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function update($id, $fullname, $age, $profilePic) {
    $query = "UPDATE " . $this->table . " 
              SET fullname = :fullname, age = :age, profile_pic = :profile_pic 
              WHERE id = :id";
    $stmt = $this->conn->prepare($query);
    $stmt->bindParam(":fullname", $fullname);
    $stmt->bindParam(":age", $age);
    $stmt->bindParam(":profile_pic", $profilePic);
    $stmt->bindParam(":id", $id);
    return $stmt->execute();
    }


}
