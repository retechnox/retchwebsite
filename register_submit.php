<?php
header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Method not allowed']);
    exit;
}

$raw = file_get_contents('php://input');
$input = json_decode($raw, true);
if (!is_array($input)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'Invalid JSON payload']);
    exit;
}

require_once __DIR__ . '/includes/reg_system.php';
$bundle = rtxRegGetPublicData();
$settings = $bundle['settings'] ?? [];

$submissionType = ($input['submission_type'] ?? 'registration') === 'group_enquiry' ? 'group_enquiry' : 'registration';
$studentName = trim((string)($input['student_name'] ?? ''));
$collegeName = trim((string)($input['college_name'] ?? ''));
$whatsapp = preg_replace('/\s+/', ' ', trim((string)($input['whatsapp_number'] ?? '')));
$email = trim((string)($input['email'] ?? ''));
$semester = trim((string)($input['semester'] ?? ''));
$branch = trim((string)($input['branch'] ?? ''));
$mode = strtolower(trim((string)($input['mode'] ?? 'online')));
$topicId = (int)($input['topic_id'] ?? 0);
$offlineBatch = trim((string)($input['offline_batch'] ?? ''));
$packageId = (int)($input['package_id'] ?? 0);
$teamSize = max(1, min(100, (int)($input['team_size'] ?? 1)));
$teamName = trim((string)($input['team_name'] ?? ''));
$rawMembers = is_array($input['team_members'] ?? null) ? $input['team_members'] : [];

$transactionId = trim((string)($input['transaction_id'] ?? ''));
$screenshotBase64 = trim((string)($input['screenshot_base64'] ?? ''));
$screenshotSentFlag = trim((string)($input['screenshot_sent_whatsapp'] ?? ''));
$whatsappDone = !empty($input['whatsapp_done']);
$instaDiscount = !empty($input['insta_discount']);
$referralCode = trim((string)($input['referral_code'] ?? ''));
$comments = trim((string)($input['comments'] ?? ''));

$customTopic = trim((string)($input['custom_group_topic'] ?? ''));
$customDates = trim((string)($input['custom_group_dates'] ?? ''));
$customBatchType = trim((string)($input['custom_group_batch_type'] ?? '2-Day / 3-Day Offline Batch'));

if ($studentName === '' || $collegeName === '' || $whatsapp === '' || $email === '' || $semester === '' || $branch === '') {
    echo json_encode(['ok' => false, 'error' => 'Please fill all required student details (Name, College, WhatsApp, Email, Semester, Branch).']);
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['ok' => false, 'error' => 'Please enter a valid email address.']);
    exit;
}
if (!in_array($mode, ['online', 'offline'], true)) {
    echo json_encode(['ok' => false, 'error' => 'Please select Online or Offline mode.']);
    exit;
}

if ($submissionType === 'registration') {
    if ($topicId <= 0 || $packageId <= 0) {
        echo json_encode(['ok' => false, 'error' => 'Please select your preferred topic and fee package.']);
        exit;
    }
    if ($mode === 'offline' && !in_array($offlineBatch, ['Batch 1', 'Batch 2'], true)) {
        echo json_encode(['ok' => false, 'error' => 'Please select Batch 1 or Batch 2 for Offline internship.']);
        exit;
    }
    if ($transactionId === '') {
        echo json_encode(['ok' => false, 'error' => 'Please enter your Payment Transaction ID.']);
        exit;
    }
    if ($screenshotBase64 === '' && $screenshotSentFlag !== 'YES') {
        echo json_encode(['ok' => false, 'error' => 'Please upload your payment screenshot (or confirm sending it via WhatsApp).']);
        exit;
    }
    if ($screenshotBase64 !== '' && (strpos($screenshotBase64, 'data:image/') !== 0 || strlen($screenshotBase64) > 2500000)) {
        echo json_encode(['ok' => false, 'error' => 'Invalid or oversized payment screenshot image. Please upload a clear JPG/PNG under 1.5 MB.']);
        exit;
    }
} else {
    if ($teamSize < 8) {
        echo json_encode(['ok' => false, 'error' => 'Special offline group enquiry requires 8 or more team members.']);
        exit;
    }
    if ($customTopic === '' || $customDates === '') {
        echo json_encode(['ok' => false, 'error' => 'Please enter your preferred topic and offline dates for the group enquiry.']);
        exit;
    }
}

