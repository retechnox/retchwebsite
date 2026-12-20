<?php
session_start();
date_default_timezone_set('Asia/Kolkata');

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

$pdo = include 'db.php';
require_once dirname(__DIR__) . '/includes/data_cache.php';

// Ensure upcoming_events table exists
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

// Safe migration for existing tables missing payment_plans or url_slug
$hasPaymentPlansCol = $pdo->query("SHOW COLUMNS FROM upcoming_events LIKE 'payment_plans'")->fetch();
if (!$hasPaymentPlansCol) {
    $pdo->exec("ALTER TABLE upcoming_events ADD COLUMN payment_plans TEXT DEFAULT NULL AFTER available_seats");
}
$hasUrlSlugCol = $pdo->query("SHOW COLUMNS FROM upcoming_events LIKE 'url_slug'")->fetch();
if (!$hasUrlSlugCol) {
    $pdo->exec("ALTER TABLE upcoming_events ADD COLUMN url_slug VARCHAR(150) DEFAULT NULL AFTER register_link");
}
$hasPinnedCol = $pdo->query("SHOW COLUMNS FROM upcoming_events LIKE 'is_pinned'")->fetch();
if (!$hasPinnedCol) {
    $pdo->exec("ALTER TABLE upcoming_events ADD COLUMN is_pinned TINYINT(1) NOT NULL DEFAULT 0 AFTER status");
}

$successMsg = '';
$errorMsg = '';

/**
 * Validate and save an uploaded poster image to ../uploads/events/.
 * Returns relative DB path (e.g. 'uploads/events/event_xxx.jpg') or null if no file uploaded.
 */
function handlePosterUpload(string $fieldName, string &$errorMsg): ?string
{
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        $errorMsg = 'File upload failed with error code ' . (int)$_FILES[$fieldName]['error'] . '.';
        return null;
    }

    $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $ext = strtolower(pathinfo($_FILES[$fieldName]['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts, true)) {
        $errorMsg = 'Invalid poster format. Please upload JPG, JPEG, PNG, WEBP, or GIF.';
        return null;
    }

    $imageInfo = @getimagesize($_FILES[$fieldName]['tmp_name']);
    if ($imageInfo === false) {
        $errorMsg = 'Uploaded file is not a valid image.';
        return null;
    }

    $uploadDir = dirname(__DIR__) . '/uploads/events/';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
        $errorMsg = 'Failed to create upload directory.';
        return null;
    }

    $fileName = uniqid('event_', true) . '.' . $ext;
    $targetPath = $uploadDir . $fileName;

    if (!move_uploaded_file($_FILES[$fieldName]['tmp_name'], $targetPath)) {
        $errorMsg = 'Failed to save uploaded poster.';
        return null;
    }

    return 'uploads/events/' . $fileName;
}

/**
 * Build a persistent base64 data URI fallback so uploaded posters never vanish across container deploys.
 * Compresses large posters with GD when needed so even multi-MB uploads fit cleanly into MySQL MEDIUMTEXT.
 */
