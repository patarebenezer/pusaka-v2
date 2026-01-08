<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<body>
    <style>
        /* body{
            background-color: #F7F7F7;
        } */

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
                        class="img-thumbnail" style="display: block; margin-left: auto; margin-right: auto;">
                    <br>
                    <br>
                </div>
            </div>

            @forelse ($akun as $item)
                <div class="profile-card-section ph-15px" style="margin-top: 10px">
                    <div class="profile-card-wrapper"
                        style="background-image: url('{{ asset('mobile/assets/images/img_sudah_terhubung.png') }}'); background-size: 100% 100%;  padding: 15px 20px; color: white; border-radius: 14px; display: block; background-repeat: no-repeat;">
                        <div class="content">
                            <p class="setting-name" style="font-size: 18px; font-weight: bold">{{ $item->name }}</p>
                            <p class="setting-email email" style="margin-top: -5px">{{ $item->email }}</p>
                            <p class="id-num" style="font-weight: bold; margin-top: -5px">{{ $item->no_validasi }}</p>
                            <button class="btn btn--block btn--size-xlarge btn--color-white text-center hubungkan"
                                data-id="{{ $item->id }}"
                                style="margin-top:10px;width:100%;background-color: #3992E3;border-radius: 7px;">Hubungkan</button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="section-gap-top-20 ph-15px">
                    <div class="container">
                        <img src="{{ asset('mobile/assets/images/img_belum_terhubung.png') }}" alt=""
                            style="width: 100%; box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.25); border-radius: 14px">
                    </div>
                </div>
            @endforelse

            <div class="section-gap-top-20 ph-15px">
                <div class="container">
                    <ul class="default-form-list" style="padding-bottom:30px;">
                        <li class="single-form-item">
                            <a href="{{ route('public.pendaftaran_haji.login') }}"
                                class="btn btn--block btn--radius btn--size-xlarge btn--color-white btn--bg-blue-costume text-center"
                                style="margin-top:50px;width:100%;">Tambah Akun</a>
                        </li>
                    </ul>
                </div>
            </div>

        </div>

    </main>

    @include('mobile.partials.js')

    <script>
        $(document).ready(function() {
            $(document).on('click', '.hubungkan', function() {
                let id = $(this).data('id');
                $('.hubungkan').attr('disabled');
                hubungkan(id)
            })
        })

        function hubungkan(id) {
            let url = "{{ route('public.pendaftaran_haji.hubungkan') }}";

            $.post(url, {
                    '_token': '{{ csrf_token() }}',
                    'id': id,
                })
                .done((response) => {
                    window.location.href = "{{ route('public.pendaftaran_haji.list_menu') }}";
                })
                .fail((errors) => {
                    // console.log(errors.responseJSON.message.ResposeMessage);
                    $('.hubungkan').removeAttr('disabled');
                    notification_error(errors.responseJSON.message);
                    notification_error(errors.responseJSON.message.message);

                    if (errors.responseJSON.message.RC == "02") {
                        window.location.href = "{{ route('public.pendaftaran_haji.login') }}";
                    }
                });

        }
    </script>

</body>

</html>
