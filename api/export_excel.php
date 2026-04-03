<?php
// Check if user is logged in
if (!isset($_COOKIE['user_logged_in']) || $_COOKIE['user_logged_in'] !== 'true') {
    header('Location: ../views/login.php');
    exit;
}

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../models/Student.php';

// Allowed courses
$allowed_courses = [
    'Health Information Systems',
    'Information Systems',
    'Business Information Systems',
    'Computer Science',
    'Computer Engineering',
    'Software Engineering',
    'Telecommunications Engineering'
];

// Get filter parameters
$course_filter = isset($_GET['course']) ? $_GET['course'] : 'all';
$search = isset($_GET['search']) ? $_GET['search'] : '';

// Get students
$student_model = new Student();
if ($course_filter != 'all' && in_array($course_filter, $allowed_courses)) {
    // Custom query for course filter
    $database = new Database();
    $conn = $database->getConnection();
    $query = "SELECT * FROM students WHERE course = ? ORDER BY id ASC";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $course_filter);
    $stmt->execute();
    $result = $stmt->get_result();
    $students = [];
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
} elseif (!empty($search)) {
    $data = $student_model->getAll(1, 9999, $search);
    $students = $data['data'] ?? [];
} else {
    $data = $student_model->getAll(1, 9999, '');
    $students = $data['data'] ?? [];
}

// Set headers for Excel download
header('Content-Type: application/vnd.ms-excel');
header('Content-Disposition: attachment; filename="students_export_' . date('Y-m-d_H-i-s') . '.xls"');
header('Cache-Control: max-age=0');

// Create HTML table for Excel
echo '<html>';
echo '<head>';
echo '<meta charset="UTF-8">';
echo '<title>Student Export - eGoRIDC</title>';
echo '</head>';
echo '<body>';

// Title and generation info
echo '<h2>eGoRIDC Student Registration System - Export Report</h2>';
echo '<p>Generated on: ' . date('F j, Y, g:i a') . '</p>';
echo '<p>Total Students: ' . count($students) . '</p>';

if ($course_filter != 'all') {
    echo '<p>Filter: Course = ' . htmlspecialchars($course_filter) . '</p>';
}
if (!empty($search)) {
    echo '<p>Search: ' . htmlspecialchars($search) . '</p>';
}

echo '<table border="1" cellpadding="5" cellspacing="0">';
echo '<thead>';
echo '<tr style="background-color: #667eea; color: white;">';
echo '<th>ID</th>';
echo '<th>Full Name</th>';
echo '<th>Email Address</th>';
echo '<th>Course</th>';
echo '<th>Registration Date</th>';
echo '</tr>';
echo '</thead>';
echo '<tbody>';

foreach ($students as $student) {
    echo '<tr>';
    echo '<td>' . $student['id'] . '</td>';
    echo '<td>' . htmlspecialchars($student['name']) . '</td>';
    echo '<td>' . htmlspecialchars($student['email']) . '</td>';
    echo '<td>' . htmlspecialchars($student['course']) . '</td>';
    echo '<td>' . date('M d, Y', strtotime($student['created_at'])) . '</td>';
    echo '</tr>';
}

echo '</tbody>';
echo '</table>';

// Summary statistics
echo '<br><br>';
echo '<h3>Summary Statistics</h3>';
$course_count = [];
foreach ($students as $student) {
    $course = $student['course'];
    $course_count[$course] = ($course_count[$course] ?? 0) + 1;
}
echo '<table border="1" cellpadding="5">';
echo '<tr><th>Course</th><th>Number of Students</th></tr>';
foreach ($course_count as $course => $count) {
    echo '<tr><td>' . htmlspecialchars($course) . '</td><td>' . $count . '</td></tr>';
}
echo '</table>';

echo '</body>';
echo '</html>';
?>