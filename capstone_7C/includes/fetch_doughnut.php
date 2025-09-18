<?php
include '../config/connect.php';
include '../includes/earnings_rate.php';

header('Content-Type: application/json');

$selected_date = isset($_GET['filter_date']) ? $_GET['filter_date'] : date('Y-m-d');
$timestamp = strtotime($selected_date);

$monthStart = date('Y-m-01', $timestamp);
$monthEnd   = date('Y-m-t', $timestamp);

$firstMonday = date('Y-m-d', strtotime('monday this week', strtotime($monthStart)));

// Prepare up to 5 weeks (Monday to Sunday)
$weeks = [];
for ($i = 0; $i < 5; $i++) {
    $weekStart = date('Y-m-d', strtotime("+{$i} week", strtotime($firstMonday)));
    $weekEnd   = date('Y-m-d', strtotime("sunday this week", strtotime($weekStart)));

    if ($weekEnd > $monthEnd) {
        $weekEnd = $monthEnd;
    }
    if ($weekStart > $monthEnd) break;

    $weeks[] = [
        'label' => 'Week ' . ($i + 1),
        'start' => $weekStart,
        'end'   => $weekEnd
    ];
}

$weeklyEarnings = [];
foreach ($weeks as $week) {
    $weeklyEarnings[$week['label']] = 0;
}

try {
    $stmt = $pdo->prepare("
        SELECT 
            collection_date,
            SUM(total_bottles) AS daily_bottles
        FROM dispenser_logs
        WHERE collection_date BETWEEN :start AND :end
        GROUP BY collection_date
    ");
    $stmt->execute([':start' => $firstMonday, ':end' => $monthEnd]);

    $rate = getEarningsRate($pdo);

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $date = $row['collection_date'];
        $bottles = $row['daily_bottles'] ?? 0;
        $kgs = $bottles / 20;
        $earnings = $kgs * $rate;

        foreach ($weeks as $week) {
            if ($date >= $week['start'] && $date <= $week['end']) {
                $weeklyEarnings[$week['label']] += $earnings;
                break;
            }
        }
    }

    // Limit to only Week 1 - Week 4
    $weeksArray = [];
    $counter = 0;
    foreach ($weeklyEarnings as $week => $amount) {
        $counter++;
        if ($counter > 4) break; // skip week 5 if it exists
        $weeksArray[] = [
            'week' => $week,
            'earnings' => round($amount, 2)
        ];
    }

    echo json_encode(['weeks' => $weeksArray]);

} catch (PDOException $e) {
    echo json_encode(['error' => $e->getMessage()]);
}
