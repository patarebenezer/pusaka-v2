@extends('layouts.admin')

@section('title', 'Kategori Berita')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Kategori Berita</li>
    <li class="breadcrumb-item active" aria-current="page">{{ !empty($data) ? 'Ubah' : 'Tambah' }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Kategori Berita</div>
            </x-slot>

            <form action="{{ !empty($data) ? route('admin.master.kategori_berita.update', $data->id) : route('admin.master.kategori_berita.store') }}" method="post">
                @if (!empty($data))
                    @method('PUT')
                @endif
                @csrf
                
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="kategori" class="form-label">Nama Kategori Berita</label>
                            {{ Form::text('kategori', !empty($data) ? $data->kategori_berita : null, ['class' => 'form-control '.($errors->has('kategori') ? 'is-invalid' : ''), 'placeholder' => 'Nama Kategori Berita']) }}
                            @error('kategori')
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