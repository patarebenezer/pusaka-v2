@extends('layouts.admin')

@section('title', 'Jenis Tokoh Agama')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Jenis Tokoh Agama</li>
    <li class="breadcrumb-item active" aria-current="page">
        Ubah
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-slot name="header">
                    <div class="card-title">Data Jenis Tokoh Agama</div>
                </x-slot>

                <form action="{{ route('admin.master.jenis_tokoh_agama.update', ['jenis_tokoh_agama' => $data->id]) }}"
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
                                <label for="jenis_tokoh_agama" class="form-label">
                                    Jenis Tokoh Agama <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="jenis_tokoh_agama"
                                    value="{{ old('jenis_tokoh_agama', $data->jenis_tokoh_agama) }}"
                                    placeholder="Nama Jenis Tokoh Agama"
                                    class="form-control @error('jenis_tokoh_agama') is-invalid @enderror">
                                @error('jenis_tokoh_agama')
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
