@extends('layouts.satker')

@section('title', 'Beasiswa')
@section('menu_beasiswa', 'active')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Beasiswa</li>
    <li class="breadcrumb-item active" aria-current="page">Buat baru</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-slot name="header">
                    <div class="card-title">Import Data Beasiswa</div>
                </x-slot>
                <input type="hidden" name="_token" value="{{ csrf_token() }}" id="token">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="agama_id" class="form-label">Agama
                                <span class="text-danger">*</span>
                            </label>
                            <select name="agama_id" id="agama_id"
                                class="form-control @error('agama_id') is-invalid @enderror">
                                <option disabled hidden selected>Pilih Agama</option>
                                @foreach ($agama as $item)
                                    <option value="{{ $item->id }}" @selected(old('agama_id') == $item->id)>
                                        {{ $item->nama_agama }}
                                    </option>
                                @endforeach
                            </select>
                            @error('agama_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="file" class="form-label">File Excel</label>
                            <input type="file" name="file" id="file"
                                class="form-control @error('file') is-invalid @enderror" placeholder="File Excel">
                            <span class="form-text text-muted">
                                Maksimum 16MB
                            </span>
                            @error('file')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary w-md" id="btn-import">Proses</button>
                </div>
            </x-card>
        </div>
    </div>
@endsection


@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {

            $("#btn-import").click(function() {
                var formData = new FormData();
                formData.append('_token', $('#token').val());
                formData.append('agama_id', $('#agama_id').val());
                formData.append('file', $('#file')[0].files[0]);

                $.ajax({
                    url: "{{ route('beasiswa.process') }}",
                    type: 'POST',
                    data: formData,
                    processData: false, // tell jQuery not to process the data
                    contentType: false, // tell jQuery not to set contentType
                    success: function(data) {
                        Swal.fire({
                            confirmButtonText: 'Tutup',
                            title: 'Berhasil',
                            text: 'Import data sukses'
                        }).then((result) => {
                            if (result['isConfirmed']) {
                                window.location.replace("{{ route('beasiswa.index') }}");
                            }
                        })
                    },
                    error: function(response, status, message) {
                        Swal.fire({
                            confirmButtonText: 'Tutup',
                            title: 'Kesalahan',
                            text: 'Terdapat kesalahan pada data file excel'
                        });
                        window.location.reload();
                    }
                });
            });

            $('#agama_id').on('change', function() {
                if (this.value == 1 && $('#type').val() == 'pendidikan') {
                    $(".select-pendis").css("display", "block");
                } else {
                    $(".select-pendis").css("display", "none");
                    $("#pendis").val('');
                }
            });

            $('#type').on('change', function() {
                if ($("#agama_id").val() == "1" && this.value == "pendidikan") {
                    $(".select-pendis").css("display", "block");
                } else {
                    $(".select-pendis").css("display", "none");
                    $("#pendis").val('');
                }
            });
        });
    </script>
@endpush
