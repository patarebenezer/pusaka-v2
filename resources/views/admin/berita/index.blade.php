@extends('layouts.admin')

@section('title', 'Berita')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">Berita</li>
@endsection

@section('content')
    <div class="alert alert-info" role="alert"><button type="button" class="close" data-dismiss="alert"
            aria-hidden="true">×</button>Untuk Berita ini tidak ditampilkan di publik , data publik dari API kemenag
        (https://kemenag.go.id/api).</div>
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-slot name="header">
                    <div class="card-title">Data Berita</div>
                    <div class="ml-auto">
                        <a class="btn btn-app btn-sm btn-primary" href="{{ route('admin.berita.create') }}"><i
                                class="fa fa-plus mr-2"></i>Tambah</a>
                    </div>
                </x-slot>

                <x-table id="dataTable">
                    <x-slot name="thead">
                        <th width="5%">#</th>
                        <th>Kategori Buku</th>
                        <th>Agama</th>
                        <th>Judul</th>
                        <th width="10%">Thumbnail</th>
                        <th width="10%">Status</th>
                        <th width="10%">Aksi</th>
                    </x-slot>
                </x-table>
            </x-card>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        let table = $('#dataTable').DataTable({
            processing: true,
            autoWidth: false,
            serverside: true,
            ajax: {
                url: "{{ route('datatable-list.berita') }}",
                data: function(d) {

                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    searchable: false,
                    sortable: false
                },
                {
                    data: 'kategori_berita'
                },
                {
                    data: 'nama_agama'
                },
                {
                    data: 'judul'
                },
                {
                    data: 'path_gambar',
                    className: 'text-center',
                    searchable: false,
                    sortable: false
                },
                {
                    data: 'status_publish',
                    className: 'text-center'
                },
                {
                    data: 'aksi',
                    className: 'text-center',
                    searchable: false,
                    sortable: false
                },
            ]
        });
    </script>
@endpush
