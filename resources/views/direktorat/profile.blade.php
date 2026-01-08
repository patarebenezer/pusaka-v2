@extends('layouts.direktoratv2')
@push('css')
<link rel="stylesheet" href="{{ asset('asset_direktorat/css/profile.css') }}">
@endpush
@section('content')
    <div class="container">
        <div class="card">
               @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

            <div class="card-body">
              
                <div class="row mb-5 mt-2">
                    <div class="col-4">
                        <form  id="submitForm" enctype="multipart/form-data">
                            <span>
                                <h2 class="font-weight800 text-dark text-center mr-5">Foto Profile</h2>
                            </span>
                            <div class="row">
                                <div class="col-8 d-flex justify-content-end">
                                    <div class="image" style="width: 150px;">
                                        <img src="{{$data->direktorat->images != null ?  url('/storage'.$data->direktorat->images)  :  asset('asset_direktorat/img/user_profile.png') }}" class="img-fluid rounded" alt="" style="max-width: 150px; max-height: 200px; width: 150px; height: 170px;" id="images" name="images">
                                        <h4 class="text-center text-dark font-weight-bold mt-2">Profile</h4>
                                    </div>
                                </div>
                                <div class="col-4">
                                    <input type="file" name="photo" id="photo" class="hidden" accept="image/png,image/jpeg,image/jpg" style="display: none !important;">
                                    <label for="photo" class="btn btn-success" style="width: 140px; height: 35px; text-align: center; border: 0;"><i class="fas fa-camera"></i> Ganti Foto</label>
                                    @if ($data->direktorat->images != null)
                                    <button type="button" id="delete_photo" class="btn btn-danger button" style="width: 140px;"><i class="fas fa-trash-alt"></i> Hapus Foto</button>
                                        
                                    @endif
                                </div>
                            </div>
                        </form>
                        </div>
                    <div class="col-2"></div>

                    <div class="col-5">
                           <form action="{{route('direktorat.update_profile',$data->id)}}" method="post">
                               @method('put')
                                @csrf
                        <span>
                            <h2 class="font-weight800 text-dark text-left mr-4">Reset Password</h2>
                        </span>
                        <div class="form-group">
                            <label for="oldPassword" class="text-muted">Kata sandi saat ini</label>
                            <div class="input-group">
                                <input type="password" name="password" class="form-control w-50 rounded" id="oldPassword" placeholder="*********">
                                <span class="input-group-addon bg-white text-dark" id="togglePasswordOld"><i class="fa-solid fa-eye" id="showOldPassword" onclick="oldPassword()"></i><i class="fas fa-eye-slash" style="display: none" id="hideOldPassword" onclick="oldPassword()"></i></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="newPassword" class="text-muted">Kata sandi baru</label>
                            <div class="input-group">
                                <input type="password" name="new_password" class="form-control w-50 rounded" id="newPassword" placeholder="*********">
                                <span class="input-group-addon bg-white text-dark" id="togglePasswordNew"><i class="fa-solid fa-eye" id="showNewPassword" onclick="newPassword()"></i><i class="fas fa-eye-slash" style="display: none" id="hideNewPassword" onclick="newPassword()"></i></span>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="password" class="text-muted">Kata sandi baru (sekali lagi) </label>
                            <div class="input-group">
                                <input type="password" name="new_password" class="form-control w-50 rounded" id="password" placeholder="*********">
                                <span class="input-group-addon bg-white text-dark" id="togglePassword"><i class="fa-solid fa-eye" id="showPassword" onclick="password()"></i><i class="fas fa-eye-slash" style="display: none" id="hidePassword" onclick="password()"></i></span>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success button"><i class="fas fa-check"></i> Change Password</button>
                    </form>
                    </div>
                    <div class="col-1"></div>
                </div>
                <div class="mt-5 text-right">
                    <a href="{{ route('direktorat.kelembagaan') }}" class="btn btn-success mr-4" style="width: 75px; align-items: center; text-align: center; height: 35px; border: 0;">Batal</a>
                    {{-- <button type="submit" class="btn btn-warning text-white button">Simpan Perubahan</button> --}}
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')
<script>
    // Function Show and Hide Password
    function oldPassword() {
        var x = document.getElementById('oldPassword');
        if (x.type === 'password') {
            x.type = 'text';
            document.getElementById('hideOldPassword').style.display = "inline-block";
            document.getElementById('showOldPassword').style.display = "none";
        }
        else{
            x.type = 'password';
            document.getElementById('showOldPassword').style.display = "inline-block";
            document.getElementById('hideOldPassword').style.display = "none";
        }
    }
    function newPassword() {
        var x = document.getElementById('newPassword');
        if (x.type === 'password') {
            x.type = 'text';
            document.getElementById('hideNewPassword').style.display = "inline-block";
            document.getElementById('showNewPassword').style.display = "none";
        }
        else{
            x.type = 'password';
            document.getElementById('showNewPassword').style.display = "inline-block";
            document.getElementById('hideNewPassword').style.display = "none";
        }
    }
    function password() {
        var x = document.getElementById('password');
        if (x.type === 'password') {
            x.type = 'text';
            document.getElementById('hidePassword').style.display = "inline-block";
            document.getElementById('showPassword').style.display = "none";
        }
        else{
            x.type = 'password';
            document.getElementById('showPassword').style.display = "inline-block";
            document.getElementById('hidePassword').style.display = "none";
        }
    }
    // End Function Show and Hide Password

