<?php
require_once __DIR__ . '/includes/data_cache.php';
require_once __DIR__ . '/includes/seo_head.php';
require_once __DIR__ . '/includes/kerala_districts.php';
$pdo = null;
function getHomePdo(): PDO
{
    global $pdo;
    if (!$pdo instanceof PDO) {
        $pdo = include __DIR__ . '/db.php';
    }
    return $pdo;
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
<?php include __DIR__ . '/includes/google_tag.php'; ?>
    <meta charset="UTF-8">
<?php
    rtxRenderSeoHead([
        'title' => 'Retechnox Technologies LLP | KTU Internships, Courses, Workshops & Activity Points',
        'description' => 'ISO Certified, IAF Accredited & Govt. MSME Registered company in Kerala offering KTU internships, May–June summer & winter batches, valuable certifications for KTU activity points, 18+ tech courses, workshops & live tuitions.',
        'keywords' => 'Retechnox, Retechnox Technologies LLP, internship, KTU internship, courses, KTU, activity points, KTU activity points, leading course providers, May June internships, valuable certification, ISO certified company, MSME registered, Ernakulam internship, Kerala tech courses, workshops, KTU tuitions',
        'canonical' => 'https://retechnox.in/',
        'ogImage' => 'https://retechnox.in/img/hero_clear_internships.jpg',
        'includeWebsite' => true,
        'includeFaqs' => true,
        'breadcrumbs' => [
            ['name' => 'Home', 'url' => 'https://retechnox.in/'],
        ],
        'extraGraph' => [
            [
                '@type' => 'ItemList',
                'name' => 'Retechnox Career & KTU Programs',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Online & Offline KTU Internships (18+ Tech Domains)', 'url' => 'https://retechnox.in/all_internship.php'],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Upcoming Batch Dates, May–June & Winter Schedules', 'url' => 'https://retechnox.in/event-dec2026'],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => '1–5 Day Hands-On Workshops & Activity Point Events', 'url' => 'https://retechnox.in/all_work.php'],
                    ['@type' => 'ListItem', 'position' => 4, 'name' => 'KTU Live & Recorded Tuitions', 'url' => 'https://retechnox.in/all_tut.php'],
                    ['@type' => 'ListItem', 'position' => 5, 'name' => '1–3 Month Master Courses & Placement Training', 'url' => 'https://retechnox.in/master.php'],
                ],
            ],
        ],
    ]);
