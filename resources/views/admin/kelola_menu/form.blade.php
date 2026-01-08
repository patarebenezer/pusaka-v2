@extends('layouts.admin')

@section('title', 'Kelola Menu')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Kelola Menu</li>
    <li class="breadcrumb-item active" aria-current="page">{{ !empty($data) ? 'Ubah' : 'Tambah' }} Kelola Menu</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-slot name="header">
                    <div class="card-title">Data Kelola Menu</div>
                </x-slot>

                <form action="{{ !empty($data) ? route('admin.kelola_menu.update', $data->id) : route('admin.kelola_menu.store') }}"
                    method="post" enctype="multipart/form-data">
                    @if (!empty($data))
                        @method('PUT')
                    @endif
                    @csrf

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label for="title" class="form-label">Judul</label>
                                {{ Form::text('judul', !empty($data) ? $data->judul : null, ['class' => 'form-control ' . ($errors->has('judul') ? 'is-invalid' : ''), 'placeholder' => 'Judul Menu']) }}
                                @error('title')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="title" class="form-label">Slug</label>
                                {{ Form::text('slug', !empty($data) ? $data->slug : null, ['class' => 'form-control ' . ($errors->has('slug') ? 'is-invalid' : ''), 'placeholder' => 'Slug Menu']) }}
                                @error('title')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            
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
