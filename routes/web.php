<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingPageController;


Route::get('/', [LandingPageController::class, 'index'])->name('home');
Route::get('/karyawan', [LandingPageController::class, 'dataKaryawan'])->name('karyawan');
Route::get('/proyek', [LandingPageController::class, 'dataProyek'])->name('proyek');
