<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}
session_write_close();

require_once __DIR__ . '/../includes/tut_system.php';
$pdo = include __DIR__ . '/../db.php';
rtxTutEnsureSchema($pdo);

$activeTab = trim((string)($_GET['tab'] ?? ($_POST['tab'] ?? 'topics')));
$allowedTabs = ['topics', 'sheets', 'enquiries', 'settings'];
if (!in_array($activeTab, $allowedTabs, true)) {
    $activeTab = 'topics';
}

$flashSuccess = '';
$flashError = '';

function rtxTutAdminClearCaches(?PDO $pdo = null): void
{
    rtxCacheInvalidate('tut_public_bundle', 'admin_tut_snapshot', 'all_tuitions', 'tut_settings_map');
    if ($pdo !== null) {
        try {
            rtxTutGetPublicData($pdo, true);
        } catch (Throwable $e) {}
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = trim((string)($_POST['action'] ?? ''));

    try {
        if ($action === 'save_topic') {
            $id = (int)($_POST['id'] ?? 0);
            $topicName = trim((string)($_POST['topic_name'] ?? ''));
            $programGroup = trim((string)($_POST['program_group'] ?? ''));
            $details = trim((string)($_POST['details'] ?? ''));
            $allowTuitionOnly = !empty($_POST['allow_tuition_only']) ? 1 : 0;
            $tuitionOnlyFee = $allowTuitionOnly ? max(0, (int)($_POST['tuition_only_fee'] ?? 0)) : 0;
            $allowInternship = !empty($_POST['allow_internship']) ? 1 : 0;
            $tuitionInternFee = $allowInternship ? max(0, (int)($_POST['tuition_internship_fee'] ?? 0)) : 0;
            $whatsappLink = $allowTuitionOnly ? trim((string)($_POST['whatsapp_link'] ?? '')) : '';
            $whatsappLinkIntern = $allowInternship ? trim((string)($_POST['whatsapp_link_internship'] ?? '')) : '';
            $posterB64 = trim((string)($_POST['poster_data_base64'] ?? ''));
            $clearPoster = !empty($_POST['clear_poster']);
            $onlineEnabled = !empty($_POST['online_enabled']) ? 1 : 0;
            $onlineDates = trim((string)($_POST['online_dates'] ?? ''));
            $onlineSeats = max(0, (int)($_POST['online_seats'] ?? 0));
            $onlineStatus = ($_POST['online_status'] ?? 'open') === 'closed' ? 'closed' : 'open';
            $offlineEnabled = !empty($_POST['offline_enabled']) ? 1 : 0;
            $offlineDates = trim((string)($_POST['offline_dates'] ?? ''));
            $b1Seats = max(0, (int)($_POST['offline_batch1_seats'] ?? 0));
            $b1Status = ($_POST['offline_batch1_status'] ?? 'open') === 'closed' ? 'closed' : 'open';
            $b2Seats = max(0, (int)($_POST['offline_batch2_seats'] ?? 0));
            $b2Status = ($_POST['offline_batch2_status'] ?? 'open') === 'closed' ? 'closed' : 'open';
            $sortOrder = (int)($_POST['sort_order'] ?? 100);

            if ($topicName === '') {
                throw new RuntimeException('Tuition subject / topic name is required.');
            }
            if (!$allowTuitionOnly && !$allowInternship) {
                throw new RuntimeException('Please tick at least one option: Tuition Only or With Internship Certificate.');
            }
            if ($posterB64 !== '' && strpos($posterB64, 'data:image/') !== 0) {
                $posterB64 = '';
            }
            if (strlen($posterB64) > 650000) {
                throw new RuntimeException('Tuition poster image is too large. Please upload a smaller image.');
            }

            if ($id > 0) {
                $posterSqlPart = '';
                $params = [
                    $topicName, $programGroup, $details,
                    $allowTuitionOnly, $tuitionOnlyFee, $allowInternship, $tuitionInternFee,
                    $whatsappLink, $whatsappLinkIntern,
                    $onlineEnabled, $onlineDates, $onlineSeats, $onlineStatus,
                    $offlineEnabled, $offlineDates,
                    $b1Seats, $b1Status, $b2Seats, $b2Status,
                    $sortOrder
                ];
                if ($clearPoster) {
                    $posterSqlPart = ', poster_data = NULL';
                } elseif ($posterB64 !== '') {
                    $posterSqlPart = ', poster_data = ?';
                    $params[] = $posterB64;
                }
                $params[] = $id;
                $stmt = $pdo->prepare("
                    UPDATE tut_topics SET
                        topic_name = ?, program_group = ?, details = ?,
                        allow_tuition_only = ?, tuition_only_fee = ?, allow_internship = ?, tuition_internship_fee = ?,
                        whatsapp_link = ?, whatsapp_link_internship = ?,
                        online_enabled = ?, online_dates = ?, online_seats = ?, online_status = ?,
                        offline_enabled = ?, offline_dates = ?,
                        offline_batch1_seats = ?, offline_batch1_status = ?,
                        offline_batch2_seats = ?, offline_batch2_status = ?,
                        sort_order = ?{$posterSqlPart}
                    WHERE id = ?
                ");
                $stmt->execute($params);
                $flashSuccess = "Updated tuition \"{$topicName}\" successfully.";
            } else {
                $stmt = $pdo->prepare("
                    INSERT INTO tut_topics
                    (topic_name, program_group, details, allow_tuition_only, tuition_only_fee, allow_internship, tuition_internship_fee,
                     whatsapp_link, whatsapp_link_internship, poster_data,
                     online_enabled, online_dates, online_seats, online_status,
                     offline_enabled, offline_dates, offline_batch1_seats, offline_batch1_status,
                     offline_batch2_seats, offline_batch2_status, sort_order)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([
                    $topicName, $programGroup, $details,
                    $allowTuitionOnly, $tuitionOnlyFee, $allowInternship, $tuitionInternFee,
                    $whatsappLink, $whatsappLinkIntern, ($posterB64 !== '' ? $posterB64 : null),
                    $onlineEnabled, $onlineDates, $onlineSeats, $onlineStatus,
                    $offlineEnabled, $offlineDates,
                    $b1Seats, $b1Status, $b2Seats, $b2Status, $sortOrder
                ]);
                $flashSuccess = "Added new tuition \"{$topicName}\" successfully.";
            }
            rtxTutAdminClearCaches($pdo);
            $activeTab = 'topics';
        } elseif ($action === 'delete_topic') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $pdo->prepare("DELETE FROM tut_topics WHERE id = ?")->execute([$id]);
                rtxTutAdminClearCaches($pdo);
                $flashSuccess = 'Tuition deleted.';
            }
            $activeTab = 'topics';
        } elseif ($action === 'save_package') {
            $id = (int)($_POST['id'] ?? 0);
            $mode = ($_POST['mode'] ?? 'online') === 'offline' ? 'offline' : 'online';
            $label = trim((string)($_POST['label'] ?? ''));
            $amount = max(0, (int)($_POST['amount'] ?? 0));
            $subjectCount = max(0, (int)($_POST['subject_count'] ?? 0));
            $includesIntern = !empty($_POST['includes_internship']) ? 1 : 0;
            $minTeam = max(1, (int)($_POST['min_team_size'] ?? 1));
            $isActive = !empty($_POST['is_active']) ? 1 : 0;
            $sortOrder = (int)($_POST['sort_order'] ?? 10);

            if ($label === '') {
                throw new RuntimeException('Package label is required.');
            }
            if ($id > 0) {
                $pdo->prepare("
                    UPDATE tut_fee_packages
                    SET mode = ?, label = ?, amount = ?, subject_count = ?, includes_internship = ?, min_team_size = ?, is_active = ?, sort_order = ?
                    WHERE id = ?
                ")->execute([$mode, $label, $amount, $subjectCount, $includesIntern, $minTeam, $isActive, $sortOrder, $id]);
                $flashSuccess = "Updated fee package \"{$label}\".";
            } else {
                $pdo->prepare("
                    INSERT INTO tut_fee_packages (mode, label, amount, subject_count, includes_internship, min_team_size, is_active, sort_order)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?)
                ")->execute([$mode, $label, $amount, $subjectCount, $includesIntern, $minTeam, $isActive, $sortOrder]);
                $flashSuccess = "Added fee package \"{$label}\".";
            }
            rtxTutAdminClearCaches($pdo);
            $activeTab = 'settings';
        } elseif ($action === 'delete_package') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $pdo->prepare("DELETE FROM tut_fee_packages WHERE id = ?")->execute([$id]);
                rtxTutAdminClearCaches($pdo);
                $flashSuccess = 'Fee package removed.';
            }
            $activeTab = 'settings';
        } elseif ($action === 'save_settings') {
            $fields = [
                'banner_title', 'online_schedule_range', 'offline_schedule_range', 'offline_location',
                'online_time_note', 'upi_id', 'qr_merchant_name', 'support_whatsapp',
                'insta_handle', 'insta_discount_amount', 'referral_note', 'whatsapp_instruction',
                'gas_web_app_url', 'gas_secret'
            ];
            foreach ($fields as $fk) {
                if (isset($_POST[$fk])) {
                    rtxTutSetSetting($pdo, $fk, trim((string)$_POST[$fk]));
                }
            }

            if (!empty($_POST['clear_qr_image'])) {
                rtxTutSetSetting($pdo, 'qr_image_data', '');
            } elseif (!empty($_FILES['qr_file']['tmp_name']) && is_uploaded_file($_FILES['qr_file']['tmp_name'])) {
                $rawQr = file_get_contents($_FILES['qr_file']['tmp_name']);
                $size = strlen((string)$rawQr);
                $mime = @mime_content_type($_FILES['qr_file']['tmp_name']) ?: 'image/png';
                if (strpos($mime, 'image/') !== 0) {
                    throw new RuntimeException('Uploaded QR file must be an image (PNG, JPG, WebP).');
                }
                if ($size > 900 * 1024) {
                    throw new RuntimeException('QR image must be under 900 KB for fast database storage.');
                }
                rtxTutSetSetting($pdo, 'qr_image_data', 'data:' . $mime . ';base64,' . base64_encode((string)$rawQr));
            }

            rtxTutAdminClearCaches($pdo);
            $flashSuccess = 'Tuition settings, QR & Google Drive configuration saved.';
            $activeTab = 'settings';
        } elseif ($action === 'test_gas') {
            $res = rtxTutCallGas($pdo, [], ['action' => 'ping', 'scope' => 'tuition'], 15);
            if (!empty($res['ok'])) {
                if (!empty($res['masterSheetUrl'])) {
                    rtxTutSetSetting($pdo, 'master_sheet_url', (string)$res['masterSheetUrl']);
                }
                $tabsMap = is_array($res['tabs'] ?? null) ? $res['tabs'] : [];
                foreach (['onlineGid' => 'online_sheet_gid', 'offlineGid' => 'offline_sheet_gid', 'batch1Gid' => 'batch1_sheet_gid', 'batch2Gid' => 'batch2_sheet_gid'] as $rk => $sk) {
                    $gidVal = $res[$rk] ?? ($tabsMap[$rk] ?? '');
                    if ((string)$gidVal !== '') {
                        rtxTutSetSetting($pdo, $sk, (string)$gidVal);
                    }
                }
                $sheets = is_array($res['topicSheets'] ?? null) ? $res['topicSheets'] : (is_array($res['driveSheets'] ?? null) ? $res['driveSheets'] : []);
                if (!empty($sheets)) {
                    $up = $pdo->prepare("
                        INSERT INTO tut_topic_sheets (topic_name, sheet_id, sheet_url, reg_count)
                        VALUES (?, ?, ?, ?)
                        ON DUPLICATE KEY UPDATE sheet_id = VALUES(sheet_id), sheet_url = VALUES(sheet_url)
                    ");
                    foreach ($sheets as $sh) {
                        $up->execute([
                            (string)($sh['name'] ?? ''),
                            (string)($sh['id'] ?? ''),
                            (string)($sh['url'] ?? ''),
                            (int)($sh['rowCount'] ?? 0)
                        ]);
                    }
                }
                rtxTutAdminClearCaches();
                $flashSuccess = 'Connected to Tuition Google Apps Script! Folder "tuition dec jan 2027" (S1 Tuition & S2 Tuition) & Master Excel are ready.';
            } else {
                $flashError = (string)($res['error'] ?? 'Could not connect to Tuition Google Apps Script.');
            }
            $activeTab = 'settings';
        } elseif ($action === 'sync_drive_sheets') {
            $res = rtxTutCallGas($pdo, [], ['action' => 'list_drive_sheets', 'scope' => 'tuition'], 22);
            if (!empty($res['ok'])) {
                if (!empty($res['masterSheetUrl'])) {
                    rtxTutSetSetting($pdo, 'master_sheet_url', (string)$res['masterSheetUrl']);
                }
                $tabsMap = is_array($res['tabs'] ?? null) ? $res['tabs'] : [];
                foreach (['onlineGid' => 'online_sheet_gid', 'offlineGid' => 'offline_sheet_gid', 'batch1Gid' => 'batch1_sheet_gid', 'batch2Gid' => 'batch2_sheet_gid'] as $rk => $sk) {
                    $gidVal = $res[$rk] ?? ($tabsMap[$rk] ?? '');
                    if ((string)$gidVal !== '') {
                        rtxTutSetSetting($pdo, $sk, (string)$gidVal);
                    }
                }
                $sheets = is_array($res['topicSheets'] ?? null) ? $res['topicSheets'] : (is_array($res['driveSheets'] ?? null) ? $res['driveSheets'] : []);
                $up = $pdo->prepare("
                    INSERT INTO tut_topic_sheets (topic_name, sheet_id, sheet_url, reg_count)
                    VALUES (?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE sheet_id = VALUES(sheet_id), sheet_url = VALUES(sheet_url), reg_count = GREATEST(reg_count, VALUES(reg_count))
                ");
                foreach ($sheets as $sh) {
                    $up->execute([
                        (string)($sh['name'] ?? ''),
                        (string)($sh['id'] ?? ''),
                        (string)($sh['url'] ?? ''),
                        (int)($sh['rowCount'] ?? 0)
                    ]);
                }
                rtxTutAdminClearCaches();
                $flashSuccess = 'Connected Master Workbook & discovered ' . count($sheets) . ' Tuition Drive Excel sheet(s)!';
            } else {
                $flashError = (string)($res['error'] ?? 'Drive discovery failed.');
            }
            $activeTab = 'sheets';
        } elseif ($action === 'init_all_topic_sheets') {
            $topicRows = $pdo->query("SELECT topic_name, online_dates, offline_dates FROM tut_topics ORDER BY sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
            $topicsArg = array_map(static function ($r) {
                return [
                    'topic_name' => (string)$r['topic_name'],
                    'dates' => (string)($r['offline_dates'] ?: $r['online_dates']),
                ];
            }, $topicRows);
            $res = rtxTutCallGas($pdo, [
                'action' => 'init_all_topic_sheets',
                'scope' => 'tuition',
                'topics' => $topicsArg,
            ], null, 30);
            if (!empty($res['ok'])) {
                if (!empty($res['masterSheetUrl'])) {
                    rtxTutSetSetting($pdo, 'master_sheet_url', (string)$res['masterSheetUrl']);
                }
                $tabsMap = is_array($res['tabs'] ?? null) ? $res['tabs'] : [];
                foreach (['onlineGid' => 'online_sheet_gid', 'offlineGid' => 'offline_sheet_gid', 'batch1Gid' => 'batch1_sheet_gid', 'batch2Gid' => 'batch2_sheet_gid'] as $rk => $sk) {
                    $gidVal = $res[$rk] ?? ($tabsMap[$rk] ?? '');
                    if ((string)$gidVal !== '') {
                        rtxTutSetSetting($pdo, $sk, (string)$gidVal);
                    }
                }
                $sheets = is_array($res['topicSheets'] ?? null) ? $res['topicSheets'] : (is_array($res['driveSheets'] ?? null) ? $res['driveSheets'] : []);
                $up = $pdo->prepare("
                    INSERT INTO tut_topic_sheets (topic_name, sheet_id, sheet_url, reg_count)
                    VALUES (?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE sheet_id = VALUES(sheet_id), sheet_url = VALUES(sheet_url)
                ");
                foreach ($sheets as $sh) {
                    $up->execute([
                        (string)($sh['name'] ?? ''),
                        (string)($sh['id'] ?? ''),
                        (string)($sh['url'] ?? ''),
                        (int)($sh['rowCount'] ?? 0)
                    ]);
                }
                rtxTutAdminClearCaches();
                $flashSuccess = 'Initialized Master Excel & ' . count($sheets) . ' Excel file(s) (S1 Tuition & S2 Tuition) in Google Drive folder "tuition dec jan 2027"!';
            } else {
                $errMsg = (string)($res['error'] ?? 'Failed to initialize Drive Excel sheets.');
                if (stripos($errMsg, 'Unsupported action') !== false) {
                    $pingRes = rtxTutCallGas($pdo, [], ['action' => 'list_drive_sheets'], 18);
                    if (!empty($pingRes['ok']) && !empty($pingRes['masterSheetUrl'])) {
                        rtxTutSetSetting($pdo, 'master_sheet_url', (string)$pingRes['masterSheetUrl']);
                        rtxTutAdminClearCaches();
                    }
                    $errMsg = 'Your Google Apps Script Web App URL returned "Unsupported action: init_all_topic_sheets" because it is running an older script version (without TuitionCode.gs). Go to script.google.com, paste the code from "Fees, QR & Google Drive Setup -> Copy Ready TuitionCode.gs", click Deploy -> New deployment (or Manage deployments -> Edit -> choose "New version") -> Deploy, and save the /exec URL!';
                }
                $flashError = $errMsg;
            }
            $activeTab = 'sheets';
        } elseif ($action === 'retry_queue') {
            $res = rtxTutFlushPendingQueue($pdo, 10);
            rtxTutAdminClearCaches();
            if (($res['failed'] ?? 0) === 0) {
                $flashSuccess = "Synced {$res['synced']} queued tuition registration(s) to Google Drive & Excel Sheets.";
            } else {
                $flashError = "Synced {$res['synced']}, failed {$res['failed']}: " . ($res['lastError'] ?? '');
            }
            $activeTab = 'sheets';
        } elseif ($action === 'update_reg_status') {
            $regId = trim((string)($_POST['reg_id'] ?? ''));
            $newStatus = trim((string)($_POST['status'] ?? 'Verified'));
            $topicName = trim((string)($_POST['topic_name'] ?? ''));
            $res = rtxTutCallGas($pdo, [
                'action' => 'update_status',
                'reg_id' => $regId,
                'status' => $newStatus,
                'topic_name' => $topicName,
            ], null, 18);
            if (!empty($res['ok'])) {
                rtxTutAdminClearCaches();
                $flashSuccess = "Updated registration {$regId} to \"{$newStatus}\" in Google Sheets.";
            } else {
                $flashError = (string)($res['error'] ?? 'Failed to update status in Google Sheet.');
            }
            $activeTab = 'sheets';
        } elseif ($action === 'update_enquiry_status') {
            $enqId = (int)($_POST['enquiry_id'] ?? 0);
            $st = trim((string)($_POST['status'] ?? 'contacted'));
            if (!in_array($st, ['new', 'contacted', 'confirmed'], true)) {
                $st = 'contacted';
            }
            $pdo->prepare("UPDATE tut_group_enquiries SET status = ? WHERE id = ?")->execute([$st, $enqId]);
            rtxTutAdminClearCaches();
            $flashSuccess = 'Updated group enquiry status.';
            $activeTab = 'enquiries';
        }
    } catch (Throwable $e) {
        $flashError = $e->getMessage();
    }
}

$forceRefresh = !empty($_GET['refresh']) || $_SERVER['REQUEST_METHOD'] === 'POST';
if ($forceRefresh) {
    rtxCacheInvalidate('admin_tut_snapshot');
}

$snapshot = $forceRefresh ? null : rtxCacheGet('admin_tut_snapshot', 180);
if ($snapshot === null || (int)($snapshot['v'] ?? 0) !== 2) {
    $topicCols = rtxTutTopicLightColumns();
    $topics = $pdo->query("SELECT {$topicCols} FROM tut_topics ORDER BY sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
    $packages = $pdo->query("SELECT * FROM tut_fee_packages ORDER BY mode ASC, sort_order ASC, id ASC")->fetchAll(PDO::FETCH_ASSOC);
    $rawQueue = $pdo->query("SELECT id, reg_id, sync_status, retry_count, last_error, created_at, payload_json FROM tut_temp_queue ORDER BY created_at DESC LIMIT 100")->fetchAll(PDO::FETCH_ASSOC);
    $queueRows = [];
    foreach ($rawQueue as $qr) {
        $pj = json_decode((string)$qr['payload_json'], true) ?: [];
        unset($qr['payload_json']);
        $qr['student_name'] = (string)($pj['student_name'] ?? '');
        $qr['topic_name'] = (string)($pj['topic_name'] ?? '');
        $queueRows[] = $qr;
    }
    $topicSheets = $pdo->query("SELECT * FROM tut_topic_sheets ORDER BY updated_at DESC, topic_name ASC")->fetchAll(PDO::FETCH_ASSOC);
    $groupEnquiries = $pdo->query("SELECT * FROM tut_group_enquiries ORDER BY created_at DESC LIMIT 100")->fetchAll(PDO::FETCH_ASSOC);
    $settings = rtxTutGetSettings($pdo, $forceRefresh);

    $snapshot = [
        'v' => 2,
        'topics' => $topics,
        'packages' => $packages,
        'queueRows' => $queueRows,
        'topicSheets' => $topicSheets,
        'groupEnquiries' => $groupEnquiries,
        'settings' => $settings,
    ];
    rtxCacheSet('admin_tut_snapshot', $snapshot);
} else {
    $topics = $snapshot['topics'];
    $packages = $snapshot['packages'];
    $queueRows = $snapshot['queueRows'];
    $topicSheets = $snapshot['topicSheets'];
    $groupEnquiries = $snapshot['groupEnquiries'];
    $settings = $snapshot['settings'];
}

$gasConfigured = trim((string)($settings['gas_web_app_url'] ?? '')) !== '';
$masterSheetUrl = trim((string)($settings['master_sheet_url'] ?? ''));

$selectedSheetTab = trim((string)($_GET['sheet_tab'] ?? 'All Registrations'));
$loadSheetsNow = !empty($_GET['load_sheets']);
$liveRows = [];
$liveFetchError = '';
if ($loadSheetsNow && $gasConfigured) {
    $resList = rtxTutCallGas($pdo, [], ['action' => 'list', 'tab' => $selectedSheetTab], 18);
    if (!empty($resList['ok'])) {
        $liveRows = is_array($resList['rows'] ?? null) ? $resList['rows'] : [];
    } else {
        $liveFetchError = (string)($resList['error'] ?? 'Failed to fetch live rows from Google Sheet.');
    }
}

$totalOnlineSeats = 0;
$totalOfflineSeats = 0;
foreach ($topics as $tp) {
    if ((int)$tp['online_enabled'] === 1 && $tp['online_status'] === 'open') {
        $totalOnlineSeats += (int)$tp['online_seats'];
    }
    if ((int)$tp['offline_enabled'] === 1) {
        if ($tp['offline_batch1_status'] === 'open') $totalOfflineSeats += (int)$tp['offline_batch1_seats'];
        if ($tp['offline_batch2_status'] === 'open') $totalOfflineSeats += (int)$tp['offline_batch2_seats'];
    }
}

$gasTemplatePath = __DIR__ . '/../google_apps_script/TuitionCode.gs';
$gasTemplateRaw = is_file($gasTemplatePath) ? (string)file_get_contents($gasTemplatePath) : '';
$readyGasCode = str_replace(
    'PASTE_YOUR_ADMIN_SECRET_HERE',
    (string)($settings['gas_secret'] ?? ''),
    $gasTemplateRaw
);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tuition Registration &amp; Google Drive Sync | Retechnox Admin</title>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" media="print" onload="this.media='all'">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    </noscript>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f1f5f9;
            color: #0c1d33;
        }
        .topbar {
            background: #0c1d33;
            color: #ffffff;
            padding: 16px 0;
            border-bottom: 3px solid #38bdf8;
        }
        .stat-box {
            background: #ffffff;
            border-radius: 14px;
            padding: 16px 18px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 12px rgba(12, 29, 51, 0.04);
        }
        .stat-val {
            font-size: 1.55rem;
            font-weight: 700;
            color: #0284c7;
            line-height: 1.1;
        }
        .card-panel {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 22px;
            box-shadow: 0 8px 20px rgba(12, 29, 51, 0.04);
            margin-bottom: 20px;
        }
        .nav-pills .nav-link {
            font-weight: 600;
            color: #334155;
            background: #ffffff;
            border: 1px solid #cbd5e1;
            margin-right: 8px;
            margin-bottom: 8px;
            border-radius: 10px;
        }
        .nav-pills .nav-link.active {
            background: #0284c7;
            border-color: #0284c7;
            color: #ffffff;
        }
        .sheet-card {
            border: 1px solid #dbeafe;
            background: #f8fafc;
            border-radius: 12px;
            padding: 14px;
            height: 100%;
        }
        .details-preview {
            font-size: 0.78rem;
            color: #475569;
            max-width: 260px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        pre.gas-code-box {
            max-height: 280px;
            overflow: auto;
            background: #0f172a;
            color: #e2e8f0;
            border-radius: 10px;
            padding: 14px;
            font-size: 0.78rem;
        }
    </style>
</head>
<body>
<div class="topbar">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <div class="small text-info fw-semibold">RETECHNOX ADMIN CONSOLE</div>
            <h4 class="mb-0 fw-bold"><i class="fas fa-chalkboard-teacher me-2"></i>Tuition Registration &amp; Google Drive Sync</h4>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="../tuition_register.php" target="_blank" class="btn btn-sm btn-info fw-semibold text-dark">
                <i class="fas fa-external-link-alt me-1"></i> Tuition Form
            </a>
            <a href="../all_tut.php" target="_blank" class="btn btn-sm btn-outline-light">
                <i class="fas fa-th-large me-1"></i> Public Tuitions
            </a>
            <a href="?tab=<?php echo urlencode($activeTab); ?>&refresh=1" id="adminRefreshBtn" class="btn btn-sm btn-outline-info">
                <i class="fas fa-sync-alt me-1"></i> Refresh
            </a>
            <a href="admin.php" class="btn btn-sm btn-light fw-semibold">
                <i class="fas fa-arrow-left me-1"></i> Dashboard
            </a>
        </div>
    </div>
</div>

<div class="container py-4">
    <?php if ($flashSuccess !== ''): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-1"></i> <?php echo htmlspecialchars($flashSuccess); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($flashError !== ''): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle me-1"></i> <?php echo htmlspecialchars($flashError); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!$gasConfigured): ?>
        <div class="alert alert-warning d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <strong>Google Apps Script Web App URL not configured yet!</strong>
                Tuition registrations will stay safely queued in MySQL until you paste your Tuition Apps Script URL under <strong>Fees, QR &amp; Google Drive Setup</strong>.
            </div>
            <button type="button" onclick="switchAdminTab('settings');document.getElementById('gasSetupBox').scrollIntoView({behavior:'smooth'});" class="btn btn-sm btn-dark fw-semibold">Configure Google Drive Sync</button>
        </div>
    <?php endif; ?>

    <!-- Stats Summary -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-2">
            <div class="stat-box">
                <div class="small text-muted">Tuition Subjects</div>
                <div class="stat-val"><?php echo count($topics); ?></div>
            </div>
        </div>
        <div class="col-6 col-lg-2">
            <div class="stat-box">
                <div class="small text-muted">Online Seats Left</div>
                <div class="stat-val text-success"><?php echo $totalOnlineSeats; ?></div>
            </div>
        </div>
        <div class="col-6 col-lg-2">
            <div class="stat-box">
                <div class="small text-muted">Offline Seats Left</div>
                <div class="stat-val text-primary"><?php echo $totalOfflineSeats; ?></div>
            </div>
        </div>
        <div class="col-6 col-lg-2">
            <div class="stat-box">
                <div class="small text-muted">Pending Queue</div>
                <div class="stat-val <?php echo count($queueRows) > 0 ? 'text-warning' : 'text-secondary'; ?>"><?php echo count($queueRows); ?></div>
            </div>
        </div>
        <div class="col-6 col-lg-2">
            <div class="stat-box">
                <div class="small text-muted">Drive Topic Sheets</div>
                <div class="stat-val text-info"><?php echo count($topicSheets); ?></div>
            </div>
        </div>
        <div class="col-6 col-lg-2">
            <div class="stat-box">
                <div class="small text-muted">Group Enquiries</div>
                <div class="stat-val text-dark"><?php echo count($groupEnquiries); ?></div>
            </div>
        </div>
    </div>

    <!-- Tabs -->
    <ul class="nav nav-pills mb-3" id="adminTabNav">
        <li class="nav-item">
            <button type="button" class="nav-link <?php echo $activeTab === 'topics' ? 'active' : ''; ?>" data-tab="topics" onclick="switchAdminTab('topics')">
                <i class="fas fa-book-open me-1"></i> Tuitions, Details &amp; Batches
            </button>
        </li>
        <li class="nav-item">
            <button type="button" class="nav-link <?php echo $activeTab === 'sheets' ? 'active' : ''; ?>" data-tab="sheets" onclick="switchAdminTab('sheets')">
                <i class="fas fa-file-excel me-1"></i> Registrations, Queue &amp; Excel
                <?php if (count($queueRows) > 0): ?>
                    <span class="badge bg-warning text-dark ms-1"><?php echo count($queueRows); ?></span>
                <?php endif; ?>
            </button>
        </li>
        <li class="nav-item">
            <button type="button" class="nav-link <?php echo $activeTab === 'enquiries' ? 'active' : ''; ?>" data-tab="enquiries" onclick="switchAdminTab('enquiries')">
                <i class="fas fa-users me-1"></i> 8+ / 20+ Group Enquiries
            </button>
        </li>
        <li class="nav-item">
            <button type="button" class="nav-link <?php echo $activeTab === 'settings' ? 'active' : ''; ?>" data-tab="settings" onclick="switchAdminTab('settings')">
                <i class="fas fa-cogs me-1"></i> Fees, QR &amp; Google Drive Setup
            </button>
        </li>
    </ul>

    <!-- TAB 1: TUITION TOPICS & DETAILS -->
    <div id="tab-pane-topics" class="admin-tab-pane<?php echo $activeTab === 'topics' ? '' : ' d-none'; ?>">
        <div class="card-panel">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h5 class="fw-bold mb-0">Online &amp; Offline Tuition Schedules</h5>
                    <small class="text-muted">Manage Online dates/seats, Offline Batch 1 &amp; Batch 2 seats, Open/Closed state, Tuition Only / +Internship options, and WhatsApp links &mdash; all synced into one registration form &amp; Master Excel.</small>
                </div>
                <button type="button" class="btn btn-primary fw-semibold" onclick="openTopicModal(null)">
                    <i class="fas fa-plus me-1"></i> Add Topic
                </button>
            </div>

            <?php if (empty($topics)): ?>
                <div class="text-center py-5 text-muted">
                    <i class="fas fa-chalkboard-teacher fa-3x mb-2 text-info"></i>
                    <p class="mb-2">No tuition subjects added yet.</p>
                    <button type="button" class="btn btn-primary btn-sm" onclick="openTopicModal(null)">Add Your First Topic</button>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light text-uppercase" style="font-size:0.76rem;letter-spacing:0.4px;color:#475569;">
                            <tr>
                                <th>Topic Name</th>
                                <th>Online Track</th>
                                <th>Offline (<?php echo htmlspecialchars(strtoupper((string)($settings['offline_location'] ?? 'Ernakulam'))); ?>)</th>
                                <th>WhatsApp Group</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($topics as $t):
                            $onOpen = ((int)$t['online_enabled'] === 1 && $t['online_status'] === 'open' && (int)$t['online_seats'] > 0);
                            $offEnabled = ((int)$t['offline_enabled'] === 1);
                            $b1Open = ($t['offline_batch1_status'] === 'open' && (int)$t['offline_batch1_seats'] > 0);
                            $b2Open = ($t['offline_batch2_status'] === 'open' && (int)$t['offline_batch2_seats'] > 0);
                            $hasWa = !empty($t['whatsapp_link']);
                            $hasWaIntern = !empty($t['whatsapp_link_internship']);
                            $allowIntern = !empty($t['allow_internship']);
                        ?>
                            <tr>
                                <td>
                                    <div class="fw-bold text-dark"><?php echo htmlspecialchars($t['topic_name']); ?></div>
                                    <div class="small text-muted">
                                        Order: <?php echo (int)$t['sort_order']; ?>
                                        <?php if (!empty($t['program_group'])): ?>
                                            &bull; <span class="text-info fw-semibold"><?php echo htmlspecialchars($t['program_group']); ?></span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="mt-1 d-flex flex-wrap gap-1">
                                        <?php if (!empty($t['allow_tuition_only']) || !isset($t['allow_tuition_only'])): ?>
                                            <span class="badge bg-light text-dark border" style="font-size:0.68rem;">
                                                Basic Plan<?php echo (int)($t['tuition_only_fee'] ?? 0) > 0 ? ': ₹' . (int)$t['tuition_only_fee'] : ''; ?>
                                            </span>
                                        <?php endif; ?>
                                        <?php if ($allowIntern): ?>
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle" style="font-size:0.68rem;">
                                                Offer Plan (+10 Pts)<?php echo (int)($t['tuition_internship_fee'] ?? 0) > 0 ? ': ₹' . (int)$t['tuition_internship_fee'] : ''; ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <?php if ((int)$t['online_enabled'] === 1): ?>
                                        <div>
                                            <span class="badge <?php echo $onOpen ? 'bg-success' : 'bg-danger'; ?> me-1"><?php echo $onOpen ? 'OPEN' : 'CLOSED'; ?></span>
                                            <strong class="small text-dark"><?php echo (int)$t['online_seats']; ?> seats</strong>
                                        </div>
                                        <div class="small text-muted mt-1"><?php echo htmlspecialchars($t['online_dates'] ?: 'Flexible Schedule'); ?></div>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Offline Only</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?php if ($offEnabled): ?>
                                        <div class="small text-muted mb-1">
                                            <i class="far fa-calendar-alt me-1"></i><?php echo htmlspecialchars($t['offline_dates'] ?: 'Campus Batch'); ?>
                                        </div>
                                        <div class="d-flex flex-wrap gap-1">
                                            <span class="badge <?php echo $b1Open ? 'bg-primary' : 'bg-danger'; ?>">
                                                B1: <?php echo (int)$t['offline_batch1_seats']; ?> (<?php echo $b1Open ? 'open' : 'closed'; ?>)
                                            </span>
                                            <span class="badge <?php echo $b2Open ? 'bg-info text-dark' : 'bg-danger'; ?>">
                                                B2: <?php echo (int)$t['offline_batch2_seats']; ?> (<?php echo $b2Open ? 'open' : 'closed'; ?>)
                                            </span>
                                        </div>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Online Only</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1 align-items-center">
                                        <?php if ($hasWa): ?>
                                            <a href="<?php echo htmlspecialchars($t['whatsapp_link']); ?>" target="_blank" class="btn btn-sm btn-outline-success py-0 px-2" style="font-size:0.76rem;border-radius:8px;">
                                                <i class="fab fa-whatsapp me-1"></i> Link Set
                                            </a>
                                        <?php else: ?>
                                            <span class="badge bg-warning text-dark">Link Missing</span>
                                        <?php endif; ?>
                                        <?php if ($allowIntern): ?>
                                            <?php if ($hasWaIntern): ?>
                                                <a href="<?php echo htmlspecialchars($t['whatsapp_link_internship']); ?>" target="_blank" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size:0.74rem;border-radius:8px;">
                                                    +Intern Set
                                                </a>
                                            <?php else: ?>
                                                <span class="badge bg-warning-subtle text-dark border">+Intern Missing</span>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td class="text-end text-nowrap">
                                    <button type="button" class="btn btn-sm btn-outline-primary me-1" title="Edit Tuition"
                                            onclick='openTopicModal(<?php echo json_encode($t, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'>
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <form method="POST" class="d-inline" onsubmit="return confirm('Delete this tuition topic?');">
                                        <input type="hidden" name="action" value="delete_topic">
                                        <input type="hidden" name="id" value="<?php echo (int)$t['id']; ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete Tuition"><i class="fas fa-trash"></i></button>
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

    <!-- TAB 2: REGISTRATIONS, QUEUE & EXCEL SHEETS -->
    <div id="tab-pane-sheets" class="admin-tab-pane<?php echo $activeTab === 'sheets' ? '' : ' d-none'; ?>">
        <!-- Queue Panel -->
        <div class="card-panel">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h5 class="fw-bold mb-0"><i class="fas fa-database me-1 text-warning"></i> Low-Storage Temp Queue (Auto-Cleared on Google Drive Sync)</h5>
                    <small class="text-muted">Once uploaded to your Tuition Google Drive workbook &amp; topic sheet, rows are automatically removed from MySQL to save free-tier storage.</small>
                </div>
                <form method="POST">
                    <input type="hidden" name="action" value="retry_queue">
                    <button type="submit" class="btn btn-warning fw-semibold" <?php echo count($queueRows) === 0 ? 'disabled' : ''; ?>>
                        <i class="fas fa-sync me-1"></i> Sync Pending Queue Now (<?php echo count($queueRows); ?>)
                    </button>
                </form>
            </div>
            <?php if (empty($queueRows)): ?>
                <div class="alert alert-success mb-0 small"><i class="fas fa-check-circle me-1"></i> Temp queue is clean (0 rows waiting). All synced records reside in Google Drive &amp; Excel Sheets!</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead><tr><th>Reg ID</th><th>Student &amp; Topic</th><th>Status</th><th>Retries</th><th>Error / Created</th></tr></thead>
                        <tbody>
                        <?php foreach ($queueRows as $qr):
                            $qStu = isset($qr['student_name']) ? (string)$qr['student_name'] : '';
                            $qTop = isset($qr['topic_name']) ? (string)$qr['topic_name'] : '';
                            if ($qStu === '' && !empty($qr['payload_json'])) {
                                $pj = json_decode((string)$qr['payload_json'], true) ?: [];
                                $qStu = (string)($pj['student_name'] ?? '');
                                $qTop = (string)($pj['topic_name'] ?? '');
                            }
                        ?>
                            <tr>
                                <td class="fw-bold"><?php echo htmlspecialchars($qr['reg_id']); ?></td>
                                <td>
                                    <?php echo htmlspecialchars($qStu); ?> &bull;
                                    <span class="text-primary"><?php echo htmlspecialchars($qTop); ?></span>
                                </td>
                                <td><span class="badge <?php echo $qr['sync_status'] === 'failed' ? 'bg-danger' : 'bg-warning text-dark'; ?>"><?php echo htmlspecialchars($qr['sync_status']); ?></span></td>
                                <td><?php echo (int)$qr['retry_count']; ?></td>
                                <td class="small text-muted"><?php echo htmlspecialchars((string)($qr['last_error'] ?: $qr['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

        <!-- Master Workbook & Excel Exports -->
        <div class="card-panel">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h5 class="fw-bold mb-0"><i class="fas fa-file-excel text-success me-1"></i> All Tuitions Master Excel Workbook &amp; Topic-Wise Sheets</h5>
                    <small class="text-muted">All tuition registrations combine into ONE Master Excel workbook (<code>Retechnox Master Tuitions</code>) inside <code>Retechnox Tuition Data</code> Drive folder.</small>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <form method="POST" class="d-inline">
                        <input type="hidden" name="action" value="init_all_topic_sheets">
                        <button type="submit" class="btn btn-sm btn-outline-primary fw-semibold">
                            <i class="fas fa-magic me-1"></i> Initialize All Tuition Drive Sheets
                        </button>
                    </form>
                    <form method="POST" class="d-inline">
                        <input type="hidden" name="action" value="sync_drive_sheets">
                        <button type="submit" class="btn btn-sm btn-outline-secondary fw-semibold">
                            <i class="fas fa-search me-1"></i> Discover Drive Sheets
                        </button>
                    </form>
                </div>
            </div>

            <?php if ($masterSheetUrl !== ''): ?>
                <div class="p-3 rounded border bg-light mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <div class="fw-bold text-dark">Master Tuition Excel Workbook Connected</div>
                        <div class="small text-muted">Download full `.xlsx` files or view tabs live below.</div>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="<?php echo htmlspecialchars($masterSheetUrl); ?>" target="_blank" class="btn btn-sm btn-success fw-semibold">
                            <i class="fas fa-external-link-alt me-1"></i> Open Master Sheet
                        </a>
                        <a href="<?php echo htmlspecialchars(rtxTutBuildSheetExportUrl($masterSheetUrl)); ?>" target="_blank" class="btn btn-sm btn-outline-success">
                            <i class="fas fa-download me-1"></i> Master .xlsx
                        </a>
                        <?php if (!empty($settings['online_sheet_gid'])): ?>
                            <a href="<?php echo htmlspecialchars(rtxTutBuildSheetExportUrl($masterSheetUrl, (string)$settings['online_sheet_gid'])); ?>" target="_blank" class="btn btn-sm btn-outline-primary">Online .xlsx</a>
                        <?php endif; ?>
                        <?php if (!empty($settings['offline_sheet_gid'])): ?>
                            <a href="<?php echo htmlspecialchars(rtxTutBuildSheetExportUrl($masterSheetUrl, (string)$settings['offline_sheet_gid'])); ?>" target="_blank" class="btn btn-sm btn-outline-primary">Offline .xlsx</a>
                        <?php endif; ?>
                        <?php if (!empty($settings['batch1_sheet_gid'])): ?>
                            <a href="<?php echo htmlspecialchars(rtxTutBuildSheetExportUrl($masterSheetUrl, (string)$settings['batch1_sheet_gid'])); ?>" target="_blank" class="btn btn-sm btn-outline-primary">Batch 1 .xlsx</a>
                        <?php endif; ?>
                        <?php if (!empty($settings['batch2_sheet_gid'])): ?>
                            <a href="<?php echo htmlspecialchars(rtxTutBuildSheetExportUrl($masterSheetUrl, (string)$settings['batch2_sheet_gid'])); ?>" target="_blank" class="btn btn-sm btn-outline-primary">Batch 2 .xlsx</a>
                        <?php endif; ?>
                    </div>
                </div>
            <?php else: ?>
                <div class="alert alert-info small">Master Tuition Workbook URL will appear here automatically after running "Test Apps Script Connection", "Initialize All Tuition Drive Sheets", or receiving your first tuition registration.</div>
            <?php endif; ?>

            <?php if (!empty($topicSheets)): ?>
                <div class="row g-3">
                    <?php foreach ($topicSheets as $ts): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="sheet-card">
                                <div class="fw-bold text-dark mb-1"><?php echo htmlspecialchars($ts['topic_name']); ?></div>
                                <div class="small text-muted mb-2">Tracked Rows: <strong><?php echo (int)$ts['reg_count']; ?></strong></div>
                                <div class="d-flex gap-2 flex-wrap">
                                    <a href="<?php echo htmlspecialchars($ts['sheet_url']); ?>" target="_blank" class="btn btn-sm btn-primary">Open Sheet</a>
                                    <a href="<?php echo htmlspecialchars(rtxTutBuildSheetExportUrl($ts['sheet_url'])); ?>" target="_blank" class="btn btn-sm btn-outline-success">Download .xlsx</a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Live Google Sheets Viewer -->
        <div class="card-panel">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div>
                    <h5 class="fw-bold mb-0"><i class="fas fa-table text-primary me-1"></i> Live Tuition Registrations Viewer (From Google Sheet)</h5>
                    <small class="text-muted">Loaded on demand so normal admin browsing stays fast on free hosting.</small>
                </div>
                <form method="GET" class="d-flex flex-wrap gap-2 align-items-center">
                    <input type="hidden" name="tab" value="sheets">
                    <input type="hidden" name="load_sheets" value="1">
                    <select name="sheet_tab" class="form-select form-select-sm" style="width:auto;">
                        <?php foreach (['All Registrations', 'Online', 'Offline', 'Batch 1', 'Batch 2', 'Group Enquiries'] as $stOpt): ?>
                            <option value="<?php echo htmlspecialchars($stOpt); ?>" <?php echo $selectedSheetTab === $stOpt ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($stOpt); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-sm btn-primary fw-semibold" <?php echo !$gasConfigured ? 'disabled' : ''; ?>>
                        <i class="fas fa-cloud-download-alt me-1"></i> Load Live Google Sheet
                    </button>
                </form>
            </div>

            <?php if ($liveFetchError !== ''): ?>
                <div class="alert alert-danger small"><?php echo htmlspecialchars($liveFetchError); ?></div>
            <?php elseif (!$loadSheetsNow): ?>
                <div class="text-muted small py-3 text-center">Click <strong>Load Live Google Sheet</strong> above whenever you want to inspect rows, view payment screenshots, or mark Verify/Rejected.</div>
            <?php elseif (empty($liveRows)): ?>
                <div class="text-muted small py-3 text-center">No tuition rows found in tab "<?php echo htmlspecialchars($selectedSheetTab); ?>".</div>
            <?php else: ?>
                <input type="text" id="liveSearchInput" class="form-control form-control-sm mb-3" placeholder="Filter by student name, college, tuition topic, or Transaction ID..." oninput="filterLiveRows()">
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle" id="liveSheetTable">
                        <thead class="table-light">
                            <tr>
                                <th>Reg ID &amp; Time</th>
                                <th>Student &amp; College</th>
                                <th>Contact</th>
                                <th>Tuition &amp; Mode</th>
                                <th>Package &amp; Fee</th>
                                <th>TX ID &amp; Screenshot</th>
                                <th>Status / Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($liveRows as $row):
                            $rId = (string)($row['reg_id'] ?? ($row['Registration ID'] ?? ''));
                            $rTime = (string)($row['timestamp'] ?? ($row['Timestamp'] ?? ''));
                            $rName = (string)($row['student_name'] ?? ($row['YOUR NAME'] ?? ''));
                            $rCollege = (string)($row['college_name'] ?? ($row['NAME OF COLLEGE'] ?? ''));
                            $rSemBranch = (string)($row['semester_branch'] ?? ($row['SEMESTER & BRANCH'] ?? ''));
                            $rWa = (string)($row['whatsapp_number'] ?? ($row['WHATSAPP NUMBER'] ?? ''));
                            $rEmail = (string)($row['email'] ?? ($row['MAIL ID'] ?? ''));
                            $rTopic = (string)($row['topic_name'] ?? ($row['SELECTED TUITION'] ?? ''));
                            $rMode = (string)($row['mode'] ?? ($row['Mode'] ?? ''));
                            $rBatch = (string)($row['offline_batch'] ?? ($row['Offline Batch'] ?? ''));
                            $rPkg = (string)($row['package_label'] ?? ($row['WHICH ?'] ?? ''));
                            $rTeam = (string)($row['team_size'] ?? ($row['HOW MANY STUDENTS'] ?? '1'));
                            $rTotal = (string)($row['total_payable'] ?? ($row['Total Payable (INR)'] ?? '0'));
                            $rTx = (string)($row['transaction_id'] ?? ($row['TRANSACTION ID OF PAYMENT'] ?? ''));
                            $rRef = (string)($row['referral_code'] ?? ($row['REFFERAL CODE'] ?? ''));
                            $rComments = (string)($row['comments'] ?? ($row['COMMENTS'] ?? ''));
                            $rInsta = (string)($row['insta_offer'] ?? ($row['Want an Extra ₹40 Discount?'] ?? ''));
                            $rStatus = (string)($row['status'] ?? ($row['Status'] ?? 'Pending Verification'));
                            $rShot = (string)($row['screenshot_url'] ?? ($row['Screenshot URL'] ?? ''));
                        ?>
                            <tr class="live-reg-row">
                                <td>
                                    <div class="fw-bold small"><?php echo htmlspecialchars($rId ?: 'Submitted'); ?></div>
                                    <div class="text-muted" style="font-size:0.72rem;"><?php echo htmlspecialchars($rTime); ?></div>
                                </td>
                                <td>
                                    <div class="fw-semibold small"><?php echo htmlspecialchars($rName); ?></div>
                                    <div class="small text-muted"><?php echo htmlspecialchars($rCollege); ?></div>
                                    <div style="font-size:0.72rem;"><?php echo htmlspecialchars($rSemBranch); ?></div>
                                </td>
                                <td class="small">
                                    <div><?php echo htmlspecialchars($rWa); ?></div>
                                    <div class="text-muted" style="font-size:0.72rem;"><?php echo htmlspecialchars($rEmail); ?></div>
                                </td>
                                <td class="small">
                                    <div class="fw-semibold text-primary"><?php echo htmlspecialchars($rTopic); ?></div>
                                    <div><?php echo htmlspecialchars($rMode); ?></div>
                                    <div class="text-muted" style="font-size:0.72rem;">Students: <?php echo htmlspecialchars($rTeam); ?> | <?php echo htmlspecialchars($rBatch); ?></div>
                                </td>
                                <td class="small">
                                    <div><?php echo htmlspecialchars($rPkg); ?></div>
                                    <div class="fw-bold">Total: ₹<?php echo htmlspecialchars($rTotal); ?></div>
                                    <?php if ($rInsta !== '' && $rInsta !== '-'): ?>
                                        <span class="badge bg-warning-subtle text-dark"><?php echo htmlspecialchars($rInsta); ?></span>
                                    <?php endif; ?>
                                    <?php if ($rRef !== ''): ?>
                                        <div class="text-info" style="font-size:0.72rem;">Ref: <?php echo htmlspecialchars($rRef); ?></div>
                                    <?php endif; ?>
                                    <?php if ($rComments !== ''): ?>
                                        <div class="text-muted" style="font-size:0.72rem;"><?php echo htmlspecialchars($rComments); ?></div>
                                    <?php endif; ?>
                                </td>
                                <td class="small">
                                    <code><?php echo htmlspecialchars($rTx); ?></code>
                                    <?php if ($rShot !== '' && strpos($rShot, 'http') === 0): ?>
                                        <div class="mt-1"><a href="<?php echo htmlspecialchars($rShot); ?>" target="_blank" class="btn btn-xs btn-outline-info py-0 px-2" style="font-size:0.72rem;">View Screenshot</a></div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="mb-1"><span class="badge bg-secondary"><?php echo htmlspecialchars($rStatus); ?></span></div>
                                    <form method="POST" class="d-flex gap-1">
                                        <input type="hidden" name="action" value="update_reg_status">
                                        <input type="hidden" name="reg_id" value="<?php echo htmlspecialchars($rId); ?>">
                                        <input type="hidden" name="topic_name" value="<?php echo htmlspecialchars($rTopic); ?>">
                                        <button type="submit" name="status" value="Verified" class="btn btn-sm btn-outline-success py-0 px-2">Verify</button>
                                        <button type="submit" name="status" value="Rejected" class="btn btn-sm btn-outline-danger py-0 px-2">Reject</button>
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

    <!-- TAB 3: GROUP ENQUIRIES -->
    <div id="tab-pane-enquiries" class="admin-tab-pane<?php echo $activeTab === 'enquiries' ? '' : ' d-none'; ?>">
        <div class="card-panel">
            <h5 class="fw-bold mb-3"><i class="fas fa-users text-primary me-1"></i> 8+ &amp; 20+ Tuition Group Enquiries</h5>
            <?php if (empty($groupEnquiries)): ?>
                <div class="text-muted text-center py-4 small">No group tuition enquiries received yet.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Ref ID</th>
                                <th>Lead Student &amp; College</th>
                                <th>Size &amp; Tuition</th>
                                <th>Preferred Timing / Notes</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php foreach ($groupEnquiries as $enq):
                            $waDigits = preg_replace('/\D+/', '', (string)$enq['whatsapp_number']);
                        ?>
                            <tr>
                                <td class="fw-bold small"><?php echo htmlspecialchars($enq['reg_id']); ?></td>
                                <td>
                                    <div class="fw-semibold"><?php echo htmlspecialchars($enq['student_name']); ?></div>
                                    <div class="small text-muted"><?php echo htmlspecialchars($enq['college_name']); ?></div>
                                    <div class="small">
                                        <a href="https://wa.me/<?php echo htmlspecialchars($waDigits); ?>" target="_blank" class="text-success text-decoration-none">
                                            <i class="fab fa-whatsapp"></i> <?php echo htmlspecialchars($enq['whatsapp_number']); ?>
                                        </a>
                                    </div>
                                </td>
                                <td class="small">
                                    <span class="badge bg-primary"><?php echo (int)$enq['team_size']; ?> Students</span>
                                    <div class="fw-semibold mt-1"><?php echo htmlspecialchars($enq['preferred_topic']); ?></div>
                                    <div class="text-muted"><?php echo htmlspecialchars($enq['batch_type']); ?></div>
                                </td>
                                <td class="small">
                                    <div><?php echo htmlspecialchars($enq['preferred_dates']); ?></div>
                                    <div class="text-muted"><?php echo htmlspecialchars((string)$enq['notes']); ?></div>
                                </td>
                                <td>
                                    <form method="POST" class="d-flex gap-1 align-items-center">
                                        <input type="hidden" name="action" value="update_enquiry_status">
                                        <input type="hidden" name="enquiry_id" value="<?php echo (int)$enq['id']; ?>">
                                        <select name="status" class="form-select form-select-sm" style="width:auto;" onchange="this.form.submit()">
                                            <?php foreach (['new', 'contacted', 'confirmed'] as $stOpt): ?>
                                                <option value="<?php echo $stOpt; ?>" <?php echo $enq['status'] === $stOpt ? 'selected' : ''; ?>>
                                                    <?php echo ucfirst($stOpt); ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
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

    <!-- TAB 4: FEES, QR & GOOGLE DRIVE SETUP -->
    <div id="tab-pane-settings" class="admin-tab-pane<?php echo $activeTab === 'settings' ? '' : ' d-none'; ?>">
        <div class="row g-4">
            <!-- Fee Packages -->
            <div class="col-lg-6">
                <div class="card-panel h-100">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0"><i class="fas fa-tags text-info me-1"></i> Tuition Fee Packages</h5>
                        <button type="button" class="btn btn-sm btn-primary" onclick="openPkgModal(null)">
                            <i class="fas fa-plus me-1"></i> Add Package
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm align-middle">
                            <thead><tr><th>Mode</th><th>Package Name</th><th>Fee</th><th>Actions</th></tr></thead>
                            <tbody>
                            <?php foreach ($packages as $p): ?>
                                <tr>
                                    <td><span class="badge <?php echo $p['mode'] === 'online' ? 'bg-info text-dark' : 'bg-primary'; ?>"><?php echo strtoupper($p['mode']); ?></span></td>
                                    <td>
                                        <div class="fw-semibold small"><?php echo htmlspecialchars($p['label']); ?></div>
                                        <?php if ((int)$p['min_team_size'] > 1): ?>
                                            <div class="small text-warning">Min <?php echo (int)$p['min_team_size']; ?> students</div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="fw-bold">₹<?php echo (int)$p['amount']; ?></td>
                                    <td>
                                        <button type="button" class="btn btn-xs btn-outline-primary btn-sm py-0 px-2"
                                                onclick='openPkgModal(<?php echo json_encode($p, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'>Edit</button>
                                        <form method="POST" class="d-inline" onsubmit="return confirm('Remove this fee package?');">
                                            <input type="hidden" name="action" value="delete_package">
                                            <input type="hidden" name="id" value="<?php echo (int)$p['id']; ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Settings & QR -->
            <div class="col-lg-6">
                <div class="card-panel h-100" id="gasSetupBox">
                    <h5 class="fw-bold mb-3"><i class="fas fa-qrcode text-primary me-1"></i> Tuition Settings, UPI QR &amp; Google Drive Sync</h5>
                    <form method="POST" enctype="multipart/form-data">
                        <input type="hidden" name="action" value="save_settings">
                        <div class="row g-2">
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Hero Banner Title</label>
                                <input type="text" name="banner_title" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)($settings['banner_title'] ?? '')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Online Schedule Label</label>
                                <input type="text" name="online_schedule_range" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)($settings['online_schedule_range'] ?? '')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Offline Schedule Label</label>
                                <input type="text" name="offline_schedule_range" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)($settings['offline_schedule_range'] ?? '')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Offline Center Location</label>
                                <input type="text" name="offline_location" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)($settings['offline_location'] ?? 'Ernakulam')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Support WhatsApp</label>
                                <input type="text" name="support_whatsapp" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)($settings['support_whatsapp'] ?? '')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">UPI ID</label>
                                <input type="text" name="upi_id" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)($settings['upi_id'] ?? '')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">QR Merchant Name</label>
                                <input type="text" name="qr_merchant_name" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)($settings['qr_merchant_name'] ?? '')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Instagram Handle</label>
                                <input type="text" name="insta_handle" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)($settings['insta_handle'] ?? '@retechnox')); ?>">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-semibold">Instagram Discount (₹/student)</label>
                                <input type="number" name="insta_discount_amount" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)($settings['insta_discount_amount'] ?? '40')); ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Upload New Payment QR Image (Optional)</label>
                                <input type="file" name="qr_file" class="form-control form-control-sm" accept="image/*">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">Online Timing Note</label>
                                <textarea name="online_time_note" rows="2" class="form-control form-control-sm"><?php echo htmlspecialchars((string)($settings['online_time_note'] ?? '')); ?></textarea>
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-semibold">WhatsApp Group Instruction</label>
                                <textarea name="whatsapp_instruction" rows="2" class="form-control form-control-sm"><?php echo htmlspecialchars((string)($settings['whatsapp_instruction'] ?? '')); ?></textarea>
                            </div>
                            <hr class="my-2">
                            <div class="col-12">
                                <label class="form-label small fw-bold text-primary">Tuition Google Apps Script Web App URL (/exec)</label>
                                <input type="url" name="gas_web_app_url" class="form-control form-control-sm" placeholder="https://script.google.com/macros/s/.../exec" value="<?php echo htmlspecialchars((string)($settings['gas_web_app_url'] ?? '')); ?>">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold text-primary">Tuition Admin Secret Token</label>
                                <input type="text" name="gas_secret" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)($settings['gas_secret'] ?? '')); ?>">
                            </div>
                            <div class="col-12 mt-2 d-flex gap-2 flex-wrap">
                                <button type="submit" class="btn btn-primary fw-semibold">
                                    <i class="fas fa-save me-1"></i> Save Settings
                                </button>
                            </div>
                        </div>
                    </form>
                    <form method="POST" class="mt-2">
                        <input type="hidden" name="action" value="test_gas">
                        <button type="submit" class="btn btn-sm btn-outline-success fw-semibold">
                            <i class="fas fa-plug me-1"></i> Test Apps Script &amp; Google Drive Connection
                        </button>
                    </form>
                </div>
            </div>

            <!-- Copy Ready TuitionCode.gs -->
            <div class="col-12">
                <div class="card-panel">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <div>
                            <h5 class="fw-bold mb-0"><i class="fab fa-google-drive text-success me-1"></i> Ready Tuition Google Apps Script (`TuitionCode.gs`)</h5>
                            <small class="text-muted">Creates separate folder <code>Retechnox Tuition Data</code>, workbook <code>Retechnox Master Tuitions</code>, Payment Screenshots folder &amp; Tuition-wise Excel sheets (18-column format).</small>
                        </div>
                        <button type="button" class="btn btn-success fw-semibold" onclick="copyReadyGasCode()" id="copyGasBtn">
                            <i class="fas fa-copy me-1"></i> Copy Ready TuitionCode.gs (With Your Secret)
                        </button>
                    </div>
                    <ol class="small text-muted mb-3">
                        <li>Open <a href="https://script.google.com/" target="_blank">script.google.com</a> &rarr; <strong>New Project</strong> (name it e.g. <em>Retechnox Tuition Sync</em>).</li>
                        <li>Replace all code in <code>Code.gs</code> with the copied code below and click Save.</li>
                        <li>Click <strong>Deploy &rarr; New Deployment &rarr; Web app</strong>, set <strong>Execute as: Me</strong> and <strong>Who has access: Anyone</strong>, authorize Drive/Sheets permissions, copy the <code>/exec</code> URL, paste it above, and save!</li>
                    </ol>
                    <pre class="gas-code-box" id="readyGasCodePre"><?php echo htmlspecialchars($readyGasCode); ?></pre>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add / Edit Tuition Topic Modal -->
