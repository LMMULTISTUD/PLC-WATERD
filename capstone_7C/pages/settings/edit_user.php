<?php
include '../../includes/session.php';
include '../../config/connect.php';
include '../../includes/activity_logs.php'; // ✅ include activity logger

$error = "";
$success = "";

// Get user ID from URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid user ID.");
}
$user_id = (int)$_GET['id'];

// Fetch user data by ID
$stmt = $pdo->prepare("SELECT * FROM admins WHERE id = :id");
$stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found.");
}

// Update logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['number']);

    // Validate phone
    if (!preg_match('/^\d{11}$/', $phone)) {
        $error = "Phone number must be exactly 11 digits.";
    }

    // Check for duplicate email/phone (excluding current user)
    if ($email !== $user['email']) {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ? AND id != ?");
        $stmt->execute([$email, $user_id]);
        if ($stmt->rowCount() > 0) {
            $error = "Email already taken.";
        }
    }

    if ($phone !== $user['phone']) {
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE phone = ? AND id != ?");
        $stmt->execute([$phone, $user_id]);
        if ($stmt->rowCount() > 0) {
            $error = "Phone number already taken.";
        }
    }

    // Perform update if no error
    if (empty($error)) {
        $query = "UPDATE admins SET name = :name, email = :email, phone = :phone WHERE id = :id";
        $stmt = $pdo->prepare($query);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
        $stmt->execute();

        // ✅ Log the edit action
        $adminId = $_SESSION['admin_id'];  // logged-in admin ID
        logActivity($pdo, $adminId, $user_id, 'edit');

        $success = "Account updated successfully!";

        // Refresh user data
        $stmt = $pdo->prepare("SELECT * FROM admins WHERE id = :id");
        $stmt->bindParam(':id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User Account</title>
    <link rel="stylesheet" href="../../assets/css/settings-crud.css">
</head>
<body>
<?php include ("../../includes/sidebar.php") ?>

<main class="main">
    <div class="form-wrapper">
        <form method="post" class="form">
            <h2 class="form-title">Edit User Account</h2>

            <?php if (!empty($error)): ?>
                <p class="form-error"><?= htmlspecialchars($error); ?></p>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <p class="form-success"><?= htmlspecialchars($success); ?></p>
            <?php endif; ?>

            <div class="input-group">
                <input type="text" name="name" value="<?= htmlspecialchars($user['name']); ?>" required placeholder="Enter name" class="input-field">
            </div>
            <div class="input-group">
                <input type="email" name="email" value="<?= htmlspecialchars($user['email']); ?>" required placeholder="Enter email" class="input-field">
            </div>
            <div class="input-group">
                <input type="number" name="number" value="<?= htmlspecialchars($user['phone']); ?>" required placeholder="Enter phone number" class="input-field">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Account</button>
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
