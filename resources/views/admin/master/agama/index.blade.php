@extends('layouts.admin')

@section('title', 'Agama')

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">Agama</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-slot name="header">
                    <div class="card-title">Data Agama</div>
                    <div class="ml-auto">
                        <a class="btn btn-app btn-sm btn-primary" href="{{ route('admin.master.agama.create') }}">
                            <i class="fa fa-plus mr-2"></i>Tambah
                        </a>
                    </div>
                </x-slot>

                <x-table id="dataTable">
                    <x-slot name="thead">
                        <th style="width: 5%">#</th>
                        <th style="width: 65%">Nama Agama</th>
                        <th style="width: 20%">Status</th>
                        <th style="width: 10%">Aksi</th>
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
            serverside: true,
            ajax: "{{ route('datatable-list.religion') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    searchable: false,
                    sortable: false
                },
                {
                    data: 'nama_agama'
                },
                {
                    data: 'status_publish'
                },
                {
                    data: 'actions',
                    className: 'text-center',
                    searchable: false,
                    sortable: false
                },
            ]
        });
    </script>
@endpush
