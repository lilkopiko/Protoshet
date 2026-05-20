<?php
session_start();

if (!isset($_SESSION["user_id"])) {
  header("Location: ../login.php");
  exit;
}

$pageTitle = "Mail | Quest Arena";
$activePage = "mail";

$studentName = isset($_SESSION["user_name"]) ? $_SESSION["user_name"] : "Kofi";

$mails = [
  [
    "type" => "New Quest",
    "title" => "Welcome to Quest Arena!",
    "message" => "Your first quiz battle is ready. Start playing to earn points and unlock your first title.",
    "date" => "Today",
    "status" => "Unread"
  ],
  [
    "type" => "System",
    "title" => "Account Created",
    "message" => "Your student account has been successfully created.",
    "date" => "Recently",
    "status" => "Read"
  ],
  [
    "type" => "Title",
    "title" => "Rookie Title Available",
    "message" => "Complete quiz battles and collect enough points to unlock more achievement titles.",
    "date" => "Recently",
    "status" => "Read"
  ],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title><?php echo $pageTitle; ?></title>

  <link rel="stylesheet" href="student-style.css?v=801" />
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

        <div class="inner-card-header mail-header">
          <div>
            <p class="student-label">Messages</p>
            <h1>Mail</h1>
            <span>View your Quest Arena notifications, system updates, and student messages.</span>
          </div>

          <div class="mail-summary-badge">
            <strong>1</strong>
            <span>Unread</span>
          </div>
        </div>

        <div class="mail-layout">

          <div class="mail-list-panel">
            <div class="mail-list-title">
              <h2>Inbox</h2>
              <span>All mail</span>
            </div>

            <div class="mail-list">
              <?php foreach ($mails as $index => $mail) { ?>
                <button class="mail-item <?php echo $index === 0 ? 'active unread' : ''; ?>" type="button">
                  <div class="mail-item-top">
                    <strong><?php echo htmlspecialchars($mail["title"]); ?></strong>

                    <?php if ($mail["status"] === "Unread") { ?>
                      <span class="mail-unread-dot"></span>
                    <?php } ?>
                  </div>

                  <p><?php echo htmlspecialchars($mail["message"]); ?></p>

                  <div class="mail-item-bottom">
                    <span><?php echo htmlspecialchars($mail["type"]); ?></span>
                    <small><?php echo htmlspecialchars($mail["date"]); ?></small>
                  </div>
                </button>
              <?php } ?>
            </div>
          </div>

          <div class="mail-preview-panel">
            <div class="mail-preview-tag">New Quest</div>

            <h2>Welcome to Quest Arena!</h2>

            <p>
              Your first quiz battle is ready. Start playing to earn points, defeat enemies,
              and unlock your first title inside Quest Arena.
            </p>

            <div class="mail-preview-box">
              <strong>Mission Reminder</strong>
              <span>Complete your first quiz battle to begin your learning journey.</span>
            </div>

            <div class="mail-preview-actions">
              <a href="../game.php">Start Playing</a>
              <button type="button">Mark as Read</button>
            </div>
          </div>

        </div>

      </section>

    </main>

  </div>

  <script src="sidebar-toggle.js?v=2"></script>

</body>
</html>