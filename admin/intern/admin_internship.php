<?php
session_start();
date_default_timezone_set('Asia/Kolkata');

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: ../login.php");
    exit();
}

$pdo = include 'db.php';
require_once dirname(__DIR__, 2) . '/includes/data_cache.php';
require_once dirname(__DIR__, 2) . '/includes/seed_catalog_topics.php';
require_once dirname(__DIR__, 2) . '/includes/poster_helper.php';

ensureProgramTablesAndSeed($pdo);

$successMsg = '';
$errorMsg = '';

function parseInternshipPlans(array $post): ?string
{
    $labels = $post['plan_label'] ?? [];
    $amounts = $post['plan_amount'] ?? [];
    if (!is_array($labels) || !is_array($amounts)) {
        return null;
    }
    $plans = [];
    $count = max(count($labels), count($amounts));
    for ($i = 0; $i < $count; $i++) {
        $label = trim((string)($labels[$i] ?? ''));
        $amount = trim((string)($amounts[$i] ?? ''));
        if ($label !== '' || $amount !== '') {
            $plans[] = [
                'label' => $label !== '' ? $label : 'Standard Plan',
                'amount' => $amount
            ];
        }
    }
    return !empty($plans) ? json_encode($plans, JSON_UNESCAPED_UNICODE) : null;
}

function decodeInternshipPlans(?string $raw): array
{
    if (!$raw) {
        return [];
    }
    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        return [];
    }
    return array_values(array_filter($decoded, function ($item) {
        return is_array($item) && (trim((string)($item['label'] ?? '')) !== '' || trim((string)($item['amount'] ?? '')) !== '');
    }));
}

function uploadInternAsset(string $fieldName, string $prefix, string &$errorMsg): ?string
{
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        $errorMsg = 'Upload failed for ' . $fieldName . '.';
        return null;
    }
    $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $ext = strtolower(pathinfo((string)$_FILES[$fieldName]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed, true)) {
        $errorMsg = 'Invalid image format. Allowed: JPG, JPEG, PNG, WEBP, GIF.';
        return null;
    }
    $uploadDir = __DIR__ . '/uploads/';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
        $errorMsg = 'Failed to create uploads directory.';
        return null;
    }
    $fileName = uniqid($prefix . '_', true) . '.' . $ext;
    $targetPath = $uploadDir . $fileName;
    if (!move_uploaded_file($_FILES[$fieldName]['tmp_name'], $targetPath)) {
        $errorMsg = 'Failed to save uploaded file.';
        return null;
    }
    return 'uploads/' . $fileName;
}

