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

$roleTypeRaw = trim((string)($input['role_type'] ?? 'Student Pre-Reg'));
$allowedRoles = ['Student Pre-Reg', 'Campus Ambassador', 'Business Executive Development Team'];
$roleType = in_array($roleTypeRaw, $allowedRoles, true) ? $roleTypeRaw : 'Student Pre-Reg';

$studentName = trim((string)($input['name'] ?? ''));
$collegeName = trim((string)($input['college'] ?? ''));
$contactNumber = preg_replace('/\s+/', ' ', trim((string)($input['contact_number'] ?? '')));
$rawTopics = is_array($input['topics'] ?? null) ? $input['topics'] : [];
$groupSize = trim((string)($input['group_size'] ?? ''));
$mode = ucfirst(strtolower(trim((string)($input['mode'] ?? ''))));
$locationChoice = trim((string)($input['location_choice'] ?? ''));
$preferredMonth = trim((string)($input['preferred_month'] ?? 'April – July 2027'));
$duration = trim((string)($input['duration'] ?? '1 Week – 3 Months'));
$notes = substr(trim((string)($input['notes'] ?? '')), 0, 500);

$cleanTopics = [];
foreach ($rawTopics as $tp) {
    $t = trim(preg_replace('/\s+/', ' ', (string)$tp));
    if ($t !== '' && !in_array($t, $cleanTopics, true)) {
        $cleanTopics[] = substr($t, 0, 120);
    }
}

$isTeamApp = ($roleType !== 'Student Pre-Reg');
if ($isTeamApp && empty($cleanTopics)) {
    $cleanTopics = [$roleType];
}
if ($isTeamApp && $groupSize === '') {
    $groupSize = '1';
}

if ($studentName === '') {
    echo json_encode(['ok' => false, 'error' => 'Please enter your Name.', 'field' => 'sprName']);
    exit;
}
if ($collegeName === '') {
    echo json_encode(['ok' => false, 'error' => 'Please enter your College Name.', 'field' => 'sprCollege']);
    exit;
}
$digits = preg_replace('/\D+/', '', $contactNumber);
if (strlen($digits) < 7 || strlen($digits) > 15) {
    echo json_encode(['ok' => false, 'error' => 'Please enter a valid Contact Number (at least 10 digits).', 'field' => 'sprContact']);
    exit;
}
if (!$isTeamApp && empty($cleanTopics)) {
    echo json_encode(['ok' => false, 'error' => 'Please select at least one Internship Topic.', 'field' => 'sprTopicsWrap']);
    exit;
}

$allowedGroups = ['1', '2 to 5', '6 to 10', '11 to 20', '20+'];
if (!in_array($groupSize, $allowedGroups, true)) {
    echo json_encode(['ok' => false, 'error' => 'Please choose how many friends are joining (1 / 2 to 5 / 6 to 10 / 11 to 20 / 20+).', 'field' => 'sprGroupWrap']);
    exit;
}

if (!in_array($mode, ['Online', 'Offline'], true)) {
    echo json_encode(['ok' => false, 'error' => 'Please choose Online or Offline mode.', 'field' => 'sprModeWrap']);
    exit;
}

if ($mode === 'Online') {
    $locationChoice = 'Fully Online';
} else {
    $allowedCities = ['Kochi', 'Kozhikode', 'Thiruvananthapuram'];
    if (!in_array($locationChoice, $allowedCities, true)) {
        echo json_encode(['ok' => false, 'error' => 'Please choose your Offline location: Kochi, Kozhikode, or Thiruvananthapuram.', 'field' => 'sprLocationWrap']);
        exit;
    }
}

try {
    require_once __DIR__ . '/includes/summer_prereg_system.php';
    $pdo = include __DIR__ . '/db.php';
    if (!$pdo instanceof PDO) {
        throw new RuntimeException('Database unavailable.');
    }

    $topicsText = implode(', ', $cleanTopics);
    $topicsJson = json_encode($cleanTopics, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $prefix = $roleType === 'Campus Ambassador' ? 'RTX-CA27-' : ($roleType === 'Business Executive Development Team' ? 'RTX-BDE27-' : 'RTX-SPR-');
    $preregId = $prefix . date('ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 4));
    $createdAt = date('Y-m-d H:i:s');

    $insertSql = "
        INSERT INTO summer_prereg_queue
        (prereg_id, role_type, student_name, college_name, contact_number, topics_json, topics_text, group_size, mode, location_choice, preferred_month, duration, notes, sync_status, created_at)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?)
    ";
    $params = [$preregId, $roleType, $studentName, $collegeName, $contactNumber, $topicsJson, $topicsText, $groupSize, $mode, $locationChoice, $preferredMonth, $duration, $notes, $createdAt];

    try {
        $pdo->prepare($insertSql)->execute($params);
    } catch (PDOException $e) {
        rtxSummerPreRegEnsureSchema($pdo, true);
        $pdo->prepare($insertSql)->execute($params);
    }
    $queueId = (int)$pdo->lastInsertId();

    rtxCacheInvalidate('admin_summer_prereg_snapshot');

    $spawnedBg = rtxSummerPreRegSpawnBackgroundSync($queueId);
    $syncedNow = false;
    if (!$spawnedBg) {
        $syncRes = rtxSummerPreRegSyncRow($pdo, [
            'id' => $queueId,
            'prereg_id' => $preregId,
            'created_at' => $createdAt,
            'role_type' => $roleType,
            'student_name' => $studentName,
            'college_name' => $collegeName,
            'contact_number' => $contactNumber,
            'topics_json' => $topicsJson,
            'topics_text' => $topicsText,
            'group_size' => $groupSize,
            'mode' => $mode,
            'location_choice' => $locationChoice,
            'preferred_month' => $preferredMonth,
            'duration' => $duration,
            'notes' => $notes,
        ]);
        $syncedNow = !empty($syncRes['ok']);
    }

    echo json_encode([
        'ok' => true,
        'prereg_id' => $preregId,
        'role_type' => $roleType,
        'student_name' => $studentName,
        'college_name' => $collegeName,
        'contact_number' => $contactNumber,
        'topics_text' => $topicsText,
        'group_size' => $groupSize,
        'mode' => $mode,
        'location_choice' => $locationChoice,
        'preferred_month' => $preferredMonth,
        'duration' => $duration,
        'synced' => $syncedNow || $spawnedBg,
    ]);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'Could not save right now. Please try again in a moment.']);
}
