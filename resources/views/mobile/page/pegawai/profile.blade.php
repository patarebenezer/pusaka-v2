<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')


<body>

    <main class="main-wrapper">

        <div class="container">


            <!-- ...:::Start Navbar Section:::... -->
            <div class="header-section ph-15px navbar-top-white"
                style="background: linear-gradient(180deg, #6370E7 0%, #41D8BF 90%);border-bottom-right-radius: 15px;border-bottom-left-radius: 15px;padding-bottom:20px;height:130px;">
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
                                                profile
                                            </a>
                                        </div>
                                    </div>
                                </li>
                                <li class="list-item section-content">
                                    <ul class="list-child">
                                        <li class="list-item">
                                            <span
                                                style="font-size:10px;padding:10px;background:#3FE3C8;color:#FFFFFF;border-radius:20px;"
                                                id="btn-perbarui">
                                                Perbaharui Data
                                            </span>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <center>
                        <img src="{{ asset('mobile/assets/images/avatar.svg') }}"
                            style="margin-top:20px;width:100px;border:3px solid #6370E7;border-radius:50%;">
                    </center>
                    <!-- End Navbar Area -->
                </div>



            </div>
            <!-- ...:::End Navbar Section:::... -->

            <div class="section-gap-top-180 ph-15px">

                <center>
                    <h3>{{ $dataProfile != null ? $dataProfile->NAMA : '-' }}</h3>
                </center>
                <hr>
                <ul class="default-form-list">
                    <li class="single-form-item">
                        <span style="font-size: 14px;font-weight:700;">NIP :<span>
                    </li>
                </ul>

                <ul class="default-form-list section-gap-top-15">
                    <li class="single-form-item-v2">
                        <input type="text" value="{{ $dataProfile != null ? $dataProfile->NIP_BARU : '-' }}"
                            readonly>
                    </li>
                </ul>

                <ul class="default-form-list">
                    <li class="single-form-item">
                        <span style="font-size: 14px;font-weight:700;">Nama :<span>
                    </li>
                </ul>

                <ul class="default-form-list section-gap-top-15">
                    <li class="single-form-item-v2">
                        <input type="text" value="{{ $dataProfile != null ? $dataProfile->NAMA : '-' }}" readonly>
                    </li>
                </ul>

                <ul class="default-form-list">
                    <li class="single-form-item">
                        <span style="font-size: 14px;font-weight:700;">Email :<span>
                    </li>
                </ul>

                <ul class="default-form-list section-gap-top-15">
                    <li class="single-form-item-v2">
                        <input type="text"
                            value="{{ $dataProfile != null && $dataProfile->EMAIL != '' ? $dataProfile->EMAIL : '-' }}"
                            readonly>
                    </li>
                </ul>

                <ul class="default-form-list">
                    <li class="single-form-item">
                        <span style="font-size: 14px;font-weight:700;">Nomor HP :<span>
                    </li>
                </ul>

                <ul class="default-form-list section-gap-top-15">
                    <li class="single-form-item-v2">
                        <input type="text"
                            value="{{ $dataProfile != null && $dataProfile->NO_HP != '' ? $dataProfile->NO_HP : '-' }}"
                            readonly>
                    </li>
                </ul>

                <ul class="default-form-list">
                    <li class="single-form-item">
                        <span style="font-size: 14px;font-weight:700;">Tanggal Lahir:<span>
                    </li>
                </ul>

                <ul class="default-form-list section-gap-top-15">
                    <li class="single-form-item-v2">
                        <input type="text"
                            value="{{ $dataProfile != null ? date('d M Y', strtotime($dataProfile->TANGGAL_LAHIR)) : '-' }}"
                            readonly>
                    </li>
                </ul>

                <ul class="default-form-list">
                    <li class="single-form-item">
                        <span style="font-size: 14px;font-weight:700;">Tempat Lahir :<span>
                    </li>
                </ul>

                <ul class="default-form-list section-gap-top-15">
                    <li class="single-form-item-v2">
                        <input type="text" value="{{ $dataProfile != null ? $dataProfile->TEMPAT_LAHIR : '-' }}"
                            readonly>
                    </li>
                </ul>


                <ul class="default-form-list">
                    <li class="single-form-item">
                        <span style="font-size: 14px;font-weight:700;">Agama :<span>
                    </li>
                </ul>

                <ul class="default-form-list section-gap-top-15">
                    <li class="single-form-item-v2">
                        <input type="text" value="{{ $dataProfile != null ? $dataProfile->AGAMA : '-' }}" readonly>
                    </li>
                </ul>

                <ul class="default-form-list">
                    <li class="single-form-item">
                        <span style="font-size: 14px;font-weight:700;">Pendidikan :<span>
                    </li>
                </ul>

                <ul class="default-form-list section-gap-top-15">
                    <li class="single-form-item-v2">
                        <input type="text" value="{{ $dataProfile != null ? $dataProfile->PENDIDIKAN : '-' }}"
                            readonly>
                    </li>
                </ul>


                <ul class="default-form-list">
                    <li class="single-form-item">
                        <span style="font-size: 14px;font-weight:700;">Level Jabatan :<span>
                    </li>
                </ul>

                <ul class="default-form-list section-gap-top-15">
                    <li class="single-form-item-v2">
                        <input type="text" value="{{ $dataProfile != null ? $dataProfile->LEVEL_JABATAN : '-' }}"
                            readonly>
                    </li>
                </ul>

                <ul class="default-form-list">
                    <li class="single-form-item">
                        <span style="font-size: 14px;font-weight:700;">Pangkat :<span>
                    </li>
                </ul>

                <ul class="default-form-list section-gap-top-15">
                    <li class="single-form-item-v2">
                        <input type="text" value="{{ $dataProfile != null ? $dataProfile->PANGKAT : '-' }}"
                            readonly>
                    </li>
                </ul>

                <ul class="default-form-list">
                    <li class="single-form-item">
                        <span style="font-size: 14px;font-weight:700;">Golongan Ruang :<span>
                    </li>
                </ul>

                <ul class="default-form-list section-gap-top-15">
                    <li class="single-form-item-v2">
                        <input type="text" value="{{ $dataProfile != null ? $dataProfile->GOL_RUANG : '-' }}"
                            readonly>
                    </li>
                </ul>
            </div>

        </div>

        <div class="short-section">
            <div class="container">
                <div class="short-wrapper">

                    <center>
                        <img width="100" src="{{ asset('mobile/assets/images/msg_presensi.svg') }}">
                        <h3 style="margin-top:10px;">Untuk pemutahiran data mandiri lakukan di <a
                                href="https://simpeg5.kemenag.go.id/">https://simpeg5.kemenag.go.id/</a></h3>
                        <div id="btn-cancel"
                            style="margin-top:20px;padding:20px;background:#42CAB4;color:#FFFFFF;border-radius:20px;margin-right:20px;margin-left:20px;">
                            Tutup</div>
                    </center>
                </div>
            </div>
        </div>

    </main>



    <script>
        document.querySelector('#btn-perbarui').addEventListener('click', function() {
            document.querySelector('.short-section').style.display = 'block'
        })

        document.querySelector('#btn-cancel').addEventListener('click', function() {
            document.querySelector('.short-section').style.display = 'none'
        })
    </script>

    @include('mobile.partials.js')

</body>

</html>
