<?php
$pageTitle = "Quizzes | Quest Arena Admin";
$activePage = "quizzes";

$quizzes = [
  ["title" => "Computer Basics", "items" => 10, "status" => "Active"],
  ["title" => "Internet Safety", "items" => 15, "status" => "Draft"],
  ["title" => "MS Word Fundamentals", "items" => 20, "status" => "Active"],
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
        <p>Quiz Management</p>
        <h1>Quizzes</h1>
      </div>

      <a href="#createQuiz" class="topbar-button">Create Quiz</a>
    </header>

    <section class="admin-content-grid quizzes-page-grid">

      <div class="admin-panel wide-panel quiz-create-panel" id="createQuiz">
        <div class="admin-panel-header">
          <p>Create</p>
          <h2>New Quiz</h2>
        </div>

        <form class="admin-form quiz-form">
          <div class="quiz-form-grid">
            <div class="admin-form-field">
              <label for="quizTitle">Quiz Title</label>
              <input id="quizTitle" type="text" placeholder="Example: Computer Basics" />
            </div>

            <div class="admin-form-field">
              <label for="quizDifficulty">Difficulty</label>
              <select id="quizDifficulty">
                <option>Easy</option>
                <option>Medium</option>
                <option>Hard</option>
              </select>
            </div>

            <div class="admin-form-field quiz-full-field">
              <label for="quizDescription">Description</label>
              <textarea id="quizDescription" placeholder="Short quiz description..."></textarea>
            </div>

            <div class="admin-form-field quiz-full-field">
              <label for="quizAnswer">Correct Answer</label>
              <input id="quizAnswer" type="text" placeholder="Enter the correct answer" />
            </div>
          </div>

          <div class="admin-form-actions">
            <button type="button">Save Quiz</button>
          </div>
        </form>
      </div>

      <div class="admin-panel wide-panel">
        <div class="admin-panel-header">
          <p>Quiz List</p>
          <h2>Available Quizzes</h2>
        </div>

        <div class="admin-table">
          <div class="admin-table-row quiz-row head">
            <span>Quiz Title</span>
            <span>Items</span>
            <span>Status</span>
            <span>Action</span>
          </div>

          <?php foreach ($quizzes as $quiz) { ?>
            <div class="admin-table-row quiz-row">
              <span><?php echo htmlspecialchars($quiz["title"]); ?></span>
              <span><?php echo htmlspecialchars($quiz["items"]); ?></span>

              <span class="<?php echo $quiz["status"] === "Active" ? "status-text success" : "status-text pending"; ?>">
                <?php echo htmlspecialchars($quiz["status"]); ?>
              </span>

              <span>
                <a href="#" class="mini-btn">Edit</a>
              </span>
            </div>
          <?php } ?>
        </div>
      </div>

    </section>

  </main>

  <?php include '../Student/ai-widget.php'; ?>
  <script src="../Student/sidebar-toggle.js?v=8"></script>
</body>
</html>
