<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<body>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        .form-control {
            padding: 10px;
            width: 100%;
            border-radius: 10px;
            border-style: solid;
            border-width: 1px;
            border-color: #E1E1E1;
            height: 48px;
        }
    </style>

    <main class="main-wrapper">

        <div class="container">

            <!-- ...:::Start Navbar Section:::... -->
            <div class="header-section ph-15px navbar-top-white">
                <div class="container">
                    <!-- Start Navbar Area -->
                    <div class="header-area">
                        <div class="header-top-area header-top-area--style-1">
                            <ul class="event-list">
                                <li>
                                    <div class="login-wrapper">
                                        <div class="section-content">
                                            <a href="{{ route('public.agama.islam') }}">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#222222" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                Pendaftaran Haji
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ...:::End Navbar Section:::... -->


            <div class="section-gap-top-80 ph-15px">
                <div class="container">
                    <p style="font-size: 16px">Isi Data</p>
                    <hr>
                    <div class="form-group">
                        <label>Lorem ipsum : </label>
                        <input type="text" class="form-text mt-2 form-control" placeholder="lorem ipsum">
                    </div>
                </div>
            </div>

        </div>

    </main>

    @include('mobile.partials.js')

    <script>
        < script src = "https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js" >
    </script>

</body>

</html>
