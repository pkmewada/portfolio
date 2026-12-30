<?php require_once __DIR__ . '/../includes/asset-helpers.php'; ?>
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
        href="[fonts.googleapis.com](https://fonts.googleapis.com/css2?family=Funnel+Display:wght@300..800&display=swap)"
        rel="stylesheet">
    <link
        href="[fonts.googleapis.com](https://fonts.googleapis.com/css2?family=Mozilla+Text:wght@200..700&display=swap)"
        rel="stylesheet">

    <!-- Plugins & Core Styles -->
    <link rel="stylesheet" href="assets/css/plugins.css">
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


    <div id="smooth-wrapper">


        <div id="smooth-content">

            <main class="o-hidden">



                <!-- ==================== Start Header ==================== -->

                <header class="pg-hero">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-2">
                                <div class="pt-15px">
                                    <span class="butn-bord-sm mb-15px">Works</span>
                                </div>
                            </div>
                            <div class="col-lg-10">
                                <div>
                                    <h1 class="fs-80 text-uppercase"><span class="opacity-7 d-inline">Performance</span> <br> Marketing</h1>
                                </div>
                            </div>
                        </div>
                    </div>
                </header>

                <!-- ==================== End Header ==================== -->



                <!-- ==================== Start Works ==================== -->
                <section id="portfolio" class="portfolio-style3 campaign-works">
                    <!-- ==================== Works ==================== -->

                    <div class="container">
                        <div class="cardStacking">
                            <div class="cardStacking__cards">

                                <div class="stackCard mb-20px">
                                    <div class="item fit-img h-600px border-radius-30px o-hidden position-relative">
                                        <div class="shot"><img src="assets/images/1.jpg" alt="Kids Fashion Brand - ad campaign results"></div>
                                        <div class="tags">
                                            <span>Meta Ads · Sales</span>
                                        </div>
                                        <div class="text w-100 text-align-center">
                                            <h2>Kids Fashion Brand</h2>
                                            <p>Purchase campaigns and festive Instagram posts that turn reach into orders.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="stackCard mb-20px">
                                    <div class="item fit-img h-600px border-radius-30px o-hidden position-relative">
                                        <div class="shot"><img src="assets/images/2.jpg" alt="Real Estate Project - ad campaign results"></div>
                                        <div class="tags">
                                            <span>Lead Generation</span>
                                        </div>
                                        <div class="text w-100 text-align-center">
                                            <h2>Real Estate Project</h2>
                                            <p>Apartment leads, brochure downloads and remarketing to site visitors.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="stackCard mb-20px">
                                    <div class="item fit-img h-600px border-radius-30px o-hidden position-relative">
                                        <div class="shot"><img src="assets/images/3.jpg" alt="Winter Collection Launch - ad campaign results"></div>
                                        <div class="tags">
                                            <span>E-commerce Sales</span>
                                        </div>
                                        <div class="text w-100 text-align-center">
                                            <h2>Winter Collection Launch</h2>
                                            <p>Catalog, conversion and remarketing ads working together to drive purchases.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="stackCard mb-20px">
                                    <div class="item fit-img h-600px border-radius-30px o-hidden position-relative">
                                        <div class="shot"><img src="assets/images/4.jpg" alt="Gym Memberships, Indore - ad campaign results"></div>
                                        <div class="tags">
                                            <span>Local Lead Gen</span>
                                        </div>
                                        <div class="text w-100 text-align-center">
                                            <h2>Gym Memberships, Indore</h2>
                                            <p>Local lead ads for memberships, weight loss and strength programs.</p>
                                        </div>
                                    </div>
                                </div>

                                <div class="stackCard">
                                    <div class="item fit-img h-600px border-radius-30px o-hidden position-relative">
                                        <div class="shot"><img src="assets/images/5.jpg" alt="Distributor &amp; Wholesale Network - ad campaign results"></div>
                                        <div class="tags">
                                            <span>B2B Lead Gen</span>
                                        </div>
                                        <div class="text w-100 text-align-center">
                                            <h2>Distributor &amp; Wholesale Network</h2>
                                            <p>Enquiry campaigns to reach distributors, wholesalers and retailers.</p>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                </section>

                <!-- ==================== End Works ==================== -->



                <?php include dirname(__DIR__) . '/includes/footer.php'; ?>
