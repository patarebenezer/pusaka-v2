@extends('layouts.admin')

@section('title', 'Jenis Tempat Ibadah')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Jenis Tempat Ibadah</li>
    <li class="breadcrumb-item active" aria-current="page">
        Ubah
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-slot name="header">
                    <div class="card-title">Data Jenis Tempat Ibadah</div>
                </x-slot>

                <form action="{{ route('admin.master.jenis_tempat_ibadah.update', ['jenis_tempat_ibadah' => $data]) }}"
                    method="post">
                    @method('PUT')
                    @csrf
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label for="agama_id" class="form-label">
                                    Agama <span class="text-danger">*</span>
                                </label>
                                <select name="agama_id" id="agama_id" style="width: 100%" data-placeholder="Pilih Agama"
                                    class="form-control @error('agama_id') is-invalid @enderror">
                                    <option></option>
                                    <option value="{{ $data->agama_id }}" selected>
                                        {{ $data->agama->nama_agama }}
                                    </option>
                                </select>
                                @error('agama_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="jenis_tempat_ibadah" class="form-label">
                                    Jenis Tempat Ibadah <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="jenis_tempat_ibadah"
                                    value="{{ old('jenis_tempat_ibadah', $data->jenis_tempat_ibadah) }}"
                                    placeholder="Nama Jenis Tempat Ibadah"
                                    class="form-control @error('jenis_tempat_ibadah') is-invalid @enderror">
                                @error('jenis_tempat_ibadah')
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

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/i18n/id.js"></script>
    <script>
        $(document).ready(function() {
            $('#agama_id').select2({
                language: 'id',
                ajax: {
                    url: "{{ route('select2.religion') }}",
                    type: 'GET',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            search: params.term, // search term
                            page: params.page || 1
                        };
                    },
                    processResults: function(response) {
                        return response;
                    },
                    cache: true
                }
            });

            var selected = $('#agama_id');

            $.ajax({
                type: 'GET',
                url: "{{ route('select2.religion.selected', '') }}/{{ old('agama_id') ?? 0 }}"
            }).then(function(response) {
                // create the option and append to Select2
                var option = new Option(response.data.text, response.data.id, true, true);
                selected.append(option).trigger('change');

                // manually trigger the `select2:select` event
                selected.trigger({
                    type: 'select2:select',
                    params: {
                        data: data
                    }
                });
            });
        });
    </script>
@endpush
