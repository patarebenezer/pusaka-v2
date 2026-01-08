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

    <main class="main-wrapper">

        <div class="container">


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
                                            <a href="{{ url()->previous()}}">
                                                <svg width="18" height="16" viewBox="0 0 18 16" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25"
                                                        stroke="#222222" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                                &nbsp;&nbsp;
                                                {{ ucwords(str_replace('-', ' ', $title)) }}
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

                @if ($title == 'pendaftaran-haji' || $title == 'pendaftaran-umroh' || $title == 'pendaftaran-haji-khusus')
                    <div style="color:#6370E7;text-align: justify;margin-left:20px;margin-right:20px;">
                        <?php echo $dataPanduan; ?>
                    </div>
                @else
                    <iframe class="responsive-iframe"
                        src="@if ($dataPanduan != null) {{ $dataPanduan->pdf_link }} @endif"
                        style="width: 100%; height: 80vh"></iframe>
                        
                    <form action="" class="default-form-wrapper">

                        <ul class="default-form-list" style="padding-bottom:30px;">
                            <li class="single-form-item">
                                <a href="@if ($dataPanduan != null) {{ $dataPanduan->pdf_link }} @endif"
                                    class="btn btn--block btn--radius btn--size-xlarge btn--color-white btn--bg-maya-green-costume text-center"
                                    style="margin-top:20px;width:100%;" download>Unduh</a>
                            </li>
                        </ul>

                    </form>
                @endif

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

</body>

</html>
