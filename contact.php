<?php
session_start();
$pageTitle = "Contact | Quest Arena";
$activePage = "contact";
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title><?php echo $pageTitle; ?></title>

  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <?php include 'navbar.php'; ?>

  <main class="contact-main">
    <section class="contact-arena-section">
      <div class="contact-heading">
        <span class="section-kicker">Quest Arena Support</span>
        <h1>Contact the Team</h1>
        <p>
          Need help, want to share feedback, or have questions about Quest Arena?
          Send a message to the developers behind the arena.
        </p>
      </div>

      <div class="contact-layout">
        <aside class="contact-info-card">
          <img src="assets/QA.png" alt="Quest Arena Logo" class="contact-card-logo" />

          <h2>Let us help you enter the arena.</h2>
          <p>
            Quest Arena was created by CTU Danao students to make computer literacy
            more interactive, competitive, and fun through game-inspired learning.
          </p>

          <div class="contact-detail-list">
            <div class="contact-detail-item">
              <span class="contact-icon">✉</span>
              <div>
                <strong>Email</strong>
                <a href="mailto:questarena.support@gmail.com">questarena.support@gmail.com</a>
              </div>
            </div>

            <div class="contact-detail-item">
              <span class="contact-icon">⌂</span>
              <div>
                <strong>Campus</strong>
                <span>Cebu Technological University - Danao Campus</span>
              </div>
            </div>

            <div class="contact-detail-item">
              <span class="contact-icon">⚔</span>
              <div>
                <strong>Project</strong>
                <span>BSIT Capstone / Thesis Project</span>
              </div>
            </div>
          </div>
        </aside>

        <section class="contact-form-card">
          <div class="form-title-row">
            <div>
              <span class="form-label-small">Send a Message</span>
              <h2>How can we assist you?</h2>
            </div>
            <span class="form-badge">QA</span>
          </div>

          <form action="#" method="POST" class="arena-contact-form">
            <div class="contact-field-row">
              <div class="contact-field">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" placeholder="Your full name" required />
              </div>

              <div class="contact-field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="your@email.com" required />
              </div>
            </div>

            <div class="contact-field">
              <label for="subject">Subject</label>
              <input type="text" id="subject" name="subject" placeholder="Feedback, support, or inquiry" required />
            </div>

            <div class="contact-field">
              <label for="message">Message</label>
              <textarea id="message" name="message" rows="6" placeholder="Write your message here..." required></textarea>
            </div>

            <button type="submit" class="contact-submit-btn">Send Message</button>
          </form>
        </section>
      </div>
    </section>
  </main>

  <?php include 'footer.php'; ?>

</body>
</html>
