<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')


<body>

<style>
@font-face {
    font-family: OmarNaskh;
    src: url('{{ asset('OmarNaskh.ttf') }}');
}

.arabic{
    font-size: 25px;
    line-height: 48px;
    font-family: OmarNaskh;
    font-weight: normal;
    text-align: right;
    direction: rtl;
}
</style>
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
                                            <a href="{{ url()->previous() }}">
                                            <svg width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25" stroke="#222222" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            &nbsp;&nbsp;
                                            Pilihan Doa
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

                     
                <p style="font-size:16px;">
                     -  {{$request->label}}
                </p>

                <hr>

                @if($agama=="islam")
                <div class="arabic"><?php echo $dataDoa->arabic?></div>
                @endif

                <?php echo $dataDoa->transliteration?>

            
                <hr>
                <?php echo $dataDoa->translation?>

                <hr>
                <p> Penjelasan : </p>
                <?php echo $deskripsiDoa?>
               

            </div>

        </div>

    </main>

    @include('mobile.partials.js')

</body>

</html>