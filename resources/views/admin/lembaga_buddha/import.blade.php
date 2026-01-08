@extends('layouts.admin')

@section('title', $jenisLembaga)
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Lembaga Buddha</li>
    <li class="breadcrumb-item">{{ $jenisLembaga }}</li>
    <li class="breadcrumb-item active" aria-current="page">Import</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Import {{ $jenisLembaga }}</div>
            </x-slot>

            <form action="{{ route('admin.lembaga_buddha.fileImport', $jenisLembaga) }}" method="post" enctype="multipart/form-data">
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