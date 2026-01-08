<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<style>
    .modal {
        top: 0;
        left: 0;
        z-index: 1050;
        display: none;
        width: 100%;
        height: 100%;
        overflow-x: hidden;
        overflow-y: auto;
        outline: 0;
    }

    .modal-dialog {
        position: relative;
        width: auto;
        margin: 0.5rem;
        pointer-events: none;
        overflow: hidden;
    }

    .modal-content {
        position: relative;
        display: flex;
        flex-direction: column;
        width: 100%;
        pointer-events: auto;
        background-color: #fff;
        background-clip: padding-box;
        border: 1px solid rgba(0, 0, 0, .2);
        border-radius: 0.3rem;
        outline: 0;
    }

    .modal-header {
        display: flex;
        flex-shrink: 0;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1rem;
        border-bottom: 1px solid #dee2e6;
        border-top-left-radius: calc(0.3rem - 1px);
        border-top-right-radius: calc(0.3rem - 1px);
    }

    .modal-body {
        position: relative;
        flex: 1 1 auto;
        padding: 1rem;
    }

    .modal-footer {
        display: flex;
        flex-wrap: wrap;
        flex-shrink: 0;
        align-items: center;
        justify-content: flex-end;
        padding: 0.75rem;
        border-top: 1px solid #dee2e6;
        border-bottom-right-radius: calc(0.3rem - 1px);
        border-bottom-left-radius: calc(0.3rem - 1px);
    }

    .close {
        margin: 0;
        cursor: pointer;
    }

    .myModal {
        position: fixed;
        padding: 1rem;
        height: 100%;
        background: #00000059;
        overflow: hidden;
    }

    .modal-title {
        margin-bottom: 0;
        line-height: 1.5;
        font-size: 1.25rem;
        font-weight: 500;
    }

    @media (min-width: 576px) {
        .modal-dialog {
            max-width: 500px;
            margin: 1.75rem auto;
        }

        .myModal {
            padding: 1.5rem;
            margin-right: 0;
            margin-left: 0;
            border-width: 1px;
            border-top-left-radius: 0.25rem;
            border-top-right-radius: 0.25rem;
        }
    }

    .show.modal,
    .show .modal {
        display: block;
    }

    .overflow-hidden {
        overflow: hidden;
    }

    .a-open-file {
        margin-top: 8px;
        display: inline-block;
        border: 1px solid #9f9d9d;
        padding: 5px 10px;
        border-radius: 2px;
    }
</style>

