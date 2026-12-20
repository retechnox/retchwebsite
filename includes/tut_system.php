<?php
/**
 * Retechnox Online & Offline Tuition Registration System Core
 * Manages dynamic tuition subjects/topics, details, Batch 1/2 seats, fee packages,
 * low-footprint temp queue, deduplication keys, and Google Apps Script synchronization.
 */

date_default_timezone_set('Asia/Kolkata');
require_once __DIR__ . '/data_cache.php';

function rtxTutEnsureSchema(PDO $pdo, bool $force = false): void
{
    static $initialized = false;
    if ($initialized && !$force) {
        return;
    }
    if (!$force && rtxCacheGet('tut_schema_ready_v5', 86400) !== null) {
        $initialized = true;
        return;
    }

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS tut_topics (
            id INT AUTO_INCREMENT PRIMARY KEY,
            topic_name VARCHAR(180) NOT NULL UNIQUE,
            program_group VARCHAR(180) DEFAULT '',
            details TEXT DEFAULT NULL,
            allow_tuition_only TINYINT(1) NOT NULL DEFAULT 1,
            tuition_only_fee INT NOT NULL DEFAULT 0,
            allow_internship TINYINT(1) NOT NULL DEFAULT 0,
            tuition_internship_fee INT NOT NULL DEFAULT 0,
            whatsapp_link VARCHAR(500) DEFAULT '',
            whatsapp_link_internship VARCHAR(500) DEFAULT '',
            poster_data LONGTEXT DEFAULT NULL,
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

    foreach ([
        'program_group' => "ALTER TABLE tut_topics ADD COLUMN program_group VARCHAR(180) DEFAULT '' AFTER topic_name",
        'details' => "ALTER TABLE tut_topics ADD COLUMN details TEXT DEFAULT NULL AFTER program_group",
        'allow_tuition_only' => "ALTER TABLE tut_topics ADD COLUMN allow_tuition_only TINYINT(1) NOT NULL DEFAULT 1 AFTER details",
        'tuition_only_fee' => "ALTER TABLE tut_topics ADD COLUMN tuition_only_fee INT NOT NULL DEFAULT 0 AFTER allow_tuition_only",
        'allow_internship' => "ALTER TABLE tut_topics ADD COLUMN allow_internship TINYINT(1) NOT NULL DEFAULT 0 AFTER tuition_only_fee",
        'tuition_internship_fee' => "ALTER TABLE tut_topics ADD COLUMN tuition_internship_fee INT NOT NULL DEFAULT 0 AFTER allow_internship",
        'whatsapp_link_internship' => "ALTER TABLE tut_topics ADD COLUMN whatsapp_link_internship VARCHAR(500) DEFAULT '' AFTER whatsapp_link",
        'poster_data' => "ALTER TABLE tut_topics ADD COLUMN poster_data LONGTEXT DEFAULT NULL AFTER whatsapp_link_internship",
    ] as $colName => $alterSql) {
        try {
            if (!$pdo->query("SHOW COLUMNS FROM tut_topics LIKE '{$colName}'")->fetch()) {
                $pdo->exec($alterSql);
            }
        } catch (Throwable $e) {}
    }

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS tut_fee_packages (
            id INT AUTO_INCREMENT PRIMARY KEY,
            mode ENUM('online', 'offline') NOT NULL DEFAULT 'online',
            label VARCHAR(200) NOT NULL,
            amount INT NOT NULL DEFAULT 499,
            subject_count INT NOT NULL DEFAULT 0,
            includes_internship TINYINT(1) NOT NULL DEFAULT 0,
            min_team_size INT NOT NULL DEFAULT 1,
            is_active TINYINT(1) NOT NULL DEFAULT 1,
            sort_order INT NOT NULL DEFAULT 10
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    foreach ([
        'subject_count' => "ALTER TABLE tut_fee_packages ADD COLUMN subject_count INT NOT NULL DEFAULT 0 AFTER amount",
        'includes_internship' => "ALTER TABLE tut_fee_packages ADD COLUMN includes_internship TINYINT(1) NOT NULL DEFAULT 0 AFTER subject_count",
    ] as $colName => $alterSql) {
        try {
            if (!$pdo->query("SHOW COLUMNS FROM tut_fee_packages LIKE '{$colName}'")->fetch()) {
                $pdo->exec($alterSql);
            }
        } catch (Throwable $e) {}
    }

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS tut_settings (
            setting_key VARCHAR(100) PRIMARY KEY,
            setting_value LONGTEXT DEFAULT NULL,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS tut_temp_queue (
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
        CREATE TABLE IF NOT EXISTS tut_dedup_keys (
            id INT AUTO_INCREMENT PRIMARY KEY,
            dedup_hash VARCHAR(64) NOT NULL UNIQUE,
            reg_id VARCHAR(40) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS tut_topic_sheets (
            topic_name VARCHAR(180) PRIMARY KEY,
            sheet_id VARCHAR(120) NOT NULL,
            sheet_url VARCHAR(255) NOT NULL,
            reg_count INT NOT NULL DEFAULT 0,
            updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $pdo->exec("
        CREATE TABLE IF NOT EXISTS tut_group_enquiries (
            id INT AUTO_INCREMENT PRIMARY KEY,
            reg_id VARCHAR(40) NOT NULL,
            student_name VARCHAR(160) NOT NULL,
            college_name VARCHAR(200) NOT NULL,
            whatsapp_number VARCHAR(40) NOT NULL,
            email VARCHAR(180) NOT NULL,
            team_size INT NOT NULL DEFAULT 8,
            preferred_topic VARCHAR(180) NOT NULL,
            preferred_dates VARCHAR(160) NOT NULL,
            batch_type VARCHAR(100) DEFAULT 'Group Tuition Batch',
            notes TEXT DEFAULT NULL,
            status ENUM('new', 'contacted', 'confirmed') NOT NULL DEFAULT 'new',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    // Seed default tuition fee packages when empty (editable in Admin -> Settings)
    $pkgCount = (int)$pdo->query("SELECT COUNT(*) FROM tut_fee_packages")->fetchColumn();
    if ($pkgCount === 0) {
        $seedPkgs = [
            ['online', 'Option 1 - Basic Plan (Tuition Only)', 499, 1, 0, 1, 1, 1],
            ['online', 'Option 2 - Offer Plan (Internship with Certificate + 10 KTU Activity Points)', 699, 1, 1, 1, 1, 2],
            ['online', 'SINGLE SUBJECT', 199, 1, 0, 1, 1, 3],
            ['online', 'ANY 2 SUBJECTS', 399, 2, 0, 1, 1, 4],
            ['online', 'COMBO OFFER : ALL 3 SUBJECTS', 550, 3, 0, 1, 1, 5],
            ['offline', 'Offline Classroom Tuition + Recorded Backup', 999, 0, 0, 1, 1, 6],
            ['offline', 'Group Classroom Tuition Batch (Teams 10+)', 799, 0, 0, 10, 1, 7],
        ];
        $pkgIns = $pdo->prepare("
            INSERT INTO tut_fee_packages (mode, label, amount, subject_count, includes_internship, min_team_size, is_active, sort_order)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        foreach ($seedPkgs as $p) {
            $pkgIns->execute($p);
        }
    }

    // Inherit payment QR / UPI / WhatsApp defaults from reg_settings if available
    $sharedUpi = 'techtopservice1@oksbi';
    $sharedMerchant = 'Tech Top';
    $sharedSupportWa = '+91 6238795437';
    $sharedQrData = '';
    try {
        $regSet = $pdo->query("SELECT setting_key, setting_value FROM reg_settings WHERE setting_key IN ('upi_id','qr_merchant_name','support_whatsapp','qr_image_data')")->fetchAll(PDO::FETCH_KEY_PAIR);
        if (!empty($regSet['upi_id'])) $sharedUpi = (string)$regSet['upi_id'];
        if (!empty($regSet['qr_merchant_name'])) $sharedMerchant = (string)$regSet['qr_merchant_name'];
        if (!empty($regSet['support_whatsapp'])) $sharedSupportWa = (string)$regSet['support_whatsapp'];
        if (!empty($regSet['qr_image_data'])) $sharedQrData = (string)$regSet['qr_image_data'];
    } catch (Throwable $e) {}

    $defaults = [
        'banner_title' => 'KTU TUITION — LIVE & RECORDED CLASSES 2026–2027',
        'online_schedule_range' => 'Evening Live Batches + Recorded Access',
        'offline_schedule_range' => 'Campus / Center Batches',
        'offline_location' => 'Ernakulam',
        'online_time_note' => 'Tuition classes include live interactive Google Meet doubt-clearing sessions and recorded video access.',
        'upi_id' => $sharedUpi,
        'qr_merchant_name' => $sharedMerchant,
        'support_whatsapp' => $sharedSupportWa,
        'insta_handle' => '@retechnox',
        'insta_discount_amount' => '40',
        'referral_note' => 'Referral code and classmate group discounts available.',
        'whatsapp_instruction' => 'Join the WhatsApp group by copying the link below. Please request to join the group only after making the payment. You will be accepted into the group after verification within 24 hours.',
        'gas_web_app_url' => '',
        'gas_secret' => bin2hex(random_bytes(12)),
        'qr_image_data' => $sharedQrData,
        'master_sheet_url' => '',
        'online_sheet_gid' => '',
        'offline_sheet_gid' => '',
        'batch1_sheet_gid' => '',
        'batch2_sheet_gid' => '',
    ];
    $setIns = $pdo->prepare("INSERT IGNORE INTO tut_settings (setting_key, setting_value) VALUES (?, ?)");
    foreach ($defaults as $k => $v) {
        $setIns->execute([$k, $v]);
    }

    // One-time seed of S2 Programming in C (GXEST204) so Admin can edit its dates, seats, fees & WA links directly
    try {
        $seededFlag = $pdo->query("SELECT setting_value FROM tut_settings WHERE setting_key = 's2_default_seeded'")->fetchColumn();
        if (!$seededFlag) {
            $hasS2 = (int)$pdo->query("SELECT COUNT(*) FROM tut_topics WHERE LOWER(topic_name) LIKE '%gxest204%' OR LOWER(program_group) LIKE '%s2%'")->fetchColumn();
            if ($hasS2 === 0) {
                $pdo->prepare("
                    INSERT IGNORE INTO tut_topics
                    (topic_name, program_group, details, allow_tuition_only, tuition_only_fee, allow_internship, tuition_internship_fee,
                     online_enabled, online_dates, online_seats, online_status, offline_enabled, sort_order)
                    VALUES (?, ?, ?, 1, 499, 1, 699, 1, ?, 50, 'open', 0, 4)
                ")->execute([
                    'S2 PROGRAMMING IN C - GXEST204 (2024 Scheme)',
                    '2) S2 TUITION',
                    "• 4 DAYS OF LIVE CLASSES (Google Meet)\n• LIVE CLASS DATES: JAN 11, 12, 13, 14\n• 100% Exam-Oriented Preparation from Absolute Basics\n• Repeated Topics & Previous Year QP Discussions\n• Recorded Class & Study Notes Provided",
                    'Jan 11 – 14',
                ]);
                rtxCacheInvalidate('tut_public_bundle');
                rtxCacheInvalidate('admin_tut_snapshot');
            }
            $pdo->prepare("INSERT INTO tut_settings (setting_key, setting_value) VALUES ('s2_default_seeded', '1') ON DUPLICATE KEY UPDATE setting_value = '1'")->execute();
        }
    } catch (Throwable $e) {}

    rtxCacheSet('tut_schema_ready_v5', ['ok' => 1]);
    $initialized = true;
}

function rtxTutTopicLightColumns(): string
{
    return "id, topic_name, program_group, details, allow_tuition_only, tuition_only_fee, allow_internship, tuition_internship_fee, whatsapp_link, whatsapp_link_internship, CASE WHEN poster_data IS NOT NULL AND poster_data != '' THEN 1 ELSE 0 END AS has_poster, UNIX_TIMESTAMP(updated_at) AS poster_ver, online_enabled, online_dates, online_seats, online_status, offline_enabled, offline_dates, offline_batch1_seats, offline_batch1_status, offline_batch2_seats, offline_batch2_status, sort_order, updated_at";
}

function rtxTutGetSettings(PDO $pdo, bool $bypassCache = false): array
{
    $cachedRows = $bypassCache ? null : rtxCacheGet('tut_settings_map', 3600);
    if (is_array($cachedRows) && !empty($cachedRows)) {
        $rows = $cachedRows;
    } else {
        try {
            $rows = $pdo->query("SELECT setting_key, setting_value FROM tut_settings")->fetchAll(PDO::FETCH_KEY_PAIR);
        } catch (PDOException $e) {
            rtxTutEnsureSchema($pdo, true);
            $rows = $pdo->query("SELECT setting_key, setting_value FROM tut_settings")->fetchAll(PDO::FETCH_KEY_PAIR);
        }
        if (is_array($rows)) {
            rtxCacheSet('tut_settings_map', $rows);
        }
    }
    $envUrl = trim((string)(getenv('RTX_TUT_GAS_WEBAPP_URL') ?: ''));
    $envSecret = trim((string)(getenv('RTX_TUT_GAS_SECRET') ?: ''));
    if ($envUrl !== '' && trim((string)($rows['gas_web_app_url'] ?? '')) === '') {
        $rows['gas_web_app_url'] = $envUrl;
    }
    if ($envSecret !== '') {
        $rows['gas_secret'] = $envSecret;
    }
    return $rows;
}

function rtxTutSetSetting(PDO $pdo, string $key, ?string $value): void
{
    $stmt = $pdo->prepare("
        INSERT INTO tut_settings (setting_key, setting_value) VALUES (?, ?)
        ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
    ");
    $stmt->execute([$key, $value ?? '']);
    rtxCacheInvalidate('tut_settings_map');
}

function rtxTutGetPublicData(?PDO $existingPdo = null, bool $forceRebuild = false): array
{
    $cached = $forceRebuild ? null : rtxCacheGet('tut_public_bundle', 3600);
    if ($cached !== null && isset($cached['topics'], $cached['packages'], $cached['settings']) && (int)($cached['v'] ?? 0) === 2) {
        return $cached;
    }

    $pdo = $existingPdo ?: include __DIR__ . '/../db.php';
    $cols = rtxTutTopicLightColumns();
    try {
        $topics = $pdo->query("SELECT {$cols} FROM tut_topics ORDER BY sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
        $packages = $pdo->query("SELECT * FROM tut_fee_packages WHERE is_active = 1 ORDER BY mode ASC, sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        rtxTutEnsureSchema($pdo, true);
        $topics = $pdo->query("SELECT {$cols} FROM tut_topics ORDER BY sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
        $packages = $pdo->query("SELECT * FROM tut_fee_packages WHERE is_active = 1 ORDER BY mode ASC, sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
    }
    $allSettings = rtxTutGetSettings($pdo, $forceRebuild);
    unset($allSettings['gas_secret'], $allSettings['gas_web_app_url']);

    $rawQr = trim((string)($allSettings['qr_image_data'] ?? ''));
    if ($rawQr !== '' && strpos($rawQr, 'data:image/') === 0) {
        $allSettings['qr_has_custom'] = 1;
        $allSettings['qr_ver'] = substr(md5($rawQr), 0, 10);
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
    rtxCacheSet('tut_public_bundle', $bundle);
    return $bundle;
}

function rtxTutGetLegacySummary(int $tutId, ?PDO $existingPdo = null): ?array
{
    if ($tutId <= 0) {
        return null;
    }
    try {
        $pdo = $existingPdo ?: include __DIR__ . '/../db.php';
        $stmt = $pdo->prepare("SELECT id, title, description, amount FROM tuitions WHERE id = ? LIMIT 1");
        $stmt->execute([$tutId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    } catch (Throwable $e) {
        return null;
    }
}

function rtxTutGetQrSrc(array $settings, string $pathPrefix = ''): string
{
    if (!empty($settings['qr_has_custom'])) {
        $ver = preg_replace('/[^a-zA-Z0-9]/', '', (string)($settings['qr_ver'] ?? '1'));
        return $pathPrefix . 'poster.php?type=tut_qr&id=1&v=' . ($ver !== '' ? $ver : '1');
    }
    $dataUri = trim((string)($settings['qr_image_data'] ?? ''));
    if ($dataUri !== '' && strpos($dataUri, 'data:image/') === 0) {
        return $pathPrefix . 'poster.php?type=tut_qr&id=1&v=' . substr(md5($dataUri), 0, 10);
    }
    return $pathPrefix . 'admin/intern/uploads/DIBIN SBI QR.jpg';
}

function rtxTutBuildSheetExportUrl(string $sheetUrl, string $gid = ''): string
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

function rtxTutSpawnBackgroundSync(int $queueId): bool
{
    if ($queueId <= 0 || !function_exists('exec')) {
        return false;
    }
    $worker = __DIR__ . '/../sync_tut_worker.php';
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

function rtxTutCallGas(PDO $pdo, array $postBody, ?array $getParams = null, int $timeout = 18): array
{
    $settings = rtxTutGetSettings($pdo);
    $url = trim((string)($settings['gas_web_app_url'] ?? ''));
    $secret = trim((string)($settings['gas_secret'] ?? ''));

    if ($url === '') {
        return ['ok' => false, 'error' => 'Tuition Google Apps Script Web App URL is not configured yet in Admin Settings.'];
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

function rtxTutSyncQueueRow(PDO $pdo, array $queueRow): array
{
    $payload = json_decode((string)$queueRow['payload_json'], true);
    if (!is_array($payload)) {
        return ['ok' => false, 'error' => 'Corrupt queued payload.'];
    }

    $topicItems = is_array($payload['topic_items'] ?? null) ? array_values($payload['topic_items']) : [];
    $firstPayload = $payload;
    if (count($topicItems) > 1) {
        // Set top-level topic_name/dates to item 0 so even legacy Apps Script logs row 1 with single topic,
        // while updated TuitionCode.gs/Code.gs reads topic_items[] to write all rows in one call.
        $firstPayload['topic_name'] = (string)($topicItems[0]['topic_name'] ?? $payload['topic_name'] ?? '');
        $firstPayload['selected_dates'] = (string)($topicItems[0]['dates'] ?? $payload['selected_dates'] ?? '');
    }

    $res = rtxTutCallGas($pdo, [
        'action' => 'submit_registration',
        'registration' => $firstPayload,
    ], null, 20);

    if (!empty($res['ok'])) {
        // Legacy Apps Script fallback: if GAS did not expand topic_items[] itself, send remaining topics individually
        if (count($topicItems) > 1 && empty($res['multiTopicHandled'])) {
            $baseRegId = (string)($payload['reg_id'] ?? '');
            for ($i = 1; $i < count($topicItems); $i++) {
                $tItem = $topicItems[$i];
                $subPayload = $payload;
                $subPayload['reg_id'] = $baseRegId . '-T' . ($i + 1);
                $subPayload['topic_name'] = (string)($tItem['topic_name'] ?? '');
                $subPayload['topic_names'] = [(string)($tItem['topic_name'] ?? '')];
                $subPayload['topic_items'] = [$tItem];
                $subPayload['selected_dates'] = (string)($tItem['dates'] ?? $payload['selected_dates'] ?? '');
                if (!empty($tItem['package_label'])) {
                    $subPayload['package_label'] = (string)$tItem['package_label'];
                }
                $subPayload['total_payable'] = 0;
                $subPayload['fee_per_student'] = 0;
                $subPayload['screenshot_base64'] = '';
                $subPayload['comments'] = trim(((string)($payload['comments'] ?? '')) . (!empty($res['screenshotUrl']) ? (' | Screenshot: ' . (string)$res['screenshotUrl']) : ''));
                rtxTutCallGas($pdo, [
                    'action' => 'submit_registration',
                    'registration' => $subPayload,
                ], null, 18);
            }
        }
        $sheetKey = !empty($res['topicSheetName']) ? (string)$res['topicSheetName'] : (string)($payload['topic_name'] ?? '');
        if (!empty($res['topicSheetId']) && !empty($res['topicSheetUrl']) && $sheetKey !== '') {
            $memberCount = max(1, (int)($payload['team_size'] ?? 1));
            $up = $pdo->prepare("
                INSERT INTO tut_topic_sheets (topic_name, sheet_id, sheet_url, reg_count)
                VALUES (?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    sheet_id = VALUES(sheet_id),
                    sheet_url = VALUES(sheet_url),
                    reg_count = reg_count + VALUES(reg_count)
            ");
            $up->execute([$sheetKey, $res['topicSheetId'], $res['topicSheetUrl'], $memberCount]);
        }

        $mapKeys = [
            'masterSheetUrl' => 'master_sheet_url',
            'onlineGid' => 'online_sheet_gid',
            'offlineGid' => 'offline_sheet_gid',
            'batch1Gid' => 'batch1_sheet_gid',
            'batch2Gid' => 'batch2_sheet_gid',
        ];
        foreach ($mapKeys as $resKey => $settingKey) {
            if (isset($res[$resKey]) && (string)$res[$resKey] !== '') {
                rtxTutSetSetting($pdo, $settingKey, (string)$res[$resKey]);
            }
        }

        $del = $pdo->prepare("DELETE FROM tut_temp_queue WHERE id = ?");
        $del->execute([(int)$queueRow['id']]);
        return ['ok' => true, 'response' => $res];
    }

    $upd = $pdo->prepare("
        UPDATE tut_temp_queue
        SET sync_status = 'failed', retry_count = retry_count + 1, last_error = ?
        WHERE id = ?
    ");
    $upd->execute([substr((string)($res['error'] ?? 'Sync failed'), 0, 1000), (int)$queueRow['id']]);
    return ['ok' => false, 'error' => (string)($res['error'] ?? 'Sync failed')];
}

function rtxTutFlushPendingQueue(PDO $pdo, int $maxRows = 5): array
{
    $stmt = $pdo->prepare("SELECT * FROM tut_temp_queue ORDER BY created_at ASC LIMIT ?");
    $stmt->bindValue(1, $maxRows, PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $synced = 0;
    $failed = 0;
    $lastError = '';
    foreach ($rows as $row) {
        $r = rtxTutSyncQueueRow($pdo, $row);
        if (!empty($r['ok'])) {
            $synced++;
        } else {
            $failed++;
            $lastError = (string)($r['error'] ?? '');
        }
    }
    return ['checked' => count($rows), 'synced' => $synced, 'failed' => $failed, 'lastError' => $lastError];
}

function rtxTutClassifyTopicSection(array $topic): string
{
    $grp = strtolower(trim((string)($topic['program_group'] ?? '')));
    $name = strtolower(trim((string)($topic['topic_name'] ?? '')));
    if (
        strpos($grp, 's2') !== false
        || preg_match('/\bs2\b/i', $name)
        || strpos($name, 'gxest204') !== false
        || strpos($name, 'programming in c') !== false
        || !empty($topic['allow_internship'])
    ) {
        return 's2';
    }
    return 's1';
}
