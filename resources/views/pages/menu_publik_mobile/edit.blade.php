@extends('layouts.admin')

@section('title', 'Menu Publik Mobile')

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item"><a href="{{ route('admin.kategori-layanan.index') }}">Kategori Layanan</a></li>
    <li class="breadcrumb-item">
        <a href="{{ route('admin.kategori-layanan.show', ['kategori_layanan' => $data->kategori_layanan_id]) }}">
            Detail "{{ $data->kategoriLayanan->name }}"
        </a>
    </li>
    <li class="breadcrumb-item active" aria-current="page">Edit Menu</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <div class="card">
                <form action="{{ route('admin.menu-publik.update', ['id' => $data->id]) }}" method="post" enctype="multipart/form-data">
                    @method('PUT')
                    @csrf
                    <div class="card-body">
                        <div class="row mb-3 align-items-center">
                            <label for="parent_id" class="col-lg-2 col-form-label">
                                Menu Induk
                            </label>
                            <div class="col-lg-10">
                                <select name="parent_id" id="parent_id" class="form-control">
                                    <option></option>
                                    @isset($data->parent_id)
                                        <option value="{{ $data->parent_id }}">{{ $data->parent->title }}</option>
                                    @endisset
                                </select>
                                @error('parent_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label for="icon" class="col-lg-2 col-form-label">
                                Ikon
                            </label>
                            <div class="col-lg-10">
                                <div class="media media-lg mt-0">
                                    <img class="mr-3" src="https://placehold.co/50x50" width="50" height="50"
                                        alt="Preview Icon" class="rounded" id="previewIcon">
                                    <div class="media-body">
                                        <input type="file" name="icon" id="icon" class="form-control">
                                        <small class="mt-0 form-text">
                                            Format yang didukung: jpg, jpeg, png, webp. Maksimum 2MB
                                        </small>
                                        @error('icon')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label for="title" class="col-lg-2 col-form-label">
                                Judul <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-10">
                                <input type="text" name="title" id="title"
                                    class="form-control @error('title') is-invalid @enderror" placeholder="Masukkan Judul"
                                    value="{{ old('title', $data->title) }}">
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label for="link" class="col-lg-2 col-form-label">
                                Link
                            </label>
                            <div class="col-lg-10">
                                <input type="url" name="link" id="link"
                                    class="form-control @error('link') is-invalid @enderror" placeholder="Masukkan Link"
                                    value="{{ old('link', $data->link) }}">
                                @error('link')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="row mb-3 align-items-center">
                            <label for="status_publish" class="col-lg-2 col-form-label">
                                Status Publikasi <span class="text-danger">*</span>
                            </label>
                            <div class="col-lg-10">
                                <div
                                    class="custom-control custom-radio custom-control-inline @error('status_publish') is-invalid @enderror">
                                    <input type="radio" id="true" name="status_publish" class="custom-control-input"
                                        value="1" @checked(old('status_publish', $data->status_publish) == 1)>
                                    <label class="custom-control-label" for="true">Ya</label>
                                </div>
                                <div
                                    class="custom-control custom-radio custom-control-inline @error('status_publish') is-invalid @enderror">
                                    <input type="radio" id="false" name="status_publish" class="custom-control-input"
                                        value="0" @checked(old('status_publish', $data->status_publish) == 0)>
                                    <label class="custom-control-label" for="false">Tidak</label>
                                </div>
                                @error('status_publish')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="card-footer text-right">
                        <button type="submit" class="btn btn-primary">
                            Perbarui
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/i18n/id.js"></script>
    <script>
        $(document).ready(function() {

            //preview avatar
            function readURL(input) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $('#previewIcon').attr('src', e.target.result);
                    }
                    reader.readAsDataURL(input.files[0]);
                }
            }

            $("#icon").change(function() {
                readURL(this);
            });

            $('#parent_id').select2({
                language: 'id',
                placeholder: 'Pilih Menu Induk',
                allowClear: true,
                ajax: {
                    url: "{{ route('select2.menu-publik') }}",
                    type: 'GET',
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            id: "{{ $data->id }}",
                            kategori_layanan_id: "{{ $data->kategori_layanan_id }}",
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

            var parentSelected = $('#parent_id');

            $.ajax({
                type: 'GET',
                url: "{{ route('select2.menu-publik.selected', '') }}/{{ old('parent_id', $data->parent_id) }}"
            }).then(function(response) {
                // create the option and append to Select2
                var option = new Option(response.data.text, response.data.id, true, true);
                parentSelected.append(option).trigger('change');

                // manually trigger the `select2:select` event
                parentSelected.trigger({
                    type: 'select2:select',
                    params: {
                        data: data
                    }
                });
            });

        });
    </script>
@endpush
