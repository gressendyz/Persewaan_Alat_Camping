<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RentalReturnController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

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

Route::view('/pengembalian/create', 'pengembalian.create')
    ->middleware(['auth', CheckRole::class . ':admin'])
    ->name('pengembalian.create');

Route::resource('admin/returns', RentalReturnController::class)
    ->only(['index', 'create', 'store', 'show'])
    ->middleware(['auth', CheckRole::class . ':admin'])
    ->names('admin.returns');
