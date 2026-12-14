<?php
require_once __DIR__ . '/includes/reg_system.php';
require_once __DIR__ . '/includes/seo_head.php';
$bundle = rtxRegGetPublicData();
if (isset($_GET['warm'])) {
    header('Content-Type: application/json; charset=UTF-8');
    echo '{"ok":true}';
    exit;
}
$topics = $bundle['topics'];
$packages = $bundle['packages'];
$settings = $bundle['settings'];

$modeExplicit = isset($_GET['mode']);
$initialMode = strtolower(trim((string)($_GET['mode'] ?? 'online')));
if (!in_array($initialMode, ['online', 'offline'], true)) {
    $initialMode = 'online';
}
$preselectTopic = trim((string)($_GET['topic'] ?? ''));
$topicIdParam = (int)($_GET['topic_id'] ?? 0);
if ($preselectTopic === '' && $topicIdParam > 0) {
    foreach ($topics as $tp) {
        if ((int)$tp['id'] === $topicIdParam) {
            $preselectTopic = (string)$tp['topic_name'];
            if (!$modeExplicit) {
                $onAvail = ((int)$tp['online_enabled'] === 1 && $tp['online_status'] === 'open' && (int)$tp['online_seats'] > 0);
                $offAvail = ((int)$tp['offline_enabled'] === 1 && (($tp['offline_batch1_status'] === 'open' && (int)$tp['offline_batch1_seats'] > 0) || ($tp['offline_batch2_status'] === 'open' && (int)$tp['offline_batch2_seats'] > 0)));
                if (!$onAvail && $offAvail) {
                    $initialMode = 'offline';
                }
            }
            break;
        }
    }
}
$eventIdParam = (int)($_GET['event_id'] ?? 0);
$internIdParam = (int)($_GET['intern_id'] ?? 0);
$linkedEvent = rtxRegGetEventSummary($eventIdParam);
$linkedIntern = rtxRegGetInternshipSummary($internIdParam);
if ($preselectTopic === '') {
    $sourceTitle = strtolower((string)(($linkedIntern['title'] ?? '') ?: ($linkedEvent['title'] ?? '')));
    if ($sourceTitle !== '') {
        foreach ($topics as $tp) {
            if (strpos($sourceTitle, strtolower((string)$tp['topic_name'])) !== false) {
                $preselectTopic = (string)$tp['topic_name'];
                break;
            }
        }
    }
}
$qrSrc = rtxRegGetQrSrc($settings, '');
$waSupportDigits = preg_replace('/\D+/', '', (string)($settings['support_whatsapp'] ?? '916238795437'));
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
<?php include __DIR__ . '/includes/google_tag.php'; ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" id="rtxColorScheme" content="<?php echo stripos($_SERVER['HTTP_USER_AGENT'] ?? '', 'SamsungBrowser') !== false ? 'light dark' : 'only light'; ?>">
    <meta name="supported-color-schemes" content="<?php echo stripos($_SERVER['HTTP_USER_AGENT'] ?? '', 'SamsungBrowser') !== false ? 'light dark' : 'only light'; ?>">
    <meta name="darkreader-lock">
    <meta name="theme-color" content="#ffffff">
    <script>if(/SamsungBrowser/i.test(navigator.userAgent)){document.documentElement.classList.add('rtx-samsung-browser');}</script>
<?php
    $regSeoTitle = $preselectTopic !== ''
        ? ('Register for ' . $preselectTopic . ' Internship | Retechnox Technologies LLP')
        : 'Online & Offline KTU Internship Registration | Retechnox Technologies LLP';
    $regSeoDesc = $preselectTopic !== ''
        ? ('Book your seat for the ' . $preselectTopic . ' online or offline internship at Retechnox Technologies LLP (ISO Certified & MSME Registered). Earn verified certificates for KTU activity points.')
        : 'Register online or offline (Ernakulam) for KTU internships, May–June summer batches & winter cohorts at ISO Certified & MSME Registered Retechnox Technologies LLP.';
    rtxRenderSeoHead([
        'title' => $regSeoTitle,
        'description' => $regSeoDesc,
        'canonical' => 'https://retechnox.in/internship_register.php',
        'ogImage' => 'https://retechnox.in/img/hero_clear_internships.jpg',
        'breadcrumbs' => [
            ['name' => 'Home', 'url' => 'https://retechnox.in/'],
            ['name' => 'Internships', 'url' => 'https://retechnox.in/all_internship.php'],
            ['name' => 'Register', 'url' => 'https://retechnox.in/internship_register.php'],
        ],
    ]);
