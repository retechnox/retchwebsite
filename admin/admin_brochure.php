<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

require_once __DIR__ . '/../includes/reg_system.php';

$flashSuccess = '';
$flashError = '';
$pdo = include __DIR__ . '/../db.php';
rtxRegEnsureSchema($pdo);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    try {
        if ($action === 'save_brochure') {
            $title = trim((string)($_POST['brochure_title'] ?? 'Retechnox Official Brochure 2027')) ?: 'Retechnox Official Brochure 2027';
            $extUrl = trim((string)($_POST['brochure_external_url'] ?? ''));
            rtxRegSetSetting($pdo, 'brochure_title', $title);
            rtxRegSetSetting($pdo, 'brochure_external_url', $extUrl);

            if (isset($_FILES['brochure_file']) && $_FILES['brochure_file']['error'] === UPLOAD_ERR_OK) {
                $tmp = $_FILES['brochure_file']['tmp_name'];
                $origName = (string)($_FILES['brochure_file']['name'] ?? 'Retechnox-Brochure.pdf');
                $mime = strtolower((string)mime_content_type($tmp));
                $allowed = ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'];
                if (!in_array($mime, $allowed, true)) {
                    throw new RuntimeException('Unsupported file type (' . $mime . '). Please upload a PDF, JPG, PNG, or WebP brochure.');
                }
                $rawBytes = file_get_contents($tmp);
                if ($rawBytes === false || strlen($rawBytes) === 0 || strlen($rawBytes) > 12582912) {
                    throw new RuntimeException('Brochure file must be under 12 MB.');
                }
                $dataUri = 'data:' . $mime . ';base64,' . base64_encode($rawBytes);
                rtxRegSetSetting($pdo, 'brochure_data', $dataUri);
                rtxRegSetSetting($pdo, 'brochure_mime', $mime);
                rtxRegSetSetting($pdo, 'brochure_filename', basename($origName));
                rtxRegSetSetting($pdo, 'brochure_has_file', '1');
                rtxRegSetSetting($pdo, 'brochure_ver', (string)time());
                $flashSuccess = 'Brochure file uploaded cleanly! Your share link https://retechnox.in/brochure now serves the new brochure.';
            } else {
                $flashSuccess = 'Brochure settings saved cleanly.';
            }
            rtxCacheInvalidate('brochure_meta_v1');
        } elseif ($action === 'clear_brochure_file') {
            rtxRegSetSetting($pdo, 'brochure_data', '');
            rtxRegSetSetting($pdo, 'brochure_mime', '');
            rtxRegSetSetting($pdo, 'brochure_filename', '');
            rtxRegSetSetting($pdo, 'brochure_has_file', '0');
            rtxRegSetSetting($pdo, 'brochure_ver', (string)time());
            rtxCacheInvalidate('brochure_meta_v1');
            $flashSuccess = 'Uploaded brochure file removed.';
        }
    } catch (Throwable $e) {
        $flashError = $e->getMessage();
    }
}

