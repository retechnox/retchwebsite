<?php
require_once __DIR__ . '/includes/tut_system.php';
require_once __DIR__ . '/includes/seo_head.php';
$activeNav = 'all_tut.php';

$bundle = rtxTutGetPublicData();
$topics = $bundle['topics'];
$packages = $bundle['packages'];
$settings = $bundle['settings'];

$legacyTutId = isset($_GET['tut_id']) ? (int)$_GET['tut_id'] : (isset($_GET['id']) ? (int)$_GET['id'] : 0);
$legacySummary = rtxTutGetLegacySummary($legacyTutId);
$preselectTopicId = isset($_GET['topic_id']) ? (int)$_GET['topic_id'] : 0;
$preselectTopic = trim((string)($_GET['topic'] ?? ($legacySummary['title'] ?? '')));
$initialMode = strtolower(trim((string)($_GET['mode'] ?? 'online')));
if ($initialMode !== 'offline') {
    $initialMode = 'online';
}

$qrSrc = rtxTutGetQrSrc($settings);
$upiId = trim((string)($settings['upi_id'] ?? 'techtopservice1@oksbi'));
$merchantName = trim((string)($settings['qr_merchant_name'] ?? 'Tech Top'));
$instaHandle = trim((string)($settings['insta_handle'] ?? '@retechnox'));
$instaDiscount = (int)($settings['insta_discount_amount'] ?? 40);
$waDisplay = trim((string)($settings['support_whatsapp'] ?? '+91 6238795437'));
$waSupportDigits = preg_replace('/\D+/', '', $waDisplay);
if ($waSupportDigits === '') {
    $waSupportDigits = '916238795437';
}
$offlineLocation = trim((string)($settings['offline_location'] ?? 'Ernakulam'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="<?php echo stripos($_SERVER['HTTP_USER_AGENT'] ?? '', 'SamsungBrowser') !== false ? 'light dark' : 'only light'; ?>">
    <meta name="supported-color-schemes" content="<?php echo stripos($_SERVER['HTTP_USER_AGENT'] ?? '', 'SamsungBrowser') !== false ? 'light dark' : 'only light'; ?>">
    <meta name="darkreader-lock">
    <meta name="theme-color" content="#ffffff">
    <script>if(/SamsungBrowser/i.test(navigator.userAgent)){document.documentElement.classList.add('rtx-samsung-browser');}</script>
<?php
    $regSeoTitle = $preselectTopic !== ''
        ? ('Register for ' . $preselectTopic . ' Tuition | Retechnox Technologies LLP')
        : 'Online & Offline KTU Tuition Registration | Retechnox Technologies LLP';
    $regSeoDesc = $preselectTopic !== ''
        ? ('Book your seat for the ' . $preselectTopic . ' tuition at Retechnox Technologies LLP (ISO Certified & MSME Registered). Live Google Meet classes, recorded backup, study notes & PYQ discussions.')
        : 'Register online or offline (' . $offlineLocation . ') for KTU B.Tech 2024 & 2019 scheme live & recorded tuitions at Retechnox Technologies LLP.';
    rtxRenderSeoHead([
        'title' => $regSeoTitle,
        'description' => $regSeoDesc,
        'canonical' => 'https://retechnox.in/tuition_register.php',
        'ogImage' => 'https://retechnox.in/img/2.jpg',
        'breadcrumbs' => [
            ['name' => 'Home', 'url' => 'https://retechnox.in/'],
            ['name' => 'Tuitions', 'url' => 'https://retechnox.in/all_tut.php'],
            ['name' => 'Register', 'url' => 'https://retechnox.in/tuition_register.php'],
        ],
    ]);
?>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" media="print" onload="this.media='all'">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    </noscript>
    <style>
        :root {
            --rtx-black: #050a14;
            --rtx-dark-blue: #0c1d33;
            --rtx-navy: #132f51;
            --rtx-light-blue: #38bdf8;
            --rtx-sky: #0ea5e9;
            --rtx-ice: #e0f2fe;
            --rtx-white: #ffffff;
        }
<?php include __DIR__ . '/includes/site_chrome_css.php'; ?>
        body {
            background: linear-gradient(180deg, #e0f2fe 0%, #f8fafc 45%, #f1f5f9 100%);
            color: #0c1d33;
            font-family: 'Poppins', sans-serif;
        }
        .reg-shell {
            max-width: 940px;
            margin: 0 auto;
            padding: 28px 16px 64px;
        }
        .reg-hero {
            background: linear-gradient(135deg, #0b3c70 0%, #0ea5e9 100%);
            color: #ffffff;
            border-radius: 18px;
            padding: 26px 24px;
            box-shadow: 0 14px 30px rgba(14, 165, 233, 0.22);
            margin-bottom: 22px;
        }
        .reg-hero .badge-pill {
            display: inline-block;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.35);
            color: #ffffff;
            border-radius: 999px;
            padding: 4px 12px;
            font-size: 0.74rem;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .reg-hero h1 {
            font-size: clamp(1.3rem, 2.5vw, 1.85rem);
            font-weight: 800;
            margin-bottom: 8px;
            color: #ffffff;
        }
        .schedule-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 12px;
        }
        .schedule-pill {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.28);
            border-radius: 10px;
            padding: 7px 12px;
            font-size: 0.8rem;
            color: #f8fafc;
        }
        .stepper {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }
        .step-pill {
            background: #ffffff;
            border: 1px solid #dbe7f3;
            border-radius: 12px;
            padding: 11px 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.82rem;
            font-weight: 600;
            color: #64748b;
            transition: all 0.2s ease;
        }
        .step-pill .step-num {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #e2e8f0;
            color: #475569;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }
        .step-pill.active {
            border-color: #0ea5e9;
            background: #e0f2fe;
            color: #0c4a6e;
            box-shadow: 0 4px 14px rgba(14, 165, 233, 0.15);
        }
        .step-pill.active .step-num {
            background: #0ea5e9;
            color: #ffffff;
        }
        .step-pill.done {
            border-color: #22c55e;
            background: #f0fdf4;
            color: #166534;
        }
        .step-pill.done .step-num {
            background: #16a34a;
            color: #ffffff;
        }
        .reg-card {
            background: #ffffff;
            border: 1px solid #dbe7f3;
            border-top: 5px solid #0ea5e9;
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 8px 24px rgba(12, 29, 51, 0.05);
            margin-bottom: 18px;
        }
        .section-heading {
            font-size: 1.05rem;
            font-weight: 700;
            color: #0c1d33;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .cap-input {
            text-transform: uppercase;
        }
        .mode-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .mode-card {
            border: 2px solid #cbd5e1;
            border-radius: 14px;
            padding: 16px;
            cursor: pointer;
            background: #f8fafc;
            transition: all 0.2s ease;
        }
        .mode-card:hover {
            border-color: #38bdf8;
        }
        .mode-card.active {
            border-color: #0ea5e9;
            background: #f0f9ff;
            box-shadow: 0 6px 18px rgba(14, 165, 233, 0.14);
        }
        .topic-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        .topic-item {
            border: 1.5px solid #dbe7f3;
            border-radius: 12px;
            padding: 13px 15px;
            cursor: pointer;
            background: #ffffff;
            transition: all 0.18s ease;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 12px;
        }
        .topic-item:hover:not(.disabled) {
            border-color: #0ea5e9;
            background: #f8fbff;
            transform: translateY(-1px);
        }
        .topic-item.selected {
            border: 2px solid #0284c7;
            background: #eff6ff;
            box-shadow: 0 4px 14px rgba(14, 165, 233, 0.16);
        }
        .topic-item.disabled {
            background: #f8fafc;
            border-color: #e2e8f0;
            opacity: 0.62;
            cursor: not-allowed;
        }
        .topic-details-snippet {
            font-size: 0.78rem;
            color: #475569;
            margin-top: 4px;
            line-height: 1.45;
            white-space: pre-line;
        }
        .rtx-choice-check {
            width: 22px;
            height: 22px;
            border-radius: 6px;
            border: 2px solid #94a3b8;
            background: #ffffff;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.72rem;
            flex-shrink: 0;
            margin-top: 2px;
            transition: all 0.16s ease;
        }
        .selected .rtx-choice-check {
            border-color: #0284c7;
            background: #0284c7;
            color: #ffffff;
        }
        .rtx-choice-radio {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            border: 2px solid #94a3b8;
            background: #ffffff;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.68rem;
            flex-shrink: 0;
            transition: all 0.16s ease;
        }
        .selected .rtx-choice-radio {
            border-color: #0284c7;
            background: #0284c7;
            color: #ffffff;
        }
        .topic-info-col {
            min-width: 0;
            flex: 1;
        }
        .batch-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 12px;
        }
        .batch-card {
            border: 2px solid #cbd5e1;
            border-radius: 12px;
            padding: 14px;
            cursor: pointer;
            background: #ffffff;
        }
        .batch-card.selected {
            border-color: #0ea5e9;
            background: #e0f2fe;
        }
        .batch-card.disabled {
            background: #f1f5f9;
            opacity: 0.65;
            cursor: not-allowed;
        }
        .pkg-item {
            border: 1.5px solid #dbe7f3;
            border-radius: 12px;
            padding: 13px 15px;
            cursor: pointer;
            background: #ffffff;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
            transition: all 0.18s ease;
        }
        .pkg-item:hover {
            border-color: #0ea5e9;
            background: #f8fbff;
        }
        .pkg-item.selected {
            border: 2px solid #0284c7;
            background: #eff6ff;
            box-shadow: 0 4px 12px rgba(14, 165, 233, 0.14);
        }
        .info-alert-box {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-left: 4px solid #0284c7;
            border-radius: 12px;
            padding: 14px 16px;
            font-size: 0.84rem;
            color: #0c4a6e;
        }
        .group-alert-box {
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-left: 4px solid #d97706;
            border-radius: 12px;
            padding: 16px;
            color: #78350f;
        }
        .qr-frame {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 20px;
            text-align: center;
        }
        .qr-frame img {
            max-width: 240px;
            width: 100%;
            height: auto;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            padding: 6px;
        }
        .summary-table td {
            padding: 7px 10px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 0.88rem;
        }
        .summary-table tr:last-child td {
            border-bottom: none;
        }
        .wa-group-card {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-left: 4px solid #16a34a;
            border-radius: 12px;
            padding: 16px;
        }
        .preview-thumb {
            max-width: 240px;
            max-height: 220px;
            border-radius: 10px;
            border: 1px solid #cbd5e1;
            display: none;
            margin-top: 10px;
        }
        .tuition-poster-preview {
            max-width: 100%;
            max-height: 440px;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            display: block;
            margin: 10px auto 0;
            object-fit: contain;
        }
        .rtx-field-missing {
            border-color: #dc2626 !important;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.16) !important;
        }
        @media (max-width: 680px) {
            .reg-shell { padding: 14px 12px 54px; }
            .reg-hero { padding: 18px 16px; border-radius: 14px; margin-bottom: 14px; }
            .stepper { grid-template-columns: repeat(3, 1fr); gap: 6px; margin-bottom: 14px; }
            .step-pill { flex-direction: column; text-align: center; gap: 4px; padding: 8px 6px; font-size: 0.7rem; line-height: 1.2; }
            .step-pill .step-num { width: 24px; height: 24px; font-size: 0.75rem; }
            .mode-grid, .topic-grid, .batch-grid { grid-template-columns: 1fr; }
            .reg-card { padding: 16px 14px; border-radius: 14px; }
            .topic-item { padding: 11px 12px; flex-wrap: wrap; }
        }
        #rtxSubmitLoader {
            position: fixed;
            inset: 0;
            z-index: 9999;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(6px);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.18s ease;
        }
        #rtxSubmitLoader.active {
            opacity: 1;
            pointer-events: auto;
        }
        .rtx-submit-ring {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            border: 4px solid #dcfce7;
            border-top-color: #16a34a;
            border-right-color: #0ea5e9;
            animation: rtxRegSpin 0.75s linear infinite;
            margin-bottom: 14px;
        }
        .rtx-submit-bar-wrap {
            width: 230px;
            height: 6px;
            background: #e2e8f0;
            border-radius: 999px;
            overflow: hidden;
            margin-top: 12px;
        }
        .rtx-submit-bar {
            width: 45%;
            height: 100%;
            background: linear-gradient(90deg, #16a34a, #0ea5e9);
            border-radius: 999px;
            animation: rtxRegSweep 1.1s ease-in-out infinite;
        }
        @keyframes rtxRegSpin { to { transform: rotate(360deg); } }
        @keyframes rtxRegSweep {
            0% { transform: translateX(-110%); }
            100% { transform: translateX(240%); }
        }
        #rtxExitModal {
            position: fixed;
            inset: 0;
            z-index: 10000;
            background: rgba(12, 29, 51, 0.6);
            backdrop-filter: blur(4px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 16px;
        }
        #rtxExitModal.active {
            display: flex;
        }
        .rtx-exit-box {
            background: #ffffff;
            border-radius: 18px;
            max-width: 420px;
            width: 100%;
            padding: 24px 22px;
            box-shadow: 0 22px 48px rgba(12, 29, 51, 0.25);
            text-align: center;
            border-top: 5px solid #f59e0b;
        }
        @keyframes rtxFocusPulse {
            0%, 100% { box-shadow: 0 8px 24px rgba(220, 38, 38, 0.16), 0 0 0 0 rgba(245, 158, 11, 0.45); }
            50% { box-shadow: 0 12px 30px rgba(220, 38, 38, 0.24), 0 0 0 6px rgba(245, 158, 11, 0); }
        }
        .rtx-final-step-focus {
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            border: 2.5px solid #dc2626;
            border-radius: 14px;
            animation: rtxFocusPulse 2.2s ease-in-out infinite;
        }
    </style>
