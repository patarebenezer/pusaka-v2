<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<body>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <link
        href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"
        rel="stylesheet"
    />

    <main class="main-wrapper">

        <div class="detail container">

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
                                            <a href="{{ route('public.training.index') }}">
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
                                                Pelatihan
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

            <div
                class="section-gap-top-50 ph-15px"
                style="background: #F8F8F8; padding-bottom: 5px"
            >

                <img
                    src="{{ $data->path_thumbnail }}"
                    alt="thumbnail"
                    style="width:100%;object-fit: cover;border-radius:20px;margin-bottom:10px;background:#F5F5F5;
                margin-top:30px;"
                    height="180"
                >

            </div>

            <div style="background:#FFFFFF;margin-top:10px;border-radius:10px;padding:10px;">
                <h4>{{ $data->judul_pelatihan }}</h4>
                <hr>
                <h5 class="col-sm-3">Tanggal Pendaftaran</h5>
                <p class="col-sm-9">{{ $data->tanggal_pendaftaran }}</p>
                <br>
                <h5 class="col-sm-3">Tanggal Pelatihan</h5>
                <p class="col-sm-9">{{ $data->tanggal_pelatihan }}</p>
                <br>
                <h5 class="col-sm-3">Penyelenggara</h5>
                <p class="col-sm-9">{{ $data->penyelenggara }}</p>
                <br>
                <h5 class="col-sm-3">Persyaratan</h5>
                <p class="col-sm-9">{!! $data->persyaratan !!}</p>
            </div>

            <div style="background:#FFFFFF;margin-top:10px;border-radius:10px;padding:10px;">
                <h4>Materi</h4>
                <hr>
                <ol>
                    @forelse ($data->m_modul_pelatihan as $item)
                        <h5>{{ $loop->iteration }}. {{ $item->judul_modul }}</h5>
                        @forelse ($item->m_sub_modul_pelatihan as $value)
                            <p> - {{ $value->judul }}</p>
                        @empty
                        @endforelse
                    @empty
                    @endforelse
                </ol>
            </div>

            <hr>
            <a
                class="btn btn--bg-blue-costume"
                href="{{ route('public.training.register', ['id' => $data->id]) }}"
                style="display: block; color: #FFFFFF"
            >
                {{ __('Register') }}
            </a>
            <br>
            <br>
        </div>
    </main>

    @include('sweetalert::alert')
    @include('mobile.partials.js')

</body>

</html>
