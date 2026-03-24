<?php
session_start();

// Simple login check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Students not allowed
if ($_SESSION['role'] === 'student') {
    header("Location: student/dashboard.php");
    exit;
}

// Get user info
$my_id = $_SESSION['user_id'];
$my_name = $_SESSION['full_name'] ?? $_SESSION['username'] ?? 'User';
$my_role = $_SESSION['role'] ?? 'user';

// Set role path for dashboard navigation
$role_path = $my_role;
if (in_array($my_role, ['admin', 'teacher', 'parent'])) {
    $role_path = $my_role;
} else {
    $role_path = 'admin'; // Default fallback
}

// Connect to database
$conn = null;
try {
    require_once 'config/database.php';
} catch (Exception $e) {
    // Database connection failed - continue with session-based system
    $conn = null;
}

// Create private_messages table if not exists (only if database is available)
if ($conn) {
    try {
        $conn->query("
            CREATE TABLE IF NOT EXISTS private_messages (
                id INT AUTO_INCREMENT PRIMARY KEY,
                sender_id INT NOT NULL,
                receiver_id INT NOT NULL,
                message TEXT NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                is_read BOOLEAN DEFAULT FALSE
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        ");
    } catch (Exception $e) {
        // Table creation failed - continue without database
        $conn = null;
    }
}

// Handle sending message
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'send_message') {
        $receiver_id = intval($_POST['receiver_id'] ?? 0);
        $message = trim($_POST['message'] ?? '');
        
        if ($receiver_id > 0 && $message !== '' && $conn) {
            try {
                // Verify receiver exists and is not a student
                $check_receiver = $conn->prepare("SELECT id, full_name, role, email FROM users WHERE id = ? AND role != 'student'");
                $check_receiver->bind_param("i", $receiver_id);
                $check_receiver->execute();
                $receiver_result = $check_receiver->get_result();
                
                if ($receiver_result->num_rows > 0) {
                    // Insert message into database
                    $stmt = $conn->prepare("INSERT INTO private_messages (sender_id, receiver_id, message) VALUES (?, ?, ?)");
                    $stmt->bind_param("iis", $my_id, $receiver_id, $message);
                    $stmt->execute();
                    $stmt->close();
                    
                    header("Location: pm_database.php?user_id=$receiver_id");
                    exit;
                }
                $check_receiver->close();
            } catch (Exception $e) {
                // Database operation failed - do nothing
            }
        }
    }
    
    if ($_POST['action'] === 'clear_messages') {
        try {
            // Clear ALL messages - fresh start with no fake messages
            $stmt = $conn->prepare("DELETE FROM private_messages WHERE sender_id = ? OR receiver_id = ?");
            $stmt->bind_param("ii", $my_id, $my_id);
            $stmt->execute();
            $stmt->close();
        } catch (Exception $e) {
            // Continue without showing error
        }
        
        header("Location: pm_database.php");
        exit;
    }
    
    if ($_POST['action'] === 'clear_all_fake') {
        try {
            // Clear ALL messages from system - COMPLETE RESET
            $stmt = $conn->prepare("DELETE FROM private_messages");
            $stmt->execute();
            $stmt->close();
            
            // Also remove fake users from database (users with generic names)
            $stmt = $conn->prepare("DELETE FROM users WHERE username IN ('admin', 'teacher', 'parent') AND full_name LIKE '%User'");
            $stmt->execute();
            $stmt->close();
        } catch (Exception $e) {
            // Continue without showing error
        }
        
        header("Location: pm_database.php");
        exit;
    }
}

// Get chat partner
$chat_user_id = intval($_GET['user_id'] ?? 0);
$chat_user = null;

if ($chat_user_id > 0) {
    try {
        $stmt = $conn->prepare("SELECT id, username, full_name, role, email FROM users WHERE id = ? AND role != 'student'");
        $stmt->bind_param("i", $chat_user_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $chat_user = $result->fetch_assoc();
        }
        $stmt->close();
    } catch (Exception $e) {
        // Continue without showing error
    }
}

