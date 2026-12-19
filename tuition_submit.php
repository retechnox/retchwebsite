<?php
/**
 * Retechnox Online & Offline Tuition Registration Endpoint
 * - Supports multiple subject selection (or "Other" custom tuition), program tiers (Tuition Only /
 *   Tuition + Internship Certificate / Single / Any 2 / Combo All 3), and Referral Code + Comments
 * - Automatically uppercases student & college names for certificate printing
 * - Enforces duplicate prevention via short hashes in tut_dedup_keys
 * - Atomically deducts open seats inside a DB transaction (FOR UPDATE) across all selected topics
 * - Writes payload to tut_temp_queue and triggers Google Drive/Excel sync (sync_tut_worker.php)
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

function rtxTutUpper(string $val): string
{
    $trimmed = trim($val);
    return function_exists('mb_strtoupper') ? mb_strtoupper($trimmed, 'UTF-8') : strtoupper($trimmed);
}

function rtxTutRespondFastAndSync(PDO $pdo, array $responsePayload, int $queueId, bool $refreshPublicBundle = false): void
{
    ignore_user_abort(true);
    if (function_exists('set_time_limit')) {
        @set_time_limit(45);
    }
    $json = (string)json_encode($responsePayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if (function_exists('apache_setenv')) {
        @apache_setenv('no-gzip', '1');
    }
    @ini_set('zlib.output_compression', '0');
    while (ob_get_level() > 0) {
        @ob_end_clean();
    }
    header('Connection: close');
    header('Content-Length: ' . strlen($json));
    echo $json;
    if (function_exists('fastcgi_finish_request')) {
        @fastcgi_finish_request();
    } else {
        @flush();
    }

    if (!rtxTutSpawnBackgroundSync($queueId)) {
        try {
            $stmtQ = $pdo->prepare("SELECT * FROM tut_temp_queue WHERE id = ? LIMIT 1");
            $stmtQ->execute([$queueId]);
            $rowQ = $stmtQ->fetch(PDO::FETCH_ASSOC);
            if ($rowQ) {
                rtxTutSyncQueueRow($pdo, $rowQ);
            }
        } catch (Throwable $e) {}
    }
    if ($refreshPublicBundle) {
        try {
            rtxTutGetPublicData($pdo, true);
        } catch (Throwable $e) {}
    }
    rtxCacheInvalidate('admin_tut_snapshot');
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

// Collect & sanitize student inputs (Uppercase student & college names for certificate printing)
$studentName = rtxTutUpper((string)($data['student_name'] ?? ''));
$collegeName = rtxTutUpper((string)($data['college_name'] ?? ''));
$whatsappRaw = preg_replace('/\s+/', '', trim((string)($data['whatsapp_number'] ?? '')));
$semester = trim((string)($data['semester'] ?? ''));
$branch = trim((string)($data['branch'] ?? ''));
$email = trim((string)($data['email'] ?? ''));
$mode = strtolower(trim((string)($data['mode'] ?? 'online'))); // online | offline | group_enquiry

// Multiple tuition topic IDs + optional "Other" custom tuition
$topicIdsRaw = $data['topic_ids'] ?? [];
if (!is_array($topicIdsRaw)) {
    $topicIdsRaw = [];
}
$singleTopicId = (int)($data['topic_id'] ?? 0);
if ($singleTopicId > 0 && !in_array($singleTopicId, $topicIdsRaw, true)) {
    $topicIdsRaw[] = $singleTopicId;
}
$topicIds = [];
foreach ($topicIdsRaw as $tid) {
    $iv = (int)$tid;
    if ($iv > 0 && !in_array($iv, $topicIds, true)) {
        $topicIds[] = $iv;
    }
}
$otherTuition = trim((string)($data['other_tuition'] ?? ''));
$s2Selected = !empty($data['s2_selected']);
$s2TopicId = (int)($data['s2_topic_id'] ?? 0);
$s2Option = trim((string)($data['s2_option'] ?? 'tuition_only'));
if ($s2Option !== 'tuition_internship') {
    $s2Option = 'tuition_only';
}
$s2FallbackTitle = trim((string)($data['s2_fallback_title'] ?? ''));

$offlineBatch = trim((string)($data['offline_batch'] ?? '')); // Batch 1 | Batch 2
$packageId = (int)($data['package_id'] ?? 0);
$optionType = trim((string)($data['option_type'] ?? ''));
$teamSize = max(1, min(100, (int)($data['team_size'] ?? 1)));
$transactionId = strtoupper(trim((string)($data['transaction_id'] ?? '')));
$instaFollowed = !empty($data['insta_followed']);
$referralCode = strtoupper(trim((string)($data['referral_code'] ?? '')));
$comments = trim((string)($data['comments'] ?? ($data['referral_note'] ?? '')));
$waProofConfirmed = trim((string)($data['wa_proof_confirmed'] ?? 'YES'));
$screenshotBase64 = trim((string)($data['screenshot_base64'] ?? ''));
$legacyTutId = (int)($data['legacy_tut_id'] ?? 0);

$teamMembersRaw = $data['team_members'] ?? [];
$teamMembers = [];
if (is_array($teamMembersRaw)) {
    foreach ($teamMembersRaw as $tm) {
        if (!is_array($tm)) {
            continue;
        }
        $mName = rtxTutUpper((string)($tm['name'] ?? ''));
        $mCol = rtxTutUpper((string)($tm['college'] ?? ''));
        if ($mName !== '' || $mCol !== '') {
            $teamMembers[] = ['name' => $mName, 'college' => $mCol];
        }
    }
}

$isLargeGroupEnquiry = ($mode === 'group_enquiry' || $teamSize > 15);
$effectiveMode = $isLargeGroupEnquiry ? 'offline' : ($mode === 'offline' ? 'offline' : 'online');

if (strlen($studentName) < 2) {
    jsonFail('Please enter your full name in CAPITAL LETTERS for the certificate.');
}
if (strlen($collegeName) < 2) {
    jsonFail('Please enter your college name in CAPITAL LETTERS for the certificate.');
}
if (!preg_match('/^\+?[0-9]{10,15}$/', $whatsappRaw)) {
    jsonFail('Please enter a valid 10-digit WhatsApp number.');
}
if ($semester === '' || $branch === '') {
    jsonFail('Please select your semester and branch.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonFail('Please enter a valid email address (Mail ID).');
}

if (empty($topicIds) && !$s2Selected && $otherTuition === '') {
    jsonFail('Please select at least one subject in 1) S1 Tuition or choose an option in 2) S2 Tuition.');
}

$topicRows = [];
if (!empty($topicIds)) {
    $ph = implode(',', array_fill(0, count($topicIds), '?'));
    $stmtTopics = $pdo->prepare("SELECT * FROM tut_topics WHERE id IN ({$ph}) ORDER BY sort_order ASC, id ASC");
    $stmtTopics->execute($topicIds);
    $topicRows = $stmtTopics->fetchAll(PDO::FETCH_ASSOC);
    if (count($topicRows) !== count($topicIds)) {
        jsonFail('One or more selected tuition subjects could not be found.');
    }
}

$topicNamesList = array_map(static fn(array $r): string => (string)$r['topic_name'], $topicRows);
if ($s2Selected && $s2TopicId <= 0) {
    $s2Title = $s2FallbackTitle !== '' ? $s2FallbackTitle : 'S2 PROGRAMMING IN C - GXEST204 (2024 Scheme)';
    $topicNamesList[] = $s2Title;
}
if ($otherTuition !== '') {
    $topicNamesList[] = 'Other: ' . $otherTuition;
}
$joinedTopicsLabel = implode(', ', $topicNamesList);

$dateParts = [];
foreach ($topicRows as $tr) {
    $d = $effectiveMode === 'online' ? trim((string)$tr['online_dates']) : trim((string)$tr['offline_dates']);
    if ($d !== '' && !in_array($d, $dateParts, true)) {
        $dateParts[] = $d;
    }
}
if ($s2Selected && $s2TopicId <= 0) {
    $dateParts[] = 'Jan 11 - 14';
}
$selectedDates = !empty($dateParts) ? implode(' | ', $dateParts) : 'Flexible / Scheduled';

// Handle 20+ Team Group Enquiry Mode without payment / seat deduction
if ($isLargeGroupEnquiry) {
    $preferredDates = trim((string)($data['preferred_dates'] ?? $selectedDates));
    $regId = 'RTX-TUTGRP-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));
    $dedupHash = hash('sha256', 'tut_grp|' . strtolower($email) . '|' . $whatsappRaw . '|' . implode(',', $topicIds) . '|' . date('Y-m-d'));

    try {
        $pdo->prepare("INSERT INTO tut_dedup_keys (dedup_hash, reg_id) VALUES (?, ?)")->execute([$dedupHash, $regId]);
    } catch (Throwable $e) {
        jsonFail('A tuition group enquiry with this contact for today was already submitted.');
    }

    $batchTypeLabel = 'Group Tuition Enquiry (20+ Students)';
    $notesParts = [];
    if (!empty($data['group_notes'])) $notesParts[] = trim((string)$data['group_notes']);
    if ($referralCode !== '') $notesParts[] = 'Ref: ' . $referralCode;
    if ($comments !== '') $notesParts[] = $comments;
    $notes = implode(' | ', $notesParts);

    $insGrp = $pdo->prepare("
        INSERT INTO tut_group_enquiries
        (reg_id, student_name, college_name, whatsapp_number, email, team_size, preferred_topic, preferred_dates, batch_type, notes)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $insGrp->execute([
        $regId, $studentName, $collegeName, $whatsappRaw, $email,
        max(16, $teamSize), $joinedTopicsLabel, $preferredDates, $batchTypeLabel, $notes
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
        'topic_id' => (int)($topicIds[0] ?? 0),
        'topic_names' => $topicNamesList,
        'topic_name' => $joinedTopicsLabel,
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
        'referral_code' => $referralCode,
        'comments' => $notes,
        'status' => 'Group Enquiry (Pending Coordinator Call)',
        'is_group_enquiry' => true,
        'screenshot_base64' => '',
    ];

    $qStmt = $pdo->prepare("INSERT INTO tut_temp_queue (reg_id, dedup_hash, payload_json) VALUES (?, ?, ?)");
    $qStmt->execute([$regId, $dedupHash, json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
    $queueId = (int)$pdo->lastInsertId();

    rtxTutRespondFastAndSync($pdo, [
        'ok' => true,
        'is_group_enquiry' => true,
        'reg_id' => $regId,
        'topic_name' => $joinedTopicsLabel,
        'whatsapp_links' => [],
        'sync_state' => 'queued',
        'support_whatsapp' => (string)($settings['support_whatsapp'] ?? '+91 6238795437'),
    ], $queueId, false);
}

// Validate standard online/offline tuition registration (1 to 15 members)
if ($teamSize > 15) {
    jsonFail('For more than 15 students, please select the 20+ Group Tuition Batch Enquiry option.');
}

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

if ($optionType === 's1_s2_unified') {
    $s1Rows = [];
    $s2Row = null;
    foreach ($topicRows as $tr) {
        if (rtxTutClassifyTopicSection($tr) === 's2') {
            $s2Row = $tr;
        } else {
            $s1Rows[] = $tr;
        }
    }

    $s1Count = count($s1Rows);
    $s1Fee = 0;
    $s1Label = '';
    if ($s1Count === 1) {
        $f = (int)($s1Rows[0]['tuition_only_fee'] ?? 0);
        $s1Fee = $f > 0 ? $f : 199;
        $s1Label = "S1 Single Subject (₹{$s1Fee})";
    } elseif ($s1Count === 2) {
        $s1Fee = 399;
        $s1Label = 'S1 Any 2 Subjects (₹399)';
    } elseif ($s1Count >= 3) {
        $s1Fee = 550 + (max(0, $s1Count - 3) * 199);
        $s1Label = "S1 All {$s1Count} Subjects Combo Offer (₹{$s1Fee})";
    }

    $s2Fee = 0;
    $s2Label = '';
    $wantIntern = false;
    if ($s2Selected || $s2Row !== null) {
        if ($s2Row !== null && $s2Option === 'tuition_internship' && (int)($s2Row['allow_internship'] ?? 0) !== 1) {
            jsonFail('Tuition + Internship is not enabled for the selected S2 subject.');
        }
        if ($s2Option === 'tuition_internship') {
            $s2Fee = ($s2Row !== null && (int)($s2Row['tuition_internship_fee'] ?? 0) > 0)
                ? (int)$s2Row['tuition_internship_fee']
                : 699;
            $s2Label = "S2 Offer Plan - Internship with Certificate + 10 KTU Activity Points (₹{$s2Fee})";
            $wantIntern = true;
        } else {
            $s2Fee = ($s2Row !== null && (int)($s2Row['tuition_only_fee'] ?? 0) > 0)
                ? (int)$s2Row['tuition_only_fee']
                : 499;
            $s2Label = "S2 Basic Plan - Tuition Only (₹{$s2Fee})";
        }
    }

    $otherFee = ($otherTuition !== '' && $s1Count === 0 && !$s2Selected && $s2Row === null) ? 199 : 0;
    $totalUnit = $s1Fee + $s2Fee + $otherFee;
    $planParts = array_filter([$s1Label, $s2Label, ($otherFee > 0 ? 'Custom Tuition (₹199)' : '')]);

    $pkgRow = [
        'id' => 0,
        'mode' => $effectiveMode,
        'label' => implode(' + ', $planParts),
        'amount' => $totalUnit,
        'subject_count' => 0,
        'includes_internship' => $wantIntern ? 1 : 0,
        'min_team_size' => 1,
    ];
} elseif ($packageId === 0 && ($optionType === 'topic_tuition_only' || $optionType === 'topic_tuition_internship') && !empty($topicRows)) {
    $wantIntern = ($optionType === 'topic_tuition_internship');
    $computedFee = 0;
    foreach ($topicRows as $tr) {
        if ($wantIntern) {
            $tIntern = (int)($tr['allow_internship'] ?? 0) === 1;
            $f = $tIntern
                ? ((int)($tr['tuition_internship_fee'] ?? 0) > 0
                    ? (int)$tr['tuition_internship_fee']
                    : ((int)($tr['tuition_only_fee'] ?? 0) > 0 ? (int)$tr['tuition_only_fee'] + 200 : 699))
                : (int)($tr['tuition_only_fee'] ?? 0);
            $computedFee += $f;
        } else {
            $f = (int)($tr['tuition_only_fee'] ?? 0);
            $computedFee += ($f > 0 ? $f : 499);
        }
    }
    $pkgRow = [
        'id' => 0,
        'mode' => $effectiveMode,
        'label' => $wantIntern ? 'Offer Plan - Internship with Certificate + 10 KTU Activity Points' : 'Basic Plan - Tuition Only',
        'amount' => $computedFee,
        'subject_count' => 0,
        'includes_internship' => $wantIntern ? 1 : 0,
        'min_team_size' => 1,
    ];
} else {
    $stmtPkg = $pdo->prepare("SELECT * FROM tut_fee_packages WHERE id = ? AND is_active = 1 LIMIT 1");
    $stmtPkg->execute([$packageId]);
    $pkgRow = $stmtPkg->fetch(PDO::FETCH_ASSOC);
    if (!$pkgRow || strtolower((string)$pkgRow['mode']) !== $effectiveMode) {
        jsonFail('Please select a valid tuition package matching your chosen mode.');
    }
}
if ($teamSize < (int)$pkgRow['min_team_size']) {
    jsonFail('This package requires a minimum team size of ' . (int)$pkgRow['min_team_size'] . ' students.');
}
$includesInternshipPkg = !empty($pkgRow['includes_internship']);
if ($optionType !== 's1_s2_unified' && !empty($topicRows)) {
    $anyAllowIntern = false;
    $anyAllowTuition = ($otherTuition !== '');
    foreach ($topicRows as $tr) {
        if ((int)($tr['allow_internship'] ?? 0) === 1) {
            $anyAllowIntern = true;
        }
        if ((int)($tr['allow_tuition_only'] ?? 1) === 1) {
            $anyAllowTuition = true;
        }
    }
    if ($includesInternshipPkg && !$anyAllowIntern) {
        jsonFail('Selected tuition subject(s) only offer Tuition Only (Internship Certificate is not enabled for them).');
    }
    if (!$includesInternshipPkg && !$anyAllowTuition) {
        jsonFail('Selected tuition subject(s) require the Tuition + Internship Certificate option.');
    }
}

$reqSubCount = (int)($pkgRow['subject_count'] ?? 0);
$selectedCount = count($topicIds) + ($otherTuition !== '' ? 1 : 0);
if ($reqSubCount > 0 && $selectedCount < $reqSubCount) {
    jsonFail("The \"{$pkgRow['label']}\" package requires selecting at least {$reqSubCount} subject(s).");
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

$batchCol = '';
if ($effectiveMode === 'offline') {
    if ($offlineBatch !== 'Batch 1' && $offlineBatch !== 'Batch 2') {
        jsonFail('Please select Batch 1 or Batch 2 for offline classroom tuition.');
    }
    $batchCol = ($offlineBatch === 'Batch 1') ? 'offline_batch1' : 'offline_batch2';
} else {
    $offlineBatch = 'N/A (Online)';
}

// Dedup protection on Transaction ID AND student identity + selected topics + mode + batch
$txHash = hash('sha256', 'tut_tx|' . $transactionId);
$stuHash = hash('sha256', 'tut_stu|' . strtolower($email) . '|' . $whatsappRaw . '|' . implode(',', $topicIds) . '|' . ($s2Selected ? 's2:' . $s2Option : '') . '|' . strtolower($otherTuition) . '|' . $effectiveMode . '|' . $offlineBatch);

$regId = 'RTX-TUT-' . date('ymd') . '-' . strtoupper(bin2hex(random_bytes(2)));

$whatsappLinksOut = [];
$includesInternship = !empty($pkgRow['includes_internship']);

try {
    $pdo->beginTransaction();

    $chk = $pdo->prepare("SELECT reg_id FROM tut_dedup_keys WHERE dedup_hash IN (?, ?) LIMIT 1");
    $chk->execute([$txHash, $stuHash]);
    $dup = $chk->fetch(PDO::FETCH_ASSOC);
    if ($dup) {
        $pdo->rollBack();
        jsonFail('Duplicate registration detected! Either this Transaction ID was already used or you have already registered for this tuition & batch (Ref: ' . $dup['reg_id'] . ').', 409);
    }

    // Lock every selected tuition topic row in order to avoid deadlocks and deduct exact seats
    $lockedTopics = [];
    if (!empty($topicIds)) {
        sort($topicIds);
        $lockStmt = $pdo->prepare("SELECT * FROM tut_topics WHERE id = ? FOR UPDATE");
        foreach ($topicIds as $tid) {
            $lockStmt->execute([$tid]);
            $locked = $lockStmt->fetch(PDO::FETCH_ASSOC);
            if (!$locked) {
                $pdo->rollBack();
                jsonFail('One of the selected tuition topics no longer exists.');
            }
            if ($effectiveMode === 'online') {
                if ((int)$locked['online_enabled'] !== 1 || $locked['online_status'] !== 'open') {
                    $pdo->rollBack();
                    jsonFail('Online tuition registration for "' . $locked['topic_name'] . '" is currently closed.');
                }
                $avail = (int)$locked['online_seats'];
                if ($avail < $teamSize) {
                    $pdo->rollBack();
                    jsonFail("Only {$avail} online seat(s) left for \"{$locked['topic_name']}\". Please adjust team size.");
                }
                $newSeats = $avail - $teamSize;
                $newStatus = ($newSeats <= 0) ? 'closed' : 'open';
                $pdo->prepare("UPDATE tut_topics SET online_seats = ?, online_status = ? WHERE id = ?")
                    ->execute([$newSeats, $newStatus, $tid]);
            } else {
                if ((int)$locked['offline_enabled'] !== 1) {
                    $pdo->rollBack();
                    jsonFail('Offline classroom tuition is not available for "' . $locked['topic_name'] . '".');
                }
                $seatKey = $batchCol . '_seats';
                $statusKey = $batchCol . '_status';
                if ($locked[$statusKey] !== 'open') {
                    $pdo->rollBack();
                    jsonFail("{$offlineBatch} for \"{$locked['topic_name']}\" is currently closed.");
                }
                $avail = (int)$locked[$seatKey];
                if ($avail < $teamSize) {
                    $pdo->rollBack();
                    jsonFail("Only {$avail} seat(s) remaining in {$offlineBatch} for \"{$locked['topic_name']}\".");
                }
                $newSeats = $avail - $teamSize;
                $newStatus = ($newSeats <= 0) ? 'closed' : 'open';
                $pdo->prepare("UPDATE tut_topics SET {$seatKey} = ?, {$statusKey} = ? WHERE id = ?")
                    ->execute([$newSeats, $newStatus, $tid]);
            }
            $lockedTopics[] = $locked;

            // Choose matching WhatsApp group link (Tuition + Internship vs Tuition Only)
            $tuitionLink = trim((string)($locked['whatsapp_link'] ?? ''));
            $internLink = trim((string)($locked['whatsapp_link_internship'] ?? ''));
            $chosenLink = ($includesInternship && $internLink !== '') ? $internLink : $tuitionLink;
            if ($chosenLink !== '') {
                $whatsappLinksOut[] = [
                    'topic' => (string)$locked['topic_name'],
                    'variant' => ($includesInternship && $internLink !== '') ? 'TUITION + INTERNSHIP' : 'TUITION',
                    'url' => $chosenLink,
                ];
            }
        }
    }

    // Insert deduplication hashes
    $insDedup = $pdo->prepare("INSERT INTO tut_dedup_keys (dedup_hash, reg_id) VALUES (?, ?)");
    $insDedup->execute([$txHash, $regId]);
    $insDedup->execute([$stuHash, $regId]);

    // Log 8+ or 10+ group tuition team in tut_group_enquiries for coordinator visibility
    if ($teamSize >= 8) {
        $pdo->prepare("
            INSERT INTO tut_group_enquiries
            (reg_id, student_name, college_name, whatsapp_number, email, team_size, preferred_topic, preferred_dates, batch_type, notes, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'confirmed')
        ")->execute([
            $regId, $studentName, $collegeName, $whatsappRaw, $email,
            $teamSize, $joinedTopicsLabel, $selectedDates,
            strtoupper($effectiveMode) . ' (' . $offlineBatch . ')',
            trim("Paid tuition group ({$teamSize} students). Ref: {$referralCode} {$comments}"),
        ]);
    }

    $topicItems = [];
    $s1FeeAssigned = false;
    foreach ($topicRows as $tr) {
        $sec = rtxTutClassifyTopicSection($tr);
        $d = ($effectiveMode === 'online' ? trim((string)$tr['online_dates']) : trim((string)$tr['offline_dates'])) ?: 'Flexible / Scheduled';
        if ($sec === 's2') {
            $itemPkg = !empty($s2Label) ? $s2Label : (string)$pkgRow['label'];
            $itemFee = isset($s2Fee) ? (int)$s2Fee : $feePerStudent;
        } else {
            $itemPkg = !empty($s1Label) ? $s1Label : (string)$pkgRow['label'];
            $itemFee = !$s1FeeAssigned ? (isset($s1Fee) ? (int)$s1Fee : $feePerStudent) : 0;
            $s1FeeAssigned = true;
        }
        $topicItems[] = [
            'topic_name' => (string)$tr['topic_name'],
            'section' => $sec,
            'dates' => $d,
            'package_label' => $itemPkg,
            'section_fee' => $itemFee,
        ];
    }
    if ($s2Selected && $s2TopicId <= 0) {
        $topicItems[] = [
            'topic_name' => ($s2FallbackTitle !== '' ? $s2FallbackTitle : 'S2 PROGRAMMING IN C - GXEST204 (2024 Scheme)'),
            'section' => 's2',
            'dates' => 'Jan 11 - 14',
            'package_label' => !empty($s2Label) ? $s2Label : (string)$pkgRow['label'],
            'section_fee' => isset($s2Fee) ? (int)$s2Fee : $feePerStudent,
        ];
    }
    if ($otherTuition !== '') {
        $topicItems[] = [
            'topic_name' => 'Other: ' . $otherTuition,
            'section' => 's1',
            'dates' => $selectedDates,
            'package_label' => !empty($s1Label) ? $s1Label : 'Custom Tuition (₹199)',
            'section_fee' => !$s1FeeAssigned ? (isset($otherFee) && $otherFee > 0 ? (int)$otherFee : 199) : 0,
        ];
    }

    $payload = [
        'is_tuition' => true,
        'reg_id' => $regId,
        'submitted_at' => date('Y-m-d H:i:s'),
        'student_name' => $studentName,
        'college_name' => $collegeName,
        'whatsapp_number' => $whatsappRaw,
        'semester' => $semester,
        'branch' => $branch,
        'semester_branch' => $semester . ' - ' . $branch,
        'email' => $email,
        'mode' => $effectiveMode,
        'mode_label' => ($effectiveMode === 'online' ? 'Online Tuition (Live + Recorded)' : 'Offline Classroom Tuition (' . ($settings['offline_location'] ?? 'Ernakulam') . ')'),
        'topic_id' => (int)($topicIds[0] ?? 0),
        'topic_names' => $topicNamesList,
        'topic_items' => $topicItems,
        'topic_name' => $joinedTopicsLabel,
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
        'referral_code' => $referralCode,
        'comments' => $comments,
        'wa_proof_confirmed' => $waProofConfirmed,
        'wa_group_done' => 'DONE',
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

// Clear cached seat counts immediately, then respond & sync asynchronously
rtxCacheInvalidate('tut_public_bundle', 'admin_tut_snapshot', 'all_tuitions');

rtxTutRespondFastAndSync($pdo, [
    'ok' => true,
    'is_group_enquiry' => false,
    'reg_id' => $regId,
    'topic_name' => $joinedTopicsLabel,
    'mode_label' => ($effectiveMode === 'online' ? 'Online Tuition' : 'Offline Tuition (' . $offlineBatch . ')'),
    'selected_dates' => $selectedDates,
    'package_label' => (string)$pkgRow['label'],
    'team_size' => $teamSize,
    'team_members' => $teamMembers,
    'total_payable' => $totalPayable,
    'whatsapp_link' => $whatsappLinksOut[0]['url'] ?? '',
    'whatsapp_links' => $whatsappLinksOut,
    'whatsapp_instruction' => (string)($settings['whatsapp_instruction'] ?? ''),
    'support_whatsapp' => (string)($settings['support_whatsapp'] ?? '+91 6238795437'),
    'sync_state' => 'queued',
], $queueId, true);
