<?php
include '../config/connect.php';

$selected_date = isset($_GET['filter_date']) ? $_GET['filter_date'] : date('Y-m-d');
$timestamp = strtotime($selected_date);
$monday = date('Y-m-d', strtotime('monday this week', $timestamp));
$sunday = date('Y-m-d', strtotime('sunday this week', $timestamp));

$stmt = $pdo->prepare("
    SELECT 
        collection_date, 
        DAYNAME(collection_date) AS day_name,
        total_bottles, 
        total_gallons 
    FROM dispenser_logs 
    WHERE collection_date BETWEEN :monday AND :sunday 
    ORDER BY collection_date ASC
");
$stmt->bindParam(':monday', $monday);
$stmt->bindParam(':sunday', $sunday);
$stmt->execute();

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($results && count($results) > 0) {
    foreach ($results as $row) {
        echo "<tr>
            <td>{$row['collection_date']}</td>
            <td>{$row['day_name']}</td>
            <td>{$row['total_bottles']}</td>
            <td>{$row['total_gallons']}</td>
        </tr>";
    }
} else {
    echo "<tr class='no-data'>
            <td colspan='5'>
                <div>No records found for this week</div>
            </td>
          </tr>";
}
?>
