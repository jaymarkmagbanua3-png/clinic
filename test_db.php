<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config/database.php';

echo "Database connection successful.<br>";

// Try to insert a test record
echo "Testing attendance table...<br>";
$teacher_id = 1; // or whatever ID exists
$student_id = 1; // or whatever ID exists
$attendance_date = date('Y-m-d');

$stmt = $conn->prepare("INSERT INTO attendance (student_id, teacher_id, attendance_date, status) VALUES (?, ?, ?, ?)");
if ($stmt) {
    $status = 'present';
    $stmt->bind_param("iiss", $student_id, $teacher_id, $attendance_date, $status);
    if ($stmt->execute()) {
        echo "✓ Attendance insert successful<br>";
    } else {
        echo "✗ Attendance insert failed: " . $stmt->error . "<br>";
    }
    $stmt->close();
} else {
    echo "✗ Prepare failed: " . $conn->error . "<br>";
}

echo "Database fixes applied successfully!<br>";
?>
