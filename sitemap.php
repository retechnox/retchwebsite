<?php
/**
 * Dynamic XML Sitemap served at /sitemap.xml via .htaccess rewrite.
 */
header('Content-Type: application/xml; charset=UTF-8');
header('X-Robots-Tag: noindex');

$base = 'https://retechnox.in';
$today = gmdate('Y-m-d');

$urls = [
    ['loc' => $base . '/', 'changefreq' => 'daily', 'priority' => '1.0'],
    ['loc' => $base . '/event-dec2026', 'changefreq' => 'daily', 'priority' => '0.95'],
    ['loc' => $base . '/summer-internship-2027', 'changefreq' => 'daily', 'priority' => '0.95'],
    ['loc' => $base . '/all_internship.php', 'changefreq' => 'daily', 'priority' => '0.95'],
    ['loc' => $base . '/all_work.php', 'changefreq' => 'weekly', 'priority' => '0.85'],
    ['loc' => $base . '/all_tut.php', 'changefreq' => 'weekly', 'priority' => '0.85'],
    ['loc' => $base . '/master.php', 'changefreq' => 'weekly', 'priority' => '0.85'],
    ['loc' => $base . '/about.php', 'changefreq' => 'monthly', 'priority' => '0.80'],
    ['loc' => $base . '/brochure', 'changefreq' => 'weekly', 'priority' => '0.80'],
    ['loc' => $base . '/kerala-internships', 'changefreq' => 'weekly', 'priority' => '0.90'],
    ['loc' => $base . '/internship_register.php', 'changefreq' => 'daily', 'priority' => '0.80'],
    ['loc' => $base . '/llms.txt', 'changefreq' => 'weekly', 'priority' => '0.60'],
];

require_once __DIR__ . '/includes/kerala_districts.php';
foreach (rtxGetKeralaDistricts() as $dSlug => $dInfo) {
    $prio = in_array($dSlug, ['ernakulam', 'kozhikode'], true) ? '0.90' : '0.82';
    $urls[] = [
        'loc' => $base . '/internship-in-' . $dSlug,
        'changefreq' => 'weekly',
        'priority' => $prio,
    ];
}

try {
    require_once __DIR__ . '/includes/data_cache.php';
    $bundle = rtxCacheGet('reg_public_bundle', 86400);
    if ($bundle !== null && !empty($bundle['topics'])) {
        foreach ($bundle['topics'] as $tp) {
            $tid = (int)($tp['id'] ?? 0);
            if ($tid > 0) {
                $urls[] = [
                    'loc' => $base . '/internship_register.php?topic_id=' . $tid,
                    'changefreq' => 'daily',
                    'priority' => '0.75',
                ];
            }
        }
    } elseif (getenv('DB_HOST')) {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
            getenv('DB_HOST'),
            getenv('DB_PORT') ?: '3306',
            getenv('DB_DATABASE') ?: ''
        );
        $pdo = new PDO($dsn, (string)getenv('DB_USERNAME'), (string)getenv('DB_PASSWORD'), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 3,
        ]);
        $rows = $pdo->query('SELECT id FROM reg_topics ORDER BY sort_order ASC, id ASC')->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as $tp) {
            $tid = (int)($tp['id'] ?? 0);
            if ($tid > 0) {
                $urls[] = [
                    'loc' => $base . '/internship_register.php?topic_id=' . $tid,
                    'changefreq' => 'daily',
                    'priority' => '0.75',
                ];
            }
        }
    }
} catch (Throwable $e) {
    // Fallback cleanly to core URLs when DB is unavailable
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
    echo "    <lastmod>{$today}</lastmod>\n";
    echo '    <changefreq>' . htmlspecialchars($u['changefreq'], ENT_XML1, 'UTF-8') . "</changefreq>\n";
    echo '    <priority>' . htmlspecialchars($u['priority'], ENT_XML1, 'UTF-8') . "</priority>\n";
    echo "  </url>\n";
}
echo "</urlset>\n";
