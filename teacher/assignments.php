<?php
session_start();

// Check if teacher is logged in
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? null) !== 'teacher') {
    header("Location: ../login.php");
    exit();
}

require_once '../config/database.php';

$teacher_id = $_SESSION['user_id'];

// Get active tab from URL or default to 'create'
$active_tab = $_GET['tab'] ?? 'create';

// Check if database tables exist
$check_tables = $conn->query("SHOW TABLES LIKE 'assignments'");
if ($check_tables->num_rows == 0) {
    echo "<div class='alert alert-danger'><strong>Error:</strong> Database not initialized. <a href='../setup_complete_features.php'>Run Setup</a></div>";
    exit;
}

// Handle assignment creation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'create_assignment') {
    $class_id = intval($_POST['class_id'] ?? 0);
    $subject_id = intval($_POST['subject_id'] ?? 0);
    $title = htmlspecialchars($_POST['title'] ?? '');
    $description = htmlspecialchars($_POST['description'] ?? '');
    $due_date = $_POST['due_date'] ?? '';
    $max_score = intval($_POST['max_score'] ?? 100);
    $assignment_type = $_POST['assignment_type'] ?? 'Homework';
    
    if (empty($title) || empty($due_date) || $class_id <= 0) {
        $error_msg = "❌ Please fill all required fields!";
    } else {
        $stmt = $conn->prepare("
            INSERT INTO assignments (teacher_id, class_id, subject_id, title, description, due_date, max_score, assignment_type)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        if ($stmt) {
            $stmt->bind_param("iissssis", $teacher_id, $class_id, $subject_id, $title, $description, $due_date, $max_score, $assignment_type);
            
            if ($stmt->execute()) {
                $assignment_id = $stmt->insert_id;
                // Log audit
                $conn->query("INSERT INTO audit_log (user_id, action, table_name, record_id) VALUES ($teacher_id, 'Created assignment: $title', 'assignments', $assignment_id)");
                $success_msg = "✅ Assignment created successfully!";
            } else {
                $error_msg = "❌ Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error_msg = "❌ Database error: " . $conn->error;
        }
    }
}

// Handle grade submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'grade_assignment') {
    $submission_id = intval($_POST['submission_id'] ?? 0);
    $score = intval($_POST['score'] ?? 0);
    $feedback = htmlspecialchars($_POST['feedback'] ?? '');
    
    if ($submission_id > 0 && $score >= 0) {
        $stmt = $conn->prepare("
            UPDATE assignment_submissions 
            SET score = ?, feedback = ?, status = 'Reviewed', graded_at = NOW()
            WHERE id = ?
        ");
        
        if ($stmt) {
            $stmt->bind_param("iisi", $score, $feedback, $submission_id);
            
            if ($stmt->execute()) {
                $success_msg = "✅ Assignment graded successfully!";
            } else {
                $error_msg = "❌ Error: " . $stmt->error;
            }
            $stmt->close();
        } else {
            $error_msg = "❌ Database error: " . $conn->error;
        }
    } else {
        $error_msg = "❌ Invalid submission or score!";
    }
}

$current_year = date('Y');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher - Assignment Management</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .assignment-container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #ddd;
        }
        .tabs button {
            padding: 10px 20px;
            border: none;
            background: #f0f0f0;
            cursor: pointer;
            font-size: 16px;
        }
        .tabs button.active {
            background: #2196F3;
            color: white;
            border-radius: 4px 4px 0 0;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        .form-group button {
            background: #2196F3;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .form-group button:hover {
            background: #0b7dda;
        }
        .alert {
            padding: 12px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .alert.success {
            background: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
        }
        .alert.error {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th,
        table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        table th {
            background: #f0f0f0;
            font-weight: bold;
        }
        table tr:hover {
            background: #f5f5f5;
        }
        .btn-small {
            padding: 6px 12px;
            font-size: 14px;
            margin-right: 5px;
            text-decoration: none;
            background: #2196F3;
            color: white;
            border-radius: 3px;
            display: inline-block;
        }
        .btn-small:hover {
            background: #0b7dda;
        }
        .assignment-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 15px;
            margin-bottom: 15px;
        }
        .badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: bold;
        }
        .badge.pending {
            background: #ffc107;
            color: black;
        }
        .badge.submitted {
            background: #17a2b8;
            color: white;
        }
        .badge.reviewed {
            background: #28a745;
            color: white;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
            .tabs {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="assignment-container">
        <h2>📝 Assignment Management</h2>
        
        <?php if (isset($success_msg)) echo "<div class='alert success'>$success_msg</div>"; ?>
        <?php if (isset($error_msg)) echo "<div class='alert error'>$error_msg</div>"; ?>
        
        <div class="tabs">
            <button class="tab-btn active" onclick="switchTab('create')">➕ Create Assignment</button>
            <button class="tab-btn" onclick="switchTab('submissions')">📊 View Submissions</button>
            <button class="tab-btn" onclick="switchTab('grade')">✏️ Grade Assignments</button>
        </div>
        
        <!-- CREATE ASSIGNMENT TAB -->
        <div id="create" class="tab-content active">
            <h3>Create New Assignment</h3>
            <form method="POST" style="background: white; padding: 20px; border-radius: 4px; border: 1px solid #ddd;">
                <input type="hidden" name="action" value="create_assignment">
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Select Class *</label>
                        <select name="class_id" required>
                            <option value="">Choose a Class</option>
                            <?php
                            // Check if teacher_subject_assignment table exists
                            $tsa_check = $conn->query("SHOW TABLES LIKE 'teacher_subject_assignment'");
                            $tsa_exists = $tsa_check && $tsa_check->num_rows > 0;
                            
                            if ($tsa_exists) {
                                // Try to get classes from teacher_subject_assignment
                                $classes = $conn->query("
                                    SELECT DISTINCT c.id, c.name
                                    FROM classes c
                                    JOIN teacher_subject_assignment tsa ON c.id = tsa.class_id
                                    WHERE tsa.teacher_id = $teacher_id AND c.academic_year = $current_year
                                    ORDER BY c.grade_level, c.section
                                ");
                            }
                            
                            // If no results or table doesn't exist, fallback to classes where teacher is class_teacher
                            if (!$tsa_exists || !$classes || $classes->num_rows == 0) {
                                $classes = $conn->query("
                                    SELECT c.id, c.name
                                    FROM classes c
                                    WHERE c.class_teacher_id = $teacher_id AND c.academic_year = $current_year
                                    ORDER BY c.grade_level, c.section
                                ");
                            }
                            
                            // If still no results, show all classes as last resort
                            if (!$classes || $classes->num_rows == 0) {
                                $classes = $conn->query("
                                    SELECT c.id, c.name
                                    FROM classes c
                                    WHERE c.academic_year = $current_year
                                    ORDER BY c.grade_level, c.section
                                ");
                            }
                            
                            if ($classes && $classes->num_rows > 0) {
                                while ($class = $classes->fetch_assoc()) {
                                    echo "<option value='{$class['id']}'>{$class['name']}</option>";
                                }
                            } else {
                                echo "<option value='' disabled>No classes available</option>";
                            }
                            ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Select Subject *</label>
                        <select name="subject_id" required>
                            <option value="">Choose a Subject</option>
                            <?php
                            // Check if teacher_subject_assignment table exists
                            if ($tsa_exists) {
                                $subjects = $conn->query("
                                    SELECT DISTINCT s.id, s.name
                                    FROM subjects s
                                    JOIN teacher_subject_assignment tsa ON s.id = tsa.subject_id
                                    WHERE tsa.teacher_id = $teacher_id AND tsa.academic_year = $current_year
                                    ORDER BY s.name
                                ");
                            }
                            
                            // Fallback: show all subjects
                            if (!$tsa_exists || !$subjects || $subjects->num_rows == 0) {
                                $subjects = $conn->query("
                                    SELECT id, name
                                    FROM subjects
                                    ORDER BY name
                                ");
                            }
                            
                            if ($subjects && $subjects->num_rows > 0) {
                                while ($subject = $subjects->fetch_assoc()) {
                                    echo "<option value='{$subject['id']}'>{$subject['name']}</option>";
                                }
                            } else {
                                echo "<option value='' disabled>No subjects available</option>";
                            }
                            ?>
                        </select>
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Assignment Title *</label>
                    <input type="text" name="title" placeholder="e.g., Chapter 5 Exercise" required>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" placeholder="Enter assignment details, instructions, etc."></textarea>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label>Due Date *</label>
                        <input type="date" name="due_date" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Max Score</label>
                        <input type="number" name="max_score" value="100" min="1" max="1000">
                    </div>
                </div>
                
                <div class="form-group">
                    <label>Assignment Type *</label>
                    <select name="assignment_type" required>
                        <option value="Homework">Homework</option>
                        <option value="Project">Project</option>
                        <option value="Quiz">Quiz</option>
                        <option value="Practical">Practical</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <button type="submit">➕ Create Assignment</button>
                </div>
            </form>
        </div>
        
        <!-- VIEW SUBMISSIONS TAB -->
        <div id="submissions" class="tab-content">
            <h3>Assignment Submissions</h3>
            <?php
            $assignments = $conn->query("
                SELECT a.*, c.name as class_name, s.name as subject_name, COUNT(asub.id) as total_submissions
                FROM assignments a
                JOIN classes c ON a.class_id = c.id
                JOIN subjects s ON a.subject_id = s.id
                LEFT JOIN assignment_submissions asub ON a.id = asub.assignment_id
                WHERE a.teacher_id = $teacher_id
                GROUP BY a.id
                ORDER BY a.created_at DESC
            ");
            
            if ($assignments->num_rows > 0) {
                while ($assignment = $assignments->fetch_assoc()) {
                    // Check if students table exists
                    $students_table_check = $conn->query("SHOW TABLES LIKE 'students'");
                    $students_table_exists = $students_table_check && $students_table_check->num_rows > 0;
                    
                    if ($students_table_exists) {
                        $submissions = $conn->query("
                            SELECT asub.*, u.full_name as student_name
                            FROM assignment_submissions asub
                            JOIN students st ON asub.student_id = st.id
                            JOIN users u ON st.user_id = u.id
                            WHERE asub.assignment_id = {$assignment['id']}
                            ORDER BY asub.submitted_at DESC
                        ");
                    } else {
                        // Fallback: join directly with users
                        $submissions = $conn->query("
                            SELECT asub.*, u.full_name as student_name
                            FROM assignment_submissions asub
                            JOIN users u ON asub.student_id = u.id
                            WHERE asub.assignment_id = {$assignment['id']}
                            ORDER BY asub.submitted_at DESC
                        ");
                    }
                    
                    echo "<div class='assignment-card'>";
                    echo "<h4>{$assignment['title']}</h4>";
                    echo "<p><strong>Class:</strong> {$assignment['class_name']} | <strong>Subject:</strong> {$assignment['subject_name']}</p>";
                    echo "<p><strong>Due Date:</strong> " . date('d-m-Y', strtotime($assignment['due_date'])) . " | <strong>Type:</strong> {$assignment['assignment_type']}</p>";
                    
                    echo "<table style='margin-top: 10px;'>";
                    echo "<thead><tr>";
                    echo "<th>Student Name</th>";
                    echo "<th>Status</th>";
                    echo "<th>Submitted On</th>";
                    echo "<th>Score</th>";
                    echo "<th>Actions</th>";
                    echo "</tr></thead>";
                    echo "<tbody>";
                    
                    // Check if students table exists for student list
                    $students_table_check2 = $conn->query("SHOW TABLES LIKE 'students'");
                    $students_table_exists2 = $students_table_check2 && $students_table_check2->num_rows > 0;
                    
                    if ($students_table_exists2) {
                        $student_list = $conn->query("
                            SELECT s.id, u.full_name
                            FROM students s
                            JOIN users u ON s.user_id = u.id
                            JOIN student_class_enrollment sce ON s.id = sce.student_id
                            WHERE sce.class_id = {$assignment['class_id']}
                            ORDER BY u.full_name
                        ");
                    } else {
                        // Fallback: get students from users table
                        $student_list = $conn->query("
                            SELECT u.id, u.full_name
                            FROM users u
                            JOIN student_class_enrollment sce ON u.id = sce.student_id
                            WHERE sce.class_id = {$assignment['class_id']}
                            AND u.role = 'student'
                            ORDER BY u.full_name
                        ");
                    }
                    
                    $submitted_ids = [];
                    if ($submissions && $submissions->num_rows > 0) {
                        while ($submission = $submissions->fetch_assoc()) {
                            $submitted_ids[] = $submission['student_id'];
                            $submitted_date = $submission['submitted_at'] ? date('d-m-Y', strtotime($submission['submitted_at'])) : 'N/A';
                            $badge_class = $submission['status'] == 'Reviewed' ? 'reviewed' : ($submission['submitted_at'] ? 'submitted' : 'pending');
                            
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($submission['student_name']) . "</td>";
                            echo "<td><span class='badge {$badge_class}'>{$submission['status']}</span></td>";
                            echo "<td>{$submitted_date}</td>";
                            echo "<td>" . ($submission['score'] !== null ? $submission['score'] . "/" . $assignment['max_score'] : "Not Graded") . "</td>";
                            echo "<td>";
                            echo "<a href='?view_submission={$submission['id']}' class='btn-small'>👁️ View</a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    }
                    
                    // Show not submitted students
                    while ($student = $student_list->fetch_assoc()) {
                        if (!in_array($student['id'], $submitted_ids)) {
                            echo "<tr>";
                            echo "<td>" . htmlspecialchars($student['full_name']) . "</td>";
                            echo "<td><span class='badge pending'>Not Submitted</span></td>";
                            echo "<td>-</td>";
                            echo "<td>-</td>";
                            echo "<td>-</td>";
                            echo "</tr>";
                        }
                    }
                    
                    echo "</tbody></table>";
                    echo "</div>";
                }
            } else {
                echo "<p>No assignments created yet.</p>";
            }
            ?>
        </div>
        
        <!-- GRADE ASSIGNMENTS TAB -->
        <div id="grade" class="tab-content">
            <h3>Grade Submitted Assignments</h3>
            <?php
            // Check if students table exists
            $students_table_check3 = $conn->query("SHOW TABLES LIKE 'students'");
            $students_table_exists3 = $students_table_check3 && $students_table_check3->num_rows > 0;
            
            if ($students_table_exists3) {
                $pending_submissions = $conn->query("
                    SELECT asub.*, a.title, a.max_score, u.full_name as student_name, c.name as class_name, s.name as subject_name
                    FROM assignment_submissions asub
                    JOIN assignments a ON asub.assignment_id = a.id
                    JOIN students st ON asub.student_id = st.id
                    JOIN users u ON st.user_id = u.id
                    JOIN classes c ON a.class_id = c.id
                    JOIN subjects s ON a.subject_id = s.id
                    WHERE a.teacher_id = $teacher_id AND asub.status != 'Not Submitted'
                    ORDER BY asub.submitted_at DESC
                ");
            } else {
                // Fallback: join directly with users
                $pending_submissions = $conn->query("
                    SELECT asub.*, a.title, a.max_score, u.full_name as student_name, c.name as class_name, s.name as subject_name
                    FROM assignment_submissions asub
                    JOIN assignments a ON asub.assignment_id = a.id
                    JOIN users u ON asub.student_id = u.id
                    JOIN classes c ON a.class_id = c.id
                    JOIN subjects s ON a.subject_id = s.id
                    WHERE a.teacher_id = $teacher_id AND asub.status != 'Not Submitted'
                    ORDER BY asub.submitted_at DESC
                ");
            }
            
            if ($pending_submissions && $pending_submissions->num_rows > 0) {
                while ($submission = $pending_submissions->fetch_assoc()) {
                    echo "<div class='assignment-card'>";
                    echo "<h4>" . htmlspecialchars($submission['title']) . "</h4>";
                    echo "<p><strong>Student:</strong> " . htmlspecialchars($submission['student_name']) . " | <strong>Class:</strong> " . htmlspecialchars($submission['class_name']) . " | <strong>Subject:</strong> " . htmlspecialchars($submission['subject_name']) . "</p>";
                    echo "<p><strong>Submitted:</strong> " . date('d-m-Y H:i', strtotime($submission['submitted_at'])) . "</p>";
                    
                    if ($submission['submission_text']) {
                        echo "<p><strong>Submission:</strong></p>";
                        echo "<div style='background: #f5f5f5; padding: 10px; border-radius: 4px; margin-bottom: 10px;'>";
                        echo htmlspecialchars($submission['submission_text']);
                        echo "</div>";
                    }
                    
                    echo "<form method='POST' action=''>";
                    echo "<input type='hidden' name='action' value='grade_assignment'>";
                    echo "<input type='hidden' name='submission_id' value='{$submission['id']}'>";
                    
                    echo "<div class='form-row'>";
                    echo "<div class='form-group'>";
                    echo "<label>Score (out of {$submission['max_score']}) *</label>";
                    echo "<input type='number' name='score' min='0' max='{$submission['max_score']}' value='{$submission['score']}' required>";
                    echo "</div>";
                    echo "</div>";
                    
                    echo "<div class='form-group'>";
                    echo "<label>Feedback</label>";
                    echo "<textarea name='feedback'>" . htmlspecialchars($submission['feedback']) . "</textarea>";
                    echo "</div>";
                    
                    echo "<div class='form-group'>";
                    echo "<button type='submit'>💾 Save Grade</button>";
                    echo "</div>";
                    echo "</form>";
                    echo "</div>";
                }
            } else {
                echo "<p>No submissions to grade.</p>";
            }
            ?>
        </div>
    </div>
    
    <script>
        function switchTab(tabName) {
            const tabs = document.querySelectorAll('.tab-content');
            tabs.forEach(tab => tab.classList.remove('active'));
            
            const buttons = document.querySelectorAll('.tab-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');
        }
    </script>
    
    <?php include '../includes/footer.php'; ?>
</body>
</html>
