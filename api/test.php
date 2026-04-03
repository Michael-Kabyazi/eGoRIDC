<?php
header('Content-Type: application/json');

// Set a test session
$_SESSION['test'] = 'working';

echo json_encode([
    "session_id" => session_id(),
    "session_data" => $_SESSION,
    "user_id_set" => isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'not set',
    "status" => "API is working"
]);
?>