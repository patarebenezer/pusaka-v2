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

    <!---Icons css-->
    <link href="{{ asset('sparic/') }}/assets/css/icons.css" rel="stylesheet" />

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
</head>
<style>
    body {
        background-image: url({{ asset('asset_direktorat/img/bg-login.png') }})
    }
    .form-control {
        border: 0;
        outline: none;
        border-radius: 8px;
    }
    .input-group-addon {
        border: 0;
        outline: none;
        border-top-right-radius: 8px;
        border-bottom-right-radius: 8px;
        margin-left: -5px;
        margin-top: 4px;
    }
</style>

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
                                <x-auth-validation-errors class="mb-4" :errors="$errors" />
                                <form method="POST" action="{{ route('password.email') }}">
                                    @csrf
                                    <div class="text-center mb-6">
                                        <img src="{{ asset('asset_direktorat/img/reset_password.png') }}" alt="">
                                    </div>
                                    <h6 class="text-white text-center">Anda akan menerima tautan untuk memperbaharui kata sandi akun anda di email</h6>
                                    <div class="input-group mb-3">
                                        <x-input id="email" class="block mt-1 w-full form-control" type="email"  placeholder="Email" name="email" :value="old('email')" required autofocus />
                                    </div>
                                    <div class="row d-flex justify-content-end">
                                        <div class="col-12">
                                            <x-button class="btn-block" style="border-radius: 8px; background-color: #03662D;">
                                                {{ __('Kirim Email') }}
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
    <script src="../../assets/js/vendors/jquery-3.2.1.min.js"></script>

    <!--Bootstrap.min js-->
    <script src="../../assets/plugins/bootstrap/popper.min.js"></script>
    <script src="../../assets/plugins/bootstrap/js/bootstrap.min.js"></script>

    <!--Jquery Sparkline js-->
    <script src="../../assets/js/vendors/jquery.sparkline.min.js"></script>

    <!-- Chart Circle js-->
    <script src="../../assets/js/vendors/circle-progress.min.js"></script>

    <!-- Sidebar Accordions js -->
    <script src="../../assets/plugins/sidemenu-responsive-tabs/js/easyResponsiveTabs.js"></script>

    <!--Moment js-->
    <script src="../../assets/plugins/moment/moment.min.js"></script>

    <!-- Daterangepicker js-->
    <script src="../../assets/plugins/bootstrap-daterangepicker/daterangepicker.js"></script>

    <!-- Perfect scroll bar js-->
    <script src="../../assets/plugins/pscrollbar/perfect-scrollbar.js"></script>

    <!-- Custom js-->
    <script src="../../assets/js/custom.js"></script>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function (e) {
            // toggle the type attribute
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
        });
    </script>

</body>

</html>
