<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<body>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    {{-- <link rel="stylesheet" href="//code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css"> --}}
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.min.css"
        integrity="sha512-f0tzWhCwVFS3WeYaofoLWkTP62ObhewQ1EZn65oSYDZUg1+CyywGKkWzm8BxaJj5HGKI72PnMH9jYyIFz+GH7g=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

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

        .-mb-1 {
            margin-bottom: -10px;
        }

        .-mb-2 {
            margin-bottom: -20px;
        }

        .-mb-3 {
            margin-bottom: -30px;
        }

        .mt-1 {
            margin-top: 10px;
        }

        .mt-2 {
            margin-top: 20px;
        }

        .mt-3 {
            margin-top: 30px;
        }

        .-mt-1 {
            margin-top: -10px;
        }

        .-mt-2 {
            margin-top: -20px;
        }

        .-mt-3 {
            margin-top: -30px;
        }

        .my-1 {
            margin-top: 10px;
            margin-bottom: 10px;
        }

        .my-2 {
            margin-top: 20px;
            margin-bottom: 20px;
        }

        .my-3 {
            margin-top: 30px;
            margin-bottom: 30px;
        }

        .pb-1 {
            padding-bottom: 10px;
        }

        .pb-2 {
            padding-bottom: 20px;
        }

        .pb-3 {
            padding-bottom: 30px;
        }

        .pb-4 {
            padding-bottom: 40px;
        }

        .pb-5 {
            padding-bottom: 50px;
        }

        .pt-1 {
            padding-top: 10px;
        }

        .pt-2 {
            padding-top: 20px;
        }

        .pt-3 {
            padding-top: 30px;
        }

        .float-right {
            float: right;
        }

        .float-left {
            float: left;
        }

        .left_container {
            width: 10%;
            display: flex;
            justify-content: center;
        }

        .right_container {
            width: 90%;
            display: flex;
        }

        .StepProgress {
            position: relative;
            padding-left: 45px;
            list-style: none;
            top: 20px;
        }

        .StepProgress::before {
            display: inline-block;
            content: '';
            position: absolute;
            top: 0;
            left: 15px;
            width: 10px;
            height: 100%;
            border-left: 2px dashed #D9D9D9;
        }

        .StepProgress-item {
            position: relative;
            counter-increment: list;
        }

        .StepProgress-item:not(:last-child) {
            padding-bottom: 30px;
        }

        .StepProgress-item::before {
            display: inline-block;
            content: '';
            position: absolute;
            left: -30px;
            height: 100%;
            width: 10px;
        }

        .StepProgress-item::after {
            content: '';
            display: inline-block;
            position: absolute;
            top: 0;
            left: -37px;
            width: 15px;
            height: 15px;
            border: 0px solid;
            border-radius: 50%;
            background-color: #D9D9D9;
        }

        .StepProgress-item.is-done::before {
            border-left: 2px dashed #E9539B;
        }

        .StepProgress-item.is-done::after {
            text-align: center;
            height: 15px;
            width: 15px;
            border: 0px;
            background: linear-gradient(to right, #E9539B, #E95355);
        }

        .StepProgress-item.current::before {
            border-left: 2px dashed #E9539B;
        }

        .StepProgress-item.current::after {
            text-align: center;
            height: 15px;
            width: 15px;
            border: 0px;
            background: linear-gradient(to right, #E9539B, #E95355);
        }

        .StepProgress strong {
            display: block;
        }

        .button-linear {
            background: linear-gradient(to right, #E9539B, #E95355);
            color: white;
            border-radius: 12px !important;
        }

        .button-success {
            background: #42CAB4;
            color: white;
            border-radius: 12px !important;
            width: 100%;
            height: 48px;
        }

        .button-secondary {
            background: #D9D9D9;
            color: #575B82;
            border-radius: 12px !important;
        }

        .button-danger {
            background: #E51014;
            color: white;
            border-radius: 12px !important;
            width: 100%;
            height: 48px;
        }

        .button-outline-primary {
            border: 2px solid #6370E7;
            color: #6370E7;
            width: 100%;
            border-radius: 12px !important;
            height: 48px;
        }

        .button-outline-dark {
            border-style: solid;
            border-width: 1px;
            border-color: #D9D9D9;
            color: #D9D9D9;
            border-radius: 12px !important;
        }

        div[data-acc-content] {
            display: none;
        }

        .select2-container {
            margin-top: 10px;
        }

        .select2-container--default .select2-selection--single {
            border-radius: 12px;
        }

        .select2 {
            width: 100% !important;
        }

        .input-group {
            display: flex;
        }

        .default-form-list {
            display: flex;
        }

        .container-padding {
            padding-left: 30px;
            padding-right: 30px;
        }

        .short-wrapper {
            padding: 30px 0px 30px 0px;
        }

        /* The Modal (background) */
        .modal {
            display: none;
            /* Hidden by default */
            position: fixed;
            /* Stay in place */
            z-index: 999;
            /* Sit on top */
            padding-top: 50%;
            /* Location of the box */
            left: 0;
            top: 0;
            width: 100%;
            /* Full width */
            height: 100%;
            /* Full height */
            overflow: auto;
            /* Enable scroll if needed */
            background-color: rgb(0, 0, 0);
            /* Fallback color */
            background-color: rgba(0, 0, 0, 0.4);
            /* Black w/ opacity */
        }

        /* Modal Content */
        .modal-content {
            background-color: #fefefe;
            margin: auto;
            border: 1px solid #888;
            width: 80%;
            border-radius: 6px
        }

        .modal-header {
            padding: 1rem 1rem;
            border-bottom: 1px solid #dee2e6;
        }

        .modal-body {
            padding: 1rem 1rem;
        }

        .error {
            border-color: red;
        }
    </style>

    <main class="main-wrapper">

        <div class="container">

            <!-- ...:::Start Navbar Section:::... -->
            <div class="header-section ph-15px navbar-top-white"
                style="background-image: url('{{ asset('mobile/assets/images/header_menu_nikah.png') }}'); background-size: cover; height: 145px;">
                <div class="container" style="padding-top: 70px;">
                    <!-- Start Navbar Area -->
                    <div class="header-area">
                        <div class="header-top-area header-top-area--style-1">
                            <ul class="event-list">
                                <li>
                                    <div class="login-wrapper">
                                        <div class="section-content">
                                            <a href="{{ route('public.keagamaan') }}" style="color: white">
                                                <svg width="18" height="16" viewBox="0 0 18 16">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="white" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                Form Daftar Nikah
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

            <div class="section-gap-top-170 ph-15px">
                <input type="hidden" id="total_error" value="0">
                <input type="hidden" id="nik_suami_code" value="0">
                <input type="hidden" id="nik_istri_code" value="0">

                <form id="form">
                    @csrf

                    <div class="list-group pb-3">

                        <ul class="StepProgress">
                            <li class="StepProgress-item current">
                                <!-- Step 1 -->
                                <div class="list-group-item py-3" data-acc-step>
                                    <button type="button"
                                        class="btn btn--block btn--radius btn--size-xlarge button-linear text-center"
                                        style="width:100%; height: 48px; margin-top:-15px"
                                        id="btn_1">Jadwal</button>
                                    <div data-acc-content>
                                        <div class="my-1">
                                            <h4 class="mb-1">
                                                Lokasi Kua & Jadwal Nikah</h4>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Provinsi:</label>
                                                <select name="id_provinsi"
                                                    class="form-control between-input-item-select"
                                                    style="margin-top: 10px" id="provinsi">
                                                    <option value="">Pilih Provinsi</option>
                                                    @foreach ($dataProvinsi as $item)
                                                        <option value="{{ $item->ID }}">
                                                            {{ $item->Name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Kabupaten / Kota:</label>
                                                <select name="id_kabkot" class="form-control between-input-item-select"
                                                    style="margin-top: 10px" id="kabupaten_kota">
                                                    <option value="">Pilih Kabupaten / Kota</option>
                                                </select>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Kecamatan:</label>
                                                <select name="id_kecamatan"
                                                    class="form-control between-input-item-select"
                                                    style="margin-top: 10px" id="kecamatan">
                                                    <option value="">Pilih Kecamatan</option>
                                                </select>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> KUA:</label>
                                                <select name="id_kua" class="form-control between-input-item-select"
                                                    style="margin-top: 10px" id="kua">
                                                    <option value="">Pilih KUA</option>
                                                </select>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Nikah Di:</label>
                                                <select name="nikah_di" class="form-control between-input-item-select"
                                                    style="margin-top: 10px" id="nikah_di">
                                                    <option value="">Pilih Lokasi</option>
                                                    @foreach ($dataTempatNikah as $item)
                                                        <option value="{{ $item->ID }}">
                                                            {{ $item->Name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Tanggal Akad:</label>
                                                <input type="text" class="form-control mt-1 date-disabled-past"
                                                    name="tgl_akad" id="tanggal_akad" placeholder="Tanggal Akad">
                                            </div>
                                            <div class="mt-2 pb-3">
                                                <p class="mb-1"><span style="color: red">*</span>Lengkapi form diatas,
                                                    lalu lanjut
                                                    form berikutnya</p>
                                                <p>Note: Pemilihan Jam Akad dilakukan pada saat pemeriksaan di KUA,
                                                    karena terkait penjadwalan dan kondisi jumlah penghulu di KUA
                                                    masing-masing.</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="StepProgress-item">
                                <!-- Step 2 -->
                                <div class="list-group-item py-3" data-acc-step>
                                    <button type="button"
                                        class="btn btn--block btn--radius btn--size-xlarge button-secondary text-center"
                                        style="width:100%; height: 48px; margin-top:-15px"
                                        id="btn_2">Lokasi</button>
                                    <div data-acc-content>
                                        <div class="my-1">
                                            <h4 class="mb-1">
                                                Lokasi Akad</h4>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Desa/Kelurahan/Wali
                                                    Negeri:</label>
                                                <select name="id_desa" class="form-control between-input-item-select"
                                                    style="margin-top: 10px" id="kelurahan">
                                                    <option value="">Pilih Desa/Kelurahan/Wali Negeri</option>
                                                </select>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Alamat Lokasi Akad:</label>
                                                <textarea name="lokasi_akad" id="alamat_akad" rows="5" class="form-control mt-1"
                                                    placeholder="Alamat Lokasi Akad"></textarea>
                                            </div>
                                            <div class="mt-2 pb-3">
                                                <p><span style="color: red">*</span>Lengkapi form diatas,
                                                    lalu lanjut
                                                    form berikutnya</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="StepProgress-item">
                                <!-- Step 3 -->
                                <div class="list-group-item py-3" data-acc-step>
                                    <button type="button"
                                        class="btn btn--block btn--radius btn--size-xlarge button-secondary text-center"
                                        style="width:100%; height: 48px; margin-top:-15px" id="btn_3">Calon
                                        Suami</button>
                                    <div data-acc-content>
                                        <div class="my-1">
                                            {{-- Data Suami --}}
                                            <h4 class="mb-1">
                                                Suami</h4>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Warga Negara:</label>
                                                <select name="wnsuami" class="form-control between-input-item-select"
                                                    style="margin-top: 10px" id="wn_suami">
                                                    <option value="">Pilih Warga Negara</option>
                                                    @foreach ($dataWargaNegara as $item)
                                                        <option value="{{ $item->ID }}">
                                                            {{ $item->Name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group mb-2" id="div_negara_asal_suami">
                                                <label><span style="color: red">*</span> Negara Asal:</label>
                                                <input type="text" class="form-control mt-1"
                                                    id="negara_asal_suami" name="negaraasalsuami"
                                                    placeholder="Negara Asal">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> NIK:</label>
                                                <div class="input-group mt-1">
                                                    <input type="number" class="form-control" id="nik_suami"
                                                        name="niksuami" placeholder="NIK">
                                                    <button type="button"
                                                        class="btn btn--block btn--radius btn--size-xlarge button-linear text-center"
                                                        style="height: 48px" id="cek_nik_suami">Cek NIK</button>
                                                </div>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Nama Suami:</label>
                                                <input type="text" class="form-control mt-1" id="nama_suami"
                                                    name="nama_suami" placeholder="Nama Suami">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Tempat Lahir:</label>
                                                <input type="text" class="form-control mt-1"
                                                    id="tempat_lahir_suami" name="tempat_lahir_suami"
                                                    placeholder="Tempat Lahir Suami">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Tanggal Lahir:</label>
                                                <input type="text" class="form-control mt-1 date"
                                                    id="tanggal_lahir_suami" name="tgl_lahir_suami"
                                                    placeholder="Tanggal Lahir Suami">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Umur:</label>
                                                <input type="number" class="form-control mt-1" id="umur_suami"
                                                    name="umur_suami" placeholder="Umur Suami" readonly>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Status Nikah:</label>
                                                <select name="statussuami"
                                                    class="form-control between-input-item-select"
                                                    style="margin-top: 10px" id="status_nikah_suami">
                                                    <option value="">Pilih Status Nikah</option>
                                                    @foreach ($dataStatusNikah as $item)
                                                        <option value="{{ $item->ID }}">
                                                            {{ $item->Name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Agama:</label>
                                                <select name="agamasuami"
                                                    class="form-control between-input-item-select"
                                                    style="margin-top: 10px" id="agama_suami">
                                                    <option value="">Pilih Agama</option>
                                                    @foreach ($dataAgama as $item)
                                                        <option value="{{ $item->ID }}">
                                                            {{ $item->Name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Pendidikan:</label>
                                                <select name="pendidikansuami"
                                                    class="form-control between-input-item-select"
                                                    style="margin-top: 10px" id="pendidikan_suami">
                                                    <option value="">Pilih Pendidikan</option>
                                                    @foreach ($dataPendidikan as $item)
                                                        <option value="{{ $item->ID }}">
                                                            {{ $item->Name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Pekerjaan:</label>
                                                <select name="pekerjaansuami"
                                                    class="form-control between-input-item-select"
                                                    style="margin-top: 10px" id="pekerjaan_suami">
                                                    <option value="">Pilih Pekerjaan</option>
                                                    @foreach ($dataPekerjaan as $item)
                                                        <option value="{{ $item->ID }}">
                                                            {{ $item->Name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label>Pekerjaan Lainnya:</label>
                                                <input type="text" class="form-control mt-1"
                                                    id="pekerjaan_lainnya_suami" name="pekerjaan_lainnya_suami"
                                                    placeholder="Pekerjaan Lainnya">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label>No Hp:</label>
                                                <input type="number" class="form-control mt-1" id="no_hp_suami"
                                                    name="no_suami" placeholder="No HP Suami">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label>Email:</label>
                                                <input type="email" class="form-control mt-1" id="email_suami"
                                                    name="emailsuami" placeholder="Email Suami">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label>Alamat:</label>
                                                <textarea name="alamatsuami" id="alamat_suami" class="form-control" rows="5" placeholder="Alamat Suami"></textarea>
                                            </div>

                                            {{-- Ayah Suami --}}
                                            <h4 class="mb-1">
                                                Ayah Suami</h4>
                                            <div class="form-group mb-2">
                                                <ul class="default-form-list" style="margin-bottom:10px;">
                                                    <li>
                                                        <input type="checkbox" style="margin-right: 10px"
                                                            name="meninggal_ayah_suami" id="checkbox_ayah_suami">
                                                        <label for="aggrement">Jika Meninggal / Tidak Di
                                                            Ketahui</label><br>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div id="div_ayah_suami">
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> NIK:</label>
                                                    <input name="nikayahsuami" id="nik_ayah_suami"
                                                        class="form-control" rows="5"
                                                        placeholder="NIK Ayah Suami" />
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Warga Negara:</label>
                                                    <select name="wn_ayahsu"
                                                        class="form-control between-input-item-select"
                                                        style="margin-top: 10px" id="wn_ayah_suami">
                                                        <option value="">Pilih Warga Negara</option>
                                                        @foreach ($dataWargaNegara as $item)
                                                            <option value="{{ $item->ID }}">
                                                                {{ $item->Name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Negara Asal:</label>
                                                    <input type="text" class="form-control mt-1"
                                                        id="negara_asal_ayah_suami" name="negaraasalayahsuami"
                                                        placeholder="Negara Asal">
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Nama:</label>
                                                    <input type="text" class="form-control mt-1"
                                                        id="nama_ayah_suami" name="namaayahsuami"
                                                        placeholder="Nama Ayah Suami">
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Tempat Lahir:</label>
                                                    <input type="text" class="form-control mt-1"
                                                        id="tempat_lahir_ayah_suami" name="tempat_lahir_ayahsuami"
                                                        placeholder="Tempat Lahir Ayah Suami">
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Tanggal Lahir:</label>
                                                    <input type="text" class="form-control mt-1 date"
                                                        id="tanggal_lahir_ayah_suami" name="tgl_lahir_ayahsuami"
                                                        placeholder="Tanggal Lahir Ayah Suami">
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Agama:</label>
                                                    <select name="agama_ayah_suami"
                                                        class="form-control between-input-item-select"
                                                        style="margin-top: 10px" id="agama_ayahsuami">
                                                        <option value="">Pilih Agama</option>
                                                        @foreach ($dataAgama as $item)
                                                            <option value="{{ $item->ID }}">
                                                                {{ $item->Name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Pekerjaan:</label>
                                                    <select name="pekerjaan_ayahsuami"
                                                        class="form-control between-input-item-select"
                                                        style="margin-top: 10px" id="pekerjaan_ayah_suami">
                                                        <option value="">Pilih Pekerjaan</option>
                                                        @foreach ($dataPekerjaan as $item)
                                                            <option value="{{ $item->ID }}">
                                                                {{ $item->Name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label>Pekerjaan Lainnya:</label>
                                                    <input type="text" class="form-control mt-1"
                                                        id="pekerjaan_lainnya_ayah_suami"
                                                        name="pekerjaan_lainnya_ayahsuami"
                                                        placeholder="Pekerjaan Lainnya">
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label>Alamat:</label>
                                                    <textarea name="alamat_ayahsuami" id="alamat_ayah_suami" class="form-control" rows="5"
                                                        placeholder="Alamat Ayah Suami"></textarea>
                                                </div>
                                            </div>

                                            {{-- Ibu Suami --}}
                                            <h4 class="mb-1">
                                                Ibu Suami</h4>
                                            <div class="form-group mb-2">
                                                <ul class="default-form-list" style="margin-bottom:10px;">
                                                    <li>
                                                        <input type="checkbox" style="margin-right: 10px"
                                                            name="meninggal_ibu_suami" id="checkbox_ibu_suami">
                                                        <label for="aggrement">Jika Meninggal / Tidak Di
                                                            Ketahui</label><br>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div id="div_ibu_suami">
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> NIK:</label>
                                                    <input name="nikibusuami" id="nik_ibu_suami" class="form-control"
                                                        rows="5" placeholder="NIK Ibu Suami" />
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Warga Negara:</label>
                                                    <select name="wn_ibusu"
                                                        class="form-control between-input-item-select"
                                                        style="margin-top: 10px" id="wn_ibu_suami">
                                                        <option value="">Pilih Warga Negara</option>
                                                        @foreach ($dataWargaNegara as $item)
                                                            <option value="{{ $item->ID }}">
                                                                {{ $item->Name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Negara Asal:</label>
                                                    <input type="text" class="form-control mt-1"
                                                        id="negara_asal_ibu_suami" name="negaraasalibusuami"
                                                        placeholder="Negara Asal">
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Nama:</label>
                                                    <input type="text" class="form-control mt-1"
                                                        id="nama_ibu_suami" name="namaibusuami"
                                                        placeholder="Nama Ibu Suami">
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Tempat Lahir:</label>
                                                    <input type="text" class="form-control mt-1"
                                                        id="tempat_lahir_ibu_suami" name="tempat_lahir_ibusuami"
                                                        placeholder="Tempat Lahir Ibu Suami">
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Tanggal Lahir:</label>
                                                    <input type="text" class="form-control mt-1 date"
                                                        id="tanggal_lahir_ibu_suami" name="tgl_lahir_ibusuami"
                                                        placeholder="Tanggal Lahir Ibu Suami">
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Agama:</label>
                                                    <select name="agama_ibusuami"
                                                        class="form-control between-input-item-select"
                                                        style="margin-top: 10px" id="agama_ibu_suami">
                                                        <option value="">Pilih Agama</option>
                                                        @foreach ($dataAgama as $item)
                                                            <option value="{{ $item->ID }}">
                                                                {{ $item->Name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Pekerjaan:</label>
                                                    <select name="pekerjaan_ibusuami"
                                                        class="form-control between-input-item-select"
                                                        style="margin-top: 10px" id="pekerjaan_ibu_suami">
                                                        <option value="">Pilih Pekerjaan</option>
                                                        @foreach ($dataPekerjaan as $item)
                                                            <option value="{{ $item->ID }}">
                                                                {{ $item->Name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label>Pekerjaan Lainnya:</label>
                                                    <input type="text" class="form-control mt-1"
                                                        id="pekerjaan_lainnya_ibu_suami"
                                                        name="pekerjaan_lainnya_ibusuami"
                                                        placeholder="Pekerjaan Lainnya">
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label>Alamat:</label>
                                                    <textarea name="alamat_ibusuami" id="alamat_ibu_suami" class="form-control" rows="5"
                                                        placeholder="Alamat Ibu Suami"></textarea>
                                                </div>
                                            </div>
                                            <div class="mt-2 pb-3">
                                                <p><span style="color: red">*</span>Lengkapi form diatas,
                                                    lalu lanjut
                                                    form berikutnya</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="StepProgress-item">
                                <!-- Step 4 -->
                                <div class="list-group-item py-3" data-acc-step>
                                    <button type="button"
                                        class="btn btn--block btn--radius btn--size-xlarge button-secondary text-center"
                                        style="width:100%; height: 48px; margin-top:-15px" id="btn_4">Calon
                                        Istri</button>
                                    <div data-acc-content>
                                        <div class="my-1">
                                            {{-- Data Istri --}}
                                            <h4 class="mb-1">
                                                Istri</h4>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Warga Negara:</label>
                                                <select name="wnistri" class="form-control between-input-item-select"
                                                    style="margin-top: 10px" id="wn_istri">
                                                    <option value="">Pilih Warga Negara</option>
                                                    @foreach ($dataWargaNegara as $item)
                                                        <option value="{{ $item->ID }}">
                                                            {{ $item->Name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group mb-2" id="div_negara_asal_istri">
                                                <label><span style="color: red">*</span> Negara Asal:</label>
                                                <input type="text" class="form-control mt-1"
                                                    id="negara_asal_istri" name="negaraasalistri"
                                                    placeholder="Negara Asal">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> NIK:</label>
                                                <div class="input-group mt-1">
                                                    <input type="number" class="form-control" id="nik_istri"
                                                        name="nikistri" placeholder="NIK">
                                                    <button type="button"
                                                        class="btn btn--block btn--radius btn--size-xlarge button-linear text-center"
                                                        style="height: 48px" id="cek_nik_istri">Cek NIK</button>
                                                </div>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Nama istri:</label>
                                                <input type="text" class="form-control mt-1" id="nama_istri"
                                                    name="nama_istri" placeholder="Nama Istri">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Tempat Lahir:</label>
                                                <input type="text" class="form-control mt-1"
                                                    id="tempat_lahir_istri" name="tempat_lahir_istri"
                                                    placeholder="Tempat Lahir Istri">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Tanggal Lahir:</label>
                                                <input type="text" class="form-control mt-1 date"
                                                    id="tanggal_lahir_istri" name="tgl_lahir_istri"
                                                    placeholder="Tanggal Lahir Istri">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Umur:</label>
                                                <input type="number" class="form-control mt-1" id="umur_istri"
                                                    name="umur_istri" placeholder="Umur Istri" readonly>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Status Nikah:</label>
                                                <select name="statusistri"
                                                    class="form-control between-input-item-select"
                                                    style="margin-top: 10px" id="status_nikah_istri">
                                                    <option value="">Pilih Status Nikah</option>
                                                    @foreach ($dataStatusNikah as $item)
                                                        <option value="{{ $item->ID }}">
                                                            {{ $item->Name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Agama:</label>
                                                <select name="agamaistri"
                                                    class="form-control between-input-item-select"
                                                    style="margin-top: 10px" id="agama_istri">
                                                    <option value="">Pilih Agama</option>
                                                    @foreach ($dataAgama as $item)
                                                        <option value="{{ $item->ID }}">
                                                            {{ $item->Name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Pendidikan:</label>
                                                <select name="pendidikanistri"
                                                    class="form-control between-input-item-select"
                                                    style="margin-top: 10px" id="pendidikan_istri">
                                                    <option value="">Pilih Pendidikan</option>
                                                    @foreach ($dataPendidikan as $item)
                                                        <option value="{{ $item->ID }}">
                                                            {{ $item->Name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Pekerjaan:</label>
                                                <select name="pekerjaanistri"
                                                    class="form-control between-input-item-select"
                                                    style="margin-top: 10px" id="pekerjaan_istri">
                                                    <option value="">Pilih Pekerjaan</option>
                                                    @foreach ($dataPekerjaan as $item)
                                                        <option value="{{ $item->ID }}">
                                                            {{ $item->Name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label>Pekerjaan Lainnya:</label>
                                                <input type="text" class="form-control mt-1"
                                                    id="pekerjaan_lainnya_istri" name="pekerjaan_lainnya_istri"
                                                    placeholder="Pekerjaan Lainnya">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label>No Hp:</label>
                                                <input type="number" class="form-control mt-1" id="no_hp_istri"
                                                    name="no_istri" placeholder="No HP Istri">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label>Email:</label>
                                                <input type="email" class="form-control mt-1" id="email_istri"
                                                    name="emailistri" placeholder="Email Istri">
                                            </div>
                                            <div class="form-group mb-2">
                                                <label>Alamat:</label>
                                                <textarea name="alamatistri" id="alamat_istri" class="form-control" rows="5" placeholder="Alamat Istri"></textarea>
                                            </div>

                                            {{-- Ayah istri --}}
                                            <h4 class="mb-1">
                                                Ayah istri</h4>
                                            <div class="form-group mb-2">
                                                <ul class="default-form-list" style="margin-bottom:10px;">
                                                    <li>
                                                        <input type="checkbox" style="margin-right: 10px"
                                                            name="meninggal_ayah_istri" id="checkbox_ayah_istri">
                                                        <label for="aggrement">Jika Meninggal / Tidak Di
                                                            Ketahui</label><br>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div id="div_ayah_istri">
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> NIK:</label>
                                                    <input name="nikayahistri" id="nik_ayah_istri"
                                                        class="form-control" rows="5"
                                                        placeholder="NIK Ayah Istri" />
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Warga Negara:</label>
                                                    <select name="wn_ayahsu"
                                                        class="form-control between-input-item-select"
                                                        style="margin-top: 10px" id="wn_ayah_istri">
                                                        <option value="">Pilih Warga Negara</option>
                                                        @foreach ($dataWargaNegara as $item)
                                                            <option value="{{ $item->ID }}">
                                                                {{ $item->Name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Negara Asal:</label>
                                                    <input type="text" class="form-control mt-1"
                                                        id="negara_asal_ayah_istri" name="negaraasalayahistri"
                                                        placeholder="Negara Asal">
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Nama:</label>
                                                    <input type="text" class="form-control mt-1"
                                                        id="nama_ayah_istri" name="namaayahistri"
                                                        placeholder="Nama Ayah Istri">
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Tempat Lahir:</label>
                                                    <input type="text" class="form-control mt-1"
                                                        id="tempat_lahir_ayah_istri" name="tempat_lahir_ayahistri"
                                                        placeholder="Tempat Lahir Ayah Istri">
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Tanggal Lahir:</label>
                                                    <input type="text" class="form-control mt-1 date"
                                                        id="tanggal_lahir_ayah_istri" name="tgl_lahir_ayahistri"
                                                        placeholder="Tanggal Lahir Ayah Istri">
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Agama:</label>
                                                    <select name="agama_ayah_istri"
                                                        class="form-control between-input-item-select"
                                                        style="margin-top: 10px" id="agama_ayahistri">
                                                        <option value="">Pilih Agama</option>
                                                        @foreach ($dataAgama as $item)
                                                            <option value="{{ $item->ID }}">
                                                                {{ $item->Name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Pekerjaan:</label>
                                                    <select name="pekerjaan_ayahistri"
                                                        class="form-control between-input-item-select"
                                                        style="margin-top: 10px" id="pekerjaan_ayah_istri">
                                                        <option value="">Pilih Pekerjaan</option>
                                                        @foreach ($dataPekerjaan as $item)
                                                            <option value="{{ $item->ID }}">
                                                                {{ $item->Name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label>Pekerjaan Lainnya:</label>
                                                    <input type="text" class="form-control mt-1"
                                                        id="pekerjaan_lainnya_ayah_istri"
                                                        name="pekerjaan_lainnya_ayahistri"
                                                        placeholder="Pekerjaan Lainnya">
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label>Alamat:</label>
                                                    <textarea name="alamat_ayahistri" id="alamat_ayah_istri" class="form-control" rows="5"
                                                        placeholder="Alamat Ayah Istri"></textarea>
                                                </div>
                                            </div>

                                            {{-- Ibu istri --}}
                                            <h4 class="mb-1">
                                                Ibu istri</h4>
                                            <div class="form-group mb-2">
                                                <ul class="default-form-list" style="margin-bottom:10px;">
                                                    <li>
                                                        <input type="checkbox" style="margin-right: 10px"
                                                            name="meninggal_ibu_istri" id="checkbox_ibu_istri">
                                                        <label for="aggrement">Jika Meninggal / Tidak Di
                                                            Ketahui</label><br>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div id="div_ibu_istri">
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> NIK:</label>
                                                    <input name="nikibuistri" id="nik_ibu_istri" class="form-control"
                                                        rows="5" placeholder="NIK Ibu istri" />
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Warga Negara:</label>
                                                    <select name="wn_ibu_istri"
                                                        class="form-control between-input-item-select"
                                                        style="margin-top: 10px" id="wn_ibusu">
                                                        <option value="">Pilih Warga Negara</option>
                                                        @foreach ($dataWargaNegara as $item)
                                                            <option value="{{ $item->ID }}">
                                                                {{ $item->Name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Negara Asal:</label>
                                                    <input type="text" class="form-control mt-1"
                                                        id="negara_asal_ibu_istri" name="negaraasalibuistri"
                                                        placeholder="Negara Asal">
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Nama:</label>
                                                    <input type="text" class="form-control mt-1"
                                                        id="nama_ibu_istri" name="namaibuistri"
                                                        placeholder="Nama Ibu Istri">
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Tempat Lahir:</label>
                                                    <input type="text" class="form-control mt-1"
                                                        id="tempat_lahir_ibu_istri" name="tempat_lahir_ibuistri"
                                                        placeholder="Tempat Lahir Ibu Istri">
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Tanggal Lahir:</label>
                                                    <input type="text" class="form-control mt-1 date"
                                                        id="tanggal_lahir_ibu_istri" name="tgl_lahir_ibuistri"
                                                        placeholder="Tanggal Lahir Ibu Istri">
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Agama:</label>
                                                    <select name="agama_ibuistri"
                                                        class="form-control between-input-item-select"
                                                        style="margin-top: 10px" id="agama_ibu_istri">
                                                        <option value="">Pilih Agama</option>
                                                        @foreach ($dataAgama as $item)
                                                            <option value="{{ $item->ID }}">
                                                                {{ $item->Name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Pekerjaan:</label>
                                                    <select name="pekerjaan_ibuistri"
                                                        class="form-control between-input-item-select"
                                                        style="margin-top: 10px" id="pekerjaan_ibu_istri">
                                                        <option value="">Pilih Pekerjaan</option>
                                                        @foreach ($dataPekerjaan as $item)
                                                            <option value="{{ $item->ID }}">
                                                                {{ $item->Name }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label>Pekerjaan Lainnya:</label>
                                                    <input type="text" class="form-control mt-1"
                                                        id="pekerjaan_lainnya_ibu_istri"
                                                        name="pekerjaan_lainnya_ibuistri"
                                                        placeholder="Pekerjaan Lainnya">
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label>Alamat:</label>
                                                    <textarea name="alamat_ibuistri" id="alamat_ibu_istri" class="form-control" rows="5"
                                                        placeholder="Alamat Ibu Istri"></textarea>
                                                </div>
                                            </div>
                                            <div class="mt-2 pb-3">
                                                <p><span style="color: red">*</span>Lengkapi form diatas,
                                                    lalu lanjut
                                                    form berikutnya</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>

                        <div style="margin-top: 40px;">
                            <a href="{{ route('registered.nikah.pendaftaran_nikah.dokumen_persyaratan') }}"><button
                                    class="btn btn--block btn--radius btn--size-xlarge button-outline-primary text-center">Dokumen
                                    Persyaratan</button></a>
                            <p class="text-center mt-2"><span style="color: red">*</span>Isi Form di atas untuk
                                <b>Pendaftaran
                                    Nikah Online</b>
                            </p>
                        </div>

                    </div>

                </form>
            </div>

        </div>

        <div class="short-section modal modal-submit" style="display:none;">
            <div class="container">
                <div class="short-wrapper">
                    <div class="container-padding" style="text-align: justify">
                        <b>
                            <h4>PERHATIAN!</h4>
                        </b>
                        <div style="overflow-y: auto">
                            <p class="mt-2">
                                Sebelum mengirim data, anda wajib mempedomani hal berikut :
                            </p>
                            <ul class="mt-1">
                                <li class="mb-1">1. Data yang dimasukkan valid dan bisa dipertanggungjawabkan,
                                    kesalahan
                                    penginputan
                                    bukan menjadi tanggungjawab <b>KUA</b> karena pengisian dilakukan secara online.
                                </li>
                                <li class="mb-1">
                                    2. Jika ada perbedaan data pada saat validasi berkas di <b>KUA</b>, maka anda wajib
                                    melakukan
                                    pembaruan data terlebih dahulu di Dinas Dukcapil daerah setempat.
                                </li>
                                <li class="mb-1">
                                    3. Berdasarkan Peraturan Menteri Agama No. 20 Tahun 2019 Tentang Pencatatan
                                    Pernikahan,
                                    bagi calon pengantin yang sudah mendaftar secara online segera membawa berkas fisik
                                    ke
                                    Kantor Urusan Agama yang dituju terkait Pemeriksaan Nikah <b>MAKSIMAL 15 hari
                                        kerja</b>
                                    setelah
                                    pendaftaran online. Jika tidak, maka calon pengantin harus <b>MENGULANG mendaftar
                                        online</b>
                                    kembali.
                                </li>
                            </ul>
                            <p class="mt-2">Dengan menekan tombol <b>Ajukan</b> dibawah ini, maka anda <b>SETUJU</b>
                                dan
                                <b>MEMPEDOMANI</b> hal ini.
                            </p>
                        </div>

                        <div class="mt-2">
                            <button class="btn btn--block btn--radius btn--size-xlarge button-success text-center"
                                id="btn-submit-modal">Ajukan</button>
                            <button class="btn btn--block btn--radius btn--size-xlarge button-danger text-center mt-2"
                                id="btn-cancel-modal-submit">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="modalBukti" class="modal">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Bukti Pendaftaran</h5>
                </div>

                <div class="modal-body">
                    <p class="text-center">
                        Selamat pendaftaran nikah anda telah berhasil.
                        Silahkan periksa email anda untuk mengecek bukti pendaftaran nikah anda. <br>
                        Nomor Pendaftaran Anda:
                    </p>
                    <p style="font-size: 16px; font-weight: bold; color: #E9539B;" class="text-center mt-2 mb-2"
                        id="no_pendaftaran">
                    </p>
                    <p class="text-center">
                        Setelah proses ini anda harap menunggu feedback dari KUA untuk hasil verifikasi pendaftaran
                        anda.
                        Feedback tersebut dikirimkan melalui email atau melalui dashboard SIMKAH anda. <br>
                        Terimakasih.
                    </p>
                    <div class="mt-2" style="display: flex; flex-direction: column">
                        <a href="{{ route('registered.nikah.pendaftaran_nikah.dokumen_persyaratan') }}"
                            class="btn btn--block btn--radius btn--size-xlarge button-success text-center"
                            style="width: 100%; height: 30px; padding-bottom: 30px;">Lihat Dokumen Persyaratan</a>
                        <a href="{{ route('public.agama.islam') }}">
                            <button type="button"
                                class="btn btn--block btn--radius btn--size-xlarge button-danger text-center"
                                id="btn-cancel-modal-submit"
                                style="width: 100%; height: 30px; padding-bottom: 30px;">Keluar</button></a>
                    </div>
                </div>

            </div>

        </div>

    </main>

    {{-- @include('mobile.component.loader') --}}

    @include('mobile.partials.js')

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('mobile/assets/js/plugins/jquery.accordion-form.min.js') }}"></script>
    {{-- <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.js"></script> --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-datetimepicker/2.5.20/jquery.datetimepicker.full.min.js"
        integrity="sha512-AIOTidJAcHBH2G/oZv9viEGXRqDNmfdPVPYOYKGy3fti0xIplnlgMHUGfuNRzC6FkzIo0iIxgFnr9RikFxK+sw=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <script>
        $(document).ready(function() {
            var current_step;
            var today = new Date();

            setTimeout(() => {
                $('.between-input-item-select').select2();
                $('#wn_suami').trigger('change');
            }, 0);

            $(".date-disabled-past").datetimepicker({
                minDate: today,
                formatDate: 'Y-m-d',
                format: 'Y-m-d',
                cancelable: true,
                timepicker: false,
                yearStart: 1900,
            });

            $('#tanggal_lahir_suami').datetimepicker({
                formatDate: 'Y-m-d',
                format: 'Y-m-d',
                timepicker: false,
                cancelable: true,
                yearStart: 1900,
                onChangeDateTime: function(dp, $input) {
                    let yearSelected = dp.getFullYear();
                    let age = today.getFullYear() - yearSelected;
                    $('#umur_suami').val(age);
                }
            });

            $('#tanggal_lahir_istri').datetimepicker({
                formatDate: 'Y-m-d',
                format: 'Y-m-d',
                timepicker: false,
                cancelable: true,
                yearStart: 1900,
                onChangeDateTime: function(dp, $input) {
                    let yearSelected = dp.getFullYear();
                    let age = today.getFullYear() - yearSelected;
                    $('#umur_istri').val(age);
                }
            });

            // Start Wizard
            $("#form").accWizard({
                stepNumbers: false,
                autoButtons: true,
                enableScrolling: false,
                autoButtonsNextClass: null,
                autoButtonsPrevClass: null,
                autoButtonsShowSubmit: true,
                autoButtonsNextClass: 'btn btn--block btn--radius btn--size-xlarge button-linear text-center float-right mb-2 -mt-1',
                autoButtonsPrevClass: 'btn btn--block btn--radius btn--size-xlarge button-outline-dark mb-2 -mt-1 text-center',
                autoButtonsSubmitText: 'Submit',
                autoButtonsEditSubmitText: 'Save',
                beforeNextStep: function(currentStep) {
                    if (currentStep == 3) {
                        if ($('#nik_suami_code').val() == 0) {
                            notification_error('Harap Cek Nik Anda Terlebih Dahulu!');
                            $('#nik_suami').addClass('error');
                        }

                        if ($('#nik_suami_code').val() == 1) {
                            notification_error(
                                'Nik Anda Sudah Terdaftar, Anda Tidak Dapat Melanjutkan Proses Pendaftaran!'
                            );
                            $('#nik_suami').addClass('error');
                        }

                        if ($('#nik_suami_code').val() == 2) {
                            $('#nik_suami').removeClass('error');
                            $('.current').removeClass('current').addClass('is-done')
                                .next().addClass("current");

                            $(`#btn_${currentStep + 1}`).removeClass('button-secondary').addClass(
                                'button-linear');

                            // set current step
                            current_step = currentStep + 1;

                            return true;
                        }
                    } else {
                        $('.current').removeClass('current').addClass('is-done')
                            .next().addClass("current");

                        $(`#btn_${currentStep + 1}`).removeClass('button-secondary').addClass(
                            'button-linear');

                        // set current step
                        current_step = currentStep + 1;

                        return true;
                    }
                },
                onSubmit: function() {
                    if ($('#nik_istri_code').val() == 0) {
                        notification_error('Harap Cek Nik Anda Terlebih Dahulu!');
                        $('#nik_istri').addClass('error');
                    }

                    if ($('#nik_istri_code').val() == 1) {
                        notification_error(
                            'Nik Anda Sudah Terdaftar, Anda Tidak Dapat Melanjutkan Proses Pendaftaran!'
                        );
                        $('#nik_istri').addClass('error');
                    }

                    if ($('#nik_istri_code').val() == 2) {
                        $('.modal-submit').css('display', 'block');
                    }
                }
            });

            // On click back
            $('a[data-acc-btn-prev]').on('click', function() {
                $('.current').removeClass('current').removeClass('is-done')
                    .prev().addClass("current");

                $(`#btn_${current_step}`).removeClass('button-linear').addClass('button-secondary');

                current_step = current_step - 1;
            });

            $(document).on('change', '#provinsi', function() {
                kabupaten_list(this, null, false, null, '#kabupaten_kota');
            })

            $(document).on('change', '#kabupaten_kota', function() {
                kecamatan_list(this, null, false, null, '#kecamatan');
            })

            $(document).on('change', '#kecamatan', function() {
                kua_list(this, null, false, null, '#kua');
                kelurahan_list(this, null, false, null, '#kelurahan');
            })

            $(document).on('click', '#cek_nik_suami', function() {
                cek_nik('#nik_suami', this);
            })

            $(document).on('click', '#cek_nik_istri', function() {
                cek_nik('#nik_istri', this);
            })

            $(document).on('click', '#btn-cancel-modal-submit', function() {
                $('.modal-submit').css('display', 'none');
            })

            $(document).on('click', '#btn-submit-modal', function() {
                submit_pendaftaran();
            })

            $(document).on('change', '#wn_suami', function() {
                let val = $(this).val();

                if (val == '1') {
                    $('#div_negara_asal_suami').hide();
                } else {
                    $('#div_negara_asal_suami').show();
                }
            })

            $(document).on('change', '#wn_istri', function() {
                let val = $(this).val();

                if (val == '1') {
                    $('#div_negara_asal_istri').hide();
                } else {
                    $('#div_negara_asal_istri').show();
                }
            })

            $(document).on('change', '#checkbox_ayah_suami', function() {
                if (this.checked) {
                    $('#div_ayah_suami').hide();
                } else {
                    $('#div_ayah_suami').show()
                }
            })

            $(document).on('change', '#checkbox_ibu_suami', function() {
                if (this.checked) {
                    $('#div_ibu_suami').hide();
                } else {
                    $('#div_ibu_suami').show()
                }
            })

            $(document).on('change', '#checkbox_ayah_istri', function() {
                if (this.checked) {
                    $('#div_ayah_istri').hide();
                } else {
                    $('#div_ayah_istri').show()
                }
            })

            $(document).on('change', '#checkbox_ibu_istri', function() {
                if (this.checked) {
                    $('#div_ibu_istri').hide();
                } else {
                    $('#div_ibu_istri').show()
                }
            })
        })

        function start_loading(selector) {
            let elemen = $(selector)

            elemen.text('');
            elemen.append('<i class="fa-solid fa-circle-notch animated faa-spin"></i>');
        }

        function stop_loading(selector, message = null) {
            let elemen = $(selector)

            elemen.empty();
            elemen.append('<p>' + message + '</p>');
        }

        function kabupaten_list(el, value = null, disabled = false, provinsi_id = null, selector) {
            let provinsi = $(el);
            let kabupaten = $(selector);
            provinsi.prop('disabled', true);
            kabupaten.prop('disabled', true);
            kabupaten.empty();

            return $.ajax({
                type: "POST",
                url: "{{ route('registered.nikah.pendaftaran_nikah.master.kabupaten') }}",
                data: {
                    '_token': "{{ csrf_token() }}",
                    id: provinsi.val()
                },
                beforeSend: function(e) {
                    if (e && e.overrideMimeType) {
                        e.overrideMimeType("application/json;charset=UTF-8");
                    }
                },
                success: function(response) {
                    kabupaten.append($('<option>', {
                        value: '',
                        text: "Pilih Kabupaten/Kota"
                    }));

                    $.each(response.data, function(index, row) {
                        kabupaten.append($('<option>', {
                            value: row.ID,
                            text: row.Name
                        }));
                    });

                    if (value !== null && value !== '') {
                        kabupaten.val(value);
                    }

                    if (provinsi_id === null && disabled === false) {
                        provinsi.removeAttr('disabled');
                    }

                    kabupaten.removeAttr('disabled');
                    kabupaten.select2("destroy").select2();
                },
                error: function(response) {
                    kabupaten.append($('<option>', {
                        value: '',
                        text: "Pilih Kabupaten/Kota"
                    }));

                    provinsi.removeAttr('disabled');
                    kabupaten.removeAttr('disabled');
                    kabupaten.select2("destroy").select2();
                }
            });
        }

        function kecamatan_list(el, value = null, disabled = false, kabupaten_id = null, selector) {
            let kabupaten = $(el);
            let kecamatan = $(selector);
            kabupaten.prop('disabled', true);
            kecamatan.prop('disabled', true);
            kecamatan.empty();

            return $.ajax({
                type: "POST",
                url: "{{ route('registered.nikah.pendaftaran_nikah.master.kecamatan') }}",
                data: {
                    '_token': "{{ csrf_token() }}",
                    id: kabupaten.val()
                },
                beforeSend: function(e) {
                    if (e && e.overrideMimeType) {
                        e.overrideMimeType("application/json;charset=UTF-8");
                    }
                },
                success: function(response) {
                    kecamatan.append($('<option>', {
                        value: '',
                        text: "Pilih Kecamatan"
                    }));

                    $.each(response.data, function(index, row) {
                        kecamatan.append($('<option>', {
                            value: row.ID,
                            text: row.Name
                        }));
                    });

                    if (value !== null && value !== '') {
                        kecamatan.val(value);
                    }

                    if (kabupaten_id === null && disabled === false) {
                        kabupaten.removeAttr('disabled');
                    }

                    kecamatan.removeAttr('disabled');
                    kecamatan.select2("destroy").select2();
                },
                error: function(response) {
                    kecamatan.append($('<option>', {
                        value: '',
                        text: "Pilih Kecamatan"
                    }));

                    kabupaten.removeAttr('disabled');
                    kecamatan.removeAttr('disabled');
                    kecamatan.select2("destroy").select2();
                }
            });
        }

        function kelurahan_list(el, value = null, disabled = false, kecamatan_id = null, selector) {
            let kecamatan = $(el);
            let kelurahan = $(selector);
            kecamatan.prop('disabled', true);
            kelurahan.prop('disabled', true);
            kelurahan.empty();

            return $.ajax({
                type: "POST",
                url: "{{ route('registered.nikah.pendaftaran_nikah.master.kelurahan') }}",
                data: {
                    '_token': "{{ csrf_token() }}",
                    id: kecamatan.val()
                },
                beforeSend: function(e) {
                    if (e && e.overrideMimeType) {
                        e.overrideMimeType("application/json;charset=UTF-8");
                    }
                },
                success: function(response) {
                    kelurahan.append($('<option>', {
                        value: '',
                        text: "Pilih kelurahan"
                    }));

                    $.each(response.data, function(index, row) {
                        kelurahan.append($('<option>', {
                            value: row.ID,
                            text: row.Name
                        }));
                    });

                    if (value !== null && value !== '') {
                        kelurahan.val(value);
                    }

                    if (kecamatan_id === null && disabled === false) {
                        kecamatan.removeAttr('disabled');
                    }

                    kelurahan.removeAttr('disabled');
                    kelurahan.select2("destroy").select2();
                },
                error: function(response) {
                    kelurahan.append($('<option>', {
                        value: '',
                        text: "Pilih kelurahan"
                    }));

                    kecamatan.removeAttr('disabled');
                    kelurahan.removeAttr('disabled');
                    kelurahan.select2("destroy").select2();
                }
            });
        }

        function kua_list(el, value = null, disabled = false, kecamatan_id = null, selector) {
            let kecamatan = $(el);
            let kua = $(selector);
            kecamatan.prop('disabled', true);
            kua.prop('disabled', true);
            kua.empty();

            return $.ajax({
                type: "POST",
                url: "{{ route('registered.nikah.pendaftaran_nikah.master.kua') }}",
                data: {
                    '_token': "{{ csrf_token() }}",
                    id: kecamatan.val()
                },
                beforeSend: function(e) {
                    if (e && e.overrideMimeType) {
                        e.overrideMimeType("application/json;charset=UTF-8");
                    }
                },
                success: function(response) {
                    kua.append($('<option>', {
                        value: '',
                        text: "Pilih Kua"
                    }));

                    $.each(response.data, function(index, row) {
                        kua.append($('<option>', {
                            value: row.ID,
                            text: row.Name
                        }));
                    });

                    if (value !== null && value !== '') {
                        kua.val(value);
                    }

                    if (kecamatan_id === null && disabled === false) {
                        kecamatan.removeAttr('disabled');
                    }

                    kua.removeAttr('disabled');
                    kua.select2("destroy").select2();
                },
                error: function(response) {
                    kua.append($('<option>', {
                        value: '',
                        text: "Pilih Kua"
                    }));

                    kecamatan.removeAttr('disabled');
                    kua.removeAttr('disabled');
                    kua.select2("destroy").select2();
                }
            });
        }

        function cek_nik(input_selector, button_selector) {
            start_loading(button_selector);

            console.log(button_selector);

            let nik = $(input_selector).val();
            let total_error = $('#total_error').val();
            let nik_suami_code = $('#nik_suami_code').val();
            let nik_istri_code = $('#nik_istri_code').val();

            return $.ajax({
                type: "POST",
                url: "{{ route('registered.nikah.pendaftaran_nikah.master.ceknik') }}",
                data: {
                    '_token': "{{ csrf_token() }}",
                    nik: nik
                },
                beforeSend: function(e) {
                    if (e && e.overrideMimeType) {
                        e.overrideMimeType("application/json;charset=UTF-8");
                    }
                },
                success: function(response) {
                    console.log(response)
                    if (response.data.code == 200) {
                        notification_success(response.data.message + ' Silahkan lanjutkan pendaftaran');
                        if (total_error > 0) {
                            total_error_new = parseInt(total_error) - 1;
                            $('#total_error').val(total_error_new);
                        }

                        if (input_selector == '#nik_suami') {
                            if (nik_suami_code == 0 || nik_suami_code == 1) {
                                $('#nik_suami_code').val(2);
                            }
                        }

                        if (input_selector == '#nik_istri') {
                            if (nik_istri_code == 0 || nik_istri_code == 1) {
                                $('#nik_istri_code').val(2);
                            }
                        }
                    } else {
                        notification_error(response.data.message);
                        if (total_error > 0) {
                            total_error_new = parseInt(total_error) + 1;
                            $('#total_error').val(total_error_new);
                        } else {
                            $('#total_error').val(1);
                        }

                        if (input_selector == '#nik_suami') {
                            if (nik_suami_code == 2 || nik_suami_code == 0) {
                                $('#nik_suami_code').val(1);
                            }
                        }

                        if (input_selector == '#nik_istri') {
                            if (nik_istri_code == 2 || nik_istri_code == 0) {
                                $('#nik_istri_code').val(1);
                            }
                        }
                    }
                    stop_loading(button_selector, 'Cek NIK');
                },
                error: function(response) {
                    console.log(response)
                    stop_loading(button_selector, 'Cek NIK');
                }
            });
        }

        function submit_pendaftaran() {
            start_loading('#btn-submit-modal');

            return $.ajax({
                type: "POST",
                url: "{{ route('registered.nikah.pendaftaran_nikah.master.post_pendaftaran_nikah') }}",
                data: $('#form').serialize(),
                beforeSend: function(e) {
                    if (e && e.overrideMimeType) {
                        e.overrideMimeType("application/json;charset=UTF-8");
                    }
                },
                success: function(response) {
                    console.log(response);
                    stop_loading('#btn-submit-modal', 'Submit');
                    if (response.data.code == 200) {
                        $('.modal-submit').css('display', 'none');
                        $('#modalBukti').css('display', 'block');

                        $('#no_pendaftaran').text(response.data.data);
                    } else {
                        notification_error(response.data.message);
                    }
                },
                error: function(response) {
                    stop_loading('#btn-submit-modal', 'Submit');
                    console.log(response)
                }
            });
        }
    </script>

</body>

</html>
