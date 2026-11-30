<?php
/**
 * lang.php
 * Multilingual content for the personal website of Mahdi Karimian.
 * Languages: ja (Japanese, default), en (English), fa (Persian).
 *
 * The selected language is stored in the session and can be changed with
 * the language combo box in the top navigation menu (?lang=ja|en|fa).
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$AVAILABLE_LANGS = array('ja', 'en', 'fa');
$DEFAULT_LANG    = 'ja';

// Persist the requested language.
if (isset($_GET['lang']) && in_array($_GET['lang'], $AVAILABLE_LANGS, true)) {
    $_SESSION['lang'] = $_GET['lang'];
}

$lang = isset($_SESSION['lang']) ? $_SESSION['lang'] : $DEFAULT_LANG;
if (!in_array($lang, $AVAILABLE_LANGS, true)) {
    $lang = $DEFAULT_LANG;
}

// Writing direction per language (Japanese and English are LTR, Persian is RTL).
$DIRECTIONS = array('ja' => 'ltr', 'en' => 'ltr', 'fa' => 'rtl');
$dir = $DIRECTIONS[$lang];

// Human readable language names (used as the options of the language combo box).
$LANG_NAMES = array(
    'ja' => '日本語',
    'en' => 'English',
    'fa' => 'فارسی',
);

$TEXT = array(

  'ja' => array(
        'meta_description' => 'メフディ・カリミヤン（MK70）の個人サイト：極真空手インストラクター、プログラマー、システムアナリスト、英語・日本語講師。日本語学習サイト JapanDocs も運営。',
        'seo_title'        => 'マフディー・カリミヤン（MK70）｜極真空手インストラクター・プログラマー・語学講師',

        'nav_home'     => 'ホーム',
        'nav_about'    => '当サイトについて',
        'nav_services' => 'サービス内容',
        'nav_request'  => 'サービスのお申し込み',
        'nav_contact'  => 'お問い合わせ',

        'lang_select' => '言語選択',

        'logo_tooltip' => '願い事をしたり、願いを叶えたりしましょう',

        'hero_h1' => 'マヘヂィ・カリミヤンの個人ウェブサイト',
        'hero_h2' => '自己紹介、経験の共有、テクノロジー、スポーツ、家族に関するサービスの提供、および子どもの障害の治療に関する解決策の提供',

        'msg_ok'    => 'メッセージは正常に送信されました',
        'msg_error' => 'メッセージの送信中にエラーが発生しました。もう一度お試しください',

        'about_h3' => 'プロフィール',
        'about_p'  => '私は1979年10月生まれで、テクノロジー、スポーツ、教育の分野で活動しています。聴衆に対して、テーマをシンプルかつ分かりやすく伝えることを心がけており、その姿勢から1989年より教育活動にも積極的に携わっています。2001年に極真会館の武道と出会い、それ以来この分野で活動しています。',
        'about_cv' => '私の履歴書',

        'ib1_h' => 'ソフトウェア・コンピュータエンジニア',
        'ib1_p' => 'IT分野において、様々な業界の公的機関や民間組織と協力し、数多くの大規模な全国規模のプロジェクトを手掛けてきました。特注のコンテンツ管理システムの分析、設計、開発を専門としています。',

        'ib2_h' => '極真空手 5段黒帯',
        'ib2_p' => '空手連盟の1級指導員資格を保有し、フリースタイル大会で複数の全国タイトルを獲得しています。また、極真空手の全国トレーニング責任者を務めています。専門的な持久力および柔軟性トレーニングのコーチ兼設計者でもあります。',

        'ib3_h' => 'IELTS認定資格保持者であり、英語講師です',
        'ib3_p' => 'ネイティブスピーカー方式を用いて、完全な初心者レベルから6ヶ月で会話レベルに達するまで英語会話を指導しています。この方法は自分の子供たちにも実践しており、彼らの第一言語は英語です。',

        'ib4_h' => '音楽とソルフェージュに関心があります',
        'ib4_p' => '数年間、コーランの朗読に積極的に取り組んでいました。また、ドゥドゥク、ハーモニカ、アルトリコーダー、メロディカ、クラリネットなどの管楽器にも興味を持っています。',

        'svc_h2'    => '当校のサービス',
        'svc_intro' => '私は以下の分野に関心を持ち、積極的に活動しており、これらの分野で成果を上げるよう努めています。',

        'svc1_h' => '極真空手の指導',
        'svc1_p' => '極真空手における専門的かつ科学的なトレーニング、フリーファイト、硬い物体の破壊、柔軟性および180度の開脚、チャンピオンシップに向けた集中コース、集中力とスタミナの向上、ならびに障がいのある子どもたちへの指導。',

        'svc2_h' => 'ウェブサイトデザイン講習',
        'svc2_p' => 'ウェブサイトデザインと実装に関する包括的な講習コース。フロントエンド、バックエンド、データベース、カスタムコンテンツ管理システムの設計、ドメイン登録、ホスティングの手配、サイト公開までの完全なパッケージが含まれます。',

        'svc3_h' => '英会話トレーニング',
        'svc3_p' => 'ネイティブスピーカーによる指導法を用いた英会話トレーニングコース。6ヶ月間にわたり、文法の指導は行わず、200の一般的なトピックを通じて、最もよく使われる単語や構文を学びます。',

        'svc4_h' => 'Webベースのシステム開発',
        'svc4_p' => 'さまざまな業界における各種Webベースのシステムおよびユーザーフレンドリーなカスタムコンテンツ管理システムの分析、設計、実装、技術コンサルティング、組織プロセス管理。',

        'svc5_h' => '日本語文字トレーニング',
        'svc5_p' => 'ひらがなとカタカナの2つの文字を用いた日本語の読み書きを集中的に学ぶ5回（各2時間）のセッションに加え、日本語辞書やGoogle翻訳の活用方法についても指導します。',

        'svc6_h' => 'プロセスエンジニアリングコース',
        'svc6_p' => 'プロセス志向の考え方や分析に関するトレーニングコース、小中学生向けのプログラミング言語の構造に関するコース、および中学生向けのゲーム開発コースを用意しています。',

        'cta_h3' => 'サービス依頼',
        'cta_button' => 'サービスを選択',
        'cta_p'  => '様々な分野のサービスをご希望の場合は、ご要望と電話番号をご入力ください。折り返しご連絡いたします。',

        'inq_h2' => 'カテゴリー選択',
        'inq_h3' => 'ご希望のオプションを選択してください',

        'inq1_t' => '極真空手の個人指導',
        'inq1_d' => '極真空手、脂肪燃焼、180度ストレッチおよび体の柔軟性、フリースタイル格闘技、選手権および大会、ボディビルディング、フィットネスに関する指導のコンサルティングおよび手配。',

        'inq2_t' => 'プログラミング個人指導',
        'inq2_d' => 'ウェブデザイン、プログラミング、アルゴリズム、プロセスエンジニアリングおよび分析に関するコースの指導に関するコンサルティングおよび手配。',

        'inq3_t' => '英語個人指導',
        'inq3_d' => 'レベル判定および、初心者レベルからの英会話コース、IELTS対策、4技能の向上に向けたコースの企画・調整。',

        'inq4_t' => 'ひらがな・カタカナ指導',
        'inq4_d' => '日本語には、130文字のひらがなと130文字のカタカナという2つの文字体系があり、これらを5回のレッスンで読み書きを指導します。',

        'contact_h2' => 'お問い合わせ',
        'contact_p'  => '必要に応じて、以下の方法でお問い合わせいただくか、電話番号をお知らせいただければ、こちらから折り返しお電話いたします。',

        'addr_h'  => '住所',
        'addr_p1' => 'この小さな惑星のどこか、同じ空の下で',
        'addr_p2' => '日本、茨城県',

        'email_h' => 'メールアドレス',
        
        'phone_h' => '電話番号',

        'form_name'    => 'お名前',
        'form_email'   => 'メールアドレス',
        'form_mobile'  => '携帯電話番号',
        'form_subject' => '件名',
        'form_message' => 'メッセージ',
        'form_send'    => '送信',

        'footer_info_title' => 'お問い合わせ情報',
        'footer_links_h'    => '役立つリンク',
        'footer_svc_h'      => '当社のサービス',

        'foot_l1' => 'ホーム',
        'foot_l2' => '会社概要',
        'foot_l3' => '当社のサービス',
        'foot_l4' => 'サービスのお申し込み',
        'foot_l5' => 'お問い合わせ',

        'foot_s1' => 'ウェブサイトデザイン',
        'foot_s2' => '組織プロセス分析',
        'foot_s3' => '英会話トレーニング',
        'foot_s4' => '極真空手トレーニング',
        'foot_s5' => 'アイデアのコンサルティングと実現支援',
        'foot_s6' => '日本語学習（JapanDocs）',

        'news_h'   => 'ニュースレター',
        'news_p'   => 'ニュースレターを購読して、当社のトレーニングコースに関する情報を入手してください',
        'news_btn' => '購読する',

        'wish_tooltip' => '願い事をする、または願いを叶える',
        'wish_text'    => '願い事をする、または願いを叶える',

        'feed' => array(
            1 => array('subject' => '極真に関する質問とアドバイス', 'message' => 'こんにちは、極真についてお聞きしたいのですが'),
            2 => array('subject' => 'プログラミングに関する質問とアドバイス', 'message' => 'こんにちは、プログラミングについてお聞きしたいのですが'),
            3 => array('subject' => ' 英会話に関する質問とアドバイス', 'message' => 'こんにちは、英会話についてお聞きしたいのですが'),
            4 => array('subject' => ' ひらがなとカタカナの学習', 'message' => 'こんにちは、日本語の文字の学習についてお聞きしたいのですが'),
        ),
    ),

    /* ===================== Japanese (default) ===================== */
    /* ===================== English ===================== */
    'en' => array(
        'meta_description' => 'Personal website of Mahdi Karimian (MK70): software engineer and system analyst in Japan, Kyokushin Karate instructor and English teacher. Also the JapanDocs Japanese learning site.',
        'seo_title'        => 'Mahdi Karimian (MK70) | Software Engineer, Kyokushin Instructor & Language Teacher',

        'nav_home'     => 'Home',
        'nav_about'    => 'About',
        'nav_services' => 'Services',
        'nav_request'  => 'Request Services',
        'nav_contact'  => 'Contact',

        'lang_select' => 'Select language',

        'logo_tooltip' => 'Make a wish or fulfil a wish',

        'hero_h1' => 'Personal Website',
        'hero_h2' => 'Introduction, sharing experience, services in technology, sports and family, and support for treating children\'s developmental disorders.',

        'msg_ok'    => 'Your message was sent successfully.',
        'msg_error' => 'Error sending the message. Please try again.',

        'about_h3' => 'About Me',
        'about_p'  => 'I was born in October 1979 and work in the fields of technology, sports and education. I always try to explain complex topics in simple, clear language, which led me to start teaching in 1989. I discovered Kyokushin Karate in 2002 and have been active in this discipline ever since.',
        'about_cv' => 'My Resume',

        'ib1_h' => 'Software Computer Engineer',
        'ib1_p' => 'I have delivered several large-scale national IT projects and have collaborated with public and private organisations across various industries. I specialise in the analysis, design and development of custom content management systems.',

        'ib2_h' => 'Kyokushin Karate Black Belt, 5th Dan',
        'ib2_p' => 'Holder of a level-1 coaching certificate from the Karate Federation, with several national placings in full-contact competitions and national head of education in the Kyokushin Kenpo style. Coach and designer of specialised endurance and flexibility training.',

        'ib3_h' => 'IELTS Certified & English Teacher',
        'ib3_p' => 'Using the native-language method, I teach English conversation from complete beginner to conversational level in six months. I applied this method to my own children, whose first language is English.',

        'ib4_h' => 'Interested in Music and Solfège',
        'ib4_p' => 'I spent several years reciting the Quran and I am fond of wind instruments such as the Duduk, Harmonica, Flute Recorder, Melodica and Clarinet.',

        'svc_h2'    => 'Our Services',
        'svc_intro' => 'I have an interest and activity in the following fields, and I strive to make a real contribution in each of them.',

        'svc1_h' => 'Teaching Kyokushin Karate',
        'svc1_p' => 'Professional and scientific Kyokushin Karate instruction, full-contact sparring, breaking hard objects, physical flexibility and 180-degree splits, intensive championship courses, improved focus and endurance, and work with children who have special needs.',

        'svc2_h' => 'Teaching Website Design',
        'svc2_p' => 'A comprehensive course on designing and building websites, covering the full front-end and back-end package, databases, custom CMS design, domain registration, hosting allocation and uploading the site.',

        'svc3_h' => 'Teaching English Conversation',
        'svc3_p' => 'An English conversation course based on the native-language method. Over six months, without learning grammar, you acquire the most-used words and structures through 200 common topics.',

        'svc4_h' => 'Web System Development',
        'svc4_p' => 'Analysis, design and implementation of all kinds of web systems and user-friendly custom content management systems across various industries, technology consulting, and management of organisational processes.',

        'svc5_h' => 'Teaching Japanese KANA',
        'svc5_p' => 'Reading and writing Japanese in its two scripts, Hiragana and Katakana, taught intensively over five two-hour sessions, plus how to use a Japanese dictionary and Google Translate.',

        'svc6_h' => 'Process Engineering Course',
        'svc6_p' => 'A course on process thinking and analysis, the structure of programming languages for primary and middle-school children, and a game-development course for high-school students.',

        'cta_h3' => 'Request Services',
        'cta_button' => 'Choose a Service',
        'cta_p'  => 'To receive services in any of these fields, enter your request and phone number and I will contact you as soon as possible.',

        'inq_h2' => 'Select a Category',
        'inq_h3' => 'Please choose the option you want',

        'inq1_t' => 'Private Kyokushin Lessons',
        'inq1_d' => 'Consultation and arrangement for Kyokushin, fat-burning, 180-degree flexibility, full-contact sparring, championship and competition, bodybuilding and fitness courses.',

        'inq2_t' => 'Private Programming Lessons',
        'inq2_d' => 'Consultation and arrangement for website design, programming, algorithms, and process engineering and analysis courses.',

        'inq3_t' => 'Private English Lessons',
        'inq3_d' => 'Level assessment and arrangement of courses for English conversation from the basics, IELTS, and improving the four skills.',

        'inq4_t' => 'Hiragana and Katakana Training',
        'inq4_d' => 'Japanese has two scripts: Hiragana with 130 characters and Katakana with 130 characters. Reading and writing both scripts is taught over five sessions.',

        'contact_h2' => 'Contact Us',
        'contact_p'  => 'If needed, you can reach me through the following ways, or send your phone number and I will contact you.',

        'addr_h'  => 'Address',
        'addr_p1' => 'Somewhere on our small planet, under the same sky',
        'addr_p2' => 'Ibaraki, Japan',

        'email_h' => 'Email',
        'phone_h' => 'Phone',

        'form_name'    => 'Your Name',
        'form_email'   => 'Email',
        'form_mobile'  => 'Mobile',
        'form_subject' => 'Subject',
        'form_message' => 'Message',
        'form_send'    => 'Send',

        'footer_info_title' => 'Contact Me Information',
        'footer_links_h'    => 'Useful Links',
        'footer_svc_h'      => 'Our Services',

        'foot_l1' => 'Home',
        'foot_l2' => 'About',
        'foot_l3' => 'Services',
        'foot_l4' => 'Request Services',
        'foot_l5' => 'Contact',

        'foot_s1' => 'Website Design',
        'foot_s2' => 'Organisational Process Analysis',
        'foot_s3' => 'English Conversation Training',
        'foot_s4' => 'Kyokushin Karate Training',
        'foot_s5' => 'Consulting and Realising Your Idea',
        'foot_s6' => 'Japanese Lessons (JapanDocs)',

        'news_h'   => 'Newsletter',
        'news_p'   => 'Subscribe to our newsletter to hear about our training courses.',
        'news_btn' => 'Subscribe',

        'wish_tooltip' => 'Make a wish or fulfil a wish',
        'wish_text'    => 'Make or Fulfill a Wish',

        'feed' => array(
            1 => array('subject' => 'Question and consultation about Kyokushin', 'message' => 'Hello, I would like to ask about Kyokushin '),
            2 => array('subject' => 'Question and consultation about programming', 'message' => 'Hello, I would like to ask about programming '),
            3 => array('subject' => 'Question and consultation about English conversation', 'message' => 'Hello, I would like to ask about English conversation '),
            4 => array('subject' => 'Hiragana and Katakana training', 'message' => 'Hello, I would like to ask about learning Japanese script '),
        ),
    ),

    /* ===================== Persian ===================== */
    'fa' => array(
        'meta_description' => 'سایت شخصی مهدی کریمیان (MK70): برنامه‌نویس و تحلیلگر سیستم، مربی کیوکوشین کاراته و مدرس زبان در ژاپن؛ همراه با آموزش زبان ژاپنی JapanDocs.',
        'seo_title'        => 'مهدی کریمیان (MK70) | برنامه‌نویس، تحلیلگر سیستم، مربی کیوکوشین و مدرس زبان',

        'nav_home'     => 'خانه',
        'nav_about'    => 'درباره ما',
        'nav_services' => 'خدمات ما',
        'nav_request'  => 'درخواست خدمات',
        'nav_contact'  => 'تماس با ما',

        'lang_select' => 'انتخاب زبان',

        'logo_tooltip' => 'یک آرزو کن یا یک آرزو برآورده کن',

        'hero_h1' => 'سایت شخصی مهدی کریمیان',
        'hero_h2' => 'معرفی، ارائه تجربیات، عرضه خدمات در حوزه فناوری، ورزش، خانواده و ارائه راهکار در درمان اختلالات کودکان',

        'msg_ok'    => 'پیام شما با موفقیت ارسال گردید',
        'msg_error' => 'خطا در ارسال پیام، لطفا مجدد تلاش بفرمایید',

        'about_h3' => 'درباره من',
        'about_p'  => 'من متولد مهر ماه 1358 هستم و در حوزه‌های فناوری، ورزش و آموزش فعالیت میکنم، در منظر مخاطبین، مباحث را به بیانی ساده و بدور از پیچیدگی می‌رسانم و این مرا بر آن داشت که در حوزه تدریس از سال 1368 فعال باشم. از سال 1381 با ورزش رزمی کیوکوشین آشنا شدم و تاکنون در این رشته فعالیت می‌نمایم.',
        'about_cv' => 'رزومه من',

        'ib1_h' => 'مهندس کامپیوتر نرم افزار',
        'ib1_p' => 'در حوزه IT چند پروژه ملی و در مقیاس بزرگ انجام داده‌ام، با سازمان‌های دولتی و خصوصی در صنایع مختلف همکاری داشته‌ام. متخصص تحلیل، طراحی و توسعه سیستمهای مدیریت محتوای سفارشی هستم.',

        'ib2_h' => 'کمربند مشکی دان 5 کیوکوشین کاراته',
        'ib2_p' => 'دارای حکم مربیگری درجه 1 از فدراسیون کاراته، کسب چندین مقام کشوری در مسابقات سبکهای آزاد و رئیس آموزش کشور در سبک کیوکوشین کنپو. مربی و طراح تمرینات تخصصی استقامتی و انعطاف بدنی.',

        'ib3_h' => 'دارای مدرک IELTS و مدرس زبان انگلیسی',
        'ib3_p' => 'با روش زبان مادری، مکالمه زبان انگلیسی را در 6 ماه از سطح کاملا مبتدی تا مکالمه، آموزش می‌دهم. این روش را بر روی فرزندان خود اجرا کردم و زبان اول ایشان انگلیسی می‌باشد.',

        'ib4_h' => 'علاقمند به موسیقی و سلفژ',
        'ib4_p' => 'چند سال در زمینه قرائت قرآن فعالیت داشتم و به سازهای بادی مثل دودوک، هارمونیکا، فلوت ریکوردر ، ملودیکا و کلارینت علاقمند هستم.',

        'svc_h2'    => 'خدمات ما',
        'svc_intro' => 'من در حوزه‌های زیر علاقه و فعالیت دارم و تلاش میکنم در این رشته‌ها حرفی برای گفتن داشته باشم.',

        'svc1_h' => 'آموزش کیوکوشین کاراته',
        'svc1_p' => 'آموزش تخصصی و علمی کیوکوشین کاراته، مبارزات آزاد، شکستن اجسام سخت، انعطاف بدنی و 180 درجه، دوره‌های فشرده قهرمانی، افزایش تمرکز و استقامت و کار با کودکان دارای اختلال.',

        'svc2_h' => 'آموزش طراحی سایت',
        'svc2_p' => 'دوره جامع آموزش طراحی و پیاده سازی وبسایت شامل پکیج کامل فرانت اند، بک اند، دیتابیس، طراحی سیستم مدیریت محتوای سفارشی، ثبت دامنه، تخصیص هاستینگ و آپلود سایت.',

        'svc3_h' => 'آموزش مکالمه زبان انگلیسی',
        'svc3_p' => 'دوره آموزش مکالمه به زبان انگلیسی با روش زبان مادری، در یک دوره 6 ماهه، بدون آموزش گرامر، یادگیری پراستفاده ترین کلمات و ساختارها با 200 موضوع متداول.',

        'svc4_h' => 'توسعه سیستم‌های تحت وب',
        'svc4_p' => 'تحلیل، طراحی و پیاده سازی انواع سیستم‌های تحت وب و سیستم‌های مدیریت محتوای سفارشی کاربر پسند در صنایع مختلف، مشاوره در حوزه فناوری، مدیریت فرآیندهای سازمانی.',

        'svc5_h' => 'آموزش رسم الخط ژاپنی',
        'svc5_p' => 'آموزش خواندن و نوشتن زبان ژاپنی با دو نوع رسم الخط هیراگانا و کاتاکانا بصورت فشرده، در پنج جلسه دو ساعته و همچنین آموزش استفاده از دیکشنری ژاپنی و گوگل ترنسلیت.',

        'svc6_h' => 'دوره مهندسی فرآیند',
        'svc6_p' => 'دوره آموزشی نگرش و تحلیل فرآیندی، ساختار زبان‌های برنامه نویسی برای کودکان مقطع دبستان و راهنمایی، و دوره بازی سازی برای مقطع دبیرستان تدارک دیده شده است.',

        'cta_h3' => 'درخواست خدمات',
        'cta_button' => 'انتخاب خدمات',
        'cta_p'  => 'جهت دریافت خدمات در حوزه‌های مختلف، درخواست و شماره خود را وارد نمایید تا در اسرع وقت با شما تماس حاصل نمایم.',

        'inq_h2' => 'انتخاب دسته',
        'inq_h3' => 'گزینه مورد نظر خود را انتخاب نمایید',

        'inq1_t' => 'تدریس خصوصی کیوکوشین',
        'inq1_d' => 'مشاوره و هماهنگی جهت تدریس دوره‌های کیوکوشین، چربی سوزی، 180 درجه و انعطاف بدنی، مبارزه آزاد، قهرمانی و مسابقات، بدنسازی و فیتنس.',

        'inq2_t' => 'تدریس خصوصی برنامه نویسی',
        'inq2_d' => 'مشاوره و هماهنگی جهت تدریس دوره‌های طراحی سایت، برنامه نویسی، الگوریتم، مهندسی و تحلیل فرآیند.',

        'inq3_t' => 'تدریس خصوصی انگلیسی',
        'inq3_d' => 'تعیین سطح و هماهنگی جهت برگزاری دوره‌های مکالمه زبان انگلیسی از پایه، آیلتس و ارتقاء مهارت‌های چهارگانه.',

        'inq4_t' => 'آموزش هیراگانا و کاتاکانا',
        'inq4_d' => 'زبان ژاپنی شامل دو نوع نوشتار هیراگانا شامل 130 حرف و کاتاکانا شامل 130 حرف میباشد که در 5 جلسه خواندن و نوشتن این دو نوع خط آموزش داده میشود.',

        'contact_h2' => 'ارتباط با ما',
        'contact_p'  => 'در صورت نیاز میتوانید از طریق راه‌های ذیل با من در ارتباط باشید یا شماره خود را ارسال نمایید تا با شما تماس بگیرم.',

        'addr_h'  => 'آدرس',
        'addr_p1' => 'یه جایی روی کره کوچک ما، زیر همین آسمان',
        'addr_p2' => 'ژاپن، ایباراکی',

        'email_h' => 'ایمیل',
        'phone_h' => 'شماره تماس',

        'form_name'    => 'نام شما',
        'form_email'   => 'ایمیل',
        'form_mobile'  => 'موبایل',
        'form_subject' => 'موضوع',
        'form_message' => 'متن پیام',
        'form_send'    => 'ارسال',

        'footer_info_title' => 'اطلاعات تماس',
        'footer_links_h'    => 'لینکهای مفید',
        'footer_svc_h'      => 'خدمات ما',

        'foot_l1' => 'خانه',
        'foot_l2' => 'درباره ما',
        'foot_l3' => 'خدمات ما',
        'foot_l4' => 'درخواست خدمات',
        'foot_l5' => 'ارتباط با ما',

        'foot_s1' => 'طراحی سایت',
        'foot_s2' => 'تحلیل فرآیند سازمانی',
        'foot_s3' => 'آموزش مکالمه انگلیسی',
        'foot_s4' => 'آموزش کیوکوشین کاراته',
        'foot_s5' => 'مشاوره و اجرای ایده شما',
        'foot_s6' => 'آموزش زبان ژاپنی (JapanDocs)',

        'news_h'   => 'خبرنامه',
        'news_p'   => 'جهت اطلاع از دوره‌های آموزشی ما در خبرنامه عضو شوید',
        'news_btn' => 'عضویت',

        'wish_tooltip' => 'یک آرزو کن یا آرزویی را برآورده کن',
        'wish_text'    => 'Make or Fulfill a Wish',

        'feed' => array(
            1 => array('subject' => ' سوال و مشاوره در خصوص کیوکوشین', 'message' => 'با سلام، در مورد کیوکوشین میخواستم بپرسم '),
            2 => array('subject' => ' سوال و مشاوره در خصوص برنامه نویسی', 'message' => 'با سلام، در مورد برنامه نویسی میخواستم بپرسم '),
            3 => array('subject' => ' سوال و مشاوره در خصوص مکالمه انگلیسی', 'message' => 'با سلام، در مورد مکالمه انگلیسی میخواستم بپرسم '),
            4 => array('subject' => ' آموزش هیراگانا و کاتاکانا', 'message' => 'با سلام، در مورد آموزش رسم الخط ژاپنی میخواستم بپرسم '),
        ),
    ),
);

