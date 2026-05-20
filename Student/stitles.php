<?php
session_start();

if (!isset($_SESSION["user_id"])) {
  header("Location: ../login.php");
  exit;
}

$pageTitle = "Titles | Quest Arena";
$activePage = "title";

$studentName = isset($_SESSION["user_name"]) ? $_SESSION["user_name"] : "Kofi";

$titles = [
  ["name" => "Beginner", "status" => "Unlocked", "score" => 10, "equipped" => false],
  ["name" => "Rookie", "status" => "Unlocked", "score" => 50, "equipped" => false],
  ["name" => "Skilled", "status" => "Unlocked", "score" => 100, "equipped" => false],
  ["name" => "Competitive", "status" => "Unlocked", "score" => 500, "equipped" => true],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title><?php echo $pageTitle; ?></title>

  <link rel="stylesheet" href="student-style.css?v=501" />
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
            <p class="student-label">Titles</p>
            <h1>Player Titles</h1>
            <span>Equip your unlocked title and show your achievement rank inside Quest Arena.</span>
          </div>
        </div>

        <div class="title-content-box">
          <div class="title-table">

            <div class="title-row title-head">
              <span>Titles</span>
              <span>Status</span>
              <span>Scores</span>
              <span>Actions</span>
            </div>

            <?php foreach ($titles as $title) { ?>
              <div class="title-row">
                <span><?php echo htmlspecialchars($title["name"]); ?></span>

                <span class="title-unlocked">
                  <?php echo htmlspecialchars($title["status"]); ?>
                </span>

                <span><?php echo htmlspecialchars($title["score"]); ?></span>

                <span>
                  <?php if ($title["equipped"]) { ?>
                    <button class="title-btn equipped" type="button">Unequipped</button>
                  <?php } else { ?>
                    <button class="title-btn" type="button">Equip</button>
                  <?php } ?>
                </span>
              </div>
            <?php } ?>

          </div>
        </div>

      </section>

    </main>

  </div>

  <script src="sidebar-toggle.js?v=1"></script>

</body>
</html>