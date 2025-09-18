<?php 
include('../../config/connect.php');
include('../../includes/session.php');
include('../../includes/activity_logs.php'); // ✅ correct path

$email = $_SESSION['admin'] ?? null;
$userId = $_SESSION['admin_id'] ?? null; // ✅ get logged-in admin id

if (!$email) {
    header("Location: /capstone_7c/login.php");
    exit();
}

try {
    if ($userId) {
        // ✅ Log before deleting
        logActivity($pdo, null, $userId, 'delete_self');

        // ✅ Delete account
        $stmt = $pdo->prepare("DELETE FROM admins WHERE email = :email");
        $stmt->execute(['email' => $email]);
    }

    // ✅ Logout after delete
    session_unset();
    session_destroy();
    header("Location: /capstone_7c/login.php?account-deleted");
    exit();

} catch (PDOException $e) {
    die("Error deleting account: " . $e->getMessage());
}
