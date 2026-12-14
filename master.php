<?php
require_once __DIR__ . '/includes/data_cache.php';

$items = rtxCacheGet('all_internships', 3600);
if ($items === null) {
    $pdo = include __DIR__ . '/db.php';
    require_once __DIR__ . '/includes/seed_catalog_topics.php';
    ensureProgramTablesAndSeed($pdo);
    $stmt = $pdo->query("
        SELECT id, title, description, gpay_link, qr_code_image, amount, payment_plans,
               whatsapp_message, display_image, LENGTH(poster_data) AS poster_len, event_datetime, status, created_at
        FROM internships
        ORDER BY FIELD(status, 'open', 'upcoming', 'closed'), created_at DESC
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

$pageConfig = [
    'pageTitle' => 'Master Courses',
    'heroPill' => 'Retechnox Specialization Tracks',
    'heroTitleHtml' => 'Industry <span>Master</span> Courses',
    'heroDesc' => 'Accelerate your engineering career with long-term mentorship, hands-on real-world project training, verified certificates, and placement support.',
    'typeLabel' => 'Master Course',
    'imagePrefix' => 'admin/intern/',
    'posterType' => 'internship',
    'fallbackPoster' => 'img/101.jpg',
    'activeNav' => '',
    'regUrlBuilder' => static fn(array $row): string => 'internship_register.php?intern_id=' . (int)$row['id'],
    'closedHref' => 'https://api.whatsapp.com/send/?phone=%2B917907552296',
    'closedText' => 'Book Slots',
    'emptyTitle' => 'Master Course Batches Announcing Soon',
    'emptyDesc' => 'New Master Course cohorts are being scheduled. Contact us on WhatsApp for priority updates.',
    'items' => $items,
    'seo' => [
        'title' => '1–3 Month Career Master Courses & Placement Training | Retechnox Technologies LLP',
        'description' => 'Upskill with 1 to 3-month hands-on Master Courses by Retechnox Technologies LLP featuring corporate mentor guidance, real-world projects, ISO & MSME verified certification, and placement support.',
        'keywords' => 'master course Kerala, leading course providers, placement training, full stack course, AI ML course, cybersecurity course, ISO certified training, MSME registered, Retechnox Technologies LLP',
        'canonical' => 'https://retechnox.in/master.php',
        'ogImage' => 'https://retechnox.in/img/101.jpg',
        'breadcrumbs' => [
            ['name' => 'Home', 'url' => 'https://retechnox.in/'],
            ['name' => 'Master Courses', 'url' => 'https://retechnox.in/master.php'],
        ],
    ],
];

include __DIR__ . '/includes/program_page_template.php';
