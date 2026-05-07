<?php
$base  = '../';
$page  = 'tee-times';
$title = 'Tee Times';
$desc  = 'Book tee times at Chesapeake Golf Club and Honey Bee Golf Club in Virginia Beach, VA.';
include '../includes/header.php';
?>

<div class="page-hero">
  <h1>Book Tee Times</h1>
  <p>Reserve your spot on the course today</p>
  <div class="breadcrumb"><a href="../index.php">Home</a> <span>/</span> <span>Tee Times</span></div>
</div>

<section class="section" style="background:#fff;">
  <div class="section-inner">
    <div style="text-align:center;margin-bottom:40px;">
      <span class="section-tag">Online Booking</span>
      <h2 style="font-family:'Playfair Display',serif;color:var(--green);font-size:2rem;margin-bottom:12px;">Choose Your Course</h2>
      <p style="color:var(--gray);max-width:500px;margin:0 auto;">Select a course below to book your tee time online. If you have issues booking, you can also call us directly.</p>
    </div>

    <div class="courses-grid" style="max-width:800px;margin:0 auto 48px;">
      <div class="course-card" style="text-align:center;">
        <div class="course-img">
          <span class="course-img-icon">⛳</span>
          <div class="course-img-overlay"></div>
          <span class="course-img-label">Chesapeake Golf Club</span>
        </div>
        <div class="course-body">
          <p>Book your tee time at Chesapeake Golf Club online through our booking system.</p>
          <a href="https://chesapeake-golf-club.book.teeitup.golf/?course=10303" target="_blank" class="btn-gold" style="display:block;text-align:center;">Book Chesapeake Tee Time</a>
        </div>
      </div>
      <div class="course-card" style="text-align:center;">
        <div class="course-img" style="background:linear-gradient(135deg,#2d6a4f,#52b788);">
          <span class="course-img-icon">🏌️</span>
          <div class="course-img-overlay"></div>
          <span class="course-img-label">Honey Bee Golf Club</span>
        </div>
        <div class="course-body">
          <p>Book your tee time at Honey Bee Golf Club online through our booking system.</p>
          <a href="https://honey-bee-golf-club.book.teeitup.golf/?course=10310" target="_blank" class="btn-gold" style="display:block;text-align:center;">Book Honey Bee Tee Time</a>
        </div>
      </div>
    </div>

    <div class="tee-times-wrap">
      <p style="text-align:center;color:var(--gray);margin-bottom:16px;">
        <a href="https://go.teeitup.golf/12814" target="_blank" rel="noreferrer noopener" style="color:var(--green);font-weight:600;">If you have issues booking your tee time, click here to open in a new window →</a>
      </p>
      <iframe id="fcontent" scrolling="yes" src="https://go.teeitup.golf/12814" height="1600" frameborder="0" align="middle" title="Tee Time Booking"></iframe>
    </div>
  </div>
</section>

<?php include '../includes/footer.php'; ?>
