<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Retechnox Technologies LLP | Internships, Workshops &amp; Tuitions</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/x-icon" href="favicon.ico">

    <!-- Preconnect for faster CDN & font loading -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="image" href="img/3.jpg" fetchpriority="high">

    <!-- Bootstrap 5.3 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Prerender internal pages on hover/pointerdown in Chromium browsers -->
    <script type="speculationrules">
    {
        "prerender": [
            {
                "where": {
                    "and": [
                        { "href_matches": "/*.php*" },
                        { "not": { "href_matches": "/admin/*" } }
                    ]
                },
                "eagerness": "moderate"
            }
        ]
    }
    </script>

    <style>
        :root {
            --rtx-black: #050a14;
            --rtx-dark-blue: #0c1d33;
            --rtx-navy: #132f51;
            --rtx-light-blue: #38bdf8;
            --rtx-sky: #0ea5e9;
            --rtx-ice: #e0f2fe;
            --rtx-white: #ffffff;
            --rtx-offwhite: #f8fafc;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--rtx-white);
            color: var(--rtx-black);
            overflow-x: hidden;
        }

        a, button, .btn, .program-card {
            touch-action: manipulation;
        }

        /* ================= NAVBAR ================= */
        .rtx-navbar {
            position: sticky;
            top: 0;
            z-index: 1000;
            background: #ffffff;
            border-bottom: 1px solid rgba(12, 29, 51, 0.08);
            box-shadow: 0 4px 16px rgba(5, 10, 20, 0.06);
            padding: 12px 40px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .rtx-brand {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--rtx-dark-blue);
            font-weight: 800;
            font-size: 1.5rem;
            letter-spacing: -0.3px;
        }

        .rtx-brand img {
            height: 44px;
            width: auto;
            object-fit: contain;
        }

        .rtx-nav-links {
            display: flex;
            align-items: center;
            gap: 24px;
        }

        .rtx-nav-links a {
            text-decoration: none;
            color: var(--rtx-dark-blue);
            font-weight: 600;
            font-size: 0.94rem;
            position: relative;
            transition: color 0.25s ease;
        }

        .rtx-nav-links a:not(.nav-cta)::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -5px;
            width: 0;
            height: 2px;
            background-color: var(--rtx-sky);
            transition: width 0.25s ease;
        }

        .rtx-nav-links a:hover {
            color: var(--rtx-sky);
        }

        .rtx-nav-links a:not(.nav-cta):hover::after {
            width: 100%;
        }

        .nav-cta {
            background: linear-gradient(135deg, var(--rtx-dark-blue), var(--rtx-navy));
            color: var(--rtx-white) !important;
            padding: 9px 20px;
            border-radius: 999px;
            border: 1px solid var(--rtx-light-blue);
            box-shadow: 0 6px 16px rgba(14, 165, 233, 0.22);
            transition: transform 0.25s ease, background 0.25s ease !important;
        }

        .nav-cta:hover {
            background: var(--rtx-light-blue);
            color: var(--rtx-black) !important;
            transform: translateY(-2px);
        }

        .nav-toggle {
            display: none;
            font-size: 1.6rem;
            color: var(--rtx-dark-blue);
            cursor: pointer;
            background: none;
            border: none;
        }

        .mobile-overlay {
            display: block;
            position: fixed;
            inset: 0;
            height: 0;
            background: rgba(5, 10, 20, 0.97);
            overflow: hidden;
            z-index: 1050;
            transition: height 0.35s ease;
        }

        .mobile-overlay-content {
            position: relative;
            top: 50%;
            transform: translateY(-50%);
            text-align: center;
        }

        .mobile-overlay-content a {
            display: block;
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--rtx-white);
            margin: 16px 0;
            text-decoration: none;
            transition: color 0.25s ease;
        }

        .mobile-overlay-content a:hover {
            color: var(--rtx-light-blue);
        }

        .mobile-overlay .close-btn {
            position: absolute;
            top: 20px;
            right: 28px;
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
            gap: 20px;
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

        @media (max-width: 1050px) {
            .rtx-navbar {
                padding: 12px 20px;
            }
            .rtx-nav-links {
                display: none;
            }
            .nav-toggle {
                display: block;
            }
        }

        /* ================= HERO CAROUSEL ================= */
        .hero-carousel {
            background-color: var(--rtx-black);
            position: relative;
        }

        .hero-carousel .carousel-item {
            min-height: 580px;
            height: calc(100vh - 72px);
            max-height: 760px;
        }

        .hero-split {
            display: flex;
            height: 100%;
            width: 100%;
        }

        .hero-media {
            width: 52%;
            height: 100%;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .hero-media::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(5, 10, 20, 0.15) 0%, rgba(12, 29, 51, 0.55) 100%);
        }

        .hero-panel {
            width: 48%;
            height: 100%;
            background: radial-gradient(circle at top right, rgba(56, 189, 248, 0.18), transparent 55%),
                        linear-gradient(145deg, var(--rtx-black) 0%, var(--rtx-dark-blue) 60%, var(--rtx-navy) 100%);
            color: var(--rtx-white);
            padding: 60px 56px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(56, 189, 248, 0.14);
            border: 1px solid rgba(56, 189, 248, 0.45);
            color: var(--rtx-light-blue);
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 6px 14px;
            border-radius: 999px;
            margin-bottom: 20px;
        }

        .hero-title {
            font-size: clamp(2.2rem, 4.4vw, 3.8rem);
            font-weight: 800;
            line-height: 1.12;
            margin-bottom: 18px;
            color: var(--rtx-white);
        }

        .hero-title span {
            color: var(--rtx-light-blue);
        }

        .hero-desc {
            font-size: 1.04rem;
            line-height: 1.75;
            color: #cbd5e1;
            max-width: 520px;
            margin-bottom: 30px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
        }

        .btn-rtx-primary {
            background: var(--rtx-light-blue);
            color: var(--rtx-black);
            font-weight: 700;
            font-size: 0.92rem;
            padding: 13px 28px;
            border-radius: 999px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid var(--rtx-light-blue);
            transition: all 0.25s ease;
        }

        .btn-rtx-primary:hover {
            background: var(--rtx-white);
            border-color: var(--rtx-white);
            color: var(--rtx-black);
            transform: translateY(-2px);
        }

        .btn-rtx-outline {
            background: transparent;
            color: var(--rtx-white);
            font-weight: 600;
            font-size: 0.92rem;
            padding: 13px 26px;
            border-radius: 999px;
            text-decoration: none;
            border: 1px solid rgba(255, 255, 255, 0.35);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.25s ease;
        }

        .btn-rtx-outline:hover {
            border-color: var(--rtx-light-blue);
            color: var(--rtx-light-blue);
        }

        .hero-carousel .carousel-indicators {
            margin-bottom: 20px;
        }

        .hero-carousel .carousel-indicators [data-bs-target] {
            width: 28px;
            height: 5px;
            border-radius: 999px;
            background-color: rgba(255, 255, 255, 0.35);
            border: none;
            margin: 0 5px;
            transition: all 0.3s ease;
        }

        .hero-carousel .carousel-indicators .active {
            width: 42px;
            background-color: var(--rtx-light-blue);
        }

        @media (max-width: 900px) {
            .hero-carousel .carousel-item {
                height: auto;
                min-height: 0;
                max-height: none;
            }
            .hero-split {
                flex-direction: column;
            }
            .hero-media {
                width: 100%;
                height: 260px;
            }
            .hero-panel {
                width: 100%;
                height: auto;
                padding: 36px 24px 56px;
            }
        }

        /* ================= ABOUT BAND ================= */
        .about-band {
            background: linear-gradient(180deg, var(--rtx-dark-blue) 0%, var(--rtx-navy) 100%);
            color: var(--rtx-white);
            padding: 72px 20px;
            text-align: center;
            border-top: 1px solid rgba(56, 189, 248, 0.2);
            border-bottom: 1px solid rgba(56, 189, 248, 0.2);
        }

        .about-logo-ring {
            width: 120px;
            height: 120px;
            margin: 0 auto 22px;
            border-radius: 28px;
            background: var(--rtx-black);
            border: 1px solid rgba(56, 189, 248, 0.45);
            box-shadow: 0 0 35px rgba(56, 189, 248, 0.18);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 14px;
            transition: transform 0.3s ease;
        }

        .about-logo-ring:hover {
            transform: scale(1.06);
        }

        .about-logo-ring img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .about-band h2 {
            font-size: clamp(1.6rem, 3vw, 2.3rem);
            font-weight: 800;
            letter-spacing: 0.5px;
            margin-bottom: 14px;
        }

        .about-band h2 span {
            color: var(--rtx-light-blue);
        }

        .about-band p {
            max-width: 780px;
            margin: 0 auto 26px;
            color: var(--rtx-ice);
            font-size: 1.02rem;
            line-height: 1.75;
            font-weight: 300;
        }

        .about-pills {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 12px;
        }

        .about-pill {
            background: rgba(5, 10, 20, 0.55);
            border: 1px solid rgba(56, 189, 248, 0.35);
            color: var(--rtx-white);
            padding: 8px 18px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .about-pill i {
            color: var(--rtx-light-blue);
            margin-right: 6px;
        }

        /* ================= SECTION HEADINGS ================= */
        .section-header {
            text-align: center;
            max-width: 720px;
            margin: 0 auto 44px;
        }

        .section-eyebrow {
            display: inline-block;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.4px;
            color: var(--rtx-sky);
            margin-bottom: 8px;
        }

        .section-heading {
            font-size: clamp(1.7rem, 3vw, 2.35rem);
            font-weight: 800;
            margin-bottom: 10px;
        }

        .section-sub {
            font-size: 0.98rem;
            line-height: 1.65;
        }

        /* ================= LATEST INTERNSHIPS ================= */
        .internships-showcase {
            background-color: var(--rtx-black);
            color: var(--rtx-white);
            padding: 72px 0;
        }

        .internships-showcase .section-eyebrow {
            color: var(--rtx-light-blue);
        }

        .internships-showcase .section-sub {
            color: #cbd5e1;
        }

        .scroll-container {
            position: relative;
            overflow: hidden;
            width: 100%;
            padding: 12px 0;
            -webkit-mask-image: linear-gradient(to right, transparent, black 4%, black 96%, transparent);
            mask-image: linear-gradient(to right, transparent, black 4%, black 96%, transparent);
        }

        .scroll-content {
            display: flex;
            gap: 22px;
            width: max-content;
            will-change: transform;
            animation: scroll-left 32s linear infinite;
        }

        .scroll-container:hover .scroll-content {
            animation-play-state: paused;
        }

        @keyframes scroll-left {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        .internship-slide-card {
            width: 310px;
            flex: 0 0 auto;
            background: linear-gradient(180deg, var(--rtx-dark-blue) 0%, #081220 100%);
            border: 1px solid rgba(56, 189, 248, 0.28);
            border-radius: 16px;
            padding: 22px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.45);
            transition: transform 0.25s ease, border-color 0.25s ease;
        }

        .internship-slide-card:hover {
            transform: translateY(-5px);
            border-color: var(--rtx-light-blue);
        }

        .internship-slide-card .card-title {
            color: var(--rtx-white);
            font-size: 1.12rem;
            font-weight: 700;
            margin-bottom: 10px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .internship-slide-card .card-text {
            color: #cbd5e1;
            font-size: 0.88rem;
            line-height: 1.6;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 16px;
        }

        .status-pill {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-bottom: 14px;
        }

        .status-open {
            background: rgba(56, 189, 248, 0.16);
            color: var(--rtx-light-blue);
            border: 1px solid rgba(56, 189, 248, 0.4);
        }

        .status-closed {
            background: rgba(255, 255, 255, 0.08);
            color: #cbd5e1;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .btn-card-action {
            display: inline-block;
            width: 100%;
            text-align: center;
            padding: 10px 14px;
            border-radius: 10px;
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .btn-card-register {
            background: var(--rtx-light-blue);
            color: var(--rtx-black);
        }

        .btn-card-register:hover {
            background: var(--rtx-white);
            color: var(--rtx-black);
        }

        .btn-card-book {
            background: transparent;
            color: var(--rtx-light-blue);
            border: 1px solid var(--rtx-light-blue);
        }

        .btn-card-book:hover {
            background: var(--rtx-light-blue);
            color: var(--rtx-black);
        }

        /* ================= 6 SERVICES CARDS ================= */
        .programs-section {
            background-color: var(--rtx-offwhite);
            color: var(--rtx-black);
            padding: 80px 0;
        }

        .programs-section .section-heading {
            color: var(--rtx-dark-blue);
        }

        .programs-section .section-sub {
            color: #475569;
        }

        .program-card-link {
            text-decoration: none !important;
            color: inherit !important;
            display: block;
            height: 100%;
        }

        .program-card {
            background: var(--rtx-white);
            border: 1px solid rgba(12, 29, 51, 0.1);
            border-radius: 18px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: 0 10px 30px rgba(12, 29, 51, 0.07);
            transition: transform 0.28s ease, box-shadow 0.28s ease, border-color 0.28s ease;
        }

        .program-card:hover {
            transform: translateY(-7px);
            border-color: var(--rtx-sky);
            box-shadow: 0 18px 40px rgba(14, 165, 233, 0.16);
        }

        .program-thumb {
            width: 100%;
            height: 210px;
            overflow: hidden;
            position: relative;
            background-color: var(--rtx-dark-blue);
        }

        .program-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .program-thumb::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 50%, rgba(5, 10, 20, 0.45) 100%);
        }

        .program-card-body {
            padding: 22px 24px 24px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .program-card-body h5 {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--rtx-dark-blue);
            margin-bottom: 10px;
        }

        .program-card-body p {
            font-size: 0.91rem;
            line-height: 1.65;
            color: #334155;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 18px;
            flex-grow: 1;
        }

        .program-more {
            font-size: 0.86rem;
            font-weight: 700;
            color: var(--rtx-sky);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .program-card:hover .program-more {
            color: var(--rtx-dark-blue);
        }

        /* ================= METRICS & GALLERY ================= */
        .metrics-gallery-section {
            background: linear-gradient(180deg, var(--rtx-dark-blue) 0%, var(--rtx-black) 100%);
            color: var(--rtx-white);
            padding: 72px 0 64px;
        }

        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            max-width: 960px;
            margin: 0 auto 52px;
        }

        .metric-card {
            background: rgba(5, 10, 20, 0.6);
            border: 1px solid rgba(56, 189, 248, 0.3);
            border-radius: 16px;
            padding: 28px 20px;
            text-align: center;
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.35);
        }

        .metric-card .count {
            font-size: 2.8rem;
            font-weight: 800;
            color: var(--rtx-light-blue);
            line-height: 1.1;
        }

        .metric-card .count::after {
            content: '+';
            margin-left: 2px;
        }

        .metric-card .metric-label {
            margin-top: 8px;
            font-size: 0.9rem;
            font-weight: 600;
            letter-spacing: 1.2px;
            color: var(--rtx-white);
        }

        @media (max-width: 768px) {
            .metrics-grid {
                grid-template-columns: 1fr;
                gap: 16px;
            }
        }

        .gallery-container {
            position: relative;
            overflow: hidden;
            width: 100%;
            height: 210px;
            -webkit-mask-image: linear-gradient(to right, transparent, black 4%, black 96%, transparent);
            mask-image: linear-gradient(to right, transparent, black 4%, black 96%, transparent);
        }

        .image-track {
            display: flex;
            align-items: center;
            height: 100%;
            width: max-content;
            will-change: transform;
            animation: gallery-scroll 30s linear infinite;
        }

        .gallery-container:hover .image-track {
            animation-play-state: paused;
        }

        .image-track img {
            height: 195px;
            width: 280px;
            margin-right: 14px;
            object-fit: cover;
            border-radius: 14px;
            border: 1px solid rgba(56, 189, 248, 0.25);
        }

        @keyframes gallery-scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }

        /* ================= WHY CHOOSE US 8-GRID ================= */
        .features-section {
            background-color: var(--rtx-white);
            padding: 80px 0;
        }

        .features-section .section-heading {
            color: var(--rtx-dark-blue);
        }

        .features-section .section-sub {
            color: #475569;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .feature-card {
            background-color: var(--rtx-offwhite);
            border: 1px solid rgba(12, 29, 51, 0.1);
            border-radius: 16px;
            padding: 28px 20px;
            text-align: center;
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            border-color: var(--rtx-sky);
            background-color: var(--rtx-white);
            box-shadow: 0 14px 30px rgba(14, 165, 233, 0.12);
        }

        .feature-icon-bg {
            width: 66px;
            height: 66px;
            background: linear-gradient(135deg, var(--rtx-dark-blue), var(--rtx-navy));
            border: 2px solid var(--rtx-light-blue);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
        }

        .feature-icon-bg img {
            width: 32px;
            height: 32px;
            object-fit: contain;
        }

        .feature-card h3 {
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--rtx-dark-blue);
            margin-bottom: 8px;
        }

        .feature-card p {
            font-size: 0.88rem;
            line-height: 1.6;
            color: #475569;
            margin-bottom: 0;
        }

        @media (max-width: 1100px) {
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 576px) {
            .features-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ================= ASSOCIATED INSTITUTE ================= */
        .partner-section {
            background-color: var(--rtx-ice);
            padding: 46px 20px;
            text-align: center;
            border-top: 1px solid rgba(14, 165, 233, 0.25);
        }

        .partner-section h3 {
            font-size: 0.85rem;
            font-weight: 700;
            letter-spacing: 2px;
            color: var(--rtx-dark-blue);
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        .partner-section img {
            max-width: 170px;
            height: auto;
            transition: transform 0.25s ease;
        }

        .partner-section img:hover {
            transform: scale(1.06);
        }

        /* ================= FOOTER ================= */
        .rtx-footer {
            background-color: var(--rtx-dark-blue);
            color: var(--rtx-white);
            padding: 60px 0 0;
            border-top: 2px solid var(--rtx-sky);
        }

        .footer-brand-logo {
            height: 54px;
            width: auto;
            margin-bottom: 14px;
        }

        .footer-tagline {
            color: #cbd5e1;
            font-size: 0.88rem;
            line-height: 1.7;
            max-width: 260px;
        }

        .rtx-footer h4 {
            font-size: 1rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--rtx-white);
            margin-bottom: 22px;
            position: relative;
        }

        .rtx-footer h4::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -8px;
            width: 40px;
            height: 2px;
            background-color: var(--rtx-light-blue);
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
            font-size: 0.92rem;
            transition: color 0.25s ease, padding-left 0.25s ease;
        }

        .footer-links a:hover {
            color: var(--rtx-light-blue);
            padding-left: 6px;
        }

        .footer-social {
            display: flex;
            gap: 10px;
        }

        .footer-social a {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.12);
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
            transform: translateY(-2px);
        }

        .footer-bottom {
            background-color: var(--rtx-black);
            color: #cbd5e1;
            text-align: center;
            padding: 18px 15px;
            margin-top: 44px;
            font-size: 0.85rem;
            border-top: 1px solid rgba(56, 189, 248, 0.15);
        }

        .footer-bottom a {
            color: var(--rtx-light-blue);
            text-decoration: none;
            font-weight: 600;
        }

        /* ================= FLOATING CHAT WIDGET ================= */
        .whatsapp-widget {
            position: fixed;
            bottom: 22px;
            right: 22px;
            z-index: 1040;
        }

        .whatsapp-btn {
            background: linear-gradient(135deg, var(--rtx-dark-blue), var(--rtx-sky));
            color: var(--rtx-white);
            border: 2px solid var(--rtx-light-blue);
            border-radius: 50%;
            width: 60px;
            height: 60px;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(5, 10, 20, 0.35);
            transition: transform 0.25s ease;
        }

        .whatsapp-btn:hover {
            transform: scale(1.07);
        }

        .whatsapp-chat-container {
            width: 340px;
            max-width: calc(100vw - 32px);
            background-color: var(--rtx-white);
            border: 1px solid rgba(12, 29, 51, 0.18);
            border-radius: 16px;
            box-shadow: 0 18px 45px rgba(5, 10, 20, 0.3);
            display: none;
            flex-direction: column;
            position: absolute;
            bottom: 76px;
            right: 0;
            overflow: hidden;
        }

        .whatsapp-chat-container.active {
            display: flex;
        }

        .chat-header {
            background: linear-gradient(135deg, var(--rtx-black), var(--rtx-dark-blue));
            color: var(--rtx-white);
            padding: 14px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .chat-header-info {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .chat-header-info img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            background: var(--rtx-white);
            padding: 2px;
        }

        .contact-name {
            display: block;
            font-weight: 700;
            font-size: 0.95rem;
        }

        .contact-status {
            display: block;
            font-size: 0.75rem;
            color: var(--rtx-light-blue);
        }

        .chat-header .close-btn {
            background: none;
            border: none;
            color: var(--rtx-white);
            cursor: pointer;
        }

        .chat-body {
            background-color: var(--rtx-offwhite);
            padding: 18px 16px;
            color: var(--rtx-dark-blue);
            font-size: 0.88rem;
        }

        .chat-bubble {
            background: var(--rtx-white);
            border: 1px solid rgba(14, 165, 233, 0.25);
            border-radius: 12px;
            padding: 10px 14px;
            color: var(--rtx-dark-blue);
        }

        .chat-footer {
            display: flex;
            padding: 10px;
            background-color: var(--rtx-white);
            border-top: 1px solid #e2e8f0;
            gap: 8px;
        }

        .message-input {
            flex-grow: 1;
            padding: 9px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 999px;
            font-size: 0.88rem;
            outline: none;
        }

        .message-input:focus {
            border-color: var(--rtx-sky);
        }

        .send-btn {
            background-color: var(--rtx-dark-blue);
            color: var(--rtx-white);
            border: 1px solid var(--rtx-light-blue);
            border-radius: 50%;
            width: 42px;
            height: 42px;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: background 0.25s ease;
        }

        .send-btn:hover {
            background-color: var(--rtx-light-blue);
            color: var(--rtx-black);
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="rtx-navbar">
        <a href="index.php" class="rtx-brand">
            <img src="img/rtxxxnew.png" alt="ReTechNox Logo">
            <span>Retechnox</span>
        </a>

        <div class="rtx-nav-links">
            <a href="index.php">Home</a>
            <a href="all_internship.php">Internship</a>
            <a href="all_work.php">Workshops &amp; Events</a>
            <a href="all_tut.php">Tuitions</a>
            <a href="upcoming_events.php">Upcoming Dates</a>
            <a href="https://wa.me/+916238795437" class="nav-cta">Contact Us</a>
        </div>

        <button class="nav-toggle" type="button" aria-label="Open menu" onclick="openNav()">
            <i class="fas fa-bars"></i>
        </button>
    </nav>

    <!-- Mobile Overlay Menu -->
    <div id="myNav" class="mobile-overlay">
        <button class="close-btn" type="button" aria-label="Close menu" onclick="closeNav()">&times;</button>
        <div class="mobile-overlay-content">
            <a href="index.php" onclick="closeNav()">Home</a>
            <a href="all_internship.php">Internship</a>
            <a href="all_work.php">Workshops &amp; Events</a>
            <a href="all_tut.php">Tuitions</a>
            <a href="upcoming_events.php">Upcoming Dates</a>
            <a href="https://wa.me/+916238795437">Contact Us</a>
            <div class="social-icons-mobile">
                <a href="https://chat.whatsapp.com/FD814OHDdKtD0sqhte3KRT" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                <a href="http://www.instagram.com/retechnox" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                <a href="http://linkedin.com/company/retechnox-technologies" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
    </div>

    <!-- Floating WhatsApp Chat Widget -->
    <div class="whatsapp-widget">
        <button class="whatsapp-btn" id="toggleChatBtn" aria-label="Chat with Retechnox">
            <i class="fab fa-whatsapp fa-lg"></i>
        </button>

        <div class="whatsapp-chat-container" id="chatContainer">
            <div class="chat-header">
                <div class="chat-header-info">
                    <img src="img/rtxxxnew.png" alt="Retechnox Logo">
                    <div>
                        <span class="contact-name">Retechnox</span>
                        <span class="contact-status">Typically replies fast</span>
                    </div>
                </div>
                <button class="close-btn" id="closeChatBtn" aria-label="Close chat">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="chat-body" id="chatBody">
                <div class="chat-bubble">
                    Hi there! Ask us about upcoming internships, workshops, event dates, or tuitions.
                </div>
            </div>
            <div class="chat-footer">
                <input type="text" class="message-input" id="messageInput" placeholder="Type your message...">
                <button class="send-btn" id="sendMessageBtn" aria-label="Send message">
                    <i class="fas fa-paper-plane"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Hero Carousel -->
    <div id="carouselExample" class="carousel slide carousel-fade hero-carousel" data-bs-ride="carousel" data-bs-interval="3500">
        <div class="carousel-inner">
            <!-- Slide 1: Internships -->
            <div class="carousel-item active">
                <div class="hero-split">
                    <div class="hero-media" style="background-image: url('img/3.jpg');"></div>
                    <div class="hero-panel">
                        <span class="hero-badge"><i class="fas fa-laptop-code"></i> Career-Ready Programs</span>
                        <h1 class="hero-title">Industry <span>Internships</span></h1>
                        <p class="hero-desc">
                            Explore our internships, available both online and offline across all branches.
                            Gain hands-on experience and practical skill development tailored to your field,
                            enhancing your resume and preparing you for a successful career.
                        </p>
                        <div class="hero-actions">
                            <a href="all_internship.php" class="btn-rtx-primary">
                                Explore Internships <i class="fas fa-arrow-right"></i>
                            </a>
                            <a href="upcoming_events.php" class="btn-rtx-outline">
                                Upcoming Dates
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2: Tuitions -->
            <div class="carousel-item">
                <div class="hero-split">
                    <div class="hero-media" style="background-image: url('img/2.jpg');"></div>
                    <div class="hero-panel">
                        <span class="hero-badge"><i class="fas fa-chalkboard-teacher"></i> Live &amp; Recorded Sessions</span>
                        <h1 class="hero-title">Focused <span>Tuitions</span></h1>
                        <p class="hero-desc">
                            Join our comprehensive tuition programs featuring online, recorded,
                            and live sessions tailored to your needs, led by experienced and
                            approachable faculty.
                        </p>
                        <div class="hero-actions">
                            <a href="all_tut.php" class="btn-rtx-primary">
                                Explore Tuitions <i class="fas fa-arrow-right"></i>
                            </a>
                            <a href="all_work.php" class="btn-rtx-outline">
                                Workshops &amp; Events
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <ol class="carousel-indicators">
            <li data-bs-target="#carouselExample" data-bs-slide-to="0" class="active"></li>
            <li data-bs-target="#carouselExample" data-bs-slide-to="1"></li>
        </ol>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>

    <!-- Brand Identity Section -->
    <section class="about-band">
        <div class="container">
            <div class="about-logo-ring">
                <img src="img/rtx.png" alt="Retechnox Logo">
            </div>
            <h2>RETECHNOX <span>TECHNOLOGIES LLP</span></h2>
            <p>
                We offer internships, workshops, and personalized tuition to meet your needs.
                Looking to enhance your tech skills? Our institution provides cutting-edge courses
                across various technology domains, ensuring you stay ahead in your field.
            </p>
            <div class="about-pills">
                <span class="about-pill"><i class="fas fa-check-circle"></i> Hands-On Projects</span>
                <span class="about-pill"><i class="fas fa-check-circle"></i> Corporate Expert Mentors</span>
                <span class="about-pill"><i class="fas fa-check-circle"></i> Verified Certificates</span>
            </div>
        </div>
    </section>

    <!-- Latest Internships Marquee -->
    <section class="internships-showcase">
        <div class="container">
            <div class="section-header">
                <span class="section-eyebrow">Open Batches &amp; Slots</span>
                <h2 class="section-heading text-white">Latest Internships</h2>
                <p class="section-sub">Browse active internship tracks and reserve your seat before batches fill up.</p>
            </div>

            <?php
            try {
                $stmt = $pdo->query("SELECT * FROM internships ORDER BY FIELD(status, 'open', 'closed'), created_at DESC");
                $internshipsList = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (count($internshipsList) > 0) {
                    echo '<div class="scroll-container">';
                    echo '<div class="scroll-content" id="internshipsTrack">';
                    foreach ($internshipsList as $row) {
                        renderInternshipCard($row);
                    }
                    // Duplicate once for seamless loop when enough cards exist
                    if (count($internshipsList) >= 2) {
                        foreach ($internshipsList as $row) {
                            renderInternshipCard($row);
                        }
                    }
                    echo '</div>';
                    echo '</div>';
                } else {
                    echo '<p class="text-center text-light">No internships available at the moment.</p>';
                }
            } catch (PDOException $e) {
                echo '<p class="text-danger text-center">Error fetching internships: ' . htmlspecialchars($e->getMessage()) . '</p>';
            }

            function renderInternshipCard($row)
            {
                echo '<div class="internship-slide-card">';
                echo '<div>';
                if ($row['status'] === 'open') {
                    echo '<span class="status-pill status-open">Open</span>';
                } else {
                    echo '<span class="status-pill status-closed">Upcoming Batch</span>';
                }
                echo '<h5 class="card-title">' . htmlspecialchars($row['title']) . '</h5>';
                echo '<p class="card-text">' . htmlspecialchars($row['description']) . '</p>';
                echo '</div>';
                echo '<div>';
                if ($row['status'] === 'open') {
                    echo '<a href="registerintern.php?id=' . (int)$row['id'] . '" class="btn-card-action btn-card-register" target="_blank">Register Now</a>';
                } else {
                    echo '<a href="https://wa.me/+916238795437" class="btn-card-action btn-card-book">Book Slot</a>';
                }
                echo '</div>';
                echo '</div>';
            }
            ?>

            <div class="text-center mt-4">
                <a href="all_internship.php" class="btn-rtx-outline">
                    View All Internships <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- 6 Programs & Services Grid -->
    <section class="programs-section">
        <div class="container">
            <div class="section-header">
                <span class="section-eyebrow">What We Offer</span>
                <h2 class="section-heading">Explore Our Programs</h2>
                <p class="section-sub">
                    Structured learning paths, practical bootcamps, and live event schedules built for students and aspiring engineers.
                </p>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-12 col-md-6 col-lg-4">
                    <a href="all_internship.php" class="program-card-link">
                        <div class="program-card">
                            <div class="program-thumb"><img src="img/3.jpg" alt="Internships" loading="lazy" decoding="async"></div>
                            <div class="program-card-body">
                                <h5>Internships</h5>
                                <p>
                                    Explore our internships, available both online and offline across all branches.
                                    Gain hands-on experience and skill development tailored to your field,
                                    enhancing your resume and preparing you for a successful career.
                                </p>
                                <span class="program-more">Explore Internships <i class="fas fa-arrow-right"></i></span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <a href="all_work.php" class="program-card-link">
                        <div class="program-card">
                            <div class="program-thumb"><img src="img/my.jpg" alt="Workshops and Events" loading="lazy" decoding="async"></div>
                            <div class="program-card-body">
                                <h5>Workshops &amp; Events</h5>
                                <p>
                                    We offer 1 to 5-day workshops and a variety of events, both online and offline,
                                    complete with certificates. Enhance your resume and prepare for a successful career
                                    with our engaging programs designed to equip you with valuable skills and knowledge.
                                </p>
                                <span class="program-more">Browse Workshops <i class="fas fa-arrow-right"></i></span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <a href="all_tut.php" class="program-card-link">
                        <div class="program-card">
                            <div class="program-thumb"><img src="img/2.jpg" alt="Tuition" loading="lazy" decoding="async"></div>
                            <div class="program-card-body">
                                <h5>Tuition</h5>
                                <p>
                                    Join our comprehensive tuition programs featuring online, recorded,
                                    and live sessions tailored to your needs, from experienced and
                                    friendly faculty.
                                </p>
                                <span class="program-more">View Tuitions <i class="fas fa-arrow-right"></i></span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <a href="master.php" class="program-card-link">
                        <div class="program-card">
                            <div class="program-thumb"><img src="img/101.jpg" alt="Master Course" loading="lazy" decoding="async"></div>
                            <div class="program-card-body">
                                <h5>Master Course</h5>
                                <p>
                                    Join our 1-3 month internship program, featuring a master course to enhance your
                                    skills. With expert mentorship and placement assistance, along with certificates,
                                    this is a great opportunity to boost your career!
                                </p>
                                <span class="program-more">Explore Master Course <i class="fas fa-arrow-right"></i></span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <a href="upcoming_events.php" class="program-card-link">
                        <div class="program-card">
                            <div class="program-thumb"><img src="img/card_events.jpg" alt="Upcoming Event Dates" loading="lazy" decoding="async"></div>
                            <div class="program-card-body">
                                <h5>Upcoming Event Dates</h5>
                                <p>
                                    Stay updated with our upcoming workshops, bootcamps, seminars, and event schedules.
                                    Check dates, live countdowns, available seats, and book your slot early!
                                </p>
                                <span class="program-more">View Event Calendar <i class="fas fa-arrow-right"></i></span>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="col-12 col-md-6 col-lg-4">
                    <a href="https://forms.gle/viQvrCTnkdgmyTb48" class="program-card-link">
                        <div class="program-card">
                            <div class="program-thumb"><img src="img/card_ambassador.jpg" alt="Campus Ambassador" loading="lazy" decoding="async"></div>
                            <div class="program-card-body">
                                <h5>Campus Ambassador</h5>
                                <p>
                                    Become our Campus Ambassador and earn up to ₹10,000, along with certificates,
                                    free internships, and exciting gifts for top performers. Gain leadership experience,
                                    rewards, and recognition!
                                </p>
                                <span class="program-more">Apply Now <i class="fas fa-arrow-right"></i></span>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Impact Metrics & Event Gallery -->
    <section class="metrics-gallery-section">
        <div class="container">
            <div class="section-header">
                <span class="section-eyebrow text-info">Our Impact</span>
                <h2 class="section-heading text-white">Trusted By Thousands of Learners</h2>
            </div>

            <div class="metrics-grid metrics-section">
                <div class="metric-card">
                    <div class="count" data-count="2200">0</div>
                    <div class="metric-label">CERTIFICATES ISSUED</div>
                </div>
                <div class="metric-card">
                    <div class="count" data-count="400">0</div>
                    <div class="metric-label">INTERNSHIPS</div>
                </div>
                <div class="metric-card">
                    <div class="count" data-count="150">0</div>
                    <div class="metric-label">TUITIONS</div>
                </div>
            </div>
        </div>

        <div class="gallery-container">
            <div class="image-track" id="imageTrack">
                <img src="img/f1.jpg" alt="Retechnox Event 1" loading="lazy" decoding="async">
                <img src="img/f2.jpg" alt="Retechnox Event 2" loading="lazy" decoding="async">
                <img src="img/f3.jpg" alt="Retechnox Event 3" loading="lazy" decoding="async">
                <img src="img/f4.jpg" alt="Retechnox Event 4" loading="lazy" decoding="async">
                <img src="img/f5.jpg" alt="Retechnox Event 5" loading="lazy" decoding="async">
                <img src="img/f6.jpg" alt="Retechnox Event 6" loading="lazy" decoding="async">
                <img src="img/f7.jpg" alt="Retechnox Event 7" loading="lazy" decoding="async">
                <img src="img/f8.jpg" alt="Retechnox Event 8" loading="lazy" decoding="async">
                <img src="img/f9.jpg" alt="Retechnox Event 9" loading="lazy" decoding="async">
                <img src="img/f10.jpg" alt="Retechnox Event 10" loading="lazy" decoding="async">
                <img src="img/f11.jpg" alt="Retechnox Event 11" loading="lazy" decoding="async">
                <img src="img/f12.jpg" alt="Retechnox Event 12" loading="lazy" decoding="async">
            </div>
        </div>
    </section>

    <!-- Why Choose Retechnox (8 Feature Cards) -->
    <section class="features-section">
        <div class="container">
            <div class="section-header">
                <span class="section-eyebrow">Why Retechnox</span>
                <h2 class="section-heading">Built For Practical Learning</h2>
                <p class="section-sub">Everything designed to give you real-world confidence, mentorship, and career momentum.</p>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon-bg"><img src="img/timer.png" alt="Flexible Timings"></div>
                    <h3>Flexible Timings</h3>
                    <p>Learn comfortably with sessions scheduled around your college and project hours.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon-bg"><img src="img/user.png" alt="Full Hands-On Training"></div>
                    <h3>Full Hands-On Training</h3>
                    <p>Learn from anywhere with guided practical implementation and live demos.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon-bg"><img src="img/classes.png" alt="Students Trained"></div>
                    <h3>17,000+ Students Last Year</h3>
                    <p>Backed by 95% positive student feedback across workshops and internships.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon-bg"><img src="img/money.png" alt="Affordable Fees"></div>
                    <h3>Affordable Fees</h3>
                    <p>Accessible, student-friendly pricing without compromising training quality.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon-bg"><img src="img/user.png" alt="Corporate Expert Trainer"></div>
                    <h3>Corporate Expert Trainers</h3>
                    <p>Certified industry trainers guiding you through real-time engineering projects.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon-bg"><img src="img/classes.png" alt="Updated Syllabus"></div>
                    <h3>Updated Syllabus</h3>
                    <p>Modern curriculum crafted by industry experts aligned with current tech stacks.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon-bg"><img src="img/degree.png" alt="Earn Certificates"></div>
                    <h3>Earn Certificates</h3>
                    <p>Verified certificates valuable for campus placements and building your CV.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon-bg"><img src="img/timer.png" alt="Upcoming Event Dates"></div>
                    <h3>Upcoming Event Dates</h3>
                    <p>Stay updated with our upcoming workshops, events, and schedules.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Associated Institute -->
    <section class="partner-section">
        <h3>Associated Institute</h3>
        <img src="img/ktupori.png" alt="Associated Institute Logo" loading="lazy" decoding="async">
    </section>

    <!-- Footer -->
    <footer class="rtx-footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-12 col-md-6 col-lg-3">
                    <img src="img/rtxxxnew.png" alt="ReTechNox Logo" class="footer-brand-logo" loading="lazy" decoding="async">
                    <p class="footer-tagline">
                        Empowering engineering students and professionals with hands-on internships, workshops, and tailored tuitions.
                    </p>
                </div>

                <div class="col-6 col-md-6 col-lg-3">
                    <h4>Services</h4>
                    <ul class="footer-links">
                        <li><a href="all_internship.php">Internships</a></li>
                        <li><a href="all_tut.php">Tuitions</a></li>
                        <li><a href="all_work.php">Workshops And Events</a></li>
                        <li><a href="upcoming_events.php">Upcoming Event Dates</a></li>
                        <li><a href="https://wa.me/+916238795437">Contact</a></li>
                        <li><a href="admin/admin.php">Admin</a></li>
                    </ul>
                </div>

                <div class="col-6 col-md-6 col-lg-3">
                    <h4>Follow Us</h4>
                    <div class="footer-social">
                        <a href="https://chat.whatsapp.com/FD814OHDdKtD0sqhte3KRT" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                        <a href="http://www.instagram.com/retechnox" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="http://linkedin.com/company/retechnox-technologies" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-3">
                    <h4>Contact</h4>
                    <ul class="footer-links">
                        <li><a href="https://wa.me/+916238795437">Contact-us: +916238795437</a></li>
                        <li><a href="mailto:Retechnox@gmail.com">Email-us: Retechnox@gmail.com</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            Copyright 2024 Retechnox Technologies LLP all rights reserved &bull;
            <a href="https://www.instagram.com/crem.create/">crem.create</a>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" defer></script>
    <script>
        function openNav() {
            document.getElementById("myNav").style.height = "100%";
        }

        function closeNav() {
            document.getElementById("myNav").style.height = "0%";
        }

        // Instant prefetch on hover/touchstart for near-zero click latency
        (function () {
            const prefetched = new Set();
            function prefetchUrl(url) {
                if (!url || prefetched.has(url)) return;
                if (url.indexOf('/admin/') !== -1) return;
                prefetched.add(url);
                const link = document.createElement('link');
                link.rel = 'prefetch';
                link.href = url;
                document.head.appendChild(link);
            }
            function handleIntent(e) {
                const anchor = e.target.closest('a[href]');
                if (!anchor) return;
                if (anchor.origin !== window.location.origin) return;
                prefetchUrl(anchor.href);
            }
            document.addEventListener('pointerover', handleIntent, { passive: true });
            document.addEventListener('touchstart', handleIntent, { passive: true });
        })();

        // WhatsApp Chat Widget
        document.addEventListener('DOMContentLoaded', function () {
            const toggleChatBtn = document.getElementById('toggleChatBtn');
            const closeChatBtn = document.getElementById('closeChatBtn');
            const chatContainer = document.getElementById('chatContainer');
            const messageInput = document.getElementById('messageInput');
            const sendMessageBtn = document.getElementById('sendMessageBtn');

            toggleChatBtn.addEventListener('click', function () {
                chatContainer.classList.toggle('active');
            });

            closeChatBtn.addEventListener('click', function () {
                chatContainer.classList.remove('active');
            });

            sendMessageBtn.addEventListener('click', function () {
                const message = messageInput.value.trim();
                if (message) {
                    const whatsappNumber = '+916238795437';
                    const whatsappUrl = `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;
                    window.open(whatsappUrl, '_blank');
                    messageInput.value = '';
                    chatContainer.classList.remove('active');
                }
            });

            messageInput.addEventListener('keypress', function (e) {
                if (e.key === 'Enter') {
                    sendMessageBtn.click();
                }
            });

            // Seamless photo gallery clone
            const imageTrack = document.getElementById('imageTrack');
            if (imageTrack) {
                const images = Array.from(imageTrack.children);
                images.forEach(image => {
                    imageTrack.appendChild(image.cloneNode(true));
                });
            }

            // Animated counters on scroll
            function animateCounters() {
                const counters = document.querySelectorAll('.count');
                counters.forEach(counter => {
                    const target = +counter.getAttribute('data-count');
                    const increment = Math.ceil(target / 90);
                    let current = 0;

                    const updateCounter = () => {
                        if (current < target) {
                            current += increment;
                            counter.textContent = current > target ? target : current;
                            setTimeout(updateCounter, 14);
                        } else {
                            counter.textContent = target;
                        }
                    };
                    updateCounter();
                });
            }

            const metricsSection = document.querySelector('.metrics-section');
            if (metricsSection && 'IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries, obs) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            animateCounters();
                            obs.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.4 });
                observer.observe(metricsSection);
            } else {
                animateCounters();
            }
        });
    </script>
</body>

</html>
