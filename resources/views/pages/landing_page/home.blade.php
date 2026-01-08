@extends('layouts.landing_page')

@section('title', 'Home')

@section('content')
    <main>

        <!-- Slider Area Start-->
        <div class="slider-area ">
            <div class="slider-active">
                <div class="single-slider slider-height slider-padding sky-blue d-flex align-items-center">
                    <div class="container">
                        <div class="row d-flex align-items-center">
                            <div class="col-lg-6 col-md-9 ">
                                <div class="hero__caption">
                                    <h1 data-animation="fadeInUp" data-delay=".6s">Akses layanan keagamaan<br>dengan PUSAKA
                                    </h1>
                                    <p data-animation="fadeInUp" data-delay=".8s">Solusi Terintegrasi untuk Akses Layanan
                                        Keagamaan dan Kementerian Agama Indonesia. Mempercepat dan Memudahkan Masyarakat
                                        dengan Fitur Terkini. Unduh sekarang di Playstore dan Appstore!
                                    </p>
                                    <!-- Slider btn -->
                                    <div class="slider-btns">
                                        <!-- Hero-btn -->
                                        <a data-animation="fadeInLeft" data-delay="1.0s"
                                            href="https://apps.apple.com/id/app/pusaka-apps/id6443819441"
                                            class="btn radius-btn"
                                            style="margin-right: 15px; padding: 20px !important; background: linear-gradient(to right, #1EBFF9 , #1E7CF3); margin-bottom: 20px"><i
                                                class="fab fa-app-store" style="margin-right: 10px; font-size: 20px"></i>
                                            App store</a>
                                        <a data-animation="fadeInLeft" data-delay="1.0s"
                                            href="https://play.google.com/store/apps/details?id=id.go.kemenag.pusaka_v2&pli=1"
                                            class="btn radius-btn"
                                            style="padding: 20px !important; background: linear-gradient(to right, #03B2C1 , #00F7D1); margin-bottom: 20px"><i
                                                class="fab fa-google-play" style="margin-right: 10px; font-size: 20px"></i>
                                            Play store</a>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="hero__img d-none d-lg-block f-right" data-animation="fadeInRight"
                                    data-delay="1s">
                                    <img src="{{ asset('header_mockup.webp') }}" alt="" style="width: 80%">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Slider Area End -->
        <!-- Best Features Start -->
        <section class="best-features-area section-padd4">
            <div class="container">
                <div class="row justify-content-end">
                    <div class="col-xl-8 col-lg-10">
                        <!-- Section Tittle -->
                        <div class="row">
                            <div class="col-lg-10 col-md-10">
                                <div class="section-tittle">
                                    <h2>Beberapa fitur terbaik dari Pusaka SuperApps!</h2>
                                </div>
                            </div>
                        </div>
                        <!-- Section caption -->
                        <div class="row">
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="single-features mb-70">
                                    <div class="features-icon">
                                        <span><i class="fad fa-book-reader"></i></span>
                                    </div>
                                    <div class="features-caption">
                                        <h4>Informasi Keagamaan dan Pendidikan</h4>
                                        <p>Membangun pemahaman, nilai-nilai, dan keterampilan untuk hidup harmonis: Informasi Keagamaan dan Pendidikan sebagai Fondasi yang Kuat.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="single-features mb-70">
                                    <div class="features-icon">
                                        <span><i class="fad fa-hands-helping"></i></span>
                                    </div>
                                    <div class="features-caption">
                                        <h4>Bantuan, Beasiswa Dan Pelatihan</h4>
                                        <p>Membuka pintu kesempatan: Bantuan, Beasiswa, Dan Pelatihan untuk Masa Depan yang Cerah.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                                <div class="single-features mb-70">
                                    <div class="features-icon">
                                        <span><i class="fad fa-user-check"></i></span>
                                    </div>
                                    <div class="features-caption">
                                        <h4>Absensi ASN Kemenag</h4>
                                        <p>Absensi ASN Kemenag, Menghadirkan Kemudahan dalam Pengelolaan Kehadiran.</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-6 col-lg-6 col-md-6">
                              <div class="single-features mb-70">
                                  <div class="features-icon">
                                      <span><i class="fad fa-tasks"></i></span>
                                  </div>
                                  <div class="features-caption">
                                      <h4>Berbagai macam layanan lainnya</h4>
                                      <p>Menginspirasi Iman, Melayani Umat: Berbagai Layanan Berkualitas Tinggi Kementerian Agama, Menyokong Kehidupan Beragam dengan Cinta dan Dedikasi.</p>
                                  </div>
                              </div>
                          </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Shpe -->
            <div class="features-shpae d-none d-lg-block" style="left: 0">
                <img src="{{ asset('mockup_left.webp') }}" alt="" style="width: 35%; margin-top: -100px">
            </div>
        </section>
        <!-- Best Features End -->
        <!-- Services Area Start -->
        <section class="service-area sky-blue section-padding2">
            <div class="container">
                <!-- Section Tittle -->
                <div class="row d-flex justify-content-center">
                    <div class="col-lg-6">
                        <div class="section-tittle text-center">
                            <h2>Bagaimana Kami Dapat Membantu Anda
                              dengan <br> Pusaka SuperApps!</h2>
                        </div>
                    </div>
                </div>
                <!-- Section caption -->
                <div class="row">
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="services-caption text-center mb-30" style="height: 650px">
                            <div class="service-icon">
                                <span><i class="fad fa-ballot-check"></i></span>
                            </div>
                            <div class="service-cap">
                                <h4><a href="#">Kemudahan Mengakses Layanan</a></h4>
                                <p>Pusaka SuperApps memberikan kemudahan dalam mengakses layanan aplikasi Kementerian Agama mulai dari keagamaan, pendidikan, dan bantuan. Nikmati akses yang mudah dan cepat ke berbagai layanan melalui Pusaka SuperApps. </p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="services-caption active text-center mb-30" style="height: 650px">
                            <div class="service-icon">
                                <span><i class="fas fa-user-headset"></i></span>
                            </div>
                            <div class="service-cap">
                                <h4><a href="#">Bantuan Customer Service 24/7</a></h4>
                                <p>Bantuan Live Agent 24/7 yang siap membantu Anda sepanjang waktu. Dapatkan bantuan yang cepat dan responsif dalam menjawab pertanyaan atau mengatasi masalah Anda.</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-4 col-md-6">
                        <div class="services-caption text-center mb-30" style="height: 650px">
                            <div class="service-icon">
                                <span><i class="fad fa-paper-plane"></i></span>
                            </div>
                            <div class="service-cap">
                                <h4><a href="#">Fitur Inovatif yang Membantu</a></h4>
                                <p>Temukan fitur-fitur inovatif dalam Pusaka SuperApps yang membantu Anda dalam mengakses layanan yang tersedia pada Kemenerian Agama Republik Indonesia. Dapatkan pengalaman yang nyaman dan efisien dengan solusi yang tepat.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Services Area End -->
        <!-- Applic App Start -->
        <div class="applic-apps section-padding2">
            <div class="container-fluid">
                <div class="row">
                    <!-- slider Heading -->
                    <div class="col-xl-4 col-lg-4 col-md-8">
                        <div class="single-cases-info mb-30">
                            <h3>Tangkapan Layar <br> Pusaka</h3>
                            <p>Mudahkan hidup Anda dengan PUSAKA SuperApps. Dapatkan akses cepat dan mudah ke layanan
                                keagamaan, pendidikan, bantuan, beasiswa, pelatihan, pendaftaran haji, pendaftaran nikah,
                                serta sertifikasi halal. </p>
                        </div>
                    </div>
                    <!-- OwL -->
                    <div class="col-xl-8 col-lg-8 col-md-col-md-7">
                        <div class="app-active owl-carousel">
                            <div class="single-cases-img">
                                <img src="{{ asset('mockup_9.webp') }}" alt="">
                            </div>
                            <div class="single-cases-img">
                                <img src="{{ asset('mockup_8.webp') }}" alt="">
                            </div>
                            <div class="single-cases-img">
                                <img src="{{ asset('mockup_7.webp') }}" alt="">
                            </div>
                            <div class="single-cases-img">
                                <img src="{{ asset('mockup_6.webp') }}" alt="">
                            </div>
                            <div class="single-cases-img">
                                <img src="{{ asset('mockup_5.webp') }}" alt="">
                            </div>
                            <div class="single-cases-img">
                                <img src="{{ asset('mockup_4.webp') }}" alt="">
                            </div>
                            <div class="single-cases-img">
                                <img src="{{ asset('mockup_3.webp') }}" alt="">
                            </div>
                            <div class="single-cases-img">
                                <img src="{{ asset('mockup_2.webp') }}" alt="">
                            </div>
                            <div class="single-cases-img">
                                <img src="{{ asset('mockup_1.webp') }}" alt="">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Applic App End -->

        <!-- Available App  Start-->
        <div class="available-app-area">
            <div class="container">
                <div class="row d-flex justify-content-between">
                    <div class="col-xl-5 col-lg-6">
                        <div class="app-caption">
                            <div class="section-tittle section-tittle3">
                                <h2>Aplikasi PUSAKA Tersedia Untuk Semua Perangkat Unduh sekarang</h2>
                                <p>Keunggulan di Ujung Jari Anda: Aplikasi PUSAKA - Unduh Sekarang dan Nikmati di Semua Perangkat.</p>
                                <div class="app-btn">
                                    <a href="https://apps.apple.com/id/app/pusaka-apps/id6443819441" class="app-btn1"><img src="{{asset('logo_appstore.webp')}}"
                                            alt="" style="width: 30%"></a>
                                    <a href="https://play.google.com/store/apps/details?id=id.go.kemenag.pusaka_v2&pli=1" class="app-btn2"><img src="{{asset('logo_google.webp')}}"
                                            alt="" style="width: 30%"></a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-6">
                        <div class="app-img">
                            <img src="{{asset('header_mockup.webp')}}" alt="" style="width: 70%; margin-bottom: -70px">
                        </div>
                    </div>
                </div>
            </div>
            <!-- Shape -->
            <div class="app-shape">
                <img src="{{asset('asset_landing_page/img/shape/app-shape-top.png')}}" alt=""
                    class="app-shape-top heartbeat d-none d-lg-block">
                <img src="{{asset('asset_landing_page/img/shape/app-shape-left.png')}}" alt="" class="app-shape-left d-none d-xl-block">
            </div>
        </div>
        <!-- Available App End-->

    </main>
@endsection
