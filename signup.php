<?php
session_start();
include 'db.php';

$pageTitle = "Signup | Quest Arena";
$activePage = "signup";

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $firstName = trim($_POST["first_name"]);
  $lastName = trim($_POST["last_name"]);
  $email = trim($_POST["email"]);
  $password = $_POST["password"];
  $confirmPassword = $_POST["confirm_password"];

  if (empty($firstName) || empty($lastName) || empty($email) || empty($password) || empty($confirmPassword)) {
    $error = "Please fill in all fields.";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Please enter a valid email address.";
  } elseif ($password !== $confirmPassword) {
    $error = "Passwords do not match.";
  } elseif (strlen($password) < 6) {
    $error = "Password must be at least 6 characters.";
  } else {
    $checkStmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
    mysqli_stmt_bind_param($checkStmt, "s", $email);
    mysqli_stmt_execute($checkStmt);
    $checkResult = mysqli_stmt_get_result($checkStmt);

    if (mysqli_num_rows($checkResult) > 0) {
      $error = "Email is already registered.";
    } else {
      $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

      $stmt = mysqli_prepare(
        $conn,
        "INSERT INTO users (first_name, last_name, email, password) VALUES (?, ?, ?, ?)"
      );

      mysqli_stmt_bind_param($stmt, "ssss", $firstName, $lastName, $email, $hashedPassword);

      if (mysqli_stmt_execute($stmt)) {
        $success = "Account created successfully. You can now login.";
      } else {
        $error = "Something went wrong. Please try again.";
      }

      mysqli_stmt_close($stmt);
    }

    mysqli_stmt_close($checkStmt);
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title><?php echo $pageTitle; ?></title>

  <link rel="stylesheet" href="style.css?v=40" />
</head>
<body>

  <?php include 'navbar.php'; ?>

  <main class="auth-split-page">
    <section class="auth-split-card signup-version">

      <div class="auth-welcome-panel">
        <div class="auth-welcome-overlay"></div>

        <div class="auth-welcome-content">
          <img src="assets/QA.png" alt="Quest Arena Logo" class="auth-mini-logo" />

          <h1>Join<br>Quest Arena!</h1>

          <p>
            Create your player account, start answering quiz challenges, defeat
            enemies, earn points, and unlock new titles.
          </p>

          <a href="login.php" class="auth-view-btn">Login Now</a>
        </div>
      </div>

      <div class="auth-form-panel">
        <form action="signup.php" method="POST" class="modern-auth-form">
          <img src="assets/QALogo.png" alt="Quest Arena" class="auth-form-logo" />

          <h2>Create Account</h2>

          <?php if (!empty($error)) { ?>
            <div class="auth-alert error">
              <?php echo $error; ?>
            </div>
          <?php } ?>

          <?php if (!empty($success)) { ?>
            <div class="auth-alert success">
              <?php echo $success; ?>
            </div>
          <?php } ?>

          <div class="auth-name-row">
            <div class="modern-input-group">
              <span class="input-icon">👤</span>
              <input type="text" name="first_name" placeholder="First name" required />
            </div>

            <div class="modern-input-group">
              <span class="input-icon">👤</span>
              <input type="text" name="last_name" placeholder="Last name" required />
            </div>
          </div>

          <div class="modern-input-group">
            <span class="input-icon">✉</span>
            <input type="email" name="email" placeholder="Email address" required />
          </div>

          <div class="modern-input-group">
            <span class="input-icon">🔒</span>
            <input type="password" name="password" placeholder="Password" required />
          </div>

          <div class="modern-input-group">
            <span class="input-icon">🔒</span>
            <input type="password" name="confirm_password" placeholder="Confirm password" required />
          </div>

          <button type="submit" class="modern-login-btn">Sign up</button>

          <div class="auth-divider">
            <span>Already have an account?</span>
          </div>

          <a href="login.php" class="modern-signup-link">Login</a>
        </form>
      </div>

    </section>
  </main>

</body>
</html>