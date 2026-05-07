<?php
$base  = '../';
$page  = 'rates';
$title = 'Rates';
$desc  = 'Golf rates for Chesapeake Golf Club and Honey Bee Golf Club in Virginia Beach, VA.';
include '../includes/header.php';
?>

<div class="page-hero">
  <h1>Golf Rates</h1>
  <p>Competitive pricing at both of our courses</p>
  <div class="breadcrumb"><a href="../index.php">Home</a> <span>/</span> <span>Rates</span></div>
</div>

<div class="page-layout">
  <main class="page-content">
    <h1>Rates</h1>
    <p>For the most up-to-date pricing at each of our courses, please visit the individual course websites below. Both courses offer competitive rates for all golfers.</p>

    <div class="rates-grid" style="margin-top:32px;">
      <div class="rate-card">
        <div class="rate-card-header">
          <h3>⛳ Chesapeake Golf Club</h3>
        </div>
        <div class="rate-card-body">
          <p>View the full, current rate schedule for Chesapeake Golf Club including weekday, weekend, twilight, and senior rates.</p>
          <a href="http://www.chesapeakegolfclub.com/course/rates/" target="_blank" rel="noopener noreferrer" class="btn-green">View Chesapeake Rates</a>
        </div>
      </div>

      <div class="rate-card">
        <div class="rate-card-header" style="background:var(--green2);">
          <h3>🏌️ Honey Bee Golf Club</h3>
        </div>
        <div class="rate-card-body">
          <p>View the full, current rate schedule for Honey Bee Golf Club including weekday, weekend, twilight, and senior rates.</p>
          <a href="http://www.honeybeegolf.com/rates/" target="_blank" rel="noopener noreferrer" class="btn-green">View Honey Bee Rates</a>
        </div>
      </div>
    </div>

    <div style="margin-top:40px;padding:28px;background:var(--light);border-radius:8px;border-left:4px solid var(--gold);">
      <h3 style="margin-top:0;">Save More with an Associate Membership</h3>
      <p>As an Associate Member ($299/year), you'll enjoy reduced rates at both courses, "All You Can Play" Monday–Thursday, and 20% off merchandise.</p>
      <a href="../membership/index.php" style="margin-top:12px;display:inline-block;" class="btn-gold">Learn About Membership</a>
    </div>
  </main>

  <?php include '../includes/sidebar.php'; ?>
</div>

<?php include '../includes/footer.php'; ?>
