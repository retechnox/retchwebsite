<?php
date_default_timezone_set('Asia/Kolkata');
require_once __DIR__ . '/includes/seo_head.php';
require_once __DIR__ . '/includes/summer_prereg_system.php';
require_once __DIR__ . '/includes/reg_topic_cards.php';

$activeNav = 'summer_internship_2027.php';
$megaTopics = rtxSummerPreRegGetTopics();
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
    <link href="assets/bootstrap.min.css?v=530a1" rel="stylesheet">
<?php
    rtxRenderSeoHead([
        'title' => "South India's Mega Summer Internship Series 2027 | Retechnox Technologies LLP",
        'description' => "Pre-register for South India's Mega Summer Internship Series 2027 (April, May, June & July 2027) at ISO Certified & MSME Registered Retechnox Technologies LLP. 1 Week to 3 Month programs across Fully Online, Kochi, Kozhikode & Thiruvananthapuram. Also apply for Campus Ambassador & Business Executive Development Team.",
        'keywords' => "South India Mega Internship Series 2027, Summer Internship 2027 Kerala, April May June July Internship 2027, KTU Summer Internship, Kochi Kozhikode Thiruvananthapuram Internship, Campus Ambassador Retechnox, Business Executive Development Team",
        'canonical' => 'https://retechnox.in/summer-internship-2027',
        'ogImage' => 'https://retechnox.in/img/hero_clear_internships.jpg?v=2',
        'breadcrumbs' => [
            ['name' => 'Home', 'url' => 'https://retechnox.in/'],
            ['name' => 'Internships', 'url' => 'https://retechnox.in/all_internship.php'],
            ['name' => 'Mega Summer Internship 2027', 'url' => 'https://retechnox.in/summer-internship-2027'],
        ],
    ]);
?>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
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
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f9ff;
            color: var(--rtx-dark-blue);
            margin: 0;
            overflow-x: hidden;
        }
