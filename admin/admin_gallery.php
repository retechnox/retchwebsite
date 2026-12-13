<?php
session_start();
date_default_timezone_set('Asia/Kolkata');

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

$pdo = include 'db.php';
require_once dirname(__DIR__) . '/includes/data_cache.php';

// Seed default gallery photos strictly once when table is first created
$tableExists = $pdo->query("SHOW TABLES LIKE 'gallery_photos'")->fetchColumn();
$pdo->exec("
    CREATE TABLE IF NOT EXISTS gallery_photos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        caption VARCHAR(255) DEFAULT NULL,
        image_path VARCHAR(255) DEFAULT NULL,
        image_data MEDIUMTEXT DEFAULT NULL,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

if (!$tableExists) {
    $seedStmt = $pdo->prepare("INSERT INTO gallery_photos (caption, image_path, is_active) VALUES (?, ?, 1)");
    for ($i = 1; $i <= 12; $i++) {
        $seedStmt->execute(["Retechnox Student Event $i", "img/f{$i}.jpg"]);
    }
}

$successMsg = '';
$errorMsg = '';

/**
 * Resize and compress an uploaded student photo (max 800px) using GD,
 * save to ../uploads/gallery/, and return [relativePath, base64DataUri].
 */
function processStudentPhoto(string $tmpPath, string $origName, string &$errorMsg): ?array
{
    $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts, true)) {
        $errorMsg = "Skipped '$origName': only JPG, JPEG, PNG, WEBP, and GIF are allowed.";
        return null;
    }

    $info = @getimagesize($tmpPath);
    if ($info === false) {
        $errorMsg = "Skipped '$origName': not a valid image file.";
        return null;
    }

    $uploadDir = dirname(__DIR__) . '/uploads/gallery/';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
        $errorMsg = 'Failed to create gallery upload directory.';
        return null;
    }

    $mime = $info['mime'] ?? '';
    $srcImg = null;
    if (function_exists('imagecreatefromjpeg') && $mime === 'image/jpeg') {
        $srcImg = @imagecreatefromjpeg($tmpPath);
    } elseif (function_exists('imagecreatefrompng') && $mime === 'image/png') {
        $srcImg = @imagecreatefrompng($tmpPath);
    } elseif (function_exists('imagecreatefromwebp') && $mime === 'image/webp') {
        $srcImg = @imagecreatefromwebp($tmpPath);
    } elseif (function_exists('imagecreatefromgif') && $mime === 'image/gif') {
        $srcImg = @imagecreatefromgif($tmpPath);
    }

    if ($srcImg) {
        $origW = imagesx($srcImg);
        $origH = imagesy($srcImg);
        $maxDim = 800;

        if ($origW > $maxDim || $origH > $maxDim) {
            if ($origW >= $origH) {
                $newW = $maxDim;
                $newH = (int)round($origH * ($maxDim / $origW));
            } else {
                $newH = $maxDim;
                $newW = (int)round($origW * ($maxDim / $origH));
            }
        } else {
            $newW = $origW;
            $newH = $origH;
        }

        $dstImg = imagecreatetruecolor($newW, $newH);
        $whiteBg = imagecolorallocate($dstImg, 255, 255, 255);
        imagefill($dstImg, 0, 0, $whiteBg);
        imagecopyresampled($dstImg, $srcImg, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
        imagedestroy($srcImg);

        $fileName = uniqid('student_', true) . '.jpg';
        $targetPath = $uploadDir . $fileName;

        if (function_exists('imagejpeg') && imagejpeg($dstImg, $targetPath, 80)) {
            imagedestroy($dstImg);
            $rawBytes = @file_get_contents($targetPath);
            $dataUri = ($rawBytes !== false && strlen($rawBytes) <= 1500000)
                ? 'data:image/jpeg;base64,' . base64_encode($rawBytes)
                : null;
            return ['uploads/gallery/' . $fileName, $dataUri];
        }
        imagedestroy($dstImg);
    }

    // Fallback: move original file if GD failed
    $fileName = uniqid('student_', true) . '.' . $ext;
    $targetPath = $uploadDir . $fileName;
    if (!move_uploaded_file($tmpPath, $targetPath)) {
        $errorMsg = "Failed to save '$origName'.";
        return null;
    }

    $rawBytes = @file_get_contents($targetPath);
    $dataUri = ($rawBytes !== false && strlen($rawBytes) <= 1500000 && $mime !== '')
        ? 'data:' . $mime . ';base64,' . base64_encode($rawBytes)
        : null;

    return ['uploads/gallery/' . $fileName, $dataUri];
}

