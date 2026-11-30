<?php

/**
 * seo.php — سئوی مشترک صفحه‌های سایت اصلی (mahdikarimian.ir)
 *
 * زیرشاخهٔ /jp سئوی جداگانهٔ خودش را دارد (jp/seo.php) و این فایل به آن کاری ندارد.
 *
 * آدرس پایه همان دامنهٔ رسمی و بدون www است؛ canonical، hreflang، Open Graph،
 * دادهٔ ساختاریافته و sitemap همه از همین یک خط ساخته می‌شوند. اگر دامنه عوض شد
 * فقط همین خط را تغییر دهید.
 */

if (!defined('MKS_BASE_URL')) {
    define('MKS_BASE_URL', 'https://mahdikarimian.ir');
}

if (!defined('MKS_PERSON_ID')) {
    define('MKS_PERSON_ID', MKS_BASE_URL . '/#person');
}

/** آدرس کامل یک مسیر از سایت */
function mks_url(string $path = ''): string
{
    $base = rtrim(MKS_BASE_URL, '/');

    if ($path === '') {
        return $base . '/';
    }
    if ($path[0] === '?') {
        return $base . '/' . $path;
    }

    return $base . '/' . ltrim($path, '/');
}

/** خروجی امن برای متن‌های داخل attribute */
function mks_e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * آدرس هر نسخهٔ زبانی صفحهٔ اصلی.
 *
 * زبان پیش‌فرض (ژاپنی) آدرس بدون پارامتر دارد تا با canonical ریشه یکی باشد؛
 * انگلیسی و فارسی با ?lang= آدرس یکتای خودشان را می‌گیرند و ایندکس می‌شوند.
 */
function mks_lang_url(string $code): string
{
    return $code === 'ja' ? mks_url('') : mks_url('') . '?lang=' . rawurlencode($code);
}

/** زبان و جهت صفحه برای تگ <html> و دادهٔ ساختاریافته */
function mks_lang_meta(string $code): array
{
    $map = [
        'ja' => ['locale' => 'ja_JP', 'schema' => 'ja', 'dir' => 'ltr'],
        'en' => ['locale' => 'en_US', 'schema' => 'en', 'dir' => 'ltr'],
        'fa' => ['locale' => 'fa_IR', 'schema' => 'fa', 'dir' => 'rtl'],
    ];

    return $map[$code] ?? $map['ja'];
}

/**
 * چاپ تگ‌های سئوی صفحه در <head>.
 *
 * $o = [
 *   'title'       => عنوان صفحه (الزامی),
 *   'description' => توضیحات متا (الزامی),
 *   'lang'        => ja | en | fa,
 *   'path'        => مسیر نسبی صفحه مثل 'wish.php' (صفحهٔ اصلی خالی),
 *   'canonical'   => آدرس کامل canonical؛ اگر داده نشود از path ساخته می‌شود,
 *   'pageType'    => نوع صفحهٔ schema.org مثل ProfilePage یا WebPage,
 *   'type'        => og:type ('website' یا 'profile'),
 *   'robots'      => برای صفحه‌های کم‌محتوا مثل 'noindex, follow',
 *   'image'       => تصویر اشتراک‌گذاری (مسیر نسبی یا آدرس کامل),
 *   'imageWidth'  => عرض تصویر,
 *   'imageHeight' => ارتفاع تصویر,
 *   'hreflang'    => true فقط در صفحهٔ اصلی که نسخهٔ چندزبانه دارد,
 *   'site'        => true فقط در صفحهٔ اصلی (WebSite + SearchAction),
 *   'jsonld'      => یک یا چند موجودیت schema.org مخصوص همین صفحه,
 * ];
 */
