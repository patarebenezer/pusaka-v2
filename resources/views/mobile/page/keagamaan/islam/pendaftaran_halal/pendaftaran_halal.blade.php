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
        }

        .select2-container--default .select2-selection--single {
            border-radius: 12px;
        }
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
                                            <a href="{{ route('public.keagamaan') }}" style="color: white">
                                                <svg width="18" height="16" viewBox="0 0 18 16">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="white" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                Form Pendaftaran Sertifikasi Halal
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

                    <div class="list-group pb-3">

                        <ul class="StepProgress">
                            <li class="StepProgress-item current">
                                <!-- Step 1 -->
                                <div class="list-group-item py-3" data-acc-step>
                                    <button type="button"
                                        class="btn btn--block btn--radius btn--size-xlarge button-linear text-center"
                                        style="width:100%; height: 48px; margin-top:-15px" id="btn_1">Registrasi UMK
                                        NIB</button>
                                    <div data-acc-content>
                                        <div class="my-1">
                                            {{-- Data Awal --}}
                                            <h4 class="mb-1">Email & Data Penanggung Jawab</h4>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Email:</label>
                                                <input type="email" name="email" class="form-control mt-1"
                                                    placeholder="Email" />
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> No NIB:</label>
                                                <input type="number" name="no_nib" class="form-control mt-1"
                                                    placeholder="No NIB" />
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
                                            <h4 class="mb-1">Pabrik / Fasilitas Produksi</h4>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Nama Pabrik:</label>
                                                <input type="text" name="nama_pabrik" class="form-control mt-1"
                                                    placeholder="Nama Pabrik" />
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Alamat Pabrik:</label>
                                                <textarea name="alamat_pabrik" rows="5" class="form-control mt-1" placeholder="Alamat Pabrik"></textarea>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Provinsi:</label>
                                                <select name="provinsi_pabrik"
                                                    class="form-control between-input-item-select"
                                                    style="margin-top: 10px" id="provinsi_pabrik">
                                                    <option value="">Pilih Provinsi</option>
                                                    @foreach ($dataProvinsi as $item)
                                                        <option value="{{ $item->kodeprovinsi }}">
                                                            {{ $item->namaprovinsi }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Kabupaten / Kota:</label>
                                                <select name="kab_kot_pabrik"
                                                    class="form-control between-input-item-select"
                                                    style="margin-top: 10px" id="kabupaten_pabrik">
                                                    <option value="">Pilih Kabupaten / Kota</option>
                                                </select>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Kode Pos:</label>
                                                <input type="number" name="kode_pos_pabrik" class="form-control mt-1"
                                                    placeholder="Kode Pos Pabrik" />
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Status Milik:</label>
                                                <select name="status_milik"
                                                    class="form-control between-input-item-select"
                                                    style="margin-top: 10px" id="status_milik">
                                                    <option value="">Pilih Status Milik</option>
                                                    @foreach ($dataStatusPabrik as $item)
                                                        <option value="{{ $item->ref_id }}">
                                                            {{ $item->ref_desc }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <h4 class="mb-1">Outlet</h4>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Nama Outlet:</label>
                                                <input type="text" name="nama_outlet" class="form-control mt-1"
                                                    placeholder="Nama Outlet" />
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Alamat Outlet:</label>
                                                <textarea name="alamat_outlet" rows="5" class="form-control mt-1" placeholder="Alamat Outlet"></textarea>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Provinsi:</label>
                                                <select name="provinsi_outlet"
                                                    class="form-control between-input-item-select"
                                                    style="margin-top: 10px" id="provinsi_outlet">
                                                    <option value="">Pilih Provinsi</option>
                                                    @foreach ($dataProvinsi as $item)
                                                        <option value="{{ $item->kodeprovinsi }}">
                                                            {{ $item->namaprovinsi }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Kabupaten / Kota:</label>
                                                <select name="kab_kot_outlet"
                                                    class="form-control between-input-item-select"
                                                    style="margin-top: 10px" id="kabupaten_outlet">
                                                    <option value="">Pilih Kabupaten / Kota</option>
                                                </select>
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Kode Pos:</label>
                                                <input type="number" name="kode_pos_outlet"
                                                    class="form-control mt-1" placeholder="Kode Pos Outlet" />
                                            </div>
                                            <h4 class="mb-1">Penyelia Halal</h4>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Nama Penyelia:</label>
                                                <input type="text" name="nama_penyelia" class="form-control mt-1"
                                                    placeholder="Nama Penyelia" />
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> No KTP:</label>
                                                <input type="number" name="no_ktp_penyelia"
                                                    class="form-control mt-1" placeholder="No KTP" />
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> No Sertifikat:</label>
                                                <input type="number" name="no_sertifikat" class="form-control mt-1"
                                                    placeholder="No Sertifikat" />
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Tanggal Sertifikat:</label>
                                                <input type="date" name="tgl_sertifikat"
                                                    class="form-control mt-1" />
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> No SK:</label>
                                                <input type="number" name="no_sk" class="form-control mt-1" />
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Tanggal SK:</label>
                                                <input type="date" name="tgl_sk" class="form-control mt-1" />
                                            </div>
                                            <div class="form-group mb-2">
                                                <label><span style="color: red">*</span> Nomor Kontak Penyelia:</label>
                                                <input type="number" name="no_kontak" class="form-control mt-1" />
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
                                        style="width:100%; height: 48px; margin-top:-15px" id="btn_2">Registrasi
                                        Self
                                        Declare</button>
                                    <div data-acc-content>
                                        <div class="my-1">
                                            {{--  --}}
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="StepProgress-item">
                                <!-- Step 3 -->
                                <div class="list-group-item py-3" data-acc-step>
                                    <button type="button"
                                        class="btn btn--block btn--radius btn--size-xlarge button-secondary text-center"
                                        style="width:100%; height: 48px; margin-top:-15px" id="btn_3">Pengajuan
                                        Self
                                        Declare</button>
                                    <div data-acc-content>
                                        <div class="my-1">
                                            {{--  --}}
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="StepProgress-item">
                                <!-- Step 4 -->
                                <div class="list-group-item py-3" data-acc-step>
                                    <button type="button"
                                        class="btn btn--block btn--radius btn--size-xlarge button-secondary text-center"
                                        style="width:100%; height: 48px; margin-top:-15px" id="btn_4">Registrasi
                                        Bahan</button>
                                    <div data-acc-content>
                                        <div class="my-1">
                                            {{--  --}}
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="StepProgress-item">
                                <!-- Step 5 -->
                                <div class="list-group-item py-3" data-acc-step>
                                    <button type="button"
                                        class="btn btn--block btn--radius btn--size-xlarge button-secondary text-center"
                                        style="width:100%; height: 48px; margin-top:-15px" id="btn_5">Registrasi
                                        Produk</button>
                                    <div data-acc-content>
                                        <div class="my-1">
                                            {{--  --}}
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="StepProgress-item">
                                <!-- Step 6 -->
                                <div class="list-group-item py-3" data-acc-step>
                                    <button type="button"
                                        class="btn btn--block btn--radius btn--size-xlarge button-secondary text-center"
                                        style="width:100%; height: 48px; margin-top:-15px" id="btn_6">Registrasi
                                        Bahan Produk</button>
                                    <div data-acc-content>
                                        <div class="my-1">
                                            {{--  --}}
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="StepProgress-item">
                                <!-- Step 7 -->
                                <div class="list-group-item py-3" data-acc-step>
                                    <button type="button"
                                        class="btn btn--block btn--radius btn--size-xlarge button-secondary text-center"
                                        style="width:100%; height: 48px; margin-top:-15px" id="btn_7">Registrasi
                                        Narasi</button>
                                    <div data-acc-content>
                                        <div class="my-1">
                                            {{--  --}}
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="StepProgress-item">
                                <!-- Step 8 -->
                                <div class="list-group-item py-3" data-acc-step>
                                    <button type="button"
                                        class="btn btn--block btn--radius btn--size-xlarge button-secondary text-center"
                                        style="width:100%; height: 48px; margin-top:-15px" id="btn_8">Pengajuan
                                        Produk</button>
                                    <div data-acc-content>
                                        <div class="my-1">
                                            {{--  --}}
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                        <p class="text-center mt-3"><span style="color: red">*</span>Isi Form di atas untuk
                            <b>Pendaftaran
                                Halal</b>
                        </p>

                    </div>

                </form>
            </div>

        </div>

    </main>

    {{-- @include('mobile.component.loader') --}}

    @include('mobile.partials.js')

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('mobile/assets/js/plugins/jquery.accordion-form.min.js') }}"></script>

    <script>
        $(document).ready(function() {
            var current_step;

            setTimeout(() => {
                // Active Select2
                $('.between-input-item-select').select2();
            }, 500);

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
                    $('.current').removeClass('current').addClass('is-done')
                        .next().addClass("current");

                    $(`#btn_${currentStep + 1}`).removeClass('button-secondary').addClass(
                        'button-linear');

                    // set current step
                    current_step = currentStep + 1;

                    return true
                },
            });

            // On click back
            $('a[data-acc-btn-prev]').on('click', function() {
                $('.current').removeClass('current').removeClass('is-done')
                    .prev().addClass("current");

                $(`#btn_${current_step}`).removeClass('button-linear').addClass('button-secondary');

                current_step = current_step - 1;
            });

            $(document).on('change', '#provinsi_pabrik', function() {
                kabupaten_list(this, null, false, null, '#kabupaten_pabrik');
            })

            $(document).on('change', '#provinsi_outlet', function() {
                kabupaten_list(this, null, false, null, '#kabupaten_outlet');
            })
        })

        function kabupaten_list(el, value = null, disabled = false, provinsi_id = null, selector) {
            let provinsi = $(el);
            let kabupaten = $(selector);
            provinsi.prop('disabled', true);
            kabupaten.prop('disabled', true);
            kabupaten.empty();

            return $.ajax({
                type: "GET",
                url: "{{ config('services.halal_url_dev.endpoint') }}kabupaten?kodeprovinsi=" + provinsi.val(),
                dataType: "json",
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

                    $.each(response, function(index, row) {
                        kabupaten.append($('<option>', {
                            value: row.kodekabupaten,
                            text: row.namakabupaten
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
    </script>

</body>

</html>
