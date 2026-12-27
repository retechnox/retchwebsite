<?php
date_default_timezone_set('Asia/Kolkata');
require_once __DIR__ . '/includes/data_cache.php';
require_once __DIR__ . '/includes/reg_topic_cards.php';
require_once __DIR__ . '/includes/seo_head.php';

function ensureUpcomingEventsSchema(PDO $pdo): void
{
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
            url_slug VARCHAR(150) DEFAULT NULL,
            status ENUM('open', 'closed') NOT NULL DEFAULT 'open',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $hasPaymentPlansCol = $pdo->query("SHOW COLUMNS FROM upcoming_events LIKE 'payment_plans'")->fetch();
    if (!$hasPaymentPlansCol) {
        $pdo->exec("ALTER TABLE upcoming_events ADD COLUMN payment_plans TEXT DEFAULT NULL AFTER available_seats");
    }
    $hasUrlSlugCol = $pdo->query("SHOW COLUMNS FROM upcoming_events LIKE 'url_slug'")->fetch();
    if (!$hasUrlSlugCol) {
        $pdo->exec("ALTER TABLE upcoming_events ADD COLUMN url_slug VARCHAR(150) DEFAULT NULL AFTER register_link");
    }
}

function normalizeEventSlug(?string $raw): ?string
{
    $clean = trim((string)$raw);
    if (strpos($clean, '#') !== false) {
        $clean = substr($clean, strrpos($clean, '#') + 1);
    }
    $clean = trim($clean);
    if ($clean === '') {
        return null;
    }
    $clean = preg_replace('/[^A-Za-z0-9_-]+/', '-', $clean);
    $clean = trim((string)$clean, '-_');
    return $clean !== '' ? substr($clean, 0, 140) : null;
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

$events = rtxCacheGet('upcoming_events', 3600);
if ($events === null || (!empty($events) && !array_key_exists('is_pinned', $events[0]))) {
    $pdo = include __DIR__ . '/db.php';
    require_once __DIR__ . '/includes/seed_catalog_topics.php';
    ensureProgramTablesAndSeed($pdo);

    $eventsQuerySql = "
        SELECT id, title, category, description, event_datetime, venue_mode, available_seats,
               payment_plans, poster_image, LENGTH(poster_data) AS poster_len, register_link, url_slug, is_pinned, status
        FROM upcoming_events
        ORDER BY is_pinned DESC, FIELD(status, 'open', 'closed'), event_datetime ASC
    ";

    try {
        $stmt = $pdo->query($eventsQuerySql);
        $baseEvents = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        ensureUpcomingEventsSchema($pdo);
        $stmt = $pdo->query($eventsQuerySql);
        $baseEvents = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Separate existing regular events (kept first) from synced internship rows
    $regularEvents = [];
    $syncedByInternId = [];
    foreach ($baseEvents as $baseRow) {
        $rl = trim((string)($baseRow['register_link'] ?? ''));
        if (preg_match('/^internship_register\.php\?intern_id=(\d+)/', $rl, $m)) {
            $syncedByInternId[(int)$m[1]] = $baseRow;
        } else {
            $regularEvents[] = $baseRow;
        }
    }

    // Append all open internships after existing upcoming event posts
    $openInternEvents = [];
    try {
        $openInternRows = $pdo->query("
            SELECT id, title, description, payment_plans, display_image,
                   LENGTH(poster_data) AS poster_len, event_datetime, is_pinned, status, created_at
            FROM internships
            WHERE status = 'open'
            ORDER BY is_pinned DESC, created_at DESC
        ")->fetchAll(PDO::FETCH_ASSOC);

        foreach ($openInternRows as $inRow) {
            $inId = (int)$inRow['id'];
            $synced = $syncedByInternId[$inId] ?? null;

            $relImg = ltrim((string)($inRow['display_image'] ?? ''), '/');
            $posterImg = '';
            if ($relImg !== '') {
                $posterImg = (strpos($relImg, 'admin/') === 0) ? $relImg : ('admin/intern/' . $relImg);
            } elseif (!empty($synced['poster_image'])) {
                $posterImg = (string)$synced['poster_image'];
            }

            $hasInternPosterData = !empty($inRow['poster_len']);
            $posterLen = $hasInternPosterData
                ? (int)$inRow['poster_len']
                : (int)($synced['poster_len'] ?? 0);
            $posterType = $hasInternPosterData ? 'internship' : (!empty($synced['poster_len']) ? 'event' : 'internship');
            $posterId = $hasInternPosterData ? $inId : (!empty($synced['id']) ? (int)$synced['id'] : $inId);

            $evDt = trim((string)($inRow['event_datetime'] ?? ''));
            if ($evDt === '') {
                $evDt = trim((string)($synced['event_datetime'] ?? ''));
            }
            if ($evDt === '') {
                $evDt = '2026-12-20 09:00:00';
            }

            $seats = ($synced !== null && (int)$synced['available_seats'] > 0) ? (int)$synced['available_seats'] : 30;

            $openInternEvents[] = [
                'id' => !empty($synced['id']) ? (int)$synced['id'] : (100000 + $inId),
                'poster_type' => $posterType,
                'poster_id' => $posterId,
                'fallback_poster' => 'img/3.jpg',
                'title' => $inRow['title'],
                'category' => 'Internship',
                'description' => $inRow['description'] ?? '',
                'event_datetime' => $evDt,
                'venue_mode' => !empty($synced['venue_mode']) ? $synced['venue_mode'] : 'Online / Offline',
                'available_seats' => $seats,
                'payment_plans' => $inRow['payment_plans'],
                'poster_image' => $posterImg,
                'poster_len' => $posterLen,
                'register_link' => 'internship_register.php?intern_id=' . $inId,
                'url_slug' => !empty($synced['url_slug']) ? $synced['url_slug'] : ('INTERNSHIP-' . $inId),
                'is_pinned' => (!empty($inRow['is_pinned']) || !empty($synced['is_pinned'])) ? 1 : 0,
                'status' => 'open',
            ];
        }
    } catch (PDOException $e) {
        $openInternEvents = [];
    }

    $events = array_merge($regularEvents, $openInternEvents);
    rtxCacheSet('upcoming_events', $events);
}
if (isset($_GET['warm'])) {
    require_once __DIR__ . '/includes/reg_system.php';
    rtxRegGetPublicData($pdo ?? null);
    header('Content-Type: application/json; charset=UTF-8');
    echo '{"ok":true}';
    exit;
}

$preloadFirstPosterUrl = '';
if (!empty($events[0])) {
    $ev0 = $events[0];
    if (!empty($ev0['poster_image']) && is_file(__DIR__ . '/' . $ev0['poster_image'])) {
        $preloadFirstPosterUrl = $ev0['poster_image'];
    } elseif (!empty($ev0['poster_len'])) {
        $pt0 = $ev0['poster_type'] ?? 'event';
        $pid0 = (int)($ev0['poster_id'] ?? $ev0['id']);
        $preloadFirstPosterUrl = 'poster.php?type=' . rawurlencode($pt0) . '&id=' . $pid0 . '&v=' . (int)$ev0['poster_len'] . '&thumb=1';
    }
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php if ($preloadFirstPosterUrl !== ''): ?>
    <link rel="preload" as="image" href="<?php echo htmlspecialchars($preloadFirstPosterUrl); ?>" fetchpriority="high">
    <?php endif; ?>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <meta name="color-scheme" id="rtxColorScheme" content="<?php echo stripos($_SERVER['HTTP_USER_AGENT'] ?? '', 'SamsungBrowser') !== false ? 'light dark' : 'only light'; ?>">
    <meta name="supported-color-schemes" content="<?php echo stripos($_SERVER['HTTP_USER_AGENT'] ?? '', 'SamsungBrowser') !== false ? 'light dark' : 'only light'; ?>">
    <meta name="darkreader-lock">
    <meta name="theme-color" content="#ffffff">
    <script>if(/SamsungBrowser/i.test(navigator.userAgent)){document.documentElement.classList.add('rtx-samsung-browser');}</script>
<?php
    $eventSchemaList = [];
    foreach (array_slice($events ?? [], 0, 10) as $evIdx => $evRow) {
        $evTitle = trim((string)($evRow['title'] ?? ''));
        $evDt = trim((string)($evRow['event_datetime'] ?? ''));
        if ($evTitle === '' || $evDt === '') continue;
        $eventSchemaList[] = [
            '@type' => 'ListItem',
            'position' => $evIdx + 1,
            'item' => [
                '@type' => 'Event',
                'name' => $evTitle,
                'startDate' => date('c', strtotime($evDt)),
                'eventAttendanceMode' => 'https://schema.org/MixedEventAttendanceMode',
                'organizer' => ['@id' => 'https://retechnox.in/#organization'],
            ],
        ];
    }
    rtxRenderSeoHead([
        'title' => 'Upcoming Events, Live KTU Internships & Batch Dates | Retechnox Technologies LLP',
        'description' => 'Check live upcoming event dates, online & offline KTU engineering internships, May–June & winter schedules, countdown timers, seats open, and register instantly at ISO Certified & MSME Registered Retechnox Technologies LLP.',
        'keywords' => 'Retechnox upcoming events, KTU internship dates, May June internships, live internship seats, Ernakulam offline internship, online internship after 7 PM, KTU activity points events, workshops Kerala',
        'canonical' => 'https://retechnox.in/event-dec2026',
        'ogImage' => 'https://retechnox.in/img/card_events.jpg',
        'breadcrumbs' => [
            ['name' => 'Home', 'url' => 'https://retechnox.in/'],
            ['name' => 'Upcoming Dates & Live Internships', 'url' => 'https://retechnox.in/event-dec2026'],
        ],
        'extraGraph' => !empty($eventSchemaList) ? [[
            '@type' => 'ItemList',
            'name' => 'Upcoming Retechnox Internships & Events',
            'itemListElement' => $eventSchemaList,
        ]] : [],
    ]);
?>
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

<?php include __DIR__ . '/includes/site_chrome_css.php'; ?>

        .events-hero,
        .events-section {
            position: relative;
            z-index: 2;
        }

        a, button, .btn, .filter-btn, .poster-wrap {
            touch-action: manipulation;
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
            height: 210px;
            object-fit: contain;
            display: block;
            border-radius: 8px;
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
            min-height: 2.64em;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .event-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 4px 12px;
            margin-bottom: 8px;
            font-size: 0.78rem;
            color: #cbd5e1;
            min-height: 36px;
            align-content: flex-start;
        }

        .event-meta i {
            color: var(--rtx-light-blue);
            width: 16px;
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

        /* Full-Text Payment Boxes inside Dark Blue Card */
        .payment-mini-grid {
            display: flex;
            flex-direction: column;
            gap: 5px;
            margin-bottom: 9px;
            min-height: 0;
        }

        .payment-mini-box {
            background: rgba(5, 10, 20, 0.72);
            border: 1px solid rgba(56, 189, 248, 0.32);
            border-radius: 8px;
            padding: 6px 10px;
            min-height: 38px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .payment-mini-more {
            background: rgba(14, 165, 233, 0.14);
            border: 1px dashed rgba(56, 189, 248, 0.45);
            border-radius: 8px;
            padding: 5px 10px;
            color: var(--rtx-light-blue);
            font-size: 0.73rem;
            font-weight: 600;
            text-align: center;
            cursor: pointer;
            transition: background 0.2s ease, border-color 0.2s ease;
        }

        .payment-mini-more:hover {
            background: rgba(14, 165, 233, 0.25);
            border-color: var(--rtx-light-blue);
            color: #ffffff;
        }

        .payment-mini-label {
            font-size: 0.73rem;
            color: #e2e8f0;
            line-height: 1.3;
            white-space: normal;
            word-break: break-word;
            flex: 1;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .payment-mini-price {
            font-size: 0.88rem;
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
            border-radius: 8px;
            padding: 6px 10px;
            margin-top: auto;
            margin-bottom: 9px;
            font-size: 0.78rem;
            color: #e2e8f0;
        }

        .seats-bar-row strong {
            color: var(--rtx-light-blue);
        }

        .event-actions {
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
                padding: 12px 0 76px;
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
                height: 220px;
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
                min-height: auto;
            }
            .event-meta {
                font-size: 0.75rem;
                gap: 4px 10px;
                min-height: auto;
                margin-bottom: 8px;
            }
            .payment-mini-grid {
                min-height: 0;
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
<?php include __DIR__ . '/includes/google_tag.php'; ?>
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

    <?php $activeNav = 'upcoming_events.php'; include __DIR__ . '/includes/site_header.php'; ?>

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
                <div class="d-flex flex-wrap justify-content-center gap-2 mb-3">
                    <a href="internship_register.php?mode=online" class="btn btn-primary fw-bold px-3 py-2" style="border-radius:10px;background:#0ea5e9;border-color:#0ea5e9;">
                        <i class="fas fa-laptop-code me-1"></i> Register Online Internship (Dec 20 – Jan 11)
                    </a>
                    <a href="internship_register.php?mode=offline" class="btn btn-outline-primary fw-bold px-3 py-2" style="border-radius:10px;">
                        <i class="fas fa-building me-1"></i> Register Offline Internship – Ernakulam (Dec 20–30)
                    </a>
                    <a href="tuition_register.php" class="btn btn-info fw-bold text-dark px-3 py-2" style="border-radius:10px;">
                        <i class="fas fa-chalkboard-teacher me-1"></i> Register KTU Tuitions
                    </a>
                    <a href="https://wa.me/?text=<?php echo rawurlencode('Explore Retechnox Live Events, Internships & Open Seats — Register Now: https://retechnox.in/event-dec2026'); ?>" target="_blank" class="btn btn-success fw-bold px-3 py-2" style="border-radius:10px;">
                        <i class="fab fa-whatsapp me-1"></i> Share Events Link
                    </a>
                </div>
                <div class="rtx-page-search-wrap">
                    <i class="fas fa-search rtx-page-search-icon" aria-hidden="true"></i>
                    <input type="search" id="eventSearchInput" class="rtx-page-search-input"
                        value="<?php echo htmlspecialchars(trim((string)($_GET['q'] ?? ''))); ?>"
                        placeholder="Search topic, date, Online / Offline, Python, AI, Full Stack..."
                        aria-label="Search upcoming events and topics">
                    <button type="button" id="eventSearchClear" class="rtx-page-search-clear" aria-label="Clear search">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div class="filter-bar">
                    <button type="button" class="filter-btn active" data-filter="all">All Programs</button>
                    <button type="button" class="filter-btn" data-filter="Internship">Internships</button>
                    <button type="button" class="filter-btn" data-filter="Workshop">Workshops</button>
                    <button type="button" class="filter-btn" data-filter="Internship &amp; Workshop">Internships &amp; Workshops</button>
                    <button type="button" class="filter-btn" data-filter="Event">Events</button>
                    <button type="button" class="filter-btn" data-filter="Tuition">Tuitions</button>
                    <button type="button" class="filter-btn" data-filter="Master Course">Master Courses</button>
                </div>
                <div class="rtx-result-count" id="eventResultCount"></div>
            </div>
        </div>
    </header>

    <!-- Events Grid -->
    <main class="events-section">
        <div class="container">
            <!-- 2027 South India's Mega Summer Internship Series Feature Box -->
            <div class="mb-4 p-4 rounded-4 text-white position-relative overflow-hidden" style="background:linear-gradient(135deg,#050a14 0%,#0c1d33 55%,#132f51 100%);border:1.5px solid rgba(56,189,248,0.45);box-shadow:0 16px 38px rgba(5,10,20,0.16);">
                <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
                    <div>
                        <span class="badge rounded-pill mb-2" style="background:rgba(56,189,248,0.2);color:#7dd3fc;border:1px solid rgba(56,189,248,0.45);font-size:0.74rem;padding:6px 12px;">
                            <i class="fas fa-sun me-1"></i> 2027 SOUTH INDIA'S MEGA INTERNSHIP SERIES
                        </span>
                        <h2 class="h4 fw-bold mb-1 text-white">Summer Internship 2027 &mdash; April, May, June &amp; July</h2>
                        <p class="small mb-0" style="color:#cbd5e1;max-width:780px;">
                            1 Week to 3 Month programs across <strong>18+ Tech Topics</strong> in <strong>Fully Online</strong> &amp; <strong>Offline (Kochi, Kozhikode, Thiruvananthapuram)</strong> modes. Also open for <strong>Campus Ambassador</strong> &amp; <strong>Business Executive Development Team</strong> applications.
                        </p>
                    </div>
                    <div class="d-flex flex-wrap gap-2 flex-shrink-0">
                        <a href="summer-internship-2027" class="btn btn-info fw-bold text-dark px-4 py-2" style="border-radius:11px;">
                            <i class="fas fa-rocket me-1"></i> Explore &amp; Pre-Register 2027
                        </a>
                    </div>
                </div>
            </div>
            <?php
                $regTopicCardsList = rtxBuildRegTopicCards($pdo ?? null);
                $tutTopicCardsList = rtxBuildRegTopicCards($pdo ?? null, [
                    'bundle' => rtxTutGetPublicData($pdo ?? null),
                    'regBase' => 'tuition_register.php',
                    'typeLabel' => 'Tuition',
                    'anchorPrefix' => 'TUT-TOPIC-',
                    'defaultDateSummary' => 'Upcoming Batches',
                    'trackPrefix' => 'Live Tuition Track',
                    'onlineModeSubtitle' => 'Online Live + Recorded Tuition',
                    'benefitLine' => '• Live Interactive Classes, Recorded Backup & Direct WhatsApp Tuition Group included.',
                ]);
            ?>
            <?php if (empty($events) && empty($regTopicCardsList) && empty($tutTopicCardsList)): ?>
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
                    <?php
                        $usedEventSlugs = [];
                        $usedLegacySlugs = [];
                        $evIndex = 0;
                    ?>
                    <?php foreach ($events as $ev): ?>
                        <?php
                            $eventId = (int)$ev['id'];
                            $seats = (int)$ev['available_seats'];
                            $isClosed = ($ev['status'] === 'closed' || $seats <= 0);
                            if (!empty($ev['poster_image']) && is_file(__DIR__ . '/' . $ev['poster_image'])) {
                                $posterSrc = $ev['poster_image'];
                                $posterThumbSrc = $posterSrc;
                            } elseif (!empty($ev['poster_len'])) {
                                $posterType = $ev['poster_type'] ?? 'event';
                                $posterRowId = (int)($ev['poster_id'] ?? $eventId);
                                $posterSrc = 'poster.php?type=' . rawurlencode($posterType) . '&id=' . $posterRowId . '&v=' . (int)$ev['poster_len'];
                                $posterThumbSrc = $posterSrc . '&thumb=1';
                            } else {
                                $posterSrc = !empty($ev['fallback_poster']) ? $ev['fallback_poster'] : 'img/card_events.jpg';
                                $posterThumbSrc = $posterSrc;
                            }
                            $isFirstPoster = ($evIndex === 0);
                            $evIndex++;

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

                            $rawRegLink = trim((string)($ev['register_link'] ?? ''));
                            $venueLower = strtolower((string)($ev['venue_mode'] ?? ''));
                            $detectedMode = (strpos($venueLower, 'offline') !== false && strpos($venueLower, 'online') === false) ? 'offline' : 'online';
                            $isLegacyGoogleForm = (stripos($rawRegLink, 'docs.google.com/forms') !== false || stripos($rawRegLink, 'forms.gle') !== false);
                            $isAlreadySiteForm = (strpos($rawRegLink, 'internship_register.php') === 0);
                            $isDirectSiteForm = ($rawRegLink === '' || $isLegacyGoogleForm || $isAlreadySiteForm);
                            $regUrl = ($rawRegLink === '' || $isLegacyGoogleForm)
                                ? ('internship_register.php?event_id=' . $eventId . '&mode=' . $detectedMode)
                                : $rawRegLink;
                            $evPlans = decodeEventPlans($ev['payment_plans'] ?? null);

                            $rawModeSlug = trim(strtoupper(preg_replace('/[^A-Za-z0-9]+/', '-', trim($ev['venue_mode'] ?: 'EVENT'))), '-');
                            $modeParts = array_values(array_filter(
                                explode('-', $rawModeSlug),
                                static fn(string $part): bool => $part !== '' && $part !== 'ONLINE'
                            ));
                            $modeSlug = implode('-', $modeParts);
                            $dateSlug = strtoupper(date('MY', $evTs));
                            $autoBaseSlug = $modeSlug !== '' ? ($modeSlug . '-' . $dateSlug) : $dateSlug;

                            $customSlug = normalizeEventSlug($ev['url_slug'] ?? '');
                            $baseSlug = $customSlug !== null ? $customSlug : $autoBaseSlug;
                            $usedEventSlugs[$baseSlug] = ($usedEventSlugs[$baseSlug] ?? 0) + 1;
                            $eventAnchor = $usedEventSlugs[$baseSlug] > 1 ? ($baseSlug . '-' . $usedEventSlugs[$baseSlug]) : $baseSlug;

                            $legacyBaseSlug = ($rawModeSlug !== '' ? $rawModeSlug : 'EVENT') . '-' . $dateSlug;
                            $usedLegacySlugs[$legacyBaseSlug] = ($usedLegacySlugs[$legacyBaseSlug] ?? 0) + 1;
                            $legacyAnchor = $usedLegacySlugs[$legacyBaseSlug] > 1 ? ($legacyBaseSlug . '-' . $usedLegacySlugs[$legacyBaseSlug]) : $legacyBaseSlug;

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
                                'isDirectSiteForm' => $isDirectSiteForm,
                                'isDefaultWa' => false,
                                'plans' => $evPlans
                            ];
                            $payloadJson = htmlspecialchars(json_encode($eventPayload, JSON_UNESCAPED_UNICODE), ENT_QUOTES);
                        ?>
                        <?php $isPinnedEv = !empty($ev['is_pinned']); ?>
                        <div class="col-12 col-md-6 col-lg-4 event-item" id="<?php echo htmlspecialchars($eventAnchor); ?>" data-legacy-id="event-<?php echo $eventId; ?>"<?php if ($legacyAnchor !== $eventAnchor): ?> data-alt-id="<?php echo htmlspecialchars($legacyAnchor); ?>"<?php endif; ?> data-category="<?php echo htmlspecialchars($ev['category']); ?>" data-pinned="<?php echo $isPinnedEv ? '1' : '0'; ?>">
                            <article class="event-card">
                                <div class="event-card-top">
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <span class="event-badge-cat"><?php echo htmlspecialchars($ev['category']); ?></span>
                                        <?php if ($isPinnedEv): ?>
                                            <span class="badge bg-warning text-dark fw-bold" style="font-size:0.68rem;border-radius:999px;padding:4px 9px;"><i class="fas fa-thumbtack me-1"></i> Pinned</span>
                                        <?php endif; ?>
                                    </div>
                                    <span class="event-badge-seats <?php echo $seatClass; ?>"><?php echo htmlspecialchars($seatLabel); ?></span>
                                </div>

                                <div class="poster-wrap" onclick="openPosterModal('<?php echo htmlspecialchars($posterSrc, ENT_QUOTES); ?>', '<?php echo htmlspecialchars($ev['title'], ENT_QUOTES); ?>')">
                                    <img src="<?php echo htmlspecialchars($posterThumbSrc); ?>" alt="<?php echo htmlspecialchars($ev['title']); ?> Poster" loading="<?php echo $isFirstPoster ? 'eager' : 'lazy'; ?>"<?php if ($isFirstPoster): ?> fetchpriority="high"<?php endif; ?> decoding="async">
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
                                            <?php
                                                $visiblePlans = array_slice($evPlans, 0, 3);
                                                $extraPlanCount = count($evPlans) - count($visiblePlans);
                                            ?>
                                            <?php foreach ($visiblePlans as $p): ?>
                                                <div class="payment-mini-box">
                                                    <span class="payment-mini-label" title="<?php echo htmlspecialchars($p['label']); ?>"><?php echo htmlspecialchars($p['label']); ?></span>
                                                    <span class="payment-mini-price">₹<?php echo htmlspecialchars(ltrim($p['amount'], '₹Rs. ')); ?></span>
                                                </div>
                                            <?php endforeach; ?>
                                            <?php if ($extraPlanCount > 0): ?>
                                                <button type="button" class="payment-mini-more" onclick="openDetailsModal(this)" data-event="<?php echo $payloadJson; ?>">
                                                    +<?php echo $extraPlanCount; ?> More Package<?php echo $extraPlanCount > 1 ? 's' : ''; ?> &mdash; View All
                                                </button>
                                            <?php endif; ?>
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
                                            <a href="<?php echo htmlspecialchars($regUrl); ?>"<?php echo $isDirectSiteForm ? '' : ' target="_blank"'; ?> class="btn-register">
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
                    <?php rtxRenderRegTopicCards('event', $pdo ?? null, $regTopicCardsList); ?>
                    <?php rtxRenderRegTopicCards('event', $pdo ?? null, $tutTopicCardsList); ?>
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
                                <div class="details-poster-box mb-3" id="detPosterBox">
                                    <img id="detPosterImg" src="" alt="Full Event Poster" onclick="openPosterModal(this.src, document.getElementById('detTitle').textContent)">
                                    <div class="small text-info mt-2"><i class="fas fa-search-plus me-1"></i> Click poster to zoom</div>
                                </div>
                                <div class="details-topic-card mb-3 d-none" id="detTopicBox">
                                    <div class="details-topic-icon"><i id="detTopicIcon" class="fas fa-laptop-code"></i></div>
                                    <h4 class="text-white fw-bold mb-1" id="detTopicTitle"></h4>
                                    <p class="small text-info mb-0" id="detTopicSub"></p>
                                </div>
                                <div class="countdown-box" id="detCountdownBox" data-countdown="">
                                    <div class="countdown-label"><i class="far fa-clock me-1"></i> <span class="cd-label-text">Event Starts In</span></div>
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

    <?php include __DIR__ . '/includes/site_footer.php'; ?>
    <?php include __DIR__ . '/includes/nav_loader.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" defer></script>
    <script>
        function sortGridByCountdown(gridId, itemSelector) {
            const grid = document.getElementById(gridId);
            if (!grid) return;
            const now = Date.now();
            const items = Array.from(grid.querySelectorAll(':scope > ' + itemSelector));
            const getMeta = (el, idx) => {
                const isPinned = (el.getAttribute('data-pinned') === '1') ? 1 : 0;
                const isClosed = !!el.querySelector('.seats-closed, .btn-register.disabled');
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
            };
            const list = items.map(getMeta);
            list.sort((a, b) => {
                if (a.isPinned !== b.isPinned) return b.isPinned - a.isPinned;
                if (a.isClosed !== b.isClosed) return a.isClosed - b.isClosed;
                if (a.noTimer !== b.noTimer) return a.noTimer - b.noTimer;
                if (a.diff !== b.diff) return a.diff - b.diff;
                return a.idx - b.idx;
            });
            list.forEach(entry => grid.appendChild(entry.el));
        }

        // Category filter + live keyword search
        let activeEventFilter = 'all';
        const eventSearchInput = document.getElementById('eventSearchInput');
        const eventSearchClear = document.getElementById('eventSearchClear');
        const eventResultCount = document.getElementById('eventResultCount');

        function applyEventFilters() {
            const q = eventSearchInput ? eventSearchInput.value.trim().toLowerCase() : '';
            if (eventSearchClear) {
                eventSearchClear.classList.toggle('visible', q.length > 0);
            }
            let visibleCount = 0;

            document.querySelectorAll('.event-item').forEach(item => {
                const cat = item.getAttribute('data-category');
                const matchesCombo = cat === 'Internship & Workshop' && (activeEventFilter === 'Internship' || activeEventFilter === 'Workshop');
                const matchesCat = (activeEventFilter === 'all' || cat === activeEventFilter || matchesCombo);
                const haystack = (item.textContent || '').toLowerCase();
                const matchesQuery = (q === '' || haystack.indexOf(q) !== -1);
                if (matchesCat && matchesQuery) {
                    item.classList.remove('d-none');
                    visibleCount++;
                } else {
                    item.classList.add('d-none');
                }
            });

            if (eventResultCount) {
                eventResultCount.textContent = q !== ''
                    ? `Showing ${visibleCount} matching batch${visibleCount === 1 ? '' : 'es'} for "${eventSearchInput.value.trim()}"`
                    : `Showing ${visibleCount} upcoming batch${visibleCount === 1 ? '' : 'es'}`;
            }

            const noMatch = document.getElementById('noFilterMatch');
            if (noMatch) {
                noMatch.classList.toggle('d-none', visibleCount > 0);
            }
        }

        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                activeEventFilter = btn.getAttribute('data-filter') || 'all';
                applyEventFilters();
            });
        });

        if (eventSearchInput) {
            eventSearchInput.addEventListener('input', applyEventFilters);
        }
        if (eventSearchClear && eventSearchInput) {
            eventSearchClear.addEventListener('click', () => {
                eventSearchInput.value = '';
                applyEventFilters();
                eventSearchInput.focus();
            });
        }
        sortGridByCountdown('eventsGrid', '.event-item');
        applyEventFilters();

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
            seatsBadge.className = (data.seatClass === 'rtx-badge-live-open')
                ? 'rtx-badge-live-open'
                : ('event-badge-seats ' + data.seatClass);
            const detPosterBox = document.getElementById('detPosterBox');
            const detTopicBox = document.getElementById('detTopicBox');
            if (data.isTopicCard) {
                detPosterBox.classList.add('d-none');
                detTopicBox.classList.remove('d-none');
                document.getElementById('detTopicIcon').className = data.topicIcon || 'fas fa-laptop-code';
                document.getElementById('detTopicTitle').textContent = data.title;
                document.getElementById('detTopicSub').textContent = data.topicSub || '';
            } else {
                detTopicBox.classList.add('d-none');
                detPosterBox.classList.remove('d-none');
                document.getElementById('detPosterImg').src = data.poster;
            }
            document.getElementById('detTitle').textContent = data.title;
            document.getElementById('detDateLabel').textContent = data.dateLabel + ':';
            document.getElementById('detDateValue').textContent = data.date;
            document.getElementById('detVenue').textContent = data.venue;
            document.getElementById('detSeatsText').textContent = data.isClosed ? '0 Remaining' : (data.seats + ' Seats Available');
            document.getElementById('detDescription').innerHTML = escapeHtmlText(data.description).replace(/\r?\n/g, '<br>');

            // Countdown inside modal
            const detCd = document.getElementById('detCountdownBox');
            const detCdEntry = countdownEntries.find(e => e.box === detCd) || null;
            if (!data.isoDate && !data.endIsoDate) {
                detCd.classList.add('d-none');
                detCd.setAttribute('data-countdown', '');
                detCd.removeAttribute('data-countdown-start');
                detCd.removeAttribute('data-countdown-end');
                if (detCdEntry) {
                    detCdEntry.targetMs = NaN;
                    detCdEntry.startMs = NaN;
                    detCdEntry.endMs = NaN;
                    detCdEntry.baseLabel = '';
                }
            } else {
                const modalLabel = data.countdownLabel || 'Event Starts In';
                detCd.classList.remove('d-none');
                detCd.setAttribute('data-countdown', data.isoDate || '');
                if (data.endIsoDate) {
                    detCd.setAttribute('data-countdown-start', data.isoDate || '');
                    detCd.setAttribute('data-countdown-end', data.endIsoDate);
                } else {
                    detCd.removeAttribute('data-countdown-start');
                    detCd.removeAttribute('data-countdown-end');
                }
                if (detCdEntry) {
                    detCdEntry.targetMs = data.isoDate ? Date.parse(data.isoDate) : NaN;
                    detCdEntry.startMs = data.isoDate ? Date.parse(data.isoDate) : NaN;
                    detCdEntry.endMs = data.endIsoDate ? Date.parse(data.endIsoDate) : NaN;
                    detCdEntry.baseLabel = modalLabel;
                    if (detCdEntry.labelEl) detCdEntry.labelEl.textContent = modalLabel;
                }
                updateCountdowns();
            }

            // Register & Share buttons
            const regBtn = document.getElementById('detRegisterBtn');
            if (data.isClosed) {
                regBtn.className = 'btn-register disabled px-4 py-2';
                regBtn.removeAttribute('href');
                regBtn.textContent = 'Registration Closed';
            } else {
                regBtn.className = 'btn-register px-4 py-2';
                regBtn.href = data.regUrl;
                if (data.isDirectSiteForm) {
                    regBtn.removeAttribute('target');
                } else {
                    regBtn.setAttribute('target', '_blank');
                }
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

        // Support scrolling to readable hashes (#OFFLINE-DEC2026), previous mode hashes, and legacy (#event-1)
        window.addEventListener('DOMContentLoaded', () => {
            const hash = window.location.hash ? window.location.hash.slice(1) : '';
            if (!hash) return;
            const escapedHash = CSS.escape(hash);
            const target = document.getElementById(hash)
                || document.querySelector(`[data-legacy-id="${escapedHash}"]`)
                || document.querySelector(`[data-alt-id="${escapedHash}"]`);
            if (target) {
                target.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });

        // Share Event (uses clean short /event-dec2026 URL for WhatsApp sharing)
        let currentShareUrl = '';
        function getCleanEventsShareBase() {
            const path = window.location.pathname || '/';
            const baseDir = path.replace(/(?:upcoming_events\.php|event-dec2026\/?|events\/?)$/i, '');
            return window.location.origin + (baseDir.endsWith('/') ? baseDir : (baseDir + '/')) + 'event-dec2026';
        }
        function shareEvent(anchorSlug, title, dateStr, seats) {
            const baseUrl = getCleanEventsShareBase();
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
