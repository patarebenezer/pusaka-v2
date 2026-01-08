@extends('layouts.direktoratv2')

@push('css')
<link rel="stylesheet" href="{{ asset('asset_direktorat/css/kelembagaan.css') }}">
<style>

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
<div class="side-app mx-5 home-kelembagaan" style="margin-top: 40px;">
    <!-- page-header -->
    <div class="d-flex justify-content-center mb-5 " style="border-radius: 10px;">
        <div class="w-100 rounded-3  p-3 mb-5 "
            style="cursor: default; height: 290px; background-color: rgb(255, 255, 255);  box-shadow: 0 4px 8px 0 rgba(0, 0, 0, 0.2), 0 6px 20px 0 rgba(0, 0, 0, 0.19); border-radius: 8px;">
            <div class="mx-2  justify-content-center">
                <span class="text-center p-2">
                    <h2 class=" mb-3 mt-1 d-flex justify-content-center">
                        <p class="text-dark font-weight800">Lembaga </p>
                        <p class="text-success font-weight800">&nbsp; PD Pontren</p>
                    </h2>
                </span>
                <div class=" ">
                    <div class="mx-2  row nav nav-tabs   justify-content-center" style=" border: none;" id="nav-tab"
                        role="tablist">
                        @foreach ($data_kelembagaan as $item)
                        <div style="border-radius: 10px; border: none;"
                            class="active-nav-tab  card-lembaga   mb-2  mx-5 nav-item text-dark jenis_lembaga"
                            data-id="{{$item['id']}}"
                            data-nama="{{$item['nama_lembaga']}}"
                            data-nama-lengkap="{{$item['nama_lengkap_lembaga']}}"
                            id="nav-{{$item['nama_lembaga']}}-tab" data-toggle="tab" href="#nav-{{$item['nama_lembaga']}}" type="button" role="tab"
                            aria-controls="nav-{{$item['nama_lembaga']}}" aria-selected="true" style="text-decoration: none; ">
                            <div class="row p-2" style="border-radius: 10px;">
                                <div class="d-flex justify-content-center col-12 " style="border-radius: 300px;">
                                    <span class="mt-1">
                                        <img style="width: 50px; height:50px; "
                                            src="{{ asset($item['icon']) }}" alt="" srcset="">
                                        {{-- <h1 style="color: rgba(0, 128, 0, 0.600);">P</h1> --}}
                                    </span>
                                </div>
                                <div class="col-12 " style="border-radius: 0px 8px 8px 0px;">
                                    <div class="row mt-2">
                                        <div class="col-12 d-flex justify-content-center">
                                            <span class="nama-lembaga">
                                                @if ($item['nama_lembaga'] == 'mahadaly')
                                                    Ma'had Aly
                                                @elseif($item['nama_lembaga'] == 'PKPPS')
                                                    Kesetaraan
                                                 @else
                                                        {{$item['nama_lembaga']}}
                                                @endif
                                            </span>
                                        </div>
                                        <div class="col-12 d-flex justify-content-center" style="margin-top: -10px;">
                                            <span class="jumlah-lembaga">
                                                {{_ribuanFormat($item['jumlah'])}}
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
    <div class="row ">
        {{-- Nav tab Content --}}
        <div class="tab-content col-12" id="nav-tabContent">
            @foreach ($data_kelembagaan as $item)
            {{-- // Tab Pesantren --}}
            <div class="tab-pane fade container  " id="nav-{{$item['nama_lembaga']}}" style="box-shadow: none;" role="tabpanel"
                aria-labelledby="nav-{{$item['nama_lembaga']}}-tab">
                <div class="col-12">

                </div>
                <div class="row ">
                    <div class="col-2 ">
                        <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                            <a class="row p-2  text-dark font-weight-bolder text-decoration-none "
                                data-toggle="collapse" href="#jumlahSantri{{$item['nama_lembaga']}}" role="button" aria-expanded="false"
                                aria-controls="jumlahSantri{{$item['nama_lembaga']}}">
                                <div class="col-10">
                                    Jumlah Santri
                                </div>
                                <div class="col-2">
                                    <i class="fas fa-angle-down"></i>
                                </div>
                            </a>
                            <div class="col-12 p-2 collapse show" id="jumlahSantri{{$item['nama_lembaga']}}">
                                <div>
                                    <div class="input-group mb-1">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon1"><i
                                                    class="fa-solid fa-greater-than-equal"></i></span>
                                        </div>
                                        <input type="text" class="font-size12 form-control"
                                        id="{{$item['nama_lembaga']}}santri-minimal"
                                        placeholder="Santri minimal..." aria-label="Username"
                                        aria-describedby="basic-addon1">
                                    </div>
                                    <div class="input-group mb-1">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon1"><i
                                                    class="fa-solid fa-less-than-equal"></i></span>
                                        </div>
                                        <input type="text" class="font-size12 form-control"
                                            id="{{$item['nama_lembaga']}}santri-maksimal"
                                            placeholder="Santri maksimal..." aria-label="Username"
                                            aria-describedby="basic-addon1">
                                    </div>
                                    <div class="selectgroup selectgroup-pills">
                                        <label class="selectgroup-item">
                                            <input type="checkbox" name="select-jumlah-santri" value="100-500"
                                                class="{{ $item['nama_lembaga'] }}select-jumlah-santri selectgroup-input">
                                            <span class="selectgroup-button">100-500</span>
                                        </label>
                                        <label class="selectgroup-item">
                                            <input type="checkbox" name="select-jumlah-santri" value="500-1000"
                                                class="{{ $item['nama_lembaga'] }}select-jumlah-santri selectgroup-input">
                                            <span class="selectgroup-button">500-1000</span>
                                        </label>
                                        <label class="selectgroup-item">
                                            <input type="checkbox" name="select-jumlah-santri" value="1000-1500"
                                                class="{{ $item['nama_lembaga'] }}select-jumlah-santri selectgroup-input">
                                            <span class="selectgroup-button">1000-1500</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                            <a class="row p-2  text-dark font-weight-bolder text-decoration-none "
                                data-toggle="collapse" href="#jumlahAsatidz{{$item['nama_lembaga']}}" role="button"
                                aria-expanded="false" aria-controls="jumlahAsatidz{{$item['nama_lembaga']}}">
                                <div class="col-10">
                                    Jumlah Asatidz
                                </div>
                                <div class="col-2">
                                    <i class="fas fa-angle-down"></i>
                                </div>
                            </a>
                            <div class="col-12 p-2 collapse show" id="jumlahAsatidz{{$item['nama_lembaga']}}">
                                <div>
                                    <div class="input-group mb-1">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon1"><i
                                                    class="fa-solid fa-greater-than-equal"></i></span>
                                        </div>
                                        <input type="text" class="font-size12 form-control"
                                        id="{{$item['nama_lembaga']}}asatidz-minimal"
                                        placeholder="Asatidz minimal..." aria-label="Username"
                                        aria-describedby="basic-addon1">
                                    </div>
                                    <div class="input-group mb-1">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text" id="basic-addon1"><i
                                                    class="fa-solid fa-less-than-equal"></i></span>
                                        </div>
                                        <input type="text" class="font-size12 form-control"
                                            id="{{$item['nama_lembaga']}}asatidz-maksimal"
                                            placeholder="Asatidz maksimal..." aria-label="Username"
                                            aria-describedby="basic-addon1">
                                    </div>
                                    <div class="selectgroup selectgroup-pills">
                                        <label class="selectgroup-item">
                                            <input type="checkbox" name="select-jumlah-asatidz" value="100-500"
                                                class="{{ $item['nama_lembaga'] }}select-jumlah-asatidz selectgroup-input">
                                            <span class="selectgroup-button">100-500</span>
                                        </label>
                                        <label class="selectgroup-item">
                                            <input type="checkbox" name="select-jumlah-asatidz" value="500-1000"
                                                class="{{ $item['nama_lembaga'] }}select-jumlah-asatidz selectgroup-input">
                                            <span class="selectgroup-button">500-1000</span>
                                        </label>
                                        <label class="selectgroup-item">
                                            <input type="checkbox" name="select-jumlah-asatidz" value="1000-1500"
                                                class="{{ $item['nama_lembaga'] }}select-jumlah-asatidz selectgroup-input">
                                            <span class="selectgroup-button">1000-1500</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                            <a class="row p-2  text-dark font-weight-bolder text-decoration-none "
                                data-toggle="collapse" href="#potensi{{$item['nama_lembaga']}}" role="button" aria-expanded="false"
                                aria-controls="potensi{{$item['nama_lembaga']}}">
                                <div class="col-10">
                                    Potensi Unggulan

                                </div>
                                <div class="col-2">
                                    <i class="fas fa-angle-down"></i>
                                </div>

                            </a>
                            <label>
                                <button id="pilihSemua" class="bg-transparent border-0 text-success">Pilih
                                    Semua</button>
                            </label>

                            <div class="row collapse show" id="potensi{{$item['nama_lembaga']}}">
                                <div>
                                   @foreach ($data_potensi_ekonomi as $item_potensi_ekonomi)
                                   <div class="row  p-1 mb-1 ">
                                    <div class="ml-4 col-1 my-auto">
                                        <input name="potensi_ekonomi" class="form-control {{$item['nama_lembaga']}}potensi-unggulan"
                                            value="{{$item_potensi_ekonomi->id}}"
                                            type="checkbox"
                                            style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                    </div>
                                    <div class="col-9 ml-2">
                                        <span style="border-radius: 5px;" class="border p-0">
                                            <label for="" class="ml-2 my-1">{{$item_potensi_ekonomi->desc}}</label>
                                        </span>
                                    </div>
                                </div>
                                   @endforeach
                                </div>
                            </div>
                        </div>
                        @if ($item['nama_lembaga'] == 'Pesantren' )
                        <div style="border-radius: 5px;" class="p-1  mt-1 rounded-3 border">
                            <a class="row p-2  text-dark font-weight-bolder text-decoration-none "
                                data-toggle="collapse" href="#jenjangpp{{$item['nama_lembaga']}}" role="button" aria-expanded="false"
                                aria-controls="jenjangpp{{$item['nama_lembaga']}}">
                                <div class="col-10">
                                    Jenis Lembaga

                                </div>
                                <div class="col-2">
                                    <i class="fas fa-angle-down"></i>
                                </div>

                            </a>

                            <div class="row collapse show" id="jenjangpp{{$item['nama_lembaga']}}">
                                <div>
                                   {{-- @foreach ($data_potensi_ekonomi as $item_potensi_ekonomi) --}}
                                   <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto">
                                            <input name="jenjang_pp" class="form-control {{$item['nama_lembaga']}}jenjang-pp"
                                                value="1"
                                                type="checkbox"
                                                style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Penyelenggara Kitab</label>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="row  p-1 mb-1 ">
                                        <div class="ml-4 col-1 my-auto">
                                            <input name="jenjang_pp" class="form-control {{$item['nama_lembaga']}}jenjang-pp"
                                                value="2"
                                                type="checkbox"
                                                style="border-radius: 8px; border: 1px rgb(222, 224, 226); width: 15px; height: 15px;">
                                        </div>
                                        <div class="col-9 ml-2">
                                            <span style="border-radius: 5px;" class="border p-0">
                                                <label for="" class="ml-2 my-1">Penyelenggara Kitab dan Satuan Pendidikan</label>
                                            </span>
                                        </div>
                                    </div>
                                   {{-- @endforeach --}}
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    <div class="col-10  ">
                        <div class="row   ">
                            <div class="overflow-auto  mt-1" style="width: 1700px; ">
                                <div class="col-12 ">
                                    <table id="{{$item['nama_lembaga']}}" class=" table table-striped table-bordered datatable"
                                        style="width: 100%; ">
                                        <thead style="background-color: #168A46"
                                            class=" text-light font-weight700 font-size14  text-center">
                                            <tr>
                                                    <th>No.</th>
                                                    <th>Provinsi</th>
                                                    @if ($item['nama_lembaga'] == 'Pesantren')
                                                     <th>Jumlah Lembaga (Pesantren)</th>
                                                    @elseif($item['nama_lembaga'] == 'PDF') 
                                                    <th>Jumlah Lembaga (PDF)</th>
                                                    @elseif($item['nama_lembaga'] == 'SPK') 
                                                    <th>Jumlah Lembaga (SPM)</th>
                                                    @elseif($item['nama_lembaga'] == 'mahadaly') 
                                                    <th>Jumlah Lembaga (Ma'had Aly)</th>
                                                    @elseif($item['nama_lembaga'] == 'LPQ') 
                                                    <th>Jumlah Lembaga (LPQ)</th>
                                                    @elseif($item['nama_lembaga'] == 'MDT') 
                                                    <th>Jumlah Lembaga (MDT)</th>
                                                    @else
                                                    <th>Jumlah Lembaga (Kesetaraan)</th>
                                                    @endif
                                                    <th>Jumlah Santri</th>
                                                    <th>Jumlah Ustadz</th>
                                            </tr>
                                        </thead>
                                        <tbody class="font-size13">
                                            {{-- @foreach ($data_pesantren as $item_pesantren)
                                            <tr
                                                style="background-color:{{$loop->iteration % 2 == 1 ? '#F4FAF9' : '#E8EEED'}}">
                                                <td class="text-center border-end border-white">{{$loop->iteration}}
                                                </td>
                                                <td class="text-start"><a
                                                        href="{{ route('direktorat.daftar_sebaran_ponpes') }}"
                                                        class=" text-decoration-none">{{$item_pesantren['provinsi']}}</a>
                                                </td>
                                                <td class="text-center">{{$item_pesantren['kitab']}}</td>
                                                <td class="text-center">{{$item_pesantren['kitab_dan_satpen']}}</td>
                                                <td class="text-center">{{$item_pesantren['santri_mukim']}}</td>
                                                <td class="text-center">{{$item_pesantren['santri_tidak_mukim']}}</td>
                                                <td class="text-center">{{$item_pesantren['jumlah_ustadz']}}</td>

                                            </tr>

                                            @endforeach --}}

                                        </tbody>
                                    </table>
                                </div>
                                {{-- <div class="col-12 justify-content-end">
                                    <div class="mt-3">
                                        <ul class="d-flex justify-content-end text-decoration-none">
                                            <li class=" mx-1 px-3 p-2 rounded-1  " style="list-style-type: none;  "><a
                                                    class="text-dark text-decoration-none" href="">Back</a>
                                            </li>
                                            <li class=" mx-1 px-2 p-2 rounded-1  bg-success "
                                                style="list-style-type: none;  "><a
                                                    class="text-light text-decoration-none" href="">1</a>
                                            </li>
                                            <li class=" mx-1 px-2 p-2 rounded-1  " style="list-style-type: none;  "><a
                                                    class="text-dark text-decoration-none" href="">2</a>
                                            </li>
                                            <li class=" mx-1 px-2 p-2 rounded-1  " style="list-style-type: none;  "><a
                                                    class="text-dark text-decoration-none" href="">3</a>
                                            </li>
                                            <li class=" mx-1 px-3 p-2 rounded-1  " style="list-style-type: none;  "><a
                                                    class="text-dark text-decoration-none" href=""></a>
                                            </li>
                                        </ul>
                                    </div>
                                </div> --}}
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
    
 
   
    $(document).ready(function () {
            
        var clicked = false;
        $("#pilihSemua").on("click", function () {
            $(".{{$item['nama_lembaga']}}potensi-unggulan").prop("checked", !clicked);
            clicked = !clicked;
            this.innerHTML = clicked ? 'Deselect' : 'Pilih Semua';
        });

        $(document).on('click', '.jenis_lembaga', function (e) { 
            // alert(id);
            // console.log(id)
            let id = $(this).data('id');
            let nama_lembaga = $(this).data('nama');
            let nama_lengkap_lembaga = $(this).data('nama-lengkap');
            datatable(id, nama_lembaga, nama_lengkap_lembaga);

                $(`#${nama_lembaga}asatidz-minimal`).focusout(function() {
                    console.log(this.value)
                    this.value = this.value.replace(/[^0-9\.]/g, '');
                    if ($(this).val().length > 0 && $(`#${nama_lembaga}asatidz-maksimal`).val()
                        .length > 0) {
                        let val_minimal_asatidz = $(this).val();
                        let val_maksimal_asatidz = $(`#${nama_lembaga}asatidz-maksimal`).val();
                        datatable(id, nama_lembaga, nama_lengkap_lembaga, val_minimal_asatidz, val_maksimal_asatidz, val_minimal_santri, val_maksimal_santri);
                    } else {
                        datatable(id, nama_lembaga, nama_lengkap_lembaga, val_minimal_asatidz = null, val_maksimal_asatidz = null, val_minimal_santri = null, val_maksimal_santri = null);
                    }
                });

                $(`#${nama_lembaga}asatidz-maksimal`).focusout(function() {
                    this.value = this.value.replace(/[^0-9\.]/g, '');
                    if ($(this).val().length > 0 && $(`#${nama_lembaga}asatidz-minimal`).val()
                        .length > 0) {
                        let val_minimal_asatidz = $(`#${nama_lembaga}asatidz-minimal`).val();
                        let val_maksimal_asatidz = $(this).val();
                        console.log('2 input terisi')
                        datatable(id, nama_lembaga, nama_lengkap_lembaga, val_minimal_asatidz, val_maksimal_asatidz, val_minimal_santri, val_maksimal_santri);
                    } else {
                        datatable(id, nama_lembaga, nama_lengkap_lembaga, val_minimal_asatidz = null, val_maksimal_asatidz = null, val_minimal_santri = null, val_maksimal_santri = null);
                    }
                });

                $(`#${nama_lembaga}santri-minimal`).focusout(function() {
                    console.log(this.value)
                    this.value = this.value.replace(/[^0-9\.]/g, '');
                    if ($(this).val().length > 0 && $(`#${nama_lembaga}santri-maksimal`).val()
                        .length > 0) {
                        let val_minimal_santri = $(this).val();
                        let val_maksimal_santri = $(`#${nama_lembaga}santri-maksimal`).val();
                           datatable(id, nama_lembaga, nama_lengkap_lembaga, val_minimal_asatidz, val_maksimal_asatidz, val_minimal_santri, val_maksimal_santri);
                    } else {
                        datatable(id, nama_lembaga, nama_lengkap_lembaga, val_minimal_asatidz = null, val_maksimal_asatidz = null, val_minimal_santri = null, val_maksimal_santri = null);
                    }
                });

                $(`#${nama_lembaga}santri-maksimal`).focusout(function() {
                    this.value = this.value.replace(/[^0-9\.]/g, '');
                    if ($(this).val().length > 0 && $(`#${nama_lembaga}santri-minimal`).val()
                        .length > 0) {
                        let val_minimal_santri = $(`#${nama_lembaga}santri-minimal`).val();
                        let val_maksimal_santri = $(this).val();
                        console.log('2 input terisi')
                           datatable(id, nama_lembaga, nama_lengkap_lembaga, val_minimal_asatidz, val_maksimal_asatidz, val_minimal_santri, val_maksimal_santri);
                    } else {
                        datatable(id, nama_lembaga, nama_lengkap_lembaga, val_minimal_asatidz = null, val_maksimal_asatidz = null, val_minimal_santri = null, val_maksimal_santri = null);
                    }
                });

                $(`.${nama_lembaga}select-jumlah-asatidz`).on('click', function() {
                    // in the handler, 'this' refers to the box clicked on
                    var jml_filter = $(this);
                    console.log($(this).val())
                    if (jml_filter.is(":checked")) {
                        clearInputJumlah(nama_lembaga,'asatidz')
                        let arr = $(this).val().split('-')
                        datatable(id, nama_lembaga, nama_lengkap_lembaga,val_minimal_asatidz = arr[0],val_minimal_asatidz = arr[1],val_minimal_santri = null,val_minimal_santri = null);
                        // the name of the box is retrieved using the .attr() method
                        // as it is assumed and expected to be immutable
                        var group = "input:checkbox[name='" + jml_filter.attr("name") + "']";
                        // the checked state of the group/box on the other hand will change
                        // and the current value is retrieved using .prop() method
                        $(group).prop("checked", false);

                        jml_filter.prop("checked", true);
                    } else {
                        jml_filter.prop("checked", false);
                        datatable(id, nama_lembaga, nama_lengkap_lembaga, val_minimal_asatidz = null,val_maksimal_asatidz = null);

                    }
                });
                $(`.${nama_lembaga}select-jumlah-santri`).on('click', function() {
                    // in the handler, 'this' refers to the box clicked on
                    var jml_filter = $(this);
                    console.log($(this).val())
                    if (jml_filter.is(":checked")) {
                        clearInputJumlah(nama_lembaga,'santri')
                        let arr = $(this).val().split('-')
                        datatable(id, nama_lembaga, nama_lengkap_lembaga,val_minimal_asatidz = null ,val_minimal_asatidz = null ,val_minimal_santri = arr[0],val_minimal_santri = arr[1]);
                        // the name of the box is retrieved using the .attr() method
                        // as it is assumed and expected to be immutable
                        var group = "input:checkbox[name='" + jml_filter.attr("name") + "']";
                        // the checked state of the group/box on the other hand will change
                        // and the current value is retrieved using .prop() method
                        $(group).prop("checked", false);

                        jml_filter.prop("checked", true);
                    } else {
                        jml_filter.prop("checked", false);
                        datatable(id, nama_lembaga, nama_lengkap_lembaga,val_minimal_asatidz = null,val_maksimal_asatidz = null,val_minimal_santri = null,val_maksimal_santri = null);

                    }
                });
                $(`.${nama_lembaga}potensi-unggulan`).on('click',function() {
                        var potensi_unggulan_id = [];
                        $((`.${nama_lembaga}potensi-unggulan:checked`)).map(function(){
                            potensi_unggulan_id.push($(this).val());
                        });
                        datatable(id, nama_lembaga, nama_lengkap_lembaga,val_minimal_asatidz = null,val_maksimal_asatidz = null,val_minimal_santri = null,val_maksimal_santri = null,potensi_unggulan_id);

                        // console.log(potensi_unggulan_id)
                   
                });
                $(`.${nama_lembaga}jenjang-pp`).on('click',function() {
                        var jenjang_pp_id = [];
                        $((`.${nama_lembaga}jenjang-pp:checked`)).map(function(){
                            jenjang_pp_id.push($(this).val());
                        });
                        datatable(id, nama_lembaga, nama_lengkap_lembaga,val_minimal_asatidz = null,val_maksimal_asatidz = null,val_minimal_santri = null,val_maksimal_santri = null,potensi_unggulan_id = null, jenjang_pp_id);

                        // console.log(potensi_unggulan_id)
                   
                });
        });

    
    });
    function clearInputJumlah(jenis_lembaga,santri_asatidz) {
            $(`#${jenis_lembaga}${santri_asatidz}-minimal`).val('')
            $(`#${jenis_lembaga}${santri_asatidz}-maksimal`).val('')
        }
    function datatable(jenis_lembaga_id, nama_lembaga,nama_lengkap_lembaga, val_minimal_asatidz = null, val_maksimal_asatidz = null, val_minimal_santri = null, val_maksimal_santri = null,potensi_ekonomi_id = null,jenjang_pp_id) {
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
                url: '{{ route('direktorat.kelembagaan.data_index') }}',
                data: function(d) {
                    d._token = '{{ csrf_token() }}';
                    d.id = jenis_lembaga_id;
                    d.asatidz_minimal_maksimal = [val_minimal_asatidz, val_maksimal_asatidz];
                    d.santri_minimal_maksimal = [val_minimal_santri, val_maksimal_santri];
                    d.potensi_ekonomi_id = potensi_ekonomi_id;
                    d.jenjang_pp_id = jenjang_pp_id;

                }

            },
            columns: [
                {data: 'DT_RowIndex', name: 'DT_RowIndex'},
                {data: 'nama_provinsi', name: 'nama_provinsi'},
                {data: 'jml_lembaga', name: 'jml_lembaga'},
                {data: 'jml_santri', name: 'jml_santri'},
                {data: 'jml_ustadz', name: 'jml_ustadz'},
                
            ],
            pagingType:'simple_numbers',
            dom: `<"${nama_lembaga}">Bfrtip`,
            //  dom: 'frtip',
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