</head>
<body>
<?php include __DIR__ . '/includes/site_header.php'; ?>

<div class="reg-shell">
    <div class="reg-hero">
        <span class="badge-pill"><i class="fas fa-chalkboard-teacher me-1"></i> RETECHNOX TECHNOLOGIES LLP • ISO CERTIFIED &amp; MSME REGISTERED</span>
        <?php
            $displayBannerTitle = trim((string)($settings['banner_title'] ?? 'KTU TUITION — LIVE & RECORDED CLASSES 2026–2027'));
            $displayBannerTitle = preg_replace('/\bONLINE\s*\/\s*OFFLINE\s+/i', '', $displayBannerTitle);
            if (stripos($displayBannerTitle, 'KTU') === false) {
                $displayBannerTitle = 'KTU TUITION — ' . $displayBannerTitle;
            }
        ?>
        <h1><?php echo htmlspecialchars($displayBannerTitle); ?></h1>
        <p class="mb-2" style="opacity:0.96;font-size:0.92rem;">
            100% KTU Exam-Oriented Crash &amp; Semester Tuitions &mdash; Even students with zero prior knowledge can understand &amp; score high!
        </p>
        <div class="d-flex flex-wrap gap-2 mt-2">
            <span class="px-2 py-1 rounded-pill fw-semibold" style="font-size:0.78rem;background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.38);">
                <i class="fas fa-bolt text-warning me-1"></i> Starts from Absolute Basics
            </span>
            <span class="px-2 py-1 rounded-pill fw-semibold" style="font-size:0.78rem;background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.38);">
                <i class="fas fa-bullseye text-warning me-1"></i> Repeated Topics &amp; PYQs
            </span>
            <span class="px-2 py-1 rounded-pill fw-semibold" style="font-size:0.78rem;background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.38);">
                <i class="fas fa-video me-1"></i> Live Google Meet + Recorded Classes
            </span>
            <span class="px-2 py-1 rounded-pill fw-semibold" style="font-size:0.78rem;background:rgba(255,255,255,0.2);border:1px solid rgba(255,255,255,0.38);">
                <i class="fas fa-file-alt text-warning me-1"></i> Study Notes &amp; Doubt Sessions
            </span>
        </div>
        <?php if ($legacySummary): ?>
            <div class="mt-3 p-2 px-3 rounded" style="background:rgba(255,255,255,0.16);font-size:0.85rem;">
                Selected Program Link: <strong><?php echo htmlspecialchars($legacySummary['title']); ?></strong>
            </div>
        <?php endif; ?>
    </div>

    <!-- Stepper -->
    <div class="stepper" id="stepperBar">
        <div class="step-pill active" id="pillStep1">
            <span class="step-num">1</span>
            <span>Tuition Details &amp; Selection</span>
        </div>
        <div class="step-pill" id="pillStep2">
            <span class="step-num">2</span>
            <span>Fee Details &amp; QR Payment</span>
        </div>
        <div class="step-pill" id="pillStep3">
            <span class="step-num">3</span>
            <span>Final Process &amp; WhatsApp Groups</span>
        </div>
    </div>

    <div id="globalError" class="alert alert-danger d-none" role="alert"></div>

    <!-- STEP 1 -->
    <div id="step1Pane">
        <div class="reg-card">
            <div class="section-heading">
                <i class="fas fa-user-graduate text-info"></i> Section 1: Student Details
            </div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">
                        YOUR NAME <span class="text-muted fw-normal">(IN CAPITAL LETTERS)</span> <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control cap-input" id="studentName" placeholder="FULL NAME IN CAPITAL LETTERS" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">
                        NAME OF COLLEGE <span class="text-muted fw-normal">(IN CAPITAL LETTERS)</span> <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control cap-input" id="collegeName" placeholder="FULL COLLEGE NAME IN CAPITAL LETTERS" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">WHATSAPP NUMBER <span class="text-danger">*</span></label>
                    <input type="tel" class="form-control" id="whatsappNumber" placeholder="10-digit WhatsApp number" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">MAIL ID <span class="text-danger">*</span></label>
                    <input type="email" class="form-control" id="emailAddress" placeholder="you@example.com" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">SEMESTER &amp; BRANCH <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <select class="form-select" id="semester" required style="max-width:46%;">
                            <option value="">Sem</option>
                            <option value="S1">S1</option>
                            <option value="S2">S2</option>
                            <option value="S3">S3</option>
                            <option value="S4">S4</option>
                            <option value="S5">S5</option>
                            <option value="S6">S6</option>
                            <option value="S7">S7</option>
                            <option value="S8">S8</option>
                            <option value="Diploma">Diploma</option>
                            <option value="+1/+2">+1 / +2</option>
                            <option value="Other">Other</option>
                        </select>
                        <select class="form-select" id="branch" required>
                            <option value="">Branch</option>
                            <option value="CSE">CSE</option>
                            <option value="ECE">ECE</option>
                            <option value="EEE">EEE</option>
                            <option value="ME">ME</option>
                            <option value="CE">CE</option>
                            <option value="AI & ML / Data Science">AI &amp; ML</option>
                            <option value="IT">IT</option>
                            <option value="Robotics">Robotics</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- 1) S1 TUITION & 2) S2 TUITION (Direct Selection Below Student Details) -->
        <div class="reg-card" id="s1SectionCard">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <div class="section-heading mb-0">
                    <i class="fas fa-layer-group text-info"></i> 1) S1 TUITION <span class="text-danger">*</span>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle" id="s1CountBadge">0 Selected</span>
                </div>
                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">
                    1 Sub: ₹199 &bull; 2 Subs: ₹399 &bull; All 3 Offer: ₹550 Only
                </span>
            </div>
            <p class="small text-muted mb-3">
                Tick the S1 subject(s) you want to join. Selecting all 3 automatically applies the <strong>₹550 Combo Offer</strong>.
            </p>
            <div id="s1TopicsGrid" class="d-flex flex-column gap-2"></div>
            <div id="s1PriceBanner" class="info-alert-box mt-3 mb-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <span><i class="fas fa-tags me-1"></i> <span id="s1PriceBannerText">Select 1 subject (₹199), 2 subjects (₹399), or all 3 subjects (₹550 only).</span></span>
                <strong class="text-primary fs-6" id="s1PriceTotalBadge">₹0</strong>
            </div>
        </div>

        <div class="reg-card" id="s2SectionCard">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <div class="section-heading mb-0">
                    <i class="fas fa-laptop-code text-info"></i> 2) S2 TUITION
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle">Basic &amp; Offer Plans</span>
                </div>
                <button type="button" class="btn btn-sm fw-bold px-3 d-none" id="clearS2Btn" onclick="clearS2Selection()" style="background:#ef4444;color:#ffffff;border:none;border-radius:999px;box-shadow:0 4px 12px rgba(239,68,68,0.35);">
                    <i class="fas fa-times-circle me-1"></i> Deselect S2
                </button>
            </div>
            <div id="s2TopicsWrap" class="d-flex flex-column gap-2"></div>
        </div>

        <!-- Optional Other + Selected Summary Strip -->
        <div class="reg-card">
            <div class="p-3 rounded border mb-3" style="background:#f8fafc;">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="otherTuitionToggle" onchange="toggleOtherTuition()">
                    <label class="form-check-label small fw-bold text-dark" for="otherTuitionToggle">
                        Other Tuition Subject (Specify if not listed in S1 / S2)
                    </label>
                </div>
                <input type="text" class="form-control form-control-sm d-none" id="otherTuitionInput" placeholder="Enter custom Tuition Subject name / code..." oninput="onOtherTuitionInput()">
            </div>

            <div id="selectionSummaryBox" class="p-3 rounded border" style="background:#eff6ff;border-color:#bfdbfe !important;">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <div class="small text-muted fw-semibold">YOUR SELECTED TUITION &amp; PLAN</div>
                        <div class="fw-bold text-dark" id="liveSummaryTitle">No tuition selected yet</div>
                        <div class="small text-primary" id="liveSummaryPlan">Tick subject(s) in 1) S1 or choose an option in 2) S2 above</div>
                    </div>
                    <div class="text-end">
                        <div class="small text-muted">Tuition Fee</div>
                        <div class="fs-4 fw-bold text-primary" id="liveSummaryFee">₹0</div>
                    </div>
                </div>
            </div>

            <div id="groupActionRow" class="mt-3 d-none">
                <button type="button" class="btn btn-warning btn-lg w-100 fw-bold" onclick="submitGroupEnquiry()" id="groupSubmitBtn">
                    <i class="fas fa-paper-plane me-2"></i> Submit 20+ Group Tuition Enquiry (No Payment Required)
                </button>
            </div>
        </div>

        <div class="d-flex justify-content-end" id="step1NextRow">
            <button type="button" class="btn btn-primary btn-lg px-4 fw-bold" onclick="goToStep2()">
                Continue to Section 2 (Fee Details &amp; QR Payment) <i class="fas fa-arrow-right ms-2"></i>
            </button>
        </div>
    </div>

    <!-- STEP 2 -->
    <div id="step2Pane" class="d-none">
        <div class="reg-card">
            <div class="section-heading">
                <i class="fas fa-receipt text-info"></i> Section 2: REGISTRATION FEE DETAILS &amp; QR PAYMENT
            </div>

            <!-- Fee Schedule Callout matching Google Form Section 2 -->
            <div class="info-alert-box mb-4">
                <div class="fw-bold mb-1">REGISTRATION FEE DETAILS (Current Active Options)</div>
                <div class="small mb-2"><?php echo htmlspecialchars((string)($settings['referral_note'] ?? 'Payment amount depends on the tuition option you select:')); ?></div>
                <ul class="mb-2 ps-3 small" id="feeScheduleBulletList"></ul>
                <div class="small">
                    Please make the payment using the QR code / UPI ID below. After completing payment, upload your screenshot in Step 3 (or share screenshot with your <strong>Name, College Name, and Registered Tuition Name</strong> to <strong><?php echo htmlspecialchars($waDisplay); ?></strong>).
                </div>
            </div>

            <div class="row g-4 align-items-start">
                <div class="col-md-6">
                    <table class="table summary-table mb-3">
                        <tr><td class="text-muted">Student Name</td><td class="fw-semibold" id="sumName"></td></tr>
                        <tr><td class="text-muted">College Name</td><td class="fw-semibold" id="sumCollege"></td></tr>
                        <tr><td class="text-muted">Selected Tuition(s)</td><td class="fw-semibold" id="sumTopic"></td></tr>
                        <tr><td class="text-muted">Dates / Time</td><td class="fw-semibold" id="sumDates"></td></tr>
                        <tr><td class="text-muted">Selected Plan</td><td class="fw-semibold" id="sumPkg"></td></tr>
                        <tr><td class="text-muted">Tuition Fee</td><td class="fw-semibold" id="sumUnitFee"></td></tr>
                        <tr id="sumDiscountRow" class="d-none"><td class="text-success fw-semibold">Instagram ₹40 Offer</td><td class="text-success fw-bold" id="sumDiscountAmt"></td></tr>
                        <tr>
                            <td class="fw-bold fs-6">Total Payable</td>
                            <td class="fw-bold fs-5 text-primary" id="sumTotalFee"></td>
                        </tr>
                    </table>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">TRANSACTION ID OF PAYMENT <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-lg" id="transactionId" placeholder="Enter 12-digit UTR / UPI Transaction ID">
                        <div class="form-text">Duplicate Transaction IDs are automatically blocked.</div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="qr-frame">
                        <div class="small fw-bold text-uppercase text-muted mb-2">DO PAYMENT USING THE QR CODE</div>
                        <img src="<?php echo htmlspecialchars($qrSrc); ?>" alt="Retechnox Tuition Payment QR Code">
                        <div class="mt-3 fw-bold text-dark"><?php echo htmlspecialchars($merchantName); ?></div>
                        <div class="d-flex justify-content-center align-items-center gap-2 mt-1 flex-wrap">
                            <code id="upiCodeText" class="px-2 py-1 rounded bg-white border text-primary fw-bold"><?php echo htmlspecialchars($upiId); ?></code>
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="copyUpiId()" id="copyUpiBtn">
                                <i class="fas fa-copy me-1"></i> Copy UPI ID
                            </button>
                        </div>
                        <div class="small text-muted mt-2">
                            Scan &amp; pay the exact Total Payable shown on the left, enter your Transaction ID, and continue to Step 3.
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex justify-content-between">
            <button type="button" class="btn btn-outline-secondary px-4" onclick="goToStep(1)">
                <i class="fas fa-arrow-left me-1"></i> Back
            </button>
            <button type="button" class="btn btn-primary btn-lg px-4 fw-bold" onclick="goToStep3()">
                Continue to Section 3 (Final Process) <i class="fas fa-arrow-right ms-2"></i>
            </button>
        </div>
    </div>

    <!-- STEP 3 -->
    <div id="step3Pane" class="d-none">
        <div class="reg-card">
            <div class="section-heading">
                <i class="fas fa-cloud-upload-alt text-info"></i> Section 3: FINAL PROCESS
            </div>

            <!-- 1. Screenshot Upload + WhatsApp Proof Confirmation -->
            <div class="mb-4 p-3 rounded border" style="background:#f8fafc;">
                <label class="form-label fw-bold">1. Upload Payment Screenshot <span class="text-danger">*</span></label>
                <p class="small text-muted mb-2">
                    Upload your payment screenshot here (automatically compressed and saved securely to Retechnox Google Drive &amp; Excel Sheet).
                </p>
                <input type="file" class="form-control mb-2" id="screenshotInput" accept="image/*" onchange="handleScreenshotSelect(this)">
                <div id="screenshotCompressNote" class="small text-success fw-semibold mt-1 d-none"></div>
                <img id="screenshotPreview" class="preview-thumb mb-3" alt="Screenshot Preview">

                <div class="pt-2 border-top mt-2">
                    <div class="fw-semibold small mb-2">
                        Send payment screenshot to <strong><?php echo htmlspecialchars($waDisplay); ?></strong>?
                        <span class="text-muted fw-normal">(Must send your name, college name &amp; registered Tuition name in screenshot description)</span>
                        <span class="text-danger">*</span>
                    </div>
                    <div class="d-flex flex-wrap gap-3 align-items-center">
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="waProofSent" id="waProofYes" value="YES" checked>
                            <label class="form-check-label small fw-semibold" for="waProofYes">YES</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="waProofSent" id="waProofNo" value="NO">
                            <label class="form-check-label small fw-semibold" for="waProofNo">NO (Uploaded above)</label>
                        </div>
                        <a href="#" target="_blank" rel="noopener" id="step3WaDirectBtn" class="btn btn-sm btn-outline-success ms-auto">
                            <i class="fab fa-whatsapp me-1"></i> Send Screenshot on WhatsApp Now
                        </a>
                    </div>
                </div>
            </div>

            <!-- 2. WhatsApp Group Links (for ALL selected topics & matching option) + DONE Checkbox -->
            <div class="wa-group-card mb-4">
                <h6 class="fw-bold text-success mb-2">
                    <i class="fab fa-whatsapp me-1"></i> 2. Join Your Tuition WhatsApp Group(s) <span class="text-danger">*</span>
                </h6>
                <p class="small mb-3" style="color:#14532d;">
                    <?php echo htmlspecialchars((string)($settings['whatsapp_instruction'] ?? 'Join the WhatsApp group by copying the link below. Please request to join the group only after making the payment. You will be accepted into the group after verification within 24 hours.')); ?>
                </p>

                <div id="waLinksContainer" class="d-flex flex-column gap-2 mb-3"></div>

                <div id="waNoLinkNote" class="small text-muted d-none mb-2">
                    WhatsApp group invite link for your selected tuition will be shared directly on WhatsApp after payment verification.
                </div>

                <div class="form-check pt-2 border-top border-success-subtle">
                    <input class="form-check-input" type="checkbox" id="waGroupDoneCheck">
                    <label class="form-check-label small fw-bold text-success" for="waGroupDoneCheck">
                        DONE (I have copied / opened the WhatsApp group link(s) above) <span class="text-danger">*</span>
                    </label>
                </div>
            </div>

            <!-- 3. Want an Extra ₹40 Discount? (OK Checkbox) -->
            <div class="p-3 rounded border mb-4" style="background:#fdf2f8;border-color:#fbcfe8 !important;">
                <div class="fw-bold text-dark mb-1">Want an Extra ₹<?php echo $instaDiscount; ?> Discount?</div>
                <p class="small text-muted mb-2">
                    Share our tuition program poster on your <strong>Instagram Story</strong> and get rewarded!<br>
                    &bull; <strong>Follow</strong> and <strong>Tag</strong> us on Instagram: <strong><?php echo htmlspecialchars($instaHandle); ?></strong><br>
                    &bull; <strong>Send a Screenshot</strong> of your story to our WhatsApp number: <strong><?php echo htmlspecialchars($waDisplay); ?></strong><br>
                    Once verified, you'll receive a <strong>₹<?php echo $instaDiscount; ?> discount / refund per student</strong>!
                </p>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="instaFollowed" onchange="updateStep2Totals()">
                    <label class="form-check-label fw-bold small text-dark" for="instaFollowed">
                        <i class="fab fa-instagram text-danger me-1"></i> OK &mdash; Claim ₹<?php echo $instaDiscount; ?> Instagram Story Offer
                    </label>
                </div>
            </div>

            <!-- 4. Separate REFFERAL CODE and COMMENTS -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-bold small">REFERRAL CODE</label>
                    <input type="text" class="form-control" id="referralCode" placeholder="Optional: Enter referral code if you have one">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-bold small">COMMENTS</label>
                    <input type="text" class="form-control" id="commentsInput" placeholder="Optional: Any doubts, comments, or batch notes">
                </div>
            </div>

            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" id="confirmAccuracy">
                <label class="form-check-label small fw-semibold" for="confirmAccuracy">
                    I confirm that my certificate name, college name, selected tuition(s), and payment screenshot are accurate.
                </label>
            </div>
        </div>

        <div class="d-flex justify-content-between">
            <button type="button" class="btn btn-outline-secondary px-4" onclick="goToStep(2)">
                <i class="fas fa-arrow-left me-1"></i> Back
            </button>
            <button type="button" class="btn btn-success btn-lg px-4 fw-bold" id="finalSubmitBtn" onclick="submitFinalRegistration()">
                <i class="fas fa-check-circle me-2"></i> Submit Tuition Registration
            </button>
        </div>
    </div>

    <!-- SUCCESS SCREEN -->
    <div id="successPane" class="d-none">
        <div class="reg-card text-center py-3 py-md-4 px-3 px-md-5" style="border-top:5px solid #16a34a;">
            <div class="d-flex flex-column align-items-center mb-3">
                <div class="d-inline-flex align-items-center gap-2 mb-1">
                    <span class="d-inline-flex align-items-center justify-content-center" style="width:42px;height:42px;border-radius:50%;background:#dcfce7;color:#16a34a;font-size:1.25rem;">
                        <i class="fas fa-check"></i>
                    </span>
                    <h2 class="fw-bold mb-0 fs-3" style="color:#0c1d33;" id="successHeadline">Registration Successful!</h2>
                </div>
                <p class="text-secondary small mb-2" id="successSubtext">Your registration is confirmed! Complete the important final WhatsApp step below.</p>
                <div class="d-inline-flex align-items-center gap-2 bg-light border rounded-pill px-3 py-1">
                    <span class="text-secondary small">Reg ID:</span>
                    <strong class="text-primary" id="successRegId">RTX-TUT-</strong>
                    <button type="button" id="copySuccessRegIdBtn" class="btn btn-link btn-sm p-0 text-primary" onclick="copySuccessRegId()" title="Copy Registration ID">
                        <i class="fas fa-copy"></i>
                    </button>
                </div>
            </div>

            <!-- FOCUSED IMPORTANT FINAL VERIFICATION STEP -->
            <div id="successWaFocusBox" class="mx-auto text-start p-3 p-md-4 mb-4 rtx-final-step-focus" style="max-width:560px;">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                    <span class="badge bg-danger text-white px-2 py-1" style="font-size:0.75rem;letter-spacing:0.6px;">
                        <i class="fas fa-exclamation-triangle me-1"></i> IMPORTANT — FINAL VERIFICATION STEP
                    </span>
                    <span class="small fw-bold text-danger" id="successWaReqLabel">Required for All Students</span>
                </div>
                <h5 class="fw-bold text-dark mb-2" style="font-size:1rem;" id="successWaHeading">
                    Send Payment Screenshot on WhatsApp to <span class="text-danger"><?php echo htmlspecialchars($waDisplay); ?></span>
                </h5>
                <ul class="small text-dark ps-3 mb-2" style="line-height:1.55;" id="successWaBullets">
                    <li>Attach your <strong>Payment Screenshot</strong></li>
                    <li>Include your <strong>Full Name</strong>, <strong>College Name</strong>, and <strong>Registered Tuition Subject(s)</strong></li>
                    <li>Tap the green button below — your details are pre-filled automatically!</li>
                </ul>
                <div id="successWaBtnWrap" class="d-grid gap-2 mt-3"></div>
            </div>

            <div class="text-start mx-auto mb-3" style="max-width:560px;">
                <div class="small fw-bold text-secondary mb-1 text-uppercase" style="letter-spacing:0.5px;">Registration Summary</div>
                <div id="successDetailsBox" class="bg-light border rounded-3 p-3" style="font-size:0.85rem;"></div>
            </div>

            <div class="d-flex justify-content-center gap-2 flex-wrap pt-2 border-top">
                <button type="button" class="btn btn-outline-primary fw-semibold px-3" onclick="window.location.reload()">
                    <i class="fas fa-plus-circle me-1"></i> Register Another Student
                </button>
                <a href="upcoming_events.php" class="btn btn-primary fw-semibold px-3">
                    <i class="fas fa-calendar-alt me-1"></i> Back to Upcoming Events
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Submit Loading Overlay -->
<div id="rtxSubmitLoader" aria-hidden="true">
    <div class="rtx-submit-ring"></div>
    <h5 class="fw-bold text-dark mb-1" id="rtxSubmitLoaderTitle">Submitting Your Tuition Registration...</h5>
    <p class="text-muted small mb-0 text-center px-3" id="rtxSubmitLoaderSub">Securing your seat &amp; syncing with Google Drive Excel Sheets.</p>
    <div class="rtx-submit-bar-wrap"><div class="rtx-submit-bar"></div></div>
