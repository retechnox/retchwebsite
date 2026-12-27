    <!-- Modern Pre-Footer CTA + 4-Column Footer -->
    <div class="rtx-footer-wrap">
        <div class="container">
            <div class="pre-footer-cta">
                <div>
                    <h3>Ready to Build Your <span>Tech Career</span>?</h3>
                    <p>Join upcoming workshops, internships, or personalized tuitions with Retechnox mentors.</p>
                </div>
                <div class="pre-footer-btns">
                    <a href="upcoming_events.php" class="btn-cta-dark">
                        <i class="far fa-calendar-check"></i> Upcoming Event Dates
                    </a>
                    <a href="https://wa.me/+916238795437" class="btn-cta-white">
                        <i class="fab fa-whatsapp"></i> Talk to Advisor
                    </a>
                </div>
            </div>
        </div>

        <footer class="rtx-footer">
            <div class="container">
                <div class="row g-4">
                    <div class="col-12 col-md-6 col-lg-3">
                        <div class="footer-logo-card">
                            <img src="img/rtx-white.png?v=2" alt="Retechnox RTX Logo" loading="lazy" decoding="async">
                            <span>RETECHNOX</span>
                        </div>
                        <p class="footer-tagline">
                            Empowering engineering students and professionals with hands-on internships, workshops, and tailored tuitions.
                        </p>
                        <span class="footer-status-pill">
                            <span class="live-dot"></span> Admissions Open 2026
                        </span>
                    </div>

                    <div class="col-6 col-md-6 col-lg-3">
                        <h4>Programs &amp; Links</h4>
                        <ul class="footer-links">
                            <li><a href="about.php"><i class="fas fa-chevron-right"></i> About Us</a></li>
                            <li><a href="all_internship.php"><i class="fas fa-chevron-right"></i> Internships</a></li>
                            <li><a href="all_tut.php"><i class="fas fa-chevron-right"></i> Tuitions</a></li>
                            <li><a href="all_work.php"><i class="fas fa-chevron-right"></i> Workshops &amp; Events</a></li>
                            <li><a href="master.php"><i class="fas fa-chevron-right"></i> Master Course</a></li>
                            <li><a href="kerala-internships"><i class="fas fa-chevron-right"></i> Kerala Districts</a></li>
                            <li><a href="upcoming_events.php"><i class="fas fa-chevron-right"></i> Upcoming Event Dates</a></li>
                            <li><a href="summer-internship-2027"><i class="fas fa-chevron-right"></i> Summer Internship 2027</a></li>
                            <li><a href="brochure" target="_blank"><i class="fas fa-chevron-right"></i> Official Brochure</a></li>
                            <li><a href="admin/admin.php"><i class="fas fa-chevron-right"></i> Admin Portal</a></li>
                        </ul>
                    </div>

                    <div class="col-6 col-md-6 col-lg-3">
                        <h4>Connect &amp; Contact</h4>
                        <div class="footer-social">
                            <a href="https://chat.whatsapp.com/FD814OHDdKtD0sqhte3KRT" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                            <a href="http://www.instagram.com/retechnox" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                            <a href="http://linkedin.com/company/retechnox-technologies" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                        </div>
                        <ul class="footer-links">
                            <li><a href="https://wa.me/+916238795437"><i class="fas fa-phone-alt"></i> +91 62387 95437</a></li>
                            <li><a href="mailto:Retechnox@gmail.com"><i class="fas fa-envelope"></i> Retechnox@gmail.com</a></li>
                        </ul>
                    </div>

                    <div class="col-12 col-md-6 col-lg-3">
                        <h4>Quick Inquiry</h4>
                        <div class="footer-inquiry-box">
                            <p>Want details on an upcoming batch or workshop? Message us directly on WhatsApp:</p>
                            <form class="footer-inquiry-form" onsubmit="sendFooterInquiry(event)">
                                <input type="text" id="footerInquiryInput" placeholder="e.g. Python Internship" required>
                                <button type="submit" aria-label="Send inquiry"><i class="fas fa-paper-plane"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                Copyright &copy; 2026 Retechnox Technologies LLP. All rights reserved.
            </div>
        </footer>
    </div>

    <script>
        function openNav() {
            const nav = document.getElementById("myNav");
            if (nav) nav.style.height = "100%";
        }

        function closeNav() {
            const nav = document.getElementById("myNav");
            if (nav) nav.style.height = "0%";
        }

        function sendFooterInquiry(e) {
            e.preventDefault();
            const input = document.getElementById('footerInquiryInput');
            if (!input) return;
            const val = input.value.trim();
            if (!val) return;
            const msg = 'Hi Retechnox, I would like details about: ' + val;
            window.open('https://wa.me/+916238795437?text=' + encodeURIComponent(msg), '_blank');
        }

        document.addEventListener('DOMContentLoaded', function () {
            const mainNavbar = document.getElementById('mainNavbar');
            if (mainNavbar) {
                window.addEventListener('scroll', function () {
                    mainNavbar.classList.toggle('scrolled', window.scrollY > 24);
                }, { passive: true });
            }
        });
    </script>
<?php include __DIR__ . '/social_modal.php'; ?>
