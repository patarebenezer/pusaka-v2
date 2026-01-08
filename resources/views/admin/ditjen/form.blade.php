@extends('layouts.admin')

@section('title', 'Direktorat Jenderal')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Direktorat Jenderal</li>
    <li class="breadcrumb-item active" aria-current="page">{{ !empty($data) ? 'Ubah' : 'Tambah' }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Direktorat Jenderal</div>
            </x-slot>

            <form action="{{ !empty($data) ? route('admin.ditjen.update', $data->id) : route('admin.ditjen.store') }}" method="post">
                @if (!empty($data))
                    @method('PUT')
                @endif
                @csrf
                
                <div class="row">
                    <div class="col-lg-12">
                        {{ Form::hidden('user_id', !empty($data) ? $data->id : null) }}
                        <div class="mb-3">
                            <label for="agama_id" class="form-label">Agama</label>
                            {{ Form::select('agama_id', $list_agama , !empty($data) ? $data->ditjen->agama_id : null, ['class' => 'form-control '.($errors->has('agama_id') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Agama']) }}
                            @error('agama_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nama_ditjen" class="form-label">Nama Direktorat Jenderal</label>
                            {{ Form::text('nama_ditjen', !empty($data) ? $data->ditjen->nama_ditjen : null, ['class' => 'form-control '.($errors->has('nama_ditjen') ? 'is-invalid' : ''), 'placeholder' => 'Nama Direktorat Jendral']) }}
                            @error('nama_ditjen')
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