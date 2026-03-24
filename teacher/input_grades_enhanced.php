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
    }
}

// Fix grades table before processing
fixGradesTableSchema($conn);

// Get all subjects
$subjects_result = $conn->query("SELECT id, name, code FROM subjects ORDER BY name");
$subjects = $subjects_result->fetch_all(MYSQLI_ASSOC);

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

// Handle Adding/Updating Grades
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_grade'])) {
    $student_id = $_POST['student_id'];
    $subject_id = $_POST['subject_id'];
    $assessment_type = $_POST['assessment_type'];
    $score = $_POST['score'];
    $total_score = $_POST['total_score'] ?? 100;
    $semester = $_POST['semester'] ?? 1;
    $year = date('Y');
    
    if (empty($student_id) || empty($subject_id) || empty($score) || empty($assessment_type)) {
        $error = "All fields are required";
    } else if ($score < 0 || $score > $total_score) {
        $error = "Score must be between 0 and $total_score";
    } else {
        $stmt = $conn->prepare("
            INSERT INTO grades_detailed (student_id, teacher_id, subject_id, assessment_type, score, total_score, semester, academic_year)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("iiisddii", $student_id, $teacher_id, $subject_id, $assessment_type, $score, $total_score, $semester, $year);
        
        if ($stmt->execute()) {
            $message = "Grade recorded successfully!";
            logAudit($teacher_id, 'ADD_GRADE', 'grades_detailed', $stmt->insert_id, null, array('score' => $score), $conn);
        } else {
            $error = "Error recording grade: " . $conn->error;
        }
        $stmt->close();
    }
}

