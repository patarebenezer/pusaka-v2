@extends('layouts.direktorat')

@push('css')
@endpush
@section('content')
   <div  style="background-color: #EBEBEB; height: 500px; ">
    <div style="height: 600px; width: 100%;  background-color: #EBEBEB;">
        <div class="">
            <div class="pt-5 row gx-1 justify-content-center">
                <div class="col-3">
                    <div class="p-1 mx-4   rounded-3 border bg-light">
                        <div class="col-12 p-2">
                            <div class="row mx-3">
                                <div class="col-9 ">
                                    <span class=" fw-bolder  fs-5">
                                        Group Aplikasi
                                    </span>
                                </div>
                                <div class="col-1 text-end">
                                    <a data-bs-toggle="collapse" href="#collapseExample" role="button" aria-expanded="false"
                                        aria-controls="collapseExample" class="rounded-circle btn btn-sm btn-success "><i
                                            class="fa-solid fa-plus"></i>
                                    </a>
                                </div>
                            </div>
                            <div class="collapse mt-4" id="collapseExample">
                                <a href="" class="text-dark text-decoration-none">
                                    <div class="p-2 rounded-2 row mx-1 bg-secondary">
                                        <div class="col-8">
                                            <span>SITREN</span>
                                        </div>
                                        <div class="col-4">
                                            <span>123</span>
                                        </div>
                                    </div>
                                </a>
                                <a href="" class="text-dark text-decoration-none">
                                    <div class="p-2 rounded-2 row mx-1 ">
                                        <div class="col-8">
                                            <span>SIMBA PD PONTREN</span>
                                        </div>
                                        <div class="col-4">
                                            <span>134</span>
                                        </div>
                                    </div>
                                </a>
                                <a href="" class="text-dark text-decoration-none">
                                    <div class="p-2 rounded-2 row mx-1 ">
                                        <div class="col-8">
                                            <span>IJOP PDMA</span>
                                        </div>
                                        <div class="col-4">
                                            <span>45</span>
                                        </div>
                                    </div>
                                </a>
                                <a href="" class="text-dark text-decoration-none">
                                    <div class="p-2 rounded-2 row mx-1 ">
                                        <div class="col-8">
                                            <span>SIKAP</span>
                                        </div>
                                        <div class="col-4">
                                            <span>222111</span>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="col-8">
                    <div class=" rounded-3  bg-light">
                        <div class="row p-4">
                            <div class="col-3">
                                <span class="fw-bolder fs-5">
                                    Guru Aplikasi Sitren
                                </span>
                            </div>
                            <div class="col-4">
                                <span class="mx-2"><a href=""><i class="fa-lg fa-regular fa-pen-to-square text-warning"></i></a></span>
                                <span class="mx-2"><a href=""><i class="fa-lg fa-solid fa-trash-can text-danger"></i></a></span>
                            </div>
                            <div class="col-5">
                                <div class="input-group ">
                                    <input type="text" class="form-control" style="border-right: none;"
                                        placeholder="Cari.....">
                                    <span class="input-group-text bg-light" style="border-left: none;" id="basic-addon1"><i
                                            class="fa-solid fa-magnifying-glass"></i></span>
                                </div>
                            </div>
                        </div>
                        <div class="row mx-4 ">
                            <table class="table table-sm table-borderless" >
                                <thead class="text-center  rounded-3 " style=" background-color: #e0f6f2">
                                    <tr class="text-align-center">
                                        <th class="p-2 text-center"><input style=" text-align:center;" type="checkbox" name="" id=""></th>
                                        <th class="fw-bold p-2" >Nama Lengkap</th>
                                        <th class="fw-bold p-2" >NIK</th>
                                        <th class="fw-bold p-2" >EMAIL</th>
                                        <th class="fw-bold p-2" >HP</th>
                                        <th class="fw-bold p-2" >JABATAN</th>
                                        <th class="fw-bold p-2" >UNIT KERJA</th>
                                        <th class="fw-bold p-2" >AKSI</th>
                                    </tr>
                                </thead>
                                <tbody class="text-center">
                                    <tr  style="border-bottom: 1px solid rgb(223, 223, 223);">
                                        <td class="p-2 text-center"><input style=" text-align:center;" type="checkbox"
                                                name="" id=""></td>
                                        <td class="p-2">
                                            <img style=" border-radius: 60px; width: 25px; height:25px;"
                                                src="{{ asset('asset_direktorat/icons/profile-user.png') }}" alt=""
                                                srcset="">
                                            <span>Roberto Carlos</span>
                                        </td>
                                        <td class="p-2">352562462342342</td>
                                        <td class="p-2">email@gmail.com</td>
                                        <td class="p-2">081237124314</td>
                                        <td class="p-2 fw-bolder">Pranata</td>
                                        <td class="p-2">unit kerja 1</td>
                                        <td class="p-2">
                                            <a href="">
                                                <span class="ml-2"><i class="fa-lg fa-regular fa-pen-to-square text-warning"></i></span>
                                            </a>
                                            <a href="">
                                                <span class="ml-1"><i class="fa-lg fa-solid fa-trash-can text-danger"></i></span>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr  style="border-bottom: 1px solid rgb(223, 223, 223);">
                                        <td class="p-2 text-center"><input style=" text-align:center;" type="checkbox"
                                                name="" id=""></td>
                                        <td class="p-2">
                                            <img style=" border-radius: 60px; width: 25px; height:25px;"
                                                src="{{ asset('asset_direktorat/icons/profile-user.png') }}" alt=""
                                                srcset="">
                                            <span>Roberto Carlos</span>
                                        </td>
                                        <td class="p-2">352562462342342</td>
                                        <td class="p-2">email@gmail.com</td>
                                        <td class="p-2">081237124314</td>
                                        <td class="p-2 fw-bolder">Pranata</td>
                                        <td class="p-2">unit kerja 1</td>
                                        <td class="p-2">
                                            <a href="">
                                                <span class="ml-2"><i class="fa-lg fa-regular fa-pen-to-square text-warning"></i></span>
                                            </a>
                                            <a href="">
                                                <span class="ml-1"><i class="fa-lg fa-solid fa-trash-can text-danger"></i></span>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr  style="border-bottom: 1px solid rgb(223, 223, 223);">
                                        <td class="p-2 text-center"><input style=" text-align:center;" type="checkbox"
                                                name="" id=""></td>
                                        <td class="p-2">
                                            <img style=" border-radius: 60px; width: 25px; height:25px;"
                                                src="{{ asset('asset_direktorat/icons/profile-user.png') }}" alt=""
                                                srcset="">
                                            <span>Roberto Carlos</span>
                                        </td>
                                        <td class="p-2">352562462342342</td>
                                        <td class="p-2">email@gmail.com</td>
                                        <td class="p-2">081237124314</td>
                                        <td class="p-2 fw-bolder">Pranata</td>
                                        <td class="p-2">unit kerja 1</td>
                                        <td class="p-2">
                                            <a href="">
                                                <span class="ml-2"><i class="fa-lg fa-regular fa-pen-to-square text-warning"></i></span>
                                            </a>
                                            <a href="">
                                                <span class="ml-1"><i class="fa-lg fa-solid fa-trash-can text-danger"></i></span>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr  style="border-bottom: 1px solid rgb(223, 223, 223);">
                                        <td class="p-2 text-center"><input style=" text-align:center;" type="checkbox"
                                                name="" id=""></td>
                                        <td class="p-2">
                                            <img style=" border-radius: 60px; width: 25px; height:25px;"
                                                src="{{ asset('asset_direktorat/icons/profile-user.png') }}" alt=""
                                                srcset="">
                                            <span>Roberto Carlos</span>
                                        </td>
                                        <td class="p-2">352562462342342</td>
                                        <td class="p-2">email@gmail.com</td>
                                        <td class="p-2">081237124314</td>
                                        <td class="p-2 fw-bolder">Pranata</td>
                                        <td class="p-2">unit kerja 1</td>
                                        <td class="p-2">
                                            <a href="">
                                                <span class="ml-2"><i class="fa-lg fa-regular fa-pen-to-square text-warning"></i></span>
                                            </a>
                                            <a href="">
                                                <span class="ml-1"><i class="fa-lg fa-solid fa-trash-can text-danger"></i></span>
                                            </a>
                                        </td>
                                    </tr>
                                    <tr  style="border-bottom: 1px solid rgb(223, 223, 223);">
                                        <td class="p-2 text-center"><input style=" text-align:center;" type="checkbox"
                                                name="" id=""></td>
                                        <td class="p-2">
                                            <img style=" border-radius: 60px; width: 25px; height:25px;"
                                                src="{{ asset('asset_direktorat/icons/profile-user.png') }}" alt=""
                                                srcset="">
                                            <span>Roberto Carlos</span>
                                        </td>
                                        <td class="p-2">352562462342342</td>
                                        <td class="p-2">email@gmail.com</td>
                                        <td class="p-2">081237124314</td>
                                        <td class="p-2 fw-bolder">Pranata</td>
                                        <td class="p-2">unit kerja 1</td>
                                        <td class="p-2">
                                            <a href="">
                                                <span class="ml-2"><i class="fa-lg fa-regular fa-pen-to-square text-warning"></i></span>
                                            </a>
                                            <a href="">
                                                <span class="ml-1"><i class="fa-lg fa-solid fa-trash-can text-danger"></i></span>
                                            </a>
                                        </td>
                                    </tr>
                                    
                                   
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
   </div>
@endsection
