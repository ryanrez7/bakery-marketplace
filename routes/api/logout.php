<?php

use App\Http\Controllers\Api\Auth\LogoutController;
use Illuminate\Support\Facades\Route;

Route::post('/logout', LogoutController::class)
    ->middleware('auth:sanctum')
    ->name('api.logout');
