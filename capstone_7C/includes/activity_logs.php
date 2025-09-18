<?php
function logActivity($pdo, $actorId, $targetId, $actionType, $extraData = null) {
    // Get actor name directly from session (already stored at login)
    $actorName = $_SESSION['admin_name'] ?? "Unknown";
    $targetName = "Unknown";

    // Fetch target name (user being acted on)
    if ($targetId) {
        $stmt = $pdo->prepare("SELECT name FROM admins WHERE id = ?");
        $stmt->execute([$targetId]);
        $targetName = $stmt->fetchColumn() ?: "Unknown";
    }

    // Build message
    $dateNow = date("Y-m-d H:i:s");
    switch ($actionType) {
        case 'approve':
            $message = "{$actorName} approved {$targetName}.";
            break;
        case 'decline':
            $message = "{$actorName} declined {$targetName}.";
            break;
        case 'delete_self':
            $message = "{$actorName} deleted their own account.";
            break;
        case 'edit':
            $message = "{$actorName} edited {$targetName}.";
            break;
        case 'delete_other':
            $message = "{$actorName} deleted {$targetName}.";
            break;
        case 'create':
            $message = "{$actorName} created a new user: {$targetName}.";
            break;
        case 'delete_year':
            $year = $extraData['year'] ?? "Unknown Year";
            $message = "{$actorName} deleted the records of year {$year}.";
            break;
        default:
            $message = "{$actorName} performed an unknown action.";
    }

    // Insert into DB
    $stmt = $pdo->prepare("INSERT INTO activity_logs (actor_id, target_id, action_type, message) VALUES (?, ?, ?, ?)");
    $stmt->execute([$actorId ?? $_SESSION['admin_id'], $targetId, $actionType, $message]);
}
?>
