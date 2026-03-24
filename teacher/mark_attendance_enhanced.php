<?php
session_start();
require_once '../config/database.php';
require_once '../includes/utilities.php';

// Check if teacher is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'teacher') {
    header("Location: login.php");
    exit;
}

$teacher_id = $_SESSION['user_id'];
$message = '';
$error = '';

// Fix attendance table schema if needed
function fixAttendanceTableSchema($conn) {
    // Check if attendance table exists
    $check = $conn->query("SHOW TABLES LIKE 'attendance'");
    if (!$check || $check->num_rows === 0) {
        // Create attendance table with correct schema
        $sql = "CREATE TABLE IF NOT EXISTS attendance (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id INT NOT NULL,
            teacher_id INT,
            attendance_date DATE NOT NULL,
            status VARCHAR(50),
            remarks TEXT,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX(student_id),
            INDEX(teacher_id),
            INDEX(attendance_date),
            FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $conn->query($sql);
    } else {
        // Table exists, check and fix foreign keys
        $result = $conn->query("SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.REFERENTIAL_CONSTRAINTS 
                              WHERE TABLE_NAME='attendance' AND REFERENCED_TABLE_NAME='students'");
        if ($result && $result->num_rows > 0) {
            // Drop the problematic foreign key
            $constraint = $result->fetch_assoc();
            $conn->query("ALTER TABLE attendance DROP FOREIGN KEY " . $constraint['CONSTRAINT_NAME']);
            
            // Add correct foreign key
            $conn->query("ALTER TABLE attendance ADD FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE");
        }
    }
}

// Fix attendance table before processing
fixAttendanceTableSchema($conn);

// Get students taught by this teacher (from student_class_enrollment)
$table_check = $conn->query("SHOW TABLES LIKE 'student_class_enrollment'");
$enrollment_table_exists = $table_check && $table_check->num_rows > 0;

if ($enrollment_table_exists) {
    $students_result = $conn->query("
        SELECT DISTINCT u.id, u.full_name, c.name as class_name, sce.class_id
        FROM student_class_enrollment sce
        JOIN classes c ON sce.class_id = c.id
        JOIN users u ON sce.student_id = u.id
        WHERE c.class_teacher_id = " . intval($teacher_id) . " 
        AND u.role = 'student'
        ORDER BY c.name, u.full_name
    ");
} else {
    // Fallback: get all students
    $students_result = $conn->query("
        SELECT id, full_name, 'All Students' as class_name, 0 as class_id
        FROM users
        WHERE role = 'student'
        ORDER BY full_name
    ");
}
$students = $students_result ? $students_result->fetch_all(MYSQLI_ASSOC) : [];

// Handle attendance marking
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['mark_attendance'])) {
    $attendance_date = $_POST['attendance_date'];
    $year = date('Y');
    
    foreach ($students as $student) {
        $student_id = $student['id'];
        $status = $_POST["status_$student_id"] ?? 'Absent';
        
        // Check if attendance already marked for this date
        $stmt = $conn->prepare("SELECT id FROM attendance WHERE student_id = ? AND attendance_date = ?");
        $stmt->bind_param("is", $student_id, $attendance_date);
        $stmt->execute();
        $existing = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        
        if ($existing) {
            // Update existing
            $stmt = $conn->prepare("UPDATE attendance SET status = ?, teacher_id = ? WHERE student_id = ? AND attendance_date = ?");
            $stmt->bind_param("siis", $status, $teacher_id, $student_id, $attendance_date);
        } else {
            // Insert new
            $stmt = $conn->prepare("INSERT INTO attendance (student_id, teacher_id, attendance_date, status, created_at) VALUES (?, ?, ?, ?, NOW())");
            $stmt->bind_param("iiss", $student_id, $teacher_id, $attendance_date, $status);
        }
        
        if ($stmt->execute()) {
            logAudit($teacher_id, 'MARK_ATTENDANCE', 'attendance', $student_id, null, array('status' => $status, 'date' => $attendance_date), $conn);
        }
        $stmt->close();
    }
    
    // Calculate attendance percentage for this month
    $month = date('m', strtotime($attendance_date));
    $year = date('Y', strtotime($attendance_date));
    foreach ($students as $student) {
        calculateAttendancePercentage($student['id'], $conn, $month, $year);
    }
    
    $message = "Attendance marked successfully for " . date('F d, Y', strtotime($attendance_date));
}

// Get attendance data for selected date
$selected_date = $_GET['date'] ?? date('Y-m-d');
$attendance_data = array();

$stmt = $conn->prepare("
    SELECT student_id, status FROM attendance 
    WHERE teacher_id = ? AND attendance_date = ?
");
$stmt->bind_param("is", $teacher_id, $selected_date);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $attendance_data[$row['student_id']] = $row['status'];
}
$stmt->close();

// Get attendance summary
$attendance_summary = array();
foreach ($students as $student) {
    $stmt = $conn->prepare("
        SELECT 
            COUNT(*) as total_days,
            SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) as present_days,
            SUM(CASE WHEN status = 'Absent' THEN 1 ELSE 0 END) as absent_days,
            ROUND((SUM(CASE WHEN status = 'Present' THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) as percentage
        FROM attendance
        WHERE student_id = ? AND YEAR(attendance_date) = YEAR(CURDATE())
    ");
    $stmt->bind_param("i", $student['id']);
    $stmt->execute();
    $summary = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    $attendance_summary[$student['id']] = $summary;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Bridge - Mark Attendance</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f5f5f5; padding: 20px 0; }
        .navbar-custom { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .card { box-shadow: 0 2px 10px rgba(0,0,0,0.1); border: none; }
        .attendance-table { margin-top: 20px; }
        .status-present { background: #d4edda; color: #155724; padding: 8px 12px; border-radius: 5px; font-weight: bold; }
        .status-absent { background: #f8d7da; color: #721c24; padding: 8px 12px; border-radius: 5px; font-weight: bold; }
        .stat-card { text-align: center; padding: 15px; background: white; border-radius: 10px; margin-bottom: 10px; }
        .attendance-row { padding: 15px; border-bottom: 1px solid #ddd; background: white; margin-bottom: 10px; border-radius: 5px; }
        .attendance-row.present { border-left: 5px solid #28a745; }
        .attendance-row.absent { border-left: 5px solid #dc3545; }
    </style>
</head>
<body>

<nav class="navbar-custom navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">Campus Bridge - Attendance</a>
        <a href="dashboard.php" class="btn btn-light btn-sm ms-auto">← Back to Dashboard</a>
    </div>
</nav>

<div class="container">
    <?php if ($message): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle"></i> <?php echo htmlspecialchars($error); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card p-4">
                <h3 class="mb-4">📋 Mark Student Attendance</h3>
                
                <form method="POST" class="mb-4">
                    <div class="row">
                        <div class="col-md-4">
                            <label class="form-label">Attendance Date</label>
                            <input type="date" name="attendance_date" class="form-control" value="<?php echo $selected_date; ?>" required>
                        </div>
                        <div class="col-md-2">
                            <label class="form-label">&nbsp;</label>
                            <button type="button" class="btn btn-secondary w-100" onclick="document.location='?date=' + document.querySelector('input[name=attendance_date]').value">
                                <i class="fas fa-search"></i> View
                            </button>
                        </div>
                    </div>
                </form>

                <h5 class="mb-3">Date: <?php echo date('l, F d, Y', strtotime($selected_date)); ?></h5>

                <form method="POST" class="attendance-table">
                    <input type="hidden" name="attendance_date" value="<?php echo $selected_date; ?>">
                    
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th>Student Name</th>
                                    <th>Student ID</th>
                                    <th>Class</th>
                                    <th>This Year %</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($students as $student): ?>
                                    <?php 
                                    $summary = $attendance_summary[$student['id']] ?? array('percentage' => 0);
                                    $current_status = $attendance_data[$student['id']] ?? 'Absent';
                                    ?>
                                    <tr>
                                        <td><?php echo htmlspecialchars($student['full_name']); ?></td>
                                        <td><code><?php echo $student['id']; ?></code></td>
                                        <td><?php echo htmlspecialchars($student['class_name'] ?? 'N/A'); ?></td>
                                        <td>
                                            <span class="badge bg-info">
                                                <?php echo round($summary['percentage'] ?? 0, 1); ?>%
                                            </span>
                                        </td>
                                        <td>
                                            <select name="status_<?php echo $student['id']; ?>" class="form-select form-select-sm" style="max-width: 150px;">
                                                <option value="Present" <?php echo ($current_status == 'Present') ? 'selected' : ''; ?>>✅ Present</option>
                                                <option value="Absent" <?php echo ($current_status == 'Absent') ? 'selected' : ''; ?>>❌ Absent</option>
                                                <option value="Late" <?php echo ($current_status == 'Late') ? 'selected' : ''; ?>>⏰ Late</option>
                                                <option value="Excused" <?php echo ($current_status == 'Excused') ? 'selected' : ''; ?>>📝 Excused</option>
                                            </select>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        <button type="submit" name="mark_attendance" class="btn btn-success btn-lg w-100">
                            <i class="fas fa-save"></i> Save Attendance Record
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Attendance Summary Cards -->
    <div class="row">
        <div class="col-md-12">
            <h4 class="mb-3">📊 This Year's Attendance Summary</h4>
        </div>
        <?php foreach ($students as $student): ?>
            <?php $summary = $attendance_summary[$student['id']] ?? array('total_days' => 0, 'present_days' => 0, 'percentage' => 0); ?>
            <div class="col-md-6 col-lg-4 mb-3">
                <div class="stat-card">
                    <h6><?php echo htmlspecialchars($student['full_name']); ?></h6>
                    <p class="small text-muted mb-2">ID: <?php echo $student['id']; ?> | <?php echo htmlspecialchars($student['class_name'] ?? 'N/A'); ?></p>
                    <div class="mb-2">
                        <span class="badge bg-success">Present: <?php echo $summary['present_days'] ?? 0; ?></span>
                        <span class="badge bg-danger">Absent: <?php echo $summary['absent_days'] ?? 0; ?></span>
                    </div>
                    <div class="progress mb-2" style="height: 25px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: <?php echo $summary['percentage'] ?? 0; ?>%;" aria-valuenow="<?php echo $summary['percentage'] ?? 0; ?>" aria-valuemin="0" aria-valuemax="100">
                            <?php echo round($summary['percentage'] ?? 0, 1); ?>%
                        </div>
                    </div>
                    <small class="text-muted">Total Days: <?php echo $summary['total_days'] ?? 0; ?></small>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
