@extends('layouts.admin')

@section('title', 'Sinode')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">Sinode</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Sinode</div>
                <div class="ml-auto">
                    <a class="btn btn-app btn-sm btn-primary" 
                    href="{{ asset('template/Import_-_Sinode.xlsx') }}"><i class="fa fa-download mr-2"></i>Template Import</a>
                    <a class="btn btn-app btn-sm btn-primary" 
                        href="{{ route('admin.sinode.import') }}"><i class="fa fa-upload mr-2"></i>Import</a>
                    <a class="btn btn-app btn-sm btn-primary" 
                        href="{{ route('admin.sinode.create') }}"><i class="fa fa-plus mr-2"></i>Tambah</a>
                </div>
            </x-slot>

            <x-table id="dataTable">
                <x-slot name="thead">
                    <th width="5%">#</th>
                    <th>Nama Sinode</th>
                    <th>Provinsi</th>
                    <th>Kabupaten</th>
                    <th>Alamat</th>
                    <th>Anggota Klasis</th>
                    <th>No Pendaftaran</th>
                    <th>Masa Berlaku</th>
                    <th>Akta Notaris</th>
                    <th>Ketua</th>
                    <th>Sekretaris</th>
                    <th>Bendahara</th>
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
            url: '{{ route('admin.sinode.data') }}',
            data: function (d) {

            }
        },
        columns: [
            {data: 'DT_RowIndex', searchable: false, sortable: false},
            {data: 'nama_sinode'},
            {data: 'nama_provinsi'},
            {data: 'nama_kabupaten'},
            {data: 'alamat'},
            {data: 'jumlah_anggota_klasis', className: 'text-center'},
            {data: 'no_pendaftaran'},
            {data: 'masa_berlaku'},
            {data: 'akta_notaris'},
            {data: 'ketua'},
            {data: 'sekretaris'},
            {data: 'bendahara'},
            {data: 'aksi', className: 'text-center', searchable: false, sortable: false},
        ]    
    });
</script>
@endpush