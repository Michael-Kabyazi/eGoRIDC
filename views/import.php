<?php
$logged_in = isset($_GET['logged_in']) ? $_GET['logged_in'] : '';
$username = isset($_GET['user']) ? $_GET['user'] : '';

if ($logged_in !== '1') {
    header('Location: login.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['csv_file'])) {
    $file = $_FILES['csv_file'];
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        $error = "Please upload a valid CSV file";
    } elseif ($file['size'] > 2 * 1024 * 1024) {
        $error = "File size exceeds 2MB";
    } else {
        $boundary = uniqid();
        $delimiter = '-------------' . $boundary;
        
        $post_data = "--$delimiter\r\n";
        $post_data .= 'Content-Disposition: form-data; name="csv_file"; filename="' . $file['name'] . "\"\r\n";
        $post_data .= 'Content-Type: ' . $file['type'] . "\r\n\r\n";
        $post_data .= file_get_contents($file['tmp_name']) . "\r\n";
        $post_data .= "--$delimiter--\r\n";
        
        $opts = ['http' => ['method' => 'POST', 'header' => "Content-Type: multipart/form-data; boundary=$delimiter\r\n", 'content' => $post_data]];
        $context = stream_context_create($opts);
        $response = file_get_contents('http://localhost/projects/eGoRIDC/api/import_csv.php', false, $context);
        $result = json_decode($response, true);
        
        if ($result && $result['success']) {
            header('Location: index.php?logged_in=1&user=' . urlencode($username) . '&message=Imported ' . $result['imported'] . ' records successfully');
            exit;
        } else {
            $error = $result['error'] ?? 'Failed to import CSV';
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Import CSV</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Import Students from CSV</h1>
            <a href="index.php?logged_in=1&user=<?php echo urlencode($username); ?>" class="btn btn-primary">← Back</a>
        </div>

        <?php if($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="info">
            <h3>CSV Format Instructions:</h3>
            <p>Columns: name, email, course</p>
            <p>Example: John Doe, john@example.com, Computer Science</p>
            <p>Max file size: 2MB</p>
        </div>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Choose CSV File:</label>
                <input type="file" name="csv_file" accept=".csv" required>
            </div>
            <button type="submit" class="btn btn-success">📤 Upload & Import</button>
            <a href="index.php?logged_in=1&user=<?php echo urlencode($username); ?>" class="btn btn-danger">Cancel</a>
        </form>
    </div>
</body>
</html>