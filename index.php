<?php
require_once('lang.php');
require_once('seo.php');

if (isset($_POST['mailme'])) {
    include('jdatetime.class.php');
    $date = new jDateTime(true, true, 'Asia/Tehran');
    $Now = $date->date("Y-m-d H:i", false, false);
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    $headers .= "From: info@MahdiKarimian.ir\r\n";
    $Sent = mail(
        "expert70@gmail.com",
        'پیام از سایت مهدی کریمیان',
        "<div style='font-family: tahoma;font-size: 14px;direction: rtl;text-align: right;background-color: #bfd5b9;box-shadow: 0 0 5px #000000;border: 1px double #000000;border-radius: 8px;padding: 15px;margin: 15px'>
               تاریخ: {$Now}<br>
               نام: {$_POST['name']}<br>
               عنوان: {$_POST['subject']}<br>
               موبایل: {$_POST['mobile']}<br>
               ایمیل: {$_POST['email']}<br>
               متن: {$_POST['message']}",
        $headers
    );
    if ($Sent) {
        header("location: ./?lang={$lang}&Sent=1");
        die();
    } else {
        header("location: ./?lang={$lang}&Sent=0");
        die();
    }
}
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>" dir="<?= $dir ?>">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <?php mks_head([
        'title'       => t('seo_title'),
        'description' => t('meta_description'),
        'lang'        => $lang,
        'path'        => '',
        'canonical'   => mks_lang_url($lang),
        'pageType'    => 'ProfilePage',
        'type'        => 'profile',
        'hreflang'    => true,
        'site'        => true,
        'image'       => 'pic/og-image.png',
        'imageWidth'  => 1200,
        'imageHeight' => 630,
    ]); ?>
    <!-- Favicons -->
    <link rel="apple-touch-icon" sizes="180x180" href="pic/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="pic/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="pic/favicon-16x16.png">
    <link rel="manifest" href="pic/site.webmanifest">
    <link rel="mask-icon" href="pic/safari-pinned-tab.svg" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#ffffff">
    <meta name="theme-color" content="#ffffff">

    <!-- Google Fonts -->
    <!-- <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Raleway:300,300i,400,400i,500,500i,600,600i,700,700i|Poppins:300,300i,400,400i,500,500i,600,600i,700,700i" rel="stylesheet"> -->

    <!-- Vendor CSS Files -->
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/boxicons/css/boxicons.min.css" rel="stylesheet">
    <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

    <!-- Template Main CSS File -->
    <link href="assets/css/variables.css" rel="stylesheet">
    <link href="assets/css/main.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
    <link href="css/global_ml.css" rel="stylesheet">
    <!-- =======================================================
      * Template Name: Squadfree - v4.9.1
      * Template URL: https://bootstrapmade.com/squadfree-free-bootstrap-template-creative/
      * Author: BootstrapMade.com
      * License: https://bootstrapmade.com/license/
      ======================================================== -->
    <?php include("stat.php"); ?>
</head>

