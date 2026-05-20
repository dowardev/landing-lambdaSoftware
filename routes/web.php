<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

Route::inertia('/', 'Home')->name('home');
Route::post('/contacto', [ContactController::class, 'store'])->name('contact.store');
