<?php

/**
 * jp/partials/kana-summary.php — بدنهٔ صفحهٔ «جدول خلاصه» هیراگانا و کاتاکانا.
 *
 * این دو صفحه فقط در نویسه‌ها و چند متن کوتاه (عنوان، معرفی، لینک بازگشت) تفاوت
 * دارند؛ چیدمان، ۲۷ ستون صدا و اسکریپت پخش یکی است. داده در
 * jp/kana-summary-data.php است و این فایل آن را به مارک‌آپ تبدیل می‌کند.
 */

/** فرار دادن متن برای چاپ در HTML */
function jp_h(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}

/**
 * کل بدنهٔ صفحه از <body> تا </html>.
 *
 * $key هم کلید داده است (hiragana|katakana) و هم نام پوشهٔ رسانه‌ها
 * (hiragana/site/a.mp3، katakana/site/a.mp3).
 */
function jp_kana_summary(string $key): string
{
    static $pages = null;
    if ($pages === null) {
        $pages = require __DIR__ . '/../kana-summary-data.php';
    }
    if (!isset($pages[$key])) {
        return '';
    }

    $page  = $pages[$key];
    $media = $key;
    $back  = '<a href="' . jp_h($page['back']['href']) . '" class="btn btn-success">'
        . jp_h($page['back']['label']) . '</a>';
    $lastGroup = array_key_last($page['groups']);

    ob_start();
    ?>
<body>
    <section>
        <div class="m_section_inner">
            <br>
            <div class="jp-top-utilities">
                <?= $back ?>

                <?= jp_lang_switch() ?>

            </div>
            <br><br>
            <h1 class="summary-title"><?= jp_h($page['title']) ?></h1>
            <p class="summary-intro"><?= jp_h($page['intro']) ?></p>
            <div class="kana_list">
<?php foreach ($page['groups'] as $group => $columns) : ?>
                <div class="<?= $group ?>">
                    <ul>
<?php foreach ($columns as $column) : ?>
                        <li class="<?= $column['class'] ?>">
                            <ul>
<?php foreach ($column['items'] as $romaji => $item) : ?>
<?php list($glyph, $label) = $item; ?>
                                <li>
<?php if ($column['link']) : ?>
                                    <a href="javascript:void(0)" data-bs-toggle="modal" data-bs-target="#Video" onclick="Play('<?= $romaji ?>')"><img loading="lazy" decoding="async" src="<?= $media ?>/site/<?= $romaji ?>.webp?v=2" alt="<?= jp_h($glyph) ?>"></a>
<?php else : ?>
                                    <span><img loading="lazy" decoding="async" src="<?= $media ?>/site/<?= $romaji ?>.webp?v=2" alt="<?= jp_h($glyph) ?>"></span>
<?php endif; ?>
                                    <button class="PlayBtn"><img loading="lazy" decoding="async" src="<?= $media ?>/pic/icon_sounds.webp" alt=""><?= jp_h($label) ?></button>
                                    <audio preload="none">
                                        <source src="<?= $media ?>/site/<?= $romaji ?>.mp3?v=2" type="audio/mp3">
                                    </audio>
                                </li>
<?php endforeach; ?>
                            </ul>
                        </li>
<?php endforeach; ?>
                    </ul>
<?php if ($group === $lastGroup) : ?>
                    <?= $back ?>

                    <br><br>
<?php endif; ?>
                </div>
<?php endforeach; ?>
            </div>
            <div style="text-align: center;" dir="rtl">
                <?= $page['credit'] ?>

            </div>
        </div>
    </section>
    <!-- Modal -->
    <div class="modal fade" id="Video" tabindex="-1" aria-labelledby="Video" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title " id="exampleModalLabel">نوشتار</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="بستن"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-12 text-center">
                            <video preload="none" id="ModalVideo" class="img-fluid" muted loop></video>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="js/bootstrap.min.js"></script>
    <script>
        /* دکمهٔ کنار هر نویسه صدای همان صدا را پخش می‌کند */
        document.querySelectorAll(".PlayBtn").forEach(function (btn) {
            btn.addEventListener("click", function () {
                btn.nextElementSibling.play();
            });
        });

        /* کارت هر نویسه ویدیوی ترتیب نوشتن را در مودال باز می‌کند */
        function Play(fileName) {
            var video = document.getElementById("ModalVideo");
            video.src = "<?= $media ?>/site/" + fileName + ".mp4?v=2";
            video.defaultPlaybackRate = 2.5;
            video.load();
            video.play();
        }
    </script>
</body>

</html>
    <?php
    return (string) ob_get_clean();
}
