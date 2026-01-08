<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<style>
    .background_pendidikan {
        background: linear-gradient(180deg, #6370E7 0%, #E4F7FD 70%);
        background-repeat: no-repeat;
        background-attachment: fixed;
    }

    .btn-download {
        display: flex;
        flex-direction: row;
        align-items: center;
        padding: 7px 13px;
        gap: 3px;

        /* position: absolute; */
        width: 105px;
        height: 28px;
        left: 274px;
        top: 173px;

        color: #6370E7;

        background: #FFFFFF;
        border-radius: 100px;
    }
</style>

<body class="background_pendidikan">

    <main class="main-wrapper">

        <div class="container">

            <!-- ...:::Start Top Tabs:::... -->
            @include('mobile.component.toptabs')
            <!-- ...:::End Top Tabs:::... -->

            <!-- ...:::Start Section:::... -->
            <div
                style="padding-top:70px;background-image: url('{{ asset('mobile') }}/assets/images/banner/ilustrasi_atas3.svg'); background-position: center;background-repeat: no-repeat;background-size: cover; border-bottom-right-radius: 15px;border-bottom-left-radius: 15px;">
                <div class="ph-15px">
                    <a href="{{ route('pegawai.profile') }}">
                        <li class="single-cart-item" style="background:transparent;">
                            <div>
                                <img src="{{ asset('mobile/assets/images/avatar.svg') }}">
                            </div>
                            <div class="content">
                                <div class="details">
                                    <div class="left" style="margin-left:10px;">
                                        <span style="color:white;font-size:16px;">Selamat Datang,</span><br>
                                        <span
                                            style="color:white;font-size:20px;">{{ Session::get('nama_pegawai') }}</span>
                                    </div>
                                    <div class="right">
                                        <a id="btn-unduh" class="btn-download text-blue" href="#">
                                            <i class="pr-1 fas fa-file-arrow-down"></i>
                                            Unduh SK
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </a>

                    <div class="info-sholat" style="padding-bottom:40px;">
                        <p>
                        <div class="item-info-sholat" style="display:flex;">
                            <div style="margin-left:10px;">
                                <p style="font-weight: 400;font-size: 14px;color: white;">Presensi Saya
                                <p>
                                <p style="font-weight: 700;font-size: 16px;color: white;">{{ $today }}
                                <p>
                            </div>
                        </div>
                        </p>
                        <div align="right" id="loading_more" style="color: white; margin-top: 20px">
                            <i class="fa-solid fa-circle-notch animated faa-spin" style="font-size: 20px"></i>
                        </div>
                        <p class="item-info-sholat" align="right"
                            style="display:none;font-weight: 700;font-size: 22px;color: white;margin-top:10px; margin-right: 5px"
                            id="time">
                        <p>
                        <p align="right"
                            style="display:none;font-weight: 700;font-size: 22px;color: white;margin-top:10px;"
                            id="zone-name"></p>
                    </div>
                </div>
            </div>
            <!-- ...:::End Section:::... -->

            <div class="section-gap-top-15 ph-15px">
                <div class="between-input-select">
                    <div
                        style="background:#FFFFFF;padding-top:20px;padding-bottom:20px;border-radius:20px;margin-right:10px;width:50%;">
                        <a href="{{ url('pegawai/presensi') }}" class="card">
                            <center><img src="{{ asset('mobile') }}/assets/images/ic_presensi_masuk.svg"></center>
                            <div class="caption">
                                <center>
                                    <h6>Presensi Pegawai</h6>
                                </center>
                            </div>
                        </a>
                    </div>

                    <div
                        style="background:#FFFFFF;padding-top:20px;padding-bottom:20px;border-radius:20px;margin-right:10px;width:50%;">
                        <a href="{{ url('pegawai/laporan-kerja') }}" class="card">
                            <center><img src="{{ asset('mobile') }}/assets/images/ic_laporan_kerja.svg"></center>
                            <div class="caption">
                                <center>
                                    <h6>Laporan Kerja</h6>
                                </center>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="section-gap-top-15 col-12"
                    style="background:#6370E7;padding-top:10px;padding-bottom:10px;border-radius:20px;">
                    <a href="{{ url('pegawai/riwayat_presensi') }}" class="card">
                        <div class="caption">
                            <center>
                                <h6 style="color:white;">Riwayat</h6>
                            </center>
                        </div>
                    </a>
                </div>
                <div class="section-gap-top-15 col-12"
                    style="background:#EB5757;padding-top:10px;padding-bottom:10px;border-radius:20px;"
                    onclick="document.getElementById('form_logout').submit();">
                    <a class="card">
                        <div class="caption">
                            <center>
                                <h6 style="color:white;">Logout</h6>
                            </center>
                        </div>
                    </a>
                </div>
            </div>


            <form action="{{ route('logout') }}" method="POST" id="form_logout">
                @csrf
            </form>

            <div class="short-section modal-msg" style="display:none;" id="modal-unduh">
                <div class="container">
                    <div class="short-wrapper">
                        <center>
                            <h3 style="margin-top:10px;">Unduh SK</h3>
                        </center>
                        <form id="form-unduh-sk" action="#">

                            <div style="margin-left:20px;margin-right:20px;">

                                <p>Masukkan Email :</p>

                                <ul class="default-form-list section-gap-top-15">
                                    <li class="single-form-item-v2">
                                        <input type="email" name="email" id="email">
                                    </li>
                                </ul>

                            </div>

                            <div class="short-btn-group">
                                <button type="submit" class="btn btn-apply"><i
                                        class="fa-solid fa-circle-notch animated faa-spin"
                                        style="font-size: 20px; display: none;margin-right:10px;"
                                        id="loading"></i>Kirim</button>
                        </form>
                        <div class="btn btn-cancel">Tutup</div>
                    </div>

                </div>
            </div>
    </main>

    @include('mobile.partials.js')

    <script>
        var timezon = "";

        $(document).ready(function() {
            getLocation();

            if ("{{ session()->has('error') }}") {
                iziToast.error({
                    title: 'Error',
                    message: "{{ session()->get('error') }}",
                    position: 'topCenter',
                });
            }

            $('#form-unduh-sk').on('submit', function(e) {
                $('#loading').css('display', '');
                e.preventDefault();
                var email = $('#email').val();

                if (email == '') {
                    Swal.fire(
                        'Error',
                        "Isi Email Terlebih dahulu.",
                        'error'
                    );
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
                    },
                    error: function(jqXHR, error, errorThrown) {
                        let resp = jqXHR.responseJSON;
                        Swal.fire(
                            'Error',
                            resp.message,
                            'error'
                        );
                        $('#loading').css('display', 'none');
                    }
                });
            });

        });

        document.querySelector('.btn-cancel').addEventListener('click', function() {
            document.querySelector('.modal-msg').style.display = 'none';
        });

        document.querySelector('#btn-unduh').addEventListener('click', function() {
            document.querySelector('#modal-unduh').style.display = 'block';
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
                        zoneName = 'WIB';

                        switch (timezon) {
                            case 'Asia/Jakarta':
                                zoneName = 'WIB';
                                break;

                            case 'Asia/Pontianak':
                                zoneName = 'WIB';
                                break;

                            case 'Asia/Makassar':
                                zoneName = 'WITA';
                                break;

                            case 'Asia/Jayapura':
                                zoneName = 'WIT';
                                break;

                            default:
                                zoneName = 'WIB';
                                break;
                        }

                        $('#zone-name').css('display', '');
                        $('#zone-name').html(zoneName);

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
                    second: '2-digit'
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
