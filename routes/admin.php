<?php

use App\Http\Controllers\Admin\AgamaController;
use App\Http\Controllers\Admin\AsramaHajiController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\BantuanController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\BukuPelajaranController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DirektoratController;
use App\Http\Controllers\Admin\DitjenController;
use App\Http\Controllers\Admin\DoaController;
use App\Http\Controllers\Admin\JenisDoaController;
use App\Http\Controllers\Admin\JenisLembagaController;
use App\Http\Controllers\Admin\JenisOrmasController;
use App\Http\Controllers\Admin\JenisPanduanController;
use App\Http\Controllers\Admin\JenisProdukHalalController;
use App\Http\Controllers\Admin\JenisTempatIbadahController;
use App\Http\Controllers\Admin\JenisTokohAgamaController;
use App\Http\Controllers\Admin\KabupatenController;
use App\Http\Controllers\Admin\KalenderAgamaController;
use App\Http\Controllers\Admin\KategoriBeasiswaBantuanController;
use App\Http\Controllers\Admin\KategoriBeritaController;
use App\Http\Controllers\Admin\KecamatanController;
use App\Http\Controllers\Admin\KelolaMenuController;
use App\Http\Controllers\Admin\KelurahanController;
use App\Http\Controllers\Admin\KuaController;
use App\Http\Controllers\Admin\LembagaBuddhaController;
use App\Http\Controllers\Admin\LembagaHinduController;
use App\Http\Controllers\Admin\LembagaPendidikanController;
use App\Http\Controllers\Admin\MateriKeagamaanController;
use App\Http\Controllers\Admin\OrmasController;
use App\Http\Controllers\Admin\PanduanController;
use App\Http\Controllers\Admin\PegawaiController;
use App\Http\Controllers\Admin\PemberianRohaniawanController;
use App\Http\Controllers\Admin\PenyuluhKhonghucuController;
use App\Http\Controllers\Admin\PeriodeBantuanController;
use App\Http\Controllers\Admin\ProvinsiController;
use App\Http\Controllers\Admin\ReleaseMobileController;
use App\Http\Controllers\Admin\SatkerController;
use App\Http\Controllers\Admin\SinodeController;
use App\Http\Controllers\Admin\TempatIbadahController;
use App\Http\Controllers\Admin\TokohAgamaController;
use App\Http\Controllers\Admin\VideoKerohanianController;
use App\Http\Controllers\Admin\VideoPelajaranController;
use App\Http\Controllers\Admin\YayasanKhonghucuController;
use App\Http\Controllers\KategoriLayananController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\MenuPublikMobileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::post('/list_kabupaten', [MainController::class, 'list_kabupaten'])->name('list_kabupaten');
Route::post('/list_kecamatan', [MainController::class, 'list_kecamatan'])->name('list_kecamatan');
Route::post('/list_kelurahan', [MainController::class, 'list_kelurahan'])->name('list_kelurahan');

