<?php
$pageTitle = "Activity Logs | Quest Arena Admin";
$activePage = "logs";

$logs = [
  ["user" => "Mark Wenzy", "role" => "Student", "activity" => "Logged in", "status" => "Success", "time" => "Today, 8:30 AM"],
  ["user" => "Mark Wenzy", "role" => "Student", "activity" => "Logged out", "status" => "Success", "time" => "Today, 9:15 AM"],
  ["user" => "Admin", "role" => "Administrator", "activity" => "Opened dashboard", "status" => "Success", "time" => "Today, 9:20 AM"],
  ["user" => "Student One", "role" => "Student", "activity" => "Logged in", "status" => "Success", "time" => "Yesterday, 3:45 PM"],
  ["user" => "Student Two", "role" => "Student", "activity" => "Failed login attempt", "status" => "Warning", "time" => "Yesterday, 4:02 PM"],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title><?php echo $pageTitle; ?></title>

  <link rel="stylesheet" href="astyle.css?v=6" />
  <style>
    .admin-content-grid {
      grid-template-columns: 1.3fr 0.95fr;
      align-items: start;
    }

    .log-guide {
      display: grid;
      gap: 16px;
      margin-top: 14px;
    }

    .log-note {
      padding: 20px;
      border-radius: 24px;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(143, 232, 255, 0.14);
    }

    .log-note strong {
      display: block;
      margin-bottom: 8px;
      color: #ffffff;
      font-size: 15px;
      letter-spacing: 0.3px;
    }

    .log-note p {
      margin: 0;
      color: rgba(255, 255, 255, 0.72);
      line-height: 1.6;
      font-size: 13px;
    }

    .log-note.success {
      border-color: rgba(46, 198, 139, 0.25);
    }

    .log-note.warning {
      border-color: rgba(255, 188, 72, 0.25);
    }

    .log-note.info {
      border-color: rgba(34, 149, 255, 0.25);
    }
  </style>
</head>
<body>

  <?php include 'asidebar.php'; ?>

  <main class="admin-main">

    <header class="admin-topbar">
      <div>
        <p>Activity Monitoring</p>
        <h1>Logs</h1>
      </div>

      <a href="#" class="topbar-button">Export Logs</a>
    </header>


    <section class="admin-stats-grid three-grid">
      <div class="admin-stat-card">
        <p>Successful Logins</p>
        <h3>24</h3>
        <span>Sample activity count</span>
      </div>

      <div class="admin-stat-card">
        <p>Logouts</p>
        <h3>18</h3>
        <span>Completed sessions</span>
      </div>

      <div class="admin-stat-card">
        <p>Failed Attempts</p>
        <h3>3</h3>
        <span>Needs review</span>
      </div>
    </section>

    <section class="admin-content-grid">

      <div class="admin-panel">
        <div class="admin-panel-header">
          <p>Filters</p>
          <h2>Search Activity</h2>
        </div>

        <form class="admin-form log-filter-form">
          <label>User Name</label>
          <input type="text" placeholder="Search by user..." />

          <label>Activity Type</label>
          <select>
            <option>All Activities</option>
            <option>Logged in</option>
            <option>Logged out</option>
            <option>Failed login attempt</option>
          </select>

          <label>Date</label>
          <input type="date" />

          <button type="button">Filter Logs</button>
        </form>
      </div>

      <div class="admin-panel">
        <div class="admin-panel-header">
          <p>Security Notes</p>
          <h2>Log Guide</h2>
        </div>

        <div class="log-guide">
         
        </div>
      </div>

      <div class="admin-panel wide-panel">
        <div class="admin-panel-header row-header">
          <div>
            <p>Activity List</p>
            <h2>Login / Logout History</h2>
          </div>

          <input type="text" class="admin-search" placeholder="Search logs..." />
        </div>

        <div class="admin-table">
          <div class="admin-table-row log-row head">
            <span>User</span>
            <span>Role</span>
            <span>Activity</span>
            <span>Status</span>
            <span>Time</span>
          </div>

          <?php foreach ($logs as $log) { ?>
            <div class="admin-table-row log-row">
              <span><?php echo htmlspecialchars($log["user"]); ?></span>
              <span><?php echo htmlspecialchars($log["role"]); ?></span>
              <span><?php echo htmlspecialchars($log["activity"]); ?></span>

              <span class="<?php echo $log["status"] === "Success" ? "status-text success" : "status-text pending"; ?>">
                <?php echo htmlspecialchars($log["status"]); ?>
              </span>

              <span><?php echo htmlspecialchars($log["time"]); ?></span>
            </div>
          <?php } ?>
        </div>
      </div>

    </section>

  </main>

</body>
</html>