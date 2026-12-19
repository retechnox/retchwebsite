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
    </style>
</head>
<body>
<?php include __DIR__ . '/includes/site_header.php'; ?>

<div class="reg-shell">
    <div class="reg-hero">
        <span class="badge-pill"><i class="fas fa-chalkboard-teacher me-1"></i> RETECHNOX TECHNOLOGIES LLP • ISO CERTIFIED &amp; MSME REGISTERED</span>
        <h1><?php echo htmlspecialchars((string)($settings['banner_title'] ?? 'RETECHNOX ONLINE / OFFLINE TUITION PROGRAMS')); ?></h1>
        <p class="mb-0" style="opacity:0.95;font-size:0.9rem;">
            100% Exam-Oriented Preparation • Starts from Absolute Basics • Repeated Topics &amp; PYQ Discussions • Recorded Class &amp; Study Notes Provided.
        </p>
        <div class="schedule-pills">
            <div class="schedule-pill">
                <i class="fas fa-laptop-house me-1"></i>
                <strong>Online:</strong> <?php echo htmlspecialchars((string)($settings['online_schedule_range'] ?? 'Live Google Meet + Recorded Backup')); ?>
            </div>
            <div class="schedule-pill">
                <i class="fas fa-map-marker-alt me-1"></i>
                <strong>Offline (<?php echo htmlspecialchars($offlineLocation); ?>):</strong> <?php echo htmlspecialchars((string)($settings['offline_schedule_range'] ?? 'Campus / Center Batches')); ?>
            </div>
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
                        YOUR NAME <span class="text-muted fw-normal fst-italic">- FULL NAME AS REQUIRED FOR YOUR CERTIFICATE (IN CAPITAL LETTERS)</span> <span class="text-danger">*</span>
                    </label>
                    <input type="text" class="form-control cap-input" id="studentName" placeholder="FULL NAME IN CAPITAL LETTERS" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">
                        NAME OF COLLEGE <span class="text-muted fw-normal fst-italic">- FULL NAME OF THE COLLEGE AS REQUIRED FOR YOUR CERTIFICATE (IN CAPITAL LETTERS)</span> <span class="text-danger">*</span>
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
                <div class="col-12">
                    <label class="form-label fw-semibold small">
                        HOW MANY STUDENTS INCLUDED IN YOUR TEAM FOR JOINING THIS TUITION?
                        <span class="text-primary fst-italic fw-normal">(If 10 or more students there will be an offer!)</span>
                        <span class="text-danger">*</span>
                    </label>
                    <select class="form-select" id="teamSize">
                        <option value="1">1 (Individual Student)</option>
                        <?php for ($i = 2; $i <= 5; $i++): ?>
                            <option value="<?php echo $i; ?>"><?php echo $i; ?> Students (2 to 5 Team)</option>
                        <?php endfor; ?>
                        <?php for ($i = 6; $i <= 10; $i++): ?>
                            <option value="<?php echo $i; ?>"><?php echo $i; ?> Students <?php echo $i === 10 ? '(6 to 10 • Eligible for 10+ Offer!)' : '(6 to 10 Team)'; ?></option>
                        <?php endfor; ?>
                        <?php for ($i = 11; $i <= 15; $i++): ?>
                            <option value="<?php echo $i; ?>"><?php echo $i; ?> Students (10+ Group Offer Eligible)</option>
                        <?php endfor; ?>
                        <option value="20">20+ Students (Other / Custom Class Group Batch Enquiry)</option>
                    </select>
                </div>
            </div>

            <!-- Dynamic Team Member Details -->
            <div id="teamMembersSection" class="mt-3 p-3 rounded border" style="background:#f8fafc;">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                    <div class="fw-bold small text-dark">
                        <i class="fas fa-users text-info me-1"></i> Student Details for Certificates (<span id="teamMembersCountLabel">1 Student</span>)
                    </div>
                    <small class="text-muted">All names &amp; colleges are automatically formatted in CAPITAL LETTERS for certificates.</small>
                </div>
                <div id="teamMembersContainer" class="row g-2"></div>
            </div>

            <!-- 10+ / 8+ Group Offer Note -->
            <div id="groupDiscountNote" class="group-alert-box mt-3 d-none">
                <strong><i class="fas fa-gift me-1"></i> 10+ / 8+ Group Tuition Offer Eligible:</strong>
                Since you have 8+ / 10+ students joining together, choose our Group Offer package or message support on <strong><?php echo htmlspecialchars($waDisplay); ?></strong> after registration for group rebates!
            </div>

            <!-- 20+ Group Enquiry Section -->
            <div id="groupEnquiryBox" class="group-alert-box mt-3 d-none">
                <h6 class="fw-bold mb-1"><i class="fas fa-handshake me-1"></i> Custom Class Group Tuition Request (20+ Students)</h6>
                <p class="small mb-2">
                    For 20+ students, you do not need to pay right now. Select your tuition subject(s) below and submit your enquiry &mdash; our academic coordinator will arrange your custom class schedule &amp; group discount!
                </p>
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Preferred Batch Timing / Dates</label>
                        <input type="text" class="form-control form-control-sm" id="preferredGroupDates" placeholder="e.g., 8:00 PM - 9:30 PM or Weekend">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Special Requirements / Syllabus Focus</label>
                        <input type="text" class="form-control form-control-sm" id="groupNotes" placeholder="Module priority, exam date, or college details">
                    </div>
                </div>
            </div>
        </div>

        <!-- Mode Selection -->
        <div class="reg-card">
            <div class="section-heading">
                <i class="fas fa-sliders-h text-info"></i> Tuition Mode
            </div>
            <div class="mode-grid">
                <div class="mode-card <?php echo $initialMode === 'online' ? 'active' : ''; ?>" id="modeOnlineCard" onclick="setMode('online')">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-bold"><i class="fas fa-video text-info me-1"></i> Online Live Classes (Google Meet)</span>
                        <span class="badge bg-info text-dark">Recorded Included</span>
                    </div>
                    <div class="small text-muted">
                        Schedule: <?php echo htmlspecialchars((string)($settings['online_schedule_range'] ?? 'Evening Live Batches + Recorded Access')); ?><br>
                        Study notes + Previous Year QP discussions
                    </div>
                </div>
                <div class="mode-card <?php echo $initialMode === 'offline' ? 'active' : ''; ?>" id="modeOfflineCard" onclick="setMode('offline')">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="fw-bold"><i class="fas fa-building text-primary me-1"></i> Offline Classroom (<?php echo htmlspecialchars($offlineLocation); ?>)</span>
                        <span class="badge bg-primary">Batch 1 &amp; Batch 2</span>
                    </div>
                    <div class="small text-muted">
                        Schedule: <?php echo htmlspecialchars((string)($settings['offline_schedule_range'] ?? 'Campus / Center Batches')); ?><br>
                        Classroom mentoring + Batch 1/2 seats
                    </div>
                </div>
            </div>

            <div id="onlineTimingNote" class="info-alert-box mt-3 <?php echo $initialMode === 'online' ? '' : 'd-none'; ?>">
                <i class="fas fa-clock me-1"></i>
                <strong>Online Learning Note:</strong> <?php echo htmlspecialchars((string)($settings['online_time_note'] ?? 'Tuition classes include live interactive Google Meet doubt-clearing sessions and recorded video access.')); ?>
            </div>
        </div>

        <!-- SELECTED TUITION (Multi-Select Checkboxes + Other) -->
        <div class="reg-card">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <div class="section-heading mb-0">
                    <i class="fas fa-book-open text-info"></i> SELECTED TUITION <span class="text-danger">*</span>
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle" id="selectedCountBadge">0 Selected</span>
                </div>
                <div style="min-width:210px;flex:0 1 250px;">
                    <input type="text" id="topicSearchInput" class="form-control form-control-sm" placeholder="Search subject code or name..." oninput="renderTopics()">
                </div>
            </div>
            <p class="small text-muted mb-3">
                Select one or more tuition subjects below (for Single Subject, Any 2 Subjects, or 3-Subject Combo Offers), or use <strong>Other</strong> if your subject isn't listed.
            </p>

            <div id="topicsGrid" class="topic-grid"></div>
            <div id="noTopicsMsg" class="alert alert-warning d-none mt-2 mb-0 small">
                No tuition subjects are currently enabled for this mode or matching your search.
            </div>

            <!-- "Other" Tuition Option matching Google Form screenshot -->
            <div class="mt-3 p-3 rounded border" style="background:#f8fafc;">
                <div class="form-check mb-2">
                    <input class="form-check-input" type="checkbox" id="otherTuitionToggle" onchange="toggleOtherTuition()">
                    <label class="form-check-label small fw-bold text-dark" for="otherTuitionToggle">
                        Other Tuition Subject (Specify if not listed above)
                    </label>
                </div>
                <input type="text" class="form-control form-control-sm d-none" id="otherTuitionInput" placeholder="Enter your custom Tuition Subject name / code..." oninput="onOtherTuitionInput()">
            </div>

            <!-- Selected Tuition Poster & Course Highlights Box -->
            <div id="selectedTopicDetailsBox" class="info-alert-box mt-3 d-none">
                <div class="fw-bold mb-1"><i class="fas fa-info-circle me-1"></i> TUITION DETAILS &amp; COURSE HIGHLIGHTS: <span id="selectedTopicDetailTitle"></span></div>
                <div id="selectedTopicDetailBody" style="white-space:pre-line;"></div>
                <div id="selectedTopicPosterWrap"></div>
            </div>
        </div>

        <!-- Offline Batch Selection (Shown when Offline Mode + Topic chosen) -->
        <div class="reg-card d-none" id="batchSectionCard">
            <div class="section-heading">
                <i class="fas fa-layer-group text-info"></i> Select Offline Classroom Batch <span class="text-danger">*</span>
            </div>
            <div class="batch-grid" id="batchGrid"></div>
        </div>

        <!-- WHICH ? / SELECT ANY (Fee Package Selection) -->
        <div class="reg-card" id="packageSectionCard">
            <div class="section-heading">
                <i class="fas fa-tags text-info"></i> WHICH ? / SELECT YOUR TUITION OPTION <span class="text-danger">*</span>
            </div>
            <p class="small text-muted mb-2">
                Choose whether you want <strong>TUITION ONLY</strong>, <strong>TUITION + INTERNSHIP CERTIFICATE (10 Activity Points Assured)</strong>, or a <strong>Multi-Subject Combo</strong> option configured below:
            </p>
            <div id="packagesList"></div>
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
                        <tr><td class="text-muted">Mode</td><td class="fw-semibold" id="sumMode"></td></tr>
                        <tr><td class="text-muted">Selected Tuition(s)</td><td class="fw-semibold" id="sumTopic"></td></tr>
                        <tr><td class="text-muted">Dates / Time</td><td class="fw-semibold" id="sumDates"></td></tr>
                        <tr id="sumBatchRow"><td class="text-muted">Offline Batch</td><td class="fw-semibold" id="sumBatch"></td></tr>
                        <tr><td class="text-muted">Selected Plan</td><td class="fw-semibold" id="sumPkg"></td></tr>
                        <tr><td class="text-muted">Team Size</td><td class="fw-semibold" id="sumTeam"></td></tr>
                        <tr><td class="text-muted">Fee Per Student</td><td class="fw-semibold" id="sumUnitFee"></td></tr>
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
        <div class="reg-card text-center py-4">
            <div class="mb-3">
                <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-success text-white" style="width:68px;height:68px;font-size:2rem;">
                    <i class="fas fa-check"></i>
                </span>
            </div>
            <h2 class="fw-bold text-dark mb-1" id="successHeadline">Tuition Registration Confirmed!</h2>
            <p class="text-muted mb-3" id="successSubtext">Your seat is reserved and your tuition record is synced to Google Drive &amp; Excel Sheets.</p>
            <div class="d-inline-block px-4 py-2 rounded-3 bg-light border mb-3">
                <div class="small text-muted">Tuition Registration ID</div>
                <div class="fs-4 fw-bold text-primary" id="successRegId">RTX-TUT-...</div>
            </div>

            <div class="mx-auto text-start mt-2 mb-4" style="max-width:620px;">
                <div class="wa-group-card mb-3" id="successWaBox">
                    <div class="fw-bold text-success mb-1"><i class="fab fa-whatsapp me-1"></i> Join Your Tuition WhatsApp Group(s) &amp; Await Verification</div>
                    <p class="small mb-2" style="color:#14532d;" id="successWaInstr"></p>
                    <div id="successWaLinksWrap" class="d-flex flex-column gap-2"></div>
                </div>
                <div class="text-center">
                    <a href="#" target="_blank" rel="noopener" id="sendPaymentProofWaBtn" class="btn btn-outline-primary">
                        <i class="fab fa-whatsapp me-1"></i> Send Registration Details &amp; Screenshot Proof on WhatsApp
                    </a>
                </div>
            </div>

            <div>
                <a href="all_tut.php" class="btn btn-outline-secondary me-2">Browse All Tuitions</a>
                <button type="button" class="btn btn-primary" onclick="window.location.reload()">Register Another Tuition</button>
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

