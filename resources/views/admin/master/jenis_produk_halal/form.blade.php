@extends('layouts.admin')

@section('title', 'Jenis Produk Halal')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Jenis Produk Halal</li>
    <li class="breadcrumb-item active" aria-current="page">{{ !empty($data) ? 'Ubah' : 'Tambah' }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Jenis Produk Halal</div>
            </x-slot>

            <form action="{{ !empty($data) ? route('admin.master.jenis_produk_halal.update', $data->id) : route('admin.master.jenis_produk_halal.store') }}" method="post">
                @if (!empty($data))
                    @method('PUT')
                @endif
                @csrf
                
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="nama_jenis_produk_halal" class="form-label">Nama Jenis Produk Halal</label>
                            {{ Form::text('jenis_produk', !empty($data) ? $data->jenis_produk : null, ['class' => 'form-control '.($errors->has('jenis_produk') ? 'is-invalid' : ''), 'placeholder' => 'Nama Jenis Produk Halal']) }}
                            @error('jenis_produk')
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