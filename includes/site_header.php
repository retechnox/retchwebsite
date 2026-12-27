<?php
$activeNav = $activeNav ?? '';
?>
    <!-- Top Announcement Bar -->
    <div class="rtx-announcement">
        <span class="live-dot"></span>
        2027 South India's Mega Summer Internship Series (Apr &ndash; Jul) Open
        <a href="summer-internship-2027">Pre-Register Now <i class="fas fa-arrow-right"></i></a>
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
            <a href="upcoming_events.php" class="<?php echo $activeNav === 'upcoming_events.php' ? 'active-link' : ''; ?>">Upcoming Dates <span class="nav-badge-new">Live</span></a>
            <a href="summer-internship-2027" class="<?php echo $activeNav === 'summer_internship_2027.php' ? 'active-link' : ''; ?>">Summer 2027 <span class="nav-badge-new">Open</span></a>
            <a href="all_internship.php" class="<?php echo $activeNav === 'all_internship.php' ? 'active-link' : ''; ?>">Internship</a>
            <a href="all_work.php" class="<?php echo $activeNav === 'all_work.php' ? 'active-link' : ''; ?>">Workshops &amp; Events</a>
            <a href="all_tut.php" class="<?php echo $activeNav === 'all_tut.php' ? 'active-link' : ''; ?>">Tuitions</a>
            <button type="button" class="nav-cta" onclick="openRtxSocialModal()" aria-label="Official Social Media &amp; Connect">
                <i class="fas fa-share-alt"></i> Social Media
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

<?php include __DIR__ . '/mobile_nav.php'; ?>