?>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" id="rtxColorScheme" content="<?php echo stripos($_SERVER['HTTP_USER_AGENT'] ?? '', 'SamsungBrowser') !== false ? 'light dark' : 'only light'; ?>">
    <meta name="supported-color-schemes" content="<?php echo stripos($_SERVER['HTTP_USER_AGENT'] ?? '', 'SamsungBrowser') !== false ? 'light dark' : 'only light'; ?>">
    <meta name="darkreader-lock">
    <meta name="theme-color" content="#ffffff">
    <script>if(/SamsungBrowser/i.test(navigator.userAgent)){document.documentElement.classList.add('rtx-samsung-browser');}</script>
    <link rel="icon" type="image/x-icon" href="favicon.ico">

    <!-- Preconnect for faster CDN & font loading -->
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="image" href="img/hero_clear_internships.jpg" fetchpriority="high">

    <!-- Bootstrap 5.3 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" media="print" onload="this.media='all'">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    </noscript>

    <style>
        :root {
            color-scheme: only light;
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
            color-scheme: only light;
            background-color: #ffffff;
            forced-color-adjust: none;
        }

        html.rtx-samsung-browser {
            color-scheme: light dark;
        }

        @media (prefers-color-scheme: dark) {
            :root, html:not(.rtx-samsung-browser), body {
                color-scheme: only light;
            }
            html, body {
                background-color: #ffffff !important;
                color: #050a14 !important;
            }
            .rtx-navbar {
                background-color: #ffffff !important;
            }
            .rtx-brand-name, .rtx-nav-links a, .nav-toggle, .nav-social-btn {
                color: #0c1d33 !important;
            }
            .hero-carousel {
                background: linear-gradient(135deg, #ffffff 0%, #f0f9ff 56%, #e0f2fe 100%) !important;
            }
            .hero-title {
                color: #050a14 !important;
            }
            .hero-desc {
                color: #334155 !important;
            }
            .hero-badge {
                color: #0c1d33 !important;
            }
            .programs-section {
                background-color: #eef7ff !important;
                background-image:
                    radial-gradient(circle at 8% 12%, rgba(56, 189, 248, 0.24) 0%, transparent 40%),
                    radial-gradient(circle at 92% 86%, rgba(14, 165, 233, 0.2) 0%, transparent 42%),
                    linear-gradient(rgba(14, 165, 233, 0.06) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(14, 165, 233, 0.06) 1px, transparent 1px),
                    linear-gradient(180deg, #f8fcff 0%, #eaf5ff 52%, #f4faff 100%) !important;
                color: #050a14 !important;
            }
            .program-card, .connect-toggle-box {
                background-color: #ffffff !important;
            }
            .features-section {
                background-color: #f4faff !important;
                background-image:
                    radial-gradient(circle at 88% 14%, rgba(56, 189, 248, 0.2) 0%, transparent 38%),
                    radial-gradient(circle at 12% 84%, rgba(14, 165, 233, 0.16) 0%, transparent 40%),
                    linear-gradient(rgba(14, 165, 233, 0.05) 1px, transparent 1px),
                    linear-gradient(90deg, rgba(14, 165, 233, 0.05) 1px, transparent 1px),
                    linear-gradient(180deg, #ffffff 0%, #edf6ff 55%, #f8fcff 100%) !important;
            }
            .feature-card {
                background-color: #f8fafc !important;
            }
            .partner-section {
                background: linear-gradient(180deg, #e0f2fe 0%, #eef7ff 50%, #e0f2fe 100%) !important;
            }
            .partner-panel, .partner-logo-tile {
                background-color: #ffffff !important;
            }
            .home-connect-section {
                background: linear-gradient(180deg, #ffffff 0%, #f0f9ff 100%) !important;
            }
            .programs-section .section-heading,
            .features-section .section-heading,
            .feature-card h3,
            .partner-section h3,
            .partner-panel-title,
            .partner-logo-name {
                color: #0c1d33 !important;
            }
            .programs-section .section-sub,
            .features-section .section-sub,
            .feature-card p {
                color: #475569 !important;
            }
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
            background: linear-gradient(135deg, #ffffff 0%, #f0f9ff 56%, #e0f2fe 100%);
            position: relative;
            overflow: hidden;
            border-bottom: 1px solid rgba(14, 165, 233, 0.2);
        }

        .hero-carousel::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: linear-gradient(rgba(14, 165, 233, 0.06) 1px, transparent 1px),
                              linear-gradient(90deg, rgba(14, 165, 233, 0.06) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
            z-index: 0;
        }

        .hero-carousel .carousel-inner,
        .hero-carousel .carousel-item {
            position: relative;
            z-index: 1;
        }

        .hero-carousel .carousel-item {
            min-height: 560px;
            height: calc(100vh - 108px);
            max-height: 700px;
        }

        .hero-split {
            display: flex;
            align-items: center;
            height: 100%;
            width: 100%;
            max-width: 1380px;
            margin: 0 auto;
            padding: 0 56px;
            gap: 24px;
        }

        .hero-media {
            width: 48%;
            height: 100%;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            background: transparent;
            perspective: 1200px;
        }

        .hero-visual-stage {
            position: relative;
            width: 100%;
            max-width: 520px;
            height: 460px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Soft airy sky-blue organic blob behind crisp 3D art (no black box) */
        .hero-aura-blob {
            position: absolute;
            width: 390px;
            height: 365px;
            background: radial-gradient(circle at 46% 44%, rgba(186, 230, 253, 0.72) 0%, rgba(224, 242, 254, 0.78) 54%, rgba(255, 255, 255, 0) 80%);
            border-radius: 58% 42% 63% 37% / 44% 56% 44% 56%;
            animation: heroBlobMorph 9s ease-in-out infinite alternate;
            pointer-events: none;
            z-index: 1;
        }

        @keyframes heroBlobMorph {
            0% {
                border-radius: 58% 42% 63% 37% / 44% 56% 44% 56%;
                transform: scale(0.96) rotate(0deg);
            }
            100% {
                border-radius: 42% 58% 39% 61% / 57% 43% 57% 43%;
                transform: scale(1.06) rotate(12deg);
            }
        }

        /* Rotating concentric sky-blue orbit rings */
        .hero-orbit-ring {
            position: absolute;
            width: 375px;
            height: 375px;
            border-radius: 50%;
            border: 1.5px dashed rgba(14, 165, 233, 0.28);
            animation: heroOrbitSpin 26s linear infinite;
            pointer-events: none;
            z-index: 1;
        }

        .hero-orbit-ring::before {
            content: '';
            position: absolute;
            top: -5px;
            left: 50%;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: var(--rtx-sky);
            box-shadow: 0 0 12px rgba(14, 165, 233, 0.75);
        }

        .hero-orbit-ring--outer {
            width: 448px;
            height: 448px;
            border: 1px solid rgba(12, 29, 51, 0.12);
            animation: heroOrbitSpinReverse 34s linear infinite;
        }

        .hero-orbit-ring--outer::before {
            background: var(--rtx-dark-blue);
            width: 7px;
            height: 7px;
            top: auto;
            bottom: -4px;
            box-shadow: 0 0 10px rgba(12, 29, 51, 0.45);
        }

        @keyframes heroOrbitSpin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        @keyframes heroOrbitSpinReverse {
            from { transform: rotate(360deg); }
            to { transform: rotate(0deg); }
        }

        .hero-media img.hero-3d-img {
            position: relative;
            z-index: 2;
            width: 90%;
            max-width: 430px;
            height: auto;
            max-height: 420px;
            object-fit: contain;
            display: block;
            mix-blend-mode: multiply;
            filter: contrast(1.04) saturate(1.08);
            transform-origin: center center;
            animation: hero3DFloat 6.5s ease-in-out infinite alternate;
        }

        @keyframes hero3DFloat {
            0% {
                transform: translateY(4px) rotateY(-2.5deg) scale(0.99);
            }
            100% {
                transform: translateY(-11px) rotateY(2.5deg) scale(1.03);
            }
        }

        /* Floating animated UI cards & icon orbs around crisp 3D centerpiece */
        .hero-float-badge {
            position: absolute;
            z-index: 3;
            display: inline-flex;
            align-items: center;
            gap: 9px;
            padding: 10px 16px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(14, 165, 233, 0.35);
            color: var(--rtx-dark-blue);
            font-size: 0.78rem;
            font-weight: 700;
            box-shadow: 0 14px 30px rgba(12, 29, 51, 0.12), 0 0 0 1px rgba(255, 255, 255, 0.8);
            white-space: nowrap;
            transition: transform 0.25s ease, border-color 0.25s ease;
        }

        .hero-float-badge i {
            color: var(--rtx-sky);
            font-size: 0.92rem;
        }

        .hero-pulse-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #10b981;
            box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.65);
            animation: livePulseDot 1.8s ease-out infinite;
        }

        @keyframes livePulseDot {
            0% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.65); }
            70% { box-shadow: 0 0 0 8px rgba(16, 185, 129, 0); }
            100% { box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
        }

        .hero-float-badge:hover,
        .hero-float-orb:hover {
            border-color: var(--rtx-sky);
            box-shadow: 0 16px 34px rgba(14, 165, 233, 0.24);
        }

        .hero-float-badge.badge-tl {
            top: 38px;
            left: 8px;
            animation: floatBadgeA 4.8s ease-in-out infinite alternate;
        }

        .hero-float-badge.badge-br {
            bottom: 36px;
            right: 4px;
            background: var(--rtx-dark-blue);
            color: var(--rtx-white);
            border-color: rgba(56, 189, 248, 0.45);
            animation: floatBadgeB 5.4s ease-in-out infinite alternate;
        }

        .hero-float-badge.badge-br i {
            color: var(--rtx-light-blue);
        }

        .hero-float-orb {
            position: absolute;
            z-index: 3;
            width: 48px;
            height: 48px;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, var(--rtx-sky), var(--rtx-light-blue));
            color: var(--rtx-white);
            font-size: 1.15rem;
            border: 2px solid var(--rtx-white);
            box-shadow: 0 14px 26px rgba(14, 165, 233, 0.3);
            transition: transform 0.25s ease;
        }

        .hero-float-orb.orb-tr {
            top: 50px;
            right: 22px;
            animation: floatBadgeB 4.4s ease-in-out infinite alternate;
        }

        .hero-float-orb.orb-bl {
            bottom: 58px;
            left: 20px;
            background: linear-gradient(135deg, var(--rtx-dark-blue), var(--rtx-navy));
            color: var(--rtx-light-blue);
            border: 2px solid var(--rtx-white);
            box-shadow: 0 14px 26px rgba(12, 29, 51, 0.24);
            animation: floatBadgeA 5.1s ease-in-out infinite alternate;
        }

        .hero-float-orb.orb-top {
            top: 10px;
            left: 55%;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--rtx-white);
            color: var(--rtx-dark-blue);
            border: 2px solid var(--rtx-light-blue);
            box-shadow: 0 12px 24px rgba(12, 29, 51, 0.14);
            animation: floatBadgeC 4.9s ease-in-out infinite alternate;
        }

        .hero-float-orb.orb-mr {
            top: 50%;
            right: -6px;
            width: 46px;
            height: 46px;
            border-radius: 50%;
            background: var(--rtx-ice);
            color: var(--rtx-dark-blue);
            border: 2px solid var(--rtx-white);
            box-shadow: 0 10px 24px rgba(14, 165, 233, 0.24);
            animation: floatBadgeA 5.6s ease-in-out infinite alternate;
        }

        .hero-float-orb.orb-ml {
            top: 46%;
            left: -4px;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--rtx-dark-blue);
            color: var(--rtx-light-blue);
            border: 2px solid var(--rtx-white);
            box-shadow: 0 12px 24px rgba(12, 29, 51, 0.22);
            animation: floatBadgeC 4.2s ease-in-out infinite alternate-reverse;
        }

        @keyframes floatBadgeA {
            0% { transform: translateY(0px); }
            100% { transform: translateY(-11px); }
        }

        @keyframes floatBadgeB {
            0% { transform: translateY(-6px); }
            100% { transform: translateY(9px); }
        }

        @keyframes floatBadgeC {
            0% { transform: translate(0px, 4px) scale(0.97); }
            100% { transform: translate(6px, -9px) scale(1.05); }
        }

        .hero-spark {
            position: absolute;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--rtx-sky);
            box-shadow: 0 0 10px rgba(14, 165, 233, 0.55);
            pointer-events: none;
            z-index: 2;
            animation: sparkPulse 3s ease-in-out infinite alternate;
        }

        .hero-spark.s1 { top: 24%; left: 16%; animation-delay: 0s; }
        .hero-spark.s2 { top: 18%; right: 20%; background: var(--rtx-dark-blue); animation-delay: 0.9s; }
        .hero-spark.s3 { bottom: 22%; right: 24%; animation-delay: 1.5s; }
        .hero-spark.s4 { bottom: 30%; left: 14%; width: 5px; height: 5px; background: var(--rtx-dark-blue); animation-delay: 2.1s; }

        @keyframes sparkPulse {
            0% { opacity: 0.25; transform: scale(0.8); }
            100% { opacity: 0.95; transform: scale(1.35); }
        }

        .hero-carousel .carousel-control-prev,
        .hero-carousel .carousel-control-next {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: rgba(12, 29, 51, 0.85);
            border: 1px solid rgba(56, 189, 248, 0.55);
            top: 50%;
            transform: translateY(-50%);
            margin: 0 14px;
            opacity: 0.9;
            z-index: 5;
            transition: background 0.25s ease, transform 0.25s ease;
        }

        .hero-carousel .carousel-control-prev:hover,
        .hero-carousel .carousel-control-next:hover {
            background: var(--rtx-sky);
            opacity: 1;
            transform: translateY(-50%) scale(1.08);
        }

        .hero-carousel .carousel-control-prev-icon,
        .hero-carousel .carousel-control-next-icon {
            width: 18px;
            height: 18px;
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
            width: 52%;
            position: relative;
            background: transparent;
            color: var(--rtx-black);
            padding: 40px 18px 46px 28px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
        }

        /* Animated soft sky-blue orb inside hero */
        .hero-orb {
            position: absolute;
            width: 360px;
            height: 360px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.2) 0%, rgba(56, 189, 248, 0) 70%);
            top: -90px;
            left: -80px;
            pointer-events: none;
            animation: floatOrb 7s ease-in-out infinite alternate;
        }

        @keyframes floatOrb {
            0% { transform: translate(0, 0) scale(1); }
            100% { transform: translate(-25px, 25px) scale(1.12); }
        }

        .hero-panel > :not(.hero-orb) {
            position: relative;
            z-index: 2;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--rtx-ice);
            border: 1px solid rgba(14, 165, 233, 0.38);
            color: var(--rtx-dark-blue);
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 6px 14px;
            border-radius: 999px;
            margin-bottom: 18px;
        }

        .hero-badge i {
            color: var(--rtx-sky);
        }

        .hero-title {
            font-size: clamp(2.2rem, 4.3vw, 3.7rem);
            font-weight: 800;
            line-height: 1.12;
            margin-bottom: 16px;
            color: var(--rtx-black);
        }

        .hero-title span {
            background: linear-gradient(90deg, var(--rtx-dark-blue), var(--rtx-sky), var(--rtx-light-blue), var(--rtx-dark-blue));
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
            color: #334155;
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
            background: var(--rtx-dark-blue);
            color: var(--rtx-white);
            font-weight: 700;
            font-size: 0.92rem;
            padding: 13px 28px;
            border-radius: 999px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid var(--rtx-dark-blue);
            box-shadow: 0 12px 26px rgba(12, 29, 51, 0.24);
            transition: transform 0.22s ease, background 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .btn-rtx-primary::after {
            content: '';
            position: absolute;
            top: 0;
            left: -75%;
            width: 50%;
            height: 100%;
            background: linear-gradient(120deg, transparent, rgba(255, 255, 255, 0.35), transparent);
            transform: skewX(-20deg);
            animation: btnShine 3.6s ease-in-out infinite;
        }

        @keyframes btnShine {
            0%, 60% { left: -75%; }
            100% { left: 130%; }
        }

        .btn-rtx-primary:hover {
            background: var(--rtx-sky);
            border-color: var(--rtx-sky);
            color: var(--rtx-white);
            box-shadow: 0 14px 28px rgba(14, 165, 233, 0.34);
            transform: translateY(-2px);
        }

        .btn-rtx-primary:active,
        .btn-rtx-outline:active,
        .program-card:active {
            transform: scale(0.97);
        }

        .btn-rtx-outline {
            background: var(--rtx-white);
            color: var(--rtx-dark-blue);
            font-weight: 600;
            font-size: 0.92rem;
            padding: 13px 26px;
            border-radius: 999px;
            text-decoration: none;
            border: 1.5px solid rgba(12, 29, 51, 0.24);
            box-shadow: 0 6px 16px rgba(12, 29, 51, 0.06);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: border-color 0.25s ease, color 0.25s ease, transform 0.25s ease;
        }

        .btn-rtx-outline:hover {
            border-color: var(--rtx-sky);
            color: var(--rtx-sky);
            transform: translateY(-2px);
        }

        .hero-mini-stats {
            display: flex;
            flex-wrap: wrap;
            gap: 24px;
            padding-top: 18px;
            border-top: 1px solid rgba(14, 165, 233, 0.25);
            width: 100%;
            max-width: 500px;
        }

        .hero-stat strong {
            display: block;
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--rtx-dark-blue);
        }

        .hero-stat span {
            font-size: 0.78rem;
            color: #475569;
        }

        .hero-carousel .carousel-indicators {
            margin-bottom: 18px;
        }

        .hero-carousel .carousel-indicators [data-bs-target] {
            width: 28px;
            height: 5px;
            border-radius: 999px;
            background-color: rgba(12, 29, 51, 0.25);
            border: none;
            margin: 0 5px;
            transition: all 0.3s ease;
        }

        .hero-carousel .carousel-indicators .active {
            width: 44px;
            background-color: var(--rtx-sky);
        }

        @media (max-width: 900px) {
            .hero-carousel .carousel-inner {
                overflow: hidden;
            }
            .hero-carousel .carousel-item {
                height: auto;
                min-height: 100%;
                max-height: none;
            }
            .hero-split {
                flex-direction: column-reverse;
                height: auto;
                padding: 16px 16px 54px;
                gap: 6px;
            }
            .hero-media {
                width: 100%;
                height: auto;
                padding: 6px 0 0;
            }
            .hero-visual-stage {
                height: 270px;
                max-width: 340px;
            }
            .hero-aura-blob {
                width: 240px;
                height: 220px;
            }
            .hero-orbit-ring {
                width: 230px;
                height: 230px;
            }
            .hero-orbit-ring--outer {
                width: 275px;
                height: 275px;
            }
            .hero-media img.hero-3d-img {
                width: 82%;
                max-height: 245px;
            }
            .hero-float-badge {
                padding: 6px 11px;
                font-size: 0.68rem;
                gap: 5px;
            }
            .hero-float-badge.badge-tl {
                top: 14px;
                left: 0;
            }
            .hero-float-badge.badge-br {
                bottom: 14px;
                right: 0;
            }
            .hero-float-orb {
                width: 36px;
                height: 36px;
                font-size: 0.9rem;
                border-radius: 12px;
            }
            .hero-float-orb.orb-tr {
                top: 18px;
                right: 10px;
            }
            .hero-float-orb.orb-bl {
                bottom: 24px;
                left: 8px;
            }
            .hero-float-orb.orb-top {
                top: 4px;
                left: 54%;
                width: 32px;
                height: 32px;
                font-size: 0.8rem;
            }
            .hero-float-orb.orb-mr {
                top: 48%;
                right: 4px;
                width: 32px;
                height: 32px;
                font-size: 0.8rem;
            }
            .hero-float-orb.orb-ml {
                top: 46%;
                left: 4px;
                width: 30px;
                height: 30px;
                font-size: 0.78rem;
            }
            .hero-panel {
                width: 100%;
                height: auto;
                justify-content: flex-start;
                padding: 8px 6px 0;
            }
            .hero-title {
                font-size: 1.95rem;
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
                top: 148px;
                transform: translateY(-50%);
                height: 36px;
                width: 36px;
                margin: 0 8px;
            }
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
            background-color: var(--rtx-dark-blue);
            background-image:
                radial-gradient(circle at 12% 24%, rgba(56, 189, 248, 0.2) 0%, transparent 34%),
                radial-gradient(circle at 88% 76%, rgba(255, 255, 255, 0.1) 0%, transparent 32%),
                radial-gradient(rgba(255, 255, 255, 0.14) 1px, transparent 1px),
                linear-gradient(125deg, transparent 48%, rgba(56, 189, 248, 0.08) 49%, rgba(56, 189, 248, 0.08) 50%, transparent 51%),
                linear-gradient(180deg, var(--rtx-dark-blue) 0%, var(--rtx-navy) 100%);
            background-size: 100% 100%, 100% 100%, 28px 28px, 140px 140px, 100% 100%;
            color: var(--rtx-white);
            padding: 82px 20px;
            text-align: center;
            border-top: 1px solid rgba(56, 189, 248, 0.28);
            border-bottom: 1px solid rgba(56, 189, 248, 0.28);
            position: relative;
            overflow: hidden;
        }

        .about-band::before,
        .about-band::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }

        .about-band::before {
            width: 420px;
            height: 420px;
            top: -170px;
            left: -130px;
            border: 1px solid rgba(255, 255, 255, 0.14);
            box-shadow: inset 0 0 60px rgba(56, 189, 248, 0.14);
        }

        .about-band::after {
            width: 420px;
            height: 420px;
            bottom: -170px;
            right: -130px;
            border: 1px solid rgba(56, 189, 248, 0.22);
            box-shadow: inset 0 0 60px rgba(255, 255, 255, 0.08);
        }

        .about-band .container {
            position: relative;
            z-index: 2;
        }

        /* Side Decorative Clusters (Desktop) */
        .about-side-decor {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 250px;
            height: 280px;
            pointer-events: none;
            z-index: 1;
        }

        .about-side-decor--left {
            left: max(18px, calc(50% - 690px));
        }

        .about-side-decor--right {
            right: max(18px, calc(50% - 690px));
        }

        .about-side-ring {
            position: absolute;
            width: 210px;
            height: 210px;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            border-radius: 50%;
            border: 1.5px dashed rgba(56, 189, 248, 0.35);
            animation: heroOrbitSpin 28s linear infinite;
        }

        .about-side-ring::before {
            content: '';
            position: absolute;
            top: -4px;
            left: 50%;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--rtx-white);
            box-shadow: 0 0 12px rgba(255, 255, 255, 0.85);
        }

        .about-side-ring--inner {
            width: 145px;
            height: 145px;
            border: 1px solid rgba(255, 255, 255, 0.16);
            animation: heroOrbitSpinReverse 22s linear infinite;
        }

        .about-side-ring--inner::before {
            background: var(--rtx-light-blue);
            box-shadow: 0 0 12px rgba(56, 189, 248, 0.85);
        }

        .about-side-card {
            position: absolute;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 11px 14px;
            border-radius: 14px;
            background: rgba(5, 10, 20, 0.65);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(56, 189, 248, 0.42);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.32);
            text-align: left;
            min-width: 195px;
        }

        .about-side-card--top {
            top: 22px;
            left: 8px;
            animation: floatBadge 4.4s ease-in-out infinite;
        }

        .about-side-card--bottom {
            bottom: 22px;
            right: 8px;
            animation: floatBadge 5.1s ease-in-out infinite reverse;
        }

        .about-side-decor--right .about-side-card--top {
            left: auto;
            right: 8px;
        }

        .about-side-decor--right .about-side-card--bottom {
            right: auto;
            left: 8px;
        }

        .about-side-icon {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: linear-gradient(135deg, rgba(56, 189, 248, 0.28), rgba(255, 255, 255, 0.12));
            border: 1px solid rgba(56, 189, 248, 0.45);
            color: var(--rtx-light-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.95rem;
            flex-shrink: 0;
        }

        .about-side-card strong {
            display: block;
            font-size: 0.84rem;
            font-weight: 700;
            color: var(--rtx-white);
            line-height: 1.2;
        }

        .about-side-card span {
            display: block;
            font-size: 0.7rem;
            color: var(--rtx-ice);
            opacity: 0.88;
        }

        .about-side-dots {
            position: absolute;
            width: 72px;
            height: 72px;
            background-image: radial-gradient(rgba(255, 255, 255, 0.34) 1.5px, transparent 1.5px);
            background-size: 12px 12px;
            opacity: 0.55;
        }

        .about-side-decor--left .about-side-dots {
            bottom: 18px;
            left: 16px;
        }

        .about-side-decor--right .about-side-dots {
            top: 18px;
            right: 16px;
        }

        @media (max-width: 1240px) {
            .about-side-decor {
                display: none;
            }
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
            max-width: 640px;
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

        .about-band-cta {
            margin-top: 28px;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .btn-about-band {
            position: relative;
            overflow: hidden;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 12px 28px;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--rtx-white) 0%, #e0f2fe 100%);
            color: var(--rtx-dark-blue);
            font-size: 0.94rem;
            font-weight: 700;
            text-decoration: none;
            border: 1.5px solid var(--rtx-light-blue);
            box-shadow: 0 12px 28px rgba(5, 10, 20, 0.36), 0 0 0 4px rgba(56, 189, 248, 0.14);
            transition: transform 0.22s ease, box-shadow 0.25s ease, background 0.25s ease, color 0.25s ease;
        }

        .btn-about-band i.fa-arrow-right {
            transition: transform 0.22s ease;
        }

        .btn-about-band:hover {
            background: var(--rtx-light-blue);
            color: var(--rtx-black);
            transform: translateY(-2px);
            box-shadow: 0 16px 34px rgba(56, 189, 248, 0.35), 0 0 0 4px rgba(255, 255, 255, 0.18);
        }

        .btn-about-band:hover i.fa-arrow-right {
            transform: translateX(4px);
        }

        .btn-about-reviews {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 22px;
            border-radius: 999px;
            background: rgba(5, 10, 20, 0.55);
            color: var(--rtx-white);
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            border: 1px solid rgba(255, 255, 255, 0.28);
            transition: transform 0.22s ease, border-color 0.22s ease, background 0.22s ease;
        }

        .btn-about-reviews i {
            color: #fbbf24;
        }

        .btn-about-reviews:hover {
            color: var(--rtx-light-blue);
            border-color: var(--rtx-light-blue);
            background: rgba(5, 10, 20, 0.85);
            transform: translateY(-2px);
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
            position: relative;
            overflow: hidden;
            background-color: var(--rtx-black);
            background-image:
                radial-gradient(circle at 14% 20%, rgba(56, 189, 248, 0.16) 0%, transparent 36%),
                radial-gradient(circle at 86% 78%, rgba(14, 165, 233, 0.15) 0%, transparent 38%),
                radial-gradient(rgba(255, 255, 255, 0.12) 1px, transparent 1px),
                linear-gradient(rgba(56, 189, 248, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(56, 189, 248, 0.05) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 28px 28px, 56px 56px, 56px 56px;
            color: var(--rtx-white);
            padding: 50px 0 46px;
        }

        .internships-showcase::before,
        .internships-showcase::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }

        .internships-showcase::before {
            width: 380px;
            height: 380px;
            top: -160px;
            left: -130px;
            border: 1px solid rgba(56, 189, 248, 0.22);
            box-shadow: inset 0 0 55px rgba(56, 189, 248, 0.1);
        }

        .internships-showcase::after {
            width: 360px;
            height: 360px;
            bottom: -150px;
            right: -120px;
            border: 1px solid rgba(255, 255, 255, 0.12);
            box-shadow: inset 0 0 50px rgba(14, 165, 233, 0.1);
        }

        .internships-showcase > .container,
        .internships-showcase > .marquee-shell {
            position: relative;
            z-index: 2;
        }

        .internships-showcase .section-heading span {
            color: var(--rtx-light-blue);
        }

        .internships-showcase .section-eyebrow {
            color: var(--rtx-light-blue);
        }

        .internships-showcase .section-sub {
            color: #cbd5e1;
            font-size: 0.9rem;
            line-height: 1.55;
            margin-bottom: 0;
        }

        .internships-header-row {
            display: grid;
            grid-template-columns: 270px minmax(0, 1fr) 270px;
            align-items: center;
            gap: 20px;
            margin-bottom: 22px;
        }

        .internships-header-row .section-header {
            margin: 0 auto;
            max-width: 560px;
        }

        .internships-highlight-box {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 15px;
            border-radius: 15px;
            background: linear-gradient(150deg, rgba(16, 39, 68, 0.88) 0%, rgba(5, 11, 22, 0.92) 100%);
            border: 1px solid rgba(56, 189, 248, 0.38);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.38);
            text-align: left;
        }

        .internships-hl-icon {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: rgba(56, 189, 248, 0.16);
            border: 1px solid rgba(56, 189, 248, 0.45);
            color: var(--rtx-light-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .internships-highlight-box strong {
            display: block;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--rtx-white);
            line-height: 1.2;
        }

        .internships-highlight-box span {
            display: block;
            font-size: 0.72rem;
            color: #bae6fd;
            margin-top: 2px;
            line-height: 1.35;
        }

        @media (max-width: 1120px) {
            .internships-header-row {
                grid-template-columns: repeat(2, 1fr);
                gap: 12px;
            }
            .internships-header-center {
                grid-column: 1 / -1;
                order: -1;
                margin-bottom: 4px;
            }
        }

        .marquee-shell,
        .marquee-stage {
            position: relative;
            width: 100%;
        }

        .scroll-container {
            position: relative;
            overflow-x: auto;
            overflow-y: hidden;
            width: 100%;
            padding: 14px 0;
            scrollbar-width: none;
            -ms-overflow-style: none;
            -webkit-overflow-scrolling: touch;
            cursor: grab;
            user-select: none;
        }

        .scroll-container::-webkit-scrollbar {
            display: none;
        }

        .scroll-container.is-dragging,
        .gallery-container.is-dragging {
            cursor: grabbing;
        }

        .scroll-content {
            display: flex;
            gap: 22px;
            width: max-content;
            padding: 0 22px;
        }

        .marquee-edge-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 6;
            width: 44px;
            height: 44px;
            border-radius: 50%;
            border: 1.5px solid rgba(56, 189, 248, 0.75);
            background: rgba(8, 18, 32, 0.88);
            color: var(--rtx-white);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            backdrop-filter: blur(8px);
            box-shadow: 0 8px 22px rgba(0, 0, 0, 0.45);
            transition: transform 0.2s ease, background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease;
        }

        .marquee-edge-btn.prev {
            left: 16px;
        }

        .marquee-edge-btn.next {
            right: 16px;
        }

        .marquee-edge-btn:hover {
            background: var(--rtx-light-blue);
            color: var(--rtx-black);
            border-color: var(--rtx-white);
            transform: translateY(-50%) scale(1.07);
        }

        .internship-slide-card {
            position: relative;
            overflow: hidden;
            width: 300px;
            flex: 0 0 auto;
            background: linear-gradient(155deg, #102744 0%, #091629 58%, #050b16 100%);
            border: 1.5px solid rgba(255, 255, 255, 0.85);
            border-radius: 16px;
            padding: 17px 18px 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.48), inset 0 1px 0 rgba(255, 255, 255, 0.12);
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .internship-slide-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--rtx-sky), var(--rtx-light-blue), rgba(255, 255, 255, 0.85));
            opacity: 0.9;
        }

        .internship-slide-card:hover {
            transform: translateY(-4px);
            border-color: var(--rtx-light-blue);
            box-shadow: 0 14px 32px rgba(56, 189, 248, 0.28);
        }

        .internship-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 10px;
        }

        .internship-card-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: linear-gradient(135deg, rgba(56, 189, 248, 0.22), rgba(14, 165, 233, 0.1));
            border: 1px solid rgba(56, 189, 248, 0.45);
            color: var(--rtx-light-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.92rem;
            flex-shrink: 0;
        }

        .internship-slide-card .card-title {
            color: var(--rtx-white);
            font-size: 1.02rem;
            font-weight: 700;
            margin-bottom: 6px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .internship-slide-card .card-text {
            color: #cbd5e1;
            font-size: 0.82rem;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin-bottom: 13px;
        }

        .status-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.2px;
            margin-bottom: 0;
        }

        .status-open {
            background: rgba(56, 189, 248, 0.18);
            color: var(--rtx-light-blue);
            border: 1px solid rgba(56, 189, 248, 0.5);
        }

        .status-closed {
            background: rgba(255, 255, 255, 0.08);
            color: #e2e8f0;
            border: 1px solid rgba(255, 255, 255, 0.24);
        }

        .status-live-red {
            background: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
            color: #ffffff;
            border: 1px solid rgba(254, 202, 202, 0.55);
            box-shadow: 0 3px 10px rgba(220, 38, 38, 0.42);
        }

        .live-dot-pulse {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #ffffff;
            display: inline-block;
            animation: pulseDot 1.5s infinite;
        }

        .card-live-meta {
            font-size: 0.74rem;
            font-weight: 600;
            color: #7dd3fc;
            margin-bottom: 6px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .btn-card-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 7px;
            width: 100%;
            text-align: center;
            padding: 8px 12px;
            border-radius: 10px;
            font-size: 0.82rem;
            font-weight: 700;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .btn-card-register {
            background: linear-gradient(135deg, var(--rtx-light-blue), #7dd3fc);
            color: var(--rtx-black);
        }

        .btn-card-register:hover {
            background: var(--rtx-white);
            color: var(--rtx-black);
        }

        .btn-card-book {
            background: rgba(56, 189, 248, 0.12);
            color: var(--rtx-light-blue);
            border: 1px solid rgba(56, 189, 248, 0.55);
        }

        .btn-card-book:hover {
            background: var(--rtx-light-blue);
            color: var(--rtx-black);
        }

        @media (max-width: 768px) {
            .marquee-edge-btn {
                width: 32px;
                height: 32px;
                font-size: 0.76rem;
            }
            .marquee-edge-btn.prev {
                left: 6px;
            }
            .marquee-edge-btn.next {
                right: 6px;
            }
            .internships-header-row {
                align-items: stretch;
                gap: 8px;
                margin-bottom: 10px;
            }
            .internships-showcase .section-eyebrow {
                font-size: 0.68rem;
                margin-bottom: 4px;
            }
            .internships-showcase .section-heading {
                font-size: 1.32rem;
                margin-bottom: 4px;
            }
            .internships-showcase .section-sub {
                font-size: 0.74rem;
                line-height: 1.42;
            }
            .internships-highlight-box {
                height: 100%;
                flex-direction: column;
                align-items: center;
                justify-content: center;
                text-align: center;
                padding: 9px 8px;
                border-radius: 11px;
                gap: 5px;
            }
            .internships-hl-icon {
                width: 26px;
                height: 26px;
                font-size: 0.74rem;
                border-radius: 8px;
            }
            .internships-highlight-box strong {
                font-size: 0.71rem;
                line-height: 1.2;
            }
            .internships-highlight-box span {
                font-size: 0.62rem;
                line-height: 1.28;
            }
            .scroll-content {
                gap: 10px;
                padding: 0 10px;
            }
            .internship-slide-card {
                width: 212px;
                padding: 12px;
                border-radius: 13px;
            }
            .internship-card-head {
                margin-bottom: 7px;
            }
            .internship-card-icon {
                width: 27px;
                height: 27px;
                font-size: 0.76rem;
                border-radius: 8px;
            }
            .status-pill {
                padding: 2px 7px;
                font-size: 0.62rem;
            }
            .internship-slide-card .card-title {
                font-size: 0.86rem;
                margin-bottom: 4px;
            }
            .internship-slide-card .card-text {
                font-size: 0.72rem;
                line-height: 1.38;
                -webkit-line-clamp: 2;
                margin-bottom: 9px;
            }
            .btn-card-action {
                padding: 6px 10px;
                font-size: 0.74rem;
                border-radius: 8px;
            }
            .internships-showcase .btn-rtx-outline {
                padding: 9px 18px;
                font-size: 0.78rem;
            }
        }

        /* ================= 6 SERVICES CARDS ================= */
        .programs-section {
            position: relative;
            overflow: hidden;
            background-color: #eef7ff;
            background-image:
                radial-gradient(circle at 8% 12%, rgba(56, 189, 248, 0.24) 0%, transparent 40%),
                radial-gradient(circle at 92% 86%, rgba(14, 165, 233, 0.2) 0%, transparent 42%),
                linear-gradient(rgba(14, 165, 233, 0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(14, 165, 233, 0.06) 1px, transparent 1px),
                linear-gradient(180deg, #f8fcff 0%, #eaf5ff 52%, #f4faff 100%);
            background-size: 100% 100%, 100% 100%, 38px 38px, 38px 38px, 100% 100%;
            color: var(--rtx-black);
            padding: 80px 0;
            border-top: 1px solid rgba(14, 165, 233, 0.16);
            border-bottom: 1px solid rgba(14, 165, 233, 0.16);
        }

        .programs-section::before,
        .programs-section::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }

        .programs-section::before {
            width: 360px;
            height: 360px;
            top: -130px;
            right: -110px;
            border: 2px dashed rgba(14, 165, 233, 0.22);
            background: radial-gradient(circle, rgba(186, 230, 253, 0.42) 0%, rgba(224, 242, 254, 0) 72%);
        }

        .programs-section::after {
            width: 320px;
            height: 320px;
            bottom: -120px;
            left: -100px;
            border: 1.5px solid rgba(56, 189, 248, 0.24);
            background: radial-gradient(circle, rgba(125, 211, 252, 0.32) 0%, rgba(224, 242, 254, 0) 72%);
        }

        .programs-section > .container {
            position: relative;
            z-index: 1;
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
            border: 1px solid rgba(14, 165, 233, 0.2);
            border-radius: 18px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: 0 12px 32px rgba(14, 165, 233, 0.1), 0 4px 12px rgba(12, 29, 51, 0.05);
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
            position: relative;
            overflow: hidden;
            background-color: var(--rtx-dark-blue);
            background-image:
                radial-gradient(circle at 10% 18%, rgba(56, 189, 248, 0.24) 0%, transparent 36%),
                radial-gradient(circle at 90% 34%, rgba(14, 165, 233, 0.2) 0%, transparent 38%),
                radial-gradient(rgba(255, 255, 255, 0.17) 1.15px, transparent 1.15px),
                linear-gradient(rgba(56, 189, 248, 0.1) 1px, transparent 1px),
                linear-gradient(90deg, rgba(56, 189, 248, 0.1) 1px, transparent 1px),
                linear-gradient(180deg, var(--rtx-dark-blue) 0%, var(--rtx-black) 100%);
            background-size: 100% 100%, 100% 100%, 26px 26px, 52px 52px, 52px 52px, 100% 100%;
            color: var(--rtx-white);
            padding: 76px 0 64px;
        }

        .metrics-gallery-section::before,
        .metrics-gallery-section::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }

        .metrics-gallery-section::before {
            width: 420px;
            height: 420px;
            top: -150px;
            right: -110px;
            border: 1.5px solid rgba(56, 189, 248, 0.34);
            box-shadow: inset 0 0 65px rgba(56, 189, 248, 0.16);
        }

        .metrics-gallery-section::after {
            width: 380px;
            height: 380px;
            bottom: 24px;
            left: -120px;
            border: 1.5px solid rgba(255, 255, 255, 0.22);
            box-shadow: inset 0 0 55px rgba(14, 165, 233, 0.15);
        }

        .metrics-gallery-section > .container,
        .metrics-gallery-section > .marquee-shell {
            position: relative;
            z-index: 2;
        }

        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            max-width: 1120px;
            margin: 0 auto 52px;
        }

        .metric-card {
            background: rgba(5, 10, 20, 0.72);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(56, 189, 248, 0.34);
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

        @media (max-width: 768px) {
            .metrics-gallery-section .section-header {
                margin-bottom: 22px;
            }
            .metrics-gallery-section .section-heading {
                font-size: 1.4rem;
            }
            .metrics-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
                margin-bottom: 26px;
            }
            .metric-card {
                padding: 15px 10px;
                border-radius: 13px;
            }
            .metric-card .count {
                font-size: 1.42rem;
            }
            .metric-card .metric-label {
                margin-top: 4px;
                font-size: 0.68rem;
                letter-spacing: 0.6px;
            }
        }

        .gallery-container {
            position: relative;
            overflow-x: auto;
            overflow-y: hidden;
            width: 100%;
            height: 210px;
            scrollbar-width: none;
            -ms-overflow-style: none;
            -webkit-overflow-scrolling: touch;
            cursor: grab;
            user-select: none;
            -webkit-mask-image: linear-gradient(to right, transparent, black 4%, black 96%, transparent);
            mask-image: linear-gradient(to right, transparent, black 4%, black 96%, transparent);
        }

        .gallery-container::-webkit-scrollbar {
            display: none;
        }

        .image-track {
            display: flex;
            align-items: center;
            height: 100%;
            width: max-content;
        }

        .image-track img {
            height: 195px;
            width: 280px;
            margin-right: 14px;
            object-fit: cover;
            border-radius: 14px;
            border: 2.5px solid #ffffff;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.45);
            -webkit-user-drag: none;
            user-select: none;
            flex-shrink: 0;
        }

        /* ================= WHY CHOOSE US 8-GRID ================= */
        .features-section {
            position: relative;
            overflow: hidden;
            background-color: #f4faff;
            background-image:
                radial-gradient(circle at 88% 14%, rgba(56, 189, 248, 0.2) 0%, transparent 38%),
                radial-gradient(circle at 12% 84%, rgba(14, 165, 233, 0.16) 0%, transparent 40%),
                linear-gradient(rgba(14, 165, 233, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(14, 165, 233, 0.05) 1px, transparent 1px),
                linear-gradient(180deg, #ffffff 0%, #edf6ff 55%, #f8fcff 100%);
            background-size: 100% 100%, 100% 100%, 38px 38px, 38px 38px, 100% 100%;
            padding: 80px 0;
        }

        .features-section::before,
        .features-section::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }

        .features-section::before {
            width: 300px;
            height: 300px;
            top: -110px;
            left: -90px;
            border: 1.5px dashed rgba(14, 165, 233, 0.2);
            background: radial-gradient(circle, rgba(186, 230, 253, 0.36) 0%, rgba(255, 255, 255, 0) 72%);
        }

        .features-section::after {
            width: 280px;
            height: 280px;
            bottom: -110px;
            right: -80px;
            border: 1.5px solid rgba(56, 189, 248, 0.22);
            background: radial-gradient(circle, rgba(186, 230, 253, 0.32) 0%, rgba(255, 255, 255, 0) 72%);
        }

        .features-section > .container {
            position: relative;
            z-index: 1;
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

        @media (max-width: 768px) {
            .features-section .section-header {
                margin-bottom: 24px;
            }
            .features-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }
            .feature-card {
                padding: 15px 10px;
                border-radius: 13px;
            }
            .feature-icon-bg {
                width: 44px;
                height: 44px;
                border-radius: 12px;
                margin-bottom: 10px;
            }
            .feature-icon-bg img {
                width: 22px;
                height: 22px;
            }
            .feature-card h3 {
                font-size: 0.84rem;
                line-height: 1.25;
                margin-bottom: 5px;
            }
            .feature-card p {
                font-size: 0.72rem;
                line-height: 1.45;
            }
        }

        /* ================= COMPACT BOTTOM REVIEWS ================= */
        .home-reviews-section {
            position: relative;
            overflow: hidden;
            background-color: var(--rtx-dark-blue);
            background-image:
                radial-gradient(circle at 12% 20%, rgba(56, 189, 248, 0.18) 0%, transparent 36%),
                radial-gradient(circle at 88% 72%, rgba(14, 165, 233, 0.14) 0%, transparent 38%),
                linear-gradient(rgba(56, 189, 248, 0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(56, 189, 248, 0.06) 1px, transparent 1px),
                linear-gradient(180deg, var(--rtx-dark-blue) 0%, #071324 100%);
            background-size: 100% 100%, 100% 100%, 40px 40px, 40px 40px, 100% 100%;
            color: var(--rtx-white);
            padding: 36px 0 88px;
            border-top: 1px solid rgba(56, 189, 248, 0.24);
        }

        .home-reviews-top {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 18px;
        }

        .home-reviews-heading-wrap {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
        }

        .home-rating-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(5, 10, 20, 0.78);
            border: 1px solid rgba(56, 189, 248, 0.45);
            border-radius: 999px;
            padding: 6px 14px;
            font-size: 0.86rem;
            font-weight: 800;
            color: var(--rtx-light-blue);
        }

        .home-rating-pill .stars {
            color: #fbbf24;
            font-size: 0.75rem;
        }

        .home-reviews-title {
            margin: 0;
            font-size: clamp(1.15rem, 2.2vw, 1.55rem);
            font-weight: 800;
            color: var(--rtx-white);
        }

        .home-reviews-title span {
            color: var(--rtx-light-blue);
        }

        .home-reviews-sub {
            font-size: 0.8rem;
            color: #cbd5e1;
            margin: 2px 0 0;
        }

        .btn-home-google {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 8px 16px;
            border-radius: 999px;
            background: var(--rtx-white);
            color: var(--rtx-dark-blue);
            font-size: 0.8rem;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid var(--rtx-light-blue);
            transition: transform 0.2s ease, background 0.2s ease, color 0.2s ease;
        }

        .btn-home-google:hover {
            background: var(--rtx-light-blue);
            color: var(--rtx-black);
            transform: translateY(-2px);
        }

        .home-reviews-viewport {
            overflow-x: auto;
            overflow-y: hidden;
            width: 100%;
            padding: 4px 0;
            scrollbar-width: none;
            -ms-overflow-style: none;
            -webkit-overflow-scrolling: touch;
            cursor: grab;
            user-select: none;
        }

        .home-reviews-viewport::-webkit-scrollbar {
            display: none;
        }

        .home-reviews-viewport.is-dragging {
            cursor: grabbing;
        }

        .home-reviews-track {
            display: flex;
            gap: 16px;
            width: max-content;
            padding: 0 18px;
        }

        .home-review-card {
            width: 300px;
            flex: 0 0 auto;
            background: linear-gradient(160deg, rgba(16, 39, 68, 0.88) 0%, rgba(5, 10, 20, 0.94) 100%);
            border: 1px solid rgba(56, 189, 248, 0.34);
            border-radius: 15px;
            padding: 14px 16px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.35);
            transition: border-color 0.2s ease, transform 0.2s ease;
        }

        .home-review-card:hover {
            transform: translateY(-3px);
            border-color: var(--rtx-light-blue);
        }

        .home-review-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin-bottom: 8px;
        }

        .home-review-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            font-size: 0.67rem;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 999px;
            background: rgba(56, 189, 248, 0.14);
            color: var(--rtx-light-blue);
            border: 1px solid rgba(56, 189, 248, 0.32);
        }

        .home-review-stars {
            color: #fbbf24;
            font-size: 0.72rem;
        }

        .home-review-quote {
            font-size: 0.79rem;
            color: #e2e8f0;
            line-height: 1.48;
            margin-bottom: 10px;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .home-review-author {
            display: flex;
            align-items: center;
            gap: 9px;
            padding-top: 8px;
            border-top: 1px solid rgba(56, 189, 248, 0.16);
        }

        .home-review-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--rtx-sky), var(--rtx-dark-blue));
            border: 1px solid var(--rtx-light-blue);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.72rem;
            font-weight: 700;
            flex-shrink: 0;
        }

        .home-review-author strong {
            display: block;
            font-size: 0.78rem;
            color: #ffffff;
            line-height: 1.2;
        }

        .home-review-author span {
            display: block;
            font-size: 0.68rem;
            color: #94a3b8;
        }

        /* ================= EXPANDABLE OFFICIAL PLATFORMS BOX ================= */
        .home-connect-section {
            background: linear-gradient(180deg, #ffffff 0%, #f0f9ff 100%);
            padding: 24px 0;
            border-top: 1px solid rgba(14, 165, 233, 0.16);
        }

        .connect-toggle-box {
            background: var(--rtx-white);
            border: 1.5px solid rgba(14, 165, 233, 0.35);
            border-radius: 18px;
            box-shadow: 0 10px 28px rgba(12, 29, 51, 0.06);
            overflow: hidden;
            transition: border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .connect-toggle-box.is-open {
            border-color: var(--rtx-sky);
            box-shadow: 0 16px 36px rgba(14, 165, 233, 0.14);
        }

        .connect-toggle-trigger {
            width: 100%;
            background: transparent;
            border: none;
            padding: 16px 22px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            cursor: pointer;
            text-align: left;
        }

        .connect-trigger-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .connect-trigger-logo {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--rtx-ice);
            border: 1px solid rgba(14, 165, 233, 0.35);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 7px;
            flex-shrink: 0;
        }

        .connect-trigger-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .connect-trigger-text h3 {
            margin: 0;
            font-size: clamp(1.05rem, 2vw, 1.38rem);
            font-weight: 800;
            color: var(--rtx-dark-blue);
            line-height: 1.25;
        }

        .connect-trigger-text h3 span {
            color: var(--rtx-sky);
        }

        .connect-trigger-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.68rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--rtx-sky);
            margin-bottom: 2px;
        }

        .connect-trigger-right {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .connect-mini-icons {
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .connect-mini-icons span {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            background: #f0f9ff;
            border: 1px solid rgba(14, 165, 233, 0.28);
            color: var(--rtx-dark-blue);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.82rem;
        }

        .connect-chevron {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--rtx-dark-blue), var(--rtx-sky));
            color: var(--rtx-white);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.85rem;
            transition: transform 0.28s ease;
        }

        .connect-toggle-box.is-open .connect-chevron {
            transform: rotate(180deg);
        }

        .connect-expand-wrap {
            display: grid;
            grid-template-rows: 0fr;
            transition: grid-template-rows 0.34s ease;
        }

        .connect-toggle-box.is-open .connect-expand-wrap {
            grid-template-rows: 1fr;
        }

        .connect-expand-inner {
            overflow: hidden;
        }

        .connect-expand-content {
            padding: 4px 22px 22px;
            border-top: 1px solid rgba(14, 165, 233, 0.14);
        }

        .connect-expand-sub {
            text-align: center;
            font-size: 0.86rem;
            color: #475569;
            margin: 14px auto 18px;
            max-width: 620px;
        }

        .home-connect-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
        }

        .home-connect-card {
            background: #ffffff;
            border: 1.5px solid rgba(12, 29, 51, 0.1);
            border-radius: 16px;
            padding: 18px 16px;
            text-decoration: none;
            color: var(--rtx-dark-blue);
            box-shadow: 0 8px 22px rgba(12, 29, 51, 0.05);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
        }

        .home-connect-card:hover {
            transform: translateY(-4px);
            border-color: var(--rtx-sky);
            box-shadow: 0 14px 30px rgba(14, 165, 233, 0.15);
            color: var(--rtx-dark-blue);
        }

        .home-connect-card-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--rtx-dark-blue), var(--rtx-sky));
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            margin-bottom: 12px;
        }

        .home-connect-card h5 {
            font-size: 0.96rem;
            font-weight: 700;
            margin-bottom: 3px;
            color: var(--rtx-dark-blue);
        }

        .home-connect-handle {
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--rtx-sky);
            margin-bottom: 7px;
            word-break: break-word;
        }

        .home-connect-card p {
            font-size: 0.77rem;
            color: #475569;
            line-height: 1.5;
            margin-bottom: 12px;
        }

        .home-connect-cta {
            font-size: 0.79rem;
            font-weight: 700;
            color: var(--rtx-sky);
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        @media (max-width: 992px) {
            .home-connect-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .home-connect-section {
                padding: 18px 0;
            }
            .connect-toggle-trigger {
                padding: 12px 14px;
                gap: 10px;
            }
            .connect-trigger-logo {
                width: 36px;
                height: 36px;
                border-radius: 10px;
                padding: 5px;
            }
            .connect-trigger-text h3 {
                font-size: 0.96rem;
            }
            .connect-mini-icons {
                display: none;
            }
            .connect-chevron {
                width: 30px;
                height: 30px;
                font-size: 0.78rem;
            }
            .connect-expand-content {
                padding: 4px 14px 16px;
            }
            .connect-expand-sub {
                font-size: 0.76rem;
                margin: 10px auto 12px;
            }
            .home-connect-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }
            .home-connect-card {
                padding: 14px;
            }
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
            .programs-section {
                padding: 36px 8px;
            }
            .programs-section .section-header {
                margin-bottom: 20px;
            }
            .programs-section .row {
                --bs-gutter-x: 10px;
                --bs-gutter-y: 12px;
            }
            .programs-section .row > [class*="col-"] {
                width: 50%;
                flex: 0 0 auto;
            }
            .program-card {
                border-radius: 14px;
            }
            .program-thumb {
                height: 108px;
            }
            .program-tag {
                top: 7px;
                left: 7px;
                font-size: 0.56rem;
                padding: 3px 7px;
            }
            .program-card-body {
                padding: 11px 10px 12px;
            }
            .program-card-body h5 {
                font-size: 0.88rem;
                line-height: 1.25;
                margin-bottom: 4px;
            }
            .program-card-body p {
                font-size: 0.71rem;
                line-height: 1.42;
                -webkit-line-clamp: 2;
                margin-bottom: 9px;
            }
            .program-more {
                font-size: 0.69rem;
                padding: 5px 9px;
                gap: 5px;
                width: 100%;
                justify-content: center;
            }
            .features-section {
                padding: 40px 10px;
            }
            .about-band {
                padding: 30px 14px;
            }
            .about-band::before,
            .about-band::after {
                width: 220px;
                height: 220px;
            }
            .about-logo-badge {
                margin-bottom: 10px;
            }
            .about-logo-badge img {
                height: 46px;
            }
            .about-band h2 {
                font-size: 1.32rem;
                margin-bottom: 8px;
            }
            .about-band p {
                font-size: 0.84rem;
                line-height: 1.55;
                margin-bottom: 14px;
            }
            .about-pills {
                gap: 7px;
            }
            .about-pill {
                padding: 5px 11px;
                font-size: 0.74rem;
            }
            .about-band-cta {
                margin-top: 16px;
                gap: 10px;
            }
            .btn-about-band,
            .btn-about-reviews {
                flex: 1 1 140px;
                max-width: 176px;
                justify-content: center;
                padding: 9px 14px;
                font-size: 0.8rem;
                white-space: nowrap;
            }
            .internships-showcase {
                padding: 26px 0 28px;
            }
            .metrics-gallery-section {
                padding: 36px 0 32px;
            }
            .partner-section {
                padding: 28px 16px 30px;
            }
            .home-reviews-section {
                padding: 26px 0 66px;
            }
            .home-reviews-top {
                margin-bottom: 12px;
                gap: 8px;
            }
            .home-rating-pill {
                padding: 4px 10px;
                font-size: 0.76rem;
            }
            .home-reviews-title {
                font-size: 1.08rem;
            }
            .home-reviews-sub {
                font-size: 0.72rem;
            }
            .btn-home-google {
                padding: 6px 12px;
                font-size: 0.72rem;
            }
            .home-reviews-track {
                gap: 10px;
                padding: 0 12px;
            }
            .home-review-card {
                width: 242px;
                padding: 11px 12px;
                border-radius: 13px;
            }
            .home-review-quote {
                font-size: 0.72rem;
                line-height: 1.42;
                -webkit-line-clamp: 2;
                margin-bottom: 8px;
            }
            .home-review-author strong {
                font-size: 0.74rem;
            }
            .home-review-author span {
                font-size: 0.64rem;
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

        /* Interactive Track Finder & KTU Authority + FAQ Sections */
        .rtx-finder-wrap {
            background: linear-gradient(135deg, #071426 0%, #0c1d33 55%, #132f51 100%);
            border: 1px solid rgba(56, 189, 248, 0.35);
            border-radius: 22px;
            padding: 26px 26px 22px;
            margin: 0 auto 38px;
            box-shadow: 0 18px 42px rgba(5, 10, 20, 0.14);
            color: #ffffff;
        }

        .rtx-finder-top {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 16px;
        }

        .rtx-finder-top h3 {
            font-size: 1.25rem;
            font-weight: 800;
            margin: 0;
            color: #ffffff;
        }

        .rtx-finder-top h3 span {
            color: var(--rtx-light-blue);
        }

        .rtx-finder-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .rtx-cred-chip {
            background: rgba(56, 189, 248, 0.14);
            border: 1px solid rgba(56, 189, 248, 0.38);
            color: #bae6fd;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .rtx-finder-form {
            display: flex;
            gap: 10px;
            margin-bottom: 14px;
        }

        .rtx-finder-input {
            flex: 1;
            min-width: 0;
            background: rgba(5, 10, 20, 0.72);
            border: 1px solid rgba(56, 189, 248, 0.38);
            border-radius: 12px;
            padding: 12px 16px;
            color: #ffffff;
            font-size: 0.94rem;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .rtx-finder-input::placeholder {
            color: #94a3b8;
        }

        .rtx-finder-input:focus {
            border-color: var(--rtx-light-blue);
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
        }

        .rtx-finder-btn {
            background: linear-gradient(135deg, #38bdf8, #0ea5e9);
            color: #050a14;
            border: none;
            border-radius: 12px;
            padding: 12px 22px;
            font-weight: 800;
            font-size: 0.92rem;
            white-space: nowrap;
            cursor: pointer;
            transition: transform 0.2s ease, filter 0.2s ease;
        }

        .rtx-finder-btn:hover {
            transform: translateY(-1px);
            filter: brightness(1.06);
        }

        .rtx-quick-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }

        .rtx-quick-tag-label {
            font-size: 0.76rem;
            color: #93c5fd;
            font-weight: 700;
            margin-right: 4px;
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }

        .rtx-quick-tag {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(148, 163, 184, 0.3);
            color: #e2e8f0;
            padding: 6px 13px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .rtx-quick-tag:hover {
            background: rgba(56, 189, 248, 0.22);
            border-color: var(--rtx-light-blue);
            color: #ffffff;
        }

        .ktu-authority-section {
            padding: 64px 0;
            background: linear-gradient(180deg, #f8fafc 0%, #eff8ff 100%);
            border-top: 1px solid rgba(14, 165, 233, 0.16);
        }

        .ktu-pillar-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-bottom: 42px;
        }

        .ktu-pillar-card {
            background: #ffffff;
            border: 1px solid rgba(14, 165, 233, 0.22);
            border-radius: 18px;
            padding: 22px 20px;
            box-shadow: 0 10px 26px rgba(12, 29, 51, 0.05);
            transition: transform 0.25s ease, box-shadow 0.25s ease;
        }

        .ktu-pillar-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 16px 34px rgba(14, 165, 233, 0.14);
        }

        .ktu-pillar-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: linear-gradient(135deg, #0c1d33, #132f51);
            color: #38bdf8;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 14px;
        }

        .ktu-pillar-card h3 {
            font-size: 1.02rem;
            font-weight: 800;
            color: #0c1d33;
            margin-bottom: 8px;
        }

        .ktu-pillar-card p {
            font-size: 0.85rem;
            color: #475569;
            line-height: 1.6;
            margin: 0;
        }

        .rtx-faq-box {
            background: #0c1d33;
            border: 1px solid rgba(56, 189, 248, 0.3);
            border-radius: 22px;
            padding: 32px 28px;
            color: #ffffff;
            box-shadow: 0 20px 44px rgba(5, 10, 20, 0.12);
        }

        .rtx-faq-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-bottom: 22px;
        }

        .rtx-faq-header h3 {
            font-size: 1.45rem;
            font-weight: 800;
            margin: 0;
            color: #ffffff;
        }

        .rtx-faq-header h3 span {
            color: var(--rtx-light-blue);
        }

        .rtx-faq-list {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .rtx-faq-item {
            background: rgba(5, 10, 20, 0.55);
            border: 1px solid rgba(56, 189, 248, 0.24);
            border-radius: 14px;
            overflow: hidden;
        }

        .rtx-faq-btn {
            width: 100%;
            background: transparent;
            border: none;
            color: #ffffff;
            text-align: left;
            padding: 15px 18px;
            font-size: 0.91rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            cursor: pointer;
        }

        .rtx-faq-btn i {
            color: var(--rtx-light-blue);
            transition: transform 0.25s ease;
            flex-shrink: 0;
        }

        .rtx-faq-item.is-open .rtx-faq-btn i {
            transform: rotate(180deg);
        }

        .rtx-faq-ans {
            display: none;
            padding: 0 18px 16px;
            font-size: 0.85rem;
            color: #cbd5e1;
            line-height: 1.62;
            border-top: 1px solid rgba(56, 189, 248, 0.12);
            padding-top: 12px;
        }

        .rtx-faq-item.is-open .rtx-faq-ans {
            display: block;
        }

        .rtx-planner-card {
            background: linear-gradient(135deg, #ffffff 0%, #f0f9ff 100%);
            border: 1px solid rgba(14, 165, 233, 0.28);
            border-radius: 22px;
            padding: 28px;
            margin-bottom: 36px;
            box-shadow: 0 16px 38px rgba(12, 29, 51, 0.08);
        }

        .rtx-planner-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 24px;
            align-items: stretch;
        }

        .rtx-planner-step {
            margin-bottom: 16px;
        }

        .rtx-planner-step:last-child {
            margin-bottom: 0;
        }

        .rtx-planner-label {
            font-size: 0.78rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.7px;
            color: #0c1d33;
            margin-bottom: 8px;
            display: block;
        }

        .rtx-planner-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .rtx-plan-pill {
            background: #ffffff;
            border: 1px solid #cbd5e1;
            color: #0c1d33;
            border-radius: 999px;
            padding: 7px 14px;
            font-size: 0.82rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.18s ease;
        }

        .rtx-plan-pill:hover {
            border-color: #0ea5e9;
            color: #0284c7;
        }

        .rtx-plan-pill.active {
            background: linear-gradient(135deg, #0c1d33, #132f51);
            border-color: #38bdf8;
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(12, 29, 51, 0.16);
        }

        .rtx-planner-result {
            background: linear-gradient(155deg, #071426 0%, #0c1d33 60%, #132f51 100%);
            border: 1px solid rgba(56, 189, 248, 0.35);
            border-radius: 18px;
            padding: 22px;
            color: #ffffff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 14px;
        }

        .rtx-planner-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(56, 189, 248, 0.16);
            border: 1px solid rgba(56, 189, 248, 0.42);
            color: #7dd3fc;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 4px 11px;
            border-radius: 999px;
            width: fit-content;
        }

        .rtx-planner-result h4 {
            font-size: 1.15rem;
            font-weight: 800;
            margin: 6px 0 4px;
            color: #ffffff;
        }

        .rtx-planner-result p {
            font-size: 0.84rem;
            color: #cbd5e1;
            margin: 0 0 10px;
            line-height: 1.55;
        }

        .rtx-planner-tracks {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .rtx-planner-track-link {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(56, 189, 248, 0.35);
            color: #bae6fd;
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 0.76rem;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.18s ease, color 0.18s ease;
        }

        .rtx-planner-track-link:hover {
            background: #38bdf8;
            color: #050a14;
        }

        .rtx-planner-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            padding-top: 8px;
            border-top: 1px solid rgba(56, 189, 248, 0.2);
        }

        .rtx-districts-strip {
            background: #ffffff;
            border: 1px solid rgba(14, 165, 233, 0.24);
            border-radius: 18px;
            padding: 22px 24px;
            margin-bottom: 34px;
            box-shadow: 0 10px 26px rgba(12, 29, 51, 0.05);
        }

        .rtx-district-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .rtx-district-pill {
            background: #f0f9ff;
            border: 1px solid rgba(14, 165, 233, 0.28);
            color: #0c1d33;
            border-radius: 999px;
            padding: 6px 13px;
            font-size: 0.78rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.18s ease;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .rtx-district-pill.is-primary {
            background: #0c1d33;
            border-color: #38bdf8;
            color: #ffffff;
        }

        .rtx-district-pill:hover {
            background: #0ea5e9;
            border-color: #0ea5e9;
            color: #ffffff;
        }

        @media (max-width: 991px) {
            .ktu-pillar-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .rtx-faq-list, .rtx-planner-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 575px) {
            .rtx-finder-wrap {
                padding: 18px 16px;
            }
            .rtx-finder-form {
                flex-direction: column;
            }
            .ktu-pillar-grid {
                grid-template-columns: 1fr;
            }
            .rtx-faq-box {
                padding: 22px 16px;
            }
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
            <a href="about.php">About Us</a>
            <a href="upcoming_events.php">Upcoming Dates <span class="nav-badge-new">Live</span></a>
            <a href="all_internship.php">Internship</a>
            <a href="all_work.php">Workshops &amp; Events</a>
            <a href="all_tut.php">Tuitions</a>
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

<?php include __DIR__ . '/includes/mobile_nav.php'; ?>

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
    <div id="carouselExample" class="carousel slide hero-carousel" data-bs-ride="carousel" data-bs-interval="3200">
        <div class="carousel-inner">
            <!-- Slide 1: Internships -->
            <div class="carousel-item active">
                <div class="hero-split">
                    <div class="hero-panel">
                        <div class="hero-orb"></div>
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
                            <div class="hero-stat"><strong>22,000+</strong><span>Students Trained</span></div>
                            <div class="hero-stat"><strong>18,700+</strong><span>Certificates Issued</span></div>
                            <div class="hero-stat"><strong>580+</strong><span>Events</span></div>
                        </div>
                    </div>
                    <div class="hero-media">
                        <div class="hero-visual-stage">
                            <div class="hero-aura-blob"></div>
                            <div class="hero-orbit-ring"></div>
                            <div class="hero-orbit-ring hero-orbit-ring--outer"></div>
                            <span class="hero-spark s1"></span>
                            <span class="hero-spark s2"></span>
                            <span class="hero-spark s3"></span>
                            <span class="hero-spark s4"></span>
                            <span class="hero-float-badge badge-tl"><span class="hero-pulse-dot"></span> Batches Open &bull; Online/Offline</span>
                            <span class="hero-float-orb orb-top"><i class="fas fa-thumbs-up"></i></span>
                            <span class="hero-float-orb orb-tr"><i class="fas fa-microchip"></i></span>
                            <span class="hero-float-orb orb-mr"><i class="fas fa-code"></i></span>
                            <span class="hero-float-orb orb-ml"><i class="fas fa-users"></i></span>
                            <span class="hero-float-orb orb-bl"><i class="fas fa-rocket"></i></span>
                            <span class="hero-float-badge badge-br"><i class="fas fa-certificate"></i> 18,700+ Verified Certs</span>
                            <img src="img/hero_clear_internships.jpg" class="hero-3d-img" alt="Retechnox Crisp 3D Tech Internships Launch Illustration" fetchpriority="high" decoding="async">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Slide 2: Tuitions -->
            <div class="carousel-item">
                <div class="hero-split">
                    <div class="hero-panel">
                        <div class="hero-orb"></div>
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
                    <div class="hero-media">
                        <div class="hero-visual-stage">
                            <div class="hero-aura-blob"></div>
                            <div class="hero-orbit-ring"></div>
                            <div class="hero-orbit-ring hero-orbit-ring--outer"></div>
                            <span class="hero-spark s1"></span>
                            <span class="hero-spark s2"></span>
                            <span class="hero-spark s3"></span>
                            <span class="hero-spark s4"></span>
                            <span class="hero-float-badge badge-tl"><span class="hero-pulse-dot"></span> Live + Recorded Access</span>
                            <span class="hero-float-orb orb-top"><i class="fas fa-award"></i></span>
                            <span class="hero-float-orb orb-tr"><i class="fas fa-graduation-cap"></i></span>
                            <span class="hero-float-orb orb-mr"><i class="fas fa-play"></i></span>
                            <span class="hero-float-orb orb-ml"><i class="fas fa-lightbulb"></i></span>
                            <span class="hero-float-orb orb-bl"><i class="fas fa-atom"></i></span>
                            <span class="hero-float-badge badge-br"><i class="fas fa-star"></i> 400+ Programs &bull; 95%</span>
                            <img src="img/hero_clear_tuitions.jpg" class="hero-3d-img" alt="Retechnox Crisp 3D Smart Tuitions Illustration" decoding="async">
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
        <!-- Left Decorative Cluster -->
        <div class="about-side-decor about-side-decor--left" aria-hidden="true">
            <div class="about-side-ring"></div>
            <div class="about-side-ring about-side-ring--inner"></div>
            <div class="about-side-dots"></div>
            <div class="about-side-card about-side-card--top">
                <div class="about-side-icon"><i class="fas fa-shield-alt"></i></div>
                <div>
                    <strong>ISO &amp; MSME</strong>
                    <span>Registered Institution</span>
                </div>
            </div>
            <div class="about-side-card about-side-card--bottom">
                <div class="about-side-icon"><i class="fas fa-users"></i></div>
                <div>
                    <strong>22,000+ Learners</strong>
                    <span>Trained Across India</span>
                </div>
            </div>
        </div>

        <!-- Right Decorative Cluster -->
        <div class="about-side-decor about-side-decor--right" aria-hidden="true">
            <div class="about-side-ring"></div>
            <div class="about-side-ring about-side-ring--inner"></div>
            <div class="about-side-dots"></div>
            <div class="about-side-card about-side-card--top">
                <div class="about-side-icon"><i class="fas fa-certificate"></i></div>
                <div>
                    <strong>18,700+ Certs</strong>
                    <span>Activity Points Eligible</span>
                </div>
            </div>
            <div class="about-side-card about-side-card--bottom">
                <div class="about-side-icon"><i class="fas fa-star"></i></div>
                <div>
                    <strong>4.9 / 5 Rating</strong>
                    <span>95% Student Feedback</span>
                </div>
            </div>
        </div>

        <div class="container reveal">
            <div class="about-logo-badge">
                <img src="img/rtx-white.png?v=2" alt="Retechnox Logo">
            </div>
            <h2>RETECHNOX <span>TECHNOLOGIES LLP</span></h2>
            <p>
                We offer internships, workshops, and personalized tuition to meet your needs.
                Looking to enhance your tech skills? Our ISO Certified &amp; MSME Registered institution provides
                cutting-edge courses across technology domains, ensuring you stay ahead in your field.
            </p>
            <div class="about-pills">
                <span class="about-pill"><i class="fas fa-check-circle"></i> Hands-On Projects</span>
                <span class="about-pill"><i class="fas fa-check-circle"></i> Corporate Expert Mentors</span>
                <span class="about-pill"><i class="fas fa-check-circle"></i> Verified Certificates</span>
            </div>
            <div class="about-band-cta">
                <a href="about.php" class="btn-about-band">
                    <i class="fas fa-building"></i> About Us <i class="fas fa-arrow-right"></i>
                </a>
                <a href="about.php#reviews" class="btn-about-reviews">
                    <i class="fas fa-star"></i> Student Reviews
                </a>
            </div>
        </div>
    </section>

    <!-- Latest Internships Marquee -->
    <section class="internships-showcase">
        <div class="container">
            <div class="internships-header-row reveal">
                <div class="internships-highlight-box">
                    <div class="internships-hl-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                    <div>
                        <strong>Live Practical Learning</strong>
                        <span>Google Meet &amp; Campus Labs</span>
                    </div>
                </div>

                <div class="section-header internships-header-center">
                    <span class="section-eyebrow">Live Events &amp; Open Slots</span>
                    <h2 class="section-heading text-white">Live Events &amp; <span>Internships</span></h2>
                    <p class="section-sub">
                        Explore currently open events, live online &amp; offline internship tracks, and register directly with instant topic seat access.
                    </p>
                </div>

                <div class="internships-highlight-box">
                    <div class="internships-hl-icon"><i class="fas fa-certificate"></i></div>
                    <div>
                        <strong>ISO &amp; MSME Certified</strong>
                        <span>Verified Certs • Activity Points</span>
                    </div>
                </div>
            </div>

            <?php
            try {
                require_once __DIR__ . '/includes/reg_topic_cards.php';
                $internshipsList = rtxCacheGet('index_internships', 3600);
                if ($internshipsList === null) {
                    $homeDb = getHomePdo();
                    require_once __DIR__ . '/includes/seed_catalog_topics.php';
                    ensureProgramTablesAndSeed($homeDb);

                    $liveShowcase = [];

                    // 1. Live Open Upcoming Events (posters/schedules)
                    try {
                        $evRows = $homeDb->query("
                            SELECT id, title, category, description, event_datetime, venue_mode, available_seats, register_link, status
                            FROM upcoming_events
                            WHERE status = 'open' AND available_seats > 0
                            ORDER BY event_datetime ASC
                        ")->fetchAll(PDO::FETCH_ASSOC);

                        foreach ($evRows as $ev) {
                            $rl = trim((string)($ev['register_link'] ?? ''));
                            if (preg_match('/^internship_register\.php\?intern_id=\d+/', $rl)) {
                                continue; // Shown cleanly via open internships below
                            }
                            $venueLower = strtolower((string)($ev['venue_mode'] ?? ''));
                            $detMode = (strpos($venueLower, 'offline') !== false && strpos($venueLower, 'online') === false) ? 'offline' : 'online';
                            $isLegacyGform = (stripos($rl, 'docs.google.com/forms') !== false || stripos($rl, 'forms.gle') !== false);
                            $regHref = ($rl === '' || $isLegacyGform)
                                ? ('internship_register.php?event_id=' . (int)$ev['id'] . '&mode=' . $detMode)
                                : $rl;
                            $evTs = strtotime((string)$ev['event_datetime']);
                            $dateLbl = $evTs ? date('M d', $evTs) : 'Live';
                            $seatsLbl = (int)$ev['available_seats'] . ' Seats Open';
                            $metaLine = $dateLbl . ' • ' . ($ev['venue_mode'] ?: 'Online / Offline') . ' • ' . $seatsLbl;
                            [$evIcon, ] = getProgramTopicVisual((string)$ev['title']);

                            $liveShowcase[] = [
                                'id' => (int)$ev['id'],
                                'title' => (string)$ev['title'],
                                'description' => (string)($ev['description'] ?? ''),
                                'metaLine' => $metaLine,
                                'badgeLabel' => 'Live Event',
                                'iconClass' => $evIcon,
                                'href' => $regHref,
                                'isInternal' => (strpos($regHref, 'internship_register.php') === 0),
                                'status' => 'open',
                            ];
                        }
                    } catch (PDOException $e) {}

                    // 2. Live Open Internships
                    try {
                        $openInterns = $homeDb->query("
                            SELECT id, title, description, event_datetime, status
                            FROM internships
                            WHERE status = 'open'
                            ORDER BY created_at DESC
                        ")->fetchAll(PDO::FETCH_ASSOC);

                        foreach ($openInterns as $inRow) {
                            [$inIcon, ] = getProgramTopicVisual((string)$inRow['title']);
                            $inTs = !empty($inRow['event_datetime']) ? strtotime((string)$inRow['event_datetime']) : false;
                            $inMeta = ($inTs ? date('M d', $inTs) . ' • ' : '') . 'Online & Offline • Live Internship';
                            $liveShowcase[] = [
                                'id' => (int)$inRow['id'],
                                'title' => (string)$inRow['title'],
                                'description' => (string)($inRow['description'] ?? ''),
                                'metaLine' => $inMeta,
                                'badgeLabel' => 'Live Open',
                                'iconClass' => $inIcon,
                                'href' => 'internship_register.php?intern_id=' . (int)$inRow['id'],
                                'isInternal' => true,
                                'status' => 'open',
                            ];
                        }
                    } catch (PDOException $e) {}

                    // 3. Live Open Topics from Registration Form (`reg_topics`)
                    try {
                        $regTopicCards = rtxBuildRegTopicCards($homeDb);
                        foreach ($regTopicCards as $tc) {
                            if (empty($tc['isOpen'])) {
                                continue;
                            }
                            $startPrice = !empty($tc['plans'][0]['amount'])
                                ? 'From ₹' . ltrim((string)$tc['plans'][0]['amount'], '₹Rs. ')
                                : '';
                            $metaParts = array_filter([
                                (string)($tc['dateSummary'] ?? ''),
                                (string)($tc['modeLabel'] ?? ''),
                                $startPrice,
                            ]);
                            $liveShowcase[] = [
                                'id' => 200000 + (int)$tc['topic_id'],
                                'title' => (string)$tc['title'],
                                'description' => (string)($tc['description'] ?? ''),
                                'metaLine' => implode(' • ', $metaParts),
                                'badgeLabel' => 'Live Open',
                                'iconClass' => (string)$tc['iconClass'],
                                'href' => (string)$tc['regHref'],
                                'isInternal' => true,
                                'status' => 'open',
                            ];
                        }
                    } catch (Throwable $e) {}

                    // Fallback only if zero live events/topics exist
                    if (empty($liveShowcase)) {
                        $stmt = $homeDb->query("SELECT id, title, description, status FROM internships ORDER BY FIELD(status, 'open', 'upcoming', 'closed'), created_at DESC LIMIT 12");
                        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $fbRow) {
                            [$fbIcon, $fbDesc] = getInternshipMeta($fbRow['title'] ?? '', $fbRow['description'] ?? '');
                            $liveShowcase[] = [
                                'id' => (int)$fbRow['id'],
                                'title' => (string)$fbRow['title'],
                                'description' => $fbDesc,
                                'metaLine' => '1 Week – 1 Month • Offline & Online',
                                'badgeLabel' => 'Upcoming Batch',
                                'iconClass' => $fbIcon,
                                'href' => 'https://wa.me/+916238795437',
                                'isInternal' => false,
                                'status' => 'upcoming',
                            ];
                        }
                    }

                    $internshipsList = $liveShowcase;
                    rtxCacheSet('index_internships', $internshipsList);
                }

                if (count($internshipsList) > 0) {
                    echo '</div>'; // Close container for full-width edge-to-edge scrolling
                    echo '<div class="marquee-shell" data-marquee-shell="internships">';
                    echo '<div class="marquee-stage">';
                    echo '<button type="button" class="marquee-edge-btn prev" data-marquee-prev aria-label="Scroll internships backward"><i class="fas fa-chevron-left"></i></button>';
                    echo '<div class="scroll-container" id="internshipsViewport" tabindex="0" aria-label="Latest live events and internships horizontal scroller">';
                    echo '<div class="scroll-content" id="internshipsTrack">';
                    foreach ($internshipsList as $row) {
                        renderInternshipCard($row);
                    }
                    echo '</div>';
                    echo '</div>';
                    echo '<button type="button" class="marquee-edge-btn next" data-marquee-next aria-label="Scroll internships forward"><i class="fas fa-chevron-right"></i></button>';
                    echo '</div>';
                    echo '</div>';
                    echo '<div class="container">';
                } else {
                    echo '<p class="text-center text-light">No live events available at the moment.</p>';
                }
            } catch (PDOException $e) {
                echo '<p class="text-danger text-center">Error fetching live events: ' . htmlspecialchars($e->getMessage()) . '</p>';
            }

            function getInternshipMeta($title, $fallbackDesc)
            {
                $t = strtolower((string)$title);
                if (strpos($t, 'iot') !== false || strpos($t, 'embedded') !== false) {
                    return ['fas fa-microchip', 'Work with ESP32 & Arduino sensors, live hardware circuits, and real-time telemetry demos.'];
                }
                if (strpos($t, 'flutter') !== false || strpos($t, 'app') !== false) {
                    return ['fas fa-mobile-alt', 'Build cross-platform Android & iOS apps with Dart and Flutter. Duration: 1 Week–1 Month (Offline & Online).'];
                }
                if (strpos($t, 'mern') !== false || strpos($t, 'full stack') !== false) {
                    return ['fas fa-layer-group', 'Build complete MongoDB, Express, React & Node.js applications. Duration: 1 Week–1 Month (Offline & Online).'];
                }
                if (strpos($t, 'web') !== false) {
                    return ['fas fa-code', 'Build responsive interfaces with HTML, CSS, JavaScript, and live deployment. Duration: 1 Week–1 Month (Offline & Online).'];
                }
                if (strpos($t, 'autocad') !== false || strpos($t, 'bim') !== false || strpos($t, 'cad') !== false) {
                    return ['fas fa-drafting-compass', 'Master 2D engineering drafting, 3D BIM modeling, and technical blueprints. Duration: 1 Week–1 Month (Offline & Online).'];
                }
                if (strpos($t, 'cyber') !== false || strpos($t, 'hack') !== false) {
                    return ['fas fa-shield-alt', 'Explore network scanning, ethical security testing, and defense labs. Duration: 1 Week–1 Month (Offline & Online).'];
                }
                if (strpos($t, 'ai') !== false || strpos($t, 'artificial intelligence') !== false) {
                    return ['fas fa-brain', 'Explore AI fundamentals, prompt workflows, and practical smart systems. Duration: 1 Week–1 Month (Offline & Online).'];
                }
                if (strpos($t, 'ml') !== false || strpos($t, 'machine learning') !== false || strpos($t, 'data') !== false) {
                    return ['fas fa-chart-bar', 'Train predictive Python models, analyze datasets, and apply ML workflows. Duration: 1 Week–1 Month (Offline & Online).'];
                }
                if (strpos($t, 'robot') !== false) {
                    return ['fas fa-robot', 'Design, wire, and program smart robotic builds with sensor integration. Duration: 1 Week–1 Month (Offline & Online).'];
                }
                if (strpos($t, 'vr') !== false || strpos($t, 'virtual reality') !== false) {
                    return ['fas fa-vr-cardboard', 'Create immersive 3D virtual reality scenes and spatial interactions. Duration: 1 Week–1 Month (Offline & Online).'];
                }
                if (strpos($t, 'ar') !== false || strpos($t, 'augmented reality') !== false) {
                    return ['fas fa-cube', 'Build interactive augmented reality overlays and 3D tracking apps. Duration: 1 Week–1 Month (Offline & Online).'];
                }
                if (strpos($t, 'python') !== false || strpos($t, 'c programming') !== false) {
                    return ['fas fa-terminal', 'Practice core coding syntax to working mini-projects with live demos. Duration: 1 Week–1 Month (Offline & Online).'];
                }
                if (strpos($t, 'game') !== false || strpos($t, '3d') !== false) {
                    return ['fas fa-gamepad', 'Create interactive 3D scenes, physics logic, and playable games. Duration: 1 Week–1 Month (Offline & Online).'];
                }
                if (strpos($t, 'ui/ux') !== false || strpos($t, 'ui / ux') !== false) {
                    return ['fas fa-pencil-ruler', 'Craft clean wireframes, design systems, and interactive Figma prototypes. Duration: 1 Week–1 Month (Offline & Online).'];
                }
                if (strpos($t, 'graphic') !== false) {
                    return ['fas fa-palette', 'Design modern brand creatives, posters, typography, and digital layouts. Duration: 1 Week–1 Month (Offline & Online).'];
                }
                if (strpos($t, 'may') !== false || strpos($t, 'june') !== false || strpos($t, 'schedule') !== false) {
                    return ['fas fa-calendar-alt', 'Multi-domain summer batches covering trending tech tracks with live evening demos.'];
                }
                return ['fas fa-laptop-code', (string)$fallbackDesc];
            }

            function renderInternshipCard($row)
            {
                $iconClass = $row['iconClass'] ?? null;
                $topicDesc = (string)($row['description'] ?? '');
                if (!$iconClass) {
                    list($iconClass, $topicDesc) = getInternshipMeta($row['title'] ?? '', $topicDesc);
                }
                $isOpen = (($row['status'] ?? '') === 'open');
                $badgeLabel = (string)($row['badgeLabel'] ?? ($isOpen ? 'Live Open' : 'Upcoming Batch'));
                $metaLine = trim((string)($row['metaLine'] ?? ''));
                $href = (string)($row['href'] ?? ('internship_register.php?intern_id=' . (int)($row['id'] ?? 0)));
                $isInternal = !empty($row['isInternal']) || strpos($href, 'internship_register.php') === 0 || strpos($href, 'upcoming_events.php') === 0 || strpos($href, 'events') === 0;

                echo '<div class="internship-slide-card">';
                echo '<div>';
                echo '<div class="internship-card-head">';
                echo '<div class="internship-card-icon"><i class="' . htmlspecialchars($iconClass) . '"></i></div>';
                if ($isOpen) {
                    echo '<span class="status-pill status-live-red"><span class="live-dot-pulse"></span> ' . htmlspecialchars($badgeLabel) . '</span>';
                } else {
                    echo '<span class="status-pill status-closed">' . htmlspecialchars($badgeLabel) . '</span>';
                }
                echo '</div>';
                echo '<h5 class="card-title">' . htmlspecialchars((string)($row['title'] ?? '')) . '</h5>';
                if ($metaLine !== '') {
                    echo '<div class="card-live-meta" title="' . htmlspecialchars($metaLine) . '">' . htmlspecialchars($metaLine) . '</div>';
                }
                echo '<p class="card-text">' . htmlspecialchars(str_replace(["\r\n", "\n"], ' • ', trim($topicDesc))) . '</p>';
                echo '</div>';
                echo '<div>';
                if ($isOpen) {
                    $targetAttr = $isInternal ? '' : ' target="_blank"';
                    echo '<a href="' . htmlspecialchars($href) . '"' . $targetAttr . ' class="btn-card-action btn-card-register">Register Now <i class="fas fa-arrow-right"></i></a>';
                } else {
                    echo '<a href="https://wa.me/+916238795437" class="btn-card-action btn-card-book">Book Slot <i class="fas fa-arrow-right"></i></a>';
                }
                echo '</div>';
                echo '</div>';
            }
            ?>

            <div class="d-flex flex-wrap justify-content-center gap-3 mt-4">
                <a href="upcoming_events.php" class="btn-rtx-primary">
                    View Live Events <i class="fas fa-arrow-right"></i>
                </a>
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

            <!-- Interactive Student Track & Course Finder -->
            <div class="rtx-finder-wrap reveal" role="search" aria-label="Find Internships, KTU Courses & Activity Point Programs">
                <div class="rtx-finder-top">
                    <h3>Find Your <span>KTU Internship, Course</span> or Workshop</h3>
                    <div class="rtx-finder-badges">
                        <span class="rtx-cred-chip"><i class="fas fa-certificate"></i> ISO Certified</span>
                        <span class="rtx-cred-chip"><i class="fas fa-landmark"></i> MSME Registered</span>
                        <span class="rtx-cred-chip"><i class="fas fa-graduation-cap"></i> KTU Activity Points</span>
                    </div>
                </div>
                <form class="rtx-finder-form" action="all_internship.php" method="get">
                    <input type="search" name="q" class="rtx-finder-input" placeholder="Search Python, Full Stack, AI & ML, Cybersecurity, AutoCAD, IoT, May-June..." aria-label="Search internship or course topic">
                    <button type="submit" class="rtx-finder-btn">
                        <i class="fas fa-search me-1"></i> Search Tracks
                    </button>
                </form>
                <div class="rtx-quick-tags">
                    <span class="rtx-quick-tag-label">Popular Searches:</span>
                    <a href="upcoming_events.php" class="rtx-quick-tag">Live &amp; May–June Batches</a>
                    <a href="all_internship.php?q=Full+Stack" class="rtx-quick-tag">Full Stack &amp; MERN</a>
                    <a href="all_internship.php?q=AI" class="rtx-quick-tag">AI, ML &amp; Data Science</a>
                    <a href="all_internship.php?q=Cybersecurity" class="rtx-quick-tag">Cybersecurity</a>
                    <a href="all_internship.php?q=Python" class="rtx-quick-tag">Python &amp; C</a>
                    <a href="all_internship.php?q=IoT" class="rtx-quick-tag">IoT &amp; Robotics</a>
                    <a href="all_internship.php?q=AutoCAD" class="rtx-quick-tag">AutoCAD &amp; BIM</a>
                    <a href="all_work.php" class="rtx-quick-tag">KTU Activity Point Workshops</a>
                    <a href="all_tut.php" class="rtx-quick-tag">KTU Tuitions</a>
                </div>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-12 col-md-6 col-lg-4 reveal">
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

                <div class="col-12 col-md-6 col-lg-4 reveal reveal-delay-1">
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

                <div class="col-12 col-md-6 col-lg-4 reveal reveal-delay-2">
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

                <div class="col-12 col-md-6 col-lg-4 reveal">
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

                <div class="col-12 col-md-6 col-lg-4 reveal reveal-delay-1">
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
                    <div class="count" data-count="22000" data-display="22,000">0</div>
                    <div class="metric-label">STUDENTS TRAINED</div>
                </div>
                <div class="metric-card">
                    <div class="count" data-count="18700" data-display="18,700">0</div>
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

        <div class="marquee-shell" data-marquee-shell="gallery">
            <div class="marquee-stage">
                <button type="button" class="marquee-edge-btn prev" data-marquee-prev aria-label="Scroll student photos backward"><i class="fas fa-chevron-left"></i></button>
                <div class="gallery-container" id="studentGallery" tabindex="0" aria-label="Student photos horizontal gallery">
                <div class="image-track" id="imageTrack">
                    <?php
                    $galleryPhotos = rtxCacheGet('index_gallery', 120);
                    if ($galleryPhotos === null) {
                        $gallerySql = "SELECT id, caption, image_path, LENGTH(image_data) AS image_len FROM gallery_photos WHERE is_active = 1 ORDER BY id DESC";
                        try {
                            $gStmt = getHomePdo()->query($gallerySql);
                            $galleryPhotos = $gStmt->fetchAll(PDO::FETCH_ASSOC);
                        } catch (PDOException $e) {
                            try {
                                $db = getHomePdo();
                                $db->exec("
                                    CREATE TABLE IF NOT EXISTS gallery_photos (
                                        id INT AUTO_INCREMENT PRIMARY KEY,
                                        caption VARCHAR(255) DEFAULT NULL,
                                        image_path VARCHAR(255) DEFAULT NULL,
                                        image_data MEDIUMTEXT DEFAULT NULL,
                                        is_active TINYINT(1) NOT NULL DEFAULT 1,
                                        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                                    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
                                ");
                                $existingCount = (int)$db->query("SELECT COUNT(*) FROM gallery_photos")->fetchColumn();
                                if ($existingCount === 0) {
                                    $seedStmt = $db->prepare("INSERT INTO gallery_photos (caption, image_path, is_active) VALUES (?, ?, 1)");
                                    for ($i = 1; $i <= 12; $i++) {
                                        $seedStmt->execute(["Retechnox Student Event $i", "img/f{$i}.jpg"]);
                                    }
                                }
                                $gStmt = $db->query($gallerySql);
                                $galleryPhotos = $gStmt->fetchAll(PDO::FETCH_ASSOC);
                            } catch (PDOException $innerEx) {
                                $galleryPhotos = [];
                            }
                        }
                        rtxCacheSet('index_gallery', $galleryPhotos);
                    }

                    if (!empty($galleryPhotos)) {
                        foreach ($galleryPhotos as $gPhoto) {
                            $src = null;
                            if (!empty($gPhoto['image_path']) && is_file(__DIR__ . '/' . $gPhoto['image_path'])) {
                                $src = $gPhoto['image_path'];
                            } elseif (!empty($gPhoto['image_len'])) {
                                $src = 'poster.php?type=gallery&id=' . (int)$gPhoto['id'] . '&v=' . (int)$gPhoto['image_len'] . '&thumb=1';
                            }
                            if ($src !== null) {
                                echo '<img src="' . htmlspecialchars($src) . '" alt="' . htmlspecialchars($gPhoto['caption'] ?: 'Retechnox Student Photo') . '" loading="lazy" decoding="async" draggable="false">';
                            }
                        }
                    } else {
                        for ($i = 1; $i <= 12; $i++) {
                            echo '<img src="img/f' . $i . '.jpg" alt="Retechnox Event ' . $i . '" loading="lazy" decoding="async" draggable="false">';
                        }
                    }
                    ?>
                </div>
            </div>
            <button type="button" class="marquee-edge-btn next" data-marquee-next aria-label="Scroll student photos forward"><i class="fas fa-chevron-right"></i></button>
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
                    <h3>22,000+ Students Trained</h3>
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

    <!-- 2-Side Scrolling Logos: Associated Institutes & Events (Left) | Certified & Registered (Right) -->
    <?php include __DIR__ . '/includes/partners_showcase.php'; ?>

    <!-- KTU Activity Points, ISO & MSME Certification & Student FAQ Section -->
    <section class="ktu-authority-section" id="ktu-activity-points">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-eyebrow">ISO Certified &amp; MSME Registered</span>
                <h2 class="section-heading">KTU Internships, <span>Activity Points</span> &amp; Verified Certifications</h2>
                <p class="section-sub">
                    Why engineering students across Kerala and India choose Retechnox Technologies LLP for May–June summer internships, winter cohorts, workshops, and industry courses.
                </p>
            </div>

            <div class="ktu-pillar-grid reveal">
                <div class="ktu-pillar-card">
                    <div class="ktu-pillar-icon"><i class="fas fa-award"></i></div>
                    <h3>ISO &amp; MSME Registered</h3>
                    <p>Officially ISO Certified, IAF Accredited &amp; Govt. MSME Registered company issuing valuable, verifiable certificates trusted by colleges and recruiters.</p>
                </div>
                <div class="ktu-pillar-card">
                    <div class="ktu-pillar-icon"><i class="fas fa-graduation-cap"></i></div>
                    <h3>KTU Activity Points Eligible</h3>
                    <p>Earn verified Internship, Workshop &amp; Quiz certificates (up to 3-certificate combo packs) structured for KTU B.Tech activity point submissions.</p>
                </div>
                <div class="ktu-pillar-card">
                    <div class="ktu-pillar-icon"><i class="fas fa-calendar-check"></i></div>
                    <h3>May–June &amp; Winter Batches</h3>
                    <p>Flexible May–June summer internships, Dec–Jan winter batches, and evening online Google Meet sessions after 7 PM plus Ernakulam campus labs.</p>
                </div>
                <div class="ktu-pillar-card">
                    <div class="ktu-pillar-icon"><i class="fas fa-laptop-code"></i></div>
                    <h3>18+ Leading Tech Courses</h3>
                    <p>Master Full Stack, MERN, AI &amp; ML, Data Science, Cybersecurity, Flutter, Python, IoT, Robotics, AutoCAD, 3D Game Dev, and UI/UX from ₹699.</p>
                </div>
            </div>

            <!-- Interactive KTU Track & Activity Points Planner -->
            <div class="rtx-planner-card reveal" id="ktu-planner">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h3 class="h4 fw-bold text-dark mb-1">Interactive <span style="color:#0284c7;">KTU Internship &amp; Course</span> Planner</h3>
                        <p class="small text-secondary mb-0">Select your branch, goal, and mode to get an instant track recommendation &amp; share with your classmates.</p>
                    </div>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2 rounded-pill fw-bold">
                        <i class="fas fa-bolt me-1"></i> Instant Recommendation
                    </span>
                </div>

                <div class="rtx-planner-grid">
                    <div>
                        <div class="rtx-planner-step">
                            <span class="rtx-planner-label">1. Select Your Engineering Branch</span>
                            <div class="rtx-planner-pills" data-plan-group="branch">
                                <button type="button" class="rtx-plan-pill active" data-val="cse">CSE / IT / AI</button>
                                <button type="button" class="rtx-plan-pill" data-val="ece">ECE / EEE / Robotics</button>
                                <button type="button" class="rtx-plan-pill" data-val="mech">Civil / Mech (CAD)</button>
                                <button type="button" class="rtx-plan-pill" data-val="design">UI/UX / Game / Other</button>
                            </div>
                        </div>

                        <div class="rtx-planner-step">
                            <span class="rtx-planner-label">2. Primary Goal</span>
                            <div class="rtx-planner-pills" data-plan-group="goal">
                                <button type="button" class="rtx-plan-pill active" data-val="ktu">KTU Activity Points + Internship</button>
                                <button type="button" class="rtx-plan-pill" data-val="summer">May–June / Winter Batch</button>
                                <button type="button" class="rtx-plan-pill" data-val="master">1–3 Month Master Course</button>
                                <button type="button" class="rtx-plan-pill" data-val="tuition">KTU Live Tuition</button>
                            </div>
                        </div>

                        <div class="rtx-planner-step">
                            <span class="rtx-planner-label">3. Preferred Mode / Batch Type</span>
                            <div class="rtx-planner-pills" data-plan-group="mode">
                                <button type="button" class="rtx-plan-pill active" data-val="online">Online Live (After 7 PM)</button>
                                <button type="button" class="rtx-plan-pill" data-val="offline">Offline (Ernakulam)</button>
                                <button type="button" class="rtx-plan-pill" data-val="group">Class Group (8–10+ Friends)</button>
                            </div>
                        </div>
                    </div>

                    <div class="rtx-planner-result" aria-live="polite">
                        <div>
                            <span class="rtx-planner-badge" id="planRecBadge"><i class="fas fa-certificate"></i> ISO &amp; MSME Certified Pack</span>
                            <h4 id="planRecTitle">Best Track for CSE / IT / AI</h4>
                            <p id="planRecDesc">Recommended: 1-Week Live Evening Batch (With 3 Verified Certificates: Internship + Workshop + Quiz) for KTU Activity Points &amp; resume projects.</p>
                            <div class="rtx-planner-tracks" id="planRecTracks"></div>
                        </div>
                        <div class="rtx-planner-actions">
                            <a href="internship_register.php" id="planPrimaryBtn" class="btn-rtx-primary flex-grow-1 justify-content-center">
                                Register Now <i class="fas fa-arrow-right"></i>
                            </a>
                            <a href="https://wa.me/?text=" id="planShareWaBtn" target="_blank" rel="noopener" class="btn btn-success fw-bold px-3 py-2" style="border-radius:12px;">
                                <i class="fab fa-whatsapp me-1"></i> Share With Classmates
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kerala All-District Local Internship Hubs -->
            <div class="rtx-districts-strip reveal" id="kerala-districts">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h3 class="h5 fw-bold text-dark mb-1"><i class="fas fa-map-marker-alt text-info me-1"></i> Internships Across <span style="color:#0284c7;">Ernakulam, Kozhikode</span> &amp; All 14 Kerala Districts</h3>
                        <p class="small text-secondary mb-0">Offline hands-on batches in Ernakulam &bull; Kozhikode hub &bull; Live 7 PM Google Meet &amp; college workshops statewide.</p>
                    </div>
                    <a href="kerala-internships" class="btn btn-sm btn-outline-primary fw-bold rounded-pill px-3">All 14 Districts &rarr;</a>
                </div>
                <div class="rtx-district-pills">
                    <?php foreach (rtxGetKeralaDistricts() as $dSlug => $dInfo):
                        $isPrimary = in_array($dSlug, ['ernakulam', 'kozhikode'], true);
                    ?>
                        <a href="internship-in-<?php echo htmlspecialchars($dSlug); ?>" class="rtx-district-pill<?php echo $isPrimary ? ' is-primary' : ''; ?>">
                            <i class="fas fa-location-arrow" style="font-size:0.68rem;"></i>
                            <?php echo htmlspecialchars($dInfo['name']); ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="rtx-faq-box reveal" id="faq">
                <div class="rtx-faq-header">
                    <div>
                        <h3>Frequently Asked <span>Questions</span></h3>
                        <p class="small text-info mb-0">Quick answers on KTU internships, activity points, May–June batches &amp; certifications</p>
                    </div>
                    <a href="internship_register.php" class="btn-rtx-primary">
                        Register Now <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
                <div class="rtx-faq-list">
                    <?php foreach (rtxDefaultFaqs() as $faqIdx => $faqItem): ?>
                        <div class="rtx-faq-item<?php echo $faqIdx === 0 ? ' is-open' : ''; ?>">
                            <button type="button" class="rtx-faq-btn" aria-expanded="<?php echo $faqIdx === 0 ? 'true' : 'false'; ?>">
                                <span><?php echo htmlspecialchars($faqItem['q']); ?></span>
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="rtx-faq-ans">
                                <?php echo htmlspecialchars($faqItem['a']); ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- Expandable Follow & Connect Box -->
    <?php $homePlatforms = require __DIR__ . '/includes/social_platforms_data.php'; ?>
    <section class="home-connect-section">
        <div class="container">
            <div class="connect-toggle-box" id="homeConnectBox">
                <button type="button" class="connect-toggle-trigger" id="homeConnectTrigger" aria-expanded="false" aria-controls="homeConnectBody">
                    <div class="connect-trigger-left">
                        <div class="connect-trigger-logo">
                            <img src="img/rtx.png?v=2" alt="Retechnox Logo">
                        </div>
                        <div class="connect-trigger-text">
                            <div class="connect-trigger-badge"><i class="fas fa-share-alt"></i> Official Platforms</div>
                            <h3>Follow &amp; Connect With <span>Retechnox</span></h3>
                        </div>
                    </div>
                    <div class="connect-trigger-right">
                        <div class="connect-mini-icons" aria-hidden="true">
                            <span><i class="fab fa-instagram"></i></span>
                            <span><i class="fab fa-linkedin-in"></i></span>
                            <span><i class="fab fa-whatsapp"></i></span>
                            <span><i class="fas fa-headset"></i></span>
                        </div>
                        <span class="connect-chevron" aria-hidden="true"><i class="fas fa-chevron-down"></i></span>
                    </div>
                </button>

                <div class="connect-expand-wrap" id="homeConnectBody">
                    <div class="connect-expand-inner">
                        <div class="connect-expand-content">
                            <p class="connect-expand-sub">
                                Never miss an internship slot, workshop poster, free webinar, or Campus Ambassador opening — stay connected across our official social channels.
                            </p>
                            <div class="home-connect-grid">
                                <?php foreach ($homePlatforms as $plat): ?>
                                    <a href="<?php echo htmlspecialchars($plat['url']); ?>" target="_blank" rel="noopener" class="home-connect-card">
                                        <div>
                                            <div class="home-connect-card-icon"><i class="<?php echo htmlspecialchars($plat['icon']); ?>"></i></div>
                                            <h5><?php echo htmlspecialchars($plat['title']); ?></h5>
                                            <div class="home-connect-handle"><?php echo htmlspecialchars($plat['handle']); ?></div>
                                            <p><?php echo htmlspecialchars($plat['desc']); ?></p>
                                        </div>
                                        <span class="home-connect-cta"><?php echo htmlspecialchars($plat['cta']); ?> <i class="fas fa-arrow-right"></i></span>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Compact Google & Student Reviews Strip -->
    <?php $homeReviews = require __DIR__ . '/includes/reviews_data.php'; ?>
    <section class="home-reviews-section">
        <div class="container">
            <div class="home-reviews-top">
                <div class="home-reviews-heading-wrap">
                    <span class="home-rating-pill">
                        4.9 / 5.0 <span class="stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></span>
                    </span>
                    <div>
                        <h3 class="home-reviews-title">Google &amp; <span>Website Reviews</span></h3>
                        <p class="home-reviews-sub">95% positive feedback across 22,000+ learners &bull; Check Retechnox Google Reviews</p>
                    </div>
                </div>
                <a href="https://www.google.com/search?q=Retechnox+Technologies+LLP+Google+Reviews" target="_blank" rel="noopener" class="btn-home-google">
                    <i class="fab fa-google"></i> Check Google Reviews <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="marquee-shell" data-marquee-shell="reviews">
            <div class="marquee-stage">
                <button type="button" class="marquee-edge-btn prev" data-marquee-prev aria-label="Scroll reviews backward"><i class="fas fa-chevron-left"></i></button>
                <div class="home-reviews-viewport" id="homeReviewsViewport" tabindex="0" aria-label="Student reviews horizontal scroller">
                    <div class="home-reviews-track" id="homeReviewsTrack">
                        <?php foreach ($homeReviews as $rev): ?>
                            <div class="home-review-card">
                                <div>
                                    <div class="home-review-top">
                                        <span class="home-review-badge"><i class="<?php echo htmlspecialchars($rev['icon']); ?>"></i> <?php echo htmlspecialchars($rev['source']); ?></span>
                                        <span class="home-review-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></span>
                                    </div>
                                    <p class="home-review-quote">"<?php echo htmlspecialchars($rev['quote']); ?>"</p>
                                </div>
                                <div class="home-review-author">
                                    <div class="home-review-avatar"><?php echo htmlspecialchars($rev['initials']); ?></div>
                                    <div>
                                        <strong><?php echo htmlspecialchars($rev['name']); ?></strong>
                                        <span><?php echo htmlspecialchars($rev['role']); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <button type="button" class="marquee-edge-btn next" data-marquee-next aria-label="Scroll reviews forward"><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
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
                            <li><a href="about.php"><i class="fas fa-chevron-right"></i> About Us</a></li>
                            <li><a href="all_internship.php"><i class="fas fa-chevron-right"></i> Internships</a></li>
                            <li><a href="all_tut.php"><i class="fas fa-chevron-right"></i> Tuitions</a></li>
                            <li><a href="all_work.php"><i class="fas fa-chevron-right"></i> Workshops &amp; Events</a></li>
                            <li><a href="master.php"><i class="fas fa-chevron-right"></i> Master Course</a></li>
                            <li><a href="kerala-internships"><i class="fas fa-chevron-right"></i> Kerala Districts</a></li>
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
                Copyright &copy; 2026 Retechnox Technologies LLP. All rights reserved.
            </div>
        </footer>
    </div>

<?php include __DIR__ . '/includes/social_modal.php'; ?>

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

        document.addEventListener('DOMContentLoaded', function () {
            // Lock mobile hero carousel height to tallest slide so slide changes never jump the page
            const heroCarousel = document.getElementById('carouselExample');
            const heroInner = heroCarousel ? heroCarousel.querySelector('.carousel-inner') : null;
            function syncHeroCarouselHeight() {
                if (!heroInner || heroInner.querySelector('.carousel-item-next, .carousel-item-prev')) return;
                const items = Array.from(heroInner.querySelectorAll('.carousel-item'));
                if (!items.length) return;

                if (window.innerWidth > 900) {
                    heroInner.style.height = '';
                    items.forEach(item => { item.style.minHeight = ''; });
                    return;
                }

                heroInner.style.height = '';
                items.forEach(item => { item.style.minHeight = ''; });

                let maxH = 0;
                items.forEach(item => {
                    const isVisible = item.classList.contains('active');
                    let prevStyles = null;
                    if (!isVisible) {
                        prevStyles = {
                            display: item.style.display,
                            position: item.style.position,
                            visibility: item.style.visibility,
                            width: item.style.width,
                            top: item.style.top,
                            left: item.style.left
                        };
                        item.style.display = 'block';
                        item.style.position = 'absolute';
                        item.style.visibility = 'hidden';
                        item.style.width = '100%';
                        item.style.top = '0';
                        item.style.left = '0';
                    }
                    const h = Math.ceil(item.getBoundingClientRect().height);
                    if (h > maxH) maxH = h;
                    if (prevStyles) {
                        item.style.display = prevStyles.display;
                        item.style.position = prevStyles.position;
                        item.style.visibility = prevStyles.visibility;
                        item.style.width = prevStyles.width;
                        item.style.top = prevStyles.top;
                        item.style.left = prevStyles.left;
                    }
                });

                if (maxH > 0) {
                    heroInner.style.height = maxH + 'px';
                    items.forEach(item => { item.style.minHeight = maxH + 'px'; });
                }
            }

            syncHeroCarouselHeight();
            if (document.fonts && document.fonts.ready) {
                document.fonts.ready.then(syncHeroCarouselHeight);
            }
            window.addEventListener('load', syncHeroCarouselHeight);
            let heroResizeTimer = null;
            window.addEventListener('resize', () => {
                clearTimeout(heroResizeTimer);
                heroResizeTimer = setTimeout(syncHeroCarouselHeight, 120);
            });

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

            // Interactive auto + manual (back/forward, drag, swipe) marquee controller
            function initInteractiveMarquee({ shellSelector, viewportId, trackId, speedPxPerSec }) {
                const shell = document.querySelector(shellSelector);
                const viewport = document.getElementById(viewportId);
                const track = document.getElementById(trackId);
                if (!shell || !viewport || !track || track.children.length === 0) return;

                const origItems = Array.from(track.children);
                const minUnitWidth = Math.max((viewport.clientWidth || window.innerWidth) * 1.25, 760);
                let cloneGuard = 0;
                while (track.scrollWidth < minUnitWidth && cloneGuard++ < 12) {
                    origItems.forEach(item => track.appendChild(item.cloneNode(true)));
                }
                const unitItems = Array.from(track.children);
                const unitCount = unitItems.length;
                for (let copy = 0; copy < 2; copy++) {
                    unitItems.forEach(item => track.appendChild(item.cloneNode(true)));
                }

                function getLoopWidth() {
                    const first = track.children[0];
                    const secondUnit = track.children[unitCount];
                    if (first && secondUnit) {
                        const w = secondUnit.offsetLeft - first.offsetLeft;
                        if (w > 0) return w;
                    }
                    return track.scrollWidth / 3;
                }

                function getItemStep() {
                    const first = track.children[0];
                    const second = track.children[1];
                    if (first && second) {
                        const s = second.offsetLeft - first.offsetLeft;
                        if (s > 0) return s;
                    }
                    return 300;
                }

                let loopWidth = getLoopWidth();
                let virtualScrollLeft = loopWidth;
                viewport.scrollLeft = virtualScrollLeft;

                let isPausedByUser = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
                let isHoverPaused = false;
                let isDragging = false;
                let isTouchActive = false;
                let pointerActive = false;
                let hasDragged = false;
                let dragStartX = 0;
                let dragStartScroll = 0;
                let suppressClickUntil = 0;
                let manualCooldownUntil = 0;
                let stepAnim = null;
                let scrollSettleTimer = null;

                function wrapPosition() {
                    if (loopWidth <= 0) return;
                    if (virtualScrollLeft >= loopWidth * 2) {
                        virtualScrollLeft -= loopWidth;
                        viewport.scrollLeft = virtualScrollLeft;
                    } else if (virtualScrollLeft < loopWidth * 0.45) {
                        virtualScrollLeft += loopWidth;
                        viewport.scrollLeft = virtualScrollLeft;
                    }
                }

                function normalizeIntoCenterBand() {
                    if (loopWidth <= 0) return;
                    while (virtualScrollLeft >= loopWidth * 1.5) {
                        virtualScrollLeft -= loopWidth;
                    }
                    while (virtualScrollLeft < loopWidth * 0.5) {
                        virtualScrollLeft += loopWidth;
                    }
                    viewport.scrollLeft = virtualScrollLeft;
                }

                function stepBy(direction) {
                    loopWidth = getLoopWidth();
                    if (loopWidth <= 0) return;

                    let remaining = 0;
                    if (stepAnim) {
                        remaining = stepAnim.targetX - virtualScrollLeft;
                    } else {
                        virtualScrollLeft = viewport.scrollLeft;
                    }

                    normalizeIntoCenterBand();
                    const step = getItemStep();
                    const clampedRemaining = Math.max(-step * 3, Math.min(step * 3, remaining));
                    let targetX = virtualScrollLeft + clampedRemaining + direction * step;
                    const maxSafe = Math.max(0, track.scrollWidth - viewport.clientWidth - 4);
                    targetX = Math.max(4, Math.min(maxSafe, targetX));

                    stepAnim = {
                        startX: virtualScrollLeft,
                        targetX: targetX,
                        startTime: performance.now(),
                        duration: 340
                    };
                    manualCooldownUntil = performance.now() + 1800;
                }

                shell.querySelectorAll('[data-marquee-prev]').forEach(btn => {
                    btn.addEventListener('click', () => stepBy(-1));
                });
                shell.querySelectorAll('[data-marquee-next]').forEach(btn => {
                    btn.addEventListener('click', () => stepBy(1));
                });

                shell.addEventListener('keydown', (e) => {
                    if (e.key === 'ArrowLeft') {
                        e.preventDefault();
                        stepBy(-1);
                    } else if (e.key === 'ArrowRight') {
                        e.preventDefault();
                        stepBy(1);
                    }
                });

                viewport.addEventListener('mouseenter', () => { isHoverPaused = true; });
                viewport.addEventListener('mouseleave', () => { isHoverPaused = false; });

                viewport.addEventListener('pointerdown', (e) => {
                    if (e.pointerType !== 'mouse' || e.button !== 0) return;
                    pointerActive = true;
                    hasDragged = false;
                    dragStartX = e.clientX;
                    dragStartScroll = viewport.scrollLeft;
                });

                window.addEventListener('pointermove', (e) => {
                    if (!pointerActive) return;
                    const dx = e.clientX - dragStartX;
                    if (!hasDragged && Math.abs(dx) > 5) {
                        hasDragged = true;
                        isDragging = true;
                        stepAnim = null;
                        viewport.classList.add('is-dragging');
                    }
                    if (!isDragging) return;

                    let nextX = dragStartScroll - dx;
                    if (loopWidth > 0) {
                        if (nextX < loopWidth * 0.35) {
                            dragStartScroll += loopWidth;
                            nextX += loopWidth;
                        } else if (nextX > loopWidth * 1.65) {
                            dragStartScroll -= loopWidth;
                            nextX -= loopWidth;
                        }
                    }
                    virtualScrollLeft = nextX;
                    viewport.scrollLeft = nextX;
                });

                function endPointerDrag() {
                    if (!pointerActive) return;
                    pointerActive = false;
                    if (isDragging) {
                        isDragging = false;
                        viewport.classList.remove('is-dragging');
                        suppressClickUntil = performance.now() + 140;
                        manualCooldownUntil = performance.now() + 1800;
                    }
                }
                window.addEventListener('pointerup', endPointerDrag);
                window.addEventListener('pointercancel', endPointerDrag);

                viewport.addEventListener('click', (e) => {
                    if (performance.now() < suppressClickUntil) {
                        e.preventDefault();
                        e.stopPropagation();
                    }
                }, true);

                viewport.addEventListener('touchstart', () => {
                    isTouchActive = true;
                    stepAnim = null;
                    clearTimeout(scrollSettleTimer);
                }, { passive: true });

                viewport.addEventListener('touchend', () => {
                    isTouchActive = false;
                    manualCooldownUntil = performance.now() + 1800;
                    clearTimeout(scrollSettleTimer);
                    scrollSettleTimer = setTimeout(() => {
                        virtualScrollLeft = viewport.scrollLeft;
                        wrapPosition();
                    }, 180);
                }, { passive: true });

                viewport.addEventListener('touchcancel', () => {
                    isTouchActive = false;
                    manualCooldownUntil = performance.now() + 1800;
                }, { passive: true });

                viewport.addEventListener('wheel', (e) => {
                    if (Math.abs(e.deltaX) > Math.abs(e.deltaY)) {
                        stepAnim = null;
                        manualCooldownUntil = performance.now() + 1400;
                    } else if (e.shiftKey && Math.abs(e.deltaY) > 0) {
                        e.preventDefault();
                        stepAnim = null;
                        viewport.scrollLeft += e.deltaY;
                        virtualScrollLeft = viewport.scrollLeft;
                        wrapPosition();
                        manualCooldownUntil = performance.now() + 1400;
                    }
                }, { passive: false });

                viewport.addEventListener('scroll', () => {
                    if (isDragging || stepAnim) return;
                    if (Math.abs(viewport.scrollLeft - virtualScrollLeft) > 1.5) {
                        virtualScrollLeft = viewport.scrollLeft;
                        if (!isTouchActive) {
                            clearTimeout(scrollSettleTimer);
                            scrollSettleTimer = setTimeout(() => {
                                wrapPosition();
                            }, 120);
                        }
                    }
                }, { passive: true });

                window.addEventListener('resize', () => {
                    loopWidth = getLoopWidth();
                    wrapPosition();
                });

                let isVisibleInViewport = true;
                let rafId = null;
                let lastTs = performance.now();

                function tick(now) {
                    rafId = null;
                    if (!isVisibleInViewport || document.hidden) return;
                    const dt = Math.min(0.05, (now - lastTs) / 1000);
                    lastTs = now;

                    if (stepAnim) {
                        const t = Math.min(1, (now - stepAnim.startTime) / stepAnim.duration);
                        const eased = 1 - Math.pow(1 - t, 3);
                        virtualScrollLeft = stepAnim.startX + (stepAnim.targetX - stepAnim.startX) * eased;
                        viewport.scrollLeft = virtualScrollLeft;
                        if (t >= 1) {
                            stepAnim = null;
                            wrapPosition();
                        }
                    } else if (!isPausedByUser && !isHoverPaused && !isDragging && !isTouchActive && now >= manualCooldownUntil) {
                        virtualScrollLeft += speedPxPerSec * dt;
                        viewport.scrollLeft = virtualScrollLeft;
                        wrapPosition();
                    }

                    rafId = requestAnimationFrame(tick);
                }

                function ensureMarqueeRunning() {
                    if (rafId === null && isVisibleInViewport && !document.hidden) {
                        lastTs = performance.now();
                        rafId = requestAnimationFrame(tick);
                    }
                }

                if ('IntersectionObserver' in window) {
                    const io = new IntersectionObserver((entries) => {
                        isVisibleInViewport = entries.some(entry => entry.isIntersecting);
                        if (isVisibleInViewport) {
                            ensureMarqueeRunning();
                        } else if (rafId !== null) {
                            cancelAnimationFrame(rafId);
                            rafId = null;
                        }
                    }, { rootMargin: '120px 0px' });
                    io.observe(shell);
                }

                document.addEventListener('visibilitychange', () => {
                    if (!document.hidden && isVisibleInViewport) {
                        ensureMarqueeRunning();
                    } else if (document.hidden && rafId !== null) {
                        cancelAnimationFrame(rafId);
                        rafId = null;
                    }
                });

                ensureMarqueeRunning();
            }

            initInteractiveMarquee({
                shellSelector: '[data-marquee-shell="internships"]',
                viewportId: 'internshipsViewport',
                trackId: 'internshipsTrack',
                speedPxPerSec: 54
            });

            initInteractiveMarquee({
                shellSelector: '[data-marquee-shell="gallery"]',
                viewportId: 'studentGallery',
                trackId: 'imageTrack',
                speedPxPerSec: 60
            });

            initInteractiveMarquee({
                shellSelector: '[data-marquee-shell="reviews"]',
                viewportId: 'homeReviewsViewport',
                trackId: 'homeReviewsTrack',
                speedPxPerSec: 44
            });

            // Expandable Follow & Connect Official Platforms box
            const homeConnectBox = document.getElementById('homeConnectBox');
            const homeConnectTrigger = document.getElementById('homeConnectTrigger');
            if (homeConnectBox && homeConnectTrigger) {
                homeConnectTrigger.addEventListener('click', function () {
                    const isOpen = homeConnectBox.classList.toggle('is-open');
                    homeConnectTrigger.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                });
            }

            // Interactive FAQ Accordion
            document.querySelectorAll('.rtx-faq-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const item = btn.closest('.rtx-faq-item');
                    if (!item) return;
                    const isOpen = item.classList.toggle('is-open');
                    btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
                });
            });

            // Interactive KTU Track & Activity Points Planner
            const plannerState = { branch: 'cse', goal: 'ktu', mode: 'online' };
            const branchTracksMap = {
                cse: {
                    label: 'CSE / IT / AI',
                    tracks: [
                        ['Full Stack Development', 'all_internship.php?q=Full+Stack'],
                        ['AI, ML & Data Science', 'all_internship.php?q=AI'],
                        ['Cybersecurity & Ethical Hacking', 'all_internship.php?q=Cybersecurity'],
                        ['Python & C Programming', 'all_internship.php?q=Python']
                    ]
                },
                ece: {
                    label: 'ECE / EEE / Robotics',
                    tracks: [
                        ['IoT & Embedded System', 'all_internship.php?q=IoT'],
                        ['AI & Robotics', 'all_internship.php?q=Robotics'],
                        ['Python Programming', 'all_internship.php?q=Python']
                    ]
                },
                mech: {
                    label: 'Civil / Mechanical',
                    tracks: [
                        ['AutoCAD & BIM', 'all_internship.php?q=AutoCAD'],
                        ['IoT & Automation', 'all_internship.php?q=IoT'],
                        ['3D Design & Robotics', 'all_internship.php?q=Robotics']
                    ]
                },
                design: {
                    label: 'UI/UX / Game / Creative',
                    tracks: [
                        ['UI/UX & Web Design', 'all_internship.php?q=UI%2FUX'],
                        ['3D Game Development', 'all_internship.php?q=Game'],
                        ['AR & VR Development', 'all_internship.php?q=VR'],
                        ['Flutter App Dev', 'all_internship.php?q=Flutter']
                    ]
                }
            };

            function renderPlannerRecommendation() {
                const bInfo = branchTracksMap[plannerState.branch] || branchTracksMap.cse;
                const badgeEl = document.getElementById('planRecBadge');
                const titleEl = document.getElementById('planRecTitle');
                const descEl = document.getElementById('planRecDesc');
                const tracksEl = document.getElementById('planRecTracks');
                const primaryBtn = document.getElementById('planPrimaryBtn');
                const shareBtn = document.getElementById('planShareWaBtn');
                if (!titleEl || !descEl || !tracksEl || !primaryBtn || !shareBtn) return;

                let modeNote = plannerState.mode === 'offline'
                    ? 'Offline hands-on batch in Ernakulam (Batch 1 & Batch 2).'
                    : (plannerState.mode === 'group'
                        ? 'Group Discount Plan (8–10+ friends from your class) with priority slot booking.'
                        : 'Live Google Meet sessions after 7:00 PM — zero clash with college classes.');

                let goalUrl = 'internship_register.php?mode=' + (plannerState.mode === 'offline' ? 'offline' : 'online');
                let goalCta = 'Register Now';
                let badgeText = 'ISO & MSME Certified Pack';
                let goalDesc = '';

                if (plannerState.goal === 'ktu') {
                    badgeText = '3-Certificate KTU Activity Points Pack';
                    goalDesc = '1-Week Internship + Workshop + Quiz (3 verified ISO & MSME certificates from ₹799) ideal for KTU Activity Points. ' + modeNote;
                } else if (plannerState.goal === 'summer') {
                    badgeText = 'May–June & Winter Live Schedules';
                    goalDesc = 'Check live batch dates, countdown timers, and seat availability for upcoming summer/winter cohorts. ' + modeNote;
                    goalUrl = 'upcoming_events.php';
                    goalCta = 'Check Live Dates';
                } else if (plannerState.goal === 'master') {
                    badgeText = '1–3 Month Career Master Course';
                    goalDesc = 'Deep mentor-guided specialization with real-world capstone projects, portfolio review, and placement prep. ' + modeNote;
                    goalUrl = 'master.php';
                    goalCta = 'Explore Master Courses';
                } else {
                    badgeText = 'Live + Recorded KTU Tuitions';
                    goalDesc = 'Focused university exam preparation with live doubt clearing and recorded revision sessions. ' + modeNote;
                    goalUrl = 'all_tut.php';
                    goalCta = 'View Tuition Batches';
                }

                if (badgeEl) badgeEl.innerHTML = '<i class="fas fa-certificate"></i> ' + badgeText;
                titleEl.textContent = 'Recommended for ' + bInfo.label;
                descEl.textContent = goalDesc;
                primaryBtn.href = goalUrl;
                primaryBtn.innerHTML = goalCta + ' <i class="fas fa-arrow-right"></i>';

                tracksEl.innerHTML = '';
                bInfo.tracks.forEach(([tName, tHref]) => {
                    const a = document.createElement('a');
                    a.href = tHref;
                    a.className = 'rtx-planner-track-link';
                    a.innerHTML = '<i class="fas fa-chevron-right me-1"></i>' + tName;
                    tracksEl.appendChild(a);
                });

                const waText = `Hey! Check Retechnox Technologies LLP (ISO Certified & MSME Registered) for ${bInfo.label} — ${badgeText}. We can join together (${modeNote}) 👉 https://retechnox.in/all_internship.php`;
                shareBtn.href = 'https://wa.me/?text=' + encodeURIComponent(waText);
            }

            document.querySelectorAll('.rtx-planner-pills').forEach(group => {
                const key = group.getAttribute('data-plan-group');
                group.querySelectorAll('.rtx-plan-pill').forEach(btn => {
                    btn.addEventListener('click', () => {
                        group.querySelectorAll('.rtx-plan-pill').forEach(b => b.classList.remove('active'));
                        btn.classList.add('active');
                        if (key) plannerState[key] = btn.getAttribute('data-val') || '';
                        renderPlannerRecommendation();
                    });
                });
            });
            renderPlannerRecommendation();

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
<?php include __DIR__ . '/includes/nav_loader.php'; ?>
</body>

</html>
