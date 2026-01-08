@extends('layouts.satker')

@section('title', 'Pelatihan')
@section('menu_pelatihan', 'active')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Pelatihan</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-slot name="header">
                    <div class="card-title">Data Pelatihan </div>
                    @if (auth()->user()->level == 'satker')
                    <div class="ml-auto">
                        <button class="btn btn-app btn-sm btn-success" id="btn-publish"><i class="fa fa-caret-square-o-up mr-2"></i>Publish</button>
                        <button class="btn btn-app btn-sm btn-danger" id="btn-unpublish"><i class="fa fa-caret-square-o-down mr-2"></i>Unpublish</button>
                    </div>
                    @endif
                </x-slot>

                <x-table id="dataTable">
                    <x-slot name="thead">
                        <th width="5%">#</th>
                        <th width="5%"><input id="selector-all"  type="checkbox"/></th>
                        <th class="font-weight-semibold">Penyelenggara</th>
                        <th class="font-weight-semibold">Nama Pelatihan</th>
                        <th class="font-weight-semibold">Target Penerima</th>
                        <th class="font-weight-semibold">Kuota Penerima</th>
                        <th class="font-weight-semibold">Tanggal Mulai Daftar</th>
                        <th class="font-weight-semibold">Tanggal Akhir Daftar</th>
                        <th class="font-weight-semibold">URL Pendaftaran</th>
                        <th class="font-weight-semibold">Status Publish</th>
                        <th class="font-weight-semibold">Aksi</th>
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
                url: "{{ route('datatable-list.pelatihan') }}",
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
                    data: 'nama_pelatihan',
                    name: 'nama_pelatihan'
                },
                {
                    data: 'target',
                    name: 'target'
                },
                {
                    data: 'kuota',
                    name: 'kuota'
                },
                {
                    data: 'tanggal_mulai_daftar',
                    name: 'tanggal_mulai_daftar',
                    searchable: false,
                },
                {
                    data: 'tanggal_akhir_daftar',
                    name: 'tanggal_akhir_daftar',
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
                    name: 'actions',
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
                    $.post("{{ route('pelatihan.published') }}", data)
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
                alert("Anda belum memilih data pelatihan , pilih dengan checklist.");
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
                    $.post("{{ route('pelatihan.unpublished') }}", data)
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
                alert("Anda belum memilih data pelatihan , pilih dengan checklist.");
            }

        });
    </script>
@endpush
