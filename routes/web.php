<?php

use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinePaymentController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\ItemReviewController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RentalController;
use App\Http\Controllers\ReturnController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CatalogController::class, 'home'])->name('home');
Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/katalog/{item}', [CatalogController::class, 'show'])->name('catalog.show');
Route::get('/katalog/{item}/ketersediaan', [CatalogController::class, 'availability'])->name('catalog.availability');

$dashboardRoles = ['superadmin', 'kasir', 'staf_gudang', 'penyewa'];

foreach ($dashboardRoles as $role) {
    Route::get('/dashboard/'.$role, DashboardController::class)
        ->middleware(['auth', 'role:'.$role])->name('dashboard.'.$role);
}

Route::get('/dashboard/{role}', DashboardController::class)
    ->middleware(['auth', 'role'])
    ->name('dashboard.role');

Route::get('/dashboard', function () {
    $role = auth()->user()->getRoleNames()->first();

    if ($role === null) {
        abort(403);
    }

    if (Route::has('dashboard.'.$role)) {
        return redirect()->route('dashboard.'.$role);
    }

    return redirect()->route('dashboard.role', ['role' => $role]);
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::middleware('role:penyewa')->group(function () {
        Route::get('/rentals/{rental}/items/{item}/review', [ItemReviewController::class, 'create'])->name('item-reviews.create');
        Route::post('/rentals/{rental}/items/{item}/review', [ItemReviewController::class, 'store'])->name('item-reviews.store');
    });
    Route::middleware('permission:manage_users')->group(function () {
        Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);
    });
    Route::middleware('permission:manage_roles')->group(function () {
        Route::resource('roles', RoleController::class)->only(['index', 'store', 'update', 'destroy']);
    });
    Route::middleware('permission:manage_categories')->group(function () {
        Route::resource('categories', CategoryController::class)->only(['index', 'store', 'update', 'destroy']);
    });
    Route::get('rentals/scan', [RentalController::class, 'scan'])
        ->middleware('permission:scan_rental_qr')
        ->name('rentals.scan');
    Route::post('rentals/scan', [RentalController::class, 'resolveScan'])
        ->middleware('permission:scan_rental_qr')
        ->name('rentals.scan.resolve');
    Route::post('rentals/{rental}/handover', [RentalController::class, 'handover'])
        ->middleware('permission:handover_items')
        ->name('rentals.handover');
    Route::resource('items', ItemController::class)->only(['index', 'store', 'update', 'destroy'])->middleware('permission:manage_items');
    Route::resource('rentals', RentalController::class)->only(['index', 'store', 'update', 'destroy'])
        ->middleware('permission:view_rental_history');
    Route::post('rentals/{rental}/return', [ReturnController::class, 'store'])
        ->middleware('permission:process_returns')->name('rentals.return');
    Route::post('/rentals/{rental}/returns', [ReturnController::class, 'store'])
        ->middleware('permission:process_returns')->name('rentals.returns.store');
    Route::resource('payments', PaymentController::class)->only(['index', 'store', 'update', 'destroy'])
        ->middleware('permission:view_payments');
    Route::resource('fine-payments', FinePaymentController::class)->only(['index', 'store', 'update', 'destroy'])
        ->middleware('permission:record_fine_payments');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
