<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../models/Student.php';

if (!isset($_FILES['csv_file']) || $_FILES['csv_file']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(["success" => false, "error" => "Upload CSV file"]);
    exit;
}

$file = $_FILES['csv_file'];
if ($file['size'] > 2 * 1024 * 1024) {
    echo json_encode(["success" => false, "error" => "File exceeds 2MB"]);
    exit;
}

$student = new Student();
$result = $student->importCSV($file['tmp_name']);
echo json_encode($result);
?>