<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<style>
    a {
        color: #222222 !important;
    }

    .col-2 {
        display: grid !important;
        grid-template-columns: repeat(2, 47%) !important;
        gap: 20px !important;
        width: auto !important;
    }

    /* The Modal (background) */
    .modal {
        display: none;
        /* Hidden by default */
        position: fixed;
        /* Stay in place */
        z-index: 1;
        /* Sit on top */
        left: 0;
        top: 0;
        width: 100%;
        /* Full width */
        height: 100%;
        /* Full height */
        overflow: auto;
        /* Enable scroll if needed */
        background-color: rgb(0, 0, 0);
        /* Fallback color */
        background-color: rgba(0, 0, 0, 0.4);
        /* Black w/ opacity */
    }

    /* Modal Content/Box */
    .modal-content {
        background-color: #fefefe;
        margin: 50% auto;
        /* 15% from the top and centered */
        padding: 20px;
        border: 1px solid #888;
        width: 95%;
        /* Could be more or less, depending on screen size */
    }

    @media (min-width: 576px) {

        /* Modal Content/Box */
        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            /* 15% from the top and centered */
            padding: 20px;
            border: 1px solid #888;
            width: 90%;
            /* Could be more or less, depending on screen size */
        }

    }

    @media (min-width: 768px) {

        /* Modal Content/Box */
        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            /* 15% from the top and centered */
            padding: 20px;
            border: 1px solid #888;
            width: 50%;
            /* Could be more or less, depending on screen size */
        }

    }


    @media (min-width: 1400px) {

        /* Modal Content/Box */
        .modal-content {
            background-color: #fefefe;
            margin: 15% auto;
            /* 15% from the top and centered */
            padding: 20px;
            border: 1px solid #888;
            width: 50%;
            /* Could be more or less, depending on screen size */
        }

    }


    /* The Close Button */
    .close {
        color: #aaa;
        float: right;
        font-size: 28px;
        font-weight: bold;
        margin-right: 2px;
        margin-top: 5px;
    }

    .close:hover,
    .close:focus {
        color: black;
        text-decoration: none;
        cursor: pointer;
    }
</style>

<body style="background:#FBF9F9;">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('mobile') }}/assets/css/grid.css">

    <main class="main-wrapper">

        <div class="container">

            <!-- The Modal -->
            <div id="myModal" class="modal">

                <!-- Modal content -->
                <div class="modal-content">
                    <span class="close">&times;</span>
                    <h4>Cari {{ ucwords($jenis) }}</h4>
                    <!-- ...:::Start Search & Filter Section:::... -->
                    <div class="search-n-filter-section section-gap-top-25">
                        <div class="container">
                            <form method="GET">
                                <!-- Start Search & Filter Area -->
                                <div class="search-n-filter-area home-one">

                                    <div class="search-box">
                                        <div class="searchable">
                                            <input type="text" name="search" placeholder="Search..."
                                                style="font-size:20px;" value="{{ $request->search }}">
                                        </div>

                                        <button id="filter-trigger" aria-label="Filter Icon"
                                            class="filter_btn btn--radius btn--bg-maya-green-costume btn--color-white btn--box-shadow btn--size-40-40 btn--center btn--font-size-22"><i
                                                class="icon icon-carce-search"></i></button>
                                    </div>
                                </div>
                                <!-- End Search & Filter Area -->
                            </form>


                        </div>
                    </div>
                    <!-- ...:::End Search & Filter Section:::... -->
                </div>

            </div>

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
                                            <a
                                                href="@if ($jenis != 'pelatihan' && $request->pendis != null) @if ($jenis == 'bantuan') {{ route('public.agama.menu_pilih_pendis_bantuan', ['bantuan']) }} @else {{ route('public.agama.menu_pilih_pendis_bantuan', ['beasiswa']) }} @endif
@elseif($jenis != 'pelatihan')
@if ($jenis == 'bantuan') {{ route('public.agama.menu_type_bantuan', [$jenis]) . '?agama=' . $request->agama }} @else {{ route('public.agama.menu_bantuan', ['beasiswa']) }} @endif
@else
{{ route('public.keagamaan') }} @endif">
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
                    <ul class="default-form-list section-gap-top-15">
                        <li class="single-form-item">
                            <input type="text" id="cari" placeholder="Cari {{ $title }}"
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
                    </ul>
                    <!-- End Navbar Area -->
                </div>
            </div>
            <!-- ...:::End Navbar Section:::... -->

            <div class="section-gap-top-150 ph-15px">
                <div>
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type2"
                        style="height: 100px;">
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type2"
                        style="height: 100px;">
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type2"
                        style="height: 100px;">
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type2"
                        style="height: 100px;">
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type2"
                        style="height: 100px;">
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type2"
                        style="height: 100px;">
                </div>

                <div id="results">
                </div>

                <div align="center" style="vertical-align: middle;height:100%;display:none;" id="notfound_data">
                    <img width="230" height="230" src="{{ asset('mobile') }}/assets/images/img_data_notfound2.svg"
                        alt="">
                </div>

                <div align="center" style="display:none;margin-bottom:40px;" id="loading_more">
                    <img src="https://tenor.com/view/loading-gif-12709366.gif" style="width:60px;height:60px;" />
                </div>

                <button class="load-more-btn" id="load_more" onclick="load_more()" style="margin-bottom:40px;">load
                    more</button>

            </div>

        </div>


    </main>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.5/js/bootstrap.min.js"></script>

    @include('mobile.partials.js')

    <script>
        var page = 1;
        var search = "";
        let timeoutID = null;

        @if ($request->search != null)
            search = "{{ $request->search }}";
        @endif

        load(page, search);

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
        function load(page, search) {
            $.ajax({
                    url: "{{ url('public/program') }}/{{ $jenis }}/data" + "?page=" + page + "&search=" +
                        search
                    @if ($request->agama != null)
                        +"&agama={{ $request->agama }}"
                    @endif
                    @if ($request->type != null)
                        +"&type={{ $request->type }}"
                    @endif
                    @if ($request->pendis != null)
                        +"&pendis={{ $request->pendis }}"
                    @endif ,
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

                    if (data.length == 0 && page == 1) {
                        $('#notfound_data').show();
                    } else if (data.length == 0) {
                        $('#notfound_data').hide();
                        $('#load_more').hide();
                    } else {
                        $('#load_more').show();
                        $('#notfound_data').hide();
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

        // Get the modal
        var modal = document.getElementById("myModal");

        // Get the button that opens the modal
        var btn = document.getElementById("myBtn");

        // Get the <span> element that closes the modal
        var span = document.getElementsByClassName("close")[0];

        // When the user clicks on the button, open the modal
        btn.onclick = function() {
            modal.style.display = "block";
        }

        // When the user clicks on <span> (x), close the modal
        span.onclick = function() {
            modal.style.display = "none";
        }

        // When the user clicks anywhere outside of the modal, close it
        window.onclick = function(event) {
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>

</body>

</html>
