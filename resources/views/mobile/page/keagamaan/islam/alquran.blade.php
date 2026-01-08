<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<style>
    .row {
        margin-left: 0;
        margin-right: 0;
    }

    .col-2 {
        display: grid;
    }
</style>

<body>
    {{-- @include('mobile.component.loader') --}}

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link rel="stylesheet" href="{{ asset('mobile') }}/assets/css/grid.css">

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
                                            <a href="{{ route('public.agama.islam') }}">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#222222" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                Al-Qur`an
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                            <!-- <ul class="default-form-list section-gap-top-15">
                                <li class="single-form-item">
                                    <input type="text" id="cari" placeholder="Cari Surah">
                                    <span class="icon">
                                        <svg width="25" height="24" viewBox="0 0 25 24" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M10 18C11.775 17.9996 13.4988 17.4054 14.897 16.312L19.293 20.708L20.707 19.294L16.311 14.898C17.405 13.4997 17.9996 11.7754 18 10C18 5.589 14.411 2 10 2C5.589 2 2 5.589 2 10C2 14.411 5.589 18 10 18ZM10 4C13.309 4 16 6.691 16 10C16 13.309 13.309 16 10 16C6.691 16 4 13.309 4 10C4 6.691 6.691 4 10 4Z"
                                                fill="#42CAB4" />
                                        </svg>
                                    </span>
                                </li>
                            </ul> -->
                        </div>
                    </div>

                    <!-- End Navbar Area -->
                </div>
            </div>
            <!-- ...:::End Navbar Section:::... -->


            <div class="section-gap-top-90 ph-15px">

                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">


                <div id="results">
                </div>


            </div>

        </div>

    </main>

    @include('mobile.partials.js')

    <script>
        var startlimit = 0;
        var jumlahrow = 144;

        load(startlimit, jumlahrow);


        /**
         * Funtion to send ajax method get to get data , response append to id results
         *
         * @param {number} startlimit
         * @param {number} jumlahrow
         */
        function load(startlimit, jumlahrow) {
            $.ajax({
                    url: "{{ url('public/agama/islam/get_alquran') }}" + "/" + startlimit + "/" + jumlahrow,
                    type: "get",
                    datatype: "html",
                    beforeSend: function() {
                        $('.shimmer').show();
                    }
                })
                .done(function(data) {
                    if (data.length == 0) {
                        $('.shimmer').html("No more records!");
                        return;
                    }
                    $('.shimmer').hide();
                    $("#results").append(data);
                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    alert('No response from server');
                });
        }
    </script>

</body>

</html>
