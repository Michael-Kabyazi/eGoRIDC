<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../models/Student.php';

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$course = $_POST['course'] ?? '';

$student = new Student();
$result = $student->create($name, $email, $course);
echo json_encode($result);
?>