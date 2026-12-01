<?php

/**
 * <body> و هدر ثابت صفحه‌های مستندات.
 *
 * تفاوت صفحه‌ها با پارامتر می‌آید: صفحهٔ اصلی دکمهٔ سایدبار ندارد، لوگوی jpg با
 * عرض ثابت دارد و دکمهٔ بازگشتش به ریشهٔ سایت می‌رود؛ بقیه لوگوی svg و دکمهٔ
 * سایدبار دارند.
 *
 * کلیدها: body_class, toggle, logo, logo_width, back
 */

require_once __DIR__ . '/../lang.php';

function jp_page_header(array $o = []): void
{
    $bodyClass = array_key_exists('body_class', $o) ? (string) $o['body_class'] : 'docs-page';
    $toggle    = $o['toggle'] ?? true;
    $logo      = (string) ($o['logo'] ?? 'assets/images/coderdocs-logo.svg');
    $logoWidth = $o['logo_width'] ?? null;
    $back      = (string) ($o['back'] ?? './');

    echo '<body' . ($bodyClass !== '' ? ' class="' . $bodyClass . '"' : '') . ">\n";
    echo "    <header class=\"header fixed-top\">\n";
    echo "        <div class=\"branding docs-branding\">\n";
    echo "            <div class=\"container-fluid position-relative py-2\">\n";
    echo "                <div class=\"docs-logo-wrapper\">\n";
    if ($toggle) {
        echo "                    <button id=\"docs-sidebar-toggler\" class=\"docs-sidebar-toggler docs-sidebar-visible me-2 d-xl-none\" type=\"button\">\n";
        echo "                        <span></span>\n";
        echo "                        <span></span>\n";
        echo "                        <span></span>\n";
        echo "                    </button>\n";
    }
    echo '                    <div class="site-logo"><a class="navbar-brand" href="./">'
        . '<img class="logo-icon me-2"'
        . ($logoWidth !== null ? ' width="' . (int) $logoWidth . '"' : '')
        . ' src="' . seo_e($logo) . '" alt="logo">'
        . '<span class="logo-text">Japan<span class="text-alt">Docs</span></span></a></div>' . "\n";
    echo "                </div>\n";
    echo "                <div class=\"docs-top-utilities d-flex justify-content-end align-items-center\">\n";
    echo '                    ' . jp_header_actions($back) . "\n";
    echo "                </div>\n";
    echo "            </div>\n";
    echo "        </div>\n";
    echo "    </header>\n";
}
