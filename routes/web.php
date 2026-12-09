<?php

use App\Http\Controllers\AppointmentRequestController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

Route::get('/produits/{product:slug}', [ProductController::class, 'show'])->name('products.show');

Route::view('/mentions-legales', 'pages.legal')->name('legal');

Route::redirect('/rendez-vous', '/#rendez-vous');

Route::post('/rendez-vous', [AppointmentRequestController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('appointments.store');
