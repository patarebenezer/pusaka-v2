<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<body>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.css">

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

        input[name="nib_check"] {
            width: 75% !important;
        }

        #cek_nib {
            margin-bottom: 0;
        }

        h1 {
            text-align: center;
        }

        h2 {
            margin: 0;
        }

        #multi-step-form-container {
            margin-top: 5rem;
        }

        .text-center {
            text-align: center;
        }

        .mx-auto {
            margin-left: auto;
            margin-right: auto;
        }

        .pl-0 {
            padding-left: 0;
        }

        .button {
            padding: 0.7rem 1.5rem;
            border: 1px solid #4361ee;
            background-color: #4361ee;
            color: #fff;
            border-radius: 5px;
            cursor: pointer;
        }

        .submit-btn {
            border: 1px solid #0e9594;
            background-color: #0e9594;
        }

        .mt-3 {
            margin-top: 2rem;
        }

        .d-none {
            display: none;
        }

        .font-normal {
            font-weight: normal;
        }

        ul.form-stepper {
            counter-reset: section;
            margin-bottom: 2rem;
            margin-top: 11rem;
        }

        ul.form-stepper .form-stepper-circle {
            position: relative;
        }

        ul.form-stepper .form-stepper-circle span {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translateY(-50%) translateX(-50%);
        }

        .form-stepper-horizontal {
            position: relative;
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-pack: justify;
            -ms-flex-pack: justify;
            justify-content: space-between;
        }

        ul.form-stepper>li:not(:last-of-type) {
            margin-bottom: 0.625rem;
            -webkit-transition: margin-bottom 0.4s;
            -o-transition: margin-bottom 0.4s;
            transition: margin-bottom 0.4s;
        }

        .form-stepper-horizontal>li:not(:last-of-type) {
            margin-bottom: 0 !important;
        }

        .form-stepper-horizontal li {
            position: relative;
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-flex: 1;
            -ms-flex: 1;
            flex: 1;
            -webkit-box-align: start;
            -ms-flex-align: start;
            align-items: start;
            -webkit-transition: 0.5s;
            transition: 0.5s;
        }

        .form-stepper-horizontal li:not(:last-child):after {
            position: relative;
            -webkit-box-flex: 1;
            -ms-flex: 1;
            flex: 1;
            height: 1px;
            content: "";
            top: 32%;
        }

        .form-stepper-horizontal li:after {
            background-color: #dee2e6;
        }

        .form-stepper-horizontal li.form-stepper-completed:after {
            background-color: #4da3ff;
        }

        .form-stepper-horizontal li:last-child {
            flex: unset;
        }

        ul.form-stepper li a .form-stepper-circle {
            display: inline-block;
            width: 40px;
            height: 40px;
            margin-right: 0;
            line-height: 1.7rem;
            text-align: center;
            background: rgba(0, 0, 0, 0.38);
            border-radius: 50%;
        }

        .form-stepper .form-stepper-active .form-stepper-circle {
            background-color: #4361ee !important;
            color: #fff;
        }

        .form-stepper .form-stepper-active .label {
            color: #4361ee !important;
        }

        .form-stepper .form-stepper-active .form-stepper-circle:hover {
            background-color: #4361ee !important;
            color: #fff !important;
        }

        .form-stepper .form-stepper-unfinished .form-stepper-circle {
            background-color: #f8f7ff;
        }

        .form-stepper .form-stepper-completed .form-stepper-circle {
            background-color: #0e9594 !important;
            color: #fff;
        }

        .form-stepper .form-stepper-completed .label {
            color: #0e9594 !important;
        }

        .form-stepper .form-stepper-completed .form-stepper-circle:hover {
            background-color: #0e9594 !important;
            color: #fff !important;
        }

        .form-stepper .form-stepper-active span.text-muted {
            color: #fff !important;
        }

        .form-stepper .form-stepper-completed span.text-muted {
            color: #fff !important;
        }

        .form-stepper .label {
            font-size: 1rem;
            margin-top: 0.5rem;
        }

        .form-stepper a {
            cursor: default;
        }

        .form-step {
            border: 1px solid rgba(0, 0, 0, 0.1);
            border-radius: 20px;
            padding: 2rem 1.2rem;
        }

        .select2.select2-container {
            width: 100% !important;
        }

        .btn-danger {
            background-color: #dc3545 !important;
            border-color: #dc3545 !important;
        }

        table {
            font-family: arial, sans-serif;
            border-collapse: collapse;
            width: 100%;
            white-space: nowrap;
        }

        td,
        th {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
            white-space: nowrap;
        }

        .table-border-none td,
        .table-border-none th {
            border: none;
        }

        .table-responsive {
            overflow-x: auto;
            width: 100%;
            text-align: center
        }
    </style>

    <main class="main-wrapper">

        <div class="container" style="padding-bottom: 1rem;">

            <!-- ...:::Start Navbar Section:::... -->
            <div class="header-section ph-15px navbar-top-white"
                style="background-image: url('{{ asset('mobile/assets/images/header_menu.png') }}'); background-size: cover; height: 145px;">
                <div class="container" style="padding-top: 70px;">
                    <!-- Start Navbar Area -->
                    <div class="header-area">
                        <div class="header-top-area header-top-area--style-1">
                            <ul class="event-list">
                                <li>
                                    <div class="login-wrapper">
                                        <div class="section-content">
                                            <a href="{{ route('public.keagamaan') }}" style="color: white"
                                                class="a-back">
                                                <svg width="18" height="16" viewBox="0 0 18 16">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="white" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                {{ $title }}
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
                <div id="multi-step-form-container">
                    <!-- Form Steps / Progress Bar -->
                    <ul class="form-stepper form-stepper-horizontal text-center mx-auto pl-0">
                        <!-- Step 1 -->
                        <li class="form-stepper-active text-center form-stepper-list" step="1">
                            <a class="mx-2" href="#">
                                <span class="form-stepper-circle">
                                    <span>1</span>
                                </span>
                                <div class="label">Identitas</div>
                            </a>
                        </li>
                        <!-- Step 2 -->
                        <li class="form-stepper-unfinished text-center form-stepper-list" step="2">
                            <a class="mx-2" href="#">
                                <span class="form-stepper-circle text-muted">
                                    <span>2</span>
                                </span>
                                <div class="label text-muted">Legal</div>
                            </a>
                        </li>
                        <!-- Step 3 -->
                        <li class="form-stepper-unfinished text-center form-stepper-list" step="3">
                            <a class="mx-2" href="#">
                                <span class="form-stepper-circle text-muted">
                                    <span>3</span>
                                </span>
                                <div class="label text-muted">Pabrik</div>
                            </a>
                        </li>
                        <!-- Step 4 -->
                        <li class="form-stepper-unfinished text-center form-stepper-list" step="4">
                            <a class="mx-2" href="#">
                                <span class="form-stepper-circle text-muted">
                                    <span>4</span>
                                </span>
                                <div class="label text-muted">Outlet</div>
                            </a>
                        </li>
                        {{-- Step 5 --}}
                        <li class="form-stepper-unfinished text-center form-stepper-list" step="5">
                            <a class="mx-2" href="#">
                                <span class="form-stepper-circle text-muted">
                                    <span>5</span>
                                </span>
                                <div class="label text-muted">Penyelia</div>
                            </a>
                        </li>
                    </ul>

                    <form id="form">
                        <section id="step-1" class="form-step">
                            {{-- <input type="hidden" class="id_pu" value="34256A12-6B34-40C5-B739-85F57B247344"> --}}
                            <input type="hidden" class="id_pu">
                            <!-- Step 1 input fields -->
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> Email:</label>
                                <input type="email" name="userid" class="form-control mt-1" placeholder="Email" />
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> No NIB:</label>
                                <input type="number" name="nib" class="form-control mt-1" placeholder="No NIB" />
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> Nama Penanggung Jawab:</label>
                                <input type="text" name="nama_pj" class="form-control mt-1"
                                    placeholder="Nama Penanggung Jawab" />
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> No Kontak Penanggung
                                    Jawab:</label>
                                <input type="number" name="no_kontak_pj" class="form-control mt-1"
                                    placeholder="No Kontak Penanggung Jawab" />
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> Email Penanggung Jawab:</label>
                                <input type="email" name="email_pj" class="form-control mt-1"
                                    placeholder="Email Penanggung Jawab" />
                            </div>

                            <div class="mt-3" style="display: flex;justify-content: flex-end;">
                                <button class="button btn-navigate-form-step button-reg-umk-nib" type="submit"
                                    step_number="2" step_ke='1'
                                    onclick="navigate(this.getAttribute('step_number'), this.getAttribute('step_back'))">
                                    Simpan
                                </button>
                            </div>

                            <div class="container-pengajuan mt-2" style="display: none;">
                                <h4 style="margin-bottom: .5rem;">Pengajuan yang sudah terjadi</h4>
                                <table class="table-pengajuan">
                                    <thead>
                                        <th>Merek</th>
                                        <th>Status</th>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                        </section>
                    </form>
                    <!-- Step 2 -->
                    <form id="form-2">
                        <section id="step-2" class="form-step d-none">
                            <div class="alert alert-danger mb-2" role="alert" style="border-radius: 5px;">
                                Legal yang sudah ditambahkan tidak dapat dihapus
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> Jenis Dokumen:</label>
                                <select class="form-control between-input-item-select select-jenis-dokumen"
                                    style="margin-top: 10px" id="jenis_dokumen" name="jenis_surat">
                                    <option value="">Pilih Jenis Dokumen</option>
                                    @foreach ($get_jenis_dokumen as $jenis)
                                    <option value="{{ $jenis->ref_id }}">{{ $jenis->ref_desc }}</option>
                                    @endforeach
                                </select>
                                <input type="text" name="jenis_surat_lainnya" class="form-control mt-1 d-none"
                                    placeholder="Jenis Surat Lainnya" />
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> No Dokumen:</label>
                                <input type="text" name="no_surat" class="form-control mt-1" placeholder="No Dokumen" />
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> Tanggal Dokumen:</label>
                                <br>
                                <input type="date" name="tgl_surat" class="form-control mt-1"
                                    placeholder="Tanggal Dokumen" />
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> Masa Berlaku:</label>
                                <br>
                                <input type="date" name="masa_berlaku" class="form-control mt-1"
                                    placeholder="Masa Berlaku" />
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> Instansi Penerbit:</label>
                                <input type="text" name="instansi_penerbit" class="form-control mt-1"
                                    placeholder="Instansi Penerbit" />
                            </div>

                            <button type="submit" class="button" style="margin-bottom: 1rem;">Simpan</button>

                            <div class="table-responsive">
                                <table class="table-legal">
                                    <thead>
                                        <tr>
                                            <th>id Legal</th>
                                            <th>Jenis</th>
                                            <th>No Dokumen</th>
                                            <th>Tanggal</th>
                                            <th>Masa Berlaku</th>
                                            <th>Instansi Penerbit</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>

                            <div class="mt-3" style="display: flex;justify-content: space-between;">
                                <button class="button btn-navigate-form-step btn-danger" type="button" step_number="1"
                                    step_back="true">
                                    Kembali
                                </button>
                                <button class="button btn-navigate-form-step" type="button" step_number="3" step_ke='2'
                                    data-step="legal" data-sync="syncPabrikFasilitas">
                                    Lanjut
                                </button>
                            </div>
                        </section>
                    </form>
                    <!-- Step 3 -->
                    <form id="form-3">
                        <section id="step-3" class="form-step d-none">
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> Nama Pabrik:</label>
                                <input type="text" name="nama" class="form-control mt-1" placeholder="Nama Pabrik" />
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> Alamat Pabrik:</label>
                                <textarea name="alamat" rows="5" class="form-control mt-1"
                                    placeholder="Alamat Pabrik"></textarea>
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> Provinsi:</label>
                                <input type="hidden" name="provinsi" class="input_provinsi_pabrik">
                                <select class="form-control between-input-item-select" style="margin-top: 10px"
                                    id="provinsi_pabrik">
                                    <option value="">Pilih Provinsi</option>
                                    @foreach ($dataProvinsi as $item)
                                    <option value="{{ $item->kodeprovinsi }}||{{ $item->namaprovinsi }}">
                                        {{ $item->namaprovinsi }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> Kabupaten / Kota:</label>
                                <select name="kab_kota" class="form-control between-input-item-select"
                                    style="margin-top: 10px" id="kabupaten_pabrik">
                                    <option value="">Pilih Kabupaten / Kota</option>
                                </select>
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> Kode Pos:</label>
                                <input type="number" name="kode_pos" class="form-control mt-1"
                                    placeholder="Kode Pos Pabrik" />
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> Status Milik:</label>
                                <select name="status_milik" class="form-control between-input-item-select"
                                    style="margin-top: 10px" id="status_milik">
                                    <option value="">Pilih Status Milik</option>
                                    @foreach ($dataStatusPabrik as $item)
                                    <option value="{{ $item->ref_id }}">
                                        {{ $item->ref_desc }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="button" style="margin-bottom: 1rem;">Simpan</button>

                            <div class="table-responsive">
                                <table class="table-pabrik-fasilitas">
                                    <thead>
                                        <tr>
                                            <th>Id Fas</th>
                                            <th>Nama</th>
                                            <th>Alamat</th>
                                            <th>Kabupatan/Kota</th>
                                            <th>Provinsi</th>
                                            <th>Negara</th>
                                            <th>Kode Pos</th>
                                            <th>Status Milik</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>

                            <div class="mt-3" style="display: flex;justify-content: space-between;">
                                <button class="button btn-navigate-form-step btn-danger" type="button" step_number="2"
                                    step_back="true">
                                    Kembali
                                </button>
                                <button class="button btn-navigate-form-step" type="button" step_number="4" step_ke='3'
                                    data-step="pabrik" data-sync="syncOutlet">
                                    Lanjut
                                </button>
                            </div>
                        </section>
                    </form>
                    <!-- Step 4 -->
                    <form id="form-4">
                        <section id="step-4" class="form-step d-none">
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> Nama Outlet:</label>
                                <input type="text" name="nama" class="form-control mt-1" placeholder="Nama Outlet" />
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> Alamat Outlet:</label>
                                <textarea name="alamat" rows="5" class="form-control mt-1"
                                    placeholder="Alamat Outlet"></textarea>
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> Provinsi:</label>
                                <input type="hidden" name="provinsi" class="input_provinsi_outlet">
                                <select class="form-control between-input-item-select" style="margin-top: 10px"
                                    id="provinsi_outlet">
                                    <option value="">Pilih Provinsi</option>
                                    @foreach ($dataProvinsi as $item)
                                    <option value="{{ $item->kodeprovinsi }}||{{ $item->namaprovinsi }}">
                                        {{ $item->namaprovinsi }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> Kabupaten / Kota:</label>
                                <select name="kab_kota" class="form-control between-input-item-select"
                                    style="margin-top: 10px" id="kabupaten_outlet">
                                    <option value="">Pilih Kabupaten / Kota</option>
                                </select>
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> Kode Pos:</label>
                                <input type="number" name="kode_pos" class="form-control mt-1"
                                    placeholder="Kode Pos Outlet" />
                            </div>

                            <button type="submit" class="button" style="margin-bottom: 1rem;">Simpan</button>

                            <div class="table-responsive">
                                <table class="table-outlet">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Alamat</th>
                                            <th>Kabupatan/Kota</th>
                                            <th>Provinsi</th>
                                            <th>Negara</th>
                                            <th>Kode Pos</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>

                            <div class="mt-3" style="display: flex;justify-content: space-between;">
                                <button class="button btn-navigate-form-step btn-danger" type="button" step_number="3"
                                    step_back="true">
                                    Kembali
                                </button>
                                <button class="button btn-navigate-form-step" type="button" step_number="5" step_ke='4'
                                    data-step="outlet" data-sync="syncPenyelia">
                                    Lanjut
                                </button>
                            </div>
                        </section>
                    </form>
                    <!-- Step 5 -->
                    <form id="form-5">
                        <section id="step-5" class="form-step d-none">
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> Nama Penyelia:</label>
                                <input type="text" name="nama" class="form-control mt-1" placeholder="Nama Penyelia" />
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> No KTP:</label>
                                <input type="text" name="no_ktp" class="form-control mt-1" placeholder="No KTP" />
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> No Sertifikat:</label>
                                <input type="text" name="no_sertifikat" class="form-control mt-1"
                                    placeholder="No Sertifikat" />
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> Tanggal Sertifikat:</label>
                                <input type="date" name="tgl_sertifikat" class="form-control mt-1" />
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> No SK:</label>
                                <input type="text" name="no_sk" class="form-control mt-1" />
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> Tanggal SK:</label>
                                <input type="date" name="tgl_sk" class="form-control mt-1" />
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> Nomor Kontak Penyelia:</label>
                                <input type="number" name="no_kontak" class="form-control mt-1" />
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> Agama:</label>
                                <select class="form-control between-input-item-select" style="margin-top: 10px"
                                    id="agama" name="agama">
                                    <option value="">Pilih Agama</option>
                                    @foreach ($get_agama as $agama)
                                    <option value="{{ $agama->value }}">
                                        {{ $agama->text }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> File KTP (File JPG, JPEG, PNG
                                    Maksimal 2MB)</label>
                                <input type="file" name="file_ktp" class="form-control mt-1" />
                                <div class="alert alert-danger mt-1 alert-ktp-big" style="display: none;" role="alert">
                                </div>
                            </div>

                            <button type="submit" class="button" style="margin-bottom: 1rem;">Simpan</button>

                            <div class="table-responsive">
                                <table class="table-penyelia">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>No KTP</th>
                                            <th>No Sertifikat</th>
                                            <th>Tanggal Sertifikat</th>
                                            <th>No SK</th>
                                            <th>Tanggal SK</th>
                                            <th>No Kontak</th>
                                            <th>File KTP</th>
                                            <th>Agama</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>

                            <div class="mt-3" style="display: flex;justify-content: space-between;">
                                <button class="button btn-navigate-form-step btn-danger" type="button" step_number="4"
                                    step_ke='5' step_back="true">
                                    Kembali
                                </button>
                                <button class="button submit-btn" type="button" data-step="penyelia">Simpan</button>
                            </div>
                        </section>
                    </form>

                </div>
            </div>

        </div>

    </main>

    <div id="modal-edit-legal" class="modal myModal">
        <div class="modal overflow-hidden">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit bahan</h5>
                        <span style="font-size: 1.5rem;" class="close" data-modal="modal-edit-legal">&times;</span>
                    </div>
                    <div class="modal-body" style="max-height: 62vh;overflow: auto">
                        <input type="hidden" name="id_legal" class="id_legal">
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Jenis Dokumen:</label>
                            <select class="form-control select-jenis-dokumen between-input-item-select  "
                                style="margin-top: 10px" id="jenis_dokumen_modal" name="jenis_surat">
                                <option>Pilih Jenis Dokumen</option>
                                @foreach ($get_jenis_dokumen as $jenis)
                                <option value="{{ $jenis->ref_id }}">{{ $jenis->ref_desc }}</option>
                                @endforeach
                            </select>
                            <input type="text" name="jenis_surat_lainnya" class="form-control mt-1 d-none"
                                placeholder="Jenis Surat Lainnya" />
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> No Dokumen:</label>
                            <input type="text" name="no_surat" class="form-control mt-1" placeholder="No Dokumen" />
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Tanggal Dokumen:</label>
                            <input type="date" name="tgl_surat" class="form-control mt-1"
                                placeholder="Tanggal Dokumen" />
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Masa Berlaku:</label>
                            <input type="date" name="masa_berlaku" class="form-control mt-1"
                                placeholder="Masa Berlaku" />
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Instansi Penerbit:</label>
                            <input type="text" name="instansi_penerbit" class="form-control mt-1"
                                placeholder="Instansi Penerbit" />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn" style="background-color: #6370E7;color: #fff;">Simpan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="modal-edit-pabrik-fasilitas" class="modal myModal">
        <div class="modal overflow-hidden">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Pabrik</h5>
                        <span style="font-size: 1.5rem;" class="close"
                            data-modal="modal-edit-pabrik-fasilitas">&times;</span>
                    </div>
                    <div class="modal-body" style="max-height: 62vh;overflow: auto">
                        <input type="hidden" name="id_fas" class="id_fas">
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Nama Pabrik:</label>
                            <input type="text" name="nama" class="form-control mt-1" placeholder="Nama Pabrik" />
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Alamat Pabrik:</label>
                            <textarea name="alamat" rows="5" class="form-control mt-1"
                                placeholder="Alamat Pabrik"></textarea>
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Provinsi:</label>
                            <input type="hidden" name="provinsi" class="input_provinsi_pabrik_modal">
                            <select class="form-control between-input-item-select   " style="margin-top: 10px"
                                id="provinsi_pabrik_modal">
                                <option value="">Pilih Provinsi</option>
                                @foreach ($dataProvinsi as $item)
                                <option value="{{ $item->kodeprovinsi }}||{{ $item->namaprovinsi }}">
                                    {{ $item->namaprovinsi }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Kabupaten / Kota:</label>
                            <input type="hidden" name="kab_kota" class="input_kabupaten_pabrik_modal">
                            <select name="kab_kota" class="form-control between-input-item-select   "
                                style="margin-top: 10px" id="kabupaten_pabrik_modal">
                                <option value="">Pilih Kabupaten / Kota</option>
                            </select>
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Kode Pos:</label>
                            <input type="number" name="kode_pos" class="form-control mt-1"
                                placeholder="Kode Pos Pabrik" />
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Status Milik:</label>
                            <select name="status_milik" class="form-control between-input-item-select   "
                                style="margin-top: 10px" id="status_milik_modal">
                                <option value="">Pilih Status Milik</option>
                                @foreach ($dataStatusPabrik as $item)
                                <option value="{{ $item->ref_id }}">
                                    {{ $item->ref_desc }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn" style="background-color: #6370E7;color: #fff;">Simpan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="modal-edit-outlet" class="modal myModal">
        <div class="modal overflow-hidden">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Outlet</h5>
                        <span style="font-size: 1.5rem;" class="close" data-modal="modal-edit-outlet">&times;</span>
                    </div>
                    <div class="modal-body" style="max-height: 62vh;overflow: auto">
                        <input type="hidden" name="id_fas" class="id_fas">
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Nama Outlet:</label>
                            <input type="text" name="nama" class="form-control mt-1" placeholder="Nama Outlet" />
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Alamat Outlet:</label>
                            <textarea name="alamat" rows="5" class="form-control mt-1"
                                placeholder="Alamat Outlet"></textarea>
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Provinsi:</label>
                            <input type="hidden" name="provinsi" class="input_provinsi_outlet_modal">
                            <select class="form-control" style="margin-top: 10px" id="provinsi_outlet_modal">
                                <option value="">Pilih Provinsi</option>
                                @foreach ($dataProvinsi as $item)
                                <option value="{{ $item->kodeprovinsi }}||{{ $item->namaprovinsi }}">
                                    {{ $item->namaprovinsi }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Kabupaten / Kota:</label>
                            <input type="hidden" name="kab_kota" class="input_kabupaten_outlet_modal">
                            <select name="kab_kota" class="form-control" style="margin-top: 10px"
                                id="kabupaten_outlet_modal">
                                <option value="">Pilih Kabupaten / Kota</option>
                            </select>
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Kode Pos:</label>
                            <input type="number" name="kode_pos" class="form-control mt-1"
                                placeholder="Kode Pos Outlet" />
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn" style="background-color: #6370E7;color: #fff;">Simpan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="modal-edit-penyelia" class="modal myModal">
        <div class="modal overflow-hidden">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Penyelia</h5>
                        <span style="font-size: 1.5rem;" class="close" data-modal="modal-edit-penyelia">&times;</span>
                    </div>
                    <div class="modal-body" style="max-height: 62vh;overflow: auto">
                        <input type="hidden" name="id_penyelia" class="id_penyelia">
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Nama Penyelia:</label>
                            <input type="text" name="nama" class="form-control mt-1" placeholder="Nama Penyelia" />
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> No KTP:</label>
                            <input type="text" name="no_ktp" class="form-control mt-1" placeholder="No KTP" />
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> No Sertifikat:</label>
                            <input type="text" name="no_sertifikat" class="form-control mt-1"
                                placeholder="No Sertifikat" />
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Tanggal Sertifikat:</label>
                            <input type="date" name="tgl_sertifikat" class="form-control mt-1" />
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> No SK:</label>
                            <input type="text" name="no_sk" class="form-control mt-1" />
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Tanggal SK:</label>
                            <input type="date" name="tgl_sk" class="form-control mt-1" />
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Nomor Kontak Penyelia:</label>
                            <input type="number" name="no_kontak" class="form-control mt-1" />
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Agama:</label>
                            <select class="form-control " style="margin-top: 10px" id="agama" name="agama">
                                <option value="">Pilih Agama</option>
                                @foreach ($get_agama as $agama)
                                <option value="{{ $agama->value }}">
                                    {{ $agama->text }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> File KTP (File JPG, JPEG, PNG
                                Maksimal 2MB)</label>
                            <input type="file" name="file_ktp" class="form-control mt-1 input-file-modal" />
                            <div class="alert alert-danger mt-1 alert-ktp-big" style="display: none;" role="alert">
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn" style="background-color: #6370E7;color: #fff;">Simpan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('mobile.component.loader')

    @include('mobile.partials.js')

    @include('mobile.page.keagamaan.islam.pendaftaran_halal.js')

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('mobile/assets/js/plugins/jquery.accordion-form.min.js') }}"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/fancybox/3.5.7/jquery.fancybox.min.js"></script>

    <script>
        let next = false;

        $(document).ready(function() {
            // Set Dokumen in Local Storage
            let formGetData = new FormData();
            formGetData.set('url', 'referensi/jenis_dokumen');
            manage_data('{{ route('registered.halal.pendaftaran_halal.get.data') }}', formGetData).then((
                response) => {
                    localStorage.setItem("jenis_dokumen", JSON.stringify(response.datas), false);
                    // Set Status Milik / Status Pabrik in Local Storage
                    formGetData.set('url', 'referensi/status_pabrik');
                    manage_data('{{ route('registered.halal.pendaftaran_halal.get.data') }}', formGetData)
                        .then((response) => {
                            localStorage.setItem("status_milik", JSON.stringify(response.datas), false);
                        }).catch(response => {
                            errorSynchronous(response);
                        });
                }).catch(response => {
                errorSynchronous(response);
            });

            setTimeout(() => {
                $('.between-input-item-select').select2();
            }, 500);

            $(document).on('change', '#provinsi_pabrik', function() {
                $('.input_provinsi_pabrik').val(this.value.split('||')[1])
                kabupaten_list(this, null, false, this.value.split('||')[0], '#kabupaten_pabrik');
            })

            $(document).on('change', '#provinsi_pabrik_modal', function() {
                $('.input_provinsi_pabrik_modal').val(this.value.split('||')[1])
                kabupaten_list(this, null, false, this.value.split('||')[0], '#kabupaten_pabrik_modal');
            })

            $(document).on('change', '#provinsi_outlet', function() {
                $('.input_provinsi_outlet').val(this.value.split('||')[1])
                kabupaten_list(this, null, false, this.value.split('||')[0], '#kabupaten_outlet');
            })

            $(document).on('change', '#provinsi_outlet_modal', function() {
                $('.input_provinsi_outlet_modal').val(this.value.split('||')[1])
                kabupaten_list(this, null, false, this.value.split('||')[0], '#kabupaten_outlet_modal');
            })
        })

        $(document).on('submit', 'form', function(e) {
            e.preventDefault();
        })

        function kabupaten_list(el, value = null, disabled = false, provinsi_id = null, selector, select2 = true) {
            let provinsi = $(el);
            let kabupaten = $(selector);
            provinsi.prop('disabled', true);
            kabupaten.prop('disabled', true);
            kabupaten.empty();

            let data = new FormData();
            data.append('url', `kabupaten?kodeprovinsi=${provinsi_id}`)

            return $.ajax({
                type: "POST",
                url: "{{ route('registered.halal.pendaftaran_halal.get.data') }}",
                data: data,
                processData: false,
                contentType: false,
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

                    $.each(response.datas, function(index, row) {
                        kabupaten.append($('<option>', {
                            value: row.namakabupaten,
                            text: row.namakabupaten
                        }));
                    });

                    if (value !== null && value !== '') {
                        kabupaten.val(value);
                    }

                    provinsi.removeAttr('disabled');

                    kabupaten.removeAttr('disabled');
                    if (select2) {
                        kabupaten.select2("destroy").select2();
                    }
                },
                error: function(response) {
                    kabupaten.append($('<option>', {
                        value: '',
                        text: "Pilih Kabupaten/Kota"
                    }));

                    provinsi.removeAttr('disabled');
                    kabupaten.removeAttr('disabled');
                    if (select2) {
                        kabupaten.select2("destroy").select2();
                    }
                }
            });
        }

        function reset_select2(selector, text_first = null, data = null, name_text = 'ref_desc', name_value = 'ref_id') {
            const el = $(selector).empty();
            if (text_first) {
                el.append($('<option>', {
                    value: '',
                    text: text_first
                }));

                if (data) {
                    $.each(JSON.parse(localStorage.getItem(data)), function(index, row) {
                        el.append($('<option>', {
                            value: row[name_text],
                            text: row[name_value]
                        }));
                    });
                }
            }
        }

        function reset_select2_not_empty(id, text) {
            $("#" + id).select2("val", "");
            $('#select2-' + id + '-container').attr('title', text)
            $('#select2-' + id + '-container').html(text)
        }

        $('#form').on('submit', function(e) {
            e.preventDefault();
            if ($('.id_pu').val().length < 1) {
                register_umk_nib();
                // next = true;
                // navigate($('.button-reg-umk-nib').attr('step_number'), $('.button-reg-umk-nib').attr('step_back'));
            } else {
                next = true;
                navigate($('.button-reg-umk-nib').attr('step_number'), $('.button-reg-umk-nib').attr('step_back'));
            }
        })

        function register_umk_nib() {
            const form = new FormData($('#form')[0]);
            const validation = {
                'userid': 'required',
                'nib': 'required',
                'nama_pj': 'required',
                'no_kontak_pj': 'required',
                'email_pj': 'required',
            };

            const msg_error = {
                'nama_pj.required': 'The nama penanggung jawab field is required',
                'no_kontak_pj.required': 'The no kontak penanggung jawab field is required',
                'email_pj.required': 'The email penanggung jawab field is required',
                'userid.required': 'The email field is required',
                'nib.required': 'The nib field is required',
            };

            form.append('validate', JSON.stringify(validation));
            form.append('msg_error', JSON.stringify(msg_error));
            form.append('url', 'pu/nib');

            manage_data('{{ route('registered.halal.pendaftaran_halal.store.api') }}', form).then((response) => {
                $('.id_pu').val(response.datas.data.data_pu.id_pu);
                localStorage.setItem('nib', form.get('nib'));

                let formPengajuan = new FormData();
                formPengajuan.append('url', `reg_selfdeclare/reg?userid=${response.datas.data.data_pu.email}`);

                manage_data('{{ route("registered.halal.pendaftaran_halal.get.data") }}', formPengajuan).then((response) => {
                    const table_pengajuan = $('.table-pengajuan tbody');
                    table_pengajuan.empty();
                    response.datas.data.forEach(e => {
                        table_pengajuan.append(`<tr>  
                                        <td>${e.merek_dagang ?? ''}</td>
                                        <td>${e.status_desc.ref_desc}</td>
                                    </tr>`)
                    });
                    next = true;
                    $('.button-reg-umk-nib').html('Lanjut');
                    // navigate($('.button-reg-umk-nib').attr('step_number'), $('.button-reg-umk-nib').attr('step_back'));
                    $('.container-pengajuan').css('display', 'block');
                    syncLegal(true, 'pu/aspek_legal?id_pu=' + $('.id_pu').val() + '&page=1&size=1000');
                    stop_loading();
                }).catch(response => {
                    errorSynchronous(response);
                });

            }).catch(response => {
                errorSynchronous(response);
            });
        }

        // Legal
        $('#form-2').on('submit', function(e) {
            e.preventDefault();
            const form = new FormData($('#form-2')[0]);
            form.append('id_pu', $('.id_pu').val());
            const validation = {
                'id_pu': 'required',
                'jenis_surat': 'required',
                'no_surat': 'required',
                'tgl_surat': 'required',
                'masa_berlaku': 'required',
                'instansi_penerbit': 'required',
            };

            if (form.get('jenis_surat_lainnya')) {
                validation['jenis_surat_lainnya'] = 'required'
            }

            const msg_error = {
                'tgl_surat.required': 'The tanggal surat field is required',
            };

            form.append('validate', JSON.stringify(validation));
            form.append('msg_error', JSON.stringify(msg_error));
            form.append('url', 'pu/aspek_legal');

            manage_data('{{ route('registered.halal.pendaftaran_halal.store.api') }}', form).then((response) => {
                $('#form-2')[0].reset();
                notification_success('Berhasil menambahkan legal');
                reset_select2_not_empty('jenis_dokumen', 'Pilih Jenis Dokumen');
                syncLegal(true, 'pu/aspek_legal?id_pu=' + $('.id_pu').val() + '&page=1&size=1000');
            }).catch(response => {
                errorSynchronous(response);
            });
        })

        function edit_legal(modal) {
            let formGet = $('.form-' + parse_name_modal(modal));
            let form = new FormData(formGet[0]);
            form.append('id_pu', $('.id_pu').val());
            const validation = {
                'id_legal': 'required',
                'id_pu': 'required',
                'jenis_surat': 'required',
                'no_surat': 'required',
                'tgl_surat': 'required',
                'masa_berlaku': 'required',
                'instansi_penerbit': 'required',
            };

            if (form.get('jenis_surat') == 'LGL07') {
                validation['jenis_surat_lainnya'] = 'required';
            }else{
                validation['jenis_surat_lainnya'] = 'nullable|string';
                form.set('jenis_surat_lainnya', '');
            }

            const msg_error = {
                'tgl_surat.required': 'The tanggal surat field is required',
            };

            form.append('validate', JSON.stringify(validation));
            form.append('msg_error', JSON.stringify(msg_error));
            form.append('url', 'pu/aspek_legal/' + form.get('id_legal'));

            manage_data('{{ route('registered.halal.pendaftaran_halal.update.api') }}', form).then((response) => {
                formGet[0].reset();
                $('input[name="jenis_surat_lainnya"]').addClass('d-none').removeAttr('required', 'required');
                $(modal).removeClass('show');
                notification_success('Berhasil mengubah legal');
                syncLegal(true, 'pu/aspek_legal?id_pu=' + $('.id_pu').val() + '&page=1&size=1000');
            }).catch(response => {
                errorSynchronous(response);
            });
        }

        function parse_select_jenis_dokumen(jenis_surat, jenis_surat_lainnya = null){
            if (jenis_surat == 'LGL07') {
                $('input[name="jenis_surat_lainnya"]').removeClass('d-none').attr('required', 'required');
            }else{
                $('input[name="jenis_surat_lainnya"]').addClass('d-none').removeAttr('required', 'required').val();
            }
        }

        function hapus_legal(id) {
            if (confirm('Apakah anda yakin akan menghapus legal ini?')) {
                const validation = {
                    'id_pu': 'required',
                    'id_legal': 'required',
                };
                const form = new FormData();
                form.append('id_pu', $('.id_pu').val());
                // form.append('id_pu', '1500CB32-0BB7-4CB7-9E43-E55EA7FEFE28');
                form.append('id_legal', id);
                form.append('url', 'pu/aspek_legal/' + id);
                form.append('validate', JSON.stringify(validation));

                manage_data('{{ route('registered.halal.pendaftaran_halal.delete.api') }}', form).then((response) => {
                    notification_success('Berhasil menghapus legal');
                    syncLegal(true, 'pu/aspek_legal?id_pu=' + $('.id_pu').val() + '&page=1&size=1000');
                }).catch(response => {
                    notification_error('Gagal menghapus legal');
                });
            }
        }

        // Pabrik
        $('#form-3').on('submit', function(e) {
            e.preventDefault();
            const form = new FormData($('#form-3')[0]);
            form.append('id_pu', $('.id_pu').val());
            // form.append('id_pu', '1500CB32-0BB7-4CB7-9E43-E55EA7FEFE28');
            form.append('negara', 'Indonesia');
            const validation = {
                'id_pu': 'required',
                'nama': 'required',
                'alamat': 'required',
                'kab_kota': 'required',
                'provinsi': 'required',
                'negara': 'required',
                'kode_pos': 'required',
                'status_milik': 'required',
            };

            const msg_error = {
                'nama.required': 'The nama pabrik/fasilitas field is required',
                'alamat.required': 'The alamat pabrik/fasilitas field is required',
                'kab_kota.required': 'The kabupaten/kota field is required',
                'provinsi.required': 'The provinsi field is required',
                'negara.required': 'The negara field is required',
                'kode_pos.required': 'The kode pos field is required',
                'status_milik.required': 'The status milik field is required',
            };

            form.append('validate', JSON.stringify(validation));
            form.append('msg_error', JSON.stringify(msg_error));
            form.append('url', 'pu/pabrik');

            manage_data('{{ route('registered.halal.pendaftaran_halal.store.api') }}', form).then((response) => {
                $('#form-3')[0].reset();
                reset_select2_not_empty('provinsi_pabrik', 'Pilih Provinsi');
                reset_select2_not_empty('status_milik', 'Pilih Status Milik');
                reset_select2('#kabupaten_pabrik', 'Pilih Kabupaten/Kota');
                $('.input_provinsi_pabrik').val('')
                notification_success('Berhasil menambahkan Fasilitas/Pabrik');
                syncPabrikFasilitas(true, 'pu/pabrik?id_pu=' + $('.id_pu').val() + '&page=1&size=1000', '.table-pabrik-fasilitas tbody', true, 'hapus_pabrik_fasilitas', 'id_fas');
            }).catch(response => {
                errorSynchronous(response);
            });
        })

        function edit_pabrik_fasilitas(modal) {
            let formGet = $('.form-' + parse_name_modal(modal));
            let form = new FormData(formGet[0]);
            form.append('id_pu', $('.id_pu').val());
            form.append('negara', 'Indonesia');
            const validation = {
                'id_pu': 'required',
                'id_fas': 'required',
                'nama': 'required',
                'alamat': 'required',
                'kab_kota': 'required',
                'provinsi': 'required',
                'negara': 'required',
                'kode_pos': 'required',
                'status_milik': 'required',
            };

            const msg_error = {
                'nama.required': 'The nama pabrik/fasilitas field is required',
                'alamat.required': 'The alamat pabrik/fasilitas field is required',
                'kab_kota.required': 'The kabupaten/kota field is required',
                'provinsi.required': 'The provinsi field is required',
                'negara.required': 'The negara field is required',
                'kode_pos.required': 'The kode pos field is required',
                'status_milik.required': 'The status milik field is required',
            };

            form.append('validate', JSON.stringify(validation));
            form.append('msg_error', JSON.stringify(msg_error));
            form.append('url', 'pu/pabrik/' + form.get('id_fas'));

            manage_data('{{ route('registered.halal.pendaftaran_halal.update.api') }}', form).then((response) => {
                formGet[0].reset();
                $(modal).removeClass('show');
                notification_success('Berhasil mengubah Fasilitas/Pabrik');
                syncPabrikFasilitas(true, 'pu/pabrik?id_pu=' + $('.id_pu').val() + '&page=1&size=1000', '.table-pabrik-fasilitas tbody', true, 'hapus_pabrik_fasilitas', 'id_fas');
            }).catch(response => {
                errorSynchronous(response);
            });
        }

        function parse_select_pabrik(data, modal) {
            parse_select_modal('.input_provinsi_pabrik_modal', '#provinsi_pabrik_modal', '.input_kabupaten_pabrik_modal',
                '#kabupaten_pabrik_modal', modal);
        }

        function hapus_pabrik_fasilitas(id) {
            if (confirm('Apakah anda yakin akan menghapus pabrik/fasilitas ini?')) {
                const validation = {
                    'id_pu': 'required',
                    'id_fas': 'required',
                };
                const form = new FormData();
                form.append('id_pu', $('.id_pu').val());
                form.append('id_fas', id);
                form.append('url', 'pu/pabrik/' + id);
                form.append('validate', JSON.stringify(validation));

                manage_data('{{ route('registered.halal.pendaftaran_halal.delete.api') }}', form).then((response) => {
                    syncPabrikFasilitas(false, 'pu/pabrik?id_pu=' + $('.id_pu').val() + '&page=1&size=1000');
                    notification_success('Berhasil menghapus Pabrik/Fasilitas');
                }).catch(response => {
                    errorSynchronous(response);
                });
            }
        }

        // Outlet
        $('#form-4').on('submit', function(e) {
            e.preventDefault();
            const form = new FormData($('#form-4')[0]);
            form.append('id_pu', $('.id_pu').val());
            // form.append('id_pu', '1500CB32-0BB7-4CB7-9E43-E55EA7FEFE28');
            form.append('negara', 'Indonesia');
            const validation = {
                'id_pu': 'required',
                'nama': 'required',
                'alamat': 'required',
                'kab_kota': 'required',
                'provinsi': 'required',
                'negara': 'required',
                'kode_pos': 'required',
            };

            const msg_error = {
                'nama.required': 'The nama Outlet field is required',
                'alamat.required': 'The alamat Outlet field is required',
                'kab_kota.required': 'The kabupaten/kota field is required',
                'provinsi.required': 'The provinsi field is required',
                'negara.required': 'The negara field is required',
                'kode_pos.required': 'The kode pos field is required',
            };

            form.append('validate', JSON.stringify(validation));
            form.append('msg_error', JSON.stringify(msg_error));
            form.append('url', 'pu/outlet');

            manage_data('{{ route('registered.halal.pendaftaran_halal.store.api') }}', form).then((response) => {
                $('#form-4')[0].reset();
                notification_success('Berhasil menambahkan Outlet');
                reset_select2_not_empty('provinsi_outlet', 'Pilih Provinsi');
                reset_select2('#kabupaten_outlet', 'Pilih Kabupaten/Kota');
                $('.input_provinsi_outlet').val('')
                syncOutlet(true, 'pu/outlet?id_pu=' + $('.id_pu').val() + '&page=1&size=1000', '.table-outlet tbody', true, 'hapus_outlet', 'id_fas');
            }).catch(response => {
                errorSynchronous(response);
            });
        })

        function parse_select_outlet(data, modal) {
            parse_select_modal('.input_provinsi_outlet_modal', '#provinsi_outlet_modal', '.input_kabupaten_outlet_modal',
                '#kabupaten_outlet_modal', modal);
        }

        function edit_outlet(modal) {
            let formGet = $('.form-' + parse_name_modal(modal));
            let form = new FormData(formGet[0]);
            form.append('id_pu', $('.id_pu').val());
            form.append('negara', 'Indonesia');
            const validation = {
                'id_fas': 'required',
                'id_pu': 'required',
                'nama': 'required',
                'alamat': 'required',
                'kab_kota': 'required',
                'provinsi': 'required',
                'negara': 'required',
                'kode_pos': 'required',
            };

            const msg_error = {
                'nama.required': 'The nama Outlet field is required',
                'alamat.required': 'The alamat Outlet field is required',
                'kab_kota.required': 'The kabupaten/kota field is required',
                'provinsi.required': 'The provinsi field is required',
                'negara.required': 'The negara field is required',
                'kode_pos.required': 'The kode pos field is required',
            };

            form.append('validate', JSON.stringify(validation));
            form.append('msg_error', JSON.stringify(msg_error));
            form.append('url', 'pu/outlet/' + form.get('id_fas'));

            manage_data('{{ route('registered.halal.pendaftaran_halal.update.api') }}', form).then((response) => {
                formGet[0].reset();
                notification_success('Berhasil mengubah Outlet');
                $(modal).removeClass('show');
                syncOutlet(true, 'pu/outlet?id_pu=' + $('.id_pu').val() + '&page=1&size=1000', '.table-outlet tbody', true, 'hapus_outlet', 'id_fas');
            }).catch(response => {
                errorSynchronous(response);
            });
        }

        function hapus_outlet(id) {
            if (confirm('Apakah anda yakin akan menghapus outlet ini?')) {
                const validation = {
                    'id_pu': 'required',
                    'id_fas': 'required',
                };
                const form = new FormData();
                form.append('id_pu', $('.id_pu').val());
                // form.append('id_pu', '1500CB32-0BB7-4CB7-9E43-E55EA7FEFE28');
                form.append('id_fas', id);
                form.append('url', 'pu/outlet/' + id);
                form.append('validate', JSON.stringify(validation));

                manage_data('{{ route('registered.halal.pendaftaran_halal.delete.api') }}', form).then((response) => {
                    syncOutlet(true, 'pu/outlet?id_pu=' + $('.id_pu').val() + '&page=1&size=1000', '.table-outlet tbody', true, 'hapus_outlet', 'id_fas');
                    notification_success('Berhasil menghapus Outlet');
                }).catch(response => {
                    errorSynchronous(response);
                });
            }
        }

        // Penyelia
        $('#form-5').on('submit', function(e) {
            e.preventDefault();
            const form = new FormData($('#form-5')[0]);

            // Upload Foto KTP
            const formUpload = new FormData();
            formUpload.append('file', form.get('file_ktp'));
            formUpload.append('name_folder', 'ktp_halal');
            form.delete('file_ktp');
            manage_data('{{ route('registered.halal.pendaftaran_halal.upload.api') }}', formUpload).then((
                response) => {
                    form.set('file_ktp', response.datas);
                    form.append('id_pu', $('.id_pu').val());
                    // form.append('id_pu', '1500CB32-0BB7-4CB7-9E43-E55EA7FEFE28');
                    const validation = {
                        'id_pu': 'required',
                        'nama': 'required',
                        'no_ktp': 'required',
                        'no_sertifikat': 'required',
                        'tgl_sertifikat': 'required',
                        'no_sk': 'required',
                        'tgl_sk': 'required',
                        'no_kontak': 'required',
                        'file_ktp': 'required',
                        'agama': 'required',
                    };

                    const msg_error = {
                        'nama.required': 'The nama penyelia field is required',
                        'tgl_sertifikat.required': 'The tanggal sertifikat field is required',
                        'tgl_sk.required': 'The tanggal sk field is required',
                    };

                    form.append('validate', JSON.stringify(validation));
                    form.append('msg_error', JSON.stringify(msg_error));
                    form.append('url', 'pu/penyelia');

                    manage_data('{{ route('registered.halal.pendaftaran_halal.store.api') }}', form).then((
                        response) => {
                        $('#form-5')[0].reset();
                        reset_select2_not_empty('agama', 'Pilih Agama');
                        notification_success('Berhasil menambahkan Penyelia');
                        syncPenyelia(true, 'pu/penyelia?id_pu='+ $('.id_pu').val() +'&page=1&size=1000', '.table-penyelia tbody', true, 'hapus_penyelia', 'id_penyelia');
                    }).catch(response => {
                        errorSynchronous(response);
                    });
                }).catch(response => {
                errorSynchronous(response);
            });
        })

        function edit_penyelia(modal) {
            let formGet = $('.form-' + parse_name_modal(modal));
            let form = new FormData(formGet[0]);
            form.append('id_pu', $('.id_pu').val());
            // Upload Foto KTP
            if ($('.input-file-modal').val()) {
                const formUpload = new FormData();
                formUpload.append('file', form.get('file_ktp'));
                formUpload.append('name_folder', 'ktp_halal');
                form.delete('file_ktp');
                manage_data('{{ route('registered.halal.pendaftaran_halal.upload.api') }}', formUpload).then((
                response) => {
                    form.set('file_ktp', response.datas);
                    update_penyelia(form, formGet, modal)
                }).catch(response => {
                    errorSynchronous(response);
                });
            } else {
                form.set('file_ktp', $('.a-file_ktp-modal-edit-penyelia').attr('href'));
                update_penyelia(form, formGet, modal)
            }
        }

        function update_penyelia(form, formGet, modal) {
            const validation = {
                'id_pu': 'required',
                'id_penyelia': 'required',
                'nama': 'required',
                'no_ktp': 'required',
                'no_sertifikat': 'required',
                'tgl_sertifikat': 'required',
                'no_sk': 'required',
                'tgl_sk': 'required',
                'no_kontak': 'required',
                'file_ktp': 'required',
                'agama': 'required',
            };

            const msg_error = {
                'nama.required': 'The nama penyelia field is required',
                'tgl_sertifikat.required': 'The tanggal sertifikat field is required',
                'tgl_sk.required': 'The tanggal sk field is required',
            };

            form.append('validate', JSON.stringify(validation));
            form.append('msg_error', JSON.stringify(msg_error));
            form.append('url', 'pu/penyelia/' + form.get('id_penyelia'));

            manage_data('{{ route('registered.halal.pendaftaran_halal.update.api') }}', form).then((response) => {
                formGet[0].reset();
                notification_success('Berhasil mengubah penyelia');
                $(modal).removeClass('show');
                $(modal + ' .a-open-file').remove();
                syncPenyelia(true, 'pu/penyelia?id_pu='+ $('.id_pu').val() +'&page=1&size=1000', '.table-penyelia tbody', true, 'hapus_penyelia', 'id_penyelia');
            }).catch(response => {
                errorSynchronous(response);
            });
        }

        function hapus_penyelia(id) {
            if (confirm('Apakah anda yakin akan menghapus penyelia ini?')) {
                const validation = {
                    'id_pu': 'required',
                    'id_penyelia': 'required',
                };
                const form = new FormData();
                form.append('id_pu', $('.id_pu').val());
                // form.append('id_pu', '1500CB32-0BB7-4CB7-9E43-E55EA7FEFE28');
                form.append('id_penyelia', id);
                form.append('url', 'pu/penyelia/' + id);
                form.append('validate', JSON.stringify(validation));

                manage_data('{{ route('registered.halal.pendaftaran_halal.delete.api') }}', form).then((response) => {
                    syncPenyelia(true, 'pu/penyelia?id_pu='+ $('.id_pu').val() +'&page=1&size=1000', '.table-penyelia tbody', true, 'hapus_penyelia', 'id_penyelia');
                    notification_success('Berhasil menghapus Penyelia');
                }).catch(response => {
                    errorSynchronous(response);
                });
            }
        }

        // Other
        function parse_select_modal(input_provinsi, select_provinsi, input_kabupaten, select_kabupaten, modal) {
            $(select_provinsi).select2();
            let input_provinsi_result = $(input_provinsi).val();
            const options = $(select_provinsi + ' option');

            if (input_provinsi_result) {
                for (let i = 0; i < options.length; i++) {
                    if ($(options[i]).attr('value').split('||')[1] == input_provinsi_result) {
                        $(options[i]).attr('selected', 'selected')
                    }
                }

                kabupaten_list(select_provinsi, null, false, $(select_provinsi).val().split('||')[0], select_kabupaten,
                    false).then((response) => {
                    let input_kabupaten_result = $(input_kabupaten).val().replace(' ', '_').toLowerCase();
                    if (input_kabupaten_result) {
                        let selectKab = $( modal + ' select[name="kab_kota"]');
                        selectKab.empty();
                        $.each(response.datas, function(index, row) {
                            if (row.namakabupaten.replace(' ', '_').toLowerCase() ==
                                input_kabupaten_result) {
                                selectKab.append($('<option>', {
                                    value: row.namakabupaten,
                                    text: row.namakabupaten
                                }).prop('selected', true));
                            } else {
                                selectKab.append($('<option>', {
                                    value: row.namakabupaten,
                                    text: row.namakabupaten
                                }));
                            }
                        });
                        selectKab.select2();
                    }
                });
            }

        }

        $('.select-jenis-dokumen').on('change', function() {
            if ($(this).val() == 'LGL07') {
                $('input[name="jenis_surat_lainnya"]').removeClass('d-none').attr('required', 'required');
            } else {
                $('input[name="jenis_surat_lainnya"]').addClass('d-none').removeAttr('required', 'required').val();
            }
        })

        $('.submit-btn').on('click', function() {
            if (total_datas['total_penyelia'] > 0) {
                localStorage.setItem('id_pu', $('.id_pu').val());
                $('.submit-btn').prop('disabled', true);
                Swal.fire({
                    title: 'Selamat Pendaftaran Berhasil!',
                    html: `<p style='font-weight: 500;'>Nomor NIB Anda:</p><h1 style='color: #DB3C59;font-weight: 700;font-size: 2rem;'>` +
                        localStorage.getItem('nib') +
                        `</h1><br><p style='font-size: 14px;'>klik <strong style='color: #5A8BDC;'>Lanjut</strong> untuk pengajuan sertifikasi halal, klik <strong style='color: #5A8BDC;'>Batal</strong> untuk membatalkan</p>`,
                    icon: 'success',
                    showCancelButton: true,
                    confirmButtonColor: '#3085d6',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Lanjut',
                    cancelButtonText: 'Batal',
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "{{ route('registered.halal.reg_selfdeclare') }}"
                    } else {
                        localStorage.clear();
                        window.location.href = "{{ route('public.agama.islam') }}"
                    }
                })
                localStorage.removeItem('nib');
                $('.submit-btn').prop('disabled', false);
            }else{
                notification_error('Harus memiliki penyelia')
            }
        })
    </script>

    <script>
        const navigateToFormStep = (stepNumber) => {
            document.querySelectorAll(".form-step").forEach((formStepElement) => {
                formStepElement.classList.add("d-none");
            });
            document.querySelectorAll(".form-stepper-list").forEach((formStepHeader) => {
                formStepHeader.classList.add("form-stepper-unfinished");
                formStepHeader.classList.remove("form-stepper-active", "form-stepper-completed");
            });

            document.querySelector("#step-" + stepNumber).classList.remove("d-none");

            const formStepCircle = document.querySelector('li[step="' + stepNumber + '"]');

            formStepCircle.classList.remove("form-stepper-unfinished", "form-stepper-completed");
            formStepCircle.classList.add("form-stepper-active");

            for (let index = 0; index < stepNumber; index++) {
                const formStepCircle = document.querySelector('li[step="' + index + '"]');
                if (formStepCircle) {
                    formStepCircle.classList.remove("form-stepper-unfinished", "form-stepper-active");
                    formStepCircle.classList.add("form-stepper-completed");
                }
            }
        };

        function navigate(step_number, step_back, step_next) {
            if (step_back || step_next) {
                navigateToFormStep(step_number);
            } else {
                if (next) {
                    navigateToFormStep(step_number);
                }
            }
            next = false;
        }

        $('.btn-navigate-form-step').on('click', function() {
            navigate($(this).attr('step_number'), $(this).attr('step_back'), check_next(this));
        })

        function check_next(el) {
            let step = $(el).attr('data-step');
            if (step) {
                if (total_datas['total_' + step] > 0) {
                    let functionEl = $(el).attr('data-sync') ?? null;
                    if (functionEl) {
                        if (functionEl == 'syncPabrikFasilitas') {
                            syncPabrikFasilitas(true, 'pu/pabrik?id_pu=' + $('.id_pu').val() + '&page=1&size=1000', '.table-pabrik-fasilitas tbody', true, 'hapus_pabrik_fasilitas', 'id_fas');
                        }else if(functionEl == 'syncOutlet'){
                            syncOutlet(true, 'pu/outlet?id_pu=' + $('.id_pu').val() + '&page=1&size=1000', '.table-outlet tbody', true, 'hapus_outlet', 'id_fas');
                        }else if(functionEl == 'syncPenyelia'){
                            syncPenyelia(true, 'pu/penyelia?id_pu='+ $('.id_pu').val() +'&page=1&size=1000', '.table-penyelia tbody', true, 'hapus_penyelia', 'id_penyelia');
                        }
                    }

                    return true;
                } else {
                    notification_error('Anda harus memiliki ' + step)
                    return false;
                }
            } else {
                return false;
            }
        }
    </script>

</body>

</html>