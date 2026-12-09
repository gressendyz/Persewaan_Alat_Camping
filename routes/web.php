<?php


use App\Http\Controllers\Admin\RentalExtensionReviewController;
use App\Http\Controllers\Admin\RentalReviewController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\HandoverController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PaymentMethodController;
use App\Http\Controllers\PerlengkapanController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\RentalExtensionController;
use App\Http\Controllers\RentalReturnController;
use App\Http\Middleware\CheckRole;
use Illuminate\Support\Facades\Route;

// Halaman publik
Route::view('/', 'welcome');

Route::get('/categories/{category}', [CategoryController::class, 'products'])
    ->whereNumber('category')
    ->name('categories.products');

// Autentikasi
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

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', CheckRole::class . ':admin,petugas'])
    ->name('dashboard');

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Penyewa
Route::prefix('penyewa')
    ->middleware(['auth', CheckRole::class . ':penyewa'])
    ->group(function () {
        Route::get('/categories', [CategoryController::class, 'browse'])
            ->name('categories.browse');

        Route::get('/rental-requests', [RentalController::class, 'index'])
            ->name('rentals.index');

        Route::get('/rental-requests/create', [RentalController::class, 'create'])
            ->name('rentals.create');

        Route::post('/rental-requests', [RentalController::class, 'store'])
            ->name('rentals.store');

        Route::get('/payments/{rental}/create', [PaymentController::class, 'createForTenant'])
            ->name('payments.customer.create');

        Route::post('/payments/{rental}', [PaymentController::class, 'storeForTenant'])
            ->name('payments.customer.store');

        Route::get('/rental-extensions', [RentalExtensionController::class, 'index'])
            ->name('rental-extensions.index');

        Route::get('/rental-extensions/create', [RentalExtensionController::class, 'create'])
            ->name('rental-extensions.create');

        Route::post('/rental-extensions', [RentalExtensionController::class, 'store'])
            ->name('rental-extensions.store');
    });

// Admin
Route::prefix('admin')
    ->middleware(['auth', CheckRole::class . ':admin'])
    ->group(function () {
        Route::get('/access-test', function () {
            return 'Akses Admin berhasil.';
        });

        Route::resource('categories', CategoryController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

        Route::resource('equipment', PerlengkapanController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
            ->parameters(['equipment' => 'perlengkapan'])
            ->names('perlengkapan');

        Route::resource('payment-methods', PaymentMethodController::class)
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy'])
            ->names('payment-methods');

        Route::resource('handovers', HandoverController::class)
            ->only(['index', 'create', 'store', 'show']);

        Route::get('/rental-requests', [RentalReviewController::class, 'index'])
            ->name('admin.rentals.index');

        Route::patch('/rental-requests/{rental}/decision', [RentalReviewController::class, 'updateDecision'])
            ->name('admin.rentals.decision');

        Route::get('/payments', [PaymentController::class, 'index'])
            ->name('admin.payments.index');

        Route::get('/payments/{payment}', [PaymentController::class, 'show'])
            ->name('admin.payments.show');

        Route::patch('/payments/{payment}/verify', [PaymentController::class, 'verify'])
            ->name('admin.payments.verify');

        Route::patch('/payments/{payment}/reject', [PaymentController::class, 'reject'])
            ->name('admin.payments.reject');

        Route::get('/rental-extensions', [RentalExtensionReviewController::class, 'index'])
            ->name('admin.rental-extensions.index');

        Route::patch('/rental-extensions/{extension}/decision', [RentalExtensionReviewController::class, 'updateDecision'])
            ->name('admin.rental-extensions.decision');

        Route::get('/reports/top-equipment', [ReportController::class, 'topEquipment'])
            ->name('admin.reports.top-equipment');
    });

// Petugas mencatat pengembalian dan hasil pemeriksaan
Route::prefix('petugas')
    ->middleware(['auth', CheckRole::class . ':petugas'])
    ->group(function () {
        Route::resource('rental-returns', RentalReturnController::class)
            ->only(['create', 'store'])
            ->names('rental-returns');
    });

// Admin dan Petugas melihat daftar serta detail pengembalian
Route::resource('rental-returns', RentalReturnController::class)
    ->only(['index', 'show'])
    ->middleware(['auth', CheckRole::class . ':admin,petugas'])
    ->names('rental-returns');
