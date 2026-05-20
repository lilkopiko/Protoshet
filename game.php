<?php
session_start();
$pageTitle = "The Game | Quest Arena";
$activePage = "game";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title><?php echo $pageTitle; ?></title>

  <link rel="stylesheet" href="style.css?v=game-arena-1" />
</head>
<body>

  <?php include 'navbar.php'; ?>

  <main class="game-main">
    <section class="game-info-section redesigned-game-section">
      <div class="game-info-card redesigned-game-card">
        <span class="section-kicker">About the Arena</span>
        <h1>What is Quest Arena?</h1>

        <p>
          Welcome to Quest Arena! Engage in exciting quiz battles to defeat enemies
          and progress through challenging levels. Answer questions correctly to earn
          points, climb the ranks, and unlock new titles.
        </p>

        <p>
          Quest Arena is a thrilling quiz battle platform where knowledge is your
          greatest weapon. Students answer computer literacy questions, defeat
          enemies, and rise through the ranks in a competitive learning environment.
        </p>

        <div class="game-feature-grid">
          <div class="game-feature-pill">
            <strong>Quiz Battles</strong>
            <span>Answer questions to attack enemies.</span>
          </div>

          <div class="game-feature-pill">
            <strong>Ranks & Titles</strong>
            <span>Earn points and unlock achievements.</span>
          </div>

          <div class="game-feature-pill">
            <strong>Learning Quest</strong>
            <span>Practice computer literacy through play.</span>
          </div>
        </div>

        <p class="game-capstone-note">
          As a project made by CTU Danao students for their capstone, Quest Arena
          reflects creativity, dedication, and the goal of making education more
          interactive through game-inspired design.
        </p>
      </div>

      <div class="game-image-area redesigned-game-visual">
        <div class="image-orbit-glow"></div>
        <img src="assets/about.png" alt="Students using Quest Arena" class="game-about-image" />
        <img src="assets/QA.png" alt="Quest Arena Logo" class="game-faded-logo" />
      </div>
    </section>
  </main>

  <?php include 'footer.php'; ?>

</body>
</html>
