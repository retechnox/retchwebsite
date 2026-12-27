    <style>
        .mobile-overlay {
            display: block;
            position: fixed;
            inset: 0;
            height: 0;
            background:
                radial-gradient(circle at 15% 12%, rgba(56, 189, 248, 0.22) 0%, transparent 45%),
                radial-gradient(circle at 85% 88%, rgba(14, 165, 233, 0.16) 0%, transparent 48%),
                linear-gradient(180deg, #050a14 0%, #0c1d33 100%);
            overflow: hidden;
            z-index: 1050;
            transition: height 0.32s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .mobile-nav-scroll {
            height: 100%;
            overflow-y: auto;
            padding: 16px 16px 30px;
            display: flex;
            flex-direction: column;
            gap: 14px;
            max-width: 540px;
            margin: 0 auto;
        }

        .mobile-nav-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 12px;
            border-bottom: 1px solid rgba(56, 189, 248, 0.22);
        }

        .mobile-nav-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .mobile-nav-brand img {
            height: 30px;
            width: auto;
            object-fit: contain;
        }

        .mobile-nav-brand-text strong {
            display: block;
            color: #ffffff;
            font-size: 1rem;
            font-weight: 800;
            line-height: 1.1;
            letter-spacing: 0.4px;
        }

        .mobile-nav-brand-text span {
            display: block;
            color: #38bdf8;
            font-size: 0.62rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.9px;
        }

        .mobile-overlay .close-btn {
            position: static;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            border: 1px solid rgba(56, 189, 248, 0.38);
            background: rgba(12, 29, 51, 0.85);
            color: #ffffff;
            font-size: 1.55rem;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.2s ease, border-color 0.2s ease;
        }

        .mobile-overlay .close-btn:hover {
            background: #38bdf8;
            color: #050a14;
            border-color: #ffffff;
        }

        .mobile-nav-section-label {
            font-size: 0.68rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            color: #7dd3fc;
            margin: 2px 0 -4px;
        }

        .mobile-nav-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .mobile-nav-box {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px 12px;
            border-radius: 14px;
            background: rgba(12, 29, 51, 0.78);
            border: 1px solid rgba(56, 189, 248, 0.28);
            text-decoration: none;
            color: #ffffff;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.28);
            transition: transform 0.2s ease, border-color 0.2s ease, background 0.2s ease;
        }

        .mobile-nav-box:hover,
        .mobile-nav-box:active {
            transform: translateY(-1px);
            border-color: #38bdf8;
            background: rgba(19, 47, 81, 0.95);
            color: #ffffff;
        }

        .mobile-nav-box--highlight {
            grid-column: 1 / -1;
            background: linear-gradient(135deg, rgba(14, 165, 233, 0.22) 0%, rgba(12, 29, 51, 0.95) 100%);
            border-color: rgba(56, 189, 248, 0.6);
            justify-content: space-between;
        }

        .mobile-nav-box-left {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
        }

        .mobile-nav-box-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, rgba(56, 189, 248, 0.24), rgba(14, 165, 233, 0.14));
            border: 1px solid rgba(56, 189, 248, 0.42);
            color: #38bdf8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            flex-shrink: 0;
        }

        .mobile-nav-box-info {
            min-width: 0;
        }

        .mobile-nav-box-info strong {
            display: block;
            font-size: 0.84rem;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.2;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .mobile-nav-box-info span {
            display: block;
            font-size: 0.68rem;
            color: #bae6fd;
            margin-top: 2px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .mobile-live-pill {
            background: #38bdf8;
            color: #050a14;
            font-size: 0.64rem;
            font-weight: 800;
            padding: 3px 9px;
            border-radius: 999px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            flex-shrink: 0;
        }

        .mobile-nav-actions-stack {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }

        .mobile-action-box {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 12px;
            border-radius: 14px;
            font-size: 0.84rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: 1.5px solid rgba(56, 189, 248, 0.55);
            transition: transform 0.2s ease, background 0.2s ease;
        }

        .mobile-action-box--primary {
            background: linear-gradient(135deg, #ffffff 0%, #e0f2fe 100%);
            color: #0c1d33;
        }

        .mobile-action-box--dark {
            background: rgba(5, 10, 20, 0.78);
            color: #ffffff;
        }

        .mobile-nav-footer-icons {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            padding-top: 6px;
        }

        .mobile-nav-footer-icons a {
            display: inline-flex;
            width: 40px;
            height: 40px;
            border-radius: 12px;
            align-items: center;
            justify-content: center;
            background: rgba(12, 29, 51, 0.85);
            border: 1px solid rgba(56, 189, 248, 0.35);
            color: #38bdf8;
            font-size: 1rem;
            text-decoration: none;
        }
    </style>

    <!-- Mobile Boxed Overlay Menu -->
    <div id="myNav" class="mobile-overlay">
        <div class="mobile-nav-scroll">
            <div class="mobile-nav-top">
                <a href="index.php" class="mobile-nav-brand" onclick="closeNav()">
                    <img src="img/rtx-white.png?v=2" alt="Retechnox Logo">
                    <div class="mobile-nav-brand-text">
                        <strong>RETECHNOX</strong>
                        <span>ISO Certified &bull; MSME Registered</span>
                    </div>
                </a>
                <button class="close-btn" type="button" aria-label="Close menu" onclick="closeNav()">&times;</button>
            </div>

            <div class="mobile-nav-section-label">Explore Retechnox</div>
            <div class="mobile-nav-grid">
                <a href="index.php" class="mobile-nav-box" onclick="closeNav()">
                    <div class="mobile-nav-box-icon"><i class="fas fa-home"></i></div>
                    <div class="mobile-nav-box-info">
                        <strong>Home</strong>
                        <span>Main Showcase</span>
                    </div>
                </a>

                <a href="about.php" class="mobile-nav-box" onclick="closeNav()">
                    <div class="mobile-nav-box-icon"><i class="fas fa-building"></i></div>
                    <div class="mobile-nav-box-info">
                        <strong>About Us</strong>
                        <span>Story, ISO &amp; MSME</span>
                    </div>
                </a>

                <a href="upcoming_events.php" class="mobile-nav-box mobile-nav-box--highlight">
                    <div class="mobile-nav-box-left">
                        <div class="mobile-nav-box-icon"><i class="far fa-calendar-check"></i></div>
                        <div class="mobile-nav-box-info">
                            <strong>Upcoming Event Dates</strong>
                            <span>Posters, countdowns &amp; open seats</span>
                        </div>
                    </div>
                    <span class="mobile-live-pill">Live</span>
                </a>

                <a href="summer-internship-2027" class="mobile-nav-box mobile-nav-box--highlight" onclick="closeNav()">
                    <div class="mobile-nav-box-left">
                        <div class="mobile-nav-box-icon"><i class="fas fa-sun"></i></div>
                        <div class="mobile-nav-box-info">
                            <strong>Summer Internship 2027</strong>
                            <span>Apr&ndash;Jul Mega Series &bull; 1W&ndash;3M</span>
                        </div>
                    </div>
                    <span class="mobile-live-pill">2027</span>
                </a>

                <a href="all_internship.php" class="mobile-nav-box">
                    <div class="mobile-nav-box-icon"><i class="fas fa-laptop-code"></i></div>
                    <div class="mobile-nav-box-info">
                        <strong>Internships</strong>
                        <span>Online &amp; Offline</span>
                    </div>
                </a>

                <a href="all_work.php" class="mobile-nav-box">
                    <div class="mobile-nav-box-icon"><i class="fas fa-tools"></i></div>
                    <div class="mobile-nav-box-info">
                        <strong>Workshops</strong>
                        <span>1–5 Day Events</span>
                    </div>
                </a>

                <a href="all_tut.php" class="mobile-nav-box">
                    <div class="mobile-nav-box-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                    <div class="mobile-nav-box-info">
                        <strong>Tuitions</strong>
                        <span>Live &amp; Recorded</span>
                    </div>
                </a>

                <a href="master.php" class="mobile-nav-box">
                    <div class="mobile-nav-box-icon"><i class="fas fa-graduation-cap"></i></div>
                    <div class="mobile-nav-box-info">
                        <strong>Master Course</strong>
                        <span>1–3 Month Track</span>
                    </div>
                </a>

                <a href="about.php#reviews" class="mobile-nav-box" onclick="closeNav()">
                    <div class="mobile-nav-box-icon"><i class="fas fa-star"></i></div>
                    <div class="mobile-nav-box-info">
                        <strong>Student Reviews</strong>
                        <span>4.9★ Google &amp; Site</span>
                    </div>
                </a>

                <a href="https://forms.gle/viQvrCTnkdgmyTb48" target="_blank" rel="noopener" class="mobile-nav-box">
                    <div class="mobile-nav-box-icon"><i class="fas fa-trophy"></i></div>
                    <div class="mobile-nav-box-info">
                        <strong>Ambassador</strong>
                        <span>Earn up to ₹10,000</span>
                    </div>
                </a>
            </div>

            <div class="mobile-nav-section-label">Connect &amp; Support</div>
            <div class="mobile-nav-actions-stack">
                <button type="button" class="mobile-action-box mobile-action-box--primary" onclick="closeNav(); openRtxSocialModal();">
                    <i class="fas fa-share-alt"></i> Social Media
                </button>
                <a href="https://wa.me/+916238795437" class="mobile-action-box mobile-action-box--dark">
                    <i class="fab fa-whatsapp"></i> WhatsApp Desk
                </a>
            </div>

            <div class="mobile-nav-footer-icons">
                <a href="https://chat.whatsapp.com/FD814OHDdKtD0sqhte3KRT" aria-label="WhatsApp Community"><i class="fab fa-whatsapp"></i></a>
                <a href="http://www.instagram.com/retechnox" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="http://linkedin.com/company/retechnox-technologies" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                <a href="mailto:Retechnox@gmail.com" aria-label="Email"><i class="fas fa-envelope"></i></a>
            </div>
        </div>
    </div>