<div class="modal fade" id="topicModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" class="modal-content">
            <input type="hidden" name="action" value="save_topic">
            <input type="hidden" name="id" id="tm_id" value="0">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="topicModalTitle">Add Tuition Subject</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tuition Subject / Code &amp; Name <span class="text-danger">*</span></label>
                        <input type="text" name="topic_name" id="tm_name" class="form-control" required placeholder="e.g., GXEST204 - PROGRAMMING IN C (2024 Scheme)">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Section / Scheme Group</label>
                        <select name="program_group" id="tm_group" class="form-select" onchange="onGroupPresetChange()">
                            <option value="1) S1 TUITION">1) S1 TUITION (199 / 399 / 550 Combo)</option>
                            <option value="2) S2 TUITION">2) S2 TUITION (Basic Plan / Offer Plan)</option>
                            <option value="2024 SCHEME S1 TUITION">2024 SCHEME S1 TUITION</option>
                            <option value="2024 SCHEME S2 TUITION">2024 SCHEME S2 TUITION</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small fw-semibold">Sort Order</label>
                        <input type="number" name="sort_order" id="tm_sort" class="form-control" value="100">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Tuition Details / Syllabus / Highlights &amp; Timings</label>
                        <textarea name="details" id="tm_details" rows="3" class="form-control" placeholder="e.g., 4 Days Live Classes (8:00 PM - 9:30 PM Google Meet) • 2024 Scheme Syllabus • Repeated Topics & PYQ Discussion • Recorded Class & Study Notes Provided"></textarea>
                    </div>
                    <div class="col-12">
                        <div class="p-3 rounded border bg-light">
                            <div class="fw-bold small mb-2">Available Plans &amp; WhatsApp Group Links <span class="text-muted fw-normal">(Tick only what applies to this tuition)</span></div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="allow_tuition_only" id="tm_allow_tuition" value="1" checked onchange="toggleTopicOptionInputs()">
                                        <label class="form-check-label fw-bold text-dark" for="tm_allow_tuition">
                                            Option 1 &mdash; Basic Plan (Tuition Only)
                                        </label>
                                    </div>
                                    <div id="tm_wa_wrap">
                                        <label class="form-label small fw-semibold mb-1">Basic Plan Fee ₹ <span class="text-muted fw-normal">(0 = S1 auto 199/399/550; S2 e.g. 499)</span></label>
                                        <input type="number" name="tuition_only_fee" id="tm_fee_tuition" class="form-control form-control-sm mb-2" value="0" min="0" placeholder="e.g. 199 or 499">
                                        <label class="form-label small fw-semibold mb-1">Basic Plan WhatsApp Group Link</label>
                                        <input type="url" name="whatsapp_link" id="tm_wa" class="form-control form-control-sm" placeholder="https://chat.whatsapp.com/...">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="allow_internship" id="tm_allow_intern" value="1" onchange="toggleTopicOptionInputs()">
                                        <label class="form-check-label fw-bold text-primary" for="tm_allow_intern">
                                            Option 2 &mdash; Offer Plan (Internship with Certificate + 10 KTU Activity Points)
                                        </label>
                                    </div>
                                    <div id="tm_wa_intern_wrap" class="d-none">
                                        <label class="form-label small fw-semibold mb-1">Offer Plan Fee ₹ <span class="text-muted fw-normal">(e.g. 699)</span></label>
                                        <input type="number" name="tuition_internship_fee" id="tm_fee_intern" class="form-control form-control-sm mb-2" value="699" min="0" placeholder="e.g. 699" disabled>
                                        <label class="form-label small fw-semibold mb-1">Offer Plan WhatsApp Group Link</label>
                                        <input type="url" name="whatsapp_link_internship" id="tm_wa_intern" class="form-control form-control-sm" placeholder="https://chat.whatsapp.com/..." disabled>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Tuition Poster Image (Optional &mdash; Auto-compressed)</label>
                        <input type="file" id="tm_poster_file" class="form-control form-control-sm" accept="image/*" onchange="compressTopicPoster(this)">
                        <input type="hidden" name="poster_data_base64" id="tm_poster_b64" value="">
                        <div class="d-flex align-items-center gap-3 mt-2 d-none" id="tm_poster_preview_wrap">
                            <img id="tm_poster_preview" src="" alt="Poster Preview" style="max-height:90px;border-radius:8px;border:1px solid #cbd5e1;">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="clear_poster" id="tm_clear_poster" value="1">
                                <label class="form-check-label small text-danger" for="tm_clear_poster">Remove poster</label>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded border bg-light h-100">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="online_enabled" id="tm_on_en" value="1" checked>
                                <label class="form-check-label fw-bold" for="tm_on_en">Enable Online Mode</label>
                            </div>
                            <label class="form-label small">Online Schedule / Batch Dates</label>
                            <input type="text" name="online_dates" id="tm_on_dates" class="form-control form-control-sm mb-2" placeholder="e.g., May 10 - June 20 (7 PM Live)">
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="form-label small">Online Seats</label>
                                    <input type="number" name="online_seats" id="tm_on_seats" class="form-control form-control-sm" value="40">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small">Online Status</label>
                                    <select name="online_status" id="tm_on_status" class="form-select form-select-sm">
                                        <option value="open">Open</option>
                                        <option value="closed">Closed</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded border bg-light h-100">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="offline_enabled" id="tm_off_en" value="1">
                                <label class="form-check-label fw-bold" for="tm_off_en">Enable Offline Classroom Mode</label>
                            </div>
                            <label class="form-label small">Offline Dates / Days</label>
                            <input type="text" name="offline_dates" id="tm_off_dates" class="form-control form-control-sm mb-2" placeholder="e.g., Weekend / Vacation Batch">
                            <div class="row g-2">
                                <div class="col-6">
                                    <label class="form-label small">Batch 1 Seats</label>
                                    <input type="number" name="offline_batch1_seats" id="tm_b1_seats" class="form-control form-control-sm" value="20">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small">Batch 1 Status</label>
                                    <select name="offline_batch1_status" id="tm_b1_status" class="form-select form-select-sm">
                                        <option value="open">Open</option>
                                        <option value="closed">Closed</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small">Batch 2 Seats</label>
                                    <input type="number" name="offline_batch2_seats" id="tm_b2_seats" class="form-control form-control-sm" value="20">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small">Batch 2 Status</label>
                                    <select name="offline_batch2_status" id="tm_b2_status" class="form-select form-select-sm">
                                        <option value="open">Open</option>
                                        <option value="closed">Closed</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary fw-semibold">Save Tuition Subject</button>
            </div>
        </form>
    </div>
