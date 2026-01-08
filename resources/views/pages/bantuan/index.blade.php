@extends('layouts.satker')

@section('title', 'Bantuan')
@section('menu_bantuan', 'active')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Bantuan</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-slot name="header">
                    <div class="card-title">Data Bantuan </div>
                    <div class="ml-auto">
                        <a class="btn btn-app btn-sm btn-primary" href="{{ asset('template/bantuan/template_import_data_bantuan.xlsx') }}" download>
                            <i class="fa fa-download mr-2"></i>Template Import
                        </a>
                        <a class="btn btn-app btn-sm btn-primary" href="{{ route('bantuan.import') }}">
                            <i class="fa fa-upload mr-2"></i>Import
                        </a>
                        <a class="btn btn-app btn-sm btn-primary" href="{{ route('bantuan.create') }}">
                            <i class="fa fa-plus mr-2"></i>Tambah
                        </a>
                        <button class="btn btn-app btn-sm btn-success" id="btn-publish">
                            <i class="fa fa-caret-square-o-up mr-2"></i>Publish
                        </button>
                        <button class="btn btn-app btn-sm btn-danger" id="btn-unpublish">
                            <i class="fa fa-caret-square-o-down mr-2"></i>Unpublish
                        </button>
                    </div>
                </x-slot>

                <x-table id="dataTable">
                    <x-slot name="thead">
                        <th width="5%">#</th>
                        <th width="5%" class="text-center"><input id="selector-all" type="checkbox" /></th>
                        <th class="font-weight-semibold">Penyelenggara</th>
                        <th class="font-weight-semibold">Agama</th>
                        <th class="font-weight-semibold">Tipe Bantuan</th>
                        <th class="font-weight-semibold">Nama Bantuan</th>
                        <th class="font-weight-semibold">Target Penerima</th>
                        <th class="font-weight-semibold">Kuota Penerima</th>
                        <th class="font-weight-semibold">Tanggal Pembukaan</th>
                        <th class="font-weight-semibold">Tanggal Penutupan</th>
                        <th class="font-weight-semibold">URL Pendaftaran</th>
                        <th class="font-weight-semibold">Status Publish</th>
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
                url: "{{ route('datatable-list.bantuan') }}",
            },
            columns: [{
                    data: 'DT_RowIndex',
                    searchable: false,
                    sortable: false
                },
                {
                    data: 'checkbox',
                    searchable: false,
                    sortable: false
                },
                {
                    data: 'penyelenggara',
                    name: 'penyelenggara'
                },
                {
                    data: 'agama_id',
                    name: 'agama_id'
                },
                {
                    data: 'type',
                    name: 'type'
                },
                {
                    data: 'nama_bantuan',
                    name: 'nama_bantuan'
                },
                {
                    data: 'target_penerima_bantuan',
                    name: 'target_penerima_bantuan'
                },
                {
                    data: 'kuota_penerima',
                    name: 'kuota_penerima'
                },
                {
                    data: 'tanggal_pembukaan',
                    name: 'tanggal_pembukaan',
                    searchable: false,
                },
                {
                    data: 'tanggal_penutupan',
                    name: 'tanggal_penutupan',
                    searchable: false,
                },
                {
                    data: 'url',
                    name: 'url',
                    searchable: false,
                    sortable: false
                },
                {
                    data: 'status',
                    name: 'status',
                    searchable: false,
                    sortable: false
                },
                {
                    data: 'actions',
                    className: 'text-center',
                    searchable: false,
                    sortable: false
                }
            ],
            responsive: {
                details: {
                    type: 'column',
                    target: 'tr'
                }
            },
            columnDefs: [{
                className: 'control',
                orderable: false,
                targets: 0
            }],
            order: [0, 'asc']
        });


        $('#selector-all').on('change', function(e) {
            // alert($('.selector').length);
            if (e.target.checked) {
                $('.selector').prop('checked', true);
            } else {
                $('.selector').prop('checked', false);
            }
        });

        $('#btn-publish').on('click', function(e) {
            if ($('input[name="selector[]"]:checked').length > 0) {
                if (confirm('Yakin Publish ' + $('input[name="selector[]"]:checked').length + ' data ini?')) {
                    var data = {
                        'selector[]': []
                    };
                    $("input[name='selector[]']:checked").each(function() {
                        data['selector[]'].push($(this).val());
                    });
                    $.post("{{ route('bantuan.published') }}", data)
                        .done(response => {
                            showAlert(response.message, 'success');
                            table.ajax.reload();
                        })
                        .fail(errors => {
                            showAlert(errors.responseJSON.message, 'danger');
                            return;
                        });
                }
            } else {
                alert("Anda belum memilih data bantuan , pilih dengan checklist.");
            }

        });


        $('#btn-unpublish').on('click', function(e) {
            if ($('input[name="selector[]"]:checked').length > 0) {
                if (confirm('Yakin Unpublish ' + $('input[name="selector[]"]:checked').length + ' data ini?')) {
                    var data = {
                        'selector[]': []
                    };
                    $("input[name='selector[]']:checked").each(function() {
                        data['selector[]'].push($(this).val());
                    });
                    $.post("{{ route('bantuan.unpublished') }}", data)
                        .done(response => {
                            showAlert(response.message, 'success');
                            table.ajax.reload();
                        })
                        .fail(errors => {
                            showAlert(errors.responseJSON.message, 'danger');
                            return;
                        });
                }
            } else {
                alert("Anda belum memilih data bantuan , pilih dengan checklist.");
            }

        });
    </script>
@endpush
