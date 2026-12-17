<?php
/**
 * AsetLab Platform - Dynamic Open Graph & SEO Meta Injector for /produk/:slug
 * Menyuntikkan <title>, meta description, og:*, dan JSON-LD Product ke HTML SPA
 * sehingga tautan yang dibagikan di WhatsApp/Telegram/sosmed dan bot crawler
 * menampilkan pratinjau produk asli.
 */
define('SKIP_JSON_HEADER', true);
header('Content-Type: text/html; charset=UTF-8');

$rootIndex = dirname(__DIR__) . '/index.html';
if (!is_file($rootIndex)) {
    http_response_code(404);
    echo 'Not Found';
    exit;
}

$html = file_get_contents($rootIndex);
if ($html === false) {
    http_response_code(500);
    exit;
}

$slug = trim((string) ($_GET['slug'] ?? ''));
if ($slug === '' || !file_exists(__DIR__ . '/secrets.php')) {
    echo $html;
    exit;
}

try {
    require_once __DIR__ . '/config.php';

    if (str_starts_with($slug, 'PROD-')) {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND status = 'Live' LIMIT 1");
    } else {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE slug = ? AND status = 'Live' LIMIT 1");
    }
    $stmt->execute([$slug]);
    $product = $stmt->fetch();

    if (!$product) {
        echo $html;
        exit;
    }

    $title       = htmlspecialchars((string) $product['title'] . ' — asetlab.id', ENT_QUOTES, 'UTF-8');
    $descRaw     = trim((string) ($product['description'] ?? ''));
    $desc        = htmlspecialchars($descRaw !== '' ? mb_substr($descRaw, 0, 160) : ((string) $product['title'] . ' — Produk digital siap unduh di asetlab.id'), ENT_QUOTES, 'UTF-8');
    $productUrl  = htmlspecialchars(APP_URL . '/produk/' . rawurlencode((string) ($product['slug'] ?: $product['id'])), ENT_QUOTES, 'UTF-8');

    $imageRaw = trim((string) ($product['image'] ?? ''));
    if ($imageRaw !== '' && str_starts_with($imageRaw, '/')) {
        $imageRaw = APP_URL . $imageRaw;
    }
    $imageTag = $imageRaw !== ''
        ? '<meta property="og:image" content="' . htmlspecialchars($imageRaw, ENT_QUOTES, 'UTF-8') . '" />' . "\n    "
          . '<meta name="twitter:image" content="' . htmlspecialchars($imageRaw, ENT_QUOTES, 'UTF-8') . '" />'
        : '';

    $priceVal     = (float) ($product['price'] ?? 0);
    $availability = !empty($product['file_path']) ? 'https://schema.org/InStock' : 'https://schema.org/PreOrder';
    $jsonLd       = json_encode([
        '@context'    => 'https://schema.org',
        '@type'       => 'Product',
        'name'        => $product['title'],
        'description' => $descRaw !== '' ? $descRaw : $product['title'],
        'sku'         => $product['sku'],
        'category'    => $product['category'],
        'image'       => $imageRaw !== '' ? $imageRaw : null,
        'offers'      => [
            '@type'         => 'Offer',
            'priceCurrency' => 'IDR',
            'price'         => $priceVal,
            'availability'  => $availability,
            'url'           => APP_URL . '/produk/' . rawurlencode((string) ($product['slug'] ?: $product['id'])),
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

    $html = preg_replace('/<title>.*?<\/title>/is', '<title>' . $title . '</title>', $html, 1);
    $html = preg_replace('/<meta\s+name="description"\s+content="[^"]*"\s*\/?>/i', '<meta name="description" content="' . $desc . '" />', $html, 1);
    $html = preg_replace('/<link\s+rel="canonical"\s+href="[^"]*"\s*\/?>/i', '<link rel="canonical" href="' . $productUrl . '" />', $html, 1);
    $html = preg_replace('/<meta\s+property="og:title"\s+content="[^"]*"\s*\/?>/i', '<meta property="og:title" content="' . $title . '" />', $html, 1);
    $html = preg_replace('/<meta\s+property="og:description"\s+content="[^"]*"\s*\/?>/i', '<meta property="og:description" content="' . $desc . '" />', $html, 1);
    $html = preg_replace('/<meta\s+property="og:url"\s+content="[^"]*"\s*\/?>/i', '<meta property="og:url" content="' . $productUrl . '" />', $html, 1);
    $html = preg_replace('/<meta\s+name="twitter:title"\s+content="[^"]*"\s*\/?>/i', '<meta name="twitter:title" content="' . $title . '" />', $html, 1);
    $html = preg_replace('/<meta\s+name="twitter:description"\s+content="[^"]*"\s*\/?>/i', '<meta name="twitter:description" content="' . $desc . '" />', $html, 1);

    $extraHead = ($imageTag !== '' ? "    {$imageTag}\n" : '')
        . '    <script type="application/ld+json" id="product-jsonld">' . $jsonLd . "</script>\n  </head>";
    $html = str_replace('</head>', $extraHead, $html);

    echo $html;
} catch (Throwable $e) {
    echo $html;
}
