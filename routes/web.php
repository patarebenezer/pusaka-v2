<?php

use App\Http\Controllers\Auth\SSOController;
use App\Http\Controllers\BantuanController;
use App\Http\Controllers\BeasiswaController;
use App\Http\Controllers\DokumenGeneralBantuanController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\OauthTokenController;
use App\Http\Controllers\PelatihanController;
use App\Http\Controllers\Publik\AllController;
use App\Http\Controllers\Publik\AuthenticationController;
use App\Http\Controllers\Publik\ForgotPasswordController;
use App\Http\Controllers\Publik\HajiController;
use App\Http\Controllers\Publik\HalalController;
use App\Http\Controllers\Publik\KeagamaanController;
use App\Http\Controllers\Publik\KuaController;
use App\Http\Controllers\Publik\PegawaiController;
use App\Http\Controllers\Publik\PendidikanController;
use App\Http\Controllers\Publik\TrainingController;
use App\Http\Controllers\Registered\NikahController;
use App\Http\Controllers\Registered\PendaftaranHajiController;
use App\Http\Controllers\Registered\RiwayatPendaftaran;
use App\Http\Controllers\RekapBantuanController;
use App\Http\Controllers\RekapBeasiswaController;
use App\Http\Controllers\TahapanBantuanController;
use App\Http\Controllers\TargetBantuanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/


Route::feeds();


Route::get('/checkIPClient', [PegawaiController::class, 'checkIPClient'])
    ->name('public.checkIPClient');

Route::resource('/', LandingPageController::class);
Route::get('/kebijakan-privasi', [LandingPageController::class, 'kebijakanPrivasi'])
    ->name('kebijakan_privasi');
Route::get('/ketentuan-layanan', [LandingPageController::class, 'ketentuanLayanan'])
    ->name('ketentuan_layanan');

Route::get('/maintenance', [MainController::class, 'maintenance'])
    ->name('public.maintenance');
Route::get('/home', [KeagamaanController::class, 'index'])
    ->name('public.keagamaan');
Route::get('/public/buku', [AllController::class, 'get_buku'])
    ->name('public.buku');
Route::get('/public/login', [AuthenticationController::class, 'index'])
    ->name('public.login');
Route::get('/public/login-pegawai', [AuthenticationController::class, 'index_pegawai'])
    ->name('public.login_pegawai');
Route::post('/public/login', [AuthenticationController::class, 'login'])
    ->name('public.action_login');
Route::get('/public/register', [AuthenticationController::class, 'register'])
    ->name('public.register');
Route::post('/public/register', [AuthenticationController::class, 'store_register'])
    ->name('public.store_register');
Route::get('/public/forget-password', [ForgotPasswordController::class, 'showForgetPasswordForm'])
    ->name('forget.password.get');
Route::post('/public/forget-password', [ForgotPasswordController::class, 'submitForgetPasswordForm'])
    ->name('forget.password.post');
Route::get('/public/reset-password/{token}', [ForgotPasswordController::class, 'showResetPasswordForm'])
    ->name('reset.password.get');
Route::post('/public/reset-password', [ForgotPasswordController::class, 'submitResetPasswordForm'])
    ->name('reset.password.post');

Route::get('/public/redirectToNewPusaka/{module}', [AllController::class, 'redirectToPusakaV3'])
    ->name('public.redirectToPusakaV3');

Route::get('/public/getProvinsi', [AllController::class, 'getProvinsi'])
    ->name('public.getProvinsi');
Route::get('/public/getKabupaten/{provId}', [AllController::class, 'getKabupaten'])
    ->name('public.getKabupaten');
Route::get('/public/get_provinsi_bimas', [AllController::class, 'get_provinsi_bimas'])
    ->name('public.get_provinsi_bimas');
Route::get('/public/get_kabko_bimas/{paramProv}', [AllController::class, 'get_kabko_bimas'])
    ->name('public.get_kabko_bimas');
Route::get('/public/get_keuskupan', [AllController::class, 'getKeuskupan'])
    ->name('public.getKeuskupan');
Route::get('/public/get_paroki_by_keuskupan/{keuskupan}', [AllController::class, 'getParokiByKeuskupan'])
    ->name('public.getParokiByKeuskupan');
Route::get('/public/setting_jadwal_sholat', [AllController::class, 'setting_adzan'])->name('public.setting_adzan');
Route::get('/privacy_policy', [AllController::class, 'privacy_policy'])->name('public.privacy_policy');
Route::get('/public/getTimeZone/{lat}/{long}', [AllController::class, 'getTimeZone'])->name('public.getTimeZone');

Route::get('/public/kategori-layanan/{slug}/index', [KeagamaanController::class, 'detailKategoriLayanan'])
    ->name('public.kategori-layanan');

Route::get('/public/sub-menu-publik-mobile/{parent_id}', [KeagamaanController::class, 'detailSubMenuPublikMobile'])
    ->name('public.sub-menu-publik-mobile');

Route::get('/public/panduan/{menu}/{title}', [AllController::class, 'panduan'])->name('public.panduan');

