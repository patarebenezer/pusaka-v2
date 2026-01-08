@extends('layouts.satker')

@section('title', 'Kategori Layanan')

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Kategori Layanan</li>
@endsection

@section('content')
    @include('pages.kategori_layanan.create')
    @include('pages.kategori_layanan.edit')
    @include('pages.kategori_layanan.sort')

    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-slot name="header">
                    <div class="card-title">Data Kategori Layanan</div>
                    <div class="ml-auto">
                        <button type="button" class="btn btn-app btn-sm btn-cyan" data-toggle="modal"
                            data-target="#sequence-kategori-layanan-modal">
                            <i class="fa fa-reorder mr-2"></i>Urutan
                        </button>
                        <button type="button" class="btn btn-app btn-sm btn-primary" data-toggle="modal"
                            data-target="#create-kategori-layanan-modal">
                            <i class="fa fa-plus mr-2"></i>Tambah
                        </button>
                    </div>
                </x-slot>

                <x-table id="dataTable">
                    <x-slot name="thead">
                        <th width="10%" class="font-weight-semibold">Urutan</th>
                        <th width="20%" class="font-weight-semibold">Nama Kategori Layanan</th>
                        <th width="10%" class="font-weight-semibold">Jumlah Menu</th>
                        <th width="10%" class="font-weight-semibold">Status</th>
                        <th width="20%" class="font-weight-semibold">Dibuat Pada</th>
                        <th width="20%" class="font-weight-semibold">Diperbarui Pada</th>
                        <th width="10%" class="font-weight-bold">Aksi</th>
                    </x-slot>
                </x-table>
            </x-card>
        </div>
    </div>
@endsection

@push('css')
    <link rel="stylesheet" href="{{ asset('sparic/assets/css/nestable.css') }}">
@endpush

