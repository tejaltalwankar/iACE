<?php
    function getCurrentUrl() {
        $protocol = 'http';
        if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') {
            $protocol = 'https://';
        }

        $host = $_SERVER['HTTP_HOST'];

        $requestUri = $_SERVER['REQUEST_URI']; 

        $fullUrl = $protocol . '://' . $host . $requestUri;

        $parts = explode('/', rtrim($fullUrl, '/'));

        $lastPart = end($parts);

        return $lastPart;
    }

    $url = "https://admin.iace.ac.in/api/v1/seoBlogDetails/".getCurrentUrl();
    // $url = "http://127.0.0.1:8000/api/v1/seoBlogDetails/".getCurrentUrl();
    // $url = "http://127.0.0.1/api/v1/seoBlogDetails/".getCurrentUrl();

    $metaTitle = "Automobile | International Automobile Centre of Excellence";
    $metaDescription = "International Automobile Centre of Excellence, a joint venture of Government of Gujarat and Maruti Suzuki India Limited.  India's first of its institution for automobile training with 'state-of-the-art' infrastructure. iACE training and learning methodology works on 80% Hands On Skill and 20% Classroom Knowledge. ";

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);

    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "GET");

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

    $response = curl_exec($ch);

    if ($response === false) {
        $error = curl_error($ch);
        // echo 'Curl error: ' . $error;
    } else {
        $value = json_decode($response, true);

        $metaTitle = @$value['data']['meta_title'] ?? "Automobile | International Automobile Centre of Excellence";
        $metaDescription = @$value['data']['meta_description'] ?? "International Automobile Centre of Excellence, a joint venture of Government of Gujarat and Maruti Suzuki India Limited.  India's first of its institution for automobile training with 'state-of-the-art' infrastructure. iACE training and learning methodology works on 80% Hands On Skill and 20% Classroom Knowledge. ";
        $canonical_url = @$value['data']['slug'] ? "https://www.iace.ac.in/blogs/" . $value['data']['slug'] : "https://www.iace.ac.in";

    }
    curl_close($ch);

    // $blogdata_url = "http://127.0.0.1/iACE_backend/iACE/api/v1/articles/blogs/".@$value['data']['slug'];
    $blogdata_url = "https://admin.iace.ac.in/api/v1/articles/blogs/".@$value['data']['slug'];

    $blog_curl = curl_init();

    curl_setopt($blog_curl, CURLOPT_URL, $blogdata_url);

    curl_setopt($blog_curl, CURLOPT_CUSTOMREQUEST, "GET");

    curl_setopt($blog_curl, CURLOPT_RETURNTRANSFER, true);

    curl_setopt($blog_curl, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));

    $response_blog = curl_exec($blog_curl);

    if($response_blog === false){

    } else {
        $response_data = json_decode($response_blog);
        $image = @$response_data->data->image ?? "";
        $published_date = @$response_data->data->published_on ?? "";
        if($published_date != ""){
            $dateSpan = "This Article is From <span class='news-date'>$published_date</span>";
        } else {
            $dateSpan = '';
        }
        $title = @$response_data->data->title ?? "Not Found";
        $descriptionDataNew = @$response_data->data->article_contents[0]->description;

        $titleClasses = $title === "Not Found" ? "section-title text-center": "article-title mb-4";
        $sharingDisplay = $title === "Not Found" ? "style='display:none'": "";
        
        // For pretty html
        // if($descriptionData){
        //     $dom = new DOMDocument();
        //     libxml_use_internal_errors(true);
        //     $dom->preserveWhiteSpace = false;
        //     $dom->loadHTML($descriptionData, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        //     $dom->formatOutput = true;
        //     $descriptionDataNew = $dom->saveHTML();
        // } else {
        //     $descriptionDataNew = "";
        // }
    }

    curl_close($blog_curl);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $metaTitle; ?></title>
    <meta name="description"
        content="<?php echo $metaDescription; ?>" />
    <link rel="canonical" href="<?php echo($canonical_url) ?>" />
    <base href="https://www.iace.ac.in">
    <!-- <base href="http://localhost/iace_front/iACE/"> -->
    <!-- <base href="http://127.0.0.1/iace_front/iACE/"> -->
    <link rel="shortcut icon" href="assets/images/favicon.png" type="image/x-icon">
    <link rel="stylesheet" href="assets/css/bootstrap.css">
    <link rel="stylesheet" href="assets/css/nice-select.css">
    <link rel="stylesheet" href="assets/css/slick.css">
    <link rel="stylesheet" href="assets/css/aos.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <meta property="og:title" content="<?php echo $metaTitle; ?>" />
    <meta property="og:description"
        content="<?php echo $metaDescription; ?>" />
    <meta property="og:url" content="https://www.iace.ac.in" />
    <meta property="og:site_name" content="iACE" />
    <meta property="og:type" content="website" />
    <!-- Google Tag Manager -->
    <script>(function (w, d, s, l, i) {
            w[l] = w[l] || []; w[l].push({
                'gtm.start':
                    new Date().getTime(), event: 'gtm.js'
            }); var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s), dl = l != 'dataLayer' ? '&l=' + l : ''; j.async = true; j.src =
                    'https://www.googletagmanager.com/gtm.js?id=' + i + dl; f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-M6TLNPG');</script>
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-10899082450"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());

        gtag('config', 'AW-10899082450'); 
    </script>
    <!-- End Google Tag Manager -->
    <!-- Google tag (gtag.js) -->
    <!-- <script async src="https://www.googletagmanager.com/gtag/js?id=G-6MQYKEHL3T"></script>
    <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());

    gtag('config', 'G-6MQYKEHL3T');
    </script> -->
    <!-- Meta Pixel Code -->
    <script>
        !function (f, b, e, v, n, t, s) {
            if (f.fbq) return; n = f.fbq = function () {
                n.callMethod ?
                    n.callMethod.apply(n, arguments) : n.queue.push(arguments)
            };
            if (!f._fbq) f._fbq = n; n.push = n; n.loaded = !0; n.version = '2.0';
            n.queue = []; t = b.createElement(e); t.async = !0;
            t.src = v; s = b.getElementsByTagName(e)[0];
            s.parentNode.insertBefore(t, s)
        }(window, document, 'script',
            'https://connect.facebook.net/en_US/fbevents.js');
        fbq('init', '2977223745850416');
        fbq('track', 'PageView');
    </script>
    <noscript><img height="1" width="1" style="display:none"
            src="https://www.facebook.com/tr?id=2977223745850416&ev=PageView&noscript=1" /></noscript>
    <!-- End Meta Pixel Code -->
