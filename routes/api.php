<?php

use App\Http\Controllers\Api\AgamaController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BantuanController;
use App\Http\Controllers\Api\BeasiswaController;
use App\Http\Controllers\Api\DoaController;
use App\Http\Controllers\Api\GolonganController;
use App\Http\Controllers\Api\MateriKeagamaanController;
use App\Http\Controllers\Api\OrmasController;
use App\Http\Controllers\Api\PanduanController;
use App\Http\Controllers\Api\PangkatController;
use App\Http\Controllers\Api\PelatihanController;
use App\Http\Controllers\Api\PendidikanController;
use App\Http\Controllers\Api\ProfesiController;
use App\Http\Controllers\Api\PublikController;
use App\Http\Controllers\Api\RekapBantuanController;
use App\Http\Controllers\Api\RekapBeasiswaController;
use App\Http\Controllers\Api\TempatIbadahController;
use App\Http\Controllers\Api\TokohAgamaController;
use App\Http\Controllers\Api\VideoKerohanianController;
use App\Http\Controllers\Api\Wilayah\KabupatenController;
use App\Http\Controllers\Api\Wilayah\ProvinsiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group(['prefix' => 'v1/public', 'middleware' => 'cors'], function () {

    Route::middleware('auth:sanctum')->group(function () {

        Route::get('agama/index', [AgamaController::class, 'index']);
        Route::get('wilayah/provinsi/index', [ProvinsiController::class, 'index']);
        Route::get('wilayah/kabupaten/index/{provinsi_id}', [KabupatenController::class, 'index'])
            ->whereNumber('provinsi_id');

        Route::controller(BantuanController::class)
            ->prefix('bantuan')
            ->group(function () {

                Route::get('/index', 'index');
                Route::post('/store', 'store');
                Route::get('/{id}/show', 'show');
                Route::put('/update/{id}', 'update');
                Route::put('/published/{id}', 'published');
                Route::put('/unpublished/{id}', 'unpublished');
                Route::delete('/destroy/{id}', 'destroy');

                Route::controller(RekapBantuanController::class)
                    ->prefix('rekap')
                    ->group(function () {

                        Route::get('/index', 'index');
                        Route::post('/store', 'store');
                        Route::get('/{id}/show', 'show');
                        Route::put('/update/{id}', 'update');
                        Route::put('/published/{id}', 'published');
                        Route::put('/unpublished/{id}', 'unpublished');
                        Route::delete('/destroy/{id}', 'destroy');
                    });
            });

        Route::controller(BeasiswaController::class)
            ->prefix('beasiswa')
            ->group(function () {

                Route::get('/index', 'index');
                Route::post('/store', 'store');
                Route::get('/{id}/show', 'show');
                Route::put('/update/{id}', 'update');
                Route::put('/published/{id}', 'published');
                Route::put('/unpublished/{id}', 'unpublished');
                Route::delete('/destroy/{id}', 'destroy');

                Route::controller(RekapBeasiswaController::class)
                    ->prefix('rekap')
                    ->group(function () {

                        Route::get('/index', 'index');
                        Route::post('/store', 'store');
                        Route::get('/{id}/show', 'show');
                        Route::put('/update/{id}', 'update');
                        Route::put('/published/{id}', 'published');
                        Route::put('/unpublished/{id}', 'unpublished');
                        Route::delete('/destroy/{id}', 'destroy');
                    });
            });

        Route::controller(PelatihanController::class)
            ->prefix('pelatihan')
            ->group(function () {

                Route::get('/index', 'index');
                Route::post('/store', 'store');
                Route::get('/{id}/show', 'show');
                Route::put('/update/{id}', 'update');
                Route::put('/published/{id}', 'published');
                Route::put('/unpublished/{id}', 'unpublished');
                Route::delete('/destroy/{id}', 'destroy');
            });

        Route::controller(TempatIbadahController::class)
            ->prefix('tempat-ibadah')
            ->group(function () {

                Route::get('/index', 'index');
                Route::post('/store', 'store');
                Route::get('/{id}/show', 'show');
                Route::put('/update/{id}', 'update');
                Route::delete('/destroy/{id}', 'destroy');
            });

        Route::controller(DoaController::class)
            ->prefix('doa')
            ->group(function () {

                Route::get('/index', 'index');
                Route::post('/store', 'store');
                Route::get('/{id}/show', 'show');
                Route::put('/update/{id}', 'update');
                Route::delete('/destroy/{id}', 'destroy');
            });

        Route::controller(MateriKeagamaanController::class)
            ->prefix('materi-keagamaan')
            ->group(function () {

                Route::get('/index', 'index');
                Route::post('/store', 'store');
                Route::get('/{id}/show', 'show');
                Route::put('/update/{id}', 'update');
                Route::delete('/destroy/{id}', 'destroy');
            });

        Route::controller(TokohAgamaController::class)
            ->prefix('tokoh-agama')
            ->group(function () {

                Route::get('/index', 'index');
                Route::post('/store', 'store');
                Route::get('/{id}/show', 'show');
                Route::put('/update/{id}', 'update');
                Route::delete('/destroy/{id}', 'destroy');
            });

        Route::controller(OrmasController::class)
            ->prefix('ormas')
            ->group(function () {

                Route::get('/index', 'index');
                Route::post('/store', 'store');
                Route::get('/{id}/show', 'show');
                Route::put('/update/{id}', 'update');
                Route::delete('/destroy/{id}', 'destroy');
            });

        Route::controller(VideoKerohanianController::class)
            ->prefix('video-kerohanian')
            ->group(function () {

                Route::get('/index', 'index');
                Route::post('/store', 'store');
                Route::get('/{id}/show', 'show');
                Route::put('/update/{id}', 'update');
                Route::delete('/destroy/{id}', 'destroy');
            });

        Route::controller(PanduanController::class)
            ->prefix('panduan')
            ->group(function () {

                Route::get('/index', 'index');
                Route::post('/store', 'store');
                Route::get('/{id}/show', 'show');
                Route::put('/update/{id}', 'update');
                Route::delete('/destroy/{id}', 'destroy');
            });

        Route::get('profesi/index', [ProfesiController::class, 'index']);
        Route::get('pendidikan/index', [PendidikanController::class, 'index']);
        Route::get('golongan/index', [GolonganController::class, 'index']);
        Route::get('pangkat/index', [PangkatController::class, 'index']);
    });

    Route::get('/banner', [PublikController::class, 'banner']);
    Route::get('/video_rohani', [PublikController::class, 'video_rohani']);
    Route::get('/check_build_release', [PublikController::class, 'check_build_release']);
    Route::get('/asrama_haji', [PublikController::class, 'asrama_haji']);
    Route::get('/plhut', [PublikController::class, 'plhut']);
    Route::get('/pihk', [PublikController::class, 'pihk']);
    Route::get('/ppiu_travel', [PublikController::class, 'ppiu_travel']);
    Route::get('/menu_publik_mobile', [PublikController::class, 'menu_publik_mobile']);
    Route::get('/kua', [PublikController::class, 'kua']);
    Route::get('/masjid', [PublikController::class, 'masjid']);
    Route::get('/tempat_ibadah', [PublikController::class, 'tempat_ibadah']);
    Route::get('/rohaniawan_asing', [PublikController::class, 'rohaniawan_asing']);
    Route::get('/sinode', [PublikController::class, 'sinode']);
    Route::get('/lembaga_hindu', [PublikController::class, 'lembaga_hindu']);
    Route::get('/pasraman', [PublikController::class, 'pasraman']);
    Route::get('/jenjang_pasraman', [PublikController::class, 'jenjang_pasraman']);
    Route::get('/lembaga_buddha', [PublikController::class, 'lembaga_buddha']);
    Route::get('/yayasan_khonghucu', [PublikController::class, 'yayasan_khonghucu']);
    Route::get('/penyuluh_khonghucu', [PublikController::class, 'penyuluh_khonghucu']);
    Route::get('/video_pembelajaran', [PublikController::class, 'video_pembelajaran']);
    Route::get('/agama', [PublikController::class, 'agama']);
    Route::get('/kabupaten_by_latlong', [PublikController::class, 'kabupaten_by_latlong']);
    Route::post('/lembaga_pendidikan_islam', [PublikController::class, 'lembaga_pendidikan_islam']);
    Route::get('/detail_lembaga_pendidikan_islam', [PublikController::class, 'detail_lembaga_pendidikan_islam']);
    Route::get('/ptki_emis', [PublikController::class, 'ptki_emis']);
    Route::get('/lembaga_pendidikan', [PublikController::class, 'lembaga_pendidikan']);
    Route::get('/lembaga_pendidikan_buddha', [PublikController::class, 'lembaga_pendidikan_buddha']);
    Route::get('/panduan/{title}', [PublikController::class, 'panduan']);
    Route::get('/kalender', [PublikController::class, 'kalender']);
    Route::get('/cek_server_simpeg/{nip}', [PublikController::class, 'cek_server_simpeg']);
    Route::get('/pelatihan/publik', [PublikController::class, 'get_pelatihan_feeder']);
    Route::get('/pelatihan/publik/{id}', [PublikController::class, 'get_pelatihan_feeder_detail']);
    Route::get('/kategori_layanan', [PublikController::class, 'kategori_layanan']);
    Route::post('/send_mail_sk', [PublikController::class, 'send_mail_sk']);
    Route::post('/send_mail_laporan_kerja', [PublikController::class, 'send_mail_laporan_kerja']);
    Route::post('/send_mail', [PublikController::class, 'send_mail']);
    Route::get('/geocoder', [PublikController::class, 'geocoder']);
    Route::get('/get-cache-value/{id}', [PublikController::class, 'getCacheValue']);

    Route::controller(AuthController::class)
        ->prefix('auth')
        ->group(function () {

            Route::post('/login', 'login');
            Route::post('/register', 'register');
            Route::post('/forgotPassword', 'forgotPassword');
            Route::put('/update-oauth-token', 'updateOauthToken');

            Route::middleware('auth:api,sanctum')->group(function () {

                Route::get('/logout', 'logout');
                Route::get('/refresh-token', 'refreshToken');

                Route::prefix('me')->group(function () {

                    Route::get('/', 'me');
                    Route::put('/update', 'update');
                });
            });
        });
});
