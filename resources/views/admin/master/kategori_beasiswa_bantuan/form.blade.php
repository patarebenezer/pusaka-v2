@extends('layouts.admin')

@section('title', 'Kategori Beasiswa Bantuan')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Kategori Beasiswa Bantuan</li>
    <li class="breadcrumb-item active" aria-current="page">{{ !empty($data) ? 'Ubah' : 'Tambah' }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Kategori Beasiswa Bantuan</div>
            </x-slot>

            <form action="{{ !empty($data) ? route('admin.master.kategori_beasiswa_bantuan.update', $data->id) : route('admin.master.kategori_beasiswa_bantuan.store') }}" method="post">
                @if (!empty($data))
                    @method('PUT')
                @endif
                @csrf
                
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="kategori" class="form-label">Nama Kategori</label>
                            {{ Form::text('kategori', !empty($data) ? $data->kategori_beasiswa_bantuan : null, ['class' => 'form-control '.($errors->has('kategori') ? 'is-invalid' : ''), 'placeholder' => 'Nama Kategori Beasiswa Bantuan']) }}
                            @error('kategori')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="kategori" class="form-label">Jenis Kategori</label>
                            {{ Form::select('jenis_kategori', ['beasiswa'=>'Beasiswa','bantuan'=>'Bantuan','rekap_beasiswa'=>'Rekap Beasiswa','rekap_bantuan'=>'Rekap Bantuan'] , !empty($data) ? $data->jenis_kategori : null, ['class' => 'form-control '.($errors->has('jenis_kategori') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Jenis Kategori']) }}
                            @error('jenis_kategori')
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