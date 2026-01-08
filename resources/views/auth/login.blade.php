<!doctype html>
<html lang="en" dir="ltr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('sparic/') }}/assets/images/brand/favicon.ico" type="image/x-icon" />
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('sparic/') }}/assets/images/brand/favicon.ico" />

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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
        integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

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
    <link rel="stylesheet" href="{{ asset('asset_direktorat/css/login.css') }}">

</head>

<body class="bg-account">
    <!-- page -->
    <div class="page h-100">

        <!-- page-content -->
        <div class="page-content">
            <div class="container text-center text-dark">
                <div class="row">
                    <div class="col-lg-4 d-block mx-auto">
                        <div class="row">
                            <div class="col-xl-12 col-md-12 col-md-12">
                                <!-- Session Status -->
                                <x-auth-session-status class="mb-4" :status="session('status')" />

                                <!-- Validation Errors -->
                                <x-auth-validation-errors class="mb-4 text-danger" :errors="$errors" />
                                <form method="POST" action="{{ route('login') }}" class="inline">
                                    @csrf
                                    <div class="input-icons">
                                        <div class="text-center mb-6">
                                            <img style="width: 100px; height: 127px;"
                                                src="{{ asset('asset_direktorat/img/logo_login.png') }}"
                                                alt="">
                                        </div>
                                        <div class="input-group-login mb-4">
                                            <i class="fas fa-user"></i>
                                            <x-input id="email" class="input-field   w-full form-control"
                                                type="email" placeholder="Email" name="email" :value="old('email')"
                                                required autofocus />
                                        </div>
                                        <div class="input-group-login mb-4">
                                            <i class="fas fa-lock" id="showPassword" style="cursor:pointer;"
                                                onclick="password()"></i><i class="fas fa-lock-open"
                                                style="display: none; cursor:pointer;" id="hidePassword"
                                                onclick="password()"></i>
                                            <x-input id="password" class="input-field w-full form-control"
                                                type="password" name="password" placeholder="Password"
                                                style="border-top-left-radius: 8px; border-bottom-left-radius: 8px;"
                                                required autocomplete="current-password" />
                                        </div>
                                    </div>

                                    <div class="row d-flex justify-content-end">
                                        <div class="col-12">
                                            <x-button class=" w-100 btn-login" style="border-radius: 8px;">
                                                {{ __('Masuk') }}
                                            </x-button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <!-- page-content end -->
    </div>
    <!-- page End-->
    <!-- Jquery js-->
    <script src="{{ asset('sparic/') }}/assets/js/vendors/jquery-3.2.1.min.js"></script>

    <!--Bootstrap.min js-->
    <script src="{{ asset('sparic/') }}/assets/plugins/bootstrap/popper.min.js"></script>
    <script src="{{ asset('sparic/') }}/assets/plugins/bootstrap/js/bootstrap.min.js"></script>

    <!--Jquery Sparkline js-->
    <script src="{{ asset('sparic/') }}/assets/js/vendors/jquery.sparkline.min.js"></script>

    <!-- Chart Circle js-->
    <script src="{{ asset('sparic/') }}/assets/js/vendors/circle-progress.min.js"></script>

    <!-- Sidebar Accordions js -->
    <script src="{{ asset('sparic/') }}/assets/plugins/sidemenu-responsive-tabs/js/easyResponsiveTabs.js"></script>

    <!--Moment js-->
    <script src="{{ asset('sparic/') }}/assets/plugins/moment/moment.min.js"></script>

    <!-- Daterangepicker js-->
    <script src="{{ asset('sparic/') }}/assets/plugins/bootstrap-daterangepicker/daterangepicker.js"></script>

    <!-- Perfect scroll bar js-->
    <script src="{{ asset('sparic/') }}/assets/plugins/pscrollbar/perfect-scrollbar.js"></script>

    <!-- Custom js-->
    <script src="{{ asset('sparic/') }}/assets/js/custom.js"></script>

    <script>
        function password() {
            var x = document.getElementById('password');
            if (x.type === 'password') {
                x.type = 'text';
                document.getElementById('hidePassword').style.display = "inline-block";
                document.getElementById('showPassword').style.display = "none";
            } else {
                x.type = 'password';
                document.getElementById('showPassword').style.display = "inline-block";
                document.getElementById('hidePassword').style.display = "none";
            }
        }
    </script>

</body>

</html>
