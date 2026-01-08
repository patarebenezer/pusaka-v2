@extends('layouts.satker')

@section('title', 'Rekap Beasiswa')
@section('menu_beasiswa', 'active')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Rekap Beasiswa</li>
    <li class="breadcrumb-item active" aria-current="page">Tambah</li>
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
    <!-- WYSIWYG Editor css -->
@endpush\

@section('content')
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-slot name="header">
                    <div class="card-title">Data Rekap Beasiswa</div>
                </x-slot>
                <form action="{{ route('beasiswa.rekap.store') }}" method="post">
                    @csrf
                    <input type="hidden" name="beasiswa_id" value="{{ $beasiswa->id }}">
                    <input  type="hidden" name="agama_id" value="{{$beasiswa->agama_id}}">
                    
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label for="nik" class="form-label">
                                    NIK
                                </label>
                                <input type="text" name="nik" class="form-control @error('nik') is-invalid @enderror"
                                    placeholder="Masukkan Nomor Telepon Lembaga" value="{{ old('nik') }}">
                                @error('nik')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="nama" class="form-label">
                                    Nama Penerima
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="nama"
                                    class="form-control @error('nama') is-invalid @enderror"
                                    placeholder="Masukkan Nama Penerima" value="{{ old('nama') }}">
                                @error('nama')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin
                                    <span class="text-danger">*</span>
                                </label>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="pria" value="Laki-laki" @checked(old('jenis_kelamin') == 'Laki-laki')
                                        name="jenis_kelamin" class="custom-control-input">
                                    <label class="custom-control-label" for="pria">Laki-laki</label>
                                </div>
                                <div class="custom-control custom-radio custom-control-inline">
                                    <input type="radio" id="wanita" value="Perempuan" @checked(old('jenis_kelamin') == 'Perempuan')
                                        name="jenis_kelamin" class="custom-control-input">
                                    <label class="custom-control-label" for="wanita">Perempuan</label>
                                </div>
                                @error('jenis_kelamin')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="no_telp" class="form-label">
                                    Nomor Telepon
                                </label>
                                <input type="text" name="no_telp"
                                    class="form-control @error('no_telp') is-invalid @enderror"
                                    placeholder="Masukkan Nomor Telepon" value="{{ old('no_telp') }}">
                                @error('no_telp')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="asal_sekolah" class="form-label">
                                    Asal Sekolah
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="asal_sekolah"
                                    class="form-control @error('asal_sekolah') is-invalid @enderror"
                                    placeholder="Masukkan Asal Sekolah" value="{{ old('asal_sekolah') }}">
                                @error('asal_sekolah')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="alamat" class="form-label">
                                    Alamat
                                    <span class="text-danger">*</span>
                                </label>
                                <textarea name="alamat" rows="3" class="form-control @error('alamat') is-invalid @enderror"
                                    placeholder="Masukkan Alamat">{{ old('alamat') }}</textarea>
                                @error('alamat')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="provinsi_id" class="form-label">
                                    Provinsi
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="provinsi_id" id="provinsi_id" required
                                    class="form-control @error('provinsi_id') is-invalid @enderror"
                                    data-placeholder="Pilih Provinsi" data-allow-clear="true">
                                    <option></option>
                                </select>
                                @error('provinsi_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="kabupaten_id" class="form-label">
                                    Kabupaten
                                    <span class="text-danger">*</span>
                                </label>
                                <select name="kabupaten_id" id="kabupaten_id" required
                                    class="form-control @error('kabupaten_id') is-invalid @enderror"
                                    data-placeholder="Pilih Kabupaten" data-allow-clear="true">
                                    <option></option>
                                </select>
                                @error('kabupaten_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="jumlah" class="form-label">
                                    Jumlah Beasiswa
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="jumlah"
                                    class="form-control @error('jumlah') is-invalid @enderror"
                                    placeholder="Masukkan Jumlah Beasiswa" value="{{ old('jumlah') }}">
                                @error('jumlah')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="tahun" class="form-label">
                                    Tahun
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="number" name="tahun" value="{{ old('tahun') }}"
                                    class="form-control @error('tahun') is-invalid @enderror" placeholder="Tahun"
                                    min="2000" max="2100">
                                @error('tahun')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="thumbnail" class="form-label">
                                    URL Thumbnail
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="url" name="thumbnail"
                                    class="form-control @error('thumbnail') is-invalid @enderror"
                                    placeholder="Masukkan url thumbnail" value="{{ old('thumbnail') }}">
                                @error('thumbnail')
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
                                        @checked(old('status_publish') == 1)>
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
                        <button type="submit" class="btn btn-primary w-md">Simpan</button>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/i18n/id.js"></script>
    <script>
        $(document).ready(function() {

            $('#provinsi_id').select2({
                language: 'id',
                ajax: {
                    url: "{{ route('select2.provinsi') }}",
                    type: 'GET',
                    dataType: 'json',
                    delay: 250,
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

            var provinsiSelect = $('#provinsi_id');

            $.ajax({
                type: 'GET',
                url: "{{ route('select2.provinsi.selected', '') }}/{{ old('provinsi_id') ?? 0 }}"
            }).then(function(response) {
                // create the option and append to Select2
                var option = new Option(response.data.text, response.data.id, true, true);
                provinsiSelect.append(option).trigger('change');

                // manually trigger the `select2:select` event
                provinsiSelect.trigger({
                    type: 'select2:select',
                    params: {
                        data: data
                    }
                });
            });

            $('#provinsi_id').change(function() {
                var id = $(this).val();

                $('#kabupaten_id').empty();

                $('#kabupaten_id').select2({
                    language: 'id',
                    ajax: {
                        url: "{{ route('select2.kabupaten', '') }}" + "/" + id,
                        type: 'GET',
                        dataType: 'json',
                        delay: 250,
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
                    },
                })
            });

            var kabupatenSelect = $('#kabupaten_id').select2({
                language: 'id'
            });

            $.ajax({
                type: 'GET',
                url: "{{ route('select2.kabupaten.selected', '') }}/{{ old('kabupaten_id') ?? 0 }}"
            }).then(function(response) {
                // create the option and append to Select2
                var option = new Option(response.data.text, response.data.id, true, true);
                kabupatenSelect.append(option).trigger('change');

                // manually trigger the `select2:select` event
                kabupatenSelect.trigger({
                    type: 'select2:select',
                    params: {
                        data: data
                    }
                });
            });
        });
    </script>
@endpush
