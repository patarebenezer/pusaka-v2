@extends('layouts.admin')

@section('title', 'Periode Bantuan')

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">Periode Bantuan</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Periode Bantuan</div>
                <div class="ml-auto">
                    <a class="btn btn-app btn-sm btn-primary"
                        href="{{ route('admin.master.periode_bantuan.create') }}"><i class="fa fa-plus mr-2"></i>Tambah</a>
                </div>
            </x-slot>

            <x-table id="dataTable">
                <x-slot name="thead">
                    <th width="5%">#</th>
                    <th>Nama</th>
                    <th>Tahun</th>
                    <th>Tanggal Mulai</th>
                    <th>Tanggal Selesai</th>
                    <th>Publikasi ?</th>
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
            url: '{{ route('admin.master.periode_bantuan.data') }}',
            data: function (d) {

            }
        },
        columns: [
            {data: 'DT_RowIndex', searchable: false, sortable: false},
            {data: 'nama'},
            {data: 'tahun'},
            {data: 'tgl_mulai'},
            {data: 'tgl_selesai'},
            {data: 'is_published'},
            {data: 'aksi', className: 'text-center', searchable: false, sortable: false},
        ]
    });
</script>
@endpush