</div>

<!-- Add / Edit Fee Package Modal -->
<div class="modal fade" id="pkgModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <input type="hidden" name="action" value="save_package">
            <input type="hidden" name="id" id="pm_id" value="0">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="pkgModalTitle">Add Tuition Fee Package</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Mode</label>
                        <select name="mode" id="pm_mode" class="form-select">
                            <option value="online">Online</option>
                            <option value="offline">Offline</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Amount (₹ per student)</label>
                        <input type="number" name="amount" id="pm_amount" class="form-control" required value="499">
                    </div>
                    <div class="col-12">
                        <label class="form-label small fw-semibold">Package Label</label>
                        <input type="text" name="label" id="pm_label" class="form-control" required placeholder="e.g., TUITION + INTERNSHIP CERTIFICATE">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Required Subjects</label>
                        <input type="number" name="subject_count" id="pm_subj" class="form-control" value="0" min="0" title="0 = Any subject count, 1 = Single, 2 = Any 2, 3 = All 3">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Min Team Size</label>
                        <input type="number" name="min_team_size" id="pm_min" class="form-control" value="1">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold">Sort Order</label>
                        <input type="number" name="sort_order" id="pm_sort" class="form-control" value="10">
                    </div>
                    <div class="col-12 mt-2 d-flex gap-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="includes_internship" id="pm_intern" value="1">
                            <label class="form-check-label small fw-semibold" for="pm_intern">Includes Internship Certificate (Uses +Internship WA link)</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="is_active" id="pm_active" value="1" checked>
                            <label class="form-check-label small fw-semibold" for="pm_active">Active Package</label>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary fw-semibold">Save Package</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
