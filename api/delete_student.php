<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../models/Student.php';

$id = $_POST['id'] ?? 0;

$student = new Student();
$result = $student->delete($id);
echo json_encode($result);
?>