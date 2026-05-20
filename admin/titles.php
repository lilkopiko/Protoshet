<?php
$pageTitle = "Titles | Quest Arena Admin";
$activePage = "titles";

$titles = [
  ["title" => "Beginner", "holder" => "All new students", "score" => 10, "status" => "Unlocked"],
  ["title" => "Rookie", "holder" => "Students with basic progress", "score" => 50, "status" => "Unlocked"],
  ["title" => "Skilled", "holder" => "Active quiz players", "score" => 100, "status" => "Unlocked"],
  ["title" => "Competitive", "holder" => "Top performing students", "score" => 500, "status" => "Unlocked"],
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
      grid-template-columns: 1.15fr 0.85fr;
      align-items: start;
    }

    .titles-preview-panel {
      display: grid;
      gap: 24px;
    }

    .title-preview-card {
      min-height: 220px;
      padding: 28px;
      align-items: center;
    }

    .title-preview-card strong {
      min-width: 100px;
      height: 44px;
      align-items: center;
      justify-content: center;
      display: inline-flex;
    }

    .title-tips {
      display: grid;
      gap: 16px;
      margin-top: 18px;
    }

    .title-tip {
      display: flex;
      align-items: flex-start;
      gap: 12px;
      padding: 18px 20px;
      border-radius: 24px;
      background: rgba(255, 255, 255, 0.04);
      border: 1px solid rgba(143, 232, 255, 0.12);
    }

    .title-tip-marker {
      width: 12px;
      height: 12px;
      border-radius: 50%;
      margin-top: 6px;
      flex-shrink: 0;
    }

    .title-tip strong {
      color: #ffffff;
      display: block;
      margin-bottom: 6px;
      font-size: 14px;
    }

    .title-tip p {
      margin: 0;
      color: rgba(255, 255, 255, 0.72);
      line-height: 1.65;
      font-size: 13px;
    }

    .title-tip.success .title-tip-marker {
      background: #13b89a;
      box-shadow: 0 0 10px rgba(19, 184, 154, 0.2);
    }

    .title-tip.warning .title-tip-marker {
      background: #f5b700;
      box-shadow: 0 0 10px rgba(245, 183, 0, 0.2);
    }
  </style>
</head>
<body>

  <?php include 'asidebar.php'; ?>

  <main class="admin-main">

    <header class="admin-topbar">
      <div>
        <p>Title Management</p>
        <h1>Titles</h1>
      </div>

      <a href="#" class="topbar-button">Add Title</a>
    </header>

    <section class="admin-content-grid">

      <div class="admin-panel titles-form-panel">
        <div class="admin-panel-header">
          <p>Create</p>
          <h2>New Title</h2>
        </div>

        <form class="admin-form title-form">
          <label>Title Name</label>
          <input type="text" placeholder="Example: Challenger" />

          <label>Required Score</label>
          <input type="number" placeholder="Example: 250" />

          <label>Description / Requirement</label>
          <textarea placeholder="Example: Reach 250 points to unlock this title."></textarea>

          <button type="button">Save Title</button>
        </form>
      </div>

      <div class="admin-panel titles-preview-panel">
        <div class="admin-panel-header">
          <p>Preview</p>
          <h2>Title Card</h2>
        </div>

        <div class="title-preview-card">
          <div>
            <span class="title-medal">🏅</span>
            <h3>Challenger</h3>
            <p>Unlock this title by reaching the required score.</p>
          </div>

          <strong>250 pts</strong>
        </div>

        <div class="admin-status-list title-tips">
          
          </div>
        </div>
      </div>

      <div class="admin-panel wide-panel">
        <div class="admin-panel-header row-header">
          <div>
            <p>Title List</p>
            <h2>Available Titles</h2>
          </div>

          <input type="text" class="admin-search" placeholder="Search title..." />
        </div>

        <div class="admin-table">
          <div class="admin-table-row title-row head">
            <span>Title</span>
            <span>Holder / Requirement</span>
            <span>Score</span>
            <span>Status</span>
            <span>Action</span>
          </div>

          <?php foreach ($titles as $item) { ?>
            <div class="admin-table-row title-row">
              <span><?php echo htmlspecialchars($item["title"]); ?></span>
              <span><?php echo htmlspecialchars($item["holder"]); ?></span>
              <span><?php echo htmlspecialchars($item["score"]); ?></span>
              <span class="status-text success"><?php echo htmlspecialchars($item["status"]); ?></span>
              <span>
                <a href="#" class="mini-btn">Edit</a>
              </span>
            </div>
          <?php } ?>
        </div>
      </div>

    </section>

  </main>

</body>
</html>