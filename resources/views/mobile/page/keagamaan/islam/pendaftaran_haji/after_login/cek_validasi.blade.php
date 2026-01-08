<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<body>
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

            @include('mobile.page.keagamaan.islam.pendaftaran_haji.header_pendaftaran_haji', ['title' => $title, 'url_back' => route('public.pendaftaran_haji.list_menu')])

            <div class="section-gap-top-170 ph-15px">
                <div class="container">
                    <p style="font-size: 16px">Cek Validasi</p>
                    <hr>
                    <div class="form-group mb-1">
                        <label><span class="text-danger">*</span>Nomor Validasi : </label>
                        <input type="number" class="form-text mt-2 form-control" placeholder="Nomor Validasi" id="no_validasi">
                    </div>
                    <ul class="default-form-list" style="padding-bottom:30px;">
                        <li class="single-form-item">
                            <button
                                class="btn btn--block btn--radius btn--size-xlarge btn--color-white btn--bg-blue-costume text-center"
                                style="margin-top:20px;width:100%;" id="submit_validasi">Cek Validasi</button>
                        </li>
                        <li>
                            <p class="text-danger text-center" id="show-error"></p>
                        </li>
                    </ul>
                </div>
            </div>

        </div>

    </main>

    @include('mobile.partials.js')

    <script>
        $(document).ready(function() {
            $(document).on('click', '#submit_validasi', function() {
                let no_validasi = $('#no_validasi').val();

                $('#submit_validasi').attr('disabled', true);
                $('#submit_validasi').html('<i class="fa-solid fa-circle-notch animated faa-spin"></i>');
                $('#show-error').html('');

                submit_validasi(no_validasi)
            })
        })

        function submit_validasi(no_validasi = null) {
            let url = "{{ route('public.pendaftaran_haji.post_cek_validasi') }}";

            $.post(url, {
                    '_token': '{{ csrf_token() }}',
                    'no_validasi': no_validasi,
                })
                .done((response) => {
                    console.log(response);
                    $('#submit_validasi').removeAttr('disabled');
                    $('#submit_validasi').html('Cek Validasi');
                    if (response.data.Data[0].NO_REGISTRASI !== '{{ session()->get("pendaftaran_haji.no_validasi") }}') {
                        $('#show-error').html('Nomor Validasi tidak cocok');
                        notification_error('Nomor Validasi tidak cocok');
                    }else{
                        window.location.href = "{{ route($next_route) }}";
                    }
                })
                .fail((errors) => {
                    // console.log(errors.responseJSON.message.ResposeMessage);
                    $('#submit_validasi').removeAttr('disabled');
                    $('#submit_validasi').html('Cek Validasi');

                    // token invalid
                    if ((errors.responseJSON.message.name ?? '' == 'JsonWebTokenError') || (errors.responseJSON.message.RC ?? '' == '02')) {
                        window.location.href = "{{ route('public.pendaftaran_haji.list_akun') }}";
                    }else{
                        $('#show-error').html(errors.responseJSON.message.ResposeMessage ?? '');
                        notification_error(errors.responseJSON.message.ResposeMessage ?? '');
                    }
                });

        }
    </script>

</body>

</html>
