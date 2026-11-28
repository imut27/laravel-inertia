<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RegisteredUserController;

// Route untuk menampilkan dan memproses formulir registrasi.
Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');

// Route untuk menampilkan dan memproses formulir login.
Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');

// Route halaman utama yang menampilkan halaman welcome Donat Pagi.
Route::get('/', fn () => Inertia::render('Welcome/Index'))->name('home');

// Route di dalam grup ini hanya dapat diakses setelah pengguna login.
Route::middleware('auth')->group(function () {
	Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
	Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

	// Ini otomatis mendaftarkan PUT/PATCH untuk /posts/{post}
	Route::resource('posts', PostController::class);
});