<?php
header('Content-Type: application/json');
include '../config/connect.php';

$filter_date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

// Get start and end of week
$timestamp = strtotime($filter_date);
$monday = date('Y-m-d', strtotime('monday this week', $timestamp));
$sunday = date('Y-m-d', strtotime('sunday this week', $timestamp));

try {
    $stmt = $pdo->prepare("
        SELECT 
            DAYNAME(collection_date) AS day_name, 
            COALESCE(SUM(total_bottles), 0) AS total_bottles, 
            COALESCE(SUM(total_gallons), 0) AS total_gallons
        FROM dispenser_logs
        WHERE collection_date BETWEEN :monday AND :sunday
        GROUP BY day_name
        ORDER BY FIELD(day_name, 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday')
    ");
    $stmt->execute([
        ':monday' => $monday,
        ':sunday' => $sunday
    ]);

    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo json_encode($result);
} catch (PDOException $e) {
    echo json_encode(["error" => "Query failed: " . $e->getMessage()]);
}
