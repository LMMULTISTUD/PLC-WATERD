<?php 
include '../includes/session.php';
include '../config/connect.php';
include '../includes/earnings_rate.php';
include '../includes/activity_logs.php';

if (isset($_POST['delete_by_year'])) {
    $year = $_POST['year_date'];

    if (!empty($year)) {
        $firstDay = $year . "-01-01";
        $lastDay  = $year . "-12-31";

        $stmtCategory = $pdo->prepare("DELETE FROM category WHERE collection_date BETWEEN ? AND ?");
        $stmtCategory->execute([$firstDay, $lastDay]);

       
        $stmtLogs = $pdo->prepare("DELETE FROM dispenser_logs WHERE collection_date BETWEEN ? AND ?");
        $stmtLogs->execute([$firstDay, $lastDay]);

        if ($stmtLogs->rowCount() > 0 || $stmtCategory->rowCount() > 0) {
            logActivity($pdo, $_SESSION['admin_id'], null, 'delete_year', ['year' => $year]);

            header("Location: records.php?deleted=1&start=$firstDay&end=$lastDay");
            exit();
        } else {
            header("Location: records.php?error=norecords");
            exit();
        }
    } else {
        header("Location: records.php?error=noyear");
        exit();
    }
}

// Handle yearly CSV download
if (isset($_POST['download_year'])) {
    $year = $_POST['year_date'];

    if (!empty($year)) {
        $firstDay = $year . "-01-01";
        $lastDay  = $year . "-12-31";

        // ✅ Join with category table
        $stmt = $pdo->prepare("
            SELECT d.collection_date, 
                   DAYNAME(d.collection_date) AS day, 
                   d.total_bottles, 
                   d.total_gallons, 
                   c.small, c.medium, c.large
            FROM dispenser_logs d
            LEFT JOIN category c ON d.collection_date = c.collection_date
            WHERE d.collection_date BETWEEN ? AND ?
            ORDER BY d.collection_date ASC
        ");
        $stmt->execute([$firstDay, $lastDay]);
        $records = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($records) {
            header('Content-Type: text/csv; charset=utf-8');
            header("Content-Disposition: attachment; filename=records_" . $year . ".csv");

            $output = fopen('php://output', 'w');

            // Metadata
            fputcsv($output, ['Export Date:', date('Y-m-d H:i:s')]);
            fputcsv($output, ['Year Range:', $firstDay . ' to ' . $lastDay]);
            fputcsv($output, []);

            // Headers
            fputcsv($output, [
                'Date', 'Day', 'Total Bottles', 'Total Gallons', 
                'Small', 'Medium', 'Large', 'Earnings'
            ]);

            $totalBottles = 0;
            $totalGallons = 0;
            $totalEarnings = 0;
            $totalSmall = 0;
            $totalMedium = 0;
            $totalLarge = 0;

            $rate = getEarningsRate($pdo);

            foreach ($records as $row) {
                $dayBottles = $row['total_bottles'];
                $dayGallons = $row['total_gallons'];
                $daySmall   = $row['small'] ?? 0;
                $dayMedium  = $row['medium'] ?? 0;
                $dayLarge   = $row['large'] ?? 0;

                $dayKgs = $dayBottles / 20;
                $dayEarnings = $dayKgs * $rate;

                $totalBottles += $dayBottles;
                $totalGallons += $dayGallons;
                $totalSmall   += $daySmall;
                $totalMedium  += $dayMedium;
                $totalLarge   += $dayLarge;
                $totalEarnings += $dayEarnings;

                fputcsv($output, [
                    $row['collection_date'],
                    $row['day'],
                    $dayBottles,
                    $dayGallons,
                    $daySmall,
                    $dayMedium,
                    $dayLarge,
                    'P' . number_format($dayEarnings, 2)
                ]);
            }

            // Totals row
            fputcsv($output, []);
            fputcsv($output, [
                'TOTAL', '', 
                $totalBottles, 
                $totalGallons, 
                $totalSmall, 
                $totalMedium, 
                $totalLarge, 
                'P' . number_format($totalEarnings, 2)
            ]);

            fclose($output);
            exit();
        } else {
            header("Location: records.php?error=norecords");
            exit();
        }
    } else {
        header("Location: records.php?error=noyear");
        exit();
    }
}
?>

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/records.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title>Records</title>
</head>
<body>
<?php include ("../includes/sidebar.php"); ?>

<div class="main">

<h2>Records</h2>
    <div class="filter-container">
        <label for="filter_date">Select Date:</label>
        <input type="date" id="filter_date" name="filter_date" value="<?= date('Y-m-d') ?>" class="date-filter">
    </div>

    <div class="cards">
        <div class="card">
            <div>
                <div class="card-name">Total Collected</div>
                <div class="number" id="bottles-count">No Data</div>
            </div>
            <div class="icon-box">
                <i class='bx bx-recycle'></i>
            </div>
        </div>
        <div class="card">
            <div>
                <div class="card-name">Total Refilled</div>
                <div class="number" id="gallons-count">No Data</div>
            </div>
            <div class="icon-box">
                <i class='bx bxs-droplet-half'></i>
            </div>
        </div>
        <div class="card">
            <div>
                <div class="card-name">Total Earnings</div>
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

    <div class="chart">
        <div class="records-table">
            <table id="records-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Day</th>
                        <th>Total Bottles</th>
                        <th>Total Gallons</th>
                    </tr>
                </thead>
                <tbody id="records-body">
                    <?php include '../includes/fetch_records.php'; ?>
                </tbody>
            </table>
        </div>

        <div class="delete-weekly">
        <div class="yearly-actions">
            <form method="POST" id="yearlyForm"  style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                <label for="year_date">Select Year: </label>
                <input type="number" name="year_date" id="year_date" min="2000" max="<?= date('Y') ?>" value="<?= date('Y') ?>" required>

                <div class="action-buttons">
                <button type="submit" name="download_year" id="downloadBtn">Download Yearly Records</button>
                <button type="submit" name="delete_by_year" id="deleteBtn">Delete Yearly Records</button>
                </div>

            </form>

            <?php if (isset($_GET['deleted'])): ?>
                <p style="color:green;">
                    Records from <?= htmlspecialchars($_GET['start']) ?> to <?= htmlspecialchars($_GET['end']) ?> deleted successfully!
                </p>
            <?php elseif (isset($_GET['error'])): ?>
                <?php if ($_GET['error'] === 'noyear'): ?>
                    <p style="color:red;">Please select a year before deleting or downloading.</p>
                <?php elseif ($_GET['error'] === 'norecords'): ?>
                    <p style="color:red;">No records found for the selected year. Nothing to delete or download.</p>
                <?php endif; ?>
            <?php endif; ?>
        </div>
        </div>


        </div>
            <?php include('../includes/footer.php');?>
        </div>

<script src="../assets/js/records.js"></script>
<!-- Custom Popup -->
<div class="popup-container" id="confirmPopup">
  <div class="popup-content">
    <p id="popupMessage">Are you sure?</p>
    <div class="popup-actions">
      <button class="btn yes-btn" id="confirmYes">Yes</button>
      <button class="btn cancel-btn" id="confirmNo">No</button>
    </div>
  </div>
</div>

</body>
</html>