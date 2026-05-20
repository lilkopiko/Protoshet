<?php
session_start();

if (!isset($_SESSION["user_id"])) {
  header("Location: ../login.php");
  exit;
}

$studentName = $_SESSION["user_name"] ?? "Student";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Loading | Quest Arena</title>

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    html,
    body {
      width: 100%;
      min-height: 100%;
      font-family: Arial, Helvetica, sans-serif;
    }

    body {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      overflow: hidden;
      color: #ffffff;
      background:
        radial-gradient(circle at 50% 38%, rgba(85, 226, 255, 0.18), transparent 34%),
        linear-gradient(rgba(0, 10, 24, 0.72), rgba(0, 10, 24, 0.88)),
        url("../assets/Bg.jpg");
      background-size: cover;
      background-position: center bottom;
    }

    .loading-card {
      width: min(520px, calc(100% - 36px));
      min-height: 390px;
      padding: 46px 36px;
      border-radius: 30px;
      text-align: center;
      position: relative;
      overflow: hidden;
      background:
        radial-gradient(circle at 50% 0%, rgba(143, 232, 255, 0.14), transparent 42%),
        linear-gradient(180deg, rgba(8, 25, 43, 0.96), rgba(4, 15, 29, 0.96));
      border: 1px solid rgba(143, 232, 255, 0.18);
      box-shadow:
        0 28px 75px rgba(0, 0, 0, 0.52),
        0 0 48px rgba(85, 226, 255, 0.16),
        inset 0 1px 0 rgba(255, 255, 255, 0.06);
      animation: fadeUp 0.55s ease both;
    }

    .loading-card::before {
      content: "";
      position: absolute;
      inset: -80px;
      background:
        linear-gradient(130deg, transparent 18%, rgba(52, 231, 255, 0.2) 19%, transparent 22%),
        linear-gradient(130deg, transparent 42%, rgba(58, 162, 255, 0.24) 43%, transparent 47%),
        linear-gradient(130deg, transparent 68%, rgba(255, 255, 255, 0.12) 69%, transparent 73%);
      opacity: 0.72;
      animation: movingLines 5s linear infinite;
      pointer-events: none;
    }

    .loading-content {
      position: relative;
      z-index: 2;
    }

    .loading-logo {
      width: 230px;
      max-width: 78%;
      height: auto;
      margin-bottom: 30px;
      filter:
        drop-shadow(0 18px 28px rgba(0, 0, 0, 0.45))
        drop-shadow(0 0 24px rgba(85, 226, 255, 0.28));
    }

    .loading-ring {
      width: 76px;
      height: 76px;
      margin: 0 auto 26px;
      border-radius: 50%;
      border: 6px solid rgba(143, 232, 255, 0.14);
      border-top-color: #1f8cff;
      border-right-color: #8fe8ff;
      animation: spin 0.9s linear infinite;
      box-shadow: 0 0 28px rgba(143, 232, 255, 0.18);
    }

    .loading-card h1 {
      margin-bottom: 12px;
      color: #ffffff;
      font-size: clamp(28px, 5vw, 42px);
      font-weight: 900;
      line-height: 1;
      text-transform: uppercase;
      text-shadow: 0 0 24px rgba(85, 226, 255, 0.24);
    }

    .loading-card p {
      color: rgba(255, 255, 255, 0.72);
      font-size: 15px;
      font-weight: 800;
      line-height: 1.5;
    }

    .loading-bar {
      width: min(320px, 100%);
      height: 10px;
      margin: 28px auto 0;
      border-radius: 999px;
      overflow: hidden;
      background: rgba(255, 255, 255, 0.08);
      border: 1px solid rgba(143, 232, 255, 0.12);
    }

    .loading-bar span {
      display: block;
      width: 100%;
      height: 100%;
      border-radius: inherit;
      background: linear-gradient(90deg, #0b3dff, #00a9ff, #8fe8ff);
      transform-origin: left;
      animation: loadBar 1.8s ease forwards;
    }

    @keyframes spin {
      to { transform: rotate(360deg); }
    }

    @keyframes loadBar {
      from { transform: scaleX(0); }
      to { transform: scaleX(1); }
    }

    @keyframes fadeUp {
      from {
        opacity: 0;
        transform: translateY(18px) scale(0.98);
      }
      to {
        opacity: 1;
        transform: translateY(0) scale(1);
      }
    }

    @keyframes movingLines {
      from { transform: translateX(-70px) translateY(-24px); }
      to { transform: translateX(70px) translateY(24px); }
    }
  </style>
</head>
<body>

  <section class="loading-card" aria-label="Loading student dashboard">
    <div class="loading-content">
      <img src="../assets/QALogo.png" alt="Quest Arena" class="loading-logo" />

      <div class="loading-ring"></div>

      <h1>Loading Arena</h1>
      <p>Welcome, <?php echo htmlspecialchars($studentName); ?>. Preparing your student dashboard...</p>

      <div class="loading-bar">
        <span></span>
      </div>
    </div>
  </section>

  <script>
    setTimeout(function () {
      window.location.href = "sdashboard.php";
    }, 1800);
  </script>

</body>
</html>
