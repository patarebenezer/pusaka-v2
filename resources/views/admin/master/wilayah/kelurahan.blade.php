@extends('layouts.admin')

@section('title', 'Kelurahan')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Data Master</li>
    <li class="breadcrumb-item">Wilayah</li>
    <li class="breadcrumb-item active" aria-current="page">Kelurahan</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-table id="dataTable">
                    <x-slot name="thead">
                        <th style="width: 5%">#</th>
                        <th style="width: 50%">Nama Kelurahan</th>
                        <th style="width: 45%">Nama Kecamatan</th>
                    </x-slot>
                </x-table>
            </x-card>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            let table = $('#dataTable').DataTable({
                processing: true,
                serverside: true,
                ajax: "{{ route('datatable-list.village') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        searchable: false,
                        sortable: false
                    },
                    {
                        data: 'nama_kelurahan'
                    },
                    {
                        data: 'kecamatan_id'
                    },
                ]
            });
        });
    </script>
@endpush