$L = $TEXT[$lang];

/**
 * Translate a key into the currently selected language.
 */
function t($key)
{
    global $L;
    return isset($L[$key]) ? $L[$key] : $key;
}

/**
 * Inline flag icon (no external assets required).
 * Kept for reference: the language combo box replaced the flag switcher in
 * the top menu, but the icons can be re-used next to it at any time.
 */
function flag_icon($code)
{
    switch ($code) {
        case 'ja': // Japan
            return '<svg viewBox="0 0 60 40" role="img" aria-label="日本語" focusable="false">'
                . '<rect width="60" height="40" fill="#ffffff" stroke="#d9d9d9" stroke-width="1"/>'
                . '<circle cx="30" cy="20" r="11" fill="#bc002d"/></svg>';

        case 'en': // United Kingdom (Union Jack)
            return '<svg viewBox="0 0 60 40" role="img" aria-label="English" focusable="false">'
                . '<rect width="60" height="40" fill="#012169"/>'
                . '<path d="M0,0 L60,40 M60,0 L0,40" stroke="#ffffff" stroke-width="8"/>'
                . '<path d="M0,0 L60,40 M60,0 L0,40" stroke="#c8102e" stroke-width="4"/>'
                . '<path d="M30,0 V40 M0,20 H60" stroke="#ffffff" stroke-width="13"/>'
                . '<path d="M30,0 V40 M0,20 H60" stroke="#c8102e" stroke-width="8"/></svg>';

        case 'fa': // Iran
            return '<svg viewBox="0 0 60 40" role="img" aria-label="فارسی" focusable="false">'
                . '<rect width="60" height="40" fill="#ffffff" stroke="#d9d9d9" stroke-width="1"/>'
                . '<rect width="60" height="13.33" fill="#239f40"/>'
                . '<rect y="26.67" width="60" height="13.33" fill="#da0000"/>'
                . '<g fill="none" stroke="#da0000" stroke-width="1.6" stroke-linecap="round">'
                . '<path d="M21,22 c0,-3 2,-4 4,-3 c1,0.6 1,2 0.4,3.4"/>'
                . '<path d="M30,13 v9 c0,2 -1.6,3 -3,2.4"/>'
                . '<path d="M34,22 c0,-3 1.6,-4 3,-3 c1.6,1 1.6,3.6 0.4,4.6"/>'
                . '</g></svg>';
    }
    return '';
}

/**
 * Build the current URL with a different language selected.
 */
function lang_url($code)
{
    return '?lang=' . urlencode($code);
}
