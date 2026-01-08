<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')


<body>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <main class="main-wrapper">

        <div class="container">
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
                                            <a href="@if($jenis=='bantuan') {{ route('public.agama.menu_type_bantuan',[$jenis]) . '?agama=islam' }}  @elseif($jenis=='beasiswa') {{ route('public.agama.menu_bantuan',[$jenis]) }}  @elseif($jenis=='rekap-bantuan') {{ route('public.agama.menu_type_rekap_bantuan',['islam']) }}  @elseif($jenis=='rekap-beasiswa') {{ route('public.agama.menu_rekap_beasiswa') }} @endif">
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

            @if ($jenis == 'bantuan')
            <div class="section-gap-top-50 ph-15px">
                    <div class="product-gallery-details"
                        style="-webkit-box-shadow: 0px 3px 20px rgba(51, 97, 248, 0.05);box-shadow: 0px 3px 20px rgba(51, 97, 248, 0.05);">
                        <div class="catagories-nav-3">
                            <a href="{{ route('public.agama.bantuan', [$jenis]) }}?agama=islam&type=pendidikan&pendis=MADRASAH"
                                align="center">
                                <img class="ic-feature" src="{{ asset('mobile') }}/assets/images/icons/ic_pendis_madrasah.svg"
                                    alt="">
                                <div class="text">Madrasah</div>
                            </a>
                            <a href="{{ route('public.agama.bantuan',[$jenis]) }}?agama=islam&type=pendidikan&pendis=PD-PONTREN"
                                align="center">
                                <img class="ic-feature" src="{{ asset('mobile') }}/assets/images/icons/ic_pendis_pd_pontren.svg"
                                    alt="">
                                <div class="text">PD-PONTREN</div>
                            </a>
                            <a href="{{ route('public.agama.bantuan', [$jenis]) }}?agama=islam&type=pendidikan&pendis=PAI"
                                align="center">
                                <img class="ic-feature" src="{{ asset('mobile') }}/assets/images/icons/ic_pendis_pai.svg"
                                    alt="">
                                <div class="text">PAI</div>
                            </a>
                            <a href="{{ route('public.agama.bantuan', [$jenis]) }}?agama=islam&type=pendidikan&pendis=PTKI"
                                align="center">
                                <img class="ic-feature" src="{{ asset('mobile') }}/assets/images/icons/ic_pendis_ptki.svg"
                                    alt="">
                                <div class="text">PTKI</div>
                            </a>
                        </div>
                    </div>
                </div>
            @elseif ($jenis == 'beasiswa')
                <div class="section-gap-top-50 ph-15px">
                    <div class="product-gallery-details"
                        style="-webkit-box-shadow: 0px 3px 20px rgba(51, 97, 248, 0.05);box-shadow: 0px 3px 20px rgba(51, 97, 248, 0.05);">
                        <div class="catagories-nav-3">
                            <a href="{{ route('public.agama.bantuan', [$jenis]) }}?agama=islam&pendis=MADRASAH"
                                align="center">
                                <img class="ic-feature" src="{{ asset('mobile') }}/assets/images/icons/ic_pendis_madrasah.svg"
                                    alt="">
                                <div class="text">Madrasah</div>
                            </a>
                            <a href="{{ route('public.agama.bantuan',[$jenis]) }}?agama=islam&pendis=PD-PONTREN"
                                align="center">
                                <img class="ic-feature" src="{{ asset('mobile') }}/assets/images/icons/ic_pendis_pd_pontren.svg"
                                    alt="">
                                <div class="text">PD-PONTREN</div>
                            </a>
                            <a href="{{ route('public.agama.bantuan', [$jenis]) }}?agama=islam&pendis=PAI"
                                align="center">
                                <img class="ic-feature" src="{{ asset('mobile') }}/assets/images/icons/ic_pendis_pai.svg"
                                    alt="">
                                <div class="text">PAI</div>
                            </a>
                            <a href="{{ route('public.agama.bantuan', [$jenis]) }}?agama=islam&pendis=PTKI"
                                align="center">
                                <img class="ic-feature" src="{{ asset('mobile') }}/assets/images/icons/ic_pendis_ptki.svg"
                                    alt="">
                                <div class="text">PTKI</div>
                            </a>
                        </div>
                    </div>
                </div>
            @elseif ($jenis == 'rekap-bantuan')
                <div class="section-gap-top-50 ph-15px">
                    <div class="product-gallery-details"
                        style="-webkit-box-shadow: 0px 3px 20px rgba(51, 97, 248, 0.05);box-shadow: 0px 3px 20px rgba(51, 97, 248, 0.05);">
                        <div class="catagories-nav-3">
                            <a href="{{ route('public.agama.rekap_bantuan',['agama'=>'islam']) }}?type=pendidikan&pendis=MADRASAH"
                                align="center">
                                <img class="ic-feature" src="{{ asset('mobile') }}/assets/images/icons/ic_pendis_madrasah.svg"
                                    alt="">
                                <div class="text">Madrasah</div>
                            </a>
                            <a href="{{ route('public.agama.rekap_bantuan',['agama'=>'islam']) }}?type=pendidikan&pendis=PD-PONTREN"
                                align="center">
                                <img class="ic-feature" src="{{ asset('mobile') }}/assets/images/icons/ic_pendis_pd_pontren.svg"
                                    alt="">
                                <div class="text">PD-PONTREN</div>
                            </a>
                            <a href="{{ route('public.agama.rekap_bantuan',['agama'=>'islam']) }}?type=pendidikan&pendis=PAI"
                                align="center">
                                <img class="ic-feature" src="{{ asset('mobile') }}/assets/images/icons/ic_pendis_pai.svg"
                                    alt="">
                                <div class="text">PAI</div>
                            </a>
                            <a href="{{ route('public.agama.rekap_bantuan',['agama'=>'islam']) }}?type=pendidikan&pendis=PTKI"
                                align="center">
                                <img class="ic-feature" src="{{ asset('mobile') }}/assets/images/icons/ic_pendis_ptki.svg"
                                    alt="">
                                <div class="text">PTKI</div>
                            </a>
                        </div>
                    </div>
                </div>
                @elseif ($jenis == 'rekap-beasiswa')
                <div class="section-gap-top-50 ph-15px">
                    <div class="product-gallery-details"
                        style="-webkit-box-shadow: 0px 3px 20px rgba(51, 97, 248, 0.05);box-shadow: 0px 3px 20px rgba(51, 97, 248, 0.05);">
                        <div class="catagories-nav-3">
                            <a href="{{ route('public.agama.rekap_beasiswa',['agama'=>'islam']) }}?pendis=MADRASAH"
                                align="center">
                                <img class="ic-feature" src="{{ asset('mobile') }}/assets/images/icons/ic_pendis_madrasah.svg"
                                    alt="">
                                <div class="text">Madrasah</div>
                            </a>
                            <a href="{{ route('public.agama.rekap_beasiswa',['agama'=>'islam']) }}?pendis=PD-PONTREN"
                                align="center">
                                <img class="ic-feature" src="{{ asset('mobile') }}/assets/images/icons/ic_pendis_pd_pontren.svg"
                                    alt="">
                                <div class="text">PD-PONTREN</div>
                            </a>
                            <a href="{{ route('public.agama.rekap_beasiswa',['agama'=>'islam']) }}?pendis=PAI"
                                align="center">
                                <img class="ic-feature" src="{{ asset('mobile') }}/assets/images/icons/ic_pendis_pai.svg"
                                    alt="">
                                <div class="text">PAI</div>
                            </a>
                            <a href="{{ route('public.agama.rekap_beasiswa',['agama'=>'islam']) }}?pendis=PTKI"
                                align="center">
                                <img class="ic-feature" src="{{ asset('mobile') }}/assets/images/icons/ic_pendis_ptki.svg"
                                    alt="">
                                <div class="text">PTKI</div>
                            </a>
                        </div>
                    </div>
                </div>
            @endif


        </div>

    </main>

    @include('mobile.partials.js')


</body>

</html>
