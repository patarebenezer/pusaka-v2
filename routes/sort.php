<?php

use App\Http\Controllers\Sort\SortKategoriLayananController;
use App\Http\Controllers\Sort\SortMenuPublikMobileController;
use Illuminate\Support\Facades\Route;

Route::get('kategori-layanan', [SortKategoriLayananController::class, 'list'])->name('kategori_layanan');
Route::get('menu-publik', [SortMenuPublikMobileController::class, 'list'])->name('menu_publik');
