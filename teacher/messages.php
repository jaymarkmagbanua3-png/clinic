<?php
session_start();
require_once '../config/database.php';

// Check if teacher is logged in
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? null) !== 'teacher') {
    header("Location: ../login.php");
    exit;
}

// Redirect to public chat
header("Location: ../messages.php");
exit;
?>

