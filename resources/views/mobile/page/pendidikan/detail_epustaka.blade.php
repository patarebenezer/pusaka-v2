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

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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
                                            <a href="{{ route('public.pendidikan.epustaka') }} ">
                                            <svg width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25" stroke="#222222" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            &nbsp;&nbsp;
                                               Detail Buku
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
                <div id="flipbook" style="height:600px;"></div>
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
            pdfUrl: @if($bukuPelajaran->source=="cendikia") "https://pusaka.s3.ap-southeast-3.amazonaws.com/public/file_buku_cendikia/{!! $bukuPelajaran->path_buku !!}"  @else  "{!! config('do.url') !!}{!! $bukuPelajaran->path_buku !!}" @endif,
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