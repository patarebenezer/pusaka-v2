@extends('layouts.admin')

@section('title', 'Tempat Ibadah')
@section('expand_keagamaan', 'is-expanded')
@section('open_keagamaan', 'open')
@section('expand_agama', 'is-expanded')
@section('open_agama', 'open')
@section('expand_informasi', 'is-expanded')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">Tempat Ibadah</li>
@endsection

@section('content')
    <div class="alert alert-info" role="alert"><button type="button" class="close" data-dismiss="alert"
            aria-hidden="true">×</button>Untuk Tempat Ibadah Islam (Masjid) data ditarik dari API SIMAS.</div>
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <div class="form-group">
                    <label class="form-label" for="provinsi_id">Pilih Provinsi</label>
                    <select class="form-control select2" name="provinsi_id" id="provinsi_id">
                        <option>Semua Provinsi</option>
                        @foreach ($listProvinsi as $key => $item)
                            <option value="{{ $key }}">{{ $item }}</option>
                        @endforeach
                    </select>
                </div>
            </x-card>
            <x-card>
                <x-slot name="header">
                    <div class="card-title">Data Tempat Ibadah</div>
                    <div class="ml-auto">
                        <a class="btn btn-app btn-sm btn-primary"
                            href="{{ asset('template/Import_-_Tempat_Ibadah.xlsx') }}"><i
                                class="fa fa-download mr-2"></i>Template Import</a>
                        <a class="btn btn-app btn-sm btn-primary" href="{{ route('admin.tempat_ibadah.import') }}"><i
                                class="fa fa-upload mr-2"></i>Import</a>
                        <a class="btn btn-app btn-sm btn-primary" href="{{ route('admin.tempat_ibadah.create') }}"><i
                                class="fa fa-plus mr-2"></i>Tambah</a>
                    </div>
                </x-slot>

                <x-table id="dataTable">
                    <x-slot name="thead">
                        <th width="5%">#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>No. Telepon</th>
                        <th>Provinsi</th>
                        <th>Kabupaten</th>
                        <th>Alamat</th>
                        <th>Kode Pos</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </x-slot>
                </x-table>
            </x-card>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            var table = $('#dataTable').DataTable({
                processing: true,
                autoWidth: false,
                bServerSide: true,
                ajax: {
                    type: 'GET',
                    url: "{{ route('datatable-list.tempat-ibadah') }}",
                },
                columns: [{
                        data: 'DT_RowIndex',
                        searchable: false,
                        sortable: false
                    },
                    {
                        data: 'nama_tempat_ibadah'
                    },
                    {
                        data: 'email'
                    },
                    {
                        data: 'telepon'
                    },
                    {
                        data: 'nama_provinsi'
                    },
                    {
                        data: 'nama_kabupaten'
                    },
                    {
                        data: 'alamat'
                    },
                    {
                        data: 'kode_pos'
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
                        data: 'aksi'
                    }
                ]
            });
            
            $('#provinsi_id').on('change', function() {
                table.ajax.url("{{ route('datatable-list.tempat-ibadah') }}?provinsi_id=" + $(this).find(":selected")
                    .val()).load()
            });
        });

    </script>
@endpush
