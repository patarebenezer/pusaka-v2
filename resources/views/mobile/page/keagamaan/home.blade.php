<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head', ['banner' => $banner])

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
            @include('mobile.component.toptabs')
            <!-- ...:::End Top Tabs:::... -->

            <!-- ...:::Start Hero Slider Section:::... -->
            <div class="hero-section section-gap-top-50 ph-15px"
                style="padding-top:170px;background-image: url('{{ asset('mobile') }}/assets/images/banner/ilustrasi_atas.webp');background-repeat: repeat-x;">
                <div class="row">
                    <div class="col-12">
                        <!-- Start Hero Area -->
                        <div class="hero-area hero-area--style-2 hero-slider-active">
                            <!-- Slider main container -->
                            <div class="swiper2">
                                <!-- Additional required wrapper -->
                                <div class="swiper-wrapper wr-banner">
                                    @foreach ($banner as $k)
                                        <!-- Slides -->
                                        <div class="swiper-slide">
                                            @if ($k->link)
                                                <div class="hero-singel-slide">
                                                    <a href="{{ url($k->link) }}">
                                                        <img class="img-full"
                                                            src="{{ config('do.url') . $k->path_banner }}"
                                                            alt="{{ $k->path_banner }}" class="lazyload" lazy="loading"
                                                            style="width: 100%; height: auto;">
                                                    </a>
                                                </div>
                                            @else
                                                <div class="hero-singel-slide">
                                                    <img class="img-full" src="{{ config('do.url') . $k->path_banner }}"
                                                        alt="{{ $k->path_banner }}" class="lazyload"
                                                        style="width: 100%; height: auto;">
                                                </div>
                                            @endif

                                        </div>
                                    @endforeach
                                </div>
                            </div>

                        </div>
                        <!-- End Hero Area -->
                    </div>
                </div>
            </div>
            <!-- ...:::End Hero Slider Section:::... -->

            <div class="ph-15px">
                <div class="product-gallery-details">
                    <div class="catagories-nav-3 category-agama">
                        <a href="{{ route('public.agama.islam') }}" align="center">
                            <img src="{{ asset('mobile') }}/assets/images/icons/agama01.webp" class="ic-agama"
                                alt="">
                            <div class="text">Islam</div>
                        </a>
                        <a href="{{ route('public.agama.kristen') }}" align="center">
                            <img src="{{ asset('mobile') }}/assets/images/icons/agama02.webp" class="ic-agama"
                                alt="">
                            <div class="text">Kristen</div>
                        </a>
                        <a href="{{ route('public.agama.katolik') }}" align="center">
                            <img src="{{ asset('mobile') }}/assets/images/icons/agama03.webp" class="ic-agama"
                                alt="">
                            <div class="text">Katolik</div>
                        </a>
                    </div>
                    <div class="catagories-nav-3 category-agama" style="margin-top:25px;">
                        <a href="{{ route('public.agama.hindu') }}" align="center">
                            <img src="{{ asset('mobile') }}/assets/images/icons/agama04.webp" class="ic-agama"
                                alt="">
                            <div class="text">Hindu</div>
                        </a>
                        <a href="{{ route('public.agama.buddha') }}" align="center">
                            <img src="{{ asset('mobile') }}/assets/images/icons/agama05.webp" class="ic-agama"
                                alt="">
                            <div class="text">Buddha</div>
                        </a>
                        <a href="{{ route('public.agama.khonghucu') }}" align="center">
                            <img src="{{ asset('mobile') }}/assets/images/icons/agama06.webp" class="ic-agama"
                                alt="">
                            <div class="text">Khonghucu</div>
                        </a>
                    </div>
                </div>
            </div>

            @forelse ($kategoriLayanan as $item)

                <div class="ph-15px section-title-menu">
                    <div class="title">{{ $item->name }}</div>
                </div>

                <div class="ph-15px">
                    <div class="product-gallery-details">
                        <div class="catagories-nav-3">
                            @foreach ($item->menuPublik()->where('status_publish', true)->whereNull('parent_id')->orderBy('nomor_urutan', 'ASC')->take(5)->get() as $value)
                                <a href="{{ count($value->descendants) > 0 ? route('public.sub-menu-publik-mobile', $value->id) : $value->link }}"
                                    align="center">
                                    <img src="{{ 'https://pusaka.s3.ap-southeast-3.amazonaws.com/public' . $value->icon }}"
                                        alt="" style="width: 62px; height: 62px">
                                    <div class="text">{{ $value->title }}</div>
                                </a>
                            @endforeach

                            @if ($item->menuPublik()->count() > 5)
                                <a href="{{ route('public.kategori-layanan', ['slug' => $item->slug]) }}"
                                    align="center">
                                    <img src="{{ asset('mobile/assets/images/icons/ic_lainnya.webp') }}" alt=""
                                        style="width: 62px; height: 62px">
                                    <div class="text">Lainnya</div>
                                </a>
                            @endif
                        </div>

                    </div>
                </div>
            @empty

            @endforelse


            <div class="ph-15px section-title-menu">
                <div class="title">Bantuan dan Pelatihan</div>
            </div>

            <div class="ph-15px">
                <div class="product-gallery-details">
                    <div class="catagories-nav-3 category-agama">
                        <a href="{{ route('public.agama.menu_bantuan', ['bantuan']) }}" align="center">
                            <img src="{{ asset('mobile') }}/assets/images/icons/ic_bantuan.webp" class="ic-agama"
                                alt="">
                            <div class="text">Bantuan</div>
                        </a>
                        <a href="{{ route('public.agama.menu_bantuan', ['beasiswa']) }}" align="center">
                            <img src="{{ asset('mobile') }}/assets/images/icons/ic_beasiswa.webp" class="ic-agama"
                                alt="">
                            <div class="text">Beasiswa</div>
                        </a>
                        <a href="{{ route('public.training.index') }}" class="text-center">
                            <img src="{{ asset('mobile') }}/assets/images/icons/ic_pelatihan.webp" class="ic-agama"
                                alt="">
                            <div class="text">Pelatihan</div>
                        </a>
                    </div>
                    <div class="catagories-nav-3 category-agama" style="margin-top:25px;">
                        <a href="{{ route('public.agama.menu_rekap_bantuan') }}" align="center">
                            <img src="{{ asset('mobile') }}/assets/images/icons/ic_rekap_bantuan.webp"
                                class="ic-agama" alt="">
                            <div class="text">Rekap Bantuan</div>
                        </a>
                        <a href="{{ route('public.agama.menu_rekap_beasiswa') }}" align="center">
                            <img src="{{ asset('mobile') }}/assets/images/icons/ic_rekap_beasiswa.webp"
                                class="ic-agama" alt="">
                            <div class="text">Rekap Beasiswa</div>
                        </a>
                    </div>
                </div>
            </div>

            <div class="ph-15px section-title-menu">
                <div class="title">Testing Integrasi V3</div>
            </div>

            <div class="ph-15px">
                <div class="product-gallery-details">
                    <div class="catagories-nav-3 category-agama">
                        <a href="{{ route('public.redirectToPusakaV3', ['module' => 'dumas']) }}" align="center">
                            <img src="{{ asset('mobile') }}/assets/images/icons/ic_dumas.webp" class="ic-agama"
                                alt="">
                            <div class="text">Layanan Pengaduan Masyarakat dan WBS</div>
                        </a>
                        <a href="{{ route('public.redirectToPusakaV3', ['module' => 'halal']) }}" align="center">
                            <img src="{{ asset('mobile') }}/assets/images/icons/ic_beasiswa.webp" class="ic-agama"
                                alt="">
                            <div class="text">Halal</div>
                        </a>
                        <a href="{{ route('public.redirectToPusakaV3', ['module' => 'nikah']) }}" align="center">
                            <img src="{{ asset('mobile') }}/assets/images/icons/ic_pelatihan.webp" class="ic-agama"
                                alt="">
                            <div class="text">Nikah</div>
                        </a>
                    </div>
                    <div class="catagories-nav-3 category-agama" style="margin-top:25px;">
                        <a href="{{ route('public.redirectToPusakaV3', ['module' => 'buddha']) }}" align="center">
                            <img src="{{ asset('mobile') }}/assets/images/icons/agama05.webp" class="ic-agama"
                                alt="">
                            <div class="text">Buddha</div>
                        </a>
                        <a href="{{ route('public.redirectToPusakaV3', ['module' => 'bantuan']) }}" align="center">
                            <img src="{{ asset('mobile') }}/assets/images/icons/ic_bantuan.webp" class="ic-agama"
                                alt="">
                            <div class="text">Bantuan</div>
                        </a>
                    </div>
                </div>
            </div>

            <div class="ph-15px section-title-menu">
                <div class="title">Berita</div>
                <a class="look-all" align="right" href="{{ route('public.list_berita') }}">Lihat Semua</a>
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
                                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg"
                                        class="shimmer shim-item-type1">
                                    <div class="swiper-wrapper" id="swiper-berita">

                                    </div>
                                </div>
                            </div>
                            <!-- End Hero Area -->
                        </div>
                    </div>
                </div>
                <!-- ...:::End Hero Slider Section:::... -->

                <!-- ...:::Start User Event Section:::... -->
                @include('mobile.component.navigation')
                <!-- ...:::End User Event Section:::... -->

                {{-- @include('mobile.component.loader') --}}
            </div>
    </main>

    @include('mobile.partials.js')
    <script>
        function loadajax() {
            $.ajax({
                type: "get",
                url: "{{ route('public.agama.getBerita') }}",
                dataType: "json",
                success: function(response) {
                    $('.shimmer').hide();
                    var data = '';
                    //perulangan untuk pasrng data JSON ke HTML
                    $.each(response.data, function(i, item) {
                        data += ` <div class="swiper-slide">
                                            <div class="single-product-item product-item--style-2">
                                                <a href="/public/berita/detail/${item['id']}"
                                                    aria-label="berita agama /public/berita/detail/${item['id']}">
                                                    <img class="image"
                                                        alt="${item['image']['medium']}"
                                                        src="${item['image']['medium']}"
                                                        style="object-fit: cover;background-size: cover;object-position: top;"
                                                        class="lazyload" lazy="loading" />
                                                    <div class="contents-type2" style="margin-top: -30px">
                                                        <div>${item['title'].substring(0,80)}...</div>
                                                        <div class="divdc-berita">
                                                            <div class="dc-berita">${item['published_at']}</div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>`;
                    });
                    //memasukan ke element HTML
                    $('#swiper-berita').html(data);
                }
            });
        }

        $(function() {
            $('.shimmer').show();
            setTimeout(loadajax(), 200);
        });

        new Swiper(".hero-slider-active .swiper2", {
            slidesPerView: 1,
            speed: 1500,
            watchSlidesProgress: true,
            loop: true,
            spaceBetween: 10,
            autoplay: true,
            autoplay: {
                delay: 3000,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
        });
    </script>
</body>

</html>