?>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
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
            background: linear-gradient(180deg, #eff6ff 0%, #f8fafc 45%, #f1f5f9 100%);
            color: #0c1d33;
            font-family: 'Poppins', sans-serif;
        }
        .reg-shell {
            max-width: 920px;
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
            padding: 12px 14px;
            cursor: pointer;
            background: #ffffff;
            transition: all 0.18s ease;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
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
        .disabled .rtx-choice-radio {
            border-color: #cbd5e1;
            background: #f1f5f9;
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
            padding: 12px 14px;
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
        @media (max-width: 680px) {
            .reg-shell { padding: 14px 12px 54px; }
            .reg-hero { padding: 18px 16px; border-radius: 14px; margin-bottom: 14px; }
            .stepper { grid-template-columns: repeat(3, 1fr); gap: 6px; margin-bottom: 14px; }
            .step-pill { flex-direction: column; text-align: center; gap: 4px; padding: 8px 6px; font-size: 0.7rem; line-height: 1.2; }
            .step-pill .step-num { width: 24px; height: 24px; font-size: 0.75rem; }
            .mode-grid, .topic-grid, .batch-grid { grid-template-columns: 1fr; }
            .reg-card { padding: 16px 14px; border-radius: 14px; }
            .topic-item { padding: 11px 12px; }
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
            border-radius: 16px;
            max-width: 430px;
            width: 100%;
            padding: 24px;
            box-shadow: 0 20px 50px rgba(12, 29, 51, 0.25);
            border: 1px solid #dbe7f3;
            text-align: center;
        }
        .rtx-field-missing {
            border-color: #dc2626 !important;
            box-shadow: 0 0 0 0.24rem rgba(220, 38, 38, 0.22) !important;
            animation: rtxShake 0.35s ease;
        }
        @keyframes rtxShake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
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
<?php $activeNav = 'all_internship.php'; include __DIR__ . '/includes/site_header.php'; ?>

<div class="reg-shell">
    <div class="reg-hero">
        <span class="badge-pill"><i class="fas fa-graduation-cap me-1"></i> Official Website Registration</span>
        <?php if ($linkedEvent): ?>
            <div class="mb-2 px-3 py-2 rounded" style="background:rgba(255,255,255,0.16);border:1px solid rgba(255,255,255,0.32);">
                <div class="small fw-semibold"><i class="far fa-calendar-check me-1"></i> Registering via Upcoming Event:</div>
                <div class="fw-bold"><?php echo htmlspecialchars($linkedEvent['title']); ?></div>
            </div>
        <?php elseif ($linkedIntern): ?>
            <div class="mb-2 px-3 py-2 rounded" style="background:rgba(255,255,255,0.16);border:1px solid rgba(255,255,255,0.32);">
                <div class="small fw-semibold"><i class="fas fa-laptop-code me-1"></i> Registering for Live Internship:</div>
                <div class="fw-bold"><?php echo htmlspecialchars($linkedIntern['title']); ?></div>
            </div>
        <?php endif; ?>
        <h1><?php echo htmlspecialchars($settings['banner_title'] ?? 'ONLINE / OFFLINE INTERNSHIP & WORKSHOP 2026'); ?></h1>
        <p class="mb-2 small opacity-90">
            Complete your registration directly on Retechnox in 3 quick steps. Same topic-wise WhatsApp groups apply for both Online &amp; Offline tracks.
        </p>
        <div class="schedule-pills">
            <div class="schedule-pill">
                <i class="fas fa-laptop me-1"></i> <strong>Online:</strong> <?php echo htmlspecialchars($settings['online_schedule_range'] ?? 'Dec 20, 2026 – Jan 11, 2027'); ?>
            </div>
            <div class="schedule-pill">
                <i class="fas fa-map-marker-alt me-1"></i> <strong>Offline (<?php echo htmlspecialchars($settings['offline_location'] ?? 'Ernakulam'); ?>):</strong> <?php echo htmlspecialchars($settings['offline_schedule_range'] ?? 'Dec 20–30, 2026'); ?>
            </div>
        </div>
    </div>

    <!-- 3-Step Indicator -->
    <div class="stepper" id="regStepper">
        <div class="step-pill active" id="pill-1">
            <div class="step-num">1</div>
            <div>Details, Mode &amp; Schedule</div>
        </div>
        <div class="step-pill" id="pill-2">
            <div class="step-num">2</div>
            <div>Fee Summary &amp; QR Payment</div>
        </div>
        <div class="step-pill" id="pill-3">
            <div class="step-num">3</div>
            <div>Screenshot, WhatsApp &amp; Submit</div>
        </div>
    </div>

    <div id="globalError" class="alert alert-danger d-none mb-3"></div>

    <!-- ==================== PAGE 1 ==================== -->
    <div id="step-1" class="step-pane">
        <div class="reg-card">
            <div class="section-heading"><i class="fas fa-user-graduate text-primary"></i> Student Details</div>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Student Name (Full Name for Certificate) <span class="text-danger">*</span></label>
                    <input type="text" id="student_name" class="form-control" placeholder="e.g., Arjun Kumar" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">College Name (Exact Name for Certificate) <span class="text-danger">*</span></label>
                    <input type="text" id="college_name" class="form-control" placeholder="e.g., Model Engineering College" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">WhatsApp Number <span class="text-danger">*</span></label>
                    <input type="tel" id="whatsapp_number" class="form-control" placeholder="e.g., +91 9876543210" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Email Address <span class="text-danger">*</span></label>
                    <input type="email" id="email" class="form-control" placeholder="you@example.com" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Semester <span class="text-danger">*</span></label>
                    <input type="text" id="semester" class="form-control" placeholder="e.g., S5 / 3rd Year" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Branch / Department <span class="text-danger">*</span></label>
                    <input type="text" id="branch" class="form-control" placeholder="e.g., CSE / ECE / EEE / Mech" required>
                </div>
            </div>
        </div>

        <div class="reg-card">
            <div class="section-heading"><i class="fas fa-sliders-h text-primary"></i> 1. Select Internship Mode <span class="text-danger">*</span></div>
            <div class="mode-grid mb-3">
                <div class="mode-card" id="modeCard-online" onclick="selectMode('online')">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong class="fs-6"><i class="fas fa-video text-primary me-1"></i> Online Internship</strong>
                        <span class="badge bg-primary-subtle text-primary">Live via Google Meet</span>
                    </div>
                    <div class="small text-secondary"><?php echo htmlspecialchars($settings['online_schedule_range'] ?? 'Dec 20, 2026 – Jan 11, 2027'); ?></div>
                    <div class="small text-primary mt-1 fw-medium">After 7:00 PM Daily</div>
                </div>
                <div class="mode-card" id="modeCard-offline" onclick="selectMode('offline')">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <strong class="fs-6"><i class="fas fa-building text-success me-1"></i> Offline Internship</strong>
                        <span class="badge bg-success-subtle text-success"><?php echo htmlspecialchars($settings['offline_location'] ?? 'Ernakulam'); ?></span>
                    </div>
                    <div class="small text-secondary"><?php echo htmlspecialchars($settings['offline_schedule_range'] ?? 'Dec 20–30, 2026'); ?></div>
                    <div class="small text-success mt-1 fw-medium">Batch 1 &amp; Batch 2 Slots</div>
                </div>
            </div>

            <div id="onlineNoteBox" class="info-alert-box mb-3">
                <i class="fas fa-video me-1"></i> <strong>Online Schedule:</strong> <?php echo htmlspecialchars($settings['online_time_note'] ?? 'Online classes will be conducted live through Google Meet after 7:00 PM.'); ?>
            </div>

            <div id="offlineNoteBox" class="info-alert-box mb-3 d-none">
                <div class="fw-bold mb-1"><i class="fas fa-info-circle me-1"></i> Important Offline Instructions (<?php echo htmlspecialchars($settings['offline_location'] ?? 'Ernakulam'); ?>)</div>
                <ul class="mb-0 ps-3 small">
                    <li>For offline batches, a <strong>2-week certificate</strong> will be provided.</li>
                    <li>The offline session will be conducted on the <strong>first day</strong> of the mentioned date range.</li>
                    <li>Online classes will be conducted after <strong>7:00 PM</strong>.</li>
                    <li>Special offers are available for groups of <strong>10 or more members</strong>.</li>
                    <li>Students joining as a team of <strong>8 or more members</strong> are eligible for special 2-day or 3-day offline batches.</li>
                    <li>Teams with 10 or more students can choose their preferred offline dates and topics (contact us to check availability).</li>
                    <li>Offline sessions will be conducted at <strong><?php echo htmlspecialchars($settings['offline_location'] ?? 'Ernakulam'); ?></strong>.</li>
                </ul>
            </div>

            <!-- Team Member Count -->
            <div class="row g-3 align-items-center mb-3">
                <div class="col-md-5">
                    <label class="form-label fw-semibold small mb-1">Team Member Count <span class="text-danger">*</span></label>
                    <select id="team_size" class="form-select" onchange="onTeamSizeChange()">
                        <?php for ($m = 1; $m <= 15; $m++): ?>
                            <option value="<?php echo $m; ?>">
                                <?php
                                if ($m === 1) echo '1 Member (Individual)';
                                elseif ($m === 8) echo '8 Members (2-Day / 3-Day Offline Eligible)';
                                elseif ($m === 10) echo '10 Members (Special Group Offer Eligible)';
                                elseif ($m === 15) echo '15 Members (Large College Team)';
                                else echo $m . ' Members';
                                ?>
                            </option>
                        <?php endfor; ?>
                        <option value="20">20+ Members (Group Enquiry)</option>
                    </select>
                </div>
                <div class="col-md-7">
                    <div class="small text-secondary pt-md-4">
                        <i class="fas fa-users text-primary me-1"></i> Registering with friends? Teams of <strong>8+</strong> unlock 2-day / 3-day offline batches; <strong>10+</strong> teams get special group offers &amp; custom offline dates.
                    </div>
                </div>
            </div>

            <!-- All Team Members Details (shown when Team Member Count >= 2) -->
            <div id="teamMembersSection" class="p-3 rounded-3 border bg-light mb-3 d-none">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
                    <strong class="small text-dark">
                        <i class="fas fa-id-card text-primary me-1"></i> All Team Members Full Name &amp; College Name <span class="text-danger">*</span>
                    </strong>
                    <button type="button" class="btn btn-outline-primary btn-sm py-0 px-2" style="font-size:0.74rem;" onclick="copyLeadCollegeToAll()">
                        <i class="fas fa-copy me-1"></i> Same College as Member 1
                    </button>
                </div>
                <p class="small text-secondary mb-2" style="font-size:0.78rem;">
                    Please enter your <strong>Team Name</strong> plus the exact <strong>Full Name</strong> and <strong>College Name</strong> of all selected members. These details are required for generating each student's <strong>Certificate</strong>, listing every member in the Excel sheet, and providing <strong>Live Class / Joining Access</strong>.
                </p>
                <div class="mb-2">
                    <label class="form-label fw-semibold small mb-1">Team Name <span class="text-danger">*</span></label>
                    <input type="text" id="team_name" class="form-control form-control-sm" placeholder="e.g., MEC Techies / Alpha Innovators (groups all team members together in Excel)">
                </div>
                <div class="small bg-white border rounded px-3 py-2 mb-2 text-dark" id="member1PreviewBox">
                    <strong>Member 1 (Team Lead):</strong> Uses the Student Name &amp; College Name entered at the top.
                </div>
                <div id="teamMembersList" class="row g-2"></div>
            </div>

            <!-- Special Group Box for 8+ / 10+ -->
            <div id="specialGroupBox" class="group-alert-box mb-3 d-none">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <strong id="specialGroupTitle"><i class="fas fa-users-cog me-1"></i> Special 8+ Team Offline Option</strong>
                    <a href="https://wa.me/<?php echo $waSupportDigits; ?>?text=<?php echo rawurlencode('Hi Retechnox, we are a team of 8+ / 10+ students looking for offline internship batch availability.'); ?>" target="_blank" class="btn btn-sm btn-success">
                        <i class="fab fa-whatsapp me-1"></i> Contact to Check Availability
                    </a>
                </div>
                <p class="small mb-2" id="specialGroupDesc">
                    Teams of 8 or more can register directly below for 2-Day / 3-Day offline packages, OR submit a custom topic &amp; dates group enquiry without paying yet.
                </p>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" id="isGroupEnquiryMode" onchange="toggleGroupEnquiryFields()">
                    <label class="form-check-label small fw-semibold" for="isGroupEnquiryMode">
                        Submit as Special Group Dates/Topic Enquiry (No upfront payment required)
                    </label>
                </div>
                <div id="groupEnquiryFields" class="row g-2 mt-1 d-none">
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold mb-1">Batch Preference</label>
                        <select id="custom_group_batch_type" class="form-select form-select-sm">
                            <option value="2-Day Offline + 3-Day Online">2-Day Offline Batch</option>
                            <option value="3-Day Offline + 2-Day Online">3-Day Offline Batch</option>
                            <option value="10+ Members Custom Offline Group">10+ Members Custom Offline</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold mb-1">Preferred Topic</label>
                        <input type="text" id="custom_group_topic" class="form-control form-control-sm" placeholder="e.g., AI, ML &amp; Data Science">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-semibold mb-1">Preferred Offline Dates</label>
                        <input type="text" id="custom_group_dates" class="form-control form-control-sm" placeholder="e.g., Dec 27–29, 2026">
                    </div>
                </div>
            </div>

            <!-- Topic Selection -->
            <div id="standardScheduleSection">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1 mt-3">
                    <div>
                        <div class="section-heading mb-0">
                            <i class="fas fa-book-open text-primary"></i> 2. Select Topic &amp; Schedule <span class="text-danger">*</span>
                            <span id="topicOpenCountPill" class="badge bg-success-subtle text-success" style="font-size:0.72rem;"></span>
                        </div>
                        <div class="small text-secondary mt-1">All available topics are shown below — tap any open topic to select it.</div>
                    </div>
                    <input type="search" id="topicSearch" class="form-control form-control-sm" style="max-width:250px;" placeholder="Search topic..." oninput="renderTopics()">
                </div>
                <div class="topic-grid mt-2 mb-3" id="topicGrid"></div>

                <!-- Offline Batch Selection -->
                <div id="offlineBatchSection" class="d-none mb-3">
                    <div class="section-heading mb-2"><i class="fas fa-layer-group text-success"></i> 3. Select Offline Batch (<?php echo htmlspecialchars($settings['offline_location'] ?? 'Ernakulam'); ?>) <span class="text-danger">*</span></div>
                    <div class="batch-grid" id="batchGrid"></div>
                </div>

                <!-- Package / Fee Selection -->
                <div class="section-heading mt-3 mb-2"><i class="fas fa-tag text-primary"></i> Select Registration Package <span class="text-danger">*</span></div>
                <div id="packageList"></div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-4">
                <button type="button" id="groupEnquirySubmitBtn" class="btn btn-warning fw-bold px-4 d-none" onclick="submitGroupEnquiry()">
                    <i class="fas fa-paper-plane me-1"></i> Submit Group Enquiry
                </button>
                <button type="button" id="page1NextBtn" class="btn btn-primary fw-bold px-4 py-2" onclick="goToStep(2)">
                    Next: Fee &amp; Payment <i class="fas fa-arrow-right ms-1"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- ==================== PAGE 2 ==================== -->
    <div id="step-2" class="step-pane d-none">
        <div class="reg-card">
            <div class="section-heading"><i class="fas fa-receipt text-primary"></i> Registration &amp; Fee Summary</div>
            <table class="w-100 summary-table mb-3">
                <tr><td class="text-secondary">Student Name</td><td class="fw-semibold" id="sum_name">-</td></tr>
                <tr><td class="text-secondary">Internship Mode</td><td class="fw-semibold" id="sum_mode">-</td></tr>
                <tr><td class="text-secondary">Selected Topic</td><td class="fw-semibold" id="sum_topic">-</td></tr>
                <tr><td class="text-secondary">Selected Dates</td><td class="fw-semibold" id="sum_dates">-</td></tr>
                <tr id="sum_batch_row"><td class="text-secondary">Offline Batch</td><td class="fw-semibold" id="sum_batch">-</td></tr>
                <tr><td class="text-secondary">Package</td><td class="fw-semibold" id="sum_package">-</td></tr>
                <tr><td class="text-secondary">Team Members</td><td class="fw-semibold" id="sum_team">1</td></tr>
                <tr id="sum_team_name_row" class="d-none"><td class="text-secondary">Team Name</td><td class="fw-semibold" id="sum_team_name"></td></tr>
                <tr id="sum_members_row" class="d-none"><td class="text-secondary">Member List<br><small class="text-muted">(Certificate &amp; Class Access)</small></td><td class="small" id="sum_members"></td></tr>
                <tr><td class="text-secondary">Fee Per Student</td><td class="fw-semibold" id="sum_unit_fee">₹0</td></tr>
                <tr><td class="fw-bold text-primary fs-6">Total Payable Amount</td><td class="fw-bold text-primary fs-5" id="sum_total_fee">₹0</td></tr>
            </table>
            <div class="small text-secondary bg-light rounded p-2 px-3 border">
                <i class="fas fa-tag text-primary me-1"></i> <?php echo htmlspecialchars($settings['referral_note'] ?? 'Referral code offer available.'); ?>
            </div>
        </div>

        <div class="reg-card">
            <div class="section-heading"><i class="fas fa-qrcode text-primary"></i> Scan QR &amp; Enter Transaction ID</div>
            <div class="row g-4 align-items-center">
                <div class="col-md-5">
                    <div class="qr-frame">
                        <div class="fw-bold mb-2"><?php echo htmlspecialchars($settings['qr_merchant_name'] ?? 'Tech Top'); ?></div>
                        <img src="<?php echo htmlspecialchars($qrSrc); ?>" alt="Payment QR Code" loading="lazy" decoding="async">
                        <div class="mt-2 small fw-semibold">
                            UPI ID: <span class="text-primary" id="upiText"><?php echo htmlspecialchars($settings['upi_id'] ?? 'techtopservice1@oksbi'); ?></span>
                        </div>
                        <button type="button" class="btn btn-outline-primary btn-sm mt-2" onclick="copyUpi()">
                            <i class="fas fa-copy me-1"></i> Copy UPI ID
                        </button>
                    </div>
                </div>
                <div class="col-md-7">
                    <p class="small text-secondary mb-3">
                        Pay <strong class="text-dark" id="payHintAmount">₹0</strong> using any UPI app (GPay, PhonePe, Paytm) via the QR code, then enter the 12-digit / UPI Transaction ID below.
                    </p>
                    <label class="form-label fw-semibold small">Transaction ID of Payment <span class="text-danger">*</span></label>
                    <input type="text" id="transaction_id" class="form-control form-control-lg mb-3" placeholder="e.g., 434812345678 or T2612..." required>
                    <div class="small text-muted">
                        <i class="fas fa-shield-alt me-1 text-success"></i> Your Transaction ID will be verified along with your screenshot on the next step.
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <button type="button" class="btn btn-outline-secondary fw-semibold px-4" onclick="goToStep(1)">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </button>
                <button type="button" class="btn btn-primary fw-bold px-4 py-2" onclick="goToStep(3)">
                    Next: Screenshot &amp; WhatsApp <i class="fas fa-arrow-right ms-1"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- ==================== PAGE 3 ==================== -->
    <div id="step-3" class="step-pane d-none">
        <div class="reg-card">
            <div class="section-heading"><i class="fas fa-image text-primary"></i> Final Process — Payment Screenshot</div>
            <div class="mb-3">
                <label class="form-label fw-semibold small">Upload Payment Screenshot <span class="text-danger">*</span></label>
                <input type="file" id="screenshot_file" class="form-control" accept="image/*" onchange="handleScreenshotSelect(event)">
                <div class="small text-secondary mt-1">
                    Screenshot is uploaded directly &amp; securely to Google Drive (auto-compressed on your device for instant upload). Also send to <strong><?php echo htmlspecialchars($settings['support_whatsapp'] ?? '+91 6238795437'); ?></strong> if needed.
                </div>
                <img id="screenshot_preview" class="preview-thumb" alt="Screenshot Preview">
                <div class="mt-2">
                    <label class="small fw-semibold me-3">Already sent screenshot to <?php echo htmlspecialchars($settings['support_whatsapp'] ?? '+91 6238795437'); ?> on WhatsApp?</label>
                    <select id="screenshot_sent_whatsapp" class="form-select form-select-sm d-inline-block" style="width:auto;">
                        <option value="UPLOADED">Uploaded Above (Recommended)</option>
                        <option value="YES">YES (Sent on WhatsApp)</option>
                        <option value="NO">Not Yet</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="reg-card">
            <div class="section-heading"><i class="fab fa-whatsapp text-success"></i> Join Topic-Wise WhatsApp Group</div>
            <div class="wa-group-card mb-3">
                <p class="small mb-2 fw-medium text-dark">
                    <?php echo htmlspecialchars($settings['whatsapp_instruction'] ?? 'Join the WhatsApp group by copying the link below. Please request to join the group only after making the payment. You will be accepted into the group after verification within 24 hours.'); ?>
                </p>
                <div class="p-3 bg-white rounded border">
                    <div class="small text-secondary mb-1">Topic Group Link for: <strong class="text-dark" id="waTopicLabel">-</strong> (Same group for Online &amp; Offline)</div>
                    <div id="waLinkContainer" class="d-flex flex-wrap align-items-center gap-2 mt-2"></div>
                </div>
                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" id="whatsapp_done">
                    <label class="form-check-label small fw-bold" for="whatsapp_done">
                        DONE — I have copied / requested to join the WhatsApp group
                    </label>
                </div>
            </div>

            <div class="p-3 rounded border bg-light mb-3">
                <div class="fw-bold small mb-1"><i class="fab fa-instagram text-danger me-1"></i> Want an Extra ₹<?php echo htmlspecialchars($settings['insta_discount_amount'] ?? '40'); ?> Discount?</div>
                <div class="small text-secondary mb-2">
                    Share our internship poster on your Instagram Story, follow &amp; tag <strong><?php echo htmlspecialchars($settings['insta_handle'] ?? '@retechnox'); ?></strong>, and send the story screenshot to WhatsApp <strong><?php echo htmlspecialchars($settings['support_whatsapp'] ?? '+91 6238795437'); ?></strong> for an instant ₹<?php echo htmlspecialchars($settings['insta_discount_amount'] ?? '40'); ?> refund after verification!
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="insta_discount">
                    <label class="form-check-label small fw-semibold" for="insta_discount">OK (I will claim the ₹<?php echo htmlspecialchars($settings['insta_discount_amount'] ?? '40'); ?> Instagram Story refund)</label>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Referral Code (Optional)</label>
                    <input type="text" id="referral_code" class="form-control" placeholder="Enter referral code if any">
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Comments / Additional Information (Optional)</label>
                    <input type="text" id="comments" class="form-control" placeholder="Any notes for our team">
                </div>
            </div>

            <div class="d-flex justify-content-between mt-4">
                <button type="button" class="btn btn-outline-secondary fw-semibold px-4" onclick="goToStep(2)">
                    <i class="fas fa-arrow-left me-1"></i> Back
                </button>
                <button type="button" id="finalSubmitBtn" class="btn btn-success fw-bold px-4 py-2" onclick="submitFinalRegistration()">
                    <i class="fas fa-check-circle me-1"></i> Submit Registration
                </button>
            </div>
        </div>
    </div>

    <!-- ==================== CONFIRMATION VIEW ==================== -->
    <div id="step-success" class="step-pane d-none">
        <div class="reg-card text-center py-3 py-md-4 px-3 px-md-5" style="border-top:5px solid #16a34a;">
            <div class="d-flex flex-column align-items-center mb-3">
                <div class="d-inline-flex align-items-center gap-2 mb-1">
                    <span class="d-inline-flex align-items-center justify-content-center" style="width:42px;height:42px;border-radius:50%;background:#dcfce7;color:#16a34a;font-size:1.25rem;">
                        <i class="fas fa-check"></i>
                    </span>
                    <h2 class="fw-bold mb-0 fs-3" style="color:#0c1d33;">Registration Successful!</h2>
                </div>
                <p class="text-secondary small mb-2" id="successSubtitle">Complete the important final WhatsApp step right below to activate your seat.</p>
                <div class="d-inline-flex align-items-center gap-2 bg-light border rounded-pill px-3 py-1">
                    <span class="text-secondary small">Reg ID:</span>
                    <strong class="text-primary" id="successRegId">RTX-</strong>
                    <button type="button" class="btn btn-link btn-sm p-0 text-primary" onclick="copyText(document.getElementById('successRegId').textContent.trim())" title="Copy Registration ID">
                        <i class="fas fa-copy"></i>
                    </button>
                </div>
            </div>

            <!-- FOCUSED IMPORTANT FINAL STEP RIGHT UNDER HEADER (NO SCROLL NEEDED!) -->
            <div class="mx-auto text-start p-3 p-md-4 mb-4 rtx-final-step-focus" style="max-width:560px;">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                    <span class="badge bg-danger text-white px-2 py-1" style="font-size:0.75rem;letter-spacing:0.6px;">
                        <i class="fas fa-exclamation-triangle me-1"></i> IMPORTANT — FINAL VERIFICATION STEP
                    </span>
                    <span class="small fw-bold text-danger">Required for All Students</span>
                </div>
                <h5 class="fw-bold text-dark mb-2" style="font-size:1rem;">
                    Send Payment Screenshot on WhatsApp to <span class="text-danger"><?php echo htmlspecialchars($settings['support_whatsapp'] ?? '+91 6238795437'); ?></span>
                </h5>
                <ul class="small text-dark ps-3 mb-2" style="line-height:1.55;">
                    <li>Attach your <strong>Payment Screenshot</strong></li>
                    <li>Include your <strong>Full Name</strong>, <strong>College Name</strong>, and <strong>Registered Topic Name</strong></li>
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

<div id="rtxSubmitLoader" aria-hidden="true">
    <div class="rtx-submit-ring"></div>
    <div id="rtxSubmitLoaderTitle" class="fw-bold fs-5 text-dark">Submitting Registration...</div>
    <div id="rtxSubmitLoaderSub" class="small text-secondary mt-1">Securing your seat &amp; generating Registration ID</div>
    <div class="rtx-submit-bar-wrap"><div class="rtx-submit-bar"></div></div>
</div>

<!-- Confirmation Modal on Browser Back / Page Exit During Registration -->
<div id="rtxExitModal" role="dialog" aria-modal="true" aria-labelledby="rtxExitTitle">
    <div class="rtx-exit-box">
        <div class="mb-2" style="font-size:2.4rem;color:#f59e0b;"><i class="fas fa-exclamation-triangle"></i></div>
        <h5 id="rtxExitTitle" class="fw-bold text-dark mb-2">Leave Registration Process?</h5>
        <p class="small text-secondary mb-4">
            You are currently registering for the internship. If you exit now, your entered details and progress will not be saved.
        </p>
        <div class="d-grid gap-2">
            <button type="button" class="btn btn-primary fw-bold" onclick="stayInRegistration()">
                Stay &amp; Continue Registration
            </button>
            <button type="button" id="rtxPrevStepBtn" class="btn btn-outline-primary fw-semibold d-none" onclick="goBackOneStepFromModal()">
                Go Back to Previous Step
            </button>
            <button type="button" class="btn btn-outline-danger fw-semibold" onclick="confirmExitRegistration()">
                Yes, Exit Registration
            </button>
        </div>
    </div>
</div>

<?php include __DIR__ . '/includes/site_footer.php'; ?>
<?php include __DIR__ . '/includes/social_modal.php'; ?>

<script>
const RTX_TOPICS = <?php echo json_encode($topics, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
const RTX_PACKAGES = <?php echo json_encode($packages, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
const RTX_WA_SUPPORT = <?php echo json_encode($waSupportDigits); ?>;
const RTX_WA_DISPLAY = <?php echo json_encode((string)($settings['support_whatsapp'] ?? '+91 6238795437')); ?>;

const state = {
    step: 1,
    mode: <?php echo json_encode($initialMode); ?>,
    topicId: null,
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

function getSelectedTopic() {
    return RTX_TOPICS.find(t => Number(t.id) === Number(state.topicId)) || null;
}

function getSelectedPackage() {
    return RTX_PACKAGES.find(p => Number(p.id) === Number(state.packageId)) || null;
}

function selectMode(mode) {
    state.mode = mode;
    state.topicId = null;
    state.offlineBatch = '';
    state.packageId = null;
    document.getElementById('modeCard-online').classList.toggle('active', mode === 'online');
    document.getElementById('modeCard-offline').classList.toggle('active', mode === 'offline');
    document.getElementById('onlineNoteBox').classList.toggle('d-none', mode !== 'online');
    document.getElementById('offlineNoteBox').classList.toggle('d-none', mode !== 'offline');
    document.getElementById('offlineBatchSection').classList.toggle('d-none', mode !== 'offline');
    renderTopics();
    renderPackages();
}

function renderTopics() {
    const q = (document.getElementById('topicSearch').value || '').trim().toLowerCase();
    const grid = document.getElementById('topicGrid');
    const countPill = document.getElementById('topicOpenCountPill');
    const isTopicOpenForMode = (t) => {
        if (state.mode === 'online') {
            return t.online_status === 'open' && Number(t.online_seats) > 0;
        }
        return (t.offline_batch1_status === 'open' && Number(t.offline_batch1_seats) > 0)
            || (t.offline_batch2_status === 'open' && Number(t.offline_batch2_seats) > 0);
    };

    const list = RTX_TOPICS.filter(t => {
        const enabled = state.mode === 'online' ? Number(t.online_enabled) === 1 : Number(t.offline_enabled) === 1;
        if (!enabled) return false;
        if (q && !String(t.topic_name).toLowerCase().includes(q)) return false;
        return true;
    }).sort((a, b) => {
        const aOpen = isTopicOpenForMode(a) ? 0 : 1;
        const bOpen = isTopicOpenForMode(b) ? 0 : 1;
        if (aOpen !== bOpen) return aOpen - bOpen;
        return Number(a.sort_order || 100) - Number(b.sort_order || 100);
    });

    const openTotal = list.filter(isTopicOpenForMode).length;
    if (countPill) {
        countPill.textContent = `${openTotal} Open`;
    }

    if (list.length === 0) {
        grid.innerHTML = '<div class="text-secondary small p-3">No matching topics available in this mode.</div>';
        return;
    }

    grid.innerHTML = list.map(t => {
        const isOnline = state.mode === 'online';
        const dates = isOnline ? t.online_dates : t.offline_dates;
        let disabled = false;
        let badgeHtml = '';

        if (isOnline) {
            const seats = Number(t.online_seats);
            disabled = (t.online_status !== 'open' || seats <= 0);
            badgeHtml = disabled
                ? '<span class="badge bg-danger-subtle text-danger">Closed</span>'
                : `<span class="badge bg-success-subtle text-success">${seats} seats left</span>`;
        } else {
            const b1Open = (t.offline_batch1_status === 'open' && Number(t.offline_batch1_seats) > 0);
            const b2Open = (t.offline_batch2_status === 'open' && Number(t.offline_batch2_seats) > 0);
            disabled = (!b1Open && !b2Open);
            badgeHtml = disabled
                ? '<span class="badge bg-danger-subtle text-danger">Batch 1 &amp; 2 Closed</span>'
                : `<span class="badge bg-info-subtle text-primary">B1: ${b1Open ? t.offline_batch1_seats : 'Closed'} | B2: ${b2Open ? t.offline_batch2_seats : 'Closed'}</span>`;
        }

        const selected = Number(state.topicId) === Number(t.id);
        return `
            <div class="topic-item ${selected ? 'selected' : ''} ${disabled ? 'disabled' : ''}"
                 onclick="${disabled ? '' : `selectTopic(${Number(t.id)})`}">
                <span class="rtx-choice-radio">${selected ? '<i class="fas fa-check"></i>' : ''}</span>
                <div class="topic-info-col">
                    <div class="d-flex justify-content-between align-items-center gap-2 flex-wrap">
                        <strong class="small text-dark">${esc(t.topic_name)}</strong>
                        ${badgeHtml}
                    </div>
                    <div class="small text-secondary mt-1">
                        <i class="far fa-calendar-alt me-1"></i> ${esc(dates)}
                        ${selected ? ' <span class="text-primary fw-semibold ms-1">&bull; Selected</span>' : ''}
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

function selectTopic(id) {
    state.topicId = Number(id);
    state.offlineBatch = '';
    renderTopics();
    renderBatches();
}

function renderBatches() {
    if (state.mode !== 'offline') return;
    const sec = document.getElementById('offlineBatchSection');
    const grid = document.getElementById('batchGrid');
    const t = getSelectedTopic();
    if (!t) {
        sec.classList.add('d-none');
        grid.innerHTML = '';
        return;
    }
    sec.classList.remove('d-none');
    const b1Seats = Number(t.offline_batch1_seats);
    const b2Seats = Number(t.offline_batch2_seats);
    const b1Open = t.offline_batch1_status === 'open' && b1Seats > 0;
    const b2Open = t.offline_batch2_status === 'open' && b2Seats > 0;

    grid.innerHTML = [
        { name: 'Batch 1', open: b1Open, seats: b1Seats },
        { name: 'Batch 2', open: b2Open, seats: b2Seats }
    ].map(b => {
        const sel = state.offlineBatch === b.name;
        return `
            <div class="batch-card ${sel ? 'selected' : ''} ${b.open ? '' : 'disabled'}"
                 onclick="${b.open ? `selectBatch('${b.name}')` : ''}">
                <div class="d-flex justify-content-between align-items-center">
                    <strong>${b.name}</strong>
                    ${b.open
                        ? `<span class="badge bg-success-subtle text-success">${b.seats} seats available</span>`
                        : '<span class="badge bg-danger-subtle text-danger">Full / Closed</span>'}
                </div>
                <div class="small text-secondary mt-1">${esc(t.offline_dates)} &bull; First day offline session</div>
            </div>
        `;
    }).join('');
}

function selectBatch(name) {
    state.offlineBatch = name;
    renderBatches();
}

function saveCurrentMemberInputs() {
    if (!state.memberDrafts) state.memberDrafts = {};
    document.querySelectorAll('.rtx-member-row').forEach(row => {
        const idx = Number(row.getAttribute('data-idx'));
        const n = row.querySelector('.rtx-member-name');
        const c = row.querySelector('.rtx-member-college');
        state.memberDrafts[idx] = {
            name: n ? n.value : '',
            college: c ? c.value : ''
        };
    });
}

function renderTeamMemberInputs() {
    saveCurrentMemberInputs();
    const sec = document.getElementById('teamMembersSection');
    const listEl = document.getElementById('teamMembersList');
    if (state.teamSize < 2) {
        sec.classList.add('d-none');
        listEl.innerHTML = '';
        return;
    }
    sec.classList.remove('d-none');
    let html = '';
    for (let i = 2; i <= state.teamSize; i++) {
        const saved = (state.memberDrafts && state.memberDrafts[i]) ? state.memberDrafts[i] : { name: '', college: '' };
        html += `
            <div class="col-12 rtx-member-row" data-idx="${i}">
                <div class="row g-2 align-items-center bg-white border rounded p-2 mx-0">
                    <div class="col-md-2">
                        <span class="badge bg-primary-subtle text-primary">Member ${i}</span>
                    </div>
                    <div class="col-md-5">
                        <input type="text" class="form-control form-control-sm rtx-member-name" placeholder="Member ${i} Full Name (for Certificate)" value="${esc(saved.name)}" required>
                    </div>
                    <div class="col-md-5">
                        <input type="text" class="form-control form-control-sm rtx-member-college" placeholder="Member ${i} College Name" value="${esc(saved.college)}" required>
                    </div>
                </div>
            </div>
        `;
    }
    listEl.innerHTML = html;
}

function copyLeadCollegeToAll() {
    const leadCollege = document.getElementById('college_name').value.trim();
    if (!leadCollege) {
        alert('Please enter Member 1 College Name at the top first.');
        return;
    }
    document.querySelectorAll('.rtx-member-college').forEach(inp => {
        if (!inp.value.trim()) inp.value = leadCollege;
    });
    saveCurrentMemberInputs();
}

function collectTeamMembers() {
    const members = [{
        name: document.getElementById('student_name').value.trim(),
        college: document.getElementById('college_name').value.trim()
    }];
    if (state.teamSize >= 2) {
        document.querySelectorAll('.rtx-member-row').forEach(row => {
            const n = (row.querySelector('.rtx-member-name')?.value || '').trim();
            const c = (row.querySelector('.rtx-member-college')?.value || '').trim();
            members.push({ name: n, college: c });
        });
    }
    return members;
}

function validateTeamMembers() {
    if (state.teamSize < 2) return null;
    const tNameEl = document.getElementById('team_name');
    if (!tNameEl || !tNameEl.value.trim()) {
        return { msg: 'Please enter your Team Name so all team members are grouped together cleanly.', el: tNameEl };
    }
    const rows = document.querySelectorAll('.rtx-member-row');
    for (let i = 0; i < rows.length; i++) {
        const idx = rows[i].getAttribute('data-idx');
        const nEl = rows[i].querySelector('.rtx-member-name');
        const cEl = rows[i].querySelector('.rtx-member-college');
        if (!nEl || !nEl.value.trim()) {
            return { msg: `Please enter Full Name for Member ${idx} (needed for certificate & class access).`, el: nEl };
        }
        if (!cEl || !cEl.value.trim()) {
            return { msg: `Please enter College Name for Member ${idx} (needed for certificate & class access).`, el: cEl };
        }
    }
    return null;
}

function onTeamSizeChange() {
    state.teamSize = Number(document.getElementById('team_size').value || 1);
    renderTeamMemberInputs();
    const box = document.getElementById('specialGroupBox');
    const title = document.getElementById('specialGroupTitle');
    const desc = document.getElementById('specialGroupDesc');
    if (state.teamSize >= 8) {
        box.classList.remove('d-none');
        if (state.teamSize >= 10) {
            title.innerHTML = '<i class="fas fa-crown me-1"></i> 10+ Members Special Group Offer Unlocked!';
            desc.textContent = 'Teams with 10+ students get special group discounts and can request custom offline dates & topics at Ernakulam, or register directly below.';
        } else {
            title.innerHTML = '<i class="fas fa-users-cog me-1"></i> 8+ Members — Special 2-Day / 3-Day Offline Eligible';
            desc.textContent = 'Your team is eligible for special 2-day or 3-day offline batches. Choose a package below or submit a custom offline enquiry.';
        }
    } else {
        box.classList.add('d-none');
        document.getElementById('isGroupEnquiryMode').checked = false;
        toggleGroupEnquiryFields();
    }
    renderPackages();
}

function toggleGroupEnquiryFields() {
    const enq = document.getElementById('isGroupEnquiryMode').checked;
    document.getElementById('groupEnquiryFields').classList.toggle('d-none', !enq);
    document.getElementById('standardScheduleSection').classList.toggle('d-none', enq);
    document.getElementById('page1NextBtn').classList.toggle('d-none', enq);
    document.getElementById('groupEnquirySubmitBtn').classList.toggle('d-none', !enq);
}

function renderPackages() {
    const list = RTX_PACKAGES.filter(p => p.mode === state.mode && state.teamSize >= Number(p.min_team_size || 1));
    const el = document.getElementById('packageList');
    if (list.length === 0) {
        el.innerHTML = '<div class="small text-secondary">No active packages configured for this selection.</div>';
        return;
    }
    if (!list.some(p => Number(p.id) === Number(state.packageId))) {
        state.packageId = Number(list[0].id);
    }
    el.innerHTML = list.map(p => {
        const sel = Number(state.packageId) === Number(p.id);
        const total = Number(p.amount) * state.teamSize;
        return `
            <div class="pkg-item ${sel ? 'selected' : ''}" onclick="selectPackage(${Number(p.id)})">
                <div class="d-flex align-items-center gap-2 min-width-0">
                    <span class="rtx-choice-radio">${sel ? '<i class="fas fa-check"></i>' : ''}</span>
                    <div>
                        <div class="fw-semibold small text-dark">${esc(p.label)}</div>
                        <div class="small text-secondary">₹${Number(p.amount)} per student &times; ${state.teamSize} = <strong>₹${total}</strong></div>
                    </div>
                </div>
                <span class="badge bg-primary fs-6 flex-shrink-0">₹${total}</span>
            </div>
        `;
    }).join('');
}

function selectPackage(id) {
    state.packageId = Number(id);
    renderPackages();
}

function validateStep1() {
    const fieldMsgs = [
        ['student_name', 'Please enter your Full Name (required for certificate).'],
        ['college_name', 'Please enter your College Name.'],
        ['whatsapp_number', 'Please enter your WhatsApp Number.'],
        ['email', 'Please enter your Email Address.'],
        ['semester', 'Please enter your Semester.'],
        ['branch', 'Please enter your Branch / Department.']
    ];
    for (const [id, msg] of fieldMsgs) {
        const el = document.getElementById(id);
        if (!el || !el.value.trim()) {
            return { msg, el };
        }
    }
    const emailEl = document.getElementById('email');
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailEl.value.trim())) {
        return { msg: 'Please enter a valid Email Address.', el: emailEl };
    }
    const memErr = validateTeamMembers();
    if (memErr) return memErr;
    const t = getSelectedTopic();
    if (!t) return { msg: 'Please select a topic from the schedule.', el: 'topicGrid' };
    if (state.mode === 'online') {
        if (Number(t.online_seats) < state.teamSize) {
            return { msg: `Only ${t.online_seats} seat(s) left in ${t.topic_name}.`, el: 'topicGrid' };
        }
    } else {
        if (!state.offlineBatch) return { msg: 'Please select Batch 1 or Batch 2 for Offline mode.', el: 'offlineBatchSection' };
        const seats = state.offlineBatch === 'Batch 1' ? Number(t.offline_batch1_seats) : Number(t.offline_batch2_seats);
        if (seats < state.teamSize) {
            return { msg: `Only ${seats} seat(s) left in ${state.offlineBatch} for ${t.topic_name}.`, el: 'offlineBatchSection' };
        }
    }
    if (!getSelectedPackage()) return { msg: 'Please select a registration fee package.', el: 'packageList' };
    return null;
}

function goToStep(target) {
    showError('');
    if (target >= 2) {
        const err1 = validateStep1();
        if (err1) { showError(err1.msg, err1.el); return; }
        populateStep2();
    }
    if (target >= 3) {
        const txEl = document.getElementById('transaction_id');
        if (!txEl || !txEl.value.trim()) { showError('Please enter your Payment Transaction ID before continuing.', txEl); return; }
        populateStep3();
    }
    state.step = target;
    [1, 2, 3].forEach(n => {
        document.getElementById('step-' + n).classList.toggle('d-none', n !== target);
        const pill = document.getElementById('pill-' + n);
        pill.classList.toggle('active', n === target);
        pill.classList.toggle('done', n < target);
    });
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function populateStep2() {
    const t = getSelectedTopic();
    const p = getSelectedPackage();
    const dates = state.mode === 'online' ? t.online_dates : t.offline_dates;
    const total = Number(p.amount) * state.teamSize;
    document.getElementById('sum_name').textContent = document.getElementById('student_name').value.trim();
    document.getElementById('sum_mode').textContent = state.mode === 'online' ? 'Online Internship (Live Google Meet after 7 PM)' : 'Offline Internship (Ernakulam)';
    document.getElementById('sum_topic').textContent = t.topic_name;
    document.getElementById('sum_dates').textContent = dates;
    document.getElementById('sum_batch_row').classList.toggle('d-none', state.mode !== 'offline');
    document.getElementById('sum_batch').textContent = state.offlineBatch || 'N/A';
    document.getElementById('sum_package').textContent = p.label;
    document.getElementById('sum_team').textContent = state.teamSize;
    const tNameRow = document.getElementById('sum_team_name_row');
    const tNameCell = document.getElementById('sum_team_name');
    const memRow = document.getElementById('sum_members_row');
    const memCell = document.getElementById('sum_members');
    if (state.teamSize >= 2 && memRow && memCell) {
        if (tNameRow && tNameCell) {
            tNameCell.textContent = (document.getElementById('team_name')?.value || '').trim();
            tNameRow.classList.remove('d-none');
        }
        const members = collectTeamMembers();
        memCell.innerHTML = members.map((m, idx) => `<div><strong>${idx + 1}.</strong> ${esc(m.name)} <span class="text-secondary">(${esc(m.college)})</span></div>`).join('');
        memRow.classList.remove('d-none');
    } else {
        if (tNameRow) tNameRow.classList.add('d-none');
        if (memRow) memRow.classList.add('d-none');
    }
    document.getElementById('sum_unit_fee').textContent = '₹' + p.amount;
    document.getElementById('sum_total_fee').textContent = '₹' + total;
    document.getElementById('payHintAmount').textContent = '₹' + total;
}

function populateStep3() {
    const t = getSelectedTopic();
    document.getElementById('waTopicLabel').textContent = t.topic_name;
    const link = (t.whatsapp_link || '').trim();
    const wrap = document.getElementById('waLinkContainer');
    if (link) {
        wrap.innerHTML = `
            <code class="small bg-light p-2 rounded border text-break flex-grow-1">${esc(link)}</code>
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="copyText('${esc(link)}')"><i class="fas fa-copy me-1"></i> Copy Link</button>
            <a href="${esc(link)}" target="_blank" class="btn btn-success btn-sm fw-semibold"><i class="fab fa-whatsapp me-1"></i> Join WhatsApp Group</a>
        `;
    } else {
        const waFallback = `https://wa.me/${RTX_WA_SUPPORT}?text=` + encodeURIComponent(`Hi Retechnox, I registered for ${t.topic_name} (${state.mode}). Please share the WhatsApp group link.`);
        wrap.innerHTML = `
            <span class="small text-secondary">Group link for <strong>${esc(t.topic_name)}</strong> will be sent after verification, or click below:</span>
            <a href="${waFallback}" target="_blank" class="btn btn-success btn-sm fw-semibold"><i class="fab fa-whatsapp me-1"></i> Message ${esc(RTX_WA_DISPLAY)}</a>
        `;
    }
}

function copyUpi() {
    copyText(document.getElementById('upiText').textContent.trim());
}

function copyText(txt) {
    navigator.clipboard.writeText(txt).then(() => alert('Copied: ' + txt)).catch(() => {});
}

function handleScreenshotSelect(e) {
    const file = e.target.files && e.target.files[0];
    if (!file) {
        state.screenshotBase64 = '';
        return;
    }
    const reader = new FileReader();
    reader.onload = function(ev) {
        const img = new Image();
        img.onload = function() {
            const maxDim = 800;
            let w = img.width, h = img.height;
            if (w > maxDim || h > maxDim) {
                const ratio = Math.min(maxDim / w, maxDim / h);
                w = Math.round(w * ratio);
                h = Math.round(h * ratio);
            }
            const canvas = document.createElement('canvas');
            canvas.width = w;
            canvas.height = h;
            canvas.getContext('2d').drawImage(img, 0, 0, w, h);
            state.screenshotBase64 = canvas.toDataURL('image/jpeg', 0.72);
            const prev = document.getElementById('screenshot_preview');
            prev.src = state.screenshotBase64;
            prev.style.display = 'block';
        };
        img.src = ev.target.result;
    };
    reader.readAsDataURL(file);
}

async function submitFinalRegistration() {
    showError('');
    const sentFlag = document.getElementById('screenshot_sent_whatsapp').value;
    if (!state.screenshotBase64 && sentFlag !== 'YES') {
        showError('Please upload your payment screenshot (or select YES if you already sent it on WhatsApp).', 'screenshot_file');
        return;
    }
    if (!document.getElementById('whatsapp_done').checked) {
        showError('Please tick DONE after copying / joining the WhatsApp group link.', 'whatsapp_done');
        return;
    }

    const btn = document.getElementById('finalSubmitBtn');
    const subLoader = document.getElementById('rtxSubmitLoader');
    const subTitle = document.getElementById('rtxSubmitLoaderTitle');
    const subSub = document.getElementById('rtxSubmitLoaderSub');
    if (subTitle) subTitle.textContent = 'Submitting Registration...';
    if (subSub) subSub.textContent = 'Securing your seat & generating Registration ID';
    if (subLoader) subLoader.classList.add('active');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Submitting...';

    const payload = {
        submission_type: 'registration',
        student_name: document.getElementById('student_name').value.trim(),
        college_name: document.getElementById('college_name').value.trim(),
        whatsapp_number: document.getElementById('whatsapp_number').value.trim(),
        email: document.getElementById('email').value.trim(),
        semester: document.getElementById('semester').value.trim(),
        branch: document.getElementById('branch').value.trim(),
        mode: state.mode,
        topic_id: state.topicId,
        offline_batch: state.offlineBatch,
        package_id: state.packageId,
        team_size: state.teamSize,
        team_name: (document.getElementById('team_name')?.value || '').trim(),
        team_members: collectTeamMembers(),
        transaction_id: document.getElementById('transaction_id').value.trim(),
        screenshot_base64: state.screenshotBase64,
        screenshot_sent_whatsapp: sentFlag,
        whatsapp_done: document.getElementById('whatsapp_done').checked,
        insta_discount: document.getElementById('insta_discount').checked,
        referral_code: document.getElementById('referral_code').value.trim(),
        comments: document.getElementById('comments').value.trim()
    };

    try {
        const res = await fetch('register_submit.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (!data.ok) {
            if (subLoader) subLoader.classList.remove('active');
            showError(data.error || 'Could not complete registration.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-check-circle me-1"></i> Submit Registration';
            return;
        }
        if (subLoader) subLoader.classList.remove('active');
        showSuccessScreen(data);
    } catch (err) {
        if (subLoader) subLoader.classList.remove('active');
        showError('Network error submitting form. Please try again.');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-check-circle me-1"></i> Submit Registration';
    }
}

async function submitGroupEnquiry() {
    showError('');
    const reqFields = [
        ['student_name', 'Please enter your Full Name.'],
        ['college_name', 'Please enter your College Name.'],
        ['whatsapp_number', 'Please enter your WhatsApp Number.'],
        ['email', 'Please enter your Email Address.'],
        ['semester', 'Please enter your Semester.'],
        ['branch', 'Please enter your Branch.'],
        ['custom_group_topic', 'Please enter your Preferred Topic for the group enquiry.'],
        ['custom_group_dates', 'Please enter your Preferred Offline Dates for the group enquiry.']
    ];
    for (const [id, msg] of reqFields) {
        const el = document.getElementById(id);
        if (!el || !el.value.trim()) {
            showError(msg, el);
            return;
        }
    }
    const memErr = validateTeamMembers();
    if (memErr) {
        showError(memErr.msg, memErr.el);
        return;
    }
    const btn = document.getElementById('groupEnquirySubmitBtn');
    const subLoader = document.getElementById('rtxSubmitLoader');
    const subTitle = document.getElementById('rtxSubmitLoaderTitle');
    const subSub = document.getElementById('rtxSubmitLoaderSub');
    if (subTitle) subTitle.textContent = 'Sending Group Enquiry...';
    if (subSub) subSub.textContent = 'Recording your team request & syncing';
    if (subLoader) subLoader.classList.add('active');
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Sending Enquiry...';

    const payload = {
        submission_type: 'group_enquiry',
        student_name: document.getElementById('student_name').value.trim(),
        college_name: document.getElementById('college_name').value.trim(),
        whatsapp_number: document.getElementById('whatsapp_number').value.trim(),
        email: document.getElementById('email').value.trim(),
        semester: document.getElementById('semester').value.trim(),
        branch: document.getElementById('branch').value.trim(),
        mode: 'offline',
        team_size: state.teamSize,
        team_name: (document.getElementById('team_name')?.value || '').trim(),
        team_members: collectTeamMembers(),
        custom_group_batch_type: document.getElementById('custom_group_batch_type').value,
        custom_group_topic: document.getElementById('custom_group_topic').value.trim(),
        custom_group_dates: document.getElementById('custom_group_dates').value.trim(),
        comments: 'Group Enquiry via Registration Form'
    };

    try {
        const res = await fetch('register_submit.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const data = await res.json();
        if (!data.ok) {
            if (subLoader) subLoader.classList.remove('active');
            showError(data.error || 'Could not submit group enquiry.');
            btn.disabled = false;
            btn.innerHTML = '<i class="fas fa-paper-plane me-1"></i> Submit Group Enquiry';
            return;
        }
        if (subLoader) subLoader.classList.remove('active');
        showSuccessScreen(data);
    } catch (err) {
        if (subLoader) subLoader.classList.remove('active');
        showError('Network error sending enquiry.');
        btn.disabled = false;
        btn.innerHTML = '<i class="fas fa-paper-plane me-1"></i> Submit Group Enquiry';
    }
}

function showSuccessScreen(data) {
    state.submitted = true;
    state.allowExit = true;
    [1, 2, 3].forEach(n => {
        document.getElementById('step-' + n).classList.add('d-none');
        document.getElementById('pill-' + n).classList.remove('active');
        document.getElementById('pill-' + n).classList.add('done');
    });
    document.getElementById('step-success').classList.remove('d-none');
    document.getElementById('successRegId').textContent = data.reg_id;
    document.getElementById('successSubtitle').textContent = data.sync_note || 'Your registration is confirmed! Complete the important final WhatsApp step below.';
    document.getElementById('successDetailsBox').innerHTML = `
        <table class="w-100 summary-table mb-0">
            <tr><td class="text-secondary">Student Name</td><td class="fw-semibold">${esc(data.student_name)}</td></tr>
            ${data.college_name ? `<tr><td class="text-secondary">College Name</td><td class="fw-semibold">${esc(data.college_name)}</td></tr>` : ''}
            <tr><td class="text-secondary">Mode</td><td class="fw-semibold">${esc(data.mode)}</td></tr>
            <tr><td class="text-secondary">Registered Topic</td><td class="fw-semibold text-primary">${esc(data.topic_name)}</td></tr>
            <tr><td class="text-secondary">Dates</td><td class="fw-semibold">${esc(data.selected_dates)}</td></tr>
            ${data.offline_batch && data.offline_batch !== 'N/A' ? `<tr><td class="text-secondary">Offline Batch</td><td class="fw-semibold">${esc(data.offline_batch)}</td></tr>` : ''}
            ${data.team_name ? `<tr><td class="text-secondary">Team Name</td><td class="fw-semibold">${esc(data.team_name)}</td></tr>` : ''}
            <tr><td class="text-secondary">Team Members</td><td class="fw-semibold">${Number(data.team_size)} Member(s)</td></tr>
            ${data.submission_type !== 'group_enquiry' ? `<tr><td class="text-secondary fw-bold">Total Paid</td><td class="fw-bold text-success">₹${Number(data.total_payable)}</td></tr>` : ''}
        </table>
    `;

    const waMsgLines = [
        `Hello Retechnox, I have completed my registration. Please find my details & payment screenshot below:`,
        ``,
        `Registration ID: ${data.reg_id}`,
        `Full Name: ${data.student_name}`,
        data.college_name ? `College Name: ${data.college_name}` : '',
        `Registered Topic: ${data.topic_name}`,
        `Mode: ${data.mode} (${data.selected_dates})`,
        data.offline_batch && data.offline_batch !== 'N/A' ? `Offline Batch: ${data.offline_batch}` : '',
        data.team_name ? `Team Name: ${data.team_name} (${Number(data.team_size)} Members)` : `Team Size: ${Number(data.team_size)}`,
        data.transaction_id ? `Transaction ID: ${data.transaction_id}` : '',
        data.submission_type !== 'group_enquiry' ? `Amount Paid: ₹${Number(data.total_payable)}` : ''
    ].filter(Boolean).join('\n');

    const waSendUrl = `https://wa.me/${RTX_WA_SUPPORT}?text=` + encodeURIComponent(waMsgLines);
    const waWrap = document.getElementById('successWaBtnWrap');
    let btnsHtml = `
        <a href="${waSendUrl}" target="_blank" class="btn btn-success fw-bold py-2 px-3 shadow-sm">
            <i class="fab fa-whatsapp me-1 fs-5 align-middle"></i> Send Payment Screenshot &amp; Details (${esc(data.support_whatsapp || RTX_WA_DISPLAY)})
        </a>
    `;
    if (data.whatsapp_link) {
        btnsHtml += `
            <a href="${esc(data.whatsapp_link)}" target="_blank" class="btn btn-outline-success fw-semibold py-2 px-3 bg-white">
                <i class="fas fa-users me-1"></i> Join Topic WhatsApp Group
            </a>
        `;
    }
    waWrap.innerHTML = btnsHtml;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

// Back / Exit confirmation guard while registration is in progress
state.submitted = false;
state.allowExit = false;
let pendingExitUrl = '';

function isRegDirty() {
    if (state.step > 1 || state.topicId !== null || state.screenshotBase64 !== '') return true;
    const checkIds = ['student_name', 'college_name', 'whatsapp_number', 'email', 'semester', 'branch', 'transaction_id'];
    return checkIds.some(id => {
        const el = document.getElementById(id);
        return el && el.value.trim() !== '';
    });
}

function openExitConfirm(url) {
    pendingExitUrl = url || '';
    const prevBtn = document.getElementById('rtxPrevStepBtn');
    if (prevBtn) {
        if (state.step > 1) {
            prevBtn.textContent = 'Go Back to Step ' + (state.step - 1);
            prevBtn.classList.remove('d-none');
        } else {
            prevBtn.classList.add('d-none');
        }
    }
    const m = document.getElementById('rtxExitModal');
    if (m) m.classList.add('active');
}

function stayInRegistration() {
    pendingExitUrl = '';
    const m = document.getElementById('rtxExitModal');
    if (m) m.classList.remove('active');
}

function goBackOneStepFromModal() {
    stayInRegistration();
    if (state.step > 1) {
        goToStep(state.step - 1);
    }
}

function confirmExitRegistration() {
    state.allowExit = true;
    const m = document.getElementById('rtxExitModal');
    if (m) m.classList.remove('active');
    if (pendingExitUrl) {
        window.location.href = pendingExitUrl;
    } else if (window.history.length > 2) {
        window.history.go(-2);
    } else {
        window.location.href = 'upcoming_events.php';
    }
}

if (window.history && window.history.pushState) {
    window.history.pushState({ rtxRegGuard: true }, '', window.location.href);
    window.addEventListener('popstate', function () {
        if (state.submitted || state.allowExit) return;
        window.history.pushState({ rtxRegGuard: true }, '', window.location.href);
        openExitConfirm('');
    });
}

document.addEventListener('click', function (e) {
    if (state.submitted || state.allowExit) return;
    const a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
    if (!a) return;
    const href = a.getAttribute('href') || '';
    if (!href || href.startsWith('#') || a.target === '_blank' || href.startsWith('javascript:')) return;
    e.preventDefault();
    openExitConfirm(a.href);
});

window.addEventListener('beforeunload', function (e) {
    if (state.submitted || state.allowExit || !isRegDirty()) return;
    e.preventDefault();
    e.returnValue = '';
});

// Initialize
selectMode(state.mode);
const preName = <?php echo json_encode($preselectTopic); ?>;
if (preName) {
    const match = RTX_TOPICS.find(t => t.topic_name.toLowerCase() === preName.toLowerCase());
    if (match) selectTopic(match.id);
}
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" defer></script>
</body>
</html>
