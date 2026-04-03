<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../models/Student.php';

$id = $_POST['id'] ?? 0;
$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$course = $_POST['course'] ?? '';

$student = new Student();
$result = $student->update($id, $name, $email, $course);
echo json_encode($result);
?>