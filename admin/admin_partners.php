<?php
session_start();
date_default_timezone_set('Asia/Kolkata');

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

$pdo = include 'db.php';
require_once dirname(__DIR__) . '/includes/data_cache.php';
require_once dirname(__DIR__) . '/includes/logo_trim.php';

// Ensure partner_logos table exists and seed default institute logo once on creation
$tableExists = $pdo->query("SHOW TABLES LIKE 'partner_logos'")->fetchColumn();
$pdo->exec("
    CREATE TABLE IF NOT EXISTS partner_logos (
        id INT AUTO_INCREMENT PRIMARY KEY,
        section_type ENUM('institute', 'certification') NOT NULL DEFAULT 'institute',
        title VARCHAR(150) DEFAULT NULL,
        image_path VARCHAR(255) DEFAULT NULL,
        image_data MEDIUMTEXT DEFAULT NULL,
        is_active TINYINT(1) NOT NULL DEFAULT 1,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
");

if (!$tableExists) {
    $seedStmt = $pdo->prepare("INSERT INTO partner_logos (section_type, title, image_path, is_active) VALUES (?, ?, ?, 1)");
    $seedStmt->execute(['institute', 'KTU Magic Academy', 'img/ktupori.png']);
}

$successMsg = '';
$errorMsg = '';

/**
 * Resize an uploaded logo (max 480px) preserving PNG/WEBP transparency,
 * save to ../uploads/partners/, and return [relativePath, base64DataUri].
 */
function processPartnerLogo(string $tmpPath, string $origName, string &$errorMsg): ?array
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

    $uploadDir = dirname(__DIR__) . '/uploads/partners/';
    if (!is_dir($uploadDir) && !mkdir($uploadDir, 0755, true)) {
        $errorMsg = 'Failed to create partner logos upload directory.';
        return null;
    }

    $mime = strtolower($info['mime'] ?? '');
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
        $srcImg = trimLogoGdResource($srcImg);
        $origW = imagesx($srcImg);
        $origH = imagesy($srcImg);
        $maxDim = 480;

        if ($origW > $maxDim || $origH > $maxDim) {
            if ($origW >= $origH) {
                $newW = $maxDim;
                $newH = max(1, (int)round($origH * ($maxDim / $origW)));
            } else {
                $newH = $maxDim;
                $newW = max(1, (int)round($origW * ($maxDim / $origH)));
            }
        } else {
            $newW = $origW;
            $newH = $origH;
        }

        $isAlphaFormat = in_array($mime, ['image/png', 'image/webp', 'image/gif'], true);
        $dstImg = imagecreatetruecolor($newW, $newH);

        if ($isAlphaFormat) {
            imagealphablending($dstImg, false);
            imagesavealpha($dstImg, true);
            $transparent = imagecolorallocatealpha($dstImg, 0, 0, 0, 127);
            imagefilledrectangle($dstImg, 0, 0, $newW, $newH, $transparent);
        } else {
            $whiteBg = imagecolorallocate($dstImg, 255, 255, 255);
            imagefill($dstImg, 0, 0, $whiteBg);
        }

        imagecopyresampled($dstImg, $srcImg, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
        imagedestroy($srcImg);

        if ($isAlphaFormat && function_exists('imagepng')) {
            $fileName = uniqid('logo_', true) . '.png';
            $targetPath = $uploadDir . $fileName;
            $saved = imagepng($dstImg, $targetPath, 6);
            $outMime = 'image/png';
        } elseif (function_exists('imagejpeg')) {
            $fileName = uniqid('logo_', true) . '.jpg';
            $targetPath = $uploadDir . $fileName;
            $saved = imagejpeg($dstImg, $targetPath, 86);
            $outMime = 'image/jpeg';
        } else {
            $saved = false;
            $targetPath = '';
            $outMime = $mime;
        }
        imagedestroy($dstImg);

        if ($saved && is_file($targetPath)) {
            $rawBytes = @file_get_contents($targetPath);
            $dataUri = ($rawBytes !== false && strlen($rawBytes) <= 1500000)
                ? 'data:' . $outMime . ';base64,' . base64_encode($rawBytes)
                : null;
            return ['uploads/partners/' . $fileName, $dataUri];
        }
    }

    // Fallback: move original file if GD failed
    $fileName = uniqid('logo_', true) . '.' . $ext;
    $targetPath = $uploadDir . $fileName;
    if (!move_uploaded_file($tmpPath, $targetPath)) {
        $errorMsg = "Failed to save '$origName'.";
        return null;
    }

    $rawBytes = @file_get_contents($targetPath);
    $dataUri = ($rawBytes !== false && strlen($rawBytes) <= 1500000 && $mime !== '')
        ? 'data:' . $mime . ';base64,' . base64_encode($rawBytes)
        : null;

    return ['uploads/partners/' . $fileName, $dataUri];
}

// Handle Multi-Logo Upload
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['upload_logos'])) {
    $sectionType = ($_POST['section_type'] ?? '') === 'certification' ? 'certification' : 'institute';
    $titleInput = trim($_POST['title'] ?? '');
    $uploadedCount = 0;

    if (isset($_FILES['logos']) && is_array($_FILES['logos']['name'])) {
        $total = count($_FILES['logos']['name']);
        $insertStmt = $pdo->prepare("INSERT INTO partner_logos (section_type, title, image_path, image_data, is_active) VALUES (?, ?, ?, ?, 1)");

        for ($i = 0; $i < $total; $i++) {
            if ($_FILES['logos']['error'][$i] === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if ($_FILES['logos']['error'][$i] !== UPLOAD_ERR_OK) {
                $errorMsg = 'One or more files failed to upload.';
                continue;
            }

            $processed = processPartnerLogo($_FILES['logos']['tmp_name'][$i], $_FILES['logos']['name'][$i], $errorMsg);
            if ($processed !== null) {
                $fallbackLabel = pathinfo($_FILES['logos']['name'][$i], PATHINFO_FILENAME);
                $label = $titleInput !== '' ? $titleInput : ($fallbackLabel !== '' ? $fallbackLabel : ($sectionType === 'certification' ? 'Certification Logo' : 'Associated Partner'));
                $insertStmt->execute([$sectionType, substr($label, 0, 140), $processed[0], $processed[1]]);
                $uploadedCount++;
            }
        }
    }

    if ($uploadedCount > 0) {
        $sectionName = $sectionType === 'certification' ? 'Certified & Registered (Right Side)' : 'Associated Institutes & Events (Left Side)';
        $successMsg = "$uploadedCount logo(s) uploaded to $sectionName!";
    } elseif ($errorMsg === '') {
        $errorMsg = 'Please select at least one logo image to upload.';
    }
}

// Handle Toggle Visibility
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggle_logo'])) {
    $id = (int)($_POST['logo_id'] ?? 0);
    if ($id > 0) {
        $stmt = $pdo->prepare("UPDATE partner_logos SET is_active = IF(is_active = 1, 0, 1) WHERE id = ?");
        $stmt->execute([$id]);
        $successMsg = 'Logo visibility updated.';
    }
}

