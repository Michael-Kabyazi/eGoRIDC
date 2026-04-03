<?php
// Generate 1000 students for testing
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="students_1000.csv"');

$courses = [
    'Computer Science',
    'Business Administration',
    'Engineering',
    'Medicine',
    'Law',
    'Mathematics',
    'Physics',
    'Chemistry',
    'Biology',
    'Economics',
    'Psychology',
    'Sociology',
    'History',
    'English Literature',
    'Political Science',
    'Philosophy',
    'Art History',
    'Music',
    'Theater',
    'Anthropology'
];

$first_names = [
    'John', 'Jane', 'Michael', 'Emily', 'David', 'Sarah', 'James', 'Lisa', 'Robert', 'Maria',
    'William', 'Jennifer', 'Richard', 'Patricia', 'Joseph', 'Linda', 'Thomas', 'Elizabeth', 'Charles', 'Barbara',
    'Christopher', 'Susan', 'Daniel', 'Jessica', 'Matthew', 'Karen', 'Anthony', 'Nancy', 'Donald', 'Betty',
    'Mark', 'Helen', 'Paul', 'Sandra', 'Steven', 'Donna', 'Andrew', 'Carol', 'Kenneth', 'Ruth',
    'Joshua', 'Sharon', 'Kevin', 'Michelle', 'Brian', 'Laura', 'George', 'Sarah', 'Edward', 'Kimberly'
];

$last_names = [
    'Smith', 'Johnson', 'Williams', 'Brown', 'Jones', 'Garcia', 'Miller', 'Davis', 'Rodriguez', 'Martinez',
    'Hernandez', 'Lopez', 'Gonzalez', 'Wilson', 'Anderson', 'Thomas', 'Taylor', 'Moore', 'Jackson', 'Martin',
    'Lee', 'Perez', 'Thompson', 'White', 'Harris', 'Sanchez', 'Clark', 'Ramirez', 'Lewis', 'Robinson',
    'Walker', 'Young', 'Allen', 'King', 'Wright', 'Scott', 'Torres', 'Nguyen', 'Hill', 'Flores',
    'Green', 'Adams', 'Nelson', 'Baker', 'Hall', 'Rivera', 'Campbell', 'Mitchell', 'Carter', 'Roberts'
];

$domains = ['gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com', 'example.com', 'test.com', 'demo.com'];

// Write CSV header
echo "name,email,course\n";

// Generate 1000 records
for ($i = 1; $i <= 1000; $i++) {
    $first_name = $first_names[array_rand($first_names)];
    $last_name = $last_names[array_rand($last_names)];
    $name = $first_name . ' ' . $last_name;
    
    $domain = $domains[array_rand($domains)];
    $email = strtolower($first_name . '.' . $last_name . $i . '@' . $domain);
    
    $course = $courses[array_rand($courses)];
    
    echo "\"$name\",\"$email\",\"$course\"\n";
}

echo "\n// Generated " . number_format($i-1) . " records";
?>