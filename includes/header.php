<?php
$base = isset($base) ? $base : '';
$page = isset($page) ? $page : '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
    <title><?= isset($title) ? htmlspecialchars($title).' – ' : '' ?>Hampton Roads Golf Clubs</title>
    <meta name="description"
        content="<?= isset($desc) ? htmlspecialchars($desc) : 'Hampton Roads Golf Clubs – Chesapeake Golf Club & Honey Bee Golf Club, Virginia Beach, VA' ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="<?= $base ?>assets/style.css">

    <style>

/* 
.mobile-overlay {
    position: fixed;
    inset: 0;
    width: 100%;
    height: 100dvh;
    background: rgba(0, 0, 0, 0.45);
    backdrop-filter: blur(3px);
    -webkit-backdrop-filter: blur(3px);
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.3s ease, visibility 0.3s ease;
    z-index: 9998;
}

.mobile-overlay.active {
    opacity: 1;
    visibility: visible;
}

    .mobile-drawer {
        position: fixed;
        top: 0;
        right: -100%;
        width: 100%;
        max-width: 380px;
        height: 100vh;
        background: #ffffff;
        z-index: 9999;
        transition: right 0.35s ease;
        overflow-y: auto;
        box-shadow: -8px 0 30px rgba(0, 0, 0, 0.12);
    }

    .mobile-drawer.active {
        right: 0;
    }

    .mobile-drawer-inner {
        padding: 24px 18px 40px;
        display: flex;
        flex-direction: column;
        min-height: 100%;
    }

    .mobile-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 30px;
    }

    .mobile-logo {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 22px;
        font-weight: 700;
        color: #0f172a;
    }

    .mobile-logo i {
        color: #15803d;
    }

    .mobile-close {
        width: 42px;
        height: 42px;
        border: 0;
        border-radius: 50%;
        background: #f1f5f9;
        color: #0f172a;
        font-size: 18px;
        cursor: pointer;
        transition: 0.3s ease;
    }

    .mobile-close:hover {
        background: #15803d;
        color: #ffffff;
    }

    .mobile-nav-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .mobile-nav-list li {
        margin-bottom: 8px;
    }

    .mob-link {
        width: 100%;
        border: 0;
        background: transparent;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 15px 16px;
        border-radius: 12px;
        text-decoration: none;
        color: #1e293b;
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s ease;
    }

    .mob-link:hover,
    .mob-active,
    .mob-toggle.active {
        background: #f1f5f9;
        color: #15803d;
    }

    .mob-sub {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.35s ease;
        padding-left: 14px;
    }

    .mob-open .mob-sub {
        margin-top: 8px;
    }


    .mob-sub.active {
        display: block;
    }

    .mob-sub li {
        margin-bottom: 8px;
    }

    .mob-sub li a {
        display: block;
        padding: 12px 14px;
        border-radius: 10px;
        background: #f8fafc;
        color: #475569;
        text-decoration: none;
        font-size: 14px;
        transition: 0.3s ease;
    }

    .mob-sub li a:hover {
        background: #e2e8f0;
        color: #15803d;
    }

    .mob-chevron {
        transition: transform 0.3s ease;
    }

    .mob-toggle.active .mob-chevron {
        transform: rotate(180deg);
    }

    .mob-book-btn {
        margin-top: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #15803d;
        color: #ffffff;
        text-decoration: none;
        padding: 16px;
        border-radius: 14px;
        font-size: 15px;
        font-weight: 700;
        transition: 0.3s ease;
    }

    .mob-book-btn:hover {
        background: #166534;
    }

    @media (max-width: 480px) {

        .mobile-drawer {
            max-width: 100%;
        }

        .mobile-logo {
            font-size: 20px;
        }

        .mob-link {
            font-size: 14px;
            padding: 14px;
        }

        .mob-sub li a {
            font-size: 13px;
        }

    } */

    *{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial,sans-serif;
}

