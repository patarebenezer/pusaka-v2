<?php

use App\Http\Controllers\Datatables\DatatableBantuanController;
use App\Http\Controllers\Datatables\DatatableBeasiswaController;
use App\Http\Controllers\Datatables\DatatableBeritaController;
use App\Http\Controllers\Datatables\DatatableCityController;
use App\Http\Controllers\Datatables\DatatableDistrictController;
use App\Http\Controllers\Datatables\DatatableDoaController;
use App\Http\Controllers\Datatables\DatatableKategoriLayananController;
use App\Http\Controllers\Datatables\DatatableMateriKeagamaanController;
use App\Http\Controllers\Datatables\DatatableMenuPublikMobileController;
use App\Http\Controllers\Datatables\DatatableOrmasController;
use App\Http\Controllers\Datatables\DatatablePanduanController;
use App\Http\Controllers\Datatables\DatatablePelatihanController;
use App\Http\Controllers\Datatables\DatatableProvinceController;
use App\Http\Controllers\Datatables\DatatableRekapBantuanController;
use App\Http\Controllers\Datatables\DatatableRekapBeasiswaController;
use App\Http\Controllers\Datatables\DatatableReligionController;
use App\Http\Controllers\Datatables\DatatableTempatIbadahController;
use App\Http\Controllers\Datatables\DatatableTokohAgamaController;
use App\Http\Controllers\Datatables\DatatableTypeMassOrganizationController;
use App\Http\Controllers\Datatables\DatatableTypeReligiousFigureController;
use App\Http\Controllers\Datatables\DatatableTypeWorshipPlaceController;
use App\Http\Controllers\Datatables\DatatableVideoKerohanianController;
use App\Http\Controllers\Datatables\DatatableVillageController;
use Illuminate\Support\Facades\Route;

Route::get('beasiswa', [DatatableBeasiswaController::class, 'list'])->name('beasiswa');
Route::get('rekap-beasiswa', [DatatableRekapBeasiswaController::class, 'list'])->name('rekap-beasiswa');

Route::get('bantuan', [DatatableBantuanController::class, 'list'])->name('bantuan');
Route::get('rekap-bantuan', [DatatableRekapBantuanController::class, 'list'])->name('rekap-bantuan');

Route::get('pelatihan', [DatatablePelatihanController::class, 'list'])->name('pelatihan');

Route::get('kategori-layanan', [DatatableKategoriLayananController::class, 'list'])->name('kategori-layanan');

Route::get('menu-layanan', [DatatableMenuPublikMobileController::class, 'list'])->name('menu-layanan');

Route::get('berita', [DatatableBeritaController::class, 'list'])->name('berita');

Route::get('tempat-ibadah', [DatatableTempatIbadahController::class, 'list'])->name('tempat-ibadah');

Route::get('doa', [DatatableDoaController::class, 'list'])->name('doa');

Route::get('materi-keagamaan', [DatatableMateriKeagamaanController::class, 'list'])->name('materi-keagamaan');

Route::get('tokoh-agama', [DatatableTokohAgamaController::class, 'list'])->name('tokoh-agama');

Route::get('ormas', [DatatableOrmasController::class, 'list'])->name('ormas');

Route::get('video-kerohanian', [DatatableVideoKerohanianController::class, 'list'])->name('video-kerohanian');

Route::get('panduan', [DatatablePanduanController::class, 'list'])->name('panduan');

Route::get('province', [DatatableProvinceController::class, 'list'])->name('province');
Route::get('city', [DatatableCityController::class, 'list'])->name('city');
Route::get('district', [DatatableDistrictController::class, 'list'])->name('district');
Route::get('village', [DatatableVillageController::class, 'list'])->name('village');

Route::get('religion', [DatatableReligionController::class, 'list'])->name('religion');

Route::get('type-of-worship-place', [DatatableTypeWorshipPlaceController::class, 'list'])
    ->name('type_of_worship_place');
Route::get('type-mass-organization', [DatatableTypeMassOrganizationController::class, 'list'])
    ->name('type_mass_organization');
Route::get('type-religious-figure', [DatatableTypeReligiousFigureController::class, 'list'])
    ->name('type_religious_figure');
