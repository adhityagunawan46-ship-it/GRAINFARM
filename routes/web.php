<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PetaniController;
use App\Http\Controllers\PanenController;

Route::get('/', function () {
    return redirect('/login');
});
Route::get('/login', function () {
    return view('auth.login');
})->name('login');
Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/login-proses', [AuthController::class, 'prosesLogin'])->name('login.proses');
Route::post('/register-proses', [AuthController::class, 'prosesRegister'])->name('register.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/dashboard/admin', [DashboardController::class, 'admin'])
    ->middleware('auth');
Route::resource('petani', PetaniController::class)->middleware('auth');
Route::resource('panen',PanenController::class)->middleware('auth');

Route::get('/dashboard/pemasok', function () {
    if (Auth::user()->role != 'pemasok') {
        abort(403);
    }
    return view('dashboard.pemasok');
})->middleware('auth');

Route::get('/dashboard/konsumen', function () {

    if (Auth::user()->role != 'konsumen') {
        abort(403);
    }
    return view('dashboard.konsumen');
})->middleware('auth');