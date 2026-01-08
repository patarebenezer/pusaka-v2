<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<body>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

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
                                            <a href="{{ route('public.keagamaan') }}">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#222222" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                Pendaftaran Sertifikasi Halal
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
                    <p style="font-size: 16px">Buat Akun Halal</p>
                    <hr>
                    <form id="form">
                        <div class="form-group mb-1">
                            <label>Email : </label>
                            <input type="email" class="form-text mt-2 form-control" placeholder="Email" id="email"
                                name="email_addr">
                        </div>
                        <div class="form-group mb-1">
                            <label>Nama Lengkap : </label>
                            <input type="text" class="form-text mt-2 form-control" placeholder="Nama Lengkap"
                                id="nama_lengkap" name="nama">
                        </div>
                        <div class="form-group mb-3">
                            <label>Password : </label>
                            <input type="password" class="form-text mt-2 form-control" placeholder="Password"
                                id="password" name="psswd">
                        </div>
                        <ul class="default-form-list" style="margin-bottom:10px;">
                            <li>
                                <input type="checkbox" style="margin-right: 10px" id="validation_check">
                                <label for="aggrement">Dengan mencentang kotak, Saya menyatakan bahwa saya adalah
                                    pemilik data yang sebenarnya.</label><br>
                            </li>
                        </ul>
                        <ul class="default-form-list" style="padding-bottom:30px;">
                            <li class="single-form-item">
                                <button
                                    class="btn btn--block btn--radius btn--size-xlarge btn--color-white btn--bg-maya-green-costume text-center"
                                    style="margin-top:20px;width:100%;" id="submit_daftar"
                                    type="submit">Daftar</button>
                            </li>
                            <li class="single-form-item">
                                <a href="{{ route('registered.halal.registrasi_umk') }}"
                                    class="btn btn--block btn--radius btn--size-xlarge text-center"
                                    style="width:100%;border-style:solid;border-width:1px;border-color:#6370E7;color:#6370E7;">Sudah
                                    Punya
                                    Akun? <b>Lanjut
                                        Daftar</b></a>
                            </li>
                        </ul>
                    </form>
                </div>
            </div>

        </div>

    </main>

    @include('mobile.partials.js')

    @include('mobile.page.keagamaan.islam.pendaftaran_halal.js')

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        $('.a-back').on('click', (e) => {
            e.preventDefault();
            localStorage.clear();
            window.location.href = $(this).attr('href');
        })

        $('#form').on('submit', function(e) {
            e.preventDefault();
            const form = new FormData($('#form')[0]);
            let validation_check = $('#validation_check').is(':checked');

            if (validation_check == true) {
                form.append('role', 'R.10');
                const validation = {
                    'email_addr': 'required',
                    'psswd': 'required',
                    'nama': 'required',
                    'role': 'required',
                };

                const msg_error = {
                    'email_addr.required': 'The email field is required',
                    'psswd.required': 'The password field is required',
                    'nama.required': 'The nama langkap field is required',
                };

                form.append('validate', JSON.stringify(validation));
                form.append('msg_error', JSON.stringify(msg_error));
                form.append('url', 'users/sign-up');

                manage_data('{{ route('registered.halal.pendaftaran_halal.store.api') }}', form).then((
                    response) => {
                    notification_success_with_confirm(
                        'Berhasil Create Akun, Apakah Anda Ingin Melanjutkan Pendaftaran Sertifikasi Halal?',
                        "{{ route('registered.halal.registrasi_umk') }}")
                }).catch(response => {
                    errorSynchronous(response);
                });
            } else {
                notification_error('Harap Centang Kotak yang Menyatakan saya adalah pemilik data yang sebenarnya');
            }
        })
    </script>

</body>

</html>
