<!-- ...:::Start Navbar Section:::... -->
<div class="header-section ph-15px navbar-top-white" style="background: linear-gradient(268.91deg, #7D29E8 0%, #298DE8 101.57%);">
    <div style="background-image: url('{{ asset("mobile/assets/images/icon_pendaftaran_haji.svg") }}'); background-repeat: no-repeat; height: 89px; width: 67px; position: absolute; top: 39px; left: 75%;"></div>
    <div class="container" style="padding-top: 70px;">
        <!-- Start Navbar Area -->
        <div class="header-area">
            <div class="header-top-area header-top-area--style-1">
                <ul class="event-list">
                    <li>
                        <div class="login-wrapper">
                            <div class="section-content">
                                @if ($url_back == '')
                                <a style="color: white">
                                    {{ $title ?? '' }}
                                </a>
                                @else
                                <a href="{{ $url_back }}" style="color: white">
                                    <svg width="18" height="16" viewBox="0 0 18 16">
                                        <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                            stroke="white" stroke-width="1.5" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                    &nbsp;&nbsp;
                                    {{ $title ?? '' }}
                                </a>
                                @endif

                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>
<!-- ...:::End Navbar Section:::... -->
