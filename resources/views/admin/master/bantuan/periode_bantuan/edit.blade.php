@extends('layouts.admin')

@section('title', 'Periode Bantuan')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Periode Bantuan</li>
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
@endpush

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Periode Bantuan</div>
            </x-slot>

            <form action="{{ route('admin.master.periode_bantuan.update', $data->id) }}" method="post">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Periode</label>
                            {{ Form::text('nama', !empty($data) ? $data->nama : null, ['class' => 'form-control '.($errors->has('nama') ? 'is-invalid' : ''), 'placeholder' => 'Nama Periode']) }}
                            @error('nama')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="tahun" class="form-label">Tahun</label>
                            {{ Form::number('tahun', !empty($data) ? $data->tahun : null, [
                                'min' => 2023,
                                'max' => 2100,
                                'size' => 4,
                                'class' => 'form-control '.($errors->has('tahun') ? 'is-invalid' : ''),
                                'placeholder' => 'Tahun, misal : 2023',
                                'oninput' => 'this.value = this.value.slice(0, 4)'
                                ]) }}
                            @error('tahun')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="mb-3 col-lg-6">
                        <label for="tgl_mulai" class="form-label">Tanggal Mulai (mm/dd/yyyy)</label>
                        {{ Form::date('tgl_mulai', !empty($data) ? $data->tgl_mulai : null, ['class' => 'form-control '.($errors->has('tgl_mulai') ? 'is-invalid' : ''), 'placeholder' => 'Tanggal Penutupan']) }}
                        @error('tgl_mulai')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                    <div class="mb-3 col-lg-6">
                        <label for="tgl_selesai" class="form-label">Tanggal Selesai (mm/dd/yyyy)</label>
                        {{ Form::date('tgl_selesai', !empty($data) ? $data->tgl_selesai : null, ['class' => 'form-control '.($errors->has('tgl_selesai') ? 'is-invalid' : ''), 'placeholder' => 'Tanggal Pembukaan']) }}
                        @error('tgl_selesai')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                        @enderror
                    </div>
                </div>
                <div class="mb-3">
                    <label for="is_published" class="form-label">
                        Apakah Anda ingin langsung mempublikasikan sekarang?
                    </label>
                    <label class="switch">
                        <input type="checkbox" name="is_published" @if(old('is_published') == 1 || $data->is_published == 1) checked @endif value="1">
                        <span class="slider round"></span>
                    </label>
                    @error('is_published')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary w-md">Simpan</button>
                </div>
            </form>
        </x-card>
    </div>
</div>
@endsection
