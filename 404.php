<?php

/**
 * صفحهٔ ۴۰۴ — آدرس اشتباه یا حذف‌شده.
 * با ErrorDocument در .htaccess وصل می‌شود و عمداً noindex است.
 */

require_once __DIR__ . '/seo.php';

http_response_code(404);
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php mks_head([
        'title'       => 'صفحه پیدا نشد (۴۰۴) | Mahdi Karimian',
        'description' => 'صفحه پیدا نشد: آدرسی که باز کرده‌اید وجود ندارد یا جابه‌جا شده است. از صفحهٔ اصلی یا بخش آموزش زبان ژاپنی ادامه دهید.',
        'path'        => '404.php',
        'robots'      => 'noindex, follow',
    ]); ?>
    <link rel="icon" type="image/png" sizes="32x32" href="pic/favicon-32x32.png">
    <link rel="stylesheet" href="css/global_ml.css">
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
            margin: 8px 6px;
            padding: 10px 20px;
            border-radius: 6px;
            background: #1e7a6f;
            color: #fff;
            text-decoration: none;
        }

        .links a + a {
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
            <a href="https://mahdikarimian.ir/">صفحه اصلی</a>
            <a href="https://mahdikarimian.ir/jp/">آموزش زبان ژاپنی</a>
        </div>
    </div>
</body>

</html>
