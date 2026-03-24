<?php
session_start();
require_once '../config/database.php';

// Only admin can access
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$message = '';
$error = '';

// Handle: Add link
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_link'])) {
    $parent_id       = intval($_POST['parent_id']);
    $student_id      = intval($_POST['student_id']);
    $relationship    = htmlspecialchars(trim($_POST['relationship'] ?? 'Parent'));

    if ($parent_id <= 0 || $student_id <= 0) {
        $error = "❌ Please select both a parent and a student.";
    } else {
        $stmt = $conn->prepare("INSERT IGNORE INTO parent_student_link (parent_id, student_id, relationship) VALUES (?, ?, ?)");
        $stmt->bind_param("iis", $parent_id, $student_id, $relationship);
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                $message = "✅ Parent linked to student successfully!";
            } else {
                $error = "⚠️ This link already exists.";
            }
        } else {
            $error = "❌ Error: " . $conn->error;
        }
        $stmt->close();
    }
}

// Handle: Remove link
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['remove_link'])) {
    $link_id = intval($_POST['link_id']);
    $stmt = $conn->prepare("DELETE FROM parent_student_link WHERE id = ?");
    $stmt->bind_param("i", $link_id);
    if ($stmt->execute()) {
        $message = "✅ Link removed successfully.";
    } else {
        $error = "❌ Error: " . $conn->error;
    }
    $stmt->close();
}

// Fetch parents
$parents = $conn->query("SELECT id, full_name, username FROM users WHERE role = 'parent' ORDER BY full_name");

// Check if students table exists
$students_table_check = $conn->query("SHOW TABLES LIKE 'students'");
$students_table_exists = $students_table_check && $students_table_check->num_rows > 0;

