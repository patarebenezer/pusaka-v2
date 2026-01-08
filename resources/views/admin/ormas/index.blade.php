@extends('layouts.admin')

@section('title', 'Ormas')
@section('expand_keagamaan', 'is-expanded')
@section('open_keagamaan', 'open')
@section('expand_agama', 'is-expanded')
@section('open_agama', 'open')
@section('expand_informasi', 'is-expanded')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">Ormas</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-slot name="header">
                    <div class="card-title">Data Ormas</div>
                    <div class="ml-auto">
                        <a class="btn btn-app btn-sm btn-primary" href="{{ asset('template/Import_-_Ormas.xlsx') }}"><i
                                class="fa fa-download mr-2"></i>Template Import</a>
                        <a class="btn btn-app btn-sm btn-primary" href="{{ route('admin.ormas.import') }}"><i
                                class="fa fa-upload mr-2"></i>Import</a>
                        <a class="btn btn-app btn-sm btn-primary" href="{{ route('admin.ormas.create') }}"><i
                                class="fa fa-plus mr-2"></i>Tambah</a>
                    </div>
                </x-slot>

                <x-table id="dataTable">
                    <x-slot name="thead">
                        <th width="5%">#</th>
                        <th>Agama</th>
                        <th>Jenis Ormas</th>
                        <th>Nama Ormas</th>
                        <th>Alamat</th>
                        <th>Kode Pos</th>
                        <th>Telepon</th>
                        <th>Fax</th>
                        <th>Email</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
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
            bServerSide: true,
            ajax: {
                url: "{{ route('datatable-list.ormas') }}"
            },
            columns: [{
                    data: 'DT_RowIndex',
                    searchable: false,
                    sortable: false
                },
                {
                    data: 'agama_id'
                },
                {
                    data: 'jenis_ormas_id'
                },
                {
                    data: 'nama_ormas'
                },
                {
                    data: 'alamat'
                },
                {
                    data: 'kode_pos'
                },
                {
                    data: 'telepon'
                },
                {
                    data: 'fax'
                },
                {
                    data: 'email'
                },
                {
                    data: 'latitude'
                },
                {
                    data: 'longitude'
                },
                {
                    data: 'status_publish'
                },
                {
                    data: 'aksi',
                    className: 'text-center',
                    searchable: false,
                    sortable: false
                },
            ]
        });
    </script>
@endpush
