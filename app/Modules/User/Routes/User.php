<?php

use App\Modules\User\Http\Controllers\MenuController;
use App\Modules\User\Http\Controllers\TokoController;
use App\Modules\User\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('user.dashboard');

Route::get('/menus', [MenuController::class, 'index'])->name('menus.index');

Route::get('/menus/{id}', function ($id) {
    return 'Detail Menu ID: '.$id;
})->name('menus.show');

Route::get('/stores', [TokoController::class, 'index'])->name('stores.index');

Route::get('/stores/{id}', function ($id) {
    return 'Detail Toko ID: '.$id;
})->name('stores.show');