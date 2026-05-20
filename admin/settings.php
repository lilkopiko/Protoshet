<?php
$pageTitle = "Settings | Quest Arena Admin";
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
        <p>Admin Configuration</p>
        <h1>Settings</h1>
      </div>

     
    </header>

    <section class="admin-content-grid">

      <div class="admin-panel">
        <div class="admin-panel-header">
          <p>General</p>
          <h2>Website Settings</h2>
        </div>

        <form class="admin-form">
          <label>Website Name</label>
          <input type="text" value="Quest Arena" />

          <label>School / Campus</label>
          <input type="text" value="Cebu Technological University Danao Campus" />

          <label>Footer Text</label>
          <textarea>BSIT Thesis Project</textarea>

          <button type="button">Save Settings</button>
        </form>
      </div>

      <div class="admin-panel">
        <div class="admin-panel-header">
          <p>Gameplay</p>
          <h2>Game Settings</h2>
        </div>

        <form class="admin-form">
          <label>Passing Score</label>
          <input type="number" value="75" />

          <label>Points Per Correct Answer</label>
          <input type="number" value="10" />

         

          <button type="button">Update Gameplay</button>
        </form>
      </div>

      <div class="admin-panel wide-panel">
       
          </div>
        </div>
      </div>

    </section>

  </main>

</body>
</html>