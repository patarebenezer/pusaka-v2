<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MainController;
use App\Http\Controllers\Menteri\{
    DashboardController,
    PegawaiController
};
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
    'middleware' => 'level:menteri',
    'as' => 'menteri.'
], function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/pegawai/data', [PegawaiController::class, 'data'])->name('pegawai.data');
    Route::get('/pegawai', [PegawaiController::class, 'index'])->name('pegawai.index');
 
});