function buildPosterDataUri(?string $relativePath): ?string
{
    if (!$relativePath) {
        return null;
    }
    $fullPath = dirname(__DIR__) . '/' . $relativePath;
    if (!is_file($fullPath)) {
        return null;
    }
    $info = @getimagesize($fullPath);
    if ($info === false || empty($info['mime'])) {
        return null;
    }

    $size = filesize($fullPath);
    if ($size <= 900000) {
        $raw = @file_get_contents($fullPath);
        if ($raw !== false) {
            return 'data:' . $info['mime'] . ';base64,' . base64_encode($raw);
        }
    }

    if (function_exists('imagecreatefromstring') && (function_exists('imagejpeg') || function_exists('imagepng'))) {
        $raw = @file_get_contents($fullPath);
        $img = $raw !== false ? @imagecreatefromstring($raw) : false;
        if ($img !== false) {
            $w = imagesx($img);
            $h = imagesy($img);
            $maxDim = 1400;
            if ($w > $maxDim || $h > $maxDim) {
                $scale = min($maxDim / $w, $maxDim / $h);
                $nw = max(1, (int)round($w * $scale));
                $nh = max(1, (int)round($h * $scale));
                $resized = imagecreatetruecolor($nw, $nh);
                $white = imagecolorallocate($resized, 255, 255, 255);
                imagefill($resized, 0, 0, $white);
                imagecopyresampled($resized, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
                imagedestroy($img);
                $img = $resized;
            }
            ob_start();
            $outMime = 'image/jpeg';
            if (function_exists('imagejpeg')) {
                imagejpeg($img, null, 84);
            } else {
                $outMime = 'image/png';
                imagepng($img, null, 6);
            }
            $compressed = ob_get_clean();
            imagedestroy($img);
            if ($compressed !== false && strlen($compressed) > 0) {
                return 'data:' . $outMime . ';base64,' . base64_encode($compressed);
            }
        }
    }

    if ($size <= 10000000) {
        $raw = @file_get_contents($fullPath);
        if ($raw !== false) {
            return 'data:' . $info['mime'] . ';base64,' . base64_encode($raw);
        }
    }
    return null;
}

function normalizeEventDateTime(string $raw): string
{
    $dt = date_create($raw);
    return $dt ? $dt->format('Y-m-d H:i:s') : date('Y-m-d H:i:s');
}

function normalizeEventSlug(?string $raw): ?string
{
    $clean = trim((string)$raw);
    if (strpos($clean, '#') !== false) {
        $clean = substr($clean, strrpos($clean, '#') + 1);
    }
    $clean = trim($clean);
    if ($clean === '') {
        return null;
    }
    $clean = preg_replace('/[^A-Za-z0-9_-]+/', '-', $clean);
    $clean = trim((string)$clean, '-_');
    return $clean !== '' ? substr($clean, 0, 140) : null;
}

function parsePaymentPlansFromPost(array $post): ?string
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

function decodePaymentPlans(?string $raw): array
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

// Handle Add Event
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_event'])) {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? 'Workshop');
    $description = trim($_POST['description'] ?? '');
    $eventDatetime = normalizeEventDateTime($_POST['event_datetime'] ?? '');
    $venueMode = trim($_POST['venue_mode'] ?? 'Online / Offline');
    $availableSeats = max(0, (int)($_POST['available_seats'] ?? 0));
    $paymentPlansJson = parsePaymentPlansFromPost($_POST);
    $registerLink = trim($_POST['register_link'] ?? '');
    $urlSlug = normalizeEventSlug($_POST['url_slug'] ?? '');
    $status = ($_POST['status'] ?? 'open') === 'closed' ? 'closed' : 'open';
    $isPinned = isset($_POST['is_pinned']) ? 1 : 0;

    $posterPath = handlePosterUpload('poster', $errorMsg);
    $posterData = buildPosterDataUri($posterPath);

    if ($errorMsg === '' && $title !== '' && $description !== '') {
        $stmt = $pdo->prepare("
            INSERT INTO upcoming_events
                (title, category, description, event_datetime, venue_mode, available_seats, payment_plans, poster_image, poster_data, register_link, url_slug, is_pinned, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $title,
            $category,
            $description,
            $eventDatetime,
            $venueMode,
            $availableSeats,
            $paymentPlansJson,
            $posterPath,
            $posterData,
            $registerLink !== '' ? $registerLink : null,
            $urlSlug,
            $isPinned,
            $status
        ]);
        $successMsg = 'Upcoming event added successfully!';
    } elseif ($errorMsg === '') {
        $errorMsg = 'Please fill in all required fields.';
    }
}

