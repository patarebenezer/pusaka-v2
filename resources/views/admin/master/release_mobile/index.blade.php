@extends('layouts.admin')

@section('title', 'Release Mobile')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Release Mobile</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Release Mobile</div>
            </x-slot>

            @if (Session::get('success'))
            <div class="alert alert-success fade show" role="alert">
                <strong>{{Session::get('success')}}</strong> 
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif

            @if (Session::get('error'))
            <div class="alert alert-danger fade show" role="alert">
                <strong>{{Session::get('error')}}</strong> 
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            @endif

            <form action="{{ route('admin.master.release_mobile.update', $data->id) }}" method="post">
                @csrf
                
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="build_release_android" class="form-label">Build Release Android</label>
                            {{ Form::text('build_release_android', !empty($data) ? $data->build_release_android : null, ['class' => 'form-control '.($errors->has('build_release_android') ? 'is-invalid' : ''), 'placeholder' => 'Build Release Android']) }}
                            @error('build_release_android')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="build_release_ios" class="form-label">Build Release Ios</label>
                            {{ Form::text('build_release_ios', !empty($data) ? $data->build_release_ios : null, ['class' => 'form-control '.($errors->has('build_release_ios') ? 'is-invalid' : ''), 'placeholder' => 'Build Release Ios']) }}
                            @error('build_release_ios')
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