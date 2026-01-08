<!doctype html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta content="Pusaka" name="description">
    <meta content="Pusaka" name="author">
    <meta name="keywords" content="pusaka kemenag" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('sparic') }}/assets/images/brand/favicon.ico" type="image/x-icon" />
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('sparic') }}/assets/images/brand/favicon.ico" />
    <!-- Title -->
    <title>
        @yield('title')
        @if (trim($__env->yieldContent('title')))
            -
        @endif
        Pusaka
    </title>

    <!--Bootstrap.min css-->
    <link rel="stylesheet" href="{{ asset('sparic') }}/assets/plugins/bootstrap/css/bootstrap.min.css">

    <!-- Dashboard css -->
    <link href="{{ asset('sparic') }}/assets/css/style.css" rel="stylesheet" />
    <link href="{{ asset('sparic') }}/assets/css/dark-style.css" rel="stylesheet" />
    <link href="{{ asset('sparic') }}/assets/css/skin-mode.css" rel="stylesheet" />

    <!-- Perfect scroll bar css-->
    <link href="{{ asset('sparic') }}/assets/plugins/pscrollbar/perfect-scrollbar.css" rel="stylesheet" />

    <!-- Sidemenu css -->
    <link rel="stylesheet" href="{{ asset('sparic') }}/assets/css/sidemenu-icon.css">

    <!--Daterangepicker css-->
    <link href="{{ asset('sparic') }}/assets/plugins/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet" />

    <!-- Sidebar Accordions css -->
    <link href="{{ asset('sparic') }}/assets/css/easy-responsive-tabs.css" rel="stylesheet">

    <!-- Rightsidebar css -->
    <link href="{{ asset('sparic') }}/assets/plugins/sidebar/sidebar.css" rel="stylesheet">

    <!--News ticker css -->
    <link href="{{ asset('sparic') }}/assets/plugins/newsticker/breaking-news-ticker.css" rel="stylesheet" />

    <!---Icons css-->
    <link href="{{ asset('sparic') }}/assets/css/icons.css" rel="stylesheet" />

    <!--Fonts-->
    <link id="font" rel="stylesheet" type="text/css" media="all"
        href="{{ asset('sparic') }}/assets/colors/fonts/font1.css" />

    <!-- Color-skins css -->
    <link id="theme" rel="stylesheet" type="text/css" media="all"
        href="{{ asset('sparic') }}/assets/colors/color-skins/color.css" />

    <!-- Data table css -->
    <link href="{{ asset('sparic') }}/assets/plugins/datatable/dataTables.bootstrap4.min.css" rel="stylesheet" />
    <link href="{{ asset('sparic') }}/assets/plugins/datatable/css/buttons.bootstrap4.min.css" rel="stylesheet">
    <link href="{{ asset('sparic') }}/assets/plugins/datatable/responsivebootstrap4.min.css" rel="stylesheet" />

    <!--Select2 css -->
    <link href="{{ asset('sparic') }}/assets/plugins/select2/select2.min.css" rel="stylesheet" />

    <!-- Custom css -->
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet" />
    <style>
        .page-header {
            margin: 0 !important;
            margin-bottom: 1.5rem !important;
        }
    </style>
    <!-- Page css -->


    @stack('css')

</head>

