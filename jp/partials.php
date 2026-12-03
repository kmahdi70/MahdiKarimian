<?php

/**
 * نقطهٔ ورود مشترک اجزای صفحه‌های بخش ژاپنی.
 *
 * صفحه‌ها به‌جای تکرار مارک‌آپ head، هدر و سایدبار فقط این فایل را require
 * می‌کنند و توابع jp_page_head()، jp_page_header() و jp_sidebar() را صدا می‌زنند.
 */

require_once __DIR__ . '/partials/head.php';
require_once __DIR__ . '/partials/header.php';
require_once __DIR__ . '/partials/sidebar.php';
require_once __DIR__ . '/partials/kana-summary.php';
