<?php
header('Cache-Control: no-cache, must-revalidate');
require_once dirname(__DIR__) . '/includes/asset-helpers.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <meta name="description" content="MqQLUS - Creative Digital Agency Single Page">
    <title>Mqlus — Creative Digital Agency</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="assets/images/favicon.ico">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@100..900&display=swap" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Funnel+Display:wght@300..800&display=swap"
        rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Mozilla+Text:wght@200..700&display=swap"
        rel="stylesheet">

    <!-- Plugins & Core Styles -->
    <link rel="stylesheet" href="<?php echo asset_url('assets/css/plugins.css'); ?>">
    <link rel="stylesheet" href="<?php echo asset_url('assets/css/style.css'); ?>">
</head>

<body class="main-bg">

    <!-- ==================== Loading ==================== -->
    <div class="loader-wrap">
        <svg viewBox="0 0 1000 1000" preserveAspectRatio="none">
            <path id="svg" d="M0,1005S175,995,500,995s500,5,500,5V0H0Z"></path>
        </svg>
        <div class="loader-wrap-heading">
            <div class="load-text">
                <span>M</span><span>Q</span><span>l</span><span>u</span><span>s</span>
            </div>
        </div>
    </div>

    <!-- Cursor & Progress -->
    <div class="cursor"></div>
    <div class="progress-wrap cursor-pointer">
        <svg class="progress-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
            <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
        </svg>
    </div>

    <!-- ==================== Navbar ==================== -->
    <nav class="navbar navbar-expand-lg">
        <div class="container">
            <a class="logo" href="./">
                <img src="assets/images/logo-logo.webp" alt="Mqlus" class="w-160px">
            </a>

            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="icon-bar"><i class="fas fa-bars"></i></span>
            </button>
            <div class="collapse navbar-collapse justify-content-center" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item"><span class="rolling-text"></span></a>
                    </li>
                    <li class="nav-item"><span
                            class="rolling-text"></span></a></li>
                    <li class="nav-item"><span
                            class="rolling-text"></span></a></li>
                    <li class="nav-item"><span
                            class="rolling-text"></span></a></li>

                </ul>
            </div>

            <a href="#contact" class="butn-arrow butn-rounded">
                <span class="text-uppercase fs-14 fw-500">Let's Talk</span>
                <span class="arrow-icon">
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M7 11.5H17.0635M17.0635 11.5L12.5635 7M17.0635 11.5L12.5635 16"></path>
                    </svg>
                    <svg viewBox="0 0 24 24" fill="none">
                        <path d="M7 11.5H17.0635M17.0635 11.5L12.5635 7M17.0635 11.5L12.5635 16"></path>
                    </svg>
                </span>
            </a>

        </div>
    </nav>


    <!-- ==================== Smooth Scroll Wrapper ==================== -->
    <div id="smooth-wrapper">
        <div id="smooth-content">
            <main>

                <section class="work-overview">

                    <div class="container">

                        <!-- ================= Row 1 ================= -->
                        <div class="row-one">

                            <!-- 70% -->
                            <div class="work-title">
                                <h2>WORK <br> OVERVIEW</h2>
                            </div>

                            <!-- 30% -->
                            <div class="work-logo">
                                <img src="assets/images/shape1.png" alt="">
                            </div>

                        </div>

                        <!-- ================= Row 2 ================= -->
                        <div class="row-two">

                            <!-- 30% -->
                            <div class="left-info">

                                <div class="client">
                                    <span class="title">CLIENT</span>

                                    <div class="author-details">
                                        <h5>Home Rahi</h5>
                                        <span>Real Estate Technology</span>
                                    </div>
                                </div>

                                <div class="services">
                                    <span class="title">SERVICES</span>

                                    <p>
                                        Performance Marketing<br>
                                        Social Media Marketing <br>
                                        Influencer Marketing
                                    </p>
                                </div>

                            </div>

                            <!-- 70% -->
                            <div class="right-info">

                                <div class="middle">
                                    <span>OUR</span>
                                    <span>APPROACH</span>
                                    <div class="line"></div>
                                </div>

                                <div class="author-about">
                                    <span class="title"></span>

                                    <p>
                                        Home Rahi is a real estate SaaS platform designed to simplify the process of buying, selling, and renting properties, with its operations currently focused on Indore. Our goal was to build brand awareness, establish a strong local presence, and introduce the platform to the right audience in a competitive real estate market.<br><br>

                                        We brought together performance marketing, social media campaigns, influencer collaborations, and on-ground shoots to create a more engaging and locally relevant brand presence. From developing campaign creatives and producing promotional content to executing targeted ad campaigns and collaborating with influencers, our approach focused on reaching potential property buyers, sellers, tenants, and owners. By combining paid reach with authentic content and local storytelling, we helped Home Rahi strengthen its visibility and generate promising results across its marketing initiatives.
                                </div>

                            </div>

                        </div>

                        <div class="stats">

                            <div class="stat">
                                <h3 class="counter" data-target="Performance-Driven">0</h3>
                                <p>Paid Campaign Strategy</p>
                            </div>

                            <div class="stat">
                                <h3 class="counter" data-target="Local Market Focus">0</h3>
                                <p>Indore Audience Targeting</p>
                            </div>

                            <div class="stat">
                                <h3 class="counter" data-target="Multi-Channel">0</h3>
                                <p>Ads, Social & Influencers</p>
                            </div>

                            <div class="stat">
                                <h3 class="counter" data-target="On-Ground">0</h3>
                                <p>Shoots & Promotional Content</p>
                            </div>

                        </div>

                    </div>

                </section>





                <!-- ==================== Start Section ==================== -->

                <div class="portfolio-elegant">
                    <div class="container-xxl">
                        <div class="work-boxs">
                            <div class="item cursor-pointer">
                                <div class="w-100">
                                    <div class="bg-img" data-background="assets/images/works-4-1.webp">
                                    </div>
                                </div>
                            </div>
                            <div class="item cursor-pointer">
                                <div class="w-100">
                                    <div class="bg-img" data-background="assets/images/works-4-2.webp">
                                    </div>
                                </div>
                            </div>
                            <div class="item cursor-pointer">
                                <div class="w-100">
                                    <div class="bg-img" data-background="assets/images/works-4-3.webp">
                                    </div>
                                </div>
                            </div>
                            <div class="item cursor-pointer">
                                <div class="w-100">
                                    <div class="bg-img" data-background="assets/images/works-4-4.webp">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <br><br><br><br>

                <?php include dirname(__DIR__) . '/includes/footer.php'; ?>