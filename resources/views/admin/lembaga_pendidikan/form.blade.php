@extends('layouts.admin')

@section('title', 'Lembaga Pendidikan')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Lembaga Pendidikan</li>
    <li class="breadcrumb-item active" aria-current="page">{{ !empty($data) ? 'Ubah' : 'Tambah' }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Lembaga Pendidikan</div>
            </x-slot>

            <form action="{{ !empty($data) ? route('admin.lembaga_pendidikan.update', $data->id) : route('admin.lembaga_pendidikan.store') }}" method="post" enctype="multipart/form-data">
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
                            <label for="provinsi_id" class="form-label">Provinsi</label>
                            {{ Form::select('provinsi_id', $listProvinsi , !empty($data) ? $data->provinsi_id : null, ['class' => 'form-control select2 '.($errors->has('provinsi_id') ? 'is-invalid' : ''), 'id' => 'provinsi_id', 'placeholder' => 'Pilih Provinsi']) }}
                            @error('provinsi_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="kabupaten_id" class="form-label">Kabupaten</label>
                            {{ Form::select('kabupaten_id', [], null, ['class' => 'form-control select2 '.($errors->has('kabupaten_id') ? 'is-invalid' : ''), 'id' => 'kabupaten_id', 'placeholder' => 'Pilih Provinsi terlebih dahulu']) }}
                            @error('kabupaten_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nama_lembaga" class="form-label">Nama Lembaga</label>
                            {{ Form::text('nama_lembaga', !empty($data) ? $data->nama_lembaga : null, ['class' => 'form-control '.($errors->has('nama_lembaga') ? 'is-invalid' : ''), 'placeholder' => 'Nama Lembaga']) }}
                            @error('nama_lembaga')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="jenjang_pendidikan" class="form-label">Jenjang Pendidikan</label>
                            {{ Form::text('jenjang_pendidikan', !empty($data) ? $data->jenjang_pendidikan : null, ['class' => 'form-control '.($errors->has('jenjang_pendidikan') ? 'is-invalid' : ''), 'placeholder' => 'Jenjang Pendidikan']) }}
                            @error('jenjang_pendidikan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="npsn" class="form-label">NPSN Lembaga</label>
                            {{ Form::text('npsn', !empty($data) ? $data->npsn : null, ['class' => 'form-control '.($errors->has('npsn') ? 'is-invalid' : ''), 'placeholder' => 'NPSN Lembaga']) }}
                            @error('npsn')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat</label>
                            {{ Form::text('alamat', !empty($data) ? $data->alamat : null, ['class' => 'form-control '.($errors->has('alamat') ? 'is-invalid' : ''), 'placeholder' => 'Alamat']) }}
                            @error('alamat')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="latitude" class="form-label">Latitude</label>
                            {{ Form::text('latitude', !empty($data) ? $data->latitude : null, ['class' => 'form-control '.($errors->has('latitude') ? 'is-invalid' : ''), 'placeholder' => 'Latitude']) }}
                            @error('latitude')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="longitude" class="form-label">Longitude</label>
                            {{ Form::text('longitude', !empty($data) ? $data->longitude : null, ['class' => 'form-control '.($errors->has('longitude') ? 'is-invalid' : ''), 'placeholder' => 'Longitude']) }}
                            @error('latitude')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="telpon" class="form-label">Telepon</label>
                            {{ Form::text('telpon', !empty($data) ? $data->telpon : null, ['class' => 'form-control '.($errors->has('telpon') ? 'is-invalid' : ''), 'placeholder' => 'Telelpon']) }}
                            @error('telpon')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="pimpinan" class="form-label">Pimpinan</label>
                            {{ Form::text('pimpinan', !empty($data) ? $data->pimpinan : null, ['class' => 'form-control '.($errors->has('pimpinan') ? 'is-invalid' : ''), 'placeholder' => 'Pimpinan']) }}
                            @error('pimpinan')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            {{ Form::text('email', !empty($data) ? $data->email : null, ['class' => 'form-control '.($errors->has('email') ? 'is-invalid' : ''), 'placeholder' => 'Email']) }}
                            @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_sk" class="form-label">Tanggal SK</label>
                            {{ Form::text('tanggal_sk', !empty($data) ? $data->tanggal_sk : null, ['class' => 'form-control '.($errors->has('tanggal_sk') ? 'is-invalid' : ''), 'placeholder' => 'Tanggal SK']) }}
                            @error('tanggal_sk')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="path_thumbnail" class="form-label">Thumbnail (File JPG, JPEG, PNG Maksimal 2MB) </label>
                            @if (!empty($data) && $data->path_thumbnail)
                                <a class="badge badge-success mr-1 mb-2 mt-1" href="{{ Storage::disk('public')->url($data->path_thumbnail) }}"><i class="fa fa-fw fa-eye mr-2"></i>Lihat</a></a>
                            @endif   
                            {{ Form::file('path_thumbnail', ['class' => 'form-control '.($errors->has('path_thumbnail') ? 'is-invalid' : ''), 'placeholder' => 'Thumbnail']) }}
                            @error('path_thumbnail')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="status_publish" class="form-label">Status</label>
                            {{ Form::select('status_publish', [1 => 'Publish', 0 => 'Unpublish'] , !empty($data) ? $data->status_publish : null, ['class' => 'form-control '.($errors->has('status_publish') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Status']) }}
                            @error('status_publish')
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
function kabupaten(trigger, value = null, disabled = false){
    $("#kabupaten_id").prop('disabled',true);
    $('#kabupaten_id').empty();
    var provinsi_id = $("#provinsi_id").val();
    $("#provinsi_id").prop('disabled',true);
    $.ajax({
        type: "POST",
        url: "{{route('list_kabupaten')}}",
        data: {provinsi_id : provinsi_id},
        dataType: "json",
        beforeSend: function(e) {
            if(e && e.overrideMimeType) {
                e.overrideMimeType("application/json;charset=UTF-8");
            }
        },
        success: function(response){
            $('#submit-btn').removeAttr('disabled');
            $("#provinsi_id").removeAttr('disabled');
            $("#kabupaten_id").removeAttr('disabled');
            $.each(response,function(index,row){
                $('#kabupaten_id').append($('<option>', {
                    value: row.id ,
                    text:  row.nama_kabupaten
                }));
            });
            if(trigger){
                $('#kabupaten_id').val(value);

            }
            $('.select2').select2();
        },
        error: function (response) {
            $("#provinsi_id").removeAttr('disabled');
            $('#kabupaten_id').append('<option disabled selected>Pilih Provinsi Dahulu</option>');
            $("#kabupaten_id").prop('disabled',true);
            $('.select2').select2();
            if(response.status === 400 || response.status === 404) {
                alert(response.responseJSON.error);
            }
        }
    });
} 

$(document).ready(function(){

    $(document).on('change','#provinsi_id',function(){
        kabupaten(false, null);
    });

    @if($errors->any() || Session::has('error_msg'))
        kabupaten(true, "{{old('kabupaten_id')}}");
    @endif

    @if(isset($data))
        kabupaten(true, "{{ $data->kabupaten_id }}");
    @endif

});
</script>
@endpush