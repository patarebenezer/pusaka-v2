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
                                            <a href="{{ url()->previous() }}">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#222222" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                {{ $title }}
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

            <div class="section-gap-top-50 ph-15px" style="background: #F8F8F8; padding-bottom: 5px">

                @if ($jenis == 'beasiswa')
                    <img style="width:100%;object-fit: cover;border-radius:20px;margin-bottom:10px;background:#F5F5F5;
                margin-top:30px;"
                        height="180" src="{{ asset('default_beasiswa.png') }}" alt="thumbnail_beasiswa">
                @else
                    <img style="width:100%;object-fit: cover;border-radius:20px;margin-bottom:10px;background:#F5F5F5;
                margin-top:30px;"
                        height="180" src="{{ $thumbnail }}" alt="thumbnail">
                @endif

                @if ($jenis != 'pelatihan')
                    @if ($jenis == 'beasiswa')
                        <h4>{{ $dataBantuan->nama_beasiswa }}</h4>
                    @else
                        <h4>{{ $dataBantuan->nama_bantuan }}</h4>
                    @endif

                    <p style="margin-top:10px">
                        <i class="far fa-calendar-alt" style="margin-right:5px"></i>
                        {{ $dataBantuan->tanggal_pembukaan != '' ? date('d M Y', strtotime($dataBantuan->tanggal_pembukaan)) : '-' }}
                        s/d
                        {{ $dataBantuan->tanggal_penutupan != '' ? date('d M Y', strtotime($dataBantuan->tanggal_penutupan)) : '-' }}
                    </p>

                    <div
                        style="background:#FFFFFF;
                        margin-top:20px;border-radius:10px;
                        padding:15px 15px 0px 15px;
                        margin-bottom: 20px;">
                        <h4>Waktu Pendaftaran</h4>
                        <p>Tanggal Pendaftaran:
                            {{ $dataBantuan->tanggal_pembukaan != '' ? date('d M Y', strtotime($dataBantuan->tanggal_pembukaan)) : '-' }}<br>
                            Akhir Pendaftaran:
                            {{ $dataBantuan->tanggal_penutupan != '' ? date('d M Y', strtotime($dataBantuan->tanggal_penutupan)) : '-' }}
                        </p>
                        <br>
                        <h4>Target Penerima</h4>
                        <p>{{ $dataBantuan->target_penerima_bantuan ?? '-' }}</p>
                        <br>
                        <h4>Kuota Penerima</h4>
                        <p>{{ $dataBantuan->kuota_penerima ?? '-' }}</p>
                        <br>
                        <h4>Deskripsi</h4>
                        <p>{!! $dataBantuan->deskripsi !!}</p>
                        <br>

                        {{-- @isset($dataBantuan->juknis_link)
                            <a href="{{ $dataBantuan->juknis_link }}"
                                class="btn btn--block btn--radius btn--size-xlarge btn--color-white btn--bg-maya-green-costume text-center"
                                style="margin-top:20px;width:100%;">Daftar</a>
                        @endisset --}}

                        @isset($dataBantuan->registration_url)
                            <a href="{{ $dataBantuan->registration_url }}"
                                class="btn btn--block btn--radius btn--size-xlarge btn--color-white btn--bg-maya-green-costume text-center"
                                style="margin-top:20px;width:100%;">Daftar</a>
                        @endisset

                        @isset($dataBantuan->file_url)
                            <a href="{{ $fileJuknis }}" class="btn btn--block btn--radius btn--size-xlarge text-center"
                                style="margin-top:10px;width:100%;border:2px solid #4271DB;color:#4271DB;margin-bottom:20px">
                                <b>
                                    <svg width="16" height="15" viewBox="0 0 16 15" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_4613_69720)">
                                            <path
                                                d="M12.3752 11.25C12.9553 11.25 13.5117 11.0195 13.922 10.6093C14.3322 10.1991 14.5627 9.64266 14.5627 9.0625C14.5627 8.48234 14.3322 7.92594 13.922 7.5157C13.5117 7.10547 12.9553 6.875 12.3752 6.875H11.7502C11.8414 6.46872 11.8428 6.05026 11.7543 5.6435C11.6658 5.23674 11.4891 4.84965 11.2344 4.50433C10.9797 4.15901 10.6519 3.86223 10.2697 3.63092C9.88758 3.39962 9.45854 3.23833 9.00712 3.15625C8.5557 3.07417 8.09074 3.07292 7.63879 3.15257C7.18683 3.23222 6.75673 3.3912 6.37304 3.62045C5.59815 4.08343 5.05935 4.80449 4.87518 5.625C4.2089 5.59831 3.55364 5.794 3.0216 6.17856C2.48955 6.56312 2.11382 7.11264 1.95872 7.73302C1.80363 8.35339 1.87882 9.00605 2.17143 9.57924C2.46403 10.1524 2.95585 10.6105 3.56268 10.875M8.00018 8.12503V13.75M8.00018 13.75L6.12518 11.875M8.00018 13.75L9.87518 11.875"
                                                stroke="#4271DB" stroke-linecap="round" stroke-linejoin="round" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_4613_69720">
                                                <rect width="15" height="15" fill="white"
                                                    transform="translate(0.5)" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                    Unduh Juknis
                                </b>
                            </a>
                        @endisset
                        {{-- @isset($dataBantuan->file_url)
                            <a href="{{ $dataBantuan->file_url }}"
                                class="btn btn--block btn--radius btn--size-xlarge btn--color-white btn--bg-red-orange text-center"
                                style="margin-top:20px;width:100%;">Unduh File Petunjuk Teknis</a>
                        @endisset --}}

                    </div>
                @else
                    <h4>{{ $dataBantuan->nama_diklat_nama }}</h4>

                    <p>{{ date('d M Y', strtotime($dataBantuan->tanggal_mulai)) }} s/d
                        {{ date('d M Y', strtotime($dataBantuan->tanggal_selesai)) }}</p>
                    <div style="background:#FFFFFF;margin-top:10px;border-radius:10px;padding:10px;">
                        <h4>Waktu Pelaksanaan</h4>
                        <p>Tanggal Mulai: {{ date('d M Y', strtotime($dataBantuan->tanggal_mulai)) }}<br>
                            Tanggal Selesai : {{ date('d M Y', strtotime($dataBantuan->tanggal_selesai)) }}</p>
                        <br>
                        <h4>Target Penerima Pelatihan</h4>
                        <p>{{ $dataBantuan->pola_diklat_tipe_value ?? '-' }}</p>
                        <br>
                        <h4>Penyelenggara</h4>
                        <p>{{ $dataBantuan->penyelenggara_diklat_value ?? '-' }}</p>
                        <br>
                        <h4>Tempat Penyelenggara</h4>
                        <p>{{ $dataBantuan->tempat_penyelenggara_nama ?? '-' }}</p>
                    </div>
                @endif

            </div>
        </div>
    </main>

    @include('mobile.partials.js')

</body>

</html>
