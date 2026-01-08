@extends('layouts.admin')

@section('title', 'Panduan')
@section('expand_keagamaan', 'is-expanded')
@section('open_keagamaan', 'open')
@section('expand_agama', 'is-expanded')
@section('open_agama', 'open')
@section('expand_panduan', 'is-expanded')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Panduan</li>
    <li class="breadcrumb-item active" aria-current="page">{{ !empty($data) ? 'Ubah' : 'Tambah' }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Panduan</div>
            </x-slot>

            <form action="{{ !empty($data) ? route('admin.panduan.update', $data->id) : route('admin.panduan.store') }}" method="post" enctype="multipart/form-data">
                @if (!empty($data))
                    @method('PUT')
                @endif
                @csrf
                
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="jenis_panduan_id" class="form-label">Jenis Panduan</label>
                            {{ Form::select('jenis_panduan_id', $list_jenis_panduan , !empty($data) ? $data->jenis_panduan_id : null, ['class' => 'form-control '.($errors->has('jenis_panduan_id') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Jenis Bantuan']) }}
                            @error('jenis_panduan_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="kode" class="form-label">Kode</label>
                            {{ Form::text('kode', !empty($data) ? $data->kode : null, ['class' => 'form-control '.($errors->has('kode') ? 'is-invalid' : ''), 'placeholder' => 'Kode Panduan']) }}
                            @error('kode')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul</label>
                            {{ Form::text('judul', !empty($data) ? $data->judul : null, ['class' => 'form-control '.($errors->has('judul') ? 'is-invalid' : ''), 'placeholder' => 'Judul Panduan']) }}
                            @error('judul')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            {{ Form::text('deskripsi', !empty($data) ? $data->deskripsi : null, ['class' => 'form-control '.($errors->has('deskripsi') ? 'is-invalid' : ''), 'placeholder' => 'Deskripsi Panduan']) }}
                            @error('deskripsi')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="pdf_link" class="form-label">Link PDF</label>
                            {{ Form::text('pdf_link', !empty($data) ? $data->pdf_link : null, ['class' => 'form-control '.($errors->has('pdf_link') ? 'is-invalid' : ''), 'placeholder' => 'Link PDF Panduan']) }}
                            @error('pdf_link')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                                <label for="path_file" class="form-label">File (PDF) (Opsional)
                                </label>
                                @if (!empty($data) && $data->path_file)
                                    <a class="badge badge-success mr-1 mb-2 mt-1"
                                        href="{{ Storage::disk('public')->url($data->path_file) }}"><i
                                            class="fa fa-fw fa-eye mr-2"></i>Lihat</a></a>
                                @endif
                                {{ Form::file('path_file', ['class' => 'form-control ' . ($errors->has('path_file') ? 'is-invalid' : ''), 'placeholder' => 'File']) }}
                                @error('path_file')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        <div class="mb-3">
                            <label for="status_publish" class="form-label">Status</label>
                            {{ Form::select('status_publish', [1 => 'Publish', 0 => 'Unpublish'] , !empty($data) ? $data->status_publish : null, ['class' => 'form-control '.($errors->has('status_publish') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Status']) }}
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