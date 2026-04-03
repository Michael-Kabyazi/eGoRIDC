<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../config/Database.php';

$database = new Database();
$conn = $database->getConnection();

$allowed_courses = [
    'Health Information Systems',
    'Information Systems',
    'Business Information Systems',
    'Computer Science',
    'Computer Engineering',
    'Software Engineering',
    'Telecommunications Engineering'
];

$result = $conn->query("SELECT COUNT(*) as total FROM students");
$total_students = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM students WHERE MONTH(created_at) = MONTH(CURRENT_DATE())");
$monthly_students = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM students WHERE WEEK(created_at) = WEEK(CURRENT_DATE())");
$weekly_students = $result->fetch_assoc()['total'];

$result = $conn->query("SELECT COUNT(*) as total FROM students WHERE DATE(created_at) = CURDATE()");
$today_students = $result->fetch_assoc()['total'];

$course_distribution = [];
foreach ($allowed_courses as $course) {
    $result = $conn->query("SELECT COUNT(*) as count FROM students WHERE course = '$course'");
    $course_distribution[] = ['course' => $course, 'count' => $result->fetch_assoc()['count']];
}

$daily_data = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $result = $conn->query("SELECT COUNT(*) as total FROM students WHERE DATE(created_at) = '$date'");
    $daily_data[] = ['date' => date('M d', strtotime($date)), 'count' => $result->fetch_assoc()['total']];
}

$recent_result = $conn->query("SELECT * FROM students ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - eGoRIDC</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📊 Dashboard</h1>
            <div class="user-info">
                Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>
                <a href="index.php" class="btn btn-primary">📋 Students</a>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>

        <div class="dashboard-stats">
            <div class="stat-card">
                <div class="label">📚 Total Students</div>
                <div class="number"><?php echo $total_students; ?></div>
            </div>
            <div class="stat-card">
                <div class="label">📅 This Month</div>
                <div class="number"><?php echo $monthly_students; ?></div>
            </div>
            <div class="stat-card">
                <div class="label">📆 This Week</div>
                <div class="number"><?php echo $weekly_students; ?></div>
            </div>
            <div class="stat-card">
                <div class="label">⭐ Today</div>
                <div class="number"><?php echo $today_students; ?></div>
            </div>
        </div>

        <div class="export-section">
            <div class="chart-title">📎 Export Data</div>
            <form method="GET" action="../api/export_excel.php" class="export-form" target="_blank">
                <div class="form-group">
                    <label>Select Course:</label>
                    <select name="course">
                        <option value="all">All Courses</option>
                        <?php foreach($allowed_courses as $course): ?>
                            <option value="<?php echo $course; ?>"><?php echo $course; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-success">📊 Export to Excel</button>
            </form>
        </div>

        <div class="grid-2">
            <div class="chart-container">
                <div class="chart-title">📊 Course Distribution</div>
                <div class="course-list">
                    <?php 
                    $max_count = $course_distribution ? max(array_column($course_distribution, 'count')) : 1;
                    foreach($course_distribution as $course): 
                        $percentage = $max_count > 0 ? ($course['count'] / $max_count) * 100 : 0;
                    ?>
                    <div class="bar-item">
                        <div class="bar-label"><?php echo $course['course']; ?></div>
                        <div class="bar" style="width: <?php echo max(5, $percentage); ?>%;">
                            <?php echo $course['count']; ?> students
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="chart-container">
                <div class="chart-title">📈 Daily Registrations</div>
                <div class="daily-chart">
                    <?php 
                    $max_daily = $daily_data ? max(array_column($daily_data, 'count')) : 1;
                    foreach($daily_data as $day): 
                        $height = $max_daily > 0 ? ($day['count'] / $max_daily) * 140 : 0;
                    ?>
                    <div class="daily-bar">
                        <div class="bar-container">
                            <div class="bar-fill" style="height: <?php echo max(4, $height); ?>px;"></div>
                        </div>
                        <div class="value"><?php echo $day['count']; ?></div>
                        <div class="label"><?php echo $day['date']; ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="chart-container">
            <div class="chart-title">🕒 Recent Students</div>
            <table class="table">
                <thead><tr><th>Name</th><th>Email</th><th>Course</th><th>Date</th></tr></thead>
                <tbody>
                    <?php while($row = $recent_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['course']); ?></td>
                        <td><?php echo date('M d, Y', strtotime($row['created_at'])); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>