<?php
require_once __DIR__ . '/config/auth.php';
start_secure_session();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    if (!verify_csrf()) {
        set_flash('error', 'Security token expired. Please try sending your message again.');
    } else {
        $message = trim((string)($_POST['message'] ?? ''));
        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $subject = trim((string)($_POST['subject'] ?? ''));

        if ($message === '' || $name === '' || $email === '' || $subject === '') {
            set_flash('error', 'Please fill out all contact fields.');
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            set_flash('error', 'Please enter a valid email address.');
        } else {
            db_exec(
                'INSERT INTO feedback (name, email, feedback, subject) VALUES (?, ?, ?, ?)',
                'ssss',
                [$name, $email, $message, $subject]
            );
            set_flash('success', 'Thank you! Your message has been sent to our clinic team.');
        }
    }
    header('Location: contact.php');
    exit;
}

$pageTitle = 'Contact Us — MedCare Clinic';
include __DIR__ . '/header.php';
?>

<section class="mc-page-banner">
  <div class="container">
    <h1>Contact &amp; Patient Support</h1>
    <div class="mc-breadcrumb">
      <a href="index.php">Home</a> <span>/</span> <span>Contact</span>
    </div>
  </div>
</section>

<section class="mc-section">
  <div class="container">
    <div class="row">
      <div class="col-lg-8 mb-4">
        <div class="mc-card" style="padding:32px;">
          <h2 style="font-size:1.55rem;margin-bottom:6px;">Send Us a Message</h2>
          <p style="margin-bottom:22px;">Have a question about specialists, clinic hours, or appointments? Reach out below.</p>
          <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="contact_submit" value="1">
            <div class="mc-form-grid-2" style="margin-bottom:16px;">
              <div class="mc-field">
                <label for="contactName">Your Name *</label>
                <input id="contactName" type="text" name="name" class="mc-input" placeholder="Full name" required>
              </div>
              <div class="mc-field">
                <label for="contactEmail">Email Address *</label>
                <input id="contactEmail" type="email" name="email" class="mc-input" placeholder="you@example.com" required>
              </div>
            </div>
            <div class="mc-field" style="margin-bottom:16px;">
              <label for="contactSubject">Subject *</label>
              <input id="contactSubject" type="text" name="subject" class="mc-input" placeholder="How can we help?" required>
            </div>
            <div class="mc-field" style="margin-bottom:20px;">
              <label for="contactMessage">Message *</label>
              <textarea id="contactMessage" name="message" class="mc-textarea" placeholder="Write your message or feedback..." required></textarea>
            </div>
            <button type="submit" class="mc-btn mc-btn-primary">
              <i class="fa fa-paper-plane"></i> Send Message
            </button>
          </form>
        </div>
      </div>

      <div class="col-lg-4">
        <div class="mc-card" style="padding:28px;">
          <h3 style="margin-bottom:18px;">Clinic Information</h3>
          <div style="display:flex;flex-direction:column;gap:18px;">
            <div class="d-flex align-items-start" style="gap:14px;">
              <span class="mc-brand-badge" style="flex-shrink:0;"><i class="fa fa-map-marker"></i></span>
              <div>
                <strong>Main Clinic</strong>
                <div style="font-size:0.92rem;"><?= e($siteSetting['address']) ?></div>
              </div>
            </div>
            <div class="d-flex align-items-start" style="gap:14px;">
              <span class="mc-brand-badge" style="flex-shrink:0;"><i class="fa fa-phone"></i></span>
              <div>
                <strong>Phone Support</strong>
                <div style="font-size:0.92rem;"><?= e($siteSetting['phone']) ?></div>
              </div>
            </div>
            <div class="d-flex align-items-start" style="gap:14px;">
              <span class="mc-brand-badge" style="flex-shrink:0;"><i class="fa fa-envelope"></i></span>
              <div>
                <strong>Email</strong>
                <div style="font-size:0.92rem;"><?= e($siteSetting['email']) ?></div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/footer.php'; ?>
