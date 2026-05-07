<?php
$base  = '../';
$page  = 'tournaments';
$title = 'Tournaments';
$desc  = 'Host your next golf tournament or corporate event at Hampton Roads Golf Clubs in Virginia Beach, VA.';
include '../includes/header.php';
?>

<div class="page-hero">
  <h1>Tournaments &amp; Events</h1>
  <p>Host your next golf event with us</p>
  <div class="breadcrumb"><a href="../index.php">Home</a> <span>/</span> <span>Tournaments</span></div>
</div>

<section class="section" style="background:#fff;">
  <div class="section-inner">
    <div class="tournament-content">
      <div class="tournament-text">
        <span class="section-tag">Golf Events</span>
        <h2>Make Your Next Event Unforgettable</h2>
        <p>Looking for a venue to host your next big event? Let Hampton Roads Golf treat you like a member for the day! With courses centrally located in the Hampton Roads area, we can host groups of various sizes for every occasion.</p>
        <p>To discover more about having your next golf event at one of our courses, please fill out the inquiry form and we will gladly assist you in the planning process.</p>
        <ul class="tournament-features">
          <li><span class="icon">🏆</span> Charity Tournaments</li>
          <li><span class="icon">🤝</span> Corporate Events &amp; Outings</li>
          <li><span class="icon">⛳</span> Leisure Group Outings</li>
          <li><span class="icon">🎉</span> Special Occasions</li>
          <li><span class="icon">📋</span> Full Event Planning Assistance</li>
          <li><span class="icon">🍽️</span> Catering &amp; Hospitality Options</li>
        </ul>
        <div style="padding:20px;background:var(--light);border-radius:8px;border-left:4px solid var(--gold);">
          <strong style="color:var(--green);">Two Course Options:</strong>
          <p style="margin-top:8px;color:var(--gray);">Choose from Chesapeake Golf Club or Honey Bee Golf Club — or book both for a multi-course event!</p>
        </div>
      </div>

      <div class="tournament-form">
        <h3>Tournament Inquiry Form</h3>
        <form method="post" action="../process/contact-save.php">
          <input type="hidden" name="form_type" value="tournament">
          <div class="form-row">
            <div class="form-group">
              <label for="t_name">Name *</label>
              <input type="text" id="t_name" name="name" required>
            </div>
            <div class="form-group">
              <label for="t_email">Email *</label>
              <input type="email" id="t_email" name="email" required>
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label for="t_org">Organization</label>
              <input type="text" id="t_org" name="organization">
            </div>
            <div class="form-group">
              <label for="t_phone">Phone</label>
              <input type="text" id="t_phone" name="phone">
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label for="t_players">Approx. Number of Players</label>
              <input type="text" id="t_players" name="players">
            </div>
            <div class="form-group">
              <label for="t_date">Approx. Date of Event</label>
              <input type="date" id="t_date" name="event_date">
            </div>
          </div>
          <div class="form-group">
            <label>Course Interested In</label>
            <div class="checkbox-group">
              <label><input type="checkbox" name="courses[]" value="Honey Bee"> Honey Bee</label>
              <label><input type="checkbox" name="courses[]" value="Chesapeake"> Chesapeake</label>
            </div>
          </div>
          <div class="form-group">
            <label for="t_subject">Subject</label>
            <input type="text" id="t_subject" name="subject">
          </div>
          <div class="form-group">
            <label for="t_message">Message</label>
            <textarea id="t_message" name="message"></textarea>
          </div>
          <div class="form-group">
            <label><input type="checkbox" name="email_list" value="yes"> Please include me on future emails</label>
          </div>
          <input type="text" name="website" style="display:none">
          <button type="submit" class="btn-submit">Submit Inquiry</button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php include '../includes/footer.php'; ?>
