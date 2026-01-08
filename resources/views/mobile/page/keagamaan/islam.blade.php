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
                style="padding-top:130px;background: url('{{ asset('mobile') }}/assets/images/banner/banner_page_agama_islam.svg') top center ;background-repeat: no-repeat; ">
                <div class="product-gallery-details">
                    <div class="info-sholat">
                        <a href="{{ route('public.agama.islam.jadwal_sholat') }}">
                            <div class="item-info-sholat" style="display:flex;">
                                <svg width="29" height="30" viewBox="0 0 29 30" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M18.4167 13.5834H15.5833V7.91671C15.5833 7.54098 15.4341 7.18065 15.1684 6.91497C14.9027 6.6493 14.5424 6.50004 14.1667 6.50004C13.791 6.50004 13.4306 6.6493 13.1649 6.91497C12.8993 7.18065 12.75 7.54098 12.75 7.91671V15C12.75 15.3758 12.8993 15.7361 13.1649 16.0018C13.4306 16.2675 13.791 16.4167 14.1667 16.4167H18.4167C18.7924 16.4167 19.1527 16.2675 19.4184 16.0018C19.6841 15.7361 19.8333 15.3758 19.8333 15C19.8333 14.6243 19.6841 14.264 19.4184 13.9983C19.1527 13.7326 18.7924 13.5834 18.4167 13.5834ZM14.1667 0.833374C11.3648 0.833374 8.62579 1.66423 6.29609 3.22089C3.9664 4.77754 2.15062 6.99007 1.07838 9.57869C0.00613819 12.1673 -0.274409 15.0158 0.272215 17.7638C0.818839 20.5119 2.16808 23.0361 4.14933 25.0174C6.13057 26.9986 8.65483 28.3479 11.4029 28.8945C14.151 29.4411 16.9994 29.1606 19.588 28.0883C22.1766 27.0161 24.3892 25.2003 25.9458 22.8706C27.5025 20.5409 28.3333 17.8019 28.3333 15C28.3292 11.2441 26.8353 7.64317 24.1794 4.98731C21.5235 2.33145 17.9226 0.837551 14.1667 0.833374ZM14.1667 26.3334C11.9252 26.3334 9.73397 25.6687 7.87021 24.4234C6.00645 23.178 4.55383 21.408 3.69604 19.3371C2.83825 17.2662 2.61381 14.9875 3.05111 12.789C3.48841 10.5906 4.5678 8.57116 6.1528 6.98616C7.73779 5.40117 9.7572 4.32177 11.9557 3.88447C14.1541 3.44718 16.4329 3.67161 18.5038 4.52941C20.5746 5.3872 22.3447 6.83982 23.59 8.70358C24.8353 10.5673 25.5 12.7585 25.5 15C25.4966 18.0048 24.3014 20.8855 22.1768 23.0101C20.0521 25.1348 17.1714 26.3299 14.1667 26.3334Z"
                                        fill="url(#paint0_linear_18_232)" />
                                    <defs>
                                        <linearGradient id="paint0_linear_18_232" x1="14.1667" y1="0.833374"
                                            x2="14.1667" y2="29.1667" gradientUnits="userSpaceOnUse">
                                            <stop stop-color="#41D8BF" />
                                            <stop offset="1" stop-color="#6370E7" />
                                        </linearGradient>
                                    </defs>
                                </svg>
                                <div style="margin-left:10px;">
                                    <a style="font-weight: 700;font-size: 16px;"
                                        href="{{ route('public.agama.islam.jadwal_sholat') }}" id="time">-<a><br>
                                            <a style="font-weight: 400;font-size: 12px;color: #CCCCCC;"
                                                href="{{ route('public.agama.islam.jadwal_sholat') }}"
                                                id="waktuSholat">-<a>
                                </div>
                            </div>
                        </a>
                        <a href="https://qiblafinder.withgoogle.com/" class="item-info-sholat" align="right"><img
                                width="63" height="51" src="{{ asset('mobile') }}/assets/images/img_kiblat.svg"
                                alt=""></a>
                    </div>
                    <div style="display;flex;">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M8.00002 1.33331C6.58553 1.33331 5.22898 1.89522 4.22878 2.89541C3.22859 3.8956 2.66669 5.25216 2.66669 6.66665C2.66669 10.2666 7.36669 14.3333 7.56669 14.5066C7.68744 14.6099 7.84112 14.6667 8.00002 14.6667C8.15892 14.6667 8.3126 14.6099 8.43335 14.5066C8.66669 14.3333 13.3334 10.2666 13.3334 6.66665C13.3334 5.25216 12.7715 3.8956 11.7713 2.89541C10.7711 1.89522 9.41451 1.33331 8.00002 1.33331ZM8.00002 13.1C6.58002 11.7666 4.00002 8.89331 4.00002 6.66665C4.00002 5.60578 4.42145 4.58836 5.17159 3.83822C5.92174 3.08807 6.93915 2.66665 8.00002 2.66665C9.06089 2.66665 10.0783 3.08807 10.8284 3.83822C11.5786 4.58836 12 5.60578 12 6.66665C12 8.89331 9.42002 11.7733 8.00002 13.1ZM8.00002 3.99998C7.4726 3.99998 6.95703 4.15638 6.5185 4.44939C6.07997 4.74241 5.73818 5.15889 5.53634 5.64616C5.33451 6.13343 5.2817 6.6696 5.38459 7.18689C5.48749 7.70417 5.74146 8.17932 6.1144 8.55226C6.48734 8.9252 6.9625 9.17918 7.47978 9.28207C7.99706 9.38497 8.53324 9.33216 9.02051 9.13032C9.50778 8.92849 9.92426 8.5867 10.2173 8.14817C10.5103 7.70964 10.6667 7.19406 10.6667 6.66665C10.6667 5.9594 10.3857 5.28112 9.88564 4.78103C9.38554 4.28093 8.70726 3.99998 8.00002 3.99998ZM8.00002 7.99998C7.73631 7.99998 7.47853 7.92178 7.25926 7.77527C7.03999 7.62876 6.8691 7.42053 6.76818 7.17689C6.66726 6.93326 6.64086 6.66517 6.69231 6.40653C6.74375 6.14788 6.87074 5.91031 7.05721 5.72384C7.24368 5.53737 7.48126 5.41038 7.7399 5.35893C7.99854 5.30749 8.26663 5.33389 8.51026 5.43481C8.7539 5.53572 8.96214 5.70662 9.10865 5.92589C9.25516 6.14515 9.33335 6.40294 9.33335 6.66665C9.33335 7.02027 9.19288 7.35941 8.94283 7.60945C8.69278 7.8595 8.35364 7.99998 8.00002 7.99998Z"
                                fill="#EB5757" />
                        </svg>
                        <span id="textAlamat">-</span>
                    </div>
                </div>
            </div>
            <!-- ...:::End Section:::... -->

            <div class="ph-15px">
                <div class="product-gallery-details">
                    <p style="font-weight: 700;font-size: 16px;">Informasi</p>
                    <div class="menu-items-v2" style="overflow-x: scroll;margin-top:10px;">
                        <a href="{{ route('public.agama.islam.alquran') }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_quran.svg" alt=""></div>
                            <div class="text">Al-Quran</div>
                        </a>
                        <a href="{{ route('public.agama.tempat_ibadah', ['agama' => 'islam']) }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_mmasjid.svg" alt=""></div>
                            <div class="text">Masjid</div>
                        </a>
                        <a href="{{ route('public.agama.pilihan_doa', ['agama' => 'islam']) }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_pilihan_doa.svg" alt="">
                            </div>
                            <div class="text">Pilihan Doa</div>
                        </a>
                        <a href="{{ route('public.agama.materi_keagamaan', ['agama' => 'islam']) }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_materi_keagamaan.svg"
                                    alt=""></div>
                            <div class="text">Khutbah</div>
                        </a>
                        <a href="{{ route('public.agama.tokoh_agama', ['agama' => 'islam']) }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_tokoh_agama.svg" alt="">
                            </div>
                            <div class="text">Ustad</div>
                        </a>
                        <a href="{{ route('public.agama.ormas', ['agama' => 'islam']) }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_ormas.svg" alt="">
                            </div>
                            <div class="text">Ormas</div>
                        </a>
                        <a href="{{ route('public.agama.video_rohani', ['agama' => 'islam']) }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_video_rohani.svg"
                                    alt=""></div>
                            <div class="text">Video Rohani</div>
                        </a>
                    </div>
                </div>
            </div>


            <!-- <div class="ph-15px">
                <div class="product-gallery-details">
                    <p style="font-weight: 700;font-size: 16px;">Layanan Haji & Umrah</p>
                    <div class="menu-items-v2" style="overflow: auto;margin-top:10px;">
                        <a href="{{ route('public.agama.islam.haji', 'estimasi') }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_estimasi_keberangkatan.svg"
                                    alt=""></div>
                            <div class="text">Estimasi Keberangkatan</div>
                        </a>
                        <a href="{{ route('public.agama.islam.haji', 'pelunasan') }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_cek_pelunasan.svg"
                                    alt=""></div>
                            <div class="text">Cek Pelunasan</div>
                        </a>
                        <a href="{{ route('public.agama.islam.haji', 'pembatalan') }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_cek_pembatalan.svg"
                                    alt=""></div>
                            <div class="text">Cek Pembatalan</div>
                        </a>
                    </div>
                </div>
            </div> -->


            <div class="ph-15px">
                <div class="product-gallery-details">
                    <p style="font-weight: 700;font-size: 16px;">Panduan Pendaftaran</p>
                    <div class="menu-items-v2" style="overflow: auto;margin-top:10px;">
                        <a href="{{ route('public.panduan', ['menu' => 'islam', 'title' => 'pendaftaran-haji']) }}"
                            align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_pendaftaran_haji.svg"
                                    alt=""></div>
                            <div class="text">Haji</div>
                        </a>
                        <a href="{{ route('public.panduan', ['menu' => 'islam', 'title' => 'pendaftaran-haji-khusus']) }}"
                            align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_pendaftaran_haji.svg"
                                    alt=""></div>
                            <div class="text">Haji Khusus</div>
                        </a>
                        <a href="{{ route('public.panduan', ['menu' => 'islam', 'title' => 'pendaftaran-umroh']) }}"
                            align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_pendaftaran_umroh.svg"
                                    alt=""></div>
                            <div class="text">Umroh</div>
                        </a>
                        <a href="{{ route('public.panduan', ['menu' => 'islam', 'title' => 'persyaratan-nikah']) }}"
                            align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_persyaratan_nikah.svg"
                                    alt=""></div>
                            <div class="text">Persyaratan Nikah</div>
                        </a>
                        <a href="{{ route('public.panduan', ['menu' => 'islam', 'title' => 'bimbingan-nikah']) }}"
                            align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_bimbingan_nikah.svg"
                                    alt=""></div>
                            <div class="text">Bimbingan Nikah</div>
                        </a>
                        <a href="{{ route('public.panduan', ['menu' => 'islam', 'title' => 'prosedur-legalisasi-buku-nikah']) }}"
                            align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_prosedur_legalisasi_buku_nikah.svg"
                                    alt=""></div>
                            <div class="text">Prosedur Legalisasi Buku Nikah</div>
                        </a>
                        <a href="{{ route('public.panduan', ['menu' => 'islam', 'title' => 'layanan-nikah']) }}"
                            align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_prosedur_layana_nikah.svg"
                                    alt=""></div>
                            <div class="text">Layanan Nikah</div>
                        </a>
                    </div>
                </div>
            </div>

            <div class="ph-15px" style="padding-bottom: 120px">
                <div class="product-gallery-details">
                    <p style="font-weight: 700;font-size: 16px;">Tempat & Lokasi</p>
                    <div class="menu-items-v2" style="overflow: auto;margin-top:10px;">
                        <a href="{{ route('public.agama.islam.haji.asrama_haji') }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_asrama_haji_baru.svg"
                                    alt=""></div>
                            <div class="text">Asrama Haji</div>
                        </a>
                        <a href="{{ route('public.agama.islam.kua') }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_kua_baru.svg" alt="">
                            </div>
                            <div class="text">KUA</div>
                        </a>
                        <a href="{{ route('public.agama.islam.haji.plhut') }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_layanan_haji_baru.svg"
                                    alt=""></div>
                            <div class="text">Layanan Haji & Umroh (PLHUT)</div>
                        </a>
                        <a href="{{ route('public.agama.islam.haji.pihk') }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_pendaftaran_haji.svg"
                                    alt=""></div>
                            <div class="text">Penyelenggara Ibadah Haji Khusus (PIHK)</div>
                        </a>
                        <a href="{{ route('public.agama.islam.haji.ppiu_travel') }}" align="center">
                            <div class="btn"><img width="33" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_pendaftaran_umroh.svg"
                                    alt=""></div>
                            <div class="text">Penyelenggara Ibadah Umroh (PPIU)</div>
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </main>

    <!-- ...:::Start User Event Section:::... -->
    @include('mobile.component.navigation')
    <!-- ...:::End User Event Section:::... -->

    @include('mobile.partials.js')

    <script>
        getLocation();

        /**
         * Funtion allow location permission cordinates device
         */
        function getLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(showPosition);
            } else {
                x.innerHTML = "Geolocation is not supported by this browser.";
            }
        }

        /**
         * Funtion get latitude , longitude location from device and send to function load.
         *
         * @param {object} position
         */
        function showPosition(position) {
            load(position.coords.latitude, position.coords.longitude);
        }

        /**
         * Funtion to show data time to jadwal sholat
         */
        function load(lat, long) {
            $.ajax({
                    url: "{{ url('public/agama/islam/jadwal_sholat/data_bylocation_raw') }}" + "?latitude=" + lat +
                        "&longitude=" + long,
                    type: "get",
                    datatype: "html",
                    beforeSend: function() {
                        $('.loading').show();
                    }
                })
                .done(function(data) {
                    $('.loading').hide();
                    $('.jadwalsholat_notfound').hide();
                    // $("#results").append(data);
                    $("#textAlamat").html(data['kabko'].toLowerCase().replace(/\b[a-z]/g, function(letter) {
                        return letter.toUpperCase();
                    })+" dan Wilayah Sekitarnya");
                    var currentdate = new Date();
                    const yyyy = currentdate.getFullYear();
                    let mm = currentdate.getMonth() + 1; // Months start at 0!
                    let dd = currentdate.getDate();

                    if (dd < 10) dd = '0' + dd;
                    if (mm < 10) mm = '0' + mm;

                    const formattedToday = yyyy + '-' + mm + '-' + dd ;
                    console.log(parseFloat(currentdate.getHours().toString() + currentdate.getMinutes().toString()));

                    var dataFix = data['data'][formattedToday];

                    if (parseInt(currentdate.getHours().toString()) <= parseInt(dataFix['subuh']
                            .split(":")[0]) || parseInt(currentdate.getHours().toString()) == parseInt(dataFix['subuh'].split(":")[0] + 1)) {

                        $("#time").html(dataFix['subuh']);
                        $('#waktuSholat').html("Waktu Subuh");

                    } else if (parseInt(currentdate.getHours().toString()) <= parseInt(dataFix['dzuhur'].split(":")[0]) || parseInt(currentdate.getHours().toString()) == parseInt(dataFix['dzuhur'].split(":")[0] + 1)) {

                        $("#time").html(dataFix['dzuhur']);
                        $('#waktuSholat').html("Waktu Duhur");

                    } else if (parseInt(currentdate.getHours().toString()) <= parseInt(dataFix['ashar'].split(":")[0]) || parseInt(currentdate.getHours().toString()) == parseInt(dataFix['ashar'].split(":")[0] + 1)) {

                        $("#time").html(dataFix['ashar']);
                        $('#waktuSholat').html("Waktu Ashar");

                    } else if (parseInt(currentdate.getHours().toString()) <= parseInt(dataFix['maghrib'].split(":")[0])) {

                        $("#time").html(dataFix['maghrib']);
                        $('#waktuSholat').html("Waktu Maghrib");

                    } else if (parseInt(currentdate.getHours().toString()) <= parseInt(dataFix['isya'].split(":")[0])) {

                        $("#time").html(dataFix['isya']);
                        $('#waktuSholat').html("Waktu Isya");

                    } else {
                        $("#time").html(dataFix['isya']);
                        $('#waktuSholat').html("Waktu Isya");
                    }

                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    $('.loading').hide();
                    $('.jadwalsholat_notfound').show();
                });
        }
    </script>

</body>

</html>
