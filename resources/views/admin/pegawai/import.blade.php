@extends('layouts.admin')

@section('title', 'Ref Server Simpeg')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Ref Server Simpeg</li>
    <li class="breadcrumb-item active" aria-current="page">Import Ref Server Simpeg</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Import Ref Server Simpeg</div>
            </x-slot>

            <form action="{{ route('admin.pegawai.file_import_ref_server_simpeg') }}" method="post" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <div class="col-lg-12">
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