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

        /* ================= TOP ANNOUNCEMENT BAR ================= */
        .rtx-announcement {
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

        /* ================= HEADER / NAVBAR ================= */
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
            gap: 22px;
        }

        .rtx-nav-links a {
            text-decoration: none;
            color: var(--rtx-dark-blue);
            font-weight: 600;
            font-size: 0.92rem;
            position: relative;
            transition: color 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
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

        .rtx-nav-links a:not(.nav-cta):hover::after {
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
            background: var(--rtx-offwhite);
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
            .rtx-navbar.scrolled {
                padding: 10px 16px;
            }
            .rtx-nav-links {
                display: none;
            }
            .nav-toggle {
                display: block;
            }
        }

        @media (max-width: 520px) {
            .rtx-announcement {
                font-size: 0.74rem;
                padding: 7px 10px;
                line-height: 1.4;
            }
            .rtx-brand {
                gap: 6px;
            }
            .rtx-brand-mark img {
                height: 26px;
            }
            .rtx-brand-name {
                font-size: 1.05rem;
            }
            .rtx-brand-sub {
                font-size: 0.56rem;
                letter-spacing: 1px;
            }
        }

        /* ================= HERO CAROUSEL ================= */
        .hero-carousel {
            background-color: var(--rtx-black);
            position: relative;
            overflow: hidden;
        }

        .hero-carousel .carousel-item {
            min-height: 580px;
            height: calc(100vh - 108px);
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
            position: relative;
            overflow: hidden;
            background: radial-gradient(circle at 30% 30%, rgba(56, 189, 248, 0.16), transparent 55%),
                        linear-gradient(135deg, #071326 0%, var(--rtx-dark-blue) 50%, #050a14 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 36px 40px;
            border-right: 1px solid rgba(56, 189, 248, 0.2);
        }

        .hero-stage-grid {
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(56, 189, 248, 0.08) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(56, 189, 248, 0.08) 1px, transparent 1px);
            background-size: 42px 42px;
            pointer-events: none;
        }

        .stage-ring {
            position: absolute;
            width: 420px;
            height: 420px;
            border-radius: 50%;
            border: 1px dashed rgba(56, 189, 248, 0.28);
            pointer-events: none;
            animation: spinSlow 24s linear infinite;
        }

        @keyframes spinSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .stage-card {
            position: relative;
            z-index: 2;
            width: 100%;
            max-width: 480px;
            background: rgba(5, 10, 20, 0.88);
            border: 1.5px solid rgba(56, 189, 248, 0.45);
            border-radius: 20px;
            padding: 22px 24px;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.55), 0 0 40px rgba(56, 189, 248, 0.15);
            animation: floatStage 5s ease-in-out infinite;
        }

        @keyframes floatStage {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-7px); }
        }

        .stage-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 14px;
            margin-bottom: 16px;
            border-bottom: 1px solid rgba(56, 189, 248, 0.2);
        }

        .stage-dots {
            display: flex;
            gap: 6px;
        }

        .stage-dots span {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.28);
        }

        .stage-dots span:first-child {
            background: var(--rtx-light-blue);
        }

        .stage-title-bar {
            font-size: 0.76rem;
            font-weight: 600;
            color: #cbd5e1;
            letter-spacing: 0.5px;
        }

        .stage-pill {
            background: rgba(56, 189, 248, 0.16);
            color: var(--rtx-light-blue);
            border: 1px solid rgba(56, 189, 248, 0.45);
            border-radius: 999px;
            padding: 3px 10px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .stage-code-block {
            background: var(--rtx-dark-blue);
            border: 1px solid rgba(56, 189, 248, 0.22);
            border-radius: 12px;
            padding: 14px 16px;
            font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
            font-size: 0.82rem;
            line-height: 1.7;
            color: #e2e8f0;
            margin-bottom: 16px;
        }

        .code-accent { color: var(--rtx-light-blue); font-weight: 600; }
        .code-white { color: var(--rtx-white); font-weight: 600; }

        .stage-progress-wrap {
            margin-bottom: 18px;
        }

        .stage-progress-head {
            display: flex;
            justify-content: space-between;
            font-size: 0.78rem;
            color: #cbd5e1;
            margin-bottom: 6px;
            font-weight: 600;
        }

        .stage-progress-head span:last-child {
            color: var(--rtx-light-blue);
        }

        .stage-progress-track {
            height: 8px;
            background: var(--rtx-navy);
            border-radius: 999px;
            overflow: hidden;
        }

        .stage-progress-fill {
            height: 100%;
            width: 92%;
            background: linear-gradient(90deg, var(--rtx-sky), var(--rtx-light-blue), var(--rtx-white));
            background-size: 200% auto;
            border-radius: 999px;
            animation: shimmerBar 2.8s linear infinite;
        }

        @keyframes shimmerBar {
            0% { background-position: 0% center; }
            100% { background-position: 200% center; }
        }

        .stage-chips {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 14px;
        }

        .stage-chip-link {
            background: var(--rtx-navy);
            border: 1px solid rgba(56, 189, 248, 0.35);
            border-radius: 12px;
            padding: 10px 8px;
            text-align: center;
            text-decoration: none;
            color: var(--rtx-white);
            font-size: 0.75rem;
            font-weight: 600;
            transition: transform 0.2s ease, background 0.2s ease, color 0.2s ease, border-color 0.2s ease;
        }

        .stage-chip-link i {
            display: block;
            font-size: 1.05rem;
            color: var(--rtx-light-blue);
            margin-bottom: 4px;
            transition: color 0.2s ease;
        }

        .stage-chip-link:hover {
            background: var(--rtx-light-blue);
            color: var(--rtx-black);
            border-color: var(--rtx-light-blue);
            transform: translateY(-3px);
        }

        .stage-chip-link:hover i {
            color: var(--rtx-black);
        }

        .stage-footer-badge {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: rgba(255, 255, 255, 0.06);
            border: 1px solid rgba(255, 255, 255, 0.14);
            border-radius: 10px;
            padding: 9px 12px;
            font-size: 0.78rem;
            color: var(--rtx-white);
        }

        .stage-footer-badge span i {
            color: var(--rtx-light-blue);
            margin-right: 6px;
        }

        /* Tuition equalizer wave bars inside Slide 2 */
        .wave-row {
            display: flex;
            align-items: flex-end;
            gap: 4px;
            height: 20px;
        }

        .wave-row span {
            width: 4px;
            background: var(--rtx-light-blue);
            border-radius: 999px;
            animation: eqWave 1.1s ease-in-out infinite alternate;
        }

        .wave-row span:nth-child(2) { animation-delay: 0.2s; }
        .wave-row span:nth-child(3) { animation-delay: 0.4s; }
        .wave-row span:nth-child(4) { animation-delay: 0.15s; }

        @keyframes eqWave {
            0% { height: 6px; opacity: 0.55; }
            100% { height: 20px; opacity: 1; }
        }

        .stage-modules {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 16px;
        }

        .stage-module-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: var(--rtx-dark-blue);
            border: 1px solid rgba(56, 189, 248, 0.22);
            border-radius: 12px;
            padding: 10px 14px;
            font-size: 0.82rem;
            color: var(--rtx-white);
        }

        .stage-module-item i {
            color: var(--rtx-light-blue);
            margin-right: 8px;
        }

        .stage-module-tag {
            font-size: 0.72rem;
            color: var(--rtx-light-blue);
            font-weight: 700;
        }

        .carousel-item.active .hero-badge,
        .carousel-item.active .hero-title,
        .carousel-item.active .hero-desc,
        .carousel-item.active .hero-actions,
        .carousel-item.active .hero-mini-stats {
            animation: heroSlideUp 0.55s ease both;
        }

        .carousel-item.active .hero-title { animation-delay: 0.06s; }
        .carousel-item.active .hero-desc { animation-delay: 0.12s; }
        .carousel-item.active .hero-actions { animation-delay: 0.18s; }
        .carousel-item.active .hero-mini-stats { animation-delay: 0.24s; }

        @keyframes heroSlideUp {
            from {
                opacity: 0;
                transform: translateY(16px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-panel {
            width: 48%;
            height: 100%;
            position: relative;
            overflow: hidden;
            background: linear-gradient(145deg, var(--rtx-black) 0%, var(--rtx-dark-blue) 55%, var(--rtx-navy) 100%);
            color: var(--rtx-white);
            padding: 56px 52px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
        }

        /* Animated glowing orb & subtle grid inside hero panel */
        .hero-orb {
            position: absolute;
            width: 340px;
            height: 340px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.24) 0%, rgba(56, 189, 248, 0) 70%);
            top: -80px;
            right: -90px;
            pointer-events: none;
            animation: floatOrb 7s ease-in-out infinite alternate;
        }

        .hero-grid-bg {
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(56, 189, 248, 0.05) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(56, 189, 248, 0.05) 1px, transparent 1px);
            background-size: 36px 36px;
            pointer-events: none;
        }

        @keyframes floatOrb {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(-25px, 25px) scale(1.12); }
        }

        .hero-panel > :not(.hero-orb):not(.hero-grid-bg) {
            position: relative;
            z-index: 2;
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
            margin-bottom: 18px;
        }

        .hero-title {
            font-size: clamp(2.2rem, 4.3vw, 3.7rem);
            font-weight: 800;
            line-height: 1.12;
            margin-bottom: 16px;
            color: var(--rtx-white);
        }

        .hero-title span {
            background: linear-gradient(90deg, var(--rtx-light-blue), #bae6fd, var(--rtx-light-blue));
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shimmerText 4s linear infinite;
        }

        @keyframes shimmerText {
            0% { background-position: 0% center; }
            100% { background-position: 200% center; }
        }

        .hero-desc {
            font-size: 1rem;
            line-height: 1.75;
            color: #cbd5e1;
            max-width: 520px;
            margin-bottom: 26px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 28px;
        }

        .btn-rtx-primary {
            position: relative;
            overflow: hidden;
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
            box-shadow: 0 10px 25px rgba(56, 189, 248, 0.28);
            transition: transform 0.22s ease, background 0.25s ease, box-shadow 0.25s ease;
        }

        .btn-rtx-primary::after {
            content: '';
            position: absolute;
            top: 0;
            left: -75%;
            width: 50%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.55), transparent);
            transform: skewX(-20deg);
            animation: btnShine 3.6s ease-in-out infinite;
        }

        @keyframes btnShine {
            0%, 60% { left: -75%; }
            100% { left: 130%; }
        }

        .btn-rtx-primary:hover {
            background: var(--rtx-white);
            border-color: var(--rtx-white);
            color: var(--rtx-black);
            transform: translateY(-2px);
        }

        .btn-rtx-primary:active,
        .btn-rtx-outline:active,
        .quick-chip:active,
        .program-card:active {
            transform: scale(0.97);
        }

        .btn-rtx-outline {
            background: rgba(5, 10, 20, 0.4);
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
            transition: border-color 0.25s ease, color 0.25s ease, transform 0.25s ease;
        }

        .btn-rtx-outline:hover {
            border-color: var(--rtx-light-blue);
            color: var(--rtx-light-blue);
            transform: translateY(-2px);
        }

        .hero-mini-stats {
            display: flex;
            flex-wrap: wrap;
            gap: 24px;
            padding-top: 18px;
            border-top: 1px solid rgba(56, 189, 248, 0.2);
            width: 100%;
            max-width: 500px;
        }

        .hero-stat strong {
            display: block;
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--rtx-light-blue);
        }

        .hero-stat span {
            font-size: 0.78rem;
            color: #cbd5e1;
        }

        .hero-carousel .carousel-indicators {
            margin-bottom: 18px;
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
            width: 44px;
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
                height: auto;
            }
            .hero-media {
                width: 100%;
                height: auto;
                padding: 24px 16px;
                border-right: none;
                border-bottom: 1px solid rgba(56, 189, 248, 0.2);
                flex-shrink: 0;
            }
            .stage-card {
                padding: 18px 16px;
            }
            .stage-chips {
                gap: 8px;
            }
            .stage-chip-link {
                font-size: 0.7rem;
                padding: 9px 6px;
            }
            .hero-panel {
                width: 100%;
                height: auto;
                justify-content: flex-start;
                padding: 26px 20px 54px;
            }
            .hero-title {
                font-size: 2rem;
                margin-bottom: 12px;
            }
            .hero-desc {
                font-size: 0.92rem;
                margin-bottom: 20px;
            }
            .hero-actions {
                width: 100%;
                gap: 10px;
                margin-bottom: 22px;
            }
            .hero-actions .btn-rtx-primary,
            .hero-actions .btn-rtx-outline {
                flex: 1 1 auto;
                justify-content: center;
                padding: 11px 18px;
                font-size: 0.86rem;
            }
            .hero-mini-stats {
                display: grid;
                grid-template-columns: repeat(3, 1fr);
                gap: 10px;
                padding-top: 14px;
            }
            .hero-stat strong {
                font-size: 1.05rem;
            }
            .hero-stat span {
                font-size: 0.7rem;
            }
            .hero-carousel .carousel-control-prev,
            .hero-carousel .carousel-control-next {
                top: 120px;
                bottom: auto;
                height: 44px;
                width: 36px;
            }
        }

        /* ================= INTERACTIVE QUICK-EXPLORE BAR ================= */
        .quick-explore-bar {
            background: var(--rtx-black);
            border-top: 1px solid rgba(56, 189, 248, 0.22);
            border-bottom: 1px solid rgba(56, 189, 248, 0.22);
            padding: 16px 16px;
        }

        .quick-explore-inner {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .quick-explore-label {
            color: var(--rtx-light-blue);
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-right: 4px;
        }

        .quick-chip {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: var(--rtx-dark-blue);
            color: var(--rtx-white);
            border: 1px solid rgba(56, 189, 248, 0.35);
            border-radius: 999px;
            padding: 8px 16px;
            font-size: 0.84rem;
            font-weight: 600;
            text-decoration: none;
            transition: transform 0.22s ease, background 0.22s ease, color 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
        }

        .quick-chip i {
            color: var(--rtx-light-blue);
            transition: color 0.22s ease, transform 0.22s ease;
        }

        .quick-chip:hover {
            background: var(--rtx-light-blue);
            color: var(--rtx-black);
            border-color: var(--rtx-light-blue);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(56, 189, 248, 0.3);
        }

        .quick-chip:hover i {
            color: var(--rtx-black);
            transform: translateX(2px);
        }

        /* ================= SCROLL REVEAL ANIMATIONS ================= */
        .reveal {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .reveal.is-visible {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-delay-1 { transition-delay: 0.08s; }
        .reveal-delay-2 { transition-delay: 0.16s; }
        .reveal-delay-3 { transition-delay: 0.24s; }

        /* ================= ABOUT BAND (HIGH-CONTRAST LOGO SHOWCASE) ================= */
        .about-band {
            background: linear-gradient(180deg, var(--rtx-dark-blue) 0%, var(--rtx-navy) 100%);
            color: var(--rtx-white);
            padding: 76px 20px;
            text-align: center;
            border-top: 1px solid rgba(56, 189, 248, 0.25);
            border-bottom: 1px solid rgba(56, 189, 248, 0.25);
            position: relative;
            overflow: hidden;
        }

        .about-logo-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            animation: floatBadge 4.5s ease-in-out infinite;
        }

        @keyframes floatBadge {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-6px); }
        }

        .about-logo-badge img {
            height: 78px;
            width: auto;
            object-fit: contain;
            filter: drop-shadow(0 10px 26px rgba(56, 189, 248, 0.35));
        }

        .about-band h2 {
            font-size: clamp(1.65rem, 3vw, 2.35rem);
            font-weight: 800;
            letter-spacing: 0.5px;
            margin-bottom: 14px;
        }

        .about-band h2 span {
            color: var(--rtx-light-blue);
        }

        .about-band p {
            max-width: 780px;
            margin: 0 auto 28px;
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
            background: rgba(5, 10, 20, 0.6);
            border: 1px solid rgba(56, 189, 248, 0.35);
            color: var(--rtx-white);
            padding: 9px 18px;
            border-radius: 999px;
            font-size: 0.85rem;
            font-weight: 500;
            transition: transform 0.25s ease, border-color 0.25s ease;
        }

        .about-pill:hover {
            transform: translateY(-2px);
            border-color: var(--rtx-light-blue);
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
            letter-spacing: 1.5px;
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
            padding: 76px 0;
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
            padding: 14px 0;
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
            border: 1.5px solid #ffffff;
            border-radius: 16px;
            padding: 22px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.45);
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .internship-slide-card:hover {
            transform: translateY(-5px);
            border-color: var(--rtx-light-blue);
            box-shadow: 0 14px 32px rgba(56, 189, 248, 0.28);
        }

        @media (max-width: 768px) {
            .scroll-content {
                gap: 14px;
                padding-left: 12px;
            }
            .internship-slide-card {
                width: 260px;
                padding: 18px;
            }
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
            position: relative;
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

        .program-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--rtx-dark-blue), var(--rtx-light-blue));
            z-index: 3;
            transition: width 0.3s ease;
        }

        .program-card:hover {
            transform: translateY(-7px);
            border-color: var(--rtx-sky);
            box-shadow: 0 18px 40px rgba(14, 165, 233, 0.16);
        }

        .program-card:hover::before {
            width: 100%;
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
            transition: transform 0.45s ease;
        }

        .program-card:hover .program-thumb img {
            transform: scale(1.06);
        }

        .program-thumb::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, transparent 50%, rgba(5, 10, 20, 0.45) 100%);
        }

        .program-tag {
            position: absolute;
            top: 12px;
            left: 12px;
            z-index: 2;
            background: rgba(5, 10, 20, 0.85);
            color: var(--rtx-light-blue);
            border: 1px solid rgba(56, 189, 248, 0.5);
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            padding: 4px 11px;
            border-radius: 999px;
            transition: background 0.25s ease, color 0.25s ease;
        }

        .program-card:hover .program-tag {
            background: var(--rtx-light-blue);
            color: var(--rtx-black);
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
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--rtx-dark-blue);
            background: var(--rtx-ice);
            border: 1px solid rgba(14, 165, 233, 0.35);
            padding: 8px 14px;
            border-radius: 999px;
            width: fit-content;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background 0.25s ease, color 0.25s ease, border-color 0.25s ease;
        }

        .program-more i {
            transition: transform 0.25s ease;
        }

        .program-card:hover .program-more {
            background: var(--rtx-dark-blue);
            border-color: var(--rtx-dark-blue);
            color: var(--rtx-white);
        }

        .program-card:hover .program-more i {
            transform: translateX(4px);
        }

        /* ================= METRICS & GALLERY ================= */
        .metrics-gallery-section {
            background: linear-gradient(180deg, var(--rtx-dark-blue) 0%, var(--rtx-black) 100%);
            color: var(--rtx-white);
            padding: 76px 0 64px;
        }

        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            max-width: 1120px;
            margin: 0 auto 52px;
        }

        .metric-card {
            background: rgba(5, 10, 20, 0.65);
            border: 1px solid rgba(56, 189, 248, 0.3);
            border-radius: 16px;
            padding: 28px 18px;
            text-align: center;
            box-shadow: 0 10px 28px rgba(0, 0, 0, 0.35);
            transition: transform 0.25s ease, border-color 0.25s ease;
        }

        .metric-card:hover {
            transform: translateY(-4px);
            border-color: var(--rtx-light-blue);
        }

        .metric-card .count {
            font-size: clamp(2rem, 2.8vw, 2.45rem);
            font-weight: 800;
            color: var(--rtx-light-blue);
            line-height: 1.1;
            white-space: nowrap;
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

        @media (max-width: 992px) {
            .metrics-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 16px;
            }
        }

        @media (max-width: 520px) {
            .metrics-grid {
                grid-template-columns: 1fr;
                gap: 14px;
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
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .feature-card:hover .feature-icon-bg {
            transform: rotate(-4deg) scale(1.06);
            box-shadow: 0 8px 20px rgba(56, 189, 248, 0.3);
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
            padding: 48px 20px 88px;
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

        /* ================= MODERN PRE-FOOTER CTA + FOOTER ================= */
        .rtx-footer-wrap {
            background: linear-gradient(180deg, var(--rtx-dark-blue) 0%, var(--rtx-black) 100%);
            color: var(--rtx-white);
            position: relative;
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

        .footer-bottom a {
            color: var(--rtx-light-blue);
            text-decoration: none;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .about-band,
            .programs-section,
            .features-section {
                padding: 52px 12px;
            }
            .internships-showcase {
                padding: 52px 0;
            }
            .metrics-gallery-section {
                padding: 52px 0 46px;
            }
            .partner-section {
                padding: 40px 16px 70px;
            }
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
            .pre-footer-btns .btn-rtx-primary,
            .pre-footer-btns .btn-rtx-outline {
                flex: 1 1 auto;
                justify-content: center;
            }
            .whatsapp-widget {
                bottom: 14px;
                right: 14px;
            }
            .whatsapp-btn {
                width: 52px;
                height: 52px;
            }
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
            width: 44px;
            height: 36px;
            border-radius: 8px;
            object-fit: contain;
            background: var(--rtx-white);
            padding: 4px;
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
            <a href="index.php">Home</a>
            <a href="all_internship.php">Internship</a>
            <a href="all_work.php">Workshops &amp; Events</a>
            <a href="all_tut.php">Tuitions</a>
            <a href="upcoming_events.php">Upcoming Dates <span class="nav-badge-new">Live</span></a>
            <a href="https://wa.me/+916238795437" class="nav-cta">
                <i class="fab fa-whatsapp"></i> Contact Us
            </a>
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
                    <img src="img/rtx.png" alt="Retechnox Logo">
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
    <div id="carouselExample" class="carousel slide hero-carousel" data-bs-ride="carousel" data-bs-interval="4000">
        <div class="carousel-inner">
            <!-- Slide 1: Internships -->
            <div class="carousel-item active">
                <div class="hero-split">
                    <div class="hero-media">
                        <div class="hero-stage-grid"></div>
                        <div class="stage-ring"></div>
                        <div class="stage-card">
                            <div class="stage-topbar">
                                <div class="stage-dots"><span></span><span></span><span></span></div>
                                <span class="stage-title-bar">RETECHNOX LABS</span>
                                <span class="stage-pill"><span class="live-dot"></span>Open</span>
                            </div>

                            <div class="stage-code-block">
                                <div><span class="code-accent">const</span> <span class="code-white">program</span> = <span class="code-accent">"Tech Internship"</span>;</div>
                                <div><span class="code-accent">mode</span>: <span class="code-white">"Online &amp; Offline"</span>,</div>
                                <div><span class="code-accent">outcome</span>: <span class="code-white">"Real Projects + Certificate"</span></div>
                            </div>

                            <div class="stage-progress-wrap">
                                <div class="stage-progress-head">
                                    <span>Hands-On Skill Track</span>
                                    <span>25,000+ Trained</span>
                                </div>
                                <div class="stage-progress-track">
                                    <div class="stage-progress-fill"></div>
                                </div>
                            </div>

                            <div class="stage-chips">
                                <a href="all_internship.php" class="stage-chip-link">
                                    <i class="fas fa-code"></i> Software &amp; AI
                                </a>
                                <a href="all_internship.php" class="stage-chip-link">
                                    <i class="fas fa-microchip"></i> Core Branches
                                </a>
                                <a href="upcoming_events.php" class="stage-chip-link">
                                    <i class="far fa-calendar-check"></i> Event Dates
                                </a>
                            </div>

                            <div class="stage-footer-badge">
                                <span><i class="fas fa-award"></i> Verified Industry Certificate</span>
                                <strong style="color:#38bdf8;">Click Cards Above</strong>
                            </div>
                        </div>
                    </div>
                    <div class="hero-panel">
                        <div class="hero-orb"></div>
                        <div class="hero-grid-bg"></div>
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
                                <i class="far fa-calendar-alt"></i> Upcoming Dates
                            </a>
                        </div>
                        <div class="hero-mini-stats">
                            <div class="hero-stat"><strong>25,000+</strong><span>Students Trained</span></div>
                            <div class="hero-stat"><strong>20,500+</strong><span>Certificates Issued</span></div>
                            <div class="hero-stat"><strong>580+</strong><span>Events</span></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2: Tuitions -->
            <div class="carousel-item">
                <div class="hero-split">
                    <div class="hero-media">
                        <div class="hero-stage-grid"></div>
                        <div class="stage-ring"></div>
                        <div class="stage-card">
                            <div class="stage-topbar">
                                <div class="stage-dots"><span></span><span></span><span></span></div>
                                <span class="stage-title-bar">SMART TUITION STUDIO</span>
                                <div class="wave-row" aria-hidden="true"><span></span><span></span><span></span><span></span></div>
                            </div>

                            <div class="stage-modules">
                                <div class="stage-module-item">
                                    <span><i class="fas fa-video"></i> Live Interactive Classes</span>
                                    <span class="stage-module-tag">ACTIVE</span>
                                </div>
                                <div class="stage-module-item">
                                    <span><i class="fas fa-play-circle"></i> Recorded HD Revision</span>
                                    <span class="stage-module-tag">24/7 ACCESS</span>
                                </div>
                                <div class="stage-module-item">
                                    <span><i class="fas fa-user-check"></i> 1-on-1 Doubt Clearing</span>
                                    <span class="stage-module-tag">MENTORS</span>
                                </div>
                            </div>

                            <div class="stage-chips">
                                <a href="all_tut.php" class="stage-chip-link">
                                    <i class="fas fa-graduation-cap"></i> Join Tuition
                                </a>
                                <a href="all_work.php" class="stage-chip-link">
                                    <i class="fas fa-tools"></i> Workshops
                                </a>
                                <a href="upcoming_events.php" class="stage-chip-link">
                                    <i class="far fa-clock"></i> Schedules
                                </a>
                            </div>

                            <div class="stage-footer-badge">
                                <span><i class="fas fa-star"></i> 400+ Tuition Programs</span>
                                <strong style="color:#38bdf8;">95% Feedback</strong>
                            </div>
                        </div>
                    </div>
                    <div class="hero-panel">
                        <div class="hero-orb"></div>
                        <div class="hero-grid-bg"></div>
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
                        <div class="hero-mini-stats">
                            <div class="hero-stat"><strong>400+</strong><span>Tuition Programs</span></div>
                            <div class="hero-stat"><strong>95%</strong><span>Positive Feedback</span></div>
                            <div class="hero-stat"><strong>Live + Rec</strong><span>Flexible Access</span></div>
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

    <!-- Interactive Quick-Explore Bar -->
    <div class="quick-explore-bar">
        <div class="container quick-explore-inner">
            <span class="quick-explore-label"><i class="fas fa-bolt me-1"></i> Quick Jump:</span>
            <a href="all_internship.php" class="quick-chip"><i class="fas fa-laptop-code"></i> Internships</a>
            <a href="all_work.php" class="quick-chip"><i class="fas fa-tools"></i> Workshops &amp; Events</a>
            <a href="all_tut.php" class="quick-chip"><i class="fas fa-chalkboard-teacher"></i> Live Tuitions</a>
            <a href="upcoming_events.php" class="quick-chip"><i class="far fa-calendar-alt"></i> Upcoming Event Dates</a>
            <a href="master.php" class="quick-chip"><i class="fas fa-award"></i> Master Course</a>
            <a href="https://forms.gle/viQvrCTnkdgmyTb48" class="quick-chip"><i class="fas fa-user-tie"></i> Campus Ambassador</a>
        </div>
    </div>

    <!-- Brand Identity Section -->
    <section class="about-band">
        <div class="container reveal">
            <div class="about-logo-badge">
                <img src="img/rtx-white.png?v=2" alt="Retechnox Logo">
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
            <div class="section-header reveal">
                <span class="section-eyebrow">Open Batches &amp; Slots</span>
                <h2 class="section-heading text-white">Latest Internships</h2>
                <p class="section-sub">Browse active internship tracks and reserve your seat before batches fill up.</p>
            </div>

            <?php
            try {
                $stmt = $pdo->query("SELECT * FROM internships ORDER BY FIELD(status, 'open', 'closed'), created_at DESC");
                $internshipsList = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (count($internshipsList) > 0) {
                    echo '</div>'; // Close container for full-width edge-to-edge scrolling
                    echo '<div class="scroll-container">';
                    echo '<div class="scroll-content" id="internshipsTrack">';
                    foreach ($internshipsList as $row) {
                        renderInternshipCard($row);
                    }
                    if (count($internshipsList) >= 2) {
                        foreach ($internshipsList as $row) {
                            renderInternshipCard($row);
                        }
                    }
                    echo '</div>';
                    echo '</div>';
                    echo '<div class="container">';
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
            <div class="section-header reveal">
                <span class="section-eyebrow">What We Offer</span>
                <h2 class="section-heading">Explore Our Programs</h2>
                <p class="section-sub">
                    Structured learning paths, practical bootcamps, and live event schedules built for students and aspiring engineers.
                </p>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-12 col-md-6 col-lg-4 reveal">
                    <a href="all_internship.php" class="program-card-link">
                        <div class="program-card">
                            <div class="program-thumb">
                                <span class="program-tag">Most Popular</span>
                                <img src="img/3.jpg" alt="Internships" loading="lazy" decoding="async">
                            </div>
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

                <div class="col-12 col-md-6 col-lg-4 reveal reveal-delay-1">
                    <a href="all_work.php" class="program-card-link">
                        <div class="program-card">
                            <div class="program-thumb">
                                <span class="program-tag">Hands-On</span>
                                <img src="img/my.jpg" alt="Workshops and Events" loading="lazy" decoding="async">
                            </div>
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

                <div class="col-12 col-md-6 col-lg-4 reveal reveal-delay-2">
                    <a href="all_tut.php" class="program-card-link">
                        <div class="program-card">
                            <div class="program-thumb">
                                <span class="program-tag">Live + Recorded</span>
                                <img src="img/2.jpg" alt="Tuition" loading="lazy" decoding="async">
                            </div>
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

                <div class="col-12 col-md-6 col-lg-4 reveal">
                    <a href="master.php" class="program-card-link">
                        <div class="program-card">
                            <div class="program-thumb">
                                <span class="program-tag">1–3 Months</span>
                                <img src="img/101.jpg" alt="Master Course" loading="lazy" decoding="async">
                            </div>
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

                <div class="col-12 col-md-6 col-lg-4 reveal reveal-delay-1">
                    <a href="upcoming_events.php" class="program-card-link">
                        <div class="program-card">
                            <div class="program-thumb">
                                <span class="program-tag">Live Countdown</span>
                                <img src="img/card_events.jpg" alt="Upcoming Event Dates" loading="lazy" decoding="async">
                            </div>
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

                <div class="col-12 col-md-6 col-lg-4 reveal reveal-delay-2">
                    <a href="https://forms.gle/viQvrCTnkdgmyTb48" class="program-card-link">
                        <div class="program-card">
                            <div class="program-thumb">
                                <span class="program-tag">Earn ₹10,000</span>
                                <img src="img/card_ambassador.jpg" alt="Campus Ambassador" loading="lazy" decoding="async">
                            </div>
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
            <div class="section-header reveal">
                <span class="section-eyebrow text-info">Our Impact</span>
                <h2 class="section-heading text-white">Trusted By Thousands of Learners</h2>
            </div>

            <div class="metrics-grid metrics-section reveal">
                <div class="metric-card">
                    <div class="count" data-count="25000" data-display="25,000">0</div>
                    <div class="metric-label">STUDENTS TRAINED</div>
                </div>
                <div class="metric-card">
                    <div class="count" data-count="20500" data-display="20,500">0</div>
                    <div class="metric-label">CERTIFICATES ISSUED</div>
                </div>
                <div class="metric-card">
                    <div class="count" data-count="580" data-display="580">0</div>
                    <div class="metric-label">EVENTS</div>
                </div>
                <div class="metric-card">
                    <div class="count" data-count="400" data-display="400">0</div>
                    <div class="metric-label">TUITIONS</div>
                </div>
            </div>
        </div>

        <div class="gallery-container" id="studentGallery">
            <div class="image-track" id="imageTrack">
                <?php
                $galleryPhotos = [];
                try {
                    $galleryTableExists = $pdo->query("SHOW TABLES LIKE 'gallery_photos'")->fetchColumn();
                    $pdo->exec("
                        CREATE TABLE IF NOT EXISTS gallery_photos (
                            id INT AUTO_INCREMENT PRIMARY KEY,
                            caption VARCHAR(255) DEFAULT NULL,
                            image_path VARCHAR(255) DEFAULT NULL,
                            image_data MEDIUMTEXT DEFAULT NULL,
                            is_active TINYINT(1) NOT NULL DEFAULT 1,
                            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
                    ");

                    if (!$galleryTableExists) {
                        $seedStmt = $pdo->prepare("INSERT INTO gallery_photos (caption, image_path, is_active) VALUES (?, ?, 1)");
                        for ($i = 1; $i <= 12; $i++) {
                            $seedStmt->execute(["Retechnox Student Event $i", "img/f{$i}.jpg"]);
                        }
                    }

                    $gStmt = $pdo->query("SELECT id, caption, image_path, image_data FROM gallery_photos WHERE is_active = 1 ORDER BY id DESC");
                    $galleryPhotos = $gStmt->fetchAll(PDO::FETCH_ASSOC);
                } catch (PDOException $e) {
                    $galleryPhotos = [];
                }

                if (!empty($galleryPhotos)) {
                    foreach ($galleryPhotos as $gPhoto) {
                        $src = null;
                        if (!empty($gPhoto['image_path']) && is_file(__DIR__ . '/' . $gPhoto['image_path'])) {
                            $src = $gPhoto['image_path'];
                        } elseif (!empty($gPhoto['image_data'])) {
                            $src = $gPhoto['image_data'];
                        }
                        if ($src !== null) {
                            echo '<img src="' . htmlspecialchars($src) . '" alt="' . htmlspecialchars($gPhoto['caption'] ?: 'Retechnox Student Photo') . '" loading="lazy" decoding="async">';
                        }
                    }
                } else {
                    for ($i = 1; $i <= 12; $i++) {
                        echo '<img src="img/f' . $i . '.jpg" alt="Retechnox Event ' . $i . '" loading="lazy" decoding="async">';
                    }
                }
                ?>
            </div>
        </div>
    </section>

    <!-- Why Choose Retechnox (8 Feature Cards) -->
    <section class="features-section">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-eyebrow">Why Retechnox</span>
                <h2 class="section-heading">Built For Practical Learning</h2>
                <p class="section-sub">Everything designed to give you real-world confidence, mentorship, and career momentum.</p>
            </div>

            <div class="features-grid reveal">
                <div class="feature-card">
                    <div class="feature-icon-bg"><img src="img/timer.png" alt="Flexible Timings" loading="lazy" decoding="async"></div>
                    <h3>Flexible Timings</h3>
                    <p>Learn comfortably with sessions scheduled around your college and project hours.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon-bg"><img src="img/user.png" alt="Full Hands-On Training" loading="lazy" decoding="async"></div>
                    <h3>Full Hands-On Training</h3>
                    <p>Learn from anywhere with guided practical implementation and live demos.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon-bg"><img src="img/classes.png" alt="Students Trained" loading="lazy" decoding="async"></div>
                    <h3>25,000+ Students Trained</h3>
                    <p>Backed by 95% positive student feedback across workshops and internships.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon-bg"><img src="img/money.png" alt="Affordable Fees" loading="lazy" decoding="async"></div>
                    <h3>Affordable Fees</h3>
                    <p>Accessible, student-friendly pricing without compromising training quality.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon-bg"><img src="img/user.png" alt="Corporate Expert Trainer" loading="lazy" decoding="async"></div>
                    <h3>Corporate Expert Trainers</h3>
                    <p>Certified industry trainers guiding you through real-time engineering projects.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon-bg"><img src="img/classes.png" alt="Updated Syllabus" loading="lazy" decoding="async"></div>
                    <h3>Updated Syllabus</h3>
                    <p>Modern curriculum crafted by industry experts aligned with current tech stacks.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon-bg"><img src="img/degree.png" alt="Earn Certificates" loading="lazy" decoding="async"></div>
                    <h3>Earn Certificates</h3>
                    <p>Verified certificates valuable for campus placements and building your CV.</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon-bg"><img src="img/timer.png" alt="Upcoming Event Dates" loading="lazy" decoding="async"></div>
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

    <!-- Modern Pre-Footer CTA + 4-Column Footer -->
    <div class="rtx-footer-wrap">
        <div class="container">
            <div class="pre-footer-cta reveal">
                <div>
                    <h3>Ready to Build Your <span>Tech Career</span>?</h3>
                    <p>Join upcoming workshops, internships, or personalized tuitions with Retechnox mentors.</p>
                </div>
                <div class="pre-footer-btns">
                    <a href="upcoming_events.php" class="btn-rtx-primary">
                        <i class="far fa-calendar-check"></i> Upcoming Event Dates
                    </a>
                    <a href="https://wa.me/+916238795437" class="btn-rtx-outline">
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
                            <li><a href="all_internship.php"><i class="fas fa-chevron-right"></i> Internships</a></li>
                            <li><a href="all_tut.php"><i class="fas fa-chevron-right"></i> Tuitions</a></li>
                            <li><a href="all_work.php"><i class="fas fa-chevron-right"></i> Workshops &amp; Events</a></li>
                            <li><a href="master.php"><i class="fas fa-chevron-right"></i> Master Course</a></li>
                            <li><a href="upcoming_events.php"><i class="fas fa-chevron-right"></i> Upcoming Event Dates</a></li>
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
                Copyright 2024 Retechnox Technologies LLP all rights reserved &bull;
                <a href="https://www.instagram.com/crem.create/">crem.create</a>
            </div>
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" defer></script>
    <script>
        function openNav() {
            document.getElementById("myNav").style.height = "100%";
        }

        function closeNav() {
            document.getElementById("myNav").style.height = "0%";
        }

        function sendFooterInquiry(e) {
            e.preventDefault();
            const val = document.getElementById('footerInquiryInput').value.trim();
            if (!val) return;
            const msg = 'Hi Retechnox, I would like details about: ' + val;
            window.open('https://wa.me/+916238795437?text=' + encodeURIComponent(msg), '_blank');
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

        document.addEventListener('DOMContentLoaded', function () {
            // Sticky navbar scroll polish
            const mainNavbar = document.getElementById('mainNavbar');
            window.addEventListener('scroll', function () {
                if (window.scrollY > 24) {
                    mainNavbar.classList.add('scrolled');
                } else {
                    mainNavbar.classList.remove('scrolled');
                }
            }, { passive: true });

            // Scroll reveal observer
            const revealEls = document.querySelectorAll('.reveal');
            if ('IntersectionObserver' in window) {
                const revealObs = new IntersectionObserver((entries, obs) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('is-visible');
                            obs.unobserve(entry.target);
                        }
                    });
                }, { threshold: 0.12 });
                revealEls.forEach(el => revealObs.observe(el));
            } else {
                revealEls.forEach(el => el.classList.add('is-visible'));
            }

            // WhatsApp Chat Widget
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

            // Seamless photo gallery clone & proportional scroll duration
            const imageTrack = document.getElementById('imageTrack');
            if (imageTrack && imageTrack.children.length > 0) {
                const images = Array.from(imageTrack.children);
                images.forEach(image => {
                    imageTrack.appendChild(image.cloneNode(true));
                });
                imageTrack.style.animationDuration = Math.max(18, images.length * 2.5) + 's';
            }

            // Animated counters on scroll
            function animateCounters() {
                const counters = document.querySelectorAll('.count');
                counters.forEach(counter => {
                    const target = +counter.getAttribute('data-count');
                    const finalDisplay = counter.getAttribute('data-display') || target.toLocaleString();
                    const increment = Math.ceil(target / 90);
                    let current = 0;

                    const updateCounter = () => {
                        if (current < target) {
                            current += increment;
                            const val = current > target ? target : current;
                            counter.textContent = val.toLocaleString();
                            setTimeout(updateCounter, 14);
                        } else {
                            counter.textContent = finalDisplay;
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
