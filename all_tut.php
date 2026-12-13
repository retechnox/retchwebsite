<?php
require_once __DIR__ . '/includes/data_cache.php';

$items = rtxCacheGet('all_tuitions', 120);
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
    'regUrlBuilder' => static fn(array $row): string => 'registertut.php?id=' . (int)$row['id'],
    'closedHref' => 'https://api.whatsapp.com/send/?phone=%2B917907552296',
    'closedText' => 'Book Slots',
    'emptyTitle' => 'New Tuition Batches Opening Soon',
    'emptyDesc' => 'Our faculty are scheduling upcoming tuition batches. Message us on WhatsApp to reserve your seat.',
    'items' => $items,
];

include __DIR__ . '/includes/program_page_template.php';