<?php include __DIR__ . '/includes/site_chrome_css.php'; ?>

        .mega-hero {
            background:
                radial-gradient(circle at 12% 18%, rgba(56, 189, 248, 0.28) 0%, transparent 44%),
                radial-gradient(circle at 88% 82%, rgba(14, 165, 233, 0.22) 0%, transparent 42%),
                linear-gradient(135deg, #050a14 0%, #0c1d33 55%, #132f51 100%);
            color: #ffffff;
            padding: 54px 0 48px;
            border-bottom: 3px solid var(--rtx-sky);
        }
        .mega-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(56, 189, 248, 0.16);
            color: #7dd3fc;
            border: 1px solid rgba(56, 189, 248, 0.45);
            border-radius: 999px;
            padding: 6px 16px;
            font-size: 0.76rem;
            font-weight: 700;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            margin-bottom: 14px;
        }
        .mega-hero h1 {
            font-size: clamp(1.85rem, 4vw, 3rem);
            font-weight: 800;
            line-height: 1.18;
            margin-bottom: 14px;
        }
        .mega-hero h1 span {
            color: var(--rtx-light-blue);
        }
        .mega-hero-sub {
            color: #cbd5e1;
            font-size: 0.98rem;
            max-width: 780px;
            line-height: 1.65;
            margin-bottom: 22px;
        }
        .mega-stat-strip {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-top: 26px;
        }
        .mega-stat-card {
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(56, 189, 248, 0.32);
            border-radius: 14px;
            padding: 14px 16px;
        }
        .mega-stat-card strong {
            display: block;
            font-size: 1.05rem;
            color: #ffffff;
        }
        .mega-stat-card span {
            font-size: 0.76rem;
            color: #bae6fd;
        }

        .mega-section {
            padding: 46px 0;
        }
        .sec-kicker {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: var(--rtx-ice);
            color: #0369a1;
            border: 1px solid rgba(14, 165, 233, 0.32);
            border-radius: 999px;
            padding: 4px 13px;
            font-size: 0.73rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }
        .sec-heading {
            font-size: clamp(1.45rem, 2.8vw, 2.05rem);
            font-weight: 800;
            color: var(--rtx-black);
            margin-bottom: 8px;
        }
        .detail-card {
            background: #ffffff;
            border: 1px solid #dbe7f3;
            border-top: 4px solid var(--rtx-sky);
            border-radius: 16px;
            padding: 20px;
            height: 100%;
            box-shadow: 0 10px 26px rgba(12, 29, 51, 0.05);
        }
        .detail-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, #0c1d33 0%, #0ea5e9 100%);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            margin-bottom: 12px;
        }
        .topic-browse-card {
            background: #ffffff;
            border: 1.5px solid #dbe7f3;
            border-radius: 14px;
            padding: 13px 14px;
            display: flex;
            align-items: center;
            gap: 11px;
            cursor: pointer;
            transition: all 0.18s ease;
            box-shadow: 0 4px 12px rgba(12, 29, 51, 0.04);
        }
        .topic-browse-card:hover {
            border-color: var(--rtx-sky);
            transform: translateY(-2px);
            background: #f0f9ff;
        }
        .topic-browse-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: #e0f2fe;
            color: #0369a1;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: 1rem;
        }

        .team-promo-box {
            background: linear-gradient(135deg, #0c1d33 0%, #132f51 100%);
            color: #ffffff;
            border: 1.5px solid rgba(56, 189, 248, 0.45);
            border-radius: 18px;
            padding: 24px;
            height: 100%;
            box-shadow: 0 14px 32px rgba(5, 10, 20, 0.16);
        }
        .team-promo-box h4 {
            font-weight: 800;
            color: #ffffff;
        }
        .team-promo-box p, .team-promo-box li {
            color: #cbd5e1;
            font-size: 0.87rem;
        }

        /* Direct Form Card */
        .mega-form-shell {
            background:
                radial-gradient(circle at 6% 8%, rgba(56, 189, 248, 0.14) 0%, transparent 42%),
                radial-gradient(circle at 94% 92%, rgba(14, 165, 233, 0.12) 0%, transparent 44%),
                #ffffff;
            border: 1.5px solid rgba(56, 189, 248, 0.5);
            border-top: 6px solid var(--rtx-sky);
            border-radius: 22px;
            padding: 30px 26px;
            box-shadow: 0 22px 54px rgba(12, 29, 51, 0.1);
        }
        .role-tabs-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 10px;
            margin-bottom: 20px;
        }
        .role-tab-btn {
            border: 1.5px solid #cbd5e1;
            background: #f8fafc;
            color: #0c1d33;
            border-radius: 13px;
            padding: 12px 14px;
            text-align: left;
            cursor: pointer;
            transition: all 0.18s ease;
        }
        .role-tab-btn:hover {
            border-color: #38bdf8;
            background: #f0f9ff;
        }
        .role-tab-btn.is-active {
            border-color: #0284c7;
            background: linear-gradient(135deg, #0c1d33 0%, #0284c7 100%);
            color: #ffffff;
            box-shadow: 0 8px 20px rgba(14, 165, 233, 0.24);
        }
        .role-tab-btn .role-sub {
            font-size: 0.74rem;
            opacity: 0.85;
            display: block;
            margin-top: 2px;
        }
        .mf-label {
            display: block;
            font-size: 0.82rem;
            font-weight: 700;
            color: #0c1d33;
            margin-bottom: 6px;
        }
        .mf-input {
            width: 100%;
            border: 1.5px solid #cbd5e1;
            background: #f8fafc;
            color: #050a14;
            border-radius: 11px;
            padding: 10px 13px;
            font-size: 0.9rem;
            outline: none;
            transition: border-color 0.18s ease, box-shadow 0.18s ease, background 0.18s ease;
        }
        .mf-input:focus {
            border-color: #0ea5e9;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.16);
        }
        .mf-topics-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
            padding: 10px;
            border: 1.5px solid #dbe7f3;
            border-radius: 14px;
            background: #f8fafc;
        }
        .mf-topic-chip {
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1.5px solid #dbe7f3;
            background: #ffffff;
            color: #0c1d33;
            border-radius: 10px;
            padding: 8px 10px;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            user-select: none;
            transition: all 0.15s ease;
        }
        .mf-topic-chip input { display: none; }
        .mf-topic-box {
            width: 18px;
            height: 18px;
            border-radius: 5px;
            border: 1.8px solid #94a3b8;
            background: #ffffff;
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.66rem;
            flex-shrink: 0;
        }
        .mf-topic-chip.is-checked {
            border-color: #0284c7;
            background: #e0f2fe;
        }
        .mf-topic-chip.is-checked .mf-topic-box {
            border-color: #0284c7;
            background: #0284c7;
        }
        .mf-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }
        .mf-pill {
            border: 1.5px solid #cbd5e1;
            background: #f8fafc;
            color: #0c1d33;
            border-radius: 10px;
            padding: 8px 15px;
            font-size: 0.83rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.16s ease;
        }
        .mf-pill:hover {
            border-color: #38bdf8;
            background: #f0f9ff;
        }
        .mf-pill.is-active {
            border-color: #0284c7;
            background: linear-gradient(135deg, #0c1d33 0%, #0284c7 100%);
            color: #ffffff;
            box-shadow: 0 5px 14px rgba(14, 165, 233, 0.22);
        }
        .mf-mode-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
        }
        .mf-mode-card {
            border: 1.5px solid #cbd5e1;
            background: #f8fafc;
            color: #0c1d33;
            border-radius: 12px;
            padding: 12px 14px;
            cursor: pointer;
            transition: all 0.16s ease;
        }
        .mf-mode-card.is-active {
            border-color: #0284c7;
            background: #e0f2fe;
            box-shadow: 0 5px 14px rgba(14, 165, 233, 0.18);
        }
        .mf-submit-btn {
            border: none;
            background: linear-gradient(135deg, #0c1d33 0%, #0ea5e9 100%);
            color: #ffffff;
            border-radius: 12px;
            padding: 13px 28px;
            font-size: 0.96rem;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(14, 165, 233, 0.28);
            transition: transform 0.16s ease;
        }
        .mf-submit-btn:hover { transform: translateY(-1px); }
        .mf-submit-btn:disabled { opacity: 0.7; cursor: wait; }

        .about-strip-box {
            background: #ffffff;
            border: 1px solid #dbe7f3;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 12px 32px rgba(12, 29, 51, 0.06);
        }
        .about-metric-tile {
            background: #f0f9ff;
            border: 1px solid #bae6fd;
            border-radius: 14px;
            padding: 16px;
            text-align: center;
        }
        .about-metric-tile strong {
            display: block;
            font-size: 1.45rem;
            font-weight: 800;
            color: #0c1d33;
        }
        .about-metric-tile span {
            font-size: 0.77rem;
            color: #0369a1;
            font-weight: 600;
        }

        @media (max-width: 991px) {
            .mega-stat-strip { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .role-tabs-grid { grid-template-columns: 1fr; }
            .mf-topics-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 576px) {
            .mega-hero { padding: 24px 0 22px; }
            .mega-pill { font-size: 0.66rem; padding: 4px 10px; margin-bottom: 8px; }
            .mega-hero h1 { font-size: 1.36rem; margin-bottom: 8px; }
            .mega-hero-sub { font-size: 0.82rem; line-height: 1.5; margin-bottom: 14px; }
            .mega-hero .btn { font-size: 0.78rem; padding: 7px 12px !important; }
            .mega-stat-strip { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; margin-top: 16px; }
            .mega-stat-card { padding: 10px 11px; border-radius: 11px; }
            .mega-stat-card strong { font-size: 0.86rem; }
            .mega-stat-card span { font-size: 0.68rem; line-height: 1.25; display: block; }
            .mega-section { padding: 24px 0; }
            .sec-heading { font-size: 1.22rem; }
            .detail-card { padding: 14px; }
            .team-promo-box { padding: 16px; }
            .mega-form-shell { padding: 16px 13px; }
            .mf-topics-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 6px; padding: 7px; }
            .mf-topic-chip { font-size: 0.72rem; padding: 6px 7px; gap: 6px; }
            .mf-mode-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 8px; }
            .about-strip-box { padding: 18px 15px; }
        }
    </style>
