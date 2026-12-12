        /* ================= SHARED TOP ANNOUNCEMENT, HEADER & FOOTER ================= */
        .rtx-announcement {
            position: relative;
            z-index: 1001;
            background: linear-gradient(90deg, var(--rtx-black) 0%, var(--rtx-dark-blue) 50%, var(--rtx-black) 100%);
            color: var(--rtx-white);
            font-size: 0.82rem;
            padding: 8px 16px;
            text-align: center;
            border-bottom: 1px solid rgba(56, 189, 248, 0.25);
        }

        .rtx-announcement a {
            color: var(--rtx-light-blue);
            font-weight: 600;
            text-decoration: none;
            margin-left: 6px;
            transition: color 0.2s ease;
        }

        .rtx-announcement a:hover {
            color: var(--rtx-white);
            text-decoration: underline;
        }

        .live-dot {
            display: inline-block;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background-color: var(--rtx-light-blue);
            margin-right: 8px;
            box-shadow: 0 0 0 0 rgba(56, 189, 248, 0.7);
            animation: pulseDot 1.8s infinite;
            vertical-align: middle;
        }

        @keyframes pulseDot {
            0% { box-shadow: 0 0 0 0 rgba(56, 189, 248, 0.75); }
            70% { box-shadow: 0 0 0 8px rgba(56, 189, 248, 0); }
            100% { box-shadow: 0 0 0 0 rgba(56, 189, 248, 0); }
        }

        .rtx-navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: var(--rtx-white);
            border-bottom: 1px solid rgba(12, 29, 51, 0.08);
            box-shadow: 0 4px 18px rgba(5, 10, 20, 0.05);
            padding: 12px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: padding 0.25s ease, box-shadow 0.25s ease;
        }

        .rtx-navbar.scrolled {
            padding: 9px 40px;
            box-shadow: 0 10px 30px rgba(5, 10, 20, 0.12);
            border-bottom-color: rgba(56, 189, 248, 0.35);
        }

        .rtx-brand {
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .rtx-brand-mark {
            display: flex;
            align-items: center;
            justify-content: center;
            transition: transform 0.25s ease;
        }

        .rtx-brand:hover .rtx-brand-mark {
            transform: translateY(-1px) scale(1.04);
        }

        .rtx-brand-mark img {
            height: 34px;
            width: auto;
            display: block;
            object-fit: contain;
        }

        .rtx-brand-text {
            display: flex;
            flex-direction: column;
            justify-content: center;
            line-height: 1.05;
        }

        .rtx-brand-name {
            color: var(--rtx-dark-blue);
            font-weight: 800;
            font-size: 1.25rem;
            letter-spacing: 0.4px;
        }

        .rtx-brand-sub {
            color: var(--rtx-sky);
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            margin-top: 2px;
        }

        .rtx-nav-links {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .rtx-nav-links a {
            text-decoration: none;
            color: var(--rtx-dark-blue);
            font-weight: 600;
            font-size: 0.9rem;
            white-space: nowrap;
            position: relative;
            transition: color 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .rtx-nav-links a.active-link {
            color: var(--rtx-sky);
        }

        .rtx-nav-links a:not(.nav-cta)::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -6px;
            width: 0;
            height: 2.5px;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--rtx-dark-blue), var(--rtx-light-blue));
            transition: width 0.25s ease;
        }

        .rtx-nav-links a:hover {
            color: var(--rtx-sky);
        }

        .rtx-nav-links a:not(.nav-cta):hover::after,
        .rtx-nav-links a.active-link:not(.nav-cta)::after {
            width: 100%;
        }

        .nav-badge-new {
            background: var(--rtx-ice);
            color: var(--rtx-dark-blue);
            border: 1px solid rgba(14, 165, 233, 0.4);
            font-size: 0.65rem;
            font-weight: 700;
            padding: 2px 7px;
            border-radius: 999px;
            text-transform: uppercase;
        }

        .nav-cta {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, var(--rtx-dark-blue), var(--rtx-navy));
            color: var(--rtx-white) !important;
            padding: 10px 22px;
            border-radius: 999px;
            border: 1px solid var(--rtx-light-blue);
            box-shadow: 0 8px 20px rgba(14, 165, 233, 0.22);
            transition: transform 0.25s ease, background 0.25s ease, box-shadow 0.25s ease !important;
        }

        .nav-cta:hover {
            background: var(--rtx-light-blue);
            color: var(--rtx-black) !important;
            transform: translateY(-2px);
            box-shadow: 0 10px 24px rgba(56, 189, 248, 0.35);
        }

        .nav-toggle {
            display: none;
            font-size: 1.5rem;
            color: var(--rtx-dark-blue);
            cursor: pointer;
            background: #f8fafc;
            border: 1px solid rgba(12, 29, 51, 0.12);
            border-radius: 10px;
            padding: 6px 12px;
        }

        .mobile-overlay {
            display: block;
            position: fixed;
            inset: 0;
            height: 0;
            background: linear-gradient(180deg, var(--rtx-black) 0%, var(--rtx-dark-blue) 100%);
            overflow: hidden;
            z-index: 1050;
            transition: height 0.35s ease;
        }

        .mobile-overlay-content {
            position: relative;
            top: 50%;
            transform: translateY(-50%);
            text-align: center;
            padding: 0 24px;
        }

        .mobile-overlay-content a {
            display: block;
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--rtx-white);
            margin: 16px 0;
            text-decoration: none;
            transition: color 0.25s ease, transform 0.25s ease;
        }

        .mobile-overlay-content a:hover {
            color: var(--rtx-light-blue);
            transform: translateX(4px);
        }

        .mobile-overlay .close-btn {
            position: absolute;
            top: 20px;
            right: 24px;
            font-size: 2.2rem;
            color: var(--rtx-white);
            background: none;
            border: none;
            cursor: pointer;
        }

        .social-icons-mobile {
            margin-top: 28px;
            display: flex;
            justify-content: center;
            gap: 18px;
        }

        .social-icons-mobile a {
            display: inline-flex !important;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            align-items: center;
            justify-content: center;
            border: 1px solid rgba(56, 189, 248, 0.45);
            color: var(--rtx-light-blue) !important;
            font-size: 1.15rem !important;
            margin: 0 !important;
        }

        @media (max-width: 1120px) {
            .rtx-navbar,
            .rtx-navbar.scrolled { padding: 10px 16px; }
            .rtx-nav-links { display: none; }
            .nav-toggle { display: block; }
        }

        @media (max-width: 520px) {
            .rtx-announcement { font-size: 0.74rem; padding: 7px 10px; line-height: 1.4; }
            .rtx-brand { gap: 6px; }
            .rtx-brand-mark img { height: 26px; }
            .rtx-brand-name { font-size: 1.05rem; }
            .rtx-brand-sub { font-size: 0.56rem; letter-spacing: 1px; }
        }

        /* Modern Pre-Footer CTA + 4-Column Footer */
        .rtx-footer-wrap {
            background: linear-gradient(180deg, var(--rtx-dark-blue) 0%, var(--rtx-black) 100%);
            color: var(--rtx-white);
            position: relative;
            z-index: 2;
            padding-top: 1px;
            margin-top: 48px;
        }

        .pre-footer-cta {
            margin-top: -54px;
            margin-bottom: 48px;
            background: linear-gradient(135deg, var(--rtx-black) 0%, var(--rtx-navy) 65%, #0c3b66 100%);
            border: 1px solid rgba(56, 189, 248, 0.45);
            border-radius: 22px;
            padding: 34px 36px;
            box-shadow: 0 22px 50px rgba(5, 10, 20, 0.4);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .pre-footer-cta h3 {
            font-size: clamp(1.35rem, 2.5vw, 1.85rem);
            font-weight: 800;
            margin-bottom: 6px;
            color: var(--rtx-white);
        }

        .pre-footer-cta h3 span {
            color: var(--rtx-light-blue);
        }

        .pre-footer-cta p {
            color: #cbd5e1;
            margin-bottom: 0;
            font-size: 0.94rem;
        }

        .pre-footer-btns {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .btn-cta-dark {
            background: rgba(5, 10, 20, 0.55);
            color: var(--rtx-white);
            border: 1px solid rgba(56, 189, 248, 0.45);
            font-weight: 700;
            font-size: 0.9rem;
            padding: 12px 24px;
            border-radius: 999px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: transform 0.22s ease, border-color 0.22s ease, color 0.22s ease, background 0.22s ease;
        }

        .btn-cta-dark:hover {
            border-color: var(--rtx-light-blue);
            color: var(--rtx-light-blue);
            transform: translateY(-2px);
        }

        .btn-cta-white {
            background: var(--rtx-white);
            color: var(--rtx-dark-blue);
            border: 1px solid var(--rtx-white);
            font-weight: 700;
            font-size: 0.9rem;
            padding: 12px 24px;
            border-radius: 999px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 10px 24px rgba(5, 10, 20, 0.25);
            transition: transform 0.22s ease, background 0.22s ease, border-color 0.22s ease;
        }

        .btn-cta-white:hover {
            background: var(--rtx-light-blue);
            border-color: var(--rtx-light-blue);
            color: var(--rtx-black);
            transform: translateY(-2px);
        }

        .rtx-footer {
            padding-top: 8px;
        }

        .footer-logo-card {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 16px;
        }

        .footer-logo-card img {
            height: 34px;
            width: auto;
            display: block;
            filter: drop-shadow(0 6px 16px rgba(56, 189, 248, 0.25));
        }

        .footer-logo-card span {
            color: var(--rtx-white);
            font-weight: 800;
            font-size: 1.2rem;
            letter-spacing: 0.5px;
        }

        .footer-tagline {
            color: #cbd5e1;
            font-size: 0.88rem;
            line-height: 1.7;
            margin-bottom: 14px;
        }

        .footer-status-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(56, 189, 248, 0.12);
            border: 1px solid rgba(56, 189, 248, 0.35);
            color: var(--rtx-light-blue);
            border-radius: 999px;
            padding: 5px 12px;
            font-size: 0.76rem;
            font-weight: 600;
        }

        .rtx-footer h4 {
            font-size: 0.96rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--rtx-white);
            margin-bottom: 22px;
            position: relative;
        }

        .rtx-footer h4::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -8px;
            width: 38px;
            height: 2.5px;
            border-radius: 999px;
            background: linear-gradient(90deg, var(--rtx-light-blue), var(--rtx-sky));
        }

        .footer-links {
            list-style: none;
            padding-left: 0;
            margin: 0;
        }

        .footer-links li {
            margin-bottom: 10px;
        }

        .footer-links a {
            color: #cbd5e1;
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: color 0.25s ease, transform 0.25s ease;
        }

        .footer-links a i {
            color: var(--rtx-light-blue);
            font-size: 0.72rem;
        }

        .footer-links a:hover {
            color: var(--rtx-light-blue);
            transform: translateX(5px);
        }

        .footer-social {
            display: flex;
            gap: 10px;
            margin-bottom: 18px;
        }

        .footer-social a {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(56, 189, 248, 0.3);
            color: var(--rtx-white);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .footer-social a:hover {
            background: var(--rtx-light-blue);
            color: var(--rtx-black);
            transform: translateY(-3px);
            box-shadow: 0 8px 18px rgba(56, 189, 248, 0.3);
        }

        .footer-inquiry-box {
            background: rgba(5, 10, 20, 0.7);
            border: 1px solid rgba(56, 189, 248, 0.3);
            border-radius: 16px;
            padding: 18px;
        }

        .footer-inquiry-box p {
            color: #cbd5e1;
            font-size: 0.84rem;
            margin-bottom: 12px;
        }

        .footer-inquiry-form {
            display: flex;
            gap: 8px;
        }

        .footer-inquiry-form input {
            flex: 1;
            min-width: 0;
            background: var(--rtx-dark-blue);
            border: 1px solid rgba(56, 189, 248, 0.35);
            border-radius: 10px;
            padding: 9px 12px;
            color: var(--rtx-white);
            font-size: 0.85rem;
            outline: none;
        }

        .footer-inquiry-form input:focus {
            border-color: var(--rtx-light-blue);
        }

        .footer-inquiry-form input::placeholder {
            color: #94a3b8;
        }

        .footer-inquiry-form button {
            background: var(--rtx-light-blue);
            color: var(--rtx-black);
            border: none;
            border-radius: 10px;
            padding: 9px 14px;
            font-weight: 700;
            font-size: 0.85rem;
            cursor: pointer;
            transition: background 0.2s ease;
        }

        .footer-inquiry-form button:hover {
            background: var(--rtx-white);
        }

        .footer-bottom {
            background-color: var(--rtx-black);
            color: #cbd5e1;
            text-align: center;
            padding: 18px 15px;
            margin-top: 48px;
            font-size: 0.84rem;
            border-top: 1px solid rgba(56, 189, 248, 0.18);
        }

        @media (max-width: 768px) {
            .pre-footer-cta {
                margin-top: -40px;
                margin-bottom: 34px;
                padding: 24px 20px;
                text-align: center;
                justify-content: center;
            }
            .pre-footer-btns {
                width: 100%;
                justify-content: center;
            }
            .pre-footer-btns .btn-cta-dark,
            .pre-footer-btns .btn-cta-white {
                flex: 1 1 auto;
                justify-content: center;
            }
        }
