<?php
include '../config/connect.php';
include '../includes/earnings_rate.php';

if (isset($_GET['date'])) {
    $date = $_GET['date'];

    try {
        $stmt = $pdo->prepare("SELECT SUM(total_bottles) FROM dispenser_logs WHERE collection_date = ?");
        $stmt->execute([$date]);
        $totalBottles = $stmt->fetchColumn();
        $totalBottles = $totalBottles ?? 0;

        $kgs = $totalBottles / 20;
        $rate = getEarningsRate($pdo);
        $earnings = $kgs * $rate;

        echo '₱' . number_format($earnings, 2);
    } catch (PDOException $e) {
        echo 'Error: ' . $e->getMessage();
    }
} else {
    echo 'No date provided';
}
