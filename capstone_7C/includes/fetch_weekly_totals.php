<?php
include '../config/connect.php';
include '../includes/earnings_rate.php'; // include shared functions

$selected_date = isset($_GET['filter_date']) ? $_GET['filter_date'] : date('Y-m-d');
$timestamp = strtotime($selected_date);
$monday = date('Y-m-d', strtotime('monday this week', $timestamp));
$sunday = date('Y-m-d', strtotime('sunday this week', $timestamp));

try {
    $stmt = $pdo->prepare("
        SELECT 
            SUM(total_bottles) AS total_bottles,
            SUM(total_gallons) AS total_gallons
        FROM dispenser_logs
        WHERE collection_date BETWEEN :monday AND :sunday
    ");
    $stmt->execute([
        ':monday' => $monday,
        ':sunday' => $sunday
    ]);

    $totals = $stmt->fetch(PDO::FETCH_ASSOC);
    $totalBottles = $totals['total_bottles'] ?? 0;
    $totalGallons = $totals['total_gallons'] ?? 0;

    $kgs = $totalBottles / 20;
    $rate = getEarningsRate($pdo);
    $earnings = $kgs * $rate;

    $peakStmt = $pdo->prepare("
        SELECT collection_date, DAYNAME(collection_date) as day_name, total_bottles
        FROM dispenser_logs
        WHERE collection_date BETWEEN :monday AND :sunday
        ORDER BY total_bottles DESC
        LIMIT 1
    ");
    $peakStmt->execute([':monday' => $monday, ':sunday' => $sunday]);
    $peak = $peakStmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        'total_bottles' => $totalBottles,
        'total_gallons' => $totalGallons,
        'total_earnings' => number_format($earnings, 2),
        'peak_day' => $peak['day_name'] ?? 'N/A'
    ]);
} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
