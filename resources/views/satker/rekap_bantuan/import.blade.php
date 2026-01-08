@extends('layouts.satker')

@section('title', 'Rekap Bantuan')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item"><a href="{{route('satker.bantuan.index')}}?jenis={{$bantuan->jenis}}">Bantuan</a></li>
    <li class="breadcrumb-item"><a href="{{route('satker.rekapBantuan.index',[$bantuan->id])}}">Rekap Bantuan</a></li>
    <li class="breadcrumb-item active" aria-current="page">Import</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Import Rekap Bantuan</div>
            </x-slot>

                
                <div class="row">
                    <div class="col-lg-12">

                        <input type="hidden" name="_token" value="{{ csrf_token() }}" id="token">
                        <input type="hidden" name="bantuan_id" value="{{$bantuan->id}}" id="bantuan_id">
                        <input type="hidden" name="type" value="{{$bantuan->type}}" id="type">
                        <input type="hidden" name="agama_id" value="{{$bantuan->agama_id}}" id="agama_id">
                        <div class="mb-3">
                            <label for="file" class="form-label">File Excel (Max 16MB)</label>
                            {{ Form::file('file', [ 'id' => 'file' ,'class' => 'form-control '.($errors->has('file') ? 'is-invalid' : '')] ) }}
                            @error('file')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary w-md" id="btn-import">Import</button>
                </div>
                <br>
                <!-- <p class="text-red"><b>Catatan : Setelah Import file membutuhkan command php artisan queue:listen --timeout=0 dari server.</b></p> -->
            
        </x-card>
    </div>
</div>
@endsection


@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {

        $('#ditjen').on('change', function() {
                $("#results").html("");
                $("#direktorat").html('');
                $.ajax({
                    url:"{{url('satker/list-direktorat-by-ditjen')}}?ditjen_id=" + this.value,
                    type: "GET",
                    dataType : 'json',
                    success: function(result){
                        $('#direktorat').html('<option value="">Pilih Direktorat Penyelenggara</option>'); 
                        result.map(function(value){
                            $("#direktorat").append('<option value="'+value.id+'" @if(!empty($data)&&$data->direktorat_id=='+value.id+') selected @endif >'+value.nama_direktorat+'</option>');
                        });
                    }
                });
            });  


            $( "#btn-import" ).click(function() {
                var formData = new FormData();
                formData.append('_token',  $('#token').val());
                formData.append('bantuan_id',  $('#bantuan_id').val());
                formData.append('type',  $('#type').val());
                formData.append('agama_id',  $('#agama_id').val());
                formData.append('file', $('#file')[0].files[0]);

                if($('#file')[0].files[0]==null){
                    alert("Harap memasukkan file terlebih dahulu!");
                    return;
                }

                $.ajax({
                    url : '{{ route('satker.rekapBantuan.fileImport') }}',
                    type : 'POST',
                    data : formData,
                    processData: false,  // tell jQuery not to process the data
                    contentType: false,  // tell jQuery not to set contentType
                    success : function(data) {
                        Swal.fire({
                                confirmButtonColor: "#42CAB4",
                                confirmButtonText: 'Tutup',
                                html: data.message
                        }).then((result) => {
                            if (result['isConfirmed']){
                                window.location.replace('{{ route('satker.rekapBantuan.index',[$bantuan->id]) }}');
                            }
                        })
                    },
                    error: function (request, status, error) {
                        jsonValue = jQuery.parseJSON( request.responseText );
                        var string = "Ada kesalahan pada pengisian data ke-"+(jsonValue.message.row-1)+"\n"+"Pesan : \n"+jsonValue.message.errors;
                        alert(string);
                    }
                });
                
            });

    });

</script>
@endpush