// Handle Edit Event
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_event'])) {
    $id = (int)($_POST['event_id'] ?? 0);
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? 'Workshop');
    $description = trim($_POST['description'] ?? '');
    $eventDatetime = normalizeEventDateTime($_POST['event_datetime'] ?? '');
    $venueMode = trim($_POST['venue_mode'] ?? 'Online / Offline');
    $availableSeats = max(0, (int)($_POST['available_seats'] ?? 0));
    $paymentPlansJson = parsePaymentPlansFromPost($_POST);
    $registerLink = trim($_POST['register_link'] ?? '');
    $urlSlug = normalizeEventSlug($_POST['url_slug'] ?? '');
    $status = ($_POST['status'] ?? 'open') === 'closed' ? 'closed' : 'open';
    $isPinned = isset($_POST['is_pinned']) ? 1 : 0;

    $newPosterPath = handlePosterUpload('poster', $errorMsg);
    $removePoster = ($newPosterPath === null && isset($_POST['remove_poster']));

    if ($errorMsg === '' && $id > 0 && $title !== '' && $description !== '') {
        if ($removePoster) {
            $oldStmt = $pdo->prepare("SELECT poster_image FROM upcoming_events WHERE id = ?");
            $oldStmt->execute([$id]);
            $oldPoster = $oldStmt->fetchColumn();
            if ($oldPoster && strpos($oldPoster, 'uploads/events/') === 0) {
                $oldFile = dirname(__DIR__) . '/' . $oldPoster;
                if (is_file($oldFile)) {
                    @unlink($oldFile);
                }
            }
            $stmt = $pdo->prepare("
                UPDATE upcoming_events
                SET title = ?, category = ?, description = ?, event_datetime = ?, venue_mode = ?,
                    available_seats = ?, payment_plans = ?, poster_image = NULL, poster_data = NULL, register_link = ?, url_slug = ?, is_pinned = ?, status = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $title,
                $category,
                $description,
                $eventDatetime,
                $venueMode,
                $availableSeats,
                $paymentPlansJson,
                $registerLink !== '' ? $registerLink : null,
                $urlSlug,
                $isPinned,
                $status,
                $id
            ]);
        } elseif ($newPosterPath !== null) {
            $oldStmt = $pdo->prepare("SELECT poster_image FROM upcoming_events WHERE id = ?");
            $oldStmt->execute([$id]);
            $oldPoster = $oldStmt->fetchColumn();
            if ($oldPoster && strpos($oldPoster, 'uploads/events/') === 0) {
                $oldFile = dirname(__DIR__) . '/' . $oldPoster;
                if (is_file($oldFile)) {
                    @unlink($oldFile);
                }
            }

            $newPosterData = buildPosterDataUri($newPosterPath);

            $stmt = $pdo->prepare("
                UPDATE upcoming_events
                SET title = ?, category = ?, description = ?, event_datetime = ?, venue_mode = ?,
                    available_seats = ?, payment_plans = ?, poster_image = ?, poster_data = ?, register_link = ?, url_slug = ?, is_pinned = ?, status = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $title,
                $category,
                $description,
                $eventDatetime,
                $venueMode,
                $availableSeats,
                $paymentPlansJson,
                $newPosterPath,
                $newPosterData,
                $registerLink !== '' ? $registerLink : null,
                $urlSlug,
                $isPinned,
                $status,
                $id
            ]);
        } else {
            // Preserve existing poster permanently; backfill poster_data if missing while local file exists
            $curStmt = $pdo->prepare("SELECT poster_image, poster_data FROM upcoming_events WHERE id = ?");
            $curStmt->execute([$id]);
            $curRow = $curStmt->fetch(PDO::FETCH_ASSOC);
            $backfillData = null;
            if ($curRow && empty($curRow['poster_data']) && !empty($curRow['poster_image'])) {
                $backfillData = buildPosterDataUri($curRow['poster_image']);
            }

            if ($backfillData !== null) {
                $stmt = $pdo->prepare("
                    UPDATE upcoming_events
                    SET title = ?, category = ?, description = ?, event_datetime = ?, venue_mode = ?,
                        available_seats = ?, payment_plans = ?, poster_data = ?, register_link = ?, url_slug = ?, is_pinned = ?, status = ?
                    WHERE id = ?
                ");
                $stmt->execute([
                    $title,
                    $category,
                    $description,
                    $eventDatetime,
                    $venueMode,
                    $availableSeats,
                    $paymentPlansJson,
                    $backfillData,
                    $registerLink !== '' ? $registerLink : null,
                    $urlSlug,
                    $isPinned,
                    $status,
                    $id
                ]);
            } else {
                $stmt = $pdo->prepare("
                    UPDATE upcoming_events
                    SET title = ?, category = ?, description = ?, event_datetime = ?, venue_mode = ?,
                        available_seats = ?, payment_plans = ?, register_link = ?, url_slug = ?, is_pinned = ?, status = ?
                    WHERE id = ?
                ");
                $stmt->execute([
                    $title,
                    $category,
                    $description,
                    $eventDatetime,
                    $venueMode,
                    $availableSeats,
                    $paymentPlansJson,
                    $registerLink !== '' ? $registerLink : null,
                    $urlSlug,
                    $isPinned,
                    $status,
                    $id
                ]);
            }
        }
        $successMsg = 'Event updated successfully!';
    } elseif ($errorMsg === '') {
        $errorMsg = 'Please fill in all required fields.';
    }
}

