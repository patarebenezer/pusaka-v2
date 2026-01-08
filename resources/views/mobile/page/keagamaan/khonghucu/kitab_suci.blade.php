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
                                            <a href="@if($kitab==null) {{ route('public.agama.khonghucu') }} @else  {{ route('public.agama.kitab_khonghucu') }} @endif">
                                            <svg width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25" stroke="#222222" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            &nbsp;&nbsp;
                                               @if($kitab==null)Kitab Suci - Khonghucu @else {{$kitab}} @endif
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

           
            @if($kitab!=null)

            <div id="flipbook" style="height:600px;"></div>

            @else
                    <ul class="cart-item-list">

                        <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_khonghucu' , ['kitab' => 'Kitab Shi Jing']) }}';" >
                            <div class="image"  style="background-color:transparent;">
                                <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                            </div>
                            <div class="content">
                                <div class="details">
                                    <a class="title">Kitab Shi Jing</a>
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>
                        </li>

                        <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_khonghucu' , ['kitab' => 'Kitab Shu Jing']) }}';"  >
                            <div class="image"  style="background-color:transparent;">
                                <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                            </div>
                            <div class="content">
                                <div class="details">
                                    <a class="title">Kitab Shu Jing</a>
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>
                        </li>

                        <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_khonghucu' , ['kitab' => 'Kitab Sishu']) }}';" >
                            <div class="image"  style="background-color:transparent;">
                                <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                            </div>
                            <div class="content">
                                <div class="details">
                                    <a class="title">Kitab Sishu</a>
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>
                        </li>

                        <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_khonghucu' , ['kitab' => 'Kitab Xiao Jing']) }}';"  >
                            <div class="image"  style="background-color:transparent;">
                                <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                            </div>
                            <div class="content">
                                <div class="details">
                                    <a class="title">Kitab Xiao Jing</a>
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>
                        </li>

                        <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_khonghucu' , ['kitab' => 'Kitab Yi Jing']) }}';" >
                            <div class="image"  style="background-color:transparent;">
                                <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                            </div>
                            <div class="content">
                                <div class="details">
                                    <a class="title">Kitab Yi Jing</a>
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6 3L12 9L6 15" stroke="#42CAB4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </div>
                        </li>

                        <li class="menu-list-item" onclick="location.href='{{ route('public.agama.kitab_khonghucu' , ['kitab' => 'Li Ji']) }}';"  >
                            <div class="image"  style="background-color:transparent;">
                                <img width="20" height="20" src="{{ asset('mobile') }}/assets/images/snow.svg" alt="">
                            </div>
                            <div class="content">
                                <div class="details">
                                    <a class="title">Li Ji</a>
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

        var url = "";
        @if($kitab=='Kitab Shi Jing')
            var url = "{!! asset('kitab/kitab_umat_khonghucu/kitab_shi_jing.pdf') !!}";
        @elseif($kitab=='Kitab Shu Jing')
            var url = "{!! asset('kitab/kitab_umat_khonghucu/kitab_shu_jing.pdf') !!}";
        @elseif($kitab=='Kitab Sishu')
            var url = "{!! asset('kitab/kitab_umat_khonghucu/kitab_sishu.pdf') !!}";
        @elseif($kitab=='Kitab Xiao Jing')
            var url = "{!! asset('kitab/kitab_umat_khonghucu/kitab_xiao_jing.pdf') !!}";
        @elseif($kitab=='Kitab Yi Jing')
            var url = "{!! asset('kitab/kitab_umat_khonghucu/kitab_yi_jing_final.pdf') !!}";
        @elseif($kitab=='Li Ji')
            var url = "{!! asset('kitab/kitab_umat_khonghucu/li_ji.pdf') !!}";
        @endif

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
            pdfUrl: url,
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