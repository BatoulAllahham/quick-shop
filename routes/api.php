<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\SearchController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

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

// Here you can add another routes to be inside auth:sanctum
/*
Route::controller(CategoryController::class)
    ->prefix('categories')
    ->as('categories.')
    ->group(function () {
        Route::post('/', 'index')->name('index')->middleware('auth:sanctum');
    });
*/

Route::get('/search', [SearchController::class, 'search']);   // searching for a product or stores
Route::get('/show/{id}', [Controller::class, 'show']);// showing the product details of the product


Route::middleware('api_with_session')->group(function (){
    Route::post('/cart/add', [CartController::class, 'addToCart']);
    Route::get('/cart', [CartController::class, 'getCart']);
    Route::post('/cart/remove', [CartController::class, 'removeFromCart']);
});