// Routes Agama
Route::get('/public/agama/islam', [KeagamaanController::class, 'agama_islam'])
    ->name('public.agama.islam');
Route::get('/public/agama/kristen', [KeagamaanController::class, 'agama_kristen'])
    ->name('public.agama.kristen');
Route::get('/public/agama/katolik', [KeagamaanController::class, 'agama_katolik'])
    ->name('public.agama.katolik');
Route::get('/public/agama/hindu', [KeagamaanController::class, 'agama_hindu'])
    ->name('public.agama.hindu');
Route::get('/public/agama/buddha', [KeagamaanController::class, 'agama_buddha'])
    ->name('public.agama.buddha');
Route::get('/public/agama/khonghucu', [KeagamaanController::class, 'agama_khonghucu'])
    ->name('public.agama.khonghucu');
Route::get('/public/agama/{agama}/tempat_ibadah', [KeagamaanController::class, 'tempat_ibadah'])
    ->name('public.agama.tempat_ibadah');
Route::get('/public/agama/{agama}/tempat_ibadah/data', [KeagamaanController::class, 'data_tempat_ibadah'])
    ->name('public.agama.data_tempat_ibadah');
Route::get('/public/agama/{agama}/tempat_ibadah/data_masjid', [KeagamaanController::class, 'data_masjid'])
    ->name('public.agama.data_masjid');
Route::get('/public/agama/{agama}/tempat_ibadah/{id}', [KeagamaanController::class, 'detail_tempat_ibadah'])
    ->name('public.agama.detail_tempat_ibadah');
Route::get('/public/agama/{agama}/pilihan_doa', [KeagamaanController::class, 'pilihan_doa'])
    ->name('public.agama.pilihan_doa');
Route::get('/public/agama/{agama}/pilihan_doa/{idJenisDoa}', [KeagamaanController::class, 'list_pilihan_doa'])
    ->name('public.agama.list_pilihan_doa');
Route::get('/public/agama/{agama}/jenis_doa/data', [KeagamaanController::class, 'data_jenis_doa'])
    ->name('public.agama.jenis_doa.data');
Route::get('/public/agama/{agama}/detail_pilihan_doa/{id}', [KeagamaanController::class, 'detail_pilihan_doa'])
    ->name('public.agama.detail_pilihan_doa');
Route::get('/public/agama/{agama}/data_pilihan_doa', [KeagamaanController::class, 'data_pilihan_doa'])
    ->name('public.agama.pilihan_doa.data');
Route::get('/public/agama/{agama}/tokoh_agama', [KeagamaanController::class, 'tokoh_agama'])
    ->name('public.agama.tokoh_agama');
Route::get('/public/agama/{agama}/tokoh_agama/data', [KeagamaanController::class, 'data_tokoh_agama'])
    ->name('public.agama.data_tokoh_agama');
Route::get('/public/agama/{agama}/tokoh_agama/{id}', [KeagamaanController::class, 'detail_tokoh_agama'])
    ->name('public.agama.detail_tokoh_agama');
Route::get('/public/agama/{agama}/pendaftaran_tokoh_agama', [KeagamaanController::class, 'pendaftaran_tokoh_agama'])
    ->name('public.agama.pendaftaran_tokoh_agama');
Route::get('/public/agama/{agama}/materi_keagamaan', [KeagamaanController::class, 'materi_keagamaan'])
    ->name('public.agama.materi_keagamaan');
Route::get('/public/agama/{agama}/materi_keagamaan/data', [KeagamaanController::class, 'data_materi_keagamaan'])
    ->name('public.agama.materi_keagamaan.data');
Route::get('/public/agama/{agama}/materi_keagamaan/{id}', [KeagamaanController::class, 'detail_materi_keagamaan'])
    ->name('public.agama.detail_materi_keagamaan');
Route::get('/public/agama/{agama}/video_rohani', [KeagamaanController::class, 'video_rohani'])
    ->name('public.agama.video_rohani');
Route::get('/public/agama/{agama}/video_rohani/data', [KeagamaanController::class, 'data_video_rohani'])
    ->name('public.agama.data_video_rohani');
Route::get('/public/agama/{agama}/video_rohani/{id}', [KeagamaanController::class, 'detail_video_rohani'])
    ->name('public.agama.detail_video_rohani');
Route::get('/public/agama/{agama}/ormas', [KeagamaanController::class, 'ormas'])
    ->name('public.agama.ormas');
Route::get('/public/agama/{agama}/ormas/data', [KeagamaanController::class, 'data_ormas'])
    ->name('public.agama.data_ormas');
Route::get('/public/agama/{agama}/ormas/{id}', [KeagamaanController::class, 'detail_ormas'])
    ->name('public.agama.detail_ormas');
Route::get('/public/agama/{agama}/pemberian_rekomendasi_rohaniawan_asing', [KeagamaanController::class, 'pemberian_rekomendasi_rohaniawan_asing'])
    ->name('public.agama.pemberian_rekomendasi_rohaniawan_asing');
Route::get('/public/agama/{agama}/pemberian_rekomendasi_rohaniawan_asing/data', [KeagamaanController::class, 'data_pemberian_rekomendasi_rohaniawan_asing'])
    ->name('public.agama.data_pemberian_rekomendasi_rohaniawan_asing');
