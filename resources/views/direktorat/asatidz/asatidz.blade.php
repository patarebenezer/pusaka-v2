@extends('layouts.direktoratv2')
@push('css')
    <link rel="stylesheet" href="{{ asset('asset_direktorat/css/asatidz.css') }}">

    <style>
        .text-validate-custome {
            border: 3px solid red
        }

        .selectgroup-item {
            width: 100%;
        }

        .selectgroup-pills .selectgroup-button {
            border-radius: 10px !important;
        }

        .selectgroup-input:checked+.selectgroup-button,
        .selectgroup-input:focus+.selectgroup-button {
            background-color: rgb(218, 255, 224);
            color: chartreuse;
            font-weight: 400;
            /* border-co */
            border-color: chartreuse !important;
        }
    </style>
@endpush

@section('content')
    <div class="side-app mx-5 mt-2" style="margin-top: -85px;">
        <!-- page-header -->
        <div class="d-flex justify-content-center mb-5 " style="border-radius: 10px;">
            <div class="w-100   p-3 mb-5 bg-body "
                style=" height: 290px; background-color: rgb(255, 255, 255);  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); border-radius: 12px;">
                <div class="mx-2  justify-content-center">
                    <span class="text-center p-2">
                        <h2 class=" mb-3 mt-1 d-flex justify-content-center">
                            <p class="text-dark font-weight800">Asatidz </p>
                            <p class="text-success font-weight800">&nbsp; PD Pontren</p>
                        </h2>
                    </span>
                    <div class=" ">
                        <div class="mx-2  row nav nav-tabs   justify-content-center" style=" border: none;" id="nav-tab"
                            role="tablist">

                            @foreach ($data_asatidz as $item)
                                <div style="border-radius: 10px; border: none;"
                                    class="active-nav-tab  card-lembaga   mb-2  mx-5 nav-item  jenis_lembaga    text-dark"
                                    data-id="{{ $item['id'] }}" data-nama="{{ $item['nama_lembaga'] }}"
                                    data-nama-lengkap="{{ $item['nama_lengkap_lembaga'] }}"
                                    id="nav-{{ $item['nama_lembaga'] }}-tab" data-toggle="tab"
                                    href="#nav-{{ $item['nama_lembaga'] }}" type="button" role="tab"
                                    aria-controls="nav-{{ $item['nama_lembaga'] }}" aria-selected="true"
                                    style="text-decoration: none; ">
                                    <div class="row p-2" style="border-radius: 10px;">
                                        <div class="d-flex justify-content-center col-12 " style="border-radius: 300px;">
                                            <span class="mt-1">
                                                <img style="width: 50px; height:50px; " src="{{ asset($item['icon']) }}"
                                                    alt="" srcset="">
                                                {{-- <h1 style="color: rgba(0, 128, 0, 0.600);">P</h1> --}}
                                            </span>
                                        </div>
                                        <div class="col-12 " style="border-radius: 0px 8px 8px 0px;">
                                            <div class="row mt-2">
                                                <div class="col-12 d-flex justify-content-center">
                                                    <span class="nama-lembaga">
                                                        {{ $item['nama_lembaga'] }}
                                                    </span>
                                                </div>
                                                <div class="col-12 d-flex justify-content-center"
                                                    style="margin-top: -10px;">
                                                    <span class="jumlah-lembaga">
                                                        {{ _ribuanFormat($item['jumlah']) }}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End page-header -->
        <div class="row">
            {{-- Nav tab Content --}}
            <div class="tab-content col-12" id="nav-tabContent">
                @foreach ($data_asatidz as $item)
                    {{-- // Tab Pesantren --}}
                    <div class="tab-pane fade  container   " id="nav-{{ $item['nama_lembaga'] }}" style="box-shadow: none;"
                        role="tabpanel" aria-labelledby="nav-{{ $item['nama_lembaga'] }}-tab">
                        <div class="col-12">
                        </div>
                        <div class="row ">
                            <div class="col-2 ">
                                <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                                    <a class="row p-2  text-dark font-weight-bolder text-decoration-none"
                                        data-toggle="collapse" href="#jumlahAsatidz{{ $item['nama_lembaga'] }}"
                                        role="button" aria-expanded="false"
                                        aria-controls="jumlahAsatidz{{ $item['nama_lembaga'] }}">
                                        <div class="col-10">
                                            Jumlah Asatidz
                                        </div>
                                        <div class="col-2">
                                            <i class="fas fa-angle-down"></i>
                                        </div>
                                    </a>
                                    <div class="col-12 p-2 collapse show" id="jumlahAsatidz{{ $item['nama_lembaga'] }}">
                                        <div>
                                            <div class="input-group mb-1">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon1"><i
                                                            class="fa-solid fa-greater-than-equal"></i></span>
                                                </div>
                                                <input type="text" class="font-size12 form-control "
                                                    id="{{ $item['nama_lembaga'] }}asatidz-minimal"
                                                    data-id-jenislembaga="{{ $item['id'] }}"
                                                    data-nama="{{ $item['nama_lembaga'] }}"
                                                    data-nama-lengkap="{{ $item['nama_lengkap_lembaga'] }}"
                                                    placeholder="Asatidz minimal..." aria-label="Username"
                                                    aria-describedby="basic-addon1">
                                            </div>
                                            <div class="input-group mb-1">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon1"><i
                                                            class="fa-solid fa-less-than-equal"></i></span>
                                                </div>
                                                <input type="text" class="font-size12 form-control "
                                                    id="{{ $item['nama_lembaga'] }}asatidz-maksimal"
                                                    data-id-jenislembaga="{{ $item['id'] }}"
                                                    data-nama="{{ $item['nama_lembaga'] }}"
                                                    data-nama-lengkap="{{ $item['nama_lengkap_lembaga'] }}"
                                                    placeholder="Asatidz maksimal..." aria-label="Username"
                                                    aria-describedby="basic-addon1">
                                            </div>
                                            <div class="selectgroup selectgroup-pills">
                                                <label class="selectgroup-item">
                                                    <input type="checkbox" name="value" value="100-500"
                                                        class="{{ $item['nama_lembaga'] }}select-jumlah selectgroup-input">
                                                    <span class="selectgroup-button">100-500</span>
                                                </label>
                                                <label class="selectgroup-item">
                                                    <input type="checkbox" name="value" value="500-1000"
                                                        class="{{ $item['nama_lembaga'] }}select-jumlah selectgroup-input">
                                                    <span class="selectgroup-button">500-1000</span>
                                                </label>
                                                <label class="selectgroup-item">
                                                    <input type="checkbox" name="value" value="1000-1500"
                                                        class="{{ $item['nama_lembaga'] }}select-jumlah selectgroup-input">
                                                    <span class="selectgroup-button">1000-1500</span>
                                                </label>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                                    <a class="row p-2  text-dark font-weight-bolder text-decoration-none"
                                        data-toggle="collapse" href="#provinsi{{ $item['nama_lembaga'] }}"
                                        role="button" aria-expanded="false"
                                        aria-controls="provinsi{{ $item['nama_lembaga'] }}">
                                        <div class="col-10">
                                            Provinsi
                                        </div>
                                        <div class="col-2">
                                            <i class="fas fa-angle-down"></i>
                                        </div>
                                    </a>
                                    <div class="row collapse show"  id="provinsi{{ $item['nama_lembaga'] }}">
                                        <div>
                                            @foreach ($data_provinsi as $item_prov)
                                                <div class="row  p-1 mb-1 ">
                                                    <div class="ml-4 col-1 my-auto">
                                                        <input name="provinsi"
                                                            class="form-control {{ $item['nama_lembaga'] }}provinsi"
                                                            type="checkbox" value="{{ $item_prov->id }}"
                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                    </div>
                                                    <div class="col-9 ml-2">
                                                        <span style="border-radius: 5px;" class="border p-0">
                                                            <label for=""
                                                                class="ml-2 my-1">{{ $item_prov->nama_provinsi }}</label>
                                                        </span>
                                                    </div>
                                                </div>
                                            @endforeach
                                            <div class="row p-1">
                                                <div class="col-6">
                                                    <div class="dropright btn-group">
                                                        <button class="btn btn-transparent"
                                                            id="{{ $item['nama_lembaga'] }}lihat_selengkapnya_provinsi"
                                                            type="button" data-toggle="dropdown">Lihat Selengkapnya <i
                                                                class="fa-solid fa-angle-right"></i></button>
                                                        <div class="dropdown-menu ml-4 {{$item['nama_lembaga']}}dropdown-menu-provinsi">
                                                            <div class="content container">
                                                                <div class="row p-3">
                                                                    <div class="col-5 my-auto">
                                                                        <label for="">Provinsi</label>
                                                                    </div>
                                                                    <div class="col-7">
                                                                        <div class="input-group">
                                                                            <input type="text" id="{{$item['nama_lembaga']}}cari_provinsi" style="border: none;"
                                                                                class="form-control bg-white"
                                                                                placeholder="Cari disini....">
                                                                            <button type="button"
                                                                                class="btn btn-transparent">
                                                                                <i class="fa fa-search "
                                                                                    aria-hidden="true"
                                                                                    style="color: #017632; outline:none; border: none;"></i>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="list p-3"
                                                                    style="overflow-y: scroll; overflow-x: hidden; height: 350px !important;">
                                                                    <div class="header d-flex justify-content-end">
                                                                        <label style="color: #17A051; font-size: 0.9rem">
                                                                            <button id="{{$item['nama_lembaga']}}select-all-prov"
                                                                                class="text-success border-0 bg-transparent select-all-prov">Pilih
                                                                                Semua</button>
                                                                        </label>
                                                                    </div>
                                                                    <div class="row" id="{{ $item['nama_lembaga'] }}provinsi-add" >
                                                                        <div class="{{ $item['nama_lembaga'] }}provinsi-all w-100" >
                                                                            @foreach ($data_provinsi_search as $item_prov)
                                                                            <div class="row  p-1 mb-1 ">
                                                                                <div class="ml-5 col-1 my-auto  ">
                                                                                    <input name="" class="form-control {{$item['nama_lembaga']}}provinsi-all-box"
                                                                                        value="{{$item_prov->id}}"
                                                                                        type="checkbox"
                                                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                </div>
                                                                                <div class="col-9 ml-2">
                                                                                    <span style="border-radius: 5px;" class="border p-0">
                                                                                        <label for="" class="ml-2 my-1">{{$item_prov->nama_provinsi}}</label>
                                                                                    </span>
                                                                                </div>
                                                                            </div>
                                                                            @endforeach
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row">
                                                                    <button type="button"
                                                                        id="{{$item['nama_lembaga']}}pilih-provinsi"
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
                                    <a class="row p-2  text-dark font-weight-bolder text-decoration-none "
                                        data-toggle="collapse" href="#kota{{ $item['nama_lembaga'] }}" role="button"
                                        aria-expanded="false" aria-controls="kota{{ $item['nama_lembaga'] }}">
                                        <div class="col-10">
                                            Kabupaten/Kota
                                        </div>
                                        <div class="col-2">
                                            <i class="fas fa-angle-down"></i>
                                        </div>
                                    </a>
                                    <div class="row collapse show" id="kota{{ $item['nama_lembaga'] }}">
                                        <div>
                                            <div id="{{$item['nama_lembaga']}}kabupaten_add_left">
                                            {{-- <div class="row  p-2 {{$item['nama_lembaga']}}kabupaten_group">
                                                    <div class="ml-4 col-1 d-inline ">
                                                        <input name="potensi_unggulan" class="form-control potensi-unggulan"
                                                            type="checkbox"
                                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                    </div>
                                                    <div class="col-9 ml-2 d-inline " style="margin-top: -10px;">
                                                        <span style="border-radius: 5px;" class=" border p-0">
                                                            <label for="" class="ml-3">Aceh Selatan</label>
                                                        </span>
                                                    </div>
                                                </div> --}}
                                            </div>
                                            <div class="row p-1">
                                                <div class="col-6">
                                                    <div class="dropright btn-group">
                                                        <button class="btn btn-transparent" type="button"
                                                        id="{{ $item['nama_lembaga'] }}lihat_selengkapnya_kabupaten"
                                                            data-toggle="dropdown">Lihat Selengkapnya <i
                                                                class="fa-solid fa-angle-right"></i></button>
                                                        <div class="dropdown-menu ml-4 {{$item['nama_lembaga']}}dropdown-menu-kabupaten">
                                                            <div class="content container">
                                                                <div class="row p-3">
                                                                    <div class="col-5 my-auto">
                                                                        <label for="">Kabupaten/Kota</label>
                                                                    </div>
                                                                    <div class="col-7">
                                                                        <div class="input-group">
                                                                            <input type="text" style="border: none;"
                                                                                class="form-control bg-white"
                                                                                id="{{$item['nama_lembaga']}}cari_kabupaten"
                                                                                placeholder="Cari disini....">
                                                                            <button type="button"
                                                                                class="btn btn-transparent">
                                                                                <i class="fa fa-search "
                                                                                    aria-hidden="true"
                                                                                    style="color: #017632; outline:none; border: none;"></i>
                                                                            </button>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="list p-3"
                                                                    style="overflow-y: scroll; overflow-x: hidden; height: 350px !important;">
                                                                    <div class="header d-flex justify-content-end">
                                                                     
                                                                        <label style="color: #17A051; font-size: 0.9rem">
                                                                            <button id="kabList"
                                                                                class="text-success border-0 bg-transparent select-all">Pilih
                                                                                Semua</button>
                                                                        </label>
                                                                    </div>
                                                                    <div class="row">
                                                                        <div class="col-12 w-100">
                                                                                <div id="{{$item['nama_lembaga']}}kabupaten_add_box">
                                                                                    {{-- <div class="row  p-1 mb-1 ">
                                                                                        <div class="ml-5 col-1 my-auto  ">
                                                                                            <input name="" class="form-control {{$item['nama_lembaga']}}kabupaten-all-box"
                                                                                                value="1"
                                                                                                type="checkbox"
                                                                                                style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                                                        </div>
                                                                                        <div class="col-9 ml-2">
                                                                                            <span style="border-radius: 5px;" class="border p-0">
                                                                                                <label for="" class="ml-2 my-1">Kabupaten Banner Merah</label>
                                                                                            </span>
                                                                                        </div>
                                                                                    </div> --}}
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
                                    <a class="row p-2  text-dark font-weight-bolder text-decoration-none "
                                        data-toggle="collapse" href="#kualifikasi{{ $item['nama_lembaga'] }}"
                                        role="button" aria-expanded="false"
                                        aria-controls="kualifikasi{{ $item['nama_lembaga'] }}">
                                        <div class="col-10">
                                            Kualifikasi
                                        </div>
                                        <div class="col-2">
                                            <i class="fas fa-angle-down"></i>
                                        </div>
                                    </a>
                                    <label>
                                        <button id="pilihSemua" class="text-success border-0 bg-transparent">Pilih
                                            Semua</button>
                                    </label>
                                    <div class="row collapse show" id="kualifikasi{{ $item['nama_lembaga'] }}">
                                        <div>
                                            <div class="row  p-1 mb-1 ">
                                                <div class="ml-4 col-1 my-auto">
                                                    <input name="kualifikasi" class="form-control kualifikasi"
                                                        type="checkbox"
                                                        value="SD/SMP/SMA"
                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                </div>
                                                <div class="col-9 ml-2">
                                                    <span style="border-radius: 5px;" class="border p-0">
                                                        <label for="" class="ml-2 my-1">
                                                            < S1</label>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="row  p-1 mb-1 ">
                                                <div class="ml-4 col-1 my-auto  ">
                                                    <input name="kualifikasi" class="form-control kualifikasi"
                                                        type="checkbox"
                                                        value="S1"
                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                </div>
                                                <div class="col-9 ml-2">
                                                    <span style="border-radius: 5px;" class="border p-0">
                                                        <label for="" class="ml-2 my-1">S1</label>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="row  p-1 mb-1 ">
                                                <div class="ml-4 col-1 my-auto  ">
                                                    <input name="kualifikasi" class="form-control kualifikasi"
                                                        type="checkbox"
                                                        value="S2"
                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                </div>
                                                <div class="col-9 ml-2">
                                                    <span style="border-radius: 5px;" class="border p-0">
                                                        <label for="" class="ml-2 my-1">S2</label>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="row  p-1 mb-1 ">
                                                <div class="ml-4 col-1 my-auto  ">
                                                    <input name="kualifikasi" class="form-control kualifikasi"
                                                        type="checkbox"
                                                        value="S3"
                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                </div>
                                                <div class="col-9 ml-2">
                                                    <span style="border-radius: 5px;" class="border p-0">
                                                        <label for="" class="ml-2 my-1">S3</label>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="row  p-1 mb-1 ">
                                                <div class="ml-4 col-1 my-auto  ">
                                                    <input name="kualifikasi" class="form-control kualifikasi"
                                                        type="checkbox"
                                                        value="Tidak Memiliki Pendidikan Formal"
                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                </div>
                                                <div class="col-9 ml-2">
                                                    <span style="border-radius: 5px;" class="border p-0">
                                                        <label for="" class="ml-2 my-1">Pend. Pesantren</label>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                                    <a class="row p-2  text-dark font-weight-bolder text-decoration-none "
                                        data-toggle="collapse" href="#gender{{ $item['nama_lembaga'] }}" role="button"
                                        aria-expanded="false" aria-controls="gender{{ $item['nama_lembaga'] }}">
                                        <div class="col-10">
                                            Jenis Kelamin
                                        </div>
                                        <div class="col-2">
                                            <i class="fas fa-angle-down"></i>
                                        </div>
                                    </a>
                                    <label>
                                        <button id="semuaGender" class="text-success border-0 bg-transparent">Pilih
                                            Semua</button>
                                    </label>
                                    <div class="row collapse show" id="gender{{ $item['nama_lembaga'] }}">
                                        <div>
                                            <div class="row  p-1 mb-1 ">
                                                <div class="ml-4 col-1 my-auto">
                                                    <input name="potensi_unggulan" class="form-control gender"
                                                        type="checkbox"
                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                </div>
                                                <div class="col-9 ml-2">
                                                    <span style="border-radius: 5px;" class="border p-0">
                                                        <label for="" class="ml-2 my-1">Laki-laki</label>
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="row  p-1 mb-1 ">
                                                <div class="ml-4 col-1 my-auto  ">
                                                    <input name="potensi_unggulan" class="form-control gender"
                                                        type="checkbox"
                                                        style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                                </div>
                                                <div class="col-9 ml-2">
                                                    <span style="border-radius: 5px;" class="border p-0">
                                                        <label for="" class="ml-2 my-1">Perempuan
                                                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                                    <a class="row p-2  text-dark font-weight-bolder text-decoration-none"
                                        data-toggle="collapse" href="#umurAsatidz{{ $item['nama_lembaga'] }}"
                                        role="button" aria-expanded="false"
                                        aria-controls="umurAsatidz{{ $item['nama_lembaga'] }}">
                                        <div class="col-10">
                                            Umur
                                        </div>
                                        <div class="col-2">
                                            <i class="fas fa-angle-down"></i>
                                        </div>
                                    </a>
                                    <div class="col-12 p-2 collapse show" id="umurAsatidz{{ $item['nama_lembaga'] }}">
                                        <div>
                                            <div class="input-group mb-1">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon1"><i
                                                            class="fa-solid fa-less-than-equal"></i></span>
                                                </div>
                                                <input type="text" class="font-size12 form-control"
                                                    placeholder="Umur minimal..." aria-label="Username"
                                                    aria-describedby="basic-addon1">
                                            </div>
                                            <div class="input-group mb-1">
                                                <div class="input-group-prepend">
                                                    <span class="input-group-text" id="basic-addon1"><i
                                                            class="fa-solid fa-greater-than-equal"></i></span>
                                                </div>
                                                <input type="text" class="font-size12 form-control"
                                                    placeholder="Umur maksimal..." aria-label="Username"
                                                    aria-describedby="basic-addon1">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-10  ">
                                <div class="row   ">
                                    <div class="overflow-auto  mt-1" style="width: 1700px; ">
                                        <div class="col-12 ">
                                            <table class="table table-borderless table-striped"
                                                style="width: 1700px; border: 0;" id="{{ $item['nama_lembaga'] }}">
                                                <thead class=" text-light font-weight-light">

                                                    <tr>
                                                        <th class="text-center">No</th>
                                                        <th>Provinsi</th>
                                                        <th class="text-center">Jumlah Lembaga</th>
                                                        <th class="text-center">Asatidz PNS</th>
                                                        <th class="text-center">Asatidz Non-PNS</th>
                                                        <th class="text-center">Asatidz Ter-Sertifikasi</th>
                                                        <th class="text-center">Asatidz Belum Sertifikasi</th>
                                                        <th class="text-center">Jumlah Asatidz</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    {{-- @foreach ($data as $v)
                                            <tr>
                                                <td class="text-center">{{ $loop->iteration }}</td>
                                                <td><a href="{{ route('direktorat.daftar_sebaran_asatidz') }}" class="text-decoration-none">{{ $v['provinsi'] }}</a></td>
                                                <td class="text-center">{{ $v['jumlah_lembaga'] }}</td>
                                                <td class="text-center">{{ $v['asatidz_sertifikasi'] }}</td>
                                                <td class="text-center">{{ $v['asatidz_belum_sertifikasi'] }}</td>
                                                <td class="text-center">{{ $v['jumlah_asatidz'] }}</td>
                                            </tr>
                                            @endforeach --}}
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    {{-- // Tab Pesantren --}}
                @endforeach
            </div>
            {{-- Nav tab Content --}}
        </div>
    </div>
@endsection
@push('js')
    <script>
        let table = '';
        $(document).ready(function() {
            var id_provinsi_arr;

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
            $("#select-all-prov").on("click", function() {
                $(".provinsi").prop("checked", !clicked);
                clicked = !clicked;
                this.innerHTML = clicked ? 'Deselect' : 'Pilih Semua';
            });
            $('.select-all').click(function(e) {
                e.stopPropagation();
            });
            $('.collapse').on('show.bs.collapse', function() {
                $(this).siblings('.panel').addClass('active');
            });
            $('.collapse').on('hide.bs.collapse', function() {
                $(this).siblings('.panel').removeClass('active');
            });
            $(document).on('click', '.jenis_lembaga', function(e) {
                // console.log(+id+'asatidz-maksimal');
                let id = $(this).data('id');
                let nama_lembaga = $(this).data('nama');
                let nama_lengkap_lembaga = $(this).data('nama-lengkap');
                $(`.${nama_lembaga}kabupaten_group`).remove()
                checkboxProvinsi(id_prov_arr = null,nama_lembaga)
                clearInputJumlah(nama_lembaga)
                datatable(id, nama_lembaga, nama_lengkap_lembaga);
                $(`#${nama_lembaga}asatidz-minimal`).focusout(function() {
                    console.log(this.value)
                    this.value = this.value.replace(/[^0-9\.]/g, '');
                    if ($(this).val().length > 0 && $(`#${nama_lembaga}asatidz-maksimal`).val()
                        .length > 0) {
                        let val_minimal = $(this).val();
                        let val_maksimal = $(`#${nama_lembaga}asatidz-maksimal`).val();
                        datatable(id, nama_lembaga, nama_lengkap_lembaga, val_minimal,
                        val_maksimal);
                    } else {
                        datatable(id, nama_lembaga, nama_lengkap_lembaga, val_minimal = null,
                            val_maksimal = null);
                    }
                });

                $(`#${nama_lembaga}asatidz-maksimal`).focusout(function() {
                    this.value = this.value.replace(/[^0-9\.]/g, '');
                    if ($(this).val().length > 0 && $(`#${nama_lembaga}asatidz-minimal`).val()
                        .length > 0) {
                        let val_minimal = $(`#${nama_lembaga}asatidz-minimal`).val();
                        let val_maksimal = $(this).val();
                        // console.log('2 input terisi')
                        datatable(id, nama_lembaga, nama_lengkap_lembaga, val_minimal,
                        val_maksimal);
                    } else {
                        datatable(id, nama_lembaga, nama_lengkap_lembaga, val_minimal = null,
                            val_maksimal = null);
                    }
                });
                $(`.${nama_lembaga}select-jumlah`).on('click', function() {
                    // in the handler, 'this' refers to the box clicked on
                    var jml_filter = $(this);
                    console.log($(this).val())
                    if (jml_filter.is(":checked")) {
                        clearInputJumlah(nama_lembaga)
                        let arr = $(this).val().split('-')
                        datatable(id, nama_lembaga, nama_lengkap_lembaga,val_minimal = arr[0],val_maksimal = arr[1]);
                        // the name of the box is retrieved using the .attr() method
                        // as it is assumed and expected to be immutable
                        var group = "input:checkbox[name='" + jml_filter.attr("name") + "']";
                        // the checked state of the group/box on the other hand will change
                        // and the current value is retrieved using .prop() method
                        $(group).prop("checked", false);

                        jml_filter.prop("checked", true);
                    } else {
                        jml_filter.prop("checked", false);
                        datatable(id, nama_lembaga, nama_lengkap_lembaga, val_minimal = null,val_maksimal = null);

                    }
                });
                $(`.${nama_lembaga}provinsi`).on('click',function() {
                        var id_prov_arr = [];
                        $((`.${nama_lembaga}provinsi:checked`)).map(function(){
                            id_prov_arr.push($(this).val());
                        });
                        $(`.${nama_lembaga}kabupaten_group`).html("")
                        id_provinsi_arr = id_prov_arr;
                        checkboxProvinsi(id_prov_arr,nama_lembaga)
                        searchKabupaten(search = null,nama_lembaga,id_provinsi_arr)
                        datatable(id, nama_lembaga, nama_lengkap_lembaga, val_minimal = null,val_maksimal = null,id_prov_arr);
                });
                $(`#${nama_lembaga}pilih-provinsi`).on('click',function() {
                        var id_prov_arr = [];
                        $((`.${nama_lembaga}provinsi-all-box:checked`)).map(function(){
                            id_prov_arr.push($(this).val());
                        });
                        $(`.${nama_lembaga}kabupaten_group`).html("")
                        checkboxProvinsi(id_prov_arr,nama_lembaga)
                        datatable(id, nama_lembaga, nama_lengkap_lembaga, val_minimal = null,val_maksimal = null,id_prov_arr);
                });
                $(document).on("click",`.${nama_lembaga}kabupaten`,function(){ // works with .del that are dynamcially added!
                    var id_kab_arr = [];
                        $((`.${nama_lembaga}kabupaten:checked`)).map(function(){
                            id_kab_arr.push($(this).val());
                        });
                        var id_prov_arr = [];
                        $((`.${nama_lembaga}provinsi:checked`)).map(function(){
                            id_prov_arr.push($(this).val());
                        });
                        // console.log(id_prov_arr,id_kab_arr)
                        // $(`.${nama_lembaga}kabupaten_group`).remove()
                        // checkboxProvinsi(id_prov_arr,nama_lembaga)
                        datatable(id, nama_lembaga, nama_lengkap_lembaga, val_minimal = null,val_maksimal = null,id_prov_arr , id_kab_arr);
                        
                })
               

                $(`.${nama_lembaga}dropdown-menu-provinsi`).click(function(e){
                    event.stopPropagation();
                });
                $(`.${nama_lembaga}dropdown-menu-kabupaten`).click(function(e){
                    event.stopPropagation();
                });

                $(`#${nama_lembaga}lihat_selengkapnya_provinsi`).on('click', function() {
                    // in the handler, 'this' refers to the box clicked on
                    $(`.${nama_lembaga}kabupaten_group`).html('')
                    datatable(id, nama_lembaga, nama_lengkap_lembaga, val_minimal = null,val_maksimal = null,id_prov_arr = null , id_kab_arr = null);
                    var $provbox = $(`.${nama_lembaga}provinsi`);
                    $provbox.prop("checked", false);
                });
                $(`#${nama_lembaga}lihat_selengkapnya_kabupaten`).on('click', function() {
                    var $kabbox = $(`.${nama_lembaga}kabupaten`);
                    $kabbox.prop("checked", false);
                });

                $(`#${nama_lembaga}select-all-prov`).on('click', function() {
                    // in the handler, 'this' refers to the box clicked on
                    var $provbox = $(`.${nama_lembaga}provinsi-all-box`);
                    $provbox.prop("checked", false);
                    $(`.${nama_lembaga}provinsi-all-box`).prop("checked", !clicked);
                    clicked = !clicked;
                    this.innerHTML = clicked ? 'Deselect' : 'Pilih Semua';
                });

                $(`#${nama_lembaga}cari_provinsi`).keyup(throttle(function (e) { 
                    $(`.${nama_lembaga}provinsi-all`).remove()
                    if ($(this).val().length > 0) {
                        $(`.${nama_lembaga}provinsi-all`).remove()
                        searchProvinsi($(this).val(),nama_lembaga)
                    }else{
                        $(`.${nama_lembaga}provinsi-all`).remove()
                        searchProvinsi(null,nama_lembaga)

                    }
                }));
                $(`#${nama_lembaga}cari_kabupaten`).keyup(throttle(function (e) { 
                    // console.log(id_provinsi_arr.length)
                    // $(`.${nama_lembaga}kabupaten_group`).remove()
                    if (id_provinsi_arr == '') {
                        if ($(this).val().length > 0) {
                            search = $(this).val()
                            $(`.${nama_lembaga}kabupaten-all`).remove()
                            searchKabupaten(search,nama_lembaga,id_provinsi_arr = null)
                        }
                    }else{
                        if ($(this).val().length > 0) {
                            search = $(this).val()
                            $(`.${nama_lembaga}kabupaten-all`).remove()
                            searchKabupaten(search,nama_lembaga,id_provinsi_arr)
                        }else{
                            $(`.${nama_lembaga}kabupaten-all`).remove()
                            searchKabupaten(search = null,nama_lembaga,id_provinsi_arr)
    
                        }
                    }
                }));

                $(`.kualifikasi`).on('click',function() {
                        var id_kualifikasi = [];
                        $((`.kualifikasi:checked`)).map(function(){
                            id_kualifikasi.push($(this).val());
                        });
                        console.log(id_kualifikasi)
                    datatable(id, nama_lembaga, nama_lengkap_lembaga, val_minimal = null,val_maksimal = null,id_prov_arr = null , id_kab_arr = null,id_kualifikasi);

                });
            });

        });
        function checkboxProvinsi(id_provinsi,nama_lembaga) {
            $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
            }),
            $.ajax({
                type: "POST",
                url: '{{ route('direktorat.asatidz.kabupaten_by_prov') }}',
                data: {'id_provinsi':id_provinsi,'nama_lembaga':nama_lembaga},
                dataType: 'json',
            }).done(function (response) { 
                // console.log(response)
                $(`#${nama_lembaga}kabupaten_add_left`).html(response.data[0]);
                $(`#${nama_lembaga}kabupaten_add_box`).html(response.data[1]);
            })
            .fail(function (jqXHR, textStatus, errorThrown) { 
                // $(`#${nama_lembaga}provinsi-add`).html('<h3>Terjadi Kesalahan</h3>');
                console.log(jqXHR, textStatus, errorThrown)
            });
            
        }
        
        function searchProvinsi(search,nama_lembaga) {
            $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
            }),
            $.ajax({
                type: "POST",
                url: '{{ route('direktorat.asatidz.provinsi') }}',
                data: {'search' : search,'nama_lembaga':nama_lembaga},
                dataType: 'json',
            }).done(function (response) { 
                console.log(response.count)
                $(`#${nama_lembaga}provinsi-add`).html(response.data);
            })
            .fail(function (jqXHR, textStatus, errorThrown) { 
                // $(`#${nama_lembaga}provinsi-add`).append('<h3>Terjadi Kesalahan</h3>');
                console.log(jqXHR, textStatus, errorThrown)
            });
        }

        function searchKabupaten(search,nama_lembaga,id_prov_arr) {
            $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
            }),
            $.ajax({
                type: "POST",
                url: '{{ route('direktorat.asatidz.kabupaten') }}',
                data: {'search' : search,'nama_lembaga':nama_lembaga,'id_prov_arr':id_prov_arr},
                dataType: 'json',
            }).done(function (response) { 
                // console.log(response)
                $(`#${nama_lembaga}kabupaten_add_box`).html(response.data);
            })
            .fail(function (jqXHR, textStatus, errorThrown) { 
                // $(`#${nama_lembaga}provinsi-add`).append('<h3>Terjadi Kesalahan</h3>');
                console.log(jqXHR, textStatus, errorThrown)
            });
        }

        function throttle(f, delay){
        var timer = null;
        return function(){
            var context = this, args = arguments;
            clearTimeout(timer);
            timer = window.setTimeout(function(){
                f.apply(context, args);
            },
            delay || 400);
        };
    }



        function clearInputJumlah(jenis_lembaga) {
            $(`#${jenis_lembaga}asatidz-minimal`).val('')
            $(`#${jenis_lembaga}asatidz-maksimal`).val('')
        }

        function datatable(jenis_lembaga_id, nama_lembaga, nama_lengkap_lembaga, val_minimal = null, val_maksimal = null,provinsi_id = null,kabupaten_id = null,id_kualifikasi= null) {
            $(`#${nama_lembaga}`).DataTable().destroy();
            $(`#${nama_lembaga}`).DataTable({
                processing: true,
                autoWidth: true,
                serverside: true,
                searching: true,
                paging: true,
                info: false,
                ajax: {
                    method: 'POST',
                    url: '{{ route('direktorat.asatidz.data_index') }}',
                    data: function(d) {
                        d._token = '{{ csrf_token() }}';
                        d.id = jenis_lembaga_id;
                        d.asatidz_minimal_maksimal = [val_minimal, val_maksimal];
                        d.provinsi_id = provinsi_id;
                        d.kabupaten_id = kabupaten_id;
                        d.id_kualifikasi = id_kualifikasi;
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex'
                    },
                    {
                        data: 'nama_provinsi',
                        name: 'nama_provinsi'
                    },
                    {
                        data: 'jml_lembaga',
                        name: 'jml_lembaga'
                    },
                    {
                        data: 'jml_ustadz_pns',
                        name: 'jml_ustadz_pns'
                    },
                    {
                        data: 'jml_ustadz_nonpns',
                        name: 'jml_ustadz_nonpns'
                    },
                    {
                        data: 'jml_ustadz_tersertifikasi',
                        name: 'jml_ustadz_tersertifikasi'
                    },
                    {
                        data: 'jml_ustadz_belumtersertifikasi',
                        name: 'jml_ustadz_belumtersertifikasi'
                    },
                    {
                        data: 'jml_ustadz',
                        name: 'jml_ustadz'
                    },
                ],
                pagingType: 'simple_numbers',
                dom: `<"${nama_lembaga}">Bfrtip`,
                language: {
                    oPaginate: {
                        sNext: '<span class="pagination-default"></span><span class="pagination-fa"><i class="fa fa-chevron-right" ></i></span>',
                        sPrevious: '<span class="pagination-default"></span><span class="pagination-fa"><i class="fa fa-chevron-left" ></i></span>'
                    },
                    search: "_INPUT_",
                    searchPlaceholder: "Cari disini..",
                },
                buttons: [{
                    extend: 'excel',
                    className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file mx-5',
                    text: 'Download',
                    title: 'Data Jumlah Pesantren di Indonesia'
                }, ]
            });
            $(`div.${nama_lembaga}`).html(`<h2 class="text-dark  font-weight800" style="margin-bottom: -20px;">${nama_lengkap_lembaga}</h2>`);
        }
    </script>
@endpush
