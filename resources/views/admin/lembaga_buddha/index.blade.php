@extends('layouts.admin')

@section('title', $jenisLembaga)
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Lembaga Buddha</li>
    <li class="breadcrumb-item active" aria-current="page">{{ $jenisLembaga }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data {{ $jenisLembaga }}</div>
                <div class="ml-auto">
                    <a class="btn btn-app btn-sm btn-primary" 
                    href="{{ asset('template/Import_-_Lembaga_Buddha.xlsx') }}"><i class="fa fa-download mr-2"></i>Template Import</a>
                    <a class="btn btn-app btn-sm btn-primary" 
                        href="{{ route('admin.lembaga_buddha.import', $jenisLembaga) }}"><i class="fa fa-upload mr-2"></i>Import</a>
                    <a class="btn btn-app btn-sm btn-primary" 
                        href="{{ route('admin.lembaga_buddha.create' , $jenisLembaga) }}"><i class="fa fa-plus mr-2"></i>Tambah</a>
                </div>
            </x-slot>

            <x-table id="dataTable">
                <x-slot name="thead">
                    <th width="5%">#</th>
                    <th>No Registrasi</th>
                    <th>Nama</th>
                    <th>Provinsi</th>
                    <th>Kabupaten</th>
                    <th>Ketua</th>
                    <th>Tahun Berdiri</th>
                    <th>Alamat</th>
                    <th>Tgl Penerbitan</th>
                    <th>Bulan</th>
                    <th>Tahun</th>
                    <th>Status</th>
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
            url: '{{ route('admin.lembaga_buddha.data', $jenisLembaga) }}',
            data: function (d) {

            }
        },
        columns: [
            {data: 'DT_RowIndex', searchable: false, sortable: false},
            {data: 'no_registrasi'},
            {data: 'nama_lembaga'},
            {data: 'nama_provinsi'},
            {data: 'nama_kabupaten'},
            {data: 'ketua'},
            {data: 'tahun_berdiri'},
            {data: 'alamat'},
            {data: 'tgl_penerbitan'},
            {data: 'bulan'},
            {data: 'tahun'},
            {data: 'status'},
            {data: 'status_badan_hukum'},
            {data: 'aksi', className: 'text-center', searchable: false, sortable: false},
        ]    
    });
</script>
@endpush