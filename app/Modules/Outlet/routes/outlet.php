<?php

use App\Modules\Outlet\Http\Livewire\OutletProfile;
use App\Modules\Outlet\Http\Livewire\PayoutManager;
use App\Modules\Outlet\Http\Livewire\ProductManager;
use App\Modules\Outlet\Http\Livewire\QrRedemptionScanner;
use App\Support\Routing\PortalRoutes;
use Illuminate\Support\Facades\Route;

PortalRoutes::outlet(function () {
    Route::middleware('outlet.bakery')->group(function () {
        Route::get('/dashboard', function () {
            return view('outlet::dashboard');
        })->name('dashboard');

        // Fitur 1: Pemindai QR Kasir
        Route::get('/scan', QrRedemptionScanner::class)->name('scan');

        // Fitur 2: Katalog & Sakelar Stok
        Route::get('/products', ProductManager::class)->name('products');

        // Fitur 3: Keuangan & Payout
        Route::get('/payouts', PayoutManager::class)->name('payouts');

        // Fitur 4: Profil Toko & Titik Pick-Up
        Route::get('/profile', OutletProfile::class)->name('profile');
    });
});