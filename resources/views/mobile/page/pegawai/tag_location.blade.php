<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<body>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
        integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.4.1.js" integrity="sha256-WpOohJOqMqqyKL9FccASB9O0KwACQJpFTUBLTYOVvVU="
        crossorigin="anonymous"></script>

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
                                                Tag Lokasi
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


            <div class="section-gap-top-130 ph-15px">

                <input type="text" name="autocomplete" id="autocomplete" class="form-control mt-5"
                    placeholder="Pilih Lokasi">

                <div id="maps" class="mt-4">
                    <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1"
                        style="height:180px;object-fit: cover;">
                </div>

                <div style="margin-top:10px;" class="alert-default">
                    <li class="single-cart-item" style="padding:0px;background:#f2f2f2;">
                        <div>
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M12 2C9.87827 2 7.84344 2.84285 6.34315 4.34315C4.84285 5.84344 4 7.87827 4 10C4 15.4 11.05 21.5 11.35 21.76C11.5311 21.9149 11.7616 22.0001 12 22.0001C12.2384 22.0001 12.4689 21.9149 12.65 21.76C13 21.5 20 15.4 20 10C20 7.87827 19.1571 5.84344 17.6569 4.34315C16.1566 2.84285 14.1217 2 12 2ZM12 19.65C9.87 17.65 6 13.34 6 10C6 8.4087 6.63214 6.88258 7.75736 5.75736C8.88258 4.63214 10.4087 4 12 4C13.5913 4 15.1174 4.63214 16.2426 5.75736C17.3679 6.88258 18 8.4087 18 10C18 13.34 14.13 17.66 12 19.65ZM12 6C11.2089 6 10.4355 6.2346 9.77772 6.67412C9.11992 7.11365 8.60723 7.73836 8.30448 8.46927C8.00173 9.20017 7.92252 10.0044 8.07686 10.7804C8.2312 11.5563 8.61216 12.269 9.17157 12.8284C9.73098 13.3878 10.4437 13.7688 11.2196 13.9231C11.9956 14.0775 12.7998 13.9983 13.5307 13.6955C14.2616 13.3928 14.8864 12.8801 15.3259 12.2223C15.7654 11.5645 16 10.7911 16 10C16 8.93913 15.5786 7.92172 14.8284 7.17157C14.0783 6.42143 13.0609 6 12 6ZM12 12C11.6044 12 11.2178 11.8827 10.8889 11.6629C10.56 11.4432 10.3036 11.1308 10.1522 10.7654C10.0009 10.3999 9.96126 9.99778 10.0384 9.60982C10.1156 9.22186 10.3061 8.86549 10.5858 8.58579C10.8655 8.30608 11.2219 8.1156 11.6098 8.03843C11.9978 7.96126 12.3999 8.00087 12.7654 8.15224C13.1308 8.30362 13.4432 8.55996 13.6629 8.88886C13.8827 9.21776 14 9.60444 14 10C14 10.5304 13.7893 11.0391 13.4142 11.4142C13.0391 11.7893 12.5304 12 12 12Z"
                                    fill="#6370E7" />
                            </svg>
                        </div>
                        <div class="content">
                            <div class="details">
                                <div class="left" style="margin-left:10px;">
                                    <span class="brand" id="textAlamat">-</span>
                                </div>
                            </div>
                        </div>
                    </li>
                </div>

                <div class="section-gap-top-70"
                    style="background:#6370E7;padding-top:10px;padding-bottom:10px;border-radius:20px;">
                    <a href="#" onclick="send()">
                        <center>
                            <h6 style="color:white;">Kirim</h6>
                        </center>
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
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="short-section" style="display:block;">
                <div class="container">
                    <div class="short-wrapper">
                        <center>
                            <img width="100" src="{{ asset('mobile/assets/images/msg_presensi.svg') }}">
                            <h3 style="margin-top:10px;">{{ session()->get('error') }}</h3>
                        </center>

                        <div class="short-btn-group">
                            <button class="btn btn-cancel">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        @endif



    </main>



    @include('mobile.partials.js')

    <script
        src="https://maps.google.com/maps/api/js?key=AIzaSyCa3H1Hv3Ak3gPITaYp5YLwh-ToSABAUCY&libraries=places&callback=initAutocomplete"
        type="text/javascript"></script>
    <script>
        var latitude = '';
        var longitude = '';

        google.maps.event.addDomListener(window, 'load', initialize);

        function initialize() {
            var input = document.getElementById('autocomplete');
            var autocomplete = new google.maps.places.Autocomplete(input);
            autocomplete.addListener('place_changed', function() {
                var place = autocomplete.getPlace();
                latitude = place.geometry['location'].lat();
                longitude = place.geometry['location'].lng();
                $("#maps").html(
                    '<iframe style="width:100%;" height="170"  frameborder="0"  scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?q=' +
                    latitude + ',' + longitude +
                    '&hl=id&z=14&amp;output=embed" allowfullscreen="1" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>'
                    );
                var latlng = new google.maps.LatLng(latitude, longitude);
                // This is making the Geocode request
                var geocoder = new google.maps.Geocoder();
                geocoder.geocode({
                    'latLng': latlng
                }, (results, status) => {
                    // This is checking to see if the Geoeode Status is OK before proceeding
                    if (status == google.maps.GeocoderStatus.OK) {
                        console.log(results);
                        var address = (results[1].formatted_address);
                        $("#textAlamat").html(address);
                    } else {
                        $("#textAlamat").html("-");
                    }
                });
            });

        }

        getLocation();

        function getLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(showPosition);
            } else {
                x.innerHTML = "Geolocation is not supported by this browser.";
            }
        }

        function showPosition(position) {
            $("#maps").html(
                '<iframe style="width:100%;" height="170"  frameborder="0"  scrolling="no" marginheight="0" marginwidth="0" src="https://maps.google.com/maps?q=' +
                position.coords.latitude + ',' + position.coords.longitude +
                '&hl=id&z=14&amp;output=embed" allowfullscreen="1" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>'
                );
            latitude = position.coords.latitude;
            longitude = position.coords.longitude;
            var latlng = new google.maps.LatLng(position.coords.latitude, position.coords.longitude);
            // This is making the Geocode request
            var geocoder = new google.maps.Geocoder();
            geocoder.geocode({
                'latLng': latlng
            }, (results, status) => {

                if (status !== google.maps.GeocoderStatus.OK) {
                    alert(status);
                }
                // This is checking to see if the Geoeode Status is OK before proceeding
                if (status == google.maps.GeocoderStatus.OK) {
                    console.log(results);
                    var address = (results[1].formatted_address);
                    $("#textAlamat").html(address);
                } else {
                    $("#textAlamat").html("-");
                }
            });

        }



        document.querySelector('.btn-cancel').addEventListener('click', function() {
            document.querySelector('.short-section').style.display = 'none'
        })

        function send() {
            if (latitude != '' && longitude != '') {
                post('{{ route('pegawai.tag_lokasi_action') }}', {
                    latitude: latitude,
                    longitude: longitude
                });
            } else {
                alert("ada kesalahan silahkan dicoba kembali !");
            }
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