$settings = $pdo->query("
    SELECT setting_key, setting_value
    FROM reg_settings
    WHERE setting_key IN ('brochure_title','brochure_external_url','brochure_mime','brochure_filename','brochure_has_file','brochure_ver')
")->fetchAll(PDO::FETCH_KEY_PAIR);

$hasFile = !empty($settings['brochure_has_file']);
$brochureTitle = (string)($settings['brochure_title'] ?? 'Retechnox Official Brochure 2027');
$brochureExtUrl = (string)($settings['brochure_external_url'] ?? '');
$brochureFilename = (string)($settings['brochure_filename'] ?? '');
$brochureMime = (string)($settings['brochure_mime'] ?? '');
$shareUrl = 'https://retechnox.in/brochure';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Brochure Upload &amp; Share Link | Retechnox Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f1f5f9; color: #0c1d33; }
        .admin-top { background: linear-gradient(135deg, #050a14 0%, #0c1d33 100%); color: #fff; padding: 14px 20px; border-bottom: 3px solid #0ea5e9; }
        .panel-card { background: #fff; border: 1px solid #dbe7f3; border-radius: 14px; padding: 22px; box-shadow: 0 6px 18px rgba(12, 29, 51, 0.04); }
        .btn-accent { background: #0ea5e9; border-color: #0ea5e9; color: #fff; font-weight: 600; }
        .btn-accent:hover { background: #0284c7; border-color: #0284c7; color: #fff; }
    </style>
</head>
<body>
<div class="admin-top d-flex flex-wrap justify-content-between align-items-center gap-2">
    <div>
        <div class="small text-info fw-semibold">RETECHNOX ADMIN CONSOLE</div>
        <h5 class="mb-0 fw-bold"><i class="fas fa-file-pdf me-2 text-info"></i>Official Brochure &amp; Share Link Manager</h5>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <a href="../brochure" target="_blank" class="btn btn-sm btn-info fw-semibold text-dark"><i class="fas fa-external-link-alt me-1"></i> Open Live Brochure</a>
        <a href="admin.php" class="btn btn-sm btn-light fw-semibold"><i class="fas fa-arrow-left me-1"></i> Dashboard</a>
    </div>
</div>

<div class="container py-4">
    <?php if ($flashSuccess !== ''): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-1"></i> <?php echo htmlspecialchars($flashSuccess); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($flashError !== ''): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-triangle me-1"></i> <?php echo htmlspecialchars($flashError); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="panel-card mb-4">
        <h6 class="fw-bold mb-2"><i class="fas fa-share-alt text-primary me-1"></i> Shareable Retechnox Brochure Link</h6>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <code class="px-3 py-2 rounded bg-light border text-primary fw-bold fs-6" id="brochureShareLink"><?php echo htmlspecialchars($shareUrl); ?></code>
            <button type="button" class="btn btn-accent btn-sm" onclick="copyShareLink()"><i class="fas fa-copy me-1"></i> Copy Brochure Link</button>
            <a href="https://wa.me/?text=<?php echo rawurlencode($brochureTitle . ' — Download / View: ' . $shareUrl); ?>" target="_blank" class="btn btn-success btn-sm fw-semibold">
                <i class="fab fa-whatsapp me-1"></i> Share on WhatsApp
            </a>
            <a href="../brochure" target="_blank" class="btn btn-outline-primary btn-sm fw-semibold">Preview</a>
        </div>
        <div class="small text-secondary mt-2">
            This link is automatically connected to <strong>About Us</strong>, <strong>Summer Internship 2027</strong>, <strong>Internships</strong>, and the <strong>Website Footer</strong>.
        </div>
    </div>

    <div class="panel-card">
        <h5 class="fw-bold mb-3">Upload Official Brochure (PDF / Image) or Set External Link</h5>
        <form method="POST" enctype="multipart/form-data" class="row g-3">
            <input type="hidden" name="action" value="save_brochure">
            <div class="col-md-6">
                <label class="form-label small fw-bold">Brochure Title</label>
                <input type="text" name="brochure_title" class="form-control" value="<?php echo htmlspecialchars($brochureTitle); ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-bold">Upload Brochure File (PDF, JPG, PNG, WebP — Max 12 MB)</label>
                <input type="file" name="brochure_file" accept=".pdf,application/pdf,image/jpeg,image/png,image/webp" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label small fw-bold">Or External Brochure URL (Optional Google Drive PDF / Canva link if no file uploaded)</label>
                <input type="url" name="brochure_external_url" class="form-control" value="<?php echo htmlspecialchars($brochureExtUrl); ?>" placeholder="https://drive.google.com/...">
            </div>
            <div class="col-12 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-accent px-4"><i class="fas fa-save me-1"></i> Save Brochure</button>
            </div>
        </form>

        <?php if ($hasFile): ?>
            <hr>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="small">
                    <strong>Active Uploaded File:</strong> <?php echo htmlspecialchars($brochureFilename); ?>
                    <span class="badge bg-info text-dark ms-1"><?php echo htmlspecialchars($brochureMime); ?></span>
                </div>
                <form method="POST" onsubmit="return confirm('Remove uploaded brochure file?');">
                    <input type="hidden" name="action" value="clear_brochure_file">
                    <button type="submit" class="btn btn-outline-danger btn-sm">Remove Uploaded File</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" defer></script>
<script>
function copyShareLink() {
    const url = document.getElementById('brochureShareLink').textContent.trim();
    navigator.clipboard.writeText(url).then(() => {
        alert('Copied Brochure Share Link: ' + url);
    }).catch(() => {
        window.prompt('Copy Brochure Link:', url);
    });
}
</script>
</body>
</html>
