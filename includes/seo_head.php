<?php
/**
 * Shared SEO, Open Graph, Twitter Card, and JSON-LD Structured Data renderer
 * for Retechnox Technologies LLP (`https://retechnox.in`).
 */

if (!function_exists('rtxSeoBaseUrl')) {
    function rtxSeoBaseUrl(): string
    {
        return 'https://retechnox.in';
    }
}

if (!function_exists('rtxDefaultFaqs')) {
    function rtxDefaultFaqs(): array
    {
        return [
            [
                'q' => 'Which is a trusted ISO certified and MSME registered company for KTU internships in Kerala?',
                'a' => 'Retechnox Technologies LLP is an ISO Certified, IAF Accredited, and Govt. MSME Registered engineering training organization based in Ernakulam, Kerala, trusted by 22,000+ students across India with 18,700+ verified certificates issued.'
            ],
            [
                'q' => 'Can I earn KTU Activity Points with Retechnox internships and workshops?',
                'a' => 'Yes. Retechnox offers 1-week to 1-month internships, 1 to 5-day hands-on workshops, and 3-certificate combo tracks (Internship + Workshop + Quiz) with ISO & MSME verified certificates eligible for KTU B.Tech / university activity points and semester submissions.'
            ],
            [
                'q' => 'Does Retechnox conduct May–June summer internships as well as winter batches?',
                'a' => 'Yes. Retechnox conducts scheduled Online (live after 7:00 PM via Google Meet) and Offline (Ernakulam & campus drives) internships during May–June summer breaks, December–January winter slots, and semester-friendly evening cohorts.'
            ],
            [
                'q' => 'What technology courses and internship domains does Retechnox provide?',
                'a' => 'Retechnox provides 18+ industry tracks including Full Stack Development, MERN Stack, Python & C Programming, Artificial Intelligence, Machine Learning, Data Science, Cybersecurity & Ethical Hacking, Flutter App Development, AutoCAD & BIM, IoT, Embedded Systems, Robotics, 3D Game Development, AR/VR, UI/UX Design, and Graphic Design.'
            ],
            [
                'q' => 'Are Retechnox certificates valuable for placements and resumes?',
                'a' => 'Yes. Every program emphasizes live hands-on projects rather than theory slides, and issues verifiable ISO & MSME recognized certificates (starting from ₹699 with discounts for college groups of 8–10+ students).'
            ],
            [
                'q' => 'Does Retechnox also offer KTU live tuitions and long-term master courses?',
                'a' => 'Yes. Along with internships and 1–5 day workshops, Retechnox runs 400+ focused live & recorded KTU tuition batches for exam preparation and 1–3 month career Master Courses with dedicated mentorship and placement guidance.'
            ],
        ];
    }
}

