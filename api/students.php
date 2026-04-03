<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../models/Student.php';

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$student = new Student();
$result = $student->getAll($page, $limit, $search);
echo json_encode($result);
?>