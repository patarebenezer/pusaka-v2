@extends('layouts.direktoratv2')

@push('css')
<link rel="stylesheet" href="{{ asset('asset_direktorat/css/kelembagaan.css') }}">
@endpush
@section('content')
    <div class="mx-5 p-5  ">
        <div class="card p-5 ">
            {{-- {{dd($data)}} --}}
            <div class="row    my-4  ">
                <div class="overflow-auto  mt-1" style="width: 1700px; ">
                    <div class="col-12 ">
                        <span><h2 class="text-dark font-weight800">Daftar Lembaga {{$data['lembaga']}}</h3></span>
                        <table class="table table-borderless table-striped" style="width: 1700px; border: 0;" id="daftar_lembaga">
                            <thead class=" text-light fw-light text-center" style="background-color: #168A46;">
                                <tr>
                                    {{-- <th colspan="2">NO</th> --}}
                                    <th >No.</th>
                                    <th >Lembaga</th>
                                    <th >Telepon</th>
                                    <th >Alamat</th>
                                    <th >Tahun Berdiri</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')
<script>


var table  = $('#daftar_lembaga').DataTable({
                    processing: true,
                    autoWidth: true,
                    serverside: true,
                    searching: true,
                    paging: true,
                    info: false,
                    ajax: {
                        url: "{{ route('direktorat.daftar_lembaga.data_index', '') }}" + "/" + {!! json_encode($data_params) !!} ,
                  },
                    columns: [
                        {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                        {data: 'nama_lembaga', name: 'nama_lembaga'},
                        {data: 'telepon', name: 'telepon'},
                        {data: 'alamat', name: 'alamat'},
                        {data: 'tahun_berdiri', name: 'tahun_berdiri'},
                    ],
                    pagingType:'simple_numbers',
                        dom: '<"lembaga">Bfrtip',
                    //  dom: 'frtip',
                    language: {
                        search: "_INPUT_",
                        searchPlaceholder: "Cari disini..",
                        oPaginate: {
                            sNext: '<span class="pagination-default"></span><span class="pagination-fa"><i class="fa fa-chevron-right" ></i></span>',
                            sPrevious: '<span class="pagination-default"></span><span class="pagination-fa"><i class="fa fa-chevron-left" ></i></span>'
                        },
                    },
                    buttons: [{
                        extend: 'excel',
                        className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file mx-5',
                        text: 'Download',
                        title: 'Lembaga '+{!! json_encode($data['lembaga'])!!}+''
                    },]    
                });
                $('div.lembaga').html('<h6 class="text-dark  font-weight800" style="margin-bottom: -20px;">Lembaga '+{!! json_encode($data['lembaga'])!!}+' kab.'+{!! json_encode($data['kabupaten'])!!}+', '+{!! json_encode($data['provinsi'])!!}+'</h6>');


</script>
@endpush
