@extends('layouts.admin')

@section('title', 'Lembaga Pendidikan')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">Lembaga Pendidikan</li>
@endsection

@section('content')
<div class="alert alert-info" role="alert"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>Untuk Lembaga Pendidikan Islam ini tidak ditampilkan di publik , data publik dari API .</div>
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Lembaga Pendidikan</div>
                <div class="ml-auto">
                    <a class="btn btn-app btn-sm btn-primary" 
                    href="{{ asset('template/Import_-_Lembaga_Pendidikan.xlsx') }}"><i class="fa fa-download mr-2"></i>Template Import</a>
                    <a class="btn btn-app btn-sm btn-primary" 
                        href="{{ route('admin.lembaga_pendidikan.import') }}"><i class="fa fa-upload mr-2"></i>Import</a>
                    <a class="btn btn-app btn-sm btn-primary" 
                        href="{{ route('admin.lembaga_pendidikan.create') }}"><i class="fa fa-plus mr-2"></i>Tambah</a>
                </div>
            </x-slot>

            <x-table id="dataTable">
                <x-slot name="thead">
                    <th width="5%">#</th>
                    <th>Agama</th>
                    <th>Nama Lembaga</th>
                    <th>NPSN</th>
                    <th>Jenjang</th>
                    <th>Provinsi</th>
                    <th>Kabupaten</th>
                    <th>Alamat</th>
                    <th>Status</th>
                    <th>Thumbnail</th>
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
            url: '{{ route('admin.lembaga_pendidikan.data') }}',
            data: function (d) {

            }
        },
        columns: [
            {data: 'DT_RowIndex', searchable: false, sortable: false},
            {data: 'nama_agama'},
            {data: 'nama_lembaga'},
            {data: 'npsn'},
            {data: 'jenjang_pendidikan'},
            {data: 'nama_provinsi'},
            {data: 'nama_kabupaten'},
            {data: 'alamat'},
            {data: 'status_publish'},
            {data: 'path_thumbnail'},
            {data: 'aksi', className: 'text-center', searchable: false, sortable: false},
        ]    
    });
</script>
@endpush