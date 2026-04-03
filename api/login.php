<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../models/User.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

$user = new User();
$result = $user->login($username, $password);
echo json_encode($result);
?>