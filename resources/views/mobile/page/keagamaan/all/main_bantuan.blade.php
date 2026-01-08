<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<style>
    a {
        color: #222222 !important;
    }

    /* grid */
    * {
        box-sizing: border-box;
    }

    .row {
        display: flex;
        flex-wrap: wrap;
        margin-top: 3%;
    }

    /* 1/12 */
    .col-1 {
        width: 8.33%;
    }

    /* 2/12 */
    .col-2 {
        display: grid !important;
        width: 16.66%;
    }

    /* 3/12 */
    .col-3 {
        width: 25%;
    }

    /* 4/12 */
    .col-4 {
        width: 33.33%
    }

    /* 5/12 */
    .col-5 {
        width: 41.66%;
    }

    /* 6/12 */
    .col-6 {
        width: 50%;
    }

    /* 7/12 */
    .col-7 {
        width: 58.33%;
    }

    /* 8/12 */
    .col-8 {
        width: 66.66%;
    }

    /* 9/12 */
    .col-9 {
        width: 75%;
    }

    /* 10/12 */
    .col-10 {
        width: 83.33%;
    }

    /* 11/12 */
    .col-11 {
        width: 91.66%;
    }

    /* 12/12 */
    .col-12 {
        width: 100%;
    }

    /* viewport <= 630px */
    @media screen and (max-width: 630px) {
        .row div {
            padding: 1.5%;
        }
    }

    .text-truncate-container {
        width: 100%;
    }

    .text-truncate-container h4 {
        -webkit-line-clamp: 2;
        display: -webkit-box;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
</style>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css" rel="stylesheet" />

<body>

    <main class="main-wrapper">

        <div class="container">
            {{-- @include('mobile.component.loader') --}}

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
                                                {{ $title }}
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

            @if ($title == 'Beasiswa')
                <div class="section-gap-top-80 ph-15px">
                    <div class="row" style="padding-left: 15px; padding-right: 15px; margin-bottom: -1vh; ">
                        <div class="col-6">
                            <select class="between-input-item-select" style="width: 100%" id="filterBeasiswa">
                                <option value="" selected>Filter Beasiswa</option>
                                <option value="islam">Beasiswa Agama Islam</option>
                                <option value="kristen">Beasiswa Agama Kristen</option>
                                <option value="katolik">Beasiswa Agama Katolik</option>
                                <option value="hindu">Beasiswa Agama Hindu</option>
                                <option value="budha">Beasiswa Agama Budha</option>
                                <option value="khonghucu">Beasiswa Agama Khonghucu</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <ul class="default-form-list">
                                <li class="single-form-item">
                                    <input type="text" id="cari"
                                        style="border: 1px solid #AAAAAA; border-radius: 4px; padding: 13px 10px 13px 55px;"
                                        placeholder="Cari {{ $title }}" oninput="changeSearch()">
                                    <span class="icon" style="border: 0px">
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
                    </div>

                    <div style="padding-left: 15px; padding-right: 15px;" id="results">

                    </div>

                    <div style="margin-top: 10px">
                        <div align="center"
                            style="align: center; vertical-align: middle;height:100%;display:none;margin-top: 100px"
                            id="notfound_data">
                            <img width="230" height="230"
                                src="{{ asset('mobile') }}/assets/images/img_data_notfound2.svg" alt="">
                        </div>

                        <div align="center" style="display: none; margin-bottom:40px; margin-top:50px;"
                            id="loading_more">
                            <i class="fa-solid fa-circle-notch animated faa-spin" style="font-size: 20px"></i>
                        </div>

                        <button class="load-more-btn" id="load_more" onclick="load_more()"
                            style="margin-bottom:40px;">Load
                            more</button>

                    </div>
                </div>
            @elseif ($title == 'Bantuan')
                <div class="section-gap-top-50 ph-15px">
                    <div class="product-gallery-details"
                        style="-webkit-box-shadow: 0px 3px 20px rgba(51, 97, 248, 0.05);
                        box-shadow: 0px 3px 20px rgba(51, 97, 248, 0.05);">
                        <div class="catagories-nav-3">
                            <a href="{{ route('public.agama.menu_type_bantuan', ['bantuan']) }}?agama=islam"
                                align="center">
                                <img class="ic-feature"
                                    src="{{ asset('mobile') }}/assets/images/icons/lp_bantuan_islam.svg" alt="">
                                <div class="text">Bantuan Islam</div>
                            </a>
                            <a href="{{ route('public.agama.menu_type_bantuan', ['bantuan']) }}?agama=kristen"
                                align="center">
                                <img class="ic-feature"
                                    src="{{ asset('mobile') }}/assets/images/icons/lp_bantuan_kristen.svg"
                                    alt="">
                                <div class="text">Bantuan Kristen</div>
                            </a>
                            <a href="{{ route('public.agama.menu_type_bantuan', ['bantuan']) }}?agama=katolik"
                                align="center">
                                <img class="ic-feature"
                                    src="{{ asset('mobile') }}/assets/images/icons/lp_bantuan_katolik.svg"
                                    alt="">
                                <div class="text">Bantuan Katolik</div>
                            </a>
                            <a href="{{ route('public.agama.menu_type_bantuan', ['bantuan']) }}?agama=hindu"
                                align="center">
                                <img class="ic-feature"
                                    src="{{ asset('mobile') }}/assets/images/icons/lp_bantuan_hindu.svg"
                                    alt="">
                                <div class="text">Bantuan Hindu</div>
                            </a>
                            <a href="{{ route('public.agama.menu_type_bantuan', ['bantuan']) }}?agama=buddha"
                                align="center">
                                <img class="ic-feature"
                                    src="{{ asset('mobile') }}/assets/images/icons/lp_bantuan_budha.svg"
                                    alt="">
                                <div class="text">Bantuan Buddha</div>
                            </a>
                            <a href="{{ route('public.agama.menu_type_bantuan', ['bantuan']) }}?agama=khonghucu"
                                align="center">
                                <img class="ic-feature"
                                    src="{{ asset('mobile') }}/assets/images/icons/lp_bantuan_khonghucu.svg"
                                    alt="">
                                <div class="text">Bantuan Khonghucu</div>
                            </a>
                        </div>
                    </div>
                </div>
            @endif

        </div>

    </main>

    @include('mobile.partials.js')

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>

    <script>
        var page = 1;
        var search = "";
        let timeoutID = null;

        @if ($request->search != null)
            search = "{{ $request->search }}";
        @endif

        load(page, search);


        // In your Javascript (external .js resource or <script> tag)
        $(document).ready(function() {
            $('.between-input-item-select').select2();

            $('#filterBeasiswa').on('change', function() {
                $("#results").html("");
                $('#notfound_data').hide();

                const value = $(this).val();

                load(page, search, value);
            })
        });

        /**
         * Funtion to search data resend load function with data search.
         */
        function changeSearch() {
            clearTimeout(timeoutID);
            $("#results").html("");
            var s = document.getElementById("cari").value;
            search = s;
            page = 1;
            timeoutID = setTimeout(() => load(page, search), 500);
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
        function load(page, search, agama = '') {
            $.ajax({
                    url: "{{ url('public/program') }}/{{ $jenis }}/data_beasiswa" + "?page=" + page +
                        "&search=" +
                        search +
                        "&agama=" +
                        agama,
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

                    if (data.data.totalBantuan == 0 && page == 1) {
                        $('#notfound_data').show();
                    } else if (data.data.totalBantuan == 0) {
                        $('#notfound_data').hide();
                        $('#load_more').hide();
                    } else {
                        if (data.data.totalBantuan > 15) {
                            $('#load_more').show();
                        } else {
                            $('#load_more').hide();
                        }
                        $('#notfound_data').hide();
                        $("#results").append(data.data.html);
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
