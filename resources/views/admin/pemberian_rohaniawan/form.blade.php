@extends('layouts.admin')

@section('title', 'Pemberian Rohaniawan')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Pemberian Rohaniawan</li>
    <li class="breadcrumb-item active" aria-current="page">{{ !empty($data) ? 'Ubah' : 'Tambah' }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Pemberian Rohaniawan</div>
            </x-slot>

            <form action="{{ !empty($data) ? route('admin.pemberian_rohaniawan.update', $data->id) : route('admin.pemberian_rohaniawan.store') }}" method="post">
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
                            <label for="lembaga_sponsor" class="form-label">Nama Lembaga Sponsor</label>
                            {{ Form::text('lembaga_sponsor', !empty($data) ? $data->lembaga_sponsor : null, ['class' => 'form-control '.($errors->has('nama_sinode') ? 'is-invalid' : ''), 'placeholder' => 'Nama Lembaga Sponsor']) }}
                            @error('lembaga_sponsor')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nama_rohaniwan" class="form-label">Nama Rohaniawan</label>
                            {{ Form::text('nama_rohaniwan', !empty($data) ? $data->nama_rohaniwan : null, ['class' => 'form-control '.($errors->has('nama_rohaniwan') ? 'is-invalid' : ''), 'placeholder' => 'Nama Rohaniawan']) }}
                            @error('nama_rohaniwan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="warga_negara" class="form-label">Warga Negara</label>
                            {{ Form::text('warga_negara', !empty($data) ? $data->warga_negara : null, ['class' => 'form-control '.($errors->has('warga_negara') ? 'is-invalid' : ''), 'placeholder' => 'Warga Negara']) }}
                            @error('warga_negara')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="passport" class="form-label">Passport</label>
                            {{ Form::text('passport', !empty($data) ? $data->passport : null, ['class' => 'form-control '.($errors->has('warga_negara') ? 'is-invalid' : ''), 'placeholder' => 'Passport']) }}
                            @error('passport')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="no_kitas_visa" class="form-label">No Kitas Visa</label>
                            {{ Form::text('no_kitas_visa', !empty($data) ? $data->no_kitas_visa : null, ['class' => 'form-control '.($errors->has('warga_negara') ? 'is-invalid' : ''), 'placeholder' => 'No Kitas Visa']) }}
                            @error('no_kitas_visa')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="perihal_surat" class="form-label">Perihal Surat</label>
                            {{ Form::text('perihal_surat', !empty($data) ? $data->perihal_surat : null, ['class' => 'form-control '.($errors->has('perihal_surat') ? 'is-invalid' : ''), 'placeholder' => 'No Kitas Visa']) }}
                            @error('perihal_surat')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="no_tgl_surat" class="form-label">No Tanggal Surat</label>
                            {{ Form::text('no_tgl_surat', !empty($data) ? $data->no_tgl_surat : null, ['class' => 'form-control '.($errors->has('perihal_surat') ? 'is-invalid' : ''), 'placeholder' => 'No Tanggal Surat']) }}
                            @error('no_tgl_surat')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="jabatan" class="form-label">Jabatan</label>
                            {{ Form::text('jabatan', !empty($data) ? $data->jabatan : null, ['class' => 'form-control '.($errors->has('jabatan') ? 'is-invalid' : ''), 'placeholder' => 'Jabatan']) }}
                            @error('jabatan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">Keterangan</label>
                            {{ Form::text('keterangan', !empty($data) ? $data->keterangan : null, ['class' => 'form-control '.($errors->has('keterangan') ? 'is-invalid' : ''), 'placeholder' => 'Keterangan']) }}
                            @error('keterangan')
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