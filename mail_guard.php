<?php

/**
 * mail_guard.php — نگهبان فرم تماس: CSRF، هانی‌پات، محدودیت نرخ و ارسال امن.
 *
 * هر جایی که فرمی ایمیل می‌فرستد باید پیش از mail() از این فایل رد شود:
 *   require_once __DIR__ . '/mail_guard.php';
 *   $result = mg_send($_POST);
 *   if ($result['ok']) { ... } else { echo $result['error']; }
 *
 * اصول:
 *   - گیرنده هرگز از ورودی کاربر گرفته نمی‌شود (جلوگیری از open relay).
 *   - From سرور ثابت است و ایمیل کاربر فقط در Reply-To می‌نشیند.
 *   - همهٔ ورودی‌ها سقف طول دارند و در HTML ایمیل escape می‌شوند.
 *   - سرآیندها از کاراکترهای خط‌شکن پاک می‌شوند (header injection).
 */

if (!defined('MG_RECIPIENT')) {
    define('MG_RECIPIENT', 'expert70@gmail.com');
}
if (!defined('MG_FROM_EMAIL')) {
    define('MG_FROM_EMAIL', 'no-reply@mahdikarimian.ir');
}
/* پنجرهٔ محدودیت نرخ و تعداد مجاز پیام در همان پنجره */
if (!defined('MG_RATE_WINDOW')) {
    define('MG_RATE_WINDOW', 600);
}
if (!defined('MG_RATE_MAX')) {
    define('MG_RATE_MAX', 3);
}
if (!defined('MG_MAX_LEN')) {
    define('MG_MAX_LEN', 5000);
}

