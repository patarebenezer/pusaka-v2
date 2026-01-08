@extends('layouts.admin')

@section('title', 'Satker')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Satker</li>
    <li class="breadcrumb-item active" aria-current="page">{{ !empty($data) ? 'Ubah' : 'Tambah' }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Satker</div>
            </x-slot>

            <form action="{{ !empty($data) ? route('admin.satker.update', $data->id) : route('admin.satker.store') }}" method="post">
                @if (!empty($data))
                    @method('PUT')
                @endif
                @csrf
                
                <div class="row">
                    <div class="col-lg-12">
                        {{ Form::hidden('user_id', !empty($data) ? $data->id : null) }}
                        <div class="mb-3">
                            <label for="nama_satker" class="form-label">Kode Satker</label>
                            {{ Form::text('kode_satker', !empty($data) ? $data->satker->kode_satker : null, ['class' => 'form-control '.($errors->has('kode_satker') ? 'is-invalid' : ''), 'placeholder' => 'Kode Satker']) }}
                            @error('kode_satker')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nama_satker" class="form-label">Nama Satker</label>
                            {{ Form::text('nama_satker', !empty($data) ? $data->satker->nama_satker : null, ['class' => 'form-control '.($errors->has('nama_satker') ? 'is-invalid' : ''), 'placeholder' => 'Nama Satker']) }}
                            @error('nama_satker')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nama_satker" class="form-label">Singkatan</label>
                            {{ Form::text('singkatan', !empty($data) ? $data->satker->singkatan : null, ['class' => 'form-control '.($errors->has('singkatan') ? 'is-invalid' : ''), 'placeholder' => 'Singkatan']) }}
                            @error('singkatan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="akun" class="form-label">Username</label>
                            {{ Form::text('akun', !empty($data) ? $data->akun : null, ['class' => 'form-control '.($errors->has('akun') ? 'is-invalid' : ''), 'placeholder' => 'Username']) }}
                            @error('akun')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            {{ Form::email('email', !empty($data) ? $data->email : null, ['class' => 'form-control '.($errors->has('email') ? 'is-invalid' : ''), 'placeholder' => 'Email']) }}
                            @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        {{-- <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            {{ Form::password('password', ['class' => 'form-control '.($errors->has('password') ? 'is-invalid' : ''), 'placeholder' => 'Password']) }}
                            @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="confirmation_password" class="form-label">Konfirmasi Password</label>
                            {{ Form::password('confirmation_password', ['class' => 'form-control '.($errors->has('confirmation_password') ? 'is-invalid' : ''), 'placeholder' => 'Ulangi Password']) }}
                            @error('confirmation_password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div> --}}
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