@extends('layouts.direktoratv2')
@section('content')
<div class="side-app mx-5">
    <div class="container " style="box-shadow: none;" id="nav-tabContent">
        <div class="row " id="nav-pesantren" style="box-shadow: none;">
            <div class="col-2 text-center p-5"
                style=" height:fit-content; box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.15); border-radius: 6px;">
                <img src="{{ asset('asset_direktorat/img/big-profile.png') }}" alt="" srcset="">
                <div class="mt-4 pt-4  text-dark">
                    <span>
                        <h4 class="font-weight-bold">{{$data_pendidik->nama_lengkap != null ? $data_pendidik->nama_lengkap : '-' }}
                        </h4>
                            @if ($data_pendidik->sertifikasi == 1)
                            <img src="{{ asset('asset_direktorat/img/signed.png') }}" alt="" srcset="">
                            @endif
                        <h6>{{$data_pendidik->no_hp != null ? $data_pendidik->no_hp : '-' }}</h6>
                    </span>
                </div>
            </div>
            <div class="col-9 ml-5 p-5 " style="box-shadow: 0px 8px 16px rgba(0, 0, 0, 0.15); border-radius: 6px;">
                <div class="row d-flex">
                    <div class="col-10 text-center">
                        <span>
                            <h2 class="font-weight-bold text-dark">Profile Ustadz</h2>
                        </span>
                    </div>
                    <div class="col-2">
                        <button class="ml-5 text-light font-weight-bolder btn btn-md text-white btn-custome-orange "
                            style="border-radius: 5px;"><i class="fas fa-file-pdf"></i> Download</button>
                    </div>
                </div>
                <div class="row text-dark px-6 mt-6">
                    <div class="col-4">
                        <h4 class="font-weight-bold mb-6">Nama Ustadz</h4>
                        <h4 class="font-weight-bold mb-6">NIK</h4>
                        <h4 class="font-weight-bold mb-6">Jenis Kelamin</h4>
                        <h4 class="font-weight-bold mb-6">Tempat, Tanggal Lahir</h4>
                        <h4 class="font-weight-bold mb-6">Alamat</h4>
                        <h4 class="font-weight-bold mb-6">Pendidikan</h4>
                        <h4 class="font-weight-bold mb-6">Lokasi Mengajar</h4>
                        <h4 class="font-weight-bold mb-6">Tahun Mulai Mengajar</h4>
                        <h4 class="font-weight-bold mb-6">Status</h4>
                        <h4 class="font-weight-bold mb-6">Sertifikasi</h4>
                        <h4 class="font-weight-bold mb-6">Lembaga</h4>
                        <h4 class="font-weight-bold mb-6">Nomor SK TMT</h4>
                        <h4 class="font-weight-bold mb-6">No. Telp</h4>
                        <h4 class="font-weight-bold mb-6">Alamat E-mail</h4>
                    </div>
                    <div class="col-8">
                        <h4 class="mb-6">: {{$data_pendidik->nama_lengkap != null ? $data_pendidik->nama_lengkap : '-' }}</h4>
                        <h4 class="mb-6">: {{$data_pendidik->nik != null ? $data_pendidik->nik : '-' }}</h4>
                        <h4 class="mb-6">: {{$data_pendidik->kelamin != null ? $data_pendidik->kelamin : '-' }}</h4>
                        <h4 class="mb-6">: {{$data_pendidik->tempat_lahir != null ? $data_pendidik->tempat_lahir : '-' }} {{$data_pendidik->tanggal_lahir != null ? Carbon\Carbon::parse($data_pendidik->tanggal_lahir)->isoFormat('D MMMM Y') : '-' }}</h4>
                        <h4 class="mb-6">: {{$data_pendidik->alamat != null ? $data_pendidik->alamat : '-' }}</h4>
                        <h4 class="mb-6">: {{$data_pendidik->sertifikasi != null ? $data_pendidik->sertifikasi : '-' }}</h4>
                        <h4 class="mb-6">: {{$data_pendidik->alamat != null ? $data_pendidik->alamat : '-' }}</h4>
                        <h4 class="mb-6">: 2020 - Sekarang</h4>
                        <h4 class="mb-6">: {{$data_pendidik->status != null ? $data_pendidik->status : '-' }}</h4>
                        @if ($data_pendidik->sertifikasi == 1)
                        <h4 class="mb-6">: Sudah Sertifikasi <img src='{{ asset('asset_direktorat/img/signed.png') }}'></h4>
                        @else
                        <h4 class="mb-6">: Belum Sertifikasi </h4>
                        @endif
                        <h4 class="mb-6">: {{$data_pendidik->nama_lembaga != null ? $data_pendidik->nama_lembaga : '-' }}</h4>
                        <h4 class="mb-6">: {{$data_pendidik->no_sk_tmt != null ? $data_pendidik->no_sk_tmt : '-' }}</h4>
                        <h4 class="mb-6">: {{$data_pendidik->no_hp != null ? $data_pendidik->no_hp : '-' }}</h4>
                        <h4 class="mb-6">: {{$data_pendidik->email != null ? $data_pendidik->email : '-' }}</h4>
                    </div>
                </div>
                <div class="row px-6 mt-6">
                    <div class="col-12">
                        <h3 class="font-weight-bold text-dark">Riwayat Pendidikan</h3>
                        <table class="table table-borderless table-striped" style="width: 1700px;" id="ustadz">
                            <thead style="background-color: #FFCD1D">
                                <tr>
                                    <th class="text-center text-white font-weight-bold text-capitalize" style="border: 0;">No</th>
                                    <th style="border: 0;" class="text-center text-white font-weight-bold text-capitalize">Nama Asatidz</th>
                                    <th style="border: 0;" class="text-center text-white font-weight-bold text-capitalize px-0">Tempat, Tanggal Lahir</th>
                                    <th style="border: 0;" class="text-center text-white font-weight-bold text-capitalize">Nama Lembaga</th>
                                    <th style="border: 0;" class="text-center text-white font-weight-bold text-capitalize">Jenjang </th>
                                    <th style="border: 0;" class="text-center text-white font-weight-bold text-capitalize">Jenis Kelamin</th>
                                    <th style="border: 0;" class="text-center text-white font-weight-bold text-capitalize">Alamat</th>
                                </tr>
                            </thead>
                            <tbody>
                            {{-- {{dd($data_riwayat)}} --}}
                                @foreach ($data_riwayat as $v)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td class="text-center">{{$data_pendidik->nama_lengkap != null ? $data_pendidik->nama_lengkap : '-' }}</td>
                                    <td class="text-center">{{$data_pendidik->tempat_lahir != null ? $data_pendidik->tempat_lahir : '-' }} {{$data_pendidik->tanggal_lahir != null ? Carbon\Carbon::parse($data_pendidik->tanggal_lahir)->isoFormat('D MMMM Y') : '-' }}</td>
                                    <td class="text-center">{{ $v->nama_lembaga}}</td>
                                    <td class="text-center">{{ $v->jenjang_id }}</td>
                                    <td class="text-center">{{ $data_pendidik->jenis_kelamin }}</td>
                                    <td class="text-center"><a href="{{$v->path_ijazah}}" target="_blank" class="btn btn-pill btn-sm btn-success" style="background-color:#17A051; border-radius: border-radius: 10px;">Buka File</a></td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        {{-- <a href="" class="btn btn-primary">Test</a> --}}
                    </div>
                </div>
                <div class="row px-5   mt-2 ">
                    <div class="col-12">
                        <a href="{{ route('direktorat.asatidz') }}" class="btn btn-md btn-success"><i
                            class="fa-solid fa-circle-arrow-left "></i>&nbsp; Kembali</a>
                    </div>
                </div>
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
