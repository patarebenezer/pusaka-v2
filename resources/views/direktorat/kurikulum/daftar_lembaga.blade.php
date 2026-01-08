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
                        <div class="row">
                            <div class="overflow-auto  mt-1" style="width: 1700px; ">
                                <div class="col-12 ">
                                    @if (request()->routeIs('direktorat.daftar_lembaga_pesantren'))
                                        <span><h2 class="text-dark font-weight800">Daftar Lembaga & Kurikulum Pesantren</h3></span>
                                        <table class="table table-borderless table-striped" style="width: 1700px; border: 0;" id="pesantren">
                                            <thead 
                                                class=" text-light">
                                                <tr>
                                                    <th style="border: 0; background-color:#FFB729;" class="text-center font-weight-bold text-capitalize">No.</th>
                                                    <th style="border: 0; background-color:#FFB729;" class="font-weight-bold text-capitalize">Lembaga</th>
                                                    <th style="border: 0; background-color:#FFB729;" class="font-weight-bold text-capitalize">Kitab Yang Digunakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data as $v)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td class="font-weight600">
                                                            <a href="{{ route('direktorat.detail_lembaga_kurikulum') }}" class="text-decoration-none d-block">{{ $v['no_statistik'] }}</a>
                                                            {{ $v['nama_lembaga'] }}
                                                        </td>
                                                        <td class="font-weight600">{{ $v['kitab'] }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @elseif (request()->routeIs('direktorat.daftar_lembaga_pdf'))
                                        <span><h2 class="text-dark font-weight800">Daftar Lembaga & Kurikulum PDF</h3></span>
                                        <table class="table table-borderless table-striped" style="width: 1700px; border: 0;" id="pdf">
                                            <thead 
                                                class=" text-light">
                                                <tr>
                                                    <th style="border: 0; background-color:#FFB729;" class="text-center font-weight-bold text-capitalize">No.</th>
                                                    <th style="border: 0; background-color:#FFB729;" class="font-weight-bold text-capitalize">Lembaga</th>
                                                    <th style="border: 0; background-color:#FFB729;" class="font-weight-bold text-capitalize">Kitab Yang Digunakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_pdf as $v)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td class="font-weight600">
                                                            <a href="{{ route('direktorat.detail_lembaga_pdf') }}" class="text-decoration-none d-block">{{ $v['no_statistik'] }}</a>
                                                            {{ $v['nama_lembaga'] }}
                                                        </td>
                                                        <td class="font-weight600">{{ $v['kitab'] }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @elseif (request()->routeIs('direktorat.daftar_lembaga_spm'))
                                        <span><h2 class="text-dark font-weight800">Daftar Lembaga & Kurikulum SPM</h3></span>
                                        <table class="table table-borderless table-striped" style="width: 1700px; border: 0;" id="spm">
                                            <thead 
                                                class=" text-light">
                                                <tr>
                                                    <th style="border: 0; background-color:#FFB729;" class="text-center font-weight-bold text-capitalize">No.</th>
                                                    <th style="border: 0; background-color:#FFB729;" class="font-weight-bold text-capitalize">Lembaga</th>
                                                    <th style="border: 0; background-color:#FFB729;" class="font-weight-bold text-capitalize">Kitab Yang Digunakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_spm as $v)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td class="font-weight600">
                                                            <a href="{{ route('direktorat.detail_lembaga_spm') }}" class="text-decoration-none d-block">{{ $v['no_statistik'] }}</a>
                                                            {{ $v['nama_lembaga'] }}
                                                        </td>
                                                        <td class="font-weight600">{{ $v['kitab'] }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @elseif (request()->routeIs('direktorat.daftar_lembaga_mdt'))
                                        <span><h2 class="text-dark font-weight800">Daftar Lembaga & Kurikulum MDT</h3></span>
                                        <table class="table table-borderless table-striped" style="width: 1700px; border: 0;" id="mdt">
                                            <thead 
                                                class=" text-light">
                                                <tr>
                                                    <th style="border: 0; background-color:#FFB729;" class="text-center font-weight-bold text-capitalize">No.</th>
                                                    <th style="border: 0; background-color:#FFB729;" class="font-weight-bold text-capitalize">Lembaga</th>
                                                    <th style="border: 0; background-color:#FFB729;" class="font-weight-bold text-capitalize">Kitab Yang Digunakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_mdt as $v)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td class="font-weight600">
                                                            <a href="{{ route('direktorat.detail_lembaga_mdt') }}" class="text-decoration-none d-block">{{ $v['no_statistik'] }}</a>
                                                            {{ $v['nama_lembaga'] }}
                                                        </td>
                                                        <td class="font-weight600">{{ $v['kitab'] }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @elseif (request()->routeIs('direktorat.daftar_lembaga_lpq'))
                                        <span><h2 class="text-dark font-weight800">Daftar Lembaga & Kurikulum LPQ</h3></span>
                                        <table class="table table-borderless table-striped" style="width: 1700px; border: 0;" id="lpq">
                                            <thead 
                                                class=" text-light">
                                                <tr>
                                                    <th style="border: 0; background-color:#FFB729;" class="text-center font-weight-bold text-capitalize">No.</th>
                                                    <th style="border: 0; background-color:#FFB729;" class="font-weight-bold text-capitalize">Lembaga</th>
                                                    <th style="border: 0; background-color:#FFB729;" class="font-weight-bold text-capitalize">Kitab Yang Digunakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_lpq as $v)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td class="font-weight600">
                                                            <a href="{{ route('direktorat.detail_lembaga_lpq') }}" class="text-decoration-none d-block">{{ $v['no_statistik'] }}</a>
                                                            {{ $v['nama_lembaga'] }}
                                                        </td>
                                                        <td class="font-weight600">{{ $v['kitab'] }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @elseif (request()->routeIs('direktorat.daftar_lembaga_kesetaraan'))
                                        <span><h2 class="text-dark font-weight800">Daftar Lembaga & Kurikulum Kesetaraan</h3></span>
                                        <table class="table table-borderless table-striped" style="width: 1700px; border: 0;" id="kesetaraan">
                                            <thead 
                                                class=" text-light">
                                                <tr>
                                                    <th style="border: 0; background-color:#FFB729;" class="text-center font-weight-bold text-capitalize">No.</th>
                                                    <th style="border: 0; background-color:#FFB729;" class="font-weight-bold text-capitalize">Lembaga</th>
                                                    <th style="border: 0; background-color:#FFB729;" class="font-weight-bold text-capitalize">Kitab Yang Digunakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_kesetaraan as $v)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td class="font-weight600">
                                                            <a href="{{ route('direktorat.detail_lembaga_kesetaraan') }}" class="text-decoration-none d-block">{{ $v['no_statistik'] }}</a>
                                                            {{ $v['nama_lembaga'] }}
                                                        </td>
                                                        <td class="font-weight600">{{ $v['kitab'] }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @elseif (request()->routeIs('direktorat.daftar_lembaga_mahadaly'))
                                        <span><h2 class="text-dark font-weight800">Daftar Lembaga & Kurikulum Ma'had Aly</h3></span>
                                        <table class="table table-borderless table-striped" style="width: 1700px; border: 0;" id="mahadaly">
                                            <thead 
                                                class=" text-light">
                                                <tr>
                                                    <th style="border: 0; background-color:#FFB729;" class="text-center font-weight-bold text-capitalize">No.</th>
                                                    <th style="border: 0; background-color:#FFB729;" class="font-weight-bold text-capitalize">Lembaga</th>
                                                    <th style="border: 0; background-color:#FFB729;" class="font-weight-bold text-capitalize">Kitab Yang Digunakan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_mahadaly as $v)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td class="font-weight600">
                                                            <a href="{{ route('direktorat.detail_lembaga_mahadaly') }}" class="text-decoration-none d-block">{{ $v['no_statistik'] }}</a>
                                                            {{ $v['nama_lembaga'] }}
                                                        </td>
                                                        <td class="font-weight600">{{ $v['kitab'] }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @endif
                                </div>
                                <div class="col-12 justify-content-start">
                                    <div class="mt-1 mb-4">
                                        @if (request()->routeIs('direktorat.daftar_lembaga_pesantren'))
                                            <a href="{{ route('direktorat.daftar_kurikulum_pesantren') }}" class="btn btn-success icon-block" style="display:inline-block; text-align:center;"><i class="fa-solid fa-circle-arrow-left "></i> <span>Kembali</span></a>
                                        @elseif (request()->routeIs('direktorat.daftar_lembaga_pdf'))
                                            <a href="{{ route('direktorat.daftar_kurikulum_pdf') }}" class="btn btn-success icon-block" style="display:inline-block; text-align:center;"><i class="fa-solid fa-circle-arrow-left "></i> <span>Kembali</span></a>
                                        @elseif (request()->routeIs('direktorat.daftar_lembaga_spm'))
                                            <a href="{{ route('direktorat.daftar_kurikulum_spm') }}" class="btn btn-success icon-block" style="display:inline-block; text-align:center;"><i class="fa-solid fa-circle-arrow-left "></i> <span>Kembali</span></a>
                                        @elseif (request()->routeIs('direktorat.daftar_lembaga_mdt'))
                                            <a href="{{ route('direktorat.daftar_kurikulum_mdt') }}" class="btn btn-success icon-block" style="display:inline-block; text-align:center;"><i class="fa-solid fa-circle-arrow-left "></i> <span>Kembali</span></a>
                                        @elseif (request()->routeIs('direktorat.daftar_lembaga_lpq'))
                                            <a href="{{ route('direktorat.daftar_kurikulum_lpq') }}" class="btn btn-success icon-block" style="display:inline-block; text-align:center;"><i class="fa-solid fa-circle-arrow-left "></i> <span>Kembali</span></a>
                                        @elseif (request()->routeIs('direktorat.daftar_lembaga_kesetaraan'))
                                            <a href="{{ route('direktorat.daftar_kurikulum_kesetaraan') }}" class="btn btn-success icon-block" style="display:inline-block; text-align:center;"><i class="fa-solid fa-circle-arrow-left "></i> <span>Kembali</span></a>
                                        @elseif (request()->routeIs('direktorat.daftar_lembaga_mahadaly'))
                                            <a href="{{ route('direktorat.daftar_kurikulum_mahadaly') }}" class="btn btn-success icon-block" style="display:inline-block; text-align:center;"><i class="fa-solid fa-circle-arrow-left "></i> <span>Kembali</span></a>
                                        @endif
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
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari disini..",
                paginate: {
                    next : '<i class="fas fa-angle-right"></i>',
                    previous: '<i class="fas fa-angle-left"></i>'
                }
            },
            dom: '<"pesantren">Bfrtip',
            buttons: [
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file mb-2',text: 'Download' },
            ]
        });
        $('div.pesantren').html('<h6 class="text-dark font-weight800">Pondok Pesantren kab.Bener Meriah, Aceh</h6>');

        $('#pdf').DataTable({
            searching: true,
            pageLength: 5,
            paging: true,
            info: false,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari disini..",
                paginate: {
                    next : '<i class="fas fa-angle-right"></i>',
                    previous: '<i class="fas fa-angle-left"></i>'
                }
            },
            dom: '<"pdf">Bfrtip',
            buttons: [
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file mb-2',text: 'Download' },
            ]
        });
        $('div.pdf').html('<h6 class="text-dark font-weight800">Pondok Pesantren kab.Bener Meriah, Aceh</h6>');

        $('#spm').DataTable({
            searching: true,
            pageLength: 5,
            paging: true,
            info: false,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari disini..",
                paginate: {
                    next : '<i class="fas fa-angle-right"></i>',
                    previous: '<i class="fas fa-angle-left"></i>'
                }
            },
            dom: '<"spm">Bfrtip',
            buttons: [
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file mb-2',text: 'Download' },
            ]
        });
        $('div.spm').html('<h6 class="text-dark font-weight800">Pondok Pesantren kab.Bener Meriah, Aceh</h6>');

        $('#mdt').DataTable({
            searching: true,
            pageLength: 5,
            paging: true,
            info: false,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari disini..",
                paginate: {
                    next : '<i class="fas fa-angle-right"></i>',
                    previous: '<i class="fas fa-angle-left"></i>'
                }
            },
            dom: '<"mdt">Bfrtip',
            buttons: [
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file mb-2',text: 'Download' },
            ]
        });
        $('div.mdt').html('<h6 class="text-dark font-weight800">Pondok Pesantren kab.Bener Meriah, Aceh</h6>');

        $('#lpq').DataTable({
            searching: true,
            pageLength: 5,
            paging: true,
            info: false,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari disini..",
                paginate: {
                    next : '<i class="fas fa-angle-right"></i>',
                    previous: '<i class="fas fa-angle-left"></i>'
                }
            },
            dom: '<"lpq">Bfrtip',
            buttons: [
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file mb-2',text: 'Download' },
            ]
        });
        $('div.lpq').html('<h6 class="text-dark font-weight800">Pondok Pesantren kab.Bener Meriah, Aceh</h6>');
        
        $('#kesetaraan').DataTable({
            searching: true,
            pageLength: 5,
            paging: true,
            info: false,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari disini..",
                paginate: {
                    next : '<i class="fas fa-angle-right"></i>',
                    previous: '<i class="fas fa-angle-left"></i>'
                }
            },
            dom: '<"kesetaraan">Bfrtip',
            buttons: [
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file mb-2',text: 'Download' },
            ]
        });
        $('div.kesetaraan').html('<h6 class="text-dark font-weight800">Pondok Pesantren kab.Bener Meriah, Aceh</h6>');

        $('#mahadaly').DataTable({
            searching: true,
            pageLength: 5,
            paging: true,
            info: false,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari disini..",
                paginate: {
                    next : '<i class="fas fa-angle-right"></i>',
                    previous: '<i class="fas fa-angle-left"></i>'
                }
            },
            dom: '<"mahadaly">Bfrtip',
            buttons: [
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file mb-2',text: 'Download' },
            ]
        });
        $('div.mahadaly').html('<h6 class="text-dark font-weight800">Pondok Pesantren kab.Bener Meriah, Aceh</h6>');
    });
</script>    
@endpush
