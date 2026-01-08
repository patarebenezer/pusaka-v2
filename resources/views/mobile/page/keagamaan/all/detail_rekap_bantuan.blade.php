<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')


<body>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <main class="main-wrapper">

        <div class="container detail">

            {{-- @include('mobile.component.loader') --}}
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
                                            <a href="{{ route('public.agama.rekap_bantuan',[$agama]) }}">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#222222" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                {{$dataBantuan->nama_lembaga}}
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
                <img style="width:100%; object-fit: cover;border-radius:20px;margin-bottom:10px;" height="180" src="{{ $thumbnail }}" alt="">
                
                 <div style="background:#FFFFFF;margin-top:10px;border-radius:10px;padding:10px;">
                    <h4>Nama Lembaga </h4>
                    <p>{{$dataBantuan->nama_lembaga}}</p>
                    <br>
                    <h4>Provinsi Lembaga </h4>
                    <p>{{$dataBantuan->provinsi->nama_provinsi ?? "-"}}</p>
                    <br>
                    <h4>Jenis Bantuan </h4>
                    <p>{{$dataBantuan->bantuan->nama_bantuan}}</p>
                    <br>
                    <h4>Total Bantuan </h4>
                    <p>Rp.{{number_format($dataBantuan->total_bantuan)}}</p>
                    <br>
                    <h4>Tahun Anggaran </h4>
                    <p>{{($dataBantuan->tahun_anggaran)}}</p>
                    <br>
                </div>


            </div>

        </div>


    </main>

    @include('mobile.partials.js')

</body>

</html>