const topicModal = new bootstrap.Modal(document.getElementById('topicModal'));
const pkgModal = new bootstrap.Modal(document.getElementById('pkgModal'));

function openTopicModal(t) {
    document.getElementById('topicModalTitle').textContent = t ? 'Edit Tuition Subject' : 'Add Tuition Subject';
    document.getElementById('tm_id').value = t ? t.id : 0;
    document.getElementById('tm_name').value = t ? (t.topic_name || '') : '';
    const grpSel = document.getElementById('tm_group');
    const rawGrp = t ? (t.program_group || '1) S1 TUITION') : '1) S1 TUITION';
    if (![...grpSel.options].some(o => o.value === rawGrp) && rawGrp) {
        grpSel.add(new Option(rawGrp, rawGrp));
    }
    grpSel.value = rawGrp;
    document.getElementById('tm_details').value = t ? (t.details || '') : '';
    document.getElementById('tm_sort').value = t ? (t.sort_order || 100) : 100;
    document.getElementById('tm_allow_tuition').checked = t ? Number(t.allow_tuition_only ?? 1) === 1 : true;
    document.getElementById('tm_fee_tuition').value = t ? (t.tuition_only_fee ?? 0) : 0;
    document.getElementById('tm_allow_intern').checked = t ? (Number(t.allow_internship ?? 0) === 1 || !!(t.whatsapp_link_internship || '').trim()) : false;
    document.getElementById('tm_fee_intern').value = t ? (t.tuition_internship_fee > 0 ? t.tuition_internship_fee : 699) : 699;
    document.getElementById('tm_wa').value = t ? (t.whatsapp_link || '') : '';
    document.getElementById('tm_wa_intern').value = t ? (t.whatsapp_link_internship || '') : '';
    toggleTopicOptionInputs();
    document.getElementById('tm_poster_b64').value = '';
    document.getElementById('tm_poster_file').value = '';
    document.getElementById('tm_clear_poster').checked = false;
    const pWrap = document.getElementById('tm_poster_preview_wrap');
    const pImg = document.getElementById('tm_poster_preview');
    if (t && (t.poster_data || Number(t.has_poster) === 1)) {
        pImg.src = t.poster_data ? t.poster_data : (`../poster.php?type=tuition_topic&id=${Number(t.id)}&v=${Number(t.poster_ver || 0)}`);
        pWrap.classList.remove('d-none');
    } else {
        pImg.src = '';
        pWrap.classList.add('d-none');
    }
    document.getElementById('tm_on_en').checked = t ? Number(t.online_enabled) === 1 : true;
    document.getElementById('tm_on_dates').value = t ? (t.online_dates || '') : '';
    document.getElementById('tm_on_seats').value = t ? (t.online_seats ?? 40) : 40;
    document.getElementById('tm_on_status').value = t ? (t.online_status || 'open') : 'open';
    document.getElementById('tm_off_en').checked = t ? Number(t.offline_enabled) === 1 : false;
    document.getElementById('tm_off_dates').value = t ? (t.offline_dates || '') : '';
    document.getElementById('tm_b1_seats').value = t ? (t.offline_batch1_seats ?? 20) : 20;
    document.getElementById('tm_b1_status').value = t ? (t.offline_batch1_status || 'open') : 'open';
    document.getElementById('tm_b2_seats').value = t ? (t.offline_batch2_seats ?? 20) : 20;
    document.getElementById('tm_b2_status').value = t ? (t.offline_batch2_status || 'open') : 'open';
    topicModal.show();
}

