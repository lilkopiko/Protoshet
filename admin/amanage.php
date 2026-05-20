<?php
session_start();

/* =====================================================
   DATABASE CONNECTION
   Works whether this file is inside /admin or accidentally
   placed in the project root.
===================================================== */
$conn = null;

$dbFileFromAdmin = __DIR__ . '/../db.php';
$dbFileFromRoot = __DIR__ . '/db.php';

if (file_exists($dbFileFromAdmin)) {
  require_once $dbFileFromAdmin;
} elseif (file_exists($dbFileFromRoot)) {
  require_once $dbFileFromRoot;
}

if (!isset($conn) || !$conn) {
  $conn = mysqli_connect('localhost', 'root', '', 'proto_db');
}

if (!$conn) {
  die('Database connection failed: ' . mysqli_connect_error());
}

/* =====================================================
   ADMIN SESSION CHECK
===================================================== */
if (!isset($_SESSION['admin_id'])) {
  header('Location: alogin.php');
  exit;
}

$pageTitle = 'Manage Admins | Quest Arena';
$activePage = 'manage_admin';

$currentAdminId = (int) $_SESSION['admin_id'];
$currentAdminName = $_SESSION['admin_name'] ?? 'Admin';

$error = '';
$success = '';

/* =====================================================
   MAKE SURE ADMIN TABLE EXISTS
===================================================== */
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
  $error = 'Admin table setup failed: ' . mysqli_error($conn);
}

/* =====================================================
   HANDLE ADD / DELETE ADMIN
===================================================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && empty($error)) {
  $action = $_POST['action'] ?? '';

  if ($action === 'add_admin') {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($firstName === '' || $lastName === '' || $email === '' || $password === '' || $confirmPassword === '') {
      $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $error = 'Please enter a valid email address.';
    } elseif ($password !== $confirmPassword) {
      $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
      $error = 'Password must be at least 6 characters.';
    } else {
      $checkSql = "SELECT `id` FROM `admin` WHERE `email` = '" . mysqli_real_escape_string($conn, $email) . "' LIMIT 1";
      $checkResult = mysqli_query($conn, $checkSql);

      if ($checkResult && mysqli_num_rows($checkResult) > 0) {
        $error = 'That admin email is already registered.';
      } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $insertStmt = mysqli_prepare($conn, "INSERT INTO `admin` (`first_name`, `last_name`, `email`, `password`) VALUES (?, ?, ?, ?)");

        if (!$insertStmt) {
          $error = 'Admin insert failed: ' . mysqli_error($conn);
        } else {
          mysqli_stmt_bind_param($insertStmt, 'ssss', $firstName, $lastName, $email, $hashedPassword);

          if (mysqli_stmt_execute($insertStmt)) {
            $success = 'Admin account created successfully.';
          } else {
            $error = 'Admin account was not created: ' . mysqli_stmt_error($insertStmt);
          }

          mysqli_stmt_close($insertStmt);
        }
      }
    }
  }

  if ($action === 'delete_admin') {
    $deleteId = (int) ($_POST['admin_id'] ?? 0);

    $countResult = mysqli_query($conn, 'SELECT COUNT(*) AS total FROM `admin`');
    $countRow = $countResult ? mysqli_fetch_assoc($countResult) : ['total' => 0];
    $totalAdminsBeforeDelete = (int) $countRow['total'];

    if ($deleteId <= 0) {
      $error = 'Invalid admin selected.';
    } elseif ($deleteId === $currentAdminId) {
      $error = 'You cannot remove your own admin access while logged in.';
    } elseif ($totalAdminsBeforeDelete <= 1) {
      $error = 'You must keep at least one admin account.';
    } else {
      $deleteStmt = mysqli_prepare($conn, 'DELETE FROM `admin` WHERE `id` = ?');

      if (!$deleteStmt) {
        $error = 'Delete query failed: ' . mysqli_error($conn);
      } else {
        mysqli_stmt_bind_param($deleteStmt, 'i', $deleteId);

        if (mysqli_stmt_execute($deleteStmt)) {
          $success = 'Admin access removed successfully.';
        } else {
          $error = 'Admin access was not removed: ' . mysqli_stmt_error($deleteStmt);
        }

        mysqli_stmt_close($deleteStmt);
      }
    }
  }
}

/* =====================================================
   LOAD ADMINS
===================================================== */
$admins = [];
$result = mysqli_query($conn, 'SELECT `id`, `first_name`, `last_name`, `email`, `created_at` FROM `admin` ORDER BY `created_at` DESC, `id` DESC');

if ($result) {
  while ($row = mysqli_fetch_assoc($result)) {
    $admins[] = $row;
  }
} elseif (empty($error)) {
  $error = 'Unable to load admins: ' . mysqli_error($conn);
}

