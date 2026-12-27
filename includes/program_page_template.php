<?php
/**
 * Shared layout renderer matching upcoming_events.php design, colors,
 * Light-Blue designer shapes backdrop, Dark-Blue check-grid header box,
 * Dark-Blue compact cards, full uncropped posters, More Details fullscreen modal,
 * sticky white navbar, 4-column footer, and mobile tuning.
 *
 * Expected $pageConfig keys:
 *  - pageTitle (string)
 *  - heroPill (string)
 *  - heroTitleHtml (string)
 *  - heroDesc (string)
 *  - typeLabel (string)
 *  - imagePrefix (string)
 *  - activeNav (string)
 *  - regUrlBuilder (callable(array): string)
 *  - closedHref (string)
 *  - closedText (string)
 *  - emptyTitle (string)
 *  - emptyDesc (string)
 *  - items (array)
 */

date_default_timezone_set('Asia/Kolkata');
require_once __DIR__ . '/reg_topic_cards.php';
require_once __DIR__ . '/tut_system.php';
require_once __DIR__ . '/seo_head.php';

if (!function_exists('decodeProgramPlans')) {
    function decodeProgramPlans(array $row): array
    {
        $plans = [];
        if (!empty($row['payment_plans'])) {
            $decoded = json_decode((string)$row['payment_plans'], true);
            if (is_array($decoded)) {
                foreach ($decoded as $item) {
                    if (is_array($item) && (trim((string)($item['label'] ?? '')) !== '' || trim((string)($item['amount'] ?? '')) !== '')) {
                        $plans[] = [
                            'label' => trim((string)($item['label'] ?? 'Program Fee')),
                            'amount' => trim((string)($item['amount'] ?? ''))
                        ];
                    }
                }
            }
        }
        if (empty($plans) && isset($row['amount']) && is_numeric($row['amount']) && (float)$row['amount'] > 0) {
            $plans[] = [
                'label' => 'Program Fee',
                'amount' => (string)$row['amount']
            ];
        }
        return $plans;
    }
}

$cfg = $pageConfig;
$items = $cfg['items'] ?? [];
$activeNav = $cfg['activeNav'] ?? '';
$initialSearchQuery = trim((string)($_GET['q'] ?? ''));

$seoCfg = $cfg['seo'] ?? [];
$seoTitle = $seoCfg['title'] ?? ($cfg['pageTitle'] . ' | Retechnox Technologies LLP');
$seoDesc = $seoCfg['description'] ?? $cfg['heroDesc'];
$seoCanonical = $seoCfg['canonical'] ?? ('https://retechnox.in/' . ($activeNav ?: ''));
$seoCourses = [];
foreach (array_slice($items, 0, 12) as $idx => $it) {
    $t = trim((string)($it['title'] ?? ''));
    if ($t === '') continue;
    $seoCourses[] = [
        '@type' => 'ListItem',
        'position' => $idx + 1,
        'item' => [
            '@type' => 'Course',
            'name' => $t,
            'description' => trim(preg_replace('/\s+/', ' ', (string)($it['description'] ?? $cfg['heroDesc']))),
            'provider' => ['@id' => 'https://retechnox.in/#organization'],
        ],
    ];
}
if (!empty($seoCourses)) {
    $seoCfg['extraGraph'] = array_merge($seoCfg['extraGraph'] ?? [], [[
        '@type' => 'ItemList',
        'name' => $cfg['pageTitle'] . ' — Retechnox Technologies LLP',
        'itemListElement' => $seoCourses,
    ]]);
}
$seoCfg['title'] = $seoTitle;
$seoCfg['description'] = $seoDesc;
$seoCfg['canonical'] = $seoCanonical;
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
<?php include __DIR__ . '/google_tag.php'; ?>
    <meta charset="UTF-8">
<?php rtxRenderSeoHead($seoCfg); ?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" id="rtxColorScheme" content="<?php echo stripos($_SERVER['HTTP_USER_AGENT'] ?? '', 'SamsungBrowser') !== false ? 'light dark' : 'only light'; ?>">
    <meta name="supported-color-schemes" content="<?php echo stripos($_SERVER['HTTP_USER_AGENT'] ?? '', 'SamsungBrowser') !== false ? 'light dark' : 'only light'; ?>">
    <meta name="darkreader-lock">
    <meta name="theme-color" content="#ffffff">
    <script>if(/SamsungBrowser/i.test(navigator.userAgent)){document.documentElement.classList.add('rtx-samsung-browser');}</script>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" media="print" onload="this.media='all'">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    </noscript>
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

        /* Modern Designer White + Light-Blue Shapes Backdrop */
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

        .bg-wave-top { top: 56px; }
        .bg-wave-bottom { bottom: 0; transform: rotate(180deg); }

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

