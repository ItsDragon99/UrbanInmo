<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CommentController;
use App\Http\Controllers\Api\V1\MessageController;
use App\Http\Controllers\Api\V1\RealEstateController;
use App\Http\Controllers\Api\V1\RealEstatePhotoController;
use App\Http\Controllers\Api\V1\RentalController;
use App\Http\Controllers\Api\V1\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API REST v1
|--------------------------------------------------------------------------
| Autenticación con tokens de Sanctum: `Authorization: Bearer {token}`.
| Documentación completa en docs/API.md y ejemplos en requests/.
*/

Route::prefix('v1')->name('api.v1.')->middleware('throttle:api')->group(function () {
    Route::prefix('auth')->name('auth.')->group(function () {
        Route::post('register', [AuthController::class, 'register'])->middleware('throttle:auth')->name('register');
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:auth')->name('login');

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('logout', [AuthController::class, 'logout'])->name('logout');
            Route::get('me', [AuthController::class, 'me'])->name('me');
        });
    });

    Route::apiResource('real-estates', RealEstateController::class)->only(['index', 'show'])
        ->parameters(['real-estates' => 'realEstate']);
    Route::get('real-estates/{realEstate}/reviews', [CommentController::class, 'index'])->name('real-estates.reviews.index');
    Route::post('real-estates/{realEstate}/messages', [MessageController::class, 'store'])
        ->middleware('throttle:contact')
        ->name('real-estates.messages.store');

    Route::middleware('auth:sanctum')->group(function () {
        Route::apiResource('real-estates', RealEstateController::class)->except(['index', 'show'])
            ->parameters(['real-estates' => 'realEstate']);

        Route::post('real-estates/{realEstate}/photos', [RealEstatePhotoController::class, 'store'])->name('real-estates.photos.store');
        Route::delete('photos/{photo}', [RealEstatePhotoController::class, 'destroy'])->name('photos.destroy');

        Route::get('real-estates/{realEstate}/rentals', [RentalController::class, 'index'])->name('real-estates.rentals.index');
        Route::post('real-estates/{realEstate}/rentals', [RentalController::class, 'store'])->name('real-estates.rentals.store');
        Route::apiResource('rentals', RentalController::class)->only(['show', 'update', 'destroy']);

        Route::post('rentals/{rental}/review', [CommentController::class, 'store'])->name('rentals.review.store');
        Route::apiResource('comments', CommentController::class)->only(['update', 'destroy']);

        Route::get('me/rentals', [RentalController::class, 'mine'])->name('me.rentals');
        Route::get('me/messages', [MessageController::class, 'index'])->name('me.messages');
        Route::delete('messages/{message}', [MessageController::class, 'destroy'])->name('messages.destroy');

        Route::apiResource('users', UserController::class)->except(['store']);
    });
});
