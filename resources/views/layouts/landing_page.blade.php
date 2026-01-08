<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>
        @yield('title')
        @if (trim($__env->yieldContent('title')))
            -
        @endif
        Pusaka
    </title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="manifest" href="site.webmanifest">
    <link rel="shortcut icon" href="{{ asset('mobile') }}/assets/images/favicon.ico" type="image/png">

    <!-- CSS here -->
    <link rel="stylesheet" href="{{ asset('asset_landing_page/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('asset_landing_page/css/owl.carousel.min.css') }}">
    <link rel="stylesheet" href="{{ asset('asset_landing_page/css/flaticon.css') }}">
    <link rel="stylesheet" href="{{ asset('asset_landing_page/css/slicknav.css') }}">
    <link rel="stylesheet" href="{{ asset('asset_landing_page/css/animate.min.css') }}">
    <link rel="stylesheet" href="{{ asset('asset_landing_page/css/magnific-popup.css') }}">
    <link rel="stylesheet" href="{{ asset('asset_landing_page/css/fontawesome-all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('asset_landing_page/css/themify-icons.css') }}">
    <link rel="stylesheet" href="{{ asset('asset_landing_page/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('asset_landing_page/css/nice-select.css') }}">
    <link rel="stylesheet" href="{{ asset('asset_landing_page/css/style.css') }}">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css"
        integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous" />

    @stack('css')
</head>

