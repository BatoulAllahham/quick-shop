<?php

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

//Route::prefix('auth')
//    ->controller(AuthController::class)
//    ->group(function () {
//        Route::post('/register','register')->name('auth.register');
//        Route::post('/login',  'login')->name('auth.login');
//        Route::post('/reset-password',  'resetPassword')->name('auth.resetPassword');
//        Route::post('/complete-personal-info', 'completePersonalInfo')->name('auth.completePersonalInfo')->middleware('auth:sanctum');
//});


//Route::prefix('auth')
//    ->as('auth.')
//    ->group(function () {
//        Route::post('/register', 'register')->name('register');
//        Route::post('/login', 'login')->name('login');
//        Route::post('/reset-password', 'resetPassword')->name('resetPassword');
//
//        Route::middleware('auth:sanctum')
//            ->group(function () {
//                Route::controller(AuthController::class)
//                    ->prefix('auth')
//                    ->as('auth.')
//                    ->group(function () {
//                        Route::post('/complete-personal-info', 'completePersonalInfo')->name('completePersonalInfo');
//                    });
//
//                // Here you can add another routes to be inside auth:sanctum
//                /*
//                Route::controller(CategoryController::class)
//                    ->prefix('categories')
//                    ->as('categories.')
//                    ->group(function () {
//                        Route::post('/', 'index')->name('index')->middleware('auth:sanctum');
//                    });
//                */
//            });
//    });

Route::get('/search',[SearchController::class,'search']);
