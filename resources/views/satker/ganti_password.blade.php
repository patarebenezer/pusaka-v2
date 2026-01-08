@extends('layouts.satker')
@section('title', 'Ganti Password')

@section('content')
<div class="row">
    <div class="col-md-12 col-lg-12">
        <x-card>
            <x-slot name="header">
                <div class="card-title"> Ganti Password</div>
            </x-slot>

            <form action="{{ route('satker.action_ganti_password') }}" method="post" enctype="multipart/form-data">
              
                @csrf
                
                <div class="row">

                    @if (Session::get('success'))
                        <div class="col-lg-12">
                             <div class="alert alert-success"> {{ Session::get('success') }} </div>
                        </div>
                    @endif
                    <div class="col-lg-12">
                        
                        <div class="mb-3">
                            <label for="old_password" class="form-label">Password Lama</label>
                            {{ Form::password('old_password' , ['id'=> 'old_password','class' => 'form-control '.($errors->has('old_password') ? 'is-invalid' : ''), 'placeholder' => 'Password Lama']) }}
                            @error('old_password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                           <div class="mt-3">
                            <input type="checkbox" onclick="showOldPassword()" id="show_old_password" > <label for="show_old_password">  Tampilkan Password </label>
                           </div>
                        </div>

                        <div class="mb-3">
                            <label for="new_password" class="form-label">Password Baru</label>
                            {{ Form::password('new_password', ['id'=> 'new_password', 'class' => 'form-control '.($errors->has('new_password') ? 'is-invalid' : ''), 'placeholder' => 'Password Baru']) }}
                            @error('new_password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                            <div class="mt-3">
                            <input type="checkbox" onclick="showNewPassword()" id="show_new_password" > <label for="show_new_password">  Tampilkan Password </label>
                           </div>
                        </div>


                        <div class="mb-3">
                            <label for="confirm_new_password" class="form-label">Konfirmasi Password Baru</label>
                            {{ Form::password('confirm_new_password', ['id'=> 'confirm_new_password', 'class' => 'form-control '.($errors->has('confirm_new_password') ? 'is-invalid' : ''), 'placeholder' => 'Konfirmasi Password Baru']) }}
                            @error('confirm_new_password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                            @enderror
                            <div class="mt-3">
                            <input type="checkbox" onclick="showConfirmNewPassword()" id="show_confirm_new_password" > <label for="show_confirm_new_password">  Tampilkan Password </label>
                           </div>
                        </div>

                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary w-md">Simpan</button>
                </div>
            </form>
        </x-card>
    </div>
</div>

<script>
    function showOldPassword() {
        var x = document.getElementById("old_password");
        if (x.type === "password") {
            x.type = "text";
        } else {
            x.type = "password";
        }
    }


    function showNewPassword() {
        var x = document.getElementById("new_password");
        if (x.type === "password") {
            x.type = "text";
        } else {
            x.type = "password";
        }
    }

    function showConfirmNewPassword() {
        var x = document.getElementById("confirm_new_password");
        if (x.type === "password") {
            x.type = "text";
        } else {
            x.type = "password";
        }
    }
</script>
@endsection