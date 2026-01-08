<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')


<body>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>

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
                                            <a
                                                href="@if ($agama != null) {{ route('public.agama.' . $agama) }} @else {{ route('public.keagamaan') }} @endif">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#222222" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                Berita
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                            @if ($agama == 'kristen' || $agama == 'katolik' || $agama == 'buddha' || $agama == 'khonghucu')
                                <ul class="default-form-list section-gap-top-15">
                                    <li class="single-form-item">
                                        <input type="text" id="cari" placeholder="Cari Berita"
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
                            @endif
                        </div>
                    </div>

                    <!-- End Navbar Area -->
                </div>
            </div>
            <!-- ...:::End Navbar Section:::... -->


            <div class="section-gap-top-70 ph-15px" style="padding-bottom: 10px">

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

                <button class="load-more-btn" id="load_more" onclick="load_more()" style="margin-bottom:40px;">load
                    more</button>

                <div align="center" style="display:none;margin-bottom:40px;margin-top:20px" id="loading_more">
                    <i class="fa-solid fa-circle-notch animated faa-spin" style="font-size: 20px"></i>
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
        function changeSearch() {
            $("#results").html("");
            var s = document.getElementById("cari").value;
            search = s;
            page = 1;
            load(page, search);
        }

        /**
         * Funtion to load more data 
         */
        function load_more() {
            page++;
            load(page);
        }

        /**
         * Funtion to send ajax method get to get data , response append to id results
         * 
         * @param {number} page
         * @param {string} search
         */
        function load(page) {
            $.ajax({
                    url: "{{ url('public/berita/data') }}" + "/" + page,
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
    </script>

</body>

</html>
