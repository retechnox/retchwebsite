<?php
require_once __DIR__ . '/includes/data_cache.php';

$items = rtxCacheGet('all_internships', 120);
if ($items === null) {
    $pdo = include __DIR__ . '/db.php';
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
    'pageTitle' => 'Master Courses',
    'heroPill' => 'Retechnox Specialization Tracks',
    'heroTitleHtml' => 'Industry <span>Master</span> Courses',
    'heroDesc' => 'Accelerate your engineering career with long-term mentorship, hands-on real-world project training, verified certificates, and placement support.',
    'typeLabel' => 'Master Course',
    'imagePrefix' => 'admin/intern/',
    'activeNav' => '',
    'regUrlBuilder' => static fn(array $row): string => '/register.php?id=' . (int)$row['id'],
    'closedHref' => 'https://api.whatsapp.com/send/?phone=%2B917907552296',
    'closedText' => 'Book Slots',
    'emptyTitle' => 'Master Course Batches Announcing Soon',
    'emptyDesc' => 'New Master Course cohorts are being scheduled. Contact us on WhatsApp for priority updates.',
    'items' => $items,
];

include __DIR__ . '/includes/program_page_template.php';
