<?php

/**
 * head مشترک صفحه‌های بخش ژاپنی.
 *
 * هر صفحه فقط داده‌های خودش را می‌دهد و مارک‌آپ تکراری (<!DOCTYPE> تا </head>)
 * اینجا یک‌جا ساخته می‌شود. ترتیب و محتوای تگ‌ها همان چیزی است که قبلاً در هر
 * صفحه تکرار می‌شد؛ ظاهر صفحه‌ها تغییری نمی‌کند.
 *
 * کلیدها:
 *   seo          آرایه‌ای که به seo_head() داده می‌شود (الزامی)
 *   icons        ['dir' => 'hiragana/favicon', 'set' => 'web'|'legacy']
 *   manifest     آدرس manifest
 *   app_title    عنوان اپلیکیشن موبایل
 *   tile_image   تصویر Tile ویندوز
 *   theme_color  رنگ تم مرورگر
 *   lightbox     بارگذاری CSS لایت‌باکس (پیش‌فرض true)
 *   fontawesome  بارگذاری FontAwesome (پیش‌فرض true)
 *   theme        بارگذاری theme.css (پیش‌فرض true)
 *   global_css   آدرس global.css (پیش‌فرض نسخهٔ کش‌شکن فعلی)
 *   css          آرایهٔ استایل‌های اختصاصی صفحه
 *   inline_style بلوک <style> خام
 *   charset, viewport, xua, author
 */

require_once __DIR__ . '/../seo.php';

/** آیکون‌های صفحه، دقیقاً با همان مارک‌آپ قبلی */
function jp_page_favicons(array $o): string
{
    $dir = rtrim((string) ($o['dir'] ?? 'favicon'), '/');
    $set = (string) ($o['set'] ?? 'web');
    $out = '';

    if ($set === 'web') {
        return '    <link rel="icon" type="image/png" href="' . $dir . "/favicon-96x96.png\" sizes=\"96x96\">\n"
            . '    <link rel="icon" type="image/svg+xml" href="' . $dir . "/favicon.svg\">\n"
            . '    <link rel="shortcut icon" href="' . $dir . "/favicon.ico\">\n"
            . '    <link rel="apple-touch-icon" sizes="180x180" href="' . $dir . "/apple-touch-icon.png\">\n";
    }

    foreach ([57, 60, 72, 76, 114, 120, 144, 152, 180] as $size) {
        $out .= '    <link rel="apple-touch-icon" sizes="' . $size . 'x' . $size . '" href="'
            . $dir . '/apple-icon-' . $size . 'x' . $size . ".png\">\n";
    }
    $out .= '    <link rel="icon" type="image/png" sizes="192x192" href="' . $dir . "/android-icon-192x192.png\">\n"
        . '    <link rel="icon" type="image/png" sizes="32x32" href="' . $dir . "/favicon-32x32.png\">\n"
        . '    <link rel="icon" type="image/png" sizes="96x96" href="' . $dir . "/favicon-96x96.png\">\n"
        . '    <link rel="icon" type="image/png" sizes="16x16" href="' . $dir . "/favicon-16x16.png\">\n";

    return $out;
}

/** چاپ <!DOCTYPE> تا </head> */
function jp_page_head(array $o): void
{
    $charset  = (string) ($o['charset'] ?? 'utf-8');
    $viewport = (string) ($o['viewport'] ?? 'width=device-width, initial-scale=1.0');

    echo "<!DOCTYPE html>\n<html lang=\"fa\">\n\n<head>\n";
    echo '    <meta charset="' . $charset . "\">\n";
    echo '    ';
    seo_head($o['seo'] ?? []);
    echo "\n";

    if ($o['xua'] ?? true) {
        echo "    <meta http-equiv=\"X-UA-Compatible\" content=\"IE=edge\">\n";
    }
    echo '    <meta name="viewport" content="' . $viewport . "\">\n";
    if ($o['author'] ?? true) {
        echo "    <meta name=\"author\" content=\"Mahdi Karimian\">\n";
    }

    if (!empty($o['icons'])) {
        echo jp_page_favicons($o['icons']);
    }
    if (!empty($o['app_title'])) {
        echo '    <meta name="apple-mobile-web-app-title" content="' . seo_e((string) $o['app_title']) . "\">\n";
    }
    if (!empty($o['manifest'])) {
        echo '    <link rel="manifest" href="' . seo_e((string) $o['manifest']) . "\">\n";
    }
    if (!empty($o['tile_image'])) {
        echo "    <meta name=\"msapplication-TileColor\" content=\"#ffffff\">\n";
        echo '    <meta name="msapplication-TileImage" content="' . seo_e((string) $o['tile_image']) . "\">\n";
    }
    if (!empty($o['theme_color'])) {
        echo '    <meta name="theme-color" content="' . seo_e((string) $o['theme_color']) . "\">\n";
    }

    if ($o['fontawesome'] ?? true) {
        echo "    <script defer src=\"assets/fontawesome/js/all.min.js\"></script>\n";
    }
    if ($o['lightbox'] ?? true) {
        echo "    <link rel=\"stylesheet\" href=\"assets/plugins/simplelightbox/simple-lightbox.min.css\">\n";
    }
    if ($o['theme'] ?? true) {
        echo "    <link id=\"theme-style\" rel=\"stylesheet\" href=\"assets/css/theme.css\">\n";
    }
    if (array_key_exists('global_css', $o)) {
        if ($o['global_css'] !== null) {
            echo '    <link rel="stylesheet" href="' . $o['global_css'] . "\">\n";
        }
    } else {
        echo "    <link rel=\"stylesheet\" href=\"css/global.css?20261206q\">\n";
    }

    foreach (($o['css'] ?? []) as $href) {
        echo '    <link rel="stylesheet" href="' . $href . "\">\n";
    }
    if (!empty($o['inline_style'])) {
        echo $o['inline_style'];
    }

    echo "</head>\n";
}
