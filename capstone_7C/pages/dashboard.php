<?php
include '../includes/session.php';
include '../config/connect.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Dashboard</title>
  <link rel="stylesheet" href="../assets/css/dashboard.css">
  <link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
<?php include("../includes/sidebar.php"); ?>

<div class="main">

  <!-- Dashboard Header -->
  <div class="dashboard-header">
    <h2>Dashboard</h2>
    <span class="dashboard-date">Date: <?php echo date('m/d/Y'); ?></span>
  </div>

  <!-- Welcome Message -->
  <div class="welcome-section">
    <h3 class="welcome-message">
      Welcome back, <?php echo htmlspecialchars($_SESSION['admin_name'] ?? 'Admin'); ?>!
    </h3>
  </div>

  <!-- Shortcut Cards -->
  <div class="card-grid">
    <div class="dashboard-card">
      <i class='bx bx-home'></i>
      <p>Dashboard</p>
      <a href="dashboard.php" class="card-link"></a>
    </div>

    <div class="dashboard-card">
      <i class='bx bx-line-chart'></i>
      <p>Analytics</p>
      <a href="analytics.php" class="card-link"></a>
    </div>

    <div class="dashboard-card">
      <i class='bx bx-folder'></i>
      <p>Records</p>
      <a href="records.php" class="card-link"></a>
    </div>

    <div class="dashboard-card">
      <i class='bx bx-cog'></i>
      <p>Settings</p>
      <a href="settings/settings.php" class="card-link"></a>
    </div>
  </div>

  <!-- Charts Section -->
  <div class="charts">

    <!-- Notifications -->
    <div class="notification-container-box">
      <div class="notification-header">
        <h4>Notifications</h4>
        <button id="clearNotifications" class="clear-btn">Clear All</button>
      </div>
      <div class="card-scroller" id="notification-list">
        <?php
        $stmt = $pdo->query("SELECT message, created_at FROM activity_logs ORDER BY created_at DESC LIMIT 20");
        $logs = $stmt->fetchAll();

        if ($logs) {
            foreach ($logs as $log) {
                echo "<div class='notification-item'>
                        <span>".htmlspecialchars($log['message'])."</span>
                        <small>".htmlspecialchars($log['created_at'])."</small>
                      </div>";
            }
        } else {
            echo "<p>No notifications.</p>";
        }
        ?>
      </div>
    </div>

    <!-- User Requests -->
    <div class="user-request-section">
      <h4>User Requests</h4>
      <div class="card-scroller">
        <?php
        $stmt = $pdo->query("SELECT id, name FROM admins WHERE status = 'pending'");
        if ($stmt->rowCount() > 0) {
          while ($row = $stmt->fetch()) {
            echo "
            <div class='request-card' data-id='{$row['id']}'>
              <div class='request-avatar'><i class='bx bx-user-circle'></i></div>
              <div class='request-info'>
                <p class='request-name'>".htmlspecialchars($row['name'])."</p>
                <div class='request-buttons'>
                  <button class='approve-btn'>Approve</button>
                  <button class='decline-btn'>Decline</button>
                </div>
              </div>
            </div>";
          }
        } else {
          echo "<p>No pending requests.</p>";
        }
        ?>
      </div>
    </div>
  </div>

  <?php include('../includes/footer.php'); ?>

</div>

<!-- Clear Notifications Confirmation Popup -->
<div id="clearNotifPopup" class="popup-container">
  <div class="popup-content">
    <p>Are you sure you want to clear all notifications?</p>
    <div class="popup-actions">
      <button class="btn yes-btn" id="clearNotifYes">Yes</button>
      <button class="btn cancel-btn" id="clearNotifNo">No</button>
    </div>
  </div>
</div>

<!-- Approve/Decline Confirmation Popup -->
<div id="confirmPopup" class="popup-container">
  <div class="popup-content">
    <p>Are you sure you want to approve this user?</p>
    <div class="popup-actions">
      <button class="btn yes-btn" id="confirmYes">Yes</button>
      <button class="btn cancel-btn" id="confirmNo">No</button>
    </div>
  </div>
</div>

<script src="../assets/js/dashboard.js"></script>
<script src="../assets/js/sidebar.js"></script>
</body>
</html>