Route::get('/public/agama/{agama}/pemberian_rekomendasi_rohaniawan_asing/{id}', [KeagamaanController::class, 'detail_pemberian_rekomendasi_rohaniawan_asing'])
    ->name('public.agama.detail_pemberian_rekomendasi_rohaniawan_asing');
Route::get('/public/agama/getBerita', [KeagamaanController::class, 'getBerita'])
    ->name('public.agama.getBerita');

Route::get('/public/agama/{agama}/lembaga_agama', [KeagamaanController::class, 'lembaga_agama'])
    ->name('public.agama.lembaga_agama');
Route::get('/public/agama/{agama}/lembaga_keagamaan', [KeagamaanController::class, 'lembaga_keagamaan'])
    ->name('public.agama.lembaga_keagamaan');
Route::get('/public/halal', [HalalController::class, 'index'])
    ->name('public.halal');
Route::get('/public/halal/data', [HalalController::class, 'data_halal'])
    ->name('public.data_halal');
Route::get('/public/cari_produk_halal', [HalalController::class, 'cari_produk_halal'])
    ->name('public.halal.cari_produk_halal');
Route::get('/public/cari_produk_halal/{namaProduk}', [HalalController::class, 'detail_produk_halal'])
    ->name('public.halal.detail_produk_halal');
Route::get('/public/cek_sertifikat_halal', [HalalController::class, 'cek_sertifikat_halal'])
    ->name('public.halal.cek_sertifikat_halal');
Route::get('/public/data_sertifikat_halal', [HalalController::class, 'data_sertifikat_halal'])
    ->name('public.halal.data_sertifikat_halal');
Route::get('/public/agama/satu_data_kemenag', [KeagamaanController::class, 'satu_data_kemenag'])
    ->name('public.agama.satu_data_kemenag');
Route::get('/public/kalender_hari_besar', [KeagamaanController::class, 'kalender_hari_besar'])
    ->name('public.kalender_hari_besar');


Route::get('/public/berita/list/{agama?}', [KeagamaanController::class, 'list_berita'])
    ->name('public.list_berita');
Route::get('/public/berita/data/{page}', [KeagamaanController::class, 'data_berita'])
    ->name('public.data_berita');
Route::get('/public/berita/detail/{id}', [KeagamaanController::class, 'detail_berita'])
    ->name('public.detail_berita');
Route::get('/public/berita/detail_rss', [KeagamaanController::class, 'detail_berita_rss'])
    ->name('public.detail_berita_rss');
Route::get('/public/menu_program/{jenis}', [KeagamaanController::class, 'menu_bantuan'])
    ->name('public.agama.menu_bantuan');
Route::get('/public/menu_type_program/{jenis}', [KeagamaanController::class, 'menu_type_bantuan'])
    ->name('public.agama.menu_type_bantuan');
Route::get('/public/pilih-pendis/{jenis}', [KeagamaanController::class, 'menu_pilih_pendis_bantuan'])
    ->name('public.agama.menu_pilih_pendis_bantuan');
Route::get('/public/program/{jenis}', [KeagamaanController::class, 'bantuan'])
    ->name('public.agama.bantuan');
Route::get('/public/program/{jenis}/data', [KeagamaanController::class, 'data_bantuan'])
    ->name('public.agama.data_bantuan');
Route::get('/public/program/{jenis}/data_beasiswa', [KeagamaanController::class, 'data_beasiswa'])
    ->name('public.agama.data_beasiswa');
Route::get('/public/program/{jenis}/detail/{id}', [KeagamaanController::class, 'detail_bantuan'])
    ->name('public.agama.detail_bantuan');

// Rekap Bantuan
Route::get('/public/rekapbantuan', [KeagamaanController::class, 'menu_rekap_bantuan'])
    ->name('public.agama.menu_rekap_bantuan');
Route::get('/public/{agama}/type_rekapbantuan', [KeagamaanController::class, 'menu_type_rekap_bantuan'])
    ->name('public.agama.menu_type_rekap_bantuan');
Route::get('/public/{agama}/rekapbantuan', [KeagamaanController::class, 'rekap_bantuan'])
    ->name('public.agama.rekap_bantuan');
Route::get('/public/{agama}/rekapbantuan/data', [KeagamaanController::class, 'data_rekap_bantuan'])
    ->name('public.agama.data_rekap_bantuan');
Route::get('/public/{agama}/rekapbantuan/detail/{id}', [KeagamaanController::class, 'detail_rekap_bantuan'])
    ->name('public.agama.detail_rekap_bantuan');

// Rekap Beasiswa
Route::get('/public/rekapbeasiswa', [KeagamaanController::class, 'menu_rekap_beasiswa'])
    ->name('public.agama.menu_rekap_beasiswa');
Route::get('/public/{agama}/type_rekapbeasiswa', [KeagamaanController::class, 'menu_type_rekap_beasiswa'])
    ->name('public.agama.menu_type_rekap_beasiswa');
