<?php
include '../config/connect.php';

if (isset($_GET['date'])) {
    $date = $_GET['date'];

    try {
        $stmt = $pdo->prepare("SELECT SUM(total_gallons) FROM dispenser_logs WHERE collection_date = ?");
        $stmt->execute([$date]);
        $total = $stmt->fetchColumn();

        echo ($total > 0) ? $total : '0';
    } catch (PDOException $e) {
        echo 'Error: ' . $e->getMessage();
    }
} else {
    echo 'No date provided';
}