<body class="app sidebar-mini">

    <!--Global-Loader-->
    <div id="global-loader">
        <img src="{{ asset('sparic') }}/assets/images/brand/icon.png" alt="loader">
    </div>

    <div class="page">
        <div class="page-main">
            <!--app-header-->
            <div class="app-header header d-flex">
                <div class="container-fluid">
                    <div class="d-flex">
                        <a class="header-brand" href="{{ route('public.keagamaan') }}">
                            <img src="{{ asset('sparic') }}/assets/images/brand/logo.png"
                                class="header-brand-img main-logo" alt="Sparic logo">
                            <img src="{{ asset('sparic') }}/assets/images/brand/logo1.png"
                                class="header-brand-img darklogo" alt="Sparic logo">
                            <img src="{{ asset('sparic') }}/assets/images/brand/icon.png"
                                class="header-brand-img icon-logo" alt="Sparic logo">
                        </a><!-- logo-->
                        <a aria-label="Hide Sidebar" class="app-sidebar__toggle" data-toggle="sidebar"
                            href="#"></a>

                        <div class="d-flex order-lg-2 ml-auto header-rightmenu">

                            <div class="dropdown">
                                <a class="nav-link icon full-screen-link" id="fullscreen-button">
                                    <i class="fe fe-maximize-2"></i>
                                </a>
                            </div><!-- full-screen -->
                            <div class="dropdown header-user">
                                <a class="nav-link leading-none siderbar-link" data-toggle="sidebar-right"
                                    data-target=".sidebar-right">
                                    <span class="mr-3 d-none d-lg-block ">
                                        <span class="text-gray-white"><span
                                                class="ml-2">{{ ucfirst(auth()->user()->akun) }}</span></span>
                                    </span>
                                    <span class="avatar avatar-md brround"><img
                                            src="{{ asset('sparic') }}/assets/images/brand/LogoKemenag.png"
                                            alt="Profile-img" class="avatar avatar-md brround"></span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
                                    <div class="header-user text-center mt-4 pb-4">
                                        <span class="avatar avatar-xxl brround"><img
                                                src="{{ asset('sparic') }}/assets/images/users/avatars/19.png"
                                                alt="Profile-img" class="avatar avatar-xxl brround"></span>
                                        <a href="#"
                                            class="dropdown-item text-center font-weight-semibold user h3 mb-0">{{ ucfirst(auth()->user()->akun) }}</a>
                                        <small>{{ ucfirst(auth()->user()->level) }}</small>
                                    </div>
                                    <div class="card-body border-top">
                                        <div class="row">
                                            <div class="col-6 text-center">
                                                <a class="" href=""><i
                                                        class="dropdown-icon mdi mdi-logout-variant fs-30 m-0 leading-tight"></i></a>
                                                <div>Sign out</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div><!-- profile -->
                            <div class="dropdown">
                                <a class="nav-link icon siderbar-link" data-toggle="sidebar-right"
                                    data-target=".sidebar-right">
                                    <i class="fe fe-more-horizontal"></i>
                                </a>
                            </div><!-- Right-siebar-->

                        </div>
                    </div>
                </div>
            </div>
            <!--/app-header-->

            <!-- Sidebar menu-->
            <div class="app-sidebar__overlay" data-toggle="sidebar"></div>
            <aside class="app-sidebar toggle-sidebar">
                <div class="app-sidebar__user">
                    <div class="user-body">
                        <img src="{{ asset('sparic') }}/assets/images/brand/LogoKemenag.png" alt="profile-user"
                            class="rounded-circle w-25">
                    </div>
                    <div class="user-info">
                        <a href="#" class=""><span
                                class="app-sidebar__user-name font-weight-semibold">{{ ucfirst(auth()->user()->akun) }}</span><br>
                            <span
                                class="text-muted app-sidebar__user-designation text-sm">{{ ucfirst(auth()->user()->level) }}</span>
                        </a>
                    </div>
                </div>
                @include('layouts.partials.menus.' . auth()->user()->level)

            </aside>
            <!--sidemenu end-->

            <!-- app-content-->
            <div class="app-content  my-3 my-md-5">
                <div class="side-app">

                    <!-- page-header -->
                    <div class="page-header">
                        <ol class="breadcrumb">
                            <!-- breadcrumb -->
                            @section('breadcrumb')
                                <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                            @show
                        </ol><!-- End breadcrumb -->
                    </div>
                    <!-- End page-header -->
                    <div id="msg-status"></div>
                    @yield('content')

                </div>

                <!-- Right-sidebar-->
                <div class="sidebar sidebar-right sidebar-animate">
                    <div class="panel-body tabs-menu-body side-tab-body p-0 border-0 ">
                        <div class="tab-content border-top">
                            <div class="tab-pane active " id="tab">
                                <div class="card-body p-0">
                                    <div class="header-user text-center mt-4 pb-4">
                                        <span class="avatar avatar-xxl brround"><img
                                                src="{{ asset('sparic') }}/assets/images/brand/LogoKemenag.png"
                                                alt="Profile-img" class="avatar avatar-xxl brround"></span>
                                        <div class="dropdown-item text-center font-weight-semibold user h3 mb-0">
                                            {{ ucfirst(auth()->user()->akun) }}</div>
                                        <small>{{ ucfirst(auth()->user()->level) }}</small>
                                    </div>
                                    <div class="card-body border-top">
                                        <div class="row">

                                            <div class="col-4 text-center">
                                                <a href="{{ route('admin.ganti_password') }}"><i
                                                        class="dropdown-icon mdi mdi-textbox-password fs-30 m-0 leading-tight"></i></a>
                                                <div>Ganti Password</div>
                                            </div>
                                            <div class="col-4 text-center">
                                                <a style="cursor: pointer"
                                                    onclick="document.getElementById('form_logout').submit();"><i
                                                        class="dropdown-icon mdi mdi-logout-variant fs-30 m-0 leading-tight"></i></a>
                                                <div>Sign out</div>
                                            </div>
                                            <form action="{{ route('logout') }}" method="POST" id="form_logout">
                                                @csrf
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div><!-- End Rightsidebar-->
            </div>
            <!-- End app-content-->
        </div>

        <!--footer-->
        <footer class="footer">
            <div class="container">
                <div class="row align-items-center flex-row-reverse">
                    <div class="col-lg-12 col-sm-12   text-center">
                        Copyright © 2022 <a href="#">Pusaka</a>. Develop by <a href="#">IMP Studio</a> All
                        rights reserved.
                    </div>
                </div>
            </div>
        </footer>
        <!-- End Footer-->

    </div>
    <!-- End Page -->

    <!-- Back to top -->
    <a href="#top" id="back-to-top"><i class="fa fa-angle-up"></i></a>

    <!-- Jquery js-->
    <script src="{{ asset('sparic') }}/assets/js/vendors/jquery-3.2.1.min.js"></script>

    <!--Bootstrap.min js-->
    <script src="{{ asset('sparic') }}/assets/plugins/bootstrap/popper.min.js"></script>
    <script src="{{ asset('sparic') }}/assets/plugins/bootstrap/js/bootstrap.min.js"></script>

    <!--Jquery Sparkline js-->
    <script src="{{ asset('sparic') }}/assets/js/vendors/jquery.sparkline.min.js"></script>

    <!-- Chart Circle js-->
    <script src="{{ asset('sparic') }}/assets/js/vendors/circle-progress.min.js"></script>

    <!--Moment js-->
    <script src="{{ asset('sparic') }}/assets/plugins/moment/moment.min.js"></script>

    <!-- Daterangepicker js-->
    <script src="{{ asset('sparic') }}/assets/plugins/bootstrap-daterangepicker/daterangepicker.js"></script>

    <!--Side-menu js-->
    <script src="{{ asset('sparic') }}/assets/plugins/sidemenu/sidemenu-icon.js"></script>

    <!--News Ticker js-->
    <script src="{{ asset('sparic') }}/assets/plugins/newsticker/breaking-news-ticker.min.js"></script>
    <script src="{{ asset('sparic') }}/assets/plugins/newsticker/newsticker.js"></script>

    <!-- Sidebar Accordions js -->
    <script src="{{ asset('sparic') }}/assets/plugins/sidemenu-responsive-tabs/js/easyResponsiveTabs.js"></script>

    <!-- Perfect scroll bar js-->
    <script src="{{ asset('sparic') }}/assets/plugins/pscrollbar/perfect-scrollbar.js"></script>
    <script src="{{ asset('sparic') }}/assets/plugins/pscrollbar/p-scroll.js"></script>

    <!-- Rightsidebar js -->
    <script src="{{ asset('sparic') }}/assets/plugins/sidebar/sidebar.js"></script>

    <!-- INTERNAL Data tables -->
    <script src="{{ asset('sparic') }}/assets/plugins/datatable/js/jquery.dataTables.js"></script>
    <script src="{{ asset('sparic') }}/assets/plugins/datatable/js/dataTables.bootstrap4.js"></script>
    <script src="{{ asset('sparic') }}/assets/plugins/datatable/dataTables.responsive.min.js"></script>
    <script src="{{ asset('sparic') }}/assets/plugins/datatable/responsive.bootstrap4.min.js"></script>

    <!--Select2 js -->
    <script src="{{ asset('sparic') }}/assets/plugins/select2/select2.full.min.js"></script>
    <script src="{{ asset('sparic') }}/assets/js/form-elements.js"></script>
    <!-- Custom js-->
    <script src="{{ asset('sparic') }}/assets/js/custom.js"></script>
    <script src="{{ asset('js/scripts.js') }}"></script>

    <script>
        function changeMenu() {
            var selectBox = document.getElementById("search_menu");
            var selectedValue = selectBox.options[selectBox.selectedIndex].value;
            window.location.assign("{{ route('admin.dashboard') }}/" + selectedValue);
        }
    </script>

    <!--- Sweat Alert -->
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</body>

</html>
