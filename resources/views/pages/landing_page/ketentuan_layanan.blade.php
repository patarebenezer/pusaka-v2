@extends('layouts.landing_page')

@section('title', 'Ketentuan Layanan')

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
                            <li class="active"><a href="#hubunganAndaDenganKami">1. Hubungan Anda Dengan Kami</a></li>
                            <li><a href="#persetujuanAtasKetentuan">2. Persetujuan atas Ketentuan</a></li>
                            <li><a href="#perubahanPerubahanTerhadapKetentuan">3. Perubahan-perubahan terhadap Ketentuan</a>
                            </li>
                            <li><a href="#akunAndaPadaKami">4. Akun Anda pada Kami</a></li>
                            <li><a href="#pengaksesanDanPenggunaanLayananKamiOlehAnda">5. Pengaksesan dan Penggunaan Layanan
                                    kami oleh Anda</a></li>
                            <li><a href="#hakAtasKekayaanIntelektual">6. Hak atas Kekayaan Intelektual</a></li>
                            <li><a href="#konten">7. Konten</a></li>
                            <li><a href="#indemnitas">8. Indemnitas</a></li>
                            <li><a href="#pengecualianJaminanJaminan">9. PENGECUALIAN JAMINAN-JAMINAN</a></li>
                            <li><a href="#batasanTanggungJawab">10. BATASAN TANGGUNG JAWAB</a></li>
                            <li><a href="#ketentuanLayanan">11. Ketentuan Layanan</a></li>
                        </ul>
                    </div>
                    <div class="col-lg-9">
                        {{-- section 1 --}}
                        <section id="hubunganAndaDenganKami">
                            <h1>Ketentuan Layanan</h1>
                            <i>Terakhir Diperbarui : Juni 2023</i>
                            <p class="mt-5 mb-2" style="color: black">Ketentuan Layanan - Seluruh Pengguna</p>
                            <p class="mb-5" style="text-align: justify;">Terima kasih telah menggunakan Pusaka Superapps
                                Kemenag Republik Indonesia. Sebelum mengakses dan menggunakan layanan kami, harap perhatikan
                                dengan seksama ketentuan layanan berikut ini. Dengan mengakses atau menggunakan layanan
                                kami, Anda menyatakan persetujuan dan ketaatan Anda terhadap ketentuan ini. Jika Anda tidak
                                setuju dengan ketentuan ini, Anda tidak diperkenankan untuk menggunakan layanan kami.</p>

                            <h3>1. Hubungan Anda Dengan Kami</h3>
                            <ul class="mb-5">
                                <li>a. Pusaka Superapps Kemenag Republik Indonesia merupakan layanan yang disediakan oleh
                                    Kementerian Agama Republik Indonesia.
                                </li>
                                <li>b. Anda setuju bahwa Anda bertanggung jawab penuh atas akun yang Anda gunakan dalam
                                    layanan kami.
                                </li>
                                <li>c. Kami berhak untuk mengubah atau menghentikan layanan kami setiap saat tanpa
                                    pemberitahuan sebelumnya.
                                </li>
                            </ul>
                            <hr class="mb-5">
                        </section>

                        {{-- section 2 --}}
                        <section id="persetujuanAtasKetentuan">
                            <h3>2. Persetujuan atas Ketentuan</h3>
                            <ul class="mb-5">
                                <li>a. Dengan mengakses atau menggunakan layanan kami, Anda menyatakan bahwa Anda telah
                                    membaca, memahami, dan setuju untuk terikat dengan ketentuan layanan ini.
                                </li>
                                <li>b. Jika Anda menggunakan layanan kami atas nama sebuah organisasi, Anda menyatakan bahwa
                                    Anda memiliki otoritas untuk mengikat organisasi tersebut dengan ketentuan layanan ini.
                                </li>
                            </ul>
                            <hr class="mb-5">
                        </section>

                        {{-- section 3 --}}
                        <section id="perubahanPerubahanTerhadapKetentuan">
                            <h3>3. Perubahan-perubahan terhadap Ketentuan</h3>
                            <ul class="mb-5">
                                <li>a. Kami berhak untuk mengubah atau memperbarui ketentuan ini setiap saat.</li>
                                <li>b. Perubahan akan efektif segera setelah diperbarui dalam ketentuan ini.</li>
                                <li>c. Anda diwajibkan untuk memeriksa ketentuan ini secara berkala agar tetap mengetahui
                                    perubahan-perubahan terbaru.</li>
                            </ul>
                            <hr class="mb-5">
                        </section>

                        {{-- section 4 --}}
                        <section id="akunAndaPadaKami">
                            <h3>4. Akun Anda pada Kami</h3>
                            <ul class="mb-5">
                                <li>a. Anda dapat membuat akun pada layanan kami dengan memberikan informasi yang akurat,
                                    lengkap, dan terkini.
                                </li>
                                <li>b. Anda bertanggung jawab untuk menjaga keamanan dan kerahasiaan akun Anda.
                                </li>
                                <li>c. Anda bertanggung jawab penuh atas semua aktivitas yang terjadi dalam akun Anda.
                                </li>
                                <li>d. Kami berhak untuk menangguhkan atau menghapus akun Anda jika terjadi pelanggaran
                                    terhadap ketentuan ini.</li>
                            </ul>
                            <hr class="mb-5">
                        </section>

                        {{-- section 5 --}}
                        <section id="pengaksesanDanPenggunaanLayananKamiOlehAnda">
                            <h3>5. Pengaksesan dan Penggunaan Layanan kami oleh Anda</h3>
                            <ul class="mb-5">
                                <li>a. Anda diizinkan untuk mengakses dan menggunakan layanan kami hanya untuk tujuan yang
                                    sah dan sesuai dengan ketentuan ini.
                                </li>
                                <li>b. Anda tidak diperkenankan untuk mengakses atau menggunakan layanan kami untuk tujuan
                                    yang melanggar hukum atau melanggar hak-hak pihak ketiga.
                                </li>
                                <li> c. Kami dapat memberikan batasan akses atau menolak layanan kami kepada Anda sesuai
                                    dengan kebijakan internal kami.
                                </li>
                            </ul>
                            <hr class="mb-5">
                        </section>

                        {{-- section 6 --}}
                        <section id="hakAtasKekayaanIntelektual">
                            <h3>6. Hak atas Kekayaan Intelektual</h3>
                            <ul class="mb-5">
                                <li>a. Seluruh hak atas kekayaan intelektual yang terkait dengan layanan kami, termasuk
                                    namun tidak terbatas pada hak cipta, merek dagang, paten, dan rahasia dagang, tetap
                                    menjadi milik kami.
                                </li>
                                <li>b. Anda tidak diberikan hak atau lisensi apapun atas hak-hak tersebut kecuali dinyatakan
                                    secara tegas dalam ketentuan ini.
                                </li>
                            </ul>
                            <hr class="mb-5">
                        </section>

                        {{-- section 7 --}}
                        <section id="konten">
                            <h3>7. Konten</h3>
                            <ul class="mb-5">
                                <li>a. Anda bertanggung jawab penuh atas konten yang Anda unggah, bagikan, atau tampilkan
                                    melalui layanan kami.
                                </li>
                                <li>b. Anda menyatakan bahwa konten yang Anda berikan tidak melanggar hak-hak kekayaan
                                    intelektual, privasi, atau hak-hak lain dari pihak ketiga.
                                    c. Kami tidak memiliki kewajiban untuk mengawasi atau mengedit konten yang Anda unggah,
                                    tetapi kami berhak untuk menghapus konten yang melanggar ketentuan ini.
                                </li>
                                <li>
                                    d. Dalam hal Anda memberikan umpan balik, saran, atau kontribusi lainnya terkait dengan
                                    layanan kami, Anda setuju bahwa kami memiliki hak non-eksklusif, bebas royalti, dan
                                    dapat ditransfer untuk menggunakan, mengubah, dan mempublikasikan kontribusi tersebut.
                                </li>
                            </ul>
                            <hr class="mb-5">
                        </section>

                        {{-- section 8 --}}
                        <section id="indemnitas">
                            <h3>8. Indemnitas</h3>
                            <ul class="mb-5">
                                <li>a. Anda setuju untuk mengganti kerugian, membela, dan membebaskan kami dari semua
                                    tuntutan, gugatan, kerugian, dan biaya (termasuk biaya pengacara yang wajar) yang timbul
                                    akibat pelanggaran Anda terhadap ketentuan ini atau penggunaan layanan kami.
                                </li>
                            </ul>
                            <hr class="mb-5">
                        </section>

                        {{-- section 9 --}}
                        <section id="pengecualianJaminanJaminan">
                            <h3>9. PENGECUALIAN JAMINAN-JAMINAN</h3>
                            <ul class="mb-5">
                                <li>a. Anda memahami dan setuju bahwa penggunaan layanan kami sepenuhnya berada pada risiko
                                    Anda sendiri.
                                </li>
                                <li>b. Layanan kami disediakan "apa adanya" dan "sebagaimana adanya" tanpa jaminan apapun,
                                    baik secara tersurat maupun tersirat.
                                </li>
                                <li>c. Kami tidak memberikan jaminan bahwa layanan kami akan selalu tersedia, bebas dari
                                    kesalahan, aman, atau tanpa gangguan.
                                </li>
                                <li>d. Kami tidak memberikan jaminan terkait dengan keakuratan, keandalan, atau kecocokan
                                    layanan kami untuk tujuan tertentu.</li>
                            </ul>
                            <hr class="mb-5">
                        </section>

                        {{-- section 10 --}}
                        <section id="batasanTanggungJawab">
                            <h3>10. BATASAN TANGGUNG JAWAB</h3>
                            <ul class="mb-5">
                                <li>a. Kami tidak bertanggung jawab atas kerugian langsung, tidak langsung, insidental,
                                    khusus, atau konsekuensial yang timbul dari penggunaan atau ketidakmampuan menggunakan
                                    layanan kami.
                                </li>
                                <li> b. Kami tidak bertanggung jawab atas kerugian atau kerusakan pada perangkat, data, atau
                                    informasi yang timbul akibat penggunaan layanan kami.
                                </li>
                                <li>c. Tanggung jawab kami terhadap Anda yang timbul dari penggunaan layanan kami terbatas
                                    pada jumlah yang telah Anda bayarkan kepada kami, jika ada.
                                </li>
                            </ul>
                            <hr class="mb-5">
                        </section>

                        {{-- section 11 --}}
                        <section id="ketentuanLayanan">
                            <h3>11. Ketentuan Layanan</h3>
                            <ul>
                                <li>a. Ketentuan ini diatur oleh hukum Republik Indonesia.
                                </li>
                                <li> b. Jika terjadi sengketa antara Anda dan kami, Anda setuju untuk menyelesaikannya
                                    melalui upaya mediasi atau arbitrase yang diatur sesuai dengan hukum yang berlaku.
                                </li>
                                <li>c. Jika ada ketentuan dalam ketentuan ini yang ditemukan tidak sah atau tidak dapat
                                    dilaksanakan, ketentuan tersebut akan dianggap terpisah dan tidak mempengaruhi validitas
                                    dan penegakan ketentuan lainnya.
                                </li>
                            </ul>
                            <p class="mb-5" style="text-align: justify">
                                Ketentuan Layanan ini berlaku efektif sejak tanggal Anda mulai mengakses atau menggunakan
                                layanan kami. Dengan menggunakan layanan kami, Anda setuju untuk terikat dengan ketentuan
                                ini.
                            </p>
                            <hr class="mb-5">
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
                const offset = 120;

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
