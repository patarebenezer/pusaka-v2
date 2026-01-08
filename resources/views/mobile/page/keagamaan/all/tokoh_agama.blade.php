<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')


<body>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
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
                                            <a href="{{ route('public.agama.' . $agama) }}">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#222222" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                @if ($agama == 'khonghucu')
                                                    Dewan Rohaniawan
                                                @elseif($agama == 'islam')
                                                    Ustad
                                                @else
                                                    Tokoh Agama - {{ ucwords($agama) }}
                                                @endif
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                            <ul class="default-form-list section-gap-top-15">
                                <li class="single-form-item">
                                    <input type="text" id="cari"
                                        placeholder="Cari Nama @if ($agama == 'khonghucu') Dewan Rohaniawan @else Tokoh Agama @endif - {{ ucwords($agama) }}"
                                        oninput="changeSearch()">
                                    <span class="icon">
                                        <svg width="25" height="24" viewBox="0 0 25 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M10 18C11.775 17.9996 13.4988 17.4054 14.897 16.312L19.293 20.708L20.707 19.294L16.311 14.898C17.405 13.4997 17.9996 11.7754 18 10C18 5.589 14.411 2 10 2C5.589 2 2 5.589 2 10C2 14.411 5.589 18 10 18ZM10 4C13.309 4 16 6.691 16 10C16 13.309 13.309 16 10 16C6.691 16 4 13.309 4 10C4 6.691 6.691 4 10 4Z"
                                                fill="#42CAB4" />
                                        </svg>
                                    </span>
                                </li>
                                <li class="single-form-item">
                                    <select class="between-input-item-select" style="width: 100%;"
                                        id="provinsi-dropdown" onchange="filterProvinsi()">
                                        <option value="">Semua Provinsi</option>
                                        @foreach ($prov as $k)
                                            <option
                                                value="@if ($agama != 'islam') {{ $k->id }}@else{{ $k->nama_provinsi }} @endif">
                                                {{ $k->nama_provinsi }}</option>
                                        @endforeach
                                    </select>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ...:::End Navbar Section:::... -->


            <div class="section-gap-top-200 ph-15px">

                @if ($agama == 'islam')
                    <div style="margin-bottom:20px;" class="alert-success">Dalam Proses Pengkinian Data</div>
                @endif

                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">


                <div id="results">
                </div>

                <div align="center" style="vertical-align: middle;height:100%;display:none;" id="notfound_data">
                    <img width="230" height="230" src="{{ asset('mobile') }}/assets/images/img_data_notfound2.svg"
                        alt="">
                </div>

                @if ($agama != 'islam')
                    <button class="load-more-btn" id="load_more" onclick="load_more()" style="margin-bottom:40px;">load
                        more</button>
                @endif

                <div align="center" style="display:none;margin-bottom:40px;" id="loading_more">
                    <img src="https://tenor.com/view/loading-gif-12709366.gif" style="width:60px;height:60px;" />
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

    <script>
        var page = 1;
        var search = "";
        var prov_id = "";

        load(page, search);

        /**
         * Funtion to search data resend load function with data search.
         */
        function changeSearch() {
            $("#results").html("");
            var s = document.getElementById("cari").value;
            @if ($agama == 'islam')
                prov_id = "";
                $("#provinsi-dropdown").val("").change();
            @endif
            search = s;
            page = 1;
            load(page, search);
        }

        /**
         * Funtion to filter data provinsi resend load function with data search.
         */
        function filterProvinsi() {


            $("#results").html("");
            prov = document.getElementById("provinsi-dropdown").value;
            page = 1;
            if (prov != "") {
                prov_id = "&provinsi_id=" + prov;

                @if ($agama == 'islam')
                    search = "";
                    document.getElementById("cari").value = "";
                @endif

            } else {
                prov_id = "";
            }

            load(page, search);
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
                    url: "{{ url('public/agama') }}/{{ $agama }}/tokoh_agama/data" + "?page=" + page +
                        "&search=" + search + prov_id,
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
    </script>

</body>

</html>