.golf-mobile-header{
    position:sticky;
    top:0;
    left:0;
    width:100%;
    background:#01281d;
    z-index:1000;
    border-bottom:1px solid rgba(255,255,255,0.08);
}

.golf-mobile-container{
    height:74px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:0 16px;
}

.golf-mobile-logo img{
    width:120px;
    display:block;
}

.golf-mobile-actions{
    display:flex;
    align-items:center;
    gap:12px;
}

.golf-book-btn{
    height:42px;
    padding:0 16px;
    border-radius:8px;
    background:#9d8234;
    color:#000;
    text-decoration:none;
    display:flex;
    align-items:center;
    gap:8px;
    font-size:13px;
    font-weight:700;
}

.golf-hamburger{
    width:44px;
    height:44px;
    border:0;
    background:transparent;
    display:flex;
    flex-direction:column;
    justify-content:center;
    align-items:center;
    gap:5px;
    cursor:pointer;
}

.golf-hamburger span{
    width:24px;
    height:2px;
    background:#ffffff;
    border-radius:20px;
    transition:0.3s ease;
}

.golf-hamburger.active span:nth-child(1){
    transform:translateY(7px) rotate(45deg);
}

.golf-hamburger.active span:nth-child(2){
    opacity:0;
}

.golf-hamburger.active span:nth-child(3){
    transform:translateY(-7px) rotate(-45deg);
}

.golf-overlay{
    position:fixed;
    inset:0;
    background:rgba(0,0,0,0.45);
    backdrop-filter:blur(3px);
    -webkit-backdrop-filter:blur(3px);
    opacity:0;
    visibility:hidden;
    transition:0.3s ease;
    z-index:9998;
}

.golf-overlay.active{
    opacity:1;
    visibility:visible;
}

.golf-drawer{
    position:fixed;
    top:0;
    right:-100%;
    width:100%;
    max-width:380px;
    height:100dvh;
    background:#ffffff;
    z-index:9999;
    transition:right 0.35s ease;
    overflow-y:auto;
}

.golf-drawer.active{
    right:0;
}

