<?php
$pageTitle = "Admin Dashboard | Quest Arena";
$activePage = "dashboard";

$totalStudents = 120;
$totalQuizzes = 18;
$totalQuestions = 240;
$totalBattles = 568;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title><?php echo $pageTitle; ?></title>

  <link rel="stylesheet" href="astyle.css?v=6" />
</head>
<body>

  <?php include 'asidebar.php'; ?>

  <main class="admin-main">

    <header class="admin-topbar">
      <div>
        <p>Admin Control Panel</p>
        <h1>Dashboard</h1>
      </div>

      <div class="admin-profile">
        <img src="../assets/QA.png" alt="Admin Avatar" />
        <div>
          <strong>Admin</strong>
          <span>Administrator</span>
        </div>
      </div>
    </header>


    <section class="admin-stats-grid">
      <div class="admin-stat-card">
        <p>Total Users</p>
        <h3><?php echo $totalStudents; ?></h3>
        <span>Registered learners</span>
      </div>

      <div class="admin-stat-card">
        <p>Total Quizzes</p>
        <h3><?php echo $totalQuizzes; ?></h3>
        <span>Available activities</span>
      </div>

      <div class="admin-stat-card">
        <p>Questions</p>
        <h3><?php echo $totalQuestions; ?></h3>
        <span>Question bank items</span>
      </div>

      <div class="admin-stat-card">
        <p>Quiz Battles</p>
        <h3><?php echo $totalBattles; ?></h3>
        <span>Total attempts</span>
      </div>
    </section>

    <section class="admin-graph-section">
      <div class="admin-graph-card">
        <div class="graph-header">
          <div>
            <p>Users Analytics</p>
            <h2>Daily Active Users</h2>
            <span>Last 7 days</span>
          </div>

          <div class="graph-legend">
            <span><i class="legend-blue"></i> Active users</span>
            <span><i class="legend-green"></i> New signups</span>
          </div>
        </div>

        <div class="graph-canvas-wrap">
          <canvas id="studentsChart"></canvas>
        </div>
      </div>
    </section>

    <section class="admin-content-grid">

      <div class="admin-panel">
        <div class="admin-panel-header">
          <p>Quick Tools</p>
          <h2>Admin Actions</h2>
        </div>

        <div class="admin-action-list">
          <a href="students.php">
            <strong>Manage Students</strong>
            <span>View and organize student records</span>
          </a>

          <a href="quizzes.php">
            <strong>Create Quiz</strong>
            <span>Add quiz battles for users</span>
          </a>

          <a href="questions.php">
            <strong>Add Questions</strong>
            <span>Build the computer literacy question bank</span>
          </a>

          <a href="titles.php">
            <strong>Manage Titles</strong>
            <span>Create unlockable achievement titles</span>
          </a>

          <a href="logs.php">
            <strong>View Logs</strong>
            <span>Track login and logout activity</span>
          </a>
        </div>
      </div>

      <div class="admin-panel">
        

          <div>
            <span class="status-dot warning"></span>
            
          </div>
        </div>
      </div>

      <div class="admin-panel wide-panel">
        <div class="admin-panel-header">
          <p>Recent Activity</p>
          <h2>Admin Feed</h2>
        </div>

        <div class="admin-table">
          <div class="admin-table-row head">
            <span>Activity</span>
            <span>Status</span>
            <span>Time</span>
          </div>

          <div class="admin-table-row">
            <span>Admin dashboard created</span>
            <span class="status-text success">Ready</span>
            <span>Today</span>
          </div>

          <div class="admin-table-row">
            <span>Users dashboard connected</span>
            <span class="status-text success">Active</span>
            <span>Today</span>
          </div>

          <div class="admin-table-row">
            <span>Titles and logs pages added</span>
            <span class="status-text success">Active</span>
            <span>Today</span>
          </div>
        </div>
      </div>

    </section>

  </main>

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="admin-chart.js?v=3"></script>

</body>
</html>