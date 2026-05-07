<?php $base = isset($base) ? $base : ''; ?>
<footer class="site-footer">
  <div class="footer-top">
    <div class="footer-brand">
      <span class="name">⛳ Hampton Roads Golf Clubs</span>
      <p>Serving the Hampton Roads area with two premier golf courses — Chesapeake Golf Club and Honey Bee Golf Club — offering exceptional golf experiences in Virginia Beach, VA.</p>
      <div class="footer-social">
        <a href="https://www.facebook.com/hamptonroadsgolfclubs/" target="_blank" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
        <a href="https://twitter.com/HamptonRoadsGC" target="_blank" aria-label="Twitter"><i class="fa-brands fa-x-twitter"></i></a>
        <a href="https://www.instagram.com/hamptonroadsgolfclubs/" target="_blank" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
      </div>
    </div>

    <div class="footer-col">
      <h4>Quick Links</h4>
      <ul>
        <li><a href="<?= $base ?>index.php">Home</a></li>
        <li><a href="<?= $base ?>courses/index.php">Courses</a></li>
        <li><a href="<?= $base ?>membership/index.php">Memberships</a></li>
        <li><a href="<?= $base ?>tournaments/index.php">Tournaments</a></li>
        <li><a href="<?= $base ?>rates/index.php">Rates</a></li>
        <li><a href="<?= $base ?>contact-us/index.php">Contact Us</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Tee Times</h4>
      <ul>
        <li><a href="https://chesapeake-golf-club.book.teeitup.golf/?course=10303" target="_blank">Chesapeake Tee Times</a></li>
        <li><a href="https://honey-bee-golf-club.book.teeitup.golf/?course=10310" target="_blank">Honey Bee Tee Times</a></li>
        <li><a href="http://www.chesapeakegolfclub.com/" target="_blank">Chesapeake Golf Club</a></li>
        <li><a href="http://www.honeybeegolf.com/" target="_blank">Honey Bee Golf Club</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Contact</h4>
      <p>6660 North High Street,<br>Suite 1E, Worthington, OH 43085</p>
      <p style="margin-top:10px;"><a href="tel:+16146366648" style="color:#888;">+1 (614) 636-6648</a></p>
      <p style="margin-top:6px;"><a href="mailto:info@hamptonroadsgolf.com" style="color:#888;">info@hamptonroadsgolf.com</a></p>
    </div>
  </div>
  <div class="footer-bottom">
    &copy; <?= date('Y') ?> Hampton Roads Golf, a Wedge Creek Golf Company. All Rights Reserved.
  </div>
</footer>
</body>
</html>
