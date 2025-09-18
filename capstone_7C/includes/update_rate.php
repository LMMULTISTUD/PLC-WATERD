<?php
include 'includes/session.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rate = floatval($_POST['rate']);

    if ($rate > 0) {
        $_SESSION['earnings_rate'] = $rate;
    }
}

header("Location: ../settings/settings.php"); // Redirect back to settings
exit();