<body>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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
                                                Laporan Kerja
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

            <div class="section-gap-top-80 ph-15px">

                <div class="between-input-select">

                    <div class="section-gap-top-15"
                        style="background:#42CAB4;padding-top:10px;padding-bottom:10px;border-radius:10px;margin-bottom:20px;width:100%;margin-right:10px;">
                        <a href="{{ url('pegawai/laporan-kerja/tambah') }}" class="card">
                            <div class="caption">
                                <center>
                                    <h6 style="color:white;">Tambah</h6>
                                </center>
                            </div>
                        </a>
                    </div>

                    <div class="section-gap-top-15"
                        style="background:#4271DB;padding-top:10px;padding-bottom:10px;border-radius:10px;margin-bottom:20px;width:100%;">
                        <a href="#" class="card" id="btnCetak">
                            <div class="caption">
                                <center>
                                    <h6 style="color:white;">Cetak Laporan</h6>
                                </center>
                            </div>
                        </a>
                    </div>
                </div>

                <div class="between-input-select" style="margin-bottom:30px;">
                    <select class="between-input-item-select" style="width: 49%;" id="tahun-dropdown">
                        <option value="">Pilih Tahun</option>
                        @for ($i = 2000; $i < date('Y') + 1; $i++)
                            <option value="{{ $i }}">{{ $i }}</option>
                        @endfor
                    </select>
                    <select class="between-input-item-select" style="width: 49%;" id="bulan-dropdown">
                        <option value="">Pilih Bulan</option>
                        <option value="1">Januari</option>
                        <option value="2">Februari</option>
                        <option value="3">Maret</option>
                        <option value="4">April</option>
                        <option value="5">Mei</option>
                        <option value="6">Juni</option>
                        <option value="7">Juli</option>
                        <option value="8">Agustus</option>
                        <option value="9">September</option>
                        <option value="10">Oktober</option>
                        <option value="11">November</option>
                        <option value="12">Desember</option>
                    </select>

                </div>

                <div align="center" style="vertical-align: middle;height:100%;margin-top:150px" id="notfound_data">
                    <img width="230" height="230" src="{{ asset('mobile') }}/assets/images/img_data_notfound2.svg"
                        alt="">
                </div>

                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg"
                    class="shimmer shim-item-type1 section-gap-top-15">
                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">
                <img src="{{ asset('mobile') }}/assets/images/persegipanjang.svg" class="shimmer shim-item-type1">

                <div id="results" style="padding-bottom:20px;">
                </div>

                <div align="center" style="display:none;margin-bottom:40px;" id="loading_more">
                    <i class="fa-solid fa-circle-notch animated faa-spin" style="font-size: 20px"></i>
                </div>
            </div>
        </div>

        <div id="modal-info" class="modal myModal">
            <div class="modal">
                <div class="modal-dialog" style="top: 30%;">
                    <div class="modal-content" style="border-radius:10px">
                        <div class="modal-body"
                            style="max-height: 62vh;overflow: auto;padding-top: 40px;padding-bottom: 40px">
                            <center>
                                <img width="100" src="{{ asset('mobile/assets/images/msg_presensi.svg') }}">
                                <h3 style="margin-top:10px;margin-bottom:20px">Mohon maaf. Fitur ini sedang dalam
                                    pengembangan.</h3>
                                <a href="{{ url('profile') }}"
                                    style="background:#42CAB4;border-radius:10px;width:100%;color:white;padding-left:30px;padding-right:30px;padding-top:10px;padding-bottom:10px;">Tutup</a>
                            </center>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- modal cetak laporan --}}
        <div class="short-section modal-msg" style="display:none;" id="modal-cetak">
            <div class="container">
                <div class="short-wrapper">
                    <center>
                        <h3 style="margin-top:10px;">Cetak Laporan</h3>
                    </center>
                    <form id="form-cetak-laporan" action="#">

                        <div style="margin-left:20px;margin-right:20px;">

                            <div class="between-input-select" style="margin-bottom:30px;margin-top:30px;">
                                <select class="between-input-item-select" style="width: 49%;" name="tahun"
                                    id="tahun">
                                    <option value="">Pilih Tahun</option>
                                    @for ($i = 2000; $i < date('Y') + 1; $i++)
                                        <option value="{{ $i }}">{{ $i }}</option>
                                    @endfor
                                </select>
                                <select class="between-input-item-select" style="width: 49%;" name="bulan"
                                    id="bulan">
                                    <option value="">Pilih Bulan</option>
                                    <option value="1">Januari</option>
                                    <option value="2">Februari</option>
                                    <option value="3">Maret</option>
                                    <option value="4">April</option>
                                    <option value="5">Mei</option>
                                    <option value="6">Juni</option>
                                    <option value="7">Juli</option>
                                    <option value="8">Agustus</option>
                                    <option value="9">September</option>
                                    <option value="10">Oktober</option>
                                    <option value="11">November</option>
                                    <option value="12">Desember</option>
                                </select>
                            </div>

                            <hr>

                            <p style="color:blue;">Mohon masukkan alamat email penerima agar dapat mengirimkan laporan
                                kerja ke tujuan yang dimaksud.</p>

                            <ul class="default-form-list section-gap-top-15">
                                <li class="single-form-item-v2">
                                    <input type="email" name="email" id="email"
                                        placeholder="masukkan email">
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

    <div id="modal-info-laporan-kerja" class="modal myModal" style="display: none">
        <div class="modal overflow-hidden">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header flex"
                        style="border: 0; justify-content: end; margin-left: 1rem; margin-right: 1rem">
                        <span style="font-size: 1.5rem;" class="close"
                            data-modal="modal-info-laporan-kerja">&times;</span>
                    </div>
                    <div class="modal-body" style="max-height: 62vh;overflow: auto">
                        <div class="text-center" style="margin-left: 1rem; margin-right: 1rem;">
                            <svg width="75" height="75" viewBox="0 0 75 75" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_3170_11495)">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M19.043 53.0273H45.4573C47.3402 48.7179 51.2366 45.4894 55.9572 44.5312V10.2535H19.043V53.0273Z"
                                        fill="white" />
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M58.887 72.0702C51.6279 72.0702 45.7034 66.1457 45.7034 58.8866C45.7034 51.6275 51.6279 45.703 58.887 45.703C66.146 45.703 72.0706 51.6275 72.0706 58.8866C72.0706 66.1457 66.146 72.0702 58.887 72.0702ZM42.7737 58.8866C42.7737 67.7637 50.0099 74.9999 58.887 74.9999C67.764 74.9999 75.0002 67.7637 75.0002 58.8866C75.0002 50.0095 67.764 42.7733 58.887 42.7733C50.0099 42.7733 42.7737 50.0095 42.7737 58.8866Z"
                                        fill="#3182CE" />
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M57.4221 58.8866C57.4221 59.6956 58.078 60.3514 58.887 60.3514H63.3707C64.1797 60.3514 64.8355 59.6956 64.8355 58.8866C64.8355 58.0776 64.1797 57.4218 63.3707 57.4218H60.3518V49.919C60.3518 49.11 59.696 48.4541 58.887 48.4541C58.078 48.4541 57.4221 49.11 57.4221 49.919V58.8866Z"
                                        fill="#3182CE" />
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M47.707 58.8866C47.707 59.6956 48.3629 60.3514 49.1719 60.3514H49.1729C49.9819 60.3514 50.6377 59.6956 50.6377 58.8866C50.6377 58.0776 49.9819 57.4218 49.1729 57.4218H49.1719C48.3629 57.4218 47.707 58.0776 47.707 58.8866Z"
                                        fill="#3182CE" />
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M58.887 70.0663C59.696 70.0663 60.3518 69.4105 60.3518 68.6014V68.6004C60.3518 67.7914 59.696 67.1356 58.887 67.1356C58.078 67.1356 57.4221 67.7914 57.4221 68.6004V68.6014C57.4221 69.4105 58.078 70.0663 58.887 70.0663Z"
                                        fill="#3182CE" />
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M67.136 58.8866C67.136 59.6956 67.7918 60.3514 68.6008 60.3514H68.6019C69.4109 60.3514 70.0667 59.6956 70.0667 58.8866C70.0667 58.0776 69.4109 57.4218 68.6019 57.4218H68.6008C67.7918 57.4218 67.136 58.0776 67.136 58.8866Z"
                                        fill="#3182CE" />
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M61.8166 45.6486C62.6256 45.6486 63.2814 44.9927 63.2814 44.1837V7.324C63.2814 3.29236 59.9922 -0.0259132 55.9344 -0.000217438H7.32422C6.51521 -0.000217438 5.85938 0.655613 5.85938 1.46462C5.85938 2.27364 6.51521 2.92947 7.32422 2.92947H55.9396C55.943 2.92947 55.9464 2.92945 55.9499 2.92943C58.3658 2.91249 60.3517 4.89852 60.3517 7.324V44.1837C60.3517 44.9927 61.0075 45.6486 61.8166 45.6486Z"
                                        fill="#3182CE" />
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M11.7186 61.8163C11.7186 65.8615 14.9978 69.1405 19.0428 69.1405H46.6913C47.5003 69.1405 48.1562 68.4847 48.1562 67.6757C48.1562 66.8666 47.5003 66.2108 46.6913 66.2108H24.9028C25.8222 64.9867 26.367 63.4651 26.367 61.8163V60.3516H43.7624C44.5714 60.3516 45.2272 59.6958 45.2272 58.8867C45.2272 58.0777 44.5714 57.4219 43.7624 57.4219H24.9022C24.0932 57.4219 23.4374 58.0777 23.4374 58.8867V61.8163C23.4374 64.2434 21.4699 66.2108 19.0428 66.2108C16.6158 66.2108 14.6483 64.2434 14.6483 61.8163L14.6484 7.32396C14.6484 3.27879 11.3692 -0.000259399 7.32422 -0.000259399C3.27907 -0.000259399 0 3.27882 0 7.32395V10.2535C0 11.0625 0.655833 11.7183 1.46484 11.7183H11.7187L11.7186 61.8163ZM11.7187 8.78865H2.92969V7.32395C2.92969 4.89684 4.8971 2.92942 7.32422 2.92942C9.75122 2.92942 11.7187 4.89686 11.7187 7.32395L11.7187 8.78865Z"
                                        fill="#3182CE" />
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M29.9563 17.3824C29.9563 18.1915 30.6121 18.8473 31.4211 18.8473H49.2188C50.0279 18.8473 50.6837 18.1915 50.6837 17.3824C50.6837 16.5734 50.0279 15.9176 49.2188 15.9176H31.4211C30.6121 15.9176 29.9563 16.5734 29.9563 17.3824Z"
                                        fill="#3182CE" />
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M24.3164 24.5115C24.3164 25.3205 24.9722 25.9763 25.7812 25.9763H49.2187C50.0278 25.9763 50.6836 25.3205 50.6836 24.5115C50.6836 23.7025 50.0278 23.0466 49.2187 23.0466H25.7812C24.9722 23.0466 24.3164 23.7025 24.3164 24.5115Z"
                                        fill="#3182CE" />
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M24.3164 31.6404C24.3164 32.4494 24.9722 33.1052 25.7812 33.1052H49.2187C50.0278 33.1052 50.6836 32.4494 50.6836 31.6404C50.6836 30.8314 50.0278 30.1755 49.2187 30.1755H25.7812C24.9722 30.1755 24.3164 30.8314 24.3164 31.6404Z"
                                        fill="#3182CE" />
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M29.9563 38.7693C29.9563 39.5783 30.6121 40.2341 31.4211 40.2341H49.2188C50.0279 40.2341 50.6837 39.5783 50.6837 38.7693C50.6837 37.9603 50.0279 37.3044 49.2188 37.3044H31.4211C30.6121 37.3044 29.9563 37.9603 29.9563 38.7693Z"
                                        fill="#3182CE" />
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                        d="M24.3164 45.8983C24.3164 46.7073 24.9722 47.3632 25.7812 47.3632H42.041C42.85 47.3632 43.5059 46.7073 43.5059 45.8983C43.5059 45.0893 42.85 44.4335 42.041 44.4335H25.7812C24.9722 44.4335 24.3164 45.0893 24.3164 45.8983Z"
                                        fill="#3182CE" />
                                </g>
                                <defs>
                                    <clipPath id="clip0_3170_11495">
                                        <rect width="75" height="75" fill="white" />
                                    </clipPath>
                                </defs>
                            </svg>

                            <p style="font-size: 16px; font-weight: 700; margin-top: 10px">Pemberitahuan!!</p>
                            <p style="margin-bottom: 20px">Pengisian laporan kinerja di Pusaka hanya berlaku hingga
                                Desember 2023. Selanjutnya,
                                pengisian Laporan Kinerja menggunakan aplikasi E-Kinerja BKN. Terima kasih.</p>
                            <button class="btn close-btn" data-modal="modal-info-laporan-kerja"
                                style="background: rgba(43, 163, 143, 1); font-size: 12px; color: white">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('mobile.partials.js')

    @include('mobile.page.profile.js')

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        var page = 1;
        var bulan = "";
        var tahun = "";

        load(page, bulan, tahun);

        /**
         * Funtion to load more data
         */
        function load_more() {
            page++;
            load(page, bulan, tahun);
        }

        /**
         * Funtion to send ajax method get to get data , response append to id results
         *
         * @param {number} page
         * @param {string} search
         */
        function load(page, bulan, tahun) {
            $.ajax({
                    url: "{{ route('pegawai.data_laporan_kerja') }}" + "?page=" + page + bulan + tahun,
                    type: "get",
                    datatype: "html",
                    beforeSend: function() {
                        if (page == 1) {
                            document.getElementById("notfound_data").style.display = "none";
                            $('.shimmer').show();
                        }
                    }
                })
                .done(function(data) {
                    if (page == 1) {
                        $("#results").html("");
                    }

                    $('.shimmer').hide();

                    if (data['jumlah'] > 0) {
                        $("#results").append(data['html']);
                    } else {
                        document.getElementById("notfound_data").style.display = "block";
                    }
                })
                .fail(function(jqXHR, ajaxOptions, thrownError) {
                    if (page == 1) {
                        document.getElementById("notfound_data").style.display = "block";
                        $('.shimmer').hide();
                        $('#loading_more').hide();
                    }
                    alert('No response from server');
                });
        }


        $(document).ready(function() {
            $('#form-cetak-laporan').on('submit', function(e) {
                $('#loading').css('display', '');
                e.preventDefault();
                var bulan = $('#bulan').val();
                var tahun = $('#tahun').val();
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
                    url: "{{ route('pegawai.cetak_laporan_kerja') }}",
                    data: {
                        email: email,
                        bulan: bulan,
                        tahun: tahun
                    },
                    success: function(msg) {
                        document.querySelector('.modal-msg').style.display = 'none';
                        Swal.fire(
                            'Sukses',
                            'Laporan Kerja berhasil dikirim ke email.',
                            'success'
                        );
                        $('#loading').css('display', 'none');
                    },
                    error: function(jqXHR, error, errorThrown) {
                        let errMessage = 'Terjadi Kesalahan , Silahkan Coba Lagi!';
                        let errResp = jqXHR.responseJSON;

                        if (errResp.message) {
                            errMessage = errResp.message;
                        }

                        Swal.fire(
                            'Error',
                            errMessage,
                            'error'
                        );
                        $('#loading').css('display', 'none');
                    }
                });
            });

            $('#tahun-dropdown').on('change', function() {
                $("#results").html("");

                if (this.value != "") {
                    tahun = "&tahun=" + this.value;
                } else {
                    tahun = "";
                }

                page = 1;
                load(page, bulan, tahun);
            });


            $('#bulan-dropdown').on('change', function() {
                $("#results").html("");

                if (this.value != "") {
                    bulan = "&bulan=" + this.value;
                } else {
                    bulan = "";
                }

                page = 1;
                load(page, bulan, tahun);
            });

        });

        // In your Javascript (external .js resource or <script> tag)
        $(document).ready(function() {
            $('.between-input-item-select').select2();

            open_modal(null, null, '#modal-info-laporan-kerja')
            console.log('landing here');
        });

        document.querySelector('.btn-cancel').addEventListener('click', function() {
            document.querySelector('.modal-msg').style.display = 'none';
        })

        document.querySelector('#btnCetak').addEventListener('click', function() {
            document.querySelector('#modal-cetak').style.display = 'block';
        })

        @if (Session::get('success'))
            notification_success("{{ Session::get('success') }}")
        @endif

        @if (Session::get('error'))
            notification_error("{{ Session::get('error') }}")
        @endif
    </script>
</body>

</html>
