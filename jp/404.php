<?php

/**
 * jp/404.php — صفحهٔ ۴۰۴ بخش ژاپنی.
 *
 * با ErrorDocument در jp/.htaccess وصل می‌شود. چون آدرس خطا می‌تواند در هر عمقی
 * باشد، همهٔ لینک‌ها و مسیرها مطلق‌اند (بدون مسیر نسبی) تا از هر URLی درست باز شوند.
 */

require_once __DIR__ . '/lang.php';

http_response_code(404);
$base = 'https://mahdikarimian.ir/jp/';
?>
<!DOCTYPE html>
<html lang="<?= jp_is_en() ? 'en' : 'fa' ?>" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, follow">
    <title><?= htmlspecialchars(jp_bi('صفحه پیدا نشد (۴۰۴) | JapanDocs', 'Page not found (404) | JapanDocs'), ENT_QUOTES, 'UTF-8') ?></title>
    <link rel="icon" type="image/png" sizes="96x96" href="<?= $base ?>favicon/favicon-96x96.png">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f7f8f9;
            font-family: Tahoma, Vazir, sans-serif;
            color: #22313f;
        }

        .box {
            max-width: 640px;
            padding: 40px 28px;
            text-align: center;
        }

        .code {
            font-size: 72px;
            font-weight: bold;
            color: #1e7a6f;
            line-height: 1;
        }

        p {
            font-size: 16px;
            line-height: 2;
        }

        .links a {
            display: inline-block;
            margin: 6px 4px;
            padding: 9px 16px;
            border-radius: 6px;
            background: #1e7a6f;
            color: #fff;
            text-decoration: none;
        }

        .links a.alt {
            background: #42576a;
        }
    </style>
</head>

<body>
    <div class="box">
        <div class="code">404</div>
        <h1><?= htmlspecialchars(jp_bi('صفحه پیدا نشد', 'Page not found'), ENT_QUOTES, 'UTF-8') ?></h1>
        <p>
            <?= htmlspecialchars(jp_bi('آدرسی که باز کرده‌اید وجود ندارد یا جابه‌جا شده است.', 'The page you were looking for does not exist or has moved.'), ENT_QUOTES, 'UTF-8') ?>
        </p>
        <div class="links">
            <a href="<?= $base ?>"><?= htmlspecialchars(jp_bi('صفحهٔ آموزش ژاپنی', 'Japanese learning page'), ENT_QUOTES, 'UTF-8') ?></a>
            <a class="alt" href="<?= $base ?>hiragana.php"><?= htmlspecialchars(jp_bi('هیراگانا', 'Hiragana'), ENT_QUOTES, 'UTF-8') ?></a>
            <a class="alt" href="<?= $base ?>katakana.php"><?= htmlspecialchars(jp_bi('کاتاکانا', 'Katakana'), ENT_QUOTES, 'UTF-8') ?></a>
            <a class="alt" href="<?= $base ?>kanji.php"><?= htmlspecialchars(jp_bi('کانجی', 'Kanji'), ENT_QUOTES, 'UTF-8') ?></a>
            <a class="alt" href="<?= $base ?>words.php"><?= htmlspecialchars(jp_bi('واژه‌ها', 'Vocabulary'), ENT_QUOTES, 'UTF-8') ?></a>
            <a class="alt" href="<?= $base ?>grammar.php"><?= htmlspecialchars(jp_bi('گرامر', 'Grammar'), ENT_QUOTES, 'UTF-8') ?></a>
            <a class="alt" href="https://mahdikarimian.ir/"><?= htmlspecialchars(jp_bi('سایت اصلی', 'Main site'), ENT_QUOTES, 'UTF-8') ?></a>
        </div>
    </div>
</body>

</html>