function onGroupPresetChange() {
    if (Number(document.getElementById('tm_id').value || 0) > 0) return;
    const val = (document.getElementById('tm_group').value || '').toUpperCase();
    if (val.includes('S2')) {
        document.getElementById('tm_allow_tuition').checked = true;
        document.getElementById('tm_fee_tuition').value = 499;
        document.getElementById('tm_allow_intern').checked = true;
        document.getElementById('tm_fee_intern').value = 699;
    } else if (val.includes('S1')) {
        document.getElementById('tm_allow_tuition').checked = true;
        document.getElementById('tm_fee_tuition').value = 199;
        document.getElementById('tm_allow_intern').checked = false;
    }
    toggleTopicOptionInputs();
}

function toggleTopicOptionInputs() {
    const tOn = document.getElementById('tm_allow_tuition').checked;
    const iOn = document.getElementById('tm_allow_intern').checked;
    const tWrap = document.getElementById('tm_wa_wrap');
    const iWrap = document.getElementById('tm_wa_intern_wrap');
    const tInp = document.getElementById('tm_wa');
    const tFee = document.getElementById('tm_fee_tuition');
    const iInp = document.getElementById('tm_wa_intern');
    const iFee = document.getElementById('tm_fee_intern');
    tWrap.classList.toggle('d-none', !tOn);
    tInp.disabled = !tOn;
    tFee.disabled = !tOn;
    iWrap.classList.toggle('d-none', !iOn);
    iInp.disabled = !iOn;
    iFee.disabled = !iOn;
}

