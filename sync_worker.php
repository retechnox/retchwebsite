<?php
/**
 * Detached background CLI worker for syncing temporary queued registrations
 * to Google Sheets & Drive without making the student wait on Submit.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

ignore_user_abort(true);
set_time_limit(45);

$pdo = include __DIR__ . '/db.php';
require_once __DIR__ . '/includes/reg_system.php';
rtxRegEnsureSchema($pdo);

$targetId = isset($argv[1]) ? (int)$argv[1] : 0;
if ($targetId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM reg_temp_queue WHERE id = ? LIMIT 1");
    $stmt->execute([$targetId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        rtxRegSyncQueueRow($pdo, $row);
    }
}

// Also flush any older pending rows (e.g., transient errors from earlier submits)
rtxRegFlushPendingQueue($pdo, 3);
rtxCacheInvalidate('admin_reg_snapshot');