</head>
<body>
<?php include __DIR__ . '/includes/site_header.php'; ?>

<header class="mega-hero">
    <div class="container">
        <div class="mega-pill">
            <i class="fas fa-sun"></i> 2027 South India's Mega Internship Series
        </div>
        <h1>Summer Internship <span>2027</span> &mdash; April, May, June &amp; July</h1>
        <p class="mega-hero-sub">
            Join South India's largest student-focused industrial training drive across <strong>April, May, June &amp; July 2027</strong>.
            Choose flexible <strong>1 Week to 3 Month</strong> programs across <strong>18+ Industry Topics</strong> in
            <strong>Fully Online</strong> or <strong>Offline (Kochi, Kozhikode &amp; Thiruvananthapuram)</strong> modes,
            or apply to join our <strong>Campus Ambassador</strong> &amp; <strong>Business Executive Development Team</strong>.
        </p>
        <div class="d-flex flex-wrap gap-2">
            <a href="#summerPreRegFormSection" class="btn btn-info fw-bold text-dark px-4 py-2" style="border-radius:11px;">
                <i class="fas fa-edit me-1"></i> Pre-Register Now
            </a>
            <a href="#teamJoinSection" class="btn btn-outline-light fw-semibold px-4 py-2" style="border-radius:11px;">
                <i class="fas fa-user-tie me-1"></i> Campus Ambassador / BDE Team
            </a>
            <a href="#topicsSection" class="btn btn-outline-info fw-semibold px-3 py-2" style="border-radius:11px;">
                <i class="fas fa-th-list me-1"></i> 18+ Available Topics
            </a>
            <a href="brochure" target="_blank" class="btn btn-outline-light fw-semibold px-3 py-2" style="border-radius:11px;">
                <i class="fas fa-file-pdf me-1 text-info"></i> Official Brochure
            </a>
        </div>

        <div class="mega-stat-strip">
            <div class="mega-stat-card">
                <strong>April &ndash; July 2027</strong>
                <span>Summer Semester &amp; Vacation Batches</span>
            </div>
            <div class="mega-stat-card">
                <strong>1 Week to 3 Months</strong>
                <span>1W, 2W, 1M, 2M &amp; 3M Programs</span>
            </div>
            <div class="mega-stat-card">
                <strong>Online &amp; 3 Kerala Hubs</strong>
                <span>Fully Online • Kochi • Kozhikode • TVM</span>
            </div>
            <div class="mega-stat-card">
                <strong>ISO &amp; MSME Certified</strong>
                <span>KTU Activity Points &amp; Project Certs</span>
            </div>
        </div>
    </div>
</header>

