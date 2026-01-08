@extends('layouts.admin')

@section('title', 'Agama')

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Agama</li>
    <li class="breadcrumb-item active" aria-current="page">
        Ubah
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-slot name="header">
                    <div class="card-title">Data Agama</div>
                </x-slot>

                <form action="{{ route('admin.master.agama.update', ['agama' => $data->id]) }}" method="post">
                    @method('PUT')
                    @csrf
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label for="nama_agama" class="form-label">
                                    Nama Agama <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="nama_agama" placeholder="Nama Agama"
                                    class="form-control @error('nama_agama') is-invalid @enderror"
                                    value="{{ old('nama_agama', $data->nama_agama) }}">
                                @error('nama_agama')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="status_publish" class="form-label">
                                    Status <span class="text-danger">*</span>
                                </label>
                                <div class="form-check form-check-inline @error('status_publish') is-invalid @enderror">
                                    <input class="form-check-input" type="radio" name="status_publish" id="publish"
                                        value="1" @checked(old('status_publish', $data->status_publish) == '1')>
                                    <label class="form-check-label" for="publish">
                                        Publish
                                    </label>
                                </div>
                                <div class="form-check form-check-inline @error('status_publish') is-invalid @enderror">
                                    <input class="form-check-input" type="radio" name="status_publish" id="unpublish"
                                        value="0" @checked(old('status_publish', $data->status_publish) == '0')>
                                    <label class="form-check-label" for="unpublish">
                                        Unpublish
                                    </label>
                                </div>
                                @error('status_publish')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary w-md">Perbarui</button>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
@endsection
