@extends('layouts.admin')

@section('title', 'Materi Keagamaan')
@section('expand_keagamaan', 'is-expanded')
@section('open_keagamaan', 'open')
@section('expand_agama', 'is-expanded')
@section('open_agama', 'open')
@section('expand_informasi', 'is-expanded')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Materi Keagamaan</li>
    <li class="breadcrumb-item active" aria-current="page">{{ !empty($data) ? 'Ubah' : 'Tambah' }} Materi Keagamaan</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Materi Keagamaan</div>
            </x-slot>

            <form action="{{ !empty($data) ? route('admin.materi_keagamaan.update', $data->id) : route('admin.materi_keagamaan.store') }}" method="post" enctype="multipart/form-data">
                @if (!empty($data))
                    @method('PUT')
                @endif
                @csrf
                
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="agama_id" class="form-label">Agama</label>
                            {{ Form::select('agama_id', $listAgama , !empty($data) ? $data->agama_id : null, ['class' => 'form-control '.($errors->has('jenis_ormas_id') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Agama']) }}
                            @error('agama_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul</label>
                            {{ Form::text('judul', !empty($data) ? $data->judul : null, ['class' => 'form-control '.($errors->has('judul') ? 'is-invalid' : ''), 'placeholder' => 'Judul Materi Keagamaan']) }}
                            @error('judul')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="materi" class="form-label">Materi Keagamaan</label>
                            {{ Form::textarea('materi', !empty($data) ? $data->materi : null, ['class' => 'form-control wysiwyag '.($errors->has('materi') ? 'is-invalid' : '')]) }}
                            @error('materi')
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