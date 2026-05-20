<?php
session_start();

if (!isset($_SESSION["user_id"])) {
  header("Location: ../login.php");
  exit;
}

$pageTitle = "History | Quest Arena";
$activePage = "history";

$historyItems = [
  [
    "result" => "Win",
    "category" => "MotherBoard",
    "level" => "Hard",
    "score" => "15/15",
    "time" => "01:24",
    "date" => "May 18 2025",
    "questions" => [
      ["question" => "What component connects the CPU, RAM, storage, and expansion cards?", "answer" => "Motherboard", "correct" => "Motherboard", "isCorrect" => true],
      ["question" => "Which motherboard slot is commonly used for a graphics card?", "answer" => "PCIe x16", "correct" => "PCIe x16", "isCorrect" => true],
      ["question" => "What does BIOS/UEFI help do?", "answer" => "Start and configure hardware", "correct" => "Start and configure hardware", "isCorrect" => true]
    ]
  ],
  [
    "result" => "Lose",
    "category" => "The Computer",
    "level" => "Medium",
    "score" => "6/15",
    "time" => "02:00",
    "date" => "May 20 2025",
    "questions" => [
      ["question" => "What does CPU stand for?", "answer" => "Central Processing Unit", "correct" => "Central Processing Unit", "isCorrect" => true],
      ["question" => "Which device is used to display visual output?", "answer" => "Keyboard", "correct" => "Monitor", "isCorrect" => false],
      ["question" => "What type of memory is temporary while the computer is running?", "answer" => "Hard Drive", "correct" => "RAM", "isCorrect" => false]
    ]
  ],
  [
    "result" => "Lose",
    "category" => "The History",
    "level" => "Medium",
    "score" => "Abandoned",
    "time" => "00:30",
    "date" => "May 10 2025",
    "questions" => [
      ["question" => "Who is known as the father of the computer?", "answer" => "No answer", "correct" => "Charles Babbage", "isCorrect" => false],
      ["question" => "Which machine is considered an early mechanical calculator?", "answer" => "No answer", "correct" => "Pascaline", "isCorrect" => false],
      ["question" => "What generation used vacuum tubes?", "answer" => "No answer", "correct" => "First generation", "isCorrect" => false]
    ]
  ],
  [
    "result" => "Win",
    "category" => "Hardwares",
    "level" => "Easy",
    "score" => "5/5",
    "time" => "00:30",
    "date" => "May 5 2025",
    "questions" => [
      ["question" => "Which hardware is used for typing?", "answer" => "Keyboard", "correct" => "Keyboard", "isCorrect" => true],
      ["question" => "Which hardware is used to point and click?", "answer" => "Mouse", "correct" => "Mouse", "isCorrect" => true],
      ["question" => "Which hardware stores files permanently?", "answer" => "Storage Drive", "correct" => "Storage Drive", "isCorrect" => true]
    ]
  ],
];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title><?php echo $pageTitle; ?></title>

  <link rel="stylesheet" href="student-style.css?v=601" />
  <script>
    if (localStorage.getItem("questArenaSidebarCollapsed") === "true") {
      document.documentElement.classList.add("sidebar-precollapsed");
    }
  </script>
