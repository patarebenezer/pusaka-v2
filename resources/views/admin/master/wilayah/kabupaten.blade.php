@extends('layouts.admin')

@section('title', 'Kabupaten')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Data Master</li>
    <li class="breadcrumb-item">Wilayah</li>
    <li class="breadcrumb-item active" aria-current="page">Kabupaten</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-table id="dataTable">
                    <x-slot name="thead">
                        <th style="width: 5%">#</th>
                        <th style="width: 50%">Nama Kabupaten</th>
                        <th style="width: 45%">Nama Provinsi</th>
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
                url: "{{ route('datatable-list.city') }}"
            },
            columns: [{
                    data: 'DT_RowIndex',
                    searchable: false,
                    sortable: false
                },
                {
                    data: 'nama_kabupaten'
                },
                {
                    data: 'provinsi_id'
                },
            ]
        });
    </script>
@endpush
