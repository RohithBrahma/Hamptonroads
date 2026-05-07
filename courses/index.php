<?php
$base  = '../';
$page  = 'courses';
$title = 'Courses';
$desc  = 'Explore our two championship golf courses – Chesapeake Golf Club and Honey Bee Golf Club in Virginia Beach, VA.';
include '../includes/header.php';
?>

<style>
.courses-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
    gap: 32px;
    align-items: stretch;
}

.course-card {
    border-radius: 8px;
    overflow: hidden;
    box-shadow: var(--shadow);
    transition: transform .3s, box-shadow .3s;
    background: var(--white);
    min-height: 350px;
    display: flex;
    flex-direction: column;
}

.course-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 40px rgba(0, 0, 0, .18);
}

.course-img {
    height: 300px;
    position: relative;
    overflow: hidden;
    background: linear-gradient(135deg, var(--green), var(--green2));
    display: flex;
    align-items: center;
    justify-content: center;
}

.course-img-icon {
    font-size: 5rem;
    opacity: .3;
}

.course-img-overlay {
    position: absolute;
    inset: 0;
    background: linear-gradient(to top, rgba(0, 0, 0, .6) 0%, transparent 60%);
}

.course-img-label {
    position: absolute;
    bottom: 16px;
    left: 20px;
    color: var(--white);
    font-family: 'Playfair Display', serif;
    font-size: 1.4rem;
    font-weight: 700;
}

