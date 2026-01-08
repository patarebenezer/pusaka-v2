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
                                            <a href="{{ route('public.pendaftaran_haji.list_akun') }}">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#222222" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                Hubungkan dengan SISKOHAT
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

            <div class="section-gap-top-90 ph-15px">
                <div class="container">
                    <img src="{{ asset('mobile/assets/images/icon_login_menu_haji.png') }}" alt="icon-menu"
                        class="img-thumbnail"
                        style="display: block; margin-left: auto; margin-right: auto; margin-bottom: 50px">
                    <div style="margin-top: 20px; background-color: #B6F3E9; padding: 10px; border-radius: 5px;">
                        <p style="font-weight: bold; margin-bottom: 5px">
                            Pemberitahuan!
                        </p>
                        <p>
                            Silakan masukkan akun <b>SISKOHAT</b> untuk melakukan sinkronisasi. Jika Anda belum punya
                            Akun
                            <b>SISKOHAT</b>
                            silakan Registrasi <a href="{{ route('public.pendaftaran_haji.cek_registrasi') }}"
                                style="text-decoration: underline; color: #6370E7; font-weight: bold">Disini</a>
                        </p>
                    </div>
                    <p class="text-danger text-center" id="show-error" style="margin-top: 20px; margin-bottom: 10px">
                    </p>
                    <div class="form-group mb-2">
                        {{-- <label><span class="text-danger">*</span>Email : </label> --}}
                        <input type="email" class="form-text mt-2 form-control" placeholder="Email" id="email"
                            value="">
                    </div>
                    <div class="form-group mb-1">
                        {{-- <label><span class="text-danger">*</span>Password : </label> --}}
                        <input type="password" class="form-text mt-2 form-control" placeholder="Password" id="password"
                            value="">
                    </div>
                    <ul class="default-form-list" style="padding-bottom:30px;">
                        <li class="single-form-item">
                            <button
                                class="btn btn--block btn--radius btn--size-xlarge btn--color-white btn--bg-blue-costume text-center"
                                style="margin-top:20px;width:100%;" id="submit_login">Masuk</button>
                        </li>
                        {{-- <li class="single-form-item">
                            <a href="{{ route('public.pendaftaran_haji.cek_registrasi') }}"
                                class="btn btn--block btn--radius btn--size-xlarge text-center"
                                style="width:100%;border-style:solid;border-width:1px;border-color:#6370E7;color:#6370E7;">
                                Belum memiliki Akun? <b>Daftar</b></a>
                        </li> --}}
                    </ul>
                </div>
            </div>

        </div>

    </main>

    @include('mobile.partials.js')

    <script>
        $(document).ready(function() {
            $(document).on('click', '#submit_login', function() {
                let email = $('#email').val();
                let password = $('#password').val();

                $('#submit_login').attr('disabled');
                $('#show-error').html('');

                submit_login(email, password)
            })
        })

        function submit_login(email = null, password = null) {
            let url = "{{ route('public.pendaftaran_haji.post_login') }}";

            $.post(url, {
                    '_token': '{{ csrf_token() }}',
                    'email': email,
                    'password': password,
                })
                .done((response) => {
                    window.location.href = "{{ route('public.pendaftaran_haji.list_menu') }}";
                })
                .fail((errors) => {
                    // console.log(errors.responseJSON.message.ResposeMessage);
                    $('#submit_login').removeAttr('disabled');
                    $('#show-error').html(errors.responseJSON.message.message);
                    notification_error(errors.responseJSON.message.message);
                });

        }
    </script>

</body>

</html>
