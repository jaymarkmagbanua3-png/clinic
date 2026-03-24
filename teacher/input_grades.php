<?php 
require_once '../includes/header.php';

// Fix grades table schema if needed
function fixGradesTableSchema($conn) {
    // Check if grades table exists
    $check = $conn->query("SHOW TABLES LIKE 'grades'");
    if ($check && $check->num_rows > 0) {
        // Table exists, check and fix foreign keys
        $result = $conn->query("SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.REFERENTIAL_CONSTRAINTS 
                              WHERE TABLE_NAME='grades' AND REFERENCED_TABLE_NAME='students'");
        if ($result && $result->num_rows > 0) {
            // Drop the problematic foreign keys
            while ($row = $result->fetch_assoc()) {
                $conn->query("ALTER TABLE grades DROP FOREIGN KEY " . $row['CONSTRAINT_NAME']);
            }
            
            // Add correct foreign keys
            $conn->query("ALTER TABLE grades ADD FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE");
            $conn->query("ALTER TABLE grades ADD FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE SET NULL");
        }
    } else {
        // Create grades table if it doesn't exist
        $sql = "CREATE TABLE IF NOT EXISTS grades (
            id INT AUTO_INCREMENT PRIMARY KEY,
            student_id INT NOT NULL,
            teacher_id INT,
            subject VARCHAR(100),
            quarter INT,
            score DECIMAL(5, 2),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX(student_id),
            INDEX(teacher_id),
            FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
            FOREIGN KEY (teacher_id) REFERENCES users(id) ON DELETE SET NULL
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $conn->query($sql);
    }
}

// Fix grades table before processing
fixGradesTableSchema($conn);

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'] ?? '';
    $subject = $_POST['subject'] ?? '';
    $quarter = $_POST['quarter'] ?? '';
    $score = $_POST['score'] ?? '';

    if (empty($student_id) || empty($subject) || empty($quarter) || $score === '') {
        $message = "All fields are required!";
    } else {
        $stmt = $conn->prepare("INSERT INTO grades (student_id, teacher_id, subject, quarter, score) 
                               VALUES (?, ?, ?, ?, ?)");
        if ($stmt) {
            $score = floatval($score);
            $teacher_id = $_SESSION['user_id'];
            $stmt->bind_param("iisid", $student_id, $teacher_id, $subject, $quarter, $score);
            
            if ($stmt->execute()) {
                $message = "✓ Grade saved successfully!";
            } else {
                $message = "Error: " . $stmt->error;
            }
            $stmt->close();
        }
    }
}
?>

<h2>Input Grades</h2>

<?php if(!empty($message)): ?>
    <div class="alert alert-<?= strpos($message, '✓') !== false ? 'success' : 'warning' ?>"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<form method="POST" class="card p-4">
    <div class="mb-3">
        <label>Student</label>
        <select name="student_id" class="form-control" required>
            <option value="">-- Select Student --</option>
            <?php 
            // Check if student_class_enrollment table exists
            $table_check = $conn->query("SHOW TABLES LIKE 'student_class_enrollment'");
            $enrollment_table_exists = $table_check && $table_check->num_rows > 0;
            
            if ($enrollment_table_exists) {
                // Get students from teacher's classes via enrollment
                $students = $conn->query("
                    SELECT DISTINCT u.id, u.full_name, c.name as class_name 
                    FROM student_class_enrollment sce 
                    JOIN classes c ON sce.class_id = c.id 
                    JOIN users u ON sce.student_id = u.id 
                    WHERE c.class_teacher_id = " . intval($_SESSION['user_id']) . " 
                    AND u.role = 'student'
                    ORDER BY c.name, u.full_name
                ");
            } else {
                // Fallback: get all students if enrollment table doesn't exist
                $students = $conn->query("
                    SELECT id, full_name, 'All Students' as class_name 
                    FROM users 
                    WHERE role = 'student' 
                    ORDER BY full_name
                ");
            }
            
            if($students && $students->num_rows > 0):
                while($row = $students->fetch_assoc()): ?>
                    <option value="<?= $row['id'] ?>"><?= htmlspecialchars($row['full_name']) ?> <?= isset($row['class_name']) ? '(' . htmlspecialchars($row['class_name']) . ')' : '' ?></option>
                <?php endwhile;
            else: ?>
                <option value="" disabled>No students found. Please assign students to your classes first.</option>
            <?php endif; ?>
        </select>
        <?php if(!$students || $students->num_rows == 0): ?>
            <div class="alert alert-warning mt-2">
                <small><i class="fas fa-exclamation-triangle"></i> No students are currently assigned to your classes. Please contact an administrator.</small>
            </div>
        <?php endif; ?>
    </div>
    <div class="mb-3">
        <label>Subject</label>
        <input type="text" name="subject" class="form-control" placeholder="e.g., Mathematics" required>
    </div>
    <div class="mb-3">
        <label>Quarter</label>
        <select name="quarter" class="form-control" required>
            <option value="">-- Select Quarter --</option>
            <option value="1">1st Quarter</option>
            <option value="2">2nd Quarter</option>
            <option value="3">3rd Quarter</option>
            <option value="4">4th Quarter</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Score (0-100)</label>
        <input type="number" name="score" class="form-control" min="0" max="100" step="0.01" placeholder="85.5" required>
    </div>
    <button type="submit" class="btn btn-primary">Save Grade</button>
</form>

<?php require_once '../includes/footer.php'; ?>

<div class="row mt-4">
    <div class="col-md-12">
        <h4>Submitted Grades</h4>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Subject</th>
                    <th>Quarter</th>
                    <th>Score</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $grades_list = $conn->query("SELECT g.*, u.full_name FROM grades g JOIN users u ON g.student_id = u.id WHERE g.teacher_id = " . $_SESSION['user_id'] . " ORDER BY g.id DESC LIMIT 20");
                while($gr = $grades_list->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($gr['full_name']) ?></td>
                    <td><?= htmlspecialchars($gr['subject']) ?></td>
                    <td>Q<?= $gr['quarter'] ?></td>
                    <td><?= $gr['score'] ?>/100</td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>