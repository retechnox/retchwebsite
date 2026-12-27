<?php
/**
 * Retechnox Official Brochure Share Endpoint (/brochure)
 * Serves uploaded PDF/Image brochure directly (with /tmp binary cache), redirects to
 * configured external Drive/PDF link, or renders an interactive printable Retechnox Brochure 2027.
 */
date_default_timezone_set('Asia/Kolkata');
require_once __DIR__ . '/includes/data_cache.php';

$isDownload = isset($_GET['download']) && $_GET['download'] === '1';
$isRaw = isset($_GET['raw']) && $_GET['raw'] === '1';

$cacheDir = sys_get_temp_dir() . '/rtx_brochure_cache';
$metaCacheKey = 'brochure_meta_v1';

$meta = rtxCacheGet($metaCacheKey, 3600);
if ($meta === null) {
    $meta = [
        'has_file' => 0,
        'mime' => '',
        'filename' => 'Retechnox-Official-Brochure-2027.pdf',
        'title' => 'Retechnox Official Brochure 2027',
        'external_url' => '',
        'ver' => '0',
    ];
    try {
        $pdo = include __DIR__ . '/db.php';
        if ($pdo instanceof PDO) {
            $rows = $pdo->query("
                SELECT setting_key, setting_value
                FROM reg_settings
                WHERE setting_key IN ('brochure_mime','brochure_filename','brochure_title','brochure_external_url','brochure_ver','brochure_has_file')
            ")->fetchAll(PDO::FETCH_KEY_PAIR);
            $meta['has_file'] = !empty($rows['brochure_has_file']) ? 1 : 0;
            $meta['mime'] = trim((string)($rows['brochure_mime'] ?? ''));
            $meta['filename'] = trim((string)($rows['brochure_filename'] ?? 'Retechnox-Official-Brochure-2027.pdf')) ?: 'Retechnox-Official-Brochure-2027.pdf';
            $meta['title'] = trim((string)($rows['brochure_title'] ?? 'Retechnox Official Brochure 2027')) ?: 'Retechnox Official Brochure 2027';
            $meta['external_url'] = trim((string)($rows['brochure_external_url'] ?? ''));
            $meta['ver'] = trim((string)($rows['brochure_ver'] ?? '0')) ?: '0';
            rtxCacheSet($metaCacheKey, $meta);
        }
    } catch (Throwable $e) {
        // Fallback gracefully to built-in interactive brochure if DB unavailable
    }
}

$streamFileBinary = static function (string $binary, string $mime, string $filename, bool $asAttachment): void {
    $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '-', $filename) ?: 'Retechnox-Brochure';
    header('Content-Type: ' . $mime);
    header('Content-Length: ' . strlen($binary));
    header('Content-Disposition: ' . ($asAttachment ? 'attachment' : 'inline') . '; filename="' . $safeName . '"');
    header('Cache-Control: public, max-age=3600');
    header('X-Content-Type-Options: nosniff');
    echo $binary;
    exit;
};

if (!empty($meta['has_file'])) {
    $binFile = $cacheDir . '/brochure_' . preg_replace('/[^a-zA-Z0-9_-]/', '', (string)$meta['ver']) . '.bin';
    $binary = is_file($binFile) ? @file_get_contents($binFile) : false;

    if ($binary === false || $binary === '') {
        try {
            $pdo = include __DIR__ . '/db.php';
            if ($pdo instanceof PDO) {
                $dataUri = (string)$pdo->query("SELECT setting_value FROM reg_settings WHERE setting_key = 'brochure_data' LIMIT 1")->fetchColumn();
                if ($dataUri !== '' && preg_match('#^data:([^;]+);base64,(.+)$#s', $dataUri, $m)) {
                    $decoded = base64_decode($m[2], true);
                    if ($decoded !== false && $decoded !== '') {
                        $binary = $decoded;
                        if (!is_dir($cacheDir)) {
                            @mkdir($cacheDir, 0755, true);
                        }
                        @file_put_contents($binFile, $binary, LOCK_EX);
                    }
                }
            }
        } catch (Throwable $e) {
            $binary = false;
        }
    }

    if ($binary !== false && $binary !== '') {
        $mime = strtolower((string)$meta['mime']);
        if ($mime === 'application/pdf' || $isDownload || $isRaw) {
            $streamFileBinary($binary, $mime ?: 'application/pdf', (string)$meta['filename'], $isDownload);
        }
        // Image brochure viewer page with share & download options
        $imgViewerMode = true;
    }
}

