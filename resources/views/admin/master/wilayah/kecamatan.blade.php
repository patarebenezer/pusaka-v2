@extends('layouts.admin')

@section('title', 'Kecamatan')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Data Master</li>
    <li class="breadcrumb-item">Wilayah</li>
    <li class="breadcrumb-item active" aria-current="page">Kecamatan</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-table id="dataTable">
                    <x-slot name="thead">
                        <th style="width: 5%">#</th>
                        <th style="width: 50%">Nama Kecamatan</th>
                        <th style="width: 45%">Nama Kabupaten</th>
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
                url: "{{ route('datatable-list.district') }}"
            },
            columns: [{
                    data: 'DT_RowIndex',
                    searchable: false,
                    sortable: false
                },
                {
                    data: 'nama_kecamatan'
                },
                {
                    data: 'kabupaten_id'
                },
            ]
        });
    </script>
@endpush
