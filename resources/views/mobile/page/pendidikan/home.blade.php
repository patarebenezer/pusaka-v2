<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<style>
    .background_pendidikan {
        background: #EBFBFF;
        background-repeat: no-repeat;
        background-attachment: fixed;
    }
</style>

<body class="background_pendidikan">

    <main class="main-wrapper">

        <div class="container">

            <!-- ...:::Start Top Tabs:::... -->
            @include('mobile.component.toptabs')
            <!-- ...:::End Top Tabs:::... -->


            <!-- ...:::Start Section:::... -->
            <div class="section-gap-top-70"
                style="padding-top:170px;background-image: url('{{ asset('mobile') }}/assets/images/banner/ilustrasi_atas2.svg');background-repeat: repeat-x;">
                <div class="ph-15px">
                    <div class="product-gallery-details">
                        <div class="catagories-nav-3">
                            <!-- <a href="{{ route('public.pendidikan.epustaka') }}" align="center">
                                <div class="btn"><img width="33" height="21"
                                        src="{{ asset('mobile') }}/assets/images/icons/ic_epustaka.svg" alt="">
                                </div>
                                <div class="text">E-Pustaka</div>
                            </a> -->
                            <a href="{{ route('public.pendidikan.video_pembelajaran') }}" align="center">
                                <div><img style="width: 42px !important; height: 42px !important;"
                                        src="{{ asset('mobile') }}/assets/images/icons/ic_video_pembelajaran_baru.svg"
                                        alt=""></div>
                                <div class="text">Video Pembelajaran</div>
                            </a>
                            <a href="{{ route('public.pendidikan.menu_lembaga_pendidikan') }}" align="center">
                                <div><img style="width: 42px !important; height: 42px !important;"
                                        src="{{ asset('mobile') }}/assets/images/icons/ic_lembaga_baru.svg"
                                        alt=""></div>
                                <div class="text">Lembaga Pendidikan</div>
                            </a>
                            <a href="https://paspor.siap-online.com/cas/login?&service=https://padamu.siap.web.id/login"
                                align="center">
                                <div><img style="width: 42px !important; height: 42px !important;"
                                        src="{{ asset('mobile') }}/assets/images/icons/ic_simpatika_baru.svg"
                                        alt="">
                                </div>
                                <div class="text">Layanan Simpatika</div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ...:::End Section:::... -->

        </div>


        <!-- ...:::Start User Event Section:::... -->
        @include('mobile.component.navigation')
        <!-- ...:::End User Event Section:::... -->
        {{-- @include('mobile.component.loader') --}}

    </main>

    @include('mobile.partials.js')

</body>

</html>
