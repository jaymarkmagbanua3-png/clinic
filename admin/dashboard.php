<?php 
require_once '../includes/header.php'; 

// Get statistics from database
// Check if students table exists, otherwise count from users
$students_table_check = $conn->query("SHOW TABLES LIKE 'students'");
if ($students_table_check && $students_table_check->num_rows > 0) {
    $total_students = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'] ?? 0;
} else {
    $total_students = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='student'")->fetch_assoc()['count'] ?? 0;
}
$total_teachers = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='teacher'")->fetch_assoc()['count'] ?? 0;
$total_parents = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='parent'")->fetch_assoc()['count'] ?? 0;
$current_year = date('Y');
$total_classes = $conn->query("SELECT COUNT(*) as count FROM classes WHERE academic_year = $current_year")->fetch_assoc()['count'] ?? 0;
$pending_leaves = $conn->query("SELECT COUNT(*) as count FROM leave_requests WHERE status = 'Pending'")->fetch_assoc()['count'] ?? 0;
?>

<h2>📊 Admin Dashboard</h2>

<div class="alert alert-info">
    Welcome, <?= htmlspecialchars($_SESSION['full_name'] ?? 'Admin') ?>. System Overview Below.
</div>

<div class="row mt-4">
    <div class="col-md-3 mb-3">
        <div class="card p-4 text-center">
            <h1 class="text-primary"><?= $total_students ?></h1>
            <p class="text-muted">Total Students</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card p-4 text-center">
            <h1 class="text-success"><?= $total_teachers ?></h1>
            <p class="text-muted">Total Teachers</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card p-4 text-center">
            <h1 class="text-info"><?= $total_parents ?></h1>
            <p class="text-muted">Parents Registered</p>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card p-4 text-center">
            <h1 class="text-warning"><?= $total_classes ?></h1>
            <p class="text-muted">Active Classes</p>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card p-4">
            <h5>📚 Quick Class & Subject Overview</h5>
            <p class="text-muted">View and manage classes and subjects at a glance.</p>
            <hr>
            <div class="row">
                <div class="col-md-6">
                    <h6>📚 Recent Classes</h6>
                    <?php
                    $recent_classes = $conn->query("SELECT id, name, year_level, section FROM classes WHERE academic_year = $current_year ORDER BY created_at DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
                    if (empty($recent_classes)) {
                        echo "<p class='text-muted'>No classes created yet.</p>";
                    } else {
                        foreach ($recent_classes as $class) {
                            echo "<div class='alert alert-light'>";
                            echo "<strong>" . htmlspecialchars($class['name']) . "</strong><br>";
                            echo "<small>Year " . $class['year_level'] . " - Section " . $class['section'] . "</small>";
                            echo "</div>";
                        }
                    }
                    ?>
                </div>
                <div class="col-md-6">
                    <h6>📖 Available Subjects</h6>
                    <?php
                    $subjects = $conn->query("SELECT id, name, code FROM subjects ORDER BY name LIMIT 5")->fetch_all(MYSQLI_ASSOC);
                    if (empty($subjects)) {
                        echo "<p class='text-muted'>No subjects added yet.</p>";
                    } else {
                        foreach ($subjects as $subject) {
                            echo "<div class='alert alert-light'>";
                            echo "<strong>" . htmlspecialchars($subject['name']) . "</strong><br>";
                            echo "<small>Code: " . htmlspecialchars($subject['code']) . "</small>";
                            echo "</div>";
                        }
                    }
                    ?>
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-12">
                    <a href="manage_classes.php" class="btn btn-primary me-2">
                        <i class="fas fa-chalkboard"></i> 📚 Manage Classes
                    </a>
                    <a href="add_it_subjects.php" class="btn btn-success me-2">
                        <i class="fas fa-plus"></i> 📖 Add Subjects
                    </a>
                    <a href="manage_classes.php#subjects" class="btn btn-info">
                        <i class="fas fa-book"></i> 📚 View All Subjects
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card p-4">
            <h5>🎓 Educational Management</h5>
            <p class="text-muted">Manage classes, assignments, and academic settings.</p>
            <hr>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <a href="manage_classes.php" class="btn btn-primary btn-block">
                        <i class="fas fa-chalkboard"></i> 📚 Manage Classes
                    </a>
                </div>
                <div class="col-md-4 mb-3">
                    <a href="manage_users.php" class="btn btn-primary btn-block">
                        <i class="fas fa-users"></i> 👥 Manage Users
                    </a>
                </div>
                <div class="col-md-4 mb-3">
                    <a href="../leaves.php" class="btn btn-primary btn-block">
                        <i class="fas fa-file-alt"></i> 🚑 Leave Requests (<?= $pending_leaves ?>)
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card p-4">
            <h5>📊 Analytics & Reports</h5>
            <p class="text-muted">View detailed analytics and generate comprehensive reports.</p>
            <hr>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <a href="reports.php" class="btn btn-info btn-block">
                        <i class="fas fa-chart-bar"></i> 📈 Advanced Reports & Analytics
                    </a>
                </div>
                <div class="col-md-6 mb-3">
                    <a href="../notifications.php" class="btn btn-info btn-block">
                        <i class="fas fa-bell"></i> 🔔 Notification Center
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card p-4">
            <h5>💾 System Maintenance</h5>
            <p class="text-muted">Backup data and manage system recovery options.</p>
            <hr>
            <a href="backup.php" class="btn btn-success btn-lg">
                <i class="fas fa-database"></i> 💾 Backup & Recovery
            </a>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card p-4">
            <h5>📋 System Information</h5>
            <p class="text-muted">Monitor system activity and user management.</p>
            <hr>
            <div class="row">
                <div class="col-md-6">
                    <p><strong>Users Summary:</strong></p>
                    <ul>
                        <li>👤 Students: <?= $total_students ?></li>
                        <li>👨‍🏫 Teachers: <?= $total_teachers ?></li>
                        <li>👨‍👩‍👧 Parents: <?= $total_parents ?></li>
                    </ul>
                </div>
                <div class="col-md-6">
                    <p><strong>Academic Structure:</strong></p>
                    <ul>
                        <li>📚 Active Classes: <?= $total_classes ?></li>
                        <li>⏳ Pending Leave Requests: <?= $pending_leaves ?></li>
                        <li>📅 Current Year: <?= date('Y') ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-12">
        <div class="card p-4" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
            <h5 style="color: white;">✨ 10 Enhanced Features Enabled</h5>
            <p style="color: rgba(255,255,255,0.9);">Your system now has:</p>
            <ul style="color: rgba(255,255,255,0.9);">
                <li>✅ 1. Class/Section Management</li>
                <li>✅ 2. Subject Scheduling & Timetable</li>
                <li>✅ 3. Leave Management System</li>
                <li>✅ 4. Assignment & Homework Tracking</li>
                <li>✅ 5. Performance Assessment Tools</li>
                <li>✅ 6. Real-time Notifications</li>
                <li>✅ 7. Advanced Reporting & Analytics</li>
                <li>✅ 8. Data Validation & Accuracy</li>
                <li>✅ 9. Mobile Responsive UI</li>
                <li>✅ 10. Backup & Recovery System</li>
            </ul>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>