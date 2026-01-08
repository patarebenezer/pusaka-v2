@extends('layouts.landing_page')

@section('title', 'Kebijakan Privasi')

@push('css')
    <style>
        .menuList {
            position: sticky;
            top: 120px;
            border-left-width: 2px;
            border-left: 1px solid #bcf6ee;
        }

        .menuList li {
            padding-left: 10px;
            cursor: pointer;
            color: black !important;
        }

        .menuList li a {
            color: black !important;
        }

        .menuList li.active {
            border-left: 2px solid #59e9d6;
            font-weight: 700;
        }

        hr {
            border: 1px solid black;
        }

        section p {
            color: black !important;
        }
    </style>
@endpush

@section('content')
    <main>
        <div class="services-area">
            <div class="container">
                <!-- Section-tittle -->
                <div class="row d-flex">
                    <div class="col-lg-3">
                        <ul class="menuList">
                            <li class="active"><a href="#kebijakanPrivasi">1. Kebijakan Privasi</a></li>
                            <li><a href="#kumpulanInformasi">2. Kumpulan Informasi</a></li>
                            <li><a href="#penggunaanInformasi">3. Penggunaan Informasi</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-9">
                        {{-- section 1 --}}
                        <section id="kebijakanPrivasi">
                            <h1>Kebijakan Privasi</h1>
                            <i>Terakhir Diperbarui : Juni 2023</i>
                            <p class="mt-5 mb-5" style="color: black">Kebijakan Privasi - Seluruh Pengguna</p>
                            <h3>1. Kebijakan Privasi</h3>
                            <p style="margin-top: 40px; text-align: justify; margin-bottom: 100px">
                                PUSAKA SuperApps menghargai privasi pengguna dan berkomitmen untuk melindungi informasi
                                pribadi yang dikumpulkan. Kami telah mengembangkan kebijakan privasi ini untuk memberikan
                                pemahaman tentang bagaimana kami mengumpulkan, menggunakan, mengungkap, mentransfer, dan
                                menyimpan informasi pribadi Anda. Harap membaca kebijakan privasi ini secara seksama untuk
                                memahami langkah-langkah yang kami ambil untuk melindungi privasi Anda dan bagaimana Anda
                                dapat mengendalikan penggunaan informasi pribadi Anda.
                            </p>
                            <hr>
                        </section>

                        {{-- section 2 --}}
                        <section id="kumpulanInformasi">
                            <h3>2. Kumpulan Informasi</h3>
                            <p style="margin-top: 40px; text-align: justify; margin-bottom: 100px">
                                Ketika Anda menggunakan PUSAKA SuperApps, kami dapat mengumpulkan informasi pribadi yang
                                Anda berikan secara sukarela, seperti nama, alamat email, nomor telepon, dan informasi
                                pribadi lainnya yang relevan. Kami juga dapat mengumpulkan informasi non-pribadi, seperti
                                data penggunaan aplikasi, statistik, dan informasi teknis lainnya yang terkait dengan
                                penggunaan Anda.
                            </p>
                            <hr>
                        </section>

                        {{-- section 3 --}}
                        <section id="penggunaanInformasi">
                            <h3>3. Penggunaan Informasi</h3>
                            <p style="margin-top: 40px; text-align: justify;">
                                Informasi pribadi yang dikumpulkan oleh PUSAKA SuperApps dapat digunakan untuk :
                            </p>
                            <ul>
                                <li>1. Memberikan layanan dan fitur yang Anda minta.</li>
                                <li>2. Mengelola dan memelihara akun Anda.</li>
                                <li>
                                    3. Mengirimkan pemberitahuan dan pembaruan terkait dengan PUSAKA SuperApps.
                                </li>
                                <li>
                                    4. Menyediakan dukungan pelanggan yang efektif.
                                </li>
                                <li>5. Meningkatkan dan mengoptimalkan pengalaman pengguna.
                                </li>
                                <li>6. Pengungkapan Informasi</li>
                            </ul>
                            <p style="margin-bottom: 40px; margin-top: 20px"> Kami tidak akan mengungkapkan informasi
                                pribadi Anda kepada pihak ketiga tanpa persetujuan
                                Anda,
                                kecuali jika diperlukan oleh hukum atau dalam situasi tertentu seperti melindungi keamanan
                                dan
                                integritas PUSAKA SuperApps.</p>
                            <hr>
                        </section>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            const sections = $('section');

            $(window).on('scroll', function() {
                const currentScrollPos = $(this).scrollTop();
                const offset = 110;

                sections.each(function() {
                    const sectionTop = $(this).offset().top -
                    offset;

                    if (currentScrollPos >= sectionTop) {
                        const id = $(this).attr('id');
                        const navItem = $(`li a[href="#${id}"]`);

                        navItem.parent().addClass('active').siblings().removeClass('active');
                    }
                });
            });

            $('.menuList li').on('click', function(e) {
                e.preventDefault();

                const targetSection = $($(this).children('a').attr('href'));
                const offset = 110;
                const scrollPosition = targetSection.offset().top - offset;

                // Scroll to the target section
                $('html, body').animate({
                    scrollTop: scrollPosition
                }, 500);

                // Set active class to the clicked navigation item
                $(this).addClass('active').siblings().removeClass('active');
            });
        })
    </script>
@endpush
