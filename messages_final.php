<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$username = $_SESSION['full_name'] ?? $_SESSION['username'] ?? 'User';
$role = $_SESSION['role'] ?? 'student';

// Students not allowed
if ($role === 'student') {
    http_response_code(403);
    echo "<!DOCTYPE html><html><head><title>Access Denied</title>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css' rel='stylesheet'>
    </head><body class='d-flex justify-content-center align-items-center' style='min-height:100vh; background:#f8f9fa'>
    <div class='text-center p-5'>
        <h1 style='font-size:80px'>🚫</h1>
        <h2 class='text-danger'>Access Denied</h2>
        <p class='text-muted'>The Public Chat is only available for Teachers, Parents, and Admins.</p>
        <a href='student/dashboard.php' class='btn btn-primary'>← Back to Dashboard</a>
    </div></body></html>";
    exit();
}

// Create chat_messages table if not exists
$check_table = $conn->query("SHOW TABLES LIKE 'chat_messages'");
if ($check_table->num_rows == 0) {
    $create_table = $conn->query("
        CREATE TABLE chat_messages (
            id INT PRIMARY KEY AUTO_INCREMENT,
            sender_id INT NOT NULL,
            sender_name VARCHAR(255) NOT NULL,
            sender_role VARCHAR(50) NOT NULL,
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            INDEX(created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
    ");
}

// Handle sending message
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['send_message'])) {
    $message = trim($_POST['message'] ?? '');
    if (!empty($message) && strlen($message) <= 1000) {
        $stmt = $conn->prepare("INSERT INTO chat_messages (sender_id, sender_name, sender_role, message) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $user_id, $username, $role, $message);
        $stmt->execute();
        header("Location: messages_final.php");
        exit();
    }
}

// Get ONLY messages from REAL users in your system
$messages = $conn->query("
    SELECT cm.*, u.full_name, u.role, u.email 
    FROM chat_messages cm 
    LEFT JOIN users u ON cm.sender_id = u.id 
    WHERE cm.sender_id = $user_id 
    OR (u.id IS NOT NULL AND u.id != 1 AND u.id != 2 AND u.id != 3)
    ORDER BY cm.created_at DESC LIMIT 50
")->fetch_all(MYSQLI_ASSOC);
$messages = array_reverse($messages);

// Get user profiles
$user_profiles = [];
foreach ($messages as $msg) {
    if ($msg['sender_id'] == $user_id) {
        // Current user
        $user_profiles[$msg['sender_id']] = [
            'id' => $msg['sender_id'],
            'full_name' => $username,
            'username' => $username,
            'role' => $role,
            'email' => $_SESSION['email'] ?? 'user@campus.edu'
        ];
    } else {
        // Other users from database
        $user_profiles[$msg['sender_id']] = [
            'id' => $msg['sender_id'],
            'full_name' => $msg['full_name'] ?? $msg['sender_name'],
            'username' => $msg['sender_id'] . '_user',
            'role' => $msg['role'] ?? $msg['sender_role'],
            'email' => $msg['email'] ?? 'user@campus.edu'
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campus Bridge - Public Chat</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; padding: 20px; }
        .chat-container { max-width: 900px; margin: 0 auto; background: white; border-radius: 15px; box-shadow: 0 10px 40px rgba(0,0,0,0.2); overflow: hidden; }
        .chat-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; text-align: center; }
        .messages-container { height: 60vh; overflow-y: auto; padding: 20px; background: #f9f9f9; }
        .message { display: flex; margin-bottom: 15px; align-items: flex-start; }
        .message.own { justify-content: flex-end; }
        .avatar { width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 20px; cursor: pointer; margin-right: 10px; transition: all 0.2s; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        .avatar:hover { transform: scale(1.1); box-shadow: 0 4px 8px rgba(0,0,0,0.2); }
        .message-bubble { max-width: 70%; padding: 12px; border-radius: 12px; }
        .message:not(.own) .message-bubble { background: #f1f3f4; }
        .message.own .message-bubble { background: #667eea; color: white; }
        .sender-name { font-weight: bold; color: #667eea; cursor: pointer; }
        .sender-name:hover { text-decoration: underline; }
        .input-container { padding: 20px; background: white; border-top: 1px solid #ddd; display: flex; gap: 10px; }
        .input-container textarea { flex: 1; border: 1px solid #ddd; border-radius: 20px; padding: 12px; resize: none; }
        .input-container button { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; border: none; border-radius: 50%; width: 45px; height: 45px; }
    </style>
</head>
<body>
    <div class="chat-container">
        <div class="chat-header">
            <h3>💬 Public Chat Room</h3>
            <p>Campus Bridge Community Messages - Real-time Chat</p>
            <small class="text-info">🔄 Auto-refreshes every 5 seconds</small>
        </div>
        
        <div class="messages-container" id="messagesContainer">
            <?php if (empty($messages)): ?>
                <div class="text-center text-muted p-4">
                    <i class="fas fa-comment-dots" style="font-size: 48px; color: #ccc;"></i>
                    <p>No messages yet. Be the first to send a message!</p>
                    <small>Start a conversation with other users in real-time</small>
                </div>
            <?php else: ?>
                <?php foreach ($messages as $msg):
                    $is_own = ($msg['sender_id'] == $user_id);
                    $profile = $user_profiles[$msg['sender_id']];
                    $colors = ['admin'=>'#f5576c','teacher'=>'#667eea','parent'=>'#43e97b','student'=>'#ffa726'];
                    $icons = ['admin'=>'🛡️','teacher'=>'👨‍🏫','parent'=>'👨‍👧','student'=>'🎓'];
                    $color = $colors[$profile['role']] ?? '#888';
                    $icon = $icons[$profile['role']] ?? '👤';
                ?>
                <div class="message <?= $is_own ? 'own' : '' ?>">
                    <?php if (!$is_own): ?>
                    <div class="avatar" style="background: <?= $color ?>; color: white;" 
                         onclick="showProfile('<?= htmlspecialchars($profile['full_name']) ?>', '<?= htmlspecialchars($profile['role']) ?>', '<?= htmlspecialchars($profile['email']) ?>', '<?= htmlspecialchars($profile['username']) ?>', <?= $msg['sender_id'] ?>)"
                         title="Click to view profile">
                        <?= $icon ?>
                    </div>
                    <?php endif; ?>
                    <div class="message-bubble">
                        <div class="sender-name" 
                             onclick="showProfile('<?= htmlspecialchars($profile['full_name']) ?>', '<?= htmlspecialchars($profile['role']) ?>', '<?= htmlspecialchars($profile['email']) ?>', '<?= htmlspecialchars($profile['username']) ?>', <?= $msg['sender_id'] ?>)"
                             title="Click to view profile">
                            <?= htmlspecialchars($profile['full_name']) ?>
                            <small class="badge bg-secondary ms-2"><?= ucfirst($profile['role']) ?></small>
                        </div>
                        <div><?= htmlspecialchars($msg['message']) ?></div>
                        <small class="text-muted"><?= date('M d, Y H:i', strtotime($msg['created_at'])) ?></small>
                    </div>
                    <?php if ($is_own): ?>
                    <div style="width: 40px;"></div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <form method="POST" class="input-container">
            <textarea name="message" placeholder="Type your message here..." required maxlength="1000"></textarea>
            <button type="submit" name="send_message" title="Send">
                <i class="fas fa-paper-plane"></i>
            </button>
        </form>
    </div>

    <!-- Profile Modal -->
    <div class="modal fade" id="profileModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">👤 User Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div id="profileContent">
                        <!-- Content will be inserted here -->
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    function showProfile(name, role, email, username, userId) {
        console.log('Avatar clicked for:', name);
        
        let content = `
            <div class="text-center mb-3">
                <div style="width: 80px; height: 80px; background: #667eea; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 40px; color: white; margin: 0 auto;">
                    👤
                </div>
            </div>
            <h5 class="text-center">${name}</h5>
            <hr>
            <p><strong>👤 Username:</strong> @${username}</p>
            <p><strong>💼 Role:</strong> ${role.charAt(0).toUpperCase() + role.slice(1)}</p>
            <p><strong>📧 Email:</strong> <a href="mailto:${email}">${email}</a></p>
            <p><strong>📱 Status:</strong> <span style="color:green">Available</span></p>
            <hr>
            <a href="pm_database.php?user_id=${userId}" class="btn btn-primary w-100">
                <i class="fas fa-envelope"></i> Send Private Message
            </a>
            <button type="button" class="btn btn-secondary w-100 mt-2" data-bs-dismiss="modal">Close</button>
        `;
        
        document.getElementById('profileContent').innerHTML = content;
        
        try {
            const modal = new bootstrap.Modal(document.getElementById('profileModal'));
            modal.show();
        } catch (error) {
            console.error('Modal error:', error);
            alert('Error: ' + error.message);
        }
    }
    
    // Auto-refresh for real-time chat
    setInterval(function() {
        if (document.hidden === false) {
            fetch(window.location.href)
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    const newMessages = doc.querySelector('#messagesContainer');
                    if (newMessages) {
                        document.getElementById('messagesContainer').innerHTML = newMessages.innerHTML;
                        // Auto-scroll to bottom
                        const container = document.querySelector('.messages-container');
                        if (container) {
                            container.scrollTop = container.scrollHeight;
                        }
                    }
                })
                .catch(error => console.log('Refresh error:', error));
        }
    }, 5000); // Refresh every 5 seconds
    
    // Auto-scroll to bottom
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.querySelector('.messages-container');
        if (container) {
            container.scrollTop = container.scrollHeight;
        }
    });
    </script>
</body>
</html>
