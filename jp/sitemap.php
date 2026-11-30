<?php

/**
 * نقشهٔ سایت بخش ژاپنی — با .htaccess در آدرس /jp/sitemap.xml سرو می‌شود.
 * برای هر صفحه هم نسخهٔ فارسی و هم نسخهٔ انگلیسی (?lang=en) فهرست می‌شود.
 */

require_once __DIR__ . '/seo.php';

header('Content-Type: application/xml; charset=UTF-8');

/* مسیر صفحه => [priority, changefreq] */
$pages = [
    ''                     => ['1.0', 'weekly'],
    'hiragana.php'         => ['0.9', 'weekly'],
    'katakana.php'         => ['0.9', 'weekly'],
    'kanji.php'            => ['0.9', 'weekly'],
    'words.php'            => ['0.9', 'weekly'],
    'grammar.php'          => ['0.9', 'weekly'],
    'podcasts.php'         => ['0.8', 'weekly'],
    'hiragana_summary.php' => ['0.6', 'monthly'],
    'katakana_summary.php' => ['0.6', 'monthly'],
];

echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"', "\n";
echo '        xmlns:xhtml="http://www.w3.org/1999/xhtml">', "\n";

foreach ($pages as $path => $meta) {
    $file = $path === '' ? 'index.php' : $path;
    $time = @filemtime(__DIR__ . '/' . $file) ?: time();

    /* همان سه نسخه‌ای که seo_head با تگ hreflang اعلام می‌کند */
    $alternates = [
        'fa'        => seo_url($path),
        'en'        => seo_url($path) . '?lang=en',
        'x-default' => seo_url($path),
    ];

    /* هر نسخهٔ زبانی یک <url> جدا می‌گیرد و هر کدام همهٔ نسخه‌ها را معرفی می‌کند؛
       وگرنه نسخهٔ انگلیسی فقط به‌عنوان hreflang داخل رکورد فارسی دیده می‌شود. */
    foreach (['fa' => $alternates['fa'], 'en' => $alternates['en']] as $loc) {
        echo '  <url>', "\n";
        echo '    <loc>', seo_e($loc), '</loc>', "\n";
        foreach ($alternates as $hreflang => $href) {
            echo '    <xhtml:link rel="alternate" hreflang="', $hreflang, '" href="', seo_e($href), '"/>', "\n";
        }
        echo '    <lastmod>', date('Y-m-d', $time), '</lastmod>', "\n";
        echo '    <changefreq>', $meta[1], '</changefreq>', "\n";
        echo '    <priority>', $meta[0], '</priority>', "\n";
        echo '  </url>', "\n";
    }
}

echo '</urlset>', "\n";