.course-body {
    padding: 24px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.course-body p {
    color: var(--gray);
    line-height: 1.6;
    margin-bottom: 20px;
    font-size: .95rem;
}

.course-links {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
    margin-top: auto;
}

.btn-green,
.btn-gold {
    padding: 10px 22px;
    border-radius: var(--radius);
    font-size: .85rem;
    font-weight: 600;
    display: inline-block;
    text-align: center;
}

.btn-green {
    background: var(--green);
    color: var(--white);
}

.btn-green:hover {
    background: var(--green2);
}

.btn-gold {
    background: var(--gold);
    color: var(--dark);
    font-weight: 700;
}

.btn-gold:hover {
    background: var(--gold2);
}

@media (max-width: 480px) {

  .courses-grid {
    grid-template-columns: 1fr;
    gap: 24px;
  }

  .course-card {
    border-radius: 16px;
    overflow: hidden;
  }

  .course-body {
    padding: 22px 18px 20px;
  }

  .course-body p {
    font-size: 22px;
    line-height: 1.2;
    font-weight: 700;
    color: #0f6b82;
    margin-bottom: 18px;
    letter-spacing: -0.4px;
    text-align: left;
  }

  .course-links {
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  .course-links a {
    width: 100%;
    text-align: center;
    padding: 15px;
    border-radius: 10px;
    font-size: 15px;
    font-weight: 700;
    color: #fff;
  }

    .course-img{
    height: 200px;
    /* object-fit: cover; */
  }

}

.course-body p {
    font-size: 28px;
    font-weight: 700;
    line-height: 1.3;
    color: #1f6f78;
}

.gx-slider {
    flex: 1;
    overflow: hidden;
}

.gx-track {
    display: flex;
    height: 100%;
}

.gx-track img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    flex-shrink: 0;
}

</style>

<div class="page-hero">
  <h1>Our Golf Courses</h1>
  <p>Two premier courses in the Hampton Roads area</p>
  <div class="breadcrumb"><a href="../index.php">Home</a> <span>/</span> <span>Courses</span></div>
</div>

<div class="page-layout">
  <main class="page-content">
    <h1>Courses</h1>
    <p>Hampton Roads Golf Clubs is proud to offer two exceptional golf courses in the Virginia Beach area. Whether you're a seasoned golfer or just starting out, our courses provide a memorable experience for all skill levels.</p>

<section class="section" style="background:#fff;">
    <div class="section-inner">
        <div class="section-header">
            <span class="section-tag">Our Courses</span>
            <h2>Two World-Class Golf Courses</h2>
            <p>Enjoy exceptional golf at two distinct courses, each offering a unique and memorable experience for
                players of all skill levels.</p>
            <div class="divider"></div>
        </div>
        <div class="courses-grid">
            <div class="course-card">
                <div class="course-img">

                    <div class="gx-slider">
                        <div class="gx-track">
                            <!-- <img src="wp-content/uploads/sites/7042/2018/06/Chesapeake_new_1.png">
                            <img src="wp-content/uploads/sites/7042/2018/06/Chesapeake_new_2.png">
                            <img src="wp-content/uploads/sites/7042/2018/06/Chesapeake_new_3.png"> -->
                            <img src="<?= $base ?>wp-content/uploads/sites/7042/2018/06/Chesapeake_new_1.png">
                            <img src="<?= $base ?>wp-content/uploads/sites/7042/2018/06/Chesapeake_new_2.png">
                            <img src="<?= $base ?>wp-content/uploads/sites/7042/2018/06/Chesapeake_new_3.png">

                            <img src="<?= $base ?>wp-content/uploads/sites/7042/2018/06/Chesapeake_new_1.png">
                            <img src="<?= $base ?>wp-content/uploads/sites/7042/2018/06/Chesapeake_new_2.png">
                            <img src="<?= $base ?>wp-content/uploads/sites/7042/2018/06/Chesapeake_new_3.png">
                        </div>
                    </div>

                    <!-- <span class="course-img-label">Chesapeake Golf Club</span> -->
                </div>
                <div class="course-body">
                    <p>Chesapeake Golf Club</p>
                    <!-- <p>A premier 18-hole golf course located in the Hampton Roads area, offering a challenging and scenic round of golf for players of all abilities.</p> -->
                    <div class="course-links">
                        <a href="http://www.chesapeakegolfclub.com/" target="_blank" class="btn-green">Visit Website</a>
                        <a href="https://chesapeake-golf-club.book.teeitup.golf/?course=10303" target="_blank"
                            class="btn-gold">Book Tee Time</a>
                    </div>
                </div>
            </div>
            <div class="course-card">
                <div class="course-img" style="background:linear-gradient(135deg,#2d6a4f,#52b788);">

                    <div class="gx-slider">
                        <div class="gx-track">
                            <img src="<?= $base ?>wp-content/uploads/sites/7042/2018/06/HoneyBee_new_1.png">
                            <img src="<?= $base ?>wp-content/uploads/sites/7042/2018/06/HoneyBee_new_2.png">
                            <img src="<?= $base ?>wp-content/uploads/sites/7042/2018/06/HoneyBee_new_4.png">

                            <img src="<?= $base ?>wp-content/uploads/sites/7042/2018/06/HoneyBee_new_1.png">
                            <img src="<?= $base ?>wp-content/uploads/sites/7042/2018/06/HoneyBee_new_2.png">
                            <img src="<?= $base ?>wp-content/uploads/sites/7042/2018/06/HoneyBee_new_4.png">
                        </div>
                    </div>


                    <!-- <span class="course-img-label">Honey Bee Golf Club</span> -->

                </div>
                <div class="course-body">
                    <!-- <p>An 18-hole public golf course known for its beautiful fairways and welcoming atmosphere, perfect for a great day on the links.</p> -->
                    <p class=" font-weight-bold">Honey Bee Golf Club</p>
                    <div class="course-links">
                        <a href="http://www.honeybeegolf.com/" target="_blank" class="btn-green">Visit Website</a>
                        <a href="https://honey-bee-golf-club.book.teeitup.golf/?course=10310" target="_blank"
                            class="btn-gold">Book Tee Time</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    <div style="margin-top:40px;padding:28px;background:var(--light);border-radius:8px;border-left:4px solid var(--gold);">
      <h3 style="margin-top:0;">Associate Membership – 2 Courses, 1 Price!</h3>
      <p>Become an Associate Member and enjoy reduced rates at both courses for just $299/year. <a href="../membership/index.php">Learn more about membership →</a></p>
    </div>
  </main>

  <!-- <?php include '../includes/sidebar.php'; ?> -->
</div>

<?php include '../includes/footer.php'; ?>
