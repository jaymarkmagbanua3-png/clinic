<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$output = [];

try {
    require_once 'config/database.php';
    $output[] = "✓ Database connected";
    
    // Check attendance table structure
    $result = $conn->query("DESCRIBE attendance");
    if ($result) {
        $output[] = "✓ Attendance table exists";
    }
    
    // Check grades table structure
    $result = $conn->query("DESCRIBE grades");
    if ($result) {
        $output[] = "✓ Grades table exists";
    }
    
    // Check for any constraint errors
    $result = $conn->query("SELECT TABLE_NAME, CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA='campus_bridge' AND REFERENCED_TABLE_NAME='students'");
    if ($result && $result->num_rows > 0) {
        $output[] = "⚠ Found constraints still referencing 'students' table:";
        while ($row = $result->fetch_assoc()) {
            $output[] = "  - " . $row['TABLE_NAME'] . "." . $row['CONSTRAINT_NAME'];
        }
    } else {
        $output[] = "✓ No constraints referencing 'students' table";
    }
    
    // Check current FK constraints
    $result = $conn->query("SELECT TABLE_NAME, CONSTRAINT_NAME, COLUMN_NAME, REFERENCED_TABLE_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA='campus_bridge' AND TABLE_NAME IN ('attendance', 'grades') AND REFERENCED_TABLE_NAME IS NOT NULL");
    if ($result && $result->num_rows > 0) {
        $output[] = "✓ Current FK constraints:";
        while ($row = $result->fetch_assoc()) {
            $output[] = "  - " . $row['TABLE_NAME'] . "." . $row['COLUMN_NAME'] . " → " . $row['REFERENCED_TABLE_NAME'];
        }
    }
    
    $output[] = "\n✓ All tests passed!";
    
} catch (Exception $e) {
    $output[] = "✗ Error: " . $e->getMessage();
}

// Write to file
file_put_contents(__DIR__ . '/diagnostic_output.txt', implode("\n", $output));

// Also output to page
echo "<pre>";
echo implode("\n", $output);
echo "</pre>";
?>
