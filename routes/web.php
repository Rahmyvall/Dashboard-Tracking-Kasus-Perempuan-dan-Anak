<?php

use App\Http\Controllers\Api\WilayahApiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DokumenKasusController;
use App\Http\Controllers\JenisKekerasanController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\StatusKasusController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\KasusController; // tambahkan ini
use App\Http\Controllers\KorbanController;
use App\Http\Controllers\PelakuController;
use App\Http\Controllers\PendampinganController;
use App\Http\Controllers\TimelineKasusController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Redirect root ke login
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('login', [AuthController::class, 'login'])
    ->name('login');

Route::post('login', [AuthController::class, 'loginProses'])
    ->name('loginProses');

Route::post('logout', [AuthController::class, 'logout'])
    ->name('logout');

/*
|--------------------------------------------------------------------------
| ROUTE YANG WAJIB LOGIN
|--------------------------------------------------------------------------
*/
Route::middleware(['checkLogin'])->group(function () {

    Route::get('dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | USERS
    |--------------------------------------------------------------------------
    */
    Route::get('users-print', [UserController::class, 'print'])
        ->name('users.print');

    Route::resource('users', UserController::class);

    /*
    |--------------------------------------------------------------------------
    | ROLES
    |--------------------------------------------------------------------------
    */
    Route::resource('roles', RoleController::class);

    /*
    |--------------------------------------------------------------------------
    | WILAYAH
    |--------------------------------------------------------------------------
    */
    Route::resource('wilayah', WilayahController::class);
    Route::get('wilayah-print', [WilayahController::class, 'print'])->name('wilayah.print');

    /*
    |--------------------------------------------------------------------------
    | JENIS KEKERASAN
    |--------------------------------------------------------------------------
    */
    Route::resource('jenis-kekerasan', JenisKekerasanController::class);

    /*
    |--------------------------------------------------------------------------
    | STATUS KASUS
    |--------------------------------------------------------------------------
    */
    Route::resource('status-kasus', StatusKasusController::class);
    Route::get('status-kasus-print', [StatusKasusController::class, 'print'])
        ->name('status-kasus.print');

    /*
    |--------------------------------------------------------------------------
    | KASUS
    |--------------------------------------------------------------------------
    */
    Route::resource('kasus', KasusController::class);
    Route::get('kasus-print', [KasusController::class, 'print'])->name('kasus.print');

     /*
    |--------------------------------------------------------------------------
    | Korban
    |--------------------------------------------------------------------------
    */
    Route::resource('korban', KorbanController::class);
    Route::get('korban-print', [KorbanController::class, 'print'])->name('kasus.print');

      /*
    |--------------------------------------------------------------------------
    | Pelaku
    |--------------------------------------------------------------------------
    */
    
    Route::resource('pelaku', PelakuController::class);
   // Print
    Route::get('pelaku-print', [PelakuController::class, 'print'])->name('pelaku.print');
    Route::get('pelaku/{pelaku}/print', [PelakuController::class, 'printSingle'])->name('pelaku.print.single');

      /*
    |--------------------------------------------------------------------------
    | TimelineKasus
    |--------------------------------------------------------------------------
    */
    Route::resource('timeline-kasus', TimelineKasusController::class);
    Route::get('timeline-kasus-print', [TimelineKasusController::class, 'print'])->name('timeline-kasus.print');
   /*
    |--------------------------------------------------------------------------
    | Pendampingan
    |--------------------------------------------------------------------------
    */
    Route::resource('pendampingan', PendampinganController::class);
    Route::get('pendampingan-print', [PendampinganController::class, 'print'])->name('pendampingan.print');
    Route::get('pendampingan-print/{pendampingan}', [PendampinganController::class, 'printSingle'])->name('pendampingan.printSingle');


    Route::resource('dokumen-kasus', DokumenKasusController::class);
    Route::get('dokumen-kasus-print', [DokumenKasusController::class, 'print'])
    ->name('dokumen-kasus.print');


});