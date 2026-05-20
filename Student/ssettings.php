<?php
session_start();

if (!isset($_SESSION["user_id"])) {
  header("Location: ../login.php");
  exit;
}

$pageTitle = "Settings | Quest Arena";
$activePage = "settings";

$studentName = isset($_SESSION["user_name"]) ? $_SESSION["user_name"] : "Kofi";
$studentEmail = isset($_SESSION["user_email"]) ? $_SESSION["user_email"] : "student@example.com";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title><?php echo $pageTitle; ?></title>

  <link rel="stylesheet" href="student-style.css?v=700" />
  <script>
  if (localStorage.getItem("questArenaSidebarCollapsed") === "true") {
    document.documentElement.classList.add("sidebar-precollapsed");
  }
</script>
</head>
<body>

  <?php include 'snavbar.php'; ?>

  <div class="student-layout">

    <?php include 'ssidebar.php'; ?>

    <main class="student-home">

      <section class="student-inner-card">

        <div class="inner-card-header">
          <div>
            <p class="student-label">Account</p>
            <h1>Settings</h1>
            <span>Manage your student account, display name, and preferences.</span>
          </div>
        </div>

        <div class="settings-grid">
          <div class="settings-panel">
            <div class="settings-avatar">
              <span></span>
            </div>

            <h2><?php echo htmlspecialchars($studentName); ?></h2>
            <p><?php echo htmlspecialchars($studentEmail); ?></p>

            <a href="../logout.php" class="settings-logout-btn">Logout</a>
          </div>

          <div class="settings-panel settings-form-panel">
            <h2>Profile Details</h2>

            <form class="settings-form">
              <label>Display Name</label>
              <input type="text" value="<?php echo htmlspecialchars($studentName); ?>" />

              <label>Email</label>
              <input type="email" value="<?php echo htmlspecialchars($studentEmail); ?>" />

              <label>Current Title</label>
              <input type="text" value="Rookie" />

              <button type="button">Save Changes</button>
            </form>
          </div>

          <div class="settings-panel settings-wide">
            <h2>Preferences</h2>

            <div class="settings-option">
              <div>
                <strong>Quest Notifications</strong>
                <span>Receive updates about quizzes, titles, and missions.</span>
              </div>

              <button type="button">On</button>
            </div>

            <div class="settings-option">
              <div>
                <strong>Sound Effects</strong>
                <span>Enable game sound effects during quiz battles.</span>
              </div>

              <button type="button">On</button>
            </div>

            <div class="settings-option">
              <div>
                <strong>Profile Visibility</strong>
                <span>Show your rank and progress inside Quest Arena.</span>
              </div>

              <button type="button">Public</button>
            </div>
          </div>
        </div>

      </section>

    </main>

  </div>
   <?php include 'ai-widget.php'; ?>
  <script src="sidebar-toggle.js?v=2"></script>

</body>
</html>