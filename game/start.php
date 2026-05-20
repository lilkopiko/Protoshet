<?php
session_start();

if (!isset($_SESSION["user_id"])) {
  header("Location: /prototype/login.php");
  exit;
}

$pageTitle = "Game | Quest Arena";
$activePage = "game";
$studentBase = "/prototype/Student/";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title><?php echo $pageTitle; ?></title>

  <script>
    if (localStorage.getItem("questArenaSidebarCollapsed") === "true") {
      document.documentElement.classList.add("sidebar-precollapsed");
    }
  </script>

  <link rel="stylesheet" href="/prototype/style.css?v=1201" />
  <link rel="stylesheet" href="/prototype/game/start-style.css?v=4" />
</head>
<body>

  <a href="/prototype/Student/sdashboard.php" class="game-back-btn">← Back</a>


  <div class="student-layout">

    <main class="student-home game-start-home">

      <section class="game-page-card">

        <div class="game-header">
          <p class="student-label">Quest Arena</p>
          <h1>Game</h1>
          <span>Choose a level and begin your quiz battle.</span>
        </div>

        <div class="game-main-card">

          <div class="game-left-panel">
            <h2>Levels</h2>

            <div class="level-category-grid">
              <span>The History</span>
              <span>The Computer</span>
              <span>Hardwares</span>
              <span>MotherBoard</span>
            </div>
          </div>

          <div class="game-right-panel">

            <div class="level-buttons">
              <button type="button">1</button>
              <button type="button">2</button>
              <button type="button">3</button>
              <button type="button">4</button>
              <button type="button">5</button>
            </div>

            <div class="difficulty-buttons">
              <span class="easy">Easy</span>
              <span class="medium">Medium</span>
              <span class="hard">Hard</span>
            </div>

          </div>

        </div>

        <div class="start-level-wrap">
          <a href="/prototype/game/fight.php" class="start-btn">Start Level</a>
        </div>

      </section>

    </main>

  </div>

  <script src="/prototype/Student/sidebar-toggle.js?v=8"></script>

</body>
</html>
