@extends('layouts.satker')

@section('title', 'Pelatihan')
@section('menu_pelatihan', 'active')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">
        <a href="{{ route('pelatihan.index') }}">Pelatihan</a>
    </li>
    <li class="breadcrumb-item">Edit</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <div class="card">
                <form action="{{ route('pelatihan.update', ['id' => $data->id]) }}" method="post">
                    @method('PUT')
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="nama_pelatihan" class="form-label text-dark">
                                Nama Pelatihan <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nama_pelatihan"
                                class="form-control @error('nama_pelatihan') is-invalid @enderror"
                                value="{{ old('nama_pelatihan', $data->nama_pelatihan) }}"
                                placeholder="Masukkan nama pelatihan">
                            @error('nama_pelatihan')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="penyelenggara" class="form-label text-dark">
                                Penyelenggara <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="penyelenggara"
                                class="form-control @error('penyelenggara') is-invalid @enderror"
                                value="{{ old('penyelenggara', $data->penyelenggara) }}"
                                placeholder="Masukkan nama penyelenggara">
                            @error('penyelenggara')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="tanggal_mulai_daftar" class="form-label text-dark">
                                        Tanggal Mulai Daftar <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" name="tanggal_mulai_daftar"
                                        class="form-control @error('tanggal_mulai_daftar') is-invalid @enderror"
                                        value="{{ old('tanggal_mulai_daftar', $data->tanggal_mulai_daftar->format('Y-m-d')) }}">
                                    @error('tanggal_mulai_daftar')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="tanggal_akhir_daftar" class="form-label text-dark">
                                        Tanggal Akhir Daftar <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" name="tanggal_akhir_daftar"
                                        class="form-control @error('tanggal_akhir_daftar') is-invalid @enderror"
                                        value="{{ old('tanggal_akhir_daftar', $data->tanggal_akhir_daftar->format('Y-m-d')) }}">
                                    @error('tanggal_akhir_daftar')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="tanggal_mulai_pelaksanaan" class="form-label text-dark">
                                        Tanggal Mulai Pelaksanaan <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" name="tanggal_mulai_pelaksanaan"
                                        class="form-control @error('tanggal_mulai_pelaksanaan') is-invalid @enderror"
                                        value="{{ old('tanggal_mulai_pelaksanaan', $data->tanggal_mulai_pelaksanaan->format('Y-m-d')) }}">
                                    @error('tanggal_mulai_pelaksanaan')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="tanggal_akhir_pelaksanaan" class="form-label text-dark">
                                        Tanggal Akhir Pelaksanaan <span class="text-danger">*</span>
                                    </label>
                                    <input type="date" name="tanggal_akhir_pelaksanaan"
                                        class="form-control @error('tanggal_akhir_pelaksanaan') is-invalid @enderror"
                                        value="{{ old('tanggal_akhir_pelaksanaan', $data->tanggal_akhir_pelaksanaan->format('Y-m-d')) }}">
                                    @error('tanggal_akhir_pelaksanaan')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="jenis" class="form-label text-dark d-block">
                                Jenis <span class="text-danger">*</span>
                            </label>
                            <select name="jenis" class="form-control select2 @error('jenis') is-invalid @enderror"
                                data-placeholder="Pilih Jenis">
                                <option></option>
                                <option value="DARING" @selected(old('jenis', $data->jenis))>DARING</option>
                                <option value="LURING" @selected(old('jenis', $data->jenis))>LURING</option>
                                <option value="BLENDED" @selected(old('jenis', $data->jenis))>BLENDED</option>
                            </select>
                            @error('jenis')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="target" class="form-label text-dark">
                                Target <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="target"
                                class="form-control @error('target') is-invalid @enderror"
                                value="{{ old('target', $data->target) }}"
                                placeholder="Masukkan target">
                            @error('target')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="kuota" class="form-label text-dark">
                                Kuota
                            </label>
                            <input type="number" name="kuota"
                                class="form-control @error('kuota') is-invalid @enderror"
                                value="{{ old('kuota', $data->kuota) }}"
                                placeholder="Masukkan kuota">
                            @error('kuota')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="tempat" class="form-label text-dark">
                                Tempat
                            </label>
                            <textarea name="tempat" rows="3" class="form-control @error('tempat') is-invalid @enderror" placeholder="Masukkan tempat">{{ old('tempat', $data->tempat) }}</textarea>
                            @error('tempat')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="deskripsi" class="form-label text-dark">
                                Deskripsi
                            </label>
                            <textarea name="deskripsi" rows="3" class="form-control @error('deskripsi') is-invalid @enderror" placeholder="Masukkan deskripsi">{{ old('deskripsi', $data->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="thumbnail" class="form-label text-dark">
                                URL Thumbnail
                            </label>
                            <input type="url" name="thumbnail"
                                class="form-control @error('thumbnail') is-invalid @enderror"
                                value="{{ old('thumbnail', $data->thumbnail) }}"
                                placeholder="Masukkan url thumbnail">
                            @error('thumbnail')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="file_url" class="form-label text-dark">
                                URL File Petunjuk Teknis
                            </label>
                            <input type="url" name="file_url"
                                class="form-control @error('file_url') is-invalid @enderror"
                                value="{{ old('file_url', $data->file_url) }}"
                                placeholder="Masukkan url file petunjuk teknis">
                            @error('file_url')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="registration_url" class="form-label text-dark">
                                URL Pendaftaran
                            </label>
                            <input type="url" name="registration_url"
                                class="form-control @error('registration_url') is-invalid @enderror"
                                value="{{ old('registration_url', $data->registration_url) }}"
                                placeholder="Masukkan url pendaftaran">
                            @error('registration_url')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary">Perbarui</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
@endpush
