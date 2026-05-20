const sidebarToggle = document.getElementById("sidebarToggle");
const studentLayout = document.querySelector(".student-layout");

const profileMenuBtn = document.getElementById("profileMenuBtn");
const profileDropdown = document.getElementById("profileDropdown");

const notificationBtn = document.getElementById("notificationBtn");
const notificationDropdown = document.getElementById("notificationDropdown");

const aiChatWidget = document.getElementById("aiChatWidget");
const aiChatToggle = document.getElementById("aiChatToggle");
const aiChatClose = document.getElementById("aiChatClose");
const aiChatForm = document.getElementById("aiChatForm");
const aiChatInput = document.getElementById("aiChatInput");
const aiChatBody = document.getElementById("aiChatBody");

const aiSuggestions = document.querySelectorAll(".ai-suggestion");

const SIDEBAR_STORAGE_KEY = "questArenaSidebarCollapsed";

/* ===============================
   KEEP SIDEBAR STATE AFTER PAGE CHANGE
================================ */

if (studentLayout) {
  const savedSidebarState = localStorage.getItem(SIDEBAR_STORAGE_KEY);

  if (savedSidebarState === "true") {
    studentLayout.classList.add("sidebar-collapsed");
  } else {
    studentLayout.classList.remove("sidebar-collapsed");
  }
}

if (sidebarToggle && studentLayout) {
  sidebarToggle.addEventListener("click", function () {
    studentLayout.classList.toggle("sidebar-collapsed");

    const isCollapsed = studentLayout.classList.contains("sidebar-collapsed");
    localStorage.setItem(SIDEBAR_STORAGE_KEY, isCollapsed ? "true" : "false");
  });
}

/* ===============================
   PROFILE DROPDOWN
================================ */

if (profileMenuBtn && profileDropdown) {
  profileMenuBtn.addEventListener("click", function (event) {
    event.stopPropagation();

    if (notificationDropdown) {
      notificationDropdown.classList.remove("show");
    }

    profileDropdown.classList.toggle("show");
  });

  profileDropdown.addEventListener("click", function (event) {
    event.stopPropagation();
  });
}

/* ===============================
   NOTIFICATION DROPDOWN
================================ */

if (notificationBtn && notificationDropdown) {
  notificationBtn.addEventListener("click", function (event) {
    event.stopPropagation();

    if (profileDropdown) {
      profileDropdown.classList.remove("show");
    }

    notificationDropdown.classList.toggle("show");
  });

  notificationDropdown.addEventListener("click", function (event) {
    event.stopPropagation();
  });
}

/* ===============================
   FLOATING QUEST AI CHAT
================================ */

if (aiChatToggle && aiChatWidget) {
  aiChatToggle.addEventListener("click", function (event) {
    event.stopPropagation();

    aiChatWidget.classList.toggle("open");

    if (profileDropdown) {
      profileDropdown.classList.remove("show");
    }

    if (notificationDropdown) {
      notificationDropdown.classList.remove("show");
    }
  });
}

if (aiChatClose && aiChatWidget) {
  aiChatClose.addEventListener("click", function () {
    aiChatWidget.classList.remove("open");
  });
}

if (aiChatForm && aiChatInput && aiChatBody) {
  aiChatForm.addEventListener("submit", function (event) {
    event.preventDefault();

    const message = aiChatInput.value.trim();

    if (message === "") {
      return;
    }

    addAiMessage(message, "user");
    aiChatInput.value = "";

    setTimeout(function () {
      addAiMessage(getAiReply(message), "bot");
    }, 500);
  });
}

if (aiSuggestions.length > 0 && aiChatInput && aiChatBody) {
  aiSuggestions.forEach(function (button) {
    button.addEventListener("click", function () {
      const question = button.textContent.trim();

      addAiMessage(question, "user");

      setTimeout(function () {
        addAiMessage(getAiReply(question), "bot");
      }, 500);
    });
  });
}

function addAiMessage(text, type) {
  if (!aiChatBody) {
    return;
  }

  const messageBox = document.createElement("div");
  messageBox.className = "ai-message " + type;

  const paragraph = document.createElement("p");
  paragraph.textContent = text;

  messageBox.appendChild(paragraph);
  aiChatBody.appendChild(messageBox);

  aiChatBody.scrollTop = aiChatBody.scrollHeight;
}

function getAiReply(message) {
  const userMessage = message.toLowerCase();

  if (
    userMessage.includes("search") ||
    userMessage.includes("find") ||
    userMessage.includes("filter")
  ) {
    return "Use the search bar at the top of Explore. Type CPU, RAM, GPU, motherboard, storage, keyboard, monitor, or networking to filter the lesson cards.";
  }

  if (
    userMessage.includes("click") ||
    userMessage.includes("part") ||
    userMessage.includes("card") ||
    userMessage.includes("open")
  ) {
    return "Click any hardware card to open a detail modal. It shows the part image, category, difficulty level, and a short description.";
  }

  if (
    userMessage.includes("topic") ||
    userMessage.includes("explore") ||
    userMessage.includes("learn")
  ) {
    return "The Explore page contains hardware lessons such as processors, motherboards, RAM, storage, GPU, PSU, cooling, case, keyboard, monitor, mouse, and networking.";
  }

  if (
    userMessage.includes("clear") ||
    userMessage.includes("reset")
  ) {
    return "Click the Clear button beside the search bar to reset the Explore list and show all hardware cards again.";
  }

  if (
    userMessage.includes("difficulty") ||
    userMessage.includes("level") ||
    userMessage.includes("beginner") ||
    userMessage.includes("easy") ||
    userMessage.includes("medium") ||
    userMessage.includes("hard")
  ) {
    return "Each card has a difficulty tag, such as Beginner, Easy, Medium, or Hard. Start with Beginner or Easy lessons first.";
  }

  return "I can help you use the Explore page. Ask me how to search, what each card does, what topics are available, or how difficulty levels work.";
}

/* ===============================
   CLOSE DROPDOWNS WHEN CLICKING OUTSIDE
================================ */

document.addEventListener("click", function () {
  if (profileDropdown) {
    profileDropdown.classList.remove("show");
  }

  if (notificationDropdown) {
    notificationDropdown.classList.remove("show");
  }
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
    const modal = document.getElementById("questModal");
    const modalClose = document.getElementById("questModalClose");
    const modalTitle = document.getElementById("questModalTitle");
    const modalQuestion = document.getElementById("questModalQuestion");
    const answerGrid = document.getElementById("questAnswerGrid");
    const feedback = document.getElementById("questFeedback");
    const progressText = document.getElementById("questProgressText");
    let activeQuest = null;

    function getCompletedQuests() {
      try {
        return JSON.parse(localStorage.getItem(completedKey)) || [];
      } catch (error) {
        return [];
      }
    }

    function saveCompletedQuests(completed) {
      localStorage.setItem(completedKey, JSON.stringify(completed));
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

    refreshQuestState();
});