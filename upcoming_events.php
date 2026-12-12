<?php
date_default_timezone_set('Asia/Kolkata');
include 'db.php';

// Ensure upcoming_events table exists so the page renders cleanly even before first admin post
$pdo->exec("
    CREATE TABLE IF NOT EXISTS upcoming_events (
        id INT AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        category VARCHAR(100) NOT NULL DEFAULT 'Workshop',
        description TEXT NOT NULL,
        event_datetime DATETIME NOT NULL,
        venue_mode VARCHAR(150) DEFAULT 'Online / Offline',
        available_seats INT NOT NULL DEFAULT 0,
        payment_plans TEXT DEFAULT NULL,
        poster_image VARCHAR(255) DEFAULT NULL,
        poster_data MEDIUMTEXT DEFAULT NULL,
        register_link VARCHAR(500) DEFAULT NULL,
        status ENUM('open', 'closed') NOT NULL DEFAULT 'open',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

$hasPaymentPlansCol = $pdo->query("SHOW COLUMNS FROM upcoming_events LIKE 'payment_plans'")->fetch();
if (!$hasPaymentPlansCol) {
    $pdo->exec("ALTER TABLE upcoming_events ADD COLUMN payment_plans TEXT DEFAULT NULL AFTER available_seats");
}

function decodeEventPlans(?string $raw): array
{
    if (!$raw) {
        return [];
    }
    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        return [];
    }
    return array_values(array_filter($decoded, function ($item) {
        return is_array($item) && (trim((string)($item['label'] ?? '')) !== '' || trim((string)($item['amount'] ?? '')) !== '');
    }));
}

$stmt = $pdo->query("
    SELECT * FROM upcoming_events
    ORDER BY FIELD(status, 'open', 'closed'), event_datetime ASC
");
$events = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upcoming Events &amp; Program Dates | Retechnox</title>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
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
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #ffffff;
            color: var(--rtx-white);
            margin: 0;
            position: relative;
            overflow-x: hidden;
        }

        /* Modern Web-Designer Light-Blue Shapeless & Geometric Backdrop on White */
        .rtx-bg-decor {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .bg-blob {
            position: absolute;
            border-radius: 58% 42% 65% 35% / 43% 57% 43% 57%;
            pointer-events: none;
        }

        .bg-blob-1 {
            width: 540px;
            height: 520px;
            top: -120px;
            left: -130px;
            background: radial-gradient(circle at 45% 45%, rgba(56, 189, 248, 0.34) 0%, rgba(186, 230, 253, 0.38) 55%, rgba(255, 255, 255, 0) 78%);
            animation: bgDriftA 13s ease-in-out infinite alternate;
        }

        .bg-blob-2 {
            width: 620px;
            height: 580px;
            top: 22%;
            right: -180px;
            background: radial-gradient(circle at 45% 45%, rgba(14, 165, 233, 0.26) 0%, rgba(186, 230, 253, 0.32) 52%, rgba(255, 255, 255, 0) 76%);
            animation: bgDriftB 15s ease-in-out infinite alternate;
        }

        .bg-blob-3 {
            width: 520px;
            height: 460px;
            bottom: -140px;
            left: 12%;
            background: radial-gradient(circle at 50% 50%, rgba(56, 189, 248, 0.28) 0%, rgba(224, 242, 254, 0.4) 55%, rgba(255, 255, 255, 0) 80%);
            animation: bgDriftA 16s ease-in-out infinite alternate-reverse;
        }

        .bg-shape-ring {
            position: absolute;
            border-radius: 50%;
            border: 2.5px solid rgba(14, 165, 233, 0.22);
        }

        .bg-ring-1 {
            width: 240px;
            height: 240px;
            top: 15%;
            left: 4%;
            border-style: dashed;
            animation: bgSpinSlow 38s linear infinite;
        }

        .bg-ring-2 {
            width: 310px;
            height: 310px;
            bottom: 14%;
            right: 5%;
            border-color: rgba(56, 189, 248, 0.26);
        }

        .bg-squircle {
            position: absolute;
            border-radius: 36px;
            background: linear-gradient(135deg, rgba(186, 230, 253, 0.42), rgba(224, 242, 254, 0.2));
            border: 1.5px solid rgba(56, 189, 248, 0.28);
            transform: rotate(22deg);
        }

        .bg-sq-1 {
            width: 150px;
            height: 150px;
            top: 48%;
            left: 6%;
            animation: bgDriftB 11s ease-in-out infinite alternate;
        }

        .bg-sq-2 {
            width: 190px;
            height: 110px;
            border-radius: 999px;
            top: 18%;
            right: 7%;
            transform: rotate(-26deg);
            animation: bgDriftA 12s ease-in-out infinite alternate;
        }

        .bg-wave-svg {
            position: absolute;
            left: 0;
            width: 100%;
            height: auto;
            opacity: 0.72;
        }

        .bg-wave-top {
            top: 56px;
        }

        .bg-wave-bottom {
            bottom: 0;
            transform: rotate(180deg);
        }

        @keyframes bgDriftA {
            0% { transform: translate(0px, 0px) scale(1); }
            100% { transform: translate(22px, -18px) scale(1.06); }
        }

        @keyframes bgDriftB {
            0% { transform: translate(0px, 0px) rotate(18deg); }
            100% { transform: translate(-20px, 20px) rotate(28deg); }
        }

        @keyframes bgSpinSlow {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }

        .events-hero,
        .events-section,
        .footer {
            position: relative;
            z-index: 2;
        }

        a, button, .btn, .filter-btn, .poster-wrap {
            touch-action: manipulation;
        }

        /* Navbar */
        .navbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 40px;
            background-color: #ffffff;
            border-bottom: 1px solid rgba(12, 29, 51, 0.08);
            box-shadow: 0 4px 18px rgba(5, 10, 20, 0.08);
            position: sticky;
            top: 0;
            z-index: 100;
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
        }

        .rtx-brand-mark img {
            height: 34px;
            width: auto;
            display: block;
            object-fit: contain;
        }

        .rtx-brand-name {
            color: #0c1d33;
            font-weight: 800;
            font-size: 1.25rem;
            letter-spacing: 0.4px;
            display: block;
            line-height: 1.05;
        }

        .rtx-brand-sub {
            color: #0ea5e9;
            font-size: 0.65rem;
            font-weight: 700;
            letter-spacing: 1.4px;
            text-transform: uppercase;
            display: block;
            margin-top: 2px;
        }

        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #0c1d33;
            font-weight: 600;
            transition: color 0.25s;
        }

        .nav-links a:hover,
        .nav-links a.active-link {
            color: #0ea5e9;
        }

        .nav-toggle,
        .overlay {
            display: none;
        }

        .overlay-content {
            position: relative;
            top: 50%;
            transform: translateY(-50%);
            text-align: center;
            color: #ffffff;
        }

        .overlay-content a {
            display: block;
            font-size: 1.8em;
            color: #ffffff;
            margin: 12px 0;
            text-decoration: none;
        }

        .overlay-content a:hover {
            color: var(--rtx-light-blue);
        }

        .close-btn {
            position: absolute;
            top: 20px;
            right: 30px;
            font-size: 2em;
            color: #ffffff;
            cursor: pointer;
        }

        .social-icons-mobile {
            display: none;
        }

        @media (max-width: 1090px) {
            .navbar {
                padding: 10px 16px;
            }
            .nav-links {
                display: none;
            }
            .nav-toggle {
                display: block;
                font-size: 1.5em;
                cursor: pointer;
                color: #0c1d33;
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
            }
            .overlay {
                display: block;
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 0;
                background: rgba(5, 10, 20, 0.96);
                overflow: hidden;
                z-index: 999;
                transition: height 0.4s ease;
            }
            .overlay-content .social-icons-mobile {
                margin-top: 20px;
                display: flex;
                gap: 20px;
                justify-content: center;
            }
            .overlay-content .social-icons-mobile a {
                font-size: 1.5em;
                display: inline-block;
            }
        }

        @media (max-width: 800px) {
            .navbar-brand img {
                scale: 2;
            }
        }

        /* Hero Section — Heading Inside Dark Blue Check-Grid Showcase Box on White Light-Blue Pattern Page */
        .events-hero {
            background: transparent;
            padding: 36px 16px 24px;
            text-align: center;
        }

        .events-hero-box {
            position: relative;
            background-color: #0c1d33;
            background-image:
                linear-gradient(rgba(56, 189, 248, 0.09) 1px, transparent 1px),
                linear-gradient(90deg, rgba(56, 189, 248, 0.09) 1px, transparent 1px),
                radial-gradient(circle at top right, rgba(56, 189, 248, 0.2), transparent 52%);
            background-size: 32px 32px, 32px 32px, 100% 100%;
            border: 1.5px solid rgba(56, 189, 248, 0.35);
            border-radius: 22px;
            padding: 46px 28px 40px;
            box-shadow: 0 20px 48px rgba(0, 0, 0, 0.5);
            overflow: hidden;
        }

        .hero-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 16px;
            border-radius: 999px;
            background: rgba(5, 10, 20, 0.65);
            border: 1px solid rgba(56, 189, 248, 0.45);
            color: var(--rtx-light-blue);
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 18px;
        }

        .events-hero h1 {
            font-size: clamp(1.9rem, 4vw, 3rem);
            font-weight: 800;
            color: var(--rtx-white);
            margin-bottom: 14px;
            line-height: 1.2;
        }

        .events-hero h1 span {
            color: var(--rtx-light-blue);
        }

        .events-hero p {
            max-width: 780px;
            margin: 0 auto 26px;
            color: #cbd5e1;
            font-size: 1rem;
            line-height: 1.75;
        }

        /* Filter Tabs */
        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin-top: 8px;
        }

        .filter-btn {
            background-color: rgba(5, 10, 20, 0.72);
            color: #e2e8f0;
            border: 1px solid rgba(56, 189, 248, 0.35);
            border-radius: 999px;
            padding: 8px 20px;
            font-size: 0.88rem;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.25s ease;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background-color: var(--rtx-light-blue);
            color: var(--rtx-black);
            border-color: var(--rtx-light-blue);
            font-weight: 700;
        }

        /* Events Grid & Dark Blue Cards on White Light-Blue Pattern Page */
        .events-section {
            padding: 36px 0 80px;
            background: transparent;
        }

        .event-card {
            background: linear-gradient(180deg, #0c1d33 0%, #081220 100%);
            border: 1px solid rgba(56, 189, 248, 0.28);
            border-radius: 18px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: 0 14px 35px rgba(0, 0, 0, 0.45);
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .event-card:hover {
            transform: translateY(-6px);
            border-color: var(--rtx-light-blue);
            box-shadow: 0 20px 45px rgba(14, 165, 233, 0.22);
        }

        .event-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 12px 14px 10px;
            background: #071222;
            border-bottom: 1px solid rgba(56, 189, 248, 0.16);
        }

        .poster-wrap {
            position: relative;
            background-color: #071222;
            padding: 10px 12px 6px;
            overflow: hidden;
            cursor: pointer;
            text-align: right;
        }

        .poster-wrap img {
            width: 100%;
            height: auto;
            max-height: 360px;
            object-fit: contain;
            display: block;
            border-radius: 10px;
            background: #ffffff;
            transition: transform 0.3s ease;
        }

        .poster-wrap:hover img {
            transform: scale(1.02);
        }

        .poster-zoom-hint {
            margin-top: 6px;
            background: rgba(5, 10, 20, 0.86);
            color: var(--rtx-light-blue);
            border: 1px solid rgba(56, 189, 248, 0.4);
            border-radius: 999px;
            padding: 3px 10px;
            font-size: 0.7rem;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .event-badge-cat {
            background: rgba(56, 189, 248, 0.14);
            color: var(--rtx-light-blue);
            border: 1px solid rgba(56, 189, 248, 0.5);
            padding: 4px 11px;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            white-space: nowrap;
        }

        .event-badge-seats {
            padding: 4px 11px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
            white-space: nowrap;
        }

        .seats-open {
            background: #e0f2fe;
            color: #0c1d33;
        }

        .seats-low {
            background: var(--rtx-light-blue);
            color: #050a14;
        }

        .seats-closed {
            background: #1e293b;
            color: #cbd5e1;
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        .event-body {
            padding: 16px 18px 18px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .event-title {
            font-size: 1.06rem;
            font-weight: 700;
            color: var(--rtx-white);
            margin-bottom: 8px;
            line-height: 1.35;
        }

        .event-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px 14px;
            margin-bottom: 12px;
            font-size: 0.82rem;
            color: #cbd5e1;
        }

        .event-meta i {
            color: var(--rtx-light-blue);
            width: 16px;
        }

        /* Compact Countdown Timer */
        .countdown-box {
            background-color: #050a14;
            border: 1px solid rgba(56, 189, 248, 0.3);
            border-radius: 10px;
            padding: 9px 8px;
            margin-bottom: 12px;
        }

        .countdown-label {
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.9px;
            color: var(--rtx-light-blue);
            text-align: center;
            margin-bottom: 6px;
            font-weight: 600;
        }

        .countdown-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 6px;
            text-align: center;
        }

        .time-unit {
            background-color: var(--rtx-navy);
            border: 1px solid rgba(56, 189, 248, 0.2);
            border-radius: 7px;
            padding: 5px 3px;
        }

        .time-unit .num {
            display: block;
            font-size: 1rem;
            font-weight: 700;
            color: var(--rtx-white);
            line-height: 1.15;
        }

        .time-unit .lbl {
            display: block;
            font-size: 0.6rem;
            color: #93c5fd;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .event-desc-preview {
            color: #cbd5e1;
            font-size: 0.84rem;
            line-height: 1.55;
            margin-bottom: 12px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Full-Text Payment Boxes inside Dark Blue Card */
        .payment-mini-grid {
            display: flex;
            flex-direction: column;
            gap: 7px;
            margin-bottom: 12px;
        }

        .payment-mini-box {
            background: rgba(5, 10, 20, 0.72);
            border: 1px solid rgba(56, 189, 248, 0.32);
            border-radius: 10px;
            padding: 8px 12px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .payment-mini-label {
            font-size: 0.78rem;
            color: #e2e8f0;
            line-height: 1.35;
            white-space: normal;
            word-break: break-word;
            flex: 1;
        }

        .payment-mini-price {
            font-size: 0.95rem;
            font-weight: 800;
            color: var(--rtx-light-blue);
            white-space: nowrap;
            flex-shrink: 0;
        }

        .seats-bar-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: rgba(19, 47, 81, 0.6);
            border: 1px solid rgba(56, 189, 248, 0.25);
            border-radius: 10px;
            padding: 7px 12px;
            margin-top: auto;
            margin-bottom: 12px;
            font-size: 0.82rem;
            color: #e2e8f0;
        }

        .seats-bar-row strong {
            color: var(--rtx-light-blue);
        }

        .event-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
        }

        .btn-details {
            flex: 1 1 100%;
            background: #ffffff;
            border: 1px solid #ffffff;
            color: #050a14;
            font-weight: 700;
            font-size: 0.86rem;
            padding: 9px 14px;
            border-radius: 10px;
            cursor: pointer;
            text-align: center;
            transition: all 0.22s ease;
        }

        .btn-details:hover {
            background: var(--rtx-light-blue);
            border-color: var(--rtx-light-blue);
            color: #050a14;
        }

        .btn-register {
            flex: 1;
            background: linear-gradient(135deg, #0ea5e9, #132f51);
            border: 1px solid #38bdf8;
            color: #ffffff;
            font-weight: 600;
            font-size: 0.86rem;
            padding: 9px 12px;
            border-radius: 10px;
            text-align: center;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .btn-register:hover {
            background: var(--rtx-light-blue);
            color: var(--rtx-black);
        }

        .btn-register.disabled {
            background: #1e293b;
            border-color: #475569;
            color: #94a3b8;
            pointer-events: none;
        }

        .btn-share {
            background-color: #050a14;
            border: 1px solid rgba(56, 189, 248, 0.45);
            color: var(--rtx-light-blue);
            font-weight: 600;
            font-size: 0.86rem;
            padding: 9px 13px;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.25s ease;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-share:hover {
            background-color: var(--rtx-light-blue);
            color: var(--rtx-black);
        }

        /* Big Full-Page Details Modal — Matching Dark Blue Theme */
        .details-fullscreen-modal .modal-content {
            background: linear-gradient(180deg, #071222 0%, #050a14 100%);
            color: var(--rtx-white);
            border: none;
            border-radius: 0;
            min-height: 100vh;
        }

        .details-topbar {
            background: rgba(12, 29, 51, 0.96);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(56, 189, 248, 0.28);
            padding: 14px 20px;
            position: sticky;
            top: 0;
            z-index: 20;
        }

        .details-poster-box {
            background: #0c1d33;
            border: 1px solid rgba(56, 189, 248, 0.3);
            border-radius: 16px;
            padding: 14px;
            text-align: center;
        }

        .details-poster-box img {
            width: 100%;
            height: auto;
            max-height: 540px;
            object-fit: contain;
            border-radius: 10px;
            background: #ffffff;
            cursor: pointer;
        }

        .details-info-panel {
            background: rgba(12, 29, 51, 0.78);
            border: 1px solid rgba(56, 189, 248, 0.26);
            border-radius: 16px;
            padding: 24px;
        }

        .details-plan-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 12px;
        }

        .details-plan-card {
            background: #050a14;
            border: 1.5px solid rgba(56, 189, 248, 0.35);
            border-radius: 12px;
            padding: 14px 16px;
            cursor: pointer;
            transition: transform 0.2s ease, border-color 0.2s ease, background 0.2s ease;
        }

        .details-plan-card:hover,
        .details-plan-card.selected {
            border-color: var(--rtx-light-blue);
            background: rgba(14, 165, 233, 0.16);
            transform: translateY(-2px);
        }

        .details-plan-card .plan-title {
            font-size: 0.85rem;
            font-weight: 600;
            color: #e2e8f0;
            margin-bottom: 4px;
        }

        .details-plan-card .plan-price {
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--rtx-light-blue);
        }

        .details-full-desc {
            color: #e2e8f0;
            font-size: 0.96rem;
            line-height: 1.85;
            white-space: normal;
        }

        .empty-state {
            background: var(--rtx-dark-blue);
            border: 1px dashed rgba(56, 189, 248, 0.4);
            border-radius: 16px;
            padding: 50px 20px;
            text-align: center;
            color: var(--rtx-white);
        }

        /* Modals */
        .modal-content {
            background-color: var(--rtx-dark-blue);
            color: var(--rtx-white);
            border: 1px solid rgba(56, 189, 248, 0.35);
            border-radius: 16px;
        }

        /* Footer */
        .footer {
            background: linear-gradient(180deg, #0c1d33 0%, #050a14 100%);
            padding: 48px 0 0;
            border-top: 2px solid #0ea5e9;
        }

        .footer-logo-card {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
        }

        .footer-logo-card img {
            height: 34px;
            width: auto;
            display: block;
            filter: drop-shadow(0 6px 16px rgba(56, 189, 248, 0.25));
        }

        .footer-logo-card span {
            color: #ffffff;
            font-weight: 800;
            font-size: 1.2rem;
            letter-spacing: 0.5px;
        }

        .footer-col h4 {
            font-size: 0.96rem;
            color: #ffffff;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 24px;
            font-weight: 700;
            position: relative;
        }

        .footer-col h4::before {
            content: '';
            position: absolute;
            left: 0;
            bottom: -8px;
            background: linear-gradient(90deg, #38bdf8, #0ea5e9);
            height: 2.5px;
            width: 40px;
        }

        .footer ul {
            list-style: none;
            padding-left: 0;
        }

        .footer-col ul li:not(:last-child) {
            margin-bottom: 10px;
        }

        .footer-col ul li a {
            font-size: 15px;
            color: #cbd5e1;
            text-decoration: none;
            display: block;
            transition: all 0.25s ease;
        }

        .footer-col ul li a:hover {
            color: #38bdf8;
            padding-left: 6px;
        }

        .footer-col .social-links a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 42px;
            width: 42px;
            background-color: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(56, 189, 248, 0.3);
            margin: 0 10px 10px 0;
            border-radius: 12px;
            color: #ffffff;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .footer-col .social-links a:hover {
            color: #050a14;
            background-color: #38bdf8;
            transform: translateY(-2px);
        }

        /* ================= MOBILE PHONE VIEW TUNING (ONLY <= 767px) ================= */
        @media (max-width: 767px) {
            .events-hero {
                padding: 14px 8px 10px;
            }
            .events-hero-box {
                padding: 18px 14px 16px;
                border-radius: 16px;
            }
            .hero-pill {
                font-size: 0.65rem;
                padding: 4px 11px;
                margin-bottom: 10px;
                letter-spacing: 0.6px;
            }
            .events-hero h1 {
                font-size: 1.38rem;
                line-height: 1.25;
                margin-bottom: 8px;
            }
            .events-hero p {
                font-size: 0.8rem;
                line-height: 1.5;
                margin-bottom: 14px;
            }
            .filter-bar {
                flex-wrap: nowrap;
                overflow-x: auto;
                justify-content: flex-start;
                gap: 7px;
                padding-bottom: 4px;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
            }
            .filter-bar::-webkit-scrollbar {
                display: none;
            }
            .filter-btn {
                padding: 6px 13px;
                font-size: 0.76rem;
                white-space: nowrap;
                flex-shrink: 0;
            }

            .events-section {
                padding: 12px 0 48px;
            }
            .event-card {
                border-radius: 15px;
            }
            .event-card-top {
                padding: 8px 12px;
            }
            .event-badge-cat,
            .event-badge-seats {
                font-size: 0.64rem;
                padding: 3px 9px;
            }
            .poster-wrap {
                padding: 8px 10px 4px;
            }
            .poster-wrap img {
                max-height: 240px;
                border-radius: 8px;
            }
            .poster-zoom-hint {
                font-size: 0.64rem;
                padding: 2px 8px;
                margin-top: 4px;
            }
            .event-body {
                padding: 12px 14px 14px;
            }
            .event-title {
                font-size: 0.94rem;
                line-height: 1.32;
                margin-bottom: 6px;
            }
            .event-meta {
                font-size: 0.75rem;
                gap: 4px 10px;
                margin-bottom: 8px;
            }
            .countdown-box {
                padding: 7px 6px;
                margin-bottom: 9px;
            }
            .countdown-label {
                font-size: 0.6rem;
                margin-bottom: 4px;
            }
            .countdown-grid {
                gap: 5px;
            }
            .time-unit {
                padding: 4px 2px;
            }
            .time-unit .num {
                font-size: 0.88rem;
            }
            .time-unit .lbl {
                font-size: 0.54rem;
            }
            .event-desc-preview {
                font-size: 0.78rem;
                line-height: 1.45;
                margin-bottom: 9px;
            }
            .payment-mini-grid {
                gap: 5px;
                margin-bottom: 9px;
            }
            .payment-mini-box {
                padding: 6px 10px;
                border-radius: 8px;
                gap: 8px;
            }
            .payment-mini-label {
                font-size: 0.72rem;
                line-height: 1.3;
            }
            .payment-mini-price {
                font-size: 0.86rem;
            }
            .seats-bar-row {
                padding: 6px 10px;
                font-size: 0.76rem;
                margin-bottom: 9px;
            }
            .event-actions {
                gap: 6px;
            }
            .btn-details,
            .btn-register,
            .btn-share {
                padding: 8px 10px;
                font-size: 0.8rem;
                border-radius: 8px;
            }

            /* Mobile Big Details Modal tuning */
            .details-topbar {
                padding: 10px 14px;
            }
            .details-poster-box {
                padding: 10px;
            }
            .details-poster-box img {
                max-height: 320px;
            }
            .details-info-panel {
                padding: 16px;
            }
            .details-info-panel h2 {
                font-size: 1.15rem;
            }
            .details-plan-grid {
                grid-template-columns: 1fr;
                gap: 8px;
            }
            .details-plan-card {
                padding: 10px 12px;
            }
            .details-plan-card .plan-price {
                font-size: 1.12rem;
            }
            .details-full-desc {
                font-size: 0.86rem;
                line-height: 1.65;
            }
        }
    </style>
</head>

<body>
    <!-- Modern Designer White + Light-Blue Shapes Backdrop -->
    <div class="rtx-bg-decor" aria-hidden="true">
        <div class="bg-blob bg-blob-1"></div>
        <div class="bg-blob bg-blob-2"></div>
        <div class="bg-blob bg-blob-3"></div>
        <div class="bg-shape-ring bg-ring-1"></div>
        <div class="bg-shape-ring bg-ring-2"></div>
        <div class="bg-squircle bg-sq-1"></div>
        <div class="bg-squircle bg-sq-2"></div>
        <svg class="bg-wave-svg bg-wave-top" viewBox="0 0 1440 220" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,96 C260,180 480,10 760,92 C1040,174 1240,42 1440,86 L1440,0 L0,0 Z" fill="rgba(186, 230, 253, 0.35)"/>
            <path d="M0,128 C300,45 560,190 860,110 C1120,40 1290,150 1440,112" stroke="rgba(14, 165, 233, 0.22)" stroke-width="2" fill="none"/>
        </svg>
        <svg class="bg-wave-svg bg-wave-bottom" viewBox="0 0 1440 180" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0,80 C340,165 620,10 960,95 C1200,155 1340,65 1440,95 L1440,0 L0,0 Z" fill="rgba(224, 242, 254, 0.55)"/>
        </svg>
    </div>

    <nav class="navbar">
        <a href="index.php" class="rtx-brand">
            <div class="rtx-brand-mark">
                <img src="img/rtx.png?v=2" alt="Retechnox RTX Logo">
            </div>
            <div>
                <span class="rtx-brand-name">RETECHNOX</span>
                <span class="rtx-brand-sub">Technologies LLP</span>
            </div>
        </a>
        <div class="nav-links">
            <a href="index.php">Home</a>
            <a href="all_internship.php">Internship</a>
            <a href="all_work.php">Workshops And Events</a>
            <a href="all_tut.php">Tuitions</a>
            <a href="upcoming_events.php" class="active-link">Upcoming Dates</a>
            <a href="https://wa.me/+916238795437">Contact Us</a>
        </div>
        <span class="nav-toggle" onclick="openNav()">☰</span>
    </nav>

    <!-- Overlay Menu -->
    <div id="myNav" class="overlay">
        <span class="close-btn" onclick="closeNav()">&times;</span>
        <div class="overlay-content">
            <a href="index.php">Home</a>
            <a href="all_internship.php">Internship</a>
            <a href="all_work.php">Workshops And Events</a>
            <a href="all_tut.php">Tuitions</a>
            <a href="upcoming_events.php">Upcoming Dates</a>
            <a href="https://wa.me/+916238795437">Contact Us</a>
            <div class="social-icons-mobile">
                <a href="https://chat.whatsapp.com/FD814OHDdKtD0sqhte3KRT"><i class="fab fa-whatsapp"></i></a>
                <a href="http://www.instagram.com/retechnox"><i class="fab fa-instagram"></i></a>
                <a href="http://linkedin.com/company/retechnox-technologies"><i class="fab fa-linkedin-in"></i></a>
            </div>
        </div>
    </div>

    <!-- Hero Header -->
    <header class="events-hero">
        <div class="container">
            <div class="events-hero-box">
                <div class="hero-pill">
                    <i class="far fa-calendar-check"></i> Retechnox Official Schedule
                </div>
                <h1>Upcoming <span>Events, Internships</span> &amp; Workshop Dates</h1>
                <p>
                    Stay ahead with our upcoming hands-on internships, industry-led technical workshops,
                    live tuition batches, master courses, and special career events. Explore official event
                    posters, track live countdown timers, check real-time seat availability, and share or
                    reserve your slot before registrations close.
                </p>
                <div class="filter-bar">
                    <button type="button" class="filter-btn active" data-filter="all">All Programs</button>
                    <button type="button" class="filter-btn" data-filter="Internship">Internships</button>
                    <button type="button" class="filter-btn" data-filter="Workshop">Workshops</button>
                    <button type="button" class="filter-btn" data-filter="Internship &amp; Workshop">Internships &amp; Workshops</button>
                    <button type="button" class="filter-btn" data-filter="Event">Events</button>
                    <button type="button" class="filter-btn" data-filter="Tuition">Tuitions</button>
                    <button type="button" class="filter-btn" data-filter="Master Course">Master Courses</button>
                </div>
            </div>
        </div>
    </header>

    <!-- Events Grid -->
    <main class="events-section">
        <div class="container">
            <?php if (empty($events)): ?>
                <div class="empty-state">
                    <i class="far fa-calendar-alt fa-3x text-info mb-3"></i>
                    <h3 class="text-white mb-2">New Upcoming Event Dates Announcing Soon</h3>
                    <p class="text-light mb-4">
                        Our team is finalizing the next batch of internships, workshops, and live events.
                        Reach out on WhatsApp to reserve early priority slots!
                    </p>
                    <a href="https://wa.me/+916238795437" class="btn-register d-inline-block px-4">
                        <i class="fab fa-whatsapp me-2"></i> Contact Us for Updates
                    </a>
                </div>
            <?php else: ?>
                <div class="row g-4" id="eventsGrid">
                    <?php $usedEventSlugs = []; ?>
                    <?php foreach ($events as $ev): ?>
                        <?php
                            $eventId = (int)$ev['id'];
                            $seats = (int)$ev['available_seats'];
                            $isClosed = ($ev['status'] === 'closed' || $seats <= 0);
                            if (!empty($ev['poster_image']) && is_file(__DIR__ . '/' . $ev['poster_image'])) {
                                $posterSrc = $ev['poster_image'];
                            } elseif (!empty($ev['poster_data'])) {
                                $posterSrc = $ev['poster_data'];
                            } else {
                                $posterSrc = 'img/card_events.jpg';
                            }

                            $evTs = strtotime($ev['event_datetime']);
                            $hasTime = (date('H:i:s', $evTs) !== '00:00:00');
                            $formattedDate = $hasTime ? date('D, M d, Y • h:i A', $evTs) : date('D, M d, Y', $evTs);
                            $isoDate = date('c', $evTs);

                            if ($isClosed) {
                                $seatClass = 'seats-closed';
                                $seatLabel = $ev['status'] === 'closed' ? 'Closed' : 'Seats Full';
                            } elseif ($seats <= 5) {
                                $seatClass = 'seats-low';
                                $seatLabel = "Only {$seats} Left";
                            } else {
                                $seatClass = 'seats-open';
                                $seatLabel = "{$seats} Seats Open";
                            }

                            $defaultWa = 'https://wa.me/+916238795437?text=' . rawurlencode("Hi Retechnox, I want to register for: " . $ev['title'] . " (" . $formattedDate . ")");
                            $regUrl = !empty($ev['register_link']) ? $ev['register_link'] : $defaultWa;
                            $evPlans = decodeEventPlans($ev['payment_plans'] ?? null);

                            $modeSlug = trim(strtoupper(preg_replace('/[^A-Za-z0-9]+/', '-', trim($ev['venue_mode'] ?: 'EVENT'))), '-');
                            $dateSlug = strtoupper(date('MY', $evTs));
                            $baseSlug = ($modeSlug !== '' ? $modeSlug : 'EVENT') . '-' . $dateSlug;
                            $usedEventSlugs[$baseSlug] = ($usedEventSlugs[$baseSlug] ?? 0) + 1;
                            $eventAnchor = $usedEventSlugs[$baseSlug] > 1 ? ($baseSlug . '-' . $usedEventSlugs[$baseSlug]) : $baseSlug;

                            $eventPayload = [
                                'id' => $eventId,
                                'anchor' => $eventAnchor,
                                'title' => $ev['title'],
                                'category' => $ev['category'],
                                'date' => $formattedDate,
                                'dateLabel' => $hasTime ? 'Date & Time' : 'Date',
                                'isoDate' => $isoDate,
                                'venue' => $ev['venue_mode'] ?: 'Online / Offline',
                                'seats' => $seats,
                                'seatLabel' => $seatLabel,
                                'seatClass' => $seatClass,
                                'isClosed' => $isClosed,
                                'poster' => $posterSrc,
                                'description' => $ev['description'],
                                'regUrl' => $regUrl,
                                'isDefaultWa' => empty($ev['register_link']),
                                'plans' => $evPlans
                            ];
                            $payloadJson = htmlspecialchars(json_encode($eventPayload, JSON_UNESCAPED_UNICODE), ENT_QUOTES);
                        ?>
                        <div class="col-12 col-md-6 col-lg-4 event-item" id="<?php echo htmlspecialchars($eventAnchor); ?>" data-legacy-id="event-<?php echo $eventId; ?>" data-category="<?php echo htmlspecialchars($ev['category']); ?>">
                            <article class="event-card">
                                <div class="event-card-top">
                                    <span class="event-badge-cat"><?php echo htmlspecialchars($ev['category']); ?></span>
                                    <span class="event-badge-seats <?php echo $seatClass; ?>"><?php echo htmlspecialchars($seatLabel); ?></span>
                                </div>

                                <div class="poster-wrap" onclick="openPosterModal('<?php echo htmlspecialchars($posterSrc, ENT_QUOTES); ?>', '<?php echo htmlspecialchars($ev['title'], ENT_QUOTES); ?>')">
                                    <img src="<?php echo htmlspecialchars($posterSrc); ?>" alt="<?php echo htmlspecialchars($ev['title']); ?> Poster" loading="lazy" decoding="async">
                                    <span class="poster-zoom-hint"><i class="fas fa-expand-alt"></i> Full Poster</span>
                                </div>

                                <div class="event-body">
                                    <h2 class="event-title"><?php echo htmlspecialchars($ev['title']); ?></h2>

                                    <div class="event-meta">
                                        <div>
                                            <i class="far fa-calendar-alt"></i>
                                            <strong><?php echo $hasTime ? 'Date &amp; Time:' : 'Date:'; ?></strong> <?php echo htmlspecialchars($formattedDate); ?>
                                        </div>
                                        <div>
                                            <i class="fas fa-map-marker-alt"></i>
                                            <strong>Mode:</strong> <?php echo htmlspecialchars($ev['venue_mode'] ?: 'Online / Offline'); ?>
                                        </div>
                                    </div>

                                    <div class="countdown-box" data-countdown="<?php echo htmlspecialchars($isoDate); ?>">
                                        <div class="countdown-label"><i class="far fa-clock me-1"></i> Starts In</div>
                                        <div class="countdown-grid">
                                            <div class="time-unit"><span class="num cd-days">00</span><span class="lbl">Days</span></div>
                                            <div class="time-unit"><span class="num cd-hours">00</span><span class="lbl">Hrs</span></div>
                                            <div class="time-unit"><span class="num cd-mins">00</span><span class="lbl">Min</span></div>
                                            <div class="time-unit"><span class="num cd-secs">00</span><span class="lbl">Sec</span></div>
                                        </div>
                                    </div>

                                    <p class="event-desc-preview"><?php echo htmlspecialchars($ev['description']); ?></p>

                                    <?php if (!empty($evPlans)): ?>
                                        <div class="payment-mini-grid">
                                            <?php foreach ($evPlans as $p): ?>
                                                <div class="payment-mini-box">
                                                    <span class="payment-mini-label"><?php echo htmlspecialchars($p['label']); ?></span>
                                                    <span class="payment-mini-price">₹<?php echo htmlspecialchars(ltrim($p['amount'], '₹Rs. ')); ?></span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>

                                    <div class="seats-bar-row">
                                        <span><i class="fas fa-chair text-info me-1"></i> Available Seats</span>
                                        <strong>
                                            <?php echo $isClosed ? '0 Remaining' : $seats . ' Seats Available'; ?>
                                        </strong>
                                    </div>

                                    <div class="event-actions">
                                        <button type="button" class="btn-details" onclick="openDetailsModal(this)" data-event="<?php echo $payloadJson; ?>">
                                            <i class="fas fa-info-circle me-1"></i> More Details
                                        </button>

                                        <?php if ($isClosed): ?>
                                            <a href="#" class="btn-register disabled">Registration Closed</a>
                                        <?php else: ?>
                                            <a href="<?php echo htmlspecialchars($regUrl); ?>" target="_blank" class="btn-register">
                                                <i class="fas fa-ticket-alt me-1"></i> Register Now
                                            </a>
                                        <?php endif; ?>

                                        <button type="button" class="btn-share"
                                            onclick="shareEvent('<?php echo htmlspecialchars($eventAnchor, ENT_QUOTES); ?>', '<?php echo htmlspecialchars($ev['title'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($formattedDate, ENT_QUOTES); ?>', <?php echo $seats; ?>)">
                                            <i class="fas fa-share-alt"></i> Share
                                        </button>
                                    </div>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div id="noFilterMatch" class="empty-state d-none mt-4">
                    <h4 class="text-white mb-2">No events found in this category</h4>
                    <p class="text-light mb-0">Try selecting "All Programs" to view all upcoming dates.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Big Full-Page Event Details Modal -->
    <div class="modal fade details-fullscreen-modal" id="eventDetailsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="details-topbar">
                    <div class="container d-flex justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="event-badge-cat" id="detCategoryBadge">Category</span>
                            <span class="event-badge-seats seats-open" id="detSeatsBadge">Seats Open</span>
                        </div>
                        <button type="button" class="btn btn-light btn-sm fw-bold px-3 py-2" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i> Close
                        </button>
                    </div>
                </div>
                <div class="modal-body py-4">
                    <div class="container">
                        <div class="row g-4 align-items-start">
                            <div class="col-lg-5">
                                <div class="details-poster-box mb-3">
                                    <img id="detPosterImg" src="" alt="Full Event Poster" onclick="openPosterModal(this.src, document.getElementById('detTitle').textContent)">
                                    <div class="small text-info mt-2"><i class="fas fa-search-plus me-1"></i> Click poster to zoom</div>
                                </div>
                                <div class="countdown-box" id="detCountdownBox" data-countdown="">
                                    <div class="countdown-label"><i class="far fa-clock me-1"></i> Event Starts In</div>
                                    <div class="countdown-grid">
                                        <div class="time-unit"><span class="num cd-days">00</span><span class="lbl">Days</span></div>
                                        <div class="time-unit"><span class="num cd-hours">00</span><span class="lbl">Hrs</span></div>
                                        <div class="time-unit"><span class="num cd-mins">00</span><span class="lbl">Min</span></div>
                                        <div class="time-unit"><span class="num cd-secs">00</span><span class="lbl">Sec</span></div>
                                    </div>
                                </div>
                                <div class="seats-bar-row">
                                    <span><i class="fas fa-chair text-info me-1"></i> Available Seats</span>
                                    <strong id="detSeatsText">0</strong>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="details-info-panel">
                                    <h2 class="text-white fw-bold mb-3" id="detTitle">Event Title</h2>
                                    <div class="event-meta mb-3">
                                        <div><i class="far fa-calendar-alt"></i> <strong id="detDateLabel">Date:</strong> <span id="detDateValue"></span></div>
                                        <div><i class="fas fa-map-marker-alt"></i> <strong>Mode / Venue:</strong> <span id="detVenue"></span></div>
                                    </div>

                                    <div id="detPlansSection" class="mb-4 d-none">
                                        <h5 class="text-info fw-bold mb-2"><i class="fas fa-rupee-sign me-1"></i> Payment &amp; Package Options</h5>
                                        <p class="small text-light opacity-75 mb-2">Select a package box below or register directly:</p>
                                        <div class="details-plan-grid" id="detPlansGrid"></div>
                                    </div>

                                    <h5 class="text-info fw-bold mb-2"><i class="fas fa-align-left me-1"></i> Complete Program Details</h5>
                                    <div class="details-full-desc mb-4" id="detDescription"></div>

                                    <div class="d-flex flex-wrap gap-2 pt-3 border-top border-secondary">
                                        <a id="detRegisterBtn" href="#" target="_blank" class="btn-register px-4 py-2">
                                            <i class="fas fa-ticket-alt me-1"></i> Register Now
                                        </a>
                                        <button type="button" id="detShareBtn" class="btn-share px-4 py-2">
                                            <i class="fas fa-share-alt"></i> Share
                                        </button>
                                        <button type="button" class="btn btn-outline-light px-4 py-2 fw-semibold" data-bs-dismiss="modal">
                                            <i class="fas fa-times me-1"></i> Close
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Poster Lightbox Modal -->
    <div class="modal fade" id="posterModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title text-info" id="posterModalTitle">Event Poster</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center p-2 bg-black">
                    <img id="posterModalImg" src="" alt="Event Poster Full View" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </div>

    <!-- Share Fallback Modal -->
    <div class="modal fade" id="shareModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title text-info"><i class="fas fa-share-alt me-2"></i> Share Event</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-light mb-3" id="shareEventSummary"></p>
                    <div class="d-grid gap-2">
                        <a id="shareWhatsAppLink" href="#" target="_blank" class="btn btn-success">
                            <i class="fab fa-whatsapp me-2"></i> Share on WhatsApp
                        </a>
                        <a id="shareLinkedInLink" href="#" target="_blank" class="btn btn-primary">
                            <i class="fab fa-linkedin-in me-2"></i> Share on LinkedIn
                        </a>
                        <button type="button" id="copyEventLinkBtn" class="btn btn-outline-info">
                            <i class="far fa-copy me-2"></i> Copy Event Link
                        </button>
                    </div>
                    <div id="copyFeedback" class="text-info small text-center mt-2 d-none">
                        Event link copied to clipboard!
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row g-4">
                <div class="col-12 col-md-6 col-lg-3 footer-col">
                    <div class="footer-logo-card">
                        <img src="img/rtx-white.png?v=2" alt="Retechnox RTX Logo" loading="lazy" decoding="async">
                        <span>RETECHNOX</span>
                    </div>
                    <p style="color:#cbd5e1; font-size:0.86rem; line-height:1.7;">
                        Empowering engineering students with hands-on internships, workshops, and live tech events.
                    </p>
                </div>
                <div class="col-6 col-md-6 col-lg-3 footer-col">
                    <h4>Services</h4>
                    <ul>
                        <li><a href="all_internship.php">Internships</a></li>
                        <li><a href="all_tut.php">Tuitions</a></li>
                        <li><a href="all_work.php">Workshops And Events</a></li>
                        <li><a href="upcoming_events.php">Upcoming Event Dates</a></li>
                        <li><a href="https://wa.me/+916238795437">Contact</a></li>
                        <li><a href="admin/admin.php">Admin</a></li>
                    </ul>
                </div>
                <div class="col-6 col-md-6 col-lg-3 footer-col">
                    <h4>Follow Us</h4>
                    <div class="social-links">
                        <a href="https://chat.whatsapp.com/FD814OHDdKtD0sqhte3KRT" aria-label="WhatsApp"><i class="fab fa-whatsapp"></i></a>
                        <a href="http://www.instagram.com/retechnox" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="http://linkedin.com/company/retechnox-technologies" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3 footer-col">
                    <h4>Contact</h4>
                    <ul>
                        <li><a href="https://wa.me/+916238795437">Contact-us: +91 62387 95437</a></li>
                        <li><a href="mailto:Retechnox@gmail.com">Email-us: Retechnox@gmail.com</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div style="background:#050a14; color:#cbd5e1; padding: 18px 15px; margin-top:40px; font-size: 13px; text-align:center; border-top:1px solid rgba(56,189,248,0.18);">
            Copyright 2024 Retechnox Technologies LLP all rights reserved &bull;
            <a href="https://www.instagram.com/crem.create/" style="color:#38bdf8; text-decoration:none; font-weight:600;">crem.create</a>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" defer></script>
    <script>
        (function () {
            const prefetched = new Set();
            document.addEventListener('pointerover', function (e) {
                const a = e.target.closest('a[href]');
                if (!a || a.origin !== window.location.origin || a.href.indexOf('/admin/') !== -1 || prefetched.has(a.href)) return;
                prefetched.add(a.href);
                const l = document.createElement('link');
                l.rel = 'prefetch';
                l.href = a.href;
                document.head.appendChild(l);
            }, { passive: true });
        })();
        function openNav() {
            document.getElementById("myNav").style.height = "100%";
        }

        function closeNav() {
            document.getElementById("myNav").style.height = "0%";
        }

        // Category filter
        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                const filter = btn.getAttribute('data-filter');
                let visibleCount = 0;

                document.querySelectorAll('.event-item').forEach(item => {
                    const cat = item.getAttribute('data-category');
                    const matchesCombo = cat === 'Internship & Workshop' && (filter === 'Internship' || filter === 'Workshop');
                    if (filter === 'all' || cat === filter || matchesCombo) {
                        item.classList.remove('d-none');
                        visibleCount++;
                    } else {
                        item.classList.add('d-none');
                    }
                });

                const noMatch = document.getElementById('noFilterMatch');
                if (noMatch) {
                    noMatch.classList.toggle('d-none', visibleCount > 0);
                }
            });
        });

        // Live countdown timers (hide timer box once event date passes; closing is managed from admin panel)
        function updateCountdowns() {
            const now = Date.now();
            document.querySelectorAll('.countdown-box').forEach(box => {
                const targetStr = box.getAttribute('data-countdown');
                if (!targetStr) {
                    box.classList.add('d-none');
                    return;
                }
                const targetMs = Date.parse(targetStr);
                if (isNaN(targetMs)) return;

                const diff = targetMs - now;
                if (diff <= 0) {
                    box.classList.add('d-none');
                    return;
                }
                box.classList.remove('d-none');

                const days = Math.floor(diff / (1000 * 60 * 60 * 24));
                const hours = Math.floor((diff / (1000 * 60 * 60)) % 24);
                const mins = Math.floor((diff / (1000 * 60)) % 60);
                const secs = Math.floor((diff / 1000) % 60);

                const pad = n => String(n).padStart(2, '0');
                const dEl = box.querySelector('.cd-days');
                const hEl = box.querySelector('.cd-hours');
                const mEl = box.querySelector('.cd-mins');
                const sEl = box.querySelector('.cd-secs');
                if (dEl) dEl.textContent = pad(days);
                if (hEl) hEl.textContent = pad(hours);
                if (mEl) mEl.textContent = pad(mins);
                if (sEl) sEl.textContent = pad(secs);
            });
        }
        updateCountdowns();
        setInterval(updateCountdowns, 1000);

        // Poster Lightbox
        function openPosterModal(src, title) {
            document.getElementById('posterModalImg').src = src;
            document.getElementById('posterModalTitle').textContent = title;
            const modal = new bootstrap.Modal(document.getElementById('posterModal'));
            modal.show();
        }

        // Big Full-Page Details Modal
        function escapeHtmlText(str) {
            return String(str || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function openDetailsModal(btn) {
            const data = JSON.parse(btn.getAttribute('data-event'));
            document.getElementById('detCategoryBadge').textContent = data.category;
            const seatsBadge = document.getElementById('detSeatsBadge');
            seatsBadge.textContent = data.seatLabel;
            seatsBadge.className = 'event-badge-seats ' + data.seatClass;
            document.getElementById('detPosterImg').src = data.poster;
            document.getElementById('detTitle').textContent = data.title;
            document.getElementById('detDateLabel').textContent = data.dateLabel + ':';
            document.getElementById('detDateValue').textContent = data.date;
            document.getElementById('detVenue').textContent = data.venue;
            document.getElementById('detSeatsText').textContent = data.isClosed ? '0 Remaining' : (data.seats + ' Seats Available');
            document.getElementById('detDescription').innerHTML = escapeHtmlText(data.description).replace(/\r?\n/g, '<br>');

            // Countdown inside modal
            const detCd = document.getElementById('detCountdownBox');
            detCd.classList.remove('d-none');
            detCd.innerHTML = `
                <div class="countdown-label"><i class="far fa-clock me-1"></i> Event Starts In</div>
                <div class="countdown-grid">
                    <div class="time-unit"><span class="num cd-days">00</span><span class="lbl">Days</span></div>
                    <div class="time-unit"><span class="num cd-hours">00</span><span class="lbl">Hrs</span></div>
                    <div class="time-unit"><span class="num cd-mins">00</span><span class="lbl">Min</span></div>
                    <div class="time-unit"><span class="num cd-secs">00</span><span class="lbl">Sec</span></div>
                </div>
            `;
            detCd.setAttribute('data-countdown', data.isoDate);
            updateCountdowns();

            // Register & Share buttons
            const regBtn = document.getElementById('detRegisterBtn');
            if (data.isClosed) {
                regBtn.className = 'btn-register disabled px-4 py-2';
                regBtn.removeAttribute('href');
                regBtn.textContent = 'Registration Closed';
            } else {
                regBtn.className = 'btn-register px-4 py-2';
                regBtn.href = data.regUrl;
                regBtn.innerHTML = '<i class="fas fa-ticket-alt me-1"></i> Register Now';
            }

            // Payment Plan Boxes
            const plansSection = document.getElementById('detPlansSection');
            const plansGrid = document.getElementById('detPlansGrid');
            plansGrid.innerHTML = '';
            if (Array.isArray(data.plans) && data.plans.length > 0) {
                plansSection.classList.remove('d-none');
                data.plans.forEach((plan, idx) => {
                    const cleanAmount = String(plan.amount || '').replace(/^[₹Rs.\s]+/i, '');
                    const card = document.createElement('div');
                    card.className = 'details-plan-card' + (idx === 0 ? ' selected' : '');
                    card.innerHTML = `
                        <div class="plan-title">${escapeHtmlText(plan.label)}</div>
                        <div class="plan-price">₹${escapeHtmlText(cleanAmount)}</div>
                    `;
                    card.addEventListener('click', () => {
                        plansGrid.querySelectorAll('.details-plan-card').forEach(c => c.classList.remove('selected'));
                        card.classList.add('selected');
                        if (!data.isClosed && data.isDefaultWa) {
                            const waMsg = `Hi Retechnox, I want to register for: ${data.title} (${data.date}) - Package: ${plan.label} (₹${cleanAmount})`;
                            regBtn.href = 'https://wa.me/+916238795437?text=' + encodeURIComponent(waMsg);
                        }
                    });
                    plansGrid.appendChild(card);
                });
                if (!data.isClosed && data.isDefaultWa) {
                    const first = data.plans[0];
                    const cleanFirst = String(first.amount || '').replace(/^[₹Rs.\s]+/i, '');
                    regBtn.href = 'https://wa.me/+916238795437?text=' + encodeURIComponent(`Hi Retechnox, I want to register for: ${data.title} (${data.date}) - Package: ${first.label} (₹${cleanFirst})`);
                }
            } else {
                plansSection.classList.add('d-none');
            }

            document.getElementById('detShareBtn').onclick = () => {
                shareEvent(data.anchor || ('event-' + data.id), data.title, data.date, data.seats);
            };

            const modal = new bootstrap.Modal(document.getElementById('eventDetailsModal'));
            modal.show();
        }

        // Support scrolling to both new readable hashes (#ONLINE-DEC2026) and legacy (#event-1)
        window.addEventListener('DOMContentLoaded', () => {
            const hash = window.location.hash ? window.location.hash.slice(1) : '';
            if (!hash) return;
            const target = document.getElementById(hash) || document.querySelector(`[data-legacy-id="${CSS.escape(hash)}"]`);
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });

        // Share Event
        let currentShareUrl = '';
        function shareEvent(anchorSlug, title, dateStr, seats) {
            const baseUrl = window.location.href.split('#')[0];
            currentShareUrl = baseUrl + '#' + anchorSlug;
            const seatsNote = seats > 0 ? `${seats} seats available` : 'Limited seats';
            const shareText = `${title} — ${dateStr} (${seatsNote}). Check details & register at Retechnox:`;

            if (navigator.share) {
                navigator.share({
                    title: title + ' | Retechnox',
                    text: shareText,
                    url: currentShareUrl
                }).catch(() => {});
                return;
            }

            document.getElementById('shareEventSummary').textContent = `${title} • ${dateStr}`;
            document.getElementById('shareWhatsAppLink').href = 'https://wa.me/?text=' + encodeURIComponent(shareText + ' ' + currentShareUrl);
            document.getElementById('shareLinkedInLink').href = 'https://www.linkedin.com/sharing/share-offsite/?url=' + encodeURIComponent(currentShareUrl);
            document.getElementById('copyFeedback').classList.add('d-none');

            const modal = new bootstrap.Modal(document.getElementById('shareModal'));
            modal.show();
        }

        document.getElementById('copyEventLinkBtn').addEventListener('click', () => {
            if (!currentShareUrl) return;
            navigator.clipboard.writeText(currentShareUrl).then(() => {
                document.getElementById('copyFeedback').classList.remove('d-none');
            }).catch(() => {
                window.prompt('Copy this event link:', currentShareUrl);
            });
        });
    </script>
</body>

</html>
