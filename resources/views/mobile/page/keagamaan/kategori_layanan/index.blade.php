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
                                            <a href="{{ url('/') }}">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#222222" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                {{ $data->name }}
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

            <div class="ph-15px" style="margin-top: 80px">
                <div class="product-gallery-details"
                    style="-webkit-box-shadow: 0px 3px 20px rgba(51, 97, 248, 0.05);box-shadow: 0px 3px 20px rgba(51, 97, 248, 0.05);">
                    <div class="catagories-nav-3">
                        @foreach ($menuPublik as $item)
                        <a href="{{ count($item->descendants) > 0 ? route('public.sub-menu-publik-mobile', $item->id) : $item->link }}" align="center">
                            <img class="ic-feature"
                                src="{{'https://pusaka.s3.ap-southeast-3.amazonaws.com/public'.$item->icon }}"
                                alt="">
                            <div class="text">{{ $item->title }}</div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>


        </div>

    </main>

    {{-- @include('mobile.partials.js') --}}


    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        // In your Javascript (external .js resource or <script> tag)
        $(document).ready(function() {
            $('.between-input-item-select').select2();
        });
    </script>

</body>

</html>
