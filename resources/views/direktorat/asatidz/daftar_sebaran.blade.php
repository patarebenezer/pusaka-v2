@extends('layouts.direktoratv2')

@push('css')
<link rel="stylesheet" href="{{ asset('asset_direktorat/css/asatidz.css') }}">
@endpush

@section('content')
<div class="side-app mx-5">
    <!-- page-header -->
    <div class="d-flex justify-content-center mb-5 " style="border-radius: 10px;">

    </div>
    <!-- End page-header -->
    <div class="row">
        {{-- Nav tab Content --}}
        <div class="tab-content col-12" id="nav-tabContent">

            {{-- // Tab Pesantren --}}
            <div class="container " style="box-shadow: none;">
                <div class="row " id="nav-pesantren"  style="box-shadow: none;">
                    <div class="col-12" >
                        <div class="row">
                            <div class="overflow-auto  mt-1" style="width: 1700px; ">
                                    <div class="col-12 ">
                                        <table class="table table-borderless table-striped" style="width: 1700px; border: 0;" id="ustadz">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th style="background-color: #FFCD1D; border-right: 1px solid #FFFF; border-bottom: 0;" class="text-center">No</th>
                                                    <th style="background-color: #FFCD1D; border: 0;">Kabupaten</th>
                                                    <th style="background-color: #FFCD1D; border: 0;" class="text-center">Jumlah Lembaga</th>
                                                    <th style="background-color: #FFCD1D; border: 0;" class="text-center">Asatidz Sertifikasi</th>
                                                    <th style="background-color: #FFCD1D; border: 0;" class="text-center">Asatidz Belum Sertifikasi</th>
                                                    <th style="background-color: #FFCD1D; border: 0;" class="text-center">Jumlah Asatidz</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                {{-- @foreach ($data as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="#" class="text-decoration-none">{{ $v['provinsi'] }}</a></td>
                                                    <td class="text-center">{{ $v['jumlah_lembaga'] }}</td>
                                                    <td class="text-center">{{ $v['asatidz_sertifikasi'] }}</td>
                                                    <td class="text-center">{{ $v['asatidz_belum_sertifikasi'] }}</td>
                                                    <td class="text-center">{{ $v['jumlah_asatidz'] }}</td>
                                                </tr>
                                                @endforeach --}}
                                            </tbody>
                                        </table>
                                    </div>
                             
                                <div class="col-12 justify-content-start">
                                    <div class="mt-1 mb-4">
                                        <a href="{{ route('direktorat.asatidz') }}" class="btn btn-success icon-block" style="display:inline-block; text-align:center;"><i class="fa-solid fa-circle-arrow-left "></i> <span>Kembali</span></a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- // Tab Pesantren --}}
        </div>
        {{-- Nav tab Content --}}

    </div>




</div>
@endsection

@push('js')
<script>
   


                   var table  = $('#ustadz').DataTable({
                    processing: true,
                    autoWidth: true,
                    serverside: true,
                    searching: true,
                    paging: true,
                    info: false,
                    ajax: {
                        url: "{{ route('direktorat.asatidz.daftar_sebaran.data_index', '') }}" + "/" + {!! json_encode($data) !!} ,
                   },
                    columns: [
                        {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                        {data: 'nama_kabupaten', name: 'nama_kabupaten'},
                        {data: 'jml_lembaga', name: 'jml_lembaga'},
                        {data: 'jml_ustadz_tersertifikasi', name: 'jml_ustadz_tersertifikasi'},
                        {data: 'jml_ustadz_belumtersertifikasi', name: 'jml_ustadz_belumtersertifikasi'},
                        {data: 'jml_ustadz', name: 'jml_ustadz'},
                    ],
                    pagingType:'simple_numbers',
                        dom: '<"sebaran">Bfrtip',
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
                $('div.sebaran').html('<h2 class="text-dark  font-weight800" style="margin-bottom: -20px;">Daftar Sebaran Asatidz '+{!! json_encode($lembaga) !!}+'</h2>');
</script>    
@endpush