$totalAdmins = count($admins);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo htmlspecialchars($pageTitle); ?></title>
  <link rel="stylesheet" href="astyle.css?v=10" />

  <style>
    .manage-admin-form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 18px;
    }

    .manage-admin-full {
      grid-column: 1 / -1;
    }

    .manage-admin-row {
      grid-template-columns: 1fr 1.35fr 0.75fr 0.55fr 0.9fr;
    }

    .admin-status-pill {
      width: fit-content;
      min-height: 28px;
      padding: 0 13px;
      border-radius: 999px;
      color: #ffffff;
      background: linear-gradient(90deg, #0b3dff, #00a9ff);
      font-size: 12px;
      font-weight: 900;
      display: inline-flex;
      align-items: center;
      justify-content: center;
    }

    .admin-remove-btn {
      min-width: 132px;
      height: 36px;
      border: none;
      border-radius: 9px;
      color: #ffffff;
      background: #d83d58;
      font-size: 12px;
      font-weight: 900;
      cursor: pointer;
    }

    .admin-remove-btn:disabled {
      cursor: not-allowed;
      opacity: 0.5;
      background: rgba(255, 255, 255, 0.12);
      color: rgba(255, 255, 255, 0.7);
    }

    .admin-message {
      margin-bottom: 18px;
      padding: 14px 16px;
      border-radius: 14px;
      font-weight: 900;
    }

    .admin-message.success {
      color: #52ffb1;
      background: rgba(82, 255, 177, 0.1);
      border: 1px solid rgba(82, 255, 177, 0.2);
    }

    .admin-message.error {
      color: #ff9a9a;
      background: rgba(255, 75, 75, 0.1);
      border: 1px solid rgba(255, 75, 75, 0.2);
    }

    @media (max-width: 900px) {
      .manage-admin-form-grid,
      .manage-admin-row {
        grid-template-columns: 1fr;
      }

      .manage-admin-full {
        grid-column: auto;
      }
    }
  </style>
</head>
<body>

  <?php include 'asidebar.php'; ?>

  <main class="admin-main">
    <header class="admin-topbar">
      <div>
        <p>Admin Control Panel</p>
        <h1>Manage Admins</h1>
      </div>

      <div class="admin-profile">
        <img src="../assets/QA.png" alt="Admin Avatar" />
        <div>
          <strong><?php echo htmlspecialchars($currentAdminName); ?></strong>
          <span>Administrator</span>
        </div>
      </div>
    </header>

    <section class="admin-content-grid questions-page-grid">
      <div class="admin-panel wide-panel">
        <div class="admin-panel-header">
          <h2>➕ Add New Admin</h2>
        </div>

        <?php if (!empty($error)) { ?>
          <div class="admin-message error"><?php echo htmlspecialchars($error); ?></div>
        <?php } ?>

        <?php if (!empty($success)) { ?>
          <div class="admin-message success"><?php echo htmlspecialchars($success); ?></div>
        <?php } ?>

        <form action="amanage.php" method="POST" class="admin-form">
          <input type="hidden" name="action" value="add_admin" />

          <div class="manage-admin-form-grid">
            <div class="admin-form-field">
              <label for="first_name">First Name</label>
              <input type="text" id="first_name" name="first_name" placeholder="John" required />
            </div>

            <div class="admin-form-field">
              <label for="last_name">Last Name</label>
              <input type="text" id="last_name" name="last_name" placeholder="Doe" required />
            </div>

            <div class="admin-form-field manage-admin-full">
              <label for="email">Email Address</label>
              <input type="email" id="email" name="email" placeholder="admin@example.com" required />
            </div>

            <div class="admin-form-field">
              <label for="password">Password</label>
              <input type="password" id="password" name="password" placeholder="Minimum 6 characters" required />
            </div>

            <div class="admin-form-field">
              <label for="confirm_password">Confirm Password</label>
              <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password" required />
            </div>
          </div>

          <div class="admin-form-actions">
            <button type="submit">Create Admin Account</button>
          </div>
        </form>
      </div>

      <div class="admin-panel wide-panel">
        <div class="admin-panel-header">
          <h2>👥 Current Admins (<?php echo $totalAdmins; ?>)</h2>
        </div>

        <div class="admin-table">
          <div class="admin-table-row head manage-admin-row">
            <span>Name</span>
            <span>Email</span>
            <span>Created</span>
            <span>Status</span>
            <span>Action</span>
          </div>

          <?php if ($totalAdmins === 0) { ?>
            <div class="admin-table-row manage-admin-row">
              <span>No admins found.</span>
              <span>-</span>
              <span>-</span>
              <span>-</span>
              <span>-</span>
            </div>
          <?php } ?>

          <?php foreach ($admins as $admin) { ?>
            <?php
              $adminId = (int) $admin['id'];
              $fullName = trim($admin['first_name'] . ' ' . $admin['last_name']);
              $createdDate = !empty($admin['created_at']) ? date('M d, Y', strtotime($admin['created_at'])) : '-';
            ?>

            <div class="admin-table-row manage-admin-row">
              <span><strong><?php echo htmlspecialchars($fullName); ?></strong></span>
              <span><?php echo htmlspecialchars($admin['email']); ?></span>
              <span><?php echo htmlspecialchars($createdDate); ?></span>
              <span><span class="admin-status-pill">Admin</span></span>
              <span>
                <form action="amanage.php" method="POST" onsubmit="return confirm('Remove this admin access?');">
                  <input type="hidden" name="action" value="delete_admin" />
                  <input type="hidden" name="admin_id" value="<?php echo $adminId; ?>" />
                  <button type="submit" class="admin-remove-btn" <?php echo $adminId === $currentAdminId ? 'disabled' : ''; ?>>
                    <?php echo $adminId === $currentAdminId ? 'Current Admin' : 'Remove Access'; ?>
                  </button>
                </form>
              </span>
            </div>
          <?php } ?>
        </div>
      </div>
    </section>
  </main>

</body>
</html>
