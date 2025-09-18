<?php
include('../../config/connect.php');
include ("../../includes/session.php");

$email = $_SESSION['admin'] ?? null;

if (!$email) {
    header("Location: login.php");
    exit();
}

try {
    // Fetch current admin details
    $stmt = $pdo->prepare("SELECT name, email, phone FROM admins WHERE email = :email");
    $stmt->execute(['email' => $email]);
    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$admin) {
        session_destroy();
        header("Location: login.php");
        exit();
    }

    // Fetch all active admins except current user
    $stmtAll = $pdo->prepare("SELECT id, name, email, phone FROM admins WHERE status = 'active' AND email != :email");
    $stmtAll->execute(['email' => $email]);
    $adminsList = $stmtAll->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Settings</title>
  <link rel="stylesheet" href="../../assets/css/settings.css">
</head>
<body>
  <?php include ("../../includes/sidebar.php") ?>

<section class="main">
<h2>Settings</h2>

<!-- Profile Display -->
<div class="profile-display">
  <h2>Profile</h2>

  <div class="profile-row">
    <label>Name:</label>
    <span><?= htmlspecialchars($admin['name']) ?></span>
  </div>

  <div class="profile-row">
    <label>Email:</label>
    <span><?= htmlspecialchars($admin['email']) ?></span>
  </div>

  <div class="profile-row">
    <label>Number:</label>
    <span><?= htmlspecialchars($admin['phone']) ?></span>
  </div>

  <div class="profile-actions">
    <button class="update-btn" type="button" onclick="window.location.href='../settings/update_profile.php'">Update Profile</button>
    <button class="delete-btn" type="button" onclick="confirmDeletion()">Delete Account</button>
  </div>
</div>

<!-- Admin List -->
<div class="admin-list">
  <h2>Users</h2>
  <div class="admin-actions">
    <button class="create-btn" onclick="window.location.href='../settings/create_user.php'">New User</button>
    <form onsubmit="event.preventDefault(); filterAdmins();">
      <input type="text" id="searchInput" placeholder="Search..">
    </form>
  </div>

  <div class="table-container">
    <table id="adminTable">
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Number</th>
          <th>Actions</th>
        </tr>
      </thead>
    </table>
    <div class="table-scroll">
      <table id="adminTable">
        <tbody>
          <?php if (empty($adminsList)): ?>
            <tr class="no-data">
              <td colspan="4">No existing user</td>
            </tr>
          <?php else: ?>
            <?php foreach ($adminsList as $user): ?>
              <tr>
                <td data-label="Name"><?= htmlspecialchars($user['name']) ?></td>
                <td data-label="Email"><?= htmlspecialchars($user['email']) ?></td>
                <td data-label="Number"><?= htmlspecialchars($user['phone']) ?></td>
                <td data-label="Actions">
                  <a href="../settings/edit_user.php?id=<?= $user['id'] ?>" 
                    onclick="return confirmUpdate()" 
                    class="action-btn edit" 
                    title="Edit">
                    <i class='bx bx-edit'></i>
                  </a>
                  <a href="#" 
                    onclick="confirmUserDeletion(<?= $user['id'] ?>, event)" 
                    class="action-btn delete" 
                    title="Delete">
                    <i class='bx bx-trash-alt'></i>
                  </a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>


      </table>
    </div>
  </div>
</div>


<?php include('../../includes/footer.php');?>

</section>

<!-- Delete Account confirmation popup -->
<div class="popup-container delete">
  <div class="popup-content">
    <p>Are you sure you want to delete your account?</p>
    <div class="popup-actions">
      <button class="btn yes-btn" onclick="proceedDeletion()">Yes</button>
      <button class="btn cancel-btn" onclick="cancelDeletion()">No</button>
    </div>
  </div>
</div>

<!-- Delete User confirmation popup -->
<div class="popup-container delete-user">
  <div class="popup-content">
    <p>Are you sure you want to delete this user?</p>
    <div class="popup-actions">
      <button class="btn yes-btn" id="confirmDeleteUser">Yes</button>
      <button class="btn cancel-btn" onclick="cancelUserDeletion()">No</button>
    </div>
  </div>
</div>

<script src="../../assets/js/settings.js"></script>
<script src="../../assets/js/sidebar.js"></script>
</body>
</html>
