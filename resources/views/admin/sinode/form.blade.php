@extends('layouts.admin')

@section('title', 'Sinode')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Sinode</li>
    <li class="breadcrumb-item active" aria-current="page">{{ !empty($data) ? 'Ubah' : 'Tambah' }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Sinode</div>
            </x-slot>

            <form action="{{ !empty($data) ? route('admin.sinode.update', $data->id) : route('admin.sinode.store') }}" method="post">
                @if (!empty($data))
                    @method('PUT')
                @endif
                @csrf
                
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="nama_sinode" class="form-label">Nama Sinode</label>
                            {{ Form::text('nama_sinode', !empty($data) ? $data->nama_sinode : null, ['class' => 'form-control '.($errors->has('nama_sinode') ? 'is-invalid' : ''), 'placeholder' => 'Nama Sinode']) }}
                            @error('nama_sinode')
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
                            <label for="alamat" class="form-label">Alamat Sinode</label>
                            {{ Form::text('alamat', !empty($data) ? $data->alamat : null, ['class' => 'form-control '.($errors->has('alamat') ? 'is-invalid' : ''), 'placeholder' => 'Alamat Sinode']) }}
                            @error('alamat')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="masa_berlaku" class="form-label">Masa Berlaku</label>
                            {{ Form::date('masa_berlaku', !empty($data) ? $data->masa_berlaku : null, ['class' => 'form-control '.($errors->has('masa_berlaku') ? 'is-invalid' : '')]) }}
                            @error('masa_berlaku')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="akta_notaris" class="form-label">Akta Notaris</label>
                            {{ Form::text('akta_notaris', !empty($data) ? $data->akta_notaris : null, ['class' => 'form-control '.($errors->has('akta_notaris') ? 'is-invalid' : ''), 'placeholder' => 'Akta Notaris']) }}
                            @error('akta_notaris')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="ketua" class="form-label">Ketua Sinode</label>
                            {{ Form::text('ketua', !empty($data) ? $data->ketua : null, ['class' => 'form-control '.($errors->has('ketua') ? 'is-invalid' : ''), 'placeholder' => 'Ketua Sinode']) }}
                            @error('ketua')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="sekretaris" class="form-label">Sekretaris Sinode</label>
                            {{ Form::text('sekretaris', !empty($data) ? $data->sekretaris : null, ['class' => 'form-control '.($errors->has('sekretaris') ? 'is-invalid' : ''), 'placeholder' => 'Sekretaris Sinode']) }}
                            @error('sekretaris')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="bendahara" class="form-label">Bendahara Sinode</label>
                            {{ Form::text('bendahara', !empty($data) ? $data->bendahara : null, ['class' => 'form-control '.($errors->has('bendahara') ? 'is-invalid' : ''), 'placeholder' => 'Bendahara Sinode']) }}
                            @error('bendahara')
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