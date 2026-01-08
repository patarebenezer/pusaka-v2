@extends('layouts.satker')

@section('title', 'Rekap Beasiswa')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Rekap Beasiswa</li>
    <li class="breadcrumb-item active" aria-current="page">{{ !empty($data) ? 'Ubah' : 'Tambah' }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Rekap Beasiswa</div>
            </x-slot>

            <form action="{{ !empty($data) ? route('satker.rekapBeasiswa.update', [$data->id]) : route('satker.rekapBeasiswa.store') }}" method="post" enctype="multipart/form-data">
                @if (!empty($data))
                    @method('PUT')
                @endif
                @csrf
                
                <input type="hidden" name="bantuan_id" value="{{$bantuan->id}}">
                <input type="hidden" name="type" value="{{$bantuan->type}}">
                <input type="hidden" name="agama_id" value="{{$bantuan->agama_id}}">

                <div class="row">
                    <div class="col-lg-12">
                        @if($errors->any())
                            <div class="alert alert-danger">
                                <p>Ada kesalahan dalam pengisian data : </p>
                                <ul style="list-style-type: square;margin-left:20px;"> 
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <div class="mb-3">
                            <label for="nama" class="form-label">Nama Penerima Beasiswa <span class="text-muted">(wajib)</span></label>
                            {{ Form::text('nama', !empty($data) ? $data->nama : null, ['class' => 'form-control '.($errors->has('nama') ? 'is-invalid' : ''), 'placeholder' => 'Nama Penerima Beasiswa']) }}
                            @error('nama')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="asal_sekolah" class="form-label">Asal Sekolah<span class="text-muted">(wajib)</span></label>
                            {{ Form::text('asal_sekolah', !empty($data) ? $data->asal_sekolah : null, ['class' => 'form-control '.($errors->has('asal_sekolah') ? 'is-invalid' : ''), 'placeholder' => 'Asal Sekolah']) }}
                            @error('asal_sekolah')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat<span class="text-muted">(wajib)</span></label>
                            {{ Form::text('alamat', !empty($data) ? $data->alamat : null, ['class' => 'form-control '.($errors->has('alamat') ? 'is-invalid' : ''), 'placeholder' => 'Alamat']) }}
                            @error('alamat')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="provinsi_id" class="form-label">Provinsi <span class="text-muted">(wajib)</span></label>
                            {{ Form::select('provinsi_id', $listProvinsi , !empty($data) ? $data->provinsi_id : null, ['class' => 'form-control select2 '.($errors->has('provinsi_id') ? 'is-invalid' : ''), 'id' => 'provinsi_id', 'placeholder' => 'Pilih Provinsi']) }}
                            @error('provinsi_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="kabupaten_id" class="form-label">Kabupaten <span class="text-muted">(wajib)</span></label>
                            {{ Form::select('kabupaten_id', [], null, ['class' => 'form-control select2 '.($errors->has('kabupaten_id') ? 'is-invalid' : ''), 'id' => 'kabupaten_id', 'placeholder' => 'Pilih Provinsi terlebih dahulu']) }}
                            @error('kabupaten_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="total_bantuan" class="form-label">Total Bantuan<span class="text-muted">(wajib)</span></label>
                            {{ Form::number('total', !empty($data) ? $data->total : null, ['class' => 'form-control '.($errors->has('total') ? 'is-invalid' : ''), 'placeholder' => 'Total Bantuan']) }}
                            @error('total')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="total_bantuan" class="form-label">Tahun Bantuan<span class="text-muted">(wajib)</span></label>
                            {{ Form::number('tahun', !empty($data) ? $data->tahun : null, ['class' => 'form-control '.($errors->has('tahun') ? 'is-invalid' : ''), 'placeholder' => 'Tahun Bantuan']) }}
                            @error('tahun')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="total_bantuan" class="form-label">Nomor Telepon Penerima Beasiswa</label>
                            {{ Form::text('no_telp', !empty($data) ? $data->no_telp : null, ['class' => 'form-control '.($errors->has('no_telp') ? 'is-invalid' : ''), 'placeholder' => 'Telepon Penerima Beasiswa']) }}
                            @error('no_telp')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="total_bantuan" class="form-label">NIK </label>
                            {{ Form::text('nik', !empty($data) ? $data->nik : null, ['class' => 'form-control '.($errors->has('nik') ? 'is-invalid' : ''), 'placeholder' => 'NIK']) }}
                            @error('nik')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="jenis_kelamin" class="form-label">Jenis Kelamin <span class="text-muted">(wajib)</span></label>
                            {{ Form::select('jenis_kelamin', [ 'Laki-laki' => 'Laki-laki', 'Perempuan' => 'Perempuan'], !empty($data) ? $data->jenis_kelamin : null, ['class' => 'form-control '.($errors->has('jenis_kelamin') ? 'is-invalid' : ''), 'id' => 'jenis_kelamin', 'placeholder' => 'Pilih Jenis Kelamin']) }}
                            @error('jenis_kelamin')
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
                            <label for="status_publish" class="form-label">Status <span class="text-muted">(wajib)</span></label>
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