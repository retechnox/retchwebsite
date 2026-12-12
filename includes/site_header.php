<?php
$activeNav = $activeNav ?? '';
?>
    <!-- Top Announcement Bar -->
    <div class="rtx-announcement">
        <span class="live-dot"></span>
        New Internships, Workshops &amp; Live Tech Batches Open
        <a href="upcoming_events.php">Check Upcoming Event Dates <i class="fas fa-arrow-right"></i></a>
    </div>

    <!-- Header / Navbar -->
    <nav class="rtx-navbar" id="mainNavbar">
        <a href="index.php" class="rtx-brand">
            <div class="rtx-brand-mark">
                <img src="img/rtx.png?v=2" alt="Retechnox RTX Logo">
            </div>
            <div class="rtx-brand-text">
                <span class="rtx-brand-name">RETECHNOX</span>
                <span class="rtx-brand-sub">Technologies LLP</span>
            </div>
        </a>

        <div class="rtx-nav-links">
            <a href="index.php" class="<?php echo $activeNav === 'index.php' ? 'active-link' : ''; ?>">Home</a>
            <a href="about.php" class="<?php echo $activeNav === 'about.php' ? 'active-link' : ''; ?>">About Us</a>
            <a href="all_internship.php" class="<?php echo $activeNav === 'all_internship.php' ? 'active-link' : ''; ?>">Internship</a>
            <a href="all_work.php" class="<?php echo $activeNav === 'all_work.php' ? 'active-link' : ''; ?>">Workshops &amp; Events</a>
            <a href="all_tut.php" class="<?php echo $activeNav === 'all_tut.php' ? 'active-link' : ''; ?>">Tuitions</a>
            <a href="upcoming_events.php" class="<?php echo $activeNav === 'upcoming_events.php' ? 'active-link' : ''; ?>">Upcoming Dates <span class="nav-badge-new">Live</span></a>
            <a href="https://wa.me/+916238795437" class="nav-cta">
                <i class="fab fa-whatsapp"></i> Contact Us
            </a>
            <button type="button" class="nav-social-btn" onclick="openRtxSocialModal()" aria-label="Official Social Media &amp; Connect" title="Follow &amp; Connect With Retechnox">
                <i class="fas fa-share-alt"></i>
            </button>
        </div>

        <div class="nav-mobile-actions">
            <button type="button" class="nav-social-btn" onclick="openRtxSocialModal()" aria-label="Official Social Media &amp; Connect" title="Follow &amp; Connect With Retechnox">
                <i class="fas fa-share-alt"></i>
            </button>
            <button class="nav-toggle" type="button" aria-label="Open menu" onclick="openNav()">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- Mobile Overlay Menu -->
    <div id="myNav" class="mobile-overlay">
        <button class="close-btn" type="button" aria-label="Close menu" onclick="closeNav()">&times;</button>
        <div class="mobile-overlay-content">
            <a href="index.php" onclick="closeNav()">Home</a>
            <a href="about.php" onclick="closeNav()">About Us</a>
            <a href="all_internship.php">Internship</a>
            <a href="all_work.php">Workshops &amp; Events</a>
            <a href="all_tut.php">Tuitions</a>
            <a href="upcoming_events.php">Upcoming Dates</a>
            <a href="javascript:void(0)" onclick="closeNav(); openRtxSocialModal();">Social Media</a>
            <a href="https://wa.me/+916238795437">Contact Us</a>
            <div class="social-icons-mobile">
                <a href="https://chat.whatsapp.com/FD814OHDdKtD0sqhte3KRT" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                <a href="http://www.instagram.com/retechnox" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="http://linkedin.com/company/retechnox-technologies" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
    </div>
