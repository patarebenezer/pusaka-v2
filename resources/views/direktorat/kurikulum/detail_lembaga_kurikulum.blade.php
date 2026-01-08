@extends('layouts.direktoratv2')

@push('css')
<link rel="stylesheet" href="{{ asset('asset_direktorat/css/kurikulum.css') }}">
@endpush
@section('content')
    <div class=" mb-4" style="background-color: #EBEBEB;  ">
        <div style=" width: 100%;  background-color: #EBEBEB;">
            <div class="container pt-5 detail-lembaga">
                <div class="card card-body">
                    <div class="row p-4 mx-4">
                        <div class="col-10">
                            <span class=" font-weight800 text-dark" style="font-size: 30px;">Pondok Pesantren Modern Bukit
                                Shafa Alur Licin</span>
                        </div>
                        <div class="col-2 text-end">
                            <button class="ml-5 text-light font-weight-bolder btn btn-md text-white btn-custome-orange "
                                style="border-radius: 10px;"><i class="fa-solid fa-file-pdf"></i> Download</button>
                        </div>
                    </div>
                    <div class="row mt-4 mx-5">
                        <div class="col-6 ">
                            <div class="col-12">
                                <img style="border-radius: 6px;"
                                    src="{{ asset('asset_direktorat/') }}/img/profile_ponpes.png" alt="">
                            </div>
                            <div class="col-12 mt-2">
                                <a href="#" class="p-1">
                                    Jln. Bieun Takegon Kampung Alur Cincin Kec. Pintu Rime Gayo Kab. Bener Meriah
                                </a>
                            </div>
                        </div>
                        <div class="col-6 text-start mt-2">
                            <div class="row pt-2 p-3">
                                <div class="col-4">
                                    <span class="font-weight700 text-dark" style="font-size: 16px;">Update data
                                        terakhir</span>
                                </div>
                                <div class="col-1 text-end" style="margin-right: -20px;">
                                    :
                                </div>
                                <div class="col-7 text-start">
                                    <span class="font-weight400 text-muted" style="font-size: 16px;"> 2022-03-11
                                        08:20:10.710762+07</span>
                                </div>
                            </div>
                            <div class="row pt-2 p-3">
                                <div class="col-4">
                                    <span class="font-weight700 text-dark" style="font-size: 16px;">Nomor
                                        Statistik</span>
                                </div>
                                <div class="col-1 text-end" style="margin-right: -20px;">
                                    :
                                </div>
                                <div class="col-7 text-start">
                                    <span class="font-weight400 text-muted" style="font-size: 16px;">
                                        500011170017</span>
                                </div>
                            </div>
                            <div class="row pt-2 p-3">
                                <div class="col-4">
                                    <span class="font-weight700 text-dark" style="font-size: 16px;">Nama
                                        Lembaga</span>
                                </div>
                                <div class="col-1 text-end" style="margin-right: -20px;">
                                    :
                                </div>
                                <div class="col-7 text-start">
                                    <span class="font-weight400 text-muted" style="font-size: 16px;"> Ponpes Modern
                                        Bukit Shafa Alur
                                        Licin</span>
                                </div>
                            </div>
                            <div class="row pt-2 p-3">
                                <div class="col-4">
                                    <span class="font-weight700 text-dark" style="font-size: 16px;">Pimpinan</span>
                                </div>
                                <div class="col-1 text-end" style="margin-right: -20px;">
                                    :
                                </div>
                                <div class="col-7 text-start">
                                    <span class="font-weight400 text-muted" style="font-size: 16px;"> TGK.ADARIMI
                                        AK</span>
                                </div>
                            </div>
                            <div class="row pt-2 p-3">
                                <div class="col-4">
                                    <span class="font-weight700 text-dark" style="font-size: 16px;">SK Ijop</span>
                                </div>
                                <div class="col-1 text-end" style="margin-right: -20px;">
                                    :
                                </div>
                                <div class="col-7 text-start">
                                    <span class="font-weight400 text-muted" style="font-size: 16px;"> B-1799 KK
                                        .01.19/3/12/2020
                                    </span>
                                </div>
                            </div>
                            <div class="row pt-2 p-3">
                                <div class="col-4">
                                    <span class="font-weight700 text-dark" style="font-size: 16px;">Tgl Sk</span>
                                </div>
                                <div class="col-1 text-end" style="margin-right: -20px;">
                                    :
                                </div>
                                <div class="col-7 text-start">
                                    <span class="font-weight400 text-muted" style="font-size: 16px;"> B-1799 KK
                                        .01.19/3/12/2020 </span>
                                </div>
                            </div>
                            <div class="row pt-2 p-3">
                                <div class="col-4">
                                    <span class="font-weight700 text-dark" style="font-size: 16px;">Telp</span>
                                </div>
                                <div class="col-1 text-end" style="margin-right: -20px;">
                                    :
                                </div>
                                <div class="col-7 text-start">
                                    <span class="font-weight400 text-muted" style="font-size: 16px;">
                                        *********</span>
                                </div>
                            </div>
                            <div class="row pt-2 p-3">
                                <div class="col-4">
                                    <span class="font-weight700 text-dark" style="font-size: 16px;">Alamat
                                        e-mail</span>
                                </div>
                                <div class="col-1 text-end" style="margin-right: -20px;">
                                    :
                                </div>
                                <div class="col-7 text-start">
                                    <span class="font-weight400 text-muted" style="font-size: 16px;">
                                        email@gmail.com</span>
                                </div>
                            </div>
                            <div class="row pt-2 p-3">
                                <div class="col-4">
                                    <span class="font-weight700 text-dark" style="font-size: 16px;">Website</span>
                                </div>
                                <div class="col-1 text-end" style="margin-right: -20px;">
                                    :
                                </div>
                                <div class="col-7 text-start">
                                    <span class="font-weight400 text-muted" style="font-size: 16px;">- </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if (request()->routeIs('direktorat.detail_lembaga_kurikulum'))
                        <div class="d-flex justify-content-left mx-4 mt-5">
                            <div class="mx-4 nav nav-tabs" style=" " id="nav-tab" role="tablist">
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-mi-tab"
                                    data-toggle="tab" href="#nav-mi" type="button" role="tab"
                                    aria-controls="nav-mi" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">Tingkat Madrasah Ibtidaiyah</span>
                                        </div>
                                    </div>
                                </div>
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-mts-tab"
                                    data-toggle="tab" href="#nav-mts" type="button" role="tab"
                                    aria-controls="nav-mts" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">Tingkat Madrasah Tsanawiyah</span>
                                        </div>
                                    </div>
                                </div>
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-ma-tab"
                                    data-toggle="tab" href="#nav-ma" type="button" role="tab"
                                    aria-controls="nav-ma" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">Tingkat Madrasah Aliyah</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-content" id="nav-tabContent">
                            {{-- // Tab MI --}}
                            <div class="tab-pane fade  container " id="nav-mi"
                                style="border: none; box-shadow: none; width: 100%;" role="tabpanel"
                                aria-labelledby="nav-mi-tab">
                                <div class="mt-4  mx-5 ">
                                    <div class="table-responsive border border-2 border-secondary" style="border-radius: 5px;">
                                        <span class="text-dark font-weight800 font-size-20">Tingkat Madrasah Ibtidaiyah</span>
                                        <table class="table table-borderless table-striped" id="mi">
                                            <thead class="text-light" style="background-color: #FFC159;">
                                                <tr>
                                                    <th style="border:0;" class="font-weight800 text-center">No.</th>
                                                    <th style="border:0;" class="font-weight800">Mata Pelajaran</th>
                                                    <th style="border:0;" class="font-weight800">Kitab Pelajaran</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_mi as $v)
                                                    <tr>
                                                        <td class="text-dark text-center">{{ $loop->iteration }}.</td>
                                                        <td class="text-dark">{{ $v['mapel'] }}</td>
                                                        <td class="text-dark">{{ $v['kitab'] }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- // Tab MI --}}
                            {{-- // Tab MTS --}}
                            <div class="tab-pane fade  container " id="nav-mts"
                                style="border: none; box-shadow: none;" role="tabpanel"
                                aria-labelledby="nav-mts-tab">
                                <div class="mt-4  mx-5    ">
                                    <div class="table-responsive border border-2 border-secondary" style="border-radius: 5px;">
                                        <span class="text-dark font-weight800 font-size-20">Tingkat Madrasah Tsanawiyah</span>
                                        <table class="table table-borderless table-striped" id="mts">
                                            <thead class="text-light" style="background-color: #FFC159;">
                                                <tr>
                                                    <th style="border:0;" class="font-weight800 text-center">No.</th>
                                                    <th style="border:0;" class="font-weight800">Mata Pelajaran</th>
                                                    <th style="border:0;" class="font-weight800">Kitab Pelajaran</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_mi as $v)
                                                    <tr>
                                                        <td class="text-dark text-center">{{ $loop->iteration }}.</td>
                                                        <td class="text-dark">{{ $v['mapel'] }}</td>
                                                        <td class="text-dark">{{ $v['kitab'] }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- // Tab MTS --}}
                            {{-- // Tab MA --}}
                            <div class="tab-pane fade  container " id="nav-ma"
                                style="border: none; box-shadow: none;" role="tabpanel"
                                aria-labelledby="nav-ma-tab">
                                <div class="mt-4  mx-5   ">
                                    <div class="table-responsive border border-2 border-secondary" style="border-radius: 5px;">
                                        <span class="text-dark font-weight800 font-size-20">Tingkat Madrasah Aliyah</span>
                                        <table class="table table-borderless table-striped" id="ma">
                                            <thead class="text-light" style="background-color: #FFC159;">
                                                <tr>
                                                    <th style="border:0;" class="font-weight800 text-center">No.</th>
                                                    <th style="border:0;" class="font-weight800">Mata Pelajaran</th>
                                                    <th style="border:0;" class="font-weight800">Kitab Pelajaran</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_mi as $v)
                                                    <tr>
                                                        <td class="text-dark text-center">{{ $loop->iteration }}.</td>
                                                        <td class="text-dark">{{ $v['mapel'] }}</td>
                                                        <td class="text-dark">{{ $v['kitab'] }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- // Tab MA --}}
                        </div> 
                        <div class="row">
                            <div class="col-12 my-3 ml-5">
                                <a href="{{ route('direktorat.daftar_lembaga_pesantren') }}" class="btn btn-success icon-block" style="display:inline-block; text-align:center;"><i class="fa-solid fa-circle-arrow-left "></i> <span>Kembali</span></a>
                            </div>
                        </div>
                    @elseif (request()->routeIs('direktorat.detail_lembaga_pdf'))
                        <div class="d-flex justify-content-left mx-4 mt-5">
                            <div class="mx-4 nav nav-tabs" style=" " id="nav-tab" role="tablist">
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-ula-tab"
                                    data-toggle="tab" href="#nav-ula" type="button" role="tab"
                                    aria-controls="nav-ula" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">Tingkat PDF Ula</span>
                                        </div>
                                    </div>
                                </div>
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-wustha-tab"
                                    data-toggle="tab" href="#nav-wustha" type="button" role="tab"
                                    aria-controls="nav-wustha" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">Tingkat PDF Wustha</span>
                                        </div>
                                    </div>
                                </div>
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-ulya-tab"
                                    data-toggle="tab" href="#nav-ulya" type="button" role="tab"
                                    aria-controls="nav-ulya" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">Tingkat PDF Ulya</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-content" id="nav-tabContent">
                            {{-- // Tab Ula --}}
                            <div class="tab-pane fade  container " id="nav-ula"
                                style="border: none; box-shadow: none; width: 100%;" role="tabpanel"
                                aria-labelledby="nav-ula-tab">
                                <div class="mt-4  mx-5 ">
                                    <div class="table-responsive border border-2 border-secondary" style="border-radius: 5px;">
                                        <span class="text-dark font-weight800 font-size-20">Tingkat PDF Ula</span>
                                        <table class="table table-borderless table-striped " id="ula">
                                            <thead class="text-light" style="background-color: #FFC159;">
                                                <tr>
                                                    <th style="border:0; width: 50px;" class="font-weight800 text-capitalize text-center">No.</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Mata Pelajaran</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Kitab Pelajaran</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_ula as $v)
                                                    <tr>
                                                        <td class="text-center font-weight800">{{ chr(64+ $loop->iteration) }}.</td>
                                                        <td class="font-weight800" colspan="2">{{ $v['kategori'] }}</td>
                                                    </tr>
                                                    @foreach ($v['data'] as $i)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td>{{ $i['mapel'] }}</td>
                                                        <td>{{ $i['kitab'] }}</td>
                                                    </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- // Tab Ula --}}
                            {{-- // Tab Wustha --}}
                            <div class="tab-pane fade  container " id="nav-wustha"
                                style="border: none; box-shadow: none;" role="tabpanel"
                                aria-labelledby="nav-wustha-tab">
                                <div class="mt-4  mx-5    ">
                                    <div class="table-responsive border border-2 border-secondary" style="border-radius: 5px;">
                                        <span class="text-dark font-weight800 font-size-20">Tingkat PDF Wustha</span>
                                        <table class="table table-borderless table-striped " id="wustha">
                                            <thead class="text-light" style="background-color: #FFC159;">
                                                <tr>
                                                    <th style="border:0; width: 50px;" class="font-weight800 text-capitalize text-center">No.</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Mata Pelajaran</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Kitab Pelajaran</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_ula as $v)
                                                    <tr>
                                                        <td class="text-center font-weight800">{{ chr(64+ $loop->iteration) }}.</td>
                                                        <td class="font-weight800" colspan="2">{{ $v['kategori'] }}</td>
                                                    </tr>
                                                    @foreach ($v['data'] as $i)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td>{{ $i['mapel'] }}</td>
                                                        <td>{{ $i['kitab'] }}</td>
                                                    </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- // Tab Wustha --}}
                            {{-- // Tab Ulya --}}
                            <div class="tab-pane fade  container " id="nav-ulya"
                                style="border: none; box-shadow: none;" role="tabpanel"
                                aria-labelledby="nav-ulya-tab">
                                <div class="mt-4  mx-5   ">
                                    <div class="table-responsive border border-2 border-secondary" style="border-radius: 5px;">
                                        <span class="text-dark font-weight800 font-size-20">Tingkat PDF Ulya</span>
                                        <table class="table table-borderless table-striped " id="ulya">
                                            <thead class="text-light" style="background-color: #FFC159;">
                                                <tr>
                                                    <th style="border:0; width: 50px;" class="font-weight800 text-capitalize text-center">No.</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Mata Pelajaran</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Kitab Pelajaran</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_ula as $v)
                                                    <tr>
                                                        <td class="text-center font-weight800">{{ chr(64+ $loop->iteration) }}.</td>
                                                        <td class="font-weight800" colspan="2">{{ $v['kategori'] }}</td>
                                                    </tr>
                                                    @foreach ($v['data'] as $i)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td>{{ $i['mapel'] }}</td>
                                                        <td>{{ $i['kitab'] }}</td>
                                                    </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- // Tab Ulya--}}
                        </div>
                        <div class="row">
                            <div class="col-12 my-3 ml-5">
                                <a href="{{ route('direktorat.daftar_lembaga_pdf') }}" class="btn btn-success icon-block" style="display:inline-block; text-align:center;"><i class="fa-solid fa-circle-arrow-left "></i> <span>Kembali</span></a>
                            </div>
                        </div>
                    @elseif (request()->routeIs('direktorat.detail_lembaga_spm'))
                        <div class="d-flex justify-content-left mx-4 mt-5">
                            <div class="mx-4 nav nav-tabs" style=" " id="nav-tab" role="tablist">
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-ula-tab"
                                    data-toggle="tab" href="#nav-ula" type="button" role="tab"
                                    aria-controls="nav-ula" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">Tingkat SPM Ula</span>
                                        </div>
                                    </div>
                                </div>
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-wustha-tab"
                                    data-toggle="tab" href="#nav-wustha" type="button" role="tab"
                                    aria-controls="nav-wustha" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">Tingkat SPM Wustha</span>
                                        </div>
                                    </div>
                                </div>
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-ulya-tab"
                                    data-toggle="tab" href="#nav-ulya" type="button" role="tab"
                                    aria-controls="nav-ulya" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">Tingkat SPM Ulya</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-content" id="nav-tabContent">
                            {{-- // Tab Ula --}}
                            <div class="tab-pane fade  container " id="nav-ula"
                                style="border: none; box-shadow: none; width: 100%;" role="tabpanel"
                                aria-labelledby="nav-ula-tab">
                                <div class="mt-4  mx-5 ">
                                    <div class="table-responsive border border-2 border-secondary" style="border-radius: 5px;">
                                        <span class="text-dark font-weight800 font-size-20">Tingkat SPM Ula</span>
                                        <table class="table table-borderless table-striped " id="ula">
                                            <thead class="text-light" style="background-color: #FFC159;">
                                                <tr>
                                                    <th style="border:0; width: 50px;" class="font-weight800 text-capitalize text-center">No.</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Mata Pelajaran</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Kitab Pelajaran</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_ula as $v)
                                                    <tr>
                                                        <td class="text-center font-weight800">{{ chr(64+ $loop->iteration) }}.</td>
                                                        <td class="font-weight800" colspan="2">{{ $v['kategori'] }}</td>
                                                    </tr>
                                                    @foreach ($v['data'] as $i)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td>{{ $i['mapel'] }}</td>
                                                        <td>{{ $i['kitab'] }}</td>
                                                    </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- // Tab Ula --}}
                            {{-- // Tab Wustha --}}
                            <div class="tab-pane fade  container " id="nav-wustha"
                                style="border: none; box-shadow: none;" role="tabpanel"
                                aria-labelledby="nav-wustha-tab">
                                <div class="mt-4  mx-5    ">
                                    <div class="table-responsive border border-2 border-secondary" style="border-radius: 5px;">
                                        <span class="text-dark font-weight800 font-size-20">Tingkat SPM Wustha</span>
                                        <table class="table table-borderless table-striped " id="wustha">
                                            <thead class="text-light" style="background-color: #FFC159;">
                                                <tr>
                                                    <th style="border:0; width: 50px;" class="font-weight800 text-capitalize text-center">No.</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Mata Pelajaran</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Kitab Pelajaran</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_ula as $v)
                                                    <tr>
                                                        <td class="text-center font-weight800">{{ chr(64+ $loop->iteration) }}.</td>
                                                        <td class="font-weight800" colspan="2">{{ $v['kategori'] }}</td>
                                                    </tr>
                                                    @foreach ($v['data'] as $i)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td>{{ $i['mapel'] }}</td>
                                                        <td>{{ $i['kitab'] }}</td>
                                                    </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- // Tab Wustha --}}
                            {{-- // Tab Ulya --}}
                            <div class="tab-pane fade  container " id="nav-ulya"
                                style="border: none; box-shadow: none;" role="tabpanel"
                                aria-labelledby="nav-ulya-tab">
                                <div class="mt-4  mx-5   ">
                                    <div class="table-responsive border border-2 border-secondary" style="border-radius: 5px;">
                                        <span class="text-dark font-weight800 font-size-20">Tingkat SPM Ulya</span>
                                        <table class="table table-borderless table-striped " id="ulya">
                                            <thead class="text-light" style="background-color: #FFC159;">
                                                <tr>
                                                    <th style="border:0; width: 50px;" class="font-weight800 text-capitalize text-center">No.</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Mata Pelajaran</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Kitab Pelajaran</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_ula as $v)
                                                    <tr>
                                                        <td class="text-center font-weight800">{{ chr(64+ $loop->iteration) }}.</td>
                                                        <td class="font-weight800" colspan="2">{{ $v['kategori'] }}</td>
                                                    </tr>
                                                    @foreach ($v['data'] as $i)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td>{{ $i['mapel'] }}</td>
                                                        <td>{{ $i['kitab'] }}</td>
                                                    </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- // Tab Ulya--}}
                        </div>
                        <div class="row">
                            <div class="col-12 my-3 ml-5">
                                <a href="{{ route('direktorat.daftar_lembaga_spm') }}" class="btn btn-success icon-block" style="display:inline-block; text-align:center;"><i class="fa-solid fa-circle-arrow-left "></i> <span>Kembali</span></a>
                            </div>
                        </div>
                    @elseif (request()->routeIs('direktorat.detail_lembaga_mdt'))
                        <div class="d-flex justify-content-left mx-4 mt-5">
                            <div class="mx-4 nav nav-tabs" style=" " id="nav-tab" role="tablist">
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-ula-tab"
                                    data-toggle="tab" href="#nav-ula" type="button" role="tab"
                                    aria-controls="nav-ula" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">Tingkat MDT Ula</span>
                                        </div>
                                    </div>
                                </div>
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-wustha-tab"
                                    data-toggle="tab" href="#nav-wustha" type="button" role="tab"
                                    aria-controls="nav-wustha" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">Tingkat MDT Wustha</span>
                                        </div>
                                    </div>
                                </div>
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-ulya-tab"
                                    data-toggle="tab" href="#nav-ulya" type="button" role="tab"
                                    aria-controls="nav-ulya" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">Tingkat MDT Ulya</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-content" id="nav-tabContent">
                            {{-- // Tab Ula --}}
                            <div class="tab-pane fade  container " id="nav-ula"
                                style="border: none; box-shadow: none; width: 100%;" role="tabpanel"
                                aria-labelledby="nav-ula-tab">
                                <div class="mt-4  mx-5 ">
                                    <div class="table-responsive border border-2 border-secondary" style="border-radius: 5px;">
                                        <span class="text-dark font-weight800 font-size-20">Tingkat MDT Ula</span>
                                        <table class="table table-borderless table-striped " id="ula">
                                            <thead class="text-light" style="background-color: #FFC159;">
                                                <tr>
                                                    <th style="border:0; width: 50px;" class="font-weight800 text-capitalize text-center">No.</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Mata Pelajaran</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Kitab Pelajaran</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_ula as $v)
                                                    <tr>
                                                        <td class="text-center font-weight800">{{ chr(64+ $loop->iteration) }}.</td>
                                                        <td class="font-weight800" colspan="2">{{ $v['kategori'] }}</td>
                                                    </tr>
                                                    @foreach ($v['data'] as $i)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td>{{ $i['mapel'] }}</td>
                                                        <td>{{ $i['kitab'] }}</td>
                                                    </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- // Tab Ula --}}
                            {{-- // Tab Wustha --}}
                            <div class="tab-pane fade  container " id="nav-wustha"
                                style="border: none; box-shadow: none;" role="tabpanel"
                                aria-labelledby="nav-wustha-tab">
                                <div class="mt-4  mx-5    ">
                                    <div class="table-responsive border border-2 border-secondary" style="border-radius: 5px;">
                                        <span class="text-dark font-weight800 font-size-20">Tingkat MDT Wustha</span>
                                        <table class="table table-borderless table-striped " id="wustha">
                                            <thead class="text-light" style="background-color: #FFC159;">
                                                <tr>
                                                    <th style="border:0; width: 50px;" class="font-weight800 text-capitalize text-center">No.</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Mata Pelajaran</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Kitab Pelajaran</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_ula as $v)
                                                    <tr>
                                                        <td class="text-center font-weight800">{{ chr(64+ $loop->iteration) }}.</td>
                                                        <td class="font-weight800" colspan="2">{{ $v['kategori'] }}</td>
                                                    </tr>
                                                    @foreach ($v['data'] as $i)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td>{{ $i['mapel'] }}</td>
                                                        <td>{{ $i['kitab'] }}</td>
                                                    </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- // Tab Wustha --}}
                            {{-- // Tab Ulya --}}
                            <div class="tab-pane fade  container " id="nav-ulya"
                                style="border: none; box-shadow: none;" role="tabpanel"
                                aria-labelledby="nav-ulya-tab">
                                <div class="mt-4  mx-5   ">
                                    <div class="table-responsive border border-2 border-secondary" style="border-radius: 5px;">
                                        <span class="text-dark font-weight800 font-size-20">Tingkat MDT Ulya</span>
                                        <table class="table table-borderless table-striped " id="ulya">
                                            <thead class="text-light" style="background-color: #FFC159;">
                                                <tr>
                                                    <th style="border:0; width: 50px;" class="font-weight800 text-capitalize text-center">No.</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Mata Pelajaran</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Kitab Pelajaran</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_ula as $v)
                                                    <tr>
                                                        <td class="text-center font-weight800">{{ chr(64+ $loop->iteration) }}.</td>
                                                        <td class="font-weight800" colspan="2">{{ $v['kategori'] }}</td>
                                                    </tr>
                                                    @foreach ($v['data'] as $i)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td>{{ $i['mapel'] }}</td>
                                                        <td>{{ $i['kitab'] }}</td>
                                                    </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- // Tab Ulya--}}
                        </div>
                        <div class="row">
                            <div class="col-12 my-3 ml-5">
                                <a href="{{ route('direktorat.daftar_lembaga_mdt') }}" class="btn btn-success icon-block" style="display:inline-block; text-align:center;"><i class="fa-solid fa-circle-arrow-left "></i> <span>Kembali</span></a>
                            </div>
                        </div>
                    @elseif (request()->routeIs('direktorat.detail_lembaga_lpq'))
                        <div class="d-flex justify-content-left mx-4 mt-5">
                            <div class="mx-4 nav nav-tabs" style=" " id="nav-tab" role="tablist">
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-tkq-tab"
                                    data-toggle="tab" href="#nav-tkq" type="button" role="tab"
                                    aria-controls="nav-tkq" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">Tingkat TKQ</span>
                                        </div>
                                    </div>
                                </div>
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-tpq-tab"
                                    data-toggle="tab" href="#nav-tpq" type="button" role="tab"
                                    aria-controls="nav-tpq" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">Tingkat TPQ</span>
                                        </div>
                                    </div>
                                </div>
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-tqa-tab"
                                    data-toggle="tab" href="#nav-tqa" type="button" role="tab"
                                    aria-controls="nav-tqa" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">Tingkat TQA</span>
                                        </div>
                                    </div>
                                </div>
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-rtq-tab"
                                    data-toggle="tab" href="#nav-rtq" type="button" role="tab"
                                    aria-controls="nav-rtq" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">Tingkat RTQ</span>
                                        </div>
                                    </div>
                                </div>
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-paud_q-tab"
                                    data-toggle="tab" href="#nav-paud_q" type="button" role="tab"
                                    aria-controls="nav-paud_q" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">Tingkat PAUD Q</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-content" id="nav-tabContent">
                            {{-- // Tab TKQ --}}
                            <div class="tab-pane fade  container " id="nav-tkq"
                                style="border: none; box-shadow: none; width: 100%;" role="tabpanel"
                                aria-labelledby="nav-tkq-tab">
                                <div class="mt-4  mx-5 ">
                                    <div class="table-responsive border border-2 border-secondary" style="border-radius: 5px;">
                                        <span class="text-dark font-weight800 font-size-20">Tingkat TKQ</span>
                                        <table class="table table-borderless table-striped " id="tkq">
                                            <thead class="text-light" style="background-color: #FFC159;">
                                                <tr>
                                                    <th style="border:0; width: 50px;" class="font-weight800 text-capitalize text-center">No.</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Mata Pelajaran</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Kitab Pelajaran</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data as $v)
                                                    <tr>
                                                        <td class="text-center font-weight800">{{ chr(64+ $loop->iteration) }}.</td>
                                                        <td class="font-weight800" colspan="2">{{ $v['kategori'] }}</td>
                                                    </tr>
                                                    @foreach ($v['data'] as $i)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td>{{ $i['mapel'] }}</td>
                                                        <td>{{ $i['kitab'] }}</td>
                                                    </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- // Tab TKQ --}}
                            {{-- // Tab TPQ --}}
                            <div class="tab-pane fade  container " id="nav-tpq"
                                style="border: none; box-shadow: none;" role="tabpanel"
                                aria-labelledby="nav-tpq-tab">
                                <div class="mt-4  mx-5    ">
                                    <div class="table-responsive border border-2 border-secondary" style="border-radius: 5px;">
                                        <span class="text-dark font-weight800 font-size-20">Tingkat TPQ</span>
                                        <table class="table table-borderless table-striped " id="tpq">
                                            <thead class="text-light" style="background-color: #FFC159;">
                                                <tr>
                                                    <th style="border:0; width: 50px;" class="font-weight800 text-capitalize text-center">No.</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Mata Pelajaran</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Kitab Pelajaran</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data as $v)
                                                    <tr>
                                                        <td class="text-center font-weight800">{{ chr(64+ $loop->iteration) }}.</td>
                                                        <td class="font-weight800" colspan="2">{{ $v['kategori'] }}</td>
                                                    </tr>
                                                    @foreach ($v['data'] as $i)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td>{{ $i['mapel'] }}</td>
                                                        <td>{{ $i['kitab'] }}</td>
                                                    </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- // Tab TPQ --}}
                            {{-- // Tab TQA --}}
                            <div class="tab-pane fade  container " id="nav-tqa"
                                style="border: none; box-shadow: none;" role="tabpanel"
                                aria-labelledby="nav-tqa-tab">
                                <div class="mt-4  mx-5   ">
                                    <div class="table-responsive border border-2 border-secondary" style="border-radius: 5px;">
                                        <span class="text-dark font-weight800 font-size-20">Tingkat TQA</span>
                                        <table class="table table-borderless table-striped " id="tqa">
                                            <thead class="text-light" style="background-color: #FFC159;">
                                                <tr>
                                                    <th style="border:0; width: 50px;" class="font-weight800 text-capitalize text-center">No.</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Mata Pelajaran</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Kitab Pelajaran</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data as $v)
                                                    <tr>
                                                        <td class="text-center font-weight800">{{ chr(64+ $loop->iteration) }}.</td>
                                                        <td class="font-weight800" colspan="2">{{ $v['kategori'] }}</td>
                                                    </tr>
                                                    @foreach ($v['data'] as $i)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td>{{ $i['mapel'] }}</td>
                                                        <td>{{ $i['kitab'] }}</td>
                                                    </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- // Tab TQA --}}
                            {{-- // Tab RTQ--}}
                            <div class="tab-pane fade  container " id="nav-rtq"
                                style="border: none; box-shadow: none;" role="tabpanel"
                                aria-labelledby="nav-rtq-tab">
                                <div class="mt-4  mx-5   ">
                                    <div class="table-responsive border border-2 border-secondary" style="border-radius: 5px;">
                                        <span class="text-dark font-weight800 font-size-20">Tingkat RTQ</span>
                                        <table class="table table-borderless table-striped " id="rtq">
                                            <thead class="text-light" style="background-color: #FFC159;">
                                                <tr>
                                                    <th style="border:0; width: 50px;" class="font-weight800 text-capitalize text-center">No.</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Mata Pelajaran</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Kitab Pelajaran</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data as $v)
                                                    <tr>
                                                        <td class="text-center font-weight800">{{ chr(64+ $loop->iteration) }}.</td>
                                                        <td class="font-weight800" colspan="2">{{ $v['kategori'] }}</td>
                                                    </tr>
                                                    @foreach ($v['data'] as $i)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td>{{ $i['mapel'] }}</td>
                                                        <td>{{ $i['kitab'] }}</td>
                                                    </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- // Tab RTQ--}}
                            {{-- // Tab PAUD Q --}}
                            <div class="tab-pane fade  container " id="nav-paud_q"
                                style="border: none; box-shadow: none;" role="tabpanel"
                                aria-labelledby="nav-paud_q-tab">
                                <div class="mt-4  mx-5   ">
                                    <div class="table-responsive border border-2 border-secondary" style="border-radius: 5px;">
                                        <span class="text-dark font-weight800 font-size-20">Tingkat PAUD Q</span>
                                        <table class="table table-borderless table-striped " id="paud_q">
                                            <thead class="text-light" style="background-color: #FFC159;">
                                                <tr>
                                                    <th style="border:0; width: 50px;" class="font-weight800 text-capitalize text-center">No.</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Mata Pelajaran</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Kitab Pelajaran</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data as $v)
                                                    <tr>
                                                        <td class="text-center font-weight800">{{ chr(64+ $loop->iteration) }}.</td>
                                                        <td class="font-weight800" colspan="2">{{ $v['kategori'] }}</td>
                                                    </tr>
                                                    @foreach ($v['data'] as $i)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td>{{ $i['mapel'] }}</td>
                                                        <td>{{ $i['kitab'] }}</td>
                                                    </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- // Tab PAUD Q--}}
                        </div>
                        <div class="row">
                            <div class="col-12 my-3 ml-5">
                                <a href="{{ route('direktorat.daftar_lembaga_lpq') }}" class="btn btn-success icon-block" style="display:inline-block; text-align:center;"><i class="fa-solid fa-circle-arrow-left "></i> <span>Kembali</span></a>
                            </div>
                        </div>
                    @elseif (request()->routeIs('direktorat.detail_lembaga_kesetaraan'))
                        <div class="d-flex justify-content-left mx-4 mt-5">
                            <div class="mx-4 nav nav-tabs" style=" " id="nav-tab" role="tablist">
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-ula-tab"
                                    data-toggle="tab" href="#nav-ula" type="button" role="tab"
                                    aria-controls="nav-ula" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">Tingkat Ula</span>
                                        </div>
                                    </div>
                                </div>
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-wustha-tab"
                                    data-toggle="tab" href="#nav-wustha" type="button" role="tab"
                                    aria-controls="nav-wustha" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">Tingkat Wustha</span>
                                        </div>
                                    </div>
                                </div>
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-ulya-tab"
                                    data-toggle="tab" href="#nav-ulya" type="button" role="tab"
                                    aria-controls="nav-ulya" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">Tingkat Ulya</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="tab-content" id="nav-tabContent">
                            {{-- // Tab Ula --}}
                            <div class="tab-pane fade  container " id="nav-ula"
                                style="border: none; box-shadow: none; width: 100%;" role="tabpanel"
                                aria-labelledby="nav-ula-tab">
                                <div class="mt-4  mx-5 ">
                                    <div class="table-responsive border border-2 border-secondary" style="border-radius: 5px;">
                                        <span class="text-dark font-weight800 font-size-20">Tingkat Ula</span>
                                        <table class="table table-borderless table-striped " id="ula">
                                            <thead class="text-light" style="background-color: #FFC159;">
                                                <tr>
                                                    <th style="border:0; width: 50px;" class="font-weight800 text-capitalize text-center">No.</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Mata Pelajaran</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Kitab Pelajaran</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_ula as $v)
                                                    <tr>
                                                        <td class="text-center font-weight800">{{ chr(64+ $loop->iteration) }}.</td>
                                                        <td class="font-weight800" colspan="2">{{ $v['kategori'] }}</td>
                                                    </tr>
                                                    @foreach ($v['data'] as $i)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td>{{ $i['mapel'] }}</td>
                                                        <td>{{ $i['kitab'] }}</td>
                                                    </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- // Tab Ula --}}
                            {{-- // Tab Wustha --}}
                            <div class="tab-pane fade  container " id="nav-wustha"
                                style="border: none; box-shadow: none;" role="tabpanel"
                                aria-labelledby="nav-wustha-tab">
                                <div class="mt-4  mx-5    ">
                                    <div class="table-responsive border border-2 border-secondary" style="border-radius: 5px;">
                                        <span class="text-dark font-weight800 font-size-20">Tingkat Wustha</span>
                                        <table class="table table-borderless table-striped " id="wustha">
                                            <thead class="text-light" style="background-color: #FFC159;">
                                                <tr>
                                                    <th style="border:0; width: 50px;" class="font-weight800 text-capitalize text-center">No.</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Mata Pelajaran</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Kitab Pelajaran</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_ula as $v)
                                                    <tr>
                                                        <td class="text-center font-weight800">{{ chr(64+ $loop->iteration) }}.</td>
                                                        <td class="font-weight800" colspan="2">{{ $v['kategori'] }}</td>
                                                    </tr>
                                                    @foreach ($v['data'] as $i)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td>{{ $i['mapel'] }}</td>
                                                        <td>{{ $i['kitab'] }}</td>
                                                    </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- // Tab Wustha --}}
                            {{-- // Tab Ulya --}}
                            <div class="tab-pane fade  container " id="nav-ulya"
                                style="border: none; box-shadow: none;" role="tabpanel"
                                aria-labelledby="nav-ulya-tab">
                                <div class="mt-4  mx-5   ">
                                    <div class="table-responsive border border-2 border-secondary" style="border-radius: 5px;">
                                        <span class="text-dark font-weight800 font-size-20">Tingkat Ulya</span>
                                        <table class="table table-borderless table-striped " id="ulya">
                                            <thead class="text-light" style="background-color: #FFC159;">
                                                <tr>
                                                    <th style="border:0; width: 50px;" class="font-weight800 text-capitalize text-center">No.</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Mata Pelajaran</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Kitab Pelajaran</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_ula as $v)
                                                    <tr>
                                                        <td class="text-center font-weight800">{{ chr(64+ $loop->iteration) }}.</td>
                                                        <td class="font-weight800" colspan="2">{{ $v['kategori'] }}</td>
                                                    </tr>
                                                    @foreach ($v['data'] as $i)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td>{{ $i['mapel'] }}</td>
                                                        <td>{{ $i['kitab'] }}</td>
                                                    </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- // Tab Ulya--}}
                        </div>
                        <div class="row">
                            <div class="col-12 my-3 ml-5">
                                <a href="{{ route('direktorat.daftar_lembaga_kesetaraan') }}" class="btn btn-success icon-block" style="display:inline-block; text-align:center;"><i class="fa-solid fa-circle-arrow-left "></i> <span>Kembali</span></a>
                            </div>
                        </div>
                        @elseif (request()->routeIs('direktorat.detail_lembaga_mahadaly'))
                        <div class="d-flex justify-content-left mx-4 mt-5">
                            <div class="container " id="nav-ula"
                                style="border: none; box-shadow: none; width: 100%;">
                                <div class="mt-4  mx-5 ">
                                    <div class="table-responsive border border-2 border-secondary" style="border-radius: 5px;">
                                        <span class="text-dark font-weight800 font-size-20">Program Sarjana</span>
                                        <table class="table table-borderless table-striped " id="mahadaly">
                                            <thead class="text-light" style="background-color: #FFC159;">
                                                <tr>
                                                    <th style="border:0; width: 50px;" class="font-weight800 text-capitalize text-center">No.</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Mata Pelajaran</th>
                                                    <th style="border:0;" class="font-weight800 text-capitalize">Kitab Pelajaran</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data as $v)
                                                    <tr>
                                                        <td class="text-center font-weight800">{{ chr(64+ $loop->iteration) }}.</td>
                                                        <td class="font-weight800" colspan="2">{{ $v['kategori'] }}</td>
                                                    </tr>
                                                    @foreach ($v['data'] as $i)
                                                    <tr>
                                                        <td class="text-center">{{ $loop->iteration }}.</td>
                                                        <td>{{ $i['mapel'] }}</td>
                                                        <td>{{ $i['kitab'] }}</td>
                                                    </tr>
                                                    @endforeach
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            {{-- // Tab --}}
                        </div>
                        <div class="row">
                            <div class="col-12 my-3 ml-5">
                                <a href="{{ route('direktorat.daftar_lembaga_mahadaly') }}" class="btn btn-success icon-block" style="display:inline-block; text-align:center;"><i class="fa-solid fa-circle-arrow-left "></i> <span>Kembali</span></a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highcharts/10.1.0/highcharts.js"
        integrity="sha512-8mNMOCKB2dbqlbvEAC4C4aMIioDavSLzEHF4P/A+V8ODWoaRnBz4zar7CGM8o1teyAV1sI7n6NhMLfgNZThWIA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
@endpush
