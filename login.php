<?php
session_start();
include 'db.php';

$pageTitle = "Login | Quest Arena";
$activePage = "login";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST["email"]);
  $password = $_POST["password"];

  if (empty($email) || empty($password)) {
    $error = "Please enter your email and password.";
  } else {
    $stmt = mysqli_prepare($conn, "SELECT id, first_name, email, password FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($user = mysqli_fetch_assoc($result)) {
      if (password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["first_name"];
        $_SESSION["user_email"] = $user["email"];

        header("Location: Student/sloading.php");
        exit;
      } else {
        $error = "Incorrect password.";
      }
    } else {
      $error = "No account found with that email.";
    }

    mysqli_stmt_close($stmt);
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
    <section class="auth-split-card">

      <div class="auth-welcome-panel">
        <div class="auth-welcome-overlay"></div>

        <div class="auth-welcome-content">
          <img src="assets/QA.png" alt="Quest Arena Logo" class="auth-mini-logo" />

          <h1>Hello,<br>Welcome!</h1>

          <p>
            Enter the arena, continue your journey, and test your computer literacy
            skills through exciting quiz battles.
          </p>

          <a href="index.php" class="auth-view-btn">View More</a>
        </div>
      </div>

      <div class="auth-form-panel">
        <form action="login.php" method="POST" class="modern-auth-form">
          <img src="assets/QALogo.png" alt="Quest Arena" class="auth-form-logo" />

          <h2>Login Account</h2>

          <?php if (!empty($error)) { ?>
            <div class="auth-alert error">
              <?php echo $error; ?>
            </div>
          <?php } ?>

          <div class="modern-input-group">
            <span class="input-icon">✉</span>
            <input type="email" name="email" placeholder="Email address" required />
          </div>

          <div class="modern-input-group">
            <span class="input-icon">🔒</span>
            <input type="password" name="password" placeholder="Password" required />
          </div>

          <div class="auth-options">
            <label>
              <input type="checkbox" name="remember" />
              Remember me
            </label>

            <a href="#">Forgot password?</a>
          </div>

          <button type="submit" class="modern-login-btn">Login</button>

          <div class="auth-divider">
            <span>Not a member yet?</span>
          </div>

          <a href="signup.php" class="modern-signup-link">Sign up</a>
        </form>
      </div>

    </section>
  </main>

</body>
</html>