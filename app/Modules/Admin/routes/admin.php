<?php

use App\Modules\Admin\Http\Controllers\AdminDashboardController;
use App\Modules\Admin\Http\Controllers\AdminKomisiController;
use App\Modules\Admin\PortalRoutes;
use App\Support\Routes\PortalRoutes;
use Illuminate\Support\Facades\Route;

PortalRoutes::admin(function () {
    Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');
    Route::get('/komisi', [AdminKomisiController::class, 'index'])->name('komisi');
});
