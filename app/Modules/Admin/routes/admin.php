<?php

use App\Modules\Admin\Http\Controllers\AdminDashboardController;
use App\Modules\Admin\Http\Controllers\AdminKomisiController;
use App\Modules\Admin\Http\Controllers\AdminMitraController;
use App\Modules\Admin\Http\Controllers\AdminPayoutController;
use App\Modules\Admin\Http\Controllers\AdminProfileController;
use App\Support\Routing\PortalRoutes;
use Illuminate\Support\Facades\Route;

PortalRoutes::admin(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('dashboard');

    // Mitra
    Route::get('/mitra', [AdminMitraController::class, 'index'])
        ->name('mitra');

    Route::post('/mitra', [AdminMitraController::class, 'store'])
        ->name('mitra.store');

    Route::put('/mitra/{id}', [AdminMitraController::class, 'update'])
        ->name('mitra.update');

    Route::delete('/mitra/{id}', [AdminMitraController::class, 'destroy'])
        ->name('mitra.destroy');

    // Komisi
    Route::get('/komisi', [AdminKomisiController::class, 'index'])
        ->name('komisi');

    // Payout
    Route::get('/payouts', [AdminPayoutController::class, 'index'])
        ->name('payouts');

    Route::post('/payouts/{id}/paid', [AdminPayoutController::class, 'markPaid'])
        ->name('payouts.paid');

    Route::post('/payouts/{id}/reject', [AdminPayoutController::class, 'reject'])
        ->name('payouts.reject');

    // Profil Admin
    Route::get('/profile', [AdminProfileController::class, 'index'])
        ->name('profile');

    Route::patch('/profile', [AdminProfileController::class, 'update'])
        ->name('profile.update');

    Route::patch('/profile/password', [AdminProfileController::class, 'password'])
        ->name('profile.password');
});