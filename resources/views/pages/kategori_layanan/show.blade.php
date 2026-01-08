@extends('layouts.admin')

@section('title', 'Menu Publik Mobile')

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item"><a href="{{ route('admin.kategori-layanan.index') }}">Kategori Layanan</a></li>
    <li class="breadcrumb-item active" aria-current="page">Detail "<b>{{ $data->name }}</b>"</li>
@endsection

@section('content')
    @include('pages.menu_publik_mobile.sort')

    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-slot name="header">
                    <div class="card-title">Data Menu Publik Mobile</div>
                    <div class="ml-auto">
                        <button type="button" class="btn btn-app btn-sm btn-cyan" data-toggle="modal"
                            data-target="#sequence-menu-publik-mobile-modal">
                            <i class="fa fa-reorder mr-2"></i>Urutan
                        </button>
                        <a href="{{ route('admin.menu-publik.create', ['kategori_layanan_id' => $data->id]) }}"
                            type="button" class="btn btn-app btn-sm btn-primary">
                            <i class="fa fa-plus mr-2"></i>Tambah Menu
                        </a>
                    </div>
                </x-slot>

                <x-table id="dataTable">
                    <x-slot name="thead">
                        <th width="5%">#</th>
                        <th width="10%">Ikon</th>
                        <th>Judul</th>
                        <th width="10%">Menu Induk</th>
                        <th width="10%">Nomor Urut</th>
                        <th width="10%">Link</th>
                        <th width="10%">Status Publikasi</th>
                        <th width="10%">Dibuat Pada</th>
                        <th width="10%">Diperbarui Pada</th>
                        <th width="10%">Aksi</th>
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
        $(document).ready(function() {
            let table = $('#dataTable').DataTable({
                processing: true,
                autoWidth: false,
                serverside: true,
                ajax: {
                    url: "{{ route('datatable-list.menu-layanan') }}",
                    data: {
                        kategori_layanan_id: "{{ $data->id }}"
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        searchable: false,
                        sortable: false
                    },
                    {
                        data: 'icon',
                        className: 'text-center',
                        searchable: false,
                        sortable: false
                    },
                    {
                        data: 'title'
                    },
                    {
                        data: 'parent_id'
                    },
                    {
                        data: 'nomor_urutan',
                        className: 'text-center',
                        searchable: false,
                        sortable: false
                    },
                    {
                        data: 'link',
                        className: 'text-center'
                    },
                    {
                        data: 'status_publish',
                        className: 'text-center'
                    },
                    {
                        data: 'created_at',
                    },
                    {
                        data: 'updated_at',
                    },
                    {
                        data: 'actions',
                        className: 'text-center',
                        searchable: false,
                        sortable: false
                    },
                ],
                order: [2, 'asc']
            });

            table.on('click', '.btn-destroy', function(e) {
                e.preventDefault();

                let id = $(this).data('id')
                swal.fire({
                    title: 'Apa anda yakin?',
                    text: 'Data yang dihapus tidak bisa dikembalikan! Apabila ada sub menu di dalam menu, maka sub menu akan terhapus!',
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
                            url: "{{ route('admin.menu-publik.destroy', '') }}/" + id,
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
                                // location.reload()
                            },
                        });
                    }
                });
            });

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

            $('.dd').on('change', function() {
                var t = $(this);
                var serializedData = $(t).nestable('serialize');

                $.ajax({
                    type: "POST",
                    dataType: "json",
                    url: "{{ route('admin.menu-publik.sort') }}",
                    data: {
                        sequence: serializedData
                    }
                });

                table.ajax.reload();
            });

        });

        $('#sequence-menu-publik-mobile-modal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var parentId = button.data('parent-id');
            var modal = $(this);
            $.ajax({
                type: 'GET',
                url: "{{ route('sort.menu_publik') }}",
                dataType: 'json',
                data: {
                    parent_id: parentId,
                    kategori_layanan_id: "{{ $data->id }}",
                },
                success: function(response) {
                    if (response.status == true) {
                        modal.find('.dd-list').append(response.data);
                    } else {
                        modal.find('.dd-list').append(response.message);
                    }
                },
            });
        });

        $('#sequence-menu-publik-mobile-modal').on('hidden.bs.modal', function(e) {
            var modal = $(this);
            modal.find('.dd-list').empty();
        });
    </script>
@endpush
