<?php
date_default_timezone_set('Asia/Kolkata');
require_once __DIR__ . '/includes/data_cache.php';
require_once __DIR__ . '/includes/kerala_districts.php';
require_once __DIR__ . '/includes/reg_topic_cards.php';
require_once __DIR__ . '/includes/seo_head.php';

$rawDistrict = trim((string)($_GET['district'] ?? ''));
$allDistricts = rtxGetKeralaDistricts();
$selectedDistrict = $rawDistrict !== '' ? rtxResolveKeralaDistrict($rawDistrict) : null;

if ($rawDistrict !== '' && $selectedDistrict === null) {
    http_response_code(404);
}

$activeNav = 'all_internship.php';

if ($selectedDistrict !== null) {
    $dName = $selectedDistrict['name'];
    $dAlt = $selectedDistrict['alt'];
    $dSlug = $selectedDistrict['slug'];
    $altSuffix = ($dAlt !== '' && strcasecmp($dAlt, $dName) !== 0) ? " ({$dAlt})" : '';

    $pageTitle = "KTU Internship in {$dName}{$altSuffix} | Online & Offline | Retechnox Technologies LLP";
    $pageDesc = "Looking for a KTU internship in {$dName}{$altSuffix}? Join Retechnox Technologies LLP (ISO Certified & Govt. MSME Registered) for online evening & Ernakulam offline internships, May–June summer batches, KTU activity point workshops & verified certificates.";
    $pageKeywords = "internship in {$dName}, KTU internship {$dName}, {$dName} internship, {$dAlt} internship, KTU activity points {$dName}, online internship {$dName}, offline internship Kerala, May June internships {$dName}, ISO certified internship Kerala, MSME registered, Retechnox";
    $canonical = "https://retechnox.in/internship-in-{$dSlug}";
    $heroPill = "{$dName}{$altSuffix} • {$selectedDistrict['badge']}";
    $heroTitleHtml = "KTU Internships &amp; Courses in <span>{$dName}{$altSuffix}</span>";
    $heroDesc = $selectedDistrict['summary'];
    $breadcrumbs = [
        ['name' => 'Home', 'url' => 'https://retechnox.in/'],
        ['name' => 'Kerala Internships', 'url' => 'https://retechnox.in/kerala-internships'],
        ['name' => $dName, 'url' => $canonical],
    ];
    $localFaqs = [
        [
            'q' => "Which is the best ISO certified & MSME registered company for KTU internships in {$dName}?",
            'a' => "Retechnox Technologies LLP is an ISO Certified, IAF Accredited & Govt. MSME Registered company serving students across {$dName}{$altSuffix} and all 14 Kerala districts with live online evening batches (after 7 PM) and Ernakulam offline campus batches."
        ],
        [
            'q' => "Can {$dName} engineering students earn KTU Activity Points from Retechnox?",
            'a' => "Yes. Students in {$dName} can choose 1-week to 1-month internships, 1–5 day workshops, or 3-certificate combo packs (Internship + Workshop + Quiz) with verified ISO & MSME certificates eligible for KTU activity points."
        ],
        [
            'q' => "How do students from {$dName} attend Retechnox internships and May–June summer batches?",
            'a' => $selectedDistrict['modeNote'] . ". Registration takes 2 minutes online with instant WhatsApp topic group access."
        ],
    ];
} else {
    $pageTitle = 'KTU Internships Across Ernakulam, Kozhikode & All 14 Kerala Districts | Retechnox Technologies LLP';
    $pageDesc = 'Explore ISO Certified & MSME Registered KTU internships, workshops, and courses across Ernakulam (Kochi), Kozhikode (Calicut), Thiruvananthapuram, Thrissur, Kottayam, Kollam, Palakkad, Malappuram, Kannur & all 14 districts of Kerala.';
    $pageKeywords = 'internship in Ernakulam, internship in Kozhikode, Kerala KTU internship, Kochi internship, Calicut internship, Thrissur internship, Trivandrum internship, Kottayam internship, Malappuram internship, Kannur internship, KTU activity points, Retechnox Technologies LLP';
    $canonical = 'https://retechnox.in/kerala-internships';
    $heroPill = 'Ernakulam • Kozhikode • All 14 Kerala Districts';
    $heroTitleHtml = 'KTU Internships Across <span>All 14 Kerala Districts</span>';
    $heroDesc = 'From flagship offline & online hubs in Ernakulam (Kochi) and Kozhikode (Calicut) to live evening Google Meet and campus drives across every district in Kerala — earn verified ISO & MSME certificates and KTU Activity Points.';
    $breadcrumbs = [
        ['name' => 'Home', 'url' => 'https://retechnox.in/'],
        ['name' => 'Kerala All-District Internships', 'url' => $canonical],
    ];
    $localFaqs = rtxDefaultFaqs();
}

