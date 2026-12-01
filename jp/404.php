<?php

/**
 * jp/404.php — صفحهٔ ۴۰۴ بخش ژاپنی.
 *
 * با ErrorDocument در jp/.htaccess وصل می‌شود. چون آدرس خطا می‌تواند در هر عمقی
 * باشد، همهٔ لینک‌ها و مسیرها مطلق‌اند (بدون مسیر نسبی) تا از هر URLی درست باز شوند.
 */

http_response_code(404);
$base = 'https://mahdikarimian.ir/jp/';
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, follow">
    <title>صفحه پیدا نشد (۴۰۴) | JapanDocs</title>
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
        <h1>صفحه پیدا نشد</h1>
        <p>
            آدرسی که باز کرده‌اید وجود ندارد یا جابه‌جا شده است.<br>
            The page you were looking for does not exist or has moved.
        </p>
        <div class="links">
            <a href="<?= $base ?>">صفحهٔ آموزش ژاپنی</a>
            <a class="alt" href="<?= $base ?>hiragana.php">هیراگانا</a>
            <a class="alt" href="<?= $base ?>katakana.php">کاتاکانا</a>
            <a class="alt" href="<?= $base ?>kanji.php">کانجی</a>
            <a class="alt" href="<?= $base ?>words.php">واژه‌ها</a>
            <a class="alt" href="<?= $base ?>grammar.php">گرامر</a>
            <a class="alt" href="https://mahdikarimian.ir/">سایت اصلی</a>
        </div>
    </div>
</body>

</html>
