@extends('layouts.admin')

@section('title', 'Kalender Agama')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Kalender Agama</li>
    <li class="breadcrumb-item active" aria-current="page">{{ !empty($data) ? 'Ubah' : 'Tambah' }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Kalender Agama</div>
            </x-slot>

            <form action="{{ !empty($data) ? route('admin.kalender_agama.update', [$data->id]) : route('admin.kalender_agama.store') }}" method="post">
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
                            <label for="nama_lembaga" class="form-label">Nama Event</label>
                            {{ Form::text('event', !empty($data) ? $data->event : null, ['class' => 'form-control '.($errors->has('event') ? 'is-invalid' : ''), 'placeholder' => 'Nama Event']) }}
                            @error('event')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="ketua" class="form-label">Keterangan</label>
                            {{ Form::text('keterangan', !empty($data) ? $data->keterangan : null, ['class' => 'form-control '.($errors->has('keterangan') ? 'is-invalid' : ''), 'placeholder' => 'Keterangan']) }}
                            @error('keterangan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="tahun_berdiri" class="form-label">Tanggal</label>
                            {{ Form::date('tanggal', !empty($data) ? $data->tanggal : null, ['class' => 'form-control '.($errors->has('tanggal') ? 'is-invalid' : ''), 'placeholder' => 'Tanggal']) }}
                            @error('tanggal')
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

@push('scripts')
@endpush