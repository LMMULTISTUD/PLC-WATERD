<?php
session_start();

if (!isset($_SESSION["admin"])) {
    $_SESSION["error"] = "Please log in to access this page.";
    header("Location: /capstone_7c/login.php");
    exit;
}
