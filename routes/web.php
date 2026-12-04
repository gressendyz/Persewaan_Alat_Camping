
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\KategoriController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

// Halaman utama / Guest
Route::get('/', function () {
    return view('welcome');
});

// Login dan Register
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.store');

});

// Dashboard dan Logout
Route::middleware('auth')->group(function () {

    Route::view('/dashboard', 'dashboard')
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});

// Kategori Alat
// Admin dan Penyewa boleh melihat daftar kategori
Route::middleware('auth')->group(function () {

    Route::get('/kategori', [KategoriController::class, 'index'])
        ->name('kategori.index');

});

// Hanya Admin yang boleh melakukan CRUD kategori
Route::middleware(['auth', CheckRole::class . ':admin'])->group(function () {

    Route::get('/kategori/create', [KategoriController::class, 'create'])
        ->name('kategori.create');

    Route::post('/kategori', [KategoriController::class, 'store'])
        ->name('kategori.store');

    Route::get('/kategori/{kategori}/edit', [KategoriController::class, 'edit'])
        ->name('kategori.edit');

    Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])
        ->name('kategori.update');

    Route::patch('/kategori/{kategori}', [KategoriController::class, 'update']);

    Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])
        ->name('kategori.destroy');

});

// Pengujian akses Admin
Route::get('/admin/akses-uji', function () {
    return 'Akses Admin berhasil.';
})->middleware(['auth', CheckRole::class . ':admin']);
