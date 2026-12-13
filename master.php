<?php
require_once __DIR__ . '/includes/data_cache.php';

$items = rtxCacheGet('all_internships', 120);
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
        $ueRows = $pdo->query("SELECT register_link, event_datetime FROM upcoming_events WHERE register_link LIKE 'internship_register.php?intern_id=%'")->fetchAll(PDO::FETCH_KEY_PAIR);
        foreach ($items as &$itRow) {
            if (empty($itRow['event_datetime'])) {
                $key = 'internship_register.php?intern_id=' . (int)$itRow['id'];
                if (!empty($ueRows[$key])) {
                    $itRow['event_datetime'] = $ueRows[$key];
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
];

include __DIR__ . '/includes/program_page_template.php';