$extraGraph = [];
if ($selectedDistrict !== null) {
    $extraGraph[] = [
        '@type' => 'Service',
        'name' => 'KTU Internships, Workshops & Courses in ' . $selectedDistrict['name'],
        'provider' => ['@id' => 'https://retechnox.in/#organization'],
        'serviceType' => 'Engineering Internship & Technical Training',
        'areaServed' => [
            '@type' => 'AdministrativeArea',
            'name' => $selectedDistrict['name'] . ', Kerala, India',
        ],
        'url' => $canonical,
    ];
} else {
    $districtItems = [];
    $pos = 1;
    foreach ($allDistricts as $slug => $dInfo) {
        $districtItems[] = [
            '@type' => 'ListItem',
            'position' => $pos++,
            'name' => 'KTU Internship in ' . $dInfo['name'],
            'url' => 'https://retechnox.in/internship-in-' . $slug,
        ];
    }
    $extraGraph[] = [
        '@type' => 'ItemList',
        'name' => 'Retechnox KTU Internships by Kerala District',
        'itemListElement' => $districtItems,
    ];
}

$regTopicCards = [];
try {
    $regTopicCards = rtxBuildRegTopicCards($pdo ?? null);
} catch (Throwable $e) {
    $regTopicCards = [];
}
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
<?php include __DIR__ . '/includes/google_tag.php'; ?>
    <meta charset="UTF-8">
<?php
    rtxRenderSeoHead([
        'title' => $pageTitle,
        'description' => $pageDesc,
        'keywords' => $pageKeywords,
        'canonical' => $canonical,
        'ogImage' => 'https://retechnox.in/img/hero_clear_internships.jpg',
        'includeFaqs' => true,
        'faqs' => $localFaqs,
        'breadcrumbs' => $breadcrumbs,
        'extraGraph' => $extraGraph,
    ]);
