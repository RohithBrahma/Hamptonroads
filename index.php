<?php
$base  = '';
$page  = 'home';
$title = 'Welcome';
$desc  = 'Hampton Roads Golf Clubs – Chesapeake Golf Club & Honey Bee Golf Club, Virginia Beach, VA';
include 'includes/header.php';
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

/* @media (max-width: 768px) {
    .courses-grid {
        grid-template-columns: 1fr;
        gap: 18px;
        padding: 0 12px;
    }

    .course-card {
        max-height: 350px;
    }

    .course-img {
        height: 275px;
    }

    .course-img-label {
        font-size: 1.05rem;
        left: 14px;
        bottom: 12px;
    }

    .course-body {
    max-height: 200px;
        padding: 16px;
    }

    .course-body p {
        font-size: 22px;
        line-height: 1.3;
    }

    .course-links {
        flex-direction: column;
        gap: 10px;
    }

    .btn-green,
    .btn-gold {
        width: 100%;
        padding: 12px;
        font-size: .9rem;
    }
} */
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
  }

    .course-img{
    height: 225px;
    /* object-fit: cover; */
  }
  /* .course-img img {
    height: 200px;
    object-fit: cover;
  } */

}


/* design from wedgecreek  */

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

<!-- HERO -->
<section class="hero">
    <div class="hero-bg"></div>
    <div class="hero-content">
        <span class="hero-badge">Virginia Beach, VA</span>
        <h1>Welcome to<br><span>Hampton Roads</span><br>Golf Clubs</h1>
        <p>Two premier golf courses in the heart of Hampton Roads. Experience world-class golf at Chesapeake Golf Club
            and Honey Bee Golf Club.</p>
        <div class="hero-btns">
            <!-- <a href="https://honey-bee-golf-club.book.teeitup.golf/?course=10310" target="_blank" class="btn-primary">⛳ Book A Tee Time</a> -->
            <a href="courses/index.php" class="btn-outline">Explore Our Courses</a>
        </div>
        <div class="hero-stats">
            <div class="stat">
                <div class="stat-num">2</div>
                <div class="stat-label">Championship Courses</div>
            </div>
            <div class="stat">
                <div class="stat-num">1</div>
                <div class="stat-label">Membership</div>
            </div>
            <div class="stat">
                <div class="stat-num">36</div>
                <div class="stat-label">Holes of Golf</div>
            </div>
            <div class="stat">
                <div class="stat-num">VA</div>
                <div class="stat-label">Virginia Beach</div>
            </div>
        </div>
    </div>
</section>

<!-- COURSES -->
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
                            <img src="wp-content/uploads/sites/7042/2018/06/Chesapeake_new_1.png">
                            <img src="wp-content/uploads/sites/7042/2018/06/Chesapeake_new_2.png">
                            <img src="wp-content/uploads/sites/7042/2018/06/Chesapeake_new_3.png">

                            <img src="wp-content/uploads/sites/7042/2018/06/Chesapeake_new_1.png">
                            <img src="wp-content/uploads/sites/7042/2018/06/Chesapeake_new_2.png">
                            <img src="wp-content/uploads/sites/7042/2018/06/Chesapeake_new_3.png">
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
                            <img src="wp-content/uploads/sites/7042/2018/06/HoneyBee_new_1.png">
                            <img src="wp-content/uploads/sites/7042/2018/06/HoneyBee_new_2.png">
                            <img src="wp-content/uploads/sites/7042/2018/06/HoneyBee_new_4.png">

                            <img src="wp-content/uploads/sites/7042/2018/06/HoneyBee_new_1.png">
                            <img src="wp-content/uploads/sites/7042/2018/06/HoneyBee_new_2.png">
                            <img src="wp-content/uploads/sites/7042/2018/06/HoneyBee_new_4.png">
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



