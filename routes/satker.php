<?php

use App\Http\Controllers\Satker\DashboardController;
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

Route::group([
    'middleware' => 'level:satker',
    'as' => 'satker.'
], function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/ganti_password', [DashboardController::class, 'ganti_password'])->name('ganti_password');
    Route::post('/action_ganti_password', [DashboardController::class, 'action_ganti_password'])->name('action_ganti_password');

    // Bantuan
    // Route::get('/bantuan/data', [BantuanController::class, 'data'])->name('bantuan.data');
    // Route::get('/bantuan/import', [BantuanController::class, 'import'])->name('bantuan.import');
    // Route::post('/bantuan/import', [BantuanController::class, 'fileImport'])->name('bantuan.fileImport');

    // Route::get('/bantuan', [BantuanController::class, 'index'])->name('bantuan.index');
    // Route::post('/bantuan', [BantuanController::class, 'store'])->name('bantuan.store');
    // Route::get('/bantuan/create', [BantuanController::class, 'create'])->name('bantuan.create');
    // Route::get('/bantuan/{id}/edit', [BantuanController::class, 'edit'])->name('bantuan.edit');
    // Route::put('/bantuan/{id}', [BantuanController::class, 'update'])->name('bantuan.update');
    // Route::delete('/bantuan/{id}', [BantuanController::class, 'destroy'])->name('bantuan.destroy');
    // Route::post('/bantuan/select-publish', [BantuanController::class, 'selectedPublish'])->name('bantuan.selectedPublish');
    // Route::post('/bantuan/select-unpublish', [BantuanController::class, 'selectedUnPublish'])->name('bantuan.selectedUnPublish');

    
    // Rekap Bantuan
    // Route::get('/rekap-bantuan/data', [RekapBantuanController::class, 'data'])->name('rekapBantuan.data');
    // Route::get('/rekap-bantuan/import/{bantuanId}', [RekapBantuanController::class, 'import'])->name('rekapBantuan.import');
    // Route::post('/rekap-bantuan/import', [RekapBantuanController::class, 'fileImport'])->name('rekapBantuan.fileImport');

    // Route::get('/rekap-bantuan/{bantuanId}', [RekapBantuanController::class, 'index'])->name('rekapBantuan.index');
    // Route::post('/rekap-bantuan', [RekapBantuanController::class, 'store'])->name('rekapBantuan.store');
    // Route::get('/rekap-bantuan/create/{bantuanId}', [RekapBantuanController::class, 'create'])->name('rekapBantuan.create');
    // Route::get('/rekap-bantuan/{id}/edit/{bantuanId}', [RekapBantuanController::class, 'edit'])->name('rekapBantuan.edit');
    // Route::put('/rekap-bantuan/{id}', [RekapBantuanController::class, 'update'])->name('rekapBantuan.update');
    // Route::delete('/rekap-bantuan/{id}', [RekapBantuanController::class, 'destroy'])->name('rekapBantuan.destroy');  
    // Route::post('/rekap-bantuan/select-publish', [RekapBantuanController::class, 'selectedPublish'])->name('rekapBantuan.selectedPublish');
    // Route::post('/rekap-bantuan/select-unpublish', [RekapBantuanController::class, 'selectedUnPublish'])->name('rekapBantuan.selectedUnPublish');
    // Route::post('/rekap-bantuan/set-all-publish', [RekapBantuanController::class, 'setAllPublish'])->name('rekapBantuan.setAllPublish');

    // Rekap Beasiswa
    // Route::get('/rekap-beasiswa/data', [RekapBeasiswaController::class, 'data'])->name('rekapBeasiswa.data');
    // Route::get('/rekap-beasiswa/import/{bantuanId}', [RekapBeasiswaController::class, 'import'])->name('rekapBeasiswa.import');
    // Route::post('/rekap-beasiswa/import', [RekapBeasiswaController::class, 'fileImport'])->name('rekapBeasiswa.fileImport');

    // Route::get('/rekap-beasiswa/{bantuanId}', [RekapBeasiswaController::class, 'index'])->name('rekapBeasiswa.index');
    // Route::post('/rekap-beasiswa', [RekapBeasiswaController::class, 'store'])->name('rekapBeasiswa.store');
    // Route::get('/rekap-beasiswa/create/{bantuanId}', [RekapBeasiswaController::class, 'create'])->name('rekapBeasiswa.create');
    // Route::get('/rekap-beasiswa/{id}/edit/{bantuanId}', [RekapBeasiswaController::class, 'edit'])->name('rekapBeasiswa.edit');
    // Route::put('/rekap-beasiswa/{id}', [RekapBeasiswaController::class, 'update'])->name('rekapBeasiswa.update');
    // Route::delete('/rekap-beasiswa/{id}', [RekapBeasiswaController::class, 'destroy'])->name('rekapBeasiswa.destroy');
    // Route::post('/rekap-beasiswa/select-publish', [RekapBeasiswaController::class, 'selectedPublish'])->name('rekapBeasiswa.selectedPublish');
    // Route::post('/rekap-beasiswa/select-unpublish', [RekapBeasiswaController::class, 'selectedUnPublish'])->name('rekapBeasiswa.selectedUnPublish');
    // Route::post('/rekap-beasiswa/set-all-publish', [RekapBeasiswaController::class, 'setAllPublish'])->name('rekapBeasiswa.setAllPublish');
});
