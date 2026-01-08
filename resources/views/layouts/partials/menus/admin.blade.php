<ul class="side-menu toggle-menu">
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="{{ route('admin.dashboard') }}">
            <i class="side-menu__icon typcn typcn-device-desktop"></i>
            <span class="side-menu__label">Dashboard</span>
        </a>
    </li>
    <li class="slide @yield('expand_keagamaan')">
        <a class="side-menu__item" data-toggle="slide" href="#">
            <i class="side-menu__icon typcn typcn-heart"></i>
            <span class="side-menu__label">Keagamaan</span>
            <i class="angle fa fa-angle-right"></i>
        </a>
        <ul class="slide-menu @yield('open_keagamaan')">
            <li class="sub-slide @yield('expand_agama')">
                <a href="#" data-toggle="sub-slide" class="sub-slide-item">
                    <span class="sub-side-menu__label">Agama-agama</span>
                    <i class="sub-angle fa fa-angle-right"></i>
                </a>
                <ul class="sub-slide-menu @yield('open_agama')">
                    <li class="sub-slide2 @yield('expand_informasi')">
                        <a href="#" data-toggle="sub-slide2" class="sub-slide-item2">
                            <span class="sub-side-menu__label2"> Informasi</span>
                            <i class="sub-angle2 fa fa-angle-right"></i>
                        </a>
                        <ul class="sub-slide-menu2">
                            <li>
                                <a href="{{ route('admin.tempat_ibadah.index') }}" class="sub-slide-item2">
                                    Tempat Ibadah
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.doa.index') }}" class="sub-slide-item2">
                                    Do'a
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.materi_keagamaan.index') }}" class="sub-slide-item2">
                                    Materi Keagamaan
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.tokoh_agama.index') }}" class="sub-slide-item2">
                                    Tokoh Agama
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.ormas.index') }}" class="sub-slide-item2">
                                    Ormas
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.video_kerohanian.index') }}" class="sub-slide-item2">
                                    Video Kerohanian
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="sub-slide2 @yield('expand_panduan')">
                        <a href="#" data-toggle="sub-slide2" class="sub-slide-item2">
                            <span class="sub-side-menu__label2"> Panduan</span>
                            <i class="sub-angle2 fa fa-angle-right"></i>
                        </a>
                        <ul class="sub-slide-menu2">
                            <li>
                                <a href="{{ route('admin.panduan.index') }}" class="sub-slide-item2">
                                    Panduan
                                </a>
                            </li>
                        </ul>
                    </li>
                </ul>
            </li>
        </ul>
    </li>
    <li class="slide">
        <a class="side-menu__item @yield('menu_bantuan')" data-toggle="slide" href="{{ route('bantuan.index') }}">
            <i class="side-menu__icon typcn typcn typcn-briefcase"></i>
            <span class="side-menu__label">
                Data Bantuan
            </span>
        </a>
    </li>
    <li class="slide">
        <a class="side-menu__item @yield('menu_beasiswa')" data-toggle="slide" href="{{ route('beasiswa.index') }}">
            <i class="side-menu__icon typcn typcn typcn-briefcase"></i>
            <span class="side-menu__label">
                Data Beasiswa
            </span>
        </a>
    </li>
    <li class="slide">
        <a class="side-menu__item @yield('menu_pelatihan')" data-toggle="slide" href="{{ route('pelatihan.index') }}">
            <i class="side-menu__icon typcn typcn typcn-briefcase"></i>
            <span class="side-menu__label">
                Data Pelatihan
            </span>
        </a>
    </li>
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="{{ route('admin.banner.index') }}">
            <i class="side-menu__icon typcn typcn typcn-briefcase"></i>
            <span class="side-menu__label">
                Data Banner
            </span>
        </a>
    </li>
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="{{ route('admin.berita.index') }}">
            <i class="side-menu__icon typcn typcn typcn-briefcase"></i>
            <span class="side-menu__label">
                Data Berita Keagamaan
            </span>
        </a>
    </li>
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="{{ route('admin.kalender_agama.index') }}">
            <i class="side-menu__icon typcn typcn typcn-briefcase"></i>
            <span class="side-menu__label">
                Kalender Keagamaan
            </span>
        </a>
    </li>
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="{{ route('admin.kua.index') }}">
            <i class="side-menu__icon typcn typcn typcn-briefcase"></i>
            <span class="side-menu__label">
                Data KUA
            </span>
        </a>
    </li>
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="{{ route('admin.asrama_haji.index') }}">
            <i class="side-menu__icon typcn typcn typcn-briefcase"></i>
            <span class="side-menu__label">
                Data Asrama Haji
            </span>
        </a>
    </li>
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="{{ route('admin.sinode.index') }}">
            <i class="side-menu__icon typcn typcn typcn-briefcase"></i>
            <span class="side-menu__label">
                Data Sinode
            </span>
        </a>
    </li>
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="{{ route('admin.pemberian_rohaniawan.index') }}">
            <i class="side-menu__icon typcn typcn typcn-briefcase"></i>
            <span class="side-menu__label">
                Data Pemberian Rohaniawan
            </span>
        </a>
    </li>
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="{{ route('admin.ditjen.index') }}">
            <i class="side-menu__icon typcn typcn typcn-group"></i>
            <span class="side-menu__label">
                Direktorat Jenderal
            </span>
        </a>
    </li>
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="{{ route('admin.direktorat.index') }}">
            <i class="side-menu__icon typcn typcn typcn-group"></i>
            <span class="side-menu__label">
                Direktorat
            </span>
        </a>
    </li>
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="{{ route('admin.satker.index') }}">
            <i class="side-menu__icon typcn typcn typcn-group"></i>
            <span class="side-menu__label">
                Satker
            </span>
        </a>
    </li>
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="{{ route('admin.pegawai.index') }}">
            <i class="side-menu__icon typcn typcn typcn-briefcase"></i>
            <span class="side-menu__label">
                Pegawai SIMPEG
            </span>
        </a>
    </li>
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="#">
            <i class="side-menu__icon typcn typcn-th-large-outline"></i>
            <span class="side-menu__label">Data Pendidikan</span>
            <i class="angle fa fa-angle-right"></i>
        </a>
        <ul class="slide-menu">
            <li>
                <a href="{{ route('admin.video_pelajaran.index') }}" class="slide-item">
                    Video Pelajaran
                </a>
            </li>
            <li>
                <a href="{{ route('admin.buku_pelajaran.index') }}" class="slide-item">
                    Buku Pelajaran
                </a>
            </li>
            <li>
                <a href="{{ route('admin.lembaga_pendidikan.index') }}" class="slide-item">
                    Lembaga Pendidikan
                </a>
            </li>
        </ul>
    </li>
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="#">
            <i class="side-menu__icon typcn typcn-th-large-outline"></i>
            <span class="side-menu__label">Lembaga Buddha</span>
            <i class="angle fa fa-angle-right"></i></a>
        <ul class="slide-menu">
            <li>
                <a href="{{ route('admin.lembaga_buddha.index', 'majelis-perkumpulan-buddha') }}" class="slide-item">
                    Majelis Perkumpulan Buddha
                </a>
            </li>
            <li>
                <a href="{{ route('admin.lembaga_buddha.index', 'sanggar-seni-buddha') }}" class="slide-item">
                    Sanggar Seni Buddha
                </a>
            </li>
            <li>
                <a href="{{ route('admin.lembaga_buddha.index', 'yayasan-keagamaan-buddha') }}" class="slide-item">
                    Yayasan Keagamaan Buddha
                </a>
            </li>
            <li>
                <a href="{{ route('admin.lembaga_buddha.index', 'organisasi-keagamaan-buddha') }}"
                    class="slide-item">
                    Organisasi Keagamaan Buddha
                </a>
            </li>
        </ul>
    </li>
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="#">
            <i class="side-menu__icon typcn typcn-th-large-outline"></i>
            <span class="side-menu__label">Lembaga Hindu</span>
            <i class="angle fa fa-angle-right"></i>
        </a>
        <ul class="slide-menu">
            <li>
                <a href="{{ route('admin.lembaga_hindu.index', 'lembaga-agama') }}" class="slide-item">
                    Lembaga Agama
                </a>
            </li>
            <li>
                <a href="{{ route('admin.lembaga_hindu.index', 'lembaga-keagamaan') }}" class="slide-item">
                    Lembaga Keagamaan
                </a>
            </li>
        </ul>
    </li>
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="#">
            <i class="side-menu__icon typcn typcn-th-large-outline"></i>
            <span class="side-menu__label">Khonghucu</span>
            <i class="angle fa fa-angle-right"></i>
        </a>
        <ul class="slide-menu">
            <li>
                <a href="{{ route('admin.yayasan_khonghucu.index') }}" class="slide-item">
                    Yayasan Khonghucu
                </a>
            </li>
            <li>
                <a href="{{ route('admin.penyuluh_khonghucu.index') }}" class="slide-item">
                    Penyuluh Khonghucu
                </a>
            </li>
        </ul>
    </li>
    <li class="slide">
        <a class="side-menu__item" data-toggle="slide" href="#">
            <i class="side-menu__icon typcn typcn-th-large-outline"></i>
            <span class="side-menu__label">Data Master</span>
            <i class="angle fa fa-angle-right"></i></a>
        <ul class="slide-menu">
            <li class="sub-slide">
                <a href="#" data-toggle="sub-slide" class="sub-slide-item">
                    <span class="sub-side-menu__label">Wilayah</span>
                    <i class="sub-angle fa fa-angle-right"></i>
                </a>
                <ul class="sub-slide-menu">
                    <li>
                        <a href="{{ route('admin.master.provinsi.index') }}" class="sub-slide-item">
                            Provinsi
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.master.kabupaten.index') }}" class="sub-slide-item">
                            Kabupaten
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.master.kecamatan.index') }}" class="sub-slide-item">
                            Kecamatan
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('admin.master.kelurahan.index') }}" class="sub-slide-item">
                            Kelurahan
                        </a>
                    </li>
                </ul>
            </li>
            <li class="sub-slide">
                <a href="#" data-toggle="sub-slide" class="sub-slide-item">
                    <span class="sub-side-menu__label">Bantuan</span>
                    <i class="sub-angle fa fa-angle-right"></i>
                </a>
                <ul class="sub-slide-menu">
                    <li>
                        <a href="{{ route('admin.master.periode_bantuan.index') }}" class="sub-slide-item">
                            Periode Bantuan
                        </a>
                    </li>
                </ul>
                <ul class="sub-slide-menu">
                    <li>
                        <a href="{{ route('dokumen_general_bantuan.index') }}" class="sub-slide-item">
                            Dokumen General
                        </a>
                    </li>
                </ul>
                <ul class="sub-slide-menu">
                    <li>
                        <a href="{{ route('tahapan_bantuan.index') }}" class="sub-slide-item">
                            Tahapan Bantuan
                        </a>
                    </li>
                </ul>
                <ul class="sub-slide-menu">
                    <li>
                        <a href="{{ route('target_bantuan.index') }}" class="sub-slide-item">
                            Target Penerima Bantuan
                        </a>
                    </li>
                </ul>
            </li>
            <li>
                <a href="{{ route('admin.master.jenis_lembaga.index') }}" class="slide-item">
                    Jenis Lembaga
                </a>
            </li>
            <li>
                <a href="{{ route('admin.master.jenis_tempat_ibadah.index') }}" class="slide-item">
                    Jenis Tempat Ibadah
                </a>
            </li>
            <li>
                <a href="{{ route('admin.master.jenis_ormas.index') }}" class="slide-item">
                    Jenis Ormas
                </a>
            </li>
            <li>
                <a href="{{ route('admin.master.jenis_panduan.index') }}" class="slide-item">
                    Jenis Panduan
                </a>
            </li>
            <li>
                <a href="{{ route('admin.master.agama.index') }}" class="slide-item">
                    Agama
                </a>
            </li>
            <li>
                <a href="{{ route('admin.master.jenis_tokoh_agama.index') }}" class="slide-item">
                    Jenis Tokoh Agama
                </a>
            </li>
            <li>
                <a href="{{ route('admin.master.jenis_produk_halal.index') }}" class="slide-item">
                    Jenis Produk Halal
                </a>
            </li>
            <li>
                <a href="{{ route('admin.master.jenis_doa.index') }}" class="slide-item">
                    Jenis Doa
                </a>
            </li>
            <li>
                <a href="{{ route('admin.master.kategori_berita.index') }}" class="slide-item">
                    Kategori Berita
                </a>
            </li>
        </ul>
    </li>
    <li class="slide">
        <a class="side-menu__item @yield('pengaturan')" data-toggle="slide" href="#">
            <i class="side-menu__icon typcn typcn-spanner-outline"></i>
            <span class="side-menu__label">Pengaturan</span>
            <i class="angle fa fa-angle-right"></i>
        </a>
        <ul class="slide-menu @yield('open_pengaturan')">
            <li>
                <a href="{{ route('admin.master.release_mobile.index') }}" class="slide-item">
                    Release Mobile
                </a>
            </li>
            <li>
                <a href="{{ route('admin.kategori-layanan.index') }}" class="slide-item @yield('kategori_layanan')">
                    Menu Kategori Layanan
                </a>
            </li>
        </ul>
    </li>
</ul>
