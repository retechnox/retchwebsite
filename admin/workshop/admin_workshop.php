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

function parseWorkshopPlans(array $post): ?string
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
                'label' => $label !== '' ? $label : 'Workshop Fee',
                'amount' => $amount
            ];
        }
    }
    return !empty($plans) ? json_encode($plans, JSON_UNESCAPED_UNICODE) : null;
}

function decodeWorkshopPlans(?string $raw): array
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

function uploadWorkshopAsset(string $fieldName, string $prefix, string &$errorMsg): ?string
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

// Add New Workshop
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_workshop'])) {
    $title = trim((string)($_POST['title'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));
    $gpayLink = trim((string)($_POST['gpay_link'] ?? ''));
    $amount = trim((string)($_POST['amount'] ?? ''));
    $whatsappMessage = trim((string)($_POST['whatsapp_message'] ?? ''));
    $rawStatus = strtolower(trim((string)($_POST['status'] ?? 'upcoming')));
    $status = in_array($rawStatus, ['open', 'upcoming', 'closed'], true) ? $rawStatus : 'upcoming';
    $paymentPlansJson = parseWorkshopPlans($_POST);
    if ($amount === '' && $paymentPlansJson !== null) {
        $decodedFirst = json_decode($paymentPlansJson, true);
        $amount = preg_replace('/[^0-9.]/', '', (string)($decodedFirst[0]['amount'] ?? '0')) ?: '0';
    }
    if ($amount === '') {
        $amount = '0';
    }

    $displayImagePath = uploadWorkshopAsset('display_image', 'work_poster', $errorMsg) ?? '';
    $posterData = $displayImagePath !== '' ? rtxBuildPersistentPosterDataUri(__DIR__ . '/' . $displayImagePath) : null;
    $qrCodePath = uploadWorkshopAsset('qr_code', 'work_qr', $errorMsg) ?? '';

    if ($errorMsg === '' && $title !== '' && $description !== '') {
        $stmt = $pdo->prepare("
            INSERT INTO workshops (title, description, gpay_link, qr_code, amount, payment_plans, whatsapp_message, display_image, poster_data, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$title, $description, $gpayLink, $qrCodePath, $amount, $paymentPlansJson, $whatsappMessage, $displayImagePath, $posterData, $status]);
        $successMsg = 'Workshop & Event added successfully!';
    } elseif ($errorMsg === '') {
        $errorMsg = 'Please fill in Title and Description.';
    }
}

// Edit Existing Workshop
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_workshop'])) {
    $workId = (int)($_POST['workshop_id'] ?? 0);
    $title = trim((string)($_POST['title'] ?? ''));
    $description = trim((string)($_POST['description'] ?? ''));
    $gpayLink = trim((string)($_POST['gpay_link'] ?? ''));
    $amount = trim((string)($_POST['amount'] ?? '0'));
    $whatsappMessage = trim((string)($_POST['whatsapp_message'] ?? ''));
    $rawStatus = strtolower(trim((string)($_POST['status'] ?? 'upcoming')));
    $status = in_array($rawStatus, ['open', 'upcoming', 'closed'], true) ? $rawStatus : 'upcoming';
    $paymentPlansJson = parseWorkshopPlans($_POST);
    if ($amount === '' && $paymentPlansJson !== null) {
        $decodedFirst = json_decode($paymentPlansJson, true);
        $amount = preg_replace('/[^0-9.]/', '', (string)($decodedFirst[0]['amount'] ?? '0')) ?: '0';
    }
    if ($amount === '') {
        $amount = '0';
    }

    $newDisplayImg = uploadWorkshopAsset('display_image', 'work_poster', $errorMsg);
    $newQrImg = uploadWorkshopAsset('qr_code', 'work_qr', $errorMsg);
    $removePoster = ($newDisplayImg === null && isset($_POST['remove_poster']));

    if ($errorMsg === '' && $workId > 0 && $title !== '' && $description !== '') {
        $curStmt = $pdo->prepare("SELECT display_image, poster_data, qr_code FROM workshops WHERE id = ?");
        $curStmt->execute([$workId]);
        $cur = $curStmt->fetch(PDO::FETCH_ASSOC) ?: [];

        if ($newDisplayImg !== null) {
            $finalDisplayImg = $newDisplayImg;
            $finalPosterData = rtxBuildPersistentPosterDataUri(__DIR__ . '/' . $newDisplayImg);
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
        }
        $finalQrImg = $newQrImg !== null ? $newQrImg : (string)($cur['qr_code'] ?? '');

        $stmt = $pdo->prepare("
            UPDATE workshops
            SET title = ?, description = ?, gpay_link = ?, qr_code = ?, amount = ?, payment_plans = ?, whatsapp_message = ?, display_image = ?, poster_data = ?, status = ?
            WHERE id = ?
        ");
        $stmt->execute([$title, $description, $gpayLink, $finalQrImg, $amount, $paymentPlansJson, $whatsappMessage, $finalDisplayImg, $finalPosterData, $status, $workId]);
        $successMsg = 'Workshop & Event updated successfully!';
    } elseif ($errorMsg === '') {
        $errorMsg = 'Please fill in all required fields.';
    }
}

