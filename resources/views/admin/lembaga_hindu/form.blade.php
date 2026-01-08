@extends('layouts.admin')

@section('title', $jenisLembaga)
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Lembaga Hindu</li>
    <li class="breadcrumb-item">{{ $jenisLembaga }}</li>
    <li class="breadcrumb-item active" aria-current="page">{{ !empty($data) ? 'Ubah' : 'Tambah' }}</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-slot name="header">
                    <div class="card-title">Data {{ $jenisLembaga }}</div>
                </x-slot>

                <form
                    action="{{ !empty($data) ? route('admin.lembaga_hindu.update', [$jenisLembaga, $data->id]) : route('admin.lembaga_hindu.store', $jenisLembaga) }}"
                    method="post">
                    @if (!empty($data))
                        @method('PUT')
                    @endif
                    @csrf

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label for="provinsi_id" class="form-label">Provinsi</label>
                                {{ Form::select('provinsi_id', $listProvinsi, !empty($data) ? $data->provinsi_id : null, ['class' => 'form-control select2 ' . ($errors->has('provinsi_id') ? 'is-invalid' : ''), 'id' => 'provinsi_id', 'placeholder' => 'Pilih Provinsi']) }}
                                @error('provinsi_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="kabupaten_id" class="form-label">Kabupaten</label>
                                {{ Form::select('kabupaten_id', [], null, ['class' => 'form-control select2 ' . ($errors->has('kabupaten_id') ? 'is-invalid' : ''), 'id' => 'kabupaten_id', 'placeholder' => 'Pilih Provinsi terlebih dahulu']) }}
                                @error('kabupaten_id')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="nama_lembaga" class="form-label">Nama</label>
                                {{ Form::text('nama_lembaga', !empty($data) ? $data->nama_lembaga : null, ['class' => 'form-control ' . ($errors->has('nama_lembaga') ? 'is-invalid' : ''), 'placeholder' => 'Nama Lembaga']) }}
                                @error('nama_lembaga')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="alamat" class="form-label">Alamat</label>
                                {{ Form::text('alamat', !empty($data) ? $data->alamat : null, ['class' => 'form-control ' . ($errors->has('alamat') ? 'is-invalid' : ''), 'placeholder' => 'Alamat']) }}
                                @error('alamat')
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
    <script>
        function kabupaten(trigger, value = null, disabled = false) {
            $("#kabupaten_id").prop('disabled', true);
            $('#kabupaten_id').empty();
            var provinsi_id = $("#provinsi_id").val();
            $("#provinsi_id").prop('disabled', true);
            $.ajax({
                type: "POST",
                url: "{{ route('list_kabupaten') }}",
                data: {
                    provinsi_id: provinsi_id
                },
                dataType: "json",
                beforeSend: function(e) {
                    if (e && e.overrideMimeType) {
                        e.overrideMimeType("application/json;charset=UTF-8");
                    }
                },
                success: function(response) {
                    $('#submit-btn').removeAttr('disabled');
                    $("#provinsi_id").removeAttr('disabled');
                    $("#kabupaten_id").removeAttr('disabled');
                    $.each(response, function(index, row) {
                        $('#kabupaten_id').append($('<option>', {
                            value: row.id,
                            text: row.nama_kabupaten
                        }));
                    });
                    if (trigger) {
                        $('#kabupaten_id').val(value);

                    }
                    $('.select2').select2();
                },
                error: function(response) {
                    $("#provinsi_id").removeAttr('disabled');
                    $('#kabupaten_id').append('<option disabled selected>Pilih Provinsi Dahulu</option>');
                    $("#kabupaten_id").prop('disabled', true);
                    $('.select2').select2();
                    if (response.status === 400 || response.status === 404) {
                        alert(response.responseJSON.error);
                    }
                }
            });
        }

        $(document).ready(function() {

            $(document).on('change', '#provinsi_id', function() {
                kabupaten(false, null);
            });

            @if ($errors->any() || Session::has('error_msg'))
                kabupaten(true, "{{ old('kabupaten_id') }}");
            @endif

            @if (isset($data))
                kabupaten(true, "{{ $data->kabupaten_id }}");
            @endif

        });
    </script>
@endpush
