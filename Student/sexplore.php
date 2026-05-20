<?php
session_start();

if (!isset($_SESSION["user_id"])) {
  header("Location: ../login.php");
  exit;
}

$pageTitle = "Explore | Quest Arena";
$activePage = "explore";

$featuredParts = [
  [
    "name" => "CPU Core Quest",
    "category" => "Processor",
    "level" => "Beginner",
    "image" => "https://images.unsplash.com/photo-1591799264318-7e6ef8ddb7ea?auto=format&fit=crop&w=800&q=80",
    "description" => "Learn how the CPU acts as the brain of the computer by processing instructions and controlling tasks."
  ],
  [
    "name" => "Motherboard Map",
    "category" => "Main Board",
    "level" => "Easy",
    "image" => "https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&w=800&q=80",
    "description" => "Discover how the motherboard connects the CPU, RAM, storage, GPU, and other computer components."
  ],
  [
    "name" => "Memory Match",
    "category" => "RAM",
    "level" => "Easy",
    "image" => "https://images.unsplash.com/photo-1562976540-1502c2145186?auto=format&fit=crop&w=800&q=80",
    "description" => "Understand how RAM stores temporary active data so programs can run smoothly."
  ],
  [
    "name" => "Storage Speed Run",
    "category" => "SSD / HDD",
    "level" => "Medium",
    "image" => "https://images.unsplash.com/photo-1601737487795-dab272f52420?auto=format&fit=crop&w=800&q=80",
    "description" => "Learn the difference between SSDs and HDDs and how storage keeps files even after shutdown."
  ],
];

$trendingParts = [
  [
    "name" => "Graphics Card Arena",
    "category" => "GPU",
    "level" => "Medium",
    "image" => "https://images.unsplash.com/photo-1591488320449-011701bb6704?auto=format&fit=crop&w=800&q=80",
    "description" => "Explore how the GPU helps render images, videos, animations, and game graphics."
  ],
  [
    "name" => "Power Supply Trial",
    "category" => "PSU",
    "level" => "Medium",
    "image" => "https://images.unsplash.com/photo-1587202372775-e229f172b9d7?auto=format&fit=crop&w=800&q=80",
    "description" => "Learn how the power supply unit gives safe and stable power to every computer component."
  ],
  [
    "name" => "Cooling System Battle",
    "category" => "Fans / Cooler",
    "level" => "Hard",
    "image" => "https://images.unsplash.com/photo-1624705002806-5d72df19c3ad?auto=format&fit=crop&w=800&q=80",
    "description" => "Understand why fans and coolers help reduce heat and protect computer parts."
  ],
  [
    "name" => "Computer Case Build",
    "category" => "Case",
    "level" => "Easy",
    "image" => "https://images.unsplash.com/photo-1587202372634-32705e3bf49c?auto=format&fit=crop&w=800&q=80",
    "description" => "Learn how the computer case protects hardware and helps with airflow and organization."
  ],
];

$recommendedParts = [
  [
    "name" => "Keyboard Knowledge",
    "category" => "Input Device",
    "level" => "Beginner",
    "image" => "https://images.unsplash.com/photo-1587829741301-dc798b83add3?auto=format&fit=crop&w=800&q=80",
    "description" => "Explore how keyboards work as input devices for typing commands and information."
  ],
  [
    "name" => "Monitor Mastery",
    "category" => "Display",
    "level" => "Easy",
    "image" => "https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=800&q=80",
    "description" => "Learn how monitors display visual output from your computer."
  ],
  [
    "name" => "Mouse Accuracy",
    "category" => "Input Device",
    "level" => "Beginner",
    "image" => "https://images.unsplash.com/photo-1615663245857-ac93bb7c39e7?auto=format&fit=crop&w=800&q=80",
    "description" => "Understand how a mouse helps users point, click, drag, and control the cursor."
  ],
  [
    "name" => "Network Card Run",
    "category" => "Networking",
    "level" => "Hard",
    "image" => "https://images.unsplash.com/photo-1558494949-ef010cbdcc31?auto=format&fit=crop&w=800&q=80",
    "description" => "Learn how network cards help computers connect to the internet and local networks."
  ],
];

