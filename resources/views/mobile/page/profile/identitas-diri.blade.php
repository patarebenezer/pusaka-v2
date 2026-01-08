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
                            style="background:white; border-radius:12px; font-size: 12px"
                            onclick="document.getElementById('form_update').submit();">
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
                                    {{ $user->nama_lengkap }}</p>
                                <div class="flex" style="gap: 10px; align-content: center">
                                    <p class="uppercase text-black px-2 py-1 w-min my-2"
                                        style="font-size: 10px; background: rgba(255, 255, 255, 0.5); border-radius: 2px;">
                                        {{ $level == 'registered' ? 'public' : 'pegawai' }}
                                    </p>
                                    @if (auth()->user()->oauthToken)
                                        <p class="uppercase px-2 py-1 w-min my-2"
                                            style="font-size: 10px; background: rgba(56, 253, 66, 0.5); border-radius: 2px; color: white; width: 100%">
                                            Terhubung Ke SSO Pusaka
                                        </p>
                                    @else
                                        <p class="uppercase text-black px-2 py-1 w-min my-2"
                                            style="font-size: 10px; background: rgba(255, 31, 31, 0.5); border-radius: 2px; color: white; width: 100%">
                                            Tidak Terhubung Ke SSO Pusaka
                                        </p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div style="padding-bottom: 6rem; margin: 1rem 1rem; padding-top: 10px">
                    <form id="form_update" action="{{ route('profile.update_profile') }}" method="POST">
                        @csrf

                        {{-- NIK --}}
                        <div>
                            <ul class="default-form-list">
                                <li class="single-form-item">
                                    <span style="font-size: 14px;font-weight:700;">NIK<span>
                                </li>
                            </ul>
                            <ul class="default-form-list section-gap-top-15">
                                <li class="single-form-item-v2">
                                    <input type="text" name="nik" placeholder="NIK"
                                        value="{{ $user->nik != null ? $user->nik : '-' }}">
                                    @error('nik')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </li>
                            </ul>
                        </div>

                        {{-- Is ASN --}}
                        <div>
                            <ul class="default-form-list">
                                <li class="single-form-item">
                                    <span style="font-size: 14px;font-weight:700;">Apakah anda seorang ASN?<span>
                                </li>
                            </ul>
                            <ul class="default-form-list section-gap-top-15">
                                <li class="single-form-item-v2">
                                    <select class="form-control" name="is_asn" id="selectIsAsn">
                                        <option value="" disabled
                                            @if ($user->is_asn === null) selected @endif>
                                            Pilih Salah Satu</option>
                                        <option value="1" @if ($user->is_asn !== null && $user->is_asn === 1) selected @endif>
                                            Ya</option>
                                        <option value="0" @if ($user->is_asn !== null && $user->is_asn === 0) selected @endif>
                                            Tidak</option>
                                    </select>
                                    @error('is_asn')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </li>
                            </ul>
                        </div>

                        {{-- NIP --}}
                        <div style="display: none" id="nipInput">
                            <ul class="default-form-list">
                                <li class="single-form-item">
                                    <span style="font-size: 14px;font-weight:700;">NIP<span>
                                </li>
                            </ul>
                            <ul class="default-form-list section-gap-top-15">
                                <li class="single-form-item-v2">
                                    <input type="text" name="nip" placeholder="NIP"
                                        value="{{ $user->nip != null ? $user->nip : null }}">
                                    @error('nip')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </li>
                            </ul>
                        </div>

                        {{-- Profesi --}}
                        <div style="display: none; margin-bottom: 15px" id="selectProfesi">
                            <ul class="default-form-list">
                                <li class="single-form-item">
                                    <span style="font-size: 14px;font-weight:700;">Profesi<span>
                                </li>
                            </ul>
                            <ul class="default-form-list section-gap-top-15">
                                <li class="single-form-item-v2">
                                    <select name="profesi_id" id="profesi_id"
                                        class="form-control @error('profesi_id') is-invalid @enderror"
                                        data-placeholder="Pilih Profesi" data-allow-clear="true">
                                        <option></option>
                                        <option value="{{ $user->profesi_id }}" selected>
                                            {{ $user?->profesi?->nama_profesi }}
                                        </option>
                                    </select>
                                    @error('profesi_id')
                                        <div class="invalid-feedback" style="margin-top: 10px">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </li>
                            </ul>
                        </div>

                        {{-- Nama Lengkap --}}
                        <div>
                            <ul class="default-form-list">
                                <li class="single-form-item">
                                    <span style="font-size: 14px;font-weight:700;">Nama Lengkap<span>
                                </li>
                            </ul>
                            <ul class="default-form-list section-gap-top-15">
                                <li class="single-form-item-v2">
                                    <input type="text" name="nama_lengkap" placeholder="Nama Lengkap"
                                        value="{{ $user->nama_lengkap }}">
                                    @error('nama_lengkap')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </li>
                            </ul>
                        </div>

                        {{-- Jenis Kelamin --}}
                        <div>
                            <ul class="default-form-list">
                                <li class="single-form-item">
                                    <span style="font-size: 14px;font-weight:700;">Jenis Kelamin<span>
                                </li>
                            </ul>
                            <ul class="default-form-list section-gap-top-15">
                                <li class="single-form-item-v2">
                                    <select class="form-control" name="jenis_kelamin">
                                        <option value="" disabled
                                            @if ($user->jenis_kelamin == null) selected @endif>
                                            Pilih Jenis Kelamin</option>
                                        <option value="Laki-Laki" @if ($user->jenis_kelamin == 'Laki-Laki') selected @endif>
                                            Laki-Laki</option>
                                        <option value="Perempuan" @if ($user->jenis_kelamin == 'Perempuan') selected @endif>
                                            Perempuan</option>
                                    </select>
                                    @error('jenis_kelamin')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </li>
                            </ul>
                        </div>

                        {{-- Email --}}
                        <div>
                            <ul class="default-form-list">
                                <li class="single-form-item">
                                    <span style="font-size: 14px;font-weight:700;">Email<span>
                                </li>
                            </ul>
                            <ul class="default-form-list section-gap-top-15">
                                <li class="single-form-item-v2">
                                    <input style="background: rgb(184, 184, 184); cursor: not-allowed" type="email"
                                        name="email" placeholder="Email" value="{{ $user->email }}" readonly>
                                </li>
                            </ul>
                        </div>

                        {{-- No HP --}}
                        <div>
                            <ul class="default-form-list">
                                <li class="single-form-item">
                                    <span style="font-size: 14px;font-weight:700;" readonly>No.Handphone<span>
                                </li>
                            </ul>
                            <ul class="default-form-list section-gap-top-15">
                                <li class="single-form-item-v2">
                                    <input type="text" name="no_hp" placeholder="Nomor HP"
                                        value="{{ $user->no_hp != null ? $user->no_hp : '-' }}">
                                    @error('no_hp')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </li>
                            </ul>
                        </div>

                        {{-- Tempat Lahir --}}
                        <div>
                            <ul class="default-form-list">
                                <li class="single-form-item">
                                    <span style="font-size: 14px;font-weight:700;">Tempat Lahir<span>
                                </li>
                            </ul>
                            <ul class="default-form-list section-gap-top-15">
                                <li class="single-form-item-v2">
                                    <input type="text" name="tempat_lahir"
                                        value="{{ $user->tempat_lahir != null ? $user->tempat_lahir : '-' }}">
                                    @error('tempat_lahir')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </li>
                            </ul>
                        </div>

                        {{-- Tanggal Lahir --}}
                        <div>
                            <ul class="default-form-list">
                                <li class="single-form-item">
                                    <span style="font-size: 14px;font-weight:700;">Tanggal Lahir<span>
                                </li>
                            </ul>
                            <ul class="default-form-list section-gap-top-15">
                                <li class="single-form-item-v2">
                                    <input type="date" name="tanggal_lahir"
                                        value="{{ $user?->tanggal_lahir?->format('Y-m-d') }}">
                                    @error('tanggal_lahir')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </li>
                            </ul>
                        </div>

                        {{-- Agama --}}
                        <div>
                            <ul class="default-form-list">
                                <li class="single-form-item">
                                    <span style="font-size: 14px;font-weight:700;">Agama<span>
                                </li>
                            </ul>
                            <ul class="default-form-list section-gap-top-15">
                                <li class="single-form-item-v2">
                                    <select name="agama_id" id="agama_id"
                                        class="form-control @error('agama_id') is-invalid @enderror">

                                        @foreach ($listAgama as $item)
                                            <option value="{{ $item->id }}"
                                                {{ $item->id == $user->agama_id ? 'selected' : '' }}>
                                                {{ $item->nama_agama }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('agama_id')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </li>
                            </ul>
                        </div>

                        {{-- Pendidikan --}}
                        <div>
                            <ul class="default-form-list">
                                <li class="single-form-item">
                                    <span style="font-size: 14px;font-weight:700;">Pendidikan<span>
                                </li>
                            </ul>
                            <ul class="default-form-list section-gap-top-15">
                                <li class="single-form-item-v2">
                                    <select name="pendidikan_id" id="pendidikan_id"
                                        class="form-control @error('pendidikan_id') is-invalid @enderror"
                                        data-placeholder="Pilih Pendidikan" data-allow-clear="true">
                                        <option></option>
                                        <option value="{{ $user->pendidikan_id }}" selected>
                                            {{ $user?->pendidikan?->nama_pendidikan }}
                                        </option>
                                    </select>
                                    @error('pendidikan_id')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </li>
                            </ul>
                        </div>

                        {{-- Golongan Ruang --}}
                        <div style="margin-top: 15px; display: none" id="selectGolongan">
                            <ul class="default-form-list">
                                <li class="single-form-item">
                                    <span style="font-size: 14px;font-weight:700;">Golongan Ruang<span>
                                </li>
                            </ul>
                            <ul class="default-form-list section-gap-top-15">
                                <li class="single-form-item-v2">
                                    <select name="golongan_id" id="golongan_id"
                                        class="form-control @error('golongan_id') is-invalid @enderror"
                                        data-placeholder="Pilih Golongan" data-allow-clear="true">
                                        <option></option>
                                        <option value="{{ $user->golongan_id }}" selected>
                                            {{ $user?->golongan?->nama_golongan }}
                                        </option>
                                    </select>
                                    @error('golongan_id')
                                        <div class="invalid-feedback" style="margin-top: 10px">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </li>
                            </ul>
                        </div>

                        {{-- Pangkat --}}
                        <div style="margin-top: 15px; display: none" id="selectPangkat">
                            <ul class="default-form-list">
                                <li class="single-form-item">
                                    <span style="font-size: 14px;font-weight:700;">Pangkat<span>
                                </li>
                            </ul>
                            <ul class="default-form-list section-gap-top-15">
                                <li class="single-form-item-v2">
                                    <select name="pangkat_id" id="pangkat_id"
                                        class="form-control @error('pangkat_id') is-invalid @enderror"
                                        data-placeholder="Pilih Pangkat" data-allow-clear="true">
                                        <option></option>
                                        <option value="{{ $user->pangkat_id }}" selected>
                                            {{ $user?->pangkat?->nama_pangkat }}
                                        </option>
                                    </select>
                                    @error('pangkat_id')
                                        <div class="invalid-feedback" style="margin-top: 10px">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </li>
                            </ul>
                        </div>

                        {{-- Is Disabilitas --}}
                        <div style="margin-top: 15px">
                            <ul class="default-form-list">
                                <li>
                                    <span style="font-size: 14px;font-weight:700;"><label>Disabilitas ? &nbsp;<input
                                                type="checkbox" name="check-disabilitas" id="check-disabilitas"
                                                onclick="showSelectDisabilitas()"
                                                @if ($user->disabilitas != null) checked @endif></label><span>
                                </li>
                            </ul>
                            <ul class="default-form-list section-gap-top-15"
                                @if ($user->disabilitas == null) style="display: none" @endif
                                id="select-disabilitas">
                                <li class="single-form-item-v2">
                                    <select class="form-control" name="disabilitas" id="disabilitas">
                                        <option value="" disabled
                                            @if ($user->disabilitas == null) selected @endif>
                                            Pilih Jenis Disabilitas</option>
                                        <option value="Fisik, Amputasi Tangan/Kaki"
                                            @if ($user->disabilitas == 'Fisik, Amputasi Tangan/Kaki') selected @endif>Fisik, Amputasi
                                            Tangan/Kaki
                                        </option>
                                        <option value="Fisik, Lumpuh Layu atau Kaku Tangan/Kaki"
                                            @if ($user->disabilitas == 'Fisik, Lumpuh Layu atau Kaku Tangan/Kaki') selected @endif>Fisik, Lumpuh Layu
                                            atau Kaku
                                            Tangan/Kaki</option>
                                        <option value="Fisik, Paraplegi"
                                            @if ($user->disabilitas == 'Fisik, Paraplegi') selected @endif>
                                            Fisik, Paraplegi</option>
                                        <option value="Fisik, Celebray/Palsy (CP)"
                                            @if ($user->disabilitas == 'Fisik,Celebray/Palsy (CP)') selected @endif>Fisik, Celebray/Palsy
                                            (CP)
                                        </option>
                                        <option value="Sensorik, Rungu"
                                            @if ($user->disabilitas == 'Sensorik, Rungu') selected @endif>
                                            Sensorik, Rungu</option>
                                        <option value="Sensorik, Wicara"
                                            @if ($user->disabilitas == 'Sensorik, Wicara') selected @endif>
                                            Sensorik, Wicara</option>
                                        <option value="Intelektual, Disabilitas Grahita"
                                            @if ($user->disabilitas == 'Intelektual, Disabilitas Grahita') selected @endif>Intelektual, Disabilitas
                                            Grahita</option>
                                        <option value="Intelektual, Down Syndrome"
                                            @if ($user->disabilitas == 'Intelektual,Down Syndrome') selected @endif>Intelektual, Down
                                            Syndrome
                                        </option>
                                        <option
                                            value="Mental, Psikososial Skizofrenia/Bipolar/Depresi/Anxietas/Gangguan Kepribadian"
                                            @if ($user->disabilitas == 'Mental, PsikososialSkizofrenia/Bipolar/Depresi/Anxietas/Gangguan Kepribadian') selected @endif>Mental, Psikososial
                                            Skizofrenia/Bipolar/Depresi/Anxietas/Gangguan Kepribadian</option>
                                        <option value="Mental, Disabilitas Perkembangan Autis/Hiperaktif"
                                            @if ($user->disabilitas == 'Mental, Disabilitas Perkembangan Autis/Hiperaktif') selected @endif>Mental, Disabilitas
                                            Perkembangan Autis/Hiperaktif</option>
                                    </select>

                                    @error('disabilitas')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </li>
                            </ul>
                        </div>

                        {{-- Alamat --}}
                        <div style="margin-top: 15px">
                            <ul class="default-form-list">
                                <li class="single-form-item">
                                    <span style="font-size: 14px;font-weight:700;">Alamat<span>
                                </li>
                            </ul>
                            <ul class="default-form-list section-gap-top-15">
                                <li class="single-form-item-v2">
                                    <textarea name="alamat"
                                        style="height: 100px; width: 100%; border-radius: 10px; padding: 10px; border-color: border-style: solid; border-width: 2px; border-color: #E1E1E1;">{{ $user->alamat != null ? trim($user->alamat) : '-' }}</textarea>
                                    @error('alamat')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </li>
                            </ul>

                        </div>
                    </form>
                </div>
            </div>
        </div>

        @if (session()->has('success'))
            <div class="short-section modal-msg" style="display:block;">
                <div class="container">
                    <div class="short-wrapper">
                        <center>
                            <img width="100" src="{{ asset('mobile/assets/images/msg_presensi.svg') }}">
                            <h3 style="margin-top:10px;">{{ session()->get('success') }}</h3>
                        </center>

                        <div class="short-btn-group">
                            <button class="btn btn-cancel">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (session()->has('error'))
            <h1>error</h1>
            <div class="short-section modal-msg">
                <div class="container">
                    <div class="short-wrapper">
                        <center>
                            <img width="100" src="{{ asset('mobile/assets/images/msg_presensi.svg') }}">
                            <h3 style="margin-top:10px;">{{ session()->get('error') }}</h3>
                        </center>

                        <div class="short-btn-group">
                            <button class="btn btn-cancel">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </main>

    @include('mobile.partials.js')

    <script>
        $(document).ready(function() {
            setTimeout(() => {
                $('.between-input-item-select').select2();
                $('#selectIsAsn').trigger('change');
            }, 0);

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('#selectIsAsn').on('change', function() {
                let value = $(this).val();

                if (value == 1) {
                    $('#nipInput').css('display', 'block');
                    $('#selectGolongan').css('display', 'block');
                    $('#selectPangkat').css('display', 'block');
                    $('#selectProfesi').css('display', 'none');

                    $('#golongan_id').select2({
                        language: 'id',
                        ajax: {
                            url: "{{ route('select2.group') }}",
                            type: 'GET',
                            dataType: 'json',
                            data: function(params) {
                                return {
                                    search: params.term, // search term
                                    page: params.page || 1
                                };
                            },
                            processResults: function(response) {
                                return response;
                            },
                            cache: true
                        }
                    });
                } else if (value == 0) {
                    $('#nipInput').css('display', 'none');
                    $('#selectGolongan').css('display', 'none');
                    $('#selectPangkat').css('display', 'none');
                    $('#selectProfesi').css('display', 'block');
                    $('#profesi_id').select2({
                        width: '100%',
                        language: 'id',
                        ajax: {
                            url: "{{ route('select2.profession') }}",
                            type: 'GET',
                            dataType: 'json',
                            data: function(params) {
                                return {
                                    search: params.term, // search term
                                    page: params.page || 1
                                };
                            },
                            processResults: function(response) {
                                return response;
                            },
                            cache: true
                        }
                    });
                }
            })

            $('#pendidikan_id').select2({
                language: 'id',
                ajax: {
                    url: "{{ route('select2.education') }}",
                    type: 'GET',
                    dataType: 'json',
                    data: function(params) {
                        return {
                            search: params.term, // search term
                            page: params.page || 1
                        };
                    },
                    processResults: function(response) {
                        return response;
                    },
                    cache: true
                }
            });

            $('#golongan_id').on('change', function() {
                let id = $(this).val();

                $('#pangkat_id').empty();

                $('#pangkat_id').select2({
                    language: 'id',
                    ajax: {
                        url: "{{ route('select2.group-rank', '') }}" + "/" + id,
                        type: 'GET',
                        dataType: 'json',
                        data: function(params) {
                            return {
                                search: params.term, // search term
                                page: params.page || 1
                            };
                        },
                        processResults: function(response) {
                            return response;
                        },
                        cache: true
                    }
                });
            });

            $('.btn-cancel').on('click', function() {
                $('.modal-msg').css('display', 'none');
            })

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

        function showSelectDisabilitas() {
            // Get the checkbox
            var checkBox = document.getElementById("check-disabilitas");
            // Get the output text
            var select = document.getElementById("select-disabilitas");
            var disabilitas = document.getElementById("disabilitas");

            // If the checkbox is checked, display the output text
            if (checkBox.checked == true) {
                select.style.display = "block";
            } else {
                select.style.display = "none";
                disabilitas.value = "";
            }
        }
    </script>

</body>

</html>
