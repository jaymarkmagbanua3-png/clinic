<?php
session_start();
require_once '../config/database.php';

// Check if parent is logged in
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? null) !== 'parent') {
    header("Location: ../login.php");
    exit;
}

// Redirect to public chat
header("Location: ../messages.php");
exit;
?>

<script>
    // Auto scroll to latest message
    document.querySelector('.chat-messages')?.scrollTo(0, document.querySelector('.chat-messages').scrollHeight);
</script>

</body>
</html>
