<?php
require_once __DIR__ . '/config/Database.php';

$database = new Database();
$conn = $database->getConnection();

$conn->query("DROP TABLE IF EXISTS students");
$conn->query("DROP TABLE IF EXISTS users");

$conn->query("CREATE TABLE students (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    course VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)");

$conn->query("CREATE TABLE users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
)");

$hashed = password_hash('admin123', PASSWORD_DEFAULT);
$conn->query("INSERT INTO users (username, password) VALUES ('admin', '$hashed')");

$samples = [
    ['John Doe', 'john@example.com', 'Computer Science'],
    ['Jane Smith', 'jane@example.com', 'Health Information Systems'],
    ['Mike Johnson', 'mike@example.com', 'Software Engineering'],
];

foreach ($samples as $s) {
    $stmt = $conn->prepare("INSERT INTO students (name, email, course) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $s[0], $s[1], $s[2]);
    $stmt->execute();
}

echo "✅ Database ready! <a href='views/login.php'>Go to Login</a>";
?>