<?php

/**
 * mail_.php — فرم تماس سایت.
 *
 * نسخهٔ قدیمی این فایل یک «فرستندهٔ باز» بود: گیرنده و فرستنده از $_POST خوانده
 * می‌شد، پس هر کسی می‌توانست از این سرور به هر آدرسی ایمیل بفرستد. حالا گیرنده
 * ثابت است و ارسال از mail_guard.php رد می‌شود: CSRF، هانی‌پات، محدودیت نرخ،
 * اعتبارسنجی ایمیل/موبایل، سقف طول و escape کامل.
 */

require_once __DIR__ . '/mail_guard.php';

$sent  = null;   /* null | true | false */
$error = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $result = mg_send($_POST);
    if ($result['code'] === 'noform') {
        /* درخواست بی‌ربط؛ فرم دوباره نمایش داده می‌شود */
    } elseif ($result['ok']) {
        $sent = true;
    } else {
        $sent  = false;
        $error = $result['error'] !== '' ? $result['error'] : 'خطا در ارسال پیام.';
    }
}
?>
<!DOCTYPE html>
<html lang="fa" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, follow">
    <title>تماس با ما | Mahdi Karimian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        body {
            font-family: Tahoma, Vazir, sans-serif;
            background: #f7f8f9;
            color: #22313f;
        }

        .card {
            border-radius: 8px;
            box-shadow: 0 0 8px rgba(0, 0, 0, .08);
        }

        .Msg_OK,
        .Msg_NotOK {
            border-radius: 5px;
            padding: 14px 16px;
            text-align: center;
        }

        .Msg_OK {
            border: 1px solid #888;
            background: rgba(121, 194, 131, .7);
        }

        .Msg_NotOK {
            border: 1px solid #888;
            background: rgba(209, 94, 89, .7);
        }
    </style>
</head>

<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="card p-4">
                    <h1 class="h5 text-center mb-3">تماس با ما</h1>

                    <?php if ($sent === true): ?>
                        <div class="Msg_OK mb-3" id="Msg_OK">پیام شما با موفقیت ارسال گردید</div>
                    <?php elseif ($sent === false): ?>
                        <div class="Msg_NotOK mb-3" id="Msg_NotOK"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>

                    <form action="./mail_.php" method="post" class="php-email-form">
                        <?= mg_csrf_field() ?>
                        <?= mg_honeypot_field() ?>

                        <div class="mb-2">
                            <input type="text" name="name" class="form-control" id="name" maxlength="120" placeholder="نام شما">
                        </div>
                        <div class="mb-2">
                            <input type="email" class="form-control" name="email" id="email" maxlength="160" placeholder="ایمیل شما">
                        </div>
                        <div class="mb-2">
                            <input type="text" class="form-control" name="mobile" id="mobile" maxlength="40" placeholder="موبایل (اختیاری)">
                        </div>
                        <div class="mb-2">
                            <input type="text" class="form-control" name="subject" id="subject" maxlength="160" placeholder="موضوع">
                        </div>
                        <div class="mb-2">
                            <textarea class="form-control" name="message" id="message" rows="5" maxlength="5000" placeholder="متن پیام" required></textarea>
                        </div>
                        <div class="text-center pt-2">
                            <button type="submit" name="mailme" value="1" class="btn btn-success">ارسال</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        // پیام‌ها بعد از چند ثانیه محو می‌شوند؛ بدون وابستگی به jQuery
        setTimeout(function () {
            ['Msg_OK', 'Msg_NotOK'].forEach(function (id) {
                var el = document.getElementById(id);
                if (el) { el.style.transition = 'opacity .5s'; el.style.opacity = '0'; }
            });
        }, 8000);
    </script>
</body>

</html>
