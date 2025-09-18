<?php
include '../../includes/session.php';
include '../../config/connect.php';

$error = "";
$success = "";

// Function to handle profile update
function updateProfile($pdo, $user, $current_password, $name, $email, $phone, $password, $confirm_password) {
    global $error, $success;

    if (!password_verify($current_password, $user['password'])) {
        return "Current password is incorrect.";
    }

    if (!preg_match('/^\d{11}$/', $phone)) {
        return "Phone number must be exactly 11 digits.";
    }

    if ($phone !== $user['phone']) {
        $stmt = $pdo->prepare("SELECT 1 FROM admins WHERE phone = :phone AND id != :id");
        $stmt->execute([':phone' => $phone, ':id' => $user['id']]);
        if ($stmt->rowCount() > 0) return "The phone number is already taken.";
    }

    if ($email !== $user['email']) {
        $stmt = $pdo->prepare("SELECT 1 FROM admins WHERE email = :email AND id != :id");
        $stmt->execute([':email' => $email, ':id' => $user['id']]);
        if ($stmt->rowCount() > 0) return "The email is already taken by another user.";
    }

    if (!empty($password) && $password !== $confirm_password) {
        return "Passwords do not match.";
    }

    $query = "UPDATE admins SET name = :name, email = :email, phone = :phone";
    $params = [
        ':name' => $name,
        ':email' => $email,
        ':phone' => $phone,
        ':id' => $user['id']
    ];

    if (!empty($password)) {
        $query .= ", password = :password";
        $params[':password'] = password_hash($password, PASSWORD_DEFAULT);
    }

    $stmt = $pdo->prepare($query);
    $stmt->execute($params);

    if ($email !== $_SESSION['admin']) {
        $_SESSION['admin'] = $email;
    }

    return "Profile updated successfully!";
}

$email = $_SESSION['admin'];
$stmt = $pdo->prepare("SELECT * FROM admins WHERE email = :email");
$stmt->execute([':email' => $email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (isset($_POST['submit'])) {
    $result = updateProfile(
        $pdo,
        $user,
        $_POST['current_pass'] ?? '',
        trim($_POST['name']),
        trim($_POST['email']),
        trim($_POST['number']),
        $_POST['pass'],
        $_POST['cpass']
    );

    if (strpos($result, "successfully") !== false) {
        $success = $result;
    } else {
        $error = $result;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Update Profile</title>
  <link rel="stylesheet" href="../../assets/css/settings-crud.css">
</head>
<body>
  <?php include("../../includes/sidebar.php") ?>

<section class="main">

  <div class="form-wrapper">
    <form method="post" class="form">
        <h2 class="form-title">Update Profile</h2>

      <?php if ($error): ?>
        <p class="form-error"><?= htmlspecialchars($error) ?></p>
      <?php endif; ?>

      <?php if ($success): ?>
        <p class="form-success"><?= htmlspecialchars($success) ?></p>
      <?php endif; ?>

      <div class="input-group">
        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required placeholder="Enter your name" class="input-field">
      </div>

      <div class="input-group">
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required placeholder="Enter your email" class="input-field">
      </div>

      <div class="input-group">
        <input type="number" name="number" value="<?= htmlspecialchars($user['phone']) ?>" required placeholder="Enter your phone number" class="input-field">
      </div>

      <div class="input-group">
        <input type="password" name="current_pass" required placeholder="Enter current password" class="input-field">
      </div>

      <div class="input-group">
        <input type="password" name="pass" placeholder="Enter new password" class="input-field">
      </div>

      <div class="input-group">
        <input type="password" name="cpass" placeholder="Confirm new password" class="input-field">
      </div>

      <div class="form-actions">
        <button type="submit" name="submit" class="btn btn-primary">Update Profile</button>
        <a href="../settings/settings.php" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
  </div>

  <?php include('../../includes/footer.php'); ?>
</section>

<!-- Success popup -->
<div id="popup" class="popup" data-success="<?= htmlspecialchars($success) ?>">
  <div class="popup-box">
    <p>Profile updated successfully!</p>
    <a href="../settings/settings.php" class="btn btn-primary">OK</a>
  </div>
</div>

<script>
  document.addEventListener("DOMContentLoaded", () => {
    const popup = document.getElementById("popup");
    const successMessage = "<?= $success ?>";

    if (successMessage) {
      popup.classList.add("active");
    }
  });
</script>

<script src="../../assets/js/sidebar.js"></script>
</body>
</html>
