<?php
session_start();

if (!isset($_SESSION["user_id"])) {
  header("Location: /prototype/login.php");
  exit;
}

$pageTitle = "Fight | Quest Arena";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title><?php echo $pageTitle; ?></title>

  <link rel="stylesheet" href="/prototype/game/fight-style.css?v=4" />
</head>
<body>



  <main class="fight-page">

    <section class="fight-card">

      <div class="battle-stage">

        <div class="fighter fighter-player">
          <div class="hp-box">
            <div class="hp-info">
              <strong>Player</strong>
              <span id="playerHpText">100%</span>
            </div>
            <div class="hp-bar">
              <div class="hp-fill" id="playerHpBar"></div>
            </div>
          </div>

          <div class="fighter-sprite">🤖</div>
        </div>

        <div class="battle-center">
          <strong id="timerText">8s</strong>
          <span>Countdown</span>
          <p id="battleMessage">Answer correctly to attack!</p>
        </div>

        <div class="fighter fighter-enemy">
          <div class="hp-box">
            <div class="hp-info">
              <strong>Enemy</strong>
              <span id="enemyHpText">100%</span>
            </div>
            <div class="hp-bar">
              <div class="hp-fill" id="enemyHpBar"></div>
            </div>
          </div>

          <div class="fighter-sprite">👾</div>
        </div>

      </div>

      <div class="question-panel">
        <p class="question-count" id="questionCount">Question 1</p>
        <h2 id="questionText">Loading question...</h2>

        <div class="answers-grid" id="answersGrid"></div>
      </div>

      <div class="game-result" id="gameResult">
        <h2 id="resultTitle">End of the Game</h2>
        <p id="resultMessage">Your result will appear here.</p>

        <div class="result-actions">
          <button type="button" id="playAgainBtn">Play Again</button>
          <a href="/prototype/game/start.php">Choose Level</a>
        </div>
      </div>

    </section>

  </main>

  <div class="answer-modal-overlay" id="answerModal">
    <div class="answer-modal">
      <div class="answer-modal-top">
        <span id="modalStatusBadge">Correct</span>
        <button type="button" id="modalCloseBtn" aria-label="Continue">×</button>
      </div>

      <div class="answer-modal-content">
        <div class="answer-item-image" id="modalItemImage">💻</div>

        <div class="answer-item-text">
          <h2 id="modalTitle">You are correct!</h2>
          <p class="modal-correct-answer" id="modalCorrectAnswer"></p>
          <p id="modalDescription"></p>
        </div>
      </div>

      <button type="button" class="modal-continue-btn" id="modalContinueBtn">
        Continue
      </button>
    </div>
  </div>

  <script src="/prototype/game/fight.js?v=4"></script>
</body>
</html>
