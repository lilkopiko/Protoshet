<?php
$sidebarBase = isset($studentBase) ? $studentBase : "";
?>

<aside class="student-sidebar">
  <nav class="student-sidebar-menu">
    <a href="<?php echo $sidebarBase; ?>sdashboard.php" class="<?php echo $activePage === 'home' ? 'active' : ''; ?>">
      <span class="menu-icon">🏠</span>
      <span class="menu-text">Home</span>
    </a>

    <a href="<?php echo $sidebarBase; ?>stitles.php" class="<?php echo $activePage === 'title' ? 'active' : ''; ?>">
      <span class="menu-icon">🏅</span>
      <span class="menu-text">Title</span>
    </a>

    <a href="<?php echo $sidebarBase; ?>sexplore.php" class="<?php echo $activePage === 'explore' ? 'active' : ''; ?>">
      <span class="menu-icon">🗺️</span>
      <span class="menu-text">Explore</span>
    </a>

    <a href="<?php echo $sidebarBase; ?>shistory.php" class="<?php echo $activePage === 'history' ? 'active' : ''; ?>">
      <span class="menu-icon">📜</span>
      <span class="menu-text">History</span>
    </a>

    <a href="<?php echo $sidebarBase; ?>smail.php" class="<?php echo $activePage === 'mail' ? 'active' : ''; ?>">
      <span class="menu-icon">✉️</span>
      <span class="menu-text">Mail</span>
    </a>
  </nav>
</aside>
