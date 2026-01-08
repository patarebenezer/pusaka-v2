<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<style>
    .background_keagamaan {
        background: linear-gradient(180deg, #83D47F 0%, #E4F7FD 70%);
        background-repeat: no-repeat;
        background-attachment: fixed;
    }

    @media (max-width: 375px) {
        .section-content a {
            font-size: 14px;
        }
    }
</style>

<body class="background_keagamaan">


    <main class="main-wrapper">

        <div class="container">

            <!-- ...:::Start Top Tabs:::... -->
            <!-- ...:::Start Navbar Section:::... -->
            <div class="header-section ph-15px navbar-top">
                <div class="container">
                    <!-- Start Navbar Area -->
                    <div class="header-area">
                        <div class="header-top-area header-top-area--style-1">
                            <ul class="event-list">
                                <li>
                                    <div class="login-wrapper">
                                        <div class="section-content ">
                                            <a href="{{ route('public.pendidikan.menu_lembaga_pendidikan') }}"
                                                class="c-white">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="white" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                {{ $title }}
                                            </a>
                                        </div>
                                    </div>
                                </li>
                                {{-- <li class="list-item section-content">
                                    <ul class="list-child">
                                        <li class="list-item">
                                            <a href="#" area-label="User"
                                                class="btn btn--size-33-33 btn--center btn--round offcanvas-toggle offside-menu">
                                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M17.1 12.675L15.6 11.1667V7.44999C15.62 6.06985 15.1399 4.72908 14.2485 3.67527C13.357 2.62146 12.1144 1.92577 10.75 1.71666C9.9582 1.61238 9.15324 1.67817 8.38886 1.90964C7.62448 2.14111 6.91825 2.53293 6.31729 3.05896C5.71634 3.58499 5.23448 4.23314 4.90386 4.96016C4.57325 5.68717 4.40148 6.47633 4.40002 7.27499V11.1667L2.90002 12.675C2.71161 12.8665 2.58384 13.1094 2.53269 13.3732C2.48153 13.6369 2.50927 13.9099 2.61242 14.158C2.71557 14.4061 2.88956 14.6183 3.11265 14.7681C3.33573 14.9178 3.59801 14.9985 3.86669 15H6.66669V15.2833C6.70561 16.1293 7.07831 16.9254 7.70312 17.4971C8.32794 18.0688 9.1539 18.3695 10 18.3333C10.8461 18.3695 11.6721 18.0688 12.2969 17.4971C12.9217 16.9254 13.2944 16.1293 13.3334 15.2833V15H16.1334C16.402 14.9985 16.6643 14.9178 16.8874 14.7681C17.1105 14.6183 17.2845 14.4061 17.3876 14.158C17.4908 13.9099 17.5185 13.6369 17.4674 13.3732C17.4162 13.1094 17.2884 12.8665 17.1 12.675ZM11.6667 15.2833C11.6205 15.6842 11.4214 16.0517 11.1109 16.3094C10.8004 16.5671 10.4025 16.6951 10 16.6667C9.59753 16.6951 9.1996 16.5671 8.88913 16.3094C8.57865 16.0517 8.37957 15.6842 8.33335 15.2833V15H11.6667V15.2833ZM4.59169 13.3333L5.57502 12.35C5.73099 12.1949 5.85474 12.0106 5.93912 11.8075C6.02351 11.6044 6.06686 11.3866 6.06669 11.1667V7.27499C6.06714 6.71283 6.18784 6.15726 6.42068 5.64558C6.65352 5.13391 6.99312 4.67795 7.41669 4.30833C7.83454 3.92973 8.32967 3.64645 8.8678 3.4781C9.40594 3.30975 9.97424 3.26036 10.5334 3.33333C11.4971 3.48981 12.3719 3.98917 12.9966 4.73948C13.6213 5.48978 13.954 6.44052 13.9334 7.41666V11.1667C13.9321 11.386 13.9741 11.6034 14.0571 11.8065C14.14 12.0096 14.2622 12.1943 14.4167 12.35L15.4084 13.3333H4.59169Z"
                                                        fill="white" />
                                                </svg>
                                            </a>
                                        </li>
                                        <li class="list-item">
                                            <a href="{{ route('public.login') }}"
                                                class="btn btn--size-33-33 btn--center btn--round offcanvas-toggle offside-menu">
                                                <svg width="20" height="20" viewBox="0 0 20 20" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M10 9.16667C10.6593 9.16667 11.3038 8.97117 11.8519 8.6049C12.4001 8.23863 12.8273 7.71803 13.0796 7.10895C13.3319 6.49986 13.3979 5.82964 13.2693 5.18303C13.1407 4.53643 12.8232 3.94249 12.357 3.47631C11.8909 3.01014 11.2969 2.69267 10.6503 2.56405C10.0037 2.43543 9.3335 2.50144 8.72441 2.75374C8.11532 3.00603 7.59473 3.43327 7.22846 3.98143C6.86218 4.5296 6.66669 5.17406 6.66669 5.83333C6.66669 6.71739 7.01788 7.56524 7.643 8.19036C8.26812 8.81548 9.11597 9.16667 10 9.16667ZM10 4.16667C10.3297 4.16667 10.6519 4.26442 10.926 4.44755C11.2001 4.63069 11.4137 4.89099 11.5398 5.19553C11.666 5.50007 11.699 5.83518 11.6347 6.15849C11.5704 6.48179 11.4116 6.77876 11.1785 7.01185C10.9454 7.24493 10.6485 7.40367 10.3252 7.46798C10.0019 7.53229 9.66676 7.49928 9.36222 7.37313C9.05767 7.24699 8.79737 7.03337 8.61424 6.75928C8.4311 6.4852 8.33335 6.16297 8.33335 5.83333C8.33335 5.39131 8.50895 4.96738 8.82151 4.65482C9.13407 4.34226 9.55799 4.16667 10 4.16667ZM10 10.8333C8.45292 10.8333 6.96919 11.4479 5.87523 12.5419C4.78127 13.6358 4.16669 15.1196 4.16669 16.6667C4.16669 16.8877 4.25448 17.0996 4.41076 17.2559C4.56705 17.4122 4.77901 17.5 5.00002 17.5C5.22103 17.5 5.433 17.4122 5.58928 17.2559C5.74556 17.0996 5.83335 16.8877 5.83335 16.6667C5.83335 15.5616 6.27234 14.5018 7.05374 13.7204C7.83514 12.939 8.89495 12.5 10 12.5C11.1051 12.5 12.1649 12.939 12.9463 13.7204C13.7277 14.5018 14.1667 15.5616 14.1667 16.6667C14.1667 16.8877 14.2545 17.0996 14.4108 17.2559C14.567 17.4122 14.779 17.5 15 17.5C15.221 17.5 15.433 17.4122 15.5893 17.2559C15.7456 17.0996 15.8334 16.8877 15.8334 16.6667C15.8334 15.1196 15.2188 13.6358 14.1248 12.5419C13.0308 11.4479 11.5471 10.8333 10 10.8333Z"
                                                        fill="white" />
                                                </svg>
                                            </a>
                                        </li>
                                    </ul>
                                </li> --}}
                            </ul>
                        </div>
                    </div>
                    <!-- End Navbar Area -->
                </div>
            </div>
            <!-- ...:::End Navbar Section:::... -->


            {{-- @include('mobile.component.loader') --}}

            <!-- ...:::End Top Tabs:::... -->


            <!-- ...:::Start Section:::... -->
            <div class="menu-top-section section-gap-top-70 ph-15px"
                style="padding-top:130px;background: url('{{ asset('mobile') }}/assets/images/banner/illustration_lp_islam.svg') top center ;background-repeat: no-repeat; background-size: 90%;">
                <div class="ph-10px">
                    <div class="product-gallery-details"
                        style="-webkit-box-shadow: 0px 3px 20px rgba(51, 97, 248, 0.05);box-shadow: 0px 3px 20px rgba(51, 97, 248, 0.05); padding: 30px 40px">
                        <div class="catagories-nav-3 nav-col-4">
                            <a href="{{ route('public.pendidikan.lembaga_pendidikan', ['agama' => 'islam', 'jenisLembaga' => 'Madrasah']) }}"
                                align="center">
                                <img class="ic-feature" src="{{ asset('mobile') }}/assets/images/icons/ic_madrasah.svg"
                                    alt="">
                                <div class="text">Madrasah</div>
                            </a>
                            <a href="{{ route('public.pendidikan.lembaga_pendidikan', ['agama' => 'islam', 'jenisLembaga' => 'PP']) }}"
                                align="center">
                                <img class="ic-feature" src="{{ asset('mobile') }}/assets/images/icons/ic_pesantren.svg"
                                    alt="">
                                <div class="text">Pesantren</div>
                            </a>
                            <a href="{{ route('public.pendidikan.lembaga_pendidikan', ['agama' => 'islam', 'jenisLembaga' => 'PDF']) }}"
                                align="center">
                                <img class="ic-feature" src="{{ asset('mobile') }}/assets/images/icons/ic_pdf.svg"
                                    alt="">
                                <div class="text">PDF</div>
                            </a>
                            <a href="{{ route('public.pendidikan.lembaga_pendidikan', ['agama' => 'islam', 'jenisLembaga' => 'SPM']) }}"
                                align="center">
                                <img class="ic-feature" src="{{ asset('mobile') }}/assets/images/icons/ic_spm.svg"
                                    alt="">
                                <div class="text">SPM</div>
                            </a>
                            {{-- <a href='{{ route('public.pendidikan.lembaga_pendidikan', ['agama' => 'islam', 'jenisLembaga' => "Ma'had Aly"]) }}'
                                align="center">
                                <img class="ic-feature" src="{{ asset('mobile') }}/assets/images/icons/ic_mahad.svg"
                                    alt="">
                                <div class="text">Ma'had Aly</div>
                            </a> --}}
                            {{-- <a href="{{ route('public.pendidikan.lembaga_pendidikan', ['agama' => 'islam', 'jenisLembaga' => 'LPQ']) }}"
                                align="center">
                                <img class="ic-feature" src="{{ asset('mobile') }}/assets/images/icons/ic_lpq.svg"
                                    alt="">
                                <div class="text">LPQ</div>
                            </a> --}}
                            {{-- <a href="{{ route('public.pendidikan.lembaga_pendidikan', ['agama' => 'islam', 'jenisLembaga' => 'MDT']) }}"
                                align="center">
                                <img class="ic-feature" src="{{ asset('mobile') }}/assets/images/icons/ic_mdt.svg"
                                    alt="">
                                <div class="text">MDT</div>
                            </a> --}}
                            <a href="{{ route('public.pendidikan.lembaga_pendidikan', ['agama' => 'islam', 'jenisLembaga' => 'PKPPS']) }}"
                                align="center">
                                <img class="ic-feature"
                                    src="{{ asset('mobile') }}/assets/images/icons/ic_kesetaraan.svg" alt="">
                                <div class="text">Kesetaraan</div>
                            </a>
                            <a href="{{ route('public.pendidikan.lembaga_pendidikan', ['agama' => 'islam', 'jenisLembaga' => 'PTKI']) }}"
                                align="center">
                                <img class="ic-feature" src="{{ asset('mobile') }}/assets/images/icons/ic_madrasah.svg"
                                    alt="">
                                <div class="text">PTKI</div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- ...:::End Section:::... -->

        </div>

        <!-- ...:::Start User Event Section:::... -->
        @include('mobile.component.navigation')
        <!-- ...:::End User Event Section:::... -->

    </main>

    @include('mobile.partials.js')



</body>

</html>