function mks_head(array $o): void
{
    $home   = mks_url('');
    $lang   = (string) ($o['lang'] ?? 'ja');
    $meta   = mks_lang_meta($lang);
    $title  = (string) ($o['title'] ?? 'Mahdi Karimian');
    $desc   = (string) ($o['description'] ?? '');
    $path   = (string) ($o['path'] ?? '');
    $url    = (string) ($o['canonical'] ?? mks_url($path));
    $type   = (string) ($o['type'] ?? 'website');
    $page   = (string) ($o['pageType'] ?? 'WebPage');
    $robots = (string) ($o['robots'] ?? '');

    $image = (string) ($o['image'] ?? 'pic/og-image.png');
    if (preg_match('#^https?://#i', $image) !== 1) {
        $image = mks_url($image);
    }
    $imgW = (int) ($o['imageWidth'] ?? 1200);
    $imgH = (int) ($o['imageHeight'] ?? 630);
    $imgType = preg_match('/\.jpe?g$/i', $image) === 1 ? 'image/jpeg' : 'image/png';

    $lines   = [];
    $lines[] = '<title>' . mks_e($title) . '</title>';
    $lines[] = '<meta name="description" content="' . mks_e($desc) . '">';
    $lines[] = '<link rel="canonical" href="' . mks_e($url) . '">';
    $lines[] = '<meta name="robots" content="' . mks_e($robots !== '' ? $robots : 'index, follow, max-image-preview:large, max-snippet:-1') . '">';
    $lines[] = '<meta name="author" content="Mahdi Karimian (MK70)">';

    /* نسخه‌های زبانی یک صفحه به هم معرفی می‌شوند تا گوگل همه را ایندکس کند */
    if (!empty($o['hreflang'])) {
        $lines[] = '<link rel="alternate" hreflang="ja" href="' . mks_e(mks_lang_url('ja')) . '">';
        $lines[] = '<link rel="alternate" hreflang="en" href="' . mks_e(mks_lang_url('en')) . '">';
        $lines[] = '<link rel="alternate" hreflang="fa" href="' . mks_e(mks_lang_url('fa')) . '">';
        $lines[] = '<link rel="alternate" hreflang="x-default" href="' . mks_e(mks_url('')) . '">';
    }

    $lines[] = '<meta property="og:locale" content="' . $meta['locale'] . '">';
    if (!empty($o['hreflang'])) {
        foreach (['ja' => 'ja_JP', 'en' => 'en_US', 'fa' => 'fa_IR'] as $code => $loc) {
            if ($code !== $lang) {
                $lines[] = '<meta property="og:locale:alternate" content="' . $loc . '">';
            }
        }
    }
    $lines[] = '<meta property="og:type" content="' . mks_e($type) . '">';
    $lines[] = '<meta property="og:site_name" content="Mahdi Karimian — MK70">';
    $lines[] = '<meta property="og:title" content="' . mks_e($title) . '">';
    $lines[] = '<meta property="og:description" content="' . mks_e($desc) . '">';
    $lines[] = '<meta property="og:url" content="' . mks_e($url) . '">';
    $lines[] = '<meta property="og:image" content="' . mks_e($image) . '">';
    $lines[] = '<meta property="og:image:type" content="' . $imgType . '">';
    $lines[] = '<meta property="og:image:width" content="' . $imgW . '">';
    $lines[] = '<meta property="og:image:height" content="' . $imgH . '">';
    $lines[] = '<meta property="og:image:alt" content="Mahdi Karimian (MK70) — Kyokushin, programming, languages">';
    $lines[] = '<meta name="twitter:card" content="summary_large_image">';
    $lines[] = '<meta name="twitter:title" content="' . mks_e($title) . '">';
    $lines[] = '<meta name="twitter:description" content="' . mks_e($desc) . '">';
    $lines[] = '<meta name="twitter:image" content="' . mks_e($image) . '">';

    /* ---------- دادهٔ ساختاریافته ---------- */
    $graph   = [];
    $graph[] = [
        '@type'         => 'Person',
        '@id'           => MKS_PERSON_ID,
        'name'          => 'Mahdi Karimian',
        'alternateName' => ['MK70', 'مهدی کریمیان', 'マハディー・カリミヤン'],
        'url'           => $home,
        'image'         => mks_url('pic/logo.jpg'),
        'description'   => 'Software engineer and system analyst based in Japan, Kyokushin karate instructor, English and Japanese teacher.',
        'jobTitle'      => 'Software engineer, system analyst, Kyokushin karate instructor and language teacher',
        'email'         => 'mailto:info@mahdikarimian.ir',
        'telephone'     => '+98-912-323-8133',
        'address'       => [
            '@type'           => 'PostalAddress',
            'addressLocality' => 'Tsukuba',
            'addressRegion'   => 'Ibaraki',
            'addressCountry'  => 'JP',
        ],
        'knowsLanguage' => ['fa', 'en', 'ja'],
        'knowsAbout'    => [
            'Kyokushin Karate',
            'Web development',
            'PHP',
            'Content management systems',
            'System analysis',
            'Business process modelling (BPMN)',
            'English language teaching',
            'Japanese language',
        ],
        'sameAs' => [
            'https://t.me/kmahdi70',
            'https://t.me/LearnKyokushin',
            'https://instagram.com/kmahdi70',
            'https://facebook.com/kmahdi70',
            'https://www.linkedin.com/in/mkarimian70/',
        ],
    ];

    $graph[] = [
        '@type'     => 'WebSite',
        '@id'       => $home . '#website',
        'url'       => $home,
        'name'      => 'Mahdi Karimian — MK70',
        'publisher' => ['@id' => MKS_PERSON_ID],
        'inLanguage' => ['ja', 'en', 'fa'],
    ];

    if (!empty($o['site'])) {
        $graph[count($graph) - 1]['description'] = $desc;
        $graph[count($graph) - 1]['potentialAction'] = [
            [
                '@type'       => 'SearchAction',
                'target'      => [
                    '@type'       => 'EntryPoint',
                    'urlTemplate' => mks_url('jp/index.php') . '?q={search_term_string}',
                ],
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    $graph[] = [
        '@type'      => $page,
        '@id'        => $url . '#webpage',
        'url'        => $url,
        'name'       => $title,
        'description' => $desc,
        'inLanguage' => $meta['schema'],
        'isPartOf'   => ['@id' => $home . '#website'],
        'about'      => ['@id' => MKS_PERSON_ID],
        'mainEntity' => ['@id' => MKS_PERSON_ID],
        'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $image],
        'publisher'  => ['@id' => MKS_PERSON_ID],
    ];

    if (!empty($o['jsonld'])) {
        $entities = isset($o['jsonld']['@type']) ? [$o['jsonld']] : $o['jsonld'];
        foreach ($entities as $entity) {
            if (is_array($entity)) {
                $graph[] = $entity;
            }
        }
    }

    $lines[] = '<script type="application/ld+json">' . json_encode(
        ['@context' => 'https://schema.org', '@graph' => $graph],
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    ) . '</script>';

    echo implode("\n    ", $lines);
}
