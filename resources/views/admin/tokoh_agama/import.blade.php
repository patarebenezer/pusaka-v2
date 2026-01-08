@extends('layouts.admin')

@section('title', 'Tokoh Agama')
@section('expand_keagamaan', 'is-expanded')
@section('open_keagamaan', 'open')
@section('expand_agama', 'is-expanded')
@section('open_agama', 'open')
@section('expand_informasi', 'is-expanded')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Tokoh Agama</li>
    <li class="breadcrumb-item active" aria-current="page">Import Tokoh Agama</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Import Tokoh Agama</div>
            </x-slot>

            <form action="{{ route('admin.tokoh_agama.fileImport') }}" method="post" enctype="multipart/form-data">
                @csrf
                
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="jenis_tokoh_agama_id" class="form-label">Jenis Tokoh Agama</label>
                            {{ Form::select('jenis_tokoh_agama_id', $listJenisTokohAgama , null, ['class' => 'form-control '.($errors->has('jenis_tokoh_agama_id') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Jenis Tempat Ibadah']) }}
                            @error('jenis_tokoh_agama_id')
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
            </form>
        </x-card>
    </div>
</div>
@endsection