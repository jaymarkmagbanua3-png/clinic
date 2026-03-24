<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'config/database.php';

// Check if database tables exist
$check_tables = $conn->query("SHOW TABLES LIKE 'notifications'");
if ($check_tables->num_rows == 0) {
    echo "<div class='alert alert-danger'><strong>Error:</strong> Database not initialized. <a href='setup_complete_features.php'>Run Setup</a></div>";
    exit;
}

$user_id = $_SESSION['user_id'];

// Handle notification settings update
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update_settings') {
    $email_notifications = isset($_POST['email_notifications']) ? 1 : 0;
    $sms_notifications = isset($_POST['sms_notifications']) ? 1 : 0;
    $phone_number = htmlspecialchars($_POST['phone_number'] ?? '');
    $notification_types = implode(',', $_POST['notification_types'] ?? []);
    
    // Check if settings exist
    $check_stmt = $conn->prepare("SELECT id FROM notification_settings WHERE user_id = ?");
    $check_stmt->bind_param("i", $user_id);
    $check_stmt->execute();
    $check = $check_stmt->get_result();
    $check_stmt->close();
    
    if ($check->num_rows > 0) {
        $stmt = $conn->prepare("
            UPDATE notification_settings 
            SET email_notifications = ?, sms_notifications = ?, phone_number = ?, notification_types = ?
            WHERE user_id = ?
        ");
        $stmt->bind_param("iissi", $email_notifications, $sms_notifications, $phone_number, $notification_types, $user_id);
    } else {
        $stmt = $conn->prepare("
            INSERT INTO notification_settings (user_id, email_notifications, sms_notifications, phone_number, notification_types)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->bind_param("iisss", $user_id, $email_notifications, $sms_notifications, $phone_number, $notification_types);
    }
    
    if ($stmt->execute()) {
        $success_msg = "✅ Notification settings updated!";
    } else {
        $error_msg = "❌ Error: " . $stmt->error;
    }
    $stmt->close();
}

// Get current settings
$settings_stmt = $conn->prepare("SELECT * FROM notification_settings WHERE user_id = ?");
$settings_stmt->bind_param("i", $user_id);
$settings_stmt->execute();
$settings = $settings_stmt->get_result();
$current_settings = $settings->fetch_assoc();
$settings_stmt->close();

// Get user notifications
$notifications_stmt = $conn->prepare("
    SELECT * FROM notifications
    WHERE recipient_id = ?
    ORDER BY created_at DESC
    LIMIT 20
");
$notifications_stmt->bind_param("i", $user_id);
$notifications_stmt->execute();
$notifications = $notifications_stmt->get_result();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notification Center</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .notification-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 15px;
        }
        .tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #ddd;
        }
        .tabs button {
            flex: 1;
            min-width: 140px;
            padding: 10px 20px;
            border: none;
            background: #f0f0f0;
            cursor: pointer;
            font-size: 16px;
        }
        .tabs button.active {
            background: #E91E63;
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
        .settings-form {
            background: white;
            padding: 20px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }
        .form-group input[type="checkbox"] {
            margin-right: 10px;
            width: auto;
        }
        .checkbox-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 10px;
            margin-top: 10px;
        }
        .checkbox-group label {
            display: flex;
            align-items: center;
            margin-bottom: 0;
            font-weight: normal;
        }
        .form-group input[type="text"],
        .form-group input[type="tel"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        .form-group button {
            background: #E91E63;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }
        .form-group button:hover {
            background: #c2185b;
        }
        .notification-item {
            background: white;
            border-left: 4px solid #E91E63;
            padding: 15px;
            margin-bottom: 10px;
            border-radius: 2px;
            transition: background 0.3s;
        }
        .notification-item.unread {
            background: #fff3e0;
            border-left-color: #FF9800;
        }
        .notification-item:hover {
            background: #f5f5f5;
        }
        .notification-item h4 {
            margin: 0 0 5px 0;
            color: #333;
        }
        .notification-item p {
            margin: 5px 0;
            color: #666;
            font-size: 14px;
        }
        .notification-time {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
        }
        .notification-badge {
            display: inline-block;
            background: #E91E63;
            color: white;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 12px;
            margin-right: 5px;
        }
        .empty-state {
            text-align: center;
            padding: 40px;
            color: #999;
        }
        .section-title {
            border-bottom: 2px solid #E91E63;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="notification-container">
        <h2>🔔 Notification Center</h2>
        
        <?php if (isset($success_msg)) echo "<div class='alert success'>$success_msg</div>"; ?>
        <?php if (isset($error_msg)) echo "<div class='alert error'>$error_msg</div>"; ?>
        
        <div class="tabs">
            <button class="tab-btn active" onclick="switchTab('notifications')">📬 Notifications</button>
            <button class="tab-btn" onclick="switchTab('settings')">⚙️ Settings</button>
        </div>
        
        <!-- NOTIFICATIONS TAB -->
        <div id="notifications" class="tab-content active">
            <h3>Recent Notifications</h3>
            
            <?php
            if ($notifications->num_rows > 0) {
                while ($notif = $notifications->fetch_assoc()) {
                    $badge_type = $notif['notification_type'];
                    $read_class = $notif['is_read'] ? '' : 'unread';
                    
                    echo "<div class='notification-item $read_class'>";
                    echo "<span class='notification-badge'>$badge_type</span>";
                    echo "<h4>" . htmlspecialchars($notif['title']) . "</h4>";
                    echo "<p>" . htmlspecialchars($notif['message']) . "</p>";
                    echo "<div class='notification-time'>" . date('d-m-Y H:i', strtotime($notif['created_at'])) . "</div>";
                    echo "</div>";
                }
                
                // Mark all as read
                $update_stmt = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE recipient_id = ?");
                $update_stmt->bind_param("i", $user_id);
                $update_stmt->execute();
                $update_stmt->close();
            } else {
                echo "<div class='empty-state'>";
                echo "<p>📭 No notifications yet</p>";
                echo "</div>";
            }
            ?>
        </div>
        
        <!-- SETTINGS TAB -->
        <div id="settings" class="tab-content">
            <h3 class="section-title">Notification Preferences</h3>
            
            <div class="settings-form">
                <form method="POST">
                    <input type="hidden" name="action" value="update_settings">
                    
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="email_notifications" 
                                   <?php echo ($current_settings && $current_settings['email_notifications']) ? 'checked' : ''; ?>>
                            <strong>Email Notifications</strong>
                        </label>
                        <p style="margin-top: 5px; color: #666;">Receive important updates via email</p>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <input type="checkbox" name="sms_notifications"
                                   <?php echo ($current_settings && $current_settings['sms_notifications']) ? 'checked' : ''; ?>>
                            <strong>SMS Notifications</strong>
                        </label>
                        <p style="margin-top: 5px; color: #666;">Receive critical alerts via SMS</p>
                    </div>
                    
                    <div class="form-group">
                        <label>Phone Number (for SMS)</label>
                        <input type="tel" name="phone_number" placeholder="+1234567890" 
                               value="<?php echo htmlspecialchars($current_settings['phone_number'] ?? ''); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label><strong>Notification Types</strong></label>
                        <div class="checkbox-group">
                            <label>
                                <input type="checkbox" name="notification_types[]" value="Attendance"
                                    <?php echo (strpos($current_settings['notification_types'] ?? '', 'Attendance') !== false) ? 'checked' : ''; ?>>
                                📋 Attendance Alerts
                            </label>
                            <label>
                                <input type="checkbox" name="notification_types[]" value="Grade"
                                    <?php echo (strpos($current_settings['notification_types'] ?? '', 'Grade') !== false) ? 'checked' : ''; ?>>
                                📝 Grade Updates
                            </label>
                            <label>
                                <input type="checkbox" name="notification_types[]" value="Assignment"
                                    <?php echo (strpos($current_settings['notification_types'] ?? '', 'Assignment') !== false) ? 'checked' : ''; ?>>
                                ✏️ Assignment Reminders
                            </label>
                            <label>
                                <input type="checkbox" name="notification_types[]" value="Leave"
                                    <?php echo (strpos($current_settings['notification_types'] ?? '', 'Leave') !== false) ? 'checked' : ''; ?>>
                                🚑 Leave Approvals
                            </label>
                            <label>
                                <input type="checkbox" name="notification_types[]" value="Alert"
                                    <?php echo (strpos($current_settings['notification_types'] ?? '', 'Alert') !== false) ? 'checked' : ''; ?>>
                                ⚠️ System Alerts
                            </label>
                            <label>
                                <input type="checkbox" name="notification_types[]" value="General"
                                    <?php echo (strpos($current_settings['notification_types'] ?? '', 'General') !== false) ? 'checked' : ''; ?>>
                                📢 General Announcements
                            </label>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit">💾 Save Preferences</button>
                    </div>
                </form>
            </div>
            
            <h3 class="section-title" style="margin-top: 40px;">Notification FAQ</h3>
            <div style="background: white; padding: 20px; border-radius: 4px; border: 1px solid #ddd;">
                <h4>When will I receive notifications?</h4>
                <p>Notifications are sent when:</p>
                <ul>
                    <li>Your attendance drops below 75%</li>
                    <li>New grades are posted</li>
                    <li>New assignments are created</li>
                    <li>Your leave request is approved/rejected</li>
                    <li>System maintenance alerts</li>
                </ul>
                
                <h4>What if I'm not receiving SMS?</h4>
                <p>Make sure you've entered a valid phone number in the settings above and enabled SMS notifications.</p>
            </div>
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
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