function syncInternshipToUpcomingEvent(
    PDO $pdo,
    int $internId,
    string $title,
    string $description,
    ?string $paymentPlansJson,
    string $displayImageRel,
    ?string $posterData,
    string $status,
    string $eventDatetimeInput,
    int $availableSeats,
    bool $forceCreate,
    bool $clearPoster = false,
    int $isPinned = 0
): void {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS upcoming_events (
            id INT AUTO_INCREMENT PRIMARY KEY,
            title VARCHAR(255) NOT NULL,
            category VARCHAR(100) NOT NULL DEFAULT 'Workshop',
            description TEXT NOT NULL,
            event_datetime DATETIME NOT NULL,
            venue_mode VARCHAR(150) DEFAULT 'Online / Offline',
            available_seats INT NOT NULL DEFAULT 0,
            payment_plans TEXT DEFAULT NULL,
            poster_image VARCHAR(255) DEFAULT NULL,
            poster_data MEDIUMTEXT DEFAULT NULL,
            register_link VARCHAR(500) DEFAULT NULL,
            url_slug VARCHAR(150) DEFAULT NULL,
            status ENUM('open', 'closed') NOT NULL DEFAULT 'open',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    $regLink = 'internship_register.php?intern_id=' . $internId;
    $findStmt = $pdo->prepare("SELECT id, poster_image, poster_data, event_datetime, available_seats FROM upcoming_events WHERE register_link = ? OR title = ? LIMIT 1");
    $findStmt->execute([$regLink, $title]);
    $existing = $findStmt->fetch(PDO::FETCH_ASSOC);

    if (!$existing && !$forceCreate && $status !== 'open') {
        return;
    }

    $eventStatus = ($status === 'open') ? 'open' : 'closed';
    if ($clearPoster) {
        $posterRel = '';
        $finalPosterData = null;
    } else {
        $posterRel = $displayImageRel !== '' ? ('admin/intern/' . ltrim($displayImageRel, '/')) : (string)($existing['poster_image'] ?? '');
        $finalPosterData = $posterData ?: ($existing['poster_data'] ?? null);
        if (!$finalPosterData && $displayImageRel !== '' && is_file(__DIR__ . '/' . ltrim($displayImageRel, '/'))) {
            $finalPosterData = rtxBuildPersistentPosterDataUri(__DIR__ . '/' . ltrim($displayImageRel, '/'));
        }
    }

    $dt = trim($eventDatetimeInput) !== ''
        ? date('Y-m-d 09:00:00', strtotime($eventDatetimeInput))
        : (string)($existing['event_datetime'] ?? date('Y-m-d 09:00:00', strtotime('+1 day')));
    $seats = $availableSeats > 0 ? $availableSeats : (int)($existing['available_seats'] ?? 30);

    if ($existing) {
        $up = $pdo->prepare("
            UPDATE upcoming_events
            SET title = ?, category = 'Internship', description = ?, event_datetime = ?,
                venue_mode = 'Online / Offline', available_seats = ?, payment_plans = ?,
                poster_image = ?, poster_data = ?, register_link = ?, is_pinned = ?, status = ?
            WHERE id = ?
        ");
        $up->execute([$title, $description, $dt, $seats, $paymentPlansJson, $posterRel ?: null, $finalPosterData, $regLink, $isPinned, $eventStatus, (int)$existing['id']]);
    } elseif ($forceCreate || $status === 'open') {
        $ins = $pdo->prepare("
            INSERT INTO upcoming_events
            (title, category, description, event_datetime, venue_mode, available_seats, payment_plans, poster_image, poster_data, register_link, is_pinned, status)
            VALUES (?, 'Internship', ?, ?, 'Online / Offline', ?, ?, ?, ?, ?, ?, ?)
        ");
        $ins->execute([$title, $description, $dt, $seats, $paymentPlansJson, $posterRel ?: null, $finalPosterData, $regLink, $isPinned, $eventStatus]);
    }
}

// Add New Internship
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_internship'])) {
    $title = trim((string)($_POST['title'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));
    $gpayLink = trim((string)($_POST['gpay_link'] ?? ''));
    $amount = trim((string)($_POST['amount'] ?? ''));
    $whatsappMessage = trim((string)($_POST['whatsapp_message'] ?? ''));
    $rawStatus = strtolower(trim((string)($_POST['status'] ?? 'upcoming')));
    $status = in_array($rawStatus, ['open', 'upcoming', 'closed'], true) ? $rawStatus : 'upcoming';
    $eventDateInput = trim((string)($_POST['event_date'] ?? ''));
    $eventSeats = max(0, (int)($_POST['available_seats'] ?? 30));
    $syncToEvents = isset($_POST['sync_to_upcoming_events']);
    $isPinned = isset($_POST['is_pinned']) ? 1 : 0;
    $paymentPlansJson = parseInternshipPlans($_POST);
    if ($amount === '' && $paymentPlansJson !== null) {
        $decodedFirst = json_decode($paymentPlansJson, true);
        $amount = preg_replace('/[^0-9.]/', '', (string)($decodedFirst[0]['amount'] ?? '0')) ?: '0';
    }
    if ($amount === '') {
        $amount = '0';
    }

    $displayImagePath = uploadInternAsset('display_image', 'intern_poster', $errorMsg) ?? '';
    $posterData = $displayImagePath !== '' ? rtxBuildPersistentPosterDataUri(__DIR__ . '/' . $displayImagePath) : null;
    if ($displayImagePath !== '' && $posterData === null && $errorMsg === '') {
        $errorMsg = 'Could not encode uploaded poster for permanent storage. Please upload a valid JPG, PNG, or WEBP under 8 MB.';
    }
    $qrCodePath = uploadInternAsset('qr_code', 'intern_qr', $errorMsg) ?? '';

    if ($errorMsg === '' && $title !== '' && $description !== '') {
        $resolvedEventDt = $eventDateInput !== '' ? date('Y-m-d 09:00:00', strtotime($eventDateInput)) : null;
        $stmt = $pdo->prepare("
            INSERT INTO internships (title, description, gpay_link, qr_code_image, amount, payment_plans, whatsapp_message, display_image, poster_data, event_datetime, is_pinned, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$title, $description, $gpayLink, $qrCodePath, $amount, $paymentPlansJson, $whatsappMessage, $displayImagePath, $posterData, $resolvedEventDt, $isPinned, $status]);
        $newInternId = (int)$pdo->lastInsertId();
        syncInternshipToUpcomingEvent($pdo, $newInternId, $title, $description, $paymentPlansJson, $displayImagePath, $posterData, $status, $eventDateInput, $eventSeats, $syncToEvents, false, $isPinned);
        $successMsg = 'Internship saved & synced cleanly!';
    } elseif ($errorMsg === '') {
        $errorMsg = 'Please fill in Title and Description.';
    }
}

// Edit Existing Internship
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_internship'])) {
    $internId = (int)($_POST['internship_id'] ?? 0);
    $title = trim((string)($_POST['title'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));
    $gpayLink = trim((string)($_POST['gpay_link'] ?? ''));
    $amount = trim((string)($_POST['amount'] ?? '0'));
    $whatsappMessage = trim((string)($_POST['whatsapp_message'] ?? ''));
    $rawStatus = strtolower(trim((string)($_POST['status'] ?? 'upcoming')));
    $status = in_array($rawStatus, ['open', 'upcoming', 'closed'], true) ? $rawStatus : 'upcoming';
    $eventDateInput = trim((string)($_POST['event_date'] ?? ''));
    $eventSeats = max(0, (int)($_POST['available_seats'] ?? 30));
    $syncToEvents = isset($_POST['sync_to_upcoming_events']);
    $isPinned = isset($_POST['is_pinned']) ? 1 : 0;
    $paymentPlansJson = parseInternshipPlans($_POST);
    if ($amount === '' && $paymentPlansJson !== null) {
        $decodedFirst = json_decode($paymentPlansJson, true);
        $amount = preg_replace('/[^0-9.]/', '', (string)($decodedFirst[0]['amount'] ?? '0')) ?: '0';
    }
    if ($amount === '') {
        $amount = '0';
    }

    $newDisplayImg = uploadInternAsset('display_image', 'intern_poster', $errorMsg);
    $newQrImg = uploadInternAsset('qr_code', 'intern_qr', $errorMsg);
    $removePoster = ($newDisplayImg === null && isset($_POST['remove_poster']));

    if ($errorMsg === '' && $internId > 0 && $title !== '' && $description !== '') {
        $curStmt = $pdo->prepare("SELECT display_image, poster_data, qr_code_image, event_datetime FROM internships WHERE id = ?");
        $curStmt->execute([$internId]);
        $cur = $curStmt->fetch(PDO::FETCH_ASSOC) ?: [];

        // Keep uploaded photo permanently unless replaced or explicitly removed via Admin checkbox
        if ($newDisplayImg !== null) {
            $finalDisplayImg = $newDisplayImg;
            $finalPosterData = rtxBuildPersistentPosterDataUri(__DIR__ . '/' . $newDisplayImg);
            if ($finalPosterData === null) {
                $errorMsg = 'Could not encode uploaded poster for permanent storage. Please upload a valid JPG, PNG, or WEBP under 8 MB.';
            }
        } elseif ($removePoster) {
            $oldRel = ltrim((string)($cur['display_image'] ?? ''), '/');
            if (strpos($oldRel, 'uploads/') === 0 && is_file(__DIR__ . '/' . $oldRel)) {
                @unlink(__DIR__ . '/' . $oldRel);
            }
            $finalDisplayImg = '';
            $finalPosterData = null;
        } else {
            $finalDisplayImg = (string)($cur['display_image'] ?? '');
            $finalPosterData = !empty($cur['poster_data']) ? (string)$cur['poster_data'] : null;
            if ($finalPosterData === null && $finalDisplayImg !== '' && is_file(__DIR__ . '/' . ltrim($finalDisplayImg, '/'))) {
                $finalPosterData = rtxBuildPersistentPosterDataUri(__DIR__ . '/' . ltrim($finalDisplayImg, '/'));
            }
            if ($finalPosterData === null) {
                try {
                    $recStmt = $pdo->prepare("SELECT poster_data FROM upcoming_events WHERE (register_link = ? OR title = ?) AND poster_data IS NOT NULL LIMIT 1");
                    $recStmt->execute(['internship_register.php?intern_id=' . $internId, $title]);
                    $recovered = $recStmt->fetchColumn();
                    if ($recovered) {
                        $finalPosterData = (string)$recovered;
                    }
                } catch (PDOException $e) {}
            }
        }
        $finalQrImg = $newQrImg !== null ? $newQrImg : (string)($cur['qr_code_image'] ?? '');
        $resolvedEventDt = $eventDateInput !== ''
            ? date('Y-m-d 09:00:00', strtotime($eventDateInput))
            : (!empty($cur['event_datetime']) ? (string)$cur['event_datetime'] : null);

        if ($errorMsg === '') {
            $stmt = $pdo->prepare("
                UPDATE internships
                SET title = ?, description = ?, gpay_link = ?, qr_code_image = ?, amount = ?, payment_plans = ?, whatsapp_message = ?, display_image = ?, poster_data = ?, event_datetime = ?, is_pinned = ?, status = ?
                WHERE id = ?
            ");
            $stmt->execute([$title, $description, $gpayLink, $finalQrImg, $amount, $paymentPlansJson, $whatsappMessage, $finalDisplayImg, $finalPosterData, $resolvedEventDt, $isPinned, $status, $internId]);
            syncInternshipToUpcomingEvent($pdo, $internId, $title, $description, $paymentPlansJson, $finalDisplayImg, $finalPosterData, $status, $eventDateInput, $eventSeats, $syncToEvents, $removePoster, $isPinned);
            $successMsg = $removePoster ? 'Internship poster removed and changes saved.' : 'Internship updated & synced cleanly!';
        }
    } elseif ($errorMsg === '') {
        $errorMsg = 'Please fill in all required fields.';
    }
}

// Pin / Unpin Internship
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_pin_internship'])) {
    $internId = (int)($_POST['internship_id'] ?? 0);
    $newPin = (int)($_POST['new_pin_state'] ?? 0) === 1 ? 1 : 0;
    if ($internId > 0) {
        $pdo->prepare("UPDATE internships SET is_pinned = ? WHERE id = ?")->execute([$newPin, $internId]);
        try {
            $pdo->prepare("UPDATE upcoming_events SET is_pinned = ? WHERE register_link = ?")
                ->execute([$newPin, 'internship_register.php?intern_id=' . $internId]);
        } catch (PDOException $e) {}
        $successMsg = $newPin === 1 ? 'Internship pinned to the top!' : 'Internship unpinned.';
    }
}

// Delete Internship
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_internship'])) {
    $internId = (int)($_POST['internship_id'] ?? 0);
    if ($internId > 0) {
        $stmt = $pdo->prepare("DELETE FROM internships WHERE id = ?");
        $stmt->execute([$internId]);
        $delEv = $pdo->prepare("DELETE FROM upcoming_events WHERE register_link = ?");
        $delEv->execute(['internship_register.php?intern_id=' . $internId]);
        $successMsg = 'Internship deleted.';
    }
}

// Approve / Delete Pending Registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['approve'])) {
    $regId = (int)($_POST['registration_id'] ?? 0);
    $stmt = $pdo->prepare("UPDATE internship_registrations SET status = 'approved' WHERE id = ?");
    $stmt->execute([$regId]);
    $successMsg = 'Registration approved successfully!';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $regId = (int)($_POST['registration_id'] ?? 0);
    $stmt = $pdo->prepare("DELETE FROM internship_registrations WHERE id = ? AND status = 'pending'");
    $stmt->execute([$regId]);
    $successMsg = 'Pending registration removed.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $successMsg !== '') {
    rtxCacheInvalidate('all_internships', 'index_internships', 'upcoming_events');
}

try {
    $internships = $pdo->query("
        SELECT i.*, COALESCE(i.event_datetime, ue.event_datetime) AS effective_event_datetime,
               ue.poster_data AS synced_poster_data
        FROM internships i
        LEFT JOIN upcoming_events ue ON ue.register_link = CONCAT('internship_register.php?intern_id=', i.id)
        ORDER BY i.is_pinned DESC, FIELD(i.status, 'open', 'upcoming', 'closed'), i.created_at DESC
    ")->fetchAll(PDO::FETCH_ASSOC);

    foreach ($internships as &$inBackfill) {
        if (empty($inBackfill['poster_data'])) {
            $recoveredData = null;
            $rel = ltrim((string)($inBackfill['display_image'] ?? ''), '/');
            if ($rel !== '' && is_file(__DIR__ . '/' . $rel)) {
                $recoveredData = rtxBuildPersistentPosterDataUri(__DIR__ . '/' . $rel);
            }
            if ($recoveredData === null && !empty($inBackfill['synced_poster_data'])) {
                $recoveredData = (string)$inBackfill['synced_poster_data'];
            }
            if ($recoveredData !== null) {
                $pdo->prepare("UPDATE internships SET poster_data = ? WHERE id = ?")->execute([$recoveredData, (int)$inBackfill['id']]);
                $inBackfill['poster_data'] = $recoveredData;
            }
        }
    }
    unset($inBackfill);
} catch (PDOException $e) {
    $internships = $pdo->query("SELECT *, event_datetime AS effective_event_datetime FROM internships ORDER BY FIELD(status, 'open', 'upcoming', 'closed'), created_at DESC")->fetchAll(PDO::FETCH_ASSOC);
}

$registrations = [];
try {
    $registrations = $pdo->query("SELECT r.*, i.title, i.whatsapp_message FROM internship_registrations r JOIN internships i ON r.internship_id = i.id WHERE r.status = 'pending'")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $registrations = [];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Internships</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { color-scheme: light; }
        body { font-family: 'Poppins', sans-serif; background-color: #f4f8fc; color: #0c1d33; }
        .topbar { background-color: #ffffff; border-bottom: 1px solid #e2e8f0; box-shadow: 0 2px 10px rgba(12, 29, 51, 0.04); }
        .topbar .navbar-brand { color: #0c1d33 !important; }
        .text-white { color: #0c1d33 !important; }
        .text-info { color: #0284c7 !important; }
        .text-secondary { color: #64748b !important; }
        .btn-outline-light { color: #0c1d33; border-color: #cbd5e1; background: #ffffff; }
        .btn-outline-light:hover { background: #f1f5f9; color: #0c1d33; border-color: #94a3b8; }
        .btn-outline-info { color: #0284c7; border-color: #0284c7; }
        .btn-outline-info:hover { background: #0284c7; color: #ffffff; }
        .btn-close-white { filter: none; }
        .panel-card { background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; box-shadow: 0 6px 20px rgba(12, 29, 51, 0.05); }
        .form-control, .form-select { background-color: #ffffff; border: 1px solid #cbd5e1; color: #0c1d33; }
        .form-control:focus, .form-select:focus { background-color: #ffffff; border-color: #0ea5e9; color: #0c1d33; box-shadow: 0 0 0 0.2rem rgba(14, 165, 233, 0.18); }
        .form-control::placeholder { color: #94a3b8; }
        .btn-accent { background: #0ea5e9; border: 1px solid #0ea5e9; color: #ffffff; font-weight: 600; }
        .btn-accent:hover { background: #0284c7; border-color: #0284c7; color: #ffffff; }
        .plan-box { background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px; }
        .modal-content { background-color: #ffffff; color: #0c1d33; border: 1px solid #e2e8f0; }
        .modal-header { border-bottom-color: #e2e8f0 !important; }
        .fee-chip { display: inline-block; background: #e0f2fe; border: 1px solid #bae6fd; color: #0369a1; border-radius: 8px; padding: 3px 9px; font-size: 0.74rem; margin: 2px 4px 2px 0; }
    </style>
</head>

<body>
    <nav class="navbar topbar px-4 py-3 mb-4">
        <div class="container-fluid d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="navbar-brand text-white fw-bold mb-0">
                <i class="fas fa-laptop-code text-info me-2"></i> Internships Manager
            </span>
            <div class="d-flex gap-2">
                <a href="../../all_internship.php" target="_blank" class="btn btn-outline-info btn-sm">
                    <i class="fas fa-external-link-alt me-1"></i> View Public Internships
                </a>
                <a href="../admin.php" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <?php if ($successMsg !== ''): ?>
            <div class="alert alert-success alert-dismissible fade show"><?php echo htmlspecialchars($successMsg); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>
        <?php if ($errorMsg !== ''): ?>
            <div class="alert alert-danger alert-dismissible fade show"><?php echo htmlspecialchars($errorMsg); ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        <?php endif; ?>

        <!-- Add Internship Form -->
        <div class="panel-card p-4 mb-5">
            <h4 class="mb-3 text-info fw-semibold"><i class="fas fa-plus-circle me-2"></i> Add New Internship Topic</h4>
            <form action="admin_internship.php" method="post" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Internship Title *</label>
                        <input type="text" class="form-control" name="title" placeholder="e.g. Web Development" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Status *</label>
                        <select class="form-select" name="status">
                            <option value="upcoming" selected>Upcoming</option>
                            <option value="open">Open</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Default Amount (₹)</label>
                        <input type="number" step="0.01" class="form-control" name="amount" placeholder="e.g. 799">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Poster / Display Image (optional)</label>
                        <input type="file" class="form-control" name="display_image" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">QR Code Image (optional)</label>
                        <input type="file" class="form-control" name="qr_code" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">GPay / UPI Link (optional)</label>
                        <input type="text" class="form-control" name="gpay_link" placeholder="upi://pay?pa=...">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">WhatsApp Enquiry / Reply Message</label>
                        <input type="text" class="form-control" name="whatsapp_message" placeholder="e.g. Hi Retechnox, I want details about...">
                    </div>
                    <div class="col-12">
                        <label class="form-label d-flex justify-content-between align-items-center">
                            <span>Payment / Package Boxes (optional)</span>
                            <button type="button" class="btn btn-sm btn-outline-info" onclick="addInternPlanRow('addInternPlans')">+ Add Package Box</button>
                        </label>
                        <div id="addInternPlans" class="plan-box">
                            <div class="row g-2 align-items-center mb-2 intern-plan-row">
                                <div class="col-md-7"><input type="text" class="form-control form-control-sm" name="plan_label[]" placeholder="e.g. 1 Week Online / 1 Month Offline + Online"></div>
                                <div class="col-md-4"><input type="text" class="form-control form-control-sm" name="plan_amount[]" placeholder="Amount ₹ (e.g. 799)"></div>
                                <div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removeInternPlanRow(this)">&times;</button></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description (Duration, Mode &amp; Topics) *</label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Mention 1 Week to 1 Month duration, Offline & Online mode, and topics..." required></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Event Date (for Upcoming Events sync)</label>
                        <input type="date" class="form-control" name="event_date" value="<?php echo date('Y-m-d', strtotime('+1 day')); ?>">
                    </div>
                    <div class="col-md-6 d-flex flex-column justify-content-end gap-1">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="sync_to_upcoming_events" id="addSyncEvents" checked>
                            <label class="form-check-label small fw-semibold" for="addSyncEvents">
                                Auto-sync live Internship to Upcoming Events &amp; common Drive Excel
                            </label>
                        </div>
                        <div class="form-check form-switch mb-1">
                            <input class="form-check-input" type="checkbox" name="is_pinned" id="addInternPinned" value="1">
                            <label class="form-check-label small fw-semibold text-warning" for="addInternPinned">
                                <i class="fas fa-thumbtack me-1"></i> Pin to Top of Internships
                            </label>
                        </div>
                    </div>
                    <div class="col-12">
                        <button type="submit" name="add_internship" class="btn btn-accent px-4 py-2">
                            <i class="fas fa-upload me-2"></i> Save Internship
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- All Internships (Editable) -->
        <h4 class="mb-3 fw-semibold"><i class="fas fa-list me-2 text-info"></i> All Internships (<?php echo count($internships); ?>)</h4>
        <div class="row g-4 mb-5">
            <?php foreach ($internships as $internItem): ?>
                <?php
                    $itemPlans = decodeInternshipPlans($internItem['payment_plans'] ?? null);
                    $st = strtolower((string)($internItem['status'] ?? 'open'));
                    $stBadge = $st === 'open' ? 'bg-success' : ($st === 'upcoming' ? 'bg-info text-dark' : 'bg-secondary');
                    $hasImg = !empty($internItem['display_image']) && is_file(__DIR__ . '/' . ltrim((string)$internItem['display_image'], '/'));
                    $hasDbPoster = !empty($internItem['poster_data']);
                    $hasAnyPoster = ($hasImg || $hasDbPoster);
                    $thumbSrc = $hasImg
                        ? ltrim((string)$internItem['display_image'], '/')
                        : ($hasDbPoster ? ('../../poster.php?type=internship&id=' . (int)$internItem['id'] . '&v=' . strlen((string)$internItem['poster_data'])) : '../../img/3.jpg');
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="panel-card h-100 d-flex flex-column overflow-hidden">
                        <img src="<?php echo htmlspecialchars($thumbSrc); ?>" alt="Poster" style="width:100%;height:150px;object-fit:cover;background:#050a14;">
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="d-flex align-items-center gap-1 flex-wrap">
                                    <span class="badge <?php echo $stBadge; ?>"><?php echo strtoupper(htmlspecialchars($st)); ?></span>
                                    <?php if (!empty($internItem['is_pinned'])): ?>
                                        <span class="badge bg-warning text-dark fw-bold"><i class="fas fa-thumbtack me-1"></i>PINNED</span>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($internItem['amount']) && (float)$internItem['amount'] > 0): ?>
                                    <span class="small text-info fw-semibold">₹<?php echo htmlspecialchars((string)$internItem['amount']); ?></span>
                                <?php endif; ?>
                            </div>
                            <h5 class="fw-semibold text-white mb-2"><?php echo htmlspecialchars($internItem['title']); ?></h5>
                            <p class="small text-secondary flex-grow-1" style="display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;">
                                <?php echo htmlspecialchars($internItem['description']); ?>
                            </p>
                            <?php if (!empty($itemPlans)): ?>
                                <div class="mb-2">
                                    <?php foreach ($itemPlans as $p): ?>
                                        <span class="fee-chip"><?php echo htmlspecialchars($p['label']); ?>: <strong>₹<?php echo htmlspecialchars(ltrim($p['amount'], '₹Rs. ')); ?></strong></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <div class="d-flex gap-2 mt-2">
                                <form action="admin_internship.php" method="post" class="d-inline">
                                    <input type="hidden" name="internship_id" value="<?php echo (int)$internItem['id']; ?>">
                                    <input type="hidden" name="new_pin_state" value="<?php echo !empty($internItem['is_pinned']) ? 0 : 1; ?>">
                                    <button type="submit" name="toggle_pin_internship" class="btn btn-sm <?php echo !empty($internItem['is_pinned']) ? 'btn-warning text-dark fw-semibold' : 'btn-outline-warning'; ?>" title="<?php echo !empty($internItem['is_pinned']) ? 'Unpin from top' : 'Pin to top'; ?>">
                                        <i class="fas fa-thumbtack"></i> <?php echo !empty($internItem['is_pinned']) ? 'Pinned' : 'Pin'; ?>
                                    </button>
                                </form>
                                <button type="button" class="btn btn-outline-info btn-sm flex-grow-1" data-bs-toggle="modal" data-bs-target="#editInternModal<?php echo (int)$internItem['id']; ?>">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </button>
                                <form action="admin_internship.php" method="post" onsubmit="return confirm('Delete this internship?');">
                                    <input type="hidden" name="internship_id" value="<?php echo (int)$internItem['id']; ?>">
                                    <button type="submit" name="delete_internship" class="btn btn-outline-danger btn-sm"><i class="fas fa-trash-alt"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Internship Modal -->
                <div class="modal fade" id="editInternModal<?php echo (int)$internItem['id']; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header border-secondary">
                                <h5 class="modal-title text-info">Edit Internship</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <form action="admin_internship.php" method="post" enctype="multipart/form-data">
                                <div class="modal-body">
                                    <input type="hidden" name="internship_id" value="<?php echo (int)$internItem['id']; ?>">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Title *</label>
                                            <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($internItem['title']); ?>" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Status</label>
                                            <select class="form-select" name="status">
                                                <option value="upcoming" <?php echo $st === 'upcoming' ? 'selected' : ''; ?>>Upcoming</option>
                                                <option value="open" <?php echo $st === 'open' ? 'selected' : ''; ?>>Open</option>
                                                <option value="closed" <?php echo $st === 'closed' ? 'selected' : ''; ?>>Closed</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Amount (₹)</label>
                                            <input type="number" step="0.01" class="form-control" name="amount" value="<?php echo htmlspecialchars((string)($internItem['amount'] ?? '0')); ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label d-flex justify-content-between align-items-center">
                                                <span>Poster Image (kept until replaced or removed)</span>
                                                <?php if ($hasDbPoster): ?>
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle">Saved in DB</span>
                                                <?php elseif (!$hasAnyPoster): ?>
                                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">No Poster</span>
                                                <?php endif; ?>
                                            </label>
                                            <div class="d-flex align-items-center gap-2">
                                                <img src="<?php echo htmlspecialchars($thumbSrc); ?>" alt="Current Poster" style="width:46px;height:46px;object-fit:contain;background:#fff;border-radius:6px;border:1px solid #cbd5e1;flex-shrink:0;">
                                                <input type="file" class="form-control" name="display_image" accept="image/*">
                                            </div>
                                            <?php if ($hasAnyPoster): ?>
                                                <div class="form-check mt-2">
                                                    <input class="form-check-input" type="checkbox" name="remove_poster" value="1" id="remInternPoster<?php echo (int)$internItem['id']; ?>">
                                                    <label class="form-check-label small text-danger fw-semibold" for="remInternPoster<?php echo (int)$internItem['id']; ?>">Remove current poster</label>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Replace QR Code (optional)</label>
                                            <input type="file" class="form-control" name="qr_code" accept="image/*">
                                        </div>
                                        <?php
                                            $editEventDateVal = '';
                                            if (!empty($internItem['effective_event_datetime'])) {
                                                $tsEdit = strtotime((string)$internItem['effective_event_datetime']);
                                                if ($tsEdit) {
                                                    $editEventDateVal = date('Y-m-d', $tsEdit);
                                                }
                                            }
                                        ?>
                                        <div class="col-md-4">
                                            <label class="form-label">Start / Event Date (Timer)</label>
                                            <input type="date" class="form-control" name="event_date" value="<?php echo htmlspecialchars($editEventDateVal); ?>">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">GPay / UPI Link</label>
                                            <input type="text" class="form-control" name="gpay_link" value="<?php echo htmlspecialchars((string)($internItem['gpay_link'] ?? '')); ?>">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label">WhatsApp Message</label>
                                            <input type="text" class="form-control" name="whatsapp_message" value="<?php echo htmlspecialchars((string)($internItem['whatsapp_message'] ?? '')); ?>">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label d-flex justify-content-between align-items-center">
                                                <span>Payment / Package Boxes</span>
                                                <button type="button" class="btn btn-sm btn-outline-info" onclick="addInternPlanRow('editInternPlans<?php echo (int)$internItem['id']; ?>')">+ Add Box</button>
                                            </label>
                                            <div id="editInternPlans<?php echo (int)$internItem['id']; ?>" class="plan-box">
                                                <?php $editRows = !empty($itemPlans) ? $itemPlans : [['label' => '', 'amount' => '']]; ?>
                                                <?php foreach ($editRows as $er): ?>
                                                    <div class="row g-2 align-items-center mb-2 intern-plan-row">
                                                        <div class="col-md-7"><input type="text" class="form-control form-control-sm" name="plan_label[]" value="<?php echo htmlspecialchars($er['label'] ?? ''); ?>" placeholder="For What"></div>
                                                        <div class="col-md-4"><input type="text" class="form-control form-control-sm" name="plan_amount[]" value="<?php echo htmlspecialchars($er['amount'] ?? ''); ?>" placeholder="Amount ₹"></div>
                                                        <div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removeInternPlanRow(this)">&times;</button></div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Description *</label>
                                            <textarea class="form-control" name="description" rows="4" required><?php echo htmlspecialchars($internItem['description']); ?></textarea>
                                        </div>
                                        <div class="col-12 d-flex flex-wrap gap-4">
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" name="sync_to_upcoming_events" id="editSyncEvents<?php echo (int)$internItem['id']; ?>" <?php echo $st === 'open' ? 'checked' : ''; ?>>
                                                <label class="form-check-label small fw-semibold" for="editSyncEvents<?php echo (int)$internItem['id']; ?>">
                                                    Auto-sync changes to Upcoming Events page &amp; common Drive Excel
                                                </label>
                                            </div>
                                            <div class="form-check form-switch">
                                                <input class="form-check-input" type="checkbox" name="is_pinned" id="editInternPinned<?php echo (int)$internItem['id']; ?>" value="1" <?php echo !empty($internItem['is_pinned']) ? 'checked' : ''; ?>>
                                                <label class="form-check-label small fw-semibold text-warning" for="editInternPinned<?php echo (int)$internItem['id']; ?>">
                                                    <i class="fas fa-thumbtack me-1"></i> Pin to Top of Internships
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer border-secondary">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" name="edit_internship" class="btn btn-accent">Save Changes</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Pending Registrations -->
        <h4 class="mb-3 fw-semibold"><i class="fas fa-user-check me-2 text-info"></i> Pending Registrations (<?php echo count($registrations); ?>)</h4>
        <?php if (!empty($registrations)): ?>
            <div class="row g-3">
                <?php foreach ($registrations as $registration): ?>
                    <div class="col-md-6">
                        <div class="panel-card p-3">
                            <p class="mb-1"><strong>Internship:</strong> <?php echo htmlspecialchars($registration['title']); ?></p>
                            <p class="mb-1 small"><strong>Name:</strong> <?php echo htmlspecialchars($registration['student_name']); ?> | <strong>Phone:</strong> <?php echo htmlspecialchars($registration['phone_number']); ?></p>
                            <p class="mb-1 small"><strong>Email:</strong> <?php echo htmlspecialchars($registration['email']); ?></p>
                            <p class="mb-2 small"><strong>College:</strong> <?php echo htmlspecialchars($registration['college_name']); ?> (<?php echo htmlspecialchars($registration['department'] . ', ' . $registration['year']); ?>)</p>
                            <div class="d-flex gap-2 flex-wrap">
                                <form action="admin_internship.php" method="post">
                                    <input type="hidden" name="registration_id" value="<?php echo (int)$registration['id']; ?>">
                                    <button type="submit" name="approve" class="btn btn-success btn-sm">Approve</button>
                                </form>
                                <form action="admin_internship.php" method="post">
                                    <input type="hidden" name="registration_id" value="<?php echo (int)$registration['id']; ?>">
                                    <button type="submit" name="delete" class="btn btn-danger btn-sm">Delete</button>
                                </form>
                                <?php if (!empty($registration['phone_number'])): ?>
                                    <a href="https://wa.me/<?php echo htmlspecialchars($registration['phone_number']); ?>?text=<?php echo urlencode((string)$registration['whatsapp_message']); ?>" target="_blank" class="btn btn-info btn-sm">WhatsApp</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="panel-card p-4 text-center text-secondary">No pending registrations.</div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function addInternPlanRow(containerId) {
            const c = document.getElementById(containerId);
            if (!c) return;
            const row = document.createElement('div');
            row.className = 'row g-2 align-items-center mb-2 intern-plan-row';
            row.innerHTML = `
                <div class="col-md-7"><input type="text" class="form-control form-control-sm" name="plan_label[]" placeholder="For What (e.g. 2 Weeks Internship)"></div>
                <div class="col-md-4"><input type="text" class="form-control form-control-sm" name="plan_amount[]" placeholder="Amount ₹ (e.g. 999)"></div>
                <div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removeInternPlanRow(this)">&times;</button></div>
            `;
            c.appendChild(row);
        }
        function removeInternPlanRow(btn) {
            const row = btn.closest('.intern-plan-row');
            const parent = row.parentElement;
            if (parent.querySelectorAll('.intern-plan-row').length > 1) {
                row.remove();
            } else {
                row.querySelectorAll('input').forEach(i => i.value = '');
            }
        }
    </script>
</body>

</html>
