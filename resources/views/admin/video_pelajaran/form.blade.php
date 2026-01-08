@extends('layouts.admin')

@section('title', 'Video Pelajaran')
@section('breadcrumb')
    @parent
    <li class="breadcrumb-item">Video Pelajaran</li>
    <li class="breadcrumb-item active" aria-current="page">{{ !empty($data) ? 'Ubah' : 'Tambah' }} Video Pelajaran</li>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title">Data Video Pelajaran</div>
            </x-slot>

            <form action="{{ !empty($data) ? route('admin.video_pelajaran.update', $data->id) : route('admin.video_pelajaran.store') }}" method="post" enctype="multipart/form-data">
                @if (!empty($data))
                    @method('PUT')
                @endif
                @csrf
                
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="agama_id" class="form-label">Agama</label>
                            {{ Form::select('agama_id', $listAgama , !empty($data) ? $data->agama_id : null, ['class' => 'form-control '.($errors->has('jenis_ormas_id') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Agama']) }}
                            @error('agama_id')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="jenjang" class="form-label">Jenjang</label>
                            {{ Form::text('jenjang', !empty($data) ? $data->jenjang : null, ['class' => 'form-control '.($errors->has('jenjang') ? 'is-invalid' : ''), 'placeholder' => 'Jenjang']) }}
                            @error('jenjang')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul</label>
                            {{ Form::text('judul', !empty($data) ? $data->judul : null, ['class' => 'form-control '.($errors->has('judul') ? 'is-invalid' : ''), 'placeholder' => 'Judul Video Pelajaran']) }}
                            @error('judul')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="type_video" class="form-label">Tipe Video</label>
                            {{ Form::select('type_video', ['youtube' => 'Youtube', 'lokal' => 'Lokal'], !empty($data) ? $data->type_video : null, ['id' => 'type_video', 'class' => 'form-control ' . ($errors->has('type_video') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Tipe Video']) }}
                            @error('type_video')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                        
                        <div class="mb-3" id="display-video-youtube">
                            <label for="video_youtube" class="form-label">Youtube URL</label>
                            {{ Form::text('video_youtube', (!empty($data)&&$data->type_video=='youtube') ? $data->video_url : null, ['id' => 'video-youtube' , 'class' => 'form-control '.($errors->has('video_youtube') ? 'is-invalid' : ''), 'placeholder' => 'https://www.youtube.com/embed/xxxxxxx']) }}
                            @error('video_youtube')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="mb-3" id="display-video-lokal">
                            <div id="alert-video-lokal"></div>
                            <label for="video_lokal" class="form-label">File Video (File MP4 , MKV , MOV Maksimal 100MB)</label>
                            @if (!empty($data) && $data->type_video == 'lokal' && $data->video_url)
                                <a class="badge badge-success mr-1 mb-2 mt-1"
                                    href="{{ $data->video_url }}"><i
                                        class="fa fa-fw fa-eye mr-2"></i>Lihat</a></a>
                            @endif
                            {{ Form::file('video_lokal', ['id' => 'video-lokal','class' => 'form-control '.($errors->has('video_lokal') ? 'is-invalid' : '')]) }}
                            @error('video_lokal')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="path_thumbnail" class="form-label">Thumbnail (File JPG, JPEG, PNG Maksimal 2MB) </label>
                            @if (!empty($data) && $data->path_thumbnail)
                                <a class="badge badge-success mr-1 mb-2 mt-1" href="{{ Storage::disk('public')->url($data->path_thumbnail) }}"><i class="fa fa-fw fa-eye mr-2"></i>Lihat</a></a>
                            @endif   
                            {{ Form::file('path_thumbnail', ['class' => 'form-control '.($errors->has('path_thumbnail') ? 'is-invalid' : ''), 'placeholder' => 'Thumbnail']) }}
                            @error('path_thumbnail')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="status_publish" class="form-label">Status</label>
                            {{ Form::select('status_publish', [1 => 'Publish', 0 => 'Unpublish'] , !empty($data) ? $data->status_publish : null, ['class' => 'form-control '.($errors->has('status_publish') ? 'is-invalid' : ''), 'placeholder' => 'Pilih Status']) }}
                            @error('status_publish')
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
            </form>
        </x-card>
    </div>
</div>
@endsection

@push('css')
    <!-- WYSIWYG Editor css -->
    <link href="{{ asset('sparic') }}/assets/plugins/wysiwyag/richtext.css" rel="stylesheet" />
@endpush

@push('scripts')
    <!-- WYSIWYG Editor js -->
    <script src="{{ asset('sparic') }}/assets/plugins/wysiwyag/jquery.richtext.js"></script>
    <script>
	    $('.wysiwyag').richText();
    </script>
    <script>
        (function($) {
    
            if($("#type_video").val()=='youtube'){
                    $("#display-video-youtube").show();
                    $("#display-video-lokal").hide();
            }else if($("#type_video").val()=='lokal'){
                    $("#display-video-youtube").hide();
                    $("#display-video-lokal").show();
            }else{
                    $("#display-video-youtube").hide();
                    $("#display-video-lokal").hide();
            }
    
            $("#type_video").change(function(){
                if($("#type_video").val()=='youtube'){
                        $("#display-video-youtube").show();
                        $("#display-video-lokal").hide();
                }else if($("#type_video").val()=='lokal'){
                        $("#display-video-youtube").hide();
                        $("#display-video-lokal").show();
                }else{
                        $("#display-video-youtube").hide();
                        $("#display-video-lokal").hide();
                }
            });

            $('#video-lokal').on('change', function() {
                console.log('This file size is: ' + this.files[0].size / 1024 / 1024 + "MiB");
                if((this.files[0].size / 1024 / 1024)>100){
                    $('#alert-video-lokal').html(`<div class="alert alert-danger" role="alert"> <i class="fa fa-exclamation mr-2" aria-hidden="true"></i> Size Video yang anda upload melebihi kapasitas. Maksimal file 100mb </div>`);
                    $("#btnSubmit").attr("disabled", true); 
                }else{
                    $('#alert-video-lokal').html("");
                    $('#btnSubmit').removeAttr('disabled');
                }
            });
        })(jQuery);
    </script>
@endpush