</div>

<!-- Back / Leave Confirmation Modal -->
<div id="rtxExitModal" role="dialog" aria-modal="true" aria-labelledby="rtxExitTitle">
    <div class="rtx-exit-box">
        <div class="mb-2 text-warning" style="font-size:2rem;"><i class="fas fa-exclamation-triangle"></i></div>
        <h5 class="fw-bold text-dark mb-2" id="rtxExitTitle">Leave Tuition Registration?</h5>
        <p class="text-muted small mb-3">Your entered student details, selected subjects, or payment progress will be cleared if you leave now.</p>
        <div class="d-flex justify-content-center gap-2">
            <button type="button" class="btn btn-outline-secondary px-3" onclick="closeExitModal()">Stay on Form</button>
            <button type="button" class="btn btn-danger px-3 fw-semibold" onclick="confirmLeavePage()">Yes, Leave Page</button>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/site_footer.php'; ?>
<?php include __DIR__ . '/includes/social_modal.php'; ?>

<!-- Subject Details Popup Modal -->
<div class="modal fade" id="topicDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content" style="border-radius:16px;border-top:5px solid #0ea5e9;">
            <div class="modal-header">
                <div>
                    <span class="badge bg-info-subtle text-info-emphasis mb-1" id="tdModalGroup">KTU Tuition Details</span>
                    <h5 class="modal-title fw-bold mb-0" id="tdModalTitle">Tuition Subject Details</h5>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge bg-light text-dark border" id="tdModalDates"></span>
                    <span class="badge bg-primary" id="tdModalPrice"></span>
                    <span class="badge bg-success-subtle text-success border border-success-subtle" id="tdModalSeats"></span>
                </div>
                <div id="tdModalBody" class="p-3 rounded border bg-light small" style="white-space:pre-line;line-height:1.6;"></div>
                <div id="tdModalPosterWrap" class="text-center"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary fw-semibold" data-bs-dismiss="modal">Close Details</button>
            </div>
        </div>
    </div>
