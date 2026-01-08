<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<style>
    .info_sso {
        padding: 10px 20px;
        text-align: left;
        text-decoration: none;
        display: inline-block;
        font-size: 16px;
        background: #EBF8FF;
        border: 2px solid #2B6CB0;
        border-radius: 10px;
        font-size: 15px;
        width: 100%;
        color: #1A365D;
        margin-top: 10px;
        margin-bottom: 20px;
    }
</style>

<body>

    <main class="main-wrapper ph-15px">
        <!-- ...:::Start Login Section:::... -->
        <div class="login-section">
            <div class="container ">
                <!-- Start User Event Area -->
                <div>
                    <div class="section-content">
                        <a href="{{ route('public.keagamaan') }}">
                            <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M7.875 1.625L1.125 8.375M1.125 8.375L7.875 15.125M1.125 8.375H16.875"
                                    stroke="#222222" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>&nbsp;&nbsp;
                            Login
                        </a>
                    </div>
                    <div align="center" style="margin-bottom:30px;">
                        <img width="130" height="130"
                            src="{{ asset('mobile') }}/assets/images/logo/logo_pusaka.svg" alt=""
                            style="margin-top:90px;"><br>
                    </div>
                    <form method="POST" class="default-form-wrapper" id="form-login">
                        @csrf
                        <ul class="default-form-list">
                            <li class="single-form-item" style="color: #454545; font-weight: 700">
                                <center>Masuk sebagai : </center>
                            </li>

                            <div
                                style="display: flex; flex-direction:row; margin-bottom: 10px; gap: 10px; margin-top: 20px">
                                <button class="btn btn--block btn--radius btn--size-xlarge text-center"
                                    style="width:100%;padding-top:10px;padding-bottom:10px;background: #4271DB;color:white;border-radius:8px"
                                    type="button" id="btn-pegawai" data-level="pegawai">
                                    <p>Pegawai</p>
                                </button>
                                <a href="{{ route('public.login') }}"
                                    class="btn btn--block btn--radius btn--size-xlarge text-center"
                                    style="width:100%;padding-top:10px;padding-bottom:10px;border: 2px solid #4271DB; color: gray;border-radius:8px">
                                    <p>Publik</p>
                                </a>
                            </div>

                            {{-- Email Input --}}
                            <li class="single-form-item">
                                <input type="text" name="email" placeholder="NIP" id="email">
                                <span class="icon">
                                    <svg width="14" height="15" viewBox="0 0 14 15" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M7 0.5C6.25832 0.5 5.5333 0.719934 4.91661 1.13199C4.29993 1.54404 3.81928 2.12971 3.53545 2.81494C3.25162 3.50016 3.17736 4.25416 3.32206 4.98159C3.46675 5.70902 3.8239 6.3772 4.34835 6.90165C4.8728 7.4261 5.54098 7.78325 6.26841 7.92795C6.99584 8.07264 7.74984 7.99838 8.43506 7.71455C9.12029 7.43072 9.70596 6.95007 10.118 6.33339C10.5301 5.7167 10.75 4.99168 10.75 4.25C10.75 3.25544 10.3549 2.30161 9.65165 1.59835C8.94839 0.895088 7.99456 0.5 7 0.5ZM7 6.5C6.55499 6.5 6.11998 6.36804 5.74997 6.12081C5.37996 5.87357 5.09157 5.52217 4.92127 5.11104C4.75097 4.6999 4.70642 4.2475 4.79323 3.81105C4.88005 3.37459 5.09434 2.97368 5.40901 2.65901C5.72368 2.34434 6.12459 2.13005 6.56105 2.04323C6.9975 1.95642 7.4499 2.00097 7.86104 2.17127C8.27217 2.34157 8.62357 2.62996 8.87081 2.99997C9.11804 3.36998 9.25 3.80499 9.25 4.25C9.25 4.84674 9.01295 5.41903 8.59099 5.84099C8.16903 6.26295 7.59674 6.5 7 6.5ZM13.75 14.75V14C13.75 12.6076 13.1969 11.2723 12.2123 10.2877C11.2277 9.30312 9.89239 8.75 8.5 8.75H5.5C4.10761 8.75 2.77226 9.30312 1.78769 10.2877C0.803123 11.2723 0.25 12.6076 0.25 14V14.75H1.75V14C1.75 13.0054 2.14509 12.0516 2.84835 11.3483C3.55161 10.6451 4.50544 10.25 5.5 10.25H8.5C9.49456 10.25 10.4484 10.6451 11.1517 11.3483C11.8549 12.0516 12.25 13.0054 12.25 14V14.75H13.75Z"
                                            fill="#6370E7" />
                                    </svg>
                                </span>
                            </li>

                            {{-- Password Input --}}
                            <li class="single-form-item">
                                <input type="password" name="password" placeholder="Password" id="password">
                                <span class="icon">
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M14.25 7.5H3.75C2.92157 7.5 2.25 8.17157 2.25 9V15C2.25 15.8284 2.92157 16.5 3.75 16.5H14.25C15.0784 16.5 15.75 15.8284 15.75 15V9C15.75 8.17157 15.0784 7.5 14.25 7.5Z"
                                            stroke="#6370E7" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                        <path
                                            d="M4.5 4.5C4.5 3.90326 4.73705 3.33097 5.15901 2.90901C5.58097 2.48705 6.15326 2.25 6.75 2.25H11.25C11.8467 2.25 12.419 2.48705 12.841 2.90901C13.2629 3.33097 13.5 3.90326 13.5 4.5V7.5H4.5V4.5Z"
                                            stroke="#6370E7" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                </span>
                            </li>

                            <li align="right">
                                <input type="checkbox" id="show-password" onclick="showPassword()">
                                <label for="show-password">&nbsp;&nbsp;Tampilkan Password</label>
                            </li>
                        </ul>

                        <hr>

                        <div class="w-full"
                            style="margin-top: 10px; flex-direction:row; display: flex; justify-content: space-between">
                            <div class="contact100-form-checkbox">
                                <input class="input-checkbox100" style="margin-right: 3px" name="remember"
                                    id="rememberPasswordCheck" type="checkbox">
                                <label class="label-checkbox100 lupapassword-text" for="rememberPasswordCheck">
                                    Ingat Saya
                                </label>
                            </div>
                            <a href="javascript:void(0);" class="devide-text lupapassword-text" type="button"
                                style="background: white; border: 0;cursor:pointer;" id="lupa-password-pegawai"
                                onclick="showPopupLupaPassword()">
                                Lupa Password?
                            </a>
                            <a class="devide-text lupapassword-text" style="display:none; "
                                href="{{ route('forget.password.get') }}" id="lupa-password-public">
                                Lupa Password?
                            </a>
                        </div>

                        <button
                            class="btn btn--block btn--radius btn--size-xlarge btn--color-white btn--bg-maya-green-costume text-center"
                            style="margin-top:20px;width:100%;padding-top:10px;padding-bottom:10px" type="button"
                            id="submit-login"><i class="fa-solid fa-circle-notch animated faa-spin"
                                style="font-size: 20px; display: none" id="loading"></i>
                            <p id="label_masuk">Masuk</p>
                        </button>
                        <p style="color: #6370E7">
                            Belum Punya Akun?
                            <a href="{{ route('public.register') }}"
                                style="color: #6370E7; text-decoration:underline;font-weight: 600"> Daftar Sekarang
                            </a>
                        </p>
                    </form>

                </div>

                <div id="btn-sso">
                    <center style="margin-top: 20px;display: none" id="register-text">
                        <div class="horizontal-line">
                            <span>ATAU</span>
                        </div>
                        <a href="{{ route('oauth2.redirect') }}" target="_blank" id="btn-sso"
                            class="btn btn--block btn--radius btn--size-xlarge btn--color-white btn--bg-blue-costume text-center"
                            style="margin-top:20px;width:100%;padding-top:10px;padding-bottom:10px" type="button"><i
                                class="fa-solid fa-circle-notch animated faa-spin"
                                style="font-size: 20px; display: none"></i>
                            <p>Lanjutkan dengan SSO Pusaka</p>
                        </a>
                        <div class="info_sso">
                            *Akses aplikasi KEMENAG lainnya menggunakan 1 akun SSO Pusaka
                        </div>
                    </center>
                </div>

            </div>
        </div>
        <!-- ...:::End User Event Section:::... -->

    </main>

    @include('mobile.partials.js')
    <script>
        function showPassword() {
            var x = document.getElementById("password");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }

        var level = "pegawai";

        $(document).on('click', '#btn-publik', function() {
            level = $(this).data('level');

            $(this).css('background', '#4271DB');
            $(this).css('color', 'white');

            $('#btn-pegawai').css('border', '1px solid #4271DB');
            $('#btn-pegawai').css('color', 'gray');
            $('#btn-pegawai').css('background', '');
            $('#register-text').css('display', 'block');
            $('#btn-sso').css('display', 'block');
            $('#email').attr('placeholder', 'Email');
            $('#lupa-password-pegawai').css('display', 'none');
            $('#lupa-password-public').css('display', 'block');
        });

        $(document).on('click', '#btn-pegawai', function() {
            level = $(this).data('level');

            $(this).css('background', '#4271DB');
            $(this).css('color', 'white');

            $('#btn-publik').css('border', '1px solid #4271DB');
            $('#btn-publik').css('color', 'gray');
            $('#btn-publik').css('background', '');
            $('#register-text').css('display', 'none');
            $('#btn-sso').css('display', 'none');
            $('#email').attr('placeholder', 'NIP');
            $('#lupa-password-pegawai').css('display', 'block');
            $('#lupa-password-public').css('display', 'none');
        });

        $('#btn-sso').css('display', 'none');

        function showPopupLupaPassword() {
            iziToast.info({
                title: 'Pemberitahuan',
                message: 'Harap menghubungi admin satker anda untuk memperbaharui password.',
                position: 'topCenter',
            });
        }

        @if (Session::get('error'))
            $(function() {
                Swal.fire({
                    imageUrl: '{{ asset('mobile/assets/images/error.svg') }}',
                    imageHeight: 100,
                    text: "{{ Session::get('error') }}"
                })
            });
        @endif

        @if (Session::get('success'))
            notification_success("{{ Session::get('success') }}")
        @endif

        $(document).ready(function() {
            fillByMemory();

            $(document).on('click', '#submit-login', function() {
                if ($('#rememberPasswordCheck').is(':checked')) {
                    rememberMe();
                } else {
                    forgetMe();
                }

                loginUser();
            })
        })

        function rememberMe() {
            $.cookie('email', $('#email').val());
            $.cookie('password', $('#password').val());
            $.cookie('login_ke', $('#login_ke').val());
            $.cookie('rememberMe', $('#rememberPasswordCheck').val())
        }

        function forgetMe() {
            $.removeCookie('email');
            $.removeCookie('password');
            $.removeCookie('login_ke');
            $.removeCookie('rememberMe');
        }

        function fillByMemory() {
            if (!!$.cookie('email'))
                $('#email').val($.cookie('email'));

            if (!!$.cookie('password'))
                $('#password').val($.cookie('password'));

            if (!!$.cookie('login_ke'))
                $('#login_ke').val($.cookie('login_ke'));

            if (!!$.cookie('rememberMe'))
                if ($.cookie('rememberMe'))
                    $('#rememberPasswordCheck').attr('checked', 'checked');
        }

        function loginUser() {
            $('#loading').css('display', '');
            $('#label_masuk').css('display', 'none');
            $('#submit-login').attr('disabled', true);


            let email = $('#email').val();
            let password = $('#password').val();

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            return $.ajax({
                type: "POST",
                url: "{{ route('public.action_login') }}",
                data: {
                    email: email,
                    password: password,
                    level: level
                },
                success: function(response) {
                    if (response.code == 200) {
                        $('#loading').css('display', 'none');
                        $('#label_masuk').css('display', '');
                        $('#submit-login').attr('disabled', false);

                        iziToast.success({
                            title: 'Berhasil Login!',
                            position: 'topCenter',
                        });
                        window.location.href = "{{ route('dashboard') }}"
                    } else {
                        $('#loading').css('display', 'none');
                        $('#label_masuk').css('display', '');
                        $('#submit-login').attr('disabled', false);

                        iziToast.success({
                            title: 'Berhasil Login!',
                            position: 'topCenter',
                        });
                        window.location.href = "{{ route('public.keagamaan') }}"
                    }
                },
                error: function(response) {
                    $('#loading').css('display', 'none');
                    $('#label_masuk').css('display', '');
                    iziToast.error({
                        title: 'Gagal Login!',
                        message: response.responseJSON.message,
                        position: 'topCenter',
                    });
                    $('#loading').css('display', 'none');
                    $('#label_masuk').css('display', '');
                    $('#submit-login').attr('disabled', false);
                }
            });
        }
    </script>
</body>

</html>