?>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" id="rtxColorScheme" content="<?php echo stripos($_SERVER['HTTP_USER_AGENT'] ?? '', 'SamsungBrowser') !== false ? 'light dark' : 'only light'; ?>">
    <meta name="supported-color-schemes" content="<?php echo stripos($_SERVER['HTTP_USER_AGENT'] ?? '', 'SamsungBrowser') !== false ? 'light dark' : 'only light'; ?>">
    <meta name="darkreader-lock">
    <meta name="theme-color" content="#ffffff">
    <script>if(/SamsungBrowser/i.test(navigator.userAgent)){document.documentElement.classList.add('rtx-samsung-browser');}</script>
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" media="print" onload="this.media='all'">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <style>
        :root {
            --rtx-black: #050a14;
            --rtx-dark-blue: #0c1d33;
            --rtx-navy: #132f51;
            --rtx-light-blue: #38bdf8;
            --rtx-sky: #0ea5e9;
            --rtx-white: #ffffff;
        }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(180deg, #ffffff 0%, #f0f9ff 100%);
            color: var(--rtx-dark-blue);
            margin: 0;
        }
        <?php include __DIR__ . '/includes/site_chrome_css.php'; ?>
        .loc-hero {
            padding: 36px 0 26px;
        }
        .loc-hero-box {
            background: linear-gradient(135deg, #071426 0%, #0c1d33 58%, #132f51 100%);
            border: 1px solid rgba(56, 189, 248, 0.32);
            border-radius: 22px;
            padding: 34px 28px;
            color: #ffffff;
            text-align: center;
            box-shadow: 0 20px 44px rgba(5, 10, 20, 0.14);
        }
        .loc-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(56, 189, 248, 0.15);
            border: 1px solid rgba(56, 189, 248, 0.42);
            color: #7dd3fc;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 700;
            margin-bottom: 12px;
        }
        .loc-hero-box h1 {
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 12px;
        }
        .loc-hero-box h1 span { color: #38bdf8; }
        .loc-hero-box p {
            max-width: 780px;
            margin: 0 auto 18px;
            color: #cbd5e1;
            font-size: 0.94rem;
            line-height: 1.65;
        }
        .loc-district-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 12px;
            margin: 28px 0 36px;
        }
        .loc-district-card {
            background: #ffffff;
            border: 1px solid rgba(14, 165, 233, 0.24);
            border-radius: 14px;
            padding: 15px 16px;
            text-decoration: none;
            color: #0c1d33;
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }
        .loc-district-card:hover, .loc-district-card.is-active {
            transform: translateY(-2px);
            border-color: #0ea5e9;
            box-shadow: 0 10px 24px rgba(14, 165, 233, 0.14);
        }
        .loc-district-card.is-active {
            background: #0c1d33;
            color: #ffffff;
        }
        .loc-district-card strong {
            font-size: 0.96rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .loc-district-card span {
            font-size: 0.75rem;
            color: #64748b;
        }
        .loc-district-card.is-active span { color: #7dd3fc; }
        .loc-highlight-bar {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
        }
        .loc-highlight-chip {
            background: rgba(255, 255, 255, 0.09);
            border: 1px solid rgba(56, 189, 248, 0.3);
            color: #e0f2fe;
            padding: 6px 13px;
            border-radius: 999px;
            font-size: 0.78rem;
            font-weight: 600;
        }
        .event-card {
            background: linear-gradient(160deg, #071426 0%, #0c1d33 65%, #132f51 100%);
            border: 1px solid rgba(56, 189, 248, 0.26);
            border-radius: 18px;
            overflow: hidden;
            color: #ffffff;
            height: 100%;
            display: flex;
            flex-direction: column;
        }
        .event-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 12px 14px;
            background: rgba(5, 10, 20, 0.55);
            border-bottom: 1px solid rgba(56, 189, 248, 0.18);
        }
        .event-badge-cat {
            background: rgba(56, 189, 248, 0.16);
            color: #7dd3fc;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
        }
        .event-badge-seats.seats-closed {
            background: rgba(148, 163, 184, 0.2);
            color: #cbd5e1;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.72rem;
            font-weight: 700;
        }
        .event-body { padding: 16px; display: flex; flex-direction: column; flex: 1; }
        .event-title { font-size: 1.05rem; font-weight: 700; color: #ffffff; margin-bottom: 10px; }
        .countdown-box { background: #050a14; border: 1px solid rgba(56, 189, 248, 0.3); border-radius: 10px; padding: 9px 8px; margin-bottom: 10px; }
        .countdown-label { font-size: 0.68rem; text-transform: uppercase; letter-spacing: 0.9px; color: #38bdf8; text-align: center; margin-bottom: 6px; font-weight: 600; }
        .countdown-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 6px; text-align: center; }
        .time-unit { background: #132f51; border: 1px solid rgba(56, 189, 248, 0.2); border-radius: 7px; padding: 5px 3px; }
        .time-unit .num { display: block; font-size: 1rem; font-weight: 700; color: #ffffff; }
        .time-unit .lbl { display: block; font-size: 0.6rem; color: #93c5fd; text-transform: uppercase; }
        .payment-mini-grid { display: grid; gap: 7px; margin-bottom: 12px; }
        .payment-mini-box { background: rgba(5, 10, 20, 0.72); border: 1px solid rgba(56, 189, 248, 0.32); border-radius: 10px; padding: 8px 12px; display: flex; justify-content: space-between; align-items: center; gap: 8px; }
        .payment-mini-label { font-size: 0.76rem; color: #e2e8f0; }
        .payment-mini-price { font-size: 0.92rem; font-weight: 800; color: #38bdf8; }
        .event-actions { margin-top: auto; display: flex; flex-wrap: wrap; gap: 7px; }
        .btn-details, .btn-register, .btn-share { border-radius: 10px; padding: 8px 12px; font-size: 0.82rem; font-weight: 700; text-decoration: none; border: none; cursor: pointer; text-align: center; flex: 1; }
        .btn-details { background: #ffffff; color: #0c1d33; }
        .btn-register { background: linear-gradient(135deg, #38bdf8, #0ea5e9); color: #050a14; }
        .btn-register.disabled { background: #334155; color: #94a3b8; pointer-events: none; }
        .btn-share { background: #050a14; color: #38bdf8; border: 1px solid rgba(56, 189, 248, 0.35); flex: 0 0 auto; }
        <?php echo rtxRegTopicCardStyles(); ?>
    </style>
</head>
<body>
<?php include __DIR__ . '/includes/site_header.php'; ?>

<section class="loc-hero">
    <div class="container">
        <div class="loc-hero-box">
            <span class="loc-pill"><i class="fas fa-map-marker-alt"></i> <?php echo htmlspecialchars($heroPill); ?></span>
            <h1><?php echo $heroTitleHtml; ?></h1>
            <p><?php echo htmlspecialchars($heroDesc); ?></p>
            <?php if ($selectedDistrict !== null): ?>
                <div class="loc-highlight-bar">
                    <?php foreach ($selectedDistrict['highlights'] as $hl): ?>
                        <span class="loc-highlight-chip"><i class="fas fa-check-circle text-info me-1"></i><?php echo htmlspecialchars($hl); ?></span>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <div class="d-flex flex-wrap justify-content-center gap-2">
                <a href="internship_register.php?mode=online" class="btn btn-info fw-bold px-4 py-2" style="border-radius:10px;color:#050a14;">
                    <i class="fas fa-laptop-code me-1"></i> Register Online Batch
                </a>
                <a href="internship_register.php?mode=offline" class="btn btn-outline-light fw-bold px-4 py-2" style="border-radius:10px;">
                    <i class="fas fa-building me-1"></i> Register Offline (Ernakulam)
                </a>
                <a href="upcoming_events.php" class="btn btn-outline-info fw-bold px-4 py-2" style="border-radius:10px;">
                    <i class="far fa-calendar-alt me-1"></i> View Upcoming Dates
                </a>
            </div>
        </div>
    </div>
</section>

<main class="pb-5">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
            <h2 class="h4 fw-bold mb-0">Select Your Kerala District</h2>
            <span class="small text-secondary fw-semibold">Ernakulam &bull; Kozhikode &bull; All 14 Districts Supported</span>
        </div>
        <div class="loc-district-grid">
            <?php foreach ($allDistricts as $slug => $dInfo):
                $isActive = ($selectedDistrict !== null && $selectedDistrict['slug'] === $slug);
                $labelAlt = ($dInfo['alt'] !== '' && $dInfo['alt'] !== $dInfo['name']) ? ' (' . $dInfo['alt'] . ')' : '';
            ?>
                <a href="internship-in-<?php echo htmlspecialchars($slug); ?>" class="loc-district-card<?php echo $isActive ? ' is-active' : ''; ?>">
                    <strong>
                        <span><?php echo htmlspecialchars($dInfo['name'] . $labelAlt); ?></span>
                        <i class="fas fa-arrow-right small text-info"></i>
                    </strong>
                    <span><?php echo htmlspecialchars($dInfo['badge']); ?></span>
                </a>
            <?php endforeach; ?>
        </div>

        <?php if (!empty($regTopicCards)): ?>
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <h2 class="h4 fw-bold mb-0">Live Open Internships &amp; Batch Timers</h2>
                <a href="all_internship.php" class="btn btn-sm btn-outline-primary fw-semibold">View All Programs &rarr;</a>
            </div>
            <div class="row g-4 mb-5">
                <?php rtxRenderRegTopicCards('program', $pdo ?? null, $regTopicCards); ?>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm rounded-4 p-4">
            <h3 class="h5 fw-bold mb-3">Frequently Asked Questions<?php echo $selectedDistrict ? ' — ' . htmlspecialchars($selectedDistrict['name']) : ''; ?></h3>
            <div class="row g-3">
                <?php foreach ($localFaqs as $fq): ?>
                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded-3 h-100">
                            <h4 class="h6 fw-bold text-dark mb-2"><?php echo htmlspecialchars($fq['q']); ?></h4>
                            <p class="small text-secondary mb-0"><?php echo htmlspecialchars($fq['a']); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</main>

<?php include __DIR__ . '/includes/site_footer.php'; ?>
<?php include __DIR__ . '/includes/nav_loader.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" defer></script>
<script>
    function openDetailsModal(btn) {
        try {
            const data = JSON.parse(btn.getAttribute('data-program') || '{}');
            if (data.regHref) {
                window.location.href = data.regHref;
            }
        } catch (e) {}
    }
    function shareProgram(anchor, title, status) {
        const url = window.location.href;
        if (navigator.share) {
            navigator.share({ title: title + ' | Retechnox', url: url }).catch(() => {});
        } else {
            window.open('https://wa.me/?text=' + encodeURIComponent(title + ' (' + status + ') — Retechnox Technologies LLP: ' + url), '_blank');
        }
    }
    const countdownEntries = Array.from(document.querySelectorAll('.countdown-box')).map(box => ({
        box,
        startMs: Date.parse(box.getAttribute('data-countdown-start') || box.getAttribute('data-countdown') || ''),
        endMs: Date.parse(box.getAttribute('data-countdown-end') || ''),
        baseLabel: box.getAttribute('data-countdown-label') || 'Starts In',
        labelEl: box.querySelector('.cd-label-text'),
        dEl: box.querySelector('.cd-days'),
        hEl: box.querySelector('.cd-hours'),
        mEl: box.querySelector('.cd-mins'),
        sEl: box.querySelector('.cd-secs')
    }));
    function tickDistrictTimers() {
        const now = Date.now();
        const pad = n => String(n).padStart(2, '0');
        countdownEntries.forEach(e => {
            if (isNaN(e.endMs)) return;
            let diff = 0;
            if (!isNaN(e.startMs) && now < e.startMs) {
                diff = e.startMs - now;
                if (e.labelEl) e.labelEl.textContent = e.baseLabel;
            } else if (now <= e.endMs) {
                diff = e.endMs - now;
                e.box.classList.add('is-ongoing');
                if (e.labelEl) e.labelEl.textContent = 'Live Now • Ends In';
            } else {
                e.box.classList.add('is-ended');
                if (e.labelEl) e.labelEl.textContent = 'Batch Completed';
                return;
            }
            if (e.dEl) e.dEl.textContent = pad(Math.floor(diff / 86400000));
            if (e.hEl) e.hEl.textContent = pad(Math.floor((diff / 3600000) % 24));
            if (e.mEl) e.mEl.textContent = pad(Math.floor((diff / 60000) % 60));
            if (e.sEl) e.sEl.textContent = pad(Math.floor((diff / 1000) % 60));
        });
    }
    if (countdownEntries.length > 0) {
        tickDistrictTimers();
        setInterval(tickDistrictTimers, 1000);
    }
</script>
</body>
</html>
