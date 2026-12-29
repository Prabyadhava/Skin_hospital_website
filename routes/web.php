<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');
Route::get('/book-appointment', [AppointmentController::class, 'show'])->name('book-appointment');
Route::post('/book-appointment', [AppointmentController::class, 'send'])->name('book-appointment.send');
Route::get('/coming-soon', [PageController::class, 'comingSoon'])->name('coming-soon');