<?php include __DIR__ . '/site_chrome_css.php'; ?>

        .events-hero,
        .events-section {
            position: relative;
            z-index: 2;
        }

        a, button, .btn, .filter-btn, .poster-wrap {
            touch-action: manipulation;
        }

        /* Hero Section — Heading Inside Dark Blue Check-Grid Showcase Box */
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

        /* Programs Grid & Dark Blue Cards */
        .events-section {
            padding: 36px 0 112px;
            background: transparent;
        }

        .event-card {
            background: linear-gradient(180deg, #0c1d33 0%, #081220 100%);
            border: 1px solid rgba(56, 189, 248, 0.28);
            border-radius: 14px;
            overflow: hidden;
            height: 100%;
            display: flex;
            flex-direction: column;
            box-shadow: 0 10px 26px rgba(0, 0, 0, 0.4);
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .event-card:hover {
            transform: translateY(-5px);
            border-color: var(--rtx-light-blue);
            box-shadow: 0 16px 36px rgba(14, 165, 233, 0.22);
        }

        .event-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            padding: 9px 12px 8px;
            background: #071222;
            border-bottom: 1px solid rgba(56, 189, 248, 0.16);
        }

        .poster-wrap {
            position: relative;
            background-color: #071222;
            padding: 8px 10px 4px;
            overflow: hidden;
            cursor: pointer;
            text-align: right;
        }

        .poster-wrap img {
            width: 100%;
            height: auto;
            max-height: 240px;
            object-fit: contain;
            display: block;
            border-radius: 8px;
            background: #ffffff;
            transition: transform 0.3s ease;
        }

        .poster-wrap:hover img {
            transform: scale(1.02);
        }

        /* Compact Topic Icon Box when no custom poster image is uploaded */
        .topic-mini-banner {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 16px;
            background:
                radial-gradient(circle at 88% 20%, rgba(56, 189, 248, 0.2) 0%, transparent 55%),
                linear-gradient(135deg, #071222 0%, #0f2544 100%);
            border-bottom: 1px solid rgba(56, 189, 248, 0.22);
        }

        .topic-mini-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: linear-gradient(135deg, #0ea5e9, #132f51);
            border: 1.5px solid rgba(125, 211, 252, 0.65);
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            flex-shrink: 0;
            box-shadow: 0 6px 16px rgba(14, 165, 233, 0.26);
        }

        .topic-mini-meta {
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .topic-mini-sub {
            font-size: 0.78rem;
            font-weight: 600;
            color: #bae6fd;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .topic-mini-mode {
            font-size: 0.69rem;
            color: #94a3b8;
            font-weight: 500;
        }

        .details-topic-card {
            background:
                radial-gradient(circle at 50% 20%, rgba(56, 189, 248, 0.2) 0%, transparent 65%),
                linear-gradient(160deg, #0c1d33 0%, #071222 100%);
            border: 1px solid rgba(56, 189, 248, 0.3);
            border-radius: 16px;
            padding: 36px 22px;
            text-align: center;
        }

        .details-topic-icon {
            width: 78px;
            height: 78px;
            border-radius: 20px;
            background: linear-gradient(135deg, #0ea5e9, #132f51);
            border: 2px solid rgba(125, 211, 252, 0.7);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 2.1rem;
            margin-bottom: 14px;
            box-shadow: 0 12px 26px rgba(14, 165, 233, 0.3);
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

        .seats-upcoming {
            background: rgba(56, 189, 248, 0.22);
            color: #7dd3fc;
            border: 1px solid rgba(56, 189, 248, 0.45);
        }

        .seats-closed {
            background: #1e293b;
            color: #cbd5e1;
            border: 1px solid rgba(255, 255, 255, 0.25);
        }

        .event-body {
            padding: 12px 14px 14px;
            display: flex;
            flex-direction: column;
            flex-grow: 1;
        }

        .event-title {
            font-size: 0.96rem;
            font-weight: 700;
            color: var(--rtx-white);
            margin-bottom: 6px;
            line-height: 1.32;
        }

        .event-desc-preview {
            color: #cbd5e1;
            font-size: 0.8rem;
            line-height: 1.48;
            margin-bottom: 9px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .payment-mini-grid {
            display: flex;
            flex-direction: column;
            gap: 5px;
            margin-bottom: 9px;
        }

        @media (min-width: 768px) {
            .event-card--featured .poster-wrap {
                border-right: 1px solid rgba(56, 189, 248, 0.18);
                height: 100%;
                display: flex;
                flex-direction: column;
                justify-content: center;
                padding: 16px;
            }
            .event-card--featured .poster-wrap img {
                max-height: 400px;
                margin: 0 auto;
            }
            .event-card--featured .event-body {
                padding: 20px 24px;
            }
            .event-card--featured .event-title {
                font-size: 1.24rem;
            }
            .event-card--featured .event-desc-preview {
                -webkit-line-clamp: 3;
            }
            .event-card--featured .payment-mini-grid {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
            }
            .event-card--featured .btn-details {
                flex: 0 1 auto;
                padding: 9px 18px;
            }
            .event-card--featured .countdown-box {
                max-width: 380px;
            }
        }

        /* Compact Countdown Timer */
        .countdown-box {
            background-color: #050a14;
            border: 1px solid rgba(56, 189, 248, 0.3);
            border-radius: 9px;
            padding: 7px 7px;
            margin-bottom: 9px;
        }

        .countdown-label {
            font-size: 0.64rem;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--rtx-light-blue);
            text-align: center;
            margin-bottom: 4px;
            font-weight: 600;
        }

        .countdown-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 5px;
            text-align: center;
        }

        .time-unit {
            background-color: var(--rtx-navy);
            border: 1px solid rgba(56, 189, 248, 0.2);
            border-radius: 6px;
            padding: 4px 2px;
        }

        .time-unit .num {
            display: block;
            font-size: 0.92rem;
            font-weight: 700;
            color: var(--rtx-white);
            line-height: 1.15;
        }

        .time-unit .lbl {
            display: block;
            font-size: 0.56rem;
            color: #93c5fd;
            text-transform: uppercase;
            letter-spacing: 0.35px;
        }

        .payment-mini-box {
            background: rgba(5, 10, 20, 0.72);
            border: 1px solid rgba(56, 189, 248, 0.32);
            border-radius: 8px;
            padding: 6px 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .payment-mini-label {
            font-size: 0.73rem;
            color: #e2e8f0;
            line-height: 1.3;
            white-space: normal;
            word-break: break-word;
            flex: 1;
        }

        .payment-mini-price {
            font-size: 0.88rem;
            font-weight: 800;
            color: var(--rtx-light-blue);
            white-space: nowrap;
            flex-shrink: 0;
        }

        .event-actions {
            margin-top: auto;
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            align-items: center;
        }

        .btn-details {
            flex: 1 1 100%;
            background: #ffffff;
            border: 1px solid #ffffff;
            color: #050a14;
            font-weight: 700;
            font-size: 0.81rem;
            padding: 7px 12px;
            border-radius: 8px;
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
            font-size: 0.81rem;
            padding: 7px 10px;
            border-radius: 8px;
            text-align: center;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .btn-register:hover {
            background: var(--rtx-light-blue);
            color: var(--rtx-black);
        }

        .btn-share {
            background-color: #050a14;
            border: 1px solid rgba(56, 189, 248, 0.45);
            color: var(--rtx-light-blue);
            font-weight: 600;
            font-size: 0.81rem;
            padding: 7px 11px;
            border-radius: 8px;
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

        /* Big Full-Page Details Modal */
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

        .modal-content {
            background-color: var(--rtx-dark-blue);
            color: var(--rtx-white);
            border: 1px solid rgba(56, 189, 248, 0.35);
            border-radius: 16px;
        }

        /* Mobile Phone View Tuning (<= 767px) */
        @media (max-width: 767px) {
            .events-hero { padding: 14px 8px 10px; }
            .events-hero-box { padding: 18px 14px 16px; border-radius: 16px; }
            .hero-pill { font-size: 0.65rem; padding: 4px 11px; margin-bottom: 10px; letter-spacing: 0.6px; }
            .events-hero h1 { font-size: 1.38rem; line-height: 1.25; margin-bottom: 8px; }
            .events-hero p { font-size: 0.8rem; line-height: 1.5; margin-bottom: 14px; }
            .filter-bar {
                flex-wrap: nowrap;
                overflow-x: auto;
                justify-content: flex-start;
                gap: 7px;
                padding-bottom: 4px;
                -webkit-overflow-scrolling: touch;
                scrollbar-width: none;
            }
            .filter-bar::-webkit-scrollbar { display: none; }
            .filter-btn { padding: 6px 13px; font-size: 0.76rem; white-space: nowrap; flex-shrink: 0; }

            .events-section { padding: 12px 0 76px; }
            .event-card { border-radius: 15px; }
            .event-card-top { padding: 8px 12px; }
            .event-badge-cat, .event-badge-seats { font-size: 0.64rem; padding: 3px 9px; }
            .poster-wrap { padding: 8px 10px 4px; }
            .poster-wrap img { max-height: 240px; border-radius: 8px; }
            .poster-zoom-hint { font-size: 0.64rem; padding: 2px 8px; margin-top: 4px; }
            .topic-mini-banner { padding: 10px 12px; gap: 10px; }
            .topic-mini-icon { width: 40px; height: 40px; font-size: 1.05rem; border-radius: 10px; }
            .topic-mini-sub { font-size: 0.72rem; }
            .topic-mini-mode { font-size: 0.64rem; }
            .event-body { padding: 12px 14px 14px; }
            .event-title { font-size: 0.94rem; line-height: 1.32; margin-bottom: 6px; }
            .event-desc-preview { font-size: 0.78rem; line-height: 1.45; margin-bottom: 9px; }
            .payment-mini-grid { gap: 5px; margin-bottom: 9px; }
            .payment-mini-box { padding: 6px 10px; border-radius: 8px; gap: 8px; }
            .payment-mini-label { font-size: 0.72rem; line-height: 1.3; }
            .payment-mini-price { font-size: 0.86rem; }
            .event-actions { gap: 6px; }
            .btn-details, .btn-register, .btn-share { padding: 8px 10px; font-size: 0.8rem; border-radius: 8px; }

            .details-topbar { padding: 10px 14px; }
            .details-poster-box { padding: 10px; }
            .details-poster-box img { max-height: 320px; }
            .details-info-panel { padding: 16px; }
            .details-info-panel h2 { font-size: 1.15rem; }
            .details-plan-grid { grid-template-columns: 1fr; gap: 8px; }
            .details-plan-card { padding: 10px 12px; }
            .details-plan-card .plan-price { font-size: 1.12rem; }
            .details-full-desc { font-size: 0.86rem; line-height: 1.65; }
        }
<?php echo rtxRegTopicCardStyles(); ?>
        .rtx-page-search-wrap {
            max-width: 560px;
            margin: 0 auto 14px;
            position: relative;
        }
        .rtx-page-search-input {
            width: 100%;
            background: rgba(5, 10, 20, 0.72);
            border: 1px solid rgba(56, 189, 248, 0.38);
            border-radius: 999px;
            padding: 10px 42px 10px 42px;
            color: #ffffff;
            font-size: 0.9rem;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .rtx-page-search-input::placeholder { color: #94a3b8; }
        .rtx-page-search-input:focus {
            border-color: #38bdf8;
            box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.2);
        }
        .rtx-page-search-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #38bdf8;
            pointer-events: none;
        }
        .rtx-page-search-clear {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: transparent;
            border: none;
            color: #94a3b8;
            cursor: pointer;
            display: none;
        }
        .rtx-page-search-clear.visible { display: inline-flex; }
        .rtx-result-count {
            font-size: 0.78rem;
            color: #bae6fd;
            margin-top: 8px;
            font-weight: 600;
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

    <?php include __DIR__ . '/site_header.php'; ?>

    <!-- Hero Header -->
    <header class="events-hero">
        <div class="container">
            <div class="events-hero-box">
                <div class="hero-pill">
                    <i class="fas fa-graduation-cap"></i> <?php echo htmlspecialchars($cfg['heroPill']); ?>
                </div>
                <h1><?php echo $cfg['heroTitleHtml']; ?></h1>
                <p><?php echo htmlspecialchars($cfg['heroDesc']); ?></p>
                <?php if (($cfg['activeNav'] ?? '') === 'all_internship.php'): ?>
                <div class="d-flex flex-wrap justify-content-center gap-2 mb-3">
                    <a href="internship_register.php?mode=online" class="btn btn-primary fw-bold px-3 py-2" style="border-radius:10px;background:#0ea5e9;border-color:#0ea5e9;">
                        <i class="fas fa-laptop-code me-1"></i> Register Online Internship (Dec 20 – Jan 11)
                    </a>
                    <a href="internship_register.php?mode=offline" class="btn btn-outline-primary fw-bold px-3 py-2" style="border-radius:10px;">
                        <i class="fas fa-building me-1"></i> Register Offline Internship – Ernakulam (Dec 20–30)
                    </a>
                    <a href="brochure" target="_blank" class="btn btn-outline-dark fw-bold px-3 py-2" style="border-radius:10px;">
                        <i class="fas fa-file-pdf me-1 text-danger"></i> Official Brochure
                    </a>
                    <button type="button" class="btn btn-outline-info text-dark fw-bold px-3 py-2" style="border-radius:10px;" onclick="navigator.clipboard&&navigator.clipboard.writeText('https://retechnox.in/brochure').then(()=>{this.innerHTML='<i class=\'fas fa-check text-success me-1\'></i> Copied';setTimeout(()=>{this.innerHTML='<i class=\'fas fa-share-alt me-1\'></i> Share Brochure Link';},2000);}).catch(()=>window.prompt('Copy Brochure Link:','https://retechnox.in/brochure'))">
                        <i class="fas fa-share-alt me-1"></i> Share Brochure Link
                    </button>
                </div>
                <?php elseif (($cfg['activeNav'] ?? '') === 'all_tut.php'): ?>
                <div class="d-flex flex-wrap justify-content-center gap-2 mb-3">
                    <a href="tuition_register.php" class="btn btn-primary fw-bold px-4 py-2" style="border-radius:10px;background:#0ea5e9;border-color:#0ea5e9;">
                        <i class="fas fa-chalkboard-teacher me-1"></i> Register for Live &amp; Recorded Tuition
                    </a>
                </div>
                <?php endif; ?>
                <div class="rtx-page-search-wrap">
                    <i class="fas fa-search rtx-page-search-icon" aria-hidden="true"></i>
                    <input type="search" id="programSearchInput" class="rtx-page-search-input"
                        value="<?php echo htmlspecialchars($initialSearchQuery); ?>"
                        placeholder="Search topics (e.g. Python, Full Stack, AI, Cybersecurity, AutoCAD, KTU)..."
                        aria-label="Search programs">
                    <button type="button" id="programSearchClear" class="rtx-page-search-clear" aria-label="Clear search">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="filter-bar">
                    <button type="button" class="filter-btn active" data-filter="all">All Programs</button>
                    <button type="button" class="filter-btn" data-filter="open">Open Registrations</button>
                    <button type="button" class="filter-btn" data-filter="closed">Upcoming / Closed</button>
                </div>
                <div class="rtx-result-count" id="programResultCount"></div>
            </div>
        </div>
    </header>

    <!-- Programs Grid -->
    <main class="events-section">
        <div class="container">
            <?php
                $showRegTopics = !empty($cfg['showRegTopicCards']);
                $showTutTopics = !empty($cfg['showTutTopicCards']);
                $hasDynamicTopics = ($showRegTopics || $showTutTopics);
                if ($hasDynamicTopics) {
                    $featuredPosterItems = [];
                    $catalogItems = [];
                    foreach ($items as $itRow) {
                        $rImg = ltrim((string)($itRow['display_image'] ?? ''), '/');
                        $fRel = ($rImg !== '') ? (($cfg['imagePrefix'] ?? '') . $rImg) : '';
                        $hasCust = (($fRel !== '' && is_file(dirname(__DIR__) . '/' . $fRel)) || !empty($itRow['poster_len']));
                        if ($hasCust) {
                            $featuredPosterItems[] = $itRow;
                        } else {
                            $catalogItems[] = $itRow;
                        }
                    }
                    $renderItems = array_merge($featuredPosterItems, [['__rtx_reg_topics_slot' => true]], $catalogItems);
                } else {
                    $renderItems = $items;
                }
            ?>
            <?php if (empty($items) && !$hasDynamicTopics): ?>
                <div class="empty-state">
                    <i class="fas fa-folder-open fa-3x text-info mb-3"></i>
                    <h3 class="text-white mb-2"><?php echo htmlspecialchars($cfg['emptyTitle']); ?></h3>
                    <p class="text-light mb-4"><?php echo htmlspecialchars($cfg['emptyDesc']); ?></p>
                    <a href="https://wa.me/+916238795437" class="btn-register d-inline-block px-4">
                        <i class="fab fa-whatsapp me-2"></i> Contact Us for Updates
                    </a>
                </div>
            <?php else: ?>
                <div class="row g-4" id="programsGrid">
                    <?php $progIndex = 0; ?>
                    <?php foreach ($renderItems as $row): ?>
                        <?php
                            if (!empty($row['__rtx_reg_topics_slot'])) {
                                if ($showTutTopics) {
                                    $tutOpts = [
                                        'bundle' => rtxTutGetPublicData(),
                                        'regBase' => 'tuition_register.php',
                                        'typeLabel' => 'Live Tuition',
                                        'anchorPrefix' => 'TUT-TOPIC-',
                                        'defaultDateSummary' => 'Upcoming Batches',
                                        'trackPrefix' => 'Live Tuition Track',
                                        'onlineModeSubtitle' => 'Online Live + Recorded Tuition',
                                        'benefitLine' => '• Live Interactive Classes, Recorded Backup & Direct WhatsApp Tuition Group included.',
                                    ];
                                    rtxRenderRegTopicCards('program', null, null, $tutOpts);
                                } else {
                                    rtxRenderRegTopicCards('program');
                                }
                                continue;
                            }
                            $isFirstPoster = ($progIndex === 0);
                            $progIndex++;
                            $itemId = (int)$row['id'];
                            $rawStatus = strtolower(trim((string)($row['status'] ?? 'open')));
                            $isOpen = ($rawStatus === 'open');
                            $isUpcoming = ($rawStatus === 'upcoming');
                            $statusLabel = $isOpen ? 'Open' : ($isUpcoming ? 'Upcoming' : 'Closed');
                            $statusSlug = $isOpen ? 'open' : ($isUpcoming ? 'upcoming' : 'closed');
                            $statusBadgeClass = $isOpen ? 'seats-open' : ($isUpcoming ? 'seats-upcoming' : 'seats-closed');

                            $relImg = ltrim((string)($row['display_image'] ?? ''), '/');
                            $fullImgRel = ($relImg !== '') ? (($cfg['imagePrefix'] ?? '') . $relImg) : '';
                            $hasLocalPoster = ($fullImgRel !== '' && is_file(dirname(__DIR__) . '/' . $fullImgRel));
                            $hasDbPoster = !empty($row['poster_len']);
                            $hasCustomPoster = ($hasLocalPoster || $hasDbPoster);
                            $pType = $cfg['posterType'] ?? 'internship';
                            if ($hasLocalPoster) {
                                $posterSrc = $fullImgRel;
                            } elseif ($hasDbPoster) {
                                $posterSrc = 'poster.php?type=' . rawurlencode($pType) . '&id=' . $itemId . '&v=' . (int)$row['poster_len'];
                            } else {
                                $posterSrc = $cfg['fallbackPoster'] ?? 'img/3.jpg';
                            }
                            [$topicIconClass, $topicSubTag] = getProgramTopicVisual((string)$row['title']);

                            $plans = decodeProgramPlans($row);
                            $topicWaHref = !empty($row['whatsapp_message'])
                                ? ('https://wa.me/+916238795437?text=' . rawurlencode((string)$row['whatsapp_message']))
                                : $cfg['closedHref'];
                            $regHref = $isOpen ? call_user_func($cfg['regUrlBuilder'], $row) : $topicWaHref;
                            $regText = $isOpen ? 'Register Now' : $cfg['closedText'];
                            $anchorSlug = strtoupper(preg_replace('/[^A-Za-z0-9]+/', '-', trim($cfg['typeLabel']))) . '-' . $itemId;

                            $isoDate = '';
                            if ($isOpen) {
                                $rawDt = trim((string)($row['event_datetime'] ?? ''));
                                if ($rawDt === '' && ($cfg['posterType'] ?? '') === 'internship') {
                                    $rawDt = '2026-12-20 09:00:00';
                                }
                                if ($rawDt !== '') {
                                    $ts = strtotime($rawDt);
                                    if ($ts && $ts > time()) {
                                        $isoDate = date('c', $ts);
                                    }
                                }
                            }

                            $payload = htmlspecialchars(json_encode([
                                'id' => $itemId,
                                'anchor' => $anchorSlug,
                                'type' => $cfg['typeLabel'],
                                'title' => $row['title'],
                                'description' => $row['description'] ?? '',
                                'status' => $statusLabel,
                                'statusClass' => $statusBadgeClass,
                                'isOpen' => $isOpen,
                                'isoDate' => $isoDate,
                                'hasPoster' => $hasCustomPoster,
                                'poster' => $posterSrc,
                                'topicIcon' => $topicIconClass,
                                'topicSub' => $topicSubTag,
                                'regHref' => $regHref,
                                'regText' => $regText,
                                'plans' => $plans
                            ], JSON_UNESCAPED_UNICODE), ENT_QUOTES);
                        ?>
                        <?php $isPinnedItem = !empty($row['is_pinned']); ?>
                        <div class="<?php echo $hasCustomPoster ? 'col-12' : 'col-12 col-md-6 col-lg-4'; ?> program-item" id="<?php echo htmlspecialchars($anchorSlug); ?>" data-status="<?php echo $statusSlug; ?>" data-pinned="<?php echo $isPinnedItem ? '1' : '0'; ?>">
                            <article class="event-card<?php echo $hasCustomPoster ? ' event-card--featured' : ''; ?>">
                                <div class="event-card-top">
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <span class="event-badge-cat"><?php echo htmlspecialchars($cfg['typeLabel']); ?></span>
                                        <?php if ($isPinnedItem): ?>
                                            <span class="badge bg-warning text-dark fw-bold" style="font-size:0.68rem;border-radius:999px;padding:4px 9px;"><i class="fas fa-thumbtack me-1"></i> Pinned</span>
                                        <?php endif; ?>
                                    </div>
                                    <span class="event-badge-seats <?php echo $statusBadgeClass; ?>">
                                        <?php echo htmlspecialchars($statusLabel); ?>
                                    </span>
                                </div>

                                <?php if ($hasCustomPoster): ?><div class="row g-0 align-items-stretch flex-grow-1"><?php endif; ?>

                                <?php if ($hasCustomPoster): ?>
                                    <div class="col-12 col-md-5 col-lg-4">
                                        <div class="poster-wrap" onclick="openPosterModal('<?php echo htmlspecialchars($posterSrc, ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['title'], ENT_QUOTES); ?>')">
                                            <img src="<?php echo htmlspecialchars($posterSrc); ?>" alt="<?php echo htmlspecialchars($row['title']); ?> Poster" loading="<?php echo $isFirstPoster ? 'eager' : 'lazy'; ?>"<?php if ($isFirstPoster): ?> fetchpriority="high"<?php endif; ?> decoding="async">
                                            <span class="poster-zoom-hint"><i class="fas fa-expand-alt"></i> Full Poster</span>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <div class="topic-mini-banner">
                                        <div class="topic-mini-icon"><i class="<?php echo htmlspecialchars($topicIconClass); ?>"></i></div>
                                        <div class="topic-mini-meta">
                                            <span class="topic-mini-sub"><?php echo htmlspecialchars($topicSubTag); ?></span>
                                            <span class="topic-mini-mode"><i class="fas fa-laptop-house me-1 text-info"></i> Offline &amp; Online</span>
                                        </div>
                                    </div>
                                <?php endif; ?>

                                <div class="<?php echo $hasCustomPoster ? 'col-12 col-md-7 col-lg-8 d-flex flex-column' : 'd-flex flex-column flex-grow-1'; ?>">
                                <div class="event-body">
                                    <h2 class="event-title"><?php echo htmlspecialchars($row['title']); ?></h2>
                                    <p class="event-desc-preview"><?php echo htmlspecialchars($row['description'] ?? ''); ?></p>

                                    <?php if ($isOpen && $isoDate !== ''): ?>
                                        <div class="countdown-box" data-countdown="<?php echo htmlspecialchars($isoDate); ?>">
                                            <div class="countdown-label"><i class="far fa-clock me-1"></i> Starts In</div>
                                            <div class="countdown-grid">
                                                <div class="time-unit"><span class="num cd-days">00</span><span class="lbl">Days</span></div>
                                                <div class="time-unit"><span class="num cd-hours">00</span><span class="lbl">Hrs</span></div>
                                                <div class="time-unit"><span class="num cd-mins">00</span><span class="lbl">Min</span></div>
                                                <div class="time-unit"><span class="num cd-secs">00</span><span class="lbl">Sec</span></div>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <?php if (!empty($plans)): ?>
                                        <div class="payment-mini-grid">
                                            <?php foreach ($plans as $plan): ?>
                                                <div class="payment-mini-box">
                                                    <span class="payment-mini-label"><?php echo htmlspecialchars($plan['label']); ?></span>
                                                    <span class="payment-mini-price">₹<?php echo htmlspecialchars(ltrim($plan['amount'], '₹Rs. ')); ?></span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>

                                    <div class="event-actions">
                                        <button type="button" class="btn-details" onclick="openDetailsModal(this)" data-program="<?php echo $payload; ?>">
                                            <i class="fas fa-info-circle me-1"></i> More Details
                                        </button>

                                        <?php $isInternalReg = (strpos($regHref, 'internship_register.php') === 0); ?>
                                        <a href="<?php echo htmlspecialchars($regHref); ?>"<?php echo $isInternalReg ? '' : ' target="_blank"'; ?> class="btn-register">
                                            <i class="fas fa-ticket-alt me-1"></i> <?php echo htmlspecialchars($regText); ?>
                                        </a>

                                        <button type="button" class="btn-share"
                                            onclick="shareProgram('<?php echo htmlspecialchars($anchorSlug, ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['title'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($statusLabel, ENT_QUOTES); ?>')">
                                            <i class="fas fa-share-alt"></i> Share
                                        </button>
                                    </div>
                                </div>
                                </div>
                                <?php if ($hasCustomPoster): ?></div><?php endif; ?>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
                <div id="noFilterMatch" class="empty-state d-none mt-4">
                    <h4 class="text-white mb-2">No programs found in this filter</h4>
                    <p class="text-light mb-0">Try selecting "All Programs" to view everything available.</p>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Big Full-Page Details Modal -->
    <div class="modal fade details-fullscreen-modal" id="programDetailsModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-fullscreen">
            <div class="modal-content">
                <div class="details-topbar">
                    <div class="container d-flex justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="event-badge-cat" id="pDetTypeBadge"><?php echo htmlspecialchars($cfg['typeLabel']); ?></span>
                            <span class="event-badge-seats seats-open" id="pDetStatusBadge">Open</span>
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
                                <div class="details-poster-box mb-3" id="pDetPosterBox">
                                    <img id="pDetPosterImg" src="" alt="Full Poster" onclick="openPosterModal(this.src, document.getElementById('pDetTitle').textContent)">
                                    <div class="small text-info mt-2"><i class="fas fa-search-plus me-1"></i> Click poster to zoom</div>
                                </div>
                                <div class="details-topic-card mb-3 d-none" id="pDetTopicBox">
                                    <div class="details-topic-icon"><i id="pDetTopicIcon" class="fas fa-laptop-code"></i></div>
                                    <h4 class="text-white fw-bold mb-1" id="pDetTopicTitle"></h4>
                                    <p class="small text-info mb-0" id="pDetTopicSub"></p>
                                </div>
                                <div class="countdown-box mb-3 d-none" id="pDetCountdownBox" data-countdown="">
                                    <div class="countdown-label"><i class="far fa-clock me-1"></i> <span class="cd-label-text">Starts In</span></div>
                                    <div class="countdown-grid">
                                        <div class="time-unit"><span class="num cd-days">00</span><span class="lbl">Days</span></div>
                                        <div class="time-unit"><span class="num cd-hours">00</span><span class="lbl">Hrs</span></div>
                                        <div class="time-unit"><span class="num cd-mins">00</span><span class="lbl">Min</span></div>
                                        <div class="time-unit"><span class="num cd-secs">00</span><span class="lbl">Sec</span></div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-7">
                                <div class="details-info-panel">
                                    <h2 class="text-white fw-bold mb-3" id="pDetTitle">Program Title</h2>

                                    <div id="pDetPlansSection" class="mb-4 d-none">
                                        <h5 class="text-info fw-bold mb-2"><i class="fas fa-rupee-sign me-1"></i> Payment &amp; Package Options</h5>
                                        <div class="details-plan-grid" id="pDetPlansGrid"></div>
                                    </div>

                                    <h5 class="text-info fw-bold mb-2"><i class="fas fa-align-left me-1"></i> Complete Program Details</h5>
                                    <div class="details-full-desc mb-4" id="pDetDescription"></div>

                                    <div class="d-flex flex-wrap gap-2 pt-3 border-top border-secondary">
                                        <a id="pDetRegBtn" href="#" target="_blank" class="btn-register px-4 py-2">
                                            <i class="fas fa-ticket-alt me-1"></i> Register Now
                                        </a>
                                        <button type="button" id="pDetShareBtn" class="btn-share px-4 py-2">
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
                    <h5 class="modal-title text-info" id="posterModalTitle">Poster</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body text-center p-2 bg-black">
                    <img id="posterModalImg" src="" alt="Poster Full View" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </div>

    <!-- Share Fallback Modal -->
    <div class="modal fade" id="shareModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title text-info"><i class="fas fa-share-alt me-2"></i> Share Program</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-light mb-3" id="shareProgramSummary"></p>
                    <div class="d-grid gap-2">
                        <a id="shareWhatsAppLink" href="#" target="_blank" class="btn btn-success">
                            <i class="fab fa-whatsapp me-2"></i> Share on WhatsApp
                        </a>
                        <a id="shareLinkedInLink" href="#" target="_blank" class="btn btn-primary">
                            <i class="fab fa-linkedin-in me-2"></i> Share on LinkedIn
                        </a>
                        <button type="button" id="copyProgramLinkBtn" class="btn btn-outline-info">
                            <i class="far fa-copy me-2"></i> Copy Program Link
                        </button>
                    </div>
                    <div id="copyFeedback" class="text-info small text-center mt-2 d-none">
                        Program link copied to clipboard!
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include __DIR__ . '/site_footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" defer></script>
    <script>
        let activeProgramFilter = 'all';
        const programSearchInput = document.getElementById('programSearchInput');
        const programSearchClear = document.getElementById('programSearchClear');
        const programResultCount = document.getElementById('programResultCount');

        function applyProgramFilters() {
            const q = programSearchInput ? programSearchInput.value.trim().toLowerCase() : '';
            if (programSearchClear) {
                programSearchClear.classList.toggle('visible', q.length > 0);
            }
            const items = document.querySelectorAll('.program-item');
            let visibleCount = 0;

            items.forEach(item => {
                const st = item.getAttribute('data-status');
                const matchesStatus = (activeProgramFilter === 'all' || st === activeProgramFilter || (activeProgramFilter === 'closed' && st === 'upcoming'));
                const haystack = (item.textContent || '').toLowerCase();
                const matchesQuery = (q === '' || haystack.indexOf(q) !== -1);
                if (matchesStatus && matchesQuery) {
                    item.classList.remove('d-none');
                    visibleCount++;
                } else {
                    item.classList.add('d-none');
                }
            });

            if (programResultCount) {
                programResultCount.textContent = q !== ''
                    ? `Showing ${visibleCount} matching program${visibleCount === 1 ? '' : 's'} for "${programSearchInput.value.trim()}"`
                    : `Showing ${visibleCount} program${visibleCount === 1 ? '' : 's'}`;
            }

            const noMatch = document.getElementById('noFilterMatch');
            if (noMatch) noMatch.classList.toggle('d-none', visibleCount > 0);
        }

        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                activeProgramFilter = btn.getAttribute('data-filter') || 'all';
                applyProgramFilters();
            });
        });

        if (programSearchInput) {
            programSearchInput.addEventListener('input', applyProgramFilters);
        }
        if (programSearchClear && programSearchInput) {
            programSearchClear.addEventListener('click', () => {
                programSearchInput.value = '';
                applyProgramFilters();
                programSearchInput.focus();
            });
        }
        function sortProgramsByCountdown() {
            const grid = document.getElementById('programsGrid');
            if (!grid) return;
            const now = Date.now();
            const items = Array.from(grid.querySelectorAll(':scope > .program-item'));
            const list = items.map((el, idx) => {
                const isPinned = (el.getAttribute('data-pinned') === '1') ? 1 : 0;
                const isClosed = (el.getAttribute('data-status') === 'closed') || !!el.querySelector('.seats-closed, .btn-register.disabled');
                const box = el.querySelector('.countdown-box');
                let diff = Infinity;
                if (box) {
                    const startMs = Date.parse(box.getAttribute('data-countdown-start') || '');
                    const endMs = Date.parse(box.getAttribute('data-countdown-end') || '');
                    const targetMs = Date.parse(box.getAttribute('data-countdown') || '');
                    if (!isNaN(endMs)) {
                        if (!isNaN(startMs) && now < startMs) diff = startMs - now;
                        else if (now <= endMs) diff = endMs - now;
                    } else if (!isNaN(targetMs) && targetMs > now) {
                        diff = targetMs - now;
                    }
                }
                const hasTimer = Number.isFinite(diff) && diff >= 0;
                return { el, idx, isPinned, isClosed: isClosed ? 1 : 0, noTimer: hasTimer ? 0 : 1, diff };
            });
            list.sort((a, b) => {
                if (a.isPinned !== b.isPinned) return b.isPinned - a.isPinned;
                if (a.isClosed !== b.isClosed) return a.isClosed - b.isClosed;
                if (a.noTimer !== b.noTimer) return a.noTimer - b.noTimer;
                if (a.diff !== b.diff) return a.diff - b.diff;
                return a.idx - b.idx;
            });
            list.forEach(entry => grid.appendChild(entry.el));
        }

        sortProgramsByCountdown();
        applyProgramFilters();

        // Live countdown timers (pre-cached DOM references & timestamps for low CPU)
        const countdownEntries = Array.from(document.querySelectorAll('.countdown-box')).map(box => {
            const targetStr = box.getAttribute('data-countdown');
            const startStr = box.getAttribute('data-countdown-start');
            const endStr = box.getAttribute('data-countdown-end');
            return {
                box,
                targetMs: targetStr ? Date.parse(targetStr) : NaN,
                startMs: startStr ? Date.parse(startStr) : NaN,
                endMs: endStr ? Date.parse(endStr) : NaN,
                baseLabel: box.getAttribute('data-countdown-label') || '',
                labelEl: box.querySelector('.cd-label-text'),
                dEl: box.querySelector('.cd-days'),
                hEl: box.querySelector('.cd-hours'),
                mEl: box.querySelector('.cd-mins'),
                sEl: box.querySelector('.cd-secs')
            };
        });
        const detCdEntry = countdownEntries.find(e => e.box.id === 'pDetCountdownBox') || null;

        function updateCountdowns() {
            const now = Date.now();
            const pad = n => String(n).padStart(2, '0');
            countdownEntries.forEach(entry => {
                const { box, targetMs, startMs, endMs, baseLabel, labelEl, dEl, hEl, mEl, sEl } = entry;
                const hasWindow = !isNaN(endMs);
                let diff = NaN;

                if (hasWindow) {
                    if (!isNaN(startMs) && now < startMs) {
                        diff = startMs - now;
                        box.classList.remove('d-none', 'is-ongoing', 'is-ended');
                        if (labelEl) labelEl.textContent = baseLabel || 'Starts In';
                    } else if (now <= endMs) {
                        diff = endMs - now;
                        box.classList.remove('d-none', 'is-ended');
                        box.classList.add('is-ongoing');
                        if (labelEl) labelEl.textContent = 'Live Now • Ends In';
                    } else {
                        box.classList.remove('d-none', 'is-ongoing');
                        box.classList.add('is-ended');
                        if (labelEl) labelEl.textContent = 'Batch Completed';
                        if (dEl) dEl.textContent = '00';
                        if (hEl) hEl.textContent = '00';
                        if (mEl) mEl.textContent = '00';
                        if (sEl) sEl.textContent = '00';
                        return;
                    }
                } else {
                    if (isNaN(targetMs)) {
                        box.classList.add('d-none');
                        return;
                    }
                    diff = targetMs - now;
                    if (diff <= 0) {
                        box.classList.add('d-none');
                        return;
                    }
                    box.classList.remove('d-none', 'is-ongoing', 'is-ended');
                }

                const days = Math.floor(diff / 86400000);
                const hours = Math.floor((diff / 3600000) % 24);
                const mins = Math.floor((diff / 60000) % 60);
                const secs = Math.floor((diff / 1000) % 60);

                if (dEl) dEl.textContent = pad(days);
                if (hEl) hEl.textContent = pad(hours);
                if (mEl) mEl.textContent = pad(mins);
                if (sEl) sEl.textContent = pad(secs);
            });
        }
        if (countdownEntries.length > 0) {
            updateCountdowns();
            setInterval(updateCountdowns, 1000);
        }

        function escapeHtmlText(str) {
            return String(str || '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function openPosterModal(src, title) {
            document.getElementById('posterModalImg').src = src;
            document.getElementById('posterModalTitle').textContent = title;
            new bootstrap.Modal(document.getElementById('posterModal')).show();
        }

        function openDetailsModal(btn) {
            const data = JSON.parse(btn.getAttribute('data-program'));
            document.getElementById('pDetTypeBadge').textContent = data.type;
            const statusBadge = document.getElementById('pDetStatusBadge');
            statusBadge.textContent = data.status;
            statusBadge.className = (data.statusClass === 'rtx-badge-live-open')
                ? 'rtx-badge-live-open'
                : ('event-badge-seats ' + (data.statusClass || (data.isOpen ? 'seats-open' : 'seats-closed')));
            const posterBox = document.getElementById('pDetPosterBox');
            const topicBox = document.getElementById('pDetTopicBox');
            if (data.hasPoster) {
                posterBox.classList.remove('d-none');
                topicBox.classList.add('d-none');
                document.getElementById('pDetPosterImg').src = data.poster;
            } else {
                posterBox.classList.add('d-none');
                topicBox.classList.remove('d-none');
                document.getElementById('pDetTopicIcon').className = data.topicIcon || 'fas fa-laptop-code';
                document.getElementById('pDetTopicTitle').textContent = data.title;
                document.getElementById('pDetTopicSub').textContent = (data.topicSub || '') + ' • Offline & Online';
            }
            document.getElementById('pDetTitle').textContent = data.title;
            document.getElementById('pDetDescription').innerHTML = escapeHtmlText(data.description).replace(/\r?\n/g, '<br>');

            if (detCdEntry) {
                const modalLabel = data.countdownLabel || 'Starts In';
                detCdEntry.targetMs = data.isoDate ? Date.parse(data.isoDate) : NaN;
                detCdEntry.startMs = data.isoDate ? Date.parse(data.isoDate) : NaN;
                detCdEntry.endMs = data.endIsoDate ? Date.parse(data.endIsoDate) : NaN;
                detCdEntry.baseLabel = modalLabel;
                detCdEntry.box.setAttribute('data-countdown', data.isoDate || '');
                if (data.endIsoDate) {
                    detCdEntry.box.setAttribute('data-countdown-start', data.isoDate || '');
                    detCdEntry.box.setAttribute('data-countdown-end', data.endIsoDate);
                } else {
                    detCdEntry.box.removeAttribute('data-countdown-start');
                    detCdEntry.box.removeAttribute('data-countdown-end');
                }
                if (detCdEntry.labelEl) detCdEntry.labelEl.textContent = modalLabel;
                updateCountdowns();
            }

            const regBtn = document.getElementById('pDetRegBtn');
            regBtn.href = data.regHref;
            if (String(data.regHref || '').indexOf('internship_register.php') === 0) {
                regBtn.removeAttribute('target');
            } else {
                regBtn.setAttribute('target', '_blank');
            }
            regBtn.innerHTML = '<i class="fas fa-ticket-alt me-1"></i> ' + escapeHtmlText(data.regText);

            const plansSection = document.getElementById('pDetPlansSection');
            const plansGrid = document.getElementById('pDetPlansGrid');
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
                    plansGrid.appendChild(card);
                });
            } else {
                plansSection.classList.add('d-none');
            }

            document.getElementById('pDetShareBtn').onclick = () => {
                shareProgram(data.anchor, data.title, data.status);
            };

            new bootstrap.Modal(document.getElementById('programDetailsModal')).show();
        }

        window.addEventListener('DOMContentLoaded', () => {
            const hash = window.location.hash ? window.location.hash.slice(1) : '';
            if (!hash) return;
            const target = document.getElementById(hash);
            if (target) target.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });

        let currentShareUrl = '';
        function shareProgram(anchorSlug, title, statusStr) {
            const baseUrl = window.location.href.split('#')[0];
            currentShareUrl = baseUrl + '#' + anchorSlug;
            const shareText = `${title} (${statusStr}). Check details & register at Retechnox:`;

            if (navigator.share) {
                navigator.share({ title: title + ' | Retechnox', text: shareText, url: currentShareUrl }).catch(() => {});
                return;
            }

            document.getElementById('shareProgramSummary').textContent = `${title} • ${statusStr}`;
            document.getElementById('shareWhatsAppLink').href = 'https://wa.me/?text=' + encodeURIComponent(shareText + ' ' + currentShareUrl);
            document.getElementById('shareLinkedInLink').href = 'https://www.linkedin.com/sharing/share-offsite/?url=' + encodeURIComponent(currentShareUrl);
            document.getElementById('copyFeedback').classList.add('d-none');
            new bootstrap.Modal(document.getElementById('shareModal')).show();
        }

        document.getElementById('copyProgramLinkBtn').addEventListener('click', () => {
            if (!currentShareUrl) return;
            navigator.clipboard.writeText(currentShareUrl).then(() => {
                document.getElementById('copyFeedback').classList.remove('d-none');
            }).catch(() => {
                window.prompt('Copy this link:', currentShareUrl);
            });
        });
    </script>
<?php include __DIR__ . '/nav_loader.php'; ?>
</body>

</html>