if (!function_exists('rtxOrganizationSchema')) {
    function rtxOrganizationSchema(string $baseUrl = 'https://retechnox.in'): array
    {
        return [
            '@type' => ['EducationalOrganization', 'Organization'],
            '@id' => $baseUrl . '/#organization',
            'name' => 'Retechnox Technologies LLP',
            'alternateName' => ['Retechnox', 'RTX', 'Retechnox Technologies'],
            'url' => $baseUrl . '/',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => $baseUrl . '/img/rtx.png',
            ],
            'image' => $baseUrl . '/img/hero_clear_internships.jpg',
            'description' => 'ISO Certified, IAF Accredited & Govt. MSME Registered technology training institute in Ernakulam, Kerala offering KTU internships, May–June summer & winter batches, KTU activity point workshops, live & recorded tuitions, and 1–3 month master courses across 18+ engineering domains.',
            'email' => 'Retechnox@gmail.com',
            'telephone' => '+91-6238795437',
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => 'Ernakulam',
                'addressRegion' => 'Kerala',
                'addressCountry' => 'IN',
            ],
            'areaServed' => [
                ['@type' => 'City', 'name' => 'Ernakulam'],
                ['@type' => 'City', 'name' => 'Kochi'],
                ['@type' => 'City', 'name' => 'Kozhikode'],
                ['@type' => 'City', 'name' => 'Calicut'],
                ['@type' => 'AdministrativeArea', 'name' => 'Thiruvananthapuram'],
                ['@type' => 'AdministrativeArea', 'name' => 'Thrissur'],
                ['@type' => 'AdministrativeArea', 'name' => 'Kottayam'],
                ['@type' => 'AdministrativeArea', 'name' => 'Kollam'],
                ['@type' => 'AdministrativeArea', 'name' => 'Palakkad'],
                ['@type' => 'AdministrativeArea', 'name' => 'Malappuram'],
                ['@type' => 'AdministrativeArea', 'name' => 'Kannur'],
                ['@type' => 'AdministrativeArea', 'name' => 'Alappuzha'],
                ['@type' => 'AdministrativeArea', 'name' => 'Pathanamthitta'],
                ['@type' => 'AdministrativeArea', 'name' => 'Idukki'],
                ['@type' => 'AdministrativeArea', 'name' => 'Wayanad'],
                ['@type' => 'AdministrativeArea', 'name' => 'Kasaragod'],
                ['@type' => 'State', 'name' => 'Kerala'],
                ['@type' => 'Country', 'name' => 'India'],
            ],
            'sameAs' => [
                'https://www.instagram.com/retechnox',
                'https://www.linkedin.com/company/retechnox-technologies',
            ],
            'knowsAbout' => [
                'KTU Internship',
                'KTU Activity Points',
                'May June Summer Internships',
                'Online and Offline Engineering Internships',
                'Full Stack Web Development',
                'Artificial Intelligence and Machine Learning',
                'Cybersecurity and Ethical Hacking',
                'Data Science and Python Programming',
                'IoT, Robotics and Embedded Systems',
                'AutoCAD and BIM',
                'UI/UX Design and Flutter App Development',
                'KTU Live and Recorded Tuitions',
            ],
            'hasCredential' => [
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'credentialCategory' => 'certification',
                    'name' => 'ISO Certified & IAF Accredited Training Organization',
                ],
                [
                    '@type' => 'EducationalOccupationalCredential',
                    'credentialCategory' => 'registration',
                    'name' => 'Government of India MSME Registered Enterprise',
                ],
            ],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => '+91-6238795437',
                'contactType' => 'admissions and student support',
                'email' => 'Retechnox@gmail.com',
                'areaServed' => 'IN',
                'availableLanguage' => ['English', 'Malayalam'],
            ],
        ];
    }
}

