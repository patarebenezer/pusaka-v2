<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<style>

.responsive-iframe {
  width: 100%;
  height: 200px;
}

</style>


<body>
    
    <link rel="stylesheet" type="text/css" href="{{ asset('flipbook/min_version/ipages.min.css') }}">
   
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
                                            <a href="@if($request->jenis!=null) {{ route('public.agama.kitab_buddha') }}  @else {{ route('public.agama.buddha') }} @endif">
                                            <svg width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25" stroke="#222222" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            &nbsp;&nbsp;
                                            @if($request->jenis!=null) {{$title}} @else Kitab Suci - Buddha @endif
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

                @if($request->jenis!=null)

                    <div id="flipbook" style="height:600px;"></div>

                @else
                        <ul class="cart-item-list">

                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=YAMAKA-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">YAMAKA VAGGA - Syair Berpasangan</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>


                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=APPAMĀDA-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">APPAMĀDA VAGGA - Kewaspadaan</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>


                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=CITTA-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">CITTA VAGGA - Pikiran</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>

                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=PUPHA-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">PUPHA VAGGA - Bunga-bunga</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>

                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=BĀLA-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">BĀLA VAGGA - Orang Bodoh</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>


                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=PAṆḌITA-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">PAṆḌITA VAGGA - Orang Bijaksana</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>


                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=ARAHANTA-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">ARAHANTA VAGGA - Arahat</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>


                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=SAHASSA-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">SAHASSA VAGGA - Ribuan</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>

                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=PĀPA-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">PĀPA VAGGA - Kejahatan</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>

                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=DAṆḌA-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">DAṆḌA VAGGA - Hukuman</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>


                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=JARĀ-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">JARĀ VAGGA - Usia Tua</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>


                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=ATTA-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">ATTA VAGGA - Diri Sendiri</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>


                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=LOKA-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">LOKA VAGGA - Dunia</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>

                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=BUDDHA-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">BUDDHA VAGGA - Buddha</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>


                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=SUKHA-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">SUKHA VAGGA - Kebahagiaan</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>


                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=PIYA-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">PIYA VAGGA - Kecintaan</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>


                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=KODHA-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">KODHA VAGGA - Kemarahan</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>


                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=MALA-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">MALA VAGGA - Noda-noda</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>

                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=DHAMMAṬṬHA-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">DHAMMAṬṬHA VAGGA - Orang Adil</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>


                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=MAGGA-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">MAGGA VAGGA - Jalan</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>

                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=PAKIṆṆAKA-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">PAKIṆṆAKA VAGGA - Bunga Rampai</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>


                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=NIRAYA-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">NIRAYA VAGGA - Neraka</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>


                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=NĀGA-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">NĀGA VAGGA - Gajah</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>


                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=TANHĀ-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">TANHĀ VAGGA - Nafsu Keinginan</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>


                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=BHIKKHU-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">BHIKKHU VAGGA - Bhikkhu</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>


                            <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_buddha') }}?jenis=BRĀHMAṆA-VAGGA';" >
                                <div class="image"  style="background-color:transparent;">
                                    <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                                </div>
                                <div class="content">
                                    <div class="details">
                                        <a class="title">BRĀHMAṆA VAGGA - Brahmana</a>
                                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </div>
                                </div>
                            </li>

                        </ul>

                @endif
                
            </div>

        </div>

    </main>

    @include('mobile.partials.js')
    <script type="text/javascript" src="{{ asset('flipbook/min_version/pdf.min.js') }}"></script>
    <script type="text/javascript" src="{{ asset('flipbook/min_version/jquery.ipages.min.js') }}"></script>
    <script>
    $(document).ready(function() {
        var options = {
            responsive:true,
            autoFit:true,
            autoHeight: false,
            mouseWheelZoom: false,
            bookEngine: 'OnePageFlip',
            preloadNeighbours: true,
            flipSound: true,
            zoom:1.1,
            padding:{
                top:30,
                left:10,
                right:10,
                bottom:70
            },
            pdfUrl: "{!! $linkKitab !!}",
            pdfAutoCreatePages: true,
            pdfBookSizeFromDocument: true,
            toolbarControls: [
                {type:'share',        active:true},
                {type:'sound',        active:true, optional: false},
                {type:'outline',      active:false},
                {type:'thumbnails',   active:true},
                {type:'gotofirst',    active:true},
                {type:'prev',         active:true},
                {type:'pagenumber',   active:true},
                {type:'next',         active:true},
                {type:'gotolast',     active:true},
                {type:'zoom-in',      active:true},
                {type:'zoom-out',     active:true},
                {type:'zoom-default', active:false},
                {type:'optional',     active:false},
                {type:'fullscreen',   active:true},
            ],

            autoEnableThumbnails: false, // Show/hide the thumbnails controls after the book init
            autoEnableShare: false, // Show/hide the share dialog box after the book init

        };

        $('#flipbook').ipages(options);

        // Events
        $('#flipbook').on('ipages:ready', function(e, plugin) {
            console.log('event:ready');

            $('.ipgs-bookmark.ipgs-folded').on('click', function (e) {
                closeFullscreen();
                var link = $(this).data('link');

                if (link.includes('youtube')) {
                    link = link.replace('watch?v=','embed/');
                    $('.modal-video iframe').attr('src', link);
                    $('.modal-video').modal('show');
                }else{
                    window.open(link, '_blank');
                }
            });
        });

        $('#flipbook').on('ipages:showpage', function(e, plugin, page) {
            console.log('event:showpage [' + page + ']');
        });

        $('#flipbook').on('ipages:hidepage', function(e, plugin, page) {
            console.log('event:hidepage [' + page + ']');
        });

        function closeFullscreen() {
            if( window.innerHeight == screen.height) {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                } else if (document.webkitExitFullscreen) { /* Safari */
                    document.webkitExitFullscreen();
                } else if (document.msExitFullscreen) { /* IE11 */
                    document.msExitFullscreen();
                }
            }
        }
    });
    </script>


</body>

</html>