Route::get('/public/{agama}/rekapbeasiswa', [KeagamaanController::class, 'rekap_beasiswa'])
    ->name('public.agama.rekap_beasiswa');
Route::get('/public/{agama}/rekapbeasiswa/data', [KeagamaanController::class, 'data_rekap_beasiswa'])
    ->name('public.agama.data_rekap_beasiswa');
Route::get('/public/{agama}/rekapbeasiswa/detail/{id}', [KeagamaanController::class, 'detail_rekap_beasiswa'])
    ->name('public.agama.detail_rekap_beasiswa');

// Pelatihan
Route::controller(TrainingController::class)
    ->prefix('public/training')
    ->name('public.training.')
    ->group(function () {
        Route::get('/data', 'data')->name('data');
        Route::get('/index', 'index')->name('index');
        Route::get('/{id}/show', 'show')->name('show');
        Route::get('/register/{id}', 'register')->name('register')->middleware('auth');
    });

// Islam
Route::get('/public/agama/islam/jadwal_sholat', [KeagamaanController::class, 'jadwal_sholat'])
    ->name('public.agama.islam.jadwal_sholat');
Route::get('/public/agama/islam/jadwal_sholat/data_bylocation', [KeagamaanController::class, 'jadwal_sholat_by_location'])
    ->name('public.agama.islam.jadwal_sholat_get_by_location');
Route::get('/public/agama/islam/jadwal_sholat/data_bylocation_raw', [KeagamaanController::class, 'jadwal_sholat_by_location_raw'])
    ->name('public.agama.islam.jadwal_sholat_get_by_location_raw');
Route::get('/public/agama/islam/jadwal_sholat/data_jadwal_sholat_bimas', [KeagamaanController::class, 'jadwal_sholat_bimas'])
    ->name('public.agama.islam.jadwal_sholat_bimas');
Route::get('/public/agama/islam/haji/{jenis}', [HajiController::class, 'index'])
    ->name('public.agama.islam.haji');
Route::post('/public/agama/islam/haji/cek_nomor_porsi', [HajiController::class, 'cek_nomor_porsi'])
    ->name('public.agama.islam.haji.cek_nomor_porsi');
Route::get('/public/agama/islam/alquran', [KeagamaanController::class, 'quran'])
    ->name('public.agama.islam.alquran');
Route::get('/public/agama/islam/alquran/{surat}/{idSurat}', [KeagamaanController::class, 'detail_surat_quran'])
    ->name('public.agama.islam.alquran.detail_surat');
Route::get('/public/agama/islam/get_alquran/{startlimit}/{jumlahrow}', [KeagamaanController::class, 'get_alquran'])
    ->name('public.agama.islam.get_alquran');
Route::get('/public/agama/islam/get_surah_alquran', [KeagamaanController::class, 'get_surah_alquran'])
    ->name('public.agama.islam.get_surah_alquran');
Route::get('/public/agama/islam/asrama_haji', [HajiController::class, 'asrama_haji'])
    ->name('public.agama.islam.haji.asrama_haji');
Route::get('/public/agama/islam/asrama_haji/data', [HajiController::class, 'data_asrama_haji'])
    ->name('public.agama.islam.haji.data_asrama_haji');
Route::get('/public/agama/islam/asrama_haji/{id}', [HajiController::class, 'detail_asrama_haji'])
    ->name('public.agama.islam.haji.detail_asrama_haji');
Route::get('/public/agama/islam/plhut', [HajiController::class, 'plhut'])
    ->name('public.agama.islam.haji.plhut');
Route::get('/public/agama/islam/plhut/data', [HajiController::class, 'data_plhut'])
    ->name('public.agama.islam.haji.data_plhut');
Route::get('/public/agama/islam/plhut/{id}', [HajiController::class, 'detail_plhut'])
    ->name('public.agama.islam.haji.detail_plhut');
Route::get('/public/agama/islam/pihk', [HajiController::class, 'pihk'])
    ->name('public.agama.islam.haji.pihk');
Route::get('/public/agama/islam/pihk/data', [HajiController::class, 'data_pihk'])
    ->name('public.agama.islam.haji.data_pihk');
Route::get('/public/agama/islam/pihk/{id}', [HajiController::class, 'detail_pihk'])
    ->name('public.agama.islam.haji.detail_pihk');
Route::get('/public/agama/islam/ppiu_travel', [HajiController::class, 'ppiu_travel'])
    ->name('public.agama.islam.haji.ppiu_travel');
Route::get('/public/agama/islam/ppiu_travel/data', [HajiController::class, 'data_ppiu_travel'])
    ->name('public.agama.islam.haji.data_ppiu_travel');
Route::get('/public/agama/islam/ppiu_travel/{id}', [HajiController::class, 'detail_ppiu_travel'])
    ->name('public.agama.islam.haji.detail_ppiu_travel');

// KUA
Route::get('/public/agama/islam/kua', [KuaController::class, 'index'])
    ->name('public.agama.islam.kua');
Route::get('/public/agama/islam/kua/data', [KuaController::class, 'data_kua'])
    ->name('public.agama.islam.kua.data');
