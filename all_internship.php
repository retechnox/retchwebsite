<?php
require_once __DIR__ . '/includes/data_cache.php';

$items = rtxCacheGet('all_internships', 120);
if ($items === null) {
    $pdo = include __DIR__ . '/db.php';
    // Fetch internships; run column migration only if payment_plans column is missing
    try {
        $stmt = $pdo->query('SELECT * FROM internships ORDER BY created_at DESC');
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $hasInternPlans = $pdo->query("SHOW COLUMNS FROM internships LIKE 'payment_plans'")->fetch();
        if (!$hasInternPlans) {
            $pdo->exec("ALTER TABLE internships ADD COLUMN payment_plans TEXT DEFAULT NULL");
        }
        $stmt = $pdo->query('SELECT * FROM internships ORDER BY created_at DESC');
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    rtxCacheSet('all_internships', $items);
}

$pageConfig = [
    'pageTitle' => 'All Internships',
    'heroPill' => 'Retechnox Career Programs',
    'heroTitleHtml' => 'Industry <span>Internships</span> &amp; Hands-On Tracks',
    'heroDesc' => 'Explore our online and offline engineering internships across all branches. View full program posters, check payment package options, and reserve your slot before batches close.',
    'typeLabel' => 'Internship',
    'imagePrefix' => 'admin/intern/',
    'activeNav' => 'all_internship.php',
    'regUrlBuilder' => static fn(array $row): string => '/register.php?id=' . (int)$row['id'],
    'closedHref' => 'https://api.whatsapp.com/send/?phone=%2B917907552296',
    'closedText' => 'Book Slots',
    'emptyTitle' => 'New Internship Batches Announcing Soon',
    'emptyDesc' => 'Our team is opening new industry internship cohorts. Message us on WhatsApp to reserve early priority slots.',
    'items' => $items,
];

include __DIR__ . '/includes/program_page_template.php';
