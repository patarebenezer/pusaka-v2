@extends('layouts.admin')

@section('title', 'Buku Pelajaran')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Buku Pelajaran</li>
    <li class="breadcrumb-item active" aria-current="page">{{ !empty($data) ? 'Ubah' : 'Tambah' }} Buku Pelajaran</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Buku Pelajaran</div>
            </x-slot>

            <form action="{{ !empty($data) ? route('admin.buku_pelajaran.update', $data->id) : route('admin.buku_pelajaran.store') }}" method="post" enctype="multipart/form-data">
                @if (!empty($data))
                    @method('PUT')
                @endif
                @csrf
                
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="agama_id" class="form-label">Agama</label>
                            {{ Form::select('agama_id', $listAgama , !empty($data) ? $data->agama_id : null, ['class' => 'form-control '.($errors->has('agama_id') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Agama']) }}
                            @error('agama_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="jenis_buku" class="form-label">Jenis</label>
                            {{ Form::select('jenis_buku', ['Pelajaran' => 'Pelajaran', 'Umum' => 'Umum'] , !empty($data) ? $data->jenis_buku : null, ['class' => 'form-control '.($errors->has('jenis_buku') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Jenis Buku']) }}
                            @error('jenis_buku')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="jenjang" class="form-label">Jejang</label>
                            {{ Form::text('jenjang', !empty($data) ? $data->judul : null, ['class' => 'form-control '.($errors->has('jenjang') ? 'is-invalid' : ''), 'placeholder' => 'Jenjang']) }}
                            @error('jenjang')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul</label>
                            {{ Form::text('judul', !empty($data) ? $data->judul : null, ['class' => 'form-control '.($errors->has('judul') ? 'is-invalid' : ''), 'placeholder' => 'Judul Buku Pelajaran']) }}
                            @error('judul')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="path_buku" class="form-label">Buku (File PDF, DOCX, DOC Maksimal 10MB) </label>
                            @if (!empty($data) && $data->path_buku)
                                <a class="badge badge-success mr-1 mb-2 mt-1" href="{{ Storage::disk('public')->url($data->path_buku) }}"><i class="fa fa-fw fa-eye mr-2"></i>Lihat</a></a>
                            @endif   
                            {{ Form::file('path_buku', ['class' => 'form-control '.($errors->has('path_buku') ? 'is-invalid' : ''), 'placeholder' => 'Buku']) }}
                            @error('path_buku')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="path_thumbnail" class="form-label">Thumbnail (File JPG, JPEG, PNG Maksimal 2MB) </label>
                            @if (!empty($data) && $data->path_thumbnail)
                                <a class="badge badge-success mr-1 mb-2 mt-1" href="{{ Storage::disk('public')->url($data->path_thumbnail) }}"><i class="fa fa-fw fa-eye mr-2"></i>Lihat</a></a>
                            @endif   
                            {{ Form::file('path_thumbnail', ['class' => 'form-control '.($errors->has('path_thumbnail') ? 'is-invalid' : ''), 'placeholder' => 'Thumbnail']) }}
                            @error('path_thumbnail')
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

@push('css')
    <!-- WYSIWYG Editor css -->
    <link href="{{ asset('sparic') }}/assets/plugins/wysiwyag/richtext.css" rel="stylesheet" />
@endpush

@push('scripts')
    <!-- WYSIWYG Editor js -->
    <script src="{{ asset('sparic') }}/assets/plugins/wysiwyag/jquery.richtext.js"></script>
    <script>
	    $('.wysiwyag').richText();
    </script>
@endpush