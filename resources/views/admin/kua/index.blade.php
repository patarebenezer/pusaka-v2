@extends('layouts.admin')

@section('title', 'KUA')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">KUA</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data KUA</div>
            </x-slot>

            <x-table id="dataTable">
                <x-slot name="thead">
                    <th width="5%">#</th>
                    <th>Kode</th>
					<th>Nama</th>
                    <th>Provinsi</th>
                    <th>Kabupaten</th>
                    <th>Kecamatan</th>
					<th>Alamat</th>
					<th>Latitude</th>
                    <th>Longitude</th>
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
            url: '{{ route('admin.kua.data') }}',
            data: function (d) {

            }
        },
        columns: [
            {data: 'DT_RowIndex', searchable: false, sortable: false},
            {data: 'kode_kua'},
            {data: 'nama_kua'},
            {data: 'nama_provinsi'},
            {data: 'nama_kabupaten'},
            {data: 'nama_kecamatan'},
            {data: 'alamat'},
            {data: 'latitude'},
            {data: 'longitude'},
        ]    
    });
</script>
@endpush