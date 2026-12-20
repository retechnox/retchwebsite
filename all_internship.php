<?php
require_once __DIR__ . '/includes/data_cache.php';

$items = rtxCacheGet('all_internships', 3600);
if ($items === null || (!empty($items) && !array_key_exists('is_pinned', $items[0]))) {
    $pdo = include __DIR__ . '/db.php';
    require_once __DIR__ . '/includes/seed_catalog_topics.php';
    ensureProgramTablesAndSeed($pdo);
    $stmt = $pdo->query("
        SELECT id, title, description, gpay_link, qr_code_image, amount, payment_plans,
               whatsapp_message, display_image, LENGTH(poster_data) AS poster_len, event_datetime, is_pinned, status, created_at
        FROM internships
        ORDER BY is_pinned DESC, FIELD(status, 'open', 'upcoming', 'closed'), created_at DESC
    ");
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    try {
        $ueRows = $pdo->query("
            SELECT register_link, event_datetime, LENGTH(poster_data) AS poster_len
            FROM upcoming_events
            WHERE register_link LIKE 'internship_register.php?intern_id=%'
        ")->fetchAll(PDO::FETCH_ASSOC);
        $ueByLink = [];
        foreach ($ueRows as $ueR) {
            $ueByLink[(string)$ueR['register_link']] = $ueR;
        }
        foreach ($items as &$itRow) {
            $key = 'internship_register.php?intern_id=' . (int)$itRow['id'];
            if (isset($ueByLink[$key])) {
                if (empty($itRow['event_datetime']) && !empty($ueByLink[$key]['event_datetime'])) {
                    $itRow['event_datetime'] = $ueByLink[$key]['event_datetime'];
                }
                if (empty($itRow['poster_len']) && !empty($ueByLink[$key]['poster_len'])) {
                    $itRow['poster_len'] = (int)$ueByLink[$key]['poster_len'];
                }
            }
        }
        unset($itRow);
    } catch (PDOException $e) {}
    rtxCacheSet('all_internships', $items);
}
if (isset($_GET['warm'])) {
    header('Content-Type: application/json; charset=UTF-8');
    echo '{"ok":true}';
    exit;
}

$pageConfig = [
    'pageTitle' => 'All Internships',
    'heroPill' => 'Retechnox Career Programs',
    'heroTitleHtml' => 'Industry <span>Internships</span> &amp; Hands-On Tracks',
    'heroDesc' => 'Explore our online and offline engineering internships (1 Week to 1 Month) across all branches. View topic details, check payment package options, and book your slot early.',
    'typeLabel' => 'Internship',
    'imagePrefix' => 'admin/intern/',
    'posterType' => 'internship',
    'fallbackPoster' => 'img/3.jpg',
    'showRegTopicCards' => true,
    'activeNav' => 'all_internship.php',
    'regUrlBuilder' => static fn(array $row): string => 'internship_register.php?intern_id=' . (int)$row['id'],
    'closedHref' => 'https://api.whatsapp.com/send/?phone=%2B917907552296',
    'closedText' => 'Book Upcoming Slot',
    'emptyTitle' => 'New Internship Batches Announcing Soon',
    'emptyDesc' => 'Our team is opening new industry internship cohorts. Message us on WhatsApp to reserve early priority slots.',
    'items' => $items,
    'seo' => [
        'title' => 'KTU Internships & Summer Batches (May–June & Online/Offline) | Retechnox Technologies LLP',
        'description' => 'Apply for ISO Certified & MSME Registered KTU internships (1 week to 1 month, May–June summer & winter batches) in Full Stack, AI/ML, Cybersecurity, Python, IoT, Robotics & AutoCAD. Earn verified certificates for KTU activity points.',
        'keywords' => 'KTU internship, engineering internship Kerala, May June internships, KTU activity points internship, ISO certified internship, MSME registered company, online internship after 7 PM, Ernakulam offline internship, Full Stack, AI ML, Cybersecurity, AutoCAD, Retechnox',
        'canonical' => 'https://retechnox.in/all_internship.php',
        'ogImage' => 'https://retechnox.in/img/hero_clear_internships.jpg',
        'includeFaqs' => true,
        'breadcrumbs' => [
            ['name' => 'Home', 'url' => 'https://retechnox.in/'],
            ['name' => 'Internships', 'url' => 'https://retechnox.in/all_internship.php'],
        ],
    ],
];

include __DIR__ . '/includes/program_page_template.php';