Route::get('/public/agama/islam/kua/{id}', [KuaController::class, 'detail_kua'])
    ->name('public.agama.islam.kua.detail_kua');

//Katolik
Route::get('/public/agama/katolik/kitab_suci', [KeagamaanController::class, 'kitab_katolik'])
    ->name('public.agama.kitab_katolik');

// kristen
Route::get('/public/agama/kristen/sinode', [KeagamaanController::class, 'sinode'])
    ->name('public.agama.sinode');
Route::get('/public/agama/kristen/sinode/data', [KeagamaanController::class, 'data_sinode'])
    ->name('public.agama.data_sinode');
Route::get('/public/agama/kristen/sinode/{id}', [KeagamaanController::class, 'detail_sinode'])
    ->name('public.agama.detail_sinode');
Route::get('/public/agama/kristen/kitab_suci', [KeagamaanController::class, 'kitab_kristen'])
    ->name('public.agama.kitab_kristen');

// hindu
Route::get('/public/agama/hindu/pasraman', [KeagamaanController::class, 'pasraman'])
    ->name('public.agama.hindu.pasraman');
Route::get('/public/agama/hindu/pasraman/data', [KeagamaanController::class, 'data_pasraman'])
    ->name('public.agama.hindu.data_pasraman');
Route::get('/public/agama/hindu/pasraman/{id}', [KeagamaanController::class, 'detail_pasraman'])
    ->name('public.agama.hindu.detail_pasraman');
Route::get('/public/agama/hindu/kitab_suci/{kitab?}', [KeagamaanController::class, 'kitab_hindu'])
    ->name('public.agama.kitab_hindu');
Route::get('/public/agama/hindu/{jenis}/data', [KeagamaanController::class, 'data_lembaga_hindu'])
    ->name('public.hindu.data_lembaga_hindu');
Route::get('/public/agama/hindu/{jenis}/{id}', [KeagamaanController::class, 'detail_lembaga_hindu'])
    ->name('public.hindu.detail_lembaga_hindu');

// buddha
Route::get('/public/agama/buddha/organisasi', [KeagamaanController::class, 'organisasi'])
    ->name('public.agama.buddha.organisasi');
Route::get('/public/agama/buddha/majelis_perkumpulan_keagamaan', [KeagamaanController::class, 'majelis_perkumpulan_keagamaan'])
    ->name('public.agama.buddha.majelis_perkumpulan_keagamaan');
Route::get('/public/agama/buddha/yayasan_keagamaan', [KeagamaanController::class, 'yayasan_keagamaan'])
    ->name('public.agama.buddha.yayasan_keagamaan');
Route::get('/public/agama/buddha/sanggar_seni_keagamaan', [KeagamaanController::class, 'sanggar_seni_keagamaan'])
    ->name('public.agama.buddha.sanggar_seni_keagamaan');
Route::get('/public/agama/buddha/{jenis}/data', [KeagamaanController::class, 'data_lembaga_buddha'])
    ->name('public.buddha.data_lembaga_buddha');
Route::get('/public/agama/buddha/{jenis}/{id}', [KeagamaanController::class, 'detail_lembaga_buddha'])
    ->name('public.buddha.detail_lembaga_buddha');
Route::get('/public/agama/buddha/kitab_suci', [KeagamaanController::class, 'kitab_buddha'])
    ->name('public.agama.kitab_buddha');


// khonghucu
Route::get('/public/agama/khonghucu/yayasan', [KeagamaanController::class, 'yayasan'])
    ->name('public.agama.khonghucu.yayasan');
Route::get('/public/agama/khonghucu/yayasan/data', [KeagamaanController::class, 'data_yayasan_khonghucu'])
    ->name('public.agama.khonghucu.data_yayasan_khonghucu');
Route::get('/public/agama/khonghucu/yayasan/{id}', [KeagamaanController::class, 'detail_yayasan_khonghucu'])
    ->name('public.agama.khonghucu.detail_yayasan_khonghucu');
Route::get('/public/agama/khonghucu/penyuluh', [KeagamaanController::class, 'penyuluh_khonghucu'])
    ->name('public.agama.khonghucu.penyuluh');
Route::get('/public/agama/khonghucu/penyuluh/data', [KeagamaanController::class, 'data_penyuluh_khonghucu'])
    ->name('public.agama.khonghucu.data_penyuluh_khonghucu');
Route::get('/public/agama/khonghucu/penyuluh/{id}', [KeagamaanController::class, 'detail_penyuluh_khonghucu'])
    ->name('public.agama.khonghucu.detail_penyuluh_khonghucu');
Route::get('/public/agama/khonghucu/kitab_suci/{kitab?}', [KeagamaanController::class, 'kitab_khonghucu'])
    ->name('public.agama.kitab_khonghucu');

// Routes Pendidikan
Route::get('/public/pendidikan', [PendidikanController::class, 'index'])
    ->name('public.pendidikan');
Route::get('/public/epustaka', [PendidikanController::class, 'epustaka'])
    ->name('public.pendidikan.epustaka');
Route::get('/public/epustaka/data', [PendidikanController::class, 'data_epustaka'])
    ->name('public.pendidikan.data_epustaka');
