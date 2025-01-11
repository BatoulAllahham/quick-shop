<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;


Route::prefix('auth')
    ->as('auth.')
    ->group(function () {
        Route::post('/register', [AuthController::class, 'register'])->name('register');
        Route::post('/login', [AuthController::class, 'login'])->name('login');
        Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('resetPassword');

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/complete-personal-info', [AuthController::class, 'completePersonalInfo'])->name('completePersonalInfo');
        });
    });

Route::get('/search', [SearchController::class, 'search']);   // searching for a product or stores
Route::get('/show/{id}', [Controller::class, 'show']);// showing the product details of the product


Route::middleware('api_with_session')->group(function () {
    Route::post('/cart/add', [CartController::class, 'addToCart']);
    Route::get('/cart', [CartController::class, 'getCart']);
    Route::post('/cart/remove', [CartController::class, 'removeFromCart']);
});
