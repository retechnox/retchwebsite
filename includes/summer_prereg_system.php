<?php
/**
 * Summer Internship Pre-Registration Core
 * Stores pending pre-registrations in MySQL (`summer_prereg_queue`), syncs them to a dedicated
 * "Summer Internship Pre Reg" Google Sheet/Excel in Google Drive via GAS, and removes each
 * synced record from MySQL/Admin immediately once Google confirms storage.
 */

require_once __DIR__ . '/reg_system.php';

function rtxSummerPreRegEnsureSchema(PDO $pdo, bool $force = false): void
{
    static $initialized = false;
    if ($initialized && !$force) {
        return;
    }
    if (!$force && rtxCacheGet('summer_prereg_schema_ready_v2', 86400) !== null) {
        $initialized = true;
        return;
    }

    rtxRegEnsureSchema($pdo, $force);

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS summer_prereg_queue (
            id INT AUTO_INCREMENT PRIMARY KEY,
            prereg_id VARCHAR(40) NOT NULL UNIQUE,
            role_type VARCHAR(80) NOT NULL DEFAULT 'Student Pre-Reg',
            student_name VARCHAR(160) NOT NULL,
            college_name VARCHAR(200) NOT NULL,
            contact_number VARCHAR(40) NOT NULL,
            topics_json TEXT NOT NULL,
            topics_text TEXT NOT NULL,
            group_size VARCHAR(40) NOT NULL,
            mode VARCHAR(30) NOT NULL,
            location_choice VARCHAR(120) NOT NULL,
            preferred_month VARCHAR(80) NOT NULL DEFAULT 'Apr–Jul 2027',
            duration VARCHAR(60) NOT NULL DEFAULT '1 Week – 3 Months',
            notes TEXT DEFAULT NULL,
            sync_status ENUM('pending', 'failed') NOT NULL DEFAULT 'pending',
            retry_count INT NOT NULL DEFAULT 0,
            last_error TEXT DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    foreach ([
        'role_type' => "ALTER TABLE summer_prereg_queue ADD COLUMN role_type VARCHAR(80) NOT NULL DEFAULT 'Student Pre-Reg' AFTER prereg_id",
        'preferred_month' => "ALTER TABLE summer_prereg_queue ADD COLUMN preferred_month VARCHAR(80) NOT NULL DEFAULT 'Apr–Jul 2027' AFTER location_choice",
        'duration' => "ALTER TABLE summer_prereg_queue ADD COLUMN duration VARCHAR(60) NOT NULL DEFAULT '1 Week – 3 Months' AFTER preferred_month",
        'notes' => "ALTER TABLE summer_prereg_queue ADD COLUMN notes TEXT DEFAULT NULL AFTER duration",
    ] as $col => $sql) {
        try {
            if (!$pdo->query("SHOW COLUMNS FROM summer_prereg_queue LIKE '{$col}'")->fetch()) {
                $pdo->exec($sql);
            }
        } catch (Throwable $e) {}
    }

    rtxCacheSet('summer_prereg_schema_ready_v2', ['ok' => 1]);
    $initialized = true;
}

/**
 * Returns all Retechnox internship topics for the Summer Pre-Registration multiple-choice list.
 * Uses standard catalog topics + any cached custom topics without blocking on a cold DB call.
 */
function rtxSummerPreRegGetTopics(): array
{
    $topics = [];
    $seen = [];

    $addTopic = static function (string $name) use (&$topics, &$seen): void {
        $clean = trim(preg_replace('/\s+/', ' ', $name));
        if ($clean === '') {
            return;
        }
        $key = strtolower($clean);
        // Exclude event-series / campaign banners (only include actual training topics)
        if (preg_match('/\b(christmas|winter|mega|series|south india|may[- ]?june|2025|2026|2027|offline\/online)\b/i', $key)) {
            return;
        }
        if (!isset($seen[$key])) {
            $seen[$key] = true;
            $topics[] = $clean;
        }
    };

    $seedFile = __DIR__ . '/seed_catalog_topics.php';
    if (is_file($seedFile)) {
        require_once $seedFile;
        if (function_exists('getStandardProgramTopics')) {
            foreach (getStandardProgramTopics() as $item) {
                $addTopic((string)($item['title'] ?? ''));
            }
        }
    }

    // Also include any extra real registration topics cached in reg_public_bundle
    $regBundle = rtxCacheGet('reg_public_bundle', 86400);
    if (is_array($regBundle) && !empty($regBundle['topics'])) {
        foreach ($regBundle['topics'] as $tp) {
            $addTopic((string)($tp['topic_name'] ?? ''));
        }
    }

    return $topics;
}

function rtxSummerPreRegSpawnBackgroundSync(int $queueId): bool
{
    if ($queueId <= 0 || !function_exists('exec')) {
        return false;
    }
    $worker = __DIR__ . '/../sync_summer_prereg_worker.php';
    if (!is_file($worker)) {
        return false;
    }
    if (DIRECTORY_SEPARATOR === '/') {
        $phpBin = is_executable('/usr/local/bin/php') ? '/usr/local/bin/php' : 'php';
        $cmd = $phpBin . ' ' . escapeshellarg($worker) . ' ' . $queueId . ' < /dev/null > /dev/null 2>&1 & echo 1';
        $out = [];
        $code = 1;
        @exec($cmd, $out, $code);
        return ($code === 0 && !empty($out));
    }
    return false;
}

function rtxSummerPreRegCallGas(PDO $pdo, array $postBody, int $timeout = 20): array
{
    $settings = rtxRegGetSettings($pdo);
    $dedicatedUrl = trim((string)($settings['summer_prereg_gas_url'] ?? ''));
    if ($dedicatedUrl === '') {
        $dedicatedUrl = trim((string)(getenv('RTX_SUMMER_GAS_WEBAPP_URL') ?: ''));
    }
    $url = $dedicatedUrl !== '' ? $dedicatedUrl : trim((string)($settings['gas_web_app_url'] ?? ''));
    $secret = trim((string)($settings['gas_secret'] ?? ''));

    if ($url === '') {
        return ['ok' => false, 'error' => 'Google Apps Script Web App URL is not configured yet in Admin -> Summer Pre-Reg Excel.'];
    }

    $postBody['secret'] = $secret;
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
    curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 8);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postBody, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

    $raw = curl_exec($ch);
    $err = curl_error($ch);
    $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($raw === false || $err !== '') {
        return ['ok' => false, 'error' => 'Network error connecting to Google Apps Script: ' . $err];
    }
    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        return ['ok' => false, 'error' => 'Invalid JSON from Google Apps Script (HTTP ' . $httpCode . ').'];
    }
    if (empty($decoded['ok'])) {
        return ['ok' => false, 'error' => (string)($decoded['error'] ?? 'Unknown Apps Script error')];
    }
    return $decoded;
}