// Fetch students - with fallback if students table doesn't exist
if ($students_table_exists) {
    $students = $conn->query("
        SELECT s.id as student_id, u.full_name, u.username, s.grade_level, s.section
        FROM students s
        JOIN users u ON s.user_id = u.id
        ORDER BY u.full_name
    ");
} else {
    // Fallback: use users with role='student' and get class info from enrollment
    $students = $conn->query("
        SELECT u.id as student_id, u.full_name, u.username, 
               COALESCE(c.year_level, 'N/A') as grade_level, 
               COALESCE(c.section, 'N/A') as section
        FROM users u
        LEFT JOIN student_class_enrollment sce ON u.id = sce.student_id AND sce.academic_year = YEAR(CURDATE())
        LEFT JOIN classes c ON sce.class_id = c.id
        WHERE u.role = 'student'
        ORDER BY u.full_name
    ");
}

// Fetch all existing links - with fallback query
if ($students_table_exists) {
    $links = $conn->query("
        SELECT psl.id, 
               pu.full_name AS parent_name, pu.username AS parent_username,
               su.full_name AS student_name, su.username AS student_username,
               s.grade_level, s.section, psl.relationship, psl.linked_date
        FROM parent_student_link psl
        JOIN users pu ON psl.parent_id = pu.id
        JOIN students s ON psl.student_id = s.id
        JOIN users su ON s.user_id = su.id
        ORDER BY pu.full_name, su.full_name
    ");
} else {
    // Fallback: join directly with users
    $links = $conn->query("
        SELECT psl.id, 
               pu.full_name AS parent_name, pu.username AS parent_username,
               su.full_name AS student_name, su.username AS student_username,
               'N/A' as grade_level, 'N/A' as section, psl.relationship, psl.linked_date
        FROM parent_student_link psl
        JOIN users pu ON psl.parent_id = pu.id
        JOIN users su ON psl.student_id = su.id
        WHERE su.role = 'student'
        ORDER BY pu.full_name, su.full_name
    ");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Parent-Student Links</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f0f4f8; }
        .navbar-custom { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
        .card { border: none; box-shadow: 0 4px 20px rgba(0,0,0,0.08); border-radius: 12px; }
        .card-header { border-radius: 12px 12px 0 0 !important; border: none; }
        .header-green { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white; }
        .header-blue { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; }
        .badge-parent { background: #11998e; color: white; }
        .badge-student { background: #667eea; color: white; }
        .link-row:hover { background: #f8f9fa; }
        .avatar {
            width: 36px; height: 36px;
            border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 16px; flex-shrink: 0;
        }
        .avatar-parent { background: #d4f5e9; }
        .avatar-student { background: #e8e3ff; }
        .arrow-icon { color: #aaa; font-size: 20px; }
        select.form-select, input.form-control { border-radius: 8px; }
        .btn-add { background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); border: none; color: white; font-weight: 600; }
        .btn-add:hover { opacity: 0.9; color: white; }
        .empty-state { padding: 50px 20px; text-align: center; color: #aaa; }
    </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar-custom navbar navbar-expand-lg navbar-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">
            <i class="fas fa-link"></i> Campus Bridge – Admin
        </a>
        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="dashboard.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link" href="manage_users.php"><i class="fas fa-users"></i> Users</a></li>
                <li class="nav-item"><a class="nav-link active" href="manage_parent_links.php"><i class="fas fa-link"></i> Parent Links</a></li>
                <li class="nav-item"><a class="nav-link" href="../do_logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <h2 class="mb-1"><i class="fas fa-people-arrows text-success"></i> Parent–Student Link Management</h2>
    <p class="text-muted mb-4">Link parent accounts to their children's student profiles so parents can monitor attendance, grades, and more.</p>

    <?php if ($message): ?>
        <div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($message) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Add Link Form -->
        <div class="col-lg-4">
            <div class="card h-100">
                <div class="card-header header-green">
                    <h5 class="mb-0"><i class="fas fa-plus-circle"></i> Add New Link</h5>
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="mb-3">
                            <label class="form-label fw-semibold">👩‍👧 Parent Account</label>
                            <select name="parent_id" class="form-select" required>
                                <option value="">— Select Parent —</option>
                                <?php
                                $parents_arr = [];
                                while ($p = $parents->fetch_assoc()) {
                                    $parents_arr[] = $p;
                                    echo "<option value='{$p['id']}'>{$p['full_name']} (@{$p['username']})</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">🎓 Student</label>
                            <select name="student_id" class="form-select" required>
                                <option value="">— Select Student —</option>
                                <?php
                                $students_arr = [];
                                while ($s = $students->fetch_assoc()) {
                                    $students_arr[] = $s;
                                    $label = "{$s['full_name']} (@{$s['username']}) — Grade {$s['grade_level']}-{$s['section']}";
                                    echo "<option value='{$s['student_id']}'>" . htmlspecialchars($label) . "</option>";
                                }
                                ?>
                            </select>
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold">🤝 Relationship</label>
                            <select name="relationship" class="form-select">
                                <option value="Parent">Parent</option>
                                <option value="Guardian">Guardian</option>
                                <option value="Father">Father</option>
                                <option value="Mother">Mother</option>
                                <option value="Grandparent">Grandparent</option>
                                <option value="Sibling">Sibling</option>
                            </select>
                        </div>
                        <button type="submit" name="add_link" class="btn btn-add w-100 btn-lg">
                            <i class="fas fa-link"></i> Link Parent to Student
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Existing Links Table -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header header-blue d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-list"></i> Existing Links</h5>
                    <span class="badge bg-white text-dark"><?= $links->num_rows ?> total</span>
                </div>
                <div class="card-body p-0">
                    <?php if ($links->num_rows > 0): ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Parent</th>
                                    <th class="text-center"><i class="fas fa-arrows-alt-h"></i></th>
                                    <th>Student</th>
                                    <th>Relationship</th>
                                    <th>Linked On</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($link = $links->fetch_assoc()): ?>
                                <tr class="link-row">
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar avatar-parent">👩</div>
                                            <div>
                                                <div class="fw-semibold"><?= htmlspecialchars($link['parent_name']) ?></div>
                                                <small class="text-muted">@<?= htmlspecialchars($link['parent_username']) ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center arrow-icon"><i class="fas fa-long-arrow-alt-right"></i></td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="avatar avatar-student">🎓</div>
                                            <div>
                                                <div class="fw-semibold"><?= htmlspecialchars($link['student_name']) ?></div>
                                                <small class="text-muted">Grade <?= $link['grade_level'] ?>-<?= $link['section'] ?></small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><span class="badge rounded-pill bg-success"><?= htmlspecialchars($link['relationship']) ?></span></td>
                                    <td><small><?= date('M d, Y', strtotime($link['linked_date'])) ?></small></td>
                                    <td>
                                        <form method="POST" onsubmit="return confirm('Remove this link?')">
                                            <input type="hidden" name="link_id" value="<?= $link['id'] ?>">
                                            <button type="submit" name="remove_link" class="btn btn-sm btn-outline-danger">
                                                <i class="fas fa-unlink"></i> Remove
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                    <?php else: ?>
                    <div class="empty-state">
                        <div style="font-size:60px">🔗</div>
                        <h5 class="mt-3">No links yet</h5>
                        <p>Use the form on the left to connect a parent to their child's student account.</p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
