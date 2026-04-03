<?php
$logged_in = isset($_GET['logged_in']) ? $_GET['logged_in'] : '';
$username = isset($_GET['user']) ? $_GET['user'] : '';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($logged_in !== '1') {
    header('Location: login.php');
    exit;
}

$error = '';

// Get student data
$response = file_get_contents("http://localhost/projects/eGoRIDC/api/students.php?page=1&limit=1000");
$data = json_decode($response, true);
$student = null;
foreach ($data['data'] as $s) {
    if ($s['id'] == $id) $student = $s;
}

if (!$student) {
    header('Location: index.php?logged_in=1&user=' . urlencode($username) . '&error=Student not found');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $postdata = http_build_query([
        'id' => $id,
        'name' => $_POST['name'],
        'email' => $_POST['email'],
        'course' => $_POST['course']
    ]);
    $opts = ['http' => ['method' => 'POST', 'header' => 'Content-Type: application/x-www-form-urlencoded', 'content' => $postdata]];
    $context = stream_context_create($opts);
    $response = file_get_contents('http://localhost/projects/eGoRIDC/api/edit_student.php', false, $context);
    $result = json_decode($response, true);
    
    if ($result && $result['success']) {
        header('Location: index.php?logged_in=1&user=' . urlencode($username) . '&message=Student updated successfully');
        exit;
    } else {
        $error = $result['error'] ?? 'Failed to update';
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Edit Student</h1>
            <a href="index.php?logged_in=1&user=<?php echo urlencode($username); ?>" class="btn btn-primary">← Back</a>
        </div>

        <?php if($error): ?>
            <div class="error"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Full Name:</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($student['name']); ?>" required>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" required>
            </div>
            <div class="form-group">
                <label>Course:</label>
                <select name="course" required>
                    <option value="Health Information Systems" <?php echo $student['course'] == 'Health Information Systems' ? 'selected' : ''; ?>>Health Information Systems</option>
                    <option value="Information Systems" <?php echo $student['course'] == 'Information Systems' ? 'selected' : ''; ?>>Information Systems</option>
                    <option value="Business Information Systems" <?php echo $student['course'] == 'Business Information Systems' ? 'selected' : ''; ?>>Business Information Systems</option>
                    <option value="Computer Science" <?php echo $student['course'] == 'Computer Science' ? 'selected' : ''; ?>>Computer Science</option>
                    <option value="Computer Engineering" <?php echo $student['course'] == 'Computer Engineering' ? 'selected' : ''; ?>>Computer Engineering</option>
                    <option value="Software Engineering" <?php echo $student['course'] == 'Software Engineering' ? 'selected' : ''; ?>>Software Engineering</option>
                    <option value="Telecommunications Engineering" <?php echo $student['course'] == 'Telecommunications Engineering' ? 'selected' : ''; ?>>Telecommunications Engineering</option>
                </select>
            </div>
            <button type="submit" class="btn btn-success">💾 Update Student</button>
            <a href="index.php?logged_in=1&user=<?php echo urlencode($username); ?>" class="btn btn-danger">Cancel</a>
        </form>
    </div>
</body>
</html>