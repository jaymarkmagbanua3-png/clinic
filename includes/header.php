<?php 
require_once __DIR__ . '/../config/database.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    $current_dir = basename(dirname($_SERVER['PHP_SELF']));
    $login_path = in_array($current_dir, ['student', 'teacher', 'admin', 'parent']) ? '../login.php' : 'login.php';
    header("Location: " . $login_path);
    exit;
}

// Set default session values if missing
$_SESSION['role'] = $_SESSION['role'] ?? 'student';
$_SESSION['full_name'] = $_SESSION['full_name'] ?? $_SESSION['username'] ?? 'User';

// Dynamic path logic
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
if (in_array($current_dir, ['student', 'teacher', 'admin', 'parent'])) {
    $base_path = '../';
    $role_path = '';
} else {
    $base_path = '';
    $role_path = $_SESSION['role'] . '/';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Campus Bridge - Complete School Management System. Manage classes, students, teachers, and parents with our comprehensive educational platform.">
    <meta name="keywords" content="school management, education system, campus bridge, student portal, teacher dashboard, parent portal, class management, attendance system, grade management">
    <meta name="author" content="Campus Bridge System">
    <meta name="robots" content="index, follow">
    <meta property="og:title" content="Campus Bridge - School Management System">
    <meta property="og:description" content="Complete school management system for educational institutions">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    <meta property="og:image" content="<?php echo $base_path; ?>assets/images/campus-bridge-logo.png">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Campus Bridge - School Management System">
    <meta name="twitter:description" content="Complete school management system for educational institutions">
    <meta name="theme-color" content="#667eea">
    <link rel="canonical" href="<?php echo (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI']; ?>">
    <title>Campus Bridge - <?= ucfirst(htmlspecialchars($_SESSION['role'])) ?> Portal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= $base_path ?>assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Modern UI Enhancements */
        :root {
            --sidebar-width: 260px;
            --navbar-height: 70px;
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --glass-bg: rgba(255, 255, 255, 0.95);
            --shadow-soft: 0 4px 20px rgba(0,0,0,0.08);
            --shadow-hover: 0 8px 30px rgba(0,0,0,0.12);
            --transition-smooth: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Smooth Scrolling */
        html { scroll-behavior: smooth; }

        /* Enhanced Navbar */
        .navbar {
            height: var(--navbar-height);
            background: var(--primary-gradient) !important;
            box-shadow: var(--shadow-soft);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .navbar-brand {
            font-size: 1.4rem;
            font-weight: 700;
            letter-spacing: -0.5px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .navbar-brand i {
            font-size: 1.6rem;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-3px); }
        }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 15px;
            background: rgba(255,255,255,0.15);
            padding: 8px 16px;
            border-radius: 50px;
            backdrop-filter: blur(10px);
        }

        .user-menu .btn {
            border-radius: 50px;
            padding: 8px 20px;
            font-weight: 500;
            transition: var(--transition-smooth);
        }

        .user-menu .btn:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        /* Enhanced Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(0,0,0,0.05);
            box-shadow: var(--shadow-soft);
            min-height: calc(100vh - var(--navbar-height));
            padding: 25px 15px;
            position: sticky;
            top: var(--navbar-height);
        }

        .sidebar h5 {
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #6c757d;
            margin-bottom: 20px;
            padding-left: 10px;
        }

        .sidebar .menu-btn {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            margin-bottom: 8px;
            border-radius: 12px;
            color: #495057;
            font-weight: 500;
            transition: var(--transition-smooth);
            border: none;
            background: transparent;
            width: 100%;
            text-align: left;
            position: relative;
            overflow: hidden;
        }

        .sidebar .menu-btn::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: var(--primary-gradient);
            transform: scaleY(0);
            transition: transform 0.3s;
        }

        .sidebar .menu-btn:hover,
        .sidebar .menu-btn.active {
            background: linear-gradient(135deg, rgba(102,126,234,0.1) 0%, rgba(118,75,162,0.1) 100%);
            color: #667eea;
            transform: translateX(5px);
        }

        .sidebar .menu-btn:hover::before,
        .sidebar .menu-btn.active::before {
            transform: scaleY(1);
        }

        .sidebar .menu-btn i {
            font-size: 1.2rem;
            width: 24px;
            text-align: center;
        }

        /* Main Content Area */
        .main-content {
            background: #f8f9fa;
            min-height: calc(100vh - var(--navbar-height));
            padding: 30px;
        }

        /* Mobile Responsive */
        @media (max-width: 991px) {
            .sidebar {
                position: fixed;
                left: -100%;
                top: var(--navbar-height);
                z-index: 1000;
                transition: left 0.3s ease;
                width: 280px;
            }
            
            .sidebar.show {
                left: 0;
            }
            
            .sidebar-overlay {
                display: none;
                position: fixed;
                top: var(--navbar-height);
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0,0,0,0.5);
                z-index: 999;
            }
            
            .sidebar-overlay.show {
                display: block;
            }
            
            .main-content {
                padding: 20px;
            }
        }

        @media (max-width: 576px) {
            .user-menu {
                padding: 6px 12px;
            }
            
            .user-menu span {
                display: none;
            }
            
            .navbar-brand span {
                font-size: 1.1rem;
            }
        }

        /* Animations */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeInUp 0.5s ease-out;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark fixed-top">
    <div class="container-fluid">
        <button class="btn btn-outline-light d-lg-none me-2" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <a class="navbar-brand" href="#">
            <i class="fas fa-graduation-cap"></i>
            <span>Campus Bridge</span>
        </a>
        <div class="navbar-nav ms-auto user-menu">
            <span class="text-white">
                <i class="fas fa-user-circle me-1"></i>
                <?= htmlspecialchars($_SESSION['full_name']) ?>
            </span>
            <a href="<?= $base_path ?>do_logout.php" class="btn btn-light btn-sm">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    </div>