function renderExploreCard($item) {
  $description = isset($item["description"]) ? $item["description"] : "Learn more about this computer hardware part.";
  $searchText = strtolower($item["name"] . " " . $item["category"] . " " . $item["level"]);
  ?>
    <a
      href="#"
      class="explore-card"
      data-search="<?php echo htmlspecialchars($searchText, ENT_QUOTES); ?>"
      data-name="<?php echo htmlspecialchars($item["name"], ENT_QUOTES); ?>"
      data-category="<?php echo htmlspecialchars($item["category"], ENT_QUOTES); ?>"
      data-level="<?php echo htmlspecialchars($item["level"], ENT_QUOTES); ?>"
      data-image="<?php echo htmlspecialchars($item["image"], ENT_QUOTES); ?>"
      data-description="<?php echo htmlspecialchars($description, ENT_QUOTES); ?>"
    >
      <div class="explore-card-image">
        <img src="<?php echo htmlspecialchars($item["image"], ENT_QUOTES); ?>" alt="<?php echo htmlspecialchars($item["name"], ENT_QUOTES); ?>" />
      </div>

      <div class="explore-card-body">
        <h3><?php echo htmlspecialchars($item["name"]); ?></h3>
        <p><?php echo htmlspecialchars($item["category"]); ?></p>
        <span><?php echo htmlspecialchars($item["level"]); ?></span>
      </div>
    </a>
  <?php
}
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

  <link rel="stylesheet" href="student-style.css?v=1202" />
