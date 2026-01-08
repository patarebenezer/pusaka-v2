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
                                            <a href="{{ route('profile.profile') }}" style="color:#FFFFFF;">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#FFFFFF" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                Presensi Pegawai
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

                <p>Presensi hanya dapat dilakukan dengan koneksi kantor .</p><br>

                <div id="maps">
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1"
                        style="height:180px;object-fit: cover;">
                </div>

                <div class="section-gap-top-70 col-12"
                    style="background:#6370E7;padding-top:10px;padding-bottom:10px;border-radius:20px;">
                    <a href="#" class="card" onclick="presensi()" id="presensi_button">
                        <div class="caption">
                            <center>
                                <span id="loading" style="font-size: 20px; display: none">
                                    <i class="fa-solid fa-circle-notch animated faa-spin"
                                        style="color: white; margin-bottom: 10px"></i>
                                    <h6 style="color:white;">Sedang Mengirim ke SIMPEG...</h6>
                                </span>
                                <span id="label_presensi">
                                    <h6 style="color:white;">Presensi</h6>
                                </span>
                            </center>
                        </div>
                    </a>
                </div>
            </div>
        </div>

        @if (session()->has('success'))
            <div class="short-section" style="display:block;">
                <div class="container">
                    <div class="short-wrapper">
                        <center>
                            <img width="100" src="{{ asset('mobile/assets/images/msg_presensi.svg') }}">
                            <h3 style="margin-top:10px;">{{ session()->get('success') }}</h3>
                        </center>

                        <div class="short-btn-group">
                            <button class="btn btn-cancel">Tutup</button>
                            <a href="{{ route('pegawai.riwayat_presensi') }}" class="btn btn-apply">Lihat Riwayat</a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </main>

    @include('mobile.partials.js')

    <script>
        var latitude = '';
        var longitude = '';

        @if (session()->has('error'))
            Swal.fire({
                imageUrl: '{{ asset('mobile/assets/images/msg_presensi.svg') }}',
                imageHeight: 100,
                confirmButtonColor: "#42CAB4",
                confirmButtonText: 'Tutup',
                html: '<?php echo session()->get('error'); ?>'
            })
        @endif

        getLocation();

        function getIpUser(uri) {
            $.ajax({
                    method: 'GET',
                    url: uri,
                })
                .done(function(response) {
                    if (response.length > 40) {
                        $('#loading').css('display', 'none');
                        $('#label_presensi').css('display', '');
                        $('#presensi_button').css("pointer-events", "auto");

                        return Swal.fire({
                            text: 'IP anda tidak sesuai dengan format IP yang seharusnya!',
                            icon: 'error',
                            confirmButtonText: 'Ok'
                        });
                    }

                    let ipWifi = response;

                    if (latitude != '' && longitude != '' && ipWifi != '') {
                        post('{{ route('pegawai.presensi_action') }}', {
                            latitude: latitude,
                            longitude: longitude,
                            ipWifi: ipWifi
                        });
                    } else {
                        $('#loading').css('display', 'none');
                        $('#label_presensi').css('display', '');
                        $('#presensi_button').css("pointer-events", "auto");

                        return Swal.fire({
                            text: 'Gagal melakukan presensi, Silahkan coba beberapa saat lagi.',
                            icon: 'error',
                            confirmButtonText: 'Ok'
                        });
                    }
                })
                .fail(function(response) {
                    $('#loading').css('display', 'none');
                    $('#label_presensi').css('display', '');
                    $('#presensi_button').css("pointer-events", "auto");

                    return Swal.fire({
                        text: 'Terjadi kesalahan saat mengambil IP anda, Silahkan coba beberapa saat lagi.',
                        icon: 'error',
                        confirmButtonText: 'Ok'
                    })
                });
        }

        function getLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(showPosition);
            } else {
                x.innerHTML = "Geolocation is not supported by this browser.";
            }
        }

        function showPosition(position) {
            latitude = position.coords.latitude;
            longitude = position.coords.longitude;
            $("#maps").html(
                '<iframe style="width:100%;" height="170"  frameborder="0"  scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?q=' +
                position.coords.latitude + ',' + position.coords.longitude +
                '&hl=id&z=14&amp;output=embed" allowfullscreen="1" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>'
            );
        }

        document.querySelector('.btn-cancel').addEventListener('click', function() {
            document.querySelector('.short-section').style.display = 'none'
        })

        function presensi() {
            $('#loading').css('display', '');
            $('#label_presensi').css('display', 'none');
            $('#presensi_button').css("pointer-events", "none");

            getIpUser('{{ config('services.get_ip.url') }}');
        }

        /**
         * sends a request to the specified url from a form. this will change the window location.
         * @param {string} path the path to send the post request to
         * @param {object} params the parameters to add to the url
         * @param {string} [method=post] the method to use on the form
         */

        function post(path, parameters) {
            var form = $('<form>@csrf</form>');

            form.attr("method", "post");
            form.attr("action", path);

            $.each(parameters, function(key, value) {
                var field = $('<input></input>');

                field.attr("type", "hidden");
                field.attr("name", key);
                field.attr("value", value);

                form.append(field);
            });

            // The form needs to be a part of the document in
            // order for us to be able to submit it.
            $(document.body).append(form);
            form.submit();
        }
    </script>

</body>

</html>
