@extends('layouts.direktoratv2')

@push('css')
    <link rel="stylesheet" href="{{ asset('asset_direktorat/css/asatidz.css') }}">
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
                    <div class="row " id="nav-pesantren" style="box-shadow: none;">
                        <div class="col-12">
                            <div class="row">
                                <div class="overflow-auto  mt-1" style="width: 1700px; ">
                                    <div class="col-12 ">
                                        <span>
                                            <h2 class="text-dark font-weight800">Daftar Asatidz</h3>
                                        </span>
                                        <div class="d-flex justify-content-end">
                                            <select name="sertifikasi" id="filter_sertifikasi"
                                                class=" button form-control custom-select custom-select-sm mr-3 "
                                                style="z-index: 2; height: 39px;  width: 168px; ; top: 10%;  background-color: #F4FAF9; color: #17A051 !important; border: 0; font-weight: 600; font-size: 13px !important;">
                                                <option value="" selected>--Semua--</option>
                                                <option value="1">Sudah Sertifikasi</option>
                                                <option value="0">Belum Sertifikasi</option>
                                            </select>
                                        </div>
                                        <table class="table table-borderless table-striped"
                                            style="width: 1700px; border: 0;" id="ustadz">
                                            <thead class=" text-light">
                                                <tr>
                                                    <th style="border: 0;background-color: white !important;"
                                                        class="text-center text-dark font-weight-bold text-capitalize">No
                                                    </th>
                                                    <th style="border: 0;background-color: white !important;"
                                                        class="text-center text-dark font-weight-bold text-capitalize">Nama
                                                        Asatidz</th>
                                                    <th style="border: 0;background-color: white !important;"
                                                        class="text-center text-dark font-weight-bold text-capitalize px-0">
                                                        Tempat, Tanggal Lahir</th>
                                                    <th style="border: 0;background-color: white !important;"
                                                        class="text-center text-dark font-weight-bold text-capitalize">Nama
                                                        Lembaga</th>
                                                    <th style="border: 0;background-color: white !important;"
                                                        class="text-center text-dark font-weight-bold text-capitalize">Umur
                                                    </th>
                                                    <th style="border: 0;background-color: white !important;"
                                                        class="text-center text-dark font-weight-bold text-capitalize">
                                                        Kualifikasi </th>
                                                    <th style="border: 0;background-color: white !important;"
                                                        class="text-center text-dark font-weight-bold text-capitalize">Jenis
                                                        Kelamin</th>
                                                    {{-- <th style="border: 0;background-color: white !important;" class="text-center text-dark font-weight-bold text-capitalize">Alamat</th> --}}
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-12 justify-content-start">
                                        <div class="mt-1 mb-4">
                                            {{-- <a href="{{ route('direktorat.daftar_sebaran_asatidz') }}" class="btn btn-success icon-block" style="display:inline-block; text-align:center;"><i class="fa-solid fa-circle-arrow-left "></i> <span>Kembali</span></a> --}}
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
                            <span class="d-flex mb-5">
                                <h5 class="font-weight-bold">Sertifikasi :</h5>
                                <h5 class="ml-3" id="modal-pendidik-sertifikasi"></h5>
                            </span>
                        </div>
                    </div>
                    <div class="text-right">

                        <button id="detail_profil_ustadz" data-ustadz-profil-id=""
                            data-href="{{ URL('direktorat/asatidz/detail_asatidz/') }}"
                            class="btn btn-success icon-block mr-6 mb-4"
                            style="display:inline-block; text-align:center;"><span>Detail</span> <i
                                class="fa-solid fa-circle-arrow-right ml-3"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(function() {
            $('#detail_profil_ustadz').click(function(e) {
                e.preventDefault();
                // console.log($(this).data('href')+'/'+$(this).data('ustadz-profil-id'))
                window.location.href = $(this).data('href') + '/' + $(this).data('ustadz-profil-id');


            });
            $(document).on("click", `#profileUstadz`, function() { // works with .del that are dynamcially added!
                // console.log($(this).attr('data-profile-pendidik'))
                $.ajax({
                        method: "GET",
                        url: "{{ route('direktorat.asatidz.profile_id') }}",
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
                        $('#modal-pendidik-sertifikasi').html(data.sertifikasi)
                    });
            })
            datatable($('#filter_sertifikasi').val())

            function datatable(filter_sertifikasi = null) {
                $('#ustadz').DataTable({
                    processing: true,
                    autoWidth: true,
                    serverside: true,
                    searching: true,
                    paging: true,
                    info: false,
                    ajax: {
                        url: "{{ route('direktorat.daftar_asatidz.data_index', '') }}" + "/" +
                            {!! json_encode($data_params) !!},
                        data: {
                            'sertifikasi': filter_sertifikasi,
                        }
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
                            data: 'nama_lembaga',
                            name: 'nama_lembaga'
                        },
                        {
                            data: 'umur',
                            name: 'umur'
                        },
                        {
                            data: 'kualifikasi',
                            name: 'kualifikasi'
                        },
                        {
                            data: 'jenis_kelamin',
                            name: 'jenis_kelamin'
                        },
                        // {data: 'alamat', name: 'alamat'},
                    ],
                    pagingType: 'simple_numbers',
                    dom: '<"asatidz">Bfrtip',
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
                        title: 'Data Jumlah Asatidz ' + {!! json_encode($data['lembaga']) !!} + ' di Indonesia'
                    }]
                });
                $('div.asatidz').html('<div><h6 class="text-dark font-weight800">Data Asatidz ' +
                    {!! json_encode($data['lembaga']) !!} + ' kab.' + {!! json_encode($data['kabupaten']) !!} + ', ' +
                    {!! json_encode($data['provinsi']) !!} + '</h6></p></div>');
            }


            $(document).on("change", `#filter_sertifikasi`,
        function() { // works with .del that are dynamcially added!
                var sertifikasi = $(this).val();
                $(`#ustadz`).DataTable().destroy();
                datatable(sertifikasi);
            })
        });
    </script>
@endpush