.golf-drawer-inner{
    min-height:100%;
    display:flex;
    flex-direction:column;
    padding:24px 18px 30px;
    background: linear-gradient(90deg, #1b4332, #1f5a44);
}

.golf-drawer-top{
    display:flex;
    align-items:center;
    justify-content:space-between;
    margin-bottom:28px;
    /* background: linear-gradient(90deg, #1b4332, #1f5a44); */

}

.golf-drawer-top img{
    width:130px;
}

.golf-close{
    width:42px;
    height:42px;
    border-radius:50%;
    border:0;
    background:#f1f5f9;
    cursor:pointer;
    font-size:18px;
}

.golf-menu-wrapper{
    display:flex;
    flex-direction:column;
    gap:10px;
}

.golf-link,
.golf-dropdown-btn{
    width:100%;
    border:0;
    background:#f8fafc;
    border-radius:14px;
    padding:16px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    text-decoration:none;
    color:#0f172a;
    font-size:15px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s ease;
}

.golf-link:hover,
.golf-dropdown-btn:hover,
.active-link{
    background:#e8f0ec;
    color:#0d5c3b;
}

.golf-submenu{
    max-height:0;
    overflow:hidden;
    transition:max-height 0.35s ease;
    padding-left:14px;
}

.golf-submenu a{
    display:block;
    padding:13px 14px;
    margin-top:8px;
    border-radius:12px;
    background:#ffffff;
    border:1px solid #e2e8f0;
    text-decoration:none;
    color:#475569;
    font-size:14px;
    transition:0.3s ease;
}

.golf-submenu a:hover{
    background:#f1f5f9;
    color:#0d5c3b;
}

.golf-dropdown.active .golf-submenu{
    margin-top:8px;
}

.golf-arrow{
    transition:0.3s ease;
}

.golf-dropdown.active .golf-arrow{
    transform:rotate(180deg);
}

.golf-bottom{
    margin-top:auto;
    padding-top:24px;
}

.golf-bottom-btn{
    width:100%;
    height:52px;
    border-radius:14px;
    background:#01281d;
    color:#ffffff;
    text-decoration:none;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:15px;
    font-weight:700;
}

@media(max-width:480px){

    .golf-mobile-container{
        height:68px;
        padding:0 14px;
    }

    .golf-mobile-logo img{
        width:100px;
    }

    .golf-book-btn{
        height:40px;
        padding:0 14px;
        font-size:12px;
    }

    .golf-drawer{
        max-width:100%;
    }

}

    </style>
</head>

<body>

<!-- MAIN HEADER -->
    <header class="site-header" id="siteHeader">
        <div class="header-inner">

            <!-- LOGO -->
            <a href="<?= $base ?>index.php" class="logo">
                <div class="logo-icon-wrap">
                    <img src="<?= $base ?>wp-content/uploads/sites/7042/2023/05/cropped-Hampton-Roads_logo2.png"
                        alt="Hampton Roads Golf Clubs"
                        onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                    <div class="logo-fallback" style="display:none;">
                        <i class="fa-solid fa-golf-ball-tee"></i>
                    </div>
                </div>
                <!-- <div class="logo-text">
        <span class="logo-name">Hampton Roads Golf</span>
        <span class="logo-sub">Virginia Beach, VA</span>
      </div> -->
            </a>

            <!-- DESKTOP NAV -->
            <nav class="main-nav" id="mainNav" aria-label="Main navigation">
                <ul class="nav-list">

                    <li class="nav-item <?= $page==='home'?'active':'' ?>">
                        <a href="<?= $base ?>index.php" class="nav-link">Home</a>
                    </li>

                    <li class="nav-item has-dropdown <?= $page==='tee-times'?'active':'' ?>">
                        <a href="#" class="nav-link nav-link-drop" aria-haspopup="true" aria-expanded="false">
                            Tee Times
                            <svg class="chevron" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                <path d="M2 4L6 8L10 4" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </a>
                        <ul class="dropdown">
                            <li><a href="https://chesapeake-golf-club.book.teeitup.golf/?course=10303" target="_blank">
                                    <span class="drop-text"><strong>Chesapeake</strong></span>
                                </a></li>
                            <li><a href="https://honey-bee-golf-club.book.teeitup.golf/?course=10310" target="_blank">
                                    <span class="drop-text"><strong>Honey Bee</strong></span>
                                </a></li>
                        </ul>
                    </li>

                    <li class="nav-item has-dropdown <?= $page==='courses'?'active':'' ?>">
                        <a href="<?= $base ?>courses/index.php" class="nav-link nav-link-drop" aria-haspopup="true"
                            aria-expanded="false">
                            Courses
                            <svg class="chevron" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                <path d="M2 4L6 8L10 4" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </a>
                        <ul class="dropdown">
                            <li><a href="http://www.chesapeakegolfclub.com/" target="_blank">
                                    <span class="drop-text"><strong>Chesapeake Golf Club</strong></span>
                                </a></li>
                            <li><a href="http://www.honeybeegolf.com/" target="_blank">
                                    <span class="drop-text"><strong>Honey Bee Golf Club</strong></span>
                                </a></li>
                        </ul>
                    </li>

                    <li class="nav-item <?= $page==='membership'?'active':'' ?>">
                        <a href="<?= $base ?>membership/index.php" class="nav-link">Memberships</a>
                    </li>

                    <li class="nav-item <?= $page==='tournaments'?'active':'' ?>">
                        <a href="<?= $base ?>tournaments/index.php" class="nav-link">Tournaments</a>
                    </li>

                    <li class="nav-item has-dropdown <?= $page==='rates'?'active':'' ?>">
                        <a href="<?= $base ?>rates/index.php" class="nav-link nav-link-drop" aria-haspopup="true"
                            aria-expanded="false">
                            Rates
                            <svg class="chevron" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                <path d="M2 4L6 8L10 4" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </a>
                        <ul class="dropdown">
                            <li><a href="http://www.chesapeakegolfclub.com/course/rates/" target="_blank">
                                    <span class="drop-text"><strong>Chesapeake Rates</strong></span>
                                </a></li>
                            <li><a href="http://www.honeybeegolf.com/rates/" target="_blank">
                                    <span class="drop-text"><strong>Honey Bee Rates</strong></span>
                                </a></li>
                        </ul>
                    </li>

                    <li class="nav-item <?= $page==='contact'?'active':'' ?>">
                        <a href="<?= $base ?>contact-us/index.php" class="nav-link">Contact</a>
                    </li>

                </ul>
            </nav>

            <!-- BOOK BUTTON + HAMBURGER -->
<button class="golf-hamburger" id="golfHamburger">

    <span></span>
    <span></span>
    <span></span>

</button>

        </div><!-- /header-inner -->

       <!-- MOBILE OVERLAY -->
<div class="golf-overlay" id="golfOverlay"></div>

<!-- MOBILE DRAWER -->
<div class="golf-drawer" id="golfDrawer">

    <div class="golf-drawer-inner">

        <div class="golf-drawer-top">

            <a href="<?= $base ?>index.php" class="golf-drawer-logo">

                <img src="<?= $base ?>wp-content/uploads/sites/7042/2023/05/cropped-Hampton-Roads_logo2.png"
                    alt="Hampton Roads Golf Clubs">
                <!-- <h2>Hampton Roads Golf Clubs</h2> -->

            </a>

            <button class="golf-close" id="golfClose">
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <div class="golf-menu-wrapper">

            <a href="<?= $base ?>index.php"
                class="golf-link <?= $page==='home'?'active-link':'' ?>">
                Home
            </a>

            <div class="golf-dropdown">

                <button class="golf-dropdown-btn">

                    <span>Tee Times</span>

                    <svg class="golf-arrow" width="14" height="14" viewBox="0 0 12 12" fill="none">
                        <path d="M2 4L6 8L10 4"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"/>
                    </svg>

                </button>

                <div class="golf-submenu">

                    <a href="https://chesapeake-golf-club.book.teeitup.golf/?course=10303" target="_blank">
                        Chesapeake Tee Times
                    </a>

                    <a href="https://honey-bee-golf-club.book.teeitup.golf/?course=10310" target="_blank">
                        Honey Bee Tee Times
                    </a>

                </div>

            </div>

            <div class="golf-dropdown">

                <button class="golf-dropdown-btn">

                    <span>Courses</span>

                    <svg class="golf-arrow" width="14" height="14" viewBox="0 0 12 12" fill="none">
                        <path d="M2 4L6 8L10 4"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"/>
                    </svg>

                </button>

                <div class="golf-submenu">

                    <a href="<?= $base ?>courses/index.php">
                        All Courses
                    </a>

                    <a href="http://www.chesapeakegolfclub.com/" target="_blank">
                        Chesapeake Golf Club
                    </a>

                    <a href="http://www.honeybeegolf.com/" target="_blank">
                        Honey Bee Golf Club
                    </a>

                </div>

            </div>

            <a href="<?= $base ?>membership/index.php"
                class="golf-link <?= $page==='membership'?'active-link':'' ?>">
                Memberships
            </a>

            <a href="<?= $base ?>tournaments/index.php"
                class="golf-link <?= $page==='tournaments'?'active-link':'' ?>">
                Tournaments
            </a>

            <div class="golf-dropdown">

                <button class="golf-dropdown-btn">

                    <span>Rates</span>

                    <svg class="golf-arrow" width="14" height="14" viewBox="0 0 12 12" fill="none">
                        <path d="M2 4L6 8L10 4"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"/>
                    </svg>

                </button>

                <div class="golf-submenu">

                    <a href="<?= $base ?>rates/index.php">
                        All Rates
                    </a>

                    <a href="http://www.chesapeakegolfclub.com/course/rates/" target="_blank">
                        Chesapeake Rates
                    </a>

                    <a href="http://www.honeybeegolf.com/rates/" target="_blank">
                        Honey Bee Rates
                    </a>

                </div>

            </div>

            <a href="<?= $base ?>contact-us/index.php"
                class="golf-link <?= $page==='contact'?'active-link':'' ?>">
                Contact Us
            </a>

        </div>

        <!-- <div class="golf-bottom">

            <a href="https://honey-bee-golf-club.book.teeitup.golf/?course=10310"
                target="_blank"
                class="golf-bottom-btn">

                Book A Tee Time

            </a>

        </div> -->

    </div>

</div>

    </header>

    <!-- <script>
    (function() {

        var ham = document.getElementById('hamburger');
        var drawer = document.getElementById('mobileDrawer');
        var overlay = document.getElementById('drawerOverlay');
        var header = document.getElementById('siteHeader');
        var mobileClose = document.getElementById('mobileClose');

        function toggleDrawer(open) {

            ham.setAttribute('aria-expanded', open);
            drawer.setAttribute('aria-hidden', !open);

            ham.classList.toggle('is-open', open);
            drawer.classList.toggle('is-open', open);
            overlay.classList.toggle('is-open', open);

            document.body.style.overflow = open ? 'hidden' : '';

        }

        ham.addEventListener('click', function() {

            toggleDrawer(!drawer.classList.contains('is-open'));

        });

        overlay.addEventListener('click', function() {

            toggleDrawer(false);

        });

        if (mobileClose) {

            mobileClose.addEventListener('click', function() {

                toggleDrawer(false);

            });

        }

        document.querySelectorAll('.mob-toggle').forEach(function(btn) {

            btn.addEventListener('click', function() {

                var li = btn.closest('.mob-has-sub');
                var sub = li.querySelector('.mob-sub');
                var open = li.classList.contains('mob-open');

                document.querySelectorAll('.mob-has-sub.mob-open').forEach(function(el) {

                    el.classList.remove('mob-open');

                    el.querySelector('.mob-sub').style.maxHeight = '0';

                    el.querySelector('.mob-toggle').setAttribute('aria-expanded', 'false');

                });

                if (!open) {

                    li.classList.add('mob-open');

                    sub.style.maxHeight = sub.scrollHeight + 'px';

                    btn.setAttribute('aria-expanded', 'true');

                }

            });

        });

        window.addEventListener('scroll', function() {

            header.classList.toggle('scrolled', window.scrollY > 10);

        });

        window.addEventListener('resize', function() {

            if (window.innerWidth > 1024) {

                toggleDrawer(false);

            }

        });

    })();
    </script> -->

    <!-- test 3  -->

<script>
const golfHamburger = document.getElementById('golfHamburger');
const golfDrawer = document.getElementById('golfDrawer');
const golfOverlay = document.getElementById('golfOverlay');
const golfClose = document.getElementById('golfClose');

function openGolfDrawer() {

    golfDrawer.classList.add('active');
    golfOverlay.classList.add('active');
    golfHamburger.classList.add('active');

    document.body.style.overflow = 'hidden';

}

function closeGolfDrawer() {

    golfDrawer.classList.remove('active');
    golfOverlay.classList.remove('active');
    golfHamburger.classList.remove('active');

    document.body.style.overflow = '';

}

golfHamburger.addEventListener('click', () => {

    if(golfDrawer.classList.contains('active')){

        closeGolfDrawer();

    }else{

        openGolfDrawer();

    }

});

golfClose.addEventListener('click', closeGolfDrawer);

golfOverlay.addEventListener('click', closeGolfDrawer);

document.querySelectorAll('.golf-dropdown-btn').forEach(button => {

    button.addEventListener('click', function(){

        const parent = this.closest('.golf-dropdown');
        const submenu = parent.querySelector('.golf-submenu');

        parent.classList.toggle('active');

        if(parent.classList.contains('active')){

            submenu.style.maxHeight = submenu.scrollHeight + 'px';

        }else{

            submenu.style.maxHeight = null;

        }

    });

});
</script>