<?php

use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerlengkapanController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::get('/admin/akses-uji', function () {
    return 'Akses Admin berhasil.';
})->middleware(['auth', CheckRole::class . ':admin']);

Route::resource('admin/categories', CategoryController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
    ->middleware(['auth', CheckRole::class . ':admin']);

Route::get('/kategori', [CategoryController::class, 'browse'])
    ->middleware(['auth', CheckRole::class . ':penyewa'])
    ->name('categories.browse');

Route::resource('admin/perlengkapan', PerlengkapanController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
    ->middleware(['auth', CheckRole::class . ':admin']);

Route::resource('admin/payment-methods', PaymentMethodController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
    ->middleware(['auth', CheckRole::class . ':admin'])
    ->names('payment-methods'); // Menentukan nama route agar konsisten
