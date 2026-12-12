<?php
date_default_timezone_set('Asia/Kolkata');

$heroShowcasePhoto = [
    'src' => 'img/f2.jpg',
    'caption' => 'Retechnox ISO Certified & MSME Registered Student Batch'
];

$valueCards = [
    [
        'src' => 'img/f4.jpg',
        'caption' => 'Hands-On Engineering Internship Training Lab',
        'metric' => '22,000+',
        'label' => 'Students Trained Across India'
    ],
    [
        'src' => 'img/f6.jpg',
        'caption' => 'Interactive Mentor-Guided Coding & Project Batch',
        'metric' => '18,700+',
        'label' => 'Verified Certificates Issued'
    ],
    [
        'src' => 'img/f8.jpg',
        'caption' => 'Live Technical Workshop & Campus Seminar',
        'metric' => '580+',
        'label' => 'Workshops, Events & Live Drives'
    ]
];

$studentReviews = [
    [
        'name' => 'Arjun Nair',
        'initials' => 'AN',
        'role' => 'B.Tech CSE • Full Stack Internship',
        'batch' => '5-Day / 2-Week Live Batch',
        'source' => 'Google Review',
        'icon' => 'fab fa-google',
        'quote' => 'Best internship experience during college! Because classes happen live on Google Meet after 7 PM, I could attend smoothly after college hours. The trainers explained real-time coding step by step and certificates were delivered quickly for our activity points.'
    ],
    [
        'name' => 'Sneha Menon',
        'initials' => 'SM',
        'role' => 'B.Tech ECE • IoT & Robotics Workshop',
        'batch' => 'Internship + Workshop + Quiz',
        'source' => 'Website Review',
        'icon' => 'fas fa-globe',
        'quote' => 'Very student-friendly fees and super supportive mentors. I joined the IoT & Embedded Systems workshop with my college friends using the group offer, and the hands-on demonstrations helped us confidently build our mini project.'
    ],
    [
        'name' => 'Muhammed Sahil',
        'initials' => 'MS',
        'role' => 'KTU Engineering • Live Tuition Batch',
        'batch' => 'Online + Recorded Tuition',
        'source' => 'Google Review',
        'icon' => 'fab fa-google',
        'quote' => 'Retechnox live and recorded tuitions made tough engineering subjects easy to understand before university exams. Faculty members clear every single doubt patiently until we master every concept.'
    ],
    [
        'name' => 'Anjali Krishnan',
        'initials' => 'AK',
        'role' => 'Final-Year IT • AI & Data Science',
        'batch' => 'Master & Internship Track',
        'source' => 'Website Review',
        'icon' => 'fas fa-globe',
        'quote' => 'Completed the AI & Data Science track and shared my ISO & MSME recognized Retechnox certificate on LinkedIn. The structured syllabus, quiz assessment, and career guidance really boosted my interview confidence.'
    ],
    [
        'name' => 'Vishnu Prasad',
        'initials' => 'VP',
        'role' => 'B.Tech CS • Cybersecurity & Hacking',
        'batch' => 'Live Practical Bootcamp',
        'source' => 'Google Review',
        'icon' => 'fab fa-google',
        'quote' => 'Instead of boring slides, the mentor demonstrated real vulnerability scanning and security tools live on screen. Great pacing for beginners and super helpful for earning genuine university activity points.'
    ],
    [
        'name' => 'Diya Thomas',
        'initials' => 'DT',
        'role' => 'Engineering Student • UI/UX & Web Design',
        'batch' => 'Evening Online Internship',
        'source' => 'Website Review',
        'icon' => 'fas fa-globe',
        'quote' => 'I built my first complete Figma prototype and responsive landing page in just one week! The trainer reviewed our designs personally and gave clear feedback to improve our portfolio.'
    ],
    [
        'name' => 'Karthik Raj',
        'initials' => 'KR',
        'role' => 'B.Tech Mechanical • AutoCAD Batch',
        'batch' => 'Hands-On CAD Workshop',
        'source' => 'Google Review',
        'icon' => 'fab fa-google',
        'quote' => 'Loved how cleanly they taught 2D drafting and 3D modeling commands from scratch. Our group of 12 classmates joined together and got special group pricing plus instant certificate verification.'
    ],
    [
        'name' => 'Meera Suresh',
        'initials' => 'MS',
        'role' => 'Graduate Trainee • 1–3 Month Master Course',
        'batch' => 'Placement & Project Track',
        'source' => 'Website Review',
        'icon' => 'fas fa-globe',
        'quote' => 'From building capstone projects to polishing my resume and LinkedIn profile, the Master Course gave me real technical confidence. Highly recommend Retechnox to every engineering student.'
    ]
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Retechnox Technologies LLP</title>
    <meta name="description" content="Learn who Retechnox Technologies LLP is — 22,000+ students trained across hands-on internships, 1-5 day workshops, live tuitions, and career master courses.">
    <link rel="icon" type="image/x-icon" href="favicon.ico">
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script type="speculationrules">
    {
        "prerender": [
            {
                "where": {
                    "and": [
                        { "href_matches": "/*.php*" },
                        { "not": { "href_matches": "/admin/*" } }
                    ]
                },
                "eagerness": "moderate"
            }
        ]
    }
    </script>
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

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--rtx-white);
            color: var(--rtx-dark-blue);
            margin: 0;
            position: relative;
            overflow-x: hidden;
        }

        /* Light-blue organic background accents on crisp white */
        .rtx-bg-decor {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }

        .bg-blob {
            position: absolute;
            border-radius: 58% 42% 65% 35% / 43% 57% 43% 57%;
            pointer-events: none;
        }

        .bg-blob-1 {
            width: 540px;
            height: 520px;
            top: -120px;
            left: -130px;
            background: radial-gradient(circle at 45% 45%, rgba(56, 189, 248, 0.28) 0%, rgba(186, 230, 253, 0.34) 55%, rgba(255, 255, 255, 0) 78%);
        }

        .bg-blob-2 {
            width: 600px;
            height: 560px;
            top: 28%;
            right: -180px;
            background: radial-gradient(circle at 45% 45%, rgba(14, 165, 233, 0.22) 0%, rgba(186, 230, 253, 0.28) 52%, rgba(255, 255, 255, 0) 76%);
        }

        .bg-blob-3 {
            width: 500px;
            height: 440px;
            bottom: -140px;
            left: 12%;
            background: radial-gradient(circle at 50% 50%, rgba(56, 189, 248, 0.24) 0%, rgba(224, 242, 254, 0.32) 55%, rgba(255, 255, 255, 0) 78%);
        }

