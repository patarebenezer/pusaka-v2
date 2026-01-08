<!doctype html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta content="Sparic– Creative Admin Multipurpose Responsive Bootstrap4 Dashboard HTML Template"
        name="description">
    <meta content="Spruko Technologies Private Limited" name="author">
    <meta name="keywords"
        content="html admin template, bootstrap admin template premium, premium responsive admin template, admin dashboard template bootstrap, bootstrap simple admin template premium, web admin template, bootstrap admin template, premium admin template html5, best bootstrap admin template, premium admin panel template, admin template" />
        <meta name="csrf-token" content="{{ csrf_token() }}" />
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('asset_direktorat/img/logoatas.png') }}" type="image/x-icon" />
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('asset_direktorat/img/logoatas.png') }}" />

    <!-- Title -->
    <title>Pusaka Kemenag</title>

    <!--Bootstrap.min css-->
    <link rel="stylesheet" href="{{ asset('sparic/') }}/assets/plugins/bootstrap/css/bootstrap.min.css">

    <!-- Dashboard css -->
    <link href="{{ asset('sparic/') }}/assets/css/style.css" rel="stylesheet" />
    <link href="{{ asset('sparic/') }}/assets/css/skin-mode.css" rel="stylesheet" />
    <link href="{{ asset('sparic/') }}/assets/css/dark-style.css" rel="stylesheet" />

    <!-- Perfect scroll bar css-->
    <link href="{{ asset('sparic/') }}/assets/plugins/pscrollbar/perfect-scrollbar.css" rel="stylesheet" />

    <!--Sidemenu css-->
    <link rel="stylesheet" href="{{ asset('sparic/') }}/assets/css/closed-sidemenu.css">

    <!--Daterangepicker css-->
    <link href="{{ asset('sparic/') }}/assets/plugins/bootstrap-daterangepicker/daterangepicker.css" rel="stylesheet" />

    <!-- Sidebar Accordions css -->
    <link href="{{ asset('sparic/') }}/assets/css/easy-responsive-tabs.css" rel="stylesheet">

    <!-- Rightsidebar css -->
    <link href="{{ asset('sparic/') }}/assets/plugins/sidebar/sidebar.css" rel="stylesheet">

    <!--News ticker css -->
    <link href="{{ asset('sparic/') }}/assets/plugins/newsticker/breaking-news-ticker.css" rel="stylesheet" />

    <!---Icons css-->
    <link href="{{ asset('sparic/') }}/assets/css/icons.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
    <!--Fonts-->
    {{-- <link id="font" rel="stylesheet" type="text/css" media="all"
        href="{{ asset('sparic/') }}/assets/colors/fonts/font1.css" /> --}}
    <!-- Color-skins css -->
    <link id="theme" rel="stylesheet" type="text/css" media="all"
        href="{{ asset('sparic/') }}/assets/colors/color-skins/color.css" />
    <link rel="stylesheet" href="{{ asset('sparic/') }}/assets/css/demo-styles.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <style>
        .btn-custome-orange {
            background-color: rgba(252, 164, 32, 0.99);
        }

        #my {
            zoom: 100%;
        }

        * {
            font-family: 'Nunito', sans-serif;
        }

        .font-size10 {
            font-size: 10px;
        }

        .font-size12 {
            font-size: 12px;
        }

        .font-size13 {
            font-size: 13px;
        }

        .font-size14 {
            font-size: 14px;
        }

        .font-size15 {
            font-size: 15px;
        }

        .font-size18 {
            font-size: 18px;
        }

        .font-size20 {
            font-size: 20px;
        }

        .font-size30 {
            font-size: 30px;
        }

        .font-size40 {
            font-size: 40px;
        }

        .font-size50 {
            font-size: 50px;
        }

        .font-weight400 {
            font-weight: 400;
        }

        .font-weight500 {
            font-weight: 500;
        }

        .font-weight600 {
            font-weight: 600;
        }

        .font-weight700 {
            font-weight: 700;
        }

        .font-weight800 {
            font-weight: 800;
        }

    </style>

    @stack('css')
</head>

