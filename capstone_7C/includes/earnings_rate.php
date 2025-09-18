<?php
// Function to get the current earnings rate from settings table
function getEarningsRate($pdo) {
    $stmt = $pdo->prepare("SELECT rate_value FROM market_rate WHERE rate_key = 'earnings_rate' LIMIT 1");
    $stmt->execute();
    return (float)$stmt->fetchColumn();
}
