    <style>
        button.nav-cta {
            font-family: inherit;
            font-weight: 600;
            font-size: 0.9rem;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 7px;
            cursor: pointer;
        }

        .nav-social-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            border: 1.5px solid rgba(14, 165, 233, 0.45);
            background: #f0f9ff;
            color: var(--rtx-dark-blue);
            font-size: 1rem;
            cursor: pointer;
            flex-shrink: 0;
            box-shadow: 0 6px 16px rgba(14, 165, 233, 0.16);
            transition: transform 0.22s ease, background 0.22s ease, color 0.22s ease, border-color 0.22s ease;
        }

        .nav-social-btn:hover {
            background: linear-gradient(135deg, var(--rtx-dark-blue), var(--rtx-sky));
            color: var(--rtx-white);
            border-color: var(--rtx-sky);
            transform: translateY(-2px);
        }

        .nav-mobile-actions {
            display: none;
            align-items: center;
            gap: 10px;
        }

        @media (max-width: 1280px) and (min-width: 1121px) {
            .rtx-navbar,
            .rtx-navbar.scrolled { padding: 11px 22px; }
            .rtx-nav-links { gap: 13px; }
            .rtx-nav-links a { font-size: 0.86rem; }
        }

        @media (max-width: 1120px) {
            .nav-mobile-actions {
                display: inline-flex;
            }
        }

        .rtx-social-modal {
            position: fixed;
            inset: 0;
            z-index: 1200;
            background: rgba(5, 10, 20, 0.72);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 18px;
        }

        .rtx-social-modal.is-open {
            display: flex;
            animation: rtxSocialFadeIn 0.2s ease;
        }

        @keyframes rtxSocialFadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .rtx-social-dialog {
            position: relative;
            width: 100%;
            max-width: 1060px;
            max-height: 90vh;
            overflow-y: auto;
            background:
                radial-gradient(circle at 8% 12%, rgba(56, 189, 248, 0.16) 0%, transparent 42%),
                radial-gradient(circle at 92% 88%, rgba(14, 165, 233, 0.16) 0%, transparent 44%),
                #ffffff;
            border: 1.5px solid rgba(56, 189, 248, 0.45);
            border-radius: 24px;
            padding: 36px 28px 30px;
            box-shadow: 0 28px 64px rgba(5, 10, 20, 0.42);
            color: var(--rtx-dark-blue);
        }

        .rtx-social-close {
            position: absolute;
            top: 16px;
            right: 16px;
            width: 38px;
            height: 38px;
            border-radius: 50%;
            border: 1px solid rgba(12, 29, 51, 0.14);
            background: #f8fafc;
            color: var(--rtx-dark-blue);
            font-size: 1.3rem;
            line-height: 1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background 0.2s ease, color 0.2s ease;
        }

        .rtx-social-close:hover {
            background: var(--rtx-dark-blue);
            color: var(--rtx-white);
        }

        .rtx-social-head {
            text-align: center;
            margin-bottom: 24px;
        }

        .rtx-social-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--rtx-ice);
            color: var(--rtx-dark-blue);
            border: 1px solid rgba(14, 165, 233, 0.35);
            border-radius: 999px;
            padding: 5px 14px;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.9px;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .rtx-social-head h3 {
            font-size: clamp(1.5rem, 3vw, 2.15rem);
            font-weight: 800;
            color: var(--rtx-dark-blue);
            margin-bottom: 8px;
        }

        .rtx-social-head h3 span {
            color: var(--rtx-sky);
        }

        .rtx-social-head p {
            color: #475569;
            font-size: 0.92rem;
            max-width: 620px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .rtx-social-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .rtx-social-card {
            background: #ffffff;
            border: 1.5px solid rgba(12, 29, 51, 0.1);
            border-radius: 18px;
            padding: 20px 18px;
            text-decoration: none;
            color: var(--rtx-dark-blue);
            box-shadow: 0 10px 26px rgba(12, 29, 51, 0.06);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
        }

        .rtx-social-card:hover {
            transform: translateY(-4px);
            border-color: var(--rtx-sky);
            box-shadow: 0 16px 34px rgba(14, 165, 233, 0.16);
            color: var(--rtx-dark-blue);
        }

        .rtx-social-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--rtx-dark-blue), var(--rtx-sky));
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            margin-bottom: 14px;
        }

        .rtx-social-card h5 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 4px;
            color: var(--rtx-dark-blue);
        }

        .rtx-social-handle {
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--rtx-sky);
            margin-bottom: 8px;
            word-break: break-word;
        }

        .rtx-social-card p {
            font-size: 0.8rem;
            color: #475569;
            line-height: 1.55;
            margin-bottom: 14px;
        }

        .rtx-social-link {
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--rtx-sky);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        @media (max-width: 992px) {
            .rtx-social-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 576px) {
            .rtx-social-dialog {
                padding: 28px 16px 20px;
            }
            .rtx-social-grid {
                grid-template-columns: 1fr;
                gap: 12px;
            }
        }
    </style>

    <!-- Official Platforms Modal -->
    <div id="rtxSocialModal" class="rtx-social-modal" role="dialog" aria-modal="true" aria-labelledby="rtxSocialTitle">
        <div class="rtx-social-dialog">
            <button type="button" class="rtx-social-close" onclick="closeRtxSocialModal()" aria-label="Close social media window">&times;</button>
            <div class="rtx-social-head">
                <span class="rtx-social-eyebrow"><i class="fas fa-share-alt"></i> Official Platforms</span>
                <h3 id="rtxSocialTitle">Follow &amp; Connect With <span>Retechnox</span></h3>
                <p>Never miss an internship slot, workshop poster, free webinar, or Campus Ambassador opening — stay connected across our official social channels.</p>
            </div>
            <div class="rtx-social-grid">
                <a href="http://www.instagram.com/retechnox" target="_blank" rel="noopener" class="rtx-social-card">
                    <div>
                        <div class="rtx-social-icon"><i class="fab fa-instagram"></i></div>
                        <h5>Instagram</h5>
                        <div class="rtx-social-handle">@retechnox</div>
                        <p>Daily internship calendar drops, workshop reels, student highlights &amp; quick batch announcements.</p>
                    </div>
                    <span class="rtx-social-link">Follow on Instagram <i class="fas fa-arrow-right"></i></span>
                </a>

                <a href="http://linkedin.com/company/retechnox-technologies" target="_blank" rel="noopener" class="rtx-social-card">
                    <div>
                        <div class="rtx-social-icon"><i class="fab fa-linkedin-in"></i></div>
                        <h5>LinkedIn</h5>
                        <div class="rtx-social-handle">Retechnox Technologies</div>
                        <p>Tag Retechnox when sharing your verified certificates, network with mentors &amp; showcase your tech milestones.</p>
                    </div>
                    <span class="rtx-social-link">Connect on LinkedIn <i class="fas fa-arrow-right"></i></span>
                </a>

                <a href="https://chat.whatsapp.com/FD814OHDdKtD0sqhte3KRT" target="_blank" rel="noopener" class="rtx-social-card">
                    <div>
                        <div class="rtx-social-icon"><i class="fab fa-whatsapp"></i></div>
                        <h5>WhatsApp Community</h5>
                        <div class="rtx-social-handle">Official Student Group</div>
                        <p>Get instant Google Meet links, upcoming event notifications, seat alerts &amp; direct community updates.</p>
                    </div>
                    <span class="rtx-social-link">Join Community <i class="fas fa-arrow-right"></i></span>
                </a>

                <a href="https://wa.me/+916238795437" target="_blank" rel="noopener" class="rtx-social-card">
                    <div>
                        <div class="rtx-social-icon"><i class="fas fa-headset"></i></div>
                        <h5>Student Support Desk</h5>
                        <div class="rtx-social-handle">+91 62387 95437 &bull; Retechnox@gmail.com</div>
                        <p>Talk directly to an advisor for batch recommendations, group discounts (10+ students), or college workshops.</p>
                    </div>
                    <span class="rtx-social-link">Message Advisor <i class="fas fa-arrow-right"></i></span>
                </a>
            </div>
        </div>
    </div>

    <script>
        function openRtxSocialModal() {
            const modal = document.getElementById('rtxSocialModal');
            if (modal) {
                modal.classList.add('is-open');
                document.body.style.overflow = 'hidden';
            }
        }

        function closeRtxSocialModal() {
            const modal = document.getElementById('rtxSocialModal');
            if (modal) {
                modal.classList.remove('is-open');
                document.body.style.overflow = '';
            }
        }

        document.addEventListener('click', function (e) {
            const modal = document.getElementById('rtxSocialModal');
            if (modal && e.target === modal) {
                closeRtxSocialModal();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                closeRtxSocialModal();
            }
        });
    </script>
