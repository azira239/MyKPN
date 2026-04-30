<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\AjaxLookupController;



$controller_path = 'App\Http\Controllers';

// Main Page Route
Route::get('/', $controller_path . '\pages\HomePage@index')->name('pages-home');
Route::get('/page-2', $controller_path . '\pages\Page2@index')->name('pages-page-2');

// pages
Route::get('/pages/misc-error', $controller_path . '\pages\MiscError@index')->name('pages-misc-error');

// authentication
Route::get('/auth/login-basic', $controller_path . '\authentications\LoginBasic@index')->name('auth-login-basic');
Route::get('/auth/register-basic', $controller_path . '\authentications\RegisterBasic@index')->name('auth-register-basic');


// Staff Controller

// form untuk view senarai pegawai di Kementerian
Route::get('/staffs', [StaffController::class, 'index'])
    ->name('staffs.index');

// form untuk tambah pegawai di Kementerian
Route::get('/staff/add', [StaffController::class, 'create'])
    ->name('staffs.add');

// form untuk simpan tambah pegawai di Kementerian
Route::post('/staff/store', [StaffController::class, 'store'])
    ->name('staffs.store');

// form untuk view profile pegawai
Route::get('/staff/{id}/view', [StaffController::class, 'show'])
    ->name('staffs.view');

// UNTUK MELAKSANAKAN SEJARAH PENEMPATAN
// form untuk kemaskini / tambah penempatan staff
Route::get('staffs/{staff}/penempatan', [StaffController::class, 'editPenempatan'])
    ->name('staffs.penempatan.edit');

// tambah penempatan baru (pertukaran / rekod baru)
Route::post('staffs/{staff}/penempatan', [StaffController::class, 'storePenempatan'])
    ->name('staffs.penempatan.store');

// update rekod penempatan tertentu (kalau nak betulkan rekod lama)
Route::put('penempatan/{penempatan}', [StaffController::class, 'updatePenempatan'])
    ->name('penempatan.update');

// UNTUK MELAKSANAKAN KEMASKINI MAKLUMAT PEGAWAI/PERJAWATAN/PENEMPATAN YANG TERKINI (ID_STATUS_PENEMPATAN)
Route::get('staffs/{id}/edit', [StaffController::class, 'edit'])
    ->name('staffs.edit');
    
Route::put('staffs/{id}', [StaffController::class, 'update'])
    ->name('staffs.update');




// Untuk AjaxLookup
Route::get('/ajax/skim-perkhidmatan/{id_klasifikasi}', [AjaxLookupController::class, 'skimByKlasifikasi'])
    ->name('ajax.skim-perkhidmatan');

Route::get('/ajax/bahagian/{agensi}', [AjaxLookupController::class, 'bahagianByAgensi'])
    ->name('ajax.bahagian.byAgensi');

Route::get('/ajax/seksyen/{bahagian}', [AjaxLookupController::class, 'seksyenByBahagian'])
    ->name('ajax.seksyen.byBahagian');

Route::get('/ajax/cawangan/{seksyen}', [AjaxLookupController::class, 'cawanganBySeksyen'])
    ->name('ajax.cawangan.bySeksyen');