// Get conversation from database ONLY - no session fallback
$current_conversation = [];
if ($chat_user_id > 0 && $chat_user && $conn) {
    try {
        $stmt = $conn->prepare("
            SELECT pm.*, u.full_name as sender_name, u.role as sender_role
            FROM private_messages pm
            JOIN users u ON pm.sender_id = u.id
            WHERE (pm.sender_id = ? AND pm.receiver_id = ?) OR (pm.sender_id = ? AND pm.receiver_id = ?)
            ORDER BY pm.created_at ASC
        ");
        $stmt->bind_param("iiii", $my_id, $chat_user_id, $chat_user_id, $my_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        while ($row = $result->fetch_assoc()) {
            $current_conversation[] = $row;
        }
        
        // Mark messages as read
        $update_stmt = $conn->prepare("UPDATE private_messages SET is_read = TRUE WHERE receiver_id = ? AND sender_id = ? AND is_read = FALSE");
        $update_stmt->bind_param("ii", $my_id, $chat_user_id);
        $update_stmt->execute();
        $update_stmt->close();
        
        $stmt->close();
    } catch (Exception $e) {
        // Database failed - no messages
        $current_conversation = [];
    }
}

// Get all users for sidebar - ONLY REAL DATABASE USERS
$sidebar_users = [];
if ($conn) {
    try {
        $stmt = $conn->prepare("SELECT id, username, full_name, role, email FROM users WHERE id != ? AND role != 'student' ORDER BY role, full_name");
        $stmt->bind_param("i", $my_id);
        $stmt->execute();
        $result = $stmt->get_result();

        while ($row = $result->fetch_assoc()) {
            $user_id = $row['id'];
            
            // Get unread count for this user
            try {
                $unread_stmt = $conn->prepare("SELECT COUNT(*) as unread_count FROM private_messages WHERE sender_id = ? AND receiver_id = ? AND is_read = FALSE");
                $unread_stmt->bind_param("ii", $user_id, $my_id);
                $unread_stmt->execute();
                $unread_result = $unread_stmt->get_result();
                $unread_count = $unread_result->fetch_assoc()['unread_count'];
                $unread_stmt->close();
            } catch (Exception $e) {
                $unread_count = 0;
            }
            
            $sidebar_users[] = [
                'id' => $row['id'],
                'username' => $row['username'],
                'name' => $row['full_name'],
                'role' => $row['role'],
                'email' => $row['email'],
                'unread_count' => $unread_count
            ];
        }
        $stmt->close();
    } catch (Exception $e) {
        // Database query failed
        $sidebar_users = [];
    }
} else {
    // NO DATABASE - NO USERS
    $sidebar_users = [];
}

// Get recent conversations
$recent_conversations = [];
try {
    $stmt = $conn->prepare("
        SELECT DISTINCT 
            CASE WHEN pm.sender_id = ? THEN pm.receiver_id ELSE pm.sender_id END as other_user_id,
            u.full_name, u.role, u.username,
            MAX(pm.created_at) as last_message_time
        FROM private_messages pm
        JOIN users u ON (CASE WHEN pm.sender_id = ? THEN pm.receiver_id ELSE pm.sender_id) = u.id
        WHERE (pm.sender_id = ? OR pm.receiver_id = ?) AND u.id != ?
        GROUP BY other_user_id, u.full_name, u.role, u.username
        ORDER BY last_message_time DESC
        LIMIT 10
    ");
    $stmt->bind_param("iiiii", $my_id, $my_id, $my_id, $my_id, $my_id);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($row = $result->fetch_assoc()) {
        $recent_conversations[] = $row;
    }
    $stmt->close();
} catch (Exception $e) {
    // Continue without recent conversations
}

// Role colors and icons
$role_colors = ['admin' => '#f5576c', 'teacher' => '#667eea', 'parent' => '#43e97b', 'student' => '#ffa726'];
$role_icons = ['admin' => '🛡️', 'teacher' => '👨‍🏫', 'parent' => '👨‍👧', 'student' => '🎓'];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Private Messages - Campus Bridge (Database)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { background: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .pm-container { max-width: 1400px; margin: 0 auto; padding: 20px; }
        .pm-card { background: white; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); overflow: hidden; }
        .pm-header { background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); color: white; padding: 24px; }
        .user-sidebar { background: #f8fafc; border-right: 1px solid #e5e7eb; min-height: 700px; }
        .user-item { padding: 16px 20px; border-bottom: 1px solid #e5e7eb; cursor: pointer; transition: all 0.2s; position: relative; }
        .user-item:hover { background: #f1f5f9; }
        .user-item.active { background: #dbeafe; border-left: 4px solid #2563eb; }
        .chat-area { height: 700px; display: flex; flex-direction: column; }
        .chat-header { padding: 20px 24px; border-bottom: 1px solid #e5e7eb; background: white; }
        .messages-container { flex: 1; overflow-y: auto; padding: 24px; background: #f8fafc; }
        .message { margin-bottom: 16px; display: flex; align-items: flex-end; }
        .message.sent { justify-content: flex-end; }
        .message.received { justify-content: flex-start; }
        .message-bubble { max-width: 65%; padding: 12px 16px; border-radius: 18px; }
        .message.sent .message-bubble { background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); color: white; }
        .message.received .message-bubble { background: white; color: #1f2937; border: 1px solid #e5e7eb; }
        .input-area { padding: 20px 24px; border-top: 1px solid #e5e7eb; background: white; }
        .notification-badge { position: absolute; top: 12px; right: 12px; background: #dc2626; color: white; border-radius: 50%; width: 20px; height: 20px; display: flex; align-items: center; justify-content: center; font-size: 11px; font-weight: 600; }
        .online-indicator { width: 8px; height: 8px; background: #10b981; border-radius: 50%; display: inline-block; margin-left: 6px; }
        .empty-state { text-align: center; padding: 80px 20px; color: #6b7280; }
        .empty-state i { font-size: 64px; margin-bottom: 16px; opacity: 0.4; }
        .user-avatar { width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; }
        .role-badge { padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 600; }
        .role-admin { background: #dbeafe; color: #1e40af; }
        .role-teacher { background: #fef3c7; color: #92400e; }
        .role-parent { background: #ede9fe; color: #6d28d9; }
        .database-indicator { background: #10b981; color: white; padding: 4px 8px; border-radius: 12px; font-size: 11px; font-weight: 600; }
    </style>
</head>
<body>
    <div class="pm-container">
        <div class="pm-card">
            <!-- HEADER -->
            <div class="pm-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-1"><i class="fas fa-comments me-2"></i>Private Messages</h2>
                        <p class="mb-0 opacity-75"><?= ucfirst($my_role) ?> Portal - <?= $my_name ?></p>
                        <small class="opacity-75">
                            <span class="database-indicator">
                                <i class="fas fa-database me-1"></i>DATABASE BACKED
                            </span>
                            <?= count($sidebar_users) ?> users available
                        </small>
                    </div>
                    <div>
                        <small class="text-info me-3"><?= $conn ? '🗄️ Database Connected' : '❌ Database Offline' ?></small>
                        <a href="<?= $role_path ?>/dashboard.php" class="btn btn-secondary btn-sm me-2">
                            <i class="fas fa-arrow-left me-1"></i>Back to Dashboard
                        </a>
                        <a href="messages_final.php" class="btn btn-light btn-sm me-2">
                            <i class="fas fa-comments me-1"></i>Public Chat
                        </a>
                        <form method="post" style="display: inline;">
                            <input type="hidden" name="action" value="clear_messages">
                            <button type="submit" class="btn btn-warning btn-sm me-2" onclick="return confirm('Clear your messages?')">
                                <i class="fas fa-trash me-1"></i>Clear My Messages
                            </button>
                        </form>
                        <form method="post" style="display: inline;">
                            <input type="hidden" name="action" value="clear_all_fake">
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Clear ALL messages from system?')">
                                <i class="fas fa-ban me-1"></i>Clear All Fake
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="d-flex">
                <!-- USERS SIDEBAR -->
                <div class="user-sidebar" style="width: 350px;">
                    <div class="p-4">
                        <h5 class="mb-3"><i class="fas fa-users me-2"></i>Available Users</h5>
                        <small class="text-muted">Teachers, Parents, and Admins</small>
                    </div>
                    
                    <?php if (!empty($sidebar_users)): ?>
                        <?php foreach ($sidebar_users as $user): ?>
                            <div class="user-item <?= $chat_user_id == $user['id'] ? 'active' : '' ?>" 
                                 onclick="location.href='pm_database.php?user_id=<?= $user['id'] ?>'">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <div class="user-avatar">
                                            <?= strtoupper(substr($user['name'], 0, 2)) ?>
                                        </div>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-bold"><?= htmlspecialchars($user['name']) ?></div>
                                        <small class="text-muted">
                                            @<?= htmlspecialchars($user['username']) ?>
                                            <span class="role-badge role-<?= $user['role'] ?>"><?= ucfirst($user['role']) ?></span>
                                            <span class="online-indicator"></span>
                                        </small>
                                        <div class="text-muted" style="font-size: 11px;">
                                            <?= htmlspecialchars($user['email']) ?>
                                        </div>
                                    </div>
                                    <?php if ($user['unread_count'] > 0): ?>
                                        <div class="notification-badge"><?= $user['unread_count'] ?></div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="text-center p-4">
                            <i class="fas fa-users" style="font-size: 48px; opacity: 0.3;"></i>
                            <p class="text-muted">No other users available</p>
                        </div>
                    <?php endif; ?>
                </div>
                
                <!-- CHAT AREA -->
                <div class="flex-grow-1">
                    <?php if ($chat_user): ?>
                        <div class="chat-area">
                            <!-- CHAT HEADER -->
                            <div class="chat-header">
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <div class="user-avatar">
                                            <?= strtoupper(substr($chat_user['full_name'], 0, 2)) ?>
                                        </div>
                                    </div>
                                    <div>
                                        <div class="fw-bold"><?= htmlspecialchars($chat_user['full_name']) ?></div>
                                        <small class="text-success">
                                            <i class="fas fa-circle me-1" style="font-size: 8px;"></i>Online • @<?= htmlspecialchars($chat_user['username']) ?>
                                            <span class="role-badge role-<?= $chat_user['role'] ?> ms-2"><?= ucfirst($chat_user['role']) ?></span>
                                        </small>
                                        <div class="text-muted"><?= htmlspecialchars($chat_user['email']) ?></div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- MESSAGES -->
                            <div class="messages-container" id="messagesContainer">
                                <?php if (empty($current_conversation)): ?>
                                    <div class="empty-state">
                                        <i class="fas fa-comment-dots"></i>
                                        <h5>No messages yet</h5>
                                        <p>Start a REAL conversation with <?= htmlspecialchars($chat_user['full_name']) ?>!</p>
                                        <small class="text-muted">Only actual messages from real users will appear here</small>
                                    </div>
                                <?php else: ?>
                                    <?php foreach ($current_conversation as $msg): ?>
                                        <div class="message <?= $msg['sender_id'] == $my_id ? 'sent' : 'received' ?>">
                                            <div class="message-bubble">
                                                <div><?= htmlspecialchars($msg['message']) ?></div>
                                                <div class="message-time">
                                                    <?= date('M d, g:i A', strtotime($msg['created_at'])) ?>
                                                    <?php if ($msg['sender_id'] == $my_id): ?>
                                                        <span class="message-status">
                                                            <?php if ($msg['is_read']): ?>
                                                                <i class="fas fa-check-double"></i> Read
                                                            <?php else: ?>
                                                                <i class="fas fa-check"></i> Sent
                                                            <?php endif; ?>
                                                        </span>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </div>
                            
                            <!-- INPUT AREA -->
                            <div class="input-area">
                                <form method="post" id="messageForm">
                                    <input type="hidden" name="action" value="send_message">
                                    <input type="hidden" name="receiver_id" value="<?= $chat_user_id ?>">
                                    <div class="input-group">
                                        <input type="text" name="message" class="form-control" 
                                               placeholder="Type your message..." required id="messageInput">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fas fa-paper-plane me-1"></i>Send
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    <?php else: ?>
                        <!-- NO USER SELECTED -->
                        <div class="empty-state">
                            <i class="fas fa-envelope"></i>
                            <h5>Select a user to start REAL messaging</h5>
                            <p>Choose a REAL user from the sidebar to begin your conversation</p>
                            <small class="text-muted">No fake messages - only real users and real conversations</small>
                            
                            <?php if (!empty($recent_conversations)): ?>
                                <div class="mt-4">
                                    <h6>Recent Conversations</h6>
                                    <?php foreach ($recent_conversations as $conv): ?>
                                        <div class="d-flex align-items-center p-2 border-bottom">
                                            <div class="user-avatar me-2" style="width: 32px; height: 32px; font-size: 12px;">
                                                <?= strtoupper(substr($conv['full_name'], 0, 2)) ?>
                                            </div>
                                            <div class="flex-grow-1">
                                                <div class="fw-bold"><?= htmlspecialchars($conv['full_name']) ?></div>
                                                <small class="text-muted"><?= date('M d, g:i A', strtotime($conv['last_message_time'])) ?></small>
                                            </div>
                                            <a href="pm_database.php?user_id=<?= $conv['other_user_id'] ?>" class="btn btn-sm btn-outline-primary">
                                                Open
                                            </a>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const messagesContainer = document.querySelector('#messagesContainer');
        if (messagesContainer) {
            setTimeout(() => {
                messagesContainer.scrollTop = messagesContainer.scrollHeight;
            }, 100);
        }
        
        // AUTO-REFRESH FOR REAL-TIME MESSAGES
        setInterval(function() {
            if (document.hidden === false && window.location.search.includes('user_id=')) {
                // Only refresh if we're in a conversation and tab is active
                fetch(window.location.href)
                    .then(response => response.text())
                    .then(html => {
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, 'text/html');
                        const newMessages = doc.querySelector('#messagesContainer');
                        if (newMessages && messagesContainer) {
                            messagesContainer.innerHTML = newMessages.innerHTML;
                            messagesContainer.scrollTop = messagesContainer.scrollHeight;
                        }
                    })
                    .catch(error => console.log('Refresh error:', error));
            }
        }, 3000); // Refresh every 3 seconds
    });
    </script>
</body>
</html>
