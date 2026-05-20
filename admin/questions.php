<?php
$pageTitle = "Questions | Quest Arena Admin";
$activePage = "questions";

$questions = [
  ["question" => "What does CPU stand for?", "category" => "Computer Basics", "difficulty" => "Easy"],
  ["question" => "Which key is used to refresh a page?", "category" => "Keyboard Skills", "difficulty" => "Easy"],
  ["question" => "What is phishing?", "category" => "Internet Safety", "difficulty" => "Medium"],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title><?php echo $pageTitle; ?></title>

  <link rel="stylesheet" href="astyle.css?v=30" />
</head>
<body>

  <?php include 'asidebar.php'; ?>


  <main class="admin-main">

    <header class="admin-topbar">
      <div>
        <p>Question Bank</p>
        <h1>Questions</h1>
      </div>

      <div class="topbar-actions">
        <button type="button" class="topbar-button">Add Question</button>
        <button type="button" class="topbar-button">Edit Question</button>
      </div>
    </header>

    <section class="admin-content-grid questions-page-grid">

      <div class="admin-panel">
        <div class="admin-panel-header">
          <p>Builder</p>
          <h2>Question Stages</h2>
        </div>

        <form class="question-builder-form">
          <div class="form-row-inline">
            <div class="form-group">
              <label for="levelName">Level Name:</label>
              <input id="levelName" type="text" placeholder="Enter level name" />
            </div>
            <button type="button" class="btn-apply">Apply</button>
          </div>

          <div class="form-row-inline">
            <div class="form-group">
              <label>Difficulty:</label>
              <div class="difficulty-pills">
                <button type="button" class="difficulty-pill active">Easy</button>
                <button type="button" class="difficulty-pill">Medium</button>
                <button type="button" class="difficulty-pill">Hard</button>
              </div>
            </div>
            <button type="button" class="btn-apply">Apply</button>
          </div>

          <div class="form-row-inline">
            <div class="form-group">
              <label for="stages">Stages:</label>
              <input id="stages" type="text" placeholder="Enter number of stages" />
            </div>
            <button type="button" class="btn-apply">Apply</button>
          </div>

          <div class="questions-section">
            <h3>Questions</h3>
            <div class="questions-buttons" id="stageButtonsContainer">
              <button type="button" class="question-number active">1</button>
              <button type="button" class="question-number">2</button>
              <button type="button" class="question-number">3</button>
              <button type="button" class="question-number">4</button>
              <button type="button" class="question-number">5</button>
            </div>

            <div class="questions-grid">
              <div class="input-card">
                <label>Questions</label>
                <input type="text" placeholder="Enter question" />
              </div>
              <div class="input-card">
                <label>Choices</label>
                <input type="text" placeholder="Enter choices" />
              </div>
              <div class="input-card">
                <label>Answer</label>
                <input type="text" placeholder="Correct answer" />
              </div>
            </div>
          </div>

          <div class="form-row-inline">
            <div class="form-group">
              <label for="questionCategory">Category:</label>
              <select id="questionCategory" class="category-select">
                <option value="">Select a level...</option>
                <option value="MotherBoard">MotherBoard</option>
                <option value="The Computer">The Computer</option>
                <option value="The History">The History</option>
                <option value="Hardwares">Hardwares</option>
              </select>
            </div>
            <button type="button" class="btn-save">Save</button>
          </div>
        </form>
      </div>

      <div class="admin-panel">
        <div class="admin-panel-header">
          <p>Levels</p>
          <h2>Overview</h2>
        </div>

        <div class="admin-table">
          <div class="admin-table-row question-row head">
            <span>Levels</span>
            <span>Difficulty</span>
            <span>Stages</span>
            <span>Failed</span>
          </div>

          <?php $levels = [
            ["level" => "MotherBoard", "difficulty" => "Hard", "stages" => "1-20", "failed" => "100"],
            ["level" => "The Computer", "difficulty" => "Medium", "stages" => "1-15", "failed" => "20"],
            ["level" => "The History", "difficulty" => "Medium", "stages" => "1-15", "failed" => "20"],
            ["level" => "Hardwares", "difficulty" => "Easy", "stages" => "1-10", "failed" => "5"],
          ]; ?>

          <?php foreach ($levels as $item) { ?>
            <div class="admin-table-row question-row">
              <span><?php echo htmlspecialchars($item["level"]); ?></span>
              <span><?php echo htmlspecialchars($item["difficulty"]); ?></span>
              <span><?php echo htmlspecialchars($item["stages"]); ?></span>
              <span><?php echo htmlspecialchars($item["failed"]); ?></span>
            </div>
          <?php } ?>
        </div>
      </div>

    </section>

  </main>

  <script>
    const difficultyPills = document.querySelectorAll('.difficulty-pill');
    const stageInput = document.getElementById('stages');
    const stageButtonsContainer = document.getElementById('stageButtonsContainer');

    const stageCount = {
      Easy: 5,
      Medium: 15,
      Hard: 20
    };

    function renderStageButtons(count) {
      stageButtonsContainer.innerHTML = '';
      for (let i = 1; i <= count; i += 1) {
        const button = document.createElement('button');
        button.type = 'button';
        button.className = 'question-number';
        button.textContent = i;
        button.addEventListener('click', () => {
          stageButtonsContainer.querySelectorAll('.question-number').forEach(item => item.classList.remove('active'));
          button.classList.add('active');
        });
        stageButtonsContainer.appendChild(button);
      }
      const firstButton = stageButtonsContainer.querySelector('.question-number');
      if (firstButton) {
        firstButton.classList.add('active');
      }
    }

    function setStageValue(label) {
      const value = stageCount[label] || 5;
      if (stageInput) {
        stageInput.value = value;
      }
      if (stageButtonsContainer) {
        renderStageButtons(value);
      }
    }

    difficultyPills.forEach(pill => {
      pill.addEventListener('click', () => {
        difficultyPills.forEach(item => item.classList.remove('active'));
        pill.classList.add('active');
        setStageValue(pill.textContent.trim());
      });
    });

    if (stageInput && stageButtonsContainer) {
      setStageValue('Easy');
    }
  </script>

  <?php include '../Student/ai-widget.php'; ?>
  <script src="../Student/sidebar-toggle.js?v=8"></script>
</body>
</html>


