<?php
include '../includes/session.php';
include '../config/connect.php';

if (!isset($_GET['date']) || empty($_GET['date'])) {
    echo json_encode(['labels' => [], 'values' => []]);
    exit;
}

$date = $_GET['date'];

// Calculate the start (Monday) and end (Sunday) of the selected week
$timestamp = strtotime($date);
$weekStart = date('Y-m-d', strtotime('monday this week', $timestamp));
$weekEnd   = date('Y-m-d', strtotime('sunday this week', $timestamp));

try {
    $stmt = $pdo->prepare("
        SELECT 
            SUM(small) AS small_total,
            SUM(medium) AS medium_total,
            SUM(large) AS large_total
        FROM category
        WHERE collection_date BETWEEN ? AND ?
    ");
    $stmt->execute([$weekStart, $weekEnd]);
    $totals = $stmt->fetch(PDO::FETCH_ASSOC);

    $data = [
        'labels' => ['Small', 'Medium', 'Large'],
        'values' => [
            (int)$totals['small_total'],
            (int)$totals['medium_total'],
            (int)$totals['large_total']
        ]
    ];

    header('Content-Type: application/json');
    echo json_encode($data);

} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
