<?php
$navbarStudentName = "Student";

if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

if (!empty($_SESSION["user_id"])) {
  include_once __DIR__ . "/../db.php";

  if (isset($conn)) {
    $stmt = mysqli_prepare($conn, "SELECT first_name FROM users WHERE id = ? LIMIT 1");

    if ($stmt) {
      mysqli_stmt_bind_param($stmt, "i", $_SESSION["user_id"]);
      mysqli_stmt_execute($stmt);
      $result = mysqli_stmt_get_result($stmt);

      if ($row = mysqli_fetch_assoc($result)) {
        if (!empty($row["first_name"])) {
          $navbarStudentName = $row["first_name"];
        }
      }

      mysqli_stmt_close($stmt);
    }
  }
}
?>

<header class="student-navbar">
  <div class="student-navbar-left">
    <button class="navbar-toggle-btn" id="sidebarToggle" type="button" aria-label="Toggle sidebar">
      <span></span>
      <span></span>
      <span></span>
    </button>

    <div class="navbar-brand-mini">
      <img src="../assets/QA.png" alt="Quest Arena Logo" />
      <div>
        <strong>Quest Arena</strong>
        <span>Student Portal</span>
      </div>
    </div>
  </div>

  <div class="student-navbar-right">

    <span class="student-badge"><?php echo htmlspecialchars($navbarStudentName); ?></span>

    <div class="notification-menu-wrap">
      <button class="navbar-icon-btn notification-btn" id="notificationBtn" type="button" aria-label="Notifications">
        🔔
        <span class="notification-count">1</span>
      </button>

      <div class="notification-dropdown" id="notificationDropdown">
        <div class="notification-dropdown-header">
          <strong>Notifications</strong>
          <span>1 new</span>
        </div>

        <div class="notification-item unread">
          <div class="notification-icon">✉️</div>

          <div>
            <strong>Welcome to Quest Arena!</strong>
            <p>Your first quiz battle is ready. Open your mail to view the full message.</p>
            <small>Today</small>
          </div>
        </div>

        <a href="smail.php" class="notification-view-all">View Mail</a>
      </div>
    </div>

    <div class="profile-menu-wrap">
      <button class="navbar-profile" id="profileMenuBtn" type="button" aria-label="Profile menu">
        <span></span>
      </button>

      <div class="profile-dropdown" id="profileDropdown">
        <a href="ssettings.php">
            <span>⚙️</span>
            Settings
        </a>

        <a href="slogout.php">
            <span>🚪</span>
            Logout
        </a>
        </div>
    </div>
  </div>
</header>
