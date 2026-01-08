<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

@include('mobile.page.profile.style')

<body>
    <main class="main-wrapper">

        <div class="container">
            <!-- ...:::Start Navbar Section:::... -->
            <div class="bg-gradient" style="position: relative">

                {{-- Top Tabs --}}
                @include('mobile.component.toptabs')

                <img src="{{ asset('mobile/assets/images/bg_pusaka.svg') }}" alt="img_background"
                    style="position: absolute; right: 0; bottom: 0">

                <div class="mt-8" style="width:80%; margin:auto; position: relative;">
                    <div class="flex justify-between my-10">
                        <div class="flex gap-4">
                            <div class="w-5">
                                @if (auth()->user()?->image_profile)
                                    <img src="{{ config('do.url') . auth()->user()?->image_profile }}"
                                        alt="image_profile" class="w-7"
                                        style="border-radius: 100%; border: 4px solid white" />
                                @else
                                    <img src="{{ asset('mobile') }}/assets/images/AvatarDefault.png"
                                        alt="Not Found Gambar" style="width: 100px;" />
                                @endif
                            </div>
                            <div class="text-white">
                                <p style="font-size: 15px">Selamat datang,</p>
                                <p class="antialiased" style="font-weight: 800; font-size: 20px">
                                    {{ $level == 'registered' ? $user->nama_lengkap : Session::get('nama_pegawai') }}
                                </p>
                                @if ($level != 'registered')
                                    <button style="margin-top: 10px"
                                        class="btn bg-white px-1 rounded-2xl h-fit text-center items-center"
                                        onclick="open_modal(null, null, '#modal-unduh-sk')">
                                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none"
                                            xmlns="http://www.w3.org/2000/svg">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M3.5 2C3.36739 2 3.24021 2.05268 3.14645 2.14645C3.05268 2.24021 3 2.36739 3 2.5V9.5C3 9.63261 3.05268 9.75978 3.14645 9.85355C3.24021 9.94732 3.36739 10 3.5 10H8.5C8.63261 10 8.75978 9.94732 8.85355 9.85355C8.94732 9.75978 9 9.63261 9 9.5V4.5H7.5C7.23478 4.5 6.98043 4.39464 6.79289 4.20711C6.60536 4.01957 6.5 3.76522 6.5 3.5V2H3.5ZM7.5 2.70711L8.29289 3.5H7.5V2.70711ZM2.43934 1.43934C2.72064 1.15804 3.10218 1 3.5 1H7C7.13261 1 7.25979 1.05268 7.35355 1.14645L9.85355 3.64645C9.94732 3.74021 10 3.86739 10 4V9.5C10 9.89783 9.84196 10.2794 9.56066 10.5607C9.27936 10.842 8.89783 11 8.5 11H3.5C3.10217 11 2.72064 10.842 2.43934 10.5607C2.15804 10.2794 2 9.89783 2 9.5V2.5C2 2.10218 2.15804 1.72064 2.43934 1.43934ZM6 5C6.27614 5 6.5 5.22386 6.5 5.5V7.29289L6.89645 6.89645C7.09171 6.70118 7.40829 6.70118 7.60355 6.89645C7.79882 7.09171 7.79882 7.40829 7.60355 7.60355L6.35355 8.85355C6.15829 9.04882 5.84171 9.04882 5.64645 8.85355L4.39645 7.60355C4.20118 7.40829 4.20118 7.09171 4.39645 6.89645C4.59171 6.70118 4.90829 6.70118 5.10355 6.89645L5.5 7.29289V5.5C5.5 5.22386 5.72386 5 6 5Z"
                                                fill="#405ACC" />
                                        </svg>
                                        <span style="font-size: 12px; color: rgba(64, 90, 204, 1)">Unduh
                                            SK</span>
                                    </button>
                                @endif
                                <p class="uppercase text-black px-2 py-1 w-min my-2"
                                    style="font-size: 10px; background: rgba(255, 255, 255, 0.5); border-radius: 2px">
                                    {{ $level == 'registered' ? 'public' : 'pegawai' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-white pb-1">
                        <div class="text-xl">
                            <p style="font-size: 14px">Hari ini,</p>
                            <span style="font-weight: 700; font-size: 16px">{{ $currentDate }}</span>
                        </div>
                        <div class="text-4xl" style="font-weight: 700">
                            <div id="loading_more" style="color: white; margin-top: 20px">
                                <i class="fa-solid fa-circle-notch animated faa-spin" style="font-size: 20px"></i>
                            </div>
                            <p id="time">
                            <p>
                        </div>
                    </div>
                </div>
            </div>

            <div style="margin-bottom: 10vh">
                @include('mobile.component.menu')
            </div>

            <!-- ...:::End Navbar Section:::... -->

            <div class="flex flex-col" style="margin-left: 1.5rem; margin-right: 1.5rem; padding-bottom: 20px">
                {{-- <a href="/riwayat_pendaftaran/semua" class="text-white">
                    <button class="btn text-center"
                        style="margin-top:10px; width:100%; background:#6370E7; color:#FFFFFF; margin-right:5px; padding-top:15px; padding-bottom:15px; border-radius:16px;">
                        Riwayat
                    </button>
                </a> --}}
                @if (!auth()->user()->oauthToken && $level != 'pegawai')
                    <a class="btn text-center"
                        style="margin-top:10px; width:100%; background:#53A4EE; color:#FFFFFF; margin-right:5px; padding-top:15px; padding-bottom:15px; border-radius:16px;"
                        href="{{ route('oauth2.redirect') }}">
                        Hubungkan Ke SSO Pusaka
                    </a>
                @endif
                <a href="{{ route('public.logout') }}" class="btn text-center"
                    style="margin-top:10px; width:100%; background:#F6503A; color:#FFFFFF; margin-right:5px; padding-top:15px; padding-bottom:15px; border-radius:16px;">
                    {{ __('Logout') }}
                </a>
            </div>

        </div>

        @if (session()->has('success'))
            <div class="short-section modal-msg" style="display:block;">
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
            <div class="short-section modal-msg">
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

        <div id="modal-unduh-sk" class="modal myModal" style="display: none">
            <div class="modal overflow-hidden">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header flex"
                            style="border: 0; justify-content: end; margin-left: 1rem; margin-right: 1rem">
                            <span style="font-size: 1.5rem;" class="close" data-modal="modal-unduh-sk">&times;</span>
                        </div>
                        <div class="modal-body" style="max-height: 62vh;overflow: auto">
                            <form id="form-unduh-sk" action="#">

                                <div style="margin-left:20px;margin-right:20px;">
                                    <p>Masukkan Email :</p>

                                    <ul class="default-form-list section-gap-top-15">
                                        <li class="single-form-item-v2">
                                            <input type="email" name="email" id="email">
                                        </li>
                                    </ul>
                                </div>

                                <div class="flex flex-col"
                                    style="margin-left: 20px; margin-right: 20px; margin-top: 20px">
                                    <button type="submit" class="btn"
                                        style="background: rgba(43, 163, 144, 1); font-size: 14px; width: 100%; color: white; padding: 10px">
                                        <i class="fa-solid fa-circle-notch animated faa-spin"
                                            style="font-size: 20px; display: none;margin-right:10px; color: white;"
                                            id="loading"></i>
                                        <span id="text-kirim-sk">
                                            Kirim
                                        </span>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('mobile.partials.js')

    <script>
        var timezon = '';

        $(document).ready(function() {
            getLocation();

            $('.between-input-item-select').select2();

            $('#form-unduh-sk').on('submit', function(e) {
                $('#text-kirim-sk').css('display', 'none');
                $('#loading').css('display', '');
                e.preventDefault();
                var email = $('#email').val();

                if (email == '') {
                    Swal.fire(
                        'Error',
                        "Isi Email Terlebih dahulu.",
                        'error'
                    );
                    $('#loading').css('display', 'none');
                    $('#text-kirim-sk').css('display', '');
                    return;
                }

                $.ajaxSetup({
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    }
                });

                $.ajax({
                    type: "POST",
                    url: "{{ route('pegawai.send-decree') }}",
                    data: {
                        email: email
                    },
                    success: function(msg) {
                        document.querySelector('.modal-msg').style.display = 'none';
                        Swal.fire(
                            'Sukses',
                            'Surat SK berhasil dikirim ke email.',
                            'success'
                        );
                        $('#loading').css('display', 'none');
                        $('#text-kirim-sk').css('display', '');
                    },
                    error: function(jqXHR, error, errorThrown) {
                        let resp = jqXHR.responseJSON;
                        Swal.fire(
                            'Error',
                            resp.message,
                            'error'
                        );
                        $('#loading').css('display', 'none');
                        $('#text-kirim-sk').css('display', '');
                    }
                });
            });
        });

        document.querySelector('.btn-cancel').addEventListener('click', function() {
            document.querySelector('.modal-msg').style.display = 'none';
        })

        document.querySelector('#deleteBtn').addEventListener('click', function() {
            document.querySelector('.modal-delete').style.display = 'block';
        })

        document.querySelector('#btn-cancel-modal-delete').addEventListener('click', function() {
            document.querySelector('.modal-delete').style.display = 'none';
        })

        function getLocation() {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(showPosition);
                setInterval(showTime, 1);
            } else {
                x.innerHTML = "Geolocation is not supported by this browser.";
            }
        }

        async function showPosition(position) {
            latitude = position.coords.latitude;
            longitude = position.coords.longitude;

            var url = "{{ url('public/getTimeZone') }}/" + latitude + "/" + longitude;

            await $.ajax({
                    url: url,
                })
                .done(function(response) {
                    if (response.timeZone != 'unknown') {
                        timezon = response.timeZone;

                        showTime();
                    }
                });
        }

        function showTime() {
            if (timezon != '') {
                var currentDate = new Date();
                var options = {
                    timeZone: timezon,
                    hour: '2-digit',
                    minute: '2-digit',
                };
                var formattedTime = new Intl.DateTimeFormat('id-ID', options).format(currentDate).replace(/\//g, '.');

                $('#loading_more').css('display', 'none');
                $('#time').css('display', '');
                $('#time').html(formattedTime);
            }
        }
    </script>

</body>

</html>