// Delete Workshop
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_workshop'])) {
    $workId = (int)($_POST['workshop_id'] ?? 0);
    if ($workId > 0) {
        $stmt = $pdo->prepare("DELETE FROM workshops WHERE id = ?");
        $stmt->execute([$workId]);
        $successMsg = 'Workshop & Event deleted.';
    }
}

// Approve / Delete Pending Registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['approve'])) {
    $regId = (int)($_POST['registration_id'] ?? 0);
    $stmt = $pdo->prepare("UPDATE workshop_registrations SET status = 'approved' WHERE id = ?");
    $stmt->execute([$regId]);
    $successMsg = 'Registration approved successfully!';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $regId = (int)($_POST['registration_id'] ?? 0);
    $stmt = $pdo->prepare("DELETE FROM workshop_registrations WHERE id = ? AND status = 'pending'");
    $stmt->execute([$regId]);
    $successMsg = 'Pending registration removed.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $successMsg !== '') {
    rtxCacheInvalidate('all_workshops');
}

$workshops = $pdo->query("SELECT * FROM workshops ORDER BY FIELD(status, 'open', 'upcoming', 'closed'), created_at DESC")->fetchAll(PDO::FETCH_ASSOC);

$registrations = [];
try {
    $registrations = $pdo->query("SELECT r.*, w.title, w.whatsapp_message FROM workshop_registrations r JOIN workshops w ON r.workshop_id = w.id WHERE r.status = 'pending'")->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $registrations = [];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Workshops &amp; Events</title>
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
                <i class="fas fa-tools text-info me-2"></i> Workshops &amp; Events Manager
            </span>
            <div class="d-flex gap-2">
                <a href="../../all_work.php" target="_blank" class="btn btn-outline-info btn-sm">
                    <i class="fas fa-external-link-alt me-1"></i> View Public Workshops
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

        <!-- Add Workshop Form -->
        <div class="panel-card p-4 mb-5">
            <h4 class="mb-3 text-info fw-semibold"><i class="fas fa-plus-circle me-2"></i> Add New Workshop &amp; Event</h4>
            <form action="admin_workshop.php" method="post" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Workshop / Event Title *</label>
                        <input type="text" class="form-control" name="title" placeholder="e.g. Artificial Intelligence" required>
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
                        <input type="number" step="0.01" class="form-control" name="amount" placeholder="e.g. 499">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Display Poster Image (optional)</label>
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
                            <button type="button" class="btn btn-sm btn-outline-info" onclick="addWorkPlanRow('addWorkPlans')">+ Add Package Box</button>
                        </label>
                        <div id="addWorkPlans" class="plan-box">
                            <div class="row g-2 align-items-center mb-2 work-plan-row">
                                <div class="col-md-7"><input type="text" class="form-control form-control-sm" name="plan_label[]" placeholder="e.g. 1-Day Workshop / Online & Offline"></div>
                                <div class="col-md-4"><input type="text" class="form-control form-control-sm" name="plan_amount[]" placeholder="Amount ₹ (e.g. 499)"></div>
                                <div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removeWorkPlanRow(this)">&times;</button></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description *</label>
                        <textarea class="form-control" name="description" rows="3" placeholder="Workshop highlights, mode, and certification details..." required></textarea>
                    </div>
                    <div class="col-12">
                        <button type="submit" name="add_workshop" class="btn btn-accent px-4 py-2">
                            <i class="fas fa-upload me-2"></i> Save Workshop &amp; Event
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- All Workshops (Editable) -->
        <h4 class="mb-3 fw-semibold"><i class="fas fa-list me-2 text-info"></i> All Workshops &amp; Events (<?php echo count($workshops); ?>)</h4>
        <div class="row g-4 mb-5">
            <?php foreach ($workshops as $workItem): ?>
                <?php
                    $itemPlans = decodeWorkshopPlans($workItem['payment_plans'] ?? null);
                    $st = strtolower((string)($workItem['status'] ?? 'open'));
                    $stBadge = $st === 'open' ? 'bg-success' : ($st === 'upcoming' ? 'bg-info text-dark' : 'bg-secondary');
                    $hasImg = !empty($workItem['display_image']) && is_file(__DIR__ . '/' . ltrim((string)$workItem['display_image'], '/'));
                    $hasDbPoster = !empty($workItem['poster_data']);
                    $hasAnyPoster = ($hasImg || $hasDbPoster);
                    $thumbSrc = $hasImg
                        ? ltrim((string)$workItem['display_image'], '/')
                        : ($hasDbPoster ? ('../../poster.php?type=workshop&id=' . (int)$workItem['id'] . '&v=' . strlen((string)$workItem['poster_data'])) : '../../img/my.jpg');
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="panel-card h-100 d-flex flex-column overflow-hidden">
                        <img src="<?php echo htmlspecialchars($thumbSrc); ?>" alt="Poster" style="width:100%;height:150px;object-fit:cover;background:#050a14;">
                        <div class="p-3 d-flex flex-column flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="badge <?php echo $stBadge; ?>"><?php echo strtoupper(htmlspecialchars($st)); ?></span>
                                <?php if (!empty($workItem['amount']) && (float)$workItem['amount'] > 0): ?>
                                    <span class="small text-info fw-semibold">₹<?php echo htmlspecialchars((string)$workItem['amount']); ?></span>
                                <?php endif; ?>
                            </div>
                            <h5 class="fw-semibold text-white mb-2"><?php echo htmlspecialchars($workItem['title']); ?></h5>
                            <p class="small text-secondary flex-grow-1" style="display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;">
                                <?php echo htmlspecialchars($workItem['description']); ?>
                            </p>
                            <?php if (!empty($itemPlans)): ?>
                                <div class="mb-2">
                                    <?php foreach ($itemPlans as $p): ?>
                                        <span class="fee-chip"><?php echo htmlspecialchars($p['label']); ?>: <strong>₹<?php echo htmlspecialchars(ltrim($p['amount'], '₹Rs. ')); ?></strong></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <div class="d-flex gap-2 mt-2">
                                <button type="button" class="btn btn-outline-info btn-sm flex-grow-1" data-bs-toggle="modal" data-bs-target="#editWorkModal<?php echo (int)$workItem['id']; ?>">
                                    <i class="fas fa-edit me-1"></i> Edit
                                </button>
                                <form action="admin_workshop.php" method="post" onsubmit="return confirm('Delete this workshop?');">
                                    <input type="hidden" name="workshop_id" value="<?php echo (int)$workItem['id']; ?>">
                                    <button type="submit" name="delete_workshop" class="btn btn-outline-danger btn-sm"><i class="fas fa-trash-alt"></i></button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Edit Workshop Modal -->
                <div class="modal fade" id="editWorkModal<?php echo (int)$workItem['id']; ?>" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header border-secondary">
                                <h5 class="modal-title text-info">Edit Workshop &amp; Event</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <form action="admin_workshop.php" method="post" enctype="multipart/form-data">
                                <div class="modal-body">
                                    <input type="hidden" name="workshop_id" value="<?php echo (int)$workItem['id']; ?>">
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label">Title *</label>
                                            <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($workItem['title']); ?>" required>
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
                                            <input type="number" step="0.01" class="form-control" name="amount" value="<?php echo htmlspecialchars((string)($workItem['amount'] ?? '0')); ?>">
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
                                                    <input class="form-check-input" type="checkbox" name="remove_poster" value="1" id="remWorkPoster<?php echo (int)$workItem['id']; ?>">
                                                    <label class="form-check-label small text-danger fw-semibold" for="remWorkPoster<?php echo (int)$workItem['id']; ?>">Remove current poster</label>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">Replace QR Code (optional)</label>
                                            <input type="file" class="form-control" name="qr_code" accept="image/*">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">GPay / UPI Link</label>
                                            <input type="text" class="form-control" name="gpay_link" value="<?php echo htmlspecialchars((string)($workItem['gpay_link'] ?? '')); ?>">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label">WhatsApp Message</label>
                                            <input type="text" class="form-control" name="whatsapp_message" value="<?php echo htmlspecialchars((string)($workItem['whatsapp_message'] ?? '')); ?>">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label d-flex justify-content-between align-items-center">
                                                <span>Payment / Package Boxes</span>
                                                <button type="button" class="btn btn-sm btn-outline-info" onclick="addWorkPlanRow('editWorkPlans<?php echo (int)$workItem['id']; ?>')">+ Add Box</button>
                                            </label>
                                            <div id="editWorkPlans<?php echo (int)$workItem['id']; ?>" class="plan-box">
                                                <?php $editRows = !empty($itemPlans) ? $itemPlans : [['label' => '', 'amount' => '']]; ?>
                                                <?php foreach ($editRows as $er): ?>
                                                    <div class="row g-2 align-items-center mb-2 work-plan-row">
                                                        <div class="col-md-7"><input type="text" class="form-control form-control-sm" name="plan_label[]" value="<?php echo htmlspecialchars($er['label'] ?? ''); ?>" placeholder="For What"></div>
                                                        <div class="col-md-4"><input type="text" class="form-control form-control-sm" name="plan_amount[]" value="<?php echo htmlspecialchars($er['amount'] ?? ''); ?>" placeholder="Amount ₹"></div>
                                                        <div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removeWorkPlanRow(this)">&times;</button></div>
                                                    </div>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label">Description *</label>
                                            <textarea class="form-control" name="description" rows="4" required><?php echo htmlspecialchars($workItem['description']); ?></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer border-secondary">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" name="edit_workshop" class="btn btn-accent">Save Changes</button>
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
                            <p class="mb-1"><strong>Workshop:</strong> <?php echo htmlspecialchars($registration['title']); ?></p>
                            <p class="mb-1 small"><strong>Name:</strong> <?php echo htmlspecialchars($registration['student_name']); ?> | <strong>Phone:</strong> <?php echo htmlspecialchars($registration['phone_number']); ?></p>
                            <p class="mb-1 small"><strong>Email:</strong> <?php echo htmlspecialchars($registration['email']); ?></p>
                            <p class="mb-2 small"><strong>College:</strong> <?php echo htmlspecialchars($registration['college_name']); ?> (<?php echo htmlspecialchars($registration['department'] . ', ' . $registration['year']); ?>)</p>
                            <div class="d-flex gap-2 flex-wrap">
                                <form action="admin_workshop.php" method="post">
                                    <input type="hidden" name="registration_id" value="<?php echo (int)$registration['id']; ?>">
                                    <button type="submit" name="approve" class="btn btn-success btn-sm">Approve</button>
                                </form>
                                <form action="admin_workshop.php" method="post">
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
        function addWorkPlanRow(containerId) {
            const c = document.getElementById(containerId);
            if (!c) return;
            const row = document.createElement('div');
            row.className = 'row g-2 align-items-center mb-2 work-plan-row';
            row.innerHTML = `
                <div class="col-md-7"><input type="text" class="form-control form-control-sm" name="plan_label[]" placeholder="For What (e.g. Workshop Fee)"></div>
                <div class="col-md-4"><input type="text" class="form-control form-control-sm" name="plan_amount[]" placeholder="Amount ₹ (e.g. 499)"></div>
                <div class="col-md-1"><button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removeWorkPlanRow(this)">&times;</button></div>
            `;
            c.appendChild(row);
        }
        function removeWorkPlanRow(btn) {
            const row = btn.closest('.work-plan-row');
            const parent = row.parentElement;
            if (parent.querySelectorAll('.work-plan-row').length > 1) {
                row.remove();
            } else {
                row.querySelectorAll('input').forEach(i => i.value = '');
            }
        }
    </script>
</body>

</html>