</head>
<body>

  <?php include 'snavbar.php'; ?>

  <div class="student-layout">

    <?php include 'ssidebar.php'; ?>

    <main class="student-home">

      <section class="student-inner-card">

        <div class="inner-card-header history-card-header">
          <div>
            <p class="student-label">History</p>
            <h1>Game History</h1>
            <span>View your recent game results and quiz answers.</span>
          </div>
        </div>

        <div class="history-search-box"></div>

        <div class="history-content-box">
          <div class="history-table">

            <div class="history-row history-head">
              <span>Results</span>
              <span>Category</span>
              <span>Levels</span>
              <span>Scores</span>
              <span>Time</span>
              <span>Date</span>
              <span>View</span>
            </div>

            <?php foreach ($historyItems as $index => $item) { ?>
              <div class="history-row">
                <span class="<?php echo $item["result"] === "Win" ? "result-win" : "result-lose"; ?>">
                  <?php echo htmlspecialchars($item["result"]); ?>
                </span>

                <span><?php echo htmlspecialchars($item["category"]); ?></span>
                <span><?php echo htmlspecialchars($item["level"]); ?></span>
                <span><?php echo htmlspecialchars($item["score"]); ?></span>
                <span><?php echo htmlspecialchars($item["time"]); ?></span>
                <span><?php echo htmlspecialchars($item["date"]); ?></span>

                <span>
                  <button class="history-view-btn" type="button" data-history-index="<?php echo $index; ?>">View</button>
                </span>
              </div>
            <?php } ?>

          </div>
        </div>

        <div class="history-pagination">
          <button type="button">◀</button>
          <span>1</span>
          <button type="button">▶</button>
        </div>

      </section>

    </main>

  </div>

  <div class="quiz-result-modal-overlay" id="quizResultModal" aria-hidden="true">
    <div class="quiz-result-modal" role="dialog" aria-modal="true" aria-labelledby="quizResultTitle">
      <button class="quiz-result-close" type="button" id="quizResultClose" aria-label="Close quiz result">&times;</button>

      <div class="quiz-result-header">
        <p class="student-label">Quiz Result</p>
        <h2 id="quizResultTitle">Result Summary</h2>
        <span id="quizResultSubtitle">Category • Level • Date</span>
      </div>

      <div class="quiz-score-card">
        <div>
          <span>Total Score</span>
          <strong id="quizResultScore">0/0</strong>
        </div>
        <div>
          <span>Status</span>
          <strong id="quizResultStatus">Completed</strong>
        </div>
        <div>
          <span>Time</span>
          <strong id="quizResultTime">00:00</strong>
        </div>
      </div>

      <div class="quiz-form-review" id="quizFormReview"></div>
    </div>
  </div>

  <script>
    const historyItems = <?php echo json_encode($historyItems, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;

    const quizResultModal = document.getElementById("quizResultModal");
    const quizResultClose = document.getElementById("quizResultClose");
    const quizResultTitle = document.getElementById("quizResultTitle");
    const quizResultSubtitle = document.getElementById("quizResultSubtitle");
    const quizResultScore = document.getElementById("quizResultScore");
    const quizResultStatus = document.getElementById("quizResultStatus");
    const quizResultTime = document.getElementById("quizResultTime");
    const quizFormReview = document.getElementById("quizFormReview");

    document.querySelectorAll(".history-view-btn").forEach(function (button) {
      button.addEventListener("click", function () {
        const item = historyItems[button.dataset.historyIndex];
        openQuizResult(item);
      });
    });

    function openQuizResult(item) {
      quizResultTitle.textContent = item.category + " Result";
      quizResultSubtitle.textContent = item.category + " • " + item.level + " • " + item.date;
      quizResultScore.textContent = item.score;
      quizResultStatus.textContent = item.result === "Win" ? "Passed" : "Needs Practice";
      quizResultTime.textContent = item.time;

      quizFormReview.innerHTML = "";

      item.questions.forEach(function (questionItem, index) {
        const questionCard = document.createElement("div");
        questionCard.className = "quiz-question-card " + (questionItem.isCorrect ? "correct" : "wrong");

        const questionTitle = document.createElement("div");
        questionTitle.className = "quiz-question-title";
        questionTitle.innerHTML = "<span>Question " + (index + 1) + "</span><strong>" + escapeHtml(questionItem.question) + "</strong>";

        const userAnswer = document.createElement("div");
        userAnswer.className = "quiz-answer-row";
        userAnswer.innerHTML = "<span>Your answer</span><strong>" + escapeHtml(questionItem.answer) + "</strong>";

        const correctAnswer = document.createElement("div");
        correctAnswer.className = "quiz-answer-row";
        correctAnswer.innerHTML = "<span>Correct answer</span><strong>" + escapeHtml(questionItem.correct) + "</strong>";

        const mark = document.createElement("div");
        mark.className = "quiz-answer-mark";
        mark.textContent = questionItem.isCorrect ? "✓ Correct" : "✕ Incorrect";

        questionCard.appendChild(questionTitle);
        questionCard.appendChild(userAnswer);

        if (!questionItem.isCorrect) {
          questionCard.appendChild(correctAnswer);
        }

        questionCard.appendChild(mark);
        quizFormReview.appendChild(questionCard);
      });

      quizResultModal.classList.add("show");
      quizResultModal.setAttribute("aria-hidden", "false");
    }

    function closeQuizResult() {
      quizResultModal.classList.remove("show");
      quizResultModal.setAttribute("aria-hidden", "true");
    }

    function escapeHtml(value) {
      return String(value)
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/\"/g, "&quot;")
        .replace(/'/g, "&#039;");
    }

    quizResultClose.addEventListener("click", closeQuizResult);

    quizResultModal.addEventListener("click", function (event) {
      if (event.target === quizResultModal) {
        closeQuizResult();
      }
    });

    document.addEventListener("keydown", function (event) {
      if (event.key === "Escape" && quizResultModal.classList.contains("show")) {
        closeQuizResult();
      }
    });
  </script>

  <script src="sidebar-toggle.js?v=1"></script>

</body>
</html>
