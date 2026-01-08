@extends('layouts.admin')

@section('title', 'Penyuluh Khonghucu')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Khonghucu</li>
    <li class="breadcrumb-item">Penyuluh Khonghucu</li>
    <li class="breadcrumb-item active" aria-current="page">Import</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Import Penyuluh Khonghucu</div>
            </x-slot>

            <form action="{{ route('admin.penyuluh_khonghucu.fileImport') }}" method="post" enctype="multipart/form-data">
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
            </form>
        </x-card>
    </div>
</div>
@endsection