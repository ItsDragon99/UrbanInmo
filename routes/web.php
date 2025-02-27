<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PdfController;
use App\Models\RealEstate;
use Illuminate\Support\Facades\Route;

/*
| Login, registro, recuperación de contraseña y logout los registra Fortify
| (Jetstream). Aquí solo viven las páginas propias de la aplicación.
*/

Route::view('/', 'pages.home')->name('home');

Route::get('/rental/{realEstate}', fn (RealEstate $realEstate) => view('pages.property', compact('realEstate')))
    ->name('rental.show');

Route::get('/rental/{realEstate}/statistics', fn (RealEstate $realEstate) => view('pages.statistics', compact('realEstate')))
    ->name('statistics');

Route::get('/rental/{realEstate}/pdf', PdfController::class)->name('rental.pdf');

Route::view('/docs', 'pages.api-docs')->name('api.docs');
Route::get('/docs/openapi.yaml', fn () => response()->file(base_path('docs/openapi.yaml'), ['Content-Type' => 'application/yaml']))
    ->name('api.docs.spec');

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');
    Route::redirect('/profile', '/dashboard')->name('profile');
    Route::redirect('/user/profile', '/dashboard?tab=account')->name('profile.show');

    Route::get('/admin', AdminController::class)
        ->middleware('can:access-admin')
        ->name('admin-dashboard');
});
