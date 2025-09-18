<?php
session_start();
include 'config/connect.php';

$error = "";
$success = "";
$form_mode = $_SESSION["form_mode"] ?? "login";
unset($_SESSION["form_mode"]);

if (isset($_SESSION["error"])) {
    $error = $_SESSION["error"];
    unset($_SESSION["error"]);
}

if (isset($_SESSION["success"])) {
    $success = $_SESSION["success"];
    unset($_SESSION["success"]);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $method = $_POST["method"];
    $_SESSION["form_mode"] = $method;

    if ($method === "login") {
        $email = $_POST["email"];
        $password = $_POST["password"];

        $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

if ($user && password_verify($password, $user["password"])) {
    // ✅ Only allow login if status is active
    if ($user["status"] === "active") {
        // Store all important details in session
        $_SESSION["admin_id"]   = $user["id"];
        $_SESSION["admin_name"] = $user["name"];
        $_SESSION["admin"]      = $user["email"]; // keep for compatibility

        header("Location: pages/dashboard.php");
        exit;
    } elseif ($user["status"] === "pending") {
        $_SESSION["error"] = "Your account is pending admin approval.";
        header("Location: login.php");
        exit;
    } else {
        $_SESSION["error"] = "Account is not active.";
        header("Location: login.php");
        exit;
    }
} else {
    // ✅ Handle wrong email OR wrong password
    $_SESSION["error"] = "Wrong email or password.";
    header("Location: login.php");
    exit;
}



    } elseif ($method === "register") {
        $name = htmlspecialchars($_POST["name"]);
        $phone = htmlspecialchars($_POST["phone"]);
        $email = htmlspecialchars($_POST["email"]);
        $password = $_POST["password"];
        $confirmPassword = $_POST["confirm_password"];

        if (!preg_match('/^\d{11}$/', $phone)) {
            $_SESSION["error"] = "Phone number must be exactly 11 digits.";
            header("Location: login.php");
            exit;
        }

        $stmt = $pdo->prepare("SELECT * FROM admins WHERE email = ? OR phone = ?");
        $stmt->execute([$email, $phone]);

        if ($stmt->rowCount() > 0) {
            $_SESSION["error"] = "Email or Phone Number already exist.";
            header("Location: login.php");
            exit;
        }

        if ($password !== $confirmPassword) {
            $_SESSION["error"] = "Passwords do not match.";
            header("Location: login.php");
            exit;
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // ✅ MODIFIED: Set status as pending
        $insert = $pdo->prepare("INSERT INTO admins (name, phone, email, password, status) VALUES (?, ?, ?, ?, 'pending')");
        $insert->execute([$name, $phone, $email, $hashedPassword]);

        $_SESSION["success"] = "Account registered successfully. Awaiting admin approval.";
        $_SESSION["form_mode"] = "login";
        header("Location: login.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="assets/css/login.css" />
  <title>Login</title>
</head>
<body>

  <main class="main-content">
    <div class="container" id="container">
      <div class="form-box login">
        <form method="POST">
          <h1>Login</h1>
          <?php if (!empty($success) && $form_mode === "login"): ?>
            <div class="success-message">
              <?= $success ?>
              <span class="close-btn" onclick="this.parentElement.style.display='none';">&times;</span>
            </div>
          <?php endif; ?>

          <?php if (!empty($error) && $form_mode === "login"): ?>
            <p class="error-message"><?= $error ?></p>
          <?php endif; ?>
          <input type="hidden" name="method" value="login">
          <div class="input-box">
            <input type="text" name="email" placeholder="Email" required />
            <i class='bx bxs-envelope'></i>
          </div>
          <div class="input-box">
            <input type="password" name="password" placeholder="Password" required />
            <i class='bx bxs-lock-alt'></i>
          </div>
          <button type="submit" class="btn">Login</button>
        </form>
      </div>

      <div class="form-box register">
        <form method="POST">
          <h1>Registration</h1>
          <?php if (!empty($error) && $form_mode === "register"): ?>
            <p class="error-message"><?= $error ?></p>
          <?php endif; ?>
          <input type="hidden" name="method" value="register">
          <div class="input-box">
            <input type="text" name="name" placeholder="Name" required />
            <i class='bx bxs-user'></i>
          </div>
          <div class="input-box">
            <input type="text" name="email" placeholder="Email" required />
            <i class='bx bxs-envelope'></i>
          </div>
          <div class="input-box">
            <input type="number" name="phone" placeholder="Phone Number" required />
            <i class='bx bxs-phone'></i>
          </div>
          <div class="input-box">
            <input type="password" name="password" placeholder="Password" required />
            <i class='bx bxs-lock-alt'></i>
          </div>
          <div class="input-box">
            <input type="password" name="confirm_password" placeholder="Confirm Password" required />
            <i class='bx bxs-lock-alt'></i>
          </div>
          <button type="submit" class="btn">Register</button>
        </form>
      </div>

      <div class="toggle-box">
        <div class="toggle-panel toggle-left">
          <h1>Hello, Welcome to Lubao Dispenser</h1>
          <p>Don't have an account?</p>
          <button class="btn register-btn">Register</button>
        </div>
        <div class="toggle-panel toggle-right">
          <h1>Welcome Back</h1>
          <p>Already have an account?</p>
          <button class="btn login-btn">Login</button>
        </div>
      </div>
    </div>
  </main>

  <div class="footer">  <?php include('includes/footer.php'); ?></div>
  <script>
    const formMode = "<?= $form_mode ?>";
    window.addEventListener('DOMContentLoaded', () => {
      const container = document.querySelector('.container');
      if (formMode === "register") {
        container.classList.add('active');
      } else {
        container.classList.remove('active');
      }
    });
  </script>

  <script src="assets/js/login.js"></script>

</body>
</html>
