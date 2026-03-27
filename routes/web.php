<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\MasterFacilityController; 
use App\Http\Controllers\TenantController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\AdminVerificationController;
use App\Http\Controllers\Admin\UserController;

// Auth Routes
Auth::routes(['reset' => false]);

Route::get('/home', fn() => redirect()->route('dashboard'));
Route::get('/', fn() => redirect()->route('login'));

// ================================================
// ROUTE YANG BISA DIAKSES SEMUA USER LOGIN (PEMILIK KOST)
// ================================================
// PERBAIKAN: Menambahkan 'is_user' di sini agar Super Admin tidak bisa nyasar
Route::middleware(['auth', 'is_user'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('rooms', RoomController::class);
    Route::resource('tenants', TenantController::class);
    Route::post('/tenants/{id}/checkout', [TenantController::class, 'checkout'])->name('tenants.checkout');

    Route::resource('payments', PaymentController::class);
    Route::get('/payments/{id}/print', [PaymentController::class, 'print'])->name('payments.print');

    Route::resource('master-facilities', MasterFacilityController::class);

    Route::get('/tenants/{tenant}/edit-number', [TenantController::class, 'editNumber'])->name('tenants.editNumber');
    Route::put('/tenants/{tenant}/update-number', [TenantController::class, 'updateNumber'])->name('tenants.updateNumber');
});


// ================================================
// ROUTE KHUSUS SUPER ADMIN (VERIFIKASI USER)
// ================================================
Route::middleware(['auth', 'superadmin'])->group(function () {

    // ROUTE UNTUK MENAMPILKAN SEMUA USER TERVERIFIKASI
    Route::get('/users/verified', [App\Http\Controllers\Admin\UserController::class, 'indexVerifiedUsers'])
         ->name('admin.users.verified.index');

    // Menggunakan AdminVerificationController sesuai struktur folder Anda
    Route::get('/admin/verification', 
        [AdminVerificationController::class, 'index']
    )->name('admin.verification.index');

    Route::patch('/admin/verification/{user}/approve', 
        [AdminVerificationController::class, 'approve']
    )->name('admin.verification.approve');

    Route::delete('/admin/verification/{user}/reject', 
        [AdminVerificationController::class, 'reject']
    )->name('admin.verification.reject');

});

