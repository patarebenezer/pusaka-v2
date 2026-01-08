<?php

use App\Http\Controllers\Publik\PegawaiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Pegawai Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::group([
    'middleware' => 'level:pegawai',
    'as' => 'pegawai.'
], function () {
    Route::get('/presensi', [PegawaiController::class, 'presensi'])
        ->name('presensi_masuk');
    Route::get('/riwayat_presensi', [PegawaiController::class, 'riwayat_presensi'])
        ->name('riwayat_presensi');
    Route::get('/riwayat_presensi/data', [PegawaiController::class, 'data_riwayat_presensi'])
        ->name('data_riwayat_presensi');
    Route::post('/presensi_action', [PegawaiController::class, 'presensi_action'])
        ->name('presensi_action');
    Route::get('/laporan-kerja', [PegawaiController::class, 'laporan_kerja'])
        ->name('laporan_kerja');
    Route::get('/laporan-kerja/data', [PegawaiController::class, 'data_laporan_kerja'])->name('data_laporan_kerja');
    Route::get('/laporan-kerja/tambah', [PegawaiController::class, 'tambah_laporan_kerja'])
        ->name('tambah_laporan_kerja');
    Route::get('/laporan-kerja/edit/{id}', [PegawaiController::class, 'edit_laporan_kerja'])
        ->name('edit_laporan_kerja');
    Route::post('/laporan-kerja/store', [PegawaiController::class, 'store_laporan_kerja'])
        ->name('store_laporan_kerja');
    Route::put('/laporan-kerja/update/{id}', [PegawaiController::class, 'update_laporan_kerja'])
        ->name('update_laporan_kerja');
    Route::get('/laporan-kerja/delete/{id}', [PegawaiController::class, 'destroy_laporan_kerja'])
        ->name('delete_laporan_kerja');
    Route::post('/laporan-kerja/cetak_laporan_kerja', [PegawaiController::class, 'cetak_laporan_kerja'])
        ->name('cetak_laporan_kerja');
    Route::get('/tag-lokasi', [PegawaiController::class, 'tag_lokasi'])->name('tag_lokasi');
    Route::post('/tag-lokasi-action', [PegawaiController::class, 'tag_lokasi_action'])->name('tag_lokasi_action');

    Route::get('/download-file-decree', [PegawaiController::class, 'downloadDecree'])->name('download-decree');
    Route::post('/send-file-decree', [PegawaiController::class, 'sendDecree'])->name('send-decree');
});
