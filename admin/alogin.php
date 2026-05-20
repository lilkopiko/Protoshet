<?php
session_start();
include '../db.php';

$pageTitle = "Admin Login | Quest Arena";
$error = "";

if (isset($_SESSION["admin_id"])) {
  header("Location: addashboard.php");
  exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST["email"] ?? "");
  $password = $_POST["password"] ?? "";

  if (empty($email) || empty($password)) {
    $error = "Please enter your email and password.";
  } else {
    $stmt = mysqli_prepare($conn, "SELECT id, first_name, email, password FROM `admin` WHERE email = ?");

    if (!$stmt) {
      $error = "Login query failed: " . mysqli_error($conn);
    } else {
      mysqli_stmt_bind_param($stmt, "s", $email);
      mysqli_stmt_execute($stmt);

      $result = mysqli_stmt_get_result($stmt);

      if ($admin = mysqli_fetch_assoc($result)) {
      if (password_verify($password, $admin["password"])) {
        $_SESSION["admin_id"] = $admin["id"];
        $_SESSION["admin_name"] = $admin["first_name"];
        $_SESSION["admin_email"] = $admin["email"];

        header("Location: addashboard.php");
        exit;
      } else {
        $error = "Incorrect password.";
      }
      } else {
        $error = "No admin account found with that email.";
      }

      mysqli_stmt_close($stmt);
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title><?php echo $pageTitle; ?></title>

  <link rel="stylesheet" href="astyle.css?v=7" />
</head>
<body class="admin-auth-body">

  <main class="admin-auth-page">
    <section class="admin-auth-card">

      <div class="admin-auth-welcome-panel">
        <div class="admin-auth-welcome-overlay"></div>

        <div class="admin-auth-welcome-content">
          <img src="../assets/QA.png" alt="Quest Arena Logo" class="admin-auth-mini-logo" />

          <h1>Hello,<br>Admin!</h1>

          <p>
            Access the arena backend, manage quizzes, monitor students, and keep
            the platform organized.
          </p>

          <a href="../index.php" class="admin-auth-view-btn">View More</a>
        </div>
      </div>

      <div class="admin-auth-form-panel">
        <form action="alogin.php" method="POST" class="admin-auth-form">
          <img src="../assets/QALogo.png" alt="Quest Arena" class="admin-auth-logo" />

          <h2>Admin Login</h2>

          <p class="admin-auth-note">Use your registered admin account.</p>

          <?php if (!empty($error)) { ?>
            <div class="admin-auth-alert error">
              <?php echo htmlspecialchars($error); ?>
            </div>
          <?php } ?>

          <div class="admin-auth-input-group">
            <span class="input-icon">✉</span>
            <input type="email" name="email" placeholder="Email address" required />
          </div>

          <div class="admin-auth-input-group">
            <span class="input-icon">🔒</span>
            <input type="password" name="password" placeholder="Password" required />
          </div>

          <button type="submit" class="admin-auth-submit-btn">Login</button>

          <div class="admin-auth-divider">
            <span>Need an admin account?</span>
          </div>

          <a href="asignup.php" class="admin-auth-link-btn">Sign up</a>
        </form>
      </div>

    </section>
  </main>

</body>
</html>
