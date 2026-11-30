<?php

/**
 * sitemap.xml سایت اصلی — با .htaccess به همین فایل وصل می‌شود.
 * نقشهٔ سایت /jp جداست: /jp/sitemap.xml
 */

require_once __DIR__ . '/seo.php';

header('Content-Type: application/xml; charset=UTF-8');

/* مسیر => [priority, changefreq] — صفحهٔ اصلی سه نسخهٔ زبانی دارد */
$pages = [
    ''         => ['1.0', 'weekly'],
    '?lang=en' => ['0.8', 'weekly'],
    '?lang=fa' => ['0.8', 'weekly'],
];

/* آخرین تغییر محتوا: هر کدام از فایل‌های متن یا قالب که تازه‌تر باشد */
$lastmod = max(
    @filemtime(__DIR__ . '/index.php') ?: time(),
    @filemtime(__DIR__ . '/lang.php') ?: time()
);

$alternates = [
    'ja'        => mks_lang_url('ja'),
    'en'        => mks_lang_url('en'),
    'fa'        => mks_lang_url('fa'),
    'x-default' => mks_url(''),
];

echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"', "\n";
echo '        xmlns:xhtml="http://www.w3.org/1999/xhtml">', "\n";

foreach ($pages as $path => $meta) {
    echo '  <url>', "\n";
    echo '    <loc>', mks_e(mks_url($path)), '</loc>', "\n";
    foreach ($alternates as $hreflang => $href) {
        echo '    <xhtml:link rel="alternate" hreflang="', $hreflang, '" href="', mks_e($href), '"/>', "\n";
    }
    echo '    <lastmod>', date('Y-m-d', $lastmod), '</lastmod>', "\n";
    echo '    <changefreq>', $meta[1], '</changefreq>', "\n";
    echo '    <priority>', $meta[0], '</priority>', "\n";
    echo '  </url>', "\n";
}

echo '</urlset>', "\n";
