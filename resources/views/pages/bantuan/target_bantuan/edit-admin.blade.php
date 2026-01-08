@extends('layouts.admin')

@section('title', 'Target Bantuan')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Target Bantuan</li>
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
                <div class="card-title">Data Tahapan Bantuan</div>
            </x-slot>

            <form action="{{ route('target_bantuan.update', $data->id) }}" method="post">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="satker_id" class="form-label">Nama Satker</label>
                            {{ Form::select('satker_id', $list_satker ,$data->satker_id, ['class' => 'form-control '.($errors->has('satker_id') ? 'is-invalid' : ''), 'placeholder' => 'Pilih satker']) }}
                            @error('satker_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="target_bantuan" class="form-label">Target Bantuan</label>
                            {{ Form::text('target_bantuan', $data->target_bantuan, ['class' => 'form-control '.($errors->has('target_bantuan') ? 'is-invalid' : ''), 'placeholder' => 'Target Bantuan']) }}
                            @error('target_bantuan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label">
                        Aktifkan tahapan sekarang?
                    </label>
                    <label class="switch">
                        <input type="checkbox" name="status" @if(old('status') == 1 || $data->status == 1) checked @endif value="1">
                        <span class="slider round"></span>
                    </label>
                    @error('status')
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
