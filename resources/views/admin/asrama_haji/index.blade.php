@extends('layouts.admin')

@section('title', 'Asrama Haji')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">Asrama Haji</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Asrama Haji</div>
                <div class="ml-auto">
                    <a class="btn btn-app btn-sm btn-primary" 
                    href="{{ asset('template/Import_-_Asrama_Haji.xlsx') }}"><i class="fa fa-download mr-2"></i>Template Import</a>
                    <a class="btn btn-app btn-sm btn-primary" 
                        href="{{ route('admin.asrama_haji.import') }}"><i class="fa fa-upload mr-2"></i>Import</a>
                </div>
            </x-slot>

            <x-table id="dataTable">
                <x-slot name="thead">
                    <th width="5%">#</th>
					<th>Nama</th>
                    <th>Email</th>
                    <th>No. Telepon</th>
					<th>Alamat</th>
                    <th>Kode Pos</th>
					<th>Latitude</th>
                    <th>Longitude</th>
					<th>Status</th>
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
            url: '{{ route('admin.asrama_haji.data') }}',
            data: function (d) {

            }
        },
        columns: [
            {data: 'DT_RowIndex', searchable: false, sortable: false},
            {data: 'nama_asrama'},
            {data: 'email'},
            {data: 'telepon'},
            {data: 'alamat'},
            {data: 'kode_pos'},
            {data: 'latitude'},
            {data: 'longitude'},
            {data: 'status_publish'},
        ]    
    });
</script>
@endpush