<main>
    <!-- 1. Summer Internship 2027 Details -->
    <section class="mega-section">
        <div class="container">
            <div class="sec-kicker"><i class="fas fa-layer-group"></i> Program Structure</div>
            <h2 class="sec-heading">Everything About Summer Internship 2027</h2>
            <p class="text-secondary mb-4">Designed for B.Tech, BCA, MCA, Diploma &amp; Degree students across South India looking for practical industrial exposure, live projects &amp; verified certifications.</p>

            <div class="row g-3">
                <div class="col-md-6 col-lg-3">
                    <div class="detail-card">
                        <div class="detail-icon"><i class="far fa-calendar-alt"></i></div>
                        <h5 class="fw-bold">April, May, June &amp; July 2027</h5>
                        <p class="small text-secondary mb-0">Multiple starting cohorts across <strong>April, May, June, and July 2027</strong> so students from any university or KTU semester schedule can join without exam clashes.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="detail-card">
                        <div class="detail-icon"><i class="fas fa-hourglass-half"></i></div>
                        <h5 class="fw-bold">1 Week to 3 Month Tracks</h5>
                        <p class="small text-secondary mb-0">Flexible durations: <strong>1 Week</strong> crash bootcamps, <strong>2 Weeks</strong> hands-on tracks, <strong>1 Month</strong> core internships, and <strong>2 &ndash; 3 Month</strong> capstone mastery programs.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="detail-card">
                        <div class="detail-icon"><i class="fas fa-map-marked-alt"></i></div>
                        <h5 class="fw-bold">All Modes &amp; Locations</h5>
                        <p class="small text-secondary mb-0">Attend <strong>Fully Online</strong> (Live Google Meet + Recordings) or <strong>Offline</strong> at our dedicated centers in <strong>Kochi</strong>, <strong>Kozhikode</strong> &amp; <strong>Thiruvananthapuram</strong>.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="detail-card">
                        <div class="detail-icon"><i class="fas fa-award"></i></div>
                        <h5 class="fw-bold">Certificates &amp; KTU Points</h5>
                        <p class="small text-secondary mb-0">Earn <strong>ISO 9001:2015, IAF &amp; MSME Verified</strong> Internship, Workshop &amp; Quiz certificates suitable for <strong>KTU Activity Points</strong>, resumes &amp; placements.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. Available Topics -->
    <section class="mega-section pt-0" id="topicsSection">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
                <div>
                    <div class="sec-kicker"><i class="fas fa-laptop-code"></i> 18+ Specialized Tracks</div>
                    <h2 class="sec-heading mb-0">Available Summer Internship 2027 Topics</h2>
                </div>
                <span class="small text-secondary">Click any topic below to select it directly in the Pre-Registration form</span>
            </div>

            <div class="row g-2">
                <?php foreach ($megaTopics as $topicName):
                    [$tIcon, $tSub] = getProgramTopicVisual($topicName);
                ?>
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="topic-browse-card" onclick="pickTopicAndScroll(<?php echo htmlspecialchars(json_encode($topicName), ENT_QUOTES); ?>)">
                            <div class="topic-browse-icon"><i class="<?php echo htmlspecialchars($tIcon); ?>"></i></div>
                            <div class="min-w-0">
                                <div class="fw-bold small text-truncate" style="color:#0c1d33;"><?php echo htmlspecialchars($topicName); ?></div>
                                <div class="text-secondary text-truncate" style="font-size:0.74rem;"><?php echo htmlspecialchars($tSub); ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- 3. Campus Ambassador & Business Executive Development Team -->
    <section class="mega-section pt-0" id="teamJoinSection">
        <div class="container">
            <div class="sec-kicker"><i class="fas fa-users-cog"></i> Student Leadership &amp; Career Opportunity</div>
            <h2 class="sec-heading">Join Retechnox Team &mdash; Summer 2027 Openings</h2>
            <p class="text-secondary mb-4">Alongside student internships, we are recruiting motivated students across South India for our 2027 Campus &amp; Growth Teams.</p>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="team-promo-box">
                        <span class="badge bg-info text-dark mb-2">Leadership &amp; Rewards</span>
                        <h4><i class="fas fa-bullhorn text-info me-2"></i>Campus Ambassador (CA Team)</h4>
                        <p>Become the official Retechnox Campus Representative in your engineering or degree college during the 2027 Mega Series.</p>
                        <ul class="ps-3 mb-3">
                            <li>Performance incentives, referral rewards &amp; free workshop passes</li>
                            <li>Official Campus Ambassador Certificate &amp; Letter of Recommendation</li>
                            <li>Direct mentoring in leadership, event coordination &amp; tech communities</li>
                        </ul>
                        <button type="button" class="btn btn-info fw-bold text-dark" onclick="selectRoleAndScroll('Campus Ambassador')">
                            <i class="fas fa-user-plus me-1"></i> Register as Campus Ambassador
                        </button>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="team-promo-box">
                        <span class="badge bg-primary mb-2">Corporate Growth &amp; Stipend</span>
                        <h4><i class="fas fa-briefcase text-info me-2"></i>Business Executive Development Team (BED)</h4>
                        <p>Join our Business Executive Development Team to handle institutional tie-ups, college outreach, partner coordination &amp; batch growth.</p>
                        <ul class="ps-3 mb-3">
                            <li>Incentive / stipend opportunities based on verified milestones</li>
                            <li>Hands-on experience in B2B/campus partnerships &amp; client communication</li>
                            <li>Official Experience Certificate for management &amp; placement portfolios</li>
                        </ul>
                        <button type="button" class="btn btn-primary fw-bold" style="background:#0ea5e9;border-color:#0ea5e9;" onclick="selectRoleAndScroll('Business Executive Development Team')">
                            <i class="fas fa-handshake me-1"></i> Join Business Executive Dev Team
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Direct Pre-Registration Form (Good Design) -->
    <section class="mega-section pt-0" id="summerPreRegFormSection">
        <div class="container">
            <div class="mega-form-shell">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
                    <div>
                        <div class="sec-kicker mb-1"><i class="fas fa-paper-plane"></i> Official 2027 Pre-Registration Form</div>
                        <h2 class="sec-heading mb-1">Register for Summer Internship 2027 / CA &amp; BDE Team</h2>
                        <p class="small text-secondary mb-0">Fill in your details below to reserve priority seats for April, May, June &amp; July 2027 or apply as Campus Ambassador / Business Executive Development Team.</p>
                    </div>
                </div>

                <div id="mfFormView">
                    <div id="mfErrorBox" class="alert alert-danger py-2 px-3 small fw-semibold d-none"></div>

                    <form id="megaPreRegForm" onsubmit="submitMegaPreReg(event)">
                        <label class="mf-label">Choose Registration Type <span class="text-danger">*</span></label>
                        <div class="role-tabs-grid">
                            <button type="button" class="role-tab-btn is-active" data-role="Student Pre-Reg" onclick="setMegaRole('Student Pre-Reg')">
                                <div class="fw-bold small"><i class="fas fa-user-graduate me-1"></i> Summer Internship Student</div>
                                <span class="role-sub">Individual or Friend Group (Apr&ndash;Jul 2027)</span>
                            </button>
                            <button type="button" class="role-tab-btn" data-role="Campus Ambassador" onclick="setMegaRole('Campus Ambassador')">
                                <div class="fw-bold small"><i class="fas fa-bullhorn me-1"></i> Campus Ambassador</div>
                                <span class="role-sub">Represent Retechnox at Your College</span>
                            </button>
                            <button type="button" class="role-tab-btn" data-role="Business Executive Development Team" onclick="setMegaRole('Business Executive Development Team')">
                                <div class="fw-bold small"><i class="fas fa-briefcase me-1"></i> Business Executive Dev Team</div>
                                <span class="role-sub">Partnerships, Outreach &amp; Growth Role</span>
                            </button>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-4">
                                <label class="mf-label" for="mfName">Full Name <span class="text-danger">*</span></label>
                                <input type="text" id="mfName" class="mf-input" placeholder="Enter your full name" required>
                            </div>
                            <div class="col-md-4">
                                <label class="mf-label" for="mfCollege">College Name <span class="text-danger">*</span></label>
                                <input type="text" id="mfCollege" class="mf-input" placeholder="Enter your college name" required>
                            </div>
                            <div class="col-md-4">
                                <label class="mf-label" for="mfContact">Contact / WhatsApp Number <span class="text-danger">*</span></label>
                                <input type="tel" id="mfContact" class="mf-input" placeholder="e.g., XXXXXXXXXX" required>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="mf-label">Preferred Month (2027) <span class="text-danger">*</span></label>
                                <div id="mfMonthWrap" class="mf-pills">
                                    <?php foreach (['April 2027', 'May 2027', 'June 2027', 'July 2027', 'Flexible (Apr–Jul)'] as $mIdx => $mLabel): ?>
                                        <button type="button" class="mf-pill <?php echo $mIdx === 0 ? 'is-active' : ''; ?>" data-month="<?php echo htmlspecialchars($mLabel); ?>" onclick="selectMegaMonth(this)">
                                            <?php echo htmlspecialchars($mLabel); ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                            <div class="col-md-6" id="mfDurationBox">
                                <label class="mf-label">Program Duration (1 Week to 3 Months) <span class="text-danger">*</span></label>
                                <div id="mfDurationWrap" class="mf-pills">
                                    <?php foreach (['1 Week', '2 Weeks', '1 Month', '2 Months', '3 Months'] as $dIdx => $dLabel): ?>
                                        <button type="button" class="mf-pill <?php echo $dIdx === 2 ? 'is-active' : ''; ?>" data-duration="<?php echo htmlspecialchars($dLabel); ?>" onclick="selectMegaDuration(this)">
                                            <?php echo htmlspecialchars($dLabel); ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3" id="mfTopicsSection">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="mf-label mb-0" id="mfTopicsLabel">Select Topic(s) &mdash; Multiple Choice <span class="text-danger">*</span></label>
                                <span id="mfTopicCount" class="badge bg-primary-subtle text-primary border border-primary-subtle">0 selected</span>
                            </div>
                            <div id="mfTopicsWrap" class="mf-topics-grid">
                                <?php foreach ($megaTopics as $topicTitle): ?>
                                    <label class="mf-topic-chip" data-topic="<?php echo htmlspecialchars($topicTitle); ?>" onclick="toggleMegaTopic(this, event)">
                                        <input type="checkbox" name="mf_topics[]" value="<?php echo htmlspecialchars($topicTitle); ?>">
                                        <span class="mf-topic-box"><i class="fas fa-check"></i></span>
                                        <span class="text-truncate" title="<?php echo htmlspecialchars($topicTitle); ?>"><?php echo htmlspecialchars($topicTitle); ?></span>
                                    </label>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="mf-label" id="mfGroupLabel">Number of Friends / Single <span class="text-danger">*</span></label>
                            <div id="mfGroupWrap" class="mf-pills">
                                <?php foreach (['1' => '1 (Single)', '2 to 5' => '2 to 5', '6 to 10' => '6 to 10', '11 to 20' => '11 to 20', '20+' => '20+'] as $gVal => $gLbl): ?>
                                    <button type="button" class="mf-pill" data-group="<?php echo htmlspecialchars($gVal); ?>" onclick="selectMegaGroup(this)">
                                        <?php echo htmlspecialchars($gLbl); ?>
                                    </button>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="mf-label">Mode <span class="text-danger">*</span></label>
                                <div id="mfModeWrap" class="mf-mode-grid">
                                    <div class="mf-mode-card" data-mode="Online" onclick="selectMegaMode('Online')">
                                        <div class="fw-bold small"><i class="fas fa-laptop text-info me-1"></i> Online</div>
                                        <div class="text-secondary" style="font-size:0.75rem;">Fully Online (Live + Recorded)</div>
                                    </div>
                                    <div class="mf-mode-card" data-mode="Offline" onclick="selectMegaMode('Offline')">
                                        <div class="fw-bold small"><i class="fas fa-building text-info me-1"></i> Offline</div>
                                        <div class="text-secondary" style="font-size:0.75rem;">Kochi, Kozhikode or TVM</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 d-none" id="mfLocationWrap">
                                <label class="mf-label" id="mfLocationLabel">Preferred Location / Type <span class="text-danger">*</span></label>
                                <div id="mfOnlineLocBox" class="mf-pills d-none">
                                    <button type="button" class="mf-pill is-active"><i class="fas fa-check-circle me-1"></i> Fully Online</button>
                                </div>
                                <div id="mfOfflineLocBox" class="mf-pills d-none">
                                    <?php foreach (['Kochi', 'Kozhikode', 'Thiruvananthapuram'] as $city): ?>
                                        <button type="button" class="mf-pill" data-loc="<?php echo htmlspecialchars($city); ?>" onclick="selectMegaCity(this)">
                                            <i class="fas fa-map-pin me-1"></i> <?php echo htmlspecialchars($city); ?>
                                        </button>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="mf-label" for="mfNotes">Additional Note / Campus Details (Optional)</label>
                            <textarea id="mfNotes" rows="2" class="mf-input" placeholder="Optional: Mention preferred dates, department, or why you'd like to join as Campus Ambassador / BDE..."></textarea>
                        </div>

                        <div class="d-flex flex-wrap justify-content-end gap-2">
                            <button type="submit" id="mfSubmitBtn" class="mf-submit-btn">
                                <i class="fas fa-paper-plane me-1"></i> Submit 2027 Pre-Registration
                            </button>
                        </div>
                    </form>
                </div>

                <div id="mfSuccessView" class="d-none text-center py-4">
                    <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center" style="width:66px;height:66px;border-radius:50%;background:#dcfce7;color:#15803d;font-size:1.9rem;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h3 class="fw-bold mb-1" style="color:#050a14;">2027 Pre-Registration Submitted!</h3>
                    <p class="small text-secondary mb-3">Thank you! Your details have been recorded for South India's Mega Internship Series 2027.</p>
                    <div class="p-3 rounded-3 text-start mx-auto mb-3" style="max-width:580px;background:#f8fafc;border:1px solid #dbe7f3;font-size:0.86rem;" id="mfSuccessDetails"></div>
                    <button type="button" class="mf-submit-btn" onclick="resetMegaForm()">Submit Another Response</button>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. Important About Us Section (After Details & Form) -->
    <section class="mega-section pt-0 pb-5" id="aboutRetechnox">
        <div class="container">
            <div class="about-strip-box">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-7">
                        <div class="sec-kicker"><i class="fas fa-building"></i> About Retechnox Technologies LLP</div>
                        <h2 class="sec-heading">Trusted by 22,000+ Engineering &amp; Tech Students</h2>
                        <p class="text-secondary mb-3">
                            <strong>Retechnox Technologies LLP</strong> is an <strong>ISO 9001:2015 Certified, IAF Accredited &amp; Govt. of India MSME Registered</strong> technical education and skill-development company headquartered in Ernakulam, Kerala, serving colleges across South India.
                        </p>
                        <p class="text-secondary small mb-3">
                            From 1-day intensive workshops and KTU live tuitions to 1-week&ndash;3-month project internships across Kochi, Kozhikode, Thiruvananthapuram, and online Google Meet classrooms, every cohort focuses on real industry builds, mentor guidance, and verified certification.
                        </p>
                        <div class="d-flex flex-wrap gap-2">
                            <a href="about.php" class="btn btn-outline-primary fw-semibold" style="border-radius:10px;">
                                <i class="fas fa-info-circle me-1"></i> Full About Us &amp; Reviews
                            </a>
                            <a href="all_internship.php" class="btn btn-outline-dark fw-semibold" style="border-radius:10px;">
                                <i class="fas fa-laptop-code me-1"></i> Current Live Internships
                            </a>
                            <a href="brochure" target="_blank" class="btn btn-outline-danger fw-semibold" style="border-radius:10px;">
                                <i class="fas fa-file-pdf me-1"></i> Download / View Brochure
                            </a>
                            <button type="button" class="btn btn-outline-info text-dark fw-semibold" style="border-radius:10px;" onclick="navigator.clipboard&&navigator.clipboard.writeText('https://retechnox.in/brochure').then(()=>{this.innerHTML='<i class=\'fas fa-check text-success me-1\'></i> Link Copied';setTimeout(()=>{this.innerHTML='<i class=\'fas fa-share-alt me-1\'></i> Share Brochure Link';},2000);}).catch(()=>window.prompt('Copy Brochure Link:','https://retechnox.in/brochure'))">
                                <i class="fas fa-share-alt me-1"></i> Share Brochure Link
                            </button>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="about-metric-tile">
                                    <strong>22,000+</strong>
                                    <span>Students Trained</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="about-metric-tile">
                                    <strong>18,700+</strong>
                                    <span>Verified Certificates</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="about-metric-tile">
                                    <strong>580+</strong>
                                    <span>Workshops &amp; Drives</span>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="about-metric-tile">
                                    <strong>ISO &amp; MSME</strong>
                                    <span>IAF Accredited Org</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include __DIR__ . '/includes/site_footer.php'; ?>
