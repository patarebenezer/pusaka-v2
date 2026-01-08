@extends('layouts.admin')

@section('title', 'Video Kerohanian')
@section('expand_keagamaan', 'is-expanded')
@section('open_keagamaan', 'open')
@section('expand_agama', 'is-expanded')
@section('open_agama', 'open')
@section('expand_informasi', 'is-expanded')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">Video Kerohanian</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-slot name="header">
                    <div class="card-title">Data Video Kerohanian</div>
                    <div class="ml-auto">
                        <a class="btn btn-app btn-sm btn-primary"
                            href="{{ asset('template/Import_-_Video_Kerohanian.xlsx') }}"><i
                                class="fa fa-download mr-2"></i>Template Import</a>
                        <a class="btn btn-app btn-sm btn-primary" href="{{ route('admin.video_kerohanian.import') }}"><i
                                class="fa fa-upload mr-2"></i>Import</a>
                        <a class="btn btn-app btn-sm btn-primary" href="{{ route('admin.video_kerohanian.create') }}"><i
                                class="fa fa-plus mr-2"></i>Tambah</a>
                    </div>
                </x-slot>

                <x-table id="dataTable">
                    <x-slot name="thead">
                        <th width="5%">#</th>
                        <th>Agama</th>
                        <th>Judul</th>
                        <th width="10%">Video</th>
                        <th width="10%">Thumbnail</th>
                        <th width="10%">Status</th>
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
                url: "{{ route('datatable-list.video-kerohanian') }}"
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
                    data: 'judul'
                },
                {
                    data: 'video_url',
                    className: 'text-center',
                    searchable: false,
                    sortable: false
                },
                {
                    data: 'path_thumbnail',
                    className: 'text-center',
                    searchable: false,
                    sortable: false
                },
                {
                    data: 'status_publish',
                    className: 'text-center'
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