</script>
    <script>
     $(function(){

        $("#photo").on("change", function(){
            // var formData = new FormData(this);
            var formData = new FormData();
            formData.append('photo', document.getElementById('photo').files[0]);

                    // formData.append('file',files[0]);
                    //    console.log(formData)
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    $.ajax({
                        type : "POST",
                        url: '{{ route('direktorat.update_profile_photo') }}',
                        cache: false,
                        contentType : false, // you can also use multipart/form-data replace of false
                        processData: false,
                        data: formData,
                        success:function(response){
                            // console.log(response)
                            Swal.fire({
                                title: response.title,
                                text: response.text,
                                icon: response.success,
                                confirmButtonColor: '#17A051',
                                confirmButtonText: "Lanjutkan",
                                closeOnConfirm: false
                            }).then((result) => {
                                location.reload();
                            })
                        }
                    });
        });

        $("#delete_photo").on("click", function(){
            Swal.fire({
            title: 'Apakah anda ingin menghapus foto profile anda?!',
            text: 'Klik Lanjutkan untuk menghapus foto profile, klik Batal untuk membatalkan',
            imageUrl: "{{asset('asset_direktorat/icons/trash.png')}}",
            imageWidth: 100,
            imageHeight: 100,
            imageAlt: 'trash.png',
            showCancelButton: true,
            confirmButtonColor: '#17A051',
            confirmButtonText: 'Lanjutkan',
            cancelButtonText: 'Batal!',
            }).then((result) => {
                if (result.isConfirmed) {
                   $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });
                    $.ajax({
                        type : "DELETE",
                        url: '{{ route('direktorat.delete_profile_photo') }}',
                        cache: false,
                        contentType : false, // you can also use multipart/form-data replace of false
                        processData: false,
                        data: {
                            'id' : {!! json_encode($data->direktorat->id)!!}
                        },
                        success:function(response){
                            Swal.fire({
                                title: response.title,
                                text: response.text,
                                icon: response.success,
                                confirmButtonColor: '#17A051',
                                confirmButtonText: "Lanjutkan",
                                closeOnConfirm: false
                            }).then((result) => {
                                location.reload();
                            })
                        }
                    });
                } else if (
                    /* Read more about handling dismissals below */
                    result.dismiss === Swal.DismissReason.cancel
                ) {
                    result.dismiss === Swal.DismissReason.cancel
                   
                }
            });
                    // $.ajaxSetup({
                    //     headers: {
                    //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    //     }
                    // });
                    // $.ajax({
                    //     type : "POST",
                    //     url: '{{ route('direktorat.delete_profile_photo') }}',
                    //     cache: false,
                    //     contentType : false, // you can also use multipart/form-data replace of false
                    //     processData: false,
                    //     data: formData,
                    //     success:function(response){
                    //         Swal.fire({
                    //             title: response.title,
                    //             text: response.text,
                    //             icon: response.success,
                    //             confirmButtonColor: '#17A051',
                    //             confirmButtonText: "Lanjutkan",
                    //             closeOnConfirm: false
                    //         }).then((result) => {
                    //             location.reload('/direktorat/kelembagaan');
                    //         })
                    //     }
                    // });
        });


    });

    </script>
@endpush