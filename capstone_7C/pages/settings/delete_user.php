<?php
include('../../config/connect.php');
include('../../includes/session.php');
include('../../includes/activity_logs.php');

if (isset($_GET['id'])) {
    $targetId = $_GET['id'];
    $actorId = $_SESSION['admin_id'];

    try {
        // ✅ 1. Fetch target details BEFORE deleting
        $stmt = $pdo->prepare("SELECT id, name FROM admins WHERE id = :id");
        $stmt->execute(['id' => $targetId]);
        $target = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($target) {
            // ✅ 2. Log the deletion BEFORE deleting
            logActivity($pdo, $actorId, $target['id'], 'delete_other');

            // ✅ 3. Now delete the target
            $stmt = $pdo->prepare("DELETE FROM admins WHERE id = :id");
            $stmt->execute(['id' => $targetId]);

            $_SESSION['success'] = "User deleted successfully.";
        } else {
            $_SESSION['error'] = "User not found.";
        }
    } catch (PDOException $e) {
        $_SESSION['error'] = "Error deleting user: " . $e->getMessage();
    }
}

header("Location: settings.php");
exit;
