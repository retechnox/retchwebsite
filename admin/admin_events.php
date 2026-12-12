<?php
session_start();
date_default_timezone_set('Asia/Kolkata');

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

$pdo = include 'db.php';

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
        poster_image VARCHAR(255) DEFAULT NULL,
        poster_data MEDIUMTEXT DEFAULT NULL,
        register_link VARCHAR(500) DEFAULT NULL,
        status ENUM('open', 'closed') NOT NULL DEFAULT 'open',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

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
 * Build a base64 data URI fallback for posters <= 1.5MB so images survive ephemeral container restarts.
 */
function buildPosterDataUri(?string $relativePath): ?string
{
    if (!$relativePath) {
        return null;
    }
    $fullPath = dirname(__DIR__) . '/' . $relativePath;
    if (!is_file($fullPath) || filesize($fullPath) > 1500000) {
        return null;
    }
    $info = @getimagesize($fullPath);
    if ($info === false || empty($info['mime'])) {
        return null;
    }
    $raw = @file_get_contents($fullPath);
    if ($raw === false) {
        return null;
    }
    return 'data:' . $info['mime'] . ';base64,' . base64_encode($raw);
}

function normalizeEventDateTime(string $raw): string
{
    $dt = date_create($raw);
    return $dt ? $dt->format('Y-m-d H:i:s') : date('Y-m-d H:i:s');
}

