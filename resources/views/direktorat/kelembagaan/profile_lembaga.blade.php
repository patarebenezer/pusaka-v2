@extends('layouts.direktoratv2')

@push('css')
<link rel="stylesheet" href="{{ asset('asset_direktorat/css/kelembagaan.css') }}">
@endpush
@section('content')
    <div class="mx-6 mb-4" style="background-color: #EBEBEB;  ">
        <div style=" width: 100%;  background-color: #EBEBEB;">
            <div class="container pt-5 profile-ponpes">
                <div class="card card-body">
                    <div class="row p-4 mx-4">
                        <div class="col-9">
                            <span class=" font-weight800 text-dark" style="font-size: 30px;"> {{$title['lembaga']}} {{$detail_lembaga->nama_lembaga}}</span>
                        </div>
                        <div class="col-2 text-end">
                            <button class="ml-5 text-light font-weight-bolder btn btn-md text-white btn-custome-orange "
                                style="border-radius: 10px;"><i class="fa-solid fa-file-pdf"></i> Download</button>
                        </div>
                    </div>

                    <div class="row mt-4 mx-5">
                        <div class="col-12">
                            <div class="row mt-4">
                                <div class="col-6">
                                    <div class="col-12 justify-content-center d-flex">
                                        <img style="border-radius: 6px;"
                                            src="{{ asset('asset_direktorat/') }}/img/profile_ponpes.png" alt="">
                                    </div>
                                    <div class="col-12 mt-2">
                                        <p style="box-sizing: border-box; border-radius: 4px; border: 1px solid gray;"
                                            class="p-1 text-center">
                                            {{isset($detail_lembaga->alamat) ? $detail_lembaga->alamat : '-'}}
                                        </p>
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
                                            <span class="font-weight400 text-muted" style="font-size: 16px;"> {{isset($detail_lembaga->updated_at) ? $detail_lembaga->updated_at : '-'}}</span>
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
                                            <span class="font-weight400 text-muted" style="font-size: 16px;">{{isset($detail_lembaga->nsm) ? $detail_lembaga->nsm : '-'}}</span>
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
                                            <span class="font-weight400 text-muted" style="font-size: 16px;">{{isset($detail_lembaga->nama_lembaga) ? $detail_lembaga->nama_lembaga : '-'}}</span>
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
                                            <span class="font-weight400 text-muted" style="font-size: 16px;">-</span>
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
                                            <span class="font-weight400 text-muted" style="font-size: 16px;">{{isset($detail_lembaga->nomor_sk_lembaga) ? $detail_lembaga->nomor_sk_lembaga : '-'}}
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
                                            <span class="font-weight400 text-muted" style="font-size: 16px;">{{isset($detail_lembaga->tanggal_sk_lembaga) ? $detail_lembaga->tanggal_sk_lembaga : '-'}} </span>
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
                                            <span class="font-weight400 text-muted" style="font-size: 16px;">{{isset($detail_lembaga->telepon) ? $detail_lembaga->telepon : '-'}}<span>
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
                                            <span class="font-weight400 text-muted" style="font-size: 16px;">{{isset($detail_lembaga->email) ? $detail_lembaga->email : '-'}}</span>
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
                        </div>

                    </div>
                    <div class="row mx-5  mt-4  rounded-3 border-0">
                        <div class="col-12">
                            <div class="row pt-2  p-3 ">
                                <div class="col-3">
                                    <span class="font-weight700 text-dark">Pendidikan yang diselenggarakan</span>
                                </div>
                                <div class="col-7 text-start">
                                    <span class="font-weight400 text-gray"> : {{$detail_lembaga->jenjang($detail_lembaga->jenisLembaga->jenis_lembaga)}}</span>
                                </div>
                            </div>
                            <div class="row pt-2  p-3 " style="background-color: #f0f6f4;">
                                <div class="col-3">
                                    <span class="font-weight700 text-dark">Potensi Unggulan Ekonomi</span>
                                </div>
                                <div class="col-7 text-start">
                                    <span class="font-weight400 text-gray"> : {{ isset($detail_lembaga->potensiEkonomi->desc) ? $detail_lembaga->potensiEkonomi->desc : '-'}}</span>
                                </div>
                            </div>
                            <div class="row pt-2  p-3 ">
                                <div class="col-3">
                                    <span class="font-weight700 text-dark">Potensi Unggulan Keagamaan</span>
                                </div>
                                <div class="col-7 text-start">
                                    <span class="font-weight400 text-gray"> : -</span>
                                </div>
                            </div>
                            <div class="row pt-2  p-3 " style="background-color: #f0f6f4">
                                <div class="col-3">
                                    <span class="font-weight700 text-dark">Kategori Wilayah</span>
                                </div>
                                <div class="col-7 text-start">
                                    <span class="font-weight400 text-gray"> : {{isset($detail_lembaga->geografi->desc) ? $detail_lembaga->geografi->desc : '-'}}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row" style="display: none;">
                        <div class="row">
                        
                        </div>
    
                    </div>
                </div>
                <div class="card card-body">
                    <div class="row d-flex justify-content-center">
                        <div class="row ">
                            <div class="mx-4 nav nav-tabs" style=" " id="nav-tab" role="tablist">
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-santri-tab"
                                    data-toggle="tab" href="#nav-santri" type="button" role="tab"
                                    aria-controls="nav-santri" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">SANTRI</span>
                                            <img style="width: 20px; height: 20px; "
                                                src="{{ asset('asset_direktorat/icons/santri-profileponpes.png') }}"
                                                alt="" srcset="">
                                        </div>
                                    </div>
                                </div>
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-asatidz-tab"
                                    data-toggle="tab" href="#nav-asatidz" type="button" role="tab"
                                    aria-controls="nav-asatidz" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">ASATIDZ</span>
                                            <img style="width: 20px; height: 20px; "
                                                src="{{ asset('asset_direktorat/icons/asatidz-profileponpes.png') }}"
                                                alt="" srcset="">
                                        </div>
                                    </div>
                                </div>
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-sarpras-tab"
                                    data-toggle="tab" href="#nav-sarpras" type="button" role="tab"
                                    aria-controls="nav-sarpras" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">SARPRAS</span>
                                            <img style="width: 20px; height: 20px; "
                                                src="{{ asset('asset_direktorat/icons/sarpras-profileponpes.png') }}"
                                                alt="" srcset="">
                                        </div>
                                    </div>
                                </div>
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-sanitasi-tab"
                                    data-toggle="tab" href="#nav-sanitasi" type="button" role="tab"
                                    aria-controls="nav-sanitasi" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">SANITASI</span>
                                            <img style="width: 20px; height: 20px; "
                                                src="{{ asset('asset_direktorat/icons/sanitasi-profileponpes.png') }}"
                                                alt="" srcset="">
                                        </div>
                                    </div>
                                </div>
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark" id="nav-riwayatbantuan-tab"
                                    data-toggle="tab" href="#nav-riwayatbantuan" type="button" role="tab"
                                    aria-controls="nav-riwayatbantuan" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12 ">
                                            <span class="mr-3 font-weight800 font-size14">RIWAYAT BANTUAN</span>
                                            <img style="width: 20px; height: 20px; "
                                                src="{{ asset('asset_direktorat/icons/riwayatbantuan-profileponpes.png') }}"
                                                alt="" srcset="">
                                        </div>
                                    </div>
                                </div>
                                <div style=" text-decoration: none; "
                                    class="    nav-item nav-item-profileponpes     text-dark active" id="nav-viewall-tab"
                                    data-toggle="tab" href="#nav-viewall" type="button" role="tab"
                                    aria-controls="nav-viewall" aria-selected="true">
                                    <div class="d-flex  mx-3 p-2">
                                        <div class="col-12">
                                            <span class="mr-3 font-weight800 font-size14">VIEW ALL</span>
                                            <i class="fa-solid fa-eye " style="color: #17A051;"></i>
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="tab-content col-12" id="nav-tabContent">
                                {{-- // Tab santri --}}
                                <div class="tab-pane fade  container " id="nav-santri"
                                    style="border: none; box-shadow: none;" role="tabpanel"
                                    aria-labelledby="nav-santri-tab">

                                    <div class="col-12   ">
                                        <div class="row  mt-4  mx-5    ">
                                            <div class="col-12   border border-2 border-primary"
                                                style="border-radius: 5px;">
                                                <div class="row ">
                                                    <div class="mx-5 col-12 text-start">
                                                        <span class=" font-weight800 font-size-20"
                                                            style="color: #3C4952;">SANTRI</span>
                                                    </div>
                                                    <div class=" col-12">
                                                        <div class="row" style="width: 700px;">
                                                            <div class="col-5">
                                                                <div id="total_santri" style="height: 300px;">

                                                                </div>
                                                            </div>
                                                            <div class="col-7 text-start mt-5 ">
                                                                <div class="row mt-2">
                                                                    <div id="santri_mukim" class="col-4"
                                                                        style="height: 80px;">

                                                                    </div>
                                                                    <div class="col-8 mt-5 " style="margin-left: -10px;">
                                                                        <span
                                                                            class="font-weight600 font-size19 text-dark">{{$data_santri['santri_laki']['jumlah']}}
                                                                            SANTRI LAKI-LAKI</span>
                                                                    </div>
                                                                </div>
                                                                <div class="row mt-2">
                                                                    <div id="santri_tidak_mukim" class="col-4"
                                                                        style="height: 80px;">

                                                                    </div>
                                                                    <div class="col-8 mt-5 " style="margin-left: -10px;">
                                                                        <span
                                                                            class="font-weight600 font-size19 text-dark">{{$data_santri['santri_perempuan']['jumlah']}}
                                                                            SANTRI PEREMPUAN</span>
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
                                {{-- // Tab santri --}}

                                {{-- // Tab asatidz --}}
                                <div class="tab-pane fade  container " id="nav-asatidz"
                                    style="border: none; box-shadow: none;" role="tabpanel"
                                    aria-labelledby="nav-asatidz-tab">

                                    <div class="col-12   ">
                                        <div class="row  mt-4  mx-5    ">
                                            <div class="col-12  border border-2 border-warning"
                                                style="border-radius: 5px;">
                                                <div class="row ">
                                                    <div class="col-12">
                                                        <div class="row  mx-5">
                                                            <div class="col-10 text-start">
                                                                <span class=" font-weight800 font-size-20"
                                                                    style="color: #3C4952;">ASATIDZ</span>
                                                            </div>
                                                            <div class=" col-2 text-end">

                                                                @if (empty(array_filter($data_ustadz)))
                                                               
                                                                @else
                                                                <a href="{{ route('direktorat.kelembagaan.daftar_asatidz_view',$detail_lembaga->id) }}"
                                                                    class="btn btn-md btn-success">Detail &nbsp;<i
                                                                        class="fa-solid fa-circle-arrow-right "></i> </a>
                                                                @endif
                
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class=" col-12 mt-3">
                                                        <div id="asatidz-chart" style="width: 700px;">

                                                        </div>

                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                                {{-- // Tab asatidz --}}

                                {{-- // Tab sarpras --}}
                                <div class="tab-pane fade  container " id="nav-sarpras"
                                    style="border: none; box-shadow: none;" role="tabpanel"
                                    aria-labelledby="nav-sarpras-tab">

                                    <div class="row   mt-4  mx-5   ">
                                        <div class="col-12 rounded-3 border border-2 border-success">
                                            <div class="row mx-1">
                                                <div class="px-4 p-3 col-6 text-start">
                                                    <span class="mx-2 font-weight800 font-size-20"
                                                        style="color: #3C4952;">SARANA DAN PRASARANA</span>

                                                </div>

                                                <div class=" col-12 text-start">

                                                </div>
                                                <div class="  col-12">
                                                    <div class="row pt-2 p-3">
                                                        <div class="col-3">
                                                            <span class="fw-bolder text-gray">Sumber
                                                                Listrik</span>
                                                        </div>
                                                        <div class="col-7 text-start">
                                                            <span class="fw-normal text-gray">: Daya 900 W</span>
                                                        </div>
                                                    </div>
                                                    <div class="row pt-2 p-3">
                                                        <div class="col-3">
                                                            <span class="fw-bolder text-gray">Internet</span>
                                                        </div>
                                                        <div class="col-7 text-start">
                                                            <span class="fw-normal text-gray">:
                                                                Telkom/Speedy</span>
                                                        </div>
                                                    </div>
                                                    <div class="row pt-2 p-3">
                                                        <div class="col-3">
                                                            <span class="fw-bolder text-gray">Kualitas
                                                                Internet</span>
                                                        </div>
                                                        <div class="col-7 text-start">
                                                            <span class="fw-normal text-gray">: Sangat Baik</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="  col-12 ">
                                                    <div class="row pt-2 p-3 ">
                                                        <table class="table  ">
                                                            <thead>
                                                                <tr>
                                                                    <th rowspan="2" class="p-4 w-25">Sumber
                                                                        Perolehan
                                                                        Tanah</th>
                                                                    <th colspan="3">Luas Tanah (m2)</th>
                                                                </tr>
                                                                <tr>
                                                                    <th>Bersertifikat</th>
                                                                    <th>Belum</th>
                                                                    <th>Total</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr style="background-color: #f0f6f4">
                                                                    <td>Pengadaan Sendiri/Mandiri</td>
                                                                    <td>1,860</td>
                                                                    <td>0</td>
                                                                    <td>1,860</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Wakaf/Hibah</td>
                                                                    <td>1</td>
                                                                    <td>0</td>
                                                                    <td>1</td>
                                                                </tr>
                                                                <tr style="background-color: #f0f6f4">
                                                                    <td>Menyewa/Kontrak</td>
                                                                    <td>0</td>
                                                                    <td>0</td>
                                                                    <td>0</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Menumpang/Meminjam</td>
                                                                    <td>0</td>
                                                                    <td>0</td>
                                                                    <td>0</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="  col-12 ">
                                                    <div class="row card card-body mx-1 pt-2 p-3 ">
                                                        <table class="table  ">
                                                            <thead>
                                                                <tr>
                                                                    <th>Ruangan</th>
                                                                    <th>B</th>
                                                                    <th>RR</th>
                                                                    <th>RS</th>
                                                                    <th>RB</th>
                                                                    <th>Total</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr style="background-color: #f0f6f4">
                                                                    <td>Ruang Kelas</td>
                                                                    <td>2</td>
                                                                    <td>2</td>
                                                                    <td>2</td>
                                                                    <td>2</td>
                                                                    <td>8</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Ruang Kepala</td>
                                                                    <td>0</td>
                                                                    <td>0</td>
                                                                    <td>0</td>
                                                                    <td>0</td>
                                                                    <td>0</td>
                                                                </tr>
                                                                <tr style="background-color: #f0f6f4">
                                                                    <td>Ruang Guru</td>
                                                                    <td>2</td>
                                                                    <td>2</td>
                                                                    <td>2</td>
                                                                    <td>2</td>
                                                                    <td>8</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Masjd</td>
                                                                    <td>0</td>
                                                                    <td>0</td>
                                                                    <td>0</td>
                                                                    <td>0</td>
                                                                    <td>0</td>
                                                                </tr>
                                                                <tr style="background-color: #f0f6f4">
                                                                    <td>Perpustakaan</td>
                                                                    <td>2</td>
                                                                    <td>2</td>
                                                                    <td>2</td>
                                                                    <td>2</td>
                                                                    <td>8</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Aula</td>
                                                                    <td>0</td>
                                                                    <td>0</td>
                                                                    <td>0</td>
                                                                    <td>0</td>
                                                                    <td>0</td>
                                                                </tr>
                                                                <tr style="background-color: #f0f6f4">
                                                                    <td>Asrama Putra</td>
                                                                    <td>0</td>
                                                                    <td>0</td>
                                                                    <td>0</td>
                                                                    <td>0</td>
                                                                    <td>0</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Asrama Putri</td>
                                                                    <td>0</td>
                                                                    <td>0</td>
                                                                    <td>0</td>
                                                                    <td>0</td>
                                                                    <td>0</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class="  col-12 ">
                                                    <div class="row pt-2 p-3 ">
                                                        <table class="table  ">
                                                            <thead>
                                                                <tr>
                                                                    <th rowspan="2" class="p-4 w-25">Sarana</th>
                                                                    <th colspan="3">Kondisi</th>
                                                                </tr>
                                                                <tr>
                                                                    <th>Baik</th>
                                                                    <th>Rusak</th>
                                                                    <th>Total</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr style="background-color: #f0f6f4">
                                                                    <td>Kursi Sewa</td>
                                                                    <td>50</td>
                                                                    <td>2</td>
                                                                    <td>52</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Meja Siswa</td>
                                                                    <td>50</td>
                                                                    <td>2</td>
                                                                    <td>52</td>
                                                                </tr>
                                                                <tr style="background-color: #f0f6f4">
                                                                    <td>Kursi Guru</td>
                                                                    <td>2</td>
                                                                    <td>0</td>
                                                                    <td>2</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Meja Guru</td>
                                                                    <td>2</td>
                                                                    <td>0</td>
                                                                    <td>2</td>
                                                                </tr>
                                                                <tr style="background-color: #f0f6f4">
                                                                    <td>Papan Tulis</td>
                                                                    <td>3</td>
                                                                    <td>0</td>
                                                                    <td>3</td>
                                                                </tr>

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- // Tab sarpras --}}
                                {{-- // Tab sanitasi --}}
                                <div class="tab-pane fade  container " id="nav-sanitasi"
                                    style="border: none; box-shadow: none;" role="tabpanel"
                                    aria-labelledby="nav-sanitasi-tab">

                                    <div class="row   mt-4  mx-5  rounded-3 border border-2 border-danger ">
                                        <div class="col-12">
                                            <div class="row mx-1">
                                                <div class="col-6 px-4 p-3  text-start">
                                                    <span class="mx-2 font-weight800 font-size-20"
                                                        style="color: #3C4952;">SANITASI</span>

                                                </div>

                                                <div class=" col-12 text-start">

                                                </div>
                                                <div class=" col-12">
                                                    <div class="row pt-2 p-3">
                                                        <div class="col-6">
                                                            <span class="fw-bolder text-gray">1.Kecukupan Air
                                                                Sanitasi</span>
                                                        </div>
                                                        <div class="col-3 text-start">
                                                            <span class="fw-normal text-gray">: Cukup Setiap
                                                                Saat</span>
                                                        </div>
                                                    </div>
                                                    <div class="row pt-2 p-3">
                                                        <div class="col-6">
                                                            <span class="fw-bolder text-gray">2. Sumber Air
                                                                Sanitasi</span>
                                                        </div>
                                                        <div class="col-3 text-start">
                                                            <span class="fw-normal text-gray">: Sumur
                                                                Terlindungi</span>
                                                        </div>
                                                    </div>
                                                    <div class="row pt-2 p-3">
                                                        <div class="col-6">
                                                            <span class="fw-bolder text-gray">3. Air Minum untuk
                                                                Santri</span>
                                                        </div>
                                                        <div class="col-3 text-start">
                                                            <span class="fw-normal text-gray">: Disediakan oleh
                                                                Lembaga</span>
                                                        </div>
                                                    </div>
                                                    <div class="row pt-2 p-3">
                                                        <div class="col-6">
                                                            <span class="fw-bolder text-gray">4. Apakah tersedia
                                                                toilet/jamban untuk
                                                                santri ?</span>
                                                        </div>
                                                        <div class="col-3 text-start">
                                                            <span class="fw-normal text-gray">: Ada</span>
                                                        </div>
                                                    </div>
                                                    <div class="row pt-2 p-3">
                                                        <div class="col-6">
                                                            <span class="fw-bolder text-gray">5. Apakah
                                                                toilet/jamban
                                                                dipisah antara
                                                                laki-laki dan perempuan?</span>
                                                        </div>
                                                        <div class="col-3 text-start">
                                                            <span class="fw-normal text-gray">: Ada</span>
                                                        </div>
                                                    </div>
                                                    <div class="row pt-2 p-3">
                                                        <div class="col-6">
                                                            <span class="fw-bolder text-gray">6. Jumlah
                                                                toilet/jamban
                                                                santri</span>
                                                        </div>
                                                        <div class="col-3 text-start">
                                                            <span class="fw-normal text-gray">: </span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class=" col-12 ">
                                                    <div class="row pt-2 p-3 ">
                                                        <table class="table  ">
                                                            <thead>
                                                                <tr>
                                                                    <th rowspan="2" class="p-4 w-25">Jenis
                                                                        Toilet/Jamban Santri</th>
                                                                    <th style=""></th>
                                                                    <th colspan="1">Kondisi</th>
                                                                    <th></th>
                                                                </tr>
                                                                <tr>
                                                                    <th class="w-25">Tipe Toilet/
                                                                        Jamban *)</th>
                                                                    <th>Baik</th>
                                                                    <th>Rusak</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr style="background-color: #f0f6f4">
                                                                    <td>Toilet/jamban santri laki-laki</td>
                                                                    <td>Leher Angsa</td>
                                                                    <td>1</td>
                                                                    <td>0</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Toilet/jamban santri laki-laki</td>
                                                                    <td>Leher Angsa</td>
                                                                    <td>1</td>
                                                                    <td>0</td>
                                                                </tr>
                                                                <tr style="background-color: #f0f6f4">
                                                                    <td>Toilet/jamban santri laki-laki</td>
                                                                    <td>Leher Angsa</td>
                                                                    <td>1</td>
                                                                    <td>0</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>Toilet/jamban santri laki-laki</td>
                                                                    <td>Leher Angsa</td>
                                                                    <td>1</td>
                                                                    <td>0</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                                <div class=" col-12">
                                                    <div class="row pt-2 p-3">
                                                        <div class="col-6">
                                                            <span class="fw-bolder text-gray">7. Jumlah tempat
                                                                cuci
                                                                tangan yang
                                                                berfungsi</span>
                                                        </div>
                                                        <div class="col-3 text-start">
                                                            <span class="fw-normal text-gray">: 2</span>
                                                        </div>
                                                    </div>
                                                    <div class="row pt-2 p-3">
                                                        <div class="col-6">
                                                            <span class="fw-bolder text-gray">8. Apakah sabun dan
                                                                air
                                                                mengalir pada
                                                                tempat
                                                                cuci tangan?</span>
                                                        </div>
                                                        <div class="col-3 text-start">
                                                            <span class="fw-normal text-gray">: Tidak</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- // Tab sanitasi --}}
                                {{-- // Tab riwayat bantuan --}}
                                <div class="tab-pane fade  container " id="nav-riwayatbantuan"
                                    style="border: none; box-shadow: none;" role="tabpanel"
                                    aria-labelledby="nav-riwayatbantuan-tab">
                                    <div class="row  mb-5  mt-4  mx-5  rounded-3 border border-2 border-primary ">
                                        <div class="col-12">
                                            <div class="row mx-1">
                                                <div class=" px-4 p-3 col-6  text-start">
                                                    <span class="mx-2 font-weight800 font-size-20"
                                                        style="color: #3C4952;">RIWAYAT BANTUAN</span>

                                                </div>
                                                <div class=" col-12">
                                                    <table class="table table-borderless ">
                                                        <thead class="bg-primary text-light">
                                                            <tr>
                                                                <th>No.</th>
                                                                <th>Nama Program</th>
                                                                <th>Sasaran</th>
                                                                <th>Tahun</th>
                                                                <th>Status Bantuan</th>
                                                                <th>Jumlah Bantuan</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr style="background-color: #f0f6f4 ">
                                                                <td>1.</td>
                                                                <td>RKB (Ruang Kelas Baru)</td>
                                                                <td>Pesantren Pondok Pesantren Salafiyah</td>
                                                                <td>2020</td>
                                                                <td><span
                                                                        class="badge badge-sm badge-success">Dibuka</span>
                                                                </td>
                                                                <td>Rp.100.000.000</td>
                                                            </tr>
                                                            <tr>
                                                                <td>2.</td>
                                                                <td>RKB (Ruang Kelas Baru)</td>
                                                                <td>Pesantren Pondok Pesantren Salafiyah</td>
                                                                <td>2020</td>
                                                                <td><span
                                                                        class="badge badge-sm badge-danger">Dibuka</span>
                                                                </td>
                                                                <td>Rp.100.000.000</td>
                                                            </tr>
                                                            <tr style="background-color: #f0f6f4 ">
                                                                <td>3.</td>
                                                                <td>RKB (Ruang Kelas Baru)</td>
                                                                <td>Pesantren Pondok Pesantren Salafiyah</td>
                                                                <td>2020</td>
                                                                <td><span
                                                                        class="badge badge-sm badge-success">Dibuka</span>
                                                                </td>
                                                                <td>Rp.100.000.000</td>
                                                            </tr>
                                                            <tr>
                                                                <td>4.</td>
                                                                <td>RKB (Ruang Kelas Baru)</td>
                                                                <td>Pesantren Pondok Pesantren Salafiyah</td>
                                                                <td>2020</td>
                                                                <td><span
                                                                        class="badge badge-sm badge-danger">Dibuka</span>
                                                                </td>
                                                                <td>Rp.100.000.000</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- // Tab riwayat bantuan --}}

                                {{-- // Tab View All --}}
                                <div class="tab-pane fade  container active show " id="nav-viewall"
                                    style="border: none; box-shadow: none;" role="tabpanel"
                                    aria-labelledby="nav-viewall-tab">

                                    <div class="col-12   ">
                                        <div class="row  mt-4  mx-5 d-flex justify-content-center   ">
                                            <div class="col-5 mr-3  border border-2 border-primary"
                                                style="border-radius: 5px;">
                                                <div class="row ">
                                                    <div class="mx-5 col-12 text-start">
                                                        <span class=" font-weight800 font-size-20"
                                                            style="color: #3C4952;">SANTRI</span>
                                                    </div>
                                                    <div class=" col-12">
                                                        <div class="row">
                                                            <div class="col-5">
                                                                <div id="total_santriall" style="height: 200px;">

                                                                </div>
                                                            </div>
                                                            <div class="col-7 text-start ">
                                                                <div class="row mt-2">
                                                                    <div id="santri_mukimall" class="col-4"
                                                                        style="height: 80px;">

                                                                    </div>
                                                                    <div class="col-8 mt-5 "
                                                                        style="margin-left: -10px;">
                                                                        <span
                                                                            class="font-weight600 font-size19 text-dark">{{$data_santri['santri_laki']['jumlah']}}
                                                                            SANTRI LAKI-LAKI</span>
                                                                    </div>
                                                                </div>
                                                                <div class="row mt-2">
                                                                    <div id="santri_tidak_mukimall" class="col-4"
                                                                        style="height: 80px;">

                                                                    </div>
                                                                    <div class="col-8 mt-5 "
                                                                        style="margin-left: -10px;">
                                                                        <span
                                                                            class="font-weight600 font-size19 text-dark">{{$data_santri['santri_perempuan']['jumlah']}}
                                                                            SANTRI PEREMPUAN</span>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-5 ml-3 border border-2 border-warning"
                                                style="border-radius: 5px;">
                                                <div class="row ">
                                                    <div class="col-12 ">
                                                        <div class="row mx-3">
                                                            <div class="col-9 text-start">
                                                                <span class=" font-weight800 font-size-20"
                                                                    style="color: #3C4952;">ASATIDZ</span>
                                                            </div>
                                                            <div class=" col-3 text-start">
                                                                @if (empty(array_filter($data_ustadz)))
                                                               
                                                                @else
                                                                <a href="{{ route('direktorat.kelembagaan.daftar_asatidz_view',$detail_lembaga->id) }}"
                                                                    class="btn btn-md btn-success">Detail &nbsp;<i
                                                                        class="fa-solid fa-circle-arrow-right "></i> </a>
                                                                @endif
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class=" col-12 mt-3" style="height: 250px;">
                                                        <div id="asatidz-chartall" style="height: 250px;">

                                                        </div>

                                                    </div>
                                                </div>
                                            </div>


                                        </div>
                                        <div class="row   mt-4  mx-5   ">
                                            <div class="col-12 rounded-3 border border-2 border-success">
                                                <div class="row mx-1">
                                                    <div class="px-4 p-3 col-6 text-start">
                                                        <span class="mx-2 font-weight800 font-size-20"
                                                            style="color: #3C4952;">SARANA DAN PRASARANA</span>

                                                    </div>

                                                    <div class=" col-12 text-start">

                                                    </div>
                                                    <div class="  col-12">
                                                        <div class="row pt-2 p-3">
                                                            <div class="col-3">
                                                                <span class="fw-bolder text-gray">Sumber
                                                                    Listrik</span>
                                                            </div>
                                                            <div class="col-7 text-start">
                                                                <span class="fw-normal text-gray">: Daya 900 W</span>
                                                            </div>
                                                        </div>
                                                        <div class="row pt-2 p-3">
                                                            <div class="col-3">
                                                                <span class="fw-bolder text-gray">Internet</span>
                                                            </div>
                                                            <div class="col-7 text-start">
                                                                <span class="fw-normal text-gray">:
                                                                    Telkom/Speedy</span>
                                                            </div>
                                                        </div>
                                                        <div class="row pt-2 p-3">
                                                            <div class="col-3">
                                                                <span class="fw-bolder text-gray">Kualitas
                                                                    Internet</span>
                                                            </div>
                                                            <div class="col-7 text-start">
                                                                <span class="fw-normal text-gray">: Sangat Baik</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="  col-12 ">
                                                        <div class="row pt-2 p-3 ">
                                                            <table class="table  ">
                                                                <thead>
                                                                    <tr>
                                                                        <th rowspan="2" class="p-4 w-25">Sumber
                                                                            Perolehan
                                                                            Tanah</th>
                                                                        <th colspan="3">Luas Tanah (m2)</th>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Bersertifikat</th>
                                                                        <th>Belum</th>
                                                                        <th>Total</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr style="background-color: #f0f6f4">
                                                                        <td>Pengadaan Sendiri/Mandiri</td>
                                                                        <td>1,860</td>
                                                                        <td>0</td>
                                                                        <td>1,860</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Wakaf/Hibah</td>
                                                                        <td>1</td>
                                                                        <td>0</td>
                                                                        <td>1</td>
                                                                    </tr>
                                                                    <tr style="background-color: #f0f6f4">
                                                                        <td>Menyewa/Kontrak</td>
                                                                        <td>0</td>
                                                                        <td>0</td>
                                                                        <td>0</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Menumpang/Meminjam</td>
                                                                        <td>0</td>
                                                                        <td>0</td>
                                                                        <td>0</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="  col-12 ">
                                                        <div class="row card card-body mx-1 pt-2 p-3 ">
                                                            <table class="table  ">
                                                                <thead>
                                                                    <tr>
                                                                        <th>Ruangan</th>
                                                                        <th>B</th>
                                                                        <th>RR</th>
                                                                        <th>RS</th>
                                                                        <th>RB</th>
                                                                        <th>Total</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr style="background-color: #f0f6f4">
                                                                        <td>Ruang Kelas</td>
                                                                        <td>2</td>
                                                                        <td>2</td>
                                                                        <td>2</td>
                                                                        <td>2</td>
                                                                        <td>8</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Ruang Kepala</td>
                                                                        <td>0</td>
                                                                        <td>0</td>
                                                                        <td>0</td>
                                                                        <td>0</td>
                                                                        <td>0</td>
                                                                    </tr>
                                                                    <tr style="background-color: #f0f6f4">
                                                                        <td>Ruang Guru</td>
                                                                        <td>2</td>
                                                                        <td>2</td>
                                                                        <td>2</td>
                                                                        <td>2</td>
                                                                        <td>8</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Masjd</td>
                                                                        <td>0</td>
                                                                        <td>0</td>
                                                                        <td>0</td>
                                                                        <td>0</td>
                                                                        <td>0</td>
                                                                    </tr>
                                                                    <tr style="background-color: #f0f6f4">
                                                                        <td>Perpustakaan</td>
                                                                        <td>2</td>
                                                                        <td>2</td>
                                                                        <td>2</td>
                                                                        <td>2</td>
                                                                        <td>8</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Aula</td>
                                                                        <td>0</td>
                                                                        <td>0</td>
                                                                        <td>0</td>
                                                                        <td>0</td>
                                                                        <td>0</td>
                                                                    </tr>
                                                                    <tr style="background-color: #f0f6f4">
                                                                        <td>Asrama Putra</td>
                                                                        <td>0</td>
                                                                        <td>0</td>
                                                                        <td>0</td>
                                                                        <td>0</td>
                                                                        <td>0</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Asrama Putri</td>
                                                                        <td>0</td>
                                                                        <td>0</td>
                                                                        <td>0</td>
                                                                        <td>0</td>
                                                                        <td>0</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class="  col-12 ">
                                                        <div class="row pt-2 p-3 ">
                                                            <table class="table  ">
                                                                <thead>
                                                                    <tr>
                                                                        <th rowspan="2" class="p-4 w-25">Sarana</th>
                                                                        <th colspan="3">Kondisi</th>
                                                                    </tr>
                                                                    <tr>
                                                                        <th>Baik</th>
                                                                        <th>Rusak</th>
                                                                        <th>Total</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr style="background-color: #f0f6f4">
                                                                        <td>Kursi Sewa</td>
                                                                        <td>50</td>
                                                                        <td>2</td>
                                                                        <td>52</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Meja Siswa</td>
                                                                        <td>50</td>
                                                                        <td>2</td>
                                                                        <td>52</td>
                                                                    </tr>
                                                                    <tr style="background-color: #f0f6f4">
                                                                        <td>Kursi Guru</td>
                                                                        <td>2</td>
                                                                        <td>0</td>
                                                                        <td>2</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Meja Guru</td>
                                                                        <td>2</td>
                                                                        <td>0</td>
                                                                        <td>2</td>
                                                                    </tr>
                                                                    <tr style="background-color: #f0f6f4">
                                                                        <td>Papan Tulis</td>
                                                                        <td>3</td>
                                                                        <td>0</td>
                                                                        <td>3</td>
                                                                    </tr>

                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row   mt-4  mx-5  rounded-3 border border-2 border-danger ">
                                            <div class="col-12">
                                                <div class="row mx-1">
                                                    <div class="col-6 px-4 p-3  text-start">
                                                        <span class="mx-2 font-weight800 font-size-20"
                                                            style="color: #3C4952;">SANITASI</span>

                                                    </div>

                                                    <div class=" col-12 text-start">

                                                    </div>
                                                    <div class=" col-12">
                                                        <div class="row pt-2 p-3">
                                                            <div class="col-6">
                                                                <span class="fw-bolder text-gray">1.Kecukupan Air
                                                                    Sanitasi</span>
                                                            </div>
                                                            <div class="col-3 text-start">
                                                                <span class="fw-normal text-gray">: Cukup Setiap
                                                                    Saat</span>
                                                            </div>
                                                        </div>
                                                        <div class="row pt-2 p-3">
                                                            <div class="col-6">
                                                                <span class="fw-bolder text-gray">2. Sumber Air
                                                                    Sanitasi</span>
                                                            </div>
                                                            <div class="col-3 text-start">
                                                                <span class="fw-normal text-gray">: Sumur
                                                                    Terlindungi</span>
                                                            </div>
                                                        </div>
                                                        <div class="row pt-2 p-3">
                                                            <div class="col-6">
                                                                <span class="fw-bolder text-gray">3. Air Minum untuk
                                                                    Santri</span>
                                                            </div>
                                                            <div class="col-3 text-start">
                                                                <span class="fw-normal text-gray">: Disediakan oleh
                                                                    Lembaga</span>
                                                            </div>
                                                        </div>
                                                        <div class="row pt-2 p-3">
                                                            <div class="col-6">
                                                                <span class="fw-bolder text-gray">4. Apakah tersedia
                                                                    toilet/jamban untuk
                                                                    santri ?</span>
                                                            </div>
                                                            <div class="col-3 text-start">
                                                                <span class="fw-normal text-gray">: Ada</span>
                                                            </div>
                                                        </div>
                                                        <div class="row pt-2 p-3">
                                                            <div class="col-6">
                                                                <span class="fw-bolder text-gray">5. Apakah
                                                                    toilet/jamban
                                                                    dipisah antara
                                                                    laki-laki dan perempuan?</span>
                                                            </div>
                                                            <div class="col-3 text-start">
                                                                <span class="fw-normal text-gray">: Ada</span>
                                                            </div>
                                                        </div>
                                                        <div class="row pt-2 p-3">
                                                            <div class="col-6">
                                                                <span class="fw-bolder text-gray">6. Jumlah
                                                                    toilet/jamban
                                                                    santri</span>
                                                            </div>
                                                            <div class="col-3 text-start">
                                                                <span class="fw-normal text-gray">: </span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class=" col-12 ">
                                                        <div class="row pt-2 p-3 ">
                                                            <table class="table  ">
                                                                <thead>
                                                                    <tr>
                                                                        <th rowspan="2" class="p-4 w-25">Jenis
                                                                            Toilet/Jamban Santri</th>
                                                                        <th style=""></th>
                                                                        <th colspan="1">Kondisi</th>
                                                                        <th></th>
                                                                    </tr>
                                                                    <tr>
                                                                        <th class="w-25">Tipe Toilet/
                                                                            Jamban *)</th>
                                                                        <th>Baik</th>
                                                                        <th>Rusak</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    <tr style="background-color: #f0f6f4">
                                                                        <td>Toilet/jamban santri laki-laki</td>
                                                                        <td>Leher Angsa</td>
                                                                        <td>1</td>
                                                                        <td>0</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Toilet/jamban santri laki-laki</td>
                                                                        <td>Leher Angsa</td>
                                                                        <td>1</td>
                                                                        <td>0</td>
                                                                    </tr>
                                                                    <tr style="background-color: #f0f6f4">
                                                                        <td>Toilet/jamban santri laki-laki</td>
                                                                        <td>Leher Angsa</td>
                                                                        <td>1</td>
                                                                        <td>0</td>
                                                                    </tr>
                                                                    <tr>
                                                                        <td>Toilet/jamban santri laki-laki</td>
                                                                        <td>Leher Angsa</td>
                                                                        <td>1</td>
                                                                        <td>0</td>
                                                                    </tr>
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                    <div class=" col-12">
                                                        <div class="row pt-2 p-3">
                                                            <div class="col-6">
                                                                <span class="fw-bolder text-gray">7. Jumlah tempat
                                                                    cuci
                                                                    tangan yang
                                                                    berfungsi</span>
                                                            </div>
                                                            <div class="col-3 text-start">
                                                                <span class="fw-normal text-gray">: 2</span>
                                                            </div>
                                                        </div>
                                                        <div class="row pt-2 p-3">
                                                            <div class="col-6">
                                                                <span class="fw-bolder text-gray">8. Apakah sabun dan
                                                                    air
                                                                    mengalir pada
                                                                    tempat
                                                                    cuci tangan?</span>
                                                            </div>
                                                            <div class="col-3 text-start">
                                                                <span class="fw-normal text-gray">: Tidak</span>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row  mb-5  mt-4  mx-5  rounded-3 border border-2 border-primary ">
                                            <div class="col-12">
                                                <div class="row mx-1">
                                                    <div class=" px-4 p-3 col-6  text-start">
                                                        <span class="mx-2 font-weight800 font-size-20"
                                                            style="color: #3C4952;">RIWAYAT BANTUAN</span>

                                                    </div>
                                                    <div class=" col-12">
                                                        <table class="table table-borderless ">
                                                            <thead class="bg-primary text-light">
                                                                <tr>
                                                                    <th>No.</th>
                                                                    <th>Nama Program</th>
                                                                    <th>Sasaran</th>
                                                                    <th>Tahun</th>
                                                                    <th>Status Bantuan</th>
                                                                    <th>Jumlah Bantuan</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr style="background-color: #f0f6f4 ">
                                                                    <td>1.</td>
                                                                    <td>RKB (Ruang Kelas Baru)</td>
                                                                    <td>Pesantren Pondok Pesantren Salafiyah</td>
                                                                    <td>2020</td>
                                                                    <td><span
                                                                            class="badge badge-sm badge-success">Dibuka</span>
                                                                    </td>
                                                                    <td>Rp.100.000.000</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>2.</td>
                                                                    <td>RKB (Ruang Kelas Baru)</td>
                                                                    <td>Pesantren Pondok Pesantren Salafiyah</td>
                                                                    <td>2020</td>
                                                                    <td><span
                                                                            class="badge badge-sm badge-danger">Dibuka</span>
                                                                    </td>
                                                                    <td>Rp.100.000.000</td>
                                                                </tr>
                                                                <tr style="background-color: #f0f6f4 ">
                                                                    <td>3.</td>
                                                                    <td>RKB (Ruang Kelas Baru)</td>
                                                                    <td>Pesantren Pondok Pesantren Salafiyah</td>
                                                                    <td>2020</td>
                                                                    <td><span
                                                                            class="badge badge-sm badge-success">Dibuka</span>
                                                                    </td>
                                                                    <td>Rp.100.000.000</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>4.</td>
                                                                    <td>RKB (Ruang Kelas Baru)</td>
                                                                    <td>Pesantren Pondok Pesantren Salafiyah</td>
                                                                    <td>2020</td>
                                                                    <td><span
                                                                            class="badge badge-sm badge-danger">Dibuka</span>
                                                                    </td>
                                                                    <td>Rp.100.000.000</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                {{-- // Tab View All --}}

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/highcharts/10.1.0/highcharts.js"
        integrity="sha512-8mNMOCKB2dbqlbvEAC4C4aMIioDavSLzEHF4P/A+V8ODWoaRnBz4zar7CGM8o1teyAV1sI7n6NhMLfgNZThWIA=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        // Total Santri
        Highcharts.chart('total_santriall', {
            navigation: {
                buttonOptions: {
                    enabled: false
                }
            },
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: 0,
                plotShadow: false
            },
            title: {
                text: {!! json_encode($data_santri['santri_total']['jumlah']) !!},
                align: 'center',
                verticalAlign: 'middle',
                y: 10,
                style: {
                    color: '#000000',
                    fontWeight: '800',
                    fontSize: '34px',
                }
            },
            subtitle: {
                text: 'SANTRI',
                align: 'center',
                verticalAlign: 'middle',
                y: 30,
                style: {
                    color: '#000000',
                    fontWeight: '600',
                    fontSize: '18px',
                }
            },
            tooltip: {
                pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
            },
            plotOptions: {
                pie: {
                    dataLabels: {
                        enabled: true,
                        distance: -60,
                        style: {
                            fontWeight: 'bold',
                            color: 'white'
                        }
                    },
                    colors: ['#444BF2', '#121788'],
                    center: ['50%', '45%'],
                    size: 145
                }
            },
            series: [{
                type: 'pie',
                name: 'data',
                innerSize: '60%',
                data: [
                    // ['kurang',   0.1],
                    {
                        name: 'Santri Laki-laki',
                        y: {!! json_encode($data_santri['santri_laki']['jumlah']) !!},
                        dataLabels: {
                            enabled: false
                        }
                    },
                    {
                        name: 'Santri Perempuan',
                        y: {!! json_encode($data_santri['santri_perempuan']['jumlah']) !!},
                        dataLabels: {
                            enabled: false
                        }
                    }
                ]
            }]
        });
        //total santri

        // santri mukim
        Highcharts.chart('santri_mukimall', {
            navigation: {
                buttonOptions: {
                    enabled: false
                }
            },
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: 0,
                plotShadow: false
            },
            title: {
                text: {!! json_encode($data_santri['santri_laki']['persentase']) !!},
                align: 'center',
                verticalAlign: 'middle',
                y: 10,
                style: {
                    color: '#000000',
                    fontWeight: '600',
                    fontSize: '11px',
                }
            },
            plotOptions: {
                pie: {
                    dataLabels: {
                        enabled: true,
                        distance: -60,
                        style: {
                            fontWeight: 'bold',
                            color: 'white'
                        }
                    },
                    colors: ['#444BF2'],
                    center: ['50%', '45%'],
                    size: 70
                }
            },
            series: [{
                type: 'pie',
                name: 'data',
                innerSize: '60%',
                data: [
                    // ['kurang',   0.1],
                    {
                        name: 'Santri Laki-laki',
                        y: 0.1,
                        dataLabels: {
                            enabled: false
                        }
                    }
                ]
            }]
        });
        // santri mukim

        // santri tidak mukim
        Highcharts.chart('santri_tidak_mukimall', {
            navigation: {
                buttonOptions: {
                    enabled: false
                }
            },
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: 0,
                plotShadow: false
            },
            title: {
                text: {!! json_encode($data_santri['santri_perempuan']['persentase']) !!},
                align: 'center',
                verticalAlign: 'middle',
                y: 10,
                style: {
                    color: '#000000',
                    fontWeight: '600',
                    fontSize: '11px',
                }
            },
            plotOptions: {
                pie: {
                    dataLabels: {
                        enabled: true,
                        distance: -60,
                        style: {
                            fontWeight: 'bold',
                            color: 'white'
                        }
                    },
                    colors: ['#121788'],
                    center: ['50%', '45%'],
                    size: 70
                }
            },
            series: [{
                type: 'pie',
                name: 'data',
                innerSize: '60%',
                data: [
                    // ['kurang',   0.1],
                    {
                        name: 'Santri Perempuan',
                        y: 0.1,
                        dataLabels: {
                            enabled: false
                        }
                    }
                ]
            }]
        });
        // santri tidak mukim



        // asatidz
        Highcharts.chart('asatidz-chartall', {
            title: {
                text: 'Pendidikan Ustadz '+{!! json_encode($title['lembaga']) !!},
                align: 'start',
                style: {
                    color: '#3C4952',
                    fontWeight: '700',
                    fontSize: '20px',
                }
            },
            xAxis: {
                categories: ['< S1', 'S1', 'S2', 'S3', 'Pend. Pesantren'],
                title: {
                    text: 'Pendidikan',
                    enabled: true,
                }
            },
            yAxis: {
                title: {
                    text: 'Jumlah Asatidz',
                    enabled: true,
                }
            },
            series: [{
                type: 'column',
                colorByPoint: true,
                data: [{
                        y: {!!json_encode($data_ustadz['data_dibawah_s1'])!!},
                        color: '#FFDF35'
                    },
                    {
                        y: {!!json_encode($data_ustadz['data_s1'])!!},
                        color: '#FFDF35'
                    },
                    {
                        y: {!!json_encode($data_ustadz['data_s2'])!!},
                        color: '#FFDF35'
                    },
                    {
                        y: {!!json_encode($data_ustadz['data_s3'])!!},
                        color: '#FFDF35'
                    },
                    {
                        y: {!!json_encode($data_ustadz['data_pendidikan_pesantren'])!!},
                        color: '#FFDF35'
                    },
                ],
                showInLegend: false
            }]
        });

        // Total Santri
        Highcharts.chart('total_santri', {
            navigation: {
                buttonOptions: {
                    enabled: false
                }
            },
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: 0,
                plotShadow: false
            },
            title: {
                text: {!! json_encode($data_santri['santri_total']['jumlah']) !!},
                align: 'center',
                verticalAlign: 'middle',
                y: 10,
                style: {
                    color: '#000000',
                    fontWeight: '800',
                    fontSize: '34px',
                }
            },
            subtitle: {
                text: 'SANTRI',
                align: 'center',
                verticalAlign: 'middle',
                y: 30,
                style: {
                    color: '#000000',
                    fontWeight: '600',
                    fontSize: '18px',
                }
            },
            tooltip: {
                pointFormat: '{series.name}: <b>{point.percentage:.1f}%</b>'
            },
            plotOptions: {
                pie: {
                    dataLabels: {
                        enabled: true,
                        distance: -60,
                        style: {
                            fontWeight: 'bold',
                            color: 'white'
                        }
                    },
                    colors: ['#444BF2', '#121788'],
                    center: ['50%', '45%'],
                    size: 180
                }
            },
            series: [{
                type: 'pie',
                name: 'data',
                innerSize: '60%',
                data: [
                    // ['kurang',   0.1],
                    {
                        name: 'Santri Laki-laki',
                        y: {!! json_encode($data_santri['santri_laki']['jumlah']) !!},
                        dataLabels: {
                            enabled: false
                        }
                    },
                    {
                        name: 'Santri Perempuan',
                        y: {!! json_encode($data_santri['santri_perempuan']['jumlah']) !!},
                        dataLabels: {
                            enabled: false
                        }
                    }
                ]
            }]
        });
        //total santri

        // santri mukim
        Highcharts.chart('santri_mukim', {
            navigation: {
                buttonOptions: {
                    enabled: false
                }
            },
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: 0,
                plotShadow: false
            },
            title: {
                text: {!! json_encode($data_santri['santri_laki']['persentase']) !!},
                align: 'center',
                verticalAlign: 'middle',
                y: 10,
                style: {
                    color: '#000000',
                    fontWeight: '600',
                    fontSize: '11px',
                }
            },
            plotOptions: {
                pie: {
                    dataLabels: {
                        enabled: true,
                        distance: -60,
                        style: {
                            fontWeight: 'bold',
                            color: 'white'
                        }
                    },
                    colors: ['#444BF2'],
                    center: ['50%', '45%'],
                    size: 65
                }
            },
            series: [{
                type: 'pie',
                name: 'data',
                innerSize: '60%',
                data: [
                    // ['kurang',   0.1],
                    {
                        name: 'Santri Laki-laki',
                        y: 0.1,
                        dataLabels: {
                            enabled: false
                        }
                    }
                ]
            }]
        });
        // santri mukim

        // santri tidak mukim
        Highcharts.chart('santri_tidak_mukim', {
            navigation: {
                buttonOptions: {
                    enabled: false
                }
            },
            chart: {
                plotBackgroundColor: null,
                plotBorderWidth: 0,
                plotShadow: false
            },
            title: {
                text: {!! json_encode($data_santri['santri_perempuan']['persentase']) !!},
                align: 'center',
                verticalAlign: 'middle',
                y: 10,
                style: {
                    color: '#000000',
                    fontWeight: '600',
                    fontSize: '11px',
                }
            },
            plotOptions: {
                pie: {
                    dataLabels: {
                        enabled: true,
                        distance: -60,
                        style: {
                            fontWeight: 'bold',
                            color: 'white'
                        }
                    },
                    colors: ['#121788'],
                    center: ['50%', '45%'],
                    size: 65
                }
            },
            series: [{
                type: 'pie',
                name: 'data',
                innerSize: '60%',
                data: [
                    // ['kurang',   0.1],
                    {
                        name: 'Santri Perempuan',
                        y: 0.1,
                        dataLabels: {
                            enabled: false
                        }
                    }
                ]
            }]
        });
        // santri tidak mukim


        // asatidz
        Highcharts.chart('asatidz-chart', {
            title: {
                text: 'Pendidikan Ustadz '+{!! json_encode($title['lembaga']) !!},
                align: 'start',
                style: {
                    color: '#3C4952',
                    fontWeight: '700',
                    fontSize: '20px',
                }
            },
            xAxis: {
                categories: ['< S1', 'S1', 'S2', 'S3', 'Pend. Pesantren'],
                title: {
                    text: 'Pendidikan',
                    enabled: true,
                }
            },
            yAxis: {
                title: {
                    text: 'Jumlah Asatidz',
                    enabled: true,
                }
            },

            series: [{
                type: 'column',
                colorByPoint: true,
                data: [{
                        y: {!!json_encode($data_ustadz['data_dibawah_s1'])!!},
                        color: '#FFDF35'
                    },
                    {
                        y: {!!json_encode($data_ustadz['data_s1'])!!},
                        color: '#FFDF35'
                    },
                    {
                        y: {!!json_encode($data_ustadz['data_s2'])!!},
                        color: '#FFDF35'
                    },
                    {
                        y: {!!json_encode($data_ustadz['data_s3'])!!},
                        color: '#FFDF35'
                    },
                    {
                        y: {!!json_encode($data_ustadz['data_pendidikan_pesantren'])!!},
                        color: '#FFDF35'
                    },
                ],
                showInLegend: false
            }]
        });

        document.getElementById('plain').addEventListener('click', () => {
            chart.update({
                chart: {
                    inverted: false,
                    polar: false
                },
                subtitle: {
                    text: 'Plain'
                }
            });
        });

        document.getElementById('inverted').addEventListener('click', () => {
            chart.update({
                chart: {
                    inverted: true,
                    polar: false
                },
                subtitle: {
                    text: 'Inverted'
                }
            });
        });

        document.getElementById('polar').addEventListener('click', () => {
            chart.update({
                chart: {
                    inverted: false,
                    polar: true
                },
                subtitle: {
                    text: 'Polar'
                }
            });
        });

        // asatidz
    </script>
@endpush
