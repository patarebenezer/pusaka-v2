@extends('layouts.direktoratv2')

@push('css')
<link rel="stylesheet" href="{{ asset('asset_direktorat/css/kelembagaan.css') }}">
@endpush
@section('content')
    <div class="mx-5 p-5  ">
        <div class="card p-5 ">
            
            <table id="daftar_sebaran" class="table ">
                <thead class=" text-light fw-light text-center" style="background-color: #168A46;">
                    <tr>
                        {{-- <th colspan="2">NO</th> --}}
                        <th>No.</th>
                        <th>Kabupaten</th>
                        <th>Jumlah Lembaga Pesantren</th>
                        <th>Jumlah Santri</th>
                        <th>Jumlah Ustadz</th>
                    </tr>
                </thead>
                <tbody>
                    {{-- @foreach ($data as $item)
                    <tr style="background-color: {{$loop->iteration % 2 == 1 ? '#F4FAF9' : '#FFFF'}}">
                        <td class="text-center">{{$loop->iteration}}.</td>
                        <td><a href="{{ route('direktorat.daftar_lembaga') }}" class="text-decoration-none">{{$item['kabupaten']}}</a>
                        </td>
                        <td class="text-center">{{$item['kitab']}}</td>
                        <td class="text-center">{{$item['kitab_dan_satpen']}}</td>
                        <td class="text-center">{{$item['santri_mukim']}}</td>
                        <td class="text-center">{{$item['santri_tidak_mukim']}}</td>
                        <td class="text-center">{{$item['jumlah_ustadz']}}</td>
                    </tr>
                    @endforeach --}}
                   
                </tbody>
            </table>
            <div class="row mx-5">
                <div class="col-2">
                    <a href="{{ route('direktorat.kelembagaan') }}" class="btn btn-md btn-success"><i
                            class="fa-solid fa-circle-arrow-left "></i>&nbsp; Kembali</a>
                </div>
                <div class="col-7">
                </div>
                
            </div>
        </div>
    </div>
    
@endsection

@push('js')
<script>
 

                var table  = $('#daftar_sebaran').DataTable({
                    processing: true,
                    autoWidth: true,
                    serverside: true,
                    searching: true,
                    paging: true,
                    info: false,
                    ajax: {
                        url: "{{ route('direktorat.kelembagaan.daftar_sebaran.data_index', '') }}" + "/" + {!! json_encode($data) !!} ,
                  },
                    columns: [
                        {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                        {data: 'nama_kabupaten', name: 'nama_kabupaten'},
                        {data: 'jml_lembaga', name: 'jml_lembaga'},
                        {data: 'jml_santri', name: 'jml_santri'},
                        {data: 'jml_ustadz', name: 'jml_ustadz'},
                    ],
                    pagingType:'simple_numbers',
                        dom: '<"sebaran">Bfrtip',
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
                        title: 'Data Jumlah Daftar Sebaran '+{!! json_encode($lembaga) !!}+' di Indonesia'
                    }, ]    
                });
                $('div.sebaran').html('<h2 class="text-dark  font-weight800" style="margin-bottom: -20px;">Daftar Sebaran '+{!! json_encode($lembaga) !!}+'</h2>');

</script>

@endpush
