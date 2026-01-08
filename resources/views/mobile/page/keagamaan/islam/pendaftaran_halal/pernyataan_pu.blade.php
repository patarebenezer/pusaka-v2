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
            width: 80% !important;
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
                                            <a href="{{ route('public.keagamaan') }}" style="color: white">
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
                <form id="form">
                    <section id="step-1" class="form-step">
                        <div class="card">
                            <h1>Pernyataan Pelaku Usaha</h1>
                            <p style="margin-top: 1rem;">Yang bertandatangan di bawah ini sebagai Pelaku Usaha :</p>
                            <table class="table-border-none">
                                <tr>
                                    <td>Nama Pemilik Usaha</td>
                                    <td>:</td>
                                    <td style="white-space: pre-wrap;text-align: left;" class="nama_pemilik_usaha"></td>
                                </tr>
                                <tr>
                                    <td>Nama Usaha</td>
                                    <td>:</td>
                                    <td style="white-space: pre-wrap;text-align: left;" class="nama_usaha"></td>
                                </tr>
                                <tr>
                                    <td>Alamat Usaha</td>
                                    <td>:</td>
                                    <td style="white-space: pre-wrap;text-align: left;" class="alamat_usaha"></td>
                                </tr>
                                <tr>
                                    <td>Alamat Tempat Usaha</td>
                                    <td>:</td>
                                    <td style="white-space: pre-wrap;text-align: left;" class="alamat_tempat_usaha">
                                    </td>
                                </tr>
                                <tr>
                                    <td>Telpon</td>
                                    <td>:</td>
                                    <td style="white-space: pre-wrap;text-align: left;" class="telpon"></td>
                                </tr>
                                <tr>
                                    <td>Email</td>
                                    <td>:</td>
                                    <td style="white-space: pre-wrap;text-align: left;" class="email"></td>
                                </tr>
                                <tr>
                                    <td>Jenis Produk</td>
                                    <td>:</td>
                                    <td style="white-space: pre-wrap;text-align: left;" class="jenis_produk">Pilih...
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
                            <span style="text-align: left;" class="nama_penanggung_jawab_produk_halal"></span>
                            <br>
                            <p style="text-align: left;display: inline;">Penanggung Jawab Produk Halal</p>
                            <button
                                class="btn btn--block btn--radius btn--size-xlarge button-linear text-center float-right mb-2"
                                style="background-color: #4da3ff;color: #fff;">Setuju</button>
                        </div>
                    </section>
                </form>
            </div>

        </div>

    </main>

    @include('mobile.component.loader')

    @include('mobile.partials.js')

    @include('mobile.page.keagamaan.islam.pendaftaran_halal.js')

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('mobile/assets/js/plugins/jquery.accordion-form.min.js') }}"></script>
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        if (localStorage.getItem('id_pu') && localStorage.getItem('id_reg')) {
            let form = new FormData();
            form.append('id_pu', localStorage.getItem('id_pu'));
            form.append('id_reg', localStorage.getItem('id_reg'));
            const validation = {
                'id_pu': 'required',
                'id_reg': 'required',
            };

            form.append('validate', JSON.stringify(validation));
            form.append('url', 'reg_selfdeclare/pernyataan_pu');

            manage_data('{{ route('registered.halal.pendaftaran_halal.store.api') }}', form).then((response) => {
                $('.nama_pemilik_usaha').html(response.datas.data.nama_pemilik_usaha)
                $('.nama_usaha').html(response.datas.data.nama_usaha)
                $('.alamat_usaha').html(response.datas.data.alamat_usaha)
                $('.alamat_tempat_usaha').html(response.datas.data.alamat_tempat_usaha)
                $('.telpon').html(response.datas.data.telpon)
                $('.email').html(response.datas.data.email)
                $('.jenis_produk').html(response.datas.data.jenis_produk)
            }).catch(response => {
                errorSynchronous(response);
            });
        } else {
            if (!localStorage.getItem('id_pu')) {
                window.location.href = "{{ route('registered.halal.registrasi_umk') }}";
            } else {
                window.location.href = "{{ route('registered.halal.reg_selfdeclare') }}";
            }
        }

        $('#form').on('submit', function(e) {
            e.preventDefault();
            Swal.fire({
                title: 'Selamat Pengajuan Self Declare Berhasil!',
                icon: 'success',
                confirmButtonColor: '#3085d6',
                confirmButtonText: 'Back To Home',
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = "{{ route('public.agama.islam') }}"
                }
            })
        })
    </script>
</body>

</html>
