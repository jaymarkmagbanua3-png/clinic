<?php
/**
 * Universal Logout Handler
 * Works for all roles (admin, teacher, student, parent)
 */

session_start();

// Store role before destroying session (for potential logging)
$role = $_SESSION['role'] ?? 'unknown';
$user_id = $_SESSION['user_id'] ?? null;

// Clear all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Delete session cookie if it exists
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Always redirect to role selection page
header("Location: login.php");
exit();
?>
