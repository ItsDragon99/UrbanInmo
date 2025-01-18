<?php

use App\Http\Controllers\PdfController;
use App\Models\RealEstate;
use Illuminate\Support\Facades\Route;

/*
| Login, registro, recuperación de contraseña y logout los registra Fortify
| (Jetstream). Aquí solo viven las páginas propias de la aplicación.
*/

Route::view('/', 'home')->name('home');

Route::get('/rental/{realEstate}', fn (RealEstate $realEstate) => view('rental', ['rentalId' => $realEstate->id]))
    ->name('rental.show');

Route::get('/rental/{realEstate}/statistics', fn (RealEstate $realEstate) => view('statistics', ['rentalID' => $realEstate->id]))
    ->name('statistics');

Route::get('/rental/{realEstate}/pdf', PdfController::class)->name('rental.pdf');

Route::middleware(['auth:sanctum', config('jetstream.auth_session'), 'verified'])->group(function () {
    Route::view('/dashboard', 'profile')->name('dashboard');
    Route::redirect('/profile', '/dashboard')->name('profile');

    Route::view('/admin', 'admin-dash')
        ->middleware('can:access-admin')
        ->name('admin-dashboard');
});