if (!empty($meta['external_url']) && empty($imgViewerMode)) {
    header('Location: ' . $meta['external_url'], true, 302);
    exit;
}

$shareUrl = 'https://retechnox.in/brochure';
$brochureTitle = (string)($meta['title'] ?? 'Retechnox Official Brochure 2027');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($brochureTitle); ?> | Retechnox Technologies LLP</title>
    <meta name="description" content="Official brochure for Retechnox Technologies LLP — KTU Internships, 2027 South India Mega Summer Internship Series (Apr–Jul), Workshops, Tuitions & Certifications.">
    <meta property="og:title" content="<?php echo htmlspecialchars($brochureTitle); ?> | Retechnox Technologies LLP">
    <meta property="og:description" content="Download or view the Retechnox Official Brochure — ISO Certified & MSME Registered Internships, 2027 Summer Series & Tech Courses.">
    <meta property="og:url" content="https://retechnox.in/brochure">
    <link href="assets/bootstrap.min.css?v=530a1" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #eef6ff; color: #0c1d33; margin: 0; }
        .b-topbar { background: linear-gradient(135deg, #050a14 0%, #0c1d33 100%); color: #fff; padding: 14px 0; border-bottom: 3px solid #0ea5e9; }
        .b-sheet { background: #fff; border: 1px solid #dbe7f3; border-top: 6px solid #0ea5e9; border-radius: 18px; padding: 30px; box-shadow: 0 18px 46px rgba(12, 29, 51, 0.08); }
        .b-chip { display: inline-flex; align-items: center; gap: 6px; background: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; border-radius: 999px; padding: 4px 12px; font-size: 0.74rem; font-weight: 700; }
        .b-topic-pill { display: inline-block; background: #f8fafc; border: 1px solid #dbe7f3; border-radius: 9px; padding: 6px 11px; font-size: 0.8rem; font-weight: 600; margin: 3px; color: #0c1d33; }
        @media (max-width: 767px) {
            html { font-size: 13.5px; }
            .b-sheet { padding: 16px 14px; border-radius: 14px; }
        }
        @media print {
            .no-print { display: none !important; }
            body { background: #fff; }
            .b-sheet { box-shadow: none; border: none; padding: 0; }
        }
    </style>
</head>
<body>
<div class="b-topbar no-print">
    <div class="container d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <img src="img/rtx-white.png?v=2" alt="Retechnox Logo" style="height:28px;">
            <div>
                <div class="fw-bold small text-info">RETECHNOX TECHNOLOGIES LLP</div>
                <div class="fw-bold"><?php echo htmlspecialchars($brochureTitle); ?></div>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <?php if (!empty($imgViewerMode)): ?>
                <a href="brochure?download=1" class="btn btn-info btn-sm fw-bold text-dark"><i class="fas fa-download me-1"></i> Download Brochure</a>
            <?php else: ?>
                <button type="button" onclick="window.print()" class="btn btn-info btn-sm fw-bold text-dark"><i class="fas fa-file-pdf me-1"></i> Save / Print PDF</button>
            <?php endif; ?>
            <button type="button" onclick="copyBrochureUrl()" id="copyBrBtn" class="btn btn-outline-light btn-sm fw-semibold"><i class="fas fa-link me-1"></i> Copy Share Link</button>
            <a href="https://wa.me/?text=<?php echo rawurlencode($brochureTitle . ' — View / Download: ' . $shareUrl); ?>" target="_blank" rel="noopener" class="btn btn-success btn-sm fw-semibold"><i class="fab fa-whatsapp me-1"></i> Share</a>
            <a href="index.php" class="btn btn-outline-info btn-sm">Website</a>
        </div>
    </div>
</div>

<div class="container py-4">
    <div class="b-sheet">
        <?php if (!empty($imgViewerMode)): ?>
            <div class="text-center">
                <img src="brochure?raw=1&amp;v=<?php echo urlencode((string)$meta['ver']); ?>" alt="<?php echo htmlspecialchars($brochureTitle); ?>" class="img-fluid rounded-3 border">
            </div>
        <?php else: ?>
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 border-bottom pb-3 mb-4">
                <div>
                    <span class="b-chip mb-2"><i class="fas fa-shield-alt"></i> ISO 9001:2015 Certified &bull; IAF Accredited &bull; Govt. MSME Registered</span>
                    <h1 class="h3 fw-bold mb-1">RETECHNOX TECHNOLOGIES LLP</h1>
                    <p class="small text-secondary mb-0">South India's Leading KTU Internships, 2027 Mega Summer Series, Technical Workshops &amp; Live Tuitions</p>
                </div>
                <div class="text-md-end small">
                    <div><strong>Share Link:</strong> <code><?php echo htmlspecialchars($shareUrl); ?></code></div>
                    <div><strong>WhatsApp:</strong> +91 62387 95437</div>
                    <div><strong>Email:</strong> Retechnox@gmail.com</div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="p-3 rounded-3 border h-100" style="background:#f8fafc;">
                        <h5 class="fw-bold text-primary mb-2"><i class="fas fa-sun me-1"></i> 2027 South India's Mega Summer Internship</h5>
                        <ul class="small mb-0 ps-3">
                            <li><strong>Months:</strong> April, May, June &amp; July 2027</li>
                            <li><strong>Durations:</strong> 1 Week, 2 Weeks, 1 Month, 2 Months &amp; 3 Months</li>
                            <li><strong>Modes:</strong> Fully Online (Google Meet + Recording) &amp; Offline</li>
                            <li><strong>Centers:</strong> Kochi (Ernakulam), Kozhikode &amp; Thiruvananthapuram</li>
                            <li><strong>Openings:</strong> Campus Ambassador &amp; Business Executive Dev Team</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="p-3 rounded-3 border h-100" style="background:#f8fafc;">
                        <h5 class="fw-bold text-primary mb-2"><i class="fas fa-award me-1"></i> Impact &amp; Certifications</h5>
                        <ul class="small mb-0 ps-3">
                            <li><strong>22,000+</strong> Students Trained Across India</li>
                            <li><strong>18,700+</strong> Verified Certificates Issued (KTU Activity Points)</li>
                            <li><strong>580+</strong> Hands-On Workshops, Drives &amp; Seminars</li>
                            <li><strong>400+</strong> Live &amp; Recorded Tuition Batches</li>
                            <li><strong>Special Group Offers:</strong> Discounts for 2–5, 6–10, 11–20 &amp; 20+ teams</li>
                        </ul>
                    </div>
                </div>
            </div>

            <h5 class="fw-bold mb-2"><i class="fas fa-laptop-code text-primary me-1"></i> Available Internship &amp; Training Topics</h5>
            <div class="mb-4">
                <?php
                require_once __DIR__ . '/includes/summer_prereg_system.php';
                foreach (rtxSummerPreRegGetTopics() as $tp):
                ?>
                    <span class="b-topic-pill"><?php echo htmlspecialchars($tp); ?></span>
                <?php endforeach; ?>
            </div>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top no-print">
                <div class="small text-secondary">Quick Links: <a href="summer-internship-2027">Summer 2027 Pre-Registration</a> &bull; <a href="all_internship.php">Internships</a> &bull; <a href="upcoming_events.php">Upcoming Dates</a></div>
                <a href="summer-internship-2027" class="btn btn-primary fw-bold px-4" style="background:#0ea5e9;border-color:#0ea5e9;">Pre-Register for 2027 &rarr;</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function copyBrochureUrl() {
    const url = 'https://retechnox.in/brochure';
    navigator.clipboard.writeText(url).then(() => {
        const btn = document.getElementById('copyBrBtn');
        if (btn) {
            btn.innerHTML = '<i class="fas fa-check me-1"></i> Link Copied!';
            setTimeout(() => { btn.innerHTML = '<i class="fas fa-link me-1"></i> Copy Share Link'; }, 2000);
        }
    }).catch(() => {
        window.prompt('Copy Brochure Share Link:', url);
    });
}
</script>
</body>
</html>