$cleanMembers = [
    ['name' => $studentName, 'college' => $collegeName]
];
if ($teamSize >= 2) {
    if ($teamName === '') {
        $teamName = $studentName . ' Team';
    }
    if (count($rawMembers) < $teamSize) {
        echo json_encode(['ok' => false, 'error' => 'Please enter Full Name and College Name for all ' . $teamSize . ' selected members (for certificate & class access).']);
        exit;
    }
    for ($idx = 1; $idx < $teamSize; $idx++) {
        $m = is_array($rawMembers[$idx] ?? null) ? $rawMembers[$idx] : [];
        $mName = trim((string)($m['name'] ?? ''));
        $mCollege = trim((string)($m['college'] ?? ''));
        if ($mName === '' || $mCollege === '') {
            echo json_encode(['ok' => false, 'error' => 'Please enter Full Name and College Name for Member ' . ($idx + 1) . ' (for certificate & class access).']);
            exit;
        }
        $cleanMembers[] = ['name' => $mName, 'college' => $mCollege];
    }
}
$memberLines = [];
foreach ($cleanMembers as $i => $cm) {
    $memberLines[] = ($i + 1) . '. ' . $cm['name'] . ' (' . $cm['college'] . ')';
}
$teamMembersDetails = ($teamSize >= 2) ? implode(' | ', $memberLines) : ($studentName . ' (' . $collegeName . ')');

$normPhone = preg_replace('/\D+/', '', $whatsapp);
$normEmail = strtolower($email);
if ($submissionType === 'registration') {
    $dedupSource = $normPhone . '|' . $normEmail . '|' . $mode . '|' . $topicId . '|' . strtoupper($transactionId);
} else {
    $dedupSource = 'ENQ|' . $normPhone . '|' . $normEmail . '|' . strtolower($customTopic) . '|' . strtolower($customDates);
}
$dedupHash = hash('sha256', $dedupSource);

