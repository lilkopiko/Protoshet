<?php
session_start();

if (!isset($_SESSION["user_id"])) {
  header("Location: ../login.php");
  exit;
}

$pageTitle = "Student Dashboard | Quest Arena";
$activePage = "home";

$studentName = isset($_SESSION["user_name"]) ? $_SESSION["user_name"] : "Student";
$playerLevel = 1;
$currentTitle = "Rookie";
$currentRank = "Beginner";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title><?php echo $pageTitle; ?></title>

  <script>
    if (localStorage.getItem("questArenaSidebarCollapsed") === "true") {
      document.documentElement.classList.add("sidebar-precollapsed");
    }
  </script>

  <link rel="stylesheet" href="student-style.css?v=1300" />
</head>
<body>

  <?php include 'snavbar.php'; ?>

  <div class="student-layout">

    <?php include 'ssidebar.php'; ?>

    <main class="student-home dashboard-page">

      <section class="student-hero dashboard-hero">
        <div class="student-hero-content">
          <div class="student-label">Student Dashboard</div>

          <h1>Welcome<br>back, <span><?php echo htmlspecialchars($studentName); ?>!</span></h1>

          <p>
            Continue your Quest Arena journey. Play quiz battles, defeat enemies,
            collect points, and unlock new titles as you improve your computer literacy skills.
          </p>

          <div class="student-actions">
            <a href="../game/start.php" class="student-primary-btn">Start Playing</a>
            <a href="../logout.php" class="student-outline-btn">Logout</a>
          </div>
        </div>

        <div class="dashboard-side-panel">
          <div class="dashboard-rank-card">
            <div>
              <p>Level</p>
              <strong><?php echo $playerLevel; ?></strong>
            </div>
            <div>
              <p>Title</p>
              <strong><?php echo htmlspecialchars($currentTitle); ?></strong>
            </div>
            <div>
              <p>Rank</p>
              <strong><?php echo htmlspecialchars($currentRank); ?></strong>
            </div>
          </div>

          <img src="../assets/QALogo.png" alt="Quest Arena Logo" class="dashboard-quest-logo" />
        </div>
      </section>

      <section class="daily-quest-panel">
        <div class="daily-quest-header">
          <div>
            <span>Daily Practice</span>
            <h2>Quest Tasks</h2>
          </div>
          <div class="daily-quest-status">
            <strong id="questProgressText">0/3 Complete</strong>
            <small>Resets in <span id="questResetTimer">--:--:--</span></small>
          </div>
        </div>

        <div class="daily-quest-list">
          <div class="daily-quest-item" data-quest="hardware" data-answer="cpu">
            <div class="quest-xp">XP<br><strong>10</strong></div>
            <div class="quest-info">
              <h3>Answer one hardware question</h3>
              <div class="quest-progress"><span></span></div>
              <small>0/1</small>
            </div>
            <button type="button" class="quest-go-btn">Go to</button>
            <div class="quest-check">✓</div>
          </div>

          <div class="daily-quest-item" data-quest="storage" data-answer="ssd">
            <div class="quest-xp">XP<br><strong>15</strong></div>
            <div class="quest-info">
              <h3>Complete one storage question</h3>
              <div class="quest-progress"><span></span></div>
              <small>0/1</small>
            </div>
            <button type="button" class="quest-go-btn">Go to</button>
            <div class="quest-check">✓</div>
          </div>

          <div class="daily-quest-item" data-quest="memory" data-answer="ram">
            <div class="quest-xp">XP<br><strong>20</strong></div>
            <div class="quest-info">
              <h3>Complete one memory question</h3>
              <div class="quest-progress"><span></span></div>
              <small>0/1</small>
            </div>
            <button type="button" class="quest-go-btn">Go to</button>
            <div class="quest-check">✓</div>
          </div>
        </div>
      </section>

    </main>

  </div>

  <div class="quest-modal" id="questModal" aria-hidden="true">
    <div class="quest-modal-card">
      <button type="button" class="quest-modal-close" id="questModalClose">×</button>

      <div class="student-label">Quest Question</div>
      <h2 id="questModalTitle">Answer the question</h2>
      <p id="questModalQuestion"></p>

      <div class="quest-answer-grid" id="questAnswerGrid"></div>
      <p class="quest-feedback" id="questFeedback"></p>
    </div>
  </div>


  <script src="sidebar-toggle.js?v=8"></script>
  <script>
    const questData = {
      hardware: {
        title: "Hardware Quest",
        question: "Which computer part is known as the brain of the computer?",
        answers: ["CPU", "Monitor", "Keyboard", "Speaker"],
        correct: "cpu"
      },
      storage: {
        title: "Storage Quest",
        question: "Which storage device is usually faster than a traditional hard drive?",
        answers: ["SSD", "Printer", "Mouse", "Webcam"],
        correct: "ssd"
      },
      memory: {
        title: "Memory Quest",
        question: "Which component temporarily stores data while programs are running?",
        answers: ["RAM", "Power Supply", "Case", "Monitor"],
        correct: "ram"
      }
    };

    const completedKey = "questArenaDailyQuests";
    const resetDateKey = "questArenaDailyQuestDate";
    const modal = document.getElementById("questModal");
    const modalClose = document.getElementById("questModalClose");
    const modalTitle = document.getElementById("questModalTitle");
    const modalQuestion = document.getElementById("questModalQuestion");
    const answerGrid = document.getElementById("questAnswerGrid");
    const feedback = document.getElementById("questFeedback");
    const progressText = document.getElementById("questProgressText");
    const resetTimer = document.getElementById("questResetTimer");
    let activeQuest = null;

    function getTodayKey() {
      const now = new Date();
      return now.getFullYear() + "-" + String(now.getMonth() + 1).padStart(2, "0") + "-" + String(now.getDate()).padStart(2, "0");
    }

    function resetQuestsIfNeeded() {
      const today = getTodayKey();
      const savedDate = localStorage.getItem(resetDateKey);

      if (savedDate !== today) {
        localStorage.setItem(resetDateKey, today);
        localStorage.setItem(completedKey, JSON.stringify([]));
      }
    }

    function getCompletedQuests() {
      resetQuestsIfNeeded();

      try {
        return JSON.parse(localStorage.getItem(completedKey)) || [];
      } catch (error) {
        return [];
      }
    }

    function saveCompletedQuests(completed) {
      localStorage.setItem(resetDateKey, getTodayKey());
      localStorage.setItem(completedKey, JSON.stringify(completed));
    }

    function updateResetTimer() {
      if (!resetTimer) {
        return;
      }

      const now = new Date();
      const tomorrow = new Date(now);
      tomorrow.setHours(24, 0, 0, 0);

      const remaining = tomorrow - now;
      const hours = String(Math.floor(remaining / 3600000)).padStart(2, "0");
      const minutes = String(Math.floor((remaining % 3600000) / 60000)).padStart(2, "0");
      const seconds = String(Math.floor((remaining % 60000) / 1000)).padStart(2, "0");

      resetTimer.textContent = hours + ":" + minutes + ":" + seconds;

      if (remaining <= 1000) {
        resetQuestsIfNeeded();
        refreshQuestState();
      }
    }

    function refreshQuestState() {
      const completed = getCompletedQuests();
      const questItems = document.querySelectorAll(".daily-quest-item");

      questItems.forEach(function (item) {
        const questId = item.dataset.quest;
        const isDone = completed.includes(questId);
        const progress = item.querySelector(".quest-progress span");
        const small = item.querySelector("small");
        const button = item.querySelector(".quest-go-btn");

        item.classList.toggle("completed", isDone);
        progress.style.width = isDone ? "100%" : "0%";
        small.textContent = isDone ? "1/1" : "0/1";
        button.textContent = isDone ? "Done" : "Go to";
      });

      progressText.textContent = completed.length + "/" + questItems.length + " Complete";
    }

    function openQuest(questId) {
      const quest = questData[questId];
      activeQuest = questId;

      modalTitle.textContent = quest.title;
      modalQuestion.textContent = quest.question;
      feedback.textContent = "";
      answerGrid.innerHTML = "";

      quest.answers.forEach(function (answer) {
        const button = document.createElement("button");
        button.type = "button";
        button.textContent = answer;
        button.addEventListener("click", function () {
          checkAnswer(answer.toLowerCase());
        });
        answerGrid.appendChild(button);
      });

      modal.classList.add("show");
      modal.setAttribute("aria-hidden", "false");
      document.body.classList.add("modal-open");
    }

    function closeQuest() {
      modal.classList.remove("show");
      modal.setAttribute("aria-hidden", "true");
      document.body.classList.remove("modal-open");
    }

    function checkAnswer(answer) {
      const quest = questData[activeQuest];

      if (answer === quest.correct) {
        const completed = getCompletedQuests();

        if (!completed.includes(activeQuest)) {
          completed.push(activeQuest);
          saveCompletedQuests(completed);
        }

        feedback.textContent = "Correct! Quest completed.";
        feedback.className = "quest-feedback success";
        refreshQuestState();

        setTimeout(closeQuest, 700);
      } else {
        feedback.textContent = "Try again.";
        feedback.className = "quest-feedback error";
      }
    }

    document.querySelectorAll(".quest-go-btn").forEach(function (button) {
      button.addEventListener("click", function () {
        const item = button.closest(".daily-quest-item");
        if (!item.classList.contains("completed")) {
          openQuest(item.dataset.quest);
        }
      });
    });

    modalClose.addEventListener("click", closeQuest);
    modal.addEventListener("click", function (event) {
      if (event.target === modal) {
        closeQuest();
      }
    });

    resetQuestsIfNeeded();
    refreshQuestState();
    updateResetTimer();
    setInterval(updateResetTimer, 1000);
  </script>

</body>
</html>
