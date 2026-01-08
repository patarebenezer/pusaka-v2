@extends('layouts.direktoratv2')

@push('css')
<link rel="stylesheet" href="{{ asset('asset_direktorat/css/santri.css') }}">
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
                            {{-- <div class="col-7">
                                <span class="text-start">
                                    <h2 class="text-dark font-weight-bolder ">Data Sebaran Asatidz Pesantren</h2>
                                </span>
                            </div>
                            <div class="col-5 d-flex justify-content-end">
                                <div class="input-group" style="border: 1px solid #017632; border-radius:6px;">
                                    <input type="text" style="border: none;" class="form-control bg-white" placeholder="Cari disini....">
                                    <button type="button" class="btn btn-transparent">
                                        <i class="fa fa-search " aria-hidden="true" style="color: #017632; outline:none; border: none;"></i>
                                    </button>
                                </div>
                                <span class="text-end">
                                    <button
                                        class="ml-5 text-light font-weight-bolder btn btn-md text-white btn-custome-orange "
                                        style="border-radius: 5px;"><i class="fa-solid fa-file-excel font-excel"></i>
                                        Download</button>
                                </span>
                            </div> --}}
                        </div>
                        <div class="row">
                            <div class="overflow-auto  mt-1" style="width: 1700px; ">
                                <div class="col-12 ">
                                    @if (request()->routeIs('direktorat.daftar_sebaran_santri'))
                                        <table class="table table-borderless table-striped" style="width: 1700px; border: 0;" id="ustadz">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th style="background-color: #53A4EE; border-right: 1px solid #FFFF; border-bottom: 0;" class="text-center">No</th>
                                                    <th style="background-color: #53A4EE; border: 0;">Kabupaten</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">Mukim</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">Tidak Mukim</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">Laki-Laki </th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">Perempuan</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">Jumlah Santri</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('direktorat.daftar_santri') }}" class="text-decoration-none">{{ $v['kabupaten'] }}</a></td>
                                                    <td class="text-center">{{ $v['mukim'] }}</td>
                                                    <td class="text-center">{{ $v['tidak_mukim'] }}</td>
                                                    <td class="text-center">{{ $v['laki_laki'] }}</td>
                                                    <td class="text-center">{{ $v['perempuan'] }}</td>
                                                    <td class="text-center">{{ $v['jumlah_santri'] }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @elseif (request()->routeIs('direktorat.daftar_sebaran_santri_pdf'))
                                        <table class="table table-borderless table-striped" style="width: 1700px; border: 0;" id="santri_pdf">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th style="background-color: #53A4EE; border-right: 1px solid #FFFF; border-bottom: 0;" class="text-center">No</th>
                                                    <th style="background-color: #53A4EE; border: 0;">Kabupaten</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">PDF Ula</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">PDF Wustha</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">PDF Ulya</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">Laki-Laki </th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">Perempuan</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">Jumlah Santri</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('direktorat.daftar_santri') }}" class="text-decoration-none">{{ $v['kabupaten'] }}</a></td>
                                                    <td class="text-center">{{ $v['pdf_ula'] }}</td>
                                                    <td class="text-center">{{ $v['pdf_wustha'] }}</td>
                                                    <td class="text-center">{{ $v['pdf_ulya'] }}</td>
                                                    <td class="text-center">{{ $v['laki_laki'] }}</td>
                                                    <td class="text-center">{{ $v['perempuan'] }}</td>
                                                    <td class="text-center">{{ $v['jumlah_santri'] }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @elseif (request()->routeIs('direktorat.daftar_sebaran_santri_spm'))
                                        <table class="table table-borderless table-striped" style="width: 1700px; border: 0;" id="santri_spm">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th style="background-color: #53A4EE; border-right: 1px solid #FFFF; border-bottom: 0;" class="text-center">No</th>
                                                    <th style="background-color: #53A4EE; border: 0;">Kabupaten</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">SPM Ula</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">SPM Wustha</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">SPM Ulya</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">Laki-Laki </th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">Perempuan</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">Jumlah Santri</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('direktorat.daftar_santri') }}" class="text-decoration-none">{{ $v['kabupaten'] }}</a></td>
                                                    <td class="text-center">{{ $v['spm_ula'] }}</td>
                                                    <td class="text-center">{{ $v['spm_wustha'] }}</td>
                                                    <td class="text-center">{{ $v['spm_ulya'] }}</td>
                                                    <td class="text-center">{{ $v['laki_laki'] }}</td>
                                                    <td class="text-center">{{ $v['perempuan'] }}</td>
                                                    <td class="text-center">{{ $v['jumlah_santri'] }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @elseif (request()->routeIs('direktorat.daftar_sebaran_santri_mahadaly'))
                                        <table class="table table-borderless table-striped" style="width: 100%; border: 0;" id="santri_mahadaly">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th rowspan="2"class="text-center" style="background-color: #53A4EE; border: 0;">No</th>
                                                    <th rowspan="2" style="background-color: #53A4EE; border: 0;">Provinsi</th>
                                                    <th colspan="3"class="text-center" style="background-color: #53A4EE; border: 0;">Jenjang Pendidikan</th>
                                                    <th rowspan="2"class="text-center" style="background-color: #53A4EE; border: 0;">Laki-Laki </th>
                                                    <th rowspan="2"class="text-center" style="background-color: #53A4EE; border: 0;">Perempuan</th>
                                                    <th rowspan="2"class="text-center" style="background-color: #53A4EE; border: 0;">Jumlah Santri</th>
                                                </tr>
                                                <tr>
                                                    <th style="background-color: #3388D5;  border:0 !important;" class="text-center">M1</th>
                                                    <th style="background-color: #3388D5; border:0;" class="text-center">M2</th>
                                                    <th style="background-color: #3388D5; border:0;" class="text-center">M3</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('direktorat.daftar_santri') }}" class="text-decoration-none">{{ $v['kabupaten'] }}</a></td>
                                                    <td class="text-center">{{ $v['m1'] }}</td>
                                                    <td class="text-center">{{ $v['m2'] }}</td>
                                                    <td class="text-center">{{ $v['m3'] }}</td>
                                                    <td class="text-center">{{ $v['laki_laki'] }}</td>
                                                    <td class="text-center">{{ $v['perempuan'] }}</td>
                                                    <td class="text-center">{{ $v['jumlah_santri'] }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @elseif (request()->routeIs('direktorat.daftar_sebaran_santri_lpq'))
                                        <table class="table table-borderless table-striped" style="width: 100%; border: 0;" id="santri_lpq">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th style="background-color: #53A4EE; border-right: 1px solid #FFFF; border-bottom: 0;" class="text-center">No</th>
                                                    <th style="background-color: #53A4EE; border: 0;">Provinsi</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">TKQ</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">TPQ</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">TQA</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">RTQ</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">PAUD Q</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">Laki-Laki </th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">Perempuan</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">Jumlah Santri</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('direktorat.daftar_santri') }}" class="text-decoration-none">{{ $v['provinsi'] }}</a></td>
                                                    <td class="text-center">{{ $v['tkq'] }}</td>
                                                    <td class="text-center">{{ $v['tpq'] }}</td>
                                                    <td class="text-center">{{ $v['tqa'] }}</td>
                                                    <td class="text-center">{{ $v['rtq'] }}</td>
                                                    <td class="text-center">{{ $v['paud_q'] }}</td>
                                                    <td class="text-center">{{ $v['laki_laki'] }}</td>
                                                    <td class="text-center">{{ $v['perempuan'] }}</td>
                                                    <td class="text-center">{{ $v['jumlah_santri'] }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @elseif (request()->routeIs('direktorat.daftar_sebaran_santri_mdt'))
                                        <table class="table table-borderless table-striped" style="width: 1700px; border: 0;" id="santri_mdt">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th style="background-color: #53A4EE; border-right: 1px solid #FFFF; border-bottom: 0;" class="text-center">No</th>
                                                    <th style="background-color: #53A4EE; border: 0;">Kabupaten</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">MDT Ula</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">MDT Wustha</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">MDT Ulya</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">Laki-Laki </th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">Perempuan</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">Jumlah Santri</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('direktorat.daftar_santri') }}" class="text-decoration-none">{{ $v['kabupaten'] }}</a></td>
                                                    <td class="text-center">{{ $v['mdt_ula'] }}</td>
                                                    <td class="text-center">{{ $v['mdt_wustha'] }}</td>
                                                    <td class="text-center">{{ $v['mdt_ulya'] }}</td>
                                                    <td class="text-center">{{ $v['laki_laki'] }}</td>
                                                    <td class="text-center">{{ $v['perempuan'] }}</td>
                                                    <td class="text-center">{{ $v['jumlah_santri'] }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @elseif (request()->routeIs('direktorat.daftar_sebaran_santri_kesetaraan'))
                                        <table class="table table-borderless table-striped" style="width: 1700px; border: 0;" id="kesetaraan">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th style="background-color: #53A4EE; border-right: 1px solid #FFFF; border-bottom: 0;" class="text-center">No</th>
                                                    <th style="background-color: #53A4EE; border: 0;">Kabupaten</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">Santri Ula</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">Santri Wustha</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">Santri Ulya</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">Laki-Laki </th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">Perempuan</th>
                                                    <th style="background-color: #53A4EE; border: 0;" class="text-center">Jumlah Santri</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('direktorat.daftar_santri') }}" class="text-decoration-none">{{ $v['kabupaten'] }}</a></td>
                                                    <td class="text-center">{{ $v['santri_ula'] }}</td>
                                                    <td class="text-center">{{ $v['santri_wustha'] }}</td>
                                                    <td class="text-center">{{ $v['santri_ulya'] }}</td>
                                                    <td class="text-center">{{ $v['laki_laki'] }}</td>
                                                    <td class="text-center">{{ $v['perempuan'] }}</td>
                                                    <td class="text-center">{{ $v['jumlah_santri'] }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    @endif
                                </div>
                                <div class="col-12 justify-content-start">
                                    <div class="mt-1 mb-4">
                                        <a href="{{ route('direktorat.santri') }}" class="btn btn-success icon-block" style="display:inline-block; text-align:center;"><i class="fa-solid fa-circle-arrow-left "></i> <span>Kembali</span></a>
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
        $('#ustadz').DataTable({
            searching: true, 
            paging: true, 
            info: false,
            dom: '<"ustadz">Bfrtip',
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
        $('div.ustadz').html('<h3 class="text-dark  font-weight-bold" style="margin-bottom: -20px;">Data Sebaran Santri Pesantren</h3>');

        $('#santri_pdf').DataTable({
            searching: true, 
            paging: true, 
            info: false,
            dom: '<"santri_pdf">Bfrtip',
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
        $('div.santri_pdf').html('<h3 class="text-dark  font-weight-bold" style="margin-bottom: -20px;">Data Sebaran Santri PDF</h3>');

        $('#santri_spm').DataTable({
            searching: true, 
            paging: true, 
            info: false,
            dom: '<"santri_spm">Bfrtip',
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
        $('div.santri_spm').html('<h3 class="text-dark  font-weight-bold" style="margin-bottom: -20px;">Data Sebaran Santri SPM</h3>');

        $('#santri_mahadaly').DataTable({
            searching: true, 
            paging: true, 
            info: false,
            dom: '<"santri_mahadaly">Bfrtip',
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
        $('div.santri_mahadaly').html("<h3 class='text-dark  font-weight-bold' style='margin-bottom: -20px;'>Data Sebaran Santri Ma'had Aly</h3>");

        $('#santri_lpq').DataTable({
            searching: true, 
            paging: true, 
            info: false,
            dom: '<"santri_lpq">Bfrtip',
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
        $('div.santri_lpq').html("<h3 class='text-dark  font-weight-bold' style='margin-bottom: -20px;'>Data Sebaran Santri LPQ</h3>");

        $('#santri_mdt').DataTable({
            searching: true, 
            paging: true, 
            info: false,
            dom: '<"santri_mdt">Bfrtip',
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
        $('div.santri_mdt').html("<h3 class='text-dark  font-weight-bold' style='margin-bottom: -20px;'>Data Sebaran Santri MDT</h3>");

        $('#kesetaraan').DataTable({
            searching: true, 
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
        $('div.kesetaraan').html("<h3 class='text-dark  font-weight-bold' style='margin-bottom: -20px;'>Data Sebaran Santri Kesetaraan</h3>");

        var clicked = false;
            $("#pilihSemua").on("click", function() {
                $(".kualifikasi").prop("checked", !clicked);
                clicked = !clicked;
                this.innerHTML = clicked ? 'Deselect' : 'Pilih Semua';
            });
            $("#semuaGender").on("click", function() {
                $(".gender").prop("checked", !clicked);
                clicked = !clicked;
                this.innerHTML = clicked ? 'Deselect' : 'Pilih Semua';
            });
            $("#kabList").on("click", function() {
                $(".kabupaten").prop("checked", !clicked);
                clicked = !clicked;
                this.innerHTML = clicked ? 'Deselect' : 'Pilih Semua';
            });
            $("#kotaList").on("click", function() {
                $(".kota").prop("checked", !clicked);
                clicked = !clicked;
                this.innerHTML = clicked ? 'Deselect' : 'Pilih Semua';
            });
            $('.select-all').click(function(e) {
                e.stopPropagation();
            });
    });
</script>    
@endpush
