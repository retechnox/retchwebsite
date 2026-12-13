<?php
require_once __DIR__ . '/includes/data_cache.php';

$items = rtxCacheGet('all_workshops', 120);
if ($items === null) {
    $pdo = include __DIR__ . '/db.php';
    try {
        $stmt = $pdo->query('SELECT * FROM workshops ORDER BY created_at DESC');
        $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        try {
            $pdo->exec("
                CREATE TABLE IF NOT EXISTS workshops (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    title VARCHAR(255) NOT NULL,
                    description TEXT NOT NULL,
                    gpay_link VARCHAR(500) DEFAULT NULL,
                    qr_code VARCHAR(255) DEFAULT NULL,
                    amount DECIMAL(10,2) DEFAULT 0.00,
                    payment_plans TEXT DEFAULT NULL,
                    whatsapp_message TEXT DEFAULT NULL,
                    display_image VARCHAR(255) DEFAULT NULL,
                    status ENUM('open', 'closed') NOT NULL DEFAULT 'open',
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            ");
            $stmt = $pdo->query('SELECT * FROM workshops ORDER BY created_at DESC');
            $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $innerEx) {
            $items = [];
        }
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
    'activeNav' => 'all_work.php',
    'regUrlBuilder' => static fn(array $row): string => '/registerworkshop.php?id=' . (int)$row['id'],
    'closedHref' => 'https://wa.me/+916238795437?text=' . rawurlencode('Hi Retechnox, I would like updates on upcoming workshops and events.'),
    'closedText' => 'Enquire on WhatsApp',
    'emptyTitle' => 'We Are Planning New Workshops',
    'emptyDesc' => 'New hands-on workshop schedules will be posted shortly. Reach out on WhatsApp for upcoming batch alerts.',
    'items' => $items,
];

include __DIR__ . '/includes/program_page_template.php';
