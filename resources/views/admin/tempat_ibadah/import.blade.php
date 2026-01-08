@extends('layouts.admin')

@section('title', 'Tempat Ibadah')
@section('expand_keagamaan', 'is-expanded')
@section('open_keagamaan', 'open')
@section('expand_agama', 'is-expanded')
@section('open_agama', 'open')
@section('expand_informasi', 'is-expanded')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Tempat Ibadah</li>
    <li class="breadcrumb-item active" aria-current="page">Import Tempat Ibadah</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Import Tempat Ibadah</div>
            </x-slot>

            <form action="{{ route('admin.tempat_ibadah.fileImport') }}" method="post" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="jenis_tempat_ibadah_id" class="form-label">Jenis Tempat Ibadah</label>
                            {{ Form::select('jenis_tempat_ibadah_id', $listJenisTempatIbadah , null, ['class' => 'form-control '.($errors->has('jenis_tempat_ibadah_id') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Jenis Tempat Ibadah']) }}
                            @error('jenis_tempat_ibadah_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="file" class="form-label">File Excel (Max 16MB)</label>
                            {{ Form::file('file', ['class' => 'form-control '.($errors->has('file') ? 'is-invalid' : '')]) }}
                            @error('file')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary w-md">Import</button>
                </div>
                <br>
                <p class="text-red"><b>Catatan : Setelah Import file membutuhkan command php artisan queue:listen --timeout=0 dari server.</b></p>
            </form>
        </x-card>
    </div>
</div>
@endsection