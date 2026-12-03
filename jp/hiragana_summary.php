<?php require_once __DIR__ . '/lang.php';
require_once __DIR__ . '/seo.php';
require_once __DIR__ . '/partials.php'; ?><?php jp_page_head([
    'seo' => [
        'title' => 'جدول خلاصهٔ هیراگانا — مرور سریع همهٔ صداها',
        'description' => 'جدول فشردهٔ هیراگانا برای مرور سریع: صداهای پایه، داکوتن، هانداکوتن و ترکیب‌ها در یک صفحه.',
        'path' => 'hiragana_summary.php',
        'nav' => 'خلاصهٔ هیراگانا',
        'jsonld' => [
            '@type' => 'LearningResource',
            'name' => 'جدول خلاصهٔ هیراگانا',
            'description' => 'جدول فشردهٔ همهٔ صداهای هیراگانا برای مرور سریع.',
            'learningResourceType' => 'مرجع',
        ],
    ],
    'charset' => 'UTF-8',
    'xua' => false,
    'author' => false,
    'viewport' => 'width=device-width,user-scalable=yes,initial-scale=1',
    'icons' => ['dir' => 'hiragana/favicon', 'set' => 'legacy'],
    'fontawesome' => false,
    'lightbox' => false,
    'theme' => false,
    'global_css' => null,
    'css' => ['0' => 'css/bootstrap.min.css', '1' => 'css/common.css?v6', '2' => 'css/kana.css'],
    'inline_style' => '    <style>
        .summary-title { direction: rtl; text-align: right; margin-bottom: 10px; }
        .summary-intro { direction: rtl; text-align: right; max-width: 900px; margin: 0 auto 22px; padding: 0 15px; line-height: 1.9; color: #444; }
        html[lang="en"] .summary-title,
        html[lang="en"] .summary-intro { direction: ltr; text-align: left; }
    </style>
',
]); ?>

<?= jp_kana_summary('hiragana') ?>
