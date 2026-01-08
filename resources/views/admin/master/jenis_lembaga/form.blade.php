@extends('layouts.admin')

@section('title', 'Jenis Lembaga')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Jenis Lembaga</li>
    <li class="breadcrumb-item active" aria-current="page">{{ !empty($data) ? 'Ubah' : 'Tambah' }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Jenis Lembaga</div>
            </x-slot>

            <form action="{{ !empty($data) ? route('admin.master.jenis_lembaga.update', $data->id) : route('admin.master.jenis_lembaga.store') }}" method="post">
                @if (!empty($data))
                    @method('PUT')
                @endif
                @csrf
                
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="agama_id" class="form-label">Agama</label>
                            {{ Form::select('agama_id', $list_agama , !empty($data) ? $data->agama_id : null, ['class' => 'form-control '.($errors->has('agama_id') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Agama']) }}
                            @error('agama_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="jenis_lembaga" class="form-label">Jenis Lembaga</label>
                            {{ Form::text('jenis_lembaga', !empty($data) ? $data->jenis_lembaga : null, ['class' => 'form-control '.($errors->has('jenis_lembaga') ? 'is-invalid' : ''), 'placeholder' => 'Nama Jenis Lembaga']) }}
                            @error('jenis_lembaga')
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