// Handle Add Event
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_event'])) {
    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? 'Workshop');
    $description = trim($_POST['description'] ?? '');
    $eventDatetime = normalizeEventDateTime($_POST['event_datetime'] ?? '');
    $venueMode = trim($_POST['venue_mode'] ?? 'Online / Offline');
    $availableSeats = max(0, (int)($_POST['available_seats'] ?? 0));
    $registerLink = trim($_POST['register_link'] ?? '');
    $status = ($_POST['status'] ?? 'open') === 'closed' ? 'closed' : 'open';

    $posterPath = handlePosterUpload('poster', $errorMsg);
    $posterData = buildPosterDataUri($posterPath);

    if ($errorMsg === '' && $title !== '' && $description !== '') {
        $stmt = $pdo->prepare("
            INSERT INTO upcoming_events
                (title, category, description, event_datetime, venue_mode, available_seats, poster_image, poster_data, register_link, status)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $title,
            $category,
            $description,
            $eventDatetime,
            $venueMode,
            $availableSeats,
            $posterPath,
            $posterData,
            $registerLink !== '' ? $registerLink : null,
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
    $registerLink = trim($_POST['register_link'] ?? '');
    $status = ($_POST['status'] ?? 'open') === 'closed' ? 'closed' : 'open';

    $newPosterPath = handlePosterUpload('poster', $errorMsg);

    if ($errorMsg === '' && $id > 0 && $title !== '' && $description !== '') {
        if ($newPosterPath !== null) {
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
                    available_seats = ?, poster_image = ?, poster_data = ?, register_link = ?, status = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $title,
                $category,
                $description,
                $eventDatetime,
                $venueMode,
                $availableSeats,
                $newPosterPath,
                $newPosterData,
                $registerLink !== '' ? $registerLink : null,
                $status,
                $id
            ]);
        } else {
            $stmt = $pdo->prepare("
                UPDATE upcoming_events
                SET title = ?, category = ?, description = ?, event_datetime = ?, venue_mode = ?,
                    available_seats = ?, register_link = ?, status = ?
                WHERE id = ?
            ");
            $stmt->execute([
                $title,
                $category,
                $description,
                $eventDatetime,
                $venueMode,
                $availableSeats,
                $registerLink !== '' ? $registerLink : null,
                $status,
                $id
            ]);
        }
        $successMsg = 'Event updated successfully!';
    } elseif ($errorMsg === '') {
        $errorMsg = 'Please fill in all required fields.';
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

// Fetch all events ordered by upcoming date
$events = $pdo->query("SELECT * FROM upcoming_events ORDER BY event_datetime ASC")->fetchAll(PDO::FETCH_ASSOC);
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
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #070d18;
            color: #ffffff;
        }
        .topbar {
            background-color: #0c1d33;
            border-bottom: 1px solid rgba(56, 189, 248, 0.25);
        }
        .panel-card {
            background-color: #0d1f38;
            border: 1px solid rgba(56, 189, 248, 0.22);
            border-radius: 14px;
            box-shadow: 0 12px 30px rgba(0, 0, 0, 0.35);
        }
        .form-control, .form-select {
            background-color: #071222;
            border: 1px solid rgba(56, 189, 248, 0.3);
            color: #ffffff;
        }
        .form-control:focus, .form-select:focus {
            background-color: #09172b;
            border-color: #38bdf8;
            color: #ffffff;
            box-shadow: 0 0 0 0.2rem rgba(56, 189, 248, 0.2);
        }
        .form-control::placeholder {
            color: #94a3b8;
        }
        .btn-accent {
            background: linear-gradient(135deg, #0ea5e9, #132f51);
            border: 1px solid #38bdf8;
            color: #ffffff;
            font-weight: 600;
        }
        .btn-accent:hover {
            background: linear-gradient(135deg, #38bdf8, #0284c7);
            color: #05080f;
        }
        .event-thumb {
            width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 10px 10px 0 0;
            background-color: #05080f;
        }
        .badge-light-blue {
            background-color: rgba(56, 189, 248, 0.16);
            color: #38bdf8;
            border: 1px solid rgba(56, 189, 248, 0.35);
        }
        .modal-content {
            background-color: #0d1f38;
            color: #ffffff;
            border: 1px solid rgba(56, 189, 248, 0.3);
        }
    </style>
</head>

<body>
    <nav class="navbar topbar px-4 py-3 mb-4">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <span class="navbar-brand text-white fw-bold mb-0">
                <i class="fas fa-calendar-alt text-info me-2"></i> Upcoming Events Manager
            </span>
            <div class="d-flex gap-2">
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
                        <label for="event_datetime" class="form-label">Event Date & Time *</label>
                        <input type="datetime-local" class="form-control" id="event_datetime" name="event_datetime" required>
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
                        <label for="register_link" class="form-label">Registration Link (optional — defaults to WhatsApp)</label>
                        <input type="text" class="form-control" id="register_link" name="register_link" placeholder="e.g. all_internship.php or https://...">
                    </div>
                    <div class="col-12">
                        <label for="description" class="form-label">Event Details & Highlights *</label>
                        <textarea class="form-control" id="description" name="description" rows="3" placeholder="Mention topics covered, eligibility, certification, and schedule..." required></textarea>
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
                        $dtValue = date('Y-m-d\TH:i', strtotime($ev['event_datetime']));
                    ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="panel-card h-100 d-flex flex-column">
                            <img src="<?php echo htmlspecialchars($posterSrc); ?>" alt="Event Poster" class="event-thumb">
                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge badge-light-blue"><?php echo htmlspecialchars($ev['category']); ?></span>
                                    <span class="badge <?php echo $ev['status'] === 'open' ? 'bg-success' : 'bg-secondary'; ?>">
                                        <?php echo strtoupper(htmlspecialchars($ev['status'])); ?>
                                    </span>
                                </div>
                                <h5 class="fw-semibold text-white mb-2"><?php echo htmlspecialchars($ev['title']); ?></h5>
                                <p class="small text-info mb-1">
                                    <i class="far fa-calendar-alt me-1"></i>
                                    <?php echo date('M d, Y • h:i A', strtotime($ev['event_datetime'])); ?>
                                </p>
                                <p class="small text-light mb-1">
                                    <i class="fas fa-map-marker-alt me-1 text-info"></i>
                                    <?php echo htmlspecialchars($ev['venue_mode'] ?: 'Online / Offline'); ?>
                                </p>
                                <p class="small text-warning mb-2">
                                    <i class="fas fa-chair me-1"></i>
                                    Available Seats: <strong><?php echo (int)$ev['available_seats']; ?></strong>
                                </p>
                                <p class="small text-secondary flex-grow-1"><?php echo nl2br(htmlspecialchars($ev['description'])); ?></p>
                                <div class="d-flex gap-2 mt-2">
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
                                                <label class="form-label">Event Date & Time</label>
                                                <input type="datetime-local" class="form-control" name="event_datetime" value="<?php echo htmlspecialchars($dtValue); ?>" required>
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
                                                <label class="form-label">Replace Poster (Optional)</label>
                                                <input type="file" class="form-control" name="poster" accept="image/*">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">Registration Link</label>
                                                <input type="text" class="form-control" name="register_link" value="<?php echo htmlspecialchars($ev['register_link'] ?? ''); ?>">
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label">Details</label>
                                                <textarea class="form-control" name="description" rows="3" required><?php echo htmlspecialchars($ev['description']); ?></textarea>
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
</body>

</html>