// Handle Multi-Photo Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_photos'])) {
    $captionBase = trim($_POST['caption'] ?? '');
    $uploadedCount = 0;

    if (isset($_FILES['photos']) && is_array($_FILES['photos']['name'])) {
        $total = count($_FILES['photos']['name']);
        $insertStmt = $pdo->prepare("INSERT INTO gallery_photos (caption, image_path, image_data, is_active) VALUES (?, ?, ?, 1)");

        for ($i = 0; $i < $total; $i++) {
            if ($_FILES['photos']['error'][$i] === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if ($_FILES['photos']['error'][$i] !== UPLOAD_ERR_OK) {
                $errorMsg = 'One or more files failed to upload.';
                continue;
            }

            $processed = processStudentPhoto($_FILES['photos']['tmp_name'][$i], $_FILES['photos']['name'][$i], $errorMsg);
            if ($processed !== null) {
                $caption = $captionBase !== '' ? $captionBase : 'Retechnox Student Photo';
                $insertStmt->execute([$caption, $processed[0], $processed[1]]);
                $uploadedCount++;
            }
        }
    }

    if ($uploadedCount > 0) {
        $successMsg = "$uploadedCount student photo(s) uploaded and added to the front of the scrolling gallery!";
    } elseif ($errorMsg === '') {
        $errorMsg = 'Please select at least one photo to upload.';
    }
}

// Handle Toggle Visibility
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_photo'])) {
    $id = (int)($_POST['photo_id'] ?? 0);
    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE gallery_photos SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?");
        $stmt->execute([$id]);
        $successMsg = 'Photo visibility updated.';
    }
}

// Handle Delete Photo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_photo'])) {
    $id = (int)($_POST['photo_id'] ?? 0);
    if ($id > 0) {
        $oldStmt = $pdo->prepare("SELECT image_path FROM gallery_photos WHERE id = ?");
        $oldStmt->execute([$id]);
        $oldPath = $oldStmt->fetchColumn();
        if ($oldPath && strpos($oldPath, 'uploads/gallery/') === 0) {
            $full = dirname(__DIR__) . '/' . $oldPath;
            if (is_file($full)) {
                @unlink($full);
            }
        }
        $delStmt = $pdo->prepare("DELETE FROM gallery_photos WHERE id = ?");
        $delStmt->execute([$id]);
        $successMsg = 'Photo deleted from gallery.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $successMsg !== '') {
    rtxCacheInvalidate('index_gallery');
}