Route::get('/public/epustaka/{id}', [PendidikanController::class, 'detail_epustaka'])
    ->name('public.pendidikan.detail_epustaka');
Route::get('/public/video_pembelajaran', [PendidikanController::class, 'video_pembelajaran'])
    ->name('public.pendidikan.video_pembelajaran');
Route::get('/public/video_pembelajaran/data', [PendidikanController::class, 'data_video_pembelajaran'])
    ->name('public.pendidikan.data_video_pembelajaran');
Route::get('/public/video_pembelajaran/{id}', [PendidikanController::class, 'detail_video_pembelajaran'])
    ->name('public.pendidikan.detail_video_pembelajaran');
Route::get('/public/lembaga_pendidikan', [PendidikanController::class, 'menu_lembaga_pendidikan'])
    ->name('public.pendidikan.menu_lembaga_pendidikan');
Route::get('/public/pendidikan/lembaga_pendidikan/{agama}/{jenisLembaga}', [PendidikanController::class, 'lembaga_pendidikan'])
    ->name('public.pendidikan.lembaga_pendidikan');
Route::get('/public/pendidikan/lembaga_pendidikan/{agama}/{jenisLembaga}/data', [PendidikanController::class, 'data_lembaga_pendidikan'])
    ->name('public.pendidikan.data_lembaga_pendidikan');
Route::get('/public/pendidikan/lembaga_pendidikan/{agama}/{jenisLembaga}/detail/{id}', [PendidikanController::class, 'detail_lembaga_pendidikan'])
    ->name('public.pendidikan.detail_lembaga_pendidikan');
Route::get('/public/pendidikan/lembaga_pendidikan/get_provinsi_lembaga_islam', [PendidikanController::class, 'get_provinsi_lembaga_islam'])
    ->name('public.pendidikan.get_provinsi_lembaga_islam');

Route::get('/public/pendidikan/lembaga_pendidikan/islam', [PendidikanController::class, 'islam'])
    ->name('public.lembaga_pendidikan.islam');
Route::get('/public/pendidikan/lembaga_pendidikan/kristen', [PendidikanController::class, 'kristen'])
    ->name('public.lembaga_pendidikan.kristen');
Route::get('/public/pendidikan/lembaga_pendidikan/katolik', [PendidikanController::class, 'katolik'])
    ->name('public.lembaga_pendidikan.katolik');
Route::get('/public/pendidikan/lembaga_pendidikan/hindu', [PendidikanController::class, 'hindu'])
    ->name('public.lembaga_pendidikan.hindu');
Route::get('/public/pendidikan/lembaga_pendidikan/buddha', [PendidikanController::class, 'buddha'])
    ->name('public.lembaga_pendidikan.buddha');
Route::get('/public/pendidikan/lembaga_pendidikan/khonghucu', [PendidikanController::class, 'khonghucu'])
    ->name('public.lembaga_pendidikan.khonghucu');


//Pendaftaran Haji
Route::group(
    [
        'middleware' => 'auth'
    ],
    function () {
        Route::get('/pendaftaran_haji/list_akun', [PendaftaranHajiController::class, 'listAkun'])
            ->name('public.pendaftaran_haji.list_akun');
        Route::post('/pendaftaran_haji/hubungkan', [PendaftaranHajiController::class, 'hubungkan'])
            ->name('public.pendaftaran_haji.hubungkan');
        Route::get('/pendaftaran_haji/login', [PendaftaranHajiController::class, 'login'])
            ->name('public.pendaftaran_haji.login');
        Route::post('/pendaftaran_haji/post_login', [PendaftaranHajiController::class, 'postLogin'])
            ->name('public.pendaftaran_haji.post_login');
        Route::get('/pendaftaran_haji/list_menu', [PendaftaranHajiController::class, 'listMenu'])
            ->name('public.pendaftaran_haji.list_menu');
        Route::get('/pendaftaran_haji/cek_validasi/{next_route}', [PendaftaranHajiController::class, 'cekValidasi'])
            ->name('public.pendaftaran_haji.cek_validasi');
        Route::post('/pendaftaran_haji/post_cek_validasi', [PendaftaranHajiController::class, 'postCekValidasi'])
            ->name('public.pendaftaran_haji.post_cek_validasi');
        Route::get('/pendaftaran_haji/dokumen_pendaftaran', [PendaftaranHajiController::class, 'dokumenPendaftaran'])
            ->name('public.pendaftaran_haji.dokumen_pendaftaran');
        Route::post('/pendaftaran_haji/post_dokumen_pendaftaran', [PendaftaranHajiController::class, 'postDokumenPendaftaran'])->name('public.pendaftaran_haji.post_dokumen_pendaftaran');
        Route::get('/pendaftaran_haji/upload_dokumen/{type}/{statusUploadFile}', [PendaftaranHajiController::class, 'uploadDokumen'])->name('public.pendaftaran_haji.upload_dokumen');
        Route::post('/pendaftaran_haji/get_dokumen', [PendaftaranHajiController::class, 'getDokumen'])
            ->name('public.pendaftaran_haji.get_dokumen');
        Route::post('/pendaftaran_haji/post_upload_dokumen', [PendaftaranHajiController::class, 'postUploadDokumen'])
            ->name('public.pendaftaran_haji.post_upload_dokumen');
        Route::post('/pendaftaran_haji/post_ajukan_dokumen', [PendaftaranHajiController::class, 'postAjukanDokumen'])
            ->name('public.pendaftaran_haji.post_ajukan_dokumen');
        Route::get('/pendaftaran_haji/status_pendaftaran', [PendaftaranHajiController::class, 'statusPendaftaran'])
            ->name('public.pendaftaran_haji.status_pendaftaran');

        Route::get('/pendaftaran_haji/cek_registrasi', [PendaftaranHajiController::class, 'cekRegistrasi'])
            ->name('public.pendaftaran_haji.cek_registrasi');
        Route::post('/pendaftaran_haji/post_cek_registrasi', [PendaftaranHajiController::class, 'postCekRegistrasi'])
            ->name('public.pendaftaran_haji.post_cek_registrasi');
        Route::get('/pendaftaran_haji/registrasi_jamaah', [PendaftaranHajiController::class, 'registrasiJamaah'])
            ->name('public.pendaftaran_haji.registrasi_jamaah');
        Route::post('/pendaftaran_haji/post_registrasi_jamaah', [PendaftaranHajiController::class, 'postRegistrasiJamaah'])->name('public.pendaftaran_haji.post_registrasi_jamaah');

        Route::get('/public/logout', [AuthenticationController::class, 'logout'])->name('public.logout');
    }
);

