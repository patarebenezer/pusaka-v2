@extends('layouts.satker')

@section('title', 'Rekap Bantuan')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item"><a href="{{route('satker.bantuan.index')}}?jenis={{$bantuan->jenis}}">Bantuan</a></li>
    <li class="breadcrumb-item">Rekap Bantuan</li>
@endsection

@section('content')

<div class="row">
    <div class="col-md-12 col-lg-12">
    <x-card>
            <x-slot name="header">
                <div class="card-title">Data Bantuan</div>
                <div class="ml-auto">
                    <a class="btn btn-app btn-sm btn-primary" 
                        href="{{ route('satker.bantuan.edit', [$bantuan->id]) }}?jenis={{$bantuan->jenis}}"><i class="fa fa-edit mr-2"></i>Ubah</a>
                </div>
            </x-slot>
            <div>
                <table style="width:100%;" border='1'>
                    <tr>
                        <td style="padding:10px;"><b>Nama Bantuan</b></td>
                        <td style="padding:10px;">: {{$bantuan->nama_bantuan}}</td>
                    </tr>
                    <tr>
                        <td style="padding:10px;"><b>Tahun</b></td>
                        <td style="padding:10px;">: {{$bantuan->tahun}}</td>
                    </tr>
                    <tr>
                        <td style="padding:10px;"><b>Target Penerima Bantuan</b></td>
                        <td style="padding:10px;">: {{$bantuan->target_penerima_bantuan}}</td>
                    </tr>
                    <tr>
                        <td style="padding:10px;"><b>Tipe Bantuan</b></td>
                        <td style="padding:10px;">: {{ucwords($bantuan->type)}}</td>
                    </tr>
                    <tr>
                        <td style="padding:10px;"><b>Agama</b></td>
                        <td style="padding:10px;">: {{$bantuan->agama->nama_agama}}</td>
                    </tr>
                    <tr>
                        <td style="padding:10px;"><b>Aksi</b></td>
                        <td style="padding:10px;">
                            <button class="btn btn-app btn-sm btn-success" id="btn-publish-all"><i class="fa fa-caret-square-o-up mr-2"></i>Publish Semua Rekap</button>
                            <button class="btn btn-app btn-sm btn-danger" id="btn-unpublish-all"><i class="fa fa-caret-square-o-down mr-2"></i>Unpublish Semua Rekap</button>
                        </td>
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
                    href="{{ asset('template/Import_-_Rekap_Bantuan.xlsx') }}"><i class="fa fa-download mr-2"></i>Template Import</a>
                    <a class="btn btn-app btn-sm btn-primary" 
                        href="{{ route('satker.rekapBantuan.import',[$bantuan->id]) }}"><i class="fa fa-upload mr-2"></i>Import</a>
                    <a class="btn btn-app btn-sm btn-primary" 
                        href="{{ route('satker.rekapBantuan.create',[$bantuan->id]) }}"><i class="fa fa-plus mr-2"></i>Tambah</a>
                    <button class="btn btn-app btn-sm btn-success" id="btn-publish"><i class="fa fa-caret-square-o-up mr-2"></i>Publish</button>
                    <button class="btn btn-app btn-sm btn-danger" id="btn-unpublish"><i class="fa fa-caret-square-o-down mr-2"></i>Unpublish</button>
                </div>
            </x-slot>

            <x-table id="dataTable">
                <x-slot name="thead">
                    <th width="5%">#</th>
                    <th width="5%"><input id="selector-all"  type="checkbox"/></th>
                    <th>Id Lembaga</th>
                    <th>Nama Lembaga</th>
                    <th>Alamat</th>
                    <th>Total Bantuan</th> 
                    <th>Provinsi</th>
                    <th>Kabupaten</th>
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
            url: '{{ route('satker.rekapBantuan.data') }}?bantuan_id={{$bantuanId}}',
            data: function (d) {

            }
        },
        columns: [
            {data: 'DT_RowIndex', searchable: false, sortable: false},
            {data: 'checkbox', searchable: false, sortable: false},
            {data: 'id_lembaga'},
            {data: 'nama_lembaga'},
            {data: 'alamat'},
            {data: 'total_bantuan'},
            {data: 'provinsi'},
            {data: 'kabupaten'},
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
                $.post('{{route('satker.rekapBantuan.selectedPublish')}}', data)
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
                $.post('{{route('satker.rekapBantuan.selectedUnPublish')}}', data)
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


    $('#btn-unpublish-all').on('click', function(e) {
        if (confirm('Yakin ingin unpublish seluruh data rekap bantuan : {{$bantuan->nama_bantuan}} ini?')) {
                
                $.post('{{route('satker.rekapBantuan.setAllPublish')}}', {
                    bantuan_id : '{{$bantuan->id}}',
                    status_publish : 0
                })
                .done(response => {
                    showAlert(response.message, 'success');
                    table.ajax.reload();
                })
                .fail(errors => {
                    showAlert(errors.responseJSON.message, 'danger');
                    return;
                });
        }
    });


    $('#btn-publish-all').on('click', function(e) {
        if (confirm('Yakin ingin publish seluruh data rekap bantuan : {{$bantuan->nama_bantuan}} ini?')) {
                
                $.post('{{route('satker.rekapBantuan.setAllPublish')}}', {
                    bantuan_id : '{{$bantuan->id}}',
                    status_publish : 1
                })
                .done(response => {
                    showAlert(response.message, 'success');
                    table.ajax.reload();
                })
                .fail(errors => {
                    showAlert(errors.responseJSON.message, 'danger');
                    return;
                });
        }
    });

</script>
@endpush