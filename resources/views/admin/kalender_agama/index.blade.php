@extends('layouts.admin')

@section('title', 'Kalender Agama')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Kalender Agama</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Kalender Agama</div>
                <div class="ml-auto">
                    <a class="btn btn-app btn-sm btn-primary" 
                    href="{{ asset('template/Import_-_Kalender_Agama.xlsx') }}"><i class="fa fa-download mr-2"></i>Template Import</a>
                    <a class="btn btn-app btn-sm btn-primary" 
                        href="{{ route('admin.kalender_agama.import') }}"><i class="fa fa-upload mr-2"></i>Import</a>
                    <a class="btn btn-app btn-sm btn-primary" 
                        href="{{ route('admin.kalender_agama.create') }}"><i class="fa fa-plus mr-2"></i>Tambah</a>
                </div>
            </x-slot>

            <x-table id="dataTable">
                <x-slot name="thead">
                    <th width="5%">#</th>
                    <th>Agama</th>
                    <th>Nama Event</th>
                    <th>Keterangan</th>
                    <th>Tanggal</th>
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
            url: '{{ route('admin.kalender_agama.data') }}',
            data: function (d) {

            }
        },
        columns: [
            {data: 'DT_RowIndex', searchable: false, sortable: false},
            {data: 'agama'},
            {data: 'event'},
            {data: 'keterangan'},
            {data: 'tanggal'},
            {data: 'aksi', className: 'text-center', searchable: false, sortable: false},
        ]    
    });
</script>
@endpush