</head>

<body>
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M6TLNPG" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <div class="overlay"></div>
    <div class="preloader preloader-secondary">
        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="1920"
            height="1170.123" viewBox="0 0 1920 1170.123" class="desktop-loader">
            <defs>
                <linearGradient id="linear-gradient" x1="0.5" x2="0.5" y2="1" gradientUnits="objectBoundingBox">
                    <stop offset="0" stop-color="#ff5020" />
                    <stop offset="1" stop-color="#fc6600" />
                </linearGradient>
            </defs>
            <path id="Path_11442" data-name="Path 11442"
                d="M0,0S460-25.123,940-25.123,1920,0,1920,0V1145s-500-47.929-980-47.929S0,1145,0,1145Z"
                transform="translate(0 25.123)" fill="url(#linear-gradient)" />
        </svg>
        <img src="assets/images/loader-mobile.svg" alt="" class="mobile-loader">
    </div>
    <div class="page-slider">
        <ul>
            <li>
                <a href="javascript:;" class="text-apply-now">Apply Now <img src="assets/images/icons/dropdown.svg"
                        alt=""></a>
            </li>
            <li>
                <a href="mailto:info@iace.ac.in"><img src="assets/images/icons/chat.svg" alt=""></a>
            </li>
            <li>
                <a href="tel:+917043111888"><img src="assets/images/icons/call.svg" alt=""></a>
            </li>
            <li class="black">
                <a href="https://www.facebook.com/iacein/" target="_blank"><img
                        src="assets/images/icons/border-facebook.svg" alt=""></a>
            </li>
            <li class="black">
                <a href="https://www.instagram.com/iace.in/" target="_blank"><img
                        src="assets/images/icons/border-instagram.svg" alt=""></a>
            </li>
            <li class="black">
                <a href="https://www.linkedin.com/company/iace/" target="_blank"><img
                        src="assets/images/icons/border-linkedIn.svg" alt=""></a>
            </li>
        </ul>
    </div>
    <header class="header navbar position-fixed w-100" data-aos="fade-down" data-aos-duration="1000"
        data-aos-delay="1500">
        <div class="container navbar-container">
            <div class="logo-wrapper">
                <a href="/">
                    <img src="assets/images/logo.svg" alt="iACE">
                </a>
            </div>
            <div class="menu-wrapper align-items-center">
                <div class="container">
                    <ul class="menu-inner d-flex align-items-center">
                        <li class="">
                            <a href="/">Home</a>
                        </li>
                        <li>
                            <a href="about-us">About Us</a>
                        </li>
                        <!-- <li class="list-menu" id="student-menu">
                            <a href="javascript:;">Students</a>
                            <ul class="submenu student-menu">
                                <li><a href="admissions.html">Admission</a></li>
                                <li><a href="academics.html">Academics</a></li>
                            </ul>
                        </li> -->
                        <li class="">
                            <a href="academia">Academia</a>
                        </li>
                        <li>
                            <a href="industry">Industry</a>
                        </li>
                        <li>
                            <a href="startups">StartUps</a>
                        </li>
                        <li class="active">
                            <a href="blog">Blogs</a>
                        </li>
                    </ul>
                    <div class="menu-mobile container">
                        <ul class="menu-inner d-flex align-items-center">
                            <li>
                                <a href="contact-us">Contact Us <img src="assets/images/icons/arrow-up.svg" alt=""></a>
                            </li>
                            <!-- <li>
                                                <a href="javascript:;" class="login-page login-page-mob">Login <img src="assets/images/icons/arrow-up.svg" alt=""></a>
                                            </li> -->
                            <li>
                                <a href="https://iace.staffasms.com.au/" target="_blank"
                                    class="login-page login-page-mob">Faculty Login
                                    <img src="assets/images/icons/arrow-up.svg" alt=""></a>
                            </li>
                            <li>
                                <a href="https://iace.studentasms.com.au/" target="_blank"
                                    class="login-page login-page-mob">Students Login
                                    <img src="assets/images/icons/arrow-up.svg" alt=""></a>
                            </li>
                        </ul>
                    </div>
                </div>

            </div>
            <div class="menu-options d-flex align-items-center">
                <ul class="d-flex align-items-center">
                    <li class="d-none">
                        <a href="javascript:;" class="search">
                            <img src="assets/images/icons/search.svg" alt="">
                        </a>
                    </li>
                    <li>
                        <a href="contact-us" class="btn btn-dark">Contact Us</a>
                    </li>
                    <!-- <li>
                        <a href="javascript:void(0)" class="btn btn-transparent-border login-page" id="login">Login</a>
                    </li> -->
                    <li>
                        <a href="https://iace.staffasms.com.au/" target="_blank"
                            class="btn dark-blue-btn btn-transparent-border login-page">Faculty Login</a>
                    </li>
                    <li>
                        <a href="https://iace.studentasms.com.au/" target="_blank"
                            class="btn dark-blue-btn btn-transparent-border login-page">Students Login</a>
                    </li>
                </ul>
            </div>
            <div class="menu-btn">
                <div class="line transition"></div>
                <div class="line transition"></div>
                <div class="line transition"></div>
            </div>
        </div>

    </header>
    <section class="section-top section-bg-title section-breadcrumb">
        <div class="container" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="1000">
            <div class="row">
                <div class="col-12 mb-3 mb-md-4 pb-md-2">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item"><a href="blog">Blogs</a></li>
                            <li class="breadcrumb-item active" id="breadcrumb-title" aria-current="page"><?php echo $title; ?></li>
                        </ol>
                    </nav>
                </div>
            </div>
            <div class="row">
                <div class="col-10 mb-3">
                    <h2 class="section-title">iACE Blogs</h2>
                </div>
            </div>
        </div>
    </section>
    <section class="section-news">
        <div class="container" data-aos="fade-up" data-aos-duration="2000" data-aos-delay="1000">
            <div class="row justify-content-center">
                <div class="col-12 col-md-12 col-lg-8">
                    <h1 class="<?php echo $titleClasses; ?>" style="word-break: break-word;"><?php echo $title; ?></h1>
                    <img class="news-main-img mb-5" src="<?php echo $image ?>" alt="">
                    <p class="article-detail text-primary mb-1"><?php echo $dateSpan;?></p>
                    <div class="article-content" style="word-break: break-word;">
                        <?php echo $descriptionDataNew; ?>
                    </div>
                    <ul class="article-share mt-md-5 mt-4 mb-3" <?php echo $sharingDisplay; ?>>
                        <li>
                            <a href="https://www.facebook.com/sharer/sharer.php?u=https://www.iace.ac.in" id="fbshare"
                                target="_blank">
                                <img src="assets/images/icons/share-facebook.svg" alt="">
                            </a>
                        </li>
                        <li>
                            <a href="http://twitter.com/share?url=https://www.iace.ac.in" id="twittershare"
                                target="_blank">
                                <img src="assets/images/icons/share-twitter.svg" alt="">
                            </a>
                        </li>
                        <li>
                            <a href="https://www.linkedin.com/shareArticle?mini=true&url=https://www.iace.ac.in"
                                id="linkedshare" target="_blank">
                                <img src="assets/images/icons/share-linkedin.svg" alt="">
                            </a>
                        </li>
                        <li>
                            <a id="copy_link" onclick="myFunction()">
                                <img src="assets/images/icons/share.svg" alt="">
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>


    <section class="px-0 bg-blue-light news-section">
        <div class="container">
            <div class="row mb-5 pb-2">
                <div class="col-12 d-flex align-items-end justify-content-between justify-content-md-start">
                    <h2 class="section-title me-3">Recent Blogs</h2>
                    <!-- <a href="news-list.html" class="text-decoration-underline d-inline-flex align-items-center btn-view-news btn-view-news-list">View All <img src="assets/images/icons/btn-right-orange.svg" alt=""></a> -->
                    <a href="blog"
                        class="text-decoration-underline d-inline-flex align-items-center btn-view-news">View All <img
                            src="assets/images/icons/btn-right-orange.svg" alt=""></a>
                </div>
            </div>
        </div>
        <div class="container-fluid me-0">
            <div class="row" data-aos="fade-left" data-aos-duration="800" data-aos-delay="500">
                <div class="col-12 news-wrapper mb-3 p-0" id="blogs-article">
                    <!-- <a href="news-details.html" class="news-item">
                        <div class="news-img">
                            <img src="assets/images/home/program.jpg" alt="">
                        </div>
                        <h3>Lorem Ipsum Dolor Sit Amet,Consectetur Adipiscing Elit.</h3>
                        <p class="news-content">Lorem ipsum dolor sit amet,consectetur adipiscing elit. Tristique arcu a nisi, semper. Ut cras odio ac sem ac. Ut cras odio ac sem ac.</p>
                        <p class="link d-inline-flex align-items-center">Read More <img src="assets/images/icons/btn-right-orange.svg" alt=""></p>
                    </a>
                    <a href="news-details.html" class="news-item">
                        <div class="news-img">
                            <img src="assets/images/home/program.jpg" alt="">
                        </div>
                        <h3>Lorem Ipsum Dolor Sit Amet,Consectetur Adipiscing Elit.</h3>
                        <p class="news-content">Lorem ipsum dolor sit amet,consectetur adipiscing elit. Tristique arcu a nisi, semper. Ut cras odio ac sem ac. Ut cras odio ac sem ac.</p>
                        <p class="link d-inline-flex align-items-center">Read More <img src="assets/images/icons/btn-right-orange.svg" alt=""></p>
                    </a>
                    <a href="news-details.html" class="news-item">
                        <div class="news-img">
                            <img src="assets/images/home/program.jpg" alt="">
                        </div>
                        <h3>Lorem Ipsum Dolor Sit Amet,Consectetur Adipiscing Elit.</h3>
                        <p class="news-content">Lorem ipsum dolor sit amet,consectetur adipiscing elit. Tristique arcu a nisi, semper. Ut cras odio ac sem ac. Ut cras odio ac sem ac.</p>
                        <p class="link d-inline-flex align-items-center">Read More <img src="assets/images/icons/btn-right-orange.svg" alt=""></p>
                    </a>
                    <a href="news-details.html" class="news-item">
                        <div class="news-img">
                            <img src="assets/images/home/program.jpg" alt="">
                        </div>
                        <h3>Lorem Ipsum Dolor Sit Amet,Consectetur Adipiscing Elit.</h3>
                        <p class="news-content">Lorem ipsum dolor sit amet,consectetur adipiscing elit. Tristique arcu a nisi, semper. Ut cras odio ac sem ac. Ut cras odio ac sem ac.</p>
                        <p class="link d-inline-flex align-items-center">Read More <img src="assets/images/icons/btn-right-orange.svg" alt=""></p>
                    </a>
                    <a href="news-details.html" class="news-item">
                        <div class="news-img">
                            <img src="assets/images/home/program.jpg" alt="">
                        </div>
                        <h3>Lorem Ipsum Dolor Sit Amet,Consectetur Adipiscing Elit.</h3>
                        <p class="news-content">Lorem ipsum dolor sit amet,consectetur adipiscing elit. Tristique arcu a nisi, semper. Ut cras odio ac sem ac. Ut cras odio ac sem ac.</p>
                        <p class="link d-inline-flex align-items-center">Read More <img src="assets/images/icons/btn-right-orange.svg" alt=""></p>
                    </a> -->
                </div>
            </div>
        </div>
    </section>

    <section class="explore-academics">
        <div class="container">
            <div class="row" data-aos="fade-up" data-aos-duration="800" data-aos-delay="500">
                <div class="col-12">
                    <h3 class="secondary-title text-white mb-3">Explore Our Campus</h3>
                    <div>
                        <a href="our-campus" target="_blank"
                            class="btn btn-dark btn-shadow btn-get-started d-inline-flex align-items-center">Let's Go
                            <img class="ms-2" src="assets/images/icons/btn-right.svg" alt=""></a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <footer>
        <div class="footer-subscribe mb-2 mb-md-3 mb-lg-5">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-md-6 col-lg-5">
                        <p class="subscribe-text mb-3 mb-md-0">Subscribe to updates on industry trends, exclusive event
                            invites, and access to more elearning resources</p>
                    </div>
                    <div class="col-12 col-md-6 col-lg-5 offset-lg-2">
                        <div class="position-relative">
                            <form id="newsletter_form" action="submissions/newsletter" class="subscribe-form"
                                data-parsley-validate novalidate>
                                <input type="email" id="Subscribe" placeholder="user@email.com" name="email"
                                    data-parsley-required="true" data-parsley-type="email"
                                    data-parsley-trigger="keyup change" data-parsley-length="[10, 100]"
                                    data-parsley-length-message="Minimum 10 character and Maximum 100 character is allowed"
                                    data-parsley-required-message="This field is required"
                                    data-parsley-errors-container=".invalid-feedback.error-newsletter-email"
                                    minlength="10" maxlength="100" autocomplete="nope"
                                    pattern="[A-Za-z0-9._%+-]{3,}@[a-zA-Z]{3,}([.]{1}[a-zA-Z]{2,}|[.]{1}[a-zA-Z]{2,}[.]{1}[a-zA-Z]{2,})"
                                    required>
                                <button class="btn-subscribe" type="submit"><img src="assets/images/icons/submit.svg"
                                        alt=""></button>
                            </form>
                            <span class="invalid-feedback error-newsletter-email"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="container mb-2 mb-md-4 mb-lg-5">
            <div class="row">
                <div class="col-12">
                    <hr class="hr-custom-white">
                </div>
            </div>
        </div>
        <div class="footer-details">
            <div class="container">
                <div class="row">
                    <div class="col-12 col-md-4">
                        <img class="footer-logo" src="assets/images/logo-white.svg" alt="iACE">
                        <p class="footer-text mb-3 me-5 pe-4 me-md-0 pe-md-0 me-lg-5 pe-lg-4">A Joint venture of
                            Government of Gujarat and Maruti Suzuki India Limited</p>
                        <p class="footer-text mb-4 pb-1 pb-md-0 mb-md-0">Affliated to - <a
                                class="text-decoration-underline" href="https://kaushalyaskilluniversity.ac.in/"
                                target="_blank">Kaushalya- The Skill University</a></p>
                    </div>
                    <div class="col-12 col-md-5">
                        <h4 class="footer-title mb-4">QUICK NAVIGATION</h4>
                        <div class="row footer-links mb-4 mb-md-0">
                            <div class="col-6 col-xl-3">
                                <a href="about-us">About</a>
                            </div>
                            <div class="col-6 col-xl-3">
                                <a href="news-list">News</a>
                            </div>
                            <div class="col-6 col-xl-6">
                                <a href="our-team">Board of Directors</a>
                            </div>
                            <div class="col-6 col-xl-3">
                                <a href="academia">Academia</a>
                            </div>
                            <div class="col-6 col-xl-3">
                                <a href="event-gallery">Events</a>
                            </div>
                            <div class="col-6 col-xl-6">
                                <a href="#">International Relations</a>
                            </div>
                            <div class="col-6 col-xl-3">
                                <a href="#">Students</a>
                            </div>
                            <!-- <div class="col-6 col-xl-3">
                                <a href="admissions.html">Admissions</a>
                            </div> -->
                            <div class="col-6 col-xl-3">
                                <a href="#">FCRA</a>
                            </div>
                            <div class="col-6 col-xl-6">
                                <a href="#">Parents</a>
                            </div>
                            <div class="col-6 col-xl-3">
                                <a href="academia#courses">Courses</a>
                            </div>
                            <div class="col-6 col-xl-3">
                                <a href="privacypolicy">Privacy Policy</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-3">
                        <h4 class="footer-title">STAY CONNECTED</h4>
                        <ul class="social-icons d-flex mb-4 mb-md-4 pb-2 pb-md-2">
                            <li>
                                <a href="https://www.facebook.com/iacein/" target="_blank">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="56" height="56" viewBox="0 0 56 56">
                                        <g id="Facebook" transform="translate(0.006 -0.33)">
                                            <circle id="Background" cx="28" cy="28" r="28"
                                                transform="translate(-0.006 0.33)" fill="#fafafa" />
                                            <path id="Facebook_Icon" data-name="Facebook Icon"
                                                d="M7.614,3.086a4.844,4.844,0,0,0-1.408-.232c-.572,0-1.8.395-1.8,1.16V5.848H7.328V8.934H4.4v8.517H1.452V8.934H0V5.848H1.452V4.293C1.452,1.949,2.465,0,4.907,0A11.111,11.111,0,0,1,8.054.348Z"
                                                transform="translate(24.163 18.793)" fill="#012951" />
                                        </g>
                                    </svg>
                                </a>
                            </li>
                            <li>
                                <a href="https://twitter.com/iacein/" target="_blank">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="57" height="56" viewBox="0 0 57 56">
                                        <g id="Twitter" transform="translate(0.252 -0.33)">
                                            <ellipse id="Background" cx="28.5" cy="28" rx="28.5" ry="28"
                                                transform="translate(-0.252 0.33)" fill="#fafafa" />
                                            <path id="Icon_awesome-twitter" data-name="Icon awesome-twitter"
                                                d="M18.78,7.617c.013.186.013.372.013.558A12.122,12.122,0,0,1,6.588,20.381,12.123,12.123,0,0,1,0,18.455a8.874,8.874,0,0,0,1.036.053,8.591,8.591,0,0,0,5.326-1.833A4.3,4.3,0,0,1,2.351,13.7a5.41,5.41,0,0,0,.81.066,4.537,4.537,0,0,0,1.129-.146A4.29,4.29,0,0,1,.85,9.41V9.357A4.32,4.32,0,0,0,2.789,9.9,4.3,4.3,0,0,1,1.461,4.164a12.194,12.194,0,0,0,8.845,4.489,4.843,4.843,0,0,1-.106-.983,4.294,4.294,0,0,1,7.424-2.935A8.446,8.446,0,0,0,20.347,3.7a4.278,4.278,0,0,1-1.886,2.364,8.6,8.6,0,0,0,2.47-.664A9.221,9.221,0,0,1,18.78,7.617Z"
                                                transform="translate(17.782 17.486)" fill="#012951" />
                                        </g>
                                    </svg>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.instagram.com/iace.in/" target="_blank">
                                    <svg id="Dribbble" xmlns="http://www.w3.org/2000/svg" width="56.38" height="56.38"
                                        viewBox="0 0 56.38 56.38">
                                        <path id="Background"
                                            d="M56.38,28.19A28.19,28.19,0,1,1,28.19,0,28.19,28.19,0,0,1,56.38,28.19Z"
                                            fill="#fafafa" />
                                        <g id="Icon_feather-instagram" data-name="Icon feather-instagram"
                                            transform="translate(16.189 16.33)">
                                            <path id="Path_11389" data-name="Path 11389"
                                                d="M7.5,3h9A4.5,4.5,0,0,1,21,7.5v9A4.5,4.5,0,0,1,16.5,21h-9A4.5,4.5,0,0,1,3,16.5v-9A4.5,4.5,0,0,1,7.5,3Z"
                                                fill="none" stroke="#012951" stroke-linecap="round"
                                                stroke-linejoin="round" stroke-width="2" />
                                            <path id="Path_11390" data-name="Path 11390"
                                                d="M19.226,15.007a3.6,3.6,0,1,1-3.033-3.033,3.6,3.6,0,0,1,3.033,3.033Z"
                                                transform="translate(-3.626 -3.574)" fill="none" stroke="#012951"
                                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                                            <path id="Path_11391" data-name="Path 11391" d="M26.25,9.75h0"
                                                transform="translate(-9.3 -2.7)" fill="none" stroke="#012951"
                                                stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                                        </g>
                                    </svg>
                                </a>
                            </li>
                            <li>
                                <a href="https://www.linkedin.com/company/iace/" target="_blank">
                                    <svg id="LinkedIn" xmlns="http://www.w3.org/2000/svg" width="56.38" height="56.38"
                                        viewBox="0 0 56.38 56.38">
                                        <path id="Background"
                                            d="M56.38,28.19A28.19,28.19,0,1,1,28.19,0,28.19,28.19,0,0,1,56.38,28.19Z"
                                            fill="#fafafa" />
                                        <path id="LinkedIn_Icon" data-name="LinkedIn Icon"
                                            d="M9.773,17.453H6.05q0-1.019,0-2.035c0-3.323.008-6.759-.089-10.151H9.191l.175,1.716h.058A4.349,4.349,0,0,1,13.146,5c2.7,0,4.305,1.968,4.305,5.263V17.45H13.7V10.7c0-1.756-.636-2.646-1.89-2.646A2.084,2.084,0,0,0,9.888,9.481a2.76,2.76,0,0,0-.115.96v7.01Zm-5.962,0H.088V5.264H3.811V17.45ZM1.919,3.782A1.843,1.843,0,0,1,0,1.89,1.872,1.872,0,0,1,1.978,0,1.857,1.857,0,0,1,3.926,1.89,1.867,1.867,0,0,1,1.919,3.782Z"
                                            transform="translate(20.136 18.793)" fill="#012951" />
                                    </svg>
                                </a>
                            </li>
                        </ul>
                        <h4 class="footer-title">GET IN TOUCH</h4>
                        <p class="footer-info me-5 pe-5 me-md-3 pe-md-0 me-lg-5 mb-3 mb-md-2"><a
                                href="https://www.google.com/maps/place/International+Automobile+Centre+of+Excellence+(iACE)/@23.1554956,72.670684,15z/data=!4m6!3m5!1s0x395e802daa2f95e1:0x15b110c742fc6961!8m2!3d23.1554956!4d72.670684!16s%2Fg%2F11gcm0sv8g"
                                target="_blank">Raysan Road, Knowledge Corridor, Gandhinagar, Gujarat - 382007, IN</a>
                        </p>
                        <p class="footer-info mb-3 mb-md-2">Tel: <a href="tel:+917043111888">+91-70431 11888</a></p>
                        <p class="footer-info"><a href="mailto:info@iace.ac.in">info@iace.ac.in</a></p>
                    </div>
                </div>
            </div>
        </div>
    </footer>




    <!---------------------------Login Popup Start------------------------------>
    <section class="section-bg-title login-bg-main scrollBar" style="display: none;">
        <div class="container h-100 d-flex align-items-center justify-content-center">
            <div class="login-bg popup-login">
                <a href="javascript:void(0)" class="close close-login"><img src="assets/images/icons/close.svg"
                        alt="close-icon"></a>
                <div class="row justify-content-center" data-aos="fade-up" data-aos-duration="800" data-aos-delay="600">
                    <div class="col-12 col-md-12 text-center">
                        <h2 class="section-title mb-3">Login</h2>
                        <p class="iace-subtitle iace-academics-subtitle opacity-8 mx-auto mb-4">New to this site? <a
                                href="javascript:;" class="link-signup">Sign Up</a></p>
                    </div>
                </div>
                <div class="row justify-content-center" data-aos="fade-up" data-aos-duration="1000"
                    data-aos-delay="800">
                    <form>
                        <div class="col-12 col-md-12 col-lg-12 form form-border">
                            <div class="row">
                                <div class="col-12">
                                    <input type="email" class="form-control" id="email-address" placeholder="Email">
                                </div>
                                <div class="col-12">
                                    <input type="password" class="form-control mb-3" id="password"
                                        placeholder="Password">
                                </div>
                                <div class="col-12">
                                    <a href="javascript:;" class="forgot-text text-decoration-underline">Forgot
                                        Password?</a>
                                </div>
                                <div class="col-12 text-center">
                                    <a href="#"
                                        class="btn btn-dark btn-shadow btn-book-now d-inline-flex align-items-center mt-4 mb-5 pb-3">Submit</a>
                                </div>
                                <div class="col-12">
                                    <div class="login-center">
                                        <span></span>
                                        <p>Or Login with</p>
                                        <span></span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="btn-login">
                                        <a href="#" class="btn btn-facebook"><img
                                                src="assets/images/icons/facebook-login.svg" alt="facebook"
                                                id="facebook"> <span>Facebook</span></a>
                                        <a href="#" class="btn btn-google"><img
                                                src="assets/images/icons/google-login.svg" alt="google">
                                            <span>Google</span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="login-bg popup-signup" style="display: none;">
                <a href="javascript:void(0)" class="close close-login"><img src="assets/images/icons/close.svg"
                        alt="close-icon"></a>
                <div class="row justify-content-center" data-aos="fade-up" data-aos-duration="800" data-aos-delay="600">
                    <div class="col-12 col-md-12 text-center">
                        <h2 class="section-title mb-3">Sign Up</h2>
                        <p class="iace-subtitle iace-academics-subtitle opacity-8 mx-auto mb-4">Already a member? <a
                                href="javascript:;" class="link-login">Login</a></p>
                    </div>
                </div>
                <div class="row justify-content-center" data-aos="fade-up" data-aos-duration="1000"
                    data-aos-delay="800">
                    <form>
                        <div class="col-12 col-md-12 col-lg-12 form form-border">
                            <div class="row">
                                <div class="col-12">
                                    <input type="email" class="form-control" id="signup-email-address"
                                        placeholder="Email">
                                </div>
                                <div class="col-12">
                                    <input type="password" class="form-control mb-3" id="signup-password"
                                        placeholder="Password">
                                </div>
                                <div class="col-12 text-center">
                                    <a href="#"
                                        class="btn btn-dark btn-shadow btn-book-now d-inline-flex align-items-center mt-4 mb-5 pb-3">Submit</a>
                                </div>
                                <div class="col-12">
                                    <div class="login-center">
                                        <span></span>
                                        <p>Or Sign up with</p>
                                        <span></span>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="btn-login">
                                        <a href="#" class="btn btn-facebook"><img
                                                src="assets/images/icons/facebook-login.svg" alt="facebook"
                                                id="facebook"> <span>Facebook</span></a>
                                        <a href="#" class="btn btn-google"><img
                                                src="assets/images/icons/google-login.svg" alt="google">
                                            <span>Google</span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="login-bg popup-forget-password" style="display: none;">
                <a href="javascript:void(0)" class="close close-login"><img src="assets/images/icons/close.svg"
                        alt="close-icon"></a>
                <div class="row justify-content-center" data-aos="fade-up" data-aos-duration="800" data-aos-delay="600">
                    <div class="col-12 col-md-12 text-center">
                        <h2 class="section-title mb-3">Reset password</h2>
                        <p class="iace-subtitle iace-academics-subtitle opacity-8 mx-auto mb-4">Enter your login email
                            and we’ll send you a link to reset your password.</p>
                    </div>
                </div>
                <div class="row justify-content-center" data-aos="fade-up" data-aos-duration="1000"
                    data-aos-delay="800">
                    <form>
                        <div class="col-12 col-md-12 col-lg-12 form form-border">
                            <div class="row">
                                <div class="col-12">
                                    <input type="forget-email" class="form-control" id="signup-email-address"
                                        placeholder="Email">
                                </div>
                                <div class="col-12 text-center">
                                    <a href="#"
                                        class="btn btn-dark btn-shadow btn-book-now d-inline-flex align-items-center mt-4 mb-5 pb-3">Send
                                        Link</a>
                                </div>
                                <div class="col-12">
                                    <div class="login-center forget-center">
                                        <span></span>
                                        <p>back to <a href="javascript:;" class="link-login">Login</a></p>
                                        <span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
    <!---------------------------Login Popup End------------------------------>



    <div class="floating-popup scrollBar popup-admission">
        <div class="row">
            <div class="col-12 mb-2 mb-md-4 pb-md-2 text-center position-relative">
                <h3 class="mb-3 mb-md-0">Inquiry form</h3>
                <a href="javascript:void(0)" class="close close-admission d-lg-none"><img
                        src="assets/images/icons/close.svg" alt="close-icon"></a>
            </div>
        </div>
        <form id="admission_form" action="submissions/admission-form" data-parsley-validate novalidate>
            <div class="row">
                <div class="col-12 col-md-6 form-command">
                    <input type="text" class="form-control" id="full-name" placeholder="Full Name" name="name"
                        data-parsley-required="true" data-parsley-trigger="keyup change" data-parsley-length="[5, 100]"
                        data-parsley-length-message="Minimum 5 character and Maximum 100 character is allowed"
                        data-parsley-required-message="This field is required"
                        data-parsley-errors-container=".invalid-feedback.error-name" minlength="5" maxlength="100"
                        autocomplete="nope" onkeydown="return /[a-zåäö ]/i.test(event.key)" required>
                </div>
                <div class="col-12 col-md-6 form-command">
                    <input type="text" class="form-control" id="contact-number" placeholder="Contact Number"
                        name="contact" oninput="this.value = this.value.replace(/\D+/g, '')" minlength="10"
                        maxlength="10" data-parsley-required-message="This field is required" required>
                </div>
                <div class="col-12 col-md-12 form-command">
                    <input type="email" class="form-control" id="email" placeholder="Email Address" name="email"
                        data-parsley-required="true" data-parsley-type="email" data-parsley-trigger="keyup change"
                        data-parsley-length="[10, 100]"
                        data-parsley-length-message="Minimum 10 character and Maximum 100 character is allowed"
                        data-parsley-required-message="This field is required"
                        data-parsley-errors-container=".invalid-feedback .error-email" minlength="10" maxlength="100"
                        autocomplete="nope"
                        pattern="[A-Za-z0-9._%+-]{3,}@[a-zA-Z]{3,}([.]{1}[a-zA-Z]{2,}|[.]{1}[a-zA-Z]{2,}[.]{1}[a-zA-Z]{2,})"
                        required>
                </div>
                <div class="col-12 col-md-6 form-command">
                    <select class="form-control form-control-select" name="qualification" id="qualification"
                        data-parsley-required-message="This field is required" required>
                        <option value="">Qualification</option>
                        <option value="10+/2">10/+2</option>
                        <option value="Diploma">Diploma</option>
                        <option value="B.Eng/B.tech/B.Voc">B.Eng/B.tech/B.Voc</option>
                        <option value="M.tech/MBA/PhD">M.tech/MBA/PhD</option>
                        <option value="Others">Others</option>
                    </select>
                </div>
                <div class="col-12 col-md-6 form-command">
                    <select class="form-control form-control-select" name="course" id="course"
                        data-parsley-required-message="This field is required" required>
                        <option value="">Intrested Course</option>
                        <!-- <option value="PGP Automobile Manufacturing">PGP Automobile Manufacturing</option>
                        <option value="Engine and transmission Systems">Engine and transmission Systems</option> -->
                        <option value="PGP Manufacturing">PGP Manufacturing</option>
                        <option value="PGP Automotive Systems">PGP Automotive Systems</option>
                        <option value="ACP Specialist in Powertrain">ACP Specialist in Powertrain</option>
                        <option value="ACP Machining & Plastics">ACP Machining & Plastics</option>
                        <option value="Others">Others</option>
                    </select>
                </div>
                <div class="col-12 form-command form-command-textarea">
                    <textarea class="form-control" placeholder="Any other Additional Information/Query" id="query"
                        name="any_query" rows="5" data-parsley-required-message="This field is required"
                        required></textarea>
                </div>
                <div class="col-12 text-center">
                    <button type="button"
                        class="btn btn-dark btn-shadow btn-submit-application d-inline-flex align-items-center mb-4 inquery_form"
                        data-default="Submit Application <img class='ms-2' src='assets/images/icons/btn-right.svg' alt=''>"
                        data-click="Submiting">Submit Application <img class="ms-2"
                            src="assets/images/icons/btn-right.svg" alt=""></button>
                </div>
            </div>
        </form>
    </div>
    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/lottie-player.js"></script>
    <script src="assets/js/slick.js"></script>
    <script src="assets/js/nice-select.js"></script>
    <script src="assets/js/aos.js"></script>
    <script src="assets/js/parsley.min.js"></script>
    <script src="assets/js/custom.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.11/clipboard.min.js"></script>
    <script>

        AOS.init({
            mirror: false,
        });
        // window.addEventListener('load', AOS.refresh);
        let scrollRef = 0;
        $(window).on("resize scroll", function () {
            // increase value up to 10, then refresh AOS
            scrollRef <= 10 ? scrollRef++ : AOS.refresh();
        });

        var curl = window.location.href;
        // $('#currenturl').val(curl);
        $('#fbshare').attr('href', 'https://www.facebook.com/sharer/sharer.php?u=' + curl);
        $('#twittershare').attr('href', 'http://twitter.com/share?url=' + curl);
        $('#linkedshare').attr('href', 'https://www.linkedin.com/shareArticle?mini=true&url=' + curl);

        // article({ "article": "news", "listing": "short", "parameter": { "paginate": "yes", "limit": 5, "charlimit": 30 } });
        // article({ "article": "academics", "listing": "short", "parameter": { "paginate": "yes", "limit": 6, "charlimit": 30 } });
        article({"article": "blogs", "listing": "short", "parameter": {"paginate": "yes", "limit": 5, "charlimit": 30, "notin": removeLastPart(document.URL) }});

        $(document).ready(function () {
            $('.preloader').removeClass('load');
            setTimeout(() => {
                $('.preloader').addClass('load');
            }, 20);

            // $('.news-wrapper').slick({
            //     dots: true,
            //         infinite: false,
            //         speed: 300,
            //         slidesToShow: 3,
            //         slidesToScroll: 1,
            //         responsive: [
            //         {
            //             breakpoint: 500,
            //             settings: {
            //                 slidesToShow: 1,
            //                 dots: true,
            //             }
            //         },
            //         {
            //             breakpoint: 1000,
            //             settings: {
            //                 slidesToShow: 2,
            //                 dots: true
            //             }
            //         },
            //         {
            //             breakpoint: 1100,
            //             settings: {
            //                 slidesToShow: 2.5,
            //                 dots: true,
            //             }
            //         },
            //         {
            //             breakpoint: 1200,
            //             settings: {
            //                 slidesToShow: 2.5,
            //             }
            //         },
            //         {
            //             breakpoint: 1300,
            //             settings: {
            //                 slidesToShow: 2.5,
            //             }
            //         },
            //     ]
            // }); 

        });



        // articleDetail({ "article": "news", "slug": removeLastPart(document.URL) });
        // articleDetail({"article": "blogs", "slug": removeLastPart(document.URL)});

        $('.inquery_form').on('click', function () {
            $('#admission_form').submit();
            // $('#admission_form')[0].reset();
        });

        function myFunction() {
            // Copy the text inside the text field
            navigator.clipboard.writeText(curl);

            // Alert the copied text
            alert("URL Copied!");
        }
    </script>
</body>

</html>