// Handle Pin / Unpin Event
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_pin_event'])) {
    $id = (int)($_POST['event_id'] ?? 0);
    $newPin = (int)($_POST['new_pin_state'] ?? 0) === 1 ? 1 : 0;
    if ($id > 0) {
        $pdo->prepare("UPDATE upcoming_events SET is_pinned = ? WHERE id = ?")->execute([$newPin, $id]);
        $rlStmt = $pdo->prepare("SELECT register_link FROM upcoming_events WHERE id = ?");
        $rlStmt->execute([$id]);
        $rl = (string)$rlStmt->fetchColumn();
        if (preg_match('/^internship_register\.php\?intern_id=(\d+)/', $rl, $m)) {
            try {
                $pdo->prepare("UPDATE internships SET is_pinned = ? WHERE id = ?")->execute([$newPin, (int)$m[1]]);
            } catch (PDOException $e) {}
        }
        $successMsg = $newPin === 1 ? 'Event pinned to the top!' : 'Event unpinned.';
    }
}

// Handle Delete Event
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_event'])) {
    $id = (int)($_POST['event_id'] ?? 0);
    if ($id > 0) {
        $oldStmt = $pdo->prepare("SELECT poster_image FROM upcoming_events WHERE id = ?");
        $oldStmt->execute([$id]);
        $oldPoster = $oldStmt->fetchColumn();
        if ($oldPoster && strpos($oldPoster, 'uploads/events/') === 0) {
            $oldFile = dirname(__DIR__) . '/' . $oldPoster;
            if (is_file($oldFile)) {
                @unlink($oldFile);
            }
        }

        $stmt = $pdo->prepare("DELETE FROM upcoming_events WHERE id = ?");
        $stmt->execute([$id]);
        $successMsg = 'Event deleted successfully.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $successMsg !== '') {
    rtxCacheInvalidate('upcoming_events', 'index_internships', 'all_internships');
}

