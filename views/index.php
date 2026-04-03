<?php
$logged_in = isset($_GET['logged_in']) ? $_GET['logged_in'] : '';
$username = isset($_GET['user']) ? $_GET['user'] : '';

if ($logged_in !== '1') {
    header('Location: login.php');
    exit;
}

$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Call API using file_get_contents
$api_url = "http://localhost/projects/eGoRIDC/api/students.php?page=$page&limit=10&search=" . urlencode($search);
$response = file_get_contents($api_url);
$data = json_decode($response, true);

$message = isset($_GET['message']) ? $_GET['message'] : '';
$error = isset($_GET['error']) ? $_GET['error'] : '';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Student List - eGoRIDC</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>eGoRIDC Student Registration System</h1>
            <div>Welcome, <?php echo htmlspecialchars($username); ?> | <a href="logout.php" class="btn btn-danger">Logout</a></div>
        </div>

        <?php if($message): ?>
            <div class="success" id="notification">✅ <?php echo htmlspecialchars($message); ?></div>
        <?php endif; ?>

        <?php if($error): ?>
            <div class="error">❌ <?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <div class="actions">
            <a href="add.php?logged_in=1&user=<?php echo urlencode($username); ?>" class="btn btn-success">+ Add Student</a>
            <a href="import.php?logged_in=1&user=<?php echo urlencode($username); ?>" class="btn btn-info">📤 Import CSV</a>
        </div>

        <form method="GET" class="search-box" action="">
            <input type="hidden" name="logged_in" value="1">
            <input type="hidden" name="user" value="<?php echo htmlspecialchars($username); ?>">
            <input type="text" name="search" placeholder="Search by name, email, or course..." value="<?php echo htmlspecialchars($search); ?>">
            <button type="submit" class="btn btn-primary">🔍 Search</button>
            <?php if($search): ?>
                <a href="index.php?logged_in=1&user=<?php echo urlencode($username); ?>" class="btn btn-warning">✖ Clear</a>
            <?php endif; ?>
        </form>

        <?php if($data && $data['success'] && !empty($data['data'])): ?>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($data['data'] as $student): ?>
                        <tr>
                            <td><?php echo $student['id']; ?></td>
                            <td><?php echo htmlspecialchars($student['name']); ?></td>
                            <td><?php echo htmlspecialchars($student['email']); ?></td>
                            <td><?php echo htmlspecialchars($student['course']); ?></td>
                            <td>
                                <a href="edit.php?id=<?php echo $student['id']; ?>&logged_in=1&user=<?php echo urlencode($username); ?>" class="btn btn-warning btn-small">Edit</a>
                                <a href="delete.php?id=<?php echo $student['id']; ?>&logged_in=1&user=<?php echo urlencode($username); ?>" class="btn btn-danger btn-small" onclick="return confirm('Delete this student?')">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if($data['total_pages'] > 1): ?>
            <div class="pagination">
                <?php if($page > 1): ?>
                    <a href="?page=<?php echo $page-1; ?>&search=<?php echo urlencode($search); ?>&logged_in=1&user=<?php echo urlencode($username); ?>">« Previous</a>
                <?php endif; ?>
                
                <?php for($i = 1; $i <= $data['total_pages']; $i++): ?>
                    <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>&logged_in=1&user=<?php echo urlencode($username); ?>" class="<?php echo $i == $page ? 'active' : ''; ?>"><?php echo $i; ?></a>
                <?php endfor; ?>
                
                <?php if($page < $data['total_pages']): ?>
                    <a href="?page=<?php echo $page+1; ?>&search=<?php echo urlencode($search); ?>&logged_in=1&user=<?php echo urlencode($username); ?>">Next »</a>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            
            <div class="info-bar">
                📄 Page <?php echo $page; ?> of <?php echo $data['total_pages']; ?> | Total: <?php echo $data['total']; ?> students
            </div>
        <?php else: ?>
            <div class="error">
                📭 No students found. 
                <?php if($search): ?>
                    <a href="index.php?logged_in=1&user=<?php echo urlencode($username); ?>">Clear search</a>
                <?php else: ?>
                    <a href="add.php?logged_in=1&user=<?php echo urlencode($username); ?>">Add your first student</a>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Auto-hide notification after 2 seconds (only JavaScript in the whole system)
        setTimeout(function() {
            var n = document.getElementById('notification');
            if(n) n.style.display = 'none';
        }, 2000);
    </script>
</body>
</html>