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
                style="padding-top:130px;background: url('{{ asset('mobile') }}/assets/images/banner/banner_page_agama_hindu.svg') top center ;background-repeat: no-repeat; ">
                <div class="product-gallery-details">
                    <p style="font-weight: 700;font-size: 16px;">Informasi</p>
                    <div class="menu-items-v2" style="overflow: auto;margin-top:10px;">
                        <a href="{{ route('public.agama.kitab_hindu') }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_vedas.svg" alt=""></div>
                            <div class="text">Weda</div>
                        </a>
                        <a href="{{ route('public.agama.tempat_ibadah', ['agama' => 'hindu']) }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_puraa.svg" alt=""></div>
                            <div class="text">Pura</div>
                        </a>
                        <a href="{{ route('public.agama.pilihan_doa', ['agama' => 'hindu']) }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_pilihan_doa3.svg" alt="">
                            </div>
                            <div class="text">Pilihan Doa</div>
                        </a>
                        <a href="{{ route('public.agama.materi_keagamaan', ['agama' => 'hindu']) }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_materi_keagamaan2.svg"
                                    alt=""></div>
                            <div class="text">Dharma Wacana</div>
                        </a>
                        <a href="{{ route('public.agama.tokoh_agama', ['agama' => 'hindu']) }}"" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_tokoh_agama3.svg" alt="">
                            </div>
                            <div class="text">Tokoh Agama</div>
                        </a>
                        <a href="{{ route('public.agama.ormas', ['agama' => 'hindu']) }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_ormas.svg" alt=""></div>
                            <div class="text">Ormas</div>
                        </a>
                        <a href="{{ route('public.agama.video_rohani', ['agama' => 'hindu']) }}" align="center">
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
                        <a href="{{ route('public.agama.lembaga_agama', ['agama' => 'hindu']) }}" align="center">
                            <div class="btn" align="center"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_hinduism.svg" alt="">
                            </div>
                            <div class="text">Lembaga Agama</div>
                        </a>
                        <a href="{{ route('public.agama.lembaga_keagamaan', ['agama' => 'hindu']) }}" align="center">
                            <div class="btn" align="center"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_pura_ulun_danu.svg"
                                    alt=""></div>
                            <div class="text">Lembaga Keagamaan</div>
                        </a>
                        <a href="{{ route('public.agama.hindu.pasraman') }}" align="center">
                            <div class="btn" align="center"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_pura.svg" alt=""></div>
                            <div class="text">Pasraman</div>
                        </a>
                    </div>
                </div>
            </div>


            <div class="ph-15px" style="padding-bottom:120px">
                <div class="product-gallery-details">
                    <p style="font-weight: 700;font-size: 16px;">Panduan</p>
                    <div class="menu-items-v2" style="overflow: auto;margin-top:10px;">
                        <a href="{{ route('public.panduan', ['menu' => 'hindu', 'title' => 'pendaftaran-lembaga-agama-hindu']) }}"
                            align="center">
                            <div class="btn" align="center"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_hinduism.svg" alt="">
                            </div>
                            <div class="text">Pendaftaran Lembaga Agama</div>
                        </a>
                        <a href="{{ route('public.panduan', ['menu' => 'hindu', 'title' => 'pendaftaran-lembaga-keagamaan-hindu']) }}"
                            align="center">
                            <div class="btn" align="center"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_pura_ulun_danu.svg"
                                    alt=""></div>
                            <div class="text">Pendaftaran Lembaga Keagamaan</div>
                        </a>
                        <a href="{{ route('public.panduan', ['menu' => 'hindu', 'title' => 'pendaftaran-pasraman-hindu']) }}"
                            align="center">
                            <div class="btn" align="center"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_pura.svg" alt=""></div>
                            <div class="text">Pendaftaran Pasraman</div>
                        </a>
                    </div>
                </div>
            </div>



            {{-- <div class="ph-15px section-title-menu">
                    <div class="title">Berita <span>Keagamaan<span></div>
                    <a class="look-all" align="right" href="{{ route('public.list_berita' , ['agama' => 'hindu']) }}">Lihat Semua</a>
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
                                <?php $gambar = $k->data['child']['']['image'][0]['child']['']['url'][0]['data']; ?>
                                    <!-- Slides -->
                                    <div class="swiper-slide">
                                        <div class="single-product-item product-item--style-2">
                                            <a href="{{$k->get_permalink()}}">
                                            <image class="image" src="{{$gambar}}" style="object-fit: cover;background-size: cover;object-position: top;"/>
                                                <div class="contents-type2">
                                                    <div>{{ substr($k->get_title(),0,50) }}...</div>
                                                    <div class="divdc-berita">
                                                        <div class="dc-berita">{{ $k->get_date() }}</div>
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
