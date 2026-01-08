@extends('layouts.menteri')

@section('title', 'Pegawai')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">Pegawai</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Pegawai</div>
            </x-slot>

            <x-table id="dataTable">
                <x-slot name="thead">
                    <th width="5%">#</th>
                    <th>NIP</th>
					<th>Nama</th>
                    <th>Jabatan</th>
                    <th>Satuan Kerja</th>
					<th>Email</th>
					<th>No. Telepon</th>
					<th>Nama Provinsi</th>
					<th>Nama Kabupaten</th>
					<th>Alamat</th>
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
            url: '{{ route('menteri.pegawai.data') }}',
            data: function (d) {

            }
        },
        columns: [
            {data: 'DT_RowIndex', searchable: false, sortable: false},
            {data: 'nip_baru'},
            {data: 'nama_lengkap'},
            {data: 'jabatan'},
            {data: 'satuan_kerja'},
            {data: 'email'},
            {data: 'telepon'},
            {data: 'nama_provinsi'},
            {data: 'nama_kabupaten'},
            {data: 'alamat_1'},
        ]    
    });
</script>
@endpush