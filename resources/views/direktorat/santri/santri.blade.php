@extends('layouts.direktoratv2')

@push('css')
<link rel="stylesheet" href="{{ asset('asset_direktorat/css/santri.css') }}">
@endpush
@section('content')
<div class="side-app mx-5 mt-2" style="margin-top: -85px;">
    <!-- page-header -->
    <div class="d-flex justify-content-center mb-5 " style="border-radius: 10px;">
        <div class="w-100   p-3 mb-5 bg-body "
            style="height: 290px; background-color: rgb(255, 255, 255);  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); border-radius: 12px;">
            <div class="mx-2  justify-content-center">
                <span class="text-center p-2">
                    <h2 class=" mb-3 mt-1 d-flex justify-content-center">
                        <p class="text-dark font-weight800">Santri </p>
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
                            <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#jumlahSantripesantren" role="button" aria-expanded="false" aria-controls="jumlahSantripesantren">
                                <div class="col-10">
                                    Jumlah Santri
                                </div>
                                <div class="col-2">
                                    <i class="fas fa-angle-down"></i>
                                </div>
                            </a>
                            <div class="col-12 p-2 collapse show" id="jumlahSantripesantren">
                                <div>
                                    <div class="input-group mb-1">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon1"><i
                                                    class="fa-solid fa-less-than-equal"></i></span>
                                        </div>
                                        <input type="text" class="font-size12 form-control"
                                            placeholder="Santri minimal..." aria-label="Username"
                                            aria-describedby="basic-addon1">
                                    </div>
                                    <div class="input-group mb-1">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon1"><i
                                                    class="fa-solid fa-greater-than-equal"></i></span>
                                        </div>
                                        <input type="text" class="font-size12 form-control"
                                            placeholder="Santri maksimal..." aria-label="Username"
                                            aria-describedby="basic-addon1">
                                    </div>
                                    <a href="" class="text-decoration-none">
                                        <div class="mt-2 rounded-3  w-100 p-2 text-dark"
                                            style="background-color: rgb(222, 224, 226)">
                                            100-500
                                        </div>
                                    </a>
                                    <a href="" class="text-decoration-none">
                                        <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                            500-1000
                                        </div>
                                    </a>
                                    <a href="" class="text-decoration-none">
                                        <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                            1000-1500
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                            <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#provinsipesantren" role="button" aria-expanded="false" aria-controls="provinsipesantren">
                                <div class="col-10">
                                    Provinsi
                                </div>
                                <div class="col-2">
                                    <i class="fas fa-angle-down"></i>
                                </div>
                            </a>
                            <div class="row collapse show" id="provinsipesantren">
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
                            <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#kotapesantren" role="button" aria-expanded="false" aria-controls="kotapesantren">
                                <div class="col-10">
                                    Kabupaten/Kota
                                </div>
                                <div class="col-2">
                                    <i class="fas fa-angle-down"></i>
                                </div>
                            </a>
                            <div class="row collapse show" id="kotapesantren">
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
                        <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                            <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#genderpesantren" role="button" aria-expanded="false" aria-controls="genderpesantren">
                                <div class="col-10">
                                    Jenis Kelamin
                                </div>
                                <div class="col-2">
                                    <i class="fas fa-angle-down"></i>
                                </div>
                            </a>
                            <label>
                                <button id="semuaGender" class="text-success border-0 bg-transparent">Pilih Semua</button>
                            </label>
                            <div class="row collapse show" id="genderpesantren">
                                <div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto">
                                            <input name="potensi_unggulan" class="form-control gender" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Laki-laki</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto  ">
                                            <input name="potensi_unggulan" class="form-control gender" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Perempuan &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                            </span>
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
                                    <table class="table table-borderless table-striped" style="width: 1700px; border: 0;" id="ustadz">
                                        <thead class=" text-light font-weight-light">
                                            <tr>
                                                <th class="text-center">No</th>
                                                <th>Provinsi</th>
                                                <th class="text-center">Mukim</th>
                                                <th class="text-center">Tidak Mukim</th>
                                                <th class="text-center">Laki-Laki </th>
                                                <th class="text-center">Perempuan</th>
                                                <th class="text-center">Jumlah Santri</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data as $v)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td><a href="{{ route('direktorat.daftar_sebaran_santri') }}" class="text-decoration-none">{{ $v['provinsi'] }}</a></td>
                                                <td class="text-center">{{ $v['mukim'] }}</td>
                                                <td class="text-center">{{ $v['tidak_mukim'] }}</td>
                                                <td class="text-center">{{ $v['laki_laki'] }}</td>
                                                <td class="text-center">{{ $v['perempuan'] }}</td>
                                                <td class="text-center">{{ $v['jumlah_santri'] }}</td>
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
                            <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#jumlahSantripdf" role="button" aria-expanded="false" aria-controls="jumlahSantripdf">
                                <div class="col-10">
                                    Jumlah Santri
                                </div>
                                <div class="col-2">
                                    <i class="fas fa-angle-down"></i>
                                </div>
                            </a>
                            <div class="col-12 p-2 collapse show" id="jumlahSantripdf">
                                <div>
                                    <div class="input-group mb-1">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon1"><i
                                                    class="fa-solid fa-less-than-equal"></i></span>
                                        </div>
                                        <input type="text" class="font-size12 form-control"
                                            placeholder="Santri minimal..." aria-label="Username"
                                            aria-describedby="basic-addon1">
                                    </div>
                                    <div class="input-group mb-1">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon1"><i
                                                    class="fa-solid fa-greater-than-equal"></i></span>
                                        </div>
                                        <input type="text" class="font-size12 form-control"
                                            placeholder="Santri maksimal..." aria-label="Username"
                                            aria-describedby="basic-addon1">
                                    </div>
                                    <a href="" class="text-decoration-none">
                                        <div class="mt-2 rounded-3  w-100 p-2 text-dark"
                                            style="background-color: rgb(222, 224, 226)">
                                            100-500
                                        </div>
                                    </a>
                                    <a href="" class="text-decoration-none">
                                        <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                            500-1000
                                        </div>
                                    </a>
                                    <a href="" class="text-decoration-none">
                                        <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                            1000-1500
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div>
                        <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                            <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#provinsipdf" role="button" aria-expanded="false" aria-controls="provinsipdf">
                                <div class="col-10">
                                    Provinsi
                                </div>
                                <div class="col-2">
                                    <i class="fas fa-angle-down"></i>
                                </div>
                            </a>
                            <div class="row collapse show" id="provinsipdf">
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
                            <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#kotapdf" role="button" aria-expanded="false" aria-controls="kotapdf">
                                <div class="col-10">
                                    Kabupaten/Kota
                                </div>
                                <div class="col-2">
                                    <i class="fas fa-angle-down"></i>
                                </div>
                            </a>
                            <div class="row collapse show" id="kotapdf">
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
                        <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                            <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#genderpdf" role="button" aria-expanded="false" aria-controls="genderpdf">
                                <div class="col-10">
                                    Jenis Kelamin
                                </div>
                                <div class="col-2">
                                    <i class="fas fa-angle-down"></i>
                                </div>
                            </a>
                            <label>
                                <button id="semuaGender" class="text-success border-0 bg-transparent">Pilih Semua</button>
                            </label>
                            <div class="row collapse show" id="genderpdf">
                                <div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto">
                                            <input name="potensi_unggulan" class="form-control gender" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Laki-laki</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto  ">
                                            <input name="potensi_unggulan" class="form-control gender" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Perempuan &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                            </span>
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
                                    <table class="table table-borderless table-striped" style="width: 1700px; border: 0;" id="santri_pdf">
                                        <thead class=" text-light font-weight-light">
                                            <tr>
                                                <th class="text-center">No</th>
                                                <th>Provinsi</th>
                                                <th class="text-center">PDF Ula</th>
                                                <th class="text-center">PDF Wustha</th>
                                                <th class="text-center">PDF Ulya</th>
                                                <th class="text-center">Laki-Laki</th>
                                                <th class="text-center">Perempuan</th>
                                                <th class="text-center">Jumlah Santri</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data_pdf as $v)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td><a href="{{ route('direktorat.daftar_sebaran_santri_pdf') }}" class="text-decoration-none">{{ $v['provinsi'] }}</a></td>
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
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#jumlahSantrispm" role="button" aria-expanded="false" aria-controls="jumlahSantrispm">
                                    <div class="col-10">
                                        Jumlah Santri
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="col-12 p-2 collapse show" id="jumlahSantrispm">
                                    <div>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon1"><i
                                                        class="fa-solid fa-less-than-equal"></i></span>
                                            </div>
                                            <input type="text" class="font-size12 form-control"
                                                placeholder="Santri minimal..." aria-label="Username"
                                                aria-describedby="basic-addon1">
                                        </div>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon1"><i
                                                        class="fa-solid fa-greater-than-equal"></i></span>
                                            </div>
                                            <input type="text" class="font-size12 form-control"
                                                placeholder="Santri maksimal..." aria-label="Username"
                                                aria-describedby="basic-addon1">
                                        </div>
                                        <a href="" class="text-decoration-none">
                                            <div class="mt-2 rounded-3  w-100 p-2 text-dark"
                                                style="background-color: rgb(222, 224, 226)">
                                                100-500
                                            </div>
                                        </a>
                                        <a href="" class="text-decoration-none">
                                            <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                500-1000
                                            </div>
                                        </a>
                                        <a href="" class="text-decoration-none">
                                            <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                1000-1500
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#provinsispm" role="button" aria-expanded="false" aria-controls="provinsispm">
                                    <div class="col-10">
                                        Provinsi
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="row collapse show" id="provinsispm">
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
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#kotaspm" role="button" aria-expanded="false" aria-controls="kotaspm">
                                    <div class="col-10">
                                        Kabupaten/Kota
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="row collapse show" id="kotaspm">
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
                            <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#genderspm" role="button" aria-expanded="false" aria-controls="genderspm">
                                    <div class="col-10">
                                        Jenis Kelamin
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <label>
                                    <button id="semuaGender" class="text-success border-0 bg-transparent">Pilih Semua</button>
                                </label>
                                <div class="row collapse show" id="genderspm">
                                    <div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control gender" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Laki-laki</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control gender" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Perempuan &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                                </span>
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
                                        <table class="table table-borderless table-striped" style="width: 1700px; border: 0;" id="santri_spm">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th class="text-center">No</th>
                                                    <th>Provinsi</th>
                                                    <th class="text-center">SPM Ula</th>
                                                    <th class="text-center">SPM Wustha</th>
                                                    <th class="text-center">SPM Ulya</th>
                                                    <th class="text-center">Laki-Laki </th>
                                                    <th class="text-center">Perempuan</th>
                                                    <th class="text-center">Jumlah Santri</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_spm as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('direktorat.daftar_sebaran_santri_spm') }}" class="text-decoration-none">{{ $v['provinsi'] }}</a></td>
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
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#jumlahSantrimahadaly" role="button" aria-expanded="false" aria-controls="jumlahSantrimahadaly">
                                    <div class="col-10">
                                        Jumlah Santri
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="col-12 p-2 collapse show" id="jumlahSantrimahadaly">
                                    <div>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon1"><i
                                                        class="fa-solid fa-less-than-equal"></i></span>
                                            </div>
                                            <input type="text" class="font-size12 form-control"
                                                placeholder="Santri minimal..." aria-label="Username"
                                                aria-describedby="basic-addon1">
                                        </div>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon1"><i
                                                        class="fa-solid fa-greater-than-equal"></i></span>
                                            </div>
                                            <input type="text" class="font-size12 form-control"
                                                placeholder="Santri maksimal..." aria-label="Username"
                                                aria-describedby="basic-addon1">
                                        </div>
                                        <a href="" class="text-decoration-none">
                                            <div class="mt-2 rounded-3  w-100 p-2 text-dark"
                                                style="background-color: rgb(222, 224, 226)">
                                                100-500
                                            </div>
                                        </a>
                                        <a href="" class="text-decoration-none">
                                            <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                500-1000
                                            </div>
                                        </a>
                                        <a href="" class="text-decoration-none">
                                            <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                1000-1500
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#provinsimahadaly" role="button" aria-expanded="false" aria-controls="provinsimahadaly">
                                    <div class="col-10">
                                        Provinsi
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="row collapse show" id="provinsimahadaly">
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
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#kotamahadaly" role="button" aria-expanded="false" aria-controls="kotamahadaly">
                                    <div class="col-10">
                                        Kabupaten/Kota
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="row collapse show" id="kotamahadaly">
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
                            <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#gendermahadaly" role="button" aria-expanded="false" aria-controls="gendermahadaly">
                                    <div class="col-10">
                                        Jenis Kelamin
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <label>
                                    <button id="semuaGender" class="text-success border-0 bg-transparent">Pilih Semua</button>
                                </label>
                                <div class="row collapse show" id="gendermahadaly">
                                    <div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control gender" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Laki-laki</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control gender" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Perempuan &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                                </span>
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
                                        <table class="table table-borderless table-striped " style="width: 100%; border: 0;" id="santri_mahadaly">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th rowspan="2" class="text-center">No</th>
                                                    <th rowspan="2">Provinsi</th>
                                                    <th colspan="3"class="text-center">Jenjang Pendidikan</th>
                                                    <th rowspan="2"class="text-center">Laki-Laki </th>
                                                    <th rowspan="2"class="text-center">Perempuan</th>
                                                    <th rowspan="2"class="text-center">Jumlah Santri</th>
                                                </tr>
                                                <tr>
                                                    <th style="background-color: #3388D5; border:0 !important;" class="text-center">M1</th>
                                                    <th style="background-color: #3388D5;" class="text-center">M2</th>
                                                    <th style="background-color: #3388D5;" class="text-center">M3</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_mahadaly as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('direktorat.daftar_sebaran_santri_mahadaly') }}" class="text-decoration-none">{{ $v['provinsi'] }}</a></td>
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
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#jumlahSantrilpq" role="button" aria-expanded="false" aria-controls="jumlahSantrilpq">
                                    <div class="col-10">
                                        Jumlah Santri
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="col-12 p-2 collapse show" id="jumlahSantrilpq">
                                    <div>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon1"><i
                                                        class="fa-solid fa-less-than-equal"></i></span>
                                            </div>
                                            <input type="text" class="font-size12 form-control"
                                                placeholder="Santri minimal..." aria-label="Username"
                                                aria-describedby="basic-addon1">
                                        </div>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon1"><i
                                                        class="fa-solid fa-greater-than-equal"></i></span>
                                            </div>
                                            <input type="text" class="font-size12 form-control"
                                                placeholder="Santri maksimal..." aria-label="Username"
                                                aria-describedby="basic-addon1">
                                        </div>
                                        <a href="" class="text-decoration-none">
                                            <div class="mt-2 rounded-3  w-100 p-2 text-dark"
                                                style="background-color: rgb(222, 224, 226)">
                                                100-500
                                            </div>
                                        </a>
                                        <a href="" class="text-decoration-none">
                                            <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                500-1000
                                            </div>
                                        </a>
                                        <a href="" class="text-decoration-none">
                                            <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                1000-1500
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#provinsilpq" role="button" aria-expanded="false" aria-controls="provinsilpq">
                                    <div class="col-10">
                                        Provinsi
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="row collapse show" id="provinsilpq">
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
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#kotalpq" role="button" aria-expanded="false" aria-controls="kotalpq">
                                    <div class="col-10">
                                        Kabupaten/Kota
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="row collapse show" id="kotalpq">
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
                            <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#genderlpq" role="button" aria-expanded="false" aria-controls="genderlpq">
                                    <div class="col-10">
                                        Jenis Kelamin
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <label>
                                    <button id="semuaGender" class="text-success border-0 bg-transparent">Pilih Semua</button>
                                </label>
                                <div class="row collapse show" id="genderlpq">
                                    <div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control gender" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Laki-laki</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control gender" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Perempuan &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                                </span>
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
                                        <table class="table table-borderless table-striped" style="width: 1700px; border: 0;" id="santri_lpq">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th class="text-center">No</th>
                                                    <th>Provinsi</th>
                                                    <th class="text-center">TKQ</th>
                                                    <th class="text-center">TPQ</th>
                                                    <th class="text-center">TQA</th>
                                                    <th class="text-center">RTQ</th>
                                                    <th class="text-center">PAUD Q</th>
                                                    <th class="text-center">Laki-Laki </th>
                                                    <th class="text-center">Perempuan</th>
                                                    <th class="text-center">Jumlah Santri</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_lpq as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('direktorat.daftar_sebaran_santri_lpq') }}" class="text-decoration-none">{{ $v['provinsi'] }}</a></td>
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
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#jumlahSantrimdt" role="button" aria-expanded="false" aria-controls="jumlahSantrimdt">
                                    <div class="col-10">
                                        Jumlah Santri
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="col-12 p-2 collapse show" id="jumlahSantrimdt">
                                    <div>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon1"><i
                                                        class="fa-solid fa-less-than-equal"></i></span>
                                            </div>
                                            <input type="text" class="font-size12 form-control"
                                                placeholder="Santri minimal..." aria-label="Username"
                                                aria-describedby="basic-addon1">
                                        </div>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon1"><i
                                                        class="fa-solid fa-greater-than-equal"></i></span>
                                            </div>
                                            <input type="text" class="font-size12 form-control"
                                                placeholder="Santri maksimal..." aria-label="Username"
                                                aria-describedby="basic-addon1">
                                        </div>
                                        <a href="" class="text-decoration-none">
                                            <div class="mt-2 rounded-3  w-100 p-2 text-dark"
                                                style="background-color: rgb(222, 224, 226)">
                                                100-500
                                            </div>
                                        </a>
                                        <a href="" class="text-decoration-none">
                                            <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                500-1000
                                            </div>
                                        </a>
                                        <a href="" class="text-decoration-none">
                                            <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                1000-1500
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#provinsimdt" role="button" aria-expanded="false" aria-controls="provinsimdt">
                                    <div class="col-10">
                                        Provinsi
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="row collapse show" id="provinsimdt">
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
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#kotamdt" role="button" aria-expanded="false" aria-controls="kotamdt">
                                    <div class="col-10">
                                        Kabupaten/Kota
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="row collapse show" id="kotamdt">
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
                            <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#gendermdt" role="button" aria-expanded="false" aria-controls="gendermdt">
                                    <div class="col-10">
                                        Jenis Kelamin
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <label>
                                    <button id="semuaGender" class="text-success border-0 bg-transparent">Pilih Semua</button>
                                </label>
                                <div class="row collapse show" id="gendermdt">
                                    <div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control gender" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Laki-laki</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control gender" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Perempuan &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                                </span>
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
                                        <table class="table table-borderless table-striped" style="width: 1700px; border: 0;" id="santri_mdt">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th class="text-center">No</th>
                                                    <th>Provinsi</th>
                                                    <th class="text-center">MDT Ula</th>
                                                    <th class="text-center">MDT Wustha</th>
                                                    <th class="text-center">MDT Ulya</th>
                                                    <th class="text-center">Laki-Laki</th>
                                                    <th class="text-center">Perempuan</th>
                                                    <th class="text-center">Jumlah Santri</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_mdt as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('direktorat.daftar_sebaran_santri_mdt') }}" class="text-decoration-none">{{ $v['provinsi'] }}</a></td>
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
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#jumlahSantrikesetaraan" role="button" aria-expanded="false" aria-controls="jumlahSantrikesetaraan">
                                    <div class="col-10">
                                        Jumlah Santri
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="col-12 p-2 collapse show" id="jumlahSantrikesetaraan">
                                    <div>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon1"><i
                                                        class="fa-solid fa-less-than-equal"></i></span>
                                            </div>
                                            <input type="text" class="font-size12 form-control"
                                                placeholder="Santri minimal..." aria-label="Username"
                                                aria-describedby="basic-addon1">
                                        </div>
                                        <div class="input-group mb-1">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text" id="basic-addon1"><i
                                                        class="fa-solid fa-greater-than-equal"></i></span>
                                            </div>
                                            <input type="text" class="font-size12 form-control"
                                                placeholder="Santri maksimal..." aria-label="Username"
                                                aria-describedby="basic-addon1">
                                        </div>
                                        <a href="" class="text-decoration-none">
                                            <div class="mt-2 rounded-3  w-100 p-2 text-dark"
                                                style="background-color: rgb(222, 224, 226)">
                                                100-500
                                            </div>
                                        </a>
                                        <a href="" class="text-decoration-none">
                                            <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                500-1000
                                            </div>
                                        </a>
                                        <a href="" class="text-decoration-none">
                                            <div class="mt-2 rounded-3  w-100 p-2 text-dark">
                                                1000-1500
                                            </div>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#provinsikesetaraan" role="button" aria-expanded="false" aria-controls="provinsikesetaraan">
                                    <div class="col-10">
                                        Provinsi
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="row collapse show" id="provinsikesetaraan">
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
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#kotakesetaraan" role="button" aria-expanded="false" aria-controls="kotakesetaraan">
                                    <div class="col-10">
                                        Kabupaten/Kota
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <div class="row collapse show" id="kotakesetaraan">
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
                            <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                                <a class="row p-2  text-dark font-weight-bolder text-decoration-none "  data-toggle="collapse" href="#genderkesetaraan" role="button" aria-expanded="false" aria-controls="genderkesetaraan">
                                    <div class="col-10">
                                        Jenis Kelamin
                                    </div>
                                    <div class="col-2">
                                        <i class="fas fa-angle-down"></i>
                                    </div>
                                </a>
                                <label>
                                    <button id="semuaGender" class="text-success border-0 bg-transparent">Pilih Semua</button>
                                </label>
                                <div class="row collapse show" id="genderkesetaraan">
                                    <div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto">
                                                <input name="potensi_unggulan" class="form-control gender" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Laki-laki</label>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="row  p-1 mb-1 ">
                                            <div class="ml-4 col-1 my-auto  ">
                                                <input name="potensi_unggulan" class="form-control gender" type="checkbox" style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                            </div>
                                            <div class="col-9 ml-2">
                                                <span style="border-radius: 5px;" class="border p-0">
                                                    <label for="" class="ml-2 my-1">Perempuan &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                                </span>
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
                                        <table class="table table-borderless table-striped" style="width: 1700px; border: 0;" id="kesetaraan">
                                            <thead class=" text-light font-weight-light">
                                                <tr>
                                                    <th class="text-center">No</th>
                                                    <th>Provinsi</th>
                                                    <th class="text-center">Santri Ula</th>
                                                    <th class="text-center">Santri Wustha</th>
                                                    <th class="text-center">Santri Ulya</th>
                                                    <th class="text-center">Laki-Laki </th>
                                                    <th class="text-center">Perempuan</th>
                                                    <th class="text-center">Jumlah Santri</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach ($data_kesetaraan as $v)
                                                <tr>
                                                    <td class="text-center">{{ $loop->iteration }}</td>
                                                    <td><a href="{{ route('direktorat.daftar_sebaran_santri_kesetaraan') }}" class="text-decoration-none">{{ $v['provinsi'] }}</a></td>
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
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file ',text: 'Download' },
            ]
        });
        $('div.ustadz').html('<h3 class="text-dark  font-weight-bold" style="margin-bottom: -20px;">Data Santri Pesantren </h3>');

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
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file ',text: 'Download' },
            ]
        });
        $('div.santri_pdf').html('<h3 class="text-dark  font-weight-bold" style="margin-bottom: -20px;">Data Santri PDF </h3>');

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
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file ',text: 'Download' },
            ]
        });
        $('div.santri_spm').html('<h3 class="text-dark  font-weight-bold" style="margin-bottom: -20px;">Data Santri SPM </h3>');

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
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file ',text: 'Download' },
            ]
        });
        $('div.santri_mahadaly').html("<h3 class='text-dark  font-weight-bold' style='margin-bottom: -20px;'>Data Santri Ma'had Aly </h3>");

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
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file ',text: 'Download' },
            ]
        });
        $('div.santri_lpq').html("<h3 class='text-dark  font-weight-bold' style='margin-bottom: -20px;'>Data Santri LPQ</h3>");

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
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file ',text: 'Download' },
            ]
        });
        $('div.santri_mdt').html("<h3 class='text-dark  font-weight-bold' style='margin-bottom: -20px;'>Data Santri MDT</h3>");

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
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file ',text: 'Download' },
            ]
        });
        $('div.kesetaraan').html("<h3 class='text-dark  font-weight-bold' style='margin-bottom: -20px;'>Data Santri Kesetaraan</h3>");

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
