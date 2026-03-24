<?php
require_once 'config/database.php';

$output = "Database test results:\n";

// Test 1: Check constraints referencing students
$result = $conn->query("SELECT TABLE_NAME, CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
                        WHERE TABLE_SCHEMA='campus_bridge' AND REFERENCED_TABLE_NAME='students'");
if ($result && $result->num_rows > 0) {
    $output .= "❌ Still found constraints referencing 'students' table:\n";
    while ($row = $result->fetch_assoc()) {
        $output .= "  - {$row['TABLE_NAME']}.{$row['CONSTRAINT_NAME']}\n";
    }
} else {
    $output .= "✅ No constraints referencing 'students' table\n";
}

// Test 2: Test attendance insert
$output .= "\nTesting attendance insert...\n";
$result = $conn->query("SELECT COUNT(*) as cnt FROM users LIMIT 1");
$row = $result->fetch_assoc();

if ($row['cnt'] > 0) {
    $result = $conn->query("SELECT id FROM users LIMIT 1");
    $user = $result->fetch_assoc();
    $user_id = $user['id'];
    
    $stmt = $conn->prepare("INSERT INTO attendance (student_id, teacher_id, attendance_date, status) VALUES (?, ?, ?, ?)");
    if ($stmt) {
        $date = date('Y-m-d');
        $status = 'present';
        $stmt->bind_param("iiss", $user_id, $user_id, $date, $status);
        if ($stmt->execute()) {
            $output .= "✅ Attendance insert successful\n";
        } else {
            $output .= "❌ Attendance insert failed: " . $stmt->error . "\n";
        }
        $stmt->close();
    } else {
        $output .= "❌ Prepare failed: " . $conn->error . "\n";
    }
} else {
    $output .= "⚠ No users in database\n";
}

file_put_contents(__DIR__ . '/test_results.txt', $output);
echo $output;
?>
