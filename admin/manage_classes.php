<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? null) !== 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once '../config/database.php';

$admin_id = $_SESSION['user_id'];
$page = isset($_GET['page']) ? $_GET['page'] : 'classes';
$action = isset($_GET['action']) ? $_GET['action'] : '';
$activeTab = isset($_GET['redirect']) ? $_GET['redirect'] : 'classes'; // Initialize active tab

// Create all necessary tables if they don't exist
function createMissingTables($conn) {
    $tables = [
        'classes' => "
            CREATE TABLE IF NOT EXISTS classes (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                class_code VARCHAR(20) UNIQUE NOT NULL,
                year_level INT NOT NULL,
                section VARCHAR(10) NOT NULL,
                class_teacher_id INT,
                academic_year INT NOT NULL,
                is_active BOOLEAN DEFAULT TRUE,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX(class_code),
                INDEX(academic_year),
                FOREIGN KEY (class_teacher_id) REFERENCES users(id) ON DELETE SET NULL
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ",
        'subjects' => "
            CREATE TABLE IF NOT EXISTS subjects (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(100) NOT NULL,
                code VARCHAR(20) UNIQUE NOT NULL,
                description TEXT,
                year_level VARCHAR(10),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX(code)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ",
        'student_class_enrollment' => "
            CREATE TABLE IF NOT EXISTS student_class_enrollment (
                id INT AUTO_INCREMENT PRIMARY KEY,
                student_id INT NOT NULL,
                class_id INT NOT NULL,
                academic_year INT NOT NULL,
                enrollment_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX(student_id),
                INDEX(class_id),
                FOREIGN KEY (student_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (class_id) REFERENCES classes(id) ON DELETE CASCADE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ",
        'audit_log' => "
            CREATE TABLE IF NOT EXISTS audit_log (
                id INT AUTO_INCREMENT PRIMARY KEY,
                user_id INT NOT NULL,
                action VARCHAR(255) NOT NULL,
                table_name VARCHAR(100),
                record_id INT,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                INDEX(user_id),
                INDEX(created_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        "
    ];
    
    foreach ($tables as $tableName => $sql) {
        // For existing tables with foreign key issues, drop and recreate
        if ($tableName === 'student_class_enrollment') {
            // Check if table exists
            $result = $conn->query("SHOW TABLES LIKE '{$tableName}'");
            if ($result && $result->num_rows > 0) {
                // Table exists, check for constraint issues
                $constraints = $conn->query("SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_NAME = '{$tableName}' AND REFERENCED_TABLE_NAME = 'students'");
                if ($constraints && $constraints->num_rows > 0) {
                    // Drop and recreate
                    $conn->query("DROP TABLE IF EXISTS {$tableName}");
                    $conn->query($sql);
                }
            } else {
                $conn->query($sql);
            }
        } elseif ($tableName === 'classes') {
            // Create table if it doesn't exist
            $conn->query($sql);
            // Migrate grade_level to year_level if needed
            $columns = $conn->query("SHOW COLUMNS FROM classes LIKE 'grade_level'");
            if ($columns && $columns->num_rows > 0) {
                // Column exists, rename it
                $conn->query("ALTER TABLE classes CHANGE COLUMN grade_level year_level INT NOT NULL");
            }
        } elseif ($tableName === 'subjects') {
            // Create table if it doesn't exist
            $conn->query($sql);
            // Migrate grade_level to year_level if needed
            $columns = $conn->query("SHOW COLUMNS FROM subjects LIKE 'grade_level'");
            if ($columns && $columns->num_rows > 0) {
                // Column exists, rename it
                $conn->query("ALTER TABLE subjects CHANGE COLUMN grade_level year_level VARCHAR(10)");
            }
        } else {
            $conn->query($sql);
        }
    }
}

// Create missing tables
createMissingTables($conn);

// Handle class creation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $action == 'add_class') {
    $name = trim($_POST['name'] ?? '');
    $class_code = trim($_POST['class_code'] ?? '');
    $year_level = intval($_POST['year_level'] ?? 0);
    $section = trim($_POST['section'] ?? '');
    $class_teacher_id = intval($_POST['class_teacher_id'] ?? 0);
    $academic_year = date('Y');
    
    if (empty($name) || empty($class_code) || $year_level <= 0) {
        $error_msg = "❌ Class name, code, and year level are required!";
    } else {
        // Check for duplicate class code
        $check = $conn->query("SELECT id FROM classes WHERE class_code = '" . $conn->real_escape_string($class_code) . "' AND academic_year = " . $academic_year);
        if ($check && $check->num_rows > 0) {
            $error_msg = "❌ Class code already exists for this academic year!";
        } else {
            $stmt = $conn->prepare("INSERT INTO classes (name, class_code, year_level, section, class_teacher_id, academic_year) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt) {
                $stmt->bind_param("ssisii", $name, $class_code, $year_level, $section, $class_teacher_id, $academic_year);
                
                if ($stmt->execute()) {
                    $class_id = $stmt->insert_id;
                    // Log audit
                    $action_log = "Created class: $name";
                    $audit_stmt = $conn->prepare("INSERT INTO audit_log (user_id, action, table_name, record_id) VALUES (?, ?, ?, ?)");
                    if ($audit_stmt) {
                        $table_n = 'classes';
                        $audit_stmt->bind_param("issi", $admin_id, $action_log, $table_n, $class_id);
                        $audit_stmt->execute();
                        $audit_stmt->close();
                    }
                    $success_msg = "✅ Class created successfully! Switching to enrollment...";
                    $activeTab = 'enroll';
                } else {
                    $error_msg = "❌ Error: " . $stmt->error;
                }
                $stmt->close();
            } else {
                $error_msg = "❌ Database error: " . $conn->error;
            }
        }
    }
}

// Handle student enrollment to class
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $action == 'enroll_student') {
    $student_id = intval($_POST['student_id'] ?? 0);
    $class_id = intval($_POST['class_id'] ?? 0);
    $academic_year = date('Y');
    
    if ($student_id > 0 && $class_id > 0) {
        $stmt = $conn->prepare("INSERT INTO student_class_enrollment (student_id, class_id, academic_year) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $student_id, $class_id, $academic_year);
        
        if ($stmt->execute()) {
            // Log audit
            $audit_stmt = $conn->prepare("INSERT INTO audit_log (user_id, action, table_name, record_id) VALUES (?, ?, ?, ?)");
            $action_text = 'Enrolled student to class';
            $table_name = 'student_class_enrollment';
            $record_id = $stmt->insert_id;
            $audit_stmt->bind_param("issi", $admin_id, $action_text, $table_name, $record_id);
            $audit_stmt->execute();
            $audit_stmt->close();
            $success_msg = "✅ Student enrolled successfully!";
        } else {
            $error_msg = "❌ Error: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error_msg = "❌ Please select both student and class!";
    }
}

// Handle subject creation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $action == 'add_subject') {
    $name = trim($_POST['name'] ?? '');
    $code = trim($_POST['code'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $year_level = trim($_POST['year_level'] ?? '');
    
    if (empty($name) || empty($code)) {
        $error_msg = "❌ Subject name and code are required!";
    } else {
        $stmt = $conn->prepare("INSERT INTO subjects (name, code, description, year_level) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $name, $code, $description, $year_level);
        
        if ($stmt->execute()) {
            // Log audit
            $audit_stmt = $conn->prepare("INSERT INTO audit_log (user_id, action, table_name, record_id) VALUES (?, ?, ?, ?)");
            $action_text = 'Created subject: ' . $name;
            $table_name = 'subjects';
            $record_id = $stmt->insert_id;
            $audit_stmt->bind_param("issi", $admin_id, $action_text, $table_name, $record_id);
            $audit_stmt->execute();
            $audit_stmt->close();
            $success_msg = "✅ Subject created successfully!";
        } else {
            $error_msg = "❌ Error: " . $stmt->error;
        }
        $stmt->close();
    }
}

// Get data for display
$classes = $conn->query("SELECT c.*, u.full_name as teacher_name FROM classes c LEFT JOIN users u ON c.class_teacher_id = u.id WHERE c.academic_year = " . date('Y') . " ORDER BY c.year_level, c.section");
$classes = $classes ? $classes->fetch_all(MYSQLI_ASSOC) : [];

$subjects = $conn->query("SELECT * FROM subjects ORDER BY name");
$subjects = $subjects ? $subjects->fetch_all(MYSQLI_ASSOC) : [];

$teachers = $conn->query("SELECT id, full_name FROM users WHERE role = 'teacher' ORDER BY full_name");
$teachers = $teachers ? $teachers->fetch_all(MYSQLI_ASSOC) : [];

// Get students - query all non-admin/staff users
$students = $conn->query("SELECT id, full_name FROM users WHERE role IS NULL OR role = '' OR role = 'student' ORDER BY full_name");
if (!$students) {
    $students = $conn->query("SELECT id, full_name FROM users WHERE id > 0 AND role NOT IN ('admin', 'teacher', 'parent') ORDER BY full_name");
}
$students = $students ? $students->fetch_all(MYSQLI_ASSOC) : [];

$enrollments = $conn->query("SELECT sce.*, u.full_name, c.name as class_name FROM student_class_enrollment sce JOIN users u ON sce.student_id = u.id JOIN classes c ON sce.class_id = c.id WHERE sce.academic_year = " . date('Y') . " ORDER BY c.name, u.full_name");
$enrollments = $enrollments ? $enrollments->fetch_all(MYSQLI_ASSOC) : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Complete Class & Subject Management</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .admin-container {
            max-width: 1400px;
            margin: 20px auto;
            padding: 20px;
        }
        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #ddd;
            flex-wrap: wrap;
        }
        .tabs button {
            padding: 10px 20px;
            border: none;
            background: #f0f0f0;
            cursor: pointer;
            font-size: 16px;
            border-radius: 4px 4px 0 0;
            transition: all 0.3s;
        }
        .tabs button:hover {
            background: #e0e0e0;
        }
        .tabs button.active {
            background: #4CAF50;
            color: white;
        }
        .tab-content {
            display: none;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 0 4px 4px 4px;
            background: white;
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
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .form-group button {
            background: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .form-group button:hover {
            background: #45a049;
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
        }
        .card {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 20px;
            margin-bottom: 20px;
        }
        .card h3 {
            margin-top: 0;
            color: #333;
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="admin-container">
        <h2>📚 Complete Admin Management System</h2>
        
        <?php if (isset($success_msg)) echo "<div class='alert success'>$success_msg</div>"; ?>
        <?php if (isset($error_msg)) echo "<div class='alert error'>$error_msg</div>"; ?>
        
        <div class="tabs">
            <button class="tab-btn <?= $activeTab == 'classes' ? 'active' : '' ?>" onclick="switchTab('classes')">📍 Manage Classes</button>
            <button class="tab-btn <?= $activeTab == 'subjects' ? 'active' : '' ?>" onclick="switchTab('subjects')">📖 Manage Subjects</button>
            <button class="tab-btn <?= $activeTab == 'enroll' ? 'active' : '' ?>" onclick="switchTab('enroll')">👥 Enroll Students</button>
            <button class="tab-btn <?= $activeTab == 'overview' ? 'active' : '' ?>" onclick="switchTab('overview')">📊 System Overview</button>
        </div>
        
        <!-- MANAGE CLASSES TAB -->
        <div id="classes" class="tab-content <?= $activeTab == 'classes' ? 'active' : '' ?>">
            <div class="card">
                <h3>Create New Class</h3>
                <form method="POST" action="?action=add_class">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Class Name *</label>
                            <input type="text" name="name" placeholder="e.g., Class 9-A" required>
                        </div>
                        <div class="form-group">
                            <label>Class Code *</label>
                            <input type="text" name="class_code" placeholder="e.g., CLASS-9A" required>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Year Level *</label>
                            <select name="year_level" required>
                                <option value="">Select Year</option>
                                <?php for($i = 1; $i <= 4; $i++): ?>
                                    <option value="<?= $i ?>">Year <?= $i ?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Section *</label>
                            <select name="section" required>
                                <option value="">Select Section</option>
                                <option value="A">Section A</option>
                                <option value="B">Section B</option>
                                <option value="C">Section C</option>
                                <option value="D">Section D</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Class Teacher</label>
                        <select name="class_teacher_id">
                            <option value="">Select a Teacher</option>
                            <?php foreach ($teachers as $teacher): ?>
                                <option value="<?= $teacher['id'] ?>"><?= htmlspecialchars($teacher['full_name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit">➕ Create Class</button>
                    </div>
                </form>
            </div>
            
            <div class="card">
                <h3>Existing Classes (<?= count($classes) ?> total)</h3>
                <?php if (empty($classes)): ?>
                    <p>No classes created yet.</p>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Class Name</th>
                                <th>Code</th>
                                <th>Year</th>
                                <th>Section</th>
                                <th>Teacher</th>
                                <th>Students</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($classes as $class): 
                                $student_count = $conn->query("SELECT COUNT(*) as count FROM student_class_enrollment WHERE class_id = {$class['id']}")->fetch_assoc()['count'];
                            ?>
                                <tr>
                                    <td><?= htmlspecialchars($class['name']) ?></td>
                                    <td><?= htmlspecialchars($class['class_code']) ?></td>
                                    <td>Year <?= $class['year_level'] ?></td>
                                    <td><?= htmlspecialchars($class['section']) ?></td>
                                    <td><?= htmlspecialchars($class['teacher_name'] ?? 'Not Assigned') ?></td>
                                    <td><?= $student_count ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- MANAGE SUBJECTS TAB -->
        <div id="subjects" class="tab-content <?= $activeTab == 'subjects' ? 'active' : '' ?>">
            <div class="card">
                <h3>Add New Subject</h3>
                <form method="POST" action="?action=add_subject">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Subject Name *</label>
                            <input type="text" name="name" placeholder="e.g., Mathematics" required>
                        </div>
                        <div class="form-group">
                            <label>Subject Code *</label>
                            <input type="text" name="code" placeholder="e.g., MATH" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="3" placeholder="Subject description..."></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label>Year Level</label>
                        <input type="text" name="year_level" placeholder="e.g., 1-2 or 3-4">
                    </div>
                    
                    <div class="form-group">
                        <button type="submit">➕ Add Subject</button>
                    </div>
                </form>
            </div>
            
            <div class="card">
                <h3>Available Subjects (<?= count($subjects) ?> total)</h3>
                <?php if (empty($subjects)): ?>
                    <p>No subjects added yet.</p>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Subject Name</th>
                                <th>Code</th>
                                <th>Description</th>
                                <th>Year Level</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($subjects as $subject): ?>
                                <tr>
                                    <td><?= htmlspecialchars($subject['name']) ?></td>
                                    <td><?= htmlspecialchars($subject['code']) ?></td>
                                    <td><?= htmlspecialchars(substr($subject['description'], 0, 100)) ?></td>
                                    <td><?= htmlspecialchars($subject['year_level']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- ENROLL STUDENTS TAB -->
        <div id="enroll" class="tab-content <?= $activeTab == 'enroll' ? 'active' : '' ?>">
            <div class="card">
                <h3>Enroll Students to Classes</h3>
                <?php if (empty($students)): ?>
                    <div class="alert alert-warning">⚠️ No students found in the system. Please create student accounts first.</div>
                <?php else: ?>
                <form method="POST" action="?action=enroll_student">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Select Student * (<?= count($students) ?> available)</label>
                            <select name="student_id" required>
                                <option value="">Choose a Student</option>
                                <?php foreach ($students as $student): ?>
                                    <option value="<?= $student['id'] ?>"><?= htmlspecialchars($student['full_name']) ?> (ID: <?= $student['id'] ?>)</option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>Select Class *</label>
                            <select name="class_id" required>
                                <option value="">Choose a Class</option>
                                <?php foreach ($classes as $class): ?>
                                    <option value="<?= $class['id'] ?>"><?= htmlspecialchars($class['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <button type="submit">✅ Enroll Student</button>
                    </div>
                </form>
                <?php endif; ?>
            </div>
            
            <div class="card">
                <h3>Current Enrollments (<?= count($enrollments) ?> total)</h3>
                <?php if (empty($enrollments)): ?>
                    <p>No students enrolled yet.</p>
                <?php else: ?>
                    <table>
                        <thead>
                            <tr>
                                <th>Student Name</th>
                                <th>Class</th>
                                <th>Enrollment Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($enrollments as $enrollment): ?>
                                <tr>
                                    <td><?= htmlspecialchars($enrollment['full_name']) ?></td>
                                    <td><?= htmlspecialchars($enrollment['class_name']) ?></td>
                                    <td><?= date('M d, Y', strtotime($enrollment['enrollment_date'])) ?></td>
                                    <td>✅ Active</td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- SYSTEM OVERVIEW TAB -->
        <div id="overview" class="tab-content <?= $activeTab == 'overview' ? 'active' : '' ?>">
            <div class="card">
                <h3>📊 System Statistics</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
                    <div style="text-align: center; padding: 20px; background: #e3f2fd; border-radius: 8px;">
                        <h4 style="color: #1976d2; margin: 0;"><?= count($classes) ?></h4>
                        <p style="margin: 5px 0 0 0;">Total Classes</p>
                    </div>
                    <div style="text-align: center; padding: 20px; background: #e8f5e8; border-radius: 8px;">
                        <h4 style="color: #388e3c; margin: 0;"><?= count($subjects) ?></h4>
                        <p style="margin: 5px 0 0 0;">Total Subjects</p>
                    </div>
                    <div style="text-align: center; padding: 20px; background: #fff3e0; border-radius: 8px;">
                        <h4 style="color: #f57c00; margin: 0;"><?= count($teachers) ?></h4>
                        <p style="margin: 5px 0 0 0;">Total Teachers</p>
                    </div>
                    <div style="text-align: center; padding: 20px; background: #fce4ec; border-radius: 8px;">
                        <h4 style="color: #c2185b; margin: 0;"><?= count($students) ?></h4>
                        <p style="margin: 5px 0 0 0;">Total Students</p>
                    </div>
                    <div style="text-align: center; padding: 20px; background: #f3e5f5; border-radius: 8px;">
                        <h4 style="color: #7b1fa2; margin: 0;"><?= count($enrollments) ?></h4>
                        <p style="margin: 5px 0 0 0;">Total Enrollments</p>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <h3>🔧 Quick Actions</h3>
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 15px;">
                    <a href="?action=add_class" class="btn btn-primary" style="padding: 15px; text-decoration: none;">
                        ➕ Create New Class
                    </a>
                    <a href="?action=add_subject" class="btn btn-success" style="padding: 15px; text-decoration: none;">
                        📖 Add New Subject
                    </a>
                    <a href="?action=enroll_student" class="btn btn-info" style="padding: 15px; text-decoration: none;">
                        👥 Enroll Student
                    </a>
                    <a href="../admin/dashboard.php" class="btn btn-secondary" style="padding: 15px; text-decoration: none;">
                        🏠 Admin Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        function switchTab(tabName) {
            // Hide all tabs
            const tabs = document.querySelectorAll('.tab-content');
            tabs.forEach(tab => tab.classList.remove('active'));
            
            // Remove active from all buttons
            const buttons = document.querySelectorAll('.tab-btn');
            buttons.forEach(btn => btn.classList.remove('active'));
            
            // Show selected tab
            const selectedTab = document.getElementById(tabName);
            if (selectedTab) {
                selectedTab.classList.add('active');
            }
            
            // Add active to clicked button
            if (event && event.target) {
                event.target.classList.add('active');
            }
        }
        
        // Initialize first tab
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-switch to enroll tab if success message shows
            const activeTab = '<?= $activeTab ?>';
            if (activeTab === 'enroll') {
                // Small delay to ensure DOM is ready
                setTimeout(() => {
                    switchTab('enroll');
                }, 100);
                
                // Clean URL after 2 seconds
                setTimeout(() => {
                    const url = window.location.href;
                    if (url.includes('&redirect=')) {
                        window.history.replaceState({}, document.title, url.replace(/&redirect=[^&]*/, ''));
                    }
                }, 2000);
            }
        });
    </script>
    
    <?php include '../includes/footer.php'; ?>
</body>
</html>