</head>
<body>

  <?php include 'snavbar.php'; ?>

  <div class="student-layout">

    <?php include 'ssidebar.php'; ?>

    <main class="student-home">

      <section class="explore-hero">
        <div class="explore-hero-content">
          <div class="explore-search-wrap">
            <div class="explore-search-box">
              <span>🔎</span>
              <input
                type="search"
                id="exploreSearch"
                placeholder="Search CPU, RAM, GPU, motherboard..."
                autocomplete="off"
              />
            </div>

            <button class="explore-clear-btn" id="exploreClearBtn" type="button">
              Clear
            </button>
          </div>
        </div>
      </section>

      <div class="explore-empty-state" id="exploreEmptyState">
        <strong>No quests found</strong>
        <span>Try searching for CPU, RAM, GPU, motherboard, storage, keyboard, monitor, or networking.</span>
      </div>

      <section class="explore-section">
        <div class="explore-section-header">
          <div>
            <p>Hardware Basics</p>
            <h2>Learn the Core Parts</h2>
          </div>

          <a href="#">More...</a>
        </div>

        <div class="explore-scroll-row">
          <?php foreach ($featuredParts as $item) { renderExploreCard($item); } ?>
        </div>
      </section>

      <section class="explore-section">
        <div class="explore-section-header">
          <div>
            <p>Trending Lessons</p>
            <h2>Popular in Computer Hardware</h2>
          </div>

          <a href="#">More...</a>
        </div>

        <div class="explore-scroll-row">
          <?php foreach ($trendingParts as $item) { renderExploreCard($item); } ?>
        </div>
      </section>

      <section class="explore-section">
        <div class="explore-section-header">
          <div>
            <p>Recommended</p>
            <h2>Start These Next</h2>
          </div>

          <a href="#">More...</a>
        </div>

        <div class="explore-scroll-row">
          <?php foreach ($recommendedParts as $item) { renderExploreCard($item); } ?>
        </div>
      </section>

    </main>

  </div>

  <div class="explore-modal-overlay" id="exploreModal" aria-hidden="true">
    <div class="explore-modal-card" role="dialog" aria-modal="true" aria-labelledby="exploreModalTitle">
      <button class="explore-modal-close" id="exploreModalClose" type="button" aria-label="Close part details">×</button>

      <div class="explore-modal-image-wrap">
        <img id="exploreModalImage" src="" alt="" />
      </div>

      <div class="explore-modal-content">
        <span class="explore-modal-tag" id="exploreModalLevel">Level</span>
        <h2 id="exploreModalTitle">Part Name</h2>
        <p class="explore-modal-category" id="exploreModalCategory">Category</p>
        <p class="explore-modal-description" id="exploreModalDescription">Description</p>
      </div>
    </div>
  </div>

  <?php include 'ai-widget.php'; ?>

  <script src="sidebar-toggle.js?v=8"></script>

  <script>
    const exploreSearch = document.getElementById("exploreSearch");
    const exploreClearBtn = document.getElementById("exploreClearBtn");
    const exploreCards = document.querySelectorAll(".explore-card");
    const exploreSections = document.querySelectorAll(".explore-section");
    const exploreEmptyState = document.getElementById("exploreEmptyState");

    const exploreModal = document.getElementById("exploreModal");
    const exploreModalClose = document.getElementById("exploreModalClose");
    const exploreModalImage = document.getElementById("exploreModalImage");
    const exploreModalTitle = document.getElementById("exploreModalTitle");
    const exploreModalCategory = document.getElementById("exploreModalCategory");
    const exploreModalLevel = document.getElementById("exploreModalLevel");
    const exploreModalDescription = document.getElementById("exploreModalDescription");

    function filterExploreCards() {
      const searchValue = exploreSearch.value.trim().toLowerCase();
      let visibleCount = 0;

      exploreCards.forEach(function(card) {
        const cardText = card.dataset.search || "";

        if (cardText.includes(searchValue)) {
          card.classList.remove("explore-hidden");
          visibleCount++;
        } else {
          card.classList.add("explore-hidden");
        }
      });

      exploreSections.forEach(function(section) {
        const visibleCards = section.querySelectorAll(".explore-card:not(.explore-hidden)");

        if (visibleCards.length === 0 && searchValue !== "") {
          section.classList.add("explore-section-hidden");
        } else {
          section.classList.remove("explore-section-hidden");
        }
      });

      if (visibleCount === 0 && searchValue !== "") {
        exploreEmptyState.classList.add("show");
      } else {
        exploreEmptyState.classList.remove("show");
      }
    }

    function openExploreModal(card) {
      const partName = card.dataset.name || "Hardware Part";
      const partCategory = card.dataset.category || "Computer Hardware";
      const partLevel = card.dataset.level || "Lesson";
      const partImage = card.dataset.image || "";
      const partDescription = card.dataset.description || "Learn more about this computer part.";

      exploreModalTitle.textContent = partName;
      exploreModalCategory.textContent = partCategory;
      exploreModalLevel.textContent = partLevel;
      exploreModalDescription.textContent = partDescription;
      exploreModalImage.src = partImage;
      exploreModalImage.alt = partName;

      exploreModal.classList.add("show");
      exploreModal.setAttribute("aria-hidden", "false");
      document.body.classList.add("modal-open");
    }

    function closeExploreModal() {
      exploreModal.classList.remove("show");
      exploreModal.setAttribute("aria-hidden", "true");
      document.body.classList.remove("modal-open");
    }

    if (exploreSearch) {
      exploreSearch.addEventListener("input", filterExploreCards);
    }

    if (exploreClearBtn) {
      exploreClearBtn.addEventListener("click", function() {
        exploreSearch.value = "";
        filterExploreCards();
        exploreSearch.focus();
      });
    }

    exploreCards.forEach(function(card) {
      card.addEventListener("click", function(event) {
        event.preventDefault();
        openExploreModal(card);
      });
    });

    if (exploreModalClose) {
      exploreModalClose.addEventListener("click", closeExploreModal);
    }

    if (exploreModal) {
      exploreModal.addEventListener("click", function(event) {
        if (event.target === exploreModal) {
          closeExploreModal();
        }
      });
    }

    document.addEventListener("keydown", function(event) {
      if (event.key === "Escape") {
        closeExploreModal();
      }
    });
  </script>

</body>
</html>
