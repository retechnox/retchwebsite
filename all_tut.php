<?php
require_once __DIR__ . '/includes/data_cache.php';

$items = rtxCacheGet('all_tuitions', 1800);
if ($items === null) {
    $pdo = include __DIR__ . '/db.php';
    $stmt = $pdo->query('SELECT * FROM tuitions ORDER BY created_at DESC');
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    rtxCacheSet('all_tuitions', $items);
}

$pageConfig = [
    'pageTitle' => 'All Tuitions',
    'heroPill' => 'Retechnox Guided Learning',
    'heroTitleHtml' => 'Focused <span>Live &amp; Recorded</span> Tuitions',
    'heroDesc' => 'Join our comprehensive academic and technical tuition programs featuring live interactive sessions, recorded classes, and approachable faculty support.',
    'typeLabel' => 'Live Tuition',
    'imagePrefix' => 'admin/tut/',
    'fallbackPoster' => 'img/2.jpg',
    'activeNav' => 'all_tut.php',
    'showTutTopicCards' => true,
    'regUrlBuilder' => static fn(array $row): string => 'tuition_register.php?tut_id=' . (int)$row['id'],
    'closedHref' => 'https://api.whatsapp.com/send/?phone=%2B917907552296',
    'closedText' => 'Book Slots',
    'emptyTitle' => 'New Tuition Batches Opening Soon',
    'emptyDesc' => 'Our faculty are scheduling upcoming tuition batches. Message us on WhatsApp to reserve your seat.',
    'items' => $items,
    'seo' => [
        'title' => 'KTU B.Tech Live & Recorded Tuitions | Retechnox Technologies LLP',
        'description' => 'Join focused KTU B.Tech and engineering tuitions with live interactive classes, recorded revision videos, and approachable faculty at Retechnox Technologies LLP.',
        'keywords' => 'KTU tuition, KTU B.Tech live classes, engineering subject tuition Kerala, online tuition KTU, recorded classes KTU, Retechnox Technologies LLP',
        'canonical' => 'https://retechnox.in/all_tut.php',
        'ogImage' => 'https://retechnox.in/img/2.jpg',
        'breadcrumbs' => [
            ['name' => 'Home', 'url' => 'https://retechnox.in/'],
            ['name' => 'Tuitions', 'url' => 'https://retechnox.in/all_tut.php'],
        ],
    ],
];

include __DIR__ . '/includes/program_page_template.php';
