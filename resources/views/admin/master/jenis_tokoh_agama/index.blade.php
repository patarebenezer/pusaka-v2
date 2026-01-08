@extends('layouts.admin')

@section('title', 'Jenis Tokoh Agama')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">
        Jenis Tokoh Agama
    </li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-slot name="header">
                    <div class="card-title">Data Jenis Tokoh Agama</div>
                    <div class="ml-auto">
                        <a href="{{ route('admin.master.jenis_tokoh_agama.create') }}" class="btn btn-app btn-sm btn-primary">
                            <i class="fa fa-plus mr-2"></i>Tambah
                        </a>
                    </div>
                </x-slot>

                <x-table id="dataTable">
                    <x-slot name="thead">
                        <th style="width: 5%">#</th>
                        <th style="width: 45%">Agama</th>
                        <th style="width: 40%">Jenis Tokoh Agama</th>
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
            ajax: {
                url: "{{ route('datatable-list.type_religious_figure') }}"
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
                    data: 'jenis_tokoh_agama'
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
