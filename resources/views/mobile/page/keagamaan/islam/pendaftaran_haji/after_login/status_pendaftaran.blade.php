<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')


<body class="background_pendaftaran_haji">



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

                <div class="form-group mb-1">
                    <label>Nama : </label>
                    <input type="text" class="form-text mt-2 form-control" placeholder="" readonly id="NAMA">
                </div>

                <div class="form-group mb-1">
                    <label>NIK : </label>
                    <input type="text" class="form-text mt-2 form-control" placeholder="" readonly id="NIK">
                </div>

                <div class="form-group mb-1">
                    <label>No Validasi : </label>
                    <input type="text" class="form-text mt-2 form-control" placeholder="" readonly id="NO_VALIDASI">
                </div>

                <div class="form-group mb-1">
                    <label>URL SPH : </label>
                    <input type="text" class="form-text mt-2 form-control" placeholder="" readonly id="URL_SPH">
                </div>

                <div class="form-group mb-1">
                    <label>KETERANGAN : </label>
                    <input type="text" class="form-text mt-2 form-control" placeholder="" readonly id="CATATAN">
                </div>

                <div class="form-group mb-1">
                    <label>Status Haji </label>
                    <input type="text" class="form-text mt-2 form-control" placeholder="" readonly id="S_HAJI_TEXT">
                </div>

                <div class="form-group mb-1">
                    <label>Status </label>
                    <input type="text" class="form-text mt-2 form-control" placeholder="" readonly id="STATUS">
                </div>

                <div class="form-group mb-1">
                    <label>Status Pengajuan</label>
                    <input type="text" class="form-text mt-2 form-control" placeholder="" readonly
                        id="S_UPLOAD_NAME">
                </div>
            </div>

        </div>

    </main>


    @include('mobile.partials.js')

    <script>
        $(document).ready(function() {
            get_dokumen();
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

                    //start set value
                    listKeys.map((v, i) => {
                        $(`#${v}`).val(data[v]);

                        if (v == 'S_UPLOAD') {
                            $('#S_UPLOAD_NAME').val(statusPengajuan(data[v]));
                        }
                    });
                    //end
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
