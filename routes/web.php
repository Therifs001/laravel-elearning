<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\AuthController;

// Route for the main page (halaman-utama)
Route::get('/', function () {
    return view('halaman-utama'); // Halaman utama
})->name('halaman-utama');

Route::get('/daftar-email', function () {
    return view('daftar-email'); // Halaman daftar email
})->name('daftar-email');

Route::get('/admin/admin', function () {
    return view('/admin/admin'); // Halaman daftar email
});

Route::get('/user/HomeUser', function () {
    return view('/user/HomeUser');
});

Route::get('/lupa-pass', function () {
    return view('lupa-pass');
});

Route::get('/learning-path', function () {
    return view('/learning-path');
});


Route::get('/kursus/pemograman-website-dasar/deskriptif', function () {
    return view('kursus/pemograman-website-dasar/deskriptif');
});

Route::get('/kursus/pemograman-website-dasar/pengertianHTML', function () {
    return view('kursus/pemograman-website-dasar/pengertianHTML');
});



use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\UserController;

Route::post('/register', [RegisterController::class, 'register'])->name('register');
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Redirect setelah login
Route::get('/user/HomeUser', [UserController::class, 'index'])->name('home')->middleware('auth');

//tombol logout
use Illuminate\Support\Facades\Auth;

Route::post('/logout', function () {
    Auth::logout();
    return redirect('/'); // Arahkan ke halaman utama setelah logout
})->name('logout');