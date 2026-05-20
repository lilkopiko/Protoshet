<?php
session_start();

$pageTitle = "Admin Signup | Quest Arena";
$error = "";
$success = "";

/*
  Safe database connection.
  This prevents repeated $conn undefined errors if db.php is not loaded correctly.
*/
mysqli_report(MYSQLI_REPORT_OFF);
$conn = null;

$dbPath = __DIR__ . '/../db.php';
if (file_exists($dbPath)) {
  require_once $dbPath;
}

if (!isset($conn) || !$conn) {
  $conn = mysqli_connect('localhost', 'root', '', 'proto_db');
}

if (!$conn) {
  $error = "Database connection failed: " . mysqli_connect_error();
} else {
  mysqli_set_charset($conn, 'utf8mb4');

  $createAdminTableSql = "
    CREATE TABLE IF NOT EXISTS `admin` (
      `id` INT(11) NOT NULL AUTO_INCREMENT,
      `first_name` VARCHAR(100) NOT NULL,
      `last_name` VARCHAR(100) NOT NULL,
      `email` VARCHAR(150) NOT NULL,
      `password` VARCHAR(255) NOT NULL,
      `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      UNIQUE KEY `unique_admin_email` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
  ";

  if (!mysqli_query($conn, $createAdminTableSql)) {
    $error = "Admin table check failed: " . mysqli_error($conn);
  }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && empty($error)) {
  $firstName = trim($_POST["first_name"] ?? "");
  $lastName = trim($_POST["last_name"] ?? "");
  $email = trim($_POST["email"] ?? "");
  $password = $_POST["password"] ?? "";
  $confirmPassword = $_POST["confirm_password"] ?? "";

  if (empty($firstName) || empty($lastName) || empty($email) || empty($password) || empty($confirmPassword)) {
    $error = "Please fill in all fields.";
  } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $error = "Please enter a valid email address.";
  } elseif ($password !== $confirmPassword) {
    $error = "Passwords do not match.";
  } elseif (strlen($password) < 6) {
    $error = "Password must be at least 6 characters.";
  } else {
    $checkStmt = mysqli_prepare($conn, "SELECT id FROM `admin` WHERE email = ? LIMIT 1");

    if (!$checkStmt) {
      $error = "Signup query failed: " . mysqli_error($conn);
    } else {
      mysqli_stmt_bind_param($checkStmt, "s", $email);
      mysqli_stmt_execute($checkStmt);
      mysqli_stmt_store_result($checkStmt);

      if (mysqli_stmt_num_rows($checkStmt) > 0) {
        $error = "Admin email is already registered.";
      } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare(
          $conn,
          "INSERT INTO `admin` (`first_name`, `last_name`, `email`, `password`) VALUES (?, ?, ?, ?)"
        );

        if (!$stmt) {
          $error = "Insert query failed: " . mysqli_error($conn);
        } else {
          mysqli_stmt_bind_param($stmt, "ssss", $firstName, $lastName, $email, $hashedPassword);

          if (mysqli_stmt_execute($stmt)) {
            $success = "Admin account created successfully. You can now login.";
            $firstName = "";
            $lastName = "";
            $email = "";
          } else {
            $error = "Something went wrong: " . mysqli_error($conn);
          }

          mysqli_stmt_close($stmt);
        }
      }

      mysqli_stmt_close($checkStmt);
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title><?php echo htmlspecialchars($pageTitle); ?></title>

  <link rel="stylesheet" href="astyle.css?v=8" />
</head>
<body class="admin-auth-body">

  <main class="admin-auth-page">
    <section class="admin-auth-card">

      <div class="admin-auth-welcome-panel">
        <div class="admin-auth-welcome-overlay"></div>

        <div class="admin-auth-welcome-content">
          <img src="../assets/QA.png" alt="Quest Arena Logo" class="admin-auth-mini-logo" />

          <h1>Create<br>Admin!</h1>

          <p>
            Register an admin account for managing quizzes, materials, students,
            questions, titles, and logs.
          </p>

          <a href="alogin.php" class="admin-auth-view-btn">Login Now</a>
        </div>
      </div>

      <div class="admin-auth-form-panel">
        <form action="asignup.php" method="POST" class="admin-auth-form">
          <img src="../assets/QALogo.png" alt="Quest Arena" class="admin-auth-logo" />

          <h2>Admin Signup</h2>

          <?php if (!empty($error)) { ?>
            <div class="admin-auth-alert error">
              <?php echo htmlspecialchars($error); ?>
            </div>
          <?php } ?>

          <?php if (!empty($success)) { ?>
            <div class="admin-auth-alert success">
              <?php echo htmlspecialchars($success); ?>
            </div>
          <?php } ?>

          <div class="admin-auth-name-row">
            <div class="admin-auth-input-group">
              <span class="input-icon">👤</span>
              <input type="text" name="first_name" placeholder="First name" value="<?php echo htmlspecialchars($firstName ?? ''); ?>" required />
            </div>

            <div class="admin-auth-input-group">
              <span class="input-icon">👤</span>
              <input type="text" name="last_name" placeholder="Last name" value="<?php echo htmlspecialchars($lastName ?? ''); ?>" required />
            </div>
          </div>

          <div class="admin-auth-input-group">
            <span class="input-icon">✉</span>
            <input type="email" name="email" placeholder="Email address" value="<?php echo htmlspecialchars($email ?? ''); ?>" required />
          </div>

          <div class="admin-auth-input-group">
            <span class="input-icon">🔒</span>
            <input type="password" name="password" placeholder="Password" required />
          </div>

          <div class="admin-auth-input-group">
            <span class="input-icon">🔒</span>
            <input type="password" name="confirm_password" placeholder="Confirm password" required />
          </div>

          <button type="submit" class="admin-auth-submit-btn">Sign up</button>

          <div class="admin-auth-divider">
            <span>Already have an admin account?</span>
          </div>

          <a href="alogin.php" class="admin-auth-link-btn">Login</a>
        </form>
      </div>

    </section>
  </main>

</body>
</html>