@push('scripts')
    <script src="{{ asset('sparic/assets/js/nestable.js') }}"></script>
    <script>
        let table = $('#dataTable').DataTable({
            processing: true,
            autoWidth: false,
            serverSide: true,
            ajax: {
                url: "{{ route('datatable-list.kategori-layanan') }}",
            },
            columns: [{
                    data: 'sequence',
                    name: 'sequence'
                },
                {
                    data: 'name',
                    name: 'name'
                },
                {
                    data: 'menu_publik_count',
                    name: 'menu_publik_count'
                },
                {
                    data: 'is_publish',
                    name: 'is_publish'
                },
                {
                    data: 'created_at',
                    name: 'created_at'
                },
                {
                    data: 'updated_at',
                    name: 'updated_at'
                },
                {
                    data: 'actions',
                    className: 'text-center',
                    searchable: false,
                    sortable: false
                }
            ],
            order: [0, 'asc']
        });

        table.on('click', '.btn-destroy', function(e) {
            e.preventDefault();

            let id = $(this).data('id')
            swal.fire({
                title: 'Apa anda yakin?',
                text: 'Data yang dihapus tidak bisa dikembalikan!',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, hapus',
                cancelButtonText: 'Batal',
                buttonsStyling: false,
                customClass: {
                    confirmButton: 'btn btn-danger',
                    cancelButton: 'btn btn-link'
                }
            }).then(function(result) {
                if (result.value) {
                    $.ajax({
                        type: "POST",
                        url: "{{ route('admin.kategori-layanan.destroy', '') }}/" + id,
                        data: {
                            _method: "DELETE",
                            _token: "{{ csrf_token() }}",
                        },
                        success: function(res) {
                            swal.fire({
                                title: 'Berhasil!',
                                text: res.message,
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            table.ajax.reload()
                        },
                        error: function(res) {
                            swal.fire({
                                title: 'Gagal!',
                                text: res.message,
                                icon: 'success',
                                timer: 1500,
                                showConfirmButton: false
                            });
                            location.reload()
                        },
                    });
                }
            });
        });

        $('#form-create-kategori-layanan').submit(function(e) {
            e.preventDefault();
            var form = $('#form-create-kategori-layanan');

            $.ajax({
                    method: 'POST',
                    dataType: 'json',
                    url: form.attr('action'),
                    data: form.serialize()
                })
                .done(function(response) {
                    form.find('.message').html(response.message);

                    if (response.status == true) {
                        location.reload(true);
                    }
                })
                .fail(function(response) {
                    if (response.status == 422) {
                        form.find('.message').html(response.responseJSON.message);
                    } else {
                        form.find('.message').html(
                            '<div class="alert alert-warning" role="alert">Ada yang salah, silahkan muat ulang laman ini</div>'
                        );
                    }
                });
        });

        $('#edit-modal-kategori-layanan').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var id = button.data('id');
            var modal = $(this);

            var url = "{{ route('admin.kategori-layanan.edit', ':id') }}";
            url = url.replace(':id', id)

            $.ajax({
                url: url,
                success: function(response) {
                    modal.find('.modal-body').empty();
                    if (response.status == true) {
                        modal.find('.modal-body').append(response.data);
                    } else {
                        modal.find('.modal-body').append(response.message);
                    }
                },
                dataType: 'json'
            });
        });

        $('#edit-modal-kategori-layanan').on('hidden.bs.modal', function(e) {
            var modal = $(this);
            modal.find('.modal-body').empty();
        });

        $('#btn-update-kategori-layanan').click(function(e) {
            e.preventDefault();
            var form = $('#form-edit-kategori-layanan');

            $.ajax({
                    method: 'POST',
                    dataType: 'json',
                    url: form.attr('action'),
                    data: form.serialize()
                })
                .done(function(response) {
                    form.find('.message').html(response.message);

                    if (response.status == true) {
                        location.reload(true);
                    }
                })
                .fail(function(response) {
                    if (response.status == 422) {
                        form.find('.message').html(response.responseJSON.message);
                    } else {
                        form.find('.message').html(
                            '<div class="alert alert-warning" role="alert">Ada yang salah, silahkan muat ulang laman ini</div>'
                        );
                    }
                });
        });

        $('#btn-cancel-update-kategori-layanan').click(function(e) {
            var form = $('#form-edit-kategori-layanan');
            form.find('.message').html('');
            form.trigger('reset');
        });

        $(document).ready(function() {
            var updateOutput = function(e) {
                var list = e.length ? e : $(e.target),
                    output = list.data('output');
                if (window.JSON) {
                    output.val(window.JSON.stringify(list.nestable('serialize'))); //, null, 2));
                } else {
                    output.val('JSON browser support required for this demo.');
                }
            };
            // activate Nestable for list 1
            $('#nestable').nestable({
                group: 1,
                maxDepth: 1,
            }).on('change', updateOutput);
            // output initial serialised data
            updateOutput($('#nestable').data('output', $('#nestable-output')));
        });

        $('#sequence-kategori-layanan-modal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var parentId = button.data('parent-id');
            var modal = $(this);
            $.ajax({
                type: 'GET',
                url: "{{ route('sort.kategori_layanan') }}",
                dataType: 'json',
                success: function(response) {
                    if (response.status == true) {
                        modal.find('.dd-list').append(response.data);
                    } else {
                        modal.find('.dd-list').append(response.message);
                    }
                },
            });
        });

        $('#sequence-kategori-layanan-modal').on('hidden.bs.modal', function(e) {
            var modal = $(this);
            modal.find('.dd-list').empty();
        });

        $('.dd').on('change', function() {
            var t = $(this);
            var serializedData = $(t).nestable('serialize');

            $.ajax({
                type: "POST",
                dataType: "json",
                url: "{{ route('admin.kategori-layanan.sort') }}",
                data: {
                    sequence: serializedData
                }
            });

            table.ajax.reload()
        });
    </script>
@endpush
