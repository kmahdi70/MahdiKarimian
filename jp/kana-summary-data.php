<?php
/**
 * jp/kana-summary-data.php — دادهٔ جدول خلاصهٔ هیراگانا و کاتاکانا.
 *
 * ساختار هر دو جدول یکی است: دو گروه (seidakuon و youon) و در هر گروه چند
 * ستون که هر ستون چند صدا دارد. تفاوت دو زبان فقط در نویسه‌ها، عنوان، متن
 * معرفی و لینک بازگشت است؛ مسیر صدا و ویدیو با نام روماجی ساخته می‌شود
 * (مثلاً katakana/site/ka.mp3 و katakana/site/ka.webp).
 *
 * items: روماجی => array(نویسه، برچسب دکمه). برچسب معمولاً همان روماجی است،
 * ولی در ردیف «دا» صدای ぢ/づ با ji و zu خوانده می‌شود.
 * link یعنی کارت، ویدیوی ترتیب نوشتن را باز می‌کند (در گروه youon ویدیویی
 * نیست و کارت‌ها پیوند ندارند).
 */

return array(
    'hiragana' => array(
        'title'  => 'جدول خلاصهٔ هیراگانا',
        'intro'  => 'این صفحه مرور سریع و فشردهٔ هیراگاناست: همهٔ صداهای پایه، داکوتن، هانداکوتن و ترکیب‌ها یک‌جا و بدون توضیح اضافه. با کلیک روی هر کاراکتر، کلیپ ترتیب نوشتن آن در همین صفحه پخش می‌شود و دکمهٔ کنارش صدای همان صدا را می‌خواند. ستون‌ها به ترتیب صداهای آ، ای، او، ئه، او و ردیف‌ها به ترتیب گروه‌های کا، سا، تا، نا، ها، ما، یا، را و وا چیده شده‌اند. برای معنی، واژه‌های نمونه و توضیح کامل هر صدا، صفحهٔ آموزش هیراگانا را ببینید.',
        'back'   => array('href' => 'hiragana.php', 'label' => 'بازگشت به هیراگانا'),
        'credit' => 'این صفحه بر پایهٔ جدول <a href="https://a1.marugotoweb.jp/en/hiragana.php" style="text-decoration: underline;">این سایت</a> ساخته شده است.',
        'groups' => array(
            'seidakuon' => array(
                array('class' => 'column_a alone', 'link' => true, 'items' => array('a' => array('あ', 'a'), 'i' => array('い', 'i'), 'u' => array('う', 'u'), 'e' => array('え', 'e'), 'o' => array('お', 'o'))),
                array('class' => 'column_ka double', 'link' => true, 'items' => array('ka' => array('か', 'ka'), 'ki' => array('き', 'ki'), 'ku' => array('く', 'ku'), 'ke' => array('け', 'ke'), 'ko' => array('こ', 'ko'))),
                array('class' => 'column_ga', 'link' => true, 'items' => array('ga' => array('が', 'ga'), 'gi' => array('ぎ', 'gi'), 'gu' => array('ぐ', 'gu'), 'ge' => array('げ', 'ge'), 'go' => array('ご', 'go'))),
                array('class' => 'column_sa double', 'link' => true, 'items' => array('sa' => array('さ', 'sa'), 'shi' => array('し', 'shi'), 'su' => array('す', 'su'), 'se' => array('せ', 'se'), 'so' => array('そ', 'so'))),
                array('class' => 'column_za', 'link' => true, 'items' => array('za' => array('ざ', 'za'), 'ji' => array('じ', 'ji'), 'zu' => array('ず', 'zu'), 'ze' => array('ぜ', 'ze'), 'zo' => array('ぞ', 'zo'))),
                array('class' => 'column_ta double', 'link' => true, 'items' => array('ta' => array('た', 'ta'), 'chi' => array('ち', 'chi'), 'tsu' => array('つ', 'tsu'), 'te' => array('て', 'te'), 'to' => array('と', 'to'))),
                array('class' => 'column_da', 'link' => true, 'items' => array('da' => array('だ', 'da'), 'di' => array('ぢ', 'ji'), 'du' => array('づ', 'zu'), 'de' => array('で', 'de'), 'do' => array('ど', 'do'))),
                array('class' => 'column_na alone', 'link' => true, 'items' => array('na' => array('な', 'na'), 'ni' => array('に', 'ni'), 'nu' => array('ぬ', 'nu'), 'ne' => array('ね', 'ne'), 'no' => array('の', 'no'))),
                array('class' => 'column_ha double', 'link' => true, 'items' => array('ha' => array('は', 'ha'), 'hi' => array('ひ', 'hi'), 'fu' => array('ふ', 'fu'), 'he' => array('へ', 'he'), 'ho' => array('ほ', 'ho'))),
                array('class' => 'column_ba', 'link' => true, 'items' => array('ba' => array('ぱ', 'ba'), 'bi' => array('ぴ', 'bi'), 'bu' => array('ぷ', 'bu'), 'be' => array('ぺ', 'be'), 'bo' => array('ぽ', 'bo'))),
                array('class' => 'column_pa alone_psound', 'link' => true, 'items' => array('pa' => array('ぱ', 'pa'), 'pi' => array('ぴ', 'pi'), 'pu' => array('ぷ', 'pu'), 'pe' => array('ぺ', 'pe'), 'po' => array('ぽ', 'po'))),
                array('class' => 'column_ma alone', 'link' => true, 'items' => array('ma' => array('ま', 'ma'), 'mi' => array('み', 'mi'), 'mu' => array('む', 'mu'), 'me' => array('め', 'me'), 'mo' => array('も', 'mo'))),
                array('class' => 'column_ya alone', 'link' => true, 'items' => array('ya' => array('や', 'ya'), 'yu' => array('ゆ', 'yu'), 'yo' => array('よ', 'yo'))),
                array('class' => 'column_ra alone', 'link' => true, 'items' => array('ra' => array('ら', 'ra'), 'ri' => array('り', 'ri'), 'ru' => array('る', 'ru'), 're' => array('れ', 're'), 'ro' => array('ろ', 'ro'))),
                array('class' => 'column_wa alone', 'link' => true, 'items' => array('wa' => array('わ', 'wa'), 'wo' => array('を', 'o'))),
                array('class' => 'column_n alone', 'link' => true, 'items' => array('n' => array('ん', 'n'))),
            ),
            'youon' => array(
                array('class' => 'column_kya double', 'link' => false, 'items' => array('kya' => array('きゃ', 'kya'), 'kyu' => array('きゅ', 'kyu'), 'kyo' => array('きょ', 'kyo'))),
                array('class' => 'column_gya', 'link' => false, 'items' => array('gya' => array('きゃ', 'gya'), 'gyu' => array('きゅ', 'gyu'), 'gyo' => array('きょ', 'gyo'))),
                array('class' => 'column_sha double', 'link' => false, 'items' => array('sha' => array('しゃ', 'sha'), 'shu' => array('しゅ', 'shu'), 'sho' => array('しょ', 'sho'))),
                array('class' => 'column_ja', 'link' => false, 'items' => array('ja' => array('じゃ', 'ja'), 'ju' => array('じゅ', 'ju'), 'jo' => array('じょ', 'jo'))),
                array('class' => 'column_cha alone', 'link' => false, 'items' => array('cha' => array('ちゃ', 'cha'), 'chu' => array('ちゅ', 'chu'), 'cho' => array('ちょ', 'cho'))),
                array('class' => 'column_nya alone', 'link' => false, 'items' => array('nya' => array('にゃ', 'nya'), 'nyu' => array('にゅ', 'nyu'), 'nyo' => array('にょ', 'nyo'))),
                array('class' => 'column_hya double', 'link' => false, 'items' => array('hya' => array('ひゃ', 'hya'), 'hyu' => array('ひゅ', 'hyu'), 'hyo' => array('ひょ', 'hyo'))),
                array('class' => 'column_bya', 'link' => false, 'items' => array('bya' => array('びゃ', 'bya'), 'byu' => array('びゅ', 'byu'), 'byo' => array('びょ', 'byo'))),
                array('class' => 'column_pya alone_psound', 'link' => false, 'items' => array('pya' => array('ぴゃ', 'pya'), 'pyu' => array('ぴゅ', 'pyu'), 'pyo' => array('ぴょ', 'pyo'))),
                array('class' => 'column_mya alone', 'link' => false, 'items' => array('mya' => array('みゃ', 'mya'), 'myu' => array('みゅ', 'myu'), 'myo' => array('みょ', 'myo'))),
                array('class' => 'column_rya alone', 'link' => false, 'items' => array('rya' => array('りゃ', 'rya'), 'ryu' => array('りゅ', 'ryu'), 'ryo' => array('りょ', 'ryo'))),
            ),
        ),
    ),
    'katakana' => array(
        'title'  => 'جدول خلاصهٔ کاتاکانا',
        'intro'  => 'این صفحه مرور سریع و فشردهٔ کاتاکاناست: همهٔ صداهای پایه، داکوتن، هانداکوتن و ترکیب‌ها یک‌جا و بدون توضیح اضافه. با کلیک روی هر کاراکتر، کلیپ ترتیب نوشتن آن در همین صفحه پخش می‌شود و دکمهٔ کنارش صدای همان صدا را می‌خواند. کاتاکانا بیشتر برای نوشتن واژه‌های خارجی، نام‌ها و صداها به کار می‌رود؛ همین جدول برای خواندن تابلوها و منوی رستوران‌ها هم به کار می‌آید. برای معنی، واژه‌های نمونه و توضیح کامل هر صدا، صفحهٔ آموزش کاتاکانا را ببینید.',
        'back'   => array('href' => 'katakana.php', 'label' => 'بازگشت به کاتاکانا'),
        'credit' => 'این صفحه بر پایهٔ جدول <a href="https://a1.marugotoweb.jp/en/katakana.php" style="text-decoration: underline;">این سایت</a> ساخته شده است.',
        'groups' => array(
            'seidakuon' => array(
                array('class' => 'column_a alone', 'link' => true, 'items' => array('a' => array('ア', 'a'), 'i' => array('イ', 'i'), 'u' => array('ウ', 'u'), 'e' => array('エ', 'e'), 'o' => array('オ', 'o'))),
                array('class' => 'column_ka double', 'link' => true, 'items' => array('ka' => array('カ', 'ka'), 'ki' => array('キ', 'ki'), 'ku' => array('ク', 'ku'), 'ke' => array('ケ', 'ke'), 'ko' => array('コ', 'ko'))),
                array('class' => 'column_ga', 'link' => true, 'items' => array('ga' => array('ガ', 'ga'), 'gi' => array('ギ', 'gi'), 'gu' => array('グ', 'gu'), 'ge' => array('ゲ', 'ge'), 'go' => array('ゴ', 'go'))),
                array('class' => 'column_sa double', 'link' => true, 'items' => array('sa' => array('サ', 'sa'), 'shi' => array('シ', 'shi'), 'su' => array('ス', 'su'), 'se' => array('セ', 'se'), 'so' => array('ソ', 'so'))),
                array('class' => 'column_za', 'link' => true, 'items' => array('za' => array('ザ', 'za'), 'ji' => array('ジ', 'ji'), 'zu' => array('ズ', 'zu'), 'ze' => array('ゼ', 'ze'), 'zo' => array('ゾ', 'zo'))),
                array('class' => 'column_ta double', 'link' => true, 'items' => array('ta' => array('タ', 'ta'), 'chi' => array('チ', 'chi'), 'tsu' => array('ツ', 'tsu'), 'te' => array('テ', 'te'), 'to' => array('ト', 'to'))),
                array('class' => 'column_da', 'link' => true, 'items' => array('da' => array('ダ', 'da'), 'di' => array('ヂ', 'ji'), 'du' => array('ヅ', 'zu'), 'de' => array('デ', 'de'), 'do' => array('ド', 'do'))),
                array('class' => 'column_na alone', 'link' => true, 'items' => array('na' => array('ナ', 'na'), 'ni' => array('ニ', 'ni'), 'nu' => array('ヌ', 'nu'), 'ne' => array('ネ', 'ne'), 'no' => array('ノ', 'no'))),
                array('class' => 'column_ha double', 'link' => true, 'items' => array('ha' => array('ハ', 'ha'), 'hi' => array('ヒ', 'hi'), 'fu' => array('フ', 'fu'), 'he' => array('ヘ', 'he'), 'ho' => array('ホ', 'ho'))),
                array('class' => 'column_ba', 'link' => true, 'items' => array('ba' => array('バ', 'ba'), 'bi' => array('ビ', 'bi'), 'bu' => array('ブ', 'bu'), 'be' => array('ベ', 'be'), 'bo' => array('ボ', 'bo'))),
                array('class' => 'column_pa alone_psound', 'link' => true, 'items' => array('pa' => array('パ', 'pa'), 'pi' => array('ピ', 'pi'), 'pu' => array('プ', 'pu'), 'pe' => array('ペ', 'pe'), 'po' => array('ポ', 'po'))),
                array('class' => 'column_ma alone', 'link' => true, 'items' => array('ma' => array('マ', 'ma'), 'mi' => array('ミ', 'mi'), 'mu' => array('ム', 'mu'), 'me' => array('メ', 'me'), 'mo' => array('モ', 'mo'))),
                array('class' => 'column_ya alone', 'link' => true, 'items' => array('ya' => array('ヤ', 'ya'), 'yu' => array('ユ', 'yu'), 'yo' => array('ヨ', 'yo'))),
                array('class' => 'column_ra alone', 'link' => true, 'items' => array('ra' => array('ラ', 'ra'), 'ri' => array('リ', 'ri'), 'ru' => array('ル', 'ru'), 're' => array('レ', 're'), 'ro' => array('ロ', 'ro'))),
                array('class' => 'column_wa alone', 'link' => true, 'items' => array('wa' => array('マ', 'wa'), 'wo' => array('ヲ', 'o'))),
                array('class' => 'column_n alone', 'link' => true, 'items' => array('n' => array('ン', 'n'))),
            ),
            'youon' => array(
                array('class' => 'column_kya double', 'link' => false, 'items' => array('kya' => array('キャ', 'kya'), 'kyu' => array('キュ', 'kyu'), 'kyo' => array('キョ', 'kyo'))),
                array('class' => 'column_gya', 'link' => false, 'items' => array('gya' => array('ギャ', 'gya'), 'gyu' => array('ギュ', 'gyu'), 'gyo' => array('ギョ', 'gyo'))),
                array('class' => 'column_sha double', 'link' => false, 'items' => array('sha' => array('シャ', 'sha'), 'shu' => array('シュ', 'shu'), 'sho' => array('ショ', 'sho'))),
                array('class' => 'column_ja', 'link' => false, 'items' => array('ja' => array('ジャ', 'ja'), 'ju' => array('ジュ', 'ju'), 'jo' => array('ジョ', 'jo'))),
                array('class' => 'column_cha alone', 'link' => false, 'items' => array('cha' => array('チャ', 'cha'), 'chu' => array('チュ', 'chu'), 'cho' => array('チョ', 'cho'))),
                array('class' => 'column_nya alone', 'link' => false, 'items' => array('nya' => array('ニャ', 'nya'), 'nyu' => array('ニュ', 'nyu'), 'nyo' => array('ニョ', 'nyo'))),
                array('class' => 'column_hya double', 'link' => false, 'items' => array('hya' => array('ヒャ', 'hya'), 'hyu' => array('ヒュ', 'hyu'), 'hyo' => array('ヒョ', 'hyo'))),
                array('class' => 'column_bya', 'link' => false, 'items' => array('bya' => array('ビャ', 'bya'), 'byu' => array('ビュ', 'byu'), 'byo' => array('ビョ', 'byo'))),
                array('class' => 'column_pya alone_psound', 'link' => false, 'items' => array('pya' => array('ピャ', 'pya'), 'pyu' => array('ピュ', 'pyu'), 'pyo' => array('ピョ', 'pyo'))),
                array('class' => 'column_mya alone', 'link' => false, 'items' => array('mya' => array('ミャ', 'mya'), 'myu' => array('ミュ', 'myu'), 'myo' => array('ミョ', 'myo'))),
                array('class' => 'column_rya alone', 'link' => false, 'items' => array('rya' => array('リャ', 'rya'), 'ryu' => array('リュ', 'ryu'), 'ryo' => array('リョ', 'ryo'))),
            ),
        ),
    ),
);
