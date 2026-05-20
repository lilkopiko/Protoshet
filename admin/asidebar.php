<aside class="admin-sidebar">
  <a href="addashboard.php" class="admin-brand">
    <img src="../assets/QA.png" alt="Quest Arena Logo" />
    <span>Quest Arena</span>
  </a>

  <nav class="admin-menu">
    <a href="addashboard.php" class="<?php echo $activePage === 'dashboard' ? 'active' : ''; ?>">
      <span>▣</span>
      Dashboard
    </a>

    <a href="students.php" class="<?php echo $activePage === 'students' ? 'active' : ''; ?>">
      <span>👥</span>
      Students
    </a>

    <a href="quizzes.php" class="<?php echo $activePage === 'quizzes' ? 'active' : ''; ?>">
      <span>🧠</span>
      Quizzes
    </a>

     <a href="materials.php" class="<?php echo $activePage === 'materials' ? 'active' : ''; ?>">
      <span>📚</span>
      Materials
    </a>

    <a href="questions.php" class="<?php echo $activePage === 'questions' ? 'active' : ''; ?>">
      <span>❔</span>
      Questions
    </a>

    <a href="titles.php" class="<?php echo $activePage === 'titles' ? 'active' : ''; ?>">
      <span>🏅</span>
      Titles
    </a>

    <a href="logs.php" class="<?php echo $activePage === 'logs' ? 'active' : ''; ?>">
      <span>📜</span>
      Logs
    </a>

        <a href="amanage.php" class="<?php echo $activePage === 'manage_admin' ? 'active' : ''; ?>">
      <span>🔐</span>
      Manage Admin
    </a>

    <a href="settings.php" class="<?php echo $activePage === 'settings' ? 'active' : ''; ?>">
      <span>⚙</span>
      Settings
    </a>

       <a href="alogout.php" class="<?php echo $activePage === 'alogout' ? 'active' : ''; ?>">
      <span></span>
      Logout
    </a>
  </nav>
</aside>