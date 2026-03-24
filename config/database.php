<?php
// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Database configuration
$host = 'localhost';
$db   = 'campus_bridge';
$user = 'root';
$pass = '';

// Create connection
$conn = new mysqli($host, $user, $pass, $db);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Set charset to utf8
$conn->set_charset("utf8");

// Fix all database schema issues automatically on connection
function fixDatabaseSchema($conn) {
    // Disable foreign key checks temporarily
    @$conn->query("SET FOREIGN_KEY_CHECKS=0");
    
    // Fix attendance table
    $check = $conn->query("SHOW TABLES LIKE 'attendance'");
    if ($check && $check->num_rows > 0) {
        // Drop ALL foreign keys from attendance table to start fresh
        $result = $conn->query("SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_NAME='attendance' AND TABLE_SCHEMA='campus_bridge' AND REFERENCED_TABLE_NAME IS NOT NULL");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                @$conn->query("ALTER TABLE attendance DROP FOREIGN KEY " . $row['CONSTRAINT_NAME']);
            }
        }
        
        // Add required FK constraint on student_id
        @$conn->query("ALTER TABLE attendance ADD CONSTRAINT attendance_fk_student FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE");
    }
    
    // Fix grades table
    $check = $conn->query("SHOW TABLES LIKE 'grades'");
    if ($check && $check->num_rows > 0) {
        // Drop ALL foreign keys from grades table to start fresh
        $result = $conn->query("SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_NAME='grades' AND TABLE_SCHEMA='campus_bridge' AND REFERENCED_TABLE_NAME IS NOT NULL");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                @$conn->query("ALTER TABLE grades DROP FOREIGN KEY " . $row['CONSTRAINT_NAME']);
            }
        }
        
        // Add required FK constraint on student_id
        @$conn->query("ALTER TABLE grades ADD CONSTRAINT grades_fk_student FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE");
    }
    
    // Re-enable foreign key checks
    @$conn->query("SET FOREIGN_KEY_CHECKS=1");
}

// Run schema fix
fixDatabaseSchema($conn);

// Fix all other tables referencing students table
function fixAllStudentReferences($conn) {
    @$conn->query("SET FOREIGN_KEY_CHECKS=0");
    
    $tables = array(
        'assignment_submissions', 'attendance_summary', 'behavioral_marks',
        'grades_detailed', 'leave_requests', 'parent_student_link',
        'performance_reports', 'skill_assessments'
    );
    
    foreach ($tables as $table) {
        $check = $conn->query("SHOW TABLES LIKE '$table'");
        if ($check && $check->num_rows > 0) {
            // Drop all OLD FK referencing students table
            $result = $conn->query("SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
                                  WHERE TABLE_NAME='$table' AND TABLE_SCHEMA='campus_bridge' AND REFERENCED_TABLE_NAME='students'");
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    @$conn->query("ALTER TABLE $table DROP FOREIGN KEY " . $row['CONSTRAINT_NAME']);
                }
            }
            
            // Drop any existing FK to users if it exists (to recreate fresh)
            $result = $conn->query("SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE 
                                  WHERE TABLE_NAME='$table' AND TABLE_SCHEMA='campus_bridge' AND COLUMN_NAME='student_id' AND REFERENCED_TABLE_NAME='users'");
            if ($result && $result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    @$conn->query("ALTER TABLE $table DROP FOREIGN KEY " . $row['CONSTRAINT_NAME']);
                }
            }
            
            // Now add fresh FK constraint if student_id column exists
            $colCheck = $conn->query("SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_NAME='$table' AND COLUMN_NAME='student_id'");
            if ($colCheck && $colCheck->num_rows > 0) {
                @$conn->query("ALTER TABLE $table ADD FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE");
            }
        }
    }
    
    @$conn->query("SET FOREIGN_KEY_CHECKS=1");
}

// Run fix for all student references
fixAllStudentReferences($conn);
?>