if (!function_exists('rtxRenderSeoHead')) {
    /**
     * Outputs SEO meta tags, canonical URL, Open Graph, Twitter Card, and JSON-LD @graph.
     */
    function rtxRenderSeoHead(array $opts): void
    {
        $baseUrl = rtxSeoBaseUrl();
        $title = trim((string)($opts['title'] ?? 'Retechnox Technologies LLP | KTU Internships, Courses & Activity Points'));
        $description = trim((string)($opts['description'] ?? 'ISO Certified & MSME Registered company offering KTU internships, May–June summer batches, valuable certifications for activity points, workshops, tuitions & master courses in Kerala & online across India.'));
        $keywords = trim((string)($opts['keywords'] ?? 'Retechnox, Retechnox Technologies LLP, KTU internship, internship, KTU activity points, activity points, courses, leading course providers, May June internships, valuable certification, ISO certified company, MSME registered, Ernakulam internship, Kerala internship, KTU tuition, technical workshops'));
        $canonical = trim((string)($opts['canonical'] ?? ($baseUrl . '/')));
        $ogImage = trim((string)($opts['ogImage'] ?? ($baseUrl . '/img/hero_clear_internships.jpg')));
        $ogType = trim((string)($opts['ogType'] ?? 'website'));
        $robots = trim((string)($opts['robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1'));
        $breadcrumbs = is_array($opts['breadcrumbs'] ?? null) ? $opts['breadcrumbs'] : [];
        $extraGraph = is_array($opts['extraGraph'] ?? null) ? $opts['extraGraph'] : [];
        $includeWebsite = !empty($opts['includeWebsite']);
        $includeFaqs = !empty($opts['includeFaqs']);

        $e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
        ?>
    <title><?php echo $e($title); ?></title>
    <meta name="description" content="<?php echo $e($description); ?>">
    <meta name="keywords" content="<?php echo $e($keywords); ?>">
    <meta name="author" content="Retechnox Technologies LLP">
    <meta name="robots" content="<?php echo $e($robots); ?>">
    <meta name="googlebot" content="<?php echo $e($robots); ?>">
    <meta name="bingbot" content="<?php echo $e($robots); ?>">
    <link rel="canonical" href="<?php echo $e($canonical); ?>">

    <!-- Open Graph / Social Sharing -->
    <meta property="og:locale" content="en_IN">
    <meta property="og:type" content="<?php echo $e($ogType); ?>">
    <meta property="og:site_name" content="Retechnox Technologies LLP">
    <meta property="og:title" content="<?php echo $e($title); ?>">
    <meta property="og:description" content="<?php echo $e($description); ?>">
    <meta property="og:url" content="<?php echo $e($canonical); ?>">
    <meta property="og:image" content="<?php echo $e($ogImage); ?>">
    <meta property="og:image:alt" content="<?php echo $e($title); ?>">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo $e($title); ?>">
    <meta name="twitter:description" content="<?php echo $e($description); ?>">
    <meta name="twitter:image" content="<?php echo $e($ogImage); ?>">

    <!-- Favicons & App Icons -->
    <link rel="icon" type="image/png" sizes="96x96" href="img/favicon-96.png?v=2">
    <link rel="icon" type="image/png" sizes="48x48" href="img/favicon-48.png?v=2">
    <link rel="icon" type="image/x-icon" href="favicon.ico?v=2">
    <link rel="apple-touch-icon" sizes="180x180" href="img/apple-touch-icon.png?v=2">
<?php
        $graph = [rtxOrganizationSchema($baseUrl)];

        if ($includeWebsite) {
            $graph[] = [
                '@type' => 'WebSite',
                '@id' => $baseUrl . '/#website',
                'url' => $baseUrl . '/',
                'name' => 'Retechnox Technologies LLP',
                'alternateName' => 'Retechnox',
                'publisher' => ['@id' => $baseUrl . '/#organization'],
                'inLanguage' => 'en-IN',
                'potentialAction' => [
                    '@type' => 'SearchAction',
                    'target' => [
                        '@type' => 'EntryPoint',
                        'urlTemplate' => $baseUrl . '/all_internship.php?q={search_term_string}',
                    ],
                    'query-input' => 'required name=search_term_string',
                ],
            ];
            $navLinks = [
                ['Internships & May–June Batches', $baseUrl . '/all_internship.php'],
                ['Kerala Districts (Ernakulam & Kozhikode)', $baseUrl . '/kerala-internships'],
                ['Upcoming Batch Dates & Timers', $baseUrl . '/event-dec2026'],
                ['1–3 Month Master Courses', $baseUrl . '/master.php'],
                ['Workshops & KTU Activity Events', $baseUrl . '/all_work.php'],
                ['KTU Live & Recorded Tuitions', $baseUrl . '/all_tut.php'],
                ['About Retechnox (ISO & MSME)', $baseUrl . '/about.php'],
                ['Register Now', $baseUrl . '/internship_register.php'],
            ];
            foreach ($navLinks as $nl) {
                $graph[] = [
                    '@type' => 'SiteNavigationElement',
                    'name' => $nl[0],
                    'url' => $nl[1],
                ];
            }
        }

        if (!empty($breadcrumbs)) {
            $itemList = [];
            foreach (array_values($breadcrumbs) as $idx => $bc) {
                $itemList[] = [
                    '@type' => 'ListItem',
                    'position' => $idx + 1,
                    'name' => (string)($bc['name'] ?? ''),
                    'item' => (string)($bc['url'] ?? ($baseUrl . '/')),
                ];
            }
            $graph[] = [
                '@type' => 'BreadcrumbList',
                'itemListElement' => $itemList,
            ];
        }

        if ($includeFaqs) {
            $faqs = is_array($opts['faqs'] ?? null) ? $opts['faqs'] : rtxDefaultFaqs();
            $mainEntity = [];
            foreach ($faqs as $f) {
                $mainEntity[] = [
                    '@type' => 'Question',
                    'name' => (string)$f['q'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => (string)$f['a'],
                    ],
                ];
            }
            $graph[] = [
                '@type' => 'FAQPage',
                'mainEntity' => $mainEntity,
            ];
        }

        foreach ($extraGraph as $node) {
            if (is_array($node) && !empty($node)) {
                $graph[] = $node;
            }
        }

        $jsonLd = json_encode([
            '@context' => 'https://schema.org',
            '@graph' => $graph,
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        if ($jsonLd !== false) {
            echo '    <script type="application/ld+json">' . $jsonLd . "</script>\n";
        }
    }
}
