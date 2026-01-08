<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<body>

    <style>
        .form-control {
            padding: 10px;
            width: 100%;
            border-radius: 10px;
            border-style: solid;
            border-width: 1px;
            border-color: #E1E1E1;
            height: 48px;
        }

        .mb-1 {
            margin-bottom: 10px;
        }

        .mb-2 {
            margin-bottom: 20px;
        }

        .mb-3 {
            margin-bottom: 30px;
        }

        .iziToast-wrapper {
            position: absolute;
        }
    </style>

    <main class="main-wrapper">

        <div class="container">

            @include('mobile.page.keagamaan.islam.pendaftaran_haji.header_pendaftaran_haji', ['title' => $title, 'url_back' => route('public.pendaftaran_haji.cek_registrasi')])

            <div class="section-gap-top-170 ph-15px">
                <form id="form-register">
                    @csrf
                    @method('post')
                    <div class="container">
                        <div class="form-group mb-2">
                            <label><span class="text-danger">*</span>Email : </label>
                            <input type="email" name="email" class="form-text mt-2 form-control" placeholder="Email">
                        </div>
                        <div class="form-group mb-2">
                            <label><span class="text-danger">*</span>Nomor HP : </label>
                            <input type="number" name="no_hp" class="form-text mt-2 form-control" placeholder="Nomor HP">
                        </div>
                        <div class="form-group mb-2">
                            <label><span class="text-danger">*</span>Nama : </label>
                            <input type="text" name="nama" class="form-text mt-2 form-control" placeholder="Nama">
                        </div>
                        <div class="form-group mb-2">
                            <label><span class="text-danger">*</span>Nomor Validasi : </label>
                            <input type="number" name="no_validasi" class="form-text mt-2 form-control" placeholder="Nomor Validasi" value="{{ session('pendaftaran_haji.no_validasi') ?? '' }}" readonly>
                        </div>
                        <div class="form-group mb-2">
                            <label><span class="text-danger">*</span>NIK : </label>
                            <input type="number" name="nik" class="form-text mt-2 form-control" placeholder="NIK" value="{{ session('pendaftaran_haji.nik') ?? '' }}" readonly>
                        </div>
                        <div class="form-group mb-2">
                            <label><span class="text-danger">*</span>Kode Porsi : </label>
                            <input type="number" name="kd_porsi" class="form-text mt-2 form-control" placeholder="Kode Porsi" value="{{ session('pendaftaran_haji.kd_porsi') ?? '' }}" readonly>
                        </div>
                        <div class="form-group mb-2">
                            <label><span class="text-danger">*</span>Password : </label>
                            <input type="password" name="password" class="form-text mt-2 form-control" placeholder="Password">
                        </div>
                        <div class="form-group mb-2">
                            <label><span class="text-danger">*</span>Ulangi Password : </label>
                            <input type="password" name="password_confirmation" class="form-text mt-2 form-control" placeholder="Ulangi Password">
                            <span id='message-password-confirmation'></span>
                        </div>

                        <input type="hidden" name="lokasi_gps">

                        <ul class="default-form-list" style="margin-bottom:10px;">
                            <li>
                                <input type="checkbox" style="margin-right: 10px" id="aggrement_check">
                                <label for="aggrement"> Dengan mencentang kotak, Saya setuju dan tunduk pada <span
                                        style="color:#42CAB4;">Syarat dan ketentuan.</span> Saya juga menyatakan bahwa saya
                                    adalah pemilik data yang sebenar-benarnya.</label><br>
                            </li>
                        </ul>

                        <ul class="default-form-list" style="padding-bottom:30px;">
                            <li class="single-form-item">
                                <button
                                    class="btn btn--block btn--radius btn--size-xlarge btn--color-white btn--bg-blue-costume text-center"
                                    style="margin-top:20px;width:100%;" id="submit_registrasi">Daftar</button>
                            </li>
                            <li class="single-form-item">
                                <p class="text-danger text-center" id="show-error"></p>
                            </li>
                        </ul>
                    </div>
                </form>
            </div>

        </div>

    </main>

    {{-- @include('mobile.component.loader') --}}

    @include('mobile.partials.js')

    <script>
        $('#form-register').on('submit', () => false);
        $('#submit_registrasi').attr('disabled', true);
        var matchPassword = false;
        var aggrementCheck = false;

        $(document).ready(function () {
            getLocation();

            $('[name="password"], [name="password_confirmation"]').on('input', function () {
                if (/* $('[name="password"]').val().length > 0 &&  */$('[name="password_confirmation"]').val().length > 0) {
                    if ($('[name="password"]').val() == $('[name="password_confirmation"]').val()) {
                        $('#message-password-confirmation').html('Matching').css('color', 'green');
                        matchPassword = true;
                    } else{
                        $('#message-password-confirmation').html('Not Matching').css('color', 'red');
                        matchPassword = false;
                    }
                }else{
                    $('#message-password-confirmation').html('');
                    matchPassword = false;
                }
                cekSubmit();
            });

            $('#aggrement_check').on('change', function () {
                if ($(this).is(':checked')) {
                    aggrementCheck = true;
                }else{
                    aggrementCheck = false;
                }
                cekSubmit();
            });

            $(':input').on('input', function () {
                cekSubmit();
            });

            $('#submit_registrasi').on('click', function () {
                let url = "{{ route('public.pendaftaran_haji.post_registrasi_jamaah') }}";

                $.post({
                        url: url,
                        data: new FormData(this.form),
                        dataType: 'json',
                        contentType: false,
                        cache: false,
                        processData: false
                    })
                    .done((response) => {
                        window.location.href = "{{ route('public.pendaftaran_haji.list_akun') }}";
                    })
                    .fail((errors) => {
                        // console.log(errors.responseJSON.message.ResposeMessage);
                        // $('#submit_registrasi').removeAttr('disabled');
                        $('#show-error').html(errors.responseJSON.message.message);
                        notification_error(errors.responseJSON.message.message);
                    });
            });
        });

        function cekSubmit() {
            var cekInput = false;
            $.each($('#form-register').serializeArray(), function (i, v) {
                if (v.value == '') {
                    cekInput = false;
                    return false;
                }else{
                    cekInput = true;
                    return true;
                }
            });

            if (cekInput && matchPassword && aggrementCheck) {
                $('#submit_registrasi').removeAttr('disabled');
            }else{
                $('#submit_registrasi').attr('disabled', true);
            }
        }

        /**
         * Funtion allow location permission cordinates device
         */
        function getLocation() {
            if (navigator.geolocation) {
                var position = navigator.geolocation.getCurrentPosition(showPosition);
            } else {
                x.innerHTML = "Geolocation is not supported by this browser.";
            }
        }

        /**
         * Funtion get latitude , longitude.
         *
         * @param {object} position
         */
        function showPosition(position) {
            // console.log(position.coords.latitude);
            // console.log(position.coords.longitude);
            $('[name="lokasi_gps"]').val(`${position.coords.latitude ?? ''},${position.coords.longitude ?? ''}`)
        }

    </script>

</body>

</html>
