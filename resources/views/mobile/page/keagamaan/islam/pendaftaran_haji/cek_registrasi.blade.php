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
                                            <a href="{{ route('public.pendaftaran_haji.login') }}">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#222222" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                Cek Registrasi
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ...:::End Navbar Section:::... -->

            <div class="section-gap-top-80 ph-15px">
                <div class="container">
                    <p style="font-size: 16px">Cek Registrasi Jamaah</p>
                    <hr>
                    <div
                        style="margin-top: 10px; margin-bottom: 10px; background-color: #B6F3E9; padding: 10px; border-radius: 5px;">
                        <p style="font-weight: bold; margin-bottom: 5px">
                            Pemberitahuan!
                        </p>
                        <p>
                            Nomor Validasi adalah nomor yang didapatkan setelah melakukan setoran awal.
                        </p>
                    </div>
                    <div class="form-group mb-1">
                        <label><span class="text-danger">*</span>Nomor Validasi : </label>
                        <input type="number" class="form-text mt-2 form-control" placeholder="Nomor Validasi"
                            id="no_validasi" value="{{ session('pendaftaran_haji.no_validasi') ?? '' }}">
                    </div>
                    <div class="form-group mb-1">
                        <label><span class="text-danger">*</span>NIK : </label>
                        <input type="text" class="form-text mt-2 form-control" placeholder="NIK" id="nik"
                            value="{{ session('pendaftaran_haji.nik') ?? '' }}">
                    </div>
                    <ul class="default-form-list" style="padding-bottom:30px;">
                        <li class="single-form-item">
                            <button
                                class="btn btn--block btn--radius btn--size-xlarge btn--color-white btn--bg-blue-costume text-center"
                                style="margin-top:20px;width:100%;" id="submit_registrasi">Cek Registrasi</button>
                        </li>
                        <li>
                            <p class="text-danger text-center" id="show-error"></p>
                        </li>
                    </ul>
                </div>
            </div>

        </div>

    </main>

    @include('mobile.partials.js')

    <script>
        $(document).ready(function() {
            $(document).on('click', '#submit_registrasi', function() {
                let no_validasi = $('#no_validasi').val();
                let nik = $('#nik').val();

                $('#submit_registrasi').attr('disabled', true);
                $('#submit_registrasi').html('<i class="fa-solid fa-circle-notch animated faa-spin"></i>');
                $('#show-error').html('');

                submit_registrasi(no_validasi, nik)
            })
        })

        function submit_registrasi(no_validasi = null, nik = null) {
            let url = "{{ route('public.pendaftaran_haji.post_cek_registrasi') }}";

            $.post(url, {
                    '_token': '{{ csrf_token() }}',
                    'no_validasi': no_validasi,
                    'nik': nik,
                })
                .done((response) => {
                    console.log(response);
                    $('#submit_registrasi').removeAttr('disabled');
                    $('#submit_registrasi').html('Cek Registrasi');
                    if (response.data.ResponseCode == '05') {
                        $('#show-error').html(response.data.ResposeMessage);
                        notification_error(response.data.ResposeMessage);
                    } else {
                        window.location.href = "{{ route('public.pendaftaran_haji.registrasi_jamaah') }}";
                    }
                })
                .fail((errors) => {
                    // console.log(errors.responseJSON.message.ResposeMessage);
                    $('#submit_registrasi').removeAttr('disabled');
                    $('#submit_registrasi').html('Cek Registrasi');
                    $('#show-error').html(errors.responseJSON.message.ResposeMessage);
                    notification_error(errors.responseJSON.message.ResposeMessage);
                });

        }
    </script>

</body>

</html>
