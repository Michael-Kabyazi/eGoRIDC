<?php
// Check if already logged in via GET parameter
$logged_in = isset($_GET['logged_in']) ? $_GET['logged_in'] : '';
if ($logged_in === '1') {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // Call API using file_get_contents (NO cURL)
    $postdata = http_build_query(['username' => $username, 'password' => $password]);
    $opts = ['http' => ['method' => 'POST', 'header' => 'Content-Type: application/x-www-form-urlencoded', 'content' => $postdata]];
    $context = stream_context_create($opts);
    $response = file_get_contents('http://localhost/projects/eGoRIDC/api/login.php', false, $context);
    $result = json_decode($response, true);
    
    if ($result && $result['success']) {
        // Pass login state via URL parameter (NO session)
        header('Location: index.php?logged_in=1&user=' . urlencode($username));
        exit;
    } else {
        $error = "Invalid username or password";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="login-form">
            <h2>eGoRIDC Student System</h2>
            <?php if($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            <form method="POST">
                <div class="form-group">
                    <label>Username:</label>
                    <input type="text" name="username" required>
                </div>
                <div class="form-group">
                    <label>Password:</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn btn-primary">Login</button>
            </form>
            <div class="info">admin / admin123</div>
        </div>
    </div>
</body>
</html>