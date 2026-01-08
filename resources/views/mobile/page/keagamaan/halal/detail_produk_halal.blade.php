<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')


<body>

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
                                            <a href="{{ route('public.halal.cari_produk_halal') }}">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#222222" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                Detail Produk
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

                <ul class="cart-item-list">
                    <li class="kitab-list-item" style="background:#CDF1F1;">
                        <div class="number"
                            style="background-image:url({{ asset('mobile') }}/assets/images/img_tokoh_agama.svg);background-size: cover;  background-repeat: no-repeat;background-color:#42CAB4;margin-right:10px;">

                        </div>

                        <div class="content">
                            <div class="details">
                                <div>
                                    <p> {{ $data->reg_prod_name }}</p>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>


                <p style="font-size:16px;margin-top:20px;">
                    Nama Produk
                </p>

                <p style="font-size:12px;color:#4F4F4F;">
                    {{ $data->reg_prod_name }}
                </p>

                <hr />


                <p style="font-size:16px;margin-top:20px;">
                    Nama Produsen
                </p>

                <p style="font-size:12px;color:#4F4F4F;">
                    {{ $data->pelaku_usaha->nama_pu }}
                </p>

                <hr />

                <p style="font-size:14px;margin-top:20px;">
                    Alamat
                </p>

                <p style="font-size:12px;color:#4F4F4F;">
                    {{ $data->pelaku_usaha->alamat }}
                </p>


                <hr />


                <p style="font-size:14px;margin-top:20px;">
                    Kota
                </p>

                <p style="font-size:12px;color:#4F4F4F;">
                    {{ $data->pelaku_usaha->kota }}
                </p>


                <hr />

                <p style="font-size:14px;margin-top:20px;">
                    Provinsi
                </p>

                <p style="font-size:12px;color:#4F4F4F;">
                    {{ $data->pelaku_usaha->prov }}
                </p>


                <hr />

                <p style="font-size:14px;margin-top:20px;">
                    Jenis Produk
                </p>

                <p style="font-size:12px;color:#4F4F4F;">
                    {{ $data->jenis_produk }}
                </p>


                <hr />


                <p style="font-size:14px;margin-top:20px;">
                    Merek Dagang
                </p>

                <p style="font-size:12px;color:#4F4F4F;">
                    {{ $data->pelaku_usaha->merek_dagang }}
                </p>


                <hr />

                {{-- <p style="font-size:14px;margin-top:20px;">
                    Total Produk
                </p>

                <p style="font-size:12px;color:#4F4F4F;">
                    {{ $data->total_produk }}
                </p>

                <p style="font-size:14px;margin-top:20px;">
                    Nomor Daftar
                </p>

                <p style="font-size:12px;color:#4F4F4F;">
                    {{ $data->sertifikat->no_sert }}
                </p>


                <hr />


                <p style="font-size:14px;margin-top:20px;">
                    Tanggal Daftar
                </p>

                <p style="font-size:12px;color:#4F4F4F;">
                    {{ $data->sertifikat->tgl_sert }}
                </p>


                <hr /> --}}


                <p style="font-size:14px;margin-top:20px;">
                    Nomor Sertifikat
                </p>

                <p style="font-size:12px;color:#4F4F4F;">
                    {{ $data->sertifikat->no_sert }}
                </p>


                <hr />


                <p style="font-size:14px;margin-top:20px;">
                    Tanggal Sertifikat
                </p>

                <p style="font-size:12px;color:#4F4F4F;">
                    {{ tanggalIndonesiaTanpaWaktu($data->sertifikat->tgl_sert) }}
                </p>

                <hr />

                <p style="font-size:14px;margin-top:20px;">
                    Tanggal Valid
                </p>

                <p style="font-size:12px;color:#4F4F4F;">
                    {{ tanggalIndonesiaTanpaWaktu($data->sertifikat->tgl_valid) }}
                </p>

                <hr />

                <a href="{{ $data->sertifikat->file }}"
                    style="background:#55DBC6;color:#FFFFFF;font-size:14px;margin-top:20px;padding:10px;border-radius:20px;">
                    Lihat Sertifikat
                </a>

                <hr />

            </div>

        </div>

    </main>

    @include('mobile.partials.js')

</body>

</html>