<body>

    <!-- Preloader Start -->
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="preloader-circle"></div>
                <div class="preloader-img pere-text">
                    <img src="{{ asset('icon_pusaka.webp') }}" alt="" style="width: 25%">
                </div>
            </div>
        </div>
    </div>
    <!-- Preloader Start -->

    <header>
        <!-- Header Start -->
        <div class="header-area header-transparrent ">
            <div class="main-header header-sticky">
                <div class="container">
                    <div class="row align-items-center" style="padding-top: 20px; padding-bottom: 20px">
                        <!-- Logo -->
                        <div class="col-xl-6 col-lg-6 col-md-6">
                            <div class="logo row d-flex flex-wrap align-items-center">
                                <a href="{{ url('/') }}"><img src="{{ asset('sparic') }}/assets/images/brand/LogoKemenag.png"
                                        alt="" style="height: 100px"></a>
                                <a href="{{ url('/') }}"><img src="{{ asset('logo_pusaka_vertikal.webp') }}"
                                            alt="" style="width: 150px"></a>
                            </div>
                        </div>
                        {{-- <div class="col-xl-10 col-lg-10 col-md-10">
                            <!-- Main-menu -->
                            <div class="main-menu f-right d-none d-lg-block">
                                <nav>
                                    <ul id="navigation">
                                        <li class="active"><a href="index.html"> Home</a></li>
                                        <li><a href="feature.html">Fitur</a></li>
                                        <li><a href="services.html">Services</a></li>
                                        <li><a href="#">Pages</a>
                                            <ul class="submenu">
                                                <li><a href="blog.html">Blog</a></li>
                                                <li><a href="single-blog.html">Blog Details</a></li>
                                                <li><a href="elements.html">Element</a></li>
                                            </ul>
                                        </li>
                                        <li><a href="contact.html">Contact</a></li> 
                                    </ul>
                                </nav>
                            </div>
                        </div> --}}
                        <!-- Mobile Menu -->
                        {{-- <div class="col-12">
                            <div class="mobile_menu d-block d-lg-none" style="margin-bottom: 40px"></div>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
        <!-- Header End -->
    </header>

    @yield('content')

    <footer>

        <!-- Footer Start-->
        <div class="footer-main">
            <div class="footer-area footer-padding">
                <div class="container">
                    <div class="row  justify-content-between">
                        <div class="col-lg-3 col-md-4 col-sm-8">
                            <div class="single-footer-caption mb-30">
                                <!-- logo -->
                                <div class="footer-logo">
                                    <a href="index.html"><img src="{{ asset('logo_pusaka_vertikal.webp') }}" alt="Logo Footer" width="150px"></a>
                                </div>
                                <div class="footer-tittle">
                                    <div class="footer-pera">
                                        <p class="info1">PUSAKA SuperApps: Solusi Terintegrasi untuk Akses Layanan
                                            Keagamaan dan Kementerian Agama Indonesia. Mempercepat dan Memudahkan
                                            Masyarakat dengan Fitur Terkini.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-2 col-md-4 col-sm-7">
                            <div class="single-footer-caption mb-50">
                                <div class="footer-tittle">
                                    <h4>Support</h4>
                                    <ul>
                                        <li><a href="{{ route('kebijakan_privasi') }}">Privacy Policy</a></li>
                                        <li><a href="{{ route('ketentuan_layanan') }}">Terms & Conditions</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-6 col-sm-8">
                            {{-- <div class="single-footer-caption mb-50">
                                <div class="footer-tittle">
                                    <h4>Newsletter</h4>
                                    <div class="footer-pera footer-pera2">
                                        <p>Heaven fruitful doesn't over lesser in days. Appear </p>
                                    </div>
                                    <!-- Form -->
                                    <div class="footer-form">
                                        <div id="mc_embed_signup">
                                            <form target="_blank"
                                                action="https://spondonit.us12.list-manage.com/subscribe/post?u=1462626880ade1ac87bd9c93a&amp;id=92a4423d01"
                                                method="get" class="subscribe_form relative mail_part"
                                                novalidate="true">
                                                <input type="email" name="EMAIL" id="newsletter-form-email"
                                                    placeholder=" Email Address " class="placeholder hide-on-focus"
                                                    onfocus="this.placeholder = ''"
                                                    onblur="this.placeholder = ' Email Address '">
                                                <div class="form-icon">
                                                    <button type="submit" name="submit" id="newsletter-submit"
                                                        class="email_icon newsletter-submit button-contactForm"><img
                                                            src="assets/img/shape/form_icon.png"
                                                            alt=""></button>
                                                </div>
                                                <div class="mt-10 info"></div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                    <!-- Copy-Right -->
                    <div class="row align-items-center">
                        <div class="col-xl-12 ">
                            <div class="footer-copy-right">
                                <p>
                                    Copyright &copy;
                                    <script>
                                        document.write(new Date().getFullYear());
                                    </script> <a href="#">Pusaka</a>. Develop by <a
                                        href="https://impstudio.id/home">IMP Studio</a> All rights reserved.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Footer End-->

    </footer>

    <!-- JS here -->

    <!-- All JS Custom Plugins Link Here here -->
    <script src="{{ asset('asset_landing_page/js/vendor/modernizr-3.5.0.min.js') }}"></script>

    <!-- Jquery, Popper, Bootstrap -->
    <script src="{{ asset('asset_landing_page/js/vendor/jquery-1.12.4.min.js') }}"></script>
    <script src="{{ asset('asset_landing_page/js/popper.min.js') }}"></script>
    <script src="{{ asset('asset_landing_page/js/bootstrap.min.js') }}"></script>
    <!-- Jquery Mobile Menu -->
    <script src="{{ asset('asset_landing_page/js/jquery.slicknav.min.js') }}"></script>

    <!-- Jquery Slick , Owl-Carousel Plugins -->
    <script src="{{ asset('asset_landing_page/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('asset_landing_page/js/slick.min.js') }}"></script>
    <!-- Date Picker -->
    <script src="{{ asset('asset_landing_page/js/gijgo.min.js') }}"></script>
    <!-- One Page, Animated-HeadLin -->
    <script src="{{ asset('asset_landing_page/js/wow.min.js') }}"></script>
    <script src="{{ asset('asset_landing_page/js/animated.headline.js') }}"></script>
    <script src="{{ asset('asset_landing_page/js/jquery.magnific-popup.js') }}"></script>

    <!-- Scrollup, nice-select, sticky -->
    <script src="{{ asset('asset_landing_page/js/jquery.scrollUp.min.js') }}"></script>
    <script src="{{ asset('asset_landing_page/js/jquery.nice-select.min.js') }}"></script>
    <script src="{{ asset('asset_landing_page/js/jquery.sticky.js') }}"></script>

    <!-- contact js -->
    <script src="{{ asset('asset_landing_page/js/contact.js') }}"></script>
    <script src="{{ asset('asset_landing_page/js/jquery.form.js') }}"></script>
    <script src="{{ asset('asset_landing_page/js/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('asset_landing_page/js/mail-script.js') }}"></script>
    <script src="{{ asset('asset_landing_page/js/jquery.ajaxchimp.min.js') }}"></script>

    <!-- Jquery Plugins, main Jquery -->
    <script src="{{ asset('asset_landing_page/js/plugins.js') }}"></script>
    <script src="{{ asset('asset_landing_page/js/main.js') }}"></script>

    @stack('scripts')

</body>

</html>
