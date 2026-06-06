<?php
class User {
    private $conn;
    private $table_name = "users";

    public function __construct($db) {
        $this->conn = $db;
    }

    public function register($username, $email, $password) {
        // 1. Check if email exists
        $check = "SELECT id FROM " . $this->table_name . " WHERE email = ?";
        $stmt = $this->conn->prepare($check);
        $stmt->execute([$email]);
        if($stmt->rowCount() > 0) return "Email already exists.";

        // 2. Hash Password (Requirement #7)
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        // 3. Insert
        $query = "INSERT INTO " . $this->table_name . " (username, email, password, role) VALUES (?, ?, ?, 'user')";
        $stmt = $this->conn->prepare($query);

        if($stmt->execute([$username, $email, $hashed_password])) {
            return true;
        }
        return "Registration failed.";
    }

    public function login($email, $password) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE email = ?";
        $stmt = $this->conn->prepare($query);
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if($user && password_verify($password, $user['password'])) {
            // Set Sessions (Requirement: P.S. Use Sessions)
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            return true;
        }
        return false;
    }
}
?>