<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

@include('mobile.page.profile.style')

<body>
    <main class="main-wrapper">

        <div class="container">
            <!-- ...:::Start Navbar Section:::... -->
            <div>
                <div class="flex justify-between items-center"
                    style="position: sticky; width: 100%; top: 0; padding-left: 1rem; padding-right: 1rem; background-color: #607BE3; z-index: 100;">
                    <div class="flex items-center gap-4 text-white" style="width: 100%">
                        <a href="{{ route('profile.profile') }}" class="text-white flex gap-4 items-center"
                            style="color: white">
                            <svg xmlns="http://www.w3.org/2000/svg" width="11" height="19" viewBox="0 0 11 19"
                                fill="none">
                                <path d="M9.02075 17.25L1.27075 9.5L9.02075 1.75" stroke="white" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <p class="text-xl">Identitas Diri</p>
                        </a>
                    </div>

                    <div class="flex" style="padding-top: 10px; gap: 10px">
                        <button class="btn text-blue-600 btn--block btn--color-white text-center"
                            style="background:white; border-radius:12px; font-size: 12px" id="btn-perbarui">
                            Perbaharui Data
                        </button>
                    </div>
                </div>

                <div class="bg-gradient pb-1"
                    style="width: 100%; box-shadow: 6px 7px 37px -10px rgba(128,128,128,1); max-width: 540px; padding-top: 1rem;">
                    <div class="flex justify-around">
                        <div class="grid justify-center gap-4">
                            <div class="w-7" style="position: relative; margin: auto">
                                <div style="background: white; padding: 45px; border-radius: 100%; width: 110px; height: 110px; text-align: center; display: none"
                                    id="loadingImage">
                                    <i class="fa-solid fa-circle-notch animated faa-spin"></i>
                                </div>
                                <div id="imageUser">
                                    @if (auth()->user()?->image_profile)
                                        <img src="{{ config('do.url') . auth()->user()?->image_profile }}"
                                            alt="image_profile" class="w-7"
                                            style="border-radius: 100%; border: 4px solid white" />
                                    @else
                                        <img src="{{ asset('mobile') }}/assets/images/AvatarDefault.png"
                                            alt="Not Found Gambar" class="w-7" />
                                    @endif
                                </div>
                                <div style="position: absolute; bottom:0; right: 0; cursor: pointer" id="changeImage">
                                    <img src="{{ asset('mobile') }}/assets/images/Kamera.png" alt="Kamera" />
                                </div>

                                {{-- Profile Image --}}
                                <input type="file" id="fileImageProfile" name="image_profile" style="display: none"
                                    accept="image/*">
                            </div>
                            <div class="text-white text-center">
                                <p class="antialiased" style="font-size: 20px; font-weight: 800; margin-bottom: 10px">
                                    {{ $dataProfile != null ? $dataProfile->NAMA : '-' }}</p>
                                <p class="uppercase text-black px-2 py-1 w-min my-2"
                                    style="font-size: 10px; background: rgba(255, 255, 255, 0.5); border-radius: 2px; margin: auto">
                                    {{ $level == 'registered' ? 'public' : 'pegawai' }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="padding-bottom: 6rem; margin: 2rem 1rem;">
                    <ul class="default-form-list">
                        <li class="single-form-item">
                            <span style="font-size: 14px;font-weight:700;">NIP :<span>
                        </li>
                    </ul>

                    <ul class="default-form-list section-gap-top-15">
                        <li class="single-form-item-v2">
                            <input style="background: rgb(184, 184, 184); cursor: not-allowed" type="text"
                                value="{{ $dataProfile != null ? $dataProfile->NIP_BARU : '-' }}" readonly>
                        </li>
                    </ul>

                    <ul class="default-form-list">
                        <li class="single-form-item">
                            <span style="font-size: 14px;font-weight:700;">Nama :<span>
                        </li>
                    </ul>

                    <ul class="default-form-list section-gap-top-15">
                        <li class="single-form-item-v2">
                            <input style="background: rgb(184, 184, 184); cursor: not-allowed" type="text"
                                value="{{ $dataProfile != null ? $dataProfile->NAMA : '-' }}" readonly>
                        </li>
                    </ul>

                    <ul class="default-form-list">
                        <li class="single-form-item">
                            <span style="font-size: 14px;font-weight:700;">Email :<span>
                        </li>
                    </ul>

                    <ul class="default-form-list section-gap-top-15">
                        <li class="single-form-item-v2">
                            <input style="background: rgb(184, 184, 184); cursor: not-allowed" type="text"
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
                            <input style="background: rgb(184, 184, 184); cursor: not-allowed" type="text"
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
                            <input style="background: rgb(184, 184, 184); cursor: not-allowed" type="text"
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
                            <input style="background: rgb(184, 184, 184); cursor: not-allowed" type="text"
                                value="{{ $dataProfile != null ? $dataProfile->TEMPAT_LAHIR : '-' }}" readonly>
                        </li>
                    </ul>


                    <ul class="default-form-list">
                        <li class="single-form-item">
                            <span style="font-size: 14px;font-weight:700;">Agama :<span>
                        </li>
                    </ul>

                    <ul class="default-form-list section-gap-top-15">
                        <li class="single-form-item-v2">
                            <input style="background: rgb(184, 184, 184); cursor: not-allowed" type="text"
                                value="{{ $dataProfile != null ? $dataProfile->AGAMA : '-' }}" readonly>
                        </li>
                    </ul>

                    <ul class="default-form-list">
                        <li class="single-form-item">
                            <span style="font-size: 14px;font-weight:700;">Pendidikan :<span>
                        </li>
                    </ul>

                    <ul class="default-form-list section-gap-top-15">
                        <li class="single-form-item-v2">
                            <input style="background: rgb(184, 184, 184); cursor: not-allowed" type="text"
                                value="{{ $dataProfile != null ? $dataProfile->PENDIDIKAN : '-' }}" readonly>
                        </li>
                    </ul>


                    <ul class="default-form-list">
                        <li class="single-form-item">
                            <span style="font-size: 14px;font-weight:700;">Level Jabatan :<span>
                        </li>
                    </ul>

                    <ul class="default-form-list section-gap-top-15">
                        <li class="single-form-item-v2">
                            <input style="background: rgb(184, 184, 184); cursor: not-allowed" type="text"
                                value="{{ $dataProfile != null ? $dataProfile->LEVEL_JABATAN : '-' }}" readonly>
                        </li>
                    </ul>

                    <ul class="default-form-list">
                        <li class="single-form-item">
                            <span style="font-size: 14px;font-weight:700;">Pangkat :<span>
                        </li>
                    </ul>

                    <ul class="default-form-list section-gap-top-15">
                        <li class="single-form-item-v2">
                            <input style="background: rgb(184, 184, 184); cursor: not-allowed" type="text"
                                value="{{ $dataProfile != null ? $dataProfile->PANGKAT : '-' }}" readonly>
                        </li>
                    </ul>

                    <ul class="default-form-list">
                        <li class="single-form-item">
                            <span style="font-size: 14px;font-weight:700;">Golongan Ruang :<span>
                        </li>
                    </ul>

                    <ul class="default-form-list section-gap-top-15">
                        <li class="single-form-item-v2">
                            <input style="background: rgb(184, 184, 184); cursor: not-allowed" type="text"
                                value="{{ $dataProfile != null ? $dataProfile->GOL_RUANG : '-' }}" readonly>
                        </li>
                    </ul>
                </div>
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

    @include('mobile.partials.js')

    <script>
        document.querySelector('#btn-perbarui').addEventListener('click', function() {
            document.querySelector('.short-section').style.display = 'block'
        })

        document.querySelector('#btn-cancel').addEventListener('click', function() {
            document.querySelector('.short-section').style.display = 'none'
        })

        $(document).ready(function() {
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('#changeImage').on('click', function() {
                $('#fileImageProfile').click();
            })

            $('#fileImageProfile').on('change', function() {
                var file = this.files[0];

                if (file) {
                    uploadImage(file);
                }
            });
        });

        function uploadImage(file) {
            $('#loadingImage').css('display', '');
            $('#imageUser').css('display', 'none');

            var formData = new FormData();
            formData.append('image_profile', file);

            $.ajax({
                url: '{{ route('profile.update_image_profile') }}',
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    iziToast.success({
                        title: 'Berhasil merubah foto profile!',
                        position: 'topCenter',
                    });

                    $('#loadingImage').css('display', 'none');
                    $('#imageUser').css('display', '');

                    var reader = new FileReader();

                    reader.onload = function(e) {
                        var imageElement = $('<img>').addClass('w-7').attr({
                            'src': e.target.result,
                            'alt': 'image-profile'
                        }).css({
                            'border-radius': '100%',
                            'border': '4px solid white'
                        });

                        $('#imageUser').empty().append(imageElement);
                    };

                    reader.readAsDataURL(file);
                },
                error: function(response) {
                    iziToast.error({
                        title: 'Gagal merubah foto profile!',
                        message: response.responseJSON.message,
                        position: 'topCenter',
                    });
                }
            });
        }
    </script>

</body>

</html>