Route::middleware('level:admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/ganti_password', [DashboardController::class, 'ganti_password'])->name('ganti_password');
        Route::post('/action_ganti_password', [DashboardController::class, 'action_ganti_password'])->name('action_ganti_password');

        // Data Master
        Route::name('master.')
            ->prefix('master')
            ->group(function () {

            // Agama
            Route::resource('/agama', AgamaController::class, [
                'names' => 'agama'
            ]);

            // Jenis Lembaga
            Route::get('/jenis-lembaga/data', [JenisLembagaController::class, 'data'])->name('jenis_lembaga.data');
            Route::resource('/jenis-lembaga', JenisLembagaController::class, ['names' => 'jenis_lembaga']);

            // Jenis Tempat Ibadah
            Route::resource('/jenis-tempat-ibadah', JenisTempatIbadahController::class, [
                'names' => 'jenis_tempat_ibadah'
            ]);

            // Jenis Ormas
            Route::resource('/jenis-ormas', JenisOrmasController::class, [
                'names' => 'jenis_ormas'
            ]);

            // Jenis Tokoh Agama
            Route::resource('/jenis-tokoh-agama', JenisTokohAgamaController::class, [
                'names' => 'jenis_tokoh_agama'
            ]);

            // Jenis Produk Halal
            Route::get('/jenis-produk-halal/data', [JenisProdukHalalController::class, 'data'])->name('jenis_produk_halal.data');
            Route::resource('/jenis-produk-halal', JenisProdukHalalController::class, ['names' => 'jenis_produk_halal']);

            // Jenis Panduan
            Route::get('/jenis-panduan/data', [JenisPanduanController::class, 'data'])->name('jenis_panduan.data');
            Route::resource('/jenis-panduan', JenisPanduanController::class, ['names' => 'jenis_panduan']);

            // Jenis Doa
            Route::get('/jenis-doa/data', [JenisDoaController::class, 'data'])->name('jenis_doa.data');
            Route::resource('/jenis-doa', JenisDoaController::class, ['names' => 'jenis_doa']);

            // Kategori Berita
            Route::get('/kategori-berita/data', [KategoriBeritaController::class, 'data'])->name('kategori_berita.data');
            Route::resource('/kategori-berita', KategoriBeritaController::class, ['names' => 'kategori_berita']);

            // Kategori Beasiswa Bantuan
            Route::get('/kategori-beasiswa-bantuan/data', [KategoriBeasiswaBantuanController::class, 'data'])->name('kategori_beasiswa_bantuan.data');
            Route::resource('/kategori-beasiswa-bantuan', KategoriBeasiswaBantuanController::class, ['names' => 'kategori_beasiswa_bantuan']);

            // Provinsi
            Route::get('/provinsi', [ProvinsiController::class, 'index'])->name('provinsi.index');

            // Kabupaten
            Route::get('/kabupaten', [KabupatenController::class, 'index'])->name('kabupaten.index');

            // Kecamatan
            Route::get('/kecamatan', [KecamatanController::class, 'index'])->name('kecamatan.index');

            // Kelurahan
            Route::get('/kelurahan', [KelurahanController::class, 'index'])->name('kelurahan.index');

            // Release Mobile
            Route::get('/release-mobile', [ReleaseMobileController::class, 'index'])->name('release_mobile.index');
            Route::post('/release-mobile/{id}', [ReleaseMobileController::class, 'update'])->name('release_mobile.update');

            // Periode Bantuan
            Route::get('/periode-bantuan/data', [PeriodeBantuanController::class, 'data'])->name('periode_bantuan.data');
            Route::resource('/periode-bantuan', PeriodeBantuanController::class, ['names' => 'periode_bantuan']);

        });

        // Pegawai
        Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');
        Route::get('/pegawai/data', [PegawaiController::class, 'data'])->name('pegawai.data');
        Route::get('/pegawai/sync-data-pegawai', [PegawaiController::class, 'sync_data_simpeg_pegawai'])->name('pegawai.sync_data_simpeg_pegawai');
        Route::get('/pegawai/import_ref_server_simpeg', [PegawaiController::class, 'import_ref_server_simpeg'])->name('pegawai.import_ref_server_simpeg');
        Route::post('/pegawai/file_import_ref_server_simpeg', [PegawaiController::class, 'file_import_ref_server_simpeg'])->name('pegawai.file_import_ref_server_simpeg');

        //  Berita
        Route::resource('/berita', BeritaController::class, ['names' => 'berita']);

        // Data Ormas
        Route::get('/ormas/import', [OrmasController::class, 'import'])->name('ormas.import');
        Route::post('/ormas/import', [OrmasController::class, 'fileImport'])->name('ormas.fileImport');
        Route::resource('/ormas', OrmasController::class, ['names' => 'ormas']);

        // Data Tokoh Agama
        Route::get('/tokoh-agama/import', [TokohAgamaController::class, 'import'])->name('tokoh_agama.import');
        Route::post('/tokoh-agama/import', [TokohAgamaController::class, 'fileImport'])->name('tokoh_agama.fileImport');
        Route::resource('/tokoh-agama', TokohAgamaController::class, ['names' => 'tokoh_agama']);

        // Data Panduan
        Route::resource('/panduan', PanduanController::class, ['names' => 'panduan']);

        // Data Doa
        Route::resource('/doa', DoaController::class, ['names' => 'doa']);

        // Direktorat Jendral
        Route::get('/direktorat-jenderal/data', [DitjenController::class, 'data'])->name('ditjen.data');
        Route::resource('/direktorat-jenderal', DitjenController::class, ['names' => 'ditjen']);

        // Direktorat
        Route::get('/direktorat/data', [DirektoratController::class, 'data'])->name('direktorat.data');
        Route::resource('/direktorat', DirektoratController::class, ['names' => 'direktorat']);

        // Satker
        Route::get('/satker/data', [SatkerController::class, 'data'])->name('satker.data');
        Route::resource('/satker', SatkerController::class, ['names' => 'satker']);

        // Asrama Haji
        Route::get('/asrama-haji/data', [AsramaHajiController::class, 'data'])->name('asrama_haji.data');
        Route::get('/asrama-haji', [AsramaHajiController::class, 'index'])->name('asrama_haji.index');
        Route::get('/asrama-haji/import', [AsramaHajiController::class, 'import'])->name('asrama_haji.import');
        Route::post('/asrama-haji/import', [AsramaHajiController::class, 'fileImport'])->name('asrama_haji.fileImport');
        Route::get('/haji/sync_data_plhut', [AsramaHajiController::class, 'sync_data_plhut'])->name('haji.sync_data_plhut');
        Route::get('/haji/sync_data_pihk', [AsramaHajiController::class, 'sync_data_pihk'])->name('haji.sync_data_pihk');
        Route::get('/haji/sync_data_ppiu_travel', [AsramaHajiController::class, 'sync_data_ppiu_travel'])->name('haji.sync_data_ppiu_travel');
        Route::get('/haji/get_latlong_ppiu_travel', [AsramaHajiController::class, 'get_latlong_ppiu_travel'])->name('haji.get_latlong_ppiu_travel');
        Route::get('/haji/get_latlong_plhut', [AsramaHajiController::class, 'get_latlong_plhut'])->name('haji.get_latlong_plhut');
        Route::get('/haji/get_latlong_pihk', [AsramaHajiController::class, 'get_latlong_pihk'])->name('haji.get_latlong_pihk');

        // Tempat Ibadah
        Route::get('/tempat-ibadah/get_prov_kab_id_masjid', [TempatIbadahController::class, 'get_prov_kab_id_masjid'])->name('tempat_ibadah.get_prov_kab_id_masjid');
        Route::get('/tempat-ibadah/get_latlong_masjid', [TempatIbadahController::class, 'get_latlong_masjid'])->name('tempat_ibadah.get_latlong_masjid');
        Route::get('/tempat-ibadah/get_latlong_tempat_ibadah/{agamaId}', [TempatIbadahController::class, 'get_latlong_tempat_ibadah'])->name('haji.get_latlong_tempat_ibadah');
        Route::get('/tempat-ibadah/get_data_masjid', [TempatIbadahController::class, 'get_data_masjid'])->name('tempat_ibadah.get_data_masjid');
        Route::get('/tempat-ibadah/get_data_mushalla', [TempatIbadahController::class, 'get_data_mushalla'])->name('tempat_ibadah.get_data_mushalla');
        Route::get('/tempat-ibadah/import', [TempatIbadahController::class, 'import'])->name('tempat_ibadah.import');
        Route::post('/tempat-ibadah/import', [TempatIbadahController::class, 'fileImport'])->name('tempat_ibadah.fileImport');
        Route::get('/tempat-ibadah', [TempatIbadahController::class, 'index'])->name('tempat_ibadah.index');
        Route::post('/tempat-ibadah', [TempatIbadahController::class, 'store'])->name('tempat_ibadah.store');
        Route::get('/tempat-ibadah/create', [TempatIbadahController::class, 'create'])->name('tempat_ibadah.create');
        Route::get('/tempat-ibadah/{id}/edit', [TempatIbadahController::class, 'edit'])->name('tempat_ibadah.edit');
        Route::put('/tempat-ibadah/{id}', [TempatIbadahController::class, 'update'])->name('tempat_ibadah.update');
        Route::delete('/tempat-ibadah/{id}', [TempatIbadahController::class, 'destroy'])->name('tempat_ibadah.destroy');

        // KUA
        Route::get('/kua/data', [KuaController::class, 'data'])->name('kua.data');
        Route::get('/kua', [KuaController::class, 'index'])->name('kua.index');
        Route::get('/kua/update_kabprov_id', [KuaController::class, 'update_kabprov_id'])->name('kua.update_kabprov_id');
        Route::get('/kua/sync_data', [KuaController::class, 'sync_data'])->name('kua.sync_data');

        // Materi Keagamaan
        Route::resource('/materi-keagamaan', MateriKeagamaanController::class, ['names' => 'materi_keagamaan']);

        // Video Kerohanian
        Route::get('/video-kerohanian/import', [VideoKerohanianController::class, 'import'])->name('video_kerohanian.import');
        Route::post('/video-kerohanian/import', [VideoKerohanianController::class, 'fileImport'])->name('video_kerohanian.fileImport');
        Route::resource('/video-kerohanian', VideoKerohanianController::class, ['names' => 'video_kerohanian']);

        // Sinode
        Route::get('/sinode/data', [SinodeController::class, 'data'])->name('sinode.data');
        Route::get('/sinode/import', [SinodeController::class, 'import'])->name('sinode.import');
        Route::post('/sinode/import', [SinodeController::class, 'fileImport'])->name('sinode.fileImport');
        Route::resource('/sinode', SinodeController::class, ['names' => 'sinode']);

        // Lembaga Pendidikan
        Route::get('/lembaga-pendidikan/data', [LembagaPendidikanController::class, 'data'])->name('lembaga_pendidikan.data');
        Route::get('/lembaga-pendidikan/import', [LembagaPendidikanController::class, 'import'])->name('lembaga_pendidikan.import');
        Route::post('/lembaga-pendidikan/import', [LembagaPendidikanController::class, 'fileImport'])->name('lembaga_pendidikan.fileImport');
        Route::resource('/lembaga-pendidikan', LembagaPendidikanController::class, ['names' => 'lembaga_pendidikan']);

        // Pemberian Kerohaniawan
        Route::get('/pemberian-rohaniawan/data', [PemberianRohaniawanController::class, 'data'])->name('pemberian_rohaniawan.data');
        Route::get('/pemberian-rohaniawan/import', [PemberianRohaniawanController::class, 'import'])->name('pemberian_rohaniawan.import');
        Route::post('/pemberian-rohaniawan/import', [PemberianRohaniawanController::class, 'fileImport'])->name('pemberian_rohaniawan.fileImport');
        Route::resource('/pemberian-rohaniawan', PemberianRohaniawanController::class, ['names' => 'pemberian_rohaniawan']);

        // Lembaga Buddha
        Route::controller(LembagaBuddhaController::class)
            ->prefix('lembaga-buddha')
            ->name('lembaga_buddha.')
            ->whereIn('jenis_lembaga', [
                'sanggar-seni-buddha',
                'majelis-perkumpulan-buddha',
                'organisasi-keagamaan-buddha',
                'yayasan-keagamaan-buddha'
            ])
            ->group(function () {

            Route::get('/{jenis_lembaga}', 'index')->name('index');
            Route::post('/{jenis_lembaga}', 'store')->name('store');
            Route::post('/{jenis_lembaga}/import', 'fileImport')->name('fileImport');
            Route::get('/{jenis_lembaga}/data', 'data')->name('data');
            Route::get('/{jenis_lembaga}/import', 'import')->name('import');
            Route::get('/{jenis_lembaga}/create', 'create')->name('create');
            Route::get('/{jenis_lembaga}/{id}/edit', 'edit')->name('edit');
            Route::put('/{jenis_lembaga}/{id}', 'update')->name('update');
            Route::delete('/{jenis_lembaga}/{id}', 'destroy')->name('destroy');
        });

        // Lembaga Hindu
        Route::name('lembaga_hindu.')
            ->prefix('lembaga-hindu')
            ->controller(LembagaHinduController::class)
            ->whereIn('jenis', [
                'lembaga-agama',
                'lembaga-keagamaan'
            ])
            ->group(function () {

            Route::get('/{jenis}', 'index')->name('index');
            Route::post('/{jenis}', 'store')->name('store');
            Route::post('/{jenis}/import', 'fileImport')->name('fileImport');
            Route::get('/{jenis}/data', 'data')->name('data');
            Route::get('/{jenis}/import', 'import')->name('import');
            Route::get('/{jenis}/create', 'create')->name('create');
            Route::get('/{jenis}/{id}/edit', 'edit')->name('edit');
            Route::put('/{jenis}/{id}', 'update')->name('update');
            Route::delete('/{jenis}/{id}', 'destroy')->name('destroy');
        });

        // Yayasan Khonghucu
        Route::get('/yayasan-khonghucu/data', [YayasanKhonghucuController::class, 'data'])->name('yayasan_khonghucu.data');
        Route::get('/yayasan-khonghucu/import', [YayasanKhonghucuController::class, 'import'])->name('yayasan_khonghucu.import');
        Route::post('/yayasan-khonghucu/import', [YayasanKhonghucuController::class, 'fileImport'])->name('yayasan_khonghucu.fileImport');

        Route::get('/yayasan-khonghucu', [YayasanKhonghucuController::class, 'index'])->name('yayasan_khonghucu.index');
        Route::post('/yayasan-khonghucu', [YayasanKhonghucuController::class, 'store'])->name('yayasan_khonghucu.store');
        Route::get('/yayasan-khonghucu/create', [YayasanKhonghucuController::class, 'create'])->name('yayasan_khonghucu.create');
        Route::get('/yayasan-khonghucu/{id}/edit', [YayasanKhonghucuController::class, 'edit'])->name('yayasan_khonghucu.edit');
        Route::put('/yayasan-khonghucu/{id}', [YayasanKhonghucuController::class, 'update'])->name('yayasan_khonghucu.update');
        Route::delete('/yayasan-khonghucu/{id}', [YayasanKhonghucuController::class, 'destroy'])->name('yayasan_khonghucu.destroy');

        // Penyuluh Khonghucu
        Route::get('/penyuluh-khonghucu/data', [PenyuluhKhonghucuController::class, 'data'])->name('penyuluh_khonghucu.data');
        Route::get('/penyuluh-khonghucu/import', [PenyuluhKhonghucuController::class, 'import'])->name('penyuluh_khonghucu.import');
        Route::post('/penyuluh-khonghucu/import', [PenyuluhKhonghucuController::class, 'fileImport'])->name('penyuluh_khonghucu.fileImport');

        Route::get('/penyuluh-khonghucu', [PenyuluhKhonghucuController::class, 'index'])->name('penyuluh_khonghucu.index');
        Route::post('/penyuluh-khonghucu', [PenyuluhKhonghucuController::class, 'store'])->name('penyuluh_khonghucu.store');
        Route::get('/penyuluh-khonghucu/create', [PenyuluhKhonghucuController::class, 'create'])->name('penyuluh_khonghucu.create');
        Route::get('/penyuluh-khonghucu/{id}/edit', [PenyuluhKhonghucuController::class, 'edit'])->name('penyuluh_khonghucu.edit');
        Route::put('/penyuluh-khonghucu/{id}', [PenyuluhKhonghucuController::class, 'update'])->name('penyuluh_khonghucu.update');
        Route::delete('/penyuluh-khonghucu/{id}', [PenyuluhKhonghucuController::class, 'destroy'])->name('penyuluh_khonghucu.destroy');

        // Video Pelajaran
        Route::get('/video-pelajaran/import', [VideoPelajaranController::class, 'import'])->name('video_pelajaran.import');
        Route::post('/video-pelajaran/import', [VideoPelajaranController::class, 'fileImport'])->name('video_pelajaran.fileImport');
        Route::get('/video-pelajaran/data', [VideoPelajaranController::class, 'data'])->name('video_pelajaran.data');
        Route::resource('/video-pelajaran', VideoPelajaranController::class, ['names' => 'video_pelajaran']);

        // Buku Pelajaran
        Route::get('/buku-pelajaran/data', [BukuPelajaranController::class, 'data'])->name('buku_pelajaran.data');
        Route::resource('/buku-pelajaran', BukuPelajaranController::class, ['names' => 'buku_pelajaran']);

        // Banner
        Route::get('/banner/data', [BannerController::class, 'data'])->name('banner.data');
        Route::resource('/banner', BannerController::class, ['names' => 'banner']);

        // Kalender Agama
        Route::get('/kalender-agama/data', [KalenderAgamaController::class, 'data'])->name('kalender_agama.data');
        Route::get('/kalender-agama/import', [KalenderAgamaController::class, 'import'])->name('kalender_agama.import');
        Route::post('/kalender-agama/import', [KalenderAgamaController::class, 'fileImport'])->name('kalender_agama.fileImport');

        Route::get('/kalender-agama', [KalenderAgamaController::class, 'index'])->name('kalender_agama.index');
        Route::post('/kalender-agama', [KalenderAgamaController::class, 'store'])->name('kalender_agama.store');
        Route::get('/kalender-agama/create', [KalenderAgamaController::class, 'create'])->name('kalender_agama.create');
        Route::get('/kalender-agama/{id}/edit', [KalenderAgamaController::class, 'edit'])->name('kalender_agama.edit');
        Route::put('/kalender-agama/{id}', [KalenderAgamaController::class, 'update'])->name('kalender_agama.update');
        Route::delete('/kalender-agama/{id}', [KalenderAgamaController::class, 'destroy'])->name('kalender_agama.destroy');

        Route::get('/list-direktorat-by-ditjen', [BantuanController::class, 'list_direktorat'])->name('bantuan.list_direktorat');

        // Kelola Menu
        Route::get('/kelola_menu/data', [KelolaMenuController::class, 'data'])->name('kelola_menu.data');
        Route::resource('/kelola_menu', KelolaMenuController::class, ['names' => 'kelola_menu']);

        // * Kategori Layanan
        Route::resource('kategori-layanan', KategoriLayananController::class)->except('create');
        Route::post('kategori-layanan-sort', [KategoriLayananController::class, 'sort'])->name('kategori-layanan.sort');

        // * Menu Publik Mobile
        Route::controller(MenuPublikMobileController::class)
            ->prefix('menu-publik')
            ->name('menu-publik.')
            ->group(function () {

            Route::get('create/{kategori_layanan_id}', 'create')->name('create');
            Route::post('store', 'store')->name('store');
            Route::post('sort', 'sort')->name('sort');
            Route::get('{id}/edit', 'edit')->name('edit');
            Route::put('update/{id}', 'update')->name('update');
            Route::delete('destroy/{id}', 'destroy')->name('destroy');
        });
    });