function compressTopicPoster(input) {
    const file = input.files && input.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = function (ev) {
        const img = new Image();
        img.onload = function () {
            const maxDim = 900;
            let w = img.width, h = img.height;
            if (w > maxDim || h > maxDim) {
                const ratio = Math.min(maxDim / w, maxDim / h);
                w = Math.round(w * ratio);
                h = Math.round(h * ratio);
            }
            const c = document.createElement('canvas');
            c.width = w; c.height = h;
            c.getContext('2d').drawImage(img, 0, 0, w, h);
            const dataUrl = c.toDataURL('image/jpeg', 0.72);
            document.getElementById('tm_poster_b64').value = dataUrl;
            document.getElementById('tm_poster_preview').src = dataUrl;
            document.getElementById('tm_poster_preview_wrap').classList.remove('d-none');
        };
        img.src = ev.target.result;
    };
    reader.readAsDataURL(file);
}

function openPkgModal(p) {
    document.getElementById('pkgModalTitle').textContent = p ? 'Edit Fee Package' : 'Add Tuition Fee Package';
    document.getElementById('pm_id').value = p ? p.id : 0;
    document.getElementById('pm_mode').value = p ? (p.mode || 'online') : 'online';
    document.getElementById('pm_amount').value = p ? (p.amount || 499) : 499;
    document.getElementById('pm_label').value = p ? (p.label || '') : '';
    document.getElementById('pm_subj').value = p ? (p.subject_count ?? 0) : 0;
    document.getElementById('pm_intern').checked = p ? Number(p.includes_internship) === 1 : false;
    document.getElementById('pm_min').value = p ? (p.min_team_size || 1) : 1;
    document.getElementById('pm_sort').value = p ? (p.sort_order || 10) : 10;
    document.getElementById('pm_active').checked = p ? Number(p.is_active) === 1 : true;
    pkgModal.show();
}

