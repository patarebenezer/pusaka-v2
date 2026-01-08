@extends('layouts.admin')

@section('title', 'Panduan')
@section('expand_keagamaan', 'is-expanded')
@section('open_keagamaan', 'open')
@section('expand_agama', 'is-expanded')
@section('open_agama', 'open')
@section('expand_panduan', 'is-expanded')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">Panduan</li>
@endsection

@section('content')
    <div class="alert alert-info" role="alert"><button type="button" class="close" data-dismiss="alert"
            aria-hidden="true">×</button>Supaya file panduan tampil maka judul harus sesuai dengan url yang ditampilkan.
    </div>
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-slot name="header">
                    <div class="card-title">Data Panduan</div>
                    <div class="ml-auto">
                        <a class="btn btn-app btn-sm btn-primary" href="{{ route('admin.panduan.create') }}"><i
                                class="fa fa-plus mr-2"></i>Tambah</a>
                    </div>
                </x-slot>

                <x-table id="dataTable">
                    <x-slot name="thead">
                        <th width="5%">#</th>
                        <th>Kode</th>
                        <th>Judul</th>
                        <th>Deskripsi</th>
                        <th>PDF Link</th>
                        <th>File</th>
                        <th>Status</th>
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
                url: "{{ route('datatable-list.panduan') }}"
            },
            columns: [{
                    data: 'DT_RowIndex',
                    searchable: false,
                    sortable: false
                },
                {
                    data: 'kode'
                },
                {
                    data: 'judul'
                },
                {
                    data: 'deskripsi'
                },
                {
                    data: 'pdf_link'
                },
                {
                    data: 'path_file',
                    className: 'text-center',
                    searchable: false,
                    sortable: false
                },
                {
                    data: 'status_publish'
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
