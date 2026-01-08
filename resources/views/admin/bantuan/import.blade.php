@extends('layouts.admin')

@section('title', 'Bantuan')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Bantuan</li>
    <li class="breadcrumb-item active" aria-current="page">Import</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Import Bantuan</div>
            </x-slot>

                <input type="hidden" name="_token" value="{{ csrf_token() }}" id="token">
                <input type="hidden" value="{{$request->jenis}}" name="jenis" id="jenis">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="satker_id" class="form-label">Satuan Kerja <span class="text-muted">(Opsional : boleh dikosongkan)</span></label>
                            {{ Form::select('satker_id', $satker , !empty($data) ? $data->satker_id : null, ['class' => 'form-control select2'.($errors->has('satker_id') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Satuan Kerja']) }}
                            @error('satker_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="jenis" class="form-label">Agama <span class="text-muted">(wajib)</span></label>
                            {{ Form::select('agama_id', $listAgama , !empty($data) ? $data->agama_id : null, ['id'=>'agama_id','class' => 'form-control '.($errors->has('agama_id') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Agama']) }}
                            @error('agama_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        @if($request->jenis=='bantuan')
                        <div class="mb-3">
                            <label for="status_publish" class="form-label">Tipe Bantuan / Beasiswa <span class="text-muted">(wajib)</span></label>
                            {{ Form::select('type', ['keagamaan' => 'Keagamaan', 'pendidikan' => 'Pendidikan'] , !empty($data) ? $data->type : null, ['id'=>'type','class' => 'form-control '.($errors->has('type') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Tipe Bantuan / Beasiswa']) }}
                            @error('type')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        @endif
                        <div class="mb-3 select-pendis" >
                                <label for="pendis" class="form-label">Eselon Pendis</label>
                                <select name="pendis" class="form-control" id="pendis">
                                    <option value="">Pilih Eseleon Pendis</option>
                                    <option value="MADRASAH">MADRASAH</option>
                                    <option value="PD-PONTREN">PD-PONTREN</option>
                                    <option value="PAI">PAI</option>
                                    <option value="PTKI">PTKI</option>
                                </select>
                        </div>
                        <div class="mb-3">
                            <label for="file" class="form-label">File Excel (Max 16MB)</label>
                            {{ Form::file('file', ['id'=>'file','class' => 'form-control '.($errors->has('file') ? 'is-invalid' : '')]) }}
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
                formData.append('jenis',  $('#jenis').val());
                formData.append('agama_id',  $('#agama_id').val());
                formData.append('pendis',  $('#pendis').val());
                formData.append('type',  $('#type').val());
                formData.append('file', $('#file')[0].files[0]);

                if($('#file')[0].files[0]==null){
                    alert("Harap memasukkan file terlebih dahulu!");
                    return;
                }

                if($('#agama_id')==null){
                    alert("Harap memilih agama terlebih dahulu!");
                    return;
                }

                $.ajax({
                    url : '{{ route('admin.bantuan.fileImport') }}',
                    type : 'POST',
                    data : formData,
                    processData: false,  // tell jQuery not to process the data
                    contentType: false,  // tell jQuery not to set contentType
                    success : function(data) {
                        Swal.fire({
                                confirmButtonText: 'Tutup',
                                html: data.message
                        }).then((result) => {
                            if (result['isConfirmed']){
                                window.location.replace('{{ route('admin.bantuan.index') }}?jenis={{$request->jenis}}');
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


              
            @if($request->jenis=="bantuan")
                $('#agama_id').on('change', function() {
                    if($("#agama_id").val()=="1"&&$("#type").val()=="pendidikan"){
                        $(".select-pendis").css("display", "block");
                    }else{
                        $(".select-pendis").css("display", "none");
                    }
                }); 
                @else
                $('#agama_id').on('change', function() {
                    if($("#agama_id").val()=="1"){
                        $(".select-pendis").css("display", "block");
                    }else{
                        $(".select-pendis").css("display", "none");
                    }
                }); 
                @endif
                
                $('#type').on('change', function() {
                    if($("#agama_id").val()=="1"&&$("#type").val()=="pendidikan"){
                        $(".select-pendis").css("display", "block");
                    }else{
                        $(".select-pendis").css("display", "none");
                    }
                }); 

    });

</script>
@endpush