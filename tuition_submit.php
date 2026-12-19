<?php
/**
 * Retechnox Online & Offline Tuition Registration Endpoint
 * - Validates student details, tuition topic selection, batch seats, fee package, team members, and payment screenshot
 * - Enforces duplicate prevention via short hashes in tut_dedup_keys
 * - Atomically deducts open seats inside a DB transaction (FOR UPDATE)
 * - Writes registration payload to tut_temp_queue, triggers non-blocking Drive/Excel sync (sync_tut_worker.php)
 * - Automatically cleans tut_temp_queue row upon Google Apps Script acknowledgement
 */

header('Content-Type: application/json; charset=utf-8');
date_default_timezone_set('Asia/Kolkata');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

require_once __DIR__ . '/includes/tut_system.php';

function jsonFail(string $msg, int $code = 400): void
{
    http_response_code($code);
    echo json_encode(['ok' => false, 'error' => $msg]);
    exit;
}

$rawInput = file_get_contents('php://input');
$data = json_decode((string)$rawInput, true);
if (!is_array($data)) {
    $data = $_POST;
}
if (!is_array($data) || empty($data)) {
    jsonFail('Invalid or empty form submission.');
}

$pdo = include __DIR__ . '/db.php';
rtxTutEnsureSchema($pdo);
$settings = rtxTutGetSettings($pdo);

// Collect & sanitize student inputs
$studentName = trim((string)($data['student_name'] ?? ''));
$collegeName = trim((string)($data['college_name'] ?? ''));
$whatsappRaw = preg_replace('/\s+/', '', trim((string)($data['whatsapp_number'] ?? '')));
$semester = trim((string)($data['semester'] ?? ''));
$branch = trim((string)($data['branch'] ?? ''));
$email = trim((string)($data['email'] ?? ''));
$mode = strtolower(trim((string)($data['mode'] ?? 'online'))); // online | offline | group_enquiry
$topicId = (int)($data['topic_id'] ?? 0);
$offlineBatch = trim((string)($data['offline_batch'] ?? '')); // Batch 1 | Batch 2
$packageId = (int)($data['package_id'] ?? 0);
$teamSize = max(1, min(100, (int)($data['team_size'] ?? 1)));
$transactionId = strtoupper(trim((string)($data['transaction_id'] ?? '')));
$instaFollowed = !empty($data['insta_followed']);
$referralNote = trim((string)($data['referral_note'] ?? ''));
$screenshotBase64 = trim((string)($data['screenshot_base64'] ?? ''));
$legacyTutId = (int)($data['legacy_tut_id'] ?? 0);
$teamMembersRaw = $data['team_members'] ?? [];
$teamMembers = [];
if (is_array($teamMembersRaw)) {
    foreach ($teamMembersRaw as $tm) {
        if (!is_array($tm)) {
            continue;
        }
        $mName = trim((string)($tm['name'] ?? ''));
        $mCol = trim((string)($tm['college'] ?? ''));
        if ($mName !== '' || $mCol !== '') {
            $teamMembers[] = ['name' => $mName, 'college' => $mCol];
        }
    }
}

$isLargeGroupEnquiry = ($mode === 'group_enquiry' || $teamSize > 15);
$effectiveMode = $isLargeGroupEnquiry ? 'offline' : ($mode === 'offline' ? 'offline' : 'online');