$photos = $pdo->query("SELECT * FROM gallery_photos ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Student Scrolling Gallery</title>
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
        .text-info { color: #0284c7 !important; }
        .text-secondary { color: #64748b !important; }
        .btn-outline-light { color: #0c1d33; border-color: #cbd5e1; background: #ffffff; }
        .btn-outline-light:hover { background: #f1f5f9; color: #0c1d33; border-color: #94a3b8; }
        .btn-outline-info { color: #0284c7; border-color: #0284c7; }
        .btn-outline-info:hover { background: #0284c7; color: #ffffff; }
        .panel-card {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 6px 20px rgba(12, 29, 51, 0.05);
        }
        .form-control {
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            color: #0c1d33;
        }
        .form-control:focus {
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
        .photo-thumb {
            width: 100%;
            height: 190px;
            object-fit: cover;
            border-radius: 14px 14px 0 0;
            background-color: #e2e8f0;
        }
    </style>
</head>

<body>
    <nav class="navbar topbar px-4 py-3 mb-4">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <span class="navbar-brand text-white fw-bold mb-0">
                <i class="fas fa-images text-info me-2"></i> Student Photo Gallery Manager
            </span>
            <div class="d-flex gap-2">
                <a href="../index.php#studentGallery" target="_blank" class="btn btn-outline-info btn-sm">
                    <i class="fas fa-external-link-alt me-1"></i> View Scrolling Gallery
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

        <!-- Upload Form -->
        <div class="panel-card p-4 mb-5">
            <h4 class="text-info fw-semibold mb-2">
                <i class="fas fa-cloud-upload-alt me-2"></i> Upload Latest Student Photos
            </h4>
            <p class="small text-light mb-3">
                Select one or multiple student/event photos. Uploaded photos are automatically compressed for fast homepage loading and shown at the front of the scrolling gallery.
            </p>
            <form action="admin_gallery.php" method="post" enctype="multipart/form-data">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="photos" class="form-label">Select Student Photo(s) *</label>
                        <input type="file" class="form-control" id="photos" name="photos[]" accept="image/*" multiple required>
                    </div>
                    <div class="col-md-6">
                        <label for="caption" class="form-label">Caption / Batch Name (Optional)</label>
                        <input type="text" class="form-control" id="caption" name="caption" placeholder="e.g. Web Dev Internship Batch 2026">
                    </div>
                    <div class="col-12">
                        <button type="submit" name="upload_photos" class="btn btn-accent px-4 py-2">
                            <i class="fas fa-upload me-2"></i> Upload to Scrolling Gallery
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Existing Photos -->
        <h4 class="mb-3 fw-semibold">
            <i class="fas fa-photo-video text-info me-2"></i> Scrolling Gallery Photos (<?php echo count($photos); ?>)
        </h4>
        <p class="small text-secondary mb-4">Newest photos appear first in the scrolling marquee on the homepage.</p>

        <?php if (empty($photos)): ?>
            <div class="panel-card p-4 text-center text-secondary">
                No photos in the gallery yet. Upload student photos using the form above.
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($photos as $photo): ?>
                    <?php
                        if (!empty($photo['image_path']) && is_file(dirname(__DIR__) . '/' . $photo['image_path'])) {
                            $imgSrc = '../' . $photo['image_path'];
                        } elseif (!empty($photo['image_data'])) {
                            $imgSrc = $photo['image_data'];
                        } else {
                            continue;
                        }
                    ?>
                    <div class="col-6 col-md-4 col-lg-3">
                        <div class="panel-card h-100 d-flex flex-column">
                            <img src="<?php echo htmlspecialchars($imgSrc); ?>" alt="<?php echo htmlspecialchars($photo['caption'] ?? 'Student Photo'); ?>" class="photo-thumb" loading="lazy">
                            <div class="p-3 d-flex flex-column flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="badge <?php echo $photo['is_active'] ? 'bg-info text-dark' : 'bg-secondary'; ?>">
                                        <?php echo $photo['is_active'] ? 'Visible' : 'Hidden'; ?>
                                    </span>
                                    <small class="text-secondary">#<?php echo (int)$photo['id']; ?></small>
                                </div>
                                <p class="small text-light mb-3 flex-grow-1">
                                    <?php echo htmlspecialchars($photo['caption'] ?: 'Retechnox Student Photo'); ?>
                                </p>
                                <div class="d-flex gap-2">
                                    <form action="admin_gallery.php" method="post" class="flex-grow-1">
                                        <input type="hidden" name="photo_id" value="<?php echo (int)$photo['id']; ?>">
                                        <button type="submit" name="toggle_photo" class="btn btn-outline-info btn-sm w-100">
                                            <?php echo $photo['is_active'] ? 'Hide' : 'Show'; ?>
                                        </button>
                                    </form>
                                    <form action="admin_gallery.php" method="post" onsubmit="return confirm('Delete this photo from the gallery?');">
                                        <input type="hidden" name="photo_id" value="<?php echo (int)$photo['id']; ?>">
                                        <button type="submit" name="delete_photo" class="btn btn-outline-danger btn-sm">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
</body>

</html>
