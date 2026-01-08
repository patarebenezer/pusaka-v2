<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<style>
    .background_keagamaan {
        background: linear-gradient(180deg, #41D7BE 0%, #E4F7FD 70%);
        background-repeat: no-repeat;
        background-attachment: fixed;
    }
</style>

<body class="background_keagamaan">

    <main class="main-wrapper">

        <div class="container">

            <!-- ...:::Start Top Tabs:::... -->
            @include('mobile.component.navbar')
            <!-- ...:::End Top Tabs:::... -->


            <!-- ...:::Start Section:::... -->
            <div class="menu-top-section section-gap-top-70 ph-15px"
                style="padding-top:130px;background: url('{{ asset('mobile') }}/assets/images/banner/banner_page_agama_khonghucu.svg') top center ;background-repeat: no-repeat; ">
                <div class="product-gallery-details">
                    <p style="font-weight: 700;font-size: 16px;">Informasi</p>
                    <div class="menu-items-v2" style="overflow: auto;margin-top:10px;">
                        <a href="{{ route('public.agama.kitab_khonghucu') }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_kitab_khonghucu.svg"
                                    alt=""></div>
                            <div class="text">Shi Shu</div>
                        </a>
                        <a href="{{ route('public.agama.tokoh_agama', ['agama' => 'khonghucu']) }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_dewan_rohaniawan.svg"
                                    alt=""></div>
                            <div class="text">Dewan Rohaniawan</div>
                        </a>
                        <a href="{{ route('public.agama.materi_keagamaan', ['agama' => 'khonghucu']) }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_materi_keagamaan2.svg"
                                    alt=""></div>
                            <div class="text">Jiangdao</div>
                        </a>
                        <a href="{{ route('public.agama.ormas', ['agama' => 'khonghucu']) }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_ormas.svg" alt=""></div>
                            <div class="text">Ormas</div>
                        </a>
                        <a href="{{ route('public.agama.video_rohani', ['agama' => 'khonghucu']) }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_video_rohani.svg" alt="">
                            </div>
                            <div class="text">Video Rohani</div>
                        </a>
                    </div>
                </div>
            </div>
            <!-- ...:::End Section:::... -->

            <div class="ph-15px">
                <div class="product-gallery-details">
                    <p style="font-weight: 700;font-size: 16px;">Layanan Keagamaan</p>
                    <div class="menu-items-v2" style="overflow: auto;margin-top:10px;">
                        <a href="{{ route('public.agama.khonghucu.yayasan') }}" align="center">
                            <div class="btn" align="center"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_deal.svg" alt=""></div>
                            <div class="text">Yayasan</div>
                        </a>
                        <a href="{{ route('public.agama.khonghucu.penyuluh') }}" align="center">
                            <div class="btn" align="center"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_dewan_rohaniawan.svg"
                                    alt=""></div>
                            <div class="text">Penyuluh Khonghucu</div>
                        </a>
                    </div>
                </div>
            </div>


            <div class="ph-15px" style="padding-bottom:120px">
                <div class="product-gallery-details">
                    <p style="font-weight: 700;font-size: 16px;">Panduan</p>
                    <div class="menu-items-v2" style="overflow: auto;margin-top:10px;">
                        <a href="{{ route('public.panduan', ['menu' => 'khonghucu', 'title' => 'pendaftaran-tempat-ibadah-khonghucu']) }}"
                            align="center">
                            <div class="btn" align="center"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_chinese.svg" alt="">
                            </div>
                            <div class="text">Pendaftaran Tempat Ibadah</div>
                        </a>
                        <a href="{{ route('public.panduan', ['menu' => 'khonghucu', 'title' => 'pendaftaran-yayasan-khonghucu']) }}"
                            align="center">
                            <div class="btn" align="center"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_deal.svg" alt=""></div>
                            <div class="text">Pendaftaran Yayasan</div>
                        </a>
                        <a href="{{ route('public.panduan', ['menu' => 'khonghucu', 'title' => 'pendaftaran-penyuluh-khonghucu']) }}"
                            align="center">
                            <div class="btn" align="center"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_dewan_rohaniawan.svg"
                                    alt=""></div>
                            <div class="text">Pendaftaran Penyuluh Khonghucu</div>
                        </a>
                    </div>
                </div>
            </div>


            {{-- <div class="ph-15px section-title-menu">
                    <div class="title">Berita <span>Keagamaan<span></div>
                    <a class="look-all" align="right" href="{{ route('public.list_berita' , ['agama' => 'khonghucu']) }}">Lihat Semua</a>
            </div>

            <div class="hero-section section-gap-top-25 ph-15px" style="padding-bottom:120px">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <!-- Start Hero Area -->
                        <div class="hero-area hero-area--style-2 hero-slider-active">
                            <!-- Slider main container -->
                            <div class="swiper">
                                <!-- Additional required wrapper -->
                                <div class="swiper-wrapper">
                                    @foreach ($berita as $k)
                                    <!-- Slides -->
                                    <div class="swiper-slide">
                                        <div class="single-product-item product-item--style-2">
                                            <a href="{{ route('public.detail_berita' , ['id' => $k->id ]) }}">
                                            <image class="image" src="{{ config('do.url').$k->path_gambar }}" style="object-fit: cover;background-size: cover;object-position: top;"/>
                                                <div class="contents-type2">
                                                    <div>{{ substr($k->judul,0,50) }}...</div>
                                                    <div class="divdc-berita">
                                                        <div class="dc-berita">{{ date_format($k->created_at,"D , d M Y") }}</div>
                                                        <div class="dc-berita" align="right">{{ $k->kategori }}</div>
                                                    </div>
                                                </div>
                                            </div>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                        </div>
                        <!-- End Hero Area -->
                    </div>
                </div>
            </div> --}}
        </div>

        </div>

        <!-- ...:::Start User Event Section:::... -->
        @include('mobile.component.navigation')
        <!-- ...:::End User Event Section:::... -->

    </main>

    @include('mobile.partials.js')

</body>

</html>