<?php include __DIR__ . '/includes/nav_loader.php'; ?>
<script src="assets/bootstrap.bundle.min.js?v=530a1" defer></script>
<script>
const megaState = {
    roleType: 'Student Pre-Reg',
    preferredMonth: 'April 2027',
    duration: '1 Month',
    groupSize: '',
    mode: '',
    locationChoice: ''
};

function setMegaRole(role) {
    megaState.roleType = role;
    document.querySelectorAll('.role-tab-btn').forEach(btn => {
        btn.classList.toggle('is-active', btn.getAttribute('data-role') === role);
    });
    const isTeam = (role !== 'Student Pre-Reg');
    document.getElementById('mfTopicsLabel').innerHTML = isTeam
        ? 'Interested Tech / Domain Area(s) <span class="text-muted fw-normal">(Optional)</span>'
        : 'Select Topic(s) &mdash; Multiple Choice <span class="text-danger">*</span>';
    document.getElementById('mfGroupLabel').innerHTML = isTeam
        ? 'Student Reach / Team Size <span class="text-danger">*</span>'
        : 'Number of Friends / Single <span class="text-danger">*</span>';
    document.getElementById('mfDurationBox').classList.toggle('d-none', isTeam);
}

function selectRoleAndScroll(role) {
    setMegaRole(role);
    document.getElementById('summerPreRegFormSection').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function pickTopicAndScroll(topicName) {
    setMegaRole('Student Pre-Reg');
    const chip = Array.from(document.querySelectorAll('#mfTopicsWrap .mf-topic-chip')).find(el => el.getAttribute('data-topic') === topicName);
    if (chip) {
        const cb = chip.querySelector('input[type="checkbox"]');
        if (cb && !cb.checked) {
            cb.checked = true;
            chip.classList.add('is-checked');
            updateMegaTopicCount();
        }
    }
    document.getElementById('summerPreRegFormSection').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

function updateMegaTopicCount() {
    const c = document.querySelectorAll('#mfTopicsWrap input[type="checkbox"]:checked').length;
    document.getElementById('mfTopicCount').textContent = c + ' selected';
}

function toggleMegaTopic(el, ev) {
    if (ev) ev.preventDefault();
    const cb = el.querySelector('input[type="checkbox"]');
    if (!cb) return;
    cb.checked = !cb.checked;
    el.classList.toggle('is-checked', cb.checked);
    updateMegaTopicCount();
}

function selectMegaMonth(btn) {
    document.querySelectorAll('#mfMonthWrap .mf-pill').forEach(b => b.classList.remove('is-active'));
    btn.classList.add('is-active');
    megaState.preferredMonth = btn.getAttribute('data-month') || 'April 2027';
}

function selectMegaDuration(btn) {
    document.querySelectorAll('#mfDurationWrap .mf-pill').forEach(b => b.classList.remove('is-active'));
    btn.classList.add('is-active');
    megaState.duration = btn.getAttribute('data-duration') || '1 Month';
}

function selectMegaGroup(btn) {
    document.querySelectorAll('#mfGroupWrap .mf-pill').forEach(b => b.classList.remove('is-active'));
    btn.classList.add('is-active');
    megaState.groupSize = btn.getAttribute('data-group') || '';
}

function selectMegaMode(mode) {
    megaState.mode = mode;
    document.querySelectorAll('#mfModeWrap .mf-mode-card').forEach(c => {
        c.classList.toggle('is-active', c.getAttribute('data-mode') === mode);
    });
    const locWrap = document.getElementById('mfLocationWrap');
    const onBox = document.getElementById('mfOnlineLocBox');
    const offBox = document.getElementById('mfOfflineLocBox');
    locWrap.classList.remove('d-none');

    if (mode === 'Online') {
        megaState.locationChoice = 'Fully Online';
        document.getElementById('mfLocationLabel').innerHTML = 'Online Mode <span class="text-danger">*</span>';
        onBox.classList.remove('d-none');
        offBox.classList.add('d-none');
        document.querySelectorAll('#mfOfflineLocBox .mf-pill').forEach(b => b.classList.remove('is-active'));
    } else {
        megaState.locationChoice = '';
        document.getElementById('mfLocationLabel').innerHTML = 'Select Offline Location <span class="text-danger">*</span>';
        onBox.classList.add('d-none');
        offBox.classList.remove('d-none');
        document.querySelectorAll('#mfOfflineLocBox .mf-pill').forEach(b => b.classList.remove('is-active'));
    }
}

function selectMegaCity(btn) {
    document.querySelectorAll('#mfOfflineLocBox .mf-pill').forEach(b => b.classList.remove('is-active'));
    btn.classList.add('is-active');
    megaState.locationChoice = btn.getAttribute('data-loc') || '';
}

function showMegaError(msg) {
    const box = document.getElementById('mfErrorBox');
    if (!msg) {
        box.classList.add('d-none');
        box.textContent = '';
        return;
    }
    box.textContent = msg;
    box.classList.remove('d-none');
    box.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

async function submitMegaPreReg(e) {
    e.preventDefault();
    showMegaError('');

    const name = document.getElementById('mfName').value.trim();
    const college = document.getElementById('mfCollege').value.trim();
    const contact = document.getElementById('mfContact').value.trim();
    const notes = document.getElementById('mfNotes').value.trim();
    const topics = Array.from(document.querySelectorAll('#mfTopicsWrap input[type="checkbox"]:checked')).map(el => el.value);
    const isTeam = (megaState.roleType !== 'Student Pre-Reg');

    if (!name) { showMegaError('Please enter your Full Name.'); return; }
    if (!college) { showMegaError('Please enter your College Name.'); return; }
    if (!contact || contact.replace(/\D+/g, '').length < 7) { showMegaError('Please enter a valid Contact / WhatsApp Number.'); return; }
    if (!isTeam && topics.length === 0) { showMegaError('Please select at least one Internship Topic.'); return; }
    if (!megaState.groupSize) { showMegaError('Please select Number of Friends / Single (1, 2 to 5, 6 to 10, 11 to 20, or 20+).'); return; }
    if (!megaState.mode) { showMegaError('Please choose Online or Offline mode.'); return; }
    if (megaState.mode === 'Offline' && !megaState.locationChoice) { showMegaError('Please choose Offline location: Kochi, Kozhikode, or Thiruvananthapuram.'); return; }

    const btn = document.getElementById('mfSubmitBtn');
    const oldHtml = btn.innerHTML;
    btn.disabled = true;
    btn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Submitting...';

    try {
        const res = await fetch('summer_prereg_submit.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                role_type: megaState.roleType,
                name,
                college,
                contact_number: contact,
                topics,
                group_size: megaState.groupSize,
                mode: megaState.mode,
                location_choice: megaState.mode === 'Online' ? 'Fully Online' : megaState.locationChoice,
                preferred_month: megaState.preferredMonth,
                duration: isTeam ? megaState.roleType : megaState.duration,
                notes
            })
        });
        const data = await res.json();
        if (!res.ok || !data.ok) {
            throw new Error(data.error || 'Submission failed.');
        }
        document.getElementById('mfFormView').classList.add('d-none');
        document.getElementById('mfSuccessView').classList.remove('d-none');
        document.getElementById('mfSuccessDetails').innerHTML =
            '<div><strong>Reference ID:</strong> <code>' + (data.prereg_id || '') + '</code></div>' +
            '<div><strong>Role:</strong> ' + (data.role_type || megaState.roleType) + '</div>' +
            '<div><strong>Name:</strong> ' + name.replace(/</g, '&lt;') + '</div>' +
            '<div><strong>Preferred Month:</strong> ' + (data.preferred_month || megaState.preferredMonth) + '</div>' +
            '<div><strong>Selected Topics / Track:</strong> ' + (data.topics_text || topics.join(', ')).replace(/</g, '&lt;') + '</div>' +
            '<div><strong>Mode &amp; Location:</strong> ' + (data.mode || megaState.mode) + ' &mdash; ' + (data.location_choice || '') + '</div>';
        document.getElementById('summerPreRegFormSection').scrollIntoView({ behavior: 'smooth', block: 'start' });
    } catch (err) {
        showMegaError(err && err.message ? err.message : 'Unable to submit right now. Please try again.');
    } finally {
        btn.disabled = false;
        btn.innerHTML = oldHtml;
    }
}

function resetMegaForm() {
    document.getElementById('megaPreRegForm').reset();
    document.querySelectorAll('#mfTopicsWrap .mf-topic-chip').forEach(el => el.classList.remove('is-checked'));
    updateMegaTopicCount();
    document.getElementById('mfFormView').classList.remove('d-none');
    document.getElementById('mfSuccessView').classList.add('d-none');
}
</script>
</body>
</html>
