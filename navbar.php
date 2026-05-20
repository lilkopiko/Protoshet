<header class="site-header">
  <a href="index.php" class="brand-logo">
    <img src="assets/QA.png" alt="Quest Arena QA Logo" />
  </a>

  <nav class="navbar">
    <div class="nav-left">
      <a href="index.php" class="<?php echo $activePage === 'home' ? 'active' : ''; ?>">
        Home
      </a>

      <a href="contact.php" class="<?php echo $activePage === 'contact' ? 'active' : ''; ?>">
        Contact
      </a>

      <a href="game.php" class="<?php echo $activePage === 'game' ? 'active' : ''; ?>">
        The Game
      </a>

      <a href="tutorial.php" class="tutorial-nav-link <?php echo $activePage === 'tutorial' ? 'active' : ''; ?>">
        Tutorial
      </a>
    </div>

    <div class="nav-right">
      <?php if (isset($_SESSION["user_id"])) { ?>
        <a href="logout.php">
          Logout
        </a>
      <?php } else { ?>
        <a href="login.php" class="<?php echo $activePage === 'login' ? 'active' : ''; ?>">
          Login
        </a>

        <a href="signup.php" class="<?php echo $activePage === 'signup' ? 'active' : ''; ?>">
          Signup
        </a>
      <?php } ?>
    </div>
  </nav>
</header>