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
                        <div class="row">
                            <div class="overflow-auto  mt-1" style="width: 1700px; ">
                                <div class="col-12 ">
                                    <span><h2 class="text-dark font-weight800">Daftar Santri Pesantren</h3></span>
                                    <table class="table table-borderless table-striped" style="width: 1700px; border: 0;" id="santri">
                                        <thead 
                                            class=" text-light">
                                            <tr>
                                                <th style="border: 0; background-color: white;" class="text-center text-dark font-weight-bold text-capitalize">Nama Santri</th>
                                                <th style="border: 0; background-color: white;" class="text-center text-dark font-weight-bold text-capitalize px-0">Tempat, Tanggal Lahir</th>
                                                <th style="border: 0; background-color: white;" class="text-center text-dark font-weight-bold text-capitalize">Nama Pesantren</th>
                                                <th style="border: 0; background-color: white;" class="text-center text-dark font-weight-bold text-capitalize">Jenis Kelamin</th>
                                                <th style="border: 0; background-color: white;" class="text-center text-dark font-weight-bold text-capitalize">Alamat</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($data as $v)
                                                <tr>
                                                    <td>
                                                        <div class="row">
                                                            <div class="col-4">
                                                                <img src="{{ asset('asset_direktorat/img/profile_santri.png') }}" alt="" srcset="" style="max-width:32px;">
                                                            </div>
                                                            <div class="col-8 py-auto px-0">
                                                                <a href="#profileAsatidz" data-target="#profileAsatidz" data-toggle="modal" class="text-decoration-none">{{ $v['nama_santri'] }}</a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">{{ $v['ttl'] }}</td>
                                                    <td class="text-center">{{ $v['nama_pesantren'] }}</td>
                                                    <td class="text-center">{{ $v['jenis_kelamin'] }}</td>
                                                    <td>{{ $v['alamat'] }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <div class="col-12 justify-content-start">
                                    <div class="mt-1 mb-4">
                                        <a href="{{ route('direktorat.daftar_sebaran_santri') }}" class="btn btn-success icon-block" style="display:inline-block; text-align:center;"><i class="fa-solid fa-circle-arrow-left "></i> <span>Kembali</span></a>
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
    {{-- Modal --}}
    <div class="modal fade" id="profileAsatidz" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="border-radius: 10px;">
                <div class="text-end pt-3 pr-3">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true"><i class="fa-xl fa-regular fa-circle-xmark"></i></span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <img src="{{ asset('asset_direktorat/img/profile_santri.png') }}" alt="" srcset="">
                    <div class="mt-4 pt-4">
                        <span>
                            <h4 class="font-weight-bold">Siti Ayu</h4>
                            <h6>001234567</h6>
                        </span>
                    </div>
                    <div class="mt-4 mx-6 pt-6">
                        <span class="d-flex mb-5">
                            <h5 class="font-weight-bold">Jenis Kelamin :</h5>
                            <h5 class="ml-3">Perempuan</h5>
                        </span>
                        <span class="d-flex mb-5">
                            <h5 class="font-weight-bold">Tingkat Pendidikan :</h5>
                            <h5 class="ml-3">MA/Ulya</h5>
                        </span>
                        <span class="d-flex mb-5">
                            <h5 class="font-weight-bold">Tahun Masuk :</h5>
                            <h5 class="ml-3">2019</h5>
                        </span>
                        <span class="d-flex mb-5">
                            <h5 class="font-weight-bold">Nama Pesantren :</h5>
                            <h5 class="ml-3">Madinatuddiniyah Babussalam</h5>
                        </span>
                    </div>
                </div>
                <div class="text-right">
                    <a href="{{ route('direktorat.profile_santri') }}" class="btn btn-success icon-block mr-6 mb-4" style="display:inline-block; text-align:center;"><span>Detail</span> <i class="fa-solid fa-circle-arrow-right ml-3"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    $(document).ready(function () {
        $('#santri').DataTable({
            searching: true,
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
            dom: '<"santri">Bfrtip',
            buttons: [
                { extend: 'excel', className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file mb-5',text: 'Download' },
            ]
        });
        $('div.santri').html('<h6 class="text-dark font-weight800">Data Santri Pesantren kab. Aceh Utara, Aceh</h6>');
    });
</script>    
@endpush
