document.addEventListener("DOMContentLoaded", function () {
  const questions = [
    {
      question: "What does CPU stand for?",
      choices: [
        "Central Processing Unit",
        "Computer Personal Unit",
        "Central Program Utility",
        "Core Processing Unit"
      ],
      answer: 0,
      itemName: "CPU",
      itemImage: "🧠",
      description:
        "The CPU, or Central Processing Unit, is the brain of the computer. It processes instructions and controls many tasks your computer performs."
    },
    {
      question: "Which computer part stores data permanently?",
      choices: [
        "RAM",
        "Storage Drive",
        "Monitor",
        "CPU Fan"
      ],
      answer: 1,
      itemName: "Storage Drive",
      itemImage: "💾",
      description:
        "A storage drive, such as an SSD or HDD, keeps files, apps, and system data even after the computer is turned off."
    },
    {
      question: "What does RAM help a computer do?",
      choices: [
        "Display images",
        "Store temporary active data",
        "Print documents",
        "Connect to Wi-Fi only"
      ],
      answer: 1,
      itemName: "RAM",
      itemImage: "📗",
      description:
        "RAM temporarily holds active data while programs are running. More RAM can help a computer multitask smoothly."
    },
    {
      question: "Which part is considered the main circuit board?",
      choices: [
        "Graphics Card",
        "Power Supply",
        "Motherboard",
        "Computer Case"
      ],
      answer: 2,
      itemName: "Motherboard",
      itemImage: "🟩",
      description:
        "The motherboard is the main circuit board. It connects important components like the CPU, RAM, storage, and expansion cards."
    },
    {
      question: "Which component supplies power to the computer?",
      choices: [
        "PSU",
        "SSD",
        "RAM",
        "GPU"
      ],
      answer: 0,
      itemName: "Power Supply Unit",
      itemImage: "🔌",
      description:
        "The PSU, or Power Supply Unit, converts electricity and sends the correct power to the computer components."
    }
  ];

  let currentQuestionIndex = 0;
  let playerHp = 100;
  let enemyHp = 100;
  let timeLeft = 8;
  let timer = null;
  let gameEnded = false;
  let pendingNextAction = null;

  const playerHpText = document.getElementById("playerHpText");
  const enemyHpText = document.getElementById("enemyHpText");
  const playerHpBar = document.getElementById("playerHpBar");
  const enemyHpBar = document.getElementById("enemyHpBar");
  const timerText = document.getElementById("timerText");
  const battleMessage = document.getElementById("battleMessage");
  const questionCount = document.getElementById("questionCount");
  const questionText = document.getElementById("questionText");
  const answersGrid = document.getElementById("answersGrid");
  const gameResult = document.getElementById("gameResult");
  const resultTitle = document.getElementById("resultTitle");
  const resultMessage = document.getElementById("resultMessage");
  const playAgainBtn = document.getElementById("playAgainBtn");

  const answerModal = document.getElementById("answerModal");
  const modalStatusBadge = document.getElementById("modalStatusBadge");
  const modalCloseBtn = document.getElementById("modalCloseBtn");
  const modalContinueBtn = document.getElementById("modalContinueBtn");
  const modalTitle = document.getElementById("modalTitle");
  const modalCorrectAnswer = document.getElementById("modalCorrectAnswer");
  const modalDescription = document.getElementById("modalDescription");
  const modalItemImage = document.getElementById("modalItemImage");

  function startGame() {
    currentQuestionIndex = 0;
    playerHp = 100;
    enemyHp = 100;
    gameEnded = false;
    pendingNextAction = null;

    gameResult.classList.remove("show");
    battleMessage.textContent = "Answer correctly to attack!";

    updateHpDisplay();
    loadQuestion();
  }

  function loadQuestion() {
    if (gameEnded) {
      return;
    }

    if (currentQuestionIndex >= questions.length) {
      endGame(
        "End of the Game",
        "You answered all questions. Final HP: Player " + playerHp + "%, Enemy " + enemyHp + "%."
      );
      return;
    }

    const currentQuestion = questions[currentQuestionIndex];

    questionCount.textContent =
      "Question " + (currentQuestionIndex + 1) + " of " + questions.length;

    questionText.textContent =
      currentQuestionIndex + 1 + ". " + currentQuestion.question;

    answersGrid.innerHTML = "";

    currentQuestion.choices.forEach(function(choice, index) {
      const button = document.createElement("button");

      button.type = "button";
      button.className = "answer-btn";
      button.textContent = String.fromCharCode(65 + index) + ". " + choice;

      button.addEventListener("click", function() {
        checkAnswer(index, button);
      });

      answersGrid.appendChild(button);
    });

    startTimer();
  }

  function startTimer() {
    clearInterval(timer);

    timeLeft = 8;
    timerText.textContent = timeLeft + "s";

    timer = setInterval(function() {
      timeLeft--;
      timerText.textContent = timeLeft + "s";

      if (timeLeft <= 0) {
        clearInterval(timer);
        handleWrongAnswer(null, "Time is up! You lost 15% HP.");
      }
    }, 1000);
  }

  function checkAnswer(selectedIndex, selectedButton) {
    if (gameEnded) {
      return;
    }

    clearInterval(timer);
    disableAnswers();

    const currentQuestion = questions[currentQuestionIndex];

    if (selectedIndex === currentQuestion.answer) {
      selectedButton.classList.add("correct");

      enemyHp = Math.max(0, enemyHp - 20);
      battleMessage.textContent = "Correct! Enemy took 20% damage.";

      updateHpDisplay();

      showAnswerModal(true, currentQuestion);

      pendingNextAction = function() {
        if (enemyHp <= 0) {
          endGame("You Win!", "Enemy HP reached 0%. End of the Game.");
          return;
        }

        nextQuestion();
      };
    } else {
      handleWrongAnswer(selectedButton, "Wrong answer! You lost 15% HP.");
    }
  }

  function handleWrongAnswer(selectedButton, message) {
    const currentQuestion = questions[currentQuestionIndex];

    disableAnswers();

    if (selectedButton) {
      selectedButton.classList.add("wrong");
    }

    const correctButton = answersGrid.children[currentQuestion.answer];

    if (correctButton) {
      correctButton.classList.add("correct");
    }

    playerHp = Math.max(0, playerHp - 15);
    battleMessage.textContent = message;

    updateHpDisplay();

    showAnswerModal(false, currentQuestion);

    pendingNextAction = function() {
      if (playerHp <= 0) {
        endGame("You Lose!", "Your HP reached 0%. End of the Game.");
        return;
      }

      nextQuestion();
    };
  }

  function showAnswerModal(isCorrect, currentQuestion) {
    if (!answerModal) {
      return;
    }

    modalStatusBadge.classList.toggle("wrong", !isCorrect);
    modalStatusBadge.textContent = isCorrect ? "Correct" : "Wrong";

    modalTitle.textContent = isCorrect ? "You are correct!" : "That is wrong.";
    modalCorrectAnswer.textContent =
      "Correct answer: " + currentQuestion.choices[currentQuestion.answer];

    modalDescription.textContent = currentQuestion.description;
    modalItemImage.textContent = currentQuestion.itemImage;
    modalItemImage.setAttribute("aria-label", currentQuestion.itemName);

    answerModal.classList.add("show");
  }

  function closeAnswerModal() {
    if (!answerModal) {
      return;
    }

    answerModal.classList.remove("show");

    if (typeof pendingNextAction === "function") {
      const action = pendingNextAction;
      pendingNextAction = null;
      action();
    }
  }

  function nextQuestion() {
    currentQuestionIndex++;
    loadQuestion();
  }

  function disableAnswers() {
    const buttons = document.querySelectorAll(".answer-btn");

    buttons.forEach(function(button) {
      button.disabled = true;
    });
  }

  function updateHpDisplay() {
    playerHpText.textContent = playerHp + "%";
    enemyHpText.textContent = enemyHp + "%";

    playerHpBar.style.width = playerHp + "%";
    enemyHpBar.style.width = enemyHp + "%";

    updateHpColor(playerHpBar, playerHp);
    updateHpColor(enemyHpBar, enemyHp);
  }

  function updateHpColor(bar, hp) {
    bar.classList.remove("low", "mid");

    if (hp <= 35) {
      bar.classList.add("low");
    } else if (hp <= 65) {
      bar.classList.add("mid");
    }
  }

  function endGame(title, message) {
    gameEnded = true;

    clearInterval(timer);
    disableAnswers();

    resultTitle.textContent = title;
    resultMessage.textContent = message;

    gameResult.classList.add("show");
    battleMessage.textContent = "End of the Game";
  }

  if (playAgainBtn) {
    playAgainBtn.addEventListener("click", startGame);
  }

  if (modalContinueBtn) {
    modalContinueBtn.addEventListener("click", closeAnswerModal);
  }

  if (modalCloseBtn) {
    modalCloseBtn.addEventListener("click", closeAnswerModal);
  }

  startGame();
});
