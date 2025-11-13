<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DepartemenController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\KaryawanController;

// Route untuk dashboard

Route::get('/', [SessionController::class, 'index']);
Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

// Route resource untuk Departemen
Route::resource('departemen', DepartemenController::class);

// Route untuk latihan
Route::get('/latihan', function () {
    return view('latihan');
})->name('latihan');

// Route resource untuk Karyawan
Route::resource('karyawan', KaryawanController::class);

// Route untuk sesi/login/logout
Route::get('/login', [SessionController::class, 'index'])->name('login'); // kasih nama login
Route::get('/sesi', [SessionController::class, 'index']);
Route::post('/sesi/login', [SessionController::class, 'login']);
Route::get('/sesi/logout', [SessionController::class, 'logout']);
