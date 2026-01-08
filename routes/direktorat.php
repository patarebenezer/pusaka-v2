<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Direktorat\KelembagaanController;
use App\Http\Controllers\Direktorat\AsatidzController;
use App\Http\Controllers\Auth\RegisteredUserController;

/*
|--------------------------------------------------------------------------
| Direktorat Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group([
    'middleware' => 'level:direktorat',
    'as' => 'direktorat.'
], function () {

    Route::get('/', function () {
        return redirect()->route('direktorat.kelembagaan');
    })->name('dashboard');

    Route::group(['prefix' => 'kelembagaan'], function () {
        Route::get('/', [KelembagaanController::class, 'kelembagaan_index'])->name('kelembagaan');
        Route::post('/kelembagaan_data_index', [KelembagaanController::class, 'data_index'])->name('kelembagaan.data_index');
        Route::get('/daftar_sebaran_data_index/{data}', [KelembagaanController::class, 'daftar_sebaran_data_index'])->name('kelembagaan.daftar_sebaran.data_index');
        Route::get('/daftar_sebaran/{id_provinsi}/{id_jenis_lembaga}', [KelembagaanController::class, 'daftar_sebaran'])->name('kelembagaan.daftar_sebaran');
        Route::get('/daftar_lembaga_data_index/{data}', [KelembagaanController::class, 'daftar_lembaga_data_index'])->name('daftar_lembaga.data_index');
        Route::get('/daftar_lembaga/{id_kabupaten}/{id_jenis_lembaga}', [KelembagaanController::class, 'daftar_lembaga'])->name('daftar_lembaga');
        Route::get('/detail_lembaga/{lembaga_profile_id}', [KelembagaanController::class, 'detail_lembaga'])->name('detail_lembaga');

        Route::get('/daftar_asatidz_view/{id_lembaga}', [KelembagaanController::class, 'daftar_asatidz_view'])->name('kelembagaan.daftar_asatidz_view');
        Route::get('/daftar_asatidz_data_index/{lembaga_id}', [KelembagaanController::class, 'daftar_asatidz_data_index'])->name('kelembagaan.daftar_ustadz.data_index');

        Route::get('/detail', [KelembagaanController::class, 'asatidz_profile'])->name('kelembagaan.profile_id');
        Route::get('/detail_asatidz/{ustadz_profil_id}', [KelembagaanController::class, 'asatidz_profile_detail'])->name('kelembagaan.detail');

        Route::get('/daftar_ustadz', function () {
            $data_asatidz = [
                [
                    'nama' => 'Ustadz Maulana',
                    'ttgl' => 'Jakarta, 20 Juli 1990',
                    'lokasi_mengajar' => 'Jalan Lapangan Banteng Barat No. 3-4 Jakarta Pusat 10710',
                    'alamat' => 'Jalan Lapangan Banteng Barat No. 3-4 Jakarta Pusat 10710'
                ],
                [
                    'nama' => 'Ustadz Maulana',
                    'ttgl' => 'Jakarta, 20 Maret 1992',
                    'lokasi_mengajar' => 'Jalan Lapangan Banteng Barat No. 3-4 Jakarta Pusat 10710',
                    'alamat' => 'Jalan Lapangan Banteng Barat No. 3-4 Jakarta Pusat 10710'
                ],
                [
                    'nama' => 'Ustadz Maulana',
                    'ttgl' => 'Jakarta, 20 Juni 1980',
                    'lokasi_mengajar' => 'Jalan Lapangan Banteng Barat No. 3-4 Jakarta Pusat 10710',
                    'alamat' => 'Jalan Lapangan Banteng Barat No. 3-4 Jakarta Pusat 10710'
                ],
                [
                    'nama' => 'Ustadz Maulana',
                    'ttgl' => 'Jakarta, 20 Mei 1974',
                    'lokasi_mengajar' => 'Jalan Lapangan Banteng Barat No. 3-4 Jakarta Pusat 10710',
                    'alamat' => 'Jalan Lapangan Banteng Barat No. 3-4 Jakarta Pusat 10710'
                ],
                [
                    'nama' => 'Ustadz Maulana',
                    'ttgl' => 'Jakarta, 20 Mei 1974',
                    'lokasi_mengajar' => 'Jalan Lapangan Banteng Barat No. 3-4 Jakarta Pusat 10710',
                    'alamat' => 'Jalan Lapangan Banteng Barat No. 3-4 Jakarta Pusat 10710'
                ],
                [
                    'nama' => 'Ustadz Maulana',
                    'ttgl' => 'Jakarta, 20 Mei 1974',
                    'lokasi_mengajar' => 'Jalan Lapangan Banteng Barat No. 3-4 Jakarta Pusat 10710',
                    'alamat' => 'Jalan Lapangan Banteng Barat No. 3-4 Jakarta Pusat 10710'
                ],
                [
                    'nama' => 'Ustadz Maulana',
                    'ttgl' => 'Jakarta, 20 Mei 1974',
                    'lokasi_mengajar' => 'Jalan Lapangan Banteng Barat No. 3-4 Jakarta Pusat 10710',
                    'alamat' => 'Jalan Lapangan Banteng Barat No. 3-4 Jakarta Pusat 10710'
                ],
            ];
            return view('direktorat.kelembagaan.daftar_ustadz', compact('data_asatidz'));
        })->name('daftar_ustadz');

        Route::get('/profile_ustadz', function () {
            $data = [
                [
                    'jenjang' => 'S1',
                    'nama_lembaga' => 'Ponpes Modern Bukit Shafa Alur Licin',
                    'prodi' => 'Fiqih',
                    'tahun_masuk' => '2009',
                    'tahun_lulus' => '2013'
                ],
            ];
            return view('direktorat.kelembagaan.profile_ustadz', compact('data'));
        })->name('profile_ustadz');
    });
    Route::group(['prefix' => 'asatidz'], function () {
        Route::get('/', [AsatidzController::class, 'asatidz_index'])->name('asatidz');
        Route::post('/asatidz_data_index', [AsatidzController::class, 'data_index'])->name('asatidz.data_index');

        Route::post('/provinsi', [AsatidzController::class, 'search_provinsi'])->name('asatidz.provinsi');
        Route::post('/kabupaten_by_prov', [AsatidzController::class, 'kabupaten_by_prov'])->name('asatidz.kabupaten_by_prov');

        Route::post('/kabupaten', [AsatidzController::class, 'search_kabupaten'])->name('asatidz.kabupaten');
        Route::get('/daftar_sebaran/{id_provinsi}/{id_jenis_lembaga}', [AsatidzController::class, 'daftar_sebaran'])->name('asatidz.daftar_sebaran');
        Route::get('/daftar_sebaran_data_index/{data}', [AsatidzController::class, 'daftar_sebaran_data_index'])->name('asatidz.daftar_sebaran.data_index');

        Route::get('/daftar_asatidz_view/{id_kabupaten}/{id_jenis_lembaga}', [AsatidzController::class, 'daftar_asatidz_view'])->name('daftar_asatidz_view');
        Route::get('/daftar_asatidz_data_index/{data}', [AsatidzController::class, 'daftar_asatidz_data_index'])->name('daftar_asatidz.data_index');

        Route::get('/detail', [AsatidzController::class, 'asatidz_profile'])->name('asatidz.profile_id');
        Route::get('/detail_asatidz/{ustadz_profil_id}', [AsatidzController::class, 'asatidz_profile_detail'])->name('profile_asatidz.detail');
    });
    Route::group(['prefix' => 'santri'], function () {
        Route::get('/', function () {
            $data = [
                [
                    'provinsi' => 'Aceh',
                    'mukim' => '194,565',
                    'tidak_mukim' => '57,781',
                    'laki_laki' => '194,565',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346',
                ],
                [
                    'provinsi' => 'Sumatera Utara',
                    'mukim' => '89,171',
                    'tidak_mukim' => '23,985',
                    'laki_laki' => '89,171',
                    'perempuan' => '23,985',
                    'jumlah_santri' => '113,156',
                ],
                [
                    'provinsi' => 'Sumatera Barat',
                    'mukim' => '32,037',
                    'tidak_mukim' => '19,744',
                    'laki_laki' => '32,037',
                    'perempuan' => '19,744',
                    'jumlah_santri' => '51,781',
                ],
                [
                    'provinsi' => 'Riau',
                    'mukim' => '50,253',
                    'tidak_mukim' => '18,229',
                    'laki_laki' => '50,253',
                    'perempuan' => '18,229',
                    'jumlah_santri' => '68,482',
                ],
                [
                    'provinsi' => 'Jambi',
                    'mukim' => '31,179',
                    'tidak_mukim' => '30,465',
                    'laki_laki' => '31,179',
                    'perempuan' => '30,465',
                    'jumlah_santri' => '61,644',
                ],
                [
                    'provinsi' => 'Sumatera Selatan',
                    'mukim' => '66,206',
                    'tidak_mukim' => '25,581',
                    'laki_laki' => '66,206',
                    'perempuan' => '25,581',
                    'jumlah_santri' => '91,787',
                ],
                [
                    'provinsi' => 'Bengkulu',
                    'mukim' => '5,706',
                    'tidak_mukim' => '6,104',
                    'laki_laki' => '5,706',
                    'perempuan' => '6,104',
                    'jumlah_santri' => '11,810',
                ],
                [
                    'provinsi' => 'Lampung',
                    'mukim' => '86,257',
                    'tidak_mukim' => '30,396',
                    'laki_laki' => '86,257',
                    'perempuan' => '30,396',
                    'jumlah_santri' => '',
                ],
                [
                    'provinsi' => 'Bangka Belitung',
                    'mukim' => '5,487',
                    'tidak_mukim' => '3,716',
                    'laki_laki' => '5,487',
                    'perempuan' => '3,716',
                    'jumlah_santri' => '9,203',
                ],
                [
                    'provinsi' => 'Kepualauan Riau',
                    'mukim' => '9,630',
                    'tidak_mukim' => '2,757',
                    'laki_laki' => '9,630',
                    'perempuan' => '2,757',
                    'jumlah_santri' => '12,387',
                ],
            ];
            $data_pdf = [
                [
                    'provinsi' => 'Aceh',
                    'pdf_ula' => '194,565',
                    'pdf_wustha' => '57,781',
                    'pdf_ulya' => '194,565',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'provinsi' => 'Sumatera Utara',
                    'pdf_ula' => '89,171',
                    'pdf_wustha' => '23,985',
                    'pdf_ulya' => '89,171',
                    'laki_laki' => '23,985',
                    'perempuan' => '23,985',
                    'jumlah_santri' => '113,156'
                ],
                [
                    'provinsi' => 'Sumatera Barat',
                    'pdf_ula' => '32,037',
                    'pdf_wustha' => '19,744',
                    'pdf_ulya' => '32,037',
                    'laki_laki' => '19,744',
                    'perempuan' => '19,744',
                    'jumlah_santri' => '51,781'
                ],
                [
                    'provinsi' => 'Riau',
                    'pdf_ula' => '50,253',
                    'pdf_wustha' => '18,229',
                    'pdf_ulya' => '50,253',
                    'laki_laki' => '18,229',
                    'perempuan' => '18,229',
                    'jumlah_santri' => '68,482'
                ],
                [
                    'provinsi' => 'Jambi',
                    'pdf_ula' => '31,179',
                    'pdf_wustha' => '30,465',
                    'pdf_ulya' => '31,179',
                    'laki_laki' => '30,465',
                    'perempuan' => '30,465',
                    'jumlah_santri' => '61,644'
                ],
                [
                    'provinsi' => 'Sumatera Selatan',
                    'pdf_ula' => '66,206',
                    'pdf_wustha' => '25,581',
                    'pdf_ulya' => '66,206',
                    'laki_laki' => '25,581',
                    'perempuan' => '25,581',
                    'jumlah_santri' => '91,787'
                ],
                [
                    'provinsi' => 'Bengkulu',
                    'pdf_ula' => '5,706',
                    'pdf_wustha' => '6,104',
                    'pdf_ulya' => '5,706',
                    'laki_laki' => '6,104',
                    'perempuan' => '6,104',
                    'jumlah_santri' => '11,810'
                ],
                [
                    'provinsi' => 'Lampung',
                    'pdf_ula' => '86,257',
                    'pdf_wustha' => '30,396',
                    'pdf_ulya' => '86,257',
                    'laki_laki' => '30,396',
                    'perempuan' => '30,396',
                    'jumlah_santri' => '60,810'
                ],
                [
                    'provinsi' => 'Bangka Belitung',
                    'pdf_ula' => '5,487',
                    'pdf_wustha' => '3,716',
                    'pdf_ulya' => '5,487',
                    'laki_laki' => '3,716',
                    'perempuan' => '3,716',
                    'jumlah_santri' => '9,203'
                ],
                [
                    'provinsi' => 'Kepulauan Riau',
                    'pdf_ula' => '9,630',
                    'pdf_wustha' => '2,757',
                    'pdf_ulya' => '9,630',
                    'laki_laki' => '2,757',
                    'perempuan' => '2,757',
                    'jumlah_santri' => '12,387'
                ],
            ];
            $data_spm = [
                [
                    'provinsi' => 'Aceh',
                    'spm_ula' => '194,565',
                    'spm_wustha' => '57,781',
                    'spm_ulya' => '194,565',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'provinsi' => 'Sumatera Utara',
                    'spm_ula' => '89,171',
                    'spm_wustha' => '23,985',
                    'spm_ulya' => '89,171',
                    'laki_laki' => '23,985',
                    'perempuan' => '23,985',
                    'jumlah_santri' => '113,156'
                ],
                [
                    'provinsi' => 'Sumatera Barat',
                    'spm_ula' => '32,037',
                    'spm_wustha' => '19,744',
                    'spm_ulya' => '32,037',
                    'laki_laki' => '19,744',
                    'perempuan' => '19,744',
                    'jumlah_santri' => '51,781'
                ],
                [
                    'provinsi' => 'Riau',
                    'spm_ula' => '50,253',
                    'spm_wustha' => '18,229',
                    'spm_ulya' => '50,253',
                    'laki_laki' => '18,229',
                    'perempuan' => '18,229',
                    'jumlah_santri' => '68,482'
                ],
                [
                    'provinsi' => 'Jambi',
                    'spm_ula' => '31,179',
                    'spm_wustha' => '30,465',
                    'spm_ulya' => '31,179',
                    'laki_laki' => '30,465',
                    'perempuan' => '30,465',
                    'jumlah_santri' => '61,644'
                ],
                [
                    'provinsi' => 'Sumatera Selatan',
                    'spm_ula' => '66,206',
                    'spm_wustha' => '25,581',
                    'spm_ulya' => '66,206',
                    'laki_laki' => '25,581',
                    'perempuan' => '25,581',
                    'jumlah_santri' => '91,787'
                ],
                [
                    'provinsi' => 'Bengkulu',
                    'spm_ula' => '5,706',
                    'spm_wustha' => '6,104',
                    'spm_ulya' => '5,706',
                    'laki_laki' => '6,104',
                    'perempuan' => '6,104',
                    'jumlah_santri' => '11,810'
                ],
                [
                    'provinsi' => 'Lampung',
                    'spm_ula' => '86,257',
                    'spm_wustha' => '30,396',
                    'spm_ulya' => '86,257',
                    'laki_laki' => '30,396',
                    'perempuan' => '30,396',
                    'jumlah_santri' => '60,810'
                ],
                [
                    'provinsi' => 'Bangka Belitung',
                    'spm_ula' => '5,487',
                    'spm_wustha' => '3,716',
                    'spm_ulya' => '5,487',
                    'laki_laki' => '3,716',
                    'perempuan' => '3,716',
                    'jumlah_santri' => '9,203'
                ],
                [
                    'provinsi' => 'Kepulauan Riau',
                    'spm_ula' => '9,630',
                    'spm_wustha' => '2,757',
                    'spm_ulya' => '9,630',
                    'laki_laki' => '2,757',
                    'perempuan' => '2,757',
                    'jumlah_santri' => '12,387'
                ],
            ];
            $data_mahadaly = [
                [
                    'provinsi' => 'Aceh',
                    'm1' => '194,565',
                    'm2' => '57,781',
                    'm3' => '194,565',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'provinsi' => 'Sumatera Utara',
                    'm1' => '89,171',
                    'm2' => '23,985',
                    'm3' => '89,171',
                    'laki_laki' => '23,985',
                    'perempuan' => '23,985',
                    'jumlah_santri' => '113,156'
                ],
                [
                    'provinsi' => 'Sumatera Barat',
                    'm1' => '32,037',
                    'm2' => '19,744',
                    'm3' => '32,037',
                    'laki_laki' => '19,744',
                    'perempuan' => '19,744',
                    'jumlah_santri' => '51,781'
                ],
                [
                    'provinsi' => 'Riau',
                    'm1' => '50,253',
                    'm2' => '18,229',
                    'm3' => '50,253',
                    'laki_laki' => '18,229',
                    'perempuan' => '18,229',
                    'jumlah_santri' => '68,482'
                ],
                [
                    'provinsi' => 'Jambi',
                    'm1' => '31,179',
                    'm2' => '30,465',
                    'm3' => '31,179',
                    'laki_laki' => '30,465',
                    'perempuan' => '30,465',
                    'jumlah_santri' => '61,644'
                ],
                [
                    'provinsi' => 'Sumatera Selatan',
                    'm1' => '66,206',
                    'm2' => '25,581',
                    'm3' => '66,206',
                    'laki_laki' => '25,581',
                    'perempuan' => '25,581',
                    'jumlah_santri' => '91,787'
                ],
                [
                    'provinsi' => 'Bengkulu',
                    'm1' => '5,706',
                    'm2' => '6,104',
                    'm3' => '5,706',
                    'laki_laki' => '6,104',
                    'perempuan' => '6,104',
                    'jumlah_santri' => '11,810'
                ],
                [
                    'provinsi' => 'Lampung',
                    'm1' => '86,257',
                    'm2' => '30,396',
                    'm3' => '86,257',
                    'laki_laki' => '30,396',
                    'perempuan' => '30,396',
                    'jumlah_santri' => '60,810'
                ],
                [
                    'provinsi' => 'Bangka Belitung',
                    'm1' => '5,487',
                    'm2' => '3,716',
                    'm3' => '5,487',
                    'laki_laki' => '3,716',
                    'perempuan' => '3,716',
                    'jumlah_santri' => '9,203'
                ],
                [
                    'provinsi' => 'Kepulauan Riau',
                    'm1' => '9,630',
                    'm2' => '2,757',
                    'm3' => '9,630',
                    'laki_laki' => '2,757',
                    'perempuan' => '2,757',
                    'jumlah_santri' => '12,387'
                ],
            ];
            $data_lpq = [
                [
                    'provinsi' => 'Aceh',
                    'tkq' => '194,565',
                    'tpq' => '57,781',
                    'tqa' => '194,565',
                    'rtq' => '57,781',
                    'paud_q' => '57,781',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'provinsi' => 'Sumatera Utara',
                    'tkq' => '194,565',
                    'tpq' => '57,781',
                    'tqa' => '194,565',
                    'rtq' => '57,781',
                    'paud_q' => '57,781',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'provinsi' => 'Sumatera Barat',
                    'tkq' => '194,565',
                    'tpq' => '57,781',
                    'tqa' => '194,565',
                    'rtq' => '57,781',
                    'paud_q' => '57,781',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'provinsi' => 'Riau',
                    'tkq' => '194,565',
                    'tpq' => '57,781',
                    'tqa' => '194,565',
                    'rtq' => '57,781',
                    'paud_q' => '57,781',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'provinsi' => 'Jambi',
                    'tkq' => '194,565',
                    'tpq' => '57,781',
                    'tqa' => '194,565',
                    'rtq' => '57,781',
                    'paud_q' => '57,781',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'provinsi' => 'Sumatera Selatan',
                    'tkq' => '194,565',
                    'tpq' => '57,781',
                    'tqa' => '194,565',
                    'rtq' => '57,781',
                    'paud_q' => '57,781',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'provinsi' => 'Bengkulu',
                    'tkq' => '194,565',
                    'tpq' => '57,781',
                    'tqa' => '194,565',
                    'rtq' => '57,781',
                    'paud_q' => '57,781',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'provinsi' => 'Lampung',
                    'tkq' => '194,565',
                    'tpq' => '57,781',
                    'tqa' => '194,565',
                    'rtq' => '57,781',
                    'paud_q' => '57,781',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'provinsi' => 'Bangka Belitung',
                    'tkq' => '194,565',
                    'tpq' => '57,781',
                    'tqa' => '194,565',
                    'rtq' => '57,781',
                    'paud_q' => '57,781',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'provinsi' => 'Kepulauan Riau',
                    'tkq' => '194,565',
                    'tpq' => '57,781',
                    'tqa' => '194,565',
                    'rtq' => '57,781',
                    'paud_q' => '57,781',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
            ];
            $data_mdt = [
                [
                    'provinsi' => 'Aceh',
                    'mdt_ula' => '194,565',
                    'mdt_wustha' => '57,781',
                    'mdt_ulya' => '194,565',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'provinsi' => 'Sumatera Utara',
                    'mdt_ula' => '89,171',
                    'mdt_wustha' => '23,985',
                    'mdt_ulya' => '89,171',
                    'laki_laki' => '23,985',
                    'perempuan' => '23,985',
                    'jumlah_santri' => '113,156'
                ],
                [
                    'provinsi' => 'Sumatera Barat',
                    'mdt_ula' => '32,037',
                    'mdt_wustha' => '19,744',
                    'mdt_ulya' => '32,037',
                    'laki_laki' => '19,744',
                    'perempuan' => '19,744',
                    'jumlah_santri' => '51,781'
                ],
                [
                    'provinsi' => 'Riau',
                    'mdt_ula' => '50,253',
                    'mdt_wustha' => '18,229',
                    'mdt_ulya' => '50,253',
                    'laki_laki' => '18,229',
                    'perempuan' => '18,229',
                    'jumlah_santri' => '68,482'
                ],
                [
                    'provinsi' => 'Jambi',
                    'mdt_ula' => '31,179',
                    'mdt_wustha' => '30,465',
                    'mdt_ulya' => '31,179',
                    'laki_laki' => '30,465',
                    'perempuan' => '30,465',
                    'jumlah_santri' => '61,644'
                ],
                [
                    'provinsi' => 'Sumatera Selatan',
                    'mdt_ula' => '66,206',
                    'mdt_wustha' => '25,581',
                    'mdt_ulya' => '66,206',
                    'laki_laki' => '25,581',
                    'perempuan' => '25,581',
                    'jumlah_santri' => '91,787'
                ],
                [
                    'provinsi' => 'Bengkulu',
                    'mdt_ula' => '5,706',
                    'mdt_wustha' => '6,104',
                    'mdt_ulya' => '5,706',
                    'laki_laki' => '6,104',
                    'perempuan' => '6,104',
                    'jumlah_santri' => '11,810'
                ],
                [
                    'provinsi' => 'Lampung',
                    'mdt_ula' => '86,257',
                    'mdt_wustha' => '30,396',
                    'mdt_ulya' => '86,257',
                    'laki_laki' => '30,396',
                    'perempuan' => '30,396',
                    'jumlah_santri' => '60,810'
                ],
                [
                    'provinsi' => 'Bangka Belitung',
                    'mdt_ula' => '5,487',
                    'mdt_wustha' => '3,716',
                    'mdt_ulya' => '5,487',
                    'laki_laki' => '3,716',
                    'perempuan' => '3,716',
                    'jumlah_santri' => '9,203'
                ],
                [
                    'provinsi' => 'Kepulauan Riau',
                    'mdt_ula' => '9,630',
                    'mdt_wustha' => '2,757',
                    'mdt_ulya' => '9,630',
                    'laki_laki' => '2,757',
                    'perempuan' => '2,757',
                    'jumlah_santri' => '12,387'
                ],
            ];
            $data_kesetaraan = [
                [
                    'provinsi' => 'Aceh',
                    'santri_ula' => '194,565',
                    'santri_wustha' => '57,781',
                    'santri_ulya' => '194,565',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'provinsi' => 'Sumatera Utara',
                    'santri_ula' => '89,171',
                    'santri_wustha' => '23,985',
                    'santri_ulya' => '89,171',
                    'laki_laki' => '23,985',
                    'perempuan' => '23,985',
                    'jumlah_santri' => '113,156'
                ],
                [
                    'provinsi' => 'Sumatera Barat',
                    'santri_ula' => '32,037',
                    'santri_wustha' => '19,744',
                    'santri_ulya' => '32,037',
                    'laki_laki' => '19,744',
                    'perempuan' => '19,744',
                    'jumlah_santri' => '51,781'
                ],
                [
                    'provinsi' => 'Riau',
                    'santri_ula' => '50,253',
                    'santri_wustha' => '18,229',
                    'santri_ulya' => '50,253',
                    'laki_laki' => '18,229',
                    'perempuan' => '18,229',
                    'jumlah_santri' => '68,482'
                ],
                [
                    'provinsi' => 'Jambi',
                    'santri_ula' => '31,179',
                    'santri_wustha' => '30,465',
                    'santri_ulya' => '31,179',
                    'laki_laki' => '30,465',
                    'perempuan' => '30,465',
                    'jumlah_santri' => '61,644'
                ],
                [
                    'provinsi' => 'Sumatera Selatan',
                    'santri_ula' => '66,206',
                    'santri_wustha' => '25,581',
                    'santri_ulya' => '66,206',
                    'laki_laki' => '25,581',
                    'perempuan' => '25,581',
                    'jumlah_santri' => '91,787'
                ],
                [
                    'provinsi' => 'Bengkulu',
                    'santri_ula' => '5,706',
                    'santri_wustha' => '6,104',
                    'santri_ulya' => '5,706',
                    'laki_laki' => '6,104',
                    'perempuan' => '6,104',
                    'jumlah_santri' => '11,810'
                ],
                [
                    'provinsi' => 'Lampung',
                    'santri_ula' => '86,257',
                    'santri_wustha' => '30,396',
                    'santri_ulya' => '86,257',
                    'laki_laki' => '30,396',
                    'perempuan' => '30,396',
                    'jumlah_santri' => '60,810'
                ],
                [
                    'provinsi' => 'Bangka Belitung',
                    'santri_ula' => '5,487',
                    'santri_wustha' => '3,716',
                    'santri_ulya' => '5,487',
                    'laki_laki' => '3,716',
                    'perempuan' => '3,716',
                    'jumlah_santri' => '9,203'
                ],
                [
                    'provinsi' => 'Kepulauan Riau',
                    'santri_ula' => '9,630',
                    'santri_wustha' => '2,757',
                    'santri_ulya' => '9,630',
                    'laki_laki' => '2,757',
                    'perempuan' => '2,757',
                    'jumlah_santri' => '12,387'
                ],
            ];
            return view('direktorat.santri.santri', compact('data', 'data_pdf', 'data_spm', 'data_mahadaly', 'data_lpq', 'data_mdt', 'data_kesetaraan'));
        })->name('santri');
        Route::get('/daftar_sebaran_santri', function () {
            $data = [
                [
                    'kabupaten' => 'Aceh Utara',
                    'mukim' => '194,565',
                    'tidak_mukim' => '57,781',
                    'laki_laki' => '194,565',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'kabupaten' => 'Aceh Selatan',
                    'mukim' => '89,171',
                    'tidak_mukim' => '23,985',
                    'laki_laki' => '89,171',
                    'perempuan' => '23,985',
                    'jumlah_santri' => '113,156'
                ],
                [
                    'kabupaten' => 'Aceh Timur',
                    'mukim' => '32,037',
                    'tidak_mukim' => '19,744',
                    'laki_laki' => '32,037',
                    'perempuan' => '19,744',
                    'jumlah_santri' => '51,781'
                ],
                [
                    'kabupaten' => 'Aceh Besar',
                    'mukim' => '50,253',
                    'tidak_mukim' => '18,229',
                    'laki_laki' => '50,253',
                    'perempuan' => '18,229',
                    'jumlah_santri' => '68,482'
                ],
                [
                    'kabupaten' => 'Aceh Tenggara',
                    'mukim' => '31,179',
                    'tidak_mukim' => '30,465',
                    'laki_laki' => '31,179',
                    'perempuan' => '30,465',
                    'jumlah_santri' => '61,644'
                ],
                [
                    'kabupaten' => 'Aceh Barat',
                    'mukim' => '66,206',
                    'tidak_mukim' => '25,581',
                    'laki_laki' => '66,206',
                    'perempuan' => '25,581',
                    'jumlah_santri' => '91,787'
                ],
            ];
            return view('direktorat.santri.daftar_sebaran_santri', compact('data'));
        })->name('daftar_sebaran_santri');
        Route::get('/daftar_sebaran_santri_pdf', function () {
            $data = [
                [
                    'kabupaten' => 'Aceh',
                    'pdf_ula' => '194,565',
                    'pdf_wustha' => '57,781',
                    'pdf_ulya' => '194,565',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'kabupaten' => 'Sumatera Utara',
                    'pdf_ula' => '89,171',
                    'pdf_wustha' => '23,985',
                    'pdf_ulya' => '89,171',
                    'laki_laki' => '23,985',
                    'perempuan' => '23,985',
                    'jumlah_santri' => '113,156'
                ],
                [
                    'kabupaten' => 'Sumatera Barat',
                    'pdf_ula' => '32,037',
                    'pdf_wustha' => '19,744',
                    'pdf_ulya' => '32,037',
                    'laki_laki' => '19,744',
                    'perempuan' => '19,744',
                    'jumlah_santri' => '51,781'
                ],
                [
                    'kabupaten' => 'Riau',
                    'pdf_ula' => '50,253',
                    'pdf_wustha' => '18,229',
                    'pdf_ulya' => '50,253',
                    'laki_laki' => '18,229',
                    'perempuan' => '18,229',
                    'jumlah_santri' => '68,482'
                ],
                [
                    'kabupaten' => 'Jambi',
                    'pdf_ula' => '31,179',
                    'pdf_wustha' => '30,465',
                    'pdf_ulya' => '31,179',
                    'laki_laki' => '30,465',
                    'perempuan' => '30,465',
                    'jumlah_santri' => '61,644'
                ],
                [
                    'kabupaten' => 'Sumatera Selatan',
                    'pdf_ula' => '66,206',
                    'pdf_wustha' => '25,581',
                    'pdf_ulya' => '66,206',
                    'laki_laki' => '25,581',
                    'perempuan' => '25,581',
                    'jumlah_santri' => '91,787'
                ],
            ];
            return view('direktorat.santri.daftar_sebaran_santri', compact('data'));
        })->name('daftar_sebaran_santri_pdf');
        Route::get('/daftar_sebaran_santri_spm', function () {
            $data = [
                [
                    'kabupaten' => 'Aceh',
                    'spm_ula' => '194,565',
                    'spm_wustha' => '57,781',
                    'spm_ulya' => '194,565',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'kabupaten' => 'Sumatera Utara',
                    'spm_ula' => '89,171',
                    'spm_wustha' => '23,985',
                    'spm_ulya' => '89,171',
                    'laki_laki' => '23,985',
                    'perempuan' => '23,985',
                    'jumlah_santri' => '113,156'
                ],
                [
                    'kabupaten' => 'Sumatera Barat',
                    'spm_ula' => '32,037',
                    'spm_wustha' => '19,744',
                    'spm_ulya' => '32,037',
                    'laki_laki' => '19,744',
                    'perempuan' => '19,744',
                    'jumlah_santri' => '51,781'
                ],
                [
                    'kabupaten' => 'Riau',
                    'spm_ula' => '50,253',
                    'spm_wustha' => '18,229',
                    'spm_ulya' => '50,253',
                    'laki_laki' => '18,229',
                    'perempuan' => '18,229',
                    'jumlah_santri' => '68,482'
                ],
                [
                    'kabupaten' => 'Jambi',
                    'spm_ula' => '31,179',
                    'spm_wustha' => '30,465',
                    'spm_ulya' => '31,179',
                    'laki_laki' => '30,465',
                    'perempuan' => '30,465',
                    'jumlah_santri' => '61,644'
                ],
                [
                    'kabupaten' => 'Sumatera Selatan',
                    'spm_ula' => '66,206',
                    'spm_wustha' => '25,581',
                    'spm_ulya' => '66,206',
                    'laki_laki' => '25,581',
                    'perempuan' => '25,581',
                    'jumlah_santri' => '91,787'
                ],
            ];
            return view('direktorat.santri.daftar_sebaran_santri', compact('data'));
        })->name('daftar_sebaran_santri_spm');
        Route::get('/daftar_sebaran_santri_mahadaly', function () {
            $data = [
                [
                    'kabupaten' => 'Aceh',
                    'm1' => '194,565',
                    'm2' => '57,781',
                    'm3' => '194,565',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'kabupaten' => 'Sumatera Utara',
                    'm1' => '89,171',
                    'm2' => '23,985',
                    'm3' => '89,171',
                    'laki_laki' => '23,985',
                    'perempuan' => '23,985',
                    'jumlah_santri' => '113,156'
                ],
                [
                    'kabupaten' => 'Sumatera Barat',
                    'm1' => '32,037',
                    'm2' => '19,744',
                    'm3' => '32,037',
                    'laki_laki' => '19,744',
                    'perempuan' => '19,744',
                    'jumlah_santri' => '51,781'
                ],
                [
                    'kabupaten' => 'Riau',
                    'm1' => '50,253',
                    'm2' => '18,229',
                    'm3' => '50,253',
                    'laki_laki' => '18,229',
                    'perempuan' => '18,229',
                    'jumlah_santri' => '68,482'
                ],
                [
                    'kabupaten' => 'Jambi',
                    'm1' => '31,179',
                    'm2' => '30,465',
                    'm3' => '31,179',
                    'laki_laki' => '30,465',
                    'perempuan' => '30,465',
                    'jumlah_santri' => '61,644'
                ],
                [
                    'kabupaten' => 'Sumatera Selatan',
                    'm1' => '66,206',
                    'm2' => '25,581',
                    'm3' => '66,206',
                    'laki_laki' => '25,581',
                    'perempuan' => '25,581',
                    'jumlah_santri' => '91,787'
                ],
            ];
            return view('direktorat.santri.daftar_sebaran_santri', compact('data'));
        })->name('daftar_sebaran_santri_mahadaly');
        Route::get('/daftar_sebaran_santri_lpq', function () {
            $data = [
                [
                    'provinsi' => 'Aceh',
                    'tkq' => '194,565',
                    'tpq' => '57,781',
                    'tqa' => '194,565',
                    'rtq' => '57,781',
                    'paud_q' => '57,781',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'provinsi' => 'Sumatera Utara',
                    'tkq' => '194,565',
                    'tpq' => '57,781',
                    'tqa' => '194,565',
                    'rtq' => '57,781',
                    'paud_q' => '57,781',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'provinsi' => 'Sumatera Barat',
                    'tkq' => '194,565',
                    'tpq' => '57,781',
                    'tqa' => '194,565',
                    'rtq' => '57,781',
                    'paud_q' => '57,781',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'provinsi' => 'Riau',
                    'tkq' => '194,565',
                    'tpq' => '57,781',
                    'tqa' => '194,565',
                    'rtq' => '57,781',
                    'paud_q' => '57,781',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'provinsi' => 'Jambi',
                    'tkq' => '194,565',
                    'tpq' => '57,781',
                    'tqa' => '194,565',
                    'rtq' => '57,781',
                    'paud_q' => '57,781',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'provinsi' => 'Sumatera Selatan',
                    'tkq' => '194,565',
                    'tpq' => '57,781',
                    'tqa' => '194,565',
                    'rtq' => '57,781',
                    'paud_q' => '57,781',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
            ];
            return view('direktorat.santri.daftar_sebaran_santri', compact('data'));
        })->name('daftar_sebaran_santri_lpq');
        Route::get('/daftar_sebaran_santri_mdt', function () {
            $data = [
                [
                    'kabupaten' => 'Aceh',
                    'mdt_ula' => '194,565',
                    'mdt_wustha' => '57,781',
                    'mdt_ulya' => '194,565',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'kabupaten' => 'Sumatera Utara',
                    'mdt_ula' => '89,171',
                    'mdt_wustha' => '23,985',
                    'mdt_ulya' => '89,171',
                    'laki_laki' => '23,985',
                    'perempuan' => '23,985',
                    'jumlah_santri' => '113,156'
                ],
                [
                    'kabupaten' => 'Sumatera Barat',
                    'mdt_ula' => '32,037',
                    'mdt_wustha' => '19,744',
                    'mdt_ulya' => '32,037',
                    'laki_laki' => '19,744',
                    'perempuan' => '19,744',
                    'jumlah_santri' => '51,781'
                ],
                [
                    'kabupaten' => 'Riau',
                    'mdt_ula' => '50,253',
                    'mdt_wustha' => '18,229',
                    'mdt_ulya' => '50,253',
                    'laki_laki' => '18,229',
                    'perempuan' => '18,229',
                    'jumlah_santri' => '68,482'
                ],
                [
                    'kabupaten' => 'Jambi',
                    'mdt_ula' => '31,179',
                    'mdt_wustha' => '30,465',
                    'mdt_ulya' => '31,179',
                    'laki_laki' => '30,465',
                    'perempuan' => '30,465',
                    'jumlah_santri' => '61,644'
                ],
                [
                    'kabupaten' => 'Sumatera Selatan',
                    'mdt_ula' => '66,206',
                    'mdt_wustha' => '25,581',
                    'mdt_ulya' => '66,206',
                    'laki_laki' => '25,581',
                    'perempuan' => '25,581',
                    'jumlah_santri' => '91,787'
                ],
            ];
            return view('direktorat.santri.daftar_sebaran_santri', compact('data'));
        })->name('daftar_sebaran_santri_mdt');
        Route::get('/daftar_sebaran_santri_kesetaraan', function () {
            $data = [
                [
                    'kabupaten' => 'Aceh',
                    'santri_ula' => '194,565',
                    'santri_wustha' => '57,781',
                    'santri_ulya' => '194,565',
                    'laki_laki' => '57,781',
                    'perempuan' => '57,781',
                    'jumlah_santri' => '252,346'
                ],
                [
                    'kabupaten' => 'Sumatera Utara',
                    'santri_ula' => '89,171',
                    'santri_wustha' => '23,985',
                    'santri_ulya' => '89,171',
                    'laki_laki' => '23,985',
                    'perempuan' => '23,985',
                    'jumlah_santri' => '113,156'
                ],
                [
                    'kabupaten' => 'Sumatera Barat',
                    'santri_ula' => '32,037',
                    'santri_wustha' => '19,744',
                    'santri_ulya' => '32,037',
                    'laki_laki' => '19,744',
                    'perempuan' => '19,744',
                    'jumlah_santri' => '51,781'
                ],
                [
                    'kabupaten' => 'Riau',
                    'santri_ula' => '50,253',
                    'santri_wustha' => '18,229',
                    'santri_ulya' => '50,253',
                    'laki_laki' => '18,229',
                    'perempuan' => '18,229',
                    'jumlah_santri' => '68,482'
                ],
                [
                    'kabupaten' => 'Jambi',
                    'santri_ula' => '31,179',
                    'santri_wustha' => '30,465',
                    'santri_ulya' => '31,179',
                    'laki_laki' => '30,465',
                    'perempuan' => '30,465',
                    'jumlah_santri' => '61,644'
                ],
                [
                    'kabupaten' => 'Sumatera Selatan',
                    'santri_ula' => '66,206',
                    'santri_wustha' => '25,581',
                    'santri_ulya' => '66,206',
                    'laki_laki' => '25,581',
                    'perempuan' => '25,581',
                    'jumlah_santri' => '91,787'
                ],
            ];
            return view('direktorat.santri.daftar_sebaran_santri', compact('data'));
        })->name('daftar_sebaran_santri_kesetaraan');
        Route::get('/daftar_santri', function () {
            $data = [
                [
                    'nama_santri' => 'Siti Ayu',
                    'ttl' => '20 Juli 2004',
                    'nama_pesantren' => 'MADINATUDDINIYAH BABUSSALAM',
                    'jenis_kelamin' => 'Perempuan',
                    'alamat' => 'Jalan Lapangan Banteng Barat No. 3-4 Jakarta Pusat 10710'
                ],
                [
                    'nama_santri' => 'Abdul Rohman',
                    'ttl' => '20 Juni 2004',
                    'nama_pesantren' => 'MADINATUDDINIYAH BABUSSALAM',
                    'jenis_kelamin' => 'Laki-Laki',
                    'alamat' => 'Jalan Lapangan Banteng Barat No. 3-4 Jakarta Pusat 10710'
                ],
                [
                    'nama_santri' => 'Siti Ayu',
                    'ttl' => '20 Juli 2004',
                    'nama_pesantren' => 'MADINATUDDINIYAH BABUSSALAM',
                    'jenis_kelamin' => 'Perempuan',
                    'alamat' => 'Jalan Lapangan Banteng Barat No. 3-4 Jakarta Pusat 10710'
                ],
                [
                    'nama_santri' => 'Abdul Rohman',
                    'ttl' => '20 Juni 2004',
                    'nama_pesantren' => 'MADINATUDDINIYAH BABUSSALAM',
                    'jenis_kelamin' => 'Laki-Laki',
                    'alamat' => 'Jalan Lapangan Banteng Barat No. 3-4 Jakarta Pusat 10710'
                ],
                [
                    'nama_santri' => 'Siti Ayu',
                    'ttl' => '20 Juli 2004',
                    'nama_pesantren' => 'MADINATUDDINIYAH BABUSSALAM',
                    'jenis_kelamin' => 'Perempuan',
                    'alamat' => 'Jalan Lapangan Banteng Barat No. 3-4 Jakarta Pusat 10710'
                ],
                [
                    'nama_santri' => 'Abdul Rohman',
                    'ttl' => '20 Juni 2004',
                    'nama_pesantren' => 'MADINATUDDINIYAH BABUSSALAM',
                    'jenis_kelamin' => 'Laki-Laki',
                    'alamat' => 'Jalan Lapangan Banteng Barat No. 3-4 Jakarta Pusat 10710'
                ],
                [
                    'nama_santri' => 'Siti Ayu',
                    'ttl' => '20 Juli 2004',
                    'nama_pesantren' => 'MADINATUDDINIYAH BABUSSALAM',
                    'jenis_kelamin' => 'Perempuan',
                    'alamat' => 'Jalan Lapangan Banteng Barat No. 3-4 Jakarta Pusat 10710'
                ],
            ];
            return view('direktorat.santri.daftar_santri', compact('data'));
        })->name('daftar_santri');
        Route::get('/profile_santri', function () {
            return view('direktorat.santri.profile_santri');
        })->name('profile_santri');
    });

    Route::group(['prefix' => 'kurikulum'], function () {
        Route::get('/kurikulum', function () {
            $data = [
                [
                    'provinsi' => 'Aceh',
                    'jenis_kitab' => '125',
                    'nahwu' => '3',
                    'sharf' => '7',
                    'bahasa_arab' => '2',
                    'fiqih' => '6',
                    'hadist' => '7'
                ],
                [
                    'provinsi' => 'Sumatera Utara',
                    'jenis_kitab' => '125',
                    'nahwu' => '3',
                    'sharf' => '7',
                    'bahasa_arab' => '2',
                    'fiqih' => '6',
                    'hadist' => '7'
                ],
                [
                    'provinsi' => 'Sumatera Barat',
                    'jenis_kitab' => '125',
                    'nahwu' => '3',
                    'sharf' => '7',
                    'bahasa_arab' => '2',
                    'fiqih' => '6',
                    'hadist' => '7'
                ],
                [
                    'provinsi' => 'Riau',
                    'jenis_kitab' => '125',
                    'nahwu' => '3',
                    'sharf' => '7',
                    'bahasa_arab' => '2',
                    'fiqih' => '6',
                    'hadist' => '7'
                ],
                [
                    'provinsi' => 'Jambi',
                    'jenis_kitab' => '125',
                    'nahwu' => '3',
                    'sharf' => '7',
                    'bahasa_arab' => '2',
                    'fiqih' => '6',
                    'hadist' => '7'
                ],
                [
                    'provinsi' => 'Sumatera Selatan',
                    'jenis_kitab' => '125',
                    'nahwu' => '3',
                    'sharf' => '7',
                    'bahasa_arab' => '2',
                    'fiqih' => '6',
                    'hadist' => '7'
                ],
                [
                    'provinsi' => 'Bengkulu',
                    'jenis_kitab' => '125',
                    'nahwu' => '3',
                    'sharf' => '7',
                    'bahasa_arab' => '2',
                    'fiqih' => '6',
                    'hadist' => '7'
                ],
                [
                    'provinsi' => 'Lampung',
                    'jenis_kitab' => '125',
                    'nahwu' => '3',
                    'sharf' => '7',
                    'bahasa_arab' => '2',
                    'fiqih' => '6',
                    'hadist' => '7'
                ],
                [
                    'provinsi' => 'Bangka Belitung',
                    'jenis_kitab' => '125',
                    'nahwu' => '3',
                    'sharf' => '7',
                    'bahasa_arab' => '2',
                    'fiqih' => '6',
                    'hadist' => '7'
                ],
                [
                    'provinsi' => 'Kepulauan Riau',
                    'jenis_kitab' => '125',
                    'nahwu' => '3',
                    'sharf' => '7',
                    'bahasa_arab' => '2',
                    'fiqih' => '6',
                    'hadist' => '7'
                ],
            ];
            $data_pdf = [
                [
                    'provinsi' => 'Aceh',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Sumatera Utara',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Sumatera Barat',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Riau',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Jambi',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Sumatera Selatan',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Bengkulu',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Lampung',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Bangka Belitung',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Kepulauan Riau',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
            ];
            $data_spm = [
                [
                    'provinsi' => 'Aceh',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Sumatera Utara',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Sumatera Barat',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Riau',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Jambi',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Sumatera Selatan',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Bengkulu',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Lampung',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Bangka Belitung',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Kepulauan Riau',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
            ];
            $data_mdt = [
                [
                    'provinsi' => 'Aceh',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Sumatera Utara',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Sumatera Barat',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Riau',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Jambi',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Sumatera Selatan',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Bengkulu',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Lampung',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Bangka Belitung',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Kepulauan Riau',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
            ];
            $data_lpq = [
                [
                    'provinsi' => 'Aceh',
                    'tkq' => '50',
                    'tpq' => '30',
                    'tqa' => '50',
                    'rtq' => '30',
                    'paud_q' => '40'
                ],
                [
                    'provinsi' => 'Sumatera Utara',
                    'tkq' => '50',
                    'tpq' => '30',
                    'tqa' => '50',
                    'rtq' => '30',
                    'paud_q' => '40'
                ],
                [
                    'provinsi' => 'Sumatera Barat',
                    'tkq' => '50',
                    'tpq' => '30',
                    'tqa' => '50',
                    'rtq' => '30',
                    'paud_q' => '40'
                ],
                [
                    'provinsi' => 'Riau',
                    'tkq' => '50',
                    'tpq' => '30',
                    'tqa' => '50',
                    'rtq' => '30',
                    'paud_q' => '40'
                ],
                [
                    'provinsi' => 'Jambi',
                    'tkq' => '50',
                    'tpq' => '30',
                    'tqa' => '50',
                    'rtq' => '30',
                    'paud_q' => '40'
                ],
                [
                    'provinsi' => 'Sumatera Selatan',
                    'tkq' => '50',
                    'tpq' => '30',
                    'tqa' => '50',
                    'rtq' => '30',
                    'paud_q' => '40'
                ],
                [
                    'provinsi' => 'Bengkulu',
                    'tkq' => '50',
                    'tpq' => '30',
                    'tqa' => '50',
                    'rtq' => '30',
                    'paud_q' => '40'
                ],
                [
                    'provinsi' => 'Lampung',
                    'tkq' => '50',
                    'tpq' => '30',
                    'tqa' => '50',
                    'rtq' => '30',
                    'paud_q' => '40'
                ],
                [
                    'provinsi' => 'Bangka Belitung',
                    'tkq' => '50',
                    'tpq' => '30',
                    'tqa' => '50',
                    'rtq' => '30',
                    'paud_q' => '40'
                ],
                [
                    'provinsi' => 'Kepulauan Riau',
                    'tkq' => '50',
                    'tpq' => '30',
                    'tqa' => '50',
                    'rtq' => '30',
                    'paud_q' => '40'
                ],
            ];
            $data_kesetaraan = [
                [
                    'provinsi' => 'Aceh',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Sumatera Utara',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Sumatera Barat',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Riau',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Jambi',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Sumatera Selatan',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Bengkulu',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Lampung',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Bangka Belitung',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Kepulauan Riau',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
            ];
            $data_mahadaly = [
                [
                    'provinsi' => 'Aceh',
                    'jumlah_lembaga' => '120',
                    'jenis_kitab' => '100'
                ],
                [
                    'provinsi' => 'Sumatera Utara',
                    'jumlah_lembaga' => '150',
                    'jenis_kitab' => '90'
                ],
                [
                    'provinsi' => 'Sumatera Barat',
                    'jumlah_lembaga' => '120',
                    'jenis_kitab' => '80'
                ],
                [
                    'provinsi' => 'Riau',
                    'jumlah_lembaga' => '150',
                    'jenis_kitab' => '100'
                ],
                [
                    'provinsi' => 'Jambi',
                    'jumlah_lembaga' => '120',
                    'jenis_kitab' => '90'
                ],
                [
                    'provinsi' => 'Sumatera Selatan',
                    'jumlah_lembaga' => '150',
                    'jenis_kitab' => '80'
                ],
                [
                    'provinsi' => 'Bengkulu',
                    'jumlah_lembaga' => '120',
                    'jenis_kitab' => '100'
                ],
                [
                    'provinsi' => 'Lampung',
                    'jumlah_lembaga' => '150',
                    'jenis_kitab' => '90'
                ],
                [
                    'provinsi' => 'Bangka Belitung',
                    'jumlah_lembaga' => '120',
                    'jenis_kitab' => '80'
                ],
                [
                    'provinsi' => 'Kepulauan Riau',
                    'jumlah_lembaga' => '150',
                    'jenis_kitab' => '100'
                ],
            ];
            return view('direktorat.kurikulum.kurikulum', compact('data', 'data_pdf', 'data_spm', 'data_mdt', 'data_lpq', 'data_mahadaly', 'data_kesetaraan'));
        })->name('kurikulum');
        Route::get('/daftar_kurikulum_pesantren', function () {
            $data = [
                [
                    'provinsi' => 'Aceh',
                    'jenis_kitab' => '125',
                    'nahwu' => '3',
                    'sharf' => '7',
                    'bahasa_arab' => '2',
                    'fiqih' => '6',
                    'hadist' => '7'
                ],
                [
                    'provinsi' => 'Sumatera Utara',
                    'jenis_kitab' => '125',
                    'nahwu' => '3',
                    'sharf' => '7',
                    'bahasa_arab' => '2',
                    'fiqih' => '6',
                    'hadist' => '7'
                ],
                [
                    'provinsi' => 'Sumatera Barat',
                    'jenis_kitab' => '125',
                    'nahwu' => '3',
                    'sharf' => '7',
                    'bahasa_arab' => '2',
                    'fiqih' => '6',
                    'hadist' => '7'
                ],
                [
                    'provinsi' => 'Riau',
                    'jenis_kitab' => '125',
                    'nahwu' => '3',
                    'sharf' => '7',
                    'bahasa_arab' => '2',
                    'fiqih' => '6',
                    'hadist' => '7'
                ],
                [
                    'provinsi' => 'Jambi',
                    'jenis_kitab' => '125',
                    'nahwu' => '3',
                    'sharf' => '7',
                    'bahasa_arab' => '2',
                    'fiqih' => '6',
                    'hadist' => '7'
                ],
            ];
            return view('direktorat.kurikulum.daftar_sebaran_kurikulum', compact('data'));
        })->name('daftar_kurikulum_pesantren');
        Route::get('/daftar_kurikulum_pdf', function () {
            $data_pdf = [
                [
                    'provinsi' => 'Aceh',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Sumatera Utara',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Sumatera Barat',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Riau',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Jambi',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Sumatera Selatan',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
            ];
            return view('direktorat.kurikulum.daftar_sebaran_kurikulum', compact('data_pdf'));
        })->name('daftar_kurikulum_pdf');
        Route::get('/daftar_kurikulum_spm', function () {
            $data_spm = [
                [
                    'provinsi' => 'Aceh',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Sumatera Utara',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Sumatera Barat',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Riau',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Jambi',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Sumatera Selatan',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
            ];
            return view('direktorat.kurikulum.daftar_sebaran_kurikulum', compact('data_spm'));
        })->name('daftar_kurikulum_spm');
        Route::get('/daftar_kurikulum_mdt', function () {
            $data_mdt = [
                [
                    'provinsi' => 'Aceh',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Sumatera Utara',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Sumatera Barat',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Riau',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Jambi',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Sumatera Selatan',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
            ];
            return view('direktorat.kurikulum.daftar_sebaran_kurikulum', compact('data_mdt'));
        })->name('daftar_kurikulum_mdt');
        Route::get('/daftar_kurikulum_lpq', function () {
            $data_lpq = [
                [
                    'provinsi' => 'Aceh',
                    'tkq' => '50',
                    'tpq' => '30',
                    'tqa' => '50',
                    'rtq' => '30',
                    'paud_q' => '40'
                ]
            ];
            return view('direktorat.kurikulum.daftar_sebaran_kurikulum', compact('data_lpq'));
        })->name('daftar_kurikulum_lpq');
        Route::get('/daftar_kurikulum_kesetaraan', function () {
            $data_kesetaraan = [
                [
                    'provinsi' => 'Aceh',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Sumatera Utara',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Sumatera Barat',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Riau',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Jambi',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
                [
                    'provinsi' => 'Sumatera Selatan',
                    'lembaga_ula' => '3',
                    'lembaga_wustha' => '7',
                    'lembaga_ulya' => '2'
                ],
            ];
            return view('direktorat.kurikulum.daftar_sebaran_kurikulum', compact('data_kesetaraan'));
        })->name('daftar_kurikulum_kesetaraan');
        Route::get('/daftar_kurikulum_mahadaly', function () {
            $data_mahadaly = [
                [
                    'provinsi' => 'Aceh',
                    'jumlah_lembaga' => '120',
                    'jenis_kitab' => '100'
                ],
                [
                    'provinsi' => 'Sumatera Utara',
                    'jumlah_lembaga' => '150',
                    'jenis_kitab' => '90'
                ],
                [
                    'provinsi' => 'Sumatera Barat',
                    'jumlah_lembaga' => '120',
                    'jenis_kitab' => '80'
                ],
                [
                    'provinsi' => 'Riau',
                    'jumlah_lembaga' => '150',
                    'jenis_kitab' => '100'
                ],
                [
                    'provinsi' => 'Jambi',
                    'jumlah_lembaga' => '120',
                    'jenis_kitab' => '90'
                ],
                [
                    'provinsi' => 'Sumatera Selatan',
                    'jumlah_lembaga' => '150',
                    'jenis_kitab' => '80'
                ],
            ];
            return view('direktorat.kurikulum.daftar_sebaran_kurikulum', compact('data_mahadaly'));
        })->name('daftar_kurikulum_mahadaly');
        Route::get('/daftar_lembaga_pesantren', function () {
            $data = [
                [
                    'no_statistik' => '500011170017',
                    'nama_lembaga' => 'PONPES MODERN BUKIT SHAFA ALUR CINCIN',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170001',
                    'nama_lembaga' => 'AN - NUR TINGKEM',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170002',
                    'nama_lembaga' => 'SEMAYOEN NUSANTARA',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170003',
                    'nama_lembaga' => 'DAYAH TERPADU BUSTANUL ARIFIN I (PUTRI)',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170005',
                    'nama_lembaga' => 'MADINATUDDINIYAH BABUSSALAM',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170007',
                    'nama_lembaga' => 'DARUSSA`ADAH',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
            ];
            return view('direktorat.kurikulum.daftar_lembaga', compact('data'));
        })->name('daftar_lembaga_pesantren');
        Route::get('/daftar_lembaga_pdf', function () {
            $data_pdf = [
                [
                    'no_statistik' => '500011170017',
                    'nama_lembaga' => 'PONPES MODERN BUKIT SHAFA ALUR CINCIN',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170001',
                    'nama_lembaga' => 'AN - NUR TINGKEM',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170002',
                    'nama_lembaga' => 'SEMAYOEN NUSANTARA',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170003',
                    'nama_lembaga' => 'DAYAH TERPADU BUSTANUL ARIFIN I (PUTRI)',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170005',
                    'nama_lembaga' => 'MADINATUDDINIYAH BABUSSALAM',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170007',
                    'nama_lembaga' => 'DARUSSA`ADAH',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
            ];
            return view('direktorat.kurikulum.daftar_lembaga', compact('data_pdf'));
        })->name('daftar_lembaga_pdf');
        Route::get('/daftar_lembaga_spm', function () {
            $data_spm = [
                [
                    'no_statistik' => '500011170017',
                    'nama_lembaga' => 'PONPES MODERN BUKIT SHAFA ALUR CINCIN',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170001',
                    'nama_lembaga' => 'AN - NUR TINGKEM',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170002',
                    'nama_lembaga' => 'SEMAYOEN NUSANTARA',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170003',
                    'nama_lembaga' => 'DAYAH TERPADU BUSTANUL ARIFIN I (PUTRI)',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170005',
                    'nama_lembaga' => 'MADINATUDDINIYAH BABUSSALAM',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170007',
                    'nama_lembaga' => 'DARUSSA`ADAH',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
            ];
            return view('direktorat.kurikulum.daftar_lembaga', compact('data_spm'));
        })->name('daftar_lembaga_spm');
        Route::get('/daftar_lembaga_mdt', function () {
            $data_mdt = [
                [
                    'no_statistik' => '500011170017',
                    'nama_lembaga' => 'PONPES MODERN BUKIT SHAFA ALUR CINCIN',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170001',
                    'nama_lembaga' => 'AN - NUR TINGKEM',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170002',
                    'nama_lembaga' => 'SEMAYOEN NUSANTARA',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170003',
                    'nama_lembaga' => 'DAYAH TERPADU BUSTANUL ARIFIN I (PUTRI)',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170005',
                    'nama_lembaga' => 'MADINATUDDINIYAH BABUSSALAM',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170007',
                    'nama_lembaga' => 'DARUSSA`ADAH',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
            ];
            return view('direktorat.kurikulum.daftar_lembaga', compact('data_mdt'));
        })->name('daftar_lembaga_mdt');
        Route::get('/daftar_lembaga_lpq', function () {
            $data_lpq = [
                [
                    'no_statistik' => '500011170017',
                    'nama_lembaga' => 'PONPES MODERN BUKIT SHAFA ALUR CINCIN',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170001',
                    'nama_lembaga' => 'AN - NUR TINGKEM',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170002',
                    'nama_lembaga' => 'SEMAYOEN NUSANTARA',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170003',
                    'nama_lembaga' => 'DAYAH TERPADU BUSTANUL ARIFIN I (PUTRI)',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170005',
                    'nama_lembaga' => 'MADINATUDDINIYAH BABUSSALAM',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170007',
                    'nama_lembaga' => 'DARUSSA`ADAH',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
            ];
            return view('direktorat.kurikulum.daftar_lembaga', compact('data_lpq'));
        })->name('daftar_lembaga_lpq');
        Route::get('/daftar_lembaga_kesetaraan', function () {
            $data_kesetaraan = [
                [
                    'no_statistik' => '500011170017',
                    'nama_lembaga' => 'PONPES MODERN BUKIT SHAFA ALUR CINCIN',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170001',
                    'nama_lembaga' => 'AN - NUR TINGKEM',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170002',
                    'nama_lembaga' => 'SEMAYOEN NUSANTARA',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170003',
                    'nama_lembaga' => 'DAYAH TERPADU BUSTANUL ARIFIN I (PUTRI)',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170005',
                    'nama_lembaga' => 'MADINATUDDINIYAH BABUSSALAM',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170007',
                    'nama_lembaga' => 'DARUSSA`ADAH',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
            ];
            return view('direktorat.kurikulum.daftar_lembaga', compact('data_kesetaraan'));
        })->name('daftar_lembaga_kesetaraan');
        Route::get('/daftar_lembaga_mahadaly', function () {
            $data_mahadaly = [
                [
                    'no_statistik' => '500011170017',
                    'nama_lembaga' => 'PONPES MODERN BUKIT SHAFA ALUR CINCIN',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170001',
                    'nama_lembaga' => 'AN - NUR TINGKEM',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170002',
                    'nama_lembaga' => 'SEMAYOEN NUSANTARA',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170003',
                    'nama_lembaga' => 'DAYAH TERPADU BUSTANUL ARIFIN I (PUTRI)',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170005',
                    'nama_lembaga' => 'MADINATUDDINIYAH BABUSSALAM',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
                [
                    'no_statistik' => '510011170007',
                    'nama_lembaga' => 'DARUSSA`ADAH',
                    'kitab' => 'Nahwu, Sharf, Bahasa Arab, Fiqih, Hadist'
                ],
            ];
            return view('direktorat.kurikulum.daftar_lembaga', compact('data_mahadaly'));
        })->name('daftar_lembaga_mahadaly');
        Route::get('/detail_lembaga_kurikulum', function () {
            $data_mi = [
                [
                    'mapel' => "Al-Qur'an",
                    'kitab' => "Al-Qur'an"
                ],
                [
                    'mapel' => 'Ilmu Tauhid',
                    'kitab' => "Aqidatul 'Awam, Matnu Ibrohim Al-Bajuri"
                ],
                [
                    'mapel' => 'Fiqh',
                    'kitab' => "Sullamut Taufiq, Safinatus Sholah"
                ],
                [
                    'mapel' => 'Ilmu Nahwu',
                    'kitab' => "Al-Ajurumiyah, Al-'Awamil, Al- Imrithi"
                ],
                [
                    'mapel' => 'Ilmu Shorof',
                    'kitab' => "Al-Qowa'id As-Shorfiyah, Al-I'lal, Qo'idah Natsar"
                ],
                [
                    'mapel' => 'Ilmu Tajwid',
                    'kitab' => "Tuhfatul Athfal, Hidayatus Shibyan"
                ],
                [
                    'mapel' => 'Ilmu Akhlaq',
                    'kitab' => "Taisirul Khollaq, Nadhmul Mathlab"
                ],
                [
                    'mapel' => 'Ilmu Khoth',
                    'kitab' => "Kitabah (Menulis)"
                ],
                [
                    'mapel' => 'Bahasa Arab',
                    'kitab' => "Ta'limul Lughot Al-Arobiyah"
                ],
                [
                    'mapel' => "Imla'",
                    'kitab' => "-"
                ],
                [
                    'mapel' => 'Muhafadhoh',
                    'kitab' => "-"
                ],
                [
                    'mapel' => 'Akhlaq',
                    'kitab' => "-"
                ],
            ];
            return view('direktorat.kurikulum.detail_lembaga_kurikulum', compact('data_mi'));
        })->name('detail_lembaga_kurikulum');
        Route::get('/detail_lembaga_pdf', function () {
            $data_ula = [
                [
                    'kategori' => 'Keagamaan Islam',
                    'data' => [
                        [
                            'mapel' => "Al-Qur'an",
                            'kitab' => "Al-Qur'an"
                        ],
                        [
                            'mapel' => "Tafsir",
                            'kitab' => "Ilmu Tafsir"
                        ],
                        [
                            'mapel' => "Hadist",
                            'kitab' => "Ilmu Hadist"
                        ],
                        [
                            'mapel' => "Tauhid",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Akhlaq",
                            'kitab' => "Tasawuf"
                        ],
                        [
                            'mapel' => "Tarikh",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Bahasa Arab",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Nahwu-Sharf",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Balaghah",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Kalam",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Arudh",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Mantiq",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Falak",
                            'kitab' => "-"
                        ]
                    ],
                ],
                [
                    'kategori' => 'Pengetahuan Umum',
                    'data' => [
                        [
                            'mapel' => "Pendidikan Kewarganegaraan",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Bahasa Indonesia",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Matematika",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Pengetahuan Alam",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Seni Budaya",
                            'kitab' => "-"
                        ],
                    ]
                ]
            ];
            return view('direktorat.kurikulum.detail_lembaga_kurikulum', compact('data_ula'));
        })->name('detail_lembaga_pdf');
        Route::get('/detail_lembaga_spm', function () {
            $data_ula = [
                [
                    'kategori' => 'Keagamaan Islam',
                    'data' => [
                        [
                            'mapel' => "Al-Qur'an",
                            'kitab' => "Al-Qur'an"
                        ],
                        [
                            'mapel' => "Tafsir",
                            'kitab' => "Ilmu Tafsir"
                        ],
                        [
                            'mapel' => "Hadist",
                            'kitab' => "Ilmu Hadist"
                        ],
                        [
                            'mapel' => "Tauhid",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Akhlaq",
                            'kitab' => "Tasawuf"
                        ],
                        [
                            'mapel' => "Tarikh",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Bahasa Arab",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Nahwu-Sharf",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Balaghah",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Kalam",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Arudh",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Mantiq",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Falak",
                            'kitab' => "-"
                        ]
                    ],
                ],
                [
                    'kategori' => 'Pengetahuan Umum',
                    'data' => [
                        [
                            'mapel' => "Pendidikan Kewarganegaraan",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Bahasa Indonesia",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Matematika",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Pengetahuan Alam",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Seni Budaya",
                            'kitab' => "-"
                        ],
                    ]
                ]
            ];
            return view('direktorat.kurikulum.detail_lembaga_kurikulum', compact('data_ula'));
        })->name('detail_lembaga_spm');
        Route::get('/detail_lembaga_mdt', function () {
            $data_ula = [
                [
                    'kategori' => 'Keagamaan Islam',
                    'data' => [
                        [
                            'mapel' => "Al-Qur'an",
                            'kitab' => "Al-Qur'an"
                        ],
                        [
                            'mapel' => "Tafsir",
                            'kitab' => "Ilmu Tafsir"
                        ],
                        [
                            'mapel' => "Hadist",
                            'kitab' => "Ilmu Hadist"
                        ],
                        [
                            'mapel' => "Tauhid",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Akhlaq",
                            'kitab' => "Tasawuf"
                        ],
                        [
                            'mapel' => "Tarikh",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Bahasa Arab",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Nahwu-Sharf",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Balaghah",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Kalam",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Arudh",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Mantiq",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Falak",
                            'kitab' => "-"
                        ]
                    ],
                ],
                [
                    'kategori' => 'Pengetahuan Umum',
                    'data' => [
                        [
                            'mapel' => "Pendidikan Kewarganegaraan",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Bahasa Indonesia",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Matematika",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Pengetahuan Alam",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Seni Budaya",
                            'kitab' => "-"
                        ],
                    ]
                ]
            ];
            return view('direktorat.kurikulum.detail_lembaga_kurikulum', compact('data_ula'));
        })->name('detail_lembaga_mdt');
        Route::get('/detail_lembaga_lpq', function () {
            $data = [
                [
                    'kategori' => 'Keagamaan Islam',
                    'data' => [
                        [
                            'mapel' => "Al-Qur'an",
                            'kitab' => "Al-Qur'an"
                        ],
                        [
                            'mapel' => "Tafsir",
                            'kitab' => "Ilmu Tafsir"
                        ],
                        [
                            'mapel' => "Hadist",
                            'kitab' => "Ilmu Hadist"
                        ],
                        [
                            'mapel' => "Tauhid",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Akhlaq",
                            'kitab' => "Tasawuf"
                        ],
                        [
                            'mapel' => "Tarikh",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Bahasa Arab",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Nahwu-Sharf",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Balaghah",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Kalam",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Arudh",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Mantiq",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Falak",
                            'kitab' => "-"
                        ]
                    ],
                ],
                [
                    'kategori' => 'Pengetahuan Umum',
                    'data' => [
                        [
                            'mapel' => "Pendidikan Kewarganegaraan",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Bahasa Indonesia",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Matematika",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Pengetahuan Alam",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Seni Budaya",
                            'kitab' => "-"
                        ],
                    ]
                ]
            ];
            return view('direktorat.kurikulum.detail_lembaga_kurikulum', compact('data'));
        })->name('detail_lembaga_lpq');
        Route::get('/detail_lembaga_kesetaraan', function () {
            $data_ula = [
                [
                    'kategori' => 'Keagamaan Islam',
                    'data' => [
                        [
                            'mapel' => "Al-Qur'an",
                            'kitab' => "Al-Qur'an"
                        ],
                        [
                            'mapel' => "Tafsir",
                            'kitab' => "Ilmu Tafsir"
                        ],
                        [
                            'mapel' => "Hadist",
                            'kitab' => "Ilmu Hadist"
                        ],
                        [
                            'mapel' => "Tauhid",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Akhlaq",
                            'kitab' => "Tasawuf"
                        ],
                        [
                            'mapel' => "Tarikh",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Bahasa Arab",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Nahwu-Sharf",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Balaghah",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Kalam",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Arudh",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Mantiq",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Falak",
                            'kitab' => "-"
                        ]
                    ],
                ],
                [
                    'kategori' => 'Pengetahuan Umum',
                    'data' => [
                        [
                            'mapel' => "Pendidikan Kewarganegaraan",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Bahasa Indonesia",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Matematika",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Pengetahuan Alam",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Seni Budaya",
                            'kitab' => "-"
                        ],
                    ]
                ]
            ];
            return view('direktorat.kurikulum.detail_lembaga_kurikulum', compact('data_ula'));
        })->name('detail_lembaga_kesetaraan');
        Route::get('/detail_lembaga_mahadaly', function () {
            $data = [
                [
                    'kategori' => 'Keagamaan Islam',
                    'data' => [
                        [
                            'mapel' => "Al-Qur'an",
                            'kitab' => "Al-Qur'an"
                        ],
                        [
                            'mapel' => "Tafsir",
                            'kitab' => "Ilmu Tafsir"
                        ],
                        [
                            'mapel' => "Hadist",
                            'kitab' => "Ilmu Hadist"
                        ],
                        [
                            'mapel' => "Tauhid",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Akhlaq",
                            'kitab' => "Tasawuf"
                        ],
                        [
                            'mapel' => "Tarikh",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Bahasa Arab",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Nahwu-Sharf",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Balaghah",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Kalam",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Arudh",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Mantiq",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Falak",
                            'kitab' => "-"
                        ]
                    ],
                ],
                [
                    'kategori' => 'Pengetahuan Umum',
                    'data' => [
                        [
                            'mapel' => "Pendidikan Kewarganegaraan",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Bahasa Indonesia",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Matematika",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Ilmu Pengetahuan Alam",
                            'kitab' => "-"
                        ],
                        [
                            'mapel' => "Seni Budaya",
                            'kitab' => "-"
                        ],
                    ]
                ]
            ];
            return view('direktorat.kurikulum.detail_lembaga_kurikulum', compact('data'));
        })->name('detail_lembaga_mahadaly');
    });

    Route::get('/profile', function () {
        $data = auth()->user();

        return view('direktorat.profile', compact('data'));
    })->name('profile');

    Route::put('/update_profile/{id}', [RegisteredUserController::class, 'updateProfile'])->name('update_profile');
    Route::post('/update_profile_photo', [RegisteredUserController::class, 'updateProfilePhoto'])->name('update_profile_photo');
    Route::delete('/delete_profile_photo', [RegisteredUserController::class, 'deleteProfilePhoto'])->name('delete_profile_photo');
});
