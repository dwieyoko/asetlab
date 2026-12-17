<?php
/**
 * AsetLab Platform - Dynamic XML Sitemap Generator
 * Di-rewrite dari /sitemap.xml melalui public/.htaccess
 */
define('SKIP_JSON_HEADER', true);
header('Content-Type: application/xml; charset=UTF-8');

$appUrl = 'https://asetlab.web.id';
$staticUrls = [
    ['loc' => $appUrl . '/', 'changefreq' => 'weekly', 'priority' => '1.0'],
    ['loc' => $appUrl . '/produk', 'changefreq' => 'daily', 'priority' => '0.9'],
    ['loc' => $appUrl . '/portofolio', 'changefreq' => 'monthly', 'priority' => '0.7'],
    ['loc' => $appUrl . '/lisensi', 'changefreq' => 'monthly', 'priority' => '0.5'],
];

$productUrls = [];
if (file_exists(__DIR__ . '/secrets.php')) {
    try {
        require_once __DIR__ . '/config.php';
        $appUrl = APP_URL;
        $staticUrls = [
            ['loc' => $appUrl . '/', 'changefreq' => 'weekly', 'priority' => '1.0'],
            ['loc' => $appUrl . '/produk', 'changefreq' => 'daily', 'priority' => '0.9'],
            ['loc' => $appUrl . '/portofolio', 'changefreq' => 'monthly', 'priority' => '0.7'],
            ['loc' => $appUrl . '/lisensi', 'changefreq' => 'monthly', 'priority' => '0.5'],
        ];

        $stmt = $pdo->query("SELECT id, slug, updated_at, created_at FROM products WHERE status = 'Live' ORDER BY updated_at DESC");
        if ($stmt) {
            foreach ($stmt->fetchAll() as $row) {
                $slugOrId = $row['slug'] ?: $row['id'];
                $dt = $row['updated_at'] ?: $row['created_at'];
                $productUrls[] = [
                    'loc'        => $appUrl . '/produk/' . rawurlencode((string) $slugOrId),
                    'lastmod'    => $dt ? date('Y-m-d', strtotime((string) $dt)) : null,
                    'changefreq' => 'weekly',
                    'priority'   => '0.8',
                ];
            }
        }
    } catch (Throwable $e) {
        // Fallback ke URL statis saja jika DB tidak tersedia
    }
}

echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
echo "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";

foreach (array_merge($staticUrls, $productUrls) as $u) {
    $loc = htmlspecialchars((string) $u['loc'], ENT_QUOTES, 'UTF-8');
    echo "  <url>\n";
    echo "    <loc>{$loc}</loc>\n";
    if (!empty($u['lastmod'])) {
        echo '    <lastmod>' . htmlspecialchars((string) $u['lastmod'], ENT_QUOTES, 'UTF-8') . "</lastmod>\n";
    }
    echo "    <changefreq>{$u['changefreq']}</changefreq>\n";
    echo "    <priority>{$u['priority']}</priority>\n";
    echo "  </url>\n";
}

echo "</urlset>\n";
