@extends('layouts.satker')

@section('title', 'Beasiswa')
@section('menu_beasiswa', 'active')

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Beasiswa</li>
    <li class="breadcrumb-item active" aria-current="page">Ubah</li>
@endsection

@push('css')
    <style>
        .switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }

        .switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            -webkit-transition: .4s;
            transition: .4s;
        }

        .slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            -webkit-transition: .4s;
            transition: .4s;
        }

        input:checked+.slider {
            background-color: #2196F3;
        }

        input:focus+.slider {
            box-shadow: 0 0 1px #2196F3;
        }

        input:checked+.slider:before {
            -webkit-transform: translateX(26px);
            -ms-transform: translateX(26px);
            transform: translateX(26px);
        }

        /* Rounded sliders */
        .slider.round {
            border-radius: 34px;
        }

        .slider.round:before {
            border-radius: 50%;
        }
    </style>
    <link href="{{ asset('sparic') }}/assets/css/yearpicker.css" rel="stylesheet" />
    <!-- WYSIWYG Editor css -->
@endpush

@section('content')
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-slot name="header">
                    <div class="card-title">Data Beasiswa</div>
                </x-slot>

                <form action="{{ route('beasiswa.update', ['id' => $data->id]) }}" method="post"
                    enctype="multipart/form-data">
                    @method('PUT')
                    @csrf
                    <div class="row">
                        <div class="col-lg-12">
                            @if(auth()->user()->level == 'admin')
                            <div class="mb-3">
                                <label for="satker_id" class="form-label">Satuan Kerja
                                </label>
                                <select name="satker_id" id="satker_id"
                                    class="form-control @error('satker_id') is-invalid @enderror">
                                    <option disabled hidden selected>Pilih Satuan Kerja</option>
                                    @foreach ($satker as $item)
                                        <option value="{{ $item->id }}" @selected(old('satker_id', $data->satker_id) == $item->id)>
                                            {{ $item->nama_satker }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('satker_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            {{--  Field tentang pendis  --}}
                            <div class="mb-3" style="display: none;" id="pendis-field">
                                <label for="pendis" class="form-label">Pendis
                                </label>
                                <select name="pendis" id="pendis"
                                    class="form-control @error('pendis') is-invalid @enderror">
                                    <option disabled hidden selected>Pilih Pendis</option>
                                    @foreach ($pendis as $item)
                                        <option value="{{ $item->kode }}" @selected(old('pendis', $data->pendis) == $item->kode)>
                                            {{ $item->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('pendis')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            @endif

                            {{--  Field tentang pendis ketika login sebagai satker dengan id 1 --}}
                            @if(auth()->user()->satker_id == 1)
                            <div class="mb-3" id="pendis-field">
                                <label for="pendis" class="form-label">Pendis
                                </label>
                                <select name="pendis" id="pendis"
                                    class="form-control @error('pendis') is-invalid @enderror">
                                    <option disabled hidden selected>Pilih Pendis</option>
                                    @foreach ($pendis as $item)
                                        <option value="{{ $item->kode }}" @selected(old('pendis', $data->pendis) == $item->kode)>
                                            {{ $item->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('pendis')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            @endif

                            <div class="mb-3">
                                <label for="penyelenggara" class="form-label">Penyelenggara
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="penyelenggara" id="penyelenggara"
                                    class="form-control @error('penyelenggara') is-invalid @enderror"
                                    placeholder="Masukkan nama penyelenggara"
                                    value="{{ old('penyelenggara', $data->penyelenggara) }}">
                                @error('penyelenggara')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="agama_id" class="form-label">Agama
                                </label>
                                <select name="agama_id" id="agama_id"
                                    class="form-control @error('agama_id') is-invalid @enderror">
                                    <option disabled hidden selected>Pilih Agama</option>
                                    @foreach ($agama as $item)
                                        <option value="{{ $item->id }}" @selected(old('agama_id', $data->agama_id) == $item->id)>
                                            {{ $item->nama_agama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('agama_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="penyelenggara" class="form-label">Tahun
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="tahun" id="yearpicker"
                                    value="{{ old('tahun', $data->tahun) }}"
                                    class="form-control @error('tahun') is-invalid @enderror" placeholder="Tahun"
                                    min="2000" max="2100">
                                @error('tahun')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="nama_beasiswa" class="form-label">Nama Beasiswa
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="nama_beasiswa" id="nama_beasiswa"
                                    class="form-control @error('nama_beasiswa') is-invalid @enderror"
                                    placeholder="Masukkan nama beasiswa"
                                    value="{{ old('nama_beasiswa', $data->nama_beasiswa) }}">
                                @error('nama_beasiswa')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="jenis_beasiswa" class="form-label">Jenis Beasiswa
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="jenis_beasiswa" id="jenis_beasiswa"
                                    class="form-control @error('jenis_beasiswa') is-invalid @enderror"
                                    placeholder="Masukkan jenis beasiswa" value="{{ old('jenis_beasiswa', $data->jenis_beasiswa) }}">
                                @error('jenis_beasiswa')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="target_penerima_beasiswa" class="form-label">
                                    Target Penerimaan Beasiswa
                                </label>
                                <input type="text" name="target_penerima_beasiswa" id="target_penerima_beasiswa"
                                    class="form-control @error('target_penerima_beasiswa') is-invalid @enderror"
                                    placeholder="Masukkan target penerima beasiswa"
                                    value="{{ old('target_penerima_beasiswa', $data->target_penerima_beasiswa) }}">
                                @error('target_penerima_beasiswa')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="row">
                                <div class="mb-3 col-lg-6">
                                    <label for="tanggal_pembukaan" class="form-label">Tanggal Pembukaan
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" name="tanggal_pembukaan" id="tanggal_pembukaan"
                                        class="form-control @error('tanggal_pembukaan') is-invalid @enderror"
                                        placeholder="Masukkan tanggal pembukaan"
                                        value="{{ old('tanggal_pembukaan', $data->tanggal_pembukaan) }}">
                                    @error('tanggal_pembukaan')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="mb-3 col-lg-6">
                                    <label for="tanggal_penutupan" class="form-label">Tanggal Penutupan
                                        <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" name="tanggal_penutupan" id="tanggal_penutupan"
                                        class="form-control @error('tanggal_penutupan') is-invalid @enderror"
                                        placeholder="Masukkan tanggal penutupan"
                                        value="{{ old('tanggal_penutupan', $data->tanggal_penutupan) }}">
                                    @error('tanggal_penutupan')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="kuota_penerima" class="form-label">Kuota Penerima</label>
                                <input type="number" name="kuota_penerima" id="kuota_penerima" min="0"
                                    class="form-control @error('kuota_penerima') is-invalid @enderror"
                                    placeholder="Masukkan kuota penerima"
                                    value="{{ old('kuota_penerima', $data->kuota_penerima) }}">
                                @error('kuota_penerima')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="thumbnail" class="form-label">URL Thumbnail</label>
                                <input type="url" name="thumbnail" id="thumbnail"
                                    class="form-control @error('thumbnail') is-invalid @enderror"
                                    placeholder="Masukkan url thumbnail"
                                    value="{{ old('thumbnail', $data->thumbnail) }}">
                                @error('thumbnail')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="registration_url" class="form-label">URL Pendaftaran</label>
                                <input type="url" name="registration_url" id="registration_url"
                                    class="form-control @error('registration_url') is-invalid @enderror"
                                    placeholder="Masukkan url pendaftaran"
                                    value="{{ old('registration_url', $data->registration_url) }}">
                                @error('registration_url')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="file_url" class="form-label">URL File Petunjuk Teknis</label>
                                <input type="url" name="file_url" id="file_url"
                                    class="form-control @error('file_url') is-invalid @enderror"
                                    placeholder="Masukkan url file petunjuk teknis"
                                    value="{{ old('file_url', $data->file_url) }}">
                                @error('file_url')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea name="deskripsi" id="deskripsi" id="elmi" rows="3" placeholder="Masukkan deskripsi"
                                    class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $data->deskripsi) }}</textarea>
                                @error('deskripsi')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="status_publish" class="form-label">
                                    Apakah Anda ingin langsung mempublikasikan sekarang?
                                </label>
                                <label class="switch">
                                    <input type="checkbox" name="status_publish" value="1"
                                        @checked(old('status_publih', $data->status_publish) == 1)>
                                    <span class="slider round"></span>
                                </label>
                                @error('status_publish')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary w-md">Perbarui</button>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="{{ asset('sparic') }}/assets/js/yearpicker.js"></script>
    <script>
        $(document).ready(function() {

            $("#yearpicker").yearpicker({
                startYear: {{ date('Y') }},
                endYear: {{ date('Y') }} + 9,
                year: {{ $data->tahun }}
            });

        });
    </script>

    <!-- Editor js -->
    <script src="{{ asset('sparic') }}/assets/plugins/tinymce/tinymce.min.js"></script>
    <script>
        (function($) {
            "use strict";

            if ($("#elm1").length > 0) {
                tinymce.init({
                    selector: "textarea#elm1",
                    theme: "modern",
                    menubar: false,
                    height: 300,
                    plugins: [
                        "autolink link lists  hr anchor pagebreak spellchecker",
                        "searchreplace wordcount fullscreen insertdatetime nonbreaking",
                        "table emoticons paste textcolor"
                    ],
                    toolbar: " insertfile undo redo | styleselect |  link | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent  | print preview media fullpage | forecolor backcolor emoticons",
                });
            }

        })(jQuery);
    </script>
    <script>
        function handleSatkerChange(element) {
            const selectedSatkerId = element.value;

            // show pendis field if
            if (selectedSatkerId == 1) {
                const fieldPendis = document.getElementById('pendis-field');
                fieldPendis.style.display = 'block';
            } else {
                const fieldPendis = document.getElementById('pendis-field');
                fieldPendis.style.display = 'none';
            }
        }

        document.addEventListener("DOMContentLoaded", function() {
            const satkerField = document.getElementById('satker_id');
            const fieldPendis = document.getElementById('pendis-field');
            console.log(satkerField.value);
            if (satkerField.value == 1) {
                fieldPendis.style.display = 'block';
            }
        });
    </script>
@endpush