try {
    $pdo = include __DIR__ . '/db.php';
    rtxRegEnsureSchema($pdo);

    // 1. Single fast indexed lookup covering both submission & Transaction ID duplicate check
    $txHash = ($submissionType === 'registration' && $transactionId !== '')
        ? hash('sha256', 'TX|' . strtoupper($transactionId))
        : $dedupHash;
    $dupStmt = $pdo->prepare("SELECT dedup_hash, reg_id FROM reg_dedup_keys WHERE dedup_hash IN (?, ?) LIMIT 1");
    $dupStmt->execute([$dedupHash, $txHash]);
    $dupRow = $dupStmt->fetch(PDO::FETCH_ASSOC);
    if ($dupRow) {
        $msg = ($dupRow['dedup_hash'] === $txHash && $txHash !== $dedupHash)
            ? 'This Transaction ID is already used for registration ' . $dupRow['reg_id'] . '. Please check your Transaction ID.'
            : 'Duplicate submission detected. Your registration (' . $dupRow['reg_id'] . ') is already recorded with this Transaction ID / details.';
        echo json_encode(['ok' => false, 'error' => $msg]);
        exit;
    }

    $pdo->beginTransaction();

    $topicRow = null;
    $selectedDates = $customDates;
    $whatsappGroupLink = '';
    $packageLabel = $customBatchType;
    $feePerStudent = 0;
    $totalPayable = 0;

    if ($submissionType === 'registration') {
        $tStmt = $pdo->prepare("SELECT * FROM reg_topics WHERE id = ? FOR UPDATE");
        $tStmt->execute([$topicId]);
        $topicRow = $tStmt->fetch(PDO::FETCH_ASSOC);
        if (!$topicRow) {
            $pdo->rollBack();
            echo json_encode(['ok' => false, 'error' => 'Selected topic not found.']);
            exit;
        }

        $pStmt = $pdo->prepare("SELECT * FROM reg_fee_packages WHERE id = ? AND is_active = 1 LIMIT 1");
        $pStmt->execute([$packageId]);
        $pkgRow = $pStmt->fetch(PDO::FETCH_ASSOC);
        if (!$pkgRow || $pkgRow['mode'] !== $mode) {
            $pdo->rollBack();
            echo json_encode(['ok' => false, 'error' => 'Selected fee package is not valid for this mode.']);
            exit;
        }
        if ($teamSize < (int)$pkgRow['min_team_size']) {
            $pdo->rollBack();
            echo json_encode(['ok' => false, 'error' => 'Selected package requires at least ' . (int)$pkgRow['min_team_size'] . ' team members.']);
            exit;
        }

        $packageLabel = $pkgRow['label'];
        $feePerStudent = (int)$pkgRow['amount'];
        $totalPayable = $feePerStudent * $teamSize;
        $whatsappGroupLink = trim((string)($topicRow['whatsapp_link'] ?? ''));

        if ($mode === 'online') {
            if ((int)$topicRow['online_enabled'] !== 1 || $topicRow['online_status'] !== 'open') {
                $pdo->rollBack();
                echo json_encode(['ok' => false, 'error' => 'Registrations for this Online topic are currently closed.']);
                exit;
            }
            $avail = (int)$topicRow['online_seats'];
            if ($avail < $teamSize) {
                $pdo->rollBack();
                echo json_encode(['ok' => false, 'error' => 'Only ' . $avail . ' seat(s) left in this Online topic. Reduce team size or choose another topic.']);
                exit;
            }
            $newSeats = max(0, $avail - $teamSize);
            $newStatus = ($newSeats === 0) ? 'closed' : 'open';
            $uStmt = $pdo->prepare("UPDATE reg_topics SET online_seats = ?, online_status = ? WHERE id = ?");
            $uStmt->execute([$newSeats, $newStatus, $topicId]);
            $selectedDates = (string)$topicRow['online_dates'];
            $offlineBatch = 'N/A';
        } else {
            if ((int)$topicRow['offline_enabled'] !== 1) {
                $pdo->rollBack();
                echo json_encode(['ok' => false, 'error' => 'This topic is not enabled for Offline mode.']);
                exit;
            }
            $seatCol = ($offlineBatch === 'Batch 1') ? 'offline_batch1_seats' : 'offline_batch2_seats';
            $statusCol = ($offlineBatch === 'Batch 1') ? 'offline_batch1_status' : 'offline_batch2_status';
            if ($topicRow[$statusCol] !== 'open' || (int)$topicRow[$seatCol] <= 0) {
                $pdo->rollBack();
                echo json_encode(['ok' => false, 'error' => $offlineBatch . ' for this topic is currently full or closed.']);
                exit;
            }
            $avail = (int)$topicRow[$seatCol];
            if ($avail < $teamSize) {
                $pdo->rollBack();
                echo json_encode(['ok' => false, 'error' => 'Only ' . $avail . ' seat(s) left in ' . $offlineBatch . '.']);
                exit;
            }
            $newSeats = max(0, $avail - $teamSize);
            $newStatus = ($newSeats === 0) ? 'closed' : 'open';
            $uStmt = $pdo->prepare("UPDATE reg_topics SET {$seatCol} = ?, {$statusCol} = ? WHERE id = ?");
            $uStmt->execute([$newSeats, $newStatus, $topicId]);
            $selectedDates = (string)$topicRow['offline_dates'];
        }
    } else {
        // Optional topic lookup for WhatsApp link if customTopic matches an existing topic
        $findT = $pdo->prepare("SELECT * FROM reg_topics WHERE topic_name = ? LIMIT 1");
        $findT->execute([$customTopic]);
        $topicRow = $findT->fetch(PDO::FETCH_ASSOC);
        if ($topicRow) {
            $whatsappGroupLink = trim((string)($topicRow['whatsapp_link'] ?? ''));
        }
        $offlineBatch = 'Group Enquiry (' . $customBatchType . ')';
    }

    $regId = 'RTX-' . date('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
    $topicDisplayName = $submissionType === 'registration'
        ? (string)$topicRow['topic_name']
        : $customTopic;

    $groupSummary = '';
    if ($teamSize >= 8 || $submissionType === 'group_enquiry') {
        $groupSummary = 'Team ' . $teamSize . ' | ' . $customBatchType;
        if ($customTopic !== '') {
            $groupSummary .= ' | Topic: ' . $customTopic;
        }
        if ($customDates !== '') {
            $groupSummary .= ' | Dates: ' . $customDates;
        }
        $enqIns = $pdo->prepare("
            INSERT INTO reg_group_enquiries
            (reg_id, student_name, college_name, whatsapp_number, email, team_size, preferred_topic, preferred_dates, batch_type, notes)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $enqIns->execute([
            $regId,
            $studentName,
            $collegeName,
            $whatsapp,
            $email,
            $teamSize,
            $customTopic !== '' ? $customTopic : $topicDisplayName,
            $customDates !== '' ? $customDates : $selectedDates,
            $customBatchType,
            trim($comments . ($teamSize >= 2 ? "\nTeam Name: " . $teamName . "\nMembers: " . $teamMembersDetails : ''))
        ]);
    }

    // Store dedup keys in a single multi-row insert (~80 bytes per student)
    if ($submissionType === 'registration' && $transactionId !== '') {
        $dIns = $pdo->prepare("INSERT INTO reg_dedup_keys (dedup_hash, reg_id) VALUES (?, ?), (?, ?)");
        $dIns->execute([$dedupHash, $regId, $txHash, $regId]);
    } else {
        $dIns = $pdo->prepare("INSERT INTO reg_dedup_keys (dedup_hash, reg_id) VALUES (?, ?)");
        $dIns->execute([$dedupHash, $regId]);
    }

    $payload = [
        'reg_id' => $regId,
        'submitted_at' => date('Y-m-d H:i:s'),
        'student_name' => $studentName,
        'college_name' => $collegeName,
        'whatsapp_number' => $whatsapp,
        'email' => $email,
        'semester' => $semester,
        'branch' => $branch,
        'mode' => $mode,
        'mode_label' => ucfirst($mode),
        'topic_name' => $topicDisplayName,
        'selected_dates' => $selectedDates,
        'offline_batch' => $offlineBatch,
        'package_label' => $packageLabel,
        'team_size' => $teamSize,
        'team_name' => $teamSize >= 2 ? $teamName : 'Individual',
        'team_members' => $cleanMembers,
        'team_members_details' => $teamMembersDetails,
        'fee_per_student' => $feePerStudent,
        'total_payable' => $totalPayable,
        'transaction_id' => $submissionType === 'registration' ? $transactionId : 'GROUP-ENQUIRY',
        'screenshot_base64' => $screenshotBase64,
        'screenshot_sent_whatsapp' => $screenshotSentFlag,
        'whatsapp_done' => $whatsappDone,
        'insta_discount' => $instaDiscount,
        'referral_code' => $referralCode,
        'comments' => $comments,
        'is_group_enquiry' => ($submissionType === 'group_enquiry' || $teamSize >= 8),
        'group_enquiry_summary' => $groupSummary,
        'status' => $submissionType === 'group_enquiry' ? 'Group Enquiry' : 'Pending Verification',
    ];

    $qIns = $pdo->prepare("
        INSERT INTO reg_temp_queue (reg_id, dedup_hash, payload_json, sync_status)
        VALUES (?, ?, ?, 'pending')
    ");
    $qIns->execute([$regId, $dedupHash, json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)]);
    $queueId = (int)$pdo->lastInsertId();

    $pdo->commit();

    // Immediately refresh cached seat counts & spawn background Drive/Sheets sync
    rtxCacheInvalidate('reg_public_bundle', 'admin_reg_snapshot');
    $spawnedBg = rtxRegSpawnBackgroundSync($queueId);
    $syncedNow = false;
    $syncNote = 'Your registration is confirmed! Complete the important final WhatsApp step below.';
    if (!$spawnedBg) {
        $syncResult = rtxRegSyncQueueRow($pdo, [
            'id' => $queueId,
            'reg_id' => $regId,
            'payload_json' => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);
        $syncedNow = !empty($syncResult['ok']);
        $syncNote = 'Your registration is confirmed! Complete the important final WhatsApp step below.';
    }

    echo json_encode([
        'ok' => true,
        'reg_id' => $regId,
        'synced' => $syncedNow || $spawnedBg,
        'sync_note' => $syncNote,
        'student_name' => $studentName,
        'college_name' => $collegeName,
        'mode' => ucfirst($mode),
        'topic_name' => $topicDisplayName,
        'selected_dates' => $selectedDates,
        'offline_batch' => $offlineBatch,
        'team_size' => $teamSize,
        'team_name' => $teamSize >= 2 ? $teamName : '',
        'transaction_id' => $transactionId,
        'total_payable' => $totalPayable,
        'whatsapp_link' => $whatsappGroupLink,
        'support_whatsapp' => (string)($settings['support_whatsapp'] ?? '+91 6238795437'),
        'submission_type' => $submissionType,
    ]);
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Server error saving registration. Please try again.']);
}
