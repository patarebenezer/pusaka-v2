<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<body>

    <main class="main-wrapper">
        <div class="container">
            <!-- ...:::Start Navbar Section:::... -->
            <div class="header-section ph-15px navbar-top-white"
                style="background: linear-gradient(180deg, #6370E7 0%, #41D8BF 90%);border-bottom-right-radius: 15px;border-bottom-left-radius: 15px;padding-bottom:20px;">
                <div class="container">
                    <!-- Start Navbar Area -->
                    <div class="header-area">
                        <div class="header-top-area header-top-area--style-1">
                            <ul class="event-list">
                                <li>
                                    <div class="login-wrapper">
                                        <div class="section-content">
                                            <a href="{{ url('profile') }}" style="color:#FFFFFF;">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#FFFFFF" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                Riwayat Presensi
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


            <div class="section-gap-top-90 ph-15px">


                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg"
                    class="shimmer shim-item-type1 section-gap-top-15">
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
        load();

        /**
         * Funtion to send ajax method get to get data , response append to id results
         */
        function load() {
            $.ajax({
                    url: "{{ url('pegawai/riwayat_presensi/data') }}",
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
                    let resp = jqXHR.responseJSON;
                    $('.shimmer').hide();
                    alert(resp.message);
                });
        }
    </script>



</body>

</html>