// Fetch all events (pinned first, then upcoming date)
$events = $pdo->query("SELECT * FROM upcoming_events ORDER BY is_pinned DESC, event_datetime ASC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Manage Upcoming Events</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { color-scheme: light; }
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f8fc;
            color: #0c1d33;
        }
        .topbar {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            box-shadow: 0 2px 10px rgba(12, 29, 51, 0.04);
        }
        .topbar .navbar-brand { color: #0c1d33 !important; }
        .text-white { color: #0c1d33 !important; }
        .text-light { color: #475569 !important; }
        .text-info { color: #0284c7 !important; }
        .text-secondary { color: #64748b !important; }
        .btn-outline-light { color: #0c1d33; border-color: #cbd5e1; background: #ffffff; }
        .btn-outline-light:hover { background: #f1f5f9; color: #0c1d33; border-color: #94a3b8; }
        .btn-outline-info { color: #0284c7; border-color: #0284c7; }
        .btn-outline-info:hover { background: #0284c7; color: #ffffff; }
        .btn-close-white { filter: none; }
        .panel-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(12, 29, 51, 0.05);
        }
        .form-control, .form-select {
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            color: #0c1d33;
        }
        .input-group-text {
            background-color: #f8fafc;
            border: 1px solid #cbd5e1;
            color: #475569;
            font-size: 0.85rem;
        }
        .form-control:focus, .form-select:focus {
            background-color: #ffffff;
            border-color: #0ea5e9;
            color: #0c1d33;
            box-shadow: 0 0 0 0.2rem rgba(14, 165, 233, 0.18);
        }
        .form-control::placeholder {
            color: #94a3b8;
        }
        .btn-accent {
            background: #0ea5e9;
            border: 1px solid #0ea5e9;
            color: #ffffff;
            font-weight: 600;
        }
        .btn-accent:hover {
            background: #0284c7;
            border-color: #0284c7;
            color: #ffffff;
        }
        .event-thumb {
            width: 100%;
            height: auto;
            max-height: 240px;
            object-fit: contain;
            border-radius: 14px 14px 0 0;
            background-color: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 8px;
        }
        .payment-plan-builder {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 14px;
        }
        .payment-plan-row {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 10px;
        }
        .fee-chip {
            display: inline-block;
            background: #e0f2fe;
            border: 1px solid #bae6fd;
            color: #0369a1;
            border-radius: 8px;
            padding: 3px 9px;
            font-size: 0.75rem;
            margin: 2px 4px 2px 0;
        }
        .badge-light-blue {
            background-color: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
        }
        .modal-content {
            background-color: #ffffff;
            color: #0c1d33;
            border: 1px solid #e2e8f0;
        }
        .modal-header { border-bottom-color: #e2e8f0 !important; }
    </style>
</head>

<body>
    <nav class="navbar topbar px-4 py-3 mb-4">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <span class="navbar-brand text-white fw-bold mb-0">
                <i class="fas fa-calendar-alt text-info me-2"></i> Upcoming Events Manager
            </span>
            <div class="d-flex gap-2">
                <a href="https://wa.me/?text=<?php echo rawurlencode('Check Upcoming Internships, Live Events & Register Now at Retechnox: https://retechnox.in/event-dec2026'); ?>" target="_blank" class="btn btn-success btn-sm">
                    <i class="fab fa-whatsapp me-1"></i> Share Link
                </a>
                <button type="button" class="btn btn-outline-primary btn-sm" onclick="navigator.clipboard&&navigator.clipboard.writeText('https://retechnox.in/event-dec2026').then(()=>{this.textContent='Copied!';})">
                    <i class="far fa-copy me-1"></i> Copy Share Link
                </button>
                <a href="../upcoming_events.php" target="_blank" class="btn btn-outline-info btn-sm">
                    <i class="fas fa-external-link-alt me-1"></i> View Live Page
                </a>
                <a href="admin.php" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </nav>

    <div class="container pb-5">
        <?php if ($successMsg !== ''): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($successMsg); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($errorMsg !== ''): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?php echo htmlspecialchars($errorMsg); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Add Event Form -->
        <div class="panel-card p-4 mb-5">
            <h4 class="mb-3 text-info fw-semibold"><i class="fas fa-plus-circle me-2"></i> Post New Upcoming Event & Poster</h4>
            <form action="admin_events.php" method="post" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="title" class="form-label">Event Title *</label>
                        <input type="text" class="form-control" id="title" name="title" placeholder="e.g. Full-Stack Web Development Bootcamp" required>
                    </div>
                    <div class="col-md-3">
                        <label for="category" class="form-label">Category *</label>
                        <?php $eventCategories = ['Internship', 'Workshop', 'Internship & Workshop', 'Event', 'Tuition', 'Master Course']; ?>
                        <select class="form-select" id="category" name="category" required>
                            <?php foreach ($eventCategories as $cat): ?>
                                <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $cat === 'Workshop' ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($cat); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="status" class="form-label">Registration Status *</label>
                        <select class="form-select" id="status" name="status">
                            <option value="open" selected>Open</option>
                            <option value="closed">Closed</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="event_datetime" class="form-label">Event Date *</label>
                        <input type="date" class="form-control" id="event_datetime" name="event_datetime" required>
                    </div>
                    <div class="col-md-4">
                        <label for="venue_mode" class="form-label">Mode / Venue</label>
                        <input type="text" class="form-control" id="venue_mode" name="venue_mode" placeholder="e.g. Online Live / Kochi Campus" value="Online / Offline">
                    </div>
                    <div class="col-md-4">
                        <label for="available_seats" class="form-label">Available Seats *</label>
                        <input type="number" min="0" class="form-control" id="available_seats" name="available_seats" value="30" required>
                    </div>
                    <div class="col-md-6">
                        <label for="poster" class="form-label">Event Poster Image (JPG/PNG/WEBP)</label>
                        <input type="file" class="form-control" id="poster" name="poster" accept="image/*">
                    </div>
                    <div class="col-md-6">
                        <label for="register_link" class="form-label">Registration Link (optional — blank = Website 3-Page Form &amp; Topic Excel)</label>
                        <input type="text" class="form-control" id="register_link" name="register_link" placeholder="Leave blank for Website 3-Page Form & Topic Excel">
                    </div>
                    <div class="col-12">
                        <label for="url_slug" class="form-label">Link Final Name / URL Hash (optional)</label>
                        <div class="input-group">
                            <span class="input-group-text">https://retechnox.in/event-dec2026#</span>
                            <input type="text" class="form-control" id="url_slug" name="url_slug" placeholder="e.g. OFFLINE-DEC2026 (leave blank to auto-generate)">
                        </div>
                    </div>
                    <div class="col-12">
                        <label class="form-label d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <span><i class="fas fa-rupee-sign text-info me-1"></i> Payment / Package Boxes (Optional — Add 1, 2, 3, 4+ boxes)</span>
                            <button type="button" class="btn btn-sm btn-outline-info" onclick="addPaymentRow('addPlansContainer')">
                                <i class="fas fa-plus me-1"></i> Add Payment Box
                            </button>
                        </label>
                        <div class="payment-plan-builder" id="addPlansContainer">
                            <div class="row g-2 align-items-center payment-plan-row mb-2">
                                <div class="col-md-7">
                                    <input type="text" class="form-control form-control-sm" name="plan_label[]" placeholder="For What (e.g. Online 1 Week / Internship + Workshop)">
                                </div>
                                <div class="col-md-4">
                                    <input type="text" class="form-control form-control-sm" name="plan_amount[]" placeholder="Amount ₹ (e.g. 799)">
                                </div>
                                <div class="col-md-1 text-end">
                                    <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removePaymentRow(this)" title="Remove"><i class="fas fa-times"></i></button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <label for="description" class="form-label">Event Details & Highlights *</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Mention topics covered, eligibility, certification, and schedule..." required></textarea>
                    </div>
                    <div class="col-12">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_pinned" id="addEvPinned" value="1">
                            <label class="form-check-label small fw-semibold text-warning" for="addEvPinned">
                                <i class="fas fa-thumbtack me-1"></i> Pin this event to the top
                            </label>
                        </div>
                    </div>
                    <div class="col-12">
                        <button type="submit" name="add_event" class="btn btn-accent px-4 py-2">
                            <i class="fas fa-upload me-2"></i> Publish Event
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Existing Events -->
        <h4 class="mb-3 fw-semibold"><i class="fas fa-list me-2 text-info"></i> Published Events (<?php echo count($events); ?>)</h4>
        <?php if (empty($events)): ?>
            <div class="panel-card p-4 text-center text-secondary">
                No upcoming events posted yet. Use the form above to publish your first event and poster.
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($events as $ev): ?>
                    <?php
                        if (!empty($ev['poster_image']) && is_file(dirname(__DIR__) . '/' . $ev['poster_image'])) {
                            $posterSrc = '../' . $ev['poster_image'];
                        } elseif (!empty($ev['poster_data'])) {
                            $posterSrc = $ev['poster_data'];
                        } else {
                            $posterSrc = '../img/card_events.jpg';
                        }
                        $dtValue = date('Y-m-d', strtotime($ev['event_datetime']));
                        $evPlans = decodePaymentPlans($ev['payment_plans'] ?? null);
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="panel-card h-100 d-flex flex-column">
                            <img src="<?php echo htmlspecialchars($posterSrc); ?>" alt="Event Poster" class="event-thumb">
                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <div class="d-flex align-items-center gap-1 flex-wrap">
                                        <span class="badge badge-light-blue"><?php echo htmlspecialchars($ev['category']); ?></span>
                                        <?php if (!empty($ev['is_pinned'])): ?>
                                            <span class="badge bg-warning text-dark fw-bold"><i class="fas fa-thumbtack me-1"></i>PINNED</span>
                                        <?php endif; ?>
                                    </div>
                                    <span class="badge <?php echo $ev['status'] === 'open' ? 'bg-success' : 'bg-secondary'; ?>">
                                        <?php echo strtoupper(htmlspecialchars($ev['status'])); ?>
                                    </span>
                                </div>
                                <h5 class="fw-semibold text-white mb-2"><?php echo htmlspecialchars($ev['title']); ?></h5>
                                <p class="small text-info mb-1">
                                    <i class="far fa-calendar-alt me-1"></i>
                                    <?php echo date('M d, Y', strtotime($ev['event_datetime'])); ?>
                                </p>
                                <p class="small text-light mb-1">
                                    <i class="fas fa-map-marker-alt me-1 text-info"></i>
                                    <?php echo htmlspecialchars($ev['venue_mode'] ?: 'Online / Offline'); ?>
                                </p>
                                <p class="small text-warning mb-1">
                                    <i class="fas fa-chair me-1"></i>
                                    Available Seats: <strong><?php echo (int)$ev['available_seats']; ?></strong>
                                </p>
                                <?php if (!empty($ev['url_slug'])): ?>
                                    <p class="small text-info mb-2">
                                        <i class="fas fa-link me-1"></i>
                                        Hash: <code>#<?php echo htmlspecialchars($ev['url_slug']); ?></code>
                                    </p>
                                <?php else: ?>
                                    <div class="mb-2"></div>
                                <?php endif; ?>
                                <?php if (!empty($evPlans)): ?>
                                    <div class="mb-2">
                                        <?php foreach ($evPlans as $p): ?>
                                            <span class="fee-chip">
                                                <?php echo htmlspecialchars($p['label']); ?>: <strong>₹<?php echo htmlspecialchars(ltrim($p['amount'], '₹Rs. ')); ?></strong>
                                            </span>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                <p class="small text-secondary flex-grow-1" style="display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden;"><?php echo htmlspecialchars($ev['description']); ?></p>
                                <div class="d-flex gap-2 mt-2">
                                    <form action="admin_events.php" method="post" class="d-inline">
                                        <input type="hidden" name="event_id" value="<?php echo (int)$ev['id']; ?>">
                                        <input type="hidden" name="new_pin_state" value="<?php echo !empty($ev['is_pinned']) ? 0 : 1; ?>">
                                        <button type="submit" name="toggle_pin_event" class="btn btn-sm <?php echo !empty($ev['is_pinned']) ? 'btn-warning text-dark fw-semibold' : 'btn-outline-warning'; ?>" title="<?php echo !empty($ev['is_pinned']) ? 'Unpin from top' : 'Pin to top'; ?>">
                                            <i class="fas fa-thumbtack"></i> <?php echo !empty($ev['is_pinned']) ? 'Pinned' : 'Pin'; ?>
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-outline-info btn-sm flex-grow-1"
                                        data-bs-toggle="modal" data-bs-target="#editEventModal<?php echo (int)$ev['id']; ?>">
                                        <i class="fas fa-edit me-1"></i> Edit
                                    </button>
                                    <form action="admin_events.php" method="post" onsubmit="return confirm('Delete this event?');">
                                        <input type="hidden" name="event_id" value="<?php echo (int)$ev['id']; ?>">
                                        <button type="submit" name="delete_event" class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Edit Modal -->
                    <div class="modal fade" id="editEventModal<?php echo (int)$ev['id']; ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header border-secondary">
                                    <h5 class="modal-title text-info">Edit Event</h5>
                                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                </div>
                                <form action="admin_events.php" method="post" enctype="multipart/form-data">
                                    <div class="modal-body">
                                        <input type="hidden" name="event_id" value="<?php echo (int)$ev['id']; ?>">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">Event Title</label>
                                                <input type="text" class="form-control" name="title" value="<?php echo htmlspecialchars($ev['title']); ?>" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Category</label>
                                                <select class="form-select" name="category">
                                                    <?php foreach ($eventCategories as $cat): ?>
                                                        <option value="<?php echo htmlspecialchars($cat); ?>" <?php echo $ev['category'] === $cat ? 'selected' : ''; ?>>
                                                            <?php echo htmlspecialchars($cat); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label">Status</label>
                                                <select class="form-select" name="status">
                                                    <option value="open" <?php echo $ev['status'] === 'open' ? 'selected' : ''; ?>>Open</option>
                                                    <option value="closed" <?php echo $ev['status'] === 'closed' ? 'selected' : ''; ?>>Closed</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Event Date</label>
                                                <input type="date" class="form-control" name="event_datetime" value="<?php echo htmlspecialchars($dtValue); ?>" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Mode / Venue</label>
                                                <input type="text" class="form-control" name="venue_mode" value="<?php echo htmlspecialchars($ev['venue_mode']); ?>">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label">Available Seats</label>
                                                <input type="number" min="0" class="form-control" name="available_seats" value="<?php echo (int)$ev['available_seats']; ?>" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label d-flex justify-content-between align-items-center">
                                                    <span>Poster Image (kept until replaced or removed)</span>
                                                    <?php if (!empty($ev['poster_data'])): ?>
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle">Saved in DB</span>
                                                    <?php endif; ?>
                                                </label>
                                                <div class="d-flex align-items-center gap-2">
                                                    <img src="<?php echo htmlspecialchars($posterSrc); ?>" alt="Current Poster" style="width:46px;height:46px;object-fit:contain;background:#fff;border-radius:6px;border:1px solid rgba(56,189,248,0.4);flex-shrink:0;">
                                                    <input type="file" class="form-control" name="poster" accept="image/*">
                                                </div>
                                                <?php if (!empty($ev['poster_image']) || !empty($ev['poster_data'])): ?>
                                                    <div class="form-check mt-2">
                                                        <input class="form-check-input" type="checkbox" name="remove_poster" value="1" id="remEvPoster<?php echo (int)$ev['id']; ?>">
                                                        <label class="form-check-label small text-danger fw-semibold" for="remEvPoster<?php echo (int)$ev['id']; ?>">Remove current poster</label>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Registration Link (blank = Website 3-Page Form &amp; Topic Excel)</label>
                                                <input type="text" class="form-control" name="register_link" value="<?php echo htmlspecialchars($ev['register_link'] ?? ''); ?>" placeholder="Leave blank for Website 3-Page Form & Topic Excel">
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Link Final Name / URL Hash (optional)</label>
                                                <div class="input-group">
                                                    <span class="input-group-text">https://retechnox.in/event-dec2026#</span>
                                                    <input type="text" class="form-control" name="url_slug" value="<?php echo htmlspecialchars($ev['url_slug'] ?? ''); ?>" placeholder="e.g. OFFLINE-DEC2026 (leave blank to auto-generate)">
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label d-flex justify-content-between align-items-center flex-wrap gap-2">
                                                    <span><i class="fas fa-rupee-sign text-info me-1"></i> Payment / Package Boxes</span>
                                                    <button type="button" class="btn btn-sm btn-outline-info" onclick="addPaymentRow('editPlansContainer<?php echo (int)$ev['id']; ?>')">
                                                        <i class="fas fa-plus me-1"></i> Add Payment Box
                                                    </button>
                                                </label>
                                                <div class="payment-plan-builder" id="editPlansContainer<?php echo (int)$ev['id']; ?>">
                                                    <?php
                                                        $modalPlans = !empty($evPlans) ? $evPlans : [['label' => '', 'amount' => '']];
                                                        foreach ($modalPlans as $mp):
                                                    ?>
                                                        <div class="row g-2 align-items-center payment-plan-row mb-2">
                                                            <div class="col-md-7">
                                                                <input type="text" class="form-control form-control-sm" name="plan_label[]" value="<?php echo htmlspecialchars($mp['label'] ?? ''); ?>" placeholder="For What (e.g. Online 1 Week)">
                                                            </div>
                                                            <div class="col-md-4">
                                                                <input type="text" class="form-control form-control-sm" name="plan_amount[]" value="<?php echo htmlspecialchars($mp['amount'] ?? ''); ?>" placeholder="Amount ₹ (e.g. 799)">
                                                            </div>
                                                            <div class="col-md-1 text-end">
                                                                <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removePaymentRow(this)" title="Remove"><i class="fas fa-times"></i></button>
                                                            </div>
                                                        </div>
                                                    <?php endforeach; ?>
                                                </div>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Details</label>
                                                <textarea class="form-control" name="description" rows="3" required><?php echo htmlspecialchars($ev['description']); ?></textarea>
                                            </div>
                                            <div class="col-12">
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input" type="checkbox" name="is_pinned" id="editEvPinned<?php echo (int)$ev['id']; ?>" value="1" <?php echo !empty($ev['is_pinned']) ? 'checked' : ''; ?>>
                                                    <label class="form-check-label small fw-semibold text-warning" for="editEvPinned<?php echo (int)$ev['id']; ?>">
                                                        <i class="fas fa-thumbtack me-1"></i> Pin this event to the top
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-secondary">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" name="edit_event" class="btn btn-accent">Save Changes</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function addPaymentRow(containerId) {
            const container = document.getElementById(containerId);
            if (!container) return;
            const row = document.createElement('div');
            row.className = 'row g-2 align-items-center payment-plan-row mb-2';
            row.innerHTML = `
                <div class="col-md-7">
                    <input type="text" class="form-control form-control-sm" name="plan_label[]" placeholder="For What (e.g. 2 Weeks Internship + Workshop)">
                </div>
                <div class="col-md-4">
                    <input type="text" class="form-control form-control-sm" name="plan_amount[]" placeholder="Amount ₹ (e.g. 999)">
                </div>
                <div class="col-md-1 text-end">
                    <button type="button" class="btn btn-sm btn-outline-danger w-100" onclick="removePaymentRow(this)" title="Remove"><i class="fas fa-times"></i></button>
                </div>
            `;
            container.appendChild(row);
        }

        function removePaymentRow(btn) {
            const container = btn.closest('.payment-plan-builder');
            const rows = container.querySelectorAll('.payment-plan-row');
            if (rows.length > 1) {
                btn.closest('.payment-plan-row').remove();
            } else {
                btn.closest('.payment-plan-row').querySelectorAll('input').forEach(i => i.value = '');
            }
        }
    </script>
</body>

</html>
