@extends('layouts.direktoratv2')

@push('css')
<link rel="stylesheet" href="{{ asset('asset_direktorat/css/kurikulum.css') }}">
@endpush
@section('content')
<div class="side-app mx-5 mt-2 home-kurikulum" style="margin-top: -85px;">
    <!-- page-header -->
    <div class="d-flex justify-content-center mb-5" style="border-radius: 10px;">
        <div class="w-100   p-3 mb-5 bg-body "
            style="height: 290px; background-color: rgb(255, 255, 255);  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); border-radius: 12px;">
            <div class="mx-2  justify-content-center">
                <span class="text-center p-2">
                    <h2 class=" mb-3 mt-1 d-flex justify-content-center">
                        <p class="text-dark font-weight800">Kurikulum </p>
                        <p class="text-success font-weight800">&nbsp; PD Pontren</p>
                    </h2>
                </span>
                <div class=" ">
                    <div class="mx-2  row nav nav-tabs  justify-content-center" style=" border: none; " id="nav-tab"
                        role="tablist">
                        <div style="border-radius: 10px; border: none;"
                            class="active-nav-tab  card-lembaga   mb-2  mx-5 nav-item     text-dark"
                            id="nav-pesantren-tab" data-toggle="tab" href="#nav-pesantren" type="button" role="tab"
                            aria-controls="nav-pesantren" aria-selected="true" style="text-decoration: none; ">
                            <div class="row p-2" style="border-radius: 10px;">
                                <div class="d-flex justify-content-center col-12 " style="border-radius: 300px;">
                                    <span class="mt-1">
                                        <img style="width: 50px; height:50px; "
                                            src="{{ asset('asset_direktorat/icons/pesantren.png') }}" alt=""
                                            srcset="">
                                        {{-- <h1 style="color: rgba(0, 128, 0, 0.600);">P</h1> --}}
                                    </span>
                                </div>
                                <div class="col-12 " style="border-radius: 0px 8px 8px 0px;">
                                    <div class="row mt-2">
                                        <div class="col-12 d-flex justify-content-center">
                                            <span class="nama-lembaga">
                                                Pesantren
                                            </span>
                                        </div>
                                        <div class="col-12 d-flex justify-content-center" style="margin-top: -10px;">
                                            <span class="jumlah-lembaga">
                                                350,000
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="border-radius: 10px; border: none;"
                            class="active-nav-tab  card-lembaga   mb-2  mx-5 nav-item     text-dark"
                            id="nav-pdf-tab" data-toggle="tab" href="#nav-pdf" type="button" role="tab"
                            aria-controls="nav-pdf" aria-selected="true" style="text-decoration: none; ">
                            <div class="row p-2" style="border-radius: 10px;">
                                <div class="d-flex justify-content-center col-12 " style="border-radius: 300px;">
                                    <span class="mt-1">
                                        <img style="width: 50px; height:50px; "
                                            src="{{ asset('asset_direktorat/icons/pdf.png') }}" alt=""
                                            srcset="">
                                        {{-- <h1 style="color: rgba(0, 128, 0, 0.600);">P</h1> --}}
                                    </span>
                                </div>
                                <div class="col-12 " style="border-radius: 0px 8px 8px 0px;">
                                    <div class="row mt-2">
                                        <div class="col-12 d-flex justify-content-center">
                                            <span class="nama-lembaga">
                                                PDF
                                            </span>
                                        </div>
                                        <div class="col-12 d-flex justify-content-center" style="margin-top: -10px;">
                                            <span class="jumlah-lembaga">
                                                21,520
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="border-radius: 10px; border: none;"
                            class="active-nav-tab  card-lembaga   mb-2  mx-5 nav-item     text-dark"
                            id="nav-spm-tab" data-toggle="tab" href="#nav-spm" type="button" role="tab"
                            aria-controls="nav-spm" aria-selected="true" style="text-decoration: none; ">
                            <div class="row p-2" style="border-radius: 10px;">
                                <div class="d-flex justify-content-center col-12 " style="border-radius: 300px;">
                                    <span class="mt-1">
                                        <img style="width: 50px; height:50px; "
                                            src="{{ asset('asset_direktorat/icons/spm.png') }}" alt=""
                                            srcset="">
                                        {{-- <h1 style="color: rgba(0, 128, 0, 0.600);">P</h1> --}}
                                    </span>
                                </div>
                                <div class="col-12 " style="border-radius: 0px 8px 8px 0px;">
                                    <div class="row mt-2">
                                        <div class="col-12 d-flex justify-content-center">
                                            <span class="nama-lembaga">
                                                SPM
                                            </span>
                                        </div>
                                        <div class="col-12 d-flex justify-content-center" style="margin-top: -10px;">
                                            <span class="jumlah-lembaga">
                                                60,840
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="border-radius: 10px; border: none;"
                            class="active-nav-tab  card-lembaga   mb-2  mx-5 nav-item     text-dark"
                            id="nav-mahadaly-tab" data-toggle="tab" href="#nav-mahadaly" type="button"
                            role="tab" aria-controls="nav-mahadaly" aria-selected="true"
                            style="text-decoration: none; ">
                            <div class="row p-2" style="border-radius: 10px;">
                                <div class="d-flex justify-content-center col-12 " style="border-radius: 300px;">
                                    <span class="mt-1">
                                        <img style="width: 50px; height:50px; "
                                            src="{{ asset('asset_direktorat/icons/mahadaly.png') }}" alt=""
                                            srcset="">
                                        {{-- <h1 style="color: rgba(0, 128, 0, 0.600);">P</h1> --}}
                                    </span>
                                </div>
                                <div class="col-12 " style="border-radius: 0px 8px 8px 0px;">
                                    <div class="row mt-2">
                                        <div class="col-12 d-flex justify-content-center">
                                            <span class="nama-lembaga">
                                                Ma'had Aly
                                            </span>
                                        </div>
                                        <div class="col-12 d-flex justify-content-center" style="margin-top: -10px;">
                                            <span class="jumlah-lembaga">
                                                18,203
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="border-radius: 10px; border: none;"
                            class="active-nav-tab  card-lembaga   mb-2  mx-5 nav-item     text-dark"
                            id="nav-lpq-tab" data-toggle="tab" href="#nav-lpq" type="button" role="tab"
                            aria-controls="nav-lpq" aria-selected="true" style="text-decoration: none; ">
                            <div class="row p-2" style="border-radius: 10px;">
                                <div class="d-flex justify-content-center col-12 " style="border-radius: 300px;">
                                    <span class="mt-1">
                                        <img style="width: 50px; height:50px; "
                                            src="{{ asset('asset_direktorat/icons/tpq.png') }}" alt=""
                                            srcset="">
                                        {{-- <h1 style="color: rgba(0, 128, 0, 0.600);">P</h1> --}}
                                    </span>
                                </div>
                                <div class="col-12 " style="border-radius: 0px 8px 8px 0px;">
                                    <div class="row mt-2">
                                        <div class="col-12 d-flex justify-content-center">
                                            <span class="nama-lembaga">
                                                LPQ
                                            </span>
                                        </div>
                                        <div class="col-12 d-flex justify-content-center" style="margin-top: -10px;">
                                            <span class="jumlah-lembaga">
                                                35,234
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="border-radius: 10px; border: none;"
                            class="active-nav-tab  card-lembaga   mb-2  mx-5 nav-item     text-dark"
                            id="nav-mdt-tab" data-toggle="tab" href="#nav-mdt" type="button" role="tab"
                            aria-controls="nav-mdt" aria-selected="true" style="text-decoration: none; ">
                            <div class="row p-2" style="border-radius: 10px;">
                                <div class="d-flex justify-content-center col-12 " style="border-radius: 300px;">
                                    <span class="mt-1">
                                        <img style="width: 50px; height:50px; "
                                            src="{{ asset('asset_direktorat/icons/mdt.png') }}" alt=""
                                            srcset="">
                                        {{-- <h1 style="color: rgba(0, 128, 0, 0.600);">P</h1> --}}
                                    </span>
                                </div>
                                <div class="col-12 " style="border-radius: 0px 8px 8px 0px;">
                                    <div class="row mt-2">
                                        <div class="col-12 d-flex justify-content-center">
                                            <span class="nama-lembaga">
                                                MDT
                                            </span>
                                        </div>
                                        <div class="col-12 d-flex justify-content-center" style="margin-top: -10px;">
                                            <span class="jumlah-lembaga">
                                                14,264
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="border-radius: 10px; border: none;"
                            class="active-nav-tab  card-lembaga   mb-2  mx-5 nav-item     text-dark"
                            id="nav-kesetaraan-tab" data-toggle="tab" href="#nav-kesetaraan" type="button"
                            role="tab" aria-controls="nav-kesetaraan" aria-selected="true"
                            style="text-decoration: none; ">
                            <div class="row p-2" style="border-radius: 10px;">
                                <div class="d-flex justify-content-center col-12 " style="border-radius: 300px;">
                                    <span class="mt-1">
                                        <img style="width: 50px; height:50px; "
                                            src="{{ asset('asset_direktorat/icons/kesetaraan.png') }}"
                                            alt="" srcset="">
                                        {{-- <h1 style="color: rgba(0, 128, 0, 0.600);">P</h1> --}}
                                    </span>
                                </div>
                                <div class="col-12 " style="border-radius: 0px 8px 8px 0px;">
                                    <div class="row mt-2">
                                        <div class="col-12 d-flex justify-content-center">
                                            <span class="nama-lembaga">
                                                Kesetaraan
                                            </span>
                                        </div>
                                        <div class="col-12 d-flex justify-content-center" style="margin-top: -10px;">
                                            <span class="jumlah-lembaga">
                                                201,532
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End page-header -->
    <div class="row">
        {{-- Nav tab Content --}}
        <div class="tab-content col-12" id="nav-tabContent">
            {{-- // Tab Pesantren --}}
            <div class="tab-pane fade  container   " id="nav-pesantren" style="box-shadow: none;" role="tabpanel"
                aria-labelledby="nav-pesantren-tab">
                <div class="col-12">
                </div>
                <div class="row ">
                    <div class="col-2 ">
                        <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                            <a class="row p-2  text-dark font-weight-bolder text-decoration-none " data-toggle="collapse" href="#provinsiPesantren" role="button" aria-expanded="false" aria-controls="provinsiPesantren">
                                <div class="col-10">
                                    Provinsi
                                </div>
                                <div class="col-2">
                                    <i class="fas fa-angle-down"></i>
                                </div>
                            </a>
                            <div class="row collapse show " id="provinsiPesantren">
                                <div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto">
                                            <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                type="checkbox"
                                                style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Aceh</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto  ">
                                            <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                type="checkbox"
                                                style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Sumatera Utara</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto  ">
                                            <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                type="checkbox"
                                                style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Sumatera Barat</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto  ">
                                            <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                type="checkbox"
                                                style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Sumatera Selatan</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto  ">
                                            <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                type="checkbox"
                                                style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Jawa Barat</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto">
                                            <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                type="checkbox"
                                                style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class=" border p-0">
                                                <label for=""  class="ml-2 my-1">DKI
                                                    Jakarta</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row p-1">
                                        <div class="col-6">
                                            <div class="dropright btn-group">
                                                <button class="btn btn-transparent" type="button" data-toggle="dropdown">Lihat Selengkapnya <i class="fa-solid fa-angle-right"></i></button>
                                                <div class="dropdown-menu ml-4">
                                                    <div class="content container">
                                                        <div class="row p-3">
                                                            <div class="col-5 my-auto">
                                                                <label for="">Provinsi</label>
                                                            </div>
                                                            <div class="col-7">
                                                                <div class="input-group">
                                                                    <input type="text" style="border: none;" class="form-control bg-white" placeholder="Cari disini....">
                                                                    <button type="button" class="btn btn-transparent">
                                                                        <i class="fa fa-search " aria-hidden="true" style="color: #017632; outline:none; border: none;"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="list p-3" style="overflow-y: scroll; overflow-x: hidden; height: 350px !important;">
                                                            <div class="header d-flex justify-content-end">
                                                                <label style="color: #17A051; font-size: 0.9rem">
                                                                    <button id="selectProv" class="text-success border-0 bg-transparent select-all">Pilih Semua</button>
                                                                </label>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-5">
                                                                    <div class="row">
                                                                        <div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto">
                                                                                    <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Aceh</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Sumatera Utara</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Sumatera Barat</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Sumatera Selatan</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Jawa Barat</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto">
                                                                                    <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class=" border p-0">
                                                                                        <label for="" class="ml-2 my-1">DKI Jakarta</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-2"></div>
                                                                <div class="col-5">
                                                                    <div class="row">
                                                                        <div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto">
                                                                                    <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Aceh</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Sumatera Utara</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Sumatera Barat</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Sumatera Selatan</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Jawa Barat</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto">
                                                                                    <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class=" border p-0">
                                                                                        <label for="" class="ml-2 my-1">DKI Jakarta</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <button type="button"
                                                                class="btn btn-sm btn-success ml-auto mr-5 my-2 px-5 py-1 "
                                                                style="background-color: #1CB05B; width: 90px; font-size: 12px;">Pilih</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                            <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#kotaPesantren" role="button" aria-expanded="false" aria-controls="kotaPesantren">
                                <div class="col-10">
                                    Kabupaten/Kota
                                </div>
                                <div class="col-2">
                                    <i class="fas fa-angle-down"></i>
                                </div>
                            </a>
                            <div class="row collapse show " id="kotaPesantren">
                                <div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto">
                                            <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Bener Meriah</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto  ">
                                            <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Kota Banda Aceh</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto  ">
                                            <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Kota Lhokseumawe</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto  ">
                                            <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Gayo Luwes</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto  ">
                                            <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Aceh Besar</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto">
                                            <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class=" border p-0">
                                                <label for=""  class="ml-2 my-1">Aceh Selatan</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row p-1">
                                        <div class="col-6">
                                            <div class="dropright btn-group">
                                                <button class="btn btn-transparent" type="button" data-toggle="dropdown">Lihat Selengkapnya <i class="fa-solid fa-angle-right"></i></button>
                                                <div class="dropdown-menu ml-4">
                                                    <div class="content container">
                                                        <div class="row p-3">
                                                            <div class="col-5 my-auto">
                                                                <label for="">Kabupaten/Kota</label>
                                                            </div>
                                                            <div class="col-7">
                                                                <div class="input-group">
                                                                    <input type="text" style="border: none;" class="form-control bg-white" placeholder="Cari disini....">
                                                                    <button type="button" class="btn btn-transparent">
                                                                        <i class="fa fa-search " aria-hidden="true" style="color: #017632; outline:none; border: none;"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="list p-3" style="overflow-y: scroll; overflow-x: hidden; height: 350px !important;">
                                                            <div class="header d-flex justify-content-between">
                                                                <label style="color: #BCBABA; font-size: 0.9rem">Kabupaten</label>
                                                                <label style="color: #17A051; font-size: 0.9rem">
                                                                    <button id="kabList" class="text-success border-0 bg-transparent select-all">Pilih Semua</button>
                                                                </label>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-5">
                                                                    <div class="row">
                                                                        <div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto">
                                                                                    <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Bener Meriah</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Kota Banda Aceh</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Kota Lhokseumawe</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Gayo Luwes</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Aceh Besar</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto">
                                                                                    <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class=" border p-0">
                                                                                        <label for="" class="ml-2 my-1">Aceh Selatan</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-2"></div>
                                                                <div class="col-5">
                                                                    <div class="row">
                                                                        <div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto">
                                                                                    <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Bener Meriah</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Kota Banda Aceh</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Kota
                                                                                            Lhokseumawe</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kabupaten"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Gayo
                                                                                            Luwes</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kabupaten"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Aceh
                                                                                            Besar</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kabupaten"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class=" border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Aceh
                                                                                            Selatan</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="header d-flex justify-content-between mt-2">
                                                                <label
                                                                    style="color: #BCBABA; font-size: 0.9rem">Kota</label>
                                                                <label style="color: #17A051; font-size: 0.9rem">
                                                                    <button id="kotaList"
                                                                        class="text-success border-0 bg-transparent select-all">Pilih
                                                                        Semua</button>
                                                                </label>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-5">
                                                                    <div class="row">
                                                                        <div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kota"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Bener
                                                                                            Meriah</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kota"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Kota Banda
                                                                                            Aceh</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kota"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Kota
                                                                                            Lhokseumawe</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kota"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Gayo
                                                                                            Luwes</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kota"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Aceh
                                                                                            Besar</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kota"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class=" border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Aceh
                                                                                            Selatan</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-2"></div>
                                                                <div class="col-5">
                                                                    <div class="row">
                                                                        <div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kota"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Bener
                                                                                            Meriah</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kota"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Kota Banda
                                                                                            Aceh</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kota"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Kota
                                                                                            Lhokseumawe</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kota"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Gayo
                                                                                            Luwes</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kota"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Aceh
                                                                                            Besar</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kota"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class=" border p-0">
                                                                                        <label for="" class="ml-2 my-1">Aceh Selatan</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <button type="button"
                                                                class="btn btn-sm btn-success ml-auto mr-5 my-2 px-5 py-1 "
                                                                style="background-color: #1CB05B; width: 90px; font-size: 12px;">Pilih</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-10  ">
                        <div class="row   ">
                            <div class="overflow-auto  mt-1" style="width: 100%; ">
                                <div class="col-12 ">
                                    <table class="table table-borderless table-striped" style="width: 100%; border: 0;" id="pesantren">
                                        <thead class=" text-light font-weight-light">
                                            <tr>
                                                <th rowspan="2" class="text-center">No</th>
                                                <th rowspan="2">Provinsi</th>
                                                <th rowspan="2" class="text-center">Jenis Kitab</th>
                                                <th colspan="5" class="text-center">Jenis Kitab Yang Digunakan</th>
                                            </tr>
                                            <tr>
                                                <th class="text-center" style="border: 0 !important; background-color: #F8A500;">Nahwu</th>
                                                <th class="text-center" style="background-color: #F8A500;">Sharf</th>
                                                <th class="text-center" style="background-color: #F8A500;">Bahasa Arab</th>
                                                <th class="text-center" style="background-color: #F8A500;">Fiqih</th>
                                                <th class="text-center" style="background-color: #F8A500;">Hadist</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data as $v)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td><a href="{{ route('direktorat.daftar_kurikulum_pesantren') }}" class="text-decoration-none">{{ $v['provinsi'] }}</a></td>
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
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- // Tab Pesantren --}}
            {{-- // Tab PDF --}}
            <div class="tab-pane fade container " id="nav-pdf" style="box-shadow: none;" role="tabpanel" aria-labelledby="nav-pdf-tab">
                <div class="col-12">
                </div>
                <div class="row ">
                    <div class="col-2 ">
                        <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                            <a class="row p-2  text-dark font-weight-bolder text-decoration-none " data-toggle="collapse" href="#provinsiPdf" role="button" aria-expanded="false" aria-controls="provinsiPdf">
                                <div class="col-10">
                                    Provinsi
                                </div>
                                <div class="col-2">
                                    <i class="fas fa-angle-down"></i>
                                </div>
                            </a>
                            <div class="row collapse show " id="provinsiPdf">
                                <div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto">
                                            <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                type="checkbox"
                                                style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Aceh</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto  ">
                                            <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                type="checkbox"
                                                style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Sumatera Utara</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto  ">
                                            <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                type="checkbox"
                                                style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Sumatera Barat</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto  ">
                                            <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                type="checkbox"
                                                style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Sumatera Selatan</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto  ">
                                            <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                type="checkbox"
                                                style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Jawa Barat</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto">
                                            <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                type="checkbox"
                                                style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class=" border p-0">
                                                <label for=""  class="ml-2 my-1">DKI
                                                    Jakarta</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row p-1">
                                        <div class="col-6">
                                            <div class="dropright btn-group">
                                                <button class="btn btn-transparent" type="button" data-toggle="dropdown">Lihat Selengkapnya <i class="fa-solid fa-angle-right"></i></button>
                                                <div class="dropdown-menu ml-4">
                                                    <div class="content container">
                                                        <div class="row p-3">
                                                            <div class="col-5 my-auto">
                                                                <label for="">Provinsi</label>
                                                            </div>
                                                            <div class="col-7">
                                                                <div class="input-group">
                                                                    <input type="text" style="border: none;" class="form-control bg-white" placeholder="Cari disini....">
                                                                    <button type="button" class="btn btn-transparent">
                                                                        <i class="fa fa-search " aria-hidden="true" style="color: #017632; outline:none; border: none;"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="list p-3" style="overflow-y: scroll; overflow-x: hidden; height: 350px !important;">
                                                            <div class="header d-flex justify-content-end">
                                                                <label style="color: #17A051; font-size: 0.9rem">
                                                                    <button id="selectProv" class="text-success border-0 bg-transparent select-all">Pilih Semua</button>
                                                                </label>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-5">
                                                                    <div class="row">
                                                                        <div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto">
                                                                                    <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Aceh</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Sumatera Utara</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Sumatera Barat</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Sumatera Selatan</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Jawa Barat</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto">
                                                                                    <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class=" border p-0">
                                                                                        <label for="" class="ml-2 my-1">DKI Jakarta</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-2"></div>
                                                                <div class="col-5">
                                                                    <div class="row">
                                                                        <div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto">
                                                                                    <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Aceh</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Sumatera Utara</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Sumatera Barat</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Sumatera Selatan</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Jawa Barat</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto">
                                                                                    <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class=" border p-0">
                                                                                        <label for="" class="ml-2 my-1">DKI Jakarta</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <button type="button"
                                                                class="btn btn-sm btn-success ml-auto mr-5 my-2 px-5 py-1 "
                                                                style="background-color: #1CB05B; width: 90px; font-size: 12px;">Pilih</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                            <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#kotaPdf" role="button" aria-expanded="false" aria-controls="kotaPdf">
                                <div class="col-10">
                                    Kabupaten/Kota
                                </div>
                                <div class="col-2">
                                    <i class="fas fa-angle-down"></i>
                                </div>
                            </a>
                            <div class="row collapse show " id="kotaPdf">
                                <div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto">
                                            <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Bener Meriah</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto  ">
                                            <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Kota Banda Aceh</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto  ">
                                            <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Kota Lhokseumawe</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto  ">
                                            <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Gayo Luwes</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto  ">
                                            <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Aceh Besar</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto">
                                            <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class=" border p-0">
                                                <label for=""  class="ml-2 my-1">Aceh Selatan</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row p-1">
                                        <div class="col-6">
                                            <div class="dropright btn-group">
                                                <button class="btn btn-transparent" type="button" data-toggle="dropdown">Lihat Selengkapnya <i class="fa-solid fa-angle-right"></i></button>
                                                <div class="dropdown-menu ml-4">
                                                    <div class="content container">
                                                        <div class="row p-3">
                                                            <div class="col-5 my-auto">
                                                                <label for="">Kabupaten/Kota</label>
                                                            </div>
                                                            <div class="col-7">
                                                                <div class="input-group">
                                                                    <input type="text" style="border: none;" class="form-control bg-white" placeholder="Cari disini....">
                                                                    <button type="button" class="btn btn-transparent">
                                                                        <i class="fa fa-search " aria-hidden="true" style="color: #017632; outline:none; border: none;"></i>
                                                                    </button>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="list p-3" style="overflow-y: scroll; overflow-x: hidden; height: 350px !important;">
                                                            <div class="header d-flex justify-content-between">
                                                                <label style="color: #BCBABA; font-size: 0.9rem">Kabupaten</label>
                                                                <label style="color: #17A051; font-size: 0.9rem">
                                                                    <button id="kabList" class="text-success border-0 bg-transparent select-all">Pilih Semua</button>
                                                                </label>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-5">
                                                                    <div class="row">
                                                                        <div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto">
                                                                                    <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Bener Meriah</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Kota Banda Aceh</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Kota Lhokseumawe</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Gayo Luwes</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Aceh Besar</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto">
                                                                                    <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class=" border p-0">
                                                                                        <label for="" class="ml-2 my-1">Aceh Selatan</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-2"></div>
                                                                <div class="col-5">
                                                                    <div class="row">
                                                                        <div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto">
                                                                                    <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Bener Meriah</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">Kota Banda Aceh</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Kota
                                                                                            Lhokseumawe</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kabupaten"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Gayo
                                                                                            Luwes</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kabupaten"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Aceh
                                                                                            Besar</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kabupaten"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class=" border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Aceh
                                                                                            Selatan</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="header d-flex justify-content-between mt-2">
                                                                <label
                                                                    style="color: #BCBABA; font-size: 0.9rem">Kota</label>
                                                                <label style="color: #17A051; font-size: 0.9rem">
                                                                    <button id="kotaList"
                                                                        class="text-success border-0 bg-transparent select-all">Pilih
                                                                        Semua</button>
                                                                </label>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-5">
                                                                    <div class="row">
                                                                        <div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kota"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Bener
                                                                                            Meriah</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kota"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Kota Banda
                                                                                            Aceh</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kota"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Kota
                                                                                            Lhokseumawe</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kota"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Gayo
                                                                                            Luwes</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kota"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Aceh
                                                                                            Besar</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kota"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class=" border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Aceh
                                                                                            Selatan</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-2"></div>
                                                                <div class="col-5">
                                                                    <div class="row">
                                                                        <div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kota"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Bener
                                                                                            Meriah</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kota"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Kota Banda
                                                                                            Aceh</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kota"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Kota
                                                                                            Lhokseumawe</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kota"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Gayo
                                                                                            Luwes</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto  ">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kota"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class="border p-0">
                                                                                        <label for=""
                                                                                            class="ml-2 my-1">Aceh
                                                                                            Besar</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-4 col-1 my-auto">
                                                                                    <input name="potensi_unggulan"
                                                                                        class="form-control kota"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;"
                                                                                        class=" border p-0">
                                                                                        <label for="" class="ml-2 my-1">Aceh Selatan</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <div class="row">
                                                            <button type="button"
                                                                class="btn btn-sm btn-success ml-auto mr-5 my-2 px-5 py-1 "
                                                                style="background-color: #1CB05B; width: 90px; font-size: 12px;">Pilih</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-10  ">
                        <div class="row   ">
                            <div class="overflow-auto  mt-1" style="width: 100%; ">
                                <div class="col-12 ">
                                    <table class="table table-borderless table-striped" style="width: 100%; border: 0;" id="pdf">
                                        <thead class=" text-light font-weight-light">
                                            <tr>
                                                <th rowspan="2" class="text-center">No</th>
                                                <th rowspan="2">Provinsi</th>
                                                <th colspan="3" class="text-center">Kitab Yang Digunakan Oleh Lembaga</th>
                                            </tr>
                                            <tr>
                                                <th class="text-center" style="background-color: #F8A500; border:0 !important; ">Lembaga Ula</th>
                                                <th class="text-center" style="background-color: #F8A500; ">Lembaga Wustha</th>
                                                <th class="text-center" style="background-color: #F8A500; ">Lembaga Ulya</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data_pdf as $v)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td><a href="{{ route('direktorat.daftar_kurikulum_pdf') }}" class="text-decoration-none">{{ $v['provinsi'] }}</a></td>
                                                <td class="text-center">{{ $v['lembaga_ula'] }}</td>
                                                <td class="text-center">{{ $v['lembaga_wustha'] }}</td>
                                                <td class="text-center">{{ $v['lembaga_ulya'] }}</td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- // Tab PDF --}}
            {{-- // Tab SPM --}}
            <div class="tab-pane fade container " id="nav-spm" style="box-shadow: none;" role="tabpanel"
                    aria-labelledby="nav-spm-tab">
                    <div class="col-12">
                    </div>
                    <div class="row ">
                        <div class="col-2 ">
                            <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none " data-toggle="collapse" href="#provinsiSpm" role="button" aria-expanded="false" aria-controls="provinsiSpm">
                                    <div class="col-10">
                                        Provinsi
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="row collapse show " id="provinsiSpm">
                                    <div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Aceh</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Sumatera Utara</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Sumatera Barat</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Sumatera Selatan</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Jawa Barat</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class=" border p-0">
                                                    <label for=""  class="ml-2 my-1">DKI
                                                        Jakarta</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row p-1">
                                            <div class="col-6">
                                                <div class="dropright btn-group">
                                                    <button class="btn btn-transparent" type="button" data-toggle="dropdown">Lihat Selengkapnya <i class="fa-solid fa-angle-right"></i></button>
                                                    <div class="dropdown-menu ml-4">
                                                        <div class="content container">
                                                            <div class="row p-3">
                                                                <div class="col-5 my-auto">
                                                                    <label for="">Provinsi</label>
                                                                </div>
                                                                <div class="col-7">
                                                                    <div class="input-group">
                                                                        <input type="text" style="border: none;" class="form-control bg-white" placeholder="Cari disini....">
                                                                        <button type="button" class="btn btn-transparent">
                                                                            <i class="fa fa-search " aria-hidden="true" style="color: #017632; outline:none; border: none;"></i>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="list p-3" style="overflow-y: scroll; overflow-x: hidden; height: 350px !important;">
                                                                <div class="header d-flex justify-content-end">
                                                                    <label style="color: #17A051; font-size: 0.9rem">
                                                                        <button id="selectProv" class="text-success border-0 bg-transparent select-all">Pilih Semua</button>
                                                                    </label>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Utara</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Barat</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Jawa Barat</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class=" border p-0">
                                                                                            <label for="" class="ml-2 my-1">DKI Jakarta</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-2"></div>
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Utara</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Barat</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Jawa Barat</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class=" border p-0">
                                                                                            <label for="" class="ml-2 my-1">DKI Jakarta</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-success ml-auto mr-5 my-2 px-5 py-1 "
                                                                    style="background-color: #1CB05B; width: 90px; font-size: 12px;">Pilih</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#kotaSpm" role="button" aria-expanded="false" aria-controls="kotaSpm">
                                    <div class="col-10">
                                        Kabupaten/Kota
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="row collapse show " id="kotaSpm">
                                    <div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Bener Meriah</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Kota Banda Aceh</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Kota Lhokseumawe</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Gayo Luwes</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Aceh Besar</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class=" border p-0">
                                                    <label for=""  class="ml-2 my-1">Aceh Selatan</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row p-1">
                                            <div class="col-6">
                                                <div class="dropright btn-group">
                                                    <button class="btn btn-transparent" type="button" data-toggle="dropdown">Lihat Selengkapnya <i class="fa-solid fa-angle-right"></i></button>
                                                    <div class="dropdown-menu ml-4">
                                                        <div class="content container">
                                                            <div class="row p-3">
                                                                <div class="col-5 my-auto">
                                                                    <label for="">Kabupaten/Kota</label>
                                                                </div>
                                                                <div class="col-7">
                                                                    <div class="input-group">
                                                                        <input type="text" style="border: none;" class="form-control bg-white" placeholder="Cari disini....">
                                                                        <button type="button" class="btn btn-transparent">
                                                                            <i class="fa fa-search " aria-hidden="true" style="color: #017632; outline:none; border: none;"></i>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="list p-3" style="overflow-y: scroll; overflow-x: hidden; height: 350px !important;">
                                                                <div class="header d-flex justify-content-between">
                                                                    <label style="color: #BCBABA; font-size: 0.9rem">Kabupaten</label>
                                                                    <label style="color: #17A051; font-size: 0.9rem">
                                                                        <button id="kabList" class="text-success border-0 bg-transparent select-all">Pilih Semua</button>
                                                                    </label>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Bener Meriah</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Kota Banda Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Kota Lhokseumawe</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Gayo Luwes</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh Besar</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class=" border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-2"></div>
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Bener Meriah</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Kota Banda Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota
                                                                                                Lhokseumawe</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kabupaten"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Gayo
                                                                                                Luwes</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kabupaten"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Besar</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kabupaten"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class=" border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="header d-flex justify-content-between mt-2">
                                                                    <label
                                                                        style="color: #BCBABA; font-size: 0.9rem">Kota</label>
                                                                    <label style="color: #17A051; font-size: 0.9rem">
                                                                        <button id="kotaList"
                                                                            class="text-success border-0 bg-transparent select-all">Pilih
                                                                            Semua</button>
                                                                    </label>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Bener
                                                                                                Meriah</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota Banda
                                                                                                Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota
                                                                                                Lhokseumawe</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Gayo
                                                                                                Luwes</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Besar</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class=" border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-2"></div>
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Bener
                                                                                                Meriah</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota Banda
                                                                                                Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota
                                                                                                Lhokseumawe</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Gayo
                                                                                                Luwes</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Besar</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class=" border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-success ml-auto mr-5 my-2 px-5 py-1 "
                                                                    style="background-color: #1CB05B; width: 90px; font-size: 12px;">Pilih</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-10  ">
                            <div class="row   ">
                                <div class="overflow-auto  mt-1" style="width: 100%; ">
                                    <div class="col-12 ">
                                        <table class="table table-borderless table-striped" style="width: 100%; border: 0;" id="spm">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th rowspan="2" class="text-center">No</th>
                                                    <th rowspan="2">Provinsi</th>
                                                    <th colspan="3" class="text-center">Kitab Yang Digunakan Oleh Lembaga</th>
                                                </tr>
                                                <tr>
                                                    <th class="text-center" style="background-color: #F8A500; border: 0 !important;">Lembaga Ula</th>
                                                    <th class="text-center" style="background-color: #F8A500; border: 0;">Lembaga Wustha</th>
                                                    <th class="text-center" style="background-color: #F8A500; border: 0;">Lembaga Ulya</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_spm as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('direktorat.daftar_kurikulum_spm') }}" class="text-decoration-none">{{ $v['provinsi'] }}</a></td>
                                                    <td class="text-center">{{ $v['lembaga_ula'] }}</td>
                                                    <td class="text-center">{{ $v['lembaga_wustha'] }}</td>
                                                    <td class="text-center">{{ $v['lembaga_ulya'] }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
            {{-- // Tab SPM --}}
            {{-- // Tab Ma'hadaly --}}
            <div class="tab-pane fade container " id="nav-mahadaly" style="box-shadow: none;" role="tabpanel"
                    aria-labelledby="nav-mahadaly-tab">
                    <div class="col-12">
                    </div>
                    <div class="row ">
                        <div class="col-2 ">
                            <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none " data-toggle="collapse" href="#provinsiMahadaly" role="button" aria-expanded="false" aria-controls="provinsiMahadaly">
                                    <div class="col-10">
                                        Provinsi
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="row collapse show " id="provinsiMahadaly">
                                    <div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Aceh</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Sumatera Utara</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Sumatera Barat</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Sumatera Selatan</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Jawa Barat</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class=" border p-0">
                                                    <label for=""  class="ml-2 my-1">DKI
                                                        Jakarta</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row p-1">
                                            <div class="col-6">
                                                <div class="dropright btn-group">
                                                    <button class="btn btn-transparent" type="button" data-toggle="dropdown">Lihat Selengkapnya <i class="fa-solid fa-angle-right"></i></button>
                                                    <div class="dropdown-menu ml-4">
                                                        <div class="content container">
                                                            <div class="row p-3">
                                                                <div class="col-5 my-auto">
                                                                    <label for="">Provinsi</label>
                                                                </div>
                                                                <div class="col-7">
                                                                    <div class="input-group">
                                                                        <input type="text" style="border: none;" class="form-control bg-white" placeholder="Cari disini....">
                                                                        <button type="button" class="btn btn-transparent">
                                                                            <i class="fa fa-search " aria-hidden="true" style="color: #017632; outline:none; border: none;"></i>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="list p-3" style="overflow-y: scroll; overflow-x: hidden; height: 350px !important;">
                                                                <div class="header d-flex justify-content-end">
                                                                    <label style="color: #17A051; font-size: 0.9rem">
                                                                        <button id="selectProv" class="text-success border-0 bg-transparent select-all">Pilih Semua</button>
                                                                    </label>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Utara</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Barat</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Jawa Barat</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class=" border p-0">
                                                                                            <label for="" class="ml-2 my-1">DKI Jakarta</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-2"></div>
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Utara</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Barat</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Jawa Barat</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class=" border p-0">
                                                                                            <label for="" class="ml-2 my-1">DKI Jakarta</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-success ml-auto mr-5 my-2 px-5 py-1 "
                                                                    style="background-color: #1CB05B; width: 90px; font-size: 12px;">Pilih</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#kotaMahadaly" role="button" aria-expanded="false" aria-controls="kotaMahadaly">
                                    <div class="col-10">
                                        Kabupaten/Kota
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="row collapse show " id="kotaMahadaly">
                                    <div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Bener Meriah</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Kota Banda Aceh</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Kota Lhokseumawe</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Gayo Luwes</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Aceh Besar</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class=" border p-0">
                                                    <label for=""  class="ml-2 my-1">Aceh Selatan</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row p-1">
                                            <div class="col-6">
                                                <div class="dropright btn-group">
                                                    <button class="btn btn-transparent" type="button" data-toggle="dropdown">Lihat Selengkapnya <i class="fa-solid fa-angle-right"></i></button>
                                                    <div class="dropdown-menu ml-4">
                                                        <div class="content container">
                                                            <div class="row p-3">
                                                                <div class="col-5 my-auto">
                                                                    <label for="">Kabupaten/Kota</label>
                                                                </div>
                                                                <div class="col-7">
                                                                    <div class="input-group">
                                                                        <input type="text" style="border: none;" class="form-control bg-white" placeholder="Cari disini....">
                                                                        <button type="button" class="btn btn-transparent">
                                                                            <i class="fa fa-search " aria-hidden="true" style="color: #017632; outline:none; border: none;"></i>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="list p-3" style="overflow-y: scroll; overflow-x: hidden; height: 350px !important;">
                                                                <div class="header d-flex justify-content-between">
                                                                    <label style="color: #BCBABA; font-size: 0.9rem">Kabupaten</label>
                                                                    <label style="color: #17A051; font-size: 0.9rem">
                                                                        <button id="kabList" class="text-success border-0 bg-transparent select-all">Pilih Semua</button>
                                                                    </label>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Bener Meriah</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Kota Banda Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Kota Lhokseumawe</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Gayo Luwes</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh Besar</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class=" border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-2"></div>
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Bener Meriah</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Kota Banda Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota
                                                                                                Lhokseumawe</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kabupaten"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Gayo
                                                                                                Luwes</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kabupaten"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Besar</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kabupaten"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class=" border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="header d-flex justify-content-between mt-2">
                                                                    <label
                                                                        style="color: #BCBABA; font-size: 0.9rem">Kota</label>
                                                                    <label style="color: #17A051; font-size: 0.9rem">
                                                                        <button id="kotaList"
                                                                            class="text-success border-0 bg-transparent select-all">Pilih
                                                                            Semua</button>
                                                                    </label>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Bener
                                                                                                Meriah</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota Banda
                                                                                                Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota
                                                                                                Lhokseumawe</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Gayo
                                                                                                Luwes</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Besar</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class=" border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-2"></div>
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Bener
                                                                                                Meriah</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota Banda
                                                                                                Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota
                                                                                                Lhokseumawe</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Gayo
                                                                                                Luwes</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Besar</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class=" border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-success ml-auto mr-5 my-2 px-5 py-1 "
                                                                    style="background-color: #1CB05B; width: 90px; font-size: 12px;">Pilih</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-10  ">
                            <div class="row   ">
                                <div class="overflow-auto  mt-1" style="width: 1700px; ">
                                    <div class="col-12 ">
                                        <table class="table table-borderless table-striped " style="width: 100%; border: 0;" id="mahadaly">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th class="text-center">No</th>
                                                    <th>Provinsi</th>
                                                    <th class="text-center">Jumlah Lembaga Ma'had Aly</th>
                                                    <th class="text-center">Jenis Kitab Yang Digunakan Oleh Lembaga</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_mahadaly as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('direktorat.daftar_kurikulum_mahadaly') }}" class="text-decoration-none">{{ $v['provinsi'] }}</a></td>
                                                    <td class="text-center">{{ $v['jumlah_lembaga'] }}</td>
                                                    <td class="text-center">{{ $v['jenis_kitab'] }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
            {{-- // Tab Ma'hadaly --}}
            {{-- // Tab LPQ --}}
            <div class="tab-pane fade container " id="nav-lpq" style="box-shadow: none;" role="tabpanel"
                    aria-labelledby="nav-lpq-tab">
                    <div class="col-12">
                    </div>
                    <div class="row ">
                        <div class="col-2 ">
                            <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none " data-toggle="collapse" href="#provinsiLpq" role="button" aria-expanded="false" aria-controls="provinsiLpq">
                                    <div class="col-10">
                                        Provinsi
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="row collapse show " id="provinsiLpq">
                                    <div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Aceh</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Sumatera Utara</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Sumatera Barat</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Sumatera Selatan</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Jawa Barat</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class=" border p-0">
                                                    <label for=""  class="ml-2 my-1">DKI
                                                        Jakarta</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row p-1">
                                            <div class="col-6">
                                                <div class="dropright btn-group">
                                                    <button class="btn btn-transparent" type="button" data-toggle="dropdown">Lihat Selengkapnya <i class="fa-solid fa-angle-right"></i></button>
                                                    <div class="dropdown-menu ml-4">
                                                        <div class="content container">
                                                            <div class="row p-3">
                                                                <div class="col-5 my-auto">
                                                                    <label for="">Provinsi</label>
                                                                </div>
                                                                <div class="col-7">
                                                                    <div class="input-group">
                                                                        <input type="text" style="border: none;" class="form-control bg-white" placeholder="Cari disini....">
                                                                        <button type="button" class="btn btn-transparent">
                                                                            <i class="fa fa-search " aria-hidden="true" style="color: #017632; outline:none; border: none;"></i>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="list p-3" style="overflow-y: scroll; overflow-x: hidden; height: 350px !important;">
                                                                <div class="header d-flex justify-content-end">
                                                                    <label style="color: #17A051; font-size: 0.9rem">
                                                                        <button id="selectProv" class="text-success border-0 bg-transparent select-all">Pilih Semua</button>
                                                                    </label>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Utara</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Barat</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Jawa Barat</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class=" border p-0">
                                                                                            <label for="" class="ml-2 my-1">DKI Jakarta</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-2"></div>
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Utara</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Barat</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Jawa Barat</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class=" border p-0">
                                                                                            <label for="" class="ml-2 my-1">DKI Jakarta</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-success ml-auto mr-5 my-2 px-5 py-1 "
                                                                    style="background-color: #1CB05B; width: 90px; font-size: 12px;">Pilih</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#kotaLpq" role="button" aria-expanded="false" aria-controls="kotaLpq">
                                    <div class="col-10">
                                        Kabupaten/Kota
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="row collapse show " id="kotaLpq">
                                    <div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Bener Meriah</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Kota Banda Aceh</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Kota Lhokseumawe</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Gayo Luwes</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Aceh Besar</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class=" border p-0">
                                                    <label for=""  class="ml-2 my-1">Aceh Selatan</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row p-1">
                                            <div class="col-6">
                                                <div class="dropright btn-group">
                                                    <button class="btn btn-transparent" type="button" data-toggle="dropdown">Lihat Selengkapnya <i class="fa-solid fa-angle-right"></i></button>
                                                    <div class="dropdown-menu ml-4">
                                                        <div class="content container">
                                                            <div class="row p-3">
                                                                <div class="col-5 my-auto">
                                                                    <label for="">Kabupaten/Kota</label>
                                                                </div>
                                                                <div class="col-7">
                                                                    <div class="input-group">
                                                                        <input type="text" style="border: none;" class="form-control bg-white" placeholder="Cari disini....">
                                                                        <button type="button" class="btn btn-transparent">
                                                                            <i class="fa fa-search " aria-hidden="true" style="color: #017632; outline:none; border: none;"></i>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="list p-3" style="overflow-y: scroll; overflow-x: hidden; height: 350px !important;">
                                                                <div class="header d-flex justify-content-between">
                                                                    <label style="color: #BCBABA; font-size: 0.9rem">Kabupaten</label>
                                                                    <label style="color: #17A051; font-size: 0.9rem">
                                                                        <button id="kabList" class="text-success border-0 bg-transparent select-all">Pilih Semua</button>
                                                                    </label>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Bener Meriah</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Kota Banda Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Kota Lhokseumawe</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Gayo Luwes</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh Besar</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class=" border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-2"></div>
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Bener Meriah</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Kota Banda Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota
                                                                                                Lhokseumawe</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kabupaten"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Gayo
                                                                                                Luwes</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kabupaten"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Besar</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kabupaten"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class=" border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="header d-flex justify-content-between mt-2">
                                                                    <label
                                                                        style="color: #BCBABA; font-size: 0.9rem">Kota</label>
                                                                    <label style="color: #17A051; font-size: 0.9rem">
                                                                        <button id="kotaList"
                                                                            class="text-success border-0 bg-transparent select-all">Pilih
                                                                            Semua</button>
                                                                    </label>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Bener
                                                                                                Meriah</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota Banda
                                                                                                Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota
                                                                                                Lhokseumawe</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Gayo
                                                                                                Luwes</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Besar</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class=" border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-2"></div>
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Bener
                                                                                                Meriah</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota Banda
                                                                                                Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota
                                                                                                Lhokseumawe</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Gayo
                                                                                                Luwes</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Besar</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class=" border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-success ml-auto mr-5 my-2 px-5 py-1 "
                                                                    style="background-color: #1CB05B; width: 90px; font-size: 12px;">Pilih</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-10 ">
                            <div class="row ">
                                <div class="overflow-auto  mt-1" style="width: 100%; ">
                                    <div class="col-12 ">
                                        <table class="table table-borderless table-striped" style="width: 100%; border: 0;" id="lpq">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th rowspan="2" class="text-center">No</th>
                                                    <th rowspan="2">Provinsi</th>
                                                    <th colspan="5" class="text-center">Kitab Yang Digunakan Oleh Lembaga</th>
                                                </tr>
                                                <tr>
                                                    <th class="text-center" style="background-color: #F8A500; border: 0 !important;">TKQ</th>
                                                    <th class="text-center" style="background-color: #F8A500;">TPQ</th>
                                                    <th class="text-center" style="background-color: #F8A500;">TQA</th>
                                                    <th class="text-center" style="background-color: #F8A500;">RTQ</th>
                                                    <th class="text-center" style="background-color: #F8A500;">PAUD Q</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_lpq as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('direktorat.daftar_kurikulum_lpq') }}" class="text-decoration-none">{{ $v['provinsi'] }}</a></td>
                                                    <td class="text-center">{{ $v['tkq'] }}</td>
                                                    <td class="text-center">{{ $v['tpq'] }}</td>
                                                    <td class="text-center">{{ $v['tqa'] }}</td>
                                                    <td class="text-center">{{ $v['rtq'] }}</td>
                                                    <td class="text-center">{{ $v['paud_q'] }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
            {{-- // Tab LPQ --}}
            {{-- // Tab MDT --}}
            <div class="tab-pane fade container " id="nav-mdt" style="box-shadow: none;" role="tabpanel"
                    aria-labelledby="nav-mdt-tab">
                    <div class="col-12">
                    </div>
                    <div class="row ">
                        <div class="col-2 ">
                            <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none " data-toggle="collapse" href="#provinsiMdt" role="button" aria-expanded="false" aria-controls="provinsiMdt">
                                    <div class="col-10">
                                        Provinsi
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="row collapse show " id="provinsiMdt">
                                    <div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Aceh</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Sumatera Utara</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Sumatera Barat</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Sumatera Selatan</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Jawa Barat</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class=" border p-0">
                                                    <label for=""  class="ml-2 my-1">DKI
                                                        Jakarta</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row p-1">
                                            <div class="col-6">
                                                <div class="dropright btn-group">
                                                    <button class="btn btn-transparent" type="button" data-toggle="dropdown">Lihat Selengkapnya <i class="fa-solid fa-angle-right"></i></button>
                                                    <div class="dropdown-menu ml-4">
                                                        <div class="content container">
                                                            <div class="row p-3">
                                                                <div class="col-5 my-auto">
                                                                    <label for="">Provinsi</label>
                                                                </div>
                                                                <div class="col-7">
                                                                    <div class="input-group">
                                                                        <input type="text" style="border: none;" class="form-control bg-white" placeholder="Cari disini....">
                                                                        <button type="button" class="btn btn-transparent">
                                                                            <i class="fa fa-search " aria-hidden="true" style="color: #017632; outline:none; border: none;"></i>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="list p-3" style="overflow-y: scroll; overflow-x: hidden; height: 350px !important;">
                                                                <div class="header d-flex justify-content-end">
                                                                    <label style="color: #17A051; font-size: 0.9rem">
                                                                        <button id="selectProv" class="text-success border-0 bg-transparent select-all">Pilih Semua</button>
                                                                    </label>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Utara</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Barat</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Jawa Barat</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class=" border p-0">
                                                                                            <label for="" class="ml-2 my-1">DKI Jakarta</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-2"></div>
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Utara</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Barat</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Jawa Barat</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class=" border p-0">
                                                                                            <label for="" class="ml-2 my-1">DKI Jakarta</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-success ml-auto mr-5 my-2 px-5 py-1 "
                                                                    style="background-color: #1CB05B; width: 90px; font-size: 12px;">Pilih</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#kotaMdt" role="button" aria-expanded="false" aria-controls="kotaMdt">
                                    <div class="col-10">
                                        Kabupaten/Kota
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="row collapse show " id="kotaMdt">
                                    <div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Bener Meriah</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Kota Banda Aceh</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Kota Lhokseumawe</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Gayo Luwes</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Aceh Besar</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class=" border p-0">
                                                    <label for=""  class="ml-2 my-1">Aceh Selatan</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row p-1">
                                            <div class="col-6">
                                                <div class="dropright btn-group">
                                                    <button class="btn btn-transparent" type="button" data-toggle="dropdown">Lihat Selengkapnya <i class="fa-solid fa-angle-right"></i></button>
                                                    <div class="dropdown-menu ml-4">
                                                        <div class="content container">
                                                            <div class="row p-3">
                                                                <div class="col-5 my-auto">
                                                                    <label for="">Kabupaten/Kota</label>
                                                                </div>
                                                                <div class="col-7">
                                                                    <div class="input-group">
                                                                        <input type="text" style="border: none;" class="form-control bg-white" placeholder="Cari disini....">
                                                                        <button type="button" class="btn btn-transparent">
                                                                            <i class="fa fa-search " aria-hidden="true" style="color: #017632; outline:none; border: none;"></i>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="list p-3" style="overflow-y: scroll; overflow-x: hidden; height: 350px !important;">
                                                                <div class="header d-flex justify-content-between">
                                                                    <label style="color: #BCBABA; font-size: 0.9rem">Kabupaten</label>
                                                                    <label style="color: #17A051; font-size: 0.9rem">
                                                                        <button id="kabList" class="text-success border-0 bg-transparent select-all">Pilih Semua</button>
                                                                    </label>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Bener Meriah</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Kota Banda Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Kota Lhokseumawe</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Gayo Luwes</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh Besar</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class=" border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-2"></div>
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Bener Meriah</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Kota Banda Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota
                                                                                                Lhokseumawe</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kabupaten"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Gayo
                                                                                                Luwes</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kabupaten"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Besar</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kabupaten"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class=" border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="header d-flex justify-content-between mt-2">
                                                                    <label
                                                                        style="color: #BCBABA; font-size: 0.9rem">Kota</label>
                                                                    <label style="color: #17A051; font-size: 0.9rem">
                                                                        <button id="kotaList"
                                                                            class="text-success border-0 bg-transparent select-all">Pilih
                                                                            Semua</button>
                                                                    </label>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Bener
                                                                                                Meriah</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota Banda
                                                                                                Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota
                                                                                                Lhokseumawe</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Gayo
                                                                                                Luwes</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Besar</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class=" border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-2"></div>
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Bener
                                                                                                Meriah</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota Banda
                                                                                                Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota
                                                                                                Lhokseumawe</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Gayo
                                                                                                Luwes</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Besar</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class=" border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-success ml-auto mr-5 my-2 px-5 py-1 "
                                                                    style="background-color: #1CB05B; width: 90px; font-size: 12px;">Pilih</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-10  ">
                            <div class="row   ">
                                <div class="overflow-auto  mt-1" style="width: 100%; ">
                                    <div class="col-12 ">
                                        <table class="table table-borderless table-striped" style="width: 100%; border: 0;" id="mdt">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th rowspan="2" class="text-center">No</th>
                                                    <th rowspan="2">Provinsi</th>
                                                    <th colspan="3" class="text-center">Kitab Yang Digunakan Oleh Lembaga</th>
                                                </tr>
                                                <tr>
                                                    <th class="text-center" style="background-color: #F8A500; border: 0 !important;">Lembaga Ula</th>
                                                    <th class="text-center" style="background-color: #F8A500;">Lembaga Wustha</th>
                                                    <th class="text-center" style="background-color: #F8A500;">Lembaga Ulya</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_mdt as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('direktorat.daftar_kurikulum_mdt') }}" class="text-decoration-none">{{ $v['provinsi'] }}</a></td>
                                                    <td class="text-center">{{ $v['lembaga_ula'] }}</td>
                                                    <td class="text-center">{{ $v['lembaga_wustha'] }}</td>
                                                    <td class="text-center">{{ $v['lembaga_ulya'] }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
            {{-- // Tab MDT --}}
            {{-- // Tab Kesetaraan --}}
            <div class="tab-pane fade container " id="nav-kesetaraan" style="box-shadow: none;" role="tabpanel"
                    aria-labelledby="nav-kesetaraan-tab">
                    <div class="col-12">
                    </div>
                    <div class="row ">
                        <div class="col-2 ">
                            <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none " data-toggle="collapse" href="#provinsiKesetaraan" role="button" aria-expanded="false" aria-controls="provinsiKesetaraan">
                                    <div class="col-10">
                                        Provinsi
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="row collapse show " id="provinsiKesetaraan">
                                    <div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Aceh</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Sumatera Utara</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Sumatera Barat</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Sumatera Selatan</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Jawa Barat</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                    type="checkbox"
                                                    style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class=" border p-0">
                                                    <label for=""  class="ml-2 my-1">DKI
                                                        Jakarta</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row p-1">
                                            <div class="col-6">
                                                <div class="dropright btn-group">
                                                    <button class="btn btn-transparent" type="button" data-toggle="dropdown">Lihat Selengkapnya <i class="fa-solid fa-angle-right"></i></button>
                                                    <div class="dropdown-menu ml-4">
                                                        <div class="content container">
                                                            <div class="row p-3">
                                                                <div class="col-5 my-auto">
                                                                    <label for="">Provinsi</label>
                                                                </div>
                                                                <div class="col-7">
                                                                    <div class="input-group">
                                                                        <input type="text" style="border: none;" class="form-control bg-white" placeholder="Cari disini....">
                                                                        <button type="button" class="btn btn-transparent">
                                                                            <i class="fa fa-search " aria-hidden="true" style="color: #017632; outline:none; border: none;"></i>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="list p-3" style="overflow-y: scroll; overflow-x: hidden; height: 350px !important;">
                                                                <div class="header d-flex justify-content-end">
                                                                    <label style="color: #17A051; font-size: 0.9rem">
                                                                        <button id="selectProv" class="text-success border-0 bg-transparent select-all">Pilih Semua</button>
                                                                    </label>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Utara</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Barat</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Jawa Barat</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class=" border p-0">
                                                                                            <label for="" class="ml-2 my-1">DKI Jakarta</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-2"></div>
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Utara</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Barat</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Sumatera Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Jawa Barat</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control provinsi" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class=" border p-0">
                                                                                            <label for="" class="ml-2 my-1">DKI Jakarta</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-success ml-auto mr-5 my-2 px-5 py-1 "
                                                                    style="background-color: #1CB05B; width: 90px; font-size: 12px;">Pilih</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#kotaKesetaraan" role="button" aria-expanded="false" aria-controls="kotaKesetaraan">
                                    <div class="col-10">
                                        Kabupaten/Kota
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="row collapse show " id="kotaKesetaraan">
                                    <div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Bener Meriah</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Kota Banda Aceh</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Kota Lhokseumawe</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Gayo Luwes</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Aceh Besar</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control potensi-unggulan" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class=" border p-0">
                                                    <label for=""  class="ml-2 my-1">Aceh Selatan</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row p-1">
                                            <div class="col-6">
                                                <div class="dropright btn-group">
                                                    <button class="btn btn-transparent" type="button" data-toggle="dropdown">Lihat Selengkapnya <i class="fa-solid fa-angle-right"></i></button>
                                                    <div class="dropdown-menu ml-4">
                                                        <div class="content container">
                                                            <div class="row p-3">
                                                                <div class="col-5 my-auto">
                                                                    <label for="">Kabupaten/Kota</label>
                                                                </div>
                                                                <div class="col-7">
                                                                    <div class="input-group">
                                                                        <input type="text" style="border: none;" class="form-control bg-white" placeholder="Cari disini....">
                                                                        <button type="button" class="btn btn-transparent">
                                                                            <i class="fa fa-search " aria-hidden="true" style="color: #017632; outline:none; border: none;"></i>
                                                                        </button>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="list p-3" style="overflow-y: scroll; overflow-x: hidden; height: 350px !important;">
                                                                <div class="header d-flex justify-content-between">
                                                                    <label style="color: #BCBABA; font-size: 0.9rem">Kabupaten</label>
                                                                    <label style="color: #17A051; font-size: 0.9rem">
                                                                        <button id="kabList" class="text-success border-0 bg-transparent select-all">Pilih Semua</button>
                                                                    </label>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Bener Meriah</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Kota Banda Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Kota Lhokseumawe</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Gayo Luwes</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh Besar</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class=" border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-2"></div>
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;" class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Bener Meriah</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for="" class="ml-2 my-1">Kota Banda Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan" class="form-control kabupaten" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota
                                                                                                Lhokseumawe</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kabupaten"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Gayo
                                                                                                Luwes</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kabupaten"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Besar</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kabupaten"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class=" border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="header d-flex justify-content-between mt-2">
                                                                    <label
                                                                        style="color: #BCBABA; font-size: 0.9rem">Kota</label>
                                                                    <label style="color: #17A051; font-size: 0.9rem">
                                                                        <button id="kotaList"
                                                                            class="text-success border-0 bg-transparent select-all">Pilih
                                                                            Semua</button>
                                                                    </label>
                                                                </div>
                                                                <div class="row">
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Bener
                                                                                                Meriah</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota Banda
                                                                                                Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota
                                                                                                Lhokseumawe</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Gayo
                                                                                                Luwes</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Besar</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class=" border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-2"></div>
                                                                    <div class="col-5">
                                                                        <div class="row">
                                                                            <div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Bener
                                                                                                Meriah</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota Banda
                                                                                                Aceh</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Kota
                                                                                                Lhokseumawe</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Gayo
                                                                                                Luwes</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto  ">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class="border p-0">
                                                                                            <label for=""
                                                                                                class="ml-2 my-1">Aceh
                                                                                                Besar</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                                <div class="row  p-1 mb-1 ">
                                                                                    <div class="ml-4 col-1 my-auto">
                                                                                        <input name="potensi_unggulan"
                                                                                            class="form-control kota"
                                                                                            type="checkbox"
                                                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                    </div>
                                                                                    <div class="col-9 ml-2">
                                                                                        <span style="border-radius: 5px;"
                                                                                            class=" border p-0">
                                                                                            <label for="" class="ml-2 my-1">Aceh Selatan</label>
                                                                                        </span>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-success ml-auto mr-5 my-2 px-5 py-1 "
                                                                    style="background-color: #1CB05B; width: 90px; font-size: 12px;">Pilih</button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-10  ">
                            <div class="row   ">
                                <div class="overflow-auto  mt-1" style="width: 100%; ">
                                    <div class="col-12 ">
                                        <table class="table table-borderless table-striped" style="width: 100%; border: 0;" id="kesetaraan">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th rowspan="2" class="text-center">No</th>
                                                    <th rowspan="2">Provinsi</th>
                                                    <th colspan="3" class="text-center">Kitab Yang Digunakan Oleh Lembaga</th>
                                                </tr>
                                                <tr>
                                                    <th class="text-center" style="background-color: #F8A500; border: 0 !important;">Lembaga Ula</th>
                                                    <th class="text-center" style="background-color: #F8A500; ">Lembaga Wustha</th>
                                                    <th class="text-center" style="background-color: #F8A500; ">Lembaga Ulya</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_kesetaraan as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('direktorat.daftar_kurikulum_kesetaraan') }}" class="text-decoration-none">{{ $v['provinsi'] }}</a></td>
                                                    <td class="text-center">{{ $v['lembaga_ula'] }}</td>
                                                    <td class="text-center">{{ $v['lembaga_wustha'] }}</td>
                                                    <td class="text-center">{{ $v['lembaga_ulya'] }}</td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
            </div>
            {{-- // Tab Kesetaraan --}}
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
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file ',text: 'Download' },
            ]
        });
        $('div.pesantren').html('<h3 class="text-dark  font-weight-bold" style="margin-bottom: -20px;">Data Kurikulum Pesantren </h3>');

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
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file ',text: 'Download' },
            ]
        });
        $('div.pdf').html('<h3 class="text-dark  font-weight-bold" style="margin-bottom: -20px;">Data Kurikulum PDF </h3>');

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
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file ',text: 'Download' },
            ]
        });
        $('div.spm').html('<h3 class="text-dark  font-weight-bold" style="margin-bottom: -20px;">Data Kurikulum SPM </h3>');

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
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file ',text: 'Download' },
            ]
        });
        $('div.mahadaly').html("<h3 class='text-dark  font-weight-bold' style='margin-bottom: -20px;'>Data Kurikulum Ma'had Aly </h3>");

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
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file ',text: 'Download' },
            ]
        });
        $('div.lpq').html("<h3 class='text-dark  font-weight-bold' style='margin-bottom: -20px;'>Data Kurikulum LPQ</h3>");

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
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file ',text: 'Download' },
            ]
        });
        $('div.mdt').html("<h3 class='text-dark  font-weight-bold' style='margin-bottom: -20px;'>Data Kurikulum MDT</h3>");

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
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file ',text: 'Download' },
            ]
        });
        $('div.kesetaraan').html("<h3 class='text-dark  font-weight-bold' style='margin-bottom: -20px;'>Data Kurikulum Kesetaraan</h3>");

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
        $("#selectProv").on("click", function() {
            $(".provinsi").prop("checked", !clicked);
            clicked = !clicked;
            this.innerHTML = clicked ? 'Deselect' : 'Pilih Semua';
        });
        $('.select-all').click(function(e) {
            e.stopPropagation();
        });
    });
</script>
@endpush
