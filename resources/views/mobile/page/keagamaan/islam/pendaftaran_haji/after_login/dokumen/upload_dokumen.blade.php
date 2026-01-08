<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')


<body class="background_pendaftaran_haji">



    <style>
        .iziToast-wrapper {
            position: absolute;
        }
    </style>

    <main class="main-wrapper">

        <div class="container">

            @include('mobile.page.keagamaan.islam.pendaftaran_haji.header_pendaftaran_haji', [
                'title' => $title,
                'url_back' => route('public.pendaftaran_haji.dokumen_pendaftaran'),
            ])

            <div class="section-gap-top-170 ph-15px">
                <label><span class="text-danger">*</span>{{ $title }} : </label>
                <br>
                <br>
                <img id="originalImage" crossorigin="anonymous" style="display: none;" />
                <img src="{{ asset('mobile/assets/images/icons/upload_dokumen_pendaftaran_haji/image.svg') }}"
                    alt="" class="preview"
                    style="max-width: 90%; width: 90%; display: block; margin-left: auto; margin-right: auto; border: 2px solid #e0e0e0;">
            </div>

            <div class="ph-15px" style="margin-top: 30px">
                <input type="file" name="upload" onchange="pictureSelected(this)" id="input-storage"
                    accept="image/*" style="display: none;">
                <input type="file" name="upload" onchange="pictureSelected(this)" id="input-camera" accept="image/*"
                    capture="camera" style="display: none;">

                @if ($type == 'SELFIE')
                    <div class="menu-items-v2"
                        style="gap: 80px; overflow-x: scroll;margin-top:10px; align-items: center; justify-content: center;">
                        <div align="center">
                            <div class="btn" id="btn-camera">
                                <img width="21" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/upload_dokumen_pendaftaran_haji/camera-solid.svg"
                                    alt="">
                            </div>
                            <div class="text">Ambil Foto</div>
                        </div>
                    </div>
                @else
                    <div class="menu-items-v2"
                        style="gap: 80px; overflow-x: scroll;margin-top:10px; align-items: center; justify-content: center;">
                        <div align="center">
                            <div class="btn" id="btn-storage">
                                <img width="21" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/upload_dokumen_pendaftaran_haji/ic_upload.png"
                                    alt="">
                            </div>
                            <div class="text">Unggah File</div>
                        </div>
                        <div align="center">
                            <div class="btn" id="btn-camera">
                                <img width="21" height="21"
                                    src="{{ asset('mobile') }}/assets/images/icons/upload_dokumen_pendaftaran_haji/camera-solid.svg"
                                    alt="">
                            </div>
                            <div class="text">Ambil Foto</div>
                        </div>
                    </div>
                @endif

                <ul class="default-form-list" style="padding-bottom:30px;">
                    <li class="single-form-item">
                        <button
                            class="btn btn--block btn--radius btn--size-xlarge btn--color-white btn--bg-blue-costume text-center"
                            style="margin-top:20px;width:100%;" id="submit_upload">Upload</button>
                    </li>
                    <li class="single-form-item">
                        <p class="text-danger text-center" id="show-error"></p>
                    </li>
                </ul>

            </div>

        </div>

    </main>


    @include('mobile.partials.js')

    <script>
        var resizingFactor = 0.8;
        var quality = 0.7;

        var fd = new FormData();
        fd.append("_token", "{{ csrf_token() }}");
        fd.append("tipe_upload", "{{ $type }}");

        $(document).ready(function() {

            @if ($statusUploadFile !== 138)
                get_dokumen();
            @endif

            $('#btn-storage').click(function() {
                $('#input-storage').trigger('click');
                $('#show-error').html('');
            });

            $('#btn-camera').click(function() {
                $('#input-camera').trigger('click');
                $('#show-error').html('');
            });

            $('#submit_upload').click(function() {
                upload_dokumen();
            });
        })

        function get_dokumen() {
            let url = "{{ route('public.pendaftaran_haji.get_dokumen') }}";

            $.post({
                    data: {
                        _token: "{{ csrf_token() }}",
                        tipe_file: "{{ $type }}"
                    },
                    url: url,
                    cache: false,
                })
                .done(response => {
                    $('.preview').attr("src", response);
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

        function upload_dokumen() {
            let url = "{{ route('public.pendaftaran_haji.post_upload_dokumen') }}";

            $.post({
                    processData: false,
                    contentType: false,
                    cache: false,
                    data: fd,
                    enctype: 'multipart/form-data',
                    url: url,
                })
                .done((response) => {
                    console.log(response);
                    $('#show-error').html('');
                    window.location.href = "{{ route('public.pendaftaran_haji.dokumen_pendaftaran') }}";
                })
                .fail((errors) => {
                    // console.log(errors.responseJSON.message.ResposeMessage);
                    if (errors.responseJSON.code == 413) {
                        $('#show-error').html('File Image yang anda upload terlalu besar');
                    } else {
                        $('#show-error').html(errors.responseJSON.message.ResposeMessage ?? '');
                    }

                    // token invalid
                    if ((errors.responseJSON.message.name ?? '' == 'JsonWebTokenError') || (errors.responseJSON.message
                            .RC ?? '' == '02')) {
                        window.location.href = "{{ route('public.pendaftaran_haji.list_akun') }}";
                    } else {
                        if (errors.responseJSON.code == 413) {
                            notification_error('File Image yang anda upload terlalu besar');
                        } else {
                            notification_error(errors.responseJSON.message.ResposeMessage ?? '');
                        }
                    }
                });
        }

        async function pictureSelected(t) {
            // storing the original image
            console.log(fileToDataUri(t.files[0]));
            $('#originalImage').attr("src", await fileToDataUri(t.files[0]));

            // compressing the uplodaded image
            document.querySelector("#originalImage").addEventListener("load", () => {
                compressImage(document.querySelector("#originalImage"), resizingFactor, quality);
            });
        }

        function preview(image) {
            $('.preview').attr("src", window.URL.createObjectURL(image)).show();
        }

        function compressImage(imgToCompress, resizingFactor, quality) {
            // showing the compressed image
            const canvas = document.createElement("canvas");
            const context = canvas.getContext("2d");

            const originalWidth = imgToCompress.width;
            const originalHeight = imgToCompress.height;

            const canvasWidth = originalWidth * resizingFactor;
            const canvasHeight = originalHeight * resizingFactor;

            canvas.width = canvasWidth;
            canvas.height = canvasHeight;

            context.drawImage(
                imgToCompress,
                0,
                0,
                originalWidth * resizingFactor,
                originalHeight * resizingFactor
            );

            // reducing the quality of the image
            canvas.toBlob(
                (blob) => {
                    if (blob) {
                        fd.append("upload", blob);
                        preview(blob);
                        console.log(bytesToSize(blob.size));
                    }
                },
                "image/jpeg",
                quality
            );
        }

        function fileToDataUri(field) {
            return new Promise((resolve) => {
                const reader = new FileReader();
                reader.addEventListener("load", () => {
                    resolve(reader.result);
                });
                reader.readAsDataURL(field);
            });
        }

        function bytesToSize(bytes) {
            const sizes = ["Bytes", "KB", "MB", "GB", "TB"];

            if (bytes === 0) {
                return "0 Byte";
            }

            const i = parseInt(Math.floor(Math.log(bytes) / Math.log(1024)));

            return Math.round(bytes / Math.pow(1024, i), 2) + " " + sizes[i];
        }
    </script>

</body>

</html>
