<?php 
require_once '../includes/header.php';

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

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'] ?? '';
    $date = $_POST['date'] ?? '';
    $status = $_POST['status'] ?? '';
    $remarks = $_POST['remarks'] ?? '';

    if (empty($student_id) || empty($date) || empty($status)) {
        $message = "All fields are required!";
    } else {
        $stmt = $conn->prepare("INSERT INTO attendance (student_id, teacher_id, attendance_date, status, remarks) 
                               VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("iisss", $student_id, $_SESSION['user_id'], $date, $status, $remarks);
            
            if ($stmt->execute()) {
                $message = "✓ Attendance recorded successfully!";
            } else {
                $message = "Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $message = "Database error";
        }
    }
}

// Get all students enrolled in classes taught by this teacher
$table_check = $conn->query("SHOW TABLES LIKE 'student_class_enrollment'");
$enrollment_table_exists = $table_check && $table_check->num_rows > 0;

if ($enrollment_table_exists) {
    $students_result = $conn->query("
        SELECT DISTINCT u.id, u.full_name, c.name as class_name, sce.class_id
        FROM student_class_enrollment sce
        JOIN classes c ON sce.class_id = c.id
        JOIN users u ON sce.student_id = u.id
        WHERE c.class_teacher_id = " . intval($_SESSION['user_id']) . " 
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

?>

<h2>Mark Attendance</h2>

<?php if(!empty($message)): ?>
    <div class="alert alert-<?= strpos($message, '✓') !== false ? 'success' : 'warning' ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="POST" class="card p-4">
    <div class="mb-3">
        <label>Student</label>
        <select name="student_id" class="form-control" required>
            <option value="">-- Select Student --</option>
            <?php if($students_result && $students_result->num_rows > 0): ?>
                <?php while($row = $students_result->fetch_assoc()): ?>
                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['full_name']) ?> (ID: <?= $row['id'] ?>)</option>
                <?php endwhile; ?>
            <?php else: ?>
                <option value="">No students enrolled yet</option>
            <?php endif; ?>
        </select>
    </div>
    <div class="mb-3">
        <label>Date</label>
        <input type="date" name="date" class="form-control" value="<?= date('Y-m-d') ?>" required>
    </div>
    <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control" required>
            <option value="">-- Select Status --</option>
            <option value="Present">Present</option>
            <option value="Absent">Absent</option>
            <option value="Late">Late</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Remarks (optional)</label>
        <input type="text" name="remarks" class="form-control" placeholder="Add remarks">
    </div>
    <button type="submit" class="btn btn-primary">Save Attendance</button>
</form>

<div class="row mt-4">
    <div class="col-md-12">
        <h4>Recent Attendance Records</h4>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $recent = $conn->query("SELECT a.*, u.full_name FROM attendance a JOIN users u ON a.student_id = u.id WHERE a.teacher_id = " . $_SESSION['user_id'] . " ORDER BY a.attendance_date DESC LIMIT 20");
                while($rec = $recent->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($rec['full_name']) ?></td>
                    <td><?= $rec['attendance_date'] ?></td>
                    <td><span class="status-<?= strtolower($rec['status']) ?>"><?= $rec['status'] ?></span></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>