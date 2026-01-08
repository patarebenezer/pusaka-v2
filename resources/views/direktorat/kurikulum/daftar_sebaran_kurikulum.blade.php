@extends('layouts.direktoratv2')

@push('css')
<link rel="stylesheet" href="{{ asset('asset_direktorat/css/kurikulum.css') }}">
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
                        <div class="row  mb-3">
                        </div>
                        <div class="row">
                            <div class="overflow-auto  mt-1" style="width: 1700px; ">
                                <div class="col-12 ">
                                    @if (request()->routeIs('direktorat.daftar_kurikulum_pesantren'))
                                        <table class="table table-borderless table-striped" style="width: 100%; border: 0;" id="pesantren">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th style="background-color:#FFB729; border:0;" rowspan="2" class="text-center">No</th>
                                                    <th style="background-color:#FFB729; border:0;" rowspan="2">Kabupaten</th>
                                                    <th style="background-color:#FFB729; border:0;" rowspan="2" class="text-center">Jenis Kitab</th>
                                                    <th style="background-color:#FFB729; border:0;" colspan="5" class="text-center">Jenis Kitab Yang Digunakan</th>
                                                </tr>
                                                <tr>
                                                    <th class="text-center" style="border: 0 !important; background-color: #F8A500;">Nahwu</th>
                                                    <th class="text-center" style="background-color: #F8A500; border:0;">Sharf</th>
                                                    <th class="text-center" style="background-color: #F8A500; border:0;">Bahasa Arab</th>
                                                    <th class="text-center" style="background-color: #F8A500; border:0;">Fiqih</th>
                                                    <th class="text-center" style="background-color: #F8A500; border:0;">Hadist</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('direktorat.daftar_lembaga_pesantren') }}" class="text-decoration-none">{{ $v['provinsi'] }}</a></td>
                                                    <td class="text-center">{{ $v['jenis_kitab'] }}</td>
                                                    <td class="text-center">{{ $v['nahwu'] }}</td>
                                                    <td class="text-center">{{ $v['sharf'] }}</td>
                                                    <td class="text-center">{{ $v['bahasa_arab'] }}</td>
                                                    <td class="text-center">{{ $v['fiqih'] }}</td>
                                                    <td class="text-center">{{ $v['hadist'] }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @elseif (request()->routeIs('direktorat.daftar_kurikulum_pdf'))
                                        <table class="table table-borderless table-striped" style="width: 100%; border: 0;" id="pdf">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th style="background-color:#FFB729; border:0;" rowspan="2" class="text-center">No</th>
                                                    <th style="background-color:#FFB729; border:0;" rowspan="2">Provinsi</th>
                                                    <th style="background-color:#FFB729; border:0;" colspan="5" class="text-center">Kitab Yang Digunakan Oleh Lembaga</th>
                                                </tr>
                                                <tr>
                                                    <th class="text-center" style="border: 0 !important; background-color: #F8A500;">Lembaga Ula</th>
                                                    <th class="text-center" style="background-color: #F8A500; border:0;">Lembaga Wustha</th>
                                                    <th class="text-center" style="background-color: #F8A500; border:0;">Lembaga Ulya</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_pdf as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('direktorat.daftar_lembaga_pdf') }}" class="text-decoration-none">{{ $v['provinsi'] }}</a></td>
                                                    <td class="text-center">{{ $v['lembaga_ula'] }}</td>
                                                    <td class="text-center">{{ $v['lembaga_wustha'] }}</td>
                                                    <td class="text-center">{{ $v['lembaga_ulya'] }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @elseif (request()->routeIs('direktorat.daftar_kurikulum_spm'))
                                        <table class="table table-borderless table-striped" style="width: 100%; border: 0;" id="spm">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th style="background-color:#FFB729; border:0;" rowspan="2" class="text-center">No</th>
                                                    <th style="background-color:#FFB729; border:0;" rowspan="2">Provinsi</th>
                                                    <th style="background-color:#FFB729; border:0;" colspan="5" class="text-center">Kitab Yang Digunakan Oleh Lembaga</th>
                                                </tr>
                                                <tr>
                                                    <th class="text-center" style="border: 0 !important; background-color: #F8A500;">Lembaga Ula</th>
                                                    <th class="text-center" style="background-color: #F8A500; border:0;">Lembaga Wustha</th>
                                                    <th class="text-center" style="background-color: #F8A500; border:0;">Lembaga Ulya</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_spm as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('direktorat.daftar_lembaga_spm') }}" class="text-decoration-none">{{ $v['provinsi'] }}</a></td>
                                                    <td class="text-center">{{ $v['lembaga_ula'] }}</td>
                                                    <td class="text-center">{{ $v['lembaga_wustha'] }}</td>
                                                    <td class="text-center">{{ $v['lembaga_ulya'] }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @elseif (request()->routeIs('direktorat.daftar_kurikulum_mdt'))
                                        <table class="table table-borderless table-striped" style="width: 100%; border: 0;" id="mdt">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th style="background-color:#FFB729; border:0;" rowspan="2" class="text-center">No</th>
                                                    <th style="background-color:#FFB729; border:0;" rowspan="2">Provinsi</th>
                                                    <th style="background-color:#FFB729; border:0;" colspan="5" class="text-center">Kitab Yang Digunakan Oleh Lembaga</th>
                                                </tr>
                                                <tr>
                                                    <th class="text-center" style="border: 0 !important; background-color: #F8A500;">Lembaga Ula</th>
                                                    <th class="text-center" style="background-color: #F8A500; border:0;">Lembaga Wustha</th>
                                                    <th class="text-center" style="background-color: #F8A500; border:0;">Lembaga Ulya</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_mdt as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('direktorat.daftar_lembaga_mdt') }}" class="text-decoration-none">{{ $v['provinsi'] }}</a></td>
                                                    <td class="text-center">{{ $v['lembaga_ula'] }}</td>
                                                    <td class="text-center">{{ $v['lembaga_wustha'] }}</td>
                                                    <td class="text-center">{{ $v['lembaga_ulya'] }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @elseif (request()->routeIs('direktorat.daftar_kurikulum_lpq'))
                                        <table class="table table-borderless table-striped" style="width: 100%; border: 0;" id="lpq">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th style="background-color:#FFB729; border:0;" rowspan="2" class="text-center">No</th>
                                                    <th style="background-color:#FFB729; border:0;" rowspan="2">Provinsi</th>
                                                    <th style="background-color:#FFB729; border:0;" colspan="6" class="text-center">Kitab Yang Digunakan Oleh Lembaga</th>
                                                </tr>
                                                <tr>
                                                    <th class="text-center" style="border: 0 !important; background-color: #F8A500;">TKQ</th>
                                                    <th class="text-center" style="background-color: #F8A500; border:0;">TPQ</th>
                                                    <th class="text-center" style="background-color: #F8A500; border:0;">TQA</th>
                                                    <th class="text-center" style="background-color: #F8A500; border:0;">RTQ</th>
                                                    <th class="text-center" style="background-color: #F8A500; border:0;">PAUD Q</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_lpq as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('direktorat.daftar_lembaga_lpq') }}" class="text-decoration-none">{{ $v['provinsi'] }}</a></td>
                                                    <td class="text-center">{{ $v['tkq'] }}</td>
                                                    <td class="text-center">{{ $v['tpq'] }}</td>
                                                    <td class="text-center">{{ $v['tqa'] }}</td>
                                                    <td class="text-center">{{ $v['rtq'] }}</td>
                                                    <td class="text-center">{{ $v['paud_q'] }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @elseif (request()->routeIs('direktorat.daftar_kurikulum_kesetaraan'))
                                        <table class="table table-borderless table-striped" style="width: 100%; border: 0;" id="kesetaraan">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th style="background-color:#FFB729; border:0;" rowspan="2" class="text-center">No</th>
                                                    <th style="background-color:#FFB729; border:0;" rowspan="2">Provinsi</th>
                                                    <th style="background-color:#FFB729; border:0;" colspan="5" class="text-center">Kitab Yang Digunakan Oleh Lembaga</th>
                                                </tr>
                                                <tr>
                                                    <th class="text-center" style="border: 0 !important; background-color: #F8A500;">Lembaga Ula</th>
                                                    <th class="text-center" style="background-color: #F8A500; border:0;">Lembaga Wustha</th>
                                                    <th class="text-center" style="background-color: #F8A500; border:0;">Lembaga Ulya</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_kesetaraan as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('direktorat.daftar_lembaga_kesetaraan') }}" class="text-decoration-none">{{ $v['provinsi'] }}</a></td>
                                                    <td class="text-center">{{ $v['lembaga_ula'] }}</td>
                                                    <td class="text-center">{{ $v['lembaga_wustha'] }}</td>
                                                    <td class="text-center">{{ $v['lembaga_ulya'] }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @elseif (request()->routeIs('direktorat.daftar_kurikulum_mahadaly'))
                                        <table class="table table-borderless table-striped" style="width: 100%; border: 0;" id="mahadaly">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th style="background-color:#FFB729; border:0;"  class="text-center">No</th>
                                                    <th style="background-color:#FFB729; border:0;" >Provinsi</th>
                                                    <th style="background-color:#FFB729; border:0;" class="text-center">Jenis Kitab Yang Digunakan Oleh Lembaga</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_mahadaly as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('direktorat.daftar_lembaga_mahadaly') }}" class="text-decoration-none">{{ $v['provinsi'] }}</a></td>
                                                    <td class="text-center">{{ $v['jenis_kitab'] }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @endif
                                </div>
                                <div class="col-12 justify-content-start">
                                    <div class="mt-1 mb-4">
                                        <a href="{{ route('direktorat.kurikulum') }}" class="btn btn-success icon-block" style="display:inline-block; text-align:center;"><i class="fa-solid fa-circle-arrow-left "></i> <span>Kembali</span></a>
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
    $(document).ready(function () {
        $('#pesantren').DataTable({
            searching: true,
            pageLength: 5, 
            paging: true, 
            info: false,
            dom: '<"pesantren">Bfrtip',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari disini..",
                paginate: {
                    next : '<i class="fas fa-angle-right"></i>',
                    previous: '<i class="fas fa-angle-left"></i>'
                }
            },
            buttons: [
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file mb-5',text: 'Download' },
            ]
        });
        $('div.pesantren').html('<h3 class="text-dark  font-weight-bold" style="margin-bottom: -20px;">Daftar Sebaran Kurikulum Pesantren</h3>');

        $('#pdf').DataTable({
            searching: true, 
            pageLength: 5,
            paging: true, 
            info: false,
            dom: '<"pdf">Bfrtip',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari disini..",
                paginate: {
                    next : '<i class="fas fa-angle-right"></i>',
                    previous: '<i class="fas fa-angle-left"></i>'
                }
            },
            buttons: [
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file mb-5',text: 'Download' },
            ]
        });
        $('div.pdf').html('<h3 class="text-dark  font-weight-bold" style="margin-bottom: -20px;">Data Sebaran Kurikulum PDF</h3>');

        $('#spm').DataTable({
            searching: true, 
            pageLength: 5,
            paging: true, 
            info: false,
            dom: '<"spm">Bfrtip',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari disini..",
                paginate: {
                    next : '<i class="fas fa-angle-right"></i>',
                    previous: '<i class="fas fa-angle-left"></i>'
                }
            },
            buttons: [
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file mb-5',text: 'Download' },
            ]
        });
        $('div.spm').html('<h3 class="text-dark  font-weight-bold" style="margin-bottom: -20px;">Data Sebaran Kurikulum SPM</h3>');

        $('#mahadaly').DataTable({
            searching: true, 
            pageLength: 5,
            paging: true, 
            info: false,
            dom: '<"mahadaly">Bfrtip',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari disini..",
                paginate: {
                    next : '<i class="fas fa-angle-right"></i>',
                    previous: '<i class="fas fa-angle-left"></i>'
                }
            },
            buttons: [
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file mb-5',text: 'Download' },
            ]
        });
        $('div.mahadaly').html("<h3 class='text-dark  font-weight-bold' style='margin-bottom: -20px;'>Data Sebaran Kurikulum Ma'had Aly</h3>");

        $('#lpq').DataTable({
            searching: true,
            pageLength: 5,
            paging: true, 
            info: false,
            dom: '<"lpq">Bfrtip',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari disini..",
                paginate: {
                    next : '<i class="fas fa-angle-right"></i>',
                    previous: '<i class="fas fa-angle-left"></i>'
                }
            },
            buttons: [
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file mb-5',text: 'Download' },
            ]
        });
        $('div.lpq').html("<h3 class='text-dark  font-weight-bold' style='margin-bottom: -20px;'>Data Sebaran Kurikulum LPQ</h3>");

        $('#mdt').DataTable({
            searching: true, 
            pageLength: 5,
            paging: true, 
            info: false,
            dom: '<"mdt">Bfrtip',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari disini..",
                paginate: {
                    next : '<i class="fas fa-angle-right"></i>',
                    previous: '<i class="fas fa-angle-left"></i>'
                }
            },
            buttons: [
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file mb-5',text: 'Download' },
            ]
        });
        $('div.mdt').html("<h3 class='text-dark  font-weight-bold' style='margin-bottom: -20px;'>Data Sebaran Kurikulum MDT</h3>");

        $('#kesetaraan').DataTable({
            searching: true, 
            pageLength: 5,
            paging: true, 
            info: false,
            dom: '<"kesetaraan">Bfrtip',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari disini..",
                paginate: {
                    next : '<i class="fas fa-angle-right"></i>',
                    previous: '<i class="fas fa-angle-left"></i>'
                }
            },
            buttons: [
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file mb-5',text: 'Download' },
            ]
        });
        $('div.kesetaraan').html("<h3 class='text-dark  font-weight-bold' style='margin-bottom: -20px;'>Data Sebaran Kurikulum Kesetaraan</h3>");
    });
</script>    
@endpush
