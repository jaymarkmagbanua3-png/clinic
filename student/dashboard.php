<?php 
require_once '../includes/header.php';

// Get student info from users table
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ? AND role NOT IN ('admin', 'teacher', 'parent')");
if (!$stmt) {
    die("Database error: " . $conn->error);
}

$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$student) {
    echo "<div class='alert alert-warning'>Student record not found. Please contact administration.</div>";
    require_once '../includes/footer.php';
    exit;
}

// Get grades
$stmt_grades = $conn->prepare("SELECT * FROM grades WHERE student_id = ? ORDER BY quarter DESC, subject");
$stmt_grades->bind_param("i", $student['id']);
$stmt_grades->execute();
$grades = $stmt_grades->get_result()->fetch_all(MYSQLI_ASSOC) ?? array();
$stmt_grades->close();

// Get enrolled classes
$stmt_classes = $conn->prepare("SELECT DISTINCT c.id, c.class_code, c.year_level, c.section 
                                FROM student_class_enrollment sce 
                                JOIN classes c ON sce.class_id = c.id 
                                WHERE sce.student_id = ? 
                                ORDER BY c.class_code");
$stmt_classes->bind_param("i", $student['id']);
$stmt_classes->execute();
$classes = $stmt_classes->get_result()->fetch_all(MYSQLI_ASSOC) ?? array();
$stmt_classes->close();

// Get attendance
$stmt_att = $conn->prepare("SELECT * FROM attendance WHERE student_id = ? ORDER BY attendance_date DESC LIMIT 30");
$stmt_att->bind_param("i", $student['id']);
$stmt_att->execute();
$attendance = $stmt_att->get_result()->fetch_all(MYSQLI_ASSOC) ?? array();
$stmt_att->close();
?>

<h2>Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?></h2>
<p class="text-muted">User ID: <?= htmlspecialchars($student['id']) ?> | Role: <?= htmlspecialchars($student['role']) ?></p>

<?php if(count($classes) > 0): ?>
<div class="alert alert-info mt-3">
    <strong>Enrolled Classes:</strong>
    <?php foreach($classes as $class): ?>
        <span class="badge badge-primary"><?= htmlspecialchars($class['class_code']) ?> (Year <?= $class['year_level'] ?> - <?= htmlspecialchars($class['section']) ?>)</span>
    <?php endforeach; ?>
</div>
<?php else: ?>
<div class="alert alert-warning mt-3">
    <strong>No Classes Enrolled:</strong> Please contact your administrator to be enrolled in classes.
</div>
<?php endif; ?>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="card p-4">
            <h5>Recent Grades</h5>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Quarter</th>
                        <th>Score</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($grades) > 0): ?>
                        <?php foreach(array_slice($grades, 0, 5) as $grade): ?>
                        <tr>
                            <td><?= htmlspecialchars($grade['subject']) ?></td>
                            <td>Q<?= $grade['quarter'] ?></td>
                            <td><strong><?= $grade['score'] ?>/100</strong></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="3" class="text-muted text-center">No grades yet</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card p-4">
            <h5>Attendance Record</h5>
            <table class="table table-sm">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($attendance) > 0): ?>
                        <?php foreach(array_slice($attendance, 0, 5) as $att): ?>
                        <tr>
                            <td><?= htmlspecialchars($att['attendance_date']) ?></td>
                            <td><span class="status-<?= strtolower($att['status']) ?>"><?= htmlspecialchars($att['status']) ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="2" class="text-muted text-center">No attendance records yet</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>