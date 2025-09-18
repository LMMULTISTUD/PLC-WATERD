<?php
header('Content-Type: application/json');

include '../includes/session.php';
include '../config/connect.php';

if (empty($_SESSION['admin'])) {
    http_response_code(401);
    echo json_encode(["status" => "error", "message" => "Not authenticated"]);
    exit;
}

try {
    $pdo->exec("DELETE FROM activity_logs");
    echo json_encode(["status" => "success", "message" => "Notifications cleared."]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
