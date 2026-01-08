@extends('layouts.admin')

@section('title', 'Berita')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Berita</li>
    <li class="breadcrumb-item active" aria-current="page">{{ !empty($data) ? 'Ubah' : 'Tambah' }} Berita</li>
@endsection

@push('css')
    <!-- WYSIWYG Editor css -->
    <link href="{{ asset('sparic') }}/assets/plugins/wysiwyag/richtext.css" rel="stylesheet" />
@endpush

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Berita</div>
            </x-slot>

            <form action="{{ !empty($data) ? route('admin.berita.update', $data->id) : route('admin.berita.store') }}" method="post" enctype="multipart/form-data">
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
                            <label for="jenis_buku" class="form-label">Kategori Buku</label>
                            {{ Form::select('kategori_berita_id', $listKategoriBerita , !empty($data) ? $data->kategori_berita_id : null, ['class' => 'form-control '.($errors->has('kategori_berita_id') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Kategori Berita']) }}
                            @error('kategori_berita_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul</label>
                            {{ Form::text('judul', !empty($data) ? $data->judul : null, ['class' => 'form-control '.($errors->has('judul') ? 'is-invalid' : ''), 'placeholder' => 'Judul Berita']) }}
                            @error('judul')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="deskripsi_pendek" class="form-label">Deskripsi Pendek</label>
                            {{ Form::text('deskripsi_pendek', !empty($data) ? $data->deskripsi_pendek : null, ['class' => 'form-control '.($errors->has('deskripsi_pendek') ? 'is-invalid' : ''), 'placeholder' => 'Deskripsi Pendek']) }}
                            @error('deskripsi_pendek')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="konten" class="form-label">Konten</label>
                            {!! Form::textarea('konten', !empty($data) ? $data->konten : null, ['class' => 'form-control konten '.($errors->has('konten') ? 'is-invalid' : ''), 'id' => 'konten', 'rows' => 5]) !!}
                            @error('konten')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="path_gambar" class="form-label">Thumbnail (File JPG, JPEG, PNG Maksimal 2MB) </label>
                            @if (!empty($data) && $data->path_gambar)
                                <a class="badge badge-success mr-1 mb-2 mt-1" href="{{ Storage::disk('public')->url($data->path_gambar) }}"><i class="fa fa-fw fa-eye mr-2"></i>Lihat</a></a>
                            @endif   
                            {{ Form::file('path_gambar', ['class' => 'form-control '.($errors->has('path_gambar') ? 'is-invalid' : ''), 'placeholder' => 'Thumbnail']) }}
                            @error('path_gambar')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            {{ Form::select('status', ['pending' => 'Pending', 'publish' => 'Publish' , 'unpublish' => 'Unpublish'] , !empty($data) ? $data->status : null, ['class' => 'form-control '.($errors->has('status') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Status']) }}
                            @error('status')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        {{ Form::hidden('penulis' , !empty($data) ? $data->penulis : auth()->user()->akun, ['class' => 'form-control '.($errors->has('penulis') ? 'is-invalid' : '')]) }}
                        {{ Form::hidden('user_id' , !empty($data) ? $data->user_id : auth()->user()->id, ['class' => 'form-control '.($errors->has('user_id') ? 'is-invalid' : '')]) }}
                        {{ Form::hidden('tanggal_publish' , !empty($data) ? $data->tanggal_publish : date('Y-m-d'), ['class' => 'form-control '.($errors->has('tanggal_publish') ? 'is-invalid' : '')]) }}
                        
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

@push('scripts')
    <!-- WYSIWYG Editor js -->
    <script src="{{ asset('sparic') }}/assets/plugins/wysiwyag/jquery.richtext.js"></script>
    <script>
        $(function(e) {
            $('.konten').richText();
        });
    </script>
@endpush