<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

@include('mobile.page.profile.style')

<body>
    <main class="main-wrapper">

        <div class="container">
            <!-- ...:::Start Navbar Section:::... -->
            <div class="bg-gradient">
                <div style="padding-top: 2rem;padding-bottom: 2rem">
                    <div style="width: 90%;margin:auto">
                        <div class="flex items-center gap-4 text-white">
                            <a href="{{ route('profile.profile') }}" style="color: white" class="flex gap-4 items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="11" height="19"
                                    viewBox="0 0 11 19" fill="none">
                                    <path d="M9.02075 17.25L1.27075 9.5L9.02075 1.75" stroke="white" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                {{ __('Update Password') }}
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            <div style="padding-bottom: 2rem; margin: 1rem 1rem;">
                <form action="{{ route('profile.update_password') }}" method="POST">
                    @csrf
                    <ul class="default-form-list">
                        <li class="single-form-item">
                            <span style="font-size: 14px;font-weight:700;">
                                {{ __('Current Password') }}
                                <span>
                        </li>
                    </ul>
                    <ul class="default-form-list section-gap-top-15">
                        <li class="single-form-item-v2" style="position: relative">
                            <input type="password" name="password" placeholder="{{ __('Current Password') }}"
                                style="padding-right: 50px" id="password">
                            <span style="position: absolute; right: 20px; top: 18px; cursor: pointer;"
                                onclick="showPassword('password')" id="password-icon">
                                <i class="fa-solid fa-eye" style="font-size: 16px"></i>
                            </span>
                        </li>
                        @error('password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </ul>

                    <ul class="default-form-list">
                        <li class="single-form-item">
                            <span style="font-size: 14px;font-weight:700;">
                                {{ __('New Password') }}
                                <span>
                        </li>
                    </ul>
                    <ul class="default-form-list section-gap-top-15">
                        <li class="single-form-item-v2" style="position: relative">
                            <input type="password" name="new_password" placeholder="{{ __('New Password') }}"
                                style="padding-right: 50px" id="new_password">
                            <span style="position: absolute; right: 20px; top: 18px; cursor: pointer;"
                                onclick="showPassword('new_password')" id="new_password-icon">
                                <i class="fa-solid fa-eye" style="font-size: 16px"></i>
                            </span>
                        </li>
                        @error('new_password')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </ul>

                    <ul class="default-form-list">
                        <li class="single-form-item">
                            <span style="font-size: 14px;font-weight:700;">
                                {{ __('Confirm Password') }}
                                <span>
                        </li>
                    </ul>
                    <ul class="default-form-list section-gap-top-15">
                        <li class="single-form-item-v2" style="position: relative">
                            <input type="password" name="new_password_confirmation"
                                placeholder="{{ __('Confirm Password') }}" id="new_password_confirmation"
                                style="padding-right: 50px">
                            <span style="position: absolute; right: 20px; top: 18px; cursor: pointer;"
                                onclick="showPassword('new_password_confirmation')" id="new_password_confirmation-icon">
                                <i class="fa-solid fa-eye" style="font-size: 16px"></i>
                            </span>
                        </li>
                        @error('password_confirmation')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </ul>
                    <button class="btn btn--block btn--size-xlarge btn--color-white text-center"
                        style="margin-top:40vh;width:100%;background:#34C1AA;padding-top:15px;padding-bottom:15px;border-radius:12px;"
                        type="submit">Simpan</button>
                </form>
            </div>

        </div>

        @if (session()->has('success'))
            <div class="short-section modal-msg" style="display:block;">
                <div class="container">
                    <div class="short-wrapper">
                        <center>
                            <img width="100" src="{{ asset('mobile/assets/images/msg_presensi.svg') }}">
                            <h3 style="margin-top:10px;">{{ session()->get('success') }}</h3>
                        </center>

                        <div class="short-btn-group">
                            <button class="btn btn-cancel">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="short-section modal-msg">
                <div class="container">
                    <div class="short-wrapper">
                        <center>
                            <img width="100" src="{{ asset('mobile/assets/images/msg_presensi.svg') }}">
                            <h3 style="margin-top:10px;">{{ session()->get('error') }}</h3>
                        </center>

                        <div class="short-btn-group">
                            <button class="btn btn-cancel">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </main>

    @include('mobile.partials.js')

    <script>
        $(document).ready(function() {
            $('.between-input-item-select').select2();
        });

        document.querySelector('.btn-cancel').addEventListener('click', function() {
            document.querySelector('.modal-msg').style.display = 'none';
        })

        document.querySelector('#deleteBtn').addEventListener('click', function() {
            document.querySelector('.modal-delete').style.display = 'block';
        })

        document.querySelector('#btn-cancel-modal-delete').addEventListener('click', function() {
            document.querySelector('.modal-delete').style.display = 'none';
        })

        function showSelectDisabilitas() {
            // Get the checkbox
            var checkBox = document.getElementById("check-disabilitas");
            // Get the output text
            var select = document.getElementById("select-disabilitas");
            var disabilitas = document.getElementById("disabilitas");

            // If the checkbox is checked, display the output text
            if (checkBox.checked == true) {
                select.style.display = "block";
            } else {
                select.style.display = "none";
                disabilitas.value = "";
            }
        }

        function showPassword(idElement) {
            var x = document.getElementById(idElement);
            var idIcon = idElement + '-icon';

            if (x.type === "password") {
                x.type = "text";
                $(`#${idIcon}`).html('<i class="fa-solid fa-eye-slash" style="font-size: 16px"></i>');
            } else {
                x.type = "password";
                $(`#${idIcon}`).html('<i class="fa-solid fa-eye" style="font-size: 16px"></i>');
            }
        }
    </script>

</body>

</html>
