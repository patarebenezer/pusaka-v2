<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<style>
    .responsive-iframe {
        width: 100%;
        height: 200px;
    }
</style>


<body>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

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
                                            <a href="{{ route('public.keagamaan') }}">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#222222" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                Halal
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- End Navbar Area -->
                </div>
            </div>
            <!-- ...:::End Navbar Section:::... -->


            <div class="section-gap-top-70 ph-15px">

                <div>Layanan</div>
                <div class="cart-items-wrapper section-gap-top-15">
                    <ul class="cart-item-list">

                        <!-- Start Menu List Item -->
                        <li class="menu-list-item"
                            onclick="location.href='{{ route('public.halal.cari_produk_halal') }}';">
                            <div class="image">
                                <img width="20" height="20"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_menu_halal2.svg" alt="">
                            </div>
                            <div class="content">
                                <div class="details">
                                    <a class="title">Cari Produk Halal</a>
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                            </div>
                        </li>

                        <!-- Start Menu List Item -->
                        <li class="menu-list-item"
                            onclick="location.href='{{ route('public.halal.cek_sertifikat_halal') }}';">
                            <div class="image">
                                <img width="20" height="20"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_menu_halal.svg" alt="">
                            </div>
                            <div class="content">
                                <div class="details">
                                    <a class="title">Cek Sertifikat Halal</a>
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                            </div>
                        </li>

                    </ul>
                </div>

                <div class="section-gap-top-15">Prosedur</div>
                <div class="cart-items-wrapper section-gap-top-15">
                    <ul class="cart-item-list">
                        <!-- Start Menu List Item -->
                        <li class="menu-list-item"
                            onclick="location.href='{{ route('public.panduan', ['menu' => 'halal', 'title' => 'prosedur-sertitfikat-halal']) }}';">
                            <div class="image">
                                <img width="20" height="20"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_menu_halal3.svg" alt="">
                            </div>
                            <div class="content">
                                <div class="details">
                                    <a class="title">Prosedur Sertifikat Halal</a>
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                            </div>
                        </li>

                        <!-- Start Menu List Item -->
                        <li class="menu-list-item"
                            onclick="location.href='{{ route('public.panduan', ['menu' => 'halal', 'title' => 'alur-proses']) }}';">
                            <div class="image">
                                <img width="20" height="20"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_menu_halal3.svg" alt="">
                            </div>
                            <div class="content">
                                <div class="details">
                                    <a class="title">Alur Proses</a>
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>

            </div>

        </div>

        </div>

    </main>

    @include('mobile.partials.js')

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        // In your Javascript (external .js resource or <script> tag)
        $(document).ready(function() {
            $('.between-input-item-select').select2();
        });
    </script>

</body>

</html>