</nav>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="container-fluid" style="padding-top: var(--navbar-height);">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-auto p-0">
            <div class="sidebar" id="sidebar">
                <h5><?= ucfirst(htmlspecialchars($_SESSION['role'])) ?> Menu</h5>
                
                <?php if($_SESSION['role'] == 'student'): ?>
                    <a href="<?= $role_path ?>dashboard.php" class="menu-btn <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
                        <i class="fas fa-chart-line"></i> My Dashboard
                    </a>
                    <a href="<?= $base_path ?>events.php" class="menu-btn">
                        <i class="fas fa-calendar-alt"></i> Events Calendar
                    </a>
                    <a href="<?= $base_path ?>leaves.php" class="menu-btn">
                        <i class="fas fa-file-medical"></i> Leave Request
                    </a>
                    <a href="<?= $base_path ?>notifications.php" class="menu-btn">
                        <i class="fas fa-bell"></i> Notifications
                    </a>
                <?php endif; ?>

                <?php if($_SESSION['role'] == 'parent'): ?>
                    <a href="<?= $role_path ?>dashboard.php" class="menu-btn <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
                        <i class="fas fa-chart-line"></i> Dashboard
                    </a>
                    <a href="<?= $base_path ?>messages_final.php" class="menu-btn">
                        <i class="fas fa-comments"></i> Public Chat
                    </a>
                    <a href="<?= $base_path ?>pm_database.php" class="menu-btn">
                        <i class="fas fa-envelope"></i> Private Messages
                    </a>
                    <a href="<?= $base_path ?>events.php" class="menu-btn">
                        <i class="fas fa-calendar-alt"></i> Events Calendar
                    </a>
                    <a href="<?= $base_path ?>notifications.php" class="menu-btn">
                        <i class="fas fa-bell"></i> Notifications
                    </a>
                <?php endif; ?>

                <?php if($_SESSION['role'] == 'teacher'): ?>
                    <a href="<?= $role_path ?>dashboard.php" class="menu-btn <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
                        <i class="fas fa-chart-line"></i> Dashboard
                    </a>
                    <a href="<?= $base_path ?>messages_final.php" class="menu-btn">
                        <i class="fas fa-comments"></i> Public Chat
                    </a>
                    <a href="<?= $base_path ?>pm_database.php" class="menu-btn">
                        <i class="fas fa-envelope"></i> Private Messages
                    </a>
                    <a href="<?= $role_path ?>mark_attendance.php" class="menu-btn <?= basename($_SERVER['PHP_SELF']) == 'mark_attendance.php' ? 'active' : '' ?>">
                        <i class="fas fa-clipboard-check"></i> Mark Attendance
                    </a>
                    <a href="<?= $role_path ?>input_grades.php" class="menu-btn <?= basename($_SERVER['PHP_SELF']) == 'input_grades.php' ? 'active' : '' ?>">
                        <i class="fas fa-edit"></i> Input Grades
                    </a>
                    <a href="<?= $role_path ?>assignments.php" class="menu-btn <?= basename($_SERVER['PHP_SELF']) == 'assignments.php' ? 'active' : '' ?>">
                        <i class="fas fa-tasks"></i> Assignments
                    </a>
                    <a href="<?= $base_path ?>events.php" class="menu-btn">
                        <i class="fas fa-calendar-alt"></i> Events Calendar
                    </a>
                    <a href="<?= $base_path ?>notifications.php" class="menu-btn">
                        <i class="fas fa-bell"></i> Notifications
                    </a>
                <?php endif; ?>

                <?php if($_SESSION['role'] == 'admin'): ?>
                    <a href="<?= $role_path ?>dashboard.php" class="menu-btn <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
                        <i class="fas fa-chart-line"></i> Dashboard
                    </a>
                    <a href="<?= $base_path ?>pm_database.php" class="menu-btn">
                        <i class="fas fa-envelope"></i> Private Messages
                    </a>
                    <a href="<?= $role_path ?>manage_classes.php" class="menu-btn <?= basename($_SERVER['PHP_SELF']) == 'manage_classes.php' ? 'active' : '' ?>">
                        <i class="fas fa-chalkboard"></i> Manage Classes
                    </a>
                    <a href="<?= $role_path ?>manage_parent_links.php" class="menu-btn <?= basename($_SERVER['PHP_SELF']) == 'manage_parent_links.php' ? 'active' : '' ?>">
                        <i class="fas fa-link"></i> Parent Links
                    </a>
                    <a href="<?= $role_path ?>manage_events.php" class="menu-btn <?= basename($_SERVER['PHP_SELF']) == 'manage_events.php' ? 'active' : '' ?>">
                        <i class="fas fa-calendar-plus"></i> Manage Events
                    </a>
                    <a href="<?= $base_path ?>events.php" class="menu-btn">
                        <i class="fas fa-calendar"></i> Events Calendar
                    </a>
                    <a href="<?= $role_path ?>reports.php" class="menu-btn <?= basename($_SERVER['PHP_SELF']) == 'reports.php' ? 'active' : '' ?>">
                        <i class="fas fa-chart-bar"></i> Reports
                    </a>
                    <a href="<?= $role_path ?>backup.php" class="menu-btn <?= basename($_SERVER['PHP_SELF']) == 'backup.php' ? 'active' : '' ?>">
                        <i class="fas fa-database"></i> Backup
                    </a>
                    <a href="<?= $base_path ?>leaves.php" class="menu-btn">
                        <i class="fas fa-file-medical"></i> Leave Requests
                    </a>
                    <a href="<?= $base_path ?>notifications.php" class="menu-btn">
                        <i class="fas fa-bell"></i> Notifications
                    </a>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col main-content">