<?php
session_start();
$pageTitle = "Quest Arena";
$activePage = "home";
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

  <main>
    <!-- LANDING / HERO LOGO SECTION -->
    <section class="hero">
      <div class="hero-content">
        <img src="assets/QALogo.png" alt="Quest Arena Main Logo" class="main-logo" />
      </div>
    </section>

    <!-- PLAY NOW BUTTON WITH LINE -->
    <section class="play-section">
      <div class="play-line"></div>

      <a href="login.php" class="play-btn">
        Play Now
      </a>
    </section>

    <!-- ABOUT / BODY SECTION -->
    <section class="about-section">
      <div class="about-text">
        <h2>What is Quest Arena?</h2>

        <p>
          Welcome to Quest Arena! Engage in exciting quiz battles to defeat enemies
          and progress through challenging levels. Answer questions correctly to earn
          points, climb the ranks, and unlock new titles. Perfect for quiz enthusiasts
          who crave competition and progression, Quest Arena offers a dynamic and fun
          way to test your knowledge and skills.
        </p>

        <p>
          Answer quiz questions to battle enemies, defeat them to progress through
          increasingly challenging levels. Track your progress, scores, and unlocked
          titles in a personalized player dashboard.
        </p>

        <p>
          Earn points, climb the ranks, and unlock new prestigious titles as you
          answer correctly and defeat enemies.
        </p>
      </div>

      <div class="about-image-wrap">
        <img src="assets/about.png" alt="Students playing Quest Arena" class="about-image" />
      </div>
    </section>
  </main>

  <?php include 'footer.php'; ?>

</body>
</html>