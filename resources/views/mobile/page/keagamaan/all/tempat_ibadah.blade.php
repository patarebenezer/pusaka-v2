<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')


<body>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <!-- icon -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet" />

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
                                            <a href="{{ route('public.agama.' . $agama) }}">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#222222" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                Tempat Ibadah - {{ $tempatIbadah }}
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="section-gap-top-15 tabs-underliner"
                        @if ($agama != 'islam') style="display:none;" @endif>
                        <button onclick="selectTabs('terdekat','ContentTerdekat')" class="btn_tabs item_active"
                            id="terdekat">Terdekat</button>
                        <button onclick="selectTabs('cari','ContentCari')" class="btn_tabs item"
                            id="cari">Cari</button>
                    </div>

                    <div id="filter"
                        @if ($agama != 'islam') style="padding-top:20px;" @else  style="display:none;padding-top:20px;" @endif>
                        <ul class="default-form-list">
                            <li class="single-form-item">
                                <div class="between-input-select">
                                    <select class="between-input-item-select" style="width: 49%;"
                                        id="provinsi-dropdown">
                                        <option value="">Pilih Provinsi</option>
                                        @foreach ($prov as $k)
                                            <option value="{{ $k->id }}">{{ $k->nama_provinsi }}</option>
                                        @endforeach
                                    </select>
                                    <select class="between-input-item-select" style="width: 49%;"
                                        id="kabupaten-dropdown">
                                        <option value="AL">Kota (pilih provinsi dahulu)</option>
                                    </select>
                                </div>
                            </li>
                            @if($agama=="katolik")
                            <li class="single-form-item">
                                <div class="between-input-select">
                                    <select class="between-input-item-select" style="width: 49%;"
                                        id="keuskupan-dropdown">
                                        <option value="">Pilih Keuskupan</option>
                                        @foreach ($keuskupan as $k)
                                            @if($k->keuskupan!="")
                                            <option value="{{ $k->keuskupan }}">{{ $k->keuskupan }}</option>
                                            @endif
                                        @endforeach
                                    </select>
                                    <select class="between-input-item-select" style="width: 49%;"
                                        id="paroki-dropdown">
                                        <option value="">Paroki (pilih keuskupan dahulu)</option>
                                    </select>
                                </div>
                            </li>
                            @endif
                            <li class="single-form-item">
                                <input type="text" id="cari" placeholder="Cari {{ $tempatIbadah }}"
                                    oninput="changeSearch(this.value)">
                                <span class="icon">
                                    <svg width="25" height="24" viewBox="0 0 25 24" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M10 18C11.775 17.9996 13.4988 17.4054 14.897 16.312L19.293 20.708L20.707 19.294L16.311 14.898C17.405 13.4997 17.9996 11.7754 18 10C18 5.589 14.411 2 10 2C5.589 2 2 5.589 2 10C2 14.411 5.589 18 10 18ZM10 4C13.309 4 16 6.691 16 10C16 13.309 13.309 16 10 16C6.691 16 4 13.309 4 10C4 6.691 6.691 4 10 4Z"
                                            fill="#42CAB4" />
                                    </svg>
                                </span>
                            </li>
                        </ul>
                    </div>
                    <!-- End Navbar Area -->
                </div>
            </div>
            <!-- ...:::End Navbar Section:::... -->


            <div
                class="bg-soft-white @if ($agama != 'islam') section-gap-top-50  @else section-gap-top-100 @endif  ph-15px">

                <div id="ContentTerdekat" class="content_tabs "
                    @if ($agama != 'islam') style="display:none;"  @else style="padding-top:20px;" @endif>

                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg"
                        class="shimmer_terdekat shim-item-type1">
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg"
                        class="shimmer_terdekat shim-item-type1">
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg"
                        class="shimmer_terdekat shim-item-type1">
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg"
                        class="shimmer_terdekat shim-item-type1">
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg"
                        class="shimmer_terdekat shim-item-type1">
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg"
                        class="shimmer_terdekat shim-item-type1">


                    <div id="results_terdekat">
                    </div>

                    <div align="center" style="vertical-align: middle;height:100%;display:none;"
                        id="notfound_data_terdekat">
                        <img width="230" height="230"
                            src="{{ asset('mobile') }}/assets/images/img_data_notfound2.svg" alt="">
                    </div>

                    <button class="load-more-btn" id="load_more_terdekat" onclick="load_more_terdekat()"
                        style="margin-bottom:40px;">load more</button>

                    <div align="center" style="display:none;margin-bottom:40px;" id="loading_more_terdekat">
                        <img src="https://tenor.com/view/loading-gif-12709366.gif" style="width:60px;height:60px;" />
                    </div>

                </div>

                <div id="ContentCari" class="content_tabs section-gap-top-10"
                    @if ($agama == 'islam') style="display:none;padding-top:160px;padding-bottom:50px;" @elseif($agama == 'katolik') style="display:block;padding-top:200px;padding-bottom:50px;"  @else style="display:block;padding-top:160px;padding-bottom:50px;" @endif>
                    
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg"
                        class="shimmer shim-item-type1">
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg"
                        class="shimmer shim-item-type1">


                    <div id="results">
                    </div>

                    <div align="center" style="vertical-align: middle;height:100%;display:none;" id="notfound_data">
                        <img width="230" height="230"
                            src="{{ asset('mobile') }}/assets/images/img_data_notfound2.svg" alt="">
                    </div>

                    <button class="load-more-btn" id="load_more" onclick="load_more()"
                        style="margin-bottom:40px;">load more</button>

                    <div align="center" style="display:none;margin-bottom:40px;" id="loading_more">
                        <img src="https://tenor.com/view/loading-gif-12709366.gif" style="width:60px;height:60px;" />
                    </div>

                </div>

            </div>

        </div>

    </main>

    @include('mobile.partials.js')

    <script>
        function selectTabs(item, content) {
            var a;
            var btn = document.getElementsByClassName("btn_tabs");
            for (a = 0; a < btn.length; a++) {
                btn[a].classList.remove('item_active');
                btn[a].classList.add('item');
            }

            var element = document.getElementById(item);
            element.classList.remove("item");
            element.classList.add("item_active");

            var i;
            var x = document.getElementsByClassName("content_tabs");
            for (i = 0; i < x.length; i++) {
                x[i].style.display = "none";
            }
            console.log(content);
            document.getElementById(content).style.display = "block";
            if (content != "ContentTerdekat") {
                document.getElementById("filter").style.display = "block";
            } else {
                document.getElementById("filter").style.display = "none";
            }
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        // In your Javascript (external .js resource or <script> tag)
        $(document).ready(function() {
            $('.between-input-item-select').select2();
        });
    </script>

    <script>
        var page = 1;
        var search = "";
        var prov_id = "";
        var kab_id = "";
        var latitude = "";
        var longitude = "";
        var keuskupan = "";
        var paroki = "";


        @if ($agama == 'islam')
            getLocation();
        @endif


        @if($agama=="katolik")

        $(document).ready(function() {

            $('#keuskupan-dropdown').on('change', function() {
                $("#results").html("");

                data = this.value;

                if (data != "") {
                    keuskupan = "&keuskupan=" + data;
                } else {
                    keuskupan = "";
                }

                $("#paroki-dropdown").html('');
                $.ajax({
                    url: "{{ url('public/get_paroki_by_keuskupan') }}/" + data,
                    type: "GET",
                    dataType: 'json',
                    success: function(result) {
                        $('#paroki-dropdown').html('<option value="">Pilih Paroki</option>');
                        result.map(function(value) {
                            $("#paroki-dropdown").append('<option value="' + value
                                .paroki + '">' + value.paroki + '</option>');
                        });
                    }
                });

                page = 1;
                load(page, search);
            });


            $('#paroki-dropdown').on('change', function() {
                $("#results").html("");

                data = this.value;

                if (data != "") {
                    paroki = "&paroki=" + data;
                } else {
                    keuskupan = "";
                }

                page = 1;
                load(page, search);
            });

        });

        @endif

        load(page, search);

        $(document).ready(function() {

            $('#provinsi-dropdown').on('change', function() {
                $("#results").html("");

                prov = this.value;
                page = 1;
                if (prov != "") {
                    prov_id = "&provinsi_id=" + prov;
                } else {
                    prov_id = "";
                }
                kab_id = "";
                load(page, search);

                $("#kabupaten-dropdown").html('');
                $.ajax({
                    url: "{{ url('public/getKabupaten') }}/" + prov,
                    type: "GET",
                    dataType: 'json',
                    success: function(result) {
                        $('#kabupaten-dropdown').html('<option value="">Pilih Kota</option>');
                        result.map(function(value) {
                            $("#kabupaten-dropdown").append('<option value="' + value
                                .id + '">' + value.nama_kabupaten + '</option>');
                        });
                    }
                });
            });

            $('#kabupaten-dropdown').on('change', function() {
                $("#results").html("");

                kab = this.value;

                if (kab != "") {
                    kab_id = "&kabupaten_id=" + kab;
                } else {
                    kab_id = "";
                }

                page = 1;
                load(page, search);
            });


        });


        /**
         * Funtion to search data resend load function with data search.
         *
         * @param {string} val
         */
        function changeSearch(val) {
            $("#results").html("");
            page = 1;
            search = val;
            load(page, val);
        }

        /**
         * Funtion to load more data
         */
        function load_more() {
            page++;
            load(page, search);
        }

        /**
         * Funtion to send ajax method get to get data , response append to id results
         *
         * @param {number} page
         * @param {string} search
         */
        function load(page, search) {
            $.ajax({
                    url: @if($agama != 'islam')
                        "{{ url('public/agama') }}/{{ $agama }}/tempat_ibadah/data"
                    @else
                        "{{ url('public/agama') }}/islam/tempat_ibadah/data_masjid"
                    @endif + "?page=" + page + "&rows=10" + "&search=" + search + prov_id +
                    kab_id + keuskupan + paroki,
                    type: "get",
                    datatype: "html",
                    beforeSend: function() {
                        if (page == 1) {
                            $('.shimmer').show();
                        }
                        $('#loading_more').show();
                        $('#load_more').hide();
                    }
                })
                .done(function(data) {
                    if (page == 1 && search != "") {
                        $("#results").html("");
                    }

                    $('#loading_more').hide();
                    $('.shimmer').hide();
                    if ((data.length == 0) && (page == 1)) {
                        document.getElementById("notfound_data").style.display = "block";
                        return;
                    } else if (data.length == 0) {
                        document.getElementById("notfound_data").style.display = "none";
                        $('#load_more').hide();
                    } else {
                        $('#load_more').show();
                        document.getElementById("notfound_data").style.display = "none";
                        $("#results").append(data);
                    }
                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    if (page == 1) {
                        document.getElementById("notfound_data").style.display = "block";
                    }
                    alert('No response from server');
                });
        }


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
         * Funtion get latitude , longitude location from device and send to function load_terdekat.
         */
        function showPosition(position) {
            latitude = position.coords.latitude;
            longitude = position.coords.longitude;
            load_terdekat(page, latitude, longitude);
        }

        /**
         * Funtion to load more data
         */
        function load_more_terdekat() {
            page++;
            load_terdekat(page, latitude, longitude);
        }

        /**
         * Funtion to send ajax method get to get data , response append to id results_terdekat
         *
         * @param {number} page
         * @param {string} latitude
         * @param {longitude} latitude
         */
        function load_terdekat(page, latitude, longitude) {
            var latlong = "&latitude=" + latitude + "&longitude=" + longitude;
            $.ajax({
                    url: "{{ url('public/agama') }}/{{ $agama }}/tempat_ibadah/data_masjid" + "?page=" + page +
                        "&rows=10" + latlong,
                    type: "get",
                    datatype: "html",
                    beforeSend: function() {
                        if (page == 1) {
                            $('.shimmer_terdekat').show();
                        }
                        $('#loading_more_terdekat').show();
                        $('#load_more_terdekat').hide();
                    }
                })
                .done(function(data) {
                    $('#loading_more_terdekat').hide();
                    $('.shimmer_terdekat').hide();
                    if ((data.length == 0) && (page == 1)) {
                        document.getElementById("notfound_data_terdekat").style.display = "block";
                        return;
                    } else if (data.length == 0) {
                        document.getElementById("notfound_data_terdekat").style.display = "none";
                        $('#load_more_terdekat').hide();
                    } else {
                        $('#load_more_terdekat').show();
                        document.getElementById("notfound_data_terdekat").style.display = "none";
                        $("#results_terdekat").append(data);
                    }
                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    if (page == 1) {
                        document.getElementById("notfound_data_terdekat").style.display = "block";
                    }
                    alert('No response from server');
                });
        }
    </script>

</body>

</html>
