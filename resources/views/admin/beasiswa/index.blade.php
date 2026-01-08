@extends('layouts.admin')

@section('title', ucwords($request->jenis))
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">{{ucwords($request->jenis)}}</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data {{ucwords($request->jenis)}} </div>
                <div class="ml-auto">
                    <a class="btn btn-app btn-sm btn-primary" 
                    href="{{ asset('template/Import_-_Bantuan.xlsx') }}"><i class="fa fa-download mr-2"></i>Template Import</a>
                    <a class="btn btn-app btn-sm btn-primary" 
                        href="{{ route('admin.bantuan.import') }}?jenis={{$request->jenis}}"><i class="fa fa-upload mr-2"></i>Import</a>
                    <a class="btn btn-app btn-sm btn-primary" 
                        href="{{ route('admin.bantuan.create') }}?jenis={{$request->jenis}}"><i class="fa fa-plus mr-2"></i>Tambah</a>
                    <button class="btn btn-app btn-sm btn-success" id="btn-publish"><i class="fa fa-caret-square-o-up mr-2"></i>Publish</button>
                    <button class="btn btn-app btn-sm btn-danger" id="btn-unpublish"><i class="fa fa-caret-square-o-down mr-2"></i>Unpublish</button>
                </div>
            </x-slot>

            <x-table id="dataTable">
                <x-slot name="thead">
                    <th width="5%">#</th>
                    <th width="5%"><input id="selector-all"  type="checkbox"/></th>
                    <th>Satker</th>
                    <th>Penyelenggara</th>
                    <th>Agama</th>
                    @if($request->jenis=='bantuan')<th>Tipe {{ucwords($request->jenis)}}</th>@endif
                    <th>Nama Bantuan</th>
                    <th>Target Penerimaan</th>
                    <th>Tanggal Pembukaan</th>
                    <th>Tanggal Penutupan</th> 
                    <th>Kuota Penerimaan</th> 
                    <th>Link Pendaftaran</th>
                    <th>Status Publish</th>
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
        bServerSide: true,
        ajax: {
            url: '{{ route('admin.bantuan.data') }}?jenis={{$request->jenis}}',
            data: function (d) {
                
            }
        },
        columns: [
            {data: 'DT_RowIndex', searchable: false, sortable: false},
            {data: 'checkbox', searchable: false, sortable: false},
            {data: 'satker'},
            {data: 'penyelengara'},
            {data: 'agama'},
            @if($request->jenis=='bantuan'){data: 'type'},@endif
            {data: 'nama_bantuan'},
            {data: 'target_penerima_bantuan'},
            {data: 'tanggal_pembukaan'},
            {data: 'tanggal_penutupan'},
            {data: 'kuota_penerima'},
            {data: 'link_pendaftaran'},
            {data: 'publish'},
            {data: 'aksi', className: 'text-center', searchable: false, sortable: false},
        ]    
    });


    $('#selector-all').on('change', function(e) {
        // alert($('.selector').length);
        if(e.target.checked){
            $('.selector').prop('checked', true);
        }else{
            $('.selector').prop('checked', false);
        }
    });

    $('#btn-publish').on('click', function(e) {
        if($('input[name="selector[]"]:checked').length>0){
            if (confirm('Yakin Publish '+$('input[name="selector[]"]:checked').length+' data ini?')) {
                var data = { 'selector[]' : []};
                $("input[name='selector[]']:checked").each(function() {
                    data['selector[]'].push($(this).val());
                });
                $.post('{{route('admin.bantuan.selectedPublish')}}', data)
                .done(response => {
                    showAlert(response.message, 'success');
                    table.ajax.reload();
                })
                .fail(errors => {
                    showAlert(errors.responseJSON.message, 'danger');
                    return;
                });
            }
        }else{
            alert("Anda belum memilih data bantuan , pilih dengan checklist.");
        }
        
    });


    $('#btn-unpublish').on('click', function(e) {
        if($('input[name="selector[]"]:checked').length>0){
            if (confirm('Yakin Unpublish '+$('input[name="selector[]"]:checked').length+' data ini?')) {
                var data = { 'selector[]' : []};
                $("input[name='selector[]']:checked").each(function() {
                    data['selector[]'].push($(this).val());
                });
                $.post('{{route('admin.bantuan.selectedUnPublish')}}', data)
                .done(response => {
                    showAlert(response.message, 'success');
                    table.ajax.reload();
                })
                .fail(errors => {
                    showAlert(errors.responseJSON.message, 'danger');
                    return;
                });
            }
        }else{
            alert("Anda belum memilih data bantuan , pilih dengan checklist.");
        }
        
    });
    
</script>
@endpush