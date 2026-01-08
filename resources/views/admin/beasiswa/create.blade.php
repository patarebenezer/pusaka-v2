@extends('layouts.admin')

@section('title', 'Bantuan')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Bantuan</li>
    <li class="breadcrumb-item active" aria-current="page">{{ !empty($data) ? 'Ubah' : 'Tambah' }}</li>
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
@endpush

@section('content')
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-slot name="header">
                    <div class="card-title">Data {{ ucwords($request->jenis) }}</div>
                </x-slot>

                <form
                    action="{{ !empty($data) ? route('admin.bantuan.update', [$data->id]) : route('admin.bantuan.store') }}"
                    method="post" enctype="multipart/form-data">
                    @if (!empty($data))
                        @method('PUT')
                    @endif
                    @csrf

                    <input type="hidden" value="{{ $request->jenis }}" name="jenis">
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label for="satker_id" class="form-label">Satuan Kerja <span class="text-muted">(Opsional :
                                        boleh dikosongkan)</span></label>
                                {{ Form::select('satker_id', $satker, !empty($data) ? $data->satker_id : null, [
                                    'class' => 'form-control select2' . ($errors->has('satker_id') ? 'is-invalid' : ''),
                                    'placeholder' => 'Pilih Satuan Kerja',
                                ]) }}
                                @error('satker_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="penyelenggara" class="form-label">Penyelenggara <span
                                        class="text-muted">(wajib)</span></label>
                                {{ Form::text('penyelenggara', !empty($data) ? $data->penyelenggara : null, [
                                    'class' => 'form-control ' . ($errors->has('penyelenggara') ? 'is-invalid' : ''),
                                    'placeholder' => 'Nama
                                                            Penyelenggara',
                                ]) }}
                                @error('penyelenggara')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="jenis" class="form-label">Agama <span
                                        class="text-muted">(wajib)</span></label>
                                {{ Form::select('agama_id', $listAgama, !empty($data) ? $data->agama_id : null, [
                                    'id' => 'agama_id',
                                    'class' => 'form-control ' . ($errors->has('agama_id') ? 'is-invalid' : ''),
                                    'placeholder' => 'Pilih Agama',
                                ]) }}
                                @error('agama_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            @if ($request->jenis == 'bantuan')
                                <div class="mb-3">
                                    <label for="status_publish" class="form-label">Tipe Bantuan / Beasiswa <span
                                            class="text-muted">(wajib)</span></label>
                                    {{ Form::select(
                                        'type',
                                        ['keagamaan' => 'Keagamaan', 'pendidikan' => 'Pendidikan'],
                                        !empty($data) ? $data->type : null,
                                        [
                                            'id' => 'type',
                                            'class' =>
                                                'form-control
                                                                ' . ($errors->has('type') ? 'is-invalid' : ''),
                                            'placeholder' => 'Pilih Tipe Bantuan /
                                                                Beasiswa',
                                        ],
                                    ) }}
                                    @error('type')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            @endif
                            <div class="mb-3 select-pendis"
                                @if (!empty($data) && $data->pendis != null) style="display:block;"
                            @else style="display:none;" @endif>
                                <label for="pendis" class="form-label">Eselon Pendis</label>
                                <select name="pendis"
                                    class="form-control @if ($errors->has('pendis')) is-invalid @endif ">
                                    <option value="">Pilih Eseleon Pendis</option>
                                    <option value="MADRASAH" @if (!empty($data) && $data->pendis == 'MADRASAH') selected @endif>MADRASAH
                                    </option>
                                    <option value="PD-PONTREN" @if (!empty($data) && $data->pendis == 'PD-PONTREN') selected @endif>PD-PONTREN
                                    </option>
                                    <option value="PAI" @if (!empty($data) && $data->pendis == 'PAI') selected @endif>PAI
                                    </option>
                                    <option value="PTKI" @if (!empty($data) && $data->pendis == 'PTKI') selected @endif>PTKI
                                    </option>
                                </select>
                                @error('pendis')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="nama_bantuan" class="form-label">Tahun <span
                                        class="text-muted">(wajib)</span></label>
                                {{ Form::number('tahun', !empty($data) ? $data->tahun : null, [
                                    'id' => 'yearpicker',
                                    'class' => 'form-control ' . ($errors->has('tahun') ? 'is-invalid' : ''),
                                    'placeholder' => 'Tahun',
                                ]) }}
                                @error('tahun')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="nama_bantuan" class="form-label">Nama Bantuan <span
                                        class="text-muted">(wajib)</span></label>
                                {{ Form::text('nama_bantuan', !empty($data) ? $data->nama_bantuan : null, [
                                    'class' => 'form-control ' . ($errors->has('nama_bantuan') ? 'is-invalid' : ''),
                                    'placeholder' => 'Nama
                                                            Bantuan',
                                ]) }}
                                @error('nama_bantuan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="target_penerimaan_bantuan" class="form-label">Target Penerimaan Bantuan</label>
                                {{ Form::text('target_penerima_bantuan', !empty($data) ? $data->target_penerima_bantuan : null, [
                                    'class' => 'form-control ' . ($errors->has('target_penerima_bantuan') ? 'is-invalid' : ''),
                                    'placeholder' => 'Target Penerima Bantuan',
                                ]) }}
                                @error('target_penerima_bantuan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="row">
                                <div class="mb-3 col-lg-6">
                                    <label for="tanggal_pembukaan" class="form-label">Tanggal Pembukaan (Wajib)</label>
                                    {{ Form::date('tanggal_pembukaan', !empty($data) ? $data->tanggal_pembukaan : null, [
                                        'class' => 'form-control ' . ($errors->has('tanggal_pembukaan') ? 'is-invalid' : ''),
                                        'placeholder' => 'Tanggal Pembukaan',
                                    ]) }}
                                    @error('tanggal_pembukaan')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="mb-3 col-lg-6">
                                    <label for="tanggal_penutupan" class="form-label">Tanggal Penutupan (Wajib)</label>
                                    {{ Form::date('tanggal_penutupan', !empty($data) ? $data->tanggal_penutupan : null, [
                                        'class' => 'form-control ' . ($errors->has('tanggal_penutupan') ? 'is-invalid' : ''),
                                        'placeholder' => 'Tanggal Penutupan',
                                    ]) }}
                                    @error('tanggal_penutupan')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="mb-3 col-lg-6">
                                    <label for="path_thumbnail" class="form-label">Thumbnail (JPG, JPEG, PNG Maksimal 2MB)
                                        <span class="text-muted">(Ukuran 346x346 pixel)</span> </label>
                                    @if (!empty($data) && $data->thumbnail)
                                        <a class="badge badge-success mr-1 mb-2 mt-1"
                                            href="{{ config('do.url') . $data->thumbnail }}"><i
                                                class="fa fa-fw fa-eye mr-2"></i>Lihat</a></a>
                                    @endif
                                    {{ Form::file('thumbnail', [
                                        'class' => 'form-control ' . ($errors->has('thumbnail') ? 'is-invalid' : ''),
                                        'placeholder' => 'Thumbnail',
                                    ]) }}
                                    @error('thumbnail')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                                <div class="mb-3 col-lg-6">
                                    <label for="file_juknis" class="form-label">File Juknis (File PDF Maksimal 2MB) </label>
                                    @if (!empty($data) && $data->file_juknis)
                                        <a class="badge badge-success mr-1 mb-2 mt-1"
                                            href="{{ config('do.url') . $data->file_juknis }}"><i
                                                class="fa fa-fw fa-eye mr-2"></i>Lihat</a></a>
                                    @endif
                                    {{ Form::file('file_juknis', [
                                        'class' => 'form-control ' . ($errors->has('file_juknis') ? 'is-invalid' : ''),
                                        'placeholder' => 'File Juknis',
                                    ]) }}
                                    @error('file_juknis')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="kuota_penerima" class="form-label">Kuota Penerimaan</label>
                                {{ Form::number('kuota_penerima', !empty($data) ? $data->kuota_penerima : null, [
                                    'class' => 'form-control ' . ($errors->has('kuota_penerima') ? 'is-invalid' : ''),
                                    'placeholder' => 'Kuota Penerimaan',
                                ]) }}
                                @error('kuota_penerima')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="link_pendaftaran" class="form-label">Link Pendaftaran</label>
                                {{ Form::text('link_pendaftaran', !empty($data) ? $data->juknis_link : null, [
                                    'class' => 'form-control ' . ($errors->has('link_pendaftaran') ? 'is-invalid' : ''),
                                    'placeholder' => 'Link Pendaftaran',
                                ]) }}
                                @error('link_pendaftaran')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="cakupan" class="form-label">Deskripsi</label>
                                {{ Form::textarea('cakupan', !empty($data) ? $data->cakupan : null, [
                                    'id' => 'elm1',
                                    'class' => 'form-control' . ($errors->has('cakupan') ? 'is-invalid' : ''),
                                    'placeholder' => 'Cakupan',
                                ]) }}
                                @error('cakupan')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="status_publish" class="form-label">Tampilkan</label>
                                <!-- {{ Form::select('status_publish', [1 => 'Publish', 0 => 'Unpublish'], !empty($data) ? $data->status_publish : null, ['class' => 'form-control ' . ($errors->has('status_publish') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Status']) }} -->
                                <label class="switch">
                                    <input type="checkbox" name="status_publish"
                                        @if (!empty($data) && $data->status_publish == 1) checked @endif>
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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="{{ asset('sparic') }}/assets/js/yearpicker.js"></script>
    <script>
        $(document).ready(function() {

            $("#yearpicker").yearpicker({
                startYear: {{ date('Y') }},
                endYear: {{ date('Y') }} + 9,
                year: @if (!empty($data))
                    {{ $data->tahun }}
                @else
                    0
                @endif
            });

            @if ($request->jenis == 'bantuan')
                $('#agama_id').on('change', function() {
                    if ($("#agama_id").val() == "1" && $("#type").val() == "pendidikan") {
                        $(".select-pendis").css("display", "block");
                    } else {
                        $(".select-pendis").css("display", "none");
                    }
                });
            @else
                $('#agama_id').on('change', function() {
                    if ($("#agama_id").val() == "1") {
                        $(".select-pendis").css("display", "block");
                    } else {
                        $(".select-pendis").css("display", "none");
                    }
                });
            @endif

            $('#type').on('change', function() {
                if ($("#agama_id").val() == "1" && $("#type").val() == "pendidikan") {
                    $(".select-pendis").css("display", "block");
                } else {
                    $(".select-pendis").css("display", "none");
                }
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
                    toolbar: "insertfile undo redo | styleselect |  link  | bold italic | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent  | print preview media fullpage | forecolor backcolor emoticons",
                });
            }

        })(jQuery);
    </script>
@endpush
