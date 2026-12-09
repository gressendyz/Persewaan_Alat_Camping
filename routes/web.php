<?php

use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PerlengkapanController;
use App\Http\Controllers\HandoverController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Admin\RentalReviewController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\RentalExtensionController;
use App\Http\Controllers\Admin\RentalExtensionReviewController;
use App\Http\Controllers\RentalReturnController;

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
Route::get('/kategori/{category}', [CategoryController::class, 'products'])
    ->whereNumber('category')
    ->name('categories.products');

Route::resource('admin/perlengkapan', PerlengkapanController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
    ->middleware(['auth', CheckRole::class . ':admin']);

Route::resource('admin/payment-methods', PaymentMethodController::class)
    ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
    ->middleware(['auth', CheckRole::class . ':admin'])
    ->names('payment-methods'); // Menentukan nama route agar konsisten
Route::resource('admin/handovers', HandoverController::class)
    ->only(['index', 'create', 'store', 'show'])
    ->middleware(['auth', CheckRole::class . ':admin,petugas']);

Route::get('/pengajuan-sewa/buat', [RentalController::class, 'create'])
    ->middleware(['auth', CheckRole::class . ':penyewa'])
    ->name('rentals.create');
Route::post('/pengajuan-sewa', [RentalController::class, 'store'])
    ->middleware(['auth', CheckRole::class . ':penyewa'])
    ->name('rentals.store');
// Route pembayaran untuk Penyewa
Route::middleware(['auth', CheckRole::class . ':penyewa'])->group(function () {
    Route::get('/pembayaran/{rental}/buat', [
        PaymentController::class,
        'createForTenant',
    ])->name('payments.customer.create');

    Route::post('/pembayaran/{rental}', [
        PaymentController::class,
        'storeForTenant',
    ])->name('payments.customer.store');
});
Route::get('/pengajuan-sewa', [RentalController::class, 'index'])
    ->middleware(['auth', CheckRole::class . ':penyewa'])
    ->name('rentals.index');

Route::get('/admin/pengajuan-sewa', [RentalReviewController::class, 'index'])
    ->middleware(['auth', CheckRole::class . ':admin'])
    ->name('admin.rentals.index');
Route::patch('/admin/pengajuan-sewa/{rental}/keputusan', [
    RentalReviewController::class,
    'updateDecision',
])
    ->middleware(['auth', CheckRole::class . ':admin'])
    ->name('admin.rentals.decision');

Route::get('/admin/laporan/alat-terlaris', [ReportController::class, 'topEquipment'])
    ->middleware(['auth', CheckRole::class . ':admin'])
    ->name('admin.reports.top-equipment');
Route::get('/perpanjangan-sewa', [RentalExtensionController::class, 'index'])
    ->middleware(['auth', CheckRole::class . ':penyewa'])
    ->name('rental-extensions.index');

Route::get('/perpanjangan-sewa/buat', [RentalExtensionController::class, 'create'])
    ->middleware(['auth', CheckRole::class . ':penyewa'])
    ->name('rental-extensions.create');

Route::post('/perpanjangan-sewa', [RentalExtensionController::class, 'store'])
    ->middleware(['auth', CheckRole::class . ':penyewa'])
    ->name('rental-extensions.store');

Route::get('/admin/perpanjangan-sewa', [RentalExtensionReviewController::class, 'index'])
    ->middleware(['auth', CheckRole::class . ':admin'])
    ->name('admin.rental-extensions.index');

    Route::patch('/admin/perpanjangan-sewa/{extension}/keputusan', [
        RentalExtensionReviewController::class,
        'updateDecision',
    ])
        ->middleware(['auth', CheckRole::class . ':admin'])
        ->name('admin.rental-extensions.decision');

Route::resource('admin/rental-returns', RentalReturnController::class)
    ->only(['index', 'create', 'store', 'show'])
    ->middleware(['auth', CheckRole::class . ':admin'])
    ->names('rental-returns');

// Route pembayaran untuk Admin
Route::middleware(['auth', CheckRole::class . ':admin'])->group(function () {
    Route::get('/admin/payments', [PaymentController::class, 'index'])
        ->name('admin.payments.index');

    Route::get('/admin/payments/{payment}', [PaymentController::class, 'show'])
        ->name('admin.payments.show');

    Route::patch('/admin/payments/{payment}/verifikasi', [
        PaymentController::class,
        'verify',
    ])->name('admin.payments.verify');

    Route::patch('/admin/payments/{payment}/tolak', [
        PaymentController::class,
        'reject',
    ])->name('admin.payments.reject');
});
