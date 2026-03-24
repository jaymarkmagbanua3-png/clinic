<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? null) !== 'admin') {
    header("Location: ../login.php");
    exit();
}

require_once '../config/database.php';

// Check if database tables exist
$check_tables = $conn->query("SHOW TABLES LIKE 'system_backups'");
if ($check_tables->num_rows == 0) {
    echo "<div class='alert alert-danger'><strong>Error:</strong> Database not initialized. <a href='../setup_complete_features.php'>Run Setup</a></div>";
    exit;
}

$admin_id = $_SESSION['user_id'];

// Handle manual backup
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'create_backup') {
    $backup_name = 'backup_' . date('Y-m-d_H-i-s');
    $backup_path = '../backups/' . $backup_name . '.sql';
    
    // Create backups directory if not exists
    if (!is_dir('../backups')) {
        mkdir('../backups', 0755, true);
    }
    
    // Perform backup
    $host = $_ENV['DB_HOST'] ?? 'localhost';
    $db_name = $_ENV['DB_NAME'] ?? 'campus_bridge';
    $user = $_ENV['DB_USER'] ?? 'root';
    $pass = $_ENV['DB_PASS'] ?? '';
    
    $command = "mysqldump -h $host -u $user " . (!empty($pass) ? "-p$pass " : '') . "$db_name > " . escapeshellarg($backup_path);
    
    exec($command, $output, $return_var);
    
    if ($return_var == 0 && file_exists($backup_path)) {
        $backup_size = round(filesize($backup_path) / 1024 / 1024, 2) . ' MB';
        
        $stmt = $conn->prepare("
            INSERT INTO system_backups (backup_name, backup_path, backup_size, created_by, status)
            VALUES (?, ?, ?, ?, 'Completed')
        ");
        $stmt->bind_param("sssi", $backup_name, $backup_path, $backup_size, $admin_id);
        $stmt->execute();
        
        // Log audit
        $conn->query("INSERT INTO audit_log (user_id, action, table_name) VALUES ($admin_id, 'Created backup: $backup_name', 'system_backups')");
        
        $success_msg = "✅ Backup created successfully! Size: $backup_size";
    } else {
        $error_msg = "❌ Backup failed. Make sure mysqldump is installed and accessible.";
    }
}

// Handle backup schedule creation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'create_schedule') {
    $backup_name = htmlspecialchars($_POST['schedule_name']);
    $frequency = $_POST['frequency'];
    $scheduled_time = $_POST['scheduled_time'];
    $retention_days = intval($_POST['retention_days']);
    
    $stmt = $conn->prepare("
        INSERT INTO backup_schedule (backup_name, frequency, scheduled_time, retention_days, is_active)
        VALUES (?, ?, ?, ?, 1)
    ");
    $stmt->bind_param("sssi", $backup_name, $frequency, $scheduled_time, $retention_days);
    
    if ($stmt->execute()) {
        $conn->query("INSERT INTO audit_log (user_id, action, table_name) VALUES ($admin_id, 'Created backup schedule: $backup_name', 'backup_schedule')");
        $success_msg = "✅ Backup schedule created successfully!";
    } else {
        $error_msg = "❌ Error: " . $stmt->error;
    }
    $stmt->close();
}

// Handle backup restore
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'restore_backup') {
    $backup_id = intval($_POST['backup_id']);
    
    $backup = $conn->query("SELECT backup_path FROM system_backups WHERE id = $backup_id")->fetch_assoc();
    
    if ($backup && file_exists($backup['backup_path'])) {
        $host = 'localhost';
        $db_name = 'campus_bridge';
        $user = 'root';
        $pass = '';
        
        $command = "mysql -h $host -u $user -p$pass $db_name < " . escapeshellarg($backup['backup_path']);
        
        exec($command, $output, $return_var);
        
        if ($return_var == 0) {
            $conn->query("INSERT INTO audit_log (user_id, action, table_name) VALUES ($admin_id, 'Restored backup #$backup_id', 'system_backups')");
            $success_msg = "✅ Backup restored successfully!";
        } else {
            $error_msg = "❌ Restore failed. Please check the backup file.";
        }
    } else {
        $error_msg = "❌ Backup file not found.";
    }
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Backup & Recovery</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .backup-container {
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
            background: #009688;
            color: white;
            border-radius: 4px 4px 0 0;
        }
        .tab-content {
            display: none;
        }
        .tab-content.active {
            display: block;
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
        .card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 20px;
            margin-bottom: 20px;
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
        }
        .form-group button {
            background: #009688;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .form-group button:hover {
            background: #00897b;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }
        table th,
        table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        table th {
            background: #009688;
            color: white;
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
            background: #009688;
            color: white;
            border-radius: 3px;
            display: inline-block;
            border: none;
            cursor: pointer;
        }
        .btn-small:hover {
            background: #00897b;
        }
        .btn-danger {
            background: #dc3545;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 20px;
            text-align: center;
        }
        .stat-card h3 {
            margin: 0 0 10px 0;
            color: #666;
            font-size: 14px;
        }
        .stat-card .value {
            font-size: 32px;
            font-weight: bold;
            color: #009688;
        }
        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 3px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-badge.completed {
            background: #d4edda;
            color: #155724;
        }
        .status-badge.failed {
            background: #f8d7da;
            color: #721c24;
        }
        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <?php include '../includes/header.php'; ?>
    
    <div class="backup-container">
        <h2>💾 Backup & Recovery System</h2>
        
        <?php if (isset($success_msg)) echo "<div class='alert success'>$success_msg</div>"; ?>
        <?php if (isset($error_msg)) echo "<div class='alert error'>$error_msg</div>"; ?>
        
        <!-- STATISTICS -->
        <div class="stats-grid">
            <?php
            $total_backups = $conn->query("SELECT COUNT(*) as total FROM system_backups")->fetch_assoc()['total'];
            $total_size = $conn->query("SELECT SUM(CAST(SUBSTRING(backup_size, 1, POSITION(' ' IN backup_size)-1) AS DECIMAL(10,2))) as total FROM system_backups")->fetch_assoc()['total'];
            $latest_backup = $conn->query("SELECT created_at FROM system_backups ORDER BY created_at DESC LIMIT 1")->fetch_assoc();
            
            echo "<div class='stat-card'><h3>Total Backups</h3><div class='value'>$total_backups</div></div>";
            echo "<div class='stat-card'><h3>Total Size</h3><div class='value'>" . ($total_size ?? '0') . " MB</div></div>";
            echo "<div class='stat-card'><h3>Last Backup</h3><div class='value'>" . ($latest_backup ? date('d-m-Y', strtotime($latest_backup['created_at'])) : 'Never') . "</div></div>";
            ?>
        </div>
        
        <div class="tabs">
            <button class="tab-btn active" onclick="switchTab('manual')">⚙️ Manual Backup</button>
            <button class="tab-btn" onclick="switchTab('scheduled')">📅 Scheduled Backups</button>
            <button class="tab-btn" onclick="switchTab('history')">📋 Backup History</button>
        </div>
        
        <!-- MANUAL BACKUP TAB -->
        <div id="manual" class="tab-content active">
            <h3>Create Manual Backup</h3>
            <div class="card">
                <p>Click the button below to create an immediate backup of your database. This backup can be used to restore your system in case of data loss.</p>
                <form method="POST">
                    <input type="hidden" name="action" value="create_backup">
                    <div class="form-group">
                        <button type="submit">💾 Create Backup Now</button>
                    </div>
                </form>
                <p style="color: #666; font-size: 14px; margin-top: 10px;">
                    <strong>Note:</strong> Backups are stored in the backups/ directory. Keep at least one backup from each month for safety.
                </p>
            </div>
        </div>
        
        <!-- SCHEDULED BACKUPS TAB -->
        <div id="scheduled" class="tab-content">
            <h3>Backup Schedule</h3>
            
            <div class="card">
                <h4>Create New Schedule</h4>
                <form method="POST">
                    <input type="hidden" name="action" value="create_schedule">
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Schedule Name *</label>
                            <input type="text" name="schedule_name" placeholder="e.g., Daily Backup" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Frequency *</label>
                            <select name="frequency" required>
                                <option value="">Select Frequency</option>
                                <option value="Daily">Daily</option>
                                <option value="Weekly">Weekly</option>
                                <option value="Monthly">Monthly</option>
                            </select>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label>Scheduled Time *</label>
                            <input type="time" name="scheduled_time" required>
                        </div>
                        
                        <div class="form-group">
                            <label>Retention Period (days) *</label>
                            <input type="number" name="retention_days" value="30" min="7" max="365" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit">➕ Create Schedule</button>
                    </div>
                </form>
            </div>
            
            <h3>Active Schedules</h3>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Frequency</th>
                        <th>Time</th>
                        <th>Last Run</th>
                        <th>Next Run</th>
                        <th>Retention</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $schedules = $conn->query("SELECT * FROM backup_schedule WHERE is_active = TRUE ORDER BY backup_name");
                    
                    if ($schedules->num_rows > 0) {
                        while ($schedule = $schedules->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>{$schedule['backup_name']}</td>";
                            echo "<td>{$schedule['frequency']}</td>";
                            echo "<td>{$schedule['scheduled_time']}</td>";
                            echo "<td>" . ($schedule['last_run'] ? date('d-m-Y H:i', strtotime($schedule['last_run'])) : 'Never') . "</td>";
                            echo "<td>" . ($schedule['next_run'] ? date('d-m-Y H:i', strtotime($schedule['next_run'])) : 'Pending') . "</td>";
                            echo "<td>{$schedule['backup_retention_days']} days</td>";
                            echo "<td><button class='btn-small btn-danger' onclick=\"return confirm('Delete this schedule?')\">🗑️ Delete</button></td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7' style='text-align: center;'>No scheduled backups configured yet.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        
        <!-- BACKUP HISTORY TAB -->
        <div id="history" class="tab-content">
            <h3>Backup History</h3>
            <table>
                <thead>
                    <tr>
                        <th>Backup Name</th>
                        <th>Size</th>
                        <th>Status</th>
                        <th>Created By</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $backups = $conn->query("
                        SELECT sb.*, u.full_name as created_by_name
                        FROM system_backups sb
                        LEFT JOIN users u ON sb.created_by = u.id
                        ORDER BY sb.created_at DESC
                        LIMIT 50
                    ");
                    
                    if ($backups->num_rows > 0) {
                        while ($backup = $backups->fetch_assoc()) {
                            $badge_class = $backup['status'] == 'Completed' ? 'completed' : 'failed';
                            
                            echo "<tr>";
                            echo "<td>{$backup['backup_name']}</td>";
                            echo "<td>{$backup['backup_size']}</td>";
                            echo "<td><span class='status-badge {$badge_class}'>{$backup['status']}</span></td>";
                            echo "<td>" . ($backup['created_by_name'] ?? 'System') . "</td>";
                            echo "<td>" . date('d-m-Y H:i', strtotime($backup['created_at'])) . "</td>";
                            echo "<td>";
                            
                            if ($backup['status'] == 'Completed') {
                                echo "<form method='POST' style='display: inline;'>";
                                echo "<input type='hidden' name='action' value='restore_backup'>";
                                echo "<input type='hidden' name='backup_id' value='{$backup['id']}'>";
                                echo "<button type='submit' class='btn-small' onclick=\"return confirm('Restore this backup? This will overwrite current data.')\">🔄 Restore</button>";
                                echo "</form>";
                            }
                            
                            echo "<a href='" . $backup['backup_path'] . "' class='btn-small'>📥 Download</a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' style='text-align: center;'>No backups found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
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
