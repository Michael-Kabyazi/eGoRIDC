<?php
$logged_in = isset($_GET['logged_in']) ? $_GET['logged_in'] : '';
$username = isset($_GET['user']) ? $_GET['user'] : '';

if ($logged_in !== '1') {
    header('Location: login.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    
    $postdata = http_build_query(['name' => $name, 'email' => $email, 'course' => $course]);
    $opts = ['http' => ['method' => 'POST', 'header' => 'Content-Type: application/x-www-form-urlencoded', 'content' => $postdata]];
    $context = stream_context_create($opts);
    $response = file_get_contents('http://localhost/projects/eGoRIDC/api/add_student.php', false, $context);
    $result = json_decode($response, true);
    
    if ($result && $result['success']) {
        header('Location: index.php?logged_in=1&user=' . urlencode($username) . '&message=Student added successfully');
        exit;
    } else {
        $error = $result['error'] ?? 'Failed to add student';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Add New Student</h1>
            <a href="index.php?logged_in=1&user=<?php echo urlencode($username); ?>" class="btn btn-primary">← Back</a>
        </div>

        <?php if($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Full Name:</label>
                <input type="text" name="name" required>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Course:</label>
                <select name="course" required>
                    <option value="Health Information Systems">🏥 Health Information Systems</option>
                    <option value="Information Systems">💻 Information Systems</option>
                    <option value="Business Information Systems">📈 Business Information Systems</option>
                    <option value="Computer Science">🖥️ Computer Science</option>
                    <option value="Computer Engineering">🔧 Computer Engineering</option>
                    <option value="Software Engineering">⚙️ Software Engineering</option>
                    <option value="Telecommunications Engineering">📡 Telecommunications Engineering</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">💾 Save Student</button>
            <a href="index.php?logged_in=1&user=<?php echo urlencode($username); ?>" class="btn btn-danger">Cancel</a>
        </form>
    </div>
</body>
</html>