<body>
    <!-- ======= Header ======= -->
    <!-- The header layout direction is fixed to LTR (exactly like the original
         site) so the top menu always stays on the right, in every language. -->
    <header id="header" class="fixed-top header-transparent ltr">
        <div class="container d-flex align-items-center justify-content-between">

            <div class="logo">
                <!-- <h1 class="text-light"><a href="./"><span style="font-family: sans-serif">MK70</span></a></h1> -->
                <!-- Uncomment below if you prefer to use an image logo -->
                <a href="https://mahdikarimian.ir/wish.php" data-bs-toggle="tooltip" title="<?= htmlspecialchars(t('logo_tooltip')) ?>"><img src="pic/logo.png" loading="lazy" alt="MK70 Logo" class="img-fluid" width="100%" height="100%"></a>
            </div>

            <nav id="navbar" class="navbar S rtl">
                <ul>
                    <li><a class="nav-link scrollto active" href="./#hero"><?= t('nav_home') ?></a></li>
                    <li><a class="nav-link scrollto" href="./#about"><?= t('nav_about') ?></a></li>
                    <li><a class="nav-link scrollto" href="./#services"><?= t('nav_services') ?></a></li>
                    <li><a class="nav-link scrollto" href="./#cta"><?= t('nav_request') ?></a></li>
                    <li><a class="nav-link scrollto" href="./#contact"><?= t('nav_contact') ?></a></li>
                    <li class="lang-select-item">
                        <form method="get" action="" class="lang-form">
                            <i class="bi bi-translate lang-icon" aria-hidden="true"></i>
                            <label class="None" for="lang-select"><?= htmlspecialchars(t('lang_select')) ?></label>
                            <select name="lang" id="lang-select" class="lang-select" dir="ltr"
                                aria-label="<?= htmlspecialchars(t('lang_select')) ?>"
                                title="<?= htmlspecialchars(t('lang_select')) ?>"
                                onchange="this.form.submit();">
                                <?php /* The current language is only displayed in the closed
                                         box; it is disabled and hidden so the drop-down list
                                         offers only the other languages. */ ?>
                                <option value="" selected disabled hidden><?= htmlspecialchars($LANG_NAMES[$lang]) ?></option>
                                <?php foreach ($AVAILABLE_LANGS as $code): ?>
                                    <?php if ($code === $lang) { continue; } ?>
                                    <option value="<?= $code ?>" lang="<?= $code ?>"><?= htmlspecialchars($LANG_NAMES[$code]) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <noscript><button type="submit" class="lang-go"><?= htmlspecialchars(t('form_send')) ?></button></noscript>
                        </form>
                    </li>
                </ul>
                <i class="bi bi-list mobile-nav-toggle"></i>
            </nav>
            <!-- .navbar -->

        </div>
    </header>
    <!-- End Header -->

    <!-- ======= Hero Section ======= -->
    <section id="hero">
        <div class="hero-container" data-aos="fade-up">
            <h1><?= t('hero_h1') ?></h1>
            <h2><?= t('hero_h2') ?></h2>
            <a href="./#about" class="btn-get-started scrollto"><span class="None">About</span><i class="bx bx-chevrons-down BX"></i></a>
            <?php
            if (isset($_GET['Sent'])) {
                if ($_GET['Sent'] == "1") {
                    ?>
                    <div id="Msg_OK">
                        <?= t('msg_ok') ?>
                    </div>
                    <?php
                } else {
                    ?>
                    <div id="Msg_NotOK">
                        <?= t('msg_error') ?>
                    </div>
                    <?php
                }
            }
            ?>
        </div>
    </section>
    <!-- End Hero -->

    <main id="main">
        <!-- ======= About Section ======= -->
        <section id="about" class="about">
            <div class="container">
                <div class="row no-gutters">
                    <div class="content col-xl-5 d-flex align-items-stretch" data-aos="fade-up">
                        <div class="content">
                            <h3><?= t('about_h3') ?></h3>
                            <p class="text-justify">
                                <?= t('about_p') ?>
                            </p>
                            <a href="./cv/<?= $lang === 'ja' ? 'CV%20Mahdi%20Karimian%20Japanese.pdf' : 'CV_Mahdi_Karimian_English.pdf' ?>" class="about-btn"><?= t('about_cv') ?> <i class="bi bi-cloud-download"></i></a>
                        </div>
                    </div>
                    <div class="col-xl-7 d-flex align-items-stretch">
                        <div class="icon-boxes d-flex flex-column justify-content-center">
                            <div class="row">
                                <div class="col-md-6 icon-box" data-aos="fade-up" data-aos-delay="100">
                                    <i class="bi bi-mortarboard-fill"></i>
                                    <h4><?= t('ib1_h') ?></h4>
                                    <p class="text-justify">
                                        <?= t('ib1_p') ?>
                                    </p>
                                </div>
                                <div class="col-md-6 icon-box" data-aos="fade-up" data-aos-delay="200">
                                    <!-- <i class="bx bx-cube-alt"></i> -->
                                    <img src="pic/kyokushin.png" loading="lazy" alt="the logo of Kyokushin karate" width="40" height="40">
                                    <br><br>
                                    <h4><?= t('ib2_h') ?></h4>
                                    <p class="text-justify">
                                        <?= t('ib2_p') ?>
                                    </p>
                                </div>
                                <div class="col-md-6 icon-box" data-aos="fade-up" data-aos-delay="300">
                                    <i class="bi bi-award"></i>
                                    <h4><?= t('ib3_h') ?></h4>
                                    <p class="text-justify">
                                        <?= t('ib3_p') ?>
                                    </p>
                                </div>
                                <div class="col-md-6 icon-box" data-aos="fade-up" data-aos-delay="400">
                                    <i class="bi bi-music-note-beamed"></i>
                                    <h4><?= t('ib4_h') ?></h4>
                                    <p class="text-justify">
                                        <?= t('ib4_p') ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                        <!-- End .content-->
                    </div>
                </div>

            </div>
        </section>
        <!-- End About Section -->

        <!-- ======= Services Section ======= -->
        <section id="services" class="services">
            <div class="container" data-aos="fade-up">
                <div class="section-title">
                    <h2><?= t('svc_h2') ?></h2>
                    <p class="text-center">
                        <?= t('svc_intro') ?>
                    </p>
                </div>
                <div class="row gy-5">
                    <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="200">
                        <div class="service-item">
                            <div class="img">
                                <img src="assets/img/services-1.jpg" loading="lazy" class="img-fluid" width="100%" height="100%" alt="مسابقات قهرمانی کشور کیوکوشین و کسب مقام سوم کشوری توسط مهدی کریمیان">
                            </div>
                            <div class="details position-relative">
                                <div class="icon">
                                    <i class="SI bi bi-activity"></i>
                                </div>
                                <a href="https://www.kyokushin.ir" class="stretched-link" target="_blank">
                                    <h3><?= t('svc1_h') ?></h3>
                                </a>
                                <p>
                                    <?= t('svc1_p') ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- End Service Item -->

                    <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="300">
                        <div class="service-item">
                            <div class="img">
                                <img src="assets/img/services-2.jpg" loading="lazy" width="100%" height="100%" class="img-fluid" alt="Site Designing and developing by Mahdi Karimian">
                            </div>
                            <div class="details position-relative">
                                <div class="icon">
                                    <i class="SI bi bi-broadcast"></i>
                                </div>
                                <a href="https://www.noor-it.ir" class="stretched-link" target="_blank">
                                    <h3><?= t('svc2_h') ?></h3>
                                </a>
                                <p>
                                    <?= t('svc2_p') ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- End Service Item -->

                    <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="400">
                        <div class="service-item">
                            <div class="img">
                                <img src="assets/img/services-3.jpg" loading="lazy" width="100%" height="100%" class="img-fluid" alt="teaching English conversation in 6 month">
                            </div>
                            <div class="details position-relative">
                                <div class="icon">
                                    <i class="SI bi bi-easel"></i>
                                </div>
                                <a href="https://www.rabbitenglish.ir" class="stretched-link" target="_blank">
                                    <h3><?= t('svc3_h') ?></h3>
                                </a>
                                <p>
                                    <?= t('svc3_p') ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- End Service Item -->

                    <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="500">
                        <div class="service-item">
                            <div class="img">
                                <img src="assets/img/services-4.jpg" loading="lazy" width="100%" height="100%" class="img-fluid" alt="web designing and system analyzing by Mahdi Karimian">
                            </div>
                            <div class="details position-relative">
                                <div class="icon">
                                    <i class="SI bi bi-bounding-box-circles"></i>
                                </div>
                                <a href="https://www.noor-it.ir" class="stretched-link" target="_blank">
                                    <h3><?= t('svc4_h') ?></h3>
                                </a>
                                <p>
                                    <?= t('svc4_p') ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- End Service Item -->

                    <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="600">
                        <div class="service-item">
                            <div class="img">
                                <img src="assets/img/services-5.jpg" loading="lazy" width="100%" height="100%" class="img-fluid" alt="preparing laptop and pc by Mahdi Karimian">
                            </div>
                            <div class="details position-relative">
                                <div class="icon">
                                    <i class="SI bi bi-calendar4-week"></i>
                                </div>
                                <a href="jp/" class="stretched-link">
                                    <h3><?= t('svc5_h') ?></h3>
                                </a>
                                <p>
                                    <?= t('svc5_p') ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- End Service Item -->

                    <div class="col-xl-4 col-md-6" data-aos="zoom-in" data-aos-delay="700">
                        <div class="service-item">
                            <div class="img">
                                <img src="assets/img/services-6.jpg" loading="lazy" width="100%" height="100%" class="img-fluid" alt="teaching BPMN 2.0 and re-engineering of process for organs by Mahdi Karimian">
                            </div>
                            <div class="details position-relative">
                                <div class="icon">
                                    <i class="SI bi bi-chat-square-text"></i>
                                </div>
                                <a href="https://www.bpmniran.ir" class="stretched-link" target="_blank">
                                    <h3><?= t('svc6_h') ?></h3>
                                </a>
                                <p>
                                    <?= t('svc6_p') ?>
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- End Service Item -->
                </div>
            </div>
        </section>
        <!-- End Services Section -->

        <!-- ======= Cta Section ======= -->
        <section id="cta" class="cta">
            <div class="container" data-aos="zoom-in">
                <div class="text-center">
                    <h3><?= t('cta_h3') ?></h3>
                    <p>
                        <?= t('cta_p') ?>
                    </p>
                    <a class="cta-btn scrollto" href="./#inquory"><?= t('cta_button') ?></a>
                </div>
            </div>
        </section>
        <!-- End Cta Section -->

        <!-- ======= Services Section ======= -->
        <section id="inquory" class="services">
            <div class="container">
                <div class="section-title" data-aos="fade-in" data-aos-delay="100">
                    <h2><?= t('inq_h2') ?></h2>
                    <h3 class="None"><?= t('inq_h3') ?></h3>
                </div>
                <div class="row">
                    <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0">
                        <div class="icon-box w-100" data-aos="fade-up">
                            <div class="icon">
                                <i class="bx bxl-dribbble"></i>
                            </div>
                            <h4 class="title"><a href="javascript:Feed(1);"><?= t('inq1_t') ?></a></h4>
                            <p class="description text-justify">
                                <?= t('inq1_d') ?>
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0">
                        <div class="icon-box w-100" data-aos="fade-up" data-aos-delay="100">
                            <div class="icon">
                                <i class="bx bx-file"></i>
                            </div>
                            <h4 class="title"><a href="javascript:Feed(2);"><?= t('inq2_t') ?></a></h4>
                            <p class="description text-justify">
                                <?= t('inq2_d') ?>
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0">
                        <div class="icon-box w-100" data-aos="fade-up" data-aos-delay="200">
                            <div class="icon">
                                <i class="bx bx-tachometer"></i>
                            </div>
                            <h4 class="title"><a href="javascript:Feed(3);"><?= t('inq3_t') ?></a></h4>
                            <p class="description text-justify">
                                <?= t('inq3_d') ?>
                            </p>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-3 d-flex align-items-stretch mb-5 mb-lg-0">
                        <div class="icon-box w-100" data-aos="fade-up" data-aos-delay="300">
                            <div class="icon">
                                <i class="bx bx-world"></i>
                            </div>
                            <h4 class="title"><a href="javascript:Feed(4);"><?= t('inq4_t') ?></a></h4>
                            <p class="description text-justify">
                                <?= t('inq4_d') ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Services Section -->

        <!-- ======= Contact Section ======= -->
        <section id="contact" class="contact section-bg ltr">
            <div class="container" data-aos="fade-up">
                <div class="section-title">
                    <h2><?= t('contact_h2') ?></h2>
                    <p class="<?= $dir ?>">
                        <?= t('contact_p') ?>
                    </p>
                </div>
                <div class="row">
                    <div class="col-lg-6">
                        <div class="info-box mb-4">
                            <i class="bx bx-map"></i>
                            <h3><?= t('addr_h') ?></h3>
                            <p>
                                <?= t('addr_p1') ?>
                                <br>
                                <?= t('addr_p2') ?>
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="info-box  mb-4">
                            <i class="bx bx-envelope"></i>
                            <h3><?= t('email_h') ?></h3>
                            <p>
                                <a href="mailto:info@mahdikarimian.ir">info@MahdiKarimian.ir</a>
                                <br>
                                <a href="mailto:kmahdi70@gmail.com">Kmahdi70@Gmail.com</a>
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6">
                        <div class="info-box  mb-4">
                            <i class="bx bx-phone-call"></i>
                            <h3><?= t('phone_h') ?></h3>
                            <p>
                                (Iran) 0912 323 8133
                                <br>
                                (Japan) 070 9459 4494
                            </p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-6 ">
                        <div class="info-box mb-4 pb-5">
                            <i class="bx bi-telegram"></i>
                            <p class="border-bottom">
                                <a href="https://t.me/kmahdi70">@kmahdi70</a><br>
                                <a href="https://t.me/LearnKyokushin">@LearnKyokushin</a><br>
                                <a href="https://t.me/PHP_Site_Design">@PHP_Site_Design</a><br>
                                <br>
                            </p>
                            <br><br>
                            <i class="bx bi-instagram"></i>
                            <p>
                                <a href="https://instagram.com/kmahdi70">Kmahdi70</a><br>
                                <a href="https://instagram.com/learnkyokushin">LearnKyokushin</a><br>
                                <a href="https://instagram.com/web_design_mk70">web_design_mk70</a><br>
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <form action="./?lang=<?= $lang ?>" method="post" class="php-email-form">
                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <input type="text" name="name" class="form-control" id="name" placeholder="<?= htmlspecialchars(t('form_name')) ?>">
                                </div>
                                <div class="col-md-6 form-group mt-3 mt-md-0">
                                    <input type="email" class="form-control" name="email" id="email" placeholder="<?= htmlspecialchars(t('form_email')) ?>">
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-6 form-group mt-3">
                                    <input type="text" name="mobile" class="form-control" id="mobile" placeholder="<?= htmlspecialchars(t('form_mobile')) ?>" required>
                                </div>
                                <div class="form-group col-md-6 mt-3">
                                    <input type="text" class="form-control <?= $dir ?>" name="subject" id="subject" placeholder="<?= htmlspecialchars(t('form_subject')) ?>">
                                </div>
                            </div>
                            <div class="form-group mt-3">
                                <textarea class="form-control <?= $dir ?>" name="message" id="message" rows="5" placeholder="<?= htmlspecialchars(t('form_message')) ?>"></textarea>
                            </div>
                            <div class="text-center pt-3">
                                <button type="submit" name="mailme" value="1"><?= t('form_send') ?></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Contact Section -->
    </main><!-- End #main -->

    <!-- ======= Footer ======= -->
    <footer id="footer">
        <div class="footer-top">
            <div class="container">
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="footer-info">
                            <!-- <h3>MK70</h3> -->
                            <img src="pic/logo.jpg" loading="lazy" width="100%" height="100%" alt="MK70 Photo" class="img-thumbnail w-25">
                            <p class="pb-3">
                                <em><?= t('footer_info_title') ?></em>
                            </p>
                            <p class="S">
                                Tsukuba - Kasuga<br>
                                Ibaraki - Japan - Asia<br><br>
                                <strong>Phone (Iran):</strong> 09123238133<br>
                                <strong>Phone (Japan):</strong> 07094594494<br>
                                <strong>Email:</strong> info@mahdikarimian.ir<br>
                            </p>
                            <div class="social-links mt-3">
                                <a href="https://twitter/kmahdi70" class="twitter"><span class="None">Twitter</span><i class="BXL bx bxl-twitter"></i></a>
                                <a href="https://facebook.com/kmahdi70" class="facebook"><span class="None">Facebook</span><i class="BXL bx bxl-facebook"></i></a>
                                <a href="https://instagram.com/kmahdi70" class="instagram"><span class="None">Instagram</span><i class="BXL bx bxl-instagram"></i></a>
                                <a href="https://join.skype.com/invite/mQ9O8sdL5cCs" class="google-plus"><span class="None">skype</span><i class="BXL bx bxl-skype"></i></a>
                                <a href="https://www.linkedin.com/in/mkarimian70" class="linkedin"><span class="None">Linkedin</span><i class="BXL bx bxl-linkedin"></i></a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-2 col-md-6 footer-links">
                        <h4><?= t('footer_links_h') ?></h4>
                        <ul>
                            <li><i class="bx bx-chevron-right"></i> <a href="./#hero"><?= t('foot_l1') ?></a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="./#about"><?= t('foot_l2') ?></a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="./#services"><?= t('foot_l3') ?></a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="./#cta"><?= t('foot_l4') ?></a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="./#contact"><?= t('foot_l5') ?></a></li>
                        </ul>
                    </div>

                    <div class="col-lg-2 col-md-6 footer-links">
                        <h4><?= t('footer_svc_h') ?></h4>
                        <ul>
                            <li><i class="bx bx-chevron-right"></i> <a href="https://www.noor-it.ir"><?= t('foot_s1') ?></a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="https://www.bpmniran.ir"><?= t('foot_s2') ?></a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="https://www.rabbitenglish.ir"><?= t('foot_s3') ?></a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="https://www.kyokushin.ir"><?= t('foot_s4') ?></a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="https://www.noor-it.ir"><?= t('foot_s5') ?></a></li>
                            <li><i class="bx bx-chevron-right"></i> <a href="jp/" title="<?= htmlspecialchars(t('foot_s6')) ?>"><?= t('foot_s6') ?></a></li>
                        </ul>
                    </div>

                    <div class="col-lg-4 col-md-6 footer-newsletter">
                        <h4><?= t('news_h') ?></h4>
                        <p>
                            <?= t('news_p') ?>
                        </p>
                        <form action="./?lang=<?= $lang ?>" method="post">
                            <input type="email" name="email"><input type="submit" value="<?= htmlspecialchars(t('news_btn')) ?>">
                        </form>
                        <br>
                        <div class="text-center">
                            <a href="wish.php"><img src="pic/logo.png" loading="lazy" width="25%" height="25%" alt="Make a wish icon" class="" data-bs-toggle="tooltip" title="<?= htmlspecialchars(t('wish_tooltip')) ?>">
                                <h3><?= t('wish_text') ?></h3>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="container">
            <div class="copyright credits ltr">
                Copyright &copy;2023 by <strong><span><a href="https://www.noor-it.ir">MK70</a></span></strong> All Rights Reserved.
            </div>
            <div class="credits None">
                <!-- All the links in the footer should remain intact. -->
                <!-- You can delete the links only if you purchased the pro version. -->
                <!-- Licensing information: https://bootstrapmade.com/license/ -->
                <!-- Purchase the pro version with working PHP/AJAX contact form: https://bootstrapmade.com/squadfree-free-bootstrap-template-creative/ -->
                Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
            </div>
        </div>
    </footer>
    <!-- End Footer -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><span class="None">Top</span><i class="bi bi-arrow-up-short"></i></a>

    <!-- Vendor JS Files -->
    <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

    <!-- Template Main JS File -->
    <script src="assets/js/main.js"></script>
    <script src="js/jquery-3.6.1.min.js"></script>
    <script>
        var FeedData = <?= json_encode($L['feed'], JSON_UNESCAPED_UNICODE) ?>;

        $(function() {
            $("[data-bs-toggle='tooltip']").tooltip();
        });
        $(document).ready(function() {
            $("#Msg_OK").fadeOut(8000);
            // tooltip.show()
        });

        function Feed(dir) {
            if (!FeedData[dir]) {
                return;
            }
            $('#name').focus();
            $('#subject').val(FeedData[dir].subject);
            $('#message').val(FeedData[dir].message);
        }

        /* The template only swaps the hamburger drawer on a click, so a drawer
           opened on a narrow window would stay open (and cover the page) after
           the window is widened past the hamburger breakpoint, where the toggle
           is hidden and cannot close it anymore. */
        function CloseDrawerWhenToggleIsHidden() {
            var navbar = document.getElementById('navbar');
            var toggle = document.querySelector('.mobile-nav-toggle');
            if (!navbar || !toggle || !navbar.classList.contains('navbar-mobile')) {
                return;
            }
            if (window.getComputedStyle(toggle).display === 'none') {
                navbar.classList.remove('navbar-mobile');
                toggle.classList.remove('bi-x');
                toggle.classList.add('bi-list');
            }
        }
        window.addEventListener('resize', CloseDrawerWhenToggleIsHidden);
        window.addEventListener('load', CloseDrawerWhenToggleIsHidden);
    </script>
</body>

</html>
