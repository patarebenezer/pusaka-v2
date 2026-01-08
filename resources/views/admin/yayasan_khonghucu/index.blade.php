@extends('layouts.admin')

@section('title', 'Yayasan Khonghucu')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Khonghucu</li>
    <li class="breadcrumb-item">Yayasan Khonghucu</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Yayasan</div>
                <div class="ml-auto">
                    <a class="btn btn-app btn-sm btn-primary" 
                    href="{{ asset('template/Import_-_Yayasan_Khonghucu.xlsx') }}"><i class="fa fa-download mr-2"></i>Template Import</a>
                    <a class="btn btn-app btn-sm btn-primary" 
                        href="{{ route('admin.yayasan_khonghucu.import') }}"><i class="fa fa-upload mr-2"></i>Import</a>
                    <a class="btn btn-app btn-sm btn-primary" 
                        href="{{ route('admin.yayasan_khonghucu.create') }}"><i class="fa fa-plus mr-2"></i>Tambah</a>
                </div>
            </x-slot>

            <x-table id="dataTable">
                <x-slot name="thead">
                    <th width="5%">#</th>
                    <th>Nama</th>
                    <th>Provinsi</th>
                    <th>Kabupaten</th>
                    <th>Jenis</th>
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
        bServerSide: true,
        ajax: {
            url: '{{ route('admin.yayasan_khonghucu.data') }}',
            data: function (d) {

            }
        },
        columns: [
            {data: 'DT_RowIndex', searchable: false, sortable: false},
            {data: 'nama'},
            {data: 'nama_provinsi'},
            {data: 'nama_kabupaten'},
            {data: 'jenis'},
            {data: 'aksi', className: 'text-center', searchable: false, sortable: false},
        ]    
    });
</script>
@endpush