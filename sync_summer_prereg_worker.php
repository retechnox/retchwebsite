<?php
/**
 * Detached background CLI worker for syncing Summer Internship Pre-Registrations
 * to the "Summer Internship Pre Reg" Google Drive Excel and clearing Admin queue rows.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit;
}

ignore_user_abort(true);
set_time_limit(45);

$pdo = include __DIR__ . '/db.php';
require_once __DIR__ . '/includes/summer_prereg_system.php';
rtxSummerPreRegEnsureSchema($pdo);

$targetId = isset($argv[1]) ? (int)$argv[1] : 0;
if ($targetId > 0) {
    $stmt = $pdo->prepare("SELECT * FROM summer_prereg_queue WHERE id = ? LIMIT 1");
    $stmt->execute([$targetId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($row) {
        rtxSummerPreRegSyncRow($pdo, $row);
    }
}

rtxSummerPreRegFlushQueue($pdo, 5);
rtxCacheInvalidate('admin_summer_prereg_snapshot');