Route::get('/dashboard')
    ->middleware(['auth', 'redirect_by_role'])
    ->name('dashboard');

// SSO Pegawai Login
Route::get('/login_sso', [SSOController::class, 'login'])
    ->name('sso.login');
Route::get('/login_sso/callback', [SSOController::class, 'callback'])
    ->name('sso.callback');

Route::group([
    'middleware' => 'level:registered,pegawai,menteri,ditjen,direktorat',
    'as' => 'registered.'
], function () {
    // Manage Data Halal
    Route::post('/pendaftaran_halal/get-data', [HalalController::class, 'get_data'])
        ->name('halal.pendaftaran_halal.get.data');
    Route::post('/pendaftaran_halal/store-api', [HalalController::class, 'store_api'])
        ->name('halal.pendaftaran_halal.store.api');
    Route::post('/pendaftaran_halal/update-api', [HalalController::class, 'update_api'])
        ->name('halal.pendaftaran_halal.update.api');
    Route::post('/pendaftaran_halal/delete-api', [HalalController::class, 'delete_api'])
        ->name('halal.pendaftaran_halal.delete.api');
    Route::post('/pendaftaran_halal/upload-api', [HalalController::class, 'upload_api'])
        ->name('halal.pendaftaran_halal.upload.api');

    //View Halal
    Route::get('/pendaftaran_halal/register', [HalalController::class, 'register_halal'])
        ->name('halal.register');
    Route::get('/pendaftaran_halal/registrasi-umk', [HalalController::class, 'registrasi_umk'])
        ->name('halal.registrasi_umk');
    Route::get('/pendaftaran_halal/registrasi-selfdeclare', [HalalController::class, 'reg_selfdeclare'])
        ->name('halal.reg_selfdeclare');

    // Pendaftaran Nikah
    Route::get('/pendaftaran_nikah/form', [NikahController::class, 'pendaftaran_nikah'])
        ->name('nikah.pendaftaran_nikah');
    Route::post('/pendaftaran_nikah/master/kabupaten', [NikahController::class, 'getKabupaten'])
        ->name('nikah.pendaftaran_nikah.master.kabupaten');
    Route::post('/pendaftaran_nikah/master/kecamatan', [NikahController::class, 'getKecamatan'])
        ->name('nikah.pendaftaran_nikah.master.kecamatan');
    Route::post('/pendaftaran_nikah/master/kelurahan', [NikahController::class, 'getKelurahan'])
        ->name('nikah.pendaftaran_nikah.master.kelurahan');
    Route::post('/pendaftaran_nikah/master/kua', [NikahController::class, 'getKua'])
        ->name('nikah.pendaftaran_nikah.master.kua');
    Route::post('/pendaftaran_nikah/master/ceknik', [NikahController::class, 'cekNik'])
        ->name('nikah.pendaftaran_nikah.master.ceknik');
    Route::post('/pendaftaran_nikah/post_pendaftaran_nikah', [NikahController::class, 'postPendaftaranNikah'])
        ->name('nikah.pendaftaran_nikah.master.post_pendaftaran_nikah');
    Route::get('/pendaftaran_nikah/cetak_bukti_pendaftaran/{no_daftar}', [NikahController::class, 'cetakBuktiPendaftaran'])->name('nikah.pendaftaran_nikah.cetak_bukti_pendaftaran');
    Route::get('/pendaftaran_nikah/dokumen_persyaratan', [NikahController::class, 'dokumenPersyaratan'])
        ->name('nikah.pendaftaran_nikah.dokumen_persyaratan');

    // Riwayat Pendaftaran
    Route::get('/riwayat_pendaftaran/{jenis_pendaftaran}', [RiwayatPendaftaran::class, 'index'])
        ->name('riwayat_pendaftaran.index');
});

