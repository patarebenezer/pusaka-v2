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
                style="padding-top:130px;background: url('{{ asset('mobile') }}/assets/images/banner/banner_page_agama_buddha.svg') top center ;background-repeat: no-repeat; ">
                <div class="product-gallery-details">
                    <p style="font-weight: 700;font-size: 16px;">Informasi</p>
                    <div class="menu-items-v2" style="overflow: auto;margin-top:10px;">
                        <a href="{{ route('public.agama.kitab_buddha') }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_buddhist.svg" alt="">
                            </div>
                            <div class="text">Tripitaka</div>
                        </a>
                        <a href="{{ route('public.agama.tempat_ibadah', ['agama' => 'buddha']) }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_borobudur.svg" alt="">
                            </div>
                            <div class="text">Vihara</div>
                        </a>
                        <a href="{{ route('public.agama.tokoh_agama', ['agama' => 'buddha']) }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_tokoh_agama4.svg" alt="">
                            </div>
                            <div class="text">Tokoh Agama</div>
                        </a>
                        <a href="{{ route('public.agama.pilihan_doa', ['agama' => 'buddha']) }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_pilihan_doa3.svg" alt="">
                            </div>
                            <div class="text">Pilihan Doa</div>
                        </a>
                        <a href="{{ route('public.agama.materi_keagamaan', ['agama' => 'buddha']) }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_materi_keagamaan2.svg"
                                    alt=""></div>
                            <div class="text">Pesan Dharma</div>
                        </a>
                        <a href="{{ route('public.agama.video_rohani', ['agama' => 'buddha']) }}" align="center">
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
                        <a href="{{ route('public.agama.buddha.organisasi') }}" align="center">
                            <div class="btn" align="center"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_deal.svg" alt=""></div>
                            <div class="text">Organisasi</div>
                        </a>
                        <a href="{{ route('public.agama.buddha.majelis_perkumpulan_keagamaan') }}" align="center">
                            <div class="btn" align="center"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_team.svg" alt=""></div>
                            <div class="text">Majelis/Perkumpulan Keagamaan</div>
                        </a>
                        <a href="{{ route('public.agama.buddha.yayasan_keagamaan') }}" align="center">
                            <div class="btn" align="center"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_buddism.svg" alt="">
                            </div>
                            <div class="text">Yayasan Keagamaan</div>
                        </a>
                        <a href="{{ route('public.agama.buddha.sanggar_seni_keagamaan') }}" align="center">
                            <div class="btn" align="center"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_creativity.svg" alt="">
                            </div>
                            <div class="text">Sanggar Seni Keagamaan</div>
                        </a>
                    </div>
                </div>
            </div>


            <div class="ph-15px" style="padding-bottom:120px">
                <div class="product-gallery-details">
                    <p style="font-weight: 700;font-size: 16px;">Panduan</p>
                    <div class="menu-items-v2" style="overflow: auto;margin-top:10px;">
                        <a href="{{ route('public.panduan', ['menu' => 'buddha', 'title' => 'pendaftaran-tempat-ibadah-buddha']) }}"
                            align="center">
                            <div class="btn" align="center"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_borobudur.svg" alt="">
                            </div>
                            <div class="text">Pendaftaran Tempat Ibadah</div>
                        </a>
                        <a href="{{ route('public.panduan', ['menu' => 'buddha', 'title' => 'pendaftaran-organisasi-buddha']) }}"
                            align="center">
                            <div class="btn" align="center"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_deal.svg" alt=""></div>
                            <div class="text">Pendaftaran Organisasi</div>
                        </a>
                        <a href="{{ route('public.panduan', ['menu' => 'buddha', 'title' => 'pendaftaran-majelis-keagamaan-buddha']) }}"
                            align="center">
                            <div class="btn" align="center"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_team.svg" alt=""></div>
                            <div class="text">Pendaftaran Majelis Keagamaan</div>
                        </a>
                        <a href="{{ route('public.panduan', ['menu' => 'buddha', 'title' => 'pendaftaran-yayasan-keagamaan-buddha']) }}"
                            align="center">
                            <div class="btn" align="center"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_buddism.svg" alt="">
                            </div>
                            <div class="text">Pendaftaran Yayasan Keagamaan</div>
                        </a>
                        <a href="{{ route('public.panduan', ['menu' => 'buddha', 'title' => 'pendaftaran-sanggar-seni-keagamaan-buddha']) }}"
                            align="center">
                            <div class="btn" align="center"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_creativity.svg" alt="">
                            </div>
                            <div class="text">Pendaftaran Sanggar Seni Keagamaan</div>
                        </a>
                    </div>
                </div>
            </div>


            {{-- <div class="ph-15px section-title-menu">
                    <div class="title">Berita <span>Keagamaan<span></div>
                    <a class="look-all" align="right" href="{{ route('public.list_berita' , ['agama' => 'buddha']) }}">Lihat Semua</a>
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
