<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/../includes/reg_system.php';

$tab = $_GET['tab'] ?? 'topics';
if (!in_array($tab, ['topics', 'registrations', 'enquiries', 'settings'], true)) {
    $tab = 'topics';
}

$flashSuccess = '';
$flashError = '';
$pdo = null;

$getPdo = static function () use (&$pdo): PDO {
    if ($pdo === null) {
        $pdo = include __DIR__ . '/../db.php';
        rtxRegEnsureSchema($pdo);
    }
    return $pdo;
};

if (isset($_GET['refresh'])) {
    rtxCacheInvalidate('admin_reg_snapshot', 'reg_public_bundle');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = $getPdo();
    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'save_topic') {
            $id = (int)($_POST['topic_id'] ?? 0);
            $name = trim((string)($_POST['topic_name'] ?? ''));
            $wa = trim((string)($_POST['whatsapp_link'] ?? ''));
            $onEn = isset($_POST['online_enabled']) ? 1 : 0;
            $onDates = trim((string)($_POST['online_dates'] ?? ''));
            $onSeats = max(0, (int)($_POST['online_seats'] ?? 0));
            $onStatus = ($_POST['online_status'] ?? 'open') === 'closed' || $onSeats === 0 ? 'closed' : 'open';

            $offEn = isset($_POST['offline_enabled']) ? 1 : 0;
            $offDates = trim((string)($_POST['offline_dates'] ?? ''));
            $b1Seats = max(0, (int)($_POST['offline_batch1_seats'] ?? 0));
            $b1Status = ($_POST['offline_batch1_status'] ?? 'open') === 'closed' || $b1Seats === 0 ? 'closed' : 'open';
            $b2Seats = max(0, (int)($_POST['offline_batch2_seats'] ?? 0));
            $b2Status = ($_POST['offline_batch2_status'] ?? 'open') === 'closed' || $b2Seats === 0 ? 'closed' : 'open';
            $sortOrder = (int)($_POST['sort_order'] ?? 100);

            if ($name === '') {
                throw new RuntimeException('Topic name cannot be empty.');
            }
            if ($id > 0) {
                $stmt = $pdo->prepare("
                    UPDATE reg_topics SET
                        topic_name = ?, whatsapp_link = ?,
                        online_enabled = ?, online_dates = ?, online_seats = ?, online_status = ?,
                        offline_enabled = ?, offline_dates = ?,
                        offline_batch1_seats = ?, offline_batch1_status = ?,
                        offline_batch2_seats = ?, offline_batch2_status = ?,
                        sort_order = ?
                    WHERE id = ?
                ");
                $stmt->execute([$name, $wa, $onEn, $onDates, $onSeats, $onStatus, $offEn, $offDates, $b1Seats, $b1Status, $b2Seats, $b2Status, $sortOrder, $id]);
                $flashSuccess = 'Topic "' . $name . '" updated.';
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO reg_topics (
                        topic_name, whatsapp_link,
                        online_enabled, online_dates, online_seats, online_status,
                        offline_enabled, offline_dates,
                        offline_batch1_seats, offline_batch1_status,
                        offline_batch2_seats, offline_batch2_status,
                        sort_order
                    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$name, $wa, $onEn, $onDates, $onSeats, $onStatus, $offEn, $offDates, $b1Seats, $b1Status, $b2Seats, $b2Status, $sortOrder]);
                $flashSuccess = 'New topic "' . $name . '" added.';
            }
            $tab = 'topics';
        } elseif ($action === 'delete_topic') {
            $id = (int)($_POST['topic_id'] ?? 0);
            $pdo->prepare("DELETE FROM reg_topics WHERE id = ?")->execute([$id]);
            $flashSuccess = 'Topic deleted.';
            $tab = 'topics';
        } elseif ($action === 'save_package') {
            $pkgId = (int)($_POST['package_id'] ?? 0);
            $mode = ($_POST['mode'] ?? 'online') === 'offline' ? 'offline' : 'online';
            $label = trim((string)($_POST['label'] ?? ''));
            $amount = max(0, (int)($_POST['amount'] ?? 0));
            $minTeam = max(1, (int)($_POST['min_team_size'] ?? 1));
            $active = isset($_POST['is_active']) ? 1 : 0;
            if ($label === '') {
                throw new RuntimeException('Package label is required.');
            }
            if ($pkgId > 0) {
                $pdo->prepare("UPDATE reg_fee_packages SET mode = ?, label = ?, amount = ?, min_team_size = ?, is_active = ? WHERE id = ?")
                    ->execute([$mode, $label, $amount, $minTeam, $active, $pkgId]);
                $flashSuccess = 'Fee package updated.';
            } else {
                $pdo->prepare("INSERT INTO reg_fee_packages (mode, label, amount, min_team_size, is_active, sort_order) VALUES (?, ?, ?, ?, ?, 10)")
                    ->execute([$mode, $label, $amount, $minTeam, $active]);
                $flashSuccess = 'Fee package added.';
            }
            $tab = 'settings';
        } elseif ($action === 'delete_package') {
            $pdo->prepare("DELETE FROM reg_fee_packages WHERE id = ?")->execute([(int)($_POST['package_id'] ?? 0)]);
            $flashSuccess = 'Fee package removed.';
            $tab = 'settings';
        } elseif ($action === 'save_settings') {
            $keys = [
                'banner_title', 'online_schedule_range', 'offline_schedule_range',
                'offline_location', 'online_time_note', 'upi_id', 'qr_merchant_name',
                'support_whatsapp', 'insta_handle', 'insta_discount_amount',
                'referral_note', 'whatsapp_instruction', 'gas_web_app_url', 'gas_secret'
            ];
            foreach ($keys as $k) {
                if (isset($_POST[$k])) {
                    rtxRegSetSetting($pdo, $k, trim((string)$_POST[$k]));
                }
            }
            // Optional Payment QR upload stored directly in MySQL so it persists across Render restarts
            if (isset($_FILES['qr_image']) && $_FILES['qr_image']['error'] === UPLOAD_ERR_OK) {
                $tmp = $_FILES['qr_image']['tmp_name'];
                $mime = mime_content_type($tmp);
                if (in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true)) {
                    $rawImg = file_get_contents($tmp);
                    if ($rawImg !== false && strlen($rawImg) <= 1500000) {
                        rtxRegSetSetting($pdo, 'qr_image_data', 'data:' . $mime . ';base64,' . base64_encode($rawImg));
                    }
                }
            }
            $flashSuccess = 'Settings saved cleanly.';
            $tab = 'settings';
        } elseif ($action === 'test_gas') {
            $ping = rtxRegCallGas($pdo, [], ['action' => 'ping'], 15);
            if (!empty($ping['ok'])) {
                if (!empty($ping['masterSheetUrl'])) {
                    rtxRegSetSetting($pdo, 'master_sheet_url', (string)$ping['masterSheetUrl']);
                }
                if (!empty($ping['tabs']) && is_array($ping['tabs'])) {
                    foreach (['onlineGid' => 'online_sheet_gid', 'offlineGid' => 'offline_sheet_gid', 'batch1Gid' => 'batch1_sheet_gid', 'batch2Gid' => 'batch2_sheet_gid'] as $tk => $sk) {
                        if (!empty($ping['tabs'][$tk])) {
                            rtxRegSetSetting($pdo, $sk, (string)$ping['tabs'][$tk]);
                        }
                    }
                }
                if (!empty($ping['driveSheets']) && is_array($ping['driveSheets'])) {
                    $upTs = $pdo->prepare("
                        INSERT INTO reg_topic_sheets (topic_name, sheet_id, sheet_url, reg_count)
                        VALUES (?, ?, ?, 0)
                        ON DUPLICATE KEY UPDATE sheet_id = VALUES(sheet_id), sheet_url = VALUES(sheet_url)
                    ");
                    foreach ($ping['driveSheets'] as $ds) {
                        if (!empty($ds['name']) && !empty($ds['id']) && !empty($ds['url'])) {
                            $upTs->execute([(string)$ds['name'], (string)$ds['id'], (string)$ds['url']]);
                        }
                    }
                }
                $flashSuccess = 'Connected! Master & Drive Topic Sheets synced cleanly.';
            } else {
                $flashError = 'Google Apps Script Test Failed: ' . ($ping['error'] ?? 'Unknown error');
            }
            $tab = 'settings';
        } elseif ($action === 'sync_drive_sheets') {
            $res = rtxRegCallGas($pdo, [], ['action' => 'list_drive_sheets'], 20);
            if (!empty($res['ok'])) {
                $list = $res['driveSheets'] ?? [];
                $upTs = $pdo->prepare("
                    INSERT INTO reg_topic_sheets (topic_name, sheet_id, sheet_url, reg_count)
                    VALUES (?, ?, ?, 0)
                    ON DUPLICATE KEY UPDATE sheet_id = VALUES(sheet_id), sheet_url = VALUES(sheet_url)
                ");
                foreach ($list as $ds) {
                    if (!empty($ds['name']) && !empty($ds['id']) && !empty($ds['url'])) {
                        $upTs->execute([(string)$ds['name'], (string)$ds['id'], (string)$ds['url']]);
                    }
                }
                $flashSuccess = 'Loaded ' . count($list) . ' Month-Topic Excel file(s) from Google Drive.';
            } else {
                $flashError = 'Could not load Drive files: ' . ($res['error'] ?? 'Unknown error');
            }
            $tab = 'registrations';
        } elseif ($action === 'init_all_topic_sheets') {
            $allT = $pdo->query("SELECT topic_name, online_dates, offline_dates FROM reg_topics ORDER BY sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
            $payloadTopics = [];
            foreach ($allT as $tp) {
                $dates = trim((string)($tp['online_dates'] ?: $tp['offline_dates']));
                $payloadTopics[] = ['topic_name' => $tp['topic_name'], 'dates' => $dates];
            }
            $res = rtxRegCallGas($pdo, ['action' => 'init_all_topic_sheets', 'topics' => $payloadTopics], null, 35);
            if (!empty($res['ok'])) {
                $list = $res['driveSheets'] ?? [];
                $upTs = $pdo->prepare("
                    INSERT INTO reg_topic_sheets (topic_name, sheet_id, sheet_url, reg_count)
                    VALUES (?, ?, ?, 0)
                    ON DUPLICATE KEY UPDATE sheet_id = VALUES(sheet_id), sheet_url = VALUES(sheet_url)
                ");
                foreach ($list as $ds) {
                    if (!empty($ds['name']) && !empty($ds['id']) && !empty($ds['url'])) {
                        $upTs->execute([(string)$ds['name'], (string)$ds['id'], (string)$ds['url']]);
                    }
                }
                $flashSuccess = 'All ' . count($list) . ' Month & Topic Excel file(s) are ready in Google Drive!';
            } else {
                $flashError = 'Failed creating Drive Excel files: ' . ($res['error'] ?? 'Unknown error');
            }
            $tab = 'registrations';
        } elseif ($action === 'retry_queue') {
            $res = rtxRegFlushPendingQueue($pdo, 15);
            if ($res['synced'] > 0 && $res['failed'] === 0) {
                $flashSuccess = 'Synced ' . $res['synced'] . ' queued registration(s) to Google Sheets and cleared temporary MySQL rows.';
            } elseif ($res['checked'] === 0) {
                $flashSuccess = 'Temporary queue is empty (all registrations synced).';
            } else {
                $flashError = 'Synced: ' . $res['synced'] . ', Remaining Failed: ' . $res['failed'] . '. Last error: ' . $res['lastError'];
            }
            $tab = 'registrations';
        } elseif ($action === 'update_reg_status') {
            $regId = trim((string)($_POST['reg_id'] ?? ''));
            $newStatus = trim((string)($_POST['new_status'] ?? 'Verified'));
            $topicName = trim((string)($_POST['topic_name'] ?? ''));
            $upRes = rtxRegCallGas($pdo, [
                'action' => 'update_status',
                'reg_id' => $regId,
                'status' => $newStatus,
                'topic_name' => $topicName,
            ], null, 15);
            if (!empty($upRes['ok'])) {
                $flashSuccess = 'Registration ' . $regId . ' updated to "' . $newStatus . '" in Google Sheets.';
            } else {
                $flashError = 'Status update failed: ' . ($upRes['error'] ?? 'Unknown error');
            }
            $tab = 'registrations';
        } elseif ($action === 'update_enquiry_status') {
            $enqId = (int)($_POST['enquiry_id'] ?? 0);
            $st = in_array($_POST['status'] ?? '', ['new', 'contacted', 'confirmed'], true) ? $_POST['status'] : 'new';
            $pdo->prepare("UPDATE reg_group_enquiries SET status = ? WHERE id = ?")->execute([$st, $enqId]);
            $flashSuccess = 'Group enquiry status updated.';
            $tab = 'enquiries';
        }
        rtxCacheInvalidate('reg_public_bundle', 'admin_reg_snapshot', 'index_internships');
    } catch (Throwable $e) {
        $flashError = $e->getMessage();
    }
}

$snapshot = rtxCacheGet('admin_reg_snapshot', 60);
if ($snapshot === null || !isset($snapshot['settings'], $snapshot['topics'])) {
    $pdo = $getPdo();
    $settings = $pdo->query("SELECT setting_key, setting_value FROM reg_settings WHERE setting_key != 'qr_image_data'")->fetchAll(PDO::FETCH_KEY_PAIR);
    $envUrl = trim((string)(getenv('RTX_GAS_WEBAPP_URL') ?: ''));
    $envSecret = trim((string)(getenv('RTX_GAS_SECRET') ?: ''));
    if ($envUrl !== '' && trim((string)($settings['gas_web_app_url'] ?? '')) === '') {
        $settings['gas_web_app_url'] = $envUrl;
    }
    if ($envSecret !== '') {
        $settings['gas_secret'] = $envSecret;
    }
    $topics = $pdo->query("SELECT * FROM reg_topics ORDER BY sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
    $packages = $pdo->query("SELECT * FROM reg_fee_packages ORDER BY mode ASC, sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
    $queueRows = $pdo->query("SELECT id, reg_id, sync_status, retry_count, last_error, created_at FROM reg_temp_queue ORDER BY created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
    $topicSheets = $pdo->query("SELECT * FROM reg_topic_sheets ORDER BY topic_name ASC")->fetchAll(PDO::FETCH_ASSOC);
    $enquiries = $pdo->query("SELECT * FROM reg_group_enquiries ORDER BY created_at DESC LIMIT 100")->fetchAll(PDO::FETCH_ASSOC);
    $snapshot = compact('settings', 'topics', 'packages', 'queueRows', 'topicSheets', 'enquiries');
    rtxCacheSet('admin_reg_snapshot', $snapshot);
} else {
    $settings = $snapshot['settings'];
    $topics = $snapshot['topics'];
    $packages = $snapshot['packages'];
    $queueRows = $snapshot['queueRows'];
    $topicSheets = $snapshot['topicSheets'];
    $enquiries = $snapshot['enquiries'];
}

if (isset($_GET['warm'])) {
    header('Content-Type: application/json; charset=UTF-8');
    echo '{"ok":true}';
    exit;
}

$missingWaTopics = array_filter($topics, fn($t) => trim((string)$t['whatsapp_link']) === '');

// On-demand Google Sheet fetch ONLY when on Registrations tab and requested (saves Render CPU!)
$sheetRows = [];
$sheetLoadError = '';
$sheetLoaded = false;
$fMode = $_GET['mode'] ?? '';
$fTopic = $_GET['topic'] ?? '';
$fBatch = $_GET['batch'] ?? '';
$fStatus = $_GET['status'] ?? '';
$fDates = $_GET['dates'] ?? '';
$fSearch = $_GET['search'] ?? '';

if ($tab === 'registrations' && !empty($settings['gas_web_app_url']) && (isset($_GET['load_sheets']) || isset($_GET['mode']) || isset($_GET['search']))) {
    $pdo = $getPdo();
    $sheetLoaded = true;
    $res = rtxRegCallGas($pdo, [], [
        'action' => 'list',
        'mode' => $fMode,
        'topic' => $fTopic,
        'batch' => $fBatch,
        'status' => $fStatus,
        'dates' => $fDates,
        'search' => $fSearch,
    ], 18);
    if (!empty($res['ok'])) {
        $sheetRows = $res['rows'] ?? [];
        if (!empty($res['masterSheetUrl'])) {
            rtxRegSetSetting($pdo, 'master_sheet_url', (string)$res['masterSheetUrl']);
            $settings['master_sheet_url'] = (string)$res['masterSheetUrl'];
        }
        if (!empty($res['tabs']) && is_array($res['tabs'])) {
            foreach (['onlineGid' => 'online_sheet_gid', 'offlineGid' => 'offline_sheet_gid', 'batch1Gid' => 'batch1_sheet_gid', 'batch2Gid' => 'batch2_sheet_gid'] as $tk => $sk) {
                if (!empty($res['tabs'][$tk])) {
                    rtxRegSetSetting($pdo, $sk, (string)$res['tabs'][$tk]);
                    $settings[$sk] = (string)$res['tabs'][$tk];
                }
            }
        }
    } else {
        $sheetLoadError = $res['error'] ?? 'Could not load Google Sheet rows.';
    }
}

$masterUrl = (string)($settings['master_sheet_url'] ?? '');
$masterXlsx = rtxRegBuildSheetExportUrl($masterUrl);
$onlineXlsx = rtxRegBuildSheetExportUrl($masterUrl, (string)($settings['online_sheet_gid'] ?? ''));
$offlineXlsx = rtxRegBuildSheetExportUrl($masterUrl, (string)($settings['offline_sheet_gid'] ?? ''));
$batch1Xlsx = rtxRegBuildSheetExportUrl($masterUrl, (string)($settings['batch1_sheet_gid'] ?? ''));
$batch2Xlsx = rtxRegBuildSheetExportUrl($masterUrl, (string)($settings['batch2_sheet_gid'] ?? ''));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Online &amp; Offline Internship System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" media="print" onload="this.media='all'">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    </noscript>
    <style>
        :root { color-scheme: light; }
        body { font-family: 'Poppins', sans-serif; background: #f4f8fc; color: #0c1d33; }
        .topbar { background: #ffffff; border-bottom: 1px solid #dbe7f3; box-shadow: 0 2px 10px rgba(12, 29, 51, 0.04); }
        .panel-card { background: #ffffff; border: 1px solid #dbe7f3; border-radius: 14px; padding: 20px; box-shadow: 0 6px 20px rgba(12, 29, 51, 0.04); }
        .nav-pills .nav-link { color: #475569; font-weight: 600; font-size: 0.86rem; border-radius: 10px; border: 1px solid transparent; }
        .nav-pills .nav-link.active { background: #0ea5e9; color: #ffffff; }
        .btn-accent { background: #0ea5e9; border: 1px solid #0ea5e9; color: #ffffff; font-weight: 600; }
        .btn-accent:hover { background: #0284c7; border-color: #0284c7; color: #ffffff; }
        .table th { font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.4px; color: #475569; background: #f8fafc; }
        .table td { font-size: 0.84rem; vertical-align: middle; }
        code.small-code { font-size: 0.78rem; background: #f1f5f9; padding: 2px 6px; border-radius: 6px; color: #0f172a; }
    </style>
</head>
<body>
<nav class="navbar topbar px-3 px-md-4 py-3 mb-4 sticky-top">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <a href="admin.php" class="text-decoration-none fw-bold text-dark fs-5">
                <i class="fas fa-arrow-left text-primary me-2"></i> Internship System Admin
            </a>
        </div>
        <div class="d-flex gap-2">
            <a href="?tab=<?php echo htmlspecialchars($tab); ?>&amp;refresh=1" class="btn btn-outline-secondary btn-sm" title="Refresh fresh data from database">
                <i class="fas fa-sync-alt me-1"></i> Refresh
            </a>
            <a href="admin_summer_prereg.php" class="btn btn-outline-info btn-sm fw-semibold">
                <i class="fas fa-sun me-1"></i> Summer Pre-Reg
            </a>
            <a href="../internship_register.php" target="_blank" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-external-link-alt me-1"></i> Open 3-Page Form
            </a>
            <a href="admin.php" class="btn btn-outline-secondary btn-sm">Dashboard</a>
        </div>
    </div>
</nav>

<div class="container pb-5">
    <?php if ($flashSuccess !== ''): ?>
        <div class="alert alert-success alert-dismissible fade show"><?php echo htmlspecialchars($flashSuccess); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <?php if ($flashError !== ''): ?>
        <div class="alert alert-danger alert-dismissible fade show"><?php echo htmlspecialchars($flashError); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <?php if (trim((string)($settings['gas_web_app_url'] ?? '')) === ''): ?>
        <div class="alert alert-warning d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div><i class="fas fa-exclamation-triangle me-1"></i> <strong>Google Apps Script Web App URL not set yet.</strong> Registrations will queue safely in MySQL until connected.</div>
            <a href="?tab=settings" onclick="switchAdminTab('settings');return false;" class="btn btn-sm btn-warning fw-bold">Configure Google Drive Sync</a>
        </div>
    <?php endif; ?>

    <?php if (!empty($missingWaTopics)): ?>
        <div class="alert alert-info py-2 small">
            <i class="fab fa-whatsapp text-success me-1"></i> <strong>WhatsApp Group Link Needed:</strong>
            <?php echo htmlspecialchars(implode(', ', array_map(fn($t) => $t['topic_name'], $missingWaTopics))); ?> — add group link below whenever ready.
        </div>
    <?php endif; ?>

    <!-- Tab Navigation (instant 0ms switching) -->
    <ul class="nav nav-pills gap-2 mb-4 bg-white p-2 rounded-3 border">
        <li class="nav-item">
            <a id="nav-tab-topics" class="nav-link <?php echo $tab === 'topics' ? 'active' : ''; ?>" href="?tab=topics" onclick="switchAdminTab('topics');return false;">
                <i class="fas fa-calendar-check me-1"></i> Topics, Batches &amp; WhatsApp (<?php echo count($topics); ?>)
            </a>
        </li>
        <li class="nav-item">
            <a id="nav-tab-registrations" class="nav-link <?php echo $tab === 'registrations' ? 'active' : ''; ?>" href="?tab=registrations" onclick="switchAdminTab('registrations');return false;">
                <i class="fas fa-file-excel me-1"></i> Registrations &amp; Excel Exports
                <?php if (count($queueRows) > 0): ?><span class="badge bg-danger ms-1"><?php echo count($queueRows); ?> Queued</span><?php endif; ?>
            </a>
        </li>
        <li class="nav-item">
            <a id="nav-tab-enquiries" class="nav-link <?php echo $tab === 'enquiries' ? 'active' : ''; ?>" href="?tab=enquiries" onclick="switchAdminTab('enquiries');return false;">
                <i class="fas fa-users me-1"></i> 8+ / 10+ Group Enquiries (<?php echo count($enquiries); ?>)
            </a>
        </li>
        <li class="nav-item">
            <a id="nav-tab-settings" class="nav-link <?php echo $tab === 'settings' ? 'active' : ''; ?>" href="?tab=settings" onclick="switchAdminTab('settings');return false;">
                <i class="fas fa-cog me-1"></i> Fees, QR &amp; Google Drive Setup
            </a>
        </li>
    </ul>

    <div id="pane-topics" class="admin-tab-pane <?php echo $tab === 'topics' ? '' : 'd-none'; ?>">
        <!-- ==================== TAB 1: TOPICS & BATCHES ==================== -->
        <div class="panel-card mb-4">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h5 class="fw-bold mb-0">Online &amp; Offline Topic Schedules</h5>
                    <small class="text-secondary">Manage Online dates/seats, Offline Batch 1 &amp; Batch 2 seats, Open/Closed state, and shared WhatsApp links.</small>
                </div>
                <button class="btn btn-accent btn-sm" onclick="openTopicModal()"><i class="fas fa-plus me-1"></i> Add Topic</button>
            </div>
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead>
                    <tr>
                        <th>Topic Name</th>
                        <th>Online Track</th>
                        <th>Offline (<?php echo htmlspecialchars($settings['offline_location'] ?? 'Ernakulam'); ?>)</th>
                        <th>WhatsApp Group</th>
                        <th style="width:130px;">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($topics as $t): ?>
                        <tr>
                            <td>
                                <div class="fw-bold"><?php echo htmlspecialchars($t['topic_name']); ?></div>
                                <small class="text-muted">Order: <?php echo (int)$t['sort_order']; ?></small>
                            </td>
                            <td>
                                <?php if ((int)$t['online_enabled'] === 1): ?>
                                    <div><span class="badge bg-<?php echo $t['online_status'] === 'open' ? 'success' : 'danger'; ?>"><?php echo strtoupper($t['online_status']); ?></span>
                                    <strong><?php echo (int)$t['online_seats']; ?> seats</strong></div>
                                    <small class="text-secondary"><?php echo htmlspecialchars($t['online_dates']); ?></small>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Not Scheduled</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ((int)$t['offline_enabled'] === 1): ?>
                                    <div class="small mb-1"><i class="far fa-calendar-alt me-1"></i> <?php echo htmlspecialchars($t['offline_dates']); ?></div>
                                    <div class="d-flex gap-1 flex-wrap">
                                        <span class="badge bg-<?php echo $t['offline_batch1_status'] === 'open' ? 'primary' : 'danger'; ?>">
                                            B1: <?php echo (int)$t['offline_batch1_seats']; ?> (<?php echo $t['offline_batch1_status']; ?>)
                                        </span>
                                        <span class="badge bg-<?php echo $t['offline_batch2_status'] === 'open' ? 'info text-dark' : 'danger'; ?>">
                                            B2: <?php echo (int)$t['offline_batch2_seats']; ?> (<?php echo $t['offline_batch2_status']; ?>)
                                        </span>
                                    </div>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Online Only</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (trim((string)$t['whatsapp_link']) !== ''): ?>
                                    <a href="<?php echo htmlspecialchars($t['whatsapp_link']); ?>" target="_blank" class="btn btn-outline-success btn-sm py-0 px-2">
                                        <i class="fab fa-whatsapp me-1"></i> Link Set
                                    </a>
                                <?php else: ?>
                                    <span class="badge bg-warning text-dark">Link Missing</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-primary" onclick='openTopicModal(<?php echo json_encode($t, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'>
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form method="POST" onsubmit="return confirm('Delete this topic?');">
                                        <input type="hidden" name="action" value="delete_topic">
                                        <input type="hidden" name="topic_id" value="<?php echo (int)$t['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
    <div id="pane-registrations" class="admin-tab-pane <?php echo $tab === 'registrations' ? '' : 'd-none'; ?>">
        <!-- ==================== TAB 2: REGISTRATIONS, QUEUE & EXCEL EXPORTS ==================== -->
        <div class="row g-4 mb-4">
            <div class="col-lg-6">
                <div class="panel-card h-100">
                    <h6 class="fw-bold mb-2"><i class="fas fa-database text-primary me-1"></i> Low-Storage Temporary Queue</h6>
                    <p class="small text-secondary mb-3">
                        Student records &amp; screenshots are stored permanently in Google Drive/Sheets and auto-deleted from MySQL once verified.
                    </p>
                    <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded border mb-3">
                        <div>
                            <div class="small text-secondary">Pending / Failed in MySQL</div>
                            <div class="fs-4 fw-bold <?php echo count($queueRows) > 0 ? 'text-danger' : 'text-success'; ?>"><?php echo count($queueRows); ?> record(s)</div>
                        </div>
                        <form method="POST">
                            <input type="hidden" name="action" value="retry_queue">
                            <button type="submit" class="btn btn-accent btn-sm"><i class="fas fa-sync-alt me-1"></i> Retry Sync All</button>
                        </form>
                    </div>
                    <?php if (!empty($queueRows)): ?>
                        <div class="table-responsive" style="max-height:170px;overflow:auto;">
                            <table class="table table-sm mb-0">
                                <thead><tr><th>Reg ID</th><th>Status</th><th>Retries</th><th>Error</th></tr></thead>
                                <tbody>
                                <?php foreach ($queueRows as $q): ?>
                                    <tr>
                                        <td><code class="small-code"><?php echo htmlspecialchars($q['reg_id']); ?></code></td>
                                        <td><span class="badge bg-warning text-dark"><?php echo htmlspecialchars($q['sync_status']); ?></span></td>
                                        <td><?php echo (int)$q['retry_count']; ?></td>
                                        <td class="small text-danger"><?php echo htmlspecialchars((string)$q['last_error']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="panel-card h-100">
                    <h6 class="fw-bold mb-2"><i class="fas fa-file-excel text-success me-1"></i> Excel (.xlsx) &amp; Google Sheet Downloads</h6>
                    <p class="small text-secondary mb-2">Exports directly from Google Sheets without taxing Render CPU/RAM:</p>
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        <?php if ($masterXlsx): ?>
                            <a href="<?php echo htmlspecialchars($masterXlsx); ?>" class="btn btn-success btn-sm"><i class="fas fa-download me-1"></i> All Registrations Workbook (.xlsx)</a>
                            <a href="<?php echo htmlspecialchars($masterUrl); ?>" target="_blank" class="btn btn-outline-success btn-sm"><i class="fas fa-table me-1"></i> Open Master Sheet</a>
                        <?php else: ?>
                            <span class="small text-muted">Sync or Test Connection in Settings first to enable Master Workbook download buttons.</span>
                        <?php endif; ?>
                        <?php if ($onlineXlsx): ?><a href="<?php echo htmlspecialchars($onlineXlsx); ?>" class="btn btn-outline-primary btn-sm">Online Only (.xlsx)</a><?php endif; ?>
                        <?php if ($offlineXlsx): ?><a href="<?php echo htmlspecialchars($offlineXlsx); ?>" class="btn btn-outline-primary btn-sm">Offline Only (.xlsx)</a><?php endif; ?>
                        <?php if ($batch1Xlsx): ?><a href="<?php echo htmlspecialchars($batch1Xlsx); ?>" class="btn btn-outline-secondary btn-sm">Batch 1 (.xlsx)</a><?php endif; ?>
                        <?php if ($batch2Xlsx): ?><a href="<?php echo htmlspecialchars($batch2Xlsx); ?>" class="btn btn-outline-secondary btn-sm">Batch 2 (.xlsx)</a><?php endif; ?>
                    </div>
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <label class="form-label small fw-semibold mb-0">
                            All Google Drive Topic Excel Files (Month &amp; Topic — <?php echo count($topicSheets); ?>)
                        </label>
                        <div class="d-flex gap-1 flex-wrap">
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="action" value="init_all_topic_sheets">
                                <button type="submit" class="btn btn-outline-primary btn-sm py-0 px-2" title="Pre-create Month & Topic spreadsheets in Drive for all topics">
                                    <i class="fas fa-folder-plus me-1"></i> Create All Topic Excels
                                </button>
                            </form>
                            <form method="POST" class="d-inline">
                                <input type="hidden" name="action" value="sync_drive_sheets">
                                <button type="submit" class="btn btn-outline-secondary btn-sm py-0 px-2" title="Fetch all created spreadsheets from Google Drive">
                                    <i class="fas fa-sync-alt me-1"></i> Load From Drive
                                </button>
                            </form>
                        </div>
                    </div>
                    <div class="d-flex flex-column gap-2" style="max-height:220px;overflow-y:auto;">
                        <?php if (empty($topicSheets)): ?>
                            <span class="small text-secondary">Click <strong>Create All Topic Excels</strong> or <strong>Load From Drive</strong> above to view &amp; open every Month + Topic Excel in your Google Drive.</span>
                        <?php else: ?>
                            <?php foreach ($topicSheets as $ts):
                                $txUrl = rtxRegBuildSheetExportUrl($ts['sheet_url']);
                            ?>
                                <div class="d-flex justify-content-between align-items-center gap-2 bg-light border rounded px-2 py-1">
                                    <div class="small fw-semibold text-dark text-truncate" title="<?php echo htmlspecialchars($ts['topic_name']); ?>">
                                        <i class="fas fa-file-excel text-success me-1"></i> <?php echo htmlspecialchars($ts['topic_name']); ?>
                                        <?php if ((int)$ts['reg_count'] > 0): ?>
                                            <span class="badge bg-primary-subtle text-primary ms-1"><?php echo (int)$ts['reg_count']; ?> students</span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="d-flex gap-1 flex-shrink-0">
                                        <a href="<?php echo htmlspecialchars($ts['sheet_url']); ?>" target="_blank" class="btn btn-outline-success btn-sm py-0 px-2" title="Open in Google Sheets">
                                            <i class="fas fa-external-link-alt"></i> Open
                                        </a>
                                        <?php if ($txUrl): ?>
                                            <a href="<?php echo htmlspecialchars($txUrl); ?>" class="btn btn-success btn-sm py-0 px-2" title="Download Excel (.xlsx)">
                                                <i class="fas fa-download"></i> .xlsx
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- On-Demand Live Sheet Viewer -->
        <div class="panel-card">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h5 class="fw-bold mb-0">Live Registration Viewer (On-Demand Google Sheets Lookup)</h5>
                    <small class="text-secondary">Data loads only when you click Search / Load Sheet Data to keep Render hosting fast.</small>
                </div>
            </div>
            <form method="GET" class="row g-2 align-items-end mb-3">
                <input type="hidden" name="tab" value="registrations">
                <input type="hidden" name="load_sheets" value="1">
                <div class="col-md-2">
                    <label class="form-label small mb-1">Mode</label>
                    <select name="mode" class="form-select form-select-sm">
                        <option value="">All</option>
                        <option value="Online" <?php echo $fMode === 'Online' ? 'selected' : ''; ?>>Online</option>
                        <option value="Offline" <?php echo $fMode === 'Offline' ? 'selected' : ''; ?>>Offline</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small mb-1">Topic</label>
                    <select name="topic" class="form-select form-select-sm">
                        <option value="">All Topics</option>
                        <?php foreach ($topics as $t): ?>
                            <option value="<?php echo htmlspecialchars($t['topic_name']); ?>" <?php echo $fTopic === $t['topic_name'] ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($t['topic_name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small mb-1">Batch</label>
                    <select name="batch" class="form-select form-select-sm">
                        <option value="">All</option>
                        <option value="Batch 1" <?php echo $fBatch === 'Batch 1' ? 'selected' : ''; ?>>Batch 1</option>
                        <option value="Batch 2" <?php echo $fBatch === 'Batch 2' ? 'selected' : ''; ?>>Batch 2</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small mb-1">Search Name / Phone / Reg ID</label>
                    <input type="text" name="search" value="<?php echo htmlspecialchars($fSearch); ?>" class="form-control form-control-sm" placeholder="Search...">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-accent btn-sm w-100"><i class="fas fa-search me-1"></i> Load Sheet</button>
                </div>
            </form>

            <?php if ($sheetLoadError !== ''): ?>
                <div class="alert alert-danger small"><?php echo htmlspecialchars($sheetLoadError); ?></div>
            <?php elseif (!$sheetLoaded): ?>
                <div class="text-center py-4 text-secondary small">Click <strong>Load Sheet</strong> above whenever you want to inspect or verify student registrations.</div>
            <?php elseif (empty($sheetRows)): ?>
                <div class="text-center py-4 text-secondary small">No matching registrations found in Google Sheets.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead>
                        <tr>
                            <th>Reg ID &amp; Date</th>
                            <th>Student</th>
                            <th>Mode / Topic / Batch</th>
                            <th>Payment &amp; Screenshot</th>
                            <th>Status</th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($sheetRows as $r): ?>
                            <tr>
                                <td>
                                    <code class="small-code"><?php echo htmlspecialchars($r['reg_id']); ?></code>
                                    <div class="small text-muted"><?php echo htmlspecialchars($r['timestamp']); ?></div>
                                </td>
                                <td>
                                    <div class="fw-bold"><?php echo htmlspecialchars($r['student_name']); ?></div>
                                    <div class="small text-secondary"><?php echo htmlspecialchars($r['college_name']); ?></div>
                                    <div class="small"><?php echo htmlspecialchars($r['whatsapp_number']); ?> | <?php echo htmlspecialchars($r['email']); ?></div>
                                </td>
                                <td>
                                    <span class="badge bg-primary"><?php echo htmlspecialchars($r['mode']); ?></span>
                                    <div class="fw-semibold small mt-1"><?php echo htmlspecialchars($r['topic_name']); ?></div>
                                    <div class="small text-secondary"><?php echo htmlspecialchars($r['selected_dates']); ?> | <?php echo htmlspecialchars($r['offline_batch']); ?> | Team: <?php echo htmlspecialchars($r['team_size']); ?></div>
                                    <?php if (!empty($r['team_name']) && $r['team_name'] !== 'Individual'): ?>
                                        <div class="small text-primary mt-1"><strong>Team:</strong> <?php echo htmlspecialchars($r['team_name']); ?> <?php if (!empty($r['team_role'])): ?><span class="text-secondary">(<?php echo htmlspecialchars($r['team_role']); ?>)</span><?php endif; ?></div>
                                    <?php endif; ?>
                                    <?php if (!empty($r['team_members_details']) && (int)$r['team_size'] >= 2): ?>
                                        <div class="small text-muted mt-1"><strong>Members:</strong> <?php echo htmlspecialchars($r['team_members_details']); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="fw-bold">₹<?php echo htmlspecialchars($r['total_payable']); ?></div>
                                    <div class="small">TX: <code class="small-code"><?php echo htmlspecialchars($r['transaction_id']); ?></code></div>
                                    <?php if (!empty($r['screenshot_url'])): ?>
                                        <a href="<?php echo htmlspecialchars($r['screenshot_url']); ?>" target="_blank" class="btn btn-outline-info btn-sm py-0 px-2 mt-1">
                                            <i class="fas fa-image me-1"></i> View Screenshot
                                        </a>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="mb-1"><span class="badge bg-<?php echo $r['status'] === 'Verified' ? 'success' : ($r['status'] === 'Rejected' ? 'danger' : 'warning text-dark'); ?>"><?php echo htmlspecialchars($r['status']); ?></span></div>
                                    <form method="POST" class="d-flex gap-1">
                                        <input type="hidden" name="action" value="update_reg_status">
                                        <input type="hidden" name="reg_id" value="<?php echo htmlspecialchars($r['reg_id']); ?>">
                                        <input type="hidden" name="topic_name" value="<?php echo htmlspecialchars($r['topic_name']); ?>">
                                        <button type="submit" name="new_status" value="Verified" class="btn btn-outline-success btn-sm py-0 px-2">Verify</button>
                                        <button type="submit" name="new_status" value="Rejected" class="btn btn-outline-danger btn-sm py-0 px-2">Reject</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    </div>
    <div id="pane-enquiries" class="admin-tab-pane <?php echo $tab === 'enquiries' ? '' : 'd-none'; ?>">
        <!-- ==================== TAB 3: GROUP ENQUIRIES ==================== -->
        <div class="panel-card">
            <h5 class="fw-bold mb-1">8+ &amp; 10+ Special Offline Group Enquiries</h5>
            <p class="small text-secondary mb-3">Teams requesting 2-Day / 3-Day offline batches or 10+ custom dates at <?php echo htmlspecialchars($settings['offline_location'] ?? 'Ernakulam'); ?>.</p>
            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead><tr><th>ID</th><th>Lead Student &amp; College</th><th>Team</th><th>Preferred Topic &amp; Dates</th><th>Status</th></tr></thead>
                    <tbody>
                    <?php if (empty($enquiries)): ?>
                        <tr><td colspan="5" class="text-center text-secondary py-4">No group enquiries yet.</td></tr>
                    <?php else: foreach ($enquiries as $eq): ?>
                        <tr>
                            <td><code class="small-code"><?php echo htmlspecialchars($eq['reg_id']); ?></code><div class="small text-muted"><?php echo htmlspecialchars($eq['created_at']); ?></div></td>
                            <td>
                                <strong><?php echo htmlspecialchars($eq['student_name']); ?></strong>
                                <div class="small text-secondary"><?php echo htmlspecialchars($eq['college_name']); ?></div>
                                <div class="small"><?php echo htmlspecialchars($eq['whatsapp_number']); ?> | <?php echo htmlspecialchars($eq['email']); ?></div>
                            </td>
                            <td><span class="badge bg-warning text-dark fs-6"><?php echo (int)$eq['team_size']; ?> Members</span></td>
                            <td>
                                <div class="fw-semibold"><?php echo htmlspecialchars($eq['preferred_topic']); ?></div>
                                <div class="small text-secondary"><?php echo htmlspecialchars($eq['preferred_dates']); ?> &bull; <?php echo htmlspecialchars($eq['batch_type']); ?></div>
                                <?php if (!empty($eq['notes'])): ?>
                                    <div class="small text-muted mt-1"><?php echo nl2br(htmlspecialchars($eq['notes'])); ?></div>
                                <?php endif; ?>
                            </td>
                            <td>
                                <form method="POST" class="d-flex gap-1">
                                    <input type="hidden" name="action" value="update_enquiry_status">
                                    <input type="hidden" name="enquiry_id" value="<?php echo (int)$eq['id']; ?>">
                                    <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                                        <option value="new" <?php echo $eq['status'] === 'new' ? 'selected' : ''; ?>>New</option>
                                        <option value="contacted" <?php echo $eq['status'] === 'contacted' ? 'selected' : ''; ?>>Contacted</option>
                                        <option value="confirmed" <?php echo $eq['status'] === 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                                    </select>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
    <div id="pane-settings" class="admin-tab-pane <?php echo $tab === 'settings' ? '' : 'd-none'; ?>">
        <!-- ==================== TAB 4: FEES, QR & GOOGLE DRIVE SETUP ==================== -->
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="panel-card mb-4">
                    <h5 class="fw-bold mb-3">General Settings, QR Code &amp; Google Drive Sync</h5>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="save_settings">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Google Apps Script Web App URL (1 URL for all 110+ Topics)</label>
                                <input type="url" name="gas_web_app_url" value="<?php echo htmlspecialchars((string)($settings['gas_web_app_url'] ?? '')); ?>" class="form-control" placeholder="https://script.google.com/macros/s/.../exec">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">GAS Secret Token (Paste into Code.gs)</label>
                                <input type="text" name="gas_secret" value="<?php echo htmlspecialchars((string)($settings['gas_secret'] ?? '')); ?>" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Offline Location</label>
                                <input type="text" name="offline_location" value="<?php echo htmlspecialchars((string)($settings['offline_location'] ?? 'Ernakulam')); ?>" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Online Schedule Range</label>
                                <input type="text" name="online_schedule_range" value="<?php echo htmlspecialchars((string)($settings['online_schedule_range'] ?? '')); ?>" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Offline Schedule Range</label>
                                <input type="text" name="offline_schedule_range" value="<?php echo htmlspecialchars((string)($settings['offline_schedule_range'] ?? '')); ?>" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">UPI ID</label>
                                <input type="text" name="upi_id" value="<?php echo htmlspecialchars((string)($settings['upi_id'] ?? '')); ?>" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">QR Merchant Name</label>
                                <input type="text" name="qr_merchant_name" value="<?php echo htmlspecialchars((string)($settings['qr_merchant_name'] ?? '')); ?>" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Support WhatsApp</label>
                                <input type="text" name="support_whatsapp" value="<?php echo htmlspecialchars((string)($settings['support_whatsapp'] ?? '')); ?>" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Instagram Story Discount (₹)</label>
                                <input type="number" name="insta_discount_amount" value="<?php echo htmlspecialchars((string)($settings['insta_discount_amount'] ?? '40')); ?>" class="form-control">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Upload Payment QR Image (Optional — stored safely in MySQL)</label>
                                <input type="file" name="qr_image" accept="image/*" class="form-control">
                            </div>
                            <div class="col-12 d-flex gap-2">
                                <button type="submit" class="btn btn-accent">Save Settings</button>
                            </div>
                        </div>
                    </form>
                    <form method="POST" class="mt-2">
                        <input type="hidden" name="action" value="test_gas">
                        <button type="submit" class="btn btn-outline-success btn-sm"><i class="fas fa-plug me-1"></i> Test Google Drive &amp; Sheet Connection</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="panel-card mb-4">
                    <h5 class="fw-bold mb-3">Fee Packages (Editable)</h5>
                    <?php foreach ($packages as $p): ?>
                        <div class="d-flex justify-content-between align-items-center border rounded p-2 mb-2 bg-light">
                            <div>
                                <span class="badge bg-<?php echo $p['mode'] === 'online' ? 'primary' : 'success'; ?>"><?php echo strtoupper($p['mode']); ?></span>
                                <span class="fw-semibold small ms-1"><?php echo htmlspecialchars($p['label']); ?></span>
                                <div class="small text-secondary">₹<?php echo (int)$p['amount']; ?> &bull; Min Team: <?php echo (int)$p['min_team_size']; ?></div>
                            </div>
                            <form method="POST" onsubmit="return confirm('Delete package?');">
                                <input type="hidden" name="action" value="delete_package">
                                <input type="hidden" name="package_id" value="<?php echo (int)$p['id']; ?>">
                                <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">&times;</button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                    <hr>
                    <form method="POST" class="row g-2">
                        <input type="hidden" name="action" value="save_package">
                        <div class="col-6">
                            <select name="mode" class="form-select form-select-sm"><option value="online">Online</option><option value="offline">Offline</option></select>
                        </div>
                        <div class="col-6">
                            <input type="number" name="amount" class="form-control form-control-sm" placeholder="Fee (₹)" required>
                        </div>
                        <div class="col-8">
                            <input type="text" name="label" class="form-control form-control-sm" placeholder="Package Label" required>
                        </div>
                        <div class="col-4">
                            <input type="number" name="min_team_size" value="1" class="form-control form-control-sm" title="Min team size">
                        </div>
                        <div class="col-12">
                            <input type="hidden" name="is_active" value="1">
                            <button type="submit" class="btn btn-outline-primary btn-sm w-100"><i class="fas fa-plus me-1"></i> Add Fee Package</button>
                        </div>
                    </form>
                </div>

                <div class="panel-card">
                    <h6 class="fw-bold mb-2"><i class="fas fa-code text-primary me-1"></i> Google Apps Script Setup (3 Minutes)</h6>
                    <ol class="small text-secondary ps-3 mb-3">
                        <li>Click <strong>Copy Ready Code.gs</strong> below (your Secret Token is already inserted!).</li>
                        <li>Open <a href="https://script.google.com" target="_blank">script.google.com</a> &rarr; <strong>New Project</strong> &rarr; delete everything inside <code class="small-code">Code.gs</code> and paste.</li>
                        <li>Click <strong>Save</strong>, then <strong>Deploy &rarr; New deployment &rarr; Web app</strong> (Execute as: <em>Me</em>, Who has access: <em>Anyone</em>).</li>
                        <li>Authorize permissions, paste the generated <code class="small-code">/exec</code> URL into the form on the left, click <strong>Save Settings</strong>, and click <strong>Test Connection</strong>.</li>
                    </ol>
                    <?php
                    $rawGasCode = @file_get_contents(__DIR__ . '/../google_apps_script/Code.gs') ?: '';
                    $activeSecret = (string)($settings['gas_secret'] ?? '');
                    if ($rawGasCode !== '' && $activeSecret !== '') {
                        $rawGasCode = str_replace('PASTE_YOUR_ADMIN_SECRET_HERE', $activeSecret, $rawGasCode);
                    }
                    ?>
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <button type="button" class="btn btn-accent btn-sm" onclick="copyGasCode()">
                            <i class="fas fa-copy me-1"></i> Copy Ready Code.gs (With Your Secret)
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="document.getElementById('gasCodePreviewWrap').classList.toggle('d-none')">
                            <i class="fas fa-eye me-1"></i> View / Select Code.gs
                        </button>
                    </div>
                    <div id="gasCodePreviewWrap" class="d-none mt-2">
                        <textarea id="gasCodeBox" class="form-control font-monospace" rows="10" readonly style="font-size:0.74rem;"><?php echo htmlspecialchars($rawGasCode); ?></textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Lightweight Admin Loading Feedback Overlay for DB/Google actions -->
<div id="rtxAdminActionLoader" style="position:fixed;inset:0;z-index:9999;background:rgba(255,255,255,0.86);backdrop-filter:blur(3px);display:none;flex-direction:column;align-items:center;justify-content:center;">
    <div class="spinner-border text-primary mb-2" style="width:2.6rem;height:2.6rem;" role="status"></div>
    <div class="fw-bold text-dark">Processing Request...</div>
</div>

<!-- Add / Edit Topic Modal -->
<div class="modal fade" id="topicModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST">
                <input type="hidden" name="action" value="save_topic">
                <input type="hidden" name="topic_id" id="m_topic_id" value="0">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="topicModalTitle">Add / Edit Topic</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body row g-3">
                    <div class="col-md-8">
                        <label class="form-label small fw-semibold">Topic Name *</label>
                        <input type="text" name="topic_name" id="m_topic_name" class="form-control" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Sort Order</label>
                        <input type="number" name="sort_order" id="m_sort_order" value="50" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Shared WhatsApp Group Link (Online &amp; Offline)</label>
                        <input type="url" name="whatsapp_link" id="m_whatsapp_link" class="form-control" placeholder="https://chat.whatsapp.com/...">
                    </div>
                    <div class="col-md-6 border rounded p-3 bg-light">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="online_enabled" id="m_online_enabled" checked>
                            <label class="form-check-label fw-bold small" for="m_online_enabled">Enable Online Mode</label>
                        </div>
                        <label class="form-label small">Online Dates</label>
                        <input type="text" name="online_dates" id="m_online_dates" class="form-control form-control-sm mb-2" placeholder="e.g., Dec 20–24">
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label small">Seats</label>
                                <input type="number" name="online_seats" id="m_online_seats" value="30" class="form-control form-control-sm">
                            </div>
                            <div class="col-6">
                                <label class="form-label small">Status</label>
                                <select name="online_status" id="m_online_status" class="form-select form-select-sm"><option value="open">Open</option><option value="closed">Closed</option></select>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 border rounded p-3 bg-light">
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" name="offline_enabled" id="m_offline_enabled">
                            <label class="form-check-label fw-bold small" for="m_offline_enabled">Enable Offline Mode</label>
                        </div>
                        <label class="form-label small">Offline Dates</label>
                        <input type="text" name="offline_dates" id="m_offline_dates" class="form-control form-control-sm mb-2" placeholder="e.g., Dec 20–24">
                        <div class="row g-2">
                            <div class="col-6">
                                <label class="form-label small">Batch 1 Seats</label>
                                <input type="number" name="offline_batch1_seats" id="m_b1_seats" value="15" class="form-control form-control-sm">
                            </div>
                            <div class="col-6">
                                <label class="form-label small">Batch 1 Status</label>
                                <select name="offline_batch1_status" id="m_b1_status" class="form-select form-select-sm"><option value="open">Open</option><option value="closed">Closed</option></select>
                            </div>
                            <div class="col-6">
                                <label class="form-label small">Batch 2 Seats</label>
                                <input type="number" name="offline_batch2_seats" id="m_b2_seats" value="15" class="form-control form-control-sm">
                            </div>
                            <div class="col-6">
                                <label class="form-label small">Batch 2 Status</label>
                                <select name="offline_batch2_status" id="m_b2_status" class="form-select form-select-sm"><option value="open">Open</option><option value="closed">Closed</option></select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-accent btn-sm">Save Topic</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
<script>
let topicModal = null;
function switchAdminTab(tabName) {
    ['topics', 'registrations', 'enquiries', 'settings'].forEach(t => {
        const pane = document.getElementById('pane-' + t);
        const nav = document.getElementById('nav-tab-' + t);
        if (pane) pane.classList.toggle('d-none', t !== tabName);
        if (nav) nav.classList.toggle('active', t === tabName);
    });
    if (window.history && window.history.replaceState) {
        const u = new URL(window.location.href);
        u.searchParams.set('tab', tabName);
        window.history.replaceState({}, '', u.toString());
    }
}
document.addEventListener('submit', function (e) {
    const loader = document.getElementById('rtxAdminActionLoader');
    if (loader && !e.target.closest('#topicModal')) {
        loader.style.display = 'flex';
    }
});
function openTopicModal(t) {
    if (!topicModal && window.bootstrap) {
        topicModal = new bootstrap.Modal(document.getElementById('topicModal'));
    }
    document.getElementById('topicModalTitle').textContent = t ? 'Edit Topic: ' + t.topic_name : 'Add New Topic';
    document.getElementById('m_topic_id').value = t ? t.id : 0;
    document.getElementById('m_topic_name').value = t ? t.topic_name : '';
    document.getElementById('m_sort_order').value = t ? t.sort_order : 50;
    document.getElementById('m_whatsapp_link').value = t ? (t.whatsapp_link || '') : '';
    document.getElementById('m_online_enabled').checked = t ? Number(t.online_enabled) === 1 : true;
    document.getElementById('m_online_dates').value = t ? (t.online_dates || '') : '';
    document.getElementById('m_online_seats').value = t ? t.online_seats : 30;
    document.getElementById('m_online_status').value = t ? t.online_status : 'open';
    document.getElementById('m_offline_enabled').checked = t ? Number(t.offline_enabled) === 1 : false;
    document.getElementById('m_offline_dates').value = t ? (t.offline_dates || '') : '';
    document.getElementById('m_b1_seats').value = t ? t.offline_batch1_seats : 15;
    document.getElementById('m_b1_status').value = t ? t.offline_batch1_status : 'open';
    document.getElementById('m_b2_seats').value = t ? t.offline_batch2_seats : 15;
    document.getElementById('m_b2_status').value = t ? t.offline_batch2_status : 'open';
    topicModal.show();
}
function copyGasCode() {
    const box = document.getElementById('gasCodeBox');
    if (!box || !box.value) {
        alert('Code.gs content could not be loaded.');
        return;
    }
    navigator.clipboard.writeText(box.value).then(() => {
        alert('Ready-to-paste Code.gs copied! Open script.google.com, replace all text in Code.gs, save & deploy.');
    }).catch(() => {
        document.getElementById('gasCodePreviewWrap').classList.remove('d-none');
        box.focus();
        box.select();
        alert('Selected Code.gs text below — press Ctrl+C to copy.');
    });
}
</script>
</body>
</html>