</div>

<script>
const RTX_TOPICS = <?php echo json_encode($topics, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
const RTX_PACKAGES = <?php echo json_encode($packages, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
const RTX_WA_SUPPORT = <?php echo json_encode($waSupportDigits); ?>;
const RTX_WA_DISPLAY = <?php echo json_encode($waDisplay); ?>;

const state = {
    step: 1,
    mode: 'online',
    s1TopicIds: [],
    s2Selected: false,
    s2TopicId: 0,
    s2Option: 'tuition_only', // 'tuition_only' | 'tuition_internship'
    otherChecked: false,
    otherText: '',
    teamSize: 1,
    screenshotBase64: '',
};

function esc(str) {
    return String(str || '').replace(/[&<>"']/g, s => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[s]));
}

function clearMissingHighlight() {
    document.querySelectorAll('.rtx-field-missing').forEach(node => node.classList.remove('rtx-field-missing'));
    document.querySelectorAll('.rtx-inline-err').forEach(node => node.remove());
}

function showError(msg, focusTarget) {
    const el = document.getElementById('globalError');
    clearMissingHighlight();
    if (!msg) {
        el.classList.add('d-none');
        el.textContent = '';
        return;
    }
    el.textContent = msg;
    el.classList.remove('d-none');

    const targetEl = typeof focusTarget === 'string'
        ? document.getElementById(focusTarget)
        : (focusTarget && focusTarget.nodeType === 1 ? focusTarget : null);

    if (targetEl) {
        targetEl.classList.add('rtx-field-missing');
        const note = document.createElement('div');
        note.className = 'rtx-inline-err text-danger small fw-semibold mt-1';
        note.innerHTML = `<i class="fas fa-exclamation-circle me-1"></i> ${esc(msg)}`;
        if (targetEl.type === 'checkbox' && targetEl.parentNode) {
            targetEl.parentNode.appendChild(note);
        } else if (targetEl.parentNode) {
            targetEl.parentNode.insertBefore(note, targetEl.nextSibling);
        }
        targetEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
        if (typeof targetEl.focus === 'function') {
            try { targetEl.focus({ preventScroll: true }); } catch (ignore) {}
        }
        const onceClear = () => { clearMissingHighlight(); };
        targetEl.addEventListener('input', onceClear, { once: true });
        targetEl.addEventListener('change', onceClear, { once: true });
        targetEl.addEventListener('click', onceClear, { once: true });
    } else {
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
}

function classifyTopicSection(t) {
    const grp = String(t.program_group || '').trim().toLowerCase();
    const nm = String(t.topic_name || '').trim().toLowerCase();
    if (
        grp.includes('s2') ||
        /\bs2\b/i.test(nm) ||
        nm.includes('gxest204') ||
        nm.includes('programming in c') ||
        Number(t.allow_internship || 0) === 1
    ) {
        return 's2';
    }
    return 's1';
}

function getS1CatalogTopics() {
    return RTX_TOPICS.filter(t => Number(t.online_enabled) === 1 && classifyTopicSection(t) === 's1');
}

function getS2CatalogTopics() {
    const found = RTX_TOPICS.filter(t => Number(t.online_enabled) === 1 && classifyTopicSection(t) === 's2');
    if (found.length > 0) {
        return found.map(t => Object.assign({}, t, {
            _isFallback: false,
            tuition_only_fee: Number(t.tuition_only_fee || 0) > 0 ? Number(t.tuition_only_fee) : 499,
            tuition_internship_fee: Number(t.tuition_internship_fee || 0) > 0 ? Number(t.tuition_internship_fee) : 699,
        }));
    }
    // Always render S2 Programming in C option cleanly even if admin hasn't added it to DB yet
    return [{
        id: 0,
        topic_name: 'S2 PROGRAMMING IN C - GXEST204 (2024 Scheme)',
        program_group: '2) S2 TUITION',
        details: '• 4 DAYS OF LIVE CLASSES (Google Meet)\n• LIVE CLASS DATES: JAN 11, 12, 13, 14\n• 100% Exam-Oriented Preparation from Absolute Basics\n• Repeated Topics & Previous Year QP Discussions\n• Recorded Class & Study Notes Provided',
        online_dates: 'Jan 11 – 14',
        online_seats: 50,
        online_status: 'open',
        allow_tuition_only: 1,
        allow_internship: 1,
        tuition_only_fee: 499,
        tuition_internship_fee: 699,
        whatsapp_link: '',
        whatsapp_link_internship: '',
        _isFallback: true
    }];
}

function getSelectedS1Topics() {
    return getS1CatalogTopics().filter(t => state.s1TopicIds.includes(Number(t.id)));
}

function getActiveS2Topic() {
    if (!state.s2Selected) return null;
    const s2List = getS2CatalogTopics();
    return s2List.find(t => Number(t.id) === Number(state.s2TopicId)) || s2List[0] || null;
}

function computeTuitionSelection() {
    const s1List = getSelectedS1Topics();
    const s2Topic = getActiveS2Topic();
    const s1Count = s1List.length;

    let s1Fee = 0;
    let s1Label = '';
    if (s1Count === 1) {
        const customF = Number(s1List[0].tuition_only_fee || 0);
        s1Fee = customF > 0 ? customF : 199;
        s1Label = `S1 Single Subject (₹${s1Fee})`;
    } else if (s1Count === 2) {
        s1Fee = 399;
        s1Label = 'S1 Any 2 Subjects (₹399)';
    } else if (s1Count >= 3) {
        s1Fee = 550 + Math.max(0, s1Count - 3) * 199;
        s1Label = `S1 All ${s1Count} Subjects Combo Offer (₹${s1Fee})`;
    }

    let s2Fee = 0;
    let s2Label = '';
    let includesIntern = false;
    if (s2Topic) {
        if (state.s2Option === 'tuition_internship') {
            s2Fee = Number(s2Topic.tuition_internship_fee || 699);
            s2Label = `S2 Offer Plan - Internship with Certificate + 10 KTU Activity Points (₹${s2Fee})`;
            includesIntern = true;
        } else {
            s2Fee = Number(s2Topic.tuition_only_fee || 499);
            s2Label = `S2 Basic Plan - Tuition Only (₹${s2Fee})`;
        }
    }

    const otherVal = (state.otherChecked && state.otherText.trim() !== '') ? state.otherText.trim() : '';
    let otherFee = 0;
    if (otherVal && s1Count === 0 && !s2Topic) {
        otherFee = 199;
    }

    const totalUnitFee = s1Fee + s2Fee + otherFee;
    const names = s1List.map(t => t.topic_name);
    if (s2Topic) names.push(s2Topic.topic_name);
    if (otherVal) names.push('Other: ' + otherVal);

    const planParts = [];
    if (s1Label) planParts.push(s1Label);
    if (s2Label) planParts.push(s2Label);
    if (otherVal && !s1Label && !s2Label) planParts.push('Custom Tuition (₹199)');

    const dateParts = [];
    s1List.forEach(t => { if (t.online_dates) dateParts.push(t.online_dates); });
    if (s2Topic && s2Topic.online_dates) dateParts.push(s2Topic.online_dates);

    const bulletLines = [];
    if (s1Count > 0) bulletLines.push(`<li><strong>1) S1 (${s1Count} Subject${s1Count > 1 ? 's' : ''}):</strong> 1 Sub ₹199 • 2 Subs ₹399 • 3 Subs Offer ₹550 &rarr; Applied: <strong>₹${s1Fee}</strong></li>`);
    if (s2Topic) bulletLines.push(`<li><strong>2) S2 (${esc(s2Topic.topic_name)}):</strong> ${esc(s2Label)}</li>`);
    if (otherFee > 0) bulletLines.push(`<li><strong>Other Tuition:</strong> ₹${otherFee}</li>`);

    return {
        s1List,
        s1Count,
        s1Fee,
        s2Topic,
        s2Fee,
        otherVal,
        totalUnitFee,
        includesIntern,
        joinedTopics: names.join(', '),
        planLabel: planParts.join(' + ') || 'No Option Selected',
        datesText: dateParts.join(' | ') || 'Scheduled Live Classes',
        bulletHtml: bulletLines.join(''),
        hasSelection: (s1Count > 0 || !!s2Topic || otherVal.length >= 2)
    };
}

function getSelectedPackage() {
    const sel = computeTuitionSelection();
    if (!sel.hasSelection) return null;
    return {
        id: 's1_s2_unified',
        label: sel.planLabel,
        amount: sel.totalUnitFee,
        includes_internship: sel.includesIntern ? 1 : 0,
        min_team_size: 1
    };
}

function isGroupEnquiryMode() {
    return state.teamSize > 15;
}

function showSubmitLoader(title, sub) {
    document.getElementById('rtxSubmitLoaderTitle').textContent = title || 'Submitting Your Tuition Registration...';
    document.getElementById('rtxSubmitLoaderSub').textContent = sub || 'Securing your seat & syncing with Google Drive Excel Sheets.';
    document.getElementById('rtxSubmitLoader').classList.add('active');
}

function hideSubmitLoader() {
    document.getElementById('rtxSubmitLoader').classList.remove('active');
}

function renderTeamMemberInputs() {
    // Individual single-student tuition registration (team size selector removed)
}

function syncLeadToMemberZero() {
}

function collectTeamMembers() {
    const leadName = document.getElementById('studentName').value.trim().toUpperCase();
    const leadCollege = document.getElementById('collegeName').value.trim().toUpperCase();
    return [{ name: leadName, college: leadCollege }];
}

function toggleOtherTuition() {
    state.otherChecked = document.getElementById('otherTuitionToggle').checked;
    const inp = document.getElementById('otherTuitionInput');
    inp.classList.toggle('d-none', !state.otherChecked);
    if (!state.otherChecked) {
        state.otherText = '';
        inp.value = '';
    } else {
        inp.focus();
    }
    updateSelectionUI();
}

function onOtherTuitionInput() {
    state.otherText = document.getElementById('otherTuitionInput').value;
    updateSelectionUI();
}

function toggleS1Topic(id) {
    clearMissingHighlight();
    const numId = Number(id);
    const idx = state.s1TopicIds.indexOf(numId);
    if (idx === -1) {
        state.s1TopicIds.push(numId);
    } else {
        state.s1TopicIds.splice(idx, 1);
    }
    renderS1AndS2();
}

function selectS2Option(topicId, optKey) {
    clearMissingHighlight();
    state.s2Selected = true;
    state.s2TopicId = Number(topicId);
    state.s2Option = optKey === 'tuition_internship' ? 'tuition_internship' : 'tuition_only';
    renderS1AndS2();
}

function clearS2Selection() {
    clearMissingHighlight();
    state.s2Selected = false;
    state.s2TopicId = 0;
    renderS1AndS2();
}

function openTopicDetailModal(section, topicId) {
    const list = section === 's2' ? getS2CatalogTopics() : getS1CatalogTopics();
    const t = list.find(x => Number(x.id) === Number(topicId));
    if (!t) return;

    document.getElementById('tdModalGroup').textContent = (t.program_group || (section === 's2' ? '2) S2 TUITION' : '1) S1 TUITION')).toUpperCase();
    document.getElementById('tdModalTitle').textContent = t.topic_name || '';
    document.getElementById('tdModalDates').innerHTML = `<i class="far fa-calendar-alt me-1"></i> ${esc(t.online_dates || 'Scheduled Live Batch')}`;
    document.getElementById('tdModalSeats').textContent = (t.online_status === 'open' && Number(t.online_seats) > 0) ? `${t.online_seats} Seats Open` : 'Closed';

    if (section === 's2') {
        document.getElementById('tdModalPrice').textContent = `Tuition Only: ₹${Number(t.tuition_only_fee || 499)} • +Internship: ₹${Number(t.tuition_internship_fee || 699)}`;
    } else {
        const unitP = Number(t.tuition_only_fee || 0) > 0 ? Number(t.tuition_only_fee) : 199;
        document.getElementById('tdModalPrice').textContent = `Single: ₹${unitP} • 3-Sub Combo: ₹550`;
    }

    const defaultHighlights = "• 100% Exam-Oriented Preparation from Absolute Basics\n• Repeated Topics & Previous Year QP Discussions\n• Live Interactive Google Meet + Recorded Video Access\n• Study Notes Provided";
    document.getElementById('tdModalBody').textContent = (t.details || '').trim() || defaultHighlights;

    const pWrap = document.getElementById('tdModalPosterWrap');
    pWrap.innerHTML = t.poster_data ? `<img src="${t.poster_data}" alt="${esc(t.topic_name)}" class="tuition-poster-preview">` : '';

    if (window.bootstrap && window.bootstrap.Modal) {
        window.bootstrap.Modal.getOrCreateInstance(document.getElementById('topicDetailModal')).show();
    }
}

function renderS1AndS2() {
    const s1Grid = document.getElementById('s1TopicsGrid');
    const s2Wrap = document.getElementById('s2TopicsWrap');
    const s1Topics = getS1CatalogTopics();
    const s2Topics = getS2CatalogTopics();

    if (s1Topics.length === 0) {
        s1Grid.innerHTML = '<div class="text-muted small py-2">No S1 tuition subjects added in Admin yet.</div>';
    } else {
        s1Grid.innerHTML = s1Topics.map(t => {
            const seats = Number(t.online_seats || 0);
            const open = t.online_status === 'open' && seats > 0;
            const disabled = !open && !isGroupEnquiryMode();
            const checked = state.s1TopicIds.includes(Number(t.id));
            const unitFee = Number(t.tuition_only_fee || 0) > 0 ? Number(t.tuition_only_fee) : 199;
            return `
                <div class="topic-item ${checked ? 'selected' : ''} ${disabled ? 'disabled' : ''}"
                     onclick="${disabled ? '' : 'toggleS1Topic(' + Number(t.id) + ')'}">
                    <span class="rtx-choice-check"><i class="fas fa-check"></i></span>
                    <div class="topic-info-col">
                        <div class="fw-bold small text-dark">${esc(t.topic_name)}</div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                            <span class="text-muted" style="font-size:0.75rem;"><i class="far fa-calendar-alt me-1"></i>${esc(t.online_dates || 'Scheduled Batch')}</span>
                            <span class="badge ${open ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger'}">${open ? seats + ' Seats' : 'Closed'}</span>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle">₹${unitFee}</span>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-info fw-semibold px-2 py-1 flex-shrink-0"
                            onclick="event.stopPropagation(); openTopicDetailModal('s1', ${Number(t.id)})">
                        <i class="fas fa-info-circle me-1"></i> Details
                    </button>
                </div>
            `;
        }).join('');
    }

    s2Wrap.innerHTML = s2Topics.map(t => {
        const seats = Number(t.online_seats || 0);
        const open = t.online_status === 'open' && seats > 0;
        const disabled = !open && !isGroupEnquiryMode();
        const isActiveTopic = state.s2Selected && Number(state.s2TopicId) === Number(t.id);
        const feeTuitionOnly = Number(t.tuition_only_fee || 499);
        const feeIntern = Number(t.tuition_internship_fee || 699);
        const allowTuitionOnly = Number(t.allow_tuition_only ?? 1) === 1;
        const allowIntern = Number(t.allow_internship ?? 1) === 1;

        return `
            <div class="p-3 rounded-3 border ${isActiveTopic ? 'border-primary bg-light-subtle' : 'bg-white'}" style="${isActiveTopic ? 'border-width:2px !important;background:#eff6ff;' : ''}">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <div class="fw-bold text-dark">${esc(t.topic_name)}</div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                            <span class="text-muted small"><i class="far fa-calendar-alt me-1"></i>${esc(t.online_dates || 'Jan 11 – 14')}</span>
                            <span class="badge ${open ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger'}">${open ? seats + ' Seats Open' : 'Closed'}</span>
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-info fw-semibold"
                            onclick="event.stopPropagation(); openTopicDetailModal('s2', ${Number(t.id)})">
                        <i class="fas fa-info-circle me-1"></i> Details
                    </button>
                </div>
                <div class="row g-2">
                    ${allowTuitionOnly ? `
                    <div class="col-md-6">
                        <div class="pkg-item mb-0 ${isActiveTopic && state.s2Option === 'tuition_only' ? 'selected' : ''} ${disabled ? 'opacity-50' : ''}"
                             onclick="${disabled ? '' : 'selectS2Option(' + Number(t.id) + ', \'tuition_only\')'}">
                            <div class="d-flex align-items-center gap-2">
                                <span class="rtx-choice-radio"><i class="fas fa-check"></i></span>
                                <div>
                                    <span class="badge bg-secondary-subtle text-dark border mb-1" style="font-size:0.65rem;">BASIC PLAN</span>
                                    <div class="fw-bold small text-dark">Option 1 &mdash; Basic Plan</div>
                                    <div class="text-muted" style="font-size:0.72rem;">Tuition Only</div>
                                </div>
                            </div>
                            <div class="fs-5 fw-bold text-primary">₹${feeTuitionOnly}</div>
                        </div>
                    </div>` : ''}
                    ${allowIntern ? `
                    <div class="col-md-6">
                        <div class="pkg-item mb-0 ${isActiveTopic && state.s2Option === 'tuition_internship' ? 'selected' : ''} ${disabled ? 'opacity-50' : ''}"
                             onclick="${disabled ? '' : 'selectS2Option(' + Number(t.id) + ', \'tuition_internship\')'}">
                            <div class="d-flex align-items-center gap-2">
                                <span class="rtx-choice-radio"><i class="fas fa-check"></i></span>
                                <div>
                                    <span class="badge bg-warning text-dark mb-1" style="font-size:0.65rem;">OFFER PLAN</span>
                                    <div class="fw-bold small text-dark">Option 2 &mdash; Offer Plan</div>
                                    <div class="text-primary fw-semibold" style="font-size:0.72rem;">Internship with Certificate + 10 KTU Activity Points</div>
                                </div>
                            </div>
                            <div class="fs-5 fw-bold text-primary">₹${feeIntern}</div>
                        </div>
                    </div>` : ''}
                </div>
            </div>
        `;
    }).join('');

    document.getElementById('clearS2Btn').classList.toggle('d-none', !state.s2Selected);
    updateSelectionUI();
}

function updateSelectionUI() {
    const sel = computeTuitionSelection();
    const s1Badge = document.getElementById('s1CountBadge');
    const s1BannerText = document.getElementById('s1PriceBannerText');
    const s1TotalBadge = document.getElementById('s1PriceTotalBadge');
    s1Badge.textContent = `${sel.s1Count} Selected`;
    s1TotalBadge.textContent = `₹${sel.s1Fee}`;

    if (sel.s1Count === 0) {
        s1BannerText.textContent = 'Select 1 subject (₹199), 2 subjects (₹399), or all 3 subjects (₹550 only).';
    } else if (sel.s1Count === 1) {
        s1BannerText.textContent = '1 S1 subject selected (₹199). Select 2 more to unlock the ₹550 3-Subject Offer!';
    } else if (sel.s1Count === 2) {
        s1BannerText.textContent = '2 S1 subjects selected (₹399). Select 1 more subject to get all 3 for just ₹550!';
    } else {
        s1BannerText.innerHTML = '<strong>All 3 S1 Subjects Combo Offer Applied!</strong> Special price: ₹550 only.';
    }

    const nextRow = document.getElementById('step1NextRow');
    const groupRow = document.getElementById('groupActionRow');
    const sumBox = document.getElementById('selectionSummaryBox');

    if (isGroupEnquiryMode()) {
        nextRow.classList.add('d-none');
        groupRow.classList.remove('d-none');
        sumBox.classList.add('d-none');
    } else {
        nextRow.classList.remove('d-none');
        groupRow.classList.add('d-none');
        sumBox.classList.remove('d-none');
    }

    document.getElementById('liveSummaryTitle').textContent = sel.hasSelection ? sel.joinedTopics : 'No tuition selected yet';
    document.getElementById('liveSummaryPlan').textContent = sel.hasSelection ? sel.planLabel : 'Tick subject(s) in 1) S1 or choose an option in 2) S2 above';
    document.getElementById('liveSummaryFee').textContent = `₹${sel.totalUnitFee}`;
}

function validateStep1() {
    const name = document.getElementById('studentName').value.trim();
    const college = document.getElementById('collegeName').value.trim();
    const wa = document.getElementById('whatsappNumber').value.trim().replace(/\s+/g, '');
    const email = document.getElementById('emailAddress').value.trim();
    const sem = document.getElementById('semester').value;
    const branch = document.getElementById('branch').value;

    if (name.length < 2) return ['Please enter YOUR NAME (in CAPITAL LETTERS).', 'studentName'];
    if (college.length < 2) return ['Please enter NAME OF COLLEGE (in CAPITAL LETTERS).', 'collegeName'];
    if (!/^\+?[0-9]{10,15}$/.test(wa)) return ['Please enter a valid 10-digit WHATSAPP NUMBER.', 'whatsappNumber'];
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) return ['Please enter a valid MAIL ID.', 'emailAddress'];
    if (!sem) return ['Please select your Semester.', 'semester'];
    if (!branch) return ['Please select your Branch.', 'branch'];

    if (!isGroupEnquiryMode()) {
        for (let i = 1; i < state.teamSize; i++) {
            const mName = (document.getElementById(`tmName_${i}`)?.value || '').trim();
            const mCol = (document.getElementById(`tmCollege_${i}`)?.value || '').trim();
            if (mName.length < 2) return [`Please enter the full name of Student #${i + 1}.`, `tmName_${i}`];
            if (mCol.length < 2) return [`Please enter the college name of Student #${i + 1}.`, `tmCollege_${i}`];
        }
    }

    const sel = computeTuitionSelection();
    if (!sel.hasSelection) {
        return ['Please select at least one subject in 1) S1 Tuition or choose an option in 2) S2 Tuition.', 's1SectionCard'];
    }

    if (!isGroupEnquiryMode()) {
        for (const t of sel.s1List) {
            if (t.online_status !== 'open' || Number(t.online_seats) < state.teamSize) {
                return [`Only ${t.online_seats} seat(s) left for "${t.topic_name}".`, 's1SectionCard'];
            }
        }
        if (sel.s2Topic && !sel.s2Topic._isFallback) {
            if (sel.s2Topic.online_status !== 'open' || Number(sel.s2Topic.online_seats) < state.teamSize) {
                return [`Only ${sel.s2Topic.online_seats} seat(s) left for "${sel.s2Topic.topic_name}".`, 's2SectionCard'];
            }
        }
    }
    return null;
}

function goToStep(stepNum) {
    state.step = stepNum;
    document.getElementById('step1Pane').classList.toggle('d-none', stepNum !== 1);
    document.getElementById('step2Pane').classList.toggle('d-none', stepNum !== 2);
    document.getElementById('step3Pane').classList.toggle('d-none', stepNum !== 3);

    ['pillStep1', 'pillStep2', 'pillStep3'].forEach((id, idx) => {
        const el = document.getElementById(id);
        el.classList.remove('active', 'done');
        if (idx + 1 < stepNum) el.classList.add('done');
        if (idx + 1 === stepNum) el.classList.add('active');
    });
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function updateStep2Totals() {
    const sel = computeTuitionSelection();
    const unit = Number(sel.totalUnitFee);
    const instaChecked = document.getElementById('instaFollowed').checked;
    const perInstaDisc = <?php echo $instaDiscount; ?>;
    const discTotal = instaChecked ? (perInstaDisc * state.teamSize) : 0;
    const total = Math.max(0, (unit * state.teamSize) - discTotal);

    document.getElementById('sumUnitFee').textContent = `₹${unit}`;
    document.getElementById('sumDiscountRow').classList.toggle('d-none', !instaChecked);
    document.getElementById('sumDiscountAmt').textContent = `-₹${discTotal}`;
    document.getElementById('sumTotalFee').textContent = `₹${total}`;
}

function getJoinedTopicsText() {
    return computeTuitionSelection().joinedTopics;
}

function goToStep2() {
    const err = validateStep1();
    if (err) {
        showError(err[0], err[1]);
        return;
    }
    showError('');

    const sel = computeTuitionSelection();
    const members = collectTeamMembers();

    document.getElementById('feeScheduleBulletList').innerHTML = sel.bulletHtml || `<li><strong>${esc(sel.planLabel)}</strong> : ₹${sel.totalUnitFee}</li>`;
    document.getElementById('sumName').textContent = document.getElementById('studentName').value.trim().toUpperCase();
    document.getElementById('sumCollege').textContent = document.getElementById('collegeName').value.trim().toUpperCase();
    document.getElementById('sumTopic').textContent = sel.joinedTopics;
    document.getElementById('sumDates').textContent = sel.datesText;
    document.getElementById('sumPkg').textContent = sel.planLabel;

    updateStep2Totals();
    goToStep(2);
}

function buildSelectedWhatsAppLinks() {
    const sel = computeTuitionSelection();
    const items = [];
    sel.s1List.forEach(t => {
        const u = (t.whatsapp_link || '').trim();
        if (u) items.push({ topic: t.topic_name, variant: 'S1 TUITION', url: u });
    });
    if (sel.s2Topic) {
        const reg = (sel.s2Topic.whatsapp_link || '').trim();
        const intr = (sel.s2Topic.whatsapp_link_internship || '').trim();
        const chosen = (sel.includesIntern && intr !== '') ? intr : reg;
        const vLabel = (sel.includesIntern && intr !== '') ? 'TUITION WITH INTERNSHIP' : 'TUITION ONLY';
        if (chosen) items.push({ topic: sel.s2Topic.topic_name, variant: vLabel, url: chosen });
    }
    return items;
}

function goToStep3() {
    const txId = document.getElementById('transactionId').value.trim();
    if (txId.length < 5) {
        showError('Please enter your TRANSACTION ID OF PAYMENT before continuing.', 'transactionId');
        return;
    }
    showError('');

    const waItems = buildSelectedWhatsAppLinks();
    const container = document.getElementById('waLinksContainer');
    const noLinkNote = document.getElementById('waNoLinkNote');
    if (waItems.length > 0) {
        noLinkNote.classList.add('d-none');
        container.innerHTML = waItems.map((item, idx) => `
            <div class="p-2 px-3 rounded bg-white border border-success-subtle">
                <div class="small fw-bold text-dark mb-1">${esc(item.topic)} <span class="badge bg-success-subtle text-success">${esc(item.variant)}</span></div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <code id="waUrl_${idx}" class="px-2 py-1 rounded bg-light border text-success small fw-semibold" style="word-break:break-all;">${esc(item.url)}</code>
                    <button type="button" class="btn btn-sm btn-success" onclick="copyTextById('waUrl_${idx}', this)">
                        <i class="fas fa-copy me-1"></i> Copy Link
                    </button>
                    <a href="${esc(item.url)}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-external-link-alt me-1"></i> Open Group
                    </a>
                </div>
            </div>
        `).join('');
    } else {
        container.innerHTML = '';
        noLinkNote.classList.remove('d-none');
    }

    const stuName = document.getElementById('studentName').value.trim().toUpperCase();
    const colName = document.getElementById('collegeName').value.trim().toUpperCase();
    const topicsStr = getJoinedTopicsText();
    const proofMsg = `Hello Retechnox! Payment done for Tuition.\nName: ${stuName}\nCollege: ${colName}\nTuition: ${topicsStr}\nTransaction ID: ${txId}`;
    document.getElementById('step3WaDirectBtn').href = `https://wa.me/${RTX_WA_SUPPORT}?text=${encodeURIComponent(proofMsg)}`;

    goToStep(3);
}

function copyUpiId() {
    const txt = document.getElementById('upiCodeText').textContent.trim();
    navigator.clipboard.writeText(txt).then(() => {
        const btn = document.getElementById('copyUpiBtn');
        btn.innerHTML = '<i class="fas fa-check me-1"></i> Copied!';
        setTimeout(() => { btn.innerHTML = '<i class="fas fa-copy me-1"></i> Copy UPI ID'; }, 2000);
    });
}

function copyTextById(elId, btn) {
    const txt = document.getElementById(elId)?.textContent.trim() || '';
    if (!txt) return;
    navigator.clipboard.writeText(txt).then(() => {
        const orig = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check me-1"></i> Copied!';
        setTimeout(() => { btn.innerHTML = orig; }, 2200);
    });
}

function handleScreenshotSelect(input) {
    const file = input.files && input.files[0];
    const preview = document.getElementById('screenshotPreview');
    const note = document.getElementById('screenshotCompressNote');
    if (!file) {
        state.screenshotBase64 = '';
        preview.style.display = 'none';
        note.classList.add('d-none');
        return;
    }

    const reader = new FileReader();
    reader.onload = function (ev) {
        const img = new Image();
        img.onload = function () {
            const maxDim = 800;
            let w = img.width;
            let h = img.height;
            if (w > maxDim || h > maxDim) {
                const ratio = Math.min(maxDim / w, maxDim / h);
                w = Math.round(w * ratio);
                h = Math.round(h * ratio);
            }
            const canvas = document.createElement('canvas');
            canvas.width = w;
            canvas.height = h;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(img, 0, 0, w, h);

            const compressedDataUrl = canvas.toDataURL('image/jpeg', 0.72);
            state.screenshotBase64 = compressedDataUrl;
            preview.src = compressedDataUrl;
            preview.style.display = 'block';
            const kb = Math.round((compressedDataUrl.length * 3) / 4 / 1024);
            note.textContent = `Ready! Optimized screenshot (${kb} KB) for fast Google Drive upload.`;
            note.classList.remove('d-none');
        };
        img.src = ev.target.result;
    };
    reader.readAsDataURL(file);
}

async function submitFinalRegistration() {
    showError('');
    if (!state.screenshotBase64) {
        showError('Please upload your payment screenshot before submitting.', 'screenshotInput');
        return;
    }
    if (!document.getElementById('waGroupDoneCheck').checked) {
        showError('Please tick "DONE" after copying/joining your WhatsApp group link(s).', 'waGroupDoneCheck');
        return;
    }
    if (!document.getElementById('confirmAccuracy').checked) {
        showError('Please tick the confirmation checkbox above.', 'confirmAccuracy');
        return;
    }

    const btn = document.getElementById('finalSubmitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Submitting...';
    showSubmitLoader('Submitting Your Tuition Registration...', 'Reserving your seats & uploading screenshot to Google Drive.');

    try {
        const waProofEl = document.querySelector('input[name="waProofSent"]:checked');
        const sel = computeTuitionSelection();
        const allTopicIds = sel.s1List.map(t => Number(t.id));
        if (sel.s2Topic && !sel.s2Topic._isFallback && Number(sel.s2Topic.id) > 0) {
            allTopicIds.push(Number(sel.s2Topic.id));
        }
        const payload = {
            student_name: document.getElementById('studentName').value.trim().toUpperCase(),
            college_name: document.getElementById('collegeName').value.trim().toUpperCase(),
            whatsapp_number: document.getElementById('whatsappNumber').value.trim(),
            semester: document.getElementById('semester').value,
            branch: document.getElementById('branch').value,
            email: document.getElementById('emailAddress').value.trim(),
            mode: 'online',
            topic_ids: allTopicIds,
            s2_selected: !!sel.s2Topic,
            s2_topic_id: sel.s2Topic && !sel.s2Topic._isFallback ? Number(sel.s2Topic.id) : 0,
            s2_option: state.s2Option,
            s2_fallback_title: sel.s2Topic && sel.s2Topic._isFallback ? sel.s2Topic.topic_name : '',
            other_tuition: sel.otherVal,
            offline_batch: '',
            package_id: 0,
            option_type: 's1_s2_unified',
            team_size: state.teamSize,
            team_members: collectTeamMembers(),
            transaction_id: document.getElementById('transactionId').value.trim(),
            wa_proof_confirmed: waProofEl ? waProofEl.value : 'YES',
            insta_followed: document.getElementById('instaFollowed').checked,
            referral_code: document.getElementById('referralCode').value.trim(),
            comments: document.getElementById('commentsInput').value.trim(),
            screenshot_base64: state.screenshotBase64,
            legacy_tut_id: <?php echo (int)$legacyTutId; ?>,
        };

        const res = await fetch('tuition_submit.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        });
        const data = await res.json();
        if (!res.ok || !data.ok) {
            throw new Error(data.error || 'Submission failed.');
        }

        renderSuccessScreen(data);
    } catch (e) {
        showError(e.message || 'Network error while submitting registration.');
    } finally {
        hideSubmitLoader();
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-check-circle me-2"></i> Submit Tuition Registration';
    }
}

async function submitGroupEnquiry() {
    const err = validateStep1();
    if (err) {
        showError(err[0], err[1]);
        return;
    }
    showError('');

    const btn = document.getElementById('groupSubmitBtn');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Submitting Group Enquiry...';
    showSubmitLoader('Sending 20+ Group Tuition Enquiry...', 'Logging your class request for our coordinator.');

    try {
        const sel = computeTuitionSelection();
        const allTopicIds = sel.s1List.map(t => Number(t.id));
        if (sel.s2Topic && !sel.s2Topic._isFallback && Number(sel.s2Topic.id) > 0) {
            allTopicIds.push(Number(sel.s2Topic.id));
        }
        const payload = {
            student_name: document.getElementById('studentName').value.trim().toUpperCase(),
            college_name: document.getElementById('collegeName').value.trim().toUpperCase(),
            whatsapp_number: document.getElementById('whatsappNumber').value.trim(),
            semester: document.getElementById('semester').value,
            branch: document.getElementById('branch').value,
            email: document.getElementById('emailAddress').value.trim(),
            mode: 'group_enquiry',
            topic_ids: allTopicIds,
            s2_selected: !!sel.s2Topic,
            s2_fallback_title: sel.s2Topic && sel.s2Topic._isFallback ? sel.s2Topic.topic_name : '',
            other_tuition: sel.otherVal,
            team_size: state.teamSize,
            preferred_dates: document.getElementById('preferredGroupDates').value.trim(),
            group_notes: document.getElementById('groupNotes').value.trim(),
        };

        const res = await fetch('tuition_submit.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload),
        });
        const data = await res.json();
        if (!res.ok || !data.ok) {
            throw new Error(data.error || 'Could not submit group enquiry.');
        }

        renderSuccessScreen(data);
    } catch (e) {
        showError(e.message || 'Network error while submitting group enquiry.');
    } finally {
        hideSubmitLoader();
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane me-2"></i> Submit 20+ Group Tuition Enquiry (No Payment Required)';
    }
}

function copySuccessRegId() {
    const val = (document.getElementById('successRegId').textContent || '').trim();
    if (!val) return;
    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(val).catch(() => {});
    }
    const btn = document.getElementById('copySuccessRegIdBtn');
    if (btn) {
        const old = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check text-success"></i>';
        setTimeout(() => { btn.innerHTML = old; }, 1400);
    }
}

function renderSuccessScreen(data) {
    document.getElementById('step1Pane').classList.add('d-none');
    document.getElementById('step2Pane').classList.add('d-none');
    document.getElementById('step3Pane').classList.add('d-none');
    document.getElementById('stepperBar').classList.add('d-none');
    document.getElementById('successPane').classList.remove('d-none');

    const studentName = document.getElementById('studentName').value.trim().toUpperCase();
    const collegeName = document.getElementById('collegeName').value.trim().toUpperCase();
    const txId = document.getElementById('transactionId') ? document.getElementById('transactionId').value.trim() : '';
    const regId = data.reg_id || '';
    const topicName = data.topic_name || '';
    const selectedDates = data.selected_dates || '';
    const modeLabel = data.mode_label || 'Online Tuition';
    const pkgLabel = data.package_label || '';
    const totalPaid = Number(data.total_payable || 0);
    const supportDisplay = data.support_whatsapp || RTX_WA_DISPLAY;

    document.getElementById('successRegId').textContent = regId;

    if (data.is_group_enquiry) {
        document.getElementById('successHeadline').textContent = 'Group Enquiry Received!';
        document.getElementById('successSubtext').textContent = 'Our academic coordinator will reach out on WhatsApp to finalize your group batch & fee.';
        document.getElementById('successWaReqLabel').textContent = '20+ Group Enquiry';
        document.getElementById('successWaHeading').innerHTML = `Send Group Enquiry Details on WhatsApp to <span class="text-danger">${esc(supportDisplay)}</span>`;
        document.getElementById('successWaBullets').innerHTML = `
            <li>Include your <strong>College Name</strong>, <strong>Selected Tuition(s)</strong>, and <strong>Group Count</strong></li>
            <li>Tap the green button below — your details are pre-filled automatically!</li>
        `;
    } else {
        document.getElementById('successHeadline').textContent = 'Registration Successful!';
        document.getElementById('successSubtext').textContent = 'Your registration is confirmed! Complete the important final WhatsApp step below.';
        document.getElementById('successWaReqLabel').textContent = 'Required for All Students';
        document.getElementById('successWaHeading').innerHTML = `Send Payment Screenshot on WhatsApp to <span class="text-danger">${esc(supportDisplay)}</span>`;
        document.getElementById('successWaBullets').innerHTML = `
            <li>Attach your <strong>Payment Screenshot</strong></li>
            <li>Include your <strong>Full Name</strong>, <strong>College Name</strong>, and <strong>Registered Tuition Subject(s)</strong></li>
            <li>Tap the green button below — your details are pre-filled automatically!</li>
        `;
    }

    document.getElementById('successDetailsBox').innerHTML = `
        <table class="w-100 summary-table mb-0">
            <tr><td class="text-secondary">Student Name</td><td class="fw-semibold">${esc(studentName)}</td></tr>
            ${collegeName ? `<tr><td class="text-secondary">College Name</td><td class="fw-semibold">${esc(collegeName)}</td></tr>` : ''}
            <tr><td class="text-secondary">Mode</td><td class="fw-semibold">${esc(modeLabel)}</td></tr>
            <tr><td class="text-secondary">Registered Tuition</td><td class="fw-semibold text-primary">${esc(topicName)}</td></tr>
            ${pkgLabel ? `<tr><td class="text-secondary">Selected Plan</td><td class="fw-semibold">${esc(pkgLabel)}</td></tr>` : ''}
            ${selectedDates ? `<tr><td class="text-secondary">Dates</td><td class="fw-semibold">${esc(selectedDates)}</td></tr>` : ''}
            ${!data.is_group_enquiry ? `<tr><td class="text-secondary fw-bold">Total Paid</td><td class="fw-bold text-success">₹${totalPaid}</td></tr>` : ''}
        </table>
    `;

    const waMsgLines = (data.is_group_enquiry
        ? [
            `Hello Retechnox! I submitted a 20+ Group Tuition Enquiry. Please find my details below:`,
            ``,
            `Enquiry ID: ${regId}`,
            `Full Name: ${studentName}`,
            collegeName ? `College Name: ${collegeName}` : '',
            `Selected Tuition(s): ${topicName}`,
        ]
        : [
            `Hello Retechnox, I have completed my tuition registration. Please find my details & payment screenshot below:`,
            ``,
            `Registration ID: ${regId}`,
            `Full Name: ${studentName}`,
            collegeName ? `College Name: ${collegeName}` : '',
            `Registered Tuition(s): ${topicName}`,
            pkgLabel ? `Plan: ${pkgLabel}` : '',
            selectedDates ? `Dates: ${selectedDates}` : '',
            txId ? `Transaction ID: ${txId}` : '',
            `Amount Paid: ₹${totalPaid}`,
        ]
    ).filter(Boolean).join('\n');

    const waSendUrl = `https://wa.me/${RTX_WA_SUPPORT}?text=` + encodeURIComponent(waMsgLines);
    const waWrap = document.getElementById('successWaBtnWrap');
    let btnsHtml = `
        <a href="${waSendUrl}" target="_blank" rel="noopener" class="btn btn-success fw-bold py-2 px-3 shadow-sm">
            <i class="fab fa-whatsapp me-1 fs-5 align-middle"></i> ${data.is_group_enquiry ? 'Send Group Enquiry Details' : 'Send Payment Screenshot &amp; Details'} (${esc(supportDisplay)})
        </a>
    `;

    if (!data.is_group_enquiry) {
        const links = Array.isArray(data.whatsapp_links) ? data.whatsapp_links : [];
        if (links.length === 1 && links[0] && links[0].url) {
            btnsHtml += `
                <a href="${esc(links[0].url)}" target="_blank" rel="noopener" class="btn btn-outline-success fw-semibold py-2 px-3 bg-white">
                    <i class="fas fa-users me-1"></i> Join Tuition WhatsApp Group
                </a>
            `;
        } else if (links.length > 1) {
            links.forEach(lk => {
                if (!lk || !lk.url) return;
                const badgeTxt = lk.variant ? ` (${lk.variant})` : '';
                btnsHtml += `
                    <a href="${esc(lk.url)}" target="_blank" rel="noopener" class="btn btn-outline-success fw-semibold py-2 px-3 bg-white">
                        <i class="fas fa-users me-1"></i> Join ${esc(lk.topic)}${esc(badgeTxt)} WhatsApp Group
                    </a>
                `;
            });
        } else if (data.whatsapp_link) {
            btnsHtml += `
                <a href="${esc(data.whatsapp_link)}" target="_blank" rel="noopener" class="btn btn-outline-success fw-semibold py-2 px-3 bg-white">
                    <i class="fas fa-users me-1"></i> Join Tuition WhatsApp Group
                </a>
            `;
        }
    }

    waWrap.innerHTML = btnsHtml;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

const teamSizeEl = document.getElementById('teamSize');
if (teamSizeEl) {
    teamSizeEl.addEventListener('change', function () {
        state.teamSize = Number(this.value) || 1;
        renderTeamMemberInputs();
        renderS1AndS2();
    });
}

document.getElementById('studentName').addEventListener('input', syncLeadToMemberZero);
document.getElementById('collegeName').addEventListener('input', syncLeadToMemberZero);
document.getElementById('studentName').addEventListener('blur', function () { this.value = this.value.toUpperCase(); syncLeadToMemberZero(); });
document.getElementById('collegeName').addEventListener('blur', function () { this.value = this.value.toUpperCase(); syncLeadToMemberZero(); });

// Preselect topic if passed via query string
(function init() {
    const preId = <?php echo (int)$preselectTopicId; ?>;
    const preTopic = <?php echo json_encode($preselectTopic); ?>.toLowerCase();
    let match = null;
    if (preId > 0) {
        match = RTX_TOPICS.find(t => Number(t.id) === preId) || null;
    }
    if (!match && preTopic) {
        match = RTX_TOPICS.find(t => t.topic_name.toLowerCase().includes(preTopic) || preTopic.includes(t.topic_name.toLowerCase())) || null;
    }
    if (match) {
        if (classifyTopicSection(match) === 's2') {
            state.s2Selected = true;
            state.s2TopicId = Number(match.id);
        } else {
            state.s1TopicIds = [Number(match.id)];
        }
    }
    renderTeamMemberInputs();
    renderS1AndS2();
})();

// Warn before leaving while registration is in progress
let rtxAllowUnload = false;
let rtxPendingLeaveHref = '';

function isRegistrationDirty() {
    const successVisible = !document.getElementById('successPane').classList.contains('d-none');
    if (successVisible) return false;
    const hasName = document.getElementById('studentName').value.trim() !== '';
    const hasTx = document.getElementById('transactionId').value.trim() !== '';
    return state.step > 1 || hasName || hasTx || state.s1TopicIds.length > 0 || state.s2Selected;
}

window.addEventListener('beforeunload', function (e) {
    if (!rtxAllowUnload && isRegistrationDirty()) {
        e.preventDefault();
        e.returnValue = '';
    }
});

(function setupBackGuard() {
    if (window.history && window.history.pushState) {
        window.history.pushState({ rtxGuard: 1 }, '', window.location.href);
        window.addEventListener('popstate', function () {
            if (!rtxAllowUnload && isRegistrationDirty()) {
                window.history.pushState({ rtxGuard: 1 }, '', window.location.href);
                openExitModal('');
            } else {
                rtxAllowUnload = true;
                window.history.back();
            }
        });
    }
})();

document.addEventListener('click', function (ev) {
    const link = ev.target.closest('a[href]');
    if (!link) return;
    const href = link.getAttribute('href') || '';
    if (!href || href.startsWith('#') || link.target === '_blank') return;
    if (!rtxAllowUnload && isRegistrationDirty()) {
        ev.preventDefault();
        openExitModal(link.href);
    }
});

function openExitModal(targetHref) {
    rtxPendingLeaveHref = targetHref || '';
    document.getElementById('rtxExitModal').classList.add('active');
}

function closeExitModal() {
    rtxPendingLeaveHref = '';
    document.getElementById('rtxExitModal').classList.remove('active');
}

function confirmLeavePage() {
    rtxAllowUnload = true;
    document.getElementById('rtxExitModal').classList.remove('active');
    if (rtxPendingLeaveHref) {
        window.location.href = rtxPendingLeaveHref;
    } else {
        window.location.href = 'all_tut.php';
    }
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" defer></script>
</body>
</html>
