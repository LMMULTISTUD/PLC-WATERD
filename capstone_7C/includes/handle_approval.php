<?php
include '../includes/session.php';
include '../config/connect.php';
include '../includes/activity_logs.php'; // ✅ Activity Logger

// ✅ Restrict to logged-in admins only
if (!isset($_SESSION['admin'])) {
    http_response_code(403);
    echo "Unauthorized access.";
    exit;
}

// ✅ Process AJAX POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminId = $_POST['id'] ?? null;   // target user
    $action = $_POST['action'] ?? null;

    if (!$adminId || !in_array($action, ['approve', 'decline'])) {
        http_response_code(400);
        echo "Invalid request.";
        exit;
    }

    // ✅ Fetch actor (the one doing the action)
    $stmt = $pdo->prepare("SELECT name FROM admins WHERE id = ?");
    $stmt->execute([$_SESSION['admin_id']]);
    $actor = $stmt->fetch(PDO::FETCH_ASSOC);
    $actorName = $actor ? htmlspecialchars($actor['name']) : "Unknown";

    // ✅ Fetch target user (the one being approved/declined)
    $stmt = $pdo->prepare("SELECT name FROM admins WHERE id = ?");
    $stmt->execute([$adminId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        http_response_code(404);
        echo "User not found.";
        exit;
    }

    $targetName = htmlspecialchars($user['name']); // escape to prevent XSS

    if ($action === 'approve') {
        $stmt = $pdo->prepare("UPDATE admins SET status = 'active' WHERE id = ?");
        $stmt->execute([$adminId]);

        // ✅ Log activity
        logActivity($pdo, $_SESSION['admin_id'], $adminId, 'approve');

        // ✅ Send clean response
        echo "{$actorName} approved {$targetName}.";
    } 
    else if ($action === 'decline') {
        // ✅ Log activity first (while the user still exists)
        logActivity($pdo, $_SESSION['admin_id'], $adminId, 'decline');

        // ✅ Then delete the user
        $stmt = $pdo->prepare("DELETE FROM admins WHERE id = ?");
        $stmt->execute([$adminId]);

        // ✅ Send clean response
        echo "{$actorName} declined {$targetName}.";
    }

}
