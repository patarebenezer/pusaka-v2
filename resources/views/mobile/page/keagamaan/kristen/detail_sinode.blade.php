
<!DOCTYPE html>
<html lang="zxx">

@include('mobile.partials.head')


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
                                            <a href="{{ route('public.agama.sinode') }}">
                                            <svg width="18" height="16" viewBox="0 0 18 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M7.25 3.75L2.75 8.25M2.75 8.25L7.25 12.75M2.75 8.25H13.25" stroke="#222222" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            &nbsp;&nbsp;
                                            Detail Sinode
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

                            <ul class="cart-item-list" >
                                <li class="kitab-list-item" style="background:#CDF1F1;">
                                    <div class="number" style="background-image:url({{asset('mobile')}}/assets/images/img_gereja.svg);background-size: cover;  background-repeat: no-repeat;background-color:#42CAB4;margin-right:10px;">
                                      
                                    </div>
                                    
                                    <div class="content">
                                        <div class="details">
                                            <div>
                                                <p>{{$sinode->nama_sinode}}</p>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                            </ul>
                
                
                <p style="font-size:16px;margin-top:20px;">
                   Alamat
                </p>    
                    
                <p style="font-size:12px;color:#4F4F4F;">
                    {{($sinode->alamat!=null) ? $sinode->alamat  : '-'}}
                </p>

                <hr/>

                <p style="font-size:14px;margin-top:20px;">
                    Jumlah Anggota Klasis
                </p>

                <p style="font-size:12px;color:#4F4F4F;">
                    {{($sinode->jumlah_anggota_klasis!=null) ? $sinode->jumlah_anggota_klasis : '-'}}
                </p>


                <hr/>


                <p style="font-size:14px;margin-top:20px;">
                    No. Pendaftaran
                </p>

                <p style="font-size:12px;color:#4F4F4F;">
                    {{($sinode->no_pendaftaran!=null) ? $sinode->no_pendaftaran : '-'}}
                </p>


                <hr/>

                <p style="font-size:14px;margin-top:20px;">
                    Ketua
                </p>

                <p style="font-size:12px;color:#4F4F4F;">
                    {{($sinode->ketua!=null) ? $sinode->ketua : '-'}}
                </p>


                <hr/>

            </div>

        </div>

    </main>

    @include('mobile.partials.js')

</body>

</html>