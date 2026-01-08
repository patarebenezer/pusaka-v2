<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<style>
    .tabs {
        padding: 0.6em 0.45em;
        font-weight: bold;
        color: #575B82;
        font-size: 14px;
        border-radius: 0px;
        margin-right: 5px;
    }

    .tabs-active {
        color: black;
        border-bottom: 2px solid #58DAC4;
    }

    .bg-gradient {
        background: linear-gradient(193.86deg, #41D8BF -5.29%, #41D8BF -5.28%, #6370E7 111.8%);
        border-bottom-left-radius: 2rem;
        border-bottom-right-radius: 2rem;
    }

    .mt-8 {
        padding-top: 7rem
    }

    .pb-1 {
        padding-bottom: 2rem
    }
</style>
<style>
    .flex {
        display: flex;
    }

    .gap-3 {
        gap: 0.75rem;
    }

    .justify-around {
        justify-content: space-around;
    }

    .justify-between {
        justify-content: space-between;
        gap: 1.5rem;
    }

    .justify-evenly {
        justify-content: space-evenly;
        gap: 1.5rem;
    }

    .justify-center {
        justify-content: center;
    }

    .my-10 {
        margin-top: 0rem;
        margin-bottom: 2.5rem;
    }

    .text-white {
        color: #fff;
    }

    .text-xl {
        font-size: 1rem;
    }

    .text-2xl {
        font-size: 1.50rem;
    }

    .text-4xl {
        font-size: 2.50rem;
    }

    .font-bold {
        font-weight: bold;
    }

    .antialiased {
        -webkit-font-smoothing: antialiased;
        -moz-osx-font-smoothing: grayscale;
    }

    .uppercase {
        text-transform: uppercase;
    }

    .bg-gray-200 {
        background-color: #e5e7eb;
    }

    .bg-opacity-50 {
        background-color: rgba(0, 0, 0, 0.5);
    }

    .text-black {
        color: #000;
    }

    .px-2 {
        padding-left: 0.5rem;
        padding-right: 0.5rem;
    }

    .py-1 {
        padding-top: 0.25rem;
        padding-bottom: 0.25rem;
    }

    .rounded-md {
        border-radius: 0.375rem;
    }

    .w-min {
        width: min-content;
    }

    .text-sm {
        font-size: 0.875rem;
    }

    .my-2 {
        margin-top: 0.5rem;
        margin-bottom: 0.5rem;
    }

    .bg-white {
        background-color: #fff;
    }

    .rounded-2xl {
        border-radius: 1rem;
    }

    .text-blue-600 {
        color: #3b82f6;
    }

    .h-fit {
        height: fit-content;
    }

    .w-fit {
        width: fit-content;
    }

    .text-center {
        text-align: center;
    }

    .text-3xl {
        font-size: 1.875rem;
    }

    .gap-4 {
        gap: 1rem;
    }

    .w-5 {
        width: 5rem;
    }

    .px-1 {
        padding: 1px 8px 1px 8px;
    }

    @media (min-width: 640px) {
        .lg\:text-xl {
            font-size: 1.25rem;
        }
    }

    .bg-green {
        border-radius: 10px;
        background: #D1FCE3;
    }

    .bg-blue {
        border-radius: 10px;
        background: #E0F4FF;
    }

    .bg-gray {
        border-radius: 10px;
        background: var(--gray-100, #EDF2F7);
    }

    .icon {
        display: flex;
        padding: 10px;
        justify-content: center;
        align-items: center;
        flex-shrink: 0;
    }

    .custom-button {
        margin-top: 1rem;
        border: none;
        width: 100%;
        border-radius: 10px;
        background: var(--gray-50, #F7FAFC);
    }

    .items-center {
        align-items: center;
    }
</style>


<body>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <main class="main-wrapper">
        <form action="{{ route('logout') }}" method="POST" id="form_logout">
            @csrf
        </form>

        <div class="container">
            <!-- ...:::Start Navbar Section:::... -->
            <div class="bg-gradient">
                @include('mobile.component.toptabs')
                <div class="mt-8" style="width:80%; margin:auto">
                    <div class="flex justify-between my-10">
                        <div class="flex gap-4">
                            <div class="w-5">
                                <img src="{{ asset('mobile') }}/assets/images/AvatarDefault.png" alt="Not Found Gambar"
                                    class="w-5" />
                            </div>
                            <div class="text-white">
                                <p>Selamat datang,</p>
                                <p class="text-2xl font-bold antialiased">{{ $user->nama_lengkap }}</p>
                                <p class="uppercase bg-white text-black px-2 py-1 rounded-md w-min text-sm my-2">
                                    {{ $level == 'registered' ? 'public' : 'pegawai' }}
                                </p>
                            </div>
                        </div>

                        @if ($level != 'registered')
                            <div class="bg-white px-1 rounded-2xl text-blue-600 h-fit w-fit text-center">
                                <a href="#">Unduh SK</a>
                            </div>
                        @endif

                    </div>

                    <div class="flex items-center justify-between text-white pb-1">
                        <div class="text-xl">
                            <p>Hari ini,</p>
                            {{ $currentDate }}
                        </div>
                        <div class="text-4xl">
                            {{ $currentTime }}
                        </div>
                    </div>
                </div>
            </div>
            @include('mobile.component.menu')
            <!-- ...:::End Navbar Section:::... -->
            <div style="position:fixed;bottom:1rem;width:540px">
                <div>
                    <a href="/riwayat_pendaftaran/semua" class="text-white" style="width: 100%">
                        <button class="btn text-center"
                            style="margin-top:10px; width:100%; background:#6370E7; color:#FFFFFF; margin-right:5px; padding-top:15px; padding-bottom:15px; border-radius:12px;">
                            Riwayat
                        </button>
                    </a>
                    <button class="btn text-center"
                        style="margin-top:10px; width:100%; background:#F6503A; color:#FFFFFF; margin-right:5px; padding-top:15px; padding-bottom:15px; border-radius:12px;"
                        onclick="document.getElementById('form_logout').submit();">
                        Logout
                    </button>
                </div>

            </div>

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

        <div class="short-section modal-delete" style="display:none;">
            <div class="container">
                <div class="short-wrapper">
                    <center>
                        <img width="100" src="{{ asset('mobile/assets/images/msg_presensi.svg') }}">
                        <h3 style="margin-top:10px;">Apakah anda yakin untuk menghapus akun anda?</h3>
                    </center>

                    <div class="short-btn-group">
                        <a href="{{ route('registered.destroy') }}" class="btn btn-apply">Yakin</a>
                        <button class="btn btn-cancel" id="btn-cancel-modal-delete">Tutup</button>
                    </div>
                </div>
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
    </script>

</body>

</html>