Route::middleware(['auth', 'level:satker,admin'])->group(function () {
    Route::controller(BeasiswaController::class)
        ->prefix('beasiswa')
        ->name('beasiswa.')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::get('/import', 'import')->name('import');
            Route::post('/process', 'process')->name('process');
            Route::post('/store', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::get('/{id}/show', 'show')->name('show');
            Route::put('/update/{id}', 'update')->name('update');
            Route::delete('/destroy/{id}', 'destroy')->name('destroy');

            Route::post('/published', 'published')->name('published');
            Route::post('/unpublished', 'unpublished')->name('unpublished');

            Route::controller(RekapBeasiswaController::class)
                ->prefix('rekap')
                ->name('rekap.')
                ->group(function () {

                    Route::get('/create/{beasiswa_id}', 'create')->name('create');
                    Route::get('/import/{beasiswa_id}', 'import')->name('import');
                    Route::post('/process', 'process')->name('process');
                    Route::post('/store', 'store')->name('store');
                    Route::get('/{id}/edit/{beasiswa_id}', 'edit')->name('edit');
                    Route::put('/update/{id}', 'update')->name('update');
                    Route::delete('/destroy/{id}', 'destroy')->name('destroy');

                    Route::post('/published', 'published')->name('published');
                    Route::post('/unpublished', 'unpublished')->name('unpublished');
                });
        });

    Route::controller(BantuanController::class)
        ->prefix('bantuan')
        ->name('bantuan.')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/create', 'create')->name('create');
            Route::get('/import', 'import')->name('import');
            Route::post('/process', 'process')->name('process');
            Route::post('/store', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::get('/{id}/show', 'show')->name('show');
            Route::put('/update/{id}', 'update')->name('update');
            Route::delete('/destroy/{id}', 'destroy')->name('destroy');

            Route::post('/published', 'published')->name('published');
            Route::post('/unpublished', 'unpublished')->name('unpublished');

            Route::controller(RekapBantuanController::class)
                ->prefix('rekap')
                ->name('rekap.')
                ->group(function () {
                    Route::get('/create/{bantuan_id}', 'create')->name('create');
                    Route::get('/import/{bantuan_id}', 'import')->name('import');
                    Route::post('/process', 'process')->name('process');
                    Route::post('/store', 'store')->name('store');
                    Route::get('/{id}/edit/{bantuan_id}', 'edit')->name('edit');
                    Route::put('/update/{id}', 'update')->name('update');
                    Route::delete('/destroy/{id}', 'destroy')->name('destroy');

                    Route::post('/published', 'published')->name('published');
                    Route::post('/unpublished', 'unpublished')->name('unpublished');
                });
        });

    Route::controller(PelatihanController::class)
        ->prefix('pelatihan')
        ->name('pelatihan.')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/update/{id}', 'update')->name('update');

            Route::post('/published', 'published')->name('published');
            Route::post('/unpublished', 'unpublished')->name('unpublished');
        });

    Route::controller(DokumenGeneralBantuanController::class)
        ->prefix('dokumen_general_bantuan')
        ->name('dokumen_general_bantuan.')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/data', [DokumenGeneralBantuanController::class, 'data'])->name('data');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/update/{id}', 'update')->name('update');
            Route::delete('/destroy/{id}', 'destroy')->name('destroy');
        });

    Route::controller(TahapanBantuanController::class)
        ->prefix('tahapan_bantuan')
        ->name('tahapan_bantuan.')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/data', [TahapanBantuanController::class, 'data'])->name('data');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/update/{id}', 'update')->name('update');
            Route::delete('/destroy/{id}', 'destroy')->name('destroy');
        });

    Route::controller(TargetBantuanController::class)
        ->prefix('target_bantuan')
        ->name('target_bantuan.')
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/data', [TargetBantuanController::class, 'data'])->name('data');
            Route::get('/create', 'create')->name('create');
            Route::post('/store', 'store')->name('store');
            Route::get('/{id}/edit', 'edit')->name('edit');
            Route::put('/update/{id}', 'update')->name('update');
            Route::delete('/destroy/{id}', 'destroy')->name('destroy');
        });
});

Route::prefix('oauth2')
    ->name('oauth2.')
    ->group(function () {
        Route::get('redirect', [OauthTokenController::class, 'redirect'])->name('redirect');
        Route::get('callback', [OauthTokenController::class, 'callback'])->name('callback');
    });

Route::middleware('auth')
    ->prefix('datatable-list')
    ->name('datatable-list.')
    ->group(base_path('/routes/datatables.php'));

Route::middleware('auth')
    ->prefix('select2')
    ->name('select2.')
    ->group(base_path('/routes/select2.php'));

Route::middleware('auth')
    ->prefix('sort')
    ->name('sort.')
    ->group(base_path('/routes/sort.php'));

require __DIR__ . '/auth.php';
