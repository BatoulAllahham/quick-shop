<?php

use App\Http\Controllers\AddressController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\MainCategoryController;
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
            Route::get('/logout', [AuthController::class, 'logout']);
        });
    });

Route::middleware('auth:sanctum')->group(function () {
    Route::controller(MainCategoryController::class)
        ->prefix('main-category')
        ->group(function () {
            Route::get('/', 'index');
        });

    Route::controller(StoreController::class)
        ->prefix('store')
        ->as('store.')
        ->group(function () {
            Route::get('/', 'index');
            Route::post('/show', 'show');
        });

    Route::controller(CategoryController::class)
        ->prefix('category')
        ->as('category.')
        ->group(function () {
            Route::get('/{id}', 'index');  //show the categories of a specific store
        });

    Route::controller(ProductController::class)
        ->prefix('product')
        ->as('product.')
        ->group(function () {
            Route::get('/{id }', 'index');   //show the products of a specific category
        });

    Route::get('/search', [SearchController::class, 'search']);
    Route::post('product/show', [ProductController::class, 'show']);

    Route::controller(CartController::class)
        ->prefix('cart')
        ->as('cart.')
        ->group(function () {
            Route::get('/', 'index');
            Route::post('/store', 'store');
        });

    Route::controller(AddressController::class)
        ->prefix('address')
        ->as('address.')
        ->group(function () {
            Route::get('/', 'index');
            Route::post('/store', 'store');
            Route::post('/update/{id}', 'update');
            Route::post('/destroy/{id}', 'destroy');
        });

    Route::controller(OrderController::class)
        ->prefix('order')
        ->as('order.')
        ->group(function () {
            Route::get('/', 'index');
            Route::post('/store', 'store');
        });

    Route::controller(FavoriteController::class)
        ->prefix('favorite')
        ->as('favorite.')
        ->group(function () {
            Route::post('/', 'index');
            Route::post('/favorite/store', 'store');
        });
});
