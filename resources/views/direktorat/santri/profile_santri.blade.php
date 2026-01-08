@extends('layouts.direktoratv2')

@push('css')
<link rel="stylesheet" href="{{ asset('asset_direktorat/css/santri.css') }}">
@endpush
@section('content')
<div class="side-app mx-5">
    <div class="container " style="box-shadow: none;" id="nav-tabContent">
        <div class="card card-profile">
            <div class="card-body mx-5">
                <div class="d-flex justify-content-between">
                    <h2 class="text-dark font-weight800">Biodata Santri/Santriwati</h2>
                    <button class="ml-5 text-light font-weight-bolder btn btn-md text-white btn-custome-orange " style="border-radius: 5px;"><i class="fas fa-file-pdf"></i> Download</button>
                </div>
                <div class="row my-6" id="nav-pesantren" style="box-shadow: none;">
                    <div class="col-3">
                        <img src="{{ asset('asset_direktorat/img/big_profile_santri.png') }}" alt="">
                    </div>
                    <div class="col-9">
                        <div class="row">
                            <div class="col-3">
                                <h5 class="text-dark font-weight500 mb-6">Nama Santri/Santriwati</h5>
                                <h5 class="text-dark font-weight500 mb-6">NIS/NISN</h5>
                                <h5 class="text-dark font-weight500 mb-6">Tempat, Tanggal Lahir</h5>
                                <h5 class="text-dark font-weight500 mb-6">Jenis Kelamin</h5>
                                <h5 class="text-dark font-weight500 mb-6">Status Aktif</h5>
                                <h5 class="text-dark font-weight500 mb-6">Alamat</h5>
                                <h5 class="text-dark font-weight500 mb-6">Nama Pesantren</h5>
                                <h5 class="text-dark font-weight500 mb-6">Tingkat Pendidikan</h5>
                                <h5 class="text-dark font-weight500">Tahun Masuk</h5>
                            </div>
                            <div class="col-9">
                                <h5 class="text-dark font-weight400 mb-6">: Siti Ayu</h5>
                                <h5 class="text-dark font-weight400 mb-6">: 012345678/001234567</h5>
                                <h5 class="text-dark font-weight400 mb-6">: Jakarta, 20 Juli 2004</h5>
                                <h5 class="text-dark font-weight400 mb-6">: Perempuan</h5>
                                <h5 class="text-dark font-weight400 mb-6">: Aktif di Satuan Pendidikan</h5>
                                <h5 class="text-dark font-weight400 mb-6">: Jalan Lapangan Banteng Barat No. 3-4 Jakarta Pusat 10710</h5>
                                <h5 class="text-dark font-weight400 mb-6">: MADINATUDDINIYAH BABUSSALAM</h5>
                                <h5 class="text-dark font-weight400 mb-6">: MA/Ulya</h5>
                                <h5 class="text-dark font-weight400">: 2019</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <a href="{{ route('direktorat.daftar_santri') }}" class="btn btn-md btn-success mt-6"><i class="fa-solid fa-circle-arrow-left "></i>&nbsp; Kembali</a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('js')
<script>
    $(document).ready(function () {
        $('#ustadz').DataTable({
            searching: false,
            paging: false,
            info: false
        });
    });

</script>
@endpush