<?php include __DIR__ . '/includes/site_chrome_css.php'; ?>

        .about-page-main {
            position: relative;
            z-index: 1;
            padding: 34px 0 112px;
        }

        .section-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--rtx-ice);
            color: var(--rtx-dark-blue);
            border: 1px solid rgba(14, 165, 233, 0.35);
            border-radius: 999px;
            padding: 5px 14px;
            font-size: 0.74rem;
            font-weight: 700;
            letter-spacing: 0.9px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .section-title-main {
            font-size: clamp(1.85rem, 3.6vw, 2.75rem);
            font-weight: 800;
            color: var(--rtx-dark-blue);
            line-height: 1.18;
            margin-bottom: 10px;
        }

        .section-title-main span {
            color: var(--rtx-sky);
        }

        .section-lead {
            color: #475569;
            font-size: 0.96rem;
            line-height: 1.7;
            max-width: 720px;
            margin: 0 auto;
        }

        /* ================= HERO / WHO ARE WE SPLIT ================= */
        .who-section {
            padding: 14px 0 56px;
        }

        .who-top-header {
            text-align: center;
            margin-bottom: 34px;
        }

        .who-split-grid {
            display: grid;
            grid-template-columns: 1.04fr 0.96fr;
            gap: 30px;
            align-items: start;
        }

        .showcase-visual-card {
            position: relative;
            background: linear-gradient(155deg, var(--rtx-black) 0%, var(--rtx-dark-blue) 60%, #0f3864 100%);
            border: 1.5px solid rgba(56, 189, 248, 0.45);
            border-radius: 22px;
            padding: 14px;
            box-shadow: 0 20px 44px rgba(12, 29, 51, 0.16);
            margin-bottom: 24px;
        }

        .showcase-img-wrap {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            aspect-ratio: 4 / 3;
            background: #081220;
        }

        .showcase-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center 35%;
            display: block;
        }

        .showcase-top-pill {
            position: absolute;
            top: 14px;
            left: 14px;
            background: rgba(5, 10, 20, 0.85);
            color: var(--rtx-light-blue);
            border: 1px solid rgba(56, 189, 248, 0.55);
            border-radius: 999px;
            padding: 5px 13px;
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.6px;
            backdrop-filter: blur(6px);
        }

        .showcase-bottom-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 14px 8px 4px;
            color: var(--rtx-white);
            flex-wrap: wrap;
        }

        .showcase-bottom-bar strong {
            font-size: 1rem;
            font-weight: 700;
            color: var(--rtx-white);
        }

        .showcase-bottom-bar span {
            font-size: 0.8rem;
            color: var(--rtx-light-blue);
            font-weight: 600;
        }

        .story-copy {
            color: #334155;
            font-size: 0.94rem;
            line-height: 1.78;
            margin-bottom: 16px;
        }

        .story-cta-row {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin: 18px 0 24px;
        }

        .btn-about-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: linear-gradient(135deg, var(--rtx-dark-blue), var(--rtx-sky));
            color: var(--rtx-white);
            padding: 11px 22px;
            border-radius: 999px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            box-shadow: 0 10px 24px rgba(14, 165, 233, 0.25);
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .btn-about-primary:hover {
            color: var(--rtx-white);
            transform: translateY(-2px);
            box-shadow: 0 14px 28px rgba(14, 165, 233, 0.35);
        }

        .btn-about-outline {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--rtx-white);
            color: var(--rtx-dark-blue);
            border: 1.5px solid rgba(14, 165, 233, 0.45);
            padding: 11px 22px;
            border-radius: 999px;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .btn-about-outline:hover {
            background: var(--rtx-ice);
            color: var(--rtx-dark-blue);
            border-color: var(--rtx-sky);
        }

        .standout-card {
            background: var(--rtx-white);
            border: 1.5px solid rgba(14, 165, 233, 0.25);
            border-radius: 18px;
            padding: 20px 22px;
            box-shadow: 0 12px 30px rgba(12, 29, 51, 0.06);
            margin-bottom: 20px;
        }

        .standout-card h4 {
            font-size: 1.02rem;
            font-weight: 700;
            color: var(--rtx-dark-blue);
            margin-bottom: 12px;
        }

        .standout-card h4 span {
            color: var(--rtx-sky);
        }

        .standout-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: grid;
            gap: 9px;
        }

        .standout-list li {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            font-size: 0.87rem;
            color: #334155;
            line-height: 1.55;
        }

        .standout-list li i {
            color: var(--rtx-sky);
            margin-top: 3px;
            flex-shrink: 0;
        }

        .mini-metrics-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
        }

        .mini-metric-box {
            background: linear-gradient(180deg, var(--rtx-dark-blue) 0%, #081220 100%);
            border: 1px solid rgba(56, 189, 248, 0.38);
            border-radius: 14px;
            padding: 14px 10px;
            text-align: center;
            color: var(--rtx-white);
            box-shadow: 0 10px 24px rgba(5, 10, 20, 0.14);
        }

        .mini-metric-box strong {
            display: block;
            font-size: 1.2rem;
            font-weight: 800;
            color: var(--rtx-light-blue);
            line-height: 1.15;
        }

        .mini-metric-box span {
            display: block;
            margin-top: 4px;
            font-size: 0.7rem;
            font-weight: 600;
            color: #cbd5e1;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        /* Right Column: Brand Spotlight + Vision + Mission + 4 Pillars */
        .spotlight-pair {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            margin-bottom: 18px;
        }

        .spotlight-card {
            background: var(--rtx-white);
            border: 1.5px solid rgba(14, 165, 233, 0.26);
            border-radius: 18px;
            padding: 18px 16px;
            text-align: center;
            box-shadow: 0 12px 28px rgba(12, 29, 51, 0.06);
            transition: transform 0.22s ease, border-color 0.22s ease;
        }

        .spotlight-card:hover {
            transform: translateY(-3px);
            border-color: var(--rtx-sky);
        }

        .spotlight-icon-box {
            width: 78px;
            height: 78px;
            margin: 0 auto 12px;
            border-radius: 18px;
            background: linear-gradient(145deg, #e0f2fe 0%, #ffffff 100%);
            border: 1px solid rgba(56, 189, 248, 0.4);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 12px;
        }

        .spotlight-icon-box--dark {
            background: linear-gradient(135deg, var(--rtx-dark-blue), var(--rtx-sky));
            border-color: rgba(56, 189, 248, 0.7);
        }

        .spotlight-icon-box img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
        }

        .spotlight-card h5 {
            font-size: 0.98rem;
            font-weight: 800;
            color: var(--rtx-dark-blue);
            margin-bottom: 3px;
        }

        .spotlight-card p {
            font-size: 0.78rem;
            color: #475569;
            margin: 0;
            line-height: 1.5;
        }

        .vm-card {
            background: var(--rtx-white);
            border: 1.5px solid rgba(14, 165, 233, 0.22);
            border-radius: 18px;
            padding: 20px 22px;
            margin-bottom: 16px;
            box-shadow: 0 10px 26px rgba(12, 29, 51, 0.05);
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .vm-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--rtx-dark-blue), var(--rtx-sky));
            color: var(--rtx-white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.05rem;
            flex-shrink: 0;
        }

        .vm-card h5 {
            font-size: 1rem;
            font-weight: 700;
            color: var(--rtx-dark-blue);
            margin-bottom: 5px;
        }

        .vm-card p {
            font-size: 0.85rem;
            color: #475569;
            line-height: 1.65;
            margin: 0;
        }

        .pillars-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
        }

        .pillar-mini {
            background: #f8fafc;
            border: 1px solid rgba(12, 29, 51, 0.1);
            border-radius: 15px;
            padding: 16px;
            transition: border-color 0.22s ease, transform 0.22s ease;
        }

        .pillar-mini:hover {
            transform: translateY(-2px);
            border-color: var(--rtx-sky);
            background: var(--rtx-white);
        }

        .pillar-mini i {
            font-size: 1.15rem;
            color: var(--rtx-sky);
            margin-bottom: 8px;
        }

        .pillar-mini h6 {
            font-size: 0.9rem;
            font-weight: 700;
            color: var(--rtx-dark-blue);
            margin-bottom: 4px;
        }

        .pillar-mini p {
            font-size: 0.78rem;
            color: #475569;
            line-height: 1.5;
            margin: 0;
        }

        .credentials-card {
            margin-top: 16px;
            background: linear-gradient(145deg, var(--rtx-black) 0%, var(--rtx-dark-blue) 60%, #0d3a68 100%);
            border: 1.5px solid rgba(56, 189, 248, 0.45);
            border-radius: 18px;
            padding: 20px 22px;
            color: var(--rtx-white);
            box-shadow: 0 14px 32px rgba(12, 29, 51, 0.14);
        }

        .credentials-card-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
            flex-wrap: wrap;
        }

        .credentials-card-head h5 {
            font-size: 0.98rem;
            font-weight: 700;
            margin: 0;
            color: var(--rtx-white);
        }

        .credentials-card-head h5 span {
            color: var(--rtx-light-blue);
        }

        .cred-pill-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .cred-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(56, 189, 248, 0.14);
            border: 1px solid rgba(56, 189, 248, 0.38);
            color: #e0f2fe;
            border-radius: 999px;
            padding: 6px 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .cred-pill i {
            color: var(--rtx-light-blue);
        }

        .domains-card {
            margin-top: 16px;
            background: var(--rtx-white);
            border: 1.5px solid rgba(14, 165, 233, 0.25);
            border-radius: 18px;
            padding: 18px 20px;
            box-shadow: 0 12px 28px rgba(12, 29, 51, 0.06);
        }

        .domains-card h5 {
            font-size: 0.96rem;
            font-weight: 700;
            color: var(--rtx-dark-blue);
            margin-bottom: 12px;
        }

        .domains-card h5 span {
            color: var(--rtx-sky);
        }

        .domain-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 14px;
        }

        .domain-tag {
            background: #f0f9ff;
            color: var(--rtx-dark-blue);
            border: 1px solid rgba(14, 165, 233, 0.3);
            border-radius: 999px;
            padding: 5px 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* ================= AREA OF EXPERTISE ================= */
        .expertise-section {
            padding: 58px 0;
            background: linear-gradient(180deg, #f8fafc 0%, #f0f9ff 100%);
            border-top: 1px solid rgba(14, 165, 233, 0.14);
            border-bottom: 1px solid rgba(14, 165, 233, 0.14);
        }

        .expertise-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-top: 32px;
        }

        .expertise-card {
            background: var(--rtx-white);
            border: 1px solid rgba(12, 29, 51, 0.1);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 28px rgba(12, 29, 51, 0.06);
            display: flex;
            flex-direction: column;
            text-decoration: none;
            transition: transform 0.25s ease, border-color 0.25s ease, box-shadow 0.25s ease;
        }

        .expertise-card:hover {
            transform: translateY(-6px);
            border-color: var(--rtx-sky);
            box-shadow: 0 18px 36px rgba(14, 165, 233, 0.16);
        }

        .expertise-thumb {
            height: 170px;
            overflow: hidden;
            background: var(--rtx-dark-blue);
        }

        .expertise-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.35s ease;
        }

        .expertise-card:hover .expertise-thumb img {
            transform: scale(1.06);
        }

        .expertise-body {
            padding: 18px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .expertise-body h5 {
            font-size: 0.98rem;
            font-weight: 700;
            color: var(--rtx-dark-blue);
            margin-bottom: 8px;
        }

        .expertise-body p {
            font-size: 0.82rem;
            color: #475569;
            line-height: 1.6;
            margin-bottom: 12px;
        }

        .expertise-link-text {
            font-size: 0.82rem;
            font-weight: 700;
            color: var(--rtx-sky);
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* ================= REVIEWS (GOOGLE & WEBSITE) ================= */
        .reviews-section {
            padding: 64px 0;
            background:
                linear-gradient(rgba(56, 189, 248, 0.06) 1px, transparent 1px),
                linear-gradient(90deg, rgba(56, 189, 248, 0.06) 1px, transparent 1px),
                linear-gradient(160deg, var(--rtx-black) 0%, var(--rtx-dark-blue) 55%, #0e345c 100%);
            background-size: 32px 32px, 32px 32px, 100% 100%;
            color: var(--rtx-white);
        }

        .reviews-summary-bar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            background: rgba(5, 10, 20, 0.72);
            border: 1px solid rgba(56, 189, 248, 0.38);
            border-radius: 18px;
            padding: 22px 26px;
            margin: 28px 0 26px;
        }

        .rating-score-wrap {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .rating-big {
            font-size: 2.3rem;
            font-weight: 800;
            color: var(--rtx-light-blue);
            line-height: 1;
        }

        .rating-stars {
            color: #fbbf24;
            font-size: 0.95rem;
            margin-bottom: 4px;
        }

        .rating-meta {
            font-size: 0.86rem;
            color: #cbd5e1;
        }

        .reviews-marquee-shell {
            position: relative;
            width: 100%;
        }

        .reviews-viewport {
            overflow-x: auto;
            overflow-y: hidden;
            width: 100%;
            padding: 8px 0 12px;
            scrollbar-width: none;
            -ms-overflow-style: none;
            -webkit-overflow-scrolling: touch;
            cursor: grab;
            user-select: none;
        }

        .reviews-viewport::-webkit-scrollbar {
            display: none;
        }

        .reviews-viewport.is-dragging {
            cursor: grabbing;
        }

        .reviews-track {
            display: flex;
            gap: 20px;
            width: max-content;
            padding: 0 16px;
        }

        .reviews-edge-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            z-index: 6;
            width: 42px;
            height: 42px;
            border-radius: 50%;
            border: 1.5px solid rgba(56, 189, 248, 0.75);
            background: rgba(8, 18, 32, 0.9);
            color: var(--rtx-white);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            backdrop-filter: blur(8px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.45);
            transition: transform 0.2s ease, background-color 0.2s ease, color 0.2s ease;
        }

        .reviews-edge-btn.prev {
            left: 14px;
        }

        .reviews-edge-btn.next {
            right: 14px;
        }

        .reviews-edge-btn:hover {
            background: var(--rtx-light-blue);
            color: var(--rtx-black);
            transform: translateY(-50%) scale(1.07);
        }

        .review-card {
            width: 360px;
            flex: 0 0 auto;
            background: linear-gradient(165deg, rgba(12, 29, 51, 0.92) 0%, rgba(5, 10, 20, 0.95) 100%);
            border: 1.5px solid rgba(56, 189, 248, 0.34);
            border-radius: 18px;
            padding: 22px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 14px 32px rgba(0, 0, 0, 0.35);
            transition: transform 0.22s ease, border-color 0.22s ease, box-shadow 0.22s ease;
        }

        .review-card:hover {
            transform: translateY(-4px);
            border-color: var(--rtx-light-blue);
            box-shadow: 0 18px 36px rgba(56, 189, 248, 0.22);
        }

        .review-card-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            margin-bottom: 12px;
        }

        .review-source-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.72rem;
            font-weight: 700;
            padding: 4px 11px;
            border-radius: 999px;
            background: rgba(56, 189, 248, 0.14);
            color: var(--rtx-light-blue);
            border: 1px solid rgba(56, 189, 248, 0.35);
        }

        .review-quote {
            font-size: 0.88rem;
            color: #e2e8f0;
            line-height: 1.7;
            margin-bottom: 16px;
        }

        .review-author {
            display: flex;
            align-items: center;
            gap: 10px;
            border-top: 1px solid rgba(56, 189, 248, 0.16);
            padding-top: 12px;
        }

        .review-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--rtx-sky), var(--rtx-dark-blue));
            border: 1px solid var(--rtx-light-blue);
            color: var(--rtx-white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
            flex-shrink: 0;
        }

        .review-author strong {
            display: block;
            font-size: 0.86rem;
            color: var(--rtx-white);
        }

        .review-author span {
            display: block;
            font-size: 0.74rem;
            color: #94a3b8;
        }

        .reviews-google-note {
            margin-top: 26px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: center;
            gap: 14px;
            background: rgba(5, 10, 20, 0.72);
            border: 1px solid rgba(56, 189, 248, 0.35);
            border-radius: 16px;
            padding: 16px 22px;
            text-align: center;
        }

        .reviews-google-note p {
            margin: 0;
            font-size: 0.92rem;
            color: #e2e8f0;
        }

        .reviews-google-note strong {
            color: var(--rtx-light-blue);
        }

        .btn-google-reviews {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 20px;
            border-radius: 999px;
            background: var(--rtx-white);
            color: var(--rtx-dark-blue);
            font-size: 0.85rem;
            font-weight: 700;
            text-decoration: none;
            border: 1px solid var(--rtx-light-blue);
            transition: transform 0.2s ease, background 0.2s ease, color 0.2s ease;
        }

        .btn-google-reviews:hover {
            background: var(--rtx-light-blue);
            color: var(--rtx-black);
            transform: translateY(-2px);
        }

        /* ================= SOCIAL MEDIA PLATFORMS ================= */
        .social-platforms-section {
            padding: 60px 0;
        }

        .social-cards-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin-top: 30px;
        }

        .social-platform-card {
            background: var(--rtx-white);
            border: 1.5px solid rgba(12, 29, 51, 0.1);
            border-radius: 18px;
            padding: 22px 18px;
            text-decoration: none;
            color: var(--rtx-dark-blue);
            box-shadow: 0 10px 26px rgba(12, 29, 51, 0.05);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.24s ease, border-color 0.24s ease, box-shadow 0.24s ease;
        }

        .social-platform-card:hover {
            transform: translateY(-5px);
            border-color: var(--rtx-sky);
            box-shadow: 0 16px 34px rgba(14, 165, 233, 0.16);
            color: var(--rtx-dark-blue);
        }

        .social-icon-pill {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--rtx-dark-blue), var(--rtx-sky));
            color: var(--rtx-white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            margin-bottom: 14px;
        }

        .social-platform-card h5 {
            font-size: 1rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .social-handle {
            font-size: 0.78rem;
            font-weight: 600;
            color: var(--rtx-sky);
            margin-bottom: 8px;
            word-break: break-word;
        }

        .social-platform-card p {
            font-size: 0.8rem;
            color: #475569;
            line-height: 1.55;
            margin-bottom: 14px;
        }

        /* ================= VALUES DELIVERED & INSTITUTE ================= */
        .values-section {
            padding: 54px 0 26px;
            background: linear-gradient(180deg, #f8fafc 0%, #ffffff 100%);
            border-top: 1px solid rgba(14, 165, 233, 0.12);
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            margin-top: 28px;
        }

        .value-card {
            background: var(--rtx-white);
            border: 1px solid rgba(12, 29, 51, 0.1);
            border-radius: 18px;
            overflow: hidden;
            text-align: center;
            box-shadow: 0 12px 28px rgba(12, 29, 51, 0.06);
        }

        .value-card img {
            width: 100%;
            aspect-ratio: 16 / 9;
            height: auto;
            object-fit: cover;
            object-position: center;
            display: block;
        }

        .value-card-body {
            padding: 18px 14px 20px;
        }

        .value-card-body strong {
            display: block;
            font-size: 1.65rem;
            font-weight: 800;
            color: var(--rtx-dark-blue);
            line-height: 1.1;
        }

        .value-card-body span {
            display: block;
            margin-top: 6px;
            font-size: 0.84rem;
            color: #475569;
            font-weight: 600;
        }

        .associated-band {
            text-align: center;
            padding: 38px 15px 10px;
        }

        .associated-band h4 {
            font-size: 0.92rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.6px;
            color: #64748b;
            margin-bottom: 16px;
        }

        .associated-band img {
            max-width: 190px;
            height: auto;
            border-radius: 12px;
        }

        @media (max-width: 992px) {
            .who-split-grid,
            .expertise-grid,
            .social-cards-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .who-split-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .about-page-main {
                padding: 20px 0 82px;
            }
            .mini-metrics-row {
                grid-template-columns: repeat(2, 1fr);
            }
            .expertise-grid,
            .social-cards-grid,
            .values-grid {
                grid-template-columns: 1fr;
            }
            .reviews-track {
                gap: 14px;
                padding: 0 12px;
            }
            .review-card {
                width: 295px;
                padding: 18px;
            }
            .reviews-edge-btn {
                width: 36px;
                height: 36px;
                font-size: 0.85rem;
            }
            .reviews-edge-btn.prev { left: 8px; }
            .reviews-edge-btn.next { right: 8px; }
            .spotlight-pair,
            .pillars-grid {
                grid-template-columns: repeat(2, 1fr);
                gap: 10px;
            }
            .reviews-summary-bar {
                padding: 18px;
            }
        }

        @media (max-width: 480px) {
            .spotlight-pair,
            .pillars-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
    <div class="rtx-bg-decor" aria-hidden="true">
        <div class="bg-blob bg-blob-1"></div>
        <div class="bg-blob bg-blob-2"></div>
        <div class="bg-blob bg-blob-3"></div>
    </div>

<?php
$activeNav = 'about.php';
include __DIR__ . '/includes/site_header.php';
?>

    <main class="about-page-main">
        <!-- Who Are We Section -->
        <section class="who-section">
            <div class="container">
                <div class="who-top-header">
                    <span class="section-eyebrow"><i class="fas fa-bolt"></i> About Retechnox Technologies LLP</span>
                    <h1 class="section-title-main">Who Are <span>We?</span></h1>
                    <p class="section-lead">
                        Empowering engineering students and aspiring tech talent with real-world internships,
                        1-to-5-day hands-on workshops, live college tuitions, and career-launching master courses.
                    </p>
                </div>

                <div class="who-split-grid">
                    <!-- Left Column -->
                    <div>
                        <div class="showcase-visual-card">
                            <div class="showcase-img-wrap">
                                <img src="<?php echo htmlspecialchars($heroShowcasePhoto['src']); ?>" alt="<?php echo htmlspecialchars($heroShowcasePhoto['caption']); ?>" loading="eager">
                                <span class="showcase-top-pill"><i class="fas fa-shield-alt"></i> ISO CERTIFIED &amp; MSME REGISTERED</span>
                            </div>
                            <div class="showcase-bottom-bar">
                                <div>
                                    <strong>RETECHNOX TECHNOLOGIES LLP</strong>
                                    <div><small style="color:#cbd5e1;">ISO Certified &amp; MSME Registered • Live &amp; Campus Batches</small></div>
                                </div>
                                <span>22,000+ Learners</span>
                            </div>
                        </div>

                        <p class="story-copy">
                            Traditional classroom theory alone is no longer enough to crack modern tech careers.
                            <strong>Retechnox Technologies LLP</strong> is an <strong>ISO Certified &amp; MSME Registered</strong>
                            training organization built for college students who want practical engineering skills — from
                            Full Stack Web Development, AI &amp; Machine Learning, and Cybersecurity to IoT, Robotics,
                            3D Game Development, AutoCAD, and UI/UX Design.
                        </p>
                        <p class="story-copy">
                            Every program is designed around your college schedule: live interactive Google Meet sessions
                            after 7:00 PM, offline campus workshops, real-time project demos, and verified certifications
                            that boost your resume and help you earn <strong>University Activity Points</strong>.
                        </p>

                        <div class="story-cta-row">
                            <a href="all_internship.php" class="btn-about-primary">
                                <i class="fas fa-laptop-code"></i> Explore Internships
                            </a>
                            <a href="upcoming_events.php" class="btn-about-outline">
                                <i class="far fa-calendar-alt"></i> Check Upcoming Dates
                            </a>
                        </div>

                        <div class="standout-card">
                            <h4>Why Students Love <span>Learning With Retechnox</span></h4>
                            <ul class="standout-list">
                                <li><i class="fas fa-check-circle"></i> <span><strong>100% Practical Training:</strong> Real-time coding, circuit demos, and live mentor walkthroughs — zero boring theory slides.</span></li>
                                <li><i class="fas fa-check-circle"></i> <span><strong>College-Friendly Timings:</strong> Online evening batches (after 7:00 PM) plus weekend and campus offline drives.</span></li>
                                <li><i class="fas fa-check-circle"></i> <span><strong>ISO &amp; MSME Recognized Certificates:</strong> Earn verified Internship, Workshop &amp; Quiz certificates eligible for <strong>Activity Points</strong>.</span></li>
                                <li><i class="fas fa-check-circle"></i> <span><strong>Student-Friendly Fees &amp; Group Offers:</strong> Accessible pricing starting from ₹699 with special discounts for groups of 10+ students.</span></li>
                            </ul>
                        </div>

                        <div class="mini-metrics-row">
                            <div class="mini-metric-box">
                                <strong>22,000+</strong>
                                <span>Students Trained</span>
                            </div>
                            <div class="mini-metric-box">
                                <strong>18,700+</strong>
                                <span>Certificates Issued</span>
                            </div>
                            <div class="mini-metric-box">
                                <strong>580+</strong>
                                <span>Events &amp; Drives</span>
                            </div>
                            <div class="mini-metric-box">
                                <strong>400+</strong>
                                <span>Tuition Batches</span>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div>
                        <div class="spotlight-pair">
                            <div class="spotlight-card">
                                <div class="spotlight-icon-box">
                                    <img src="img/rtx.png?v=2" alt="Retechnox Brand Logo">
                                </div>
                                <h5>RETECHNOX HUB</h5>
                                <p>1st to 4th Year Engineering Internships, Workshops &amp; Live Tuitions</p>
                            </div>
                            <div class="spotlight-card">
                                <div class="spotlight-icon-box spotlight-icon-box--dark">
                                    <img src="img/degree.png" alt="ISO and MSME Registered Certificates">
                                </div>
                                <h5>ISO &amp; MSME REGISTERED</h5>
                                <p>ISO Certified &amp; Govt. MSME Registered • Verified Certificates &amp; Activity Points</p>
                            </div>
                        </div>

                        <div class="vm-card">
                            <div class="vm-icon"><i class="fas fa-bullseye"></i></div>
                            <div>
                                <h5>Our Vision</h5>
                                <p>
                                    To become every student's most trusted launchpad for practical technology skills —
                                    transforming curious college learners into confident, industry-ready builders and innovators.
                                </p>
                            </div>
                        </div>

                        <div class="vm-card">
                            <div class="vm-icon"><i class="fas fa-rocket"></i></div>
                            <div>
                                <h5>Our Mission</h5>
                                <p>
                                    Deliver accessible, hands-on internships, personalized subject tuitions, and high-impact
                                    workshops led by corporate mentors so every student graduates with real projects and career clarity.
                                </p>
                            </div>
                        </div>

                        <div class="pillars-grid">
                            <div class="pillar-mini">
                                <i class="fas fa-chalkboard-teacher"></i>
                                <h6>Corporate Mentors</h6>
                                <p>Learn directly from experienced industry practitioners in live Q&amp;A sessions.</p>
                            </div>
                            <div class="pillar-mini">
                                <i class="fas fa-layer-group"></i>
                                <h6>Updated Syllabus</h6>
                                <p>AI, ML, Data Science, Cybersecurity, IoT, Full Stack, AutoCAD &amp; UI/UX.</p>
                            </div>
                            <div class="pillar-mini">
                                <i class="fas fa-briefcase"></i>
                                <h6>Placement Guidance</h6>
                                <p>1–3 Month Master Courses with resume building, projects &amp; job prep.</p>
                            </div>
                            <div class="pillar-mini">
                                <i class="fas fa-trophy"></i>
                                <h6>Campus Ambassadors</h6>
                                <p>Lead tech culture at your college and earn up to ₹10,000, free internships &amp; gifts.</p>
                            </div>
                        </div>

                        <div class="credentials-card">
                            <div class="credentials-card-head">
                                <h5>Official Credentials &amp; <span>Accreditations</span></h5>
                            </div>
                            <div class="cred-pill-grid">
                                <span class="cred-pill"><i class="fas fa-certificate"></i> ISO Certified</span>
                                <span class="cred-pill"><i class="fas fa-landmark"></i> MSME Registered</span>
                                <span class="cred-pill"><i class="fas fa-award"></i> IAF Accredited</span>
                                <span class="cred-pill"><i class="fas fa-video"></i> Live Google Meet + Campus</span>
                                <span class="cred-pill"><i class="fas fa-graduation-cap"></i> Activity Points Eligible</span>
                                <span class="cred-pill"><i class="fas fa-users"></i> Group Discounts (10+)</span>
                            </div>
                        </div>

                        <div class="domains-card">
                            <h5>Popular Domains <span>Students Master</span></h5>
                            <div class="domain-tags">
                                <span class="domain-tag">Full Stack Web</span>
                                <span class="domain-tag">AI &amp; Machine Learning</span>
                                <span class="domain-tag">Cybersecurity</span>
                                <span class="domain-tag">IoT &amp; Robotics</span>
                                <span class="domain-tag">Data Science</span>
                                <span class="domain-tag">3D Game Dev</span>
                                <span class="domain-tag">UI/UX Design</span>
                                <span class="domain-tag">AutoCAD</span>
                                <span class="domain-tag">Python &amp; C</span>
                            </div>
                            <a href="upcoming_events.php" class="expertise-link-text">
                                View Upcoming Schedules &amp; Open Seats <i class="fas fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Area of Expertise -->
        <section class="expertise-section">
            <div class="container">
                <div class="text-center">
                    <span class="section-eyebrow"><i class="fas fa-compass"></i> What We Do Best</span>
                    <h2 class="section-title-main">Area of <span>Expertise</span></h2>
                    <p class="section-lead">
                        Structured programs crafted specifically for engineering &amp; tech students looking to stand out.
                    </p>
                </div>

                <div class="expertise-grid">
                    <a href="all_internship.php" class="expertise-card">
                        <div class="expertise-thumb">
                            <img src="img/hero_clear_internships.jpg" alt="Hands-On Internships" loading="lazy">
                        </div>
                        <div class="expertise-body">
                            <div>
                                <h5>Online &amp; Offline Internships</h5>
                                <p>Multi-domain tracks in AI/ML, Cybersecurity, Full Stack, IoT, Robotics, AutoCAD &amp; UI/UX with live project demos.</p>
                            </div>
                            <span class="expertise-link-text">Explore Internships <i class="fas fa-arrow-right"></i></span>
                        </div>
                    </a>

                    <a href="all_work.php" class="expertise-card">
                        <div class="expertise-thumb">
                            <img src="img/my.jpg" alt="Workshops & Events" loading="lazy">
                        </div>
                        <div class="expertise-body">
                            <div>
                                <h5>1–5 Day Workshops &amp; Events</h5>
                                <p>Fast-paced bootcamps, campus drives, and interactive technical quizzes with dual/triple certification options.</p>
                            </div>
                            <span class="expertise-link-text">Browse Workshops <i class="fas fa-arrow-right"></i></span>
                        </div>
                    </a>

                    <a href="all_tut.php" class="expertise-card">
                        <div class="expertise-thumb">
                            <img src="img/hero_clear_tuitions.jpg" alt="Live College Tuitions" loading="lazy">
                        </div>
                        <div class="expertise-body">
                            <div>
                                <h5>Live &amp; Recorded Tuitions</h5>
                                <p>400+ personalized tuition batches led by friendly faculty to help you master university subjects with confidence.</p>
                            </div>
                            <span class="expertise-link-text">View Tuitions <i class="fas fa-arrow-right"></i></span>
                        </div>
                    </a>

                    <a href="master.php" class="expertise-card">
                        <div class="expertise-thumb">
                            <img src="img/101.jpg" alt="Master Courses" loading="lazy">
                        </div>
                        <div class="expertise-body">
                            <div>
                                <h5>1–3 Month Master Courses</h5>
                                <p>Intensive career specialization with mentor feedback, capstone projects, certifications, and placement support.</p>
                            </div>
                            <span class="expertise-link-text">See Master Course <i class="fas fa-arrow-right"></i></span>
                        </div>
                    </a>
                </div>
            </div>
        </section>

        <!-- Google & Website Reviews Section -->
        <section class="reviews-section" id="reviews">
            <div class="container">
                <div class="text-center">
                    <span class="section-eyebrow"><i class="fas fa-star"></i> Student Feedback &amp; Ratings</span>
                    <h2 class="section-title-main text-white">Trusted Across <span>Google &amp; Website Reviews</span></h2>
                    <p class="section-lead" style="color:#cbd5e1;">
                        Hear why thousands of learners rate Retechnox highly across Google Reviews, website feedback, and college batches.
                    </p>
                </div>

                <div class="reviews-summary-bar">
                    <div class="rating-score-wrap">
                        <div class="rating-big">4.9 / 5.0</div>
                        <div>
                            <div class="rating-stars" aria-label="5 out of 5 stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <div class="rating-meta">
                                <strong>95% Positive Student Feedback</strong> &bull; Verified across Google &amp; Website Reviews (22,000+ Learners)
                            </div>
                        </div>
                    </div>
                    <a href="https://wa.me/+916238795437?text=Hi%20Retechnox%2C%20I%20would%20like%20to%20join%20an%20upcoming%20batch%20or%20share%20my%20review!" class="btn-about-primary" target="_blank" rel="noopener">
                        <i class="fab fa-whatsapp"></i> Join or Share Review
                    </a>
                </div>

                <div class="reviews-marquee-shell" data-reviews-shell>
                    <button type="button" class="reviews-edge-btn prev" data-reviews-prev aria-label="Scroll reviews backward"><i class="fas fa-chevron-left"></i></button>
                    <div class="reviews-viewport" id="reviewsViewport" tabindex="0" aria-label="Student Google and website reviews">
                        <div class="reviews-track" id="reviewsTrack">
                            <?php foreach ($studentReviews as $rev): ?>
                                <div class="review-card">
                                    <div>
                                        <div class="review-card-top">
                                            <span class="review-source-badge"><i class="<?php echo htmlspecialchars($rev['icon']); ?>"></i> <?php echo htmlspecialchars($rev['source']); ?></span>
                                            <span class="rating-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></span>
                                        </div>
                                        <p class="review-quote">"<?php echo htmlspecialchars($rev['quote']); ?>"</p>
                                    </div>
                                    <div class="review-author">
                                        <div class="review-avatar"><?php echo htmlspecialchars($rev['initials']); ?></div>
                                        <div>
                                            <strong><?php echo htmlspecialchars($rev['name']); ?></strong>
                                            <span><?php echo htmlspecialchars($rev['role']); ?> &bull; <?php echo htmlspecialchars($rev['batch']); ?></span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <button type="button" class="reviews-edge-btn next" data-reviews-next aria-label="Scroll reviews forward"><i class="fas fa-chevron-right"></i></button>
                </div>

                <div class="reviews-google-note">
                    <p><i class="fab fa-google" style="color:#38bdf8;margin-right:6px;"></i> For more reviews, check <strong>Retechnox Google Reviews</strong> directly on Google.</p>
                    <a href="https://www.google.com/search?q=Retechnox+Technologies+LLP+Google+Reviews" target="_blank" rel="noopener" class="btn-google-reviews">
                        <i class="fab fa-google"></i> Check Retechnox Google Reviews <i class="fas fa-external-link-alt" style="font-size:0.75rem;"></i>
                    </a>
                </div>
            </div>
        </section>

        <!-- Social Media Platforms -->
        <section class="social-platforms-section" id="social">
            <div class="container">
                <div class="text-center">
                    <span class="section-eyebrow"><i class="fas fa-share-alt"></i> Official Platforms</span>
                    <h2 class="section-title-main">Follow &amp; Connect With <span>Retechnox</span></h2>
                    <p class="section-lead">
                        Never miss an internship slot, workshop poster, free webinar, or Campus Ambassador opening — stay connected across our official social channels.
                    </p>
                </div>

                <div class="social-cards-grid">
                    <a href="http://www.instagram.com/retechnox" target="_blank" rel="noopener" class="social-platform-card">
                        <div>
                            <div class="social-icon-pill"><i class="fab fa-instagram"></i></div>
                            <h5>Instagram</h5>
                            <div class="social-handle">@retechnox</div>
                            <p>Daily internship calendar drops, workshop reels, student highlights &amp; quick batch announcements.</p>
                        </div>
                        <span class="expertise-link-text">Follow on Instagram <i class="fas fa-arrow-right"></i></span>
                    </a>

                    <a href="http://linkedin.com/company/retechnox-technologies" target="_blank" rel="noopener" class="social-platform-card">
                        <div>
                            <div class="social-icon-pill"><i class="fab fa-linkedin-in"></i></div>
                            <h5>LinkedIn</h5>
                            <div class="social-handle">Retechnox Technologies</div>
                            <p>Tag Retechnox when sharing your verified certificates, network with mentors &amp; showcase your tech milestones.</p>
                        </div>
                        <span class="expertise-link-text">Connect on LinkedIn <i class="fas fa-arrow-right"></i></span>
                    </a>

                    <a href="https://chat.whatsapp.com/FD814OHDdKtD0sqhte3KRT" target="_blank" rel="noopener" class="social-platform-card">
                        <div>
                            <div class="social-icon-pill"><i class="fab fa-whatsapp"></i></div>
                            <h5>WhatsApp Community</h5>
                            <div class="social-handle">Official Student Group</div>
                            <p>Get instant Google Meet links, upcoming event notifications, seat alerts &amp; direct community updates.</p>
                        </div>
                        <span class="expertise-link-text">Join Community <i class="fas fa-arrow-right"></i></span>
                    </a>

                    <a href="https://wa.me/+916238795437" target="_blank" rel="noopener" class="social-platform-card">
                        <div>
                            <div class="social-icon-pill"><i class="fas fa-headset"></i></div>
                            <h5>Student Support Desk</h5>
                            <div class="social-handle">+91 62387 95437 &bull; Retechnox@gmail.com</div>
                            <p>Talk directly to an advisor for batch recommendations, group discounts (10+ students), or college workshops.</p>
                        </div>
                        <span class="expertise-link-text">Message Advisor <i class="fas fa-arrow-right"></i></span>
                    </a>
                </div>
            </div>
        </section>

        <!-- Values Delivered & Associated Institute -->
        <section class="values-section">
            <div class="container">
                <div class="text-center">
                    <span class="section-eyebrow"><i class="fas fa-chart-line"></i> Values Delivered</span>
                    <h2 class="section-title-main">Real Impact Across <span>Student Batches</span></h2>
                </div>

                <div class="values-grid">
                    <?php foreach ($valueCards as $card): ?>
                        <div class="value-card">
                            <img src="<?php echo htmlspecialchars($card['src']); ?>" alt="<?php echo htmlspecialchars($card['caption']); ?>" loading="lazy">
                            <div class="value-card-body">
                                <strong><?php echo htmlspecialchars($card['metric']); ?></strong>
                                <span><?php echo htmlspecialchars($card['label']); ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="associated-band">
                    <h4>Associated Institute</h4>
                    <img src="img/ktupori.png" alt="Associated Institute Logo" loading="lazy">
                </div>
            </div>
        </section>
    </main>

<?php include __DIR__ . '/includes/site_footer.php'; ?>

    <script>
        (function () {
            const prefetched = new Set();
            function prefetchUrl(url) {
                if (!url || prefetched.has(url) || url.indexOf('#') === 0) return;
                try {
                    const resolved = new URL(url, window.location.href);
                    if (resolved.origin !== window.location.origin || resolved.pathname.indexOf('/admin/') !== -1) return;
                    prefetched.add(url);
                    const link = document.createElement('link');
                    link.rel = 'prefetch';
                    link.href = resolved.href;
                    document.head.appendChild(link);
                } catch (e) {}
            }
            const handleIntent = (e) => {
                const a = e.target && e.target.closest ? e.target.closest('a[href]') : null;
                if (a) prefetchUrl(a.getAttribute('href'));
            };
            document.addEventListener('mouseover', handleIntent, { passive: true });
            document.addEventListener('touchstart', handleIntent, { passive: true });
        })();

        document.addEventListener('DOMContentLoaded', function () {
            const shell = document.querySelector('[data-reviews-shell]');
            const viewport = document.getElementById('reviewsViewport');
            const track = document.getElementById('reviewsTrack');
            if (!shell || !viewport || !track || track.children.length === 0) return;

            const origItems = Array.from(track.children);
            const minUnitWidth = Math.max(window.innerWidth * 1.15, 1100);
            while (track.scrollWidth < minUnitWidth) {
                origItems.forEach(item => track.appendChild(item.cloneNode(true)));
            }
            const unitItems = Array.from(track.children);
            const unitCount = unitItems.length;
            for (let copy = 0; copy < 2; copy++) {
                unitItems.forEach(item => track.appendChild(item.cloneNode(true)));
            }

            function getLoopWidth() {
                const first = track.children[0];
                const secondUnit = track.children[unitCount];
                if (first && secondUnit) {
                    const w = secondUnit.offsetLeft - first.offsetLeft;
                    if (w > 0) return w;
                }
                return track.scrollWidth / 3;
            }

            function getItemStep() {
                const first = track.children[0];
                const second = track.children[1];
                if (first && second) {
                    const s = second.offsetLeft - first.offsetLeft;
                    if (s > 0) return s;
                }
                return 340;
            }

            let loopWidth = getLoopWidth();
            let virtualScrollLeft = loopWidth;
            viewport.scrollLeft = virtualScrollLeft;

            const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            let isHoverPaused = false;
            let isDragging = false;
            let isTouchActive = false;
            let pointerActive = false;
            let hasDragged = false;
            let dragStartX = 0;
            let dragStartScroll = 0;
            let manualCooldownUntil = 0;
            let stepAnim = null;
            let scrollSettleTimer = null;

            function wrapPosition() {
                if (loopWidth <= 0) return;
                if (virtualScrollLeft >= loopWidth * 2) {
                    virtualScrollLeft -= loopWidth;
                    viewport.scrollLeft = virtualScrollLeft;
                } else if (virtualScrollLeft < loopWidth * 0.45) {
                    virtualScrollLeft += loopWidth;
                    viewport.scrollLeft = virtualScrollLeft;
                }
            }

            function normalizeIntoCenterBand() {
                if (loopWidth <= 0) return;
                while (virtualScrollLeft >= loopWidth * 1.5) virtualScrollLeft -= loopWidth;
                while (virtualScrollLeft < loopWidth * 0.5) virtualScrollLeft += loopWidth;
                viewport.scrollLeft = virtualScrollLeft;
            }

            function stepBy(direction) {
                loopWidth = getLoopWidth();
                if (loopWidth <= 0) return;
                const remaining = stepAnim ? (stepAnim.targetX - virtualScrollLeft) : 0;
                if (!stepAnim) virtualScrollLeft = viewport.scrollLeft;
                normalizeIntoCenterBand();
                const step = getItemStep();
                const clampedRemaining = Math.max(-step * 3, Math.min(step * 3, remaining));
                const maxSafe = Math.max(0, track.scrollWidth - viewport.clientWidth - 4);
                const targetX = Math.max(4, Math.min(maxSafe, virtualScrollLeft + clampedRemaining + direction * step));
                stepAnim = { startX: virtualScrollLeft, targetX, startTime: performance.now(), duration: 360 };
                manualCooldownUntil = performance.now() + 2000;
            }

            shell.querySelectorAll('[data-reviews-prev]').forEach(btn => btn.addEventListener('click', () => stepBy(-1)));
            shell.querySelectorAll('[data-reviews-next]').forEach(btn => btn.addEventListener('click', () => stepBy(1)));

            viewport.addEventListener('mouseenter', () => { isHoverPaused = true; });
            viewport.addEventListener('mouseleave', () => { isHoverPaused = false; });

            viewport.addEventListener('pointerdown', (e) => {
                if (e.pointerType !== 'mouse' || e.button !== 0) return;
                pointerActive = true;
                hasDragged = false;
                dragStartX = e.clientX;
                dragStartScroll = viewport.scrollLeft;
            });

            window.addEventListener('pointermove', (e) => {
                if (!pointerActive) return;
                const dx = e.clientX - dragStartX;
                if (!hasDragged && Math.abs(dx) > 5) {
                    hasDragged = true;
                    isDragging = true;
                    stepAnim = null;
                    viewport.classList.add('is-dragging');
                }
                if (!isDragging) return;
                let nextX = dragStartScroll - dx;
                if (loopWidth > 0) {
                    if (nextX < loopWidth * 0.35) { dragStartScroll += loopWidth; nextX += loopWidth; }
                    else if (nextX > loopWidth * 1.65) { dragStartScroll -= loopWidth; nextX -= loopWidth; }
                }
                virtualScrollLeft = nextX;
                viewport.scrollLeft = nextX;
            });

            function endDrag() {
                if (!pointerActive) return;
                pointerActive = false;
                if (isDragging) {
                    isDragging = false;
                    viewport.classList.remove('is-dragging');
                    manualCooldownUntil = performance.now() + 2000;
                }
            }
            window.addEventListener('pointerup', endDrag);
            window.addEventListener('pointercancel', endDrag);

            viewport.addEventListener('touchstart', () => { isTouchActive = true; stepAnim = null; clearTimeout(scrollSettleTimer); }, { passive: true });
            viewport.addEventListener('touchend', () => {
                isTouchActive = false;
                manualCooldownUntil = performance.now() + 2000;
                clearTimeout(scrollSettleTimer);
                scrollSettleTimer = setTimeout(() => { virtualScrollLeft = viewport.scrollLeft; wrapPosition(); }, 180);
            }, { passive: true });

            viewport.addEventListener('scroll', () => {
                if (isDragging || stepAnim) return;
                if (Math.abs(viewport.scrollLeft - virtualScrollLeft) > 1.5) {
                    virtualScrollLeft = viewport.scrollLeft;
                    if (!isTouchActive) {
                        clearTimeout(scrollSettleTimer);
                        scrollSettleTimer = setTimeout(wrapPosition, 120);
                    }
                }
            }, { passive: true });

            window.addEventListener('resize', () => { loopWidth = getLoopWidth(); wrapPosition(); });

            let lastTs = performance.now();
            function tick(now) {
                const dt = Math.min(0.05, (now - lastTs) / 1000);
                lastTs = now;
                if (stepAnim) {
                    const t = Math.min(1, (now - stepAnim.startTime) / stepAnim.duration);
                    const eased = 1 - Math.pow(1 - t, 3);
                    virtualScrollLeft = stepAnim.startX + (stepAnim.targetX - stepAnim.startX) * eased;
                    viewport.scrollLeft = virtualScrollLeft;
                    if (t >= 1) { stepAnim = null; wrapPosition(); }
                } else if (!reducedMotion && !isHoverPaused && !isDragging && !isTouchActive && now >= manualCooldownUntil) {
                    virtualScrollLeft += 46 * dt;
                    viewport.scrollLeft = virtualScrollLeft;
                    wrapPosition();
                }
                requestAnimationFrame(tick);
            }
            requestAnimationFrame(tick);
        });
    </script>
</body>

</html>
