<?php
require_once __DIR__ . '/includes/data_cache.php';

$items = rtxCacheGet('all_internships', 120);
if ($items === null) {
    $pdo = include __DIR__ . '/db.php';
    require_once __DIR__ . '/includes/seed_catalog_topics.php';
    ensureProgramTablesAndSeed($pdo);
    $stmt = $pdo->query("SELECT * FROM internships ORDER BY FIELD(status, 'open', 'upcoming', 'closed'), created_at DESC");
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    rtxCacheSet('all_internships', $items);
}

$pageConfig = [
    'pageTitle' => 'Master Courses',
    'heroPill' => 'Retechnox Specialization Tracks',
    'heroTitleHtml' => 'Industry <span>Master</span> Courses',
    'heroDesc' => 'Accelerate your engineering career with long-term mentorship, hands-on real-world project training, verified certificates, and placement support.',
    'typeLabel' => 'Master Course',
    'imagePrefix' => 'admin/intern/',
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
