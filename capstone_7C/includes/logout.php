<?php
include '../includes/session.php';
include '../config/connect.php';
// ✅ Destroy session
session_unset();
session_destroy();

// ✅ Redirect to login page
header("Location: /capstone_7c/login.php");
exit;
?>