<script>
const RTX_TOPICS = <?php echo json_encode($topics, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
const RTX_PACKAGES = <?php echo json_encode($packages, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
const RTX_WA_SUPPORT = <?php echo json_encode($waSupportDigits); ?>;
const RTX_WA_DISPLAY = <?php echo json_encode($waDisplay); ?>;

const state = {
    step: 1,
    mode: <?php echo json_encode($initialMode); ?>,
    topicIds: [],
    otherChecked: false,
    otherText: '',
    offlineBatch: '',
    packageId: null,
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

function getSelectedTopics() {
    return RTX_TOPICS.filter(t => state.topicIds.includes(Number(t.id)));
}

function getSelectedCount() {
    return state.topicIds.length + (state.otherChecked && state.otherText.trim() !== '' ? 1 : 0);
}

function getEffectivePackagesForSelection() {
    const selectedTopics = getSelectedTopics();
    const hasCustomOther = state.otherChecked && state.otherText.trim() !== '';
    const hasSelection = selectedTopics.length > 0 || hasCustomOther;
    const allowTuitionOnly = !hasSelection || hasCustomOther || selectedTopics.some(t => Number(t.allow_tuition_only ?? 1) === 1);
    const allowInternship = hasSelection && selectedTopics.some(t => Number(t.allow_internship ?? 0) === 1);

    // If selected tuition(s) define dedicated per-topic fees (e.g. Tuition Only ₹499 / Tuition + Internship ₹699),
    // show ONLY those topic-specific WHICH ? options for this tuition!
    const hasTopicCustomPricing = selectedTopics.length > 0 && selectedTopics.some(t =>
        Number(t.tuition_only_fee || 0) > 0 || (Number(t.allow_internship || 0) === 1 && Number(t.tuition_internship_fee || 0) > 0)
    );

    if (hasTopicCustomPricing) {
        const opts = [];
        if (allowTuitionOnly) {
            const sumTuitionFee = selectedTopics.reduce((sum, t) => sum + Number(t.tuition_only_fee || 0), 0);
            opts.push({
                id: 'topic_tuition_only',
                mode: state.mode,
                label: 'TUITION ONLY',
                amount: sumTuitionFee > 0 ? sumTuitionFee : 499,
                subject_count: 0,
                includes_internship: 0,
                min_team_size: 1,
                is_topic_option: true
            });
        }
        if (allowInternship) {
            const sumInternFee = selectedTopics.reduce((sum, t) => {
                if (Number(t.allow_internship || 0) === 1) {
                    const f = Number(t.tuition_internship_fee || 0);
                    return sum + (f > 0 ? f : (Number(t.tuition_only_fee || 0) > 0 ? Number(t.tuition_only_fee) + 200 : 699));
                }
                return sum + Number(t.tuition_only_fee || 0);
            }, 0);
            opts.push({
                id: 'topic_tuition_internship',
                mode: state.mode,
                label: 'TUITION + INTERNSHIP CERTIFICATE (10 Activity Points Assured)',
                amount: sumInternFee > 0 ? sumInternFee : 699,
                subject_count: 0,
                includes_internship: 1,
                min_team_size: 1,
                is_topic_option: true
            });
        }
        return opts;
    }

    return RTX_PACKAGES.filter(p => {
        if (p.mode !== state.mode) return false;
        const isInternPkg = Number(p.includes_internship || 0) === 1;
        return isInternPkg ? allowInternship : allowTuitionOnly;
    });
}

function getSelectedPackage() {
    const pkgs = getEffectivePackagesForSelection();
    return pkgs.find(p => String(p.id) === String(state.packageId)) || null;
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
    const count = isGroupEnquiryMode() ? 1 : Math.max(1, Math.min(15, state.teamSize));
    const countLabel = document.getElementById('teamMembersCountLabel');
    const container = document.getElementById('teamMembersContainer');
    const section = document.getElementById('teamMembersSection');
    if (isGroupEnquiryMode()) {
        section.classList.add('d-none');
        return;
    }
    section.classList.remove('d-none');
    countLabel.textContent = count === 1 ? '1 Student' : `${count} Students`;

    const saved = [];
    container.querySelectorAll('[data-member-idx]').forEach(row => {
        const idx = Number(row.getAttribute('data-member-idx'));
        const nm = row.querySelector('.tm-name-input')?.value || '';
        const col = row.querySelector('.tm-college-input')?.value || '';
        saved[idx] = { name: nm, college: col };
    });

    const leadName = document.getElementById('studentName').value.trim().toUpperCase();
    const leadCollege = document.getElementById('collegeName').value.trim().toUpperCase();

    let html = '';
    for (let i = 0; i < count; i++) {
        const isLead = (i === 0);
        const valName = isLead ? leadName : (saved[i]?.name || '').toUpperCase();
        const valCol = isLead ? leadCollege : (saved[i]?.college || leadCollege).toUpperCase();
        html += `
            <div class="col-12" data-member-idx="${i}">
                <div class="p-2 rounded bg-white border">
                    <div class="small fw-semibold text-primary mb-1">${isLead ? 'Student 1 (Certificate Name & College)' : 'Student ' + (i + 1) + ' (Certificate Name & College)'}</div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <input type="text" class="form-control form-control-sm cap-input tm-name-input"
                                id="tmName_${i}"
                                value="${esc(valName)}"
                                ${isLead ? 'readonly style="background:#f1f5f9;"' : ''}
                                placeholder="STUDENT ${i + 1} FULL NAME IN CAPITAL LETTERS *">
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control form-control-sm cap-input tm-college-input"
                                id="tmCollege_${i}"
                                value="${esc(valCol)}"
                                ${isLead ? 'readonly style="background:#f1f5f9;"' : ''}
                                placeholder="STUDENT ${i + 1} COLLEGE NAME IN CAPITAL LETTERS *">
                        </div>
                    </div>
                </div>
            </div>
        `;
    }
    container.innerHTML = html;
}

function syncLeadToMemberZero() {
    const nm0 = document.getElementById('tmName_0');
    const col0 = document.getElementById('tmCollege_0');
    if (nm0) nm0.value = document.getElementById('studentName').value.trim().toUpperCase();
    if (col0) col0.value = document.getElementById('collegeName').value.trim().toUpperCase();
}

function collectTeamMembers() {
    const count = isGroupEnquiryMode() ? 1 : Math.max(1, Math.min(15, state.teamSize));
    const leadName = document.getElementById('studentName').value.trim().toUpperCase();
    const leadCollege = document.getElementById('collegeName').value.trim().toUpperCase();
    const list = [{ name: leadName, college: leadCollege }];
    for (let i = 1; i < count; i++) {
        const nmEl = document.getElementById(`tmName_${i}`);
        const colEl = document.getElementById(`tmCollege_${i}`);
        list.push({
            name: (nmEl ? nmEl.value.trim() : '').toUpperCase(),
            college: (colEl ? colEl.value.trim() : '').toUpperCase()
        });
    }
    return list;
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
    updateSelectedBadge();
    renderPackages();
}

function onOtherTuitionInput() {
    state.otherText = document.getElementById('otherTuitionInput').value;
    updateSelectedBadge();
    renderPackages();
}

function updateSelectedBadge() {
    const count = getSelectedCount();
    document.getElementById('selectedCountBadge').textContent = count === 1 ? '1 Subject Selected' : `${count} Subjects Selected`;
}

function setMode(mode) {
    state.mode = mode === 'offline' ? 'offline' : 'online';
    state.offlineBatch = '';
    document.getElementById('modeOnlineCard').classList.toggle('active', state.mode === 'online');
    document.getElementById('modeOfflineCard').classList.toggle('active', state.mode === 'offline');
    document.getElementById('onlineTimingNote').classList.toggle('d-none', state.mode !== 'online');

    state.topicIds = state.topicIds.filter(tid => {
        const t = RTX_TOPICS.find(x => Number(x.id) === Number(tid));
        if (!t) return false;
        return state.mode === 'online' ? Number(t.online_enabled) === 1 : Number(t.offline_enabled) === 1;
    });
    state.packageId = null;
    renderTopics();
    renderBatches();
    renderPackages();
}

function renderTopics() {
    const grid = document.getElementById('topicsGrid');
    const emptyMsg = document.getElementById('noTopicsMsg');
    const searchQ = (document.getElementById('topicSearchInput')?.value || '').trim().toLowerCase();
    const filtered = RTX_TOPICS.filter(t => {
        const modeOk = state.mode === 'online' ? Number(t.online_enabled) === 1 : Number(t.offline_enabled) === 1;
        if (!modeOk) return false;
        if (searchQ !== '') {
            const hay = `${t.topic_name || ''} ${t.program_group || ''} ${t.details || ''}`.toLowerCase();
            if (!hay.includes(searchQ)) return false;
        }
        return true;
    });

    if (filtered.length === 0) {
        grid.innerHTML = '';
        emptyMsg.classList.remove('d-none');
        updateSelectedTopicDetailBox();
        return;
    }
    emptyMsg.classList.add('d-none');

    grid.innerHTML = filtered.map(t => {
        let seatBadge = '';
        let disabled = false;
        let dateText = '';
        if (state.mode === 'online') {
            dateText = t.online_dates || '';
            const seats = Number(t.online_seats);
            const open = t.online_status === 'open' && seats > 0;
            disabled = !open && !isGroupEnquiryMode();
            seatBadge = open
                ? `<span class="badge bg-success-subtle text-success border border-success-subtle">${seats} Seats Open</span>`
                : `<span class="badge bg-danger-subtle text-danger border border-danger-subtle">Closed</span>`;
        } else {
            dateText = t.offline_dates || '';
            const b1Open = t.offline_batch1_status === 'open' && Number(t.offline_batch1_seats) > 0;
            const b2Open = t.offline_batch2_status === 'open' && Number(t.offline_batch2_seats) > 0;
            const totalSeats = Number(t.offline_batch1_seats) + Number(t.offline_batch2_seats);
            disabled = (!b1Open && !b2Open) && !isGroupEnquiryMode();
            seatBadge = (b1Open || b2Open)
                ? `<span class="badge bg-primary-subtle text-primary border border-primary-subtle">B1: ${t.offline_batch1_seats} | B2: ${t.offline_batch2_seats} (${totalSeats} Left)</span>`
                : `<span class="badge bg-danger-subtle text-danger border border-danger-subtle">Both Batches Closed</span>`;
        }
        const selected = state.topicIds.includes(Number(t.id));
        const detailPreview = (t.details || '').trim();
        const grpLabel = (t.program_group || '').trim();
        const feeTag = Number(t.tuition_only_fee || 0) > 0
            ? `<span class="badge bg-light text-dark border mt-1" style="font-size:0.68rem;">₹${Number(t.tuition_only_fee)}${Number(t.allow_internship || 0) === 1 && Number(t.tuition_internship_fee || 0) > 0 ? ' • +Intern ₹' + Number(t.tuition_internship_fee) : ''}</span>`
            : '';
        return `
            <div class="topic-item ${selected ? 'selected' : ''} ${disabled ? 'disabled' : ''}"
                 onclick="${disabled ? '' : 'toggleTopic(' + Number(t.id) + ')'}">
                <span class="rtx-choice-check"><i class="fas fa-check"></i></span>
                <div class="topic-info-col">
                    ${grpLabel ? `<div class="mb-1"><span class="badge bg-info-subtle text-info-emphasis border border-info-subtle">${esc(grpLabel)}</span></div>` : ''}
                    <div class="fw-bold small text-dark">${esc(t.topic_name)}</div>
                    <div class="text-muted" style="font-size:0.75rem;"><i class="far fa-calendar-alt me-1"></i>${esc(dateText || 'Scheduled Live Batch')}</div>
                    ${detailPreview ? `<div class="topic-details-snippet">${esc(detailPreview)}</div>` : ''}
                </div>
                <div class="text-end">${seatBadge}${feeTag ? '<br>' + feeTag : ''}</div>
            </div>
        `;
    }).join('');
    updateSelectedBadge();
    updateSelectedTopicDetailBox();
}

function updateSelectedTopicDetailBox() {
    const box = document.getElementById('selectedTopicDetailsBox');
    const titleEl = document.getElementById('selectedTopicDetailTitle');
    const bodyEl = document.getElementById('selectedTopicDetailBody');
    const posterWrap = document.getElementById('selectedTopicPosterWrap');
    const selected = getSelectedTopics();
    const withDetailsOrPoster = selected.filter(t => (t.details || '').trim() !== '' || (t.poster_data || '').trim() !== '');
    if (withDetailsOrPoster.length === 0) {
        box.classList.add('d-none');
        posterWrap.innerHTML = '';
        return;
    }
    titleEl.textContent = selected.map(t => t.topic_name).join(' + ');
    bodyEl.innerHTML = withDetailsOrPoster.map(t => {
        const d = (t.details || '').trim();
        return d ? `<div class="mb-2"><strong>${esc(t.topic_name)}:</strong><br>${esc(d)}</div>` : '';
    }).join('');

    const posterTopic = withDetailsOrPoster.find(t => (t.poster_data || '').trim() !== '');
    if (posterTopic) {
        posterWrap.innerHTML = `<img src="${posterTopic.poster_data}" alt="${esc(posterTopic.topic_name)} Poster" class="tuition-poster-preview">`;
    } else {
        posterWrap.innerHTML = '';
    }
    box.classList.remove('d-none');
}

function toggleTopic(id) {
    clearMissingHighlight();
    const numId = Number(id);
    const idx = state.topicIds.indexOf(numId);
    if (idx === -1) {
        state.topicIds.push(numId);
    } else {
        state.topicIds.splice(idx, 1);
    }

    if (state.mode === 'offline' && state.topicIds.length > 0 && !state.offlineBatch) {
        const firstT = getSelectedTopics()[0];
        if (firstT) {
            const b1Open = firstT.offline_batch1_status === 'open' && Number(firstT.offline_batch1_seats) > 0;
            const b2Open = firstT.offline_batch2_status === 'open' && Number(firstT.offline_batch2_seats) > 0;
            if (b1Open && !b2Open) state.offlineBatch = 'Batch 1';
            else if (!b1Open && b2Open) state.offlineBatch = 'Batch 2';
        }
    }
    renderTopics();
    renderBatches();
    renderPackages(true);
}

function renderBatches() {
    const card = document.getElementById('batchSectionCard');
    const grid = document.getElementById('batchGrid');
    const selected = getSelectedTopics();

    if (state.mode !== 'offline' || selected.length === 0 || isGroupEnquiryMode()) {
        card.classList.add('d-none');
        grid.innerHTML = '';
        return;
    }
    card.classList.remove('d-none');

    const minB1 = Math.min(...selected.map(t => Number(t.offline_batch1_seats)));
    const minB2 = Math.min(...selected.map(t => Number(t.offline_batch2_seats)));
    const b1Open = selected.every(t => t.offline_batch1_status === 'open' && Number(t.offline_batch1_seats) > 0);
    const b2Open = selected.every(t => t.offline_batch2_status === 'open' && Number(t.offline_batch2_seats) > 0);
    const datesSummary = selected.map(t => t.offline_dates).filter(Boolean).join(' • ');

    const batches = [
        { key: 'Batch 1', seats: minB1, open: b1Open },
        { key: 'Batch 2', seats: minB2, open: b2Open },
    ];

    grid.innerHTML = batches.map(b => {
        const selectedCard = state.offlineBatch === b.key;
        const disabled = !b.open;
        return `
            <div class="batch-card ${selectedCard ? 'selected' : ''} ${disabled ? 'disabled' : ''}"
                 onclick="${disabled ? '' : 'selectBatch(\'' + b.key + '\')'}">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="d-inline-flex align-items-center gap-2 fw-bold">
                        <span class="rtx-choice-radio"><i class="fas fa-check"></i></span>
                        ${esc(b.key)}
                    </span>
                    ${b.open
                        ? `<span class="badge bg-success">${b.seats} Seats Left</span>`
                        : `<span class="badge bg-danger">Closed</span>`}
                </div>
                <div class="small text-muted">${esc(datesSummary || 'Scheduled Campus Batch')}</div>
            </div>
        `;
    }).join('');
}

function selectBatch(batchKey) {
    clearMissingHighlight();
    state.offlineBatch = batchKey;
    renderBatches();
}

function renderPackages(autoSuggest) {
    const list = document.getElementById('packagesList');
    const card = document.getElementById('packageSectionCard');
    const nextRow = document.getElementById('step1NextRow');
    const groupRow = document.getElementById('groupActionRow');

    if (isGroupEnquiryMode()) {
        list.innerHTML = '<div class="small text-muted">Custom 20+ group tuition pricing will be finalized by our coordinator.</div>';
        nextRow.classList.add('d-none');
        groupRow.classList.remove('d-none');
        return;
    }

    nextRow.classList.remove('d-none');
    groupRow.classList.add('d-none');
    card.classList.remove('d-none');

    const filtered = getEffectivePackagesForSelection();
    if (filtered.length === 0) {
        list.innerHTML = '<div class="alert alert-warning small mb-0">No tuition fee packages match the selected tuition option for this mode.</div>';
        return;
    }

    const subjCount = getSelectedCount();
    const isPkgEligible = (p) => {
        const teamOk = state.teamSize >= Number(p.min_team_size);
        const reqSub = Number(p.subject_count || 0);
        const subOk = reqSub === 0 || subjCount >= reqSub || subjCount === 0;
        return teamOk && subOk;
    };

    const eligiblePkgs = filtered.filter(isPkgEligible);
    if (autoSuggest && subjCount > 0) {
        const exactSubMatch = eligiblePkgs.find(p => Number(p.subject_count || 0) === subjCount);
        if (exactSubMatch) {
            state.packageId = exactSubMatch.id;
        }
    }
    if (!eligiblePkgs.some(p => String(p.id) === String(state.packageId))) {
        state.packageId = eligiblePkgs.length > 0 ? eligiblePkgs[0].id : null;
    }

    list.innerHTML = filtered.map(p => {
        const teamOk = state.teamSize >= Number(p.min_team_size);
        const reqSub = Number(p.subject_count || 0);
        const subOk = reqSub === 0 || subjCount >= reqSub || subjCount === 0;
        const eligible = teamOk && subOk;
        const selected = String(state.packageId) === String(p.id);
        const hasIntern = Number(p.includes_internship || 0) === 1;
        const idAttr = esc(JSON.stringify(String(p.id)));
        return `
            <div class="pkg-item ${selected ? 'selected' : ''} ${eligible ? '' : 'opacity-50'}"
                 style="${eligible ? '' : 'cursor:not-allowed;'}"
                 onclick="${eligible ? 'selectPackage(' + idAttr + ')' : ''}">
                <div class="d-flex align-items-center gap-2">
                    <span class="rtx-choice-radio"><i class="fas fa-check"></i></span>
                    <div>
                        <div class="fw-bold small text-dark">
                            ${esc(p.label)}
                            ${hasIntern ? '<span class="badge bg-warning text-dark ms-1">10 Activity Points</span>' : ''}
                        </div>
                        ${Number(p.min_team_size) > 1 ? `<div class="small text-warning fw-semibold">Requires ${p.min_team_size}+ students</div>` : ''}
                        ${reqSub > 1 && subjCount < reqSub ? `<div class="small text-info fw-semibold">Select at least ${reqSub} subjects above to unlock</div>` : ''}
                    </div>
                </div>
                <div class="text-end">
                    <span class="fs-5 fw-bold text-primary">₹${Number(p.amount)}</span>
                    <div class="text-muted" style="font-size:0.72rem;">per student</div>
                </div>
            </div>
        `;
    }).join('');
}

function selectPackage(id) {
    clearMissingHighlight();
    state.packageId = id;
    renderPackages(false);
}

function validateStep1() {
    const name = document.getElementById('studentName').value.trim();
    const college = document.getElementById('collegeName').value.trim();
    const wa = document.getElementById('whatsappNumber').value.trim().replace(/\s+/g, '');
    const email = document.getElementById('emailAddress').value.trim();
    const sem = document.getElementById('semester').value;
    const branch = document.getElementById('branch').value;

    if (name.length < 2) return ['Please enter YOUR NAME (in CAPITAL LETTERS for your certificate).', 'studentName'];
    if (college.length < 2) return ['Please enter NAME OF COLLEGE (in CAPITAL LETTERS for your certificate).', 'collegeName'];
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

    const selectedTopics = getSelectedTopics();
    const hasOther = state.otherChecked && state.otherText.trim().length >= 2;
    if (selectedTopics.length === 0 && !hasOther) {
        return ['Please select at least one tuition subject (or specify Other tuition).', 'topicsGrid'];
    }

    if (!isGroupEnquiryMode()) {
        if (state.mode === 'online') {
            for (const t of selectedTopics) {
                if (t.online_status !== 'open' || Number(t.online_seats) < state.teamSize) {
                    return [`Only ${t.online_seats} online seat(s) left for "${t.topic_name}".`, 'topicsGrid'];
                }
            }
        } else if (selectedTopics.length > 0) {
            if (!state.offlineBatch) return ['Please select Batch 1 or Batch 2 for offline classroom tuition.', 'batchGrid'];
            for (const t of selectedTopics) {
                const avail = state.offlineBatch === 'Batch 1' ? Number(t.offline_batch1_seats) : Number(t.offline_batch2_seats);
                const st = state.offlineBatch === 'Batch 1' ? t.offline_batch1_status : t.offline_batch2_status;
                if (st !== 'open' || avail < state.teamSize) {
                    return [`Only ${avail} seat(s) left in ${state.offlineBatch} for "${t.topic_name}".`, 'batchGrid'];
                }
            }
        }
        const pkg = getSelectedPackage();
        if (!pkg) return ['Please select your tuition option / fee package.', 'packagesList'];
        if (state.teamSize < Number(pkg.min_team_size)) {
            return [`"${pkg.label}" requires at least ${pkg.min_team_size} students.`, 'packagesList'];
        }
        const reqSub = Number(pkg.subject_count || 0);
        if (reqSub > 0 && getSelectedCount() < reqSub) {
            return [`"${pkg.label}" requires selecting at least ${reqSub} tuition subjects.`, 'topicsGrid'];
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
    const pkg = getSelectedPackage();
    if (!pkg) return;
    const unit = Number(pkg.amount);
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
    const names = getSelectedTopics().map(t => t.topic_name);
    if (state.otherChecked && state.otherText.trim() !== '') {
        names.push('Other: ' + state.otherText.trim());
    }
    return names.join(', ');
}

function goToStep2() {
    const err = validateStep1();
    if (err) {
        showError(err[0], err[1]);
        return;
    }
    showError('');

    const selectedTopics = getSelectedTopics();
    const pkg = getSelectedPackage();
    const members = collectTeamMembers();

    const modePkgs = getEffectivePackagesForSelection();
    document.getElementById('feeScheduleBulletList').innerHTML = modePkgs.map(p =>
        `<li><strong>${esc(p.label)}</strong> : Rs ${Number(p.amount)}</li>`
    ).join('');

    document.getElementById('sumName').textContent = document.getElementById('studentName').value.trim().toUpperCase();
    document.getElementById('sumCollege').textContent = document.getElementById('collegeName').value.trim().toUpperCase();
    document.getElementById('sumMode').textContent = state.mode === 'online' ? 'Online Tuition (Live Meet + Recorded)' : 'Offline Classroom (<?php echo htmlspecialchars($offlineLocation); ?>)';
    document.getElementById('sumTopic').textContent = getJoinedTopicsText();
    const datesText = selectedTopics.map(t => state.mode === 'online' ? t.online_dates : t.offline_dates).filter(Boolean).join(' | ');
    document.getElementById('sumDates').textContent = datesText || 'Flexible / Scheduled';
    document.getElementById('sumBatchRow').classList.toggle('d-none', state.mode !== 'offline' || selectedTopics.length === 0);
    document.getElementById('sumBatch').textContent = state.offlineBatch || 'N/A';
    document.getElementById('sumPkg').textContent = pkg.label;
    document.getElementById('sumTeam').innerHTML = `${state.teamSize} Student(s)<br><span class="small text-muted">${members.map(m => esc(m.name)).join(', ')}</span>`;

    updateStep2Totals();
    goToStep(2);
}

function buildSelectedWhatsAppLinks() {
    const pkg = getSelectedPackage();
    const includesIntern = pkg && Number(pkg.includes_internship || 0) === 1;
    const selectedTopics = getSelectedTopics();
    const items = [];
    selectedTopics.forEach(t => {
        const regular = (t.whatsapp_link || '').trim();
        const intern = (t.whatsapp_link_internship || '').trim();
        const chosen = (includesIntern && intern !== '') ? intern : regular;
        const variantLabel = (includesIntern && intern !== '') ? 'TUITION WITH INTERNSHIP' : 'TUITION ONLY';
        if (chosen !== '') {
            items.push({ topic: t.topic_name, variant: variantLabel, url: chosen });
        }
    });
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
        const payload = {
            student_name: document.getElementById('studentName').value.trim().toUpperCase(),
            college_name: document.getElementById('collegeName').value.trim().toUpperCase(),
            whatsapp_number: document.getElementById('whatsappNumber').value.trim(),
            semester: document.getElementById('semester').value,
            branch: document.getElementById('branch').value,
            email: document.getElementById('emailAddress').value.trim(),
            mode: state.mode,
            topic_ids: state.topicIds,
            other_tuition: state.otherChecked ? state.otherText.trim() : '',
            offline_batch: state.offlineBatch,
            package_id: String(state.packageId || '').startsWith('topic_') ? 0 : Number(state.packageId || 0),
            option_type: String(state.packageId || '').startsWith('topic_') ? String(state.packageId) : '',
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
        const payload = {
            student_name: document.getElementById('studentName').value.trim().toUpperCase(),
            college_name: document.getElementById('collegeName').value.trim().toUpperCase(),
            whatsapp_number: document.getElementById('whatsappNumber').value.trim(),
            semester: document.getElementById('semester').value,
            branch: document.getElementById('branch').value,
            email: document.getElementById('emailAddress').value.trim(),
            mode: 'group_enquiry',
            topic_ids: state.topicIds,
            other_tuition: state.otherChecked ? state.otherText.trim() : '',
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

function renderSuccessScreen(data) {
    document.getElementById('step1Pane').classList.add('d-none');
    document.getElementById('step2Pane').classList.add('d-none');
    document.getElementById('step3Pane').classList.add('d-none');
    document.getElementById('stepperBar').classList.add('d-none');
    document.getElementById('successPane').classList.remove('d-none');

    document.getElementById('successRegId').textContent = data.reg_id || '';
    if (data.is_group_enquiry) {
        document.getElementById('successHeadline').textContent = 'Group Tuition Enquiry Received!';
        document.getElementById('successSubtext').textContent = 'Our academic coordinator will reach out on WhatsApp to finalize your custom batch & group fee.';
        document.getElementById('successWaBox').classList.add('d-none');
    } else {
        document.getElementById('successHeadline').textContent = 'Tuition Registration Confirmed!';
        document.getElementById('successSubtext').textContent = 'Your tuition seat is reserved and synced to Retechnox Google Drive & Excel Sheets.';
        const links = Array.isArray(data.whatsapp_links) ? data.whatsapp_links : [];
        if (links.length > 0) {
            document.getElementById('successWaBox').classList.remove('d-none');
            document.getElementById('successWaInstr').textContent = data.whatsapp_instruction || 'Join your tuition WhatsApp group(s) and await verification within 24 hours.';
            document.getElementById('successWaLinksWrap').innerHTML = links.map((lk, idx) => `
                <div class="p-2 rounded bg-white border border-success-subtle d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="small fw-bold text-dark">${esc(lk.topic)} <span class="badge bg-success-subtle text-success">${esc(lk.variant || 'TUITION')}</span></div>
                    <div class="d-flex gap-2">
                        <a href="${esc(lk.url)}" target="_blank" rel="noopener" class="btn btn-sm btn-success fw-semibold">
                            <i class="fab fa-whatsapp me-1"></i> Open Group
                        </a>
                        <button type="button" class="btn btn-sm btn-outline-success" onclick="navigator.clipboard.writeText('${esc(lk.url)}');this.textContent='Copied!';">
                            Copy Link
                        </button>
                    </div>
                </div>
            `).join('');
        } else {
            document.getElementById('successWaBox').classList.add('d-none');
        }
    }

    const msgText = data.is_group_enquiry
        ? `Hello Retechnox! I submitted a 20+ Group Tuition Enquiry (Ref: ${data.reg_id}) for ${data.topic_name}.`
        : `Hello Retechnox! I completed tuition registration ${data.reg_id}.\nName: ${document.getElementById('studentName').value.trim().toUpperCase()}\nCollege: ${document.getElementById('collegeName').value.trim().toUpperCase()}\nTuition: ${data.topic_name}\nTotal Paid: ₹${data.total_payable}\nPlease verify my enrollment.`;
    document.getElementById('sendPaymentProofWaBtn').href = `https://wa.me/${RTX_WA_SUPPORT}?text=${encodeURIComponent(msgText)}`;

    window.scrollTo({ top: 0, behavior: 'smooth' });
}

document.getElementById('teamSize').addEventListener('change', function () {
    state.teamSize = Number(this.value) || 1;
    document.getElementById('groupDiscountNote').classList.toggle('d-none', state.teamSize < 8 || state.teamSize > 15);
    document.getElementById('groupEnquiryBox').classList.toggle('d-none', state.teamSize <= 15);
    renderTeamMemberInputs();
    renderTopics();
    renderBatches();
    renderPackages(false);
});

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
        state.topicIds = [Number(match.id)];
        if (state.mode === 'online' && Number(match.online_enabled) !== 1 && Number(match.offline_enabled) === 1) {
            state.mode = 'offline';
        } else if (state.mode === 'offline' && Number(match.offline_enabled) !== 1 && Number(match.online_enabled) === 1) {
            state.mode = 'online';
        }
    }
    setMode(state.mode);
    renderTeamMemberInputs();
    renderPackages(true);
})();

// Warn before leaving while registration is in progress
let rtxAllowUnload = false;
let rtxPendingLeaveHref = '';

function isRegistrationDirty() {
    const successVisible = !document.getElementById('successPane').classList.contains('d-none');
    if (successVisible) return false;
    const hasName = document.getElementById('studentName').value.trim() !== '';
    const hasTx = document.getElementById('transactionId').value.trim() !== '';
    return state.step > 1 || hasName || hasTx || state.topicIds.length > 0;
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
