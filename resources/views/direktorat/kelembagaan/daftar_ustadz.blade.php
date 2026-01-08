@extends('layouts.direktoratv2')

@push('css')
    <link rel="stylesheet" href="{{ asset('asset_direktorat/css/kelembagaan.css') }}">
@endpush
@section('content')
    {{-- {{dd($lembaga_id)}} --}}
    <div class="mx-5 p-5  ">
        <div class="card p-5 ">
            <table class="table table-borderless table-striped" style="width: 1700px; border: 0;" id="ustadz">
                <thead class=" text-light">
                    <tr>
                        <th style="border: 0;" class="text-center text-dark font-weight-bold text-capitalize">No</th>
                        <th style="width: 140px; border: 0;" class="text-center text-dark font-weight-bold text-capitalize">
                            Nama Asatidz</th>
                        <th style="border: 0;" class="text-center text-dark font-weight-bold text-capitalize px-0">Tempat,
                            Tanggal Lahir</th>
                        <th style="border: 0;" class="text-center text-dark font-weight-bold text-capitalize">Lokasi
                            Mengajar </th>
                        <th style="border: 0;" class="text-center text-dark font-weight-bold text-capitalize">Alamat </th>
                    </tr>
                </thead>
                <tbody>
                    {{-- @foreach ($data_asatidz as $v)
                <tr>
                    <td>
                        <div class="row">
                            <div class="col-3">
                                <img src="{{ asset('asset_direktorat/img/profile.png') }}" alt="" srcset="">
                            </div>
                            <div class="col-7 py-auto px-0">
                                <a href="#profileAsatidz" data-target="#profileAsatidz" data-toggle="modal"
                                    class="text-dark text-decoration-none">{{ $v['nama'] }}</a>
                            </div>
                            <div class="col-2">
                                <img src="{{ asset('asset_direktorat/img/signed.png') }}" alt="" srcset="">
                            </div>
                        </div>
                    </td>
                    <td class="text-center">{{ $v['ttgl'] }}</td>
                    <td class="text-center">{{ $v['lokasi_mengajar'] }}</td>
                    <td class="text-center">{{ $v['alamat'] }}</td>
                </tr>
                @endforeach --}}
                </tbody>
            </table>
            <div class="row mt-5">
                <div class="col-12">
                    <a href="#" class="btn btn-md btn-success"><i class="fa-solid fa-circle-arrow-left "></i>&nbsp;
                        Kembali</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="profileAsatidz" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content" style="border-radius: 10px;">
                <div class="text-end pt-3 pr-3">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true"><i class="fa-xl fa-regular fa-circle-xmark"></i></span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <img src="{{ asset('asset_direktorat/img/big-profile.png') }}" alt="" srcset="">
                    <div class="mt-4 pt-4">
                        <span>
                            <h4 id="modal-pendidik-nama_ustadz" class="font-weight-bold"> </h4>
                            <h6 id="modal-pendidik-no_telp"></h6>
                        </span>
                    </div>
                    <div class="mt-4 mx-6 pt-6">
                        <span class="d-flex mb-5">
                            <h5 class="font-weight-bold">Jenis Kelamin :</h5>
                            <h5 class="ml-3" id="modal-pendidik-kelamin"></h5>
                        </span>
                        <span class="d-flex mb-5">
                            <h5 class="font-weight-bold">Pendidikan :</h5>
                            <h5 class="ml-3" id="modal-pendidik-kualifikasi"></h5>
                        </span>
                        <span class="d-flex mb-5">
                            <h5 class="font-weight-bold">Tahun Mulai Mengajar :</h5>
                            <h5 class="ml-3" id="modal-pendidik-tahun_mulai_mengajar">-</h5>
                        </span>
                        <span class="d-flex mb-5">
                            <h5 class="font-weight-bold">Lembaga :</h5>
                            <h5 class="ml-3" id="modal-pendidik-lembaga"></h5>
                        </span>
                        <span class="d-flex mb-5">
                            <h5 class="font-weight-bold">Status :</h5>
                            <h5 class="ml-3" id="modal-pendidik-status"></h5>
                        </span>

                    </div>
                </div>
                <div class="text-right">
                    <button id="detail_profil_ustadz" data-ustadz-profil-id=""
                        data-href="{{ URL('direktorat/kelembagaan/detail_asatidz/') }}"
                        class="btn btn-success icon-block mr-6 mb-4"
                        style="display:inline-block; text-align:center;"><span>Detail</span> <i
                            class="fa-solid fa-circle-arrow-right ml-3"></i></button>
                    {{-- <a href="{{ route('direktorat.profile_ustadz') }}" class="btn btn-success icon-block mr-6 mb-4" style="display:inline-block; text-align:center;"><span>Detail</span> <i class="fa-solid fa-circle-arrow-right ml-3"></i></a> --}}
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $('#detail_profil_ustadz').click(function(e) {
            e.preventDefault();
            // console.log($(this).data('href')+'/'+$(this).data('ustadz-profil-id'))
            window.location.href = $(this).data('href') + '/' + $(this).data('ustadz-profil-id');


        });

        $(document).on("click", `#profileUstadz`, function() { // works with .del that are dynamcially added!
            // console.log($(this).attr('data-profile-pendidik'))
            $.ajax({
                    method: "GET",
                    url: "{{ route('direktorat.kelembagaan.profile_id') }}",
                    data: {
                        ustadz_profile_id: $(this).attr('data-profile-pendidik')
                    }
                })
                .done(function(data) {
                    $('#detail_profil_ustadz').attr('data-ustadz-profil-id', data.ustadz_profil_id)
                    $('#modal-pendidik-nama_ustadz').text(data.nama_lengkap)
                    $('#modal-pendidik-no_telp').text(data.no_hp)
                    $('#modal-pendidik-kelamin').text(data.jenis_kelamin)
                    $('#modal-pendidik-kualifikasi').text(data.pendidikan_terakhir)
                    $('#modal-pendidik-tahun_mulai_mengajar').text(data.tahun_mulai_mengajar)
                    $('#modal-pendidik-lembaga').text(data.nama_lembaga)
                    $('#modal-pendidik-status').text(data.status)
                });
        })
        var table = $('#ustadz').DataTable({
            processing: true,
            autoWidth: true,
            serverside: true,
            searching: true,
            paging: true,
            info: false,
            ajax: {
                url: "{{ route('direktorat.kelembagaan.daftar_ustadz.data_index', '') }}" + "/" +
                    {!! json_encode($lembaga_id) !!},
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex'
                },
                {
                    data: 'nama_lengkap',
                    name: 'nama_lengkap'
                },
                {
                    data: 'tempat_tanggal_lahir',
                    name: 'tempat_tanggal_lahir'
                },
                {
                    data: 'alamat',
                    name: 'alamat'
                },
                {
                    data: 'alamat',
                    name: 'alamat'
                },
            ],
            pagingType: 'simple_numbers',
            dom: '<"sebaran">Bfrtip',
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari disini..",
                oPaginate: {
                    sNext: '<span class="pagination-default"></span><span class="pagination-fa"><i class="fa fa-chevron-right" ></i></span>',
                    sPrevious: '<span class="pagination-default"></span><span class="pagination-fa"><i class="fa fa-chevron-left" ></i></span>'
                },
            },
            buttons: [{
                extend: 'excel',
                className: 'button-excel-h35 button-excel-w109 button-excel-orange font-size17 font-weight700  btn btn-warning glyphicon glyphicon-save-file mx-5',
                text: 'Download',
                title: 'Data Jumlah Daftar Sebaran lemnbagag duku di Indonesia'
            }, ]
        });
    </script>
@endpush
