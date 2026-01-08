<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')


<body class="background_pendaftaran_haji">



    <style>
        /* The Modal (background) */
        .modal {
            display: none;
            /* Hidden by default */
            position: fixed;
            /* Stay in place */
            z-index: 999;
            /* Sit on top */
            padding-top: 100px;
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
            width: 90%;
            border-radius: 6px
        }

        .modal-header {
            padding: 1rem 1rem;
            border-bottom: 1px solid #dee2e6;
        }

        .modal-body {
            padding: 1rem 1rem;
        }


        .button-success {
            background: #42CAB4;
            color: white;
            border-radius: 12px !important;
            /* width: 100%; */
            height: 48px;
        }


        .button-danger {
            background: #E51014;
            color: white;
            border-radius: 12px !important;
            /* width: 100%; */
            height: 48px;
        }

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

            @include('mobile.page.keagamaan.islam.pendaftaran_haji.header_pendaftaran_haji', [
                'title' => $title,
                'url_back' => route('public.pendaftaran_haji.list_menu'),
            ])

            <div class="section-gap-top-170 ph-15px">
                <div class="list-dokumen"></div>

                <ul class="default-form-list" style="padding-top:30px;">
                    <li class="single-form-item">
                        <span><span class="text-danger">*</span>Note: Lengkapi Dokumen diatas.</span>
                        <button
                            class="btn btn--block btn--radius btn--size-xlarge btn--color-white btn--bg-blue-costume text-center"
                            style="width:100%;" id="btn-ajukan">Ajukan Dokumen</button>
                    </li>
                </ul>
            </div>

        </div>

        <div id="modalDetailPengajuan" class="modal">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Pengajuan Pendaftaran</h5>
                </div>

                <div class="modal-body">

                    <div class="form-group mb-1">
                        <label>Nama : </label>
                        <input type="text" class="form-text mt-2 form-control" placeholder="" readonly
                            id="NAMA">
                    </div>

                    <div class="form-group mb-1">
                        <label>NIK : </label>
                        <input type="text" class="form-text mt-2 form-control" placeholder="" readonly
                            id="NIK">
                    </div>

                    <div class="form-group mb-1">
                        <label>No Validasi : </label>
                        <input type="text" class="form-text mt-2 form-control" placeholder="" readonly
                            id="NO_VALIDASI">
                    </div>

                    <div class="form-group mb-1">
                        <label>URL SPH : </label>
                        <input type="text" class="form-text mt-2 form-control" placeholder="" readonly
                            id="URL_SPH">
                    </div>

                    <div class="form-group mb-1">
                        <label>KETERANGAN : </label>
                        <input type="text" class="form-text mt-2 form-control" placeholder="" readonly
                            id="CATATAN">
                    </div>

                    <div class="form-group mb-1">
                        <label>Status Haji </label>
                        <input type="text" class="form-text mt-2 form-control" placeholder="" readonly
                            id="S_HAJI_TEXT">
                    </div>

                    <div class="form-group mb-1">
                        <label>Status </label>
                        <input type="text" class="form-text mt-2 form-control" placeholder="" readonly
                            id="STATUS">
                    </div>

                    <div class="form-group mb-1">
                        <label>Status Pengajuan</label>
                        <input type="text" class="form-text mt-2 form-control" placeholder="" readonly
                            id="S_UPLOAD_NAME">
                    </div>


                    <span class="text-danger" id="msg-dokumen"></span>

                    <div style="display: flex; justify-content: space-between;" class="mt-2">
                        <button type="button" class="btn button-success text-center" id="kirim_ajukan" disabled>Kirim
                            Pengajuan</button>


                        <button type="button" class="btn button-danger text-center"
                            id="btn-modal-cancel">Cancel</button>
                    </div>
                </div>

            </div>
        </div>

    </main>


    @include('mobile.partials.js')

    <script>
        $(document).ready(function() {
            $('.list-dokumen').html('');
            get_dokumen();

            $('#btn-ajukan').click(function() {
                $('#modalDetailPengajuan').css('display', 'block');
            });

            $('#btn-modal-cancel').click(function() {
                $('#modalDetailPengajuan').css('display', 'none');
            })

            $('#kirim_ajukan').click(function() {
                kirimAjukanDokumen();
            });

        })

        function get_dokumen() {
            let url = "{{ route('public.pendaftaran_haji.post_dokumen_pendaftaran') }}";

            $.post(url, {
                    '_token': '{{ csrf_token() }}',
                })
                .done((response) => {
                    console.log(response);
                    let data = response.data.Data[0];
                    let listKeys = Object.keys(data);

                    //start list dokumen
                    let f = '';
                    listKeys.map((v, i) => {
                        if (v.includes('S_')) {
                            if (v !== 'S_HAJI' && v !== 'S_HAJI_TEXT' && v !== 'S_UPLOAD') {
                                let url =
                                    "{{ route('public.pendaftaran_haji.upload_dokumen', ['type' => 'TYPE', 'statusUploadFile' => 'STATUSUPLOADFILE']) }}";
                                let urlFix = url.replace('TYPE', v);
                                let urlFix1 = urlFix.replace('STATUSUPLOADFILE', data[v]);
                                f += `
                                <a href="${data[v] == 141 || data[v] == -99 ? '' : urlFix1}">
                                    <div class="product-gallery-details" style="background-color: ${statusFile(data[v]).color}; padding: 15px !important; border: 1px solid #E1E1E1;">
                                            <img src="{{ asset('mobile/assets/images/icons/upload_dokumen_pendaftaran_haji/${v}.svg') }}" alt="" width="45">
                                            <p style="display: inline-block; margin-left: 15px;">
                                                <span style="font-size: 17px; font-weight: 500;">${titleFile(v)}</span>
                                                <br>
                                                <span style="font-size: 13px;">${statusFile(data[v]).name}</span>
                                                </p>
                                                <img src="{{ asset('mobile/assets/images/icons/upload_dokumen_pendaftaran_haji/arrow-right.svg') }}" alt="" width="30" style="float: right; margin-top: 10px;">
                                    </div>
                                </a>
                                `;
                            }
                        }
                    })
                    $('.list-dokumen').html(f);
                    //end

                    //start set value
                    listKeys.map((v, i) => {
                        $(`#${v}`).val(data[v]);

                        if (v == 'S_UPLOAD') {
                            $('#S_UPLOAD_NAME').val(statusPengajuan(data[v]));
                        }
                    });
                    //end

                    //start jika S_UPLOAD
                    //147 : disetujui, 145 : diproses
                    if (data.S_UPLOAD == 145 || data.S_UPLOAD == 145) {
                        $('#btn-ajukan').html('Detail Ajukan Dokumen');
                        $('#kirim_ajukan').hide();
                    } else {
                        $('#btn-ajukan').html('Ajukan Dokumen');
                        $('#kirim_ajukan').show();
                    }
                    //end

                    //start remove disabled kirim ajukan
                    let blmLengkap = false;
                    listKeys.map((v, i) => {
                        if (v.includes('S_')) {
                            if (v !== 'S_HAJI' && v !== 'S_HAJI_TEXT' && v !== 'S_UPLOAD') {
                                //jika belum upload
                                if (data[v] == 138) {
                                    blmLengkap = true;
                                    return false;
                                }
                            }
                        }

                    });
                    console.log(blmLengkap);
                    if (blmLengkap) {
                        $('#msg-dokumen').html('Dokumen belum lengkap');
                    } else {
                        $('#msg-dokumen').html('');
                        $('#kirim_ajukan').removeAttr('disabled');
                    }
                    //end
                })
                .fail((errors) => {
                    // console.log(errors.responseJSON.message.ResposeMessage);
                    $('.list-dokumen').html('');

                    // token invalid
                    if ((errors.responseJSON.message.name ?? '' == 'JsonWebTokenError') || (errors.responseJSON.message
                            .RC ?? '' == '02')) {
                        window.location.href = "{{ route('public.pendaftaran_haji.list_akun') }}";
                    } else {
                        notification_error(errors.responseJSON.message.ResposeMessage ?? '');
                    }
                });
        }

        function kirimAjukanDokumen() {
            let url = "{{ route('public.pendaftaran_haji.post_ajukan_dokumen') }}";

            $.post(url, {
                    '_token': '{{ csrf_token() }}',
                })
                .done((response) => {
                    console.log(response);
                    window.location.reload();
                })
                .fail((errors) => {
                    // console.log(errors.responseJSON.message.ResposeMessage);

                    // token invalid
                    if ((errors.responseJSON.message.name ?? '' == 'JsonWebTokenError') || (errors.responseJSON.message
                            .RC ?? '' == '02')) {
                        window.location.href = "{{ route('public.pendaftaran_haji.list_akun') }}";
                    } else {
                        notification_error(errors.responseJSON.message.ResposeMessage ?? '');
                    }
                });
        }

        function titleFile(type) {
            // console.log(type);
            switch (type) {
                case 'S_FOTO':
                    return 'Pas Foto';
                    break;

                case 'S_NIK':
                    return 'KTP';
                    break;

                case 'S_SELFIE':
                    return 'Selfie/Verifikasi Wajah + KTP';
                    break;

                case 'S_KK':
                    return 'Kartu Keluarga';
                    break;

                case 'S_IJAZAH_AKTA':
                    return 'Ijazah Akta';
                    break;

                case 'S_BUKTI_BAYAR':
                    return 'Bukti Pembayaran';
                    break;

                default:
                    return 'tidak ditemukan';
                    break;
            }
        }

        function statusFile(kode) {
            let status = @json($statusUploadFile);

            let statusName = '';
            let statusColor = '';

            $.map(status, function(v, i) {
                if (i == kode) {
                    statusName = v.name;
                    statusColor = v.color;
                    return false;
                }
            });
            // console.log(kode);
            // console.log(statusName);

            return {
                'name': statusName,
                'color': statusColor
            }
        }

        function statusPengajuan(kode) {
            let status = @json($statusPengajuan);

            let statusName = '';

            $.map(status, function(v, i) {
                if (i == kode) {
                    statusName = v;
                    return false;
                }
            });
            // console.log(kode);
            // console.log(statusName);

            return statusName;
        }
    </script>

</body>

</html>