/** شروع نشست با کوکی امن (بدون تغییر رفتار صفحه‌های بدون فرم) */
function mg_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'secure'   => $https,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/** توکن CSRF نشست؛ در صورت نبود ساخته می‌شود */
function mg_csrf_token(): string
{
    mg_session();
    if (empty($_SESSION['mg_csrf']) || !is_string($_SESSION['mg_csrf'])) {
        $_SESSION['mg_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['mg_csrf'];
}

/** فیلد مخفی CSRF آمادهٔ چاپ در فرم */
function mg_csrf_field(): string
{
    return '<input type="hidden" name="mg_token" value="' . htmlspecialchars(mg_csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
}

/** فیلد تلهٔ ربات‌ها: کاربر واقعی آن را نمی‌بیند و خالی می‌ماند */
function mg_honeypot_field(): string
{
    return '<div aria-hidden="true" style="position:absolute;left:-9999px;top:auto;width:1px;height:1px;overflow:hidden">'
        . '<label for="mg_website">Website</label>'
        . '<input type="text" id="mg_website" name="website" value="" tabindex="-1" autocomplete="off">'
        . '</div>';
}

/** بررسی توکن CSRF */
function mg_csrf_ok($posted): bool
{
    mg_session();
    $expected = $_SESSION['mg_csrf'] ?? '';
    if (!is_string($expected) || $expected === '' || !is_string($posted)) {
        return false;
    }
    return hash_equals($expected, $posted);
}

/** نشانی کاربر (پشت CDN هم درست است) */
function mg_ip(): string
{
    foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'REMOTE_ADDR'] as $key) {
        if (!empty($_SERVER[$key])) {
            $parts = explode(',', (string) $_SERVER[$key]);
            $ip = trim($parts[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) {
                return $ip;
            }
        }
    }
    return '0.0.0.0';
}

/**
 * محدودیت نرخ روی فایل موقت؛ هر آی‌پی در هر پنجره فقط MG_RATE_MAX پیام.
 * اگر پوشهٔ موقت قابل نوشتن نباشد، محدودیت نادیده گرفته می‌شود (فرم نباید بخوابد).
 */
function mg_rate_ok(): bool
{
    $dir = rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'mk-mail-guard';
    if (!is_dir($dir) && !@mkdir($dir, 0700, true) && !is_dir($dir)) {
        return true;
    }
    $file = $dir . DIRECTORY_SEPARATOR . md5(mg_ip()) . '.json';
    $now  = time();
    $fp   = @fopen($file, 'c+');
    if ($fp === false) {
        return true;
    }
    $ok = true;
    if (flock($fp, LOCK_EX)) {
        $raw  = stream_get_contents($fp) ?: '';
        $data = json_decode($raw, true);
        if (!is_array($data) || ($now - (int) ($data['start'] ?? 0)) > MG_RATE_WINDOW) {
            $data = ['start' => $now, 'count' => 0];
        }
        if ((int) $data['count'] >= MG_RATE_MAX) {
            $ok = false;
        } else {
            $data['count'] = (int) $data['count'] + 1;
            ftruncate($fp, 0);
            rewind($fp);
            fwrite($fp, json_encode($data));
            fflush($fp);
        }
        flock($fp, LOCK_UN);
    }
    fclose($fp);
    return $ok;
}

/**
 * طول متن بر حسب نویسه (نه بایت).
 * mbstring روی همهٔ هاست‌ها نصب نیست، پس در نبودش با regex شمرده می‌شود.
 */
function mg_len(string $value): int
{
    if (function_exists('mb_strlen')) {
        return (int) mb_strlen($value, 'UTF-8');
    }
    $count = preg_match_all('/./us', $value);
    return $count === false ? 0 : (int) $count;
}

/** بریدن متن به تعداد نویسه، بدون شکستن نویسهٔ چندبایتی */
function mg_cut(string $value, int $max): string
{
    if (mg_len($value) <= $max) {
        return $value;
    }
    if (function_exists('mb_substr')) {
        return (string) mb_substr($value, 0, $max, 'UTF-8');
    }
    return preg_match('/^.{0,' . $max . '}/us', $value, $m) ? $m[0] : $value;
}

/** رشتهٔ پاک‌شده از سرآیندهای خط‌شکن */
function mg_header_safe(string $value): string
{
    return trim(str_replace(["\r", "\n", "\0"], ' ', $value));
}

/** یک فیلد POST با سقف طول و حذف فاصله‌های اضافی */
function mg_field(array $post, string $key, int $max = 300): string
{
    $value = $post[$key] ?? '';
    if (!is_string($value)) {
        return '';
    }
    $value = trim(str_replace("\0", '', $value));
    return mg_cut($value, $max);
}

/**
 * پردازش و ارسال پیام فرم تماس.
 * $post باید شامل mg_token، name، email، mobile، subject، message و website (هانی‌پات) باشد.
 * خروجی: ['ok' => bool, 'error' => string, 'code' => string]
 *
 * ترتیب بررسی‌ها عمدی است: توکن، هانی‌پات و اعتبارسنجی فیلدها پیش از محدودیت نرخ
 * اجرا می‌شوند تا یک اشتباه تایپی (مثل ایمیل نادرست) سهمیهٔ کاربر را مصرف نکند؛
 * فقط پیام‌هایی که تا آستانهٔ ارسال می‌رسند شمرده می‌شوند.
 */
function mg_send(array $post): array
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        return ['ok' => false, 'error' => '', 'code' => 'method'];
    }
    if (!empty($post['website'])) {
        /* ربات: بی‌صدا موفق نشان می‌دهیم */
        return ['ok' => true, 'error' => '', 'code' => 'honeypot'];
    }
    if (!mg_csrf_ok($post['mg_token'] ?? '')) {
        return ['ok' => false, 'error' => 'نشست فرم منقضی شده است؛ صفحه را دوباره باز کنید.', 'code' => 'csrf'];
    }

    $name    = mg_field($post, 'name', 120);
    $email   = mg_field($post, 'email', 160);
    $mobile  = mg_field($post, 'mobile', 40);
    $subject = mg_field($post, 'subject', 160);
    $message = mg_field($post, 'message', MG_MAX_LEN);

    if ($message === '' || mg_len($message) < 5) {
        return ['ok' => false, 'error' => 'متن پیام خیلی کوتاه است.', 'code' => 'message'];
    }
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        return ['ok' => false, 'error' => 'ایمیل واردشده معتبر نیست.', 'code' => 'email'];
    }
    if ($mobile !== '' && !preg_match('/^[0-9+\-\s()]{7,20}$/', $mobile)) {
        return ['ok' => false, 'error' => 'شمارهٔ موبایل معتبر نیست.', 'code' => 'mobile'];
    }
    /* پیام پر از لینک، نشانهٔ ربات است */
    if (preg_match_all('~https?://~i', $message) > 4) {
        return ['ok' => false, 'error' => 'پیام شامل لینک‌های زیاد است و ارسال نشد.', 'code' => 'links'];
    }
    /* محدودیت نرخ پس از اعتبارسنجی: فقط پیام‌های معتبر یک تلاش حساب می‌شوند */
    if (!mg_rate_ok()) {
        return ['ok' => false, 'error' => 'تعداد پیام‌های شما زیاد بوده است؛ چند دقیقه بعد دوباره تلاش کنید.', 'code' => 'rate'];
    }

    if ($subject === '') {
        $subject = 'پیام از فرم تماس سایت';
    }

    $e = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
    $body = '<div style="font-family:tahoma;font-size:14px;direction:rtl;text-align:right;padding:15px">'
        . 'تاریخ: ' . $e(date('Y-m-d H:i')) . '<br>'
        . 'نام: ' . $e($name) . '<br>'
        . 'عنوان: ' . $e($subject) . '<br>'
        . 'موبایل: ' . $e($mobile) . '<br>'
        . 'ایمیل: ' . $e($email) . '<br>'
        . 'متن: ' . nl2br($e($message), false)
        . '</div>';

    $headers = "MIME-Version: 1.0\r\n"
        . "Content-Type: text/html; charset=UTF-8\r\n"
        . 'From: JapanDocs <' . MG_FROM_EMAIL . ">\r\n";
    if ($email !== '') {
        $headers .= 'Reply-To: ' . ($name !== '' ? mg_header_safe($name) . ' ' : '') . '<' . $email . ">\r\n";
    }

    $sent = mail(
        MG_RECIPIENT,
        '=?UTF-8?B?' . base64_encode(mg_header_safe('سایت: ' . $subject)) . '?=',
        $body,
        $headers
    );

    return $sent
        ? ['ok' => true, 'error' => '', 'code' => 'sent']
        : ['ok' => false, 'error' => 'ارسال ایمیل ناموفق بود؛ لطفاً بعداً تلاش کنید.', 'code' => 'mail'];
}