function filterLiveRows() {
    const q = (document.getElementById('liveSearchInput')?.value || '').trim().toLowerCase();
    document.querySelectorAll('#liveSheetTable tbody tr.live-reg-row').forEach(tr => {
        const text = tr.textContent.toLowerCase();
        tr.style.display = (!q || text.includes(q)) ? '' : 'none';
    });
}

function copyReadyGasCode() {
    const code = document.getElementById('readyGasCodePre').textContent;
    navigator.clipboard.writeText(code).then(() => {
        const btn = document.getElementById('copyGasBtn');
        btn.innerHTML = '<i class="fas fa-check me-1"></i> Copied TuitionCode.gs!';
        setTimeout(() => {
            btn.innerHTML = '<i class="fas fa-copy me-1"></i> Copy Ready TuitionCode.gs (With Your Secret)';
        }, 2500);
    });
}

let currentAdminTab = <?php echo json_encode($activeTab); ?>;
function switchAdminTab(tab) {
    if (!tab) return;
    currentAdminTab = tab;
    document.querySelectorAll('#adminTabNav .nav-link').forEach(btn => {
        btn.classList.toggle('active', btn.getAttribute('data-tab') === tab);
    });
    ['topics', 'sheets', 'enquiries', 'settings'].forEach(name => {
        const pane = document.getElementById('tab-pane-' + name);
        if (pane) pane.classList.toggle('d-none', name !== tab);
    });
    const refBtn = document.getElementById('adminRefreshBtn');
    if (refBtn) refBtn.href = '?tab=' + encodeURIComponent(tab) + '&refresh=1';
    if (window.history && window.history.replaceState) {
        const u = new URL(window.location.href);
        u.searchParams.set('tab', tab);
        window.history.replaceState(null, '', u.toString());
    }
}

document.addEventListener('submit', function (ev) {
    const form = ev.target;
    if (!form || form.method.toLowerCase() !== 'post') return;
    if (!form.querySelector('input[name="tab"]')) {
        const hiddenTab = document.createElement('input');
        hiddenTab.type = 'hidden';
        hiddenTab.name = 'tab';
        hiddenTab.value = currentAdminTab;
        form.appendChild(hiddenTab);
    }
    const submitter = ev.submitter || form.querySelector('button[type="submit"]');
    if (submitter && !submitter.dataset.noSpinner) {
        if (submitter.name && submitter.value && !form.querySelector('input[type="hidden"][name="' + CSS.escape(submitter.name) + '"]')) {
            const h = document.createElement('input');
            h.type = 'hidden';
            h.name = submitter.name;
            h.value = submitter.value;
            form.appendChild(h);
        }
        setTimeout(() => {
            submitter.disabled = true;
            submitter.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Processing...';
        }, 0);
    }
});
</script>
</body>
</html>
