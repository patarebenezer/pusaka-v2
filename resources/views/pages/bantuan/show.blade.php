@extends('layouts.satker')

@section('title', 'Rekap Bantuan')
@section('menu_bantuan', 'active')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item"><a href="{{ route('bantuan.index') }}">Bantuan</a></li>
    <li class="breadcrumb-item">Rekap Bantuan</li>
@endsection

@section('content')

    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-slot name="header">
                    <div class="card-title">Data Bantuan</div>
                    <div class="ml-auto">
                        <a class="btn btn-app btn-sm btn-primary" href="{{ route('bantuan.edit', ['id' => $data->id]) }}">
                            <i class="fa fa-edit mr-2"></i>Ubah
                        </a>
                    </div>
                </x-slot>
                <div>
                    <table class="table table-borderless">
                        <tr>
                            <td><b>Nama Bantuan</b></td>
                            <td width="80%">: {{ $data->nama_bantuan }}</td>
                        </tr>
                        <tr>
                            <td><b>Tahun</b></td>
                            <td width="80%">: {{ $data->tahun }}</td>
                        </tr>
                        <tr>
                            <td><b>Target Penerima Bantuan</b></td>
                            <td width="80%">: {{ $data->target_penerima_bantuan }}</td>
                        </tr>
                        <tr>
                            <td><b>Tipe Bantuan</b></td>
                            <td width="80%">: {{ ucwords($data->type) }}</td>
                        </tr>
                        <tr>
                            <td><b>Agama</b></td>
                            <td width="80%">: {{ $data->agama->nama_agama }}</td>
                        </tr>
                    </table>
                </div>
            </x-card>
        </div>
        <div class="col-md-12 col-lg-12">
            <x-card>

                <x-slot name="header">
                    <div class="card-title">Data Rekap Bantuan</div>
                    <div class="ml-auto">
                        <a class="btn btn-app btn-sm btn-primary"
                            href="{{ asset('template/Import_-_Rekap_Bantuan.xlsx') }}">
                            <i class="fa fa-download mr-2"></i>Template Import
                        </a>
                        <a class="btn btn-app btn-sm btn-primary"
                            href="{{ route('bantuan.rekap.import', ['bantuan_id' => $data->id]) }}">
                            <i class="fa fa-upload mr-2"></i>Import
                        </a>
                        <a class="btn btn-app btn-sm btn-primary"
                            href="{{ route('bantuan.rekap.create', ['bantuan_id' => $data->id]) }}"><i
                                class="fa fa-plus mr-2"></i>Tambah</a>
                        <button class="btn btn-app btn-sm btn-success" id="btn-publish"><i
                                class="fa fa-caret-square-o-up mr-2"></i>Publish</button>
                        <button class="btn btn-app btn-sm btn-danger" id="btn-unpublish"><i
                                class="fa fa-caret-square-o-down mr-2"></i>Unpublish</button>
                    </div>
                </x-slot>

                <x-table id="dataTable">
                    <x-slot name="thead">
                        <th class="font-weight-semibold" width="5%">#</th>
                        <th class="font-weight-semibold text-center" width="5%"><input id="selector-all"
                                type="checkbox" /></th>
                        <th class="font-weight-semibold">Id Lembaga</th>
                        <th class="font-weight-semibold">Nama Lembaga</th>
                        <th class="font-weight-semibold">Alamat</th>
                        <th class="font-weight-semibold">Total Bantuan</th>
                        <th class="font-weight-semibold">Provinsi</th>
                        <th class="font-weight-semibold">Kabupaten</th>
                        <th class="font-weight-semibold">Status Publish</th>
                        <th class="font-weight-semibold" width="10%">Aksi</th>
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
                url: "{{ route('datatable-list.rekap-bantuan') }}",
                type: "GET",
                data: {
                    bantuan_id: "{{ $data->id }}"
                }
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
                    data: 'id_lembaga',
                    name: 'id_lembaga'
                },
                {
                    data: 'nama_lembaga',
                    name: 'nama_lembaga'
                },
                {
                    data: 'alamat',
                    name: 'alamat'
                },
                {
                    data: 'jumlah_format',
                    name: 'jumlah_format',
                    sortable: false
                },
                {
                    data: 'provinsi_id',
                    name: 'provinsi_id'
                },
                {
                    data: 'kabupaten_id',
                    name: 'kabupaten_id'
                },
                {
                    data: 'status',
                    name: 'status'
                },
                {
                    data: 'actions',
                    className: 'text-center',
                    searchable: false,
                    sortable: false
                },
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
            order: [1, 'asc']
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
                    $.post("{{ route('bantuan.rekap.published') }}", data)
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
                    $.post("{{ route('bantuan.rekap.unpublished') }}", data)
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
