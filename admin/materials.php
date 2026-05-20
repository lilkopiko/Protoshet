<?php
$pageTitle = "Materials | Quest Arena Admin";
$activePage = "materials";

$materials = [
  ["name" => "Hardware", "difficulty" => "Medium", "description" => "View", "finished" => "100"],
  ["name" => "The Computer", "difficulty" => "Easy", "description" => "View", "finished" => "20"],
  ["name" => "The History", "difficulty" => "Hard", "description" => "View", "finished" => "20"],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo $pageTitle; ?></title>
  <link rel="stylesheet" href="astyle.css?v=5" />
</head>
<body>
  <?php include 'asidebar.php'; ?>

  <main class="admin-main">
    <header class="admin-topbar">
      <div>
        <p>Materials Library</p>
        <h1>Materials</h1>
      </div>
      <button class="topbar-button" id="openMaterialModal">Add Material</button>
    </header>

    <section class="admin-content-grid">
      <div class="admin-panel wide-panel">
        <div class="admin-panel-header">
          <h2>Materials Overview</h2>
        </div>


        <div class="admin-table">
          <div class="admin-table-row material-row head">
            <span>Category</span>
            <span>Difficulty</span>
            <span>Descriptions</span>
            <span>Finished</span>
            <span>Action</span>
          </div>

          <?php foreach ($materials as $material) { ?>
            <div class="admin-table-row material-row">
              <span><?php echo htmlspecialchars($material["name"]); ?></span>
              <span><?php echo htmlspecialchars($material["difficulty"]); ?></span>
              <span><?php echo htmlspecialchars($material["description"]); ?></span>
              <span><?php echo htmlspecialchars($material["finished"]); ?></span>
              <span>
                <button class="icon-btn edit-btn openMaterialModalRow" type="button" title="Edit">✏️</button>
                <button class="icon-btn delete-btn" type="button" title="Delete">🗑️</button>
              </span>
            </div>
          <?php } ?>
        </div>
      </div>
    </section>
  </main>

  <div class="modal-overlay" id="materialModal">
    <div class="modal-card">
      <button class="modal-close" id="closeMaterialModal">×</button>
      <div class="modal-header">
        <p>Learning Materials</p>
        <h2>Add New Material</h2>
      </div>

      <form class="modal-form" action="#" method="post">
        <div class="modal-row">
          <div class="modal-field">
            <label for="materialName">Name:</label>
            <input id="materialName" type="text" placeholder="Enter material name" />
          </div>
          <div class="modal-field">
            <label for="materialPicture">Picture:</label>
            <input id="materialPicture" type="text" placeholder="Enter image URL or path" />
          </div>
        </div>

        <div class="modal-row small">
          <div class="modal-field">
            <label>Difficulty:</label>
            <div class="difficulty-box">
              <button type="button" class="difficulty-pill active">Easy</button>
              <button type="button" class="difficulty-pill">Medium</button>
              <button type="button" class="difficulty-pill">Hard</button>
            </div>
          </div>
          <div class="modal-field">
            <label for="materialCategory">Category:</label>
            <input id="materialCategory" type="text" placeholder="Category name" />
          </div>
        </div>

        <div class="modal-field">
          <label for="materialDescription">Descriptions</label>
          <textarea id="materialDescription" placeholder="Write the learning material description..."></textarea>
        </div>

        <div class="modal-row">
          <div class="modal-field">
            <label for="materialAddCategory">Add Category:</label>
            <input id="materialAddCategory" type="text" placeholder="New category name" />
          </div>
          <div class="modal-actions">
            <button type="button" class="topbar-button">Save Material</button>
            <button type="button" class="modal-secondary" id="closeMaterialModalFooter">Cancel</button>
          </div>
        </div>
      </form>
    </div>
  </div>

  <script>
    const openModalButtons = document.querySelectorAll('#openMaterialModal, .openMaterialModalRow');
    const modal = document.getElementById('materialModal');
    const closeModalButtons = document.querySelectorAll('#closeMaterialModal, #closeMaterialModalFooter');
    const difficultyButtons = document.querySelectorAll('.difficulty-pill');
    const deleteButtons = document.querySelectorAll('.delete-btn');

    openModalButtons.forEach(button => {
      button.addEventListener('click', () => modal.classList.add('active'));
    });

    closeModalButtons.forEach(button => {
      button.addEventListener('click', () => modal.classList.remove('active'));
    });

    modal.addEventListener('click', event => {
      if (event.target === modal) modal.classList.remove('active');
    });

    difficultyButtons.forEach(button => {
      button.addEventListener('click', () => {
        difficultyButtons.forEach(item => item.classList.remove('active'));
        button.classList.add('active');
      });
    });

    deleteButtons.forEach(button => {
      button.addEventListener('click', (e) => {
        e.preventDefault();
        if (confirm('Are you sure you want to delete this material?')) {
          button.closest('.admin-table-row').remove();
        }
      });
    });
  </script>

  <?php include '../Student/ai-widget.php'; ?>
  <script src="../Student/sidebar-toggle.js?v=8"></script>
</body>
</html>