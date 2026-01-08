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
                                            <a href="{{ route('public.agama.tempat_ibadah', ['agama' => $agama]) }}">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#222222" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                @if ($agama != 'islam')
                                                    {{ $tempatIbadah->nama_tempat_ibadah }}
                                                @else
                                                <?php echo $tempatIbadah->nama_masjid; ?>
                                                @endif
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


                <img style="width:100%; object-fit: cover;border-radius:20px;margin-bottom:10px;background: rgba(100, 210, 255, 0.18);" height="230"
                    src="{{ asset('mobile') }}/assets/images/{{ $img }}" alt="">

                <p style="font-size:16px;">
                    @if ($agama != 'islam')
                        {{ $tempatIbadah->nama_tempat_ibadah }}
                    @else
                       <?php echo $tempatIbadah->nama_masjid; ?>
                    @endif
                </p>

                <div style="margin-top:10px;">
                    <li class="single-cart-item" style="padding:0px;">
                        <div>
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M8.00002 1.33331C6.58553 1.33331 5.22898 1.89522 4.22878 2.89541C3.22859 3.8956 2.66669 5.25216 2.66669 6.66665C2.66669 10.2666 7.36669 14.3333 7.56669 14.5066C7.68744 14.6099 7.84112 14.6667 8.00002 14.6667C8.15892 14.6667 8.3126 14.6099 8.43335 14.5066C8.66669 14.3333 13.3334 10.2666 13.3334 6.66665C13.3334 5.25216 12.7715 3.8956 11.7713 2.89541C10.7711 1.89522 9.41451 1.33331 8.00002 1.33331ZM8.00002 13.1C6.58002 11.7666 4.00002 8.89331 4.00002 6.66665C4.00002 5.60578 4.42145 4.58836 5.17159 3.83822C5.92174 3.08807 6.93915 2.66665 8.00002 2.66665C9.06089 2.66665 10.0783 3.08807 10.8284 3.83822C11.5786 4.58836 12 5.60578 12 6.66665C12 8.89331 9.42002 11.7733 8.00002 13.1ZM8.00002 3.99998C7.4726 3.99998 6.95703 4.15638 6.5185 4.44939C6.07997 4.74241 5.73818 5.15889 5.53634 5.64616C5.33451 6.13343 5.2817 6.6696 5.38459 7.18689C5.48749 7.70417 5.74146 8.17932 6.1144 8.55226C6.48734 8.9252 6.9625 9.17918 7.47978 9.28207C7.99706 9.38497 8.53324 9.33216 9.02051 9.13032C9.50778 8.92849 9.92426 8.5867 10.2173 8.14817C10.5103 7.70964 10.6667 7.19406 10.6667 6.66665C10.6667 5.9594 10.3857 5.28112 9.88564 4.78103C9.38554 4.28093 8.70726 3.99998 8.00002 3.99998ZM8.00002 7.99998C7.73631 7.99998 7.47853 7.92178 7.25926 7.77527C7.03999 7.62876 6.8691 7.42053 6.76818 7.17689C6.66726 6.93326 6.64086 6.66517 6.69231 6.40653C6.74375 6.14788 6.87074 5.91031 7.05721 5.72384C7.24368 5.53737 7.48126 5.41038 7.7399 5.35893C7.99854 5.30749 8.26663 5.33389 8.51026 5.43481C8.7539 5.53572 8.96214 5.70662 9.10865 5.92589C9.25516 6.14515 9.33335 6.40294 9.33335 6.66665C9.33335 7.02027 9.19288 7.35941 8.94283 7.60945C8.69278 7.8595 8.35364 7.99998 8.00002 7.99998Z"
                                    fill="#EB5757" />
                            </svg>
                        </div>
                        <div class="content">
                            <div class="details">
                                <div class="left" style="margin-left:10px;">
                                    <span class="brand">{{ $tempatIbadah->alamat }}</span>
                                    <span class="brand">{{ $tempatIbadah->nama_provinsi }}</span>
                                </div>
                            </div>
                        </div>

                    </li>

                    @if($agama == 'islam')
                    <hr />
                        <table style="width:100%;">
                            <tr>
                                <td>Luas Tanah</td>
                                <td>:</td>
                                <td><div style="border:1px #F2F2F2 solid;padding:5px;border-radius:10px;">{{ str_replace('m2', '', $tempatIbadah->luas_tanah) }} m²<div></td>
                            </tr>
                            <tr>
                                <td>Luas Bangunan</td>
                                <td>:</td>
                                <td><div style="border:1px #F2F2F2 solid;padding:5px;border-radius:10px;">{{ str_replace('m2', '', $tempatIbadah->luas_bangunan) }} m²<div></td>
                            </tr>
                            <tr>
                                <td>Daya Tampung</td>
                                <td>:</td>
                                <td><div style="border:1px #F2F2F2 solid;padding:5px;border-radius:10px;">{{ $tempatIbadah->daya_tampung_jamaah }} Jama'ah<div></td>
                            </tr>
                            <tr>
                                <td>Status Tanah</td>
                                <td>:</td>
                                <td><div style="border:1px #F2F2F2 solid;padding:5px;border-radius:10px;">{{ $tempatIbadah->status_tanah }}<div></td>
                            </tr>
                            <tr>
                                <td>Tipe</td>
                                <td>:</td>
                                <td><div style="border:1px #F2F2F2 solid;padding:5px;border-radius:10px;">{{ $tempatIbadah->tipe }}<div></td>
                            </tr>
                        </table>
                    @endif

                </div>

                <hr />

                @if ($tempatIbadah->latitude != null && $tempatIbadah->longitude != null && $tempatIbadah->latitude != '-' && $tempatIbadah->longitude != '-')
                    <ul class="default-form-list" style="padding-bottom:30px;">
                        <li class="single-form-item">
                            <a href="https://maps.google.com/?q={{ $tempatIbadah->latitude }},{{ $tempatIbadah->longitude }}"
                                class="btn btn--block btn--radius btn--size-xlarge btn--color-white btn--bg-maya-green-costume text-center"
                                style="margin-top:20px;width:100%;" download>Arahkan Lokasi</a>
                        </li>
                    </ul>
                @endif

            </div>

        </div>

    </main>

    @include('mobile.partials.js')

</body>

</html>
