<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')

<body>

    <link rel="stylesheet" type="text/css" href="{{ asset('mobile/calendar2/css/evo-calendar.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('mobile/calendar2/css/evo-calendar.orange-coral.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('mobile/calendar2/css/evo-calendar.midnight-blue.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('mobile/calendar2/css/evo-calendar.royal-navy.min.css') }}">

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
                                            <a href="{{ route('public.keagamaan') }}">
                                            <svg width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25" stroke="#222222" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            </a>
                                            &nbsp;&nbsp;
                                                Kalender Hari Besar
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


        </div>

        <div class="section-gap-top-80" style="margin-left:20px;margin-right:20px;">

                <div id="evoCalendar"></div>
            
        </div>

    </main>


    @include('mobile.partials.js')
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.4.1/dist/jquery.min.js"></script>
    <script src="{{ asset('mobile/calendar2/js/evo-calendar.min.js') }}"></script>

    <script>

       
        <?php
            $event = json_encode($dataFix);
            echo "var event = ". $event . ";\n";
        ?>

        $(document).ready(function() {
            $("#evoCalendar").evoCalendar({
                theme: "Royal Navy",
                format: "MM dd, yyyy",
                titleFormat: "MM",
                eventHeaderFormat:'MM d, yyyy',
                calendarEvents: event
            });
        });
    </script>


</body>

</html>