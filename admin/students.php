<?php
$pageTitle = "Students | Quest Arena Admin";

$students = [
  ["name" => "Mark Wenzy", "email" => "markwenzy@gmail.com", "rank" => "Rookie", "points" => 0],
  ["name" => "Student One", "email" => "student1@example.com", "rank" => "Rookie", "points" => 0],
  ["name" => "Student Two", "email" => "student2@example.com", "rank" => "Challenger", "points" => 120],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title><?php echo $pageTitle; ?></title>

  <link rel="stylesheet" href="astyle.css?v=1" />
</head>
<body>

  <?php include 'asidebar.php'; ?>


  <main class="admin-main">

    <header class="admin-topbar">
      <div>
        <p>Users Management</p>
        <h1>Users</h1>
      </div>

    </header>


    <section class="admin-stats-grid three-grid">
      <div class="admin-stat-card">
        <p>Total Users</p>
        <h3><?php echo count($students); ?></h3>
        <span>Currently listed</span>
      </div>

      <div class="admin-stat-card">
        <p>Active Today</p>
        <h3>2</h3>
        <span>Sample activity</span>
      </div>

      <div class="admin-stat-card">
        <p>Top Rank</p>
        <h3>Challenger</h3>
        <span>Highest current title</span>
      </div>
    </section>

    <section class="admin-panel wide-panel">
      <div class="admin-panel-header row-header">
        <div>
          <p>Users List</p>
          <h2>Registered Users</h2>
        </div>

        <input type="text" class="admin-search" placeholder="Search student..." />
      </div>

      <div class="admin-table">
        <div class="admin-table-row student-row head">
          <span>Name</span>
          <span>Email</span>
          <span>Rank</span>
          <span>Points</span>
          <span>Action</span>
        </div>

        <?php foreach ($students as $student) { ?>
          <div class="admin-table-row student-row">
            <span><?php echo htmlspecialchars($student["name"]); ?></span>
            <span><?php echo htmlspecialchars($student["email"]); ?></span>
            <span class="status-text success"><?php echo htmlspecialchars($student["rank"]); ?></span>
            <span><?php echo htmlspecialchars($student["points"]); ?></span>
            <span>
              <a href="#" class="mini-btn">View</a>
            </span>
          </div>
        <?php } ?>
      </div>
    </section>

  </main>

</body>
</html>