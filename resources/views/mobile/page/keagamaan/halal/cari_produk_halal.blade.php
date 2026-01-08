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
                                            <a href="{{ route('public.halal') }}">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#222222" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                Cari Produk Halal
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                            <ul class="default-form-list section-gap-top-15">
                                <li class="single-form-item">
                                    <input type="text" id="cari" placeholder="Cari Nama Produk">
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
                    </div>

                    <!-- End Navbar Area -->
                </div>
            </div>
            <!-- ...:::End Navbar Section:::... -->

            {{-- @include('mobile.component.loader') --}}


            <div class="section-gap-top-130 ph-15px">

                <div class="alert-danger section-gap-top-15" style="vertical-align: middle;height:100%;display:none;"
                    id="notfound_data">
                    <svg width="16" height="15" viewBox="0 0 16 15" fill="none"
                        xmlns="http://www.w3.org/2000/svg">
                        <path
                            d="M8 13.5C9.5913 13.5 11.1174 12.8679 12.2426 11.7426C13.3679 10.6174 14 9.0913 14 7.5C14 5.9087 13.3679 4.38258 12.2426 3.25736C11.1174 2.13214 9.5913 1.5 8 1.5C6.4087 1.5 4.88258 2.13214 3.75736 3.25736C2.63214 4.38258 2 5.9087 2 7.5C2 9.0913 2.63214 10.6174 3.75736 11.7426C4.88258 12.8679 6.4087 13.5 8 13.5ZM8 15C3.85775 15 0.5 11.6423 0.5 7.5C0.5 3.35775 3.85775 0 8 0C12.1423 0 15.5 3.35775 15.5 7.5C15.5 11.6423 12.1423 15 8 15ZM7.25 10.5H8.75V12H7.25V10.5ZM7.25 3H8.75V9H7.25V3Z"
                            fill="#EB5757" />
                    </svg>&nbsp;&nbsp;
                    Tidak ada Produk yang ditemukan
                </div>


                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">

                <div id="results"></div>

                <button class="load-more-btn" id="load_more" onclick="load_more()" style="margin-bottom:40px;">load
                    more</button>

                <div align="center" style="display:none;margin-bottom:40px;" id="loading_more">
                    <img src="https://tenor.com/view/loading-gif-12709366.gif" style="width:60px;height:60px;" />
                </div>


            </div>

        </div>

    </main>

    @include('mobile.partials.js')


    <script>
        var page = 1;
        var search = "";

        load(page, search);


        /**
         * Funtion to search data resend load function with data search.
         */
        $(document).on('change', '#cari', function() {
            $("#results").html("");
            let value = $(this).val();
            load(page, value);
        })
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
                    url: "{{ url('public/halal/data') }}" + "?page=" + page + "&nama=" + search,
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


        function pindah(url) {
            $("#preloader").show();
            $("#status").show();
            window.location.href = url
        }
    </script>
</body>

</html>
