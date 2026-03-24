<?php
// Destroy session
session_start();
session_destroy();

// Redirect to login
header("Location: ../login.php");
exit();
?>