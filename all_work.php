<?php
require_once __DIR__ . '/includes/data_cache.php';

$items = rtxCacheGet('all_workshops', 3600);
if ($items === null) {
    $pdo = include __DIR__ . '/db.php';
    require_once __DIR__ . '/includes/seed_catalog_topics.php';
    ensureProgramTablesAndSeed($pdo);
    try {
        $stmt = $pdo->query("
            SELECT id, title, description, gpay_link, qr_code, amount, payment_plans,
                   whatsapp_message, display_image, LENGTH(poster_data) AS poster_len, status, created_at
            FROM workshops
            ORDER BY FIELD(status, 'open', 'upcoming', 'closed'), created_at DESC
        ");
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $items = [];
    }
    rtxCacheSet('all_workshops', $items);
}

$pageConfig = [
    'pageTitle' => 'All Workshops & Events',
    'heroPill' => 'Retechnox Technical Training',
    'heroTitleHtml' => 'Hands-On <span>Workshops</span> &amp; Live Events',
    'heroDesc' => 'Join our 1 to 5-day practical workshops and technical events conducted both online and offline with verified certificates to sharpen your engineering resume.',
    'typeLabel' => 'Workshop & Event',
    'imagePrefix' => 'admin/workshop/',
    'posterType' => 'workshop',
    'fallbackPoster' => 'img/my.jpg',
    'activeNav' => 'all_work.php',
    'regUrlBuilder' => static fn(array $row): string => 'registerworkshop.php?id=' . (int)$row['id'],
    'closedHref' => 'https://wa.me/+916238795437?text=' . rawurlencode('Hi Retechnox, I would like updates on upcoming workshops and events.'),
    'closedText' => 'Enquire on WhatsApp',
    'emptyTitle' => 'We Are Planning New Workshops',
    'emptyDesc' => 'New hands-on workshop schedules will be posted shortly. Reach out on WhatsApp for upcoming batch alerts.',
    'items' => $items,
    'seo' => [
        'title' => 'Technical Workshops & KTU Activity Points Events | Retechnox Technologies LLP',
        'description' => 'Join 1 to 5-day hands-on technical workshops and college events by Retechnox Technologies LLP (ISO Certified & MSME Registered) with verified certificates eligible for KTU activity points and placement resumes.',
        'keywords' => 'KTU workshops, activity points workshops, technical workshops Kerala, 1 to 5 day workshops, coding workshop, AI workshop, cybersecurity workshop, ISO certified certificate, MSME registered, Retechnox',
        'canonical' => 'https://retechnox.in/all_work.php',
        'ogImage' => 'https://retechnox.in/img/my.jpg',
        'breadcrumbs' => [
            ['name' => 'Home', 'url' => 'https://retechnox.in/'],
            ['name' => 'Workshops & Events', 'url' => 'https://retechnox.in/all_work.php'],
        ],
    ],
];

include __DIR__ . '/includes/program_page_template.php';
