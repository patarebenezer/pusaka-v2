<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<style>
    .background_pendaftaran_haji {
        background: linear-gradient(180deg, #2B8BE9 0%, #DEDFFF 55.42%, #FFFFFF 100%);
        background-repeat: no-repeat;
        background-attachment: fixed;

    }
</style>

<body class="background_pendaftaran_haji">


    <main class="main-wrapper">

        <div class="container">

            <!-- ...:::Start Navbar Section:::... -->
            <div class="header-section ph-15px {{-- navbar-top --}}">
                <div class="container">
                    <!-- Start Navbar Area -->
                    <div class="header-area">
                        <div class="header-top-area header-top-area--style-1">
                            <ul class="event-list">
                                <li>
                                    <div class="login-wrapper">
                                        <div class="section-content ">
                                            <p class="c-white">
                                                &nbsp;&nbsp;
                                                {{ $title }}
                                            </p>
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

            <!-- ...:::Start Section:::... -->
            <div class="menu-top-section section-gap-top-70 ph-15px"
                style="padding-top:130px;background: url('{{ asset('mobile') }}/assets/images/banner/banner_page_pendaftaran_haji.svg') top center ;background-repeat: no-repeat; ">
                <div class="product-gallery-details">
                    <a style="font-weight: 700;font-size: 16px;">Pendaftaran</a>
                    <div class="menu-items-v2" style="overflow: auto;margin-top:10px;">
                        {{-- <a href="{{ route('public.pendaftaran_haji.cek_validasi', 'public.pendaftaran_haji.dokumen_pendaftaran') }}" --}}
                        <a href="{{ route('public.pendaftaran_haji.dokumen_pendaftaran') }}" align="center">
                            <div class="btn"><img width="50" height="25"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_upload_dokumen.svg"
                                    alt=""></div>
                            <div class="text">Upload Dokumen</div>
                        </a>
                        {{-- <a href="{{ route('public.pendaftaran_haji.cek_validasi', 'public.pendaftaran_haji.status_pendaftaran') }}" --}}
                        <a href="{{ route('public.pendaftaran_haji.status_pendaftaran') }}" align="center">
                            <div class="btn"><img width="50" height="25"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_status_pendaftaran_haji.svg"
                                    alt=""></div>
                            <div class="text">Status Pendaftaran</div>
                        </a>
                    </div>
                </div>
            </div>
            <!-- ...:::End Section:::... -->
        </div>

    </main>

    <!-- ...:::Start User Event Section:::... -->
    @include('mobile.page.keagamaan.islam.pendaftaran_haji.after_login.navigation')
    <!-- ...:::End User Event Section:::... -->

    @include('mobile.partials.js')

    <script></script>

</body>

</html>

@include('mobile.page.keagamaan.islam.pendaftaran_haji.after_login.navigation')
