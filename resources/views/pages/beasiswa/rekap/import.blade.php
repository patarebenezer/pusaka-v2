@extends('layouts.satker')

@section('title', 'Rekap Beasiswa')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Rekap Beasiswa</li>
    <li class="breadcrumb-item active" aria-current="page">Import</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Import Rekap Beasiswa</div>
            </x-slot>

            <div class="row">
                <div class="col-sm-2">
                    <label for="file" class="form-label col-form-label">File Excel</label>
                </div>
                <div class="col-sm-8">
                    <input type="hidden" name="_token" value="{{ csrf_token() }}" id="token">
                    <input type="hidden" name="beasiswa_id" value="{{ $data->id }}" id="beasiswa_id">
                    <input type="hidden" name="agama_id" value="{{ $data->agama_id }}" id="agama_id">
                    <input type="file" name="file" id="file" class="form-control @error('file') is-invalid @enderror" required>
                    <span class="form-text text-muted">
                        Format yang didukung: .xlsx, Maksimum 16MB
                    </span>
                </div>
                <div class="col-sm-2">
                    <button type="submit" class="btn btn-primary btn-block" id="btn-import">Proses</button>
                </div>
            </div>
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
                formData.append('beasiswa_id',  $('#beasiswa_id').val());
                formData.append('agama_id',  $('#agama_id').val());
                formData.append('file', $('#file')[0].files[0]);

                if($('#file')[0].files[0]==null){
                    alert("Harap memasukkan file terlebih dahulu!");
                    return;
                }

                $.ajax({
                    url : "{{ route('beasiswa.rekap.process') }}",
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
                                window.location.replace("{{ route('beasiswa.show',['id' => $data->id]) }}");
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