// Handle Delete Logo
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_logo'])) {
    $id = (int)($_POST['logo_id'] ?? 0);
    if ($id > 0) {
        $oldStmt = $pdo->prepare("SELECT image_path FROM partner_logos WHERE id = ?");
        $oldStmt->execute([$id]);
        $oldPath = $oldStmt->fetchColumn();
        if ($oldPath && strpos($oldPath, 'uploads/partners/') === 0) {
            $full = dirname(__DIR__) . '/' . $oldPath;
            if (is_file($full)) {
                @unlink($full);
            }
        }
        $delStmt = $pdo->prepare("DELETE FROM partner_logos WHERE id = ?");
        $delStmt->execute([$id]);
        $successMsg = 'Logo deleted.';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $successMsg !== '') {
    rtxCacheInvalidate('index_logos');
}

$allLogos = $pdo->query("SELECT * FROM partner_logos ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
$instituteLogos = array_values(array_filter($allLogos, static fn($r) => ($r['section_type'] ?? '') === 'institute'));
$certLogos = array_values(array_filter($allLogos, static fn($r) => ($r['section_type'] ?? '') === 'certification'));

function resolveAdminLogoSrc(array $row): string
{
    if (!empty($row['image_path']) && is_file(dirname(__DIR__) . '/' . $row['image_path'])) {
        return '../' . $row['image_path'];
    }
    if (!empty($row['image_data'])) {
        return $row['image_data'];
    }
    return '../img/rtx.png';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Associated Institutes &amp; Certification Logos</title>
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
        .form-control, .form-select {
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            color: #0c1d33;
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
        .logo-preview-box {
            height: 110px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            border-radius: 14px 14px 0 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
        }
        .logo-preview-box img {
            max-width: 100%;
            max-height: 86px;
            object-fit: contain;
        }
        .side-badge {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 600;
            padding: 4px 10px;
            border-radius: 999px;
            background: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
        }
    </style>
</head>

<body>
    <nav class="navbar topbar px-4 py-3 mb-4">
        <div class="container-fluid d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="navbar-brand text-white fw-bold mb-0">
                <i class="fas fa-award text-info me-2"></i> Partner, Event &amp; Certification Logos Manager
            </span>
            <div class="d-flex gap-2">
                <a href="../index.php#partnersShowcase" target="_blank" class="btn btn-outline-info btn-sm">
                    <i class="fas fa-external-link-alt me-1"></i> View on Homepage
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

        <!-- Dual Upload Cards: Left Side & Right Side -->
        <div class="row g-4 mb-5">
            <!-- Left Side Upload -->
            <div class="col-lg-6">
                <div class="panel-card p-4 h-100">
                    <span class="side-badge mb-2"><i class="fas fa-university me-1"></i> Left Side Showcase</span>
                    <h5 class="mb-2 text-info fw-semibold">Upload Associated Institutes &amp; Events Logos</h5>
                    <p class="small text-secondary mb-3">
                        Select one or multiple college, partner, or event logos. They will scroll smoothly on the left side of the homepage strip.
                    </p>
                    <form action="admin_partners.php" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="section_type" value="institute">
                        <div class="mb-3">
                            <label for="inst_title" class="form-label">Institute / Event Name (optional)</label>
                            <input type="text" class="form-control" id="inst_title" name="title" placeholder="e.g. KTU Magic Academy / Tech Fest">
                        </div>
                        <div class="mb-3">
                            <label for="inst_logos" class="form-label">Select Logo Image(s) *</label>
                            <input type="file" class="form-control" id="inst_logos" name="logos[]" accept="image/*" multiple required>
                        </div>
                        <button type="submit" name="upload_logos" class="btn btn-accent px-4">
                            <i class="fas fa-cloud-upload-alt me-2"></i> Upload to Left Side
                        </button>
                    </form>
                </div>
            </div>

            <!-- Right Side Upload -->
            <div class="col-lg-6">
                <div class="panel-card p-4 h-100">
                    <span class="side-badge mb-2"><i class="fas fa-certificate me-1"></i> Right Side Showcase</span>
                    <h5 class="mb-2 text-info fw-semibold">Upload Certified &amp; Registered Logos</h5>
                    <p class="small text-secondary mb-3">
                        Upload your 4+ certification &amp; registration logos (e.g. ISO, MSME, etc.). They will scroll smoothly on the right side of the homepage strip.
                    </p>
                    <form action="admin_partners.php" method="post" enctype="multipart/form-data">
                        <input type="hidden" name="section_type" value="certification">
                        <div class="mb-3">
                            <label for="cert_title" class="form-label">Certification / Registration Label (optional)</label>
                            <input type="text" class="form-control" id="cert_title" name="title" placeholder="e.g. ISO 9001:2015 / MSME Registered">
                        </div>
                        <div class="mb-3">
                            <label for="cert_logos" class="form-label">Select Logo Image(s) *</label>
                            <input type="file" class="form-control" id="cert_logos" name="logos[]" accept="image/*" multiple required>
                        </div>
                        <button type="submit" name="upload_logos" class="btn btn-accent px-4">
                            <i class="fas fa-cloud-upload-alt me-2"></i> Upload to Right Side
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Existing Logos Lists -->
        <div class="row g-4">
            <!-- Left Side List -->
            <div class="col-lg-6">
                <h5 class="mb-3 fw-semibold">
                    <i class="fas fa-university text-info me-2"></i> Left Side: Associated Institutes &amp; Events (<?php echo count($instituteLogos); ?>)
                </h5>
                <?php if (empty($instituteLogos)): ?>
                    <div class="panel-card p-4 text-center text-secondary">No logos uploaded for the left side yet.</div>
                <?php else: ?>
                    <div class="row g-3">
                        <?php foreach ($instituteLogos as $row): ?>
                            <div class="col-6 col-sm-4">
                                <div class="panel-card h-100 d-flex flex-column">
                                    <div class="logo-preview-box">
                                        <img src="<?php echo htmlspecialchars(resolveAdminLogoSrc($row)); ?>" alt="<?php echo htmlspecialchars($row['title'] ?: 'Partner Logo'); ?>">
                                    </div>
                                    <div class="p-2 d-flex flex-column flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="badge <?php echo (int)$row['is_active'] === 1 ? 'bg-success' : 'bg-secondary'; ?>">
                                                <?php echo (int)$row['is_active'] === 1 ? 'VISIBLE' : 'HIDDEN'; ?>
                                            </span>
                                        </div>
                                        <p class="small text-white text-truncate mb-2" title="<?php echo htmlspecialchars($row['title'] ?: ''); ?>">
                                            <?php echo htmlspecialchars($row['title'] ?: 'Partner Logo'); ?>
                                        </p>
                                        <div class="d-flex gap-1 mt-auto">
                                            <form action="admin_partners.php" method="post" class="flex-grow-1">
                                                <input type="hidden" name="logo_id" value="<?php echo (int)$row['id']; ?>">
                                                <button type="submit" name="toggle_logo" class="btn btn-outline-info btn-sm w-100">
                                                    <?php echo (int)$row['is_active'] === 1 ? 'Hide' : 'Show'; ?>
                                                </button>
                                            </form>
                                            <form action="admin_partners.php" method="post" onsubmit="return confirm('Delete this logo?');">
                                                <input type="hidden" name="logo_id" value="<?php echo (int)$row['id']; ?>">
                                                <button type="submit" name="delete_logo" class="btn btn-outline-danger btn-sm">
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

            <!-- Right Side List -->
            <div class="col-lg-6">
                <h5 class="mb-3 fw-semibold">
                    <i class="fas fa-certificate text-info me-2"></i> Right Side: Certified &amp; Registered (<?php echo count($certLogos); ?>)
                </h5>
                <?php if (empty($certLogos)): ?>
                    <div class="panel-card p-4 text-center text-secondary">No logos uploaded for the right side yet. Upload 4 certification/registration logos above.</div>
                <?php else: ?>
                    <div class="row g-3">
                        <?php foreach ($certLogos as $row): ?>
                            <div class="col-6 col-sm-4">
                                <div class="panel-card h-100 d-flex flex-column">
                                    <div class="logo-preview-box">
                                        <img src="<?php echo htmlspecialchars(resolveAdminLogoSrc($row)); ?>" alt="<?php echo htmlspecialchars($row['title'] ?: 'Certification Logo'); ?>">
                                    </div>
                                    <div class="p-2 d-flex flex-column flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-center mb-1">
                                            <span class="badge <?php echo (int)$row['is_active'] === 1 ? 'bg-success' : 'bg-secondary'; ?>">
                                                <?php echo (int)$row['is_active'] === 1 ? 'VISIBLE' : 'HIDDEN'; ?>
                                            </span>
                                        </div>
                                        <p class="small text-white text-truncate mb-2" title="<?php echo htmlspecialchars($row['title'] ?: ''); ?>">
                                            <?php echo htmlspecialchars($row['title'] ?: 'Certification Logo'); ?>
                                        </p>
                                        <div class="d-flex gap-1 mt-auto">
                                            <form action="admin_partners.php" method="post" class="flex-grow-1">
                                                <input type="hidden" name="logo_id" value="<?php echo (int)$row['id']; ?>">
                                                <button type="submit" name="toggle_logo" class="btn btn-outline-info btn-sm w-100">
                                                    <?php echo (int)$row['is_active'] === 1 ? 'Hide' : 'Show'; ?>
                                                </button>
                                            </form>
                                            <form action="admin_partners.php" method="post" onsubmit="return confirm('Delete this logo?');">
                                                <input type="hidden" name="logo_id" value="<?php echo (int)$row['id']; ?>">
                                                <button type="submit" name="delete_logo" class="btn btn-outline-danger btn-sm">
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
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
