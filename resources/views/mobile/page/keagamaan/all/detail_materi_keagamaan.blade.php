<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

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
}

.normal{
        font-size: 16px;
        line-height: 20px;
}

    p{
        margin-top:8px;
    }
</style>


<body>
   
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
                                            <a href="{{ route('public.agama.materi_keagamaan' , ['agama' => $agama ]) }}">
                                            <svg width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25" stroke="#222222" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            &nbsp;&nbsp;
                                           {{$materiKeagamaan->title}}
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

                     
                <img  style="width:100%; border-radius:20px;margin-bottom:10px;" height="230" src="{{$materiKeagamaan->image->thumbnail}}" alt="">

                <hr>

                <?php echo $materiKeagamaan->content?>

            </div>

        </div>

    </main>

    @include('mobile.partials.js')

    <script>
      
        $(document).ready(function() {
            $("p").each(function () {
                if ($(this).css("text-align") == "right") { 
                    $(this).addClass("arabic"); 
                }else{
                    $(this).addClass("normal"); 
                }
            });
        });

    </script>

</body>

</html>