<body class="app sidebar-mini sidebar-gone sidenav-toggled">

    @if (Route::is('direktorat.profile'))
    
    @else 
       <!--Global-Loader-->
       {{-- <div id="global-loader">
        <img src="{{ asset('sparic/') }}/assets/images/brand/icon.png" alt="loader">
    </div> --}}

    @endif

    <div class="page">
        <div class="page-main">

            <!--app-header-->
            @include('layouts.partial_direktorat.navbar')
            <!--app-header-->

            <!-- app-content-->
            @if(Route::is('direktorat.daftar_sebaran_ponpes') || Route::is('direktorat.daftar_lembaga') ||
            Route::is('direktorat.detail_lembaga') || Route::is('direktorat.profile_ustadz') )

            <div class="app-content  my-3 my-md-1 p-0" style="background-color: #EDE9E9">
                @else
                <div class="app-content  my-3 my-md-1 p-0">


                    @endif

                    @if (request()->routeIs('direktorat.view_profile'))
                    <div class="hidden" style="visibility: hidden;">
                        @include('direktorat.navsub_map')
                    </div>
                    @else
                    @include('direktorat.navsub_map')
                    @endif
                    @yield('content')
                    <!--End side app-->
                </div>
                <!-- End app-content-->
            </div>


            @include('layouts.partial_direktorat.footer')
        </div>
        <!-- End Page -->

        <!-- Back to top -->
        {{-- <a href="#top" id="back-to-top"><i class="fa fa-angle-up"></i></a> --}}

        <!-- Jquery js-->
        <script src="{{ asset('sparic/') }}/assets/js/vendors/jquery-3.2.1.min.js"></script>

        <!--Bootstrap.min js-->
        <script src="{{ asset('sparic/') }}/assets/plugins/bootstrap/popper.min.js"></script>
        <script src="{{ asset('sparic/') }}/assets/plugins/bootstrap/js/bootstrap.min.js"></script>

        <!--Jquery Sparkline js-->
        <script src="{{ asset('sparic/') }}/assets/js/vendors/jquery.sparkline.min.js"></script>

        <!-- Chart Circle js-->
        <script src="{{ asset('sparic/') }}/assets/js/vendors/circle-progress.min.js"></script>

        <!--Moment js-->
        <script src="{{ asset('sparic/') }}/assets/plugins/moment/moment.min.js"></script>

        <!-- Daterangepicker js-->
        <script src="{{ asset('sparic/') }}/assets/plugins/bootstrap-daterangepicker/daterangepicker.js"></script>

        <!--Side-menu js-->
        <script src="{{ asset('sparic/') }}/assets/plugins/side-menu/sidemenu-1/sidemenu-1.js"></script>

        <!--News Ticker js-->
        <script src="{{ asset('sparic/') }}/assets/plugins/newsticker/breaking-news-ticker.min.js"></script>
        <script src="{{ asset('sparic/') }}/assets/plugins/newsticker/newsticker.js"></script>

        <!-- Sidebar Accordions js -->
        <script src="{{ asset('sparic/') }}/assets/plugins/sidemenu-responsive-tabs/js/easyResponsiveTabs.js"></script>

        <!-- Perfect scroll bar js-->
        {{-- <script src="{{ asset('sparic/') }}/assets/plugins/pscrollbar/perfect-scrollbar.js"></script> --}}
        {{-- <script src="{{ asset('sparic/') }}/assets/plugins/pscrollbar/p-scroll.js"></script> --}}

        <!-- Rightsidebar js -->
        <script src="{{ asset('sparic/') }}/assets/plugins/sidebar/sidebar.js"></script>

        <!--Time Counter js-->
        <script src="{{ asset('sparic/') }}/assets/plugins/counters/jquery.missofis-countdown.js"></script>
        <script src="{{ asset('sparic/') }}/assets/plugins/counters/counter.js"></script>

        <!-- ApexChart -->
        <script src="{{ asset('sparic/') }}/assets/js/apexcharts.js"></script>

        <!-- Charts js-->
        <script src="{{ asset('sparic/') }}/assets/plugins/chart/chart.bundle.js"></script>
        <script src="{{ asset('sparic/') }}/assets/plugins/chart/utils.js"></script>

        <!--Peitychart js-->
        <script src="{{ asset('sparic/') }}/assets/plugins/peitychart/jquery.peity.min.js"></script>
        <script src="{{ asset('sparic/') }}/assets/plugins/peitychart/peitychart.init.js"></script>

        <!-- Custom-charts js-->
        <script src="{{ asset('sparic/') }}/assets/js/index1.js"></script>

        <!-- Custom js-->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/js/all.min.js"
            integrity="sha512-6PM0qYu5KExuNcKt5bURAoT6KCThUmHRewN3zUFNaoI6Di7XJPTMoT6K0nsagZKk2OB4L7E3q1uQKHNHd4stIQ=="
            crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="{{ asset('sparic/') }}/assets/js/custom.js"></script>
        <script src="https://code.highcharts.com/maps/highmaps.js"></script>
        <script src="https://code.highcharts.com/maps/modules/exporting.js"></script>
        {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/datatables/1.10.21/js/jquery.dataTables.min.js"
        integrity="sha512-BkpSL20WETFylMrcirBahHfSnY++H2O1W+UnEEO4yNIl+jI2+zowyoGJpbtk6bx97fBXf++WJHSSK2MV4ghPcg=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script> --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.print.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script type="text/javascript" src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>
    @if(Session::get('error'))
    <script>
      Swal.fire({
        text: '{{Session::get('error')}}',
        icon: 'error',
        confirmButtonText: 'Ok'
      })
    </script>
    @endif

    @if(Session::get('success'))
    <script>
      Swal.fire({
        text: '{{Session::get('success')}}',
        icon: 'success',
        confirmButtonText: 'Ok'
        timer: 2000,
      })
    </script>
    @endif
    @stack('js')

     {{-- <script>
        (async () => {

                const topology = await fetch(
                    'https://code.highcharts.com/mapdata/countries/id/id-all.topo.json'
                ).then(response => response.json());

              
                const data = [
                    ['id-3700', 10],
                    ['id-ac', 11],
                    ['id-jt', 12],
                    ['id-be', 13],
                    ['id-bt', 14],
                    ['id-kb', 15],
                    ['id-bb', 16],
                    ['id-ba', 17],
                    ['id-ji', 18],
                    ['id-ks', 19],
                    ['id-nt', 20],
                    ['id-se', 21],
                    ['id-kr', 22],
                    ['id-ib', 23],
                    ['id-su', 24],
                    ['id-ri', 25],
                    ['id-sw', 26],
                    ['id-ku', 27],
                    ['id-la', 28],
                    ['id-sb', 29],
                    ['id-ma', 30],
                    ['id-nb', 31],
                    ['id-sg', 32],
                    ['id-st', 33],
                    ['id-pa', 34],
                    ['id-jr', 35],
                    ['id-ki', 36],
                    ['id-1024', 37],
                    ['id-jk', 38],
                    ['id-go', 39],
                    ['id-yo', 40],
                    ['id-sl', 41],
                    ['id-sr', 42],
                    ['id-ja', 43],
                    ['id-kt', 44]
                ];

                Highcharts.mapChart('container-map', {
                    chart: {
                        backgroundColor: 'transparent',
                        map: topology,
                    },

                    title: {
                        text: 'Highcharts Maps '
                    },

                    subtitle: {
                        text: 'Source map: <a href="http://code.highcharts.com/mapdata/countries/id/id-all.topo.json">Indonesia</a>'
                    },

                    mapNavigation: {
                        enabled: true,
                        buttonOptions: {
                            verticalAlign: 'bottom'
                        }
                    },

                    colorAxis: {
                        min: 1,
                        type: 'logarithmic',
                        minColor: '#17f975',
                        maxColor: '#03662D',
                        stops: [
                            [0, '#8dffbd'],
                            [0.67, '#17f975'],
                            [1, '#03662D']
                        ]
                    },

                    series: [{
                        data: data,
                        name: 'Data',
                        states: {
                            hover: {
                                color: '#BADA55'
                            }
                        },
                        zIndex: 2,
                        dataLabels: {
                            enabled: true,
                            format: '{point.name}'
                        }
                    }]
                });

            })(); --}}

        </script> 
</body>

</html>
