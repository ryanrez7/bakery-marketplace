<?php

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

        // Fitur 2-4 ditambahkan di sini pada branch masing-masing.
    });
});