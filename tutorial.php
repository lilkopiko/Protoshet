<?php
session_start();
$pageTitle = "Tutorial - Quest Arena";
$activePage = "tutorial";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title><?php echo $pageTitle; ?></title>

  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <?php include 'navbar.php'; ?>

  <main class="tutorial-main">
    <section class="tutorial-hero">
      <div class="tutorial-hero-content">
        <div class="tutorial-kicker">Quest Arena Guide</div>
        <h1>Learn How To <span>Play</span></h1>
        <p>
          Start your Quest Arena journey here. Learn how to explore lessons, answer quiz battles,
          earn points, unlock titles, and track your progress inside your student dashboard.
        </p>

        <div class="tutorial-actions">
          <a href="login.php" class="tutorial-primary-btn">Start Playing</a>
          <a href="game.php" class="tutorial-secondary-btn">View Game</a>
        </div>
      </div>

      <div class="tutorial-hero-steps">
        <div class="tutorial-step-pill">
          <strong>01</strong>
          <div>
            <span>Create or login to your account</span>
            <p>Access your student dashboard and keep your progress saved.</p>
          </div>
        </div>

        <div class="tutorial-step-pill">
          <strong>02</strong>
          <div>
            <span>Explore computer hardware lessons</span>
            <p>Study topics like CPU, RAM, storage, GPU, motherboard, and more.</p>
          </div>
        </div>

        <div class="tutorial-step-pill">
          <strong>03</strong>
          <div>
            <span>Answer quizzes and earn rewards</span>
            <p>Correct answers help you progress, gain points, and unlock titles.</p>
          </div>
        </div>
      </div>
    </section>

    <section class="tutorial-grid">
      <article class="tutorial-card">
        <div class="tutorial-card-icon">🎮</div>
        <h2>Battle System</h2>
        <p>Answer questions correctly to defeat enemies and move forward through each challenge.</p>
      </article>

      <article class="tutorial-card">
        <div class="tutorial-card-icon">🏆</div>
        <h2>Ranks & Titles</h2>
        <p>Earn achievements as you play. Your progress helps unlock new titles and rewards.</p>
      </article>

      <article class="tutorial-card">
        <div class="tutorial-card-icon">📚</div>
        <h2>Explore Lessons</h2>
        <p>Use the Explore page to review computer parts and prepare before taking quizzes.</p>
      </article>
    </section>
  </main>

  <?php include 'footer.php'; ?>

</body>
</html>
