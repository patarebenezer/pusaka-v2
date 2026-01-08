@extends('layouts.admin')

@section('title', 'Pemberian Rohaniawan')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">Pemberian Rohaniawan</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Pemberian Rohaniawan</div>
                <div class="ml-auto">
                    <a class="btn btn-app btn-sm btn-primary" 
                    href="{{ asset('template/Import_-_Pemberian_Rohaniawan.xlsx') }}"><i class="fa fa-download mr-2"></i>Template Import</a>
                    <a class="btn btn-app btn-sm btn-primary" 
                        href="{{ route('admin.pemberian_rohaniawan.import') }}"><i class="fa fa-upload mr-2"></i>Import</a>
                    <a class="btn btn-app btn-sm btn-primary" 
                        href="{{ route('admin.pemberian_rohaniawan.create') }}"><i class="fa fa-plus mr-2"></i>Tambah</a>
                </div>
            </x-slot>

            <x-table id="dataTable">
                <x-slot name="thead">
                    <th width="5%">#</th>
                    <th>Agama</th>
                    <th>Lembaga Sponsor</th>
                    <th>Nama Rohaniwan</th>
                    <th>Warga Negara</th>
                    <th>Passport</th>
                    <th>No Kitas Visa</th>
                    <th>Perihal Surat</th>
                    <th>No Tgl Surat</th>
                    <th>Jabatan</th>
                    <th>Keterangan</th>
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
            url: '{{ route('admin.pemberian_rohaniawan.data') }}',
            data: function (d) {

            }
        },
        columns: [
            {data: 'DT_RowIndex', searchable: false, sortable: false},
            {data: 'nama_agama'},
            {data: 'lembaga_sponsor'},
            {data: 'nama_rohaniwan'},
            {data: 'warga_negara'},
            {data: 'passport'},
            {data: 'no_kitas_visa'},
            {data: 'perihal_surat'},
            {data: 'no_tgl_surat'},
            {data: 'jabatan'},
            {data: 'keterangan'},
            {data: 'aksi', className: 'text-center', searchable: false, sortable: false},
        ]    
    });
</script>
@endpush