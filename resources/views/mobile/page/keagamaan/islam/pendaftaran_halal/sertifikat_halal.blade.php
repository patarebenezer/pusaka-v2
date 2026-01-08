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
            padding-bottom: 50px;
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
            border-left: 2px dashed #6370E7;
        }

        .StepProgress-item.is-done::after {
            text-align: center;
            height: 15px;
            width: 15px;
            border: 0px;
            background: linear-gradient(to right, #6370E7, #41D8BF);
        }

        .StepProgress-item.current::before {
            border-left: 2px dashed #6370E7;
        }

        .StepProgress-item.current::after {
            text-align: center;
            height: 15px;
            width: 15px;
            border: 0px;
            background: linear-gradient(to right, #6370E7, #41D8BF);
        }

        .StepProgress strong {
            display: block;
        }

        .button-linear {
            background: linear-gradient(to right, #6370E7, #41D8BF);
            color: white;
            border-radius: 12px !important;
        }

        .button-secondary {
            background: #D9D9D9;
            color: #575B82;
            border-radius: 12px !important;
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
            width: 100% !important;
        }

        .select2-container--default .select2-selection--single {
            border-radius: 12px;
        }

        input[name="nib_check"],
        input#kode_fasilitas {
            width: 75% !important;
        }

        #cek_nib {
            margin-bottom: 0;
        }

        .alert {
            position: relative;
            padding: 1rem 1rem;
            margin-bottom: 1rem;
            border: 1px solid transparent;
            border-radius: 0.25rem;
        }

        .alert-primary {
            color: #084298;
            background-color: #cfe2ff;
            border-color: #b6d4fe;
        }

        .alert-danger {
            color: #842029;
            background-color: #f8d7da;
            border-color: #f5c2c7;
        }

        a.disabled {
            pointer-events: none;
            cursor: default;
            opacity: .8;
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
        }

        .card {
            position: relative;
            display: flex;
            flex-direction: column;
            min-width: 0;
            word-wrap: break-word;
            background-color: #fff;
            background-clip: border-box;
            border: 1px solid rgba(0, 0, 0, .125);
            border-radius: 0.25rem;
            padding: 1.5rem 1rem;
            text-align: center;
        }

        .text-muted {
            color: #858796 !important;
        }

        #input-page::-webkit-inner-spin-button,
        #input-page::-webkit-outer-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        #input-page {
            -moz-appearance: textfield;
        }

        /*
        .step-paginate{
            background: transparent;
            padding: 5px 10px;
            border: 1px solid #dee2e6;
            border-radius: 0;
            margin: 5px 0;
            cursor: pointer;
            color: #5C87DF;
        }

        .step-paginate:hover{
            background-color: #e9ecef;
        } */
    </style>

    <main class="main-wrapper">

        <div class="container">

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

                <div class="list-group pb-3">
                    <div id="container-form">
                        <ul class="StepProgress">
                            <!-- Step 1 -->
                            <li class="StepProgress-item current">
                                <div class="list-group-item py-3" data-acc-step>
                                    <button type="button"
                                        class="btn btn--block btn--radius btn--size-xlarge button-linear text-center btn-label"
                                        style="width:100%; height: 48px; margin-top:-15px" id="btn_1" data-change="true">Data
                                        Pengajuan</button>
                                    <div data-acc-content>
                                        <form id="form">
                                            <input type="hidden" name="userid" class="email-nib">
                                            <div class="my-1">
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> NIB:</label>
                                                    <div class="input-group mt-1">
                                                        <input type="number" class="form-control" id="nib"
                                                            name="nib_check" placeholder="NIB">
                                                        <button type="button"
                                                            class="btn btn--block btn--radius btn--size-xlarge button-linear text-center"
                                                            style="height: 48px" id="cek_nib">Cari</button>
                                                    </div>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Projek:</label>
                                                    <select class="form-control between-input-item-select select-projek"
                                                        style="margin-top: 10px" id="projek" name="kbli">
                                                        <option value="">Pilih Proyek</option>
                                                    </select>
                                                </div>
                                                <div class="message-cek-projek"></div>
                                                <p>tombol submit untuk validasi modal, validasi pabrik, validasi outlet
                                                </p>
                                                <button type="submit"
                                                    class="btn btn--block btn--radius btn--size-xlarge button-linear text-center float-right mb-2 button-cek-projek">Submit</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </li>
                            <!-- Step 2 -->
                            <li class="StepProgress-item">
                                <div class="list-group-item py-3" data-acc-step sy>
                                    <button type="button"
                                        class="btn btn--block btn--radius btn--size-xlarge button-secondary text-center btn-label" data-change="false"
                                        style="width:100%; height: 48px; margin-top:-15px" id="btn_2">Pengajuan
                                        Sertifikasi</button>
                                    <div data-acc-content>
                                        <form id="form-2">
                                            {{-- <input type="hidden" name="id_reg" class="id_reg" value="329623"> --}}
                                            <input type="hidden" name="id_reg" class="id_reg">
                                            <div class="my-1">
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Kode Fasilitas:</label>
                                                    <div class="input-group mt-1">
                                                        <input type="text" class="form-control" id="kode_fasilitas"
                                                            placeholder="Kode Fasilitas" name="kode_fac" required>
                                                        <button type="button"
                                                            class="btn btn--block btn--radius btn--size-xlarge button-linear text-center"
                                                            style="height: 48px" id="kode_fasilitas">Cari</button>
                                                    </div>
                                                    <div class="container-valid" style="display: none;">
                                                        <hr>
                                                        <span class="text-muted">
                                                            Fasilitator
                                                            <h6 style="color: #5a5c69 !important;" class="fac_name">
                                                                Ahmad</h6>
                                                            <small>* Pastikan anda melengkapi isian pengajuan sertifikat
                                                                halal dan mengkirimkan pengajuan untuk memperoleh
                                                                fasiltasi sertifikasi halal</small>
                                                            <button type="button" class="btn"
                                                                style="display: block;background-color: #E74A3B;width: 100%;color: #fff;margin-top: 1rem;"
                                                                onclick="hapus_kode_fasilitasi()">Hapus</button>
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Area Pemasaran:</label>
                                                    <select class="form-control between-input-item-select"
                                                        style="margin-top: 10px" id="area_pemasaran"
                                                        name="area_pemasaran" required>
                                                        <option value="">Pilih Area Pemasaran</option>
                                                        @foreach ($area_pemasarans as $area)
                                                        <option value="{{ $area->ref_id }}">{{ $area->ref_desc }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Jenis Layanan:</label>
                                                    <select class="form-control between-input-item-select"
                                                        style="margin-top: 10px" id="jenis_layanan" name="jenis_layanan"
                                                        required>
                                                        <option value="">Pilih Jenis Layanan</option>
                                                        @foreach ($layanan_selfdeclares as $layanan)
                                                        <option value="{{ $layanan->ref_id }}">
                                                            {{ $layanan->ref_desc }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Jenis Produk:</label>
                                                    <select class="form-control between-input-item-select"
                                                        style="margin-top: 10px" id="jenis_produk" name="jenis_produk"
                                                        required>
                                                        <option value="">Pilih Jenis Produk</option>
                                                    </select>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Merek Dagang:</label>
                                                    <div class="input-group mt-1">
                                                        <input type="text" class="form-control" name="merek_dagang"
                                                            placeholder="Merek Dagang" required>
                                                    </div>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Lembaga
                                                        Pendamping:</label>
                                                    <select class="form-control between-input-item-select"
                                                        style="margin-top: 10px" id="lembaga_pendamping"
                                                        name="id_lembaga" required>
                                                        <option value="">Pilih Lembaga Pendamping</option>
                                                        @foreach ($lembaga_pendampings as $lembaga)
                                                        <option value="{{ $lembaga->id_lp }}">
                                                            {{ $lembaga->nama_lembaga }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Pendamping:</label>
                                                    <select class="form-control between-input-item-select"
                                                        style="margin-top: 10px" id="pendamping" name="lph_id" required>
                                                        <option value="">Pilih Pendamping</option>
                                                    </select>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Lokasi Pendamping:</label>
                                                    <select class="form-control between-input-item-select"
                                                        style="margin-top: 10px" id="lokasi_pendamping"
                                                        name="lokasi_pendamping" required>
                                                        <option value="">Pilih Lokasi Pendamping</option>
                                                        <option value="Provinsi">Provinsi</option>
                                                        <option value="Kabupaten">Kabupaten</option>
                                                    </select>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Email Penanggung
                                                        Jawab:</label>
                                                    <div class="input-group mt-1">
                                                        <input type="email" class="form-control" name="email_pj"
                                                            placeholder="Email Penanggung Jawab" required>
                                                    </div>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Nama Penanggung
                                                        Jawab:</label>
                                                    <div class="input-group mt-1">
                                                        <input type="text" class="form-control" name="nama_pj"
                                                            placeholder="Nama Penanggung Jawab" required>
                                                    </div>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> No Kontak Penanggung
                                                        Jawab:</label>
                                                    <div class="input-group mt-1">
                                                        <input type="number" class="form-control" name="no_kontak_pj"
                                                            placeholder="No Kontak Penanggung Jawab" required>
                                                    </div>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> No Permohonan:</label>
                                                    <div class="input-group mt-1">
                                                        <input type="text" class="form-control" name="no_permohonan"
                                                            placeholder="No Permohonan" required>
                                                    </div>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Tanggal Permohonan:</label>
                                                    <div class="input-group mt-1">
                                                        <input type="date" class="form-control" name="tgl_mohon"
                                                            placeholder="Tanggal Permohonan" required>
                                                    </div>
                                                </div>
                                                <button type="submit"
                                                    class="btn btn--block btn--radius btn--size-xlarge button-linear text-center float-right mb-2 button-pengajuan-sertifikat"
                                                    style="margin-top: -10px;">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </li>
                            <!-- Step 3 -->
                            <li class="StepProgress-item">
                                <div class="list-group-item py-3" data-acc-step>
                                    <button type="button"
                                        class="btn btn--block btn--radius btn--size-xlarge button-secondary text-center btn-label" data-change="false"
                                        style="width:100%; height: 48px; margin-top:-15px" id="btn_3">Dokumen
                                        Persyaratan</button>
                                    <div data-acc-content>
                                        <form id="form-9">
                                            <div class="my-1">
                                                <p><span style="color: #e74a3b">Info:</span> File yang akan di upload
                                                    hanya dengan extention XLSX, PDF dan JPG dan kapasitas maksimal 50
                                                    Mb untuk sekali Upload</p>
                                                <br>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Sistem Jaminan Produk Halal
                                                        (SJPH)</label>
                                                    <div class="input-group mt-1">
                                                        <input type="file" class="form-control input-dokumen-sjph"
                                                            name="sjph" required accept=".xlsx,.pdf,.jpg">
                                                    </div>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Izin Edar
                                                        (PIRT/MD/ML/UMOT/UKOT) atau Izin industri lainnya atas produk
                                                        yang dihasilkan dari dinas/instansi terkait</label>
                                                    <div class="input-group mt-1">
                                                        <input type="file" class="form-control input-dokumen-izin-edar"
                                                            name="izin_edar" required accept=".xlsx,.pdf,.jpg">
                                                    </div>
                                                </div>
                                                <button type="submit"
                                                    class="btn btn--block btn--radius btn--size-xlarge button-linear text-center float-right mb-2 button-pengajuan-sertifikat"
                                                    style="margin-top: -10px;">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </li>
                            <!-- Step 4 -->
                            <li class="StepProgress-item">
                                <div class="list-group-item py-3" data-acc-step>
                                    <button type="button"
                                        class="btn btn--block btn--radius btn--size-xlarge button-secondary text-center btn-label" data-change="false"
                                        style="width:100%; height: 48px; margin-top:-15px" id="btn_4">Registrasi
                                        Aspek Legal
                                    </button>
                                    <div data-acc-content>
                                        <h2 class="my-1">Legal Dimiliki</h2>
                                        <div class="table-responsive">
                                            <table class="table-legal">
                                                <thead>
                                                    <tr>
                                                        <td>Id Legal</td>
                                                        <td>Jenis</td>
                                                        <td>No Dokumen</td>
                                                        <td>Tanggal</td>
                                                        <td>Masa Berlaku</td>
                                                        <td>Instanti Penerbit</td>
                                                    </tr>
                                                </thead>
                                                <tbody>

                                                </tbody>
                                            </table>
                                        </div>
                                        <hr>
                                        <form id="form-10">
                                            <div class="my-1" style="margin-bottom: 1rem;">
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span>Id Legal :</label>
                                                    <div class="input-group mt-1">
                                                        <input type="text" class="form-control id-legal"
                                                            name="id_legal" placeholder="Id Legal">
                                                    </div>
                                                </div>
                                                <button type="submit"
                                                    class="btn btn--block btn--radius btn--size-xlarge button-linear text-center float-right mb-2 -mt-1">Tambah Legal</button>

                                                <div class="container" style="margin-top: 3rem;">
                                                    <h2 style="margin-bottom: .8rem;">Legal yang telah ditambahkan</h2>
                                                    <div class="table-responsive">
                                                        <table class="table-legal-registered">
                                                            <thead>
                                                                <tr>
                                                                    <td>Id Legal</td>
                                                                    <td>Jenis</td>
                                                                    <td>No Dokumen</td>
                                                                    <td>Tanggal</td>
                                                                    <td>Masa Berlaku</td>
                                                                    <td>Instanti Penerbit</td>
                                                                    <td>Action</td>
                                                                </tr>
                                                            </thead>
                                                            <tbody>

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </li>
                            <!-- Step 5 -->
                            <li class="StepProgress-item">
                                <div class="list-group-item py-3" data-acc-step>
                                    <button type="button"
                                        class="btn btn--block btn--radius btn--size-xlarge button-secondary text-center btn-label" data-change="false"
                                        style="width:100%; height: 48px; margin-top:-15px" id="btn_5">Registrasi Pabrik
                                    </button>
                                    <div data-acc-content>
                                        <h2 class="my-1">Pabrik Dimiliki</h2>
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
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                        <hr>
                                        <form id="form-11">
                                            <div class="my-1" style="margin-bottom: 1rem;">
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span>Id Pabrik :</label>
                                                    <div class="input-group mt-1">
                                                        <input type="text" class="form-control"
                                                            name="id_fas" placeholder="Id Pabrik">
                                                    </div>
                                                </div>
                                                <button type="submit"
                                                    class="btn btn--block btn--radius btn--size-xlarge button-linear text-center float-right mb-2 -mt-1">Tambah Pabrik</button>

                                                <div class="container" style="margin-top: 3rem;">
                                                    <h2 style="margin-bottom: .8rem;">Pabrik telah ditambahkan</h2>
                                                    <div class="table-responsive">
                                                        <table class="table-pabrik-registered">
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
                                                            <tbody>

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </li>
                            <!-- Step 6 -->
                            <li class="StepProgress-item">
                                <div class="list-group-item py-3" data-acc-step>
                                    <button type="button"
                                        class="btn btn--block btn--radius btn--size-xlarge button-secondary text-center btn-label" data-change="false"
                                        style="width:100%; height: 48px; margin-top:-15px" id="btn_6">Registrasi Outlet
                                    </button>
                                    <div data-acc-content>
                                        <h2 class="my-1">Outlet Dimiliki</h2>
                                        <div class="table-responsive">
                                            <table class="table-outlet">
                                                <thead>
                                                    <tr>
                                                        <th>Id Outlet</th>
                                                        <th>Nama</th>
                                                        <th>Alamat</th>
                                                        <th>Kabupatan/Kota</th>
                                                        <th>Provinsi</th>
                                                        <th>Negara</th>
                                                        <th>Kode Pos</th>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                        <hr>
                                        <form id="form-12">
                                            <div class="my-1" style="margin-bottom: 1rem;">
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span>Id Outlet :</label>
                                                    <div class="input-group mt-1">
                                                        <input type="text" class="form-control"
                                                            name="id_fas" placeholder="Id Outlet">
                                                    </div>
                                                </div>
                                                <button type="submit"
                                                    class="btn btn--block btn--radius btn--size-xlarge button-linear text-center float-right mb-2 -mt-1">Tambah Outlet</button>

                                                <div class="container" style="margin-top: 3rem;">
                                                    <h2 style="margin-bottom: .8rem;">Outlet telah ditambahkan</h2>
                                                    <div class="table-responsive">
                                                        <table class="table-outlet-registered">
                                                            <thead>
                                                                <tr>
                                                                    <th>Id Outlet</th>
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
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </li>
                            <!-- Step 7 -->
                            <li class="StepProgress-item">
                                <div class="list-group-item py-3" data-acc-step>
                                    <button type="button"
                                        class="btn btn--block btn--radius btn--size-xlarge button-secondary text-center btn-label" data-change="false"
                                        style="width:100%; height: 48px; margin-top:-15px" id="btn_7">Registrasi Penyelia
                                    </button>
                                    <div data-acc-content>
                                        <h2 class="my-1">Penyelia Dimiliki</h2>
                                        <div class="table-responsive">
                                            <table class="table-penyelia">
                                                <thead>
                                                    <tr>
                                                        <tr>
                                                            <th>Id Penyelia</th>
                                                            <th>Nama</th>
                                                            <th>No KTP</th>
                                                            <th>No Sertifikat</th>
                                                            <th>Tanggal Sertifikat</th>
                                                            <th>No SK</th>
                                                            <th>Tanggal SK</th>
                                                            <th>No Kontak</th>
                                                            <th>File KTP</th>
                                                            <th>Agama</th>
                                                        </tr>
                                                    </tr>
                                                </thead>
                                                <tbody></tbody>
                                            </table>
                                        </div>
                                        <hr>
                                        <form id="form-13">
                                            <div class="my-1" style="margin-bottom: 1rem;">
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span>Id Penyelia :</label>
                                                    <div class="input-group mt-1">
                                                        <input type="text" class="form-control"
                                                            name="id_penyelia" placeholder="Id Penyelia">
                                                    </div>
                                                </div>
                                                <button type="submit"
                                                    class="btn btn--block btn--radius btn--size-xlarge button-linear text-center float-right mb-2 -mt-1">Tambah Penyelia</button>

                                                <div class="container" style="margin-top: 3rem;">
                                                    <h2 style="margin-bottom: .8rem;">Penyelia telah ditambahkan</h2>
                                                    <div class="table-responsive">
                                                        <table class="table-penyelia-registered">
                                                            <thead>
                                                                <tr>
                                                                    <th>Id Penyelia</th>
                                                                    <th>Tanggal Sertifikat</th>
                                                                    <th>Tanggal SK</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody></tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </li>
                            <!-- Step 8 -->
                            <li class="StepProgress-item">
                                <div class="list-group-item py-3" data-acc-step>
                                    <button type="button"
                                        class="btn btn--block btn--radius btn--size-xlarge button-secondary text-center btn-label" data-change="false"
                                        style="width:100%; height: 48px; margin-top:-15px" id="btn_8">Registrasi
                                        Bahan
                                    </button>
                                    <div data-acc-content>
                                        <div style="display: flex;margin-top: 1rem;">
                                            <div style="width: 60%">Silakan klik tombol 'Cari Bahan' untuk mencari
                                                bahan
                                                bersertikat halal</div>
                                            <div style="width: 35%;position: relative;">
                                                <button type="button" class="btn"
                                                    style="background-color: #6370E7;color: #fff;"
                                                    data-modal="modal-cari-bahan" onclick="open_modal(this)">Cari
                                                    Bahan</button>
                                            </div>
                                        </div>
                                        <hr>
                                        <form id="form-3">
                                            <div class="my-1" style="margin-bottom: 1rem;">
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Jenis Bahan:</label>
                                                    <div class="input-group mt-1">
                                                        <input type="radio" name="jenis_bahan" value="DIRAGUKAN"
                                                            id="jenis_diragukan">
                                                        <label style="margin-left: 5px;" for="jenis_diragukan">Diragukan
                                                            - Harus Bersertifikat Halal (contoh Gula, Terigu)</label>
                                                        <br>
                                                        <input type="radio" name="jenis_bahan" value="TIDAKDIRAGUKAN"
                                                            id="jenis_tidak_diragukan">
                                                        <label style="margin-left: 5px;"
                                                            for="jenis_tidak_diragukan">Tidak Diragukan (contoh Air
                                                            Murni, Telur Segar, Susu Murni, Jeruk, Mentimun)</label>
                                                    </div>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Nama Bahan:</label>
                                                    <div class="input-group mt-1">
                                                        <input type="text" class="form-control input-nama-bahan"
                                                            name="reg_nama_bahan" placeholder="Nama Bahan">
                                                    </div>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Merek Produk:</label>
                                                    <div class="input-group mt-1">
                                                        <input type="text" class="form-control" name="merek"
                                                            placeholder="Merek Produk">
                                                    </div>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Produsen:</label>
                                                    <div class="input-group mt-1">
                                                        <input type="text" class="form-control input-produsen"
                                                            name="produsen" placeholder="Produsen">
                                                    </div>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Nomor sertifikat
                                                        halal:</label>
                                                    <div class="input-group mt-1">
                                                        <input type="text" class="form-control input-no-sertifikat"
                                                            name="no_sertifikat_halal"
                                                            placeholder="Nomor sertifikat halal">
                                                    </div>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Masa Berlaku
                                                        Sertifikat:</label>
                                                    <div class="input-group mt-1">
                                                        <input type="date"
                                                            class="form-control input-tanggal-berlaku-sertifikat"
                                                            name="tgl_berlaku_sertifikat"
                                                            placeholder="Masa Berlaku Sertifikat">
                                                    </div>
                                                </div>
                                                <button type="submit"
                                                    class="btn btn--block btn--radius btn--size-xlarge button-linear text-center float-right mb-2 -mt-1 button-tambah-bahan">Tambah
                                                    Bahan</button>

                                                <div class="container" style="margin-top: 3rem;">
                                                    <h2 style="margin-bottom: .8rem;">Bahan Teregistrasi</h2>

                                                    <div class="table-responsive">
                                                        <table class="table-bahan">
                                                            <thead>
                                                                <tr>
                                                                    <th scope="col">No</th>
                                                                    <th scope="col">Nama Bahan</th>
                                                                    <th scope="col">Merk</th>
                                                                    <th scope="col">Produsen</th>
                                                                    <th scope="col">No. Sertifikasi Halal</th>
                                                                    <th scope="col">Tgl.Berlaku</th>
                                                                    <th scope="col">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </li>
                            <!-- Step 9 -->
                            <li class="StepProgress-item">
                                <div class="list-group-item py-3" data-acc-step>
                                    <button type="button"
                                        class="btn btn--block btn--radius btn--size-xlarge button-secondary text-center btn-label" data-change="false"
                                        style="width:100%; height: 48px; margin-top:-15px" id="btn_9">Registrasi
                                        Produk</button>
                                    <div data-acc-content>
                                        <form id="form-4">
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Klasifikasi Produk:</label>
                                                <select class="form-control between-input-item-select"
                                                    style="margin-top: 10px" id="klasifikasi_produk">
                                                    <option value="">Pilih Klasifikasi Produk</option>
                                                </select>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Rincian Produk:</label>
                                                <select class="form-control between-input-item-select"
                                                    style="margin-top: 10px" id="rincian_produk" name="koderincian">
                                                    <option value="">Pilih Rincian Produk</option>
                                                </select>
                                            </div>
                                            <div class="my-1" style="margin-bottom: 1rem;">
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Nama Produk:</label>
                                                    <div class="input-group mt-1">
                                                        <input type="text" class="form-control" name="reg_prod_name"
                                                            placeholder="Nama Produk">
                                                    </div>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Merek:</label>
                                                    <div class="input-group mt-1">
                                                        <input type="text" class="form-control" name="merek"
                                                            placeholder="Merek">
                                                    </div>
                                                </div>
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Foto Produk (File JPG,
                                                        JPEG,
                                                        PNG
                                                        Maksimal 2MB)</label>
                                                    <input type="file" name="foto_produk" class="form-control mt-1"
                                                        accept=".jpg,.jpeg,.png" />
                                                    <div class="alert alert-danger mt-1 alert-ktp-big"
                                                        style="display: none;" role="alert">
                                                    </div>
                                                </div>
                                                <button type="submit"
                                                    class="btn btn--block btn--radius btn--size-xlarge button-linear text-center float-right mb-2 -mt-1 button-create-produk">Create
                                                    Produk</button>

                                                <div class="container" style="margin-top: 3rem;">
                                                    <h2 style="margin-bottom: .8rem;">Produk Teregistrasi</h2>

                                                    <div class="table-responsive">
                                                        <table class="table table-produk">
                                                            <thead>
                                                                <tr>
                                                                    <th scope="col">No</th>
                                                                    <th scope="col">Nama Produk</th>
                                                                    <th scope="col">Rincian Produk</th>
                                                                    <th scope="col">Merk</th>
                                                                    <th scope="col">Foto Produk</th>
                                                                    <th scope="col">Bahan Digunakan</th>
                                                                    <th scope="col">Input Bahan</th>
                                                                    <th scope="col">Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </li>
                            <!-- Step 10 -->
                            <li class="StepProgress-item">
                                <div class="list-group-item py-3" data-acc-step>
                                    <button type="button"
                                        class="btn btn--block btn--radius btn--size-xlarge button-secondary text-center btn-label" data-change="false"
                                        style="width:100%; height: 48px; margin-top:-15px" id="btn_10">Registrasi
                                        Narasi</button>
                                    <div data-acc-content>
                                        <form id="form-5">
                                            <div class="my-1">
                                                <div class="form-group mb-2">
                                                    <label><span style="color: red">*</span> Narasi:</label>
                                                    <div class="input-group mt-1">
                                                        <textarea class="form-control" id="exampleFormControlTextarea1"
                                                            rows="10" name="narasi" style="height: auto;"></textarea>
                                                    </div>
                                                </div>
                                                <button type="submit"
                                                    class="btn btn--block btn--radius btn--size-xlarge button-linear text-center float-right mb-2 button-simpan-narasi" style="margin-top: -10px;">Simpan
                                                    Narasi</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </li>
                            {{-- Step 11 --}}
                            <li class="StepProgress-item">
                                <div class="list-group-item py-3" data-acc-step>
                                    <button type="button"
                                        class="btn btn--block btn--radius btn--size-xlarge button-secondary text-center btn-label" data-change="false"
                                        style="width:100%; height: 48px; margin-top:-15px" id="btn_11">Surat
                                        Permohonan</button>
                                    <div data-acc-content>

                                        <form id="form-6">
                                            <div class="my-1">
                                                <div class="card" style="margin-bottom: 2rem;">
                                                    <h1>Surat Permohonan</h1>
                                                    <br>
                                                    <p style="text-align: left;">
                                                        Yth. Kepala BPJPH
                                                        <br>
                                                        Jakarta
                                                    </p>
                                                    <br>
                                                    <table class="table-border-none">
                                                        <tr>
                                                            <td>Nama (sesuai KTP)</td>
                                                            <td>:</td>
                                                            <td style="text-align: left;white-space: pre-line;display: block;width: 36vw;" class="nama_pemohon"></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Alamat (sesuai KTP)</td>
                                                            <td>:</td>
                                                            <td style="text-align: left;white-space: pre-line;display: block;width: 36vw;" class="alamat_pemohon"></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Jabatan</td>
                                                            <td>:</td>
                                                            <td style="text-align: left;white-space: pre-line;display: block;width: 36vw;" class="jabatan_pemohon"></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Nomor Kontak</td>
                                                            <td>:</td>
                                                            <td style="text-align: left;white-space: pre-line;display: block;width: 36vw;" class="no_kontak_pemohon">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Nama Perusahaan</td>
                                                            <td>:</td>
                                                            <td style="text-align: left;white-space: pre-line;display: block;width: 36vw;"
                                                                class="nama_perusahaan_pemohon"></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Alamat Perusahaan</td>
                                                            <td>:</td>
                                                            <td style="text-align: left;white-space: pre-line;display: block;width: 36vw;"
                                                                class="alamat_perusahaan_pemohon"></td>
                                                        </tr>
                                                    </table>
                                                    <br>
                                                    <p style="text-align: left;">Dengan ini mengajukan permohonan
                                                        sertifikat halal dengan pernyataan pelaku usaha.</p>
                                                    <p style="text-align: left;">Selain itu kami menyatakan bahwa:</p>
                                                    <ol style="text-align: left;margin-left: 2rem;">
                                                        <li style="list-style: auto;">Kami belum pernah mendapatkan
                                                            fasilitasi pembiayaan sertifikasi halal dan tidak
                                                            sedang/akan menerima fasilitasi pembiayaan sertifikasi halal
                                                            dari pihak mana pun;</li>
                                                        <li style="list-style: auto;">Kami bersedia untuk didampingi
                                                            oleh pendamping PPH dan bersedia untuk mencantumkan label
                                                            halal pada produk yang telah disertifikasi halal;</li>
                                                        <li style="list-style: auto;">Saya menjamin kebenaran
                                                            kelengkapan data dan dokumen yang menjadi persyaratan
                                                            penerimaan fasilitasi sertifikasi halal bagi pelaku usaha
                                                            mikro dan kecil dari Kementerian Agama RI;</li>
                                                    </ol>
                                                    <br>
                                                    <p style="text-align: left;">Apabila dikemudian hari data dan
                                                        informasi, serta pernyataan yang saya buat ini tidak benar dan
                                                        terbukti merugikan Negara, maka saya bersedia mengembalikan
                                                        biaya fasilitasi sertifikasi halal kepada Kas Negara dan/atau
                                                        BPJPH berhak membatalkan pengajuan permohonan sertifikat halal
                                                        secara sepihak.</p>
                                                    <br>
                                                    <p style="text-align: left;">Demikian surat permohonan ini dibuat
                                                        sebagai syarat pengajuan permohonan Sertifikat Halal dengan
                                                        pernyataan pelaku usaha. Atas perhatiannya kami ucapkan terima
                                                        kasih.</p>
                                                    <br>
                                                    <button
                                                        class="btn btn--block btn--radius btn--size-xlarge button-linear text-center float-right mb-1 button-submit-permohonan"
                                                        style="background-color: #4da3ff;color: #fff;margin-top: 2rem;"
                                                        type="submit">Setuju</button>
                                                    <button type="button" class="btn btn--block btn--radius btn--size-xlarge button-linear text-center float-right mb-1 button-preview-permohonan" style="background-color: #4da3ff;color: #fff;display: none;" onclick="open_modal(null, null, '#modal-preview-permohonan')">Preview Surat Permohonan</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </li>
                            {{-- Step 12 --}}
                            <li class="StepProgress-item">
                                <div class="list-group-item py-3" data-acc-step>
                                    <button type="button"
                                        class="btn btn--block btn--radius btn--size-xlarge button-secondary text-center btn-label" data-change="false"
                                        style="width:100%; height: 48px; margin-top:-15px" id="btn_12">Surat
                                        Pernyataan</button>
                                    <div data-acc-content>
                                        <form id="form-7">
                                            <div class="my-1">
                                                <div class="card" style="margin-bottom: 2rem;">
                                                    <h1>Surat Pernyataan</h1>
                                                    <table class="table-border-none">
                                                        <tr>
                                                            <td>Nama (sesuai KTP)</td>
                                                            <td>:</td>
                                                            <td style="text-align: left;white-space: pre-line;display: block;width: 36vw;" class="nama_pernyataan"></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Alamat (sesuai KTP)</td>
                                                            <td>:</td>
                                                            <td style="text-align: left;white-space: pre-line;display: block;width: 36vw;" class="alamat_pernyataan">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Jabatan</td>
                                                            <td>:</td>
                                                            <td style="text-align: left;white-space: pre-line;display: block;width: 36vw;" class="jabatan_pernyataan">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Nomor Kontak</td>
                                                            <td>:</td>
                                                            <td style="text-align: left;white-space: pre-line;display: block;width: 36vw;" class="no_kontak_pernyataan">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Nama Perusahaan</td>
                                                            <td>:</td>
                                                            <td style="text-align: left;white-space: pre-line;display: block;width: 36vw;"
                                                                class="nama_perusahaan_pernyataan"></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Alamat Perusahaan</td>
                                                            <td>:</td>
                                                            <td style="text-align: left;white-space: pre-line;display: block;width: 36vw;"
                                                                class="alamat_perusahaan_pernyataan"></td>
                                                        </tr>
                                                    </table>
                                                    <br>
                                                    <p style="text-align: left;">Dengan ini menyatakan :</p>
                                                    <ol style="text-align: left;margin-left: 2rem;">
                                                        <li style="list-style: auto;">Usaha kami telah berproduksi
                                                            minimal 1 tahun;</li>
                                                        <li style="list-style: auto;">Memiliki pendapatan tahunan
                                                            (omset) maksimal Rp. 500.000.000 (lima ratus juta rupiah)
                                                            yang dihitung berdasarkan pendapatan per bulan</li>
                                                    </ol>
                                                    <br>
                                                    <p style="text-align: left;">Apabila dikemudian hari data dan
                                                        informasi, serta pernyataan yang saya buat ini tidak benar dan
                                                        terbukti merugikan Negara, maka saya bersedia mengembalikan
                                                        biaya fasilitasi sertifikasi halal kepada Kas Negara dan/atau
                                                        BPJPH berhak membatalkan pengajuan permohonan sertifikat halal
                                                        secara sepihak.</p>
                                                    <br>
                                                    <p style="text-align: left;">Demikian surat pernyataan ini dibuat
                                                        sebagai syarat pengajuan permohonan Sertifikat Halal dengan
                                                        pernyataan pelaku usaha. Atas perhatiannya kami ucapkan terima
                                                        kasih.</p>
                                                    <br>
                                                    <button
                                                        class="btn btn--block btn--radius btn--size-xlarge button-linear text-center float-right mb-1 button-submit-pernyataan"
                                                        style="background-color: #4da3ff;color: #fff;margin-top: 2rem;"
                                                        type="submit">Setuju</button>
                                                    <button type="button" class="btn btn--block btn--radius btn--size-xlarge button-linear text-center float-right mb-1 button-preview-pernyataan" style="background-color: #4da3ff;color: #fff;display: none;" onclick="open_modal(null, null, '#modal-preview-pernyataan')">Preview Surat Pernyataan</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </li>
                            {{-- Step 13 --}}
                            <li class="StepProgress-item">
                                <div class="list-group-item py-3" data-acc-step>
                                    <button type="button"
                                        class="btn btn--block btn--radius btn--size-xlarge button-secondary text-center btn-label" data-change="false"
                                        style="width:100%; height: 48px; margin-top:-15px" id="btn_13">Pernyataan Pelaku
                                        Usaha</button>
                                    <div data-acc-content>
                                        <form id="form-8">
                                            <div class="my-1">
                                                <div class="card" style="margin-bottom: 2rem;">
                                                    <h1>Pernyataan Pelaku Usaha</h1>
                                                    <p style="margin-top: 1rem;">Yang bertandatangan di bawah ini
                                                        sebagai Pelaku Usaha :</p>
                                                    <table class="table-border-none">
                                                        <tr>
                                                            <td>Nama Pemilik Usaha</td>
                                                            <td>:</td>
                                                            <td style="text-align: left;white-space: pre-line;display: block;width: 36vw;" class="nama_pemilik_usaha">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Nama Usaha</td>
                                                            <td>:</td>
                                                            <td style="text-align: left;white-space: pre-line;display: block;width: 36vw;" class="nama_usaha"></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Alamat Usaha</td>
                                                            <td>:</td>
                                                            <td style="text-align: left;white-space: pre-line;display: block;width: 36vw;" class="alamat_usaha"></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Alamat Tempat Usaha</td>
                                                            <td>:</td>
                                                            <td style="text-align: left;white-space: pre-line;display: block;width: 36vw;" class="alamat_tempat_usaha">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td>Telpon</td>
                                                            <td>:</td>
                                                            <td style="text-align: left;white-space: pre-line;display: block;width: 36vw;" class="telpon"></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Email</td>
                                                            <td>:</td>
                                                            <td style="text-align: left;white-space: pre-line;display: block;width: 36vw;" class="email"></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Jenis Produk</td>
                                                            <td>:</td>
                                                            <td style="text-align: left;white-space: pre-line;display: block;width: 36vw;" class="jenis_produk">Pilih...
                                                            </td>
                                                        </tr>
                                                    </table>
                                                    <br>
                                                    <p style="text-align: left;">Dengan ini kami menyatakan,</p>
                                                    <ol style="text-align: left;margin-left: 2rem;">
                                                        <li style="list-style: auto;">Menggunakan bahan yang sudah
                                                            dipastikan kehalalannya</li>
                                                        <li style="list-style: auto;">Memproduksi dan mengolah produk
                                                            sesuai
                                                            dengan persyaratan kehalalan</li>
                                                        <li style="list-style: auto;">Menghasilkan produk yang
                                                            dipastikan
                                                            kehalalannya; dan</li>
                                                    </ol>
                                                    <br>
                                                    <p style="text-align: left;">Semua Informasi yang disampaikan dalam
                                                        akad/ikrar ini adalah benar. Apabila ditemukan dan/atau
                                                        dibuktikan
                                                        adanya penipuan/pemalsuan atas informasi yang kami sampaikan,
                                                        maka
                                                        kami bersedia dikenakan dan menerima penetapan sangsi.</p>
                                                    <br>
                                                    <p style="text-align: left;">Demikian akad/ikrar pernyataan Pelaku
                                                        Usaha
                                                        ini kami buat untuk digunakan secara semestinya</p>
                                                    <br>
                                                    <p style="text-align: left;">................................</p>
                                                    <span style="text-align: left;"
                                                        class="nama_penanggung_jawab_produk_halal"></span>
                                                    <br>
                                                    <p style="text-align: left;display: inline;">Penanggung Jawab Produk
                                                        Halal</p>
                                                    <button
                                                        class="btn btn--block btn--radius btn--size-xlarge button-linear text-center float-right mb-1 button-submit-pernyataan-pu"
                                                        style="background-color: #4da3ff;color: #fff;margin-top: 2rem;"
                                                        type="submit">Setuju</button>
                                                    <button type="button" class="btn btn--block btn--radius btn--size-xlarge button-linear text-center float-right mb-1 button-preview-pernyataan-pu" style="background-color: #4da3ff;color: #fff;display: none;margin-top: 1rem;" onclick="open_modal(null, null, '#modal-preview-pernyataan-pu')">Preview Surat Pernyataan Pelaku Usaha</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <p class="text-center mt-3"><span style="color: red">*</span>Isi Form di atas untuk
                        <b>Pendaftaran
                            Halal</b>
                    </p>

                </div>

            </div>

        </div>

    </main>

    <div id="modal-produk" class="modal myModal">
        <form id="add-bahan-produk">
            <div class="modal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Tambah Bahan</h5>
                            <span style="font-size: 1.5rem;" class="close" data-modal="modal-produk">&times;</span>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" name="id_reg_prod" class="id_reg_produk_bahan">
                            <div class="form-group mb-2">
                                <label><span style="color: red">*</span> Bahan:</label>
                                <select class="form-control between-input-item-select select-bahan-produk"
                                    style="margin-top: 10px" id="bahans" name="bahans[]" multiple>
                                    <option value="">Pilih Bahan</option>
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn"
                                style="background-color: #6370E7;color: #fff;">Simpan</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div id="modal-cari-bahan" class="modal myModal">
        <form id="cari-bahan-halal">
            <div class="modal">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">Cari Bahan</h5>
                            <span style="font-size: 1.5rem;" class="close" data-modal="modal-cari-bahan">&times;</span>
                        </div>
                        <div class="modal-body" style="max-height: 62vh;overflow: auto">
                            <div class="form-group mb-2"
                                style="display: flex;justify-content: space-between;align-items: center">
                                <input type="text" class="form-control nama-pencarian" name="reg_nama_bahan"
                                    placeholder="Ketik Nama Bahan/Produsen" style="width: 80%;">
                                <button type="submit" class="btn"
                                    style="background-color: #6370E7;color: #fff;margin: 0;">Cari</button>
                            </div>
                            <div style="display: flex;justify-content: space-between;margin-bottom: 10px;">
                                <span>Total didapatkan <span class="total_data_get">0</span> data,dihalaman <span
                                        class="hal-ke">0</span> dari <span class="total_page">0</span> halaman</span>
                                <div style="display: flex;height: fit-content;">
                                    <button type="button" class="button-paginate-left" style="margin-right: 5px;"
                                        disabled>
                                        <svg version="1.0" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 512.000000 512.000000" preserveAspectRatio="xMidYMid meet"
                                            style="width: 10px;transform: rotate(180deg)">

                                            <g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)"
                                                fill="#000000" stroke="none">
                                                <path d="M1400 5098 c-44 -17 -77 -44 -171 -137 -144 -143 -163 -177 -164
                                        -286 0 -58 5 -91 19 -120 13 -27 333 -355 995 -1018 l976 -977 -977 -978
                                        c-760 -760 -982 -987 -997 -1022 -14 -30 -21 -67 -21 -110 0 -103 29 -153 168
                                        -291 98 -97 127 -119 175 -137 73 -28 131 -28 204 -1 56 20 108 71 1230 1193
                                        1297 1296 1223 1214 1223 1346 0 132 74 50 -1223 1346 -1123 1123 -1174 1173
                                        -1230 1193 -72 26 -136 26 -207 -1z" />
                                            </g>
                                        </svg>
                                    </button>
                                    <input type="number" id="input-page" style="width: 2rem;" min="1" disabled>
                                    <button type="button" class="button-paginate-right" style="margin-left: 5px;"
                                        disabled>
                                        <svg version="1.0" xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 512.000000 512.000000" preserveAspectRatio="xMidYMid meet"
                                            style="width: 10px;">

                                            <g transform="translate(0.000000,512.000000) scale(0.100000,-0.100000)"
                                                fill="#000000" stroke="none">
                                                <path d="M1400 5098 c-44 -17 -77 -44 -171 -137 -144 -143 -163 -177 -164
                                        -286 0 -58 5 -91 19 -120 13 -27 333 -355 995 -1018 l976 -977 -977 -978
                                        c-760 -760 -982 -987 -997 -1022 -14 -30 -21 -67 -21 -110 0 -103 29 -153 168
                                        -291 98 -97 127 -119 175 -137 73 -28 131 -28 204 -1 56 20 108 71 1230 1193
                                        1297 1296 1223 1214 1223 1346 0 132 74 50 -1223 1346 -1123 1123 -1174 1173
                                        -1230 1193 -72 26 -136 26 -207 -1z" />
                                            </g>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table class="table-cari-bahan">
                                    <thead>
                                        <tr>
                                            <td>Nama Bahan</td>
                                            <td>Produsen</td>
                                            <td>No Sertifikat</td>
                                            <td>Berlaku Sampai</td>
                                            <td>Pilih</td>
                                        </tr>
                                    </thead>
                                    <tbody>

                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn"
                                style="background-color: #6370E7;color: #fff;">Simpan</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <div id="modal-edit-bahan" class="modal myModal">
        <div class="modal">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit bahan</h5>
                        <span style="font-size: 1.5rem;" class="close" data-modal="modal-edit-bahan">&times;</span>
                    </div>
                    <div class="modal-body" style="max-height: 62vh;overflow: auto">
                        <input type="hidden" name="id_reg_bahan">
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Jenis Bahan:</label>
                            <div class="input-group mt-1">
                                <input type="radio" name="jenis_bahan" value="DIRAGUKAN" id="jenis_diragukan_modal">
                                <label style="margin-left: 5px;" for="jenis_diragukan_modal">Diragukan
                                    - Harus Bersertifikat Halal (contoh Gula, Terigu)</label>
                                <br>
                                <input type="radio" name="jenis_bahan" value="TIDAKDIRAGUKAN"
                                    id="jenis_tidak_diragukan_modal">
                                <label style="margin-left: 5px;" for="jenis_tidak_diragukan_modal">Tidak Diragukan
                                    (contoh
                                    Air
                                    Murni, Telur Segar, Susu Murni, Jeruk, Mentimun)</label>
                            </div>
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Nama Bahan:</label>
                            <div class="input-group mt-1">
                                <input type="text" class="form-control input-nama-bahan" name="reg_nama_bahan"
                                    placeholder="Nama Bahan">
                            </div>
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Merek Produk:</label>
                            <div class="input-group mt-1">
                                <input type="text" class="form-control" name="merek" placeholder="Merek Produk">
                            </div>
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Produsen:</label>
                            <div class="input-group mt-1">
                                <input type="text" class="form-control input-produsen" name="produsen"
                                    placeholder="Produsen">
                            </div>
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Nomor sertifikat
                                halal:</label>
                            <div class="input-group mt-1">
                                <input type="text" class="form-control input-no-sertifikat" name="no_sertifikat_halal"
                                    placeholder="Nomor sertifikat halal">
                            </div>
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Masa Berlaku
                                Sertifikat:</label>
                            <div class="input-group mt-1">
                                <input type="date" class="form-control input-tanggal-berlaku-sertifikat"
                                    name="tgl_berlaku_sertifikat" placeholder="Masa Berlaku Sertifikat">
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

    <div id="modal-edit-produk" class="modal myModal">
        <div class="modal overflow-hidden">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Edit Produk</h5>
                        <span style="font-size: 1.5rem;" class="close" data-modal="modal-edit-produk">&times;</span>
                    </div>
                    <div class="modal-body" style="max-height: 62vh;overflow: auto">
                        <input type="hidden" name="id_reg_prod" class="id_reg_prod">
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Klasifikasi Produk:</label>
                            <select class="form-control between-input-item-select" style="margin-top: 10px"
                                id="klasifikasi_produk_modal">
                                <option value="">Pilih Klasifikasi Produk</option>
                            </select>
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Rincian Produk:</label>
                            <select class="form-control between-input-item-select" style="margin-top: 10px"
                                id="rincian_produk_modal" name="koderincian">
                                <option value="">Pilih Rincian Produk</option>
                            </select>
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Nama Produk:</label>
                            <div class="input-group mt-1">
                                <input type="text" class="form-control" name="reg_prod_name" placeholder="Nama Produk">
                            </div>
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Merek:</label>
                            <div class="input-group mt-1">
                                <input type="text" class="form-control" name="merek" placeholder="Merek">
                            </div>
                        </div>
                        <div class="form-group mb-2">
                            <label><span style="color: red">*</span> Foto Produk (File JPG,
                                JPEG,
                                PNG
                                Maksimal 2MB)</label>
                            <input type="file" name="foto_produk" class="form-control mt-1" class="input-foto-produk" />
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

    <div id="modal-preview-permohonan" class="modal myModal">
        <div class="modal overflow-hidden">
            <div class="modal-dialog">
                <div class="modal-content" style="min-height: 85vh">
                    <div class="modal-header">
                        <h5 class="modal-title">Surat Permohonan</h5>
                        <span style="font-size: 1.5rem;" class="close" data-modal="modal-preview-permohonan">&times;</span>
                    </div>
                    <div class="modal-body" style="max-height: 62vh;overflow: auto">
                        <iframe src="https://test.halal.go.id/photo/doc/Ikrar-329403.pdf"  frameBorder="0" scrolling="auto" height="100%" width="100%" style="height: 22rem;"></iframe>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn" style="background-color: #6370E7;color: #fff;">Simpan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="modal-preview-pernyataan" class="modal myModal">
        <div class="modal overflow-hidden">
            <div class="modal-dialog">
                <div class="modal-content" style="min-height: 85vh">
                    <div class="modal-header">
                        <h5 class="modal-title">Surat Pernyataan</h5>
                        <span style="font-size: 1.5rem;" class="close" data-modal="modal-preview-pernyataan">&times;</span>
                    </div>
                    <div class="modal-body" style="max-height: 62vh;overflow: auto">
                        <iframe src="https://test.halal.go.id/photo/doc/Ikrar-329403.pdf"  frameBorder="0" scrolling="auto" height="100%" width="100%" style="height: 22rem;"></iframe>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn" style="background-color: #6370E7;color: #fff;">Simpan</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="modal-preview-pernyataan-pu" class="modal myModal">
        <div class="modal overflow-hidden">
            <div class="modal-dialog">
                <div class="modal-content" style="min-height: 85vh">
                    <div class="modal-header">
                        <h5 class="modal-title">Surat Pernyataan Pelaku Usaha</h5>
                        <span style="font-size: 1.5rem;" class="close" data-modal="modal-preview-pernyataan-pu">&times;</span>
                    </div>
                    <div class="modal-body" style="max-height: 62vh;overflow: auto">
                        <iframe src="https://test.halal.go.id/photo/doc/Ikrar-329403.pdf"  frameBorder="0" scrolling="auto" height="100%" width="100%" style="height: 22rem;"></iframe>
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
        if (!localStorage.getItem('id_pu')) {
            window.location.href = "{{ route('registered.halal.registrasi_umk') }}";
        }

        let form;
        let total_data;

        $(document).ready(function() {
            var current_step;
            setTimeout(() => {
                // Active Select2
                $('.between-input-item-select').select2();
            }, 500);

            // Start Wizard
            $("#container-form").accWizard({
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
                    // console.log('oke')
                    return false;
                    // $('.current').removeClass('current').addClass('is-done')
                    //     .next().addClass("current");

                    // $(`#btn_${(current_step ? parseInt(current_step) : 1) + 1}`).removeClass('button-secondary').addClass(
                    //     'button-linear');

                    // // set current step
                    // console.log(current_step + ' belom')
                    // current_step = (current_step ? parseInt(current_step) : 1) + 1;
                    // console.log(current_step)
                    // console.log(typeof current_step)

                    // return true
                },
            });

            $('input[type="submit"]').val('Kirim Semua').on('click', kirim_selfdeclare).css('display', 'none').addClass('button-submit-all');
 
            $('a[data-acc-btn-next]').first().addClass('button-next-1').css('display', 'none');
            $('a[data-acc-btn-next]').eq(1).addClass('button-next-2').css('display', 'none');
            $('a[data-acc-btn-next]').eq(2).addClass('button-next-3').css('display', 'none');
            $('a[data-acc-btn-next]').eq(3).addClass('button-next-4');
            $('a[data-acc-btn-next]').eq(4).addClass('button-next-5');
            $('a[data-acc-btn-next]').eq(5).addClass('button-next-6');
            $('a[data-acc-btn-next]').eq(6).addClass('button-next-7'); // penyelia
            $('a[data-acc-btn-next]').eq(7).addClass('button-next-8');
            $('a[data-acc-btn-next]').eq(8).addClass('button-next-9');
            $('a[data-acc-btn-next]').eq(9).addClass('button-next-narasi').css('display', 'none');
            $('a[data-acc-btn-next]').eq(10).addClass('button-next-permohonan').css('display', 'none');
            $('a[data-acc-btn-next]').eq(11).addClass('button-next-pernyataan').css('display', 'none');
            $('a[data-acc-btn-next]').eq(12).addClass('button-next-pernyataan-pu').css('display', 'none');

            function syncButton(){
                for (let i = 1; i <= current_step; i++) {
                    $(`#btn_${i}`).removeClass('button-secondary').addClass('button-linear').parent().parent().addClass('is-done')
                }

                for (let index = 13; index > current_step; index--) {
                    $(`#btn_${index}`).removeClass('button-linear').addClass('button-secondary').parent().parent().removeClass('is-done')
                }
            }

            // On click next
            $('a[data-acc-btn-next]').on('click', function() {
                $('.current').removeClass('current').addClass('is-done')
                        .next().addClass("current");

                $(`#btn_${(current_step ? parseInt(current_step) : 1)}`).parent().removeClass('open').children('div[data-acc-content]').css('display', 'none');
                $(`#btn_${(current_step ? parseInt(current_step) : 1) + 1}`).removeClass('button-secondary').addClass('button-linear').parent().addClass('open').children('div[data-acc-content]').css('display', 'block');
                current_step = (current_step ? parseInt(current_step) : 1) + 1;
            });

            // On click back
            $('a[data-acc-btn-prev]').on('click', function() {
                $('.current').removeClass('current').removeClass('is-done')
                    .prev().addClass("current");

                $(`#btn_${(current_step ? parseInt(current_step) : 1)}`).removeClass('button-linear').addClass('button-secondary');
                $(`#btn_${(current_step ? parseInt(current_step) : 1) - 1}`).parent().addClass('open').children('div[data-acc-content]').css('display', 'block');
                
                current_step = (current_step ? parseInt(current_step) : 1) - 1;
            });

            $('.btn-label').on('click', function(){
                if ($(this).attr('data-change') == 'true') {
                    // Reset
                    $('.StepProgress-item').removeClass('current')
                    $('.btn-label').parent().children('div[data-acc-content]').css('display', 'none')
    
                    $(this).parent().parent().addClass('current');
                    $(this).removeClass('button-secondary').addClass('button-linear').css('display', 'block').parent().children('div[data-acc-content]').css('display', 'block');
                    current_step = parseInt($(this).attr('id').split('_')[1]);

                    if (current_step == 4) {
                        syncLegal(false, 'pu/aspek_legal?id_pu=' + localStorage.getItem('id_pu') + '&page=1&size=1000');
                        syncLegal(false, 'reg_selfdeclare/aspek_legal?id_reg='+ $('.id_reg').val() +'&page=1&size=1000', '.table-legal-registered tbody', true, 'hapus_legal_registered', 'id_reg_legal');
                    }else if(current_step == 5){
                        syncPabrikFasilitas(false, 'pu/pabrik?id_pu=' + localStorage.getItem('id_pu') + '&page=1&size=1000');
                        syncPabrikFasilitas(false, 'reg_selfdeclare/pabrik?id_reg='+ $('.id_reg').val() +'&page=1&size=1000', '.table-pabrik-registered tbody', true, 'hapus_pabrik_registered', 'id_pabrik', 'id_pabrik');
                    }else if(current_step == 6){
                        syncOutlet(false, 'pu/outlet?id_pu=' + localStorage.getItem('id_pu') + '&page=1&size=1000');
                        syncOutlet(false, 'reg_selfdeclare/outlet?id_reg='+ $('.id_reg').val() +'&page=1&size=1000', '.table-outlet-registered tbody', true, 'hapus_outlet_registered', 'id_pabrik');
                    }else if(current_step == 7){
                        syncPenyelia(false, 'pu/penyelia?id_pu=' + localStorage.getItem('id_pu') + '&page=1&size=1000');
                        syncPenyelia(false, 'reg_selfdeclare/penyelia?id_reg='+ $('.id_reg').val() +'&page=1&size=1000', '.table-penyelia-registered tbody', true, 'hapus_penyelia_registered', 'penyelia_id', false, false, false, false, false, false, false);
                    }

                    syncButton();
                }
            })

            $(document).on('change', '#klasifikasi_produk', function() {
                rincian_produk('#klasifikasi_produk', '#rincian_produk');
            })

            $(document).on('change', '#klasifikasi_produk_modal', function() {
                rincian_produk('#klasifikasi_produk_modal', '#rincian_produk_modal');
            })

            $('.button-next-3').on('click', () => {
                $('#btn_4').attr('data-change', 'true');
                syncLegal(false, 'pu/aspek_legal?id_pu=' + localStorage.getItem('id_pu') + '&page=1&size=1000');
                syncLegal(false, 'reg_selfdeclare/aspek_legal?id_reg='+ $('.id_reg').val() +'&page=1&size=1000', '.table-legal-registered tbody', true, 'hapus_legal_registered', 'id_reg_legal');
            });

            $('.button-next-4').on('click', () => {
                $('#btn_5').attr('data-change', 'true');
                syncPabrikFasilitas(false, 'pu/pabrik?id_pu=' + localStorage.getItem('id_pu') + '&page=1&size=1000');
                syncPabrikFasilitas(false, 'reg_selfdeclare/pabrik?id_reg='+ $('.id_reg').val() +'&page=1&size=1000', '.table-pabrik-registered tbody', true, 'hapus_pabrik_registered', 'id_pabrik', 'id_pabrik');
            })

            $('.button-next-5').on('click', () => {
                $('#btn_6').attr('data-change', 'true');
                syncOutlet(false, 'pu/outlet?id_pu=' + localStorage.getItem('id_pu') + '&page=1&size=1000');
                syncOutlet(false, 'reg_selfdeclare/outlet?id_reg='+ $('.id_reg').val() +'&page=1&size=1000', '.table-outlet-registered tbody', true, 'hapus_outlet_registered', 'id_pabrik');
            })

            $('.button-next-6').on('click', () => {
                $('#btn_7').attr('data-change', 'true');
                syncPenyelia(false, 'pu/penyelia?id_pu=' + localStorage.getItem('id_pu') + '&page=1&size=1000');
                syncPenyelia(false, 'reg_selfdeclare/penyelia?id_reg='+ $('.id_reg').val() +'&page=1&size=1000', '.table-penyelia-registered tbody', true, 'hapus_penyelia_registered', 'penyelia_id', false, false, false, false, false, false, false);
            })

            $('.button-next-7').on('click', function(){
                $('#btn_7').attr('data-change', 'true');
            })

            $('.button-next-8').on('click', function(){
                $('#btn_8').attr('data-change', 'true');
            })

            $('.button-next-9').on('click', function(){
                $('#btn_9').attr('data-change', 'true');
            })
        })


        $(document).on('submit', 'form', function(e) {
            e.preventDefault();
        })

        $('#form, #form-2, #form-3, #form-4, #add-bahan-produk').on('submit', function(e) {
            e.preventDefault();
        })

        // Step 1
        $('#cek_nib').click(function() {
            let value_nib = $('input[name="nib_check"]').val();
            if (value_nib) {
                let proyek = $('.select-projek');
                proyek.prop('disabled', true);
                proyek.empty();
                let form = new FormData();
                form.append('url', `oss?nib=${value_nib}`);

                manage_data('{{ route('registered.halal.pendaftaran_halal.get.data') }}', form).then((
                response) => {
                    $('.email-nib').val(response.datas.data.email)

                    form.set('url', `reg_selfdeclare/kbli?id_pu=${localStorage.getItem('id_pu')}`);
                    manage_data('{{ route('registered.halal.pendaftaran_halal.get.data') }}', form).then((
                        response) => {
                        proyek.append($('<option>', {
                            value: '',
                            text: "Pilih Proyek"
                        }));
                        $.each(response.datas.data.data_proyek, function(index, row) {
                            proyek.append($('<option>', {
                                value: row.kbli,
                                text: row.uraian_usaha
                            }));
                        });

                        proyek.removeAttr('disabled');
                        proyek.select2("destroy").select2();
                    }).catch(response => {
                        errorSynchronous(response);
                    });
                }).catch(response => {
                    proyek.append($('<option>', {
                        value: '',
                        text: "Pilih Proyek"
                    }));
                    proyek.removeAttr('disabled');
                    errorSynchronous(response);
                });
            } else {
                notification_error('NIB harus diisi');
            }
        })

        $('#form').on('submit', function(e) {
            e.preventDefault();
            const form = new FormData($('#form')[0]);

            if (form.get('userid') && form.get('kbli')) {
                const form_validasi = new FormData();
                const validation_validasi = {
                    'id_pu': 'required'
                }
                form_validasi.append('id_pu', localStorage.getItem('id_pu'));
                form_validasi.append('validate', JSON.stringify(validation_validasi));
                form_validasi.set('url', 'reg_selfdeclare/cek_modal');

                manage_data('{{ route('registered.halal.pendaftaran_halal.store.api') }}', form_validasi).then((
                    response) => {
                    form_validasi.set('url', 'reg_selfdeclare/cek_pabrik')
                    manage_data('{{ route('registered.halal.pendaftaran_halal.store.api') }}',
                        form_validasi).then((response) => {
                        form_validasi.set('url', 'reg_selfdeclare/cek_outlet')
                        manage_data('{{ route('registered.halal.pendaftaran_halal.store.api') }}',
                            form_validasi).then((response) => {

                            form.append('id_pu', $('.id_pu').val());
                            const validation = {
                                'userid': 'required',
                                'kbli': 'required',
                            };

                            const msg_error = {
                                'userid.required': 'The email field is required',
                                'kbli.required': 'The projek field is required',
                            };

                            form.append('validate', JSON.stringify(validation));
                            form.append('msg_error', JSON.stringify(msg_error));
                            form.append('url', 'reg_selfdeclare/reg');
                            
                            manage_data('{{ route("registered.halal.pendaftaran_halal.store.api") }}', form).then((response) => {
                                $('.id_reg').val(response.datas.data.id_reg);
                                localStorage.setItem('email', response.datas.data.email);
                                // Get Dokumen
                                const formGetDokumen = new FormData();
                                formGetDokumen.append('url', 'reg_selfdeclare/dokumen?id_reg=' + response.datas.data.id_reg);

                                manage_data('{{ route("registered.halal.pendaftaran_halal.get.data") }}', formGetDokumen).then((response) => {
                                    response.datas.data.forEach(res => {
                                        if (res.desk == 'Sistem Jaminan Produk Halal (SJPH)') {
                                            $('.input-dokumen-sjph').attr('data-id', res.dok_id)
                                            $('.input-dokumen-sjph').attr('data-tipe-dok', res.tipe_dok)
                                        }else{
                                            $('.input-dokumen-izin-edar').attr('data-id', res.dok_id)
                                            $('.input-dokumen-izin-edar').attr('data-tipe-dok', res.tipe_dok)
                                        }
                                    });

                                    $('.button-next-1').css('display', 'inline-block');
                                    $('.alert-danger').remove();
                                    $('.alert-primary').remove();
                                    $('.message-cek-projek').append( `<div class="alert alert-primary" role="alert">Valid, Silahkan tekan tombol next untuk ke step selanjutnya</div>`);                                    
                                    stop_loading();
                                }).catch(response => {
                                    errorSynchronous(response);
                                });
                            }).catch(response => {
                                $('.alert-danger').remove();
                                $('.alert-primary').remove();
                                $('.button-next-1').css('display', 'none');
                                errorSynchronous(response);
                            });
                        }).catch(response => {
                            errorSynchronous(response);
                        });
                    }).catch(response => {
                        errorSynchronous(response);
                    });
                }).catch(response => {
                    errorSynchronous(response);
                });
            } else {
                notification_error('Mohon diisi semua');
            }

        })

        // Step 2 
        $('button#kode_fasilitas').on('click', cek_kode_fasilitas)

        function cek_kode_fasilitas() {
            let kode = $('input#kode_fasilitas').val();
            if (kode) {
                const form = new FormData();
                form.append('url', 'referensi/fasilitasi?page=1&size=10&kode_fac=' + kode);
                manage_data('{{ route('registered.halal.pendaftaran_halal.get.data') }}', form).then((response) => {
                    if (response.datas.data.total_items > 0) {
                        $('input#kode_fasilitas').prop('disabled', true).attr('data-cek', true);
                        $('.fac_name').html(response.datas.data.datas[0].fac_name);
                        $('.container-valid').css('display', 'block');
                    } else {
                        notification_error('Kode tidak ditemukan atau masa berlaku ' + kode + ' telah habis!')
                    }
                })
            } else {
                notification_error('Kode fasilitas harus diisi')
            }
        }

        function hapus_kode_fasilitasi() {
            $('input#kode_fasilitas').val('');
            $('.container-valid').css('display', 'none');
            $('input#kode_fasilitas').removeAttr('disabled').attr('data-cek', false);
        }

        // Kedua
        $('#form-2').on('submit', function(){
            $('input#kode_fasilitas').removeAttr('disabled');
            let cari_kode = $('input#kode_fasilitas').attr('data-cek');
            if (cari_kode ? cari_kode == 'true' : false) {
                const form = new FormData($('#form-2')[0]);
                const validation = {
                    'id_reg' : 'required',
                    'kode_fac' : 'required',
                    'area_pemasaran' : 'required',
                    'email_pj' : 'required',
                    'jenis_produk' : 'required',
                    'merek_dagang' : 'required',
                    'nama_pj' : 'required',
                    'no_kontak_pj' : 'required',
                    'jenis_layanan' : 'required',
                    'lph_id' : 'required',
                    'id_lembaga' : 'required',
                    'no_permohonan' : 'required',
                    "tgl_mohon": "required",
                    "lokasi_pendamping": "required"
                };
    
                const msg_error = {
                    'id_lembaga.required' : 'The lembaga pendamping field is required',
                    'lph_id.required' : 'The pendamping field is required',
                    'email_pj.required' : 'The email penanggung jawab field is required',
                    'nama_pj.required' : 'The nama penanggung jawab field is required',
                    'no_kontak_pj.required' : 'The no kontak penanggung jawab field is required',
                };
    
                form.set('validate', JSON.stringify(validation));
                form.set('msg_error', JSON.stringify(msg_error));
                form.set('url', 'reg_selfdeclare/pengajuan_sertifikasi');
                
                manage_data('{{ route("registered.halal.pendaftaran_halal.store.api") }}', form).then((response) => {
                    $('.button-next-2').css('display', 'block');
                    notification_success('Berhasil Tersimpan');
                    $('input#kode_fasilitas').attr('disabled', 'disabled');
                    localStorage.setItem('jenis_produk', response.datas.data.jenis_produk);
    
                    // Get Klasifikasi Produk
                    klasifikasi_produk(response.datas.data.jenis_produk);
    
                    // Get Penyataan 
                    let form_get = new FormData();
                    form_get.append('id_reg', $('.id_reg').val());
                    form_get.append('id_pu', localStorage.getItem('id_pu'));
                    const validation = {
                        'id_pu' : 'required',
                        'id_reg' : 'required',
                    };
    
                    let data_get = {
                        'id_reg' : form_get.get('id_reg'),
                        'id_pu' : form_get.get('id_pu'),
                    };
    
                    form_get.append('validate', JSON.stringify(validation));
                    form_get.set('url', `reg_selfdeclare/surat_permohonan?id_reg=${$('.id_reg').val()}&id_pu=${localStorage.getItem('id_pu')}`);
                    form_get.set('data_get', JSON.stringify(data_get));
                    
                    manage_data('{{ route("registered.halal.pendaftaran_halal.get.data") }}', form_get, false).then((response) => {
                        $('.nama_pemohon').html(response.datas.data.nama);
                        $('.alamat_pemohon').html(response.datas.data.alamat);
                        $('.jabatan_pemohon').html(response.datas.data.jabatan);
                        $('.no_kontak_pemohon').html(response.datas.data.no_kontak);
                        $('.nama_perusahaan_pemohon').html(response.datas.data.namapu);
                        $('.alamat_perusahaan_pemohon').html(response.datas.data.alamat_pu);
                        
                        // Get Pernyataan
                        form_get.set('url', `reg_selfdeclare/surat_pernyataan?id_reg=${$('.id_reg').val()}&id_pu=${localStorage.getItem('id_pu')}`);
                        manage_data('{{ route("registered.halal.pendaftaran_halal.get.data") }}', form_get, false).then((response) => {
                            $('.nama_pernyataan').html(response.datas.data.nama);
                            $('.alamat_pernyataan').html(response.datas.data.alamat);
                            $('.jabatan_pernyataan').html(response.datas.data.jabatan);
                            $('.no_kontak_pernyataan').html(response.datas.data.no_kontak);
                            $('.nama_perusahaan_pernyataan').html(response.datas.data.namapu);
                            $('.alamat_perusahaan_pernyataan').html(response.datas.data.alamat_pu);
                            
                            // Get pernyataan Pelaku Usaha
                            form_get.set('url', `reg_selfdeclare/pernyataan_pu?id_reg=${$('.id_reg').val()}&id_pu=${localStorage.getItem('id_pu')}`);
                            manage_data('{{ route("registered.halal.pendaftaran_halal.store.api") }}', form_get, false).then(response => {
                                $('.nama_pemilik_usaha').html(response.datas.data.nama_pemilik_usaha)
                                $('.nama_usaha').html(response.datas.data.nama_usaha)
                                $('.alamat_usaha').html(response.datas.data.alamat_usaha)
                                $('.alamat_tempat_usaha').html(response.datas.data.alamat_tempat_usaha)
                                $('.telpon').html(response.datas.data.telpon)
                                $('.email').html(response.datas.data.email)
                                $('.jenis_produk').html(response.datas.data.jenis_produk)

                                $('#btn_2').attr('data-change', 'true');
                            })
                        }).catch(response => {
                            errorSynchronous(response);
                            $('#btn_2').attr('data-change', 'false');
                        })
                    }).catch(response => {
                        errorSynchronous(response);
                        $('#btn_2').attr('data-change', 'false');
                    });
                }).catch(response => {
                    $('input#kode_fasilitas').attr('disabled', 'disabled');
                    errorSynchronous(response);
                    $('#btn_2').attr('data-change', 'false');
                });
            } else {
                notification_error('Harap klik cari pada kode fasilitas');
                $('#btn_2').attr('data-change', 'false');
            }
        })
        
        // Jenis Layanan
        $('#jenis_layanan').on('change', function() {
            get_jenis_produk('#jenis_layanan', '#jenis_produk');
        })

        function get_jenis_produk(el, selector) {
            let jenis_layanan = $(el);
            jenis_layanan.prop('disabled', true);
            let jenis_produk = $(selector);
            jenis_produk.prop('disabled', true);
            jenis_produk.empty();

            const form = new FormData();
            form.append('url', 'referensi/jenis_product_selfdeclare?parent=' + jenis_layanan.val());

            manage_data('{{ route('registered.halal.pendaftaran_halal.get.data') }}', form).then((response) => {
                jenis_produk.append($('<option>', {
                    value: '',
                    text: "Pilih Jenis Produk"
                }));

                $.each(response.datas, function(index, row) {
                    jenis_produk.append($('<option>', {
                        value: row.ref_id,
                        text: row.ref_desc
                    }));
                });

                jenis_layanan.prop('disabled', false);
                jenis_produk.prop('disabled', false);
                jenis_produk.select2("destroy").select2();
            }).catch(response => {
                errorSynchronous(response);
            });
        }

        // Lembaga Pendamping
        $('#lembaga_pendamping').on('change', function() {
            get_pendamping('#lembaga_pendamping', '#pendamping');
        })

        function get_pendamping(el, selector) {
            let lembaga_pendamping = $(el);
            lembaga_pendamping.prop('disabled', true);
            let pendamping = $(selector);
            pendamping.prop('disabled', true);
            pendamping.empty();

            const form = new FormData();
            form.append('url', 'pendamping?page=1&size=1000000&id_lembaga=' + lembaga_pendamping.val());

            manage_data('{{ route('registered.halal.pendaftaran_halal.get.data') }}', form).then((response) => {
                pendamping.append($('<option>', {
                    value: '',
                    text: "Pilih Pendamping"
                }));

                $.each(response.datas.data.datas, function(index, row) {
                    pendamping.append($('<option>', {
                        value: row.id_pendamping,
                        text: row.nama
                    }));
                });

                lembaga_pendamping.prop('disabled', false);
                pendamping.prop('disabled', false);
                pendamping.select2("destroy").select2();
            }).catch(response => {
                lembaga_pendamping.prop('disabled', false);
                pendamping.prop('disabled', false);
                errorSynchronous(response);
            });
        }

        // Bahan
        $('#form-3').on('submit', function(e) {
            e.preventDefault();
            const form = new FormData($('#form-3')[0]);
            form.append('id_reg', $('.id_reg').val());
            
            const validation = {
                'id_reg': 'required',
                "jenis_bahan": 'required',
                "reg_nama_bahan": 'required',
                "no_sertifikat_halal": 'required',
                "merek": 'required',
                "produsen": 'required',
                "tgl_berlaku_sertifikat": 'required'
            };

            const msg_error = {
                'reg_nama_bahan.required': 'The nama bahan field is required',
                'tgl_berlaku_sertifikat.required': 'The masa berlaku sertifikat field is required',
                'merek.required': 'The merek produk field is required',
            };

            form.append('validate', JSON.stringify(validation));
            form.append('msg_error', JSON.stringify(msg_error));
            form.append('url', 'reg_selfdeclare/reg_bahan');

            manage_data('{{ route('registered.halal.pendaftaran_halal.store.api') }}', form).then((response) => {
                syncBahan();
                notification_success('Berhasil menambahkan bahan')
                $('#form-3')[0].reset();
            }).catch(response => {
                errorSynchronous(response);
            });
        })

        function syncBahan(){
            let formSync = new FormData();
            formSync.append('url', 'reg_selfdeclare/reg_bahan?id_reg=' + $('.id_reg').val() + '&page=1&size=1000');

            let tbody = $('.table-bahan tbody')
            tbody.empty();

            manage_data('{{ route('registered.halal.pendaftaran_halal.get.data') }}', formSync).then((response) => {
                response.datas.data.datas.forEach((e, i) => {
                    tbody.append(`<tr>  
                                    <td>${i+1}</td>
                                    <td>${e.reg_nama_bahan}</td>
                                    <td>${e.merek}</td>
                                    <td>${e.produsen}</td>
                                    <td>${e.no_sertifikat_halal}</td>
                                    <td>${e.tgl_berlaku_sertifikat}</td>
                                    <td>
                                        <button type="button" onclick="edit_modal('reg_selfdeclare/reg_bahan/${e.id_reg_bahan}', '#modal-edit-bahan', 'edit_bahan')">Edit</button>
                                        <button type="button" onclick="hapus_bahan(${e.id_reg_bahan})">Hapus</button>
                                    </td>
                                </tr>`)
                });
            }).catch(response => {
                errorSynchronous(response);
            });
        }

        function edit_bahan(modal) {
            let formGet = $('.form-' + parse_name_modal(modal));
            let form = new FormData(formGet[0]);

            form.append('id_reg', $('.id_reg').val());
            const validation = {
                'id_reg' : 'required',
                'id_reg_bahan' : 'required',
                "jenis_bahan" : 'required',
                "reg_nama_bahan" : 'required',
                "no_sertifikat_halal" : 'required',
                "merek" : 'required',
                "produsen" : 'required',
                "tgl_berlaku_sertifikat" : 'required'
            };

            const msg_error = {
                'reg_nama_bahan.required' : 'The nama bahan field is required',
                'tgl_berlaku_sertifikat.required' : 'The masa berlaku sertifikat field is required',
                'merek.required' : 'The merek produk field is required',
            };

            form.append('validate', JSON.stringify(validation));
            form.append('msg_error', JSON.stringify(msg_error));
            form.append('url', 'reg_selfdeclare/reg_bahan/' + form.get('id_reg_bahan'));
            
            manage_data('{{ route("registered.halal.pendaftaran_halal.update.api") }}', form).then((response) => {
                formGet[0].reset();
                $(modal).removeClass('show');
                notification_success('Berhasil mengubah Bahan');
                syncBahan();
            }).catch(response => {
                errorSynchronous(response);
            });
        }

        function hapus_bahan(id) {
            if (confirm('Apakah anda yakin akan menghapus ini?')) {
                const validation = {
                    'id_reg': 'required',
                    'id_reg_bahan': 'required'
                };
                const form = new FormData();
                form.append('id_reg', $('.id_reg').val());
                form.append('id_reg_bahan', id);
                form.append('url', 'reg_selfdeclare/reg_bahan/' + id);
                form.append('validate', JSON.stringify(validation));

                manage_data('{{ route('registered.halal.pendaftaran_halal.delete.api') }}', form).then((response) => {
                    syncBahan();
                    notification_success('Berhasil menghapus bahan');
                }).catch(response => {
                    notification_error('Gagal menghapus bahan');
                });
            }
        }

        // Produk
        $('#form-4').on('submit', function(e) {
            e.preventDefault();
            const form = new FormData($('#form-4')[0]);

            // Upload Foto Produk
            const formUpload = new FormData();
            formUpload.append('file', form.get('foto_produk'));
            formUpload.append('name_folder', 'produk_halal');
            form.delete('foto_produk');
            manage_data('{{ route('registered.halal.pendaftaran_halal.upload.api') }}', formUpload).then((
                response) => {
                    form.set('foto_produk', response.datas);
                    form.append('id_reg', $('.id_reg').val());

                    const validation = {
                        'id_reg': 'required',
                        'reg_prod_name': 'required',
                        'merek': 'required',
                        'foto_produk': 'required',
                        'koderincian': 'required',
                    };

                    const msg_error = {
                        'reg_prod_name.required': 'The nama produk field is required',
                        'koderincian.required': 'The rincian produk field is required',
                    };

                    form.append('validate', JSON.stringify(validation));
                    form.append('msg_error', JSON.stringify(msg_error));
                    form.append('url', 'reg_selfdeclare/reg_produk');

                    manage_data('{{ route('registered.halal.pendaftaran_halal.store.api') }}', form).then((
                        response) => {
                        notification_success('Berhasil menambahkan produk');
                        syncProduk();
                        $('#form-4')[0].reset();
                    }).catch(response => {
                        errorSynchronous(response);
                    });
                }).catch(response => {
                errorSynchronous(response);
            });
        })

        function syncProduk() {
            let formSync = new FormData();
            formSync.append('url', 'reg_selfdeclare/reg_produk?id_reg=' + $('.id_reg').val() + '&page=1&size=1000');

            let tbody = $('.table-bahan tbody')
            tbody.empty();

            manage_data('{{ route('registered.halal.pendaftaran_halal.get.data') }}', formSync).then((response) => {
                let tbody = $('.table-produk tbody');
                tbody.empty();

                response.datas.data.datas.forEach((e, i) => {
                    let formBahan = new FormData();
                    formBahan.append('url',
                        `reg_selfdeclare/reg_bahan_produk?page=1&size=100&id_reg=${$('.id_reg').val()}&id_reg_prod=${e.id_reg_prod}`
                        );
                    manage_data('{{ route('registered.halal.pendaftaran_halal.get.data') }}', formBahan)
                        .then((bahans) => {
                            let table_bahan = '';
                            if (bahans.datas.data.datas.length > 0) {
                                bahans.datas.data.datas.forEach((e2, i2) => {
                                    table_bahan += `<tr>
                                    <td>${e2.bahan.reg_nama_bahan}</td>    
                                    <td><button type="button" data-reg-prod="${e2.produk.id_reg_prod}" data-reg-bahan="${e2.bahan.id_reg_bahan}" data-id="${e2.id}" class="hapus-bahan-dari-produk-${i2+1}" onclick="hapus_bahan_dari_produk(${i2+1})">Hapus</button></td>    
                                </tr>`
                                })
                            }

                            get_rincian_produk(null, e.koderincian).then((res) => {
                                tbody.append(`<tr>  
                                            <td>${i+1}</td>
                                            <td>${e.reg_prod_name}</td>
                                            <td>${res.datas[0].Deskripsi}</td>
                                            <td>${e.merek ?? ''}</td>
                                            <td><a href="{{ config('services.halal_url_dev_file.endpoint') }}photo/produk/${e.foto_produk ?? '#'}" data-fancybox="gallery${i}" class="a-open-file">Lihat Produk</a></td>
                                            <td>
                                                <table>
                                                    <tr>
                                                        <th>Nama</th>    
                                                        <th>Action</th>    
                                                    </tr>
                                                    ${table_bahan}    
                                                </table>    
                                            </td>
                                            <td><button id="button-modal" onclick="open_modal('.button-add-bahan-${i+1}', add_bahan_for_modal)" class="button-add-bahan-${i+1}" data-id="${e.id_reg_prod}" type="button" data-modal="modal-produk">Tambah Bahan</button></td>
                                            <td>
                                                <button type="button" onclick="edit_modal('reg_selfdeclare/reg_produk/${e.id_reg_prod}', '#modal-edit-produk', 'edit_produk', custom_edit_produk, 'photo/produk')">edit</button>
                                                <button type="button" onclick="hapus_produk(${e.id_reg_prod})">Hapus</button>
                                            </td>
                                        </tr>`)
    
                                table_bahan = '';
                            })

                            $.LoadingOverlay("hide");
                        }).catch((response) => {
                            errorSynchronous(response);
                        })
                });
            }).catch(response => {
                errorSynchronous(response);
            });
        }

        function edit_produk(modal) {
            let formGet = $('.form-' + parse_name_modal(modal));
            let form = new FormData(formGet[0]);
            form.append('id_reg', $('.id_reg').val());

            if ($('.input-foto-produk').val()) {
                const formUpload = new FormData();
                formUpload.append('file', form.get('foto_produk'));
                formUpload.append('name_folder', 'produk_halal');
                form.delete('foto_produk');
                manage_data('{{ route('registered.halal.pendaftaran_halal.upload.api') }}', formUpload).then((
                response) => {
                    form.set('foto_produk', response.datas);
                    update_produk(form, formGet, modal)
                }).catch(response => {
                    errorSynchronous(response);
                });
            } else {
                form.set('foto_produk', $('.a-foto_produk-modal-edit-produk').attr('href'));
                update_produk(form, formGet, modal)
            }
        }

        function update_produk(form, formGet, modal) {
            const validation = {
                'id_reg': 'required',
                'id_reg_prod': 'required',
                'reg_prod_name': 'required',
                'merek': 'required',
                'foto_produk': 'required',
                'koderincian': 'required',
            };

            const msg_error = {
                'reg_prod_name.required': 'The nama produk field is required',
            };

            form.append('validate', JSON.stringify(validation));
            form.append('msg_error', JSON.stringify(msg_error));
            form.append('url', 'reg_selfdeclare/reg_produk/' + $('.id_reg_prod').val());

            manage_data('{{ route('registered.halal.pendaftaran_halal.update.api') }}', form).then((response) => {
                formGet[0].reset();
                $(modal).removeClass('show');
                notification_success('Berhasil mengubah Produk');
                syncProduk();
            }).catch(response => {
                errorSynchronous(response);
            });
        }

        function hapus_produk(id) {
            if (confirm('Apakah anda yakin akan menghapus ini?')) {
                const validation = {
                    'id_reg': 'required',
                    'id_reg_prod': 'required'
                };
                const form = new FormData();
                form.append('id_reg', $('.id_reg').val());
                form.append('id_reg_prod', id);
                form.append('url', 'reg_selfdeclare/reg_produk/' + id);
                form.append('validate', JSON.stringify(validation));

                manage_data('{{ route('registered.halal.pendaftaran_halal.delete.api') }}', form).then((response) => {
                    syncProduk();
                    notification_success('Berhasil menghapus produk');
                }).catch(response => {
                    notification_error('Gagal menghapus produk');
                });
            }
        }

        function add_bahan_for_modal(el) {
            let formSync = new FormData();
            formSync.append('url', 'reg_selfdeclare/reg_bahan?id_reg=' + $('.id_reg').val() + '&page=1&size=1000');

            let select = $('.select-bahan-produk')
            select.empty();
            $('.id_reg_produk_bahan').val($(el).attr('data-id'));

            manage_data('{{ route('registered.halal.pendaftaran_halal.get.data') }}', formSync).then((response) => {
                select.append($('<option>', {
                    value: '',
                    text: "Pilih Bahan"
                }));

                $.each(response.datas.data.datas, function(index, row) {
                    select.append($('<option>', {
                        value: row.id_reg_bahan,
                        text: row.reg_nama_bahan
                    }));
                });

                select.removeAttr('disabled');
                select.select2("destroy").select2();
            }).catch(response => {
                errorSynchronous(response);
            });
        }

        $('#add-bahan-produk').on('submit', function(e) {
            let form = new FormData($('#add-bahan-produk')[0]);
            form.append('id_reg', $('.id_reg').val());
            const validation = {
                'id_reg': 'required',
                'id_reg_prod': 'required',
                'id_reg_bahan': 'required',
            };

            form.append('validate', JSON.stringify(validation));
            form.append('url', 'reg_selfdeclare/reg_bahan_produk');

            form.getAll('bahans[]').forEach((value) => {
                form.set('id_reg_bahan', value);
                manage_data('{{ route('registered.halal.pendaftaran_halal.store.api') }}', form).then((
                    response) => {
                    notification_success('Berhasil menambahkan bahan');
                }).catch(response => {
                    errorSynchronous(response);
                });
            })

            $(this).parents('.myModal').removeClass('show');
            syncProduk();
            $.LoadingOverlay("hide");
        })

        function hapus_bahan_dari_produk(id) {
            if (confirm('Apakah anda yakin akan menghapus ini?')) {
                let el = $('.hapus-bahan-dari-produk-' + id);
                const validation = {
                    'id_reg': 'required',
                    'id_reg_prod': 'required',
                    'id_reg_bahan': 'required',
                    'id': 'required',
                };
                const form = new FormData();
                form.append('id_reg', $('.id_reg').val());
                form.append('id_reg_prod', el.attr('data-reg-prod'));
                form.append('id_reg_bahan', el.attr('data-reg-bahan'));
                form.append('id', el.attr('data-id'));
                form.append('url', 'reg_selfdeclare/reg_bahan_produk/' + el.attr('data-id'));
                form.append('validate', JSON.stringify(validation));

                manage_data('{{ route('registered.halal.pendaftaran_halal.delete.api') }}', form).then((response) => {
                    syncProduk();
                    notification_success('Berhasil menghapus bahan');
                }).catch(response => {
                    notification_error('Gagal menghapus bahan');
                });
            }
        }

        function custom_edit_produk(data){
            let klasifikasi = $('#klasifikasi_produk_modal');
            let rincian_produk = $('#rincian_produk_modal');
            klasifikasi.prop('disabled', true);
            rincian_produk.prop('disabled', true);
            get_rincian_produk(null, data.datas.data.koderincian).then((response) => {
                get_klasifikasi_produk(localStorage.getItem('jenis_produk'), null, true).then((resKlasifikasi) => {
                    klasifikasi.empty();

                    klasifikasi.append($('<option>', {
                        value: '',
                        text: "Pilih Klasifikasi Produk"
                    }));

                    $.each(resKlasifikasi.datas, function(index, row) {
                        if (row.ref_id == response.datas[0].KodeKlas) {
                            klasifikasi.append($('<option>', {
                                value: row.ref_id,
                                text: row.ref_desc
                            }).prop('selected', true));
                        }else{
                            klasifikasi.append($('<option>', {
                                value: row.ref_id,
                                text: row.ref_desc
                            }));
                        }
                    });

                    klasifikasi.removeAttr('disabled');
                    klasifikasi.select2("destroy").select2();

                    get_rincian_produk(response.datas[0].KodeKlas, null).then((res2) => {
                        rincian_produk.empty();
                        rincian_produk.append($('<option>', {
                            value: '',
                            text: "Pilih Rincian Produk"
                        }));

                        $.each(res2.datas, function(index, row) {
                            if (row.KodeRpro == data.datas.data.koderincian) {        
                                rincian_produk.append($('<option>', {
                                    value: row.KodeRpro,
                                    text: row.Deskripsi
                                }).prop('selected', true));
                            } else {
                                rincian_produk.append($('<option>', {
                                    value: row.KodeRpro,
                                    text: row.Deskripsi
                                }));
                            }
                        });

                        rincian_produk.select2("destroy").select2();
                        klasifikasi.prop('disabled', false);
                        rincian_produk.prop('disabled', false);
                    })
                })
            })
        }

        function get_klasifikasi_produk(id_parent, id_klasifikasi = null, loading = false){
            let data = new FormData();
            if (id_klasifikasi) {
                data.append('url', `referensi/klasifikasi_product_selfdeclare?parent=B0001&ref_id=A0106`);
            } else {
                data.append('url', `referensi/klasifikasi_product_selfdeclare?parent=B0001`);
            }
            // data.append('url', `referensi/klasifikasi_product_selfdeclare?parent=${id_produk}`);
            return manage_data('{{ route("registered.halal.pendaftaran_halal.get.data") }}', data, false)
        }

        function get_rincian_produk(ref_id, KodeRpro = null, loading = false){
            let data = new FormData();
            if (KodeRpro) {
                data.append('url', `referensi/rincian_product_selfdeclare?KodeRpro=${KodeRpro}`);
            }else{
                data.append('url', `referensi/rincian_product_selfdeclare?ref_id=${ref_id}`);
            }

            return manage_data('{{ route("registered.halal.pendaftaran_halal.get.data") }}', data, loading)
        }
        
        function klasifikasi_produk(id_produk, select2 = true){
            let klasifikasi = $('#klasifikasi_produk');
            klasifikasi.prop('disabled', true);
            klasifikasi.empty();
            get_klasifikasi_produk().then((response) => {
                klasifikasi.append($('<option>', {
                    value: '',
                    text: "Pilih Klasifikasi Produk"
                }));

                $.each(response.datas, function(index, row) {
                    klasifikasi.append($('<option>', {
                        value: row.ref_id,
                        text: row.ref_desc
                    }));
                });

                klasifikasi.removeAttr('disabled');
                if (select2) {
                    klasifikasi.select2("destroy").select2();
                }
            }).catch((err) => {
                klasifikasi.append($('<option>', {
                    value: '',
                    text: "Pilih Rincian Produk"
                }));

                klasifikasi.removeAttr('disabled');
                if (select2) {
                    klasifikasi.select2("destroy").select2();
                }
            })
        }

        function rincian_produk(el, selector, select2 = true) {
            let klasifikasi = $(el);
            let rincian_produk = $(selector);
            klasifikasi.prop('disabled', true);
            rincian_produk.prop('disabled', true);
            rincian_produk.empty();

            get_rincian_produk(klasifikasi.val()).then((response) => {
                rincian_produk.append($('<option>', {
                    value: '',
                    text: "Pilih Rincian Produk"
                }));

                $.each(response.datas, function(index, row) {
                    rincian_produk.append($('<option>', {
                        value: row.KodeRpro,
                        text: row.Deskripsi
                    }));
                });

                klasifikasi.removeAttr('disabled');

                rincian_produk.removeAttr('disabled');
                if (select2) {
                    rincian_produk.select2("destroy").select2();
                }
            }).catch((err) => {
                rincian_produk.append($('<option>', {
                    value: '',
                    text: "Pilih Rincian Produk"
                }));

                klasifikasi.removeAttr('disabled');
                rincian_produk.removeAttr('disabled');
                if (select2) {
                    rincian_produk.select2("destroy").select2();
                }
            })
        }

        // Narasi 
        $('#form-5').on('submit', function(e){
            e.preventDefault();

            let formNarasi = new FormData($('#form-5')[0]);
            formNarasi.append('id_reg', $('.id_reg').val());
            const validationNarasi = {
                'id_reg': 'required',
                'narasi': 'required',
            };
            formNarasi.append('validate', JSON.stringify(validationNarasi));
            formNarasi.append('url', 'reg_selfdeclare/reg_narasi');
            manage_data('{{ route("registered.halal.pendaftaran_halal.store.api") }}', formNarasi).then((response) => {
                // $('.button-simpan-narasi').css('display', 'none');
                $('.button-next-narasi').css('display', 'block');
                notification_success('Narasi berhasil tersimpan');
                $('#btn_10').attr('data-change', 'true');
            }).catch(response => {
                errorSynchronous(response);
            });
        })

        // Surat Permohonan
        $('#form-6').on('submit', function(e){
            e.preventDefault();

            let form = new FormData($('#form-6')[0]);
            form.append('id_reg', $('.id_reg').val());
            form.append('id_pu', localStorage.getItem('id_pu'));
            const validation = {
                'id_reg' : 'required',
                'id_pu' : 'required'
            };
            form.append('validate', JSON.stringify(validation));
            form.append('url', 'reg_selfdeclare/surat_permohonan');
            manage_data('{{ route("registered.halal.pendaftaran_halal.store.api") }}', form).then((response) => {
                let form_get = new FormData();
                form_get.append('id_reg', $('.id_reg').val());
                form_get.append('id_pu', localStorage.getItem('id_pu'));
                const validation = {
                    'id_pu' : 'required',
                    'id_reg' : 'required',
                };

                let data_get = {
                    'id_reg' : form_get.get('id_reg'),
                    'id_pu' : form_get.get('id_pu'),
                };

                form_get.append('validate', JSON.stringify(validation));
                form_get.set('url', `reg_selfdeclare/surat_permohonan?id_reg=${$('.id_reg').val()}&id_pu=${localStorage.getItem('id_pu')}`);
                form_get.set('data_get', JSON.stringify(data_get));
                
                manage_data('{{ route("registered.halal.pendaftaran_halal.get.data") }}', form_get).then((response) => {
                    $('#modal-preview-permohonan iframe').attr('src', response.datas.data.file)
                    $('.button-submit-permohonan').css('display', 'none');
                    $('.button-next-permohonan').css('display', 'block');
                    $('.button-preview-permohonan').css('display', 'block');
                    notification_success('Surat permohonan berhasil tersimpan');
                    $('#btn_11').attr('data-change', 'true');
                }).catch(response => {
                    errorSynchronous(response);
                });
            }).catch(response => {
                errorSynchronous(response);
            });
        })

        // Surat Pernyataan
        $('#form-7').on('submit', function(e){
            e.preventDefault();

            let form = new FormData($('#form-7')[0]);
            form.append('id_reg', $('.id_reg').val());
            form.append('id_pu', localStorage.getItem('id_pu'));
            const validation = {
                'id_reg' : 'required',
                'id_pu' : 'required'
            };
            form.append('validate', JSON.stringify(validation));
            form.append('url', 'reg_selfdeclare/surat_pernyataan');
            manage_data('{{ route("registered.halal.pendaftaran_halal.store.api") }}', form).then((response) => {
                let form_get = new FormData();
                form_get.append('id_reg', $('.id_reg').val());
                form_get.append('id_pu', localStorage.getItem('id_pu'));
                const validation = {
                    'id_pu' : 'required',
                    'id_reg' : 'required',
                };

                let data_get = {
                    'id_reg' : form_get.get('id_reg'),
                    'id_pu' : form_get.get('id_pu'),
                };

                form_get.append('validate', JSON.stringify(validation));
                form_get.set('url', `reg_selfdeclare/surat_pernyataan?id_reg=${$('.id_reg').val()}&id_pu=${localStorage.getItem('id_pu')}`);
                form_get.set('data_get', JSON.stringify(data_get));
                
                manage_data('{{ route("registered.halal.pendaftaran_halal.get.data") }}', form_get).then((response) => {
                    $('#modal-preview-pernyataan iframe').attr('src', response.datas.data.file)
                    $('.button-preview-pernyataan').css('display', 'block');
                    $('.button-submit-pernyataan').css('display', 'none');
                    $('.button-next-pernyataan').css('display', 'block');
                    notification_success('Surat pernyataan berhasil tersimpan');
                    $('#btn_12').attr('data-change', 'true');
                }).catch(response => {
                    errorSynchronous(response);
                });
            }).catch(response => {
                errorSynchronous(response);
            });
        })

        // Pernyataan Pelaku Usaha
        $('#form-8').on('submit', function(e){
            e.preventDefault();

            let form = new FormData($('#form-8')[0]);
            form.append('id_reg', $('.id_reg').val());
            form.append('id_pu', localStorage.getItem('id_pu'));
            const validation = {
                'id_reg' : 'required',
                'id_pu' : 'required'
            };
            form.append('validate', JSON.stringify(validation));
            form.append('url', 'reg_selfdeclare/setujui_pernyataan_pu');
            manage_data('{{ route("registered.halal.pendaftaran_halal.store.api") }}', form).then((response) => {
                let form_get = new FormData();
                form_get.append('id_reg', $('.id_reg').val());
                form_get.append('id_pu', localStorage.getItem('id_pu'));
                const validation = {
                    'id_pu' : 'required',
                    'id_reg' : 'required',
                };

                let data_get = {
                    'id_reg' : form_get.get('id_reg'),
                    'id_pu' : form_get.get('id_pu'),
                };

                form_get.append('validate', JSON.stringify(validation));
                form_get.set('data_get', JSON.stringify(data_get));
                form_get.set('url', 'reg_selfdeclare/pernyataan_pu');

                manage_data('{{ route("registered.halal.pendaftaran_halal.store.api") }}', form_get).then(response => {
                    $('#modal-preview-pernyataan-pu iframe').attr('src', response.datas.data.file)
                    $('.button-preview-pernyataan-pu').css('display', 'block');
                    $('.button-submit-pernyataan-pu').css('display', 'none');
                    $('.button-submit-all').css('display', 'block');
                    notification_success('Surat pernyataan pelaku usaha berhasil tersimpan');
                    $('#btn_13').attr('data-change', 'true');
                })
            }).catch(response => {
                errorSynchronous(response);
            });
        })

        // Dokumen Persyaratan
        $('#form-9').on('submit', function(){
            const form = new FormData($('#form-9')[0]);

            let validate = {
                'sjph' : 'required|file|mimes:xlsx,pdf,jpg|max:2048',
                'name_folder' : 'required',
            }
            form.set('validate', JSON.stringify(validate));
            form.set('name_folder', 'sjph_halal');
            form.set('name_file', 'sjph');
            
            manage_data('{{ route("registered.halal.pendaftaran_halal.upload.api") }}', form).then((response) => {
                const formDokumen = new FormData();
                formDokumen.set('id_reg', $('.id_reg').val())
                formDokumen.set('file_dok', response.datas);
                formDokumen.set('file_type', '.' + response.datas.split('.').at('-1'));
                formDokumen.set('tipe_dok', $('.input-dokumen-sjph').attr('data-tipe-dok'));
                formDokumen.set('dok_id', $('.input-dokumen-sjph').attr('data-id'));
                formDokumen.set('return_data', false);

                const validation_dokumen = {
                    'dok_id' : 'required',
                    'id_reg' : 'required',
                    'file_dok' : 'required',
                    'tipe_dok' : 'required',
                    'file_type' : 'required',
                };

                formDokumen.set('validate', JSON.stringify(validation_dokumen));
                formDokumen.set('url', 'reg_selfdeclare/dokumen/' + $('.input-dokumen-sjph').attr('data-id'));

                manage_data('{{ route("registered.halal.pendaftaran_halal.update.api") }}', formDokumen).then((response) => {
                    let validate = {
                        'izin_edar' : 'required|file|mimes:xlsx,pdf,jpg|max:2048',
                        'name_folder' : 'required',
                    }
                    form.set('validate', JSON.stringify(validate));
                    form.set('name_folder', 'izin_edar_halal');
                    form.set('name_file', 'izin_edar');

                    manage_data('{{ route("registered.halal.pendaftaran_halal.upload.api") }}', form).then((response) => {
                        formDokumen.set('file_type', '.' + response.datas.split('.').at('-1'));
                        formDokumen.set('tipe_dok', $('.input-dokumen-izin-edar').attr('data-tipe-dok'));
                        formDokumen.set('dok_id', $('.input-dokumen-izin-edar').attr('data-id'));
                        formDokumen.set('url', 'reg_selfdeclare/dokumen/' + $('.input-dokumen-izin-edar').attr('data-id'));
                        formDokumen.set('return_data', false);

                        manage_data('{{ route("registered.halal.pendaftaran_halal.update.api") }}', formDokumen).then((response) => {
                            notification_success('Dokumen Berhasil Tersimpan');
                            $('.button-next-3').css('display', 'block');
                            $('#btn_3').attr('data-change', 'true');
                        }).catch((err) => {
                            $('#btn_2').attr('data-change', 'false');
                            errorSynchronous(response);
                        })
                    }).catch((err) => {
                        $('#btn_2').attr('data-change', 'false');
                        errorSynchronous(response);
                    })
                }).catch((err) => {
                    $('#btn_2').attr('data-change', 'false');
                    errorSynchronous(response);
                })
            }).catch((response) => {
                $('#btn_2').attr('data-change', 'false');
                errorSynchronous(response);
            })
        })
        

        // Kirim Self Declare
        function kirim_selfdeclare(){
            let form = new FormData();
            form.append('id_reg', $('.id_reg').val());
            form.append('id_pu', localStorage.getItem('id_pu'));
            form.append('userid', localStorage.getItem('email'));
            const validation = {
                'id_reg' : 'required',
                'id_pu' : 'required',
                'userid': 'required'
            };
            form.append('validate', JSON.stringify(validation));
            form.append('url', 'reg_selfdeclare/kirim');
            manage_data('{{ route("registered.halal.pendaftaran_halal.store.api") }}', form).then((response) => {
                Swal.fire({
                    title: 'Selamat Pengajuan Self Declare Berhasil!',
                    icon: 'success',
                    confirmButtonColor: '#3085d6',
                    confirmButtonText: 'Back To Home',
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = "{{ route('public.keagamaan') }}"
                    }
                })
                localStorage.clear();
            }).catch(response => {
                errorSynchronous(response);
            });
        }

        // Cari Bahan
        $('#cari-bahan-halal').on('submit', function(e) {
            e.preventDefault();
            const input = $('#input-page');
            cari_bahan(input.val() ? parseInt(input.val()) : 1);
        })

        $('#input-page').on('change', () => $('#cari-bahan-halal').submit())

        $('.button-paginate-right').on('click', function() {
            let input = $('#input-page');
            if ((parseInt(input.val()) + 1) <= total_data) {
                input.val((parseInt(input.val()) + 1))
                $('#cari-bahan-halal').submit()
            }
        });

        $('.button-paginate-left').on('click', function() {
            let input = $('#input-page');
            if ((parseInt(input.val()) - 1) != 0) {
                input.val(parseInt(input.val()) - 1)
                $('#cari-bahan-halal').submit();
            }
        });

        function cari_bahan(page = 1, size = 25) {
            const form = new FormData();
            form.append('url', 'reg_selfdeclare/reg_bahan_verifikasi?page=' + parseInt(page) + '&size=' + size +
                '&reg_nama_bahan=' + $('.nama-pencarian').val());
            let tbody = $('.table-cari-bahan tbody')
            tbody.empty();

            manage_data('{{ route('registered.halal.pendaftaran_halal.get.data') }}', form).then((response) => {
                response.datas.data.datas.forEach((e, i) => {
                    tbody.append(`<tr>  
                                    <td>${e.reg_nama_bahan}</td>
                                    <td>${e.produsen ?? ''}</td>
                                    <td>${e.no_sertifikat_halal ?? ''}</td>
                                    <td>${e.tgl_berlaku_sertifikat ?? ''}</td>
                                    <td><button type="button" onclick="pilih_bahan(${i+1})" data-nama-bahan="${e.reg_nama_bahan}" data-produsen="${e.produsen ?? ''}" data-no-sertifikat="${e.no_sertifikat_halal ?? ''}" data-tgl-berlaku-sertifikat="${e.tgl_berlaku_sertifikat ?? ''}" class="button-pilih-bahan-${i+1}">Pilih</button></td>
                                </tr>`)
                });

                total_data = Math.ceil(response.datas.data.total_items / size);
                $('.total_data_get').html(response.datas.data.total_items)
                $('.total_page').html(total_data)
                $('.button-paginate-right').removeAttr('disabled');
                $('.button-paginate-left').removeAttr('disabled');
                $('#input-page').removeAttr('disabled').val(page);
                $('.hal-ke').html(response.datas.data.current_page)
                $.LoadingOverlay("hide");
            }).catch(response => {
                $('.button-paginate-right').attr('disabled');
                $('.button-paginate-left').attr('disabled');
                $('#input-page').attr('disabled');
                errorSynchronous(response);
            });
        }

        function pilih_bahan(i) {
            const el = $('.button-pilih-bahan-' + i);
            $('.input-nama-bahan').val(el.attr('data-nama-bahan'));
            $('.input-produsen').val(el.attr('data-produsen'));
            $('.input-no-sertifikat').val(el.attr('data-no-sertifikat'));
            $('.input-tgl-berlaku-sertifikat').val(el.attr('data-tgl-berlaku-sertifikat'));
            el.parents('.myModal').removeClass('show');
        }

        $('#form-10').on('submit', function(e){
            e.preventDefault();

            let form = new FormData($('#form-10')[0]);
            form.append('id_reg', $('.id_reg').val());
            const validation = {
                'id_reg': 'required',
                'id_legal': 'required',
            };
            form.append('validate', JSON.stringify(validation));
            form.append('url', 'reg_selfdeclare/aspek_legal');
            manage_data('{{ route("registered.halal.pendaftaran_halal.store.api") }}', form).then((response) => {
                $('#form-10')[0].reset();
                notification_success('Berhasil menambahkan legal');
                syncLegal(false, 'reg_selfdeclare/aspek_legal?id_reg='+ $('.id_reg').val() +'&page=1&size=1000', '.table-legal-registered tbody', true, 'hapus_legal_registered', 'id_reg_legal');
            }).catch(response => {
                errorSynchronous(response);
            });
        })

        function hapus_legal_registered(id){
            if (confirm('Apakah anda yakin akan menghapus legal ini?')) {
                const validation = {
                    'id_reg': 'required',
                    'id_reg_legal': 'required',
                };
                const form = new FormData();
                form.append('id_reg', $('.id_reg').val());
                form.append('id_reg_legal', id);
                form.append('url', `reg_selfdeclare/aspek_legal/${id}`);
                form.append('validate', JSON.stringify(validation));

                manage_data('{{ route('registered.halal.pendaftaran_halal.delete.api') }}', form).then((response) => {
                    notification_success('Berhasil menghapus legal');
                    syncLegal(false, 'reg_selfdeclare/aspek_legal?id_reg='+ $('.id_reg').val() +'&page=1&size=1000', '.table-legal-registered tbody', true, 'hapus_legal_registered', 'id_reg_legal');
                }).catch(response => {
                    errorSynchronous(response);
                });
            }
        }

        $('#form-11').on('submit', function(e){
            e.preventDefault();

            let form = new FormData($('#form-11')[0]);
            form.append('id_reg', $('.id_reg').val());
            const validation = {
                'id_reg': 'required',
                'id_fas': 'required',
            };
            form.append('validate', JSON.stringify(validation));
            form.append('url', 'reg_selfdeclare/pabrik');
            manage_data('{{ route("registered.halal.pendaftaran_halal.store.api") }}', form).then((response) => {
                $('#form-11')[0].reset();
                notification_success('Berhasil menambahkan pabrik');
                syncPabrikFasilitas(false, 'reg_selfdeclare/pabrik?id_reg='+ $('.id_reg').val() +'&page=1&size=1000', '.table-pabrik-registered tbody', true, 'hapus_pabrik_registered', 'id_pabrik', 'id_pabrik');
            }).catch(response => {
                errorSynchronous(response);
            });
        })

        function hapus_pabrik_registered(id){
            if (confirm('Apakah anda yakin akan menghapus pabrik ini?')) {
                const validation = {
                    'id_reg': 'required',
                    'id_pabrik': 'required',
                };
                const form = new FormData();
                form.append('id_reg', $('.id_reg').val());
                form.append('id_pabrik', id);
                form.append('url', `reg_selfdeclare/pabrik/${id}`);
                form.append('validate', JSON.stringify(validation));

                manage_data('{{ route('registered.halal.pendaftaran_halal.delete.api') }}', form).then((response) => {
                    notification_success('Berhasil menghapus pabrik');
                    syncPabrikFasilitas(false, 'reg_selfdeclare/pabrik?id_reg='+ $('.id_reg').val() +'&page=1&size=1000', '.table-pabrik-registered tbody', true, 'hapus_pabrik_registered', 'id_pabrik', 'id_pabrik');
                }).catch(response => {
                    errorSynchronous(response);
                });
            }
        }

        $('#form-12').on('submit', function(e){
            e.preventDefault();

            let form = new FormData($('#form-12')[0]);
            form.append('id_reg', $('.id_reg').val());
            const validation = {
                'id_reg': 'required',
                'id_fas': 'required',
            };
            form.append('validate', JSON.stringify(validation));
            form.append('url', 'reg_selfdeclare/outlet');
            manage_data('{{ route("registered.halal.pendaftaran_halal.store.api") }}', form).then((response) => {
                $('#form-12')[0].reset();
                notification_success('Berhasil menambahkan outlet');
                syncOutlet(false, 'reg_selfdeclare/outlet?id_reg='+ $('.id_reg').val() +'&page=1&size=1000', '.table-outlet-registered tbody', true, 'hapus_outlet_registered', 'id_pabrik');
            }).catch(response => {
                errorSynchronous(response);
            });
        })

        function hapus_outlet_registered(id){
            if (confirm('Apakah anda yakin akan menghapus outlet ini?')) {
                const validation = {
                    'id_reg': 'required',
                    'id_pabrik': 'required',
                };
                const form = new FormData();
                form.append('id_reg', $('.id_reg').val());
                form.append('id_pabrik', id);
                form.append('url', `reg_selfdeclare/outlet/${id}`);
                form.append('validate', JSON.stringify(validation));

                manage_data('{{ route('registered.halal.pendaftaran_halal.delete.api') }}', form).then((response) => {
                    notification_success('Berhasil menghapus outlet');
                    syncOutlet(false, 'reg_selfdeclare/outlet?id_reg='+ $('.id_reg').val() +'&page=1&size=1000', '.table-outlet-registered tbody', true, 'hapus_outlet_registered', 'id_pabrik');
                }).catch(response => {
                    errorSynchronous(response);
                });
            }
        }

        $('#form-13').on('submit', function(e){
            e.preventDefault();

            let form = new FormData($('#form-13')[0]);
            form.append('id_reg', $('.id_reg').val());
            const validation = {
                'id_reg': 'required',
                'id_penyelia': 'required',
            };
            form.append('validate', JSON.stringify(validation));
            form.append('url', 'reg_selfdeclare/penyelia');
            manage_data('{{ route("registered.halal.pendaftaran_halal.store.api") }}', form).then((response) => {
                $('#form-13')[0].reset();
                notification_success('Berhasil menambahkan penyelia');
                syncPenyelia(false, 'reg_selfdeclare/penyelia?id_reg='+ $('.id_reg').val() +'&page=1&size=1000', '.table-penyelia-registered tbody', true, 'hapus_penyelia_registered', 'penyelia_id', false, false, false, false, false, false, false);
            }).catch(response => {
                errorSynchronous(response);
            });
        })

        function hapus_penyelia_registered(id){
            if (confirm('Apakah anda yakin akan menghapus penyelia ini?')) {
                const validation = {
                    'id_reg': 'required',
                    'penyelia_id': 'required',
                };
                const form = new FormData();
                form.append('id_reg', $('.id_reg').val());
                form.append('penyelia_id', id);
                form.append('url', `reg_selfdeclare/penyelia/${id}`);
                form.append('validate', JSON.stringify(validation));

                manage_data('{{ route('registered.halal.pendaftaran_halal.delete.api') }}', form).then((response) => {
                    notification_success('Berhasil menghapus penyelia');
                    syncPenyelia(false, 'reg_selfdeclare/penyelia?id_reg='+ $('.id_reg').val() +'&page=1&size=1000', '.table-penyelia-registered tbody', true, 'hapus_penyelia_registered', 'penyelia_id', false, false, false, false, false, false, false);
                }).catch(response => {
                    errorSynchronous(response);
                });
            }
        }
    </script>

</body>

</html>