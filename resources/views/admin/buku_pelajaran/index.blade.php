@extends('layouts.admin')

@section('title', 'Buku Pelajaran')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">Buku Pelajaran</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Buku Pelajaran</div>
                <div class="ml-auto">
                    <a class="btn btn-app btn-sm btn-primary" 
                        href="{{ route('admin.buku_pelajaran.create') }}"><i class="fa fa-plus mr-2"></i>Tambah</a>
                </div>
            </x-slot>

            <x-table id="dataTable">
                <x-slot name="thead">
                    <th width="5%">#</th>
                    <th>Jenis Buku</th>
                    <th>Agama</th>
                    <th>Jenjang</th>
                    <th>Judul</th>
                    <th width="10%">Buku</th>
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
            url: '{{ route('admin.buku_pelajaran.data') }}',
            data: function (d) {

            }
        },
        columns: [
            {data: 'DT_RowIndex', searchable: false, sortable: false},
            {data: 'jenis_buku'},
            {data: 'nama_agama'},
            {data: 'jenjang'},
            {data: 'judul'},
            {data: 'path_buku', className: 'text-center', searchable: false, sortable: false},
            {data: 'path_thumbnail', className: 'text-center', searchable: false, sortable: false},
            {data: 'status_publish', className: 'text-center'},
            {data: 'aksi', className: 'text-center', searchable: false, sortable: false},
        ]    
    });
</script>
@endpush