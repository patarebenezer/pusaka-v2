@extends('layouts.admin')

@section('title', 'Tempat Ibadah')
@section('expand_keagamaan', 'is-expanded')
@section('open_keagamaan', 'open')
@section('expand_agama', 'is-expanded')
@section('open_agama', 'open')
@section('expand_informasi', 'is-expanded')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Tempat Ibadah</li>
    <li class="breadcrumb-item active" aria-current="page">{{ !empty($data) ? 'Ubah' : 'Tambah' }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Tempat Ibadah</div>
            </x-slot>

            <form action="{{ !empty($data) ? route('admin.tempat_ibadah.update', [$data->id]) : route('admin.tempat_ibadah.store') }}" method="post">
                @if (!empty($data))
                    @method('PUT')
                @endif
                @csrf
                
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="jenis_tempat_ibadah_id" class="form-label">Jenis Tempat Ibadah</label>
                            {{ Form::select('jenis_tempat_ibadah_id', $listJenisTempatIbadah ,  !empty($data) ? $data->jenis_tempat_ibadah_id : null , ['class' => 'form-control '.($errors->has('jenis_tempat_ibadah_id') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Jenis Tempat Ibadah']) }}
                            @error('jenis_tempat_ibadah_id')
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
                            <label for="nama_tempat_ibadah" class="form-label">Nama</label>
                            {{ Form::text('nama_tempat_ibadah', !empty($data) ? $data->nama_tempat_ibadah : null, ['class' => 'form-control '.($errors->has('nama_tempat_ibadah') ? 'is-invalid' : ''), 'placeholder' => 'Nama Tempat Ibadah']) }}
                            @error('nama_tempat_ibadah')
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
                            <label for="nama_lembaga" class="form-label">Kode Pos</label>
                            {{ Form::text('kode_pos', !empty($data) ? $data->kode_pos : null, ['class' => 'form-control '.($errors->has('kode_pos') ? 'is-invalid' : ''), 'placeholder' => 'Kode Pos']) }}
                            @error('kode_pos')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nama_lembaga" class="form-label">Telepon</label>
                            {{ Form::text('telepon', !empty($data) ? $data->telepon : null, ['class' => 'form-control '.($errors->has('telepon') ? 'is-invalid' : ''), 'placeholder' => 'Telepon']) }}
                            @error('telepon')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nama_lembaga" class="form-label">Fax</label>
                            {{ Form::text('fax', !empty($data) ? $data->fax : null, ['class' => 'form-control '.($errors->has('fax') ? 'is-invalid' : ''), 'placeholder' => 'Fax']) }}
                            @error('fax')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nama_lembaga" class="form-label">Email</label>
                            {{ Form::text('email', !empty($data) ? $data->email : null, ['class' => 'form-control '.($errors->has('email') ? 'is-invalid' : ''), 'placeholder' => 'Email']) }}
                            @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nama_lembaga" class="form-label">Latitude</label>
                            {{ Form::text('latitude', !empty($data) ? $data->latitude : null, ['class' => 'form-control '.($errors->has('latitude') ? 'is-invalid' : ''), 'placeholder' => 'Latitude']) }}
                            @error('latitude')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nama_lembaga" class="form-label">Longitude</label>
                            {{ Form::text('longitude', !empty($data) ? $data->longitude : null, ['class' => 'form-control '.($errors->has('longitude') ? 'is-invalid' : ''), 'placeholder' => 'Longitude']) }}
                            @error('longitude')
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