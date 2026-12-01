<?php

/**
 * سایدبار مشترک صفحه‌های مستندات.
 *
 * ساختار تکراری (docs-wrapper → docs-sidebar → nav → ul → docs-content) اینجا
 * یک‌جا ساخته می‌شود. آیتم‌های ثابت هر بخش در nav-data.php هستند و آیتم‌های پویا
 * (کانجی، واژه‌ها، مکالمات، گرامر) را خود صفحه به آرایه اضافه می‌کند.
 *
 * قالب هر آیتم: ['cls' => کلاس <li>، 'a' => مارک‌آپ <a>]
 * یا برای خروجی آماده: ['raw' => '...']
 */

require_once __DIR__ . '/nav-data.php';

/** آیتم‌های ثابت یک بخش */
function jp_nav(string $section): array
{
    $data = jp_nav_data();
    return $data[$section] ?? [];
}

/** یک آیتم سایدبار */
function jp_sidebar_item(array $item): string
{
    if (isset($item['raw'])) {
        return (string) $item['raw'];
    }
    return '                    <li class="' . $item['cls'] . '">' . $item['a'] . "</li>\n";
}

/** چاپ سایدبار و باز کردن ناحیهٔ محتوا */
function jp_sidebar(array $items): void
{
    echo "    <div class=\"docs-wrapper\">\n";
    echo "        <div id=\"docs-sidebar\" class=\"docs-sidebar\">\n";
    echo "            <nav id=\"docs-nav\" class=\"docs-nav navbar\">\n";
    echo "                <ul class=\"section-items list-unstyled nav flex-column pb-3\">\n";
    foreach ($items as $item) {
        echo jp_sidebar_item($item);
    }
    echo "                </ul>\n";
    echo "            </nav>\n";
    echo "        </div>\n";
    echo "        <div class=\"docs-content\">\n";
}
