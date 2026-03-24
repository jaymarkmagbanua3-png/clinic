<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/database.php';

// Check if database tables exist
$check_tables = $conn->query("SHOW TABLES LIKE 'leave_requests'");
if ($check_tables->num_rows == 0) {
    echo "<div class='alert alert-danger'><strong>Error:</strong> Database not initialized. <a href='setup_complete_features.php'>Run Setup</a></div>";
    exit;
}

$user_id = $_SESSION['user_id'];
$role = $_SESSION['role'] ?? 'student';

// Handle leave request creation (for students)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'request_leave') {
    if ($role != 'student') {
        $error_msg = "❌ Only students can request leave";
    } else {
        // Use user_id as student_id (from users table)
        $student_id = $user_id;
        
        $leave_type_id = intval($_POST['leave_type_id'] ?? 0);
        $start_date = $_POST['start_date'] ?? '';
        $end_date = $_POST['end_date'] ?? '';
        $reason = htmlspecialchars($_POST['reason'] ?? '');
        
        if (empty($start_date) || empty($end_date) || $leave_type_id <= 0) {
            $error_msg = "❌ Please fill all required fields!";
        } else {
            // Calculate number of days
            $start = new DateTime($start_date);
            $end = new DateTime($end_date);
            $interval = $start->diff($end);
            $number_of_days = $interval->days + 1;
            
            $stmt = $conn->prepare("
                INSERT INTO leave_requests (student_id, leave_type_id, start_date, end_date, number_of_days, reason, status)
                VALUES (?, ?, ?, ?, ?, ?, 'Pending')
            ");
            
            if ($stmt) {
                $stmt->bind_param("iissis", $student_id, $leave_type_id, $start_date, $end_date, $number_of_days, $reason);
                
                if ($stmt->execute()) {
                    $leave_id = $stmt->insert_id;
                    $conn->query("INSERT INTO audit_log (user_id, action, table_name, record_id) VALUES ($user_id, 'Requested leave', 'leave_requests', $leave_id)");
                    $success_msg = "✅ Leave request submitted successfully!";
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

// Handle approve/reject (for admin)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'process_leave') {
    if ($role != 'admin') {
        $error_msg = "❌ Only admin can process leave requests";
    } else {
        $leave_id = intval($_POST['leave_id']);
        $status = $_POST['status']; // 'Approved' or 'Rejected'
        $rejection_reason = htmlspecialchars($_POST['rejection_reason'] ?? '');
        
        $stmt = $conn->prepare("
            UPDATE leave_requests
            SET status = ?, approved_by = ?, approval_date = NOW(), rejection_reason = ?
            WHERE id = ?
        ");
        
        $stmt->bind_param("siss", $status, $user_id, $rejection_reason, $leave_id);
        
        if ($stmt->execute()) {
            $success_msg = "✅ Leave request " . strtolower($status) . " successfully!";
            // Log audit
            $conn->query("INSERT INTO audit_log (user_id, action, table_name, record_id) VALUES ($user_id, '$status leave request #$leave_id', 'leave_requests', $leave_id)");
        }
        $stmt->close();
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $role == 'admin' ? 'Admin' : 'Student'; ?> - Leave Management</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .container {
            max-width: 1000px;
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
            background: #FF9800;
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
            min-height: 80px;
        }
        .form-group button {
            background: #FF9800;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .form-group button:hover {
            background: #e68900;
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
        .badge.approved {
            background: #28a745;
            color: white;
        }
        .badge.rejected {
            background: #dc3545;
            color: white;
        }
        .leave-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 15px;
            margin-bottom: 15px;
        }
        .leave-card h4 {
            margin-top: 0;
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
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <h2>🚑 Leave Management</h2>
        
        <?php if (isset($success_msg)) echo "<div class='alert success'>$success_msg</div>"; ?>
        <?php if (isset($error_msg)) echo "<div class='alert error'>$error_msg</div>"; ?>
        
        <?php if ($role == 'student'): ?>
            <!-- STUDENT TABS -->
            <div class="tabs">
                <button class="tab-btn active" onclick="switchTab('request')">📝 Request Leave</button>
                <button class="tab-btn" onclick="switchTab('history')">📋 My Applications</button>
            </div>
            
            <!-- REQUEST LEAVE TAB -->
            <div id="request" class="tab-content active">
                <h3>Request Leave</h3>
                <div class="leave-card">
                    <form method="POST">
                        <input type="hidden" name="action" value="request_leave">
                        
                        <div class="form-group">
                            <label>Leave Type *</label>
                            <select name="leave_type_id" required>
                                <option value="">Select Leave Type</option>
                                <?php
                                $leave_types = $conn->query("SELECT id, name, max_days_per_year FROM leave_types WHERE 1");
                                while ($lt = $leave_types->fetch_assoc()) {
                                    echo "<option value='{$lt['id']}'>{$lt['name']} (Max: {$lt['max_days_per_year']} days/year)</option>";
                                }
                                ?>
                            </select>
                        </div>
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label>From Date *</label>
                                <input type="date" name="start_date" required>
                            </div>
                            <div class="form-group">
                                <label>To Date *</label>
                                <input type="date" name="end_date" required>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Reason for Leave</label>
                            <textarea name="reason" placeholder="Explain why you need leave..."></textarea>
                        </div>
                        
                        <div class="form-group">
                            <button type="submit">📤 Submit Request</button>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- HISTORY TAB -->
            <div id="history" class="tab-content">
                <h3>My Leave Applications</h3>
                <?php
                // Use user_id as student_id (from users table)
                $student_id = $user_id;
                
                $leaves = $conn->query("
                    SELECT lr.*, lt.name as leave_type
                    FROM leave_requests lr
                    JOIN leave_types lt ON lr.leave_type_id = lt.id
                    WHERE lr.student_id = $student_id
                    ORDER BY lr.requested_at DESC
                ");
                
                if ($leaves && $leaves->num_rows > 0) {
                    while ($leave = $leaves->fetch_assoc()) {
                        $badge_class = $leave['status'] == 'Approved' ? 'approved' : ($leave['status'] == 'Pending' ? 'pending' : 'rejected');
                        echo "<div class='leave-card'>";
                            echo "<h4>{$leave['leave_type']}</h4>";
                            echo "<p><strong>From:</strong> " . date('d-m-Y', strtotime($leave['start_date'])) . " | <strong>To:</strong> " . date('d-m-Y', strtotime($leave['end_date'])) . " | <strong>Days:</strong> {$leave['number_of_days']}</p>";
                            echo "<p><strong>Status:</strong> <span class='badge {$badge_class}'>{$leave['status']}</span></p>";
                            if ($leave['reason']) {
                                echo "<p><strong>Reason:</strong> " . htmlspecialchars($leave['reason']) . "</p>";
                            }
                            if ($leave['rejection_reason']) {
                                echo "<p><strong>Rejection Reason:</strong> " . htmlspecialchars($leave['rejection_reason']) . "</p>";
                            }
                            echo "</div>";
                    }
                } else {
                    echo "<p>No leave applications yet.</p>";
                }
                ?>
            </div>
            
        <?php elseif ($role == 'admin'): ?>
            <!-- ADMIN TABS -->
            <div class="tabs">
                <button class="tab-btn active" onclick="switchTab('pending')">⏳ Pending Requests</button>
                <button class="tab-btn" onclick="switchTab('processed')">✅ Processed Requests</button>
            </div>
            
            <!-- PENDING REQUESTS TAB -->
            <div id="pending" class="tab-content active">
                <h3>Pending Leave Requests</h3>
                <?php
                $pending = $conn->query("
                    SELECT lr.*, lt.name as leave_type, u.full_name as student_name, c.name as class_name
                    FROM leave_requests lr
                    JOIN leave_types lt ON lr.leave_type_id = lt.id
                    JOIN users u ON lr.student_id = u.id
                    LEFT JOIN student_class_enrollment sce ON lr.student_id = sce.student_id AND sce.academic_year = YEAR(NOW())
                    LEFT JOIN classes c ON sce.class_id = c.id
                    WHERE lr.status = 'Pending'
                    ORDER BY lr.requested_at DESC
                ");
                
                if ($pending->num_rows > 0) {
                    while ($leave = $pending->fetch_assoc()) {
                        echo "<div class='leave-card'>";
                        echo "<h4>{$leave['student_name']} - {$leave['leave_type']}</h4>";
                        echo "<p><strong>Class:</strong> " . ($leave['class_name'] ?? 'N/A') . " | <strong>Duration:</strong> {$leave['number_of_days']} days</p>";
                        echo "<p><strong>Period:</strong> " . date('d-m-Y', strtotime($leave['start_date'])) . " to " . date('d-m-Y', strtotime($leave['end_date'])) . "</p>";
                        if ($leave['reason']) {
                            echo "<p><strong>Reason:</strong> " . htmlspecialchars($leave['reason']) . "</p>";
                        }
                        
                        echo "<form method='POST' style='display: grid; grid-template-columns: 1fr 2fr; gap: 10px;'>";
                        echo "<input type='hidden' name='action' value='process_leave'>";
                        echo "<input type='hidden' name='leave_id' value='{$leave['id']}'>";
                        
                        echo "<div>";
                        echo "<select name='status' required>";
                        echo "<option value=''>Select Action</option>";
                        echo "<option value='Approved'>✅ Approve</option>";
                        echo "<option value='Rejected'>❌ Reject</option>";
                        echo "</select>";
                        echo "</div>";
                        
                        echo "<div>";
                        echo "<input type='text' name='rejection_reason' placeholder='Reason for rejection (if applicable)' style='width: 100%;'>";
                        echo "</div>";
                        
                        echo "<button type='submit'>Process</button>";
                        echo "</form>";
                        echo "</div>";
                    }
                } else {
                    echo "<p>No pending leave requests.</p>";
                }
                ?>
            </div>
            
            <!-- PROCESSED REQUESTS TAB -->
            <div id="processed" class="tab-content">
                <h3>Processed Leave Requests</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Student Name</th>
                            <th>Leave Type</th>
                            <th>Days</th>
                            <th>Period</th>
                            <th>Status</th>
                            <th>Approved By</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $processed = $conn->query("
                            SELECT lr.*, lt.name as leave_type, u.full_name as student_name, admin.full_name as approver
                            FROM leave_requests lr
                            JOIN leave_types lt ON lr.leave_type_id = lt.id
                            JOIN users u ON lr.student_id = u.id
                            LEFT JOIN users admin ON lr.approved_by = admin.id
                            WHERE lr.status IN ('Approved', 'Rejected')
                            ORDER BY lr.approval_date DESC
                            LIMIT 50
                        ");
                        
                        while ($leave = $processed->fetch_assoc()) {
                            $badge_class = $leave['status'] == 'Approved' ? 'approved' : 'rejected';
                            echo "<tr>";
                            echo "<td>{$leave['student_name']}</td>";
                            echo "<td>{$leave['leave_type']}</td>";
                            echo "<td>{$leave['number_of_days']}</td>";
                            echo "<td>" . date('d-m-Y', strtotime($leave['start_date'])) . " to " . date('d-m-Y', strtotime($leave['end_date'])) . "</td>";
                            echo "<td><span class='badge {$badge_class}'>{$leave['status']}</span></td>";
                            echo "<td>" . ($leave['approver'] ?? 'N/A') . "</td>";
                            echo "<td>" . date('d-m-Y', strtotime($leave['approval_date'])) . "</td>";
                            echo "</tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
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
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
