@extends('layouts.admin')

@section('title', 'Doa')
@section('expand_keagamaan', 'is-expanded')
@section('open_keagamaan', 'open')
@section('expand_agama', 'is-expanded')
@section('open_agama', 'open')
@section('expand_informasi', 'is-expanded')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Doa</li>
    <li class="breadcrumb-item active" aria-current="page">{{ !empty($data) ? 'Ubah' : 'Tambah' }}</li>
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
                <div class="card-title">Data Doa</div>
            </x-slot>

            <form action="{{ !empty($data) ? route('admin.doa.update', $data->id) : route('admin.doa.store') }}" method="post">
                @if (!empty($data))
                    @method('PUT')
                @endif
                @csrf
                
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="jenis_doa_id" class="form-label">Jenis Doa</label>
                            {{ Form::select('jenis_doa_id', $list_jenis_doa , !empty($data) ? $data->jenis_doa_id : null, ['class' => 'form-control '.($errors->has('jenis_doa_id') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Jenis Doa']) }}
                            @error('jenis_doa_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul</label>
                            {{ Form::text('judul', !empty($data) ? $data->judul : null, ['class' => 'form-control '.($errors->has('judul') ? 'is-invalid' : ''), 'placeholder' => 'Judul Doa']) }}
                            @error('judul')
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

@push('scripts')
    <!-- WYSIWYG Editor js -->
    <script src="{{ asset('sparic') }}/assets/plugins/wysiwyag/jquery.richtext.js"></script>
    <script>
        $(function(e) {
            $('.konten').richText();
        });
    </script>
@endpush