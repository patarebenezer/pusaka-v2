<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<body>

    <link
        href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"
        rel="stylesheet"
    />

    <main class="main-wrapper">

        <div class="container">

            <!-- ...:::Start Navbar Section:::... -->
            <div class="header-section ph-15px navbar-top-white">
                <div class="container">
                    <!-- Start Navbar Area -->
                    <div class="header-area">
                        <div class="header-top-area header-top-area--style-1">
                            <ul class="event-list">
                                <li>
                                    <div class="login-wrapper">
                                        <div class="section-content">
                                            <a href="{{ route('public.login') }}">
                                                <svg
                                                    width="18"
                                                    height="16"
                                                    viewBox="0 0 18 16"
                                                    fill="none"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                >
                                                    <path
                                                        d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#222222"
                                                        stroke-width="1.5"
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                    />
                                                </svg>
                                                &nbsp;&nbsp;
                                                Daftar
                                            </a>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- End Navbar Area -->
                </div>
            </div>
            <!-- ...:::End Navbar Section:::... -->

            <div class="section-gap-top-70 ph-15px">

                <form
                    class="default-form-wrapper"
                    method="POST"
                    action="{{ route('public.store_register') }}"
                >
                    @csrf
                    <ul class="default-form-list">
                        <li
                            class="single-form-item"
                            style="margin-bottom: 5px"
                        >
                            <span style="font-size: 14px;font-weight:700;">Biodata<span>
                        </li>
                    </ul>
                    <ul class="default-form-list">
                        <li class="single-form-item-v2">
                            <input
                                name="nama_lengkap"
                                type="text"
                                value="{{ old('nama_lengkap') }}"
                                placeholder="Nama Lengkap"
                            >
                            @error('nama_lengkap')
                                <p
                                    class="text-danger"
                                    style="margin-bottom: 20px;"
                                >
                                    {{ $message }}
                                </p>
                            @enderror
                        </li>
                    </ul>
                    <ul class="default-form-list">
                        <li class="single-form-item-v2">
                            <input
                                name="email"
                                type="email"
                                value="{{ old('email') }}"
                                placeholder="Email"
                            >
                            @error('email')
                                <p
                                    class="text-danger"
                                    style="margin-bottom: 20px;"
                                >
                                    {{ $message }}
                                </p>
                            @enderror
                        </li>
                    </ul>
                    <ul class="default-form-list">
                        <li class="single-form-item-v2">
                            <input
                                name="password"
                                type="password"
                                placeholder="{{ __('Password') }}"
                            >
                            @error('password')
                                <p
                                    class="text-danger"
                                    style="margin-bottom: 20px;"
                                >
                                    {{ $message }}
                                </p>
                            @enderror
                        </li>
                    </ul>
                    <ul class="default-form-list">
                        <li class="single-form-item-v2">
                            <input
                                name="password_confirmation"
                                type="password"
                                placeholder="{{ __('Confirm Password') }}"
                            >
                            @error('password')
                                <p
                                    class="text-danger"
                                    style="margin-bottom: 20px;"
                                >
                                    {{ $message }}
                                </p>
                            @enderror
                        </li>
                    </ul>

                    <ul
                        class="default-form-list"
                        style="margin-bottom:10px;"
                    >
                        <li>
                            <input
                                id="aggrement"
                                name="aggrement"
                                type="checkbox"
                                style="margin-right: 10px"
                                @checked(old('aggrement'))
                            >
                            <label for="aggrement"> Dengan mencentang kotak, Saya setuju dan tunduk pada <span
                                    style="color:#42CAB4;"
                                >Syarat dan ketentuan.</span> Saya juga menyatakan bahwa saya
                                adalah pemilik data yang sebenar-benarnya.</label><br>
                            @error('aggrement')
                                <p
                                    class="text-danger"
                                    style="margin-bottom: 20px;"
                                >
                                    {{ $message }}
                                </p>
                            @enderror
                        </li>
                    </ul>

                    <ul
                        class="default-form-list"
                        style="padding-bottom:30px;"
                    >
                        <li class="single-form-item">
                            <button
                                class="btn btn--block btn--radius btn--size-xlarge btn--color-white btn--bg-maya-green-costume text-center"
                                style="margin-top:20px;width:100%;"
                            >Daftar Sekarang</button>
                        </li>
                    </ul>

                </form>

            </div>

        </div>

    </main>

    @include('mobile.partials.js')

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        // In your Javascript (external .js resource or <script> tag)
        $(document).ready(function() {
            $('.between-input-item-select').select2();
        });

        document.querySelector('.btn-cancel').addEventListener('click', function() {
            document.querySelector('.short-section').style.display = 'none'
        })
    </script>

</body>

</html>
