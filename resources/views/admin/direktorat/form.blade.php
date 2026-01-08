@extends('layouts.admin')

@section('title', 'Direktorat')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Direktorat</li>
    <li class="breadcrumb-item active" aria-current="page">{{ !empty($data) ? 'Ubah' : 'Tambah' }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Direktorat</div>
            </x-slot>

            <form action="{{ !empty($data) ? route('admin.direktorat.update', $data->id) : route('admin.direktorat.store') }}" method="post">
                @if (!empty($data))
                    @method('PUT')
                @endif
                @csrf
                
                <div class="row">
                    <div class="col-lg-12">
                        {{ Form::hidden('user_id', !empty($data) ? $data->id : null) }}
                        <div class="mb-3">
                            <label for="ditjen_id" class="form-label">Direktorat Jenderal</label>
                            {{ Form::select('ditjen_id', $list_ditjen , !empty($data) ? $data->direktorat->ditjen_id : null, ['class' => 'form-control '.($errors->has('ditjen_id') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Ditjen']) }}
                            @error('ditjen_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nama_direktorat" class="form-label">Nama Direktorat</label>
                            {{ Form::text('nama_direktorat', !empty($data) ? $data->direktorat->nama_direktorat : null, ['class' => 'form-control '.($errors->has('nama_direktorat') ? 'is-invalid' : ''), 'placeholder' => 'Nama Direktorat']) }}
                            @error('nama_direktorat')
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