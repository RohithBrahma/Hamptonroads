<?php
session_start();
$base  = '../';
$page  = 'contact';
$title = 'Contact Us';
$desc  = 'Contact Hampton Roads Golf Clubs – Virginia Beach, VA.';
include '../includes/header.php';
?>

<div class="page-hero">
  <h1>Contact Us</h1>
  <p>We'd love to hear from you</p>
  <div class="breadcrumb"><a href="../index.php">Home</a> <span>/</span> <span>Contact Us</span></div>
</div>

<section class="section contact-section">
  <div class="section-inner">
    <div class="contact-grid">
      <div class="contact-info">
        <h2>Get In Touch</h2>
        <p style="color:var(--gray);line-height:1.7;margin-bottom:28px;">Have a question about our courses, memberships, or events? We're here to help. Reach out to us using any of the methods below.</p>

        <div class="contact-item">
          <div class="contact-icon"><i class="fa-solid fa-location-dot"></i></div>
          <div class="contact-item-text">
            <strong>Address</strong>
            <span>6660 North High Street, Suite 1E<br>Worthington, OH 43085</span>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-icon"><i class="fa-solid fa-phone"></i></div>
          <div class="contact-item-text">
            <strong>Phone</strong>
            <a href="tel:+16146366648">+1 (614) 636-6648</a>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-icon"><i class="fa-solid fa-envelope"></i></div>
          <div class="contact-item-text">
            <strong>Email</strong>
            <a href="mailto:info@hamptonroadsgolf.com">info@hamptonroadsgolf.com</a>
          </div>
        </div>

        <div class="contact-item">
          <div class="contact-icon"><i class="fa-solid fa-globe"></i></div>
          <div class="contact-item-text">
            <strong>Courses</strong>
            <span>
              <a href="http://www.chesapeakegolfclub.com/" target="_blank">Chesapeake Golf Club</a><br>
              <a href="http://www.honeybeegolf.com/" target="_blank">Honey Bee Golf Club</a>
            </span>
          </div>
        </div>

        <div class="social-row">
          <a href="https://www.facebook.com/hamptonroadsgolfclubs/" target="_blank" class="social-btn" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="https://twitter.com/HamptonRoadsGC" target="_blank" class="social-btn" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
          <a href="https://www.instagram.com/hamptonroadsgolfclubs/" target="_blank" class="social-btn" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
        </div>
      </div>

      <div class="contact-form-wrap">
        <h3>Send Us a Message</h3>

        <?php if (!empty($_SESSION['form_success'])): ?>
          <div class="alert-success"><?= htmlspecialchars($_SESSION['form_success']); ?></div>
          <?php unset($_SESSION['form_success']); ?>
        <?php endif; ?>
        <?php if (!empty($_SESSION['form_error'])): ?>
          <div class="alert-error"><?= htmlspecialchars($_SESSION['form_error']); ?></div>
          <?php unset($_SESSION['form_error']); ?>
        <?php endif; ?>

        <form method="post" action="../process/contact-save.php">
          <div class="form-group">
            <label for="c_name">Name *</label>
            <input type="text" id="c_name" name="name" required>
          </div>
          <div class="form-group">
            <label for="c_email">Email *</label>
            <input type="email" id="c_email" name="email" required>
          </div>
          <div class="form-group">
            <label for="c_subject">Subject</label>
            <input type="text" id="c_subject" name="subject">
          </div>
          <div class="form-group">
            <label for="c_message">Message</label>
            <textarea id="c_message" name="message" rows="5"></textarea>
          </div>
          <input type="text" name="website" style="display:none">
          <button type="submit" class="btn-submit">Send Message</button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php include '../includes/footer.php'; ?>
