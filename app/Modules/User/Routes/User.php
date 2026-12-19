
<?php

use App\Modules\User\Http\Controllers\MenuController;
use App\Modules\User\Http\Controllers\TokoController;
use App\Modules\User\Http\Controllers\UserDashboardController;
use App\Modules\User\Http\Controllers\CartController;
use App\Modules\User\Http\Controllers\CheckoutController;
use App\Modules\User\Http\Controllers\PaymentController;
use App\Modules\User\Http\Controllers\OrderController;
use App\Modules\User\Http\Controllers\ProfileController;
use App\Modules\User\Http\Controllers\PaymentNotificationController;
use Illuminate\Support\Facades\Route;

Route::middleware('web')->group(function () {
    
    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])
        ->name('user.dashboard');
    
    // Menus
    Route::get('/menus', [MenuController::class, 'index'])
        ->name('menus.index');

    Route::get('/menus/{id}', [MenuController::class, 'show'])
        ->name('menus.show');

    // Stores
    // Stores
    Route::get('/stores', [TokoController::class, 'index'])
        ->name('stores.index');

    Route::get('/stores/{id}', [TokoController::class, 'show'])
        ->name('stores.show');

    // Keranjang
    // halaman keranjang
    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');
    
    // menambahkan produk ke keranjang
    Route::post('/cart', [CartController::class, 'store'])
        ->name('cart.store');
    
    // mengubah jumlah produk di keranjang
    Route::patch('/cart/{id}', [CartController::class, 'update'])
        ->name('cart.update');

    // menghapus produk dari keranjang
    Route::delete('/cart/{id}', [CartController::class, 'destroy'])
        ->name('cart.destroy');
    
    // Checkout
    Route::post('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout/store', [CheckoutController::class, 'store'])
        ->name('checkout.store');
 
    // Pembayaran
    Route::get('/payment/{id}', [PaymentController::class, 'show'])
        ->name('payment.show');

    Route::post('/payment/{id}/create', [PaymentController::class, 'create'])
        ->name('payment.create');

    Route::post('/payment/{id}/simulate-success', [PaymentController::class, 'simulateSuccess'])
        ->name('payment.simulate');

    Route::post('/payment/{id}/check-status', [PaymentController::class, 'checkStatus'])
    ->name('payment.check-status');

    // Pesanan
    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::middleware(['web', 'auth'])->group(function () {
        Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::patch('/profile/password', [ProfileController::class, 'password'])->name('profile.password');
    });

    Route::post('/midtrans/notification', PaymentNotificationController::class)
    ->name('midtrans.notification');
});
