<?php
include '../../includes/session.php';
include '../../config/connect.php';
include '../../includes/activity_logs.php'; // ✅ Include activity logger

$error = "";
$success = "";

// ✅ Show flash error once
if (isset($_SESSION["create_error"])) {
    $error = $_SESSION["create_error"];
    unset($_SESSION["create_error"]);
}

// ✅ Show flash success once
if (isset($_SESSION["create_success"])) {
    $success = $_SESSION["create_success"];
    unset($_SESSION["create_success"]);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"]);
    $phone = trim($_POST["phone"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirm_password"];

    // ✅ Validate phone format (11 digits only)
    if (!preg_match('/^\d{11}$/', $phone)) {
        $_SESSION["create_error"] = "Phone number must be exactly 11 digits.";
        header("Location: create_user.php");
        exit;
    }

    // ✅ Check if email or phone already exists
    $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ? OR phone = ?");
    $stmt->execute([$email, $phone]);
    if ($stmt->rowCount() > 0) {
        $_SESSION["create_error"] = "Email or Phone Number already exists.";
        header("Location: create_user.php");
        exit;
    }

    // ✅ Check password confirmation
    if ($password !== $confirmPassword) {
        $_SESSION["create_error"] = "Passwords do not match.";
        header("Location: create_user.php");
        exit;
    }

    // ✅ Hash password and insert new user
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $insert = $pdo->prepare("INSERT INTO admins (name, phone, email, password, status) VALUES (?, ?, ?, ?, 'active')");
    $insert->execute([$name, $phone, $email, $hashedPassword]);

    // ✅ Get new user ID and log activity
    $newUserId = $pdo->lastInsertId();
    logActivity($pdo, $_SESSION['admin_id'], $newUserId, 'create');

    $_SESSION["create_success"] = "User created successfully.";
    header("Location: create_user.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create New Account</title>
    <link rel="stylesheet" href="../../assets/css/settings-crud.css">
</head>
<body>
    <?php include ("../../includes/sidebar.php"); ?>

    <main class="main">
       <div class="form-wrapper">
  <form method="POST" class="form">
    <h2 class="form-title">Create New Account</h2>

    <?php if (!empty($error)): ?>
      <p class="form-error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
      <p class="form-success"><?= htmlspecialchars($success) ?></p>
    <?php endif; ?>

    <div class="input-group">
      <input type="text" name="name" placeholder="Name" required class="input-field">
    </div>
    <div class="input-group">
      <input type="email" name="email" placeholder="Email" required class="input-field">
    </div>
    <div class="input-group">
      <input type="number" name="phone" placeholder="Phone Number" required class="input-field">
    </div>
    <div class="input-group">
      <input type="password" name="password" placeholder="Password" required class="input-field">
    </div>
    <div class="input-group">
      <input type="password" name="confirm_password" placeholder="Confirm Password" required class="input-field">
    </div>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Create Account</button>
      <a href="../settings/settings.php" class="btn btn-secondary">Cancel</a>
    </div>
  </form>
</div>
    <?php include('../../includes/footer.php'); ?>
</main>

<!-- Popup -->
<div id="popup" class="popup" data-success="<?= htmlspecialchars($success) ?>">
  <div class="popup-box">
    <p><?= htmlspecialchars($success) ?></p>
    <a href="../settings/settings.php" class="btn btn-primary">OK</a>
  </div>
</div>

    <script src="/capstone_7c/assets/js/settings.js"></script>
</body>
</html>
