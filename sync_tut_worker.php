<?php
/**
 * Detached background CLI worker for syncing temporary queued Tuition registrations
 * to Google Sheets & Drive without making the student wait on Submit.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

ignore_user_abort(true);
set_time_limit(45);

$pdo = include __DIR__ . '/db.php';
require_once __DIR__ . '/includes/tut_system.php';
rtxTutEnsureSchema($pdo);

$targetId = isset($argv[1]) ? (int)$argv[1] : 0;
if ($targetId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM tut_temp_queue WHERE id = ? LIMIT 1");
    $stmt->execute([$targetId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        rtxTutSyncQueueRow($pdo, $row);
    }
}

rtxTutFlushPendingQueue($pdo, 3);
rtxCacheInvalidate('admin_tut_snapshot');
