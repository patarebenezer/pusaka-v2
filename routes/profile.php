<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;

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
  'middleware' => 'level:registered,pegawai',
  'as' => 'profile.'
], function () {
  Route::get('/', [ProfileController::class, 'index'])->name('profile');
  Route::get('/identitas-diri', [ProfileController::class, 'profile_detail'])->name('profile_detail');
  Route::get('/password', [ProfileController::class, 'index_password'])->name('password');
  Route::post('/update-profile', [ProfileController::class, 'update'])->name('update_profile');
  Route::post('/update-password', [ProfileController::class, 'update_password'])->name('update_password');
  Route::post('/update-image-profile', [ProfileController::class, 'update_image_profile'])
    ->name('update_image_profile');
});
