@extends('layouts.admin')

@section('title', 'Tokoh Agama')
@section('expand_keagamaan', 'is-expanded')
@section('open_keagamaan', 'open')
@section('expand_agama', 'is-expanded')
@section('open_agama', 'open')
@section('expand_informasi', 'is-expanded')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">Tokoh Agama</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-slot name="header">
                    <div class="card-title">Data Tokoh Agama</div>
                    <div class="ml-auto">
                        <a class="btn btn-app btn-sm btn-primary" href="{{ asset('template/Import_-_Tokoh_Agama.xlsx') }}"><i
                                class="fa fa-download mr-2"></i>Template Import</a>
                        <a class="btn btn-app btn-sm btn-primary" href="{{ route('admin.tokoh_agama.import') }}"><i
                                class="fa fa-upload mr-2"></i>Import</a>
                        <a class="btn btn-app btn-sm btn-primary" href="{{ route('admin.tokoh_agama.create') }}"><i
                                class="fa fa-plus mr-2"></i>Tambah</a>
                    </div>
                </x-slot>

                <x-table id="dataTable">
                    <x-slot name="thead">
                        <th width="5%">#</th>
                        <th>Agama</th>
                        <th>Jenis Tokoh Agama</th>
                        <th>Nama Tokoh Agama</th>
                        <th>Provinsi</th>
                        <th>Kabupaten</th>
                        <th>NIK</th>
                        <th>Jenis Kelamin</th>
                        <th>Tanggal Lahir</th>
                        <th>Alamat</th>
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
                url: "{{ route('datatable-list.tokoh-agama') }}"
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
                    data: 'jenis_tokoh_agama_id'
                },
                {
                    data: 'nama'
                },
                {
                    data: 'provinsi_id'
                },
                {
                    data: 'kabupaten_id'
                },
                {
                    data: 'nik',
                    render: function(data, type, row) {
                        return data ?? '-';
                    }
                },
                {
                    data: 'jenis_kelamin',
                    render: function(data, type, row) {
                        return data ?? '-';
                    }
                },
                {
                    data: 'tanggal_lahir',
                    render: function(data, type, row) {
                        return data ?? '-';
                    }
                },
                {
                    data: 'alamat',
                    render: function(data, type, row) {
                        return data ?? '-';
                    }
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