<!-- MEMBERSHIP HIGHLIGHT -->
<section class="section membership-section">
    <div class="section-inner">
        <div class="membership-grid">
            <div class="membership-text">
                <span class="section-tag">Associate Membership</span>
                <h2>2 Courses… 1 Membership!</h2>
                <span class="price-tag">$299 Annual Fee</span>
                <p>Enjoy Special Privileges at TWO Courses For One Low Price! Chesapeake Golf Club &amp; Honey Bee Golf
                    Club.</p>
                <ul class="benefits-list">
                    <li>Privileges may be enjoyed immediately upon application</li>
                    <li>Reduced fees at all courses</li>
                    <li>"All You Can Play" Monday – Thursday</li>
                    <li>20% discount off merchandise purchases</li>
                    <li>Book tee-times up to six days in advance</li>
                    <li>Active duty military deployment pause available</li>
                </ul>
                <a href="membership/index.php" class="btn-green">Learn More About Membership</a>
            </div>
            <div class="membership-table-wrap">
                <h3>Associate Member Reduced Fees</h3>
                <h4 style="color:var(--green);margin-bottom:10px;">Chesapeake Golf Club</h4>
                <table class="rate-table">
                    <thead>
                        <tr>
                            <th>Day</th>
                            <th>Time</th>
                            <th>Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Mon – Thu</td>
                            <td>All Day</td>
                            <td>$20.95</td>
                        </tr>
                        <tr>
                            <td>Fri – Sun &amp; Holidays</td>
                            <td>Open – 12PM</td>
                            <td>$29.95</td>
                        </tr>
                        <tr>
                            <td>Fri – Sun &amp; Holidays</td>
                            <td>12PM – Close</td>
                            <td>$22.95</td>
                        </tr>
                    </tbody>
                </table>
                <hr class="table-divider">
                <h4 style="color:var(--green);margin-bottom:10px;">Honey Bee Golf Club</h4>
                <table class="rate-table">
                    <thead>
                        <tr>
                            <th>Day</th>
                            <th>Time</th>
                            <th>Rate</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Mon – Thu</td>
                            <td>All Day</td>
                            <td>$24.95</td>
                        </tr>
                        <tr>
                            <td>Fri – Sun &amp; Holidays</td>
                            <td>Open – 12PM</td>
                            <td>$34.95</td>
                        </tr>
                        <tr>
                            <td>Fri – Sun &amp; Holidays</td>
                            <td>12PM – Close</td>
                            <td>$24.95</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>

<!-- BOOK BANNER -->
<!-- <div class="book-banner">
  <h2>Ready to Hit the Links?</h2>
  <p>Book your tee time online today at Chesapeake or Honey Bee Golf Club.</p>
  <div class="book-btns">
    <a href="https://chesapeake-golf-club.book.teeitup.golf/?course=10303" target="_blank" class="btn-primary">Chesapeake Tee Times</a>
    <a href="https://honey-bee-golf-club.book.teeitup.golf/?course=10310" target="_blank" class="btn-outline">Honey Bee Tee Times</a>
  </div>
</div> -->

<!-- TOURNAMENTS TEASER -->
<section class="section" style="background:#fff;">
    <div class="section-inner">
        <div class="section-header">
            <span class="section-tag">Events & Tournaments</span>
            <h2>Host Your Next Golf Event With Us</h2>
            <p>Looking for a venue to host your next big event? Let Hampton Roads Golf treat you like a member for the
                day!</p>
            <div class="divider"></div>
        </div>
        <div style="text-align:center;margin-top:16px;">
            <p style="color:var(--gray);max-width:600px;margin:0 auto 28px;line-height:1.7;">With courses centrally
                located in the Hampton Roads area, we can host groups of various sizes for charity tournaments, leisure
                outings, and corporate events.</p>
            <a href="tournaments/index.php" class="btn-green" style="font-size:1rem;padding:14px 36px;">Plan Your
                Tournament</a>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>


<script>
document.querySelectorAll('.gx-track').forEach(track => {
    let index = 0;
    const total = track.children.length / 2;

    setInterval(() => {
        index++;

        track.style.transition = "transform 0.8s ease";
        track.style.transform = `translateX(-${index * 100}%)`;

        if (index === total) {
            setTimeout(() => {
                track.style.transition = "none";
                track.style.transform = "translateX(0)";
                index = 0;
            }, 800);
        }
    }, 3000);
});
</script>