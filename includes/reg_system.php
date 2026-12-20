<?php
/**
 * Retechnox Online & Offline Internship Registration System Core
 * Manages dynamic schedules, Batch 1/2 seats, fee packages, low-footprint temp queue,
 * deduplication keys, and Google Apps Script synchronization.
 */

date_default_timezone_set('Asia/Kolkata');
require_once __DIR__ . '/data_cache.php';

function rtxRegEnsureSchema(PDO $pdo, bool $force = false): void
{
    static $initialized = false;
    if ($initialized && !$force) {
        return;
    }
    if (!$force && rtxCacheGet('reg_schema_ready', 86400) !== null) {
        $initialized = true;
        return;
    }

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS reg_topics (
            id INT AUTO_INCREMENT PRIMARY KEY,
            topic_name VARCHAR(180) NOT NULL UNIQUE,
            whatsapp_link VARCHAR(500) DEFAULT '',
            online_enabled TINYINT(1) NOT NULL DEFAULT 1,
            online_dates VARCHAR(100) DEFAULT '',
            online_seats INT NOT NULL DEFAULT 0,
            online_status ENUM('open', 'closed') NOT NULL DEFAULT 'open',
            offline_enabled TINYINT(1) NOT NULL DEFAULT 0,
            offline_dates VARCHAR(100) DEFAULT '',
            offline_batch1_seats INT NOT NULL DEFAULT 0,
            offline_batch1_status ENUM('open', 'closed') NOT NULL DEFAULT 'open',
            offline_batch2_seats INT NOT NULL DEFAULT 0,
            offline_batch2_status ENUM('open', 'closed') NOT NULL DEFAULT 'open',
            sort_order INT NOT NULL DEFAULT 100,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS reg_fee_packages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            mode ENUM('online', 'offline') NOT NULL DEFAULT 'online',
            label VARCHAR(200) NOT NULL,
            amount INT NOT NULL DEFAULT 699,
            min_team_size INT NOT NULL DEFAULT 1,
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            sort_order INT NOT NULL DEFAULT 10
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS reg_settings (
            setting_key VARCHAR(100) PRIMARY KEY,
            setting_value LONGTEXT DEFAULT NULL,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS reg_temp_queue (
            id INT AUTO_INCREMENT PRIMARY KEY,
            reg_id VARCHAR(40) NOT NULL UNIQUE,
            dedup_hash VARCHAR(64) NOT NULL,
            payload_json LONGTEXT NOT NULL,
            sync_status ENUM('pending', 'failed') NOT NULL DEFAULT 'pending',
            retry_count INT NOT NULL DEFAULT 0,
            last_error TEXT DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS reg_dedup_keys (
            id INT AUTO_INCREMENT PRIMARY KEY,
            dedup_hash VARCHAR(64) NOT NULL UNIQUE,
            reg_id VARCHAR(40) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS reg_topic_sheets (
            topic_name VARCHAR(180) PRIMARY KEY,
            sheet_id VARCHAR(120) NOT NULL,
            sheet_url VARCHAR(255) NOT NULL,
            reg_count INT NOT NULL DEFAULT 0,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS reg_group_enquiries (
            id INT AUTO_INCREMENT PRIMARY KEY,
            reg_id VARCHAR(40) NOT NULL,
            student_name VARCHAR(160) NOT NULL,
            college_name VARCHAR(200) NOT NULL,
            whatsapp_number VARCHAR(40) NOT NULL,
            email VARCHAR(180) NOT NULL,
            team_size INT NOT NULL DEFAULT 8,
            preferred_topic VARCHAR(180) NOT NULL,
            preferred_dates VARCHAR(160) NOT NULL,
            batch_type VARCHAR(100) DEFAULT '2-Day / 3-Day Offline Batch',
            notes TEXT DEFAULT NULL,
            status ENUM('new', 'contacted', 'confirmed') NOT NULL DEFAULT 'new',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    // Seed topics only when empty
    $topicCount = (int)$pdo->query("SELECT COUNT(*) FROM reg_topics")->fetchColumn();
    if ($topicCount === 0) {
        $seedTopics = [
            ['Full Stack Development', 'https://chat.whatsapp.com/FV6x7ELDTav7ykXvdHBhrR?s=cl&p=a&iam=2', 1, 'Dec 20–24', 23, 'open', 1, 'Dec 20–24', 7, 'open', 12, 'open', 1],
            ['Cybersecurity & Ethical Hacking', 'https://chat.whatsapp.com/C7Mp5xp1ethBzbftuhcBy8?s=cl&p=a&iam=2', 1, 'Dec 21–25', 31, 'open', 1, 'Dec 21–25', 9, 'open', 15, 'open', 2],
            ['AI, ML & Data Science', 'https://chat.whatsapp.com/C4a1Z5ObpTI5rxEWz9IcIM?s=cl&p=a&iam=2', 1, 'Dec 22–26', 27, 'open', 1, 'Dec 22–26', 11, 'open', 15, 'open', 3],
            ['AutoCAD', 'https://chat.whatsapp.com/LT6GymDkYw3BDWWUbgeXYC?s=cl&p=a&iam=2', 1, 'Dec 23–27', 40, 'open', 1, 'Dec 23–27', 15, 'open', 15, 'open', 4],
            ['IoT & Embedded System', 'https://chat.whatsapp.com/F1rZ3kziyE7EwiSNH6Ii0V?s=cl&p=a&iam=2', 1, 'Dec 24–28', 32, 'open', 1, 'Dec 24–28', 15, 'open', 15, 'open', 5],
            ['3D Game Development', 'https://chat.whatsapp.com/JnR1ZwTwryaL3vDbJzrZZH?s=cl&p=a&iam=2', 1, 'Dec 26–30', 39, 'open', 1, 'Dec 26–30', 15, 'open', 15, 'open', 6],
            ['UI/UX & Web Development', 'https://chat.whatsapp.com/KtRpW7f2xOtJpAq5aYaFm4?s=cl&p=a&iam=2', 1, 'Dec 26–30', 0, 'closed', 1, 'Dec 26–30', 0, 'closed', 0, 'closed', 7],
            ['AI Tools & Data Science', '', 1, 'Jan 1–5', 50, 'open', 0, '', 0, 'closed', 0, 'closed', 8],
            ['AI & Robotics', '', 1, 'Jan 3–7', 50, 'open', 0, '', 0, 'closed', 0, 'closed', 9],
            ['C Programming & Python', 'https://chat.whatsapp.com/FAm7OxQldLg3CW0534xo6X?s=cl&p=a&iam=2', 1, 'Jan 7–11', 48, 'open', 0, '', 0, 'closed', 0, 'closed', 10],
        ];
        $ins = $pdo->prepare("
            INSERT INTO reg_topics (
                topic_name, whatsapp_link,
                online_enabled, online_dates, online_seats, online_status,
                offline_enabled, offline_dates,
                offline_batch1_seats, offline_batch1_status,
                offline_batch2_seats, offline_batch2_status,
                sort_order
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        foreach ($seedTopics as $t) {
            $ins->execute($t);
        }
    }

    // Seed fee packages when empty
    $pkgCount = (int)$pdo->query("SELECT COUNT(*) FROM reg_fee_packages")->fetchColumn();
    if ($pkgCount === 0) {
        $seedPkgs = [
            ['online', '1 Week Online (Internship Certificate Only)', 699, 1, 1, 1],
            ['online', '1 Week Online (With 3 Certificates)', 799, 1, 1, 2],
            ['online', '2 Week Online (With 3 Certificates)', 999, 1, 1, 3],
            ['offline', '1 Day Offline & 4 Days Online (With 3 Certificates)', 1099, 1, 1, 1],
            ['offline', '2 Day Offline & 3 Days Online (With 3 Certificates — Teams 8+)', 1399, 8, 1, 2],
            ['offline', '3 Day Offline & 2 Days Online (With 3 Certificates — Teams 8+)', 1699, 8, 1, 3],
        ];
        $pkgIns = $pdo->prepare("
            INSERT INTO reg_fee_packages (mode, label, amount, min_team_size, is_active, sort_order)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        foreach ($seedPkgs as $p) {
            $pkgIns->execute($p);
        }
    }

    // Seed default settings if absent
    $defaults = [
        'banner_title' => 'ONLINE / OFFLINE INTERNSHIP & WORKSHOP 2026–2027',
        'online_schedule_range' => 'December 20, 2026 – January 11, 2027',
        'offline_schedule_range' => 'December 20–30, 2026',
        'offline_location' => 'Ernakulam',
        'online_time_note' => 'Online classes will be conducted live through Google Meet after 7:00 PM.',
        'upi_id' => 'techtopservice1@oksbi',
        'qr_merchant_name' => 'Tech Top',
        'support_whatsapp' => '+91 6238795437',
        'insta_handle' => '@retechnox',
        'insta_discount_amount' => '40',
        'referral_note' => 'Referral code offer available for first 30 registrations.',
        'whatsapp_instruction' => 'Join the WhatsApp group by copying the link below. Please request to join the group only after making the payment. You will be accepted into the group after verification within 24 hours.',
        'gas_web_app_url' => '',
        'gas_secret' => bin2hex(random_bytes(12)),
        'qr_image_data' => '',
        'master_sheet_url' => '',
        'online_sheet_gid' => '',
        'offline_sheet_gid' => '',
        'batch1_sheet_gid' => '',
        'batch2_sheet_gid' => '',
    ];
    $setIns = $pdo->prepare("INSERT IGNORE INTO reg_settings (setting_key, setting_value) VALUES (?, ?)");
    foreach ($defaults as $k => $v) {
        $setIns->execute([$k, $v]);
    }

    rtxCacheSet('reg_schema_ready', ['ok' => 1]);
    $initialized = true;
}

/**
 * Returns cached topics, fee packages, and public settings without hitting MySQL on warm loads.
 */
function rtxRegGetPublicData(?PDO $existingPdo = null): array
{
    $cached = rtxCacheGet('reg_public_bundle', 3600);
    if ($cached !== null && isset($cached['topics'], $cached['packages'], $cached['settings']) && (int)($cached['v'] ?? 0) === 2) {
        return $cached;
    }

    $pdo = $existingPdo ?: include __DIR__ . '/../db.php';
    try {
        $topics = $pdo->query("SELECT * FROM reg_topics ORDER BY sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
        $packages = $pdo->query("SELECT * FROM reg_fee_packages WHERE is_active = 1 ORDER BY mode ASC, sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        rtxRegEnsureSchema($pdo, true);
        $topics = $pdo->query("SELECT * FROM reg_topics ORDER BY sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
        $packages = $pdo->query("SELECT * FROM reg_fee_packages WHERE is_active = 1 ORDER BY mode ASC, sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
    }
    $allSettings = rtxRegGetSettings($pdo);
    unset($allSettings['gas_secret'], $allSettings['gas_web_app_url']);

    $rawQr = trim((string)($allSettings['qr_image_data'] ?? ''));
    if ($rawQr !== '' && strpos($rawQr, 'data:image/') === 0) {
        $allSettings['qr_has_custom'] = 1;
        $allSettings['qr_ver'] = sprintf('%u', crc32($rawQr));
    } else {
        $allSettings['qr_has_custom'] = 0;
        $allSettings['qr_ver'] = '';
    }
    unset($allSettings['qr_image_data']);

    $bundle = [
        'v' => 2,
        'topics' => $topics,
        'packages' => $packages,
        'settings' => $allSettings,
    ];
    rtxCacheSet('reg_public_bundle', $bundle);
    return $bundle;
}

function rtxRegGetEventSummary(int $eventId, ?PDO $existingPdo = null): ?array
{
    if ($eventId <= 0) {
        return null;
    }
    $cachedEvents = rtxCacheGet('upcoming_events', 3600);
    if (is_array($cachedEvents)) {
        foreach ($cachedEvents as $ev) {
            if ((int)($ev['id'] ?? 0) === $eventId) {
                return [
                    'id' => (int)$ev['id'],
                    'title' => (string)($ev['title'] ?? ''),
                    'category' => (string)($ev['category'] ?? ''),
                    'event_datetime' => (string)($ev['event_datetime'] ?? ''),
                    'venue_mode' => (string)($ev['venue_mode'] ?? ''),
                ];
            }
        }
    }
    $itemKey = 'reg_event_summary_' . $eventId;
    $cachedItem = rtxCacheGet($itemKey, 3600);
    if (is_array($cachedItem)) {
        return !empty($cachedItem['id']) ? $cachedItem : null;
    }
    try {
        $pdo = $existingPdo ?: include __DIR__ . '/../db.php';
        $stmt = $pdo->prepare("SELECT id, title, category, event_datetime, venue_mode FROM upcoming_events WHERE id = ? LIMIT 1");
        $stmt->execute([$eventId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        rtxCacheSet($itemKey, $row ?: ['missing' => 1]);
        return $row ?: null;
    } catch (Throwable $e) {
        return null;
    }
}

function rtxRegGetInternshipSummary(int $internId, ?PDO $existingPdo = null): ?array
{
    if ($internId <= 0) {
        return null;
    }
    $cachedInterns = rtxCacheGet('all_internships', 3600);
    if (is_array($cachedInterns)) {
        foreach ($cachedInterns as $it) {
            if ((int)($it['id'] ?? 0) === $internId) {
                return [
                    'id' => (int)$it['id'],
                    'title' => (string)($it['title'] ?? ''),
                    'status' => (string)($it['status'] ?? ''),
                ];
            }
        }
    }
    $itemKey = 'reg_intern_summary_' . $internId;
    $cachedItem = rtxCacheGet($itemKey, 3600);
    if (is_array($cachedItem)) {
        return !empty($cachedItem['id']) ? $cachedItem : null;
    }
    try {
        $pdo = $existingPdo ?: include __DIR__ . '/../db.php';
        $stmt = $pdo->prepare("SELECT id, title, status FROM internships WHERE id = ? LIMIT 1");
        $stmt->execute([$internId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        rtxCacheSet($itemKey, $row ?: ['missing' => 1]);
        return $row ?: null;
    } catch (Throwable $e) {
        return null;
    }
}

function rtxRegSpawnBackgroundSync(int $queueId): bool
{
    if ($queueId <= 0 || !function_exists('exec')) {
        return false;
    }
    $worker = __DIR__ . '/../sync_worker.php';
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

function rtxRegGetSettings(PDO $pdo): array
{
    try {
        $rows = $pdo->query("SELECT setting_key, setting_value FROM reg_settings")->fetchAll(PDO::FETCH_KEY_PAIR);
    } catch (PDOException $e) {
        rtxRegEnsureSchema($pdo, true);
        $rows = $pdo->query("SELECT setting_key, setting_value FROM reg_settings")->fetchAll(PDO::FETCH_KEY_PAIR);
    }
    $envUrl = trim((string)(getenv('RTX_GAS_WEBAPP_URL') ?: ''));
    $envSecret = trim((string)(getenv('RTX_GAS_SECRET') ?: ''));
    if ($envUrl !== '' && trim((string)($rows['gas_web_app_url'] ?? '')) === '') {
        $rows['gas_web_app_url'] = $envUrl;
    }
    if ($envSecret !== '') {
        $rows['gas_secret'] = $envSecret;
    }
    return $rows;
}

function rtxRegSetSetting(PDO $pdo, string $key, ?string $value): void
{
    $stmt = $pdo->prepare("
        INSERT INTO reg_settings (setting_key, setting_value) VALUES (?, ?)
        ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
    ");
    $stmt->execute([$key, $value ?? '']);
}

function rtxRegGetQrSrc(array $settings, string $pathPrefix = ''): string
{
    if (!empty($settings['qr_has_custom'])) {
        $ver = preg_replace('/[^0-9]/', '', (string)($settings['qr_ver'] ?? '1'));
        return $pathPrefix . 'poster.php?type=reg_qr&id=1&v=' . ($ver !== '' ? $ver : '1');
    }
    $dataUri = trim((string)($settings['qr_image_data'] ?? ''));
    if ($dataUri !== '' && strpos($dataUri, 'data:image/') === 0) {
        return $pathPrefix . 'poster.php?type=reg_qr&id=1&v=' . sprintf('%u', crc32($dataUri));
    }
    return $pathPrefix . 'admin/intern/uploads/DIBIN SBI QR.jpg';
}

function rtxRegBuildSheetExportUrl(string $sheetUrl, string $gid = ''): string
{
    if (preg_match('/\/spreadsheets\/d\/([a-zA-Z0-9_-]+)/', $sheetUrl, $m)) {
        $url = 'https://docs.google.com/spreadsheets/d/' . $m[1] . '/export?format=xlsx';
        if ($gid !== '') {
            $url .= '&gid=' . urlencode($gid);
        }
        return $url;
    }
    return '';
}

function rtxRegCallGas(PDO $pdo, array $postBody, ?array $getParams = null, int $timeout = 18): array
{
    $settings = rtxRegGetSettings($pdo);
    $url = trim((string)($settings['gas_web_app_url'] ?? ''));
    $secret = trim((string)($settings['gas_secret'] ?? ''));

    if ($url === '') {
        return ['ok' => false, 'error' => 'Google Apps Script Web App URL is not configured yet in Admin Settings.'];
    }

    if ($getParams !== null) {
        $getParams['secret'] = $secret;
        $sep = (strpos($url, '?') === false) ? '?' : '&';
        $targetUrl = $url . $sep . http_build_query($getParams);
    } else {
        $targetUrl = $url;
        $postBody['secret'] = $secret;
    }

    $ch = curl_init($targetUrl);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    curl_setopt($ch, CURLOPT_MAXREDIRS, 5);
    curl_setopt($ch, CURLOPT_TIMEOUT, $timeout);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 8);
    if ($getParams === null) {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($postBody, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));
    }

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
 * Attempts to sync a queued registration to Google Apps Script.
 * Deletes the temporary record from MySQL ONLY if Google confirms { ok: true }.
 */
function rtxRegSyncQueueRow(PDO $pdo, array $queueRow): array
{
    $payload = json_decode((string)$queueRow['payload_json'], true);
    if (!is_array($payload)) {
        return ['ok' => false, 'error' => 'Corrupt queued payload.'];
    }

    $res = rtxRegCallGas($pdo, [
        'action' => 'submit_registration',
        'registration' => $payload,
    ], null, 20);

    if (!empty($res['ok'])) {
        // Save minimal Month-Topic -> Google Sheet mapping (0 student rows!)
        $sheetKey = !empty($res['topicSheetName']) ? (string)$res['topicSheetName'] : (string)($payload['topic_name'] ?? '');
        if (!empty($res['topicSheetId']) && !empty($res['topicSheetUrl']) && $sheetKey !== '') {
            $memberCount = max(1, (int)($payload['team_size'] ?? 1));
            $up = $pdo->prepare("
                INSERT INTO reg_topic_sheets (topic_name, sheet_id, sheet_url, reg_count)
                VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    sheet_id = VALUES(sheet_id),
                    sheet_url = VALUES(sheet_url),
                    reg_count = reg_count + VALUES(reg_count)
            ");
            $up->execute([$sheetKey, $res['topicSheetId'], $res['topicSheetUrl'], $memberCount]);
        }

        // Save Master workbook & tab GIDs if returned
        $mapKeys = [
            'masterSheetUrl' => 'master_sheet_url',
            'onlineGid' => 'online_sheet_gid',
            'offlineGid' => 'offline_sheet_gid',
            'batch1Gid' => 'batch1_sheet_gid',
            'batch2Gid' => 'batch2_sheet_gid',
        ];
        foreach ($mapKeys as $resKey => $settingKey) {
            if (isset($res[$resKey]) && (string)$res[$resKey] !== '') {
                rtxRegSetSetting($pdo, $settingKey, (string)$res[$resKey]);
            }
        }

        // Verification confirmed -> DELETE temporary record (and screenshot blob) from MySQL
        $del = $pdo->prepare("DELETE FROM reg_temp_queue WHERE id = ?");
        $del->execute([(int)$queueRow['id']]);
        return ['ok' => true, 'response' => $res];
    }

    $upd = $pdo->prepare("
        UPDATE reg_temp_queue
        SET sync_status = 'failed', retry_count = retry_count + 1, last_error = ?
        WHERE id = ?
    ");
    $upd->execute([substr((string)($res['error'] ?? 'Sync failed'), 0, 1000), (int)$queueRow['id']]);
    return ['ok' => false, 'error' => (string)($res['error'] ?? 'Sync failed')];
}

function rtxRegFlushPendingQueue(PDO $pdo, int $maxRows = 5): array
{
    $stmt = $pdo->prepare("SELECT * FROM reg_temp_queue ORDER BY created_at ASC LIMIT ?");
    $stmt->bindValue(1, $maxRows, PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $synced = 0;
    $failed = 0;
    $lastError = '';
    foreach ($rows as $row) {
        $r = rtxRegSyncQueueRow($pdo, $row);
        if (!empty($r['ok'])) {
            $synced++;
        } else {
            $failed++;
            $lastError = (string)($r['error'] ?? '');
        }
    }
    return ['checked' => count($rows), 'synced' => $synced, 'failed' => $failed, 'lastError' => $lastError];
}
