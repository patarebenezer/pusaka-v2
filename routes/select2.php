<?php

use App\Http\Controllers\Select\SelectGolonganController;
use App\Http\Controllers\Select\SelectKabupatenController;
use App\Http\Controllers\Select\SelectKategoriLayananController;
use App\Http\Controllers\Select\SelectMenuPublikController;
use App\Http\Controllers\Select\SelectPangkatController;
use App\Http\Controllers\Select\SelectPendidikanController;
use App\Http\Controllers\Select\SelectProfesiController;
use App\Http\Controllers\Select\SelectProvinsiController;
use App\Http\Controllers\Select\SelectReligionController;
use Illuminate\Support\Facades\Route;

Route::get('provinsi', [SelectProvinsiController::class, 'get'])->name('provinsi');
Route::get('provinsi-selected/{id}', [SelectProvinsiController::class, 'selected'])->name('provinsi.selected');

Route::get('kabupaten/{provinsi_id}', [SelectKabupatenController::class, 'get'])->name('kabupaten');
Route::get('kabupaten-selected/{id}', [SelectKabupatenController::class, 'selected'])->name('kabupaten.selected');

Route::get('kategori-layanan', [SelectKategoriLayananController::class, 'get'])->name('kategori-layanan');

Route::get('menu-publik', [SelectMenuPublikController::class, 'get'])->name('menu-publik');
Route::get('menu-publik-selected/{id}', [SelectMenuPublikController::class, 'selected'])->name('menu-publik.selected');

Route::get('religion', [SelectReligionController::class, 'get'])->name('religion');
Route::get('religion-selected/{id}', [SelectReligionController::class, 'selected'])->name('religion.selected');

Route::get('education', [SelectPendidikanController::class, 'get'])->name('education');
Route::get('education-selected/{id}', [SelectPendidikanController::class, 'selected'])->name('education.selected');

Route::get('profession', [SelectProfesiController::class, 'get'])->name('profession');
Route::get('profession-selected/{id}', [SelectProfesiController::class, 'selected'])->name('profession.selected');

Route::get('group', [SelectGolonganController::class, 'get'])->name('group');
Route::get('group-selected/{id}', [SelectGolonganController::class, 'selected'])->name('group.selected');

Route::get('group-rank/{golongan_id}', [SelectPangkatController::class, 'get'])->name('group-rank');
Route::get('group-rank-selected/{id}', [SelectPangkatController::class, 'selected'])->name('group-rank.selected');
