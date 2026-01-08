@extends('layouts.direktorat')

@push('css')
@endpush
@section('content')
{{-- map --}}
<div id="container-map">

</div>
{{-- map --}}
    <div class="d-flex justify-content-center mb-5" style="z-index: 10; position: relative; margin-top: 60px;">
        <div class="rounded-3 shadow p-3 mb-5 bg-body rounded-3"
            style=" margin-top: -80px; width: 90%; height: 310px; background-color: rgb(255, 255, 255);">
            <div class="mx-5  justify-content-center">
                <span>
                    <h4 class=" mb-5 mt-2 text-dark fw-bold">Lembaga PD Pontren</h4>
                </span>
                <div class="row mx-1">
                    <div class="nav nav-tabs" style="border: none;" id="nav-tab" role="tablist">
                        <a class="mb-4 col-3 nav-link text-dark" id="nav-pesantren-tab" data-bs-toggle="tab"
                            data-bs-target="#nav-pesantren" type="button" role="tab" aria-controls="nav-pesantren"
                            aria-selected="true" style="text-decoration: none; ">
                            <div class="row">
                                <div class="d-flex justify-content-center col-4 rounded-3"
                                    style="background-color: rgba(127, 255, 212, 0.235)">
                                    <span class="mt-2">
                                        <img src="{{ asset('asset_direktorat/icons/mosque.png') }}" alt="" srcset="">
                                        {{-- <h1 style="color: rgba(0, 128, 0, 0.600);">P</h1> --}}
                                    </span>
                                </div>
                                <div class="col-8">
                                    <div class="col-12">
                                        <span class="fw-bold fs-3">171241</span>
                                    </div>
                                    <div class="col-12" style="margin-top: -10px;">
                                        <span class="text-muted fw-normal">Pesantren</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <a class="mb-4 col-3 nav-link text-dark text-decoration-none" id="nav-pdf-tab" data-bs-toggle="tab"
                            data-bs-target="#nav-pdf" type="button" role="tab" aria-controls="nav-pdf"
                            aria-selected="false">
                            <div class="row">
                                <div class="d-flex justify-content-center col-4 rounded-3"
                                    style="background-color: rgba(255, 95, 220, 0.416)">
                                    <span class="mt-2">
                                        <img src="{{ asset('asset_direktorat/icons/pdf.png') }}" alt="" srcset="">
                                        {{-- <h1 style="color: rgba(128, 0, 128, 0.600);">P</h1> --}}
                                    </span>
                                </div>
                                <div class="col-8">
                                    <div class="col-12">
                                        <span class="fw-bold fs-3">171241</span>
                                    </div>
                                    <div class="col-12" style="margin-top: -10px;">
                                        <span class="text-muted fw-normal">PDF</span>
                                    </div>
                                </div>
                            </div>
                        </a>

                        <a class="mb-4 col-3 nav-link text-dark text-decoration-none" id="nav-spm-tab" data-bs-toggle="tab"
                            data-bs-target="#nav-spm" type="button" role="tab" aria-controls="nav-spm"
                            aria-selected="false">
                            <div class="row">
                                <div class="d-flex justify-content-center col-4 rounded-3"
                                    style="background-color: rgba(255, 188, 95, 0.416)">
                                    <span class="mt-2">
                                        <img src="{{ asset('asset_direktorat/icons/book.png') }}" alt="" srcset="">
                                        {{-- <h1 style="color: rgba(255, 217, 0, 0.600);">S</h1> --}}
                                    </span>
                                </div>
                                <div class="col-8">
                                    <div class="col-12">
                                        <span class="fw-bold fs-3">171241</span>
                                    </div>
                                    <div class="col-12" style="margin-top: -10px;">
                                        <span class="text-muted fw-normal">SPM</span>
                                    </div>
                                </div>
                            </div>
                        </a>

                        <a class="mb-4 col-3 nav-link text-dark text-decoration-none" id="nav-mahadaly-tab"
                            data-bs-toggle="tab" data-bs-target="#nav-mahadaly" type="button" role="tab"
                            aria-controls="nav-mahadaly" aria-selected="false">
                            <div class="row">
                                <div class="d-flex justify-content-center col-4 rounded-3"
                                    style="background-color: rgba(95, 199, 255, 0.237)">
                                    <span class="mt-2">
                                        <img src="{{ asset('asset_direktorat/icons/quran(2).png') }}" alt="" srcset="">
                                        {{-- <h1 style="color: rgba(0, 0, 255, 0.600);">M</h1> --}}
                                    </span>
                                </div>
                                <div class="col-8">
                                    <div class="col-12">
                                        <span class="fw-bold fs-3">171241</span>
                                    </div>
                                    <div class="col-12" style="margin-top: -10px;">
                                        <span class="text-muted fw-normal">Ma'had Aly</span>
                                    </div>
                                </div>
                            </div>
                        </a>

                        <a class="mb-4 col-3 nav-link text-dark text-decoration-none" id="nav-tpq-tab" data-bs-toggle="tab"
                            data-bs-target="#nav-tpq" type="button" role="tab" aria-controls="nav-tpq"
                            aria-selected="false">
                            <div class="row">
                                <div class="d-flex justify-content-center col-4 rounded-3"
                                    style="background-color: rgba(255, 151, 95, 0.237)">
                                    <span class="mt-2">
                                        <img src="{{ asset('asset_direktorat/icons/quran(1).png') }}" alt="" srcset="">
                                        {{-- <h1 style="color: rgba(255, 166, 0, 0.600);">T</h1> --}}
                                    </span>
                                </div>
                                <div class="col-8">
                                    <div class="col-12">
                                        <span class="fw-bold fs-3">171241</span>
                                    </div>
                                    <div class="col-12" style="margin-top: -10px;">
                                        <span class="text-muted fw-normal">TPQ</span>
                                    </div>
                                </div>
                            </div>
                        </a>

                        <a class="mb-4 col-3 nav-link text-dark text-decoration-none" id="nav-mdt-tab" data-bs-toggle="tab"
                            data-bs-target="#nav-mdt" type="button" role="tab" aria-controls="nav-mdt"
                            aria-selected="false">
                            <div class="row">
                                <div class="d-flex justify-content-center col-4 rounded-3"
                                    style="background-color: rgba(95, 199, 255, 0.237)">
                                    <span class="mt-2">
                                        <img src="{{ asset('asset_direktorat/icons/school1.png') }}" alt="" srcset="">
                                        {{-- <h1 style="color: rgba(0, 0, 255, 0.600);">M</h1> --}}
                                    </span>
                                </div>
                                <div class="col-8">
                                    <div class="col-12">
                                        <span class="fw-bold fs-3">171241</span>
                                    </div>
                                    <div class="col-12" style="margin-top: -10px;">
                                        <span class="text-muted fw-normal">MDT</span>
                                    </div>
                                </div>
                            </div>
                        </a>

                        <a class="mb-4 col-3 nav-link text-dark text-decoration-none" id="nav-kesetaraan-tab"
                            data-bs-toggle="tab" data-bs-target="#nav-kesetaraan" type="button" role="tab"
                            aria-controls="nav-kesetaraan" aria-selected="false">
                            <div class="row">
                                <div class="d-flex justify-content-center col-4 rounded-3"
                                    style="background-color: rgba(255, 95, 95, 0.416)">
                                    <span class="mt-1">
                                        <img src="{{ asset('asset_direktorat/icons/equality.png') }}" alt="" srcset="">
                                        {{-- <h1 style="color: rgba(255, 0, 0, 0.600);">K</h1> --}}
                                    </span>
                                </div>
                                <div class="col-8">
                                    <div class="col-12">
                                        <span class="fw-bold fs-3">171241</span>
                                    </div>
                                    <div class="col-12" style="margin-top: -10px;">
                                        <span class="text-muted fw-normal">Kesetaraan</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="">
        <div class="container" >
               
            <div class="row">
                {{-- Nav tab Content --}}
                <div class="tab-content col-12" id="nav-tabContent">
                   
                    {{-- // Tab Pesantren --}}
                    <div class="tab-pane fade  container  " id="nav-pesantren" role="tabpanel"
                        aria-labelledby="nav-pesantren-tab">
                        <div class="col-12">
                            <div class="row  mb-3">
                                <div class="col-4">
                                    <div class="input-group ">
                                        <input type="text" class="form-control" style="border-right: none;" placeholder="Cari.....">
                                        <span class="input-group-text bg-light" style="border-left: none;" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                                      </div>
                                </div>
                                <div class="col-5">
                                    <span class="text-center">
                                        <h3 class="text-dark fw-bolder ">Pesantren</h3>
                                    </span>
                                </div>
                                <div class="col-3 text-end">
                                    <span class="">
                                        <button class="text-light fw-bolder btn btn-md btn-warning rounded-3">Download</button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row gx-3">
                            <div class="col-3 ">
                                <div class="p-1  mt-1 rounded-3 border">
                                    <div class="col-12 p-2">
                                        <a class="text-dark fw-bolder text-decoration-none" data-bs-toggle="collapse"
                                            href="#collapseExampleJumlahSantri" role="button" aria-expanded="false"
                                            aria-controls="collapseExampleJumlahSantri">
                                            Jumlah Santri
                                        </a>
                                        <div class="collapse mt-4" id="collapseExampleJumlahSantri">
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" style="background-color: rgb(222, 224, 226)">
                                                    <i class="fa-solid fa-angle-right"></i> 500
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                    <i class="fa-solid fa-angle-right"></i> 1000
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                    <i class="fa-solid fa-angle-right"></i> 1500
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-1  mt-1 rounded-3 border">
                                    <div class="col-12 p-2">
                                        <a class="text-dark fw-bolder text-decoration-none" data-bs-toggle="collapse"
                                            href="#collapseExampleJumlahAsatidz" role="button" aria-expanded="false"
                                            aria-controls="collapseExampleJumlahAsatidz">
                                            Jumlah Asatidz
                                        </a>
                                        <div class="collapse mt-4" id="collapseExampleJumlahAsatidz">
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" style="background-color: rgb(222, 224, 226)">
                                                    <i class="fa-solid fa-angle-right"></i> 500
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                    <i class="fa-solid fa-angle-right"></i> 1000
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                    <i class="fa-solid fa-angle-right"></i> 1500
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-1  mt-1 rounded-3 border">
                                    <div class="col-12 p-2">
                                        <a class="text-dark fw-bolder text-decoration-none" data-bs-toggle="collapse"
                                            href="#collapseExamplePotensiUnggulan" role="button" aria-expanded="false"
                                            aria-controls="collapseExamplePotensiUnggulan">
                                            Potensi Unggulan
                                        </a>
                                        <div class="collapse mt-4" id="collapseExamplePotensiUnggulan">
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" style="background-color: rgb(222, 224, 226)">
                                                     Maritim & Perikanan
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                     Pertanian (Agribisnis)
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Vokasional
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Koperasi, UKM & Ekonomi Syaria
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Teknologi
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Pusat Kesehatan Pesantren
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Olahraga
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Seni Budaya
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-9  overflow-auto" >
                                <div class="  mt-1" style="width: 1500px; ">
                                    <div class="col-12 ">
                                        <table class="table table-borderless" style="width: 1500px; ">
                                            <thead class="bg-success text-light fw-light text-center">
                                                <tr>
                                                    <th rowspan="2" class=" border-end border-white" >No</th>
                                                    <th colspan="4">Jumlah Lembaga</th>
                                                    <th colspan="3">Jumlah Santri</th>
                                                    <th colspan="6">Pendidikan Pesantren Ustad</th>
                                                </tr>
                                                <tr>
                                                    {{-- <th colspan="2">NO</th> --}}
                                                    <th >Provinsi</th>
                                                    <th style="background-color: #29CC6D">Kitab</th>
                                                    <th style="background-color: #29CC6D">Kitab dan SatPen</th>
                                                    <th style="background-color: #29CC6D">Total</th>
                                                    <th style="background-color: #2DE179">Mukim</th>
                                                    <th style="background-color: #2DE179">Tidak Mukim</th>
                                                    <th style="background-color: #2DE179">Total</th>
                                                    <th style="background-color: #29CC6D">Tidak Pernah</th>
                                                    <th style="background-color: #29CC6D"><1 </th>
                                                    <th style="background-color: #29CC6D">1 s/d 3</th>
                                                    <th style="background-color: #29CC6D">4 s/d 5</th>
                                                    <th style="background-color: #29CC6D">5</th>
                                                    <th style="background-color: #29CC6D">Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">1</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Aceh</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">2</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Sumatera Utara</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">3</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Sumatera Barat</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">4</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Riau</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">5</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Jambi</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">6</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Sumatera Selatan</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">7</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Bengkulu</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">8</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Lampung</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">9</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Bangka Belitung</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                 <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">10</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Kepulauan Riau</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">11</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">DKI Jakarta</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">12</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Jawa Barat</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 justify-content-end">
                                <div class="mt-3">
                                    <ul class="d-flex justify-content-end text-decoration-none">
                                        <li class=" mx-1 px-3 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">Back</a></li>
                                        <li class=" mx-1 px-2 p-2 rounded-1  bg-primary " style="list-style-type: none;  "><a class="text-light text-decoration-none" href="">1</a></li>
                                        <li class=" mx-1 px-2 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">2</a></li>
                                        <li class=" mx-1 px-2 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">3</a></li>
                                        <li class=" mx-1 px-3 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">Next</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- // Tab Pesantren --}}
                    {{-- // Tab PDF --}}
                    <div class="tab-pane fade " id="nav-pdf" role="tabpanel" aria-labelledby="nav-pdf-tab">
                        <div class="col-12">
                            <div class="row  mb-3">
                                <div class="col-4">
                                    <div class="input-group ">
                                        <input type="text" class="form-control" style="border-right: none;" placeholder="Cari.....">
                                        <span class="input-group-text bg-light" style="border-left: none;" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                                      </div>
                                </div>
                                <div class="col-5">
                                    <span class="text-center">
                                        <h3 class="text-dark fw-bolder ">PDF</h3>
                                    </span>
                                </div>
                                <div class="col-3 text-end">
                                    <span class="">
                                        <button class="text-light fw-bolder btn btn-md btn-warning rounded-3">Download</button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row gx-3">
                            <div class="col-3 ">
                                <div class="p-1  mt-1 rounded-3 border">
                                    <div class="col-12 p-2">
                                        <a class="text-dark fw-bolder text-decoration-none" data-bs-toggle="collapse"
                                            href="#collapseExampleJumlahSantri" role="button" aria-expanded="false"
                                            aria-controls="collapseExampleJumlahSantri">
                                            Jumlah Santri
                                        </a>
                                        <div class="collapse mt-4" id="collapseExampleJumlahSantri">
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" style="background-color: rgb(222, 224, 226)">
                                                    <i class="fa-solid fa-angle-right"></i> 500
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                    <i class="fa-solid fa-angle-right"></i> 1000
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                    <i class="fa-solid fa-angle-right"></i> 1500
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-1  mt-1 rounded-3 border">
                                    <div class="col-12 p-2">
                                        <a class="text-dark fw-bolder text-decoration-none" data-bs-toggle="collapse"
                                            href="#collapseExampleJumlahAsatidz" role="button" aria-expanded="false"
                                            aria-controls="collapseExampleJumlahAsatidz">
                                            Jumlah Asatidz
                                        </a>
                                        <div class="collapse mt-4" id="collapseExampleJumlahAsatidz">
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" style="background-color: rgb(222, 224, 226)">
                                                    <i class="fa-solid fa-angle-right"></i> 500
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                    <i class="fa-solid fa-angle-right"></i> 1000
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                    <i class="fa-solid fa-angle-right"></i> 1500
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-1  mt-1 rounded-3 border">
                                    <div class="col-12 p-2">
                                        <a class="text-dark fw-bolder text-decoration-none" data-bs-toggle="collapse"
                                            href="#collapseExamplePotensiUnggulan" role="button" aria-expanded="false"
                                            aria-controls="collapseExamplePotensiUnggulan">
                                            Potensi Unggulan
                                        </a>
                                        <div class="collapse mt-4" id="collapseExamplePotensiUnggulan">
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" style="background-color: rgb(222, 224, 226)">
                                                     Maritim & Perikanan
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                     Pertanian (Agribisnis)
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Vokasional
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Koperasi, UKM & Ekonomi Syaria
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Teknologi
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Pusat Kesehatan Pesantren
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Olahraga
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Seni Budaya
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-9  overflow-auto" >
                                <div class="  mt-1" style="width: 1500px; ">
                                    <div class="col-12 ">
                                        <table class="table table-borderless" style="width: 1500px; ">
                                            <thead class="bg-success text-light fw-light text-center">
                                                <tr>
                                                    <th rowspan="2" class=" border-end border-white">No</th>
                                                    <th colspan="4">Jumlah Lembaga</th>
                                                    <th colspan="3">Jumlah Santri</th>
                                                    <th colspan="6">Pendidikan Pesantren Ustad</th>
                                                </tr>
                                                <tr>
                                                    {{-- <th colspan="2">NO</th> --}}
                                                    <th >Provinsi</th>
                                                   <th style="background-color: #29CC6D">Kitab</th>
                                                    <th style="background-color: #29CC6D">Kitab dan SatPen</th>
                                                    <th style="background-color: #29CC6D">Total</th>
                                                    <th style="background-color: #2DE179">Mukim</th>
                                                    <th style="background-color: #2DE179">Tidak Mukim</th>
                                                    <th style="background-color: #2DE179">Total</th>
                                                    <th style="background-color: #29CC6D">Tidak Pernah</th>
                                                    <th style="background-color: #29CC6D"><1 </th>
                                                    <th style="background-color: #29CC6D">1 s/d 3</th>
                                                    <th style="background-color: #29CC6D">4 s/d 5</th>
                                                    <th style="background-color: #29CC6D">5</th>
                                                    <th style="background-color: #29CC6D">Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">1</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Aceh</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">2</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Sumatera Utara</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">3</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Sumatera Barat</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">4</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Riau</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">5</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Jambi</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">6</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Sumatera Selatan</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">7</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Bengkulu</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">8</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Lampung</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">9</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Bangka Belitung</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                 <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">10</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Kepulauan Riau</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">11</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">DKI Jakarta</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">12</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Jawa Barat</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 justify-content-end">
                                <div class="mt-3">
                                    <ul class="d-flex justify-content-end text-decoration-none">
                                        <li class=" mx-1 px-3 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">Back</a></li>
                                        <li class=" mx-1 px-2 p-2 rounded-1  bg-primary " style="list-style-type: none;  "><a class="text-light text-decoration-none" href="">1</a></li>
                                        <li class=" mx-1 px-2 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">2</a></li>
                                        <li class=" mx-1 px-2 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">3</a></li>
                                        <li class=" mx-1 px-3 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">Next</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- // Tab PDF --}}
                    {{-- // Tab SPM --}}
                    <div class="tab-pane fade " id="nav-spm" role="tabpanel" aria-labelledby="nav-spm-tab">
                        <div class="col-12">
                            <div class="row  mb-3">
                                <div class="col-4">
                                    <div class="input-group ">
                                        <input type="text" class="form-control" style="border-right: none;" placeholder="Cari.....">
                                        <span class="input-group-text bg-light" style="border-left: none;" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                                      </div>
                                </div>
                                <div class="col-5">
                                    <span class="text-center">
                                        <h3 class="text-dark fw-bolder ">SPM</h3>
                                    </span>
                                </div>
                                <div class="col-3 text-end">
                                    <span class="">
                                        <button class="text-light fw-bolder btn btn-md btn-warning rounded-3">Download</button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row gx-3">
                            <div class="col-3 ">
                                <div class="p-1  mt-1 rounded-3 border">
                                    <div class="col-12 p-2">
                                        <a class="text-dark fw-bolder text-decoration-none" data-bs-toggle="collapse"
                                            href="#collapseExampleJumlahSantri" role="button" aria-expanded="false"
                                            aria-controls="collapseExampleJumlahSantri">
                                            Jumlah Santri
                                        </a>
                                        <div class="collapse mt-4" id="collapseExampleJumlahSantri">
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" style="background-color: rgb(222, 224, 226)">
                                                    <i class="fa-solid fa-angle-right"></i> 500
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                    <i class="fa-solid fa-angle-right"></i> 1000
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                    <i class="fa-solid fa-angle-right"></i> 1500
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-1  mt-1 rounded-3 border">
                                    <div class="col-12 p-2">
                                        <a class="text-dark fw-bolder text-decoration-none" data-bs-toggle="collapse"
                                            href="#collapseExampleJumlahAsatidz" role="button" aria-expanded="false"
                                            aria-controls="collapseExampleJumlahAsatidz">
                                            Jumlah Asatidz
                                        </a>
                                        <div class="collapse mt-4" id="collapseExampleJumlahAsatidz">
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" style="background-color: rgb(222, 224, 226)">
                                                    <i class="fa-solid fa-angle-right"></i> 500
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                    <i class="fa-solid fa-angle-right"></i> 1000
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                    <i class="fa-solid fa-angle-right"></i> 1500
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-1  mt-1 rounded-3 border">
                                    <div class="col-12 p-2">
                                        <a class="text-dark fw-bolder text-decoration-none" data-bs-toggle="collapse"
                                            href="#collapseExamplePotensiUnggulan" role="button" aria-expanded="false"
                                            aria-controls="collapseExamplePotensiUnggulan">
                                            Potensi Unggulan
                                        </a>
                                        <div class="collapse mt-4" id="collapseExamplePotensiUnggulan">
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" style="background-color: rgb(222, 224, 226)">
                                                     Maritim & Perikanan
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                     Pertanian (Agribisnis)
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Vokasional
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Koperasi, UKM & Ekonomi Syaria
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Teknologi
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Pusat Kesehatan Pesantren
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Olahraga
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Seni Budaya
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-9  overflow-auto" >
                                <div class="  mt-1" style="width: 1500px; ">
                                    <div class="col-12 ">
                                        <table class="table table-borderless" style="width: 1500px; ">
                                            <thead class="bg-success text-light fw-light text-center">
                                                <tr>
                                                    <th rowspan="2" class=" border-end border-white">No</th>
                                                    <th colspan="4">Jumlah Lembaga</th>
                                                    <th colspan="3">Jumlah Santri</th>
                                                    <th colspan="6">Pendidikan Pesantren Ustad</th>
                                                </tr>
                                                <tr>
                                                    {{-- <th colspan="2">NO</th> --}}
                                                    <th >Provinsi</th>
                                                   <th style="background-color: #29CC6D">Kitab</th>
                                                    <th style="background-color: #29CC6D">Kitab dan SatPen</th>
                                                    <th style="background-color: #29CC6D">Total</th>
                                                    <th style="background-color: #2DE179">Mukim</th>
                                                    <th style="background-color: #2DE179">Tidak Mukim</th>
                                                    <th style="background-color: #2DE179">Total</th>
                                                    <th style="background-color: #29CC6D">Tidak Pernah</th>
                                                    <th style="background-color: #29CC6D"><1 </th>
                                                    <th style="background-color: #29CC6D">1 s/d 3</th>
                                                    <th style="background-color: #29CC6D">4 s/d 5</th>
                                                    <th style="background-color: #29CC6D">5</th>
                                                    <th style="background-color: #29CC6D">Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">1</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Aceh</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">2</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Sumatera Utara</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">3</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Sumatera Barat</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">4</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Riau</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">5</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Jambi</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">6</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Sumatera Selatan</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">7</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Bengkulu</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">8</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Lampung</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">9</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Bangka Belitung</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                 <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">10</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Kepulauan Riau</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">11</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">DKI Jakarta</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">12</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Jawa Barat</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 justify-content-end">
                                <div class="mt-3">
                                    <ul class="d-flex justify-content-end text-decoration-none">
                                        <li class=" mx-1 px-3 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">Back</a></li>
                                        <li class=" mx-1 px-2 p-2 rounded-1  bg-primary " style="list-style-type: none;  "><a class="text-light text-decoration-none" href="">1</a></li>
                                        <li class=" mx-1 px-2 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">2</a></li>
                                        <li class=" mx-1 px-2 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">3</a></li>
                                        <li class=" mx-1 px-3 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">Next</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- // Tab SPM --}}
                    {{-- // Tab Ma'hadaly --}}
                    <div class="tab-pane fade " id="nav-mahadaly" role="tabpanel"aria-labelledby="nav-mahadaly-tab">
                        <div class="col-12">
                            <div class="row  mb-3">
                                <div class="col-4">
                                    <div class="input-group ">
                                        <input type="text" class="form-control" style="border-right: none;" placeholder="Cari.....">
                                        <span class="input-group-text bg-light" style="border-left: none;" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                                      </div>
                                </div>
                                <div class="col-5">
                                    <span class="text-center">
                                        <h3 class="text-dark fw-bolder ">Ma'Had Aly</h3>
                                    </span>
                                </div>
                                <div class="col-3 text-end">
                                    <span class="">
                                        <button class="text-light fw-bolder btn btn-md btn-warning rounded-3">Download</button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row gx-3">
                            <div class="col-3 ">
                                <div class="p-1  mt-1 rounded-3 border">
                                    <div class="col-12 p-2">
                                        <a class="text-dark fw-bolder text-decoration-none" data-bs-toggle="collapse"
                                            href="#collapseExampleJumlahSantri" role="button" aria-expanded="false"
                                            aria-controls="collapseExampleJumlahSantri">
                                            Jumlah Santri
                                        </a>
                                        <div class="collapse mt-4" id="collapseExampleJumlahSantri">
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" style="background-color: rgb(222, 224, 226)">
                                                    <i class="fa-solid fa-angle-right"></i> 500
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                    <i class="fa-solid fa-angle-right"></i> 1000
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                    <i class="fa-solid fa-angle-right"></i> 1500
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-1  mt-1 rounded-3 border">
                                    <div class="col-12 p-2">
                                        <a class="text-dark fw-bolder text-decoration-none" data-bs-toggle="collapse"
                                            href="#collapseExampleJumlahAsatidz" role="button" aria-expanded="false"
                                            aria-controls="collapseExampleJumlahAsatidz">
                                            Jumlah Asatidz
                                        </a>
                                        <div class="collapse mt-4" id="collapseExampleJumlahAsatidz">
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" style="background-color: rgb(222, 224, 226)">
                                                    <i class="fa-solid fa-angle-right"></i> 500
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                    <i class="fa-solid fa-angle-right"></i> 1000
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                    <i class="fa-solid fa-angle-right"></i> 1500
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-1  mt-1 rounded-3 border">
                                    <div class="col-12 p-2">
                                        <a class="text-dark fw-bolder text-decoration-none" data-bs-toggle="collapse"
                                            href="#collapseExamplePotensiUnggulan" role="button" aria-expanded="false"
                                            aria-controls="collapseExamplePotensiUnggulan">
                                            Potensi Unggulan
                                        </a>
                                        <div class="collapse mt-4" id="collapseExamplePotensiUnggulan">
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" style="background-color: rgb(222, 224, 226)">
                                                     Maritim & Perikanan
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                     Pertanian (Agribisnis)
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Vokasional
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Koperasi, UKM & Ekonomi Syaria
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Teknologi
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Pusat Kesehatan Pesantren
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Olahraga
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Seni Budaya
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-9  overflow-auto" >
                                <div class="  mt-1" style="width: 1500px; ">
                                    <div class="col-12 ">
                                        <table class="table table-borderless" style="width: 1500px; ">
                                            <thead class="bg-success text-light fw-light text-center">
                                                <tr>
                                                    <th rowspan="2" class=" border-end border-white">No</th>
                                                    <th colspan="4">Jumlah Lembaga</th>
                                                    <th colspan="3">Jumlah Santri</th>
                                                    <th colspan="6">Pendidikan Pesantren Ustad</th>
                                                </tr>
                                                <tr>
                                                    {{-- <th colspan="2">NO</th> --}}
                                                    <th >Provinsi</th>
                                                   <th style="background-color: #29CC6D">Kitab</th>
                                                    <th style="background-color: #29CC6D">Kitab dan SatPen</th>
                                                    <th style="background-color: #29CC6D">Total</th>
                                                    <th style="background-color: #2DE179">Mukim</th>
                                                    <th style="background-color: #2DE179">Tidak Mukim</th>
                                                    <th style="background-color: #2DE179">Total</th>
                                                    <th style="background-color: #29CC6D">Tidak Pernah</th>
                                                    <th style="background-color: #29CC6D"><1 </th>
                                                    <th style="background-color: #29CC6D">1 s/d 3</th>
                                                    <th style="background-color: #29CC6D">4 s/d 5</th>
                                                    <th style="background-color: #29CC6D">5</th>
                                                    <th style="background-color: #29CC6D">Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">1</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Aceh</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">2</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Sumatera Utara</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">3</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Sumatera Barat</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">4</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Riau</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">5</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Jambi</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">6</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Sumatera Selatan</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">7</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Bengkulu</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">8</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Lampung</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">9</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Bangka Belitung</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                 <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">10</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Kepulauan Riau</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">11</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">DKI Jakarta</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">12</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Jawa Barat</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 justify-content-end">
                                <div class="mt-3">
                                    <ul class="d-flex justify-content-end text-decoration-none">
                                        <li class=" mx-1 px-3 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">Back</a></li>
                                        <li class=" mx-1 px-2 p-2 rounded-1  bg-primary " style="list-style-type: none;  "><a class="text-light text-decoration-none" href="">1</a></li>
                                        <li class=" mx-1 px-2 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">2</a></li>
                                        <li class=" mx-1 px-2 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">3</a></li>
                                        <li class=" mx-1 px-3 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">Next</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- // Tab Ma'hadaly --}}
                    {{-- // Tab TPQ --}}
                    <div class="tab-pane fade " id="nav-tpq" role="tabpanel" aria-labelledby="nav-tpq-tab">
                        <div class="col-12">
                            <div class="row  mb-3">
                                <div class="col-4">
                                    <div class="input-group ">
                                        <input type="text" class="form-control" style="border-right: none;" placeholder="Cari.....">
                                        <span class="input-group-text bg-light" style="border-left: none;" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                                      </div>
                                </div>
                                <div class="col-5">
                                    <span class="text-center">
                                        <h3 class="text-dark fw-bolder ">TPQ</h3>
                                    </span>
                                </div>
                                <div class="col-3 text-end">
                                    <span class="">
                                        <button class="text-light fw-bolder btn btn-md btn-warning rounded-3">Download</button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row gx-3">
                            <div class="col-3 ">
                                <div class="p-1  mt-1 rounded-3 border">
                                    <div class="col-12 p-2">
                                        <a class="text-dark fw-bolder text-decoration-none" data-bs-toggle="collapse"
                                            href="#collapseExampleJumlahSantri" role="button" aria-expanded="false"
                                            aria-controls="collapseExampleJumlahSantri">
                                            Jumlah Santri
                                        </a>
                                        <div class="collapse mt-4" id="collapseExampleJumlahSantri">
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" style="background-color: rgb(222, 224, 226)">
                                                    <i class="fa-solid fa-angle-right"></i> 500
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                    <i class="fa-solid fa-angle-right"></i> 1000
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                    <i class="fa-solid fa-angle-right"></i> 1500
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-1  mt-1 rounded-3 border">
                                    <div class="col-12 p-2">
                                        <a class="text-dark fw-bolder text-decoration-none" data-bs-toggle="collapse"
                                            href="#collapseExampleJumlahAsatidz" role="button" aria-expanded="false"
                                            aria-controls="collapseExampleJumlahAsatidz">
                                            Jumlah Asatidz
                                        </a>
                                        <div class="collapse mt-4" id="collapseExampleJumlahAsatidz">
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" style="background-color: rgb(222, 224, 226)">
                                                    <i class="fa-solid fa-angle-right"></i> 500
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                    <i class="fa-solid fa-angle-right"></i> 1000
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                    <i class="fa-solid fa-angle-right"></i> 1500
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-1  mt-1 rounded-3 border">
                                    <div class="col-12 p-2">
                                        <a class="text-dark fw-bolder text-decoration-none" data-bs-toggle="collapse"
                                            href="#collapseExamplePotensiUnggulan" role="button" aria-expanded="false"
                                            aria-controls="collapseExamplePotensiUnggulan">
                                            Potensi Unggulan
                                        </a>
                                        <div class="collapse mt-4" id="collapseExamplePotensiUnggulan">
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" style="background-color: rgb(222, 224, 226)">
                                                     Maritim & Perikanan
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                     Pertanian (Agribisnis)
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Vokasional
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Koperasi, UKM & Ekonomi Syaria
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Teknologi
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Pusat Kesehatan Pesantren
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Olahraga
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Seni Budaya
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-9  overflow-auto" >
                                <div class="  mt-1" style="width: 1500px; ">
                                    <div class="col-12 ">
                                        <table class="table table-borderless" style="width: 1500px; ">
                                            <thead class="bg-success text-light fw-light text-center">
                                                <tr>
                                                    <th rowspan="2" class=" border-end border-white">No</th>
                                                    <th colspan="4">Jumlah Lembaga</th>
                                                    <th colspan="3">Jumlah Santri</th>
                                                    <th colspan="6">Pendidikan Pesantren Ustad</th>
                                                </tr>
                                                <tr>
                                                    {{-- <th colspan="2">NO</th> --}}
                                                    <th >Provinsi</th>
                                                   <th style="background-color: #29CC6D">Kitab</th>
                                                    <th style="background-color: #29CC6D">Kitab dan SatPen</th>
                                                    <th style="background-color: #29CC6D">Total</th>
                                                    <th style="background-color: #2DE179">Mukim</th>
                                                    <th style="background-color: #2DE179">Tidak Mukim</th>
                                                    <th style="background-color: #2DE179">Total</th>
                                                    <th style="background-color: #29CC6D">Tidak Pernah</th>
                                                    <th style="background-color: #29CC6D"><1 </th>
                                                    <th style="background-color: #29CC6D">1 s/d 3</th>
                                                    <th style="background-color: #29CC6D">4 s/d 5</th>
                                                    <th style="background-color: #29CC6D">5</th>
                                                    <th style="background-color: #29CC6D">Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">1</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Aceh</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">2</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Sumatera Utara</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">3</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Sumatera Barat</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">4</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Riau</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">5</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Jambi</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">6</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Sumatera Selatan</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">7</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Bengkulu</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">8</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Lampung</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">9</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Bangka Belitung</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                 <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">10</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Kepulauan Riau</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">11</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">DKI Jakarta</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">12</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Jawa Barat</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 justify-content-end">
                                <div class="mt-3">
                                    <ul class="d-flex justify-content-end text-decoration-none">
                                        <li class=" mx-1 px-3 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">Back</a></li>
                                        <li class=" mx-1 px-2 p-2 rounded-1  bg-primary " style="list-style-type: none;  "><a class="text-light text-decoration-none" href="">1</a></li>
                                        <li class=" mx-1 px-2 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">2</a></li>
                                        <li class=" mx-1 px-2 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">3</a></li>
                                        <li class=" mx-1 px-3 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">Next</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- // Tab TPQ --}}
                    {{-- // Tab MDT --}}
                    <div class="tab-pane fade " id="nav-mdt" role="tabpanel" aria-labelledby="nav-mdt-tab">
                        <div class="col-12">
                            <div class="row  mb-3">
                                <div class="col-4">
                                    <div class="input-group ">
                                        <input type="text" class="form-control" style="border-right: none;" placeholder="Cari.....">
                                        <span class="input-group-text bg-light" style="border-left: none;" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                                      </div>
                                </div>
                                <div class="col-5">
                                    <span class="text-center">
                                        <h3 class="text-dark fw-bolder ">MDT</h3>
                                    </span>
                                </div>
                                <div class="col-3 text-end">
                                    <span class="">
                                        <button class="text-light fw-bolder btn btn-md btn-warning rounded-3">Download</button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row gx-3">
                            <div class="col-3 ">
                                <div class="p-1  mt-1 rounded-3 border">
                                    <div class="col-12 p-2">
                                        <a class="text-dark fw-bolder text-decoration-none" data-bs-toggle="collapse"
                                            href="#collapseExampleJumlahSantri" role="button" aria-expanded="false"
                                            aria-controls="collapseExampleJumlahSantri">
                                            Jumlah Santri
                                        </a>
                                        <div class="collapse mt-4" id="collapseExampleJumlahSantri">
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" style="background-color: rgb(222, 224, 226)">
                                                    <i class="fa-solid fa-angle-right"></i> 500
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                    <i class="fa-solid fa-angle-right"></i> 1000
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                    <i class="fa-solid fa-angle-right"></i> 1500
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-1  mt-1 rounded-3 border">
                                    <div class="col-12 p-2">
                                        <a class="text-dark fw-bolder text-decoration-none" data-bs-toggle="collapse"
                                            href="#collapseExampleJumlahAsatidz" role="button" aria-expanded="false"
                                            aria-controls="collapseExampleJumlahAsatidz">
                                            Jumlah Asatidz
                                        </a>
                                        <div class="collapse mt-4" id="collapseExampleJumlahAsatidz">
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" style="background-color: rgb(222, 224, 226)">
                                                    <i class="fa-solid fa-angle-right"></i> 500
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                    <i class="fa-solid fa-angle-right"></i> 1000
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                    <i class="fa-solid fa-angle-right"></i> 1500
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-1  mt-1 rounded-3 border">
                                    <div class="col-12 p-2">
                                        <a class="text-dark fw-bolder text-decoration-none" data-bs-toggle="collapse"
                                            href="#collapseExamplePotensiUnggulan" role="button" aria-expanded="false"
                                            aria-controls="collapseExamplePotensiUnggulan">
                                            Potensi Unggulan
                                        </a>
                                        <div class="collapse mt-4" id="collapseExamplePotensiUnggulan">
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" style="background-color: rgb(222, 224, 226)">
                                                     Maritim & Perikanan
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                     Pertanian (Agribisnis)
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Vokasional
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Koperasi, UKM & Ekonomi Syaria
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Teknologi
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Pusat Kesehatan Pesantren
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Olahraga
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Seni Budaya
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-9  overflow-auto" >
                                <div class="  mt-1" style="width: 1500px; ">
                                    <div class="col-12 ">
                                        <table class="table table-borderless" style="width: 1500px; ">
                                            <thead class="bg-success text-light fw-light text-center">
                                                <tr>
                                                    <th rowspan="2" class=" border-end border-white">No</th>
                                                    <th colspan="4">Jumlah Lembaga</th>
                                                    <th colspan="3">Jumlah Santri</th>
                                                    <th colspan="6">Pendidikan Pesantren Ustad</th>
                                                </tr>
                                                <tr>
                                                    {{-- <th colspan="2">NO</th> --}}
                                                    <th >Provinsi</th>
                                                   <th style="background-color: #29CC6D">Kitab</th>
                                                    <th style="background-color: #29CC6D">Kitab dan SatPen</th>
                                                    <th style="background-color: #29CC6D">Total</th>
                                                    <th style="background-color: #2DE179">Mukim</th>
                                                    <th style="background-color: #2DE179">Tidak Mukim</th>
                                                    <th style="background-color: #2DE179">Total</th>
                                                    <th style="background-color: #29CC6D">Tidak Pernah</th>
                                                    <th style="background-color: #29CC6D"><1 </th>
                                                    <th style="background-color: #29CC6D">1 s/d 3</th>
                                                    <th style="background-color: #29CC6D">4 s/d 5</th>
                                                    <th style="background-color: #29CC6D">5</th>
                                                    <th style="background-color: #29CC6D">Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">1</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Aceh</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">2</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Sumatera Utara</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">3</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Sumatera Barat</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">4</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Riau</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">5</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Jambi</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">6</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Sumatera Selatan</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">7</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Bengkulu</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">8</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Lampung</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">9</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Bangka Belitung</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                 <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">10</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Kepulauan Riau</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">11</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">DKI Jakarta</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">12</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Jawa Barat</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 justify-content-end">
                                <div class="mt-3">
                                    <ul class="d-flex justify-content-end text-decoration-none">
                                        <li class=" mx-1 px-3 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">Back</a></li>
                                        <li class=" mx-1 px-2 p-2 rounded-1  bg-primary " style="list-style-type: none;  "><a class="text-light text-decoration-none" href="">1</a></li>
                                        <li class=" mx-1 px-2 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">2</a></li>
                                        <li class=" mx-1 px-2 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">3</a></li>
                                        <li class=" mx-1 px-3 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">Next</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- // Tab MDT --}}
                    {{-- // Tab Kesetaraan --}}
                    <div class="tab-pane fade " id="nav-kesetaraan" role="tabpanel"
                        aria-labelledby="nav-kesetaraan-tab">
                        <div class="col-12">
                            <div class="row  mb-3">
                                <div class="col-4">
                                    <div class="input-group ">
                                        <input type="text" class="form-control" style="border-right: none;" placeholder="Cari.....">
                                        <span class="input-group-text bg-light" style="border-left: none;" id="basic-addon1"><i class="fa-solid fa-magnifying-glass"></i></span>
                                      </div>
                                </div>
                                <div class="col-5">
                                    <span class="text-center">
                                        <h3 class="text-dark fw-bolder ">Kesetaraan</h3>
                                    </span>
                                </div>
                                <div class="col-3 text-end">
                                    <span class="">
                                        <button class="text-light fw-bolder btn btn-md btn-warning rounded-3">Download</button>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="row gx-3">
                            <div class="col-3 ">
                                <div class="p-1  mt-1 rounded-3 border">
                                    <div class="col-12 p-2">
                                        <a class="text-dark fw-bolder text-decoration-none" data-bs-toggle="collapse"
                                            href="#collapseExampleJumlahSantri" role="button" aria-expanded="false"
                                            aria-controls="collapseExampleJumlahSantri">
                                            Jumlah Santri
                                        </a>
                                        <div class="collapse mt-4" id="collapseExampleJumlahSantri">
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" style="background-color: rgb(222, 224, 226)">
                                                    <i class="fa-solid fa-angle-right"></i> 500
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                    <i class="fa-solid fa-angle-right"></i> 1000
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                    <i class="fa-solid fa-angle-right"></i> 1500
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-1  mt-1 rounded-3 border">
                                    <div class="col-12 p-2">
                                        <a class="text-dark fw-bolder text-decoration-none" data-bs-toggle="collapse"
                                            href="#collapseExampleJumlahAsatidz" role="button" aria-expanded="false"
                                            aria-controls="collapseExampleJumlahAsatidz">
                                            Jumlah Asatidz
                                        </a>
                                        <div class="collapse mt-4" id="collapseExampleJumlahAsatidz">
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" style="background-color: rgb(222, 224, 226)">
                                                    <i class="fa-solid fa-angle-right"></i> 500
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                    <i class="fa-solid fa-angle-right"></i> 1000
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                    <i class="fa-solid fa-angle-right"></i> 1500
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="p-1  mt-1 rounded-3 border">
                                    <div class="col-12 p-2">
                                        <a class="text-dark fw-bolder text-decoration-none" data-bs-toggle="collapse"
                                            href="#collapseExamplePotensiUnggulan" role="button" aria-expanded="false"
                                            aria-controls="collapseExamplePotensiUnggulan">
                                            Potensi Unggulan
                                        </a>
                                        <div class="collapse mt-4" id="collapseExamplePotensiUnggulan">
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" style="background-color: rgb(222, 224, 226)">
                                                     Maritim & Perikanan
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                     Pertanian (Agribisnis)
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Vokasional
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Koperasi, UKM & Ekonomi Syaria
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Teknologi
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Pusat Kesehatan Pesantren
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Olahraga
                                                </div>
                                            </a>
                                            <a href="" class="text-decoration-none">
                                                <div class="mt-2 rounded-3  w-100 p-2 text-dark" >
                                                     Seni Budaya
                                                </div>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-9  overflow-auto" >
                                <div class="  mt-1" style="width: 1500px; ">
                                    <div class="col-12 ">
                                        <table class="table table-borderless" style="width: 1500px; ">
                                            <thead class="bg-success text-light fw-light text-center">
                                                <tr>
                                                    <th rowspan="2" class=" border-end border-white">No</th>
                                                    <th colspan="4">Jumlah Lembaga</th>
                                                    <th colspan="3">Jumlah Santri</th>
                                                    <th colspan="6">Pendidikan Pesantren Ustad</th>
                                                </tr>
                                                <tr>
                                                    {{-- <th colspan="2">NO</th> --}}
                                                    <th >Provinsi</th>
                                                   <th style="background-color: #29CC6D">Kitab</th>
                                                    <th style="background-color: #29CC6D">Kitab dan SatPen</th>
                                                    <th style="background-color: #29CC6D">Total</th>
                                                    <th style="background-color: #2DE179">Mukim</th>
                                                    <th style="background-color: #2DE179">Tidak Mukim</th>
                                                    <th style="background-color: #2DE179">Total</th>
                                                    <th style="background-color: #29CC6D">Tidak Pernah</th>
                                                    <th style="background-color: #29CC6D"><1 </th>
                                                    <th style="background-color: #29CC6D">1 s/d 3</th>
                                                    <th style="background-color: #29CC6D">4 s/d 5</th>
                                                    <th style="background-color: #29CC6D">5</th>
                                                    <th style="background-color: #29CC6D">Total</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">1</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Aceh</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">2</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Sumatera Utara</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">3</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Sumatera Barat</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">4</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Riau</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">5</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Jambi</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">6</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Sumatera Selatan</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">7</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Bengkulu</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">8</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Lampung</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">9</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Bangka Belitung</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                 <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">10</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Kepulauan Riau</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #F4FAF9;">
                                                    <td class=" border-end border-white">11</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">DKI Jakarta</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                                <tr style="background-color: #E8EEED;">
                                                    <td class=" border-end border-white">12</td>
                                                    <td><a href="{{route('direktorat.daftar_sebaran_ponpes')}}" class="text-decoration-none">Jawa Barat</a></td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                    <td>12345</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 justify-content-end">
                                <div class="mt-3">
                                    <ul class="d-flex justify-content-end text-decoration-none">
                                        <li class=" mx-1 px-3 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">Back</a></li>
                                        <li class=" mx-1 px-2 p-2 rounded-1  bg-primary " style="list-style-type: none;  "><a class="text-light text-decoration-none" href="">1</a></li>
                                        <li class=" mx-1 px-2 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">2</a></li>
                                        <li class=" mx-1 px-2 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">3</a></li>
                                        <li class=" mx-1 px-3 p-2 rounded-1  " style="list-style-type: none;  "><a class="text-dark text-decoration-none" href="">Next</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- // Tab Kesetaraan --}}
                </div>
                {{-- Nav tab Content --}}

            </div>
        </div>
    </div>

    <div class="">
        <div class="rounded-3 mt-5" style=" width: 100%; height: 400px; background-color: rgb(255, 255, 255);">
            <div class="row">
                <div class="mx-5 d-flex justify-content-center ">
                    <span>
                        <h4 class=" mb-5 mt-4 text-dark fw-bold">One Way PD Pontren</h4>
                    </span>
                </div>
                @include('direktorat.card_slider')
            </div>

        </div>
    </div>
@endsection

@push('js')
    <script src="https://code.highcharts.com/maps/highmaps.js"></script>
    <script src="https://code.highcharts.com/maps/modules/exporting.js"></script>

    <script>
        (async () => {

            const topology = await fetch(
                'https://code.highcharts.com/mapdata/countries/id/id-all.topo.json'
            ).then(response => response.json());

            // Prepare demo data. The data is joined to map using value of 'hc-key'
            // property by default. See API docs for 'joinBy' for more info on linking
            // data and map.
            const data = [
                ['id-3700', 10],
                ['id-ac', 11],
                ['id-jt', 12],
                ['id-be', 13],
                ['id-bt', 14],
                ['id-kb', 15],
                ['id-bb', 16],
                ['id-ba', 17],
                ['id-ji', 18],
                ['id-ks', 19],
                ['id-nt', 20],
                ['id-se', 21],
                ['id-kr', 22],
                ['id-ib', 23],
                ['id-su', 24],
                ['id-ri', 25],
                ['id-sw', 26],
                ['id-ku', 27],
                ['id-la', 28],
                ['id-sb', 29],
                ['id-ma', 30],
                ['id-nb', 31],
                ['id-sg', 32],
                ['id-st', 33],
                ['id-pa', 34],
                ['id-jr', 35],
                ['id-ki', 36],
                ['id-1024', 37],
                ['id-jk', 38],
                ['id-go', 39],
                ['id-yo', 40],
                ['id-sl', 41],
                ['id-sr', 42],
                ['id-ja', 43],
                ['id-kt', 44]
            ];

            // Create the chart
            Highcharts.mapChart('container-map', {
                chart: {
                    backgroundColor: '#EBEBEB',
                    map: topology,
                },

                title: {
                    text: 'Highcharts Maps '
                },

                subtitle: {
                    text: 'Source map: <a href="http://code.highcharts.com/mapdata/countries/id/id-all.topo.json">Indonesia</a>'
                },

                mapNavigation: {
                    enabled: true,
                    buttonOptions: {
                        verticalAlign: 'bottom'
                    }
                },

                colorAxis: {
                    min: 1,
                    type: 'logarithmic',
                    minColor: '#17f975',
                    maxColor: '#03662D',
                    stops: [
                        [0, '#8dffbd'],
                        [0.67, '#17f975'],
                        [1, '#03662D']
                    ]
                },

                series: [{
                    data: data,
                    name: 'Data',
                    states: {
                        hover: {
                            color: '#BADA55'
                        }
                    },
                    zIndex: 2,
                    dataLabels: {
                        enabled: true,
                        format: '{point.name}'
                    }
                }]
            });

        })();
    </script>
@endpush
