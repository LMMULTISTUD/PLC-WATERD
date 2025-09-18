<?php
include '../includes/session.php';
include '../config/connect.php';

function getEarningsRate($pdo) {
    $stmt = $pdo->prepare("SELECT rate_value FROM market_rate WHERE rate_key = 'earnings_rate' LIMIT 1");
    $stmt->execute();
    return (float)$stmt->fetchColumn();
}

// Handle rate update form submission
if (isset($_POST['update_rate'])) {
    $newRate = floatval($_POST['earnings_rate']);
    $stmt = $pdo->prepare("UPDATE market_rate SET rate_value = ? WHERE rate_key = 'earnings_rate'");
    $stmt->execute([$newRate]);
    header("Location: analytics.php?success=1");
    exit();
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="../assets/css/analytics.css">
</head>
<body>
<?php include ("../includes/sidebar.php"); ?>

<div class="main">
    
    <h2>Analytics</h2>
    <div class="filter-container">
        <label for="filter_date">Select Date:</label>
        <input type="date" id="filter_date" name="filter_date" value="<?= date('Y-m-d') ?>" class="date-filter">
    </div>

    <!-- Cards Section -->
    <div class="cards">
    <div class="card">
        <div>
            <div class="card-name">Bottles Collected</div>
            <div class="number" id="bottles-count">No Data</div>
        </div>
        <div class="icon-box">
            <i class='bx bx-recycle'></i>
        </div>
    </div>
    <div class="card">
        <div>
            <div class="card-name">Gallons Refilled</div>
            <div class="number" id="gallons-count">No Data</div>
        </div>
        <div class="icon-box">
        <i class='bx bxs-droplet-half' ></i>
        </div>
    </div>
    <div class="card">
        <div>
            <div class="card-name">Earnings</div>
            <div class="number" id="earnings">No Data</div>
        </div>
        <div class="icon-box">
            <i class='bx bx-money'></i>
        </div>
    </div>
    <div class="card">
        <div>
            <div class="card-name">Peak Day</div>
            <div class="number" id="peakday">No Data</div>
        </div>
        <div class="icon-box">
            <i class='bx bx-calendar'></i>
        </div>
    </div>
</div>

<div class="charts">
    <div class="chart">
        <h2>Weekly Collection</h2>
        <canvas id="lineChart"></canvas>
    </div>

    <div class="chart" id="doughnut-chart"> 
        <h2>Weekly Earnings</h2>
        <canvas id="doughnutChart"></canvas>
    </div>

    <div class="chart" id="horizontal-bar-chart">
        <h2>Bottle Categories</h2>
        <canvas id="horizontalBarChart"></canvas>
    </div>

    <!-- Market Earnings Rate (Now styled as a chart card) -->
    <div class="chart rate-settings">
        <h2>Earnings Rate</h2>
        <form method="POST">
            <label for="earnings_rate">Current Rate (₱ per kg):</label>
            <input type="number" step="0.01" name="earnings_rate" 
                value="<?= htmlspecialchars(getEarningsRate($pdo)) ?>" required>
            <button type="submit" name="update_rate">Update Rate</button>
        </form>
        <?php if (isset($_GET['success'])): ?>
            <p class="success-msg">Earnings rate updated successfully!</p>
        <?php endif; ?>
    </div>
</div>
<?php include('../includes/footer.php');?>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="../assets/js/analytics.js"></script>

</body>
</html>