<?php
include 'db.php';

$stmt = $pdo->query('SELECT * FROM workshops ORDER BY created_at DESC');
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$pageConfig = [
    'pageTitle' => 'All Workshops & Events',
    'heroPill' => 'Retechnox Technical Training',
    'heroTitleHtml' => 'Hands-On <span>Workshops</span> &amp; Live Events',
    'heroDesc' => 'Join our 1 to 5-day practical workshops and technical events conducted both online and offline with verified certificates to sharpen your engineering resume.',
    'typeLabel' => 'Workshop & Event',
    'imagePrefix' => 'admin/workshop/',
    'activeNav' => 'all_work.php',
    'regUrlBuilder' => static fn(array $row): string => '/registerworkshop.php?id=' . (int)$row['id'],
    'closedHref' => 'https://wa.me/+916238795437?text=' . rawurlencode('Hi Retechnox, I would like updates on upcoming workshops and events.'),
    'closedText' => 'Enquire on WhatsApp',
    'emptyTitle' => 'We Are Planning New Workshops',
    'emptyDesc' => 'New hands-on workshop schedules will be posted shortly. Reach out on WhatsApp for upcoming batch alerts.',
    'items' => $items,
];

include __DIR__ . '/includes/program_page_template.php';
