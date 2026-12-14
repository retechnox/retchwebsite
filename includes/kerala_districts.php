<?php
/**
 * Kerala 14-District Local SEO & Student Hub Metadata for Retechnox Technologies LLP.
 * Supports canonical district slugs and common city aliases (kochi, calicut, trivandrum).
 */

if (!function_exists('rtxGetKeralaDistricts')) {
    function rtxGetKeralaDistricts(): array
    {
        return [
            'ernakulam' => [
                'name' => 'Ernakulam',
                'alt' => 'Kochi',
                'badge' => 'Primary Offline & Online Hub',
                'region' => 'Central Kerala',
                'modeNote' => 'Offline Campus Batches in Ernakulam + Live Evening Google Meet (After 7 PM)',
                'summary' => 'Join Retechnox Technologies LLP’s flagship offline internship batches in Ernakulam (Kochi) or live evening online sessions with hands-on labs, verified ISO & MSME certificates, and KTU activity points.',
                'highlights' => ['Offline Lab Batches (Batch 1 & Batch 2)', 'Live Online Meet After 7 PM', 'Group 8+ & 10+ College Discounts'],
            ],
            'kozhikode' => [
                'name' => 'Kozhikode',
                'alt' => 'Calicut',
                'badge' => 'Primary Kerala Hub & Online Batches',
                'region' => 'North Kerala (Malabar)',
                'modeNote' => 'Live Online Evening Batches (After 7 PM) + Campus Workshops & Ernakulam Offline Drives',
                'summary' => 'Retechnox Technologies LLP empowers engineering and degree students across Kozhikode (Calicut) with KTU internships, May–June summer cohorts, 1–5 day campus workshops, and ISO & MSME certified tracks.',
                'highlights' => ['KTU Activity Point 3-Certificate Packs', 'After-7 PM Live Google Meet', 'Campus & Department Group Offers'],
            ],
            'thiruvananthapuram' => [
                'name' => 'Thiruvananthapuram',
                'alt' => 'Trivandrum',
                'badge' => 'South Kerala Online & Campus Drives',
                'region' => 'South Kerala',
                'modeNote' => 'Live Interactive Online Internships (After 7 PM) + College Workshop Drives',
                'summary' => 'Students across Thiruvananthapuram (Trivandrum) can join Retechnox’s live practical internships, KTU B.Tech tuitions, and 1–3 month master courses without missing college lectures.',
                'highlights' => ['1-Week to 1-Month KTU Internships', 'Live & Recorded KTU Tuitions', 'Verified Placement Certificates'],
            ],
            'thrissur' => [
                'name' => 'Thrissur',
                'alt' => 'Thrissur',
                'badge' => 'Online Live & Nearby Ernakulam Offline',
                'region' => 'Central Kerala',
                'modeNote' => 'Live Evening Online Batches + Quick Access to Ernakulam Offline Batches',
                'summary' => 'Thrissur engineering students choose Retechnox for practical Full Stack, AI/ML, Cybersecurity, IoT, Robotics, and AutoCAD internships eligible for KTU activity points.',
                'highlights' => ['Evening Google Meet + Ernakulam Access', '18+ Industry Domains', 'Starts From ₹699'],
            ],
            'kottayam' => [
                'name' => 'Kottayam',
                'alt' => 'Kottayam',
                'badge' => 'Online Live & Ernakulam Offline',
                'region' => 'Central Kerala',
                'modeNote' => 'Live Online After 7 PM + Ernakulam Weekend/Holiday Offline Batches',
                'summary' => 'Kottayam B.Tech, BCA, and polytechnic students get hands-on coding, embedded systems, and CAD internships with verified ISO & MSME certificates for semester submissions.',
                'highlights' => ['Zero College-Hour Clash', 'Group Discounts for 8+ Friends', 'Live Project Demos'],
            ],
            'kollam' => [
                'name' => 'Kollam',
                'alt' => 'Kollam',
                'badge' => 'Online Live & Campus Workshops',
                'region' => 'South Kerala',
                'modeNote' => 'Live Interactive Evening Batches + College Seminar & Workshop Programs',
                'summary' => 'Earn KTU activity points and build real projects from Kollam with Retechnox’s mentor-led internships in AI, Data Science, Cybersecurity, Flutter, and Mechanical AutoCAD.',
                'highlights' => ['3-Certificate Combo Options', 'Corporate Expert Mentors', 'May–June & Winter Cohorts'],
            ],
            'palakkad' => [
                'name' => 'Palakkad',
                'alt' => 'Palakkad',
                'badge' => 'Online Live & Campus Drives',
                'region' => 'Central-North Kerala',
                'modeNote' => 'Live Online Google Meet (After 7 PM) + College Group Custom Batches',
                'summary' => 'Palakkad engineering students join Retechnox Technologies LLP for 1-week to 1-month internships, live KTU exam tuitions, and hands-on technical workshops.',
                'highlights' => ['ISO & MSME Recognized Certs', '1–3 Month Master Courses', 'Fast WhatsApp Mentor Support'],
            ],
            'malappuram' => [
                'name' => 'Malappuram',
                'alt' => 'Malappuram',
                'badge' => 'Online Live & North Kerala Reach',
                'region' => 'North Kerala',
                'modeNote' => 'Live Interactive Google Meet After 7 PM + College Group Batches',
                'summary' => 'Students across Malappuram master Python, Full Stack Web, AI Tools, Cybersecurity, and IoT through Retechnox’s affordable, project-first internship tracks.',
                'highlights' => ['Beginner-Friendly Practical Labs', 'Activity Points Eligible', 'Direct WhatsApp Topic Groups'],
            ],
            'kannur' => [
                'name' => 'Kannur',
                'alt' => 'Kannur',
                'badge' => 'Online Live & Campus Workshops',
                'region' => 'North Kerala',
                'modeNote' => 'Live Evening Online Batches (After 7 PM) + Campus Technical Workshops',
                'summary' => 'Kannur college students access Retechnox’s industry-aligned KTU internships, May–June summer batches, and verified certification programs from home or hostel.',
                'highlights' => ['Live Coding & Circuit Demos', 'May–June & Dec–Jan Batches', 'Group Offers for 10+ Students'],
            ],
            'alappuzha' => [
                'name' => 'Alappuzha',
                'alt' => 'Alleppey',
                'badge' => 'Online Live & Nearby Ernakulam Hub',
                'region' => 'South-Central Kerala',
                'modeNote' => 'Live Online After 7 PM + Short Commute to Ernakulam Offline Batches',
                'summary' => 'Alappuzha students can attend either live online evening batches or Ernakulam offline sessions to complete KTU internships and activity point workshops.',
                'highlights' => ['Online + Ernakulam Offline Choice', 'Verified ISO & MSME Certificates', 'Starting ₹699'],
            ],
            'pathanamthitta' => [
                'name' => 'Pathanamthitta',
                'alt' => 'Pathanamthitta',
                'badge' => 'Online Live & Campus Drives',
                'region' => 'South-Central Kerala',
                'modeNote' => 'Live Google Meet Evening Batches + College Group Internships',
                'summary' => 'Pathanamthitta engineering students build portfolio projects in Full Stack, AI/ML, AutoCAD, and Robotics with verified Retechnox certificates.',
                'highlights' => ['Flexible After-College Timings', 'KTU Activity Points Ready', '18+ Engineering Tracks'],
            ],
            'idukki' => [
                'name' => 'Idukki',
                'alt' => 'Idukki',
                'badge' => 'Online Live & Ernakulam Offline',
                'region' => 'High Range / Central Kerala',
                'modeNote' => 'Live Evening Google Meet + Ernakulam Offline Batch Access',
                'summary' => 'Idukki campus students never have to travel far for quality training — join Retechnox live online internships, KTU tuitions, and verified workshops seamlessly.',
                'highlights' => ['100% Live Interactive Meet', 'Recorded Tuition Support', 'ISO & MSME Certified'],
            ],
            'wayanad' => [
                'name' => 'Wayanad',
                'alt' => 'Wayanad',
                'badge' => 'Online Live & Campus Programs',
                'region' => 'North-East Kerala',
                'modeNote' => 'Live Online Batches After 7 PM + Custom College Group Workshops',
                'summary' => 'Wayanad engineering and degree students gain industry exposure across AI, Cybersecurity, Full Stack, IoT, and AutoCAD with Retechnox verified certifications.',
                'highlights' => ['Live Mentor Q&A', 'Hostel-Friendly Evening Slots', 'Group Fee Discounts'],
            ],
            'kasaragod' => [
                'name' => 'Kasaragod',
                'alt' => 'Kasaragod',
                'badge' => 'Online Live & North Kerala Reach',
                'region' => 'Northernmost Kerala',
                'modeNote' => 'Live Online Evening Internships (After 7 PM) + Verified Digital Certificates',
                'summary' => 'Kasaragod students join Retechnox Technologies LLP online internships, KTU live tuitions, and 1–3 month master courses to earn verified certificates and placement skills.',
                'highlights' => ['Pan-Kerala Live Google Meet', 'KTU Activity Points Eligible', 'Starts From ₹699'],
            ],
        ];
    }
}

if (!function_exists('rtxResolveKeralaDistrict')) {
    function rtxResolveKeralaDistrict(string $rawSlug): ?array
    {
        $slug = strtolower(trim($rawSlug));
        $aliases = [
            'kochi' => 'ernakulam',
            'cochin' => 'ernakulam',
            'calicut' => 'kozhikode',
            'trivandrum' => 'thiruvananthapuram',
            'alleppey' => 'alappuzha',
            'trichur' => 'thrissur',
            'palghat' => 'palakkad',
            'cannanore' => 'kannur',
            'quilon' => 'kollam',
        ];
        if (isset($aliases[$slug])) {
            $slug = $aliases[$slug];
        }
        $all = rtxGetKeralaDistricts();
        if (!isset($all[$slug])) {
            return null;
        }
        return ['slug' => $slug] + $all[$slug];
    }
}
