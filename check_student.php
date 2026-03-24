<?php
require_once 'config/database.php';

$output = "";

// Check for student "kevin"
$result = $conn->query("SELECT * FROM users WHERE full_name LIKE '%kevin%' AND role NOT IN ('admin', 'teacher', 'parent')");
if ($result && $result->num_rows > 0) {
    $student = $result->fetch_assoc();
    $output .= "Student Found: " . $student['full_name'] . " (ID: " . $student['id'] . ")\n";
    
    // Check if enrolled in any classes
    $result2 = $conn->query("SELECT * FROM student_class_enrollment WHERE student_id = " . $student['id']);
    $output .= "Classes Enrolled: " . $result2->num_rows . "\n";
    
    if ($result2->num_rows > 0) {
        while ($row = $result2->fetch_assoc()) {
            $class_result = $conn->query("SELECT * FROM classes WHERE id = " . $row['class_id']);
            if ($class_result) {
                $class = $class_result->fetch_assoc();
                $class_display = isset($class['class_code']) ? $class['class_code'] : 'Class ' . $row['class_id'];
                $output .= "  - " . $class_display . " (ID: " . $row['class_id'] . ", Year: " . $row['academic_year'] . ")\n";
            }
        }
    }
    
    // Check grades
    $result3 = $conn->query("SELECT * FROM grades WHERE student_id = " . $student['id']);
    $output .= "Grades Records: " . $result3->num_rows . "\n";
    if ($result3->num_rows > 0) {
        while ($row = $result3->fetch_assoc()) {
            $output .= "  - Subject: " . $row['subject'] . ", Score: " . $row['score'] . "\n";
        }
    }
    
    // Check attendance
    $result4 = $conn->query("SELECT * FROM attendance WHERE student_id = " . $student['id']);
    $output .= "Attendance Records: " . $result4->num_rows . "\n";
    if ($result4->num_rows > 0) {
        while ($row = $result4->fetch_assoc()) {
            $output .= "  - Date: " . $row['attendance_date'] . ", Status: " . $row['status'] . "\n";
        }
    }
} else {
    $output .= "Student not found\n";
}

file_put_contents(__DIR__ . '/student_check.txt', $output);
echo $output;
?>

