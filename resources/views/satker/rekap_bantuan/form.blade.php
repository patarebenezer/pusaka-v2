@extends('layouts.satker')

@section('title', 'Rekap Bantuan')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Rekap Bantuan</li>
    <li class="breadcrumb-item active" aria-current="page">{{ !empty($data) ? 'Ubah' : 'Tambah' }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Rekap Bantuan</div>
            </x-slot>

            <form action="{{ !empty($data) ? route('satker.rekapBantuan.update', [$data->id]) : route('satker.rekapBantuan.store') }}" method="post" enctype="multipart/form-data">
                @if (!empty($data))
                    @method('PUT')
                @endif
                @csrf
                
                <div class="row">
                    <div class="col-lg-12">
                        <input type="hidden" name="bantuan_id" value="{{$bantuan->id}}">
                        <input type="hidden" name="type" value="{{$bantuan->type}}">
                        <input type="hidden" name="agama_id" value="{{$bantuan->agama_id}}">
                        <input type="hidden" name="pendis" value="{{$bantuan->pendis}}">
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
                            <label for="id_lembaga" class="form-label">Id Lembaga</label>
                            {{ Form::text('id_lembaga', !empty($data) ? $data->id_lembaga : null, ['class' => 'form-control '.($errors->has('id_lembaga') ? 'is-invalid' : ''), 'placeholder' => 'Id Lembaga ']) }}
                            @error('id_lembaga')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nama_lembaga" class="form-label">Nama Lembaga <span class="text-muted">(wajib)</span></label>
                            {{ Form::text('nama_lembaga', !empty($data) ? $data->nama_lembaga : null, ['class' => 'form-control '.($errors->has('nama_lembaga') ? 'is-invalid' : ''), 'placeholder' => 'Nama Lembaga']) }}
                            @error('nama_lembaga')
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
                            <label for="total_bantuan" class="form-label">Total Bantuan<span class="text-muted">(wajib)</span></label>
                            {{ Form::number('total_bantuan', !empty($data) ? $data->total_bantuan : null, ['class' => 'form-control '.($errors->has('total_bantuan') ? 'is-invalid' : ''), 'placeholder' => 'Total Bantuan']) }}
                            @error('total_bantuan')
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
                            <label for="total_bantuan" class="form-label">Email </label>
                            {{ Form::text('email', !empty($data) ? $data->email : null, ['class' => 'form-control '.($errors->has('email') ? 'is-invalid' : ''), 'placeholder' => 'Email']) }}
                            @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="total_bantuan" class="form-label">Telepon Lembaga </label>
                            {{ Form::text('tlp_lembaga', !empty($data) ? $data->tlp_lembaga : null, ['class' => 'form-control '.($errors->has('tlp_lembaga') ? 'is-invalid' : ''), 'placeholder' => 'Telepon Lembaga']) }}
                            @error('tlp_lembaga')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="total_bantuan" class="form-label">Tahun Anggaran<span class="text-muted">(wajib)</span></label>
                            {{ Form::number('tahun_anggaran', !empty($data) ? $data->tahun_anggaran : null, ['class' => 'form-control '.($errors->has('tahun_anggaran') ? 'is-invalid' : ''), 'placeholder' => 'Tahun Anggaran']) }}
                            @error('tahun_anggaran')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <!-- <div class="mb-3">
                            <label for="total_bantuan" class="form-label">Kategori Bantuan </label>
                            {{ Form::text('kategori_bantuan', !empty($data) ? $data->kategori_bantuan : null, ['class' => 'form-control '.($errors->has('kategori_bantuan') ? 'is-invalid' : ''), 'placeholder' => 'Kategori Bantuan']) }}
                        </div> -->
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