if (strlen($studentName) < 2) {
    jsonFail('Please enter the lead student full name.');
}
if (strlen($collegeName) < 2) {
    jsonFail('Please enter your college or institution name.');
}
if (!preg_match('/^\+?[0-9]{10,15}$/', $whatsappRaw)) {
    jsonFail('Please enter a valid 10-digit WhatsApp number.');
}
if ($semester === '' || $branch === '') {
    jsonFail('Please select your semester / class and branch.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonFail('Please enter a valid email address.');
}

// Lookup tuition topic
if ($topicId <= 0) {
    jsonFail('Please select a valid tuition subject / program.');
}

$stmtTopic = $pdo->prepare("SELECT * FROM tut_topics WHERE id = ? LIMIT 1");
$stmtTopic->execute([$topicId]);
$topicRow = $stmtTopic->fetch(PDO::FETCH_ASSOC);
if (!$topicRow) {
    jsonFail('Selected tuition topic could not be found.');
}

// Handle 20+ Team Group Enquiry Mode without payment / seat deduction
if ($isLargeGroupEnquiry) {
    $preferredDates = trim((string)($data['preferred_dates'] ?? ($topicRow['offline_dates'] ?: $topicRow['online_dates'])));
    $regId = 'RTX-TUTGRP-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
    $dedupHash = hash('sha256', 'tut_grp|' . strtolower($email) . '|' . $whatsappRaw . '|' . $topicId . '|' . date('Y-m-d'));

    try {
        $pdo->prepare("INSERT INTO tut_dedup_keys (dedup_hash, reg_id) VALUES (?, ?)")->execute([$dedupHash, $regId]);
    } catch (Throwable $e) {
        jsonFail('A tuition group enquiry with this contact for today was already submitted.');
    }

    $batchTypeLabel = 'Group Tuition Enquiry (20+ Students)';
    $notes = trim((string)($data['group_notes'] ?? $referralNote));

    $insGrp = $pdo->prepare("
        INSERT INTO tut_group_enquiries
        (reg_id, student_name, college_name, whatsapp_number, email, team_size, preferred_topic, preferred_dates, batch_type, notes)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $insGrp->execute([
        $regId, $studentName, $collegeName, $whatsappRaw, $email,
        max(16, $teamSize), $topicRow['topic_name'], $preferredDates, $batchTypeLabel, $notes
    ]);

    if (empty($teamMembers)) {
        $teamMembers = [['name' => $studentName, 'college' => $collegeName]];
    }

    $payload = [
        'reg_id' => $regId,
        'submitted_at' => date('Y-m-d H:i:s'),
        'student_name' => $studentName,
        'college_name' => $collegeName,
        'whatsapp_number' => $whatsappRaw,
        'semester' => $semester,
        'branch' => $branch,
        'email' => $email,
        'mode' => 'group_enquiry',
        'mode_label' => 'Group Tuition Enquiry (20+ Members)',
        'topic_id' => (int)$topicRow['id'],
        'topic_name' => (string)$topicRow['topic_name'],
        'selected_dates' => $preferredDates,
        'offline_batch' => 'Custom Group Schedule',
        'package_id' => 0,
        'package_label' => 'Custom Group Tuition Batch Request',
        'fee_per_student' => 0,
        'team_size' => max(16, $teamSize),
        'team_members' => $teamMembers,
        'insta_followed' => false,
        'insta_discount' => 0,
        'total_payable' => 0,
        'transaction_id' => 'GROUP-ENQUIRY',
        'referral_note' => $notes,
        'status' => 'Group Enquiry (Pending Coordinator Call)',
        'is_group_enquiry' => true,
        'screenshot_base64' => '',
    ];

    $qStmt = $pdo->prepare("INSERT INTO tut_temp_queue (reg_id, dedup_hash, payload_json) VALUES (?, ?, ?)");
    $qStmt->execute([$regId, $dedupHash, json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
    $queueId = (int)$pdo->lastInsertId();

    $syncState = 'queued';
    if (!rtxTutSpawnBackgroundSync($queueId)) {
        $rowQ = $pdo->query("SELECT * FROM tut_temp_queue WHERE id = " . $queueId)->fetch(PDO::FETCH_ASSOC);
        if ($rowQ) {
            $syncRes = rtxTutSyncQueueRow($pdo, $rowQ);
            $syncState = !empty($syncRes['ok']) ? 'synced' : 'queued_retry';
        }
    }

    rtxCacheInvalidate('admin_tut_snapshot');

    echo json_encode([
        'ok' => true,
        'is_group_enquiry' => true,
        'reg_id' => $regId,
        'topic_name' => $topicRow['topic_name'],
        'whatsapp_link' => (string)($topicRow['whatsapp_link'] ?? ''),
        'sync_state' => $syncState,
        'support_whatsapp' => (string)($settings['support_whatsapp'] ?? '+91 6238795437'),
    ]);
    exit;
}

// Validate standard online/offline tuition registration (1 to 15 members)
if ($teamSize > 15) {
    jsonFail('For more than 15 students, please select the 20+ Group Tuition Batch Enquiry option.');
}

// Validate all team member names & colleges (Lead + Additional Members)
if (count($teamMembers) < $teamSize) {
    jsonFail("Please enter the Full Name and College Name for all {$teamSize} students.");
}
$teamMembers = array_slice($teamMembers, 0, $teamSize);
$teamMembers[0] = ['name' => $studentName, 'college' => $collegeName];
foreach ($teamMembers as $idx => $tm) {
    if (strlen($tm['name']) < 2 || strlen($tm['college']) < 2) {
        $num = $idx + 1;
        jsonFail("Please provide valid Full Name and College Name for Student #{$num}.");
    }
}

$stmtPkg = $pdo->prepare("SELECT * FROM tut_fee_packages WHERE id = ? AND is_active = 1 LIMIT 1");
$stmtPkg->execute([$packageId]);
$pkgRow = $stmtPkg->fetch(PDO::FETCH_ASSOC);
if (!$pkgRow || strtolower((string)$pkgRow['mode']) !== $effectiveMode) {
    jsonFail('Please select a valid tuition fee package matching your chosen mode.');
}
if ($teamSize < (int)$pkgRow['min_team_size']) {
    jsonFail('This package requires a minimum team size of ' . (int)$pkgRow['min_team_size'] . ' students.');
}

if (strlen($transactionId) < 5) {
    jsonFail('Please enter a valid UPI / Bank Transaction ID.');
}
if ($screenshotBase64 === '' || strpos($screenshotBase64, 'data:image/') !== 0) {
    jsonFail('Please upload your payment screenshot before submitting.');
}
if (strlen($screenshotBase64) > 2800000) {
    jsonFail('Screenshot file is too large even after compression. Please upload an image under 2 MB.');
}

// Compute fees accurately server-side
$feePerStudent = (int)$pkgRow['amount'];
$instaUnitDiscount = max(0, (int)($settings['insta_discount_amount'] ?? 40));
$instaDiscountTotal = $instaFollowed ? ($instaUnitDiscount * $teamSize) : 0;
$totalPayable = max(0, ($feePerStudent * $teamSize) - $instaDiscountTotal);

$selectedDates = $effectiveMode === 'online'
    ? (string)$topicRow['online_dates']
    : (string)$topicRow['offline_dates'];

$batchCol = '';
if ($effectiveMode === 'offline') {
    if ($offlineBatch !== 'Batch 1' && $offlineBatch !== 'Batch 2') {
        jsonFail('Please select Batch 1 or Batch 2 for offline classroom tuition.');
    }
    $batchCol = ($offlineBatch === 'Batch 1') ? 'offline_batch1' : 'offline_batch2';
} else {
    $offlineBatch = 'N/A (Online)';
}

// Dedup protection on Transaction ID AND student identity + topic + mode + batch
$txHash = hash('sha256', 'tut_tx|' . $transactionId);
$stuHash = hash('sha256', 'tut_stu|' . strtolower($email) . '|' . $whatsappRaw . '|' . $topicId . '|' . $effectiveMode . '|' . $offlineBatch);

$regId = 'RTX-TUT-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));

try {
    $pdo->beginTransaction();

    $chk = $pdo->prepare("SELECT reg_id FROM tut_dedup_keys WHERE dedup_hash IN (?, ?) LIMIT 1");
    $chk->execute([$txHash, $stuHash]);
    $dup = $chk->fetch(PDO::FETCH_ASSOC);
    if ($dup) {
        $pdo->rollBack();
        jsonFail('Duplicate registration detected! Either this Transaction ID was already used or you have already registered for this tuition & batch (Ref: ' . $dup['reg_id'] . ').', 409);
    }

    // Lock the selected tuition topic row and deduct exact seats
    $lockStmt = $pdo->prepare("SELECT * FROM tut_topics WHERE id = ? FOR UPDATE");
    $lockStmt->execute([$topicId]);
    $locked = $lockStmt->fetch(PDO::FETCH_ASSOC);
    if (!$locked) {
        $pdo->rollBack();
        jsonFail('Tuition topic no longer exists.');
    }

    if ($effectiveMode === 'online') {
        if ((int)$locked['online_enabled'] !== 1 || $locked['online_status'] !== 'open') {
            $pdo->rollBack();
            jsonFail('Online tuition registration for "' . $locked['topic_name'] . '" is currently closed.');
        }
        $avail = (int)$locked['online_seats'];
        if ($avail < $teamSize) {
            $pdo->rollBack();
            jsonFail("Only {$avail} online seat(s) left for \"{$locked['topic_name']}\". Please adjust team size or pick another tuition.");
        }
        $newSeats = $avail - $teamSize;
        $newStatus = ($newSeats <= 0) ? 'closed' : 'open';
        $pdo->prepare("UPDATE tut_topics SET online_seats = ?, online_status = ? WHERE id = ?")
            ->execute([$newSeats, $newStatus, $topicId]);
    } else {
        if ((int)$locked['offline_enabled'] !== 1) {
            $pdo->rollBack();
            jsonFail('Offline classroom tuition is currently not available for "' . $locked['topic_name'] . '".');
        }
        $seatKey = $batchCol . '_seats';
        $statusKey = $batchCol . '_status';
        if ($locked[$statusKey] !== 'open') {
            $pdo->rollBack();
            jsonFail("{$offlineBatch} for \"{$locked['topic_name']}\" is currently closed. Please select the other batch.");
        }
        $avail = (int)$locked[$seatKey];
        if ($avail < $teamSize) {
            $pdo->rollBack();
            jsonFail("Only {$avail} seat(s) remaining in {$offlineBatch} for \"{$locked['topic_name']}\".");
        }
        $newSeats = $avail - $teamSize;
        $newStatus = ($newSeats <= 0) ? 'closed' : 'open';
        $pdo->prepare("UPDATE tut_topics SET {$seatKey} = ?, {$statusKey} = ? WHERE id = ?")
            ->execute([$newSeats, $newStatus, $topicId]);
    }

    // Insert deduplication hashes
    $insDedup = $pdo->prepare("INSERT INTO tut_dedup_keys (dedup_hash, reg_id) VALUES (?, ?)");
    $insDedup->execute([$txHash, $regId]);
    $insDedup->execute([$stuHash, $regId]);

    // If team size is 8 to 15, also log in group enquiries overview for team coordination
    if ($teamSize >= 8) {
        $pdo->prepare("
            INSERT INTO tut_group_enquiries
            (reg_id, student_name, college_name, whatsapp_number, email, team_size, preferred_topic, preferred_dates, batch_type, notes, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'confirmed')
        ")->execute([
            $regId, $studentName, $collegeName, $whatsappRaw, $email,
            $teamSize, $locked['topic_name'], $selectedDates,
            strtoupper($effectiveMode) . ' (' . $offlineBatch . ')',
            'Paid tuition group registration via online form.'
        ]);
    }

    // Build payload to sync into Google Drive & Excel Sheets
    $payload = [
        'reg_id' => $regId,
        'submitted_at' => date('Y-m-d H:i:s'),
        'student_name' => $studentName,
        'college_name' => $collegeName,
        'whatsapp_number' => $whatsappRaw,
        'semester' => $semester,
        'branch' => $branch,
        'email' => $email,
        'mode' => $effectiveMode,
        'mode_label' => ($effectiveMode === 'online' ? 'Online Tuition (Live + Recorded)' : 'Offline Classroom Tuition (' . ($settings['offline_location'] ?? 'Ernakulam') . ')'),
        'topic_id' => (int)$locked['id'],
        'topic_name' => (string)$locked['topic_name'],
        'selected_dates' => $selectedDates,
        'offline_batch' => $offlineBatch,
        'package_id' => (int)$pkgRow['id'],
        'package_label' => (string)$pkgRow['label'],
        'fee_per_student' => $feePerStudent,
        'team_size' => $teamSize,
        'team_members' => $teamMembers,
        'insta_followed' => $instaFollowed,
        'insta_discount' => $instaDiscountTotal,
        'total_payable' => $totalPayable,
        'transaction_id' => $transactionId,
        'referral_note' => $referralNote,
        'status' => 'Pending Verification',
        'is_group_enquiry' => ($teamSize >= 8),
        'legacy_tut_id' => $legacyTutId,
        'screenshot_base64' => $screenshotBase64,
    ];

    $qStmt = $pdo->prepare("INSERT INTO tut_temp_queue (reg_id, dedup_hash, payload_json) VALUES (?, ?, ?)");
    $qStmt->execute([$regId, $txHash, json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
    $queueId = (int)$pdo->lastInsertId();

    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    jsonFail('Could not save tuition registration: ' . $e->getMessage(), 500);
}

// Clear cached public tuition bundle & snapshot so seat counters update immediately
rtxCacheInvalidate('tut_public_bundle');
rtxCacheInvalidate('admin_tut_snapshot');
rtxCacheInvalidate('all_tuitions');

// Fire background worker immediately so Google Drive/Excel sync happens asynchronously; fallback synchronously
$syncState = 'queued';
if (!rtxTutSpawnBackgroundSync($queueId)) {
    try {
        $rowQ = $pdo->query("SELECT * FROM tut_temp_queue WHERE id = " . $queueId)->fetch(PDO::FETCH_ASSOC);
        if ($rowQ) {
            $syncRes = rtxTutSyncQueueRow($pdo, $rowQ);
            $syncState = !empty($syncRes['ok']) ? 'synced' : 'queued_retry';
        }
    } catch (Throwable $e) {
        $syncState = 'queued_retry';
    }
}

echo json_encode([
    'ok' => true,
    'is_group_enquiry' => false,
    'reg_id' => $regId,
    'topic_name' => (string)$topicRow['topic_name'],
    'mode_label' => ($effectiveMode === 'online' ? 'Online Tuition' : 'Offline Tuition (' . $offlineBatch . ')'),
    'selected_dates' => $selectedDates,
    'package_label' => (string)$pkgRow['label'],
    'team_size' => $teamSize,
    'team_members' => $teamMembers,
    'total_payable' => $totalPayable,
    'whatsapp_link' => (string)($topicRow['whatsapp_link'] ?? ''),
    'whatsapp_instruction' => (string)($settings['whatsapp_instruction'] ?? ''),
    'support_whatsapp' => (string)($settings['support_whatsapp'] ?? '+91 6238795437'),
    'sync_state' => $syncState,
]);