/**
 * Syncs one pre-registration row to the "Summer Internship Pre Reg" Google Sheet in Drive.
 * Removes the row from MySQL/Admin automatically once Google confirms { ok: true }.
 */
function rtxSummerPreRegSyncRow(PDO $pdo, array $row): array
{
    $topicsArr = json_decode((string)($row['topics_json'] ?? '[]'), true);
    if (!is_array($topicsArr)) {
        $topicsArr = [];
    }

    $res = rtxSummerPreRegCallGas($pdo, [
        'action' => 'submit_summer_prereg',
        'prereg' => [
            'prereg_id' => (string)$row['prereg_id'],
            'submitted_at' => (string)($row['created_at'] ?? date('Y-m-d H:i:s')),
            'role_type' => (string)($row['role_type'] ?? 'Student Pre-Reg'),
            'student_name' => (string)$row['student_name'],
            'college_name' => (string)$row['college_name'],
            'contact_number' => (string)$row['contact_number'],
            'topics' => $topicsArr,
            'topics_text' => (string)$row['topics_text'],
            'group_size' => (string)$row['group_size'],
            'mode' => (string)$row['mode'],
            'location_choice' => (string)$row['location_choice'],
            'preferred_month' => (string)($row['preferred_month'] ?? 'Apr–Jul 2027'),
            'duration' => (string)($row['duration'] ?? ''),
            'notes' => (string)($row['notes'] ?? ''),
        ],
    ], 20);

    if (!empty($res['ok'])) {
        if (!empty($res['sheetId'])) {
            rtxRegSetSetting($pdo, 'summer_prereg_sheet_id', (string)$res['sheetId']);
        }
        if (!empty($res['sheetUrl'])) {
            rtxRegSetSetting($pdo, 'summer_prereg_sheet_url', (string)$res['sheetUrl']);
        }

        // Increment synced counter cleanly
        try {
            $curCount = (int)$pdo->query("SELECT setting_value FROM reg_settings WHERE setting_key = 'summer_prereg_synced_count' LIMIT 1")->fetchColumn();
            rtxRegSetSetting($pdo, 'summer_prereg_synced_count', (string)($curCount + 1));
        } catch (Throwable $ignore) {}

        // Stored in Drive Excel -> remove from Admin queue
        $del = $pdo->prepare("DELETE FROM summer_prereg_queue WHERE id = ?");
        $del->execute([(int)$row['id']]);
        rtxCacheInvalidate('admin_summer_prereg_snapshot', 'admin_reg_snapshot');

        return ['ok' => true, 'response' => $res];
    }

    $errStr = substr((string)($res['error'] ?? 'Sync failed'), 0, 1000);
    $pdo->prepare("
        UPDATE summer_prereg_queue
        SET sync_status = 'failed', retry_count = retry_count + 1, last_error = ?
        WHERE id = ?
    ")->execute([$errStr, (int)$row['id']]);
    rtxCacheInvalidate('admin_summer_prereg_snapshot');

    return ['ok' => false, 'error' => $errStr];
}

function rtxSummerPreRegFlushQueue(PDO $pdo, int $maxRows = 25): array
{
    $stmt = $pdo->prepare("SELECT * FROM summer_prereg_queue ORDER BY created_at ASC LIMIT ?");
    $stmt->bindValue(1, $maxRows, PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $synced = 0;
    $failed = 0;
    $lastError = '';
    foreach ($rows as $row) {
        $r = rtxSummerPreRegSyncRow($pdo, $row);
        if (!empty($r['ok'])) {
            $synced++;
        } else {
            $failed++;
            $lastError = (string)($r['error'] ?? '');
        }
    }

    return [
        'checked' => count($rows),
        'synced' => $synced,
        'failed' => $failed,
        'lastError' => $lastError,
    ];
}

function rtxSummerPreRegInitDriveSheet(PDO $pdo): array
{
    $res = rtxSummerPreRegCallGas($pdo, ['action' => 'init_summer_prereg_sheet'], 20);
    if (!empty($res['ok'])) {
        if (!empty($res['sheetId'])) {
            rtxRegSetSetting($pdo, 'summer_prereg_sheet_id', (string)$res['sheetId']);
        }
        if (!empty($res['sheetUrl'])) {
            rtxRegSetSetting($pdo, 'summer_prereg_sheet_url', (string)$res['sheetUrl']);
        }
        rtxCacheInvalidate('admin_summer_prereg_snapshot');
    }
    return $res;
}