// Handle Setting Grade Weights
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['set_weights'])) {
    $subject_id = $_POST['subject_id'];
    $semester = $_POST['semester'] ?? 1;
    
    // Clear existing weights
    $stmt = $conn->prepare("DELETE FROM grade_weights WHERE teacher_id = ? AND subject_id = ? AND semester = ?");
    $stmt->bind_param("iii", $teacher_id, $subject_id, $semester);
    $stmt->execute();
    $stmt->close();
    
    // Add new weights
    $assessment_types = ['Exam', 'Quiz', 'Project', 'Midterm', 'Final'];
    $total_weight = 0;
    
    foreach ($assessment_types as $type) {
        if (isset($_POST["weight_$type"]) && !empty($_POST["weight_$type"])) {
            $weight = (float)$_POST["weight_$type"];
            $total_weight += $weight;
            
            $stmt = $conn->prepare("
                INSERT INTO grade_weights (teacher_id, subject_id, assessment_type, weight_percentage, semester, academic_year)
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $year = date('Y');
            $stmt->bind_param("iisidi", $teacher_id, $subject_id, $type, $weight, $semester, $year);
            $stmt->execute();
            $stmt->close();
        }
    }
    
    if ($total_weight != 100) {
        $error = "Total weight must equal 100%. Current: $total_weight%";
    } else {
        $message = "Grade weights updated successfully!";
    }
}

// Get current weights
$selected_subject = $_GET['subject_id'] ?? ($subjects[0]['id'] ?? null);
$weights = array();
if ($selected_subject) {
    $stmt = $conn->prepare("SELECT assessment_type, weight_percentage FROM grade_weights WHERE teacher_id = ? AND subject_id = ? LIMIT 1");
    $stmt->bind_param("ii", $teacher_id, $selected_subject);
    $stmt->execute();
    $weights_result = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    foreach ($weights_result as $w) {
        $weights[$w['assessment_type']] = $w['weight_percentage'];
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Bridge - Input  Grades</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f5f5f5; padding: 20px 0; }
        .card { box-shadow: 0 2px 10px rgba(0,0,0,0.1); border: none; }
        .navbar-custom { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    </style>
</head>
<body>

<nav class="navbar-custom navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">Campus Bridge - Grades</a>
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

    <!-- Tabs Navigation -->
    <ul class="nav nav-tabs mb-4" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" data-bs-toggle="tab" href="#add-grade"><i class="fas fa-plus-circle"></i> Add Grade</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#set-weights"><i class="fas fa-balance-scale"></i> Set Grade Weights</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="tab" href="#view-grades"><i class="fas fa-list"></i> View Grades</a>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content">
        <!-- Add Grade Tab -->
        <div class="tab-pane fade show active" id="add-grade">
            <div class="card p-4">
                <h4 class="mb-4">📝 Record Student Grade</h4>
                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Student</label>
                            <select name="student_id" class="form-select" required>
                                <option value="">Select Student</option>
                                <?php foreach ($students as $student): ?>
                                    <option value="<?php echo $student['id']; ?>">
                                        <?php echo htmlspecialchars($student['full_name']); ?> (<?php echo htmlspecialchars($student['class_name'] ?? 'N/A'); ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Subject</label>
                            <select name="subject_id" class="form-select" required>
                                <option value="">Select Subject</option>
                                <?php foreach ($subjects as $subject): ?>
                                    <option value="<?php echo $subject['id']; ?>">
                                        <?php echo htmlspecialchars($subject['name']); ?> (<?php echo $subject['code']; ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Assessment Type</label>
                            <select name="assessment_type" class="form-select" required>
                                <option value="">Select Type</option>
                                <option value="Exam">Exam</option>
                                <option value="Quiz">Quiz</option>
                                <option value="Project">Project</option>
                                <option value="Midterm">Midterm</option>
                                <option value="Final">Final</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Score</label>
                            <input type="number" name="score" class="form-control" step="0.01" min="0" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label">Total Score</label>
                            <input type="number" name="total_score" class="form-control" step="0.01" value="100" min="1">
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Semester</label>
                        <select name="semester" class="form-select">
                            <option value="1">Semester 1</option>
                            <option value="2">Semester 2</option>
                        </select>
                    </div>

                    <button type="submit" name="add_grade" class="btn btn-primary btn-lg w-100">
                        <i class="fas fa-save"></i> Record Grade
                    </button>
                </form>
            </div>
        </div>

        <!-- Set Weights Tab -->
        <div class="tab-pane fade" id="set-weights">
            <div class="card p-4">
                <h4 class="mb-4">⚖️ Set Grade Assessment Weights</h4>
                <p class="text-muted">Configure how much each assessment type counts towards final grade (must total 100%)</p>
                
                <form method="POST">
                    <div class="mb-4">
                        <label class="form-label">Subject</label>
                        <select name="subject_id" class="form-select" onchange="window.location='?subject_id='+this.value">
                            <option value="">Select Subject</option>
                            <?php foreach ($subjects as $subject): ?>
                                <option value="<?php echo $subject['id']; ?>" <?php echo ($subject['id'] == $selected_subject) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($subject['name']); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <?php if ($selected_subject): ?>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Exam Weight (%)</label>
                                    <input type="number" name="weight_Exam" class="form-control" min="0" max="100" step="0.01" value="<?php echo $weights['Exam'] ?? 40; ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Quiz Weight (%)</label>
                                    <input type="number" name="weight_Quiz" class="form-control" min="0" max="100" step="0.01" value="<?php echo $weights['Quiz'] ?? 20; ?>">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Project Weight (%)</label>
                                    <input type="number" name="weight_Project" class="form-control" min="0" max="100" step="0.01" value="<?php echo $weights['Project'] ?? 20; ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Midterm Weight (%)</label>
                                    <input type="number" name="weight_Midterm" class="form-control" min="0" max="100" step="0.01" value="<?php echo $weights['Midterm'] ?? 0; ?>">
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Final Weight (%)</label>
                                    <input type="number" name="weight_Final" class="form-control" min="0" max="100" step="0.01" value="<?php echo $weights['Final'] ?? 20; ?>">
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info">
                            <strong>Note:</strong> The sum of all weights must equal 100% for proper grade calculation.
                        </div>

                        <button type="submit" name="set_weights" class="btn btn-success btn-lg w-100">
                            <i class="fas fa-cog"></i> Save Weight Configuration
                        </button>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- View Grades Tab -->
        <div class="tab-pane fade" id="view-grades">
            <div class="card p-4">
                <h4 class="mb-4">📊 Recent Grades Recorded</h4>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Student</th>
                                <th>Subject</th>
                                <th>Assessment</th>
                                <th>Score</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            // Check if students table exists
                            $students_table_check = $conn->query("SHOW TABLES LIKE 'students'");
                            $students_table_exists = $students_table_check && $students_table_check->num_rows > 0;
                            
                            if ($students_table_exists) {
                                $recent_grades = $conn->query("
                                    SELECT gd.*, u.full_name, s.name as subject_name
                                    FROM grades_detailed gd
                                    JOIN students st ON gd.student_id = st.id
                                    JOIN users u ON st.user_id = u.id
                                    JOIN subjects s ON gd.subject_id = s.id
                                    WHERE gd.teacher_id = $teacher_id
                                    ORDER BY gd.created_at DESC
                                    LIMIT 20
                                ");
                            } else {
                                // Fallback: join directly with users
                                $recent_grades = $conn->query("
                                    SELECT gd.*, u.full_name, s.name as subject_name
                                    FROM grades_detailed gd
                                    JOIN users u ON gd.student_id = u.id
                                    LEFT JOIN subjects s ON gd.subject_id = s.id
                                    WHERE gd.teacher_id = $teacher_id
                                    ORDER BY gd.created_at DESC
                                    LIMIT 20
                                ");
                            }
                            
                            if ($recent_grades && $recent_grades->num_rows > 0):
                                while ($grade = $recent_grades->fetch_assoc()): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($grade['full_name']); ?></td>
                                    <td><?php echo htmlspecialchars($grade['subject_name'] ?? 'N/A'); ?></td>
                                    <td><?php echo htmlspecialchars($grade['assessment_type']); ?></td>
                                    <td><strong><?php echo $grade['score']; ?>/<?php echo $grade['total_score']; ?></strong></td>
                                    <td><?php echo date('M d, Y', strtotime($grade['created_at'])); ?></td>
                                </tr>
                            <?php 
                                endwhile;
                            else:
                            ?>
                                <tr>
                                    <td colspan="5" class="text-center text-muted">No grades recorded yet</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
