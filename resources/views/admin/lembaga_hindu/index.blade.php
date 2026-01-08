@extends('layouts.admin')

@section('title', $jenis)
@section('breadcrumb')
    @parent
    @parent
    <li class="breadcrumb-item">Lembaga Hindu</li>
    <li class="breadcrumb-item active" aria-current="page">{{ $jenis }}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data {{$jenis}}</div>
                <div class="ml-auto">
                    <a class="btn btn-app btn-sm btn-primary" 
                    href="{{ asset('template/Import_-_Lembaga_Hindu.xlsx') }}"><i class="fa fa-download mr-2"></i>Template Import</a>
                    <a class="btn btn-app btn-sm btn-primary" 
                        href="{{ route('admin.lembaga_hindu.import', $jenis) }}"><i class="fa fa-upload mr-2"></i>Import</a>
                    <a class="btn btn-app btn-sm btn-primary" 
                        href="{{ route('admin.lembaga_hindu.create' , $jenis) }}"><i class="fa fa-plus mr-2"></i>Tambah</a>
                </div>
            </x-slot>

            <x-table id="dataTable">
                <x-slot name="thead">
                    <th width="5%">#</th>
					<th>Nama Lembaga</th>
                    <th>Provinsi</th>
					<th>Kabupaten</th>
					<th>Alamat</th>
                    <th>Aksi</th>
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
            url: '{{ route('admin.lembaga_hindu.data', $jenis) }}?jenis={{$jenis}}',
            data: function (d) {}
        },
        columns: [
            {data: 'DT_RowIndex', searchable: false, sortable: false},
            {data: 'nama_lembaga'},
            {data: 'nama_provinsi'},
            {data: 'nama_kabupaten'},
            {data: 'alamat'},
            {data: 'aksi'}
        ]    
    });

</script>
@endpush