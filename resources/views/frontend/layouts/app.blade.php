<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>
        @yield('title', 'TutorWale | School Management System')
    </title>
    @php
        $seo = $seo ?? [];
        $metaTitle = $seo['title'] ?? trim($__env->yieldContent('title', 'TutorWale | School Management System'));
        $metaDescription = $seo['description'] ?? trim($__env->yieldContent('meta_description', 'TutorWale - Learn with the best courses and test series.'));
        $metaKeywords = $seo['keywords'] ?? trim($__env->yieldContent('meta_keywords', ''));
        $canonicalUrl = $seo['canonical'] ?? url()->current();
        $robots = $seo['robots'] ?? trim($__env->yieldContent('meta_robots', 'index,follow'));
        $ogImage = $seo['image'] ?? asset('assets/frontend/images/resources/logo-1.jpeg');
    @endphp
    <!-- favicons Icons -->
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/favicons/apple-touch-icon.png" />
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicons/favicon-32x32.png" />
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicons/favicon-16x16.png" />
    <link rel="manifest" href="assets/images/favicons/site.webmanifest" />
    <link rel="canonical" href="{{ $canonicalUrl }}" />
    <meta name="robots" content="{{ $robots }}" />
    <meta name="description" content="{{ $metaDescription }}" />
    @if(!empty($metaKeywords))
        <meta name="keywords" content="{{ $metaKeywords }}" />
    @endif

    <!-- Open Graph -->
    <meta property="og:type" content="website" />
    <meta property="og:title" content="{{ $metaTitle }}" />
    <meta property="og:description" content="{{ $metaDescription }}" />
    <meta property="og:url" content="{{ $canonicalUrl }}" />
    <meta property="og:image" content="{{ $ogImage }}" />

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $metaTitle }}" />
    <meta name="twitter:description" content="{{ $metaDescription }}" />
    <meta name="twitter:image" content="{{ $ogImage }}" />

    @stack('structured_data')

    @include('frontend.layouts.links')
</head>

<body class="custom-cursor">

    <div class="custom-cursor__cursor"></div>
    <div class="custom-cursor__cursor-two"></div>

    <!--Start Preloader-->
    <!-- <div class="loader js-preloader">
        <div></div>
        <div></div>
        <div></div>
    </div> -->
    <!--End Preloader-->

    <div class="page-wrapper">
        @include('frontend.layouts.header')
        <!-- BEGIN: Content--> 
            @yield('content')
        <!-- END: Content-->
        @include('frontend.layouts.footer')
    </div><!-- /.page-wrapper -->


    <div class="mobile-nav__wrapper">
        <div class="mobile-nav__overlay mobile-nav__toggler"></div>
        <!-- /.mobile-nav__overlay -->
        <div class="mobile-nav__content">
            <span class="mobile-nav__close mobile-nav__toggler"><i class="fa fa-times"></i></span>

            <div class="logo-box">
                <a href="index-2.html" aria-label="logo image"><img src="{{ asset('assets/frontend/images/resources/logo-1.jpeg') }}" width="105"
                        alt="" /></a> 
            </div>
            <!-- /.logo-box -->
            <div class="mobile-nav__container"></div>
            <div style="padding: 20px; text-align: center;">
                <a href="{{ route('login') }}" class="thm-btn" style="display:block;">
                    Login / Register
                </a>
            </div>

            <ul class="mobile-nav__contact list-unstyled">
                <li>
                    <i class="fa fa-envelope"></i>
                    <a href="mailto:mytutorwale@gmail.com">mytutorwale@gmail.com</a>
                </li>
                <li>
                    <i class="fas fa-phone"></i>
                    <a href="tel:+91 96434 30430">+91 96434 30430</a>
                </li>
            </ul><!-- /.mobile-nav__contact -->
            <div class="mobile-nav__top">
                <div class="mobile-nav__social">
                    <a href="#" class="fab fa-twitter"></a>
                    <a href="#" class="fab fa-facebook-square"></a>
                    <a href="#" class="fab fa-pinterest-p"></a>
                    <a href="#" class="fab fa-instagram"></a>
                </div><!-- /.mobile-nav__social -->
            </div><!-- /.mobile-nav__top -->



        </div>
        <!-- /.mobile-nav__content -->
    </div>
    <!-- /.mobile-nav__wrapper -->

    <!-- Search Popup -->
    <div class="search-popup">
        <div class="color-layer"></div>
        <button class="close-search"><span class="far fa-times fa-fw"></span></button>
        <form method="post" action="https://weblayout.mnsithub.com/html/fistudy/main-html/blog.html">
            <div class="form-group">
                <input type="search" name="search-field" value="" placeholder="Search Here" required="">
                <button type="submit"><i class="fas fa-search"></i></button>
            </div>
        </form>
    </div>
    <!-- End Search Popup -->

    <a href="#" data-target="html" class="scroll-to-target scroll-to-top">
        <span class="scroll-to-top__wrapper"><span class="scroll-to-top__inner"></span></span>
        <span class="scroll-to-top__text"> Go Back Top</span>
    </a>
    @stack('modals')
    @include('frontend.layouts.script')
    @stack('scripts')
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
</body>
</html>