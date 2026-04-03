<?php
$logged_in = isset($_GET['logged_in']) ? $_GET['logged_in'] : '';
$username = isset($_GET['user']) ? $_GET['user'] : '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($logged_in !== '1') {
    header('Location: login.php');
    exit;
}

if ($id > 0) {
    $postdata = http_build_query(['id' => $id]);
    $opts = ['http' => ['method' => 'POST', 'header' => 'Content-Type: application/x-www-form-urlencoded', 'content' => $postdata]];
    $context = stream_context_create($opts);
    $response = file_get_contents('http://localhost/projects/eGoRIDC/api/delete_student.php', false, $context);
    $result = json_decode($response, true);
    
    if ($result && $result['success']) {
        header('Location: index.php?logged_in=1&user=' . urlencode($username) . '&message=Student deleted successfully');
    } else {
        header('Location: index.php?logged_in=1&user=' . urlencode($username) . '&error=Delete failed');
    }
} else {
    header('Location: index.php?logged_in=1&user=' . urlencode($username) . '&error=Invalid ID');
}
exit;
?>