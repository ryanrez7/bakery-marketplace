
<?php

use App\Modules\User\Http\Controllers\MenuController;
use App\Modules\User\Http\Controllers\TokoController;
use App\Modules\User\Http\Controllers\UserDashboardController;
use App\Modules\User\Http\Controllers\CartController;
use App\Modules\User\Http\Controllers\CheckoutController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {

    Route::get('/dashboard', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');

    Route::get('/menus', [MenuController::class, 'index'])
        ->name('menus.index');

    Route::get('/menus/{id}', [MenuController::class, 'show'])
        ->name('menus.show');

    Route::get('/stores', [TokoController::class, 'index'])
        ->name('stores.index');

    Route::get('/stores/{id}', function ($id) {
        return 'Detail Toko ID: '.$id;
    })->name('stores.show');

    // Keranjang
    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart', [CartController::class, 'store'])
        ->name('cart.store');

    Route::patch('/cart/{id}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/cart/{id}', [CartController::class, 'destroy'])
        ->name('cart.destroy');
    
    Route::post('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout/store', [CheckoutController::class, 'store'])
        ->name('checkout.store');
    
});
