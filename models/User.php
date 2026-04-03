<?php
require_once __DIR__ . '/../config/Database.php';

class User {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function login($username, $password) {
        $result = $this->conn->query("SELECT * FROM users WHERE username = '$username'");
        $user = $result->fetch_assoc();
        
        if ($user && password_verify($password, $user['password'])) {
            return ["success" => true, "user" => $user];
        }
        return ["success" => false, "error" => "Invalid credentials"];
    }
}
?>