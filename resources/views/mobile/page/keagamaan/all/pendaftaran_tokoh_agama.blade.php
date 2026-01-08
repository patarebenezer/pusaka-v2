<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')


<body>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
   
    <main class="main-wrapper">

        <div class="container">


             <!-- ...:::Start Navbar Section:::... -->
            <div class="header-section ph-15px navbar-top-white" >
                <div class="container">
                    <!-- Start Navbar Area -->
                    <div class="header-area">
                        <div class="header-top-area header-top-area--style-1">
                            <ul class="event-list" >
                                <li >
                                    <div class="login-wrapper">
                                        <div class="section-content">
                                            <a href="{{ route('public.agama.'.$agama) }}">
                                            <svg width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25" stroke="#222222" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            &nbsp;&nbsp;
                                                Pendaftaran @if($agama=="khonghucu") Dewan Rohaniawan @else Tokoh Agama @endif - {{ucwords($agama)}}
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

                <form action="" class="default-form-wrapper"> 
                        <ul class="default-form-list">
                            <li class="single-form-item">
                                <a style="font-size: 14px;font-weight:700;">Biodata<a>
                            </li>
                        </ul>
                        <ul class="default-form-list">
                            <li class="single-form-item-v2">
                                <input type="text" id="nik" placeholder="NIK">
                            </li>
                        </ul>
                        <ul class="default-form-list">
                            <li class="single-form-item-v2">
                                <input type="text" id="nama_lengkap" placeholder="Nama Lengkap">
                            </li>
                        </ul>
                        <ul class="default-form-list">
                            <li class="single-form-item-v2">
                                <input type="text" id="email" placeholder="Email">
                            </li>
                        </ul>
                        <ul class="default-form-list">
                            <li class="single-form-item-v2">
                                <input type="text" id="nomor_hp" placeholder="Nomor HP">
                            </li>
                        </ul>

                        <ul class="default-form-list">
                            <li class="single-form-item">
                                <a style="font-size: 14px;font-weight:700;">Jenis Kelamin<a>
                            </li>
                        </ul>

                        <ul class="default-form-list">
                            <li style="display:flex;margin-bottom:10px;">
                                <input type="radio" name="jenis_kelamin" style="margin-top:3px;width:20px;height:20px;">&nbsp;<a style="font-size:14px;margin-top:3px;">Pria</a>
                                <input type="radio" name="jenis_kelamin" style="margin-top:3px;width:20px;height:20px;margin-left:20px;">&nbsp;<a style="font-size:14px;margin-top:3px;">Wanita</a><br>
                            </li>
                        </ul>

                        <ul class="default-form-list">
                            <li class="single-form-item">
                                <a style="font-size: 14px;font-weight:700;">Alamat<a>
                            </li>
                        </ul>

                        <ul class="default-form-list" style="margin-bottom:10px;">
                            <li class="single-form-item">
                                    <select class="between-input-item-select"  style="width: 100%;">
                                        <option value="AL">Pilih Provinsi</option>
                                    </select>
                            </li>
                        </ul>

                        <ul class="default-form-list" style="margin-bottom:10px;">
                            <li class="single-form-item">
                                    <select class="between-input-item-select"  style="width: 100%;">
                                        <option value="AL">Pilih Kota</option>
                                    </select>
                            </li>
                        </ul>

                        <ul class="default-form-list">
                            <li class="single-form-item-v2">
                                <input type="text" id="kecamatan" placeholder="Kecamatan">
                            </li>
                        </ul>

                        <ul class="default-form-list">
                            <li class="single-form-item-v2">
                                <input type="text" id="kelurahan" placeholder="Kelurahan">
                            </li>
                        </ul>

                        <ul class="default-form-list">
                            <li class="single-form-item-v2">
                                <input type="text" id="kode_pos" placeholder="Kode Pos">
                            </li>
                        </ul>

                        <ul class="default-form-list">
                            <li class="single-form-item-v2">
                                <input type="text" id="lembaga" placeholder="Lembaga">
                            </li>
                        </ul>

                        <ul class="default-form-list">
                            <li class="single-form-item">
                                <textarea type="text" id="alamat" placeholder="Alamat" rows ="4"></textarea>
                            </li>
                        </ul>

                        <ul class="default-form-list" style="padding-bottom:30px;">
                            <li class="single-form-item">
                                <button href="index.html" class="btn btn--block btn--radius btn--size-xlarge btn--color-white btn--bg-maya-green-costume text-center" style="margin-top:20px;width:100%;">Daftar Sekarang</button>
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
    </script>

</body>

</html>