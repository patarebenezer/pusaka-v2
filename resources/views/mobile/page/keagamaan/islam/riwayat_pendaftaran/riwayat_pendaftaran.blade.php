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

    .bandage {
        display: inline-block;
        padding: 0.25em 0.4em;
        font-size: 75%;
        font-weight: 700;
        line-height: 1;
        text-align: center;
        white-space: nowrap;
        vertical-align: baseline;
        background-color: #EAEAEA;
        width: 62px;
    }

    .bandage-rounded {
        padding-right: 0.6em;
        padding-left: 0.6em;
        border-radius: 10rem;
    }

    .active-bandage {
        background-color: #9B9B9B !important;
        color: white;
    }

    .item_list {
        display: flex;
    }

    .sub_item_detail {
        margin-left: 10px;
    }

    .date_detail {
        position: relative;
        margin-left: auto;
    }
</style>

<body>

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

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
                                            <a href="{{ route('public.keagamaan') }}">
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

            <div class="section-gap-top-70 ph-15px">

                <div>
                    <div
                        style="padding-bottom: 10px; margin-top: -10px; padding-top: 10px; position: fixed; z-index: 100; background-color: white; width: 100%; box-shadow: 0 6px 6px rgb(0 0 0 / 5%); margin-left: -15px; padding-left: 15px;">
                        <a href="{{ route('profile.profile') }}">
                            <button type="button" class="btn tabs" style="font-weight: bold">
                                Profile
                            </button>
                        </a>
                        <a href="{{ route('registered.riwayat_pendaftaran.index', 'semua') }}">
                            <button class="btn tabs tabs-active" style="font-weight: bold">
                                Riwayat Pengajuan
                            </button>
                        </a>
                        <div class="nav-section" style="margin-top: 10px">
                            <div class="container">
                                <div class="area-nav">
                                    <a href="{{ route('registered.riwayat_pendaftaran.index', 'semua') }}"
                                        class="btn bandage bandage-rounded {{ Request::path() == 'riwayat_pendaftaran/semua' ? 'active-bandage' : null }}">Semua</a>
                                    <a href="{{ route('registered.riwayat_pendaftaran.index', 'nikah') }}"
                                        class="btn bandage bandage-rounded {{ Request::path() == 'riwayat_pendaftaran/nikah' ? 'active-bandage' : null }}">Simkah</a>
                                    <a href="{{ route('registered.riwayat_pendaftaran.index', 'haji') }}"
                                        class="btn bandage bandage-rounded {{ Request::path() == 'riwayat_pendaftaran/haji' ? 'active-bandage' : null }}">Haji</a>
                                    <a href="{{ route('registered.riwayat_pendaftaran.index', 'halal') }}"
                                        class="btn bandage bandage-rounded {{ Request::path() == 'riwayat_pendaftaran/halal' ? 'active-bandage' : null }}">Halal</a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="body-section" style="position: relative; top: 120px">
                        <div class="container">
                            <div class="list_history">
                                @if (isset($data) && $data->count() > 0)
                                    @foreach ($data as $item)
                                        <div class="item_list" style="margin-bottom: 15px">
                                            @if ($item->registered_app == 'nikah')
                                                <img src="{{ asset('mobile/assets/images/ic_riwayat_nikah.svg') }}"
                                                    alt="riwayat_nikah_{{ $item->no_referensi_pengajuan }}">
                                            @elseif ($item->registered_app == 'halal')
                                                <img src="{{ asset('mobile/assets/images/ic_riwayat_halal.svg') }}"
                                                    alt="riwayat_halal_{{ $item->no_referensi_pengajuan }}">
                                            @elseif ($item->registered_app == 'haji')
                                                <img src="{{ asset('mobile/assets/images/ic_riwayat_haji.svg') }}"
                                                    alt="riwayat_haji_{{ $item->no_referensi_pengajuan }}">
                                            @endif
                                            <div class="sub_item_detail">
                                                <p style="font-size: 12px; font-weight: 600">Nomor Pendaftaran Anda</p>
                                                <p style="font-size: 14px; font-weight: 600; color: #6B6B6B">
                                                    {{ $item->no_referensi_pengajuan }}</p>
                                                <p style="font-size: 12px">Status : -</p>
                                            </div>
                                            <div class="date_detail">
                                                <p style="font-size: 12px; font-weight: 600; color: #6B6B6B">
                                                    {{ tanggalIndonesia($item->created_at->toDateString()) }}</p>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div style="text-align: center; padding-top: 100px">
                                        <img width="230" height="230"
                                            src="{{ asset('mobile') }}/assets/images/img_data_notfound2.svg"
                                            alt="">
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    @include('mobile.partials.js')

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script></script>

</body>
