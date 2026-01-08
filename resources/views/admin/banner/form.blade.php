@extends('layouts.admin')

@section('title', 'Banner')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Banner</li>
    <li class="breadcrumb-item active" aria-current="page">{{ !empty($data) ? 'Ubah' : 'Tambah' }} Banner</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-12 col-lg-12">
            <x-card>
                <x-slot name="header">
                    <div class="card-title">Data Banner</div>
                </x-slot>

                <form action="{{ !empty($data) ? route('admin.banner.update', $data->id) : route('admin.banner.store') }}"
                    method="post" enctype="multipart/form-data">
                    @if (!empty($data))
                        @method('PUT')
                    @endif
                    @csrf

                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label for="title" class="form-label">Judul</label>
                                {{ Form::text('title', !empty($data) ? $data->title : null, ['class' => 'form-control ' . ($errors->has('title') ? 'is-invalid' : ''), 'placeholder' => 'Judul Banner']) }}
                                @error('title')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="path_banner" class="form-label">Thumbnail (File JPG, JPEG, PNG Maksimal 2MB)
                                </label>
                                @if (!empty($data) && $data->path_banner)
                                    <a class="badge badge-success mr-1 mb-2 mt-1"
                                        href="{{ config('do.url').$data->path_banner }}"><i
                                            class="fa fa-fw fa-eye mr-2"></i>Lihat</a></a>
                                @endif
                                {{ Form::file('path_banner', ['class' => 'form-control ' . ($errors->has('path_banner') ? 'is-invalid' : ''), 'placeholder' => 'Thumbnail']) }}
                                @error('path_banner')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="status_publish" class="form-label">Status</label>
                                {{ Form::select('status_publish', [1 => 'Publish', 0 => 'Unpublish'], !empty($data) ? $data->status_publish : null, ['class' => 'form-control ' . ($errors->has('status_publish') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Status']) }}
                                @error('status_publish')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div class="mb-3">
                                <label for="type_action" class="form-label">Tipe Action</label>
                                {{ Form::select('type_action', ['webview' => 'Link Webview', 'file' => 'File', 'video' => 'Video'], !empty($data) ? $data->type_action : null, ['id' => 'type_action', 'class' => 'form-control ' . ($errors->has('type_action') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Tipe Action']) }}
                                @error('type_action')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div id="display-link">
                                <label for="link" class="form-label">Link</label>
                                {{ Form::text('link', !empty($data) ? $data->link : null, ['class' => 'form-control ' . ($errors->has('link') ? 'is-invalid' : ''), 'placeholder' => 'Link']) }}
                                @error('link')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div id="display-file">
                                <div id="alert-path-file"></div>
                                <label for="path_file" class="form-label">Pilih File (File Maksimal 100MB)</label>
                                @if (!empty($data) && $data->path_file)
                                    <a class="badge badge-success mr-1 mb-2 mt-1"
                                        href="{{ config('do.url').$data->path_file }}"><i
                                            class="fa fa-fw fa-eye mr-2"></i>Lihat</a></a>
                                @endif
                                {{ Form::file('path_file', ['id' => 'path-file' ,'class' => 'form-control ' . ($errors->has('path_file') ? 'is-invalid' : ''), 'placeholder' => 'Pilih File']) }}
                                @error('link')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button id="btnSubmit" type="submit" class="btn btn-primary w-md">Simpan</button>
                    </div>
        </div>
        </form>
        </x-card>
    </div>
    </div>
@endsection


@push('scripts')
<script>
    (function($) {

        if($("#type_action").val()=='webview'){
                $("#display-link").show();
                $("#display-file").hide();
		}else if($("#type_action").val()=='file'||$("#type_action").val()=='video'){
				$("#display-link").hide();
                $("#display-file").show();
		}else{
                $("#display-link").hide();
                $("#display-file").hide();
        }

        $("#type_action").change(function(){
			if($("#type_action").val()=='webview'){
                $("#display-link").show();
                $("#display-file").hide();
			}else{
				$("#display-link").hide();
                $("#display-file").show();
			}
		});

        $('#path-file').on('change', function() {
                console.log('This file size is: ' + this.files[0].size / 1024 / 1024 + "MiB");
                if((this.files[0].size / 1024 / 1024)>100){
                    $('#alert-path-file').html(`<div class="alert alert-danger" role="alert"> <i class="fa fa-exclamation mr-2" aria-hidden="true"></i> Size file yang anda upload melebihi kapasitas. Maksimal file 100mb </div>`);
                    $("#btnSubmit").attr("disabled", true); 
                }else{
                    $('#alert-path-file').html("");
                    $('#btnSubmit').removeAttr('disabled');
                }
        });

    })(jQuery);
</script>
@endpush